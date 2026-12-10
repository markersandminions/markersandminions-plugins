<?php
/**
 * Only on my website (not on TPT).
 *
 * One checkbox per product ("Website exclusive (not on TPT)", meta _mm_web_exclusive = yes) drives:
 * - an "Only on my website" badge on shop cards and on the product page,
 * - [mm_exclusives] : a self filling grid of every ticked product (for the Not on TPT page),
 * - [mm_exclusives_count] : the live number of ticked resources,
 * - [mm_exclusives_box] : a live count plus the six newest ticked resources (for the subscription page),
 * - a "Not on TPT" column, quick edit box, bulk actions and filter on Products > All Products,
 * - Products > Only on my website: the count, the subscription page switch and a list of products with no TPT link.
 *
 * The subscription page section is OFF until the switch on that admin page is turned on.
 * While it is off, the owner can preview it at /subscription/?mmex_preview=1
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MMEX_META', '_mm_web_exclusive' );
define( 'MMEX_PAGE_SLUG', 'not-on-tpt' );

/* ---------------- Helpers ---------------- */

function mmex_is( $product_id ) {
	return 'yes' === get_post_meta( (int) $product_id, MMEX_META, true );
}

function mmex_set( $product_id, $on ) {
	$product_id = (int) $product_id;
	if ( $on ) {
		update_post_meta( $product_id, MMEX_META, 'yes' );
	} else {
		delete_post_meta( $product_id, MMEX_META );
	}
}

/* Product types that are wrappers, not resources, so the count stays honest. */
function mmex_wrapper_types() {
	return array( 'woosb', 'grouped', 'subscription', 'variable-subscription' );
}

/* Query args for published, visible, ticked products. */
function mmex_query_args( $bundles = true ) {
	$tax = array( 'relation' => 'AND' );
	if ( function_exists( 'wc_get_product_visibility_term_ids' ) ) {
		$vis = wc_get_product_visibility_term_ids();
		if ( ! empty( $vis['exclude-from-catalog'] ) ) {
			$tax[] = array(
				'taxonomy' => 'product_visibility',
				'field'    => 'term_taxonomy_id',
				'terms'    => array( $vis['exclude-from-catalog'] ),
				'operator' => 'NOT IN',
			);
		}
	}
	if ( ! $bundles ) {
		$tax[] = array(
			'taxonomy' => 'product_type',
			'field'    => 'slug',
			'terms'    => mmex_wrapper_types(),
			'operator' => 'NOT IN',
		);
	}
	return array(
		'post_type'      => 'product',
		'post_status'    => 'publish',
		'meta_query'     => array( array( 'key' => MMEX_META, 'value' => 'yes' ) ), // phpcs:ignore
		'tax_query'      => $tax, // phpcs:ignore
		'orderby'        => 'date',
		'order'          => 'DESC',
		'no_found_rows'  => true,
		'fields'         => 'ids',
		'posts_per_page' => -1,
	);
}

/* Live count of ticked resources (bundles and plan products left out). Cached until a box changes. */
function mmex_count() {
	$n = get_transient( 'mmex_count' );
	if ( false === $n ) {
		$q = new WP_Query( mmex_query_args( false ) );
		$n = count( $q->posts );
		set_transient( 'mmex_count', $n, 12 * HOUR_IN_SECONDS );
	}
	return (int) $n;
}

function mmex_page_url() {
	$p = get_page_by_path( MMEX_PAGE_SLUG );
	if ( $p && 'publish' === $p->post_status ) {
		return get_permalink( $p );
	}
	return home_url( '/' . MMEX_PAGE_SLUG . '/' );
}

/* Clear the count and purge the SiteGround cache once, at the end of the request, whenever a box changes. */
function mmex_changed( $meta_id, $object_id, $meta_key ) {
	if ( MMEX_META !== $meta_key ) {
		return;
	}
	delete_transient( 'mmex_count' );
	$GLOBALS['mmex_purge'] = true;
}
add_action( 'added_post_meta', 'mmex_changed', 10, 3 );
add_action( 'updated_post_meta', 'mmex_changed', 10, 3 );
add_action( 'deleted_post_meta', 'mmex_changed', 10, 3 );

add_action(
	'save_post_product',
	function () {
		delete_transient( 'mmex_count' ); // A ticked product may have been published, drafted or hidden.
	},
	99
);

add_action(
	'shutdown',
	function () {
		if ( empty( $GLOBALS['mmex_purge'] ) ) {
			return;
		}
		if ( function_exists( 'sg_cachepress_purge_cache' ) ) {
			sg_cachepress_purge_cache();
		}
	}
);

/* ---------------- Product edit screen: the checkbox ---------------- */

add_action(
	'add_meta_boxes_product',
	function () {
		add_meta_box( 'mmex_box', 'Only on my website', 'mmex_meta_box', 'product', 'side', 'high' );
	}
);

function mmex_meta_box( $post ) {
	wp_nonce_field( 'mmex_save', 'mmex_nonce' );
	$on   = mmex_is( $post->ID );
	$tpt  = get_post_meta( $post->ID, '_mm_tpt_slug', true );
	echo '<label style="display:flex;gap:8px;align-items:flex-start;font-weight:600"><input type="checkbox" name="mmex_on" value="1"' . checked( $on, true, false ) . ' style="margin-top:2px"> Website exclusive (not on TPT)</label>';
	echo '<p style="margin:8px 0 0;color:#646970">Tick this when the resource isn&#39;t listed on TPT. It gets the &quot;Only on my website&quot; badge and shows up on the Not on TPT page and in the count on the subscription page. If you ever put it on TPT, untick it and everything updates on its own.</p>';
	if ( $tpt ) {
		echo '<p style="margin:8px 0 0;color:#646970">This product is linked to TPT listing ' . esc_html( $tpt ) . ' for its stars and reviews.</p>';
	} else {
		echo '<p style="margin:8px 0 0;color:#646970">No TPT listing is linked to this product for stars and reviews.</p>';
	}
}

