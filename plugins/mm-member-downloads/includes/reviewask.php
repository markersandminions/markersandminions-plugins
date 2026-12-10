<?php
/**
 * Review request email, sent 24 hours after an order is completed.
 * Each product gets a row of stars. Tapping a star opens a small page with that rating already
 * filled in, where they can add a sentence and post. (Email security scanners open every link
 * in an email, so a tap in the email never posts a rating by itself.)
 * Off until switched on at WooCommerce > Review emails.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MMMD_RASK_MIN', 20 ); // characters of writing required with a rating

function mmmd_rask_on() {
	return 'yes' === get_option( 'mmmd_rask_on', 'no' );
}

function mmmd_rask_key( $order_id, $pid ) {
	return substr( hash_hmac( 'sha256', $order_id . '|' . $pid, wp_salt( 'auth' ) . 'mmrask' ), 0, 24 );
}

function mmmd_rask_stop_key( $email ) {
	return substr( hash_hmac( 'sha256', strtolower( $email ), wp_salt( 'auth' ) . 'mmstop' ), 0, 24 );
}

function mmmd_rask_log( $msg ) {
	$log = get_option( 'mmmd_rask_log', array() );
	$log = is_array( $log ) ? $log : array();
	array_unshift( $log, array( 't' => time(), 'm' => $msg ) );
	update_option( 'mmmd_rask_log', array_slice( $log, 0, 150 ), false );
}

/* The customer's existing review of a product, if any. */
function mmmd_rask_existing( $pid, $email ) {
	$c = get_comments( array( 'post_id' => $pid, 'author_email' => $email, 'type' => 'review', 'number' => 1, 'status' => 'all' ) );
	return $c ? $c[0] : null;
}

/* The customer's account (guest orders match by email). */
function mmmd_rask_uid( $order ) {
	$uid = (int) $order->get_customer_id();
	if ( ! $uid ) {
		$u   = get_user_by( 'email', $order->get_billing_email() );
		$uid = $u ? (int) $u->ID : 0;
	}
	return $uid;
}

/* Rating points they'd earn for rating this product (same rules as the Rating Points snippet). */
function mmmd_rask_pts( $order, $pid ) {
	$uid = mmmd_rask_uid( $order );
	if ( ! $uid || ! function_exists( 'mm_pts_add' ) ) {
		return 0;
	}
	$done = get_user_meta( $uid, 'mm_points_rated', true );
	if ( is_array( $done ) && in_array( (int) $pid, $done, true ) ) {
		return 0;
	}
	$paid = 0;
	foreach ( $order->get_items() as $it ) {
		if ( (int) $it->get_product_id() === (int) $pid ) {
			$paid = max( $paid, (float) $it->get_total() );
		}
	}
	if ( $paid <= 0 ) {
		return 0;
	}
	$min = defined( 'MM_PTS_MIN' ) ? MM_PTS_MIN : 10;
	return max( $min, (int) round( $paid ) );
}

function mmmd_rask_per() {
	return defined( 'MM_PTS_PER_DOLLAR' ) ? MM_PTS_PER_DOLLAR : 20;
}

/* Products in the order worth asking about (max 4). */
function mmmd_rask_products( $order ) {
	$out   = array();
	$email = $order->get_billing_email();
	foreach ( $order->get_items() as $item ) {
		$p = $item->get_product();
		if ( ! $p ) {
			continue;
		}
		$pid = $p->get_parent_id() ? $p->get_parent_id() : $p->get_id();
		$pp  = wc_get_product( $pid );
		if ( ! $pp || isset( $out[ $pid ] ) || ! $pp->get_reviews_allowed() || 'publish' !== $pp->get_status() ) {
			continue;
		}
		if ( class_exists( 'WC_Subscriptions_Product' ) && WC_Subscriptions_Product::is_subscription( $pp ) ) {
			continue; // Subscribers have their own review card.
		}
		if ( mmmd_rask_existing( $pid, $email ) ) {
			continue;
		}
		$out[ $pid ] = $pp;
		if ( count( $out ) >= 4 ) {
			break;
		}
	}
	return $out;
}

