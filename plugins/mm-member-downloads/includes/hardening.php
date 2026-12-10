<?php
/**
 * Site hardening (added Nov 16 2026 after a security review).
 * 1. Hides the public list of user accounts (usernames and email based slugs) from logged out visitors.
 * 2. Stops the old "?author=1" trick for finding usernames and sends author archive pages to the blog.
 * 3. Adds browser security headers: always use HTTPS, and never let another site frame the login,
 *    account, cart or checkout pages (clickjacking).
 * 4. One time clean up: renames the "admin" login and gives the two public author slugs neutral names.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* 1. User list in the REST API: only for people who can manage users. */
add_filter( 'rest_endpoints', function ( $endpoints ) {
	if ( current_user_can( 'list_users' ) ) {
		return $endpoints;
	}
	foreach ( array_keys( $endpoints ) as $route ) {
		if ( 0 === strpos( $route, '/wp/v2/users' ) && '/wp/v2/users/me' !== $route ) {
			unset( $endpoints[ $route ] );
		}
	}
	return $endpoints;
} );

/* The oEmbed data and sitemaps also name authors; keep usernames out of both. */
add_filter( 'oembed_response_data', function ( $data ) {
	unset( $data['author_name'], $data['author_url'] );
	return $data;
} );
add_filter( 'wp_sitemaps_add_provider', function ( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}, 10, 2 );
add_filter( 'wpseo_sitemap_exclude_author', '__return_true' );

/* 2. Author enumeration (?author=1) and author archive pages. */
add_action( 'template_redirect', function () {
	if ( is_user_logged_in() && current_user_can( 'list_users' ) ) {
		return;
	}
	if ( isset( $_GET['author'] ) || is_author() ) { // phpcs:ignore
		$blog = get_option( 'page_for_posts' ) ? get_permalink( (int) get_option( 'page_for_posts' ) ) : home_url( '/' );
		wp_safe_redirect( $blog, 301 );
		exit;
	}
}, 1 );

/* 3. Security headers. */
add_action( 'send_headers', function () {
	if ( headers_sent() ) {
		return;
	}
	if ( is_ssl() ) {
		header( 'Strict-Transport-Security: max-age=31536000' );
	}
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'X-Content-Type-Options: nosniff' );
	if ( mmmd_hard_no_frame() ) {
		header( 'X-Frame-Options: SAMEORIGIN' );
	}
} );
add_action( 'login_init', function () {
	if ( ! headers_sent() ) {
		header( 'X-Frame-Options: SAMEORIGIN' );
	}
} );
add_action( 'admin_init', function () {
	if ( ! headers_sent() && ! wp_doing_ajax() ) {
		header( 'X-Frame-Options: SAMEORIGIN' );
	}
} );

/** Pages that should never be shown inside another site's frame. Tool pages stay embeddable for Circle. */
function mmmd_hard_no_frame() {
	$path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/' ); // phpcs:ignore
	foreach ( array( 'shop/my-account', 'my-account', 'checkout', 'cart', 'wp-login.php', 'wp-admin' ) as $p ) {
		if ( 0 === strpos( $path, $p ) ) {
			return true;
		}
	}
	return false;
}

/* 4. One time account clean up. Runs once, the first time an administrator loads the dashboard. */
add_action( 'admin_init', function () {
	if ( get_option( 'mmmd_hard_users_done' ) || ! current_user_can( 'manage_options' ) || wp_doing_ajax() ) {
		return;
	}
	global $wpdb;
	$new_login = 'toluca_mma2u72'; // New login name for the old "admin" account. Logging in with the email address also works.
	$admin     = get_user_by( 'login', 'admin' );
	if ( $admin && $new_login && ! username_exists( $new_login ) ) {
		$wpdb->update( $wpdb->users, array( 'user_login' => $new_login, 'user_nicename' => 'toluca' ), array( 'ID' => $admin->ID ) ); // phpcs:ignore
		clean_user_cache( $admin->ID );
	}
	foreach ( get_users( array( 'role__in' => array( 'administrator', 'shop_manager', 'editor', 'author' ) ) ) as $u ) {
		if ( false !== strpos( $u->user_nicename, '-co' ) || false !== strpos( $u->user_nicename, '-com' ) || is_email( $u->user_login ) && sanitize_title( $u->user_login ) === $u->user_nicename ) {
			$slug = sanitize_title( $u->first_name ? $u->first_name . '-' . $u->ID : 'member-' . $u->ID );
			$wpdb->update( $wpdb->users, array( 'user_nicename' => $slug ), array( 'ID' => $u->ID ) ); // phpcs:ignore
			clean_user_cache( $u->ID );
		}
	}
	update_option( 'mmmd_hard_users_done', gmdate( 'c' ), false );
} );