add_action(
	'save_post_product',
	function ( $post_id ) {
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		// Full edit screen.
		if ( isset( $_POST['mmex_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mmex_nonce'] ) ), 'mmex_save' ) ) {
			mmex_set( $post_id, ! empty( $_POST['mmex_on'] ) );
			return;
		}
		// Quick edit.
		if ( isset( $_POST['mmex_qe_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mmex_qe_nonce'] ) ), 'mmex_qe' ) ) {
			mmex_set( $post_id, ! empty( $_POST['mmex_on'] ) );
		}
	},
	20
);

/* ---------------- Products list: column, quick edit, bulk actions, filter ---------------- */

add_filter(
	'manage_edit-product_columns',
	function ( $cols ) {
		$out = array();
		foreach ( $cols as $k => $v ) {
			$out[ $k ] = $v;
			if ( 'name' === $k ) {
				$out['mmex'] = 'Not on TPT';
			}
		}
		if ( ! isset( $out['mmex'] ) ) {
			$out['mmex'] = 'Not on TPT';
		}
		return $out;
	},
	30
);

add_action(
	'manage_product_posts_custom_column',
	function ( $col, $post_id ) {
		if ( 'mmex' !== $col ) {
			return;
		}
		if ( mmex_is( $post_id ) ) {
			echo '<span class="mmex-flag" data-on="1" style="display:inline-block;background:#fde8ec;color:#b43a55;font-weight:700;border-radius:999px;padding:2px 8px;font-size:12px">Only here</span>';
		} else {
			$hint = get_post_meta( $post_id, '_mm_tpt_slug', true ) ? '' : '<span style="color:#8c8f94;font-size:12px">no TPT link</span>';
			echo '<span class="mmex-flag" data-on="0"></span>' . $hint; // phpcs:ignore
		}
	},
	10,
	2
);

add_action(
	'admin_head-edit.php',
	function () {
		if ( 'product' !== get_current_screen()->post_type ) {
			return;
		}
		echo '<style>.wp-list-table .column-mmex{width:110px}.wp-list-table th.column-mmex,.wp-list-table td.column-mmex span{white-space:nowrap}</style>';
	}
);

add_action(
	'quick_edit_custom_box',
	function ( $col, $post_type ) {
		if ( 'mmex' !== $col || 'product' !== $post_type ) {
			return;
		}
		wp_nonce_field( 'mmex_qe', 'mmex_qe_nonce' );
		echo '<fieldset class="inline-edit-col-right"><div class="inline-edit-col"><label class="alignleft"><input type="checkbox" name="mmex_on" value="1"> <span class="checkbox-title">Website exclusive (not on TPT)</span></label></div></fieldset>';
	},
	10,
	2
);

add_action(
	'admin_footer-edit.php',
	function () {
		if ( 'product' !== get_current_screen()->post_type ) {
			return;
		}
		?>
		<script>
		(function ($) {
			if (!window.inlineEditPost) { return; }
			var orig = inlineEditPost.edit;
			inlineEditPost.edit = function (id) {
				orig.apply(this, arguments);
				var pid = typeof id === 'object' ? parseInt(this.getId(id), 10) : id;
				if (!pid) { return; }
				var on = $('#post-' + pid + ' .mmex-flag').attr('data-on') === '1';
				$('#edit-' + pid + ' input[name="mmex_on"]').prop('checked', on);
			};
		})(jQuery);
		</script>
		<?php
	}
);

add_filter(
	'bulk_actions-edit-product',
	function ( $actions ) {
		$actions['mmex_on']  = 'Mark as only on my website';
		$actions['mmex_off'] = 'Unmark (it is on TPT)';
		return $actions;
	}
);

add_filter(
	'handle_bulk_actions-edit-product',
	function ( $redirect, $action, $ids ) {
		if ( 'mmex_on' !== $action && 'mmex_off' !== $action ) {
			return $redirect;
		}
		$n = 0;
		foreach ( (array) $ids as $id ) {
			if ( current_user_can( 'edit_post', $id ) ) {
				mmex_set( $id, 'mmex_on' === $action );
				$n++;
			}
		}
		return add_query_arg( array( 'mmex_done' => $n, 'mmex_act' => ( 'mmex_on' === $action ? 'on' : 'off' ) ), $redirect );
	},
	10,
	3
);

add_action(
	'admin_notices',
	function () {
		if ( empty( $_GET['mmex_done'] ) ) { // phpcs:ignore
			return;
		}
		$n  = (int) $_GET['mmex_done']; // phpcs:ignore
		$on = isset( $_GET['mmex_act'] ) && 'on' === $_GET['mmex_act']; // phpcs:ignore
		$msg = $on ? sprintf( '%d marked as only on your website.', $n ) : sprintf( '%d unmarked, so they no longer show as website exclusives.', $n );
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html( $msg ) . '</p></div>';
	}
);

add_action(
	'restrict_manage_posts',
	function ( $post_type ) {
		if ( 'product' !== $post_type ) {
			return;
		}
		$v = isset( $_GET['mmex_filter'] ) ? sanitize_key( $_GET['mmex_filter'] ) : ''; // phpcs:ignore
		echo '<select name="mmex_filter"><option value="">TPT: all</option>';
		echo '<option value="yes"' . selected( $v, 'yes', false ) . '>Only on my website</option>';
		echo '<option value="no"' . selected( $v, 'no', false ) . '>Not marked</option>';
		echo '<option value="nolink"' . selected( $v, 'nolink', false ) . '>Not marked, no TPT link</option>';
		echo '</select>';
	}
);

