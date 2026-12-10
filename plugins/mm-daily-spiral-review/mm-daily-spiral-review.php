<?php
/**
 * Plugin Name: Markers and Minions Daily Spiral Review
 * Description: Serves the Daily Spiral Review at /daily-spiral-review/ (add ?grade=1, 2, 4 or 5 for other grades). Buyers with an active yearly subscription to that grade (SKU MM-DSR-G1 to MM-DSR-G5) get the full year; everyone else gets the free Week 1 preview.
 * Version: 1.6.2
 * Author: Markers and Minions
 * Requires Plugins: woocommerce
 */
defined( 'ABSPATH' ) || exit;

define( 'MMDSR_SLUG', 'daily-spiral-review' );
define( 'MMDSR_SKU', 'MM-DSR-G3' ); // kept for older code
function mmdsr_grades() { return array( 3 => 'MM-DSR-G3', 2 => 'MM-DSR-G2', 1 => 'MM-DSR-G1', 4 => 'MM-DSR-G4', 5 => 'MM-DSR-G5' ); }

/* ---------- the address: markersandminions.com/daily-spiral-review/ ---------- */
add_action( 'init', function () {
	add_rewrite_rule( '^' . MMDSR_SLUG . '/?$', 'index.php?mmdsr=1', 'top' );
} );
add_filter( 'query_vars', function ( $v ) { $v[] = 'mmdsr'; return $v; } );
register_activation_hook( __FILE__, function () {
	add_rewrite_rule( '^' . MMDSR_SLUG . '/?$', 'index.php?mmdsr=1', 'top' );
	flush_rewrite_rules();
} );
register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );

function mmdsr_product_id( $grade = 3 ) {
	$g = mmdsr_grades();
	if ( ! isset( $g[ $grade ] ) || ! function_exists( 'wc_get_product_id_by_sku' ) ) return 0;
	return (int) wc_get_product_id_by_sku( $g[ $grade ] );
}
/* a grade is open to the public once its product is published */
function mmdsr_grade_live( $grade ) {
	$pid = mmdsr_product_id( $grade );
	return $pid && 'publish' === get_post_status( $pid );
}
function mmdsr_url( $grade ) {
	return 3 === (int) $grade ? home_url( '/' . MMDSR_SLUG . '/' ) : add_query_arg( 'grade', (int) $grade, home_url( '/' . MMDSR_SLUG . '/' ) );
}

/* ---------- one time per grade: give the product its cover image ---------- */
add_action( 'admin_init', function () {
	foreach ( array_keys( mmdsr_grades() ) as $grade ) {
		$flag = 3 === $grade ? 'mmdsr_cover_done' : 'mmdsr_cover_done_g' . $grade;
		$file = __DIR__ . '/app/cover' . ( 3 === $grade ? '' : '-g' . $grade ) . '.jpg';
		if ( get_option( $flag ) || ! file_exists( $file ) ) continue;
		$pid = mmdsr_product_id( $grade );
		if ( ! $pid ) continue;
		update_option( $flag, 1, false );
		if ( has_post_thumbnail( $pid ) ) continue;
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';
		$tmp = wp_tempnam( 'daily-spiral-review.jpg' );
		copy( $file, $tmp );
		$id = media_handle_sideload( array( 'name' => 'daily-spiral-review-grade-' . $grade . '.jpg', 'tmp_name' => $tmp ), $pid, 'Daily Spiral Review: Grade ' . $grade );
		if ( ! is_wp_error( $id ) ) set_post_thumbnail( $pid, $id );
		else @unlink( $tmp );
	}
} );

