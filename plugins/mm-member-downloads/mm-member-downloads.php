<?php
/**
 * Plugin Name: Markers and Minions Member Downloads
 * Description: Member Download buttons on product pages for active WooCommerce Subscriptions members. Protected links, a daily download limit, a download log, grade and plan access rules, a membership box for non members, and retargeting events for Meta and Google ads.
 * Version: 2.9.100
 * Author: Markers and Minions
 * Requires Plugins: woocommerce
 * Text Domain: mm-member-downloads
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
require_once __DIR__ . '/refresh-limit.php'; // Refresh limit, added Dec 10 2026

require_once __DIR__ . '/includes/planner.php';
require_once __DIR__ . '/includes/askbot.php';
require_once __DIR__ . '/includes/centers.php';
require_once __DIR__ . '/includes/display.php';
require_once __DIR__ . '/includes/tools.php';
require_once __DIR__ . '/includes/engage.php';
require_once __DIR__ . '/includes/library.php';
require_once __DIR__ . '/includes/chrome.php';
require_once __DIR__ . '/includes/analytics.php';
require_once __DIR__ . '/includes/home.php';
require_once __DIR__ . '/includes/promo.php';
require_once __DIR__ . '/includes/trial.php';
require_once __DIR__ . '/includes/demos.php';
require_once __DIR__ . '/includes/refresh.php';
require_once __DIR__ . '/includes/finder.php';
require_once __DIR__ . '/includes/speed.php';
require_once __DIR__ . '/includes/look.php';
require_once __DIR__ . '/includes/blog.php';
require_once __DIR__ . '/includes/pages.php';
require_once __DIR__ . '/includes/schools.php';
require_once __DIR__ . '/includes/video.php';
require_once __DIR__ . '/includes/reviewask.php';
require_once __DIR__ . '/includes/nudge.php';
require_once __DIR__ . '/includes/switch.php';
require_once __DIR__ . '/includes/upgrade.php';
require_once __DIR__ . '/includes/giveback.php';
require_once __DIR__ . '/includes/trialcut.php';
require_once __DIR__ . '/includes/preview.php';
require_once __DIR__ . '/includes/tripwire.php';
require_once __DIR__ . '/includes/freebiepicks.php';
require_once __DIR__ . '/includes/hardening.php';
require_once __DIR__ . '/includes/dsrgate.php';
require_once __DIR__ . '/includes/planner-v2.php';
require_once __DIR__ . '/includes/revenue.php';
require_once __DIR__ . '/includes/exclusive.php';
require_once __DIR__ . '/includes/checkout.php';
require_once __DIR__ . '/includes/kitstatus.php'; // Kit trial/active/canceled tags, Dec 21 2026
require_once __DIR__ . '/includes/freebiefiles.php'; // Email freebies with a grade and edition picker, and free downloads served from the site, Dec 21 2026
require_once __DIR__ . '/includes/homeschool-join.php'; // /homeschool email sign up: Parent tag + HOMESCHOOL welcome sequence, Dec 21 2026
require_once __DIR__ . '/includes/sitefixes.php'; // Fixes from the website audit, Dec 24 2026
require_once __DIR__ . '/includes/redesign.php'; // New homepage, trial and 90 minute block layouts (previews), Dec 24 2026
require_once __DIR__ . '/includes/kitjoin.php'; // Sign ups go to Kit from the site itself, Dec 24 2026
require_once __DIR__ . '/includes/mathfive.php'; // Five Days of Math Freebies on the site, Dec 24 2026
require_once __DIR__ . '/includes/shopcats.php'; // Words for each category page
require_once __DIR__ . '/includes/shopfront.php'; // New top for the shop and category pages, Dec 24 2026 (preview until mmsf2_live() lists them)
require_once __DIR__ . '/includes/thankoffer.php'; // Offer on the thank-you page after a free resource, Dec 25 2026 (staging only until mmto_live())

define( 'MMMD_VERSION', '2.9.100' );
define( 'MMMD_DB_VERSION', '3' );

/* -------------------------------------------------------------------------
 * Settings
 * ---------------------------------------------------------------------- */

function mmmd_defaults() {
	return array(
		'daily_cap'          => 15,
		'monthly_cap'        => 40,
		'link_hours'         => 2,
		'monthly_units'      => 2,
		'offer_max_price'    => 30,
		'membership_url'     => '',
		'box_heading'        => 'Subscribers get this resource',
		'box_text'           => 'Your whole grade, every unit, all year. Cancel anytime from your account page, and you keep access until the end of the month (or year) you\'ve already paid for.',
		'box_button'         => 'See the subscription',
		'member_heading'     => 'Subscriber Downloads',
		'member_button'      => 'Subscriber Download',
		'not_in_plan_text'   => 'This resource is not part of your subscription plan.',
		'ai_key'             => '',
		'ai_model'           => 'claude-haiku-4-5',
		'ai_monthly'         => 10,
		'thinking_space_url' => '',
	);
}

function mmmd_get( $key ) {
	$saved = get_option( 'mmmd_settings', array() );
	$all   = wp_parse_args( is_array( $saved ) ? $saved : array(), mmmd_defaults() );
	return isset( $all[ $key ] ) ? $all[ $key ] : null;
}

function mmmd_grade_choices() {
	return array(
		'K' => 'Kindergarten',
		'1' => 'Grade 1',
		'2' => 'Grade 2',
		'3' => 'Grade 3',
		'4' => 'Grade 4',
		'5' => 'Grade 5',
		'6' => 'Grade 6',
	);
}

/* -------------------------------------------------------------------------
 * Download log table
 * ---------------------------------------------------------------------- */

function mmmd_table() {
	global $wpdb;
	return $wpdb->prefix . 'mmmd_download_log';
}

function mmmd_install() {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$table   = mmmd_table();
	$charset = $wpdb->get_charset_collate();
	$sql     = "CREATE TABLE $table (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		user_id bigint(20) unsigned NOT NULL,
		product_id bigint(20) unsigned NOT NULL,
		download_id varchar(191) NOT NULL,
		file_name varchar(255) NOT NULL DEFAULT '',
		ip varchar(45) NOT NULL DEFAULT '',
		unit_key varchar(40) NOT NULL DEFAULT '',
		created_at datetime NOT NULL,
		PRIMARY KEY  (id),
		KEY user_day (user_id, created_at),
		KEY product_id (product_id),
		KEY user_unit (user_id, unit_key)
	) $charset;";
	dbDelta( $sql );
	update_option( 'mmmd_db_version', MMMD_DB_VERSION );
}
register_activation_hook( __FILE__, 'mmmd_install' );

add_action( 'admin_init', function () {
	if ( get_option( 'mmmd_db_version' ) !== MMMD_DB_VERSION ) {
		mmmd_install();
	}
} );

/* -------------------------------------------------------------------------
 * Product settings box (on every WooCommerce product edit screen)
 * ---------------------------------------------------------------------- */

add_action( 'add_meta_boxes', function () {
	add_meta_box( 'mmmd_box', 'Subscriber Downloads', 'mmmd_render_meta_box', 'product', 'side', 'default' );
} );

function mmmd_render_meta_box( $post ) {
	wp_nonce_field( 'mmmd_save', 'mmmd_nonce' );
	$role      = get_post_meta( $post->ID, '_mmmd_role', true );
	$grades    = array_filter( (array) get_post_meta( $post->ID, '_mmmd_grades', true ), 'strlen' );
	$drop      = get_post_meta( $post->ID, '_mmmd_drop_date', true );
	$evergreen = get_post_meta( $post->ID, '_mmmd_evergreen', true );
	$unit      = get_post_meta( $post->ID, '_mmmd_unit', true );
	$m_grade   = get_post_meta( $post->ID, '_mmmd_member_grade', true );
	$m_plan    = get_post_meta( $post->ID, '_mmmd_member_plan', true );
	$m_tier    = get_post_meta( $post->ID, '_mmmd_member_tier', true );
	$bm_only   = get_post_meta( $post->ID, '_mmmd_bm_only', true );
	$full_year = get_post_meta( $post->ID, '_mmmd_full_year', true );
	$sub_url   = get_post_meta( $post->ID, '_mmmd_sub_url', true );
	?>
	<p><label for="mmmd_role"><strong>This product is:</strong></label><br>
		<select name="mmmd_role" id="mmmd_role" style="width:100%">
			<option value="" <?php selected( $role, '' ); ?>>Not part of the subscription</option>
			<option value="resource" <?php selected( $role, 'resource' ); ?>>A resource subscribers can download</option>
			<option value="membership" <?php selected( $role, 'membership' ); ?>>A subscription plan</option>
		</select>
	</p>

	<div style="border-top:1px solid #ddd;padding-top:8px">
		<p><strong>If it is a resource</strong></p>
		<p>Grades it belongs to:<br>
		<?php foreach ( mmmd_grade_choices() as $val => $label ) : ?>
			<label style="display:inline-block;margin-right:8px"><input type="checkbox" name="mmmd_grades[]" value="<?php echo esc_attr( $val ); ?>" <?php checked( in_array( (string) $val, array_map( 'strval', $grades ), true ) ); ?>> <?php echo esc_html( $val ); ?></label>
		<?php endforeach; ?>
		</p>
		<p><label for="mmmd_drop_date">Release date (optional):</label><br>
			<input type="date" name="mmmd_drop_date" id="mmmd_drop_date" value="<?php echo esc_attr( $drop ); ?>" style="width:100%"><br>
			<span style="color:#666">Leave blank to open it to subscribers now. Set a date to have it open on that day.</span>
		</p>
		<p><label for="mmmd_unit">Unit:</label><br>
			<select name="mmmd_unit" id="mmmd_unit" style="width:100%">
				<option value="">Not a unit (no unit limit)</option>
				<?php for ( $u = 1; $u <= 10; $u++ ) : ?>
					<option value="<?php echo esc_attr( $u ); ?>" <?php selected( (string) $unit, (string) $u ); ?>>Unit <?php echo esc_html( $u ); ?></option>
				<?php endfor; ?>
			</select><br>
			<span style="color:#666">Monthly subscribers can open a set number of units every 30 days.</span>
		</p>
		<p><label><input type="checkbox" name="mmmd_evergreen" value="yes" <?php checked( $evergreen, 'yes' ); ?>> Evergreen library: open to subscribers of every grade</label></p>
		<p><label><input type="checkbox" name="mmmd_bm_only" value="yes" <?php checked( $bm_only, 'yes' ); ?>> Benchmark Complete only (not in ELA Essentials)</label></p>
		<p><label><input type="checkbox" name="mmmd_full_year" value="yes" <?php checked( $full_year, 'yes' ); ?>> Full year resource (annual plan only, unless split into Unit folders)</label></p>
		<p><label for="mmmd_sub_url">Subscriber files folder (optional):</label><br>
			<input type="url" name="mmmd_sub_url" id="mmmd_sub_url" value="<?php echo esc_attr( $sub_url ); ?>" style="width:100%" placeholder="Google Drive folder link"><br>
			<span style="color:#666">Subscribers get this folder instead of the buyer download. Put files in subfolders named Unit 1, Unit 2 and so on, and each unit counts toward the monthly unit limit.</span>
		</p>
	</div>

	<div style="border-top:1px solid #ddd;padding-top:8px">
		<p><strong>If it is a subscription plan</strong></p>
		<p><label for="mmmd_member_grade">Grade this plan unlocks:</label><br>
			<select name="mmmd_member_grade" id="mmmd_member_grade" style="width:100%">
				<option value="">Choose</option>
				<?php foreach ( mmmd_grade_choices() as $val => $label ) : ?>
					<option value="<?php echo esc_attr( $val ); ?>" <?php selected( (string) $m_grade, (string) $val ); ?>><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
				<option value="all" <?php selected( $m_grade, 'all' ); ?>>All grades</option>
			</select>
		</p>
		<p><label for="mmmd_member_plan">Plan type:</label><br>
			<select name="mmmd_member_plan" id="mmmd_member_plan" style="width:100%">
				<option value="monthly" <?php selected( $m_plan, 'monthly' ); ?>>Monthly (whole grade, monthly download limit)</option>
				<option value="annual" <?php selected( $m_plan, 'annual' ); ?>>Annual (whole grade, daily limit only)</option>
			</select>
		</p>
		<p><label for="mmmd_member_tier">Plan level:</label><br>
			<select name="mmmd_member_tier" id="mmmd_member_tier" style="width:100%">
				<option value="complete" <?php selected( $m_tier, 'complete' ); ?>>Benchmark Complete (entire catalog)</option>
				<option value="essentials" <?php selected( $m_tier, 'essentials' ); ?>>ELA Essentials (no Benchmark only resources)</option>
			</select>
		</p>
	</div>
	<?php
}

add_action( 'save_post_product', function ( $post_id ) {
	if ( ! isset( $_POST['mmmd_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mmmd_nonce'] ) ), 'mmmd_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$role = isset( $_POST['mmmd_role'] ) ? sanitize_key( wp_unslash( $_POST['mmmd_role'] ) ) : '';
	update_post_meta( $post_id, '_mmmd_role', in_array( $role, array( 'resource', 'membership' ), true ) ? $role : '' );

	$valid  = array_map( 'strval', array_keys( mmmd_grade_choices() ) );
	$grades = isset( $_POST['mmmd_grades'] ) ? array_map( 'sanitize_text_field', (array) wp_unslash( $_POST['mmmd_grades'] ) ) : array();
	update_post_meta( $post_id, '_mmmd_grades', array_values( array_intersect( $grades, $valid ) ) );

	$drop = isset( $_POST['mmmd_drop_date'] ) ? sanitize_text_field( wp_unslash( $_POST['mmmd_drop_date'] ) ) : '';
	update_post_meta( $post_id, '_mmmd_drop_date', preg_match( '/^\d{4}-\d{2}-\d{2}$/', $drop ) ? $drop : '' );

	update_post_meta( $post_id, '_mmmd_evergreen', isset( $_POST['mmmd_evergreen'] ) ? 'yes' : '' );
	$unit = isset( $_POST['mmmd_unit'] ) ? absint( $_POST['mmmd_unit'] ) : 0;
	update_post_meta( $post_id, '_mmmd_unit', ( $unit >= 1 && $unit <= 10 ) ? (string) $unit : '' );

	$m_grade = isset( $_POST['mmmd_member_grade'] ) ? sanitize_text_field( wp_unslash( $_POST['mmmd_member_grade'] ) ) : '';
	update_post_meta( $post_id, '_mmmd_member_grade', ( in_array( $m_grade, $valid, true ) || 'all' === $m_grade ) ? $m_grade : '' );

	$m_plan = isset( $_POST['mmmd_member_plan'] ) ? sanitize_key( wp_unslash( $_POST['mmmd_member_plan'] ) ) : 'monthly';
	update_post_meta( $post_id, '_mmmd_member_plan', 'annual' === $m_plan ? 'annual' : 'monthly' );

	$m_tier = isset( $_POST['mmmd_member_tier'] ) ? sanitize_key( wp_unslash( $_POST['mmmd_member_tier'] ) ) : 'complete';
	update_post_meta( $post_id, '_mmmd_member_tier', 'essentials' === $m_tier ? 'essentials' : 'complete' );
	update_post_meta( $post_id, '_mmmd_bm_only', isset( $_POST['mmmd_bm_only'] ) ? 'yes' : '' );
	update_post_meta( $post_id, '_mmmd_full_year', isset( $_POST['mmmd_full_year'] ) ? 'yes' : '' );
	$sub = isset( $_POST['mmmd_sub_url'] ) ? esc_url_raw( wp_unslash( $_POST['mmmd_sub_url'] ) ) : '';
	update_post_meta( $post_id, '_mmmd_sub_url', $sub );
} );

