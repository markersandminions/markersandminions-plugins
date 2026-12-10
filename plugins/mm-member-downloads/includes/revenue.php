<?php
/**
 * Revenue dashboard (admin only, read only).
 *
 * Adds a "Revenue" page to the WordPress admin with recurring revenue numbers for the
 * resource subscription and The Thinking Space: MRR, ARR, members, ARPU, money collected,
 * new and lost members, churn, LTV, set to cancel, the trial funnel and cancel reasons.
 * Charts redraw by themselves every minute, so a new cancel reason shows up without a reload.
 *
 * It reads WooCommerce Subscriptions, orders and the download log. The only things it saves:
 * - its own settings (option mmmd_rev_settings),
 * - a cancel reason you pick on a subscription's admin screen (subscription meta
 *   _mmmd_cancel_reason, _mmmd_cancel_note, _mmmd_cancel_reason_at),
 * - a small record of who has left the Circle member list (option mmmd_rev_circle_state).
 * - the reason a member picks in the cancel step on My Account (same meta, plus _mmmd_why_ok).
 * It never changes a subscription, order, product or member by itself. The cancel step only asks
 * why, then hands the member back to WooCommerce's own cancel link.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
if ( defined( 'MMMD_REV_VER' ) ) {
	return;
}

define( 'MMMD_REV_VER', '1.1.1' );
define( 'MMMD_REV_CACHE', 'mmmd_rev_payload_v1' );

/* ---------------------------------------------------------------------------
 * Cancel reasons (one list, used by the admin box now and the cancel step later)
 * ------------------------------------------------------------------------ */
function mmmd_rev_reasons() {
	return array(
		'price'    => 'Too expensive right now',
		'not_using'=> 'Not using it enough',
		'school'   => 'My school or district gives me materials',
		'grade'    => 'Changed grade, school or job',
		'missing'  => 'Missing what I need',
		'break'    => 'Taking a break (summer or leave)',
		'tech'     => 'Trouble downloading or using it',
		'try'      => 'Just wanted to try it',
		'short'    => 'Only needed it for a short time',
		'found'    => 'Found something else that works better',
		'other'    => 'Something else',
	);
}

/* "Just wanted to try it" is only offered to people cancelling a free trial. */
function mmmd_rev_reasons_for( $is_trial ) {
	$r = mmmd_rev_reasons();
	if ( ! $is_trial ) {
		unset( $r['try'] );
	}
	unset( $r['short'], $r['found'] );
	return $r;
}

/*
 * Answers from the cancel survey already on My Account ("Before you go, what is the main reason?").
 * It saves each answer as a subscription note: Why they are leaving: <choice> – "<what they typed>".
 * Read only. Newest answer per subscription.
 */
function mmmd_rev_survey_answers() {
	global $wpdb;
	$map  = array(
		'it costs more than i can spend right now'  => 'price',
		'i am not using it enough'                  => 'not_using',
		'it is missing something i need'            => 'missing',
		'i only needed it for a short time'         => 'short',
		'i found something else that works better'  => 'found',
		'something else'                            => 'other',
	);
	$rows = $wpdb->get_results( "SELECT comment_post_ID AS id, comment_content AS c, comment_date_gmt AS d FROM {$wpdb->comments} WHERE comment_type = 'order_note' AND comment_content LIKE 'Why they are leaving:%' ORDER BY comment_date_gmt ASC" ); // phpcs:ignore
	$out  = array();
	foreach ( (array) $rows as $r ) {
		$txt   = trim( substr( (string) $r->c, strlen( 'Why they are leaving:' ) ) );
		$parts = preg_split( '/\s+[\x{2013}\x{2014}-]\s+/u', $txt, 2 );
		$label = strtolower( trim( $parts[0] ) );
		$note  = isset( $parts[1] ) ? trim( preg_replace( '/^[\s"\x{201C}]+|[\s"\x{201D}]+$/u', '', $parts[1] ) ) : '';
		$out[ (int) $r->id ] = array(
			'k'  => isset( $map[ $label ] ) ? $map[ $label ] : 'other',
			'n'  => $note,
			'at' => strtotime( $r->d . ' UTC' ),
		);
	}
	return $out;
}

function mmmd_rev_defaults() {
	return array(
		'circle_mrr'  => 1016,
		'circle_note' => 'from your Circle billing on Nov 18, 2026',
		'exclude'     => "tolucascarfo\nmarkersandminions\ntoluca@markersandminions.com\ntoluca+",
	);
}

function mmmd_rev_settings() {
	$s = get_option( 'mmmd_rev_settings', array() );
	return wp_parse_args( is_array( $s ) ? $s : array(), mmmd_rev_defaults() );
}

/* Test and own accounts are left out of every number. A line matches the start of an email. */
function mmmd_rev_is_excluded( $email ) {
	$email = strtolower( trim( (string) $email ) );
	if ( '' === $email ) {
		return false;
	}
	$s = mmmd_rev_settings();
	foreach ( preg_split( '/\r\n|\r|\n/', (string) $s['exclude'] ) as $line ) {
		$line = strtolower( trim( $line ) );
		if ( '' !== $line && 0 === strpos( $email, $line ) ) {
			return true;
		}
	}
	return false;
}

/* ---------------------------------------------------------------------------
 * Which product line a subscription belongs to
 * ------------------------------------------------------------------------ */
function mmmd_rev_ts_products() {
	$ids = array( 47104, 47105, 47106, 47107 );
	$o   = get_option( 'mmtsm_join' );
	if ( is_array( $o ) && ! empty( $o['pids'] ) ) {
		$ids = array_map( 'intval', preg_split( '/[\s,]+/', (string) $o['pids'] ) );
	}
	return array_filter( $ids );
}

function mmmd_rev_segment( $sub, &$info ) {
	$ts   = mmmd_rev_ts_products();
	$seg  = 'other';
	$info = array( 'grade' => 0, 'plan' => 'm', 'level' => '' );
	foreach ( $sub->get_items() as $item ) {
		$pid  = (int) $item->get_product_id();
		$name = (string) $item->get_name();
		if ( in_array( $pid, $ts, true ) || false !== stripos( $name, 'Thinking Space' ) ) {
			$seg = 'ts';
		} elseif ( 'membership' === get_post_meta( $pid, '_mmmd_role', true ) || preg_match( '/(Benchmark Complete|ELA Essentials|Annual Subscription|Monthly Membership)/i', $name ) ) {
			if ( 'ts' !== $seg ) {
				$seg = 'resource';
			}
			if ( preg_match( '/Grade\s*(\d)|(\d)(st|nd|rd|th)\s*Grade/i', $name, $m ) ) {
				$info['grade'] = (int) ( $m[1] ? $m[1] : $m[2] );
			}
			$info['level'] = false !== stripos( $name, 'Essentials' ) ? 'Essentials' : 'Complete';
		}
	}
	$info['plan'] = 'year' === $sub->get_billing_period() ? 'y' : 'm';
	return $seg;
}

/* ---------------------------------------------------------------------------
 * Build the data the page draws from (one compact row per subscription)
 * ------------------------------------------------------------------------ */
function mmmd_rev_ts( $sub, $key ) {
	$t = (int) $sub->get_time( $key );
	return $t > 0 ? $t : 0;
}

function mmmd_rev_monthly( $sub ) {
	$per   = $sub->get_billing_period();
	$every = max( 1, (int) $sub->get_billing_interval() );
	$total = (float) $sub->get_total();
	if ( 'year' === $per ) {
		$m = $total / 12;
	} elseif ( 'week' === $per ) {
		$m = $total * 52 / 12;
	} elseif ( 'day' === $per ) {
		$m = $total * 30;
	} else {
		$m = $total;
	}
	return round( $m / $every, 2 );
}

