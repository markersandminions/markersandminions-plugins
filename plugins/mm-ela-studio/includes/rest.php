<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'rest_api_init', function () {
	$ns = 'mmes/v1';

	$any_user = function () {
		return mmes_is_parent() || mmes_is_student();
	};
	$parent = function () {
		return mmes_is_parent();
	};

	register_rest_route( $ns, '/content', array(
		'methods'             => 'GET',
		'permission_callback' => $any_user,
		'callback'            => 'mmes_rest_content',
	) );
	register_rest_route( $ns, '/students', array(
		'methods'             => 'POST',
		'permission_callback' => $parent,
		'callback'            => 'mmes_rest_student_create',
	) );
	register_rest_route( $ns, '/students/(?P<id>\d+)', array(
		array(
			'methods'             => 'POST',
			'permission_callback' => $parent,
			'callback'            => 'mmes_rest_student_update',
		),
		array(
			'methods'             => 'DELETE',
			'permission_callback' => $parent,
			'callback'            => 'mmes_rest_student_delete',
		),
	) );
	register_rest_route( $ns, '/work', array(
		array(
			'methods'             => 'GET',
			'permission_callback' => $any_user,
			'callback'            => 'mmes_rest_work_get',
		),
		array(
			'methods'             => 'POST',
			'permission_callback' => $any_user,
			'callback'            => 'mmes_rest_work_save',
		),
	) );
	register_rest_route( $ns, '/check', array(
		'methods'             => 'POST',
		'permission_callback' => $any_user,
		'callback'            => 'mmes_rest_check',
	) );
	register_rest_route( $ns, '/portfolio', array(
		'methods'             => 'GET',
		'permission_callback' => $parent,
		'callback'            => 'mmes_rest_portfolio',
	) );
	register_rest_route( $ns, '/log', array(
		'methods'             => 'POST',
		'permission_callback' => $parent,
		'callback'            => 'mmes_rest_log_add',
	) );
	register_rest_route( $ns, '/log/(?P<id>\d+)', array(
		'methods'             => 'DELETE',
		'permission_callback' => $parent,
		'callback'            => 'mmes_rest_log_delete',
	) );
	register_rest_route( $ns, '/samples/(?P<id>\d+)', array(
		array(
			'methods'             => 'POST',
			'permission_callback' => $parent,
			'callback'            => 'mmes_rest_sample_update',
		),
		array(
			'methods'             => 'DELETE',
			'permission_callback' => $parent,
			'callback'            => 'mmes_rest_sample_delete',
		),
	) );
	register_rest_route( $ns, '/photo/(?P<id>\d+)', array(
		'methods'             => 'GET',
		'permission_callback' => $parent,
		'callback'            => 'mmes_rest_photo',
	) );
	register_rest_route( $ns, '/summary', array(
		'methods'             => 'POST',
		'permission_callback' => $parent,
		'callback'            => 'mmes_rest_summary',
	) );
} );

function mmes_err( $msg, $code = 400 ) {
	return new WP_Error( 'mmes', $msg, array( 'status' => $code ) );
}

/** The student a request is about: a student always means themself; a parent must name one of theirs. */
function mmes_req_student( WP_REST_Request $r ) {
	if ( mmes_is_student() ) {
		return get_current_user_id();
	}
	$id = (int) $r->get_param( 'student' );
	return mmes_can_access_student( $id ) ? $id : 0;
}

function mmes_rest_content( WP_REST_Request $r ) {
	$c = mmes_content( max( 1, (int) $r->get_param( 'unit' ) ) );
	return $c ? $c : mmes_err( 'No content for that unit.', 404 );
}

/* ------------------------------------------------------------------ students */

function mmes_clean_list( $v, $max ) {
	$v = is_array( $v ) ? $v : array();
	return array_slice( array_values( array_filter( array_map( 'sanitize_text_field', $v ) ) ), 0, $max );
}

