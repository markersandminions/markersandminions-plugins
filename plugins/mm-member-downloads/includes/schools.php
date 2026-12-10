<?php
/**
 * School orders: quote requests, W-9, purchase orders, invoices and payment tracking.
 *
 * Public page:  /school-orders/  (created automatically the first time an admin page loads)
 * Admin:        WooCommerce > School Orders
 * Quotes and invoices are real WooCommerce orders (status "Pending payment"), so schools can
 * pay online by card from the invoice, and teachers get their files the normal way.
 * Remove this file's require line to turn the whole thing off. Nothing else depends on it.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MMSO_CPT', 'mm_school_order' );

function mmso_stages() {
	return array(
		'request'  => 'Quote requested',
		'quoted'   => 'Quote sent',
		'po'       => 'PO received',
		'invoiced' => 'Invoice sent',
		'paid'     => 'Paid',
		'closed'   => 'Closed',
	);
}

function mmso_opt( $k ) {
	$o = (array) get_option( 'mmso_settings', array() );
	$d = array(
		'business' => 'Markers and Minions',
		'notify'   => 'toluca@markersandminions.com',
		'checks'   => '',
		'terms'    => 30,
		'w9'       => 0,
		'remind'   => 1,
	);
	return isset( $o[ $k ] ) && '' !== $o[ $k ] ? $o[ $k ] : $d[ $k ];
}

function mmso_m( $id, $k ) {
	return get_post_meta( $id, '_mmso_' . $k, true );
}

function mmso_set( $id, $k, $v ) {
	update_post_meta( $id, '_mmso_' . $k, $v );
}

function mmso_log( $id, $text ) {
	$log   = (array) mmso_m( $id, 'log' );
	$log[] = array( time(), $text );
	mmso_set( $id, 'log', $log );
}

function mmso_order( $id ) {
	$oid = (int) mmso_m( $id, 'order_id' );
	return $oid && function_exists( 'wc_get_order' ) ? wc_get_order( $oid ) : false;
}

function mmso_w9_url() {
	$a = (int) mmso_opt( 'w9' );
	return $a ? wp_get_attachment_url( $a ) : '';
}

function mmso_doc_url( $id, $type ) {
	return add_query_arg(
		array(
			'mmso_doc' => (int) $id,
			't'        => 'invoice' === $type ? 'invoice' : 'quote',
			'k'        => mmso_m( $id, 'key' ),
		),
		home_url( '/' )
	);
}

function mmso_status_url( $id ) {
	return add_query_arg( array( 'mmso_status' => (int) $id, 'k' => mmso_m( $id, 'key' ) ), home_url( '/' ) );
}

/** A line with the private status link, added to every email the school gets. */
function mmso_status_line( $id ) {
	return '<p style="background:#eef7f6;padding:12px 14px;border-radius:10px">You can check where your order is (and what I need from you) any time on <a href="' . esc_url( mmso_status_url( $id ) ) . '">your order status page</a>.</p>';
}

function mmso_money( $n ) {
	return '$' . number_format( (float) $n, 2 );
}

function mmso_date( $ts ) {
	return $ts ? wp_date( 'M j, Y', (int) $ts ) : '';
}

add_action( 'init', function () {
	register_post_type(
		MMSO_CPT,
		array(
			'label'           => 'School orders',
			'public'          => false,
			'show_ui'         => false,
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
		)
	);
} );

/* ---------------------------------------------------------------------------
 * Public page
 * ------------------------------------------------------------------------- */

add_action( 'admin_init', function () {
	$pid = (int) get_option( 'mmso_page_id' );
	if ( $pid && get_post( $pid ) ) {
		return;
	}
	$existing = get_page_by_path( 'school-orders' );
	if ( $existing ) {
		update_option( 'mmso_page_id', $existing->ID );
		return;
	}
	$pid = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => 'School and District Orders',
			'post_name'    => 'school-orders',
			'post_content' => 'Ordering with a purchase order.',
		)
	);
	if ( $pid && ! is_wp_error( $pid ) ) {
		update_option( 'mmso_page_id', $pid );
	}
} );

add_filter( 'template_include', function ( $t ) {
	$pid = (int) get_option( 'mmso_page_id' );
	if ( $pid && ! is_admin() && is_page( $pid ) && ! isset( $_GET['elementor-preview'] ) ) { // phpcs:ignore
		return __DIR__ . '/schools-template.php';
	}
	return $t;
}, 999 );

// Quote request form.
add_action( 'admin_post_nopriv_mmso_request', 'mmso_handle_request' );
add_action( 'admin_post_mmso_request', 'mmso_handle_request' );
function mmso_handle_request() {
	$back = get_permalink( (int) get_option( 'mmso_page_id' ) );
	$back = $back ? $back : home_url( '/school-orders/' );
	$p    = wp_unslash( $_POST ); // phpcs:ignore
	// Bots fill the hidden field or submit instantly.
	if ( ! empty( $p['website'] ) || ( time() - (int) ( $p['ts'] ?? 0 ) ) < 4 ) {
		wp_safe_redirect( add_query_arg( 'sent', 1, $back ) . '#mmso-form' );
		exit;
	}
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? md5( sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) ) : 'x';
	$cnt = (int) get_transient( 'mmso_rl_' . $ip );
	if ( $cnt > 5 ) {
		wp_safe_redirect( add_query_arg( 'sent', 1, $back ) . '#mmso-form' );
		exit;
	}
	set_transient( 'mmso_rl_' . $ip, $cnt + 1, HOUR_IN_SECONDS );

	$f = array(
		'school'  => sanitize_text_field( $p['school'] ?? '' ),
		'contact' => sanitize_text_field( $p['contact'] ?? '' ),
		'email'   => sanitize_email( $p['email'] ?? '' ),
		'phone'   => sanitize_text_field( $p['phone'] ?? '' ),
		'address' => sanitize_textarea_field( $p['address'] ?? '' ),
		'teacher' => sanitize_text_field( $p['teacher'] ?? '' ),
		'temail'  => sanitize_email( $p['temail'] ?? '' ),
		'items'   => sanitize_textarea_field( $p['items'] ?? '' ),
		'needw9'  => empty( $p['needw9'] ) ? 0 : 1,
	);
	if ( ! $f['school'] || ! $f['contact'] || ! is_email( $f['email'] ) || ! $f['items'] ) {
		wp_safe_redirect( add_query_arg( 'err', 1, $back ) . '#mmso-form' );
		exit;
	}
	$id = mmso_create( $f, 'Quote request from the School Orders page.' );
	mmso_mail_request( $id );
	wp_safe_redirect( add_query_arg( 'sent', 1, $back ) . '#mmso-form' );
	exit;
}

// The school tells us what they want, from their status page.
add_action( 'admin_post_nopriv_mmso_items', 'mmso_handle_items' );
add_action( 'admin_post_mmso_items', 'mmso_handle_items' );
function mmso_handle_items() {
	$p   = wp_unslash( $_POST ); // phpcs:ignore
	$id  = (int) ( $p['id'] ?? 0 );
	$key = sanitize_text_field( $p['k'] ?? '' );
	if ( MMSO_CPT !== get_post_type( $id ) || ! $key || ! hash_equals( (string) mmso_m( $id, 'key' ), $key ) ) {
		wp_die( 'This link is not valid.', 'Not found', array( 'response' => 404 ) );
	}
	$items = sanitize_textarea_field( $p['items'] ?? '' );
	if ( $items && '' === trim( (string) mmso_m( $id, 'items' ) ) ) {
		mmso_set( $id, 'items', $items );
		foreach ( array( 'teacher', 'phone' ) as $k ) {
			if ( ! empty( $p[ $k ] ) ) {
				mmso_set( $id, $k, sanitize_text_field( $p[ $k ] ) );
			}
		}
		if ( ! empty( $p['temail'] ) && is_email( $p['temail'] ) ) {
			mmso_set( $id, 'temail', sanitize_email( $p['temail'] ) );
		}
		if ( ! empty( $p['address'] ) ) {
			mmso_set( $id, 'address', sanitize_textarea_field( $p['address'] ) );
		}
		mmso_log( $id, 'They sent their list from the status page.' );
		$h = '<p><strong>' . esc_html( mmso_m( $id, 'school' ) ) . '</strong> told you what they want:</p><p>' . nl2br( esc_html( $items ) ) . '</p>' . mmso_btn( mmso_admin_url( $id ), 'Make the quote' );
		mmso_send( mmso_opt( 'notify' ), 'School order list in: ' . mmso_m( $id, 'school' ), $h, mmso_m( $id, 'email' ) );
	}
	wp_safe_redirect( add_query_arg( 'got', 1, mmso_status_url( $id ) ) );
	exit;
}

function mmso_create( $f, $note ) {
	$id = wp_insert_post(
		array(
			'post_type'   => MMSO_CPT,
			'post_status' => 'publish',
			'post_title'  => $f['school'] ? $f['school'] : 'School order',
		)
	);
	foreach ( $f as $k => $v ) {
		mmso_set( $id, $k, $v );
	}
	mmso_set( $id, 'stage', 'request' );
	mmso_set( $id, 'key', wp_generate_password( 20, false ) );
	mmso_log( $id, $note );
	return $id;
}