function mmmd_rev_build() {
	global $wpdb;
	$rows = array();
	if ( ! function_exists( 'wcs_get_subscriptions' ) ) {
		return $rows;
	}
	@set_time_limit( 120 ); // phpcs:ignore
	$subs   = wcs_get_subscriptions( array( 'subscriptions_per_page' => -1, 'subscription_status' => 'any' ) );
	$users  = array();
	$survey = mmmd_rev_survey_answers();
	foreach ( $subs as $sub ) {
		$status = $sub->get_status();
		if ( in_array( $status, array( 'pending', 'draft', 'trash', 'checkout-draft' ), true ) ) {
			continue;
		}
		if ( mmmd_rev_is_excluded( $sub->get_billing_email() ) ) {
			continue;
		}
		$info    = array();
		$seg     = mmmd_rev_segment( $sub, $info );
		$created = mmmd_rev_ts( $sub, 'date_created' );
		$parent  = $sub->get_parent();
		$trial   = (bool) ( $sub->get_meta( '_mmmd_trial' ) || ( $parent && $parent->get_meta( '_mmmd_trial' ) ) || mmmd_rev_ts( $sub, 'trial_end' ) );

		// Money actually collected on this subscription (signup and renewals), net of refunds.
		$pays   = array();
		$unpaid = 0; // newest renewal that was never paid (a failed card)
		$orders = array();
		if ( $parent ) {
			$orders[] = $parent;
		}
		$switch = array();
		foreach ( $sub->get_related_orders( 'all', array( 'renewal', 'switch' ) ) as $o ) {
			if ( $o ) {
				$orders[] = $o;
			}
		}
		foreach ( $sub->get_related_orders( 'ids', 'switch' ) as $sid ) {
			$switch[ (int) $sid ] = 1;
		}
		$seen = array();
		foreach ( $orders as $o ) {
			$oid = $o->get_id();
			if ( isset( $seen[ $oid ] ) ) {
				continue;
			}
			$seen[ $oid ] = 1;
			$net          = (float) $o->get_total() - (float) $o->get_total_refunded();
			if ( $o->is_paid() || $o->has_status( array( 'completed', 'processing', 'refunded' ) ) ) {
				$paid_at = $o->get_date_paid() ? $o->get_date_paid()->getTimestamp() : ( $o->get_date_created() ? $o->get_date_created()->getTimestamp() : 0 );
				if ( (float) $o->get_total() > 0 && $paid_at ) {
					$pays[] = array( $paid_at, round( $net, 2 ), isset( $switch[ $oid ] ) ? 1 : 0 );
				}
			} elseif ( $o->has_status( array( 'failed', 'pending', 'on-hold', 'cancelled' ) ) && $o->get_date_created() ) {
				$unpaid = max( $unpaid, $o->get_date_created()->getTimestamp() );
			}
		}
		usort( $pays, function ( $a, $b ) { return $a[0] <=> $b[0]; } );
		$first_paid = $pays ? $pays[0][0] : 0;
		$periods    = count( array_filter( $pays, function ( $p ) { return ! $p[2]; } ) ); // signup + renewals, not upgrade top ups
		$last_pay   = $pays ? $pays[ count( $pays ) - 1 ][0] : 0;

		// A no card trial from early October could never be charged: left out of the funnel.
		$nocard = $trial && ! $first_paid && '' === (string) $sub->get_payment_method();

		// Active, not in a trial, but nothing charged yet (comped or credit): counts as paying from the start.
		$in_trial_now = function_exists( 'mmmd_sub_in_trial' ) ? mmmd_sub_in_trial( $sub ) : ( mmmd_rev_ts( $sub, 'trial_end' ) > time() );
		if ( ! $first_paid && ! $trial && in_array( $status, array( 'active', 'pending-cancel' ), true ) ) {
			$first_paid = $created;
		}

		// When it stopped paying.
		$end = 0;
		if ( in_array( $status, array( 'cancelled', 'expired' ), true ) ) {
			$end = mmmd_rev_ts( $sub, 'end' );
			$c   = mmmd_rev_ts( $sub, 'cancelled' );
			if ( ! $end || ( $c && $c > $end ) ) {
				$end = $end ? $end : $c;
			}
			if ( ! $end ) {
				$end = $sub->get_date_modified() ? $sub->get_date_modified()->getTimestamp() : time();
			}
		} elseif ( 'on-hold' === $status ) {
			$end = $unpaid ? $unpaid : ( $sub->get_date_modified() ? $sub->get_date_modified()->getTimestamp() : time() );
		}
		if ( $end && $first_paid && $end < $first_paid ) {
			$end = $first_paid;
		}

		// Why it ended.
		$reason = (string) $sub->get_meta( '_mmmd_cancel_reason' );
		$rnote  = wp_strip_all_tags( (string) $sub->get_meta( '_mmmd_cancel_note' ) );
		$rat    = (int) $sub->get_meta( '_mmmd_cancel_reason_at' );
		if ( '' === $reason && isset( $survey[ $sub->get_id() ] ) ) {
			$sv     = $survey[ $sub->get_id() ];
			$reason = $sv['k'];
			$rnote  = '' !== $rnote ? $rnote : $sv['n'];
			$rat    = $sv['at'];
		}
		$auto   = '';
		if ( $end || 'pending-cancel' === $status ) {
			if ( ! $first_paid ) {
				$auto = 'trial';
			} elseif ( 'on-hold' === $status || ( $unpaid && $unpaid >= $last_pay ) ) {
				$auto = 'card';
			} else {
				$auto = 'none';
			}
		}

		$uid = (int) $sub->get_user_id();
		if ( $uid && $trial ) {
			$users[ $uid ][] = count( $rows );
		}

		$rows[] = array(
			'id'  => $sub->get_id(),
			's'   => $seg,
			'c'   => $created,
			'fp'  => $first_paid,
			'e'   => $end,
			'sc'  => 'pending-cancel' === $status ? mmmd_rev_ts( $sub, 'end' ) : 0,
			'm'   => mmmd_rev_monthly( $sub ),
			'st'  => $status,
			't'   => $trial ? 1 : 0,
			'it'  => $in_trial_now && in_array( $status, array( 'active', 'pending-cancel' ), true ) ? 1 : 0,
			'nc'  => $nocard ? 1 : 0,
			'pay' => array_map( function ( $p ) { return array( $p[0], $p[1] ); }, $pays ),
			'pc'  => $periods,
			'cx'  => mmmd_rev_ts( $sub, 'cancelled' ),
			'r'   => $reason,
			'rn'  => $rnote,
			'ra'  => $rat,
			'a'   => $auto,
			'g'   => $info['grade'],
			'p'   => $info['plan'],
			'lv'  => $info['level'],
			'd1'  => 0,
			'd5'  => 0,
			'uid' => $uid,
		);
	}

	// Trial downloads, from the download log: anything on day 1, and 5 or more files during the trial.
	if ( $users && function_exists( 'mmmd_table' ) ) {
		$table = mmmd_table();
		$ids   = implode( ',', array_map( 'intval', array_keys( $users ) ) );
		$log   = $wpdb->get_results( "SELECT user_id, download_id, created_at FROM {$table} WHERE user_id IN ({$ids})" ); // phpcs:ignore
		$by    = array();
		foreach ( (array) $log as $l ) {
			$by[ (int) $l->user_id ][] = array( strtotime( get_gmt_from_date( $l->created_at ) . ' UTC' ), (string) $l->download_id );
		}
		foreach ( $users as $uid => $idxs ) {
			foreach ( $idxs as $i ) {
				$start = $rows[ $i ]['c'];
				$files = array();
				$day1  = 0;
				foreach ( isset( $by[ $uid ] ) ? $by[ $uid ] : array() as $d ) {
					if ( $d[0] >= $start - 600 && $d[0] <= $start + DAY_IN_SECONDS ) {
						$day1 = 1;
					}
					if ( $d[0] >= $start - 600 && $d[0] <= $start + 4 * DAY_IN_SECONDS ) {
						$files[ $d[1] ] = 1;
					}
				}
				$rows[ $i ]['d1'] = $day1;
				$rows[ $i ]['d5'] = count( $files ) >= 5 ? 1 : 0;
			}
		}
	}
	foreach ( $rows as $i => $r ) {
		unset( $rows[ $i ]['uid'] );
	}
	return $rows;
}

/* ---------------------------------------------------------------------------
 * Thinking Space members still on Circle (read only, from Circle's member list)
 * ------------------------------------------------------------------------ */
function mmmd_rev_circle_emails() {
	$c = get_transient( 'mmmd_rev_circle' );
	if ( is_array( $c ) ) {
		return $c;
	}
	$token = get_option( 'mmpp_circle_token' );
	if ( ! is_string( $token ) || '' === trim( $token ) ) {
		return null;
	}
	$h    = array( 'headers' => array( 'Authorization' => 'Bearer ' . trim( $token ), 'Accept' => 'application/json' ), 'timeout' => 30 );
	$base = 'https://app.circle.so/api/admin/v2/community_members';
	$out  = array();
	$page = 1;
	do {
		$r = wp_remote_get( $base . '?per_page=100&status=active&page=' . $page, $h );
		if ( is_wp_error( $r ) || 200 !== (int) wp_remote_retrieve_response_code( $r ) ) {
			return null;
		}
		$j = json_decode( wp_remote_retrieve_body( $r ), true );
		if ( ! is_array( $j ) ) {
			return null;
		}
		foreach ( (array) ( isset( $j['records'] ) ? $j['records'] : array() ) as $m ) {
			if ( ! empty( $m['deleted_at'] ) || ! empty( $m['is_deleted'] ) || ! empty( $m['admin'] ) ) {
				continue;
			}
			$e = strtolower( (string) ( isset( $m['email'] ) ? $m['email'] : '' ) );
			if ( '' === $e || mmmd_rev_is_excluded( $e ) ) {
				continue;
			}
			$out[ $e ] = isset( $m['created_at'] ) ? (int) strtotime( (string) $m['created_at'] ) : 0;
		}
		$more = ! empty( $j['has_next_page'] );
		$page++;
	} while ( $more && $page < 20 );
	set_transient( 'mmmd_rev_circle', $out, 6 * HOUR_IN_SECONDS );
	return $out;
}

function mmmd_rev_circle() {
	$emails = mmmd_rev_circle_emails();
	if ( ! is_array( $emails ) ) {
		return null;
	}
	// Members who already pay for The Thinking Space on the site are counted there, not here.
	$on_site = array();
	if ( function_exists( 'wcs_get_subscriptions' ) ) {
		$ts = mmmd_rev_ts_products();
		foreach ( wcs_get_subscriptions( array( 'subscriptions_per_page' => -1, 'subscription_status' => array( 'active', 'pending-cancel', 'on-hold' ) ) ) as $s ) {
			foreach ( $s->get_items() as $it ) {
				if ( in_array( (int) $it->get_product_id(), $ts, true ) ) {
					$on_site[ strtolower( $s->get_billing_email() ) ] = 1;
				}
			}
		}
	}
	$state = get_option( 'mmmd_rev_circle_state', array() );
	$state = is_array( $state ) ? $state : array();
	$prev  = isset( $state['emails'] ) ? (array) $state['emails'] : array();
	$left  = isset( $state['left'] ) ? (array) $state['left'] : array();
	$moved = isset( $state['moved'] ) ? (array) $state['moved'] : array();
	$now   = array_keys( $emails );
	foreach ( array_diff( $prev, $now ) as $gone ) {
		if ( isset( $on_site[ $gone ] ) ) {
			$moved[] = array( time(), md5( $gone ) );
		} else {
			$left[] = array( time(), md5( $gone ) );
		}
	}
	$changed = ( $prev !== $now ) || empty( $state['since'] );
	if ( $changed ) {
		update_option( 'mmmd_rev_circle_state', array( 'emails' => $now, 'left' => $left, 'moved' => $moved, 'since' => isset( $state['since'] ) ? $state['since'] : time() ), false );
	}
	$joins = array();
	$count = 0;
	$both  = 0;
	foreach ( $emails as $e => $since ) {
		if ( isset( $on_site[ $e ] ) ) {
			$both++;
			continue;
		}
		$count++;
		if ( $since ) {
			$joins[] = $since;
		}
	}
	$s = mmmd_rev_settings();
	return array(
		'count'  => $count,
		'both'   => $both,
		'joins'  => $joins,
		'left'   => array_map( function ( $l ) { return (int) $l[0]; }, $left ),
		'moved'  => count( $moved ),
		'since'  => isset( $state['since'] ) ? (int) $state['since'] : time(),
		'mrr'    => (float) $s['circle_mrr'],
		'note'   => (string) $s['circle_note'],
	);
}

/* ---------------------------------------------------------------------------
 * Payload (cached a couple of minutes, cleared whenever a subscription changes)
 * ------------------------------------------------------------------------ */
function mmmd_rev_payload( $force = false ) {
	$p = $force ? false : get_transient( MMMD_REV_CACHE );
	if ( is_array( $p ) ) {
		return $p;
	}
	$wait = null;
	if ( shortcode_exists( 'mmtsm_waitlist_count' ) ) {
		$txt  = do_shortcode( '[mmtsm_waitlist_count min="0" text="{count}"]' );
		$wait = preg_match( '/\d[\d,]*/', wp_strip_all_tags( $txt ), $m ) ? (int) str_replace( ',', '', $m[0] ) : null;
	}
	$p = array(
		'now'     => time(),
		'subs'    => mmmd_rev_build(),
		'circle'  => mmmd_rev_circle(),
		'reasons' => mmmd_rev_reasons(),
		'wait'    => $wait,
	);
	set_transient( MMMD_REV_CACHE, $p, 2 * MINUTE_IN_SECONDS );
	return $p;
}

function mmmd_rev_flush() {
	delete_transient( MMMD_REV_CACHE );
}
add_action( 'woocommerce_subscription_status_updated', 'mmmd_rev_flush' );
add_action( 'woocommerce_subscription_renewal_payment_complete', 'mmmd_rev_flush' );
add_action( 'woocommerce_subscription_payment_failed', 'mmmd_rev_flush' );
add_action( 'woocommerce_order_refunded', 'mmmd_rev_flush' );

