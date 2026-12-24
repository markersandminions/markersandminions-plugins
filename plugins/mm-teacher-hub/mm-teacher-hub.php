<?php
/**
 * Plugin Name: MM Teacher Hub
 * Description: The MM Teacher Hub, one illustrated room for every Markers and Minions teacher tool, plus a "My Tools" tab in My Account. Hidden from everyone but admins until "Go live" is ticked under WooCommerce > MM Teacher Hub.
 * Version: 0.2.1
 * Author: Markers and Minions
 * Requires Plugins: woocommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MMTH_VERSION', '0.2.1' );
define( 'MMTH_FILE', __FILE__ );
define( 'MMTH_DIR', plugin_dir_path( __FILE__ ) );
define( 'MMTH_URL', plugin_dir_url( __FILE__ ) );

require_once MMTH_DIR . 'includes/rooms.php';
require_once MMTH_DIR . 'includes/building.php';
require_once MMTH_DIR . 'includes/render.php';
require_once MMTH_DIR . 'includes/door.php';
require_once MMTH_DIR . 'includes/signup.php';
require_once MMTH_DIR . 'includes/daily.php';
require_once MMTH_DIR . 'includes/admin.php';
require_once MMTH_DIR . 'includes/emails.php';

/* ------------------------------------------------------------------ *
 * Settings
 * ------------------------------------------------------------------ */

function mmth_defaults() {
	return array(
		'live'            => 0,
		'daily_live'      => 0,
		'url_library'     => '/member-library/',
		'url_copy'        => '/center-builder/',
		'url_editing'     => '',
		'url_planning'    => '/weekly-planner/',
		'url_pacing'      => '',
		'url_classroom'   => '/classroom-display/',
		'url_freebies'    => '',
		'url_fivebm'      => '/five-days-of-ba-freebies/',
		'url_fivemath'    => '/math-freebies/',
		'url_dsr'         => '/daily-spiral-review/',
		'freebie_file'    => '',
		'freebie_1_title' => '',
		'freebie_1_link'  => '',
		'freebie_2_title' => '',
		'freebie_2_link'  => '',
		'freebie_3_title' => '',
		'freebie_3_link'  => '',
		'url_account'     => '/shop/my-account/',
		'url_lounge'      => '/thinking-space/',
		'url_trial'       => '/try/',
		'demo_library'    => '',
		'demo_copy'       => '',
		'demo_planning'   => '',
		'demo_classroom'  => '',
		'img_library'           => '',
		'img_center_builder'    => '',
		'img_editing_practice'  => '',
		'img_weekly_planner'    => '',
		'img_pacing_planner'    => '',
		'img_classroom_display' => '',
		'img_freebie_table'     => '',
	);
}

/** One time tidy: the Freebie Table used to point at the Five Days opt in. */
add_action( 'init', function () {
	$o = get_option( 'mmth_settings' );
	if ( is_array( $o ) && isset( $o['url_freebies'] ) && '/five-days-of-ba-freebies/' === $o['url_freebies'] ) {
		$o['url_freebies'] = '';
		update_option( 'mmth_settings', $o );
	}
} );

/** Keep the hub page in step with Go live: published when live, private when not. */
add_action( 'init', function () {
	$id = (int) get_option( 'mmth_page_id' );
	if ( ! $id ) {
		return;
	}
	$status = get_post_status( $id );
	$want   = mmth_opt( 'live' ) ? 'publish' : 'private';
	if ( $status && $status !== $want && in_array( $status, array( 'publish', 'private' ), true ) ) {
		wp_update_post( array( 'ID' => $id, 'post_status' => $want ) );
	}
}, 30 );

function mmth_opt( $key = null ) {
	$opts = wp_parse_args( (array) get_option( 'mmth_settings', array() ), mmth_defaults() );
	return null === $key ? $opts : ( isset( $opts[ $key ] ) ? $opts[ $key ] : '' );
}