/* ---------- who gets the full year ---------- */
function mmdsr_has_access( $user_id = 0, $grade = 3 ) {
	$user_id = $user_id ?: get_current_user_id();
	if ( ! $user_id ) return false;
	if ( user_can( $user_id, 'manage_woocommerce' ) ) return true;
	$pid = mmdsr_product_id( $grade );
	$ok  = false;
	if ( $pid && function_exists( 'wcs_user_has_subscription' ) ) {
		$ok = wcs_user_has_subscription( $user_id, $pid, 'active' ) || wcs_user_has_subscription( $user_id, $pid, 'pending-cancel' );
	}
	return (bool) apply_filters( 'mmdsr_has_access', $ok, $user_id, $grade );
}
/* ---------- beta testers: one free unit, open for 3 months from their order ---------- */
define( 'MMDSR_BETA_SKU', 'MM-DSR-BETA' );
define( 'MMDSR_BETA_DAYS', 92 );
function mmdsr_beta( $user_id = 0 ) {
	static $cache = array();
	$user_id = $user_id ?: get_current_user_id();
	if ( ! $user_id || ! function_exists( 'wc_get_orders' ) ) return array();
	if ( isset( $cache[ $user_id ] ) ) return $cache[ $user_id ];
	$pid = function_exists( 'wc_get_product_id_by_sku' ) ? (int) wc_get_product_id_by_sku( MMDSR_BETA_SKU ) : 0;
	$out = array();
	if ( $pid ) {
		$since  = time() - MMDSR_BETA_DAYS * DAY_IN_SECONDS;
		$user   = get_userdata( $user_id );
		$args   = array( 'status' => array( 'wc-processing', 'wc-completed' ), 'limit' => 20, 'date_created' => '>' . $since );
		$orders = wc_get_orders( $args + array( 'customer_id' => $user_id ) );
		if ( $user && $user->user_email ) $orders = array_merge( $orders, wc_get_orders( $args + array( 'billing_email' => $user->user_email ) ) );
		foreach ( $orders as $order ) {
			foreach ( $order->get_items() as $item ) {
				if ( (int) $item->get_product_id() !== $pid ) continue;
				$g = (int) preg_replace( '/\D/', '', (string) $item->get_meta( 'grade' ) );
				$u = (int) preg_replace( '/\D/', '', (string) $item->get_meta( 'unit' ) );
				if ( ! $g || ! $u ) {
					$v = wc_get_product( $item->get_variation_id() );
					if ( $v ) { $g = $g ?: (int) preg_replace( '/\D/', '', (string) $v->get_attribute( 'grade' ) ); $u = $u ?: (int) preg_replace( '/\D/', '', (string) $v->get_attribute( 'unit' ) ); }
				}
				if ( $g < 1 || $u < 1 || $u > 10 ) continue;
				$until = $order->get_date_created()->getTimestamp() + MMDSR_BETA_DAYS * DAY_IN_SECONDS;
				if ( empty( $out[ $g ] ) || $out[ $g ]['until'] < $until ) $out[ $g ] = array( 'unit' => $u, 'until' => $until );
			}
		}
	}
	/* Other plugins can add units here, e.g. the TPT claim thank-you unit, which is kept for good ('gift' => true). */
	return $cache[ $user_id ] = (array) apply_filters( 'mmdsr_beta', $out, $user_id );
}

function mmdsr_has_any_access() {
	if ( mmdsr_beta() ) return true;
	foreach ( array_keys( mmdsr_grades() ) as $g ) if ( mmdsr_has_access( 0, $g ) ) return true;
	return false;
}

/* ---------- free preview of any unit and week: ?grade=3&unit=4&week=2 ----------
   Built from the same finished unit file the beta testers get, cut down to the one chosen week.
   The other two weeks are swapped for copies of it, so no other week's questions ever leave the server. */
