<?php
/**
 * Plugin Name: Markers and Minions TPT Purchase Claim
 * Description: Lets teachers who bought on TPT bring those purchases into their markersandminions.com account. They enter their TPT order number and last name, the order is checked against the imported TPT sales reports, and the matching website products are added to their account for good (as a $0 order, so they show in My Downloads). Works logged out (name and email make a free account), syncs teachers to Kit with existing tags, and the first matched order adds a free Daily Spiral Review unit to her account for good. Admin page: WooCommerce > TPT Claims.
 * Version: 1.0.6
 * Author: Markers and Minions
 * Requires Plugins: woocommerce
 * Text Domain: mm-tpt-claim
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MMTC_VER', '1.0.6' );
define( 'MMTC_DIR', __DIR__ );
define( 'MMTC_SLUG', 'bring-your-purchases' );

require_once MMTC_DIR . '/includes/text.php';
require_once MMTC_DIR . '/includes/core.php';
require_once MMTC_DIR . '/includes/numbers.php';
require_once MMTC_DIR . '/includes/kit.php';
require_once MMTC_DIR . '/includes/page.php';
require_once MMTC_DIR . '/includes/admin.php';

register_activation_hook( __FILE__, 'mmtc_install' );
add_action( 'plugins_loaded', function () {
	if ( get_option( 'mmtc_db' ) !== MMTC_VER ) {
		mmtc_install();
	}
} );
