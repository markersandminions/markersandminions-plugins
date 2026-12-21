<?php
/**
 * Markers and Minions Member Downloads: Weekly Planner (new version), core.
 * Moved here from WPCode snippets on Nov 17 2026. Loaded by planner-v2.php.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

/* MM Planner v2 - core. Admin-only preview until the option mm_planner_v2_live is set to 1.
   Reuses the plugin's own AJAX (mmmd_plan_ai, mmmd_plan_setup) and snippet 47241 (mmmd_wk_files),
   so download counting and limits are untouched. Reads and writes the same mmmd_plan* keys. */

if ( ! function_exists( 'mm_pv2_on' ) ) {
	function mm_pv2_on() {
		if ( ! is_user_logged_in() || ! function_exists( 'mmmd_planner_can_use' ) ) return false;
		if ( ! function_exists( 'mm_pv2_js' ) || ! function_exists( 'mm_pv2_css' ) ) return false;
		if ( ! is_page( 'weekly-planner' ) ) return false;
		$uid = get_current_user_id();
		if ( ! mmmd_planner_can_use( $uid ) ) return false;
		if ( '1' === (string) get_user_meta( $uid, 'mm_pv2_old', true ) ) return false;
		if ( current_user_can( 'manage_options' ) ) {
			return ! ( isset( $_GET['pv2'] ) && '0' === $_GET['pv2'] );
		}
		return '1' === (string) get_option( 'mm_planner_v2_live', '0' );
	}
}

if ( ! function_exists( 'mm_pv2_bm_ids' ) ) {
	function mm_pv2_bm_ids() {
		$ids = get_transient( 'mm_pv2_bm_ids2' );
		if ( false === $ids ) {
			$ids = get_posts( array( 'post_type' => 'product', 'post_status' => 'publish', 'numberposts' => -1, 'fields' => 'ids', 'meta_key' => '_mmmd_bm_only', 'meta_value' => 'yes' ) );
			$ids = array_map( 'intval', (array) $ids );
			// Planner only: also hide items named for Benchmark lessons that are not flagged Complete only (planning templates, unit openers). Download access is unchanged.
			$named = get_posts( array( 'post_type' => 'product', 'post_status' => 'publish', 'numberposts' => -1, 'fields' => 'ids', 's' => 'Benchmark' ) );
			foreach ( (array) $named as $pid ) {
				$t = get_the_title( $pid );
				if ( preg_match( '/Benchmark (Advance|Adelante)/i', $t ) && ! preg_match( '/Aligned with Benchmark/i', $t ) ) $ids[] = (int) $pid;
			}
			$ids = array_values( array_unique( $ids ) );
			set_transient( 'mm_pv2_bm_ids2', $ids, HOUR_IN_SECONDS );
		}
		return $ids;
	}
}