function mmdsr_preview_html( $grade, $unit, $week ) {
	$grade = (int) $grade;
	$unit  = (int) $unit;
	$week  = (int) $week;
	if ( $unit < 1 || $unit > 10 || $week < 1 || $week > 3 ) return null;
	$file = __DIR__ . '/app/spiral-g' . $grade . '-u' . $unit . '.php';
	if ( ! is_readable( $file ) ) return null;
	$html = file_get_contents( $file );
	if ( ! is_string( $html ) || '' === $html ) return null;
	$html = preg_replace( '/^<\?php.*?\?>\s*/s', '', $html );
	if ( ! preg_match( '~<script>(.*?)</script>~s', $html, $m, PREG_OFFSET_CAPTURE ) ) return null;
	$data = $m[1][0];
	$at   = $m[1][1];
	$q = strpos( $data, 'const PROGRAMS=' );
	$c = strpos( $data, ';const COMING=' );
	$p = strpos( $data, 'const PRE=' );
	if ( false === $q || false === $c || false === $p || ! ( $q < $c && $c < $p ) ) return null;
	$progs = json_decode( substr( $data, $q + 15, $c - $q - 15 ), true );
	$pre   = json_decode( rtrim( substr( $data, $p + 10 ), " \t\r\n;" ), true );
	if ( ! is_array( $progs ) || ! is_array( $pre ) ) return null;
	foreach ( array( 'bnat', 'bfl', 'any' ) as $k ) {
		if ( empty( $pre[ $k ][ $week - 1 ] ) || 5 !== count( $pre[ $k ][ $week - 1 ] ) ) return null;
		if ( empty( $progs[ $k ]['units'][ $unit - 1 ]['weeks'][ $week - 1 ] ) ) return null;
		$w         = $pre[ $k ][ $week - 1 ];
		$pre[ $k ] = array( $w, $w, $w );
		$s         = $progs[ $k ]['units'][ $unit - 1 ]['weeks'][ $week - 1 ];
		$progs[ $k ]['units'][ $unit - 1 ]['weeks'] = array( $s, $s, $s );
	}
	$new  = substr( $data, 0, $q ) . 'const PROGRAMS=' . wp_json_encode( $progs ) . substr( $data, $c, $p - $c ) . 'const PRE=' . wp_json_encode( $pre ) . ";\n";
	$html = substr_replace( $html, $new, $at, strlen( $data ) );
	/* small changes to the player so the visitor can pick a unit and a week; every piece must be found exactly, or we fall back */
	$patches = array(
		array( '`<button class="unit locked" data-buy="1">U${i + 1}<small>🔒 Full year</small></button>`', '(MM.pv && MM.pv.stage !== "locked" ? `<button class="unit" data-pv="${esc(MM.pv.u[i])}">U${i + 1}<small>Try free</small></button>` : `<button class="unit locked" data-buy="1">U${i + 1}<small>🔒 Full year</small></button>`)', 1 ),
		array( '(BETA >= 0 ? "Beta" : "Preview")', '(BETA >= 0 && !MM.pv ? "Beta" : "Preview")', 1 ),
		array( 'if(BETA >= 0) $("demoBar").querySelector("span").innerHTML = ', 'if(MM.pv) $("demoBar").querySelector("span").innerHTML = (MM.pv.stage === "grade" ? `<b>Which grade do you teach?</b> Pick your grade below to try five days free.` : MM.pv.stage === "pick" ? `<b>Which unit are you on?</b> Pick your unit to try five days of Grade ${GR} free.` : MM.pv.stage === "week" ? `<b>Unit ${MM.pv.unit}: which week are you on?</b> Pick your week to try five days free.` : `<b>Free preview: Unit ${MM.pv.unit}, Week ${MM.pv.week}.</b> The full year has every day of all 10 units.`); else if(BETA >= 0) $("demoBar").querySelector("span").innerHTML = ', 1 ),
		array( '$("weeks").innerHTML = (u.weeks || [])', '$("weeks").innerHTML = MM.pv ? (MM.pv.stage === "pick" ? "" : [0, 1, 2].map(w => MM.pv.stage === "week" ? `<button class="week" data-pv="${esc(MM.pv.w[w])}">Week ${w + 1}<small>Try free</small></button>` : w === MM.pv.week - 1 ? `<button class="week on" data-week="${w}">Week ${w + 1}<small>(week ${P.unit*3 + w + 1} of 30)</small></button>` : `<button class="week locked" data-buy="1">Week ${w + 1}<small>🔒 Full year</small></button>`).join("")) : (u.weeks || [])', 1 ),
		array( '$("goBtn").textContent = ', 'if(MM.pv && MM.pv.stage !== "locked"){ (MM.pv.stage === "grade" ? ["days", "goBtn", "printWeekBtn", "stdNote", "utopic", "weeks"] : ["days", "goBtn", "printWeekBtn", "stdNote"]).forEach(id => { $(id).style.display = "none"; }); } $("goBtn").textContent = ', 1 ),
		array( 'if(DEMO && BETA < 0){ P.week = 0; }', 'if(DEMO && BETA < 0){ P.week = 0; } if(MM.pv){ const pvk = MM.pv.unit + "-" + MM.pv.week; if(P.pvk !== pvk){ P.pvk = pvk; P.day = 0; } P.week = MM.pv.week - 1; try { const lk = "mm-pv-lock-g" + GR, cur = localStorage.getItem(lk); if(MM.pv.stage === "locked" && !cur) localStorage.setItem(lk, pvk); else if(cur && cur !== pvk && MM.pv.stage !== "grade"){ const ck = cur.split("-"); location.replace(MM.pv.lk.replace("__U__", ck[0]).replace("__W__", ck[1])); } } catch(e) {} }', 1 ),
		array( '$("utopic").innerHTML = ', 'if(MM.pv && MM.pv.stage === "grade"){ $("units").innerHTML = MM.pv.g.map(x => `<button class="unit" data-grade="${esc(x.url)}" style="width:150px;height:96px;font-size:26px;font-weight:800;margin:6px">Grade ${x.g}<small>Try free</small></button>`).join(""); $("gradeLbl").innerHTML = `<span style="font-size:30px;font-weight:800;text-transform:none;letter-spacing:0">Which grade do you teach?</span>`; } $("utopic").innerHTML = ', 1 ),
		array( '(BETA < 0 || S.played.week === 2)', '(BETA < 0 || S.played.week === 2 || MM.pv)', 2 ),
		array( 'if(BETA >= 0) $("buyDlg")', 'if(BETA >= 0 && !MM.pv) $("buyDlg")', 1 ),
		array( 'if(b.dataset.unit){ P.unit = +b.dataset.unit;', 'if(b.dataset.unit && MM.pv){ if(MM.pv.stage !== "locked") location.href = MM.pv.u[+b.dataset.unit]; return; } if(b.dataset.unit){ P.unit = +b.dataset.unit;', 1 ),
		array( 'if(b.dataset.buy){ openBuy(); return; }', 'if(b.dataset.pv){ location.href = b.dataset.pv; return; } if(b.dataset.buy){ openBuy(); return; }', 1 ),
	);
	foreach ( $patches as $pt ) {
		if ( substr_count( $html, $pt[0] ) !== $pt[2] ) return null;
		$html = str_replace( $pt[0], $pt[1], $html );
	}
	return $html;
}