/* ---------------------------------------------------------------------------
 * Emails
 * ------------------------------------------------------------------------- */

function mmso_send( $to, $subject, $body_html, $reply_to = '' ) {
	$headers = array( 'Content-Type: text/html; charset=UTF-8' );
	if ( $reply_to ) {
		$headers[] = 'Reply-To: ' . $reply_to;
	}
	$wrap = '<div style="font-family:Arial,sans-serif;font-size:15px;line-height:1.6;color:#1f2a2a;max-width:600px">' . $body_html . '</div>';
	return wp_mail( $to, $subject, $wrap, $headers );
}

function mmso_btn( $url, $label ) {
	return '<p><a href="' . esc_url( $url ) . '" style="display:inline-block;background:#D4688A;color:#fff;text-decoration:none;font-weight:bold;padding:12px 22px;border-radius:999px">' . esc_html( $label ) . '</a></p>';
}

function mmso_admin_url( $id = 0 ) {
	$u = admin_url( 'admin.php?page=mm-school-orders' );
	return $id ? add_query_arg( 'id', (int) $id, $u ) : $u;
}

function mmso_mail_request( $id ) {
	$school = mmso_m( $id, 'school' );
	$h      = '<p>New quote request from <strong>' . esc_html( $school ) . '</strong>.</p>'
		. '<p>' . esc_html( mmso_m( $id, 'contact' ) ) . ' (' . esc_html( mmso_m( $id, 'email' ) ) . ')</p>'
		. '<p><strong>What they want:</strong><br>' . nl2br( esc_html( mmso_m( $id, 'items' ) ) ) . '</p>'
		. mmso_btn( mmso_admin_url( $id ), 'Open it in School Orders' );
	mmso_send( mmso_opt( 'notify' ), 'New school quote request: ' . $school, $h, mmso_m( $id, 'email' ) );

	$w9 = mmso_w9_url();
	$r  = '<p>Hi ' . esc_html( mmso_m( $id, 'contact' ) ) . ',</p>'
		. '<p>Thanks so much for reaching out! I got your quote request for ' . esc_html( $school ) . ' and I&#8217;ll email your quote soon.</p>'
		. ( $w9 ? '<p>Here&#8217;s my W-9 for your vendor setup:</p>' . mmso_btn( $w9, 'Download the W-9' ) : '' )
		. mmso_status_line( $id )
		. '<p>If you have any questions, just reply to this email.</p><p>Toluca<br>' . esc_html( mmso_opt( 'business' ) ) . '</p>';
	mmso_send( mmso_m( $id, 'email' ), 'Your quote request for ' . mmso_opt( 'business' ), $r, mmso_opt( 'notify' ) );
}

/** Welcome note for orders she adds by hand (requests that came in by email). */
function mmso_mail_welcome( $id ) {
	$w9 = mmso_w9_url();
	$h  = '<p>Hi ' . esc_html( mmso_m( $id, 'contact' ) ) . ',</p>'
		. '<p>Thanks so much for reaching out! I&#8217;ve started an order for ' . esc_html( mmso_m( $id, 'school' ) ) . ' and I&#8217;ll email your quote soon.</p>'
		. ( $w9 ? '<p>Here&#8217;s my W-9 for your vendor setup:</p>' . mmso_btn( $w9, 'Download the W-9' ) : '' )
		. mmso_status_line( $id )
		. '<p>If you have any questions, just reply to this email.</p><p>Toluca<br>' . esc_html( mmso_opt( 'business' ) ) . '</p>';
	mmso_send( mmso_m( $id, 'email' ), 'Your order with ' . mmso_opt( 'business' ) . ' (' . mmso_m( $id, 'school' ) . ')', $h, mmso_opt( 'notify' ) );
	mmso_log( $id, 'Welcome email with the status page sent to ' . mmso_m( $id, 'email' ) . '.' );
}

function mmso_mail_doc( $id, $type ) {
	$o      = mmso_order( $id );
	$num    = $o ? $o->get_order_number() : $id;
	$total  = $o ? mmso_money( $o->get_total() ) : '';
	$w9     = mmso_w9_url();
	$school = mmso_m( $id, 'school' );
	if ( 'invoice' === $type ) {
		$po   = mmso_m( $id, 'po_number' );
		$subj = 'Invoice ' . $num . ( $po ? ' for PO ' . $po : '' ) . ' from ' . mmso_opt( 'business' );
		$h    = '<p>Hi ' . esc_html( mmso_m( $id, 'contact' ) ) . ',</p>'
			. '<p>Here&#8217;s the invoice for ' . esc_html( $school ) . ( $po ? ' (PO ' . esc_html( $po ) . ')' : '' ) . '. The total is <strong>' . esc_html( $total ) . '</strong>, due ' . esc_html( mmso_date( mmso_m( $id, 'due' ) ) ) . '.</p>'
			. mmso_btn( mmso_doc_url( $id, 'invoice' ), 'View and print the invoice' )
			. ( $o ? '<p>You can pay online by card right from the invoice' . ( mmso_opt( 'checks' ) ? ', or mail a check (the address is on the invoice)' : '' ) . '.</p>' : '' );
	} else {
		$subj = 'Your quote from ' . mmso_opt( 'business' ) . ' (' . $school . ')';
		$h    = '<p>Hi ' . esc_html( mmso_m( $id, 'contact' ) ) . ',</p>'
			. '<p>Here&#8217;s your quote for ' . esc_html( $school ) . '. The total is <strong>' . esc_html( $total ) . '</strong>.</p>'
			. mmso_btn( mmso_doc_url( $id, 'quote' ), 'View and print the quote' )
			. '<p>When your purchase order is ready, just reply to this email with it attached.</p>';
	}
	$h .= ( $w9 ? '<p>My W-9 is here if your office needs it: <a href="' . esc_url( $w9 ) . '">download the W-9</a>.</p>' : '' )
		. mmso_status_line( $id )
		. '<p>Thank you!<br>Toluca<br>' . esc_html( mmso_opt( 'business' ) ) . '</p>';
	return mmso_send( mmso_m( $id, 'email' ), $subj, $h, mmso_opt( 'notify' ) );
}

/* ---------------------------------------------------------------------------
 * Quote and invoice document (printable, private link)
 * ------------------------------------------------------------------------- */

add_action( 'template_redirect', function () {
	if ( empty( $_GET['mmso_status'] ) ) { // phpcs:ignore
		return;
	}
	$id  = (int) $_GET['mmso_status']; // phpcs:ignore
	$key = sanitize_text_field( wp_unslash( $_GET['k'] ?? '' ) ); // phpcs:ignore
	if ( MMSO_CPT !== get_post_type( $id ) || ! $key || ! hash_equals( (string) mmso_m( $id, 'key' ), $key ) ) {
		wp_die( 'This link is not valid.', 'Not found', array( 'response' => 404 ) );
	}
	nocache_headers();
	header( 'X-Robots-Tag: noindex, nofollow' );
	mmso_render_status( $id );
	exit;
} );