add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( ! is_admin() || ! $q->is_main_query() || 'product' !== $q->get( 'post_type' ) || empty( $_GET['mmex_filter'] ) ) { // phpcs:ignore
			return;
		}
		$v  = sanitize_key( $_GET['mmex_filter'] ); // phpcs:ignore
		$mq = (array) $q->get( 'meta_query' );
		if ( 'yes' === $v ) {
			$mq[] = array( 'key' => MMEX_META, 'value' => 'yes' );
		} elseif ( 'no' === $v ) {
			$mq[] = array( 'key' => MMEX_META, 'compare' => 'NOT EXISTS' );
		} elseif ( 'nolink' === $v ) {
			$mq[] = array( 'key' => MMEX_META, 'compare' => 'NOT EXISTS' );
			$mq[] = array( 'key' => '_mm_tpt_slug', 'compare' => 'NOT EXISTS' );
		}
		$q->set( 'meta_query', $mq );
	}
);

/* ---------------- Admin page: Products > Only on my website ---------------- */

add_action(
	'admin_menu',
	function () {
		add_submenu_page( 'edit.php?post_type=product', 'Only on my website', 'Only on my website', 'manage_woocommerce', 'mmex', 'mmex_admin_page' );
	},
	60
);

add_action(
	'admin_post_mmex_settings',
	function () {
		if ( ! current_user_can( 'manage_woocommerce' ) || ! check_admin_referer( 'mmex_settings' ) ) {
			wp_die( 'Not allowed.' );
		}
		update_option( 'mmex_salespage', empty( $_POST['mmex_salespage'] ) ? 'off' : 'on', false );
		if ( function_exists( 'sg_cachepress_purge_cache' ) ) {
			sg_cachepress_purge_cache();
		}
		wp_safe_redirect( admin_url( 'edit.php?post_type=product&page=mmex&saved=1' ) );
		exit;
	}
);

function mmex_admin_page() {
	$on    = 'on' === get_option( 'mmex_salespage', 'off' );
	$count = mmex_count();
	$list  = admin_url( 'edit.php?post_type=product&mmex_filter=yes' );
	$sugg  = admin_url( 'edit.php?post_type=product&mmex_filter=nolink&post_status=publish' );
	$page  = get_page_by_path( MMEX_PAGE_SLUG );
	echo '<div class="wrap"><h1>Only on my website</h1>';
	if ( ! empty( $_GET['saved'] ) ) { // phpcs:ignore
		echo '<div class="notice notice-success"><p>Saved.</p></div>';
	}
	echo '<p style="font-size:15px">Right now <strong>' . (int) $count . '</strong> published resources are marked as only on your website (bundles and subscription plans aren&#39;t counted). <a href="' . esc_url( $list ) . '">See them</a>.</p>';
	echo '<h2>How to mark a resource</h2><ul style="list-style:disc;padding-left:20px">';
	echo '<li>One at a time: on the product&#39;s edit screen, tick &quot;Website exclusive (not on TPT)&quot; in the right sidebar.</li>';
	echo '<li>Several at once: on All Products, tick the products, choose &quot;Mark as only on my website&quot; in Bulk actions and click Apply. Quick Edit has the same checkbox.</li>';
	echo '<li>To find likely ones, use the filter &quot;Not marked, no TPT link&quot; on All Products. <a href="' . esc_url( $sugg ) . '">Open that list</a>. These have no TPT listing linked for stars and reviews, which usually means they aren&#39;t on TPT, but check before you tick.</li></ul>';
	echo '<h2>Where it shows</h2><ul style="list-style:disc;padding-left:20px">';
	echo '<li>An &quot;Only on my website&quot; badge on shop cards and the product page.</li>';
	echo '<li>The Not on TPT page, which uses the shortcode <code>[mm_exclusives]</code>.';
	if ( $page ) {
		echo ' Page status: ' . esc_html( $page->post_status ) . '. <a href="' . esc_url( get_edit_post_link( $page->ID ) ) . '">Edit page</a>';
	}
	echo '</li><li>The live number on its own: <code>[mm_exclusives_count]</code>.</li>';
	echo '<li>The subscription page section (count plus the six newest): <code>[mm_exclusives_box]</code>. <a href="' . esc_url( add_query_arg( 'mmex_preview', '1', home_url( '/subscription/' ) ) ) . '" target="_blank">Preview it on the subscription page</a> (only you can see the preview).</li></ul>';
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" style="margin-top:16px;padding:14px 16px;background:#fff;border:1px solid #dcdcde;border-radius:6px;max-width:640px">';
	wp_nonce_field( 'mmex_settings' );
	echo '<input type="hidden" name="action" value="mmex_settings">';
	echo '<label style="font-weight:600"><input type="checkbox" name="mmex_salespage" value="1"' . checked( $on, true, false ) . '> Show the &quot;only on my website&quot; section on the subscription page</label>';
	echo '<p style="color:#646970;margin:6px 0 10px">It sits right after &quot;What&#39;s inside&quot;. While this is off, nobody but you sees it.</p>';
	submit_button( 'Save', 'primary', 'submit', false );
	echo '</form></div>';
}

/* ---------------- Front end: the badge ---------------- */

function mmex_badge_html( $where = 'card' ) {
	return '<span class="mm-badge mm-badge-only mmex-badge mmex-' . esc_attr( $where ) . '">Only on my website</span>';
}

/* Shop cards (WooCommerce loop, used by the shop, the finder and the Not on TPT page). */
add_action(
	'woocommerce_before_shop_loop_item_title',
	function () {
		global $product;
		if ( $product && mmex_is( $product->get_id() ) ) {
			echo mmex_badge_html( 'card' ); // phpcs:ignore
		}
	},
	11
);

