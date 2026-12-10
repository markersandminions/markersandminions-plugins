<?php
/**
 * Customer new account email (Markers and Minions version).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$first = function_exists( 'mmth_email_first_name' ) ? mmth_email_first_name( isset( $email ) ? $email : null ) : 'there';
$login = ( isset( $email ) && ! empty( $email->user_email ) ) ? $email->user_email : ( isset( $user_login ) ? $user_login : '' );
$btn   = 'display:inline-block;background:#ED758A;color:#ffffff;font-weight:bold;text-decoration:none;padding:13px 26px;border-radius:999px;margin:4px 8px 4px 0;';
$btn2  = 'display:inline-block;background:#ffffff;color:#397E83;font-weight:bold;text-decoration:none;padding:11px 24px;border-radius:999px;border:2px solid #CFE6E2;margin:4px 8px 4px 0;';

do_action( 'woocommerce_email_header', $email_heading, $email );
?>

<p>Hi <?php echo esc_html( $first ); ?>,</p>

<p>Welcome to Markers and Minions. Your free account is all set, and the Teacher Hub is open for you to look around, download this month's freebie and try the free tools.</p>

<?php if ( ! empty( $password_generated ) && ! empty( $set_password_url ) ) : ?>
	<p>Choose a password so you can log back in any time. You will use your email address (<strong><?php echo esc_html( $login ); ?></strong>) as your username.</p>
	<p><a href="<?php echo esc_url( $set_password_url ); ?>" style="<?php echo esc_attr( $btn ); ?>">Set my password</a></p>
<?php else : ?>
	<p>You can log in any time with your email address (<strong><?php echo esc_html( $login ); ?></strong>) and the password you chose.</p>
<?php endif; ?>

<p><a href="<?php echo esc_url( function_exists( 'mmth_hub_url' ) ? mmth_hub_url() : home_url( '/teacher-hub/' ) ); ?>" style="<?php echo esc_attr( $btn2 ); ?>">Open the Teacher Hub</a> <a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" style="<?php echo esc_attr( $btn2 ); ?>">My account</a></p>

<p>If you have any questions, just reply to this email.</p>

<p>Toluca<br>Markers and Minions</p>

<?php
do_action( 'woocommerce_email_footer', $email );
