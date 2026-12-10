<?php
/**
 * A current, clean layout for the blog page and the category and tag pages.
 * The site header and footer stay the same; only the middle of the page is new.
 * Remove this file's require line to go back to the old Elementor layout.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mmmd_blog_here() {
	return ! is_admin() && ( is_home() || is_category() || is_tag() ) && ! isset( $_GET['elementor-preview'] ); // phpcs:ignore
}

add_filter( 'template_include', function ( $t ) {
	return mmmd_blog_here() ? __DIR__ . '/blog-template.php' : $t;
}, 999 );

/** Topic chips: [label, taxonomy, slug]. Missing ones are skipped. */
function mmmd_blog_topics() {
	$list = array(
		array( 'Benchmark Advance', 'category', 'benchmark-advance' ),
		array( 'Unit breakdowns', 'category', 'unit-breakdowns' ),
		array( 'Planning', 'category', 'planning-organization' ),
		array( 'Small groups', 'category', 'small-groups' ),
		array( 'Science of Reading', 'category', 'the-science-of-reading' ),
		array( 'Phonics', 'post_tag', 'phonics' ),
		array( 'Spelling', 'post_tag', 'spelling' ),
		array( 'Comprehension', 'category', 'comprehension' ),
		array( 'Writing', 'category', 'writing' ),
	);
	$out = array();
	foreach ( $list as $t ) {
		$term = get_term_by( 'slug', $t[2], $t[1] );
		if ( $term && ! is_wp_error( $term ) ) {
			$out[] = array( 'label' => $t[0], 'url' => get_term_link( $term ), 'id' => $term->term_id );
		}
	}
	return $out;
}

/** The posts shown under "Start here" on the main blog page. */
function mmmd_blog_featured() {
	$slugs = array( 'i-hate-benchmark-three-mindset-shifts-that-may-help', 'breaking-down-benchmark-assessments', 'three-ways-to-structure-small-group-time-for-ela', 'high-frequency-words-mapping-instead-of-memorizing' );
	$ids   = array();
	foreach ( $slugs as $s ) {
		$p = get_page_by_path( $s, OBJECT, 'post' );
		if ( $p && 'publish' === $p->post_status ) {
			$ids[] = $p->ID;
		}
	}
	return $ids;
}

/** One post card. */
function mmmd_blog_card( $id, $big = false ) {
	$img  = get_the_post_thumbnail_url( $id, $big ? 'large' : 'medium_large' );
	$cats = get_the_category( $id );
	$cat  = $cats ? $cats[0]->name : '';
	foreach ( $cats as $c ) {
		if ( 'Uncategorized' !== $c->name ) {
			$cat = $c->name;
			break;
		}
	}
	$ex = wp_trim_words( wp_strip_all_tags( get_the_excerpt( $id ) ), $big ? 26 : 20, '&hellip;' );
	$h  = '<a class="mmb-card' . ( $big ? ' big' : '' ) . '" href="' . esc_url( get_permalink( $id ) ) . '">';
	$h .= $img ? '<span class="mmb-img"><img src="' . esc_url( $img ) . '" alt="" loading="lazy"></span>' : '<span class="mmb-img mmb-noimg"><span>' . esc_html( $cat ? $cat : 'Markers and Minions' ) . '</span></span>';
	$h .= '<span class="mmb-body">' . ( $cat ? '<span class="mmb-cat">' . esc_html( $cat ) . '</span>' : '' );
	$h .= '<span class="mmb-t">' . esc_html( html_entity_decode( get_the_title( $id ), ENT_QUOTES, 'UTF-8' ) ) . '</span>';
	$h .= $ex ? '<span class="mmb-ex">' . esc_html( html_entity_decode( $ex, ENT_QUOTES, 'UTF-8' ) ) . '</span>' : '';
	$h .= '<span class="mmb-more">Read it &rarr;</span></span></a>';
	return $h;
}

// Keep the "Start here" posts out of the main list so nothing shows twice on page one.
add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() || ! $q->is_main_query() ) {
		return;
	}
	if ( $q->is_home() ) {
		$q->set( 'post__not_in', mmmd_blog_featured() );
		$q->set( 'posts_per_page', 12 );
	} elseif ( $q->is_category() || $q->is_tag() ) {
		$q->set( 'posts_per_page', 12 );
	}
} );
