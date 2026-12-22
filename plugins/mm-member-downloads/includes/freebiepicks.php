<?php
/**
 * Pick-your-week freebies (Five Days of Benchmark Freebies).
 *
 * The freebie pages ([mm_freebie line="..."]) let a teacher pick their grade, edition, unit and week
 * (plus the lesson or day where the product is small), and get just those pages cut from the subscriber unit file.
 * How much each line gives (Toluca's rule: about a tenth of what a buyer gets, or less):
 *   ww     Word Work Pamphlets   one week + its answer key
 *   crc    Close Reading         one lesson + its key
 *   pfm    Planned For Me        the chosen unit (whole unit files; a whole-grade file is cut to the unit)
 *   slides Teaching Slides       one day of slides, as a PDF
 *   wb     Writing Booklets      one week of the booklet
 * Kindergarten and 6th grade, anything that can't be found or cut safely, and Florida slides get today's freebie file.
 * Every cut is checked against a size cap so a bad label never gives away a whole unit.
 *
 * Off until switched on in WooCommerce > Freebie Picks. A page can try it early with [mm_freebie line="ww" pick="yes"]
 * (owner only until the switch is on).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/freebiepdf.php';

if ( ! function_exists( 'mmmd_tw_shop_url' ) ) {
	/** The line's shop page, filtered to their grade when the picker knows it. */
	function mmmd_tw_shop_url( $line, $grade ) {
		$lines = mmmd_tw_lines();
		$slugs = array( 'K' => 'kindergarten', '1' => 'first-grade', '2' => 'second-grade-shop-by-grade-level', '3' => 'third-grade-shop-by-grade-level', '4' => 'fourth-grade-shop-by-grade-level', '5' => 'fifth-grade-shop-by-grade-level', '6' => 'sixth-grade' );
		$grade = strtoupper( substr( preg_replace( '/[^0-9Kk]/', '', (string) $grade ), 0, 1 ) );
		$url   = home_url( $lines[ $line ]['shop'] );
		return isset( $slugs[ $grade ] ) ? add_query_arg( '_grade_level', $slugs[ $grade ], $url ) : $url;
	}
}

define( 'MMMD_FB_KIT_FORM', 1941644 ); // Kit form for the Five Days of Benchmark Freebies sign up.
define( 'MMMD_FB_PICKS_PER_LINE', 1 ); // one pick per person, per line (her choice Nov 17: no do-over). The same pick again re-downloads.

/* -------------------------------------------------------------------------
 * Rules per line (pure)
 * ---------------------------------------------------------------------- */

function mmmd_fb_rules() {
	return array(
		'ww'     => array( 'mode' => 'week', 'cap' => 0.60, 'key' => true, 'what' => 'week', 'find' => '/pamphlet|word\s*work/i' ),
		'crc'    => array( 'mode' => 'lesson', 'cap' => 0.25, 'key' => false, 'what' => 'lesson', 'find' => '/close\s*read|\bCRC\b/i' ),
		'pfm'    => array( 'mode' => 'unit', 'cap' => 1, 'key' => false, 'what' => 'unit', 'find' => '/planned\s*for\s*me/i' ),
		'slides' => array( 'mode' => 'day', 'cap' => 0.25, 'key' => false, 'what' => 'day', 'find' => '/slides/i' ),
		'wb'     => array( 'mode' => 'week', 'cap' => 0.60, 'key' => false, 'what' => 'week', 'find' => '/writing/i' ),
	);
}

/** Words on a page, for matching answer-key pages to student pages. */
function mmmd_fb_words( $text ) {
	preg_match_all( '/[a-z]{3,}/', strtolower( $text ), $m );
	return array_fill_keys( $m[0], 1 );
}

/**
 * Label every page of a file. Pure: takes the page texts.
 * $mode: week | lesson | day. $all_key: the whole file is an answer key.
 * $ref: optional student pages of the main file (from another map) to match unlabeled key pages against.
 * Returns list of array( 'k' => student|key|chart|intro|none, 'u' => unit|null, 'w' => week|null, 'l' => lesson|null, 'd' => day|null, 'why' => text ).
 */
function mmmd_fb_build_map( $texts, $mode, $all_key = false, $ref = null ) {
	$map   = array();
	$cur   = null;
	$key   = $all_key;
	$seen  = false; // a labeled student page was seen
	$day_n = 0;
	foreach ( $texts as $i => $t ) {
		$flat = preg_replace( '/\s+/', ' ', $t );
		$row  = array( 'k' => 'none', 'u' => null, 'w' => null, 'l' => null, 'd' => null, 'why' => '' );
		if ( 'day' === $mode ) {
			if ( preg_match( '/\bUNIT\s*(\d{1,2})\s*[,:\-\x{2013}]?\s*WEEK\s*([1-6])\s*[,:\-\x{2013}]?\s*DAY\s*([1-5])\b/iu', $flat, $dm ) ) {
				// Divider slide like "UNIT 1 WEEK 1 DAY 1": the slides after it belong to that day.
				$divided = true;
				$cur     = array( 'u' => (int) $dm[1], 'w' => (int) $dm[2], 'l' => null, 'd' => (int) $dm[3] );
				$row     = array_merge( $row, $cur, array( 'k' => 'student', 'why' => 'Unit ' . $dm[1] . ' Week ' . $dm[2] . ' Day ' . $dm[3] ) );
			} elseif ( empty( $divided ) && preg_match( '/Today\W{0,3}s\s+Lessons?/iu', $flat ) ) {
				$day_n++;
				$cur = array( 'u' => null, 'w' => (int) ceil( $day_n / 5 ), 'l' => null, 'd' => ( ( $day_n - 1 ) % 5 ) + 1 );
				$row = array_merge( $row, $cur, array( 'k' => 'student', 'why' => 'Today\'s Lessons #' . $day_n ) );
			} elseif ( $cur ) {
				$row = array_merge( $row, $cur, array( 'k' => 'student' ) );
			} else {
				$row['k'] = 'intro';
			}
			$map[] = $row;
			continue;
		}
		// Labels like "UNIT 2 WEEK 1", "U2 W1", "Unit 1 Week 1: Lesson 12".
		$labels = array();
		if ( preg_match_all( '/\bUNIT\s*(\d{1,2})\s*[,:\-\x{2013}]?\s*WEEK\s*([1-6])\b(?:\s*[,:\-\x{2013}]?\s*(?:Lesson|Day)\s*(\d{1,2}))?/iu', $flat, $m, PREG_SET_ORDER ) ) {
			foreach ( $m as $x ) {
				$labels[] = array( (int) $x[1], (int) $x[2], isset( $x[3] ) && '' !== $x[3] ? (int) $x[3] : null );
			}
		}
		if ( preg_match_all( '/\bU\s?(\d{1,2})\s?W\s?([1-6])\b/', $flat, $m, PREG_SET_ORDER ) ) {
			foreach ( $m as $x ) {
				$labels[] = array( (int) $x[1], (int) $x[2], null );
			}
		}
		$weeks_named = array();
		if ( preg_match_all( '/\bWeek\s*([1-6])\b/i', $flat, $m ) ) {
			$weeks_named = array_unique( array_map( 'intval', $m[1] ) );
		}
		$label_weeks = array_unique( array_map( function ( $l ) {
			return $l[0] . '/' . $l[1];
		}, $labels ) );
		// Close Reading files end with sample answer pages (Dec 2026). Second pages there have no ANSWER KEY label,
		// so once that section starts, nothing after it counts as a student page.
		if ( 'lesson' === $mode && $seen && preg_match( '/sample\s*answer\s*pages|answer\s*key/i', $flat ) ) {
			$key = true;
		}
		$is_chart    = count( $weeks_named ) >= 3 || ( count( $weeks_named ) >= 2 && count( $label_weeks ) !== 1 );
		if ( $is_chart ) {
			// Scope and sequence or overview chart: not part of any one week. A chart after the student pages starts the key section.
			if ( $seen ) {
				$key = true;
			}
			$cur   = null;
			$row['k'] = 'chart';
			$row['why'] = 'mentions weeks ' . implode( ', ', $weeks_named );
			if ( preg_match( '/answer\s*key/i', $flat ) ) {
				// One answer key page for the whole unit (like the Close Reading key): given whole with any lesson.
				$key        = true;
				$row['k']   = 'key';
				$row['why'] = 'unit answer key';
			}
			$map[] = $row;
			continue;
		}
		if ( $labels ) {
			$l   = $labels[0];
			$cur = array( 'u' => $l[0], 'w' => $l[1], 'l' => $l[2], 'd' => null );
			$k   = ( $key || preg_match( '/answer\s*key/i', $flat ) ) ? 'key' : 'student';
			if ( 'student' === $k ) {
				$seen = true;
			}
			$row = array_merge( $row, $cur, array( 'k' => $k, 'why' => 'label' ) );
		} elseif ( $cur ) {
			$row = array_merge( $row, $cur, array( 'k' => $key ? 'key' : 'student', 'why' => 'same as the page before' ) );
		} else {
			$row['k'] = $key ? 'key' : 'intro';
		}
		$map[] = $row;
	}
	// Unlabeled answer-key pages: match each to the student page it answers (same words, plus answers).
	$students = array();
	foreach ( (array) $ref as $r ) {
		$students[] = $r;
	}
	foreach ( $map as $i => $row ) {
		if ( 'student' === $row['k'] && null !== $row['w'] ) {
			$students[] = array( 'row' => $row, 'words' => mmmd_fb_words( $texts[ $i ] ) );
		}
	}
	// Her answer keys follow the student pages in the same order: when the counts match, pair them up by position.
	$open = array();
	foreach ( $map as $i => $row ) {
		if ( 'key' === $row['k'] && null === $row['w'] ) {
			$open[] = $i;
		}
	}
	if ( $open && count( $open ) === count( $students ) ) {
		foreach ( $open as $n => $i ) {
			$s         = $students[ $n ]['row'];
			$map[ $i ] = array_merge( $map[ $i ], array( 'u' => $s['u'], 'w' => $s['w'], 'l' => $s['l'], 'why' => 'key page ' . ( $n + 1 ) . ' of ' . count( $open ) . ', same order as the student pages' ) );
		}
	}
	foreach ( $map as $i => $row ) {
		if ( 'key' !== $row['k'] || null !== $row['w'] || ! $students ) {
			continue;
		}
		$w     = mmmd_fb_words( $texts[ $i ] );
		$best  = array( 0, null );
		$other = 0;
		foreach ( $students as $s ) {
			$inter = count( array_intersect_key( $w, $s['words'] ) );
			$union = count( $w + $s['words'] );
			$sc    = $union ? $inter / $union : 0;
			if ( $sc > $best[0] ) {
				if ( $best[1] && ( $best[1]['u'] !== $s['row']['u'] || $best[1]['w'] !== $s['row']['w'] || $best[1]['l'] !== $s['row']['l'] ) ) {
					$other = max( $other, $best[0] );
				}
				$best = array( $sc, $s['row'] );
			} elseif ( $best[1] && ( $best[1]['u'] !== $s['row']['u'] || $best[1]['w'] !== $s['row']['w'] || $best[1]['l'] !== $s['row']['l'] ) ) {
				$other = max( $other, $sc );
			}
		}
		if ( $best[1] && $best[0] >= 0.35 && $best[0] - $other >= 0.08 ) {
			$map[ $i ] = array_merge( $row, array( 'u' => $best[1]['u'], 'w' => $best[1]['w'], 'l' => $best[1]['l'], 'why' => 'matches student page (' . round( $best[0] * 100 ) . '%)' ) );
		}
	}
	return $map;
}

/** Student rows of a map with their words, to match a separate answer-key file against. */
function mmmd_fb_ref( $map, $texts ) {
	$out = array();
	foreach ( $map as $i => $row ) {
		if ( 'student' === $row['k'] && null !== $row['w'] ) {
			$out[] = array( 'row' => $row, 'words' => mmmd_fb_words( $texts[ $i ] ) );
		}
	}
	return $out;
}

/**
 * A whole-grade pamphlet file with no unit or week labels (6th grade Word Work): 10 units of 3 weeks,
 * each week the same number of pages, in order. Used only when nothing in the file is labeled. Pure.
 */
function mmmd_fb_grade_position( $map, $key = false ) {
	foreach ( $map as $r ) {
		if ( null !== $r['w'] ) {
			return $map;
		}
	}
	$n = count( $map );
	if ( $n < 30 || 0 !== $n % 30 ) {
		return $map;
	}
	$per = intdiv( $n, 30 );
	foreach ( $map as $i => $r ) {
		$wk        = intdiv( $i, $per );
		$map[ $i ] = array_merge( $r, array( 'k' => $key ? 'key' : 'student', 'u' => 1 + intdiv( $wk, 3 ), 'w' => 1 + $wk % 3, 'why' => 'pamphlet order' ) );
	}
	return $map;
}

/**
 * Writing booklets whose pages are pictures (no text to read): each week's booklet is the same number
 * of sheets, in order, after an optional one-page teacher directions page. Pure.
 */
function mmmd_fb_wb_position( $map, $texts ) {
	foreach ( $map as $r ) {
		if ( null !== $r['w'] ) {
			return $map; // the labels could be read, use them
		}
	}
	foreach ( $texts as $t ) {
		if ( strlen( trim( (string) $t ) ) > 40 ) {
			return $map; // has text but no labels: don't guess
		}
	}
	// Image-only booklets: page 1 is the teacher directions. An even page count means
	// page 2 is the "continue your writing" page (grade 2 style). After that each week
	// is one sheet printed front and back, so 2 pages per week.
	$n     = count( $map );
	$start = ( 0 === $n % 2 ) ? 2 : 1;
	$per   = 2;
	$weeks = ( $n - $start ) / $per;
	if ( $n < 3 || $weeks < 1 || $weeks > 4 ) {
		return $map;
	}
	foreach ( $map as $i => $r ) {
		if ( $i < $start ) {
			$map[ $i ] = array_merge( $r, array( 'k' => 'intro', 'why' => 'teacher directions' ) );
			continue;
		}
		$map[ $i ] = array_merge( $r, array( 'k' => 'student', 'u' => null, 'w' => 1 + intdiv( $i - $start, $per ), 'why' => 'booklet order' ) );
	}
	return $map;
}

/**
 * Which pages to give for a pick. Pure.
 * $pick: array( 'unit' => n, 'week' => n, 'lesson' => n|null, 'day' => n|null ). $mode as in rules.
 * Returns array( 'student' => [page indexes], 'key' => [page indexes], 'total' => student pages in this unit, 'ok' => bool, 'why' => text ).
 */
