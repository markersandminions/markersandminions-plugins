<?php
/**
 * Small site fixes from the December 24, 2026 website audit.
 *
 * 1. Old, empty or finished pages send visitors to a page that works. The old pages stay in WordPress,
 *    and adding ?mm_keep=1 to a link shows the old page.
 * 2. Signed out visitors to the subscriber tools get a sign in button and a free trial button.
 * 3. Product pages: newer teacher-author bio, and no empty "Reviews" heading.
 * 4. Space above titles that sat right under the menu, and room at the sides on phones.
 * 5. The math games page offers the math freebies in its footer.
 * 6. The All Access Bundles page (course members only) stays out of Google.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---- 1. Old pages ---------------------------------------------------------- */

function mmsf_redirects() {
	return array(
		'subscription-2'                                         => '/subscription/',
		'five-days-of-math-freebies'                             => '/math-freebies/',
		'2026-halftime-sale'                                     => '/shop/',
		'halftime-bundle-sale'                                   => '/shop/',
		'27751-2'                                                => '/shop/',
		'mm-planners'                                            => '/shop/',
		'google-classroom-made-simple'                           => '/shop/',
		'digital-organization-mini-crash-course'                 => '/shop/',
		'markers-and-minions-instagram'                          => '/links/',
		'foundational-skills-email-workshop'                     => '/five-days-of-ba-freebies/',
		'foundational-skills-email-workshop-opt-in-confirmation' => '/five-days-of-ba-freebies/',
		'ba-course-waitlist-confirmation'                        => '/',
		'course-waitlist-confirmed'                              => '/',
		'webinar-registration-confirmation'                      => '/',
	);
}

add_action( 'template_redirect', function () {
	if ( is_admin() || is_front_page() || isset( $_GET['mm_keep'] ) || isset( $_GET['elementor-preview'] ) || isset( $_GET['preview'] ) ) { // phpcs:ignore
		return;
	}
	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : ''; // phpcs:ignore
	$path = trim( (string) wp_parse_url( $uri, PHP_URL_PATH ), '/' );
	$map  = mmsf_redirects();
	if ( ! isset( $map[ $path ] ) ) {
		return;
	}
	$to    = 0 === strpos( $map[ $path ], 'http' ) ? $map[ $path ] : home_url( $map[ $path ] );
	$query = (string) wp_parse_url( $uri, PHP_URL_QUERY );
	if ( '' !== $query ) {
		$to .= '?' . $query; // Keeps ad and email tracking tags.
	}
	wp_redirect( esc_url_raw( $to ), 302, 'Markers and Minions' ); // phpcs:ignore -- the targets are the fixed list above.
	exit;
}, 0 );

/* ---- 2. Signed out visitors to the subscriber tools ------------------------- */

function mmsf_try_url( $from ) {
	return add_query_arg( array( 'utm_source' => 'website', 'utm_medium' => $from, 'utm_campaign' => 'free_trial' ), home_url( '/try/' ) );
}

function mmsf_gate( $title, $text, $from, $back ) {
	$login = add_query_arg( 'redirect_to', rawurlencode( $back ), wc_get_page_permalink( 'myaccount' ) );
	return '<style>.mmsf-gate{max-width:600px;margin:48px auto 72px;padding:36px 28px;border-radius:22px;background:#FBF6EF;text-align:center;font-family:Outfit,sans-serif;color:#1f2a2a}'
		. '.mmsf-gate h1{font:600 clamp(26px,4vw,34px)/1.2 Outfit,sans-serif!important;color:#145252!important;margin:0 0 10px!important}.mmsf-gate p{font-size:17px;line-height:1.5;margin:0 auto 22px;max-width:460px}'
		. '.mmsf-gate .b{display:flex;flex-wrap:wrap;gap:12px;justify-content:center}.mmsf-gate a{display:inline-block;padding:13px 26px;border-radius:999px;font-weight:700;font-size:16px;text-decoration:none!important;border:2px solid #145252}'
		. '.mmsf-gate a.go{background:#145252;color:#fff!important}.mmsf-gate a.in{background:#fff;color:#145252!important}@media(max-width:640px){.mmsf-gate{margin:32px 16px 48px}}</style>'
		. '<div class="mmsf-gate"><h1>' . esc_html( $title ) . '</h1><p>' . esc_html( $text ) . '</p><div class="b">'
		. '<a class="go" href="' . esc_url( mmsf_try_url( $from ) ) . '">Try it free for 3 days</a>'
		. '<a class="in" href="' . esc_url( $login ) . '">I&#8217;m a subscriber, sign in</a></div></div>';
}

/* ---- 3. Product pages ------------------------------------------------------- */

add_filter( 'do_shortcode_tag', function ( $html ) {
	if ( ! is_string( $html ) || ! is_product() ) {
		return $html;
	}
	if ( false !== strpos( $html, 'Queen of Benchmark Advance resources' ) ) {
		$html = preg_replace(
			'#<p>Queen of Benchmark Advance resources.*?</p>#s',
			'<p>Literacy resources for K through 6 teachers who want every piece of the week to fit together: word work, close reading, writing, spelling and planning tools. Specializing in resources for the Benchmark Advance curriculum. Created by a former 2nd and 3rd grade teacher and homeschool mom with 13 years in education.</p>',
			$html
		);
	}
	// Only the heading and nothing under it.
	if ( false !== strpos( $html, 'id="mm-reviews"' ) ) {
		$html = preg_replace( '#<div class="mm-rv" id="mm-reviews">\s*<h2 class="mm-sec">Reviews</h2>\s*</div>#', '', $html );
	}
	return $html;
}, 99 );

