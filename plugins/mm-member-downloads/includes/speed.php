<?php
/**
 * Lighter pages: stop loading plugin files on pages that never use them.
 * Nothing changes on screen; each file still loads wherever it is needed.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mmmd_speed_page_text() {
	static $text = null;
	if ( null !== $text ) {
		return $text;
	}
	$text = '';
	if ( is_singular() ) {
		$id   = get_queried_object_id();
		$text = (string) get_post_field( 'post_content', $id ) . ' ' . (string) get_post_meta( $id, '_elementor_data', true );
	}
	return $text;
}

add_action( 'wp_enqueue_scripts', function () {
	if ( is_admin() ) {
		return;
	}
	$off = array();

	// Kit's editor buttons belong in the post editor, not on the public site.
	if ( ! current_user_can( 'edit_posts' ) ) {
		$off[] = 'convertkit-admin-quicktags';
	}

	$text  = mmmd_speed_page_text();
	$store = ( function_exists( 'is_woocommerce' ) && ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) );

	// YouTube embed plugin: only on pages that have a YouTube video.
	if ( ! preg_match( '/youtube|youtu\.be|embedyt/i', $text ) ) {
		array_push( $off, '__EPYT__style', '__ytprefs__', '__ytprefsfitvids__' );
	}
	// Media library gallery block: only on pages that use it.
	if ( false === stripos( $text, 'media-library-organizer' ) ) {
		array_push( $off, 'media-library-organizer-gallery-block', 'media-library-organizer-gallery-block-frontend' );
	}
	// Bundle and subscription add ons: only in the store.
	if ( ! $store ) {
		array_push( $off, 'woosb-frontend', 'wcsatt-css' );
	}

	foreach ( $off as $h ) {
		wp_dequeue_style( $h );
		wp_dequeue_script( $h );
	}
}, 999 );

/* ---------------------------------------------------------------------------
 * Faster first paint for ad visitors.
 * 1. Kit email forms (and the reCAPTCHA they pull in, about 700 KB) wait until the
 *    visitor scrolls, taps or moves the mouse. The forms still show up.
 * 2. The main product image loads right away at high priority instead of lazy loading.
 * 3. The comment reply script only loads where comments are used.
 * ------------------------------------------------------------------------- */

add_action( 'template_redirect', function () {
	if ( is_admin() || wp_doing_ajax() || is_feed() || 'GET' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || isset( $_GET['elementor-preview'] ) ) { // phpcs:ignore
		return;
	}
	ob_start( 'mmmd_speed_delay_kit' );
}, 1 );

function mmmd_speed_delay_kit( $html ) {
	if ( false === stripos( $html, 'kit.com/' ) || false === stripos( $html, '</body>' ) ) {
		return $html;
	}
	$n    = 0;
	$html = preg_replace_callback(
		'#<script\b([^>]*\bsrc="https://[^"]*\.kit\.com/[^"]*"[^>]*)></script>#i',
		function ( $m ) use ( &$n ) {
			$n++;
			$attrs = preg_replace( '#\bsrc="#', 'data-mmsrc="', $m[1] );
			$attrs = preg_replace( '#\btype="[^"]*"#', '', $attrs );
			return '<script type="mm/delay"' . $attrs . '></script>';
		},
		$html
	);
	if ( ! $n ) {
		return $html;
	}
	$js = '<script>(function(){var done=0;function go(){if(done)return;done=1;document.querySelectorAll(\'script[type="mm/delay"]\').forEach(function(o){var s=document.createElement("script");for(var i=0;i<o.attributes.length;i++){var a=o.attributes[i];if(a.name!=="type"&&a.name!=="data-mmsrc")s.setAttribute(a.name,a.value)}s.src=o.getAttribute("data-mmsrc");s.async=true;o.parentNode.replaceChild(s,o)})}["scroll","mousemove","touchstart","keydown","click"].forEach(function(e){window.addEventListener(e,go,{once:true,passive:true})});})();</script>';
	return str_ireplace( '</body>', $js . '</body>', $html );
}

