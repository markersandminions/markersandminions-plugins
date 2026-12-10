<?php
/**
 * Change my grade: a subscriber can move their subscription to another grade (same path, same plan, same price,
 * same renewal date) once per calendar year. Toluca can always switch someone by hand from the subscription screen.
 * Each summer, active subscribers get a reminder email with the link.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** The subscription product for a grade on the same path and plan. */
function mmmd_switch_target( $cfg, $grade ) {
	$ids = get_posts( array(
		'post_type'   => 'product',
		'post_status' => 'publish',
		'numberposts' => 20,
		'fields'      => 'ids',
		'meta_query'  => array( // phpcs:ignore
			array( 'key' => '_mmmd_role', 'value' => 'membership' ),
			array( 'key' => '_mmmd_member_grade', 'value' => (string) $grade ),
		),
	) );
	foreach ( $ids as $id ) {
		$c = mmmd_membership_config( $id );
		if ( $c && $c['plan'] === $cfg['plan'] && $c['tier'] === $cfg['tier'] && false === stripos( get_the_title( $id ), 'test' ) ) {
			return (int) $id;
		}
	}
	return 0;
}

/** The grade item on a subscription: array( item, cfg ) or null. */
function mmmd_switch_item( $sub ) {
	foreach ( $sub->get_items() as $item ) {
		$pid = $item->get_variation_id() ? $item->get_variation_id() : $item->get_product_id();
		$cfg = mmmd_membership_config( $pid );
		if ( $cfg ) {
			return array( $item, $cfg );
		}
	}
	return null;
}

function mmmd_switch_used( $sub ) {
	return (string) $sub->get_meta( '_mmmd_grade_switch_year' ) === wp_date( 'Y' );
}

function mmmd_grade_label( $g ) {
	return 'Grade ' . $g;
}

/** Do the switch. Returns true or an error message. */
function mmmd_switch_grade( $sub, $grade, $by_owner = false ) {
	$found = mmmd_switch_item( $sub );
	if ( ! $found ) {
		return 'This subscription can\'t be switched.';
	}
	list( $item, $cfg ) = $found;
	if ( (string) $cfg['grade'] === (string) $grade ) {
		return 'You\'re already on ' . mmmd_grade_label( $grade ) . '.';
	}
	if ( ! $by_owner && mmmd_switch_used( $sub ) ) {
		return 'You\'ve already switched your grade this year. Your next switch opens January 1.';
	}
	$to = mmmd_switch_target( $cfg, $grade );
	if ( ! $to ) {
		return 'That grade isn\'t available on your plan.';
	}
	$old = $item->get_name();
	$p   = wc_get_product( $to );
	$item->set_product_id( $to );
	$item->set_variation_id( 0 );
	$item->set_name( $p->get_name() );
	$item->save();
	if ( ! $by_owner ) {
		$sub->update_meta_data( '_mmmd_grade_switch_year', wp_date( 'Y' ) );
	}
	$sub->add_order_note( ( $by_owner ? 'Toluca switched the grade' : 'Subscriber switched their grade' ) . ': ' . $old . ' to ' . $p->get_name() . '. Price and renewal date unchanged.' );
	$sub->save();
	if ( function_exists( 'mmmd_eng_log' ) ) {
		mmmd_eng_log( 'Grade switch: ' . $sub->get_billing_email() . ' from ' . $old . ' to ' . $p->get_name() . ( $by_owner ? ' (by Toluca)' : '' ) );
	}
	if ( ! $by_owner ) {
		wp_mail( get_option( 'admin_email' ), 'Grade switch: ' . $sub->get_billing_first_name() . ' ' . $sub->get_billing_last_name(), $sub->get_billing_first_name() . ' ' . $sub->get_billing_last_name() . ' (' . $sub->get_billing_email() . ") switched their subscription from $old to " . $p->get_name() . ".\n\nPrice and renewal date stay the same. This was their one switch for " . wp_date( 'Y' ) . ".\n\n" . admin_url( 'post.php?post=' . $sub->get_id() . '&action=edit' ) );
	}
	return true;
}

