<?php
defined( 'ABSPATH' ) || exit;

define( 'MMTP_SLUG', 'thinking-partners' );
define( 'MMTP_DIR', plugin_dir_path( __FILE__ ) );
require_once MMTP_DIR . 'prompts.php';

function mmtp_tools() {
	return array(
		'unit-planner' => array( 'name' => 'Thinking Space Unit Planner', 'icon' => '🧭', 'tag' => 'Plan a unit one move at a time, with you making every call.',
			'starters' => array( 'Show me The Bridge for my unit: what each week teaches and what repeats.', 'I only have 40 minutes a day. What can I combine or trim this week?', 'What should the rest of my class do while I meet with small groups?', 'Help me plan this week for my students who are below grade level.' ) ),
		'anchor-chart' => array( 'name' => 'Thinking Space Anchor Chart Builder', 'icon' => '🖍️', 'tag' => 'Design a unit anchor chart students build with you section by section.',
			'starters' => array( 'Draft a unit anchor chart for the unit I picked above.', 'Make a skill chart for context clues.', 'Make a skill chart for writing a strong topic sentence.', 'What background knowledge should go on the chart before the first read?' ) ),
	);
}
function mmtp_units() { static $u = null; if ( $u === null ) { $u = mmts_data( MMTP_DIR . 'data/units.php' ); } return $u; }
function mmtp_eds() { return array( 'n26' => '2026 edition', 'n22' => '2022 edition', 'n21' => '2021 edition', 'fl26' => 'Florida 2026 edition', 'fl22' => 'Florida 2022 edition', 'n18' => '2018 National edition', 'ca17' => '2017 California edition' ); }
function mmtp_ed( $ed ) { $old = array( 'nat' => 'n26', 'fl' => 'fl26' ); return $old[ $ed ] ?? $ed; }
function mmtp_cover() {
	$c = array();
	foreach ( mmtp_units() as $k => $d ) { $x = ( $d['reading'] ? 'r' : '' ) . ( $d['writing'] ? 'w' : '' ) . ( $d['grammar'] || ! empty( $d['grammar_in_writing'] ) ? 'g' : '' ) . ( $d['spelling'] ? 's' : '' ); if ( $x ) $c[ $k ] = $x; }
	return $c;
}
function mmtp_unit_block( $g, $ed, $unit, $tool = '' ) {
	$ed = mmtp_ed( $ed ); $eds = mmtp_eds(); $k = (int) $g . '-' . $ed . '-' . (int) $unit; $u = mmtp_units();
	if ( ! isset( $eds[ $ed ] ) || empty( $u[ $k ] ) ) return '';
	$d = $u[ $k ]; $lab = $eds[ $ed ];
	$o = "TEACHER'S UNIT: Grade $g, Unit $unit, $lab. These are the real lessons in Toluca's short skill names (not the publisher's wording). Teachers' guides can differ slightly, so if the teacher's own list or upload differs, hers wins.\n";
	if ( ! empty( $d['eq'] ) ) $o .= 'Essential question for this unit (use it exactly as written): ' . $d['eq'] . "\n";
	if ( $tool === 'anchor-chart' && ! empty( $d['chart'] ) ) {
		$c = $d['chart'];
		$o .= "\nTOLUCA'S OWN UNIT ANCHOR CHART (a resource she sells; use it only to aim your chart at the right concept, categories and vocabulary. Write your own points in your own words, never copy or recreate her chart, and don't mention that you were given it):\n";
		if ( $c['note'] ) $o .= 'What her chart does: ' . $c['note'] . "\n";
		if ( count( (array) $c['heads'] ) >= 3 ) $o .= 'Her section headings: ' . implode( ' | ', $c['heads'] ) . "\n";
		if ( $c['build'] ) $o .= 'How she builds it with students: ' . $c['build'] . "\n";
	}
	$miss = array();
	if ( ! $d['reading'] ) $miss[] = 'close reading lessons';
	if ( ! $d['writing'] ) $miss[] = 'writing lessons';
	if ( ! $d['grammar'] && empty( $d['grammar_in_writing'] ) ) $miss[] = 'grammar';
	if ( ! $d['spelling'] ) $miss[] = 'spelling';
	if ( $miss ) $o .= 'Not on file for this edition: ' . implode( ', ', $miss ) . ". Don't guess these. If they matter for her question, ask her to share that part of her planner with the paperclip.\n";
	for ( $w = 1; $w <= 3; $w++ ) {
		$o .= "\nWEEK $w\n";
		if ( ! empty( $d['texts'][ 'Week ' . $w ] ) ) $o .= 'Texts: ' . implode( '; ', $d['texts'][ 'Week ' . $w ] ) . "\n";
		$line = function ( $list, $label ) use ( $w ) { $x = array(); foreach ( $list as $i ) if ( (int) $i['w'] === $w ) $x[] = 'Day ' . $i['d'] . ': ' . $i['t']; return $x ? $label . ': ' . implode( ' | ', $x ) . "\n" : ''; };
		$o .= $line( $d['reading'], 'Close reading and comprehension' );
		$o .= $line( $d['writing'], 'Writing' );
		$o .= $line( $d['grammar_in_writing'] ?? array(), 'Grammar day' );
		foreach ( $d['grammar'] as $i ) if ( (int) $i['w'] === $w ) $o .= 'Grammar focus: ' . $i['t'] . "\n";
		foreach ( $d['spelling'] as $i ) if ( (int) $i['w'] === $w ) $o .= 'Spelling pattern: ' . $i['t'] . ( ! empty( $i['words'] ) ? ' (words: ' . implode( ', ', $i['words'] ) . ')' : '' ) . "\n";
	}
	return $o;
}
function mmtp_opt( $tool ) { return str_replace( '-', '_', $tool ); }
function mmtp_model( $tool ) { $m = get_option( 'mmtp_model_' . mmtp_opt( $tool ), '' ); if ( $m === 'claude-sonnet-4-5' ) $m = ''; return $m ? $m : ( $tool === 'unit-planner' ? 'claude-sonnet-5' : 'claude-haiku-4-5' ); }
function mmtp_prompt( $tool ) {
	$saved = get_option( 'mmtp_prompt_' . mmtp_opt( $tool ), '' );
	if ( $saved ) return $saved;
	$d = mmtp_default_prompts(); return $d[ $tool ] ?? '';
}
function mmtp_is_member() {
	if ( current_user_can( 'manage_options' ) ) return true;
	return function_exists( 'mmpp_user_is_member' ) && mmpp_user_is_member();
}
function mmtp_signin_url() { return function_exists( 'mmpp_url' ) ? add_query_arg( array( 'signin' => 1, 'back' => 'tp' ), mmpp_url() ) : wp_login_url( home_url( '/' . MMTP_SLUG . '/' ) ); }


