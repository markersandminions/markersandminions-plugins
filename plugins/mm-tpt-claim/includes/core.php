<?php
/**
 * Core: tables, TPT sales import, product mapping, claim checks and granting.
 *
 * Privacy: only the TPT order number, TPT product ID, sale date and a one-way hash of the
 * buyer's last name are stored. No names, addresses or emails from TPT are kept on the site.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mmtc_sales_table() {
	global $wpdb;
	return $wpdb->prefix . 'mm_tpt_sales';
}

function mmtc_claims_table() {
	global $wpdb;
	return $wpdb->prefix . 'mm_tpt_claims';
}

function mmtc_install() {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$c = $wpdb->get_charset_collate();
	dbDelta( 'CREATE TABLE ' . mmtc_sales_table() . " (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		order_id bigint(20) unsigned NOT NULL,
		tpt_pid bigint(20) unsigned NOT NULL,
		lname char(32) NOT NULL DEFAULT '',
		sale_date date DEFAULT NULL,
		PRIMARY KEY  (id),
		UNIQUE KEY ord_pid (order_id,tpt_pid),
		KEY tpt_pid (tpt_pid)
	) $c;" );
	dbDelta( 'CREATE TABLE ' . mmtc_claims_table() . " (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		order_id bigint(20) unsigned NOT NULL,
		user_id bigint(20) unsigned NOT NULL,
		lname char(32) NOT NULL DEFAULT '',
		status varchar(20) NOT NULL DEFAULT 'pending',
		wc_order_id bigint(20) unsigned NOT NULL DEFAULT 0,
		products text,
		created datetime NOT NULL,
		updated datetime NOT NULL,
		PRIMARY KEY  (id),
		UNIQUE KEY order_id (order_id),
		KEY user_id (user_id),
		KEY status (status)
	) $c;" );
	update_option( 'mmtc_db', MMTC_VER, false );
	mmtc_maybe_make_page();
}

/* The claim page is created as a DRAFT, so nothing goes live until Toluca publishes it. */
function mmtc_maybe_make_page() {
	if ( get_page_by_path( MMTC_SLUG, OBJECT, 'page' ) ) {
		return;
	}
	wp_insert_post( array(
		'post_type'    => 'page',
		'post_status'  => 'draft',
		'post_name'    => MMTC_SLUG,
		'post_title'   => 'Bring Your TPT Purchases',
		'post_content' => '[mm_tpt_claim]',
		'meta_input'   => array( '_wp_page_template' => 'elementor_header_footer' ), // Site header and footer, no big page title.
	) );
}

function mmtc_page_url() {
	$p = get_page_by_path( MMTC_SLUG, OBJECT, 'page' );
	return $p ? get_permalink( $p ) : home_url( '/' . MMTC_SLUG . '/' );
}

/* ---------- names ---------- */

function mmtc_norm( $s ) {
	$s = remove_accents( (string) $s );
	$s = strtolower( $s );
	return preg_replace( '/[^a-z]/', '', $s );
}

/* Last name = last word of the TPT buyer name, ignoring suffixes like Jr or III. */
function mmtc_last_from_buyer( $buyer ) {
	$parts = preg_split( '/\s+/', trim( (string) $buyer ) );
	$parts = array_values( array_filter( $parts, function ( $p ) {
		return '' !== mmtc_norm( $p ) && ! in_array( mmtc_norm( $p ), array( 'jr', 'sr', 'ii', 'iii', 'iv' ), true );
	} ) );
	return $parts ? end( $parts ) : '';
}

function mmtc_hash( $last ) {
	$n = mmtc_norm( $last );
	return '' === $n ? '' : md5( 'mmtpt|' . $n );
}

/* ---------- import ---------- */

/**
 * Imports one TPT "Sales Details" CSV (as downloaded from TPT, any year). Safe to re-run:
 * rows already loaded are skipped. Returns array( rows_read, rows_added ).
 */