/* Product page: the Elementor title widget, with the standard WooCommerce hook as a fallback. */
add_filter(
	'elementor/widget/render_content',
	function ( $content, $widget ) {
		if ( ! is_singular( 'product' ) || ! is_object( $widget ) || 'woocommerce-product-title' !== $widget->get_name() ) {
			return $content;
		}
		if ( ! mmex_is( get_queried_object_id() ) || false !== strpos( (string) $content, 'mmex-badge' ) ) {
			return $content;
		}
		$GLOBALS['mmex_single_done'] = true;
		return $content . '<div class="mmex-single-wrap">' . mmex_badge_html( 'single' ) . '</div>';
	},
	30,
	2
);
/* Shop and finder cards built with the Elementor loop grid: add the badge to the card's badge stack (the shortcode widget with the mm-badge-w class). */
add_filter(
	'elementor/widget/render_content',
	function ( $content, $widget ) {
		if ( ! is_object( $widget ) || 'shortcode' !== $widget->get_name() ) {
			return $content;
		}
		$cls = (string) $widget->get_settings( '_css_classes' );
		if ( false === strpos( $cls, 'mm-badge-w' ) || false !== strpos( (string) $content, 'mmex-badge' ) ) {
			return $content;
		}
		$id = get_the_ID();
		if ( ! $id || 'product' !== get_post_type( $id ) || ( is_singular( 'product' ) && get_queried_object_id() === $id ) || ! mmex_is( $id ) ) {
			return $content;
		}
		$badge = mmex_badge_html( 'loop' );
		$open  = '<div class="mm-badges">';
		$at    = strpos( $content, $open );
		if ( false !== $at ) {
			$close = strpos( $content, '</div>', $at + strlen( $open ) );
			if ( false !== $close ) {
				return substr( $content, 0, $close ) . $badge . substr( $content, $close );
			}
		}
		$box = '<div class="mm-badges">' . $badge . '</div>';
		$sc  = '<div class="elementor-shortcode">';
		if ( false !== strpos( $content, $sc ) ) {
			return str_replace( $sc, $sc . $box, $content );
		}
		return $content . $box;
	},
	30,
	2
);

add_action(
	'woocommerce_single_product_summary',
	function () {
		if ( empty( $GLOBALS['mmex_single_done'] ) && mmex_is( get_the_ID() ) ) {
			echo '<div class="mmex-single-wrap">' . mmex_badge_html( 'single' ) . '</div>'; // phpcs:ignore
		}
	},
	6
);

