<?php
/**
 * Plugin Name: Markers and Minions Daily Tools Grade Switch
 * Description: Lets teachers move their yearly Daily Spiral Review (and Math Daily Spiral Review) subscription to a different grade once per calendar year, from My Account. Same price and renewal date; the old grade closes and the new one opens right away. Teachers' saved progress lives in their own browser per grade, so nothing is lost.
 * Version: 1.0.0
 * Author: Markers and Minions
 * Requires Plugins: woocommerce
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'MMGS_ENDPOINT', 'daily-tools-grade' );

/* Each family is one daily tool. A subscription line item whose product SKU is in a family can be moved to another grade of the same family. */
function mmgs_families() {
	$f = array(
		'dsr'  => array( 'name' => 'Daily Spiral Review', 'skus' => array( 1 => 'MM-DSR-G1', 2 => 'MM-DSR-G2', 3 => 'MM-DSR-G3', 4 => 'MM-DSR-G4', 5 => 'MM-DSR-G5' ) ),
		'dsrm' => array( 'name' => 'Math Daily Spiral Review', 'skus' => array( 1 => 'MM-DSRM-G1', 2 => 'MM-DSRM-G2', 3 => 'MM-DSRM-G3', 4 => 'MM-DSRM-G4', 5 => 'MM-DSRM-G5' ) ),
	);
	return apply_filters( 'mmgs_families', $f );
}

/* product id for a family and grade, 0 when that product does not exist or is not published */
function mmgs_product_id( $fam, $grade ) {
	$f = mmgs_families();
	if ( empty( $f[ $fam ]['skus'][ $grade ] ) || ! function_exists( 'wc_get_product_id_by_sku' ) ) { return 0; }
	$pid = (int) wc_get_product_id_by_sku( $f[ $fam ]['skus'][ $grade ] );
	if ( ! $pid || 'publish' !== get_post_status( $pid ) ) { return 0; }
	return $pid;
}

/* which family and grade a product belongs to */
function mmgs_lookup( $product_id ) {
	$sku = (string) get_post_meta( (int) $product_id, '_sku', true );
	if ( '' === $sku ) { return null; }
	foreach ( mmgs_families() as $fam => $info ) {
		foreach ( $info['skus'] as $g => $s ) {
			if ( $s === $sku ) { return array( $fam, (int) $g ); }
		}
	}
	return null;
}

/* the calendar year in the store's time zone */
function mmgs_year() { return (int) wp_date( 'Y' ); }

/* every switchable line on the current user's active subscriptions */
function mmgs_rows( $user_id = 0 ) {
	$user_id = $user_id ? $user_id : get_current_user_id();
	$rows    = array();
	if ( ! $user_id || ! function_exists( 'wcs_get_users_subscriptions' ) ) { return $rows; }
	foreach ( wcs_get_users_subscriptions( $user_id ) as $sub ) {
		if ( ! $sub->has_status( array( 'active', 'pending-cancel' ) ) ) { continue; }
		foreach ( $sub->get_items() as $item_id => $item ) {
			$hit = mmgs_lookup( $item->get_product_id() );
			if ( ! $hit ) { continue; }
			$used = (int) $sub->get_meta( '_mmgs_switch_year_' . $hit[0] );
			$rows[] = array( 'sub' => $sub, 'item_id' => $item_id, 'item' => $item, 'fam' => $hit[0], 'grade' => $hit[1], 'used' => ( $used === mmgs_year() ) );
		}
	}
	return $rows;
}

/* grades this user already owns in a family, so we never move them onto a grade they already have */
function mmgs_owned( $rows, $fam ) {
	$o = array();
	foreach ( $rows as $r ) { if ( $r['fam'] === $fam ) { $o[] = $r['grade']; } }
	return $o;
}

