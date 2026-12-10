<?php
/**
 * Subscription promos for shoppers:
 * 1. "Included in the subscription" card under Add to cart on every product the subscription covers.
 * 2. The shop banner at the top of the store.
 * Option mmmd_promo: 'preview' (only the shop owner sees them) or 'on' (everyone).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mmmd_promo_live() {
	if ( 'on' === get_option( 'mmmd_promo', 'on' ) ) {
		return true;
	}
	return current_user_can( 'manage_woocommerce' );
}

function mmmd_promo_sub_url( $medium, $content ) {
	return add_query_arg(
		array(
			'utm_source'   => 'website',
			'utm_medium'   => $medium,
			'utm_campaign' => 'subscription',
			'utm_content'  => $content,
		),
		home_url( '/subscription/' )
	);
}

/** Lowest monthly price for a path, read from the subscription products so it stays right if prices change. */
function mmmd_promo_price( $tier ) {
	static $memo = array();
	if ( isset( $memo[ $tier ] ) ) {
		return $memo[ $tier ];
	}
	$ids = get_posts(
		array(
			'post_type'   => 'product',
			'post_status' => 'publish',
			'numberposts' => 50,
			'fields'      => 'ids',
			'meta_query'  => array( // phpcs:ignore
				array( 'key' => '_mmmd_role', 'value' => 'membership' ),
				array( 'key' => '_mmmd_member_plan', 'value' => 'monthly' ),
				array( 'key' => '_mmmd_member_tier', 'value' => $tier ),
			),
		)
	);
	$min = 0;
	foreach ( $ids as $id ) {
		$p = wc_get_product( $id );
		if ( $p && ( ! $min || (float) $p->get_price() < $min ) ) {
			$min = (float) $p->get_price();
		}
	}
	$memo[ $tier ] = $min ? $min : ( 'essentials' === $tier ? 19 : 29 );
	return $memo[ $tier ];
}

/**
 * Which grades and path cover this product. Bundles count only when every item in them is covered for the same grade.
 * Returns null, or array( 'grades' => [...], 'tier' => 'essentials'|'complete' ).
 */
function mmmd_promo_info( $product_id ) {
	$items = array();
	if ( mmmd_resource_config( $product_id ) ) {
		$items[] = $product_id;
	} else {
		$raw = get_post_meta( $product_id, 'woosb_ids', true );
		if ( ! $raw ) {
			// Plain bundles (one product holding a whole set) list the library products they match in _mmmd_promo_items.
			$raw = (string) get_post_meta( $product_id, '_mmmd_promo_items', true );
		}
		if ( is_array( $raw ) ) {
			foreach ( $raw as $row ) {
				if ( is_array( $row ) && ! empty( $row['id'] ) ) {
					$items[] = (int) $row['id'];
				}
			}
		} elseif ( is_string( $raw ) && '' !== $raw ) {
			foreach ( explode( ',', $raw ) as $part ) {
				$items[] = (int) strtok( $part, '/' );
			}
		}
		$items = array_filter( $items );
		if ( ! $items ) {
			return null;
		}
	}
	$today = mmmd_today();
	foreach ( array( 'essentials', 'complete' ) as $tier ) {
		$grades = array();
		foreach ( array( '1', '2', '3', '4', '5' ) as $g ) {
			$ok = true;
			foreach ( $items as $id ) {
				$cfg = mmmd_resource_config( $id );
				if ( ! $cfg || ! mmmd_rule_allows( $cfg, array( array( 'grade' => $g, 'plan' => 'monthly', 'tier' => $tier ) ), $today ) ) {
					$ok = false;
					break;
				}
			}
			if ( $ok ) {
				$grades[] = $g;
			}
		}
		if ( $grades ) {
			return array( 'grades' => $grades, 'tier' => $tier );
		}
	}
	return null;
}

function mmmd_promo_grade_text( $grades ) {
	if ( 1 === count( $grades ) ) {
		return 'Grade ' . $grades[0];
	}
	if ( count( $grades ) >= 5 ) {
		return 'every grade, 1 to 5';
	}
	$first = reset( $grades );
	$last  = end( $grades );
	return ( (int) $last - (int) $first === count( $grades ) - 1 ) ? 'grades ' . $first . ' to ' . $last : 'grades ' . implode( ', ', $grades );
}

