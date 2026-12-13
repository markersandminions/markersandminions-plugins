<?php
/**
 * The "your account has been created" email: friendlier wording, a password button and a
 * way into the Teacher Hub. Also makes the email address the username for new accounts.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter( 'woocommerce_locate_template', function ( $template, $template_name ) {
	$map = array(
		'emails/customer-new-account.php'       => 'templates/emails/customer-new-account.php',
		'emails/plain/customer-new-account.php' => 'templates/emails/plain/customer-new-account.php',
	);
	if ( isset( $map[ $template_name ] ) && file_exists( MMTH_DIR . $map[ $template_name ] ) ) {
		return MMTH_DIR . $map[ $template_name ];
	}
	return $template;
}, 20, 2 );

add_filter( 'woocommerce_email_subject_customer_new_account', function () {
	return 'Welcome to Markers and Minions, your free account is ready';
} );
add_filter( 'woocommerce_email_heading_customer_new_account', function () {
	return 'Your free account is ready';
} );

/** New accounts use the email address as the username (checkout sign ups too). */
add_filter( 'woocommerce_new_customer_username', function ( $username, $email ) {
	// Only when the email is a valid WordPress username as is. An email with a "+" (or other
	// characters WordPress won't allow in usernames) keeps WooCommerce's own generated username,
	// so checkout never stops with "Please enter a valid account username."
	if ( is_email( $email ) && ! username_exists( $email ) && sanitize_user( $email, true ) === $email ) {
		return $email;
	}
	return $username;
}, 10, 2 );

/** First name for the greeting, with a friendly fallback. */
function mmth_email_first_name( $email_obj ) {
	$user = ( is_object( $email_obj ) && isset( $email_obj->object ) && $email_obj->object instanceof WP_User ) ? $email_obj->object : null;
	if ( $user && $user->first_name ) {
		return $user->first_name;
	}
	return 'there';
}
