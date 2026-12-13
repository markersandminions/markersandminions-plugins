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

/*
 * $0 checkouts (Dec 13 2026). Stripe sets up the card form and the Apple Pay and
 * Google Pay buttons in "payment" mode when the total is above $0 and in "setup" mode
 * at $0, and it can't switch after the page loads. When a coupon takes the total to
 * $0 on the page (or back up), paying fails with "Payment details were collected
 * through Stripe Elements in payment mode and cannot be confirmed with a Setup Intent".
 * So: the checkout reloads itself when the total crosses $0 (keeping what was typed),
 * Apple Pay and Google Pay are hidden at $0 (the card form saves the card instead),
 * and a $0 wallet checkout is stopped before any order or subscription is made.
 */
function mmmd_xc_cart_total() {
	return ( function_exists( 'WC' ) && WC()->cart ) ? (float) WC()->cart->get_total( 'edit' ) : 0.0;
}

add_filter( 'wcpay_payment_request_is_cart_supported', function ( $supported ) {
	if ( $supported && mmmd_xc_is_checkout() && WC()->cart && ! WC()->cart->is_empty() && mmmd_xc_cart_total() <= 0 ) {
		return false;
	}
	return $supported;
}, 99 );

add_filter( 'woocommerce_update_order_review_fragments', function ( $fragments ) {
	$fragments['#mmmd-cart-total'] = '<span id="mmmd-cart-total" data-total="' . esc_attr( mmmd_xc_cart_total() ) . '" hidden></span>';
	return $fragments;
} );

add_action( 'woocommerce_store_api_checkout_update_order_from_request', function ( $order, $request = null ) {
	if ( ! $order instanceof WC_Order || (float) $order->get_total() > 0 ) {
		return;
	}
	$method = $request instanceof WP_REST_Request ? (string) $request->get_param( 'payment_method' ) : '';
	if ( 'woocommerce_payments' !== $method || ! class_exists( '\Automattic\WooCommerce\StoreApi\Exceptions\RouteException' ) ) {
		return;
	}
	throw new \Automattic\WooCommerce\StoreApi\Exceptions\RouteException(
		'mmmd_express_zero_total',
		'Apple Pay and Google Pay can\'t be used when today\'s total is $0. Please close this and enter your card in the card form on the checkout page. You won\'t be charged today.',
		400
	);
}, 1, 2 );

/*
 * Coupon "used by" clean-up (Dec 13 2026). WooCommerce records who used a coupon by
 * email for a signed-out checkout, then takes it back by account ID when the order is
 * cancelled. When an Apple Pay order was added to an existing account (above), those
 * two don't match, so a cancelled order kept blocking that family's one use. This
 * drops any "used by" entry that no live order backs up.
 */
function mmmd_reconcile_coupon_used_by( $code ) {
	global $wpdb;
	$coupon_id = wc_get_coupon_id_by_code( $code );
	if ( ! $coupon_id ) {
		return;
	}
	$order_ids = $wpdb->get_col( $wpdb->prepare(
		"SELECT DISTINCT order_id FROM {$wpdb->prefix}woocommerce_order_items WHERE order_item_type = 'coupon' AND LOWER(order_item_name) = %s",
		strtolower( $code )
	) );
	$live = array();
	foreach ( $order_ids as $order_id ) {
		$order = wc_get_order( $order_id );
		if ( ! $order || ! $order->has_status( array( 'pending', 'on-hold', 'processing', 'completed' ) ) ) {
			continue;
		}
		if ( $order->get_customer_id() ) {
			$live[] = (string) $order->get_customer_id();
		}
		if ( $order->get_billing_email() ) {
			$live[] = strtolower( $order->get_billing_email() );
			$user   = get_user_by( 'email', $order->get_billing_email() );
			if ( $user ) {
				$live[] = (string) $user->ID;
			}
		}
	}
	$rows    = $wpdb->get_results( $wpdb->prepare( "SELECT meta_id, meta_value FROM {$wpdb->postmeta} WHERE post_id = %d AND meta_key = '_used_by'", $coupon_id ) );
	$removed = 0;
	foreach ( $rows as $row ) {
		if ( ! in_array( strtolower( (string) $row->meta_value ), $live, true ) ) {
			delete_metadata_by_mid( 'post', $row->meta_id );
			$removed++;
		}
	}
	if ( $removed ) {
		$left = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->postmeta} WHERE post_id = %d AND meta_key = '_used_by'", $coupon_id ) );
		$used = (int) get_post_meta( $coupon_id, 'usage_count', true );
		if ( $used > $left ) {
			update_post_meta( $coupon_id, 'usage_count', $left );
		}
		clean_post_cache( $coupon_id );
		wp_cache_delete( WC_Cache_Helper::get_cache_prefix( 'coupons' ) . 'coupon_id_from_code_' . $code, 'coupons' );
	}
}

