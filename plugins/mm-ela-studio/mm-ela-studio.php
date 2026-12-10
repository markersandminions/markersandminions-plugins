<?php
/**
 * Plugin Name: ELA Studio (Markers and Minions)
 * Description: Homeschool ELA app: parent dashboard, kid logins, daily lessons, portfolio and evaluation packet. Preview build.
 * Version: 0.1.0
 * Author: Markers and Minions
 * Requires PHP: 7.4
 * Text Domain: mm-ela-studio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MMES_VERSION', '0.1.0' );
define( 'MMES_FILE', __FILE__ );
define( 'MMES_DIR', plugin_dir_path( __FILE__ ) );
define( 'MMES_URL', plugin_dir_url( __FILE__ ) );
define( 'MMES_SLUG', 'ela-studio' );

require_once MMES_DIR . 'includes/core.php';
require_once MMES_DIR . 'includes/ai.php';
require_once MMES_DIR . 'includes/rest.php';
require_once MMES_DIR . 'includes/buddy.php';
require_once MMES_DIR . 'includes/admin.php';

register_activation_hook( __FILE__, 'mmes_activate' );
register_deactivation_hook( __FILE__, 'mmes_deactivate' );