function mmmd_fb_select( $map, $pick, $mode, $cap ) {
	$unit_known = false;
	$units      = array();
	foreach ( $map as $r ) {
		if ( null !== $r['u'] ) {
			$unit_known      = true;
			$units[ $r['u'] ] = 1;
		}
	}
	$match = function ( $r ) use ( $pick, $mode, $unit_known ) {
		if ( null === $r['w'] ) {
			return false;
		}
		if ( $unit_known && (int) $r['u'] !== (int) $pick['unit'] ) {
			return false;
		}
		if ( (int) $r['w'] !== (int) $pick['week'] ) {
			return false;
		}
		if ( 'lesson' === $mode && (int) $r['l'] !== (int) $pick['lesson'] ) {
			return false;
		}
		if ( 'day' === $mode && (int) $r['d'] !== (int) $pick['day'] ) {
			return false;
		}
		return true;
	};
	$out   = array( 'student' => array(), 'key' => array(), 'total' => 0, 'ok' => false, 'why' => '' );
	foreach ( $map as $i => $r ) {
		$in_unit = null !== $r['w'] && ( ! $unit_known || (int) $r['u'] === (int) $pick['unit'] );
		if ( 'student' === $r['k'] && $in_unit ) {
			$out['total']++;
		}
		if ( ! $match( $r ) ) {
			continue;
		}
		if ( 'student' === $r['k'] ) {
			$out['student'][] = $i;
		} elseif ( 'key' === $r['k'] ) {
			$out['key'][] = $i;
		}
	}
	if ( 'lesson' === $mode || ! $out['key'] ) {
		// A one-page key for the whole unit wins over pages matched by wording (those can be bonus pages).
		$unit_keys = array();
		foreach ( $map as $i => $r ) {
			if ( 'key' === $r['k'] && 'unit answer key' === $r['why'] ) {
				$unit_keys[] = $i;
			}
		}
		if ( $unit_keys && count( $unit_keys ) <= 2 ) {
			$out['key'] = $unit_keys;
		}
	}
	if ( $unit_known && ! isset( $units[ (int) $pick['unit'] ] ) ) {
		$out['why'] = 'The file is labeled Unit ' . implode( ', ', array_keys( $units ) ) . ', not Unit ' . (int) $pick['unit'] . '.';
		return $out;
	}
	if ( ! $out['student'] ) {
		$out['why'] = 'No pages found for that ' . $mode . '.';
		return $out;
	}
	// The file must really be split into parts, or a missing label could hand over a whole unit as "one week".
	$parts = array();
	$days  = 0;
	foreach ( $map as $r ) {
		if ( 'student' === $r['k'] && null !== $r['w'] && ( ! $unit_known || (int) $r['u'] === (int) $pick['unit'] ) ) {
			$parts[ $r['w'] . '/' . $r['l'] . '/' . $r['d'] ] = 1;
		}
		if ( 0 === strpos( (string) $r['why'], 'Today' ) ) {
			$days++;
		}
	}
	$need = array( 'week' => 2, 'lesson' => 3, 'day' => 10 );
	if ( isset( $need[ $mode ] ) && count( $parts ) < $need[ $mode ] ) {
		$out['why'] = 'Only ' . count( $parts ) . ' part(s) found in this unit, so the labels can\'t be trusted.';
		return $out;
	}
	if ( 'day' === $mode && 0 !== $days % 5 ) {
		$out['why'] = 'Found ' . $days . ' "Today\'s Lessons" slides, not a full set of weeks.';
		return $out;
	}
	$share = $out['total'] ? count( $out['student'] ) / $out['total'] : 1;
	if ( $share > $cap ) {
		$out['why'] = 'That would be ' . round( $share * 100 ) . '% of the unit, over the ' . round( $cap * 100 ) . '% cap.';
		return $out;
	}
	$out['ok'] = true;
	return $out;
}

/** "3-6, 9" to array of 0-based indexes. */
function mmmd_fb_parse_pages( $s ) {
	$out = array();
	foreach ( preg_split( '/\s*,\s*/', trim( (string) $s ) ) as $part ) {
		if ( preg_match( '/^(\d+)\s*-\s*(\d+)$/', $part, $m ) ) {
			for ( $p = (int) $m[1]; $p <= (int) $m[2] && $p - (int) $m[1] < 500; $p++ ) {
				$out[] = $p - 1;
			}
		} elseif ( ctype_digit( $part ) ) {
			$out[] = (int) $part - 1;
		}
	}
	return array_values( array_filter( $out, function ( $x ) {
		return $x >= 0;
	} ) );
}

/** Page indexes back to "3-6, 9" (1-based). */
function mmmd_fb_pages_text( $list ) {
	$list = array_values( array_unique( array_map( 'intval', $list ) ) );
	sort( $list );
	$out = array();
	$n   = count( $list );
	for ( $i = 0; $i < $n; $i++ ) {
		$a = $list[ $i ];
		while ( $i + 1 < $n && $list[ $i + 1 ] === $list[ $i ] + 1 ) {
			$i++;
		}
		$out[] = $a === $list[ $i ] ? (string) ( $a + 1 ) : ( $a + 1 ) . '-' . ( $list[ $i ] + 1 );
	}
	return implode( ', ', $out );
}

/* -------------------------------------------------------------------------
 * Settings, storage, log
 * ---------------------------------------------------------------------- */

function mmmd_fb_opt() {
	$o = get_option( 'mmmd_fb', array() );
	return wp_parse_args( is_array( $o ) ? $o : array(), array(
		'live'      => 0,
		'lines'     => array( 'ww', 'crc', 'pfm', 'slides', 'wb' ),
		'fl_slides' => 0, // 1 = Florida slides get cut too; 0 = Florida keeps today's note.
		'over'      => '',
		'signup'    => '',
		'gs_url'    => '', // Google script that makes a one-day Google Slides copy (blank: slides come as a PDF)
		'gs_key'    => '',
	) );
}

function mmmd_fb_dir( $sub = '' ) {
	$u   = wp_upload_dir();
	$dir = trailingslashit( $u['basedir'] ) . 'mm-freebies';
	if ( ! is_dir( $dir ) ) {
		wp_mkdir_p( $dir );
		@file_put_contents( $dir . '/.htaccess', "Require all denied\nDeny from all\n" ); // phpcs:ignore
		@file_put_contents( $dir . '/index.php', "<?php // Silence.\n" ); // phpcs:ignore
	}
	if ( $sub ) {
		$dir .= '/' . $sub;
		if ( ! is_dir( $dir ) ) {
			wp_mkdir_p( $dir );
		}
	}
	return $dir;
}

function mmmd_fb_table() {
	global $wpdb;
	return $wpdb->prefix . 'mmmd_fb_picks';
}

add_action( 'init', function () {
	if ( '1' === get_option( 'mmmd_fb_db' ) ) {
		return;
	}
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$t = mmmd_fb_table();
	dbDelta( "CREATE TABLE $t (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		created datetime NOT NULL,
		line varchar(8) NOT NULL,
		who varchar(40) NOT NULL,
		grade varchar(2) NOT NULL DEFAULT '',
		ed varchar(6) NOT NULL DEFAULT '',
		unit tinyint(3) unsigned NOT NULL DEFAULT 0,
		week tinyint(3) unsigned NOT NULL DEFAULT 0,
		part tinyint(3) unsigned NOT NULL DEFAULT 0,
		status varchar(12) NOT NULL DEFAULT '',
		note varchar(255) NOT NULL DEFAULT '',
		pages smallint(5) unsigned NOT NULL DEFAULT 0,
		downloads smallint(5) unsigned NOT NULL DEFAULT 0,
		PRIMARY KEY  (id),
		KEY who_line (who, line),
		KEY created (created)
	) " . $wpdb->get_charset_collate() . ';' );
	update_option( 'mmmd_fb_db', '1', false );
} );

/* -------------------------------------------------------------------------
 * Finding the unit file
 * ---------------------------------------------------------------------- */

/** Every subscriber file of a line for a grade (from the products' Drive folders). */
function mmmd_fb_items( $line, $grade ) {
	$lines = mmmd_tw_lines();
	if ( empty( $lines[ $line ] ) ) {
		return array();
	}
	$ck = 'mmmd_fb_items3_' . $line . '_' . $grade;
	$c  = get_transient( $ck );
	if ( is_array( $c ) ) {
		return $c;
	}
	$ids = get_posts( array(
		'post_type'      => 'product',
		'post_status'    => 'publish',
		'posts_per_page' => 200,
		'fields'         => 'ids',
		'tax_query'      => array( array( 'taxonomy' => 'product_cat', 'field' => 'term_id', 'terms' => (int) $lines[ $line ]['cat'], 'include_children' => true ) ), // phpcs:ignore
		'meta_query'     => array( array( 'key' => '_mmmd_role', 'value' => 'resource' ) ), // phpcs:ignore
	) );
	if ( in_array( (string) $grade, array( 'K', '6' ), true ) ) {
		// Kindergarten and 6th grade are not in the subscription: use the shop products named for the grade.
		$ids = get_posts( array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => 200,
			'fields'         => 'ids',
			'tax_query'      => array( array( 'taxonomy' => 'product_cat', 'field' => 'term_id', 'terms' => (int) $lines[ $line ]['cat'], 'include_children' => true ) ), // phpcs:ignore
		) );
		// Some grade products sit outside the line's category (6th grade Word Work is "Spelling, Vocabulary + Grammar").
		$named = array( 'ww' => '/word\s*work|pamphlets?|spelling,?\s*vocabulary/i', 'pfm' => '/planned\s*for\s*me/i' );
		if ( isset( $named[ $line ] ) ) {
			foreach ( get_posts( array( 'post_type' => 'product', 'post_status' => 'publish', 'posts_per_page' => 500, 'fields' => 'ids' ) ) as $pid ) {
				if ( preg_match( $named[ $line ], get_the_title( $pid ) ) && ! in_array( $pid, $ids, true ) ) {
					$ids[] = $pid;
				}
			}
		}
	}
	$items = array();
	$seen  = array();
	foreach ( $ids as $pid ) {
		if ( in_array( (string) $grade, array( 'K', '6' ), true ) ) {
			$title = get_the_title( $pid );
			if ( ! preg_match( 'K' === (string) $grade ? '/kindergarten/i' : '/sixth\s*grade|6th\s*grade|grade\s*6\b/i', $title ) || preg_match( '/foundations\s*and\s*routines/i', $title ) ) {
				continue;
			}
		} else {
			$cfg = mmmd_resource_config( $pid );
			if ( ! $cfg || ! in_array( (string) $grade, $cfg['grades'], true ) ) {
				continue;
			}
		}
		$product = wc_get_product( $pid );
		if ( ! $product ) {
			continue;
		}
		$unit_meta = (string) get_post_meta( $pid, '_mmmd_unit', true );
		$r         = mmmd_product_items( $product );
		foreach ( $r['items'] as $it ) {
			if ( isset( $seen[ $it['key'] ] ) ) {
				continue;
			}
			$seen[ $it['key'] ] = 1;
			if ( '' === $it['unit'] && '' !== $unit_meta ) {
				$it['unit'] = $unit_meta; // single-unit product
			}
			if ( '' === $it['unit'] && preg_match( '/\bU(?:nit)?\s*(\d{1,2})\b/i', $it['name'], $um ) ) {
				$it['unit'] = (string) (int) $um[1];
			}
			$it['pid'] = $pid;
			$items[]   = $it;
		}
	}
	// Grades whose product only links to a master folder (6th grade Planned For Me): read that folder too.
	$extra = mmmd_fb_extra_src();
	if ( ! empty( $extra[ $line . '|' . $grade ] ) && function_exists( 'mmmd_drive_list' ) ) {
		foreach ( (array) mmmd_drive_list( $extra[ $line . '|' . $grade ] ) as $it ) {
			if ( isset( $seen[ $it['key'] ] ) ) {
				continue;
			}
			$seen[ $it['key'] ] = 1;
			$it['unit']  = '';
			$it['eds']   = function_exists( 'mmmd_edition_codes' ) ? mmmd_edition_codes( $it['name'] ) : array();
			$it['label'] = function_exists( 'mmmd_clean_file_name' ) ? mmmd_clean_file_name( $it['name'], false ) : $it['name'];
			$it['pid']   = 0;
			$items[]     = $it;
		}
	}
	set_transient( $ck, $items, 6 * HOUR_IN_SECONDS );
	return $items;
}

/** Master folders read on top of the products, by "line|grade". */
function mmmd_fb_extra_src() {
	return array( 'pfm|6' => '1aSqqQVcBg0JC-7hLbwO0XCHWA0V-JBNX' ); // 6th grade Planned For Me (the product holds a link PDF to it)
}

function mmmd_fb_is_pdf_item( $it ) {
	return 'file' === $it['type'] && preg_match( '/\.pdf$/i', $it['name'] );
}

/** Editions and units on offer for a line and grade. */
function mmmd_fb_choices( $line, $grade ) {
	$eds    = array();
	$units  = array();
	$usable = false;
	foreach ( mmmd_fb_items( $line, $grade ) as $it ) {
		if ( ! mmmd_fb_usable( $line, $it ) ) {
			continue;
		}
		$usable = true;
		foreach ( ( $it['eds'] ? $it['eds'] : mmmd_fb_known_eds( $line, $grade ) ) as $e ) {
			$eds[ $e ] = 1;
		}
		if ( '' !== $it['unit'] ) {
			$units[ (int) $it['unit'] ] = 1;
		}
	}
	$names = mmmd_edition_list();
	$own   = mmmd_fb_ed_labels( $line, $grade );
	$out   = array();
	foreach ( $names as $code => $label ) {
		if ( isset( $eds[ $code ] ) ) {
			$out[ $code ] = $own[ $code ] ?? $label;
		}
	}
	if ( ! $out && $units ) {
		$out['any'] = 'All editions';
	}
	if ( ! $units && $usable ) {
		$units = array_fill_keys( range( 1, 10 ), 1 ); // one file for the whole grade: cut by unit when picked
		if ( ! $out ) {
			$out['any'] = 'All editions';
		}
	}
	ksort( $units );
	return array( 'eds' => $out, 'units' => array_keys( $units ) );
}

/**
 * Editions for files whose names don't say, by "line|grade" or "line|*", taken from her product pages,
 * so the picker lists only the editions that exist instead of "All editions".
 */