if ( ! function_exists( 'mm_pv2_config' ) ) {
	function mm_pv2_config() {
		$uid   = get_current_user_id();
		$admin = current_user_can( 'manage_options' );
		$user  = wp_get_current_user();
		$grades = function_exists( 'mmmd_planner_grades' ) ? array_values( array_map( 'strval', (array) mmmd_planner_grades( $uid ) ) ) : array();
		$tier = 'complete'; $plan = ''; $trial = false; $grade = $grades ? $grades[0] : '';
		$subs = array();
		if ( function_exists( 'mmmd_user_memberships' ) ) {
			$ms = (array) mmmd_user_memberships( $uid );
			// One entry per grade (two subscriptions for the same grade count once), for planning two grades together.
			foreach ( $ms as $x ) {
				$g = isset( $x['grade'] ) ? (string) $x['grade'] : '';
				if ( '' === $g || 'all' === $g ) continue;
				$t  = ( isset( $x['tier'] ) && 'essentials' === $x['tier'] ) ? 'essentials' : 'complete';
				$p  = ( isset( $x['plan'] ) && 'annual' === $x['plan'] ) ? 'annual' : 'monthly';
				$tr = ! empty( $x['trial'] );
				if ( ! isset( $subs[ $g ] ) ) {
					$subs[ $g ] = array( 'grade' => $g, 'tier' => $t, 'plan' => $p, 'trial' => $tr );
				} else {
					if ( 'complete' === $t ) $subs[ $g ]['tier'] = 'complete';
					if ( 'annual' === $p ) $subs[ $g ]['plan'] = 'annual';
					if ( ! $tr ) $subs[ $g ]['trial'] = false;
				}
			}
			ksort( $subs, SORT_NUMERIC );
			$subs = array_values( $subs );
			if ( $ms ) {
				$m = $ms[0];
				foreach ( $ms as $x ) { if ( empty( $x['trial'] ) ) { $m = $x; break; } }
				$tier  = ( isset( $m['tier'] ) && 'essentials' === $m['tier'] ) ? 'essentials' : 'complete';
				$plan  = isset( $m['plan'] ) ? (string) $m['plan'] : '';
				$trial = ! empty( $m['trial'] );
				if ( ! empty( $m['grade'] ) ) $grade = (string) $m['grade'];
			}
		}
		$tl = null;
		if ( $trial && $uid && function_exists( 'mmmd_trial_left' ) ) {
			try {
				$t = mmmd_trial_left( $uid );
				if ( is_array( $t ) ) {
					$pids = array();
					foreach ( (array) ( isset( $t['files'] ) ? $t['files'] : array() ) as $k ) { $pids[] = (int) strtok( (string) $k, ':' ); }
					$tl = array(
						'left' => (int) ( isset( $t['left'] ) ? $t['left'] : 0 ),
						'pids' => array_values( array_unique( $pids ) ),
						'next' => ! empty( $t['next'] ) ? wp_date( 'l \a\t g:i A', (int) $t['next'] ) : '',
					);
				}
			} catch ( \Throwable $e ) { $tl = null; }
		}
		$res = array();
		if ( function_exists( 'mmmd_planner_resources' ) ) {
			foreach ( $grades as $g ) { $res[ $g ] = mmmd_planner_resources( $uid, $g ); }
		}
		$limit = function_exists( 'mmmd_get' ) ? (int) mmmd_get( 'ai_monthly' ) : 10;
		if ( $limit < 1 ) $limit = 10;
		$used = function_exists( 'mmmd_planner_ai_used' ) ? (int) mmmd_planner_ai_used( $uid ) : 0;
		$paid = 0; $any_ess = false;
		foreach ( $subs as $x ) { if ( ! $x['trial'] ) $paid++; if ( 'essentials' === $x['tier'] ) $any_ess = true; }
		return array(
			'ajax'     => admin_url( 'admin-ajax.php' ),
			'nonce'    => wp_create_nonce( 'mmmd_plan' ),
			'pv2nonce' => wp_create_nonce( 'mm_pv2' ),
			'admin'    => $admin,
			'grades'   => $grades,
			'grade'    => (string) $grade,
			'tier'     => $tier,
			'plan'     => $plan,
			'trial'    => $trial,
			'trialLeft' => $tl,
			'res'      => $res,
			'eds'      => function_exists( 'mmmd_edition_list' ) ? mmmd_edition_list() : array(),
			'ai'       => function_exists( 'mmmd_planner_ai_on' ) ? (bool) mmmd_planner_ai_on() : false,
			'aiLimit'  => $limit,
			'aiLeft'   => $admin ? $limit : max( 0, $limit - $used ),
			'bmIds'    => ( $admin || 'essentials' === $tier || $any_ess ) ? mm_pv2_bm_ids() : array(),
			'subs'     => $subs,
			// Two grades in one planner: teachers get it once the option mm_planner_combo_live is 1. The admin previews it as "Two grades".
			'multi'    => ! $admin && $paid >= 2 && '1' === (string) get_option( 'mm_planner_combo_live', '0' ),
			'name'     => $user->first_name ? $user->first_name : $user->display_name,
			'shopUrl'  => home_url( '/shop/?mylibrary=1' ),
		);
	}
}