add_action(
	'wp_head',
	function () {
		?>
		<style id="mmex-css">
		.mmex-badge{display:inline-flex;align-items:center;gap:5px;background:#fde8ec;color:#b43a55;font-family:Outfit,sans-serif;font-weight:700;font-size:12px;line-height:1.2;border-radius:999px;padding:6px 9px;box-shadow:0 2px 6px rgba(0,0,0,.12);white-space:nowrap}
		.mmex-badge::before{content:"";width:7px;height:7px;border-radius:50%;background:#ed758a;flex:none}
		li.product .mmex-card.mmex-solo{position:absolute;top:8px;left:8px;z-index:3}
		.mmex-single-wrap{margin:8px 0 4px}
		.mmex-single-wrap .mmex-badge{box-shadow:none;font-size:13px;padding:6px 11px}
		.mmex-head{text-align:center;max-width:760px;margin:0 auto 28px}
		.mmex-eyebrow{display:inline-block;font-family:Outfit,sans-serif;font-size:12px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#de8199;margin-bottom:8px}
		.mmex-head h2{font-family:Outfit,sans-serif;font-size:34px;line-height:1.2;color:#145252;margin:0 0 10px;font-weight:600}
		.mmex-head p{font-size:17px;line-height:1.55;color:#4a5a5a;margin:0 auto 6px}
		.mmex-num{display:inline-block;background:#e5f5ef;color:#1f6f5c;font-weight:700;border-radius:999px;padding:5px 12px;font-size:14px;margin-top:10px}
		.mmex-head a{color:#d65f84;font-weight:700;text-decoration:none}
		.mmex-mini{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px;max-width:980px;margin:0 auto}
		:is(.mmex-mini,.mmex-strip) a.mmex-item{display:flex;flex-direction:column;background:#fff;border:1px solid #e3eeee;border-radius:14px;overflow:hidden;text-decoration:none;color:#1f2a2a;transition:transform .15s ease,box-shadow .15s ease}
		:is(.mmex-mini,.mmex-strip) a.mmex-item:hover{transform:translateY(-2px);box-shadow:0 8px 20px rgba(20,82,82,.12)}
		:is(.mmex-mini,.mmex-strip) .mmex-img{position:relative;aspect-ratio:1/1;background:#f2fafa}
		:is(.mmex-mini,.mmex-strip) .mmex-img img{width:100%;height:100%;object-fit:cover;display:block}
		:is(.mmex-mini,.mmex-strip) .mmex-img .mmex-badge{position:absolute;top:8px;left:8px}
		:is(.mmex-mini,.mmex-strip) .mmex-t{font-size:15px;line-height:1.35;font-weight:600;padding:12px 14px 4px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
		:is(.mmex-mini,.mmex-strip) .mmex-p{font-size:14px;color:#4a5a5a;padding:0 14px 14px}
		.mmex-cta{text-align:center;margin-top:24px}
		.mmex-tabs{display:flex;flex-wrap:wrap;justify-content:center;gap:10px;max-width:1100px;margin:0 auto 26px}
		.mmex-tabs .mmex-tab{background:#fff!important;border:1.5px solid #cfe5e5!important;color:#145252!important;font-family:Outfit,sans-serif;font-weight:700;font-size:15px;line-height:1.2;border-radius:999px!important;padding:9px 18px!important;cursor:pointer;box-shadow:none!important;transition:background .15s ease}
		.mmex-tabs .mmex-tab:hover{background:#e5f5ef!important}
		.mmex-tabs .mmex-tab.is-on{background:#145252!important;border-color:#145252!important;color:#fff!important}
		.mmex-sbox{max-width:1100px;margin:0 auto}
		.mmex-srow[hidden]{display:none!important}
		.mmex-strip{display:flex;flex-wrap:nowrap;overflow-x:auto;overflow-y:hidden;scroll-snap-type:x mandatory;scroll-behavior:smooth;gap:18px;padding:0 0 12px;scrollbar-width:thin}
		.mmex-strip a.mmex-item{flex:0 0 calc((100% - 54px) / 4);scroll-snap-align:start}
		.mmex-cta a{display:inline-block;background:#ed758a;color:#fff;font-weight:700;border-radius:999px;padding:12px 22px;text-decoration:none}
		.mmex-cta a:hover{background:#de6880;color:#fff}
		.mmex-grid-wrap{max-width:1200px;margin:0 auto}
		.mmex-grid-wrap ul.products li.product{position:relative}
		.mmex-chips{display:flex;flex-wrap:wrap;justify-content:center;gap:10px;max-width:1160px;margin:0 auto 36px}
		.mmex-chips a{background:#fff;border:1.5px solid #cfe5e5;color:#145252;font-family:Outfit,sans-serif;font-weight:700;font-size:15px;border-radius:999px;padding:9px 18px;text-decoration:none;transition:background .15s ease}
		.mmex-chips a:hover{background:#e5f5ef;color:#145252}
		.mmex-grade{scroll-margin-top:130px;margin:0 0 44px}
		.mmex-gh{font-family:Outfit,sans-serif;font-size:28px;line-height:1.2;color:#145252;font-weight:600;margin:0 0 18px;padding-bottom:10px;border-bottom:2px solid #fde8ec}
		.mmex-row{position:relative;margin:0 0 28px}
		.mmex-grid-wrap h4.mmex-rt{font-family:Outfit,sans-serif;font-size:18px;line-height:1.3;color:#4a5a5a;font-weight:600;margin:0 0 14px}
		.mmex-row ul.products{display:flex!important;flex-wrap:nowrap!important;overflow-x:auto;overflow-y:hidden;scroll-snap-type:x mandatory;scroll-behavior:smooth;gap:20px;margin:0!important;padding:0 0 12px!important;scrollbar-width:thin}
		.mmex-row ul.products::before,.mmex-row ul.products::after{display:none!important}
		.mmex-row ul.products li.product{flex:0 0 calc((100% - 60px) / 4)!important;width:auto!important;max-width:none!important;margin:0!important;float:none!important;scroll-snap-align:start}
		.mmex-row .mmex-arr{position:absolute;top:var(--mmex-arr-top,170px);transform:translateY(-50%);z-index:6;width:46px;height:46px;border-radius:50%!important;border:0!important;background:#fff!important;color:#145252!important;box-shadow:0 3px 12px rgba(0,0,0,.2);font-size:30px;line-height:1;padding:0 0 4px!important;cursor:pointer;display:flex;align-items:center;justify-content:center}
		.mmex-row .mmex-arr:hover{background:#e5f5ef!important}
		.mmex-row .mmex-prev{left:-16px}
		.mmex-row .mmex-next{right:-16px}
		.mmex-row .mmex-arr[hidden]{display:none}
		@media (max-width:767px){
			.mmex-head h2{font-size:26px}
			.mmex-head p{font-size:16px}
			.mmex-mini{grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
			:is(.mmex-mini,.mmex-strip) .mmex-t{font-size:14px;padding:10px 10px 2px}
			:is(.mmex-mini,.mmex-strip) .mmex-p{padding:0 10px 10px}
			.mmex-tabs{gap:8px;margin-bottom:20px}
			.mmex-tabs .mmex-tab{font-size:14px;padding:8px 13px!important}
			.mmex-strip{gap:12px}
			.mmex-strip a.mmex-item{flex-basis:44%}
			.mmex-badge{font-size:11px;padding:5px 8px}
			.mmex-chips{gap:8px;margin-bottom:28px}
			.mmex-chips a{font-size:14px;padding:8px 13px}
			.mmex-gh{font-size:23px}
			.mmex-grid-wrap{padding:0 16px}
			.mmex-row ul.products{gap:14px}
			.mmex-row ul.products li.product{flex-basis:44%!important}
			.mmex-row .mmex-arr{width:38px;height:38px;font-size:26px}
			.mmex-row .mmex-prev{left:-8px}
			.mmex-row .mmex-next{right:-8px}
			.mmex-grid-wrap h4.mmex-rt{font-size:16px}
		}
		</style>
		<?php
		$post = get_post();
		if ( is_singular() && $post && has_shortcode( (string) $post->post_content, 'mm_exclusives' ) ) {
			echo '<style id="mmex-page-css">.elementor-widget-theme-page-title{display:none!important}.mmex-grid-wrap{padding-top:64px}@media (max-width:767px){.mmex-grid-wrap{padding-top:40px}}</style>';
		}
	},
	50
);

/* Put the card badge in the same stack as "Bestseller" and "Updated for 2026" when that stack is there. */
add_action(
	'wp_footer',
	function () {
		?>
		<script id="mmex-js">
		(function () {
			function place() {
				document.querySelectorAll('.mmex-card').forEach(function (b) {
					var card = b.closest('li.product, .product');
					var box = card ? card.querySelector('.mm-badges') : null;
					if (box) {
						if (b.parentElement !== box) { box.appendChild(b); }
						b.classList.remove('mmex-solo');
					} else {
						b.classList.add('mmex-solo');
					}
				});
			}
			place();
			document.addEventListener('DOMContentLoaded', place);
			document.addEventListener('facetwp-loaded', place);
			if (window.jQuery) { jQuery(document).on('facetwp-loaded', place); }
			var t;
			new MutationObserver(function () { clearTimeout(t); t = setTimeout(place, 120); }).observe(document.documentElement, { childList: true, subtree: true });

			/* Sideways rows on the Not on TPT page: arrows scroll one screen of cards at a time. */
			function rows() {
				document.querySelectorAll('.mmex-row').forEach(function (row) {
					var ul = row.querySelector('ul.products') || row.querySelector('.mmex-strip');
					var sel = ul && ul.classList.contains('mmex-strip') ? '.mmex-item' : 'li.product';
					var prev = row.querySelector('.mmex-prev');
					var next = row.querySelector('.mmex-next');
					if (!ul || !prev || !next || row.dataset.mmex) { return; }
					row.dataset.mmex = '1';
					function step() {
						var li = ul.querySelector(sel);
						var w = li ? li.getBoundingClientRect().width + parseFloat(getComputedStyle(ul).columnGap || 0) : ul.clientWidth;
						return Math.max(1, Math.floor((ul.clientWidth + w - (li ? li.getBoundingClientRect().width : 0) + 5) / w)) * w;
					}
					function update() {
						prev.hidden = ul.scrollLeft < 5;
						next.hidden = ul.scrollLeft + ul.clientWidth >= ul.scrollWidth - 5;
						var img = ul.querySelector(sel + ' img');
						if (img && img.offsetHeight) { row.style.setProperty('--mmex-arr-top', (ul.offsetTop + img.offsetHeight / 2) + 'px'); }
					}
					prev.addEventListener('click', function () { ul.scrollBy({ left: -step(), behavior: 'smooth' }); });
					next.addEventListener('click', function () { ul.scrollBy({ left: step(), behavior: 'smooth' }); });
					row.mmexUpdate = update;
					ul.addEventListener('scroll', update, { passive: true });
					window.addEventListener('resize', update);
					window.addEventListener('load', update);
					ul.querySelectorAll('img').forEach(function (i) { i.addEventListener('load', update); });
					update();
				});
			}
			/* Grade buttons in the subscription page section: show one grade's row at a time. */
			function tabs() {
				document.querySelectorAll('.mmex-tabs').forEach(function (bar) {
					if (bar.dataset.mmex) { return; }
					bar.dataset.mmex = '1';
					var box = bar.parentElement.querySelector('.mmex-sbox');
					if (!box) { return; }
					bar.addEventListener('click', function (e) {
						var b = e.target.closest('.mmex-tab');
						if (!b) { return; }
						bar.querySelectorAll('.mmex-tab').forEach(function (x) { x.classList.toggle('is-on', x === b); x.setAttribute('aria-selected', x === b ? 'true' : 'false'); });
						box.querySelectorAll('.mmex-srow').forEach(function (r) {
							r.hidden = r.dataset.g !== b.dataset.g;
							if (!r.hidden) { var s = r.querySelector('.mmex-strip'); if (s) { s.scrollLeft = 0; } if (r.mmexUpdate) { r.mmexUpdate(); } }
						});
					});
				});
			}
			rows();
			tabs();
			document.addEventListener('DOMContentLoaded', function () { rows(); tabs(); });
		})();
		</script>
		<?php
	},
	50
);

/* ---------------- Shortcodes ---------------- */

/* Let [products class="mmex-grid"] show only ticked products, with WooCommerce's own cards and paging. */
add_filter(
	'woocommerce_shortcode_products_query',
	function ( $args, $atts ) {
		if ( empty( $atts['class'] ) || false === strpos( $atts['class'], 'mmex-grid' ) ) {
			return $args;
		}
		$mq   = isset( $args['meta_query'] ) ? (array) $args['meta_query'] : array();
		$mq[] = array( 'key' => MMEX_META, 'value' => 'yes' );
		$args['meta_query'] = $mq; // phpcs:ignore
		if ( false !== strpos( $atts['class'], 'mmex-nobundles' ) ) {
			$tq   = isset( $args['tax_query'] ) ? (array) $args['tax_query'] : array();
			$tq[] = array( 'taxonomy' => 'product_type', 'field' => 'slug', 'terms' => mmex_wrapper_types(), 'operator' => 'NOT IN' );
			$args['tax_query'] = $tq; // phpcs:ignore
		}
		return $args;
	},
	10,
	2
);

function mmex_head_html( $intro ) {
	$o = '<div class="mmex-head"><span class="mmex-eyebrow">Only on my website</span>';
	$o .= '<h2>Resources you won&#39;t find on TPT</h2>';
	$o .= '<p>Everything new I make lives here first. This page fills itself in each time I add something, so it&#39;s the easiest way to see what&#39;s new.</p>';
	if ( $intro ) {
		$o .= '<p>Want everything for your grade in one place? Take a look at <a href="' . esc_url( home_url( '/subscription/' ) ) . '">the subscription</a>.</p>';
	}
	$o .= '</div>';
	return $o;
}

/* Grade terms under "Shop by Grade Level", Kindergarten first. */
function mmex_grade_terms() {
	$parent = get_term_by( 'slug', 'shop-by-grade-level', 'product_cat' );
	if ( ! $parent ) {
		return array();
	}
	$terms = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'parent'     => $parent->term_id,
			'hide_empty' => false,
			'orderby'    => 'term_id',
			'order'      => 'ASC',
		)
	);
	return is_wp_error( $terms ) ? array() : $terms;
}

/* Ticked products in a set of ids: bundles first (the "All skills" ones on top), then the rest by title. */
function mmex_sort_ids( $ids ) {
	$b = array();
	$s = array();
	foreach ( $ids as $id ) {
		$p = wc_get_product( $id );
		if ( ! $p ) {
			continue;
		}
		$name = strtolower( $p->get_name() );
		$row  = array( $id, ( false !== strpos( $name, ' all ' ) ? '0 ' : '1 ' ) . $name );
		if ( in_array( $p->get_type(), mmex_wrapper_types(), true ) || false !== strpos( $name, 'bundle' ) ) {
			$b[] = $row;
		} else {
			$s[] = $row;
		}
	}
	$cmp = function ( $x, $y ) {
		return strnatcmp( $x[1], $y[1] );
	};
	usort( $b, $cmp );
	usort( $s, $cmp );
	return array_map(
		function ( $r ) {
			return $r[0];
		},
		array_merge( $b, $s )
	);
}

/* Split sorted ids into rows by resource type: the product's most specific category that isn't a grade. */
function mmex_type_groups( $ids ) {
	$grade_parent = get_term_by( 'slug', 'shop-by-grade-level', 'product_cat' );
	$skip         = $grade_parent ? array_merge( array( (int) $grade_parent->term_id ), array_map( 'intval', get_term_children( $grade_parent->term_id, 'product_cat' ) ) ) : array();
	update_object_term_cache( $ids, 'product' );
	$groups = array();
	foreach ( $ids as $id ) {
		$terms = get_the_terms( $id, 'product_cat' );
		$type  = 'More resources';
		if ( $terms && ! is_wp_error( $terms ) ) {
			$mine    = array();
			$parents = array();
			foreach ( $terms as $t ) {
				if ( ! in_array( (int) $t->term_id, $skip, true ) ) {
					$mine[ (int) $t->term_id ] = $t;
					$parents[]                 = (int) $t->parent;
				}
			}
			foreach ( $mine as $tid => $t ) {
				if ( ! in_array( $tid, $parents, true ) ) {
					$type = $t->name;
					break;
				}
			}
		}
		$groups[ $type ][] = $id;
	}
	uksort( $groups, 'strnatcasecmp' );
	return $groups;
}

/* One section per grade with jump buttons at the top, and one sideways row per resource type. Anything with no grade goes last. */
function mmex_grade_sections( $bundles, $columns ) {
	$terms = mmex_grade_terms();
	$all   = ( new WP_Query( mmex_query_args( $bundles ) ) )->posts;
	if ( ! $terms || ! $all ) {
		return '';
	}
	$left  = array_flip( $all );
	$nav   = '';
	$secs  = '';
	$class = 'mmex-grid' . ( $bundles ? '' : ' mmex-nobundles' );
	$add   = function ( $slug, $name, $ids ) use ( &$nav, &$secs, $columns, $class ) {
		$ids   = mmex_sort_ids( $ids );
		if ( ! $ids ) {
			return;
		}
		$anchor = 'mmex-' . sanitize_title( $name );
		$nav   .= '<a href="#' . esc_attr( $anchor ) . '">' . esc_html( $name ) . '</a>';
		$rows   = '';
		foreach ( mmex_type_groups( $ids ) as $type => $type_ids ) {
			$sc    = sprintf( '[products ids="%s" columns="%d" orderby="post__in" limit="-1" class="%s" cache="false"]', esc_attr( implode( ',', $type_ids ) ), (int) $columns, esc_attr( $class ) );
			$rows .= '<div class="mmex-row"><h4 class="mmex-rt">' . esc_html( $type ) . '</h4>';
			$rows .= '<button type="button" class="mmex-arr mmex-prev" aria-label="Scroll back" hidden>&#8249;</button><button type="button" class="mmex-arr mmex-next" aria-label="See more">&#8250;</button>';
			$rows .= do_shortcode( $sc ) . '</div>';
		}
		$secs .= '<section class="mmex-grade" id="' . esc_attr( $anchor ) . '"><h3 class="mmex-gh">' . esc_html( $name ) . '</h3>' . $rows . '</section>';
	};
	foreach ( $terms as $t ) {
		$args              = mmex_query_args( $bundles );
		$args['tax_query'][] = array( 'taxonomy' => 'product_cat', 'field' => 'term_id', 'terms' => array( $t->term_id ), 'include_children' => true );
		$ids               = ( new WP_Query( $args ) )->posts;
		foreach ( $ids as $id ) {
			unset( $left[ $id ] );
		}
		$add( $t->slug, $t->name, $ids );
	}
	if ( $left ) {
		$add( 'more', 'More resources', array_keys( $left ) );
	}
	if ( '' === $secs ) {
		return '';
	}
	return '<nav class="mmex-chips" id="mmex-top" aria-label="Jump to a grade">' . $nav . '</nav>' . $secs;
}

/* [mm_exclusives] : the full page, grouped by grade. group="none" gives one plain grid instead. */
add_shortcode(
	'mm_exclusives',
	function ( $atts ) {
		$a = shortcode_atts(
			array(
				'limit'   => 24,
				'columns' => 4,
				'intro'   => 'yes',
				'bundles' => 'yes',
				'orderby' => 'date',
				'order'   => 'DESC',
				'group'   => 'grade',
			),
			$atts,
			'mm_exclusives'
		);
		$head = 'no' === $a['intro'] ? '' : mmex_head_html( true );
		if ( 'grade' === $a['group'] ) {
			$body = mmex_grade_sections( 'no' !== $a['bundles'], (int) $a['columns'] );
			if ( '' !== $body ) {
				return '<div class="mmex-grid-wrap">' . $head . $body . '</div>';
			}
		}
		$class = 'mmex-grid' . ( 'no' === $a['bundles'] ? ' mmex-nobundles' : '' );
		$sc    = sprintf(
			'[products limit="%d" columns="%d" paginate="true" orderby="%s" order="%s" class="%s" cache="false"]',
			(int) $a['limit'],
			(int) $a['columns'],
			esc_attr( $a['orderby'] ),
			esc_attr( $a['order'] ),
			esc_attr( $class )
		);
		return '<div class="mmex-grid-wrap">' . $head . do_shortcode( $sc ) . '</div>';
	}
);

/* [mm_exclusives_count] : just the number. */
add_shortcode(
	'mm_exclusives_count',
	function () {
		return (string) mmex_count();
	}
);

/* [mm_exclusives_box] : the subscription page section. Grade buttons on top, and one sideways row per grade (bundles first), so a teacher only sees their own grade. */
function mmex_box_html( $show = 6 ) {
	$terms = mmex_grade_terms();
	$all   = ( new WP_Query( mmex_query_args( true ) ) )->posts;
	if ( ! $terms || ! $all ) {
		return '';
	}
	$left   = array_flip( $all );
	$groups = array();
	foreach ( $terms as $t ) {
		$args                = mmex_query_args( true );
		$args['tax_query'][] = array( 'taxonomy' => 'product_cat', 'field' => 'term_id', 'terms' => array( $t->term_id ), 'include_children' => true );
		$ids                 = ( new WP_Query( $args ) )->posts;
		foreach ( $ids as $id ) {
			unset( $left[ $id ] );
		}
		if ( $ids ) {
			$groups[ $t->name ] = $ids;
		}
	}
	if ( $left ) {
		$groups['More resources'] = array_keys( $left );
	}
	if ( ! $groups ) {
		return '';
	}
	$tabs = '';
	$rows = '';
	$i    = 0;
	foreach ( $groups as $name => $ids ) {
		$first = 0 === $i;
		$tabs .= '<button type="button" role="tab" class="mmex-tab' . ( $first ? ' is-on' : '' ) . '" data-g="' . $i . '" aria-selected="' . ( $first ? 'true' : 'false' ) . '">' . esc_html( $name ) . '</button>';
		$items = '';
		foreach ( mmex_sort_ids( $ids ) as $id ) {
			$p = wc_get_product( $id );
			if ( ! $p ) {
				continue;
			}
			$img    = get_the_post_thumbnail( $id, 'woocommerce_thumbnail', array( 'loading' => 'lazy', 'alt' => esc_attr( $p->get_name() ) ) );
			$items .= '<a class="mmex-item" href="' . esc_url( get_permalink( $id ) ) . '"><span class="mmex-img">' . $img . mmex_badge_html( 'tile' ) . '</span>';
			$items .= '<span class="mmex-t">' . esc_html( $p->get_name() ) . '</span><span class="mmex-p">' . wp_kses_post( $p->get_price_html() ) . '</span></a>';
		}
		$rows .= '<div class="mmex-row mmex-srow" role="tabpanel" data-g="' . $i . '"' . ( $first ? '' : ' hidden' ) . '>';
		$rows .= '<button type="button" class="mmex-arr mmex-prev" aria-label="Scroll back" hidden>&#8249;</button><button type="button" class="mmex-arr mmex-next" aria-label="See more">&#8250;</button>';
		$rows .= '<div class="mmex-strip">' . $items . '</div></div>';
		$i++;
	}
	$o  = '<div class="mmex-head"><span class="mmex-eyebrow">Only on my website</span>';
	$o .= '<h2>Resources you won&#39;t find on TPT</h2>';
	$o .= '<p>Everything new I make lives here first, and I keep adding more. Pick your grade to see what&#39;s only here for you.</p></div>';
	$o .= '<div class="mmex-tabs" role="tablist" aria-label="Pick your grade">' . $tabs . '</div>';
	$o .= '<div class="mmex-sbox">' . $rows . '</div>';
	$o .= '<div class="mmex-cta"><a href="' . esc_url( mmex_page_url() ) . '">See everything that&#39;s only here</a></div>';
	return $o;
}

add_shortcode(
	'mm_exclusives_box',
	function ( $atts ) {
		$a = shortcode_atts( array( 'show' => 6 ), $atts, 'mm_exclusives_box' );
		return mmex_box_html( $a['show'] );
	}
);

/* ---------------- Subscription page section (off until switched on) ---------------- */

function mmex_salespage( $html ) {
	if ( ! is_string( $html ) || false !== strpos( $html, 'id="mmex"' ) || false === strpos( $html, 'id="mmm-planner"' ) ) {
		return $html;
	}
	$live    = 'on' === get_option( 'mmex_salespage', 'off' );
	$preview = ! empty( $_GET['mmex_preview'] ) && current_user_can( 'manage_woocommerce' ); // phpcs:ignore
	if ( ! $live && ! $preview ) {
		return $html;
	}
	$at = strpos( $html, 'id="mmm-planner"' );
	$s  = strrpos( substr( $html, 0, $at ), '<section' );
	if ( false === $s ) {
		return $html;
	}
	$box = mmex_box_html( 6 );
	if ( '' === $box ) {
		return $html;
	}
	return substr( $html, 0, $s ) . '<section class="mmm-section mmex-sub" id="mmex">' . $box . '</section>' . substr( $html, $s );
}
add_filter( 'elementor/widget/render_content', 'mmex_salespage', 25 );
add_filter( 'the_content', 'mmex_salespage', 101 );
