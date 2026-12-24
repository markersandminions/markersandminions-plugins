<?php
/**
 * Weekly Planner for subscribers: [mmmd_planner]
 *
 * Teachers drag subject tiles (Reading, Small Groups, Math, their own) into each
 * day, fill them from their library, get ideas from the catalog, and print or
 * export the week. Plans live only in the teacher's own browser (plus the files
 * they export), so nothing is stored on the site and nothing is lost if the
 * planner is ever turned off.
 *
 * "Plan my week" (optional) drafts the week with AI. It only shows when an AI
 * key is saved in WooCommerce > Subscriber Downloads.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Subject each product category belongs to, and the days it fills by default (1 = Monday). Empty days = ideas only. */
function mmmd_planner_rules() {
	return apply_filters(
		'mmmd_planner_rules',
		array(
			// Reading (whole group).
			2845 => array( 'reading', array( 1, 2, 3, 4, 5 ) ), // Teaching Slides.
			103  => array( 'reading', array( 1, 2, 3, 4, 5 ) ), // Close Reading Companions.
			77   => array( 'reading', array( 1 ) ),             // Focus Wall Posters.
			75   => array( 'reading', array( 2, 4 ) ),          // Text-Dependent Questions.
			2805 => array( 'reading', array() ),                // Read-Aloud Companion Packs.
			// Small groups.
			2730 => array( 'small', array( 1, 3 ) ),            // Comprehension Passages + Questions.
			2736 => array( 'small', array( 2, 4 ) ),            // Targeted Phonics Booklets.
			202  => array( 'small', array( 2, 4 ) ),            // High-Frequency Word Practice.
			2710 => array( 'small', array() ),                  // Reading Response Notebooks.
			2654 => array( 'small', array( 5 ) ),               // Apply It! Comprehension Questions.
			2748 => array( 'small', array() ),                  // Diagnostic Reading Assessments.
			// Word work.
			74   => array( 'word', array( 1, 2, 3, 4, 5 ) ),    // Word Work Pamphlets.
			2830 => array( 'word', array( 1, 2, 3, 4, 5 ) ),    // Word of the Day.
			793  => array( 'word', array( 2, 4 ) ),             // Hands-On Word Work.
			2879 => array( 'word', array( 1, 3 ) ),             // Morpheme Workshop.
			2659 => array( 'word', array( 3 ) ),                // Digital Word Work.
			254  => array( 'word', array( 5 ) ),                // Spelling Assessments.
			// Writing.
			73   => array( 'writing', array( 1, 2, 3, 4, 5 ) ), // Writing Companions.
			139  => array( 'writing', array() ),                // Mentor Text Writing Prompts.
			2871 => array( 'writing', array() ),                // Writing Rubrics + Publishing Pages.
			// Math.
			2278 => array( 'math', array() ),                   // Interactive Math Practice.
			2676 => array( 'math', array() ),                   // Diagnostic Math Assessments.
			2702 => array( 'math', array() ),                   // Math.
			// Science and social studies projects.
			2716 => array( 'project', array() ),                // Projects + PBL.
			// Seasonal (ideas only).
			178  => array( 'season', array() ),                 // Seasonal & Community Activities.
			// Planning and families (shown above the week).
			192  => array( 'prep', array() ),                   // Planned for Me.
			2872 => array( 'prep', array() ),                   // Weekly Focus Flyers.
		)
	);
}

/** Grades this person can plan for. */
function mmmd_planner_grades( $user_id ) {
	if ( user_can( $user_id, 'manage_woocommerce' ) ) {
		return array( '1', '2', '3', '4', '5' );
	}
	$out = array();
	foreach ( mmmd_user_memberships( $user_id ) as $m ) {
		if ( 'all' === $m['grade'] ) {
			return array( '1', '2', '3', '4', '5' );
		}
		$out[] = (string) $m['grade'];
	}
	$out = array_values( array_unique( $out ) );
	sort( $out );
	return $out;
}

/** A short, friendly name for a product in the planner. */
function mmmd_planner_short_title( $title ) {
	$t = html_entity_decode( wp_strip_all_tags( $title ), ENT_QUOTES );
	$t = preg_replace( '/^Planned for Me:\s*/i', 'Planned for Me ', $t );
	$parts = array_map( 'trim', explode( '|', $t ) );
	$t     = $parts[0];
	$t     = preg_replace( '/\bBenchmark (Advance|Adelante)\b|\bBenchmark\b/i', ' ', $t );
	$t     = preg_replace( '/\b(First|Second|Third|Fourth|Fifth|Sixth|1st|2nd|3rd|4th|5th|6th) Grade\b|\bGrade [1-6]\b|\bKindergarten\b/i', ' ', $t );
	$t     = preg_replace( '/\bUnits? \d{1,2}( (to|-|through) \d{1,2})?\b/i', ' ', $t );
	$t     = trim( preg_replace( '/\s{2,}/', ' ', $t ), " -,:" );
	if ( strlen( $t ) < 4 && isset( $parts[1] ) ) {
		$t = $parts[1];
	}
	return $t;
}