/* ---- The box on the subscriber's subscription page ---- */
add_action( 'woocommerce_subscription_details_after_subscription_table', function ( $sub ) {
	if ( ! $sub->has_status( array( 'active', 'pending-cancel' ) ) || $sub->get_customer_id() !== get_current_user_id() ) {
		return;
	}
	$found = mmmd_switch_item( $sub );
	if ( ! $found || (int) $sub->get_time( 'trial_end' ) > time() ) {
		return;
	}
	$cfg  = $found[1];
	$msg  = isset( $_GET['mm_switched'] ) ? sanitize_text_field( wp_unslash( $_GET['mm_switched'] ) ) : ''; // phpcs:ignore
	echo '<div id="change-grade" style="background:#eef8f7;border:1px solid #d6ecea;border-radius:14px;padding:16px 18px;margin:20px 0">';
	echo '<h3 style="margin:0 0 6px;font-size:18px">Teaching a new grade?</h3>';
	if ( $msg ) {
		echo '<p style="margin:0 0 8px;font-weight:600;color:#1d6f6f">' . esc_html( $msg ) . '</p>';
	}
	if ( mmmd_switch_used( $sub ) ) {
		echo '<p style="margin:0">You\'ve switched your grade for ' . esc_html( wp_date( 'Y' ) ) . '. You can switch again starting January 1. If something changed and you need help, <a href="' . esc_url( home_url( '/contact/' ) ) . '">message Toluca</a>.</p></div>';
		return;
	}
	echo '<p style="margin:0 0 10px">No problem! You can switch your subscription to a different grade once each calendar year. Your price and renewal date stay the same, and everything for your new grade opens right away.</p>';
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">';
	echo '<input type="hidden" name="action" value="mmmd_switch_grade"><input type="hidden" name="sub" value="' . (int) $sub->get_id() . '">';
	wp_nonce_field( 'mmmd_switch_' . $sub->get_id() );
	echo '<select name="grade" required style="padding:8px 10px;border-radius:8px"><option value="">Pick your new grade</option>';
	foreach ( array( 1, 2, 3, 4, 5 ) as $g ) {
		if ( (string) $g !== (string) $cfg['grade'] && mmmd_switch_target( $cfg, $g ) ) {
			echo '<option value="' . (int) $g . '">' . esc_html( mmmd_grade_label( $g ) ) . '</option>';
		}
	}
	echo '</select><button type="submit" class="button" onclick="return confirm(\'Switch your subscription to this grade? You can switch once each calendar year.\')">Switch my grade</button></form>';
	echo '<p style="margin:8px 0 0;font-size:13px;color:#5d6566">You\'re on ' . esc_html( mmmd_grade_label( $cfg['grade'] ) ) . ' now. Files you already downloaded are yours to keep.</p></div>';
} );

add_action( 'admin_post_mmmd_switch_grade', function () {
	$sid = isset( $_POST['sub'] ) ? absint( $_POST['sub'] ) : 0;
	$sub = $sid && function_exists( 'wcs_get_subscription' ) ? wcs_get_subscription( $sid ) : null;
	if ( ! $sub || $sub->get_customer_id() !== get_current_user_id() || ! check_admin_referer( 'mmmd_switch_' . $sid ) ) {
		wp_die( 'Sorry, that didn\'t work. Please go back and try again.' );
	}
	$res = mmmd_switch_grade( $sub, absint( $_POST['grade'] ?? 0 ) );
	$msg = true === $res ? 'Done! You\'re all set on ' . mmmd_grade_label( absint( $_POST['grade'] ) ) . '. Everything for your new grade is open in your library now.' : $res;
	wp_safe_redirect( add_query_arg( 'mm_switched', rawurlencode( $msg ), $sub->get_view_order_url() ) . '#change-grade' );
	exit;
} );

/* ---- Toluca can switch anyone from the subscription edit screen (doesn't use up their yearly switch) ---- */
add_action( 'add_meta_boxes', function () {
	foreach ( array( 'shop_subscription', 'woocommerce_page_wc-orders--shop_subscription' ) as $screen ) {
		add_meta_box( 'mmmd_switch_box', 'Change grade', function ( $post_or_sub ) {
			$sub = $post_or_sub instanceof WC_Subscription ? $post_or_sub : wcs_get_subscription( $post_or_sub->ID );
			$f   = $sub ? mmmd_switch_item( $sub ) : null;
			if ( ! $f ) {
				echo '<p>No grade on this subscription.</p>';
				return;
			}
			echo '<p>On ' . esc_html( mmmd_grade_label( $f[1]['grade'] ) ) . '. ' . ( mmmd_switch_used( $sub ) ? 'Used their switch for ' . esc_html( wp_date( 'Y' ) ) . '.' : 'Hasn\'t switched this year.' ) . '</p>';
			echo '<p><select name="mmmd_owner_grade"><option value="">Switch to...</option>';
			foreach ( array( 1, 2, 3, 4, 5 ) as $g ) {
				if ( (string) $g !== (string) $f[1]['grade'] ) {
					echo '<option value="' . (int) $g . '">' . esc_html( mmmd_grade_label( $g ) ) . '</option>';
				}
			}
			echo '</select></p><p class="description">Pick a grade and click Update/Save. This doesn\'t use up their once a year switch.</p>';
			wp_nonce_field( 'mmmd_owner_switch', 'mmmd_owner_switch_nonce' );
		}, $screen, 'side', 'default' );
	}
} );

