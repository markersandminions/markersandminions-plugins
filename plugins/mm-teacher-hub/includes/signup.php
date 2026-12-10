<?php
/**
 * Free sign up from inside the hub rooms.
 *
 * One form (email, "Do you teach Benchmark?", grade) creates a free WooCommerce account,
 * which sends WooCommerce's own "set up your account" email with a link to choose a password.
 * The answers stay on the account only (user meta). The browser then adds the email to the
 * right Kit form, the same way Kit's own embeds do, so no Kit key is stored on the site.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Which Kit forms a sign up from each room joins (Kit form ids).
 * Only the two Five Days rooms start a Five Days sequence. Every other room (Freebie Table, Daily
 * Spiral Review, Front Office and the subscriber rooms) joins the plain general list, so nobody
 * gets a freebie series they did not ask for. The Benchmark answer stays on the account only.
 */
function mmth_kit_forms( $room, $benchmark ) {
	$five_bm   = 1941644;  // Five Days of Benchmark opt in (the form behind /five-days-of-ba-freebies/).
	$five_math = 10128724; // MATH - 2026 Five Days of Math Freebies.
	$general   = 10036974; // JOIN MY EMAIL LIST - General.
	if ( 'fivemath' === $room ) {
		$ids = array( $five_math );
	} elseif ( 'fivebm' === $room ) {
		$ids = array( $five_bm );
	} else {
		$ids = array( $general );
	}
	return apply_filters( 'mmth_kit_forms', $ids, $room, $benchmark );
}

function mmth_signup_error( $msg, $code = 400 ) {
	wp_send_json_error( array( 'msg' => $msg ), $code );
}

function mmth_signup_ajax() {
	// The page is cached for visitors, so a nonce would go stale. A hidden trap field,
	// a same site check and a per address limit keep junk out instead.
	$origin = isset( $_SERVER['HTTP_ORIGIN'] ) ? wp_parse_url( esc_url_raw( wp_unslash( $_SERVER['HTTP_ORIGIN'] ) ), PHP_URL_HOST ) : '';
	if ( $origin && wp_parse_url( home_url(), PHP_URL_HOST ) !== $origin ) {
		mmth_signup_error( 'Something went wrong. Please try again.' );
	}
	if ( ! empty( $_POST['website'] ) ) {
		wp_send_json_success( array( 'status' => 'ok', 'msg' => 'You are in.', 'kit' => array() ) ); // Quietly ignore bots.
	}

	$rooms = mmth_rooms();
	$room  = isset( $_POST['room'] ) ? sanitize_key( wp_unslash( $_POST['room'] ) ) : '';
	if ( ! isset( $rooms[ $room ] ) ) {
		mmth_signup_error( 'That room is not open for sign up.' );
	}

	$first = isset( $_POST['first_name'] ) ? sanitize_text_field( wp_unslash( $_POST['first_name'] ) ) : '';
	$first = mb_substr( $first, 0, 40 );
	$benchmark = ( isset( $_POST['benchmark'] ) && 'no' === $_POST['benchmark'] ) ? 'no' : 'yes';
	$grade     = isset( $_POST['grade'] ) ? sanitize_text_field( wp_unslash( $_POST['grade'] ) ) : '';
	if ( ! in_array( $grade, array( 'K', '1', '2', '3', '4', '5', '6' ), true ) ) {
		$grade = '';
	}

	$preview = ! empty( $_POST['preview'] ) && current_user_can( 'manage_woocommerce' );
	$user    = wp_get_current_user();
	$email   = ( $user && $user->ID && empty( $_POST['visitor'] ) ) ? $user->user_email : ( isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '' );
	if ( ! $email || ! is_email( $email ) ) {
		mmth_signup_error( 'Please enter a valid email address.' );
	}

	$go = ( 'dsr' === $room ) ? mmth_link( 'url_dsr' ) : '';

	// Admin previewing the visitor view: show the success message but change nothing.
	if ( $preview ) {
		wp_send_json_success( array( 'status' => 'preview', 'msg' => 'Preview only: no account was made and nothing was sent.', 'kit' => array(), 'go' => $go ) );
	}

	// A small limit per address so a bot cannot flood the site with accounts.
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'mmth_rl_' . md5( $ip );
	$n   = (int) get_transient( $key );
	if ( $n >= 8 ) {
		mmth_signup_error( 'That is a lot of tries. Please wait a little while and try again.', 429 );
	}
	set_transient( $key, $n + 1, HOUR_IN_SECONDS );

	$kit   = array( 'email' => $email, 'first' => $first, 'forms' => mmth_kit_forms( $room, $benchmark ) );
	$file  = '';
	$extra = array( 'kit' => $kit, 'go' => $go, 'download' => $file, 'reload' => add_query_arg( 'room', $room, mmth_hub_url() ) );

	// Already logged in: no new account, just record the room and join the list.
	if ( $user && $user->ID && empty( $_POST['visitor'] ) ) {
		mmth_remember_signup( $user->ID, $room, $benchmark, $grade, false );
		wp_send_json_success( array_merge( $extra, array( 'status' => 'joined', 'msg' => 'You are in. Check your inbox.' ) ) );
	}

	if ( email_exists( $email ) ) {
		wp_send_json_success( array_merge( $extra, array(
			'status' => 'exists',
			'msg'    => 'You already have an account with that email. Log in to open this room.',
			'login'  => mmth_link( 'url_account' ),
		) ) );
	}

	// Let WooCommerce make the username and the "set your password" link, whatever the shop setting is.
	$yes = function () { return 'yes'; };
	add_filter( 'pre_option_woocommerce_registration_generate_password', $yes );
	// The email address is the username, so there is only one thing to remember.
	$username = username_exists( $email ) ? ( function_exists( 'wc_create_new_customer_username' ) ? wc_create_new_customer_username( $email ) : sanitize_user( current( explode( '@', $email ) ), true ) ) : $email;
	$uid      = function_exists( 'wc_create_new_customer' ) ? wc_create_new_customer( $email, $username, '', $first ? array( 'first_name' => $first ) : array() ) : new WP_Error( 'no_wc', 'WooCommerce is not active.' );
	remove_filter( 'pre_option_woocommerce_registration_generate_password', $yes );

	if ( is_wp_error( $uid ) ) {
		mmth_signup_error( 'We could not make your account just now. Please try again in a minute.', 500 );
	}
	mmth_remember_signup( $uid, $room, $benchmark, $grade, true );
	if ( $first ) {
		wp_update_user( array( 'ID' => $uid, 'display_name' => $first ) );
	}
	// Log them in right away so the building opens for them. They still get the email to choose a password.
	if ( function_exists( 'wc_set_customer_auth_cookie' ) ) {
		wc_set_customer_auth_cookie( $uid );
	}

	wp_send_json_success( array_merge( $extra, array(
		'status' => 'created',
		'msg'    => 'You are in, and the building is unlocked. We also emailed you a link to choose a password.',
	) ) );
}
add_action( 'wp_ajax_nopriv_mmth_signup', 'mmth_signup_ajax' );
add_action( 'wp_ajax_mmth_signup', 'mmth_signup_ajax' );

