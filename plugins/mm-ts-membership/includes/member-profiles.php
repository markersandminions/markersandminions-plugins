<?php
/**
 * Thinking Space Membership: Member Profiles (admin only).
 *
 * Adds Thinking Space > Member Profiles. Admins only (manage_options).
 * Read only: pulls each member's Circle profile (grade, Benchmark answer,
 * location, bio, last seen, member since, posts and comments) through the
 * Circle Admin API v2 token saved in the option mmpp_circle_token, and adds
 * the last-active date this plugin already records in user meta (mmtsm_*).
 * Saves nothing on members. Caches the Circle read for 6 hours (transient
 * mmtsm_profiles_circle_v1); the page has a "Refresh from Circle" link.
 *
 * Load from the main plugin file:
 *   if ( is_admin() ) { require_once __DIR__ . '/includes/member-profiles.php'; }
 */
defined( 'ABSPATH' ) || exit;

add_action( 'admin_menu', function () {
	add_submenu_page( 'mmtsm_home', 'Member Profiles', 'Member Profiles', 'manage_options', 'mmtsm_profiles', 'mmtsm_profiles_render' );
}, 99 );

function mmtsm_profiles_flat( $v ) {
	if ( is_array( $v ) ) {
		$parts = array();
		foreach ( $v as $x ) { $parts[] = is_array( $x ) ? mmtsm_profiles_flat( $x['value'] ?? ( $x['name'] ?? ( $x['profile_field_choice']['value'] ?? '' ) ) ) : (string) $x; }
		return trim( implode( ', ', array_filter( $parts, 'strlen' ) ) );
	}
	return trim( (string) $v );
}

function mmtsm_profiles_field( $m, $label ) {
	foreach ( array( 'profile_fields', 'visible_profile_fields' ) as $k ) {
		if ( empty( $m[ $k ] ) || ! is_array( $m[ $k ] ) ) { continue; }
		$list = isset( $m[ $k ]['visible'] ) ? array_merge( (array) $m[ $k ]['visible'], (array) ( $m[ $k ]['not_visible'] ?? array() ) ) : $m[ $k ];
		foreach ( $list as $f ) {
			if ( ! is_array( $f ) || strcasecmp( trim( (string) ( $f['label'] ?? '' ) ), $label ) ) { continue; }
			$v = $f['community_member_profile_field'] ?? $f;
			foreach ( array( 'display_value', 'text', 'textarea', 'value', 'community_member_choices' ) as $vk ) {
				if ( isset( $v[ $vk ] ) && '' !== mmtsm_profiles_flat( $v[ $vk ] ) ) { return mmtsm_profiles_flat( $v[ $vk ] ); }
			}
		}
	}
	if ( ! empty( $m['flattened_profile_fields'] ) && is_array( $m['flattened_profile_fields'] ) ) {
		foreach ( $m['flattened_profile_fields'] as $k => $v ) {
			if ( 0 === strcasecmp( str_replace( '_', ' ', $k ), $label ) || 0 === strcasecmp( $k, $label ) ) { return mmtsm_profiles_flat( $v ); }
		}
	}
	return '';
}

function mmtsm_profiles_circle( $force = false ) {
	$ck = 'mmtsm_profiles_circle_v1';
	if ( ! $force ) { $c = get_transient( $ck ); if ( is_array( $c ) ) { return $c; } }
	$token = get_option( 'mmpp_circle_token' );
	if ( ! is_string( $token ) || '' === trim( $token ) ) { return new WP_Error( 'mmts', 'No Circle token found (Pacing Planner settings).' ); }
	@set_time_limit( 180 );
	$h    = array( 'headers' => array( 'Authorization' => 'Bearer ' . trim( $token ), 'Accept' => 'application/json' ), 'timeout' => 30 );
	$base = 'https://app.circle.so/api/admin/v2/community_members';
	$out  = array();
	$page = 1;
	do {
		$r = wp_remote_get( $base . '?per_page=100&status=active&page=' . $page, $h );
		if ( is_wp_error( $r ) ) { return $r; }
		$code = (int) wp_remote_retrieve_response_code( $r );
		$j    = json_decode( wp_remote_retrieve_body( $r ), true );
		if ( 200 !== $code || ! is_array( $j ) ) { return new WP_Error( 'mmts', 'Circle answered ' . $code ); }
		foreach ( (array) ( $j['records'] ?? array() ) as $m ) {
			if ( ! empty( $m['deleted_at'] ) || ! empty( $m['is_deleted'] ) ) { continue; }
			if ( '' === mmtsm_profiles_field( $m, 'Grade Level' ) && ! empty( $m['id'] ) ) {
				$r2 = wp_remote_get( $base . '/' . (int) $m['id'], $h );
				if ( ! is_wp_error( $r2 ) && 200 === (int) wp_remote_retrieve_response_code( $r2 ) ) {
					$full = json_decode( wp_remote_retrieve_body( $r2 ), true );
					if ( is_array( $full ) ) { $m = array_merge( $m, $full ); }
				}
			}
			$loc = mmtsm_profiles_field( $m, 'Location' );
			if ( '' === $loc && ! empty( $m['location'] ) && is_string( $m['location'] ) ) { $loc = $m['location']; }
			$bio = mmtsm_profiles_field( $m, 'Bio' );
			if ( '' === $bio && ! empty( $m['bio'] ) ) { $bio = wp_strip_all_tags( (string) $m['bio'] ); }
			$out[] = array(
				'name'      => (string) ( $m['name'] ?? trim( ( $m['first_name'] ?? '' ) . ' ' . ( $m['last_name'] ?? '' ) ) ),
				'email'     => strtolower( (string) ( $m['email'] ?? '' ) ),
				'since'     => (string) ( $m['created_at'] ?? '' ),
				'seen'      => (string) ( $m['last_seen_at'] ?? '' ),
				'location'  => $loc,
				'bio'       => $bio,
				'grade'     => mmtsm_profiles_field( $m, 'Grade Level' ),
				'benchmark' => mmtsm_profiles_field( $m, 'Do you use Benchmark Advance?' ),
				'posts'     => (int) ( $m['posts_count'] ?? 0 ),
				'comments'  => (int) ( $m['comments_count'] ?? 0 ),
				'avatar'    => (string) ( $m['avatar_url'] ?? '' ),
			);
		}
		$more = ! empty( $j['has_next_page'] );
		$page++;
	} while ( $more && $page < 20 );
	set_transient( $ck, $out, 6 * HOUR_IN_SECONDS );
	return $out;
}

