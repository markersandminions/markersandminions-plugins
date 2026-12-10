<?php
/**
 * "Start here" email: a paying subscriber who hasn't downloaded anything 2 days after joining gets one
 * friendly email pointing them to their library. Trials are skipped (they have their own Kit emails).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'woocommerce_checkout_subscription_created', function ( $sub ) {
	wp_schedule_single_event( time() + 2 * DAY_IN_SECONDS, 'mmmd_nudge_check', array( $sub->get_id() ) );
}, 40 );

add_action( 'mmmd_nudge_check', 'mmmd_nudge_check' );

function mmmd_nudge_check( $sid ) {
	$sub = function_exists( 'wcs_get_subscription' ) ? wcs_get_subscription( $sid ) : null;
	if ( ! $sub || ! $sub->has_status( 'active' ) || $sub->get_meta( '_mmmd_nudged' ) || $sub->get_meta( '_mmmd_trial' ) || $sub->get_time( 'trial_end' ) > time() ) {
		return;
	}
	$uid = (int) $sub->get_customer_id();
	if ( ! $uid || user_can( $uid, 'manage_woocommerce' ) ) {
		return;
	}
	global $wpdb;
	$count = (int) $wpdb->get_var( $wpdb->prepare( 'SELECT COUNT(*) FROM ' . mmmd_table() . ' WHERE user_id = %d', $uid ) ); // phpcs:ignore
	if ( $count > 0 ) {
		return;
	}
	$name = '';
	foreach ( $sub->get_items() as $it ) {
		$name = $it->get_name();
		break;
	}
	$grade   = preg_match( '/Grade (\d)/', $name, $m ) ? $m[1] : '';
	$ess     = false !== stripos( $name, 'Essentials' );
	$first   = trim( $sub->get_billing_first_name() );
	$gl      = $grade ? 'Grade ' . $grade . ' ' : '';
	$library = home_url( '/shop/my-account/my-membership/' );
	$tools   = home_url( '/teacher-tools/' );
	$subject = 'Your ' . $gl . 'library is ready (here\'s where to start)';

	$html  = '<p>Hi' . ( $first ? ' ' . esc_html( $first ) : '' ) . ',</p>';
	$html .= '<p>Just wanted to make sure you found everything! All of your ' . esc_html( $gl ) . 'resources are in one place here:</p>';
	$html .= '<p><a href="' . esc_url( $library ) . '" style="font-weight:600;">Open my library</a></p>';
	if ( $ess ) {
		$html .= '<p>Not sure where to start? Pick one thing you need for this week (a word work activity, a writing piece or something for small groups) and grab that first.</p>';
	} else {
		$html .= '<p>Not sure where to start? Here\'s what most teachers grab first:</p>';
		$html .= '<ul><li><strong>Comprehension Passages + Questions</strong> for the unit you\'re teaching (great for morning work or homework)</li><li><strong>Word Work Pamphlets</strong> for the week\'s spelling and grammar</li><li><strong>Teaching Slides</strong> for your whole group lessons</li></ul>';
		$html .= '<p>Your monthly plan opens 2 units at a time, so I\'d start with the unit you\'re on right now.</p>';
	}
	$html .= '<p>And don\'t forget the Teacher Tools (the Weekly Planner, Center Builder and Classroom Display). They\'re all here: <a href="' . esc_url( $tools ) . '">Teacher Tools</a></p>';
	$html .= '<p>Questions? Just reply. It comes straight to me.</p><p>Toluca</p>';

	$mailer = WC()->mailer();
	$ok     = $mailer->send( $sub->get_billing_email(), $subject, $mailer->wrap_message( 'Let\'s get you started', $html ) );
	$sub->update_meta_data( '_mmmd_nudged', $ok ? time() : 'failed' );
	$sub->add_order_note( $ok ? 'Sent the "start here" email (no downloads yet after 2 days).' : 'The "start here" email failed to send.' );
	$sub->save();
	if ( function_exists( 'mmmd_eng_log' ) ) {
		mmmd_eng_log( ( $ok ? 'Start here email sent to ' : 'Start here email FAILED for ' ) . $sub->get_billing_email() );
	}
}

// One time catch up for subscriptions that started before this was added.
add_action( 'admin_init', function () {
	if ( get_option( 'mmmd_nudge_catchup' ) || ! current_user_can( 'manage_woocommerce' ) || ! function_exists( 'wcs_get_subscriptions' ) ) {
		return;
	}
	update_option( 'mmmd_nudge_catchup', time(), false );
	foreach ( wcs_get_subscriptions( array( 'subscription_status' => 'active', 'subscriptions_per_page' => 200 ) ) as $s ) {
		$c = $s->get_date_created() ? $s->get_date_created()->getTimestamp() : time();
		if ( $c < time() - 2 * DAY_IN_SECONDS ) {
			mmmd_nudge_check( $s->get_id() );
		} else {
			wp_schedule_single_event( $c + 2 * DAY_IN_SECONDS, 'mmmd_nudge_check', array( $s->get_id() ) );
		}
	}
} );