/**
 * Every resource this person can use for one grade.
 * Returns array( 'units' => array( unit => list ), 'any' => list ).
 * Each entry: id, t (title), s (subject), d (default days), u (url).
 */
/**
 * Which editions a resource was made for, as edition codes. An empty list means every edition.
 * Read from the product's files first (file and folder names), then from an
 * "aligned to the ... Editions" line in the description, then the title.
 * Returns array( all codes, codes by unit ).
 */
function mmmd_planner_editions( $id, $title ) {
	// Reading a product's files is slow, so keep the answer until the product is edited.
	$stamp  = (string) get_post_field( 'post_modified_gmt', $id );
	$cached = get_post_meta( $id, '_mmmd_plan_eds', true );
	if ( is_array( $cached ) && isset( $cached['m'], $cached['r'] ) && $cached['m'] === $stamp ) {
		return $cached['r'];
	}
	$r = mmmd_planner_editions_read( $id, $title );
	if ( ! empty( $GLOBALS['mmmd_plan_full'] ) || ( time() - $GLOBALS['mmmd_plan_t0'] ) < 20 ) {
		update_post_meta( $id, '_mmmd_plan_eds', array( 'm' => $stamp, 'r' => $r ) );
	}
	return $r;
}

function mmmd_planner_editions_read( $id, $title ) {
	$by_unit = array();
	$all     = array();
	$generic = false;
	$product = function_exists( 'wc_get_product' ) ? wc_get_product( $id ) : null;
	if ( $product && ( ! empty( $GLOBALS['mmmd_plan_full'] ) || ( time() - $GLOBALS['mmmd_plan_t0'] ) < 20 ) ) {
		$res = mmmd_product_items( $product );
		foreach ( $res['items'] as $it ) {
			$codes = isset( $it['eds'] ) ? (array) $it['eds'] : array();
			if ( ! $codes ) {
				$generic = true;
				continue;
			}
			$all = array_merge( $all, $codes );
			if ( '' !== $it['unit'] ) {
				$u             = (int) $it['unit'];
				$by_unit[ $u ] = array_values( array_unique( array_merge( isset( $by_unit[ $u ] ) ? $by_unit[ $u ] : array(), $codes ) ) );
			}
		}
	}
	if ( $all && ! $generic ) {
		return array( array_values( array_unique( $all ) ), $by_unit );
	}
	// No edition in the file names: look for a line like "These slides are aligned to the 2021, 2022 and 2026 Editions".
	$text = wp_strip_all_tags( (string) get_post_field( 'post_content', $id ) . ' ' . (string) get_post_field( 'post_excerpt', $id ) );
	foreach ( preg_split( '/(?<=[.!?])\s+/', $text ) as $sent ) {
		if ( preg_match( '/\baligned (?:to|with) (?:the )?(?:20\d\d|florida|california|national)/i', $sent ) && ! preg_match( "/n't|\bnot\b|\bwon/i", $sent ) ) {
			$codes = mmmd_edition_codes( $sent );
			if ( $codes ) {
				return array( $codes, array() );
			}
		}
	}
	// Only trust the title when it names an edition (so "2026 to 2027 Teacher Planner" is not read as the 2026 Edition).
	if ( $generic || ! preg_match( '/edition|florida|national|california/i', $title ) ) {
		return array( array(), array() );
	}
	return array( mmmd_edition_codes( $title ), array() );
}

