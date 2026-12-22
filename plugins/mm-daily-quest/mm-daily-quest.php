<?php
/**
 * Plugin Name: Markers and Minions Daily Quest
 * Description: Daily Quest. A daily adaptive English language arts practice game for homeschool kids, with a parent dashboard. Lives at /daily-quest/ and uses WooCommerce logins.
 * Version: 1.7.2
 * Author: Markers and Minions
 * Requires PHP: 7.4
 * Text Domain: mm-daily-quest
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MMWL_VERSION', '1.7.2' );
define( 'MMWL_DB_VERSION', '2' );
define( 'MMWL_FILE', __FILE__ );
define( 'MMWL_DIR', plugin_dir_path( __FILE__ ) );
define( 'MMWL_URL', plugin_dir_url( __FILE__ ) );
define( 'MMWL_NOTICE_VERSION', '2026-12-11' );

require_once MMWL_DIR . 'includes/class-mmwl-settings.php';
require_once MMWL_DIR . 'includes/class-mmwl-store.php';
require_once MMWL_DIR . 'includes/class-mmwl-access.php';
require_once MMWL_DIR . 'includes/class-mmwl-claude.php';
require_once MMWL_DIR . 'includes/class-mmwl-rest.php';
require_once MMWL_DIR . 'includes/class-mmwl-app.php';
require_once MMWL_DIR . 'includes/class-mmwl-admin.php';
require_once MMWL_DIR . 'includes/class-mmwl-receipt.php';
require_once MMWL_DIR . 'includes/class-mmwl-welcome.php';
require_once MMWL_DIR . 'includes/class-mmwl-voice.php';

register_activation_hook( __FILE__, 'mmwl_activate' );
register_deactivation_hook( __FILE__, 'mmwl_deactivate' );

function mmwl_activate() {
	MMWL_Store::install();
	MMWL_App::add_rewrite();
	flush_rewrite_rules();
	if ( ! wp_next_scheduled( 'mmwl_daily_cleanup' ) ) {
		wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'mmwl_daily_cleanup' );
	}
}

function mmwl_deactivate() {
	wp_clear_scheduled_hook( 'mmwl_daily_cleanup' );
	flush_rewrite_rules();
}

add_action( 'plugins_loaded', function () {
	if ( get_option( 'mmwl_db_version' ) !== MMWL_DB_VERSION ) {
		MMWL_Store::install();
	}
	MMWL_App::init();
	MMWL_Rest::init();
	MMWL_Admin::init();
	MMWL_Receipt::init();
	MMWL_Welcome::init();
	MMWL_Voice::init();
} );

// Retention: remove children nobody has opened for the retention period, and data of deleted accounts.
add_action( 'mmwl_daily_cleanup', array( 'MMWL_Store', 'cleanup' ) );
add_action( 'delete_user', array( 'MMWL_Store', 'delete_family' ) );