/* ---------- serve the tool ---------- */
add_action( 'template_redirect', function () {
	if ( ! get_query_var( 'mmdsr' ) ) return;
	$admin = current_user_can( 'manage_woocommerce' );
	$list  = array();
	$beta  = mmdsr_beta();
	foreach ( array_keys( mmdsr_grades() ) as $g ) {
		if ( ! $admin && ! mmdsr_grade_live( $g ) && ! mmdsr_has_access( 0, $g ) ) continue;
		$list[ $g ] = array( 'g' => $g, 'url' => mmdsr_url( $g ), 'owned' => mmdsr_has_access( 0, $g ) || isset( $beta[ $g ] ) );
	}
	ksort( $list );
	if ( ! $list ) $list[3] = array( 'g' => 3, 'url' => mmdsr_url( 3 ), 'owned' => false );
	$grade = isset( $_GET['grade'] ) ? (int) $_GET['grade'] : 0; // phpcs:ignore
	if ( ! isset( $list[ $grade ] ) ) {
		$owned = array_keys( array_filter( $list, function ( $x ) { return $x['owned']; } ) );
		$grade = 1 === count( $owned ) ? $owned[0] : ( isset( $list[3] ) ? 3 : array_key_first( $list ) );
	}
	$full = mmdsr_has_access( 0, $grade );
	$as_visitor = $admin && ! empty( $_GET['visitor'] ); // phpcs:ignore
	if ( $as_visitor ) $full = false;
	$bu   = ( ! $full && ! $as_visitor && isset( $beta[ $grade ] ) ) ? $beta[ $grade ] : null;
	$file = __DIR__ . '/app/spiral-g' . $grade . '-' . ( $full ? 'full' : ( $bu ? 'u' . $bu['unit'] : 'preview' ) ) . '.php';
	$html = file_get_contents( $file );
	$html = preg_replace( '/^<\?php.*?\?>\s*/s', '', $html ); // the files refuse to open on their own
	if ( $bu && ! empty( $bu['gift'] ) ) $html = str_replace( array( '<b>Beta tester:</b> Unit ${BETA + 1} is open for you', '. Thank you for testing!`' ), array( '<b>Your free unit:</b> Unit ${BETA + 1} is yours to keep', '. Enjoy!`' ), $html );
	$pv = null;
	if ( ! $full && ! $bu ) {
		$hu = isset( $_GET['unit'] ); // phpcs:ignore
		$hw = isset( $_GET['week'] ); // phpcs:ignore
		$pu = $hu ? max( 1, min( 10, (int) $_GET['unit'] ) ) : 1; // phpcs:ignore
		$pw = $hw ? max( 1, min( 3, (int) $_GET['week'] ) ) : 1; // phpcs:ignore
		$ph = mmdsr_preview_html( $grade, $pu, $pw );
		if ( null !== $ph ) {
			$html = $ph;
			$pv   = array( 'unit' => $pu, 'week' => $pw, 'stage' => $hw ? 'locked' : ( $hu ? 'week' : ( isset( $_GET['grade'] ) ? 'pick' : 'grade' ) ) );
		}
	}
	$pid  = mmdsr_product_id( $grade );
	$cfg  = array( 'grades' => array_values( $list ) );
	if ( $admin ) $cfg['admin'] = $as_visitor
		? array( 'url' => mmdsr_url( $grade ), 'label' => 'You are seeing the visitor preview. Back to owner view' )
		: array( 'url' => add_query_arg( 'visitor', 1, mmdsr_url( $grade ) ), 'label' => 'Owner view (only you see this). See it as a visitor' );
	if ( ! $full ) $cfg += array(
		'demo'     => true,
		'buy'      => $pid ? get_permalink( $pid ) : home_url( '/' ),
		'login'    => wp_login_url( mmdsr_url( $grade ) ),
		'loggedIn' => is_user_logged_in(),
	);
	if ( $bu ) $cfg['beta'] = array( 'unit' => $bu['unit'], 'until' => empty( $bu['gift'] ) ? wp_date( 'F j, Y', $bu['until'] ) : '' );
	if ( $pv ) {
		$pbase = mmdsr_url( $grade );
		$pu_l  = array();
		$pw_l  = array();
		for ( $i = 1; $i <= 10; $i++ ) $pu_l[] = add_query_arg( array( 'unit' => $i ), $pbase );
		for ( $i = 1; $i <= 3; $i++ ) $pw_l[] = add_query_arg( array( 'unit' => $pv['unit'], 'week' => $i ), $pbase );
		$ghome = remove_query_arg( 'grade', mmdsr_url( 1 ) );
		$gl    = array();
		foreach ( $cfg['grades'] as $gk => $gx ) {
			$gu = add_query_arg( 'grade', $gx['g'], $ghome );
			$cfg['grades'][ $gk ]['url'] = $gu;
			$gl[] = array( 'g' => $gx['g'], 'url' => $gu );
		}
		$cfg['pv'] = array( 'g' => $gl,  'unit' => $pv['unit'], 'week' => $pv['week'], 'stage' => $pv['stage'], 'lk' => add_query_arg( array( 'unit' => '__U__', 'week' => '__W__' ), $pbase ), 'u' => $pu_l, 'w' => $pw_l );
	}
	$inject = '<meta name="robots" content="noindex,nofollow"><script>window.MM=' . wp_json_encode( $cfg ) . ';</script>';
	$at   = stripos( $html, '<head>' );
	if ( false !== $at ) $html = substr_replace( $html, '<head>' . $inject, $at, 6 ); // plain insert, so a $ in the text is kept
	nocache_headers();
	header( 'X-Robots-Tag: noindex, nofollow' );
	header( 'Content-Type: text/html; charset=utf-8' );
	echo $html; // phpcs:ignore
	exit;
} );