function mmmd_fb_known_eds( $line, $grade ) {
	$map = array(
		'slides|*' => array( 'n21', 'n22', 'n26' ), // Teaching Slides: "aligned to the 2021, 2022 and 2026 Editions"
		'ww|6'     => array( 'n21', 'n22', 'n26' ), // 6th grade pamphlets use the 2021/2022/2026 words
		'wb|6'     => array( 'ca' ),                // 6th grade booklets: California Edition
		'wb|K'     => array( 'ca' ),                // Kindergarten booklets: California Edition
	);
	return $map[ $line . '|' . $grade ] ?? ( $map[ $line . '|*' ] ?? array() );
}

/** Edition names that differ from the usual list for one line and grade. */
function mmmd_fb_ed_labels( $line, $grade ) {
	$map = array(
		'wb|6' => array( 'ca' => '2017 California Edition' ),
		'wb|K' => array( 'ca' => '2017 California Edition' ),
	);
	return $map[ $line . '|' . $grade ] ?? array();
}

function mmmd_fb_usable( $line, $it ) {
	$rules = mmmd_fb_rules();
	if ( ! preg_match( $rules[ $line ]['find'], $it['name'] . ' ' . $it['group'] ) && 'pfm' !== $line ) {
		return false;
	}
	if ( 'pfm' === $line ) {
		return ! preg_match( '/download\s*link/i', $it['name'] ) && ( '' !== $it['unit'] || ( 'file' === $it['type'] && preg_match( '/\.(pdf|pptx)$/i', $it['name'] ) ) );
	}
	if ( 'slides' === $line ) {
		return ( 'export' === $it['type'] && 'presentation' === $it['doc'] ) || mmmd_fb_is_pdf_item( $it );
	}
	if ( 'wb' === $line && mmmd_fb_is_pptx_item( $it ) ) {
		$o = mmmd_fb_opt();
		return ! empty( $o['gs_url'] ) && ! empty( $o['gs_key'] ); // her Google script turns these into PDFs
	}
	return mmmd_fb_is_pdf_item( $it );
}

function mmmd_fb_is_pptx_item( $it ) {
	return 'file' === $it['type'] && preg_match( '/\.pptx$/i', $it['name'] );
}

/** Calls her Google script. Returns the decoded answer, or null. */
function mmmd_fb_gscript( $payload, $timeout = 150 ) {
	$o = mmmd_fb_opt();
	if ( empty( $o['gs_url'] ) || empty( $o['gs_key'] ) ) {
		return null;
	}
	// Google answers the POST with a redirect that must be fetched with GET, so follow it by hand.
	$resp = wp_remote_post( $o['gs_url'], array(
		'timeout'     => $timeout,
		'redirection' => 0,
		'headers'     => array( 'Content-Type' => 'application/json' ),
		'body'        => wp_json_encode( array_merge( array( 'key' => $o['gs_key'] ), $payload ) ),
	) );
	$loc = is_wp_error( $resp ) ? '' : (string) wp_remote_retrieve_header( $resp, 'location' );
	if ( $loc && preg_match( '#^https://script\.google(usercontent)?\.com/#', $loc ) ) {
		$resp = wp_remote_get( $loc, array( 'timeout' => 60, 'redirection' => 3 ) );
	}
	if ( is_wp_error( $resp ) ) {
		return array( 'ok' => false, 'why' => $resp->get_error_message() );
	}
	$j = json_decode( (string) wp_remote_retrieve_body( $resp ), true );
	return is_array( $j ) ? $j : array( 'ok' => false, 'why' => 'no answer' );
}

/**
 * The files for a pick: array( 'main' => item, 'key' => item|null ) or for pfm array( 'files' => items ).
 */
function mmmd_fb_find( $line, $grade, $ed, $unit ) {
	$cands = array();
	$whole = array(); // whole-grade files (no unit), used only when there is no unit file
	foreach ( mmmd_fb_items( $line, $grade ) as $it ) {
		if ( ! mmmd_fb_usable( $line, $it ) ) {
			continue;
		}
		if ( $it['eds'] && 'any' !== $ed && ! in_array( $ed, $it['eds'], true ) ) {
			continue;
		}
		if ( (string) (int) $unit === (string) $it['unit'] ) {
			$cands[] = $it;
		} elseif ( '' === $it['unit'] ) {
			$whole[] = $it;
		}
	}
	$is_whole = false;
	if ( ! $cands ) {
		$cands    = $whole;
		$is_whole = (bool) $whole;
	}
	if ( 'pfm' === $line ) {
		// Unit files with no planning templates among them (Kindergarten's newer editions have only anchor charts
		// per unit): the templates come cut from that edition's whole-grade PowerPoint.
		$extra = array();
		if ( ! $is_whole && $cands && ! array_filter( $cands, function ( $c ) {
			return ! preg_match( '/anchor|extension|notes|how\s*to\s*use|terms/i', $c['name'] );
		} ) ) {
			foreach ( $whole as $w ) {
				if ( $w['eds'] && mmmd_fb_is_pptx_item( $w ) ) {
					$extra[] = $w;
				}
			}
		}
		return $cands ? array( 'files' => $cands, 'whole' => $is_whole, 'extra' => $extra ) : null;
	}
	$main = array();
	$key  = array();
	foreach ( $cands as $it ) {
		if ( preg_match( '/\bkeys?\b/i', $it['name'] ) && ! preg_match( '/\+\s*answer\s*key|and\s+answer\s*key/i', $it['name'] ) ) {
			$key[] = $it;
		} else {
			$main[] = $it;
		}
	}
	if ( ! $main ) {
		return null;
	}
	// Prefer the most specific edition, then full page booklets, then PDFs over slides decks for slides.
	usort( $main, function ( $a, $b ) use ( $line ) {
		$pref = 'wb' === $line ? '/booklet/i' : '/full\s*page/i'; // writing: the booklet file, which is labeled by week
		$sa   = count( $a['eds'] ) * 10 - ( preg_match( $pref, $a['name'] ) && ! ( 'wb' === $line && preg_match( '/full\s*page/i', $a['name'] ) ) ? 5 : 0 );
		$sb   = count( $b['eds'] ) * 10 - ( preg_match( $pref, $b['name'] ) && ! ( 'wb' === $line && preg_match( '/full\s*page/i', $b['name'] ) ) ? 5 : 0 );
		if ( 'wb' === $line ) {
			$sa += mmmd_fb_is_pptx_item( $a ) ? 2 : 0; // a ready PDF beats a PowerPoint that must be converted
			$sb += mmmd_fb_is_pptx_item( $b ) ? 2 : 0;
		}
		if ( 'slides' === $line ) {
			$sa += 'export' === $a['type'] ? 0 : 1;
			$sb += 'export' === $b['type'] ? 0 : 1;
		}
		return $sa - $sb;
	} );
	// A Drive shortcut can't be downloaded: remember same-named files in other folders to try instead.
	$all  = mmmd_fb_items( $line, $grade );
	$alts = function ( $it ) use ( $all ) {
		if ( ! $it ) {
			return $it;
		}
		$it['alts'] = array();
		foreach ( $all as $o ) {
			if ( 'file' === $o['type'] && $o['id'] !== $it['id'] && $o['name'] === $it['name'] ) {
				$it['alts'][] = $o;
			}
		}
		return $it;
	};
	return array( 'main' => $alts( $main[0] ), 'key' => $alts( $key ? $key[0] : null ) );
}

/* -------------------------------------------------------------------------
 * Fetching, mapping, cutting (cached on the server)
 * ---------------------------------------------------------------------- */

/** Local copy of a Drive file as a PDF (kept 7 days). Returns path or WP_Error. */
function mmmd_fb_fetch( $it ) {
	$r = mmmd_fb_fetch_one( $it );
	if ( is_wp_error( $r ) && 'file' === $it['type'] ) {
		foreach ( (array) ( $it['alts'] ?? array() ) as $alt ) {
			$a = mmmd_fb_fetch_one( $alt );
			if ( ! is_wp_error( $a ) ) {
				return $a;
			}
		}
	}
	return $r;
}

function mmmd_fb_fetch_one( $it, $want = 'pdf' ) {
	$path = mmmd_fb_dir( 'src' ) . '/' . preg_replace( '/[^A-Za-z0-9_-]/', '', $it['id'] ) . '.' . $want;
	// Checked against Drive once a day, so updated files (like redesigned slides) come through on their own.
	// The file keeps its date when Drive's copy is unchanged, so its maps and cut files stay good.
	$chk = $path . '.chk';
	if ( file_exists( $path ) && filesize( $path ) > 0 && max( filemtime( $path ), file_exists( $chk ) ? filemtime( $chk ) : 0 ) > time() - DAY_IN_SECONDS ) {
		return $path;
	}
	if ( 'export' === $it['type'] ) {
		$url = 'https://docs.google.com/presentation/d/' . rawurlencode( $it['id'] ) . '/export/pdf';
	} elseif ( 'pdf' === $want && mmmd_fb_is_pptx_item( $it ) ) {
		// A PowerPoint booklet: her Google script saves a PDF of it (once per version), which is downloaded here.
		$j = mmmd_fb_gscript( array( 'action' => 'pdf', 'id' => $it['id'] ), 200 );
		if ( empty( $j['ok'] ) || empty( $j['id'] ) || ! preg_match( '/^[A-Za-z0-9_-]{20,}$/', (string) $j['id'] ) ) {
			return new WP_Error( 'fetch', 'Could not turn the booklet into a PDF (' . ( $j['why'] ?? 'script not set up' ) . ').' );
		}
		$url = 'https://drive.usercontent.google.com/download?id=' . rawurlencode( $j['id'] ) . '&export=download&confirm=t';
		$it['rk'] = '';
	} else {
		$url = 'https://drive.usercontent.google.com/download?id=' . rawurlencode( $it['id'] ) . '&export=download&confirm=t';
	}
	if ( ! empty( $it['rk'] ) ) {
		$url .= '&resourcekey=' . rawurlencode( $it['rk'] ); // older Drive files need their resource key
	}
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 300 ); // phpcs:ignore
	}
	$tmp  = $path . '.part';
	$resp = wp_remote_get( $url, array( 'timeout' => 240, 'redirection' => 10, 'stream' => true, 'filename' => $tmp, 'user-agent' => 'Mozilla/5.0 (compatible; MarkersAndMinions)' ) );
	if ( is_wp_error( $resp ) || 200 !== (int) wp_remote_retrieve_response_code( $resp ) || ! file_exists( $tmp ) || ! filesize( $tmp ) ) {
		@unlink( $tmp ); // phpcs:ignore
		return new WP_Error( 'fetch', 'Could not download the unit file from Drive (' . ( is_wp_error( $resp ) ? $resp->get_error_message() : 'HTTP ' . wp_remote_retrieve_response_code( $resp ) ) . ').' );
	}
	$fh   = fopen( $tmp, 'rb' ); // phpcs:ignore
	$head = $fh ? fread( $fh, 1024 ) : ''; // phpcs:ignore
	if ( $fh ) {
		fclose( $fh ); // phpcs:ignore
	}
	if ( false === strpos( (string) $head, 'pdf' === $want ? '%PDF-' : 'PK' ) ) {
		$what = preg_match( '~<title>(.*?)</title>~is', (string) $head, $tm ) ? wp_strip_all_tags( $tm[1] ) : substr( preg_replace( '/[^ -~]+/', ' ', (string) $head ), 0, 60 );
		@unlink( $tmp ); // phpcs:ignore
		return new WP_Error( 'fetch', 'Drive did not send a ' . strtoupper( $want ) . ' (the file may not be shared, or it is a shortcut). Drive sent: ' . trim( $what ) );
	}
	if ( file_exists( $path ) && md5_file( $path ) === md5_file( $tmp ) ) {
		@unlink( $tmp ); // phpcs:ignore
		@touch( $chk ); // phpcs:ignore
		return $path;
	}
	rename( $tmp, $path );
	@touch( $chk ); // phpcs:ignore
	return $path;
}

/** Page texts and labels of a file, cached next to the file. */
function mmmd_fb_map_file( $path, $mode, $all_key = false, $ref = null ) {
	// "lesson2": page labels saved before the sample answer page fix are not reused.
	$mp = $path . '.' . ( 'lesson' === $mode ? 'lesson2' : $mode ) . ( $all_key ? '.key' : '' ) . '.json';
	if ( file_exists( $mp ) && filemtime( $mp ) >= filemtime( $path ) ) {
		$j = json_decode( (string) file_get_contents( $mp ), true ); // phpcs:ignore
		if ( is_array( $j ) && isset( $j['map'] ) && ( ! $all_key || ! empty( $j['matched'] ) || ! $ref ) ) {
			return $j;
		}
	}
	if ( function_exists( 'wp_raise_memory_limit' ) ) {
		wp_raise_memory_limit( 'mmmd_fb' );
	}
	$pdf   = MMMD_Pdf::from_file( $path );
	$texts = array();
	$n     = $pdf->page_count();
	for ( $i = 0; $i < $n; $i++ ) {
		$texts[] = $pdf->page_text( $i );
	}
	$map = mmmd_fb_build_map( $texts, $mode, $all_key, $ref );
	$j   = array( 'map' => $map, 'texts' => $texts, 'pages' => $n, 'matched' => (bool) $ref );
	file_put_contents( $mp, wp_json_encode( $j ) ); // phpcs:ignore
	return $j;
}

/* -------------------------------------------------------------------------
 * One file for the whole grade (6th grade Planned For Me): cut out the picked unit
 * ---------------------------------------------------------------------- */

/**
 * Which unit each page or slide belongs to (0 = the opening pages before Unit 1).
 * A page starting "Unit 3", "Unit 3 Week 1" or just "3 <unit question>" opens that unit.
 * A page that opens the same way as an earlier unit's first page but forgot its number is the next unit.
 */
