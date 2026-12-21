<?php
/**
 * The public poll page at /poll/<slug>/ and the vote handler.
 *
 * Opening the page (GET, HEAD, prefetch, link scanners) never saves anything.
 * A vote is saved only from a POST that carries:
 *  - a signed form token (HMAC of poll, visitor id and the time the page was shown), which works like a nonce
 *    but doesn't break when WooCommerce starts a guest session between showing the page and sending,
 *  - an empty honeypot field,
 *  - the "pressed" flag that the page's script sets only when the Send my answer button is pressed,
 *  - at least 2 seconds between showing the page and sending,
 * and the IP has to be under the rate limit.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const MMPOLL_COOKIE    = 'mmpoll_vid';
const MMPOLL_RATE_MAX  = 20;   // votes per IP...
const MMPOLL_RATE_SECS = 600;  // ...per 10 minutes.

function mmpoll_current() {
	static $poll = false;
	if ( false === $poll ) {
		$slug = sanitize_title( (string) get_query_var( 'mmpoll' ) );
		$poll = $slug ? mmpoll_by_slug( $slug ) : null;
	}
	return $poll;
}

/** This browser's id (cookie). Made on first visit. */
function mmpoll_visitor_id() {
	static $vid = null;
	if ( null !== $vid ) {
		return $vid;
	}
	$c   = isset( $_COOKIE[ MMPOLL_COOKIE ] ) ? preg_replace( '/[^a-f0-9]/', '', (string) $_COOKIE[ MMPOLL_COOKIE ] ) : ''; // phpcs:ignore
	$vid = strlen( $c ) === 32 ? $c : md5( wp_generate_password( 32, true, true ) . microtime() );
	if ( $c !== $vid && ! headers_sent() ) {
		setcookie( MMPOLL_COOKIE, $vid, array(
			'expires'  => time() + YEAR_IN_SECONDS * 2,
			'path'     => '/',
			'secure'   => is_ssl(),
			'httponly' => true,
			'samesite' => 'Lax',
		) );
	}
	return $vid;
}

function mmpoll_token( $poll_id, $vid, $ts ) {
	return hash_hmac( 'sha256', $poll_id . '|' . $vid . '|' . $ts, wp_salt( 'nonce' ) );
}

/** Kit subscriber id from ?k=. An unfilled merge tag (test sends) counts as no k. */
function mmpoll_clean_k( $raw ) {
	$raw = (string) $raw;
	if ( '' === $raw || false !== strpos( $raw, '{' ) || false !== strpos( $raw, '}' ) ) {
		return '';
	}
	return substr( preg_replace( '/[^A-Za-z0-9_-]/', '', $raw ), 0, 64 );
}

function mmpoll_ip_hash() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? (string) $_SERVER['REMOTE_ADDR'] : ''; // phpcs:ignore
	return hash_hmac( 'sha256', $ip, wp_salt( 'auth' ) );
}

add_action( 'template_redirect', function () {
	if ( '' === (string) get_query_var( 'mmpoll' ) ) {
		return;
	}
	global $wp_query;
	$poll = mmpoll_current();
	if ( ! $poll ) {
		$wp_query->set_404();
		status_header( 404 );
		return;
	}
	if ( ! defined( 'DONOTCACHEPAGE' ) ) {
		define( 'DONOTCACHEPAGE', true );
	}
	nocache_headers();
	header( 'X-Robots-Tag: noindex, nofollow' );
	$wp_query->is_404 = false;
	status_header( 200 );
	mmpoll_visitor_id();

	if ( 'POST' === ( $_SERVER['REQUEST_METHOD'] ?? '' ) ) { // phpcs:ignore
		mmpoll_handle_post( $poll );
	}
}, 1 );

