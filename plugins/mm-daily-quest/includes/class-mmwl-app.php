<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Daily Quest app page at /daily-quest/. It is served as its own full page
 * (no theme header or footer) so it feels like an app and the theme's styles
 * cannot clash with it.
 */
class MMWL_App {

	public static function init() {
		add_action( 'init', array( __CLASS__, 'add_rewrite' ) );
		// A fresh security pass for an app page that was left open past a day (logged-in families only).
		add_action( 'wp_ajax_mmwl_nonce', function () {
			nocache_headers();
			echo esc_html( wp_create_nonce( 'wp_rest' ) );
			wp_die();
		} );
		add_action( 'wp_ajax_nopriv_mmwl_nonce', function () {
			nocache_headers();
			echo '0';
			wp_die();
		} );
		add_filter( 'query_vars', function ( $v ) {
			$v[] = 'mmwl_app';
			return $v;
		} );
		add_action( 'template_redirect', array( __CLASS__, 'maybe_render' ), 1 );
		add_filter( 'woocommerce_login_redirect', array( __CLASS__, 'login_redirect' ), 99, 1 );
		add_filter( 'woocommerce_registration_redirect', array( __CLASS__, 'login_redirect' ), 99, 1 );
	}

	public static function slug() {
		$s = sanitize_title( (string) MMWL_Settings::get( 'slug' ) );
		return $s ? $s : 'daily-quest';
	}

	public static function url() {
		return home_url( '/' . self::slug() . '/' );
	}

	public static function add_rewrite() {
		add_rewrite_rule( '^' . preg_quote( self::slug(), '/' ) . '/?$', 'index.php?mmwl_app=1', 'top' );
	}

	public static function login_redirect( $redirect ) {
		if ( ! empty( $_COOKIE['mmwl_return'] ) ) {
			setcookie( 'mmwl_return', '', time() - 3600, COOKIEPATH ? COOKIEPATH : '/', COOKIE_DOMAIN, is_ssl(), true );
			return self::url();
		}
		return $redirect;
	}

	public static function maybe_render() {
		// Back to Daily Quest after logging in or signing up, however the person logged in.
		if ( ! get_query_var( 'mmwl_app' ) && is_user_logged_in() && function_exists( 'is_account_page' ) && is_account_page() && ! is_wc_endpoint_url()
			&& ( ! empty( $_GET['dq'] ) || ! empty( $_COOKIE['mmwl_return'] ) ) ) {
			setcookie( 'mmwl_return', '', time() - 3600, COOKIEPATH ? COOKIEPATH : '/', COOKIE_DOMAIN, is_ssl(), true );
			nocache_headers();
			wp_safe_redirect( self::url() );
			exit;
		}
		if ( ! get_query_var( 'mmwl_app' ) ) {
			return;
		}
		nocache_headers();
		header( 'X-Robots-Tag: noindex, nofollow', true );

		if ( ! is_user_logged_in() ) {
			setcookie( 'mmwl_return', '1', time() + 1800, COOKIEPATH ? COOKIEPATH : '/', COOKIE_DOMAIN, is_ssl(), true );
			$login = function_exists( 'wc_get_page_permalink' ) ? add_query_arg( 'dq', '1', wc_get_page_permalink( 'myaccount' ) ) : wp_login_url( self::url() );
			wp_safe_redirect( $login );
			exit;
		}

		if ( ! MMWL_Access::has_access() ) {
			self::page( self::no_access_html(), false );
			exit;
		}

		self::page( '', true );
		exit;
	}

	private static function no_access_html() {
		$sales = esc_url( (string) MMWL_Settings::get( 'sales_url' ) );
		$link  = $sales ? '<p><a class="btn" href="' . $sales . '">See Daily Quest</a></p>' : '';
		return '<div class="stack" style="padding-top:40px"><div class="brand" aria-label="Daily Quest"><b>Daily Quest</b></div><div class="card stack"><h2>This account does not have Daily Quest yet</h2><p>You are logged in, but this account has not joined Daily Quest. If you just joined, give it a minute and refresh. If you think this is a mistake, reply to your order email and we will sort it out.</p>' . $link . '<p><a class="link" href="' . esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/' ) ) . '">Go to my account</a></p></div></div>';
	}

