<?php
/**
 * A softer, more current look without a redesign.
 * 1. Softer versions of the site's own colors (the Elementor global colors every older page uses).
 * 2. Add to cart buttons a little deeper so the white text is easy to read.
 * 3. The blog's "Start with these posts" list points to newer posts.
 * Delete this file's require line to put everything back.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_head', function () {
	if ( is_admin() ) {
		return;
	}
	?>
<style id="mm-look">
body.elementor-kit-23105,.elementor-kit-23105{--e-global-color-primary:#A3D3D1;--e-global-color-931f876:#5FA6A9;--e-global-color-secondary:#C9E5DE;--e-global-color-accent:#EC9DB1;--e-global-color-120c1f4:#DE8199;--e-global-color-e824f75:#F0BBB8;--e-global-color-62e6875:#F8EDB6;--e-global-color-text:#1F2A2A}
.single_add_to_cart_button.button,.add_to_cart_button.button,.e-loop-item .cart .button,.elementor-widget-woocommerce-product-add-to-cart .button{background-color:#D4688A!important;border-color:#D4688A!important;color:#fff!important;font-weight:700!important}
.single_add_to_cart_button.button:hover,.add_to_cart_button.button:hover,.e-loop-item .cart .button:hover,.elementor-widget-woocommerce-product-add-to-cart .button:hover{background-color:#BF5579!important;border-color:#BF5579!important}
</style>
	<?php
}, 999 );

/** Newer posts for the blog's "Start with these posts" list. */
function mmmd_look_start_posts( $html ) {
	if ( ! is_string( $html ) || false === strpos( $html, 'elementor-icon-list-text' ) || false === strpos( $html, '/sound-walls/' ) ) {
		return $html;
	}
	$swap = array(
		array( '/sound-walls/', 'Replacing the Word Wall with a Sound Wall', '/i-hate-benchmark-three-mindset-shifts-that-may-help/', '&#8220;I Hate Benchmark!&#8221; Three Mindset Shifts That May Help' ),
		array( '/benchmark-advance-fitting-everything-in/', 'Fitting it All in with Benchmark Advance', '/breaking-down-benchmark-assessments/', 'Breaking Down Benchmark Assessments' ),
		array( '/an-easy-way-to-level-students-for-math-groups/', 'An Easy Way to Level Students for Math Groups', '/three-ways-to-structure-small-group-time-for-ela/', 'Three Ways to Structure Your ELA Small Groups' ),
		array( '/google-forms-a-powerful-assessment-tool-for-teachers/', 'Google Forms: A Powerful Assessment Tool for Teachers', '/high-frequency-words-mapping-instead-of-memorizing/', 'High-Frequency Words: Mapping Instead of Memorizing' ),
	);
	foreach ( $swap as $s ) {
		$html = str_replace( home_url( $s[0] ), home_url( $s[2] ), $html );
		$html = str_replace( '>' . $s[1] . '<', '>' . $s[3] . '<', $html );
	}
	return $html;
}
add_filter( 'elementor/widget/render_content', 'mmmd_look_start_posts', 40 );
