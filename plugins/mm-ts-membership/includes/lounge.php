<?php
/**
 * The Thinking Lounge: a members-only board (posts + replies, optional photos).
 *
 * Posts are a private custom post type, replies are comments of a custom
 * comment type, photos are resized and kept in a locked uploads folder and are
 * only ever served through an access-checked endpoint.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

class MMTSM_Lounge {

	const CPT          = 'mmts_lounge_post';
	const CTYPE        = 'ts_lounge';
	const DIR          = 'ts-lounge';
	const MAX_PHOTOS   = 4;
	const MAX_BYTES    = 12582912; // 12 MB before resizing.
	const MAX_EDGE     = 1600;
	const PER_PAGE     = 20;
	const SEED_OPTION  = 'mmtsm_lounge_seeded';
	const UNSUB_META   = 'mmtsm_lounge_no_reply_emails';

	/** Integration callbacks, filled in by the main plugin. */
	public static $can_access   = null; // callable( $user_id ) : bool
	public static $base_url     = null; // callable() : string  (members area URL with the Lounge tab selected)

	public static function init() {
		add_action( 'init', array( __CLASS__, 'register' ) );
		add_action( 'init', array( __CLASS__, 'maybe_seed' ), 20 );
		add_action( 'init', array( __CLASS__, 'maybe_serve_photo' ), 1 );
		add_action( 'init', array( __CLASS__, 'maybe_unsubscribe' ), 2 );
		add_action( 'admin_post_mmtsm_lounge', array( __CLASS__, 'handle_post' ) );
		add_action( 'admin_post_nopriv_mmtsm_lounge', array( __CLASS__, 'handle_post' ) );
		add_action( 'admin_post_mmtsm_lounge_admin', array( __CLASS__, 'handle_admin' ) );
		add_action( 'before_delete_post', array( __CLASS__, 'cleanup_post' ) );
		add_action( 'delete_comment', array( __CLASS__, 'cleanup_comment' ), 10, 2 );
		add_filter( 'comments_clauses', array( __CLASS__, 'hide_from_other_comment_lists' ), 10, 2 );
		add_filter( 'comments_open', array( __CLASS__, 'no_core_comment_form' ), 10, 2 );
	}

	/* ------------------------------------------------------------------ setup */

	public static function register() {
		register_post_type( self::CPT, array(
			'labels'              => array( 'name' => 'Lounge posts', 'singular_name' => 'Lounge post' ),
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_ui'             => false,
			'show_in_rest'        => false,
			'has_archive'         => false,
			'rewrite'             => false,
			'query_var'           => false,
			'supports'            => array( 'title', 'editor', 'author', 'comments' ),
			'capability_type'     => 'post',
		) );
	}

	public static function can_access( $user_id = null ) {
		$user_id = $user_id ? (int) $user_id : get_current_user_id();
		if ( ! $user_id ) { return false; }
		if ( user_can( $user_id, 'manage_options' ) ) { return true; }
		return self::$can_access ? (bool) call_user_func( self::$can_access, $user_id ) : false;
	}

	public static function is_admin_user( $user_id = null ) {
		return user_can( $user_id ? $user_id : get_current_user_id(), 'manage_options' );
	}

	/** Members-area address with the Lounge tab open. $reply jumps to that reply. */
	public static function url( $args = array(), $reply = 0 ) {
		static $base = null;
		if ( null === $base ) {
			$base = self::$base_url ? call_user_func( self::$base_url ) : home_url( '/thinking-space/' );
			$base = strtok( $base, '#' );
		}
		if ( $reply ) { $args['lgr'] = (int) $reply; }
		return add_query_arg( $args, $base ) . '#lounge';
	}

	/** Seed the pinned "Introduce yourself" post once. */
	public static function maybe_seed() {
		$seeded = (int) get_option( self::SEED_OPTION );
		/* 0.23.1: Toluca wants replies open on "Introduce yourself"; open it once on sites seeded by 0.23.0. */
		if ( $seeded > 0 && ! get_option( 'mmtsm_lounge_intro_open' ) ) {
			if ( get_post_type( $seeded ) === self::CPT ) { wp_update_post( array( 'ID' => $seeded, 'comment_status' => 'open' ) ); }
			update_option( 'mmtsm_lounge_intro_open', 1, false );
		}
		if ( $seeded ) { return; }
		$admins = get_users( array( 'role' => 'administrator', 'number' => 1, 'orderby' => 'ID', 'order' => 'ASC', 'fields' => 'ID' ) );
		$author = $admins ? (int) $admins[0] : 1;
		$admin_email_user = get_user_by( 'email', get_option( 'admin_email' ) );
		if ( $admin_email_user && user_can( $admin_email_user, 'manage_options' ) ) { $author = (int) $admin_email_user->ID; }
		$id = wp_insert_post( array(
			'post_type'      => self::CPT,
			'post_status'    => 'publish',
			'post_title'     => 'Introduce yourself',
			'post_content'   => "New here? Start your own post and tell us your grade, your curriculum, and what you're working on this year.",
			'post_author'    => $author,
			'comment_status' => 'open',
		), true );
		if ( is_wp_error( $id ) ) { return; }
		update_post_meta( $id, '_mmts_lg_pinned', 1 );
		update_post_meta( $id, '_mmts_lg_activity', time() );
		update_option( self::SEED_OPTION, $id, false );
		update_option( 'mmtsm_lounge_intro_open', 1, false );
	}

	/** Keep Lounge replies out of every other comment list (widgets, admin Comments screen, feeds). */
	public static function hide_from_other_comment_lists( $clauses, $query ) {
		$type = isset( $query->query_vars['type'] ) ? $query->query_vars['type'] : '';
		$types = (array) $type;
		if ( in_array( self::CTYPE, $types, true ) ) { return $clauses; }
		global $wpdb;
		$clauses['where'] .= $wpdb->prepare( " AND {$wpdb->comments}.comment_type != %s", self::CTYPE );
		return $clauses;
	}

	/** Core comment forms never apply to Lounge posts; replies go through our own form. */
	public static function no_core_comment_form( $open, $post_id ) {
		if ( get_post_type( $post_id ) === self::CPT && ! doing_action( 'mmtsm_lounge_internal' ) ) { return false; }
		return $open;
	}

	public static function replies_open( $post_id ) {
		return 'open' === get_post_field( 'comment_status', $post_id );
	}

	/* ------------------------------------------------------------------ data helpers */

	public static function display_name( $user_id ) {
		$u = get_userdata( $user_id );
		if ( ! $u ) { return 'Former member'; }
		if ( user_can( $u, 'manage_options' ) ) { return 'Toluca'; }
		$first = trim( (string) $u->first_name );
		$last  = trim( (string) $u->last_name );
		if ( $first ) { return $last ? $first . ' ' . mb_substr( $last, 0, 1 ) . '.' : $first; }
		return $u->display_name ? $u->display_name : 'Member';
	}

	public static function initials( $user_id ) {
		$u = get_userdata( $user_id );
		if ( ! $u ) { return '?'; }
		if ( user_can( $u, 'manage_options' ) ) { return 'T'; }
		$f = trim( (string) $u->first_name ); $l = trim( (string) $u->last_name );
		if ( $f ) { return strtoupper( mb_substr( $f, 0, 1 ) . ( $l ? mb_substr( $l, 0, 1 ) : '' ) ); }
		return strtoupper( mb_substr( $u->display_name ? $u->display_name : 'M', 0, 1 ) );
	}

	public static function avatar_color( $user_id ) {
		if ( self::is_admin_user( $user_id ) ) { return 'is-host'; }
		$c = array( 'c1', 'c2', 'c3', 'c4' );
		return $c[ absint( $user_id ) % 4 ];
	}

	public static function ago( $ts ) {
		$ts = (int) $ts;
		if ( time() - $ts < 60 ) { return 'just now'; }
		return human_time_diff( $ts, time() ) . ' ago';
	}

	/** Plain text in, safe HTML out: paragraphs and working links only. */
	public static function format_text( $text ) {
		$html = esc_html( $text );
		$html = make_clickable( $html );
		$html = preg_replace( '/<a /', '<a target="_blank" rel="nofollow ugc noopener" ', $html );
		return wpautop( $html );
	}

	public static function reply_count( $post_id ) {
		return (int) get_comments( array( 'post_id' => $post_id, 'type' => self::CTYPE, 'status' => 'approve', 'count' => true ) );
	}

	public static function last_reply( $post_id ) {
		$c = get_comments( array( 'post_id' => $post_id, 'type' => self::CTYPE, 'status' => 'approve', 'number' => 1, 'orderby' => 'comment_date_gmt', 'order' => 'DESC' ) );
		return $c ? $c[0] : null;
	}

	public static function touch( $post_id ) {
		update_post_meta( $post_id, '_mmts_lg_activity', time() );
	}

	/** Total counts, used by the Thinking Space dashboard. */
	public static function counts() {
		$posts = (int) wp_count_posts( self::CPT )->publish;
		$replies = (int) get_comments( array( 'type' => self::CTYPE, 'status' => 'approve', 'count' => true ) );
		return array( 'posts' => $posts, 'replies' => $replies );
	}

	/** Posts and replies since a time, for the dashboard tiles. */
	public static function counts_since( $ts ) {
		global $wpdb;
		$since = gmdate( 'Y-m-d H:i:s', (int) $ts );
		$posts = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type=%s AND post_status='publish' AND post_date_gmt>%s", self::CPT, $since ) );
		$replies = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->comments} WHERE comment_type=%s AND comment_approved='1' AND comment_date_gmt>%s", self::CTYPE, $since ) );
		return array( 'posts' => $posts, 'replies' => $replies );
	}

	/** Recent Lounge activity for the dashboard: array of [time, text, url]. */
	public static function recent_activity( $limit = 10 ) {
		$out = array();
		$posts = get_posts( array( 'post_type' => self::CPT, 'post_status' => 'publish', 'numberposts' => $limit, 'orderby' => 'date', 'order' => 'DESC' ) );
		foreach ( $posts as $p ) {
			$out[] = array(
				'time' => get_post_time( 'U', true, $p ),
				'text' => self::display_name( $p->post_author ) . ' started a Lounge post: ' . self::title_of( $p ),
				'url'  => self::url( array( 'lounge' => $p->ID ) ),
				'kind' => 'lounge_post',
			);
		}
		$comments = get_comments( array( 'type' => self::CTYPE, 'status' => 'approve', 'number' => $limit, 'orderby' => 'comment_date_gmt', 'order' => 'DESC' ) );
		foreach ( $comments as $c ) {
			$out[] = array(
				'time' => strtotime( $c->comment_date_gmt . ' UTC' ),
				'text' => self::display_name( $c->user_id ) . ' replied to ' . self::title_of( get_post( $c->comment_post_ID ) ),
				'url'  => self::url( array( 'lounge' => $c->comment_post_ID ), $c->comment_ID ),
				'kind' => 'lounge_reply',
			);
		}
		usort( $out, function ( $a, $b ) { return $b['time'] - $a['time']; } );
		return array_slice( $out, 0, $limit );
	}

	public static function title_of( $post ) {
		if ( ! $post ) { return ''; }
		if ( '' !== trim( $post->post_title ) ) { return $post->post_title; }
		$words = wp_trim_words( wp_strip_all_tags( $post->post_content ), 8, '...' );
		return $words ? $words : 'Untitled post';
	}

	/* ------------------------------------------------------------------ photos */

	public static function photo_dir() {
		$u = wp_upload_dir( null, false );
		$dir = trailingslashit( $u['basedir'] ) . self::DIR;
		if ( ! is_dir( $dir ) ) {
			wp_mkdir_p( $dir );
		}
		if ( ! file_exists( $dir . '/.htaccess' ) ) {
			@file_put_contents( $dir . '/.htaccess', "# Thinking Lounge photos are only served through the members area.\n<IfModule mod_authz_core.c>\nRequire all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\nDeny from all\n</IfModule>\nOptions -Indexes\n" );
		}
		if ( ! file_exists( $dir . '/index.php' ) ) {
			@file_put_contents( $dir . '/index.php', "<?php // Silence.\n" );
		}
		return $dir;
	}

	/**
	 * Take files from a multipart field, resize them, store them privately.
	 * Returns array of relative filenames, or WP_Error.
	 */
	public static function save_uploads( $field, $room ) {
		if ( empty( $_FILES[ $field ] ) || ! is_array( $_FILES[ $field ]['name'] ) ) { return array(); }
		$f = $_FILES[ $field ];
		$saved = array();
		$count = count( $f['name'] );
		for ( $i = 0; $i < $count; $i++ ) {
			if ( UPLOAD_ERR_NO_FILE === (int) $f['error'][ $i ] || '' === $f['name'][ $i ] ) { continue; }
			if ( count( $saved ) >= $room ) { break; }
			if ( UPLOAD_ERR_OK !== (int) $f['error'][ $i ] ) { return new WP_Error( 'upload', 'One of your photos did not upload. Please try it again.' ); }
			if ( (int) $f['size'][ $i ] > self::MAX_BYTES ) { return new WP_Error( 'upload', 'One of your photos is too large. Please pick one under 12 MB.' ); }
			$tmp = $f['tmp_name'][ $i ];
			if ( ! is_uploaded_file( $tmp ) ) { continue; }
			$check = wp_check_filetype_and_ext( $tmp, $f['name'][ $i ], array( 'jpg|jpeg|jpe' => 'image/jpeg', 'png' => 'image/png', 'gif' => 'image/gif', 'webp' => 'image/webp' ) );
			$info = @getimagesize( $tmp );
			if ( empty( $check['type'] ) || ! $info ) { return new WP_Error( 'upload', 'Photos need to be JPG, PNG, GIF or WebP images.' ); }
			$name = gmdate( 'Y/m/' ) . wp_generate_password( 32, false, false ) . '.jpg';
			$dest = self::photo_dir() . '/' . $name;
			wp_mkdir_p( dirname( $dest ) );
			$editor = wp_get_image_editor( $tmp );
			if ( is_wp_error( $editor ) ) { return new WP_Error( 'upload', 'We could not read one of your photos. Please try a different one.' ); }
			if ( method_exists( $editor, 'maybe_exif_rotate' ) ) { $editor->maybe_exif_rotate(); }
			$editor->resize( self::MAX_EDGE, self::MAX_EDGE, false );
			$editor->set_quality( 80 );
			$res = $editor->save( $dest, 'image/jpeg' );
			if ( is_wp_error( $res ) ) { return new WP_Error( 'upload', 'We could not save one of your photos. Please try again.' ); }
			$saved[] = $name;
		}
		return $saved;
	}

	public static function delete_files( $list ) {
		foreach ( (array) $list as $rel ) {
			$rel = ltrim( str_replace( array( '..', '\\' ), '', (string) $rel ), '/' );
			if ( '' === $rel ) { continue; }
			$path = self::photo_dir() . '/' . $rel;
			if ( is_file( $path ) ) { @unlink( $path ); }
		}
	}

	public static function photos_of( $kind, $id ) {
		$list = 'c' === $kind ? get_comment_meta( $id, '_mmts_lg_photos', true ) : get_post_meta( $id, '_mmts_lg_photos', true );
		return is_array( $list ) ? array_values( $list ) : array();
	}

	public static function photo_url( $kind, $id, $n ) {
		return add_query_arg( array( 'mmts_lounge_img' => $kind . $id . '-' . $n ), home_url( '/' ) );
	}

	public static function maybe_serve_photo() {
		if ( empty( $_GET['mmts_lounge_img'] ) ) { return; }
		if ( ! preg_match( '/^([pc])(\d+)-(\d)$/', (string) wp_unslash( $_GET['mmts_lounge_img'] ), $m ) ) { status_header( 404 ); exit; }
		if ( ! self::can_access() ) { status_header( 403 ); exit; }
		$id = (int) $m[2];
		if ( 'p' === $m[1] ) {
			if ( get_post_type( $id ) !== self::CPT || 'publish' !== get_post_status( $id ) ) { status_header( 404 ); exit; }
		} else {
			$c = get_comment( $id );
			if ( ! $c || self::CTYPE !== $c->comment_type ) { status_header( 404 ); exit; }
		}
		$list = self::photos_of( $m[1], $id );
		$n = (int) $m[3];
		if ( empty( $list[ $n ] ) ) { status_header( 404 ); exit; }
		$rel  = ltrim( str_replace( array( '..', '\\' ), '', $list[ $n ] ), '/' );
		$path = self::photo_dir() . '/' . $rel;
		if ( ! is_file( $path ) ) { status_header( 404 ); exit; }
		nocache_headers();
		header( 'Content-Type: image/jpeg' );
		header( 'Content-Length: ' . filesize( $path ) );
		header( 'Cache-Control: private, max-age=86400' );
		header( 'X-Robots-Tag: noindex' );
		readfile( $path );
		exit;
	}

	public static function cleanup_post( $post_id ) {
		if ( get_post_type( $post_id ) !== self::CPT ) { return; }
		self::delete_files( self::photos_of( 'p', $post_id ) );
		$comments = get_comments( array( 'post_id' => $post_id, 'type' => self::CTYPE, 'status' => 'all', 'fields' => 'ids' ) );
		foreach ( $comments as $cid ) { self::delete_files( self::photos_of( 'c', $cid ) ); }
		if ( (int) get_option( self::SEED_OPTION ) === (int) $post_id ) { update_option( self::SEED_OPTION, -1, false ); }
	}

	public static function cleanup_comment( $comment_id, $comment = null ) {
		$comment = $comment ? $comment : get_comment( $comment_id );
		if ( ! $comment || self::CTYPE !== $comment->comment_type ) { return; }
		self::delete_files( self::photos_of( 'c', $comment_id ) );
	}

	/* ------------------------------------------------------------------ emails */

	public static function unsub_link( $user_id ) {
		$key = hash_hmac( 'sha256', 'lounge-unsub-' . $user_id, wp_salt( 'auth' ) );
		return add_query_arg( array( 'mmts_lounge_unsub' => $user_id, 'k' => substr( $key, 0, 24 ) ), home_url( '/' ) );
	}

	public static function maybe_unsubscribe() {
		if ( empty( $_GET['mmts_lounge_unsub'] ) || empty( $_GET['k'] ) ) { return; }
		$uid = absint( $_GET['mmts_lounge_unsub'] );
		$key = substr( hash_hmac( 'sha256', 'lounge-unsub-' . $uid, wp_salt( 'auth' ) ), 0, 24 );
		if ( ! $uid || ! hash_equals( $key, (string) wp_unslash( $_GET['k'] ) ) ) { return; }
		update_user_meta( $uid, self::UNSUB_META, 1 );
		wp_die(
			'<p style="font-family:Outfit,system-ui,sans-serif;font-size:18px">You won\'t get emails about replies to your Lounge posts anymore. You can turn them back on from the reply box on any of your own posts.</p><p style="font-family:Outfit,system-ui,sans-serif"><a href="' . esc_url( self::url() ) . '">Go to the Lounge</a></p>',
			'Emails turned off',
			array( 'response' => 200 )
		);
	}

	public static function mail( $to, $subject, $lines, $button_text, $button_url, $footer = '' ) {
		$p = '';
		foreach ( $lines as $l ) { $p .= '<p style="margin:0 0 14px;font-size:16px;line-height:1.55;color:#1F2A2A">' . $l . '</p>'; }
		$html = '<div style="background:#FBF7F2;padding:28px 12px;font-family:Outfit,Helvetica,Arial,sans-serif">'
			. '<div style="max-width:560px;margin:0 auto;background:#fff;border-radius:18px;padding:28px">'
			. '<p style="margin:0 0 14px;font-size:13px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:#2F676B">The Thinking Space Lounge</p>'
			. $p
			. '<p style="margin:22px 0 6px"><a href="' . esc_url( $button_url ) . '" style="display:inline-block;background:#EC9DB1;color:#1F2A2A;font-weight:700;text-decoration:none;border-radius:999px;padding:12px 26px">' . esc_html( $button_text ) . '</a></p>'
			. '</div>'
			. ( $footer ? '<p style="max-width:560px;margin:14px auto 0;font-size:13px;color:#596161;text-align:center">' . $footer . '</p>' : '' )
			. '</div>';
		return wp_mail( $to, $subject, $html, array( 'Content-Type: text/html; charset=UTF-8' ) );
	}

	public static function email_admin_new_post( $post_id ) {
		$p = get_post( $post_id );
		if ( ! $p || self::is_admin_user( $p->post_author ) ) { return; }
		$excerpt = esc_html( wp_trim_words( $p->post_content, 40, '...' ) );
		self::mail(
			get_option( 'admin_email' ),
			'New Lounge post from ' . self::display_name( $p->post_author ) . ': ' . self::title_of( $p ),
			array( '<strong>' . esc_html( self::display_name( $p->post_author ) ) . '</strong> started a new post in the Lounge.', '<strong>' . esc_html( self::title_of( $p ) ) . '</strong>', $excerpt ),
			'Open the post',
			self::url( array( 'lounge' => $post_id ) )
		);
	}

	public static function email_author_reply( $comment_id ) {
		$c = get_comment( $comment_id );
		if ( ! $c ) { return; }
		$p = get_post( $c->comment_post_ID );
		if ( ! $p || (int) $p->post_author === (int) $c->user_id ) { return; }
		if ( get_user_meta( $p->post_author, self::UNSUB_META, true ) ) { return; }
		$author = get_userdata( $p->post_author );
		if ( ! $author || ! is_email( $author->user_email ) ) { return; }
		$who = esc_html( self::display_name( $c->user_id ) );
		self::mail(
			$author->user_email,
			$who . ' replied to your Lounge post',
			array( $who . ' replied to your post <strong>' . esc_html( self::title_of( $p ) ) . '</strong>:', esc_html( wp_trim_words( $c->comment_content, 50, '...' ) ) ),
			'Read the reply',
			self::url( array( 'lounge' => $p->ID ), $comment_id ),
			'Don\'t want these emails? <a href="' . esc_url( self::unsub_link( $p->post_author ) ) . '" style="color:#2F676B">Turn off reply emails</a> with one click.'
		);
	}

	/* ------------------------------------------------------------------ member actions */

	private static function back( $args = array(), $notice = '' ) {
		if ( $notice ) { $args['lg_msg'] = $notice; }
		wp_safe_redirect( self::url( $args ) );
		exit;
	}

	private static function rate_ok( $uid ) {
		$k = 'mmtsm_lg_rate_' . $uid;
		$n = (int) get_transient( $k );
		if ( $n >= 15 && ! self::is_admin_user( $uid ) ) { return false; }
		set_transient( $k, $n + 1, 10 * MINUTE_IN_SECONDS );
		return true;
	}

	private static function can_edit_post( $post, $uid ) {
		return $post && self::CPT === $post->post_type && ( (int) $post->post_author === (int) $uid || self::is_admin_user( $uid ) );
	}

	private static function can_edit_comment( $c, $uid ) {
		return $c && self::CTYPE === $c->comment_type && ( (int) $c->user_id === (int) $uid || self::is_admin_user( $uid ) );
	}

	public static function handle_post() {
		$uid = get_current_user_id();
		if ( ! $uid || ! self::can_access( $uid ) ) { wp_safe_redirect( self::url() ); exit; }
		check_admin_referer( 'mmtsm_lounge', '_lg' );
		$do = isset( $_POST['do'] ) ? sanitize_key( wp_unslash( $_POST['do'] ) ) : '';
		$title = isset( $_POST['title'] ) ? sanitize_text_field( wp_unslash( $_POST['title'] ) ) : '';
		$body  = isset( $_POST['body'] ) ? sanitize_textarea_field( wp_unslash( $_POST['body'] ) ) : '';
		$title = mb_substr( $title, 0, 160 );
		$body  = mb_substr( $body, 0, 10000 );

		switch ( $do ) {
			case 'new_post':
				if ( '' === $body && empty( $_FILES['photos']['name'][0] ) ) { self::back( array( 'lounge' => 'new' ), 'empty' ); }
				if ( ! self::rate_ok( $uid ) ) { self::back( array(), 'slow' ); }
				$photos = self::save_uploads( 'photos', self::MAX_PHOTOS );
				if ( is_wp_error( $photos ) ) { self::back( array( 'lounge' => 'new' ), 'photo' ); }
				$id = wp_insert_post( array(
					'post_type'      => self::CPT,
					'post_status'    => 'publish',
					'post_title'     => $title,
					'post_content'   => $body,
					'post_author'    => $uid,
					'comment_status' => 'open',
				), true );
				if ( is_wp_error( $id ) ) { self::delete_files( $photos ); self::back( array(), 'error' ); }
				if ( $photos ) { update_post_meta( $id, '_mmts_lg_photos', $photos ); }
				self::touch( $id );
				self::email_admin_new_post( $id );
				self::back( array( 'lounge' => $id ), 'posted' );
				break;

			case 'edit_post':
				$post = get_post( isset( $_POST['post_id'] ) ? absint( $_POST['post_id'] ) : 0 );
				if ( ! self::can_edit_post( $post, $uid ) ) { self::back(); }
				$keep = self::kept_photos( self::photos_of( 'p', $post->ID ) );
				$new  = self::save_uploads( 'photos', self::MAX_PHOTOS - count( $keep['keep'] ) );
				if ( is_wp_error( $new ) ) { self::back( array( 'lounge' => $post->ID, 'edit' => 1 ), 'photo' ); }
				wp_update_post( array( 'ID' => $post->ID, 'post_title' => $title, 'post_content' => $body ) );
				self::delete_files( $keep['drop'] );
				update_post_meta( $post->ID, '_mmts_lg_photos', array_merge( $keep['keep'], $new ) );
				self::back( array( 'lounge' => $post->ID ), 'saved' );
				break;

			case 'delete_post':
				$post = get_post( isset( $_POST['post_id'] ) ? absint( $_POST['post_id'] ) : 0 );
				if ( ! self::can_edit_post( $post, $uid ) ) { self::back(); }
				wp_delete_post( $post->ID, true );
				self::back( array(), 'deleted' );
				break;

			case 'reply':
				$post = get_post( isset( $_POST['post_id'] ) ? absint( $_POST['post_id'] ) : 0 );
				if ( ! $post || self::CPT !== $post->post_type || 'publish' !== $post->post_status ) { self::back(); }
				if ( ! self::replies_open( $post->ID ) && ! self::is_admin_user( $uid ) ) { self::back( array( 'lounge' => $post->ID ), 'closed' ); }
				if ( (int) $post->post_author === $uid ) {
					if ( empty( $_POST['notify'] ) ) { update_user_meta( $uid, self::UNSUB_META, 1 ); } else { delete_user_meta( $uid, self::UNSUB_META ); }
				}
				if ( '' === $body && empty( $_FILES['photos']['name'][0] ) ) { self::back( array( 'lounge' => $post->ID ), 'empty' ); }
				if ( ! self::rate_ok( $uid ) ) { self::back( array( 'lounge' => $post->ID ), 'slow' ); }
				$photos = self::save_uploads( 'photos', self::MAX_PHOTOS );
				if ( is_wp_error( $photos ) ) { self::back( array( 'lounge' => $post->ID ), 'photo' ); }
				$u = wp_get_current_user();
				$cid = wp_insert_comment( array(
					'comment_post_ID'      => $post->ID,
					'comment_content'      => $body,
					'comment_type'         => self::CTYPE,
					'user_id'              => $uid,
					'comment_author'       => self::display_name( $uid ),
					'comment_author_email' => $u->user_email,
					'comment_approved'     => 1,
				) );
				if ( ! $cid ) { self::delete_files( $photos ); self::back( array( 'lounge' => $post->ID ), 'error' ); }
				if ( $photos ) { update_comment_meta( $cid, '_mmts_lg_photos', $photos ); }
				self::touch( $post->ID );
				self::email_author_reply( $cid );
				wp_safe_redirect( self::url( array( 'lounge' => $post->ID ), $cid ) );
				exit;

			case 'edit_reply':
				$c = get_comment( isset( $_POST['comment_id'] ) ? absint( $_POST['comment_id'] ) : 0 );
				if ( ! self::can_edit_comment( $c, $uid ) ) { self::back(); }
				$keep = self::kept_photos( self::photos_of( 'c', $c->comment_ID ) );
				$new  = self::save_uploads( 'photos', self::MAX_PHOTOS - count( $keep['keep'] ) );
				if ( is_wp_error( $new ) ) { self::back( array( 'lounge' => $c->comment_post_ID, 'editr' => $c->comment_ID ), 'photo' ); }
				wp_update_comment( array( 'comment_ID' => $c->comment_ID, 'comment_content' => $body ) );
				self::delete_files( $keep['drop'] );
				update_comment_meta( $c->comment_ID, '_mmts_lg_photos', array_merge( $keep['keep'], $new ) );
				wp_safe_redirect( self::url( array( 'lounge' => $c->comment_post_ID ), $c->comment_ID ) );
				exit;

			case 'delete_reply':
				$c = get_comment( isset( $_POST['comment_id'] ) ? absint( $_POST['comment_id'] ) : 0 );
				if ( ! self::can_edit_comment( $c, $uid ) ) { self::back(); }
				$pid = $c->comment_post_ID;
				wp_delete_comment( $c->comment_ID, true );
				self::back( array( 'lounge' => $pid ), 'deleted' );
				break;

			case 'pin':
			case 'close':
				$post = get_post( isset( $_POST['post_id'] ) ? absint( $_POST['post_id'] ) : 0 );
				if ( ! $post || ! self::is_admin_user( $uid ) ) { self::back(); }
				self::toggle( $do, $post->ID );
				self::back( array( 'lounge' => $post->ID ) );
				break;
		}
		self::back();
	}

	/** Which existing photos the member kept on an edit form. */
	private static function kept_photos( $current ) {
		$remove = isset( $_POST['remove_photo'] ) ? array_map( 'absint', (array) $_POST['remove_photo'] ) : array();
		$keep = array(); $drop = array();
		foreach ( $current as $i => $rel ) {
			if ( in_array( $i, $remove, true ) ) { $drop[] = $rel; } else { $keep[] = $rel; }
		}
		return array( 'keep' => $keep, 'drop' => $drop );
	}

	public static function toggle( $what, $post_id ) {
		if ( 'pin' === $what ) {
			if ( get_post_meta( $post_id, '_mmts_lg_pinned', true ) ) { delete_post_meta( $post_id, '_mmts_lg_pinned' ); } else { update_post_meta( $post_id, '_mmts_lg_pinned', 1 ); }
		} elseif ( 'close' === $what ) {
			wp_update_post( array( 'ID' => $post_id, 'comment_status' => self::replies_open( $post_id ) ? 'closed' : 'open' ) );
		}
	}

	/* ------------------------------------------------------------------ front end */

	private static function icon( $name ) {
		$i = array(
			'plus'  => '<path d="M12 5v14M5 12h14"/>',
			'pin'   => '<path d="M12 17v5M9 3h6l-1 6 4 4H6l4-4z"/>',
			'lock'  => '<rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/>',
			'img'   => '<rect x="3" y="4" width="18" height="16" rx="3"/><circle cx="9" cy="10" r="2"/><path d="M21 16l-5-5-9 9"/>',
			'back'  => '<path d="M15 18l-6-6 6-6"/>',
			'chat'  => '<path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/>',
		);
		return '<svg aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">' . $i[ $name ] . '</svg>';
	}

	private static function avatar( $user_id, $size = '' ) {
		return '<span class="lg-av ' . esc_attr( self::avatar_color( $user_id ) . ( $size ? ' ' . $size : '' ) ) . '" aria-hidden="true">' . esc_html( self::initials( $user_id ) ) . '</span>';
	}

	private static function photos_html( $kind, $id, $class = 'lg-photos' ) {
		$list = self::photos_of( $kind, $id );
		if ( ! $list ) { return ''; }
		$h = '<div class="' . esc_attr( $class ) . ' n' . count( $list ) . '">';
		foreach ( $list as $n => $rel ) {
			$src = esc_url( self::photo_url( $kind, $id, $n ) );
			$h .= '<a href="' . $src . '" target="_blank" rel="noopener"><img src="' . $src . '" alt="Photo shared by a member" loading="lazy"></a>';
		}
		return $h . '</div>';
	}

	private static function form_open( $do, $extra = '', $multipart = true ) {
		return '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"' . ( $multipart ? ' enctype="multipart/form-data"' : '' ) . ' ' . $extra . '>'
			. '<input type="hidden" name="action" value="mmtsm_lounge"><input type="hidden" name="do" value="' . esc_attr( $do ) . '">'
			. wp_nonce_field( 'mmtsm_lounge', '_lg', true, false );
	}

	private static function photo_picker( $existing_kind = '', $existing_id = 0 ) {
		$h = '';
		$cur = $existing_id ? self::photos_of( $existing_kind, $existing_id ) : array();
		if ( $cur ) {
			$h .= '<div class="lg-keep">';
			foreach ( $cur as $n => $rel ) {
				$h .= '<label class="lg-keep-item"><img src="' . esc_url( self::photo_url( $existing_kind, $existing_id, $n ) ) . '" alt=""><span><input type="checkbox" name="remove_photo[]" value="' . (int) $n . '"> Remove</span></label>';
			}
			$h .= '</div>';
		}
		$h .= '<label class="lg-ghost lg-file">' . self::icon( 'img' ) . '<span>Add photo</span><input type="file" name="photos[]" accept="image/jpeg,image/png,image/gif,image/webp" multiple data-max="' . (int) ( self::MAX_PHOTOS - count( $cur ) ) . '"></label>';
		$h .= '<div class="lg-previews" aria-live="polite"></div>';
		return $h;
	}

	private static function notice() {
		if ( empty( $_GET['lg_msg'] ) ) { return ''; }
		$m = array(
			'posted'  => 'Your post is up.',
			'saved'   => 'Your changes are saved.',
			'deleted' => 'Deleted.',
			'empty'   => 'Write a message or add a photo first.',
			'photo'   => 'One of your photos could not be added. Photos need to be JPG, PNG, GIF or WebP and under 12 MB.',
			'slow'    => 'You\'ve posted a lot in the last few minutes. Please wait a little and try again.',
			'closed'  => 'Replies are closed on this post.',
			'error'   => 'Something went wrong. Please try again.',
		);
		$k = sanitize_key( wp_unslash( $_GET['lg_msg'] ) );
		return isset( $m[ $k ] ) ? '<div class="lg-notice" role="status">' . esc_html( $m[ $k ] ) . '</div>' : '';
	}

	/** Entry point: HTML for the Lounge tab. The main plugin has already checked access. */
	public static function render() {
		if ( ! self::can_access() ) { return ''; }
		$v = isset( $_GET['lounge'] ) ? sanitize_key( wp_unslash( $_GET['lounge'] ) ) : '';
		$out = '<div class="lg">' . self::styles() . self::notice();
		if ( 'new' === $v ) {
			$out .= self::render_composer();
			$out .= '<div class="lg-dim">' . self::render_list( 3, false ) . '</div>';
		} elseif ( ctype_digit( $v ) ) {
			$out .= self::render_single( (int) $v );
		} else {
			$out .= self::render_list();
		}
		return $out . self::script() . '</div>';
	}

	private static function render_composer( $post = null ) {
		$uid = get_current_user_id();
		$editing = $post ? true : false;
		$h = '<div class="lg-card lg-compose">';
		$h .= self::form_open( $editing ? 'edit_post' : 'new_post' );
		if ( $editing ) { $h .= '<input type="hidden" name="post_id" value="' . (int) $post->ID . '">'; }
		$h .= '<div class="lg-who">' . self::avatar( $uid, 'lg-big' ) . '<div><div class="lg-name">' . esc_html( self::display_name( $uid ) ) . '</div><div class="lg-meta">' . ( $editing ? 'Editing your post' : 'Posting to the Lounge' ) . '</div></div></div>';
		$h .= '<label class="lg-label">Title <span class="lg-meta">Optional</span><input class="lg-field" type="text" name="title" maxlength="160" value="' . esc_attr( $editing ? $post->post_title : '' ) . '"></label>';
		$h .= '<label class="lg-label">Message<textarea class="lg-field" name="body" rows="4">' . esc_textarea( $editing ? $post->post_content : '' ) . '</textarea></label>';
		$h .= self::photo_picker( $editing ? 'p' : '', $editing ? $post->ID : 0 );
		$h .= '<p class="lg-meta lg-hint">Links work in your post. Up to ' . self::MAX_PHOTOS . ' photos, and please keep students\' faces and names out of them.</p>';
		$cancel = $editing ? self::url( array( 'lounge' => $post->ID ) ) : self::url();
		$h .= '<div class="lg-actions"><a class="lg-text-btn" href="' . esc_url( $cancel ) . '">Cancel</a><button type="submit" class="lg-btn">' . ( $editing ? 'Save' : 'Post' ) . '</button></div>';
		return $h . '</form></div>';
	}

	private static function render_list( $limit = 0, $toolbar = true ) {
		$page = isset( $_GET['lgp'] ) ? max( 1, absint( $_GET['lgp'] ) ) : 1;
		$h = '';
		if ( $toolbar ) {
			$h .= '<div class="lg-bar"><div><div class="lg-eb">Members only</div><div class="lg-meta">Newest activity first</div></div><a class="lg-btn" href="' . esc_url( self::url( array( 'lounge' => 'new' ) ) ) . '">' . self::icon( 'plus' ) . 'Start a post</a></div>';
		}
		if ( 1 === $page ) {
			$pinned = get_posts( array( 'post_type' => self::CPT, 'post_status' => 'publish', 'numberposts' => 5, 'meta_key' => '_mmts_lg_pinned', 'meta_value' => 1, 'orderby' => 'date', 'order' => 'DESC' ) );
			foreach ( $pinned as $p ) { $h .= self::pinned_card( $p ); }
		}
		$q = new WP_Query( array(
			'post_type'      => self::CPT,
			'post_status'    => 'publish',
			'posts_per_page' => $limit ? $limit : self::PER_PAGE,
			'paged'          => $limit ? 1 : $page,
			'meta_key'       => '_mmts_lg_activity',
			'orderby'        => 'meta_value_num',
			'order'          => 'DESC',
			'meta_query'     => array( array( 'key' => '_mmts_lg_pinned', 'compare' => 'NOT EXISTS' ) ),
			'no_found_rows'  => (bool) $limit,
		) );
		if ( ! $q->have_posts() && 1 === $page ) {
			$h .= '<div class="lg-card lg-empty">No posts yet. Be the first to start one.</div>';
		}
		foreach ( $q->posts as $p ) { $h .= self::post_card( $p ); }
		if ( ! $limit && $q->max_num_pages > 1 ) {
			$h .= '<div class="lg-pager">';
			if ( $page > 1 ) { $h .= '<a class="lg-ghost" href="' . esc_url( self::url( array( 'lgp' => $page - 1 ) ) ) . '">Newer posts</a>'; }
			if ( $page < $q->max_num_pages ) { $h .= '<a class="lg-ghost" href="' . esc_url( self::url( array( 'lgp' => $page + 1 ) ) ) . '">Older posts</a>'; }
			$h .= '</div>';
		}
		return $h;
	}

	private static function pinned_card( $p ) {
		$open = self::replies_open( $p->ID );
		$h = '<a class="lg-card lg-pinned" href="' . esc_url( self::url( array( 'lounge' => $p->ID ) ) ) . '">';
		$n = self::reply_count( $p->ID );
		$right = $open ? ( $n ? '<span class="lg-pill lg-pill-w lg-right">' . self::icon( 'chat' ) . $n . ( 1 === $n ? ' reply' : ' replies' ) . '</span>' : '' ) : '<span class="lg-pill lg-pill-w lg-right">' . self::icon( 'lock' ) . 'Replies closed</span>';
		$h .= '<div class="lg-row"><span class="lg-pill lg-pill-w">' . self::icon( 'pin' ) . 'Pinned</span>' . $right . '</div>';
		$h .= '<div class="lg-pinned-title">' . esc_html( self::title_of( $p ) ) . '</div>';
		$h .= '<div class="lg-pinned-body">' . esc_html( wp_trim_words( $p->post_content, 60, '...' ) ) . '</div>';
		return $h . '</a>';
	}

	private static function post_card( $p ) {
		$n = self::reply_count( $p->ID );
		$last = $n ? self::last_reply( $p->ID ) : null;
		$photos = self::photos_of( 'p', $p->ID );
		$h = '<a class="lg-card lg-post' . ( $photos ? ' has-photo' : '' ) . '" href="' . esc_url( self::url( array( 'lounge' => $p->ID ) ) ) . '"><div class="lg-post-main">';
		$h .= '<div class="lg-row">' . self::avatar( $p->post_author ) . '<span class="lg-name">' . esc_html( self::display_name( $p->post_author ) ) . '</span><span class="lg-meta">' . esc_html( self::ago( get_post_time( 'U', true, $p ) ) ) . '</span></div>';
		if ( '' !== trim( $p->post_title ) ) { $h .= '<div class="lg-title">' . esc_html( $p->post_title ) . '</div>'; }
		$h .= '<div class="lg-excerpt">' . esc_html( wp_trim_words( $p->post_content, 45, '...' ) ) . '</div>';
		$h .= '<div class="lg-row">' . ( $n ? '<span class="lg-pill lg-pill-t">' . self::icon( 'chat' ) . $n . ( 1 === $n ? ' reply' : ' replies' ) . '</span><span class="lg-meta">Last reply ' . esc_html( self::ago( strtotime( $last->comment_date_gmt . ' UTC' ) ) ) . '</span>' : '<span class="lg-pill lg-pill-y">New</span><span class="lg-meta">' . ( self::replies_open( $p->ID ) ? 'Be the first to reply' : 'Replies closed' ) . '</span>' ) . '</div>';
		$h .= '</div>';
		if ( $photos ) { $h .= '<div class="lg-thumb"><img src="' . esc_url( self::photo_url( 'p', $p->ID, 0 ) ) . '" alt="Photo shared with this post" loading="lazy">' . ( count( $photos ) > 1 ? '<span>+' . ( count( $photos ) - 1 ) . '</span>' : '' ) . '</div>'; }
		return $h . '</a>';
	}

	private static function small_post_button( $do, $label, $hidden, $confirm = '' ) {
		return self::form_open( $do, 'class="lg-inline"' . ( $confirm ? ' data-confirm="' . esc_attr( $confirm ) . '"' : '' ), false ) . $hidden . '<button type="submit" class="lg-own">' . esc_html( $label ) . '</button></form>';
	}

	private static function render_single( $id ) {
		$p = get_post( $id );
		if ( ! $p || self::CPT !== $p->post_type || 'publish' !== $p->post_status ) {
			return '<a class="lg-back" href="' . esc_url( self::url() ) . '">' . self::icon( 'back' ) . 'Back to the Lounge</a><div class="lg-card lg-empty">This post isn\'t here anymore.</div>';
		}
		$uid = get_current_user_id();
		$is_admin = self::is_admin_user( $uid );
		$mine = (int) $p->post_author === $uid;
		$open = self::replies_open( $p->ID );

		if ( isset( $_GET['edit'] ) && self::can_edit_post( $p, $uid ) ) {
			return '<a class="lg-back" href="' . esc_url( self::url( array( 'lounge' => $p->ID ) ) ) . '">' . self::icon( 'back' ) . 'Back to the post</a>' . self::render_composer( $p );
		}

		$pid_field = '<input type="hidden" name="post_id" value="' . (int) $p->ID . '">';
		$h = '<a class="lg-back" href="' . esc_url( self::url() ) . '">' . self::icon( 'back' ) . 'Back to the Lounge</a>';
		$h .= '<article class="lg-card lg-article">';
		$h .= '<div class="lg-row">' . self::avatar( $p->post_author, 'lg-big' ) . '<div><div class="lg-name">' . esc_html( self::display_name( $p->post_author ) ) . '</div><div class="lg-meta">' . esc_html( self::ago( get_post_time( 'U', true, $p ) ) ) . ( $p->post_modified_gmt !== $p->post_date_gmt && strtotime( $p->post_modified_gmt ) - strtotime( $p->post_date_gmt ) > 120 ? ' · edited' : '' ) . '</div></div>';
		if ( $mine || $is_admin ) {
			$h .= '<span class="lg-right lg-owns">';
			if ( $mine || $is_admin ) { $h .= '<a class="lg-own" href="' . esc_url( self::url( array( 'lounge' => $p->ID, 'edit' => 1 ) ) ) . '">Edit</a>'; }
			$h .= self::small_post_button( 'delete_post', 'Delete', $pid_field, 'Delete this post and all of its replies? This can\'t be undone.' );
			$h .= '</span>';
		}
		$h .= '</div>';
		if ( get_post_meta( $p->ID, '_mmts_lg_pinned', true ) || ! $open ) {
			$h .= '<div class="lg-row">' . ( get_post_meta( $p->ID, '_mmts_lg_pinned', true ) ? '<span class="lg-pill lg-pill-t">' . self::icon( 'pin' ) . 'Pinned</span>' : '' ) . ( $open ? '' : '<span class="lg-pill lg-pill-y">' . self::icon( 'lock' ) . 'Replies closed</span>' ) . '</div>';
		}
		if ( '' !== trim( $p->post_title ) ) { $h .= '<h2 class="lg-h">' . esc_html( $p->post_title ) . '</h2>'; }
		$h .= '<div class="lg-body">' . self::format_text( $p->post_content ) . '</div>';
		$h .= self::photos_html( 'p', $p->ID );
		if ( $is_admin ) {
			$h .= '<div class="lg-host">' . '<span class="lg-meta">Only you see this:</span>'
				. self::small_post_button( 'pin', get_post_meta( $p->ID, '_mmts_lg_pinned', true ) ? 'Unpin' : 'Pin to top', $pid_field )
				. self::small_post_button( 'close', $open ? 'Close replies' : 'Open replies', $pid_field ) . '</div>';
		}
		$h .= '</article>';

		$replies = get_comments( array( 'post_id' => $p->ID, 'type' => self::CTYPE, 'status' => 'approve', 'orderby' => 'comment_date_gmt', 'order' => 'ASC' ) );
		if ( $replies ) {
			$h .= '<section class="lg-card lg-replies"><div class="lg-row lg-replies-head"><span class="lg-eb">Replies</span><span class="lg-pill lg-pill-t">' . count( $replies ) . '</span></div>';
			$editing_r = isset( $_GET['editr'] ) ? absint( $_GET['editr'] ) : 0;
			foreach ( $replies as $c ) {
				$can = self::can_edit_comment( $c, $uid );
				$h .= '<div class="lg-reply" id="reply-' . (int) $c->comment_ID . '">' . self::avatar( $c->user_id ) . '<div class="lg-reply-main">';
				$h .= '<div class="lg-row"><span class="lg-name">' . esc_html( self::display_name( $c->user_id ) ) . '</span><span class="lg-meta">' . esc_html( self::ago( strtotime( $c->comment_date_gmt . ' UTC' ) ) ) . '</span>';
				if ( $can && $editing_r !== (int) $c->comment_ID ) {
					$h .= '<span class="lg-right lg-owns"><a class="lg-own" href="' . esc_url( self::url( array( 'lounge' => $p->ID, 'editr' => $c->comment_ID ), $c->comment_ID ) ) . '">Edit</a>'
						. self::small_post_button( 'delete_reply', 'Delete', '<input type="hidden" name="comment_id" value="' . (int) $c->comment_ID . '">', 'Delete this reply? This can\'t be undone.' ) . '</span>';
				}
				$h .= '</div>';
				if ( $can && $editing_r === (int) $c->comment_ID ) {
					$h .= self::form_open( 'edit_reply', 'class="lg-edit-reply"' ) . '<input type="hidden" name="comment_id" value="' . (int) $c->comment_ID . '">'
						. '<textarea class="lg-field" name="body" rows="4">' . esc_textarea( $c->comment_content ) . '</textarea>'
						. self::photo_picker( 'c', $c->comment_ID )
						. '<div class="lg-actions"><a class="lg-text-btn" href="' . esc_url( self::url( array( 'lounge' => $p->ID ), $c->comment_ID ) ) . '">Cancel</a><button type="submit" class="lg-btn">Save</button></div></form>';
				} else {
					$h .= '<div class="lg-body">' . self::format_text( $c->comment_content ) . '</div>' . self::photos_html( 'c', $c->comment_ID, 'lg-photos lg-photos-sm' );
				}
				$h .= '</div></div>';
			}
			$h .= '</section>';
		}

		if ( $open || $is_admin ) {
			$h .= '<div class="lg-card lg-reply-box">' . self::form_open( 'reply' ) . $pid_field;
			$h .= '<label class="lg-label" for="lg-reply-text">Write a reply</label><textarea class="lg-field" id="lg-reply-text" name="body" rows="3" placeholder="Share what\'s worked for you..."></textarea>';
			$h .= '<div class="lg-reply-tools">' . self::photo_picker();
			if ( $mine ) {
				$h .= '<label class="lg-meta lg-check"><input type="checkbox" name="notify" value="1"' . checked( ! get_user_meta( $uid, self::UNSUB_META, true ), true, false ) . '> Email me when someone replies to my post</label>';
			}
			$h .= '<button type="submit" class="lg-btn lg-right">Reply</button></div>';
			$h .= '</form></div>';
		} else {
			$h .= '<div class="lg-card lg-closed">' . self::icon( 'lock' ) . ' Replies are closed on this post.</div>';
		}
		return $h;
	}

	private static function styles() {
		return '<style>
.lg{max-width:880px;margin:0 auto;padding:0 20px;display:flex;flex-direction:column;gap:18px;font-family:Outfit,system-ui,sans-serif;color:#1F2A2A}
.lg a{text-decoration:none;color:inherit}
.lg-card{display:block;background:#fff;border:1px solid #E1E7E6;border-radius:16px;padding:22px 24px;box-shadow:0 1px 2px rgba(31,42,42,.04)}
.lg-row{display:flex;gap:10px;align-items:center;flex-wrap:wrap}
.lg-right{margin-left:auto}
.lg-bar{display:flex;align-items:center;justify-content:space-between;gap:16px}
.lg-eb{font-size:13px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:#2F676B}
.lg-meta{font-size:14px;color:#596161}
.lg-name{font-size:15px;font-weight:700}
.lg-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:44px;padding:0 22px;border-radius:999px;background:#EC9DB1;color:#1F2A2A!important;font:inherit;font-size:15px;font-weight:600;border:0;box-shadow:none;cursor:pointer}
.lg .lg-btn,.lg button.lg-btn{background:#EC9DB1!important;color:#1F2A2A!important;border:0!important;border-radius:999px!important;text-transform:none!important;letter-spacing:normal!important;box-shadow:none!important;font-family:Outfit,system-ui,sans-serif!important;font-weight:600!important;font-size:15px!important;min-height:44px!important;padding:0 22px!important;line-height:1!important}
.lg .lg-btn:hover,.lg .lg-btn:focus-visible{background:#E58CA3!important}
.lg button.lg-text-btn,.lg a.lg-text-btn{background:none!important;box-shadow:none!important;border:0!important}
.lg .lg-btn:hover,.lg .lg-btn:focus,.lg button.lg-btn:hover,.lg button.lg-btn:focus{background:#E58AA1!important;color:#1F2A2A!important}
.lg button.lg-own,.lg button.lg-own:hover,.lg button.lg-own:focus,.lg a.lg-own{background:none!important;color:#2F676B!important;border:0!important;box-shadow:none!important;text-transform:none!important;font-family:Outfit,system-ui,sans-serif!important;font-size:14px!important;font-weight:700!important;padding:8px 6px!important;min-height:0!important;line-height:1.2!important;text-decoration:none!important}
.lg button.lg-own:hover,.lg a.lg-own:hover{text-decoration:underline!important}
.lg-ghost{display:inline-flex;align-items:center;gap:7px;min-height:40px;padding:0 18px;border-radius:999px;background:#E6F0EE;color:#2F676B!important;font:inherit;font-size:15px;font-weight:700;border:0;cursor:pointer}
.lg-text-btn{font-size:16px;font-weight:600;color:#596161!important;padding:10px 14px}
.lg-own{background:none;border:0;font:inherit;font-size:14px;font-weight:700;color:#2F676B!important;padding:8px 6px;cursor:pointer}
.lg-inline{display:inline}
.lg-owns{display:flex;gap:4px;align-items:center}
.lg-pill{display:inline-flex;align-items:center;gap:6px;padding:4px 12px;border-radius:999px;font-size:13px;font-weight:700;white-space:nowrap}
.lg-pill-t{background:#E6F0EE;color:#2F676B}.lg-pill-y{background:#F8EDB6;color:#1F2A2A}.lg-pill-w{background:#FFFFFF;color:#2F676B}
.lg-av{width:38px;height:38px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;color:#1F2A2A;flex:none}
.lg-av.lg-big{width:44px;height:44px;font-size:15px}
.lg-av.c1{background:#F8D5DE}.lg-av.c2{background:#F8EDB6}.lg-av.c3{background:#CFE9E5}.lg-av.c4{background:#BAD2D4}.lg-av.is-host{background:#397E83;color:#fff}
.lg a.lg-pinned,.lg a.lg-pinned:hover{color:#1F2A2A!important}
.lg-pinned{background:#E3EFEE;border-color:#E3EFEE;color:#1F2A2A;padding:26px 28px;box-shadow:none;display:flex;flex-direction:column;gap:8px}
.lg-pinned-title{font-size:22px;font-weight:600;color:#2F676B;margin-top:4px}
.lg-pinned-body{font-size:17px;line-height:1.55;color:#1F2A2A}
.lg-post{display:flex;gap:22px;transition:box-shadow .15s,transform .15s}
.lg-post:hover{box-shadow:0 10px 28px rgba(31,42,42,.10);transform:translateY(-1px)}
.lg-post-main{flex:1;min-width:0;display:flex;flex-direction:column;gap:10px}
.lg-title{font-size:20px;font-weight:700;line-height:1.3}
.lg-excerpt{font-size:16px;line-height:1.55;color:#3A4646;overflow-wrap:anywhere}
.lg-thumb{position:relative;width:200px;height:150px;flex:none;border-radius:16px;overflow:hidden;background:#EFE7DA}
.lg-thumb img{width:100%;height:100%;object-fit:cover;display:block}
.lg-thumb span{position:absolute;right:8px;bottom:8px;background:rgba(31,42,42,.75);color:#fff;font-size:13px;font-weight:700;border-radius:999px;padding:3px 10px}
.lg-back{display:inline-flex;gap:6px;align-items:center;font-size:15px;font-weight:700;color:#2F676B!important;align-self:flex-start;padding:4px 0}
.lg-article{padding:30px 32px;display:flex;flex-direction:column;gap:14px}
.lg-h{margin:0;font-size:26px;font-weight:600;line-height:1.25;letter-spacing:-.3px;color:#1F2A2A}
.lg-body{font-size:17px;line-height:1.6;color:#3A4646;overflow-wrap:anywhere}
.lg-body p{margin:0 0 10px}.lg-body p:last-child{margin:0}
.lg-body a{color:#2F676B!important;text-decoration:underline!important;font-weight:600}
.lg-photos{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
.lg-photos.n1{grid-template-columns:1fr}
.lg-photos img{width:100%;height:100%;max-height:520px;object-fit:cover;border-radius:16px;display:block;background:#EFE7DA}
.lg-photos:not(.n1) img{aspect-ratio:4/3}
.lg-photos-sm{max-width:360px;margin-top:10px}
.lg-host{display:flex;gap:6px;align-items:center;flex-wrap:wrap;border-top:1px dashed #E1E7E6;padding-top:12px}
.lg-replies{padding:8px 32px}
.lg-replies-head{padding:16px 0 12px}
.lg-reply{display:flex;gap:14px;padding:18px 0;border-top:1px solid #F0EBE2;scroll-margin-top:120px}
.lg-reply-main{flex:1;min-width:0}
.lg-reply .lg-body{font-size:16px;margin-top:4px}
.lg-reply-box,.lg-compose{display:flex;flex-direction:column;gap:12px}
.lg-compose form,.lg-reply-box form,.lg-edit-reply{display:flex;flex-direction:column;gap:12px}
.lg-compose{padding:20px 22px;box-shadow:0 0 0 2px #EC9DB1,0 14px 34px rgba(31,42,42,.10)}
.lg-who{display:flex;gap:12px;align-items:center}
.lg-label{display:flex;flex-direction:column;gap:7px;font-size:14px;font-weight:700}
.lg-label .lg-meta{font-weight:500;margin-top:-5px}
.lg-field{font-weight:400!important;width:100%;box-sizing:border-box;border:1px solid #D5DEDD;border-radius:12px;padding:12px 14px;font:inherit;font-size:16px;color:#1F2A2A;background:#FFFFFF;resize:vertical}
.lg-field:focus{outline:none;border-color:#397E83;box-shadow:0 0 0 3px #E6F0EE}
.lg-hint{margin:0;font-size:13px;line-height:1.5}
.lg-actions{display:flex;align-items:center;justify-content:flex-end;gap:8px}
.lg-reply-tools{display:flex;align-items:center;gap:14px;flex-wrap:wrap}
.lg-check{display:flex;gap:8px;align-items:center}
.lg-check input{width:18px;height:18px;accent-color:#397E83}
.lg-file{align-self:flex-start;position:relative}
.lg-file input{position:absolute;inset:0;opacity:0;cursor:pointer;width:100%}
.lg-previews{display:flex;gap:10px;flex-wrap:wrap}
.lg-previews img,.lg-keep img{width:110px;height:84px;object-fit:cover;border-radius:12px;display:block}
.lg-keep{display:flex;gap:12px;flex-wrap:wrap}
.lg-keep-item{display:flex;flex-direction:column;gap:4px;font-size:13px;color:#596161}
.lg-notice{background:#F8EDB6;border-radius:14px;padding:12px 18px;font-weight:600}
.lg-empty,.lg-closed{color:#596161;display:flex;gap:8px;align-items:center}
.lg-dim{opacity:.45;pointer-events:none;display:flex;flex-direction:column;gap:18px}
.lg-pager{display:flex;justify-content:center;gap:12px}
@media (max-width:640px){
.lg{margin-top:20px;padding:0 14px;gap:14px}
.lg-bar{flex-direction:column;align-items:stretch}.lg-bar .lg-btn{width:100%}
.lg-card{padding:18px}.lg-pinned{padding:20px}.lg-pinned-title{font-size:20px}.lg-pinned-body{font-size:15px}
.lg-post{flex-direction:column;gap:10px}.lg-thumb{width:100%;height:170px;order:3}
.lg-title{font-size:18px}.lg-excerpt{font-size:15px}
.lg-article{padding:20px}.lg-h{font-size:22px}.lg-body{font-size:16px}
.lg-replies{padding:6px 18px}
.lg-compose{padding:16px}
.lg-actions{flex-direction:column-reverse;align-items:stretch}.lg-actions .lg-btn{width:100%}
.lg-reply-tools{flex-direction:column;align-items:stretch}.lg-reply-tools .lg-btn{width:100%;margin:0}
}
</style>';
	}

	private static function script() {
		return '<script>(function(){
document.querySelectorAll(".lg form[data-confirm]").forEach(function(f){f.addEventListener("submit",function(e){if(!window.confirm(f.getAttribute("data-confirm"))){e.preventDefault();}});});
document.querySelectorAll(".lg .lg-file input").forEach(function(inp){inp.addEventListener("change",function(){var max=parseInt(inp.getAttribute("data-max")||"4",10);var box=inp.closest("form").querySelector(".lg-previews");if(!box)return;box.innerHTML="";var files=Array.prototype.slice.call(inp.files||[]);if(files.length>max){alert("You can add up to "+max+" photo"+(max===1?"":"s")+" here.");inp.value="";return;}files.forEach(function(f){var i=document.createElement("img");i.alt="";i.src=URL.createObjectURL(f);box.appendChild(i);});});});
})();</script>';
	}

	/* ------------------------------------------------------------------ admin */

	public static function handle_admin() {
		if ( ! current_user_can( 'manage_options' ) ) { wp_die( 'Not allowed.' ); }
		check_admin_referer( 'mmtsm_lounge_admin' );
		$id = isset( $_POST['post_id'] ) ? absint( $_POST['post_id'] ) : 0;
		$do = isset( $_POST['do'] ) ? sanitize_key( wp_unslash( $_POST['do'] ) ) : '';
		if ( $id && get_post_type( $id ) === self::CPT ) {
			if ( 'delete' === $do ) { wp_delete_post( $id, true ); } else { self::toggle( $do, $id ); }
		}
		wp_safe_redirect( admin_url( 'admin.php?page=mmtsm_lounge&done=1' ) );
		exit;
	}

	private static function admin_button( $id, $do, $label, $confirm = '' ) {
		return '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" style="display:inline"' . ( $confirm ? ' onsubmit="return confirm(\'' . esc_js( $confirm ) . '\')"' : '' ) . '>'
			. '<input type="hidden" name="action" value="mmtsm_lounge_admin"><input type="hidden" name="do" value="' . esc_attr( $do ) . '"><input type="hidden" name="post_id" value="' . (int) $id . '">'
			. wp_nonce_field( 'mmtsm_lounge_admin', '_wpnonce', true, false )
			. '<button type="submit" class="button button-small">' . esc_html( $label ) . '</button></form> ';
	}

	public static function admin_page() {
		$counts = self::counts();
		$posts = get_posts( array( 'post_type' => self::CPT, 'post_status' => 'publish', 'numberposts' => 500, 'meta_key' => '_mmts_lg_activity', 'orderby' => 'meta_value_num', 'order' => 'DESC' ) );
		echo '<div class="wrap"><h1>Lounge</h1><div class="mc">';
		if ( ! empty( $_GET['done'] ) ) { echo '<div class="notice notice-success is-dismissible"><p>Done.</p></div>'; }
		echo '<p>' . (int) $counts['posts'] . ' posts and ' . (int) $counts['replies'] . ' replies. Members see the Lounge at <a href="' . esc_url( self::url() ) . '" target="_blank">' . esc_html( self::url() ) . '</a>. To delete a single reply, open the post on the site and use Delete next to the reply.</p>';
		echo '<table class="widefat striped"><thead><tr><th>Post</th><th>Started by</th><th>Replies</th><th>Last activity</th><th>Status</th><th>Actions</th></tr></thead><tbody>';
		if ( ! $posts ) { echo '<tr><td colspan="6">No posts yet.</td></tr>'; }
		foreach ( $posts as $p ) {
			$pinned = (bool) get_post_meta( $p->ID, '_mmts_lg_pinned', true );
			$open = self::replies_open( $p->ID );
			$status = array();
			if ( $pinned ) { $status[] = 'Pinned'; }
			$status[] = $open ? 'Replies open' : 'Replies closed';
			if ( self::photos_of( 'p', $p->ID ) ) { $status[] = 'Has photos'; }
			echo '<tr><td><a href="' . esc_url( self::url( array( 'lounge' => $p->ID ) ) ) . '" target="_blank"><strong>' . esc_html( self::title_of( $p ) ) . '</strong></a></td>'
				. '<td>' . esc_html( self::display_name( $p->post_author ) ) . '</td>'
				. '<td>' . (int) self::reply_count( $p->ID ) . '</td>'
				. '<td>' . esc_html( self::ago( (int) get_post_meta( $p->ID, '_mmts_lg_activity', true ) ) ) . '</td>'
				. '<td>' . esc_html( implode( ', ', $status ) ) . '</td><td>'
				. self::admin_button( $p->ID, 'pin', $pinned ? 'Unpin' : 'Pin' )
				. self::admin_button( $p->ID, 'close', $open ? 'Close replies' : 'Open replies' )
				. self::admin_button( $p->ID, 'delete', 'Delete', 'Delete this post, its replies and photos? This cannot be undone.' )
				. '</td></tr>';
		}
		echo '</tbody></table></div></div>';
	}
}
