<?php
/**
 * Checkout fixes, added Dec 13 2026.
 *
 * Apple Pay and Google Pay buttons check out through the Store API and send the
 * email saved on the shopper's Apple or Google account. When a signed-out shopper's
 * email already has an account here, WooCommerce tries to make a second account,
 * fails with "An account is already registered", and the page never moves on even
 * though the payment sheet said done. This adds the order to the existing account
 * instead. The shopper is not signed in; the order received page asks them to log in.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Remembers, for this request only, the existing account a signed-out express checkout belongs to.
 *
 * @param int|null $set User ID to remember.
 * @return int
 */
function mmmd_xc_existing_user( $set = null ) {
	static $user_id = 0;
	if ( null !== $set ) {
		$user_id = (int) $set;
	}
	return $user_id;
}

// Runs before WooCommerce decides whether to create an account.
add_action( 'woocommerce_store_api_checkout_update_order_from_request', function ( $order, $request = null ) {
	if ( is_user_logged_in() || ! $order instanceof WC_Order ) {
		return;
	}
	$email = $order->get_billing_email();
	if ( ! $email || ! is_email( $email ) ) {
		return;
	}
	$user = get_user_by( 'email', $email );
	if ( $user ) {
		mmmd_xc_existing_user( $user->ID );
	}
}, 99, 2 );

// Skip creating a second account for that email (after Subscriptions turns registration on).
add_filter( 'woocommerce_checkout_registration_enabled', function ( $enabled ) {
	return mmmd_xc_existing_user() ? false : $enabled;
}, 999 );

// Put the order on the existing account before Subscriptions creates the subscription (priority 100).
add_action( 'woocommerce_store_api_checkout_order_processed', function ( $order ) {
	$user_id = mmmd_xc_existing_user();
	if ( ! $user_id || ! $order instanceof WC_Order || $order->get_customer_id() ) {
		return;
	}
	$order->set_customer_id( $user_id );
	$order->update_meta_data( '_mmmd_express_existing_account', 1 );
	$order->add_order_note( 'Paid with Apple Pay or Google Pay while signed out. That email already had an account, so the order was added to it.' );
	$order->save();
}, 1 );

// On the order received page, tell them why they're asked to log in.
add_action( 'woocommerce_login_form_start', function () {
	if ( is_user_logged_in() || ! function_exists( 'is_order_received_page' ) || ! is_order_received_page() ) {
		return;
	}
	global $wp;
	$order = ! empty( $wp->query_vars['order-received'] ) ? wc_get_order( absint( $wp->query_vars['order-received'] ) ) : false;
	if ( ! $order || ! $order->get_meta( '_mmmd_express_existing_account' ) ) {
		return;
	}
	echo '<p class="mmmd-xc-note" style="font-size:16px;margin:0 0 14px">Thank you! You already have an account with us, so your purchase was added to it. Log in with that email to get started.</p>';
} );
