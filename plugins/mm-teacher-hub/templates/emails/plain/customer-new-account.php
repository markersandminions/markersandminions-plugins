<?php
/**
 * Customer new account email, plain text (Markers and Minions version).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$first = function_exists( 'mmth_email_first_name' ) ? mmth_email_first_name( isset( $email ) ? $email : null ) : 'there';
$login = ( isset( $email ) && ! empty( $email->user_email ) ) ? $email->user_email : ( isset( $user_login ) ? $user_login : '' );

echo "= " . wp_strip_all_tags( $email_heading ) . " =\n\n";
echo 'Hi ' . esc_html( $first ) . ",\n\n";
echo "Welcome to Markers and Minions. Your free account is all set, and the Teacher Hub is open for you to look around, download this month's freebie and try the free tools.\n\n";
if ( ! empty( $password_generated ) && ! empty( $set_password_url ) ) {
	echo 'Choose a password so you can log back in any time. Your username is your email address (' . esc_html( $login ) . ").\n";
	echo esc_url_raw( $set_password_url ) . "\n\n";
} else {
	echo 'You can log in with your email address (' . esc_html( $login ) . ") and the password you chose.\n\n";
}
echo 'Teacher Hub: ' . esc_url_raw( function_exists( 'mmth_hub_url' ) ? mmth_hub_url() : home_url( '/teacher-hub/' ) ) . "\n";
echo 'My account: ' . esc_url_raw( wc_get_page_permalink( 'myaccount' ) ) . "\n\n";
echo "If you have any questions, just reply to this email.\n\nToluca\nMarkers and Minions\n";