function mmes_rest_student_create( WP_REST_Request $r ) {
	$me = get_current_user_id();
	if ( count( mmes_students_of( $me ) ) >= 4 ) {
		return mmes_err( 'Each parent account holds up to 4 students.' );
	}
	$nick = sanitize_text_field( $r->get_param( 'nickname' ) );
	$pass = (string) $r->get_param( 'password' );
	if ( '' === $nick ) {
		return mmes_err( 'Add a nickname first.' );
	}
	if ( strlen( $pass ) < 6 ) {
		return mmes_err( 'Use a password with at least 6 characters.' );
	}
	$login = mmes_make_username();
	$uid   = wp_insert_user( array(
		'user_login'   => $login,
		'user_pass'    => $pass,
		'display_name' => $nick,
		'role'         => 'mmes_student',
	) );
	if ( is_wp_error( $uid ) ) {
		return mmes_err( $uid->get_error_message() );
	}
	update_user_meta( $uid, 'mmes_parent', $me );
	update_user_meta( $uid, 'mmes_nickname', $nick );
	update_user_meta( $uid, 'mmes_grade', 3 );
	update_user_meta( $uid, 'mmes_interests', mmes_clean_list( $r->get_param( 'interests' ), 5 ) );
	update_user_meta( $uid, 'mmes_focus', mmes_clean_list( $r->get_param( 'focus' ), 6 ) );
	update_user_meta( $uid, 'mmes_stars', 0 );
	update_user_meta( $uid, 'show_admin_bar_front', 'false' );
	return mmes_student_payload( get_userdata( $uid ) );
}

function mmes_rest_student_update( WP_REST_Request $r ) {
	$id = (int) $r['id'];
	if ( ! mmes_can_access_student( $id ) ) {
		return mmes_err( 'Not your student.', 403 );
	}
	if ( null !== $r->get_param( 'nickname' ) ) {
		$nick = sanitize_text_field( $r->get_param( 'nickname' ) );
		if ( '' !== $nick ) {
			update_user_meta( $id, 'mmes_nickname', $nick );
			wp_update_user( array( 'ID' => $id, 'display_name' => $nick ) );
		}
	}
	if ( null !== $r->get_param( 'interests' ) ) {
		update_user_meta( $id, 'mmes_interests', mmes_clean_list( $r->get_param( 'interests' ), 5 ) );
	}
	if ( null !== $r->get_param( 'focus' ) ) {
		update_user_meta( $id, 'mmes_focus', mmes_clean_list( $r->get_param( 'focus' ), 6 ) );
	}
	if ( null !== $r->get_param( 'wishes' ) ) {
		update_user_meta( $id, 'mmes_wishes', $r->get_param( 'wishes' ) ? '1' : '0' );
	}
	$pass = (string) $r->get_param( 'password' );
	if ( '' !== $pass ) {
		if ( strlen( $pass ) < 6 ) {
			return mmes_err( 'Use a password with at least 6 characters.' );
		}
		wp_set_password( $pass, $id );
	}
	if ( is_array( $r->get_param( 'eval' ) ) ) {
		$e = $r->get_param( 'eval' );
		update_user_meta( $id, 'mmes_eval', array(
			'state' => sanitize_text_field( $e['state'] ?? 'Florida' ),
			'due'   => preg_match( '/^\d{4}-\d{2}-\d{2}$/', $e['due'] ?? '' ) ? $e['due'] : '',
		) );
	}
	return mmes_student_payload( get_userdata( $id ) );
}

function mmes_rest_student_delete( WP_REST_Request $r ) {
	global $wpdb;
	$id = (int) $r['id'];
	if ( ! mmes_can_access_student( $id ) ) {
		return mmes_err( 'Not your student.', 403 );
	}
	$files = $wpdb->get_col( $wpdb->prepare( 'SELECT file FROM ' . mmes_table( 'samples' ) . ' WHERE student_id=%d AND file IS NOT NULL', $id ) );
	foreach ( $files as $f ) {
		@unlink( mmes_private_dir() . '/' . basename( $f ) );
	}
	foreach ( array( 'work', 'log', 'samples' ) as $t ) {
		$wpdb->delete( mmes_table( $t ), array( 'student_id' => $id ) );
	}
	require_once ABSPATH . 'wp-admin/includes/user.php';
	wp_delete_user( $id );
	return array( 'deleted' => true );
}

/* ------------------------------------------------------------------ work */