if ( ! function_exists( 'mm_pv2_offered' ) ) {
	function mm_pv2_offered() {
		if ( ! is_user_logged_in() || ! function_exists( 'mmmd_planner_can_use' ) || ! is_page( 'weekly-planner' ) ) return false;
		if ( ! mmmd_planner_can_use( get_current_user_id() ) ) return false;
		return current_user_can( 'manage_options' ) || '1' === (string) get_option( 'mm_planner_v2_live', '0' );
	}
}

if ( ! function_exists( 'mm_pv2_switch_bar' ) ) {
	function mm_pv2_switch_bar( $to_old ) {
		$msg = $to_old ? "You're using the new planner." : "You're using the old planner.";
		$lab = $to_old ? 'Revert to the old planner' : 'Switch to the new planner';
		$out  = '<style id="mm-pv2-sw-css">.mmpv2-sw{display:flex;flex-wrap:wrap;align-items:center;justify-content:flex-end;gap:8px 12px;margin:0 0 14px;font-size:15px;color:#3d4a4a}.mmpv2-sw button{background:#fff;border:1.5px solid #397E83;color:#145252;border-radius:999px;padding:8px 16px;font:inherit;font-weight:600;cursor:pointer;line-height:1.2}.mmpv2-sw button:hover{background:#E4F3F3}.mmpv2-sw button[disabled]{opacity:.6;cursor:default}.mmpv2-sw .mmpv2-sw-err{flex-basis:100%;text-align:right;color:#b3261e;font-size:14px}@media (max-width:700px){.mmpv2-sw{padding:0 16px}}</style>' . "\n";
		$out .= '<div id="mmpv2-sw" class="mmpv2-sw"><span>' . esc_html( $msg ) . '</span><button type="button" id="mmpv2-sw-btn">' . esc_html( $lab ) . '</button></div>' . "\n";
		$cfg  = array( 'a' => admin_url( 'admin-ajax.php' ), 'n' => wp_create_nonce( 'mm_pv2' ), 'v' => $to_old ? 'old' : 'new', 'l' => $lab );
		$out .= '<script id="mm-pv2-sw-js">(function(){var C=' . wp_json_encode( $cfg ) . ',w=document.getElementById("mmpv2-sw"),b=document.getElementById("mmpv2-sw-btn");if(!w||!b)return;var t=document.getElementById(C.v==="old"?"mmpv2":"mmp");if(t&&t.parentNode){t.parentNode.insertBefore(w,t);}b.addEventListener("click",function(){var e=w.querySelector(".mmpv2-sw-err");if(e)e.parentNode.removeChild(e);b.disabled=true;b.textContent="Switching...";var f=new FormData();f.append("action","mm_pv2_pref");f.append("n",C.n);f.append("v",C.v);fetch(C.a,{method:"POST",body:f,credentials:"same-origin"}).then(function(r){return r.json();}).then(function(j){if(j&&j.success){location.href=location.pathname;}else{throw 0;}}).catch(function(){b.disabled=false;b.textContent=C.l;var m=document.createElement("span");m.className="mmpv2-sw-err";m.textContent="That didn\'t work. Please reload the page and try again.";w.appendChild(m);});});})();</script>' . "\n";
		return $out;
	}
}

/* Each teacher can go back to the old planner, and back again. Saved per teacher in user meta mm_pv2_old. */
add_action( 'wp_ajax_mm_pv2_pref', function () {
	if ( ! check_ajax_referer( 'mm_pv2', 'n', false ) ) wp_send_json_error( 'Please reload the page and try again.' );
	$uid = get_current_user_id();
	if ( ! $uid ) wp_send_json_error( 'Please sign in again.' );
	$v = isset( $_POST['v'] ) ? (string) $_POST['v'] : '';
	if ( 'old' === $v ) {
		update_user_meta( $uid, 'mm_pv2_old', '1' );
		update_option( 'mm_pv2_reverts', (int) get_option( 'mm_pv2_reverts', 0 ) + 1, false );
	} elseif ( 'new' === $v ) {
		delete_user_meta( $uid, 'mm_pv2_old' );
	} else {
		wp_send_json_error( 'Unknown choice.' );
	}
	wp_send_json_success( array( 'v' => $v ) );
} );

