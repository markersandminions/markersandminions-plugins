<?php
/**
 * Homeschool email sign up on /homeschool (section #mmhs-join), added Dec 21 2026.
 *
 * The form used to post straight to the Kit form "Homeschool Site" (9937417) from the visitor's
 * browser, and nobody ever landed in Kit from it. Now the site sends the sign up to Kit itself:
 *   1. adds (or finds) the subscriber with their first name,
 *   2. tags them Parent (27199960),
 *   3. adds them to the sequence "HOMESCHOOL - Welcome (homeschool page sign ups)" (3024573).
 *
 * Together with a Daily Quest purchase (mm-teacher-grade), this is the only thing that adds Parent.
 * Uses the Kit connection from the Wishlist snippet (mm_wl_kit). Fixed ids, so nothing new is created in Kit.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const MMHS_KIT_PARENT_TAG = 27199960; // Parent
const MMHS_KIT_SEQ        = 3024573;  // HOMESCHOOL - Welcome (homeschool page sign ups)

/** Does the sign up. Returns true, or a short reason it could not. */
function mmhs_join( $email, $first ) {
	if ( ! function_exists( 'mm_wl_kit' ) || ! function_exists( 'mm_wl_kit_auth' ) || ! mm_wl_kit_auth() ) {
		return 'kit';
	}
	$sub = mm_wl_kit( 'POST', 'subscribers', array( 'email_address' => $email, 'first_name' => $first ) );
	$tag = mm_wl_kit( 'POST', 'tags/' . MMHS_KIT_PARENT_TAG . '/subscribers', array( 'email_address' => $email ) );
	$seq = mm_wl_kit( 'POST', 'sequences/' . MMHS_KIT_SEQ . '/subscribers', array( 'email_address' => $email ) );
	$ok  = null !== $sub && null !== $tag && null !== $seq;
	$log = (array) get_option( 'mmhs_join_log', array() );
	array_unshift( $log, gmdate( 'Y-m-d H:i' ) . ' ' . $email . ( $ok ? ' signed up' : ' sign up failed (subscriber ' . ( null !== $sub ? 'ok' : 'no' ) . ', tag ' . ( null !== $tag ? 'ok' : 'no' ) . ', sequence ' . ( null !== $seq ? 'ok' : 'no' ) . ')' ) );
	update_option( 'mmhs_join_log', array_slice( $log, 0, 200 ), false );
	return $ok ? true : 'kit';
}

function mmhs_join_handle() {
	// phpcs:disable WordPress.Security.NonceVerification -- public sign up form on a cached page; honeypot and rate limit instead.
	$ajax  = ! empty( $_POST['mmhs_ajax'] );
	$email = isset( $_POST['email_address'] ) ? sanitize_email( wp_unslash( $_POST['email_address'] ) ) : '';
	$first = isset( $_POST['first_name'] ) ? sanitize_text_field( wp_unslash( $_POST['first_name'] ) ) : '';
	$trap  = isset( $_POST['mmhs_site'] ) ? trim( (string) wp_unslash( $_POST['mmhs_site'] ) ) : '';
	// phpcs:enable
	$result = true;
	if ( '' !== $trap ) {
		$result = true; // A bot filled the hidden field: pretend it worked, send nothing.
	} elseif ( ! is_email( $email ) ) {
		$result = 'email';
	} else {
		$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		$key = 'mmhs_rl_' . md5( $ip );
		$n   = (int) get_transient( $key );
		if ( $n >= 5 ) {
			$result = 'busy';
		} else {
			set_transient( $key, $n + 1, HOUR_IN_SECONDS );
			$result = mmhs_join( $email, $first );
		}
	}
	if ( $ajax ) {
		wp_send_json( array( 'ok' => true === $result, 'why' => true === $result ? '' : $result ) );
	}
	wp_safe_redirect( home_url( '/homeschool/?joined=' . ( true === $result ? '1' : '0' ) . '#mmhs-join' ) );
	exit;
}
add_action( 'wp_ajax_nopriv_mmhs_join', 'mmhs_join_handle' );
add_action( 'wp_ajax_mmhs_join', 'mmhs_join_handle' );