add_action( 'wp_ajax_mmmd_rev_data', function () {
	if ( ! current_user_can( 'manage_woocommerce' ) ) {
		wp_send_json_error( 'no', 403 );
	}
	check_ajax_referer( 'mmmd_rev', 'n' );
	wp_send_json_success( mmmd_rev_payload( ! empty( $_GET['fresh'] ) ) ); // phpcs:ignore
} );

/* ---------------------------------------------------------------------------
 * Cancel reason box on a subscription's admin screen (only you see it)
 * ------------------------------------------------------------------------ */
add_action( 'add_meta_boxes', function () {
	$screens = array( 'shop_subscription' );
	if ( function_exists( 'wcs_get_page_screen_id' ) ) {
		$screens[] = wcs_get_page_screen_id( 'shop_subscription' );
	}
	foreach ( array_unique( $screens ) as $screen ) {
		add_meta_box( 'mmmd_cancel_reason', 'Why they left', 'mmmd_rev_reason_box', $screen, 'side', 'default' );
	}
} );

function mmmd_rev_reason_box( $post_or_sub ) {
	$sub = $post_or_sub instanceof WC_Subscription ? $post_or_sub : ( function_exists( 'wcs_get_subscription' ) ? wcs_get_subscription( is_object( $post_or_sub ) ? $post_or_sub->ID : $post_or_sub ) : null );
	if ( ! $sub ) {
		return;
	}
	$cur  = (string) $sub->get_meta( '_mmmd_cancel_reason' );
	$note = (string) $sub->get_meta( '_mmmd_cancel_note' );
	wp_nonce_field( 'mmmd_cancel_reason', 'mmmd_cancel_reason_nonce' );
	echo '<p style="margin-top:0">If they told you why they left (an email or a message), pick it here and it shows up on your Revenue page right away.</p>';
	echo '<select name="mmmd_cancel_reason" style="width:100%"><option value="">Not known</option>';
	foreach ( mmmd_rev_reasons() as $k => $label ) {
		echo '<option value="' . esc_attr( $k ) . '"' . selected( $cur, $k, false ) . '>' . esc_html( $label ) . '</option>';
	}
	echo '</select>';
	echo '<p><label for="mmmd_cancel_note">What they said (optional)</label><textarea id="mmmd_cancel_note" name="mmmd_cancel_note" rows="3" style="width:100%">' . esc_textarea( $note ) . '</textarea></p>';
}

add_action( 'woocommerce_process_shop_subscription_meta', function ( $sub_id ) {
	if ( ! isset( $_POST['mmmd_cancel_reason_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mmmd_cancel_reason_nonce'] ) ), 'mmmd_cancel_reason' ) ) {
		return;
	}
	if ( ! current_user_can( 'manage_woocommerce' ) || ! function_exists( 'wcs_get_subscription' ) ) {
		return;
	}
	$sub = wcs_get_subscription( $sub_id );
	if ( ! $sub ) {
		return;
	}
	$r    = isset( $_POST['mmmd_cancel_reason'] ) ? sanitize_key( wp_unslash( $_POST['mmmd_cancel_reason'] ) ) : '';
	$note = isset( $_POST['mmmd_cancel_note'] ) ? sanitize_textarea_field( wp_unslash( $_POST['mmmd_cancel_note'] ) ) : '';
	$old  = (string) $sub->get_meta( '_mmmd_cancel_reason' );
	if ( '' === $r || ! isset( mmmd_rev_reasons()[ $r ] ) ) {
		$sub->delete_meta_data( '_mmmd_cancel_reason' );
		$sub->delete_meta_data( '_mmmd_cancel_reason_at' );
	} else {
		$sub->update_meta_data( '_mmmd_cancel_reason', $r );
		if ( $old !== $r ) {
			$sub->update_meta_data( '_mmmd_cancel_reason_at', time() );
		}
	}
	if ( '' === $note ) {
		$sub->delete_meta_data( '_mmmd_cancel_note' );
	} else {
		$sub->update_meta_data( '_mmmd_cancel_note', $note );
	}
	$sub->save_meta_data();
	mmmd_rev_flush();
}, 50 );

/* ---------------------------------------------------------------------------
 * The admin page
 * ------------------------------------------------------------------------ */
add_action( 'admin_menu', function () {
	$hook = add_menu_page( 'Revenue', 'Revenue', 'manage_woocommerce', 'mmmd-revenue', 'mmmd_rev_page', 'dashicons-chart-area', 3 );
	add_action( 'load-' . $hook, function () {
		remove_all_actions( 'admin_notices' );
		remove_all_actions( 'all_admin_notices' );
		if ( isset( $_POST['mmmd_rev_save'] ) && check_admin_referer( 'mmmd_rev_settings' ) && current_user_can( 'manage_woocommerce' ) ) {
			$s                = mmmd_rev_settings();
			$s['circle_mrr']  = max( 0, (float) ( isset( $_POST['circle_mrr'] ) ? wp_unslash( $_POST['circle_mrr'] ) : 0 ) );
			$s['circle_note'] = sanitize_text_field( wp_unslash( isset( $_POST['circle_note'] ) ? $_POST['circle_note'] : '' ) );
			$s['exclude']     = sanitize_textarea_field( wp_unslash( isset( $_POST['exclude'] ) ? $_POST['exclude'] : '' ) );
			update_option( 'mmmd_rev_settings', $s, false );
			delete_transient( 'mmmd_rev_circle' );
			mmmd_rev_flush();
			wp_safe_redirect( admin_url( 'admin.php?page=mmmd-revenue&saved=1' ) );
			exit;
		}
	} );
} );

/* A link from the small dashboard box to the full page. */
add_action( 'admin_footer-index.php', function () {
	if ( ! current_user_can( 'manage_woocommerce' ) ) {
		return;
	}
	$url = esc_url( admin_url( 'admin.php?page=mmmd-revenue' ) );
	echo "<script>(function(){var b=document.querySelector('#mmmd_weekly .inside');if(!b)return;var p=document.createElement('p');p.style.margin='10px 0 0';p.innerHTML='<a class=\"button button-primary\" href=\"{$url}\">Open your Revenue dashboard</a>';b.appendChild(p);})();</script>";
} );

