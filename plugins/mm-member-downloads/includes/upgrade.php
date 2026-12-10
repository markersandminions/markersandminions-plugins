<?php
/**
 * Upgrade ELA Essentials to Benchmark Complete (same grade, same plan) using WooCommerce Subscriptions'
 * own switching, so the saved card pays the prorated difference today and the renewal date stays the same.
 * Each grade + plan pair sits in a hidden grouped product (that's how Subscriptions knows the two can switch).
 * Upgrades only: Complete subscribers can't switch down themselves.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Complete product for the same grade and plan as an Essentials item. */
function mmmd_upg_target( $cfg ) {
	if ( 'essentials' !== $cfg['tier'] ) {
		return 0;
	}
	return mmmd_switch_target( array( 'plan' => $cfg['plan'], 'tier' => 'complete' ), $cfg['grade'] );
}

/* Build the hidden grouped products once (and repair if a pair is missing). */
add_action( 'admin_init', function () {
	if ( get_option( 'mmmd_upg_groups' ) === '1' || ! current_user_can( 'manage_woocommerce' ) || ! class_exists( 'WC_Product_Grouped' ) ) {
		return;
	}
	update_option( 'mmmd_upg_groups', '1', false );
	$made = array();
	foreach ( array( 1, 2, 3, 4, 5 ) as $g ) {
		foreach ( array( 'monthly', 'annual' ) as $plan ) {
			$ess  = mmmd_switch_target( array( 'plan' => $plan, 'tier' => 'essentials' ), $g );
			$comp = mmmd_switch_target( array( 'plan' => $plan, 'tier' => 'complete' ), $g );
			if ( ! $ess || ! $comp ) {
				continue;
			}
			$p = new WC_Product_Grouped();
			$p->set_name( 'Grade ' . $g . ' ' . ucfirst( $plan ) . ' Upgrade Path (hidden, do not delete)' );
			$p->set_status( 'publish' );
			$p->set_catalog_visibility( 'hidden' );
			$p->set_children( array( $ess, $comp ) );
			$made[] = $p->save();
		}
	}
	update_option( 'mmmd_upg_group_ids', $made, false );
	update_option( 'woocommerce_subscriptions_allow_switching_grouped', 'yes' );
} );

/* Keep the upgrade path products out of search, sitemaps and the shop. */
add_action( 'template_redirect', function () {
	if ( is_singular( 'product' ) && in_array( get_the_ID(), (array) get_option( 'mmmd_upg_group_ids', array() ), true ) && empty( $_GET['switch-subscription'] ) ) { // phpcs:ignore
		wp_safe_redirect( home_url( '/subscription/' ) );
		exit;
	}
} );

/* Subscriptions only allows switching inside a grouped product it sees as visible. The upgrade paths stay
 * hidden from the shop and search (WooCommerce leaves hidden products out of its queries), this just lets
 * Subscriptions count them. */
add_filter( 'woocommerce_product_is_visible', function ( $visible, $id ) {
	return in_array( (int) $id, array_map( 'intval', (array) get_option( 'mmmd_upg_group_ids', array() ) ), true ) ? true : $visible;
}, 20, 2 );

/* Upgrades only, and not during a free trial. */
function mmmd_upg_item_ok( $item, $sub ) {
	$pid = $item->get_variation_id() ? $item->get_variation_id() : $item->get_product_id();
	$cfg = mmmd_membership_config( $pid );
	return $cfg && 'essentials' === $cfg['tier'] && (int) $sub->get_time( 'trial_end' ) <= time();
}
add_filter( 'woocommerce_subscriptions_can_item_be_switched', function ( $can, $item, $sub ) {
	if ( ! $can || current_user_can( 'manage_woocommerce' ) ) {
		return $can;
	}
	return mmmd_upg_item_ok( $item, $sub );
}, 20, 3 );
add_filter( 'woocommerce_subscriptions_can_item_be_switched_by_user', function ( $can, $item, $sub ) {
	return $can ? mmmd_upg_item_ok( $item, $sub ) : $can;
}, 20, 3 );

/* Block a switch to anything but the matching Complete product. */
add_filter( 'woocommerce_add_to_cart_validation', function ( $ok, $product_id ) {
	if ( ! $ok || empty( $_GET['switch-subscription'] ) || empty( $_GET['item'] ) || ! function_exists( 'wcs_get_subscription' ) ) { // phpcs:ignore
		return $ok;
	}
	$sub  = wcs_get_subscription( absint( $_GET['switch-subscription'] ) ); // phpcs:ignore
	$item = $sub ? $sub->get_item( absint( $_GET['item'] ) ) : null; // phpcs:ignore
	$cfg  = $item ? mmmd_membership_config( $item->get_product_id() ) : null;
	if ( ! $cfg || mmmd_upg_target( $cfg ) !== (int) $product_id ) {
		wc_add_notice( 'That switch isn\'t available. If you want to change your plan, message Toluca and she\'ll help.', 'error' );
		return false;
	}
	return $ok;
}, 30, 2 );

/* Hide the generic Switch link (the upgrade box below replaces it). */
add_filter( 'woocommerce_subscriptions_switch_link', '__return_empty_string', 20 );

/* Go straight to checkout after clicking upgrade. */
add_filter( 'woocommerce_add_to_cart_redirect', function ( $url ) {
	return ! empty( $_GET['switch-subscription'] ) ? wc_get_checkout_url() : $url; // phpcs:ignore
}, 30 );

