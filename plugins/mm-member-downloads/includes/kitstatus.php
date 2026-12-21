<?php
/**
 * Kit subscriber status (added Dec 21 2026, v2.9.48).
 *
 * One function decides a teacher's Kit status from their real grade subscriptions, and every
 * subscription event runs it, so the tags always match what actually happened:
 *
 *   In trial ............ Free Trial on. Subscriber: Active, Canceled and plan tags off.
 *   Joined .............. Free Trial off, Active on, Canceled off, plan tags = current plan only,
 *                         trial_status "paid" (only if they came from a trial).
 *   Trial ended, no join  Free Trial off, Canceled on, Active off, plan tags off, trial_status "ended".
 *   Paid, then cancelled  Active off, Canceled on, plan tags off, trial_status stays "paid".
 *   Paid but on hold .... (paused, or a renewal payment failed) only Free Trial comes off.
 *
 * Canceled + trial_status "ended" is the "never joined" group. Only that group is put into the Kit
 * sequence "WINBACK - Canceled Trial Check In", from here. (The Kit rule that used to start it for
 * anyone tagged Subscriber: Canceled, paying members included, was switched off Dec 21 2026.)
 *
 * This replaces the Kit tagging that used to live in engage.php and the WPCode snippet
 * 40399 "Free Trial emails with Kit" (that snippet must be switched off when this goes live,
 * or trial starts are sent to Kit twice).
 *
 * Uses the Kit connection from the Wishlist snippet (mm_wl_kit). Tag ids are fixed here on purpose
 * so nothing can ever create a new tag.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const MMMD_KIT_TAG = array(
	'trial'      => 24372394, // Free Trial
	'active'     => 24341195, // Subscriber: Active
	'canceled'   => 24341198, // Subscriber: Canceled
	'monthly'    => 24341201, // Subscriber: Monthly
	'annual'     => 24372973, // Subscriber: Annual
	'complete'   => 24341200, // Subscriber: Benchmark Complete
	'essentials' => 24806143, // Subscriber: ELA Essentials
);
const MMMD_KIT_TRIAL_SEQ   = 2920765; // Kit sequence: TRIAL - 3 Day Free Trial
const MMMD_KIT_WINBACK_SEQ = 2942978; // Kit sequence: WINBACK - Canceled Trial Check In (never joined only)

/* ---- Reading the truth from WooCommerce ---------------------------------- */

// Started as a free trial (either marker: the plugin's, the old snippet's, or the card trial flag).
function mmmd_kit_was_trial( $sub ) {
	if ( $sub->get_meta( '_mmmd_trial' ) || $sub->get_meta( '_mm_trial' ) || $sub->get_meta( '_mmmd_trial_card' ) ) {
		return true;
	}
	$parent = $sub->get_parent();
	return $parent && $parent->get_meta( '_mmmd_trial' );
}

// Has at least one real payment (sign up, renewal or switch order over $0).
function mmmd_kit_sub_paid( $sub ) {
	foreach ( $sub->get_related_orders( 'all', array( 'parent', 'renewal', 'switch' ) ) as $o ) {
		if ( $o && $o->is_paid() && (float) $o->get_total() > 0 ) {
			return true;
		}
	}
	return false;
}

/**
 * The teacher's status right now.
 * Returns null when they have no grade subscription worth reporting (for example an unpaid pending order).
 */