function mmmd_planner_resources( $user_id, $grade ) {
	if ( ! isset( $GLOBALS['mmmd_plan_t0'] ) ) {
		$GLOBALS['mmmd_plan_t0'] = time();
	}
	$cache_key = 'mmmd_plan_res5_' . $grade;
	$all       = empty( $GLOBALS['mmmd_plan_full'] ) ? get_transient( $cache_key ) : false;
	if ( ! is_array( $all ) ) {
		if ( empty( $GLOBALS['mmmd_plan_full'] ) ) {
			mmmd_planner_schedule_rebuild();
		}
		$ids   = get_posts(
			array(
				'post_type'      => 'product',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'meta_key'       => '_mmmd_role', // phpcs:ignore
				'meta_value'     => 'resource', // phpcs:ignore
			)
		);
		$rules = mmmd_planner_rules();
		$all   = array();
		_prime_post_caches( $ids, true, true );
		foreach ( $ids as $id ) {
			$cfg = mmmd_resource_config( $id );
			if ( ! $cfg || ( ! $cfg['evergreen'] && ! in_array( (string) $grade, $cfg['grades'], true ) ) ) {
				continue;
			}
			$title = get_the_title( $id );
			$cats  = array_map( 'intval', (array) wp_get_post_terms( $id, 'product_cat', array( 'fields' => 'ids' ) ) );
			// Bundles repeat what the single resources already give her.
			if ( array_intersect( $cats, array( 210, 2867, 2868 ) ) || preg_match( '/\bbundle\b|gift card|\bfonts?\b/i', $title ) ) {
				continue;
			}
			$subject = 'other';
			$days    = array();
			foreach ( $cats as $cat ) {
				if ( isset( $rules[ $cat ] ) ) {
					$subject = $rules[ $cat ][0];
					$days    = $rules[ $cat ][1];
					break;
				}
			}
			if ( preg_match( '/spanish|adelante/i', $title ) ) {
				$days = array(); // Spanish versions stay in + Add and ideas, but do not fill the week on their own.
			}
			$unit  = (string) get_post_meta( $id, '_mmmd_unit', true );
			$split = '' !== (string) get_post_meta( $id, '_mmmd_sub_url', true ) || $cfg['full_year'];
			list( $eds, $eds_unit ) = mmmd_planner_editions( $id, $title );
			$all[] = array(
				'id'    => $id,
				't'     => mmmd_planner_short_title( $title ),
				's'     => $subject,
				'd'     => $days,
				'u'     => get_permalink( $id ),
				'unit'  => $unit,
				'split' => $split,
				'bm'    => $cfg['bm'],
				'drop'  => $cfg['drop'],
				'e'     => $eds,
				'eu'    => $eds_unit,
			);
		}
		set_transient( $cache_key, $all, empty( $GLOBALS['mmmd_plan_full'] ) && ( time() - $GLOBALS['mmmd_plan_t0'] ) >= 20 ? HOUR_IN_SECONDS : DAY_IN_SECONDS );
	}
	$memberships = mmmd_user_memberships( $user_id );
	$owner       = user_can( $user_id, 'manage_woocommerce' );
	$complete    = $owner;
	foreach ( $memberships as $m ) {
		if ( 'complete' === ( isset( $m['tier'] ) ? $m['tier'] : 'complete' ) ) {
			$complete = true;
		}
	}
	$out = array( 'units' => array(), 'any' => array() );
	foreach ( $all as $r ) {
		if ( $r['bm'] && ! $complete ) {
			continue;
		}
		if ( ! $owner && '' !== $r['drop'] && $r['drop'] > mmmd_today() ) {
			continue;
		}
		$e = array( 'id' => $r['id'], 't' => $r['t'], 's' => $r['s'], 'd' => $r['d'], 'u' => $r['u'], 'e' => isset( $r['e'] ) ? $r['e'] : array() );
		if ( '' !== $r['unit'] ) {
			$out['units'][ (int) $r['unit'] ][] = $e;
		} elseif ( $r['split'] ) {
			for ( $u = 1; $u <= 10; $u++ ) {
				$eu = $e;
				if ( ! empty( $r['eu'][ $u ] ) ) {
					$eu['e'] = $r['eu'][ $u ]; // The editions that unit's files were made for.
				}
				$out['units'][ $u ][] = $eu;
			}
		} else {
			$out['any'][] = $e;
		}
	}
	foreach ( $out['units'] as &$list ) {
		usort( $list, function ( $a, $b ) {
			return strnatcasecmp( $a['t'], $b['t'] );
		} );
	}
	unset( $list );
	usort( $out['any'], function ( $a, $b ) {
		return strnatcasecmp( $a['t'], $b['t'] );
	} );
	return $out;
}

function mmmd_planner_can_use( $user_id ) {
	return $user_id && ( user_can( $user_id, 'manage_woocommerce' ) || ! empty( mmmd_user_memberships( $user_id ) ) );
}

function mmmd_planner_ai_on() {
	$key = trim( (string) mmmd_get( 'ai_key' ) );
	// A key Anthropic turned down (expired or removed) hides the button until a new key is saved.
	return '' !== $key && get_option( 'mmmd_ai_key_dead' ) !== md5( $key );
}

add_action( 'admin_notices', function () {
	$key = trim( (string) mmmd_get( 'ai_key' ) );
	if ( '' === $key || get_option( 'mmmd_ai_key_dead' ) !== md5( $key ) || ! current_user_can( 'manage_woocommerce' ) ) {
		return;
	}
	echo '<div class="notice notice-warning"><p><strong>Weekly Planner:</strong> your Anthropic key has expired or was turned off, so the Plan my week button is hidden for now. Make a new key at console.anthropic.com and paste it in WooCommerce &rsaquo; Subscriber Downloads &rsaquo; Weekly Planner. Everything else in the planner keeps working.</p></div>';
} );

