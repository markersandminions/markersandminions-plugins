<?php
/**
 * Keeps older pages and blog posts from looking outdated, without editing the posts themselves.
 * Everything here happens as the page is shown, so turning this file off puts every page back the way it was.
 *
 * 1. Old pages that point to things that no longer exist send visitors somewhere current.
 * 2. Inside posts and pages: Teachers Pay Teachers buttons and links come out, old Kajabi links
 *    point to their current home, and a few sentences that mention TpT are reworded.
 * 3. Every blog post ends with a short card about the subscription and the free trial.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mmmd_refresh_redirects() {
	return array(
		'benchmark-advance-catalog'                 => '/shop/',
		'benchmark-resources-catalog'               => '/shop/',
		'benchmark-advance/closereadingcompanions'  => '/shop/?_benchmark_advance=benchmark-close-reading-companions',
		'shop/writing-booklets'                     => '/shop/?_benchmark_advance=benchmark-writing-booklets',
		'shop/tpt-shop'                             => '/shop/',
		'benchmark2021'                             => '/shop/',
		'blackfriday2019'                           => '/shop/',
		'its-markers-and-minionss-birthday'         => '/shop/',
		'new-year-flash-sale'                       => '/shop/',
		'content-community-manager'                 => '/about/',
		'resource-creation-team-member'             => '/about/',
		'watch-me-teach'                            => '/about/',
		'distance-learning'                         => '/blog/',
		'distance-learning-2'                       => '/blog/',
		'workshops'                                 => '/',
		'home'                                      => '/',
		'home-2'                                    => '/',
		'new-home'                                  => '/',
		'markers-and-minions-freebie-vault'         => '/five-days-of-ba-freebies/',
	);
}

add_action( 'template_redirect', function () {
	if ( is_admin() || is_front_page() || isset( $_GET['mm_keep'] ) || isset( $_GET['elementor-preview'] ) ) { // phpcs:ignore
		return;
	}
	$path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/' ); // phpcs:ignore
	$map  = mmmd_refresh_redirects();
	if ( '' !== $path && isset( $map[ $path ] ) ) {
		wp_safe_redirect( home_url( $map[ $path ] ), 301 );
		exit;
	}
}, 1 );

/* ---- Inside posts and pages --------------------------------------------- */

function mmmd_refresh_content( $html ) {
	if ( ! is_string( $html ) || '' === $html || is_admin() || ! ( is_singular( 'post' ) || is_singular( 'page' ) ) ) {
		return $html;
	}
	// "Follow me on TpT" button images.
	$html = preg_replace( '#<figure[^>]*>\s*<a[^>]+teacherspayteachers\.com[^>]*>\s*<img[^>]+Teachers-Pay-Teachers-Button[^>]*>\s*</a>\s*(?:<figcaption.*?</figcaption>\s*)?</figure>#is', '', $html );

	// The printing help page: send people to Toluca instead of TpT support.
	$html = preg_replace(
		'#<p([^>]*)>If you are still running into issues and if you purchased the resource off of Teachers Pay Teachers.*?</p>#is',
		'<p$1>Still running into trouble? Email me at <a href="mailto:toluca@markersandminions.com">toluca@markersandminions.com</a> and I&#8217;ll help you get it printed.</p>',
		$html
	);

	// Links that now have a home on this site.
	$swap = array(
		'#https?://(?:https//)?(?:www\.)?teacherspayteachers\.com/Store/Markers-And-Minions/Category/Digital-Word-Work[^"\']*#i' => home_url( '/shop/?_benchmark_advance=benchmark-digital-word-work' ),
		'#https?://markers-and-minions\.mykajabi\.com/(?:fitting-it-all-in-course|benchmark-course-waitlist|pl/2147504276)[^"\']*#i' => home_url( '/fitting-it-all-in-using-benchmark-advance/' ),
		'#https?://markers-and-minions\.mykajabi\.com/(?:store|markers-and-minions-membership)[^"\']*#i' => home_url( '/subscription/' ),
	);
	foreach ( $swap as $re => $to ) {
		$html = preg_replace( $re, esc_url( $to ), $html );
	}

	// Any other TpT or Kajabi link: keep the words, drop the link.
	$html = preg_replace( '#<a\s[^>]*href=["\'][^"\']*(?:teacherspayteachers\.com|mykajabi\.com)[^"\']*["\'][^>]*>(.*?)</a>#is', '$1', $html );

	// A few sentences that mention TpT.
	$html = strtr(
		$html,
		array(
			'>&nbsp;TPT shop</a>'                    => '>&nbsp;shop</a>',
			'><strong> TPT shop</strong></a>'        => '><strong> shop</strong></a>',
			'download them here from TpT'            => 'download them here',
			'stock up during TpT’s site-wide sales.' => 'stock up during big font sales.',
			'stock up during TpT&#8217;s site-wide sales.' => 'stock up during big font sales.',
		)
	);
	return $html;
}
add_filter( 'the_content', 'mmmd_refresh_content', 120 );
add_filter( 'elementor/widget/render_content', 'mmmd_refresh_content', 120 );

/* ---- The card at the end of every blog post ------------------------------ */

add_filter( 'the_content', function ( $html ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() || false !== strpos( $html, 'mmrf-card' ) ) {
		return $html;
	}
	$sub  = esc_url( home_url( '/subscription/?utm_source=website&utm_medium=blog_post&utm_campaign=subscription' ) );
	$try  = esc_url( home_url( '/try/?utm_source=website&utm_medium=blog_post&utm_campaign=free_trial' ) );
	$card = '<div class="mmrf-card"><div class="mmrf-k">The Markers and Minions Subscription</div>'
		. '<div class="mmrf-h">Every resource for your grade, in one place.</div>'
		. '<p>Close reading, word work, spelling, writing and more for grades 1 to 5, plus the Weekly Planner, Center Builder and Classroom Display. From $19 a month, cancel anytime.</p>'
		. '<div class="mmrf-b"><a class="mmrf-go" href="' . $sub . '">See what&#8217;s included</a><a class="mmrf-try" href="' . $try . '">Try it free for 3 days</a></div></div>';
	return $html . $card;
}, 130 );

add_action( 'wp_head', function () {
	if ( ! is_singular( 'post' ) ) {
		return;
	}
	echo '<style>.mmrf-card{margin:40px 0 10px;padding:26px 24px;border-radius:18px;background:#EEF8F8;border:2px solid #cfe5e3;text-align:center}.mmrf-k{font-size:.78rem;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:#ED758A;margin:0 0 6px}.mmrf-h{font-size:1.35rem;font-weight:800;color:#1f2a2a;line-height:1.25;margin:0 0 8px}.mmrf-card p{margin:0 auto 16px!important;max-width:560px;color:#4a5b5b}.mmrf-b{display:flex;flex-wrap:wrap;gap:10px;justify-content:center}.mmrf-b a{display:inline-block;padding:11px 20px;border-radius:999px;font-weight:700;text-decoration:none!important}.mmrf-go{background:#397E83;color:#fff!important}.mmrf-try{background:#fff;color:#397E83!important;border:2px solid #397E83}</style>';
} );