/* Admin only: switch the new planner on (1) or off (0) for every teacher. */
add_action( 'wp_ajax_mm_pv2_live', function () {
	if ( ! current_user_can( 'manage_options' ) || ! check_ajax_referer( 'mm_pv2', 'n', false ) ) wp_send_json_error( 'Not allowed.' );
	$v = ( isset( $_POST['v'] ) && '1' === (string) $_POST['v'] ) ? '1' : '0';
	update_option( 'mm_planner_v2_live', $v, true );
	wp_send_json_success( array( 'live' => get_option( 'mm_planner_v2_live' ) ) );
} );

/* Admin only: switch planning two grades together on (1) or off (0) for every teacher with two grade subscriptions. */
add_action( 'wp_ajax_mm_pv2_combo_live', function () {
	if ( ! current_user_can( 'manage_options' ) || ! check_ajax_referer( 'mm_pv2', 'n', false ) ) wp_send_json_error( 'Not allowed.' );
	$v = ( isset( $_POST['v'] ) && '1' === (string) $_POST['v'] ) ? '1' : '0';
	update_option( 'mm_planner_combo_live', $v, true );
	wp_send_json_success( array( 'live' => get_option( 'mm_planner_combo_live' ) ) );
} );

/* New planner page: leave out the old planner's script. It ran underneath the new one and saved a filled Unit 1, Week 1 the moment the page opened. The old planner's markup stays (the new one takes its place). The script is inline in the [mmmd_planner] output; a speed step can later move it to an external file (mm_js), so both forms are covered. */
if ( ! function_exists( 'mm_pv2_strip_old' ) ) {
	function mm_pv2_strip_old( $html ) {
		if ( ! is_string( $html ) || false === strpos( $html, 'id="mmp"' ) ) return $html;
		$out = $html;
		$s = strpos( $out, 'id="mmp"' );
		while ( false !== ( $s = strpos( $out, '<script>', $s ) ) ) {
			$e = strpos( $out, '</script>', $s );
			if ( false === $e ) break;
			if ( preg_match( '#^<script>\s*\(function\(\)\{\s*var C=#', substr( $out, $s, 80 ) ) ) { $out = substr_replace( $out, '', $s, $e + 9 - $s ); break; }
			$s = $e;
		}
		$out2 = preg_replace( '#<script[^>]*\bsrc=["\'][^"\']*[?&](?:amp;|\#038;)?mm_js=[^>]*>\s*</script>#i', '', $out, 1 );
		return null === $out2 ? $out : $out2;
	}
}
add_filter( 'do_shortcode_tag', function ( $out, $tag ) {
	if ( 'mmmd_planner' !== $tag || ! mm_pv2_on() ) return $out;
	$new = mm_pv2_strip_old( $out );
	return $new . ( $new !== $out ? '<!-- mm-pv2: old planner script left out -->' : '<!-- mm-pv2: old planner script not found -->' );
}, 20, 2 );
add_action( 'template_redirect', function () {
	if ( mm_pv2_on() ) ob_start( 'mm_pv2_strip_old' );
}, 1 );

/* Old planner page for a teacher who chose it: a button back to the new one. */
add_action( 'wp_footer', function () {
	if ( mm_pv2_on() || ! mm_pv2_offered() ) return;
	echo mm_pv2_switch_bar( false );
}, 5 );

add_action( 'wp_head', function () {
	if ( ! mm_pv2_on() ) return;
	echo "<style id=\"mm-pv2-css\">#mmp{display:none!important}\n" . mm_pv2_css() . "</style>\n";
}, 99 );

add_action( 'wp_footer', function () {
	if ( ! mm_pv2_on() ) return;
	echo '<div id="mmpv2" aria-live="off"></div>' . "\n";
	echo '<script id="mm-pv2-mount">(function(){var n=document.getElementById("mmpv2"),o=document.getElementById("mmp");if(o&&o.parentNode){o.parentNode.insertBefore(n,o);o.parentNode.removeChild(o);}else{var m=document.querySelector(".entry-content, main, #content");if(m)m.insertBefore(n,m.firstChild);}})();</script>' . "\n";
	echo '<script id="mm-pv2-cfg">window.MMPV2=' . wp_json_encode( mm_pv2_config() ) . ';</script>' . "\n";
	echo '<script id="mm-pv2-app">' . mm_pv2_js() . "</script>\n";
	echo mm_pv2_switch_bar( true );
}, 1 );

