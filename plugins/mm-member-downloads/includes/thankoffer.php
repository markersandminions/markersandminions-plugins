<?php
/**
 * The page teachers see right after they get a free resource (order received page).
 * Downloads first, then one small paid resource that goes with the freebie, then a small free trial link.
 * Added Dec 25 2026.
 *
 * mmto_live() stays false until Toluca says yes. Until then it only runs on the staging copy.
 * To match another freebie, add a set to mmto_sets().
 */
defined( 'ABSPATH' ) || exit;

function mmto_live() {
	return false;
}

function mmto_on() {
	return mmto_live() || false !== strpos( (string) wp_parse_url( home_url(), PHP_URL_HOST ), 'staging' );
}

function mmto_sets() {
	$copy = array(
		'h' => 'Need an easier way to grade their writing?',
		'p' => 'These rubrics cover opinion, informational and narrative writing. You check off approaching, on level or above for each standard, and your students get their own kid friendly checklists.',
		'n' => 'rubrics',
	);
	return array(
		// Winter Writing Workshop, Grades 3 to 6.
		$copy + array(
			'for'   => array( 48428, 48429, 48430 ),
			'offer' => array( '3' => 31915, '4' => 31913, '5' => 31907 ),
			'img'   => 'block-third-grade-writing-rubrics.jpg',
			'alt'   => 'Third grade narrative and opinion writing rubrics on a blue table',
		),
		// Winter Writing Workshop, Grades K to 2.
		$copy + array(
			'for'   => array( 48425, 48426, 48427 ),
			'offer' => array( '1' => 31919, '2' => 31917 ),
			'img'   => 'block-second-grade-writing-rubrics.jpg',
			'alt'   => 'Second grade narrative and opinion writing rubrics on a blue table',
		),
	);
}

/** The offer for this order, or null when the order isn't a free one we have a match for. */
function mmto_for_order( $order ) {
	static $memo = array();
	if ( ! mmto_on() || ! $order instanceof WC_Order || (float) $order->get_total() > 0 || $order->has_status( array( 'failed', 'cancelled' ) ) ) {
		return null;
	}
	$oid = $order->get_id();
	if ( array_key_exists( $oid, $memo ) ) {
		return $memo[ $oid ];
	}
	$memo[ $oid ] = null;
	if ( function_exists( 'wcs_order_contains_subscription' ) && wcs_order_contains_subscription( $order, 'any' ) ) {
		return null;
	}
	$ids = array();
	foreach ( $order->get_items() as $item ) {
		$ids[] = (int) $item->get_product_id();
	}
	$found = null;
	foreach ( mmto_sets() as $set ) {
		if ( array_intersect( $set['for'], $ids ) ) {
			if ( $found ) { // Both grade bands in one order: offer every grade.
				$found['offer'] = $found['offer'] + $set['offer'];
				ksort( $found['offer'] );
			} else {
				$found = $set;
			}
		}
	}
	if ( ! $found ) {
		return null;
	}
	$uid  = (int) $order->get_customer_id();
	$mail = $order->get_billing_email();
	foreach ( $found['offer'] as $g => $pid ) {
		$p = wc_get_product( $pid );
		// Never offer something they already own or that their subscription includes.
		if ( ! $p || 'publish' !== $p->get_status() || ! $p->is_purchasable() || in_array( $pid, $ids, true )
			|| wc_customer_bought_product( $mail, $uid, $pid )
			|| ( $uid && ! user_can( $uid, 'manage_woocommerce' ) && function_exists( 'mmmd_covered_for_user' ) && mmmd_covered_for_user( $uid, $pid ) ) ) {
			unset( $found['offer'][ $g ] );
		}
	}
	// Checkout already asks what they teach. If exactly one of their grades fits, pick it for them.
	$teach          = array_filter( array_map( 'strval', (array) $order->get_meta( '_mm_teach_grades' ) ), 'strlen' );
	$fit            = array_values( array_intersect( array_map( 'strval', array_keys( $found['offer'] ) ), $teach ) );
	if ( ! $fit && $teach && ! array_diff( $teach, array( 'k', '1', '2', '3', '4', '5', '6' ) ) ) {
		$found['offer'] = array(); // They told us their grade and there are no rubrics for it, so just the trial link.
	}
	$found['pick']  = 1 === count( $fit ) ? $fit[0] : '';
	$found['trial'] = ! ( $uid && function_exists( 'mmmd_has_had_subscription' ) && mmmd_has_had_subscription( $uid ) );
	$memo[ $oid ]   = $found;
	return $found;
}

