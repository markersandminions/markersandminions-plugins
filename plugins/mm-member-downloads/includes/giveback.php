<?php
/**
 * Give back a unit: on the Subscriber Downloads screen, Toluca can pick a subscriber and one of the units
 * they opened in the last 30 days, and that unit stops counting toward their 2 units (files they already
 * downloaded stay theirs). Logged as a note on their subscription.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'admin_notices', function () {
	if ( empty( $_GET['page'] ) || 'mmmd' !== $_GET['page'] || ! current_user_can( 'manage_woocommerce' ) ) { // phpcs:ignore
		return;
	}
	global $wpdb;
	$email = isset( $_GET['gb_email'] ) ? sanitize_email( wp_unslash( $_GET['gb_email'] ) ) : ''; // phpcs:ignore
	$done  = isset( $_GET['gb_done'] ) ? sanitize_text_field( wp_unslash( $_GET['gb_done'] ) ) : ''; // phpcs:ignore
	echo '<div class="notice notice-info" style="padding:12px 14px"><strong>Give back a unit</strong> ';
	if ( $done ) {
		echo '<p style="color:#1d6f6f;font-weight:600">' . esc_html( $done ) . '</p>';
	}
	echo '<form method="get" style="display:inline-flex;gap:6px;margin-left:8px"><input type="hidden" name="page" value="mmmd"><input type="email" name="gb_email" placeholder="Subscriber email" value="' . esc_attr( $email ) . '"><button class="button">Show their units</button></form>';
	$u = $email ? get_user_by( 'email', $email ) : null;
	if ( $email && ! $u ) {
		echo '<p>No account with that email.</p>';
	}
	if ( $u ) {
		$rows = $wpdb->get_results( $wpdb->prepare( 'SELECT unit_key, COUNT(*) n, MIN(created_at) first FROM ' . mmmd_table() . " WHERE user_id = %d AND unit_key <> '' AND created_at > %s GROUP BY unit_key ORDER BY first", $u->ID, gmdate( 'Y-m-d H:i:s', time() - 30 * DAY_IN_SECONDS ) ) ); // phpcs:ignore
		if ( ! $rows ) {
			echo '<p>No units opened in the last 30 days.</p>';
		}
		foreach ( $rows as $r ) {
			list( $g, $un ) = array_pad( explode( ':', $r->unit_key ), 2, '' );
			echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" style="margin:6px 0">';
			wp_nonce_field( 'mmmd_giveback' );
			echo '<input type="hidden" name="action" value="mmmd_giveback"><input type="hidden" name="uid" value="' . (int) $u->ID . '"><input type="hidden" name="unit" value="' . esc_attr( $r->unit_key ) . '">';
			echo 'Grade ' . esc_html( $g ) . ' Unit ' . esc_html( $un ) . ' (' . (int) $r->n . ' files, opened ' . esc_html( mysql2date( 'M j', $r->first ) ) . ') <button class="button button-small">Give this unit back</button></form>';
		}
	}
	echo '</div>';
} );

add_action( 'admin_post_mmmd_giveback', function () {
	if ( ! current_user_can( 'manage_woocommerce' ) || ! check_admin_referer( 'mmmd_giveback' ) ) {
		wp_die( 'Not allowed.' );
	}
	global $wpdb;
	$uid  = absint( $_POST['uid'] ?? 0 );
	$unit = sanitize_text_field( wp_unslash( $_POST['unit'] ?? '' ) );
	$n    = $wpdb->query( $wpdb->prepare( 'DELETE FROM ' . mmmd_table() . ' WHERE user_id = %d AND unit_key = %s AND created_at > %s', $uid, $unit, gmdate( 'Y-m-d H:i:s', time() - 30 * DAY_IN_SECONDS ) ) ); // phpcs:ignore
	list( $g, $un ) = array_pad( explode( ':', $unit ), 2, '' );
	$msg = 'Gave back Grade ' . $g . ' Unit ' . $un . ' (' . (int) $n . ' download rows cleared). It no longer counts toward their units.';
	if ( function_exists( 'wcs_get_users_subscriptions' ) ) {
		foreach ( wcs_get_users_subscriptions( $uid ) as $s ) {
			if ( $s->has_status( array( 'active', 'pending-cancel' ) ) ) {
				$s->add_order_note( 'Toluca gave back Grade ' . $g . ' Unit ' . $un . ' (it no longer counts toward this month\'s units).' );
				break;
			}
		}
	}
	$u = get_userdata( $uid );
	wp_safe_redirect( add_query_arg( array( 'page' => 'mmmd', 'gb_email' => rawurlencode( $u ? $u->user_email : '' ), 'gb_done' => rawurlencode( $msg ) ), admin_url( 'admin.php' ) ) );
	exit;
} );

/**
 * Reset one file: under the unit list, shows every exact file the subscriber downloaded in the last 30 days
 * (with its product and unit) and a button to reset just that file, so a wrong edition no longer counts
 * toward their file limits and they can download the right one.
 */
