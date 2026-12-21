<?php
/**
 * Fresh layouts for older pages: About, Join My Group, Benchmark Advance, Printing help,
 * plus the Homeschool landing page (Daily Quest, homeschool email opt in, posts, resources).
 * The site header and footer stay the same; only the middle of each page is new.
 * Remove this file's require line to go back to the old Elementor layouts.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mmmd_pages_map() {
	return array(
		1165 => 'about',
		1055 => 'group',
		2231 => 'benchmark',
		8942 => 'printing',
	);
}

function mmmd_pages_which() {
	if ( is_admin() || isset( $_GET['elementor-preview'] ) || ! is_page() ) { // phpcs:ignore
		return '';
	}
	if ( is_page( 'homeschool' ) ) {
		return 'homeschool'; // Matched by slug so it also works on the staging copy.
	}
	$map = mmmd_pages_map();
	$id  = get_queried_object_id();
	return isset( $map[ $id ] ) ? $map[ $id ] : '';
}

add_filter( 'template_include', function ( $t ) {
	return mmmd_pages_which() ? __DIR__ . '/pages-template.php' : $t;
}, 999 );

/** Link with UTM tags. */
function mmmd_pages_utm( $path, $campaign ) {
	$url = 0 === strpos( $path, 'http' ) ? $path : home_url( $path );
	return add_query_arg(
		array(
			'utm_source'   => 'website',
			'utm_medium'   => mmmd_pages_which() . '_page',
			'utm_campaign' => $campaign,
		),
		$url
	);
}

/** Post IDs from slugs, skipping any that are missing. */
function mmmd_pages_posts( $slugs ) {
	$ids = array();
	foreach ( $slugs as $s ) {
		$p = get_page_by_path( $s, OBJECT, 'post' );
		if ( $p && 'publish' === $p->post_status ) {
			$ids[] = $p->ID;
		}
	}
	return $ids;
}