/* Schedule the ask when an order completes. */
add_action( 'woocommerce_order_status_completed', function ( $order_id ) {
	$order = wc_get_order( $order_id );
	if ( ! $order || $order->get_meta( '_mmmd_rask' ) ) {
		return;
	}
	if ( function_exists( 'wcs_order_contains_renewal' ) && wcs_order_contains_renewal( $order ) ) {
		return;
	}
	$order->update_meta_data( '_mmmd_rask', 'scheduled' );
	$order->save();
	if ( function_exists( 'as_schedule_single_action' ) ) {
		as_schedule_single_action( time() + DAY_IN_SECONDS, 'mmmd_rask_send', array( 'order_id' => (int) $order_id ), 'mmmd' );
	}
} );

add_action( 'mmmd_rask_send', function ( $order_id ) {
	mmmd_rask_send( (int) $order_id );
} );

function mmmd_rask_send( $order_id, $test_to = '' ) {
	$order = wc_get_order( $order_id );
	if ( ! $order ) {
		return 'no order';
	}
	if ( ! $test_to ) {
		if ( ! mmmd_rask_on() ) {
			$order->update_meta_data( '_mmmd_rask', 'skipped (emails off)' );
			$order->save();
			return 'off';
		}
		if ( ! $order->has_status( 'completed' ) ) {
			return 'not completed';
		}
		$stop = (array) get_option( 'mmmd_rask_stop', array() );
		if ( in_array( strtolower( $order->get_billing_email() ), $stop, true ) ) {
			$order->update_meta_data( '_mmmd_rask', 'skipped (opted out)' );
			$order->save();
			return 'opted out';
		}
	}
	$prods = mmmd_rask_products( $order );
	if ( ! $prods ) {
		if ( ! $test_to ) {
			$order->update_meta_data( '_mmmd_rask', 'skipped (nothing to review)' );
			$order->save();
		}
		return 'nothing to review';
	}
	$first = trim( $order->get_billing_first_name() );
	$names = array_values( array_map( function ( $p ) {
		return $p->get_name();
	}, $prods ) );
	$pts   = array();
	foreach ( $prods as $pid => $p ) {
		$pts[ $pid ] = mmmd_rask_pts( $order, $pid );
	}
	$total = array_sum( $pts );
	$many  = count( $prods ) > 1;
	if ( $total > 0 ) {
		$subject = $many ? "Rate your new resources and earn up to $total points" : "Rate your new resource and earn $total points";
		$heading = 'Rate it and earn points';
	} else {
		$subject = $many ? 'Rate your new resources from Markers and Minions' : 'Rate your new resource from Markers and Minions';
		$heading = 'How is it going?';
	}

	$rows = '';
	foreach ( $prods as $pid => $p ) {
		$img   = wp_get_attachment_image_url( $p->get_image_id(), 'woocommerce_thumbnail' );
		$stars = '';
		for ( $r = 1; $r <= 5; $r++ ) {
			$url    = add_query_arg( array( 'action' => 'mmmd_rate', 'o' => $order_id, 'p' => $pid, 'r' => $r, 'k' => mmmd_rask_key( $order_id, $pid ), 'x' => $test_to ? 1 : null ), admin_url( 'admin-post.php' ) );
			$stars .= '<a href="' . esc_url( $url ) . '" style="color:#F5B301;font-size:38px;line-height:44px;text-decoration:none;padding:0 2px;" title="' . $r . ' star' . ( $r > 1 ? 's' : '' ) . '">&#9733;</a>';
		}
		$rows .= '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #eadfd9;border-radius:12px;margin:0 0 14px;"><tr>'
			. ( $img ? '<td width="96" style="padding:12px;vertical-align:top;"><img src="' . esc_url( $img ) . '" width="84" alt="" style="display:block;border-radius:8px;"></td>' : '' )
			. '<td style="padding:12px 12px 12px 0;vertical-align:top;"><div style="font-weight:600;font-size:15px;line-height:1.35;color:#2f3a3b;margin-bottom:4px;">' . esc_html( $p->get_name() ) . '</div>'
			. '<div style="white-space:nowrap;">' . $stars . '</div><div style="font-size:13px;color:#5d6566;">' . ( $pts[ $pid ] ? '<b style="color:#2f8f94;">Tap a star to earn ' . (int) $pts[ $pid ] . ' points</b>' : 'Tap a star' ) . '</div></td></tr></table>';
	}
	$stop_url = add_query_arg( array( 'action' => 'mmmd_rate_stop', 'e' => rawurlencode( $order->get_billing_email() ), 'k' => mmmd_rask_stop_key( $order->get_billing_email() ) ), admin_url( 'admin-post.php' ) );

	$html  = '<p>Hi' . ( $first ? ' ' . esc_html( $first ) : '' ) . ',</p>';
	$html .= '<p>Thanks so much for grabbing ' . ( 1 === count( $names ) ? esc_html( $names[0] ) : 'your resources' ) . ' yesterday! Would you tap a star and add a sentence or two about how it\'s going? It takes about a minute, and it helps other teachers so much when they\'re deciding.</p>';
	if ( $total > 0 ) {
		$html .= '<div style="background:#eefafa;border-radius:12px;padding:14px 16px;margin:0 0 16px;font-size:15px;line-height:1.5;color:#2f3a3b;"><b>You\'ll earn ' . ( $many ? 'up to ' : '' ) . (int) $total . ' points</b> (that\'s $' . number_format( $total / mmmd_rask_per(), 2 ) . '). ' . mmmd_rask_per() . ' points = $1 off your next order, or off your subscription if you subscribe. They\'re added to your account as soon as you rate.</div>';
	}
	$html .= $rows;
	$html .= '<p>Haven\'t had a chance to use it yet? No worries at all. This email will still work whenever you get to it.</p>';
	$html .= '<p>Thank you!<br>Toluca</p>';
	$html .= '<p style="font-size:12px;color:#8a8f90;margin-top:24px;"><a href="' . esc_url( $stop_url ) . '" style="color:#8a8f90;">No more review emails, please</a></p>';

	$to     = $test_to ? $test_to : $order->get_billing_email();
	$mailer = WC()->mailer();
	$ok     = $mailer->send( $to, $subject, $mailer->wrap_message( $heading, $html ) );
	if ( ! $test_to ) {
		$order->update_meta_data( '_mmmd_rask', $ok ? 'sent ' . gmdate( 'Y-m-d H:i' ) : 'failed' );
		$order->save();
		mmmd_rask_log( ( $ok ? 'Sent' : 'FAILED' ) . " to $to for order #$order_id (" . count( $prods ) . ' product' . ( count( $prods ) > 1 ? 's' : '' ) . ')' );
	} else {
		mmmd_rask_log( "Test sent to $to using order #$order_id" );
	}
	return $ok ? 'sent' : 'failed';
}

