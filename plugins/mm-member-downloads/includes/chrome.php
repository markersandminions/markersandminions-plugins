<?php
/**
 * New site header and footer.
 * Modes (option mmmd_chrome): 'on' (default, everyone), 'off' (old Elementor header and footer).
 * Shop owner preview: visit any page with ?newlook=1 (sets a cookie), ?newlook=0 to turn it off.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', function () {
	if ( isset( $_GET['newlook'] ) && current_user_can( 'manage_woocommerce' ) ) { // phpcs:ignore
		$on = '1' === $_GET['newlook']; // phpcs:ignore
		setcookie( 'mmmd_newlook', $on ? '1' : '', $on ? time() + 30 * DAY_IN_SECONDS : time() - 3600, COOKIEPATH ? COOKIEPATH : '/', COOKIE_DOMAIN, is_ssl(), true );
		$_COOKIE['mmmd_newlook'] = $on ? '1' : '';
	}
} );

function mmmd_chrome_on() {
	static $on = null;
	if ( null !== $on ) {
		return $on;
	}
	if ( is_admin() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return $on = false;
	}
	if ( isset( $_GET['elementor-preview'] ) || isset( $_GET['elementor_library'] ) ) { // phpcs:ignore
		return $on = false;
	}
	if ( 'on' === get_option( 'mmmd_chrome', 'on' ) ) {
		return $on = true;
	}
	return $on = ( ! empty( $_COOKIE['mmmd_newlook'] ) && current_user_can( 'manage_woocommerce' ) );
}

function mmmd_chrome_is_sub() {
	$uid = get_current_user_id();
	return $uid && function_exists( 'mmmd_user_memberships' ) && ! empty( mmmd_user_memberships( $uid ) );
}

function mmmd_chrome_links() {
	$sub_url = (string) ( function_exists( 'mmmd_get' ) ? mmmd_get( 'membership_url' ) : '' );
	if ( ! $sub_url ) {
		$sub_url = get_permalink( 40095 );
	}
	$shop = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
	return array(
		'home'     => home_url( '/' ),
		'shop'     => $shop,
		'sub'      => $sub_url,
		'library'  => home_url( '/member-library/' ),
		'tools'    => function_exists( 'mmmd_tools_page_url' ) && mmmd_tools_page_url() ? mmmd_tools_page_url() : home_url( '/teacher-tools/' ),
		'rewards'  => home_url( '/subscriber-rewards/' ),
		'account'  => function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/shop/my-account/' ),
		'cart'     => function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' ),
		'blog'     => home_url( '/blog/' ),
		'home_ed'  => home_url( '/homeschool/' ),
		'thinking' => 'https://markersandminions.com/thinking-space/',
		'cat'      => function ( $path ) {
			return home_url( $path );
		},
	);
}

function mmmd_chrome_logo() {
	$id  = (int) get_theme_mod( 'custom_logo' );
	$src = $id ? wp_get_attachment_image_url( $id, 'full' ) : '';
	return $src ? $src : home_url( '/wp-content/uploads/2020/04/cropped-New-Logo-300x72.png' );
}

function mmmd_chrome_count() {
	return ( function_exists( 'WC' ) && WC()->cart ) ? (int) WC()->cart->get_cart_contents_count() : 0;
}

/* Keep the cart count fresh after add to cart. */
add_filter( 'woocommerce_add_to_cart_fragments', function ( $f ) {
	$n = mmmd_chrome_count();
	$f['span.mmh-count'] = '<span class="mmh-count' . ( $n ? '' : ' zero' ) . '">' . $n . '</span>';
	return $f;
} );

add_action( 'wp_enqueue_scripts', function () {
	if ( mmmd_chrome_on() && function_exists( 'WC' ) ) {
		wp_enqueue_script( 'wc-cart-fragments' );
	}
}, 20 );