function mmpoll_handle_post( $poll ) {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- checked with the signed token below.
	$k      = mmpoll_clean_k( wp_unslash( $_POST['k'] ?? '' ) );
	$answer = sanitize_title( wp_unslash( $_POST['answer'] ?? '' ) );
	$back   = function ( $err ) use ( $poll, $k, $answer ) {
		$args = array( 'err' => $err );
		if ( $answer ) {
			$args['a'] = $answer;
		}
		if ( $k ) {
			$args['k'] = $k;
		}
		wp_safe_redirect( mmpoll_url( $poll, $args ) . '#mmpoll' );
		exit;
	};

	if ( empty( $poll['open'] ) ) {
		wp_safe_redirect( mmpoll_url( $poll ) );
		exit;
	}
	// Honeypot: people never see this box. Quietly show the thank-you so bots learn nothing.
	if ( '' !== trim( (string) ( $_POST['website'] ?? '' ) ) ) {
		wp_safe_redirect( mmpoll_url( $poll, array( 'sent' => 1 ) ) . '#mmpoll' );
		exit;
	}
	$vid   = preg_replace( '/[^a-f0-9]/', '', (string) ( $_POST['vid'] ?? '' ) );
	$ts    = (int) ( $_POST['ts'] ?? 0 );
	$token = (string) ( $_POST['t'] ?? '' );
	$age   = time() - $ts;
	if ( strlen( $vid ) !== 32 || ! hash_equals( mmpoll_token( $poll['id'], $vid, $ts ), $token ) || $age > 7 * DAY_IN_SECONDS ) {
		$back( 'expired' );
	}
	if ( '1' !== (string) ( $_POST['pressed'] ?? '' ) || $age < 2 ) {
		$back( 'again' );
	}
	$codes = wp_list_pluck( $poll['answers'], 'code' );
	if ( ! in_array( $answer, $codes, true ) ) {
		$back( 'pick' );
	}
	$ip   = mmpoll_ip_hash();
	$rl   = 'mmpoll_rl_' . substr( $ip, 0, 20 );
	$hits = (int) get_transient( $rl );
	if ( $hits >= MMPOLL_RATE_MAX ) {
		$back( 'slow' );
	}
	set_transient( $rl, $hits + 1, MMPOLL_RATE_SECS );

	$comment = '';
	if ( ! empty( $poll['comment_box'] ) ) {
		$comment = trim( sanitize_textarea_field( wp_unslash( $_POST['comment'] ?? '' ) ) );
		$comment = function_exists( 'mb_substr' ) ? mb_substr( $comment, 0, 2000 ) : substr( $comment, 0, 2000 );
	}
	// One vote per person: their Kit id when the link had one, otherwise this browser.
	$cookie = isset( $_COOKIE[ MMPOLL_COOKIE ] ) ? preg_replace( '/[^a-f0-9]/', '', (string) $_COOKIE[ MMPOLL_COOKIE ] ) : ''; // phpcs:ignore
	$voter  = $k ? 'k:' . $k : 'c:' . ( strlen( $cookie ) === 32 ? $cookie : $vid );
	// phpcs:enable

	mmpoll_record_vote( $poll['id'], $voter, $answer, $comment, $ip );
	wp_safe_redirect( mmpoll_url( $poll, array( 'sent' => 1 ) ) . '#mmpoll' );
	exit;
}

add_filter( 'template_include', function ( $t ) {
	if ( '' !== (string) get_query_var( 'mmpoll' ) && mmpoll_current() ) {
		return MMPOLL_DIR . 'includes/template.php';
	}
	return $t;
}, 999 );

add_filter( 'wp_robots', function ( $r ) {
	if ( '' !== (string) get_query_var( 'mmpoll' ) ) {
		$r['noindex']  = true;
		$r['nofollow'] = true;
		unset( $r['index'], $r['follow'], $r['max-image-preview'] );
	}
	return $r;
}, 99 );

add_filter( 'pre_get_document_title', function ( $title ) {
	$p = '' !== (string) get_query_var( 'mmpoll' ) ? mmpoll_current() : null;
	return $p ? 'Quick question | Markers and Minions' : $title;
}, 99 );

add_filter( 'body_class', function ( $c ) {
	if ( '' !== (string) get_query_var( 'mmpoll' ) ) {
		$c[] = 'mmpoll-page';
	}
	return $c;
} );

add_action( 'wp_enqueue_scripts', function () {
	if ( '' === (string) get_query_var( 'mmpoll' ) || ! mmpoll_current() ) {
		return;
	}
	wp_enqueue_style( 'mmpoll', MMPOLL_URL . 'assets/poll.css', array(), MMPOLL_VERSION );
	wp_enqueue_script( 'mmpoll', MMPOLL_URL . 'assets/poll.js', array(), MMPOLL_VERSION, true );
} );
