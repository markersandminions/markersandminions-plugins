<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ------------------------------------------------------------------ setup */

function mmes_table( $name ) {
	global $wpdb;
	return $wpdb->prefix . 'mmes_' . $name;
}

function mmes_activate() {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$c = $wpdb->get_charset_collate();

	dbDelta( "CREATE TABLE " . mmes_table( 'work' ) . " (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		student_id bigint(20) unsigned NOT NULL,
		unit smallint(5) unsigned NOT NULL,
		day smallint(5) unsigned NOT NULL,
		strand varchar(20) NOT NULL,
		data longtext NULL,
		status varchar(20) NOT NULL DEFAULT 'draft',
		score decimal(5,2) NULL,
		seconds int(10) unsigned NOT NULL DEFAULT 0,
		updated_at datetime NOT NULL,
		PRIMARY KEY  (id),
		UNIQUE KEY one_piece (student_id,unit,day,strand)
	) $c;" );

	dbDelta( "CREATE TABLE " . mmes_table( 'log' ) . " (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		student_id bigint(20) unsigned NOT NULL,
		logged_on date NOT NULL,
		subject varchar(40) NOT NULL,
		activity varchar(255) NOT NULL,
		minutes int(10) unsigned NOT NULL DEFAULT 0,
		standard varchar(120) NULL,
		source varchar(10) NOT NULL DEFAULT 'app',
		book varchar(255) NULL,
		ref varchar(60) NULL,
		created_at datetime NOT NULL,
		PRIMARY KEY  (id),
		KEY student_date (student_id,logged_on),
		KEY ref (student_id,ref)
	) $c;" );

	dbDelta( "CREATE TABLE " . mmes_table( 'samples' ) . " (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		student_id bigint(20) unsigned NOT NULL,
		taken_on date NOT NULL,
		subject varchar(40) NOT NULL,
		title varchar(255) NOT NULL,
		standard varchar(120) NULL,
		kind varchar(10) NOT NULL DEFAULT 'typed',
		body longtext NULL,
		file varchar(255) NULL,
		starred tinyint(1) NOT NULL DEFAULT 0,
		ref varchar(60) NULL,
		created_at datetime NOT NULL,
		PRIMARY KEY  (id),
		KEY student (student_id),
		KEY ref (student_id,ref)
	) $c;" );

	if ( ! get_role( 'mmes_student' ) ) {
		add_role( 'mmes_student', 'ELA Studio student', array( 'read' => false ) );
	}

	$page_id = (int) get_option( 'mmes_page_id' );
	if ( ! $page_id || ! get_post( $page_id ) ) {
		$existing = get_page_by_path( MMES_SLUG );
		if ( $existing ) {
			$page_id = $existing->ID;
		} else {
			$page_id = wp_insert_post( array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => 'ELA Studio',
				'post_name'    => MMES_SLUG,
				'post_content' => '<!-- ELA Studio app page. The plugin draws this page. -->',
			) );
		}
		update_option( 'mmes_page_id', (int) $page_id );
	}

	add_option( 'mmes_preview_only', 1 );
	add_option( 'mmes_ai_model', 'claude-haiku-4-5' );
	add_option( 'mmes_ai_cap', 5 );
	add_option( 'mmes_videos', '' );
	mmes_private_dir();
	update_option( 'mmes_db_version', MMES_VERSION );
}

function mmes_deactivate() {
	// Data stays. Nothing to clean on deactivate.
}

/** Private folder for photos of paper work. Files have random names and are only served through the app. */
function mmes_private_dir() {
	$up  = wp_upload_dir();
	$dir = trailingslashit( $up['basedir'] ) . 'mmes-private';
	if ( ! is_dir( $dir ) ) {
		wp_mkdir_p( $dir );
	}
	if ( ! file_exists( $dir . '/index.php' ) ) {
		@file_put_contents( $dir . '/index.php', "<?php\n// Silence.\n" );
	}
	if ( ! file_exists( $dir . '/.htaccess' ) ) {
		@file_put_contents( $dir . '/.htaccess', "Require all denied\nDeny from all\n" );
	}
	return $dir;
}

/* ------------------------------------------------------------------ access */

function mmes_page_url() {
	$id = (int) get_option( 'mmes_page_id' );
	return $id ? get_permalink( $id ) : home_url( '/' . MMES_SLUG . '/' );
}

function mmes_is_student( $user = null ) {
	$user = $user ? $user : wp_get_current_user();
	return $user && $user->exists() && in_array( 'mmes_student', (array) $user->roles, true );
}