add_action( 'admin_notices', function () {
    if ( empty( $_GET['page'] ) || 'mmmd' !== $_GET['page'] || ! current_user_can( 'manage_woocommerce' ) ) { // phpcs:ignore
        return;
    }
    $email = isset( $_GET['gb_email'] ) ? sanitize_email( wp_unslash( $_GET['gb_email'] ) ) : ''; // phpcs:ignore
    $u     = $email ? get_user_by( 'email', $email ) : null;
    if ( ! $u ) {
        return;
    }
    global $wpdb;
    $rows = $wpdb->get_results( $wpdb->prepare( 'SELECT product_id, file_name, unit_key, COUNT(*) n, MAX(created_at) last_at, GROUP_CONCAT(id) ids FROM ' . mmmd_table() . ' WHERE user_id = %d AND created_at > %s GROUP BY product_id, download_id, file_name, unit_key ORDER BY last_at DESC', $u->ID, gmdate( 'Y-m-d H:i:s', time() - 30 * DAY_IN_SECONDS ) ) ); // phpcs:ignore
    echo '<div class="notice notice-info" style="padding:12px 14px"><strong>Reset one file</strong> for ' . esc_html( $email ) . ' <span style="color:#555">(exact files from the last 30 days, newest first)</span>';
    if ( ! $rows ) {
        echo '<p>No files downloaded in the last 30 days.</p></div>';
        return;
    }
    echo '<table class="widefat striped" style="margin-top:8px"><thead><tr><th>Product</th><th>Exact file</th><th>Unit</th><th>Last downloaded</th><th>Times</th><th></th></tr></thead><tbody>';
    foreach ( $rows as $r ) {
        list( $g, $un ) = array_pad( explode( ':', $r->unit_key ), 2, '' );
        $unit_label     = '' !== $r->unit_key ? 'Grade ' . $g . ' Unit ' . $un : '';
        echo '<tr><td>' . esc_html( get_the_title( (int) $r->product_id ) ) . '</td><td><strong>' . esc_html( $r->file_name ) . '</strong></td><td>' . esc_html( $unit_label ) . '</td><td>' . esc_html( mysql2date( 'M j, g:i a', $r->last_at ) ) . '</td><td>' . (int) $r->n . '</td><td>';
        echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" style="margin:0">';
        wp_nonce_field( 'mmmd_giveback_file' );
        echo '<input type="hidden" name="action" value="mmmd_giveback_file"><input type="hidden" name="uid" value="' . (int) $u->ID . '"><input type="hidden" name="ids" value="' . esc_attr( $r->ids ) . '"><input type="hidden" name="fname" value="' . esc_attr( $r->file_name ) . '">';
        echo '<button class="button button-small">Reset this file</button></form></td></tr>';
    }
    echo '</tbody></table></div>';
}, 11 );

add_action( 'admin_post_mmmd_giveback_file', function () {
    if ( ! current_user_can( 'manage_woocommerce' ) || ! check_admin_referer( 'mmmd_giveback_file' ) ) {
        wp_die( 'Not allowed.' );
    }
    global $wpdb;
    $uid   = absint( $_POST['uid'] ?? 0 );
    $ids   = array_values( array_filter( array_map( 'absint', explode( ',', sanitize_text_field( wp_unslash( $_POST['ids'] ?? '' ) ) ) ) ) );
    $fname = sanitize_text_field( wp_unslash( $_POST['fname'] ?? '' ) );
    $n     = 0;
    if ( $uid && $ids ) {
        $marks = implode( ',', array_fill( 0, count( $ids ), '%d' ) );
        $n     = $wpdb->query( $wpdb->prepare( 'DELETE FROM ' . mmmd_table() . ' WHERE user_id = %d AND id IN (' . $marks . ')', array_merge( array( $uid ), $ids ) ) ); // phpcs:ignore
    }
    $msg = 'Reset ' . $fname . ' (' . (int) $n . ' download rows cleared). It no longer counts toward their limits, so they can download the right file.';
    if ( function_exists( 'wcs_get_users_subscriptions' ) ) {
        foreach ( wcs_get_users_subscriptions( $uid ) as $s ) {
            if ( $s->has_status( array( 'active', 'pending-cancel' ) ) ) {
                $s->add_order_note( 'Toluca reset the download of ' . $fname . ' (it no longer counts toward this month\'s limits).' );
                break;
            }
        }
    }
    $u = get_userdata( $uid );
    wp_safe_redirect( add_query_arg( array( 'page' => 'mmmd', 'gb_email' => rawurlencode( $u ? $u->user_email : '' ), 'gb_done' => rawurlencode( $msg ) ), admin_url( 'admin.php' ) ) );
    exit;
} );
