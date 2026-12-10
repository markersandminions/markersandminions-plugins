<?php
/**
 * Subscriber Library: smart tiles on the library page, and a "library mode" for the shop
 * (/shop/?mylibrary=1) that shows only what the subscriber's plan includes, with the shop's
 * own filters, no prices and no Add to Cart.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mmmd_lib_mode() {
	if ( ! is_user_logged_in() ) {
		return false;
	}
	if ( ! empty( $_GET['mylibrary'] ) ) { // phpcs:ignore
		return true;
	}
	if ( function_exists( 'FWP' ) && isset( FWP()->facet ) && ! empty( FWP()->facet->http_params['get']['mylibrary'] ) ) {
		return true;
	}
	return false;
}

function mmmd_lib_page_url() {
	$p = get_page_by_path( 'member-library' );
	return $p ? get_permalink( $p ) : home_url( '/member-library/' );
}

function mmmd_lib_shop_url( $args = array() ) {
	return add_query_arg( array_merge( array( 'mylibrary' => 1 ), $args ), wc_get_page_permalink( 'shop' ) );
}

/* The shop owner previews as a subscriber of the grade and path she picks. */
function mmmd_lib_mships( $uid ) {
	if ( user_can( $uid, 'manage_woocommerce' ) ) {
		if ( isset( $_GET['lib_grade'] ) ) { // phpcs:ignore
			update_user_meta( $uid, 'mmmd_lib_preview', array(
				'grade' => sanitize_key( wp_unslash( $_GET['lib_grade'] ) ), // phpcs:ignore
				'tier'  => isset( $_GET['lib_tier'] ) && 'essentials' === $_GET['lib_tier'] ? 'essentials' : 'complete', // phpcs:ignore
			) );
		}
		$p = get_user_meta( $uid, 'mmmd_lib_preview', true );
		$p = is_array( $p ) ? $p : array( 'grade' => '3', 'tier' => 'complete' );
		return array( array( 'grade' => (string) $p['grade'], 'plan' => 'annual', 'tier' => $p['tier'] ) );
	}
	return mmmd_user_memberships( $uid );
}

function mmmd_lib_ids( $uid ) {
	static $memo = array();
	if ( isset( $memo[ $uid ] ) ) {
		return $memo[ $uid ];
	}
	$mships = mmmd_lib_mships( $uid );
	$out    = array();
	if ( $mships ) {
		$all = get_posts( array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'meta_key'       => '_mmmd_role', // phpcs:ignore
			'meta_value'     => 'resource', // phpcs:ignore
		) );
		foreach ( $all as $id ) {
			if ( mmmd_rule_allows( mmmd_resource_config( $id ), $mships, mmmd_today() ) ) {
				$out[] = (int) $id;
			}
		}
	}
	$memo[ $uid ] = $out;
	return $out;
}

function mmmd_lib_strip_visibility( $tq ) {
	if ( ! is_array( $tq ) ) {
		return $tq;
	}
	foreach ( $tq as $k => $c ) {
		if ( is_array( $c ) && isset( $c['taxonomy'] ) && 'product_visibility' === $c['taxonomy'] ) {
			unset( $tq[ $k ] );
		}
	}
	return $tq;
}

// Main shop query in library mode.
add_action( 'woocommerce_product_query', function ( $q ) {
	if ( ! mmmd_lib_mode() ) {
		return;
	}
	$ids = mmmd_lib_ids( get_current_user_id() );
	$q->set( 'post__in', $ids ? $ids : array( 0 ) );
	$q->set( 'tax_query', mmmd_lib_strip_visibility( $q->get( 'tax_query' ) ) );
}, 50 );

// FacetWP refreshes (filters, paging, sorting) in library mode.
add_filter( 'facetwp_query_args', function ( $args ) {
	if ( ! mmmd_lib_mode() ) {
		return $args;
	}
	$ids               = mmmd_lib_ids( get_current_user_id() );
	$args['post__in']  = $ids ? $ids : array( 0 );
	if ( isset( $args['tax_query'] ) ) {
		$args['tax_query'] = mmmd_lib_strip_visibility( $args['tax_query'] );
	}
	return $args;
}, 50 );