add_filter( 'body_class', function ( $c ) {
	if ( function_exists( 'is_order_received_page' ) && is_order_received_page() ) {
		$o = wc_get_order( absint( get_query_var( 'order-received' ) ) );
		if ( $o && mmto_for_order( $o ) ) {
			$c[] = 'mmto';
		}
	}
	return $c;
} );

add_filter( 'woocommerce_thankyou_order_received_text', function ( $text, $order ) {
	if ( ! $order || ! mmto_for_order( $order ) ) {
		return $text;
	}
	return '<span class="mmto-h" role="heading" aria-level="1">Your freebie is ready!</span><span class="mmto-s">The links are in your email too, and they\'re always in My Account.</span>';
}, 30, 2 );

/* The offer sits between the downloads and the receipt, and the receipt folds up. */
add_action( 'woocommerce_order_details_before_order_table', function ( $order ) {
	$s = is_order_received_page() ? mmto_for_order( $order ) : null;
	if ( ! $s ) {
		return;
	}
	if ( $s['offer'] ) {
		$one = 1 === count( $s['offer'] );
		echo '<div class="mmto-of"><img src="' . esc_url( mmrd_photo( $s['img'] ) ) . '" alt="' . esc_attr( $s['alt'] ) . '" width="1200" height="675"><div class="mmto-t">';
		echo '<h2>' . esc_html( $s['h'] ) . '</h2><p>' . esc_html( $s['p'] ) . '</p>';
		if ( ! $one ) {
			echo '<div class="mmto-q" id="mmto-q">What grade do you teach?</div><div class="mmto-g" role="group" aria-labelledby="mmto-q">';
		}
		$sel = null;
		foreach ( $s['offer'] as $g => $pid ) {
			$p     = wc_get_product( $pid );
			$n     = (int) $p->get_review_count();
			$price = html_entity_decode( wp_strip_all_tags( wc_price( wc_get_price_to_display( $p ), array( 'decimals' => floor( (float) $p->get_price() ) === (float) $p->get_price() ? 0 : 2 ) ) ) );
			$data  = array(
				'u' => add_query_arg( array( 'mm_ty' => $pid, 'mm_from' => $order->get_id() ), wc_get_checkout_url() ),
				't' => 'Get the Grade ' . $g . ' ' . $s['n'] . ', ' . $price,
				'r' => $n >= 5 ? number_format( (float) $p->get_average_rating(), 1 ) . ' from ' . $n . ' teacher reviews' : '',
			);
			$is    = $one || (string) $g === $s['pick'];
			$sel   = $is ? $data : $sel;
			if ( ! $one ) {
				echo '<button type="button" aria-pressed="' . ( $is ? 'true' : 'false' ) . '" aria-label="Grade ' . esc_attr( $g ) . '" data-o="' . esc_attr( wp_json_encode( $data ) ) . '">' . esc_html( $g ) . '</button>';
			}
		}
		if ( ! $one ) {
			echo '</div>';
		}
		echo '<a class="mmto-b' . ( $sel ? '' : ' off' ) . '" rel="nofollow" ' . ( $sel ? 'href="' . esc_url( $sel['u'] ) . '"' : 'aria-disabled="true"' ) . '>' . esc_html( $sel ? $sel['t'] : 'Pick your grade' ) . '</a>';
		echo '<p class="mmto-r"' . ( $sel && $sel['r'] ? '' : ' hidden' ) . '><span aria-hidden="true">&#9733;</span> <span class="x">' . esc_html( $sel ? $sel['r'] : '' ) . '</span></p>';
		echo '</div></div>';
		if ( ! $order->get_meta( '_mm_offer_shown' ) && ! current_user_can( 'manage_woocommerce' ) ) {
			$order->update_meta_data( '_mm_offer_shown', implode( ',', $s['offer'] ) );
			$order->save_meta_data();
		}
	}
	if ( $s['trial'] ) {
		echo '<p class="mmto-tr">Want more for your grade? <a href="' . esc_url( home_url( '/try/' ) ) . '">Try my subscription free for 3 days</a></p>';
	}
	echo '<details class="mmto-d"><summary>Order details</summary>';
}, 5 );

add_action( 'woocommerce_order_details_after_order_table', function ( $order ) {
	if ( is_order_received_page() && mmto_for_order( $order ) ) {
		echo '</details>';
	}
}, 99 );

