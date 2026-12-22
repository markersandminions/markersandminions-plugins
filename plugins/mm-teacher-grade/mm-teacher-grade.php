<?php
/**
 * Plugin Name: Markers and Minions Teacher Grade
 * Description: Asks "What grade do you teach?" and "Which Benchmark Advance edition do you use?" when a teacher makes an account or checks out, saves both on their account, and tags them in Kit with the matching grade and edition tags. Daily Quest families get the Parent and Daily Quest Subscriber tags instead.
 * Version: 1.2.2
 * Author: Markers and Minions
 * Requires Plugins: woocommerce
 */

defined( 'ABSPATH' ) || exit;

const MMTG_META      = 'mm_teach_grades';      // Array of choice keys the teacher picked.
const MMTG_SENT_META = 'mm_teach_grades_kit';  // Kit tag IDs already sent for this account.
const MMTG_LOG       = 'mmtg_log';             // Last 200 log lines, shown on Users > Teacher grades.
const MMTG_ED_META   = 'mm_bm_edition';        // One edition code (same codes as Member Downloads), or 'none'.

/**
 * The choices, in the order shown. Kit tag IDs are the same grade tags used for Facebook group sign ups.
 * 0 = saved on the account but no Kit tag.
 * The third number is the plain grade tag (e.g. "First Grade Teachers"), sent instead when the teacher picks
 * "I don't use Benchmark". A Kit rule adds "Benchmark Advance" to anyone who gets a BA grade tag.
 */
function mmtg_choices() {
	return array(
		'k'     => array( 'Kindergarten', 1087237, 1139815 ), // 005. BA Kinder Teachers, or Kinder Teachers
		'1'     => array( '1st', 1089179, 1139816 ),          // 01. BA First Grade Teachers, or First Grade Teachers
		'2'     => array( '2nd', 1091053, 1139817 ),          // 02. BA Second Grade Teachers, or Second Grade Teachers
		'3'     => array( '3rd', 1092110, 1139819 ),          // 03. BA Third Grade Teachers, or Third Grade Teachers
		'4'     => array( '4th', 1100911, 1139820 ),          // 04. BA Fourth Grade Teachers, or Fourth Grade Teachers
		'5'     => array( '5th', 1100915, 1139822 ),          // 05. BA Fifth Grade Teachers, or Fifth Grade Teachers
		'6'     => array( '6th', 1101344, 1139824 ),          // 06. BA Sixth Grade Teachers, or Sixth Grade Teachers
		'coach' => array( 'Coach', 1249236 ),  // Coach/Other Role
		'admin' => array( 'Admin', 1249236 ),  // Coach/Other Role (her FB group rule puts coaches and admins together)
		'parent' => array( 'Parent', 0 ), // Saved on the account only. Dec 21 2026: the Parent tag now comes only from the /homeschool sign up and Daily Quest purchases.
		'other' => array( 'Something else', 0 ),
	);
}

/**
 * Benchmark Advance editions, using the same codes and names as Member Downloads (mmmd_edition_list).
 * Each lists her existing Kit tags: the "Edition: ..." tag plus "Benchmark Advance" (1071673), the
 * same Yes tag her Kit sign-up form uses. "I don't use Benchmark" gets "Non-BA Teachers" (1247596),
 * the No tag from that same form.
 */
function mmtg_editions() {
	return array(
		'n26'  => array( '2026 Edition', array( 8516698, 1071673 ) ),                  // Edition: 2026 Edition
		'n22'  => array( '2022 Edition', array( 22821551, 1071673 ) ),                 // Edition: 2022 Edition
		'n21'  => array( '2021 Edition', array( 22821558, 1071673 ) ),                 // Edition: 2021 Edition
		'fl26' => array( 'Florida 2026 Edition', array( 22821817, 1071673 ) ),         // Edition: Florida 2026 Edition
		'fl22' => array( 'Florida 2022 Edition', array( 22821814, 1071673 ) ),         // Edition: Florida 2022 Edition
		'ca'   => array( '2017 California + 2018 National', array( 23170444, 1071673 ) ), // Edition: 2017 CA + 2018 National
		'none' => array( "I don't use Benchmark", array( 1247596 ) ),                  // Non-BA Teachers
	);
}