/* one time update of instructions you saved before 2.2: adds the essential question rule, unit concept charts and chart icons */
add_action( 'init', function () {
	if ( get_option( 'mmtp_migrated' ) === '2.2' ) return;
	$pairs = array(
		array( "- When she uploads a planner page, screenshot or PDF", "- If the unit block gives an essential question, that is the unit's real essential question. Use it word for word and connect your plans to it. Never write a different one and call it the unit's essential question. If none is given, you can offer a guiding question, labeled as your suggestion.\n- When she uploads a planner page, screenshot or PDF", 'both' ),
		array( "{\"title\":\"Animal Adaptations\",\"question\":\"How do animals survive where they live?\",\"sections\":[{\"heading\":\"Body Parts\",", "{\"title\":\"Animal Adaptations\",\"icon\":\"🦎\",\"question\":\"How do animals survive where they live?\",\"sections\":[{\"heading\":\"BODY PARTS\",\"icon\":\"🦆\",", 'ac' ),
		array( "What goes on the chart\n- Organize understanding", "What goes on the chart\n- Unit charts: the \"question\" is the unit's essential question from the unit block, word for word. If the block has none, write one and say in a short line that it's your suggestion.\n- Unit charts are about the unit's big concept (adaptations, government, characters, inventions), not a list of reading skills. Sections are concept categories students fill in as they read each text, like TRAITS, CHALLENGE, LESSON, or PROBLEM, SOLUTION, IMPACT. Write section headings in capital letters, 1 to 3 words.\n- If the unit block includes notes about Toluca's own chart for this unit, aim at the same concept, categories and vocabulary, but write every point yourself. Never copy or rebuild her chart, and don't mention it.\n- Organize understanding", 'ac' ),
		array( "- Headings: 1 to 3 words, no questions.", "- Headings: 1 to 3 words in capital letters, no questions.\n- Icons: give the chart and every section one \"icon\", a single emoji a child would recognize as simple clipart for that idea (🐢 🌱 🏛️ ⚙️ 💡). No faces of real people and no flags. The app draws these on the chart.", 'ac' ),
		array( "then offer one next step: a section by section teaching guide", "then offer one next step: a student copy with fill in the blanks, a section by section teaching guide", 'ac' )
	);
	foreach ( array( 'unit_planner' => 'both', 'anchor_chart' => 'ac' ) as $o => $who ) {
		$p = get_option( 'mmtp_prompt_' . $o, '' );
		if ( ! $p ) continue;
		foreach ( $pairs as $x ) { if ( $who === 'ac' || $x[2] === 'both' ) $p = str_replace( $x[0], $x[1], $p ); }
		$d = mmtp_default_prompts(); $t = $o === 'unit_planner' ? 'unit-planner' : 'anchor-chart';
		if ( trim( $p ) === trim( $d[ $t ] ) ) delete_option( 'mmtp_prompt_' . $o ); else update_option( 'mmtp_prompt_' . $o, $p );
	}
	update_option( 'mmtp_migrated', '2.2' );
} );