/* The upgrade box on the subscriber's subscription page. */
add_action( 'woocommerce_subscription_details_after_subscription_table', function ( $sub ) {
	if ( ! $sub->has_status( 'active' ) || $sub->get_customer_id() !== get_current_user_id() || ! class_exists( 'WC_Subscriptions_Switcher' ) ) {
		return;
	}
	foreach ( $sub->get_items() as $item_id => $item ) {
		$cfg = mmmd_membership_config( $item->get_product_id() );
		$to  = $cfg ? mmmd_upg_target( $cfg ) : 0;
		if ( ! $to || ! mmmd_upg_item_ok( $item, $sub ) ) {
			continue;
		}
		$p   = wc_get_product( $to );
		$url = wp_nonce_url( add_query_arg( array( 'add-to-cart' => $to, 'switch-subscription' => $sub->get_id(), 'item' => $item_id ), home_url( '/' ) ), 'wcs_switch_request', '_wcsnonce' );
		$per = 'annual' === $cfg['plan'] ? 'year' : 'month';
		echo '<div id="upgrade" style="background:#fff8ec;border:1px solid #f1dfbd;border-radius:14px;padding:16px 18px;margin:20px 0">';
		echo '<h3 style="margin:0 0 6px;font-size:18px">Want the whole Benchmark library?</h3>';
		echo '<p style="margin:0 0 10px">Upgrade to Benchmark Complete for Grade ' . esc_html( $cfg['grade'] ) . ' and get every resource for your grade (Comprehension Passages, Teaching Slides and more) on top of what you have now. You\'ll pay ' . wp_kses_post( wc_price( $p->get_price() ) ) . ' a ' . esc_html( $per ) . ' going forward, and today you only pay the difference for the rest of this ' . esc_html( $per ) . '. Your renewal date stays the same.</p>';
		echo '<a class="button" href="' . esc_url( $url ) . '">Upgrade to Benchmark Complete</a>';
		echo '<p style="margin:8px 0 0;font-size:13px;color:#5d6566">You\'ll see the exact amount at checkout before anything is charged.</p></div>';
		break;
	}
}, 5 );

/* Tell Toluca when someone upgrades. */
add_action( 'woocommerce_subscriptions_switch_completed', function ( $order ) {
	$name = trim( $order->get_billing_first_name() . ' ' . $order->get_billing_last_name() );
	$what = array();
	foreach ( $order->get_items() as $it ) {
		$what[] = $it->get_name();
	}
	wp_mail( get_option( 'admin_email' ), 'Upgrade: ' . $name, $name . ' (' . $order->get_billing_email() . ') upgraded to ' . implode( ', ', $what ) . '. Paid today: ' . wp_strip_all_tags( wc_price( $order->get_total() ) ) . ".\n\n" . $order->get_edit_order_url() );
	if ( function_exists( 'mmmd_eng_log' ) ) {
		mmmd_eng_log( 'Upgrade to Complete: ' . $order->get_billing_email() );
	}
} );

/* Admin check: ?mmmd_upg_check=SUB_ID shows whether the upgrade would be allowed. */
add_action( 'admin_init', function () {
	if ( empty( $_GET['mmmd_upg_check'] ) || ! current_user_can( 'manage_woocommerce' ) ) { // phpcs:ignore
		return;
	}
	$sub = wcs_get_subscription( absint( $_GET['mmmd_upg_check'] ) ); // phpcs:ignore
	$out = array( 'groups' => get_option( 'mmmd_upg_group_ids' ), 'setting' => get_option( 'woocommerce_subscriptions_allow_switching_grouped' ) );
	foreach ( $sub->get_items() as $id => $item ) {
		$cfg   = mmmd_membership_config( $item->get_product_id() );
		$out[] = array( $item->get_name(), $cfg ? mmmd_upg_target( $cfg ) : 0, WC_Subscriptions_Switcher::can_item_be_switched( $item, $sub ), mmmd_upg_item_ok( $item, $sub ) );
	}
	$pid = 0;
	foreach ( $sub->get_items() as $it ) { $pid = $it->get_product_id(); }
	$pr = wc_get_product( $pid );
	$out['dbg'] = array(
		'switchable_type' => function_exists( 'wcs_is_product_switchable_type' ) ? wcs_is_product_switchable_type( $pr ) : 'nofn',
		'parents' => method_exists( 'WC_Subscriptions_Product', 'get_parent_ids' ) ? WC_Subscriptions_Product::get_parent_ids( $pr ) : 'nofn',
		'visible_parents' => method_exists( 'WC_Subscriptions_Product', 'get_visible_grouped_parent_product_ids' ) ? WC_Subscriptions_Product::get_visible_grouped_parent_product_ids( $pr ) : 'nofn',
		'amount' => $sub->payment_method_supports( 'subscription_amount_changes' ),
		'date' => $sub->payment_method_supports( 'subscription_date_changes' ),
		'last' => $sub->get_date( 'last_order_date_created' ),
		'opt' => get_option( 'woocommerce_subscriptions_allow_switching' ),
		'opts' => array( get_option( 'woocommerce_subscriptions_allow_switching_grouped' ), get_option( 'woocommerce_subscriptions_allow_switching_variable' ) ),
		'parent_meta' => get_post_meta( $pid, '_subscription_parent_ids' ),
		'wcs' => class_exists( 'WC_Subscriptions' ) ? WC_Subscriptions::$version : '',
	);
	wp_send_json( $out );
} );