function mmmd_kit_state( $uid ) {
	if ( ! $uid || ! function_exists( 'wcs_get_users_subscriptions' ) ) {
		return null;
	}
	$had_trial = false;
	$ever_paid = false;
	$on_hold   = false;
	$in_trial  = null;
	$current   = array();
	$emails    = array();
	foreach ( wcs_get_users_subscriptions( $uid ) as $sub ) {
		$cfg = mmmd_eng_sub_cfg( $sub );
		if ( ! $cfg ) {
			continue;
		}
		$was_trial = mmmd_kit_was_trial( $sub );
		$paid      = mmmd_kit_sub_paid( $sub );
		$had_trial = $had_trial || $was_trial;
		$ever_paid = $ever_paid || $paid;
		if ( $sub->get_billing_email() ) {
			$emails[] = strtolower( $sub->get_billing_email() );
		}
		if ( $sub->has_status( array( 'active', 'pending-cancel' ) ) ) {
			if ( $was_trial && ! $paid ) {
				$in_trial = $sub; // Still inside the free trial.
			} else {
				$current[] = $cfg; // Paying (or a plan Toluca gave them for free).
			}
		} elseif ( $sub->has_status( 'on-hold' ) && $paid ) {
			$on_hold = true;
		}
	}
	if ( $current ) {
		$state = 'active';
	} elseif ( $on_hold ) {
		$state = 'hold';
	} elseif ( $in_trial ) {
		$state = 'trial';
	} elseif ( $ever_paid ) {
		$state = 'canceled';
	} elseif ( $had_trial ) {
		$state = 'ended';
	} else {
		return null;
	}

	// Tags: true = should have it, false = should not, missing = leave alone.
	$plans = array( 'monthly' => false, 'annual' => false, 'complete' => false, 'essentials' => false );
	foreach ( $current as $cfg ) {
		$plans[ 'annual' === $cfg['plan'] ? 'annual' : 'monthly' ]           = true;
		$plans[ 'essentials' === $cfg['tier'] ? 'essentials' : 'complete' ] = true;
	}
	$ts = null;
	switch ( $state ) {
		case 'active':
			$tags = array( 'trial' => false, 'active' => true, 'canceled' => false ) + $plans;
			$ts   = $had_trial ? 'paid' : null;
			break;
		case 'hold':
			$tags = array( 'trial' => false );
			$ts   = $had_trial ? 'paid' : null;
			break;
		case 'trial':
			$tags = array( 'trial' => true, 'active' => false, 'canceled' => false ) + $plans;
			break;
		case 'canceled':
			$tags = array( 'trial' => false, 'active' => false, 'canceled' => true ) + $plans;
			$ts   = $had_trial ? 'paid' : null;
			break;
		default: // ended
			$tags = array( 'trial' => false, 'active' => false, 'canceled' => true ) + $plans;
			$ts   = 'ended';
	}
	return array(
		'state'        => $state,
		'tags'         => $tags,
		'trial_status' => $ts,
		'trial_sub'    => $in_trial,
		'emails'       => array_values( array_unique( $emails ) ),
	);
}

/* ---- Writing it to Kit --------------------------------------------------- */

function mmmd_kit_ready() {
	return function_exists( 'mm_wl_kit' ) && function_exists( 'mm_wl_kit_find' ) && function_exists( 'mm_wl_kit_auth' ) && mm_wl_kit_auth();
}

/**
 * Make Kit match the site for one teacher. Only touches tags that need changing, so a tag that is
 * already there is never added again (adding it again could re-start a Kit rule).
 * $dry = true only reports what would change.
 */