function mmtg_get_ed( $uid ) {
	$v = (string) get_user_meta( $uid, MMTG_ED_META, true );
	return isset( mmtg_editions()[ $v ] ) ? $v : '';
}

function mmtg_ed_from_post() {
	// phpcs:ignore WordPress.Security.NonceVerification -- WooCommerce checks the nonce on checkout, register and account forms.
	$v = isset( $_POST['mm_bm_edition'] ) ? sanitize_key( wp_unslash( $_POST['mm_bm_edition'] ) ) : '';
	return isset( mmtg_editions()[ $v ] ) ? $v : '';
}

function mmtg_get( $uid ) {
	$v = get_user_meta( $uid, MMTG_META, true );
	return is_array( $v ) ? array_map( 'strval', $v ) : array();
}

/** Clean what was posted under $name into a list of valid choice keys. */
function mmtg_from_post( $name = 'mm_teach_grades' ) {
	// phpcs:ignore WordPress.Security.NonceVerification -- WooCommerce checks the nonce on checkout, register and account forms.
	$raw = isset( $_POST[ $name ] ) ? (array) wp_unslash( $_POST[ $name ] ) : array();
	$ok  = array_map( 'strval', array_keys( mmtg_choices() ) );
	return array_values( array_intersect( $ok, array_map( 'strval', array_map( 'sanitize_key', $raw ) ) ) );
}

function mmtg_log( $line ) {
	$log   = (array) get_option( MMTG_LOG, array() );
	$log[] = gmdate( 'Y-m-d H:i' ) . ' ' . $line;
	update_option( MMTG_LOG, array_slice( $log, -200 ), false );
}

/* ---- The field ------------------------------------------------------------ */

function mmtg_field_html( $picked = array(), $required = true ) {
	$names = array();
	foreach ( mmtg_choices() as $key => $c ) {
		if ( in_array( (string) $key, $picked, true ) ) {
			$names[] = $c[0];
		}
	}
	$h  = '<div class="mmtg-field form-row form-row-wide" id="mm_teach_grades_field" role="group" aria-label="What grade do you teach?">';
	$h .= '<label class="mmtg-q">What grade do you teach?' . ( $required ? ' <abbr class="required" title="required">*</abbr>' : '' ) . '</label>';
	$h .= '<details class="mmtg-dd"><summary class="mmtg-box" data-empty="Pick all that apply">' . esc_html( $names ? implode( ', ', $names ) : 'Pick all that apply' ) . '</summary>';
	$h .= '<span class="mmtg-list">';
	foreach ( mmtg_choices() as $key => $c ) {
		$h .= '<label class="mmtg-row"><input type="checkbox" name="mm_teach_grades[]" value="' . esc_attr( $key ) . '"' . checked( in_array( (string) $key, $picked, true ), true, false ) . '> <span>' . esc_html( $c[0] ) . '</span></label>';
	}
	$h .= '</span></details></div>';
	return $h;
}

function mmtg_ed_field_html( $picked = '', $required = true ) {
	$h  = '<p class="mmtg-field form-row form-row-wide" id="mm_bm_edition_field">';
	$h .= '<label class="mmtg-q" for="mm_bm_edition">Which Benchmark Advance edition do you use?' . ( $required ? ' <abbr class="required" title="required">*</abbr>' : '' ) . '</label>';
	$h .= '<select class="mmtg-box mmtg-select" name="mm_bm_edition" id="mm_bm_edition"><option value="">Choose your edition</option>';
	foreach ( mmtg_editions() as $key => $c ) {
		$h .= '<option value="' . esc_attr( $key ) . '"' . selected( $picked, $key, false ) . '>' . esc_html( $c[0] ) . '</option>';
	}
	$h .= '</select></p>';
	return $h;
}