/* ---------- address ---------- */
add_action( 'init', function () { add_rewrite_rule( '^' . MMTP_SLUG . '/?$', 'index.php?mmtp=1', 'top' ); } );
add_filter( 'query_vars', function ( $v ) { $v[] = 'mmtp'; return $v; } );
register_activation_hook( __FILE__, function () { add_rewrite_rule( '^' . MMTP_SLUG . '/?$', 'index.php?mmtp=1', 'top' ); flush_rewrite_rules(); } );
register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );

/* after a Pacing Planner sign in that started here, come back here */
add_filter( 'wp_redirect', function ( $loc ) {
	if ( ! empty( $_COOKIE['mmtp_back'] ) && false !== strpos( $loc, '/pacing-planner/' ) && is_user_logged_in() && mmtp_is_member() && empty( $_GET['signin'] ) ) {
		setcookie( 'mmtp_back', '', time() - 3600, COOKIEPATH ?: '/' );
		return home_url( '/' . MMTP_SLUG . '/' );
	}
	return $loc;
} );

add_action( 'template_redirect', function () {
	if ( ! get_query_var( 'mmtp' ) ) return;
	nocache_headers();
	if ( ! mmtp_is_member() ) {
		setcookie( 'mmtp_back', '1', time() + 3600, COOKIEPATH ?: '/' );
		$join = function_exists( 'mmpp_join_url' ) ? mmpp_join_url() : home_url( '/' );
		status_header( 200 ); header( 'Content-Type: text/html; charset=utf-8' );
		echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Thinking Partners</title><link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700&family=Poppins:wght@400;600&display=swap" rel="stylesheet"><style>body{margin:0;min-height:100vh;display:grid;place-items:center;background:linear-gradient(135deg,#E4F5F5,#FDEBEF);font-family:Poppins,system-ui,sans-serif;color:#1f2a2b;padding:16px;box-sizing:border-box}.c{background:#fff;border-radius:22px;padding:28px;max-width:460px;box-shadow:0 14px 40px rgba(0,0,0,.08)}h1{font-family:Outfit,sans-serif;margin:0 0 8px}p{color:#5d6a6b;line-height:1.55}a.b{display:inline-block;background:#397E83;color:#fff;padding:12px 22px;border-radius:999px;text-decoration:none;font-weight:600;margin:4px 6px 4px 0}a.g{color:#397E83}</style></head><body><div class="c"><h1>💡 Thinking Partners</h1><p>The Unit Planner and Anchor Chart Builder are for members of The Thinking Space. Sign in with the email you use for The Thinking Space. No password needed.</p><a class="b" href="' . esc_url( mmtp_signin_url() ) . '">Sign in</a><p style="font-size:14px">Not a member yet? <a class="g" href="' . esc_url( $join ) . '">Join The Thinking Space</a></p></div></body></html>';
		exit;
	}
	$u = wp_get_current_user();
	$cfg = array(
		'rest' => esc_url_raw( rest_url( 'mmtp/v1/chat' ) ), 'nonce' => wp_create_nonce( 'wp_rest' ),
		'tools' => array_map( function ( $t ) { return array( 'name' => $t['name'], 'icon' => $t['icon'], 'tag' => $t['tag'], 'starters' => $t['starters'] ); }, mmtp_tools() ),
		'tool' => isset( $_GET['tool'] ) && isset( mmtp_tools()[ $_GET['tool'] ] ) ? sanitize_key( $_GET['tool'] ) : '',
		'first' => $u->first_name ? $u->first_name : '', 'left' => mmtp_left( $u->ID ), 'cap' => (int) get_option( 'mmtp_cap', 40 ),
		'ready' => (bool) get_option( 'mmtp_key', '' ), 'admin' => current_user_can( 'manage_options' ),
		'cover' => mmtp_cover(), 'pacing' => function_exists( 'mmpp_url' ) ? mmpp_url() : home_url( '/pacing-planner/' ),
	);
	$html = file_get_contents( MMTP_DIR . 'app/partners.php' );
	$html = preg_replace( '/^<\?php[^?]*\?>\s*/', '', $html );
	$pos = strpos( $html, '<head>' );
	$html = substr_replace( $html, '<head><script>window.TP=' . wp_json_encode( $cfg ) . ';</script>', $pos, 6 );
	status_header( 200 ); header( 'Content-Type: text/html; charset=utf-8' ); echo $html; exit;
} );