/** Answers live on the account only, never as Kit tags. */
function mmth_remember_signup( $uid, $room, $benchmark, $grade, $new ) {
	update_user_meta( $uid, 'mmth_teaches_benchmark', $benchmark );
	if ( $grade ) {
		update_user_meta( $uid, 'mmth_grade', $grade );
	}
	if ( $new ) {
		update_user_meta( $uid, 'mmth_signup_room', $room );
		update_user_meta( $uid, 'mmth_signup_date', gmdate( 'c' ) );
	}
	$joined = (array) get_user_meta( $uid, 'mmth_joined_rooms', true );
	if ( ! in_array( $room, $joined, true ) ) {
		$joined[] = $room;
		update_user_meta( $uid, 'mmth_joined_rooms', array_values( array_filter( $joined ) ) );
	}
}

function mmth_joined_rooms( $uid ) {
	return $uid ? array_values( array_filter( (array) get_user_meta( $uid, 'mmth_joined_rooms', true ) ) ) : array();
}


/* ------------------------------------------------------------------ *
 * Freebie Table files: Google Drive links served as instant downloads
 * ------------------------------------------------------------------ */

/** Turns a pasted Google link into the link that starts the download (or the copy screen). */
function mmth_download_url( $url ) {
	$url = trim( (string) $url );
	if ( '' === $url ) {
		return '';
	}
	if ( preg_match( '#docs\.google\.com/(presentation|document|spreadsheets)/d/([\w-]+)#', $url, $m ) ) {
		return 'https://docs.google.com/' . $m[1] . '/d/' . $m[2] . '/copy';
	}
	if ( preg_match( '#drive\.google\.com/file/d/([\w-]+)#', $url, $m ) || preg_match( '#drive\.google\.com/(?:open|uc)\?[^\s"]*?id=([\w-]+)#', $url, $m ) ) {
		return 'https://drive.google.com/uc?export=download&id=' . $m[1];
	}
	return $url; // Folders and any other link open as they are.
}

/** The freebies set in settings, numbered 1 to 3. Old single link setting counts as freebie 1. */
function mmth_freebies() {
	$out = array();
	for ( $i = 1; $i <= 3; $i++ ) {
		$link = trim( (string) mmth_opt( 'freebie_' . $i . '_link' ) );
		if ( 1 === $i && '' === $link ) {
			$link = trim( (string) mmth_opt( 'freebie_file' ) );
		}
		if ( '' === $link ) {
			continue;
		}
		$title = trim( (string) mmth_opt( 'freebie_' . $i . '_title' ) );
		$out[ $i ] = array( 'title' => $title ? $title : 'This month\'s freebie', 'link' => $link );
	}
	return $out;
}

/** What the hub shows a logged in teacher: names and a hub link, never the Drive link itself. */
function mmth_freebies_for_page() {
	$list = array();
	foreach ( mmth_freebies() as $i => $f ) {
		$list[] = array( 'title' => $f['title'], 'url' => add_query_arg( 'mmth_dl', $i, home_url( '/' ) ) );
	}
	return $list;
}

add_action( 'template_redirect', function () {
	if ( ! isset( $_GET['mmth_dl'] ) ) {
		return;
	}
	if ( ! is_user_logged_in() ) {
		wp_safe_redirect( add_query_arg( 'room', 'freebies', mmth_hub_url() ) );
		exit;
	}
	$i  = (int) $_GET['mmth_dl'];
	$fs = mmth_freebies();
	if ( ! isset( $fs[ $i ] ) ) {
		wp_safe_redirect( add_query_arg( 'room', 'freebies', mmth_hub_url() ) );
		exit;
	}
	nocache_headers();
	wp_redirect( mmth_download_url( $fs[ $i ]['link'] ) ); // phpcs:ignore WordPress.Security.SafeRedirect -- Drive links set by the admin.
	exit;
} );
