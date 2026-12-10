<?php
/**
 * Subscriber engagement: Kit onboarding sequence, referral rewards, review rewards and live reviews.
 *
 * Rewards are saved as a dollar credit on the teacher's account (user meta mmmd_credit) and come off
 * their next renewal automatically.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MMMD_REVIEW_REWARD', 5 );
define( 'MMMD_FRIEND_DISCOUNT', 5 );

function mmmd_eng( $key ) {
	$o = get_option( 'mmmd_engage', array() );
	$d = array(
		'seq' => 0, // Kit sequence ID for new subscribers.
	);
	$o = wp_parse_args( is_array( $o ) ? $o : array(), $d );
	return isset( $o[ $key ] ) ? $o[ $key ] : null;
}

function mmmd_eng_log( $msg ) {
	$log = get_option( 'mmmd_eng_log', array() );
	$log = is_array( $log ) ? $log : array();
	array_unshift( $log, array( 't' => time(), 'm' => $msg ) );
	update_option( 'mmmd_eng_log', array_slice( $log, 0, 200 ), false );
}

function mmmd_rewards_url() {
	$p = get_page_by_path( 'subscriber-rewards' );
	return $p ? get_permalink( $p ) : wc_get_page_permalink( 'myaccount' );
}

function mmmd_eng_purge() {
	if ( function_exists( 'sg_cachepress_purge_cache' ) ) {
		sg_cachepress_purge_cache();
	}
	if ( function_exists( 'rocket_clean_domain' ) ) {
		rocket_clean_domain();
	}
}

/* Active subscriptions for a user, read fresh (not cached), skipping one subscription ID if given. */
function mmmd_eng_active_cfgs( $uid, $skip = 0 ) {
	$out = array();
	if ( ! $uid || ! function_exists( 'wcs_get_users_subscriptions' ) ) {
		return $out;
	}
	foreach ( wcs_get_users_subscriptions( $uid ) as $sub ) {
		if ( (int) $sub->get_id() === (int) $skip || ! $sub->has_status( array( 'active' ) ) ) {
			continue;
		}
		foreach ( $sub->get_items() as $item ) {
			$cfg = mmmd_membership_config( $item->get_variation_id() ? $item->get_variation_id() : $item->get_product_id() );
			if ( ! $cfg && $item->get_variation_id() ) {
				$cfg = mmmd_membership_config( $item->get_product_id() );
			}
			if ( $cfg ) {
				$cfg['sub'] = $sub;
				$out[]      = $cfg;
			}
		}
	}
	return $out;
}

function mmmd_eng_sub_cfg( $sub ) {
	foreach ( $sub->get_items() as $item ) {
		$cfg = mmmd_membership_config( $item->get_variation_id() ? $item->get_variation_id() : $item->get_product_id() );
		if ( ! $cfg && $item->get_variation_id() ) {
			$cfg = mmmd_membership_config( $item->get_product_id() );
		}
		if ( $cfg ) {
			return $cfg;
		}
	}
	return null;
}

function mmmd_eng_subscription_product_ids() {
	$ids = get_transient( 'mmmd_sub_pids' );
	if ( is_array( $ids ) ) {
		return $ids;
	}
	$ids = get_posts( array(
		'post_type'      => array( 'product', 'product_variation' ),
		'post_status'    => 'any',
		'posts_per_page' => -1,
		'fields'         => 'ids',
		'meta_query'     => array( array( 'key' => '_mmmd_role', 'value' => 'membership' ) ), // phpcs:ignore
	) );
	set_transient( 'mmmd_sub_pids', $ids, DAY_IN_SECONDS );
	return $ids;
}

/* One month of the teacher's own path, used for the referral reward. */
function mmmd_eng_month_value( $uid ) {
	$tier = 'complete';
	$cfgs = mmmd_eng_active_cfgs( $uid );
	if ( $cfgs ) {
		$tier = $cfgs[0]['tier'];
	}
	foreach ( mmmd_eng_subscription_product_ids() as $pid ) {
		$cfg = mmmd_membership_config( $pid );
		if ( $cfg && 'monthly' === $cfg['plan'] && $tier === $cfg['tier'] ) {
			$p = wc_get_product( $pid );
			if ( $p && (float) $p->get_price() > 0 ) {
				return (float) $p->get_price();
			}
		}
	}
	return 'essentials' === $tier ? 19.0 : 29.0;
}

/* ---- Credit ------------------------------------------------------------- */

function mmmd_credit( $uid ) {
	return round( (float) get_user_meta( $uid, 'mmmd_credit', true ), 2 );
}

function mmmd_credit_add( $uid, $amount, $why ) {
	update_user_meta( $uid, 'mmmd_credit', mmmd_credit( $uid ) + (float) $amount );
	$u = get_userdata( $uid );
	mmmd_eng_log( sprintf( '$%s credit to %s: %s', number_format( $amount, 2 ), $u ? $u->user_email : $uid, $why ) );
}

function mmmd_eng_mail( $uid, $subject, $html ) {
	$u = get_userdata( $uid );
	if ( ! $u || ! function_exists( 'WC' ) ) {
		return;
	}
	$mailer = WC()->mailer();
	$mailer->send( $u->user_email, $subject, $mailer->wrap_message( $subject, $html ) );
}

