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
		// Old unit bundles that are no longer sold: send each one to its grade on the units page.
		'product/benchmark-advance-unit-1-bundle-first-grade' => '/benchmark-advance-units/#grade-1',
		'product/benchmark-advance-unit-2-bundle-first-grade' => '/benchmark-advance-units/#grade-1',
		'product/benchmark-advance-unit-4-bundle-first-grade' => '/benchmark-advance-units/#grade-1',
		'product/benchmark-advance-unit-5-bundle-first-grade' => '/benchmark-advance-units/#grade-1',
		'product/benchmark-advance-unit-6-bundle-first-grade' => '/benchmark-advance-units/#grade-1',
		'product/benchmark-advance-unit-7-bundle-first-grade' => '/benchmark-advance-units/#grade-1',
		'product/benchmark-advance-unit-9-bundle-first-grade' => '/benchmark-advance-units/#grade-1',
		'product/benchmark-advance-unit-3-bundle-first-grade' => '/benchmark-advance-units/#grade-1',
		'product/benchmark-advance-unit-8-bundle-first-grade' => '/benchmark-advance-units/#grade-1',
		'product/benchmark-advance-unit-10-bundle-first-grade' => '/benchmark-advance-units/#grade-1',
		'product/benchmark-advance-unit-2-bundle-second-grade' => '/benchmark-advance-units/#grade-2',
		'product/benchmark-advance-unit-3-bundle-second-grade' => '/benchmark-advance-units/#grade-2',
		'product/benchmark-advance-unit-4-bundle-second-grade' => '/benchmark-advance-units/#grade-2',
		'product/benchmark-advance-unit-5-bundle-second-grade' => '/benchmark-advance-units/#grade-2',
		'product/benchmark-advance-unit-6-bundle-second-grade' => '/benchmark-advance-units/#grade-2',
		'product/benchmark-advance-unit-7-bundle-second-grade' => '/benchmark-advance-units/#grade-2',
		'product/benchmark-advance-unit-1-bundle-second-grade' => '/benchmark-advance-units/#grade-2',
		'product/benchmark-advance-unit-8-bundle-second-grade' => '/benchmark-advance-units/#grade-2',
		'product/benchmark-advance-unit-9-bundle-second-grade' => '/benchmark-advance-units/#grade-2',
		'product/benchmark-advance-unit-10-bundle-second-grade' => '/benchmark-advance-units/#grade-2',
		'product/benchmark-advance-unit-1-bundle-third-grade' => '/benchmark-advance-units/#grade-3',
		'product/benchmark-advance-unit-2-bundle-third-grade' => '/benchmark-advance-units/#grade-3',
		'product/benchmark-advance-unit-3-bundle-third-grade' => '/benchmark-advance-units/#grade-3',
		'product/benchmark-advance-unit-4-bundle-third-grade' => '/benchmark-advance-units/#grade-3',
		'product/benchmark-advance-unit-5-bundle-third-grade' => '/benchmark-advance-units/#grade-3',
		'product/benchmark-advance-unit-6-bundle-third-grade' => '/benchmark-advance-units/#grade-3',
		'product/benchmark-advance-unit-8-bundle-third-grade' => '/benchmark-advance-units/#grade-3',
		'product/benchmark-advance-unit-7-bundle-third-grade' => '/benchmark-advance-units/#grade-3',
		'product/benchmark-advance-unit-9-bundle-third-grade' => '/benchmark-advance-units/#grade-3',
		'product/benchmark-advance-unit-10-bundle-third-grade' => '/benchmark-advance-units/#grade-3',
		'product/benchmark-advance-unit-1-bundle-fourth-grade' => '/benchmark-advance-units/#grade-4',
		'product/benchmark-advance-unit-4-bundle-fourth-grade' => '/benchmark-advance-units/#grade-4',
		'product/benchmark-advance-unit-5-bundle-fourth-grade' => '/benchmark-advance-units/#grade-4',
		'product/benchmark-advance-unit-6-bundle-fourth-grade' => '/benchmark-advance-units/#grade-4',
		'product/benchmark-advance-unit-8-bundle-fourth-grade' => '/benchmark-advance-units/#grade-4',
		'product/benchmark-advance-unit-2-bundle-fourth-grade' => '/benchmark-advance-units/#grade-4',
		'product/benchmark-advance-unit-3-bundle-fourth-grade' => '/benchmark-advance-units/#grade-4',
		'product/benchmark-advance-unit-7-bundle-fourth-grade' => '/benchmark-advance-units/#grade-4',
		'product/benchmark-advance-unit-9-bundle-fourth-grade' => '/benchmark-advance-units/#grade-4',
		'product/benchmark-advance-unit-10-bundle-fourth-grade' => '/benchmark-advance-units/#grade-4',
		'product/benchmark-advance-unit-1-bundle-fifth-grade' => '/benchmark-advance-units/#grade-5',
		'product/benchmark-advance-unit-2-bundle-fifth-grade' => '/benchmark-advance-units/#grade-5',
		'product/benchmark-advance-unit-3-bundle-fifth-grade' => '/benchmark-advance-units/#grade-5',
		'product/benchmark-advance-unit-7-bundle-fifth-grade' => '/benchmark-advance-units/#grade-5',
		'product/benchmark-advance-unit-8-bundle-fifth-grade' => '/benchmark-advance-units/#grade-5',
		'product/benchmark-advance-unit-4-bundle-fifth-grade' => '/benchmark-advance-units/#grade-5',
		'product/benchmark-advance-unit-5-bundle-fifth-grade' => '/benchmark-advance-units/#grade-5',
		'product/benchmark-advance-unit-6-bundle-fifth-grade' => '/benchmark-advance-units/#grade-5',
		'product/benchmark-advance-unit-9-bundle-fifth-grade' => '/benchmark-advance-units/#grade-5',
		'product/benchmark-advance-unit-10-bundle-fifth-grade' => '/benchmark-advance-units/#grade-5',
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
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() || false !== strpos( $html, 'mmrf-card' ) || mmmd_is_homeschool_post() ) {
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

/* ---- Homeschool posts: sign up box and Daily Quest card ------------------ */
// These posts are for parents, so they skip the teacher subscription card (130 above),
// the small in-post Daily Quest card and the footer's teacher email form.

function mmmd_is_homeschool_post() {
	return is_singular( 'post' ) && has_category( 'homeschool', get_queried_object_id() );
}

add_filter( 'the_content', function ( $html ) {
	if ( ! mmmd_is_homeschool_post() || ! in_the_loop() || ! is_main_query() || false !== strpos( $html, 'mmhs-box' ) ) {
		return $html;
	}
	$join = esc_url( home_url( '/homeschool/?utm_source=website&utm_medium=blog_post&utm_campaign=homeschool_signup#mmhs-join' ) );
	$dq   = esc_url( home_url( '/daily-quest-for-families/?utm_source=website&utm_medium=blog_post&utm_campaign=daily_quest' ) );
	$img  = esc_url( content_url( '/uploads/2026/12/dq-kid-home.jpg' ) );
	return $html . '<div class="mmhs-box"><div class="mmhs-box-h">Homeschooling too?</div>'
		. '<div class="mmhs-box-t">Let&#8217;s keep in touch! I&#8217;ll share what we&#8217;re working on at our house, the fun units we&#8217;re doing, and the lessons I&#8217;m trying out with my girls.</div>'
		. '<a class="mmrf-go" href="' . $join . '">Keep me posted</a></div>'
		. '<div class="mmdq-card"><div class="mmdq-in">'
		. '<div class="mmdq-logo" aria-label="Daily Quest"><i>D</i><i>A</i><i>I</i><i>L</i><i>Y</i> <i>Q</i><i>U</i><i>E</i><i>S</i><i>T</i></div>'
		. '<div class="mmdq-h">A little reading and writing quest every day, <span>built around your kid.</span></div>'
		. '<div class="mmdq-t">Your child gets 6 to 8 short tasks a day that adjust to where they really are, with feedback right away and stars to raise their own dragon.</div>'
		. '<a class="mmrf-go" href="' . $dq . '">Try the first day for $1</a>'
		. '<div class="mmdq-s">Grades 1 to 8. After the first day, it&#8217;s $10 a month or $99 a year.</div></div>'
		. '<div class="mmdq-pic"><img src="' . $img . '" alt="Daily Quest home screen with today&#8217;s quest and a dragon" width="818" height="784" loading="lazy"></div></div>';
}, 129 );

// The footer form is hidden with CSS, not removed: the footer script needs it on the page.
add_action( 'wp_head', function () {
	if ( ! mmmd_is_homeschool_post() ) {
		return;
	}
	echo '<style>.mmf-news,.mm-freebie{display:none!important}'
		. '.mmhs-box{margin:40px 0 10px;padding:28px 24px;border-radius:18px;background:#FFF3EC;border:2px solid #F28C5B;text-align:center}.mmhs-box-h{font-size:1.35rem;font-weight:800;color:#1f2a2a;line-height:1.25;margin:0 0 8px}.mmhs-box-t{margin:0 auto 16px;max-width:560px;color:#4a5b5b}.mmhs-box a.mmrf-go{display:inline-block;padding:11px 24px;border-radius:999px;font-weight:700;background:#C4501F;color:#fff!important;text-decoration:none!important}'
		. '.mmdq-card{margin:28px 0 10px;border-radius:22px;overflow:hidden;display:grid;grid-template-columns:1.15fr 1fr;align-items:center;color:#fff;background:radial-gradient(rgba(255,255,255,.13) 1.6px,transparent 1.8px) 0 0/22px 22px,linear-gradient(135deg,#2C666B,#43959A);box-shadow:0 16px 36px rgba(31,64,66,.2)}.mmdq-in{padding:32px 8px 32px 30px}'
		. '.mmdq-logo{display:inline-block;background:#fff;border-radius:999px;padding:7px 16px;font-size:1rem;font-weight:800;letter-spacing:.06em;line-height:1.2;margin:0 0 14px}.mmdq-logo i{font-style:normal;color:#E0607A}.mmdq-logo i:nth-of-type(4n+2){color:#E08A2B}.mmdq-logo i:nth-of-type(4n+3){color:#C79A00}.mmdq-logo i:nth-of-type(4n){color:#397E83}'
		. '.mmdq-h{font-size:1.55rem;font-weight:800;line-height:1.22;margin:0 0 10px}.mmdq-h span{color:#FCE77D}.mmdq-t{font-size:1rem;line-height:1.55;margin:0 0 18px}.mmdq-card a.mmrf-go{display:inline-block;padding:13px 26px;border-radius:999px;font-weight:800;background:#FCE77D;color:#3d3500!important;text-decoration:none!important}.mmdq-s{font-size:.85rem;line-height:1.45;margin:12px 0 0}'
		. '.mmdq-pic{align-self:stretch;position:relative;min-height:300px}.mmdq-pic img{position:absolute;top:50%;left:6px;width:calc(100% - 30px)!important;max-width:none!important;height:auto!important;border-radius:16px;border:6px solid #fff;box-shadow:0 14px 30px rgba(0,0,0,.25);transform:translateY(-50%) rotate(3deg)}'
		. '@media (max-width:640px){.mmdq-card{grid-template-columns:1fr}.mmdq-in{padding:28px 22px 6px;text-align:center}.mmdq-pic{min-height:0;padding:22px 24px 30px}.mmdq-pic img{position:static;width:100%!important;transform:rotate(2deg)}}</style>';
} );