// Main product image: no lazy loading, fetch it first.
add_filter( 'woocommerce_gallery_image_html_attachment_image_params', function ( $params, $attachment_id, $image_size, $main_image ) {
	if ( $main_image ) {
		$params['class']         = trim( ( $params['class'] ?? '' ) . ' no-lazyload skip-lazy' );
		$params['loading']       = 'eager';
		$params['fetchpriority'] = 'high';
	}
	return $params;
}, 10, 4 );

add_action( 'wp_enqueue_scripts', function () {
	if ( ! is_singular() || ! comments_open() || ! get_option( 'thread_comments' ) || ( function_exists( 'is_product' ) && is_product() ) ) {
		wp_dequeue_script( 'comment-reply' );
	}
}, 999 );

// The hover zoom on product images downloads the full size image (often 700 KB) on every visit.
add_action( 'wp', function () {
	if ( function_exists( 'is_product' ) && is_product() ) {
		remove_theme_support( 'wc-product-gallery-zoom' );
	}
}, 99 );

// WooCommerce hides the product image until its slider script runs. Show it right away.
add_action( 'wp_head', function () {
	if ( function_exists( 'is_product' ) && is_product() ) {
		echo '<style id="mm-gallery-now">.woocommerce-product-gallery{opacity:1!important}'
			// Reviews and extras sit early in the page source but show below the buy box on
			// phones. Keep them hidden until the buy box has loaded so nothing jumps.
			. '.elementor:not(:has(.mm-o11)) :is(.mm-o12,.mm-o13,.mm-o14){display:none!important}</style>';
	}
}, 1 );

/* ---------------------------------------------------------------------------
 * One font family. Poppins now draws with the Outfit file, so the site downloads
 * a single font file (preloaded) instead of Outfit from Google plus four Poppins files.
 * ------------------------------------------------------------------------- */
function mmmd_speed_font_url() {
	return content_url( '/uploads/elementor/google-fonts/fonts/outfit-qgyvz_mvcbenp4njtetq.woff2' );
}

add_action( 'wp_head', function () {
	$u = esc_url( mmmd_speed_font_url() );
	$f = 'font-weight:100 900;font-display:swap;src:url(' . $u . ') format("woff2")}';
	echo '<link rel="preload" href="' . $u . '" as="font" type="font/woff2" crossorigin>' . "\n";
	echo '<style id="mm-fonts">@font-face{font-family:Outfit;font-style:normal;' . $f
		. '@font-face{font-family:Poppins;font-style:normal;' . $f
		. '@font-face{font-family:Poppins;font-style:italic;' . $f . '</style>' . "\n";
}, 2 );

/* Styles a page never uses come out of the combined CSS file. */
function mmmd_speed_drop_styles() {
	if ( is_admin() ) {
		return;
	}
	wp_dequeue_style( 'elementor-gf-local-poppins' );
	if ( function_exists( 'is_cart' ) && ! is_cart() && ! is_checkout() ) {
		wp_dequeue_style( 'wc-blocks-checkout-style' );
	}
	if ( is_user_logged_in() || ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}
	// Product pages show no icon fonts, and the description has no block content.
	foreach ( array( 'elementor-icons', 'elementor-icons-shared-0', 'elementor-icons-fa-solid', 'elementor-icons-fa-brands', 'elementor-icons-fa-regular', 'font-awesome' ) as $h ) {
		wp_dequeue_style( $h );
	}
	if ( ! has_blocks( get_queried_object_id() ) ) {
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'global-styles' );
		wp_dequeue_style( 'classic-theme-styles' );
	}
}
add_action( 'wp_enqueue_scripts', 'mmmd_speed_drop_styles', 999 );
// Elementor adds its Poppins file late in the footer, so drop the tag itself.
add_filter( 'style_loader_tag', function ( $tag, $handle ) {
	return 'elementor-gf-local-poppins' === $handle && ! is_admin() ? '' : $tag;
}, 10, 2 );
add_action( 'wp_print_footer_scripts', 'mmmd_speed_drop_styles', 1 );