// No prices and no Add to Cart in library mode.
add_filter( 'woocommerce_get_price_html', function ( $html ) {
	return mmmd_lib_mode() ? '' : $html;
}, 99 );
add_filter( 'woocommerce_loop_add_to_cart_link', function ( $html, $product ) {
	if ( mmmd_lib_mode() && $product ) {
		return '<a href="' . esc_url( get_permalink( $product->get_id() ) ) . '" class="button mmmd-included">Open + download</a>';
	}
	return $html;
}, 40, 2 );

/* Header that replaces the store banner in library mode: [mmmd_lib_header] */
add_shortcode( 'mmmd_lib_header', function () {
	if ( ! mmmd_lib_mode() ) {
		return '';
	}
	$uid    = get_current_user_id();
	$mships = mmmd_lib_mships( $uid );
	$m      = $mships ? $mships[0] : null;
	$grade  = $m && function_exists( 'mmmd_grade_words' ) ? mmmd_grade_words( $m['grade'] ) : '';
	$grade  = $grade ? ucfirst( $grade ) : 'Your';
	$path   = $m ? ( 'essentials' === $m['tier'] ? 'ELA Essentials' : 'Benchmark Complete' ) : '';
	ob_start();
	?>
	<style>
	.mm-store{display:none!important}
	.facetwp-facet-grade_dd,.facetwp-facet-price_dd,.elementor-widget-woocommerce-product-price{display:none!important}
	.mml-head{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:14px;background:#EEF8F8;border-radius:18px;padding:20px 24px;margin:0 0 10px;font-family:Outfit,sans-serif}
	.mml-head h1{font-family:Outfit,sans-serif!important;font-size:clamp(24px,3.4vw,34px)!important;font-weight:600!important;color:#397E83!important;margin:0!important;line-height:1.15!important}
	.mml-head p{margin:4px 0 0;color:#5b6b6b;font-size:15.5px}
	.mml-head a{display:inline-flex;align-items:center;gap:6px;background:#fff;border:2px solid #77CDD0;color:#397E83!important;font-weight:600;border-radius:999px;padding:9px 16px;text-decoration:none!important;white-space:nowrap}
	.mml-head a:hover{background:#397E83;border-color:#397E83;color:#fff!important}
	.mmmd-included{background:#397E83!important;color:#fff!important;border-radius:999px!important}
	</style>
	<div class="mml-head">
		<div><h1><?php echo esc_html( $grade ); ?> Library</h1><p>Everything here is included in your subscription<?php echo $path ? ' (' . esc_html( $path ) . ')' : ''; ?>. Use the filters to narrow it down, then open any resource to download.</p></div>
		<a href="<?php echo esc_url( mmmd_lib_page_url() ); ?>">&larr; Back to my library</a>
	</div>
	<?php
	return ob_get_clean();
} );

/* ---- Library page tiles ------------------------------------------------ */

function mmmd_lib_tiles() {
	return array(
		'Comprehension'                 => array(
			array( 'benchmark_advance', 'benchmark-comprehension-passages-questions', 'Comprehension Passages + Questions', '📖' ),
			array( 'benchmark_advance', 'apply-it-comprehension-questions', 'Apply It! Comprehension', '✅' ),
			array( 'benchmark_advance', 'benchmark-close-reading-companions', 'Close Reading Companions', '🔍' ),
			array( 'benchmark_advance', 'benchmark-text-dependent-questions', 'Text Dependent Questions', '💬' ),
			array( 'literacy', 'digital-reading-response-notebooks', 'Reading Response Notebooks', '📓' ),
			array( 'literacy', 'fractured-fairytales-read-aloud-companion-packs', 'Fractured Fairytales', '🧚' ),
			array( 'literacy', 'diagnostic-reading-assessments', 'Diagnostic Reading Assessments', '📋' ),
		),
		'Word Work, Phonics + Spelling' => array(
			array( 'benchmark_advance', 'benchmark-word-work-pamphlets', 'Word Work Pamphlets', '🗂️' ),
			array( 'benchmark_advance', 'benchmark-hands-on-word-work', 'Hands On Word Work', '✂️' ),
			array( 'benchmark_advance', 'benchmark-digital-word-work', 'Digital Word Work', '💻' ),
			array( 'benchmark_advance', 'benchmark-spelling-tests', 'Spelling Assessments', '📝' ),
			array( 'benchmark_advance', 'benchmark-high-frequency-word-practice', 'High Frequency Words', '👀' ),
			array( 'literacy', 'targeted-phonics-booklets', 'Targeted Phonics Booklets', '🔤' ),
			array( 'literacy', 'word-of-the-day-slides', 'Word of the Day', '☀️' ),
			array( 'literacy', 'morpheme-workshop-morphology-routine', 'Morpheme Workshops', '🧩' ),
		),
		'Writing'                       => array(
			array( 'benchmark_advance', 'benchmark-writing-booklets', 'Writing Booklets', '✏️' ),
			array( 'writing', 'mentor-text-writing-prompts', 'Mentor Text Writing Prompts', '💡' ),
			array( 'writing', 'writing-rubrics-publishing-pages', 'Writing Rubrics + Publishing Pages', '🏅' ),
		),
		'Teaching + Planning'           => array(
			array( 'benchmark_advance', 'benchmark-teaching-slides', 'Teaching Slides', '🖥️' ),
			array( 'benchmark_advance', 'benchmark-planned-for-me', 'Planned for Me', '🗓️' ),
			array( 'benchmark_advance', 'weekly-focus-flyers-parent-newsletters', 'Weekly Focus Flyers', '📰' ),
			array( 'benchmark_advance', 'benchmark-focus-wall-posters', 'Focus Wall Posters', '📌' ),
			array( 'more_cats', 'teacher-tools', 'Teacher Printables', '🧰' ),
			array( 'more_cats', 'projects-pbl', 'Projects + PBL', '🚀' ),
			array( 'more_cats', 'seasonal-community-activities', 'Seasonal Activities', '🍂' ),
		),
		'Math'                          => array(
			array( 'math', 'interactive-math-practice-quizzes', 'Math Practice + Quizzes', '➗' ),
			array( 'math', 'diagnostic-math-assessments', 'Diagnostic Math Assessments', '📊' ),
		),
	);
}

function mmmd_lib_page_html() {
	if ( ! is_user_logged_in() ) {
		return '<p>Please <a href="' . esc_url( add_query_arg( 'redirect_to', rawurlencode( mmmd_lib_page_url() ), wc_get_page_permalink( 'myaccount' ) ) ) . '">log in</a> to see your subscriber library.</p>';
	}
	$uid   = get_current_user_id();
	$owner = user_can( $uid, 'manage_woocommerce' );
	if ( ! $owner && ! mmmd_user_memberships( $uid ) ) {
		$url = mmmd_get( 'membership_url' );
		return '<div style="max-width:560px;margin:30px auto;text-align:center;background:#EEF8F8;border-radius:18px;padding:28px 22px"><h3 style="margin:0 0 8px;color:#397E83">Your library opens when you subscribe</h3><p style="margin:0 0 16px">The subscription gives you full access to the entire catalog for your grade.</p>' . ( $url ? '<a href="' . esc_url( $url ) . '" style="display:inline-block;background:#F297AE;color:#fff;font-weight:700;padding:12px 22px;border-radius:999px;text-decoration:none">See the subscription</a>' : '' ) . '</div>';
	}
	$mships = mmmd_lib_mships( $uid );
	$m      = $mships[0];
	$ids    = mmmd_lib_ids( $uid );
	$counts = array();
	$units  = array();
	foreach ( $ids as $id ) {
		$terms = get_the_terms( $id, 'product_cat' );
		if ( $terms && ! is_wp_error( $terms ) ) {
			foreach ( $terms as $t ) {
				$counts[ $t->slug ] = isset( $counts[ $t->slug ] ) ? $counts[ $t->slug ] + 1 : 1;
			}
		}
		$u = (string) get_post_meta( $id, '_mmmd_unit', true );
		if ( '' !== $u && ! isset( $units[ (int) $u ] ) ) {
			$units[ (int) $u ] = $id;
		}
	}
	ksort( $units );
	$limit  = $owner ? 0 : mmmd_unit_limit_for( $uid );
	$opened = $limit > 0 ? mmmd_units_opened( $uid ) : array();
	$gw     = function_exists( 'mmmd_grade_words' ) ? mmmd_grade_words( $m['grade'] ) : '';
	$path   = 'essentials' === $m['tier'] ? 'ELA Essentials' : 'Benchmark Complete';
	$plan   = isset( $m['plan'] ) && 'annual' === $m['plan'] ? 'Annual' : 'Monthly';
	ob_start();
	?>
	<div class="mml">
	<style>
	.mml{--teal:#397E83;--aqua:#77CDD0;--pink:#F297AE;--ink:#3f4a4b;font-family:Outfit,sans-serif;color:var(--ink);font-size:16px;margin:0 0 40px}
	.mml *{box-sizing:border-box}
	.mml-top{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:14px;background:#EEF8F8;border-radius:18px;padding:22px 24px;margin:0 0 26px}
	.mml-chips{display:flex;flex-wrap:wrap;gap:8px;margin-top:8px}
	.mml-chip{background:#fff;border-radius:999px;padding:5px 12px;font-size:14px;font-weight:600;color:var(--teal)}
	.mml-top b{font-size:22px;font-weight:600;color:var(--teal)}
	.mml-links{display:flex;flex-wrap:wrap;gap:10px}
	.mml-links a{display:inline-flex;align-items:center;gap:6px;background:#fff;border:2px solid #DDEBEB;color:var(--teal)!important;font-weight:600;border-radius:999px;padding:9px 16px;text-decoration:none!important;font-size:15px}
	.mml-links a:hover{border-color:var(--aqua)}
	.mml-all{display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;background:var(--teal);color:#fff;border-radius:18px;padding:22px 26px;margin:0 0 30px;text-decoration:none!important;transition:transform .2s,box-shadow .2s}
	.mml-all:hover{transform:translateY(-2px);box-shadow:0 10px 24px rgba(57,126,131,.25)}
	.mml-all b{font-size:22px;font-weight:600;color:#fff;display:block}.mml-all span{color:#dff3f3}
	.mml-all i{font-style:normal;background:#fff;color:var(--teal);border-radius:999px;padding:10px 18px;font-weight:700;white-space:nowrap}
	.mml h2{font-family:Outfit,sans-serif!important;font-size:21px!important;font-weight:600!important;color:var(--ink)!important;margin:26px 0 12px!important}
	.mml-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:14px}
	.mml-tile{position:relative;display:flex;flex-direction:column;gap:8px;background:#fff;border:1px solid #e8ecec;border-radius:16px;padding:18px 18px 16px;text-decoration:none!important;color:var(--ink)!important;transition:border-color .2s,box-shadow .2s,transform .2s;min-height:118px}
	.mml-tile:hover{border-color:var(--aqua);box-shadow:0 8px 20px rgba(47,143,148,.13);transform:translateY(-2px)}
	.mml-tile .e{font-size:28px;line-height:1}
	.mml-tile b{font-size:16.5px;font-weight:600;line-height:1.25}
	.mml-tile small{margin-top:auto;color:#6b7b7b;font-size:14px}
	.mml-units{display:flex;flex-wrap:wrap;gap:10px}
	.mml-unit{display:inline-flex;align-items:center;gap:8px;background:#fff;border:2px solid #DDEBEB;border-radius:999px;padding:9px 16px;font-weight:600;color:var(--teal)!important;text-decoration:none!important}
	.mml-unit:hover{border-color:var(--aqua);background:#f5fbfb}
	.mml-unit em{font-style:normal;font-size:12px;font-weight:700;border-radius:999px;padding:2px 8px;background:#e3f4ef;color:#145252}
	.mml-unit em.new{background:#fdecef;color:#9b2c45}
	.mml-note{font-size:14px;color:#6b7b7b;margin:10px 0 0}
	.mml-prev{background:#fff7e6;border-radius:12px;padding:12px 16px;margin:0 0 18px;font-size:14.5px}
	.mml-prev a{margin-left:6px;font-weight:600}
	@media (max-width:560px){.mml-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.mml-tile{min-height:0}}
	</style>
	<?php if ( $owner ) : ?>
		<div class="mml-prev"><b>Shop owner preview</b> (subscribers only see their own grade). Preview as:
		<?php foreach ( array( '1', '2', '3', '4', '5' ) as $g ) : ?>
			<a href="<?php echo esc_url( add_query_arg( array( 'lib_grade' => $g, 'lib_tier' => $m['tier'] ), mmmd_lib_page_url() ) ); ?>"<?php echo $g === $m['grade'] ? ' style="text-decoration:underline"' : ''; ?>>Grade <?php echo $g; ?></a>
		<?php endforeach; ?>
		&middot;
		<a href="<?php echo esc_url( add_query_arg( array( 'lib_grade' => $m['grade'], 'lib_tier' => 'complete' ), mmmd_lib_page_url() ) ); ?>"<?php echo 'complete' === $m['tier'] ? ' style="text-decoration:underline"' : ''; ?>>Benchmark Complete</a>
		<a href="<?php echo esc_url( add_query_arg( array( 'lib_grade' => $m['grade'], 'lib_tier' => 'essentials' ), mmmd_lib_page_url() ) ); ?>"<?php echo 'essentials' === $m['tier'] ? ' style="text-decoration:underline"' : ''; ?>>ELA Essentials</a></div>
	<?php endif; ?>

	<div class="mml-top">
		<div><b><?php echo esc_html( $gw ? ucfirst( $gw ) : 'Your' ); ?> Library</b>
			<div class="mml-chips"><span class="mml-chip"><?php echo esc_html( $path ); ?></span><?php if ( ! $owner ) : ?><span class="mml-chip"><?php echo esc_html( $plan ); ?></span><?php endif; ?><span class="mml-chip"><?php echo count( $ids ); ?> resources</span></div>
		</div>
		<div class="mml-links">
			<a href="<?php echo esc_url( wc_get_account_endpoint_url( 'my-membership' ) ); ?>">&#128202; My tracker</a>
			<?php if ( function_exists( 'mmmd_tools_page_url' ) && mmmd_tools_page_url() ) : ?><a href="<?php echo esc_url( mmmd_tools_page_url() ); ?>">&#128736; Teacher Tools</a><?php endif; ?>
		</div>
	</div>

	<a class="mml-all" href="<?php echo esc_url( mmmd_lib_shop_url() ); ?>"><div><b>Browse everything for your grade</b><span>Shop style, with all the filters. Only what's included in your subscription.</span></div><i>Browse my library &rarr;</i></a>

	<?php
	foreach ( mmmd_lib_tiles() as $group => $tiles ) {
		$cells = '';
		foreach ( $tiles as $t ) {
			$n = isset( $counts[ $t[1] ] ) ? $counts[ $t[1] ] : 0;
			if ( ! $n ) {
				continue;
			}
			$cells .= '<a class="mml-tile" href="' . esc_url( mmmd_lib_shop_url( array( '_' . $t[0] => $t[1] ) ) ) . '"><span class="e" aria-hidden="true">' . $t[3] . '</span><b>' . esc_html( $t[2] ) . '</b><small>' . (int) $n . ' ' . ( 1 === $n ? 'resource' : 'resources' ) . '</small></a>';
		}
		if ( $cells ) {
			echo '<h2>' . esc_html( $group ) . '</h2><div class="mml-grid">' . $cells . '</div>'; // phpcs:ignore
		}
	}
	if ( $units ) {
		echo '<h2>Browse by unit</h2><div class="mml-units">';
		foreach ( $units as $u => $pid ) {
			$tag = '';
			if ( $limit > 0 ) {
				$tag = isset( $opened[ mmmd_unit_key( $pid ) ] ) ? '<em>Open</em>' : '<em class="new">Not opened yet</em>';
			}
			echo '<a class="mml-unit" href="' . esc_url( mmmd_lib_shop_url( array( '_unit_dd' => 'unit-' . (int) $u ) ) ) . '">Unit ' . (int) $u . $tag . '</a>'; // phpcs:ignore
		}
		echo '</div>';
		if ( $limit > 0 ) {
			echo '<p class="mml-note">On Benchmark Complete monthly you can open ' . (int) $limit . ' new units every 30 days. Units you\'ve opened stay open.</p>';
		}
	}
	?>
	</div>
	<?php
	return ob_get_clean();
}

add_action( 'init', function () {
	remove_shortcode( 'member_library' );
	add_shortcode( 'member_library', 'mmmd_lib_page_html' );
}, 30 );
