<?php
/**
 * Plugin Name: Markers and Minions TPT Bridge
 * Description: Sends TPT shoppers to markersandminions.com. Adds the /tpt/ "Looking for my TPT store?" page, forwards old TPT product and category links to the matching product on this site, and builds a page for every Benchmark Advance grade and unit.
 * Version: 1.0.4
 * Author: Markers and Minions
 * Requires Plugins: woocommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MMTB_VERSION', '1.0.4' );
define( 'MMTB_FILE', __FILE__ );

class MM_TPT_Bridge {

	const OPT = 'mmtb_settings';
	const HUB_SLUG = 'benchmark-advance-units';

	/** Grade number => [label, shop facet slug, short label] */
	public static function grades() {
		return array(
			0 => array( 'Kindergarten', 'kindergarten', 'K' ),
			1 => array( 'First Grade', 'first-grade', '1' ),
			2 => array( 'Second Grade', 'second-grade-shop-by-grade-level', '2' ),
			3 => array( 'Third Grade', 'third-grade-shop-by-grade-level', '3' ),
			4 => array( 'Fourth Grade', 'fourth-grade-shop-by-grade-level', '4' ),
			5 => array( 'Fifth Grade', 'fifth-grade-shop-by-grade-level', '5' ),
			6 => array( 'Sixth Grade', 'sixth-grade', '6' ),
		);
	}

	/** Grade number => product_cat slug */
	public static function grade_cats() {
		return array(
			0 => 'kindergarten',
			1 => 'first-grade',
			2 => 'second-grade-shop-by-grade-level',
			3 => 'third-grade-shop-by-grade-level',
			4 => 'fourth-grade-shop-by-grade-level',
			5 => 'fifth-grade-shop-by-grade-level',
			6 => 'sixth-grade',
		);
	}

	/** Old TPT store category IDs => where they live on this site. */
	public static function tpt_category_map() {
		$shop = '/shop/?_benchmark_advance=';
		return array(
			'300043' => $shop . 'benchmark-text-dependent-questions',
			'334957' => $shop . 'benchmark-close-reading-companions',
			'302111' => $shop . 'benchmark-word-work-pamphlets',
			'311059' => $shop . 'benchmark-writing-booklets',
			'407244' => $shop . 'benchmark-high-frequency-word-practice',
			'414725' => $shop . 'benchmark-spelling-tests',
			'422998' => $shop . 'benchmark-hands-on-word-work',
			'565644' => '/product-category/diagnostic-reading-assessments/',
			'501966' => '/product-category/diagnostic-math-assessments/',
			'501261' => '/product-category/interactive-math-practice-bundles/',
			'582983' => '/?s=phonics+booklets&post_type=product',
		);
	}

	public static function defaults() {
		return array(
			'eyebrow'  => 'Looking for my TPT store?',
			'headline' => 'You found the home of Markers and Minions',
			'intro'    => "Every resource in my TPT store is right here in my own shop too, along with a bunch of things I only make for this site. When you shop here, everything you buy lives in one free account you can download from anytime, and you're buying straight from me (which honestly helps more than you know).",
			'faq'      => "Are these the same resources as the ones on TPT?|Yes, they're the same resources I make and sell on TPT, at the same prices. Anything new I make goes on my website only, so you won't find it on TPT.\nWill my old TPT purchases still work?|Yes. Anything you bought on TPT stays in your TPT purchases. If you'd like everything in one place, you can bring your TPT purchases into a free account here and I'll send you a $10 coupon as a thank-you.\nIs your TPT store closing?|No, it's staying open, but new resources only go on my website, so this is the place to find everything.\nCan my school buy from you?|Yes. Schools and districts can get a quote, a W-9 and an invoice, or pay with a purchase order on my school orders page.",
		);
	}

	public static function opt( $key ) {
		$o = get_option( self::OPT, array() );
		$d = self::defaults();
		return ( isset( $o[ $key ] ) && '' !== trim( $o[ $key ] ) ) ? $o[ $key ] : $d[ $key ];
	}

	public static function init() {
		add_shortcode( 'mm_tpt_bridge', array( __CLASS__, 'sc_tpt' ) );
		add_shortcode( 'mm_unit_hub', array( __CLASS__, 'sc_hub' ) );
		add_shortcode( 'mm_unit_page', array( __CLASS__, 'sc_unit' ) );
		add_action( 'template_redirect', array( __CLASS__, 'forward' ), 1 );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'assets' ) );
		add_action( 'save_post_product', array( __CLASS__, 'flush_cache' ) );
		add_action( 'admin_menu', array( __CLASS__, 'admin_menu' ) );
		add_action( 'admin_init', array( __CLASS__, 'register_setting' ) );
		add_filter( 'wpseo_title', array( __CLASS__, 'seo_title' ) );
		add_filter( 'wpseo_opengraph_title', array( __CLASS__, 'seo_title' ) );
		add_filter( 'wpseo_metadesc', array( __CLASS__, 'seo_desc' ) );
		add_filter( 'wpseo_opengraph_desc', array( __CLASS__, 'seo_desc' ) );
		add_filter( 'pre_get_document_title', array( __CLASS__, 'doc_title' ), 20 );
		add_action( 'admin_init', array( __CLASS__, 'maybe_create_pages' ) );
		add_filter( 'wpseo_robots', array( __CLASS__, 'robots' ) );
	}

	/* ---------------------------------------------------------------
	 * Pages
	 * ------------------------------------------------------------- */

	public static function activate() {
		self::create_pages();
		update_option( 'mmtb_pages_version', MMTB_VERSION );
	}

	public static function maybe_create_pages() {
		if ( get_option( 'mmtb_pages_version' ) !== MMTB_VERSION ) {
			self::flush_cache();
			self::create_pages();
			update_option( 'mmtb_pages_version', MMTB_VERSION );
		}
	}

	private static function ensure_page( $slug, $title, $content, $parent = 0 ) {
		$existing = get_page_by_path( $parent ? get_post_field( 'post_name', $parent ) . '/' . $slug : $slug );
		if ( $existing ) {
			return $existing->ID;
		}
		return wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_name'    => $slug,
				'post_title'   => $title,
				'post_content' => $content,
				'post_parent'  => $parent,
				'meta_input'   => array( '_mmtb_page' => 1 ),
			)
		);
	}

	public static function create_pages() {
		self::ensure_page( 'tpt', 'Looking for my TPT store?', '[mm_tpt_bridge]' );
		$hub = self::ensure_page( self::HUB_SLUG, 'Resources for Benchmark Advance by Unit', '[mm_unit_hub]' );
		if ( ! $hub || is_wp_error( $hub ) ) {
			return;
		}
		foreach ( self::grades() as $g => $info ) {
			for ( $u = 1; $u <= 10; $u++ ) {
				$slug  = self::unit_slug( $g, $u );
				$title = sprintf( '%s Unit %d Resources for Benchmark Advance', $info[0], $u );
				self::ensure_page( $slug, $title, sprintf( '[mm_unit_page grade="%d" unit="%d"]', $g, $u ), $hub );
			}
		}
	}

	public static function unit_slug( $g, $u ) {
		return ( 0 === (int) $g ? 'kindergarten' : 'grade-' . (int) $g ) . '-unit-' . (int) $u;
	}

	public static function unit_url( $g, $u ) {
		return home_url( '/' . self::HUB_SLUG . '/' . self::unit_slug( $g, $u ) . '/' );
	}

	/* ---------------------------------------------------------------
	 * Old TPT link forwarder
	 *   /tpt/?p=5080193                      -> product with that TPT ID
	 *   /tpt/Product/Anything-5080193        -> same
	 *   /tpt/?c=334957                       -> matching shop section
	 * ------------------------------------------------------------- */

	public static function forward() {
		$path = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '';
		$p    = wp_parse_url( $path, PHP_URL_PATH );
		if ( ! $p || 0 !== strpos( trailingslashit( $p ), '/tpt/' ) ) {
			return;
		}
		$tpt_id = '';
		if ( ! empty( $_GET['p'] ) ) {
			$tpt_id = preg_replace( '/\D/', '', wp_unslash( $_GET['p'] ) );
		} elseif ( preg_match( '#/tpt/.*?(\d{6,9})/?$#', $p, $m ) ) {
			$tpt_id = $m[1];
		}
		if ( $tpt_id ) {
			$pid = self::product_for_tpt( $tpt_id );
			if ( $pid ) {
				wp_safe_redirect( add_query_arg( 'utm_source', 'tpt_link', get_permalink( $pid ) ), 301 );
				exit;
			}
		}
		if ( ! empty( $_GET['c'] ) ) {
			$c   = preg_replace( '/\D/', '', wp_unslash( $_GET['c'] ) );
			$map = self::tpt_category_map();
			if ( isset( $map[ $c ] ) ) {
				wp_safe_redirect( home_url( $map[ $c ] ), 301 );
				exit;
			}
		}
		// Anything else under /tpt/... lands on the /tpt/ page itself.
		if ( '/tpt' !== untrailingslashit( $p ) ) {
			wp_safe_redirect( home_url( '/tpt/' ), 302 );
			exit;
		}
	}

	public static function product_for_tpt( $tpt_id ) {
		global $wpdb;
		$tpt_id = preg_replace( '/\D/', '', (string) $tpt_id );
		if ( ! $tpt_id ) {
			return 0;
		}
		$cache = get_transient( 'mmtb_tpt_' . $tpt_id );
		if ( false !== $cache ) {
			return (int) $cache;
		}
		$pid = (int) $wpdb->get_var(
			$wpdb->prepare(
				"SELECT pm.post_id FROM {$wpdb->postmeta} pm
				 JOIN {$wpdb->posts} p ON p.ID = pm.post_id
				 WHERE pm.meta_key = '_mm_tpt_slug' AND pm.meta_value REGEXP %s
				 AND p.post_type = 'product' AND p.post_status = 'publish'
				 ORDER BY p.ID ASC LIMIT 1",
				'(^|[^0-9])' . $tpt_id . '([^0-9]|$)'
			)
		);
		set_transient( 'mmtb_tpt_' . $tpt_id, $pid, DAY_IN_SECONDS );
		return $pid;
	}

	/* ---------------------------------------------------------------
	 * Assets
	 * ------------------------------------------------------------- */

	public static function assets() {
		if ( ! is_page() ) {
			return;
		}
		$post = get_post();
		if ( ! $post || ( ! has_shortcode( $post->post_content, 'mm_tpt_bridge' ) && ! has_shortcode( $post->post_content, 'mm_unit_hub' ) && ! has_shortcode( $post->post_content, 'mm_unit_page' ) ) ) {
			return;
		}
		wp_register_style( 'mmtb', false, array(), MMTB_VERSION );
		wp_enqueue_style( 'mmtb' );
		wp_add_inline_style( 'mmtb', self::css() . 'body.page-id-' . (int) $post->ID . ' .elementor-widget-theme-page-title,body.page-id-' . (int) $post->ID . ' .entry-header{display:none!important}' );
		wp_register_script( 'mmtb', '', array(), MMTB_VERSION, true );
		wp_enqueue_script( 'mmtb' );
		wp_add_inline_script( 'mmtb', self::js() );
	}

	private static function css() {
		return '
.mmtb{--teal:#145252;--ink:#1f2a2a;--pink:#ed758a;--pinktext:#de8199;--line:#cfe5e5;--soft:#f3f9f9;font-family:Outfit,sans-serif;color:var(--ink);max-width:1180px;margin:0 auto;padding:56px 20px 72px}
.mmtb.mmtb p{font-family:inherit;color:#4d5a5a;font-size:17px;line-height:1.6;margin:0 0 14px}
.mmtb-head{text-align:center;max-width:760px;margin:0 auto 34px}
.mmtb-eyebrow{display:block;color:var(--pinktext);font-size:12px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;margin-bottom:12px}
.mmtb.mmtb h1,.mmtb.mmtb h2.mmtb-title{font-family:Outfit,sans-serif;color:var(--teal);font-size:clamp(28px,4vw,36px);font-weight:600;line-height:1.2;margin:0 0 16px}
.mmtb.mmtb h2{font-family:Outfit,sans-serif;color:var(--ink);font-size:26px;font-weight:600;margin:0 0 14px}
.mmtb.mmtb h3{font-family:Outfit,sans-serif;color:var(--ink);font-size:20px;font-weight:600;margin:0 0 8px}
.mmtb-chips{display:flex;flex-wrap:wrap;justify-content:center;gap:10px;margin:22px 0 0}
.mmtb-chip{display:inline-block;border:1.4px solid var(--line);background:#fff;color:var(--teal)!important;border-radius:999px;padding:9px 18px;font-weight:700;font-size:15px;text-decoration:none!important;transition:background .15s,border-color .15s}
.mmtb-chip:hover,.mmtb-chip.is-on{background:var(--soft);border-color:var(--teal)}
.mmtb-cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:20px;margin:44px 0}
.mmtb-card{border:1.4px solid var(--line);border-radius:18px;padding:26px 24px;background:#fff;display:flex;flex-direction:column}
.mmtb-card.is-feature{background:var(--soft);border-color:var(--teal)}
.mmtb-card p{font-size:16px;flex:1}
.mmtb-btn{display:inline-block;align-self:flex-start;background:var(--pink);color:#fff!important;border-radius:999px;padding:11px 22px;font-weight:700;font-size:15px;text-decoration:none!important;margin-top:6px}
.mmtb-btn.is-ghost{background:#fff;color:var(--teal)!important;border:1.4px solid var(--teal)}
.mmtb-band{border-top:1px solid var(--line);margin-top:48px;padding-top:40px}
.mmtb-faq details{border-bottom:1px solid var(--line);padding:16px 0}
.mmtb-faq summary{cursor:pointer;font-weight:600;font-size:17px;color:var(--ink);list-style:none}
.mmtb-faq summary::-webkit-details-marker{display:none}
.mmtb-faq summary:after{content:"+";float:right;color:var(--teal);font-weight:700}
.mmtb-faq details[open] summary:after{content:"\2013"}
.mmtb-faq details p{margin:10px 0 0}
.mmtb-units{display:grid;grid-template-columns:repeat(auto-fill,minmax(210px,1fr));gap:12px;margin-top:8px}
.mmtb-unit{display:block;border:1.4px solid var(--line);border-radius:14px;padding:14px 16px;text-decoration:none!important;color:var(--ink)!important;background:#fff}
.mmtb-unit:hover{border-color:var(--teal);background:var(--soft)}
.mmtb-unit b{display:block;color:var(--teal);font-size:15px}
.mmtb-unit span{font-size:14px;color:#5b6868}
.mmtb-grade{margin:0 0 40px;scroll-margin-top:120px}
.mmtb-rowwrap{position:relative;margin:0 0 34px}
.mmtb-rowhead{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:6px}
.mmtb-arrows{display:flex;gap:8px}
.mmtb-arr{width:36px;height:36px;border-radius:50%;border:1.4px solid var(--line);background:#fff;color:var(--teal);font-size:18px;line-height:1;cursor:pointer}
.mmtb-arr:hover{border-color:var(--teal)}
.mmtb-row ul.products{display:flex!important;flex-wrap:nowrap!important;gap:18px;overflow-x:auto;scroll-snap-type:x mandatory;margin:0!important;padding:6px 2px 14px!important;scrollbar-width:thin}
.mmtb-row ul.products:before,.mmtb-row ul.products:after{display:none!important}
.mmtb-row ul.products li.product{flex:0 0 230px!important;width:230px!important;max-width:230px!important;margin:0!important;scroll-snap-align:start;float:none!important}
.mmtb-note.mmtb-note{font-size:14px!important;color:#6b7777!important}
.mmtb-sub{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:16px;background:var(--soft);border:1.4px solid var(--teal);border-radius:18px;padding:24px 26px;margin:10px 0 40px}
.mmtb-sub p{margin:0;flex:1 1 380px}
.mmtb-crumbs{font-size:14px;margin-bottom:10px}
.mmtb-crumbs a{color:var(--teal)!important}
.mmtb-pager{display:flex;justify-content:space-between;gap:12px;margin-top:30px}
@media(max-width:600px){.mmtb{padding-top:36px}.mmtb-row ul.products li.product{flex-basis:200px!important;width:200px!important}}
';
	}

	private static function js() {
		return "document.addEventListener('click',function(e){var b=e.target.closest('.mmtb-arr');if(!b)return;var w=b.closest('.mmtb-rowwrap');var ul=w&&w.querySelector('ul.products');if(!ul)return;ul.scrollBy({left:(b.dataset.dir==='prev'?-1:1)*ul.clientWidth*0.85,behavior:'smooth'});});";
	}

	/* ---------------------------------------------------------------
	 * /tpt/ page
	 * ------------------------------------------------------------- */

	private static function grade_chips( $current = null, $to = 'shop' ) {
		$out = '<div class="mmtb-chips">';
		foreach ( self::grades() as $g => $info ) {
			if ( 'shop' === $to ) {
				$url = home_url( '/shop/?_grade_level=' . $info[1] );
			} else {
				$url = home_url( '/' . self::HUB_SLUG . '/#grade-' . $g );
			}
			$out .= '<a class="mmtb-chip' . ( null !== $current && (int) $current === $g ? ' is-on' : '' ) . '" href="' . esc_url( $url ) . '">' . esc_html( $info[0] ) . '</a>';
		}
		return $out . '</div>';
	}

	public static function sc_tpt() {
		$o  = '<div class="mmtb mmtb-tpt">';
		$o .= '<div class="mmtb-head"><span class="mmtb-eyebrow">' . esc_html( self::opt( 'eyebrow' ) ) . '</span>';
		$o .= '<h1>' . esc_html( self::opt( 'headline' ) ) . '</h1>';
		$o .= wpautop( esc_html( self::opt( 'intro' ) ) );
		$o .= '<p><strong>Shop by grade</strong></p>' . self::grade_chips() . '</div>';

		$o .= '<div class="mmtb-cards">';
		$o .= '<div class="mmtb-card is-feature"><h3>Already bought from me on TPT?</h3><p>Bring your TPT purchases into a free account here so everything is in one place, and I\'ll send you a $10 coupon as a thank-you.</p><a class="mmtb-btn" href="' . esc_url( home_url( '/bring-your-purchases/?utm_source=tpt_page' ) ) . '">Bring my purchases over</a></div>';
		$o .= '<div class="mmtb-card"><h3>Resources you won\'t find on TPT</h3><p>Everything new I make goes on my website only, so you won\'t find it on TPT.</p><a class="mmtb-btn is-ghost" href="' . esc_url( home_url( '/not-on-tpt/?utm_source=tpt_page' ) ) . '">See what\'s only here</a></div>';
		$o .= '<div class="mmtb-card"><h3>Want everything for your grade?</h3><p>The subscription gives you every resource for your grade (1st through 5th), organized by unit, plus my teacher tools for planning your week.</p><a class="mmtb-btn is-ghost" href="' . esc_url( home_url( '/subscription/?utm_source=tpt_page' ) ) . '">See the subscription</a></div>';
		$o .= '</div>';

		$o .= '<div class="mmtb-band"><div class="mmtb-head" style="margin-bottom:18px"><h2>Teaching Benchmark Advance?</h2><p>Pick your grade and unit to see everything I\'ve made for it in one place.</p></div>';
		$o .= self::grade_chips( null, 'hub' ) . '</div>';

		$o .= '<div class="mmtb-band"><div class="mmtb-sub" style="margin:0"><p><strong>Buying for your school or district?</strong> You can request a quote, download my W-9, pay by invoice or use a purchase order.</p><a class="mmtb-btn is-ghost" href="' . esc_url( home_url( '/school-orders/?utm_source=tpt_page' ) ) . '">School orders</a></div></div>';

		$faq = array_filter( array_map( 'trim', explode( "\n", self::opt( 'faq' ) ) ) );
		if ( $faq ) {
			$o .= '<div class="mmtb-band mmtb-faq"><h2>Questions teachers ask</h2>';
			foreach ( $faq as $line ) {
				$parts = array_map( 'trim', explode( '|', $line, 2 ) );
				if ( count( $parts ) < 2 ) {
					continue;
				}
				$o .= '<details><summary>' . esc_html( $parts[0] ) . '</summary><p>' . esc_html( $parts[1] ) . '</p></details>';
			}
			$o .= '</div>';
		}
		return $o . '</div>';
	}

	/* ---------------------------------------------------------------
	 * Unit data
	 * ------------------------------------------------------------- */

	public static function flush_cache() {
		global $wpdb;
		$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_mmtb_u_%' OR option_name LIKE '_transient_timeout_mmtb_u_%' OR option_name LIKE '_transient_mmtb_topics%' OR option_name LIKE '_transient_timeout_mmtb_topics%'" );
	}

	/** Unit topic names, read from the Teaching Slides titles ("... Unit 3 Teaching Slides | Government at Work | ..."). */
	public static function topics() {
		$t = get_transient( 'mmtb_topics' );
		if ( is_array( $t ) ) {
			return $t;
		}
		$t     = array();
		$names = array( 0 => 'kindergarten', 1 => 'first', 2 => 'second', 3 => 'third', 4 => 'fourth', 5 => 'fifth', 6 => 'sixth' );
		$q     = new WP_Query(
			array(
				'post_type'      => 'product',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'tax_query'      => array( array( 'taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => 'benchmark-teaching-slides' ) ),
				'no_found_rows'  => true,
			)
		);
		foreach ( $q->posts as $id ) {
			$title = get_the_title( $id );
			if ( ! preg_match( '/Unit\s+(\d{1,2})\s+Teaching Slides\s*\|\s*([^|]+)/i', $title, $m ) ) {
				continue;
			}
			if ( preg_match( '/editable|google slides|aligned|powerpoint|edition/i', $m[2] ) ) {
				continue; // not a unit topic name
			}
			foreach ( $names as $g => $n ) {
				if ( stripos( $title, $n ) !== false && ( 0 !== $g || stripos( $title, 'kindergarten' ) !== false ) ) {
					$t[ $g ][ (int) $m[1] ] = html_entity_decode( trim( $m[2] ), ENT_QUOTES );
					break;
				}
			}
		}
		set_transient( 'mmtb_topics', $t, 12 * HOUR_IN_SECONDS );
		return $t;
	}

	public static function topic( $g, $u ) {
		$t = self::topics();
		return isset( $t[ $g ][ $u ] ) ? $t[ $g ][ $u ] : '';
	}

	/** Product line name for grouping (first Benchmark subcategory). */
	private static function line_of( $pid ) {
		$terms = get_the_terms( $pid, 'product_cat' );
		if ( ! $terms || is_wp_error( $terms ) ) {
			return 'More resources';
		}
		$skip = array( 'benchmark-advance-resources', 'shop-by-grade-level', 'literacy-teaching-resources', 'benchmark-bundles', 'grade-level-bundles' );
		$skip = array_merge( $skip, array_values( self::grade_cats() ) );
		foreach ( $terms as $term ) {
			if ( ! in_array( $term->slug, $skip, true ) ) {
				return html_entity_decode( preg_replace( '/^Benchmark\s+/i', '', $term->name ), ENT_QUOTES );
			}
		}
		return 'More resources';
	}

	/** Product IDs for one grade and unit, grouped by product line. */
	public static function unit_products( $g, $u ) {
		$key    = 'mmtb_u_' . $g . '_' . $u;
		$cached = get_transient( $key );
		if ( is_array( $cached ) ) {
			return $cached;
		}
		$cats = self::grade_cats();
		$ids  = array();

		// 1. Subscription unit tags (_mmmd_unit + _mmmd_grades).
		$q1 = new WP_Query(
			array(
				'post_type'      => 'product',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'no_found_rows'  => true,
				'meta_query'     => array(
					'relation' => 'AND',
					array( 'key' => '_mmmd_unit', 'value' => (string) $u ),
					array( 'key' => '_mmmd_grades', 'value' => '"' . $g . '"', 'compare' => 'LIKE' ),
				),
			)
		);
		$ids = array_merge( $ids, $q1->posts );

		// 2. Titles that name this one unit, in this grade.
		$q2 = new WP_Query(
			array(
				'post_type'      => 'product',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'no_found_rows'  => true,
				'tax_query'      => array(
					'relation' => 'AND',
					array( 'taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => $cats[ $g ] ),
					array( 'taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => 'benchmark-advance-resources' ),
				),
			)
		);
		foreach ( $q2->posts as $id ) {
			$title = get_the_title( $id );
			if ( preg_match( '/\bUnit\s*' . $u . '\b(?!\s*(?:to|-|–|and|&|,))/i', $title ) && ! preg_match( '/\bUnits\b/i', $title ) ) {
				$ids[] = $id;
			}
		}

		$ids    = array_values( array_unique( array_map( 'intval', $ids ) ) );
		$groups = array();
		foreach ( $ids as $id ) {
			$p = wc_get_product( $id );
			if ( ! $p || ! $p->is_visible() || in_array( $p->get_type(), array( 'subscription', 'variable-subscription' ), true ) ) {
				continue;
			}
			$groups[ self::line_of( $id ) ][] = $id;
		}
		ksort( $groups );

		// Year-long options for this grade (bundles that cover Units 1 to 10 or a half year).
		$q3   = new WP_Query(
			array(
				'post_type'      => 'product',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'no_found_rows'  => true,
				'tax_query'      => array(
					'relation' => 'AND',
					array( 'taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => $cats[ $g ] ),
					array( 'taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => array( 'benchmark-bundles', 'grade-level-bundles' ) ),
				),
			)
		);
		$year = array();
		foreach ( $q3->posts as $id ) {
			$title = get_the_title( $id );
			if ( preg_match( '/Units?\s+(\d+)\s*(?:to|-|–)\s*(\d+)/i', $title, $m ) && ( $u < (int) $m[1] || $u > (int) $m[2] ) ) {
				continue; // half-year bundle that doesn't cover this unit
			}
			$year[] = (int) $id;
		}

		$data = array( 'groups' => $groups, 'year' => $year );
		set_transient( $key, $data, 12 * HOUR_IN_SECONDS );
		return $data;
	}

	private static function product_row( $title, $ids, $note = '' ) {
		if ( empty( $ids ) ) {
			return '';
		}
		global $post, $product;
		$saved_post    = $post;
		$saved_product = $product;
		ob_start();
		echo '<div class="mmtb-rowwrap"><div class="mmtb-rowhead"><h3>' . esc_html( $title ) . '</h3>';
		if ( count( $ids ) > 3 ) {
			echo '<div class="mmtb-arrows"><button type="button" class="mmtb-arr" data-dir="prev" aria-label="Scroll back">&#8249;</button><button type="button" class="mmtb-arr" data-dir="next" aria-label="Scroll forward">&#8250;</button></div>';
		}
		echo '</div>';
		if ( $note ) {
			echo '<p class="mmtb-note">' . esc_html( $note ) . '</p>';
		}
		echo '<div class="mmtb-row woocommerce"><ul class="products columns-4">';
		foreach ( $ids as $id ) {
			$post = get_post( $id ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride
			if ( ! $post ) {
				continue;
			}
			setup_postdata( $post );
			$product = wc_get_product( $id ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride
			wc_get_template_part( 'content', 'product' );
		}
		echo '</ul></div></div>';
		$post    = $saved_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
		$product = $saved_product; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
		if ( $post ) {
			setup_postdata( $post );
		} else {
			wp_reset_postdata();
		}
		return ob_get_clean();
	}

	/* ---------------------------------------------------------------
	 * Hub page
	 * ------------------------------------------------------------- */

	public static function sc_hub() {
		$o  = '<div class="mmtb mmtb-hub"><div class="mmtb-head"><span class="mmtb-eyebrow">Benchmark Advance</span>';
		$o .= '<h1>Resources for Benchmark Advance by grade and unit</h1>';
		$o .= '<p>Pick your grade and unit to see everything I\'ve made for it, all on one page, so you can grab what you need without digging.</p>';
		$o .= self::grade_chips( null, 'hub' ) . '</div>';
		foreach ( self::grades() as $g => $info ) {
			$o .= '<section class="mmtb-grade" id="grade-' . (int) $g . '"><h2>' . esc_html( $info[0] ) . '</h2><div class="mmtb-units">';
			for ( $u = 1; $u <= 10; $u++ ) {
				$ud = self::unit_products( $g, $u );
				if ( empty( $ud['groups'] ) ) {
					continue; // nothing made for this unit yet, so no tile
				}
				$topic = self::topic( $g, $u );
				$o    .= '<a class="mmtb-unit" href="' . esc_url( self::unit_url( $g, $u ) ) . '"><b>Unit ' . $u . '</b>' . ( $topic ? '<span>' . esc_html( $topic ) . '</span>' : '' ) . '</a>';
			}
			$o .= '</div></section>';
		}
		$o .= '<div class="mmtb-sub"><p><strong>Brought here from TPT?</strong> Bring your TPT purchases into a free account here and I\'ll send you a $10 coupon as a thank-you.</p><a class="mmtb-btn" href="' . esc_url( home_url( '/bring-your-purchases/?utm_source=unit_hub' ) ) . '">Bring my purchases over</a></div>';
		return $o . '</div>';
	}

	/* ---------------------------------------------------------------
	 * One unit page
	 * ------------------------------------------------------------- */

	public static function sc_unit( $atts ) {
		$a = shortcode_atts( array( 'grade' => 1, 'unit' => 1 ), $atts );
		$g = max( 0, min( 6, (int) $a['grade'] ) );
		$u = max( 1, min( 10, (int) $a['unit'] ) );
		if ( ! function_exists( 'wc_get_product' ) ) {
			return '';
		}
		$grades = self::grades();
		$label  = $grades[ $g ][0];
		$topic  = self::topic( $g, $u );
		$data   = self::unit_products( $g, $u );

		$o  = '<div class="mmtb mmtb-unitpage">';
		$o .= '<div class="mmtb-crumbs"><a href="' . esc_url( home_url( '/' . self::HUB_SLUG . '/#grade-' . $g ) ) . '">All ' . esc_html( $label ) . ' units</a></div>';
		$o .= '<div class="mmtb-head"><span class="mmtb-eyebrow">Benchmark Advance &middot; ' . esc_html( $label ) . ' &middot; Unit ' . $u . '</span>';
		$o .= '<h1>' . esc_html( $label . ' Unit ' . $u . ( $topic ? ': ' . $topic : '' ) ) . '</h1>';
		$o .= '<p>Here\'s everything I\'ve made for ' . esc_html( $label ) . ', Unit ' . $u . ' of Benchmark Advance, in one place, so you can grab what you need for the unit. Each listing shows which editions it\'s aligned to.</p></div>';

		if ( $g >= 1 && $g <= 5 ) {
			$o .= '<div class="mmtb-sub"><p><strong>Want all of it?</strong> Everything on this page (and the rest of the year for ' . esc_html( strtolower( $label ) ) . ') is part of my subscription, organized by unit, and you can try it free.</p><a class="mmtb-btn" href="' . esc_url( home_url( '/try/?utm_source=unit_page&utm_content=g' . $g . 'u' . $u ) ) . '">Try it free</a></div>';
		}

		if ( empty( $data['groups'] ) ) {
			$o .= '<p>I\'m still adding resources for this unit. In the meantime, <a href="' . esc_url( home_url( '/shop/?_grade_level=' . $grades[ $g ][1] ) ) . '">browse everything for ' . esc_html( strtolower( $label ) ) . '</a>.</p>';
		}
		$unit_ids = array();
		foreach ( $data['groups'] as $line => $ids ) {
			$unit_ids = array_merge( $unit_ids, $ids );
		}
		$o .= self::product_row( 'Made for ' . $label . ' Unit ' . $u, $unit_ids );
		if ( ! empty( $data['year'] ) ) {
			$o .= self::product_row( 'Covering this unit and more', $data['year'], 'Bundles that include Unit ' . $u . ' along with the rest of the year (or half year).' );
		}

		$prev = $u > 1 ? $u - 1 : 0;
		$next = $u < 10 ? $u + 1 : 0;
		$o   .= '<div class="mmtb-pager">';
		$o   .= $prev ? '<a class="mmtb-chip" href="' . esc_url( self::unit_url( $g, $prev ) ) . '">&#8249; Unit ' . $prev . '</a>' : '<span></span>';
		$o   .= $next ? '<a class="mmtb-chip" href="' . esc_url( self::unit_url( $g, $next ) ) . '">Unit ' . $next . ' &#8250;</a>' : '<span></span>';
		$o   .= '</div>';

		$o .= '<div class="mmtb-band"><div class="mmtb-sub" style="margin:0"><p><strong>Bought from me on TPT before?</strong> Bring those purchases into a free account here and I\'ll send you a $10 coupon. Buying for a school? <a href="' . esc_url( home_url( '/school-orders/' ) ) . '">School orders are here</a>.</p><a class="mmtb-btn is-ghost" href="' . esc_url( home_url( '/bring-your-purchases/?utm_source=unit_page' ) ) . '">Bring my purchases over</a></div></div>';
		return $o . '</div>';
	}

	/* ---------------------------------------------------------------
	 * SEO titles and descriptions (Yoast)
	 * ------------------------------------------------------------- */

	private static function current_unit() {
		if ( ! is_page() ) {
			return null;
		}
		$post = get_post();
		if ( ! $post || ! preg_match( '/\[mm_unit_page grade="(\d)" unit="(\d+)"\]/', $post->post_content, $m ) ) {
			return null;
		}
		return array( (int) $m[1], (int) $m[2] );
	}

	private static function is_tpt_page() {
		$post = is_page() ? get_post() : null;
		return $post && has_shortcode( $post->post_content, 'mm_tpt_bridge' );
	}

	private static function is_hub_page() {
		$post = is_page() ? get_post() : null;
		return $post && has_shortcode( $post->post_content, 'mm_unit_hub' );
	}

	public static function seo_title( $title ) {
		$cu = self::current_unit();
		if ( $cu ) {
			$grades = self::grades();
			$topic  = self::topic( $cu[0], $cu[1] );
			return sprintf( '%s Unit %d%s Resources for Benchmark Advance | Markers and Minions', $grades[ $cu[0] ][0], $cu[1], $topic ? ' (' . $topic . ')' : '' );
		}
		if ( self::is_tpt_page() ) {
			return 'Markers and Minions TPT Store | Shop Direct on My Website';
		}
		if ( self::is_hub_page() ) {
			return 'Resources for Benchmark Advance by Grade and Unit | Markers and Minions';
		}
		return $title;
	}

	public static function robots( $robots ) {
		$cu = self::current_unit();
		if ( $cu ) {
			$d = self::unit_products( $cu[0], $cu[1] );
			if ( empty( $d['groups'] ) ) {
				return 'noindex, follow';
			}
		}
		return $robots;
	}

	public static function doc_title( $title ) {
		if ( defined( 'WPSEO_VERSION' ) ) {
			return $title;
		}
		$new = self::seo_title( '' );
		return $new ? $new : $title;
	}

	public static function seo_desc( $desc ) {
		$cu = self::current_unit();
		if ( $cu ) {
			$grades = self::grades();
			$topic  = self::topic( $cu[0], $cu[1] );
			return sprintf( 'Everything Markers and Minions has made for %s Unit %d%s of Benchmark Advance in one place: slides, word work, close reading, writing and more.', $grades[ $cu[0] ][0], $cu[1], $topic ? ' (' . $topic . ')' : '' );
		}
		if ( self::is_tpt_page() ) {
			return 'Looking for the Markers and Minions TPT store? Every resource is here on my own shop too, plus resources you won\'t find on TPT. Bring your TPT purchases over for a $10 coupon.';
		}
		if ( self::is_hub_page() ) {
			return 'Find resources for Benchmark Advance by grade and unit, K through 6, from Markers and Minions.';
		}
		return $desc;
	}

	/* ---------------------------------------------------------------
	 * Settings (wording on the /tpt/ page)
	 * ------------------------------------------------------------- */

	public static function admin_menu() {
		add_submenu_page( 'woocommerce', 'TPT Bridge', 'TPT Bridge', 'manage_woocommerce', 'mmtb', array( __CLASS__, 'settings_page' ) );
	}

	public static function register_setting() {
		register_setting(
			'mmtb',
			self::OPT,
			array(
				'sanitize_callback' => function ( $in ) {
					$out = array();
					foreach ( array( 'eyebrow', 'headline', 'intro', 'faq' ) as $k ) {
						$out[ $k ] = isset( $in[ $k ] ) ? sanitize_textarea_field( $in[ $k ] ) : '';
					}
					return $out;
				},
			)
		);
	}

	public static function settings_page() {
		$f = array(
			'eyebrow'  => array( 'Small label above the headline', 1 ),
			'headline' => array( 'Headline', 1 ),
			'intro'    => array( 'Intro paragraph', 5 ),
			'faq'      => array( 'Questions (one per line: question | answer)', 10 ),
		);
		echo '<div class="wrap"><h1>TPT Bridge</h1><p>Wording for the <a href="' . esc_url( home_url( '/tpt/' ) ) . '" target="_blank">/tpt/ page</a>. Leave a box empty to use the original wording.</p>';
		echo '<p>Old TPT links forward here automatically: <code>/tpt/?p=TPT-PRODUCT-ID</code> opens the matching product, and <code>/tpt/?c=TPT-CATEGORY-ID</code> opens the matching shop section. Unit pages live at <a href="' . esc_url( home_url( '/' . self::HUB_SLUG . '/' ) ) . '" target="_blank">/' . esc_html( self::HUB_SLUG ) . '/</a>.</p>';
		echo '<form method="post" action="options.php">';
		settings_fields( 'mmtb' );
		$o = get_option( self::OPT, array() );
		echo '<table class="form-table">';
		foreach ( $f as $k => $info ) {
			$val = isset( $o[ $k ] ) && '' !== $o[ $k ] ? $o[ $k ] : self::defaults()[ $k ];
			echo '<tr><th scope="row">' . esc_html( $info[0] ) . '</th><td>';
			if ( 1 === $info[1] ) {
				echo '<input class="large-text" name="' . esc_attr( self::OPT . '[' . $k . ']' ) . '" value="' . esc_attr( $val ) . '">';
			} else {
				echo '<textarea class="large-text" rows="' . (int) $info[1] . '" name="' . esc_attr( self::OPT . '[' . $k . ']' ) . '">' . esc_textarea( $val ) . '</textarea>';
			}
			echo '</td></tr>';
		}
		echo '</table>';
		submit_button();
		echo '</form><form method="post"><input type="hidden" name="mmtb_flush" value="1">';
		wp_nonce_field( 'mmtb_flush' );
		submit_button( 'Refresh unit pages now', 'secondary' );
		echo '</form></div>';
		if ( ! empty( $_POST['mmtb_flush'] ) && check_admin_referer( 'mmtb_flush' ) ) {
			self::flush_cache();
			echo '<div class="notice notice-success"><p>Unit pages refreshed.</p></div>';
		}
	}
}

register_activation_hook( __FILE__, array( 'MM_TPT_Bridge', 'activate' ) );
add_action( 'plugins_loaded', array( 'MM_TPT_Bridge', 'init' ) );
