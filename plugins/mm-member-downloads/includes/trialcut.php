<?php
/**
 * 1) Cancelling during a free trial ends access right away (no riding out the trial).
 * 2) Dashboard box: the weekly numbers that matter (active subscriptions, monthly recurring, trials).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mmmd_sub_in_trial( $sub ) {
	$te = (int) $sub->get_time( 'trial_end' );
	if ( $te && $te > time() ) {
		return true;
	}
	// Cancelling during a trial clears trial_end, so also check our own trial marker plus "no paid renewal yet".
	$parent  = $sub->get_parent();
	$flagged = $sub->get_meta( '_mmmd_trial' ) || ( $parent && $parent->get_meta( '_mmmd_trial' ) );
	if ( ! $flagged ) {
		return false;
	}
	foreach ( $sub->get_related_orders( 'all', 'renewal' ) as $o ) {
		if ( $o && $o->is_paid() && (float) $o->get_total() > 0 ) {
			return false;
		}
	}
	return true;
}

add_action( 'woocommerce_subscription_status_pending-cancel', function ( $sub ) {
	if ( ! $sub || ! mmmd_sub_in_trial( $sub ) ) {
		return;
	}
	$sub->update_status( 'cancelled', 'Cancelled during the free trial, so access ended right away.' );
}, 20 );

/* ---------- Dashboard numbers ---------- */
function mmmd_weekly_numbers() {
	$cached = get_transient( 'mmmd_weekly_numbers' );
	if ( is_array( $cached ) ) {
		return $cached;
	}
	$out = array( 'paying' => 0, 'mrr' => 0.0, 'trials' => 0, 'new7' => 0, 'cancel7' => 0, 'onhold' => 0 );
	if ( ! function_exists( 'wcs_get_subscriptions' ) ) {
		return $out;
	}
	$week = time() - 7 * DAY_IN_SECONDS;
	$subs = wcs_get_subscriptions( array( 'subscriptions_per_page' => -1, 'subscription_status' => array( 'active', 'on-hold', 'pending-cancel', 'cancelled', 'expired' ) ) );
	foreach ( $subs as $s ) {
		$st      = $s->get_status();
		$created = (int) $s->get_time( 'date_created' );
		if ( 'cancelled' === $st || 'expired' === $st ) {
			$end = (int) $s->get_time( 'end' );
			if ( $end >= $week || (int) $s->get_time( 'cancelled' ) >= $week ) {
				$out['cancel7']++;
			}
			continue;
		}
		if ( 'on-hold' === $st ) {
			$out['onhold']++;
			continue;
		}
		if ( 'pending-cancel' === $st ) {
			continue;
		}
		if ( $created >= $week ) {
			$out['new7']++;
		}
		if ( mmmd_sub_in_trial( $s ) ) {
			$out['trials']++;
			continue;
		}
		$out['paying']++;
		$per   = $s->get_billing_period();
		$every = max( 1, (int) $s->get_billing_interval() );
		$total = (float) $s->get_total();
		$month = 'year' === $per ? $total / 12 : ( 'week' === $per ? $total * 52 / 12 : ( 'day' === $per ? $total * 30 : $total ) );
		$out['mrr'] += $month / $every;
	}
	set_transient( 'mmmd_weekly_numbers', $out, 10 * MINUTE_IN_SECONDS );
	return $out;
}

add_action( 'wp_dashboard_setup', function () {
	if ( ! current_user_can( 'manage_woocommerce' ) ) {
		return;
	}
	wp_add_dashboard_widget( 'mmmd_weekly', 'Your subscription numbers', function () {
		$n = mmmd_weekly_numbers();
		$box = 'display:inline-block;min-width:120px;margin:0 10px 10px 0;padding:12px 14px;border:1px solid #dcdcde;border-radius:10px;vertical-align:top';
		$big = 'font-size:26px;font-weight:700;line-height:1.1';
		echo '<div>';
		echo '<div style="' . esc_attr( $box ) . '"><div style="' . esc_attr( $big ) . '">$' . esc_html( number_format( $n['mrr'], 0 ) ) . '</div>Monthly recurring</div>';
		echo '<div style="' . esc_attr( $box ) . '"><div style="' . esc_attr( $big ) . '">' . (int) $n['paying'] . '</div>Paying subscriptions</div>';
		echo '<div style="' . esc_attr( $box ) . '"><div style="' . esc_attr( $big ) . '">' . (int) $n['trials'] . '</div>In free trial now</div>';
		echo '</div>';
		echo '<p style="margin:4px 0 0">Last 7 days: <strong>' . (int) $n['new7'] . '</strong> new, <strong>' . (int) $n['cancel7'] . '</strong> cancelled';
		if ( $n['onhold'] ) {
			echo ', <strong>' . (int) $n['onhold'] . '</strong> waiting on payment';
		}
		echo '.</p><p style="color:#646970;margin:6px 0 0">Check this once a week instead of daily sales. Monthly recurring is what you can count on next month before selling anything new.</p>';
	} );
} );