/* ---- The rating page ------------------------------------------------------ */

function mmmd_rate_page( $title, $body ) {
	nocache_headers();
	$logo = '';
	$lid  = get_theme_mod( 'custom_logo' );
	if ( $lid ) {
		$logo = '<a href="' . esc_url( home_url( '/' ) ) . '"><img src="' . esc_url( wp_get_attachment_image_url( $lid, 'medium' ) ) . '" alt="Markers and Minions" style="max-height:56px;width:auto"></a>';
	}
	header( 'Content-Type: text/html; charset=utf-8' );
	echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex"><title>' . esc_html( $title ) . '</title>'
		. '<style>body{margin:0;background:#faf6f3;font-family:Outfit,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;color:#2f3a3b}.w{max-width:520px;margin:0 auto;padding:28px 16px 48px}.top{text-align:center;margin-bottom:18px}.c{background:#fff;border-radius:18px;padding:24px 20px;box-shadow:0 2px 14px rgba(0,0,0,.06)}h1{font-size:22px;margin:0 0 6px;line-height:1.3}.pn{display:flex;gap:12px;align-items:center;margin:14px 0 6px}.pn img{width:64px;height:64px;object-fit:cover;border-radius:8px}.pn b{font-size:15px;line-height:1.35}.st{display:flex;gap:4px;margin:10px 0 2px;flex-direction:row-reverse;justify-content:flex-end}.st input{position:absolute;opacity:0;width:1px;height:1px}.st label{font-size:42px;line-height:1;color:#ddd;cursor:pointer}.st input:checked~label,.st label:hover,.st label:hover~label{color:#F5B301}.hint{font-size:13px;color:#8a8f90;margin:0 0 14px}textarea{width:100%;box-sizing:border-box;min-height:110px;border:1px solid #ddd;border-radius:10px;padding:12px;font:inherit;font-size:16px}.b{display:block;width:100%;margin-top:14px;background:#2f8f94;color:#fff;border:0;border-radius:999px;padding:14px;font:inherit;font-size:17px;font-weight:600;cursor:pointer;text-align:center;text-decoration:none}.s{font-size:14px;color:#5d6566;line-height:1.5}.q{background:#faf6f3;border-radius:10px;padding:10px 14px;margin:8px 0 10px;font-size:14px;color:#5d6566;line-height:1.45}.q ul{margin:6px 0 0;padding-left:18px}.q li{margin:2px 0}.err{background:#fdecef;color:#a33a52;border-radius:10px;padding:10px 14px;font-size:14px;margin:8px 0}</style></head><body><div class="w"><div class="top">'
		. $logo . '</div><div class="c">' . $body . '</div></div></body></html>';
	exit;
}

