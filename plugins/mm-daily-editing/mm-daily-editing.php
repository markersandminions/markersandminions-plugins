<?php
/**
 * Plugin Name: Markers and Minions Daily Editing
 * Description: Serves Daily Editing at /daily-editing/ (add ?grade=1, 2, 4 or 5 for other grades). Buyers with an active yearly subscription to that grade (SKU MM-DE-G1 to MM-DE-G5) get the full year; everyone else can try any week free, one week at a time. Until a grade's product is published, only shop managers can open it.
 * Version: 1.0.0
 * Author: Markers and Minions
 * Requires Plugins: woocommerce
 */
defined( 'ABSPATH' ) || exit;

define( 'MMDE_SLUG', 'daily-editing' );
define( 'MMDE_VERSION', '1.0.0' );
/* grade => SKU. Add a grade here once its app/data-g#.php file exists. */
function mmde_grades() { return array( 1 => 'MM-DE-G1', 2 => 'MM-DE-G2', 3 => 'MM-DE-G3', 4 => 'MM-DE-G4', 5 => 'MM-DE-G5' ); }

/* ---------- the address: markersandminions.com/daily-editing/ ---------- */
add_action( 'init', function () {
	add_rewrite_rule( '^' . MMDE_SLUG . '/?$', 'index.php?mmde=1', 'top' );
} );
add_filter( 'query_vars', function ( $v ) { $v[] = 'mmde'; return $v; } );
register_activation_hook( __FILE__, function () {
	add_rewrite_rule( '^' . MMDE_SLUG . '/?$', 'index.php?mmde=1', 'top' );
	flush_rewrite_rules();
} );
register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );

function mmde_product_id( $grade = 3 ) {
	$g = mmde_grades();
	if ( ! isset( $g[ $grade ] ) || ! function_exists( 'wc_get_product_id_by_sku' ) ) return 0;
	return (int) wc_get_product_id_by_sku( $g[ $grade ] );
}
/* a grade is open to the public once its product is published */
function mmde_grade_live( $grade ) {
	$pid = mmde_product_id( $grade );
	return $pid && 'publish' === get_post_status( $pid );
}
function mmde_url( $grade ) {
	return 3 === (int) $grade ? home_url( '/' . MMDE_SLUG . '/' ) : add_query_arg( 'grade', (int) $grade, home_url( '/' . MMDE_SLUG . '/' ) );
}

/* ---------- who gets the full year ---------- */
function mmde_has_access( $user_id = 0, $grade = 3 ) {
	$user_id = $user_id ?: get_current_user_id();
	if ( ! $user_id ) return false;
	if ( user_can( $user_id, 'manage_woocommerce' ) ) return true;
	$pid = mmde_product_id( $grade );
	$ok  = false;
	if ( $pid && function_exists( 'wcs_user_has_subscription' ) ) {
		$ok = wcs_user_has_subscription( $user_id, $pid, 'active' ) || wcs_user_has_subscription( $user_id, $pid, 'pending-cancel' );
	}
	return (bool) apply_filters( 'mmde_has_access', $ok, $user_id, $grade );
}
function mmde_has_any_access() {
	if ( current_user_can( 'manage_woocommerce' ) ) return false; // owners see it through their own links
	foreach ( array_keys( mmde_grades() ) as $g ) if ( mmde_has_access( 0, $g ) ) return true;
	return false;
}

/* ---------- the content: the whole year, or one week for the free preview ---------- */
function mmde_data( $grade ) {
	$file = __DIR__ . '/app/data-g' . (int) $grade . '.php';
	if ( ! is_readable( $file ) ) return null;
	$raw = file_get_contents( $file );
	if ( ! is_string( $raw ) ) return null;
	$raw  = preg_replace( '/^<\?php.*?\?>\s*/s', '', $raw ); // the files refuse to open on their own
	$data = json_decode( $raw, true );
	return is_array( $data ) ? $data : null;
}
/* only the chosen week ever leaves the server for a visitor */
function mmde_week( $data, $unit, $week ) {
	$w   = ( (int) $unit - 1 ) * 3 + (int) $week;
	$out = array();
	foreach ( $data as $p ) if ( (int) $p['w'] === $w ) $out[] = $p;
	return 5 === count( $out ) ? $out : null;
}

