<?php
/**
 * Admin page: WooCommerce > TPT Claims
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'admin_menu', function () {
	add_submenu_page( 'woocommerce', 'TPT Claims', 'TPT Claims', 'manage_woocommerce', 'mm-tpt-claims', 'mmtc_admin_page' );
}, 60 );

add_action( 'admin_post_mmtc_admin', function () {
	if ( ! current_user_can( 'manage_woocommerce' ) || ! check_admin_referer( 'mmtc_admin' ) ) {
		wp_die( 'Not allowed.' );
	}
	$do  = isset( $_POST['do'] ) ? sanitize_key( wp_unslash( $_POST['do'] ) ) : ''; // phpcs:ignore
	$msg = '';
	if ( 'import' === $do && ! empty( $_FILES['csv']['tmp_name'] ) ) { // phpcs:ignore
		@set_time_limit( 600 ); // phpcs:ignore
		$files = $_FILES['csv']; // phpcs:ignore
		$read  = 0;
		$added = 0;
		foreach ( (array) $files['tmp_name'] as $i => $tmp ) {
			if ( $tmp && is_uploaded_file( $tmp ) ) {
				list( $r, $a ) = mmtc_import_csv( $tmp );
				$read  += $r;
				$added += $a;
			}
		}
		$got = mmtc_process_pending();
		$msg = sprintf( 'Read %s sales rows, added %s new ones. %s waiting teacher order(s) went through and were emailed.', number_format( $read ), number_format( $added ), $got );
	} elseif ( 'map' === $do ) {
		$manual = array();
		$lines  = preg_split( '/\r\n|\r|\n/', (string) wp_unslash( isset( $_POST['manual'] ) ? $_POST['manual'] : '' ) ); // phpcs:ignore
		foreach ( $lines as $line ) {
			if ( preg_match( '/^\s*(\d+)\s*=\s*([\d,\s]*)$/', $line, $m ) ) {
				preg_match_all( '/\d+/', $m[2], $w );
				$manual[ (int) $m[1] ] = array_map( 'intval', $w[0] );
			}
		}
		update_option( 'mmtc_manual', $manual, false );
		delete_transient( 'mmtc_map' );
		$got = mmtc_process_pending();
		$msg = 'Mappings saved. ' . $got . ' waiting teacher order(s) went through and were emailed.';
	} elseif ( 'gift' === $do ) {
		update_option( 'mmtc_gift_on', empty( $_POST['gift_on'] ) ? 0 : 1, false ); // phpcs:ignore
		$msg = 'Gift settings saved.';
	} elseif ( 'text' === $do ) {
		$t = array();
		foreach ( array_keys( mmtc_text_fields() ) as $k ) {
			$t[ $k ] = sanitize_textarea_field( wp_unslash( isset( $_POST['t'][ $k ] ) ? $_POST['t'][ $k ] : '' ) ); // phpcs:ignore
		}
		update_option( 'mmtc_text', $t, false );
		$msg = 'Page wording saved. It\'s live on the page right away.';
	} elseif ( 'release' === $do ) {
		global $wpdb;
		$oid = (int) preg_replace( '/\D/', '', (string) wp_unslash( isset( $_POST['order'] ) ? $_POST['order'] : '' ) ); // phpcs:ignore
		$row = $oid ? mmtc_claim_row( $oid ) : null;
		if ( $row ) {
			if ( $row->wc_order_id && ! empty( $_POST['trash'] ) ) { // phpcs:ignore
				$o = wc_get_order( (int) $row->wc_order_id );
				if ( $o ) {
					$o->delete( false ); // To the trash, so it can be restored.
				}
			}
			if ( ! empty( $_POST['gift'] ) ) { // phpcs:ignore
				delete_user_meta( (int) $row->user_id, '_mmtc_dsr' );
				delete_user_meta( (int) $row->user_id, '_mmtc_dsr_due' );
				delete_user_meta( (int) $row->user_id, '_mmtc_dsr_switched' );
			}
			$wpdb->delete( mmtc_claims_table(), array( 'id' => $row->id ) ); // phpcs:ignore
			$msg = 'TPT order ' . $oid . ' was released, so it can be claimed again.';
		} else {
			$msg = 'No claim found for that TPT order number.';
		}
	} elseif ( 'pending' === $do ) {
		$msg = mmtc_process_pending() . ' waiting order(s) went through.';
	}
	set_transient( 'mmtc_admin_msg', $msg, 60 );
	wp_safe_redirect( admin_url( 'admin.php?page=mm-tpt-claims' ) );
	exit;
} );

function mmtc_admin_page() {
	global $wpdb;
	$st     = mmtc_sales_table();
	$ct     = mmtc_claims_table();
	$msg    = get_transient( 'mmtc_admin_msg' );
	$titles = get_option( 'mmtc_titles', array() );
	$map    = mmtc_map();
	$nonce  = wp_nonce_field( 'mmtc_admin', '_wpnonce', true, false );
	$act    = esc_url( admin_url( 'admin-post.php' ) );
	delete_transient( 'mmtc_admin_msg' );

	$orders  = (int) $wpdb->get_var( "SELECT COUNT(DISTINCT order_id) FROM $st" ); // phpcs:ignore
	$lines   = (int) $wpdb->get_var( "SELECT COUNT(*) FROM $st" ); // phpcs:ignore
	$range   = $wpdb->get_row( "SELECT MIN(sale_date) a, MAX(sale_date) b FROM $st" ); // phpcs:ignore
	$counts  = $wpdb->get_results( "SELECT status, COUNT(*) n, COUNT(DISTINCT user_id) u FROM $ct GROUP BY status", OBJECT_K ); // phpcs:ignore
	$teach   = (int) $wpdb->get_var( "SELECT COUNT(DISTINCT user_id) FROM $ct WHERE status = 'granted'" ); // phpcs:ignore
	$sold    = $wpdb->get_results( "SELECT tpt_pid, COUNT(DISTINCT order_id) n FROM $st GROUP BY tpt_pid ORDER BY n DESC" ); // phpcs:ignore
	$unm     = array();
	$covered = 0;
	foreach ( $sold as $s ) {
		if ( isset( $map[ (int) $s->tpt_pid ] ) ) {
			$covered += (int) $s->n;
		} else {
			$unm[] = $s;
		}
	}
	$manual = '';
	foreach ( mmtc_manual_map() as $k => $v ) {
		$manual .= $k . ' = ' . implode( ', ', $v ) . "\n";
	}
	$page = get_page_by_path( MMTC_SLUG, OBJECT, 'page' );
	?>
	<div class="wrap">
	<h1>TPT Claims</h1>
	<?php if ( $msg ) : ?><div class="notice notice-success"><p><?php echo esc_html( $msg ); ?></p></div><?php endif; ?>
	<p>Teachers enter their TPT order number and last name on
	<?php if ( $page ) : ?><a href="<?php echo esc_url( get_permalink( $page ) ); ?>" target="_blank">the claim page</a> (<?php echo esc_html( 'publish' === $page->post_status ? 'live' : 'draft, not live yet' ); ?>, <a href="<?php echo esc_url( get_edit_post_link( $page->ID ) ); ?>">edit</a>)<?php else : ?>the claim page<?php endif; ?>.
	Matching products are added to their account as a $0 order, so they show in My Downloads.</p>

	<h2>At a glance</h2>
	<table class="widefat striped" style="max-width:720px">
		<tr><td>TPT orders loaded</td><td><?php echo esc_html( number_format( $orders ) ); ?> (<?php echo esc_html( number_format( $lines ) ); ?> items, <?php echo esc_html( $range && $range->a ? $range->a . ' to ' . $range->b : 'none yet' ); ?>)</td></tr>
		<tr><td>Teachers who brought purchases over</td><td><?php echo esc_html( number_format( $teach ) ); ?></td></tr>
		<?php foreach ( array( 'granted' => 'Orders added', 'pending' => 'Waiting: order not in the sales reports yet', 'unmapped' => 'Waiting: no website product mapped yet', 'name' => 'Last name did not match' ) as $k => $label ) : ?>
		<tr><td><?php echo esc_html( $label ); ?></td><td><?php echo esc_html( isset( $counts[ $k ] ) ? number_format( $counts[ $k ]->n ) : '0' ); ?></td></tr>
		<?php endforeach; ?>
		<tr><td>TPT products sold that have a website match</td><td><?php echo esc_html( count( $sold ) - count( $unm ) ); ?> of <?php echo esc_html( count( $sold ) ); ?></td></tr>
	</table>

	<h2>1. Load TPT sales reports</h2>
	<p>Upload the CSVs exactly as TPT sends them (Sales Reports, All Sales, one year at a time). You can upload several at once, and re-uploading a report is safe. Only order numbers, product IDs, dates and a scrambled copy of each buyer's last name are kept, never names or addresses. Waiting teacher orders are re-checked automatically afterwards.</p>
	<form method="post" action="<?php echo $act; // phpcs:ignore ?>" enctype="multipart/form-data"><?php echo $nonce; // phpcs:ignore ?>
		<input type="hidden" name="action" value="mmtc_admin"><input type="hidden" name="do" value="import">
		<input type="file" name="csv[]" accept=".csv" multiple required> <button class="button button-primary">Import</button>
	</form>

	<h2>2. TPT products with no website match (<?php echo esc_html( count( $unm ) ); ?>)</h2>
	<p>Most products match automatically through the TPT ID saved on each website product. These didn't, sorted by how many TPT orders include them. To map one, add a line below: <code>TPT ID = website product ID</code> (several website IDs can be separated by commas; leave it blank after the = to mark "nothing to give").</p>
	<div style="max-height:320px;overflow:auto;max-width:900px;border:1px solid #ddd;background:#fff">
	<table class="widefat striped"><thead><tr><th>TPT ID</th><th>TPT product</th><th>Orders</th></tr></thead><tbody>
	<?php foreach ( array_slice( $unm, 0, 300 ) as $u ) : ?>
		<tr><td><?php echo esc_html( $u->tpt_pid ); ?></td><td><?php echo esc_html( isset( $titles[ $u->tpt_pid ] ) ? $titles[ $u->tpt_pid ] : '' ); ?></td><td><?php echo esc_html( $u->n ); ?></td></tr>
	<?php endforeach; ?>
	</tbody></table></div>
	<form method="post" action="<?php echo $act; // phpcs:ignore ?>"><?php echo $nonce; // phpcs:ignore ?>
		<input type="hidden" name="action" value="mmtc_admin"><input type="hidden" name="do" value="map">
		<p><textarea name="manual" rows="8" style="width:100%;max-width:900px;font-family:monospace" placeholder="3386209 = 24632"><?php echo esc_textarea( $manual ); ?></textarea></p>
		<button class="button button-primary">Save mappings</button>
	</form>

	<h2>3. Thank-you gift</h2>
	<form method="post" action="<?php echo $act; // phpcs:ignore ?>"><?php echo $nonce; // phpcs:ignore ?>
		<input type="hidden" name="action" value="mmtc_admin"><input type="hidden" name="do" value="gift">
		<p><label><input type="checkbox" name="gift_on" value="1" <?php checked( get_option( 'mmtc_gift_on', 1 ) ); ?>> After a teacher's first order matches, add one Daily Spiral Review unit for her grade to her account, for good</label></p>
		<p class="description">She starts on the unit most classes are on this month and can switch once on the claim page. <?php echo has_filter( 'mmdsr_beta' ) && function_exists( 'mmdsr_beta' ) ? '' : '<strong style="color:#b0413e">The Daily Spiral Review plugin needs version 1.6.2 or newer for this to show up.</strong>'; // phpcs:ignore ?></p>
		<button class="button">Save</button>
	</form>

	<h2>Page wording</h2>
	<p>Change any wording on the claim page here. Leave a box empty to go back to the original wording. You can also add anything else you like around the form in Elementor, as long as the <code>[mm_tpt_claim]</code> shortcode stays on the page.</p>
	<form method="post" action="<?php echo $act; // phpcs:ignore ?>" style="max-width:900px"><?php echo $nonce; // phpcs:ignore ?>
		<input type="hidden" name="action" value="mmtc_admin"><input type="hidden" name="do" value="text">
		<table class="form-table" role="presentation">
		<?php $saved = (array) get_option( 'mmtc_text', array() ); foreach ( mmtc_text_fields() as $k => $fdef ) : $v = isset( $saved[ $k ] ) && '' !== $saved[ $k ] ? $saved[ $k ] : $fdef[1]; ?>
			<tr><th scope="row"><label for="mmtc_t_<?php echo esc_attr( $k ); ?>"><?php echo esc_html( $fdef[0] ); ?></label></th>
			<td><textarea id="mmtc_t_<?php echo esc_attr( $k ); ?>" name="t[<?php echo esc_attr( $k ); ?>]" rows="<?php echo strlen( $v ) > 90 || false !== strpos( $v, "\n" ) ? 3 : 1; ?>" style="width:100%"><?php echo esc_textarea( $v ); ?></textarea></td></tr>
		<?php endforeach; ?>
		</table>
		<button class="button button-primary">Save wording</button>
	</form>

	<h2>Kit</h2>
	<p>Everyone who uses the claim page is added to Kit and tagged Benchmark Advance or Non-BA Teachers plus their grade tag. Only teachers who tick the box are added to the 5 Days of Freebies form. Latest:</p>
	<pre style="max-height:200px;overflow:auto;background:#fff;border:1px solid #ddd;padding:10px;max-width:1000px"><?php echo esc_html( implode( "\n", array_slice( (array) get_option( 'mmtc_kit_log', array() ), 0, 40 ) ) ); ?></pre>

	<h2>4. Recent claims</h2>
	<form method="post" action="<?php echo $act; // phpcs:ignore ?>" style="margin-bottom:8px"><?php echo $nonce; // phpcs:ignore ?>
		<input type="hidden" name="action" value="mmtc_admin"><input type="hidden" name="do" value="pending"><button class="button">Re-check waiting orders now</button>
	</form>
	<form method="post" action="<?php echo $act; // phpcs:ignore ?>" style="margin:0 0 12px;padding:12px;background:#fff;border:1px solid #ddd;max-width:1000px"><?php echo $nonce; // phpcs:ignore ?>
		<input type="hidden" name="action" value="mmtc_admin"><input type="hidden" name="do" value="release">
		<strong>Release a TPT order</strong> (if it went to the wrong account): <input name="order" placeholder="TPT order number" style="width:170px">
		<label><input type="checkbox" name="trash" value="1" checked> also move its $0 website order to the trash</label>
		<label><input type="checkbox" name="gift" value="1"> also take back that teacher's Daily Spiral Review gift</label>
		<button class="button">Release</button>
	</form>
	<table class="widefat striped" style="max-width:1000px"><thead><tr><th>When</th><th>Teacher</th><th>TPT order</th><th>Status</th><th>Website order</th></tr></thead><tbody>
	<?php
	$rows = $wpdb->get_results( "SELECT * FROM $ct ORDER BY updated DESC LIMIT 100" ); // phpcs:ignore
	foreach ( $rows as $r ) :
		$u = get_userdata( $r->user_id );
		?>
		<tr><td><?php echo esc_html( $r->updated ); ?></td>
		<td><?php echo $u ? '<a href="' . esc_url( get_edit_user_link( $u->ID ) ) . '">' . esc_html( $u->user_email ) . '</a>' : ''; // phpcs:ignore ?></td>
		<td><?php echo esc_html( $r->order_id ); ?></td>
		<td><?php echo esc_html( $r->status ); ?></td>
		<td><?php $o = $r->wc_order_id ? wc_get_order( (int) $r->wc_order_id ) : null; echo $o ? '<a href="' . esc_url( $o->get_edit_order_url() ) . '">#' . (int) $o->get_id() . '</a>' : ''; // phpcs:ignore ?></td></tr>
	<?php endforeach; ?>
	<?php if ( ! $rows ) : ?><tr><td colspan="5">No claims yet.</td></tr><?php endif; ?>
	</tbody></table>
	</div>
	<?php
}
