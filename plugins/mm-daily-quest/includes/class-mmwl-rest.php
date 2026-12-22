<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * REST API used by Daily Quest app. Namespace mmwl/v1.
 * Every route needs a logged in family with access (cookie + REST nonce).
 */
class MMWL_Rest {

	const NS = 'mmwl/v1';

	public static function init() {
		add_action( 'rest_api_init', array( __CLASS__, 'routes' ) );
	}

	public static function can() {
		if ( ! is_user_logged_in() ) {
			return new WP_Error( 'mmwl_login', 'Please log in.', array( 'status' => 401 ) );
		}
		if ( ! MMWL_Access::has_access() ) {
			return new WP_Error( 'mmwl_access', 'This account does not have Daily Quest yet.', array( 'status' => 403 ) );
		}
		return true;
	}

	public static function routes() {
		$p = array( __CLASS__, 'can' );
		register_rest_route( self::NS, '/consent', array( 'methods' => 'POST', 'callback' => array( __CLASS__, 'consent' ), 'permission_callback' => $p ) );
		register_rest_route( self::NS, '/pin', array( 'methods' => 'POST', 'callback' => array( __CLASS__, 'pin' ), 'permission_callback' => $p ) );
		register_rest_route(
			self::NS,
			'/children',
			array(
				array( 'methods' => 'GET', 'callback' => array( __CLASS__, 'list_children' ), 'permission_callback' => $p ),
				array( 'methods' => 'POST', 'callback' => array( __CLASS__, 'add_child' ), 'permission_callback' => $p ),
			)
		);
		register_rest_route( self::NS, '/children/(?P<cid>c\d+)', array( 'methods' => 'DELETE', 'callback' => array( __CLASS__, 'delete_child' ), 'permission_callback' => $p ) );
		register_rest_route(
			self::NS,
			'/children/(?P<cid>c\d+)/state',
			array(
				array( 'methods' => 'GET', 'callback' => array( __CLASS__, 'get_state' ), 'permission_callback' => $p ),
				array( 'methods' => 'POST', 'callback' => array( __CLASS__, 'save_state' ), 'permission_callback' => $p ),
			)
		);
		register_rest_route(
			self::NS,
			'/children/(?P<cid>c\d+)/portfolio',
			array(
				array( 'methods' => 'GET', 'callback' => array( __CLASS__, 'pf_list' ), 'permission_callback' => $p ),
				array( 'methods' => 'POST', 'callback' => array( __CLASS__, 'pf_save' ), 'permission_callback' => $p ),
				array( 'methods' => 'DELETE', 'callback' => array( __CLASS__, 'pf_delete' ), 'permission_callback' => $p ),
			)
		);
		register_rest_route( self::NS, '/photo', array( 'methods' => 'GET', 'callback' => array( __CLASS__, 'photo' ), 'permission_callback' => $p ) );
		register_rest_route( self::NS, '/generate', array( 'methods' => 'POST', 'callback' => array( __CLASS__, 'claude' ), 'permission_callback' => $p ) );
	}

	private static function uid() {
		return get_current_user_id();
	}

	private static function need_pin( WP_REST_Request $r ) {
		if ( ! MMWL_Access::check_pin( self::uid(), (string) $r->get_param( 'pin' ) ) ) {
			return new WP_Error( 'mmwl_pin', 'That grown-up PIN is not right.', array( 'status' => 403 ) );
		}
		return true;
	}

	public static function consent( WP_REST_Request $r ) {
		$pin = preg_replace( '/\D/', '', (string) $r->get_param( 'pin' ) );
		if ( ! $r->get_param( 'agree' ) ) {
			return new WP_Error( 'mmwl_agree', 'Please check the box to agree.', array( 'status' => 400 ) );
		}
		if ( strlen( $pin ) < 4 || strlen( $pin ) > 8 ) {
			return new WP_Error( 'mmwl_pin', 'Choose a grown-up PIN of 4 to 8 numbers.', array( 'status' => 400 ) );
		}
		$uid = self::uid();
		if ( MMWL_Access::has_pin( $uid ) && ! MMWL_Access::check_pin( $uid, (string) $r->get_param( 'oldpin' ) ) && MMWL_Access::has_consent( $uid ) ) {
			return new WP_Error( 'mmwl_pin', 'Enter your current PIN to change it.', array( 'status' => 403 ) );
		}
		update_user_meta(
			$uid,
			'mmwl_consent',
			array(
				'time'    => time(),
				'notice'  => MMWL_NOTICE_VERSION,
				'ip_hash' => wp_hash( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '' ),
			)
		);
		update_user_meta( $uid, 'mmwl_pin', wp_hash_password( $pin ) );
		return array( 'ok' => true );
	}

