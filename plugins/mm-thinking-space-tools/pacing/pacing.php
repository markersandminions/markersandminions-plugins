<?php
defined( 'ABSPATH' ) || exit;

define( 'MMPP_SLUG', 'pacing-planner' );
define( 'MMPP_DIR', plugin_dir_path( __FILE__ ) );

/* ---------- address ---------- */
add_action( 'init', function () { add_rewrite_rule( '^' . MMPP_SLUG . '/?$', 'index.php?mmpp=1', 'top' ); } );
add_filter( 'query_vars', function ( $v ) { $v[] = 'mmpp'; return $v; } );
register_activation_hook( __FILE__, function () {
	add_rewrite_rule( '^' . MMPP_SLUG . '/?$', 'index.php?mmpp=1', 'top' );
	flush_rewrite_rules();
	if ( ! wp_next_scheduled( 'mmpp_daily_sync' ) ) wp_schedule_event( time() + 300, 'daily', 'mmpp_daily_sync' );
} );
register_deactivation_hook( __FILE__, function () { flush_rewrite_rules(); wp_clear_scheduled_hook( 'mmpp_daily_sync' ); } );

function mmpp_url( $args = array() ) { return add_query_arg( $args, home_url( '/' . MMPP_SLUG . '/' ) ); }

/* ---------- member list ---------- */
function mmpp_members() { $m = get_option( 'mmpp_members', array() ); return is_array( $m ) ? $m : array(); }
function mmpp_set_members( $emails ) {
	$clean = array();
	foreach ( (array) $emails as $e ) { $e = strtolower( trim( $e ) ); if ( is_email( $e ) ) $clean[ $e ] = 1; }
	update_option( 'mmpp_members', array_keys( $clean ), false );
	return count( $clean );
}
/* 3.1.0: one answer to "is this a member", shared by the Pacing Planner and the thinking partners.
   Yes for: always allowed emails, test members, anyone with a Thinking Space subscription bought on this site,
   and the Circle list (until "Circle has closed" is ticked in the settings). */
function mmpp_circle_off() { return (bool) get_option( 'mmpp_circle_off', 0 ); }
function mmpp_is_member_email( $email ) {
	$e = strtolower( trim( (string) $email ) );
	if ( '' === $e ) return false;
	if ( in_array( $e, array_map( 'strtolower', mmpp_extra() ), true ) ) return true;
	if ( function_exists( 'mmtsm_testers' ) && in_array( $e, mmtsm_testers(), true ) ) return true;
	if ( function_exists( 'mmtsm_join_plan_email' ) && '' !== mmtsm_join_plan_email( $e ) ) return true;
	if ( mmpp_circle_off() ) return false;
	return in_array( $e, mmpp_members(), true );
}
function mmpp_user_is_member( $user = null ) {
	$user = $user ?: wp_get_current_user();
	if ( ! $user || ! $user->ID ) return false;
	if ( user_can( $user, 'manage_woocommerce' ) || user_can( $user, 'manage_options' ) ) return true;
	if ( function_exists( 'mmtsm_join_plan' ) && '' !== (string) mmtsm_join_plan( $user->ID ) ) return true; /* joined on the site */
	return mmpp_is_member_email( $user->user_email );
}
/* 3.1.0: Join buttons go to the Thinking Space page on this site. A saved Circle address is ignored, because joining now happens here. */
function mmpp_join_url() { $u = (string) get_option( 'mmpp_join', '' ); if ( '' === $u || false !== stripos( $u, 'circle.so' ) ) return home_url( '/thinking-space/' ); return $u; }

