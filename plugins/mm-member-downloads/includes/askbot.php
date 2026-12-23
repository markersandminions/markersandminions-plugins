<?php
/**
 * Ask Toluca: a small AI chat bubble on the subscription sales page.
 * It answers questions about the subscription using the sales page itself as its source,
 * so it stays in sync whenever the page changes. Every question is saved so Toluca can see
 * what teachers ask (WooCommerce > Ask Toluca).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mmmd_bot_opt( $k ) {
	$o = get_option( 'mmmd_bot', array() );
	$d = array(
		'on'       => 'yes',
		'pages'    => '40095',
		'photo'    => home_url( '/wp-content/uploads/2021/04/toluca-markers-minions.png' ),
		'media'    => '',
		'greeting' => "Hi! I'm Toluca's assistant. Ask me anything about the subscription and I'll help you figure out which path and plan fits your classroom.",
		'teaser'   => 'Questions about the subscription? Ask my assistant!',
		'per_ip'   => 25,
		'per_day'  => 400,
		'faq'      => 'Discounts: There are no discounts on the subscription, including for teachers who already bought some of these resources on TPT. Say no kindly: the subscription already costs far less than buying each resource on its own, and it adds things they don\'t have yet (every resource for their grade in one place, updates as editions change, new resources as they\'re added, and the Teacher Tools: Weekly Planner, Center Builder and Classroom Display). If they want to save, the annual plan costs less than paying monthly for a full year, and they can start with the 3 day free trial to see if it\'s worth it for them. Don\'t send discount questions to Toluca.
Annual plan timing: the annual plan lasts 12 months from the day you sign up. It isn\'t tied to the school year or the calendar year. It renews on that same date each year unless you cancel before then from your account page.
Weekly Planner: you pick your unit, the week of the unit (Week 1, 2 or 3) and your edition, and it fills that week with resources from your library. It doesn\'t know which lesson day you\'re on by itself, so you choose the week and can drag tiles around to match where your class is.
6th grade: the subscription covers grades 1 to 5, but 6th grade resources are in the shop to buy one at a time. When they ask for a 6th grade resource, recommend the matching shop product.
Login help: reset your password here: https://markersandminions.com/shop/my-account/lost-password/ (use the email you signed up with). If that doesn\'t work, message Toluca at https://markersandminions.com/contact/.',
	);
	$o = is_array( $o ) ? array_merge( $d, $o ) : $d;
	return isset( $o[ $k ] ) ? $o[ $k ] : '';
}

function mmmd_bot_on_this_page() {
	if ( 'yes' !== mmmd_bot_opt( 'on' ) || is_admin() ) {
		return false;
	}
	$ids = array_filter( array_map( 'intval', explode( ',', (string) mmmd_bot_opt( 'pages' ) ) ) );
	return $ids && is_page( $ids );
}

/** What the assistant knows: the sales page text plus the live limits. */
function mmmd_bot_knowledge() {
	$k = get_transient( 'mmmd_bot_kb' );
	if ( is_string( $k ) && '' !== $k ) {
		return $k;
	}
	$parts = array();
	foreach ( array_filter( array_map( 'intval', explode( ',', (string) mmmd_bot_opt( 'pages' ) ) ) ) as $pid ) {
		$html = (string) get_post_field( 'post_content', $pid );
		$html = preg_replace( '#<(style|script)[^>]*>.*?</\1>#is', ' ', $html );
		$html = preg_replace( '#<(h[1-6]|li|p|summary|div|br)[^>]*>#i', "\n", $html );
		$text = html_entity_decode( wp_strip_all_tags( $html ), ENT_QUOTES );
		$text = preg_replace( "/[ \t]+/", ' ', $text );
		$text = preg_replace( "/\n\s*\n+/", "\n", $text );
		$parts[] = trim( $text );
	}
	$parts[] = 'Current limits: up to ' . (int) mmmd_get( 'daily_cap' ) . ' files a day for every subscriber; monthly plans up to ' . (int) mmmd_get( 'monthly_cap' ) . ' files in any 30 days; Benchmark Complete monthly opens ' . (int) mmmd_get( 'monthly_units' ) . ' new units every 30 days; ELA Essentials monthly has every unit open; annual plans open every unit right away. Downloading the same file again is free.';
	$parts[] = 'Pages: the subscription page is ' . get_permalink( 40095 ) . ' (teachers tap their grade at the top of the page, choose Annual or Monthly, then use the join button under Benchmark Complete or ELA Essentials). Contact Toluca: ' . home_url( '/contact/' ) . '. Shop: ' . wc_get_page_permalink( 'shop' ) . '.';
	$parts[] = "Toluca's answers to common questions (use these):\n" . (string) mmmd_bot_opt( 'faq' );
	$k = implode( "\n\n", $parts );
	set_transient( 'mmmd_bot_kb', $k, HOUR_IN_SECONDS );
	return $k;
}
add_action( 'save_post_page', function () {
	delete_transient( 'mmmd_bot_kb' );
} );