function mmes_rest_work_get( WP_REST_Request $r ) {
	global $wpdb;
	$sid = mmes_req_student( $r );
	if ( ! $sid ) {
		return mmes_err( 'Not your student.', 403 );
	}
	$rows = $wpdb->get_results( $wpdb->prepare( 'SELECT unit,day,strand,data,status,score,seconds,updated_at FROM ' . mmes_table( 'work' ) . ' WHERE student_id=%d', $sid ), ARRAY_A );
	foreach ( $rows as &$row ) {
		$row['data']  = json_decode( (string) $row['data'], true );
		$row['score'] = null === $row['score'] ? null : (float) $row['score'];
	}
	return array(
		'work'  => $rows,
		'stars' => (int) get_user_meta( $sid, 'mmes_stars', true ),
		'std'   => mmes_meta_arr( $sid, 'mmes_std' ),
	);
}

function mmes_rest_work_save( WP_REST_Request $r ) {
	global $wpdb;
	$sid = mmes_req_student( $r );
	if ( ! $sid ) {
		return mmes_err( 'Not your student.', 403 );
	}
	$unit   = max( 1, (int) $r->get_param( 'unit' ) );
	$day    = (int) $r->get_param( 'day' );
	$strand = sanitize_key( $r->get_param( 'strand' ) );
	if ( ! in_array( $day, mmes_open_days(), true ) || ! in_array( $strand, array( 'read', 'spell', 'write' ), true ) ) {
		return mmes_err( 'That lesson is not open yet.' );
	}
	$data = $r->get_param( 'data' );
	$json = wp_json_encode( is_array( $data ) ? $data : array() );
	if ( strlen( $json ) > 200000 ) {
		return mmes_err( 'That answer is too long to save.' );
	}
	$status  = 'submitted' === $r->get_param( 'status' ) ? 'submitted' : 'draft';
	$score   = $r->get_param( 'score' );
	$score   = ( null === $score || '' === $score ) ? null : max( 0, min( 100, (float) $score ) );
	$seconds = max( 0, min( 4 * HOUR_IN_SECONDS, (int) $r->get_param( 'seconds' ) ) );

	$t   = mmes_table( 'work' );
	$old = $wpdb->get_row( $wpdb->prepare( "SELECT id,status,seconds FROM $t WHERE student_id=%d AND unit=%d AND day=%d AND strand=%s", $sid, $unit, $day, $strand ) );
	if ( $old && 'submitted' === $old->status && 'draft' === $status ) {
		$status = 'submitted'; // a finished piece never goes back to draft
	}
	$row = array(
		'data'       => $json,
		'status'     => $status,
		'score'      => $score,
		'seconds'    => max( $seconds, $old ? (int) $old->seconds : 0 ),
		'updated_at' => current_time( 'mysql' ),
	);
	if ( $old ) {
		$wpdb->update( $t, $row, array( 'id' => $old->id ) );
	} else {
		$wpdb->insert( $t, $row + array( 'student_id' => $sid, 'unit' => $unit, 'day' => $day, 'strand' => $strand ) );
	}

	$first = ( 'submitted' === $status && ( ! $old || 'submitted' !== $old->status ) );
	$title = sanitize_text_field( (string) $r->get_param( 'title' ) );
	mmes_log_app_activity( $sid, $unit, $day, $strand, $row['seconds'], $title ? $title : ucfirst( $strand ) );

	$c     = mmes_content( $unit );
	$group = '';
	if ( 'read' === $strand ) {
		$group = $c['days'][ $day - 1 ]['read']['group'];
	} elseif ( 'spell' === $strand ) {
		$week  = (string) $c['days'][ $day - 1 ]['week'];
		$wk    = $c['spelling_grammar_weeks'][ $week ];
		$group = false !== stripos( $c['days'][ $day - 1 ]['spelling_grammar']['activity'], 'grammar' ) ? 'Grammar: ' . $wk['grammar'] : 'Spelling: ' . $wk['pattern'];
	} else {
		$group = 'Writing: ' . $c['days'][ $day - 1 ]['writing']['title'];
	}
	mmes_update_standard( $sid, $group, $score, 'submitted' === $status );

	if ( $first ) {
		update_user_meta( $sid, 'mmes_stars', (int) get_user_meta( $sid, 'mmes_stars', true ) + 3 );
		$sample = sanitize_textarea_field( (string) $r->get_param( 'sample' ) );
		if ( '' !== $sample ) {
			$ref = "u{$unit}d{$day}{$strand}";
			$wpdb->delete( mmes_table( 'samples' ), array( 'student_id' => $sid, 'ref' => $ref ) );
			$wpdb->insert( mmes_table( 'samples' ), array(
				'student_id' => $sid,
				'taken_on'   => current_time( 'Y-m-d' ),
				'subject'    => 'read' === $strand ? 'Reading' : ( 'write' === $strand ? 'Writing' : 'Spelling and Grammar' ),
				'title'      => $title ? $title : ucfirst( $strand ),
				'standard'   => mmes_standard_for( $unit, $day, $strand ),
				'kind'       => 'typed',
				'body'       => $sample,
				'ref'        => $ref,
				'created_at' => current_time( 'mysql' ),
			) );
		}
	}
	return array(
		'saved'  => true,
		'status' => $status,
		'stars'  => (int) get_user_meta( $sid, 'mmes_stars', true ),
		'first'  => $first,
	);
}

