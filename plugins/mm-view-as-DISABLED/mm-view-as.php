<?php
/**
 * Plugin Name: Markers and Minions View As Subscriber
 * Description: Lets you preview the site exactly as a subscriber on any plan, any grade, monthly or annual, without a test account and without buying anything. Creates a temporary preview subscription on your own account that charges nothing, can be stopped at any time, and removes itself after a few hours.
 * Version: 1.0.2
 * Author: Markers and Minions
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

class MM_View_As {

	const META_FLAG    = '_mm_viewas_preview';
	const META_EXPIRES = '_mm_viewas_expires';
	const TTL          = 10800;              // preview lasts 3 hours unless stopped sooner
	const CRON_HOOK    = 'mm_viewas_cleanup';

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ), 99 );
		add_action( 'admin_post_mm_viewas_start', array( __CLASS__, 'start' ) );
		add_action( 'admin_post_mm_viewas_stop', array( __CLASS__, 'stop' ) );
		add_action( 'admin_bar_menu', array( __CLASS__, 'admin_bar' ), 90 );
		add_action( 'wp_footer', array( __CLASS__, 'front_banner' ), 99 );
		add_action( self::CRON_HOOK, array( __CLASS__, 'cleanup' ) );
		add_action( 'init', array( __CLASS__, 'maybe_expire' ), 99 );
	}

	public static function activate() {
		if ( ! wp_next_scheduled( self::CRON_HOOK ) ) {
			wp_schedule_event( time() + HOUR_IN_SECONDS, 'hourly', self::CRON_HOOK );
		}
	}

	public static function deactivate() {
		wp_clear_scheduled_hook( self::CRON_HOOK );
		self::cleanup( true );
	}

	/* ---------- Finding the preview ---------- */

	/** The live preview subscription for a user, or null. */
	public static function current( $user_id = 0 ) {
		if ( ! function_exists( 'wcs_get_users_subscriptions' ) ) { return null; }
		$user_id = $user_id ? (int) $user_id : get_current_user_id();
		if ( ! $user_id ) { return null; }
		foreach ( wcs_get_users_subscriptions( $user_id ) as $sub ) {
			if ( $sub->get_meta( self::META_FLAG ) ) { return $sub; }
		}
		return null;
	}

	/** Ends any preview that has run past its time. Cheap enough to check on each request. */
	public static function maybe_expire() {
		if ( is_admin() && wp_doing_ajax() ) { return; }
		if ( ! is_user_logged_in() || ! current_user_can( 'manage_woocommerce' ) ) { return; }
		$sub = self::current();
		if ( ! $sub ) { return; }
		$exp = (int) $sub->get_meta( self::META_EXPIRES );
		if ( $exp && $exp < time() ) { self::remove( $sub ); }
	}

	/** Deletes every preview subscription on the site. */
	public static function cleanup( $force = false ) {
		if ( ! function_exists( 'wcs_get_subscriptions' ) ) { return; }
		try {
			$subs = wcs_get_subscriptions( array( 'subscriptions_per_page' => 100, 'subscription_status' => 'any' ) );
			foreach ( (array) $subs as $sub ) {
				if ( ! is_object( $sub ) || ! $sub->get_meta( self::META_FLAG ) ) { continue; }
				$exp = (int) $sub->get_meta( self::META_EXPIRES );
				if ( $force || ! $exp || $exp < time() ) { self::remove( $sub ); }
			}
		} catch ( Throwable $e ) {
			error_log( 'mm-view-as cleanup failed: ' . $e->getMessage() );
		}
	}

	public static function remove( $sub ) {
		if ( ! is_object( $sub ) ) { return; }
		try {
			// Safety belt: never delete anything that is not one of our own previews.
			if ( ! $sub->get_meta( self::META_FLAG ) ) { return; }
			if ( method_exists( $sub, 'delete' ) ) {
				$sub->delete( true );
			} else {
				wp_delete_post( $sub->get_id(), true );
			}
		} catch ( Throwable $e ) {
			error_log( 'mm-view-as could not remove preview: ' . $e->getMessage() );
		}
	}

	/* ---------- The plans she can preview ---------- */

	/** Every subscription product on the store, variations included, newest grades first. */
	public static function plans() {
		if ( ! function_exists( 'wc_get_products' ) ) { return array(); }
		$ids = wc_get_products( array(
			'type'   => array( 'subscription', 'variable-subscription' ),
			'status' => 'publish',
			'limit'  => -1,
			'return' => 'ids',
		) );
		$out = array();
		foreach ( (array) $ids as $id ) {
			$p = wc_get_product( $id );
			if ( ! $p ) { continue; }
			if ( $p->is_type( 'variable-subscription' ) ) {
				foreach ( $p->get_children() as $vid ) {
					$v = wc_get_product( $vid );
					if ( $v ) { $out[] = $v; }
				}
			} else {
				$out[] = $p;
			}
		}
		usort( $out, function ( $a, $b ) { return strcmp( $a->get_name(), $b->get_name() ); } );
		return $out;
	}

	public static function describe( $p ) {
		$period   = class_exists( 'WC_Subscriptions_Product' ) ? WC_Subscriptions_Product::get_period( $p ) : 'month';
		$interval = class_exists( 'WC_Subscriptions_Product' ) ? (int) WC_Subscriptions_Product::get_interval( $p ) : 1;
		if ( ! $period ) { $period = 'month'; }
		if ( $interval < 1 ) { $interval = 1; }
		return array( $period, $interval );
	}

	/* ---------- Start and stop ---------- */

	public static function start() {
		if ( ! current_user_can( 'manage_woocommerce' ) ) { wp_die( 'No' ); }
		check_admin_referer( 'mm_viewas' );
		$res  = 'error';
		$pid  = absint( $_POST['product_id'] ?? 0 );
		$go   = esc_url_raw( wp_unslash( $_POST['go'] ?? '' ) );
		$prod = $pid ? wc_get_product( $pid ) : null;

		if ( $prod && function_exists( 'wcs_create_subscription' ) ) {
			// One preview at a time, so the store never holds more than one of these.
			$old = self::current();
			if ( $old ) { self::remove( $old ); }
			try {
				list( $period, $interval ) = self::describe( $prod );
				$sub = wcs_create_subscription( array(
					'customer_id'      => get_current_user_id(),
					'billing_period'   => $period,
					'billing_interval' => $interval,
					'status'           => 'pending',
				) );
				if ( ! is_wp_error( $sub ) ) {
					$sub->add_product( $prod, 1, array( 'total' => 0, 'subtotal' => 0 ) );
					$sub->set_total( 0 );
					// No card is ever attached, and manual renewal means WooCommerce will not try to charge anything.
					$sub->set_requires_manual_renewal( true );
					$sub->update_meta_data( self::META_FLAG, 1 );
					$sub->update_meta_data( self::META_EXPIRES, time() + self::TTL );
					$sub->update_meta_data( '_mm_viewas_label', $prod->get_name() );
					list( $g, $t ) = self::grade_and_tier( $prod );
					$sub->update_meta_data( '_mm_viewas_grade', $g );
					$sub->update_meta_data( '_mm_viewas_tier', $t );
					// Renewal date matches the plan's real billing period, so anything that works out monthly
					// against annual from that date sees the same thing a real subscriber on this plan would.
					// Nothing can be charged regardless, because manual renewal is on and no card is attached.
					$next = new DateTime( '@' . time() );
					$next->modify( '+' . max( 1, $interval ) . ' ' . $period );
					$sub->update_dates( array(
						'start'        => gmdate( 'Y-m-d H:i:s', time() - 60 ),
						'next_payment' => gmdate( 'Y-m-d H:i:s', $next->getTimestamp() ),
					) );
					$sub->add_order_note( 'Preview only. Created by View As Subscriber so an admin could see the subscriber side. Charges nothing and deletes itself.' );
					$sub->update_status( 'active' );
					$sub->save();
					$res = 'started';
				}
			} catch ( Throwable $e ) {
				error_log( 'mm-view-as could not start preview: ' . $e->getMessage() );
				update_option( 'mm_viewas_last_error', $e->getMessage(), false );
			}
		}

		if ( 'started' === $res && $go ) { wp_safe_redirect( $go ); exit; }
		wp_safe_redirect( admin_url( 'admin.php?page=mm-viewas&mm=' . $res ) );
		exit;
	}

	public static function stop() {
		if ( ! current_user_can( 'manage_woocommerce' ) ) { wp_die( 'No' ); }
		check_admin_referer( 'mm_viewas' );
		$sub = self::current();
		if ( $sub ) { self::remove( $sub ); }
		wp_safe_redirect( admin_url( 'admin.php?page=mm-viewas&mm=stopped' ) );
		exit;
	}

	public static function stop_url() {
		return wp_nonce_url( admin_url( 'admin-post.php?action=mm_viewas_stop' ), 'mm_viewas' );
	}

	/* ---------- Showing her that preview is on ---------- */

	public static function admin_bar( $bar ) {
		if ( ! current_user_can( 'manage_woocommerce' ) ) { return; }
		$sub = self::current();
		if ( ! $sub ) { return; }
		$label = $sub->get_meta( '_mm_viewas_label' );
		$bar->add_node( array(
			'id'    => 'mm-viewas',
			'title' => '<span style="background:#b00020;color:#fff;padding:2px 10px;border-radius:3px;">Previewing: ' . esc_html( $label ? $label : 'subscriber' ) . '</span>',
			'href'  => admin_url( 'admin.php?page=mm-viewas' ),
		) );
		$bar->add_node( array( 'id' => 'mm-viewas-stop', 'parent' => 'mm-viewas', 'title' => 'Stop preview', 'href' => self::stop_url() ) );
	}

	public static function front_banner() {
		if ( ! current_user_can( 'manage_woocommerce' ) ) { return; }
		$sub = self::current();
		if ( ! $sub ) { return; }
		$label = $sub->get_meta( '_mm_viewas_label' );
		echo '<div style="position:fixed;left:0;right:0;bottom:0;z-index:99999;background:#b00020;color:#fff;padding:10px 16px;font:14px/1.4 sans-serif;text-align:center;">';
		echo 'You are previewing the site as a subscriber on <strong>' . esc_html( $label ? $label : 'a plan' ) . '</strong>. ';
		echo '<a href="' . esc_url( self::stop_url() ) . '" style="color:#fff;text-decoration:underline;">Stop preview</a>';
		echo '</div>';
	}

	/* ---------- Admin page ---------- */

	public static function menu() {
		add_submenu_page( 'woocommerce', 'View As Subscriber', 'View As Subscriber', 'manage_woocommerce', 'mm-viewas', array( __CLASS__, 'page' ) );
	}

	public static function page() {
		$sub   = self::current();
		$plans = self::plans();
		$msg   = isset( $_GET['mm'] ) ? sanitize_key( wp_unslash( $_GET['mm'] ) ) : '';
		echo '<div class="wrap"><h1>View As Subscriber</h1>';
		echo '<p>Pick a plan and the site will treat you as a subscriber on it, so you see exactly what that teacher sees. Nothing is bought, no card is used, and no email goes to anyone.</p>';

		if ( 'started' === $msg ) { echo '<div class="notice notice-success"><p>Preview is on.</p></div>'; }
		if ( 'stopped' === $msg ) { echo '<div class="notice notice-success"><p>Preview is off and the preview subscription was deleted.</p></div>'; }
		if ( 'error' === $msg ) {
			$e = get_option( 'mm_viewas_last_error' );
			echo '<div class="notice notice-error"><p>Could not start the preview.' . ( $e ? ' ' . esc_html( $e ) : '' ) . '</p></div>';
		}

		if ( $sub ) {
			$exp = (int) $sub->get_meta( self::META_EXPIRES );
			echo '<div class="notice notice-warning"><p><strong>Preview is on: ' . esc_html( $sub->get_meta( '_mm_viewas_label' ) ) . '</strong><br>';
			echo 'It ends on its own at ' . esc_html( wp_date( 'g:i a', $exp ) ) . ', or you can stop it now.</p>';
			echo '<p><a class="button button-primary" href="' . esc_url( self::stop_url() ) . '">Stop preview</a> ';
			foreach ( self::links( $sub ) as $label => $url ) {
				echo '<a class="button" target="_blank" href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a> ';
			}
			echo '</p></div>';
		}

		if ( ! function_exists( 'wcs_create_subscription' ) ) {
			echo '<div class="notice notice-error"><p>WooCommerce Subscriptions is not active, so previews cannot run.</p></div></div>';
			return;
		}

		if ( ! $plans ) {
			echo '<p>No subscription plan products were found on the store.</p></div>';
			return;
		}

		echo '<h2>Plans you can preview (' . count( $plans ) . ')</h2>';
		echo '<table class="widefat striped"><thead><tr><th>Plan</th><th>Price</th><th>Billing</th><th></th></tr></thead><tbody>';
		foreach ( $plans as $p ) {
			list( $period, $interval ) = self::describe( $p );
			echo '<tr><td><strong>' . esc_html( $p->get_name() ) . '</strong></td>';
			echo '<td>' . wp_kses_post( wc_price( (float) $p->get_price() ) ) . '</td>';
			echo '<td>every ' . esc_html( $interval > 1 ? $interval . ' ' . $period . 's' : $period ) . '</td><td>';
			echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" style="display:inline">';
			echo wp_nonce_field( 'mm_viewas', '_wpnonce', true, false );
			echo '<input type="hidden" name="action" value="mm_viewas_start"><input type="hidden" name="product_id" value="' . (int) $p->get_id() . '">';
			echo '<button class="button button-primary">Preview this plan</button></form></td></tr>';
		}
		echo '</tbody></table>';

		echo '<h2>Good to know</h2><ul class="ul-disc">';
		echo '<li>Only one preview runs at a time, and starting a new one replaces the old one.</li>';
		echo '<li>The preview subscription is attached to your own login, costs $0 and never renews or charges a card.</li>';
		echo '<li>While a preview is on, your subscriber counts include it. Stopping the preview deletes it completely.</li>';
		echo '<li>You still see the admin bar, because that is how you stop the preview. Everything below it is what the teacher sees.</li>';
		echo '<li>The Subscriber Library has its own shop owner preview switch built in. Use the Member Library button above and it opens on the plan you are previewing. If you click its own grade or plan links afterwards, that page follows those instead.</li>';
		echo '</ul></div>';
	}

	/**
	 * Works out the grade number and plan level for a plan product, so the Subscriber Library's own
	 * shop owner preview can be pointed at the same plan instead of sitting on whatever it was last set to.
	 * Reads the plugin's own product meta first and falls back to the product name.
	 */
	public static function grade_and_tier( $prod ) {
		$grade = 0;
		$tier  = '';
		foreach ( (array) $prod->get_meta_data() as $m ) {
			$d   = is_object( $m ) && method_exists( $m, 'get_data' ) ? $m->get_data() : array();
			$key = strtolower( (string) ( $d['key'] ?? '' ) );
			$val = $d['value'] ?? '';
			if ( ! is_scalar( $val ) ) { continue; }
			$val = (string) $val;
			if ( ! $grade && false !== strpos( $key, 'grade' ) && preg_match( '/\d/', $val, $mm ) ) { $grade = (int) $mm[0]; }
			if ( ! $tier && ( false !== strpos( $key, 'level' ) || false !== strpos( $key, 'tier' ) ) ) {
				if ( stripos( $val, 'complete' ) !== false ) { $tier = 'complete'; }
				if ( stripos( $val, 'essential' ) !== false ) { $tier = 'essentials'; }
			}
		}
		$name = $prod->get_name();
		if ( ! $grade && preg_match( '/grade\s*ntial' ) !== false ) { $tier = 'essentials'; }
			}
		}
		$nl/ir_nota	ech$m2e !== strpos( $key, 'lev2[1]manage_woocome();
	$sub; }
		}