function mmtc_import_csv( $path ) {
	global $wpdb;
	$fh = fopen( $path, 'r' ); // phpcs:ignore
	if ( ! $fh ) {
		return array( 0, 0 );
	}
	$hdr = null;
	while ( ( $r = fgetcsv( $fh ) ) !== false ) {
		if ( isset( $r[0] ) && '#' === trim( preg_replace( '/^\xEF\xBB\xBF/', '', $r[0] ) ) ) {
			$hdr = array_map( 'trim', $r );
			break;
		}
	}
	if ( ! $hdr ) {
		fclose( $fh ); // phpcs:ignore
		return array( 0, 0 );
	}
	$ix = array_flip( $hdr );
	foreach ( array( 'Date', 'Order Id', 'Product', 'Buyer' ) as $need ) {
		if ( ! isset( $ix[ $need ] ) ) {
			fclose( $fh ); // phpcs:ignore
			return array( 0, 0 );
		}
	}
	$titles = get_option( 'mmtc_titles', array() );
	$titles = is_array( $titles ) ? $titles : array();
	$read   = 0;
	$added  = 0;
	$batch  = array();
	$flush  = function () use ( &$batch, &$added, $wpdb ) {
		if ( ! $batch ) {
			return;
		}
		$sql    = 'INSERT IGNORE INTO ' . mmtc_sales_table() . ' (order_id,tpt_pid,lname,sale_date) VALUES ' . implode( ',', $batch );
		$added += (int) $wpdb->query( $sql ); // phpcs:ignore
		$batch  = array();
	};
	while ( ( $r = fgetcsv( $fh ) ) !== false ) {
		if ( ! isset( $r[0] ) || ! ctype_digit( trim( $r[0] ) ) ) {
			continue;
		}
		$oid = (int) $r[ $ix['Order Id'] ];
		$pid = isset( $ix['Product Id'] ) ? (int) $r[ $ix['Product Id'] ] : 0;
		if ( ! $pid ) {
			// Very old reports without a Product Id column: fall back to a known title.
			$pid = (int) array_search( trim( $r[ $ix['Product'] ] ), $titles, true );
		}
		if ( ! $oid || ! $pid ) {
			continue;
		}
		++$read;
		if ( ! isset( $titles[ $pid ] ) ) {
			$titles[ $pid ] = trim( $r[ $ix['Product'] ] );
		}
		$d       = preg_match( '/^\d{4}-\d{2}-\d{2}$/', trim( $r[ $ix['Date'] ] ) ) ? trim( $r[ $ix['Date'] ] ) : null;
		$batch[] = $wpdb->prepare( '(%d,%d,%s,%s)', $oid, $pid, mmtc_hash( mmtc_last_from_buyer( $r[ $ix['Buyer'] ] ) ), $d );
		if ( count( $batch ) >= 500 ) {
			$flush();
		}
	}
	$flush();
	fclose( $fh ); // phpcs:ignore
	update_option( 'mmtc_titles', $titles, false );
	delete_transient( 'mmtc_known' );
	return array( $read, $added );
}

/* ---------- product mapping ---------- */

/** Map of TPT product ID => array of website product IDs. Manual mappings win, then exact TPT IDs on products, then title matches. */
function mmtc_map() {
	static $map = null;
	if ( null !== $map ) {
		return $map;
	}
	$map = get_transient( 'mmtc_map' );
	if ( is_array( $map ) ) {
		return $map;
	}
	global $wpdb;
	$map  = array();
	$rows = $wpdb->get_results( "SELECT pm.post_id, pm.meta_value FROM {$wpdb->postmeta} pm JOIN {$wpdb->posts} p ON p.ID = pm.post_id WHERE pm.meta_key = '_mm_tpt_slug' AND p.post_type = 'product' AND p.post_status = 'publish' AND pm.meta_value <> ''" ); // phpcs:ignore
	foreach ( $rows as $r ) {
		if ( preg_match( '/(\d{5,})\D*$/', (string) $r->meta_value, $m ) ) {
			$map[ (int) $m[1] ][] = (int) $r->post_id;
		}
	}
	$suggest = include MMTC_DIR . '/includes/suggest.php';
	foreach ( (array) $suggest as $tpt => $wid ) {
		if ( ! isset( $map[ (int) $tpt ] ) && 'publish' === get_post_status( (int) $wid ) ) {
			$map[ (int) $tpt ] = array( (int) $wid );
		}
	}
	foreach ( mmtc_manual_map() as $tpt => $wids ) {
		$map[ (int) $tpt ] = $wids; // An empty list means "this TPT product unlocks nothing".
	}
	set_transient( 'mmtc_map', $map, 6 * HOUR_IN_SECONDS );
	return $map;
}