/* ---------- serve the tool ---------- */
add_action( 'template_redirect', function () {
	if ( ! get_query_var( 'mmde' ) ) return;
	$admin = current_user_can( 'manage_woocommerce' );
	$list  = array();
	foreach ( array_keys( mmde_grades() ) as $g ) {
		if ( ! $admin && ! mmde_grade_live( $g ) && ! mmde_has_access( 0, $g ) ) continue;
		if ( ! is_readable( __DIR__ . '/app/data-g' . $g . '.php' ) ) continue;
		$list[ $g ] = array( 'g' => $g, 'url' => mmde_url( $g ), 'owned' => mmde_has_access( 0, $g ) );
	}
	if ( ! $list ) { // nothing published yet: behave like the page does not exist
		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
		nocache_headers();
		return;
	}
	ksort( $list );
	$grade = isset( $_GET['grade'] ) ? (int) $_GET['grade'] : 0; // phpcs:ignore
	if ( ! isset( $list[ $grade ] ) ) {
		$owned = array_keys( array_filter( $list, function ( $x ) { return $x['owned']; } ) );
		$grade = 1 === count( $owned ) ? $owned[0] : ( isset( $list[3] ) ? 3 : array_key_first( $list ) );
	}
	$full       = mmde_has_access( 0, $grade );
	$as_visitor = $admin && ! empty( $_GET['visitor'] ); // phpcs:ignore
	if ( $as_visitor ) $full = false;

	$data = mmde_data( $grade );
	$tpl  = file_get_contents( __DIR__ . '/app/player.php' );
	if ( ! $data || ! is_string( $tpl ) ) return;
	$tpl = preg_replace( '/^<\?php.*?\?>\s*/s', '', $tpl );

	$pid  = mmde_product_id( $grade );
	$base = mmde_url( $grade );
	$cfg  = array( 'grade' => $grade, 'full' => $full, 'grades' => array_values( $list ), 'v' => MMDE_VERSION );
	if ( $admin ) $cfg['admin'] = $as_visitor
		? array( 'url' => $base, 'label' => 'You are seeing the visitor preview. Back to owner view' )
		: array( 'url' => add_query_arg( 'visitor', 1, $base ), 'label' => 'Owner view (only you see this). See it as a visitor' );

	if ( $full ) {
		$show = $data;
	} else {
		$hu    = isset( $_GET['unit'] ); // phpcs:ignore
		$hw    = isset( $_GET['week'] ); // phpcs:ignore
		$pu    = $hu ? max( 1, min( 10, (int) $_GET['unit'] ) ) : 1; // phpcs:ignore
		$pw    = $hw ? max( 1, min( 3, (int) $_GET['week'] ) ) : 1; // phpcs:ignore
		$stage = ( $hu && $hw ) ? 'locked' : ( $hu ? 'week' : 'pick' );
		$show  = 'locked' === $stage ? mmde_week( $data, $pu, $pw ) : array();
		if ( null === $show ) return;
		$keep = $as_visitor ? array( 'visitor' => 1 ) : array();
		if ( 3 !== $grade ) $keep['grade'] = $grade;
		$root = remove_query_arg( array( 'grade', 'visitor', 'unit', 'week' ), $base );
		$u_l  = array();
		$w_l  = array();
		for ( $i = 1; $i <= 10; $i++ ) $u_l[] = add_query_arg( $keep + array( 'unit' => $i ), $root );
		for ( $i = 1; $i <= 3; $i++ ) $w_l[] = add_query_arg( $keep + array( 'unit' => $pu, 'week' => $i ), $root );
		$cfg += array(
			'buy'      => $pid ? get_permalink( $pid ) : home_url( '/' ),
			'login'    => wp_login_url( $base ),
			'loggedIn' => is_user_logged_in(),
			'pv'       => array( 'unit' => $pu, 'week' => $pw, 'stage' => $stage, 'u' => $u_l, 'w' => $w_l ),
		);
	}
	$json = wp_json_encode( $show, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG );
	$html = str_replace( '/*MMDE_DATA*/[]', $json, $tpl );
	$inject = '<meta name="robots" content="noindex,nofollow"><script>window.MM=' . wp_json_encode( $cfg, JSON_HEX_TAG ) . ';</script>';
	$at = stripos( $html, '<head>' );
	if ( false !== $at ) $html = substr_replace( $html, '<head>' . $inject, $at, 6 );
	nocache_headers();
	header( 'X-Robots-Tag: noindex, nofollow' );
	header( 'Content-Type: text/html; charset=utf-8' );
	echo $html; // phpcs:ignore
	exit;
} );

/* ---------- link in My Account for buyers ---------- */
add_filter( 'woocommerce_account_menu_items', function ( $items ) {
	if ( ! mmde_has_any_access() ) return $items;
	$out = array();
	foreach ( $items as $k => $v ) {
		$out[ $k ] = $v;
		if ( 'dashboard' === $k ) $out['mmde'] = 'Daily Editing';
	}
	if ( ! isset( $out['mmde'] ) ) $out['mmde'] = 'Daily Editing';
	return $out;
} );
add_filter( 'woocommerce_get_endpoint_url', function ( $url, $endpoint ) {
	return 'mmde' === $endpoint ? home_url( '/' . MMDE_SLUG . '/' ) : $url;
}, 10, 2 );

/* ---------- [mm_editing_link grade="3"] button for any page ---------- */
add_shortcode( 'mm_editing_link', function ( $a ) {
	$a = shortcode_atts( array( 'text' => 'Open Daily Editing', 'grade' => 3 ), $a );
	return '<a class="button" href="' . esc_url( mmde_url( (int) $a['grade'] ) ) . '">' . esc_html( $a['text'] ) . '</a>';
} );