// Take any credit off the renewal before it is charged.
add_filter( 'wcs_renewal_order_created', function ( $order, $subscription ) {
	$uid    = $subscription->get_user_id();
	$credit = $uid ? mmmd_credit( $uid ) : 0;
	if ( $credit <= 0 || ! $order || $order->get_total() <= 0 ) {
		return $order;
	}
	$use = min( $credit, (float) $order->get_total() );
	$fee = new WC_Order_Item_Fee();
	$fee->set_name( 'Subscriber reward credit' );
	$fee->set_amount( -1 * $use );
	$fee->set_total( -1 * $use );
	$fee->set_tax_status( 'none' );
	$order->add_item( $fee );
	$order->calculate_totals( false );
	$order->add_order_note( sprintf( 'Subscriber reward credit of $%s applied.', number_format( $use, 2 ) ) );
	$order->save();
	update_user_meta( $uid, 'mmmd_credit', max( 0, round( $credit - $use, 2 ) ) );
	$u = get_userdata( $uid );
	mmmd_eng_log( sprintf( '$%s credit used on renewal #%d for %s', number_format( $use, 2 ), $order->get_id(), $u ? $u->user_email : $uid ) );
	return $order;
}, 20, 2 );

/* ---- Kit: onboarding sequence and tags ----------------------------------- */

add_action( 'woocommerce_subscription_status_active', function ( $sub ) {
	$uid = $sub->get_user_id();
	if ( $uid && mmmd_eng_sub_cfg( $sub ) && ! user_can( $uid, 'manage_woocommerce' ) ) {
		wp_schedule_single_event( time() + 10, 'mmmd_eng_kit', array( $uid, 'active', $sub->get_id() ) );
	}
	mmmd_eng_referral_check( $sub );
} );

// Set to cancel (pending-cancel) still counts as a subscriber until the paid time runs out.
foreach ( array( 'cancelled', 'expired' ) as $mmmd_st ) {
	add_action( 'woocommerce_subscription_status_' . $mmmd_st, function ( $sub ) {
		$uid = $sub->get_user_id();
		if ( $uid && mmmd_eng_sub_cfg( $sub ) && ! user_can( $uid, 'manage_woocommerce' ) ) {
			wp_schedule_single_event( time() + 10, 'mmmd_eng_kit', array( $uid, 'ended', $sub->get_id() ) );
		}
	} );
}

function mmmd_eng_kit_tag( $email, $name, $add = true, $kit_id = 0 ) {
	$tag = mm_wl_kit_tag_id( $name );
	if ( ! $tag ) {
		return;
	}
	if ( $add ) {
		mm_wl_kit( 'POST', 'tags/' . $tag . '/subscribers', array( 'email_address' => $email ) );
	} elseif ( $kit_id ) {
		mm_wl_kit( 'DELETE', 'tags/' . $tag . '/subscribers/' . $kit_id );
	}
}

add_action( 'mmmd_eng_kit', function ( $uid, $what, $sub_id = 0 ) {
	if ( ! function_exists( 'mm_wl_kit' ) || ! function_exists( 'mm_wl_kit_auth' ) || ! mm_wl_kit_auth() ) {
		mmmd_eng_log( 'Kit is not connected, skipped ' . $what . ' for user ' . $uid );
		return;
	}
	$u = get_userdata( $uid );
	if ( ! $u ) {
		return;
	}
	$email = $u->user_email;
	$kit   = mm_wl_kit_find( $email );
	if ( 'active' === $what ) {
		if ( $kit && in_array( $kit['state'], array( 'cancelled', 'bounced', 'complained' ), true ) ) {
			mmmd_eng_log( $email . ' unsubscribed from Kit before, so no subscriber emails were started' );
			return;
		}
		if ( ! $kit ) {
			$made = mm_wl_kit( 'POST', 'subscribers', array( 'email_address' => $email, 'first_name' => $u->first_name ) );
			$kit  = ( $made && ! empty( $made['subscriber'] ) ) ? $made['subscriber'] : null;
		}
		mmmd_eng_kit_tag( $email, 'Subscriber: Active' );
		if ( $kit ) {
			mmmd_eng_kit_tag( $email, 'Subscriber: Canceled', false, $kit['id'] );
		}
		$sub = $sub_id && function_exists( 'wcs_get_subscription' ) ? wcs_get_subscription( $sub_id ) : null;
		$cfg = $sub ? mmmd_eng_sub_cfg( $sub ) : null;
		if ( $cfg ) {
			mmmd_eng_kit_tag( $email, 'essentials' === $cfg['tier'] ? 'Subscriber: ELA Essentials' : 'Subscriber: Benchmark Complete' );
			mmmd_eng_kit_tag( $email, 'annual' === $cfg['plan'] ? 'Subscriber: Annual' : 'Subscriber: Monthly' );
		}
		$seq = (int) mmmd_eng( 'seq' );
		if ( $seq && ! get_user_meta( $uid, 'mmmd_eng_seq', true ) ) {
			$ok = mm_wl_kit( 'POST', 'sequences/' . $seq . '/subscribers', array( 'email_address' => $email ) );
			if ( null !== $ok ) {
				update_user_meta( $uid, 'mmmd_eng_seq', time() );
				mmmd_eng_log( $email . ' started the subscriber emails' );
			}
		}
	} else {
		if ( mmmd_eng_active_cfgs( $uid, $sub_id ) ) {
			return; // Still has another active subscription.
		}
		mmmd_eng_kit_tag( $email, 'Subscriber: Canceled' );
		if ( $kit ) {
			mmmd_eng_kit_tag( $email, 'Subscriber: Active', false, $kit['id'] );
		}
		mmmd_eng_log( $email . ' ended their subscription (' . $what . ')' );
	}
}, 10, 3 );

/* ---- Referrals ----------------------------------------------------------- */