add_action( 'wp_head', function () {
	if ( ! mmmd_chrome_on() ) {
		return;
	}
	?>
<style id="mmh-css">
.elementor-location-header,.elementor-location-footer,.site-header,.site-footer,#site-navigation,.main-navigation.mobile-header-navigation{display:none!important}
:root{--mm-teal:#77CDD0;--mm-deep:#397E83;--mm-pink:#ED758A;--mm-pink2:#F297AE;--mm-yellow:#FBEA81;--mm-ink:#22302f;--mm-soft:#5f6e6e;--mm-line:#e6eded;--mm-mist:#F2FAFA}
.mmh,.mmf{font-family:Outfit,system-ui,-apple-system,"Segoe UI",sans-serif;color:var(--mm-ink);-webkit-font-smoothing:antialiased}
.mmh *,.mmf *,.mmc *{box-sizing:border-box}
.mmh a,.mmf a,.mmc a{text-decoration:none!important}
.mmh-bar{background:var(--mm-deep);color:#fff;text-align:center;font-size:14.5px;font-weight:500;padding:9px 16px;line-height:1.35}
.mmh-bar a{color:#fff!important;font-weight:600;border-bottom:1.5px solid rgba(255,255,255,.55);padding-bottom:1px;margin-left:6px;white-space:nowrap}
.mmh-bar a:hover{border-color:#fff}
.mmh{position:sticky;z-index:999;top:var(--mmh-stick,0px)}
.mmh-main{position:relative;background:rgba(255,255,255,.96);backdrop-filter:saturate(1.4) blur(8px);-webkit-backdrop-filter:saturate(1.4) blur(8px);border-bottom:1px solid var(--mm-line);transition:box-shadow .2s}
.mmh-main.scrolled{box-shadow:0 6px 24px rgba(31,64,66,.08)}
.mmh-in{max-width:1240px;margin:0 auto;padding:0 24px;height:76px;display:flex;align-items:center;gap:28px}
.mmh-logo{flex:0 0 auto;display:flex;align-items:center}
.mmh-logo img{height:46px;width:auto;display:block}
.mmh-nav{display:flex;align-items:center;gap:4px;flex:1;justify-content:center;margin:0;padding:0;list-style:none}
.mmh-nav>li{position:relative;list-style:none;margin:0}
.mmh-nav>li>a,.mmh-nav>li>button{display:flex;align-items:center;gap:5px;white-space:nowrap;font:500 16px/1 Outfit,sans-serif;color:var(--mm-ink)!important;background:none;border:0;padding:11px 11px;border-radius:999px;cursor:pointer;transition:background .15s,color .15s}
.mmh-nav>li>a:hover,.mmh-nav>li>button:hover,.mmh-nav>li.open>button{background:var(--mm-mist);color:var(--mm-deep)!important}
.mmh-nav>li>a.cur{color:var(--mm-deep)!important;background:var(--mm-mist)}
.mmh-nav .chev{width:14px;height:14px;transition:transform .2s}
.mmh-nav li.open .chev{transform:rotate(180deg)}
.mmh-tag{font-size:11px;font-weight:700;letter-spacing:.04em;text-transform:uppercase;background:var(--mm-yellow);color:#6b5a00;border-radius:999px;padding:3px 7px;margin-left:2px}
.mmh-drop{position:absolute;top:calc(100% + 10px);left:50%;transform:translate(-50%,6px);min-width:290px;background:#fff;border:1px solid var(--mm-line);border-radius:16px;box-shadow:0 18px 40px rgba(31,64,66,.14);padding:8px;opacity:0;visibility:hidden;transition:opacity .16s,transform .16s,visibility .16s;z-index:5}
.mmh-drop::before{content:"";position:absolute;left:0;right:0;top:-12px;height:12px}
.mmh-nav li:hover>.mmh-drop,.mmh-nav li.open>.mmh-drop,.mmh-nav li:focus-within>.mmh-drop{opacity:1;visibility:visible;transform:translate(-50%,0)}
.mmh-drop a{display:block;padding:10px 14px;border-radius:10px;color:var(--mm-ink)!important;font-size:15.5px;font-weight:500;line-height:1.25}
.mmh-drop a small{display:block;font-size:13px;font-weight:400;color:var(--mm-soft);margin-top:2px}
.mmh-drop a:hover{background:var(--mm-mist);color:var(--mm-deep)!important}
.mmh-gl{display:block;padding:6px 14px 4px;font-size:12.5px;font-weight:600;letter-spacing:.06em;text-transform:uppercase;color:var(--mm-soft)}
.mmh-gr{display:flex;flex-wrap:wrap;gap:6px;padding:6px 10px 8px}
.mmh .mmh-gr a{display:flex;align-items:center;justify-content:center;width:34px;height:34px;padding:0;border-radius:50%;background:var(--mm-mist);font-weight:600;font-size:14.5px}
.mmh .mmh-gr a:hover{background:var(--mm-teal);color:#fff!important}
.mmh-drop hr{border:0;border-top:1px solid var(--mm-line);margin:6px 8px}
.mmh-act{display:flex;align-items:center;gap:6px;flex:0 0 auto}
.mmh-ic{position:relative;width:44px;height:44px;display:flex;align-items:center;justify-content:center;border-radius:50%;color:var(--mm-ink)!important;background:none;border:0;cursor:pointer;transition:background .15s,color .15s}
.mmh-ic:hover{background:var(--mm-mist);color:var(--mm-deep)!important}
.mmh-ic svg{width:22px;height:22px}
.mmh-count{position:absolute;top:4px;right:2px;min-width:19px;height:19px;padding:0 5px;border-radius:999px;background:var(--mm-pink);color:#fff;font:700 11.5px/19px Outfit,sans-serif;text-align:center}
.mmh-count.zero{display:none}
.mmh-cta{display:inline-flex;align-items:center;gap:6px;background:var(--mm-pink);color:#fff!important;font:600 15.5px/1 Outfit,sans-serif;padding:13px 20px;border-radius:999px;margin-left:6px;transition:background .15s,transform .15s,box-shadow .15s;white-space:nowrap}
.mmh-cta:hover{background:#e35f77;transform:translateY(-1px);box-shadow:0 8px 18px rgba(237,117,138,.3)}
.mmh-burger{display:none}
.mmh-panel{display:none}
.mmh button,.mmc button,.mmf button{min-height:0;line-height:normal;text-transform:none;letter-spacing:normal;box-shadow:none}
.mmh .mmh-ic{padding:0!important;border:0!important;background:none!important;font-size:0}
.mmh .mmh-ic:hover{background:var(--mm-mist)!important}
.mmh .mmh-ic svg{width:22px!important;height:22px!important;flex:0 0 22px}
.mmh .mmh-nav>li>button{padding:11px 11px!important;background:none!important;border:0!important;font-family:Outfit,sans-serif!important}
.mmh .mmh-nav>li>button:hover,.mmh .mmh-nav>li.open>button{background:var(--mm-mist)!important}
.mmh-bar a{font:inherit!important;font-weight:600!important}
.mmh *,.mmf *,.mmc *{font-family:Outfit,system-ui,-apple-system,"Segoe UI",sans-serif!important}
.mmh .mmh-panel>a.mmh-cta{color:#fff!important;border-bottom:0;justify-content:center}
.mmh .mmh-panel>a.mmh-sec{color:var(--mm-deep)!important;justify-content:center;border-bottom:2px solid var(--mm-teal)}
.mmh-panel small{display:none}
.mmc .mmc-x{padding:0!important}
.mmf .mmf-form button{padding:0 22px!important;background:var(--mm-yellow)!important;color:#4a3f00!important;font-family:Outfit,sans-serif!important}
@media (max-width:1060px){.mmh-in{gap:14px}.mmh-nav>li>a,.mmh-nav>li>button{padding:10px 10px;font-size:15px}.mmh-cta{padding:12px 16px}}
@media (max-width:920px){
 .mmh-in{height:64px;padding:0 14px 0 16px;gap:4px}
 .mmh-logo img{height:38px}
 .mmh-nav,.mmh-act .mmh-cta,.mmh-act .mmh-acct{display:none}
 .mmh-act{margin-left:auto}
 .mmh-burger{display:flex}
 .mmh-panel{display:block;position:fixed;left:0;right:0;top:var(--mmh-top,64px);bottom:0;background:#fff;overflow-y:auto;padding:12px 18px 40px;transform:translateY(-8px);opacity:0;visibility:hidden;transition:opacity .18s,transform .18s,visibility .18s;z-index:998;border-top:1px solid var(--mm-line)}
 .mmh.menu-open .mmh-panel{opacity:1;visibility:visible;transform:none}
 .mmh-panel details{border-bottom:1px solid var(--mm-line)}
 .mmh-panel summary,.mmh-panel>a{display:flex;align-items:center;justify-content:space-between;padding:16px 4px;font:600 18px/1.2 Outfit,sans-serif;color:var(--mm-ink)!important;cursor:pointer;list-style:none}
 .mmh-panel>a{border-bottom:1px solid var(--mm-line)}
 .mmh-panel summary::-webkit-details-marker{display:none}
 .mmh-panel details[open] .chev{transform:rotate(180deg)}
 .mmh-panel .chev{width:18px;height:18px;transition:transform .2s}
 .mmh-panel details a{display:block;padding:10px 4px 10px 14px;font-size:16.5px;color:var(--mm-soft)!important}
 .mmh-panel details div{padding-bottom:10px}
 .mmh-panel .mmh-gr a{padding:0}
 .mmh-panel .mmh-cta{display:flex;justify-content:center;margin:22px 0 10px;padding:16px;font-size:17px}
 .mmh-panel .mmh-sec{display:flex;justify-content:center;padding:14px;border:2px solid var(--mm-teal);border-radius:999px;color:var(--mm-deep)!important;font:600 17px Outfit,sans-serif}
 body.mmh-lock{overflow:hidden}
}
@media (max-width:600px){.mmh-bar{font-size:13.5px}}
/* Side cart */
.mmc{position:fixed;inset:0;z-index:100000;visibility:hidden;font-family:Outfit,system-ui,sans-serif}
.mmc.open{visibility:visible}
.mmc-bg{position:absolute;inset:0;background:rgba(20,40,42,.38);opacity:0;transition:opacity .2s}
.mmc.open .mmc-bg{opacity:1}
.mmc-box{position:absolute;top:0;right:0;bottom:0;width:min(420px,100%);background:#fff;transform:translateX(100%);transition:transform .25s ease;display:flex;flex-direction:column;box-shadow:-10px 0 40px rgba(20,40,42,.18)}
.mmc.open .mmc-box{transform:none}
.mmc-hd{display:flex;align-items:center;justify-content:space-between;padding:20px 22px;border-bottom:1px solid var(--mm-line)}
.mmc-hd b{font-size:20px;font-weight:600;color:var(--mm-ink)}
.mmc-x{width:40px;height:40px;border-radius:50%;border:0;background:var(--mm-mist);cursor:pointer;font-size:22px;line-height:1;color:var(--mm-ink)}
.mmc-bd{flex:1;overflow-y:auto;padding:12px 22px 22px}
.mmc .woocommerce-mini-cart{list-style:none;margin:0;padding:0}
.mmc .woocommerce-mini-cart-item{position:relative;display:block;padding:14px 30px 14px 0;border-bottom:1px solid var(--mm-line);font-size:15px;line-height:1.35}
.mmc .woocommerce-mini-cart-item img{float:left;width:56px;height:auto;margin:0 12px 6px 0;border-radius:8px}
.mmc .woocommerce-mini-cart-item a{color:var(--mm-ink)!important;font-weight:500}
.mmc .woocommerce-mini-cart-item .remove{position:absolute;right:0;top:12px;font-size:20px;color:var(--mm-soft)!important}
.mmc .woocommerce-mini-cart-item .quantity{display:block;clear:none;color:var(--mm-soft);margin-top:4px}
.mmc .woocommerce-mini-cart-item::after{content:"";display:block;clear:both}
.mmc .woocommerce-mini-cart__total{display:flex;justify-content:space-between;font-size:17px;padding:16px 0;margin:0}
.mmc .woocommerce-mini-cart__buttons{display:grid;gap:10px;margin:0}
.mmc .woocommerce-mini-cart__buttons a{display:block;text-align:center;padding:14px;border-radius:999px;font-weight:600;font-size:16px;background:var(--mm-mist);color:var(--mm-deep)!important;border:0}
.mmc .woocommerce-mini-cart__buttons a.checkout{background:var(--mm-pink);color:#fff!important}
.mmc .woocommerce-mini-cart__empty-message{color:var(--mm-soft);text-align:center;padding:40px 0}
/* Footer */
.mmf{background:var(--mm-mist);border-top:1px solid var(--mm-line);margin-top:56px}
.mmf-news{max-width:1240px;margin:0 auto;padding:0 24px;transform:translateY(-36px)}
.mmf-card{background:var(--mm-deep);color:#fff;border-radius:22px;padding:28px 32px;display:grid;grid-template-columns:1fr 1.35fr;gap:28px;align-items:center;box-shadow:0 18px 40px rgba(31,64,66,.18);position:relative;overflow:hidden}
.mmf-card::after{content:"";position:absolute;right:-60px;top:-60px;width:200px;height:200px;border-radius:50%;background:rgba(119,205,208,.25)}
.mmf-card h3{font:600 24px/1.2 Outfit,sans-serif!important;color:#fff!important;margin:0 0 6px!important}
.mmf-card p{margin:0;font-size:15.5px;color:rgba(255,255,255,.85);line-height:1.45}
.mmf-form{display:grid;grid-template-columns:1fr 1.25fr .9fr auto;gap:10px;position:relative;z-index:1}
.mmf-form input,.mmf-form select{width:100%;height:50px;border:0;border-radius:12px;padding:0 14px;font:500 15.5px Outfit,sans-serif;color:var(--mm-ink);background:#fff;margin:0;box-shadow:none}
.mmf-form select{appearance:auto}
.mmf-form button{height:50px;border:0;border-radius:12px;padding:0 22px;background:var(--mm-yellow);color:#4a3f00;font:700 15.5px Outfit,sans-serif;cursor:pointer;transition:transform .15s,box-shadow .15s}
.mmf-form button:hover{transform:translateY(-1px);box-shadow:0 8px 18px rgba(0,0,0,.18)}
.mmf-ok{display:none;font-weight:600;position:relative;z-index:1}
.mmf-in{max-width:1240px;margin:0 auto;padding:4px 24px 36px;display:grid;grid-template-columns:1.4fr 1fr 1fr 1fr;gap:36px}
.mmf-brand img{height:46px;width:auto;display:block;margin-bottom:14px;mix-blend-mode:multiply}
.mmf-brand p{margin:0 0 16px;font-size:15px;line-height:1.5;color:var(--mm-soft);max-width:300px}
.mmf-soc{display:flex;gap:8px}
.mmf-soc a{width:40px;height:40px;border-radius:50%;background:#fff;border:1px solid var(--mm-line);display:flex;align-items:center;justify-content:center;color:var(--mm-deep)!important;transition:background .15s,color .15s,border-color .15s}
.mmf-soc a:hover{background:var(--mm-deep);border-color:var(--mm-deep);color:#fff!important}
.mmf-soc svg{width:18px;height:18px}
.mmf h4{font:600 14px/1 Outfit,sans-serif!important;letter-spacing:.08em;text-transform:uppercase;color:var(--mm-deep)!important;margin:6px 0 16px!important}
.mmf ul{list-style:none;margin:0;padding:0}
.mmf li{margin:0 0 11px}
.mmf-col a{color:var(--mm-ink)!important;font-size:15.5px;transition:color .15s}
.mmf-col a:hover{color:var(--mm-pink)!important}
.mmf-bot{border-top:1px solid var(--mm-line)}
.mmf-bot div{max-width:1240px;margin:0 auto;padding:18px 24px;display:flex;flex-wrap:wrap;justify-content:space-between;gap:10px 22px;font-size:14px;color:var(--mm-soft)}
.mmf-bot nav{display:flex;flex-wrap:wrap;gap:6px 20px}
.mmf-bot a{color:var(--mm-soft)!important}
.mmf-bot a:hover{color:var(--mm-deep)!important}
@media (max-width:980px){.mmf-card{grid-template-columns:1fr}.mmf-in{grid-template-columns:1fr 1fr;gap:28px}.mmf-brand{grid-column:1/-1}}
@media (max-width:640px){.mmf-news{padding:0 14px}.mmf-card{padding:24px 20px;border-radius:18px}.mmf-form{grid-template-columns:1fr}.mmf-in{padding:0 20px 28px;gap:24px}.mmf-bot div{flex-direction:column}}
@media (prefers-reduced-motion:reduce){.mmh *,.mmf *,.mmc *{transition:none!important}}
</style>
	<?php
}, 50 );

function mmmd_chrome_svg( $name ) {
	$p = array(
		'chev'  => '<svg class="chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>',
		'user'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 4.5-6 8-6s6.5 2 8 6"/></svg>',
		'bag'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 7h12l1 14H5L6 7z"/><path d="M9 10V6a3 3 0 0 1 6 0v4"/></svg>',
		'menu'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>',
		'close' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg>',
		'fb'    => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M14 8h3V4h-3c-2.8 0-4.5 1.8-4.5 4.6V11H7v4h2.5v9h4v-9h3l.6-4h-3.6V9c0-.6.4-1 1-1z"/></svg>',
		'ig'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".8" fill="currentColor"/></svg>',
		'yt'    => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M22 8.2a3 3 0 0 0-2.1-2.1C18 5.6 12 5.6 12 5.6s-6 0-7.9.5A3 3 0 0 0 2 8.2 31 31 0 0 0 1.6 12c0 1.3.1 2.6.4 3.8a3 3 0 0 0 2.1 2.1c1.9.5 7.9.5 7.9.5s6 0 7.9-.5a3 3 0 0 0 2.1-2.1c.3-1.2.4-2.5.4-3.8s-.1-2.6-.4-3.8zM10 15.2V8.8l5.2 3.2-5.2 3.2z"/></svg>',
		'mail'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>',
	);
	return isset( $p[ $name ] ) ? $p[ $name ] : '';
}

function mmmd_chrome_menu() {
	$l   = mmmd_chrome_links();
	$sub = mmmd_chrome_is_sub();
	$shop = array(
		array( 'All resources', 'Search and filter everything', $l['shop'] ),
		array( 'Benchmark Advance', 'Slides, companions, word work and more', $l['shop'] . '?_subject_dd=benchmark-advance-resources' ),
		function_exists( 'mmrd_block_url' ) && mmrd_block_url() ? array( 'A typical day of Benchmark', 'How it all fits in 90 minutes', mmrd_block_url() ) : null,
		array( 'Literacy', 'Phonics, morphology, reading response', $l['shop'] . '?_subject_dd=literacy-teaching-resources' ),
		array( 'Math games', 'Games for every standard, Grades 1 to 5', home_url( '/math-groups-made-easy/' ) ),
		array( 'All math', 'Games, digital practice and diagnostics', $l['shop'] . '?_subject_dd=math-teaching-resources' ),
		array( 'Bundles', 'Save with unit and grade bundles', $l['shop'] . '?_benchmark_advance=benchmark-bundles' ),
		'grades',
	);
	$shop = array_values( array_filter( $shop ) );
	$blog = array(
		array( 'All posts', '', $l['blog'] ),
		array( 'Benchmark Advance', '', home_url( '/category/benchmark-advance/' ) ),
		array( 'Unit Breakdowns', '', home_url( '/category/benchmark-advance/unit-breakdowns/' ) ),
		array( 'Fitting It All In', '', home_url( '/category/benchmark-advance/fitting-it-all-in/' ) ),
		array( 'Small Groups', '', home_url( '/tag/benchmark-small-groups/' ) ),
		array( 'Science of Reading', '', home_url( '/category/literacy/the-science-of-reading/' ) ),
		array( 'Writing', '', home_url( '/category/literacy/writing/' ) ),
		array( 'Math', '', home_url( '/category/math/' ) ),
		array( 'Organization + Tips', '', home_url( '/category/tips-and-organization/' ) ),
		array( 'Homeschool', '', home_url( '/category/homeschool/' ) ),
	);
	$mine = array(
		array( 'My Library', 'Everything for your grade', $l['library'] ),
		array( 'Teacher Tools', 'Planner, Center Builder, Classroom Display', $l['tools'] ),
		array( 'Rewards', 'Refer a friend, leave a review', $l['rewards'] ),
		array( 'My account', '', $l['account'] ),
	);
	return compact( 'shop', 'blog', 'mine', 'sub', 'l' );
}

function mmmd_chrome_drop( $items ) {
	$h = '';
	foreach ( $items as $i ) {
		if ( 'grades' === $i ) {
			$shop = mmmd_chrome_links()['shop'];
			$g    = array( 'K' => 'kindergarten', '1' => 'first-grade', '2' => 'second-grade-shop-by-grade-level', '3' => 'third-grade-shop-by-grade-level', '4' => 'fourth-grade-shop-by-grade-level', '5' => 'fifth-grade-shop-by-grade-level', '6' => 'sixth-grade' );
			$h   .= '<hr><span class="mmh-gl">Shop by grade</span><span class="mmh-gr">';
			foreach ( $g as $k => $v ) {
				$h .= '<a href="' . esc_url( $shop . '?_grade_dd=' . $v ) . '">' . esc_html( $k ) . '</a>';
			}
			$h .= '</span>';
			continue;
		}
		$h .= '<a href="' . esc_url( $i[2] ) . '">' . esc_html( $i[0] ) . ( $i[1] ? '<small>' . esc_html( $i[1] ) . '</small>' : '' ) . '</a>';
	}
	return $h;
}

add_action( 'wp_body_open', function () {
	if ( ! mmmd_chrome_on() ) {
		return;
	}
	$m   = mmmd_chrome_menu();
	$l   = $m['l'];
	$sub = $m['sub'];
	$req = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_unslash( $_SERVER['REQUEST_URI'] ) : ''; // phpcs:ignore
	$cur = function ( $u ) use ( $req ) {
		$p = (string) wp_parse_url( $u, PHP_URL_PATH );
		return ( $p && '/' !== $p && 0 === strpos( $req, $p ) ) ? ' cur' : '';
	};
	$n = mmmd_chrome_count();
	?>
<div class="mmh" id="mmh">
	<div class="mmh-bar"><?php if ( $sub ) : ?>Welcome back! Everything for your grade is waiting.<a href="<?php echo esc_url( $l['library'] ); ?>">Open my library &rarr;</a><?php else : ?>Every resource for your grade, one simple subscription.<a href="<?php echo esc_url( $l['sub'] ); ?>">See how it works &rarr;</a><?php endif; ?></div>
	<div class="mmh-main" id="mmh-main">
		<div class="mmh-in">
			<a class="mmh-logo" href="<?php echo esc_url( $l['home'] ); ?>" aria-label="Markers and Minions home"><img src="<?php echo esc_url( mmmd_chrome_logo() ); ?>" alt="Markers and Minions" width="192" height="46"></a>
			<ul class="mmh-nav">
				<li><button type="button" aria-expanded="false">Shop<?php echo mmmd_chrome_svg( 'chev' ); // phpcs:ignore ?></button><div class="mmh-drop"><?php echo mmmd_chrome_drop( $m['shop'] ); // phpcs:ignore ?></div></li>
				<?php if ( $sub ) : ?>
				<li><button type="button" aria-expanded="false">My Subscription<?php echo mmmd_chrome_svg( 'chev' ); // phpcs:ignore ?></button><div class="mmh-drop"><?php echo mmmd_chrome_drop( $m['mine'] ); // phpcs:ignore ?></div></li>
				<?php else : ?>
				<li><a class="<?php echo esc_attr( trim( $cur( $l['sub'] ) ) ); ?>" href="<?php echo esc_url( $l['sub'] ); ?>">Subscription</a></li>
				<?php endif; ?>
				<li><button type="button" aria-expanded="false">Blog<?php echo mmmd_chrome_svg( 'chev' ); // phpcs:ignore ?></button><div class="mmh-drop"><?php echo mmmd_chrome_drop( $m['blog'] ); // phpcs:ignore ?></div></li>
				<li><a class="<?php echo esc_attr( trim( $cur( $l['home_ed'] ) ) ); ?>" href="<?php echo esc_url( $l['home_ed'] ); ?>">Homeschool</a></li>
				<li><a href="<?php echo esc_url( $l['thinking'] ); ?>">The Thinking Space</a></li>
			</ul>
			<div class="mmh-act">
				<a class="mmh-ic mmh-acct" href="<?php echo esc_url( $l['account'] ); ?>" aria-label="My account" title="My account"><?php echo mmmd_chrome_svg( 'user' ); // phpcs:ignore ?></a>
				<a class="mmh-ic mmh-cart" href="<?php echo esc_url( $l['cart'] ); ?>" aria-label="Cart" title="Cart"><?php echo mmmd_chrome_svg( 'bag' ); // phpcs:ignore ?><span class="mmh-count<?php echo $n ? '' : ' zero'; ?>"><?php echo (int) $n; ?></span></a>
				<?php if ( $sub ) : ?>
				<a class="mmh-cta" href="<?php echo esc_url( $l['library'] ); ?>">My Library</a>
				<?php else : ?>
				<a class="mmh-cta" href="<?php echo esc_url( $l['shop'] ); ?>">Shop Resources</a>
				<?php endif; ?>
				<button type="button" class="mmh-ic mmh-burger" aria-label="Menu" aria-expanded="false"><?php echo mmmd_chrome_svg( 'menu' ); // phpcs:ignore ?></button>
			</div>
		</div>
	</div>
	<nav class="mmh-panel" aria-label="Menu">
		<?php if ( $sub ) : ?>
		<details open><summary>My Subscription<?php echo mmmd_chrome_svg( 'chev' ); // phpcs:ignore ?></summary><div><?php echo mmmd_chrome_drop( $m['mine'] ); // phpcs:ignore ?></div></details>
		<?php endif; ?>
		<details><summary>Shop<?php echo mmmd_chrome_svg( 'chev' ); // phpcs:ignore ?></summary><div><?php echo mmmd_chrome_drop( $m['shop'] ); // phpcs:ignore ?></div></details>
		<?php if ( ! $sub ) : ?><a href="<?php echo esc_url( $l['sub'] ); ?>">Subscription</a><?php endif; ?>
		<details><summary>Blog<?php echo mmmd_chrome_svg( 'chev' ); // phpcs:ignore ?></summary><div><?php echo mmmd_chrome_drop( $m['blog'] ); // phpcs:ignore ?></div></details>
		<a href="<?php echo esc_url( $l['home_ed'] ); ?>">Homeschool</a>
		<a href="<?php echo esc_url( $l['thinking'] ); ?>">The Thinking Space</a>
		<a href="<?php echo esc_url( $l['account'] ); ?>">My account</a>
		<?php if ( $sub ) : ?>
		<a class="mmh-cta" href="<?php echo esc_url( $l['library'] ); ?>">Open my library</a>
		<?php else : ?>
		<a class="mmh-cta" href="<?php echo esc_url( $l['shop'] ); ?>">Shop Resources</a>
		<a class="mmh-sec" href="<?php echo esc_url( $l['sub'] ); ?>">See the subscription</a>
		<?php endif; ?>
	</nav>
</div>
	<?php
}, 5 );

add_action( 'wp_footer', function () {
	if ( ! mmmd_chrome_on() ) {
		return;
	}
	$m   = mmmd_chrome_menu();
	$l   = $m['l'];
	$sub = $m['sub'];
	?>
<footer class="mmf" id="mmf">
<?php if ( function_exists( 'mmmd_pages_which' ) && 'homeschool' === mmmd_pages_which() ) : echo mmhs_footer_card(); /* phpcs:ignore */ elseif ( mmsf_is_math_page() ) : echo mmsf_math_footer_card(); /* phpcs:ignore */ else : ?>
	<div class="mmf-news">
		<div class="mmf-card">
			<div>
				<h3>Ideas for every Benchmark unit, in your inbox</h3>
				<p>Planning tips, freebies and what's new, written teacher to teacher.</p>
			</div>
			<form class="mmf-form" action="https://app.kit.com/forms/898233/subscriptions" method="post" target="mmf-kit">
				<input name="fields[first_name]" type="text" placeholder="First name" aria-label="First name" required>
				<input name="email_address" type="email" placeholder="Email" aria-label="Email" required>
				<select name="tags[]" aria-label="Grade I teach" required>
					<option value="">I teach...</option>
					<option value="1087237">Kindergarten</option><option value="1089179">1st grade</option><option value="1091053">2nd grade</option><option value="1092110">3rd grade</option><option value="1100911">4th grade</option><option value="1100915">5th grade</option><option value="1101344">6th grade</option><option value="1249236">7th grade</option>
				</select>
				<button type="submit">Sign me up</button>
			</form>
			<p class="mmf-ok" id="mmf-ok" role="status">You're in! Keep an eye on your inbox.</p>
			<iframe name="mmf-kit" title="Sign up" style="display:none" tabindex="-1"></iframe>
		</div>
	</div>
<?php endif; ?>
	<div class="mmf-in">
		<div class="mmf-brand">
			<img src="<?php echo esc_url( mmmd_chrome_logo() ); ?>" alt="Markers and Minions" width="192" height="46" loading="lazy">
			<p>Benchmark Advance resources and planning help from a teacher who's been there, so your week feels doable.</p>
			<div class="mmf-soc">
				<a href="https://www.facebook.com/markersandminions" aria-label="Facebook" target="_blank" rel="noopener"><?php echo mmmd_chrome_svg( 'fb' ); // phpcs:ignore ?></a>
				<a href="https://www.instagram.com/markersandminions/" aria-label="Instagram" target="_blank" rel="noopener"><?php echo mmmd_chrome_svg( 'ig' ); // phpcs:ignore ?></a>
				<a href="https://www.youtube.com/channel/UCc_IRLf3euyJI-9lazzvWCQ" aria-label="YouTube" target="_blank" rel="noopener"><?php echo mmmd_chrome_svg( 'yt' ); // phpcs:ignore ?></a>
				<a href="mailto:toluca@markersandminions.com" aria-label="Email"><?php echo mmmd_chrome_svg( 'mail' ); // phpcs:ignore ?></a>
			</div>
		</div>
		<div class="mmf-col">
			<h4>Shop</h4>
			<ul>
				<li><a href="<?php echo esc_url( $l['shop'] ); ?>">All resources</a></li>
				<li><a href="<?php echo esc_url( $l['sub'] ); ?>">The subscription</a></li>
				<li><a href="<?php echo esc_url( $l['tools'] ); ?>">Teacher Tools</a></li>
				<li><a href="<?php echo esc_url( $l['account'] ); ?>">My account</a></li>
			</ul>
		</div>
		<div class="mmf-col">
			<h4>Learn</h4>
			<ul>
				<li><a href="<?php echo esc_url( home_url( '/three-ways-to-structure-small-group-time-for-ela/' ) ); ?>">Structuring small groups</a></li>
				<li><a href="<?php echo esc_url( home_url( '/category/benchmark-advance/unit-breakdowns/' ) ); ?>">Anchor charts by unit</a></li>
				<li><a href="<?php echo esc_url( home_url( '/supporting-struggling-readers/' ) ); ?>">Supporting struggling readers</a></li>
				<li><a href="<?php echo esc_url( home_url( '/tag/ela-centers/' ) ); ?>">ELA centers</a></li>
				<li><a href="<?php echo esc_url( $l['blog'] ); ?>">All blog posts</a></li>
			</ul>
		</div>
		<div class="mmf-col">
			<h4>Community</h4>
			<ul>
				<li><a href="<?php echo esc_url( $l['thinking'] ); ?>">The Thinking Space</a></li>
				<li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>">About Toluca</a></li>
				<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact</a></li>
			</ul>
		</div>
	</div>
	<div class="mmf-bot"><div>
		<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Markers and Minions. All rights reserved.</span>
		<nav aria-label="Legal">
			<a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy Policy</a>
			<a href="<?php echo esc_url( home_url( '/website-terms-of-use/' ) ); ?>">Website Terms of Use</a>
			<a href="<?php echo esc_url( home_url( '/disclaimers/' ) ); ?>">Disclaimers</a>
		</nav>
	</div></div>
</footer>
<div class="mmc" id="mmc" aria-hidden="true">
	<div class="mmc-bg" data-close></div>
	<aside class="mmc-box" role="dialog" aria-label="Your cart">
		<div class="mmc-hd"><b>Your cart</b><button type="button" class="mmc-x" data-close aria-label="Close cart">&times;</button></div>
		<div class="mmc-bd"><div class="widget_shopping_cart_content"><?php if ( function_exists( 'woocommerce_mini_cart' ) ) { woocommerce_mini_cart(); } ?></div></div>
	</aside>
</div>
<script>
(function(){
 var H=document.getElementById('mmh'),M=document.getElementById('mmh-main'),F=document.querySelector('footer#mmf');
 if(!H||!F)return;
 /* footer sits at the bottom on short pages */
 function fit(){var prev=F.previousElementSibling;while(prev&&(/^(SCRIPT|STYLE|LINK|NOSCRIPT)$/.test(prev.tagName)||prev.offsetHeight===0))prev=prev.previousElementSibling;
  var site=document.getElementById('page')||document.querySelector('.site')||prev;if(!site)return;
  site.style.minHeight='';var gap=window.innerHeight-document.documentElement.scrollHeight;
  if(gap>0)site.style.minHeight=(site.offsetHeight+gap)+'px';}
 window.addEventListener('load',fit);window.addEventListener('resize',fit);setTimeout(fit,600);
 /* sticky: the slim top bar scrolls away, the main row stays */
 function stick(){var ab=document.getElementById('wpadminbar'),off=ab&&getComputedStyle(ab).position==='fixed'?ab.offsetHeight:0;H.style.setProperty('--mmh-stick',(off-H.querySelector('.mmh-bar').offsetHeight)+'px')}
 stick();window.addEventListener('resize',stick);
 /* sticky shadow */
 window.addEventListener('scroll',function(){M.classList.toggle('scrolled',window.scrollY>10)},{passive:true});
 /* desktop dropdowns: click to toggle too */
 H.querySelectorAll('.mmh-nav>li>button').forEach(function(b){b.addEventListener('click',function(e){var li=b.parentNode,o=!li.classList.contains('open');H.querySelectorAll('.mmh-nav>li.open').forEach(function(x){x.classList.remove('open');x.firstElementChild.setAttribute('aria-expanded','false')});if(o){li.classList.add('open');b.setAttribute('aria-expanded','true')}e.stopPropagation()})});
 document.addEventListener('click',function(){H.querySelectorAll('.mmh-nav>li.open').forEach(function(x){x.classList.remove('open')})});
 /* mobile menu */
 var bg=H.querySelector('.mmh-burger');
 function setTop(){var r=M.getBoundingClientRect();H.style.setProperty('--mmh-top',Math.max(0,r.bottom)+'px')}
 bg.addEventListener('click',function(){var o=!H.classList.contains('menu-open');setTop();H.classList.toggle('menu-open',o);document.body.classList.toggle('mmh-lock',o);bg.setAttribute('aria-expanded',o?'true':'false');bg.innerHTML=o?<?php echo wp_json_encode( mmmd_chrome_svg( 'close' ) ); ?>:<?php echo wp_json_encode( mmmd_chrome_svg( 'menu' ) ); ?>});
 /* side cart */
 var C=document.getElementById('mmc');
 function openCart(){C.classList.add('open');C.setAttribute('aria-hidden','false')}
 function closeCart(){C.classList.remove('open');C.setAttribute('aria-hidden','true')}
 C.querySelectorAll('[data-close]').forEach(function(x){x.addEventListener('click',closeCart)});
 document.addEventListener('keydown',function(e){if(e.key==='Escape')closeCart()});
 H.querySelector('.mmh-cart').addEventListener('click',function(e){if(window.innerWidth>0){e.preventDefault();openCart()}});
 if(window.jQuery){jQuery(document.body).on('added_to_cart',function(){openCart()})}
 /* newsletter */
 var fm=F.querySelector('.mmf-form');if(fm)fm.addEventListener('submit',function(e){var o=document.getElementById('mmf-ok'),b=fm.querySelector('button'),v=function(n){return fm.elements[n].value.trim()},say=function(t){o.textContent=t;o.style.display='block'};if(!window.mmKitJoin)return;e.preventDefault();b.disabled=true;b.textContent='One moment...';window.mmKitJoin(898233,v('email_address'),v('fields[first_name]'),v('tags[]')).then(function(){fm.style.display='none';say("You're in! Keep an eye on your inbox.")},function(w){b.disabled=false;b.textContent='Sign me up';say(w==='email'?"That email doesn't look right. Can you check it?":"That didn't go through. Please try again.")})});
})();
</script>
	<?php
}, 5 );