/** The school's private order status page: where things stand and what's needed from them. */
function mmso_render_status( $id ) {
	$o     = mmso_order( $id );
	$st    = mmso_m( $id, 'stage' );
	$order = array( 'request', 'quoted', 'po', 'invoiced', 'paid' );
	$at    = array_search( 'closed' === $st ? 'paid' : $st, $order, true );
	$w9    = mmso_w9_url();
	$mail  = 'toluca@markersandminions.com';
	$due   = (int) mmso_m( $id, 'due' );
	$late  = 'invoiced' === $st && $due && time() > $due;
	$steps = array(
		array( 'Request received', mmso_date( get_post_time( 'U', true, $id ) ) ),
		array( 'Quote sent', mmso_m( $id, 'quote_sent' ) ? mmso_date( mmso_m( $id, 'quote_sent' ) ) : '' ),
		array( 'Purchase order received', mmso_m( $id, 'po_number' ) ? 'PO ' . mmso_m( $id, 'po_number' ) : '' ),
		array( 'Invoice sent', mmso_m( $id, 'invoice_sent' ) ? mmso_date( mmso_m( $id, 'invoice_sent' ) ) . ( $due ? ', due ' . mmso_date( $due ) : '' ) : '' ),
		array( 'Paid', mmso_m( $id, 'paid' ) ? mmso_date( mmso_m( $id, 'paid' ) ) : '' ),
	);
	switch ( $st ) {
		case 'request':
			if ( ! $o && '' === trim( (string) mmso_m( $id, 'items' ) ) ) {
				$need = '<strong>What you&#8217;d like to order.</strong> Fill out the short form below (or email <a href="mailto:' . $mail . '">' . $mail . '</a>) and I&#8217;ll put your quote together.';
				break;
			}
			$need = '<strong>Nothing yet!</strong> I&#8217;m putting your quote together and will email it to you soon.';
			break;
		case 'quoted':
			$need = '<strong>Your purchase order.</strong> When it&#8217;s ready, email it to <a href="mailto:' . $mail . '">' . $mail . '</a> (or reply to the quote email with it attached).';
			break;
		case 'po':
			$need = '<strong>Nothing right now.</strong> Thanks for the purchase order! Your invoice is on its way.';
			break;
		case 'invoiced':
			$need = '<strong>Payment' . ( $due ? ' by ' . mmso_date( $due ) : '' ) . '.</strong> ' . ( $late ? 'This invoice is past due. ' : '' ) . 'You can pay online by card' . ( mmso_opt( 'checks' ) ? ' or mail a check (details are on the invoice)' : '' ) . '.';
			break;
		default:
			$need = '<strong>Nothing! You&#8217;re all set.</strong> Thank you so much for your order.';
	}
	?><!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow">
<title><?php echo esc_html( 'Order status | ' . mmso_m( $id, 'school' ) . ' | ' . mmso_opt( 'business' ) ); ?></title>
<style>
body{margin:0;background:#f3f7f7;font-family:Arial,Helvetica,sans-serif;color:#1f2a2a}
.w{max-width:680px;margin:24px auto;background:#fff;padding:36px 40px;border-radius:16px;box-shadow:0 8px 30px rgba(0,0,0,.06)}
.brand{font-size:20px;font-weight:800;color:#397E83;margin:0 0 18px}
h1{font-size:26px;margin:0 0 4px}.sub{color:#5b6b6b;margin:0 0 22px}
.need{background:#fdf1f4;border:1px solid #f6d6df;border-radius:12px;padding:16px 18px;font-size:16px;line-height:1.55;margin:0 0 24px}
.need .lab{display:block;font-size:12px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#b34a6c;margin-bottom:4px}
ol{list-style:none;margin:0 0 24px;padding:0}
li{position:relative;padding:0 0 22px 44px;font-size:16px}
li:before{content:"";position:absolute;left:13px;top:28px;bottom:0;width:2px;background:#e1ecea}
li:last-child:before{display:none}
li .dot{position:absolute;left:0;top:0;width:28px;height:28px;border-radius:50%;border:2px solid #cfdedc;background:#fff;display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:700;color:#9aa9a8}
li.done .dot{background:#5FA6A9;border-color:#5FA6A9;color:#fff}
li.now .dot{border-color:#D4688A;color:#D4688A;box-shadow:0 0 0 4px #fbe2ea}
li strong{display:block}li small{color:#5b6b6b}
li.todo{color:#8a9998}
.btn{display:inline-block;background:#D4688A;color:#fff;text-decoration:none;font-weight:700;padding:11px 20px;border-radius:999px;margin:4px 8px 4px 0}
.btn.l{background:#fff;color:#397E83;border:2px solid #397E83}
.foot{font-size:14px;color:#5b6b6b;margin-top:18px;line-height:1.6}
.ask{background:#f7fbfb;border:1px solid #e1ecea;border-radius:12px;padding:18px;margin:0 0 24px}
.ask label{display:block;font-weight:700;font-size:15px;margin:0 0 12px}
.ask input,.ask textarea{display:block;width:100%;box-sizing:border-box;margin-top:6px;padding:10px 12px;border:1.5px solid #d5e5e3;border-radius:10px;font:inherit;font-weight:400;font-size:16px}
.ask .btn{border:0;cursor:pointer;font-size:16px}
.ok{background:#e6f5ea;border:1px solid #bfe3c9;border-radius:12px;padding:14px 16px;margin:0 0 20px}
@media (max-width:640px){.w{margin:0;border-radius:0;padding:24px 18px}}
</style></head><body>
<div class="w">
 <div class="brand"><?php echo esc_html( mmso_opt( 'business' ) ); ?></div>
 <h1>Your order status</h1>
 <p class="sub"><?php echo esc_html( mmso_m( $id, 'school' ) ); ?><?php echo $o ? ' &middot; Order ' . esc_html( $o->get_order_number() ) : ''; ?></p>
 <div class="need"><span class="lab">What I need from you</span><?php echo wp_kses_post( $need ); ?></div>
 <?php if ( ! empty( $_GET['got'] ) ) : // phpcs:ignore ?><div class="ok">Thank you! I got your list and I&#8217;ll email your quote soon.</div><?php endif; ?>
 <?php if ( 'request' === $st && ! $o && '' === trim( (string) mmso_m( $id, 'items' ) ) ) : ?>
 <form class="ask" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
  <input type="hidden" name="action" value="mmso_items"><input type="hidden" name="id" value="<?php echo (int) $id; ?>"><input type="hidden" name="k" value="<?php echo esc_attr( mmso_m( $id, 'key' ) ); ?>">
  <label>What would you like to order? *<textarea name="items" rows="4" required placeholder="Resource names or links, grade levels, and how many teachers"></textarea></label>
  <label>Teacher getting the resources<input name="teacher" value="<?php echo esc_attr( mmso_m( $id, 'teacher' ) ); ?>"></label>
  <label>Teacher&#8217;s email (for the downloads)<input type="email" name="temail" value="<?php echo esc_attr( mmso_m( $id, 'temail' ) ); ?>"></label>
  <label>Billing address<textarea name="address" rows="3"><?php echo esc_textarea( mmso_m( $id, 'address' ) ); ?></textarea></label>
  <label>Phone<input name="phone" value="<?php echo esc_attr( mmso_m( $id, 'phone' ) ); ?>"></label>
  <button type="submit" class="btn">Send my list</button>
 </form>
 <?php endif; ?>
 <ol>
 <?php foreach ( $steps as $i => $s ) : $c = ( $i <= $at ) ? 'done' : ( $i === $at + 1 ? 'now' : 'todo' ); ?>
  <li class="<?php echo esc_attr( $c ); ?>"><span class="dot"><?php echo 'done' === $c ? '&#10003;' : (int) ( $i + 1 ); ?></span><strong><?php echo esc_html( $s[0] ); ?></strong><?php if ( $s[1] ) : ?><small><?php echo esc_html( $s[1] ); ?></small><?php endif; ?></li>
 <?php endforeach; ?>
 </ol>
 <p>
  <?php if ( $o && mmso_m( $id, 'quote_sent' ) ) : ?><a class="btn l" href="<?php echo esc_url( mmso_doc_url( $id, 'quote' ) ); ?>">View the quote</a><?php endif; ?>
  <?php if ( $o && mmso_m( $id, 'invoice_sent' ) ) : ?><a class="btn l" href="<?php echo esc_url( mmso_doc_url( $id, 'invoice' ) ); ?>">View the invoice</a><?php endif; ?>
  <?php if ( 'invoiced' === $st && $o && $o->needs_payment() ) : ?><a class="btn" href="<?php echo esc_url( $o->get_checkout_payment_url() ); ?>">Pay online by card</a><?php endif; ?>
  <?php if ( $w9 ) : ?><a class="btn l" href="<?php echo esc_url( $w9 ); ?>">Download our W-9</a><?php endif; ?>
 </p>
 <p class="foot">Questions? Email <a href="mailto:<?php echo esc_attr( $mail ); ?>"><?php echo esc_html( $mail ); ?></a>. Bookmark this page to check back any time.</p>
</div>
</body></html>
	<?php
}

add_action( 'template_redirect', function () {
	if ( empty( $_GET['mmso_doc'] ) ) { // phpcs:ignore
		return;
	}
	$id  = (int) $_GET['mmso_doc']; // phpcs:ignore
	$key = sanitize_text_field( wp_unslash( $_GET['k'] ?? '' ) ); // phpcs:ignore
	if ( MMSO_CPT !== get_post_type( $id ) || ! $key || ! hash_equals( (string) mmso_m( $id, 'key' ), $key ) ) {
		wp_die( 'This link is not valid.', 'Not found', array( 'response' => 404 ) );
	}
	$type = 'invoice' === ( $_GET['t'] ?? '' ) ? 'invoice' : 'quote'; // phpcs:ignore
	nocache_headers();
	header( 'X-Robots-Tag: noindex, nofollow' );
	mmso_render_doc( $id, $type );
	exit;
} );

function mmso_render_doc( $id, $type ) {
	$o      = mmso_order( $id );
	$inv    = 'invoice' === $type;
	$num    = $o ? $o->get_order_number() : $id;
	$po     = mmso_m( $id, 'po_number' );
	$checks = mmso_opt( 'checks' );
	$w9     = mmso_w9_url();
	$paid   = 'paid' === mmso_m( $id, 'stage' );
	$date   = $inv ? mmso_m( $id, 'invoice_sent' ) : mmso_m( $id, 'quote_sent' );
	?><!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow">
<title><?php echo esc_html( ( $inv ? 'Invoice ' : 'Quote ' ) . $num . ' | ' . mmso_opt( 'business' ) ); ?></title>
<style>
body{margin:0;background:#f3f7f7;font-family:Arial,Helvetica,sans-serif;color:#1f2a2a}
.d{max-width:780px;margin:24px auto;background:#fff;padding:44px 48px;border-radius:14px;box-shadow:0 8px 30px rgba(0,0,0,.06)}
.top{display:flex;justify-content:space-between;gap:20px;border-bottom:3px solid #A3D3D1;padding-bottom:18px;margin-bottom:22px}
.brand{font-size:24px;font-weight:800;color:#397E83}.brand small{display:block;font-size:13px;font-weight:400;color:#5b6b6b;margin-top:4px}
h1{margin:0;font-size:30px;letter-spacing:.06em;color:#D4688A;text-align:right}.meta{text-align:right;font-size:14px;line-height:1.6}
.cols{display:flex;gap:30px;margin:0 0 22px}.cols div{flex:1;font-size:14px;line-height:1.6}.lab{font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#7a8888;margin-bottom:4px}
table{width:100%;border-collapse:collapse;font-size:14px}th{text-align:left;background:#eef7f6;padding:10px;font-size:12px;text-transform:uppercase;letter-spacing:.05em}td{padding:10px;border-bottom:1px solid #e6efee}td.r,th.r{text-align:right}
.tot td{border:0;padding:6px 10px}.tot .big td{font-size:18px;font-weight:800;border-top:2px solid #1f2a2a}
.pay{margin-top:26px;padding:18px 20px;background:#fdf1f4;border-radius:12px;font-size:14px;line-height:1.6}
.btn{display:inline-block;background:#D4688A;color:#fff;text-decoration:none;font-weight:700;padding:11px 20px;border-radius:999px;margin:6px 8px 6px 0}
.btn.l{background:#fff;color:#397E83;border:2px solid #397E83}.stamp{display:inline-block;border:3px solid #2e8b57;color:#2e8b57;font-weight:800;padding:4px 14px;border-radius:8px;letter-spacing:.1em}
.foot{margin-top:24px;font-size:13px;color:#5b6b6b}
@media print{body{background:#fff}.d{box-shadow:none;margin:0;padding:0}.noprint{display:none}}
@media (max-width:640px){.d{padding:24px 18px;margin:0;border-radius:0}.top,.cols{flex-direction:column}h1,.meta{text-align:left}}
</style></head><body>
<div class="d">
 <div class="top">
  <div class="brand"><?php echo esc_html( mmso_opt( 'business' ) ); ?><small>toluca@markersandminions.com &middot; markersandminions.com</small></div>
  <div><h1><?php echo $inv ? 'INVOICE' : 'QUOTE'; ?></h1><div class="meta">
   No. <?php echo esc_html( $num ); ?><br>
   <?php if ( $date ) : ?>Date: <?php echo esc_html( mmso_date( $date ) ); ?><br><?php endif; ?>
   <?php if ( $inv && $po ) : ?>PO: <?php echo esc_html( $po ); ?><br><?php endif; ?>
   <?php if ( $inv && mmso_m( $id, 'due' ) ) : ?>Due: <?php echo esc_html( mmso_date( mmso_m( $id, 'due' ) ) ); ?><?php endif; ?>
  </div></div>
 </div>
 <div class="cols">
  <div><div class="lab"><?php echo $inv ? 'Bill to' : 'Prepared for'; ?></div><strong><?php echo esc_html( mmso_m( $id, 'school' ) ); ?></strong><br><?php echo esc_html( mmso_m( $id, 'contact' ) ); ?><br><?php echo nl2br( esc_html( mmso_m( $id, 'address' ) ) ); ?><br><?php echo esc_html( mmso_m( $id, 'email' ) ); ?></div>
  <?php if ( mmso_m( $id, 'teacher' ) || mmso_m( $id, 'temail' ) ) : ?><div><div class="lab">Files go to</div><?php echo esc_html( mmso_m( $id, 'teacher' ) ); ?><br><?php echo esc_html( mmso_m( $id, 'temail' ) ); ?></div><?php endif; ?>
 </div>
 <table><thead><tr><th>Item</th><th class="r">Qty</th><th class="r">Price</th><th class="r">Amount</th></tr></thead><tbody>
 <?php if ( $o ) : foreach ( $o->get_items() as $it ) : $q = max( 1, (int) $it->get_quantity() ); ?>
  <tr><td><?php echo esc_html( $it->get_name() ); ?></td><td class="r"><?php echo (int) $q; ?></td><td class="r"><?php echo esc_html( mmso_money( $it->get_subtotal() / $q ) ); ?></td><td class="r"><?php echo esc_html( mmso_money( $it->get_subtotal() ) ); ?></td></tr>
 <?php endforeach; endif; ?>
 </tbody></table>
 <?php if ( $o ) : ?>
 <table class="tot" style="width:auto;margin-left:auto;margin-top:8px">
  <?php if ( (float) $o->get_total_discount() > 0 ) : ?><tr><td>Discount</td><td class="r">&minus;<?php echo esc_html( mmso_money( $o->get_total_discount() ) ); ?></td></tr><?php endif; ?>
  <?php if ( (float) $o->get_total_tax() > 0 ) : ?><tr><td>Tax</td><td class="r"><?php echo esc_html( mmso_money( $o->get_total_tax() ) ); ?></td></tr><?php endif; ?>
  <tr class="big"><td>Total</td><td class="r"><?php echo esc_html( mmso_money( $o->get_total() ) ); ?></td></tr>
 </table>
 <?php endif; ?>
 <div class="pay">
  <?php if ( $paid ) : ?>
   <span class="stamp">PAID</span> Thank you!
  <?php elseif ( $inv ) : ?>
   <strong>How to pay</strong><br>
   <?php if ( $o && $o->needs_payment() ) : ?><span class="noprint"><a class="btn" href="<?php echo esc_url( $o->get_checkout_payment_url() ); ?>">Pay online by card</a></span><br><?php endif; ?>
   <?php if ( $checks ) : ?>Checks payable to <strong><?php echo esc_html( mmso_opt( 'business' ) ); ?></strong>, mailed to:<br><?php echo nl2br( esc_html( $checks ) ); ?><br>Please write invoice <?php echo esc_html( $num ); ?> on the check.<?php endif; ?>
  <?php else : ?>
   <strong>Next step</strong><br>When your purchase order is ready, email it to toluca@markersandminions.com and I&#8217;ll send the invoice.
  <?php endif; ?>
  <?php if ( $w9 ) : ?><div class="noprint" style="margin-top:8px"><a class="btn l" href="<?php echo esc_url( $w9 ); ?>">Download our W-9</a></div><?php endif; ?>
 </div>
 <p class="foot">Questions? Email toluca@markersandminions.com. Thank you for supporting your teachers!</p>
 <p class="noprint"><a class="btn l" href="#" onclick="window.print();return false">Print or save as PDF</a></p>
</div>
</body></html>
	<?php
}

/* ---------------------------------------------------------------------------
 * Keep in step with WooCommerce payments
 * ------------------------------------------------------------------------- */

function mmso_find_by_order( $order_id ) {
	$q = get_posts(
		array(
			'post_type'      => MMSO_CPT,
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_mmso_order_id', // phpcs:ignore
			'meta_value'     => (int) $order_id, // phpcs:ignore
		)
	);
	return $q ? (int) $q[0] : 0;
}

add_action( 'woocommerce_payment_complete', function ( $order_id ) {
	$id = mmso_find_by_order( $order_id );
	if ( ! $id || 'paid' === mmso_m( $id, 'stage' ) ) {
		return;
	}
	$o = wc_get_order( $order_id );
	mmso_set( $id, 'stage', 'paid' );
	mmso_set( $id, 'paid', time() );
	mmso_set( $id, 'paid_how', 'Card (paid online)' );
	mmso_log( $id, 'Paid online by card.' );
	mmso_send( mmso_opt( 'notify' ), 'Paid: ' . mmso_m( $id, 'school' ) . ' (' . mmso_money( $o ? $o->get_total() : 0 ) . ')', '<p>' . esc_html( mmso_m( $id, 'school' ) ) . ' just paid ' . esc_html( mmso_money( $o ? $o->get_total() : 0 ) ) . ' online.</p>' . mmso_btn( mmso_admin_url( $id ), 'Open it in School Orders' ) );
} );

// Files sent before payment: let the teacher download while the invoice stays open and payable.
add_filter( 'woocommerce_order_is_download_permitted', function ( $ok, $order ) {
	return $ok || ( $order && $order->get_meta( '_mm_school_order' ) && $order->get_meta( '_mm_delivered' ) );
}, 10, 2 );

/* ---------------------------------------------------------------------------
 * Payment reminders. Runs at most twice a day, on any page visit
 * (this site's scheduled tasks are switched off at the host).
 * ------------------------------------------------------------------------- */

add_action( 'shutdown', function () {
	if ( get_transient( 'mmso_tick' ) || wp_doing_ajax() ) {
		return;
	}
	set_transient( 'mmso_tick', 1, 12 * HOUR_IN_SECONDS );
	mmso_tick();
} );

function mmso_tick() {
	if ( ! mmso_opt( 'remind' ) ) {
		return;
	}
	$ids = get_posts(
		array(
			'post_type'      => MMSO_CPT,
			'posts_per_page' => 200,
			'fields'         => 'ids',
			'meta_key'       => '_mmso_stage', // phpcs:ignore
			'meta_value'     => 'invoiced', // phpcs:ignore
		)
	);
	foreach ( $ids as $id ) {
		$due  = (int) mmso_m( $id, 'due' );
		$sent = (int) mmso_m( $id, 'reminders' );
		$last = (int) mmso_m( $id, 'last_reminder' );
		if ( ! $due || time() < $due + DAY_IN_SECONDS || $sent >= 3 || ( $last && time() - $last < 7 * DAY_IN_SECONDS ) ) {
			continue;
		}
		mmso_send_reminder( $id );
	}
}

function mmso_send_reminder( $id ) {
	$o   = mmso_order( $id );
	$num = $o ? $o->get_order_number() : $id;
	$po  = mmso_m( $id, 'po_number' );
	$h   = '<p>Hi ' . esc_html( mmso_m( $id, 'contact' ) ) . ',</p>'
		. '<p>Just a friendly reminder that invoice ' . esc_html( $num ) . ( $po ? ' (PO ' . esc_html( $po ) . ')' : '' ) . ' for ' . esc_html( mmso_m( $id, 'school' ) )
		. ( $o ? ' (' . esc_html( mmso_money( $o->get_total() ) ) . ')' : '' ) . ' was due ' . esc_html( mmso_date( mmso_m( $id, 'due' ) ) ) . '. If it&#8217;s already on its way, thank you and please ignore this!</p>'
		. mmso_btn( mmso_doc_url( $id, 'invoice' ), 'View the invoice' )
		. mmso_status_line( $id )
		. '<p>Thank you!<br>Toluca<br>' . esc_html( mmso_opt( 'business' ) ) . '</p>';
	mmso_send( mmso_m( $id, 'email' ), 'Reminder: invoice ' . $num . ' from ' . mmso_opt( 'business' ), $h, mmso_opt( 'notify' ) );
	mmso_set( $id, 'reminders', (int) mmso_m( $id, 'reminders' ) + 1 );
	mmso_set( $id, 'last_reminder', time() );
	mmso_log( $id, 'Payment reminder emailed to ' . mmso_m( $id, 'email' ) . '.' );
	mmso_send( mmso_opt( 'notify' ), 'Reminder sent: ' . mmso_m( $id, 'school' ), '<p>I emailed ' . esc_html( mmso_m( $id, 'school' ) ) . ' a payment reminder for invoice ' . esc_html( $num ) . '.</p>' . mmso_btn( mmso_admin_url( $id ), 'Open it in School Orders' ) );
}

/* ---------------------------------------------------------------------------
 * Admin
 * ------------------------------------------------------------------------- */

add_action( 'admin_menu', function () {
	add_submenu_page( 'woocommerce', 'School Orders', 'School Orders', 'manage_woocommerce', 'mm-school-orders', 'mmso_admin_page' );
}, 60 );

/** What she needs to do next, in plain words. */
function mmso_next( $id ) {
	$s = mmso_m( $id, 'stage' );
	$o = mmso_order( $id );
	switch ( $s ) {
		case 'request':
			if ( ! $o && '' === trim( (string) mmso_m( $id, 'items' ) ) ) {
				return 'Waiting for them to tell you what they want';
			}
			return ! $o ? 'Make the quote' : ( (float) $o->get_total() > 0 ? 'Email the quote' : 'Add products to the quote' );
		case 'quoted':
			return 'Waiting for their PO';
		case 'po':
			return 'Email the invoice';
		case 'invoiced':
			$due = (int) mmso_m( $id, 'due' );
			return $due && time() > $due ? 'Overdue since ' . mmso_date( $due ) : 'Waiting for payment (due ' . mmso_date( $due ) . ')';
		case 'paid':
			return 'Done';
	}
	return '';
}

function mmso_open_summary() {
	$ids   = get_posts( array( 'post_type' => MMSO_CPT, 'posts_per_page' => 500, 'fields' => 'ids' ) );
	$owed  = 0;
	$late  = 0;
	$lated = 0;
	$todo  = 0;
	foreach ( $ids as $id ) {
		$s = mmso_m( $id, 'stage' );
		if ( 'invoiced' === $s ) {
			$o     = mmso_order( $id );
			$t     = $o ? (float) $o->get_total() : 0;
			$owed += $t;
			if ( (int) mmso_m( $id, 'due' ) && time() > (int) mmso_m( $id, 'due' ) ) {
				$late++;
				$lated += $t;
			}
		} elseif ( 0 === strpos( mmso_next( $id ), 'Make' ) || 0 === strpos( mmso_next( $id ), 'Email' ) || 0 === strpos( mmso_next( $id ), 'Add' ) ) {
			$todo++;
		}
	}
	return compact( 'owed', 'late', 'lated', 'todo' );
}

// A small reminder at the top of the dashboard so nothing gets forgotten.
add_action( 'admin_notices', function () {
	if ( ! current_user_can( 'manage_woocommerce' ) || ( isset( $_GET['page'] ) && 'mm-school-orders' === $_GET['page'] ) ) { // phpcs:ignore
		return;
	}
	$s = mmso_open_summary();
	if ( ! $s['late'] && ! $s['todo'] ) {
		return;
	}
	$bits = array();
	if ( $s['todo'] ) {
		$bits[] = $s['todo'] . ' waiting on you';
	}
	if ( $s['late'] ) {
		$bits[] = $s['late'] . ' overdue (' . mmso_money( $s['lated'] ) . ')';
	}
	echo '<div class="notice notice-info"><p><strong>School orders:</strong> ' . esc_html( implode( ', ', $bits ) ) . '. <a href="' . esc_url( mmso_admin_url() ) . '">Open School Orders</a></p></div>';
} );

add_action( 'admin_post_mmso_admin', function () {
	if ( ! current_user_can( 'manage_woocommerce' ) ) {
		wp_die( 'Not allowed' );
	}
	check_admin_referer( 'mmso_admin' );
	$p  = wp_unslash( $_POST ); // phpcs:ignore
	$do = sanitize_key( $p['do'] ?? '' );
	$id = (int) ( $p['id'] ?? 0 );
	$msg = '';

	if ( 'settings' === $do ) {
		$o = (array) get_option( 'mmso_settings', array() );
		$o['business'] = sanitize_text_field( $p['business'] ?? '' );
		$o['notify']   = sanitize_email( $p['notify'] ?? '' );
		$o['checks']   = sanitize_textarea_field( $p['checks'] ?? '' );
		$o['terms']    = max( 1, (int) ( $p['terms'] ?? 30 ) );
		$o['remind']   = empty( $p['remind'] ) ? 0 : 1;
		if ( ! empty( $_FILES['w9']['name'] ) ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
			require_once ABSPATH . 'wp-admin/includes/media.php';
			require_once ABSPATH . 'wp-admin/includes/image.php';
			$a = media_handle_upload( 'w9', 0 );
			if ( ! is_wp_error( $a ) ) {
				$o['w9'] = $a;
			}
		}
		update_option( 'mmso_settings', $o, false );
		wp_safe_redirect( add_query_arg( 'msg', 'saved', mmso_admin_url() ) );
		exit;
	}

	if ( 'new' === $do ) {
		$id = mmso_create(
			array(
				'school'  => sanitize_text_field( $p['school'] ?? '' ),
				'contact' => sanitize_text_field( $p['contact'] ?? '' ),
				'email'   => sanitize_email( $p['email'] ?? '' ),
				'items'   => sanitize_textarea_field( $p['items'] ?? '' ),
			),
			'Added by hand.'
		);
		if ( ! empty( $p['welcome'] ) && is_email( mmso_m( $id, 'email' ) ) ) {
			mmso_mail_welcome( $id );
		}
		wp_safe_redirect( mmso_admin_url( $id ) );
		exit;
	}

	if ( ! $id || MMSO_CPT !== get_post_type( $id ) ) {
		wp_die( 'Order not found' );
	}

	if ( 'save' === $do ) {
		foreach ( array( 'school', 'contact', 'phone', 'teacher', 'po_number' ) as $k ) {
			mmso_set( $id, $k, sanitize_text_field( $p[ $k ] ?? '' ) );
		}
		foreach ( array( 'email', 'temail' ) as $k ) {
			mmso_set( $id, $k, sanitize_email( $p[ $k ] ?? '' ) );
		}
		foreach ( array( 'address', 'items', 'notes' ) as $k ) {
			mmso_set( $id, $k, sanitize_textarea_field( $p[ $k ] ?? '' ) );
		}
		wp_update_post( array( 'ID' => $id, 'post_title' => mmso_m( $id, 'school' ) ) );
		$msg = 'saved';
	} elseif ( 'make_quote' === $do && ! mmso_order( $id ) ) {
		$o    = wc_create_order( array( 'status' => 'pending', 'created_via' => 'school_order' ) );
		$name = explode( ' ', trim( (string) mmso_m( $id, 'contact' ) ), 2 );
		$o->set_billing_first_name( $name[0] ?? '' );
		$o->set_billing_last_name( $name[1] ?? '' );
		$o->set_billing_company( mmso_m( $id, 'school' ) );
		// The teacher's email gets the download links, if we have one.
		$o->set_billing_email( mmso_m( $id, 'temail' ) ? mmso_m( $id, 'temail' ) : mmso_m( $id, 'email' ) );
		$o->set_billing_phone( mmso_m( $id, 'phone' ) );
		$lines = array_values( array_filter( array_map( 'trim', explode( "\n", (string) mmso_m( $id, 'address' ) ) ) ) );
		$o->set_billing_address_1( $lines[0] ?? '' );
		$o->set_billing_address_2( implode( ', ', array_slice( $lines, 1 ) ) );
		$o->update_meta_data( '_mm_school_order', $id );
		$o->save();
		$o->add_order_note( 'School order for ' . mmso_m( $id, 'school' ) . '. Tracked in WooCommerce > School Orders.' );
		mmso_set( $id, 'order_id', $o->get_id() );
		mmso_log( $id, 'Quote started as WooCommerce order ' . $o->get_order_number() . '.' );
		wp_safe_redirect( $o->get_edit_order_url() );
		exit;
	} elseif ( 'send_quote' === $do ) {
		mmso_set( $id, 'quote_sent', time() );
		mmso_mail_doc( $id, 'quote' );
		mmso_set( $id, 'stage', 'quoted' );
		mmso_log( $id, 'Quote emailed to ' . mmso_m( $id, 'email' ) . '.' );
		$msg = 'quote';
	} elseif ( 'po' === $do ) {
		mmso_set( $id, 'po_number', sanitize_text_field( $p['po_number'] ?? '' ) );
		if ( ! empty( $_FILES['po_file']['name'] ) ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
			require_once ABSPATH . 'wp-admin/includes/media.php';
			require_once ABSPATH . 'wp-admin/includes/image.php';
			$a = media_handle_upload( 'po_file', 0 );
			if ( ! is_wp_error( $a ) ) {
				mmso_set( $id, 'po_file', $a );
			}
		}
		mmso_set( $id, 'po_date', time() );
		mmso_set( $id, 'stage', 'po' );
		mmso_log( $id, 'PO ' . mmso_m( $id, 'po_number' ) . ' received.' );
		$o = mmso_order( $id );
		if ( $o ) {
			$o->update_meta_data( '_mm_po_number', mmso_m( $id, 'po_number' ) );
			$o->save();
		}
		$msg = 'po';
	} elseif ( 'deliver' === $do ) {
		$o = mmso_order( $id );
		if ( $o ) {
			$o->update_meta_data( '_mm_delivered', time() );
			$o->save();
			wc_downloadable_product_permissions( $o->get_id(), true );
			$o = wc_get_order( $o->get_id() );
			$links = '';
			foreach ( $o->get_downloadable_items() as $d ) {
				$links .= '<li><a href="' . esc_url( $d['download_url'] ) . '">' . esc_html( $d['product_name'] . ( $d['download_name'] && $d['download_name'] !== $d['product_name'] ? ': ' . $d['download_name'] : '' ) ) . '</a></li>';
			}
			$to = $o->get_billing_email();
			$h  = '<p>Hi' . ( mmso_m( $id, 'teacher' ) ? ' ' . esc_html( mmso_m( $id, 'teacher' ) ) : '' ) . '!</p><p>' . esc_html( mmso_m( $id, 'school' ) ) . ' ordered these resources for you. Here are your downloads:</p><ul>' . $links . '</ul><p>Save them somewhere safe (the links are tied to this email address). Enjoy!</p><p>Toluca<br>' . esc_html( mmso_opt( 'business' ) ) . '</p>';
			mmso_send( $to, 'Your Markers and Minions resources are ready', $h, mmso_opt( 'notify' ) );
			$o->add_order_note( 'Files sent to ' . $to . ' before payment (school purchase order).' );
			mmso_log( $id, 'Files sent to ' . $to . '.' );
			mmso_set( $id, 'delivered', time() );
		}
		$msg = 'delivered';
	} elseif ( 'send_invoice' === $do ) {
		mmso_set( $id, 'invoice_sent', time() );
		mmso_set( $id, 'due', time() + (int) mmso_opt( 'terms' ) * DAY_IN_SECONDS );
		mmso_mail_doc( $id, 'invoice' );
		mmso_set( $id, 'stage', 'invoiced' );
		mmso_log( $id, 'Invoice emailed to ' . mmso_m( $id, 'email' ) . ', due ' . mmso_date( mmso_m( $id, 'due' ) ) . '.' );
		$msg = 'invoice';
	} elseif ( 'welcome' === $do ) {
		mmso_mail_welcome( $id );
		$msg = 'welcomed';
	} elseif ( 'remind' === $do ) {
		mmso_send_reminder( $id );
		$msg = 'reminded';
	} elseif ( 'paid' === $do ) {
		$how = sanitize_text_field( $p['paid_how'] ?? '' );
		mmso_set( $id, 'stage', 'paid' );
		mmso_set( $id, 'paid', time() );
		mmso_set( $id, 'paid_how', $how );
		mmso_log( $id, 'Marked paid' . ( $how ? ': ' . $how : '' ) . '.' );
		$o = mmso_order( $id );
		if ( $o && ! $o->get_date_paid() ) {
			$o->set_date_paid( time() );
			$o->set_payment_method_title( $how ? $how : 'Purchase order' );
			$o->save();
			if ( 'completed' !== $o->get_status() ) {
				$o->update_status( 'completed', 'Paid by purchase order' . ( $how ? ' (' . $how . ')' : '' ) . '.' );
			} else {
				$o->add_order_note( 'Paid by purchase order' . ( $how ? ' (' . $how . ')' : '' ) . '.' );
			}
		}
		$msg = 'paid';
	} elseif ( 'stage' === $do ) {
		$s = sanitize_key( $p['stage'] ?? '' );
		if ( isset( mmso_stages()[ $s ] ) ) {
			mmso_set( $id, 'stage', $s );
			mmso_log( $id, 'Moved to "' . mmso_stages()[ $s ] . '".' );
		}
		$msg = 'saved';
	}
	wp_safe_redirect( add_query_arg( 'msg', $msg, mmso_admin_url( $id ) ) );
	exit;
} );

// Back from editing the WooCommerce order: a link to return to the school order.
add_action( 'woocommerce_admin_order_data_after_order_details', function ( $order ) {
	$id = (int) $order->get_meta( '_mm_school_order' );
	if ( $id ) {
		echo '<p class="form-field form-field-wide" style="background:#fdf1f4;padding:10px 12px;border-radius:8px"><strong>School order.</strong> Add the products, click <em>Recalculate</em>, then <em>Create</em> or <em>Update</em>. Then <a href="' . esc_url( mmso_admin_url( $id ) ) . '">go back to School Orders</a> to email the quote.</p>';
	}
} );

function mmso_admin_page() {
	if ( ! current_user_can( 'manage_woocommerce' ) ) {
		return;
	}
	$id     = isset( $_GET['id'] ) ? (int) $_GET['id'] : 0; // phpcs:ignore
	$msgs   = array(
		'saved'     => 'Saved.',
		'quote'     => 'Quote emailed.',
		'po'        => 'PO saved.',
		'invoice'   => 'Invoice emailed.',
		'paid'      => 'Marked as paid.',
		'reminded'  => 'Reminder emailed.',
		'delivered' => 'Files sent to the teacher.',
		'welcomed'  => 'Welcome note with the status page emailed.',
	);
	$msg    = sanitize_key( $_GET['msg'] ?? '' ); // phpcs:ignore
	$stages = mmso_stages();
	echo '<div class="wrap mmso">';
	echo '<style>.mmso .pill{display:inline-block;padding:3px 10px;border-radius:999px;font-weight:600;font-size:12px;background:#eef7f6;color:#2f6f73}.mmso .pill.request,.mmso .pill.po{background:#fdf1f4;color:#b34a6c}.mmso .pill.invoiced{background:#fff6dd;color:#8a6d00}.mmso .pill.paid{background:#e6f5ea;color:#2e7d4a}.mmso .late{color:#b32d2e;font-weight:700}.mmso .cards{display:flex;gap:14px;margin:14px 0 18px;flex-wrap:wrap}.mmso .card2{background:#fff;border:1px solid #dcdcde;border-radius:10px;padding:14px 18px;min-width:180px}.mmso .card2 b{display:block;font-size:22px}.mmso .steps{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px;margin:16px 0}.mmso .step{background:#fff;border:1px solid #dcdcde;border-radius:10px;padding:14px}.mmso .step.on{border-color:#D4688A;box-shadow:0 0 0 2px #fbe2ea}.mmso .step.done{opacity:.75}.mmso .step h3{margin:0 0 8px;font-size:14px}.mmso .box{background:#fff;border:1px solid #dcdcde;border-radius:10px;padding:16px;margin:0 0 16px}.mmso textarea{width:100%}.mmso .grid2{display:grid;grid-template-columns:1fr 1fr;gap:10px 16px}.mmso .grid2 label{display:block;font-weight:600}.mmso .grid2 input{width:100%}@media(max-width:900px){.mmso .steps,.mmso .grid2{grid-template-columns:1fr}}</style>';
	if ( isset( $msgs[ $msg ] ) ) {
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html( $msgs[ $msg ] ) . '</p></div>';
	}
	if ( $id && MMSO_CPT === get_post_type( $id ) ) {
		mmso_admin_one( $id );
	} else {
		mmso_admin_list();
	}
	echo '</div>';
}

function mmso_form_open( $do, $id = 0, $files = false ) {
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"' . ( $files ? ' enctype="multipart/form-data"' : '' ) . '>';
	wp_nonce_field( 'mmso_admin' );
	echo '<input type="hidden" name="action" value="mmso_admin"><input type="hidden" name="do" value="' . esc_attr( $do ) . '"><input type="hidden" name="id" value="' . (int) $id . '">';
}

function mmso_admin_list() {
	$view = sanitize_key( $_GET['view'] ?? 'open' ); // phpcs:ignore
	$s    = mmso_open_summary();
	$page = get_permalink( (int) get_option( 'mmso_page_id' ) );
	echo '<h1 class="wp-heading-inline">School Orders</h1> <a href="#mmso-new" class="page-title-action" onclick="document.getElementById(\'mmso-new\').style.display=\'block\';return false">Add one by hand</a>';
	if ( $page ) {
		echo ' <a href="' . esc_url( $page ) . '" class="page-title-action" target="_blank">See the School Orders page</a>';
	}
	echo '<div class="cards"><div class="card2">Owed to you<b>' . esc_html( mmso_money( $s['owed'] ) ) . '</b></div><div class="card2">Overdue<b class="' . ( $s['late'] ? 'late' : '' ) . '">' . (int) $s['late'] . ( $s['late'] ? ' (' . esc_html( mmso_money( $s['lated'] ) ) . ')' : '' ) . '</b></div><div class="card2">Waiting on you<b>' . (int) $s['todo'] . '</b></div></div>';

	echo '<div id="mmso-new" class="box" style="display:none"><h2 style="margin-top:0">Add a school order</h2><p>For requests that come in by email instead of the form.</p>';
	mmso_form_open( 'new' );
	echo '<div class="grid2"><p><label>School or district</label><input name="school" required></p><p><label>Contact name</label><input name="contact"></p><p><label>Contact email</label><input type="email" name="email"></p><p><label>What they want</label><input name="items"></p></div><p><label><input type="checkbox" name="welcome" value="1" checked> Email them a welcome note with your W-9 and their order status page</label></p>';
	submit_button( 'Add school order', 'primary', 'submit', false );
	echo '</form></div>';

	$tabs = array( 'open' => 'Open', 'paid' => 'Paid', 'all' => 'All' );
	echo '<ul class="subsubsub">';
	$i = 0;
	foreach ( $tabs as $k => $l ) {
		echo '<li><a href="' . esc_url( add_query_arg( 'view', $k, mmso_admin_url() ) ) . '"' . ( $view === $k ? ' class="current"' : '' ) . '>' . esc_html( $l ) . '</a>' . ( ++$i < count( $tabs ) ? ' | ' : '' ) . '</li>';
	}
	echo '</ul><br class="clear">';

	$args = array( 'post_type' => MMSO_CPT, 'posts_per_page' => 300, 'orderby' => 'date', 'order' => 'DESC' );
	$ids  = get_posts( $args + array( 'fields' => 'ids' ) );
	$rows = array();
	foreach ( $ids as $id ) {
		$st = mmso_m( $id, 'stage' );
		if ( 'open' === $view && in_array( $st, array( 'paid', 'closed' ), true ) ) {
			continue;
		}
		if ( 'paid' === $view && 'paid' !== $st ) {
			continue;
		}
		$rows[] = $id;
	}
	echo '<table class="widefat striped"><thead><tr><th>School</th><th>Contact</th><th>Amount</th><th>Stage</th><th>PO</th><th>Next step</th><th>Started</th></tr></thead><tbody>';
	if ( ! $rows ) {
		echo '<tr><td colspan="7">Nothing here yet. When a school fills out the form on your School Orders page, it shows up here.</td></tr>';
	}
	foreach ( $rows as $id ) {
		$o    = mmso_order( $id );
		$st   = mmso_m( $id, 'stage' );
		$next = mmso_next( $id );
		echo '<tr><td><a href="' . esc_url( mmso_admin_url( $id ) ) . '"><strong>' . esc_html( mmso_m( $id, 'school' ) ) . '</strong></a></td><td>' . esc_html( mmso_m( $id, 'contact' ) ) . '<br><small>' . esc_html( mmso_m( $id, 'email' ) ) . '</small></td><td>' . ( $o ? esc_html( mmso_money( $o->get_total() ) ) : '&mdash;' ) . '</td><td><span class="pill ' . esc_attr( $st ) . '">' . esc_html( mmso_stages()[ $st ] ?? $st ) . '</span></td><td>' . esc_html( mmso_m( $id, 'po_number' ) ) . '</td><td' . ( 0 === strpos( $next, 'Overdue' ) ? ' class="late"' : '' ) . '>' . esc_html( $next ) . '</td><td>' . esc_html( get_the_date( 'M j', $id ) ) . '</td></tr>';
	}
	echo '</tbody></table>';

	// Settings.
	$w9 = mmso_w9_url();
	echo '<div class="box" style="margin-top:22px"><h2 style="margin-top:0">Settings</h2>';
	mmso_form_open( 'settings', 0, true );
	echo '<div class="grid2">'
		. '<p><label>Business name (on quotes, invoices and checks)</label><input name="business" value="' . esc_attr( mmso_opt( 'business' ) ) . '"></p>'
		. '<p><label>Send school order emails to</label><input type="email" name="notify" value="' . esc_attr( mmso_opt( 'notify' ) ) . '"></p>'
		. '<p><label>Mail checks to (leave empty to only take card payments)</label><textarea name="checks" rows="3">' . esc_textarea( mmso_opt( 'checks' ) ) . '</textarea></p>'
		. '<p><label>Payment due (days after the invoice)</label><input type="number" min="1" name="terms" value="' . (int) mmso_opt( 'terms' ) . '"></p>'
		. '<p><label>W-9 (PDF)</label>' . ( $w9 ? '<a href="' . esc_url( $w9 ) . '" target="_blank">Current W-9</a><br>Replace: ' : '' ) . '<input type="file" name="w9" accept="application/pdf,image/*"></p>'
		. '<p><label><input type="checkbox" name="remind" value="1"' . checked( (int) mmso_opt( 'remind' ), 1, false ) . ' style="width:auto"> Email schools a friendly reminder when an invoice is overdue (once a week, up to 3 times). You get a copy each time.</label></p>'
		. '</div>';
	submit_button( 'Save settings', 'secondary', 'submit', false );
	echo '</form></div>';
}

function mmso_admin_one( $id ) {
	$o   = mmso_order( $id );
	$st  = mmso_m( $id, 'stage' );
	$ord = array_keys( mmso_stages() );
	$at  = array_search( $st, $ord, true );
	echo '<p><a href="' . esc_url( mmso_admin_url() ) . '">&larr; All school orders</a></p>';
	echo '<h1>' . esc_html( mmso_m( $id, 'school' ) ) . ' <span class="pill ' . esc_attr( $st ) . '">' . esc_html( mmso_stages()[ $st ] ?? $st ) . '</span></h1>';
	echo '<p style="font-size:15px"><strong>Next step:</strong> ' . esc_html( mmso_next( $id ) ) . '</p>';
	echo '<p><a href="' . esc_url( mmso_status_url( $id ) ) . '" target="_blank">See their order status page</a> (the school sees this; the link is in every email they get)</p>';
	mmso_form_open( 'welcome', $id );
	submit_button( 'Email them the welcome note and status page', 'link', 'submit', false );
	echo '</form>';

	$cls = function ( $n ) use ( $at, $ord ) {
		$i = array_search( $n, $ord, true );
		return $i < $at ? 'step done' : ( $i === $at ? 'step on' : 'step' );
	};

	echo '<div class="steps">';
	// 1. Quote.
	echo '<div class="' . esc_attr( $cls( 'request' ) ) . '"><h3>1. Quote</h3>';
	if ( ! $o ) {
		echo '<p>This makes a WooCommerce order you add the products to. It doesn&#8217;t charge anyone.</p>';
		mmso_form_open( 'make_quote', $id );
		submit_button( 'Make the quote', 'primary', 'submit', false );
		echo '</form>';
	} else {
		echo '<p>Order <a href="' . esc_url( $o->get_edit_order_url() ) . '">' . esc_html( $o->get_order_number() ) . '</a>: <strong>' . esc_html( mmso_money( $o->get_total() ) ) . '</strong> (' . count( $o->get_items() ) . ' items)</p>';
		echo '<p><a href="' . esc_url( $o->get_edit_order_url() ) . '">Add or change products</a> &middot; <a href="' . esc_url( mmso_doc_url( $id, 'quote' ) ) . '" target="_blank">Preview quote</a></p>';
		if ( (float) $o->get_total() > 0 ) {
			mmso_form_open( 'send_quote', $id );
			submit_button( mmso_m( $id, 'quote_sent' ) ? 'Email the quote again' : 'Email the quote', 'request' === $st ? 'primary' : 'secondary', 'submit', false );
			echo '</form>';
		}
		if ( mmso_m( $id, 'quote_sent' ) ) {
			echo '<p><small>Sent ' . esc_html( mmso_date( mmso_m( $id, 'quote_sent' ) ) ) . '</small></p>';
		}
	}
	echo '</div>';

	// 2. PO.
	echo '<div class="' . esc_attr( $cls( 'po' ) ) . '"><h3>2. Purchase order</h3>';
	mmso_form_open( 'po', $id, true );
	echo '<p><label>PO number<br><input name="po_number" value="' . esc_attr( mmso_m( $id, 'po_number' ) ) . '"></label></p><p><label>PO file (optional)<br><input type="file" name="po_file"></label></p>';
	submit_button( mmso_m( $id, 'po_date' ) ? 'Update PO' : 'Save the PO', 'quoted' === $st ? 'primary' : 'secondary', 'submit', false );
	echo '</form>';
	if ( mmso_m( $id, 'po_file' ) ) {
		echo '<p><a href="' . esc_url( wp_get_attachment_url( (int) mmso_m( $id, 'po_file' ) ) ) . '" target="_blank">View PO file</a></p>';
	}
	if ( $o && mmso_m( $id, 'po_date' ) && ! mmso_m( $id, 'delivered' ) && 'paid' !== $st ) {
		echo '<p style="margin-top:12px">Ready to send the files now?</p>';
		mmso_form_open( 'deliver', $id );
		submit_button( 'Send the files to ' . ( $o->get_billing_email() ? $o->get_billing_email() : 'the teacher' ), 'secondary', 'submit', false );
		echo '</form>';
	} elseif ( mmso_m( $id, 'delivered' ) ) {
		echo '<p><small>Files sent ' . esc_html( mmso_date( mmso_m( $id, 'delivered' ) ) ) . '</small></p>';
	}
	echo '</div>';

	// 3. Invoice.
	echo '<div class="' . esc_attr( $cls( 'invoiced' ) ) . '"><h3>3. Invoice</h3>';
	if ( $o ) {
		echo '<p><a href="' . esc_url( mmso_doc_url( $id, 'invoice' ) ) . '" target="_blank">Preview invoice</a></p>';
		mmso_form_open( 'send_invoice', $id );
		submit_button( mmso_m( $id, 'invoice_sent' ) ? 'Email the invoice again' : 'Email the invoice', 'po' === $st ? 'primary' : 'secondary', 'submit', false );
		echo '</form>';
		if ( mmso_m( $id, 'invoice_sent' ) ) {
			echo '<p><small>Sent ' . esc_html( mmso_date( mmso_m( $id, 'invoice_sent' ) ) ) . ', due ' . esc_html( mmso_date( mmso_m( $id, 'due' ) ) ) . '</small></p>';
		}
	} else {
		echo '<p>Make the quote first.</p>';
	}
	echo '</div>';

	// 4. Paid.
	echo '<div class="' . esc_attr( $cls( 'paid' ) ) . '"><h3>4. Payment</h3>';
	if ( 'paid' === $st ) {
		echo '<p><strong>Paid ' . esc_html( mmso_date( mmso_m( $id, 'paid' ) ) ) . '</strong>' . ( mmso_m( $id, 'paid_how' ) ? '<br>' . esc_html( mmso_m( $id, 'paid_how' ) ) : '' ) . '</p>';
	} else {
		echo '<p>Card payments made from the invoice mark this paid on their own.</p>';
		mmso_form_open( 'paid', $id );
		echo '<p><label>Paid how? (check number, card, ACH)<br><input name="paid_how" placeholder="Check #1234"></label></p>';
		submit_button( 'Mark as paid', 'invoiced' === $st ? 'primary' : 'secondary', 'submit', false );
		echo '</form>';
		if ( 'invoiced' === $st ) {
			mmso_form_open( 'remind', $id );
			echo '<p style="margin-top:10px">';
			submit_button( 'Email a payment reminder now', 'link', 'submit', false );
			echo '</p></form>';
			if ( (int) mmso_m( $id, 'reminders' ) ) {
				echo '<p><small>' . (int) mmso_m( $id, 'reminders' ) . ' reminder(s) sent</small></p>';
			}
		}
	}
	echo '</div></div>';

	// Details.
	echo '<div class="box"><h2 style="margin-top:0">Details</h2>';
	mmso_form_open( 'save', $id );
	$f = array(
		'school'  => 'School or district',
		'contact' => 'Contact name (office or purchasing)',
		'email'   => 'Contact email (gets quotes, invoices, reminders)',
		'phone'   => 'Phone',
		'teacher' => 'Teacher getting the files',
		'temail'  => 'Teacher email (gets the download links)',
	);
	echo '<div class="grid2">';
	foreach ( $f as $k => $l ) {
		echo '<p><label>' . esc_html( $l ) . '</label><input name="' . esc_attr( $k ) . '" value="' . esc_attr( mmso_m( $id, $k ) ) . '"></p>';
	}
	echo '<p><label>Billing address</label><textarea name="address" rows="3">' . esc_textarea( mmso_m( $id, 'address' ) ) . '</textarea></p>';
	echo '<p><label>What they asked for</label><textarea name="items" rows="3">' . esc_textarea( mmso_m( $id, 'items' ) ) . '</textarea></p>';
	echo '<p><label>Your notes</label><textarea name="notes" rows="3">' . esc_textarea( mmso_m( $id, 'notes' ) ) . '</textarea></p>';
	echo '<input type="hidden" name="po_number" value="' . esc_attr( mmso_m( $id, 'po_number' ) ) . '">';
	echo '</div>';
	submit_button( 'Save details', 'secondary', 'submit', false );
	echo '</form>';
	if ( $o && mmso_m( $id, 'temail' ) && $o->get_billing_email() !== mmso_m( $id, 'temail' ) ) {
		echo '<p><small>Heads up: the WooCommerce order sends download links to ' . esc_html( $o->get_billing_email() ) . '. Change the billing email on the order if the teacher&#8217;s email changed.</small></p>';
	}
	echo '</div>';

	// History.
	echo '<div class="box"><h2 style="margin-top:0">History</h2><ul>';
	foreach ( array_reverse( (array) mmso_m( $id, 'log' ) ) as $l ) {
		if ( is_array( $l ) ) {
			echo '<li><strong>' . esc_html( wp_date( 'M j, g:i a', (int) $l[0] ) ) . '</strong> ' . esc_html( $l[1] ) . '</li>';
		}
	}
	echo '</ul>';
	mmso_form_open( 'stage', $id );
	echo '<p>Move to a different stage by hand: <select name="stage">';
	foreach ( mmso_stages() as $k => $l ) {
		echo '<option value="' . esc_attr( $k ) . '"' . selected( $st, $k, false ) . '>' . esc_html( $l ) . '</option>';
	}
	echo '</select> ';
	submit_button( 'Move', 'secondary', 'submit', false );
	echo '</p></form></div>';
}

/* ---------------------------------------------------------------------------
 * "Ordering for a school?" note on the shop page, right under the finder.
 * (The homepage has its own line, in home-view.html.)
 * ------------------------------------------------------------------------- */

function mmso_strip_html( $medium ) {
	$url = add_query_arg( array( 'utm_source' => 'website', 'utm_medium' => $medium, 'utm_campaign' => 'school_orders' ), home_url( '/school-orders/' ) );
	return '<div class="mmso-strip"><span>&#127979;</span><p><strong>Ordering for a school or district?</strong> I accept purchase orders. <a href="' . esc_url( $url ) . '">Request a quote &rarr;</a></p></div>'
		. '<style>.mmso-strip{display:flex;align-items:center;gap:12px;max-width:1180px;margin:14px auto 6px;padding:12px 18px;background:#fff;border:1px solid #e1ecea;border-radius:14px;font-family:Outfit,system-ui,sans-serif}.mmso-strip span{font-size:22px}.mmso-strip p{margin:0!important;font-size:15.5px;color:#4f5f5f}.mmso-strip a{color:#397E83!important;font-weight:700;text-decoration:none!important}</style>';
}

add_filter( 'do_shortcode_tag', function ( $out ) {
	if ( ! is_string( $out ) || false === strpos( $out, 'window.mmfCfg=' ) || false !== strpos( $out, 'mmso-strip' ) || ! function_exists( 'mmmd_finder_here' ) || ! mmmd_finder_here() ) {
		return $out;
	}
	$i = strpos( $out, '</script>', strpos( $out, 'window.mmfCfg=' ) );
	return false === $i ? $out : substr( $out, 0, $i + 9 ) . mmso_strip_html( 'shop' ) . substr( $out, $i + 9 );
}, 40 );