/** Can this user use the parent side? Preview build: admins only. */
function mmes_is_parent( $user = null ) {
	$user = $user ? $user : wp_get_current_user();
	if ( ! $user || ! $user->exists() || mmes_is_student( $user ) ) {
		return false;
	}
	if ( user_can( $user, 'manage_options' ) ) {
		return true;
	}
	if ( get_option( 'mmes_preview_only', 1 ) ) {
		return false;
	}
	return (bool) apply_filters( 'mmes_parent_has_access', false, $user );
}

function mmes_students_of( $parent_id ) {
	return get_users( array(
		'role'       => 'mmes_student',
		'meta_key'   => 'mmes_parent',
		'meta_value' => (int) $parent_id,
		'orderby'    => 'ID',
		'order'      => 'ASC',
	) );
}

/** May the current user see or change this student's data? */
function mmes_can_access_student( $student_id ) {
	$student_id = (int) $student_id;
	$me         = wp_get_current_user();
	if ( ! $me->exists() || ! $student_id ) {
		return false;
	}
	$stu = get_userdata( $student_id );
	if ( ! $stu || ! mmes_is_student( $stu ) ) {
		return false;
	}
	if ( $me->ID === $student_id ) {
		$parent = get_userdata( (int) get_user_meta( $student_id, 'mmes_parent', true ) );
		return $parent && mmes_is_parent( $parent );
	}
	return mmes_is_parent( $me ) && (int) get_user_meta( $student_id, 'mmes_parent', true ) === (int) $me->ID;
}

/* ------------------------------------------------------------------ students */

function mmes_make_username() {
	$adj  = array( 'brave', 'sunny', 'clever', 'swift', 'happy', 'mighty', 'gentle', 'bright', 'jolly', 'lucky', 'bold', 'cosmic', 'fuzzy', 'golden', 'quiet', 'zippy', 'unique', 'witty', 'shiny', 'daring', 'curious', 'speedy', 'cozy', 'merry' );
	$noun = array( 'panda', 'otter', 'falcon', 'koala', 'tiger', 'comet', 'maple', 'pebble', 'rocket', 'dolphin', 'badger', 'owl', 'lynx', 'puffin', 'gecko', 'walrus', 'meteor', 'fox', 'turtle', 'llama', 'beetle', 'cactus', 'moose', 'robin' );
	for ( $i = 0; $i < 40; $i++ ) {
		$u = $adj[ array_rand( $adj ) ] . $noun[ array_rand( $noun ) ] . wp_rand( 10, 99 );
		if ( ! username_exists( $u ) ) {
			return $u;
		}
	}
	return 'student' . wp_rand( 100000, 999999 );
}

function mmes_student_payload( $u ) {
	$id = $u->ID;
	return array(
		'id'        => $id,
		'nickname'  => (string) get_user_meta( $id, 'mmes_nickname', true ),
		'username'  => $u->user_login,
		'grade'     => (int) get_user_meta( $id, 'mmes_grade', true ) ?: 3,
		'interests' => array_values( mmes_meta_arr( $id, 'mmes_interests' ) ),
		'focus'     => array_values( mmes_meta_arr( $id, 'mmes_focus' ) ),
		'stars'     => (int) get_user_meta( $id, 'mmes_stars', true ),
		'eval'      => mmes_meta_arr( $id, 'mmes_eval' ),
		'wishes'    => '0' !== (string) get_user_meta( $id, 'mmes_wishes', true ),
	);
}

/* ------------------------------------------------------------------ content */

function mmes_content( $unit = 1 ) {
	static $cache = array();
	if ( isset( $cache[ $unit ] ) ) {
		return $cache[ $unit ];
	}
	$file = MMES_DIR . 'data/g3u' . (int) $unit . '.json';
	if ( ! file_exists( $file ) ) {
		return null;
	}
	$cache[ $unit ] = json_decode( file_get_contents( $file ), true );
	return $cache[ $unit ];
}

/** Which days are open in this build. */
function mmes_open_days() {
	return array( 1, 2, 3, 4, 5 );
}