foreach ( array( 'woocommerce_process_shop_subscription_meta', 'woocommerce_process_shop_order_meta' ) as $hook ) {
	add_action( $hook, function ( $id ) {
		static $done = false;
		if ( $done || empty( $_POST['mmmd_owner_grade'] ) || ! current_user_can( 'manage_woocommerce' ) || ! isset( $_POST['mmmd_owner_switch_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mmmd_owner_switch_nonce'] ) ), 'mmmd_owner_switch' ) ) {
			return;
		}
		$sub = function_exists( 'wcs_get_subscription' ) ? wcs_get_subscription( $id ) : null;
		if ( $sub ) {
			$done = true;
			mmmd_switch_grade( $sub, absint( $_POST['mmmd_owner_grade'] ), true );
		}
	}, 99 );
}

/* ---- Summer reminder: late July, Sunday to Thursday, after 7 PM, once a year ---- */
add_action( 'init', function () {
	if ( ! wp_next_scheduled( 'mmmd_switch_reminder' ) ) {
		wp_schedule_event( time() + 300, 'hourly', 'mmmd_switch_reminder' );
	}
} );

add_action( 'mmmd_switch_reminder', function () {
	$y = wp_date( 'Y' );
	if ( get_option( 'mmmd_switch_reminder_year' ) === $y || ! function_exists( 'wcs_get_subscriptions' ) ) {
		return;
	}
	$m = (int) wp_date( 'n' );
	$d = (int) wp_date( 'j' );
	$w = (int) wp_date( 'w' ); // 0 Sunday ... 5 Friday, 6 Saturday.
	if ( ! ( ( 7 === $m && $d >= 25 ) || ( 8 === $m && $d <= 10 ) ) || 5 === $w || 6 === $w || (int) wp_date( 'G' ) < 19 ) {
		return;
	}
	update_option( 'mmmd_switch_reminder_year', $y, false );
	$sent   = 0;
	$mailer = WC()->mailer();
	foreach ( wcs_get_subscriptions( array( 'subscription_status' => array( 'active', 'pending-cancel' ), 'subscriptions_per_page' => -1 ) ) as $sub ) {
		$f = mmmd_switch_item( $sub );
		if ( ! $f || user_can( (int) $sub->get_customer_id(), 'manage_woocommerce' ) || mmmd_switch_used( $sub ) ) {
			continue;
		}
		$first = trim( $sub->get_billing_first_name() );
		$link  = $sub->get_view_order_url() . '#change-grade';
		$html  = '<p>Hi' . ( $first ? ' ' . esc_html( $first ) : '' ) . ',</p>';
		$html .= '<p>Quick one before the new school year! Your subscription is set to ' . esc_html( mmmd_grade_label( $f[1]['grade'] ) ) . ' right now. If you\'re moving to a different grade this year, you can switch it yourself in about 10 seconds (same price, same renewal date, and everything for your new grade opens right away).</p>';
		$html .= '<p><a href="' . esc_url( $link ) . '" style="font-weight:600;">Switch my grade</a></p>';
		$html .= '<p>Staying put? You don\'t need to do anything.</p>';
		$html .= '<p>Here\'s to a great start to the year!<br>Toluca</p>';
		if ( $mailer->send( $sub->get_billing_email(), 'Teaching a new grade this year?', $mailer->wrap_message( 'Teaching a new grade this year?', $html ) ) ) {
			$sent++;
		}
	}
	if ( function_exists( 'mmmd_eng_log' ) ) {
		mmmd_eng_log( 'Summer grade switch reminder sent to ' . $sent . ' subscribers' );
	}
} );

/* ---- Teach Ask Toluca the grade switch answer (one time) ---- */
add_action( 'admin_init', function () {
	if ( get_option( 'mmmd_switch_faq' ) || ! function_exists( 'mmmd_bot_opt' ) ) {
		return;
	}
	update_option( 'mmmd_switch_faq', 1, false );
	$faq = (string) mmmd_bot_opt( 'faq' );
	if ( false === stripos( $faq, 'Changing grades' ) ) {
		$o        = get_option( 'mmmd_bot', array() );
		$o        = is_array( $o ) ? $o : array();
		$o['faq'] = rtrim( $faq ) . "\nChanging grades: no problem if you move to a new grade! You can switch your subscription to your new grade yourself from your account page (My Account, then Subscriptions, then Teaching a new grade?). Switches are once each calendar year, and your price and renewal date stay the same. Everything for the new grade opens right away, and files you already downloaded are yours to keep. Say this warmly as flexibility, not as a restriction.";
		update_option( 'mmmd_bot', $o );
	}
} );