/** AI check before submit. Two per activity per day, so kids think before asking again. */
function mmes_rest_check( WP_REST_Request $r ) {
	$sid = mmes_req_student( $r );
	if ( ! $sid ) {
		return mmes_err( 'Not your student.', 403 );
	}
	$unit   = max( 1, (int) $r->get_param( 'unit' ) );
	$day    = (int) $r->get_param( 'day' );
	$strand = sanitize_key( $r->get_param( 'strand' ) );
	$part   = sanitize_key( (string) $r->get_param( 'part' ) );
	$c      = mmes_content( $unit );
	$d      = $c['days'][ $day - 1 ] ?? null;
	if ( ! $d ) {
		return mmes_err( 'No such day.' );
	}
	$key   = 'mmes_chk_' . md5( "$sid|$unit|$day|$strand|$part|" . current_time( 'Ymd' ) );
	$count = (int) get_transient( $key );
	if ( $count >= 2 ) {
		return array( 'limited' => true );
	}
	$fields = array();
	foreach ( (array) $r->get_param( 'fields' ) as $f ) {
		if ( is_array( $f ) && count( $f ) >= 3 ) {
			$fields[] = array( sanitize_text_field( $f[0] ), sanitize_textarea_field( $f[1] ), sanitize_textarea_field( mb_substr( (string) $f[2], 0, 2000 ) ) );
		}
	}
	if ( ! $fields || count( $fields ) > 12 ) {
		return mmes_err( 'Nothing to check.' );
	}
	$passage = '';
	$dir     = '';
	if ( 'read' === $strand ) {
		foreach ( $d['read']['passages'] as $p ) {
			$passage .= $c['passages'][ $p ]['title'] . "\n" . $c['passages'][ $p ]['text'] . "\n\n";
		}
		$dir = $d['read']['directions'];
	} elseif ( 'write' === $strand ) {
		$passage = $c['writing']['mentor'];
		$dir     = $d['writing']['title'] . '. ' . ( $d['writing']['directions'] ?? '' );
	}
	$res = mmes_ai_check( $dir, $fields, $passage );
	if ( is_wp_error( $res ) ) {
		return array( 'offline' => true, 'message' => $res->get_error_message() );
	}
	set_transient( $key, $count + 1, DAY_IN_SECONDS );
	$res['left'] = 1 - $count;
	return $res;
}

/* ------------------------------------------------------------------ portfolio */

function mmes_photo_url( $sample_id ) {
	return add_query_arg( '_wpnonce', wp_create_nonce( 'wp_rest' ), rest_url( 'mmes/v1/photo/' . (int) $sample_id ) );
}