function mmmd_promo_icons() {
	return array(
		'Weekly Planner'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18M8 14h3M8 18h6"/></svg>',
		'Center Builder'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2 2 7l10 5 10-5-10-5z"/><path d="m2 17 10 5 10-5"/><path d="m2 12 10 5 10-5"/></svg>',
		'Classroom Display' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/><circle cx="17" cy="8" r="2"/></svg>',
	);
}

/* ---------------- Product page card ---------------- */

function mmmd_promo_card( $product ) {
	$user_id = get_current_user_id();
	$owner   = current_user_can( 'manage_woocommerce' );
	if ( ! $owner && $user_id && mmmd_user_memberships( $user_id ) ) {
		return ''; // Subscribers see their download box instead.
	}
	$info = mmmd_promo_info( $product->get_id() );
	if ( ! $info ) {
		return '';
	}
	$tier  = $info['tier'];
	$price = mmmd_promo_price( $tier );
	$money = function ( $n ) {
		return '$' . ( floor( $n ) == $n ? number_format( $n ) : number_format( $n, 2 ) ); // phpcs:ignore
	};
	$path  = 'complete' === $tier ? 'Benchmark Complete' : 'ELA Essentials';
	$own   = (float) $product->get_price();
	if ( $own > $price ) {
		$lead = 'Or get this <b>plus every resource for your grade</b> for ' . esc_html( $money( $price ) ) . ' a month.';
	} else {
		$lead = 'Get this <b>plus every resource for your grade</b>, all year, with Teacher Tools built in.';
	}
	$tools = '';
	foreach ( mmmd_promo_icons() as $name => $svg ) {
		$tools .= '<span>' . $svg . esc_html( $name ) . '</span>';
	}
	if ( ! $owner ) {
		$GLOBALS['mmmd_offer_shown'] = true;
	}
	$html  = '<div class="mmpc">';
	$html .= '<div class="mmpc-top"><span class="mmpc-check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span><span>Included in the subscription</span></div>';
	$html .= '<p class="mmpc-lead">' . $lead . '</p>';
	$html .= '<div class="mmpc-tools">' . $tools . '</div>';
	$html .= '<div class="mmpc-foot"><span>' . esc_html( $path ) . ' &middot; ' . esc_html( $money( $price ) ) . ' a month &middot; ' . esc_html( mmmd_promo_grade_text( $info['grades'] ) ) . '</span>';
	$html .= '<a href="' . esc_url( mmmd_promo_sub_url( 'product_page', $product->get_slug() ) ) . '">See what\'s included &rarr;</a></div>';
	if ( $owner && 'on' !== get_option( 'mmmd_promo', 'on' ) ) {
		$html .= '<p class="mmpc-own">Owner preview: shoppers don\'t see this yet.</p>';
	}
	return $html . '</div>';
}

add_action( 'woocommerce_after_add_to_cart_form', function () {
	static $done = false;
	if ( $done || ! is_product() || ! mmmd_promo_live() ) {
		return;
	}
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	$done = true;
	echo mmmd_promo_card( $product ); // phpcs:ignore
}, 5 );

/* ---------------- Shop banner ---------------- */

function mmmd_promo_banner() {
	$up  = content_url( '/uploads/2026/10/' );
	$sub = mmmd_promo_sub_url( 'shop_banner', 'shop_banner' );
	$e   = mmmd_promo_price( 'essentials' );
	$t   = '';
	foreach ( mmmd_promo_icons() as $name => $svg ) {
		$t .= '<span>' . $svg . esc_html( $name ) . '</span>';
	}
	return '<div class="mmsb"><a class="mmsb-in" href="' . esc_url( $sub ) . '">'
		. '<div class="mmsb-txt"><span class="mmsb-eye">The Subscription &middot; Grades 1 to 5</span>'
		. '<h2>Love it all? Get the <em>whole library</em> for your grade.</h2>'
		. '<p>Every resource for your grade, plus Teacher Tools to plan your week, build centers and run your day.</p>'
		. '<div class="mmsb-tools">' . $t . '</div>'
		. '<span class="mmsb-btn">See the subscription <i>from $' . esc_html( number_format( $e ) ) . ' a month</i></span></div>'
		. '<div class="mmsb-art" aria-hidden="true"><img class="p1" src="' . esc_url( $up . 'hero-paper-passage.webp' ) . '" alt="" loading="lazy"><img class="p2" src="' . esc_url( $up . 'hero-paper-pamphlet.webp' ) . '" alt="" loading="lazy"><span class="mmsb-note">Unit 2 planned<br>&amp; printed &#10003;</span></div>'
		. '</a></div>';
}