/* ---------- Circle sync (optional, needs a Circle Admin API token) ---------- */
function mmpp_extra() { $m = get_option( 'mmpp_extra', array() ); return is_array( $m ) ? $m : array(); }
function mmpp_circle_sync() {
	$token = trim( (string) get_option( 'mmpp_circle_token', '' ) );
	if ( ! $token ) return array( false, 'No Circle token saved.' );
	$emails = array(); $page = 1;
	do {
		$r = wp_remote_get( 'https://app.circle.so/api/admin/v2/community_member_subscriptions?status=active,trial,trialing,past_due&per_page=100&page=' . $page, array(
			'timeout' => 25, 'headers' => array( 'Authorization' => 'Bearer ' . $token, 'Accept' => 'application/json' ) ) );
		if ( is_wp_error( $r ) ) return array( false, 'Circle could not be reached: ' . $r->get_error_message() );
		$code = wp_remote_retrieve_response_code( $r );
		if ( $code !== 200 ) return array( false, 'Circle said no (code ' . $code . '). Check the token.' );
		$j = json_decode( wp_remote_retrieve_body( $r ), true );
		$recs = isset( $j['records'] ) && is_array( $j['records'] ) ? $j['records'] : array();
		foreach ( $recs as $rec ) {
			$st = strtolower( (string) ( $rec['status'] ?? '' ) );
			if ( in_array( $st, array( 'canceled', 'cancelled', 'ended', 'expired', 'incomplete_expired', 'unpaid' ), true ) ) continue;
			if ( ! empty( $rec['ends_at'] ) && strtotime( $rec['ends_at'] ) && strtotime( $rec['ends_at'] ) < time() ) continue;
			if ( ! empty( $rec['community_member_email'] ) ) $emails[] = $rec['community_member_email'];
		}
		$more = ! empty( $j['has_next_page'] ) && $recs;
		$page++;
	} while ( $more && $page < 60 );
	if ( ! $emails ) return array( false, 'Circle answered but sent no active subscriptions, so the list was left as it was.' );
	$paying = count( array_unique( array_map( 'strtolower', $emails ) ) );
	$n = mmpp_set_members( array_merge( $emails, mmpp_extra() ) );
	return array( true, 'Synced from Circle: ' . $paying . ' paying members plus ' . count( mmpp_extra() ) . ' always allowed = ' . $n . ' with access.' );
}
add_action( 'mmpp_daily_sync', function () {
	if ( ! get_option( 'mmpp_circle_token' ) || mmpp_circle_off() ) return;
	list( $ok, $msg ) = mmpp_circle_sync();
	update_option( 'mmpp_last_sync', current_time( 'mysql' ) . ' · ' . $msg, false );
} );

/* ---------- emailed sign in link ---------- */
function mmpp_send_link( $email ) {
	$email = strtolower( trim( $email ) );
	if ( ! is_email( $email ) || ! mmpp_is_member_email( $email ) ) return false;
	if ( get_transient( 'mmpp_rl_' . md5( $email ) ) ) return true;
	set_transient( 'mmpp_rl_' . md5( $email ), 1, 60 );
	$user = get_user_by( 'email', $email );
	/* 3.2.0: admin accounts never get an emailed sign in link. They sign in the normal way. */
	if ( $user && ( user_can( $user, 'manage_options' ) || user_can( $user, 'manage_woocommerce' ) ) ) return false;
	if ( ! $user ) {
		$base = sanitize_user( strstr( $email, '@', true ), true ); $base = $base ? $base : 'teacher'; $login = $base; $i = 1;
		while ( username_exists( $login ) ) { $login = $base . $i++; }
		$id = wp_insert_user( array( 'user_login' => $login, 'user_email' => $email, 'user_pass' => wp_generate_password( 24 ), 'role' => get_role( 'customer' ) ? 'customer' : 'subscriber' ) );
		if ( is_wp_error( $id ) ) return false;
		$user = get_user_by( 'id', $id );
	}
	$token = wp_generate_password( 40, false );
	update_user_meta( $user->ID, '_mmpp_login', array( 'h' => hash_hmac( 'sha256', $token, wp_salt( 'auth' ) ), 'x' => time() + 1800 ) );
	$link = mmpp_url( array( 'mmpp_t' => $token, 'mmpp_u' => $user->ID ) );
	$body = '<div style="font-family:Arial,sans-serif;font-size:16px;line-height:1.5;color:#1f2a2b">'
		. '<p>Hi! Here is your sign in link for your Thinking Space tools:</p>'
		. '<p><a href="' . esc_url( $link ) . '" style="display:inline-block;background:#397E83;color:#fff;padding:12px 22px;border-radius:999px;text-decoration:none;font-weight:bold">Sign me in</a></p>'
		. '<p style="color:#5d6a6b;font-size:14px">The link works once and expires in 30 minutes. After you click it, you stay signed in on this computer.</p>'
		. '<p>Toluca<br>Markers and Minions</p></div>';
	wp_mail( $email, 'Your Thinking Space sign in link', $body, array( 'Content-Type: text/html; charset=UTF-8' ) );
	return true;
}
function mmpp_check_token() {
	$uid = absint( $_GET['mmpp_u'] ?? 0 ); $tok = sanitize_text_field( wp_unslash( $_GET['mmpp_t'] ?? '' ) );
	$m = $uid ? get_user_meta( $uid, '_mmpp_login', true ) : null;
	if ( ! $m || empty( $m['h'] ) || time() > (int) $m['x'] || ! hash_equals( $m['h'], hash_hmac( 'sha256', $tok, wp_salt( 'auth' ) ) ) ) return false;
	delete_user_meta( $uid, '_mmpp_login' );
	wp_set_current_user( $uid ); wp_set_auth_cookie( $uid, true );
	return true;
}

