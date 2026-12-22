<?php
/**
 * Plugin Name: MM Polls
 * Description: Markers and Minions email polls. Each poll lives at /poll/<slug>/. A vote only counts when a real person presses "Send my answer" (a POST with a nonce), so school email link scanners that open every link never count. Polls are added and read under Polls in the admin menu.
 * Version: 1.2.0
 * Author: Markers and Minions
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MMPOLL_VERSION', '1.2.0' );
define( 'MMPOLL_DIR', plugin_dir_path( __FILE__ ) );
define( 'MMPOLL_URL', plugin_dir_url( __FILE__ ) );

require_once MMPOLL_DIR . 'includes/store.php';
require_once MMPOLL_DIR . 'includes/front.php';
require_once MMPOLL_DIR . 'includes/admin.php';
require_once MMPOLL_DIR . 'includes/rest.php';
require_once MMPOLL_DIR . 'includes/popup.php';

/** Creates the votes table and the /poll/ address. Runs on activation and after every update (deploys don't fire activation). */
function mmpoll_install() {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$t       = mmpoll_table();
	$charset = $wpdb->get_charset_collate();
	dbDelta(
		"CREATE TABLE {$t} (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		poll_id varchar(40) NOT NULL,
		voter varchar(80) NOT NULL,
		answer varchar(60) NOT NULL,
		comment text NULL,
		ip_hash varchar(64) NOT NULL DEFAULT '',
		source varchar(20) NOT NULL DEFAULT '',
		page varchar(255) NOT NULL DEFAULT '',
		created datetime NOT NULL,
		updated datetime NOT NULL,
		PRIMARY KEY  (id),
		UNIQUE KEY poll_voter (poll_id,voter),
		KEY poll_id (poll_id)
		) {$charset};"
	);
	mmpoll_add_rewrite();
	flush_rewrite_rules( false );
	update_option( 'mmpoll_db_version', MMPOLL_VERSION, false );
}
register_activation_hook( __FILE__, 'mmpoll_install' );

add_action( 'init', function () {
	mmpoll_add_rewrite();
	if ( get_option( 'mmpoll_db_version' ) !== MMPOLL_VERSION ) {
		mmpoll_install();
	}
} );

function mmpoll_add_rewrite() {
	add_rewrite_rule( '^poll/([a-z0-9-]+)/?$', 'index.php?mmpoll=$matches[1]', 'top' );
}

add_filter( 'query_vars', function ( $v ) {
	$v[] = 'mmpoll';
	return $v;
} );