// The store header is a shortcode inside the Elementor shop template. Swap just its banner image for the new banner.
add_filter( 'do_shortcode_tag', function ( $out, $tag ) {
	if ( ! is_string( $out ) || false === strpos( $out, 'mm-store-banner' ) || ! mmmd_promo_live() ) {
		return $out;
	}
	$banner = apply_filters( 'mmmd_promo_banner_html', mmmd_promo_banner() );
	$new    = preg_replace_callback( '#<div class="mm-store-banner[^"]*">.*?</a></div>#s', function () use ( $banner ) {
		return $banner;
	}, $out, 1, $n );
	return $n ? $new : $out;
}, 20, 2 );

add_action( 'wp_head', function () {
	if ( ! mmmd_promo_live() ) { // Print everywhere: the shop banner also shows on pages built from the shop template.
		return;
	}
	?>
<style>
.mmpc{font-family:Outfit,system-ui,sans-serif;margin:18px 0 6px;padding:16px 18px;border-radius:16px;background:linear-gradient(135deg,#eef8f7 0%,#fdf1f4 100%);border:1px solid #d6ecea;color:#244;max-width:560px}
.mmpc-top{display:flex;align-items:center;gap:8px;font-weight:700;color:#1d6f6f;font-size:15px}
.mmpc-check{display:inline-flex;width:22px;height:22px;border-radius:50%;background:#2f8f94;color:#fff;align-items:center;justify-content:center;flex:none}
.mmpc-check svg{width:13px;height:13px}
.mmpc-lead{margin:8px 0 10px!important;font-size:15px;line-height:1.45;color:#2d3b3b}
.mmpc-lead b{color:#1d6f6f}
.mmpc-tools{display:flex;flex-wrap:wrap;gap:6px;margin-bottom:12px}
.mmpc-tools span{display:inline-flex;align-items:center;gap:6px;background:#fff;border:1px solid #e3eeee;border-radius:999px;padding:5px 10px 5px 8px;font-size:12.5px;font-weight:600;color:#355}
.mmpc-tools svg{width:15px;height:15px;color:#e9799a}
.mmpc-foot{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:6px 12px;font-size:13px;color:#5b6b6b}
.mmpc-foot a{font-weight:700;color:#d65f84!important;text-decoration:none!important;font-size:14px}
.mmpc-foot a:hover{text-decoration:underline!important}
.mmpc-own{margin:10px 0 0!important;font-size:12px;color:#8a7a00}
.mmsb{font-family:Outfit,system-ui,sans-serif}
.mmsb-in{position:relative;display:grid;grid-template-columns:1.25fr 1fr;align-items:center;gap:10px;min-height:280px;border-radius:22px;overflow:hidden;text-decoration:none!important;color:#fff!important;background:radial-gradient(circle at 85% 20%,rgba(255,255,255,.18),transparent 40%),linear-gradient(120deg,#1d6f6f 0%,#2a8f8f 55%,#e9799a 130%);box-shadow:0 6px 20px rgba(20,60,70,.14);transition:transform .35s cubic-bezier(.2,.8,.2,1),box-shadow .35s}
.mmsb-in:hover{transform:translateY(-3px);box-shadow:0 16px 34px rgba(20,60,70,.22)}
.mmsb-txt{padding:34px 0 34px 40px;position:relative;z-index:2}
.mmsb-eye{display:inline-block;font-size:12px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;background:rgba(255,255,255,.16);padding:5px 11px;border-radius:999px}
.mmsb h2{font-family:Outfit,system-ui,sans-serif!important;color:#fff!important;font-size:clamp(24px,2.6vw,36px)!important;line-height:1.12!important;font-weight:700!important;margin:12px 0 8px!important;letter-spacing:-.01em}
.mmsb h2 em{font-style:normal;color:#ffe08a}
.mmsb p{margin:0 0 14px!important;font-size:15.5px;line-height:1.45;opacity:.92;max-width:470px;color:#fff}
.mmsb-tools{display:flex;flex-wrap:wrap;gap:6px;margin-bottom:16px}
.mmsb-tools span{display:inline-flex;align-items:center;gap:6px;background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.22);border-radius:999px;padding:5px 11px 5px 9px;font-size:13px;font-weight:600}
.mmsb-tools svg{width:15px;height:15px;color:#ffe08a}
.mmsb-btn{display:inline-flex;align-items:center;gap:10px;background:#fff;color:#1d6f6f;font-weight:700;padding:11px 20px;border-radius:999px;font-size:15px;box-shadow:0 4px 12px rgba(0,0,0,.12)}
.mmsb-btn i{font-style:normal;font-weight:500;color:#d65f84;font-size:13px}
.mmsb-art{position:relative;height:100%;min-height:280px}
.mmsb-art img{position:absolute;width:44%;max-width:210px;border-radius:6px;box-shadow:0 14px 30px rgba(0,0,0,.25);background:#fff}
.mmsb-art .p1{right:38%;top:26px;transform:rotate(-7deg);animation:mmsbf 7s ease-in-out infinite}
.mmsb-art .p2{right:8%;top:50px;transform:rotate(6deg);animation:mmsbf 8s ease-in-out -2s infinite}
.mmsb-note{position:absolute;right:6%;bottom:22px;background:#ffe08a;color:#5a4a00;font-weight:700;font-size:13px;line-height:1.25;padding:10px 12px;border-radius:4px;transform:rotate(-4deg);box-shadow:0 8px 16px rgba(0,0,0,.18)}
@keyframes mmsbf{0%,100%{translate:0 0}50%{translate:0 -8px}}
@media (prefers-reduced-motion:reduce){.mmsb-art img{animation:none}.mmsb-in{transition:none}}
@media (max-width:760px){.mmsb-in{grid-template-columns:1fr;min-height:0}.mmsb-txt{padding:24px 20px 22px}.mmsb-art{display:none}.mmsb h2{font-size:24px!important}.mmsb-btn{white-space:nowrap}.mmsb-btn i{display:none}}
</style>
	<?php
}, 60 );

/* ---------------- Cart and side cart: "get all of this plus your whole grade" box (added Nov 2026) ---------------- */

/** Lowest annual price for a path, read from the subscription products. */
function mmmd_promo_annual_price( $tier ) {
	static $memo = array();
	if ( isset( $memo[ $tier ] ) ) {
		return $memo[ $tier ];
	}
	$ids = get_posts(
		array(
			'post_type'   => 'product',
			'post_status' => 'publish',
			'numberposts' => 50,
			'fields'      => 'ids',
			'meta_query'  => array( // phpcs:ignore
				array( 'key' => '_mmmd_role', 'value' => 'membership' ),
				array( 'key' => '_mmmd_member_plan', 'value' => 'annual' ),
				array( 'key' => '_mmmd_member_tier', 'value' => $tier ),
			),
		)
	);
	$min = 0;
	foreach ( $ids as $id ) {
		$p = wc_get_product( $id );
		if ( $p && false === stripos( $p->get_name(), 'test' ) && ( ! $min || (float) $p->get_price() < $min ) ) {
			$min = (float) $p->get_price();
		}
	}
	$memo[ $tier ] = $min ? $min : ( 'essentials' === $tier ? 169 : 279 );
	return $memo[ $tier ];
}

/**
 * Works out which grade and path covers the most of the cart.
 * Returns null, or array( grade, tier, all_grades, n, k, cart, covered ).
 */
/**
 * A product is Benchmark when it sits in the "Benchmark Advance Resources" product category
 * (slug benchmark-advance-resources) or any category under it.
 */
function mmmd_cartbox_is_bm( $product_id ) {
	static $root = null;
	if ( null === $root ) {
		$term = get_term_by( 'slug', 'benchmark-advance-resources', 'product_cat' );
		$root = $term ? (int) $term->term_id : 0;
	}
	if ( ! $root || ! $product_id ) {
		return false;
	}
	foreach ( wc_get_product_term_ids( $product_id, 'product_cat' ) as $tid ) {
		if ( (int) $tid === $root || term_is_ancestor_of( $root, (int) $tid, 'product_cat' ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Cart lines for the box. The shop owner can preview any cart without touching her real one:
 * /cart/?mm_cartbox_preview=123,456 (product IDs, one of each, at today's price).
 */
function mmmd_cartbox_items() {
	if ( isset( $_GET['mm_cartbox_preview'] ) && current_user_can( 'manage_woocommerce' ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$out = array();
		foreach ( array_filter( array_map( 'absint', explode( ',', sanitize_text_field( wp_unslash( $_GET['mm_cartbox_preview'] ) ) ) ) ) as $i => $id ) { // phpcs:ignore WordPress.Security.NonceVerification
			$p = wc_get_product( $id );
			if ( $p ) {
				$out[ 'preview' . $i ] = array(
					'product_id'   => $p->get_parent_id() ? $p->get_parent_id() : $id,
					'variation_id' => $p->get_parent_id() ? $id : 0,
					'line_total'   => (float) $p->get_price(),
					'quantity'     => 1,
					'data'         => $p,
				);
			}
		}
		return $out;
	}
	if ( ! function_exists( 'WC' ) || ! WC()->cart || WC()->cart->is_empty() ) {
		return array();
	}
	return WC()->cart->get_cart();
}

function mmmd_cartbox_data() {
	$items = mmmd_cartbox_items();
	if ( ! $items ) {
		return null;
	}
	$value = array(); // top level cart key => money paid for it (bundle children roll up into their bundle).
	$pid   = array();
	$bm    = false; // Any Benchmark Advance product in the cart (bundle items included).
	foreach ( $items as $key => $item ) {
		$id = ! empty( $item['variation_id'] ) ? (int) $item['variation_id'] : (int) $item['product_id'];
		if ( ! $bm && mmmd_cartbox_is_bm( (int) $item['product_id'] ) ) {
			$bm = true;
		}
		if ( mmmd_membership_config( (int) $item['product_id'] ) || mmmd_membership_config( $id ) ) {
			return null; // Already buying a subscription.
		}
		if ( class_exists( 'WC_Subscriptions_Product' ) && WC_Subscriptions_Product::is_subscription( $id ) ) {
			return null; // Daily Spiral Review or another subscription is in the cart.
		}
		$paid = isset( $item['line_total'] ) ? (float) $item['line_total'] : 0;
		if ( ! $paid && isset( $item['data'] ) && $item['data'] instanceof WC_Product ) {
			$paid = (float) $item['data']->get_price() * (int) $item['quantity'];
		}
		if ( ! empty( $item['woosb_parent_key'] ) ) {
			$parent           = $item['woosb_parent_key'];
			$value[ $parent ] = ( isset( $value[ $parent ] ) ? $value[ $parent ] : 0 ) + $paid;
			continue;
		}
		$value[ $key ] = ( isset( $value[ $key ] ) ? $value[ $key ] : 0 ) + $paid;
		$pid[ $key ]   = (int) $item['product_id'];
	}
	if ( ! $pid ) {
		return null;
	}
	$comp = array();
	$ess  = array();
	$compn = array();
	$essn  = array();
	$every = array(); // grade => true while every covered item is open to all grades.
	foreach ( $pid as $key => $id ) {
		$info = mmmd_promo_info( $id );
		if ( ! $info ) {
			continue;
		}
		$v = isset( $value[ $key ] ) ? $value[ $key ] : 0;
		foreach ( $info['grades'] as $g ) {
			$comp[ $g ]  = ( isset( $comp[ $g ] ) ? $comp[ $g ] : 0 ) + $v;
			$compn[ $g ] = ( isset( $compn[ $g ] ) ? $compn[ $g ] : 0 ) + 1;
			$every[ $g ] = ( isset( $every[ $g ] ) ? $every[ $g ] : true ) && count( $info['grades'] ) >= 5;
			if ( 'essentials' === $info['tier'] ) {
				$ess[ $g ]  = ( isset( $ess[ $g ] ) ? $ess[ $g ] : 0 ) + $v;
				$essn[ $g ] = ( isset( $essn[ $g ] ) ? $essn[ $g ] : 0 ) + 1;
			}
		}
	}
	if ( ! $comp ) {
		return null;
	}
	$best = '';
	foreach ( $comp as $g => $v ) {
		if ( '' === $best || $compn[ $g ] > $compn[ $best ] || ( $compn[ $g ] === $compn[ $best ] && $v > $comp[ $best ] ) ) {
			$best = (string) $g;
		}
	}
	// Toluca's rule: any Benchmark product in the cart means pitching Benchmark Complete.
	$tier = ( ! $bm && isset( $essn[ $best ] ) && $essn[ $best ] === $compn[ $best ] ) ? 'essentials' : 'complete';
	return array(
		'grade'      => $best,
		'tier'       => $tier,
		'all_grades' => ! empty( $every[ $best ] ),
		'n'          => count( $pid ),
		'k'          => $compn[ $best ],
		'cart'       => array_sum( $value ),
		'covered'    => $comp[ $best ],
	);
}

function mmmd_cartbox_html( $where ) {
	if ( ! mmmd_promo_live() ) {
		return '';
	}
	$user_id = get_current_user_id();
	if ( ! current_user_can( 'manage_woocommerce' ) && $user_id && mmmd_user_memberships( $user_id ) ) {
		return ''; // Subscribers already have it.
	}
	$d = mmmd_cartbox_data();
	if ( ! $d ) {
		return '';
	}
	$money = function ( $n ) {
		return '$' . ( floor( $n ) == $n ? number_format( $n ) : number_format( $n, 2 ) ); // phpcs:ignore
	};
	// Upsell only: show it when the cart is under the plan price, so bigger one-off sales go through untouched.
	// ELA Essentials only when nothing in the cart is Benchmark, everything it covers fits that path and the cart is under its price; otherwise Benchmark Complete.
	$total = (float) $d['cart'];
	if ( 'essentials' === $d['tier'] && $total >= mmmd_promo_price( 'essentials' ) - 0.005 ) {
		$d['tier'] = 'complete';
	}
	$month = mmmd_promo_price( $d['tier'] );
	if ( $total >= $month - 0.005 ) {
		return '';
	}
	$year  = mmmd_promo_annual_price( $d['tier'] );
	$path  = 'complete' === $d['tier'] ? 'Benchmark Complete' : 'ELA Essentials';
	$grade = $d['all_grades'] ? 'your grade' : 'Grade ' . $d['grade'];
	$what  = $d['k'] === $d['n'] ? ( 1 === $d['n'] ? 'this' : 'these' ) : $d['k'] . ' of these';
	$head  = 'For ' . $money( $month - $total ) . ' more, get ' . $what . ' plus all of ' . $grade . ' for ' . $money( $month ) . ' a month';
	$lines = array( 'Your cart is ' . $money( $total ) . ' now. Or ' . $money( $year ) . ' for the whole year.' );
	$url  = mmmd_promo_sub_url( 'cart' === $where ? 'cart' : 'side_cart', 'cart_box_g' . $d['grade'] );
	$html = '<div class="mmcb mmcb-' . esc_attr( $where ) . '">';
	$html .= '<div class="mmcb-top"><span class="mmcb-check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span><span>' . esc_html( $head ) . '</span></div>';
	$html .= '<p class="mmcb-sub">' . esc_html( implode( ' ', $lines ) ) . '</p>';
	if ( 'cart' === $where ) {
		$units = 'complete' === $d['tier'] ? ' Monthly opens 2 units every 30 days, and annual opens everything on day one.' : '';
		$html .= '<p class="mmcb-inc">' . esc_html( $path ) . ' is every resource for ' . esc_html( $grade ) . ' plus math, with the Weekly Planner and Center Builder.' . esc_html( $units ) . ' Cancel anytime.</p>';
	}
	$html .= '<a class="mmcb-btn" href="' . esc_url( $url ) . '">See the subscription &rarr;</a>';
	return $html . '</div>';
}

add_action( 'woocommerce_before_cart_totals', function () {
	echo mmmd_cartbox_html( 'cart' ); // phpcs:ignore
}, 5 );

// Side cart (the Elementor mini cart): top of the item list.
add_action( 'woocommerce_before_mini_cart_contents', function () {
	echo mmmd_cartbox_html( 'side' ); // phpcs:ignore
}, 5 );

add_action( 'wp_head', function () {
	if ( ! mmmd_promo_live() ) {
		return;
	}
	?>
<style>
.mmcb{font-family:Outfit,system-ui,sans-serif;margin:0 0 16px;padding:14px 16px;border-radius:14px;background:linear-gradient(135deg,#eef8f7 0%,#fdf1f4 100%);border:1px solid #d6ecea;color:#244;text-align:left}
.mmcb-top{display:flex;align-items:flex-start;gap:8px;font-weight:700;color:#1d6f6f;font-size:15px;line-height:1.35}
.mmcb-check{display:inline-flex;width:20px;height:20px;border-radius:50%;background:#2f8f94;color:#fff;align-items:center;justify-content:center;flex:none;margin-top:1px}
.mmcb-check svg{width:12px;height:12px}
.mmcb-sub,.mmcb-inc{margin:6px 0 0 28px!important;font-size:14px;line-height:1.45;color:#2d3b3b}
.mmcb-inc{color:#5b6b6b;font-size:13px}
.mmcb .mmcb-btn{display:inline-block;margin:10px 0 0 28px;font-weight:700;color:#d65f84!important;text-decoration:none!important;font-size:14px;background:none!important;padding:0!important;border:0!important}
.mmcb .mmcb-btn:hover{text-decoration:underline!important}
.mmc .mmcb-side{margin:4px 0 14px}
.mmc .mmcb-side .mmcb-top{font-size:14px}
.mmc .mmcb-side .mmcb-sub{font-size:13px}
</style>
	<?php
}, 61 );

/* ---------------- Cyber sale wording on the shop banner (Nov 27 to Dec 1, New York time) ---------------- */

function mmmd_cyber_on() {
	if ( current_user_can( 'manage_woocommerce' ) && ! empty( $_GET['mm_sale_preview'] ) ) { // phpcs:ignore
		return true; // Owner preview: add ?mm_sale_preview=1 to the shop address.
	}
	$now = new DateTime( 'now', new DateTimeZone( 'America/New_York' ) );
	$on  = new DateTime( '2026-11-27 00:00:00', new DateTimeZone( 'America/New_York' ) );
	$off = new DateTime( '2026-12-02 00:00:00', new DateTimeZone( 'America/New_York' ) );
	return $now >= $on && $now < $off;
}

add_filter( 'mmmd_promo_banner_html', function ( $html ) {
	if ( ! mmmd_cyber_on() ) {
		return $html;
	}
	$e   = mmmd_promo_price( 'essentials' );
	$new = '<h2>30% off resources, or your <em>whole grade</em> from $' . esc_html( number_format( $e ) ) . ' a month.</h2>'
		. '<p>Stocking up during the sale? The subscription gets you every resource for your grade, plus Teacher Tools to plan your week, build centers and run your day.</p>';
	return preg_replace_callback( '#<h2>.*?</p>#s', function () use ( $new ) {
		return $new;
	}, $html, 1 );
} );

// The shop page is cached, so clear the cache once when the sale starts and once when it ends.
add_action( 'init', function () {
	$state = mmmd_cyber_on() ? 'on' : 'off';
	if ( ! empty( $_GET['mm_sale_preview'] ) ) { // phpcs:ignore
		return;
	}
	if ( get_option( 'mmmd_cyber_state', 'off' ) === $state ) {
		return;
	}
	update_option( 'mmmd_cyber_state', $state, false );
	if ( function_exists( 'sg_cachepress_purge_cache' ) ) {
		sg_cachepress_purge_cache();
	}
}, 99 );