/** The Thinking Space room used to be switched off by leaving its link empty. It is always there now. */
add_filter( 'option_mmth_settings', function ( $o ) {
	if ( is_array( $o ) && empty( $o['url_lounge'] ) ) {
		$o['url_lounge'] = '/thinking-space/';
	}
	// The math freebies sign up moved from Kit to the website (Dec 24, 2026).
	if ( is_array( $o ) && isset( $o['url_fivemath'] ) && false !== strpos( $o['url_fivemath'], 'kit.com/80c27c890f' ) ) {
		$o['url_fivemath'] = '/math-freebies/';
	}
	return $o;
} );

/** Turns a site relative path like /center-builder/ into a full link. */
function mmth_link( $key ) {
	$v = trim( (string) mmth_opt( $key ) );
	if ( '' === $v ) {
		return '';
	}
	return 0 === strpos( $v, '/' ) ? home_url( $v ) : $v;
}

/** Who can see the hub and the My Tools tab right now. */
function mmth_can_view() {
	if ( current_user_can( 'manage_woocommerce' ) ) {
		return true;
	}
	return (bool) mmth_opt( 'live' );
}

/** The My Tools tab is for logged in teachers only. */
function mmth_can_view_tools() {
	return current_user_can( 'manage_woocommerce' ) || ( (bool) mmth_opt( 'live' ) && is_user_logged_in() );
}

/**
 * Is this teacher a paying (or trialing) subscriber? Uses WooCommerce Subscriptions.
 * The member downloads plugin can override this with the mmth_is_subscriber filter.
 */
function mmth_is_subscriber( $user_id = 0 ) {
	$user_id = $user_id ? $user_id : get_current_user_id();
	$is      = false;
	if ( $user_id && function_exists( 'wcs_user_has_subscription' ) ) {
		$is = wcs_user_has_subscription( $user_id, '', array( 'active', 'pending-cancel' ) );
	}
	return (bool) apply_filters( 'mmth_is_subscriber', $is, $user_id );
}

/** Admins can flip the view with ?mmth_view=free or ?mmth_view=subscriber to see both. */
function mmth_view_mode() {
	if ( current_user_can( 'manage_woocommerce' ) && isset( $_GET['mmth_view'] ) ) {
		$v = sanitize_key( wp_unslash( $_GET['mmth_view'] ) );
		return in_array( $v, array( 'free', 'visitor' ), true ) ? $v : 'subscriber';
	}
	if ( ! is_user_logged_in() ) {
		return 'visitor';
	}
	return mmth_is_subscriber() ? 'subscriber' : 'free';
}

add_action( 'admin_init', function () {
	register_setting( 'mmth', 'mmth_settings', array(
		'sanitize_callback' => function ( $in ) {
			$out = array();
			foreach ( mmth_defaults() as $k => $d ) {
				if ( 'live' === $k || 'daily_live' === $k ) {
					$out[ $k ] = empty( $in[ $k ] ) ? 0 : 1;
				} else {
					$v = isset( $in[ $k ] ) ? trim( wp_unslash( $in[ $k ] ) ) : '';
					if ( '_title' === substr( $k, -6 ) ) {
						$out[ $k ] = sanitize_text_field( $v );
						continue;
					}
					// Site paths like /center-builder/ stay as typed; full links are cleaned as URLs.
					$out[ $k ] = ( 0 === strpos( $v, '/' ) ) ? '/' . ltrim( sanitize_text_field( $v ), '/' ) : esc_url_raw( $v );
				}
			}
			return $out;
		},
	) );
} );

/* ------------------------------------------------------------------ *
 * Private preview page, made once on activation
 * ------------------------------------------------------------------ */

register_activation_hook( __FILE__, function () {
	$id = (int) get_option( 'mmth_page_id' );
	if ( ! $id || ! get_post( $id ) ) {
		$id = wp_insert_post( array(
			'post_title'   => 'MM Teacher Hub',
			'post_name'    => 'teacher-hub',
			'post_status'  => 'private',
			'post_type'    => 'page',
			'post_content' => '[mm_teacher_hub]',
		) );
		if ( $id && ! is_wp_error( $id ) ) {
			update_option( 'mmth_page_id', $id );
		}
	}
	mmth_register_endpoint();
	flush_rewrite_rules();
} );

register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );

/* ------------------------------------------------------------------ *
 * Shortcode
 * ------------------------------------------------------------------ */

