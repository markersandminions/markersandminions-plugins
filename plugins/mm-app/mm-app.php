<?php
/**
 * Plugin Name: Markers and Minions App
 * Description: The home screen app for markersandminions.com: Home, Shop, My Library, Teacher Tools and The Thinking Space in one phone app teachers add to their home screen.
 * Version: 1.0.9
 * Author: Markers and Minions
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MMA_VERSION', '1.0.9' );
define( 'MMA_URL', plugin_dir_url( __FILE__ ) );
define( 'MMA_DIR', plugin_dir_path( __FILE__ ) );

class MM_App {

	const OPT = 'mma_settings';

	public static function init() {
		add_action( 'init', array( __CLASS__, 'rewrites' ) );
		add_filter( 'query_vars', array( __CLASS__, 'query_vars' ) );
		add_action( 'template_redirect', array( __CLASS__, 'route' ), 0 );
		add_filter( 'redirect_canonical', array( __CLASS__, 'no_canonical' ), 10, 2 );
		add_action( 'wp_head', array( __CLASS__, 'head_tags' ), 1 );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'assets' ) );
		add_action( 'wp_footer', array( __CLASS__, 'footer_ui' ), 50 );
		add_action( 'admin_menu', array( __CLASS__, 'admin_menu' ), 99 );
		add_action( 'admin_post_mma_save', array( __CLASS__, 'save_settings' ) );
	}

	/* ---------- settings ---------- */

	public static function settings() {
		$s = get_option( self::OPT, array() );
		return wp_parse_args(
			is_array( $s ) ? $s : array(),
			array(
				'audience' => 'admins',
				'banner'   => '1',
				'name'     => 'Markers and Minions',
			)
		);
	}

	/** Who sees the app: admins only while previewing, or everyone. */
	public static function allowed() {
		$s = self::settings();
		if ( 'everyone' === $s['audience'] ) {
			return true;
		}
		return is_user_logged_in() && current_user_can( 'manage_options' );
	}

	/* ---------- routes ---------- */

	public static function rewrites() {
		add_rewrite_rule( '^app/?$', 'index.php?mm_app=home', 'top' );
		add_rewrite_rule( '^app/(library|tools|offline)/?$', 'index.php?mm_app=$matches[1]', 'top' );
		add_rewrite_rule( '^mm-app\.webmanifest$', 'index.php?mm_app=manifest', 'top' );
		add_rewrite_rule( '^mm-app-sw\.js$', 'index.php?mm_app=sw', 'top' );
		if ( get_option( 'mma_rewrite_version' ) !== MMA_VERSION ) {
			flush_rewrite_rules( false );
			update_option( 'mma_rewrite_version', MMA_VERSION );
		}
	}

	public static function query_vars( $vars ) {
		$vars[] = 'mm_app';
		return $vars;
	}

	public static function no_canonical( $redirect, $requested ) {
		return get_query_var( 'mm_app' ) ? false : $redirect;
	}

	public static function route() {
		$screen = get_query_var( 'mm_app' );
		if ( ! $screen ) {
			return;
		}
		if ( 'manifest' === $screen ) {
			self::manifest();
		}
		if ( 'sw' === $screen ) {
			self::service_worker();
		}
		if ( 'offline' === $screen ) {
			self::offline();
		}
		nocache_headers();
		// Sign in comes first, so the app can be added to a phone that isn't signed in yet.
		if ( ! is_user_logged_in() ) {
			self::render( 'login' );
		}
		if ( ! self::allowed() ) {
			wp_safe_redirect( home_url( '/' ) );
			exit;
		}
		self::render( in_array( $screen, array( 'home', 'library', 'tools' ), true ) ? $screen : 'home' );
	}

	/* ---------- manifest, service worker, offline ---------- */

	public static function manifest() {
		$s     = self::settings();
		$icons = array();
		foreach ( array( 192, 512 ) as $size ) {
			$url = get_site_icon_url( $size );
			if ( $url ) {
				$icons[] = array(
					'src'     => $url,
					'sizes'   => $size . 'x' . $size,
					'type'    => 'image/png',
					'purpose' => 'any',
				);
			}
		}
		header( 'Content-Type: application/manifest+json; charset=utf-8' );
		header( 'Cache-Control: no-cache' );
		echo wp_json_encode(
			array(
				'name'             => $s['name'],
				'short_name'       => $s['name'],
				'id'               => '/app/',
				'start_url'        => '/app/?source=homescreen',
				'scope'            => '/',
				'display'          => 'standalone',
				'orientation'      => 'portrait',
				'background_color' => '#FBFAF7',
				'theme_color'      => '#FFFFFF',
				'icons'            => $icons,
			),
			JSON_UNESCAPED_SLASHES
		);
		exit;
	}

	public static function service_worker() {
		header( 'Content-Type: application/javascript; charset=utf-8' );
		header( 'Service-Worker-Allowed: /' );
		header( 'Cache-Control: no-cache' );
		$v = MMA_VERSION;
		// Network first for page loads, with a friendly offline screen. Nothing private is cached.
		echo "const V='mma-{$v}';const OFF='/app/offline/';\n";
		echo "self.addEventListener('install',e=>{e.waitUntil(caches.open(V).then(c=>c.add(OFF)).then(()=>self.skipWaiting()))});\n";
		echo "self.addEventListener('activate',e=>{e.waitUntil(caches.keys().then(k=>Promise.all(k.filter(x=>x!==V).map(x=>caches.delete(x)))).then(()=>self.clients.claim()))});\n";
		echo "self.addEventListener('fetch',e=>{const r=e.request;if(r.method!=='GET'||r.mode!=='navigate')return;e.respondWith(fetch(r).catch(()=>caches.match(OFF)))});\n";
		exit;
	}

	public static function offline() {
		header( 'Content-Type: text/html; charset=utf-8' );
		echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>You are offline</title>';
		echo '<style>body{margin:0;font-family:Outfit,system-ui,sans-serif;background:#FBFAF7;color:#1F2A2A;display:flex;min-height:100vh;align-items:center;justify-content:center;text-align:center;padding:24px;box-sizing:border-box}h1{font-size:24px;margin:0 0 8px}p{color:#5F6E6E;margin:0 0 20px;line-height:1.5}a{display:inline-block;background:#2F6F73;color:#fff;text-decoration:none;font-weight:600;padding:12px 20px;border-radius:14px}</style></head>';
		echo '<body><div><h1>You\'re offline</h1><p>Your library will be right here as soon as you have internet again.</p><a href="/app/">Try again</a></div></body></html>';
		exit;
	}

	/* ---------- site wide: head tags, app mode, tab bar, install banner ---------- */

	public static function head_tags() {
		if ( ! self::allowed() && ! get_query_var( 'mm_app' ) ) {
			return;
		}
		$s = self::settings();
		echo "<script>(function(){try{var a=window.matchMedia('(display-mode: standalone)').matches||window.navigator.standalone===true;try{if(/[?&]appview=1/.test(location.search))sessionStorage.setItem('mma_view','1');if(/[?&]appview=0/.test(location.search))sessionStorage.removeItem('mma_view');if(sessionStorage.getItem('mma_view')==='1')a=true;}catch(e){}if(a){document.documentElement.classList.add('mm-app');}}catch(e){}})();</script>\n";
		echo '<link rel="manifest" href="' . esc_url( home_url( '/mm-app.webmanifest' ) ) . '">' . "\n";
		echo '<meta name="theme-color" content="#FFFFFF">' . "\n";
		echo '<meta name="apple-mobile-web-app-capable" content="yes">' . "\n";
		echo '<meta name="mobile-web-app-capable" content="yes">' . "\n";
		echo '<meta name="apple-mobile-web-app-status-bar-style" content="default">' . "\n";
		echo '<meta name="apple-mobile-web-app-title" content="' . esc_attr( $s['name'] ) . '">' . "\n";
	}

	public static function assets() {
		if ( ! self::allowed() && ! get_query_var( 'mm_app' ) ) {
			return;
		}
		$h = 'mma-' . str_replace( '.', '', MMA_VERSION ); // new handle per version so the site's optimizer never serves an old copy
		wp_enqueue_style( $h, MMA_URL . 'assets/app.css', array(), MMA_VERSION );
		wp_enqueue_script( $h, MMA_URL . 'assets/app.js', array(), MMA_VERSION, true );
		$s = self::settings();
		wp_localize_script(
			$h,
			'MMA',
			array(
				'sw'       => home_url( '/mm-app-sw.js' ),
				'banner'   => ( '1' === $s['banner'] && is_user_logged_in() ) ? 1 : 0,
				'icon'     => get_site_icon_url( 96 ),
				'name'     => $s['name'],
				'checkout' => ( function_exists( 'is_checkout' ) && ( is_checkout() || is_cart() ) ) ? 1 : 0,
			)
		);
	}

	public static function footer_ui() {
		if ( ! self::allowed() || get_query_var( 'mm_app' ) ) {
			return; // App screens print their own tab bar.
		}
		echo self::tabbar( self::current_tab() ); // phpcs:ignore WordPress.Security.EscapeOutput
	}

	public static function current_tab() {
		$path = isset( $_SERVER['REQUEST_URI'] ) ? wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH ) : '';
		$path = '/' . trim( (string) $path, '/' ) . '/';
		$map  = array(
			'/app/library/'  => 'library',
			'/member-library/' => 'library',
			'/shop/my-account/downloads/' => 'library',
			'/shop/my-account/my-membership/' => 'library',
			'/thinking-space/' => 'ts',
			'/app/tools/'    => 'home',
			'/weekly-planner/' => 'home',
			'/center-builder/' => 'home',
			'/app/'          => 'home',
			'/shop/'         => 'shop',
			'/product/'      => 'shop',
			'/cart/'         => 'shop',
			'/checkout/'     => 'shop',
		);
		foreach ( $map as $prefix => $tab ) {
			if ( 0 === strpos( $path, $prefix ) ) {
				return $tab;
			}
		}
		return '';
	}

	public static function icon( $name, $size = 24 ) {
		$p = array(
			'home'     => '<path d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/>',
			'shop'     => '<path d="M6 8h12l-1 12H7z"/><path d="M9 8a3 3 0 0 1 6 0"/>',
			'library'  => '<path d="M5 4h11a3 3 0 0 1 3 3v13H8a3 3 0 0 1-3-3z"/><path d="M5 17a3 3 0 0 1 3-3h11"/>',
			'ts'       => '<path d="M9 18h6"/><path d="M10 21h4"/><path d="M12 3a6 6 0 0 0-3.5 10.9c.6.5 1 1.2 1 2.1h5c0-.9.4-1.6 1-2.1A6 6 0 0 0 12 3z"/>',
			'download' => '<path d="M12 4v11"/><path d="m7 10 5 5 5-5"/><path d="M5 20h14"/>',
			'tools'    => '<rect x="4" y="4" width="7" height="7" rx="2"/><rect x="13" y="4" width="7" height="7" rx="2"/><rect x="4" y="13" width="7" height="7" rx="2"/><rect x="13" y="13" width="7" height="7" rx="2"/>',
			'arrow'    => '<path d="M5 12h14"/><path d="m13 6 6 6-6 6"/>',
			'back'     => '<path d="M19 12H5"/><path d="m11 6-6 6 6 6"/>',
			'calendar' => '<rect x="4" y="5" width="16" height="15" rx="2"/><path d="M4 10h16"/><path d="M9 3v4"/><path d="M15 3v4"/>',
			'layers'   => '<path d="m12 3 9 5-9 5-9-5z"/><path d="m3 13 9 5 9-5"/>',
			'chart'    => '<path d="M4 20V10"/><path d="M10 20V4"/><path d="M16 20v-7"/><path d="M22 20H2"/>',
			'share'    => '<path d="M12 3v12"/><path d="m7 8 5-5 5 5"/><path d="M5 13v6a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-6"/>',
		);
		return '<svg width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ( isset( $p[ $name ] ) ? $p[ $name ] : '' ) . '</svg>';
	}

	public static function tabbar( $active ) {
		$tabs = array(
			'home'    => array( '/app/', 'Home' ),
			'shop'    => array( '/shop/', 'Shop' ),
			'library' => array( '/app/library/', 'My Library' ),
			'ts'      => array( '/thinking-space/', 'Thinking Space' ),
		);
		$h = '<nav class="mma-tabbar" aria-label="App">';
		foreach ( $tabs as $key => $t ) {
			$on = ( $key === $active );
			$h .= '<a href="' . esc_url( home_url( $t[0] ) ) . '"' . ( $on ? ' class="is-on" aria-current="page"' : '' ) . '>' . self::icon( $key ) . '<span>' . esc_html( $t[1] ) . '</span></a>';
		}
		return $h . '</nav>';
	}

	/* ---------- data ---------- */

	/** The teacher's grade subscription, read from the plan product's _mmmd_ settings. */
	public static function membership( $user_id ) {
		if ( current_user_can( 'manage_options' ) && isset( $_GET['preview_grade'] ) ) { // phpcs:ignore
			$g = preg_replace( '/[^0-9K]/', '', strtoupper( sanitize_text_field( wp_unslash( $_GET['preview_grade'] ) ) ) ); // phpcs:ignore
			if ( $g ) {
				return array( 'grade' => $g, 'plan' => 'monthly', 'tier' => 'complete', 'trial' => false );
			}
		}
		if ( ! function_exists( 'wcs_get_users_subscriptions' ) ) {
			return null;
		}
		$found = null;
		foreach ( wcs_get_users_subscriptions( $user_id ) as $sub ) {
			if ( ! $sub->has_status( array( 'active', 'pending-cancel' ) ) ) {
				continue;
			}
			foreach ( $sub->get_items() as $item ) {
				$pid = $item->get_product_id();
				if ( 'membership' !== get_post_meta( $pid, '_mmmd_role', true ) ) {
					continue;
				}
				$found = array(
					'grade' => (string) get_post_meta( $pid, '_mmmd_member_grade', true ),
					'plan'  => (string) get_post_meta( $pid, '_mmmd_member_plan', true ),
					'tier'  => (string) get_post_meta( $pid, '_mmmd_member_tier', true ),
					'trial' => (bool) $sub->get_meta( '_mmmd_trial' ),
				);
				break 2;
			}
		}
		return $found;
	}

	/** Thinking Space membership: an active WooCommerce subscription to a Thinking Space product. */
	public static function in_thinking_space( $user_id ) {
		if ( ! function_exists( 'wcs_get_users_subscriptions' ) ) {
			return false;
		}
		foreach ( wcs_get_users_subscriptions( $user_id ) as $sub ) {
			if ( ! $sub->has_status( array( 'active', 'pending-cancel' ) ) ) {
				continue;
			}
			foreach ( $sub->get_items() as $item ) {
				if ( false !== stripos( $item->get_name(), 'Thinking Space' ) ) {
					return true;
				}
			}
		}
		return false;
	}

	/** Newest published resources for a grade (or newest overall). */
	public static function new_for_grade( $grade, $limit = 8 ) {
		$args = array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => $limit,
			'orderby'        => 'date',
			'order'          => 'DESC',
			'no_found_rows'  => true,
			'meta_query'     => array(
				array(
					'key'     => '_thumbnail_id',
					'compare' => 'EXISTS',
				),
			),
			'tax_query'      => array(
				array(
					'taxonomy' => 'product_type',
					'field'    => 'slug',
					'terms'    => array( 'subscription', 'variable-subscription' ),
					'operator' => 'NOT IN',
				),
			),
		);
		if ( $grade ) {
			$args['meta_query'][] = array(
				'relation' => 'OR',
				array(
					'key'     => '_mmmd_grades',
					'value'   => '"' . $grade . '"',
					'compare' => 'LIKE',
				),
				array(
					'key'     => '_mmmd_grades',
					'value'   => 'i:' . (int) $grade . ';',
					'compare' => 'LIKE',
				),
			);
		}
		return get_posts( $args );
	}

	/** Products the teacher has bought, newest first, without subscription plans. */
	public static function purchases( $user_id, $limit = 30 ) {
		if ( ! function_exists( 'wc_get_orders' ) ) {
			return array();
		}
		$orders = wc_get_orders(
			array(
				'customer_id' => $user_id,
				'status'      => array( 'wc-completed', 'wc-processing' ),
				'limit'       => 40,
				'orderby'     => 'date',
				'order'       => 'DESC',
				'type'        => 'shop_order',
			)
		);
		$out = array();
		foreach ( $orders as $order ) {
			foreach ( $order->get_items() as $item ) {
				$pid = $item->get_product_id();
				if ( ! $pid || isset( $out[ $pid ] ) ) {
					continue;
				}
				$product = wc_get_product( $pid );
				if ( ! $product || $product->is_type( array( 'subscription', 'variable-subscription' ) ) ) {
					continue;
				}
				$out[ $pid ] = array(
					'name'  => $item->get_name(),
					'url'   => get_permalink( $pid ),
					'img'   => get_the_post_thumbnail_url( $pid, 'thumbnail' ),
					'date'  => $order->get_date_created() ? $order->get_date_created()->date_i18n( 'M j, Y' ) : '',
				);
				if ( count( $out ) >= $limit ) {
					break 2;
				}
			}
		}
		return $out;
	}

	/* ---------- screens ---------- */

	public static function render( $screen ) {
		$titles = array(
			'home'    => 'Home',
			'library' => 'My Library',
			'tools'   => 'Teacher Tools',
			'login'   => 'Sign in',
		);
		status_header( 200 );
		add_filter( 'show_admin_bar', '__return_false' );
		wp_enqueue_style( 'mma-font', 'https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap', array(), null );
		?><!doctype html>
<html <?php language_attributes(); ?> class="mma-screen-html">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?php echo esc_html( $titles[ $screen ] . ' | ' . self::settings()['name'] ); ?></title>
<?php wp_head(); ?>
</head>
<body class="mma-screen mma-screen-<?php echo esc_attr( $screen ); ?>">
<main class="mma-main">
<?php
		$uid = get_current_user_id();
		if ( 'login' === $screen ) {
			self::screen_login();
		} elseif ( 'library' === $screen ) {
			self::screen_library( $uid );
		} elseif ( 'tools' === $screen ) {
			self::screen_tools( $uid );
		} else {
			self::screen_home( $uid );
		}
		?>
</main>
<?php
		if ( 'login' !== $screen ) {
			echo self::tabbar( 'library' === $screen ? 'library' : 'home' ); // phpcs:ignore WordPress.Security.EscapeOutput
		}
		wp_footer();
		?>
</body>
</html>
<?php
		exit;
	}

	public static function greeting() {
		$h = (int) current_time( 'G' );
		if ( $h < 12 ) {
			return 'Good morning';
		}
		return $h < 17 ? 'Good afternoon' : 'Good evening';
	}

	public static function plan_label( $m ) {
		$tier = ( 'essentials' === $m['tier'] ) ? 'ELA Essentials' : 'Benchmark Complete';
		return 'Grade ' . $m['grade'] . ' · ' . $tier;
	}

	public static function screen_login() {
		?>
<div class="mma-login">
<img class="mma-login-logo" src="<?php echo esc_url( get_site_icon_url( 192 ) ); ?>" alt="" width="72" height="72">
<h1 class="mma-h1">Welcome back</h1>
<p class="mma-muted">Sign in once and your downloads, subscription and Thinking Space stay right here.</p>
<div class="mma-card mma-login-form">
<?php
		if ( function_exists( 'wc_print_notices' ) ) {
			wc_print_notices();
		}
		if ( function_exists( 'woocommerce_login_form' ) ) {
			woocommerce_login_form( array( 'redirect' => home_url( '/app/' ) ) );
		} else {
			wp_login_form( array( 'redirect' => home_url( '/app/' ) ) );
		}
		?>
</div>
<p class="mma-muted mma-center"><a class="mma-link" href="<?php echo esc_url( wp_lostpassword_url() ); ?>">Forgot your password?</a></p>
</div>
<?php
	}

	public static function screen_home( $uid ) {
		$user  = wp_get_current_user();
		$first = trim( (string) $user->first_name );
		if ( $first && strtoupper( $first ) === $first ) {
			$first = ucwords( strtolower( $first ) );
		}
		$m    = self::membership( $uid );
		$ts   = self::in_thinking_space( $uid );
		$new  = self::new_for_grade( $m ? $m['grade'] : '' );
		?>
<header class="mma-top">
<div>
<span class="mma-eyebrow">Markers and Minions</span>
<h1 class="mma-h1"><?php echo esc_html( self::greeting() . ( $first ? ', ' . $first : '' ) . '!' ); ?></h1>
</div>
</header>

<?php if ( $m ) : ?>
<section class="mma-hero">
<span class="mma-chip"><?php echo esc_html( self::plan_label( $m ) ); ?></span>
<span class="mma-hero-sub"><?php echo esc_html( $m['trial'] ? 'Your free trial' : ( 'annual' === $m['plan'] ? 'Annual plan' : 'Monthly plan' ) ); ?></span>
<span class="mma-hero-title">Every resource for your grade, ready when you are</span>
<a class="mma-btn-white" href="<?php echo esc_url( home_url( '/member-library/' ) ); ?>">Open my library <?php echo self::icon( 'arrow', 16 ); // phpcs:ignore ?></a>
</section>
<?php else : ?>
<section class="mma-hero">
<span class="mma-chip">The subscription</span>
<span class="mma-hero-title">Get every resource for your grade in one place</span>
<a class="mma-btn-white" href="<?php echo esc_url( home_url( '/subscription/' ) ); ?>">See how it works <?php echo self::icon( 'arrow', 16 ); // phpcs:ignore ?></a>
</section>
<?php endif; ?>

<section class="mma-tiles">
<a class="mma-tile" href="<?php echo esc_url( home_url( '/app/library/' ) ); ?>">
<span class="mma-ic mma-ic-teal"><?php echo self::icon( 'download', 20 ); // phpcs:ignore ?></span>
<span class="mma-tile-t">My Downloads</span>
<span class="mma-tile-s">Everything you've bought</span>
</a>
<a class="mma-tile" href="<?php echo esc_url( home_url( $m ? '/shop/my-account/my-membership/' : '/subscription/' ) ); ?>">
<span class="mma-ic mma-ic-pink"><?php echo self::icon( 'library', 20 ); // phpcs:ignore ?></span>
<span class="mma-tile-t">My Subscription</span>
<span class="mma-tile-s"><?php echo esc_html( $m ? 'Your units and files' : 'Every resource, one price' ); ?></span>
</a>
<a class="mma-tile" href="<?php echo esc_url( home_url( '/thinking-space/' ) ); ?>">
<span class="mma-ic mma-ic-yellow"><?php echo self::icon( 'ts', 20 ); // phpcs:ignore ?></span>
<span class="mma-tile-t">Thinking Space</span>
<span class="mma-tile-s"><?php echo esc_html( $ts ? 'Workshops, strategies, Lounge' : 'Plan units with me' ); ?></span>
</a>
<a class="mma-tile" href="<?php echo esc_url( home_url( '/app/tools/' ) ); ?>">
<span class="mma-ic mma-ic-gray"><?php echo self::icon( 'tools', 20 ); // phpcs:ignore ?></span>
<span class="mma-tile-t">Teacher Tools</span>
<span class="mma-tile-s">Planner and Center Builder</span>
</a>
</section>

<?php if ( $new ) : ?>
<section class="mma-sec">
<div class="mma-sec-head">
<h2 class="mma-h2"><?php echo esc_html( $m ? 'New for Grade ' . $m['grade'] : 'New in the shop' ); ?></h2>
<a class="mma-link" href="<?php echo esc_url( $m ? home_url( '/shop/?grade=' . rawurlencode( $m['grade'] ) ) : home_url( '/shop/' ) ); ?>">See all</a>
</div>
<div class="mma-row">
<?php foreach ( $new as $p ) : ?>
<a class="mma-prod" href="<?php echo esc_url( get_permalink( $p ) ); ?>">
<span class="mma-prod-img"><img src="<?php echo esc_url( get_the_post_thumbnail_url( $p, 'woocommerce_thumbnail' ) ); ?>" alt="" loading="lazy"></span>
<span class="mma-prod-t"><?php echo esc_html( get_the_title( $p ) ); ?></span>
</a>
<?php endforeach; ?>
</div>
</section>
<?php endif; ?>
<?php
	}

	public static function screen_library( $uid ) {
		$m   = self::membership( $uid );
		$buy = self::purchases( $uid );
		?>
<header class="mma-top"><h1 class="mma-h1">My Library</h1></header>

<section class="mma-sec">
<h2 class="mma-h2">My Subscription</h2>
<?php if ( $m ) : ?>
<div class="mma-card mma-plan">
<div class="mma-plan-head">
<span class="mma-plan-t"><?php echo esc_html( self::plan_label( $m ) ); ?></span>
<span class="mma-pill"><?php echo esc_html( $m['trial'] ? 'Trial' : ucfirst( $m['plan'] ) ); ?></span>
</div>
<div class="mma-two">
<a class="mma-btn" href="<?php echo esc_url( home_url( '/member-library/' ) ); ?>">Open my library</a>
<a class="mma-btn-soft" href="<?php echo esc_url( home_url( '/shop/my-account/my-membership/' ) ); ?>">Units and files</a>
</div>
</div>
<?php else : ?>
<div class="mma-card mma-plan">
<span class="mma-plan-t">Every resource for your grade</span>
<span class="mma-muted">One subscription covers your whole grade, plus the Teacher Tools.</span>
<a class="mma-btn" href="<?php echo esc_url( home_url( '/subscription/' ) ); ?>">See the subscription</a>
</div>
<?php endif; ?>
</section>

<section class="mma-sec">
<div class="mma-sec-head">
<h2 class="mma-h2">My Purchases</h2>
<a class="mma-link" href="<?php echo esc_url( wc_get_account_endpoint_url( 'downloads' ) ); ?>">All downloads</a>
</div>
<?php if ( $buy ) : ?>
<div class="mma-list">
<?php foreach ( $buy as $b ) : ?>
<div class="mma-item">
<span class="mma-item-img"><?php if ( $b['img'] ) : ?><img src="<?php echo esc_url( $b['img'] ); ?>" alt="" loading="lazy"><?php endif; ?></span>
<span class="mma-item-txt"><span class="mma-item-t"><?php echo esc_html( $b['name'] ); ?></span><span class="mma-item-s"><?php echo esc_html( 'Bought ' . $b['date'] ); ?></span></span>
<a class="mma-dl" href="<?php echo esc_url( wc_get_account_endpoint_url( 'downloads' ) ); ?>" aria-label="<?php echo esc_attr( 'Download ' . $b['name'] ); ?>"><?php echo self::icon( 'download', 20 ); // phpcs:ignore ?></a>
</div>
<?php endforeach; ?>
</div>
<?php else : ?>
<div class="mma-card"><span class="mma-muted">Resources you buy will show up here, ready to download again any time.</span><a class="mma-btn" href="<?php echo esc_url( home_url( '/shop/' ) ); ?>">Browse the shop</a></div>
<?php endif; ?>
</section>
<?php
	}

	public static function screen_tools( $uid ) {
		$m = self::membership( $uid );
		?>
<a class="mma-back" href="<?php echo esc_url( home_url( '/app/' ) ); ?>"><?php echo self::icon( 'back', 18 ); // phpcs:ignore ?> Home</a>
<header class="mma-top"><div><h1 class="mma-h1">Teacher Tools</h1><p class="mma-muted">Plan and prep from anywhere.</p></div></header>

<div class="mma-card mma-tool">
<div class="mma-tool-head">
<span class="mma-ic mma-ic-pink mma-ic-lg"><?php echo self::icon( 'calendar', 22 ); // phpcs:ignore ?></span>
<span><span class="mma-tool-t">Weekly Planner</span><span class="mma-tool-s">Tell it about your day once</span></span>
</div>
<p class="mma-body">Your week fills in with resources from your library, ready to print.</p>
<a class="mma-btn" href="<?php echo esc_url( home_url( '/weekly-planner/' ) ); ?>"><?php echo esc_html( $m ? 'Open my week' : 'Learn more' ); ?></a>
</div>

<div class="mma-card mma-tool">
<div class="mma-tool-head">
<span class="mma-ic mma-ic-teal mma-ic-lg"><?php echo self::icon( 'layers', 22 ); // phpcs:ignore ?></span>
<span><span class="mma-tool-t">Center Builder</span><span class="mma-tool-s">Three support levels, one look</span></span>
</div>
<p class="mma-body">Every group gets the same activity with the support it needs.</p>
<a class="mma-btn" href="<?php echo esc_url( home_url( '/center-builder/' ) ); ?>"><?php echo esc_html( $m ? 'Build a center' : 'Learn more' ); ?></a>
</div>

<p class="mma-muted mma-center mma-note">Classroom Display runs best on your classroom computer at markersandminions.com.</p>
<?php
	}

	/* ---------- admin ---------- */

	public static function admin_menu() {
		add_submenu_page( 'woocommerce', 'Home Screen App', 'Home Screen App', 'manage_options', 'mma-app', array( __CLASS__, 'admin_page' ) );
	}

	public static function admin_page() {
		$s = self::settings();
		?>
<div class="wrap">
<h1>Home Screen App</h1>
<?php if ( isset( $_GET['saved'] ) ) : // phpcs:ignore ?>
<div class="notice notice-success"><p>Saved.</p></div>
<?php endif; ?>
<p>Open <a href="<?php echo esc_url( home_url( '/app/' ) ); ?>" target="_blank"><?php echo esc_html( home_url( '/app/' ) ); ?></a> on your phone, then add it to your home screen (iPhone: Share, then Add to Home Screen).</p>
<p>To see the app on your computer, add <code>?appview=1</code> to any page (and <code>?appview=0</code> to go back). To see what a subscriber sees, open <a href="<?php echo esc_url( home_url( '/app/?preview_grade=3' ) ); ?>" target="_blank">/app/?preview_grade=3</a>.</p>
<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
<?php wp_nonce_field( 'mma_save' ); ?>
<input type="hidden" name="action" value="mma_save">
<table class="form-table" role="presentation">
<tr><th scope="row">Who can use the app</th><td>
<label><input type="radio" name="audience" value="admins" <?php checked( $s['audience'], 'admins' ); ?>> Only admins (preview)</label><br>
<label><input type="radio" name="audience" value="everyone" <?php checked( $s['audience'], 'everyone' ); ?>> Everyone</label>
</td></tr>
<tr><th scope="row">Add to home screen banner</th><td>
<label><input type="checkbox" name="banner" value="1" <?php checked( $s['banner'], '1' ); ?>> Invite signed in teachers on phones to add a home screen shortcut</label>
</td></tr>
<tr><th scope="row"><label for="mma-name">Name under the icon</label></th><td>
<input id="mma-name" type="text" class="regular-text" name="name" value="<?php echo esc_attr( $s['name'] ); ?>">
<p class="description">iPhones shorten long names under the icon.</p>
</td></tr>
</table>
<?php submit_button(); ?>
</form>
</div>
<?php
	}

	public static function save_settings() {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'mma_save' ) ) {
			wp_die( 'Not allowed' );
		}
		$audience = ( isset( $_POST['audience'] ) && 'everyone' === $_POST['audience'] ) ? 'everyone' : 'admins';
		$name     = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
		update_option(
			self::OPT,
			array(
				'audience' => $audience,
				'banner'   => isset( $_POST['banner'] ) ? '1' : '0',
				'name'     => $name ? $name : 'Markers and Minions',
			)
		);
		wp_safe_redirect( admin_url( 'admin.php?page=mma-app&saved=1' ) );
		exit;
	}
}

MM_App::init();

register_activation_hook(
	__FILE__,
	function () {
		MM_App::rewrites();
		flush_rewrite_rules();
	}
);
register_deactivation_hook(
	__FILE__,
	function () {
		flush_rewrite_rules();
	}
);