	public static function pin( WP_REST_Request $r ) {
		$ok = self::need_pin( $r );
		if ( is_wp_error( $ok ) ) {
			usleep( 400000 );
			return $ok;
		}
		return array( 'ok' => true );
	}

	public static function list_children() {
		return array( 'children' => MMWL_Store::children( self::uid() ) );
	}

	public static function add_child( WP_REST_Request $r ) {
		$uid = self::uid();
		if ( ! MMWL_Access::has_consent( $uid ) ) {
			return new WP_Error( 'mmwl_consent', 'A grown-up needs to agree to the privacy notice first.', array( 'status' => 403 ) );
		}
		$ok = self::need_pin( $r );
		if ( is_wp_error( $ok ) ) {
			return $ok;
		}
		if ( MMWL_Store::count_children( $uid ) >= (int) MMWL_Settings::get( 'max_children' ) ) {
			return new WP_Error( 'mmwl_max', 'This family already has the most children allowed.', array( 'status' => 400 ) );
		}
		$child = MMWL_Store::create_child( $uid, (int) $r->get_param( 'grade' ) );
		return array( 'child' => $child, 'children' => MMWL_Store::children( $uid ) );
	}

	public static function delete_child( WP_REST_Request $r ) {
		$ok = self::need_pin( $r );
		if ( is_wp_error( $ok ) ) {
			return $ok;
		}
		$num = MMWL_Store::own_child_id( self::uid(), $r['cid'] );
		if ( ! $num ) {
			return new WP_Error( 'mmwl_missing', 'Child not found', array( 'status' => 404 ) );
		}
		MMWL_Store::delete_child( $num );
		return array( 'ok' => true, 'children' => MMWL_Store::children( self::uid() ) );
	}

	public static function get_state( WP_REST_Request $r ) {
		$num = MMWL_Store::own_child_id( self::uid(), $r['cid'] );
		if ( ! $num ) {
			return new WP_Error( 'mmwl_missing', 'Child not found', array( 'status' => 404 ) );
		}
		$s = MMWL_Store::get_state( $num );
		return array( 'state' => $s['state'], 'version' => $s['version'] );
	}

	public static function save_state( WP_REST_Request $r ) {
		$num = MMWL_Store::own_child_id( self::uid(), $r['cid'] );
		if ( ! $num ) {
			return new WP_Error( 'mmwl_missing', 'Child not found', array( 'status' => 404 ) );
		}
		$sets = $r->get_param( 'sets' );
		$dels = $r->get_param( 'dels' );
		$v    = MMWL_Store::merge_state( $num, is_array( $sets ) ? $sets : array(), is_array( $dels ) ? $dels : array() );
		if ( is_wp_error( $v ) ) {
			return $v;
		}
		return array( 'version' => $v, 'announce' => MMWL_Admin::announce_id() );
	}

	/** One family friendly stock photo for a short search phrase, cached for 30 days. */
	private static function pf_args( WP_REST_Request $r ) {
		if ( ! MMWL_Access::has_portfolio( self::uid() ) ) {
			return new WP_Error( 'mmwl_no_portfolio', 'The homeschool portfolio is an add-on.', array( 'status' => 403 ) );
		}
		$num = MMWL_Store::own_child_id( self::uid(), $r['cid'] );
		if ( ! $num ) {
			return new WP_Error( 'mmwl_missing', 'Child not found', array( 'status' => 404 ) );
		}
		$col = (string) $r->get_param( 'col' );
		if ( ! in_array( $col, MMWL_Store::PF_COLS, true ) ) {
			return new WP_Error( 'mmwl_col', 'Unknown list', array( 'status' => 400 ) );
		}
		$id = substr( preg_replace( '/[^A-Za-z0-9_\-]/', '', (string) $r->get_param( 'id' ) ), 0, 64 );
		return array( $num, $col, $id );
	}

	public static function pf_list( WP_REST_Request $r ) {
		$a = self::pf_args( $r );
		if ( is_wp_error( $a ) ) {
			return $a;
		}
		return array( 'docs' => MMWL_Store::pf_list( $a[0], $a[1] ) );
	}

	public static function pf_save( WP_REST_Request $r ) {
		$a = self::pf_args( $r );
		if ( is_wp_error( $a ) ) {
			return $a;
		}
		$data = $r->get_param( 'data' );
		if ( '' === $a[2] || ! is_array( $data ) ) {
			return new WP_Error( 'mmwl_bad', 'Bad entry', array( 'status' => 400 ) );
		}
		unset( $data['_id'] );
		if ( strlen( wp_json_encode( $data ) ) > 20000 ) {
			return new WP_Error( 'mmwl_long', 'Entry too long', array( 'status' => 400 ) );
		}
		$ok = MMWL_Store::pf_save( $a[0], $a[1], $a[2], $data, (bool) $r->get_param( 'merge' ) );
		if ( is_wp_error( $ok ) ) {
			return $ok;
		}
		return array( 'ok' => (bool) $ok, 'id' => $a[2] );
	}