function mmmd_rate_check() {
	$o = isset( $_REQUEST['o'] ) ? absint( $_REQUEST['o'] ) : 0; // phpcs:ignore
	$p = isset( $_REQUEST['p'] ) ? absint( $_REQUEST['p'] ) : 0; // phpcs:ignore
	$k = isset( $_REQUEST['k'] ) ? sanitize_key( wp_unslash( $_REQUEST['k'] ) ) : ''; // phpcs:ignore
	$order = $o ? wc_get_order( $o ) : null;
	$prod  = $p ? wc_get_product( $p ) : null;
	if ( ! $order || ! $prod || ! hash_equals( mmmd_rask_key( $o, $p ), $k ) ) {
		mmmd_rate_page( 'Link expired', '<h1>Hmm, that link didn\'t work</h1><p class="s">You can still leave a review on the product page. Thank you!</p><a class="b" href="' . esc_url( home_url( '/' ) ) . '">Go to Markers and Minions</a>' );
	}
	return array( $order, $prod, $o, $p, $k );
}

function mmmd_rate_test() {
	return ! empty( $_REQUEST['x'] ); // phpcs:ignore
}

function mmmd_rate_form( $order, $prod, $o, $p, $k, $rating, $text, $note = '' ) {
	$img   = wp_get_attachment_image_url( $prod->get_image_id(), 'woocommerce_thumbnail' );
	$stars = '';
	for ( $r = 5; $r >= 1; $r-- ) {
		$stars .= '<input type="radio" name="r" id="r' . $r . '" value="' . $r . '"' . checked( $rating, $r, false ) . '><label for="r' . $r . '" title="' . $r . ' stars">&#9733;</label>';
	}
	$earn  = mmmd_rask_existing( $p, $order->get_billing_email() ) ? 0 : mmmd_rask_pts( $order, $p );
	$body  = '<h1>' . ( $note ? esc_html( $note ) : 'Almost done!' ) . '</h1>' . ( $earn ? '<p class="s"><b style="color:#2f8f94">Add a sentence or two and post to earn ' . (int) $earn . ' points.</b></p>' : '' );
	$body .= '<div class="pn">' . ( $img ? '<img src="' . esc_url( $img ) . '" alt="">' : '' ) . '<b>' . esc_html( $prod->get_name() ) . '</b></div>';
	$body .= '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="mmmd_rate_save"><input type="hidden" name="o" value="' . (int) $o . '"><input type="hidden" name="p" value="' . (int) $p . '"><input type="hidden" name="k" value="' . esc_attr( $k ) . '">' . ( mmmd_rate_test() ? '<input type="hidden" name="x" value="1">' : '' );
	$body .= '<div class="st">' . $stars . '</div><p class="hint">Tap to change your stars</p>' . ( 'Add a sentence or two, then post' === $note ? '<div class="err">Just a sentence or two about how it went is perfect. It\'s what helps other teachers the most.</div>' : '' );
	$body .= '<label for="t" class="s"><b>Tell other teachers about it</b> (a sentence or two is perfect)</label>';
	$body .= '<div class="q">Not sure what to say? Try one of these:<ul><li>How did you use it? (morning work, small groups, centers, homework...)</li><li>How did your students respond?</li><li>What did you like most, or what saved you time?</li><li>Who would you recommend it to?</li></ul></div>';
	$body .= '<textarea id="t" name="t" maxlength="2000" minlength="' . MMMD_RASK_MIN . '" required placeholder="' . esc_attr( mmmd_rask_example( $p ) ) . '">' . esc_textarea( $text ) . '</textarea>';
	$body .= '<button class="b" type="submit">Post my review</button></form>';
	mmmd_rate_page( 'Rate ' . $prod->get_name(), $body );
}