function mmtc_manual_map() {
	$m = get_option( 'mmtc_manual', array() );
	return is_array( $m ) ? $m : array();
}

/** Website products to add for one website product: bundles expand to their items, variable products to their variations. */
function mmtc_expand( $wid ) {
	$out = array();
	$raw = get_post_meta( $wid, 'woosb_ids', true );
	$kid = array();
	if ( is_array( $raw ) ) {
		foreach ( $raw as $row ) {
			if ( is_array( $row ) && ! empty( $row['id'] ) ) {
				$kid[] = (int) $row['id'];
			}
		}
	} elseif ( is_string( $raw ) && '' !== $raw ) {
		foreach ( explode( ',', $raw ) as $part ) {
			$kid[] = (int) strtok( $part, '/' );
		}
	}
	if ( array_filter( $kid ) ) {
		foreach ( array_filter( $kid ) as $k ) {
			$out = array_merge( $out, mmtc_expand( $k ) );
		}
		return array_values( array_unique( $out ) );
	}
	$p = wc_get_product( $wid );
	if ( ! $p ) {
		return array();
	}
	if ( 'membership' === get_post_meta( $wid, '_mmmd_role', true ) || ( class_exists( 'WC_Subscriptions_Product' ) && WC_Subscriptions_Product::is_subscription( $p ) ) ) {
		return array(); // Never hand out subscriptions.
	}
	if ( $p->is_type( 'variable' ) ) {
		return array_map( 'intval', $p->get_children() );
	}
	return array( (int) $wid );
}

/* ---------- claiming ---------- */

function mmtc_sales_for_order( $oid ) {
	global $wpdb;
	return $wpdb->get_results( $wpdb->prepare( 'SELECT tpt_pid, lname FROM ' . mmtc_sales_table() . ' WHERE order_id = %d', $oid ) ); // phpcs:ignore
}

function mmtc_claim_row( $oid ) {
	global $wpdb;
	return $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM ' . mmtc_claims_table() . ' WHERE order_id = %d', $oid ) ); // phpcs:ignore
}

/**
 * Checks one TPT order number for a user. Returns array( code, data ).
 * Codes: granted, already_yours, taken, name, pending (order not loaded yet), unmapped, nothing_new, product (a TPT product number, not saved).
 */