function mmmd_ref_code( $uid ) {
	$code = (string) get_user_meta( $uid, 'mmmd_ref_code', true );
	if ( $code && wc_get_coupon_id_by_code( $code ) ) {
		return $code;
	}
	$u    = get_userdata( $uid );
	$base = strtoupper( preg_replace( '/[^A-Za-z]/', '', $u && $u->first_name ? $u->first_name : 'TEACHER' ) );
	$base = substr( $base ? $base : 'TEACHER', 0, 10 );
	do {
		$code = $base . '-' . wp_rand( 100, 999 );
	} while ( wc_get_coupon_id_by_code( $code ) );
	$c = new WC_Coupon();
	$c->set_code( $code );
	$c->set_discount_type( 'fixed_cart' );
	$c->set_amount( MMMD_FRIEND_DISCOUNT );
	$c->set_product_ids( mmmd_eng_subscription_product_ids() );
	$c->set_usage_limit_per_user( 1 );
	$c->set_description( 'Referral code for ' . ( $u ? $u->user_email : $uid ) . ': $' . MMMD_FRIEND_DISCOUNT . ' off a new subscription.' );
	$c->update_meta_data( 'mmmd_ref_user', $uid );
	$c->save();
	update_user_meta( $uid, 'mmmd_ref_code', $code );
	return $code;
}

function mmmd_ref_link( $uid ) {
	$url = mmmd_get( 'membership_url' );
	return add_query_arg( 'ref', rawurlencode( mmmd_ref_code( $uid ) ), $url ? $url : home_url( '/subscription/' ) );
}

function mmmd_ref_owner( $code ) {
	$id = wc_get_coupon_id_by_code( $code );
	return $id ? (int) get_post_meta( $id, 'mmmd_ref_user', true ) : 0;
}

function mmmd_has_had_subscription( $uid ) {
	return $uid && function_exists( 'wcs_get_users_subscriptions' ) && count( wcs_get_users_subscriptions( $uid ) ) > 0;
}

// Remember the code from a shared link for 30 days.
add_action( 'template_redirect', function () {
	if ( empty( $_GET['ref'] ) ) { // phpcs:ignore
		return;
	}
	$code = strtoupper( sanitize_text_field( wp_unslash( $_GET['ref'] ) ) ); // phpcs:ignore
	if ( mmmd_ref_owner( $code ) ) {
		setcookie( 'mmmd_ref', $code, time() + 30 * DAY_IN_SECONDS, COOKIEPATH ? COOKIEPATH : '/', COOKIE_DOMAIN, is_ssl(), true );
		$_COOKIE['mmmd_ref'] = $code;
	}
}, 5 );

function mmmd_ref_apply_from_cookie() {
	if ( empty( $_COOKIE['mmmd_ref'] ) || ! function_exists( 'WC' ) || ! WC()->cart ) {
		return;
	}
	$code = strtoupper( sanitize_text_field( wp_unslash( $_COOKIE['mmmd_ref'] ) ) );
	if ( ! mmmd_ref_owner( $code ) || WC()->cart->has_discount( $code ) ) {
		return;
	}
	$pids = mmmd_eng_subscription_product_ids();
	foreach ( WC()->cart->get_cart() as $item ) {
		if ( in_array( (int) $item['product_id'], $pids, true ) || in_array( (int) $item['variation_id'], $pids, true ) ) {
			WC()->cart->apply_coupon( $code );
			return;
		}
	}
}
add_action( 'woocommerce_add_to_cart', function () {
	add_action( 'shutdown', 'mmmd_ref_apply_from_cookie', 1 );
}, 30 );
add_action( 'woocommerce_before_checkout_form', 'mmmd_ref_apply_from_cookie', 1 );

// Referral codes are for teachers new to the subscription, and not for your own account.
add_filter( 'woocommerce_coupon_is_valid', function ( $valid, $coupon ) {
	$owner = (int) $coupon->get_meta( 'mmmd_ref_user' );
	if ( ! $owner || ! $valid ) {
		return $valid;
	}
	$uid = get_current_user_id();
	if ( $uid && $uid === $owner ) {
		throw new Exception( 'That\'s your own referral code. Share it with a teacher friend!' );
	}
	if ( $uid && mmmd_has_had_subscription( $uid ) ) {
		throw new Exception( 'Referral codes are for teachers who are new to the subscription.' );
	}
	return $valid;
}, 10, 2 );

add_action( 'woocommerce_after_checkout_validation', function ( $data, $errors ) {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return;
	}
	foreach ( WC()->cart->get_applied_coupons() as $code ) {
		$owner = mmmd_ref_owner( $code );
		if ( ! $owner ) {
			continue;
		}
		$email = isset( $data['billing_email'] ) ? strtolower( $data['billing_email'] ) : '';
		$o     = get_userdata( $owner );
		$buyer = $email ? get_user_by( 'email', $email ) : null;
		if ( ( $o && strtolower( $o->user_email ) === $email ) || ( $buyer && ( (int) $buyer->ID === $owner || mmmd_has_had_subscription( $buyer->ID ) ) ) ) {
			WC()->cart->remove_coupon( $code );
			$errors->add( 'mmmd_ref', 'Referral codes are for teachers who are new to the subscription, so we took that code off. Please review your total and place your order again.' );
		}
	}
}, 10, 2 );

function mmmd_eng_referral_check( $sub ) {
	if ( $sub->get_meta( '_mmmd_ref_done' ) || ! mmmd_eng_sub_cfg( $sub ) ) {
		return;
	}
	$parent = $sub->get_parent();
	if ( ! $parent ) {
		return;
	}
	foreach ( $parent->get_coupon_codes() as $code ) {
		$owner = mmmd_ref_owner( $code );
		if ( ! $owner || $owner === (int) $sub->get_user_id() ) {
			continue;
		}
		$sub->update_meta_data( '_mmmd_ref_done', $owner );
		$sub->save();
		if ( ! mmmd_eng_active_cfgs( $owner ) && ! mmmd_user_memberships( $owner ) ) {
			mmmd_eng_log( 'Referral from code ' . $code . ', but the referrer is no longer subscribed, so no credit' );
			return;
		}
		$amt = mmmd_eng_month_value( $owner );
		mmmd_credit_add( $owner, $amt, 'a teacher friend joined with code ' . $code );
		$count = (int) get_user_meta( $owner, 'mmmd_ref_count', true ) + 1;
		update_user_meta( $owner, 'mmmd_ref_count', $count );
		$friend = $sub->get_billing_first_name();
		mmmd_eng_mail( $owner, 'A teacher friend joined with your link!', '<p>Hi ' . esc_html( get_userdata( $owner )->first_name ) . ',</p><p>' . ( $friend ? esc_html( $friend ) : 'A teacher friend' ) . ' just joined the subscription with your link. Thank you so much for sharing it!</p><p>You earned a free month, so <strong>$' . esc_html( number_format( $amt, 2 ) ) . '</strong> will come off your next renewal automatically. You don\'t need to do a thing.</p><p>You can see your credit and grab your link anytime on your <a href="' . esc_url( mmmd_rewards_url() ) . '">Rewards page</a>.</p><p>Toluca</p>' );
		return;
	}
}