/* ---------- link in My Account for buyers ---------- */
add_filter( 'woocommerce_account_menu_items', function ( $items ) {
	if ( ! mmdsr_has_any_access() ) return $items;
	$out = array();
	foreach ( $items as $k => $v ) {
		$out[ $k ] = $v;
		if ( 'dashboard' === $k ) $out['mmdsr'] = 'Daily Spiral Review';
	}
	if ( ! isset( $out['mmdsr'] ) ) $out['mmdsr'] = 'Daily Spiral Review';
	return $out;
} );
add_filter( 'woocommerce_get_endpoint_url', function ( $url, $endpoint ) {
	return 'mmdsr' === $endpoint ? home_url( '/' . MMDSR_SLUG . '/' ) : $url;
}, 10, 2 );

/* ---------- [mm_spiral_link grade="2"] button for any page ---------- */
add_shortcode( 'mm_spiral_link', function ( $a ) {
	$a = shortcode_atts( array( 'text' => 'Open the Daily Spiral Review', 'grade' => 3 ), $a );
	return '<a class="button" href="' . esc_url( mmdsr_url( (int) $a['grade'] ) ) . '">' . esc_html( $a['text'] ) . '</a>';
} );

/* ---------- Classroom Display: add a "Daily Spiral Review" widget to the page the subscription plugin serves ---------- */
add_action( 'init', function () {
	$path = wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ); // phpcs:ignore
	if ( ! preg_match( '#^/classroom-display/?$#', (string) $path ) ) return;
	ob_start( 'mmdsr_display_inject' );
}, 1 );
function mmdsr_display_inject( $html ) {
	if ( false === strpos( $html, '<title>Classroom Display</title>' ) || false !== strpos( $html, 'spiralBody' ) ) return $html;
	$swaps = array(
		'const WIDGETS = {' => "const WIDGETS = {\n  spiral:{n:\"Daily Spiral Review\", icon:\"\u{1F300}\", d:() => ({grade:0})},",
		'  case "rotation": return rotBody(w, ed);' => "  case \"rotation\": return rotBody(w, ed);\n  case \"spiral\": return spiralBody(w, ed);",
		'const hasEdit = t => [' => 'const hasEdit = t => ["spiral",',
	);
	foreach ( $swaps as $from => $to ) if ( 1 !== substr_count( $html, $from ) ) return $html; // the display changed: leave it alone
	$anchor = "\nrender();\nif(document.fonts";
	if ( 1 !== substr_count( $html, $anchor ) ) return $html;
	$js = file_get_contents( __DIR__ . '/app/display-widget.js' );
	if ( ! $js ) return $html;
	foreach ( $swaps as $from => $to ) $html = str_replace( $from, $to, $html );
	return str_replace( $anchor, "\n" . $js . $anchor, $html );
}