	public static function pf_delete( WP_REST_Request $r ) {
		$a = self::pf_args( $r );
		if ( is_wp_error( $a ) ) {
			return $a;
		}
		return array( 'ok' => MMWL_Store::pf_delete( $a[0], $a[1], $a[2] ) );
	}

	public static function photo( WP_REST_Request $r ) {
		$q = trim( preg_replace( '/[^\p{L}\p{N} \-\']+/u', ' ', (string) $r->get_param( 'q' ) ) );
		$q = mb_substr( preg_replace( '/\s+/', ' ', $q ), 0, 80 );
		if ( '' === $q ) {
			return array( 'src' => '' );
		}
		$ck     = 'mmwl_wp_' . md5( strtolower( $q ) );
		$cached = get_transient( $ck );
		if ( is_array( $cached ) ) {
			return $cached;
		}
		// Free pictures from Wikipedia: the lead picture of the best matching article. No key needed.
		$url = add_query_arg(
			array(
				'action' => 'query', 'format' => 'json', 'formatversion' => 2,
				'generator' => 'search', 'gsrsearch' => $q, 'gsrlimit' => 3, 'gsrnamespace' => 0,
				'prop' => 'pageimages', 'piprop' => 'thumbnail|name', 'pithumbsize' => 900, 'pilicense' => 'free',
			),
			'https://en.wikipedia.org/w/api.php'
		);
		$res = wp_remote_get( $url, array( 'timeout' => 10, 'headers' => array( 'User-Agent' => 'DailyQuest/1.0 (' . home_url() . ')' ) ) );
		$out = array( 'src' => '' );
		if ( ! is_wp_error( $res ) && 200 === (int) wp_remote_retrieve_response_code( $res ) ) {
			$data  = json_decode( wp_remote_retrieve_body( $res ), true );
			$pages = isset( $data['query']['pages'] ) ? $data['query']['pages'] : array();
			usort( $pages, function ( $a, $b ) { return ( isset( $a['index'] ) ? $a['index'] : 99 ) - ( isset( $b['index'] ) ? $b['index'] : 99 ); } );
			foreach ( $pages as $pg ) {
				if ( empty( $pg['thumbnail']['source'] ) || empty( $pg['pageimage'] ) ) {
					continue;
				}
				$out = array(
					'src'    => esc_url_raw( $pg['thumbnail']['source'] ),
					'credit' => 'Wikipedia',
					'link'   => esc_url_raw( 'https://commons.wikimedia.org/wiki/File:' . rawurlencode( $pg['pageimage'] ) ),
				);
				break;
			}
			set_transient( $ck, $out, 30 * DAY_IN_SECONDS );
		}
		return $out;
	}

	public static function claude( WP_REST_Request $r ) {
		$uid    = self::uid();
		$prompt = (string) $r->get_param( 'prompt' );
		$tier   = 'quick' === $r->get_param( 'tier' ) ? 'quick' : 'main';
		$kind   = 'text' === $r->get_param( 'kind' ) ? 'text' : 'json';
		if ( '' === trim( $prompt ) ) {
			return new WP_Error( 'mmwl_empty', 'Empty request', array( 'status' => 400 ) );
		}
		if ( strlen( $prompt ) > 90000 ) {
			return new WP_Error( 'mmwl_long', 'Request too long', array( 'status' => 400 ) );
		}
		if ( ! user_can( $uid, 'manage_woocommerce' ) && MMWL_Store::usage_today( $uid ) >= (int) MMWL_Settings::get( 'daily_calls' ) ) {
			return new WP_Error( 'daily_limit', 'That is all Daily Quest can do today. Come back tomorrow!', array( 'status' => 429 ) );
		}
		$res = MMWL_Claude::call( $prompt, $tier, (int) $r->get_param( 'max_tokens' ) );
		if ( is_wp_error( $res ) ) {
			return $res;
		}
		MMWL_Store::log_usage( $uid, $tier, $res['in'], $res['out'] );
		if ( 'text' === $kind ) {
			return array( 'text' => $res['text'] );
		}
		$json = MMWL_Claude::extract_json( $res['text'] );
		if ( null === $json ) {
			return new WP_Error( 'invalid_json', 'Daily Quest got back something it could not read.', array( 'status' => 502 ) );
		}
		return array( 'json' => $json );
	}
}