add_action( 'admin_post_mmmd_rate', 'mmmd_rate_get' );
add_action( 'admin_post_nopriv_mmmd_rate', 'mmmd_rate_get' );
function mmmd_rate_get() {
	list( $order, $prod, $o, $p, $k ) = mmmd_rate_check();
	$r   = isset( $_GET['r'] ) ? max( 1, min( 5, absint( $_GET['r'] ) ) ) : 5; // phpcs:ignore
	$old = mmmd_rask_existing( $p, $order->get_billing_email() );
	$txt = $old ? $old->comment_content : '';
	mmmd_rate_form( $order, $prod, $o, $p, $k, $r, $txt, $old ? 'Update your review' : '' );
}

add_action( 'admin_post_mmmd_rate_save', 'mmmd_rate_save' );
add_action( 'admin_post_nopriv_mmmd_rate_save', 'mmmd_rate_save' );
function mmmd_rate_save() {
	if ( 'POST' !== $_SERVER['REQUEST_METHOD'] ) { // phpcs:ignore
		wp_safe_redirect( home_url( '/' ) );
		exit;
	}
	list( $order, $prod, $o, $p, $k ) = mmmd_rate_check();
	$r = isset( $_POST['r'] ) ? absint( $_POST['r'] ) : 0; // phpcs:ignore
	$t = isset( $_POST['t'] ) ? trim( sanitize_textarea_field( wp_unslash( $_POST['t'] ) ) ) : ''; // phpcs:ignore
	if ( $r < 1 || $r > 5 ) {
		mmmd_rate_form( $order, $prod, $o, $p, $k, 0, $t, 'Pick how many stars first' );
	}
	if ( mb_strlen( $t ) < MMMD_RASK_MIN ) {
		mmmd_rate_form( $order, $prod, $o, $p, $k, $r, $t, 'Add a sentence or two, then post' );
	}
	if ( mmmd_rate_test() ) {
		mmmd_rate_page( 'Test', '<h1>This is how it looks!</h1><p class="s">Test link, so nothing was saved. A real customer would see: "Thank you so much! Your review is posted."</p><a class="b" href="' . esc_url( get_permalink( $p ) ) . '#mm-reviews">See the product page</a>' );
	}
	$email = $order->get_billing_email();
	$first = trim( $order->get_billing_first_name() );
	$last  = trim( $order->get_billing_last_name() );
	$name  = $first ? $first . ( $last ? ' ' . mb_substr( $last, 0, 1 ) . '.' : '' ) : 'Teacher';
	$old   = mmmd_rask_existing( $p, $email );
	$earn  = $old ? 0 : mmmd_rask_pts( $order, $p );
	$appr  = get_option( 'comment_moderation' ) ? 0 : 1;
	if ( $old ) {
		wp_update_comment( array( 'comment_ID' => $old->comment_ID, 'comment_content' => $t ) );
		$cid = (int) $old->comment_ID;
	} else {
		$cid = wp_insert_comment( array(
			'comment_post_ID'      => $p,
			'comment_author'       => $name,
			'comment_author_email' => $email,
			'comment_content'      => $t,
			'comment_type'         => 'review',
			'comment_approved'     => $appr,
			'user_id'              => mmmd_rask_uid( $order ),
		) );
	}
	if ( $cid ) {
		update_comment_meta( $cid, 'rating', $r );
		update_comment_meta( $cid, 'verified', 1 );
		update_comment_meta( $cid, 'mmmd_from_email', $o );
		// wp_insert_comment doesn't fire comment_post, so the Rating Points snippet won't see this. Award here.
		$uid = mmmd_rask_uid( $order );
		if ( $earn && $appr && $uid && function_exists( 'mm_pts_add' ) ) {
			$done = get_user_meta( $uid, 'mm_points_rated', true );
			$done = is_array( $done ) ? $done : array();
			if ( ! in_array( (int) $p, $done, true ) ) {
				$done[] = (int) $p;
				update_user_meta( $uid, 'mm_points_rated', $done );
				mm_pts_add( $uid, $earn, 'Rated ' . $prod->get_name() );
				if ( function_exists( 'mm_pts_email' ) ) {
					mm_pts_email( $uid, $earn, $prod->get_name() );
				}
			}
		}
		if ( class_exists( 'WC_Comments' ) ) {
			WC_Comments::clear_transients( $p );
		}
		wp_update_comment_count_now( $p );
		if ( function_exists( 'mmmd_eng_purge' ) ) {
			mmmd_eng_purge();
		}
		mmmd_rask_log( ( $old ? 'Updated' : 'New' ) . " $r star review from $email on " . $prod->get_name() . ( $t ? '' : ' (stars only)' ) );
		if ( ! $old ) {
			wp_mail( get_option( 'admin_email' ), "New $r star review: " . $prod->get_name(), "$name ($email) rated " . $prod->get_name() . " $r stars.\n\n" . ( $t ? $t : '(No comment, stars only)' ) . "\n\nSee it here: " . admin_url( 'edit.php?post_type=product&page=product-reviews' ) );
		}
	}
	$more = '';
	foreach ( $order->get_items() as $item ) {
		$ip = $item->get_product();
		if ( ! $ip ) {
			continue;
		}
		$ipid = $ip->get_parent_id() ? $ip->get_parent_id() : $ip->get_id();
		$ipp  = wc_get_product( $ipid );
		if ( $ipid === $p || ! $ipp || ! $ipp->get_reviews_allowed() || mmmd_rask_existing( $ipid, $email ) ) {
			continue;
		}
		if ( class_exists( 'WC_Subscriptions_Product' ) && WC_Subscriptions_Product::is_subscription( $ipp ) ) {
			continue;
		}
		$u     = add_query_arg( array( 'action' => 'mmmd_rate', 'o' => $o, 'p' => $ipid, 'r' => 5, 'k' => mmmd_rask_key( $o, $ipid ) ), admin_url( 'admin-post.php' ) );
		$more .= '<a class="b" style="background:#fff;color:#2f8f94;border:2px solid #2f8f94" href="' . esc_url( $u ) . '">Rate ' . esc_html( $ipp->get_name() ) . ( mmmd_rask_pts( $order, $ipid ) ? ' (+' . (int) mmmd_rask_pts( $order, $ipid ) . ' points)' : '' ) . '</a>';
	}
	mmmd_rate_page( 'Thank you!', '<h1>Thank you so much!</h1>' . ( $earn && $appr ? '<p class="s" style="background:#eefafa;border-radius:10px;padding:12px 14px"><b>You earned ' . (int) $earn . ' points!</b> ' . mmmd_rask_per() . ' points = $1 off your next order, or off your subscription if you subscribe.</p>' : '' ) . '<p class="s">Your review is posted. It really helps other teachers decide (and it helps me know what to make next).</p>' . $more . '<a class="b" href="' . esc_url( get_permalink( $p ) ) . '#mm-reviews">See it on the page</a>' );
}