function mmtg_ed_name( $code ) {
	$e = mmtg_editions();
	return isset( $e[ $code ] ) ? $e[ $code ][0] : $code;
}

function mmtg_css() {
	static $done = false;
	if ( $done ) {
		return;
	}
	$done = true;
	echo '<style>
.mmtg-field{border:0;padding:0;margin:0 0 14px;min-width:0}
.mmtg-q{display:block}
.mmtg-dd{position:relative}
.mmtg-box{display:block;width:100%;box-sizing:border-box;border:1px solid #c7c7c7;border-radius:4px;padding:10px 36px 10px 12px;background:#fff;font-size:1em;line-height:1.4;color:inherit;cursor:pointer}
.mmtg-dd>summary{list-style:none;position:relative;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.mmtg-dd>summary::-webkit-details-marker{display:none}
.mmtg-dd>summary::after{content:"";position:absolute;right:14px;top:50%;width:7px;height:7px;border-right:2px solid #555;border-bottom:2px solid #555;transform:translateY(-70%) rotate(45deg)}
.mmtg-dd[open]>summary{border-color:#2b2b2b}
.mmtg-list{display:block;position:absolute;left:0;right:0;z-index:50;margin-top:4px;background:#fff;border:1px solid #c7c7c7;border-radius:4px;box-shadow:0 6px 18px rgba(0,0,0,.08);padding:6px 0;max-height:300px;overflow:auto}
.mmtg-row{display:flex;align-items:center;gap:8px;margin:0;padding:7px 12px;font-weight:400;cursor:pointer}
.mmtg-row:hover{background:#f4f1ea}
.mmtg-row input{margin:0}
select.mmtg-select{appearance:auto;height:auto}
</style>
<script>
document.addEventListener("change",function(e){var d=e.target.closest&&e.target.closest(".mmtg-dd");if(!d)return;var n=[].map.call(d.querySelectorAll("input:checked"),function(i){return i.nextElementSibling.textContent.trim();});var s=d.querySelector("summary");s.textContent=n.length?n.join(", "):s.getAttribute("data-empty");});
document.addEventListener("click",function(e){document.querySelectorAll(".mmtg-dd[open]").forEach(function(d){if(!d.contains(e.target))d.removeAttribute("open");});});
</script>';
}

/** True when the cart holds only Daily Quest products (families, not teachers), so the teacher questions are skipped. */
function mmtg_cart_is_daily_quest_only() {
	if ( ! class_exists( 'MMWL_Settings' ) || ! function_exists( 'WC' ) || ! WC()->cart || WC()->cart->is_empty() ) {
		return false;
	}
	$ids = array_merge( MMWL_Settings::id_list( 'product_ids' ), MMWL_Settings::id_list( 'portfolio_product_ids' ) );
	if ( ! $ids ) {
		return false;
	}
	foreach ( WC()->cart->get_cart() as $item ) {
		if ( ! in_array( (int) $item['product_id'], $ids, true ) && ! in_array( (int) $item['variation_id'], $ids, true ) ) {
			return false;
		}
	}
	return true;
}

/** Who still needs to be asked at checkout: anyone signed out, or signed in with no grade saved. Never Daily Quest families. */
function mmtg_needs_ask() {
	if ( mmtg_cart_is_daily_quest_only() ) {
		return false;
	}
	return ! is_user_logged_in() || ! mmtg_get( get_current_user_id() );
}

/** Same for the edition question. */
function mmtg_needs_ed() {
	if ( mmtg_cart_is_daily_quest_only() ) {
		return false;
	}
	return ! is_user_logged_in() || ! mmtg_get_ed( get_current_user_id() );
}

function mmtg_ed_error() {
	return '<strong>Which Benchmark Advance edition do you use?</strong> Please pick one.';
}

// Checkout: right under the billing details (email and name), only when we don't know their grade yet.
add_action( 'woocommerce_after_checkout_billing_form', function () {
	if ( ! mmtg_needs_ask() && ! mmtg_needs_ed() ) {
		return;
	}
	mmtg_css();
	if ( mmtg_needs_ask() ) {
		echo mmtg_field_html( mmtg_from_post(), true ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
	if ( mmtg_needs_ed() ) {
		echo mmtg_ed_field_html( mmtg_ed_from_post(), true ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
} );

add_action( 'woocommerce_after_checkout_validation', function ( $data, $errors ) {
	if ( mmtg_needs_ask() && ! mmtg_from_post() ) {
		$errors->add( 'mm_teach_grades', '<strong>What grade do you teach?</strong> Please pick at least one.', array( 'id' => 'mm_teach_grades_field' ) );
	}
	if ( mmtg_needs_ed() && ! mmtg_ed_from_post() ) {
		$errors->add( 'mm_bm_edition', mmtg_ed_error(), array( 'id' => 'mm_bm_edition_field' ) );
	}
}, 10, 2 );

add_action( 'woocommerce_checkout_create_order', function ( $order ) {
	$picked = mmtg_from_post();
	if ( $picked ) {
		$order->update_meta_data( '_mm_teach_grades', $picked );
	}
	$ed = mmtg_ed_from_post();
	if ( $ed ) {
		$order->update_meta_data( '_mm_bm_edition', $ed );
	}
} );

add_action( 'woocommerce_checkout_order_processed', function ( $order_id, $data, $order ) {
	$picked = mmtg_from_post();
	if ( $order && $order->get_customer_id() ) {
		if ( $picked ) {
			mmtg_save( $order->get_customer_id(), $picked );
		}
		mmtg_save_ed( $order->get_customer_id(), mmtg_ed_from_post() );
	}
}, 10, 3 );

// My Account sign up form.
add_action( 'woocommerce_register_form', function () {
	mmtg_css();
	echo mmtg_field_html( mmtg_from_post(), true ); // phpcs:ignore WordPress.Security.EscapeOutput
	echo mmtg_ed_field_html( mmtg_ed_from_post(), true ); // phpcs:ignore WordPress.Security.EscapeOutput
} );

add_filter( 'woocommerce_registration_errors', function ( $errors ) {
	// Only the My Account sign up form posts "register"; checkout sign ups are checked above.
	// phpcs:ignore WordPress.Security.NonceVerification
	if ( isset( $_POST['register'] ) && ! mmtg_from_post() ) {
		$errors->add( 'mm_teach_grades', '<strong>What grade do you teach?</strong> Please pick at least one.' );
	}
	// phpcs:ignore WordPress.Security.NonceVerification
	if ( isset( $_POST['register'] ) && ! mmtg_ed_from_post() ) {
		$errors->add( 'mm_bm_edition', mmtg_ed_error() );
	}
	return $errors;
} );

add_action( 'woocommerce_created_customer', function ( $uid ) {
	$picked = mmtg_from_post();
	if ( $picked ) {
		mmtg_save( $uid, $picked );
	}
	mmtg_save_ed( $uid, mmtg_ed_from_post() );
} );

// My Account > Account details: they can change it any time. Not required here.
add_action( 'woocommerce_edit_account_form', function () {
	mmtg_css();
	echo mmtg_field_html( mmtg_get( get_current_user_id() ), false ); // phpcs:ignore WordPress.Security.EscapeOutput
	echo mmtg_ed_field_html( mmtg_get_ed( get_current_user_id() ), false ); // phpcs:ignore WordPress.Security.EscapeOutput
} );

add_action( 'woocommerce_save_account_details', function ( $uid ) {
	mmtg_save( $uid, mmtg_from_post() );
	mmtg_save_ed( $uid, mmtg_ed_from_post() );
} );

// Admin: see and change it on the user's profile screen.
function mmtg_admin_field( $user ) {
	if ( ! current_user_can( 'edit_user', $user->ID ) ) {
		return;
	}
	mmtg_css();
	echo '<h2>Grade they teach</h2><table class="form-table"><tr><th>Grade</th><td>' . mmtg_field_html( mmtg_get( $user->ID ), false ) . '<p class="description">Saving adds the matching grade tag in Kit. Tags are never taken off.</p></td></tr><tr><th>Benchmark edition</th><td>' . mmtg_ed_field_html( mmtg_get_ed( $user->ID ), false ) . '<p class="description">Saving adds the matching Edition tag in Kit. Tags are never taken off.</p></td></tr></table>'; // phpcs:ignore WordPress.Security.EscapeOutput
	wp_nonce_field( 'mmtg_admin_' . $user->ID, 'mmtg_admin_nonce' );
}
add_action( 'show_user_profile', 'mmtg_admin_field' );
add_action( 'edit_user_profile', 'mmtg_admin_field' );

function mmtg_admin_save( $uid ) {
	if ( ! current_user_can( 'edit_user', $uid ) || ! isset( $_POST['mmtg_admin_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mmtg_admin_nonce'] ) ), 'mmtg_admin_' . $uid ) ) {
		return;
	}
	mmtg_save( $uid, mmtg_from_post() );
	mmtg_save_ed( $uid, mmtg_ed_from_post() );
}
add_action( 'personal_options_update', 'mmtg_admin_save' );
add_action( 'edit_user_profile_update', 'mmtg_admin_save' );

// Show it on the order screen too.
add_action( 'woocommerce_admin_order_data_after_billing_address', function ( $order ) {
	$picked = $order->get_meta( '_mm_teach_grades' );
	if ( is_array( $picked ) && $picked ) {
		$c = mmtg_choices();
		echo '<p><strong>Grade they teach:</strong> ' . esc_html( implode( ', ', array_map( function ( $k ) use ( $c ) { return isset( $c[ $k ] ) ? $c[ $k ][0] : $k; }, $picked ) ) ) . '</p>';
	}
	$ed = (string) $order->get_meta( '_mm_bm_edition' );
	if ( $ed ) {
		echo '<p><strong>Benchmark edition:</strong> ' . esc_html( mmtg_ed_name( $ed ) ) . '</p>';
	}
} );

/* ---- Saving and Kit -------------------------------------------------------- */

function mmtg_save( $uid, $picked ) {
	$uid = (int) $uid;
	if ( ! $uid ) {
		return;
	}
	update_user_meta( $uid, MMTG_META, $picked );
	if ( $picked ) {
		mmtg_queue( $uid, 30 );
	}
}

/** Save the edition. Empty means the form didn't send one, so whatever is saved stays. */
function mmtg_save_ed( $uid, $ed ) {
	$uid = (int) $uid;
	if ( ! $uid || ! $ed ) {
		return;
	}
	update_user_meta( $uid, MMTG_ED_META, $ed );
	mmtg_queue( $uid, 30 );
}

function mmtg_queue( $uid, $delay ) {
	if ( ! wp_next_scheduled( 'mmtg_kit', array( (int) $uid ) ) ) {
		wp_schedule_single_event( time() + $delay, 'mmtg_kit', array( (int) $uid ) );
	}
}

/** Kit tag IDs this account should have, minus the ones already sent. */
function mmtg_unsent_tags( $uid ) {
	$c    = mmtg_choices();
	$want = array();
	foreach ( mmtg_get( $uid ) as $k ) {
		if ( isset( $c[ $k ] ) && $c[ $k ][1] ) {
			$want[] = (int) ( 'none' === mmtg_get_ed( $uid ) && isset( $c[ $k ][2] ) ? $c[ $k ][2] : $c[ $k ][1] );
		}
	}
	$e  = mmtg_editions();
	$ed = mmtg_get_ed( $uid );
	if ( $ed ) {
		foreach ( $e[ $ed ][1] as $t ) {
			$want[] = (int) $t;
		}
	}
	$sent = array_map( 'intval', (array) get_user_meta( $uid, MMTG_SENT_META, true ) );
	return array_values( array_diff( array_unique( $want ), $sent ) );
}

add_action( 'mmtg_kit', 'mmtg_send_to_kit' );

function mmtg_send_to_kit( $uid ) {
	$tags = mmtg_unsent_tags( $uid );
	if ( ! $tags ) {
		return;
	}
	// Uses the Kit connection already on the site (the "Wishlist with Kit" helper).
	if ( ! function_exists( 'mm_wl_kit' ) || ! function_exists( 'mm_wl_kit_find' ) || ! function_exists( 'mm_wl_kit_auth' ) || ! mm_wl_kit_auth() ) {
		mmtg_log( 'Kit is not connected, grade and edition not sent for user ' . $uid );
		return;
	}
	$u = get_userdata( $uid );
	if ( ! $u || user_can( $u, 'manage_woocommerce' ) ) {
		return;
	}
	$email = $u->user_email;
	$kit   = mm_wl_kit_find( $email );
	if ( $kit && in_array( $kit['state'], array( 'cancelled', 'bounced', 'complained' ), true ) ) {
		mmtg_log( $email . ' unsubscribed from Kit before, so no grade or edition tag was added' );
		update_user_meta( $uid, MMTG_SENT_META, array_merge( (array) get_user_meta( $uid, MMTG_SENT_META, true ), $tags ) );
		return;
	}
	if ( ! $kit ) {
		$made = mm_wl_kit( 'POST', 'subscribers', array( 'email_address' => $email, 'first_name' => $u->first_name ) );
		$kit  = ( is_array( $made ) && ! empty( $made['subscriber'] ) ) ? $made['subscriber'] : mm_wl_kit_find( $email );
		if ( ! $kit ) {
			$got = is_array( $made ) ? 'keys ' . implode( ',', array_slice( array_keys( $made ), 0, 6 ) ) : gettype( $made );
			mmtg_log( 'Could not add ' . $email . ' to Kit (Kit answered: ' . $got . '), will try again in an hour' );
			wp_schedule_single_event( time() + HOUR_IN_SECONDS, 'mmtg_kit', array( (int) $uid ) );
			return;
		}
	}
	$sent = array_map( 'intval', (array) get_user_meta( $uid, MMTG_SENT_META, true ) );
	$done = array();
	foreach ( $tags as $tag ) {
		$ok = mm_wl_kit( 'POST', 'tags/' . $tag . '/subscribers', array( 'email_address' => $email ) );
		if ( null !== $ok ) {
			$done[] = $tag;
		}
	}
	update_user_meta( $uid, MMTG_SENT_META, array_values( array_unique( array_merge( $sent, $done ) ) ) );
	mmtg_log( $email . ' tagged in Kit: ' . implode( ', ', $done ) . ( count( $done ) < count( $tags ) ? ' (some failed, will try again in an hour)' : '' ) );
	if ( count( $done ) < count( $tags ) ) {
		wp_schedule_single_event( time() + HOUR_IN_SECONDS, 'mmtg_kit', array( (int) $uid ) );
	}
}

/* ---- Admin: Users > Teacher grades (counts and log) ------------------------- */

/** Accounts that answered either question (up to 500, enough for the send-now button). */
function mmtg_asked_ids() {
	$a = get_users( array( 'meta_key' => MMTG_META, 'fields' => 'ID', 'number' => 500 ) );
	$b = get_users( array( 'meta_key' => MMTG_ED_META, 'fields' => 'ID', 'number' => 500 ) );
	return array_values( array_unique( array_map( 'intval', array_merge( $a, $b ) ) ) );
}

add_action( 'admin_menu', function () {
	add_users_page( 'Teacher grades', 'Teacher grades', 'manage_woocommerce', 'mm-teacher-grades', function () {
		global $wpdb;
		$rows   = $wpdb->get_col( $wpdb->prepare( "SELECT meta_value FROM {$wpdb->usermeta} WHERE meta_key = %s", MMTG_META ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$edrows = $wpdb->get_col( $wpdb->prepare( "SELECT meta_value FROM {$wpdb->usermeta} WHERE meta_key = %s", MMTG_ED_META ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$edn    = array_fill_keys( array_keys( mmtg_editions() ), 0 );
		foreach ( $edrows as $r ) {
			if ( isset( $edn[ $r ] ) ) {
				$edn[ $r ]++;
			}
		}
		$counts = array_fill_keys( array_keys( mmtg_choices() ), 0 );
		foreach ( $rows as $r ) {
			foreach ( (array) maybe_unserialize( $r ) as $k ) {
				if ( isset( $counts[ $k ] ) ) {
					$counts[ $k ]++;
				}
			}
		}
		$notice = '';
		if ( isset( $_POST['mmtg_send_now'] ) && check_admin_referer( 'mmtg_send_now' ) ) {
			$ids = mmtg_asked_ids();
			$n   = 0;
			foreach ( $ids as $id ) {
				if ( mmtg_unsent_tags( $id ) ) {
					mmtg_send_to_kit( $id );
					$n++;
				}
			}
			$notice = '<div class="notice notice-success"><p>Sent ' . (int) $n . ' waiting account(s) to Kit. See the log below.</p></div>';
		}
		$waiting = 0;
		foreach ( mmtg_asked_ids() as $id ) {
			if ( mmtg_unsent_tags( $id ) ) {
				$waiting++;
			}
		}
		echo '<div class="wrap"><h1>Teacher grades</h1>' . $notice . '<p>' . count( $rows ) . ( 1 === count( $rows ) ? ' account has' : ' accounts have' ) . ' told us their grade. ' . (int) $waiting . ' waiting to go to Kit (they normally go within a minute).</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
		echo '<form method="post">';
		wp_nonce_field( 'mmtg_send_now' );
		echo '<p><button class="button" name="mmtg_send_now" value="1">Send waiting grades to Kit now</button></p></form><table class="widefat striped" style="max-width:420px"><tbody>';
		foreach ( mmtg_choices() as $k => $c ) {
			echo '<tr><td>' . esc_html( $c[0] ) . '</td><td>' . (int) $counts[ $k ] . '</td></tr>';
		}
		echo '</tbody></table><h2>Benchmark edition</h2><table class="widefat striped" style="max-width:420px"><tbody>';
		foreach ( mmtg_editions() as $k => $c ) {
			echo '<tr><td>' . esc_html( $c[0] ) . '</td><td>' . (int) $edn[ $k ] . '</td></tr>';
		}
		echo '</tbody></table><h2>Kit log</h2><pre style="white-space:pre-wrap;background:#fff;padding:12px;max-height:420px;overflow:auto">' . esc_html( implode( "\n", array_reverse( (array) get_option( MMTG_LOG, array() ) ) ) ) . '</pre></div>';
	} );
} );

/* ---- Daily Quest families in Kit ------------------------------------------- */

/**
 * Daily Quest buyers are homeschool families, not teachers, so they skip the teacher questions and get
 * these two Kit tags instead: Parent (27199960) and Daily Quest Subscriber (27331507, made Dec 13 2026).
 * Teacher emails in Kit exclude Daily Quest Subscriber.
 */
function mmtg_dq_tags() {
	return array( 27199960, 27331507 );
}

/** True when the order holds a Daily Quest product (the ids set in Daily Quest's settings). */
function mmtg_order_has_daily_quest( $order ) {
	if ( ! $order || ! class_exists( 'MMWL_Settings' ) ) {
		return false;
	}
	$ids = array_merge( MMWL_Settings::id_list( 'product_ids' ), MMWL_Settings::id_list( 'portfolio_product_ids' ) );
	if ( ! $ids ) {
		return false;
	}
	foreach ( $order->get_items() as $item ) {
		if ( in_array( (int) $item->get_product_id(), $ids, true ) || in_array( (int) $item->get_variation_id(), $ids, true ) ) {
			return true;
		}
	}
	return false;
}

// A paid (or $0) Daily Quest order queues the Kit tags a moment later, so checkout never waits on Kit.
add_action( 'woocommerce_order_status_changed', function ( $order_id, $from, $to, $order ) {
	if ( ! in_array( $to, array( 'processing', 'completed' ), true ) || ! $order || $order->get_meta( '_mmtg_dq_kit' ) ) {
		return;
	}
	if ( ! mmtg_order_has_daily_quest( $order ) ) {
		return;
	}
	if ( ! wp_next_scheduled( 'mmtg_dq_kit', array( (int) $order_id ) ) ) {
		wp_schedule_single_event( time() + 30, 'mmtg_dq_kit', array( (int) $order_id ) );
	}
}, 10, 4 );

add_action( 'mmtg_dq_kit', 'mmtg_dq_send_to_kit' );

function mmtg_dq_send_to_kit( $order_id ) {
	$order = wc_get_order( $order_id );
	if ( ! $order || $order->get_meta( '_mmtg_dq_kit' ) ) {
		return;
	}
	$email = sanitize_email( $order->get_billing_email() );
	if ( ! $email ) {
		return;
	}
	if ( ! function_exists( 'mm_wl_kit' ) || ! function_exists( 'mm_wl_kit_find' ) || ! function_exists( 'mm_wl_kit_auth' ) || ! mm_wl_kit_auth() ) {
		mmtg_log( 'Kit is not connected, Daily Quest tags not sent for order ' . $order_id );
		return;
	}
	$kit = mm_wl_kit_find( $email );
	if ( $kit && in_array( $kit['state'], array( 'cancelled', 'bounced', 'complained' ), true ) ) {
		mmtg_log( $email . ' unsubscribed from Kit before, so no Daily Quest tags were added (order ' . $order_id . ')' );
		$order->update_meta_data( '_mmtg_dq_kit', 'skipped' );
		$order->save();
		return;
	}
	if ( ! $kit ) {
		$made = mm_wl_kit( 'POST', 'subscribers', array( 'email_address' => $email, 'first_name' => $order->get_billing_first_name() ) );
		$kit  = ( is_array( $made ) && ! empty( $made['subscriber'] ) ) ? $made['subscriber'] : mm_wl_kit_find( $email );
		if ( ! $kit ) {
			mmtg_log( 'Could not add ' . $email . ' to Kit for Daily Quest order ' . $order_id . ', will try again in an hour' );
			wp_schedule_single_event( time() + HOUR_IN_SECONDS, 'mmtg_dq_kit', array( (int) $order_id ) );
			return;
		}
	}
	$done = array();
	foreach ( mmtg_dq_tags() as $tag ) {
		if ( null !== mm_wl_kit( 'POST', 'tags/' . $tag . '/subscribers', array( 'email_address' => $email ) ) ) {
			$done[] = $tag;
		}
	}
	if ( count( $done ) < count( mmtg_dq_tags() ) ) {
		mmtg_log( $email . ' Daily Quest tags only partly sent (order ' . $order_id . '), will try again in an hour' );
		wp_schedule_single_event( time() + HOUR_IN_SECONDS, 'mmtg_dq_kit', array( (int) $order_id ) );
		return;
	}
	$order->update_meta_data( '_mmtg_dq_kit', gmdate( 'Y-m-d H:i' ) );
	$order->save();
	mmtg_log( $email . ' tagged in Kit as a Daily Quest family (Parent, Daily Quest Subscriber), order ' . $order_id );
}