function mmmd_bot_ip() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	return md5( $ip . wp_salt() );
}

add_action( 'wp_ajax_mmmd_bot', 'mmmd_bot_ajax' );
add_action( 'wp_ajax_nopriv_mmmd_bot', 'mmmd_bot_ajax' );
function mmmd_bot_ajax() {
	// No nonce check: this is a public question box and pages may be cached for days. The daily caps below protect it.
	$sorry = 'Sorry, I can\'t answer right now. You can send Toluca a message here: ' . home_url( '/contact/' );
	if ( 'yes' !== mmmd_bot_opt( 'on' ) || ! trim( (string) mmmd_get( 'ai_key' ) ) || get_option( 'mmmd_ai_key_dead' ) === md5( trim( (string) mmmd_get( 'ai_key' ) ) ) ) {
		wp_send_json_success( array( 'reply' => $sorry ) );
	}
	// Keep costs predictable: a cap per visitor and a cap for the whole site, per day.
	$day   = gmdate( 'Ymd' );
	$ipkey = 'mmmd_bot_ip_' . $day . '_' . mmmd_bot_ip();
	$used  = (int) get_transient( $ipkey );
	$all   = (int) get_option( 'mmmd_bot_day_' . $day, 0 );
	if ( $used >= (int) mmmd_bot_opt( 'per_ip' ) || $all >= (int) mmmd_bot_opt( 'per_day' ) ) {
		wp_send_json_success( array( 'reply' => 'I\'ve answered a lot of questions today! For anything else, send Toluca a message here and she\'ll get back to you: ' . home_url( '/contact/' ) ) );
	}
	$hist = json_decode( wp_unslash( isset( $_POST['history'] ) ? $_POST['history'] : '[]' ), true ); // phpcs:ignore
	$msgs = array();
	if ( is_array( $hist ) ) {
		foreach ( array_slice( $hist, -10 ) as $h ) {
			if ( ! is_array( $h ) || empty( $h['t'] ) ) {
				continue;
			}
			$role = ( isset( $h['r'] ) && 'a' === $h['r'] ) ? 'assistant' : 'user';
			$text = mb_substr( sanitize_textarea_field( (string) $h['t'] ), 0, 800 );
			if ( $msgs && end( $msgs )['role'] === $role ) {
				$msgs[ count( $msgs ) - 1 ]['content'] .= "\n" . $text;
			} else {
				$msgs[] = array( 'role' => $role, 'content' => $text );
			}
		}
	}
	while ( $msgs && 'user' !== $msgs[0]['role'] ) {
		array_shift( $msgs );
	}
	if ( ! $msgs || 'user' !== end( $msgs )['role'] ) {
		wp_send_json_error( 'Please type a question.' );
	}
	$question = end( $msgs )['content'];
	// Shop products that might be what they're asking for (the model picks which to show).
	$cands = mmmd_bot_products( $question );
	$plist = '';
	foreach ( $cands as $c ) {
		$cp     = wc_get_product( $c[1] );
		$plist .= $c[1] . ' | ' . $c[2] . ' | ' . ( $cp && (float) $cp->get_price() > 0 ? '$' . $cp->get_price() : 'free' ) . ' | ' . get_permalink( $c[1] ) . "\n";
	}

	$system = "You are the friendly assistant for Toluca Rivers of Markers and Minions, a former classroom teacher who makes ELA resources for elementary teachers. You answer questions from teachers on the sales page for her grade level resource subscription.\n\n"
		. "How to answer:\n"
		. "- Only use the facts in the INFORMATION below. Never guess or invent prices, features, resources, policies or dates. If the answer is not in the information, say you're not sure and invite them to message Toluca at " . home_url( '/contact/' ) . ".\n"
		. "- You are Toluca's assistant, not Toluca. Don't claim to be her, and if someone asks, say you're an AI assistant on her site.\n"
		. "- Call it the subscription, never a membership. The Thinking Space is a different thing (her membership community).\n"
		. "- Keep answers short: 2 to 4 sentences, plain words, warm and teacher to teacher. A short list is fine when comparing options.\n"
		. "- Never use hyphens or em dashes in your writing. Write 'full year', 'grade level', 'unit by unit' and so on without hyphens.\n"
		. "- Help them choose: Benchmark Complete if they teach Benchmark Advance, ELA Essentials if they don't. Annual if they want everything on day one or are staying the year; monthly to try it out.\n"
		. "- When they seem ready, tell them to tap their grade at the top of this page and use the join button under their plan.\n"
		. "- For order problems, refunds, billing, logins or anything about a specific account, send them to " . home_url( '/contact/' ) . ".\n"
		. "- IMPORTANT: if they ask for a specific resource or product line and SHOP PRODUCTS below lists a match, you must recommend it by name and add the [products: ...] line, even for 6th grade or anything outside the subscription.\n"
		. "- If they ask for a specific resource or product line, check SHOP PRODUCTS below and recommend the best match by name. Say whether it comes with the subscription for their grade or is something they can buy in the shop (the subscription covers grades 1 to 5 only). Then end your reply with one line exactly like [products: 123, 456] using up to 3 ids from that list. When a matching product is in that list, say confidently that it's available (don't say you're not sure, and don't send them to Toluca for it). Only add that line when you are recommending specific products, and never invent products.\n"
		. "- For discounts, use Toluca's answer below: kindly say there aren't any, and don't send them to Toluca for it.\n"
		. "- Plain text only. No markdown headings, bold or tables. You may include a full URL from the information when it helps.\n\n"
		. "INFORMATION:\n" . mmmd_bot_knowledge()
		. ( $plist ? "\n\nSHOP PRODUCTS THAT MAY MATCH THIS QUESTION (id | title | price | link):\n" . $plist : '' );

	$resp = wp_remote_post(
		'https://api.anthropic.com/v1/messages',
		array(
			'timeout' => 45,
			'headers' => array(
				'x-api-key'         => trim( (string) mmmd_get( 'ai_key' ) ),
				'anthropic-version' => '2023-06-01',
				'content-type'      => 'application/json',
			),
			'body'    => wp_json_encode(
				array(
					'model'      => trim( (string) mmmd_get( 'ai_model' ) ),
					'max_tokens' => 450,
					'system'     => $system,
					'messages'   => $msgs,
				)
			),
		)
	);
	if ( is_wp_error( $resp ) ) {
		wp_send_json_success( array( 'reply' => $sorry ) );
	}
	$code = (int) wp_remote_retrieve_response_code( $resp );
	$body = json_decode( wp_remote_retrieve_body( $resp ), true );
	if ( 401 === $code || 403 === $code ) {
		update_option( 'mmmd_ai_key_dead', md5( trim( (string) mmmd_get( 'ai_key' ) ) ), false );
	}
	if ( 200 !== $code || empty( $body['content'][0]['text'] ) ) {
		wp_send_json_success( array( 'reply' => $sorry ) );
	}
	$reply = trim( (string) $body['content'][0]['text'] );
	$reply = str_replace( array( '—', '–' ), ', ', $reply );
	$cards = array();
	if ( preg_match( '/\[\s*products?\s*:\s*([0-9,\s]+)\]/i', $reply, $pm ) ) {
		$reply = trim( str_replace( $pm[0], '', $reply ) );
		$ok    = wp_list_pluck( $cands, 1 );
		foreach ( array_slice( array_filter( array_map( 'intval', explode( ',', $pm[1] ) ) ), 0, 3 ) as $pid ) {
			if ( in_array( $pid, $ok, true ) && ( $card = mmmd_bot_card( $pid ) ) ) { // phpcs:ignore
				$cards[] = $card;
			}
		}
	}

	set_transient( $ipkey, $used + 1, DAY_IN_SECONDS );
	update_option( 'mmmd_bot_day_' . $day, $all + 1, false );
	$log = get_option( 'mmmd_bot_log', array() );
	$log = is_array( $log ) ? $log : array();
	array_unshift( $log, array( 't' => time(), 'q' => mb_substr( $question, 0, 600 ), 'a' => mb_substr( $reply, 0, 1200 ), 'v' => substr( mmmd_bot_ip(), 0, 8 ) ) );
	update_option( 'mmmd_bot_log', array_slice( $log, 0, 300 ), false );

	wp_send_json_success( array( 'reply' => $reply, 'products' => $cards ) );
}
/* ---------- Matching shop products to a question ---------- */

