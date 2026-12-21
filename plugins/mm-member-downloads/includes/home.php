<?php
/**
 * New home page: [mm_home] shortcode. Put it alone on a page (no Elementor) and set that page as the front page.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mmmd_home_is_page() {
	if ( ! is_singular() ) {
		return false;
	}
	$p = get_post();
	return $p && has_shortcode( $p->post_content, 'mm_home' );
}

add_filter( 'body_class', function ( $c ) {
	if ( mmmd_home_is_page() ) {
		$c[] = 'mm-home';
	}
	return $c;
} );

add_action( 'wp_head', function () {
	if ( ! mmmd_home_is_page() && ! ( function_exists( 'mmmd_trial_is_page' ) && mmmd_trial_is_page() ) ) {
		return;
	}
	echo '<style>body.mm-home .entry-header,body.mm-home .page-header,body.mm-home #right-sidebar,body.mm-home #left-sidebar,body.mm-home .comments-area{display:none!important}body.mm-home .site.grid-container,body.mm-home .container.grid-container,body.mm-home #page{max-width:none!important;width:100%!important;padding:0!important}body.mm-home #primary,body.mm-home .content-area{width:100%!important;float:none!important;margin:0!important;padding:0!important}body.mm-home .inside-article,body.mm-home .site-main,body.mm-home article{padding:0!important;margin:0!important;background:none!important;box-shadow:none!important;border:0!important}body.mm-home .entry-content{margin:0!important}body.mm-home .site-content{padding:0!important;display:block!important}body.mm-home .elementor-widget-theme-page-title{display:none!important}body.mm-home .mmhm{width:100vw;max-width:100vw;margin-left:calc(50% - 50vw)!important;margin-right:calc(50% - 50vw)!important}</style>';
}, 60 );

add_shortcode( 'mm_home', function () {
	$up   = content_url( '/uploads/' );
	$shop = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
	$sub  = function_exists( 'mmmd_get' ) && mmmd_get( 'membership_url' ) ? (string) mmmd_get( 'membership_url' ) : home_url( '/subscription/' );
	$g    = array( 'K' => 'kindergarten', '1' => 'first-grade', '2' => 'second-grade-shop-by-grade-level', '3' => 'third-grade-shop-by-grade-level', '4' => 'fourth-grade-shop-by-grade-level', '5' => 'fifth-grade-shop-by-grade-level', '6' => 'sixth-grade' );
	$gr   = '';
	foreach ( $g as $k => $v ) {
		$gr .= '<a href="' . esc_url( $shop . '?_grade_dd=' . $v ) . '">' . esc_html( $k ) . '</a>';
	}
	$cat = home_url( '/product-category/benchmark-advance-resources/' );
	$rep = array(
		'{{SHOP}}'         => esc_url( $shop ),
		'{{SUB}}'          => esc_url( $sub ),
		'{{THINK}}'        => 'https://markersandminions.com/thinking-space/',
		'{{IMG_PASSAGE}}'  => esc_url( $up . '2026/10/hero-paper-passage.webp' ),
		'{{IMG_PAMPHLET}}' => esc_url( $up . '2026/10/hero-paper-pamphlet.webp' ),
		'{{PRODUCTS}}'     => '<div class="mmhm-scroll">' . do_shortcode( '[products limit="10" columns="4" orderby="popularity"]' ) . '</div>',
		'{{CAT_CRC}}'      => esc_url( $cat . 'benchmark-close-reading-companions/' ),
		'{{CAT_PFM}}'      => esc_url( $cat . 'benchmark-planned-for-me/' ),
		'{{CAT_SLIDES}}'   => esc_url( $cat . 'benchmark-teaching-slides/' ),
		'{{CAT_WW}}'       => esc_url( $cat . 'benchmark-word-work-pamphlets/' ),
		'{{IMG_CRC}}'      => esc_url( $up . '2026/01/Close-Reading-Companions.png' ),
		'{{IMG_PFM}}'      => esc_url( $up . '2026/01/Planned-For-Me.png' ),
		'{{IMG_SLIDES}}'   => esc_url( $up . '2026/01/Teaching-Slides.png' ),
		'{{IMG_WW}}'       => esc_url( $up . '2026/01/Word-Work.png' ),
		'{{IMG_TESTI}}'    => esc_url( $up . '2026/01/testimonial.jpg' ),
		'{{GRADES}}'       => $gr,
		'{{SCHOOLS}}'      => esc_url( add_query_arg( array( 'utm_source' => 'website', 'utm_medium' => 'homepage', 'utm_campaign' => 'school_orders' ), home_url( '/school-orders/' ) ) ),
		'{{FINDER}}'       => function_exists( 'mmmd_finder_html' ) ? '<section class="sec mmf-home"><div class="wrap">' . mmmd_finder_html() . '</div></section>' : '',
	);
	$html = (string) file_get_contents( __DIR__ . '/home-view.html' );
	return strtr( $html, $rep );
} );

/* Best Sellers row: 10 best sellers drift slowly sideways, pause on hover, stay still for reduced motion. */
add_action( 'wp_footer', function () {
	if ( ! mmmd_home_is_page() ) {
		return;
	}
	echo '<script>(function(){if(window.matchMedia&&window.matchMedia("(prefers-reduced-motion: reduce)").matches){return;}document.querySelectorAll(".mmhm-scroll ul.products").forEach(function(ul){var items=Array.prototype.slice.call(ul.children);if(items.length<2){return;}items.forEach(function(li){var c=li.cloneNode(true);c.setAttribute("aria-hidden","true");c.querySelectorAll("a,button,input").forEach(function(el){el.setAttribute("tabindex","-1");});c.querySelectorAll("img[data-src]").forEach(function(img){img.src=img.getAttribute("data-src");if(img.getAttribute("data-srcset")){img.srcset=img.getAttribute("data-srcset");}});ul.appendChild(c);});ul.closest(".mmhm-scroll").classList.add("mmhm-on");});})();</script>';
}, 50 );
