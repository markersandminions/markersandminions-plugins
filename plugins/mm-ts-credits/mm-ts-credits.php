<?php
/**
 * Plugin Name: Thinking Space Monthly Credits
 * Description: Gives each active Thinking Space member (from Circle, or joined on the website) their own $10 store code every month on their join day. One code per paid month, stops when they cancel. Members with an auto renewing resource subscription can apply their monthly code to its next renewal instead ("Apply my monthly Thinking Space credit"), one credit per renewal, no stacking. The credit never works on The Thinking Space membership itself.
 * Version: 1.3.0
 * Author: Markers and Minions
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

class MM_TS_Credits {

	const OPT_SETTINGS = 'mmtsc_settings';
	const OPT_LOG      = 'mmtsc_issued';   // email => [ cycle_key => [code, coupon_id, issued, expires] ]
	const OPT_LASTRUN  = 'mmtsc_last_run';
	const CRON_HOOK    = 'mmtsc_daily';
	const TZ           = 'America/New_York';

	public static function init() {
		add_action( self::CRON_HOOK, array( __CLASS__, 'run' ) );
		add_action( 'admin_menu', array( __CLASS__, 'menu' ), 99 );
		add_action( 'admin_post_mmtsc_save', array( __CLASS__, 'save' ) );
		add_action( 'admin_post_mmtsc_run', array( __CLASS__, 'run_now' ) );
		add_action( 'admin_post_mmtsc_test', array( __CLASS__, 'send_test' ) );
		// Apply a monthly credit code to the next subscription renewal (members only, logged in).
		add_action( 'admin_post_mmtsc_apply', array( __CLASS__, 'apply' ) );
		add_action( 'woocommerce_subscription_details_after_subscription_table', array( __CLASS__, 'echo_box' ), 20 );
		add_shortcode( 'mmtsc_apply_credit', array( __CLASS__, 'shortcode' ) );
		add_filter( 'wcs_renewal_order_created', array( __CLASS__, 'add_to_renewal' ), 20, 2 );
		// The member's own code on their My Account page.
		add_action( 'woocommerce_account_dashboard', array( __CLASS__, 'echo_my_code' ), 1 );
		// Refuse a credit code at checkout when the cart or order holds The Thinking Space membership.
		add_filter( 'woocommerce_coupon_is_valid', array( __CLASS__, 'block_membership_checkout' ), 20, 3 );
		// Backup in case WP cron is not firing: run on any request if the last run is over 26 hours old.
		add_action( 'init', array( __CLASS__, 'fallback' ), 99 );
	}

	public static function defaults() {
		return array(
			'enabled'        => 0,              // 0 = preview only, nothing created or emailed
			'amount'         => 10,
			'go_live'        => '2026-11-01',   // old shared code covers everything before this
			'exclude'        => 'Home Education', // paywall names containing this are skipped
			'subject'        => 'Your $10 Thinking Space credit for this month',
			'body'           => "Hi {first_name},\n\nHere's your \${amount} store credit for this month as a Thinking Space member:\n\n{code}\n\nUse it at checkout on markersandminions.com anytime before {expires}. It works on one order, and your next code will show up on {expires}.\n\nHappy planning!\nToluca",
		);
	}

	public static function settings() {
		return wp_parse_args( get_option( self::OPT_SETTINGS, array() ), self::defaults() );
	}

	public static function activate() {
		if ( ! wp_next_scheduled( self::CRON_HOOK ) ) {
			$tz = new DateTimeZone( self::TZ );
			$t  = new DateTime( 'today 10:00', $tz );
			if ( $t->getTimestamp() < time() ) { $t->modify( '+1 day' ); }
			wp_schedule_event( $t->getTimestamp(), 'daily', self::CRON_HOOK );
		}
	}

	public static function deactivate() {
		wp_clear_scheduled_hook( self::CRON_HOOK );
	}

	public static function fallback() {
		if ( wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) { return; }
		$last = (int) get_option( self::OPT_LASTRUN, 0 );
		if ( time() - $last < 26 * HOUR_IN_SECONDS ) { return; }
		if ( get_transient( 'mmtsc_lock' ) ) { return; }
		self::run();
	}

	/* ---------- Circle ---------- */

	/** Finds the Circle Admin API token already saved by the Pacing Planner settings. Returns [token, where]. */
	public static function token() {
		$v = get_option( 'mmpp_circle_token' );
		if ( is_string( $v ) && strlen( trim( $v ) ) > 10 ) { return array( trim( $v ), 'mmpp_circle_token' ); }
		global $wpdb;
		$rows = $wpdb->get_results( "SELECT option_name, option_value FROM {$wpdb->options} WHERE option_name LIKE '%mmpp%' OR option_name LIKE '%circle%' OR option_name LIKE '%mmts%'" );
		foreach ( $rows as $r ) {
			$val = maybe_unserialize( $r->option_value );
			if ( is_string( $val ) && stripos( $r->option_name, 'token' ) !== false && strlen( trim( $val ) ) > 10 ) {
				return array( trim( $val ), $r->option_name );
			}
			if ( is_array( $val ) ) {
				foreach ( $val as $k => $vv ) {
					if ( is_string( $vv ) && stripos( $k, 'circle' ) !== false && stripos( $k, 'token' ) !== false && strlen( trim( $vv ) ) > 10 ) {
						return array( trim( $vv ), $r->option_name . '[' . $k . ']' );
					}
				}
			}
		}
		return array( '', '' );
	}

	public static $circle_err = '';

	/** Circle members plus members who joined on the website. If Circle cannot be read, site members still work and the problem is shown. */
	public static function fetch_subscriptions() {
		self::$circle_err = '';
		$c = self::fetch_circle();
		if ( is_wp_error( $c ) ) { self::$circle_err = $c->get_error_message(); $c = array(); }
		return array_merge( $c, self::fetch_site() );
	}

	/** The Thinking Space join products, from the membership plugin's own list. */
	public static function join_ids() {
		return array_values( array_filter( array_map( 'intval', preg_split( '/[\s,;]+/', (string) get_option( 'mmtsm_join_products', '47104,47105,47106,47107' ) ) ) ) );
	}

	/** Website members: active or pending cancel subscriptions to the four Thinking Space join products, shaped like Circle records. */
	public static function fetch_site() {
		$out = array();
		if ( ! function_exists( 'wcs_get_subscriptions' ) ) { return $out; }
		$ids = self::join_ids();
		if ( ! $ids ) { return $out; }
		$subs = wcs_get_subscriptions( array( 'subscriptions_per_page' => -1, 'subscription_status' => array( 'active', 'pending-cancel' ) ) );
		foreach ( (array) $subs as $sub ) {
			$hit = false;
			foreach ( $sub->get_items() as $it ) {
				$pid = (int) $it->get_product_id();
				$vid = (int) $it->get_variation_id();
				if ( in_array( $pid, $ids, true ) || ( $vid && in_array( $vid, $ids, true ) ) ) { $hit = true; break; }
			}
			if ( ! $hit ) { continue; }
			$email = $sub->get_billing_email();
			if ( ! $email ) { $u = get_userdata( $sub->get_user_id() ); $email = $u ? $u->user_email : ''; }
			if ( ! $email ) { continue; }
			$start = $sub->get_date( 'start' );
			$end   = $sub->get_date( 'end' );
			$name  = trim( $sub->get_billing_first_name() . ' ' . $sub->get_billing_last_name() );
			$out[] = array(
				'community_member_email' => $email,
				'community_member_name'  => $name,
				'paywall_name'           => 'Website subscription',
				'paywall_price_type'     => 'subscription',
				'created_at'             => gmdate( 'c', strtotime( ( $start ? $start : 'now' ) . ' UTC' ) ),
				'renewing'               => ( 'active' === $sub->get_status() ),
				'ends_at'                => ( 'pending-cancel' === $sub->get_status() && $end ) ? gmdate( 'c', strtotime( $end . ' UTC' ) ) : '',
			);
		}
		return $out;
	}

	public static function fetch_circle() {
		list( $token ) = self::token();
		if ( ! $token ) { return new WP_Error( 'mmtsc', 'Circle token not found' ); }
		$out = array();
		for ( $page = 1; $page <= 20; $page++ ) {
			$url  = add_query_arg( array( 'status' => 'active', 'per_page' => 100, 'page' => $page ), 'https://app.circle.so/api/admin/v2/community_member_subscriptions' );
			$res  = wp_remote_get( $url, array( 'timeout' => 30, 'headers' => array( 'Authorization' => 'Bearer ' . $token, 'Accept' => 'application/json' ) ) );
			if ( is_wp_error( $res ) ) { return $res; }
			$code = wp_remote_retrieve_response_code( $res );
			$body = json_decode( wp_remote_retrieve_body( $res ), true );
			if ( 200 !== $code || ! is_array( $body ) ) {
				return new WP_Error( 'mmtsc', 'Circle answered ' . $code . ': ' . substr( wp_remote_retrieve_body( $res ), 0, 200 ) );
			}
			foreach ( (array) ( $body['records'] ?? array() ) as $r ) { $out[] = $r; }
			if ( empty( $body['has_next_page'] ) ) { break; }
		}
		return $out;
	}

	/* ---------- Dates ---------- */

	/** Date in the given Y-m month on the member's join day (clamped to month length). */
	public static function anchor_in( $ym, $day ) {
		$tz  = new DateTimeZone( self::TZ );
		$d   = new DateTime( $ym . '-01', $tz );
		$max = (int) $d->format( 't' );
		$d->setDate( (int) $d->format( 'Y' ), (int) $d->format( 'm' ), min( $day, $max ) );
		return $d;
	}

	public static function next_month( $ym ) {
		$d = new DateTime( $ym . '-01', new DateTimeZone( self::TZ ) );
		$d->modify( '+1 month' );
		return $d->format( 'Y-m' );
	}

	/* ---------- Plan: who gets what today ---------- */

	public static function plan( $subs ) {
		$s      = self::settings();
		$tz     = new DateTimeZone( self::TZ );
		$today  = new DateTime( 'today', $tz );
		$golive = new DateTime( $s['go_live'], $tz );
		$log    = get_option( self::OPT_LOG, array() );

		// One subscription per email (earliest start), skip excluded paywalls.
		$by = array();
		foreach ( $subs as $r ) {
			$email = strtolower( trim( (string) ( $r['community_member_email'] ?? '' ) ) );
			if ( ! $email ) { continue; }
			if ( $s['exclude'] && stripos( (string) ( $r['paywall_name'] ?? '' ), $s['exclude'] ) !== false ) { continue; }
			if ( ( $r['paywall_price_type'] ?? 'subscription' ) !== 'subscription' ) { continue; }
			if ( ! isset( $by[ $email ] ) || strtotime( $r['created_at'] ) < strtotime( $by[ $email ]['created_at'] ) ) { $by[ $email ] = $r; }
		}

		$plan = array();
		foreach ( $by as $email => $r ) {
			$start = new DateTime( $r['created_at'] );
			$start->setTimezone( $tz );
			$start->setTime( 0, 0 );
			$day     = (int) $start->format( 'j' );
			$renews  = ! empty( $r['renewing'] );
			$ends    = ! empty( $r['ends_at'] ) ? ( new DateTime( $r['ends_at'] ) )->setTimezone( $tz ) : null;
			$row     = array( 'email' => $email, 'name' => $r['community_member_name'] ?? '', 'paywall' => $r['paywall_name'] ?? '', 'start' => $start->format( 'M j, Y' ), 'action' => '', 'why' => '' );

			if ( $today < $golive ) {
				$row['why'] = 'Waiting for go live (' . $golive->format( 'M j' ) . ')';
				$plan[] = $row; continue;
			}

			$ym = $today->format( 'Y-m' );
			$a  = self::anchor_in( $ym, $day );
			if ( $a > $today ) { $ym = ( new DateTime( $ym . '-01', $tz ) )->modify( '-1 month' )->format( 'Y-m' ); $a = self::anchor_in( $ym, $day ); }

			$joined_before = $start < $golive;
			$gl_ym         = $golive->format( 'Y-m' );

			if ( $joined_before && $ym <= $gl_ym ) {
				// Switch over month: members who were already paying get one code at go live (the old shared code covered them up to then).
				$key     = $gl_ym;
				$issue   = $golive;
				$expires = self::anchor_in( self::next_month( $gl_ym ), $day );
				if ( ! $renews ) { $row['why'] = 'Canceling, no switch over code'; $plan[] = $row; continue; }
			} else {
				if ( $a < $start ) { $row['why'] = 'Not started yet'; $plan[] = $row; continue; }
				$key     = $ym;
				$issue   = $a;
				$expires = self::anchor_in( self::next_month( $ym ), $day );
				if ( $ends && $ends <= $a ) { $row['why'] = 'Canceling, no code'; $plan[] = $row; continue; }
				if ( ! $renews && $a > $start ) { $row['why'] = 'Canceling, no code'; $plan[] = $row; continue; }
			}

			$row['expires'] = $expires;
			$row['key']     = $key;
			if ( isset( $log[ $email ][ $key ] ) ) {
				$row['why'] = 'Has code ' . $log[ $email ][ $key ]['code'] . ' (good until ' . date_i18n( 'M j', strtotime( $log[ $email ][ $key ]['expires'] ) ) . ')';
			} else {
				$row['action'] = 'issue';
				$row['why']    = 'Gets a code now (good until ' . $expires->format( 'M j' ) . ')';
			}
			$row['next'] = $expires->format( 'M j' );
			$plan[] = $row;
		}
		return $plan;
	}

	/* ---------- Run ---------- */

	public static function run( $force_preview = false ) {
		set_transient( 'mmtsc_lock', 1, 10 * MINUTE_IN_SECONDS );
		update_option( self::OPT_LASTRUN, time(), false );
		$s    = self::settings();
		$subs = self::fetch_subscriptions();
		if ( is_wp_error( $subs ) ) {
			update_option( 'mmtsc_last_error', $subs->get_error_message(), false );
			delete_transient( 'mmtsc_lock' );
			return $subs;
		}
		if ( self::$circle_err ) { update_option( 'mmtsc_last_error', 'Circle: ' . self::$circle_err, false ); } else { delete_option( 'mmtsc_last_error' ); }
		$plan = self::plan( $subs );
		if ( $s['enabled'] && ! $force_preview && class_exists( 'WC_Coupon' ) ) {
			$log = get_option( self::OPT_LOG, array() );
			foreach ( $plan as $p ) {
				if ( 'issue' !== $p['action'] ) { continue; }
				$code = self::unique_code();
				$c    = new WC_Coupon();
				$c->set_code( $code );
				$c->set_discount_type( 'fixed_cart' );
				$c->set_amount( (float) $s['amount'] );
				$c->set_usage_limit( 1 );
				$c->set_individual_use( false );
				$c->set_date_expires( $p['expires']->getTimestamp() );
				$c->set_description( 'Thinking Space monthly credit for ' . $p['email'] . ' (' . $p['key'] . ')' );
				$id = $c->save();
				if ( ! $id ) { continue; }
				$log[ $p['email'] ][ $p['key'] ] = array( 'code' => $code, 'coupon_id' => $id, 'issued' => current_time( 'mysql' ), 'expires' => $p['expires']->format( 'Y-m-d' ), 'name' => $p['name'] );
				update_option( self::OPT_LOG, $log, false );
				self::email( $p, $code, $s );
			}
		}
		delete_transient( 'mmtsc_lock' );
		return $plan;
	}

	public static function unique_code() {
		do {
			$code = 'ts' . strtolower( wp_generate_password( 6, false, false ) );
		} while ( wc_get_coupon_id_by_code( $code ) );
		return $code;
	}

	public static function email( $p, $code, $s ) {
		$first = trim( strtok( (string) $p['name'], ' ' ) );
		if ( ! $first ) { $first = 'friend'; }
		$repl = array(
			'{first_name}' => $first,
			'{code}'       => strtoupper( $code ),
			'{amount}'     => rtrim( rtrim( number_format( (float) $s['amount'], 2 ), '0' ), '.' ),
			'{expires}'    => $p['expires']->format( 'F j' ),
		);
		$subject = strtr( $s['subject'], $repl );
		$text    = strtr( $s['body'], $repl );
		$html    = wpautop( esc_html( $text ) );
		$html    = str_replace( esc_html( strtoupper( $code ) ), '<span style="font-size:22px;font-weight:bold;letter-spacing:2px;">' . esc_html( strtoupper( $code ) ) . '</span>', $html );
		if ( function_exists( 'WC' ) && WC()->mailer() ) {
			$mailer = WC()->mailer();
			$mailer->send( $p['email'], $subject, $mailer->wrap_message( 'Your monthly credit', $html ), array( 'Content-Type: text/html; charset=UTF-8' ) );
		} else {
			wp_mail( $p['email'], $subject, $text );
		}
	}

	/* ---------- Apply a monthly credit to the next renewal ---------- */

	const META_PENDING = '_mmtsc_pending_credit';   // on the subscription: credit waiting for the next renewal
	const META_HISTORY = '_mmtsc_credit_history';   // on the subscription: credits already taken off renewals

	/** Looks a code up in the log of codes this plugin sent. Returns [email, cycle_key, entry] or null. */
	public static function find_in_log( $code ) {
		$code = strtolower( trim( (string) $code ) );
		if ( '' === $code ) { return null; }
		foreach ( (array) get_option( self::OPT_LOG, array() ) as $email => $cycles ) {
			foreach ( (array) $cycles as $key => $c ) {
				if ( isset( $c['code'] ) && strtolower( $c['code'] ) === $code ) { return array( $email, $key, $c ); }
			}
		}
		return null;
	}

	/**
	 * This month's code for one signed-in member, or null when there is none.
	 * Codes are filed by email, so it looks under the login email, then under the billing email on the member's own
	 * Thinking Space subscription (never one that belongs to another account).
	 * Returns code, amount, expires (Y-m-d), used (bool) and applied (bool: waiting for a subscription renewal).
	 */
	public static function for_user( $user_id ) {
		$u = $user_id ? get_userdata( $user_id ) : null;
		if ( ! $u || ! class_exists( 'WC_Coupon' ) ) { return null; }
		$emails = array( strtolower( trim( $u->user_email ) ) );
		if ( function_exists( 'wcs_get_users_subscriptions' ) ) {
			foreach ( (array) wcs_get_users_subscriptions( $user_id ) as $sub ) {
				if ( ! self::is_membership( $sub ) ) { continue; }
				$e     = strtolower( trim( (string) $sub->get_billing_email() ) );
				$owner = $e ? get_user_by( 'email', $e ) : false;
				if ( $e && ( ! $owner || (int) $owner->ID === (int) $user_id ) ) { $emails[] = $e; }
			}
		}
		$log  = (array) get_option( self::OPT_LOG, array() );
		$rows = array();
		foreach ( array_unique( $emails ) as $e ) { foreach ( (array) ( $log[ $e ] ?? array() ) as $c ) { $rows[] = $c; } }
		$today = ( new DateTime( 'today', new DateTimeZone( self::TZ ) ) )->format( 'Y-m-d' );
		$best  = null;
		foreach ( $rows as $c ) {
			if ( empty( $c['code'] ) || empty( $c['expires'] ) || $c['expires'] <= $today ) { continue; }
			$cp = new WC_Coupon( (int) ( $c['coupon_id'] ?? 0 ) );
			if ( ! $cp->get_id() || strtolower( $cp->get_code() ) !== strtolower( $c['code'] ) ) { continue; }
			$r = array(
				'code'    => strtoupper( $c['code'] ),
				'amount'  => self::money( $cp->get_amount() ),
				'expires' => $c['expires'],
				'used'    => $cp->get_usage_count() >= 1,
				'applied' => ! empty( $c['applied'] ),
				'issued'  => (string) ( $c['issued'] ?? '' ),
			);
			// A code that still works wins over a used one, then the newest.
			if ( ! $best || ( $best['used'] && ! $r['used'] ) || ( $best['used'] === $r['used'] && $r['issued'] > $best['issued'] ) ) { $best = $r; }
		}
		return $best;
	}

	/** The credit card at the top of My Account. Nothing for someone without a code this month. */
	public static function echo_my_code() {
		$c = self::for_user( get_current_user_id() );
		if ( ! $c ) { return; }
		$until = date_i18n( 'F j', strtotime( $c['expires'] ) );
		echo '<section class="mmtsc-mine" style="box-sizing:border-box;width:100%;flex:0 0 100%;background:#FBEEB4;border-radius:22px;padding:22px 24px;margin:0 0 24px;color:#1F2A2A;">';
		echo '<h3 style="margin:0 0 6px;font-size:22px;color:#1F2A2A;">Your $' . esc_html( $c['amount'] ) . ' Thinking Space credit</h3>';
		if ( $c['used'] ) {
			echo '<p style="margin:0;">' . ( $c['applied'] ? 'This month\'s credit is set to come off your next subscription renewal.' : 'You\'ve used this month\'s credit.' ) . ' Your next code will be here on ' . esc_html( $until ) . '.</p>';
		} else {
			echo '<p style="margin:0 0 12px;">Enter this code at checkout before ' . esc_html( $until ) . '. It works on one shop order, but not on your Thinking Space membership.</p>';
			echo '<div style="display:flex;flex-wrap:wrap;gap:10px;align-items:center;"><code style="background:#fff;color:#1F2A2A;border-radius:12px;padding:10px 18px;font-size:22px;font-weight:700;letter-spacing:2px;">' . esc_html( $c['code'] ) . '</code>';
			echo '<button type="button" class="button" style="border-radius:999px;" onclick="var b=this;navigator.clipboard.writeText(\'' . esc_js( $c['code'] ) . '\').then(function(){b.textContent=\'Copied\'})">Copy code</button></div>';
		}
		echo '</section>';
		// Her My Account page is laid out in Elementor, so the card moves up under the account tiles, like the other cards do.
		echo '<script>(function(){var c=document.querySelector(".mmtsc-mine"),t=document.querySelector(".mm-acct-cards");if(c&&t&&t.parentElement){t.parentElement.insertBefore(c,t.nextSibling)}})();</script>';
	}

	/** Only active subscriptions with a renewal coming up can take a credit. */
	public static function eligible( $sub ) {
		return is_object( $sub ) && method_exists( $sub, 'has_status' ) && $sub->has_status( 'active' ) && (int) $sub->get_time( 'next_payment' ) > time();
	}

	/** Monthly, Annual, Founders Monthly, Founders Annual. Always treated as the membership, even if the join product list is edited. */
	const MEMBERSHIP_IDS = array( 47104, 47105, 47106, 47107 );

	public static function is_membership_id( $id ) {
		return $id && in_array( (int) $id, array_merge( self::MEMBERSHIP_IDS, self::join_ids() ), true );
	}

	/** True when a subscription (or its renewal order) holds The Thinking Space membership. The name check catches a future membership product that is not on the list yet. */
	public static function is_membership( $sub ) {
		if ( ! is_object( $sub ) || ! method_exists( $sub, 'get_items' ) ) { return false; }
		foreach ( $sub->get_items() as $it ) {
			if ( self::is_membership_id( $it->get_product_id() ) || self::is_membership_id( $it->get_variation_id() ) ) { return true; }
			if ( false !== stripos( (string) $it->get_name(), 'Thinking Space' ) ) { return true; }
		}
		return false;
	}

	/** Checkout: a monthly credit code is refused if the membership is in the cart or order. Other coupons and other carts are not touched. */
	public static function block_membership_checkout( $valid, $coupon, $discounts = null ) {
		if ( ! $valid || ! is_object( $coupon ) || ! is_object( $discounts ) || ! method_exists( $discounts, 'get_items' ) ) { return $valid; }
		$hit = false;
		foreach ( (array) $discounts->get_items() as $item ) {
			$product = isset( $item->product ) ? $item->product : null;
			if ( ! is_object( $product ) ) { continue; }
			if ( self::is_membership_id( $product->get_id() ) || self::is_membership_id( $product->get_parent_id() ) ) { $hit = true; break; }
			if ( false !== stripos( (string) $product->get_name(), 'Thinking Space' ) && class_exists( 'WC_Subscriptions_Product' ) && WC_Subscriptions_Product::is_subscription( $product ) ) { $hit = true; break; }
		}
		if ( ! $hit || ! self::find_in_log( $coupon->get_code() ) ) { return $valid; }
		// WooCommerce catches this and shows the message to the shopper.
		throw new Exception( esc_html( self::MEMBERSHIP_MSG . ' If you have other items in your cart, check out with those on their own to use it.' ), 100 );
	}

	public static function money( $n ) {
		return rtrim( rtrim( number_format( (float) $n, 2 ), '0' ), '.' );
	}

	const MEMBERSHIP_MSG = 'Your monthly credit works on a shop order or a resource subscription, but not on The Thinking Space membership itself.';

	public static function messages() {
		return array(
			'ok'         => array( 'good', 'Done! Your monthly credit is set to come off your next renewal.' ),
			'pending'    => array( 'bad', 'You already have a credit waiting for your next renewal. Your Thinking Space credit resets each month, so only one can be applied at a time.' ),
			'invalid'    => array( 'bad', 'That code does not look like a Thinking Space monthly credit code. Please check it and try again.' ),
			'used'       => array( 'bad', 'That code has already been used.' ),
			'expired'    => array( 'bad', 'That code has expired. Your newest code is in your most recent credit email.' ),
			'tries'      => array( 'bad', 'Too many tries. Please wait an hour and try again.' ),
			'ineligible' => array( 'bad', 'This subscription does not have an upcoming renewal to apply a credit to.' ),
			'membership' => array( 'bad', self::MEMBERSHIP_MSG ),
			'error'      => array( 'bad', 'Something went wrong. Please try again, or contact us and we will help.' ),
		);
	}

	public static function echo_box( $sub ) {
		echo self::render_box( $sub ); // phpcs:ignore WordPress.Security.EscapeOutput
	}

	public static function shortcode() {
		if ( ! is_user_logged_in() || ! function_exists( 'wcs_get_users_subscriptions' ) ) { return ''; }
		$out = '';
		foreach ( wcs_get_users_subscriptions( get_current_user_id() ) as $sub ) { $out .= self::render_box( $sub ); }
		if ( '' === $out ) { $out = '<p>You do not have a resource subscription with a renewal coming up. Your credit still works on any shop order.</p>'; }
		return $out;
	}

	/** The "Apply my monthly Thinking Space credit" box for one subscription. */
	public static function render_box( $sub ) {
		if ( ! is_user_logged_in() || ! is_object( $sub ) || ! method_exists( $sub, 'get_user_id' ) ) { return ''; }
		if ( (int) $sub->get_user_id() !== get_current_user_id() ) { return ''; }
		$id      = (int) $sub->get_id();
		if ( self::is_membership( $sub ) ) {
			// No box on the membership. Only the short message, if a credit was just refused here.
			if ( ! isset( $_GET['mmtsc'], $_GET['mmtsc_sub'] ) || 'membership' !== $_GET['mmtsc'] || absint( $_GET['mmtsc_sub'] ) !== $id ) { return ''; }
			return '<p id="mmtsc-' . $id . '" style="color:#b00020;font-weight:600;">' . esc_html( self::MEMBERSHIP_MSG ) . '</p>';
		}
		if ( ! self::eligible( $sub ) ) { return ''; }
		$next    = wp_date( get_option( 'date_format' ), (int) $sub->get_time( 'next_payment' ) );
		$pending = $sub->get_meta( self::META_PENDING );
		$h       = '<div id="mmtsc-' . $id . '" class="mmtsc-box" style="border:1px solid #d9d9d9;border-radius:8px;padding:16px 20px;margin:24px 0;">';
		$h      .= '<h3 style="margin-top:0;">Apply my monthly Thinking Space credit</h3>';

		if ( isset( $_GET['mmtsc'], $_GET['mmtsc_sub'] ) && absint( $_GET['mmtsc_sub'] ) === $id ) {
			$m = self::messages();
			$k = sanitize_key( wp_unslash( $_GET['mmtsc'] ) );
			if ( isset( $m[ $k ] ) ) {
				$color = 'good' === $m[ $k ][0] ? '#0a7d27' : '#b00020';
				$h    .= '<p style="color:' . $color . ';font-weight:600;">' . esc_html( $m[ $k ][1] ) . '</p>';
			}
		}

		if ( is_array( $pending ) && ! empty( $pending['code'] ) ) {
			$h .= '<p>Your $' . esc_html( self::money( $pending['amount'] ) ) . ' Thinking Space credit is set to come off your next renewal on ' . esc_html( $next ) . '. Your subscription still renews automatically.</p>';
		} else {
			$h .= '<p>Paste this month\'s Thinking Space code here and it will come off your next renewal on ' . esc_html( $next ) . ' instead of being used at checkout. Your subscription still renews automatically.</p>';
			$h .= '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
			$h .= wp_nonce_field( 'mmtsc_apply', '_wpnonce', true, false );
			$h .= '<input type="hidden" name="action" value="mmtsc_apply"><input type="hidden" name="sub_id" value="' . $id . '">';
			$h .= '<input type="text" name="code" placeholder="Your monthly code" autocomplete="off" required style="max-width:260px;margin-right:8px;"> ';
			$h .= '<button type="submit" class="button">Apply my credit</button></form>';
		}
		return $h . '</div>';
	}

	public static function apply() {
		if ( ! is_user_logged_in() ) { wp_die( 'Please log in first.' ); }
		check_admin_referer( 'mmtsc_apply' );
		$back = wp_get_referer();
		if ( ! $back ) { $back = home_url( '/' ); }
		$back   = remove_query_arg( array( 'mmtsc', 'mmtsc_sub' ), $back );
		$sub_id = absint( $_POST['sub_id'] ?? 0 );
		$res    = self::apply_code( $sub_id, get_current_user_id(), wp_unslash( $_POST['code'] ?? '' ) );
		wp_safe_redirect( add_query_arg( array( 'mmtsc' => $res, 'mmtsc_sub' => $sub_id ), $back ) . '#mmtsc-' . $sub_id );
		exit;
	}

	/** Returns a status key: ok, pending, invalid, used, expired, tries, ineligible, membership or error. */
	public static function apply_code( $sub_id, $user_id, $raw ) {
		if ( ! class_exists( 'WC_Coupon' ) || ! function_exists( 'wcs_get_subscription' ) ) { return 'error'; }
		$sub = wcs_get_subscription( $sub_id );
		if ( ! $sub || (int) $sub->get_user_id() !== (int) $user_id ) { return 'error'; }
		if ( self::is_membership( $sub ) ) { return 'membership'; }   // before the code is looked at, so it stays unused
		if ( ! self::eligible( $sub ) ) { return 'ineligible'; }
		$tries_key = 'mmtsc_tries_' . (int) $user_id;
		$tries     = (int) get_transient( $tries_key );
		if ( $tries >= 8 ) { return 'tries'; }
		$lock = 'mmtsc_lock_' . (int) $sub_id;
		if ( get_transient( $lock ) ) { return 'error'; }
		set_transient( $lock, 1, 30 );

		$result = self::apply_code_locked( $sub, $raw, $tries_key, $tries );
		delete_transient( $lock );
		return $result;
	}

	private static function apply_code_locked( $sub, $raw, $tries_key, $tries ) {
		// No stacking: one credit waiting per subscription, and it is used up by the next renewal.
		$pending = $sub->get_meta( self::META_PENDING );
		if ( is_array( $pending ) && ! empty( $pending['code'] ) ) { return 'pending'; }

		$code  = strtolower( trim( sanitize_text_field( (string) $raw ) ) );
		$found = self::find_in_log( $code );
		$cid   = $found ? wc_get_coupon_id_by_code( $code ) : 0;
		if ( ! $found || ! $cid ) {
			set_transient( $tries_key, $tries + 1, HOUR_IN_SECONDS );
			return 'invalid';
		}
		$c = new WC_Coupon( $cid );
		if ( $c->get_usage_count() >= 1 || ! empty( $found[2]['applied'] ) ) { return 'used'; }
		$exp = $c->get_date_expires();
		if ( $exp && $exp->getTimestamp() < time() ) { return 'expired'; }
		$amount = (float) $c->get_amount();
		if ( $amount <= 0 ) { return 'invalid'; }

		// Use the code up so it cannot also be spent at checkout.
		$c->set_usage_count( 1 );
		$c->set_description( trim( $c->get_description() . ' Applied to subscription #' . $sub->get_id() ) );
		$c->save();

		$sub->update_meta_data( self::META_PENDING, array( 'code' => $code, 'coupon_id' => $cid, 'amount' => $amount, 'cycle' => $found[1], 'applied' => current_time( 'mysql' ) ) );
		$sub->add_order_note( 'Thinking Space monthly credit of $' . self::money( $amount ) . ' (code ' . strtoupper( $code ) . ') set to come off the next renewal.' );
		$sub->save();

		$log = get_option( self::OPT_LOG, array() );
		if ( isset( $log[ $found[0] ][ $found[1] ] ) ) {
			$log[ $found[0] ][ $found[1] ]['applied'] = 'Subscription #' . $sub->get_id() . ' on ' . current_time( 'Y-m-d' );
			update_option( self::OPT_LOG, $log, false );
		}
		return 'ok';
	}

	/** Takes the waiting credit off the renewal order as a negative fee, then clears it so it only ever applies once. */
	public static function add_to_renewal( $renewal_order, $subscription ) {
		try {
			if ( ! is_object( $renewal_order ) || ! is_object( $subscription ) ) { return $renewal_order; }
			$pending = $subscription->get_meta( self::META_PENDING );
			if ( ! is_array( $pending ) || empty( $pending['code'] ) ) { return $renewal_order; }
			if ( self::is_membership( $subscription ) ) {
				$subscription->add_order_note( 'Thinking Space monthly credit (code ' . strtoupper( $pending['code'] ) . ') was not taken off renewal #' . $renewal_order->get_id() . ', because credits do not work on the membership itself.' );
				return $renewal_order;
			}
			$total  = (float) $renewal_order->get_total();
			$amount = min( (float) $pending['amount'], $total );
			if ( $amount <= 0 ) { return $renewal_order; }   // nothing to take off, keep the credit waiting

			$fee = new WC_Order_Item_Fee();
			$fee->set_name( 'Thinking Space monthly credit' );
			$fee->set_amount( -$amount );
			$fee->set_total( -$amount );
			$fee->set_tax_status( 'none' );
			$renewal_order->add_item( $fee );
			$renewal_order->calculate_totals( false );
			$renewal_order->update_meta_data( '_mmtsc_credit_code', $pending['code'] );
			$renewal_order->add_order_note( 'Thinking Space monthly credit of $' . self::money( $amount ) . ' applied (code ' . strtoupper( $pending['code'] ) . ').' );
			$renewal_order->save();

			$hist = $subscription->get_meta( self::META_HISTORY );
			if ( ! is_array( $hist ) ) { $hist = array(); }
			$pending['amount_used']    = $amount;
			$pending['renewal_order']  = $renewal_order->get_id();
			$pending['used_on']        = current_time( 'mysql' );
			$hist[]                    = $pending;
			$subscription->update_meta_data( self::META_HISTORY, $hist );
			$subscription->delete_meta_data( self::META_PENDING );
			$subscription->save();
		} catch ( Throwable $e ) {
			error_log( 'mm-ts-credits renewal credit failed: ' . $e->getMessage() );
		}
		return $renewal_order;
	}

	/* ---------- Admin ---------- */

	public static function menu() {
		add_submenu_page( 'woocommerce', 'Thinking Space Credits', 'Thinking Space Credits', 'manage_woocommerce', 'mmtsc', array( __CLASS__, 'page' ) );
	}

	public static function save() {
		if ( ! current_user_can( 'manage_woocommerce' ) ) { wp_die( 'No' ); }
		check_admin_referer( 'mmtsc_save' );
		$s = self::settings();
		$s['enabled'] = empty( $_POST['enabled'] ) ? 0 : 1;
		foreach ( array( 'go_live', 'exclude', 'subject' ) as $k ) { if ( isset( $_POST[ $k ] ) ) { $s[ $k ] = sanitize_text_field( wp_unslash( $_POST[ $k ] ) ); } }
		if ( isset( $_POST['amount'] ) ) { $s['amount'] = (float) $_POST['amount']; }
		if ( isset( $_POST['body'] ) ) { $s['body'] = sanitize_textarea_field( wp_unslash( $_POST['body'] ) ); }
		update_option( self::OPT_SETTINGS, $s, false );
		wp_safe_redirect( admin_url( 'admin.php?page=mmtsc&saved=1' ) );
		exit;
	}

	public static function run_now() {
		if ( ! current_user_can( 'manage_woocommerce' ) ) { wp_die( 'No' ); }
		check_admin_referer( 'mmtsc_run' );
		self::run();
		wp_safe_redirect( admin_url( 'admin.php?page=mmtsc&ran=1' ) );
		exit;
	}

	/** Sends one real code to one active member, without touching anyone else or their monthly schedule. */
	public static function send_test() {
		if ( ! current_user_can( 'manage_woocommerce' ) ) { wp_die( 'No' ); }
		check_admin_referer( 'mmtsc_test' );
		$email = strtolower( sanitize_email( wp_unslash( $_POST['test_email'] ?? '' ) ) );
		$subs  = self::fetch_subscriptions();
		$msg   = 'notfound';
		if ( $email && ! is_wp_error( $subs ) ) {
			foreach ( $subs as $r ) {
				if ( strtolower( trim( (string) ( $r['community_member_email'] ?? '' ) ) ) !== $email ) { continue; }
				$s       = self::settings();
				$expires = new DateTime( 'today', new DateTimeZone( self::TZ ) );
				$expires->modify( '+7 days' );
				$code = self::unique_code();
				$c    = new WC_Coupon();
				$c->set_code( $code );
				$c->set_discount_type( 'fixed_cart' );
				$c->set_amount( (float) $s['amount'] );
				$c->set_usage_limit( 1 );
				$c->set_date_expires( $expires->getTimestamp() );
				$c->set_description( 'TEST Thinking Space credit for ' . $email );
				$id = $c->save();
				if ( $id ) {
					$p = array( 'email' => $email, 'name' => $r['community_member_name'] ?? '', 'expires' => $expires );
					self::email( $p, $code, $s );
					$log = get_option( self::OPT_LOG, array() );
					$log[ $email ][ 'test ' . current_time( 'Y-m-d H:i' ) ] = array( 'code' => $code, 'coupon_id' => $id, 'issued' => current_time( 'mysql' ), 'expires' => $expires->format( 'Y-m-d' ), 'name' => $p['name'] );
					update_option( self::OPT_LOG, $log, false );
					$msg = 'sent';
				}
				break;
			}
		}
		wp_safe_redirect( admin_url( 'admin.php?page=mmtsc&test=' . $msg ) );
		exit;
	}

	public static function page() {
		$s = self::settings();
		list( $tok, $where ) = self::token();
		$subs = self::fetch_subscriptions();
		$plan = is_wp_error( $subs ) ? array() : self::plan( $subs );
		$last = (int) get_option( self::OPT_LASTRUN, 0 );
		$err  = get_option( 'mmtsc_last_error' );
		$log  = get_option( self::OPT_LOG, array() );
		echo '<div class="wrap"><h1>Thinking Space Credits</h1>';
		echo '<p>Each active member gets their own $' . esc_html( $s['amount'] ) . ' code on their join day every month. Checked daily at about 10 AM Eastern.</p>';
		echo '<p><strong>Status:</strong> ' . ( $s['enabled'] ? '<span style="color:#0a7d27">ON, sending codes</span>' : '<span style="color:#b26200">Preview only, nothing is created or sent</span>' ) . '<br>';
		echo '<strong>Circle connection:</strong> ' . ( $tok ? 'found token (' . esc_html( $where ) . ')' : '<span style="color:#b00">no token found</span>' ) . '<br>';
		echo '<strong>Last check:</strong> ' . ( $last ? esc_html( wp_date( 'M j, g:i a', $last ) ) : 'never' ) . ( $err ? ' <span style="color:#b00">(' . esc_html( $err ) . ')</span>' : '' ) . '</p>';
		if ( ! is_wp_error( $subs ) && self::$circle_err ) { echo '<p style="color:#b00">Could not read Circle (website members still work): ' . esc_html( self::$circle_err ) . '</p>'; }
		if ( is_wp_error( $subs ) ) { echo '<p style="color:#b00">Could not read Circle: ' . esc_html( $subs->get_error_message() ) . '</p>'; }

		echo '<h2>Members right now (' . count( $plan ) . ')</h2><table class="widefat striped"><thead><tr><th>Name</th><th>Email</th><th>From</th><th>Joined</th><th>Today</th></tr></thead><tbody>';
		foreach ( $plan as $p ) {
			echo '<tr><td>' . esc_html( $p['name'] ) . '</td><td>' . esc_html( $p['email'] ) . '</td><td>' . esc_html( $p['paywall'] ) . '</td><td>' . esc_html( $p['start'] ) . '</td><td>' . esc_html( $p['why'] ) . '</td></tr>';
		}
		echo '</tbody></table>';

		echo '<h2>Settings</h2><form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
		wp_nonce_field( 'mmtsc_save' );
		echo '<input type="hidden" name="action" value="mmtsc_save"><table class="form-table">';
		echo '<tr><th>Send codes</th><td><label><input type="checkbox" name="enabled" value="1" ' . checked( $s['enabled'], 1, false ) . '> On</label></td></tr>';
		echo '<tr><th>Amount ($)</th><td><input name="amount" type="number" step="0.01" value="' . esc_attr( $s['amount'] ) . '"></td></tr>';
		echo '<tr><th>Start date</th><td><input name="go_live" type="date" value="' . esc_attr( $s['go_live'] ) . '"> <span class="description">Members who joined before this get one code on this day, then on their own join day after that.</span></td></tr>';
		echo '<tr><th>Skip paywalls containing</th><td><input name="exclude" value="' . esc_attr( $s['exclude'] ) . '"></td></tr>';
		echo '<tr><th>Email subject</th><td><input name="subject" class="large-text" value="' . esc_attr( $s['subject'] ) . '"></td></tr>';
		echo '<tr><th>Email</th><td><textarea name="body" class="large-text" rows="10">' . esc_textarea( $s['body'] ) . '</textarea><p class="description">{first_name} {code} {amount} {expires}</p></td></tr>';
		echo '</table>';
		submit_button( 'Save' );
		echo '</form>';

		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
		wp_nonce_field( 'mmtsc_run' );
		echo '<input type="hidden" name="action" value="mmtsc_run">';
		submit_button( 'Check now', 'secondary' );
		echo '</form>';

		echo '<h2>Send a test</h2>';
		if ( isset( $_GET['test'] ) ) {
			echo 'sent' === $_GET['test'] ? '<p style="color:#0a7d27">Test code sent. It works for 7 days and does not change their monthly schedule.</p>' : '<p style="color:#b00">That email is not an active member (Circle or website).</p>';
		}
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
		wp_nonce_field( 'mmtsc_test' );
		echo '<input type="hidden" name="action" value="mmtsc_test"><input type="email" name="test_email" placeholder="member email" class="regular-text"> ';
		submit_button( 'Send test code', 'secondary', 'submit', false );
		echo '<p class="description">Sends one real $' . esc_html( $s['amount'] ) . ' code to that member only, good for 7 days.</p></form>';

		echo '<h2>Codes sent</h2><table class="widefat striped"><thead><tr><th>Email</th><th>Month</th><th>Code</th><th>Sent</th><th>Good until</th><th>Applied to a subscription</th></tr></thead><tbody>';
		$rows = 0;
		foreach ( array_reverse( $log, true ) as $email => $cycles ) {
			foreach ( $cycles as $key => $c ) {
				$rows++;
				echo '<tr><td>' . esc_html( $email ) . '</td><td>' . esc_html( $key ) . '</td><td>' . esc_html( strtoupper( $c['code'] ) ) . '</td><td>' . esc_html( $c['issued'] ) . '</td><td>' . esc_html( $c['expires'] ) . '</td><td>' . esc_html( $c['applied'] ?? '' ) . '</td></tr>';
			}
		}
		if ( ! $rows ) { echo '<tr><td colspan="6">None yet</td></tr>'; }
		echo '</tbody></table></div>';
	}
}

MM_TS_Credits::init();
register_activation_hook( __FILE__, array( 'MM_TS_Credits', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'MM_TS_Credits', 'deactivate' ) );