/* Ticking Go live publishes the hub page; unticking makes it private again. */
add_action( 'update_option_mmth_settings', function ( $old, $new ) {
	$id = (int) get_option( 'mmth_page_id' );
	if ( $id && get_post( $id ) ) {
		wp_update_post( array( 'ID' => $id, 'post_status' => empty( $new['live'] ) ? 'private' : 'publish' ) );
	}
}, 10, 2 );

add_shortcode( 'mm_teacher_hub', function () {
	if ( ! mmth_can_view() ) {
		return '';
	}
	mmth_enqueue();
	return mmth_render_hub( mmth_view_mode() );
} );

function mmth_enqueue() {
	wp_enqueue_style( 'mmth-fonts', 'https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700;800;900&family=Poppins:wght@400;500;600&display=swap', array(), null );
	wp_enqueue_style( 'mmth', MMTH_URL . 'assets/hub.css', array(), MMTH_VERSION );
	// Printed inline (like the styles) so a browser or cache can never keep an old copy of the script.
	wp_register_script( 'mmth', false, array(), MMTH_VERSION, true );
	wp_enqueue_script( 'mmth' );
	wp_add_inline_script( 'mmth', (string) file_get_contents( MMTH_DIR . 'assets/play.js' ) );
	wp_add_inline_script( 'mmth', (string) file_get_contents( MMTH_DIR . 'assets/hub.js' ) );
	wp_add_inline_style( 'mmth', (string) file_get_contents( MMTH_DIR . 'assets/hub-days.css' ) );
	// Printed inline so site caching can never serve an old copy of these few rules.
	wp_add_inline_style( 'mmth', 'body .elementor-widget-theme-page-title{display:none !important}.mmth .mmth-hero{display:block}' );
	wp_add_inline_style( 'mmth', (string) file_get_contents( MMTH_DIR . 'assets/play.css' ) );
	wp_add_inline_style( 'mmth', 'body.woocommerce-my-tools .mm-acct-page .elementor-widget-wrap > .elementor-widget-heading,body.woocommerce-my-tools .mm-acct-page .elementor-widget-wrap > .elementor-widget-spacer,body.woocommerce-my-tools .mm-acct-page .mm-acct-intro,body.woocommerce-my-tools .mm-acct-page .mm-acct-cards{display:none !important}body.woocommerce-my-tools .woocommerce-MyAccount-content{padding-top:0}' );
}

/* ------------------------------------------------------------------ *
 * My Account > My Tools tab (the stopgap until the hub is the front door)
 * ------------------------------------------------------------------ */

function mmth_register_endpoint() {
	add_rewrite_endpoint( 'my-tools', EP_ROOT | EP_PAGES );
}
add_action( 'init', 'mmth_register_endpoint' );

add_filter( 'woocommerce_get_query_vars', function ( $vars ) {
	$vars['my-tools'] = 'my-tools';
	return $vars;
} );

add_filter( 'woocommerce_account_menu_items', function ( $items ) {
	if ( ! mmth_can_view_tools() ) {
		return $items;
	}
	$new = array();
	foreach ( $items as $k => $v ) {
		$new[ $k ] = $v;
		if ( 'dashboard' === $k ) {
			$new['my-tools'] = 'My Tools';
		}
	}
	if ( ! isset( $new['my-tools'] ) ) {
		$new = array( 'my-tools' => 'My Tools' ) + $new;
	}
	return $new;
}, 20 );

add_action( 'woocommerce_account_my-tools_endpoint', function () {
	if ( ! mmth_can_view_tools() ) {
		echo '<p>' . esc_html__( 'Nothing here yet.', 'mmth' ) . '</p>';
		return;
	}
	mmth_enqueue();
	echo mmth_render_my_tools( mmth_view_mode() ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside.
} );

add_filter( 'the_title', function ( $title, $id = 0 ) {
	if ( is_admin() || ! in_the_loop() ) {
		return $title;
	}
	global $wp_query;
	if ( isset( $wp_query->query_vars['my-tools'] ) && is_account_page() && $id === get_the_ID() ) {
		return 'My Tools';
	}
	return $title;
}, 10, 2 );
