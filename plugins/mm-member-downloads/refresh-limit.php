<?php
/**
 * Refresh limit (added Dec 10 2026).
 * Stops one logged-in visitor from reloading pages nonstop and using up the
 * site's SiteGround CPU. If one login opens more than 20 logged-in pages in a
 * minute, they see a short "please wait a minute" page until the minute is up.
 * Checkout, cart, wp-admin, downloads, AJAX and REST calls are never counted.
 * To turn it off, remove the require line for this file from the main plugin file.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Who it applies to: 'admin_test' = only administrators (for testing), 'all' = every logged-in non-admin.
if ( ! defined( 'MMRL_MODE' ) ) {
	define( 'MMRL_MODE', 'all' );
}
if ( ! defined( 'MMRL_LIMIT' ) ) {
	define( 'MMRL_LIMIT', 20 ); // pages per login per minute
}

add_action( 'template_redirect', 'mmrl_refresh_limit', 0 );

function mmrl_refresh_limit() {
	if ( ! is_user_logged_in() || is_admin() ) {
		return;
	}
	if ( wp_doing_ajax() || wp_doing_cron() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return;
	}
	if ( 'GET' !== ( isset( $_SERVER['REQUEST_METHOD'] ) ? strtoupper( $_SERVER['REQUEST_METHOD'] ) : 'GET' ) ) {
		return;
	}
	if ( isset( $_GET['wc-ajax'] ) ) {
		return;
	}
	// Never count file downloads.
	$qs = isset( $_SERVER['QUERY_STRING'] ) ? strtolower( (string) $_SERVER['QUERY_STRING'] ) : '';
	if ( false !== strpos( $qs, 'download' ) ) {
		return;
	}
	// Never count checkout or cart.
	if ( function_exists( 'is_checkout' ) && ( is_checkout() || is_cart() ) ) {
		return;
	}
	if ( is_feed() || is_robots() || is_favicon() || is_404() ) {
		return;
	}

	$is_admin_user = current_user_can( 'manage_options' );
	if ( 'admin_test' === MMRL_MODE && ! $is_admin_user ) {
		return;
	}
	if ( 'all' === MMRL_MODE && $is_admin_user ) {
		return;
	}

	$key    = 'mmrl_' . get_current_user_id();
	$now    = time();
	$window = 60;
	$data   = get_transient( $key );
	if ( ! is_array( $data ) || ! isset( $data['t'], $data['n'] ) || ( $now - (int) $data['t'] ) >= $window ) {
		$data = array( 't' => $now, 'n' => 0 );
	}
	$data['n']++;
	set_transient( $key, $data, $window );

	if ( $data['n'] <= MMRL_LIMIT ) {
		return;
	}

	$wait = max( 5, $window - ( $now - (int) $data['t'] ) );
	status_header( 429 );
	nocache_headers();
	header( 'Retry-After: ' . $wait );
	header( 'Content-Type: text/html; charset=utf-8' );
	echo '<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Please wait a minute</title>'
		. '<style>body{font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;color:#333;max-width:520px;margin:15vh auto;padding:0 24px;text-align:center;line-height:1.5}</style></head><body>'
		. '<h1 style="font-size:22px">Please wait a minute</h1>'
		. '<p>This page has been opened a lot in the last minute, so we paused it for a moment. Please try again in about a minute.</p>'
		. '</body></html>';
	exit;
}