/* ---------- [mm_spiral_promo] card for the subscriber dashboard (Teacher Tools page) ---------- */
function mmdsr_member_grade() {
	if ( ! function_exists( 'wcs_get_users_subscriptions' ) || ! is_user_logged_in() ) return 0;
	foreach ( wcs_get_users_subscriptions( get_current_user_id() ) as $sub ) {
		if ( ! $sub->has_status( array( 'active', 'pending-cancel' ) ) ) continue;
		foreach ( $sub->get_items() as $item ) {
			$g = (int) get_post_meta( $item->get_product_id(), '_mmmd_member_grade', true );
			if ( $g ) return $g;
		}
	}
	return 0;
}
add_shortcode( 'mm_spiral_promo', function () {
	if ( ! is_user_logged_in() ) return '';
	$owned = array(); foreach ( array_keys( mmdsr_grades() ) as $g ) if ( ! current_user_can( 'manage_woocommerce' ) && mmdsr_has_access( 0, $g ) ) $owned[] = $g;
	sort( $owned );
	$beta  = mmdsr_beta();
	$mg    = mmdsr_member_grade();
	$live  = array(); foreach ( array( 1, 2, 3, 4, 5 ) as $g ) if ( mmdsr_grade_live( $g ) ) $live[] = $g;
	$btn   = 'display:inline-block;padding:10px 18px;border-radius:999px;font-weight:700;text-decoration:none;margin:4px 6px 4px 0;';
	$pink  = $btn . 'background:#ED758A;color:#fff;';
	$ghost = $btn . 'background:#fff;color:#397E83;border:2px solid #397E83;';
	$o = '<div class="mm-spiral-promo" style="border-radius:20px;padding:22px 24px;margin:0 0 24px;background:linear-gradient(135deg,#E4F5F5,#FDEBEF);font-family:Outfit,system-ui,sans-serif;color:#1f2a2b">';
	$o .= '<div style="font-size:13px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:#ED758A">New &middot; Daily Spiral Review</div>';
	if ( $owned ) {
		$o .= '<h3 style="margin:6px 0 8px;font-size:24px">Your Daily Spiral Review is ready</h3>';
		$o .= '<p style="margin:0 0 12px">Five quick review questions a day for your class. Tip: in your Classroom Display, add the <b>Daily Spiral Review</b> widget and tap <b>Big</b> to play it right next to your timer and name picker.</p>';
		foreach ( $owned as $g ) $o .= '<a style="' . $pink . '" href="' . esc_url( mmdsr_url( $g ) ) . '">Open Grade ' . $g . '</a>';
	} else {
		$o .= '<h3 style="margin:6px 0 8px;font-size:24px">Try the Daily Spiral Review free for a week</h3>';
		$o .= '<p style="margin:0 0 12px">Five quick, game style review questions a day that follow your Benchmark order: spelling and phonics, grammar, writing, comprehension and vocabulary. Play Week 1 free with your class, and it also opens right inside your Classroom Display (add the <b>Daily Spiral Review</b> widget). Love it? Unlock the full year for $29.</p>';
		if ( $beta ) foreach ( $beta as $g => $b ) $o .= '<p style="margin:0 0 10px;font-weight:600">' . ( empty( $b['gift'] ) ? 'Your beta unit: Grade ' . $g . ', Unit ' . (int) $b['unit'] . ' (open until ' . esc_html( wp_date( 'F j, Y', $b['until'] ) ) . ').' : 'Your free unit: Grade ' . $g . ', Unit ' . (int) $b['unit'] . ' (yours to keep). <a href="' . esc_url( mmdsr_url( $g ) ) . '">Play it</a>' ) . '</p>';
		$first = ( $mg && in_array( $mg, $live, true ) ) ? array( $mg ) : array();
		$rest  = array_diff( $live, $first );
		foreach ( $first as $g ) {
			$pid = mmdsr_product_id( $g );
			$o .= '<a style="' . $pink . '" href="' . esc_url( mmdsr_url( $g ) ) . '">Play Grade ' . $g . ' Week 1 free</a>';
			if ( $pid ) $o .= '<a style="' . $ghost . '" href="' . esc_url( get_permalink( $pid ) ) . '">Unlock the full year &middot; $29</a>';
		}
		if ( $rest ) {
			$o .= '<div style="margin-top:8px;font-size:15px">' . ( $first ? 'Other grades: ' : 'Pick your grade: ' );
			foreach ( $rest as $g ) $o .= '<a style="color:#397E83;font-weight:700;margin-right:12px" href="' . esc_url( mmdsr_url( $g ) ) . '">Grade ' . $g . '</a>';
			$o .= '</div>';
		}
		if ( ! $first ) { $cat = get_term_by( 'slug', 'daily-spiral-review-games', 'product_cat' ); if ( $cat ) $o .= '<a style="' . $ghost . 'margin-top:10px" href="' . esc_url( get_term_link( $cat ) ) . '">Unlock the full year &middot; $29</a>'; }
	}
	return $o . '</div>';
} );