/* Product pages: a planner link with ?mm_unit=N (and mm_ed) shows only that unit's files, with a Show all units button. Admin only until live. */
add_action( 'wp_footer', function () {
	if ( ! function_exists( 'is_product' ) || ! is_product() || empty( $_GET['mm_unit'] ) ) return;
	if ( ! current_user_can( 'manage_options' ) && '1' !== (string) get_option( 'mm_planner_v2_live', '0' ) ) return;
	$u  = (int) $_GET['mm_unit'];
	$ed = isset( $_GET['mm_ed'] ) ? preg_replace( '/[^a-z0-9]/', '', strtolower( (string) wp_unslash( $_GET['mm_ed'] ) ) ) : '';
	if ( $u < 1 || $u > 12 ) return;
	echo '<style>.mmpv2-hideu{display:none!important}.mmpv2-unitnote{margin:6px 0 10px;padding:8px 12px;background:#f3faf9;border-radius:8px;color:#145252;font-weight:600}.mmpv2-unitnote button{background:none;border:0;color:#145252;text-decoration:underline;cursor:pointer;font:inherit;padding:0;margin-left:8px}</style>' . "\n";
	echo '<script id="mm-pv2-unit">(function(){var U=' . $u . ',E=' . wp_json_encode( $ed ) . ';function run(){var box=document.querySelector(".mmmd-box.mmmd-member");if(!box)return;var gs=box.querySelectorAll(".mmmd-ed-group"),hit=0;gs.forEach(function(g){var m=(g.getAttribute("data-ed")||"").match(/^Unit (\\d+)/);if(m&&+m[1]!==U)g.classList.add("mmpv2-hideu");else if(m)hit++;});if(!hit){gs.forEach(function(g){g.classList.remove("mmpv2-hideu");});return;}var s=box.querySelector("select.mmmd-ed");if(E&&s&&s.value!==E&&s.querySelector("option[value=\\""+E+"\\"]")){s.value=E;s.dispatchEvent(new Event("change",{bubbles:true}));}var n=document.createElement("p");n.className="mmpv2-unitnote";n.textContent="Showing Unit "+U+" only.";var b=document.createElement("button");b.type="button";b.textContent="Show all units";b.onclick=function(){gs.forEach(function(g){g.classList.remove("mmpv2-hideu");});n.parentNode.removeChild(n);};n.appendChild(b);var h=box.querySelector("h3");if(h&&h.nextSibling)box.insertBefore(n,h.nextSibling);else box.insertBefore(n,box.firstChild);}if(document.readyState==="loading")document.addEventListener("DOMContentLoaded",run);else run();})();</script>' . "\n";
}, 99 );