function mmtc_check_order( $uid, $oid, $last ) {
	global $wpdb;
	$hash  = mmtc_hash( $last );
	$row   = mmtc_claim_row( $oid );
	$sales = mmtc_sales_for_order( $oid );
	if ( ! $sales && '' !== mmtc_number_kind( $oid ) ) {
		return array( 'product', array() ); // A product number can never match an order, so it isn't kept waiting.
	}
	if ( $row && (int) $row->user_id !== (int) $uid ) {
		return array( 'taken', array() );
	}
	if ( $row && 'granted' === $row->status ) {
		return array( 'already_yours', array() );
	}
	$now = current_time( 'mysql' );
	if ( ! $sales ) {
		// Not in the imported reports yet (newer than the last import, or a typo). Keep it and check again after the next import.
		if ( ! $row ) {
			$wpdb->insert( mmtc_claims_table(), array( 'order_id' => $oid, 'user_id' => $uid, 'lname' => $hash, 'status' => 'pending', 'created' => $now, 'updated' => $now ) ); // phpcs:ignore
		}
		return array( 'pending', array() );
	}
	$ok = false;
	foreach ( $sales as $s ) {
		if ( $s->lname && hash_equals( $s->lname, $hash ) ) {
			$ok = true;
		}
	}
	if ( ! $ok ) {
		return array( 'name', array() );
	}
	$map  = mmtc_map();
	$wids = array();
	$miss = array();
	foreach ( $sales as $s ) {
		if ( isset( $map[ (int) $s->tpt_pid ] ) ) {
			foreach ( $map[ (int) $s->tpt_pid ] as $w ) {
				$wids = array_merge( $wids, mmtc_expand( $w ) );
			}
		} else {
			$miss[] = (int) $s->tpt_pid;
		}
	}
	$wids = array_values( array_unique( array_filter( $wids ) ) );
	if ( ! $wids ) {
		$st = $miss ? 'unmapped' : 'nothing';
		if ( $row ) {
			$wpdb->update( mmtc_claims_table(), array( 'status' => $st, 'lname' => $hash, 'updated' => $now ), array( 'id' => $row->id ) ); // phpcs:ignore
		} else {
			$wpdb->insert( mmtc_claims_table(), array( 'order_id' => $oid, 'user_id' => $uid, 'lname' => $hash, 'status' => $st, 'products' => implode( ',', $miss ), 'created' => $now, 'updated' => $now ) ); // phpcs:ignore
		}
		return array( $miss ? 'unmapped' : 'nothing_new', array() );
	}
	$user  = get_userdata( $uid );
	$email = $user ? $user->user_email : '';
	$new   = array();
	foreach ( $wids as $w ) {
		if ( ! wc_customer_bought_product( $email, $uid, $w ) ) {
			$new[] = $w;
		}
	}
	$wc_id = $new ? mmtc_make_order( $uid, $new, $oid ) : 0;
	$data  = array( 'status' => 'granted', 'lname' => $hash, 'wc_order_id' => $wc_id, 'products' => implode( ',', $wids ), 'updated' => $now );
	if ( $row ) {
		$wpdb->update( mmtc_claims_table(), $data, array( 'id' => $row->id ) ); // phpcs:ignore
	} else {
		$wpdb->insert( mmtc_claims_table(), array_merge( $data, array( 'order_id' => $oid, 'user_id' => $uid, 'created' => $now ) ) ); // phpcs:ignore
	}
	if ( $miss ) {
		// Part of the order has no website match yet: keep a note so it shows on the admin page.
		$m = get_option( 'mmtc_partial', array() );
		$m = is_array( $m ) ? $m : array();
		$m[ $oid ] = $miss;
		update_option( 'mmtc_partial', $m, false );
	}
	mmtc_maybe_gift( $uid );
	return array( $new ? 'granted' : 'nothing_new', $new );
}

/** Adds the products to the teacher's account as a $0 completed order, so they show in My Downloads like any purchase. */
function mmtc_make_order( $uid, $pids, $tpt_oid ) {
	$order = wc_create_order( array( 'customer_id' => $uid, 'created_via' => 'mm_tpt_claim' ) );
	if ( is_wp_error( $order ) ) {
		return 0;
	}
	foreach ( $pids as $pid ) {
		$p = wc_get_product( $pid );
		if ( $p ) {
			$order->add_product( $p, 1, array( 'subtotal' => 0, 'total' => 0 ) );
		}
	}
	$u = get_userdata( $uid );
	if ( $u ) {
		$order->set_billing_email( $u->user_email );
		$order->set_billing_first_name( (string) get_user_meta( $uid, 'billing_first_name', true ) ? get_user_meta( $uid, 'billing_first_name', true ) : $u->first_name );
		$order->set_billing_last_name( (string) get_user_meta( $uid, 'billing_last_name', true ) ? get_user_meta( $uid, 'billing_last_name', true ) : $u->last_name );
	}
	$order->set_payment_method_title( 'Brought over from TPT' );
	$order->update_meta_data( '_mm_tpt_claim', (string) $tpt_oid );
	$order->calculate_totals( false );
	$order->save();
	$order->update_status( 'completed', 'Added from TPT order ' . $tpt_oid . ' (TPT purchase claim).' ); // Completing the order grants the downloads.
	return $order->get_id();
}