/* The button puts the one resource in the cart (never twice) and goes straight to checkout. */
add_action( 'template_redirect', function () {
	if ( empty( $_GET['mm_ty'] ) || ! mmto_on() || ! function_exists( 'WC' ) || ! WC()->cart ) { // phpcs:ignore
		return;
	}
	$pid = absint( $_GET['mm_ty'] ); // phpcs:ignore
	$ok  = false;
	foreach ( mmto_sets() as $s ) {
		$ok = $ok || in_array( $pid, $s['offer'], true );
	}
	if ( $ok ) {
		$in = false;
		foreach ( WC()->cart->get_cart() as $row ) {
			$in = $in || (int) $row['product_id'] === $pid;
		}
		if ( ! $in ) {
			WC()->cart->add_to_cart( $pid );
		}
		if ( WC()->session ) {
			$seen         = (array) WC()->session->get( 'mm_ty', array() );
			$seen[ $pid ] = absint( isset( $_GET['mm_from'] ) ? $_GET['mm_from'] : 0 ); // phpcs:ignore
			WC()->session->set( 'mm_ty', $seen );
		}
	}
	wp_safe_redirect( wc_get_checkout_url() );
	exit;
}, 4 );

/* Mark orders that came from the offer, so we can count how many teachers took it. */
add_action( 'woocommerce_checkout_create_order_line_item', function ( $item, $key, $values, $order ) {
	$seen = WC()->session ? (array) WC()->session->get( 'mm_ty', array() ) : array();
	$pid  = (int) $values['product_id'];
	if ( isset( $seen[ $pid ] ) ) {
		$item->add_meta_data( '_mm_from_freebie', $seen[ $pid ] ? $seen[ $pid ] : 'yes', true );
		$order->update_meta_data( '_mm_from_freebie_offer', 'yes' );
	}
}, 10, 4 );