add_action( 'admin_post_mmmd_rate_stop', 'mmmd_rate_stop' );
add_action( 'admin_post_nopriv_mmmd_rate_stop', 'mmmd_rate_stop' );
function mmmd_rate_stop() {
	$e = isset( $_GET['e'] ) ? strtolower( sanitize_email( wp_unslash( $_GET['e'] ) ) ) : ''; // phpcs:ignore
	$k = isset( $_GET['k'] ) ? sanitize_key( wp_unslash( $_GET['k'] ) ) : ''; // phpcs:ignore
	if ( $e && hash_equals( mmmd_rask_stop_key( $e ), $k ) ) {
		$stop = (array) get_option( 'mmmd_rask_stop', array() );
		if ( ! in_array( $e, $stop, true ) ) {
			$stop[] = $e;
			update_option( 'mmmd_rask_stop', $stop, false );
			mmmd_rask_log( "$e opted out of review emails" );
		}
	}
	mmmd_rate_page( 'Done', '<h1>Got it!</h1><p class="s">You won\'t get any more review emails from us. Thanks for being here!</p>' );
}

/* Rating only reviews count toward the stars but don't show as empty cards. */
add_action( 'wp_head', function () {
	if ( function_exists( 'is_product' ) && is_product() ) {
		echo '<style>.mm-rv-c:has(>p:empty),.mm-rv-c:not(:has(>p)){display:none}</style>';
	}
} );