/* These $0 orders don't send WooCommerce receipts; the claim page (or the follow-up email below) tells the teacher instead. */
function mmtc_is_claim_order( $order ) {
	return $order instanceof WC_Order && '' !== (string) $order->get_meta( '_mm_tpt_claim' );
}
foreach ( array( 'customer_completed_order', 'customer_processing_order', 'new_order', 'customer_invoice' ) as $mmtc_mail ) {
	add_filter( 'woocommerce_email_enabled_' . $mmtc_mail, function ( $on, $order ) {
		return mmtc_is_claim_order( $order ) ? false : $on;
	}, 20, 2 );
}

/* ---------- thank-you gift: a Daily Spiral Review unit, kept for good ---------- */

/** Where most classes are in the year, by month, so the gift starts on a useful unit. */
function mmtc_current_unit() {
	$m = (int) current_time( 'n' );
	$map = array( 1 => 5, 2 => 6, 3 => 7, 4 => 8, 5 => 9, 6 => 10, 7 => 1, 8 => 1, 9 => 2, 10 => 3, 11 => 4, 12 => 4 );
	return $map[ $m ];
}

/** First matched order per teacher: one Daily Spiral Review unit for her grade goes into her account (read by the Daily Spiral Review plugin). */
function mmtc_maybe_gift( $uid ) {
	if ( get_user_meta( $uid, '_mmtc_dsr', true ) || get_user_meta( $uid, '_mmtc_dsr_due', true ) || ! get_option( 'mmtc_gift_on', 1 ) ) {
		return;
	}
	$g = (int) get_user_meta( $uid, 'mmtc_grade', true );
	if ( $g >= 1 && $g <= 5 ) {
		update_user_meta( $uid, '_mmtc_dsr', array( 'grade' => $g, 'unit' => mmtc_current_unit(), 'at' => time() ) );
	} else {
		update_user_meta( $uid, '_mmtc_dsr_due', 1 ); // She picks her grade on the claim page.
	}
}

function mmtc_gift( $uid ) {
	$d = get_user_meta( $uid, '_mmtc_dsr', true );
	return is_array( $d ) && ! empty( $d['grade'] ) ? $d : null;
}

/* Hand the gift unit to the Daily Spiral Review plugin (needs its mmdsr_beta filter, v1.6.2+). */
add_filter( 'mmdsr_beta', function ( $out, $uid ) {
	$d = mmtc_gift( $uid );
	if ( $d ) {
		$g = (int) $d['grade'];
		if ( empty( $out[ $g ] ) || empty( $out[ $g ]['gift'] ) ) {
			$out[ $g ] = array( 'unit' => (int) $d['unit'], 'until' => time() + 100 * YEAR_IN_SECONDS, 'gift' => true );
		}
	}
	return $out;
}, 10, 2 );

/* ---------- pending orders ---------- */

/**
 * Re-checks orders that were waiting (not in the reports yet, or no website match yet).
 * Teachers whose order now goes through get one email saying their resources are in their account.
 */
function mmtc_process_pending() {
	global $wpdb;
	delete_transient( 'mmtc_map' );
	$rows = $wpdb->get_results( 'SELECT * FROM ' . mmtc_claims_table() . " WHERE status IN ('pending','unmapped') ORDER BY id ASC LIMIT 500" ); // phpcs:ignore
	$done = 0;
	$got  = array();
	foreach ( $rows as $r ) {
		$sales = mmtc_sales_for_order( $r->order_id );
		if ( ! $sales ) {
			continue;
		}
		$ok = false;
		foreach ( $sales as $s ) {
			if ( $s->lname && $r->lname && hash_equals( $s->lname, $r->lname ) ) {
				$ok = true;
			}
		}
		if ( ! $ok ) {
			$wpdb->update( mmtc_claims_table(), array( 'status' => 'name', 'updated' => current_time( 'mysql' ) ), array( 'id' => $r->id ) ); // phpcs:ignore
			continue;
		}
		$res = mmtc_check_order_hashed( (int) $r->user_id, (int) $r->order_id );
		if ( 'granted' === $res[0] ) {
			$got[ (int) $r->user_id ] = array_merge( isset( $got[ (int) $r->user_id ] ) ? $got[ (int) $r->user_id ] : array(), $res[1] );
			++$done;
		}
	}
	foreach ( $got as $uid => $pids ) {
		mmtc_mail_ready( $uid, $pids );
	}
	return $done;
}