add_action( 'wp_footer', function () {
	if ( ! function_exists( 'is_order_received_page' ) || ! is_order_received_page() || ! in_array( 'mmto', get_body_class(), true ) ) {
		return;
	}
	?>
<style>
.mmto .woocommerce-order-overview,.mmto .woocommerce-customer-details,.mmto .woocommerce-order-downloads__title,.mmto .woocommerce-order>p:not(.woocommerce-thankyou-order-received){display:none!important}
.mmto .woocommerce-thankyou-order-received{margin:0 0 20px!important}
.mmto-h{display:block;font-size:36px;line-height:1.15;font-weight:700;color:#17544f}
.mmto-s{display:block;font-size:18px;line-height:1.5;color:#4d5a5a;margin-top:6px}
.mmto-of{display:grid;grid-template-columns:1fr 1fr;margin:14px 0 0;background:#fbf7f0;border-radius:22px;overflow:hidden}
.mmto-of img{width:100%;height:100%!important;min-height:380px;object-fit:cover;display:block;border-radius:0}
.mmto-t{padding:32px 34px;align-self:center}
.mmto .mmto-t h2{font-size:28px;line-height:1.2;margin:0 0 10px;color:#17544f;font-weight:700;text-align:left}
.mmto-t p{font-size:17px;line-height:1.5;margin:0 0 16px;color:#3c4a49}
.mmto-q{font-weight:600;font-size:16px;margin:0 0 8px;color:#1f2a2a}
.mmto-g{display:flex;flex-wrap:wrap;gap:10px;margin:0 0 18px}
.mmto .mmto-g button{border:2px solid #d9cdbb;background:#fff;border-radius:12px;padding:0;width:54px;height:48px;font-weight:600;font-size:17px;line-height:1;color:#17544f;cursor:pointer;box-shadow:none}
.mmto .mmto-g button:hover{border-color:#17544f;background:#fff;color:#17544f}
.mmto .mmto-g button[aria-pressed=true]{background:#17544f;border-color:#17544f;color:#fff}
.mmto .mmto-b{display:inline-block;background:#ee7488;color:#fff!important;font-weight:700;font-size:18px;line-height:1.2;border-radius:999px;padding:15px 28px;text-decoration:none!important;text-align:center}
.mmto .mmto-b.off{background:#e6dccd;color:#5d5648!important;cursor:pointer}
.mmto-t .mmto-r{font-size:15px;margin:12px 0 0;color:#5b6766}
.mmto-tr{margin:22px 0 0;text-align:center;font-size:17px;color:#3c4a49}
.mmto .mmto-tr a{color:#17544f;font-weight:600;text-decoration:underline}
.mmto .woocommerce-order-downloads{margin-bottom:0!important}
.mmto-d{margin:24px 0 50px;border-top:1px solid #e6ecea;padding-top:14px}
.mmto-d summary{cursor:pointer;font-size:16px;color:#4d5a5a;padding:6px 0}
.mmto-d .woocommerce-order-details__title{display:none}
@media(max-width:767px){.mmto .woocommerce-order{padding:0 16px;box-sizing:border-box}.mmto .woocommerce-order-downloads td{text-align:left!important}.mmto .woocommerce-order-downloads .woocommerce-MyAccount-downloads-file,.mmto .woocommerce-order-downloads a.button{text-align:center!important;justify-content:center!important}.mmto-h{font-size:29px}.mmto-of{grid-template-columns:1fr}.mmto-of img{min-height:0;height:210px!important}.mmto-t{padding:24px 20px}.mmto .mmto-t h2{font-size:25px}.mmto .mmto-b{display:block}}
</style>
<script>
(function(){
	// The page builder's own "Order received" title is replaced by ours.
	document.querySelectorAll('h1').forEach(function(h){if(/^\s*order received\s*$/i.test(h.textContent)){var w=h.closest('.elementor-widget')||h;w.style.display='none';}});
	var b=document.querySelector('.mmto-b'),r=document.querySelector('.mmto-r'),g=document.querySelectorAll('.mmto-g button');
	g.forEach(function(x){x.addEventListener('click',function(){
		var o=JSON.parse(x.dataset.o);
		g.forEach(function(y){y.setAttribute('aria-pressed',y===x?'true':'false');});
		b.classList.remove('off');b.removeAttribute('aria-disabled');b.href=o.u;b.textContent=o.t;
		r.hidden=!o.r;r.querySelector('.x').textContent=o.r;
	});});
	if(b)b.addEventListener('click',function(e){if(!b.getAttribute('href')){e.preventDefault();if(g[0])g[0].focus();}});
})();
</script>
	<?php
}, 30 );

/* Test site only: never let a test order reach Kit, or Toluca's phone. The copy has the live store's app connection and
 * order numbers, so on Dec 25 2026 practice orders buzzed her phone as if they were real orders from Dec 10. */
add_filter( 'pre_http_request', function ( $pre, $args, $url ) {
	$host = (string) wp_parse_url( $url, PHP_URL_HOST );
	if ( false !== strpos( (string) wp_parse_url( home_url(), PHP_URL_HOST ), 'staging' ) && preg_match( '/(^|\.)(kit|convertkit|wordpress|jetpack|wp)\.com$/i', $host ) ) {
		return new WP_Error( 'mm_staging', 'Blocked on the test site.' );
	}
	return $pre;
}, 5, 3 );

/* Test site only: ?mm_ty_test=48428&g=3 makes a free practice order and opens its thank-you page. */
add_action( 'template_redirect', function () {
	if ( empty( $_GET['mm_ty_test'] ) || false === strpos( (string) wp_parse_url( home_url(), PHP_URL_HOST ), 'staging' ) ) { // phpcs:ignore
		return;
	}
	if ( 'last' === $_GET['mm_ty_test'] ) { // phpcs:ignore
		$had = wc_get_orders( array( 'billing_email' => 'practice-order@example.com', 'limit' => 1, 'orderby' => 'id', 'order' => 'DESC' ) );
		if ( $had ) {
			wp_safe_redirect( $had[0]->get_checkout_order_received_url() );
			exit;
		}
	}
	if ( ! get_option( 'mm_practice_orders' ) ) {
		wp_die( 'Practice orders are off, because they can send alerts to the phone app.' );
	}
	$pid = absint( $_GET['mm_ty_test'] ); // phpcs:ignore
	$ok  = false;
	foreach ( mmto_sets() as $s ) {
		$ok = $ok || in_array( $pid, $s['for'], true );
	}
	if ( ! $ok ) {
		return;
	}
	$o = wc_create_order();
	$o->add_product( wc_get_product( $pid ) );
	$o->set_billing_first_name( 'Practice' );
	$o->set_billing_last_name( 'Order' );
	$o->set_billing_email( 'practice-order@example.com' );
	if ( ! empty( $_GET['g'] ) ) { // phpcs:ignore
		$o->update_meta_data( '_mm_teach_grades', array_map( 'sanitize_text_field', explode( ',', wp_unslash( $_GET['g'] ) ) ) ); // phpcs:ignore
	}
	$o->calculate_totals();
	$o->update_status( 'completed' );
	wp_safe_redirect( $o->get_checkout_order_received_url() );
	exit;
}, 3 );