function mmmd_planner_ai_used( $user_id ) {
	$used = get_user_meta( $user_id, 'mmmd_ai_used', true );
	$used = is_array( $used ) ? $used : array();
	$m    = current_time( 'Y-m' );
	return isset( $used[ $m ] ) ? (int) $used[ $m ] : 0;
}

function mmmd_planner_page_url() {
	$p = get_page_by_path( 'weekly-planner' );
	return $p ? get_permalink( $p ) : '';
}

/* ---- AI: Plan my week (nothing is stored except a monthly count) ---------- */

/**
 * One call to Claude. Returns the reply text, or ends the request with a friendly error.
 */
function mmmd_planner_claude( $system, $user, $max_tokens, $uid ) {
	$resp = wp_remote_post(
		'https://api.anthropic.com/v1/messages',
		array(
			'timeout' => 60,
			'headers' => array(
				'x-api-key'         => trim( (string) mmmd_get( 'ai_key' ) ),
				'anthropic-version' => '2023-06-01',
				'content-type'      => 'application/json',
			),
			'body'    => wp_json_encode(
				array(
					'model'      => trim( (string) mmmd_get( 'ai_model' ) ),
					'max_tokens' => $max_tokens,
					'system'     => $system,
					'messages'   => array( array( 'role' => 'user', 'content' => $user ) ),
				)
			),
		)
	);
	if ( is_wp_error( $resp ) ) {
		wp_send_json_error( 'The planner could not reach the AI service. Please try again in a minute.' );
	}
	$code = (int) wp_remote_retrieve_response_code( $resp );
	$body = json_decode( wp_remote_retrieve_body( $resp ), true );
	if ( 401 === $code || 403 === $code ) {
		update_option( 'mmmd_ai_key_dead', md5( trim( (string) mmmd_get( 'ai_key' ) ) ), false );
		wp_send_json_error( 'The AI helper is taking a break right now. You can still plan your week by hand.' );
	}
	if ( 200 !== $code || empty( $body['content'][0]['text'] ) ) {
		if ( user_can( $uid, 'manage_woocommerce' ) ) {
			wp_send_json_error( 'AI service error ' . $code . ': ' . substr( wp_remote_retrieve_body( $resp ), 0, 300 ) );
		}
		wp_send_json_error( 'The planner could not finish this. Please try again in a minute.' );
	}
	return (string) $body['content'][0]['text'];
}

/**
 * "Tell me about your day": turns a plain description of her schedule into days and blocks.
 * Does not count toward the monthly plans; capped at 10 a day so it can't run up a bill.
 */