/* Feedback: emails Toluca through WordPress mail. 5 a day per teacher, honeypot and timing spam check. */
add_action( 'wp_ajax_mm_pv2_feedback', function () {
	if ( ! check_ajax_referer( 'mm_pv2', 'n', false ) ) wp_send_json_error( 'Please reload the page and try again.' );
	$uid = get_current_user_id();
	if ( ! function_exists( 'mmmd_planner_can_use' ) || ! mmmd_planner_can_use( $uid ) ) wp_send_json_error( 'Please sign in again.' );
	if ( '' !== trim( (string) wp_unslash( $_POST['website'] ?? '' ) ) ) wp_send_json_success( array( 'ok' => 1 ) );
	if ( (int) ( $_POST['t'] ?? 0 ) < 3 ) wp_send_json_error( 'That was quick! Please read it over once and press Send again.' );
	$msg = trim( sanitize_textarea_field( wp_unslash( $_POST['msg'] ?? '' ) ) );
	if ( strlen( $msg ) < 5 ) wp_send_json_error( 'Tell me a little more first.' );
	if ( strlen( $msg ) > 4000 ) $msg = substr( $msg, 0, 4000 );
	if ( preg_match_all( '#https?://#i', $msg ) > 3 ) wp_send_json_error( 'Please send fewer links.' );
	$day = current_time( 'Y-m-d' );
	$log = get_user_meta( $uid, 'mm_pv2_fb', true );
	if ( ! is_array( $log ) || ( $log['d'] ?? '' ) !== $day ) $log = array( 'd' => $day, 'n' => 0 );
	if ( $log['n'] >= 5 ) wp_send_json_error( 'You have sent 5 notes today. Thank you! Please send more tomorrow.' );
	$types = array( 'Request a feature', "Something isn't working", 'Request a resource', 'Other' );
	$type  = sanitize_text_field( wp_unslash( $_POST['type'] ?? 'Other' ) );
	if ( ! in_array( $type, $types, true ) ) $type = 'Other';
	$u     = wp_get_current_user();
	$name  = trim( $u->first_name . ' ' . $u->last_name ); if ( ! $name ) $name = $u->display_name;
	$grade = sanitize_text_field( wp_unslash( $_POST['grade'] ?? '' ) );
	$plan  = sanitize_text_field( wp_unslash( $_POST['plan'] ?? '' ) );
	$page  = esc_url_raw( wp_unslash( $_POST['page'] ?? '' ) );
	$body  = "New planner feedback\n\nType: {$type}\nFrom: {$name} <{$u->user_email}>\nGrade: {$grade}\nPlan: {$plan}\nPage: {$page}\n\n{$msg}\n\nReply to this email to answer the teacher.";
	$headers = array( 'Reply-To: ' . str_replace( array( "\r", "\n" ), '', $name ) . ' <' . $u->user_email . '>' );
	$sent = wp_mail( 'markersandminions@gmail.com', 'Planner feedback: ' . $type . ( $grade ? ' (Grade ' . $grade . ')' : '' ), $body, $headers );
	if ( ! $sent ) wp_send_json_error( 'That did not send. Please try again in a minute.' );
	$log['n']++;
	update_user_meta( $uid, 'mm_pv2_fb', $log );
	wp_send_json_success( array( 'ok' => 1 ) );
} );

/* Admin only, read only: hands back a teacher's saved planner copy so it can be tested in the practice copy. Changes nothing. */
add_action( 'wp_ajax_mm_pv2_peek', function () {
	if ( ! current_user_can( 'manage_options' ) || ! check_ajax_referer( 'mm_pv2', 'n', false ) ) wp_send_json_error( 'Not allowed.' );
	$who = sanitize_text_field( wp_unslash( $_POST['who'] ?? '' ) );
	$u = is_numeric( $who ) ? get_user_by( 'id', (int) $who ) : get_user_by( 'email', $who );
	if ( ! $u ) wp_send_json_error( 'No account found for that.' );
	$raw = get_user_meta( $u->ID, '_mm_planner_sync', true );
	$data = is_array( $raw ) ? $raw : ( is_string( $raw ) && '' !== $raw ? json_decode( $raw, true ) : array() );
	if ( ! is_array( $data ) || ! $data ) wp_send_json_error( 'That account has no saved planner weeks.' );
	if ( isset( $data['data'] ) && is_array( $data['data'] ) ) $data = $data['data'];
	$out = array();
	foreach ( $data as $k => $v ) { if ( preg_match( '/^mmmd_plan|^mmmd_ed$/', (string) $k ) ) $out[ $k ] = is_string( $v ) ? $v : wp_json_encode( $v ); }
	$grade = ''; $tier = 'complete';
	if ( function_exists( 'mmmd_user_memberships' ) ) { $ms = (array) mmmd_user_memberships( $u->ID ); if ( $ms ) { $grade = (string) ( $ms[0]['grade'] ?? '' ); $tier = ( 'essentials' === ( $ms[0]['tier'] ?? '' ) ) ? 'essentials' : 'complete'; } }
	wp_send_json_success( array( 'who' => $u->display_name, 'data' => $out, 'grade' => $grade, 'tier' => $tier ) );
} );