/* ---- Admin: WooCommerce > Review emails ----------------------------------- */

add_action( 'admin_menu', function () {
	add_submenu_page( 'woocommerce', 'Review emails', 'Review emails', 'manage_woocommerce', 'mmmd-review-emails', 'mmmd_rask_admin' );
}, 60 );

add_action( 'admin_post_mmmd_rask_save', function () {
	if ( ! current_user_can( 'manage_woocommerce' ) || ! check_admin_referer( 'mmmd_rask' ) ) {
		wp_die( 'Not allowed' );
	}
	$msg = '';
	if ( isset( $_POST['test'] ) ) {
		$oid = absint( $_POST['oid'] ?? 0 );
		if ( ! $oid ) {
			$ids = wc_get_orders( array( 'status' => 'completed', 'limit' => 20, 'return' => 'ids', 'orderby' => 'date', 'order' => 'DESC' ) );
			foreach ( $ids as $id ) {
				if ( mmmd_rask_products( wc_get_order( $id ) ) ) {
					$oid = $id;
					break;
				}
			}
		}
		$res = $oid ? mmmd_rask_send( $oid, get_option( 'admin_email' ) ) : 'no order found';
		$msg = 'Test: ' . $res . ' (order #' . $oid . ' to ' . get_option( 'admin_email' ) . ')';
	} else {
		update_option( 'mmmd_rask_on', empty( $_POST['on'] ) ? 'no' : 'yes' );
		mmmd_rask_log( 'Review emails turned ' . ( empty( $_POST['on'] ) ? 'off' : 'on' ) );
		$msg = 'Saved';
	}
	wp_safe_redirect( add_query_arg( 'msg', rawurlencode( $msg ), admin_url( 'admin.php?page=mmmd-review-emails' ) ) );
	exit;
} );

