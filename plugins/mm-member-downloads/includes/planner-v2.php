<?php
/**
 * Markers and Minions Member Downloads: Weekly Planner (new version) loader.
 * The new planner used to run from WPCode snippets 47431, 47432 and 47433. Its code now lives in the
 * planner-v2-*.php files next to this one. If those snippets are ever switched back on, they run the
 * planner and these files stay out of the way, so the two never run at once.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'wp_loaded', function () {
	if ( function_exists( 'mm_pv2_on' ) ) return;
	require_once __DIR__ . '/planner-v2-css.php';
	require_once __DIR__ . '/planner-v2-js.php';
	require_once __DIR__ . '/planner-v2-core.php';
}, 0 );