add_action( 'wp_ajax_mmmd_plan_setup', function () {
	check_ajax_referer( 'mmmd_plan', 'nonce' );
	$uid = get_current_user_id();
	if ( ! mmmd_planner_can_use( $uid ) ) {
		wp_send_json_error( 'Your subscription is not active.' );
	}
	if ( ! mmmd_planner_ai_on() ) {
		wp_send_json_error( 'This is not switched on yet.' );
	}
	$today = gmdate( 'Y-m-d' );
	$used  = get_user_meta( $uid, 'mmmd_setup_used', true );
	$used  = ( is_array( $used ) && isset( $used['d'] ) && $today === $used['d'] ) ? (int) $used['n'] : 0;
	if ( $used >= 10 && ! user_can( $uid, 'manage_woocommerce' ) ) {
		wp_send_json_error( 'That is a lot of schedule changes for one day. Try again tomorrow, or adjust the times by hand.' );
	}
	$text = trim( substr( sanitize_textarea_field( wp_unslash( $_POST['text'] ?? '' ) ), 0, 2000 ) ); // phpcs:ignore
	if ( strlen( $text ) < 5 ) {
		wp_send_json_error( 'Tell me a little about your day first.' );
	}
	$subjects = array( 'reading', 'small', 'word', 'writing', 'math', 'science', 'social', 'readaloud', 'morning', 'intervention', 'specials', 'lunch', 'recess', 'custom' );
	$system   = 'You turn an elementary teacher\'s description of her school day into a weekly schedule. '
		. 'Subjects (use these keys for "s"): reading=Reading/ELA whole group, small=Small Groups/guided reading, word=Word Work/phonics/spelling, writing=Writing, math=Math, science=Science, social=Social Studies, readaloud=Read Aloud, morning=Morning Meeting/arrival, intervention=Intervention/WIN/RTI, specials=Specials/PE/art/music/library, lunch=Lunch, recess=Recess, custom=anything else. '
		. 'Use Monday to Friday unless she says otherwise. Every day gets the same blocks unless she says a day is different (early release, assembly, a special only on some days). '
		. 'Keep her order. "time" is the start time like "8:15" (empty if unknown). "min" is minutes as a number (work it out from start and end times; 0 if unknown). "name" is a short label, using her own words when she names a block (like "WIN Time"), otherwise the subject name. '
		. 'Reply with JSON only: {"days":[{"name":"Monday","blocks":[{"s":"reading","name":"Reading","time":"8:15","min":90}]}]}';
	$reply  = mmmd_planner_claude( $system, $text, 2500, $uid );
	$a      = strpos( $reply, '{' );
	$b      = strrpos( $reply, '}' );
	$data   = ( false !== $a && false !== $b ) ? json_decode( substr( $reply, $a, $b - $a + 1 ), true ) : null;
	$days   = array();
	foreach ( array_slice( (array) ( $data['days'] ?? array() ), 0, 7 ) as $d ) {
		if ( ! is_array( $d ) ) {
			continue;
		}
		$blocks = array();
		foreach ( array_slice( (array) ( $d['blocks'] ?? array() ), 0, 14 ) as $bl ) {
			if ( ! is_array( $bl ) ) {
				continue;
			}
			$sub      = sanitize_key( $bl['s'] ?? 'custom' );
			$blocks[] = array(
				's'    => in_array( $sub, $subjects, true ) ? $sub : 'custom',
				'name' => substr( sanitize_text_field( $bl['name'] ?? '' ), 0, 30 ),
				'time' => substr( sanitize_text_field( $bl['time'] ?? '' ), 0, 12 ),
				'min'  => (string) max( 0, min( 300, (int) ( $bl['min'] ?? 0 ) ) ),
			);
		}
		if ( $blocks ) {
			$days[] = array( 'name' => substr( sanitize_text_field( $d['name'] ?? '' ), 0, 20 ), 'blocks' => $blocks );
		}
	}
	if ( ! $days ) {
		wp_send_json_error( 'I could not quite read that. Try listing your subjects with times, like "Reading 8:15 to 9:45, math 10 to 11".' );
	}
	update_user_meta( $uid, 'mmmd_setup_used', array( 'd' => $today, 'n' => $used + 1 ) );
	wp_send_json_success( array( 'days' => $days ) );
} );