/** Same as mmtc_check_order, for a waiting claim whose last name was already matched. */
function mmtc_check_order_hashed( $uid, $oid ) {
	global $wpdb;
	$row = mmtc_claim_row( $oid );
	if ( ! $row ) {
		return array( 'pending', array() );
	}
	$sales = mmtc_sales_for_order( $oid );
	$map  = mmtc_map();
	$wids = array();
	$miss = array();
	foreach ( $sales as $s ) {
		if ( isset( $map[ (int) $s->tpt_pid ] ) ) {
			foreach ( $map[ (int) $s->tpt_pid ] as $w ) {
				$wids = array_merge( $wids, mmtc_expand( $w ) );
			}
		} else {
			$miss[] = (int) $s->tpt_pid;
		}
	}
	$wids = array_values( array_unique( array_filter( $wids ) ) );
	$now  = current_time( 'mysql' );
	if ( ! $wids ) {
		$wpdb->update( mmtc_claims_table(), array( 'status' => $miss ? 'unmapped' : 'nothing', 'products' => implode( ',', $miss ), 'updated' => $now ), array( 'id' => $row->id ) ); // phpcs:ignore
		return array( 'unmapped', array() );
	}
	$user  = get_userdata( $uid );
	$email = $user ? $user->user_email : '';
	$new   = array();
	foreach ( $wids as $w ) {
		if ( ! wc_customer_bought_product( $email, $uid, $w ) ) {
			$new[] = $w;
		}
	}
	$wc_id = $new ? mmtc_make_order( $uid, $new, $oid ) : 0;
	$wpdb->update( mmtc_claims_table(), array( 'status' => 'granted', 'wc_order_id' => $wc_id, 'products' => implode( ',', $wids ), 'updated' => $now ), array( 'id' => $row->id ) ); // phpcs:ignore
	mmtc_maybe_gift( $uid );
	return array( $new ? 'granted' : 'nothing_new', $new );
}

function mmtc_mail_ready( $uid, $pids ) {
	$u = get_userdata( $uid );
	if ( ! $u || ! $pids ) {
		return;
	}
	$items = '';
	foreach ( array_unique( $pids ) as $pid ) {
		$p = wc_get_product( $pid );
		if ( $p ) {
			$items .= '<li>' . esc_html( $p->get_name() ) . '</li>';
		}
	}
	$first = $u->first_name ? $u->first_name : '';
	$dl    = wc_get_account_endpoint_url( 'downloads' );
	$gift  = mmtc_gift( $uid );
	$body  = '<p>Hi' . ( $first ? ' ' . esc_html( $first ) : '' ) . '!</p>'
		. '<p>' . esc_html( mmtc_t( 'email_intro' ) ) . '</p><ul>' . $items . '</ul>'
		. '<p><a href="' . esc_url( $dl ) . '">Open My Downloads</a> to grab them anytime.</p>'
		. ( $gift ? '<p>And as a thank-you, Daily Spiral Review Grade ' . (int) $gift['grade'] . ', Unit ' . (int) $gift['unit'] . ' is in your account too, yours to keep. <a href="' . esc_url( home_url( '/daily-spiral-review/?grade=' . (int) $gift['grade'] ) ) . '">Play it here</a>.</p>' : '' )
		. '<p>Toluca</p>';
	wp_mail( $u->user_email, 'Your TPT purchases are in your account', $body, array( 'Content-Type: text/html; charset=UTF-8' ) );
}
