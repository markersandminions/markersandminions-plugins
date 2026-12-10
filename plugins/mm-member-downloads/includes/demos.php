<?php
/**
 * Animated walkthroughs for the Center Builder and Classroom Display on the subscription sales page.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mmmd_demos_salespage( $html ) {
	if ( ! is_string( $html ) || false !== strpos( $html, 'id="mmcb"' ) ) {
		return $html;
	}
	$h = strpos( $html, '<h2>Meet the Center Builder</h2>' );
	if ( false === $h ) {
		return $html;
	}
	$s = strrpos( substr( $html, 0, $h ), '<section' );
	$e = strpos( $html, '</section>', $h );
	if ( false === $s || false === $e ) {
		return $html;
	}
	$view = @file_get_contents( __DIR__ . '/demos-view.html' );
	if ( ! $view ) {
		return $html;
	}
	return substr( $html, 0, $s ) . $view . substr( $html, $e + 10 );
}
add_filter( 'elementor/widget/render_content', 'mmmd_demos_salespage', 21 );
add_filter( 'the_content', 'mmmd_demos_salespage', 100 );