/* -------------------------------------------------------------------------
 * Access rules
 * ---------------------------------------------------------------------- */

function mmmd_today() {
	return current_time( 'Y-m-d' );
}

/**
 * Active memberships for a user: list of array( grade, plan, start (Y-m-d) ).
 * Counts "active" and "pending-cancel" (canceled but still paid through the period).
 */
function mmmd_user_memberships( $user_id ) {
	static $cache = array();
	if ( isset( $cache[ $user_id ] ) ) {
		return $cache[ $user_id ];
	}
	$out = array();
	if ( $user_id && function_exists( 'wcs_get_users_subscriptions' ) ) {
		foreach ( wcs_get_users_subscriptions( $user_id ) as $sub ) {
			if ( ! $sub->has_status( array( 'active', 'pending-cancel' ) ) ) {
				continue;
			}
			$start_gmt = $sub->get_date( 'start' );
			$start     = $start_gmt ? get_date_from_gmt( $start_gmt, 'Y-m-d' ) : mmmd_today();
			foreach ( $sub->get_items() as $item ) {
				$pid = $item->get_variation_id() ? $item->get_variation_id() : $item->get_product_id();
				$cfg = mmmd_membership_config( $pid );
				if ( ! $cfg && $item->get_variation_id() ) {
					$cfg = mmmd_membership_config( $item->get_product_id() );
				}
				if ( $cfg ) {
					$cfg['start']    = $start;
					$cfg['start_dt'] = $start_gmt ? get_date_from_gmt( $start_gmt ) : current_time( 'mysql' );
					$cfg['trial']    = (int) $sub->get_time( 'trial_end' ) > time();
					$out[]           = $cfg;
				}
			}
		}
	}
	$out               = apply_filters( 'mmmd_user_memberships', $out, $user_id );
	$cache[ $user_id ] = $out;
	return $out;
}

function mmmd_membership_config( $product_id ) {
	if ( 'membership' !== get_post_meta( $product_id, '_mmmd_role', true ) ) {
		return null;
	}
	$grade = (string) get_post_meta( $product_id, '_mmmd_member_grade', true );
	if ( '' === $grade ) {
		return null;
	}
	$plan = get_post_meta( $product_id, '_mmmd_member_plan', true );
	return array(
		'grade' => $grade,
		'plan'  => 'annual' === $plan ? 'annual' : 'monthly',
		'tier'  => 'essentials' === get_post_meta( $product_id, '_mmmd_member_tier', true ) ? 'essentials' : 'complete',
	);
}

function mmmd_resource_config( $product_id ) {
	if ( 'resource' !== get_post_meta( $product_id, '_mmmd_role', true ) ) {
		return null;
	}
	return array(
		'grades'    => array_values( array_filter( array_map( 'strval', (array) get_post_meta( $product_id, '_mmmd_grades', true ) ), 'strlen' ) ),
		'drop'      => (string) get_post_meta( $product_id, '_mmmd_drop_date', true ),
		'evergreen' => 'yes' === get_post_meta( $product_id, '_mmmd_evergreen', true ),
		'bm'        => 'yes' === get_post_meta( $product_id, '_mmmd_bm_only', true ),
		'full_year' => 'yes' === get_post_meta( $product_id, '_mmmd_full_year', true ),
	);
}

/**
 * Pure rule check, kept separate so it is easy to test.
 * Every member gets their whole grade (monthly and annual alike).
 * Evergreen resources open to members of every grade.
 * A release date in the future keeps a resource closed until that day.
 */