/** Every published product: id, lowercase title plus category names. Cached for 12 hours. */
function mmmd_bot_index() {
	$idx = get_transient( 'mmmd_bot_idx' );
	if ( is_array( $idx ) ) {
		return $idx;
	}
	global $wpdb;
	$rows = $wpdb->get_results( "SELECT ID, post_title FROM {$wpdb->posts} WHERE post_type = 'product' AND post_status = 'publish'" ); // phpcs:ignore
	$ids  = wp_list_pluck( $rows, 'ID' );
	$cats = array();
	if ( $ids ) {
		foreach ( wp_get_object_terms( $ids, 'product_cat', array( 'fields' => 'all_with_object_id' ) ) as $t ) {
			$cats[ $t->object_id ][] = $t->name;
		}
	}
	$idx = array();
	foreach ( $rows as $r ) {
		$title = html_entity_decode( $r->post_title, ENT_QUOTES );
		$idx[] = array( (int) $r->ID, $title, strtolower( $title . ' | ' . implode( ' | ', isset( $cats[ $r->ID ] ) ? $cats[ $r->ID ] : array() ) ) );
	}
	set_transient( 'mmmd_bot_idx', $idx, 12 * HOUR_IN_SECONDS );
	return $idx;
}
add_action( 'save_post_product', function () {
	delete_transient( 'mmmd_bot_idx' );
} );