/* the switch itself: returns true or an error message */
function mmgs_switch( $user_id, $sub_id, $item_id, $to ) {
	$to   = (int) $to;
	$rows = mmgs_rows( $user_id );
	$row  = null;
	foreach ( $rows as $r ) { if ( (int) $r['sub']->get_id() === (int) $sub_id && (int) $r['item_id'] === (int) $item_id ) { $row = $r; } }
	if ( ! $row ) { return 'We could not find that subscription on your account.'; }
	if ( $row['used'] ) { return 'You have already changed grades this year. You can change again on January 1.'; }
	if ( $to === $row['grade'] ) { return 'That is already your grade.'; }
	if ( in_array( $to, mmgs_owned( $rows, $row['fam'] ), true ) ) { return 'You already have that grade.'; }
	$new = mmgs_product_id( $row['fam'], $to );
	if ( ! $new ) { return 'That grade is not available yet.'; }
	$product = wc_get_product( $new );
	if ( ! $product ) { return 'That grade is not available yet.'; }

	$sub  = $row['sub'];
	$item = $row['item'];
	$from = $row['grade'];
	$item->set_product_id( $new );
	$item->set_variation_id( 0 );
	$item->set_name( $product->get_name() );
	$item->save();
	$sub->update_meta_data( '_mmgs_switch_year_' . $row['fam'], mmgs_year() );
	$log   = (array) $sub->get_meta( '_mmgs_switch_log' );
	$log[] = array( 'when' => time(), 'fam' => $row['fam'], 'from' => $from, 'to' => $to );
	$sub->update_meta_data( '_mmgs_switch_log', $log );
	$sub->add_order_note( sprintf( 'Teacher changed %s from Grade %d to Grade %d (once per calendar year). Price and renewal date unchanged.', mmgs_families()[ $row['fam'] ]['name'], $from, $to ) );
	$sub->save();
	if ( function_exists( 'wc_delete_shop_order_transients' ) ) { wc_delete_shop_order_transients( $sub->get_id() ); }
	do_action( 'mmgs_switched', $sub, $row['fam'], $from, $to, $user_id );
	return true;
}

/* where each tool opens, for the "Open it" link after a switch */
function mmgs_open_url( $fam, $grade ) {
	$base = 'dsrm' === $fam ? '/math-daily-spiral-review/' : '/daily-spiral-review/';
	return apply_filters( 'mmgs_open_url', add_query_arg( 'grade', (int) $grade, home_url( $base ) ), $fam, $grade );
}

/* ---------- My Account: a "Daily Tools Grade" tab, only for teachers who own a daily tool ---------- */
add_action( 'init', function () { add_rewrite_endpoint( MMGS_ENDPOINT, EP_ROOT | EP_PAGES ); } );
register_activation_hook( __FILE__, function () { add_rewrite_endpoint( MMGS_ENDPOINT, EP_ROOT | EP_PAGES ); flush_rewrite_rules(); } );
register_deactivation_hook( __FILE__, function () { flush_rewrite_rules(); } );
add_filter( 'woocommerce_get_query_vars', function ( $v ) { $v[ MMGS_ENDPOINT ] = MMGS_ENDPOINT; return $v; } );
add_filter( 'woocommerce_endpoint_' . MMGS_ENDPOINT . '_title', function () { return 'Change My Daily Tools Grade'; } );
add_filter( 'woocommerce_account_menu_items', function ( $items ) {
	if ( ! is_user_logged_in() || ! mmgs_rows() ) { return $items; }
	$out = array();
	foreach ( $items as $k => $v ) {
		if ( 'customer-logout' === $k ) { $out[ MMGS_ENDPOINT ] = 'Daily Tools Grade'; }
		$out[ $k ] = $v;
	}
	if ( ! isset( $out[ MMGS_ENDPOINT ] ) ) { $out[ MMGS_ENDPOINT ] = 'Daily Tools Grade'; }
	return $out;
}, 30 );