add_action( 'wp_ajax_mmmd_plan_ai', function () {
	check_ajax_referer( 'mmmd_plan', 'nonce' );
	$uid = get_current_user_id();
	if ( ! mmmd_planner_can_use( $uid ) ) {
		wp_send_json_error( 'Your subscription is not active.' );
	}
	if ( ! mmmd_planner_ai_on() ) {
		wp_send_json_error( 'Plan my week is not switched on yet.' );
	}
	$limit = (int) mmmd_get( 'ai_monthly' );
	if ( $limit > 0 && ! user_can( $uid, 'manage_woocommerce' ) && mmmd_planner_ai_used( $uid ) >= $limit ) {
		wp_send_json_error( 'You have used your ' . $limit . ' AI plans for this month. They reset on the 1st, and you can still plan by hand anytime.' );
	}
	$grade = sanitize_text_field( wp_unslash( $_POST['grade'] ?? '' ) ); // phpcs:ignore
	if ( ! in_array( $grade, mmmd_planner_grades( $uid ), true ) ) {
		wp_send_json_error( 'That grade is not part of your subscription.' );
	}
	$unit    = max( 1, min( 10, (int) ( $_POST['unit'] ?? 1 ) ) ); // phpcs:ignore
	$week    = max( 1, min( 3, (int) ( $_POST['week'] ?? 1 ) ) ); // phpcs:ignore
	$groups  = substr( sanitize_textarea_field( wp_unslash( $_POST['groups'] ?? '' ) ), 0, 1500 ); // phpcs:ignore
	$behind  = substr( sanitize_textarea_field( wp_unslash( $_POST['behind'] ?? '' ) ), 0, 1500 ); // phpcs:ignore
	$extra   = substr( sanitize_textarea_field( wp_unslash( $_POST['extra'] ?? '' ) ), 0, 1500 ); // phpcs:ignore
	$edition = sanitize_text_field( wp_unslash( $_POST['edition'] ?? '' ) ); // phpcs:ignore
	$sched   = json_decode( wp_unslash( $_POST['schedule'] ?? '' ), true ); // phpcs:ignore

	// Her schedule: days, each with blocks (name, subject, minutes).
	$days = array();
	foreach ( array_slice( (array) $sched, 0, 6 ) as $d ) {
		if ( ! is_array( $d ) ) {
			continue;
		}
		$blocks = array();
		foreach ( array_slice( (array) ( $d['blocks'] ?? array() ), 0, 12 ) as $b ) {
			if ( ! is_array( $b ) ) {
				continue;
			}
			$blocks[] = array(
				'name' => substr( sanitize_text_field( $b['name'] ?? '' ), 0, 40 ),
				's'    => substr( sanitize_key( $b['s'] ?? 'custom' ), 0, 20 ),
				'min'  => max( 0, min( 300, (int) ( $b['min'] ?? 0 ) ) ),
				'time' => substr( sanitize_text_field( $b['time'] ?? '' ), 0, 12 ),
			);
		}
		$days[] = array( 'name' => substr( sanitize_text_field( $d['name'] ?? '' ), 0, 20 ), 'blocks' => $blocks );
	}
	if ( ! $days ) {
		wp_send_json_error( 'Add your subjects to the week first, then try again.' );
	}

	$res   = mmmd_planner_resources( $uid, $grade );
	$list  = array_merge( isset( $res['units'][ $unit ] ) ? $res['units'][ $unit ] : array(), $res['any'] );
	$valid = array();
	$lines = array();
	foreach ( $list as $r ) {
		if ( 'prep' === $r['s'] ) {
			continue;
		}
		if ( '' !== $edition && ! empty( $r['e'] ) && ! in_array( $edition, $r['e'], true ) ) {
			continue; // Not made for her edition.
		}
		$valid[ $r['id'] ] = true;
		$lines[]           = $r['id'] . ' | ' . $r['t'] . ' | ' . $r['s'];
	}
	$sch = array();
	foreach ( $days as $i => $d ) {
		$parts = array();
		foreach ( $d['blocks'] as $j => $b ) {
			$parts[] = $j . ':' . $b['name'] . ' [' . $b['s'] . ']' . ( $b['min'] ? ' ' . $b['min'] . ' min' : '' ) . ( $b['time'] ? ' at ' . $b['time'] : '' );
		}
		$sch[] = $i . ' ' . $d['name'] . ': ' . implode( '; ', $parts );
	}
	$edlist = mmmd_edition_list();
	$system = 'You help an elementary teacher plan one school week. She subscribes to Markers and Minions resources (Benchmark Advance aligned ELA, plus some math and projects). '
		. 'Keep her days and blocks exactly as given (same order, same names). Fill each block using ONLY the resource ids listed, plus short plain text activities of your own where nothing fits (never invent a resource). '
		. 'Fit her minutes. Put small group work where her groups need it, and fold in catch up time for what she is behind on without overloading a day. Blocks like lunch, recess or specials stay empty. '
		. 'Never quote or describe the content of any text or lesson; refer to resources by name only. '
		. 'Write notes like a teacher friend: short, plain, no hyphens or em dashes. '
		. 'Reply with JSON only: {"cells":{"<dayIndex>|<blockIndex>":[{"id":123},{"x":"short own activity"}]},"notes":{"<dayIndex>|<blockIndex>":"short note"},"summary":"two or three sentences on how the week is set up"}. At most 4 items per block.';
	$user   = 'Grade ' . $grade . ', Unit ' . $unit . ', Week ' . $week . '.' . ( isset( $edlist[ $edition ] ) ? ' Edition: ' . $edlist[ $edition ] . '.' : '' ) . "\n"
		. "Her week (dayIndex dayName: blockIndex:name [subject] minutes):\n" . implode( "\n", $sch ) . "\n"
		. 'Small groups: ' . ( $groups ? $groups : 'not given' ) . "\n"
		. 'Behind on: ' . ( $behind ? $behind : 'nothing given' ) . "\n"
		. 'Anything else: ' . ( $extra ? $extra : 'nothing' ) . "\n"
		. "Resources she has (id | name | subject):\n" . implode( "\n", $lines );

	$text = mmmd_planner_claude( $system, $user, 3000, $uid );
	$a    = strpos( $text, '{' );
	$b    = strrpos( $text, '}' );
	$data = ( false !== $a && false !== $b ) ? json_decode( substr( $text, $a, $b - $a + 1 ), true ) : null;
	if ( ! is_array( $data ) ) {
		wp_send_json_error( 'The planner could not finish this plan. Please try again.' );
	}
	$ok    = function ( $k ) use ( $days ) {
		$p = explode( '|', (string) $k );
		return 2 === count( $p ) && isset( $days[ (int) $p[0] ] ) && isset( $days[ (int) $p[0] ]['blocks'][ (int) $p[1] ] ) ? (int) $p[0] . '|' . (int) $p[1] : '';
	};
	$cells = array();
	foreach ( (array) ( $data['cells'] ?? array() ) as $k => $items ) {
		$key = $ok( $k );
		if ( '' === $key ) {
			continue;
		}
		foreach ( array_slice( (array) $items, 0, 4 ) as $it ) {
			if ( ! empty( $it['id'] ) && isset( $valid[ (int) $it['id'] ] ) ) {
				$cells[ $key ][] = array( 'id' => (int) $it['id'] );
			} elseif ( ! empty( $it['x'] ) ) {
				$cells[ $key ][] = array( 'x' => substr( sanitize_text_field( $it['x'] ), 0, 200 ) );
			}
		}
	}
	$notes = array();
	foreach ( (array) ( $data['notes'] ?? array() ) as $k => $n ) {
		$key = $ok( $k );
		if ( '' !== $key ) {
			$notes[ $key ] = substr( sanitize_textarea_field( $n ), 0, 1500 );
		}
	}
	$used = get_user_meta( $uid, 'mmmd_ai_used', true );
	$used = is_array( $used ) ? $used : array();
	$m    = current_time( 'Y-m' );
	$used = array( $m => ( isset( $used[ $m ] ) ? (int) $used[ $m ] : 0 ) + 1 );
	update_user_meta( $uid, 'mmmd_ai_used', $used );
	wp_send_json_success(
		array(
			'cells'   => $cells,
			'notes'   => $notes,
			'summary' => substr( sanitize_textarea_field( (string) ( $data['summary'] ?? '' ) ), 0, 800 ),
			'left'    => $limit > 0 ? max( 0, $limit - $used[ $m ] ) : null,
		)
	);
} );