function mmmd_fb_unit_of_pages( $texts, $slides = false ) {
	$out   = array();
	$cur   = 0;
	$opens = array();
	$sn    = array(); // slides: the unit each slide names, worked out first
	if ( $slides ) {
		$wk = array();
		foreach ( array_values( $texts ) as $i => $t ) {
			$t        = trim( preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( (string) $t ), ENT_QUOTES ) ) );
			$t        = preg_replace( '/^(?:\x{00A9}|\(c\))?\s*markers\s*(?:and|&)\s*minions\s*/iu', '', $t );
			$head     = substr( $t, 0, 160 );
			$sn[ $i ] = 0;
			$wk[ $i ] = 0;
			if ( preg_match( '/^unit\s*(\d{1,2})\s+week\s*(\d)?/i', $head, $m ) || preg_match( '/^(\d{1,2})\s+\p{Lu}/u', $head, $m ) ) {
				$sn[ $i ] = (int) $m[1];
				$wk[ $i ] = isset( $m[2] ) ? (int) $m[2] : 0;
			} elseif ( preg_match( '/\bunit\s*(\d{1,2})\s+week\s*(\d)\b/i', $t, $m ) ) {
				// Kindergarten's week slides put their heading after the day boxes.
				$sn[ $i ] = (int) $m[1];
				$wk[ $i ] = (int) $m[2];
			}
		}
		// A slide naming no unit just before a unit's Week 1 slide is that unit's overview.
		foreach ( $sn as $i => $n ) {
			if ( ! $n && isset( $sn[ $i + 1 ] ) && 1 === $wk[ $i + 1 ] && $i > 0 ) {
				$sn[ $i ] = $sn[ $i + 1 ];
			}
		}
	}
	foreach ( array_values( $texts ) as $i => $t ) {
		$t    = trim( preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( (string) $t ), ENT_QUOTES ) ) );
		$t    = preg_replace( '/^(?:\x{00A9}|\(c\))?\s*markers\s*(?:and|&)\s*minions\s*/iu', '', $t ); // the copyright line
		$head = substr( $t, 0, 160 );
		$n    = 0;
		if ( $slides ) {
			$n = $sn[ $i ];
		} elseif ( preg_match( '/^(?:\S+\s+){0,4}?unit\s*(\d{1,2})\b(?!\s+(?-i:[a-z]))/i', $head, $m ) ) { // not "Unit 2 connection!"
			$n = (int) $m[1];
		}
		$sig = strtolower( implode( ' ', array_slice( explode( ' ', preg_replace( '/\bunit\s*\d{1,2}\b\s*/i', '', $head ) ), 0, 8 ) ) );
		if ( $n >= 1 && $n <= 12 ) {
			if ( $n !== $cur ) {
				$opens[ $sig ] = 1;
			}
			$cur = $n;
		} elseif ( ! $slides && $cur && strlen( $sig ) > 20 && isset( $opens[ $sig ] ) ) {
			$cur++;
		}
		$out[] = $cur;
	}
	return $out;
}

/**
 * How many opening pages or slides are the full-year intro (at most the first 2): the thank-you page with the
 * table of contents and digital stickers, then the "How do I use the Markers and Minions resources?" page,
 * which is one picture with no words. The first page must say so in its own words; the second goes when it
 * says so too or has no words at all. Never the whole file.
 */
function mmmd_fb_intro_count( $texts ) {
	$n = 0;
	foreach ( array_slice( array_values( $texts ), 0, 2 ) as $t ) {
		$t = trim( preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( (string) $t ), ENT_QUOTES ) ) );
		if ( preg_match( '/table\s*of\s*contents|thank\s*you\s*for\s*using\s*this\s*resource|how\s*do\s*i\s*use\s*the\s*markers|digital\s*\W?\s*stickers/iu', $t ) ) {
			$n++;
		} elseif ( $n && ! preg_match( '/\p{L}{2,}/u', $t ) ) {
			$n++; // the "How do I use" page is a picture
		} else {
			break;
		}
	}
	return $n < count( $texts ) ? $n : 0;
}