/** Grade asked about: 0 for Kindergarten, 1 to 6, or null. */
function mmmd_bot_grade( $q ) {
	$q = strtolower( $q );
	if ( preg_match( '/\b(kindergarten|kinder|tk)\b/', $q ) ) {
		return 0;
	}
	$ord = array( 1 => 'first', 2 => 'second', 3 => 'third', 4 => 'fourth', 5 => 'fifth', 6 => 'sixth' );
	foreach ( $ord as $n => $w ) {
		if ( preg_match( '/\b(' . $w . '\s+grade|' . $n . '(st|nd|rd|th)|grade\s*' . $n . ')\b/', $q ) ) {
			return $n;
		}
	}
	return null;
}

function mmmd_bot_grade_words( $n ) {
	if ( 0 === $n ) {
		return array( 'kindergarten' );
	}
	$ord = array( 1 => 'first', 2 => 'second', 3 => 'third', 4 => 'fourth', 5 => 'fifth', 6 => 'sixth' );
	$suf = array( 1 => 'st', 2 => 'nd', 3 => 'rd' );
	return array( $ord[ $n ] . ' grade', $n . ( isset( $suf[ $n ] ) ? $suf[ $n ] : 'th' ) . ' grade', 'grade ' . $n );
}

/** Up to 8 products that might be what the teacher is asking for. */
function mmmd_bot_products( $q ) {
	$lq    = strtolower( $q );
	$lq    = str_replace( array( 'pamphlets', 'pamphlet' ), 'pamphlets spelling vocabulary grammar', $lq );
	$lq    = preg_replace( '/\bcrcs?\b/', 'close reading companions', $lq );
	$lq    = preg_replace( '/\bww\b/', 'word work', $lq );
	$stop  = array( 'need', 'want', 'looking', 'find', 'have', 'does', 'with', 'that', 'this', 'what', 'where', 'which', 'your', 'from', 'there', 'they', 'them', 'their', 'about', 'would', 'could', 'should', 'like', 'just', 'also', 'into', 'some', 'many', 'more', 'most', 'when', 'will', 'been', 'were', 'than', 'then', 'only', 'each', 'very', 'much', 'please', 'thanks', 'thank', 'hello', 'grade', 'grades', 'first', 'second', 'third', 'fourth', 'fifth', 'sixth', 'kindergarten', 'benchmark', 'advance', 'subscription', 'subscribe', 'resource', 'resources', 'cover', 'covers', 'include', 'included', 'includes', 'available', 'teach', 'teacher', 'class', 'students', 'year', 'school', 'help', 'anything', 'something', 'know', 'think', 'buy', 'purchase', 'purchased', 'price', 'cost', 'download', 'downloads', 'get', 'got', 'make', 'made', 'used', 'using', 'good' );
	$words = array();
	foreach ( preg_split( '/[^a-z0-9]+/', $lq ) as $w ) {
		if ( strlen( $w ) < 4 || in_array( $w, $stop, true ) || preg_match( '/^\d/', $w ) ) {
			continue;
		}
		$words[] = ( strlen( $w ) > 4 && 's' === substr( $w, -1 ) ) ? substr( $w, 0, -1 ) : $w;
	}
	$words = array_unique( $words );
	if ( ! $words ) {
		return array();
	}
	$grade  = mmmd_bot_grade( $q );
	$gwords = null === $grade ? array() : mmmd_bot_grade_words( $grade );
	$scored = array();
	foreach ( mmmd_bot_index() as $p ) {
		$hits = 0;
		foreach ( $words as $w ) {
			if ( false !== strpos( $p[2], $w ) ) {
				$hits++;
			}
		}
		if ( ! $hits ) {
			continue;
		}
		$score = $hits;
		if ( $gwords ) {
			$gm = false;
			foreach ( $gwords as $gw ) {
				if ( false !== strpos( $p[2], $gw ) ) {
					$gm = true;
					break;
				}
			}
			if ( ! $gm ) {
				continue;
			}
			$score += 2;
		}
		if ( false !== stripos( $p[1], 'bundle' ) && false === strpos( $lq, 'bundle' ) ) {
			$score -= 0.5;
		}
		$scored[] = array( $score, $p[0], $p[1] );
	}
	usort( $scored, function ( $a, $b ) {
		return $b[0] <=> $a[0] ?: strlen( $a[2] ) - strlen( $b[2] );
	} );
	return array_slice( $scored, 0, 8 );
}