/* ---------- sign in request through the REST API (keeps anti spam form filters out of the way) ---------- */
add_action( 'rest_api_init', function () {
	/* members load any unit's lessons (grades 1 to 5, units 1 to 10, every edition) */
	register_rest_route( 'mmpp/v1', '/unit', array(
		'methods' => 'GET',
		'permission_callback' => function () { return is_user_logged_in() && mmpp_user_is_member(); },
		'callback' => function ( WP_REST_Request $r ) {
			$k = preg_replace( '/[^a-z0-9-]/', '', strtolower( (string) $r->get_param( 'k' ) ) );
			$all = mmts_data( MMPP_DIR . 'data/units.php' );
			if ( empty( $all[ $k ] ) ) return new WP_REST_Response( array( 'error' => 'That unit isn\'t in the library yet.' ), 404 );
			return $all[ $k ];
		},
	) );
	register_rest_route( 'mmpp/v1', '/link', array(
		'methods' => 'POST', 'permission_callback' => '__return_true',
		'callback' => function ( WP_REST_Request $r ) {
			$ip = md5( $_SERVER['REMOTE_ADDR'] ?? '' ); $k = 'mmpp_ip_' . $ip; $n = (int) get_transient( $k );
			if ( $n >= 8 ) return new WP_REST_Response( array( 'ok' => false, 'msg' => 'Too many tries. Please wait a few minutes.' ), 429 );
			set_transient( $k, $n + 1, 600 );
			$found = mmpp_send_link( sanitize_email( (string) $r->get_param( 'email' ) ) );
			return array( 'ok' => true, 'found' => (bool) $found );
		},
	) );
} );

/* ---------- pages ---------- */
add_action( 'template_redirect', function () {
	if ( ! get_query_var( 'mmpp' ) ) return;
	nocache_headers();
	if ( isset( $_GET['mmpp_t'] ) ) {
		if ( mmpp_check_token() ) { wp_safe_redirect( mmpp_url() ); exit; }
		mmpp_signin_page( 'expired' ); exit;
	}
	if ( isset( $_GET['signin'] ) ) {
		if ( 'POST' === $_SERVER['REQUEST_METHOD'] && isset( $_POST['mmpp_email'] ) && wp_verify_nonce( $_POST['_mmpp'] ?? '', 'mmpp_signin' ) ) {
			mmpp_send_link( sanitize_email( wp_unslash( $_POST['mmpp_email'] ) ) );
			mmpp_signin_page( 'sent' ); exit;
		}
		if ( mmpp_user_is_member() ) { wp_safe_redirect( mmpp_url() ); exit; }
		mmpp_signin_page( is_user_logged_in() ? 'notmember' : '' ); exit;
	}
	$member = mmpp_user_is_member() && empty( $_GET['visitor'] );
	$g = absint( $_GET['grade'] ?? 0 );
	$mm = array(
		'member' => $member, 'publisher' => ! $member, 'admin' => current_user_can( 'manage_woocommerce' ),
		'join' => mmpp_join_url(), 'signin' => mmpp_url( array( 'signin' => 1 ) ),
		'sample' => in_array( $g, array( 1, 2, 3, 4, 5 ), true ) ? 'g' . $g : 'g3',
		'tp' => function_exists( 'mmtp_tools' ) ? home_url( '/thinking-partners/' ) : '',
		'unitApi' => $member ? esc_url_raw( rest_url( 'mmpp/v1/unit' ) ) : '', 'nonce' => $member ? wp_create_nonce( 'wp_rest' ) : '',
	);
	$html = file_get_contents( MMPP_DIR . 'app/planner.php' );
	$html = preg_replace( '/^<\?php[^?]*\?>\s*/', '', $html );
	$inject = '<script>window.MM=' . wp_json_encode( $mm ) . ';</script>';
	$pos = strpos( $html, '<head>' );
	if ( false !== $pos ) $html = substr_replace( $html, '<head>' . $inject, $pos, 6 );
	status_header( 200 ); header( 'Content-Type: text/html; charset=utf-8' );
	echo $html; exit;
} );