function mmmd_rev_page() {
	if ( ! current_user_can( 'manage_woocommerce' ) ) {
		return;
	}
	$s     = mmmd_rev_settings();
	$font  = content_url( 'uploads/elementor/google-fonts/css/elementor-gf-local-outfit.min.css' );
	$logo  = content_url( 'uploads/2020/04/cropped-New-Logo.png' );
	$ajax  = admin_url( 'admin-ajax.php' );
	$nonce = wp_create_nonce( 'mmmd_rev' );
	$first = mmmd_rev_payload();
	?>
<link rel="stylesheet" href="<?php echo esc_url( $font ); ?>">
<div class="mmrev" id="mmrev">
	<style>
	#wpcontent{padding-left:0}#wpbody-content{padding-bottom:0}#wpfooter{display:none}
	.mmrev{--deep:#397E83;--teal:#5FA6A9;--aqua:#77CDD0;--mint:#A3D3D1;--sea:#C9E5DE;--mist:#F2FAFA;--pink:#ED758A;--rose:#DE8199;--blush:#F297AE;--peach:#F0BBB8;--sun:#FBEA81;--butter:#F8EDB6;--ink:#1F2A2A;--ink2:#3f4a4b;--soft:#7a8687;--line:#e8ecec;
		--up:#24806F;--upbg:#E2F4EF;--down:#C2476A;--downbg:#FCE7ED;--warn:#8A6A00;--warnbg:#FFF6CC;
		font-family:Outfit,system-ui,sans-serif;color:var(--ink);background:linear-gradient(180deg,#F2FAFA 0%,#fbfdfd 340px,#fff 100%);min-height:100vh;padding:28px 32px 60px;box-sizing:border-box}
	.mmrev *{box-sizing:border-box}
	.mmrev h1,.mmrev h2,.mmrev h3{font-family:Outfit,system-ui,sans-serif;color:var(--ink);margin:0}
	.mr-top{display:flex;align-items:center;gap:18px;flex-wrap:wrap;margin-bottom:22px}
	.mr-top img{height:54px;width:auto}
	.mr-title h1{font-size:32px;font-weight:700;line-height:1.15;padding:0}
	.mr-title h1 span{background:linear-gradient(transparent 62%,var(--sun) 62%);padding:0 4px}
	.mr-title p{margin:4px 0 0;color:var(--soft);font-size:15px}
	.mr-live{margin-left:auto;display:flex;align-items:center;gap:8px;font-size:13px;color:var(--soft);background:#fff;border:1px solid var(--line);border-radius:999px;padding:7px 14px}
	.mr-dot{width:9px;height:9px;border-radius:50%;background:var(--aqua);box-shadow:0 0 0 0 rgba(119,205,208,.7);animation:mrp 2s infinite}
	@keyframes mrp{0%{box-shadow:0 0 0 0 rgba(119,205,208,.7)}70%{box-shadow:0 0 0 9px rgba(119,205,208,0)}100%{box-shadow:0 0 0 0 rgba(119,205,208,0)}}
	.mr-bar{display:flex;gap:14px;flex-wrap:wrap;align-items:center;margin-bottom:22px}
	.mr-pills{display:inline-flex;background:#fff;border:1px solid var(--line);border-radius:999px;padding:4px;gap:2px;flex-wrap:wrap}
	.mr-pills button{font-family:inherit;font-size:14px;font-weight:600;border:0;background:transparent;color:var(--ink2);border-radius:999px;padding:9px 18px;cursor:pointer;transition:all .15s}
	.mr-pills button:hover{background:var(--mist)}
	.mr-pills.seg button.on{background:var(--pink);color:#fff;box-shadow:0 4px 12px rgba(237,117,138,.28)}
	.mr-pills.per button.on{background:var(--deep);color:#fff;box-shadow:0 4px 12px rgba(57,126,131,.25)}
	.mr-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px}
	@media(max-width:1200px){.mr-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
	@media(max-width:700px){.mr-grid{grid-template-columns:1fr}.mmrev{padding:18px 14px 40px}}
	.mr-card{background:#fff;border:1px solid var(--line);border-radius:18px;padding:18px 20px 16px;position:relative;overflow:hidden;box-shadow:0 6px 22px rgba(31,42,42,.05)}
	.mr-card:before{content:"";position:absolute;left:0;top:0;bottom:0;width:5px;background:var(--acc,var(--mint))}
	.mr-card .k{font-size:12px;letter-spacing:.08em;text-transform:uppercase;font-weight:600;color:var(--soft)}
	.mr-card .v{font-size:34px;font-weight:700;line-height:1.15;margin:6px 0 6px;color:var(--ink)}
	.mr-card .d{font-size:12.5px;color:var(--soft);line-height:1.45}
	.mr-chip{display:inline-flex;align-items:center;gap:4px;font-size:12.5px;font-weight:600;border-radius:999px;padding:3px 10px;margin-bottom:8px}
	.mr-chip.good{color:var(--up);background:var(--upbg)}.mr-chip.bad{color:var(--down);background:var(--downbg)}.mr-chip.flat{color:var(--soft);background:#f1f3f3}
	.mr-card.hero{background:linear-gradient(135deg,#397E83 0%,#5FA6A9 100%);border:0;color:#fff}
	.mr-card.hero:before{display:none}.mr-card.hero .k,.mr-card.hero .d{color:rgba(255,255,255,.82)}.mr-card.hero .v{color:#fff;font-size:40px}
	.mr-card.hero .mr-chip.good{background:rgba(255,255,255,.2);color:#fff}.mr-card.hero .mr-chip.bad{background:#FCE7ED;color:var(--down)}.mr-card.hero .mr-chip.flat{background:rgba(255,255,255,.18);color:#fff}
	.mr-card.warn{background:var(--warnbg);border-color:#F3E3A0}.mr-card.warn:before{background:#E8C547}
	.mr-sec{margin-top:30px}
	.mr-sec>h2{font-size:22px;font-weight:700;margin-bottom:4px}
	.mr-sec>p.sub{color:var(--soft);margin:0 0 14px;font-size:14.5px}
	.mr-two{display:grid;grid-template-columns:1.35fr 1fr;gap:16px}
	@media(max-width:1100px){.mr-two{grid-template-columns:1fr}}
	.mr-panel{background:#fff;border:1px solid var(--line);border-radius:18px;padding:20px 22px;box-shadow:0 6px 22px rgba(31,42,42,.05)}
	.mr-panel h3{font-size:17px;font-weight:700;margin-bottom:2px}
	.mr-panel .sub{color:var(--soft);font-size:13.5px;margin:0 0 12px}
	.mr-svg{width:100%;height:auto;display:block;overflow:visible}
	.mr-svg text{font-family:Outfit,system-ui,sans-serif}
	.mr-legend{display:flex;flex-wrap:wrap;gap:8px 16px;font-size:13px;color:var(--ink2);margin-top:8px}
	.mr-legend i{display:inline-block;width:11px;height:11px;border-radius:3px;margin-right:6px;vertical-align:-1px}
	.mr-tip{position:fixed;pointer-events:none;background:var(--ink);color:#fff;font-size:12.5px;padding:7px 10px;border-radius:9px;z-index:99999;opacity:0;transition:opacity .1s;white-space:nowrap;font-family:Outfit,system-ui,sans-serif}
	.mr-funnel .row{display:grid;grid-template-columns:230px 1fr 92px;gap:14px;align-items:center;margin:8px 0}
	@media(max-width:800px){.mr-funnel .row{grid-template-columns:1fr}}
	.mr-funnel .lab{font-size:14px;font-weight:600;color:var(--ink2)}
	.mr-funnel .lab small{display:block;font-weight:400;color:var(--soft);font-size:12px}
	.mr-funnel .track{background:var(--mist);border-radius:999px;height:30px;position:relative;overflow:hidden}
	.mr-funnel .fill{height:100%;border-radius:999px;display:flex;align-items:center;padding-left:12px;color:#fff;font-weight:700;font-size:13.5px;min-width:34px;transition:width .6s ease}
	.mr-funnel .num{text-align:right;font-size:13px}
	.mr-funnel .num b{display:block;font-size:16px}
	.mr-funnel .drop{font-size:12px;color:var(--down);margin:-2px 0 2px 244px}
	@media(max-width:800px){.mr-funnel .drop{margin-left:0}}
	.mr-notes{list-style:none;margin:0;padding:0;max-height:270px;overflow:auto}
	.mr-notes li{border-top:1px solid var(--line);padding:10px 2px;font-size:13.5px;color:var(--ink2)}
	.mr-notes li:first-child{border-top:0}
	.mr-notes .tag{display:inline-block;border-radius:999px;padding:2px 9px;font-size:12px;font-weight:600;margin-right:6px;color:#fff}
	.mr-strip{display:flex;gap:16px;flex-wrap:wrap;background:#fff;border:1px dashed var(--mint);border-radius:18px;padding:16px 20px;margin-bottom:16px;align-items:center}
	.mr-strip .it{min-width:150px}.mr-strip .it b{display:block;font-size:24px}.mr-strip .it span{font-size:12.5px;color:var(--soft)}
	.mr-strip .txt{flex:1;min-width:240px;font-size:13.5px;color:var(--ink2)}
	.mr-prog{height:10px;background:var(--mist);border-radius:999px;overflow:hidden;margin-top:6px}.mr-prog i{display:block;height:100%;background:linear-gradient(90deg,var(--aqua),var(--deep))}
	.mr-empty{color:var(--soft);font-size:14px;padding:26px 0;text-align:center}
	.mr-set{margin-top:34px}.mr-set summary{cursor:pointer;color:var(--soft);font-size:14px}
	.mr-set form{background:#fff;border:1px solid var(--line);border-radius:18px;padding:18px 20px;margin-top:10px;max-width:720px}
	.mr-set label{display:block;font-weight:600;margin:10px 0 4px}.mr-set input[type=text],.mr-set input[type=number],.mr-set textarea{width:100%;border-radius:10px;border:1px solid var(--line);padding:8px 10px;font-family:inherit}
	.mr-set .button-primary{background:var(--deep);border-color:var(--deep);border-radius:999px;padding:4px 18px;margin-top:12px}
	.mr-saved{background:var(--upbg);color:var(--up);border-radius:12px;padding:10px 14px;margin-bottom:14px;font-weight:600}
	</style>

	<div class="mr-top">
		<img src="<?php echo esc_url( $logo ); ?>" alt="Markers and Minions">
		<div class="mr-title"><h1>Your <span>recurring revenue</span></h1><p>Subscriptions and The Thinking Space in one place. Only you can see this page.</p></div>
		<div class="mr-live"><span class="mr-dot"></span><span id="mr-upd">Live</span></div>
	</div>
	<?php if ( isset( $_GET['saved'] ) ) : // phpcs:ignore ?>
		<div class="mr-saved">Saved. The numbers below now use your new settings.</div>
	<?php endif; ?>

	<div class="mr-bar">
		<div class="mr-pills seg" id="mr-seg">
			<button data-v="all">Everything</button><button data-v="resource" class="on">Resource subscription</button><button data-v="ts">The Thinking Space</button>
		</div>
		<div class="mr-pills per" id="mr-per">
			<button data-v="7">Last 7 days</button><button data-v="30" class="on">Last 30 days</button><button data-v="90">Last 90 days</button><button data-v="365">Last 12 months</button>
		</div>
	</div>

	<div id="mr-circle"></div>
	<div class="mr-grid" id="mr-cards"></div>

	<div class="mr-sec">
		<h2>How it's moving</h2>
		<p class="sub">Monthly recurring revenue over time, and how much each month added or lost.</p>
		<div class="mr-two">
			<div class="mr-panel"><h3>Monthly recurring revenue</h3><p class="sub" id="mr-mrr-sub"></p><div id="mr-mrr"></div></div>
			<div class="mr-panel"><h3>Added vs lost each month</h3><p class="sub">New members' MRR above the line, members who left below it.</p><div id="mr-move"></div>
				<div class="mr-legend"><span><i style="background:var(--aqua)"></i>Added</span><span><i style="background:var(--rose)"></i>Lost</span><span><i style="background:var(--ink)"></i>Net</span></div></div>
		</div>
	</div>

	<div class="mr-sec">
		<h2>Where you lose people</h2>
		<p class="sub" id="mr-fun-sub"></p>
		<div class="mr-two">
			<div class="mr-panel mr-funnel"><h3 id="mr-fun-title">From free trial to loyal member</h3><p class="sub" id="mr-fun-note"></p><div id="mr-funnel"></div></div>
			<div class="mr-panel"><h3>Who's paying now</h3><p class="sub" id="mr-mix-sub">Paying members by grade and plan.</p><div id="mr-mix"></div></div>
		</div>
	</div>

	<div class="mr-sec">
		<h2>Why people leave</h2>
		<p class="sub">Updates by itself when a reason comes in. Card failures are counted automatically.</p>
		<div class="mr-two">
			<div class="mr-panel"><h3>Paying members who left</h3><p class="sub" id="mr-why-sub"></p><div id="mr-why"></div></div>
			<div class="mr-panel"><h3>Free trials that cancelled</h3><p class="sub" id="mr-whytr-sub"></p><div id="mr-whytr"></div></div>
		</div>
		<div class="mr-two" style="margin-top:16px">
			<div class="mr-panel"><h3>Paying members, month by month</h3><p class="sub">Why paying members left, by the month they cancelled.</p><div id="mr-whyt"></div><div class="mr-legend" id="mr-whyl"></div></div>
			<div class="mr-panel"><h3>In their words</h3><p class="sub">What people typed when they cancelled, newest first.</p><ul class="mr-notes" id="mr-notes"></ul></div>
		</div>
	</div>

	<details class="mr-set">
		<summary>Dashboard settings</summary>
		<form method="post">
			<?php wp_nonce_field( 'mmmd_rev_settings' ); ?>
			<label for="circle_mrr">Monthly revenue still billed through Circle (estimate)</label>
			<input type="number" step="1" min="0" id="circle_mrr" name="circle_mrr" value="<?php echo esc_attr( $s['circle_mrr'] ); ?>">
			<label for="circle_note">Where that number came from</label>
			<input type="text" id="circle_note" name="circle_note" value="<?php echo esc_attr( $s['circle_note'] ); ?>">
			<label for="exclude">Leave these accounts out (your own and test emails, one per line, matched from the start of the email)</label>
			<textarea id="exclude" name="exclude" rows="4"><?php echo esc_textarea( $s['exclude'] ); ?></textarea>
			<button class="button button-primary" name="mmmd_rev_save" value="1">Save settings</button>
		</form>
	</details>
	<div class="mr-tip" id="mr-tip"></div>
</div>
<script>
(function(){
var AJAX=<?php echo wp_json_encode( $ajax ); ?>, NONCE=<?php echo wp_json_encode( $nonce ); ?>;
var D=<?php echo wp_json_encode( $first ); ?>;
var SEG='resource', PER=30, DAY=86400;
var C={deep:'#397E83',teal:'#5FA6A9',aqua:'#77CDD0',mint:'#A3D3D1',sea:'#C9E5DE',mist:'#F2FAFA',pink:'#ED758A',rose:'#DE8199',blush:'#F297AE',peach:'#F0BBB8',sun:'#E8C547',ink:'#1F2A2A',soft:'#7a8687',line:'#e8ecec',up:'#24806F',down:'#C2476A'};
var RC={price:C.pink,not_using:C.teal,school:C.deep,grade:'#9C7BC4',missing:C.sun,'break':C.aqua,tech:'#E79A5E',try:C.blush,short:'#7FB8E6',found:'#C98BB9',other:C.peach,card:'#B9C2C3',none:'#DCE2E2',trial:C.mint};
var RL=Object.assign({},D.reasons,{card:'Card failed',none:'No reason given',trial:'No reason given'});
var GRC=['','#77CDD0','#ED758A','#5FA6A9','#F297AE','#397E83','#E8C547','#A3D3D1'];

function $(id){return document.getElementById(id)}
function money(v,dec){v=v||0;return (v<0?'-':'')+'$'+Math.abs(v).toLocaleString('en-US',{minimumFractionDigits:dec?2:0,maximumFractionDigits:dec?2:0})}
function pct(v){return (v*100).toFixed(1)+'%'}
function esc(s){var d=document.createElement('div');d.textContent=s==null?'':String(s);return d.innerHTML}
function subs(){return D.subs.filter(function(r){return SEG==='all'||r.s===SEG})}
function payingAt(r,t){return r.fp&&r.fp<=t&&(!r.e||r.e>t)}
function mrrAt(list,t){var m=0,n=0;list.forEach(function(r){if(payingAt(r,t)){m+=r.m;n++}});return {m:m,n:n}}
function circ(){return (SEG==='ts'||SEG==='all')&&D.circle?D.circle:null}

function stats(list,from,to){
	var a=mrrAt(list,from), b=mrrAt(list,to), o={};
	o.mrr=b.m;o.active=b.n;o.mrr0=a.m;o.active0=a.n;
	o.net=0;list.forEach(function(r){(r.pay||[]).forEach(function(p){if(p[0]>=from&&p[0]<to)o.net+=p[1]})});
	o.newN=0;o.newM=0;o.lostN=0;o.lostM=0;o.chN=0;o.chM=0;
	list.forEach(function(r){
		if(r.fp&&r.fp>=from&&r.fp<to){o.newN++;o.newM+=r.m}
		if(r.e&&r.fp&&r.e>=from&&r.e<to&&r.e>r.fp){o.lostN++;o.lostM+=r.m;if(r.fp<=from){o.chN++;o.chM+=r.m}}
	});
	o.move=o.newM-o.lostM;
	o.churn=o.active0?o.chN/o.active0:0;o.rchurn=o.mrr0?o.chM/o.mrr0:0;
	o.arpu=o.active?o.mrr/o.active:0;
	return o;
}
function ltv(list,now){
	var s=stats(list,now-90*DAY,now),m=s.churn/3;
	return m>0?s.arpu/m:null;
}
function chip(cur,prev,lowerGood,label){
	if(!prev&&!cur)return '<span class="mr-chip flat">No change '+label+'</span>';
	if(!prev)return '<span class="mr-chip '+(lowerGood?'bad':'good')+'">New '+label+'</span>';
	var c=(cur-prev)/Math.abs(prev);
	if(Math.abs(c)<0.0005)return '<span class="mr-chip flat">No change '+label+'</span>';
	var up=c>0, good=lowerGood?!up:up;
	return '<span class="mr-chip '+(good?'good':'bad')+'">'+(up?'&#9650; ':'&#9660; ')+Math.abs(c*100).toFixed(1)+'% '+label+'</span>';
}
function card(k,v,ch,d,acc,cls){return '<div class="mr-card '+(cls||'')+'" style="--acc:'+(acc||C.mint)+'"><div class="k">'+k+'</div><div class="v">'+v+'</div>'+(ch||'')+'<div class="d">'+d+'</div></div>'}

function drawCards(){
	var list=subs(), now=D.now, from=now-PER*DAY, pfrom=from-PER*DAY;
	var s=stats(list,from,now), p=stats(list,pfrom,from), L=ltv(list,now);
	var lab='vs prior '+(PER===365?'12 months':PER+' days');
	var setc=list.filter(function(r){return r.st==='pending-cancel'&&!r.it}), setM=setc.reduce(function(a,r){return a+r.m},0);
	var trials=list.filter(function(r){return r.it}).length;
	var hold=list.filter(function(r){return r.st==='on-hold'&&r.fp}).length;
	var h='';
	h+=card('MRR',money(s.mrr),chip(s.mrr,s.mrr0,false,lab),'Monthly recurring revenue from paying members. Annual plans count as one twelfth a month.',C.deep,'hero');
	h+=card('ARR',money(s.mrr*12),chip(s.mrr,s.mrr0,false,lab),'MRR times 12, what a year looks like at today\'s pace.',C.teal);
	h+=card('Active members',s.active,chip(s.active,s.active0,false,lab),'Paying right now, including anyone set to cancel later.',C.aqua);
	h+=card('ARPU',money(s.arpu,true),chip(s.arpu,s.active0?s.mrr0/s.active0:0,false,lab),'Average monthly revenue per paying member.',C.mint);
	h+=card('Net revenue',money(s.net),chip(s.net,p.net,false,lab),'Money actually collected from these plans this period, after refunds.',C.deep);
	h+=card('New members',s.newN,chip(s.newN,p.newN,false,lab),'Started paying this period, adding '+money(s.newM)+' MRR.',C.aqua);
	h+=card('Members lost',s.lostN,chip(s.lostN,p.lostN,true,lab),'Stopped paying this period, losing '+money(s.lostM)+' MRR.',C.rose);
	h+=card('Net MRR movement',(s.move>=0?'+':'')+money(s.move),'<span class="mr-chip '+(s.move>0?'good':(s.move<0?'bad':'flat'))+'">'+(s.move>0?'Growing':(s.move<0?'Shrinking':'Holding steady'))+'</span>','New MRR minus lost MRR.',s.move>=0?C.aqua:C.rose);
	h+=card('Member churn',pct(s.churn),chip(s.churn,p.churn,true,lab),'Members paying at the start of the period who left.',C.rose);
	h+=card('Revenue churn',pct(s.rchurn),chip(s.rchurn,p.rchurn,true,lab),'Share of starting MRR that was lost.',C.blush);
	h+=card('LTV',L===null?'Too soon':money(L),'','ARPU divided by monthly churn over the last 90 days. What an average member is worth.',C.teal);
	h+=card('Set to cancel',setc.length,setM?'<span class="mr-chip bad">'+money(setM)+' MRR at risk</span>':'','Still paying, but cancelled at the end of their period.',C.sun,setc.length?'warn':'');
	if(SEG!=='ts'){h+=card('In free trial now',trials,'','Trials still running today.',C.mint);}
	h+=card('Waiting on payment',hold,hold?'<span class="mr-chip bad">Card problem</span>':'','On hold because a renewal didn\'t go through.',C.sun,hold?'warn':'');
	$('mr-cards').innerHTML=h;

	var c=circ(), ch='';
	if(c&&(SEG==='ts'||SEG==='all')){
		var site=list.filter(function(r){return r.s==='ts'&&payingAt(r,now)}).length, tot=c.count+site+c.both;
		var share=tot?Math.round((site+c.both)/tot*100):0;
		ch='<div class="mr-strip"><div class="it"><b>'+c.count+'</b><span>Members still on Circle</span></div><div class="it"><b>'+money(c.mrr)+'</b><span>Estimated monthly revenue on Circle</span></div><div class="it"><b>'+(site+c.both)+'</b><span>Paying on your site</span></div>'
		+'<div class="txt">Circle doesn\'t share what members pay, so the Circle number is your estimate ('+esc(c.note)+') and isn\'t in the cards below. Members move into the cards as their billing moves to your site.<div class="mr-prog"><i style="width:'+share+'%"></i></div><span style="font-size:12px;color:#7a8687">'+share+'% moved to your site</span></div></div>';
	}
	$('mr-circle').innerHTML=ch;
}

/* ---------- charts ---------- */
var tip;function showTip(e,html){tip=tip||$('mr-tip');tip.innerHTML=html;tip.style.opacity=1;tip.style.left=(e.clientX+14)+'px';tip.style.top=(e.clientY-10)+'px'}
function hideTip(){if(tip)tip.style.opacity=0}
function bindTips(el){el.querySelectorAll('[data-tip]').forEach(function(n){n.addEventListener('mousemove',function(e){showTip(e,n.getAttribute('data-tip'))});n.addEventListener('mouseleave',hideTip)})}
function monthStarts(n){var out=[],d=new Date(D.now*1000);d=new Date(d.getFullYear(),d.getMonth(),1);for(var i=n-1;i>=0;i--){out.push(new Date(d.getFullYear(),d.getMonth()-i,1))}return out}
function mname(d){return d.toLocaleString('en-US',{month:'short'})}
function firstData(list){var f=D.now;list.forEach(function(r){if(r.c&&r.c<f)f=r.c});return f}

function drawMRR(){
	var list=subs(), start=firstData(list), pts=[], step, n;
	var span=(D.now-start)/DAY;
	if(span<=200){step=7*DAY;n=Math.min(52,Math.ceil(span/7)+1);for(var i=n-1;i>=0;i--){var t=D.now-i*step;pts.push({t:t,l:new Date(t*1000).toLocaleString('en-US',{month:'short',day:'numeric'})})}$('mr-mrr-sub').textContent='Week by week since your first subscription. It switches to months once there\'s more history.'}
	else{monthStarts(12).forEach(function(d,ix,a){var t=(ix===a.length-1)?D.now:new Date(a[ix+1]).getTime()/1000;pts.push({t:t,l:mname(d)})});$('mr-mrr-sub').textContent='At the end of each month, last 12 months.'}
	pts.forEach(function(p){var v=mrrAt(list,p.t);p.v=v.m;p.n=v.n});
	var W=640,H=260,pl=52,pr=14,pt=14,pb=34,max=Math.max.apply(null,pts.map(function(p){return p.v}))||100;
	var nice=Math.pow(10,Math.floor(Math.log10(max)));max=Math.ceil(max/nice*1.15)*nice;
	var x=function(i){return pl+(pts.length<2?0:i*(W-pl-pr)/(pts.length-1))}, y=function(v){return pt+(H-pt-pb)*(1-v/max)};
	var s='<svg class="mr-svg" viewBox="0 0 '+W+' '+H+'"><defs><linearGradient id="mrg" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="'+C.aqua+'" stop-opacity=".45"/><stop offset="1" stop-color="'+C.aqua+'" stop-opacity="0"/></linearGradient></defs>';
	for(var g=0;g<=4;g++){var gv=max*g/4,gy=y(gv);s+='<line x1="'+pl+'" x2="'+(W-pr)+'" y1="'+gy+'" y2="'+gy+'" stroke="'+C.line+'"/><text x="'+(pl-8)+'" y="'+(gy+4)+'" text-anchor="end" font-size="11" fill="'+C.soft+'">'+money(gv)+'</text>'}
	var line=pts.map(function(p,i){return (i?'L':'M')+x(i)+' '+y(p.v)}).join(' ');
	s+='<path d="'+line+' L'+x(pts.length-1)+' '+y(0)+' L'+x(0)+' '+y(0)+' Z" fill="url(#mrg)"/>';
	s+='<path d="'+line+'" fill="none" stroke="'+C.deep+'" stroke-width="3" stroke-linejoin="round" stroke-linecap="round"/>';
	var every=Math.ceil(pts.length/8);
	pts.forEach(function(p,i){
		if(i%every===0||i===pts.length-1)s+='<text x="'+x(i)+'" y="'+(H-10)+'" text-anchor="middle" font-size="11" fill="'+C.soft+'">'+p.l+'</text>';
		var last=i===pts.length-1;
		s+='<circle cx="'+x(i)+'" cy="'+y(p.v)+'" r="'+(last?6:4)+'" fill="'+(last?C.pink:'#fff')+'" stroke="'+(last?'#fff':C.deep)+'" stroke-width="2.5" data-tip="'+p.l+': <b>'+money(p.v)+'</b> MRR, '+p.n+' members"/>';
	});
	$('mr-mrr').innerHTML=s+'</svg>';bindTips($('mr-mrr'));
}

function drawMove(){
	var list=subs(), ms=monthStarts(6), W=520,H=260,pl=52,pr=10,pt=14,pb=34, bars=[];
	ms.forEach(function(d,i){var f=d.getTime()/1000,t=i<ms.length-1?ms[i+1].getTime()/1000:D.now+1,s=stats(list,f,t);bars.push({l:mname(d),a:s.newM,b:s.lostM,an:s.newN,bn:s.lostN})});
	var max=Math.max.apply(null,bars.map(function(b){return Math.max(b.a,b.b)}))||50;max*=1.15;
	var mid=pt+(H-pt-pb)/2, sc=(H-pt-pb)/2/max, bw=(W-pl-pr)/bars.length;
	var s='<svg class="mr-svg" viewBox="0 0 '+W+' '+H+'">';
	s+='<text x="'+(pl-8)+'" y="'+(pt+8)+'" text-anchor="end" font-size="11" fill="'+C.soft+'">+'+money(max)+'</text><text x="'+(pl-8)+'" y="'+(mid+4)+'" text-anchor="end" font-size="11" fill="'+C.soft+'">$0</text><text x="'+(pl-8)+'" y="'+(H-pb)+'" text-anchor="end" font-size="11" fill="'+C.soft+'">-'+money(max)+'</text>';
	s+='<line x1="'+pl+'" x2="'+(W-pr)+'" y1="'+mid+'" y2="'+mid+'" stroke="'+C.soft+'" stroke-opacity=".4"/>';
	var net=[];
	bars.forEach(function(b,i){var cx=pl+bw*i+bw/2,w=Math.min(46,bw*.55);
		s+='<rect x="'+(cx-w/2)+'" y="'+(mid-b.a*sc)+'" width="'+w+'" height="'+Math.max(b.a*sc,b.a?2:0)+'" rx="7" fill="'+C.aqua+'" data-tip="'+b.l+': <b>+'+money(b.a)+'</b> from '+b.an+' new"/>';
		s+='<rect x="'+(cx-w/2)+'" y="'+mid+'" width="'+w+'" height="'+Math.max(b.b*sc,b.b?2:0)+'" rx="7" fill="'+C.rose+'" data-tip="'+b.l+': <b>-'+money(b.b)+'</b> from '+b.bn+' who left"/>';
		s+='<text x="'+cx+'" y="'+(H-10)+'" text-anchor="middle" font-size="11" fill="'+C.soft+'">'+b.l+'</text>';
		net.push([cx,mid-(b.a-b.b)*sc,b]);
	});
	s+='<path d="'+net.map(function(p,i){return (i?'L':'M')+p[0]+' '+p[1]}).join(' ')+'" fill="none" stroke="'+C.ink+'" stroke-width="2" stroke-dasharray="4 4"/>';
	net.forEach(function(p){var v=p[2].a-p[2].b;s+='<circle cx="'+p[0]+'" cy="'+p[1]+'" r="4.5" fill="'+(v>=0?C.up:C.down)+'" stroke="#fff" stroke-width="2" data-tip="'+p[2].l+' net: <b>'+(v>=0?'+':'')+money(v)+'</b>"/>'});
	$('mr-move').innerHTML=s+'</svg>';bindTips($('mr-move'));
}

function funnelRow(lab,small,n,base,col,dropTxt){
	var w=base?Math.max(4,n/base*100):0;
	return (dropTxt?'<div class="drop">'+dropTxt+'</div>':'')+'<div class="row"><div class="lab">'+lab+(small?'<small>'+small+'</small>':'')+'</div><div class="track"><div class="fill" style="width:'+w+'%;background:'+col+'">'+(base?Math.round(n/base*100)+'%':'')+'</div></div><div class="num"><b>'+n+'</b>'+(base?'of '+base:'')+'</div></div>';
}
function drawFunnel(){
	var now=D.now, from=now-PER*DAY, h='';
	var cols=[C.deep,C.teal,C.aqua,C.mint,C.blush,C.pink];
	if(SEG==='ts'){
		$('mr-fun-title').textContent='From waitlist to loyal member';
		var ts=D.subs.filter(function(r){return r.s==='ts'}), j=ts.filter(function(r){return r.fp&&r.fp>=from});
		var due2=j.filter(function(r){return r.fp<=now-32*DAY}), m2=due2.filter(function(r){return r.pc>=2||(r.p==='y'&&payingAt(r,r.fp+32*DAY))});
		var due3=j.filter(function(r){return r.fp<=now-63*DAY}), m3=due3.filter(function(r){return r.pc>=3||(r.p==='y'&&payingAt(r,r.fp+63*DAY))});
		$('mr-fun-note').textContent='Joined on your site in this period. Months 2 and 3 only count members who have been around long enough.';
		$('mr-fun-sub').textContent='Doors open Jan 12, so the waitlist step fills in then.';
		var base=D.wait!=null?D.wait:j.length;
		if(D.wait!=null)h+=funnelRow('On the waitlist','People in line right now',D.wait,base,cols[0]);
		h+=funnelRow('Joined on your site','',j.length,base,cols[1],D.wait!=null&&D.wait?(D.wait-j.length>0?'Not joined yet: '+(D.wait-j.length):''):'');
		h+=funnelRow('Paid month 2',due2.length+' were due',m2.length,base,cols[3]);
		h+=funnelRow('Paid month 3',due3.length+' were due',m3.length,base,cols[4]);
		if(!j.length&&!D.wait)h='<div class="mr-empty">Nobody has joined on your site yet. This fills in when doors open and members move over.</div>';
		$('mr-funnel').innerHTML=h;return;
	}
	$('mr-fun-title').textContent='From free trial to loyal member';
	var list=D.subs.filter(function(r){return (SEG==='all'||r.s===SEG)&&r.t&&!r.nc&&r.c>=from});
	var n=list.length;
	$('mr-fun-sub').textContent='Free trials that started in this period, followed step by step.';
	$('mr-fun-note').textContent='Trials taken with no card on file (early October) are left out. Months 2 and 3 only count people who have been paying long enough to get there.';
	if(!n){$('mr-funnel').innerHTML='<div class="mr-empty">No free trials started in this period.</div>';return}
	var d1=list.filter(function(r){return r.d1}).length, d5=list.filter(function(r){return r.d5}).length, paid=list.filter(function(r){return r.fp});
	var due2=paid.filter(function(r){return r.fp<=now-32*DAY}), m2=due2.filter(function(r){return r.pc>=2||(r.p==='y'&&payingAt(r,r.fp+32*DAY))});
	var due3=paid.filter(function(r){return r.fp<=now-63*DAY}), m3=due3.filter(function(r){return r.pc>=3||(r.p==='y'&&payingAt(r,r.fp+63*DAY))});
	var live=list.filter(function(r){return r.it}).length;
	function lost(a,b){return a>b?'Lost here: '+(a-b)+' ('+Math.round((a-b)/a*100)+'%)':''}
	h+=funnelRow('Started a free trial','',n,n,cols[0]);
	h+=funnelRow('Downloaded on day 1','Within 24 hours of starting',d1,n,cols[1],lost(n,d1));
	h+=funnelRow('Got all 5 trial files','',d5,n,cols[2],lost(d1,d5));
	h+=funnelRow('Became a paying member',live?live+' trials still running':'',paid.length,n,cols[3],lost(d5,paid.length));
	h+=funnelRow('Paid month 2',due2.length+' were due',m2.length,n,cols[4],due2.length>m2.length?'Left after month 1: '+(due2.length-m2.length)+' of '+due2.length:'');
	h+=funnelRow('Paid month 3',due3.length+' were due',m3.length,n,cols[5],due3.length>m3.length?'Left after month 2: '+(due3.length-m3.length)+' of '+due3.length:'');
	var direct=D.subs.filter(function(r){return (SEG==='all'||r.s===SEG)&&!r.t&&r.fp&&r.fp>=from}).length;
	if(direct)h+='<p class="sub" style="margin-top:12px">Plus '+direct+' who joined without a free trial in this period.</p>';
	$('mr-funnel').innerHTML=h;
}

function drawMix(){
	var list=subs().filter(function(r){return payingAt(r,D.now)}), el=$('mr-mix');
	if(!list.length){el.innerHTML='<div class="mr-empty">No paying members here yet.</div>';return}
	var groups={}, order=[];
	list.forEach(function(r){var k=r.s==='ts'?'Thinking Space':(r.s==='other'?'Daily Spiral Review':(r.g?'Grade '+r.g:'Other'));if(!groups[k]){groups[k]={m:0,y:0,mrr:0,g:r.g,s:r.s};order.push(k)}groups[k][r.p]++;groups[k].mrr+=r.m});
	order.sort(function(a,b){return (groups[a].g||9)-(groups[b].g||9)||a.localeCompare(b)});
	var max=Math.max.apply(null,order.map(function(k){return groups[k].m+groups[k].y}));
	var W=480,rh=34,H=order.length*rh+30,pl=130,s='<svg class="mr-svg" viewBox="0 0 '+W+' '+H+'">';
	order.forEach(function(k,i){var g=groups[k],y=i*rh+6,sc=(W-pl-70)/max,col=g.s==='ts'?C.deep:(g.s==='other'?C.sun:(GRC[g.g]||C.teal));
		s+='<text x="'+(pl-10)+'" y="'+(y+18)+'" text-anchor="end" font-size="13" font-weight="600" fill="'+C.ink+'">'+k+'</text>';
		s+='<rect x="'+pl+'" y="'+y+'" width="'+Math.max(g.m*sc,g.m?4:0)+'" height="24" rx="6" fill="'+col+'" data-tip="'+k+': <b>'+g.m+'</b> monthly"/>';
		s+='<rect x="'+(pl+g.m*sc+(g.m?3:0))+'" y="'+y+'" width="'+Math.max(g.y*sc,g.y?4:0)+'" height="24" rx="6" fill="'+col+'" fill-opacity=".45" data-tip="'+k+': <b>'+g.y+'</b> annual"/>';
		s+='<text x="'+(pl+(g.m+g.y)*sc+10)+'" y="'+(y+17)+'" font-size="12.5" fill="'+C.soft+'">'+(g.m+g.y)+' &middot; '+money(g.mrr)+'</text>';
	});
	el.innerHTML=s+'</svg><div class="mr-legend"><span><i style="background:'+C.teal+'"></i>Monthly (solid)</span><span><i style="background:'+C.teal+';opacity:.45"></i>Annual (light)</span><span style="color:'+C.soft+'">Count and MRR at the end of each bar</span></div>';
	bindTips(el);
}

function leaveRows(){
	return subs().filter(function(r){return r.e||r.st==='pending-cancel'}).map(function(r){
		var key=r.r||r.a||'none';
		var when=r.cx||r.e||r.ra||D.now; // when they cancelled (or the card failed)
		return {k:key,t:when,paid:!!r.fp,note:r.rn,ra:r.ra||when};
	});
}
function donut(el,rows,empty,word){
	if(!rows.length){el.innerHTML='<div class="mr-empty">'+empty+'</div>';return}
	var cnt={};rows.forEach(function(x){cnt[x.k]=(cnt[x.k]||0)+1});
	var keys=Object.keys(cnt).sort(function(a,b){return cnt[b]-cnt[a]}), tot=rows.length;
	var R=88,r=56,cx=110,cy=110,a0=-Math.PI/2,s='<div style="display:flex;gap:22px;align-items:center;flex-wrap:wrap"><svg class="mr-svg" style="max-width:220px" viewBox="0 0 220 220">';
	keys.forEach(function(k){var a1=a0+cnt[k]/tot*Math.PI*2;if(keys.length===1)a1=a0+Math.PI*2-0.0001;var la=(a1-a0)>Math.PI?1:0;
		var p=[cx+R*Math.cos(a0),cy+R*Math.sin(a0),cx+R*Math.cos(a1),cy+R*Math.sin(a1),cx+r*Math.cos(a1),cy+r*Math.sin(a1),cx+r*Math.cos(a0),cy+r*Math.sin(a0)];
		s+='<path d="M'+p[0]+' '+p[1]+' A'+R+' '+R+' 0 '+la+' 1 '+p[2]+' '+p[3]+' L'+p[4]+' '+p[5]+' A'+r+' '+r+' 0 '+la+' 0 '+p[6]+' '+p[7]+' Z" fill="'+(RC[k]||C.soft)+'" stroke="#fff" stroke-width="2" data-tip="'+esc(RL[k]||k)+': <b>'+cnt[k]+'</b> ('+Math.round(cnt[k]/tot*100)+'%)"/>';a0=a1});
	s+='<text x="'+cx+'" y="'+(cy-2)+'" text-anchor="middle" font-size="30" font-weight="700" fill="'+C.ink+'">'+tot+'</text><text x="'+cx+'" y="'+(cy+18)+'" text-anchor="middle" font-size="12" fill="'+C.soft+'">'+word+'</text></svg><div style="flex:1;min-width:200px">';
	keys.forEach(function(k){s+='<div style="display:flex;align-items:center;gap:10px;margin:7px 0;font-size:13.5px"><i style="width:12px;height:12px;border-radius:4px;background:'+(RC[k]||C.soft)+';flex:none"></i><span style="flex:1">'+esc(RL[k]||k)+'</span><b>'+cnt[k]+'</b><span style="color:'+C.soft+';width:38px;text-align:right">'+Math.round(cnt[k]/tot*100)+'%</span></div>'});
	el.innerHTML=s+'</div></div>';bindTips(el);
}
function drawWhy(){
	var from=D.now-PER*DAY, rows=leaveRows().filter(function(x){return x.t>=from});
	var paid=rows.filter(function(x){return x.paid}), trials=rows.filter(function(x){return !x.paid});
	var pr=paid.filter(function(x){return x.k!=='none'&&x.k!=='card'}).length, tr=trials.filter(function(x){return x.k!=='trial'}).length;
	$('mr-why-sub').textContent=paid.length+' left or set to cancel in this period'+(paid.length?', '+pr+' told you why.':'.');
	$('mr-whytr-sub').textContent=trials.length+' trial'+(trials.length===1?'':'s')+' ended without paying in this period'+(trials.length?', '+tr+' told you why.':'.');
	donut($('mr-why'),paid,'No paying members left in this period.','left');
	donut($('mr-whytr'),trials,'No trials cancelled in this period.','trials');
}
function drawWhyTime(){
	var ms=monthStarts(6), rows=leaveRows().filter(function(x){return x.paid}), keys={}, data=[];
	ms.forEach(function(d,i){var f=d.getTime()/1000,t=i<ms.length-1?ms[i+1].getTime()/1000:D.now+1,c={};rows.forEach(function(x){if(x.t>=f&&x.t<t){c[x.k]=(c[x.k]||0)+1;keys[x.k]=1}});data.push({l:mname(d),c:c})});
	var ks=Object.keys(keys), max=Math.max.apply(null,data.map(function(d){return ks.reduce(function(a,k){return a+(d.c[k]||0)},0)}))||1;
	var W=520,H=250,pl=34,pr=10,pt=14,pb=34,bw=(W-pl-pr)/data.length,sc=(H-pt-pb)/(max*1.1);
	var s='<svg class="mr-svg" viewBox="0 0 '+W+' '+H+'"><line x1="'+pl+'" x2="'+(W-pr)+'" y1="'+(H-pb)+'" y2="'+(H-pb)+'" stroke="'+C.line+'"/>';
	data.forEach(function(d,i){var cx=pl+bw*i+bw/2,w=Math.min(46,bw*.55),y=H-pb,tot=0;
		ks.forEach(function(k){var v=d.c[k]||0;if(!v)return;tot+=v;var h=v*sc;y-=h;s+='<rect x="'+(cx-w/2)+'" y="'+y+'" width="'+w+'" height="'+(h-1.5)+'" rx="4" fill="'+(RC[k]||C.soft)+'" data-tip="'+d.l+', '+esc(RL[k]||k)+': <b>'+v+'</b>"/>'});
		if(tot)s+='<text x="'+cx+'" y="'+(y-6)+'" text-anchor="middle" font-size="12" font-weight="600" fill="'+C.ink+'">'+tot+'</text>';
		s+='<text x="'+cx+'" y="'+(H-10)+'" text-anchor="middle" font-size="11" fill="'+C.soft+'">'+d.l+'</text>'});
	$('mr-whyt').innerHTML=s+'</svg>';bindTips($('mr-whyt'));
	$('mr-whyl').innerHTML=ks.map(function(k){return '<span><i style="background:'+(RC[k]||C.soft)+'"></i>'+esc(RL[k]||k)+'</span>'}).join('');
}
function drawNotes(){
	var rows=leaveRows().filter(function(x){return x.note}).sort(function(a,b){return b.ra-a.ra}), el=$('mr-notes');
	if(!rows.length){el.innerHTML='<li style="color:#7a8687">Nothing yet. What people type when they cancel shows here, and so do notes you add in the "Why they left" box on a subscription\'s screen.</li>';return}
	el.innerHTML=rows.slice(0,40).map(function(x){return '<li><span class="tag" style="background:'+(RC[x.k]||C.soft)+'">'+esc(RL[x.k]||x.k)+'</span><span style="color:#7a8687;font-size:12px;font-weight:600;margin-right:6px">'+(x.paid?'PAID':'TRIAL')+'</span>'+esc(x.note)+' <span style="color:#7a8687;font-size:12px">'+new Date(x.ra*1000).toLocaleDateString('en-US',{month:'short',day:'numeric'})+'</span></li>'}).join('');
}

function draw(){drawCards();drawMRR();drawMove();drawFunnel();drawMix();drawWhy();drawWhyTime();drawNotes();
	$('mr-upd').textContent='Live, updated '+new Date().toLocaleTimeString('en-US',{hour:'numeric',minute:'2-digit'});}
function pills(id,cb){$(id).addEventListener('click',function(e){var b=e.target.closest('button');if(!b)return;[].forEach.call($(id).children,function(x){x.classList.toggle('on',x===b)});cb(b.getAttribute('data-v'));draw();try{localStorage.setItem('mmrev_'+id,b.getAttribute('data-v'))}catch(err){}})}
pills('mr-seg',function(v){SEG=v});pills('mr-per',function(v){PER=+v});
try{var sv=localStorage.getItem('mmrev_mr-seg'),pv=localStorage.getItem('mmrev_mr-per');if(sv){SEG=sv;[].forEach.call($('mr-seg').children,function(x){x.classList.toggle('on',x.getAttribute('data-v')===sv)})}if(pv){PER=+pv;[].forEach.call($('mr-per').children,function(x){x.classList.toggle('on',x.getAttribute('data-v')===pv)})}}catch(err){}
draw();
setInterval(function(){fetch(AJAX+'?action=mmmd_rev_data&n='+NONCE,{credentials:'same-origin'}).then(function(r){return r.json()}).then(function(j){if(j&&j.success){D=j.data;draw()}}).catch(function(){})},60000);
})();
</script>
	<?php
}

/* ---------------------------------------------------------------------------
 * Cancel step on My Account: "Before you go, can I ask why?"
 *
 * When a member taps Cancel on their subscription, they pick a reason first (required) and
 * can add a note. The reason is saved on the subscription, then they go on to WooCommerce's
 * own cancel link, so cancelling works exactly as before. Works for free trials and paid
 * members; "Just wanted to try it" only shows to trials. Works without JavaScript too: a
 * cancel link opened without a reason lands on the subscription page with the step open.
 * ------------------------------------------------------------------------ */
function mmmd_rev_why_is_trial( $sub ) {
	if ( function_exists( 'mmmd_sub_in_trial' ) ) {
		return (bool) mmmd_sub_in_trial( $sub );
	}
	return mmmd_rev_ts( $sub, 'trial_end' ) > time();
}

function mmmd_rev_why_own_sub( $id ) {
	if ( ! $id || ! is_user_logged_in() || ! function_exists( 'wcs_get_subscription' ) ) {
		return null;
	}
	$sub = wcs_get_subscription( absint( $id ) );
	if ( ! $sub || (int) $sub->get_user_id() !== get_current_user_id() ) {
		return null;
	}
	return $sub;
}

// "Pause it instead": WooCommerce's own suspend link, only when this member is allowed to pause.
function mmmd_rev_why_pause_url( $sub ) {
	if ( ! $sub || ! $sub->has_status( 'active' ) || ! function_exists( 'wcs_can_user_put_subscription_on_hold' ) || ! function_exists( 'wcs_get_users_change_status_link' ) ) {
		return '';
	}
	if ( ! wcs_can_user_put_subscription_on_hold( $sub, get_current_user_id() ) ) {
		return '';
	}
	// WooCommerce hands this link back already escaped for HTML (&amp;), so turn it back into a plain link.
	return html_entity_decode( (string) wcs_get_users_change_status_link( $sub->get_id(), 'on-hold', $sub->get_status() ), ENT_QUOTES, 'UTF-8' );
}

function mmmd_rev_why_clean_nonce( $n ) {
	$n = is_string( $n ) ? wp_unslash( $n ) : '';
	return preg_match( '/^[A-Za-z0-9]{6,40}$/', $n ) ? $n : '';
}

// 1) Saving the reason (the form posts back to the subscription page).
add_action( 'wp_loaded', function () {
	if ( is_admin() || empty( $_POST['mmmd_why_sub'] ) ) {
		return;
	}
	$sub = mmmd_rev_why_own_sub( (int) $_POST['mmmd_why_sub'] );
	if ( ! $sub || ! isset( $_POST['mmmd_why_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mmmd_why_nonce'] ) ), 'mmmd_why_' . $sub->get_id() ) ) {
		return;
	}
	$wcs_nonce = mmmd_rev_why_clean_nonce( isset( $_POST['mmmd_why_n'] ) ? $_POST['mmmd_why_n'] : '' );
	$reasons   = mmmd_rev_reasons_for( mmmd_rev_why_is_trial( $sub ) );
	$r         = isset( $_POST['mmmd_why_reason'] ) ? sanitize_key( wp_unslash( $_POST['mmmd_why_reason'] ) ) : '';
	if ( '' === $r || ! isset( $reasons[ $r ] ) || '' === $wcs_nonce ) {
		wp_safe_redirect( add_query_arg( array( 'mmmd_why' => $sub->get_id(), 'mmmd_n' => $wcs_nonce ), $sub->get_view_order_url() ) );
		exit;
	}
	$note = isset( $_POST['mmmd_why_note'] ) ? sanitize_textarea_field( wp_unslash( $_POST['mmmd_why_note'] ) ) : '';
	$note = function_exists( 'mb_substr' ) ? mb_substr( $note, 0, 1500 ) : substr( $note, 0, 1500 );
	$sub->update_meta_data( '_mmmd_cancel_reason', $r );
	$sub->update_meta_data( '_mmmd_cancel_reason_at', time() );
	$sub->update_meta_data( '_mmmd_cancel_reason_src', 'member' );
	if ( '' !== $note ) {
		$sub->update_meta_data( '_mmmd_cancel_note', $note );
	}
	$sub->update_meta_data( '_mmmd_why_ok', time() );
	$sub->save_meta_data();
	mmmd_rev_flush();
	// On to WooCommerce's own cancel link, with the same security code it made.
	wp_safe_redirect( add_query_arg( array(
		'subscription_id'        => $sub->get_id(),
		'change_subscription_to' => 'cancelled',
		'_wpnonce'               => $wcs_nonce,
	), $sub->get_view_order_url() ) );
	exit;
}, 15 );

// 2) A cancel link opened without a reason yet goes to the subscription page with the step open.
add_action( 'wp_loaded', function () {
	if ( is_admin() || empty( $_GET['change_subscription_to'] ) || 'cancelled' !== $_GET['change_subscription_to'] || empty( $_GET['subscription_id'] ) ) {
		return;
	}
	$sub = mmmd_rev_why_own_sub( (int) $_GET['subscription_id'] );
	if ( ! $sub ) {
		return; // Not theirs: WooCommerce refuses it as usual.
	}
	$ok = (int) $sub->get_meta( '_mmmd_why_ok' );
	if ( $ok && ( time() - $ok ) < HOUR_IN_SECONDS ) {
		return; // They just told us why: let WooCommerce cancel it.
	}
	$n = mmmd_rev_why_clean_nonce( isset( $_GET['_wpnonce'] ) ? $_GET['_wpnonce'] : '' );
	wp_safe_redirect( add_query_arg( array( 'mmmd_why' => $sub->get_id(), 'mmmd_n' => $n ), $sub->get_view_order_url() ) );
	exit;
}, 20 );

// 3) The step itself, on My Account pages.
add_action( 'wp_footer', function () {
	if ( ! is_user_logged_in() || ! function_exists( 'is_account_page' ) || ! is_account_page() || ! function_exists( 'wcs_get_users_subscriptions' ) ) {
		return;
	}
	$map = array();
	foreach ( wcs_get_users_subscriptions( get_current_user_id() ) as $s ) {
		$map[ $s->get_id() ] = array(
			't' => mmmd_rev_why_is_trial( $s ) ? 1 : 0,
			'k' => wp_create_nonce( 'mmmd_why_' . $s->get_id() ),
			'p' => mmmd_rev_why_pause_url( $s ),
		);
	}
	if ( ! $map ) {
		return;
	}
	$open = isset( $_GET['mmmd_why'] ) ? absint( $_GET['mmmd_why'] ) : 0;
	$open = isset( $map[ $open ] ) ? $open : 0;
	$n    = $open ? mmmd_rev_why_clean_nonce( isset( $_GET['mmmd_n'] ) ? $_GET['mmmd_n'] : '' ) : '';
	$keep = $open ? remove_query_arg( array( 'mmmd_why', 'mmmd_n' ) ) : '#';
	?>
<style>
#mmwhy{position:fixed;inset:0;z-index:999999;display:none;align-items:center;justify-content:center;padding:16px;background:rgba(31,42,42,.45);font-family:Outfit,system-ui,-apple-system,sans-serif}
#mmwhy.on{display:flex}
#mmwhy .bx{background:#fff;border-radius:22px;max-width:480px;width:100%;max-height:calc(100vh - 32px);overflow:auto;padding:26px 24px 22px;box-shadow:0 18px 50px rgba(31,42,42,.25);color:#1F2A2A}
#mmwhy h2{margin:0 0 6px;font-size:23px;line-height:1.25;font-weight:700;color:#1F2A2A}
#mmwhy .sb{margin:0 0 16px;color:#5b6a6b;font-size:15.5px;line-height:1.45}
#mmwhy label.op{display:flex;align-items:center;gap:11px;padding:11px 13px;margin:0 0 7px;border:1.5px solid #e1ecec;border-radius:13px;cursor:pointer;font-size:15.5px;line-height:1.3;background:#fff;transition:border-color .15s,background .15s}
#mmwhy label.op:hover{border-color:#A3D3D1}
#mmwhy label.op input{accent-color:#397E83;width:18px;height:18px;margin:0;flex:none}
#mmwhy label.op:has(input:checked){border-color:#5FA6A9;background:#F2FAFA}
#mmwhy .nl{display:block;margin:14px 0 6px;font-size:14.5px;font-weight:600}
#mmwhy textarea{width:100%;box-sizing:border-box;min-height:84px;border:1.5px solid #e1ecec;border-radius:13px;padding:10px 12px;font:inherit;font-size:15px;resize:vertical}
#mmwhy textarea:focus{outline:none;border-color:#5FA6A9}
#mmwhy .bt{display:flex;gap:10px;flex-wrap:wrap;margin-top:18px}
#mmwhy .bt button,#mmwhy .bt a{flex:1 1 180px;text-align:center;border-radius:999px;padding:12px 16px;font:inherit;font-size:15.5px;font-weight:600;cursor:pointer;text-decoration:none;line-height:1.2}
#mmwhy .cx{background:#ED758A;color:#fff;border:2px solid #ED758A}
#mmwhy .cx:hover{background:#DE8199;border-color:#DE8199}
#mmwhy .kp{background:#fff;color:#397E83;border:2px solid #A3D3D1}
#mmwhy .kp:hover{background:#F2FAFA}
#mmwhy .ps{margin:14px 0 0;text-align:center;font-size:15px;color:#5b6a6b}
#mmwhy .ps a{color:#397E83;font-weight:600;text-decoration:underline}
</style>
<div id="mmwhy" class="<?php echo $open ? 'on' : ''; ?>" role="dialog" aria-modal="true" aria-labelledby="mmwhy-h">
	<form class="bx" method="post" action="">
		<h2 id="mmwhy-h">Before you go, can I ask why?</h2>
		<p class="sb">Your answer helps me make the resources better for every teacher.</p>
		<?php foreach ( mmmd_rev_reasons_for( true ) as $k => $label ) : ?>
		<label class="op"<?php echo 'try' === $k ? ' data-try="1"' . ( $open && empty( $map[ $open ]['t'] ) ? ' style="display:none"' : '' ) : ''; ?>><input type="radio" name="mmmd_why_reason" value="<?php echo esc_attr( $k ); ?>" required<?php echo ( 'try' === $k && $open && empty( $map[ $open ]['t'] ) ) ? ' disabled' : ''; ?>> <?php echo esc_html( $label ); ?></label>
		<?php endforeach; ?>
		<label class="nl" for="mmwhy-note">Anything you'd like me to know? (optional)</label>
		<textarea id="mmwhy-note" name="mmmd_why_note" maxlength="1500"></textarea>
		<input type="hidden" name="mmmd_why_sub" value="<?php echo esc_attr( $open ); ?>">
		<input type="hidden" name="mmmd_why_n" value="<?php echo esc_attr( $n ); ?>">
		<input type="hidden" name="mmmd_why_nonce" value="<?php echo esc_attr( $open ? $map[ $open ]['k'] : '' ); ?>">
		<div class="bt">
			<a class="kp" href="<?php echo esc_url( $keep ); ?>">Keep my subscription</a>
			<button type="submit" class="cx">Cancel my subscription</button>
		</div>
		<?php $pz = $open ? $map[ $open ]['p'] : ''; ?>
		<p class="ps" id="mmwhy-ps"<?php echo $pz ? '' : ' style="display:none"'; ?>>Just need a break? <a id="mmwhy-pause" href="<?php echo $pz ? esc_url( $pz ) : '#'; ?>">Pause it instead</a>.</p>
	</form>
</div>
<script>
(function(){
var M=<?php echo wp_json_encode( $map ); ?>, box=document.getElementById('mmwhy');
if(!box)return;
var f=box.querySelector('form'), tr=box.querySelector('[data-try]');
function open(id,n){
	var m=M[id];if(!m)return false;
	f.mmmd_why_sub.value=id;f.mmmd_why_n.value=n;f.mmmd_why_nonce.value=m.k;
	if(tr){tr.style.display=m.t?'':'none';tr.querySelector('input').disabled=!m.t;}
	var ps=document.getElementById('mmwhy-ps');if(ps){if(m.p){document.getElementById('mmwhy-pause').href=m.p;ps.style.display='';}else{ps.style.display='none';}}
	[].forEach.call(f.querySelectorAll('input[type=radio]'),function(x){x.checked=false});
	box.classList.add('on');return true;
}
document.addEventListener('click',function(e){
	var a=e.target.closest&&e.target.closest('a[href*="change_subscription_to=cancelled"]');
	if(!a)return;
	try{var u=new URL(a.href,location.href),id=u.searchParams.get('subscription_id'),n=u.searchParams.get('_wpnonce')||'';
		if(open(id,n)){e.preventDefault();e.stopImmediatePropagation();}}catch(err){}
},true);
box.querySelector('.kp').addEventListener('click',function(e){e.preventDefault();box.classList.remove('on');
	if(location.search.indexOf('mmmd_why=')>-1){history.replaceState(null,'',this.href)}});
box.addEventListener('click',function(e){if(e.target===box){box.classList.remove('on')}});
document.addEventListener('keydown',function(e){if(e.key==='Escape')box.classList.remove('on')});
})();
</script>
	<?php
}, 50 );