function mmmd_bot_card( $id ) {
	$p = wc_get_product( $id );
	if ( ! $p || 'publish' !== $p->get_status() ) {
		return null;
	}
	$img = wp_get_attachment_image_url( $p->get_image_id(), 'woocommerce_thumbnail' );
	return array(
		'title' => html_entity_decode( $p->get_name(), ENT_QUOTES ),
		'price' => (float) $p->get_price() > 0 ? '$' . number_format( (float) $p->get_price(), 2 ) : 'Free',
		'url'   => get_permalink( $id ),
		'img'   => $img ? $img : '',
	);
}

/* ---------- The bubble ---------- */
add_action( 'wp_footer', function () {
	if ( ! mmmd_bot_on_this_page() ) {
		return;
	}
	$photo = (string) mmmd_bot_opt( 'photo' );
	$media = (string) mmmd_bot_opt( 'media' );
	$is_vid = (bool) preg_match( '/\.(mp4|webm|mov)(\?|$)/i', $media );
	$cfg = array(
		'ajax'     => admin_url( 'admin-ajax.php' ),
		'nonce'    => wp_create_nonce( 'mmmd_bot' ),
		'greeting' => (string) mmmd_bot_opt( 'greeting' ),
		'teaser'   => (string) mmmd_bot_opt( 'teaser' ),
		'chips'    => array( 'Which path is right for me?', 'Monthly or annual?', 'Do I need Benchmark Advance?', 'How do downloads work?' ),
	);
	?>
	<style>
	#mmb{position:fixed;right:18px;bottom:18px;z-index:99990;font-family:inherit;color:#1f2a2a}
	#mmb *{box-sizing:border-box}
	#mmb .av{width:78px;height:78px;border-radius:50%;border:3px solid #fff;box-shadow:0 8px 24px rgba(0,0,0,.18);cursor:pointer;overflow:hidden;position:relative;background:#eaf7f7;padding:0;display:block}
	#mmb .av img,#mmb .av video{width:100%;height:100%;object-fit:cover;display:block}
	#mmb .av .dot{position:absolute;right:4px;bottom:4px;width:16px;height:16px;border-radius:50%;background:#2a9d8f;border:2px solid #fff}
	#mmb .tz{position:absolute;right:88px;bottom:16px;width:220px;background:#fff;border-radius:14px 14px 4px 14px;padding:12px 30px 12px 14px;box-shadow:0 8px 24px rgba(0,0,0,.15);font-size:15px;line-height:1.35;cursor:pointer;opacity:0;transform:translateY(6px);transition:all .3s;pointer-events:none}
	#mmb .tz.on{opacity:1;transform:none;pointer-events:auto}
	#mmb .tz b{display:block;color:#1d6f6f;margin-bottom:2px}
	#mmb .tz .x{position:absolute;top:4px;right:8px;border:0;background:none;font-size:18px;color:#999;cursor:pointer;padding:2px}
	#mmb .pn{position:absolute;right:0;bottom:92px;width:370px;max-width:calc(100vw - 24px);height:540px;max-height:calc(100vh - 130px);background:#fff;border-radius:18px;box-shadow:0 14px 40px rgba(0,0,0,.22);display:none;flex-direction:column;overflow:hidden}
	#mmb.open .pn{display:flex}
	#mmb.open .tz{display:none}
	#mmb .hd{display:flex;align-items:center;gap:10px;padding:12px 14px;background:linear-gradient(135deg,#1d6f6f,#2a9d8f);color:#fff}
	#mmb .hd img{width:42px;height:42px;border-radius:50%;object-fit:cover;border:2px solid #fff}
	#mmb .hd b{display:block;font-size:16px}
	#mmb .hd span{font-size:12px;opacity:.9}
	#mmb .hd .cl{margin-left:auto;border:0;background:rgba(255,255,255,.2);color:#fff;width:30px;height:30px;border-radius:50%;font-size:18px;cursor:pointer}
	#mmb .md{padding:10px 14px 0}
	#mmb .md video{width:100%;max-height:240px;border-radius:12px;background:#000;display:block}
	#mmb .md audio{width:100%}
	#mmb .ms{flex:1;overflow-y:auto;padding:12px 14px;display:flex;flex-direction:column;gap:8px}
	#mmb .m{max-width:86%;padding:9px 12px;border-radius:14px;font-size:15px;line-height:1.45;white-space:pre-wrap;word-wrap:break-word}
	#mmb .m.a{background:#f1f7f7;align-self:flex-start;border-bottom-left-radius:4px}
	#mmb .m.u{background:#1d6f6f;color:#fff;align-self:flex-end;border-bottom-right-radius:4px}
	#mmb .m a{color:inherit;text-decoration:underline}
	#mmb .m.t{color:#7a8a8a;font-style:italic}
	#mmb .cp{display:flex;flex-wrap:wrap;gap:6px;padding:0 14px 8px}
	#mmb .cp button{border:1px solid #bcd6d3;background:#fff;color:#1d6f6f;border-radius:999px;padding:6px 11px;font-size:13px;cursor:pointer;font-family:inherit}
	#mmb .fm{display:flex;gap:8px;padding:10px 12px;border-top:1px solid #eef2f2}
	#mmb .fm textarea{flex:1;resize:none;border:1px solid #cfe0de;border-radius:12px;padding:9px 11px;font:inherit;font-size:15px;height:42px;max-height:100px}
	#mmb .fm button{border:0;background:#e48aa3;color:#fff;border-radius:12px;padding:0 14px;font-weight:700;cursor:pointer;font-family:inherit}
	#mmb .pcs{display:flex;flex-direction:column;gap:6px;align-self:stretch}
	#mmb .pc{display:flex;gap:10px;align-items:center;border:1px solid #d8e8e6;border-radius:12px;padding:8px;text-decoration:none;color:#1f2a2a;background:#fff}
	#mmb .pc:hover{border-color:#2a9d8f}
	#mmb .pc img{width:54px;height:54px;object-fit:cover;border-radius:8px;flex:none}
	#mmb .pc b{display:block;font-size:13.5px;line-height:1.3;font-weight:600}
	#mmb .pc em{font-style:normal;color:#1d6f6f;font-size:13px;font-weight:700}
	#mmb .ft{font-size:11px;color:#8a9a9a;text-align:center;padding:0 10px 8px}
	@media (max-width:520px){#mmb{right:12px;bottom:12px}#mmb .av{width:64px;height:64px}#mmb .tz{right:74px;width:190px;font-size:14px}#mmb .pn{position:fixed;right:8px;left:8px;bottom:84px;width:auto;height:auto;top:70px;max-height:none}}
	@media (prefers-reduced-motion:reduce){#mmb .tz{transition:none}}
	</style>
	<div id="mmb" aria-live="polite">
		<div class="tz" role="button" tabindex="0"><button class="x" type="button" aria-label="Close">&times;</button><b>Hi, I'm Toluca!</b><span class="tzt"></span></div>
		<button class="av" type="button" aria-label="Ask a question about the subscription">
			<?php if ( $is_vid ) : ?>
				<video src="<?php echo esc_url( $media ); ?>" muted autoplay loop playsinline poster="<?php echo esc_url( $photo ); ?>"></video>
			<?php else : ?>
				<img src="<?php echo esc_url( $photo ); ?>" alt="Toluca">
			<?php endif; ?>
			<span class="dot"></span>
		</button>
		<div class="pn" role="dialog" aria-label="Ask about the subscription">
			<div class="hd"><img src="<?php echo esc_url( $photo ); ?>" alt=""><div><b>Ask Toluca's assistant</b><span>AI answers about the subscription</span></div><button class="cl" type="button" aria-label="Close">&times;</button></div>
			<?php if ( $media ) : ?>
				<div class="md"><?php if ( $is_vid ) : ?><video src="<?php echo esc_url( $media ); ?>" controls playsinline preload="metadata" poster="<?php echo esc_url( $photo ); ?>"></video><?php else : ?><audio src="<?php echo esc_url( $media ); ?>" controls preload="none"></audio><?php endif; ?></div>
			<?php endif; ?>
			<div class="ms"></div>
			<div class="cp"></div>
			<form class="fm"><textarea rows="1" placeholder="Type your question..." aria-label="Your question"></textarea><button type="submit">Send</button></form>
			<div class="ft">AI assistant. For anything about your account, <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">message Toluca</a>.</div>
		</div>
	</div>
	<script>
	(function(){
		var C=<?php echo wp_json_encode( $cfg ); ?>,R=document.getElementById('mmb');if(!R)return;
		var q=function(s){return R.querySelector(s)},ms=q('.ms'),ta=q('textarea'),tz=q('.tz'),H=[],busy=false;
		q('.tzt').textContent=C.teaser;
		function esc(s){return s.replace(/[&<>"]/g,function(c){return{'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]})}
		function link(s){return esc(s).replace(/(https?:\/\/[^\s<]+[^\s<.,;:!?)])/g,'<a href="$1" target="_blank" rel="noopener">$1</a>')}
		function add(r,t){var d=document.createElement('div');d.className='m '+r;d.innerHTML=link(t);ms.appendChild(d);ms.scrollTop=ms.scrollHeight;return d}
		function chips(){var cp=q('.cp');cp.innerHTML='';if(H.length)return;C.chips.forEach(function(c){var b=document.createElement('button');b.type='button';b.textContent=c;b.onclick=function(){send(c)};cp.appendChild(b)})}
		function open(){R.classList.add('open');tz.classList.remove('on');try{sessionStorage.setItem('mmb_seen','1')}catch(e){}if(!ms.children.length){add('a',C.greeting);chips()}setTimeout(function(){ta.focus()},50);var v=q('.av video');if(v)v.pause()}
		function close(){R.classList.remove('open');var v=q('.md video');if(v)v.pause();var a=q('.md audio');if(a)a.pause()}
		q('.av').onclick=function(){R.classList.contains('open')?close():open()};
		q('.cl').onclick=close;tz.onclick=function(e){if(e.target.classList.contains('x')){tz.classList.remove('on');try{sessionStorage.setItem('mmb_seen','1')}catch(x){}e.stopPropagation();return}open()};
		var seen=false;try{seen=!!sessionStorage.getItem('mmb_seen')}catch(e){}
		if(!seen)setTimeout(function(){if(!R.classList.contains('open'))tz.classList.add('on')},4000);
		function send(t){t=(t||'').trim();if(!t||busy)return;busy=true;q('.cp').innerHTML='';add('u',t);H.push({r:'u',t:t});ta.value='';var w=add('a t','Typing...');
			var f=new FormData();f.append('action','mmmd_bot');f.append('nonce',C.nonce);f.append('history',JSON.stringify(H));
			fetch(C.ajax,{method:'POST',body:f,credentials:'same-origin'}).then(function(r){return r.json()}).then(function(j){var a=(j&&j.data&&(j.data.reply||j.data))||'Sorry, something went wrong. Please try again.';if(typeof a!=='string')a='Sorry, something went wrong. Please try again.';w.className='m a';w.innerHTML=link(a);H.push({r:'a',t:a});var P=j&&j.data&&j.data.products;if(P&&P.length){var c=document.createElement('div');c.className='pcs';P.forEach(function(p){var e=document.createElement('a');e.className='pc';e.href=p.url;e.target='_blank';e.rel='noopener';e.innerHTML=(p.img?'<img src="'+esc(p.img)+'" alt="">':'')+'<span><b>'+esc(p.title)+'</b><em>'+esc(p.price)+' &middot; View</em></span>';c.appendChild(e)});ms.appendChild(c)}}).catch(function(){w.className='m a';w.textContent='Sorry, I could not connect. Please try again.'}).then(function(){busy=false;ms.scrollTop=ms.scrollHeight})}
		q('.fm').onsubmit=function(e){e.preventDefault();send(ta.value)};
		ta.addEventListener('keydown',function(e){if(e.key==='Enter'&&!e.shiftKey){e.preventDefault();send(ta.value)}});
	})();
	</script>
	<?php
} );

/* ---------- Admin: WooCommerce > Ask Toluca ---------- */
add_action( 'admin_menu', function () {
	add_submenu_page( 'woocommerce', 'Ask Toluca', 'Ask Toluca', 'manage_woocommerce', 'mmmd-askbot', 'mmmd_bot_admin' );
} );
function mmmd_bot_admin() {
	if ( ! current_user_can( 'manage_woocommerce' ) ) {
		return;
	}
	if ( isset( $_POST['mmmd_bot_save'] ) && check_admin_referer( 'mmmd_bot_save' ) ) {
		$in = isset( $_POST['mmmd_bot'] ) ? wp_unslash( $_POST['mmmd_bot'] ) : array(); // phpcs:ignore
		update_option(
			'mmmd_bot',
			array(
				'on'       => empty( $in['on'] ) ? 'no' : 'yes',
				'pages'    => preg_replace( '/[^0-9,]/', '', (string) $in['pages'] ),
				'photo'    => esc_url_raw( (string) $in['photo'] ),
				'media'    => esc_url_raw( (string) $in['media'] ),
				'greeting' => sanitize_textarea_field( (string) $in['greeting'] ),
				'teaser'   => sanitize_text_field( (string) $in['teaser'] ),
				'per_ip'   => max( 1, (int) $in['per_ip'] ),
				'per_day'  => max( 1, (int) $in['per_day'] ),
				'faq'      => sanitize_textarea_field( (string) $in['faq'] ),
			)
		);
		delete_transient( 'mmmd_bot_kb' );
		echo '<div class="notice notice-success"><p>Saved.</p></div>';
	}
	wp_enqueue_media();
	$log = get_option( 'mmmd_bot_log', array() );
	$log = is_array( $log ) ? $log : array();
	$today = (int) get_option( 'mmmd_bot_day_' . gmdate( 'Ymd' ), 0 );
	?>
	<div class="wrap">
		<h1>Ask Toluca chat</h1>
		<p>The chat bubble on your subscription page. It answers from the words on that page, so when you change the page, its answers change too. Questions asked today: <strong><?php echo (int) $today; ?></strong></p>
		<form method="post">
			<?php wp_nonce_field( 'mmmd_bot_save' ); ?>
			<table class="form-table">
				<tr><th>Show the chat</th><td><label><input type="checkbox" name="mmmd_bot[on]" value="yes" <?php checked( 'yes', mmmd_bot_opt( 'on' ) ); ?>> On</label></td></tr>
				<tr><th>Your photo</th><td><input class="regular-text" id="mmb-photo" name="mmmd_bot[photo]" value="<?php echo esc_attr( mmmd_bot_opt( 'photo' ) ); ?>"> <button type="button" class="button mmb-pick" data-for="mmb-photo" data-type="image">Choose from Media Library</button></td></tr>
				<tr><th>Your recording</th><td><input class="regular-text" id="mmb-media" name="mmmd_bot[media]" value="<?php echo esc_attr( mmmd_bot_opt( 'media' ) ); ?>"> <button type="button" class="button mmb-pick" data-for="mmb-media" data-type="">Choose from Media Library</button><p class="description">A short video (.mp4 or .mov) or audio clip (.mp3 or .m4a). A video plays silently in the bubble and with sound when the chat opens. Leave blank to show just your photo.</p></td></tr>
				<tr><th>Bubble message</th><td><input class="regular-text" name="mmmd_bot[teaser]" value="<?php echo esc_attr( mmmd_bot_opt( 'teaser' ) ); ?>"></td></tr>
				<tr><th>First message in the chat</th><td><textarea class="large-text" rows="3" name="mmmd_bot[greeting]"><?php echo esc_textarea( mmmd_bot_opt( 'greeting' ) ); ?></textarea></td></tr>
				<tr><th>Show on page IDs</th><td><input class="regular-text" name="mmmd_bot[pages]" value="<?php echo esc_attr( mmmd_bot_opt( 'pages' ) ); ?>"><p class="description">Separate with commas. 40095 is the subscription page.</p></td></tr>
				<tr><th>Your answers to common questions</th><td><textarea class="large-text" rows="10" name="mmmd_bot[faq]"><?php echo esc_textarea( mmmd_bot_opt( 'faq' ) ); ?></textarea><p class="description">The assistant uses these on top of your subscription page. One topic per line. Add or change answers anytime.</p></td></tr>
				<tr><th>Limits</th><td><input type="number" min="1" name="mmmd_bot[per_ip]" value="<?php echo (int) mmmd_bot_opt( 'per_ip' ); ?>" style="width:80px"> questions per visitor a day, <input type="number" min="1" name="mmmd_bot[per_day]" value="<?php echo (int) mmmd_bot_opt( 'per_day' ); ?>" style="width:80px"> questions for the whole site a day</td></tr>
			</table>
			<p><button class="button button-primary" name="mmmd_bot_save" value="1">Save</button></p>
		</form>
		<h2>What teachers are asking</h2>
		<?php if ( ! $log ) : ?>
			<p>No questions yet.</p>
		<?php else : ?>
			<table class="widefat striped"><thead><tr><th style="width:130px">When</th><th>Question</th><th>Answer</th></tr></thead><tbody>
			<?php foreach ( array_slice( $log, 0, 150 ) as $r ) : ?>
				<tr><td><?php echo esc_html( wp_date( 'M j, g:i a', (int) $r['t'] ) ); ?></td><td><?php echo esc_html( $r['q'] ); ?></td><td style="color:#555"><?php echo esc_html( $r['a'] ); ?></td></tr>
			<?php endforeach; ?>
			</tbody></table>
		<?php endif; ?>
	</div>
	<script>
	jQuery(function($){$('.mmb-pick').on('click',function(e){e.preventDefault();var t=$(this).data('for'),ty=$(this).data('type');var f=wp.media({title:'Choose a file',multiple:false,library:ty?{type:ty}:{}});f.on('select',function(){$('#'+t).val(f.state().get('selection').first().toJSON().url)});f.open()})});
	</script>
	<?php
}