// Last active on your own site, from what the Thinking Space plugin already saves.
function mmtsm_profiles_site_last( $user_id ) {
	static $keys = null;
	global $wpdb;
	if ( null === $keys ) {
		$keys = $wpdb->get_col( "SELECT DISTINCT meta_key FROM {$wpdb->usermeta} WHERE meta_key LIKE 'mmtsm%' AND ( meta_key LIKE '%last%' OR meta_key LIKE '%seen%' OR meta_key LIKE '%active%' ) LIMIT 5" );
	}
	$best = 0;
	foreach ( (array) $keys as $k ) {
		$v = get_user_meta( $user_id, $k, true );
		$t = is_numeric( $v ) ? (int) $v : ( $v ? strtotime( (string) $v ) : 0 );
		if ( $t > $best ) { $best = $t; }
	}
	return $best;
}

function mmtsm_profiles_ago( $ts ) {
	if ( ! $ts ) { return ''; }
	return human_time_diff( $ts, time() ) . ' ago';
}

function mmtsm_profiles_render() {
	if ( ! current_user_can( 'manage_options' ) ) { return; }
	$force = isset( $_GET['refresh'] ) && check_admin_referer( 'mmtsm_profiles_refresh' );
	$rows  = mmtsm_profiles_circle( (bool) $force );
	echo '<div class="wrap mmtsp"><h1>Member Profiles</h1>';
	if ( is_wp_error( $rows ) ) { echo '<p>Could not read Circle right now: ' . esc_html( $rows->get_error_message() ) . '</p></div>'; return; }
	$week = 0; $cold = 0;
	foreach ( $rows as $i => $r ) {
		$u = $r['email'] ? get_user_by( 'email', $r['email'] ) : false;
		$rows[ $i ]['site'] = $u ? mmtsm_profiles_site_last( $u->ID ) : 0;
		$seen = $r['seen'] ? strtotime( $r['seen'] ) : 0;
		$last = max( $seen, $rows[ $i ]['site'] );
		$rows[ $i ]['last'] = $last;
		if ( $last && time() - $last <= 7 * DAY_IN_SECONDS ) { $week++; }
		if ( ! $last || time() - $last > 30 * DAY_IN_SECONDS ) { $cold++; }
	}
	usort( $rows, function ( $a, $b ) { return $b['last'] <=> $a['last']; } );
	$url = wp_nonce_url( admin_url( 'admin.php?page=mmtsm_profiles&refresh=1' ), 'mmtsm_profiles_refresh' );
	echo '<p class="mmtsp-sum">' . count( $rows ) . ' members. ' . $week . ' active in the last 7 days. ' . $cold . ' not seen in over 30 days. Only you can see this page. <a href="' . esc_url( $url ) . '">Refresh from Circle</a></p>';
	echo '<input type="search" id="mmtsp-q" placeholder="Search name, email, grade or state" />';
	echo '<table class="widefat striped" id="mmtsp-t"><thead><tr>';
	foreach ( array( 'Member', 'Grade', 'Uses Benchmark', 'Last active', 'On your site', 'Member since', 'Location' ) as $i => $h ) { echo '<th data-c="' . $i . '">' . esc_html( $h ) . '</th>'; }
	echo '</tr></thead><tbody>';
	foreach ( $rows as $r ) {
		$since = $r['since'] ? strtotime( $r['since'] ) : 0;
		$card  = array(
			'name' => $r['name'], 'email' => $r['email'], 'grade' => $r['grade'], 'benchmark' => $r['benchmark'], 'location' => $r['location'], 'bio' => $r['bio'],
			'seen' => mmtsm_profiles_ago( $r['seen'] ? strtotime( $r['seen'] ) : 0 ), 'site' => $r['site'] ? mmtsm_profiles_ago( $r['site'] ) : 'Not yet',
			'since' => $since ? date_i18n( 'F Y', $since ) : '', 'posts' => $r['posts'], 'comments' => $r['comments'], 'avatar' => $r['avatar'],
		);
		echo '<tr data-card="' . esc_attr( wp_json_encode( $card ) ) . '">';
		echo '<td><b>' . esc_html( $r['name'] ) . '</b><br><span class="mmtsp-em">' . esc_html( $r['email'] ) . '</span></td>';
		echo '<td>' . esc_html( $r['grade'] ) . '</td><td>' . esc_html( $r['benchmark'] ) . '</td>';
		echo '<td data-s="' . (int) $r['last'] . '">' . esc_html( mmtsm_profiles_ago( $r['last'] ) ) . '</td>';
		echo '<td data-s="' . (int) $r['site'] . '">' . esc_html( $r['site'] ? mmtsm_profiles_ago( $r['site'] ) : 'Not yet' ) . '</td>';
		echo '<td data-s="' . (int) $since . '">' . esc_html( $since ? date_i18n( 'M j, Y', $since ) : '' ) . '</td>';
		echo '<td>' . esc_html( $r['location'] ) . '</td></tr>';
	}
	echo '</tbody></table><div id="mmtsp-card" hidden></div></div>';
	?>
	<style>
	.mmtsp-sum{font-size:14px}.mmtsp #mmtsp-q{width:320px;margin:6px 0 12px;padding:6px 10px}
	.mmtsp th{cursor:pointer;user-select:none}.mmtsp tbody tr{cursor:pointer}.mmtsp tbody tr:hover td{background:#eef7f6}
	.mmtsp-em{color:#7a8a8a}
	#mmtsp-card{position:fixed;top:60px;right:24px;width:340px;max-height:80vh;overflow:auto;background:#fff;border-radius:12px;box-shadow:0 10px 40px rgba(0,0,0,.18);padding:22px;z-index:99999}
	#mmtsp-card .av{width:64px;height:64px;border-radius:50%;background:#2f6b4f;color:#fff;font-size:22px;display:flex;align-items:center;justify-content:center;overflow:hidden}
	#mmtsp-card .av img{width:100%;height:100%;object-fit:cover}
	#mmtsp-card h2{margin:12px 0 6px;font-size:18px}#mmtsp-card .meta div{color:#50575e;margin:3px 0}
	#mmtsp-card h3{margin:16px 0 4px;font-size:13px}#mmtsp-card .x{position:absolute;top:10px;right:14px;cursor:pointer;font-size:20px;border:0;background:none}
	</style>
	<script>
	(function(){
		var t=document.getElementById('mmtsp-t'),q=document.getElementById('mmtsp-q'),card=document.getElementById('mmtsp-card');
		q.addEventListener('input',function(){var s=q.value.toLowerCase();[].forEach.call(t.tBodies[0].rows,function(r){r.style.display=r.textContent.toLowerCase().indexOf(s)>-1?'':'none';});});
		[].forEach.call(t.tHead.rows[0].cells,function(th,i){var asc=false;th.addEventListener('click',function(){asc=!asc;var rows=[].slice.call(t.tBodies[0].rows);rows.sort(function(a,b){var x=a.cells[i],y=b.cells[i],vx=x.dataset.s!==undefined?+x.dataset.s:x.textContent.toLowerCase(),vy=y.dataset.s!==undefined?+y.dataset.s:y.textContent.toLowerCase();return (vx>vy?1:vx<vy?-1:0)*(asc?1:-1);});rows.forEach(function(r){t.tBodies[0].appendChild(r);});});});
		function esc(s){var d=document.createElement('div');d.textContent=s==null?'':String(s);return d.innerHTML;}
		t.tBodies[0].addEventListener('click',function(e){var tr=e.target.closest('tr');if(!tr)return;var c=JSON.parse(tr.dataset.card),ini=(c.name||'?').split(' ').map(function(w){return w[0]||'';}).join('').slice(0,2).toUpperCase();
			card.innerHTML='<button class="x" aria-label="Close">&times;</button><div class="av">'+(c.avatar?'<img src="'+esc(c.avatar)+'" alt="">':esc(ini))+'</div><h2>'+esc(c.name)+'</h2><div class="meta"><div>Last seen in Circle '+esc(c.seen||'never')+'</div><div>On your site: '+esc(c.site)+'</div><div>Member since '+esc(c.since)+'</div>'+(c.location?'<div>'+esc(c.location)+'</div>':'')+'</div><h3>Bio</h3><div>'+(esc(c.bio)||'Empty')+'</div><h3>Contact</h3><div>'+esc(c.email)+'</div><h3>Grade Level</h3><div>'+(esc(c.grade)||'Not answered')+'</div><h3>Do you use Benchmark Advance?</h3><div>'+(esc(c.benchmark)||'Not answered')+'</div><h3>In Circle</h3><div>'+esc(c.posts)+' posts, '+esc(c.comments)+' comments</div>';
			card.hidden=false;card.querySelector('.x').onclick=function(){card.hidden=true;};});
	})();
	</script>
	<?php
}