/* ---- Reviews ------------------------------------------------------------- */

add_action( 'init', function () {
	register_post_type( 'mmmd_review', array(
		'label'    => 'Subscriber Reviews',
		'public'   => false,
		'show_ui'  => false,
		'supports' => array( 'title', 'editor' ),
	) );
} );

function mmmd_user_review( $uid ) {
	$r = get_posts( array(
		'post_type'      => 'mmmd_review',
		'post_status'    => array( 'publish', 'pending', 'draft' ),
		'author'         => $uid,
		'posts_per_page' => 1,
	) );
	return $r ? $r[0] : null;
}

add_action( 'admin_post_mmmd_review', function () {
	$uid = get_current_user_id();
	if ( ! $uid || ! check_admin_referer( 'mmmd_review' ) || ! ( user_can( $uid, 'manage_woocommerce' ) || mmmd_user_memberships( $uid ) ) ) {
		wp_die( 'Please log in with your subscriber account to leave a review.' );
	}
	$text   = trim( sanitize_textarea_field( wp_unslash( isset( $_POST['text'] ) ? $_POST['text'] : '' ) ) );
	$name   = trim( sanitize_text_field( wp_unslash( isset( $_POST['name'] ) ? $_POST['name'] : '' ) ) );
	$rating = max( 1, min( 5, (int) ( isset( $_POST['rating'] ) ? $_POST['rating'] : 5 ) ) );
	$back   = mmmd_rewards_url();
	if ( strlen( $text ) < 10 ) {
		wp_safe_redirect( add_query_arg( 'review', 'short', $back ) . '#review' );
		exit;
	}
	$old = mmmd_user_review( $uid );
	$id  = wp_insert_post( array(
		'ID'           => $old ? $old->ID : 0,
		'post_type'    => 'mmmd_review',
		'post_status'  => 'pending',
		'post_author'  => $uid,
		'post_title'   => $name ? $name : 'Subscriber',
		'post_content' => $text,
	) );
	if ( $id ) {
		update_post_meta( $id, 'mmmd_rating', $rating );
		$cfgs = mmmd_user_memberships( $uid );
		if ( $cfgs ) {
			update_post_meta( $id, 'mmmd_grade', $cfgs[0]['grade'] );
			update_post_meta( $id, 'mmmd_tier', $cfgs[0]['tier'] );
		}
		mmmd_eng_log( 'New review waiting for approval from ' . get_userdata( $uid )->user_email );
		if ( ! get_user_meta( $uid, 'mmmd_review_rewarded', true ) ) {
			update_user_meta( $uid, 'mmmd_review_rewarded', time() );
			mmmd_credit_add( $uid, MMMD_REVIEW_REWARD, 'left a review' );
		}
		wp_mail( get_option( 'admin_email' ), 'New subscriber review to approve', "A subscriber left a review ($rating stars).\n\n$text\n\nApprove it here: " . admin_url( 'admin.php?page=mmmd-reviews' ) );
		if ( $old && 'publish' === $old->post_status ) {
			mmmd_eng_purge();
		}
	}
	wp_safe_redirect( add_query_arg( 'review', 'thanks', $back ) . '#review' );
	exit;
} );

function mmmd_grade_words( $g ) {
	$map = array( 'K' => 'Kindergarten', '1' => '1st grade', '2' => '2nd grade', '3' => '3rd grade', '4' => '4th grade', '5' => '5th grade', '6' => '6th grade' );
	return isset( $map[ $g ] ) ? $map[ $g ] : '';
}