function mmmd_rask_admin() {
	$log = (array) get_option( 'mmmd_rask_log', array() );
	echo '<div class="wrap"><h1>Review emails</h1>';
	if ( isset( $_GET['msg'] ) ) { // phpcs:ignore
		echo '<div class="notice notice-success"><p>' . esc_html( sanitize_text_field( wp_unslash( $_GET['msg'] ) ) ) . '</p></div>'; // phpcs:ignore
	}
	echo '<p>24 hours after an order is completed, the customer gets an email with a row of stars for each product they bought (up to 4, skipping anything they already reviewed and subscriptions). Tapping a star opens a page with their stars filled in and a comment box with prompts (a short comment is required). Paid resources earn rating points.</p>';
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="mmmd_rask_save">';
	wp_nonce_field( 'mmmd_rask' );
	echo '<p><label><input type="checkbox" name="on" value="1"' . checked( mmmd_rask_on(), true, false ) . '> <b>Send review emails</b></label></p>';
	submit_button( 'Save' );
	echo '<hr><p>Send yourself a test (uses your most recent order, or an order number): <input type="number" name="oid" placeholder="Order #" style="width:110px"> <button class="button" name="test" value="1">Send test to ' . esc_html( get_option( 'admin_email' ) ) . '</button></p></form>';
	echo '<h2>Recent activity</h2><table class="widefat striped"><tbody>';
	foreach ( array_slice( $log, 0, 60 ) as $l ) {
		echo '<tr><td style="width:170px">' . esc_html( wp_date( 'M j, g:i a', $l['t'] ) ) . '</td><td>' . esc_html( $l['m'] ) . '</td></tr>';
	}
	if ( ! $log ) {
		echo '<tr><td>Nothing yet</td></tr>';
	}
	echo '</tbody></table></div>';
}

/* ---- Example text in the comment box: per product, else per category, else the default ---- */

function mmmd_rask_example( $pid ) {
	$ex = trim( (string) get_post_meta( $pid, 'mm_review_example', true ) );
	if ( '' === $ex ) {
		$terms = get_the_terms( $pid, 'product_cat' );
		if ( $terms && ! is_wp_error( $terms ) ) {
			usort( $terms, function ( $a, $b ) {
				return $b->parent - $a->parent; // most specific category first
			} );
			foreach ( $terms as $t ) {
				$ex = trim( (string) get_term_meta( $t->term_id, 'mm_review_example', true ) );
				if ( '' !== $ex ) {
					break;
				}
			}
		}
	}
	if ( '' === $ex ) {
		$ex = 'I used these for morning work and my students could do them on their own by week two...';
	}
	return 'Example: ' . $ex;
}

add_action( 'add_meta_boxes', function () {
	add_meta_box( 'mm_review_example_box', 'Review example', function ( $post ) {
		wp_nonce_field( 'mm_rex_save', 'mm_rex_nonce' );
		echo '<p><textarea name="mm_review_example" rows="4" style="width:100%" placeholder="Leave blank to use the category or default example">' . esc_textarea( (string) get_post_meta( $post->ID, 'mm_review_example', true ) ) . '</textarea></p>';
		echo '<p class="description">Faded example text in the review box teachers see from the review email.</p>';
	}, 'product', 'side', 'low' );
} );

add_action( 'save_post_product', function ( $post_id ) {
	if ( ! isset( $_POST['mm_rex_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mm_rex_nonce'] ) ), 'mm_rex_save' ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$v = isset( $_POST['mm_review_example'] ) ? trim( sanitize_textarea_field( wp_unslash( $_POST['mm_review_example'] ) ) ) : '';
	'' === $v ? delete_post_meta( $post_id, 'mm_review_example' ) : update_post_meta( $post_id, 'mm_review_example', $v );
} );

add_action( 'product_cat_edit_form_fields', function ( $term ) {
	echo '<tr class="form-field"><th scope="row"><label for="mm_review_example">Review example</label></th><td><textarea name="mm_review_example" id="mm_review_example" rows="3">' . esc_textarea( (string) get_term_meta( $term->term_id, 'mm_review_example', true ) ) . '</textarea><p class="description">Faded example text in the review box for every product in this category (a product\'s own example wins).</p></td></tr>';
} );

add_action( 'edited_product_cat', function ( $term_id ) {
	if ( ! current_user_can( 'manage_product_terms' ) || ! isset( $_POST['mm_review_example'] ) ) { // phpcs:ignore
		return;
	}
	$v = trim( sanitize_textarea_field( wp_unslash( $_POST['mm_review_example'] ) ) ); // phpcs:ignore
	'' === $v ? delete_term_meta( $term_id, 'mm_review_example' ) : update_term_meta( $term_id, 'mm_review_example', $v );
} );
