<?php
/**
 * Daily tools shelf (v0.1.21): Daily Spiral Review is a yearly license per grade and is
 * not part of the subscription. The shelf sits in the Front Office room and as a card in My Tools.
 * It stays admin only until "Show the Daily tools shelf" is ticked in WooCommerce > MM Teacher Hub.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Grade => product id of "Daily Spiral Review: Grade N" (yearly subscription products). */
function mmth_daily_products() {
	return apply_filters( 'mmth_daily_products', array(
		'1' => 40299,
		'2' => 40282,
		'3' => 40269,
		'4' => 40305,
		'5' => 40313,
	) );
}

/** Admins always see the shelf (for previewing); everyone else once it is switched on. */
function mmth_daily_visible() {
	return current_user_can( 'manage_woocommerce' ) || (bool) mmth_opt( 'daily_live' );
}

/** One tap link: adds the grade's product to the cart and lands on the cart. */
function mmth_daily_cart_url( $product_id ) {
	$base = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' );
	return add_query_arg( 'add-to-cart', (int) $product_id, $base );
}

/** Grades this teacher already owns (active yearly license), so the shelf says so instead of selling it twice. */
function mmth_daily_owned( $user_id ) {
	$owned = array();
	if ( ! $user_id || ! function_exists( 'wcs_user_has_subscription' ) ) {
		return $owned;
	}
	foreach ( mmth_daily_products() as $grade => $pid ) {
		if ( wcs_user_has_subscription( $user_id, $pid, 'active' ) ) {
			$owned[] = (string) $grade;
		}
	}
	return $owned;
}

/** The grade chosen on the account (set when they signed up), if it is a grade Daily Spiral Review covers. */
function mmth_daily_default_grade( $user_id ) {
	$g = $user_id ? (string) get_user_meta( $user_id, 'mmth_grade', true ) : '';
	return array_key_exists( $g, mmth_daily_products() ) ? $g : '';
}

/** Data for the Front Office shelf. Empty when there is nothing to show. */
function mmth_daily_shelf() {
	if ( ! mmth_daily_visible() || ! is_user_logged_in() ) {
		return array();
	}
	$uid   = get_current_user_id();
	$carts = array();
	foreach ( mmth_daily_products() as $grade => $pid ) {
		$carts[ $grade ] = mmth_daily_cart_url( $pid );
	}
	return array(
		'title' => 'Daily tools',
		'intro' => 'Short daily practice you can add in one tap. Yours for the whole school year.',
		'items' => array(
			array(
				'key'   => 'dsr',
				'name'  => 'Daily Spiral Review',
				'what'  => 'Five quick questions a day: phonics and spelling, grammar, writing and comprehension.',
				'state' => 'ready',
				'image' => mmth_img( 'fd-dsr' ),
				'carts' => $carts,
				'grade' => mmth_daily_default_grade( $uid ),
				'owned' => mmth_daily_owned( $uid ),
			),
			array(
				'key'   => 'math',
				'name'  => 'Math Daily Spiral Review',
				'what'  => 'The same daily rhythm for math, by grade.',
				'state' => 'soon',
			),
			array(
				'key'   => 'edit',
				'name'  => 'Daily Editing',
				'what'  => 'A quick grammar edit to start each day.',
				'state' => 'soon',
			),
		),
	);
}

/** A card in My Tools next to the other tools. */
add_filter( 'mmth_tools', function ( $tools ) {
	if ( ! mmth_daily_visible() ) {
		return $tools;
	}
	$uid   = get_current_user_id();
	$grade = mmth_daily_default_grade( $uid );
	$prods = mmth_daily_products();
	$owned = mmth_daily_owned( $uid );
	$link  = home_url( '/daily-spiral-review/' );
	$desc  = 'Five quick questions a day, all year. Pick your grade in the Front Office, or add it here.';
	if ( $grade && ! in_array( $grade, $owned, true ) ) {
		$link = mmth_daily_cart_url( $prods[ $grade ] );
		$desc = 'Your grade is already chosen. Add it in one tap.';
	} elseif ( $grade && in_array( $grade, $owned, true ) ) {
		$desc = 'You have this one. Open it any time.';
	}
	$tools[] = array(
		'name'  => 'Daily Spiral Review',
		'desc'  => $desc,
		'tier'  => 'daily',
		'link'  => $link,
		'demo'  => '',
		'image' => mmth_img( 'fd-dsr' ),
	);
	return $tools;
} );