function mmmd_rule_allows( $resource, $memberships, $today ) {
	if ( ! $resource || empty( $memberships ) ) {
		return false;
	}
	if ( '' !== $resource['drop'] && $resource['drop'] > $today ) {
		return false; // Not released yet.
	}
	foreach ( $memberships as $m ) {
		$tier = isset( $m['tier'] ) ? $m['tier'] : 'complete';
		if ( ! empty( $resource['bm'] ) && 'complete' !== $tier ) {
			continue; // Benchmark only resources are part of Benchmark Complete.
		}
		if ( ! empty( $resource['evergreen'] ) ) {
			return true;
		}
		if ( empty( $resource['grades'] ) ) {
			continue;
		}
		if ( 'all' === $m['grade'] || in_array( (string) $m['grade'], $resource['grades'], true ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Monthly download limit applies only when the member has no annual plan.
 */
function mmmd_has_annual( $memberships ) {
	foreach ( $memberships as $m ) {
		if ( 'annual' === $m['plan'] ) {
			return true;
		}
	}
	return false;
}

function mmmd_unit_limit_for( $user_id ) {
	if ( ! $user_id || user_can( $user_id, 'manage_woocommerce' ) ) {
		return 0;
	}
	$m = mmmd_user_memberships( $user_id );
	if ( empty( $m ) || mmmd_has_annual( $m ) ) {
		return 0;
	}
	// Free trials get one unit, whatever the plan.
	if ( function_exists( 'mmmd_trial_left' ) && null !== mmmd_trial_left( $user_id ) ) {
		return 1;
	}
	// The unit limit is a Benchmark Complete monthly rule. ELA Essentials monthly is held only by the file limits.
	foreach ( $m as $one ) {
		if ( 'complete' === ( isset( $one['tier'] ) ? $one['tier'] : 'complete' ) ) {
			return (int) mmmd_get( 'monthly_units' );
		}
	}
	return 0;
}

/**
 * Which unit a product belongs to, e.g. "3:4" for Grade 3 Unit 4. Empty when it is not a unit.
 */
function mmmd_unit_key( $product_id ) {
	$unit = (string) get_post_meta( $product_id, '_mmmd_unit', true );
	if ( '' === $unit || 'yes' === get_post_meta( $product_id, '_mmmd_evergreen', true ) ) {
		return '';
	}
	$grades = array_values( array_filter( array_map( 'strval', (array) get_post_meta( $product_id, '_mmmd_grades', true ) ), 'strlen' ) );
	sort( $grades );
	return substr( implode( ',', $grades ) . ':' . $unit, 0, 40 );
}

/**
 * Pure unit rule, kept separate so it is easy to test.
 * $opened maps unit key => time it was first opened (unix).
 * Units already opened stay open. New units: at most $limit first opens in any 30 days.
 */
function mmmd_unit_rule( $unit_key, $opened, $limit, $now ) {
	$out = array( 'limited' => false, 'open' => true, 'left' => 0, 'next' => 0 );
	if ( $limit <= 0 || '' === $unit_key ) {
		return $out;
	}
	$out['limited'] = true;
	$window         = $now - 30 * DAY_IN_SECONDS;
	$recent         = array();
	foreach ( $opened as $k => $t ) {
		if ( $t >= $window ) {
			$recent[ $k ] = $t;
		}
	}
	$out['left'] = max( 0, $limit - count( $recent ) );
	if ( $recent ) {
		$out['next'] = min( $recent ) + 30 * DAY_IN_SECONDS;
	}
	if ( isset( $opened[ $unit_key ] ) ) {
		$out['open'] = true;
		return $out;
	}
	$out['open'] = $out['left'] > 0;
	return $out;
}

function mmmd_units_opened( $user_id ) {
	global $wpdb;
	$table = mmmd_table();
	$rows  = $wpdb->get_results( $wpdb->prepare( "SELECT unit_key, MIN(created_at) AS first_at FROM $table WHERE user_id = %d AND unit_key <> '' GROUP BY unit_key", $user_id ) ); // phpcs:ignore
	$out   = array();
	foreach ( (array) $rows as $r ) {
		$out[ $r->unit_key ] = strtotime( $r->first_at );
	}
	return $out;
}

function mmmd_tier_label( $tier ) {
	return 'essentials' === $tier ? 'ELA Essentials' : 'Benchmark Complete';
}

/** Unit key for one file: its own Unit folder if it has one, otherwise the product's unit. */
function mmmd_item_unit_key( $product_id, $item ) {
	if ( ! empty( $item['unit'] ) && 'yes' !== get_post_meta( $product_id, '_mmmd_evergreen', true ) ) {
		$grades = array_values( array_filter( array_map( 'strval', (array) get_post_meta( $product_id, '_mmmd_grades', true ) ), 'strlen' ) );
		sort( $grades );
		return substr( implode( ',', $grades ) . ':' . $item['unit'], 0, 40 );
	}
	return mmmd_unit_key( $product_id );
}

/** Access for one file for this user: 'ok', 'annual' (full year file, monthly plan) or 'locked' (unit limit). */
function mmmd_item_access( $user_id, $product_id, $item ) {
	$limit = mmmd_unit_limit_for( $user_id );
	$key   = mmmd_item_unit_key( $product_id, $item );
	// A whole year file (not split into units) is for annual plans, on either path.
	if ( '' === $key && 'yes' === get_post_meta( $product_id, '_mmmd_full_year', true ) && $user_id && ! user_can( $user_id, 'manage_woocommerce' ) ) {
		$mships = mmmd_user_memberships( $user_id );
		if ( $mships && ! mmmd_has_annual( $mships ) ) {
			return array( 'state' => 'annual', 'next' => 0, 'key' => '' );
		}
	}
	if ( $limit <= 0 ) {
		return array( 'state' => 'ok', 'next' => 0, 'key' => $key );
	}
	$st = mmmd_unit_rule( $key, mmmd_units_opened( $user_id ), $limit, strtotime( current_time( 'mysql' ) ) );
	return array( 'state' => $st['open'] ? 'ok' : 'locked', 'next' => $st['next'], 'key' => $key );
}

function mmmd_unit_status( $user_id, $product_id ) {
	return mmmd_unit_rule( mmmd_unit_key( $product_id ), mmmd_units_opened( $user_id ), mmmd_unit_limit_for( $user_id ), strtotime( current_time( 'mysql' ) ) );
}

function mmmd_unit_label( $product_id ) {
	$u = (string) get_post_meta( $product_id, '_mmmd_unit', true );
	return '' === $u ? 'this unit' : 'Unit ' . $u;
}

function mmmd_is_admin_preview() {
	return current_user_can( 'manage_woocommerce' );
}

function mmmd_user_can_download( $user_id, $product_id ) {
	$resource = mmmd_resource_config( $product_id );
	if ( ! $resource ) {
		return false;
	}
	if ( $user_id && user_can( $user_id, 'manage_woocommerce' ) ) {
		return true; // Shop owner can always test.
	}
	return mmmd_rule_allows( $resource, mmmd_user_memberships( $user_id ), mmmd_today() );
}

/**
 * Subscribers never see Add to Cart on things their subscription already covers,
 * so nobody pays by accident. Bundles count as covered when every resource in them is covered.
 * The shop owner still sees Add to Cart so she can test checkout.
 */
function mmmd_covered_for_user( $user_id, $product_id ) {
	static $memo = array();
	$k = $user_id . ':' . $product_id;
	if ( isset( $memo[ $k ] ) ) {
		return $memo[ $k ];
	}
	$memo[ $k ] = false;
	if ( ! $user_id || user_can( $user_id, 'manage_woocommerce' ) || mmmd_membership_config( $product_id ) ) {
		return false;
	}
	$mships = mmmd_user_memberships( $user_id );
	if ( empty( $mships ) ) {
		return false;
	}
	if ( mmmd_resource_config( $product_id ) ) {
		$memo[ $k ] = mmmd_rule_allows( mmmd_resource_config( $product_id ), $mships, mmmd_today() );
		return $memo[ $k ];
	}
	$raw = get_post_meta( $product_id, 'woosb_ids', true );
	$ids = array();
	if ( is_array( $raw ) ) {
		foreach ( $raw as $row ) {
			if ( is_array( $row ) && ! empty( $row['id'] ) ) {
				$ids[] = (int) $row['id'];
			}
		}
	} elseif ( is_string( $raw ) && '' !== $raw ) {
		foreach ( explode( ',', $raw ) as $part ) {
			$ids[] = (int) strtok( $part, '/' );
		}
	}
	$ids = array_filter( $ids );
	if ( ! $ids ) {
		return false;
	}
	foreach ( $ids as $id ) {
		$cfg = mmmd_resource_config( $id );
		if ( ! $cfg || ! mmmd_rule_allows( $cfg, $mships, mmmd_today() ) ) {
			return false;
		}
	}
	$memo[ $k ] = true;
	return true;
}

add_filter( 'woocommerce_is_purchasable', function ( $purchasable, $product ) {
	if ( ! $purchasable || ! is_user_logged_in() || ! $product ) {
		return $purchasable;
	}
	$pid = $product->get_parent_id() ? $product->get_parent_id() : $product->get_id();
	return mmmd_covered_for_user( get_current_user_id(), $pid ) ? false : $purchasable;
}, 20, 2 );

// In shop grids, a covered product's button says it is included instead of "Read more".
add_filter( 'woocommerce_loop_add_to_cart_link', function ( $html, $product ) {
	if ( is_user_logged_in() && $product && mmmd_covered_for_user( get_current_user_id(), $product->get_id() ) ) {
		return '<a href="' . esc_url( get_permalink( $product->get_id() ) ) . '" class="button mmmd-included">Included in your subscription</a>';
	}
	return $html;
}, 20, 2 );

/* -------------------------------------------------------------------------
 * Protected links
 * ---------------------------------------------------------------------- */

function mmmd_b64e( $s ) {
	return rtrim( strtr( base64_encode( $s ), '+/', '-_' ), '=' );
}

function mmmd_b64d( $s ) {
	return base64_decode( strtr( $s, '-_', '+/' ) );
}

function mmmd_secret() {
	return wp_salt( 'auth' ) . 'mmmd';
}

function mmmd_sign( $payload ) {
	return hash_hmac( 'sha256', $payload, mmmd_secret() );
}

function mmmd_make_link( $user_id, $product_id, $download_id ) {
	$expires = time() + HOUR_IN_SECONDS * max( 1, (int) mmmd_get( 'link_hours' ) );
	$payload = implode( '|', array( (int) $user_id, (int) $product_id, $download_id, $expires ) );
	return add_query_arg(
		array(
			'mmmd' => mmmd_b64e( $payload ),
			'sig'  => mmmd_sign( $payload ),
		),
		home_url( '/' )
	);
}

function mmmd_parse_link( $token, $sig ) {
	$payload = mmmd_b64d( $token );
	if ( ! $payload || ! hash_equals( mmmd_sign( $payload ), (string) $sig ) ) {
		return new WP_Error( 'bad', 'This download link is not valid.' );
	}
	$parts = explode( '|', $payload );
	if ( 4 !== count( $parts ) ) {
		return new WP_Error( 'bad', 'This download link is not valid.' );
	}
	list( $uid, $pid, $did, $exp ) = $parts;
	if ( time() > (int) $exp ) {
		return new WP_Error( 'expired', 'This download link has expired. Go back to the product page and refresh it to get a fresh button.' );
	}
	return array(
		'user_id'     => (int) $uid,
		'product_id'  => (int) $pid,
		'download_id' => $did,
	);
}

/* -------------------------------------------------------------------------
 * Daily limit
 * ---------------------------------------------------------------------- */

function mmmd_today_files( $user_id ) {
	global $wpdb;
	$table = mmmd_table();
	$start = mmmd_today() . ' 00:00:00';
	$rows  = $wpdb->get_col( $wpdb->prepare( "SELECT DISTINCT CONCAT(product_id, ':', download_id) FROM $table WHERE user_id = %d AND created_at >= %s", $user_id, $start ) ); // phpcs:ignore
	return $rows ? $rows : array();
}

function mmmd_used_today( $user_id ) {
	return count( mmmd_today_files( $user_id ) );
}

/**
 * Different files downloaded in the last 30 days. Re-downloading a file already
 * downloaded in that window does not count again.
 */
function mmmd_month_files( $user_id ) {
	global $wpdb;
	$table = mmmd_table();
	$start = gmdate( 'Y-m-d H:i:s', strtotime( current_time( 'mysql' ) . ' -30 days' ) );
	$rows  = $wpdb->get_col( $wpdb->prepare( "SELECT DISTINCT CONCAT(product_id, ':', download_id) FROM $table WHERE user_id = %d AND created_at >= %s", $user_id, $start ) ); // phpcs:ignore
	return $rows ? $rows : array();
}

/* -------------------------------------------------------------------------
 * Google Drive files
 * Your products link to Google Drive (files, folders and Slides/Docs copy links).
 * Members never see those links. The site reads each Drive folder, shows one
 * button per file, and passes the file through your site when they click.
 * Your Drive stays the source, so updates you make in Drive reach members.
 * ---------------------------------------------------------------------- */

function mmmd_parse_google_url( $url ) {
	$url = trim( (string) $url );
	if ( preg_match( '~drive\.google\.com/(?:drive/(?:u/\d+/)?folders/|folderview\?id=|embeddedfolderview\?id=)([A-Za-z0-9_-]{10,})~', $url, $m ) ) {
		return array( 'kind' => 'folder', 'id' => $m[1] );
	}
	if ( preg_match( '~docs\.google\.com/(presentation|document|spreadsheets)/d/([A-Za-z0-9_-]{10,})~', $url, $m ) ) {
		return array( 'kind' => 'export', 'doc' => $m[1], 'id' => $m[2] );
	}
	if ( preg_match( '~drive\.google\.com/(?:file/d/|open\?id=|uc\?(?:[^"]*&)?id=)([A-Za-z0-9_-]{10,})~', $url, $m ) ) {
		return array( 'kind' => 'file', 'id' => $m[1] );
	}
	return null;
}

function mmmd_export_ext( $doc ) {
	$map = array( 'presentation' => 'pptx', 'document' => 'docx', 'spreadsheets' => 'xlsx' );
	return isset( $map[ $doc ] ) ? $map[ $doc ] : 'pdf';
}

/**
 * List a public Drive folder (and its subfolders, 3 levels deep).
 * Returns a list of items, or null if Drive could not be read.
 */
function mmmd_drive_list( $folder_id, $prefix = '', $depth = 0 ) {
	$cache_key = 'mmmd_fold2_' . md5( $folder_id . '|' . $prefix );
	$cached    = get_transient( $cache_key );
	if ( is_array( $cached ) ) {
		return $cached;
	}
	$resp = wp_remote_get(
		'https://drive.google.com/embeddedfolderview?id=' . rawurlencode( $folder_id ),
		array( 'timeout' => 20, 'redirection' => 5, 'user-agent' => 'Mozilla/5.0 (compatible; MarkersAndMinions)' )
	);
	if ( is_wp_error( $resp ) || 200 !== (int) wp_remote_retrieve_response_code( $resp ) ) {
		return null;
	}
	$html = wp_remote_retrieve_body( $resp );
	$pos  = strpos( $html, 'flip-entries' );
	$html = false === $pos ? '' : substr( $html, $pos );
	if ( ! preg_match_all( '~<a href="([^"]+)"[^>]*>.*?<div class="flip-entry-title">(.*?)</div>~s', $html, $mm, PREG_SET_ORDER ) ) {
		$items = array();
		set_transient( $cache_key, $items, 10 * MINUTE_IN_SECONDS );
		return $items;
	}
	$items = array();
	foreach ( $mm as $m ) {
		$href  = html_entity_decode( $m[1], ENT_QUOTES );
		$title = trim( wp_strip_all_tags( html_entity_decode( $m[2], ENT_QUOTES ) ) );
		$g     = mmmd_parse_google_url( $href );
		if ( ! $g ) {
			continue;
		}
		// Folders and files named "Old ..." (like "Old Version") stay in Drive for past buyers but are not offered to subscribers.
		if ( preg_match( '/^\s*old(er)?\b/i', $title ) ) {
			continue;
		}
		if ( 'folder' === $g['kind'] ) {
			if ( $depth < 3 && $g['id'] !== $folder_id ) {
				$sub = mmmd_drive_list( $g['id'], ltrim( $prefix . ' / ' . $title, ' /' ), $depth + 1 );
				if ( is_array( $sub ) ) {
					$items = array_merge( $items, $sub );
				}
			}
			continue;
		}
		$name = $title;
		if ( 'export' === $g['kind'] && ! preg_match( '/\.[a-z0-9]{2,4}$/i', $name ) ) {
			$name .= 'presentation' === $g['doc'] ? ' (Google Slides)' : '.' . mmmd_export_ext( $g['doc'] );
		}
		$items[] = array(
			'key'   => ( 'export' === $g['kind'] ? 'g:' : 'f:' ) . $g['id'],
			'type'  => $g['kind'],
			'doc'   => isset( $g['doc'] ) ? $g['doc'] : '',
			'id'    => $g['id'],
			'name'  => $name,
			'group' => $prefix,
		);
	}
	set_transient( $cache_key, $items, HOUR_IN_SECONDS );
	return $items;
}

/**
 * True for the free PDFs in the Drive folders that invite TPT buyers over to the website.
 * Subscribers never see them, and they never count toward any limit.
 */
function mmmd_is_tpt_insert( $name ) {
	$name = (string) $name;
	if ( preg_match( '/free\s+teacher\s+tools/i', $name ) ) {
		return true;
	}
	return (bool) ( preg_match( '/start\s*here/i', $name ) && preg_match( '/free\s+account|\$\s*10\s*off/i', $name ) );
}

/**
 * Every file a member can download for a product, one entry per button.
 */
function mmmd_product_items( $product ) {
	static $memo = array();
	$pid = $product->get_id();
	if ( isset( $memo[ $pid ] ) ) {
		return $memo[ $pid ];
	}
	$items  = array();
	$failed = false;
	$sub    = (string) get_post_meta( $pid, '_mmmd_sub_url', true );
	$subg   = $sub ? mmmd_parse_google_url( $sub ) : null;
	if ( $subg && 'folder' === $subg['kind'] ) {
		$list = mmmd_drive_list( $subg['id'] );
		if ( null === $list ) {
			$failed = true;
		} else {
			$items = $list;
		}
	}
	foreach ( ( $subg && 'folder' === $subg['kind'] ) ? array() : $product->get_downloads() as $download_id => $download ) {
		$g = mmmd_parse_google_url( $download->get_file() );
		if ( ! $g ) {
			$items[] = array( 'key' => 'w:' . $download_id, 'type' => 'woo', 'download_id' => $download_id, 'name' => $download->get_name(), 'group' => '' );
			continue;
		}
		if ( 'folder' === $g['kind'] ) {
			$list = mmmd_drive_list( $g['id'] );
			if ( null === $list ) {
				$failed = true;
				continue;
			}
			$items = array_merge( $items, $list );
			continue;
		}
		$name = $download->get_name();
		if ( 'export' === $g['kind'] && ! preg_match( '/\.[a-z0-9]{2,4}$/i', $name ) ) {
			$name .= 'presentation' === $g['doc'] ? ' (Google Slides)' : ' (.' . mmmd_export_ext( $g['doc'] ) . ')';
		}
		$items[] = array(
			'key'   => ( 'export' === $g['kind'] ? 'g:' : 'f:' ) . $g['id'],
			'type'  => $g['kind'],
			'doc'   => isset( $g['doc'] ) ? $g['doc'] : '',
			'id'    => $g['id'],
			'name'  => $name,
			'group' => '',
		);
	}
	// Tidy the folder names into one clear edition label, then remove duplicates within an edition.
	$seen = array();
	$out  = array();
	foreach ( $items as $it ) {
		// The free PDFs put in the Drive folders for TPT buyers ("Free Teacher Tools + 5 Free Resources",
		// "START HERE - Free account + $10 off") are ads for the website, not subscriber resources.
		if ( mmmd_is_tpt_insert( (string) $it['name'] ) ) {
			continue;
		}
		// A "Unit 3" folder (or file name) puts the file in that unit.
		$it['unit'] = '';
		if ( preg_match( '/(?:^|\/|\s)Unit\s*(\d{1,2})(?=\s*(?:\/|$|[^\d]))/i', ' ' . $it['group'], $um ) ) {
			$it['unit'] = (string) (int) $um[1];
			$it['group'] = trim( preg_replace( '#\s*/\s*/\s*#', ' / ', preg_replace( '#(^|/)\s*Unit\s*\d{1,2}[^/]*#i', '$1', $it['group'] ) ), " /" );
		}
		$ed = mmmd_edition( $it['group'] );
		if ( '' === $ed['label'] ) {
			// Unit files named like "G3 U1 2026 Florida Word Work Pamphlets.pdf": the edition is in the file name.
			$ed = mmmd_codes_edition( mmmd_edition_codes( $it['name'] ) );
		}
		$it['group']  = $ed['label'];
		$it['order']  = $ed['order'];
		$gcodes       = isset( $ed['codes'] ) ? $ed['codes'] : mmmd_edition_codes( $ed['label'] );
		$fcodes       = array_values( array_intersect( mmmd_edition_codes( $it['name'] ), $gcodes ) );
		$it['eds']    = $fcodes ? $fcodes : $gcodes;
		$it['label']  = mmmd_clean_file_name( $it['name'], '' !== $ed['label'] );
		if ( $fcodes && count( $gcodes ) > 1 && count( $fcodes ) < count( $gcodes ) && 1 === count( $fcodes ) ) {
			$names        = mmmd_edition_list();
			$it['label'] .= ' (' . str_replace( ' Edition', '', $names[ $fcodes[0] ] ) . ')';
		}
		if ( '' !== $it['unit'] ) {
			$it['group'] = 'Unit ' . $it['unit'] . ( '' !== $it['group'] ? ' · ' . $it['group'] : '' );
			$it['order'] = 100 * (int) $it['unit'] + $it['order'];
			$it['label'] = trim( preg_replace( '/^Unit \d{1,2}\s*/', '', $it['label'] ) ) ?: $it['label'];
		}
		$dk           = $it['key'] . '|' . $it['group'];
		if ( isset( $seen[ $dk ] ) ) {
			continue;
		}
		$seen[ $dk ] = true;
		$out[]       = $it;
	}
	usort( $out, function ( $a, $b ) {
		if ( $a['order'] !== $b['order'] ) {
			return $a['order'] - $b['order'];
		}
		return strnatcasecmp( $a['group'] . '|' . $a['label'], $b['group'] . '|' . $b['label'] );
	} );
	$memo[ $pid ] = apply_filters( 'mmmd_product_items', array( 'items' => $out, 'failed' => $failed ), $product );
	return $memo[ $pid ];
}

/**
 * Turn a Drive folder path (like "Florida Editions / 2022 Florida Edition" or
 * "2017 CA + 2018 National") into one consistent edition label and sort order.
 */
function mmmd_edition( $group ) {
	$g = strtolower( ' ' . $group . ' ' );
	if ( '' === trim( $group ) ) {
		return array( 'label' => '', 'order' => 0 );
	}
	$fl   = (bool) preg_match( '/florida|\bfl\b/', $g );
	$y21  = false !== strpos( $g, '2021' );
	$y22  = false !== strpos( $g, '2022' );
	$y26  = false !== strpos( $g, '2026' );
	$canat = (bool) preg_match( '/2017|2018|california|\bca\b|national/', $g );
	$count = (int) $y21 + (int) $y22 + (int) $y26 + (int) $canat;
	if ( $count > 1 && ! ( $canat && ! $y21 && ! $y22 && ! $y26 ) ) {
		// A folder that serves several editions: keep its own name, just tidied.
		return array( 'label' => trim( preg_replace( '/\s+/', ' ', str_replace( '_', ', ', $group ) ) ), 'order' => 7 );
	}
	if ( $fl ) {
		if ( $y26 ) {
			return array( 'label' => 'Florida 2026 Edition', 'order' => 6 );
		}
		if ( $y22 ) {
			return array( 'label' => 'Florida 2022 Edition', 'order' => 5 );
		}
		return array( 'label' => 'Florida Editions', 'order' => 5 );
	}
	if ( $canat ) {
		return array( 'label' => '2017 California + 2018 National', 'order' => 1 );
	}
	if ( $y21 ) {
		return array( 'label' => '2021 Edition', 'order' => 2 );
	}
	if ( $y22 ) {
		return array( 'label' => '2022 Edition', 'order' => 3 );
	}
	if ( $y26 ) {
		return array( 'label' => '2026 Edition', 'order' => 4 );
	}
	return array( 'label' => trim( $group ), 'order' => 8 );
}

/** The editions a teacher can pick, in order. */
function mmmd_edition_list() {
	return array(
		'ca'   => '2017 California + 2018 National',
		'n21'  => '2021 Edition',
		'n22'  => '2022 Edition',
		'n26'  => '2026 Edition',
		'fl22' => 'Florida 2022 Edition',
		'fl26' => 'Florida 2026 Edition',
	);
}

/** One edition heading for a set of edition codes (used when the edition comes from a file name). */
function mmmd_codes_edition( $codes ) {
	if ( empty( $codes ) ) {
		return array( 'label' => '', 'order' => 0, 'codes' => array() );
	}
	$order = array( 'ca' => 1, 'n21' => 2, 'n22' => 3, 'n26' => 4, 'fl22' => 5, 'fl26' => 6 );
	usort( $codes, function ( $a, $b ) use ( $order ) {
		return $order[ $a ] - $order[ $b ];
	} );
	$names = mmmd_edition_list();
	if ( 1 === count( $codes ) ) {
		return array( 'label' => $names[ $codes[0] ], 'order' => $order[ $codes[0] ], 'codes' => $codes );
	}
	$nat = array();
	$fl  = array();
	$ca  = false;
	foreach ( $codes as $c ) {
		if ( 'ca' === $c ) {
			$ca = true;
		} elseif ( 0 === strpos( $c, 'fl' ) ) {
			$fl[] = '20' . substr( $c, 2 );
		} else {
			$nat[] = '20' . substr( $c, 1 );
		}
	}
	$join  = function ( $list ) {
		return count( $list ) > 1 ? implode( ', ', array_slice( $list, 0, -1 ) ) . ' + ' . end( $list ) : $list[0];
	};
	$parts = array();
	if ( $ca ) {
		$parts[] = '2017 California + 2018 National';
	}
	if ( $nat ) {
		$parts[] = $join( $nat ) . ( count( $nat ) > 1 ? ' Editions' : ' Edition' );
	}
	if ( $fl ) {
		$parts[] = 'Florida ' . $join( $fl ) . ( count( $fl ) > 1 ? ' Editions' : ' Edition' );
	}
	return array( 'label' => implode( ' and ', $parts ), 'order' => 7, 'codes' => $codes );
}

/** Which editions a folder or file name covers. An empty array means it is not edition specific. */
function mmmd_edition_codes( $text ) {
	$t     = strtolower( ' ' . str_replace( '_', ' ', $text ) . ' ' );
	$years = array();
	foreach ( array( '21' => '2021', '22' => '2022', '26' => '2026' ) as $k => $y ) {
		if ( false !== strpos( $t, $y ) ) {
			$years[] = $k;
		}
	}
	$fl    = (bool) preg_match( '/florida|\bfl\b/', $t );
	$ca    = (bool) preg_match( '/2017|2018|california|\bca\b|national/', $t );
	$codes = array();
	if ( $ca ) {
		$codes[] = 'ca';
	}
	if ( $fl && preg_match( '/\b20(22|26)\s*(?:\+|and|,)?\s*20(22|26)\s+florida/', $t ) && ! preg_match( '/2021/', $t ) ) {
		// "2022 2026 Florida": both Florida editions, no national ones.
		$years = array();
	}
	if ( $fl ) {
		if ( count( $years ) >= 2 ) {
			// "2021, 2022, 2026 + Florida Editions": the years are the national ones, plus both Florida editions.
			foreach ( $years as $y ) {
				$codes[] = 'n' . $y;
			}
			$codes[] = 'fl22';
			$codes[] = 'fl26';
		} elseif ( 1 === count( $years ) && in_array( (string) $years[0], array( '22', '26' ), true ) ) {
			$codes[] = 'fl' . $years[0];
		} else {
			$codes[] = 'fl22';
			$codes[] = 'fl26';
		}
	} else {
		foreach ( $years as $y ) {
			$codes[] = 'n' . $y;
		}
	}
	return array_values( array_unique( $codes ) );
}

/** A tidy display name for a file (the Drive file itself is never renamed). */
function mmmd_clean_file_name( $name, $has_edition_heading ) {
	$n = preg_replace( '/\.(pdf|pptx?|docx?|xlsx?|zip)$/i', '', $name );
	$n = str_replace( '_', ' ', $n );
	// Grade is already clear from the product, so drop it.
	$n = preg_replace( '/\b(G[1-6]|K)\b|\b(First|Second|Third|Fourth|Fifth|Sixth|1st|2nd|3rd|4th|5th|6th) Grade\b|\bGrade [1-6]\b/i', ' ', $n );
	$n = preg_replace( '/\bU(\d{1,2})\b/', 'Unit $1', $n );
	if ( $has_edition_heading ) {
		// The edition shows in the heading, so take it out of the file name.
		$n = preg_replace( '/\bCA\s*[-+&]?\s*(and\s*)?National\b/i', ' ', $n );
		$n = preg_replace( '/\bCalifornia\s*[-+&]\s*National\b/i', ' ', $n );
		$n = preg_replace( '/\b(2021|2022|2026)(\s*,\s*(2021|2022|2026))*\s*(\+|and)?\s*Florida Editions?\b/i', ' ', $n );
		$n = preg_replace( '/\bFlorida Editions?\b|\b(2021|2022|2026)\s+Florida\b|\bFlorida\s+(2022|2026)\b|\b(2021|2022|2026)( Edition)?\b|\b(2017|2018)\b/i', ' ', $n );
		$n = preg_replace( '/\bCA\b/', '(California)', $n );
		$n = preg_replace( '/\bNational\b/', '(National)', $n );
		$n = preg_replace( '/\bFlorida\b/i', ' ', $n );
	}
	$n = preg_replace( '/\bHands-on\b/i', 'Hands-On', $n );
	$n = preg_replace( '/\s*[-+,]\s*(?=[-+,]|$)/', ' ', $n );   // leftover separators
	$n = preg_replace( '/^\s*[-+,]\s*/', '', $n );
	$n = preg_replace( '/(Unit \d{1,2})\s+\d\s*$/', '$1', $n );  // "Unit 5 2" copy numbers
	$n = trim( preg_replace( '/\s{2,}/', ' ', $n ), " -+," );
	// Move "Unit N" to the front so files read the same way.
	if ( preg_match( '/^(.*?)\s*\b(Unit \d{1,2})\b\s*(.*)$/', $n, $m ) && '' !== trim( $m[1] ) ) {
		$n = trim( $m[2] . ' ' . trim( $m[1] . ' ' . $m[3] ) );
	}
	$n = preg_replace( '/\s*-\s*$/', '', $n );
	return '' === $n ? $name : $n;
}

function mmmd_find_item( $product, $key ) {
	$r = mmmd_product_items( $product );
	$GLOBALS['mmmd_alt_items'] = $r['items'];
	foreach ( $r['items'] as $it ) {
		if ( $it['key'] === $key ) {
			return $it;
		}
	}
	return null;
}

function mmmd_filename_from_headers( $resp, $fallback ) {
	$cd = (string) wp_remote_retrieve_header( $resp, 'content-disposition' );
	if ( preg_match( "/filename\\*=UTF-8''([^;]+)/i", $cd, $m ) ) {
		return rawurldecode( trim( $m[1], '"' ) );
	}
	if ( preg_match( '/filename="?([^";]+)"?/i', $cd, $m ) ) {
		return trim( $m[1] );
	}
	return $fallback;
}

/**
 * Fetch the Drive file on the server and send it to the member.
 */
function mmmd_stream_google( $item ) {
	// Google Slides open as a "Make a copy" page, so teachers get their own editable Google Slides (same as on TPT).
	// Anyone who wants PowerPoint can use File > Download in their copy.
	if ( 'export' === $item['type'] && 'presentation' === $item['doc'] ) {
		wp_redirect( 'https://docs.google.com/presentation/d/' . rawurlencode( $item['id'] ) . '/copy' ); // phpcs:ignore
		exit;
	}
	if ( 'export' === $item['type'] ) {
		$ext = mmmd_export_ext( $item['doc'] );
		$url = 'presentation' === $item['doc']
			? 'https://docs.google.com/presentation/d/' . $item['id'] . '/export/' . $ext
			: 'https://docs.google.com/' . $item['doc'] . '/d/' . $item['id'] . '/export?format=' . $ext;
	} else {
		$url = 'https://drive.usercontent.google.com/download?id=' . rawurlencode( $item['id'] ) . '&export=download&confirm=t';
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 300 ); // phpcs:ignore
	}
	$tmp  = wp_tempnam( 'mmmd' );
	$resp = wp_remote_get( $url, array( 'timeout' => 240, 'redirection' => 10, 'stream' => true, 'filename' => $tmp, 'user-agent' => 'Mozilla/5.0 (compatible; MarkersAndMinions)' ) );
	$type = is_wp_error( $resp ) ? '' : (string) wp_remote_retrieve_header( $resp, 'content-type' );
	if ( is_wp_error( $resp ) || 200 !== (int) wp_remote_retrieve_response_code( $resp ) || 0 === strpos( $type, 'text/html' ) || ! filesize( $tmp ) ) {
		@unlink( $tmp ); // phpcs:ignore
		// Drive shortcuts can't be fetched directly. Serve the same file from another folder, or open it in Drive.
		if ( 'file' === $item['type'] && empty( $item['_alt'] ) ) {
			foreach ( (array) ( $GLOBALS['mmmd_alt_items'] ?? array() ) as $alt ) {
				if ( 'file' === $alt['type'] && $alt['id'] !== $item['id'] && $alt['name'] === $item['name'] ) {
					$alt['_alt'] = 1;
					return mmmd_stream_google( $alt );
				}
			}
			wp_redirect( 'https://drive.google.com/file/d/' . rawurlencode( $item['id'] ) . '/view' ); // phpcs:ignore
			exit;
		}
		mmmd_stop( 'Sorry, this file could not be downloaded right now. Please try again in a few minutes, and if it keeps happening, email us so we can fix it.' );
	}
	$name = trim( preg_replace( '#[\\\\/:*?"<>|\r\n]+#', ' ', (string) mmmd_filename_from_headers( $resp, $item['name'] ) ) );
	if ( '' === $name ) {
		$name = 'download';
	}
	if ( ob_get_level() ) {
		while ( ob_get_level() ) {
			ob_end_clean();
		}
	}
	nocache_headers();
	header( 'Content-Type: ' . ( $type ? $type : 'application/octet-stream' ) );
	header( 'Content-Disposition: attachment; filename="' . str_replace( '"', '', $name ) . '"; filename*=UTF-8\'\'' . rawurlencode( $name ) );
	header( 'Content-Length: ' . filesize( $tmp ) );
	header( 'X-Robots-Tag: noindex, nofollow' );
	readfile( $tmp ); // phpcs:ignore
	@unlink( $tmp ); // phpcs:ignore
	exit;
}

/* -------------------------------------------------------------------------
 * Download handler
 * ---------------------------------------------------------------------- */

add_action( 'template_redirect', 'mmmd_handle_download', 1 );

function mmmd_stop( $message, $title = 'Subscriber Download' ) {
	wp_die(
		'<p>' . wp_kses_post( $message ) . '</p><p><a href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">Back to the shop</a></p>',
		esc_html( $title ),
		array( 'response' => 403 )
	);
}

/**
 * Nov 12 2026: confirm page shown before a download opens a NEW unit, so a stray click doesn't use one up.
 * Download repeats the same signed link with mmmd_ok=1. Cancel goes back and nothing is logged, so no unit is used.
 */
function mmmd_confirm_unit( $unit_key, $limit, $is_trial ) {
    $parts = explode( ':', (string) $unit_key );
    $num   = trim( preg_replace( '/^unit\s*/i', '', (string) end( $parts ) ) );
    $label = '' !== $num ? 'Unit ' . $num : 'this unit';
    if ( $is_trial ) {
        $msg = 'This opens ' . $label . ' as the one unit in your free trial. Download?';
    } else {
        $msg = 'This opens ' . $label . ' as one of your ' . (int) $limit . ' units this month. Download?';
    }
    $go   = add_query_arg( 'mmmd_ok', '1' );
    $back = wp_get_referer();
    if ( ! $back ) {
        $back = wc_get_page_permalink( 'shop' );
    }
    wp_die(
        '<p style="font-size:18px">' . esc_html( $msg ) . '</p><p><a href="' . esc_url( $go ) . '" style="display:inline-block;padding:10px 22px;background:#d65f84;color:#fff;border-radius:8px;text-decoration:none;font-weight:700">Download</a> &nbsp; <a href="' . esc_url( $back ) . '" style="display:inline-block;padding:10px 22px;border-radius:8px;text-decoration:none">Cancel</a></p>',
        'Open a new unit?',
        array( 'response' => 200 )
    );
}

function mmmd_handle_download() {
	if ( empty( $_GET['mmmd'] ) || empty( $_GET['sig'] ) ) {
		return;
	}
	nocache_headers();

	$data = mmmd_parse_link( sanitize_text_field( wp_unslash( $_GET['mmmd'] ) ), sanitize_text_field( wp_unslash( $_GET['sig'] ) ) );
	if ( is_wp_error( $data ) ) {
		mmmd_stop( $data->get_error_message() );
	}

	if ( ! is_user_logged_in() ) {
		mmmd_stop( 'Please <a href="' . esc_url( wc_get_page_permalink( 'myaccount' ) ) . '">log in</a> to download subscriber resources.' );
	}

	$user_id = get_current_user_id();
	if ( $user_id !== $data['user_id'] ) {
		mmmd_stop( 'This download link only works for the subscriber who opened it. If you are a subscriber, log in and use the button on the product page.' );
	}

	$product_id = $data['product_id'];
	if ( ! mmmd_user_can_download( $user_id, $product_id ) ) {
		mmmd_stop( 'Your subscription does not include this resource right now.' );
	}

	$product = wc_get_product( $product_id );
	if ( ! $product ) {
		mmmd_stop( 'This resource could not be found.' );
	}
	$item = mmmd_find_item( $product, $data['download_id'] );
	if ( ! $item ) {
		mmmd_stop( 'This file is no longer available. Go back to the product page for the current files.' );
	}

	// Daily limit. Downloading the same file again on the same day does not use another download.
	$key   = $product_id . ':' . $item['key'];
	$files = mmmd_today_files( $user_id );
	$cap   = (int) mmmd_get( 'daily_cap' );
	if ( $cap > 0 && ! user_can( $user_id, 'manage_woocommerce' ) && ! in_array( $key, $files, true ) && count( $files ) >= $cap ) {
		mmmd_stop( 'You have reached today\'s limit of ' . $cap . ' subscriber downloads. Your downloads reset at midnight. Thanks for understanding!' );
	}

	// Free trial: a small number of different files until the trial ends.
	if ( function_exists( 'mmmd_trial_left' ) ) {
		$tl = mmmd_trial_left( $user_id );
		if ( null !== $tl && $tl['left'] <= 0 && ! in_array( $key, $tl['files'], true ) ) {
			if ( ! empty( $tl['next'] ) ) {
				mmmd_stop( 'That\'s all your free trial downloads for today. More open up ' . wp_date( 'l \a\t g:i A', $tl['next'] ) . ' (1 on day 1, 2 more on day 2 and the last 2 on day 3). Teacher Tools stay open the whole time.' );
			}
			mmmd_stop( 'You\'ve used all ' . (int) $tl['cap'] . ' free trial downloads. Your full subscription starts when the trial ends, and then everything for your grade opens up. Teacher Tools stay open the whole time.' );
		}
		// Trial: a firm cap. Nothing priced over the cap can be downloaded during a trial (Nov 12 2026, was $6 with one item over).
		// Full year resources still count per unit (price / 10). To change the cap, change $mmmd_trial_cap.
		$mmmd_trial_cap = 12;
		$mmmd_trial_prem = function ( $pid ) use ( $mmmd_trial_cap ) {
			$p = function_exists( 'wc_get_product' ) ? wc_get_product( $pid ) : null;
			if ( ! $p ) {
				return false;
			}
			$price = (float) $p->get_price();
			if ( get_post_meta( $pid, '_mmmd_full_year', true ) ) {
				$price = $price / 10;
			}
			return $price > $mmmd_trial_cap;
		};
		if ( null !== $tl && ! in_array( $key, (array) $tl['files'], true ) && $mmmd_trial_prem( (int) $product_id ) ) {
		    mmmd_stop( 'Your free trial includes resources up to $' . $mmmd_trial_cap . '. This one opens when your full subscription starts after the trial. Teacher Tools stay open the whole time.' );
		}
	}

	// 30 day file limit for monthly plans.
	$mcap = (int) mmmd_get( 'monthly_cap' );
	if ( $mcap > 0 && mmmd_unit_limit_for( $user_id ) > 0 ) {
		$mfiles = mmmd_month_files( $user_id );
		if ( ! in_array( $key, $mfiles, true ) && count( $mfiles ) >= $mcap ) {
			mmmd_stop( 'You have downloaded ' . $mcap . ' different files in the last 30 days, which is the monthly plan limit. More open up as the 30 days roll forward, and the annual plan has no monthly limit.' );
		}
	}

	// Unit limit for monthly plans: a set number of new units every 30 days. Units already opened stay open.
	$acc = mmmd_item_access( $user_id, $product_id, $item );
	if ( 'annual' === $acc['state'] ) {
		mmmd_stop( 'Full year files come with the annual plan. On the monthly plan, you get resources unit by unit.' );
	}
	if ( 'locked' === $acc['state'] ) {
		if ( function_exists( 'mmmd_trial_left' ) && null !== mmmd_trial_left( $user_id ) ) {
			mmmd_stop( 'Your free trial includes one unit, and you\'ve already opened yours. Everything for your grade opens when your trial ends. Teacher Tools stay open the whole time.' );
		}
		$mmmd_named = mmmd_recent_units_text( $user_id );
		$mmmd_lead  = '' !== $mmmd_named ? $mmmd_named . ', which uses your ' . (int) mmmd_get( 'monthly_units' ) . ' units for now.' : 'You have opened your ' . (int) mmmd_get( 'monthly_units' ) . ' units for now.';
		mmmd_stop( esc_html( $mmmd_lead ) . ' Your next unit opens on ' . esc_html( date_i18n( 'F j', $acc['next'] ) ) . '. Units you already opened stay open, and annual subscribers get every unit right away. ' . mmmd_unit_mixup_html( $user_id, mmmd_unit_key_label( $acc['key'] ) ) );
	}

    // Nov 12 2026: ask before a download opens a NEW unit (see mmmd_confirm_unit). Units already open,
    // annual plans, ELA Essentials and admins have no unit limit or are already open, so they never see it.
    if ( 'ok' === $acc['state'] && '' !== $acc['key'] && empty( $_GET['mmmd_ok'] ) ) {
        $mmmd_limit = mmmd_unit_limit_for( $user_id );
        if ( $mmmd_limit > 0 && ! array_key_exists( $acc['key'], mmmd_units_opened( $user_id ) ) ) {
            mmmd_confirm_unit( $acc['key'], $mmmd_limit, function_exists( 'mmmd_trial_left' ) && null !== mmmd_trial_left( $user_id ) );
        }
    }

	global $wpdb;
	$wpdb->insert(
		mmmd_table(),
		array(
			'user_id'     => $user_id,
			'product_id'  => $product_id,
			'download_id' => substr( $item['key'], 0, 191 ),
			'file_name'   => substr( (string) $item['name'], 0, 255 ),
			'ip'          => class_exists( 'WC_Geolocation' ) ? WC_Geolocation::get_ip_address() : '',
			'created_at'  => current_time( 'mysql' ),
			'unit_key'    => $acc['key'],
		),
		array( '%d', '%d', '%s', '%s', '%s', '%s', '%s' )
	);
	if ( function_exists( 'mmmd_ip_check' ) ) {
		mmmd_ip_check( $user_id );
	}

	if ( 'woo' === $item['type'] ) {
		$downloads = $product->get_downloads();
		WC_Download_Handler::download( $downloads[ $item['download_id'] ]->get_file(), $product_id );
		exit;
	}
	mmmd_stream_google( $item );
}

/* -------------------------------------------------------------------------
 * Product page: member buttons or membership box
 * ---------------------------------------------------------------------- */

/**
 * Show the box once per page. Classic themes use the summary hook; Elementor
 * product templates skip it, so the add to cart hooks are used as well.
 */
function mmmd_print_box_once() {
	static $done = false;
	if ( $done || ! is_product() ) {
		return;
	}
	$done = true;
	echo mmmd_render_product_box( get_the_ID() ); // phpcs:ignore
}
add_action( 'woocommerce_single_product_summary', 'mmmd_print_box_once', 35 );
add_action( 'woocommerce_simple_add_to_cart', 'mmmd_print_box_once', 1 );
add_action( 'woocommerce_variable_add_to_cart', 'mmmd_print_box_once', 1 );
add_action( 'woocommerce_grouped_add_to_cart', 'mmmd_print_box_once', 1 );
add_action( 'woocommerce_external_add_to_cart', 'mmmd_print_box_once', 1 );

add_shortcode( 'member_downloads', function ( $atts ) {
	$atts = shortcode_atts( array( 'id' => get_the_ID() ), $atts );
	return mmmd_render_product_box( (int) $atts['id'] );
} );

function mmmd_styles() {
	static $done = false;
	if ( $done ) {
		return '';
	}
	$done = true;
	return '<style>
	.mmmd-box{border:2px solid #e3e3e3;border-radius:10px;padding:16px 18px;margin:18px 0;background:#fff}
	.mmmd-box h3{margin:0 0 8px;font-size:1.15em}
	.mmmd-box p{margin:0 0 10px}
	.mmmd-file{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:8px 0;border-top:1px solid #eee}
	.mmmd-file:first-of-type{border-top:0}
	.mmmd-file span{flex:1}
	.mmmd-box .button{white-space:nowrap}
	.mmmd-note{font-size:.9em;color:#666;margin-top:8px}
	.mmmd-group{font-weight:700;margin:14px 0 2px;color:#145252}
	.mmmd-ed-label{display:block;font-weight:600;margin:4px 0 8px}
	.mmmd-ed{margin-left:6px;padding:6px 10px;border-radius:8px;border:2px solid #dfe6e6;max-width:100%}
	.mmmd-lock{font-size:.9em;color:#7a6a00;white-space:nowrap}
	.mmmd-pick{margin:8px 0 4px;padding:10px 12px;background:#f3faf9;border-radius:8px;color:#145252;font-weight:600}
	</style>';
}

/**
 * Plain wording of the download limits, built from the current settings so it is always accurate.
 */
function mmmd_limits_text() {
	$u = (int) mmmd_get( 'monthly_units' );
	$d = (int) mmmd_get( 'daily_cap' );
	$parts = array();
	if ( $u > 0 ) {
		$mc      = (int) mmmd_get( 'monthly_cap' );
		$parts[] = 'Monthly subscribers can open ' . $u . ' new ' . ( 1 === $u ? 'unit' : 'units' ) . ' every 30 days' . ( $mc > 0 ? ' and download up to ' . $mc . ' files in any 30 days' : '' ) . '. Units you open stay open while you are a subscriber. Annual subscribers get full access to the entire catalog for their grade right away.';
	}
	if ( $d > 0 ) {
		$parts[] = 'All subscribers can download up to ' . $d . ' files a day.';
	}
	return implode( ' ', $parts );
}

function mmmd_render_product_box( $product_id ) {
	$resource = mmmd_resource_config( $product_id );
	if ( ! $resource ) {
		return '';
	}
	$product = wc_get_product( $product_id );
	if ( ! $product ) {
		return '';
	}
	$user_id = get_current_user_id();

	if ( $user_id && mmmd_user_can_download( $user_id, $product_id ) ) {
		$r = mmmd_product_items( $product );
		if ( empty( $r['items'] ) && ! $r['failed'] ) {
			return '';
		}
		$ustat = mmmd_unit_status( $user_id, $product_id );
		if ( $ustat['limited'] && ! $ustat['open'] ) {
			return mmmd_styles() . '<div class="mmmd-box mmmd-member"><h3>' . esc_html( mmmd_get( 'member_heading' ) ) . '</h3>'
				. '<p>' . esc_html( ( '' !== ( $mmmd_named = mmmd_recent_units_text( $user_id ) ) ? $mmmd_named . ', which uses your ' . (int) mmmd_get( 'monthly_units' ) . ' units for now.' : 'You have opened your ' . (int) mmmd_get( 'monthly_units' ) . ' units for now.' ) ) . ' ' . esc_html( mmmd_unit_label( $product_id ) ) . ' can be opened on ' . esc_html( date_i18n( 'F j', $ustat['next'] ) ) . '.</p>'
				. '<p class="mmmd-note">' . mmmd_unit_mixup_html( $user_id, mmmd_unit_key_label( mmmd_unit_key( $product_id ) ) ) . '</p>'
				. '<p class="mmmd-note">Units you already opened stay open. Annual subscribers get every unit right away.</p></div>';
		}
		$cap   = (int) mmmd_get( 'daily_cap' );
		$used  = mmmd_used_today( $user_id );
		$html  = mmmd_styles() . '<div class="mmmd-box mmmd-member"><h3>' . esc_html( mmmd_get( 'member_heading' ) ) . '</h3>';
		// Edition picker: teachers choose their edition once and only see those files.
		$present = array();
		foreach ( $r['items'] as $it ) {
			foreach ( $it['eds'] as $c ) {
				$present[ $c ] = true;
			}
		}
		$picker = count( $present ) > 1;
		if ( $picker ) {
			$html .= '<label class="mmmd-ed-label">Which edition do you teach? <select class="mmmd-ed"><option value="">Choose your edition</option><option value="all">Show all editions</option>';
			foreach ( mmmd_edition_list() as $c => $e ) {
				if ( isset( $present[ $c ] ) ) {
					$html .= '<option value="' . esc_attr( $c ) . '">' . esc_html( $e ) . '</option>';
				}
			}
			$html .= '</select></label><p class="mmmd-pick">Pick your edition above to see your files.</p><div class="mmmd-files-wrap" style="display:none">';
		}
		$group = null;
		foreach ( $r['items'] as $it ) {
			if ( $it['group'] !== $group ) {
				if ( null !== $group ) {
					$html .= '</div>';
				}
				$group = $it['group'];
				$html .= '<div class="mmmd-ed-group" data-ed="' . esc_attr( $group ) . '">';
				if ( '' !== $group ) {
					$html .= '<p class="mmmd-group">' . esc_html( $group ) . '</p>';
				}
			}
			$acc = mmmd_item_access( $user_id, $product_id, $it );
			if ( 'annual' === $acc['state'] ) {
				$btn = '<em class="mmmd-lock">Included with the annual plan</em>';
			} elseif ( 'locked' === $acc['state'] ) {
				$btn = '<em class="mmmd-lock">Opens ' . esc_html( date_i18n( 'F j', $acc['next'] ) ) . '</em>';
			} else {
				$btn = '<a class="button" rel="nofollow" href="' . esc_url( mmmd_make_link( $user_id, $product_id, $it['key'] ) ) . '">' . esc_html( mmmd_get( 'member_button' ) ) . '</a>';
			}
			$html .= '<div class="mmmd-file" data-eds="' . esc_attr( implode( ' ', $it['eds'] ) ) . '"><span>' . esc_html( $it['label'] ) . '</span>' . $btn . '</div>';
		}
		if ( null !== $group ) {
			$html .= '</div>';
		}
		if ( $picker ) {
			$html .= '</div>';
		}
		if ( $picker ) {
			$html .= '<script>(function(){
function apply(v){
 try{localStorage.setItem("mmmd_ed",v);}catch(e){}
 document.querySelectorAll(".mmmd-ed").forEach(function(s){s.value=v;});
 document.querySelectorAll(".mmmd-files-wrap").forEach(function(w){w.style.display=v?"":"none";});
 document.querySelectorAll(".mmmd-pick").forEach(function(p){p.style.display=v?"none":"";});
 var sel=(v==="all")?"":v;
 document.querySelectorAll(".mmmd-ed-group").forEach(function(g){
  var any=false;
  g.querySelectorAll(".mmmd-file").forEach(function(f){
   var e=(f.getAttribute("data-eds")||"").split(" ").filter(Boolean);
   var show=!sel||!e.length||e.indexOf(sel)>-1; f.style.setProperty("display",show?"":"none","important"); if(show)any=true;});
  g.style.setProperty("display",any?"":"none","important");});
}
document.addEventListener("change",function(ev){if(ev.target&&ev.target.classList&&ev.target.classList.contains("mmmd-ed"))apply(ev.target.value);});
var v="";try{v=localStorage.getItem("mmmd_ed")||"";}catch(e){}
var ok=false;document.querySelectorAll(".mmmd-ed option").forEach(function(o){if(o.value===v)ok=true;});
if(ok)apply(v);
})();</script>';
		}
		if ( $r['failed'] ) {
			$html .= '<p class="mmmd-note">Some files are still loading. Please refresh this page in a minute.</p>';
		}
		$html .= '<p class="mmmd-note mmmd-license">Single teacher license. Please don\'t share these files.</p>';
		if ( $ustat['limited'] && '' !== mmmd_unit_key( $product_id ) ) {
			$opened = mmmd_units_opened( $user_id );
			if ( isset( $opened[ mmmd_unit_key( $product_id ) ] ) ) {
				$html .= '<p class="mmmd-note">' . esc_html( mmmd_unit_label( $product_id ) ) . ' is open for you, and it stays open while you are a subscriber.</p>';
			} else {
				$html .= '<p class="mmmd-note">Your first download here opens ' . esc_html( mmmd_unit_label( $product_id ) ) . '. You can open ' . esc_html( $ustat['left'] ) . ' more ' . ( 1 === $ustat['left'] ? 'unit' : 'units' ) . ' right now.</p>';
			}
		}
		if ( function_exists( 'mmmd_trial_left' ) && null !== ( $tl = mmmd_trial_left( $user_id ) ) ) { // phpcs:ignore
			$html .= '<p class="mmmd-note"><strong>Free trial:</strong> ' . esc_html( max( 0, $tl['left'] ) ) . ' ' . ( 1 === max( 0, $tl['left'] ) ? 'download' : 'downloads' ) . ' open right now (' . esc_html( $tl['used'] ) . ' of ' . esc_html( $tl['cap'] ) . ' used).' . ( ! empty( $tl['next'] ) ? ' More open up ' . esc_html( wp_date( 'l \a\t g:i A', $tl['next'] ) ) . '.' : '' ) . ' Everything for your grade opens when your trial ends.</p>';
		}
		if ( $cap > 0 && ! user_can( $user_id, 'manage_woocommerce' ) ) {
			$left  = max( 0, $cap - $used );
			$html .= '<p class="mmmd-note">You have ' . esc_html( $left ) . ' of ' . esc_html( $cap ) . ' subscriber downloads left today.</p>';
		} elseif ( user_can( $user_id, 'manage_woocommerce' ) ) {
			$html .= '<p class="mmmd-note">Shop owner preview: you always see these buttons, and your downloads do not count toward a limit.</p>';
		}
		return $html . '</div>';
	}

	// Not unlocked for this visitor.
	$is_member = $user_id && ! empty( mmmd_user_memberships( $user_id ) );
	if ( $is_member ) {
		if ( ! empty( $resource['bm'] ) && mmmd_rule_allows( array_merge( $resource, array( 'bm' => false ) ), mmmd_user_memberships( $user_id ), mmmd_today() ) ) {
			return mmmd_styles() . '<div class="mmmd-box mmmd-not-in-plan"><p>This resource is part of <strong>Benchmark Complete</strong>, which gives you full access to the entire catalog for your grade. You can switch plans from your account page.</p></div>';
		}
		return mmmd_styles() . '<div class="mmmd-box mmmd-not-in-plan"><p>' . esc_html( mmmd_get( 'not_in_plan_text' ) ) . '</p></div>';
	}

	// Shoppers now get the "Included in the subscription" card from includes/promo.php instead.
	return '';
	$url = mmmd_get( 'membership_url' );
	// Bigger products (full year bundles and the like) are still sold on their own, so no membership box there.
	$max = (float) mmmd_get( 'offer_max_price' );
	if ( $max > 0 && (float) $product->get_price() > $max ) {
		return '';
	}
	$url = add_query_arg(
		array(
			'utm_source'   => 'woocommerce',
			'utm_medium'   => 'product_page',
			'utm_campaign' => 'membership',
			'utm_content'  => $product->get_slug(),
		),
		$url
	);
	$GLOBALS['mmmd_offer_shown'] = true;
	return mmmd_styles() . '<div class="mmmd-box mmmd-offer"><h3>' . esc_html( mmmd_get( 'box_heading' ) ) . '</h3>'
		. '<p>' . esc_html( mmmd_get( 'box_text' ) ) . '</p>'
		. ( mmmd_limits_text() ? '<p class="mmmd-note">' . esc_html( mmmd_limits_text() ) . '</p>' : '' )
		. '<a class="button alt" href="' . esc_url( $url ) . '">' . esc_html( mmmd_get( 'box_button' ) ) . '</a></div>';
}

/* -------------------------------------------------------------------------
 * Membership tracker
 * Shows members their plan, unit opens and downloads. It reads the download
 * log, so it updates the moment they download something.
 * Lives in My Account > My Membership, and at the top of [member_library].
 * Also available anywhere with [member_tracker].
 * ---------------------------------------------------------------------- */

function mmmd_unit_key_label( $key ) {
	$parts = explode( ':', (string) $key );
	if ( 2 !== count( $parts ) ) {
		return $key;
	}
	$grades = array_filter( explode( ',', $parts[0] ), 'strlen' );
	$names  = array_map( function ( $g ) {
		return 'K' === $g ? 'Kindergarten' : 'Grade ' . $g;
	}, $grades );
	return trim( implode( ' + ', $names ) . ' Unit ' . $parts[1] );
}

/**
 * Nov 16 2026: names the units a monthly subscriber opened in the last 30 days, with dates,
 * so a locked unit message says which units used up their spots. Returns '' when there are none.
 * Example: "You opened Unit 2 (October 18) and Unit 1 (October 20) in the last 30 days"
 */
function mmmd_recent_units_text( $user_id ) {
	$opened = mmmd_units_opened( $user_id );
	$window = strtotime( current_time( 'mysql' ) ) - 30 * DAY_IN_SECONDS;
	asort( $opened );
	$list = array();
	foreach ( $opened as $k => $t ) {
		if ( $t >= $window ) {
			$parts  = explode( ':', (string) $k );
			$list[] = 'Unit ' . end( $parts ) . ' (' . date_i18n( 'F j', $t ) . ')';
		}
	}
	if ( ! $list ) {
		return '';
	}
	$last = array_pop( $list );
	return 'You opened ' . ( $list ? implode( ', ', $list ) . ' and ' : '' ) . $last . ' in the last 30 days';
}

/**
 * Nov 16 2026: one sentence with an email link so a teacher who opened a unit by mistake can ask
 * Toluca to give that spot back (she does it in WooCommerce > Subscriber Downloads > Give back a unit).
 * $want_label is the unit they are trying to open, e.g. "Grade 1 Unit 3".
 */
function mmmd_unit_mixup_html( $user_id, $want_label ) {
	$u     = get_userdata( $user_id );
	$email = $u ? $u->user_email : '';
	$subj  = 'Opened a unit by mistake (trying to open ' . $want_label . ')';
	$body  = "Hi Toluca,\n\nI think I opened a unit by mistake. The unit I opened by mistake was: \n\nCould I have that spot back so I can open " . $want_label . "?\n\nMy account email: " . $email . "\n\nThank you!";
	$href  = 'mailto:toluca@markersandminions.com?subject=' . rawurlencode( $subj ) . '&body=' . rawurlencode( $body );
	return 'Opened a unit by mistake? <a href="' . esc_attr( $href ) . '">Email me</a> and I\'ll give that spot back.';
}

function mmmd_ring( $used, $cap, $label, $color ) {
	$pct = $cap > 0 ? (int) min( 100, round( 100 * $used / $cap ) ) : 0;
	return '<div class="mmmd-ring" style="--p:' . esc_attr( $pct ) . ';--c:' . esc_attr( $color ) . '"><div><b>' . esc_html( $used ) . '</b><span>of ' . esc_html( $cap ) . '</span></div></div>';
}

function mmmd_tracker_html( $user_id ) {
	if ( ! $user_id ) {
		return '<p>Please <a href="' . esc_url( wc_get_page_permalink( 'myaccount' ) ) . '">log in</a> to see your subscription.</p>';
	}
	$memberships = mmmd_user_memberships( $user_id );
	$is_owner    = user_can( $user_id, 'manage_woocommerce' );
	$css         = '<style>
	.mmmd-tracker{box-sizing:border-box;width:100%;border:1px solid #e8ecec;border-radius:18px;padding:26px 26px 22px;margin:0 0 24px;background:#fff;font-size:17px;line-height:1.5;color:#3f4a4b}
	.mmmd-tracker *{box-sizing:border-box}
	.mmmd-tracker h3{margin:0;font-size:1.45em;color:#1f2a2a}
	.mmmd-tracker h4{margin:0 0 4px;font-size:1.05em;color:#1f2a2a}
	.mmmd-tracker p{margin:0 0 6px}
	.mmmd-thead{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px 16px;margin:0 0 20px}
	.mmmd-pills{display:flex;flex-wrap:wrap;gap:8px}
	.mmmd-pill{display:inline-block;background:#eaf7f7;color:#1d6f6f;font-weight:700;font-size:.85em;padding:6px 14px;border-radius:999px}
	.mmmd-pill.pink{background:#fdeff3;color:#c2557a}
	.mmmd-stats{display:grid;gap:16px;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));margin:0 0 6px}
	.mmmd-stat{display:flex;align-items:center;gap:18px;background:#f8fbfb;border-radius:16px;padding:18px}
	.mmmd-stat p{color:#5b6b6b;font-size:.92em}
	.mmmd-ring{flex:0 0 92px;width:92px;height:92px;border-radius:50%;background:conic-gradient(var(--c) calc(var(--p)*1%),#e6eeee 0);display:flex;align-items:center;justify-content:center}
	.mmmd-ring>div{width:72px;height:72px;border-radius:50%;background:#fff;display:flex;flex-direction:column;align-items:center;justify-content:center;line-height:1.05}
	.mmmd-ring b{font-size:1.5em;color:#1f2a2a}
	.mmmd-ring span{font-size:.75em;color:#7a8a8a}
	.mmmd-badge{flex:0 0 92px;width:92px;height:92px;border-radius:50%;background:#eaf7f7;color:#2f8f94;display:flex;align-items:center;justify-content:center}
	.mmmd-badge svg{width:44px;height:44px}
	.mmmd-chips{display:flex;flex-wrap:wrap;gap:6px;margin:8px 0 0}
	.mmmd-chip{background:#fff;border:1px solid #d9e6e4;border-radius:999px;padding:3px 10px;font-size:.8em;color:#1d6f6f;font-weight:600}
	.mmmd-recent{margin:18px 0 0;border-top:1px solid #eef2f2;padding-top:16px}
	.mmmd-recent ul{list-style:none;margin:8px 0 0;padding:0;display:grid;gap:6px}
	.mmmd-recent li{display:flex;flex-wrap:wrap;align-items:center;gap:6px 10px;background:#f8fbfb;border-radius:10px;padding:8px 12px}
	.mmmd-recent li a{font-weight:600;word-break:break-word}
	.mmmd-muted{color:#7a8a8a;font-size:.88em}
	.mmmd-meter{height:10px;border-radius:5px;background:#eee;overflow:hidden;margin:4px 0 8px}
	.mmmd-meter span{display:block;height:100%;background:#2a9d8f}
	@media (max-width:560px){.mmmd-tracker{padding:20px 16px;font-size:16px}.mmmd-stat{padding:14px}.mmmd-ring,.mmmd-badge{flex-basis:76px;width:76px;height:76px}.mmmd-ring>div{width:60px;height:60px}}
	</style>';

	if ( empty( $memberships ) && ! $is_owner ) {
		$url = mmmd_get( 'membership_url' );
		return $css . '<div class="mmmd-tracker"><h3>Subscription Tracker</h3><p style="margin-top:10px">You do not have an active subscription right now.</p>'
			. ( $url ? '<p><a class="button" href="' . esc_url( $url ) . '">' . esc_html( mmmd_get( 'box_button' ) ) . '</a></p>' : '' ) . '</div>';
	}

	$html = $css . '<div class="mmmd-tracker"><div class="mmmd-thead"><h3>Subscription Tracker</h3><div class="mmmd-pills">';
	if ( $memberships ) {
		$plans = array();
		foreach ( $memberships as $m ) {
			$grade   = 'all' === $m['grade'] ? 'All grades' : ( 'K' === $m['grade'] ? 'Kindergarten' : 'Grade ' . $m['grade'] );
			$plans[] = mmmd_tier_label( isset( $m['tier'] ) ? $m['tier'] : 'complete' ) . ', ' . $grade . ', ' . ( 'annual' === $m['plan'] ? 'Annual' : 'Monthly' );
		}
		foreach ( array_values( array_unique( $plans ) ) as $i => $pl ) {
			$html .= '<span class="mmmd-pill' . ( $i % 2 ? ' pink' : '' ) . '">' . esc_html( $pl ) . '</span>';
		}
	}
	$html .= '</div></div>';
	if ( ! $memberships && $is_owner ) {
		$html .= '<p class="mmmd-muted" style="margin:0 0 16px">Shop owner preview. Limits do not apply to you, so to see the unit and daily counters, log in as a test subscriber.</p>';
	}

	$html .= '<div class="mmmd-stats">';

	// Units.
	$limit  = mmmd_unit_limit_for( $user_id );
	$opened = mmmd_units_opened( $user_id );
	$chips  = '';
	if ( $opened ) {
		asort( $opened );
		$chips = '<div class="mmmd-chips">';
		foreach ( $opened as $k => $t ) {
			$chips .= '<span class="mmmd-chip" title="Opened ' . esc_attr( date_i18n( 'F j', $t ) ) . '">' . esc_html( mmmd_unit_key_label( $k ) ) . '</span>';
		}
		$chips .= '</div>';
	}
	if ( $limit > 0 ) {
		$st   = mmmd_unit_rule( '__none__', $opened, $limit, strtotime( current_time( 'mysql' ) ) );
		$used = $limit - $st['left'];
		$msg  = $st['left'] > 0
			? 'You can open <strong>' . esc_html( $st['left'] ) . ' more ' . ( 1 === $st['left'] ? 'unit' : 'units' ) . '</strong> right now.' . ( $st['next'] ? ' Another opens up on ' . esc_html( date_i18n( 'F j', $st['next'] ) ) . '.' : '' )
			: 'Your next unit opens on <strong>' . esc_html( date_i18n( 'F j', $st['next'] ) ) . '</strong>.';
		$html .= '<div class="mmmd-stat">' . mmmd_ring( $used, $limit, 'units', '#2f8f94' ) . '<div><h4>Units opened (last 30 days)</h4><p>' . $msg . ' Opened units stay open.</p>' . $chips . '</div></div>';
	} elseif ( $memberships ) {
		$html .= '<div class="mmmd-stat"><div class="mmmd-badge"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg></div><div><h4>Every unit is open</h4><p>All the units in your grade are ready for you, all year.</p>' . $chips . '</div></div>';
	}

	// 30 day files (monthly plans).
	$mcap = (int) mmmd_get( 'monthly_cap' );
	if ( $mcap > 0 && $limit > 0 ) {
		$mused = count( mmmd_month_files( $user_id ) );
		$html .= '<div class="mmmd-stat">' . mmmd_ring( $mused, $mcap, 'files', '#e48aa3' ) . '<div><h4>Files this month</h4><p>Files downloaded in the last 30 days. Downloading a file again is free.</p></div></div>';
	}

	// Daily downloads.
	$cap = (int) mmmd_get( 'daily_cap' );
	if ( $cap > 0 && ! $is_owner ) {
		$used = mmmd_used_today( $user_id );
		$html .= '<div class="mmmd-stat">' . mmmd_ring( $used, $cap, 'files', '#f2b84b' ) . '<div><h4>Downloads today</h4><p>This resets at midnight, and downloading the same file again today is free.</p></div></div>';
	}
	$html .= '</div>';

	// Recent downloads.
	global $wpdb;
	$table = mmmd_table();
	$rows  = $wpdb->get_results( $wpdb->prepare( "SELECT product_id, file_name, created_at FROM $table WHERE user_id = %d ORDER BY id DESC LIMIT 10", $user_id ) ); // phpcs:ignore
	if ( $rows ) {
		$html .= '<div class="mmmd-recent"><h4>Your recent downloads</h4><ul>';
		foreach ( $rows as $r ) {
			$html .= '<li><a href="' . esc_url( get_permalink( $r->product_id ) ) . '">' . esc_html( $r->file_name ) . '</a> <span class="mmmd-muted">' . esc_html( date_i18n( 'M j, g:i a', strtotime( $r->created_at ) ) ) . '</span></li>';
		}
		$html .= '</ul></div>';
	}
	return $html . '</div>';
}

// The two big tiles (Subscriber Library and Weekly Planner) for subscribers.
function mmmd_big_tiles_html() {
	$lib = get_page_by_path( 'member-library' );
	if ( ! $lib ) {
		return '';
	}
	$planner = function_exists( 'mmmd_tools_page_url' ) ? mmmd_tools_page_url() : '';
	if ( ! $planner && function_exists( 'mmmd_planner_page_url' ) ) {
		$planner = mmmd_planner_page_url();
	}
	ob_start();
	?>
	<style>
	.mm-big-tiles{width:100%;flex:0 0 100%;box-sizing:border-box;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:20px;margin:24px 0 28px}
	.mm-big-tile{position:relative;display:flex;align-items:center;gap:18px;background:#fff;border:1px solid #e8ecec;border-radius:14px;padding:26px 24px;text-decoration:none!important;transition:border-color .2s,box-shadow .2s,transform .2s}
	.mm-big-tile:hover{border-color:#2f8f94;box-shadow:0 8px 22px rgba(47,143,148,.12);transform:translateY(-2px)}
	.mm-big-tile .ic{flex:0 0 64px;width:64px;height:64px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:#eaf7f7;color:#2f8f94}
	.mm-big-tile.pink .ic{background:#fdeff3;color:#e48aa3}
	.mm-big-tile .ic svg{width:32px;height:32px}
	.mm-big-tile b{display:block;font-family:Outfit,sans-serif;font-size:19px;font-weight:600;color:#3f4a4b;margin:0 0 4px}
	.mm-big-tile .d{display:block;font-family:Outfit,sans-serif;font-size:15px;color:#6b7b7b;line-height:1.4}
	.mm-big-tiles.hello .mm-big-tile{animation:mmwig 1.1s ease .5s 2;border-color:#2f8f94;box-shadow:0 0 0 4px rgba(47,143,148,.15)}
	.mm-big-tiles.hello .mm-big-tile.pink{animation-delay:.75s;border-color:#e48aa3;box-shadow:0 0 0 4px rgba(228,138,163,.18)}
	@keyframes mmwig{0%,100%{transform:rotate(0)}15%{transform:rotate(-2deg) scale(1.02)}30%{transform:rotate(2deg) scale(1.02)}45%{transform:rotate(-1.5deg)}60%{transform:rotate(1deg)}75%{transform:rotate(0)}}
	.mm-spark{position:absolute;pointer-events:none;font-size:22px;opacity:0;animation:mmspark 1.4s ease-out forwards}
	@keyframes mmspark{0%{opacity:0;transform:translate(0,0) scale(.3) rotate(0)}25%{opacity:1}100%{opacity:0;transform:translate(var(--dx),var(--dy)) scale(1.2) rotate(40deg)}}
	@media (max-width:640px){.mm-big-tiles{grid-template-columns:1fr}}
	@media (prefers-reduced-motion:reduce){.mm-big-tiles.hello .mm-big-tile{animation:none}.mm-spark{display:none}}
	</style>
	<div class="mm-big-tiles">
		<a class="mm-big-tile" href="<?php echo esc_url( get_permalink( $lib ) ); ?>">
			<span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg></span>
			<span><b>Subscriber Library</b><span class="d">Every resource for your grade, unit by unit.</span></span>
		</a>
		<?php if ( $planner ) : ?>
		<a class="mm-big-tile pink" href="<?php echo esc_url( $planner ); ?>">
			<span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg></span>
			<span><b>Teacher Tools</b><span class="d">Weekly Planner, Center Builder and more, ready to use.</span></span>
		</a>
		<?php endif; ?>
	</div>
	<?php
	if ( function_exists( 'mmmd_rewards_banner_html' ) && get_current_user_id() ) {
		echo mmmd_rewards_banner_html( get_current_user_id() ); // phpcs:ignore
	}
	return ob_get_clean();
}

add_shortcode( 'member_tracker', function () {
	return mmmd_tracker_html( get_current_user_id() );
} );

// My Account > My Membership tab.
add_action( 'init', function () {
	add_rewrite_endpoint( 'my-membership', EP_ROOT | EP_PAGES );
	if ( get_option( 'mmmd_rewrite_version' ) !== MMMD_VERSION ) {
		flush_rewrite_rules( false );
		update_option( 'mmmd_rewrite_version', MMMD_VERSION );
	}
} );

add_filter( 'woocommerce_get_query_vars', function ( $vars ) {
	$vars['my-membership'] = 'my-membership';
	return $vars;
} );

add_filter( 'woocommerce_account_menu_items', function ( $items ) {
	$new = array();
	foreach ( $items as $key => $label ) {
		$new[ $key ] = $label;
		if ( 'dashboard' === $key ) {
			$new['my-membership'] = 'Subscription Tracker';
		}
	}
	if ( ! isset( $new['my-membership'] ) ) {
		$new['my-membership'] = 'Subscription Tracker';
	}
	return $new;
} );

add_filter( 'woocommerce_endpoint_my-membership_title', function () {
	return 'Subscription Tracker';
} );

add_action( 'woocommerce_account_my-membership_endpoint', function () {
	echo mmmd_tracker_html( get_current_user_id() ); // phpcs:ignore
	echo mmmd_big_tiles_html(); // phpcs:ignore
} );

// Dashboard: the two big tiles under her four account tiles, then the tracker. ?welcome=1 (from the thank you page) makes the tiles wiggle and sparkle.
add_action( 'woocommerce_account_dashboard', function () {
	$uid = get_current_user_id();
	if ( ! $uid || ( empty( mmmd_user_memberships( $uid ) ) && ! user_can( $uid, 'manage_woocommerce' ) ) ) {
		return;
	}
	$hello = isset( $_GET['welcome'] ); // phpcs:ignore
	echo mmmd_big_tiles_html(); // phpcs:ignore
	echo '<div class="mmmd-dash" style="margin:0 0 24px;width:100%;flex:0 0 100%">' . mmmd_tracker_html( $uid ) . '</div>'; // phpcs:ignore
	?>
	<script>
	(function(){
		var t=document.querySelector('.mm-big-tiles'),cards=document.querySelector('.mm-acct-cards'),dash=document.querySelector('.mmmd-dash');
		if(!t)return;
		if(cards&&cards.parentElement){cards.parentElement.insertBefore(t,cards.nextSibling);}
		if(dash){t.parentElement.insertBefore(dash,t.nextSibling);}
		<?php if ( $hello ) : ?>
		if(window.matchMedia&&matchMedia('(prefers-reduced-motion: reduce)').matches)return;
		setTimeout(function(){
			var hb=0;[].forEach.call(document.querySelectorAll('body *'),function(el){var cs=getComputedStyle(el);if((cs.position==='fixed'||cs.position==='sticky')&&el.offsetHeight<300){var r=el.getBoundingClientRect();if(r.top<=5&&r.bottom>hb&&r.width>innerWidth*.6)hb=r.bottom;}});var y=t.getBoundingClientRect().top+window.pageYOffset-hb-24;window.scrollTo({top:y,behavior:'smooth'});
			t.classList.add('hello');
			[].forEach.call(t.querySelectorAll('.mm-big-tile'),function(tile,ti){
				var em=['✨','⭐','✨','💖','✨','⭐','✨','✨'];
				for(var i=0;i<8;i++){(function(i){setTimeout(function(){
					var s=document.createElement('span');s.className='mm-spark';s.textContent=em[(i+ti)%em.length];
					var ang=(i/8)*Math.PI*2;s.style.left=(50+Math.cos(ang)*38)+'%';s.style.top=(50+Math.sin(ang)*30)+'%';
					s.style.setProperty('--dx',Math.round(Math.cos(ang)*40)+'px');s.style.setProperty('--dy',Math.round(Math.sin(ang)*30)+'px');
					tile.appendChild(s);setTimeout(function(){s.remove()},1600);
				},600+ti*250+i*90)})(i);}
			});
			setTimeout(function(){t.classList.remove('hello')},4200);
		},400);
		<?php endif; ?>
	})();
	</script>
	<?php
}, 1 );

// Member downloads also show on the Downloads page, under the purchased files.
add_action( 'woocommerce_before_account_downloads', function () {
	$uid = get_current_user_id();
	if ( $uid && ( ! empty( mmmd_user_memberships( $uid ) ) || user_can( $uid, 'manage_woocommerce' ) ) ) {
		echo mmmd_tracker_html( $uid ); // phpcs:ignore
	}
} );

/* -------------------------------------------------------------------------
 * Member library shortcode: [member_library]
 * Lists every resource the logged in member can download, newest first.
 * ---------------------------------------------------------------------- */

add_shortcode( 'member_library', function () {
	if ( ! is_user_logged_in() ) {
		return '<p>Please <a href="' . esc_url( wc_get_page_permalink( 'myaccount' ) ) . '">log in</a> to see your subscriber library.</p>';
	}
	$user_id = get_current_user_id();
	$top     = mmmd_tracker_html( $user_id );
	$ids     = get_posts(
		array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'meta_key'       => '_mmmd_role', // phpcs:ignore
			'meta_value'     => 'resource', // phpcs:ignore
		)
	);
	$units  = array();
	$others = array();
	foreach ( $ids as $id ) {
		if ( ! mmmd_user_can_download( $user_id, $id ) ) {
			continue;
		}
		$u = (string) get_post_meta( $id, '_mmmd_unit', true );
		if ( '' !== $u && 'yes' !== get_post_meta( $id, '_mmmd_evergreen', true ) ) {
			$units[ (int) $u ][] = $id;
		} else {
			$others[] = $id;
		}
	}
	if ( ! $units && ! $others ) {
		return $top . '<p>Your subscriber resources will show up here soon.</p>';
	}
	ksort( $units );
	$opened = mmmd_units_opened( $user_id );
	$limit  = mmmd_unit_limit_for( $user_id );
	$by_title = function ( $a, $b ) {
		return strnatcasecmp( get_the_title( $a ), get_the_title( $b ) );
	};
	$css = '<style>
	.mmmd-lib-search{width:100%;padding:12px 14px;border:2px solid #e3e8e8;border-radius:10px;font-size:1rem;margin:0 0 18px}
	.mmmd-unit{border:2px solid #eef1f1;border-radius:14px;margin:0 0 14px;background:#fff}
	.mmmd-unit summary{cursor:pointer;padding:14px 18px;font-weight:700;font-size:1.1rem;display:flex;justify-content:space-between;align-items:center;gap:10px}
	.mmmd-pill{font-size:.78rem;font-weight:700;padding:4px 10px;border-radius:999px;white-space:nowrap}
	.mmmd-pill.open{background:#e3f4ef;color:#145252}
	.mmmd-pill.new{background:#fdecef;color:#9b2c45}
	.mmmd-unit ul{margin:0;padding:0 18px 14px 36px}
	.mmmd-unit li{margin:5px 0}
	</style>';
	$top  .= mmmd_planner_page_url() ? '<p><a class="button" href="' . esc_url( mmmd_planner_page_url() ) . '">Plan my week with these resources</a></p>' : '';
	$html  = $top . $css . '<input class="mmmd-lib-search" type="search" placeholder="Search your library (for example: spelling, Unit 4, slides)" oninput="var q=this.value.toLowerCase();document.querySelectorAll(\'.mmmd-unit li\').forEach(function(li){li.style.display=li.textContent.toLowerCase().indexOf(q)>-1?\'\':\'none\';});document.querySelectorAll(\'.mmmd-unit\').forEach(function(d){if(q){d.open=true;}});">';
	foreach ( $units as $u => $list ) {
		usort( $list, $by_title );
		$key  = mmmd_unit_key( $list[0] );
		$pill = '';
		if ( $limit > 0 ) {
			$pill = isset( $opened[ $key ] ) ? '<span class="mmmd-pill open">Open</span>' : '<span class="mmmd-pill new">Not opened yet</span>';
		}
		$html .= '<details class="mmmd-unit"><summary><span>Unit ' . esc_html( $u ) . ' <span style="font-weight:400;color:#666">(' . count( $list ) . ')</span></span>' . $pill . '</summary><ul>';
		foreach ( $list as $id ) {
			$html .= '<li><a href="' . esc_url( get_permalink( $id ) ) . '">' . esc_html( get_the_title( $id ) ) . '</a></li>';
		}
		$html .= '</ul></details>';
	}
	if ( $others ) {
		usort( $others, $by_title );
		$html .= '<details class="mmmd-unit"' . ( $units ? '' : ' open' ) . '><summary><span>More resources <span style="font-weight:400;color:#666">(' . count( $others ) . ')</span></span>' . ( $limit > 0 ? '<span class="mmmd-pill open">No unit limit</span>' : '' ) . '</summary><ul>';
		foreach ( $others as $id ) {
			$html .= '<li><a href="' . esc_url( get_permalink( $id ) ) . '">' . esc_html( get_the_title( $id ) ) . '</a></li>';
		}
		$html .= '</ul></details>';
	}
	return $html;
} );

/* -------------------------------------------------------------------------
 * Simple checkout for digital orders: no address, phone, company or order notes.
 * Only when nothing in the cart ships.
 * ---------------------------------------------------------------------- */

function mmmd_cart_is_digital() {
	return function_exists( 'WC' ) && WC()->cart && ! WC()->cart->needs_shipping();
}

add_filter( 'woocommerce_checkout_fields', function ( $fields ) {
	if ( ! mmmd_cart_is_digital() ) {
		return $fields;
	}
	foreach ( array( 'billing_company', 'billing_address_1', 'billing_address_2', 'billing_city', 'billing_state', 'billing_postcode', 'billing_phone' ) as $f ) {
		unset( $fields['billing'][ $f ] );
	}
	unset( $fields['order']['order_comments'] );
	return $fields;
}, 99 );

add_filter( 'woocommerce_enable_order_notes_field', function ( $on ) {
	return mmmd_cart_is_digital() ? false : $on;
}, 99 );

/* -------------------------------------------------------------------------
 * Welcome page after joining (order received page for membership orders).
 * ---------------------------------------------------------------------- */

function mmmd_order_membership( $order ) {
	if ( ! $order ) {
		return null;
	}
	foreach ( $order->get_items() as $item ) {
		$cfg = mmmd_membership_config( $item->get_product_id() );
		if ( $cfg ) {
			return $cfg;
		}
	}
	return null;
}

// License line in the order emails for subscription orders.
add_action( 'woocommerce_email_after_order_table', function ( $order, $sent_to_admin, $plain_text ) {
	if ( $sent_to_admin || ! mmmd_order_membership( $order ) ) {
		return;
	}
	$line = 'Your subscription includes a single teacher license. Please don\'t share the files or your login.';
	echo $plain_text ? "\n" . $line . "\n" : '<p style="margin:16px 0">' . esc_html( $line ) . '</p>'; // phpcs:ignore
}, 10, 3 );

// Subscription orders have nothing to ship, so mark them completed instead of leaving them on "processing".
add_filter( 'woocommerce_payment_complete_order_status', function ( $status, $order_id, $order = null ) {
	$order = $order ? $order : wc_get_order( $order_id );
	if ( ! $order ) {
		return $status;
	}
	foreach ( $order->get_items() as $item ) {
		if ( ! mmmd_membership_config( $item->get_product_id() ) ) {
			return $status;
		}
	}
	return 'completed';
}, 20, 3 );

add_filter( 'woocommerce_thankyou_order_received_text', function ( $text, $order ) {
	return mmmd_order_membership( $order ) ? '' : $text;
}, 10, 2 );

add_action( 'woocommerce_before_thankyou', function ( $order_id ) {
	$order = wc_get_order( $order_id );
	$cfg   = mmmd_order_membership( $order );
	if ( ! $cfg ) {
		return;
	}
	$grade   = 'all' === $cfg['grade'] ? 'every grade' : ( 'K' === $cfg['grade'] ? 'Kindergarten' : 'Grade ' . $cfg['grade'] );
	$lib     = get_page_by_path( 'member-library' );
	$lib_url = $lib ? get_permalink( $lib ) : wc_get_page_permalink( 'shop' );
	$acct    = wc_get_account_endpoint_url( 'my-membership' );
	$monthly = 'monthly' === $cfg['plan'] && 'complete' === ( isset( $cfg['tier'] ) ? $cfg['tier'] : 'complete' );
	$units   = (int) mmmd_get( 'monthly_units' );
	$daily   = (int) mmmd_get( 'daily_cap' );
	?>
	<style>
	.mmmd-welcome{position:relative;overflow:hidden;border-radius:22px;padding:44px 26px;margin:0 0 30px;text-align:center;color:#fff;background:linear-gradient(135deg,#1d6f6f 0%,#2a9d8f 55%,#e9799a 100%)}
	.mmmd-welcome h2{font-size:clamp(2rem,5vw,3rem);margin:0 0 8px;color:#fff;line-height:1.1}
	.mmmd-welcome p.lead{font-size:1.2rem;margin:0 auto 26px;max-width:620px;color:#f2fbfa}
	.mmmd-steps3{display:grid;gap:14px;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));max-width:900px;margin:0 auto 24px;text-align:left}
	.mmmd-steps3 div{background:rgba(255,255,255,.95);color:#1f2a2a;border-radius:16px;padding:18px}
	.mmmd-steps3 b{display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:50%;background:#1d6f6f;color:#fff;margin-right:8px}
	.mmmd-steps3 h4{margin:0 0 6px;font-size:1.05rem;display:flex;align-items:center}
	.mmmd-steps3 p{margin:0;color:#4d5a5a;font-size:.95rem}
	.mmmd-cta{display:inline-block;background:#fff;color:#1d6f6f!important;font-weight:800;font-size:1.1rem;padding:16px 30px;border-radius:12px;text-decoration:none!important;margin:6px;box-shadow:0 6px 18px rgba(0,0,0,.15)}
	.mmmd-cta.ghost{background:transparent;color:#fff!important;border:2px solid #fff;box-shadow:none}
	#mmmd-confetti{position:absolute;inset:0;pointer-events:none}
	.mmmd-welcome .inner{position:relative}
	</style>
	<div class="mmmd-welcome">
		<canvas id="mmmd-confetti"></canvas>
		<div class="inner">
			<h2>You're in! 🎉</h2>
			<p class="lead">Welcome to the <?php echo esc_html( $grade ); ?> subscription. Here's how to get started.</p>
			<div class="mmmd-steps3">
				<div><h4><b>1</b>Open your library</h4><p>Every <?php echo esc_html( $grade ); ?> resource, sorted by unit. Pick the unit you're teaching.</p></div>
				<div><h4><b>2</b>Download what you need</h4><p>Each resource page has a Subscriber Download button for every file. <?php echo $monthly ? esc_html( 'You can open ' . $units . ' units every 30 days, and opened units stay open.' ) : esc_html( 'Every unit is open for you right now.' ); ?></p></div>
				<div><h4><b>3</b>Check your tracker</h4><p>Subscription Tracker in your account shows your units and your downloads today (up to <?php echo esc_html( $daily ); ?> a day).</p></div>
			</div>
			<a class="mmmd-cta" href="<?php echo esc_url( add_query_arg( 'welcome', '1', wc_get_page_permalink( 'myaccount' ) ) ); ?>">Start exploring ✨</a>
			<p style="margin:20px 0 0;color:#f2fbfa;font-size:.95rem">Your subscription includes a single teacher license. Please don't share the files or your login.</p>
		</div>
	</div>
	<script>
	(function(){var c=document.getElementById('mmmd-confetti');if(!c||!c.getContext)return;var x=c.getContext('2d'),W,H,P=[],cols=['#ffd166','#ffffff','#f6a6b8','#9be3d4','#ffe5ec'];
	function size(){W=c.width=c.offsetWidth;H=c.height=c.offsetHeight;}size();window.addEventListener('resize',size);
	for(var i=0;i<140;i++)P.push({x:Math.random()*W,y:-Math.random()*H,r:4+Math.random()*6,c:cols[i%cols.length],s:1.5+Math.random()*2.5,a:Math.random()*6,t:Math.random()*.2-.1});
	var start=Date.now();(function f(){x.clearRect(0,0,W,H);var alive=Date.now()-start<6000;P.forEach(function(p){p.y+=p.s;p.x+=Math.sin(p.a+=.03)*.8;if(p.y>H&&alive){p.y=-10;p.x=Math.random()*W;}x.save();x.translate(p.x,p.y);x.rotate(p.a);x.fillStyle=p.c;x.fillRect(-p.r/2,-p.r/4,p.r,p.r/2);x.restore();});if(alive||P.some(function(p){return p.y<H;}))requestAnimationFrame(f);})();})();
	</script>
	<?php
}, 1 );

/* -------------------------------------------------------------------------
 * Retargeting events
 * Fires custom events for the Meta Pixel and Google tag if they are on the
 * page (installed by Meta for WooCommerce and Google for WooCommerce).
 *   ActiveMember / active_member      every page view by a paying member (use to EXCLUDE members from ads)
 *   MemberOfferView / member_offer_view  a non member saw the membership box on a product page
 * ---------------------------------------------------------------------- */

add_action( 'wp_footer', function () {
	$events = array();
	if ( is_user_logged_in() && ! empty( mmmd_user_memberships( get_current_user_id() ) ) ) {
		$events[] = array( 'ActiveMember', 'active_member' );
	}
	if ( ! empty( $GLOBALS['mmmd_offer_shown'] ) ) {
		$events[] = array( 'MemberOfferView', 'member_offer_view' );
	}
	if ( ! $events ) {
		return;
	}
	?>
	<script>
	(function(){
		var ev = <?php echo wp_json_encode( $events ); ?>;
		function send(){
			ev.forEach(function(e){
				if (typeof window.fbq === 'function') { window.fbq('trackCustom', e[0]); }
				if (typeof window.gtag === 'function') { window.gtag('event', e[1]); }
			});
		}
		if (document.readyState === 'complete') { send(); } else { window.addEventListener('load', send); }
	})();
	</script>
	<?php
}, 99 );

/* -------------------------------------------------------------------------
 * Admin page: WooCommerce > Member Downloads
 * ---------------------------------------------------------------------- */

add_action( 'admin_menu', function () {
	add_submenu_page( 'woocommerce', 'Subscriber Downloads', 'Subscriber Downloads', 'manage_woocommerce', 'mmmd', 'mmmd_admin_page' );
}, 99 );

add_action( 'admin_init', function () {
	register_setting(
		'mmmd',
		'mmmd_settings',
		array(
			'type'              => 'array',
			'sanitize_callback' => function ( $in ) {
				$d   = mmmd_defaults();
				$out = array();
				foreach ( $d as $k => $v ) {
					$val = isset( $in[ $k ] ) ? $in[ $k ] : $v;
					if ( is_int( $v ) ) {
						$out[ $k ] = max( 0, (int) $val );
					} elseif ( 'ai_key' === $k ) {
						// A blank box keeps the saved key. Type "remove" to clear it.
						$val       = trim( (string) $val );
						$old       = mmmd_get( 'ai_key' );
						$out[ $k ] = 'remove' === strtolower( $val ) ? '' : ( '' === $val ? $old : sanitize_text_field( $val ) );
					} elseif ( 'membership_url' === $k || 'thinking_space_url' === $k ) {
						$out[ $k ] = esc_url_raw( $val );
					} elseif ( 'box_text' === $k || 'not_in_plan_text' === $k ) {
						$out[ $k ] = sanitize_textarea_field( $val );
					} else {
						$out[ $k ] = sanitize_text_field( $val );
					}
				}
				if ( $out['link_hours'] < 1 ) {
					$out['link_hours'] = 1;
				}
				return $out;
			},
		)
	);
} );

function mmmd_admin_page() {
	global $wpdb;
	$table = mmmd_table();
	$s     = wp_parse_args( (array) get_option( 'mmmd_settings', array() ), mmmd_defaults() );
	$f     = function ( $key, $label, $help = '', $type = 'text' ) use ( $s ) {
		echo '<tr><th scope="row"><label for="mmmd_' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label></th><td>';
		if ( 'textarea' === $type ) {
			echo '<textarea class="large-text" rows="3" id="mmmd_' . esc_attr( $key ) . '" name="mmmd_settings[' . esc_attr( $key ) . ']">' . esc_textarea( $s[ $key ] ) . '</textarea>';
		} else {
			echo '<input class="regular-text" type="' . esc_attr( $type ) . '" id="mmmd_' . esc_attr( $key ) . '" name="mmmd_settings[' . esc_attr( $key ) . ']" value="' . esc_attr( $s[ $key ] ) . '">';
		}
		if ( $help ) {
			echo '<p class="description">' . esc_html( $help ) . '</p>';
		}
		echo '</td></tr>';
	};
	?>
	<div class="wrap">
		<h1>Subscriber Downloads</h1>
		<?php if ( ! function_exists( 'wcs_get_users_subscriptions' ) ) : ?>
			<div class="notice notice-warning"><p>WooCommerce Subscriptions is not active. Subscriber buttons only show for you (the shop owner) until it is installed and subscribers have active subscriptions.</p></div>
		<?php endif; ?>

		<form method="post" action="options.php">
			<?php settings_fields( 'mmmd' ); ?>
			<h2>Settings</h2>
			<table class="form-table">
				<?php
				$f( 'monthly_cap', 'Monthly plan file limit (per 30 days)', 'Different files a monthly subscriber can download in any 30 days. Annual subscribers only have the daily limit. 0 means no limit.', 'number' );
				$f( 'daily_cap', 'Daily download limit', 'Different files a subscriber can download per day. Downloading the same file again that day is free. 0 means no limit.', 'number' );
				$f( 'link_hours', 'Button link lasts (hours)', 'How long a download button works after the page loads.', 'number' );
				$f( 'monthly_units', 'Units monthly subscribers can open every 30 days', 'Everything in an opened unit is included, and opened units stay open while they are a subscriber. Annual subscribers get every unit right away. 0 means no unit limit.', 'number' );
				$f( 'offer_max_price', 'Only show the subscription box on products priced up to ($)', 'Products that cost more than this are still sold on their own, so they do not show the subscription box. 0 means show it on every subscriber resource.', 'number' );
				$f( 'membership_url', 'Subscription sales page link', 'Where the "See the subscription" button goes. Tracking tags are added for you.', 'url' );
				$f( 'box_heading', 'Box heading (non subscribers)' );
				$f( 'box_text', 'Box text (non subscribers)', '', 'textarea' );
				$f( 'box_button', 'Box button text (non subscribers)' );
				$f( 'member_heading', 'Box heading (subscribers)' );
				$f( 'member_button', 'Download button text (subscribers)' );
				$f( 'not_in_plan_text', 'Message when a subscriber\'s plan does not include a resource', '', 'textarea' );
				?>
			</table>
			<h2>Weekly Planner</h2>
			<p>Subscribers plan their week on the Weekly Planner page (it uses the [mmmd_planner] shortcode). The planner works without AI. The settings below switch on the optional "Plan my week" button.</p>
			<table class="form-table">
				<tr><th scope="row"><label for="mmmd_ai_key">AI key (Claude API)</label></th><td>
					<input class="regular-text" type="password" autocomplete="new-password" id="mmmd_ai_key" name="mmmd_settings[ai_key]" value="" placeholder="<?php echo mmmd_get( 'ai_key' ) ? esc_attr( 'Saved (ending ' . substr( mmmd_get( 'ai_key' ), -4 ) . ')' ) : 'Paste your key here'; ?>">
					<p class="description">From console.anthropic.com, under API Keys. Leave this blank to keep the saved key, or type remove to turn Plan my week off. Each plan costs a few cents.</p>
				</td></tr>
				<?php
				$f( 'ai_model', 'AI model', 'The Claude model the planner uses. Leave as is unless you are told to change it.' );
				$f( 'ai_monthly', 'AI plans per subscriber per month', 'Keeps your AI costs predictable. 0 means no limit.', 'number' );
				$f( 'thinking_space_url', 'The Thinking Space link', 'Shown under an AI drafted week as a next step. Leave blank to hide it.', 'url' );
				?>
			</table>
			<?php submit_button(); ?>
		</form>

		<h2>Most downloads, last 7 days</h2>
		<?php
		$since = gmdate( 'Y-m-d H:i:s', strtotime( current_time( 'mysql' ) . ' -7 days' ) );
		$top   = $wpdb->get_results( $wpdb->prepare( "SELECT user_id, COUNT(*) AS n FROM $table WHERE created_at >= %s GROUP BY user_id ORDER BY n DESC LIMIT 20", $since ) ); // phpcs:ignore
		if ( $top ) {
			echo '<table class="widefat striped" style="max-width:600px"><thead><tr><th>Subscriber</th><th>Downloads</th></tr></thead><tbody>';
			foreach ( $top as $row ) {
				$u = get_userdata( $row->user_id );
				echo '<tr><td>' . esc_html( $u ? $u->display_name . ' (' . $u->user_email . ')' : '#' . $row->user_id ) . '</td><td>' . esc_html( $row->n ) . '</td></tr>';
			}
			echo '</tbody></table>';
		} else {
			echo '<p>No downloads yet.</p>';
		}
		?>

		<h2>Latest 200 downloads</h2>
		<?php
		$rows = $wpdb->get_results( "SELECT * FROM $table ORDER BY id DESC LIMIT 200" ); // phpcs:ignore
		if ( $rows ) {
			echo '<table class="widefat striped"><thead><tr><th>When</th><th>Subscriber</th><th>Resource</th><th>File</th><th>IP</th></tr></thead><tbody>';
			foreach ( $rows as $row ) {
				$u = get_userdata( $row->user_id );
				echo '<tr><td>' . esc_html( $row->created_at ) . '</td><td>' . esc_html( $u ? $u->user_email : '#' . $row->user_id ) . '</td><td><a href="' . esc_url( get_edit_post_link( $row->product_id ) ) . '">' . esc_html( get_the_title( $row->product_id ) ) . '</a></td><td>' . esc_html( $row->file_name ) . '</td><td>' . esc_html( $row->ip ) . '</td></tr>';
			}
			echo '</tbody></table>';
		} else {
			echo '<p>No downloads yet.</p>';
		}
		?>
	</div>
	<?php
}

// Softer, modern shop notices (cart, checkout, account) instead of the grey boxes.
add_action( 'wp_head', function () {
	if ( ! function_exists( 'is_woocommerce' ) ) {
		return;
	}
	?>
<style id="mmmd-notices">
.woocommerce-message,.woocommerce-info,.woocommerce-error,.wc-block-components-notice-banner{background:#fff!important;border:0!important;border-left:4px solid #1d6f6f!important;border-radius:12px!important;box-shadow:0 4px 18px rgba(20,82,82,.08)!important;padding:14px 18px 14px 48px!important;color:#1f2a2a!important;font-size:.98rem!important;outline:0!important;margin:0 0 18px!important;list-style:none!important}
.woocommerce-info{border-left-color:#f2a7b3!important}
.woocommerce-error{border-left-color:#d9534f!important;background:#fff7f7!important}
.woocommerce-message:before,.woocommerce-info:before,.woocommerce-error:before{left:18px!important;top:50%!important;transform:translateY(-50%)!important}
.woocommerce-message:before{color:#1d6f6f!important}
.woocommerce-info:before{color:#e58a9a!important}
.woocommerce-message a:not(.button),.woocommerce-info a:not(.button){color:#1d6f6f!important;font-weight:600;text-decoration:underline}
.woocommerce-message .button,.woocommerce-info .button{background:#1d6f6f!important;color:#fff!important;border-radius:8px!important;padding:8px 14px!important;float:right}
.cart-empty.woocommerce-info{text-align:center;padding:28px 18px!important;border-left:0!important;font-size:1.1rem!important;background:#fbf7f2!important;box-shadow:none!important}
.cart-empty.woocommerce-info:before{display:none!important}
</style>
	<?php
} );

/* One time: past downloads of the Free Teacher Tools insert no longer count toward anyone's limits. */
add_action( 'admin_init', function () {
	if ( get_option( 'mmmd_ftt_cleaned' ) || ! current_user_can( 'manage_woocommerce' ) ) {
		return;
	}
	global $wpdb;
	$n = $wpdb->query( "DELETE FROM " . mmmd_table() . " WHERE file_name LIKE '%Free Teacher Tools%'" ); // phpcs:ignore
	update_option( 'mmmd_ftt_cleaned', (int) $n, false );
} );

/* One time: past downloads of the "START HERE - Free account + $10 off" PDF no longer count toward anyone's limits or open a unit.
   The removed rows are kept in the option mmmd_sh_cleaned (who, which product, when) so they can be looked up later. */
add_action( 'admin_init', function () {
	if ( false !== get_option( 'mmmd_sh_cleaned', false ) || ! current_user_can( 'manage_woocommerce' ) ) {
		return;
	}
	global $wpdb;
	$table = mmmd_table();
	$rows  = $wpdb->get_results( "SELECT id, user_id, product_id, file_name, unit_key, created_at FROM $table WHERE file_name LIKE '%START HERE%'", ARRAY_A ); // phpcs:ignore
	$gone  = array();
	foreach ( (array) $rows as $r ) {
		if ( mmmd_is_tpt_insert( $r['file_name'] ) ) {
			$gone[] = $r;
		}
	}
	if ( $gone ) {
		$ids = implode( ',', array_map( 'intval', wp_list_pluck( $gone, 'id' ) ) );
		$wpdb->query( "DELETE FROM $table WHERE id IN ($ids)" ); // phpcs:ignore
	}
	update_option( 'mmmd_sh_cleaned', $gone, false );
} );