function mmmd_kit_sync( $uid, $dry = false ) {
	$out = array();
	$u   = get_userdata( $uid );
	if ( ! $u || user_can( $uid, 'manage_woocommerce' ) || ! mmmd_kit_ready() ) {
		return $out;
	}
	$want = mmmd_kit_state( $uid );
	if ( ! $want ) {
		return $out;
	}
	// The account email plus any billing email used on a subscription (older code used either one).
	$emails = array_values( array_unique( array_merge( array( strtolower( $u->user_email ) ), $want['emails'] ) ) );
	$found  = false;
	foreach ( $emails as $email ) {
		$kit = mm_wl_kit_find( $email );
		if ( ! $kit ) {
			continue;
		}
		$found  = true;
		$live   = 'active' === $kit['state'];
		$have   = array();
		$tagres = mm_wl_kit( 'GET', 'subscribers/' . (int) $kit['id'] . '/tags?per_page=1000' );
		if ( null === $tagres ) {
			mmmd_eng_log( 'Kit status: could not read tags for ' . $email . ', skipped' );
			continue;
		}
		foreach ( (array) ( isset( $tagres['tags'] ) ? $tagres['tags'] : array() ) as $t ) {
			$have[ (int) $t['id'] ] = true;
		}
		foreach ( $want['tags'] as $key => $on ) {
			$id = MMMD_KIT_TAG[ $key ];
			if ( $on && empty( $have[ $id ] ) && $live ) {
				$out[] = $email . ': add ' . $key;
				if ( ! $dry ) {
					mm_wl_kit( 'POST', 'tags/' . $id . '/subscribers', array( 'email_address' => $email ) );
				}
			} elseif ( ! $on && ! empty( $have[ $id ] ) ) {
				$out[] = $email . ': remove ' . $key;
				if ( ! $dry ) {
					mm_wl_kit( 'DELETE', 'tags/' . $id . '/subscribers/' . (int) $kit['id'] );
				}
			}
		}
		// Never joined: start the trial check-in emails, once, at the moment they first become Canceled.
		if ( ! $dry && 'ended' === $want['state'] && $live && empty( $have[ MMMD_KIT_TAG['canceled'] ] ) && ! get_user_meta( $uid, 'mmmd_kit_winback', true ) ) {
			$ok = mm_wl_kit( 'POST', 'sequences/' . MMMD_KIT_WINBACK_SEQ . '/subscribers', array( 'email_address' => $email ) );
			if ( null !== $ok ) {
				update_user_meta( $uid, 'mmmd_kit_winback', time() );
				$out[] = $email . ': started WINBACK - Canceled Trial Check In';
			}
		}
		$cur_ts = isset( $kit['fields']['trial_status'] ) ? (string) $kit['fields']['trial_status'] : '';
		if ( $want['trial_status'] && $cur_ts !== $want['trial_status'] ) {
			$out[] = $email . ': trial_status ' . ( $cur_ts ? $cur_ts : '(blank)' ) . ' to ' . $want['trial_status'];
			if ( ! $dry ) {
				// PUT updates the field without touching whether they are subscribed.
				mm_wl_kit( 'PUT', 'subscribers/' . (int) $kit['id'], array( 'fields' => array( 'trial_status' => $want['trial_status'] ) ) );
			}
		}
		// Welcome emails for brand new members (never for trials, and never for someone who unsubscribed).
		if ( ! $dry && 'active' === $want['state'] && $live ) {
			mmmd_kit_onboarding_seq( $uid, $email );
		}
	}
	// Not in Kit at all yet: add them only if they are a member right now (same as before).
	if ( ! $found && ! $dry && 'active' === $want['state'] ) {
		$made = mm_wl_kit( 'POST', 'subscribers', array( 'email_address' => $u->user_email, 'first_name' => $u->first_name ) );
		if ( $made && ! empty( $made['subscriber'] ) ) {
			return mmmd_kit_sync( $uid, false );
		}
	}
	if ( $out && ! $dry ) {
		mmmd_eng_log( 'Kit status ' . $want['state'] . ': ' . implode( '; ', $out ) );
	}
	return $out;
}

function mmmd_kit_onboarding_seq( $uid, $email ) {
	$seq = (int) mmmd_eng( 'seq' );
	if ( ! $seq || get_user_meta( $uid, 'mmmd_eng_seq', true ) ) {
		return;
	}
	$ok = mm_wl_kit( 'POST', 'sequences/' . $seq . '/subscribers', array( 'email_address' => $email ) );
	if ( null !== $ok ) {
		update_user_meta( $uid, 'mmmd_eng_seq', time() );
		mmmd_eng_log( $email . ' started the subscriber emails' );
	}
}

/* ---- When to run it ------------------------------------------------------ */

// Runs in the background a few seconds later. WordPress drops duplicates, so several events
// for the same teacher in a row only sync once.
function mmmd_kit_queue( $uid ) {
	if ( $uid && ! wp_next_scheduled( 'mmmd_kit_sync', array( (int) $uid ) ) ) {
		wp_schedule_single_event( time() + 15, 'mmmd_kit_sync', array( (int) $uid ) );
	}
}
add_action( 'mmmd_kit_sync', function ( $uid ) {
	mmmd_kit_sync( (int) $uid );
} );

// Any status change: trial cancelled, trial ended on hold, cancelled, expired, paused, reactivated.
add_action( 'woocommerce_subscription_status_updated', function ( $sub ) {
	if ( mmmd_eng_sub_cfg( $sub ) ) {
		mmmd_kit_queue( $sub->get_user_id() );
	}
}, 20 );

// A payment went through. This is the one that catches a trial rolling into the paid plan,
// because the subscription stays "active" so no status change fires.
add_action( 'woocommerce_subscription_payment_complete', function ( $sub ) {
	if ( mmmd_eng_sub_cfg( $sub ) ) {
		mmmd_kit_queue( $sub->get_user_id() );
	}
}, 30 );

// Plan switches (monthly to annual, Essentials to Complete) change the plan tags.
add_action( 'woocommerce_subscriptions_switch_completed', function ( $order ) {
	if ( $order && $order->get_customer_id() ) {
		mmmd_kit_queue( $order->get_customer_id() );
	}
} );