/** Standard label written into the activity log for each strand and day. */
function mmes_standard_for( $unit, $day, $strand ) {
	$c = mmes_content( $unit );
	if ( ! $c ) {
		return '';
	}
	$d = isset( $c['days'][ $day - 1 ] ) ? $c['days'][ $day - 1 ] : null;
	if ( 'read' === $strand && $d ) {
		return $d['read']['group'];
	}
	if ( 'spell' === $strand ) {
		return 'ELA.3.C.3.1';
	}
	if ( 'write' === $strand && $d ) {
		$t = $d['writing']['type'];
		return in_array( $t, array( 'combine', 'complex' ), true ) ? 'ELA.3.C.3.1' : 'ELA.3.C.1.4';
	}
	return '';
}

/* ------------------------------------------------------------------ front end */

add_action( 'init', function () {
	if ( get_option( 'mmes_db_version' ) !== MMES_VERSION ) {
		mmes_activate();
	}
} );

/** Students never see wp-admin or the admin bar. */
add_action( 'init', function () {
	if ( is_admin() && ! wp_doing_ajax() && mmes_is_student() ) {
		wp_safe_redirect( mmes_page_url() );
		exit;
	}
} );
add_filter( 'show_admin_bar', function ( $show ) {
	return mmes_is_student() ? false : $show;
} );
add_filter( 'login_redirect', function ( $to, $req, $user ) {
	if ( $user instanceof WP_User && mmes_is_student( $user ) ) {
		return mmes_page_url();
	}
	return $to;
}, 20, 3 );
/** A student who lands anywhere else on the site goes back to the app (keeps them out of the shop and account pages). */
add_action( 'template_redirect', function () {
	if ( mmes_is_student() && ! is_page( (int) get_option( 'mmes_page_id' ) ) ) {
		wp_safe_redirect( mmes_page_url() );
		exit;
	}
}, 1 );

/** Keep the app page out of search results and sitemaps. */
add_filter( 'wp_robots', function ( $robots ) {
	if ( is_page( (int) get_option( 'mmes_page_id' ) ) ) {
		$robots['noindex']  = true;
		$robots['nofollow'] = true;
	}
	return $robots;
} );
add_filter( 'wp_sitemaps_posts_query_args', function ( $args, $type ) {
	if ( 'page' === $type ) {
		$args['post__not_in']   = isset( $args['post__not_in'] ) ? (array) $args['post__not_in'] : array();
		$args['post__not_in'][] = (int) get_option( 'mmes_page_id' );
	}
	return $args;
}, 10, 2 );
add_filter( 'wpseo_exclude_from_sitemap_by_post_ids', function ( $ids ) {
	$ids[] = (int) get_option( 'mmes_page_id' );
	return $ids;
} );