	public static function notice_html() {
		$site = esc_html( get_bloginfo( 'name' ) );
		return '<p><b>What Daily Quest keeps.</b> For each child we keep a game username that we make up (no real names), the grade you choose, the answers your child types, scores, skill levels, stars, badges and their dragon. Your own name and email stay in your ' . $site . ' account, and we never ask your child for personal details.</p>'
			. '<p><b>How answers are used.</b> To build each day\'s practice and give feedback, the task and your child\'s typed answer are sent to our AI provider, Anthropic, which only uses them to send back the result. We do not sell anything, show ads, or share your child\'s work with anyone else.</p>'
			. '<p><b>How long we keep it.</b> The app keeps your child\'s 30 most recent tasks and about ten weeks of daily logs; older work is removed automatically. If you turn on the homeschool portfolio for a child, we also keep a dated activity log and copies of their typed work samples for your records until you delete that child. If a child does not use Daily Quest for a year, everything about that child is deleted. You can delete a child and all of their work at any time from the grown-up dashboard, and closing your account deletes it too.</p>'
			. '<p><b>Please remind your child</b> not to type their real name, address, school or other personal details into answers.</p>';
	}

	private static function page( $static_html, $boot ) {
		$uid    = get_current_user_id();
		$config = array(
			'rest'      => esc_url_raw( rest_url( MMWL_Rest::NS ) ),
			'nonce'     => wp_create_nonce( 'wp_rest' ),
			'children'  => $boot ? MMWL_Store::children( $uid ) : array(),
			'consent'   => $boot ? MMWL_Access::has_consent( $uid ) : false,
			'hasPin'    => $boot ? MMWL_Access::has_pin( $uid ) : false,
			'account'   => function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/' ),
			'home'      => home_url( '/' ),
			'notice'    => self::notice_html(),
			'maxKids'   => (int) MMWL_Settings::get( 'max_children' ),
			'version'   => MMWL_VERSION,
			'connected' => '' !== trim( (string) MMWL_Settings::get( 'api_key' ) ),
			'photos'    => true,
			'ajax'      => admin_url( 'admin-ajax.php?action=mmwl_nonce' ),
			'announce'  => MMWL_Admin::announce_public(),
			'tts'       => MMWL_Voice::on(),
			'assets'    => esc_url_raw( MMWL_URL . 'assets/' ),
			'portfolio' => $boot ? MMWL_Access::has_portfolio( $uid ) : false,
			'portfolioUrl' => esc_url_raw( (string) MMWL_Settings::get( 'portfolio_sales_url' ) ),
			'assets'    => esc_url_raw( MMWL_URL . 'assets/' ),
		);
		$v = MMWL_VERSION;
		header( 'Content-Type: text/html; charset=utf-8' );
		?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="robots" content="noindex, nofollow">
<meta name="theme-color" content="#ffffff">
<title>Daily Quest</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Andika:wght@400;700&display=swap">
<link rel="stylesheet" href="<?php echo esc_url( MMWL_URL . 'assets/app.css?ver=' . $v ); ?>">
</head>
<body>
<div id="xdecor" aria-hidden="true"></div>
<div id="app" data-kid="green"><?php
		if ( $static_html ) {
			echo $static_html; // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts above.
		} else {
			echo '<div class="center"><div class="spinner"></div><p class="muted">Opening Daily Quest</p></div>';
		}
		?></div>
<canvas id="fx" aria-hidden="true"></canvas>
<div id="toast" role="status" aria-live="polite"></div>
<?php if ( $boot ) : ?>
<script>window.MMWL = <?php echo wp_json_encode( $config ); ?>;</script>
<script src="<?php echo esc_url( MMWL_URL . 'assets/app.js?ver=' . $v ); ?>"></script>
<?php endif; ?>
</body>
</html>
		<?php
	}
}
