<?php
/**
 * Classroom Display: a stand alone page at /classroom-display/ for subscribers (both paths).
 * Everything runs in the teacher's browser; nothing is saved on the site.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mmmd_display_url() {
	return home_url( '/classroom-display/' );
}

function mmmd_display_can_use( $user_id ) {
	return $user_id && ( user_can( $user_id, 'manage_woocommerce' ) || ! empty( mmmd_user_memberships( $user_id ) ) );
}

add_action( 'init', function () {
	add_rewrite_rule( '^classroom-display/?$', 'index.php?mmmd_display=1', 'top' );
	if ( get_option( 'mmmd_display_rw' ) !== '1' ) {
		flush_rewrite_rules( false );
		update_option( 'mmmd_display_rw', '1' );
	}
} );

add_filter( 'query_vars', function ( $v ) {
	$v[] = 'mmmd_display';
	return $v;
} );

add_action( 'template_redirect', function () {
	if ( ! get_query_var( 'mmmd_display' ) ) {
		return;
	}
	nocache_headers();
	header( 'X-Robots-Tag: noindex, nofollow' );
	$uid     = get_current_user_id();
	$account = wc_get_page_permalink( 'myaccount' );
	if ( ! $uid ) {
		wp_safe_redirect( add_query_arg( 'redirect_to', rawurlencode( mmmd_display_url() ), $account ) );
		exit;
	}
	status_header( 200 );
	if ( ! mmmd_display_can_use( $uid ) ) {
		$url = mmmd_get( 'membership_url' );
		echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>Classroom Display</title><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Outfit:wght@600&family=Poppins:wght@400;600&display=swap"></head>'
			. '<body style="margin:0;background:#f3f4f7;font-family:Poppins,sans-serif;color:#1d2433"><div style="max-width:560px;margin:60px auto;text-align:center;background:#EEF8F8;border-radius:18px;padding:28px 22px">'
			. '<h1 style="font-family:Outfit,sans-serif;font-weight:600;margin:0 0 8px;color:#397E83;font-size:1.5rem">The Classroom Display is for subscribers</h1>'
			. '<p style="margin:0 0 16px">It comes with the Markers and Minions subscription, along with full access to the entire catalog for your grade.</p>'
			. ( $url ? '<a href="' . esc_url( $url ) . '" style="display:inline-block;background:#F297AE;color:#fff;font-weight:600;padding:12px 22px;border-radius:999px;text-decoration:none">See the subscription</a>' : '' )
			. '</div></body></html>';
		exit;
	}
	$html = file_get_contents( __DIR__ . '/display-view.html' );
	$back = function_exists( 'mmmd_tools_page_url' ) && mmmd_tools_page_url() ? mmmd_tools_page_url() : $account;
	echo str_replace( '{{ACCOUNT}}', esc_url( $back ), $html ); // phpcs:ignore
	exit;
} );