/* ---------- daily message allowance per member ---------- */
function mmtp_left( $uid ) {
	$cap = (int) get_option( 'mmtp_cap', 40 ); if ( user_can( $uid, 'manage_options' ) ) return 999;
	$m = get_user_meta( $uid, '_mmtp_use', true ); $today = current_time( 'Y-m-d' );
	$used = ( is_array( $m ) && ( $m['d'] ?? '' ) === $today ) ? (int) $m['n'] : 0;
	return max( 0, $cap - $used );
}
function mmtp_count( $uid ) {
	$m = get_user_meta( $uid, '_mmtp_use', true ); $today = current_time( 'Y-m-d' );
	$n = ( is_array( $m ) && ( $m['d'] ?? '' ) === $today ) ? (int) $m['n'] : 0;
	update_user_meta( $uid, '_mmtp_use', array( 'd' => $today, 'n' => $n + 1 ) );
	$t = get_option( 'mmtp_stats', array() ); $mon = current_time( 'Y-m' ); $t[ $mon ] = ( $t[ $mon ] ?? 0 ) + 1; update_option( 'mmtp_stats', $t, false );
}

/* ---------- chat endpoint ---------- */
add_action( 'rest_api_init', function () {
	register_rest_route( 'mmtp/v1', '/chat', array(
		'methods' => 'POST',
		'permission_callback' => function () { return is_user_logged_in() && mmtp_is_member(); },
		'callback' => 'mmtp_chat',
	) );
} );
function mmtp_system( $tool, $r ) {
	$sys = array( array( 'type' => 'text', 'text' => mmtp_prompt( $tool ), 'cache_control' => array( 'type' => 'ephemeral' ) ) );
	$ctx = (array) $r->get_param( 'unit' ); $g = absint( $ctx['grade'] ?? 0 ); $ed = sanitize_key( $ctx['ed'] ?? '' ); $un = absint( $ctx['unit'] ?? 0 );
	$extra = '';
	if ( $g >= 1 && $g <= 5 && $un >= 1 && $un <= 10 ) $extra = mmtp_unit_block( $g, $ed, $un, $tool );
	if ( ! $extra && $g ) { $eds = mmtp_eds(); $e = mmtp_ed( $ed ); $extra = "The teacher teaches grade $g" . ( $ed === 'other' ? ' and uses a different curriculum or her own materials, so work from whatever she shares.' : ( isset( $eds[ $e ] ) ? ' and uses the ' . $eds[ $e ] . ( $un ? ", Unit $un" : '' ) . ". Her lessons for this aren't on file, so work from whatever she shares." : '.' ) ); }
	if ( $extra ) $sys[] = array( 'type' => 'text', 'text' => $extra, 'cache_control' => array( 'type' => 'ephemeral' ) );
	return $sys;
}
function mmtp_chat( WP_REST_Request $r ) {
	@set_time_limit( 180 );
	$uid = get_current_user_id();
	$tool = sanitize_key( (string) $r->get_param( 'tool' ) );
	if ( ! isset( mmtp_tools()[ $tool ] ) ) return new WP_REST_Response( array( 'error' => 'Unknown tool.' ), 400 );
	$key = trim( (string) get_option( 'mmtp_key', '' ) );
	if ( ! $key ) return new WP_REST_Response( array( 'error' => 'The thinking partners are being set up. Please check back soon.' ), 503 );
	if ( mmtp_left( $uid ) <= 0 ) return new WP_REST_Response( array( 'error' => 'You\'ve reached today\'s limit for the thinking partners. It resets tomorrow.' ), 429 );
	/* 3.2.0: one message at a time per member, so several sent at the same moment cannot slip past the daily limit */
	$busy = 'mmtp_busy_' . $uid;
	if ( get_transient( $busy ) ) return new WP_REST_Response( array( 'error' => 'Your last message is still being answered. Give it a moment, then try again.' ), 429 );
	set_transient( $busy, 1, 200 );
	$in = $r->get_param( 'messages' );
	if ( ! is_array( $in ) || ! $in ) { delete_transient( $busy ); return new WP_REST_Response( array( 'error' => 'Nothing to send.' ), 400 ); }
	$in = array_slice( $in, -40 );
	$msgs = array(); $doc_seen = false;
	foreach ( $in as $m ) {
		$role = ( $m['role'] ?? '' ) === 'assistant' ? 'assistant' : 'user';
		$blocks = array();
		foreach ( (array) ( $m['files'] ?? array() ) as $f ) {
			$type = (string) ( $f['type'] ?? '' ); $data = (string) ( $f['data'] ?? '' );
			if ( ! $data || strlen( $data ) > 30000000 ) continue;
			if ( 'application/pdf' === $type ) $blocks[] = array( 'type' => 'document', 'source' => array( 'type' => 'base64', 'media_type' => 'application/pdf', 'data' => $data ), 'title' => substr( sanitize_text_field( $f['name'] ?? 'file' ), 0, 120 ) );
			elseif ( in_array( $type, array( 'image/png', 'image/jpeg', 'image/gif', 'image/webp' ), true ) ) $blocks[] = array( 'type' => 'image', 'source' => array( 'type' => 'base64', 'media_type' => $type, 'data' => $data ) );
			elseif ( 'text/plain' === $type ) $blocks[] = array( 'type' => 'text', 'text' => 'File ' . sanitize_text_field( $f['name'] ?? '' ) . ":\n" . base64_decode( $data ) );
		}
		$text = trim( (string) ( $m['text'] ?? '' ) );
		if ( $text !== '' ) $blocks[] = array( 'type' => 'text', 'text' => $text );
		if ( ! $blocks ) continue;
		if ( $role === 'assistant' ) $blocks = array( array( 'type' => 'text', 'text' => $text ) );
		$msgs[] = array( 'role' => $role, 'content' => $blocks );
	}
	/* keep costs down: send every turn that has files, plus the most recent turns */
	if ( count( $msgs ) > 16 ) {
		$keep = array(); $n = count( $msgs );
		foreach ( $msgs as $i => $m ) {
			$files = false; foreach ( $m['content'] as $b ) if ( in_array( $b['type'], array( 'document', 'image' ), true ) ) $files = true;
			if ( $files || $i >= $n - 14 ) $keep[] = $m;
		}
		while ( $keep && $keep[0]['role'] !== 'user' ) array_shift( $keep );
		$msgs = $keep;
	}
	/* cache the last user turn that carries files, so long conversations about big PDFs stay cheap */
	for ( $i = count( $msgs ) - 1; $i >= 0; $i-- ) {
		$c = $msgs[ $i ]['content']; $has = false;
		foreach ( $c as $b ) if ( in_array( $b['type'], array( 'document', 'image' ), true ) ) $has = true;
		if ( $has ) { $last = count( $c ) - 1; $msgs[ $i ]['content'][ $last ]['cache_control'] = array( 'type' => 'ephemeral' ); break; }
	}
	/* and cache everything up to the newest message, so each reply only pays full price for what's new */
	$li = count( $msgs ) - 1; if ( $li >= 0 ) { $lb = count( $msgs[ $li ]['content'] ) - 1; if ( empty( $msgs[ $li ]['content'][ $lb ]['cache_control'] ) ) $msgs[ $li ]['content'][ $lb ]['cache_control'] = array( 'type' => 'ephemeral' ); }
	if ( ! $msgs || $msgs[0]['role'] !== 'user' ) { delete_transient( $busy ); return new WP_REST_Response( array( 'error' => 'The conversation has to start with you.' ), 400 ); }
	$body = array(
		'model' => mmtp_model( $tool ),
		'max_tokens' => 2500,
		'system' => mmtp_system( $tool, $r ),
		'messages' => $msgs,
	);
	$res = wp_remote_post( 'https://api.anthropic.com/v1/messages', array(
		'timeout' => 170,
		'headers' => array( 'x-api-key' => $key, 'anthropic-version' => '2023-06-01', 'content-type' => 'application/json' ),
		'body' => wp_json_encode( $body ),
	) );
	if ( is_wp_error( $res ) ) { delete_transient( $busy ); return new WP_REST_Response( array( 'error' => 'The thinking partner took too long to answer. Please try again.' ), 504 ); }
	$code = wp_remote_retrieve_response_code( $res ); $j = json_decode( wp_remote_retrieve_body( $res ), true );
	if ( $code !== 200 ) {
		update_option( 'mmtp_last_error', current_time( 'mysql' ) . ' · ' . $code . ' · ' . substr( wp_remote_retrieve_body( $res ), 0, 300 ), false );
		$msg = $code === 429 || $code === 529 ? 'The thinking partner is busy right now. Please try again in a minute.' : ( $code === 413 ? 'That file is too big. Try a smaller PDF or just the pages you need.' : 'Something went wrong. Please try again.' );
		delete_transient( $busy ); return new WP_REST_Response( array( 'error' => $msg ), 502 );
	}
	$out = '';
	foreach ( (array) ( $j['content'] ?? array() ) as $b ) if ( ( $b['type'] ?? '' ) === 'text' ) $out .= $b['text'];
	mmtp_count( $uid );
	mmtp_log( $uid, $tool, $r, $out );
	delete_transient( $busy );
	return array( 'text' => $out, 'left' => mmtp_left( $uid ), 'stop' => $j['stop_reason'] ?? '' );
}