/** One-unit Planned For Me files without the full-year intro pages: local trimmed copies, or the file as it is. */
function mmmd_fb_pfm_trim( $files ) {
	$out = array();
	foreach ( $files as $it ) {
		$is_pdf = (bool) preg_match( '/\.pdf$/i', (string) $it['name'] );
		$is_ppt = (bool) preg_match( '/\.pptx$/i', (string) $it['name'] );
		$new    = null;
		if ( ( $is_pdf || $is_ppt ) && 'file' === $it['type'] ) {
			try {
				if ( $is_ppt ) {
					$dest = mmmd_fb_pptx_cut( $it, 0, false );
					if ( $dest ) {
						$new = array( 'path' => $dest, 'mime' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation' );
					}
				} else {
					$src = mmmd_fb_fetch_one( $it, 'pdf' );
					if ( ! is_wp_error( $src ) ) {
						$mj   = mmmd_fb_map_file( $src, 'unit' );
						$drop = mmmd_fb_intro_count( $mj['texts'] );
						if ( $drop ) {
							$dest = mmmd_fb_dir( 'out' ) . '/' . md5( 'pfmtrim|' . $it['id'] . '|' . filemtime( $src ) . '|' . $drop ) . '.pdf';
							if ( ! file_exists( $dest ) ) {
								$pdf   = MMMD_Pdf::from_file( $src );
								$picks = array();
								for ( $p = $drop; $p < count( $mj['texts'] ); $p++ ) {
									$picks[] = array( $pdf, $p );
								}
								file_put_contents( $dest . '.part', MMMD_Pdf::cut( $picks, preg_replace( '/\.pdf$/i', '', (string) $it['name'] ) ) ); // phpcs:ignore
								rename( $dest . '.part', $dest );
							}
							$new = array( 'path' => $dest, 'mime' => 'application/pdf' );
						}
					}
				}
			} catch ( \Throwable $e ) {
				$new = null;
			}
		}
		if ( $new ) {
			$it = array_merge( $it, array( 'type' => 'local', 'path' => $new['path'], 'mime' => $new['mime'], 'key' => 'l:' . md5( $new['path'] ), 'trimmed' => 1 ) );
		}
		$out[] = $it;
	}
	return $out;
}

/** Local copies of the picked unit from whole-grade files: cut PDFs and a cut PowerPoint. */
function mmmd_fb_pfm_cut( $files, $grade, $unit ) {
	$out = array();
	foreach ( $files as $it ) {
		$is_pdf = (bool) preg_match( '/\.pdf$/i', $it['name'] );
		$is_ppt = (bool) preg_match( '/\.pptx$/i', $it['name'] );
		if ( ( ! $is_pdf && ! $is_ppt ) || 'file' !== $it['type'] ) {
			continue;
		}
		$base = trim( preg_replace( '/\s*\(.*?\)\s*/', ' ', preg_replace( '/\.(pdf|pptx)$/i', '', (string) $it['label'] ) ) );
		$base = trim( preg_replace( '/\bunits?\s*1\s*-\s*10\b|\b20\d\d(?:[_ +]20\d\d)*\b|\bPFM\b/i', '', $base ) );
		$base = trim( preg_replace( '/\s{2,}/', ' ', preg_replace( '/\bkinder(garten)?\b/i', '', $base ) ) );
		if ( $is_ppt && ! preg_match( '/planned\s*for\s*me/i', $base ) ) {
			$base = trim( 'Planned For Me ' . $base );
		}
		$name = ( 'K' === $grade ? 'Kindergarten' : 'Grade ' . $grade ) . ' Unit ' . $unit . ' ' . $base . ' (free sample)';
		try {
			if ( $is_pdf ) {
				$src = mmmd_fb_fetch( $it );
				if ( is_wp_error( $src ) ) {
					continue;
				}
				$mj    = mmmd_fb_map_file( $src, 'unit' );
				$units = mmmd_fb_unit_of_pages( $mj['texts'] );
				$pages = array_keys( array_filter( $units, function ( $u ) use ( $unit ) {
					return $u === $unit;
				} ) );
				if ( ! $pages || count( $pages ) > 0.25 * count( $units ) ) {
					continue; // the unit wasn't found, or the cut would be too big
				}
				$dest = mmmd_fb_dir( 'out' ) . '/' . md5( 'pfmcut|' . $it['id'] . '|' . filemtime( $src ) . '|' . implode( ',', $pages ) ) . '.pdf';
				if ( ! file_exists( $dest ) ) {
					$pdf   = MMMD_Pdf::from_file( $src );
					$picks = array();
					foreach ( $pages as $p ) {
						$picks[] = array( $pdf, $p );
					}
					file_put_contents( $dest . '.part', MMMD_Pdf::cut( $picks, $name ) ); // phpcs:ignore
					rename( $dest . '.part', $dest );
				}
				$out[] = array( 'type' => 'local', 'path' => $dest, 'name' => $name . '.pdf', 'label' => $name . '.pdf', 'mime' => 'application/pdf', 'key' => 'l:' . md5( $dest ), 'unit' => (string) $unit, 'eds' => array() );
			} else {
				$dest = mmmd_fb_pptx_cut( $it, $unit );
				if ( $dest ) {
					$out[] = array( 'type' => 'local', 'path' => $dest, 'name' => $name . '.pptx', 'label' => $name . '.pptx', 'mime' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation', 'key' => 'l:' . md5( $dest ), 'unit' => (string) $unit, 'eds' => array() );
				}
			}
		} catch ( \Throwable $e ) {
			continue;
		}
	}
	return $out;
}

/** A copy of a whole-grade PowerPoint holding only its opening slides and the picked unit. Returns the path or ''. */
function mmmd_fb_pptx_cut( $it, $unit, $whole = true ) {
	if ( ! class_exists( 'ZipArchive' ) ) {
		return '';
	}
	$src = mmmd_fb_fetch_one( $it, 'pptx' );
	if ( is_wp_error( $src ) ) {
		return '';
	}
	$zin = new ZipArchive();
	if ( true !== $zin->open( $src ) ) {
		return '';
	}
	$pres = (string) $zin->getFromName( 'ppt/presentation.xml' );
	$prel = (string) $zin->getFromName( 'ppt/_rels/presentation.xml.rels' );
	$zin->close();
	if ( ! preg_match_all( '/<p:sldId\b[^>]*?\bid="(\d+)"[^>]*?\br:id="(rId\d+)"[^>]*\/>/', $pres, $sm, PREG_SET_ORDER ) ) {
		return '';
	}
	$targets = array();
	if ( preg_match_all( '/<Relationship\b[^>]*\/>/', $prel, $rm ) ) {
		foreach ( $rm[0] as $r ) {
			if ( preg_match( '/\bId="(rId\d+)"/', $r, $a ) && preg_match( '/\bTarget="([^"]+)"/', $r, $b ) ) {
				$targets[ $a[1] ] = $b[1];
			}
		}
	}
	$zin->open( $src );
	$order = array();
	$texts = array();
	foreach ( $sm as $m ) {
		if ( empty( $targets[ $m[2] ] ) ) {
			$zin->close();
			return '';
		}
		$part    = 'ppt/' . ltrim( $targets[ $m[2] ], '/' );
		$order[] = array( 'sid' => $m[1], 'rid' => $m[2], 'part' => $part, 'file' => basename( $part ) );
		$x       = (string) $zin->getFromName( $part );
		$texts[] = preg_match_all( '/<a:t(?:\s[^>]*)?>([^<]*)<\/a:t>/', $x, $tm ) ? implode( ' ', $tm[1] ) : '';
	}
	$zin->close();
	$keep = array();
	if ( $whole ) {
		// Only the picked unit's slides: the opening slides (thank-you, table of contents, how to use) are for the full-year file.
		$units = mmmd_fb_unit_of_pages( $texts, true );
		foreach ( $order as $i => $o ) {
			if ( $unit === $units[ $i ] ) {
				$keep[ $o['file'] ] = 1;
			}
		}
		if ( ! $keep || count( $keep ) > 0.3 * count( $order ) + 2 ) {
			return '';
		}
	} else {
		// A one-unit file: drop the opening slides that belong to the full-year file (her ask, Nov 17).
		$drop = mmmd_fb_intro_count( $texts );
		if ( ! $drop ) {
			return '';
		}
		foreach ( $order as $i => $o ) {
			if ( $i >= $drop ) {
				$keep[ $o['file'] ] = 1;
			}
		}
	}
	$dest = mmmd_fb_dir( 'out' ) . '/' . md5( 'pptcut|' . $it['id'] . '|' . filemtime( $src ) . '|' . implode( ',', array_keys( $keep ) ) ) . '.pptx';
	if ( file_exists( $dest ) ) {
		return $dest;
	}
	if ( ! copy( $src, $dest . '.part' ) ) {
		return '';
	}
	$z = new ZipArchive();
	if ( true !== $z->open( $dest . '.part' ) ) {
		@unlink( $dest . '.part' ); // phpcs:ignore
		return '';
	}
	$gone     = array(); // part names (ppt/...) taken out
	$gone_ids = array();
	foreach ( $order as $o ) {
		if ( isset( $keep[ $o['file'] ] ) ) {
			continue;
		}
		$gone[]     = $o['part'];
		$gone_ids[] = $o['sid'];
		$pres       = preg_replace( '/<p:sldId\b[^>]*?\bid="' . $o['sid'] . '"[^>]*\/>/', '', $pres );
		$prel       = preg_replace( '/<Relationship\b[^>]*\bId="' . $o['rid'] . '"[^>]*\/>/', '', $prel );
		$srel       = 'ppt/slides/_rels/' . $o['file'] . '.rels';
		$rx         = (string) $z->getFromName( $srel );
		if ( preg_match_all( '/Target="\.\.\/notesSlides\/([^"]+)"/', $rx, $nm ) ) {
			foreach ( $nm[1] as $nf ) {
				$gone[] = 'ppt/notesSlides/' . $nf;
				$z->deleteName( 'ppt/notesSlides/_rels/' . $nf . '.rels' );
			}
		}
		$z->deleteName( $srel );
	}
	foreach ( $gone_ids as $gid ) {
		$pres = preg_replace( '/<p14:sldId\b[^>]*\bid="' . $gid . '"[^>]*\/>/', '', $pres ); // sections
	}
	foreach ( $gone as $g ) {
		$z->deleteName( $g );
	}
	// Kept slides that link to removed slides (a table of contents): drop those links.
	foreach ( $order as $o ) {
		if ( ! isset( $keep[ $o['file'] ] ) ) {
			continue;
		}
		$srel = 'ppt/slides/_rels/' . $o['file'] . '.rels';
		$rx   = (string) $z->getFromName( $srel );
		$sx   = (string) $z->getFromName( $o['part'] );
		$hit  = false;
		if ( preg_match_all( '/<Relationship\b[^>]*\/>/', $rx, $rm2 ) ) {
			foreach ( $rm2[0] as $r ) {
				if ( preg_match( '/\bTarget="(?:\.\.\/slides\/)?(slide\d+\.xml)"/', $r, $t ) && ! isset( $keep[ $t[1] ] ) && preg_match( '/\bId="(rId\d+)"/', $r, $ri ) ) {
					$rx  = str_replace( $r, '', $rx );
					$sx  = preg_replace( '/<a:hlink(?:Click|Hover)\b[^>]*\br:id="' . $ri[1] . '"[^>]*\/>/', '', $sx );
					$sx  = preg_replace( '/<a:hlink(?:Click|Hover)\b[^>]*\br:id="' . $ri[1] . '"[^>]*>.*?<\/a:hlink(?:Click|Hover)>/s', '', $sx );
					$hit = true;
				}
			}
		}
		if ( $hit ) {
			$z->addFromString( $srel, $rx );
			$z->addFromString( $o['part'], $sx );
		}
	}
	$ct = (string) $z->getFromName( '[Content_Types].xml' );
	foreach ( $gone as $g ) {
		$ct = preg_replace( '/<Override\b[^>]*\bPartName="\/' . preg_quote( $g, '/' ) . '"[^>]*\/>/', '', $ct );
	}
	// Pictures used only by removed slides go too (read from the original, minus the removed parts' links).
	$dropped = array();
	foreach ( $gone as $g ) {
		$dropped[ dirname( $g ) . '/_rels/' . basename( $g ) . '.rels' ] = 1;
	}
	$used  = array();
	$media = array();
	$zo    = new ZipArchive();
	if ( true === $zo->open( $src ) ) {
		for ( $i = 0; $i < $zo->numFiles; $i++ ) {
			$nm2 = (string) $zo->getNameIndex( $i );
			if ( '.rels' === substr( $nm2, -5 ) && ! isset( $dropped[ $nm2 ] ) && preg_match_all( '/Target="(?:\.\.\/)*media\/([^"]+)"/', (string) $zo->getFromName( $nm2 ), $mm ) ) {
				foreach ( $mm[1] as $mf ) {
					$used[ $mf ] = 1;
				}
			}
		}
		for ( $i = 0; $i < $zo->numFiles; $i++ ) {
			$nm2 = (string) $zo->getNameIndex( $i );
			if ( 0 === strpos( $nm2, 'ppt/media/' ) && ! isset( $used[ substr( $nm2, 10 ) ] ) ) {
				$media[] = $nm2;
			}
		}
		$zo->close();
	}
	foreach ( $media as $mf ) {
		$z->deleteName( $mf );
		$ct = preg_replace( '/<Override\b[^>]*\bPartName="\/' . preg_quote( $mf, '/' ) . '"[^>]*\/>/', '', $ct );
	}
	$app = (string) $z->getFromName( 'docProps/app.xml' );
	if ( $app ) {
		$app = preg_replace( '/<Slides>\d+<\/Slides>/', '<Slides>' . count( $keep ) . '</Slides>', $app );
		$app = preg_replace( '/<Notes>\d+<\/Notes>/', '<Notes>' . count( $keep ) . '</Notes>', $app );
		$z->addFromString( 'docProps/app.xml', $app );
	}
	$z->addFromString( 'ppt/presentation.xml', $pres );
	$z->addFromString( 'ppt/_rels/presentation.xml.rels', $prel );
	$z->addFromString( '[Content_Types].xml', $ct );
	if ( ! $z->close() ) {
		@unlink( $dest . '.part' ); // phpcs:ignore
		return '';
	}
	rename( $dest . '.part', $dest );
	return $dest;
}

/** Saved fixes from the admin screen: "ww 4 n26 2 1 : 3-6 | 10-11" or "... : off". */
function mmmd_fb_overrides() {
	$out = array();
	foreach ( preg_split( '/\r?\n/', (string) mmmd_fb_opt()['over'] ) as $ln ) {
		if ( preg_match( '/^\s*(ww|crc|pfm|slides|wb)\s+([K1-6])\s+([a-z0-9]+)\s+(\d{1,2})\s+(\d)(?:\s+(\d{1,2}))?\s*:\s*(.+?)\s*$/i', $ln, $m ) ) {
			$k = strtolower( $m[1] ) . '|' . strtoupper( $m[2] ) . '|' . strtolower( $m[3] ) . '|' . (int) $m[4] . '|' . (int) $m[5] . '|' . ( '' !== $m[6] ? (int) $m[6] : 0 );
			if ( preg_match( '/^off$/i', $m[7] ) ) {
				$out[ $k ] = 'off';
			} else {
				$parts     = explode( '|', $m[7] );
				$out[ $k ] = array( mmmd_fb_parse_pages( $parts[0] ), isset( $parts[1] ) ? mmmd_fb_parse_pages( $parts[1] ) : array() );
			}
		}
	}
	return $out;
}

function mmmd_fb_names() {
	return array(
		'ww'     => 'Word Work Pamphlet',
		'crc'    => 'Close Reading Companion',
		'pfm'    => 'Planned For Me',
		'slides' => 'Teaching Slides',
		'wb'     => 'Writing Booklet',
	);
}

/**
 * Work out a pick end to end. Returns array(
 *   'status' => ok | fallback, 'why' => text, 'file' => local cut path (ok, cut lines), 'files' => items (pfm),
 *   'name' => download name, 'pages' => n, 'detail' => for the admin preview )
 */
function mmmd_fb_prepare( $line, $grade, $ed, $unit, $week, $part, $preview = false ) {
	$rules = mmmd_fb_rules();
	$R     = $rules[ $line ];
	$fail  = function ( $why, $detail = array() ) {
		return array( 'status' => 'fallback', 'why' => $why, 'detail' => $detail );
	};
	if ( ! in_array( (string) $grade, array( 'K', '1', '2', '3', '4', '5', '6' ), true ) ) {
		return $fail( 'Unknown grade.' );
	}
	if ( 'slides' === $line && 0 === strpos( $ed, 'fl' ) && ! mmmd_fb_opt()['fl_slides'] ) {
		return $fail( 'Florida slides keep the original note.' );
	}
	$found = mmmd_fb_find( $line, $grade, $ed, $unit );
	if ( ! $found ) {
		return $fail( 'No unit file found for that grade, edition and unit.' );
	}
	if ( 'pfm' === $line ) {
		$files = $found['files'];
		if ( ! empty( $found['whole'] ) ) {
			$files = mmmd_fb_pfm_cut( $files, $grade, (int) $unit );
			if ( ! $files ) {
				return $fail( 'That unit could not be found in the grade files.', array( 'files' => $found['files'] ) );
			}
		} else {
			$files = mmmd_fb_pfm_trim( $files );
			if ( ! empty( $found['extra'] ) ) {
				$files = array_merge( mmmd_fb_pfm_cut( $found['extra'], $grade, (int) $unit ), $files );
			}
		}
		return array( 'status' => 'ok', 'why' => '', 'files' => $files, 'pages' => 0, 'name' => '', 'detail' => array( 'files' => $files ) );
	}
	$okey = $line . '|' . $grade . '|' . $ed . '|' . (int) $unit . '|' . (int) $week . '|' . ( 'week' === $R['mode'] ? 0 : (int) $part );
	$over = mmmd_fb_overrides();
	if ( isset( $over[ $okey ] ) && 'off' === $over[ $okey ] ) {
		return $fail( 'Turned off in the fixes list.' );
	}
	$main = mmmd_fb_fetch( $found['main'] );
	if ( is_wp_error( $main ) ) {
		return $fail( $main->get_error_message(), array( 'main' => $found['main'] ) );
	}
	$mode   = $R['mode'];
	$detail = array( 'main' => $found['main'], 'key' => $found['key'] );
	try {
		$mj   = mmmd_fb_map_file( $main, $mode );
		if ( 'wb' === $line && preg_match( '/booklet/i', $found['main']['name'] ) && ! preg_match( '/full\s*page/i', $found['main']['name'] ) ) {
			$mj['map'] = mmmd_fb_wb_position( $mj['map'], $mj['texts'] );
		}
		if ( 'ww' === $line && '' === (string) $found['main']['unit'] ) {
			$mj['map'] = mmmd_fb_grade_position( $mj['map'] ); // one unlabeled file for the whole grade (6th grade)
		}
		$kj   = null;
		$kpth = null;
		if ( $R['key'] && $found['key'] ) {
			$kpth = mmmd_fb_fetch( $found['key'] );
			if ( ! is_wp_error( $kpth ) ) {
				$kj = mmmd_fb_map_file( $kpth, $mode, true, mmmd_fb_ref( $mj['map'], $mj['texts'] ) );
				if ( 'ww' === $line && '' === (string) $found['key']['unit'] ) {
					$kj['map'] = mmmd_fb_grade_position( $kj['map'], true );
				}
			} else {
				$kpth = null;
			}
		}
		$pick = array( 'unit' => (int) $unit, 'week' => (int) $week, 'lesson' => (int) $part, 'day' => (int) $part );
		if ( isset( $over[ $okey ] ) ) {
			$sel = array( 'student' => $over[ $okey ][0], 'key' => array(), 'total' => $mj['pages'], 'ok' => true, 'why' => 'Fixed by hand' );
			$kp  = $over[ $okey ][1];
		} else {
			$sel = mmmd_fb_select( $mj['map'], $pick, $mode, $R['cap'] );
			$kp  = array();
			if ( $kj ) {
				$ks = mmmd_fb_select( $kj['map'], $pick, $mode, 1 );
				$kp = array_merge( $ks['student'], $ks['key'] );
			}
		}
		$detail['map']   = $mj['map'];
		$detail['texts'] = $preview ? $mj['texts'] : array();
		$detail['kmap']  = $kj ? $kj['map'] : null;
		$detail['sel']   = $sel;
		$detail['kp']    = $kp;
		if ( ! $sel['ok'] ) {
			return $fail( $sel['why'], $detail );
		}
		if ( ! $R['key'] ) {
			$sel['key'] = array(); // this line is given without its answer key
			$kp         = array();
			$detail['sel'] = $sel;
			$detail['kp']  = $kp;
		}
		$names = mmmd_fb_names();
		$label = 'Grade ' . $grade . ' Unit ' . (int) $unit . ' Week ' . (int) $week;
		if ( 'lesson' === $mode ) {
			$label .= ( in_array( (string) $grade, array( '1', '2' ), true ) ? ' Day ' : ' Lesson ' ) . (int) $part; // K-2 companions go by day
		} elseif ( 'day' === $mode ) {
			$label .= ' Day ' . (int) $part;
		}
		$label .= ' ' . $names[ $line ] . ' (free sample)';
		$hash = md5( $okey . '|' . $found['main']['id'] . '|' . filemtime( $main ) . '|' . implode( ',', $sel['student'] ) . '|' . implode( ',', $sel['key'] ) . '|' . implode( ',', $kp ) );
		$out  = mmmd_fb_dir( 'out' ) . '/' . $hash . '.pdf';
		if ( ! file_exists( $out ) ) {
			$src   = MMMD_Pdf::from_file( $main );
			$picks = array();
			foreach ( array_merge( $sel['student'], $sel['key'] ) as $p ) {
				$picks[] = array( $src, $p );
			}
			if ( $kp && $kpth ) {
				$ksrc = MMMD_Pdf::from_file( $kpth );
				foreach ( $kp as $p ) {
					$picks[] = array( $ksrc, $p );
				}
			}
			file_put_contents( $out . '.part', MMMD_Pdf::cut( $picks, $label ) ); // phpcs:ignore
			rename( $out . '.part', $out );
		}
		$pages = count( $sel['student'] ) + count( $sel['key'] ) + count( $kp );
		return array( 'status' => 'ok', 'why' => '', 'file' => $out, 'name' => $label . '.pdf', 'pages' => $pages, 'detail' => $detail, 'src' => $found['main'], 'label' => $label );
	} catch ( MMMD_Pdf_Error $e ) {
		return $fail( 'The PDF could not be read: ' . $e->getMessage(), $detail );
	} catch ( \Throwable $e ) {
		return $fail( 'Something went wrong cutting the file.', $detail );
	}
}

/** Lessons found in a week of a Close Reading file (for the lesson picker). */
function mmmd_fb_lessons( $grade, $ed, $unit, $week ) {
	$found = mmmd_fb_find( 'crc', $grade, $ed, $unit );
	if ( ! $found ) {
		return array();
	}
	$path = mmmd_fb_fetch( $found['main'] );
	if ( is_wp_error( $path ) ) {
		return array();
	}
	try {
		$j = mmmd_fb_map_file( $path, 'lesson' );
	} catch ( \Throwable $e ) {
		return array();
	}
	$out = array();
	foreach ( $j['map'] as $r ) {
		if ( 'student' === $r['k'] && (int) $r['w'] === (int) $week && ( null === $r['u'] || (int) $r['u'] === (int) $unit ) && $r['l'] ) {
			$out[ (int) $r['l'] ] = 1;
		}
	}
	ksort( $out );
	return array_keys( $out );
}

/* -------------------------------------------------------------------------
 * Who is picking, limits, links
 * ---------------------------------------------------------------------- */

function mmmd_fb_who( $k ) {
	$k = preg_replace( '/[^0-9]/', '', (string) $k );
	if ( strlen( $k ) >= 5 && strlen( $k ) <= 14 ) {
		return 'k' . $k;
	}
	return '';
}

function mmmd_fb_link( $pick_id, $n = 0 ) {
	$payload = 'fb|' . (int) $pick_id . '|' . (int) $n . '|' . ( time() + 2 * HOUR_IN_SECONDS );
	return add_query_arg( array( 'mm_fb' => mmmd_b64e( $payload ), 'sig' => mmmd_sign( $payload ) ), home_url( '/' ) );
}

/* The download itself: a cut PDF, or one Planned For Me file. */
add_action( 'template_redirect', function () {
	if ( empty( $_GET['mm_fb'] ) || empty( $_GET['sig'] ) ) { // phpcs:ignore
		return;
	}
	$payload = mmmd_b64d( sanitize_text_field( wp_unslash( $_GET['mm_fb'] ) ) ); // phpcs:ignore
	$sig     = sanitize_text_field( wp_unslash( $_GET['sig'] ) ); // phpcs:ignore
	$parts   = explode( '|', (string) $payload );
	if ( 4 !== count( $parts ) || 'fb' !== $parts[0] || ! hash_equals( mmmd_sign( $payload ), $sig ) ) {
		mmmd_stop( 'This freebie link is not valid.', 'Freebie' );
	}
	if ( time() > (int) $parts[3] ) {
		mmmd_stop( 'This freebie link has expired. Go back to the email and click the link again to get a fresh one.', 'Freebie' );
	}
	global $wpdb;
	$row = $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM ' . mmmd_fb_table() . ' WHERE id = %d', (int) $parts[1] ) ); // phpcs:ignore
	if ( ! $row || 'ok' !== $row->status ) {
		mmmd_stop( 'This freebie link is not valid.', 'Freebie' );
	}
	$res = mmmd_fb_prepare( $row->line, $row->grade, $row->ed, $row->unit, $row->week, $row->part );
	if ( 'ok' !== $res['status'] ) {
		$L = mmmd_tw_lines()[ $row->line ];
		wp_redirect( $L['file'] ); // phpcs:ignore
		exit;
	}
	$wpdb->query( $wpdb->prepare( 'UPDATE ' . mmmd_fb_table() . ' SET downloads = downloads + 1 WHERE id = %d', (int) $row->id ) ); // phpcs:ignore
	if ( 'slides' === $row->line && 99 === (int) $parts[2] ) {
		$gid = mmmd_fb_gcopy( $res );
		if ( $gid ) {
			wp_redirect( 'https://docs.google.com/presentation/d/' . rawurlencode( $gid ) . '/copy' ); // phpcs:ignore
			exit;
		}
	}
	if ( 'pfm' === $row->line ) {
		$n = (int) $parts[2];
		if ( empty( $res['files'][ $n ] ) ) {
			mmmd_stop( 'This freebie link is not valid.', 'Freebie' );
		}
		$f = $res['files'][ $n ];
		if ( 'local' === $f['type'] && ! empty( $f['path'] ) && file_exists( $f['path'] ) ) {
			while ( ob_get_level() ) {
				ob_end_clean();
			}
			nocache_headers();
			header( 'Content-Type: ' . $f['mime'] );
			header( 'Content-Disposition: attachment; filename="' . str_replace( '"', '', $f['name'] ) . '"' );
			header( 'Content-Length: ' . filesize( $f['path'] ) );
			header( 'X-Robots-Tag: noindex, nofollow' );
			readfile( $f['path'] ); // phpcs:ignore
			exit;
		}
		mmmd_stream_google( $f );
	}
	while ( ob_get_level() ) {
		ob_end_clean();
	}
	nocache_headers();
	header( 'Content-Type: application/pdf' );
	header( 'Content-Disposition: attachment; filename="' . str_replace( '"', '', $res['name'] ) . '"' );
	header( 'Content-Length: ' . filesize( $res['file'] ) );
	header( 'X-Robots-Tag: noindex, nofollow' );
	readfile( $res['file'] ); // phpcs:ignore
	exit;
}, 1 );

/**
 * A Google Slides copy holding only the picked day, made once by her Google script and reused.
 * Returns the copy's file id, or '' (then the day comes as a PDF).
 */
function mmmd_fb_gcopy( $res ) {
	$o = mmmd_fb_opt();
	if ( empty( $o['gs_url'] ) || empty( $o['gs_key'] ) || empty( $res['src'] ) || 'export' !== $res['src']['type'] || empty( $res['detail']['sel']['student'] ) ) {
		return '';
	}
	$pages = array_values( array_map( 'intval', $res['detail']['sel']['student'] ) );
	$sp    = mmmd_fb_dir( 'src' ) . '/' . preg_replace( '/[^A-Za-z0-9_-]/', '', $res['src']['id'] ) . '.pdf';
	$ver   = file_exists( $sp ) ? filemtime( $sp ) : 0; // a redesigned deck gets fresh copies
	$ck    = md5( $res['src']['id'] . '|' . implode( ',', $pages ) . ( $ver ? '|' . $ver : '' ) );
	$made  = get_option( 'mmmd_fb_gcopies', array() );
	if ( ! is_array( $made ) ) {
		$made = array();
	}
	if ( ! empty( $made[ $ck ] ) ) {
		return $made[ $ck ];
	}
	if ( get_transient( 'mmmd_fb_gfail2_' . $ck ) ) {
		return '';
	}
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 300 ); // phpcs:ignore
	}
	$j = mmmd_fb_gscript( array( 'id' => $res['src']['id'], 'pages' => $pages, 'title' => (string) $res['label'] ) );
	if ( empty( $j['ok'] ) || empty( $j['id'] ) || ! preg_match( '/^[A-Za-z0-9_-]{20,}$/', (string) $j['id'] ) ) {
		set_transient( 'mmmd_fb_gfail2_' . $ck, $j['why'] ?? 'no answer', 10 * MINUTE_IN_SECONDS );
		return '';
	}
	$made         = get_option( 'mmmd_fb_gcopies', array() );
	$made         = is_array( $made ) ? $made : array();
	$made[ $ck ]  = $j['id'];
	update_option( 'mmmd_fb_gcopies', $made, false );
	return $j['id'];
}

