<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Price per million tokens (input, output) in dollars, used for the monthly cap. */
function mmes_ai_prices( $model ) {
	$table = array(
		'claude-haiku-4-5' => array( 1, 5 ),
	);
	foreach ( $table as $k => $v ) {
		if ( 0 === strpos( $model, $k ) ) {
			return $v;
		}
	}
	return array( 1, 5 );
}

function mmes_ai_key() {
	return trim( (string) get_option( 'mmes_ai_key', '' ) );
}

/** Find an Anthropic key another plugin already saved on this site, without ever showing it. */
function mmes_ai_find_existing_key() {
	global $wpdb;
	$rows = $wpdb->get_col( "SELECT option_value FROM {$wpdb->options} WHERE option_value LIKE '%sk-ant-%' AND option_name NOT LIKE 'mmes_%' LIMIT 20" );
	foreach ( $rows as $v ) {
		if ( preg_match( '/sk-ant-[A-Za-z0-9_\-]{20,}/', $v, $m ) ) {
			return $m[0];
		}
	}
	return '';
}

function mmes_ai_usage_key() {
	return 'mmes_ai_usage_' . current_time( 'Ym' );
}

function mmes_ai_usage() {
	$u = get_option( mmes_ai_usage_key(), array() );
	return wp_parse_args( (array) $u, array( 'calls' => 0, 'in' => 0, 'out' => 0, 'cost' => 0 ) );
}

function mmes_ai_available() {
	if ( ! mmes_ai_key() ) {
		return false;
	}
	$cap = (float) get_option( 'mmes_ai_cap', 5 );
	return mmes_ai_usage()['cost'] < $cap;
}

/** One call to the Anthropic Messages API. Returns the text, or WP_Error. */
function mmes_ai_call( $system, $user_text, $max_tokens = 600 ) {
	if ( ! mmes_ai_available() ) {
		return new WP_Error( 'mmes_ai_off', 'AI is off or this month\'s cap was reached.' );
	}
	$model = get_option( 'mmes_ai_model', 'claude-haiku-4-5' );
	$res   = wp_remote_post( 'https://api.anthropic.com/v1/messages', array(
		'timeout' => 30,
		'headers' => array(
			'x-api-key'         => mmes_ai_key(),
			'anthropic-version' => '2023-06-01',
			'content-type'      => 'application/json',
		),
		'body'    => wp_json_encode( array(
			'model'      => $model,
			'max_tokens' => $max_tokens,
			'system'     => $system,
			'messages'   => array( array( 'role' => 'user', 'content' => $user_text ) ),
		) ),
	) );
	if ( is_wp_error( $res ) ) {
		return $res;
	}
	$code = wp_remote_retrieve_response_code( $res );
	$body = json_decode( wp_remote_retrieve_body( $res ), true );
	if ( 200 !== $code || empty( $body['content'][0]['text'] ) ) {
		$msg = $body['error']['message'] ?? ( 'HTTP ' . $code );
		return new WP_Error( 'mmes_ai_http', $msg );
	}
	$in    = (int) ( $body['usage']['input_tokens'] ?? 0 );
	$out   = (int) ( $body['usage']['output_tokens'] ?? 0 );
	$price = mmes_ai_prices( $model );
	$u     = mmes_ai_usage();
	$u['calls']++;
	$u['in']   += $in;
	$u['out']  += $out;
	$u['cost'] += ( $in * $price[0] + $out * $price[1] ) / 1000000;
	update_option( mmes_ai_usage_key(), $u, false );
	return $body['content'][0]['text'];
}

/** Pull the first JSON object out of a model reply. */
function mmes_ai_json( $text ) {
	if ( preg_match( '/\{.*\}/s', $text, $m ) ) {
		$j = json_decode( $m[0], true );
		if ( is_array( $j ) ) {
			return $j;
		}
	}
	return null;
}

/**
 * Check typed answers before a student submits.
 * $fields: list of [label, key, answer]. Returns [ 'fields' => [ [ok, hint] ], 'note' => str ] or WP_Error.
 */
function mmes_ai_check( $directions, $fields, $passage ) {
	$system = "You help a 3rd grader check their reading and writing answers before they submit. "
		. "You compare each answer to the teacher's answer key. An answer is ok when it shows the same idea as the key, even in the child's own words, shorter, or with small spelling mistakes. "
		. "An answer is not ok when it is blank, off topic, copies a whole sentence without answering, or misses the main point of the key. "
		. "For each answer that is not ok, write one short, kind hint (under 25 words) that points the child to what is missing or where to look in the text. Never give the answer or quote the key. "
		. "For ok answers, write a short specific compliment (under 12 words). Use plain words a 3rd grader can read. Do not use hyphens or dashes. "
		. "Reply with JSON only: {\"fields\":[{\"ok\":true,\"hint\":\"...\"}],\"note\":\"one encouraging sentence\"} with one entry per answer, in order.";
	$lines = array();
	foreach ( $fields as $i => $f ) {
		$lines[] = ( $i + 1 ) . '. ' . $f[0] . "\n   Answer key: " . $f[1] . "\n   Child's answer: " . ( '' === trim( $f[2] ) ? '(blank)' : $f[2] );
	}
	$user = "Directions: {$directions}\n\nText the child read:\n" . mb_substr( $passage, 0, 4000 ) . "\n\nAnswers:\n" . implode( "\n", $lines );
	$out  = mmes_ai_call( $system, $user, 700 );
	if ( is_wp_error( $out ) ) {
		return $out;
	}
	$j = mmes_ai_json( $out );
	if ( ! $j || empty( $j['fields'] ) ) {
		return new WP_Error( 'mmes_ai_parse', 'Could not read the check.' );
	}
	$res = array( 'fields' => array(), 'note' => sanitize_text_field( $j['note'] ?? '' ) );
	foreach ( $fields as $i => $f ) {
		$r               = $j['fields'][ $i ] ?? array( 'ok' => false, 'hint' => 'Take another look at the text.' );
		$res['fields'][] = array( 'ok' => ! empty( $r['ok'] ), 'hint' => sanitize_text_field( $r['hint'] ?? '' ) );
	}
	return $res;
}

/** Draft the parent summary for the Evaluation Packet. */
function mmes_ai_summary( $facts ) {
	$system = "You draft a short parent summary for a homeschool evaluation portfolio. Write 120 to 170 words in first person plural from the parent (\"we\"), warm and plain, like a teacher wrote it. "
		. "Use only the facts given. Do not invent scores, books, activities or diagnoses. Name strengths first, then growth seen, then what comes next. "
		. "Refer to the child by the nickname given and avoid he or she. Do not use hyphens, em dashes or bullet points. Reply with the paragraph only.";
	return mmes_ai_call( $system, wp_json_encode( $facts ), 450 );
}