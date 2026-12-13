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

/* -------------------------------------------------------------------------
 * Checkout layout, added Dec 13 2026.
 * Order under the order summary: coupon box, terms checkbox, then the
 * Apple Pay / Google Pay buttons, then payment methods and Place order.
 * ---------------------------------------------------------------------- */

/**
 * True on the classic checkout page (not the order received or pay pages).
 */
function mmmd_xc_is_checkout() {
	return function_exists( 'is_checkout' ) && is_checkout() && ! is_wc_endpoint_url();
}

// Drop the "Have a coupon? Click here to enter your code" bar at the top.
add_action( 'wp', function () {
	if ( mmmd_xc_is_checkout() ) {
		remove_action( 'woocommerce_before_checkout_form', 'woocommerce_checkout_coupon_form', 10 );
	}
}, 20 );

// Coupon box and terms checkbox, printed once above the express pay buttons.
// This spot is outside the part of the page that reloads when totals change, so a ticked box stays ticked.
add_action( 'woocommerce_review_order_before_payment', function () {
	if ( wp_doing_ajax() || ! mmmd_xc_is_checkout() ) {
		return;
	}
	if ( wc_coupons_enabled() ) {
		?>
		<div class="mmmd-coupon" id="mmmd-coupon">
			<label for="mmmd-coupon-code">Coupon code</label>
			<div class="mmmd-coupon__row">
				<input type="text" id="mmmd-coupon-code" autocomplete="off" placeholder="Enter your code" />
				<button type="button" class="button" id="mmmd-coupon-apply">Apply</button>
			</div>
			<div class="mmmd-coupon__msg" aria-live="polite"></div>
		</div>
		<?php
	}
	$GLOBALS['mmmd_xc_terms_here'] = true;
	wc_get_template( 'checkout/terms.php' );
	$GLOBALS['mmmd_xc_terms_here'] = false;
	$GLOBALS['mmmd_xc_terms_done'] = true;
}, -100 );

// Keep WooCommerce from printing the terms a second time down by Place order.
add_filter( 'woocommerce_checkout_show_terms', function ( $show ) {
	if ( ! empty( $GLOBALS['mmmd_xc_terms_here'] ) ) {
		return $show;
	}
	if ( ! empty( $GLOBALS['mmmd_xc_terms_done'] ) ) {
		return false;
	}
	// Totals refresh: the terms already sit above the payment section.
	if ( wp_doing_ajax() && isset( $_GET['wc-ajax'] ) && 'update_order_review' === $_GET['wc-ajax'] ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return false;
	}
	return $show;
}, 99 );

add_action( 'wp_footer', function () {
	if ( ! mmmd_xc_is_checkout() ) {
		return;
	}
	?>
	<style>
		.mmmd-coupon { margin: 18px 0 14px; }
		.mmmd-coupon label { display:block; font-weight:600; margin-bottom:6px; }
		.mmmd-coupon__row { display:flex; gap:8px; }
		.mmmd-coupon__row input { flex:1; min-width:0; padding:10px 12px; border:1px solid #cfd6d8; border-radius:8px; font-size:16px; }
		.mmmd-coupon__row .button { border-radius:8px; padding:10px 18px; }
		.mmmd-coupon__msg .woocommerce-error, .mmmd-coupon__msg .woocommerce-message, .mmmd-coupon__msg .woocommerce-info { margin:10px 0 0; }
		#order_review > .woocommerce-terms-and-conditions-wrapper { margin: 6px 0 16px; }
	</style>
	<script>
	(function ($) {
		if (!window.wc_checkout_params) { return; }
		function apply() {
			var $box = $('#mmmd-coupon'), code = $.trim($('#mmmd-coupon-code').val());
			if (!code) { return; }
			$box.addClass('processing').block({ message: null, overlayCSS: { background: '#fff', opacity: 0.6 } });
			$.ajax({
				type: 'POST',
				url: wc_checkout_params.wc_ajax_url.toString().replace('%%endpoint%%', 'apply_coupon'),
				data: { security: wc_checkout_params.apply_coupon_nonce, coupon_code: code, billing_email: $('#billing_email').val() || '' },
				dataType: 'html'
			}).done(function (html) {
				$('.woocommerce-error, .woocommerce-message, .woocommerce-info, .is-error, .is-success').filter(function () { return !$(this).closest('#mmmd-coupon').length && $(this).closest('.woocommerce-notices-wrapper, form.checkout').length; }).remove();
				$box.find('.mmmd-coupon__msg').html(html);
				if (html && html.indexOf('error') === -1) { $('#mmmd-coupon-code').val(''); }
				$(document.body).trigger('applied_coupon_in_checkout', [code]);
				$(document.body).trigger('update_checkout', { update_shipping_method: false });
			}).always(function () { $box.removeClass('processing').unblock(); });
		}
		$(document).on('click', '#mmmd-coupon-apply', function (e) { e.preventDefault(); apply(); });
		$(document).on('keydown', '#mmmd-coupon-code', function (e) { if (e.key === 'Enter') { e.preventDefault(); apply(); } });
	})(jQuery);
	</script>
	<?php
}, 50 );
