<?php
/**
 * Plugin Name: The Thinking Space Tools
 * Description: Everything for Thinking Space members in one plugin: the Pacing Planner (/pacing-planner/), the Unit Planner and the Anchor Chart Builder (/thinking-partners/). One sign in, checked daily against your Circle members. Settings: Settings > Pacing Planner, Settings > Thinking Partners, Settings > Thinking Partner Chats.
 * Version: 3.2.0
 * Author: Markers and Minions
 */
defined( 'ABSPATH' ) || exit;

/* the old separate plugins must be turned off first, or the two copies would clash */
if ( defined( 'MMPP_DIR' ) || defined( 'MMTP_DIR' ) ) {
	add_action( 'admin_notices', function () {
		echo '<div class="notice notice-error"><p><b>The Thinking Space Tools:</b> please deactivate and delete the old "Markers and Minions Pacing Planner" and "Markers and Minions Thinking Partners" plugins. This plugin replaces both, and your settings carry over.</p></div>';
	} );
	return;
}
define( 'MMTS_VERSION', '3.2.0' );
/* 3.1.0: the unit lesson files are kept as .php files that stop at once when opened in a browser, so they cannot be downloaded. This reads one. */
function mmts_data( $file ) {
	if ( ! file_exists( $file ) ) return array();
	$s = (string) file_get_contents( $file );
	if ( 0 === strpos( $s, '<?php' ) ) { $p = strpos( $s, '?>' ); if ( false !== $p ) $s = substr( $s, $p + 2 ); }
	$j = json_decode( $s, true );
	return is_array( $j ) ? $j : array();
}
require_once __DIR__ . '/pacing/pacing.php';
require_once __DIR__ . '/partners/partners.php';

function mmts_setup() {
	add_rewrite_rule( '^' . MMPP_SLUG . '/?$', 'index.php?mmpp=1', 'top' );
	add_rewrite_rule( '^' . MMTP_SLUG . '/?$', 'index.php?mmtp=1', 'top' );
	flush_rewrite_rules();
	if ( ! wp_next_scheduled( 'mmpp_daily_sync' ) ) wp_schedule_event( time() + 300, 'daily', 'mmpp_daily_sync' );
	update_option( 'mmts_setup', MMTS_VERSION );
}
register_activation_hook( __FILE__, 'mmts_setup' );
register_deactivation_hook( __FILE__, function () { flush_rewrite_rules(); wp_clear_scheduled_hook( 'mmpp_daily_sync' ); delete_option( 'mmts_setup' ); } );
/* safety net: if the addresses or the daily Circle check ever go missing, put them back */
add_action( 'init', function () {
	if ( get_option( 'mmts_setup' ) !== MMTS_VERSION ) { mmts_setup(); return; }
	if ( ! wp_next_scheduled( 'mmpp_daily_sync' ) ) wp_schedule_event( time() + 300, 'daily', 'mmpp_daily_sync' );
}, 99 );