/* ---- The page ------------------------------------------------------------ */

add_shortcode( 'mmmd_planner', function () {
	$uid = get_current_user_id();
	if ( ! $uid ) {
		return mmsf_gate( 'Plan your whole week in minutes', 'The Weekly Planner fills your week with the resources for your grade and unit. It comes with the Markers and Minions subscription.', 'weekly_planner', (string) mmmd_planner_page_url() );
	}
	if ( ! mmmd_planner_can_use( $uid ) ) {
		$url = mmmd_get( 'membership_url' );
		return '<div style="max-width:560px;margin:30px auto;text-align:center;background:#EEF8F8;border-radius:18px;padding:28px 22px"><h3 style="margin:0 0 8px;color:#397E83">The Weekly Planner is for subscribers</h3><p style="margin:0 0 16px">It comes with the Markers and Minions subscription, along with full access to the entire catalog for your grade.</p>' . ( $url ? '<a href="' . esc_url( $url ) . '" style="display:inline-block;background:#F297AE;color:#fff;font-weight:700;padding:12px 22px;border-radius:999px;text-decoration:none">See the subscription</a>' : '' ) . '</div>';
	}
	$grades = mmmd_planner_grades( $uid );
	$data   = array();
	foreach ( $grades as $g ) {
		$data[ $g ] = mmmd_planner_resources( $uid, $g );
	}
	$complete = user_can( $uid, 'manage_woocommerce' );
	foreach ( mmmd_user_memberships( $uid ) as $m ) {
		if ( 'complete' === ( isset( $m['tier'] ) ? $m['tier'] : 'complete' ) ) {
			$complete = true;
		}
	}
	$cfg = array(
		'complete' => $complete,
		'ajax'   => admin_url( 'admin-ajax.php' ),
		'nonce'  => wp_create_nonce( 'mmmd_plan' ),
		'grades' => $grades,
		'res'    => $data,
		'eds'    => mmmd_edition_list(),
		'ai'     => mmmd_planner_ai_on(),
		'aiLeft' => ( (int) mmmd_get( 'ai_monthly' ) > 0 && ! user_can( $uid, 'manage_woocommerce' ) ) ? max( 0, (int) mmmd_get( 'ai_monthly' ) - mmmd_planner_ai_used( $uid ) ) : null,
		'ts'     => (string) mmmd_get( 'thinking_space_url' ),
		'name'   => wp_get_current_user()->first_name,
	);
	ob_start();
	include __DIR__ . '/planner-view.php';
	return ob_get_clean();
} );

// Keep the planner page out of Google and site search: it is for subscribers only.
add_filter( 'wp_robots', function ( $robots ) {
	if ( is_page( 'weekly-planner' ) ) {
		$robots['noindex']  = true;
		$robots['nofollow'] = true;
	}
	return $robots;
} );
add_action( 'pre_get_posts', function ( $q ) {
	if ( ! is_admin() && $q->is_main_query() && $q->is_search() ) {
		$p = get_page_by_path( 'weekly-planner' );
		if ( $p ) {
			$q->set( 'post__not_in', array_merge( (array) $q->get( 'post__not_in' ), array( $p->ID ) ) );
		}
	}
} );