function mmpp_signin_page( $state ) {
	status_header( 200 ); header( 'Content-Type: text/html; charset=utf-8' );
	$msg = array(
		''          => 'Enter the email you use for The Thinking Space and we\'ll send you a sign in link. No password needed.',
		'sent'      => 'If that email belongs to a Thinking Space member, a sign in link is on its way. Check your inbox (and your spam folder) in a minute or two.',
		'expired'   => 'That link has expired or was already used. Enter your email to get a fresh one.',
		'notmember' => 'You\'re signed in, but this account\'s email isn\'t on the Thinking Space member list. Enter the email you joined The Thinking Space with.',
	);
	?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Sign in · The Thinking Space</title>
	<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;700&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
	<style>body{margin:0;min-height:100vh;display:grid;place-items:center;background:linear-gradient(135deg,#E4F5F5,#FDEBEF);font-family:Poppins,system-ui,sans-serif;color:#1f2a2b;padding:16px;box-sizing:border-box}
	.c{background:#fff;border-radius:22px;padding:28px;max-width:440px;width:100%;box-shadow:0 14px 40px rgba(0,0,0,.08)}h1{font-family:Outfit,sans-serif;margin:0 0 8px;font-size:26px}p{color:#5d6a6b;line-height:1.55}
	input{width:100%;box-sizing:border-box;border:1.5px solid #E2E8E8;border-radius:12px;padding:12px;font:inherit;margin:6px 0 12px}button{border:0;border-radius:999px;background:#397E83;color:#fff;font:600 16px Outfit,sans-serif;padding:12px 22px;cursor:pointer;width:100%}
	a{color:#397E83}</style></head><body><div class="c"><h1>💡 The Thinking Space</h1><p><?php echo esc_html( $msg[ $state ] ?? $msg[''] ); ?></p>
	<?php if ( 'sent' !== $state ) : ?><form id="mmppf" method="post" action="<?php echo esc_url( mmpp_url( array( 'signin' => 1 ) ) ); ?>"><?php wp_nonce_field( 'mmpp_signin', '_mmpp' ); ?>
	<input type="email" name="mmpp_email" id="mmppe" required placeholder="you@school.org" autocomplete="email"><button type="submit" id="mmppb">Email me a sign in link</button></form>
	<script>document.getElementById("mmppf").addEventListener("submit",function(e){e.preventDefault();var b=document.getElementById("mmppb");b.disabled=true;b.textContent="Sending…";
	fetch(<?php echo wp_json_encode( esc_url_raw( rest_url( 'mmpp/v1/link' ) ) ); ?>,{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify({email:document.getElementById("mmppe").value})})
	.then(function(r){return r.json()}).then(function(j){var p=document.querySelector(".c p");
	if(j.ok&&j.found){p.textContent="Check your inbox! We just sent your sign in link. (If it's not there in a minute or two, check your spam folder.)";document.getElementById("mmppf").remove();return;}
	p.textContent=j.ok?"We couldn't find that email on The Thinking Space member list. Try the email you used to join The Thinking Space.":(j.msg||"Something went wrong. Please try again.");b.disabled=false;b.textContent="Email me a sign in link";})
	.catch(function(){b.disabled=false;b.textContent="Email me a sign in link";});});</script><?php endif; ?>
	<p style="font-size:14px;margin-top:16px">Not a member yet? <a href="<?php echo esc_url( mmpp_join_url() ); ?>">Join The Thinking Space</a> · <a href="<?php echo esc_url( mmpp_url() ); ?>">Try the free sample unit</a></p></div></body></html><?php
}

/* ---------- settings page ---------- */
add_action( 'admin_menu', function () {
	add_options_page( 'Pacing Planner', 'Pacing Planner', 'manage_options', 'mmpp', 'mmpp_settings_page' );
} );
function mmpp_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) return;
	$note = '';
	if ( isset( $_POST['mmpp_save'] ) && check_admin_referer( 'mmpp_settings' ) ) {
		update_option( 'mmpp_join', esc_url_raw( wp_unslash( $_POST['mmpp_join'] ?? '' ) ), false );
		$tok = trim( sanitize_text_field( wp_unslash( $_POST['mmpp_circle_token'] ?? '' ) ) ); if ( '' !== $tok ) update_option( 'mmpp_circle_token', $tok, false ); /* 3.1.0: a blank box keeps the saved token */
		update_option( 'mmpp_circle_off', empty( $_POST['mmpp_circle_off'] ) ? 0 : 1, false );
		$extra = array(); foreach ( preg_split( '/[\s,;]+/', wp_unslash( $_POST['mmpp_extra'] ?? '' ) ) as $e ) { $e = strtolower( trim( $e ) ); if ( is_email( $e ) ) $extra[] = $e; }
		update_option( 'mmpp_extra', array_values( array_unique( $extra ) ), false );
		$emails = preg_split( '/[\s,;]+/', wp_unslash( $_POST['mmpp_members'] ?? '' ) );
		if ( ! empty( $_FILES['mmpp_csv']['tmp_name'] ) && is_uploaded_file( $_FILES['mmpp_csv']['tmp_name'] ) ) {
			preg_match_all( '/[A-Z0-9._%+\-]+@[A-Z0-9.\-]+\.[A-Z]{2,}/i', file_get_contents( $_FILES['mmpp_csv']['tmp_name'] ), $mm );
			$emails = ! empty( $_POST['mmpp_csv_replace'] ) ? $mm[0] : array_merge( $emails, $mm[0] );
		}
		$n = mmpp_set_members( array_merge( $emails, mmpp_extra() ) );
		$note = 'Saved. ' . $n . ' members on the list.';
	}
	if ( isset( $_POST['mmpp_sync'] ) && check_admin_referer( 'mmpp_settings' ) ) {
		list( $ok, $msg ) = mmpp_circle_sync();
		update_option( 'mmpp_last_sync', current_time( 'mysql' ) . ' · ' . $msg, false );
		$note = $msg;
	}
	$members = mmpp_members();
	?><div class="wrap"><h1>Pacing Planner</h1>
	<?php if ( $note ) echo '<div class="notice notice-success"><p>' . esc_html( $note ) . '</p></div>'; ?>
	<p>Free sample: <a href="<?php echo esc_url( mmpp_url() ); ?>" target="_blank"><?php echo esc_html( mmpp_url() ); ?></a> · You always see the member version. <a href="<?php echo esc_url( mmpp_url( array( 'visitor' => 1 ) ) ); ?>" target="_blank">See it as a visitor</a></p>
	<form method="post" enctype="multipart/form-data"><?php wp_nonce_field( 'mmpp_settings' ); ?>
	<table class="form-table">
	<tr><th>Join link</th><td><input type="url" name="mmpp_join" class="regular-text" value="<?php echo esc_attr( get_option( 'mmpp_join', '' ) ); ?>"><p class="description">Where the Join The Thinking Space buttons go. Leave it blank to use your Thinking Space page on this site. A Circle address here is ignored.</p></td></tr>
	<tr><th>Thinking Space members<br><span style="font-weight:normal"><?php echo count( $members ); ?> emails</span></th><td><textarea name="mmpp_members" rows="10" class="large-text code"><?php echo esc_textarea( implode( "\n", $members ) ); ?></textarea>
	<p>Or upload a Circle member export (CSV): <input type="file" name="mmpp_csv" accept=".csv,text/csv"> <label><input type="checkbox" name="mmpp_csv_replace" value="1" checked> Replace the list with this file (people who left lose access)</label></p></td></tr>
	<tr><th>Always allowed<br><span style="font-weight:normal">(comped members, you)</span></th><td><textarea name="mmpp_extra" rows="3" class="large-text code"><?php echo esc_textarea( implode( "\n", mmpp_extra() ) ); ?></textarea><p class="description">These emails keep access even without a paid Circle subscription. The daily sync never removes them.</p></td></tr>
	<tr><th>Circle Admin API token<br><span style="font-weight:normal">(optional)</span></th><td><input type="password" name="mmpp_circle_token" class="regular-text" value="" placeholder="<?php echo get_option( 'mmpp_circle_token', '' ) ? 'Saved. Paste a new one only to replace it.' : 'Paste your token'; ?>" autocomplete="off"><p class="description">With a token, the member list refreshes once a day from your active Circle subscriptions, so anyone whose subscription ends loses access. Last sync: <?php echo esc_html( get_option( 'mmpp_last_sync', 'never' ) ); ?></p></td></tr>
	<tr><th>Circle has closed</th><td><label><input type="checkbox" name="mmpp_circle_off" value="1" <?php checked( mmpp_circle_off() ); ?>> Stop using the Circle member list</label><p class="description">Leave this unticked while Circle members still need access. Once Circle is closed, tick it and only people with a Thinking Space subscription on this site, your test members and the Always allowed emails can use the tools.</p></td></tr>
	</table>
	<p><button class="button button-primary" name="mmpp_save" value="1">Save</button> <button class="button" name="mmpp_sync" value="1">Sync from Circle now</button></p></form></div><?php
}
