<?php
/**
 * Where polls and votes live.
 * Polls: one option (mmpoll_polls), keyed by poll id. Votes: the {prefix}mmpoll_votes table, one row per person per poll.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mmpoll_table() {
	global $wpdb;
	return $wpdb->prefix . 'mmpoll_votes';
}

/** All polls, newest first. */
function mmpoll_all() {
	$p = get_option( 'mmpoll_polls', array() );
	if ( ! is_array( $p ) ) {
		$p = array();
	}
	uasort( $p, function ( $a, $b ) {
		return strcmp( (string) ( $b['created'] ?? '' ), (string) ( $a['created'] ?? '' ) );
	} );
	return $p;
}

function mmpoll_get( $id ) {
	$all = mmpoll_all();
	return isset( $all[ $id ] ) ? $all[ $id ] : null;
}

function mmpoll_by_slug( $slug ) {
	foreach ( mmpoll_all() as $p ) {
		if ( $p['slug'] === $slug ) {
			return $p;
		}
	}
	return null;
}

function mmpoll_save( $poll ) {
	$all                = get_option( 'mmpoll_polls', array() );
	$all                = is_array( $all ) ? $all : array();
	$all[ $poll['id'] ] = $poll;
	update_option( 'mmpoll_polls', $all, false );
}

function mmpoll_url( $poll, $args = array() ) {
	$u = home_url( '/poll/' . $poll['slug'] . '/' );
	return $args ? add_query_arg( $args, $u ) : $u;
}

/** Ready-to-paste Kit link for one answer. Built by hand so the merge tag braces stay readable. */
function mmpoll_kit_link( $poll, $code ) {
	return mmpoll_url( $poll ) . '?a=' . rawurlencode( $code ) . '&k={{subscriber.id}}';
}

function mmpoll_answer_label( $poll, $code ) {
	foreach ( $poll['answers'] as $a ) {
		if ( $a['code'] === $code ) {
			return $a['label'];
		}
	}
	return $code . ' (answer since removed)';
}

/** Saves a vote, or updates the person's earlier vote. Returns 'new' or 'updated'. */
function mmpoll_record_vote( $poll_id, $voter, $answer, $comment, $ip_hash, $source = '', $page = '' ) {
	$page = substr( (string) $page, 0, 255 );
	global $wpdb;
	$t   = mmpoll_table();
	$now = current_time( 'mysql' );
	$row = $wpdb->get_row( $wpdb->prepare( "SELECT id, comment FROM {$t} WHERE poll_id = %s AND voter = %s", $poll_id, $voter ) ); // phpcs:ignore
	if ( $row ) {
		$wpdb->update(
			$t,
			array(
				'answer'  => $answer,
				// A re-vote with an empty box keeps what they wrote before.
				'comment' => '' !== $comment ? $comment : $row->comment,
				'ip_hash' => $ip_hash,
				'source'  => $source,
				'page'    => $page,
				'updated' => $now,
			),
			array( 'id' => (int) $row->id )
		);
		return 'updated';
	}
	$wpdb->insert(
		$t,
		array(
			'poll_id' => $poll_id,
			'voter'   => $voter,
			'answer'  => $answer,
			'comment' => $comment,
			'ip_hash' => $ip_hash,
			'source'  => $source,
			'page'    => $page,
			'created' => $now,
			'updated' => $now,
		)
	);
	return 'new';
}

/** Counts per answer, total voters and every comment, for admin, CSV and REST. */
function mmpoll_results( $poll ) {
	global $wpdb;
	$t      = mmpoll_table();
	$counts = array();
	foreach ( $poll['answers'] as $a ) {
		$counts[ $a['code'] ] = 0;
	}
	$rows = $wpdb->get_results( $wpdb->prepare( "SELECT answer, COUNT(*) n FROM {$t} WHERE poll_id = %s GROUP BY answer", $poll['id'] ) ); // phpcs:ignore
	foreach ( $rows as $r ) {
		$counts[ $r->answer ] = (int) $r->n;
	}
	$total   = array_sum( $counts );
	$sources = array( 'email' => 0, 'popup' => 0, 'link' => 0 );
	foreach ( $wpdb->get_results( $wpdb->prepare( "SELECT source, COUNT(*) n FROM {$t} WHERE poll_id = %s GROUP BY source", $poll['id'] ) ) as $sr ) { // phpcs:ignore
		$key             = isset( $sources[ $sr->source ] ) ? $sr->source : 'link';
		$sources[ $key ] += (int) $sr->n;
	}
	$pages = array();
	foreach ( $wpdb->get_results( $wpdb->prepare( "SELECT page, COUNT(*) n FROM {$t} WHERE poll_id = %s AND source = 'popup' AND page <> '' GROUP BY page ORDER BY n DESC", $poll['id'] ) ) as $pr ) { // phpcs:ignore
		$pages[] = array( 'page' => $pr->page, 'votes' => (int) $pr->n );
	}
	$answers = array();
	foreach ( $counts as $code => $n ) {
		$answers[] = array(
			'code'    => $code,
			'label'   => mmpoll_answer_label( $poll, $code ),
			'votes'   => $n,
			'percent' => $total ? round( 100 * $n / $total, 1 ) : 0,
		);
	}
	$crow     = $wpdb->get_results( $wpdb->prepare( "SELECT answer, comment, created, updated, voter, source, page FROM {$t} WHERE poll_id = %s AND comment IS NOT NULL AND comment <> '' ORDER BY updated DESC", $poll['id'] ) ); // phpcs:ignore
	$comments = array();
	foreach ( $crow as $c ) {
		$comments[] = array(
			'answer'       => $c->answer,
			'answer_label' => mmpoll_answer_label( $poll, $c->answer ),
			'comment'      => $c->comment,
			'date'         => $c->updated,
			'from_email'   => 0 === strpos( $c->voter, 'k:' ),
			'source'       => $c->source ? $c->source : 'link',
			'page'         => $c->page,
		);
	}
	return array(
		'id'           => $poll['id'],
		'name'         => $poll['name'],
		'slug'         => $poll['slug'],
		'question'     => $poll['question'],
		'open'         => ! empty( $poll['open'] ),
		'total_voters' => $total,
		'answers'      => $answers,
		'sources'      => $sources,
		'popup_pages'  => $pages,
		'comments'     => $comments,
	);
}

function mmpoll_voter_count( $poll_id ) {
	global $wpdb;
	$t = mmpoll_table();
	return (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$t} WHERE poll_id = %s", $poll_id ) ); // phpcs:ignore
}