/* Live reviews for the sales page. Shows nothing until the first review is approved. */
add_shortcode( 'mmmd_reviews', function () {
	$all = get_posts( array( 'post_type' => 'mmmd_review', 'post_status' => 'publish', 'posts_per_page' => -1, 'orderby' => 'date', 'order' => 'DESC' ) );
	if ( ! $all ) {
		return '';
	}
	$sum = 0;
	foreach ( $all as $r ) {
		$sum += (int) get_post_meta( $r->ID, 'mmmd_rating', true );
	}
	$avg   = $sum / count( $all );
	$stars = function ( $n ) {
		$n = (int) round( $n );
		return '<span class="mmr-stars" aria-label="' . $n . ' out of 5 stars">' . str_repeat( '&#9733;', $n ) . '<span class="off">' . str_repeat( '&#9733;', 5 - $n ) . '</span></span>';
	};
	ob_start();
	?>
	<section class="mmm-section mmr" id="reviews">
	<style>
	.mmr-top{text-align:center;margin:-6px 0 22px}.mmr-avg{font-size:1.05rem;font-weight:700;color:var(--teal,#397E83)}
	.mmr-stars{color:#F2B544;letter-spacing:2px;font-size:1.15rem}.mmr-stars .off{color:#dfe5e5}
	.mmr-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:18px}
	.mmr-card{background:#fff;border:2px solid var(--pink,#F297AE);border-radius:14px;padding:20px 22px;display:flex;flex-direction:column;gap:10px}
	.mmr-card p{margin:0;line-height:1.55}.mmr-who{font-weight:700;color:#3f4a4b;font-size:.95rem}.mmr-who span{font-weight:400;color:#6b7b7b}
	.mmr-more{display:none}.mmr.open .mmr-more{display:flex}.mmr-btn{display:block;margin:18px auto 0;background:#fff;border:2px solid #77CDD0;color:#397E83;border-radius:999px;padding:9px 20px;font-weight:700;cursor:pointer}
	.mmr-note{text-align:center;font-size:.82rem;color:#6b7b7b;margin:14px 0 0}
	</style>
	<h2>What teachers are saying</h2>
	<div class="mmr-grid">
	<?php
	foreach ( $all as $i => $r ) {
		$g    = mmmd_grade_words( (string) get_post_meta( $r->ID, 'mmmd_grade', true ) );
		$tier = get_post_meta( $r->ID, 'mmmd_tier', true );
		echo '<div class="mmr-card' . ( $i >= 6 ? ' mmr-more' : '' ) . '">' . $stars( get_post_meta( $r->ID, 'mmmd_rating', true ) ) . '<p>' . nl2br( esc_html( $r->post_content ) ) . '</p><div class="mmr-who">' . esc_html( $r->post_title ) . ( $g ? ' <span>&middot; ' . esc_html( $g ) . ( $tier ? ', ' . ( 'essentials' === $tier ? 'ELA Essentials' : 'Benchmark Complete' ) : '' ) . '</span>' : '' ) . '</div></div>'; // phpcs:ignore
	}
	?>
	</div>
	<?php if ( count( $all ) > 6 ) : ?><button type="button" class="mmr-btn" onclick="this.closest('.mmr').classList.add('open');this.remove()">Show all reviews</button><?php endif; ?>
	<p class="mmr-note">Reviews from subscribers. Subscribers get $<?php echo (int) MMMD_REVIEW_REWARD; ?> off a renewal for leaving an honest review, whatever they rate it.</p>
	</section>
	<?php
	return ob_get_clean();
} );

/* ---- The Rewards page (shortcode [mmmd_rewards]) ------------------------- */

add_shortcode( 'mmmd_rewards', function () {
	$uid = get_current_user_id();
	if ( ! $uid ) {
		return '<p style="text-align:center">Please <a href="' . esc_url( add_query_arg( 'redirect_to', rawurlencode( mmmd_rewards_url() ), wc_get_page_permalink( 'myaccount' ) ) ) . '">log in</a> to see your rewards.</p>';
	}
	$is_owner = user_can( $uid, 'manage_woocommerce' );
	if ( ! $is_owner && ! mmmd_user_memberships( $uid ) ) {
		$url = mmmd_get( 'membership_url' );
		return '<div style="max-width:560px;margin:30px auto;text-align:center;background:#EEF8F8;border-radius:18px;padding:28px 22px"><h3 style="margin:0 0 8px;color:#397E83">Rewards are for subscribers</h3><p style="margin:0 0 16px">Subscribers earn a free month for every teacher friend who joins.</p>' . ( $url ? '<a href="' . esc_url( $url ) . '" style="display:inline-block;background:#F297AE;color:#fff;font-weight:700;padding:12px 22px;border-radius:999px;text-decoration:none">See the subscription</a>' : '' ) . '</div>';
	}
	$link    = mmmd_ref_link( $uid );
	$code    = mmmd_ref_code( $uid );
	$credit  = mmmd_credit( $uid );
	$count   = (int) get_user_meta( $uid, 'mmmd_ref_count', true );
	$month   = mmmd_eng_month_value( $uid );
	$review  = mmmd_user_review( $uid );
	$state   = isset( $_GET['review'] ) ? sanitize_key( $_GET['review'] ) : ''; // phpcs:ignore
	$u       = wp_get_current_user();
	$cfgs    = mmmd_user_memberships( $uid );
	$defname = trim( $u->first_name . ( $u->last_name ? ' ' . strtoupper( substr( $u->last_name, 0, 1 ) ) . '.' : '' ) );
	ob_start();
	?>
	<div class="mmw">
	<style>
	.mmw{--teal:#397E83;--aqua:#77CDD0;--pink:#F297AE;--ink:#3f4a4b;max-width:900px;margin:0 auto 40px;font-family:Outfit,sans-serif;color:var(--ink);font-size:16px}
	.mmw *{box-sizing:border-box}
	.mmw-lead{text-align:center;color:#6b7b7b;font-size:17px;margin:0 auto 26px;max-width:600px}
	.mmw-credit{display:flex;align-items:center;gap:18px;background:#EEF8F8;border-radius:16px;padding:20px 22px;margin:0 0 22px}
	.mmw-credit b{font-size:34px;color:var(--teal);line-height:1}
	.mmw-card{background:#fff;border:1px solid #e8ecec;border-radius:16px;padding:24px;margin:0 0 22px}
	.mmw-card h2{font-family:Outfit,sans-serif!important;font-size:22px!important;font-weight:600!important;color:var(--ink)!important;margin:0 0 6px!important}
	.mmw-card p{margin:0 0 14px;color:#5b6b6b;line-height:1.5}
	.mmw-link{display:flex;gap:8px;flex-wrap:wrap}
	.mmw-link input{flex:1 1 260px;min-width:0;border:2px solid #DDEBEB;border-radius:10px;padding:10px 12px;font:inherit;color:var(--ink);background:#f9fbfb}
	.mmw .mmw-btn{border:0!important;border-radius:999px!important;padding:11px 20px!important;font-weight:700!important;cursor:pointer;background:var(--teal)!important;color:#fff!important;font-size:15px!important;text-transform:none!important;line-height:1.2!important}
	.mmw .mmw-btn.pink{background:var(--pink)!important}
	.mmw-row{display:flex;flex-wrap:wrap;gap:10px;margin-top:12px}
	.mmw-row a{display:inline-flex;align-items:center;gap:6px;border:2px solid #DDEBEB;border-radius:999px;padding:8px 14px;color:var(--teal);font-weight:600;text-decoration:none;font-size:14.5px}
	.mmw-row a:hover{border-color:var(--aqua)}
	.mmw-stat{font-size:14.5px;color:#6b7b7b;margin-top:12px}
	.mmw-stars{display:flex;flex-direction:row-reverse;justify-content:flex-end;gap:4px;margin:4px 0 12px}
	.mmw-stars input{position:absolute;opacity:0;width:1px;height:1px}
	.mmw-stars label{font-size:34px;line-height:1;color:#dfe5e5;cursor:pointer;transition:color .15s,transform .15s}
	.mmw-stars label:hover,.mmw-stars label:hover~label,.mmw-stars input:checked~label{color:#F2B544}
	.mmw-stars label:hover{transform:scale(1.12)}
	.mmw-stars input:focus-visible+label{outline:2px solid var(--aqua);border-radius:4px}
	.mmw textarea,.mmw .mmw-name{width:100%;border:2px solid #DDEBEB;border-radius:10px;padding:10px 12px;font:inherit;color:var(--ink)}
	.mmw textarea{min-height:120px;margin-bottom:10px}
	.mmw label.t{display:block;font-weight:600;font-size:14px;color:var(--teal);margin:4px 0 6px}
	.mmw-msg{border-radius:12px;padding:12px 14px;margin:0 0 14px;background:#fdeff3;color:#9b4660}
	.mmw-msg.ok{background:#EEF8F8;color:var(--teal)}
	.mmw-small{font-size:13.5px;color:#7a8a8a;margin:10px 0 0}
	</style>
	<p class="mmw-lead">Share the subscription with teacher friends and tell other teachers what you think. You'll earn credit that comes off your next renewal.</p>

	<div class="mmw-credit">
		<b>$<?php echo esc_html( number_format( $credit, 2 ) ); ?></b>
		<span><?php echo $credit > 0 ? 'Your reward credit. It comes off your next renewal automatically.' : 'Your reward credit. Anything you earn comes off your next renewal automatically.'; ?></span>
	</div>

	<div class="mmw-card">
		<h2>Give $<?php echo (int) MMMD_FRIEND_DISCOUNT; ?>, get a free month</h2>
		<p>When a teacher friend joins with your link, they get $<?php echo (int) MMMD_FRIEND_DISCOUNT; ?> off their first payment and you get a free month ($<?php echo esc_html( number_format( $month, 0 ) ); ?> off your next renewal). There's no limit, so every friend counts.</p>
		<div class="mmw-link">
			<input type="text" readonly value="<?php echo esc_attr( $link ); ?>" id="mmw-ref" aria-label="Your referral link" onclick="this.select()">
			<button type="button" class="mmw-btn" onclick="var i=document.getElementById('mmw-ref');(navigator.clipboard?navigator.clipboard.writeText(i.value):Promise.reject()).then(()=>{this.textContent='Copied!'},()=>{i.select();document.execCommand('copy');this.textContent='Copied!'});setTimeout(()=>{this.textContent='Copy link'},2200)">Copy link</button>
		</div>
		<div class="mmw-row">
			<a href="<?php echo esc_url( 'mailto:?subject=' . rawurlencode( 'The ELA subscription I use' ) . '&body=' . rawurlencode( "I've been using the Markers and Minions subscription for my ELA resources and thought you'd like it. If you sign up with my link you get $" . MMMD_FRIEND_DISCOUNT . " off your first payment:\n\n" . $link ) ); ?>">&#9993; Email it</a>
			<a href="<?php echo esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode( $link ) ); ?>" target="_blank" rel="noopener">Share on Facebook</a>
			<a href="<?php echo esc_url( 'sms:?&body=' . rawurlencode( "Here's the ELA subscription I use. You get $" . MMMD_FRIEND_DISCOUNT . ' off with my link: ' . $link ) ); ?>">Text it</a>
		</div>
		<p class="mmw-stat">Your code is <strong><?php echo esc_html( $code ); ?></strong> if they'd rather type it at checkout. Friends who've joined so far: <strong><?php echo (int) $count; ?></strong></p>
	</div>

	<div class="mmw-card" id="review">
		<h2>Leave a review, get $<?php echo (int) MMMD_REVIEW_REWARD; ?> off</h2>
		<?php if ( 'thanks' === $state ) : ?>
			<div class="mmw-msg ok">Thank you so much! Your $<?php echo (int) MMMD_REVIEW_REWARD; ?> credit is on your account now and comes off your next renewal automatically.</div>
		<?php elseif ( 'short' === $state ) : ?>
			<div class="mmw-msg">Could you write a little more? Even a sentence or two helps other teachers.</div>
		<?php endif; ?>
		<?php if ( $review && 'publish' === $review->post_status ) : ?>
			<p>Your review is on the subscription page. Thank you! You can update it below anytime.</p>
		<?php elseif ( $review && 'pending' === $review->post_status && 'thanks' !== $state ) : ?>
			<p>Thanks for your review! You can change it below anytime.</p>
		<?php else : ?>
			<p>Tell other teachers what you think, good or bad. Honest reviews help other teachers decide, and you get $<?php echo (int) MMMD_REVIEW_REWARD; ?> off your next renewal for any honest review, whatever you rate it.</p>
		<?php endif; ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="mmmd_review">
			<?php wp_nonce_field( 'mmmd_review' ); ?>
			<?php $cur = $review ? (int) get_post_meta( $review->ID, 'mmmd_rating', true ) : 0; ?>
			<span class="t" style="display:block;font-weight:600;font-size:14px;color:#397E83">Your rating</span>
			<div class="mmw-stars" role="radiogroup" aria-label="Your rating">
				<?php for ( $s = 5; $s >= 1; $s-- ) : ?>
					<input type="radio" name="rating" id="mmw-s<?php echo $s; ?>" value="<?php echo $s; ?>" <?php checked( $cur ? $cur : 5, $s ); ?>><label for="mmw-s<?php echo $s; ?>" title="<?php echo $s; ?> stars">&#9733;</label>
				<?php endfor; ?>
			</div>
			<label class="t" for="mmw-text">Your review</label>
			<textarea id="mmw-text" name="text" required placeholder="What do you use most? How has it helped your planning?"><?php echo $review ? esc_textarea( $review->post_content ) : ''; ?></textarea>
			<label class="t" for="mmw-name">Name to show</label>
			<input class="mmw-name" id="mmw-name" type="text" name="name" maxlength="40" value="<?php echo esc_attr( $review ? $review->post_title : $defname ); ?>">
			<p class="mmw-small">Your grade<?php echo $cfgs ? ' (' . esc_html( mmmd_grade_words( $cfgs[0]['grade'] ) ) . ')' : ''; ?> shows next to your name. Your email never shows.</p>
			<p style="margin:14px 0 0"><button class="mmw-btn pink" type="submit"><?php echo $review ? 'Update my review' : 'Send my review'; ?></button></p>
		</form>
	</div>
	</div>
	<?php
	return ob_get_clean();
} );

add_filter( 'wp_robots', function ( $robots ) {
	if ( is_page( 'subscriber-rewards' ) ) {
		$robots['noindex']  = true;
		$robots['nofollow'] = true;
	}
	return $robots;
} );

/* Account menu link */
add_filter( 'woocommerce_account_menu_items', function ( $items ) {
	$uid = get_current_user_id();
	if ( ! get_page_by_path( 'subscriber-rewards' ) || ! $uid || ! ( user_can( $uid, 'manage_woocommerce' ) || mmmd_user_memberships( $uid ) ) ) {
		return $items;
	}
	$new = array();
	foreach ( $items as $k => $v ) {
		$new[ $k ] = $v;
		if ( 'mmmd-tools' === $k ) {
			$new['mmmd-rewards'] = 'Rewards';
		}
	}
	if ( ! isset( $new['mmmd-rewards'] ) ) {
		$new['mmmd-rewards'] = 'Rewards';
	}
	return $new;
}, 50 );
add_filter( 'woocommerce_get_endpoint_url', function ( $url, $endpoint ) {
	return 'mmmd-rewards' === $endpoint ? mmmd_rewards_url() : $url;
}, 10, 2 );

/* Small banner under the account tiles */
function mmmd_rewards_banner_html( $uid ) {
	if ( ! get_page_by_path( 'subscriber-rewards' ) ) {
		return '';
	}
	$credit = mmmd_credit( $uid );
	return '<a class="mm-rew-banner" href="' . esc_url( mmmd_rewards_url() ) . '" style="display:flex;align-items:center;gap:14px;flex:0 0 100%;width:100%;box-sizing:border-box;background:#fdeff3;border-radius:14px;padding:16px 20px;margin:0 0 26px;text-decoration:none!important;color:#3f4a4b;font-family:Outfit,sans-serif;font-size:16px">'
		. '<span style="font-size:26px" aria-hidden="true">&#127873;</span><span style="flex:1"><b style="color:#d9708c">Earn a free month</b> for every teacher friend who joins, and $' . (int) MMMD_REVIEW_REWARD . ' off for leaving a review.' . ( $credit > 0 ? ' You have <b>$' . esc_html( number_format( $credit, 2 ) ) . '</b> in credit.' : '' ) . '</span><span style="font-weight:700;color:#397E83;white-space:nowrap">Rewards &rarr;</span></a>';
}

/* ---- Admin: WooCommerce > Subscriber Reviews ------------------------------ */

add_action( 'admin_menu', function () {
	$pending = count( get_posts( array( 'post_type' => 'mmmd_review', 'post_status' => 'pending', 'posts_per_page' => -1, 'fields' => 'ids' ) ) );
	add_submenu_page( 'woocommerce', 'Subscriber Reviews', 'Subscriber Reviews' . ( $pending ? ' <span class="awaiting-mod">' . $pending . '</span>' : '' ), 'manage_woocommerce', 'mmmd-reviews', 'mmmd_reviews_admin' );
}, 60 );

add_action( 'admin_post_mmmd_review_admin', function () {
	if ( ! current_user_can( 'manage_woocommerce' ) || ! check_admin_referer( 'mmmd_review_admin' ) ) {
		wp_die( 'Not allowed' );
	}
	$id = isset( $_POST['id'] ) ? (int) $_POST['id'] : 0;
	$do = isset( $_POST['do'] ) ? sanitize_key( $_POST['do'] ) : '';
	$r  = $id ? get_post( $id ) : null;
	if ( $r && 'mmmd_review' === $r->post_type ) {
		if ( 'approve' === $do ) {
			wp_update_post( array( 'ID' => $id, 'post_status' => 'publish' ) );
		} elseif ( 'hide' === $do ) {
			wp_update_post( array( 'ID' => $id, 'post_status' => 'draft' ) );
		} elseif ( 'delete' === $do ) {
			wp_delete_post( $id, true );
		}
		mmmd_eng_purge();
	}
	wp_safe_redirect( admin_url( 'admin.php?page=mmmd-reviews&done=1' ) );
	exit;
} );

add_action( 'admin_post_mmmd_engage_save', function () {
	if ( ! current_user_can( 'manage_woocommerce' ) || ! check_admin_referer( 'mmmd_engage_save' ) ) {
		wp_die( 'Not allowed' );
	}
	$o        = get_option( 'mmmd_engage', array() );
	$o        = is_array( $o ) ? $o : array();
	$o['seq'] = isset( $_POST['seq'] ) ? (int) $_POST['seq'] : 0;
	update_option( 'mmmd_engage', $o, false );
	wp_safe_redirect( admin_url( 'admin.php?page=mmmd-reviews&saved=1' ) );
	exit;
} );

function mmmd_reviews_admin() {
	$btn = function ( $id, $do, $label, $cls = 'button' ) {
		return '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" style="display:inline">' . wp_nonce_field( 'mmmd_review_admin', '_wpnonce', true, false ) . '<input type="hidden" name="action" value="mmmd_review_admin"><input type="hidden" name="id" value="' . (int) $id . '"><input type="hidden" name="do" value="' . esc_attr( $do ) . '"><button class="' . esc_attr( $cls ) . '"' . ( 'delete' === $do ? ' onclick="return confirm(\'Delete this review for good?\')"' : '' ) . '>' . esc_html( $label ) . '</button></form> ';
	};
	echo '<div class="wrap"><h1>Subscriber Reviews</h1>';
	echo '<p>Teachers get $' . (int) MMMD_REVIEW_REWARD . ' off their next renewal as soon as they send their first review, whether or not you approve it. Approve a review and it shows on the subscription page right away. Anything you don\'t approve just stays private.</p>';
	foreach ( array( 'pending' => 'New (not on the sales page)', 'publish' => 'Live on the subscription page', 'draft' => 'Kept private' ) as $st => $label ) {
		$list = get_posts( array( 'post_type' => 'mmmd_review', 'post_status' => $st, 'posts_per_page' => -1 ) );
		echo '<h2>' . esc_html( $label ) . ' (' . count( $list ) . ')</h2>';
		if ( ! $list ) {
			echo '<p style="color:#777">None.</p>';
			continue;
		}
		echo '<table class="widefat striped"><thead><tr><th style="width:120px">Rating</th><th>Review</th><th style="width:200px">Teacher</th><th style="width:220px"></th></tr></thead><tbody>';
		foreach ( $list as $r ) {
			$u = get_userdata( $r->post_author );
			echo '<tr><td style="color:#F2B544;font-size:18px">' . str_repeat( '&#9733;', (int) get_post_meta( $r->ID, 'mmmd_rating', true ) ) . '</td><td>' . nl2br( esc_html( $r->post_content ) ) . '</td><td><strong>' . esc_html( $r->post_title ) . '</strong><br>' . esc_html( $u ? $u->user_email : '' ) . '<br>' . esc_html( mmmd_grade_words( (string) get_post_meta( $r->ID, 'mmmd_grade', true ) ) ) . '</td><td>';
			if ( 'publish' !== $st ) {
				echo $btn( $r->ID, 'approve', 'Approve', 'button button-primary' ); // phpcs:ignore
			}
			if ( 'draft' !== $st ) {
				echo $btn( $r->ID, 'hide', 'publish' === $st ? 'Take off sales page' : 'Keep private' ); // phpcs:ignore
			}
			echo $btn( $r->ID, 'delete', 'Delete', 'button-link-delete button-link' ); // phpcs:ignore
			echo '</td></tr>';
		}
		echo '</tbody></table>';
	}
	echo '<h2 style="margin-top:34px">Rewards and emails</h2>';
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	wp_nonce_field( 'mmmd_engage_save' );
	echo '<input type="hidden" name="action" value="mmmd_engage_save"><p><label>Kit sequence ID for new subscribers <input type="number" name="seq" value="' . (int) mmmd_eng( 'seq' ) . '"></label> <button class="button">Save</button></p></form>';
	echo '<p>New subscribers are added to that Kit sequence and tagged <strong>Subscriber: Active</strong>, plus their path and plan. When they cancel they get <strong>Subscriber: Canceled</strong> instead.</p>';
	$log = get_option( 'mmmd_eng_log', array() );
	echo '<h3>Recent activity</h3><table class="widefat striped"><tbody>';
	if ( ! $log ) {
		echo '<tr><td style="color:#777">Nothing yet.</td></tr>';
	}
	foreach ( array_slice( (array) $log, 0, 60 ) as $l ) {
		echo '<tr><td style="width:170px">' . esc_html( wp_date( 'M j, g:i a', $l['t'] ) ) . '</td><td>' . esc_html( $l['m'] ) . '</td></tr>';
	}
	echo '</tbody></table></div>';
}

/* ---- Rating points (shop credits) for subscribers -------------------------
 * Subscribers don't buy single resources, so any rating points they have move into their
 * subscription credit (20 points = $1), and the points box is hidden for them.
 */
function mmmd_points_to_credit( $uid ) {
	$pts = (int) get_user_meta( $uid, 'mm_points', true );
	if ( $pts <= 0 || user_can( $uid, 'manage_woocommerce' ) || ! mmmd_eng_active_cfgs( $uid ) ) {
		return;
	}
	$per = defined( 'MM_PTS_PER_DOLLAR' ) ? MM_PTS_PER_DOLLAR : 20;
	update_user_meta( $uid, 'mm_points', 0 );
	mmmd_credit_add( $uid, round( $pts / $per, 2 ), $pts . ' rating points moved to subscription credit' );
}
add_action( 'woocommerce_subscription_status_active', function ( $sub ) {
	if ( $sub->get_user_id() ) {
		wp_schedule_single_event( time() + 15, 'mmmd_points_move', array( $sub->get_user_id() ) );
	}
}, 30 );
add_action( 'mmmd_points_move', 'mmmd_points_to_credit' );
add_action( 'template_redirect', function () {
	$uid = get_current_user_id();
	if ( $uid && ( is_account_page() || is_page( 'subscriber-rewards' ) ) ) {
		mmmd_points_to_credit( $uid );
	}
} );
add_action( 'wp_head', function () {
	$uid = get_current_user_id();
	if ( $uid && ! user_can( $uid, 'manage_woocommerce' ) && mmmd_user_memberships( $uid ) ) {
		echo '<style>.mm-pts-box,.mm-pts-note{display:none!important}</style>';
	}
} );
