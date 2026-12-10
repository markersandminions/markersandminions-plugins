<?php
/**
 * Plugin Name: Markers and Minions New This Month
 * Description: Shows subscribers what is new for their grade: a strip on the Member Library, NEW badges in the library, a card on the account dashboard and Subscription Tracker, a box under the Weekly Planner and a banner on Teacher Tools. Only admins can see it until Go live is checked under WooCommerce > New This Month.
 * Version: 1.0.2
 * Author: Markers and Minions
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class MM_New_This_Month {

	const OPT = 'mmntm_settings';

	private static $css_done = false;

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'admin_menu' ) );
		add_action( 'admin_init', array( __CLASS__, 'register_settings' ) );
		add_filter( 'the_content', array( __CLASS__, 'inject_into_pages' ), 20 );
		add_action( 'woocommerce_account_dashboard', array( __CLASS__, 'echo_dashboard' ), 5 );
		add_action( 'woocommerce_account_my-membership_endpoint', array( __CLASS__, 'echo_dashboard' ), 5 );
		add_action( 'woocommerce_before_shop_loop_item_title', array( __CLASS__, 'badge' ), 5 );
		add_shortcode( 'mm_new_this_month', array( __CLASS__, 'shortcode' ) );
	}

	/* ---------- settings ---------- */

	public static function opts() {
		return wp_parse_args( get_option( self::OPT, array() ), array( 'live' => 0, 'days' => 30, 'max' => 12 ) );
	}

	public static function admin_menu() {
		add_submenu_page( 'woocommerce', 'New This Month', 'New This Month', 'manage_woocommerce', 'mmntm', array( __CLASS__, 'settings_page' ) );
	}

	public static function register_settings() {
		register_setting( 'mmntm_group', self::OPT, array( 'sanitize_callback' => array( __CLASS__, 'sanitize' ) ) );
	}

	public static function sanitize( $in ) {
		return array(
			'live' => empty( $in['live'] ) ? 0 : 1,
			'days' => max( 7, min( 90, intval( isset( $in['days'] ) ? $in['days'] : 30 ) ) ),
			'max'  => max( 3, min( 40, intval( isset( $in['max'] ) ? $in['max'] : 12 ) ) ),
		);
	}

	public static function settings_page() {
		$o = self::opts();
		?>
		<div class="wrap">
			<h1>New This Month</h1>
			<p>Right now <?php echo $o['live'] ? '<strong>subscribers can see</strong>' : '<strong>only admins can see</strong>'; ?> the new sections. To preview as a subscriber, add <code>?mm_grade=3</code> (any grade 1 to 5) to the end of the page address, and <code>&amp;mm_tier=essentials</code> to see the ELA Essentials view.</p>
			<p>The strip always shows one row of covers. The newest ones show first, and the rest are marked NEW in the library.</p>
			<form method="post" action="options.php">
				<?php settings_fields( 'mmntm_group' ); ?>
				<table class="form-table">
					<tr><th>Go live for subscribers</th><td><label><input type="checkbox" name="<?php echo esc_attr( self::OPT ); ?>[live]" value="1" <?php checked( $o['live'], 1 ); ?>> Show the New This Month sections to subscribers</label></td></tr>
					<tr><th>How many days counts as new</th><td><input type="number" min="7" max="90" name="<?php echo esc_attr( self::OPT ); ?>[days]" value="<?php echo esc_attr( $o['days'] ); ?>"></td></tr>
					<tr><th>Most items to show in a strip</th><td><input type="number" min="3" max="40" name="<?php echo esc_attr( self::OPT ); ?>[max]" value="<?php echo esc_attr( $o['max'] ); ?>"></td></tr>
				</table>
				<?php submit_button(); ?>
			</form>
		</div>
		<?php
	}

	/* ---------- who can see it ---------- */

	public static function can_see() {
		$o = self::opts();
		if ( $o['live'] ) {
			return is_user_logged_in();
		}
		return current_user_can( 'manage_woocommerce' );
	}

	/* ---------- plan lookup ---------- */

	public static function plan() {
		if ( current_user_can( 'manage_woocommerce' ) && isset( $_GET['mm_grade'] ) ) {
			$g    = intval( $_GET['mm_grade'] );
			$tier = ( isset( $_GET['mm_tier'] ) && 'essentials' === $_GET['mm_tier'] ) ? 'essentials' : 'complete';
			if ( $g >= 1 && $g <= 5 ) {
				return array( 'grades' => array( (string) $g ), 'tier' => $tier, 'preview' => true );
			}
		}
		if ( ! is_user_logged_in() || ! function_exists( 'wcs_get_users_subscriptions' ) ) {
			return null;
		}
		$grades = array();
		$tier   = 'essentials';
		foreach ( wcs_get_users_subscriptions( get_current_user_id() ) as $sub ) {
			if ( ! $sub->has_status( array( 'active', 'pending-cancel' ) ) ) {
				continue;
			}
			foreach ( $sub->get_items() as $item ) {
				$pid = $item->get_product_id();
				if ( 'membership' !== get_post_meta( $pid, '_mmmd_role', true ) ) {
					continue;
				}
				$g = get_post_meta( $pid, '_mmmd_member_grade', true );
				if ( '' !== $g && null !== $g ) {
					$grades[] = (string) $g;
				}
				if ( 'complete' === get_post_meta( $pid, '_mmmd_member_tier', true ) ) {
					$tier = 'complete';
				}
			}
		}
		if ( ! $grades ) {
			return null;
		}
		return array( 'grades' => array_values( array_unique( $grades ) ), 'tier' => $tier, 'preview' => false );
	}

	/* ---------- finding new resources ---------- */

	public static function is_new_for( $pid, $plan ) {
		if ( 'resource' !== get_post_meta( $pid, '_mmmd_role', true ) ) {
			return false;
		}
		$drop = get_post_meta( $pid, '_mmmd_drop_date', true );
		if ( $drop && strtotime( $drop ) > time() ) {
			return false;
		}
		if ( 'essentials' === $plan['tier'] && get_post_meta( $pid, '_mmmd_bm_only', true ) ) {
			return false;
		}
		if ( get_post_meta( $pid, '_mmmd_evergreen', true ) ) {
			return true;
		}
		$pg = get_post_meta( $pid, '_mmmd_grades', true );
		if ( ! is_array( $pg ) ) {
			$pg = array_filter( array( $pg ) );
		}
		$pg = array_map( 'strval', $pg );
		return (bool) array_intersect( $pg, $plan['grades'] );
	}

	public static function new_items( $plan ) {
		$o     = self::opts();
		$since = gmdate( 'Y-m-d H:i:s', time() - DAY_IN_SECONDS * intval( $o['days'] ) );
		$q     = new WP_Query( array(
			'post_type'              => 'product',
			'post_status'            => 'publish',
			'posts_per_page'         => 300,
			'orderby'                => 'date',
			'order'                  => 'DESC',
			'no_found_rows'          => true,
			'fields'                 => 'ids',
			'update_post_term_cache' => false,
			'date_query'             => array( array( 'after' => $since, 'column' => 'post_date_gmt', 'inclusive' => true ) ),
			'meta_query'             => array( array( 'key' => '_mmmd_role', 'value' => 'resource' ) ),
		) );
		$out = array();
		foreach ( $q->posts as $pid ) {
			if ( self::is_new_for( $pid, $plan ) ) {
				$out[] = $pid;
			}
		}
		return $out;
	}

	/* ---------- output ---------- */

	private static function css() {
		if ( self::$css_done ) {
			return '';
		}
		self::$css_done = true;
		return '<style>
.mmntm{border:2px solid #222;border-radius:12px;padding:18px 20px;margin:0 0 24px;background:#fffbea}
.mmntm h3{margin:0 0 4px;font-size:1.25em}
.mmntm p.mmntm-sub{margin:0 0 14px;color:#444}
.mmntm-grid{display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:12px}
.mmntm-grid .mmntm-card:nth-child(n+7){display:none}
@media (max-width:1000px){.mmntm-grid{grid-template-columns:repeat(4,minmax(0,1fr))}.mmntm-grid .mmntm-card:nth-child(n+5){display:none}}
@media (max-width:700px){.mmntm-grid{grid-template-columns:repeat(3,minmax(0,1fr))}.mmntm-grid .mmntm-card:nth-child(n+4){display:none}}
@media (max-width:480px){.mmntm-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.mmntm-grid .mmntm-card:nth-child(n+3){display:none}}
.mmntm-card{display:block;background:#fff;border:1px solid #ddd;border-radius:8px;padding:8px;text-decoration:none;color:#222;position:relative;min-width:0}
.mmntm-card img{width:100%;height:auto;border-radius:4px;display:block;margin-bottom:6px}
.mmntm-card span.t{font-size:.85em;line-height:1.3;display:block}
.mmntm-tag{position:absolute;top:6px;left:6px;background:#e8412c;color:#fff;font-size:.7em;font-weight:700;padding:2px 7px;border-radius:10px;letter-spacing:.03em}
.mmntm-more{margin-top:12px}
.mmntm-more a{font-weight:600}
.mmntm-note{background:#eef;border:1px dashed #66a;padding:8px 12px;margin:0 0 12px;font-size:.85em;border-radius:6px}
.mmntm-compact{display:flex;gap:12px;align-items:center;justify-content:space-between;flex-wrap:wrap}
.mmntm-badge{position:absolute;top:8px;left:8px;z-index:5;background:#e8412c;color:#fff;font-size:.72em;font-weight:700;padding:3px 9px;border-radius:10px;letter-spacing:.03em}
.woocommerce ul.products li.product{position:relative}
</style>';
	}

	private static function short_title( $pid ) {
		$t   = get_the_title( $pid );
		$pos = strpos( $t, ' | ' );
		if ( false !== $pos ) {
			$t = substr( $t, 0, $pos );
		}
		return $t;
	}

	public static function render( $mode = 'strip' ) {
		if ( ! self::can_see() ) {
			return '';
		}
		$plan = self::plan();
		$note = '';
		if ( ! $plan ) {
			if ( current_user_can( 'manage_woocommerce' ) ) {
				return self::css() . '<div class="mmntm"><div class="mmntm-note">Admin preview: add ?mm_grade=3 (any grade 1 to 5) to the page address to see this section the way a subscriber does.</div></div>';
			}
			return '';
		}
		if ( ! empty( $plan['preview'] ) ) {
			$note = '<div class="mmntm-note">Admin preview of Grade ' . esc_html( implode( ', ', $plan['grades'] ) ) . ' ' . ( 'complete' === $plan['tier'] ? 'Benchmark Complete' : 'ELA Essentials' ) . '. Subscribers see only their own grade.</div>';
		}
		$ids = self::new_items( $plan );
		$o   = self::opts();
		$n   = count( $ids );
		if ( ! $n ) {
			return '';
		}
		$grade_txt = 'Grade ' . implode( ' and Grade ', $plan['grades'] );
		$count_txt = $n . ( 1 === $n ? ' new resource' : ' new resources' );
		$lib       = home_url( '/member-library/' );
		$all_new   = add_query_arg( 'mylibrary', '1', home_url( '/shop/' ) );

		if ( 'compact' === $mode ) {
			return self::css() . '<div class="mmntm"><div class="mmntm-compact"><div><h3>New this month</h3><span>' . esc_html( $count_txt ) . ' for ' . esc_html( $grade_txt ) . ' in the last ' . intval( $o['days'] ) . ' days.</span></div><a class="button" href="' . esc_url( $lib . '#mm-new' ) . '">See what is new</a></div>' . $note . '</div>';
		}

		$html  = self::css() . '<div class="mmntm" id="mm-new">' . $note;
		$html .= '<h3>New this month for ' . esc_html( $grade_txt ) . '</h3>';
		$html .= '<p class="mmntm-sub">' . esc_html( $count_txt ) . ' added in the last ' . intval( $o['days'] ) . ' days, and they are already included in your subscription.</p>';
		$html .= '<div class="mmntm-grid">';
		foreach ( array_slice( $ids, 0, 6 ) as $pid ) {
			$img   = get_the_post_thumbnail_url( $pid, 'medium' );
			$html .= '<a class="mmntm-card" href="' . esc_url( get_permalink( $pid ) ) . '"><span class="mmntm-tag">NEW</span>';
			if ( $img ) {
				$html .= '<img src="' . esc_url( $img ) . '" alt="" loading="lazy">';
			}
			$html .= '<span class="t">' . esc_html( self::short_title( $pid ) ) . '</span></a>';
		}
		$html .= '</div>';
		$more  = $n > 6 ? 'See all ' . $n . ' new resources in my library' : 'Browse my whole library';
		$html .= '<div class="mmntm-more"><a href="' . esc_url( $all_new ) . '">' . esc_html( $more ) . '</a></div>';
		$html .= '</div>';
		return $html;
	}

	public static function shortcode() {
		return self::render( 'strip' );
	}

	public static function echo_dashboard() {
		echo self::render( 'strip' ); // phpcs:ignore WordPress.Security.EscapeOutput
	}

	public static function inject_into_pages( $content ) {
		if ( ! is_singular( 'page' ) || ! in_the_loop() || ! is_main_query() ) {
			return $content;
		}
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		if ( 'member-library' === $slug ) {
			return self::render( 'strip' ) . $content;
		}
		if ( 'weekly-planner' === $slug ) {
			return $content . self::render( 'strip' );
		}
		if ( 'teacher-tools' === $slug ) {
			return self::render( 'compact' ) . $content;
		}
		return $content;
	}

	public static function badge() {
		if ( ! self::can_see() || empty( $_GET['mylibrary'] ) ) {
			return;
		}
		static $plan = false;
		if ( false === $plan ) {
			$plan = self::plan();
		}
		if ( ! $plan ) {
			return;
		}
		$pid = get_the_ID();
		$o   = self::opts();
		if ( strtotime( get_post_field( 'post_date_gmt', $pid ) . ' UTC' ) < time() - DAY_IN_SECONDS * intval( $o['days'] ) ) {
			return;
		}
		if ( self::is_new_for( $pid, $plan ) ) {
			echo self::css() . '<span class="mmntm-badge">NEW</span>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
	}
}

MM_New_This_Month::init();