/* ---- Trial start (moved here from WPCode snippet 40399) ------------------- */

function mmmd_kit_trial_item( $sub ) {
	foreach ( $sub->get_items() as $it ) {
		$name = $it->get_name();
		if ( false !== stripos( $name, 'Benchmark Complete' ) || false !== stripos( $name, 'ELA Essentials' ) ) {
			return array( 'pid' => $it->get_product_id(), 'name' => $name );
		}
	}
	return null;
}

add_action( 'woocommerce_checkout_subscription_created', function ( $sub, $order ) {
	if ( ! mmmd_kit_trial_item( $sub ) ) {
		return;
	}
	$is_trial = $sub->get_time( 'trial_end' ) > time() || ( $order && 0.0 === (float) $order->get_total() && ! $order->get_coupon_codes() );
	if ( ! $is_trial ) {
		return;
	}
	$sub->update_meta_data( '_mm_trial', 1 );
	$sub->save();
	wp_schedule_single_event( time() + 5, 'mmmd_kit_trial_start', array( $sub->get_id() ) );
}, 20, 2 );

add_action( 'mmmd_kit_trial_start', function ( $sid ) {
	if ( ! mmmd_kit_ready() || ! function_exists( 'wcs_get_subscription' ) ) {
		return;
	}
	$sub  = wcs_get_subscription( $sid );
	$item = $sub ? mmmd_kit_trial_item( $sub ) : null;
	if ( ! $item ) {
		return;
	}
	// This runs on a timer, so the teacher may already have cancelled. Only add live trials.
	if ( ! $sub->has_status( array( 'active' ) ) ) {
		$sub->add_order_note( 'Free trial: not added to Kit trial emails because the trial was already cancelled.' );
		return;
	}
	preg_match( '/Grade (\d)/', $item['name'], $m );
	$grade  = isset( $m[1] ) ? $m[1] : '';
	$path   = false !== stripos( $item['name'], 'Essentials' ) ? 'ELA Essentials' : 'Benchmark Complete';
	$keep   = add_query_arg( array( 'add-to-cart' => $item['pid'], 'utm_source' => 'kit', 'utm_medium' => 'email', 'utm_campaign' => 'free_trial' ), wc_get_checkout_url() );
	$spiral = $grade ? home_url( '/product/daily-spiral-review-grade-' . $grade . '/' ) : home_url( '/daily-spiral-review/' );
	$email  = $sub->get_billing_email();
	mm_wl_kit( 'POST', 'subscribers', array(
		'email_address' => $email,
		'first_name'    => $sub->get_billing_first_name(),
		'fields'        => array(
			'trial_keep_link'   => $keep,
			'trial_grade'       => $grade,
			'trial_path'        => $path,
			'trial_status'      => $sub->get_meta( '_mmmd_trial_card' ) ? 'card' : 'trial',
			'trial_spiral_link' => $spiral,
		),
	) );
	mm_wl_kit( 'POST', 'tags/' . MMMD_KIT_TAG['trial'] . '/subscribers', array( 'email_address' => $email ) );
	mm_wl_kit( 'POST', 'sequences/' . MMMD_KIT_TRIAL_SEQ . '/subscribers', array( 'email_address' => $email ) );
	$sub->add_order_note( 'Free trial: added to Kit trial emails.' );
	// Takes off anything left over from an earlier visit (old Canceled, Active or plan tags).
	mmmd_kit_queue( $sub->get_user_id() );
} );

/* ---- A trial teacher buys a plan outright: close the trial (also from snippet 40399) ---- */

add_action( 'woocommerce_subscription_payment_complete', function ( $sub ) {
	if ( mmmd_kit_was_trial( $sub ) || ! mmmd_kit_trial_item( $sub ) ) {
		return;
	}
	$cid = $sub->get_customer_id();
	if ( ! $cid ) {
		return;
	}
	foreach ( wcs_get_users_subscriptions( $cid ) as $s ) {
		if ( $s->get_id() === $sub->get_id() || ! mmmd_kit_was_trial( $s ) ) {
			continue;
		}
		if ( $s->has_status( array( 'active', 'on-hold', 'pending' ) ) && ! mmmd_kit_sub_paid( $s ) ) {
			$s->update_status( 'cancelled', 'Trial replaced by paid subscription #' . $sub->get_id() . '.' );
		}
	}
	// The status sync above turns them into Subscriber: Active with trial_status "paid".
}, 20 );