/* -------------------------------------------------------------------------
 * REST: choices and picks
 * ---------------------------------------------------------------------- */

function mmmd_fb_active( $line, $force = false ) {
	$o = mmmd_fb_opt();
	if ( ! in_array( $line, (array) $o['lines'], true ) ) {
		return false;
	}
	return $o['live'] || ( $force && current_user_can( 'manage_woocommerce' ) );
}

add_action( 'rest_api_init', function () {
	register_rest_route( 'mm/v1', '/fb/opts', array(
		'methods'             => 'GET',
		'permission_callback' => '__return_true',
		'callback'            => function ( $req ) {
			$line  = (string) $req->get_param( 'line' );
			$grade = strtoupper( (string) $req->get_param( 'grade' ) );
			$rules = mmmd_fb_rules();
			if ( empty( $rules[ $line ] ) ) {
				return new WP_Error( 'bad', 'bad line', array( 'status' => 400 ) );
			}
			$out = array();
			if ( in_array( $grade, array( 'K', '1', '2', '3', '4', '5', '6' ), true ) ) {
				$out = mmmd_fb_choices( $line, $grade );
				if ( 'crc' === $line && $req->get_param( 'week' ) ) {
					$out['lessons'] = mmmd_fb_lessons( $grade, sanitize_key( $req->get_param( 'ed' ) ), (int) $req->get_param( 'unit' ), (int) $req->get_param( 'week' ) );
				}
			}
			$res = rest_ensure_response( $out );
			$res->header( 'Cache-Control', 'no-store' );
			return $res;
		},
	) );
	register_rest_route( 'mm/v1', '/fb/pick', array(
		'methods'             => 'POST',
		'permission_callback' => '__return_true',
		'callback'            => 'mmmd_fb_rest_pick',
	) );
} );

/**
 * Emails that give a fresh pick, by the link's ?from= key. A pick made from one of these never uses up the
 * teacher's one Five Days pick, and an earlier pick never blocks it (Toluca, Dec 21 2026). One new pick per email.
 */
function mmmd_fb_emails() {
	return array(
		'crc-u1' => 'crc', // Aug: Unit 1 Close Reading
		'pfm-u1' => 'pfm', // Aug: Unit 1 free set
		'ww-u1'  => 'ww',  // Sep: Unit 1 Word Work
		'sl-u3'  => 'slides', // Oct: Unit 3 Teaching Slides
		'crc-u3' => 'crc', // Oct: Unit 3 Close Reading
		'ww-u4'  => 'ww',  // Nov: Unit 4 Word Work
		'crc-u5' => 'crc', // Dec: Unit 5 Close Reading
	);
}

function mmmd_fb_rest_pick( $req ) {
	global $wpdb;
	$t     = mmmd_fb_table();
	$lines = mmmd_tw_lines();
	$rules = mmmd_fb_rules();
	$line  = (string) $req->get_param( 'line' );
	if ( empty( $rules[ $line ] ) ) {
		return new WP_Error( 'bad', 'bad line', array( 'status' => 400 ) );
	}
	$who = mmmd_fb_who( $req->get_param( 'k' ) );
	if ( ! $who && current_user_can( 'manage_woocommerce' ) ) {
		$who = 'u' . get_current_user_id();
	}
	if ( ! $who ) {
		return array( 'signup' => true );
	}
	$grade = strtoupper( substr( preg_replace( '/[^0-9Kk]/', '', (string) $req->get_param( 'grade' ) ), 0, 1 ) );
	$ed    = sanitize_key( $req->get_param( 'ed' ) );
	$unit  = max( 0, min( 12, (int) $req->get_param( 'unit' ) ) );
	$week  = max( 0, min( 6, (int) $req->get_param( 'week' ) ) );
	$part  = 'week' === $rules[ $line ]['mode'] || 'unit' === $rules[ $line ]['mode'] ? 0 : max( 0, min( 30, (int) $req->get_param( 'part' ) ) );
	if ( 'unit' === $rules[ $line ]['mode'] ) {
		$week = 0;
	}
	$fallback = array( 'fallback' => true, 'file' => $lines[ $line ]['file'] );
	$from     = sanitize_key( $req->get_param( 'from' ) );
	$emails   = mmmd_fb_emails();
	$tag      = isset( $emails[ $from ] ) && $emails[ $from ] === $line ? 'email:' . $from : '';
	$scope    = $tag ? "note = '" . esc_sql( $tag ) . "'" : "note NOT LIKE 'email:%%'"; // each email counts on its own; %% because this goes through prepare()
	// Same pick again: give the same file.
	$same = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $t WHERE who = %s AND line = %s AND grade = %s AND ed = %s AND unit = %d AND week = %d AND part = %d AND status = 'ok' ORDER BY id DESC LIMIT 1", $who, $line, $grade, $ed, $unit, $week, $part ) ); // phpcs:ignore
	if ( ! $same ) {
		$used = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM $t WHERE who = %s AND line = %s AND status = 'ok' AND $scope", $who, $line ) ); // phpcs:ignore
		if ( $used >= MMMD_FB_PICKS_PER_LINE && 0 !== strpos( $who, 'u' ) ) {
			$last = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $t WHERE who = %s AND line = %s AND status = 'ok' AND $scope ORDER BY id DESC LIMIT 1", $who, $line ) ); // phpcs:ignore
			return array( 'limit' => true, 'last' => $last ? array( 'grade' => $last->grade, 'ed' => $last->ed, 'unit' => (int) $last->unit, 'week' => (int) $last->week, 'part' => (int) $last->part, 'link' => mmmd_fb_link( $last->id ) ) : null );
		}
		$ip  = 'fbip_' . md5( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '' ); // phpcs:ignore
		$ipn = (int) get_transient( $ip );
		if ( $ipn >= 15 && 0 !== strpos( $who, 'u' ) ) {
			return array( 'limit' => true, 'last' => null );
		}
		set_transient( $ip, $ipn + 1, DAY_IN_SECONDS );
	}
	$res = mmmd_fb_prepare( $line, $grade, $ed, $unit, $week, $part );
	if ( $same && 'ok' === $res['status'] ) {
		$id = (int) $same->id;
	} else {
		$wpdb->insert( $t, array( // phpcs:ignore
			'created' => current_time( 'mysql', true ),
			'line'    => $line,
			'who'     => $who,
			'grade'   => $grade,
			'ed'      => $ed,
			'unit'    => $unit,
			'week'    => $week,
			'part'    => $part,
			'status'  => $res['status'],
			'note'    => 'ok' === $res['status'] ? $tag : substr( (string) $res['why'], 0, 255 ),
			'pages'   => (int) $res['pages'],
		) );
		$id = (int) $wpdb->insert_id;
	}
	if ( 'ok' !== $res['status'] ) {
		return $fallback;
	}
	if ( 'pfm' === $line ) {
		$files = array();
		foreach ( $res['files'] as $n => $it ) {
			$files[] = array( 'name' => $it['label'], 'link' => mmmd_fb_link( $id, $n ) );
		}
		return array( 'files' => $files );
	}
	if ( 'slides' === $line && mmmd_fb_gcopy( $res ) ) {
		return array( 'link' => mmmd_fb_link( $id, 99 ), 'gslides' => true, 'pages' => (int) $res['pages'] );
	}
	return array( 'link' => mmmd_fb_link( $id ), 'pages' => (int) $res['pages'] );
}

/* -------------------------------------------------------------------------
 * The picker on the freebie page (used by [mm_freebie] in tripwire.php)
 * ---------------------------------------------------------------------- */