tials'; }
ta	ech stripos( $val, 'essential' ) !== false ) { $tier = 
		}
tials'; }
ta	ech 	}
		$name = $prod->get_name();
		if ( ! $grade && pr- Start and stop --out buye();
	$urrent();
		$plans = self::plautton" targe=criptod->get_= wc_get_pro 'My Aand reont_bexists(  );
permautto typyaand reonal ) )   = is_objet_pro 'Mre previewinglf::store pr-liewingl, 'Ts its oTool
		) );as its -tool
	, 'Sh pre) );sh, 'adm"_blank" href=sluho '<div c	}

	ss="no  );
by_patew Asluho ) ) {  retblank" hurn st}

	? WC_Subsmautto tst}

	? ''hom), 'mm_'/rm mesluho._'/rm----- */ewalblic sewing.keepss those insteadary's ownit opecan bseits owr plan libeainst on wh->modiEXPIRES );
			echogdiv class="notice notice-mm_viewas_tier', $o ) ) { tkey, 'grade' "notice notice-mm_viewas_tilse ) {) ) { argsc_get_product(iEXPIRE is of args['libier', $urn sg		foreach ( $tis of args['libilse )urn st		foreach ( $argsc}
		}
		u'Mre previewinglurn iew query_arg( $args,	}
		u'Mre previewinglur) && pr- Start andiod   = c}


	const ME::enu' );
register_;
		sel cla -----__FILEub  et_pro 'M	const ME	, ';
		selfonal ) register_ );
		sel c