/** Student login form handler. */
add_action( 'template_redirect', function () {
	if ( ! is_page( (int) get_option( 'mmes_page_id' ) ) || empty( $_POST['mmes_login'] ) ) {
		return;
	}
	if ( ! isset( $_POST['_mmes'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_mmes'] ) ), 'mmes_login' ) ) {
		$GLOBALS['mmes_login_error'] = 'Please try again.';
		return;
	}
	$ip   = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key  = 'mmes_fail_' . md5( $ip );
	$fail = (int) get_transient( $key );
	if ( $fail >= 8 ) {
		$GLOBALS['mmes_login_error'] = 'Too many tries. Wait a few minutes and try again.';
		return;
	}
	$login = sanitize_user( wp_unslash( $_POST['log'] ?? '' ) );
	$user  = get_user_by( 'login', $login );
	if ( ! $user || ! mmes_is_student( $user ) ) {
		set_transient( $key, $fail + 1, 10 * MINUTE_IN_SECONDS );
		$GLOBALS['mmes_login_error'] = 'That username or password did not match.';
		return;
	}
	$signed = wp_signon( array(
		'user_login'    => $login,
		'user_password' => (string) wp_unslash( $_POST['pwd'] ?? '' ),
		'remember'      => true,
	), is_ssl() );
	if ( is_wp_error( $signed ) ) {
		set_transient( $key, $fail + 1, 10 * MINUTE_IN_SECONDS );
		$GLOBALS['mmes_login_error'] = 'That username or password did not match.';
		return;
	}
	wp_safe_redirect( mmes_page_url() );
	exit;
}, 5 );

/** The app page uses its own light template, so no theme or page builder code loads on it. */
add_filter( 'template_include', function ( $tpl ) {
	if ( is_page( (int) get_option( 'mmes_page_id' ) ) ) {
		nocache_headers();
		return MMES_DIR . 'templates/app.php';
	}
	return $tpl;
}, 99 );

/** Everything the app script needs on load. */
function mmes_boot_data() {
	$me   = wp_get_current_user();
	$data = array(
		'rest'    => esc_url_raw( rest_url( 'mmes/v1/' ) ),
		'nonce'   => wp_create_nonce( 'wp_rest' ),
		'assets'  => MMES_URL . 'assets/',
		'img'     => MMES_URL . 'data/img/',
		'logout'  => wp_logout_url( mmes_page_url() ),
		'openDays'=> mmes_open_days(),
		'videos'  => mmes_video_map(),
		'aiOn'    => mmes_ai_available(),
	);
	if ( mmes_is_student( $me ) ) {
		$data['role']    = 'student';
		$data['student'] = mmes_student_payload( $me );
	} elseif ( mmes_is_parent( $me ) ) {
		$data['role']     = 'parent';
		$data['parent']   = array( 'name' => $me->first_name ? $me->first_name : $me->display_name );
		$data['students'] = array_map( 'mmes_student_payload', mmes_students_of( $me->ID ) );
	} else {
		$data['role'] = 'none';
	}
	return $data;
}

/** Video links saved in settings, one per line: "01 = https://..." */
function mmes_video_map() {
	$out = array();
	foreach ( preg_split( '/\r?\n/', (string) get_option( 'mmes_videos', '' ) ) as $line ) {
		if ( preg_match( '/^\s*(\d{1,3})\s*=\s*(https?:\/\/\S+)/', $line, $m ) ) {
			$out[ str_pad( $m[1], 2, '0', STR_PAD_LEFT ) ] = esc_url_raw( $m[2] );
		}
	}
	return $out;
}

/* ------------------------------------------------------------------ logging */

/** Add or refresh the automatic log line for one app activity. */
function mmes_log_app_activity( $student_id, $unit, $day, $strand, $seconds, $title ) {
	global $wpdb;
	$ref     = "u{$unit}d{$day}{$strand}";
	$minutes = max( 1, (int) round( $seconds / 60 ) );
	$row     = $wpdb->get_row( $wpdb->prepare( 'SELECT id FROM ' . mmes_table( 'log' ) . ' WHERE student_id=%d AND ref=%s', $student_id, $ref ) );
	$fields  = array(
		'minutes'  => $minutes,
		'activity' => $title,
		'standard' => mmes_standard_for( $unit, $day, $strand ),
	);
	if ( $row ) {
		$wpdb->update( mmes_table( 'log' ), $fields, array( 'id' => $row->id ) );
	} else {
		$wpdb->insert( mmes_table( 'log' ), $fields + array(
			'student_id' => $student_id,
			'logged_on'  => current_time( 'Y-m-d' ),
			'subject'    => 'ELA',
			'source'     => 'app',
			'ref'        => $ref,
			'created_at' => current_time( 'mysql' ),
		) );
	}
	if ( 'read' === $strand ) {
		$c = mmes_content( $unit );
		$d = $c['days'][ $day - 1 ] ?? null;
		if ( $d ) {
			$titles = array();
			foreach ( $d['read']['passages'] as $p ) {
				$titles[] = $c['passages'][ $p ]['title'];
			}
			$wpdb->update( mmes_table( 'log' ), array( 'book' => implode( '; ', $titles ) ), array( 'student_id' => $student_id, 'ref' => $ref ) );
		}
	}
}

/** Standards progress: Introduced, Practicing, Mastered, with the date it last changed. */
function mmes_update_standard( $student_id, $group, $score, $submitted ) {
	$all   = array_filter( mmes_meta_arr( $student_id, 'mmes_std' ), 'is_array' );
	$prev  = $all[ $group ]['status'] ?? '';
	$state = 'introduced';
	if ( $submitted ) {
		$state = ( null !== $score && $score >= 80 ) ? 'mastered' : 'practicing';
	}
	$rank = array( '' => 0, 'introduced' => 1, 'practicing' => 2, 'mastered' => 3 );
	if ( 'mastered' === $prev && 'mastered' !== $state ) {
		$state = 'practicing'; // a later miss moves it back to practicing
	}
	if ( $state !== $prev && ( $rank[ $state ] > $rank[ $prev ] || 'mastered' === $prev ) ) {
		$all[ $group ] = array( 'status' => $state, 'date' => current_time( 'Y-m-d' ) );
		update_user_meta( $student_id, 'mmes_std', $all );
	}
}

/** A user meta value that should be a list or map. Empty meta comes back as an empty array, never as [""] */
function mmes_meta_arr( $user_id, $key ) {
	$v = get_user_meta( $user_id, $key, true );
	return is_array( $v ) ? $v : array();
}