/* ---- 4. Space above titles -------------------------------------------------- */

add_action( 'wp_head', function () {
	if ( ! is_page( array( 'faq', 'contact', 'schools', 'videos', 'teacher-tools', 'fitting-it-all-in-using-benchmark-advance', 'all-access-bundles', 'reading-intervention-bundle', 'freebie-word-work', 'freebie-close-reading', 'freebie-planned-for-me', 'freebie-teaching-slides', 'freebie-writing-booklets' ) ) ) {
		return;
	}
	echo '<style id="mm-sitefixes">body.page .elementor-location-single{padding-top:40px}@media(max-width:767px){body.page .elementor-location-single{padding-top:28px}}</style>';
	if ( is_page( array( 'faq', 'schools' ) ) ) {
		echo '<style>@media(max-width:767px){body.page .elementor-location-single{padding-left:20px;padding-right:20px;box-sizing:border-box}}</style>';
	}
}, 99 );

/* ---- 5. Math games page footer ---------------------------------------------- */

function mmsf_is_math_page() {
	if ( is_page( 'math-groups-made-easy' ) ) {
		return true;
	}
	return function_exists( 'is_product_category' ) && is_product_category( 'math-teaching-resources' ) && mmsf2_term_on( get_queried_object() );
}

function mmsf_math_footer_card() {
	return '<div class="mmf-news"><div class="mmf-card"><div><h3>Five days of math freebies</h3><p>Math resources you can try with your class this week, sent right to your inbox.</p></div>'
		. '<div style="position:relative;z-index:1"><a href="' . esc_url( home_url( '/math-freebies/?utm_source=website&utm_medium=math_page_footer&utm_campaign=math_freebies' ) ) . '" style="display:inline-block;background:#fff;color:#145252;font:700 16px/1.4 Outfit,sans-serif;padding:14px 28px;border-radius:999px;text-decoration:none">Send me the math freebies</a></div></div></div>';
}

/* ---- 6. Keep the course members' bundle page out of Google ------------------- */

add_filter( 'wp_robots', function ( $robots ) {
	if ( is_page( 'all-access-bundles' ) ) {
		unset( $robots['index'] );
		$robots['noindex'] = true;
	}
	return $robots;
}, 99 );
add_filter( 'wpseo_robots_array', function ( $robots ) {
	if ( is_page( 'all-access-bundles' ) ) {
		$robots['index'] = 'noindex';
	}
	return $robots;
}, 99 );

/**
 * Jan 1 2027: the Teaching Slides were redesigned. Three older pages still had the old First Grade bundle cover, so
 * this swaps in the cover the shop listing uses now (attachment 52056). Runs once; the old page data is kept in
 * _mm_before_new_slides_cover on each page.
 */
add_action( 'init', function () {
	if ( get_option( 'mm_new_slides_cover' ) || ! wp_attachment_is_image( 52056 ) ) {
		return;
	}
	update_option( 'mm_new_slides_cover', 1, true );
	global $wpdb;
	$new  = wp_get_attachment_url( 52056 );
	$rows = $wpdb->get_results( "SELECT m.post_id, m.meta_value FROM {$wpdb->postmeta} m JOIN {$wpdb->posts} p ON p.ID = m.post_id WHERE m.meta_key = '_elementor_data' AND p.post_type <> 'revision' AND m.meta_value LIKE '%BA-Teaching-Slides-Cover-Photos-63%'" ); // phpcs:ignore
	$done = array();
	foreach ( $rows as $r ) {
		$d = json_decode( $r->meta_value, true );
		if ( ! is_array( $d ) ) {
			continue;
		}
		$walk = function ( &$n ) use ( &$walk, $new ) {
			if ( ! is_array( $n ) ) {
				return;
			}
			if ( isset( $n['url'] ) && is_string( $n['url'] ) && false !== strpos( $n['url'], 'BA-Teaching-Slides-Cover-Photos-63' ) ) {
				$n['url'] = $new;
				if ( isset( $n['id'] ) ) {
					$n['id'] = 52056;
				}
			}
			foreach ( $n as &$c ) {
				$walk( $c );
			}
		};
		$walk( $d );
		update_post_meta( $r->post_id, '_mm_before_new_slides_cover', wp_slash( $r->meta_value ) );
		update_post_meta( $r->post_id, '_elementor_data', wp_slash( wp_json_encode( $d ) ) );
		delete_post_meta( $r->post_id, '_elementor_element_cache' );
		clean_post_cache( $r->post_id );
		$done[] = (int) $r->post_id;
	}
	update_option( 'mm_new_slides_cover', $done ? $done : 'none', true );
	if ( $done && class_exists( '\\Elementor\\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
}, 99 );
