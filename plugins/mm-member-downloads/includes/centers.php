<?php
/**
 * Differentiated Center Builder: a stand alone page at /center-builder/ for subscribers (both paths).
 * Everything runs in the teacher's browser; nothing is saved on the site.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mmmd_centers_url() {
	return home_url( '/center-builder/' );
}

function mmmd_centers_can_use( $user_id ) {
	return $user_id && ( user_can( $user_id, 'manage_woocommerce' ) || ! empty( mmmd_user_memberships( $user_id ) ) );
}

add_action( 'init', function () {
	add_rewrite_rule( '^center-builder/?$', 'index.php?mmmd_centers=1', 'top' );
	if ( get_option( 'mmmd_centers_rw' ) !== '1' ) {
		flush_rewrite_rules( false );
		update_option( 'mmmd_centers_rw', '1' );
	}
} );

add_filter( 'query_vars', function ( $v ) {
	$v[] = 'mmmd_centers';
	return $v;
} );

add_action( 'template_redirect', function () {
	if ( ! get_query_var( 'mmmd_centers' ) ) {
		return;
	}
	nocache_headers();
	header( 'X-Robots-Tag: noindex, nofollow' );
	$uid     = get_current_user_id();
	$account = wc_get_page_permalink( 'myaccount' );
	if ( ! $uid ) {
		wp_safe_redirect( add_query_arg( 'redirect_to', rawurlencode( mmmd_centers_url() ), $account ) );
		exit;
	}
	status_header( 200 );
	if ( ! mmmd_centers_can_use( $uid ) ) {
		$url = mmmd_get( 'membership_url' );
		echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>Center Builder</title><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Outfit:wght@600&family=Poppins:wght@400;600&display=swap"></head>'
			. '<body style="margin:0;background:#f3f4f7;font-family:Poppins,sans-serif;color:#1d2433"><div style="max-width:560px;margin:60px auto;text-align:center;background:#EEF8F8;border-radius:18px;padding:28px 22px">'
			. '<h1 style="font-family:Outfit,sans-serif;font-weight:600;margin:0 0 8px;color:#397E83;font-size:1.5rem">The Center Builder is for subscribers</h1>'
			. '<p style="margin:0 0 16px">It comes with the Markers and Minions subscription, along with full access to the entire catalog for your grade.</p>'
			. ( $url ? '<a href="' . esc_url( $url ) . '" style="display:inline-block;background:#F297AE;color:#fff;font-weight:600;padding:12px 22px;border-radius:999px;text-decoration:none">See the subscription</a>' : '' )
			. '</div></body></html>';
		exit;
	}
	$html = file_get_contents( __DIR__ . '/centers-view.html' );
	$back = function_exists( 'mmmd_tools_page_url' ) && mmmd_tools_page_url() ? mmmd_tools_page_url() : $account;
	echo str_replace( '{{ACCOUNT}}', esc_url( $back ), $html ); // phpcs:ignore
	exit;
} );

/* ---- Link in the account menu, after the Weekly Planner ---- */
add_filter( 'woocommerce_account_menu_items', function ( $items ) {
	if ( ! mmmd_centers_can_use( get_current_user_id() ) ) {
		return $items;
	}
	$new = array();
	foreach ( $items as $key => $label ) {
		$new[ $key ] = $label;
		if ( 'mmmd-planner' === $key ) {
			$new['mmmd-centers'] = 'Center Builder';
		}
	}
	if ( ! isset( $new['mmmd-centers'] ) ) {
		$new['mmmd-centers'] = 'Center Builder';
	}
	return $new;
}, 30 );

add_filter( 'woocommerce_get_endpoint_url', function ( $url, $endpoint ) {
	return 'mmmd-centers' === $endpoint ? mmmd_centers_url() : $url;
}, 10, 2 );