foreach ( array( 'cancelled', 'failed' ) as $mmmd_status ) {
	add_action( 'woocommerce_order_status_' . $mmmd_status, function ( $order_id ) {
		$order = wc_get_order( $order_id );
		if ( ! $order ) {
			return;
		}
		foreach ( $order->get_coupon_codes() as $code ) {
			mmmd_reconcile_coupon_used_by( $code );
		}
	}, 99 );
}

// One-time clean-up of the two Daily Quest codes.
add_action( 'admin_init', function () {
	if ( get_option( 'mmmd_coupon_reconcile_20261213' ) || ! current_user_can( 'manage_woocommerce' ) ) {
		return;
	}
	update_option( 'mmmd_coupon_reconcile_20261213', time(), false );
	foreach ( array( 'foundingfamily', 'dqfreeday' ) as $code ) {
		mmmd_reconcile_coupon_used_by( $code );
	}
} );

add_action( 'wp_footer', function () {
	if ( ! mmmd_xc_is_checkout() ) {
		return;
	}
	?>
	<span id="mmmd-cart-total" data-total="<?php echo esc_attr( mmmd_xc_cart_total() ); ?>" hidden></span>
	<style>
		.mmmd-coupon { margin: 18px 0 14px; }
		.mmmd-coupon label { display:block; font-weight:600; margin-bottom:6px; }
		.mmmd-coupon__row { display:flex; gap:8px; }
		.mmmd-coupon__row input { flex:1; min-width:0; padding:10px 12px; border:1px solid #cfd6d8; border-radius:8px; font-size:16px; }
		.mmmd-coupon__row .button { border-radius:8px; padding:10px 18px; }
		.mmmd-coupon__msg .woocommerce-error, .mmmd-coupon__msg .woocommerce-message, .mmmd-coupon__msg .woocommerce-info { margin:10px 0 0; }
		#order_review > .woocommerce-terms-and-conditions-wrapper { margin: 6px 0 16px; }
		.mmmd-hide-wallets { display:none !important; }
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
		// Reload when the total crosses $0, so Stripe sets up the right kind of form.
		var KEY = 'mmmd_checkout_fields';
		function totalNow() { var t = $('#mmmd-cart-total').data('total'); return t === undefined ? null : parseFloat(t); }
		var startTotal = totalNow();
		function toggleWallets(t) { $('.wcpay-express-checkout-wrapper').toggleClass('mmmd-hide-wallets', t !== null && t <= 0); }
		toggleWallets(startTotal);
		$(document.body).on('updated_checkout', function () {
			var t = totalNow();
			toggleWallets(t);
			if (t === null || startTotal === null) { return; }
			if ((t <= 0) !== (startTotal <= 0)) {
				var keep = {};
				$('form.checkout').find('input[type=text], input[type=email], input[type=tel], textarea, select').each(function () {
					if (this.name && this.value) { keep[this.name] = this.value; }
				});
				try { sessionStorage.setItem(KEY, JSON.stringify(keep)); } catch (e) {}
				$('form.checkout').block({ message: null, overlayCSS: { background: '#fff', opacity: 0.6 } });
				window.location.reload();
			}
		});
		try {
			var kept = JSON.parse(sessionStorage.getItem(KEY) || 'null');
			sessionStorage.removeItem(KEY);
			if (kept) {
				$.each(kept, function (name, val) {
					var $f = $('form.checkout').find('[name="' + name.replace(/"/g, '') + '"]').first();
					if ($f.length && !$f.val()) { $f.val(val).trigger('change'); }
				});
			}
		} catch (e) {}
		$(document).on('click', '#mmmd-coupon-apply', function (e) { e.preventDefault(); apply(); });
		$(document).on('keydown', '#mmmd-coupon-code', function (e) { if (e.key === 'Enter') { e.preventDefault(); apply(); } });
	})(jQuery);
	</script>
	<?php
}, 50 );
