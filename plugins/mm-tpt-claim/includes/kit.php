<?php
/**
 * Kit sync for teachers who use the claim page. Uses the site's existing Kit connection
 * (mm_wl_kit helpers) and only existing tags. Runs in the background so the page stays fast.
 *
 * - Everyone: added to Kit with their first name, tagged Benchmark Advance or Non-BA Teachers,
 *   plus their grade tag (the "0N. BA ..." tags for Benchmark teachers, "... Grade Teachers" otherwise).
 * - Only teachers who tick the box: added to the Five Days of Benchmark Freebies form (1941644),
 *   which starts that sequence.
 * - Anyone who unsubscribed from Kit before is left alone.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MMTC_FREEBIE_FORM', 1941644 );

function mmtc_kit_grade_tag( $grade, $ba ) {
	$ba_tags  = array( 'k' => '005. BA Kinder Teachers', '1' => '01. BA First Grade Teachers', '2' => '02. BA Second Grade Teachers', '3' => '03. BA Third Grade Teachers', '4' => '04. BA Fourth Grade Teachers', '5' => '05. BA Fifth Grade Teachers', '6' => '06. BA Sixth Grade Teachers' );
	$all_tags = array( 'k' => 'Kinder Teachers', '1' => 'First Grade Teachers', '2' => 'Second Grade Teachers', '3' => 'Third Grade Teachers', '4' => 'Fourth Grade Teachers', '5' => 'Fifth Grade Teachers', '6' => 'Sixth Grade Teachers' );
	$t        = $ba ? $ba_tags : $all_tags;
	return isset( $t[ $grade ] ) ? $t[ $grade ] : '';
}

/**
 * Run the Kit sync right after the page is sent to the teacher (WP cron is not reliable on this host),
 * so she never waits on Kit.
 */
function mmtc_kit_queue( $uid, $freebies ) {
	register_shutdown_function( function () use ( $uid, $freebies ) {
		if ( function_exists( 'fastcgi_finish_request' ) ) {
			fastcgi_finish_request();
		}
		try {
			mmtc_kit_sync( (int) $uid, $freebies ? 1 : 0 );
		} catch ( \Throwable $e ) {
			$l = (array) get_option( 'mmtc_kit_log', array() );
			array_unshift( $l, current_time( 'mysql' ) . '  Kit error: ' . $e->getMessage() );
			update_option( 'mmtc_kit_log', array_slice( $l, 0, 200 ), false );
		}
	} );
}

add_action( 'mmtc_kit_sync', 'mmtc_kit_sync', 10, 2 );
function mmtc_kit_sync( $uid, $freebies ) {
	$log = function ( $msg ) {
		$l = get_option( 'mmtc_kit_log', array() );
		$l = is_array( $l ) ? $l : array();
		array_unshift( $l, current_time( 'mysql' ) . '  ' . $msg );
		update_option( 'mmtc_kit_log', array_slice( $l, 0, 200 ), false );
	};
	$u = get_userdata( $uid );
	if ( ! $u ) {
		return;
	}
	if ( ! function_exists( 'mm_wl_kit' ) || ! function_exists( 'mm_wl_kit_find' ) || ( function_exists( 'mm_wl_kit_auth' ) && ! mm_wl_kit_auth() ) ) {
		$log( 'Kit is not connected, skipped ' . $u->user_email );
		return;
	}
	$email = $u->user_email;
	$kit   = mm_wl_kit_find( $email );
	if ( $kit && isset( $kit['state'] ) && in_array( $kit['state'], array( 'cancelled', 'bounced', 'complained' ), true ) ) {
		$log( $email . ' unsubscribed from Kit before, so nothing was added' );
		return;
	}
	if ( ! $kit ) {
		mm_wl_kit( 'POST', 'subscribers', array( 'email_address' => $email, 'first_name' => $u->first_name ) );
	}
	$ba    = '1' === (string) get_user_meta( $uid, 'mmtc_ba', true );
	$grade = (string) get_user_meta( $uid, 'mmtc_grade_raw', true );
	$tags  = array_filter( array( $ba ? 'Benchmark Advance' : 'Non-BA Teachers', mmtc_kit_grade_tag( $grade, $ba ) ) );
	foreach ( $tags as $name ) {
		$id = function_exists( 'mm_wl_kit_tag_id' ) ? mm_wl_kit_tag_id( $name ) : 0;
		if ( $id ) {
			mm_wl_kit( 'POST', 'tags/' . $id . '/subscribers', array( 'email_address' => $email ) );
		}
	}
	if ( $freebies ) {
		mm_wl_kit( 'POST', 'forms/' . MMTC_FREEBIE_FORM . '/subscribers', array( 'email_address' => $email ) );
	}
	$log( $email . ' added to Kit, tagged ' . implode( ' + ', $tags ) . ( $freebies ? ', started 5 Days of Freebies' : ', no freebie emails' ) );
}