function mmmd_fb_picker_html( $line ) {
	$L     = mmmd_tw_lines()[ $line ];
	$R     = mmmd_fb_rules()[ $line ];
	$names = mmmd_fb_names();
	$what  = array(
		'ww'     => 'one week of pamphlets plus the answer key',
		'crc'    => 'one lesson',
		'pfm'    => 'a whole unit',
		'slides' => mmmd_fb_opt()['gs_url'] ? 'one day of slides as a Google Slides copy' : 'one day of slides',
		'wb'     => 'one week of the writing booklet',
	);
	$cfg = array(
		'line'   => $line,
		'mode'   => $R['mode'],
		'opts'   => rest_url( 'mm/v1/fb/opts' ),
		'pick'   => rest_url( 'mm/v1/fb/pick' ),
		'nonce'  => wp_create_nonce( 'wp_rest' ),
		'file'   => $L['file'],
		'form'   => 'https://app.kit.com/forms/' . MMMD_FB_KIT_FORM . '/subscriptions',
	);
	ob_start();
	?>
	<div class="mmfp" style="max-width:560px;margin:0 auto;padding:22px 18px;background:#F4FAFA;border-radius:18px;text-align:center">
		<p style="font-size:20px;font-weight:800;margin:0 0 4px;color:#22302f">Pick the week you're teaching</p>
		<p style="margin:0 0 16px;color:#3a4747">You'll get <?php echo esc_html( $what[ $line ] ); ?> of the <?php echo esc_html( $L['name'] ); ?>, for the unit you're on right now.</p>
		<?php if ( 'slides' === $line ) : ?>
		<p style="margin:-8px 0 16px;color:#3a4747;font-size:14px">These slides go with the 2021, 2022 and 2026 editions. They do not work with the Florida editions.</p>
		<?php endif; ?>
		<div class="mmfp-f" style="display:grid;grid-template-columns:1fr 1fr;gap:10px;text-align:left">
			<label>Grade<select data-k="grade"><option value="">Choose</option><option value="K">Kindergarten</option><option>1</option><option>2</option><option>3</option><option>4</option><option>5</option><option value="6">6</option></select></label>
			<label>Edition<select data-k="ed" disabled><option value="">Choose</option></select></label>
			<label>Unit<select data-k="unit" disabled><option value="">Choose</option></select></label>
			<?php if ( 'unit' !== $R['mode'] ) : ?>
			<label>Week<select data-k="week" disabled><option value="">Choose</option><option>1</option><option>2</option><option>3</option></select></label>
			<?php endif; ?>
			<?php if ( 'lesson' === $R['mode'] ) : ?>
			<label><span data-pl>Lesson</span><select data-k="part" disabled><option value="">Choose</option></select></label>
			<?php elseif ( 'day' === $R['mode'] ) : ?>
			<label>Day<select data-k="part" disabled><option value="">Choose</option><option>1</option><option>2</option><option>3</option><option>4</option><option>5</option></select></label>
			<?php endif; ?>
		</div>
		<button type="button" class="mmfp-go" disabled style="margin-top:16px;background:#397E83;color:#fff;font-weight:700;padding:14px 26px;border:0;border-radius:999px;cursor:pointer">Get my freebie</button>
		<p class="mmfp-msg" style="margin:14px 0 0;color:#3a4747" aria-live="polite"></p>
		<div class="mmfp-out" style="margin-top:10px"></div>
		<form class="mmfp-sign" action="<?php echo esc_url( $cfg['form'] ); ?>" method="post" target="mmfp-kit" style="display:none;margin-top:14px">
			<p style="margin:0 0 10px">Your freebies come by email. Pop your name and email in and we'll send the first one right away.</p>
			<input name="fields[first_name]" type="text" placeholder="First name" aria-label="First name" required style="margin:4px">
			<input name="email_address" type="email" placeholder="Email" aria-label="Email" required style="margin:4px">
			<button type="submit" style="margin:4px;background:#ED758A;color:#fff;border:0;border-radius:999px;padding:10px 18px;font-weight:700">Send my freebies</button>
		</form>
		<iframe name="mmfp-kit" title="Sign up" style="display:none" tabindex="-1"></iframe>
	</div>
	<style>.mmfp label{display:flex;flex-direction:column;font-weight:700;font-size:14px;color:#22302f;gap:4px}.mmfp select{padding:9px;border-radius:10px;border:1px solid #cfe3e3;font-size:16px;background:#fff}.mmfp-go[disabled]{opacity:.5;cursor:default}@media(max-width:480px){.mmfp-f{grid-template-columns:1fr!important}}</style>
	<script>(function(){
	var C=<?php echo wp_json_encode( $cfg ); ?>,box=document.currentScript.previousElementSibling.previousElementSibling,q=new URLSearchParams(location.search),k=q.get('k')||'';
	var S={},sel=function(n){return box.querySelector('select[data-k="'+n+'"]')},msg=box.querySelector('.mmfp-msg'),out=box.querySelector('.mmfp-out'),go=box.querySelector('.mmfp-go');
	var saved={};try{saved=JSON.parse(localStorage.getItem('mmfp')||'{}')}catch(e){}
	function opts(s,list,keep){var o='<option value="">Choose</option>';list.forEach(function(x){o+='<option value="'+x[0]+'">'+x[1]+'</option>'});s.innerHTML=o;s.disabled=!list.length;if(keep&&list.some(function(x){return String(x[0])===String(keep)})){s.value=keep}}
	var none=false;
	function ready(){var need=['grade','ed','unit'];if(C.mode!=='unit')need.push('week');if(C.mode==='lesson'||C.mode==='day')need.push('part');var g=sel('grade').value;go.disabled=!(none&&g||need.every(function(n){return sel(n)&&sel(n).value}))}
	function get(u){return fetch(u,{credentials:'same-origin',headers:{'X-WP-Nonce':C.nonce}}).then(function(r){return r.json()})}
	function grade(){var g=sel('grade').value;out.innerHTML='';msg.textContent='';none=false;['ed','unit','week','part'].forEach(function(n){if(sel(n)){sel(n).disabled=true}});if(!g){ready();return}
		msg.textContent='Loading...';get(C.opts+'?line='+C.line+'&grade='+g).then(function(d){msg.textContent='';var e=[];for(var c in (d.eds||{}))e.push([c,d.eds[c]]);if(!e.length||!(d.units||[]).length){none=true;msg.textContent='For this grade we have one sample ready for you. Tap the button to get it.';ready();return}opts(sel('ed'),e,saved.ed);if(e.length===1)sel('ed').value=e[0][0];opts(sel('unit'),(d.units||[]).map(function(u){return[u,'Unit '+u]}),saved.unit||q.get('unit'));if(sel('week')){sel('week').disabled=false;var wk=saved.week||q.get('week');if(/^[1-3]$/.test(wk||''))sel('week').value=wk}if(C.mode==='day'){sel('part').disabled=false}lessons();ready()}).catch(function(){msg.textContent='Something went wrong. Please refresh and try again.'})}
	function lessons(){if(C.mode!=='lesson')return;var p=sel('part');var pl=box.querySelector('[data-pl]');if(pl)pl.textContent=['1','2'].indexOf(sel('grade').value)>-1?'Day':'Lesson';p.disabled=true;if(!(sel('ed').value&&sel('unit').value&&sel('week').value)){ready();return}msg.textContent='Finding the lessons...';get(C.opts+'?line=crc&grade='+sel('grade').value+'&ed='+sel('ed').value+'&unit='+sel('unit').value+'&week='+sel('week').value).then(function(d){msg.textContent='';opts(p,(d.lessons||[]).map(function(l){return[l,(['1','2'].indexOf(sel('grade').value)>-1?'Day ':'Lesson ')+l]}));if(!(d.lessons||[]).length){msg.textContent='We couldn\'t list the lessons for that week. Tap the button and we\'ll send the sample instead.';p.innerHTML='<option value="0">Sample</option>';p.value='0';p.disabled=true}ready()})}
	sel('grade').addEventListener('change',function(){saved={};grade()});
	['ed','unit','week'].forEach(function(n){if(sel(n))sel(n).addEventListener('change',function(){lessons();ready()})});
	if(sel('part'))sel('part').addEventListener('change',ready);
	go.addEventListener('click',function(){var g=sel('grade').value;var body={line:C.line,k:k,from:q.get('from')||'',grade:g};['ed','unit','week','part'].forEach(function(n){if(sel(n))body[n]=sel(n).value});
		if(none){out.innerHTML='<a href="'+C.file+'" target="_blank" rel="noopener" style="display:inline-block;background:#397E83;color:#fff;font-weight:700;padding:14px 26px;border-radius:999px;text-decoration:none">Download my freebie</a>';return}
		try{localStorage.setItem('mmfp',JSON.stringify({grade:g,ed:body.ed,unit:body.unit,week:body.week}))}catch(e){}
		go.disabled=true;msg.textContent='Getting your pages ready. This can take a minute...';out.innerHTML='';
		fetch(C.pick,{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json','X-WP-Nonce':C.nonce},body:JSON.stringify(body)}).then(function(r){return r.json()}).then(function(d){go.disabled=false;msg.textContent='';
			function btn(h,t){return '<a href="'+h+'" style="display:inline-block;margin:4px;background:#397E83;color:#fff;font-weight:700;padding:12px 22px;border-radius:999px;text-decoration:none">'+t+'</a>'}
			if(d.signup){box.querySelector('.mmfp-sign').style.display='block';return}
			if(d.limit){msg.textContent='You\'ve already picked yours for this one.';if(d.last&&d.last.link)out.innerHTML=btn(d.last.link,'Download my freebie again');return}
			if(d.fallback){out.innerHTML=btn(d.file,'Download my freebie');return}
			if(d.files){out.innerHTML=d.files.map(function(f){return btn(f.link,f.name)}).join('');return}
			if(d.gslides){out.innerHTML=btn(d.link,'Make my Google Slides copy');msg.textContent='Your day of slides is ready. Google will ask you to make a copy in your own Drive.';return}
			if(d.link){out.innerHTML=btn(d.link,'Download my freebie');location.href=d.link}
		}).catch(function(){go.disabled=false;msg.textContent='Something went wrong. Please try again.'})});
	box.querySelector('.mmfp-sign').addEventListener('submit',function(){var f=this;setTimeout(function(){f.innerHTML='<p>You\'re in! Check your inbox for your first freebie.</p>'},400)});
	if(saved.grade){sel('grade').value=saved.grade;grade()}
	})();</script>
	<?php
	return ob_get_clean();
}

/* -------------------------------------------------------------------------
 * Admin: WooCommerce > Freebie Picks
 * ---------------------------------------------------------------------- */

add_action( 'admin_menu', function () {
	add_submenu_page( 'woocommerce', 'Freebie Picks', 'Freebie Picks', 'manage_woocommerce', 'mmmd-freebie-picks', 'mmmd_fb_admin' );
}, 60 );

add_action( 'admin_post_mmmd_fb_save', function () {
	if ( ! current_user_can( 'manage_woocommerce' ) ) {
		wp_die( 'Not allowed', 403 );
	}
	check_admin_referer( 'mmmd_fb_save' );
	$o              = mmmd_fb_opt();
	$o['live']      = empty( $_POST['live'] ) ? 0 : 1; // phpcs:ignore
	$o['fl_slides'] = empty( $_POST['fl_slides'] ) ? 0 : 1; // phpcs:ignore
	$o['lines']     = array_values( array_intersect( array_keys( mmmd_fb_rules() ), array_map( 'sanitize_key', (array) wp_unslash( $_POST['lines'] ?? array() ) ) ) ); // phpcs:ignore
	$o['over']      = sanitize_textarea_field( wp_unslash( $_POST['over'] ?? '' ) ); // phpcs:ignore
	$o['gs_url']    = esc_url_raw( trim( wp_unslash( $_POST['gs_url'] ?? '' ) ) ); // phpcs:ignore
	if ( isset( $_POST['gs_key'] ) && '' !== trim( wp_unslash( $_POST['gs_key'] ) ) ) { // phpcs:ignore
		$o['gs_key'] = sanitize_text_field( wp_unslash( $_POST['gs_key'] ) ); // phpcs:ignore
	}
	update_option( 'mmmd_fb', $o, false );
	if ( ! empty( $_POST['clear'] ) ) { // phpcs:ignore
		foreach ( array_merge( glob( mmmd_fb_dir( 'out' ) . '/*.pdf' ), glob( mmmd_fb_dir( 'out' ) . '/*.pptx' ) ) as $f ) {
			@unlink( $f ); // phpcs:ignore
		}
		foreach ( array_merge( glob( mmmd_fb_dir( 'src' ) . '/*.pdf' ), glob( mmmd_fb_dir( 'src' ) . '/*.json' ), glob( mmmd_fb_dir( 'src' ) . '/*.pptx' ), glob( mmmd_fb_dir( 'src' ) . '/*.chk' ) ) as $f ) {
			@unlink( $f ); // phpcs:ignore
		}
		global $wpdb;
		$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient%mmmd_fb_items%'" ); // phpcs:ignore
		foreach ( array_keys( mmmd_fb_rules() ) as $l ) {
			foreach ( array( 'K', '1', '2', '3', '4', '5', '6' ) as $gr ) {
				delete_transient( 'mmmd_fb_items3_' . $l . '_' . $gr ); // also clears a memory cache
			}
		}
	}
	wp_safe_redirect( admin_url( 'admin.php?page=mmmd-freebie-picks&saved=1' ) );
	exit;
} );

/* Owner: clear one person's picks so they can pick again (used for testing). */
add_action( 'admin_post_mmmd_fb_reset', function () {
	if ( ! current_user_can( 'manage_woocommerce' ) ) {
		wp_die( 'Not allowed', 403 );
	}
	check_admin_referer( 'mmmd_fb_reset' );
	global $wpdb;
	$who = mmmd_fb_who( isset( $_POST['kid'] ) ? sanitize_text_field( wp_unslash( $_POST['kid'] ) ) : '' ); // phpcs:ignore
	$n   = $who ? (int) $wpdb->delete( mmmd_fb_table(), array( 'who' => $who ) ) : 0; // phpcs:ignore
	// Also lifts today's 15-pick limit for this computer's internet address, so she can test again.
	delete_transient( 'fbip_' . md5( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '' ) ); // phpcs:ignore
	wp_safe_redirect( admin_url( 'admin.php?page=mmmd-freebie-picks&reset=' . $n ) );
	exit;
} );

/* Owner download of a preview cut (no limits, nothing logged). */
add_action( 'admin_post_mmmd_fb_cut', function () {
	if ( ! current_user_can( 'manage_woocommerce' ) ) {
		wp_die( 'Not allowed', 403 );
	}
	$g   = function ( $k ) {
		return isset( $_GET[ $k ] ) ? sanitize_text_field( wp_unslash( $_GET[ $k ] ) ) : ''; // phpcs:ignore
	};
	$res = mmmd_fb_prepare( sanitize_key( $g( 'line' ) ), strtoupper( $g( 'grade' ) ), sanitize_key( $g( 'ed' ) ), (int) $g( 'unit' ), (int) $g( 'week' ), (int) $g( 'part' ) );
	if ( 'ok' !== $res['status'] || empty( $res['file'] ) ) {
		wp_die( esc_html( 'No cut: ' . $res['why'] ) );
	}
	nocache_headers();
	header( 'Content-Type: application/pdf' );
	header( 'Content-Disposition: inline; filename="' . str_replace( '"', '', $res['name'] ) . '"' );
	readfile( $res['file'] ); // phpcs:ignore
	exit;
} );

/* Check one pick for the "check every unit" table (owner only, JSON). */
add_action( 'wp_ajax_mmmd_fb_check', function () {
	if ( ! current_user_can( 'manage_woocommerce' ) ) {
		wp_send_json_error();
	}
	check_ajax_referer( 'mmmd_fb_check' );
	$g    = function ( $k ) {
		return isset( $_POST[ $k ] ) ? sanitize_text_field( wp_unslash( $_POST[ $k ] ) ) : ''; // phpcs:ignore
	};
	$line = sanitize_key( $g( 'line' ) );
	$grd  = strtoupper( $g( 'grade' ) );
	if ( 'items' === $g( 'what' ) ) {
		$o = array();
		foreach ( mmmd_fb_items( $line, $grd ) as $it ) {
			$o[] = array( 'n' => $it['name'], 'u' => $it['unit'], 'e' => implode( ',', $it['eds'] ), 't' => $it['type'], 'ok' => mmmd_fb_usable( $line, $it ) ? 1 : 0 );
		}
		wp_send_json_success( $o );
	}
	if ( 'list' === $g( 'what' ) ) {
		$c = mmmd_fb_choices( $line, $grd );
		wp_send_json_success( array( 'eds' => array_keys( $c['eds'] ), 'units' => $c['units'] ) );
	}
	$R    = mmmd_fb_rules()[ $line ];
	$rows = array();
	$weeks = 'unit' === $R['mode'] ? array( 0 ) : array( 1, 2, 3 );
	foreach ( $weeks as $w ) {
		$part = 'week' === $R['mode'] || 'unit' === $R['mode'] ? 0 : 1;
		$lsn  = array();
		if ( 'lesson' === $R['mode'] ) {
			$lsn  = mmmd_fb_lessons( $grd, sanitize_key( $g( 'ed' ) ), (int) $g( 'unit' ), $w );
			$part = $lsn ? $lsn[0] : 1;
		}
		$res  = mmmd_fb_prepare( $line, $grd, sanitize_key( $g( 'ed' ) ), (int) $g( 'unit' ), $w, $part );
		$d    = $res['detail'];
		$row  = array( 'week' => $w . ( $lsn ? ' (lessons ' . implode( ', ', $lsn ) . '; shown: ' . $part . ')' : ( 'day' === $R['mode'] ? ' day 1' : '' ) ), 'status' => $res['status'], 'why' => $res['why'], 'file' => isset( $d['main']['name'] ) ? $d['main']['name'] : '', 'key' => isset( $d['key']['name'] ) ? $d['key']['name'] : '' );
		if ( isset( $d['sel'] ) ) {
			$row['pages']  = mmmd_fb_pages_text( $d['sel']['student'] );
			$row['keyp']   = mmmd_fb_pages_text( array_merge( $d['sel']['key'] ) ) . ( $d['kp'] ? ' + key file ' . mmmd_fb_pages_text( $d['kp'] ) : '' );
			$row['of']     = count( $d['map'] );
			$row['share']  = $d['sel']['total'] ? round( 100 * count( $d['sel']['student'] ) / $d['sel']['total'] ) : 0;
		}
		if ( 'pfm' === $line && ! empty( $d['files'] ) ) {
			$row['pages'] = count( $d['files'] ) . ' files';
		}
		$rows[] = $row;
	}
	wp_send_json_success( $rows );
} );

function mmmd_fb_admin() {
	global $wpdb;
	$o     = mmmd_fb_opt();
	$rules = mmmd_fb_rules();
	$lines = mmmd_tw_lines();
	$t     = mmmd_fb_table();
	$g     = function ( $k, $d = '' ) {
		return isset( $_GET[ $k ] ) ? sanitize_text_field( wp_unslash( $_GET[ $k ] ) ) : $d; // phpcs:ignore
	};
	echo '<div class="wrap"><h1>Freebie Picks</h1>';
	if ( $g( 'saved' ) ) {
		echo '<div class="notice notice-success"><p>Saved.</p></div>';
	}
	// Settings.
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	wp_nonce_field( 'mmmd_fb_save' );
	echo '<input type="hidden" name="action" value="mmmd_fb_save">';
	echo '<table class="form-table"><tr><th>Live</th><td><label><input type="checkbox" name="live" value="1" ' . checked( $o['live'], 1, false ) . '> Show the picker on the freebie pages for everyone</label><p class="description">Off: the freebie pages work exactly as before. A test page can use [mm_freebie line="ww" pick="yes"], which only you see while this is off.</p></td></tr>';
	echo '<tr><th>Lines</th><td>';
	foreach ( $rules as $k => $r ) {
		echo '<label style="margin-right:14px"><input type="checkbox" name="lines[]" value="' . esc_attr( $k ) . '" ' . checked( in_array( $k, (array) $o['lines'], true ), true, false ) . '> ' . esc_html( $lines[ $k ]['name'] ) . '</label>';
	}
	echo '</td></tr><tr><th>Florida slides</th><td><label><input type="checkbox" name="fl_slides" value="1" ' . checked( $o['fl_slides'], 1, false ) . '> Cut Florida slides too (off: Florida keeps today\'s note)</label></td></tr>';
	echo '<tr><th>Fixes</th><td><textarea name="over" rows="5" cols="70" style="font-family:monospace">' . esc_textarea( $o['over'] ) . '</textarea><p class="description">One per line: line grade edition unit week [lesson or day] : pages | key pages. Example: <code>ww 4 n26 2 1 : 3-6 | 2-3</code> or <code>crc 3 fl26 5 2 7 : off</code> to send the original freebie. Editions: ' . esc_html( implode( ', ', array_keys( mmmd_edition_list() ) ) ) . '.</p></td></tr>';
	echo '<tr><th>Google Slides copies</th><td><input name="gs_url" size="70" placeholder="Google script web app address" value="' . esc_attr( $o['gs_url'] ) . '"><br><input name="gs_key" size="40" placeholder="' . ( $o['gs_key'] ? 'Secret is saved (type to change)' : 'Secret' ) . '" value=""><p class="description">When set, a Teaching Slides pick gives a Google Slides copy of that day. Blank or if the script fails: the day comes as a PDF.</p></td></tr>';
	echo '<tr><th>Start over</th><td><label><input type="checkbox" name="clear" value="1"> Forget downloaded unit files and cuts (after files change in Drive)</label></td></tr></table>';
	submit_button( 'Save' );
	echo '</form>';

	// Preview one pick.
	$pl = sanitize_key( $g( 'line', 'ww' ) );
	echo '<hr><h2>Preview a cut</h2><form method="get"><input type="hidden" name="page" value="mmmd-freebie-picks">';
	echo '<select name="line">';
	foreach ( $lines as $k => $L ) {
		echo '<option value="' . esc_attr( $k ) . '" ' . selected( $pl, $k, false ) . '>' . esc_html( $L['name'] ) . '</option>';
	}
	echo '</select> Grade <input name="grade" size="2" value="' . esc_attr( $g( 'grade', '4' ) ) . '"> Edition <select name="ed">';
	foreach ( mmmd_edition_list() as $c => $n ) {
		echo '<option value="' . esc_attr( $c ) . '" ' . selected( $g( 'ed', 'n26' ), $c, false ) . '>' . esc_html( $n ) . '</option>';
	}
	echo '</select> Unit <input name="unit" size="2" value="' . esc_attr( $g( 'unit', '1' ) ) . '"> Week <input name="week" size="2" value="' . esc_attr( $g( 'week', '1' ) ) . '"> Lesson or day <input name="part" size="2" value="' . esc_attr( $g( 'part', '' ) ) . '"> ';
	submit_button( 'Preview', 'secondary', 'go', false );
	echo '</form>';
	if ( $g( 'go' ) && isset( $rules[ $pl ] ) ) {
		$res = mmmd_fb_prepare( $pl, strtoupper( $g( 'grade' ) ), sanitize_key( $g( 'ed' ) ), (int) $g( 'unit' ), (int) $g( 'week' ), (int) $g( 'part' ), true );
		$d   = $res['detail'];
		echo '<div style="background:#fff;border:1px solid #ccd0d4;padding:12px 16px;margin-top:10px">';
		echo '<p><strong>' . ( 'ok' === $res['status'] ? 'Cut is good' : 'Sends the original freebie' ) . '</strong> ' . esc_html( $res['why'] ) . '</p>';
		if ( ! empty( $d['main'] ) ) {
			echo '<p>Unit file: <a target="_blank" href="https://drive.google.com/file/d/' . esc_attr( $d['main']['id'] ) . '/view">' . esc_html( $d['main']['name'] ) . '</a>';
			if ( ! empty( $d['key'] ) ) {
				echo ' &middot; Key file: <a target="_blank" href="https://drive.google.com/file/d/' . esc_attr( $d['key']['id'] ) . '/view">' . esc_html( $d['key']['name'] ) . '</a>';
			}
			echo '</p>';
		}
		if ( ! empty( $d['files'] ) ) {
			echo '<p>Files for this unit: ' . esc_html( implode( ', ', array_map( function ( $f ) {
				return $f['label'] . ( ! empty( $f['trimmed'] ) ? ' (full-year intro pages taken out)' : '' );
			}, $d['files'] ) ) ) . '</p>';
		}
		if ( isset( $d['sel'] ) ) {
			$share = $d['sel']['total'] ? round( 100 * count( $d['sel']['student'] ) / $d['sel']['total'] ) : 0;
			echo '<p>Pages given: <strong>' . esc_html( mmmd_fb_pages_text( $d['sel']['student'] ) ) . '</strong>' . ( $d['sel']['key'] ? ' + key pages ' . esc_html( mmmd_fb_pages_text( $d['sel']['key'] ) ) : '' ) . ( $d['kp'] ? ' + key file pages ' . esc_html( mmmd_fb_pages_text( $d['kp'] ) ) : '' ) . ' &middot; ' . (int) $share . '% of this unit\'s student pages (' . count( $d['map'] ) . ' pages in the file)</p>';
		}
		if ( 'ok' === $res['status'] && ! empty( $res['file'] ) ) {
			echo '<p><a class="button button-primary" target="_blank" href="' . esc_url( add_query_arg( array( 'action' => 'mmmd_fb_cut', 'line' => $pl, 'grade' => $g( 'grade' ), 'ed' => $g( 'ed' ), 'unit' => $g( 'unit' ), 'week' => $g( 'week' ), 'part' => $g( 'part' ) ), admin_url( 'admin-post.php' ) ) ) . '">Open the cut PDF</a></p>';
		}
		if ( ! empty( $d['map'] ) ) {
			echo '<details><summary>Every page and how it was read</summary><table class="widefat striped" style="margin-top:8px"><thead><tr><th>Page</th><th>Read as</th><th>Unit</th><th>Week</th><th>Lesson / day</th><th>Why</th><th>Text</th></tr></thead><tbody>';
			$given = array_flip( array_merge( $d['sel']['student'], $d['sel']['key'] ) );
			foreach ( $d['map'] as $i => $r ) {
				$bg = isset( $given[ $i ] ) ? ' style="background:#e7f6ec"' : '';
				echo '<tr' . $bg . '><td>' . ( $i + 1 ) . '</td><td>' . esc_html( $r['k'] ) . '</td><td>' . esc_html( (string) $r['u'] ) . '</td><td>' . esc_html( (string) $r['w'] ) . '</td><td>' . esc_html( (string) ( $r['l'] ? $r['l'] : $r['d'] ) ) . '</td><td>' . esc_html( $r['why'] ) . '</td><td style="font-size:11px;color:#555">' . esc_html( mb_substr( isset( $d['texts'][ $i ] ) ? preg_replace( '/\s+/', ' ', $d['texts'][ $i ] ) : '', 0, 120 ) ) . '</td></tr>';
			}
			echo '</tbody></table></details>';
		}
		echo '</div>';
	}

	// Check every unit for a line and grade.
	echo '<hr><h2>Check every unit</h2><p>Reads every unit file for one line and grade and shows the pages each week would get. This downloads the files, so it takes a while.</p>';
	echo '<select id="mmfbc-line">';
	foreach ( $lines as $k => $L ) {
		echo '<option value="' . esc_attr( $k ) . '">' . esc_html( $L['name'] ) . '</option>';
	}
	echo '</select> Grade <select id="mmfbc-grade"><option>1</option><option>2</option><option>3</option><option selected>4</option><option>5</option></select> <button class="button" id="mmfbc-go" type="button">Check</button>';
	echo '<table class="widefat striped" id="mmfbc-out" style="margin-top:10px;display:none"><thead><tr><th>Edition</th><th>Unit</th><th>Week</th><th>Result</th><th>Pages given</th><th>Key</th><th>Share</th><th>File</th></tr></thead><tbody></tbody></table>';
	?>
	<script>(function(){var n=<?php echo wp_json_encode( wp_create_nonce( 'mmmd_fb_check' ) ); ?>,u=ajaxurl,b=document.getElementById('mmfbc-go'),tb=document.querySelector('#mmfbc-out tbody');
	function post(d){d.action='mmmd_fb_check';d._ajax_nonce=n;var f=new FormData();for(var k in d)f.append(k,d[k]);return fetch(u,{method:'POST',body:f,credentials:'same-origin'}).then(function(r){return r.json()})}
	function esc(s){var e=document.createElement('span');e.textContent=s==null?'':String(s);return e.innerHTML}
	b.onclick=function(){var line=document.getElementById('mmfbc-line').value,gr=document.getElementById('mmfbc-grade').value;tb.innerHTML='';document.getElementById('mmfbc-out').style.display='';b.disabled=true;
		post({what:'list',line:line,grade:gr}).then(function(r){var jobs=[];(r.data.eds||[]).forEach(function(e){(r.data.units||[]).forEach(function(un){jobs.push([e,un])})});
			(function next(){if(!jobs.length){b.disabled=false;return}var j=jobs.shift();post({line:line,grade:gr,ed:j[0],unit:j[1]}).then(function(r){(r.data||[]).forEach(function(x){var tr=document.createElement('tr');if(x.status!=='ok')tr.style.background='#fcf0f1';tr.innerHTML='<td>'+esc(j[0])+'</td><td>'+esc(j[1])+'</td><td>'+esc(x.week)+'</td><td>'+esc(x.status==='ok'?'Good':'Original freebie: '+x.why)+'</td><td>'+esc(x.pages)+'</td><td>'+esc(x.keyp)+'</td><td>'+esc(x.share!=null?x.share+'%':'')+'</td><td>'+esc(x.file)+'</td>';tb.appendChild(tr)});next()}).catch(next)})()})};})();</script>
	<?php

	// Log.
	$rows = $wpdb->get_results( "SELECT * FROM $t ORDER BY id DESC LIMIT 200" ); // phpcs:ignore
	$sum  = $wpdb->get_results( "SELECT line, status, COUNT(*) n, SUM(downloads) d FROM $t WHERE who NOT LIKE 'u%' GROUP BY line, status" ); // phpcs:ignore
	echo '<hr><h2>Picks</h2>';
	if ( isset( $_GET['reset'] ) ) { // phpcs:ignore
		echo '<div class="notice notice-success inline"><p>' . esc_html( (int) $_GET['reset'] . ' picks cleared, so that person can pick again.' ) . '</p></div>'; // phpcs:ignore
	}
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" style="margin:8px 0">';
	wp_nonce_field( 'mmmd_fb_reset' );
	echo '<input type="hidden" name="action" value="mmmd_fb_reset"><label>Let someone pick again (their Kit subscriber id): <input name="kid" size="14" inputmode="numeric"></label> ';
	submit_button( 'Clear their picks', 'secondary', 'submit', false );
	echo '</form><p>';
	foreach ( (array) $sum as $s ) {
		echo esc_html( ( $lines[ $s->line ]['name'] ?? mmmd_ff_line_name( $s->line ) ) . ' ' . $s->status . ': ' . $s->n . ' picks, ' . (int) $s->d . ' downloads' ) . '<br>';
	}
	echo '</p><table class="widefat striped"><thead><tr><th>When (UTC)</th><th>Line</th><th>Who</th><th>Pick</th><th>Result</th><th>Pages</th><th>Downloads</th></tr></thead><tbody>';
	foreach ( (array) $rows as $r ) {
		echo '<tr><td>' . esc_html( $r->created ) . '</td><td>' . esc_html( $r->line ) . '</td><td>' . esc_html( $r->who ) . '</td><td>' . esc_html( 'G' . $r->grade . ' ' . $r->ed . ' U' . $r->unit . ( $r->week ? ' W' . $r->week : '' ) . ( $r->part ? ' #' . $r->part : '' ) ) . '</td><td>' . esc_html( $r->status . ( $r->note ? ': ' . $r->note : '' ) ) . '</td><td>' . (int) $r->pages . '</td><td>' . (int) $r->downloads . '</td></tr>';
	}
	echo '</tbody></table></div>';
}
