<?php
/**
 * One sign up handler for the forms on the site (Dec 24, 2026).
 *
 * The site adds the email to Kit itself, with the Kit key already saved in the Thinking Space settings (mmtsm_kit()).
 * If that fails, the page falls back to Kit's own form, and a sign up Kit wants to check goes to Kit's quick check page.
 * Used by the math freebies page, the footer form and the Teacher Hub: window.mmKitJoin( form, email, first, tag, stay ).
 * An admin can send check=1 to test the connection without adding anyone.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mmmd_kit_join_forms() {
	return array( 10128724, 898233, 1941644, 10036974 ); // Five Days of Math, footer, Five Days of Benchmark, general list.
}

/** The footer's grade tags (BA teachers), then the general grade tags the math page uses. Kit already had all of these. */
function mmmd_kit_join_tags() {
	return array( 1087237, 1089179, 1091053, 1092110, 1100911, 1100915, 1101344, 1249236, 1139816, 1139817, 1139819, 1139820, 1139822 );
}

function mmmd_kit_join() {
	ignore_user_abort( true );
	// phpcs:disable WordPress.Security.NonceVerification -- the pages are cached for visitors, so a nonce would go stale.
	$origin = isset( $_SERVER['HTTP_ORIGIN'] ) ? wp_parse_url( esc_url_raw( wp_unslash( $_SERVER['HTTP_ORIGIN'] ) ), PHP_URL_HOST ) : '';
	$form   = isset( $_POST['form'] ) ? absint( $_POST['form'] ) : 0;
	$tag    = isset( $_POST['tag'] ) ? absint( $_POST['tag'] ) : 0;
	$email  = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$first  = isset( $_POST['first'] ) ? mb_substr( sanitize_text_field( wp_unslash( $_POST['first'] ) ), 0, 40 ) : '';
	$check  = ! empty( $_POST['check'] ) && current_user_can( 'manage_woocommerce' );
	// phpcs:enable
	if ( ( $origin && wp_parse_url( home_url(), PHP_URL_HOST ) !== $origin ) || ! in_array( $form, mmmd_kit_join_forms(), true ) || ! function_exists( 'mmtsm_kit' ) ) {
		wp_send_json_error( 'off' );
	}
	$path = 'forms/' . $form . '/subscribers';
	if ( $check ) {
		$r = mmtsm_kit( 'POST', $path, array( 'email_address' => 'nobody-' . strtolower( wp_generate_password( 10, false ) ) . '@example.com' ) );
		wp_send_json_error( is_wp_error( $r ) ? $r->get_error_message() : 'added' );
	}
	if ( ! is_email( $email ) ) {
		wp_send_json_error( 'email' );
	}
	$key = 'mmkj_' . md5( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '' );
	$n   = (int) get_transient( $key );
	if ( $n >= 20 ) {
		wp_send_json_error( 'many' );
	}
	set_transient( $key, $n + 1, HOUR_IN_SECONDS );

	$body = array( 'email_address' => $email );
	$r    = mmtsm_kit( 'POST', 'subscribers', $first ? $body + array( 'first_name' => $first ) : $body );
	if ( ! is_wp_error( $r ) ) {
		$r = mmtsm_kit( 'POST', $path, $body );
	}
	if ( is_wp_error( $r ) ) {
		wp_send_json_error( 'kit' );
	}
	if ( in_array( $tag, mmmd_kit_join_tags(), true ) ) {
		mmtsm_kit( 'POST', 'tags/' . $tag . '/subscribers', $body );
	}
	wp_send_json_success();
}
add_action( 'wp_ajax_mmmd_kit_join', 'mmmd_kit_join' );
add_action( 'wp_ajax_nopriv_mmmd_kit_join', 'mmmd_kit_join' );

/** Resolves when the person is on the list. Rejects with 'email' or 'fail'. With stay, never leaves the page. */
add_action( 'wp_head', function () {
	?>
<script>window.mmKitJoin=function(form,email,first,tag,stay){
var post=function(u,o){var d=new FormData();for(var k in o)if(o[k])d.append(k,o[k]);return fetch(u,{method:'POST',body:d,headers:{Accept:'application/json'}}).then(function(r){return r.json()})};
var backup=function(){return post('https://app.kit.com/forms/'+form+'/subscriptions',{email_address:email,'fields[first_name]':first,'tags[]':tag}).then(function(j){
if(j&&j.status==='quarantined'&&j.url&&!stay){location.href=j.url;return new Promise(function(){})}
if(j&&j.status==='success')return;throw j&&j.status==='failed'?'email':'fail'},function(){throw 'fail'})};
return post(<?php echo wp_json_encode( admin_url( 'admin-ajax.php', 'relative' ) ); ?>,{action:'mmmd_kit_join',form:form,email:email,first:first,tag:tag}).then(function(j){return !!(j&&j.success)},function(){return false}).then(function(y){if(!y)return backup()})};</script>
	<?php
}, 5 );
