<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Database storage for children and Claude usage.
 *
 * Children have no real names: each gets a random username. Each child's whole
 * app state is one JSON document, saved by merging changed paths so two open
 * devices never wipe each other's progress.
 */
class MMWL_Store {

	public static function t_children() {
		global $wpdb;
		return $wpdb->prefix . 'mmwl_children';
	}

	public static function t_usage() {
		global $wpdb;
		return $wpdb->prefix . 'mmwl_usage';
	}

	public static function t_portfolio() {
		global $wpdb;
		return $wpdb->prefix . 'mmwl_portfolio';
	}

	public static function install() {
		global $wpdb;
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		$charset = $wpdb->get_charset_collate();
		$c       = self::t_children();
		$u       = self::t_usage();
		dbDelta(
			"CREATE TABLE $c (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			parent_id bigint(20) unsigned NOT NULL,
			username varchar(40) NOT NULL,
			grade tinyint(3) unsigned NOT NULL DEFAULT 3,
			color varchar(12) NOT NULL DEFAULT '',
			state longtext NULL,
			version int(10) unsigned NOT NULL DEFAULT 0,
			created_at datetime NOT NULL,
			updated_at datetime NOT NULL,
			PRIMARY KEY  (id),
			KEY parent_id (parent_id),
			UNIQUE KEY username (username)
			) $charset;"
		);
		dbDelta(
			"CREATE TABLE $u (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			parent_id bigint(20) unsigned NOT NULL,
			day date NOT NULL,
			calls int(10) unsigned NOT NULL DEFAULT 0,
			main_in bigint(20) unsigned NOT NULL DEFAULT 0,
			main_out bigint(20) unsigned NOT NULL DEFAULT 0,
			quick_in bigint(20) unsigned NOT NULL DEFAULT 0,
			quick_out bigint(20) unsigned NOT NULL DEFAULT 0,
			PRIMARY KEY  (id),
			UNIQUE KEY parent_day (parent_id,day)
			) $charset;"
		);
		$pf = self::t_portfolio();
		dbDelta(
			"CREATE TABLE $pf (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			child_id bigint(20) unsigned NOT NULL,
			col varchar(20) NOT NULL,
			doc_id varchar(64) NOT NULL,
			data longtext NULL,
			created_at datetime NOT NULL,
			PRIMARY KEY  (id),
			UNIQUE KEY child_doc (child_id,col,doc_id),
			KEY child_col (child_id,col)
			) $charset;"
		);
		update_option( 'mmwl_db_version', MMWL_DB_VERSION, false );
	}

	/* ---------- children ---------- */

	public static function children( $parent_id ) {
		global $wpdb;
		$rows = $wpdb->get_results(
			$wpdb->prepare( 'SELECT id, username, grade, color, version, updated_at FROM ' . self::t_children() . ' WHERE parent_id = %d ORDER BY id ASC', $parent_id ),
			ARRAY_A
		);
		return array_map( array( __CLASS__, 'public_child' ), $rows ? $rows : array() );
	}

	public static function public_child( $row ) {
		return array(
			'id'       => 'c' . (int) $row['id'],
			'username' => $row['username'],
			'grade'    => (int) $row['grade'],
			'color'    => $row['color'],
		);
	}

	/** Returns the numeric id for "c123" only if it belongs to this parent. */
	public static function own_child_id( $parent_id, $cid ) {
		global $wpdb;
		$num = absint( preg_replace( '/^c/', '', (string) $cid ) );
		if ( ! $num ) {
			return 0;
		}
		$owner = $wpdb->get_var( $wpdb->prepare( 'SELECT parent_id FROM ' . self::t_children() . ' WHERE id = %d', $num ) );
		return ( (int) $owner === (int) $parent_id ) ? $num : 0;
	}

	public static function count_children( $parent_id ) {
		global $wpdb;
		return (int) $wpdb->get_var( $wpdb->prepare( 'SELECT COUNT(*) FROM ' . self::t_children() . ' WHERE parent_id = %d', $parent_id ) );
	}

	public static function random_username() {
		$adj  = array( 'Brave', 'Clever', 'Sunny', 'Swift', 'Bright', 'Jolly', 'Mighty', 'Lucky', 'Cosmic', 'Happy', 'Zippy', 'Daring', 'Witty', 'Bold', 'Sparkly', 'Merry', 'Plucky', 'Starry', 'Breezy', 'Nimble' );
		$noun = array( 'Otter', 'Falcon', 'Panda', 'Comet', 'Maple', 'Pebble', 'Fox', 'Koala', 'Rocket', 'Dolphin', 'Owl', 'Tiger', 'Puffin', 'Badger', 'Cactus', 'Meteor', 'Lynx', 'Turtle', 'Wren', 'Bison' );
		global $wpdb;
		for ( $i = 0; $i < 30; $i++ ) {
			$name = $adj[ wp_rand( 0, count( $adj ) - 1 ) ] . $noun[ wp_rand( 0, count( $noun ) - 1 ) ] . wp_rand( 10, 99 );
			$hit  = $wpdb->get_var( $wpdb->prepare( 'SELECT id FROM ' . self::t_children() . ' WHERE username = %s', $name ) );
			if ( ! $hit ) {
				return $name;
			}
		}
		return 'Learner' . wp_rand( 1000, 999999 );
	}

	public static function create_child( $parent_id, $grade ) {
		global $wpdb;
		$colors = array( 'green', 'pink', 'blue', 'orange', 'purple', 'teal' );
		$used   = wp_list_pluck( self::children( $parent_id ), 'color' );
		$color  = $colors[0];
		foreach ( $colors as $c ) {
			if ( ! in_array( $c, $used, true ) ) {
				$color = $c;
				break;
			}
		}
		$now = current_time( 'mysql', true );
		$wpdb->insert(
			self::t_children(),
			array(
				'parent_id'  => $parent_id,
				'username'   => self::random_username(),
				'grade'      => max( 1, min( 8, (int) $grade ) ),
				'color'      => $color,
				'state'      => '',
				'version'    => 0,
				'created_at' => $now,
				'updated_at' => $now,
			)
		);
		$id = (int) $wpdb->insert_id;
		$row = $wpdb->get_row( $wpdb->prepare( 'SELECT id, username, grade, color FROM ' . self::t_children() . ' WHERE id = %d', $id ), ARRAY_A );
		return $row ? self::public_child( $row ) : null;
	}

	public static function delete_child( $num ) {
		global $wpdb;
		$wpdb->delete( self::t_portfolio(), array( 'child_id' => (int) $num ) );
		return (bool) $wpdb->delete( self::t_children(), array( 'id' => (int) $num ) );
	}

	public static function delete_family( $parent_id ) {
		global $wpdb;
		$ids = $wpdb->get_col( $wpdb->prepare( 'SELECT id FROM ' . self::t_children() . ' WHERE parent_id = %d', $parent_id ) );
		foreach ( $ids as $cid ) {
			$wpdb->delete( self::t_portfolio(), array( 'child_id' => (int) $cid ) );
		}
		$wpdb->delete( self::t_children(), array( 'parent_id' => (int) $parent_id ) );
		$wpdb->delete( self::t_usage(), array( 'parent_id' => (int) $parent_id ) );
		delete_user_meta( $parent_id, 'mmwl_consent' );
		delete_user_meta( $parent_id, 'mmwl_pin' );
	}

	public static function get_state( $num ) {
		global $wpdb;
		$row = $wpdb->get_row( $wpdb->prepare( 'SELECT state, version, grade FROM ' . self::t_children() . ' WHERE id = %d', $num ), ARRAY_A );
		if ( ! $row ) {
			return null;
		}
		$state = $row['state'] ? json_decode( $row['state'], true ) : null;
		return array(
			'state'   => is_array( $state ) ? $state : null,
			'version' => (int) $row['version'],
		);
	}

	/**
	 * Apply a list of [path[], value] sets and path[] deletes onto the stored state.
	 * Uses an optimistic version check and retries, so concurrent saves merge.
	 */
	public static function merge_state( $num, $sets, $dels ) {
		global $wpdb;
		for ( $try = 0; $try < 6; $try++ ) {
			$cur = self::get_state( $num );
			if ( ! $cur ) {
				return new WP_Error( 'mmwl_missing', 'Child not found', array( 'status' => 404 ) );
			}
			$state = is_array( $cur['state'] ) ? $cur['state'] : array();
			foreach ( (array) $dels as $path ) {
				self::del_path( $state, (array) $path );
			}
			foreach ( (array) $sets as $pair ) {
				if ( ! is_array( $pair ) || count( $pair ) !== 2 ) {
					continue;
				}
				self::set_path( $state, (array) $pair[0], $pair[1] );
			}
			$json = wp_json_encode( $state );
			if ( strlen( $json ) > 4 * 1024 * 1024 ) {
				return new WP_Error( 'mmwl_too_big', 'Saved data is too large', array( 'status' => 413 ) );
			}
			$data = array(
				'state'      => $json,
				'version'    => $cur['version'] + 1,
				'updated_at' => current_time( 'mysql', true ),
			);
			if ( isset( $state['grade'] ) && is_numeric( $state['grade'] ) ) {
				$data['grade'] = max( 1, min( 8, (int) $state['grade'] ) );
			}
			$updated = $wpdb->update( self::t_children(), $data, array( 'id' => $num, 'version' => $cur['version'] ) );
			if ( $updated ) {
				return $cur['version'] + 1;
			}
			usleep( 80000 );
		}
		return new WP_Error( 'mmwl_busy', 'Could not save, please try again', array( 'status' => 409 ) );
	}

	private static function set_path( &$arr, $path, $value ) {
		if ( ! $path ) {
			if ( is_array( $value ) ) {
				$arr = $value;
			}
			return;
		}
		$ref = &$arr;
		$last = array_pop( $path );
		foreach ( $path as $seg ) {
			$seg = (string) $seg;
			if ( ! isset( $ref[ $seg ] ) || ! is_array( $ref[ $seg ] ) ) {
				$ref[ $seg ] = array();
			}
			$ref = &$ref[ $seg ];
		}
		$ref[ (string) $last ] = $value;
	}

	private static function del_path( &$arr, $path ) {
		if ( ! $path ) {
			return;
		}
		$ref  = &$arr;
		$last = array_pop( $path );
		foreach ( $path as $seg ) {
			$seg = (string) $seg;
			if ( ! isset( $ref[ $seg ] ) || ! is_array( $ref[ $seg ] ) ) {
				return;
			}
			$ref = &$ref[ $seg ];
		}
		unset( $ref[ (string) $last ] );
	}

	/* ---------- usage ---------- */

	public static function usage_today( $parent_id ) {
		global $wpdb;
		return (int) $wpdb->get_var( $wpdb->prepare( 'SELECT calls FROM ' . self::t_usage() . ' WHERE parent_id = %d AND day = %s', $parent_id, current_time( 'Y-m-d' ) ) );
	}

	public static function log_usage( $parent_id, $tier, $in, $out ) {
		global $wpdb;
		$t   = self::t_usage();
		$day = current_time( 'Y-m-d' );
		$ci  = 'quick' === $tier ? 'quick_in' : 'main_in';
		$co  = 'quick' === $tier ? 'quick_out' : 'main_out';
		$wpdb->query(
			$wpdb->prepare(
				"INSERT INTO $t (parent_id, day, calls, $ci, $co) VALUES (%d, %s, 1, %d, %d) ON DUPLICATE KEY UPDATE calls = calls + 1, $ci = $ci + VALUES($ci), $co = $co + VALUES($co)",
				$parent_id,
				$day,
				(int) $in,
				(int) $out
			)
		);
	}

	public static function usage_report( $days = 30 ) {
		global $wpdb;
		$t     = self::t_usage();
		$since = gmdate( 'Y-m-d', time() - $days * DAY_IN_SECONDS );
		return $wpdb->get_results(
			$wpdb->prepare( "SELECT parent_id, SUM(calls) calls, SUM(main_in) main_in, SUM(main_out) main_out, SUM(quick_in) quick_in, SUM(quick_out) quick_out FROM $t WHERE day >= %s GROUP BY parent_id ORDER BY calls DESC", $since ),
			ARRAY_A
		);
	}

	/* ---------- retention ---------- */

	public static function cleanup() {
		global $wpdb;
		$days = max( 30, (int) MMWL_Settings::get( 'retention_days' ) );
		$cut  = gmdate( 'Y-m-d H:i:s', time() - $days * DAY_IN_SECONDS );
		$wpdb->query( $wpdb->prepare( 'DELETE FROM ' . self::t_children() . ' WHERE updated_at < %s', $cut ) );
		$wpdb->query( $wpdb->prepare( 'DELETE FROM ' . self::t_usage() . ' WHERE day < %s', gmdate( 'Y-m-d', time() - 400 * DAY_IN_SECONDS ) ) );
		$wpdb->query( 'DELETE p FROM ' . self::t_portfolio() . ' p LEFT JOIN ' . self::t_children() . ' c ON c.id = p.child_id WHERE c.id IS NULL' );
	}

	/* ---------- portfolio (log, work samples, checkpoints) ---------- */

	const PF_COLS = array( 'log', 'samples', 'checkpoints' );

	public static function pf_list( $num, $col ) {
		global $wpdb;
		$rows = $wpdb->get_results( $wpdb->prepare( 'SELECT doc_id, data FROM ' . self::t_portfolio() . ' WHERE child_id = %d AND col = %s ORDER BY id DESC LIMIT 3000', $num, $col ), ARRAY_A );
		$out  = array();
		foreach ( $rows as $r ) {
			$d = json_decode( (string) $r['data'], true );
			if ( is_array( $d ) ) {
				$d['_id'] = $r['doc_id'];
				$out[]    = $d;
			}
		}
		return $out;
	}

	public static function pf_save( $num, $col, $doc_id, $data, $merge ) {
		global $wpdb;
		$t   = self::t_portfolio();
		$cur = $wpdb->get_var( $wpdb->prepare( "SELECT data FROM $t WHERE child_id = %d AND col = %s AND doc_id = %s", $num, $col, $doc_id ) );
		if ( null !== $cur ) {
			$old  = json_decode( (string) $cur, true );
			$data = ( $merge && is_array( $old ) ) ? array_merge( $old, $data ) : $data;
			return false !== $wpdb->update( $t, array( 'data' => wp_json_encode( $data ) ), array( 'child_id' => $num, 'col' => $col, 'doc_id' => $doc_id ) );
		}
		if ( $merge ) {
			return false;
		}
		$count = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM $t WHERE child_id = %d", $num ) );
		if ( $count >= 6000 ) {
			return new WP_Error( 'mmwl_full', 'This portfolio is full.', array( 'status' => 400 ) );
		}
		return (bool) $wpdb->insert( $t, array( 'child_id' => $num, 'col' => $col, 'doc_id' => $doc_id, 'data' => wp_json_encode( $data ), 'created_at' => current_time( 'mysql', true ) ) );
	}

	public static function pf_delete( $num, $col, $doc_id ) {
		global $wpdb;
		return (bool) $wpdb->delete( self::t_portfolio(), array( 'child_id' => $num, 'col' => $col, 'doc_id' => $doc_id ) );
	}
}