function mmes_rest_portfolio( WP_REST_Request $r ) {
	global $wpdb;
	$sid = mmes_req_student( $r );
	if ( ! $sid ) {
		return mmes_err( 'Not your student.', 403 );
	}
	$log = $wpdb->get_results( $wpdb->prepare( 'SELECT id,logged_on,subject,activity,minutes,standard,source,book FROM ' . mmes_table( 'log' ) . ' WHERE student_id=%d ORDER BY logged_on DESC, id DESC', $sid ), ARRAY_A );
	$samples = $wpdb->get_results( $wpdb->prepare( 'SELECT id,taken_on,subject,title,standard,kind,body,file,starred FROM ' . mmes_table( 'samples' ) . ' WHERE student_id=%d ORDER BY taken_on DESC, id DESC', $sid ), ARRAY_A );
	foreach ( $samples as &$s ) {
		$s['photo']   = $s['file'] ? mmes_photo_url( $s['id'] ) : '';
		$s['starred'] = (bool) $s['starred'];
		unset( $s['file'] );
	}
	$books = array();
	foreach ( $log as $l ) {
		foreach ( array_filter( array_map( 'trim', explode( ';', (string) $l['book'] ) ) ) as $b ) {
			$books[ $b ] = array( 'title' => $b, 'source' => $l['source'] );
		}
	}
	$months = array();
	foreach ( $log as $l ) {
		$m = substr( $l['logged_on'], 0, 7 );
		if ( ! isset( $months[ $m ] ) ) {
			$months[ $m ] = array( 'month' => $m, 'app' => 0, 'parent' => 0 );
		}
		$months[ $m ][ 'app' === $l['source'] ? 'app' : 'parent' ] += (int) $l['minutes'];
	}
	ksort( $months );
	return array(
		'log'     => $log,
		'samples' => $samples,
		'books'   => array_values( $books ),
		'months'  => array_values( $months ),
		'std'     => mmes_meta_arr( $sid, 'mmes_std' ),
		'eval'    => mmes_meta_arr( $sid, 'mmes_eval' ),
	);
}

function mmes_rest_log_add( WP_REST_Request $r ) {
	global $wpdb;
	$sid = mmes_req_student( $r );
	if ( ! $sid ) {
		return mmes_err( 'Not your student.', 403 );
	}
	$date = (string) $r->get_param( 'date' );
	$date = preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) ? $date : current_time( 'Y-m-d' );
	$subj = sanitize_text_field( (string) $r->get_param( 'subject' ) );
	$what = sanitize_text_field( (string) $r->get_param( 'activity' ) );
	$min  = max( 0, min( 600, (int) $r->get_param( 'minutes' ) ) );
	$book = sanitize_text_field( (string) $r->get_param( 'book' ) );
	if ( '' === $what ) {
		return mmes_err( 'Add what you did first.' );
	}
	$files = $r->get_file_params();
	$photo = '';
	if ( ! empty( $files['photo']['tmp_name'] ) ) {
		$photo = mmes_save_photo( $files['photo'] );
		if ( is_wp_error( $photo ) ) {
			return $photo;
		}
	}
	$wpdb->insert( mmes_table( 'log' ), array(
		'student_id' => $sid,
		'logged_on'  => $date,
		'subject'    => $subj ? $subj : 'Other',
		'activity'   => $what . ( $photo ? ' (photo added)' : '' ),
		'minutes'    => $min,
		'source'     => 'parent',
		'book'       => $book,
		'created_at' => current_time( 'mysql' ),
	) );
	if ( $photo ) {
		$wpdb->insert( mmes_table( 'samples' ), array(
			'student_id' => $sid,
			'taken_on'   => $date,
			'subject'    => $subj ? $subj : 'Other',
			'title'      => $what,
			'standard'   => sanitize_text_field( (string) $r->get_param( 'standard' ) ),
			'kind'       => 'photo',
			'file'       => $photo,
			'created_at' => current_time( 'mysql' ),
		) );
	}
	return array( 'added' => true );
}

/** Shrink a photo of paper work and store it in the private folder. Returns the file name. */
function mmes_save_photo( $file ) {
	if ( ! empty( $file['error'] ) ) {
		return mmes_err( 'The photo did not upload. Try again.' );
	}
	if ( $file['size'] > 15 * MB_IN_BYTES ) {
		return mmes_err( 'That photo is too big. Try one under 15 MB.' );
	}
	$info = @getimagesize( $file['tmp_name'] );
	if ( ! $info || ! in_array( $info['mime'], array( 'image/jpeg', 'image/png', 'image/webp', 'image/heic', 'image/heif' ), true ) ) {
		return mmes_err( 'Please upload a photo (JPG or PNG).' );
	}
	$name = wp_generate_password( 24, false ) . '.jpg';
	$dest = mmes_private_dir() . '/' . $name;
	$ed   = wp_get_image_editor( $file['tmp_name'] );
	if ( is_wp_error( $ed ) ) {
		return mmes_err( 'Could not read that photo.' );
	}
	$ed->resize( 1600, 1600, false );
	$ed->set_quality( 72 );
	$saved = $ed->save( $dest, 'image/jpeg' );
	if ( is_wp_error( $saved ) ) {
		return mmes_err( 'Could not save that photo.' );
	}
	return $name;
}