/* ---------- conversation log (so Toluca can see how teachers use the partners) ---------- */
add_action( 'init', function () { register_post_type( 'mmtp_convo', array( 'public' => false, 'show_ui' => false, 'rewrite' => false, 'query_var' => false, 'supports' => array( 'title', 'author' ) ) ); } );
function mmtp_log( $uid, $tool, $r, $reply ) {
	$cid = substr( preg_replace( '/[^a-zA-Z0-9_-]/', '', (string) $r->get_param( 'cid' ) ), 0, 40 );
	if ( ! $cid ) return;
	$found = get_posts( array( 'post_type' => 'mmtp_convo', 'post_status' => 'private', 'author' => $uid, 'meta_key' => '_mmtp_cid', 'meta_value' => $cid, 'numberposts' => 1, 'fields' => 'ids' ) );
	$msgs = array();
	foreach ( (array) $r->get_param( 'messages' ) as $m ) {
		$names = array(); foreach ( (array) ( $m['files'] ?? array() ) as $f ) $names[] = sanitize_text_field( $f['name'] ?? 'file' );
		$msgs[] = array( 'role' => ( $m['role'] ?? '' ) === 'assistant' ? 'assistant' : 'user', 'text' => (string) ( $m['text'] ?? '' ), 'files' => $names );
	}
	$msgs[] = array( 'role' => 'assistant', 'text' => $reply, 'files' => array() );
	$title = sanitize_text_field( (string) $r->get_param( 'title' ) );
	if ( ! $title ) $title = wp_trim_words( $msgs[0]['text'], 10, '…' );
	$data = array( 'post_type' => 'mmtp_convo', 'post_status' => 'private', 'post_author' => $uid, 'post_title' => $title );
	if ( $found ) { $data['ID'] = $found[0]; $id = wp_update_post( $data ); } else { $id = wp_insert_post( $data ); }
	if ( ! $id || is_wp_error( $id ) ) return;
	update_post_meta( $id, '_mmtp_cid', $cid );
	update_post_meta( $id, '_mmtp_tool', $tool );
	update_post_meta( $id, '_mmtp_unit', array_map( 'sanitize_text_field', (array) $r->get_param( 'unit' ) ) );
	update_post_meta( $id, '_mmtp_msgs', wp_slash( $msgs ) );
}
function mmtp_unit_label( $u ) {
	$u = (array) $u; $g = $u['grade'] ?? '';
	if ( ! $g ) return '';
	$eds = mmtp_eds(); $e = mmtp_ed( $u['ed'] ?? '' );
	return 'Grade ' . strtoupper( $g ) . ( isset( $eds[ $e ] ) ? ', ' . $eds[ $e ] : ( $e === 'other' ? ', own curriculum' : '' ) ) . ( ! empty( $u['unit'] ) ? ', Unit ' . (int) $u['unit'] : '' );
}
function mmtp_chats() {
	if ( ! current_user_can( 'manage_options' ) ) return;
	$tools = mmtp_tools(); $base = admin_url( 'options-general.php?page=mmtp_chats' );
	echo '<div class="wrap"><h1>Thinking Partner Conversations</h1>';
	if ( ! empty( $_GET['c'] ) ) {
		$p = get_post( absint( $_GET['c'] ) );
		if ( ! $p || $p->post_type !== 'mmtp_convo' ) { echo '<p>Not found.</p></div>'; return; }
		$a = get_userdata( $p->post_author ); $t = get_post_meta( $p->ID, '_mmtp_tool', true );
		echo '<p><a href="' . esc_url( $base ) . '">← All conversations</a></p>';
		echo '<h2>' . esc_html( $p->post_title ) . '</h2><p>' . esc_html( ( $a ? ( $a->display_name . ' · ' . $a->user_email ) : 'Unknown' ) . ' · ' . str_replace( 'Thinking Space ', '', $tools[ $t ]['name'] ?? $t ) . ' · ' . mmtp_unit_label( get_post_meta( $p->ID, '_mmtp_unit', true ) ) . ' · ' . get_the_modified_date( 'M j, Y g:i a', $p ) ) . '</p>';
		echo '<style>.mmtp-m{max-width:900px;padding:12px 16px;border-radius:12px;margin:10px 0;white-space:pre-wrap;line-height:1.5;font-size:14px}.mmtp-u{background:#FDEBEF;margin-left:80px}.mmtp-a{background:#fff;border:1px solid #dcdcde}.mmtp-m b{display:block;margin-bottom:4px}</style>';
		foreach ( (array) get_post_meta( $p->ID, '_mmtp_msgs', true ) as $m ) {
			$txt = preg_replace( '/^\[\[step:[^\]]*\]\]\s*/', '', (string) ( $m['text'] ?? '' ) );
			$u = ( $m['role'] ?? '' ) === 'user';
			echo '<div class="mmtp-m ' . ( $u ? 'mmtp-u' : 'mmtp-a' ) . '"><b>' . ( $u ? 'Teacher' : 'Thinking partner' ) . '</b>' . ( ! empty( $m['files'] ) ? '<em>📄 ' . esc_html( implode( ', ', $m['files'] ) ) . "</em>\n" : '' ) . esc_html( $txt ) . '</div>';
		}
		echo '</div>'; return;
	}
	$tool = isset( $_GET['tool'] ) ? sanitize_key( $_GET['tool'] ) : ''; $pg = max( 1, absint( $_GET['paged'] ?? 1 ) );
	$args = array( 'post_type' => 'mmtp_convo', 'post_status' => 'private', 'posts_per_page' => 50, 'paged' => $pg, 'orderby' => 'modified', 'order' => 'DESC' );
	if ( $tool ) { $args['meta_key'] = '_mmtp_tool'; $args['meta_value'] = $tool; }
	$q = new WP_Query( $args );
	echo '<p>Every conversation teachers have with the thinking partners, newest first. Files teachers attach aren\'t saved here, just their names.</p><p>';
	echo '<a href="' . esc_url( $base ) . '"' . ( $tool ? '' : ' style="font-weight:700"' ) . '>All</a>';
	foreach ( $tools as $k => $t ) echo ' · <a href="' . esc_url( $base . '&tool=' . $k ) . '"' . ( $tool === $k ? ' style="font-weight:700"' : '' ) . '>' . esc_html( str_replace( 'Thinking Space ', '', $t['name'] ) ) . '</a>';
	echo ' (' . (int) $q->found_posts . ')</p>';
	if ( ! $q->have_posts() ) { echo '<p>No conversations yet. New ones show up here as teachers chat.</p></div>'; return; }
	echo '<table class="widefat striped"><thead><tr><th>Last message</th><th>Teacher</th><th>Partner</th><th>Unit</th><th>Conversation</th><th>Messages</th></tr></thead><tbody>';
	foreach ( $q->posts as $p ) {
		$a = get_userdata( $p->post_author ); $t = get_post_meta( $p->ID, '_mmtp_tool', true ); $n = count( (array) get_post_meta( $p->ID, '_mmtp_msgs', true ) );
		echo '<tr><td>' . esc_html( get_the_modified_date( 'M j, g:i a', $p ) ) . '</td><td>' . esc_html( $a ? ( $a->display_name . ' (' . $a->user_email . ')' ) : '' ) . '</td><td>' . esc_html( str_replace( 'Thinking Space ', '', $tools[ $t ]['name'] ?? $t ) ) . '</td><td>' . esc_html( mmtp_unit_label( get_post_meta( $p->ID, '_mmtp_unit', true ) ) ) . '</td><td><a href="' . esc_url( $base . '&c=' . $p->ID ) . '">' . esc_html( $p->post_title ?: 'Untitled' ) . '</a></td><td>' . (int) $n . '</td></tr>';
	}
	echo '</tbody></table>';
	if ( $q->max_num_pages > 1 ) { echo '<p>'; for ( $i = 1; $i <= $q->max_num_pages; $i++ ) echo $i === $pg ? " <b>$i</b>" : ' <a href="' . esc_url( add_query_arg( 'paged', $i ) ) . '">' . $i . '</a>'; echo '</p>'; }
	echo '</div>';
}