/* ---- Links to the planner ------------------------------------------------ */

add_filter( 'woocommerce_account_menu_items', function ( $items ) {
	$uid = get_current_user_id();
	if ( ! mmmd_planner_page_url() || ! mmmd_planner_can_use( $uid ) ) {
		return $items;
	}
	$new = array();
	foreach ( $items as $key => $label ) {
		$new[ $key ] = $label;
		if ( 'my-membership' === $key ) {
			$new['mmmd-planner'] = 'Weekly Planner';
		}
	}
	if ( ! isset( $new['mmmd-planner'] ) ) {
		$new['mmmd-planner'] = 'Weekly Planner';
	}
	return $new;
}, 20 );

add_filter( 'woocommerce_get_endpoint_url', function ( $url, $endpoint ) {
	if ( 'mmmd-planner' === $endpoint ) {
		$p = mmmd_planner_page_url();
		return $p ? $p : $url;
	}
	return $url;
}, 10, 2 );

// The planner's resource lists are rebuilt in the background, so teachers never wait on them:
// a couple of minutes after a product changes, and once a day.
function mmmd_planner_schedule_rebuild( $delay = 120 ) {
	if ( ! wp_next_scheduled( 'mmmd_plan_rebuild' ) ) {
		wp_schedule_single_event( time() + $delay, 'mmmd_plan_rebuild' );
	}
}
add_action( 'save_post_product', function () {
	// Rebuilding is quick now that each product's editions are remembered, so just clear the lists.
	foreach ( array( 'K', '1', '2', '3', '4', '5', '6' ) as $g ) {
		delete_transient( 'mmmd_plan_res5_' . $g );
	}
	mmmd_planner_schedule_rebuild();
} );
// Reads the files of products whose edition answer is missing or out of date, for up to $budget seconds.
// Returns how many are still left.
function mmmd_planner_warm( $budget = 20 ) {
	$GLOBALS['mmmd_plan_full'] = true;
	$start = time();
	$ids   = get_posts(
		array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'meta_key'       => '_mmmd_role', // phpcs:ignore
			'meta_value'     => 'resource', // phpcs:ignore
		)
	);
	_prime_post_caches( $ids, false, true );
	$left = 0;
	foreach ( $ids as $id ) {
		$c = get_post_meta( $id, '_mmmd_plan_eds', true );
		if ( is_array( $c ) && isset( $c['m'] ) && $c['m'] === (string) get_post_field( 'post_modified_gmt', $id ) ) {
			continue;
		}
		if ( ( time() - $start ) >= $budget ) {
			$left++;
			continue;
		}
		$GLOBALS['mmmd_plan_t0'] = time();
		mmmd_planner_editions( $id, get_the_title( $id ) );
	}
	unset( $GLOBALS['mmmd_plan_full'] );
	return $left;
}
add_action( 'mmmd_plan_rebuild', function () {
	$left = mmmd_planner_warm( 25 );
	if ( $left > 0 ) {
		wp_schedule_single_event( time() + 30, 'mmmd_plan_rebuild' );
		return;
	}
	$GLOBALS['mmmd_plan_full'] = true;
	$GLOBALS['mmmd_plan_t0']   = time();
	foreach ( array( 'K', '1', '2', '3', '4', '5', '6' ) as $g ) {
		mmmd_planner_resources( 0, $g );
	}
	unset( $GLOBALS['mmmd_plan_full'] );
} );
add_action( 'wp_ajax_mmmd_plan_warm', function () {
	if ( ! current_user_can( 'manage_woocommerce' ) ) {
		wp_send_json_error();
	}
	wp_send_json_success(
		array(
			'left'     => mmmd_planner_warm( 20 ),
			'next'     => wp_next_scheduled( 'mmmd_plan_rebuild' ),
			'now'      => time(),
			'cron_off' => defined( 'DISABLE_WP_CRON' ) && DISABLE_WP_CRON,
		)
	);
} );
add_action( 'init', function () {
	if ( ! wp_next_scheduled( 'mmmd_plan_daily' ) ) {
		wp_schedule_event( time() + 300, 'daily', 'mmmd_plan_daily' );
	}
} );
add_action( 'mmmd_plan_daily', function () {
	mmmd_planner_schedule_rebuild( 5 );
} );

// Plans used to be saved on the site; they now live in each teacher's browser. Remove the old saved copies once.
add_action( 'admin_init', function () {
	if ( get_option( 'mmmd_plans_cleaned' ) ) {
		return;
	}
	delete_metadata( 'user', 0, 'mmmd_plans', '', true );
	delete_metadata( 'user', 0, 'mmmd_plan_prefs', '', true );
	update_option( 'mmmd_plans_cleaned', 1 );
} );