function mmes_rest_log_delete( WP_REST_Request $r ) {
	global $wpdb;
	$row = $wpdb->get_row( $wpdb->prepare( 'SELECT student_id FROM ' . mmes_table( 'log' ) . ' WHERE id=%d', (int) $r['id'] ) );
	if ( ! $row || ! mmes_can_access_student( $row->student_id ) ) {
		return mmes_err( 'Not found.', 404 );
	}
	$wpdb->delete( mmes_table( 'log' ), array( 'id' => (int) $r['id'] ) );
	return array( 'deleted' => true );
}

function mmes_rest_sample_update( WP_REST_Request $r ) {
	global $wpdb;
	$row = $wpdb->get_row( $wpdb->prepare( 'SELECT student_id FROM ' . mmes_table( 'samples' ) . ' WHERE id=%d', (int) $r['id'] ) );
	if ( ! $row || ! mmes_can_access_student( $row->student_id ) ) {
		return mmes_err( 'Not found.', 404 );
	}
	$fields = array();
	if ( null !== $r->get_param( 'starred' ) ) {
		$fields['starred'] = $r->get_param( 'starred' ) ? 1 : 0;
	}
	if ( $fields ) {
		$wpdb->update( mmes_table( 'samples' ), $fields, array( 'id' => (int) $r['id'] ) );
	}
	return array( 'saved' => true );
}

function mmes_rest_sample_delete( WP_REST_Request $r ) {
	global $wpdb;
	$row = $wpdb->get_row( $wpdb->prepare( 'SELECT student_id,file FROM ' . mmes_table( 'samples' ) . ' WHERE id=%d', (int) $r['id'] ) );
	if ( ! $row || ! mmes_can_access_student( $row->student_id ) ) {
		return mmes_err( 'Not found.', 404 );
	}
	if ( $row->file ) {
		@unlink( mmes_private_dir() . '/' . basename( $row->file ) );
	}
	$wpdb->delete( mmes_table( 'samples' ), array( 'id' => (int) $r['id'] ) );
	return array( 'deleted' => true );
}

function mmes_rest_photo( WP_REST_Request $r ) {
	global $wpdb;
	$row = $wpdb->get_row( $wpdb->prepare( 'SELECT student_id,file FROM ' . mmes_table( 'samples' ) . ' WHERE id=%d', (int) $r['id'] ) );
	if ( ! $row || ! $row->file || ! mmes_can_access_student( $row->student_id ) ) {
		return mmes_err( 'Not found.', 404 );
	}
	$path = mmes_private_dir() . '/' . basename( $row->file );
	if ( ! file_exists( $path ) ) {
		return mmes_err( 'Not found.', 404 );
	}
	nocache_headers();
	header( 'Content-Type: image/jpeg' );
	header( 'Content-Length: ' . filesize( $path ) );
	readfile( $path );
	exit;
}

function mmes_rest_summary( WP_REST_Request $r ) {
	global $wpdb;
	$sid = mmes_req_student( $r );
	if ( ! $sid ) {
		return mmes_err( 'Not your student.', 403 );
	}
	$min  = (int) $wpdb->get_var( $wpdb->prepare( 'SELECT SUM(minutes) FROM ' . mmes_table( 'log' ) . ' WHERE student_id=%d', $sid ) );
	$subj = $wpdb->get_col( $wpdb->prepare( 'SELECT DISTINCT subject FROM ' . mmes_table( 'log' ) . ' WHERE student_id=%d', $sid ) );
	$work = $wpdb->get_results( $wpdb->prepare( 'SELECT day,strand,score FROM ' . mmes_table( 'work' ) . " WHERE student_id=%d AND status='submitted'", $sid ), ARRAY_A );
	$facts = array(
		'nickname'          => get_user_meta( $sid, 'mmes_nickname', true ),
		'grade'             => 3,
		'total_hours'       => round( $min / 60, 1 ),
		'subjects_logged'   => $subj,
		'skills'            => get_user_meta( $sid, 'mmes_std', true ),
		'lessons_completed' => count( $work ),
		'unit'              => 'Unit 1, Animal Adaptations (informational reading and an informational paragraph)',
	);
	$out = mmes_ai_summary( $facts );
	if ( is_wp_error( $out ) ) {
		return mmes_err( 'The summary could not be drafted right now. You can type it yourself.' );
	}
	return array( 'text' => sanitize_textarea_field( $out ) );
}