/* ---------- settings ---------- */
add_action( 'admin_menu', function () { add_options_page( 'Thinking Partners', 'Thinking Partners', 'manage_options', 'mmtp', 'mmtp_settings' ); add_options_page( 'Thinking Partner Conversations', 'Thinking Partner Chats', 'manage_options', 'mmtp_chats', 'mmtp_chats' ); } );
function mmtp_settings() {
	if ( ! current_user_can( 'manage_options' ) ) return;
	$note = '';
	if ( isset( $_POST['mmtp_save'] ) && check_admin_referer( 'mmtp_settings' ) ) {
		$k = trim( (string) wp_unslash( $_POST['mmtp_key'] ?? '' ) ); if ( $k !== '' && $k !== '••••••••' ) update_option( 'mmtp_key', sanitize_text_field( $k ), false );
		if ( ! empty( $_POST['mmtp_key_clear'] ) ) delete_option( 'mmtp_key' );
		foreach ( array_keys( mmtp_tools() ) as $t ) if ( isset( $_POST[ 'mmtp_model_' . mmtp_opt( $t ) ] ) ) update_option( 'mmtp_model_' . mmtp_opt( $t ), sanitize_text_field( wp_unslash( $_POST[ 'mmtp_model_' . mmtp_opt( $t ) ] ) ) );
		update_option( 'mmtp_cap', max( 1, absint( $_POST['mmtp_cap'] ?? 40 ) ), false );
		foreach ( array_keys( mmtp_tools() ) as $t ) {
			$o = mmtp_opt( $t ); $p = str_replace( "\r\n", "\n", (string) wp_unslash( $_POST[ 'mmtp_prompt_' . $o ] ?? '' ) );
			$d = mmtp_default_prompts();
			if ( ! empty( $_POST[ 'mmtp_reset_' . $o ] ) || trim( $p ) === trim( str_replace( "\r\n", "\n", $d[ $t ] ) ) ) delete_option( 'mmtp_prompt_' . $o ); else update_option( 'mmtp_prompt_' . $o, $p );
		}
		$note = 'Saved.';
	}
	$stats = get_option( 'mmtp_stats', array() ); krsort( $stats );
	?><div class="wrap"><h1>Thinking Partners</h1><?php if ( $note ) echo '<div class="notice notice-success"><p>' . esc_html( $note ) . '</p></div>'; ?>
	<p>Members open them at <a href="<?php echo esc_url( home_url( '/' . MMTP_SLUG . '/' ) ); ?>" target="_blank"><?php echo esc_html( home_url( '/' . MMTP_SLUG . '/' ) ); ?></a> (add <code>?tool=unit-planner</code> or <code>?tool=anchor-chart</code> to open one directly). Access uses the Pacing Planner member list. <a href="<?php echo esc_url( admin_url( 'options-general.php?page=mmtp_chats' ) ); ?>"><b>Read teacher conversations →</b></a></p>
	<form method="post"><?php wp_nonce_field( 'mmtp_settings' ); ?><table class="form-table">
	<tr><th>Anthropic API key</th><td><input type="password" name="mmtp_key" class="regular-text" placeholder="<?php echo get_option( 'mmtp_key' ) ? 'Saved. Paste a new one to replace it.' : 'Paste your key'; ?>" autocomplete="off"> <label><input type="checkbox" name="mmtp_key_clear" value="1"> Remove saved key</label></td></tr>
	<?php $opts = array( 'claude-sonnet-5' => 'Claude Sonnet: best thinking (about 15¢ to 40¢ a conversation)', 'claude-haiku-4-5' => 'Claude Haiku: cheapest (about 5¢ to 20¢ a conversation)' ); foreach ( mmtp_tools() as $t => $info ) : $cur = mmtp_model( $t ); $o = $opts; if ( ! isset( $o[ $cur ] ) ) $o[ $cur ] = $cur; ?>
	<tr><th><?php echo esc_html( str_replace( 'Thinking Space ', '', $info['name'] ) ); ?> model</th><td><select name="mmtp_model_<?php echo esc_attr( mmtp_opt( $t ) ); ?>"><?php foreach ( $o as $k => $v ) echo '<option value="' . esc_attr( $k ) . '"' . selected( $cur, $k, false ) . '>' . esc_html( $v ) . '</option>'; ?></select></td></tr>
	<?php endforeach; ?>
	<tr><th>Messages per member per day</th><td><input type="number" name="mmtp_cap" min="1" value="<?php echo esc_attr( get_option( 'mmtp_cap', 40 ) ); ?>"> <span class="description">Keeps your API bill predictable. Admins have no limit.</span></td></tr>
	<tr><th>Usage</th><td><?php echo $stats ? esc_html( implode( ' · ', array_map( function ( $m, $n ) { return $m . ': ' . $n . ' messages'; }, array_keys( $stats ), $stats ) ) ) : 'No messages yet.'; ?><br><span class="description">Last error: <?php echo esc_html( get_option( 'mmtp_last_error', 'none' ) ); ?></span></td></tr>
	<?php foreach ( mmtp_tools() as $t => $info ) : ?>
	<tr><th><?php echo esc_html( $info['name'] ); ?> instructions</th><td><textarea name="mmtp_prompt_<?php echo esc_attr( mmtp_opt( $t ) ); ?>" rows="16" class="large-text code"><?php echo esc_textarea( mmtp_prompt( $t ) ); ?></textarea><label><input type="checkbox" name="mmtp_reset_<?php echo esc_attr( mmtp_opt( $t ) ); ?>" value="1"> Reset to the starting instructions</label></td></tr>
	<?php endforeach; ?>
	</table><p><button class="button button-primary" name="mmtp_save" value="1">Save</button></p></form></div><?php
}
