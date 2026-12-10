<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'admin_menu', function () {
	$parent = class_exists( 'WooCommerce' ) ? 'woocommerce' : 'options-general.php';
	add_submenu_page( $parent, 'ELA Studio', 'ELA Studio', 'manage_options', 'mmes-settings', 'mmes_settings_page' );
}, 99 );

add_filter( 'plugin_action_links_' . plugin_basename( MMES_FILE ), function ( $links ) {
	$parent = class_exists( 'WooCommerce' ) ? 'admin.php' : 'options-general.php';
	array_unshift( $links, '<a href="' . esc_url( admin_url( $parent . '?page=mmes-settings' ) ) . '">Settings</a>', '<a href="' . esc_url( mmes_page_url() ) . '">Open app</a>' );
	return $links;
} );

function mmes_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$msg = '';
	if ( isset( $_POST['mmes_save'] ) && check_admin_referer( 'mmes_settings' ) ) {
		update_option( 'mmes_preview_only', empty( $_POST['preview_only'] ) ? 0 : 1 );
		update_option( 'mmes_wishes_on', empty( $_POST['wishes_on'] ) ? 0 : 1 );
		update_option( 'mmes_ai_model', sanitize_text_field( wp_unslash( $_POST['ai_model'] ?? 'claude-haiku-4-5' ) ) );
		update_option( 'mmes_ai_cap', max( 0, (float) ( $_POST['ai_cap'] ?? 5 ) ) );
		update_option( 'mmes_videos', sanitize_textarea_field( wp_unslash( $_POST['videos'] ?? '' ) ) );
		$new_key = trim( sanitize_text_field( wp_unslash( $_POST['ai_key'] ?? '' ) ) );
		if ( '' !== $new_key ) {
			update_option( 'mmes_ai_key', $new_key, false );
		}
		$msg = 'Saved.';
	}
	if ( isset( $_POST['mmes_find_key'] ) && check_admin_referer( 'mmes_settings' ) ) {
		$k = mmes_ai_find_existing_key();
		if ( $k ) {
			update_option( 'mmes_ai_key', $k, false );
			$msg = 'Found the Anthropic key your other tools already use, and saved it here.';
		} else {
			$msg = 'No saved Anthropic key was found on the site. Paste one below.';
		}
	}
	$u   = mmes_ai_usage();
	$cap = (float) get_option( 'mmes_ai_cap', 5 );
	?>
	<div class="wrap">
		<h1>ELA Studio</h1>
		<p><a class="button button-primary" href="<?php echo esc_url( mmes_page_url() ); ?>" target="_blank">Open the app</a></p>
		<?php if ( $msg ) : ?><div class="notice notice-success"><p><?php echo esc_html( $msg ); ?></p></div><?php endif; ?>
		<form method="post">
			<?php wp_nonce_field( 'mmes_settings' ); ?>
			<table class="form-table" role="presentation">
				<tr><th>Preview only</th><td><label><input type="checkbox" name="preview_only" value="1" <?php checked( get_option( 'mmes_preview_only', 1 ) ); ?>> Only admins can open the parent side (keep this on until beta)</label></td></tr>
				<tr><th>AI key</th><td>
					<p><?php echo mmes_ai_key() ? '<strong>A key is saved.</strong> It is never shown here.' : '<strong>No key saved yet.</strong>'; ?></p>
					<p><button class="button" name="mmes_find_key" value="1">Use the key already saved on my site</button></p>
					<p><input type="password" name="ai_key" class="regular-text" autocomplete="off" placeholder="Or paste a new key here"></p>
				</td></tr>
				<tr><th>AI model</th><td><input type="text" name="ai_model" value="<?php echo esc_attr( get_option( 'mmes_ai_model', 'claude-haiku-4-5' ) ); ?>" class="regular-text"></td></tr>
				<tr><th>Monthly AI cap ($)</th><td><input type="number" step="0.5" min="0" name="ai_cap" value="<?php echo esc_attr( $cap ); ?>"> <p class="description">When this month's spending reaches the cap, AI hints, wishes and summaries pause until next month. The app keeps working with its built in checks.</p></td></tr>
				<tr><th>This month</th><td><?php echo esc_html( sprintf( '%d AI calls, about $%.2f of $%.2f', $u['calls'], $u['cost'], $cap ) ); ?></td></tr>
				<tr><th>Buddy wishes</th><td><label><input type="checkbox" name="wishes_on" value="1" <?php checked( get_option( 'mmes_wishes_on', 1 ) ); ?>> Kids can wish for new buddy items (the AI draws them)</label></td></tr>
				<tr><th>Video links</th><td><textarea name="videos" rows="8" class="large-text code" placeholder="01 = https://...&#10;02 = https://..."><?php echo esc_textarea( get_option( 'mmes_videos', '' ) ); ?></textarea><p class="description">One per line: the video number from your video list, an equals sign, then the Bunny link.</p></td></tr>
			</table>
			<p><button class="button button-primary" name="mmes_save" value="1">Save settings</button></p>
		</form>
	</div>
	<?php
}