/* handle the form before any output */
add_action( 'template_redirect', function () {
	if ( empty( $_POST['mmgs_switch'] ) || ! is_user_logged_in() ) { return; }
	if ( ! isset( $_POST['_mmgs'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_mmgs'] ) ), 'mmgs_switch' ) ) {
		wc_add_notice( 'That page was open too long. Please try again.', 'error' );
		return;
	}
	$res = mmgs_switch( get_current_user_id(), absint( $_POST['mmgs_sub'] ?? 0 ), absint( $_POST['mmgs_item'] ?? 0 ), absint( $_POST['mmgs_to'] ?? 0 ) );
	if ( true === $res ) {
		$fam = sanitize_key( wp_unslash( $_POST['mmgs_fam'] ?? 'dsr' ) );
		$to  = absint( $_POST['mmgs_to'] );
		$fn  = mmgs_families();
		wc_add_notice( sprintf( 'Done! Your %s is now Grade %d. <a href="%s">Open it</a>', esc_html( $fn[ $fam ]['name'] ?? 'daily tool' ), $to, esc_url( mmgs_open_url( $fam, $to ) ) ), 'success' );
	} else {
		wc_add_notice( esc_html( $res ), 'error' );
	}
	wp_safe_redirect( wc_get_account_endpoint_url( MMGS_ENDPOINT ) );
	exit;
} );

function mmgs_panel_html() {
	$rows = mmgs_rows();
	if ( ! $rows ) { return '<p>You do not have a Daily Spiral Review year right now.</p>'; }
	$fn  = mmgs_families();
	$css = '<style>.mmgs{display:grid;gap:16px;max-width:720px}.mmgs-card{border:2px solid #20383e;border-radius:18px;padding:18px 20px;background:#fff}.mmgs-card h3{margin:0 0 4px;font-size:20px}.mmgs-card p{margin:6px 0}.mmgs-row{display:flex;gap:10px;align-items:center;flex-wrap:wrap;margin-top:10px}.mmgs-row select{padding:8px 12px;border-radius:12px;border:2px solid #20383e;font-size:16px}.mmgs-row button{padding:10px 20px;border-radius:999px;border:0;background:#2d7d8a;color:#fff;font-weight:700;cursor:pointer;font-size:16px}.mmgs-note{font-size:14px;color:#555}</style>';
	$h   = $css . '<div class="mmgs"><p>Teaching a different grade this year? You can move your yearly access to a new grade once each calendar year. Your price and renewal date stay the same, and your class\'s saved place in each grade stays in your browser, so if you ever switch back you pick up where you left off.</p>';
	foreach ( $rows as $r ) {
		$name  = $fn[ $r['fam'] ]['name'];
		$owned = mmgs_owned( $rows, $r['fam'] );
		$opts  = '';
		foreach ( $fn[ $r['fam'] ]['skus'] as $g => $sku ) {
			if ( in_array( (int) $g, $owned, true ) || ! mmgs_product_id( $r['fam'], $g ) ) { continue; }
			$opts .= '<option value="' . (int) $g . '">Grade ' . (int) $g . '</option>';
		}
		$next = $r['sub']->get_date( 'next_payment' );
		$h   .= '<div class="mmgs-card"><h3>' . esc_html( $name ) . ': Grade ' . (int) $r['grade'] . '</h3>';
		if ( $next ) { $h .= '<p class="mmgs-note">Renews ' . esc_html( wp_date( 'F j, Y', strtotime( $next ) ) ) . '</p>'; }
		if ( $r['used'] ) {
			$h .= '<p>You already changed grades this year. You can change again on January 1, ' . ( mmgs_year() + 1 ) . '.</p>';
		} elseif ( ! $opts ) {
			$h .= '<p class="mmgs-note">No other grade is available to switch to right now.</p>';
		} else {
			$h .= '<form method="post" class="mmgs-row" onsubmit="return confirm(\'Move to the grade you picked? You can change grades once per calendar year.\');">'
				. wp_nonce_field( 'mmgs_switch', '_mmgs', true, false )
				. '<input type="hidden" name="mmgs_switch" value="1"><input type="hidden" name="mmgs_sub" value="' . (int) $r['sub']->get_id() . '"><input type="hidden" name="mmgs_item" value="' . (int) $r['item_id'] . '"><input type="hidden" name="mmgs_fam" value="' . esc_attr( $r['fam'] ) . '">'
				. '<label>Move to <select name="mmgs_to">' . $opts . '</select></label><button type="submit">Change grade</button></form>'
				. '<p class="mmgs-note">Once per calendar year. Your current grade closes and the new one opens right away.</p>';
		}
		$h .= '</div>';
	}
	return $h . '</div>';
}
add_action( 'woocommerce_account_' . MMGS_ENDPOINT . '_endpoint', function () { echo mmgs_panel_html(); } ); // phpcs:ignore
add_shortcode( 'mm_daily_tools_grade', function () { return is_user_logged_in() ? mmgs_panel_html() : ''; } );
