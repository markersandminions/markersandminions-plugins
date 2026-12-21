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

function mmpoll_error_messages() {
	return array(
		'pick'    => 'Please pick an answer, then press Send my answer.',
		'again'   => 'Almost there! Please press Send my answer one more time.',
		'expired' => 'This page was open a while, so please press Send my answer one more time.',
		'slow'    => 'Lots of answers are coming from your network right now. Please try again in a few minutes.',
	);
}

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
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- checked with the signed token in mmpoll_try_vote().
	$k      = mmpoll_clean_k( wp_unslash( $_POST['k'] ?? '' ) );
	$answer = sanitize_title( wp_unslash( $_POST['answer'] ?? '' ) );
	// phpcs:enable
	$res = mmpoll_try_vote( $poll, wp_unslash( $_POST ), $k ? 'email' : 'link' ); // phpcs:ignore
	if ( 'closed' === $res ) {
		wp_safe_redirect( mmpoll_url( $poll ) );
		exit;
	}
	if ( 'ok' !== $res ) {
		$args = array( 'err' => $res );
		if ( $answer ) {
			$args['a'] = $answer;
		}
		if ( $k ) {
			$args['k'] = $k;
		}
		wp_safe_redirect( mmpoll_url( $poll, $args ) . '#mmpoll' );
		exit;
	}
	wp_safe_redirect( mmpoll_url( $poll, array( 'sent' => 1 ) ) . '#mmpoll' );
	exit;
}

/**
 * Every check a vote has to pass, shared by the poll page and the pop-up.
 * Returns 'ok', 'closed', or an error code (expired, again, pick, slow).
 */
function mmpoll_try_vote( $poll, $in, $source, $page = '' ) {
	if ( empty( $poll['open'] ) ) {
		return 'closed';
	}
	// Honeypot: people never see this box. Act as if it worked so bots learn nothing.
	if ( '' !== trim( (string) ( $in['website'] ?? '' ) ) ) {
		return 'ok';
	}
	$k     = mmpoll_clean_k( $in['k'] ?? '' );
	$vid   = preg_replace( '/[^a-f0-9]/', '', (string) ( $in['vid'] ?? '' ) );
	$ts    = (int) ( $in['ts'] ?? 0 );
	$token = (string) ( $in['t'] ?? '' );
	$age   = time() - $ts;
	if ( strlen( $vid ) !== 32 || ! hash_equals( mmpoll_token( $poll['id'], $vid, $ts ), $token ) || $age > 7 * DAY_IN_SECONDS ) {
		return 'expired';
	}
	if ( '1' !== (string) ( $in['pressed'] ?? '' ) || $age < 2 ) {
		return 'again';
	}
	$answer = sanitize_title( (string) ( $in['answer'] ?? '' ) );
	if ( ! in_array( $answer, wp_list_pluck( $poll['answers'], 'code' ), true ) ) {
		return 'pick';
	}
	$ip   = mmpoll_ip_hash();
	$rl   = 'mmpoll_rl_' . substr( $ip, 0, 20 );
	$hits = (int) get_transient( $rl );
	if ( $hits >= MMPOLL_RATE_MAX ) {
		return 'slow';
	}
	set_transient( $rl, $hits + 1, MMPOLL_RATE_SECS );

	$comment = '';
	if ( ! empty( $poll['comment_box'] ) ) {
		$comment = trim( sanitize_textarea_field( (string) ( $in['comment'] ?? '' ) ) );
		$comment = function_exists( 'mb_substr' ) ? mb_substr( $comment, 0, 2000 ) : substr( $comment, 0, 2000 );
	}
	// One vote per person: their Kit id when the link had one, otherwise this browser.
	$cookie = isset( $_COOKIE[ MMPOLL_COOKIE ] ) ? preg_replace( '/[^a-f0-9]/', '', (string) $_COOKIE[ MMPOLL_COOKIE ] ) : ''; // phpcs:ignore
	$voter  = $k ? 'k:' . $k : 'c:' . ( strlen( $cookie ) === 32 ? $cookie : $vid );

	mmpoll_record_vote( $poll['id'], $voter, $answer, $comment, $ip, $source, $page );
	mmpoll_mark_voted( $poll['id'] );
	return 'ok';
}

/** Readable by the pop-up script, so someone who already answered (from email or a pop-up) is never asked again. */
function mmpoll_mark_voted( $poll_id ) {
	if ( headers_sent() ) {
		return;
	}
	setcookie( 'mmpoll_done_' . $poll_id, '1', array(
		'expires'  => time() + YEAR_IN_SECONDS,
		'path'     => '/',
		'secure'   => is_ssl(),
		'httponly' => false,
		'samesite' => 'Lax',
	) );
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
