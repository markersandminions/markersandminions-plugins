<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * WooCommerce > Daily Quest: settings, connection test and usage.
 */
class MMWL_Admin {

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ), 60 );
		add_action( 'admin_post_mmwl_save', array( __CLASS__, 'save' ) );
		add_action( 'admin_post_mmwl_test', array( __CLASS__, 'test' ) );
		add_action( 'admin_post_mmwl_announce', array( __CLASS__, 'announce' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( MMWL_FILE ), function ( $links ) {
			array_unshift( $links, '<a href="' . esc_url( admin_url( 'admin.php?page=mmwl' ) ) . '">Settings</a>' );
			return $links;
		} );
	}

	public static function cap() {
		return class_exists( 'WooCommerce' ) ? 'manage_woocommerce' : 'manage_options';
	}

	public static function menu() {
		$parent = class_exists( 'WooCommerce' ) ? 'woocommerce' : 'options-general.php';
		add_submenu_page( $parent, 'Daily Quest', 'Daily Quest', self::cap(), 'mmwl', array( __CLASS__, 'page' ) );
	}

	public static function save() {
		if ( ! current_user_can( self::cap() ) ) {
			wp_die( 'Not allowed' );
		}
		check_admin_referer( 'mmwl_save' );
		$in   = wp_unslash( $_POST ); // phpcs:ignore WordPress.Security.NonceVerification
		$vals = array(
			'model_main'      => sanitize_text_field( $in['model_main'] ?? '' ),
			'model_quick'     => sanitize_text_field( $in['model_quick'] ?? '' ),
			'price_main_in'   => (float) ( $in['price_main_in'] ?? 0 ),
			'price_main_out'  => (float) ( $in['price_main_out'] ?? 0 ),
			'price_quick_in'  => (float) ( $in['price_quick_in'] ?? 0 ),
			'price_quick_out' => (float) ( $in['price_quick_out'] ?? 0 ),
			'product_ids'     => sanitize_text_field( $in['product_ids'] ?? '' ),
			'pilot_emails'    => sanitize_textarea_field( $in['pilot_emails'] ?? '' ),
			'sales_url'       => esc_url_raw( $in['sales_url'] ?? '' ),
			'portfolio_product_ids' => sanitize_text_field( $in['portfolio_product_ids'] ?? '' ),
			'portfolio_sales_url'   => esc_url_raw( $in['portfolio_sales_url'] ?? '' ),
			'daily_calls'     => max( 10, absint( $in['daily_calls'] ?? 120 ) ),
			'max_children'    => max( 1, min( 12, absint( $in['max_children'] ?? 4 ) ) ),
			'retention_days'  => max( 30, absint( $in['retention_days'] ?? 365 ) ),
			'tts_voice'       => isset( MMWL_Voice::VOICES[ $in['tts_voice'] ?? '' ] ) ? $in['tts_voice'] : 'en-US-Neural2-F',
			'tts_daily_chars' => max( 1000, absint( $in['tts_daily_chars'] ?? 20000 ) ),
			'receipt_on'      => empty( $in['receipt_on'] ) ? '0' : '1',
			'receipt_business' => sanitize_text_field( $in['receipt_business'] ?? '' ),
			'receipt_desc'    => sanitize_textarea_field( $in['receipt_desc'] ?? '' ),
			'receipt_portfolio_desc' => sanitize_textarea_field( $in['receipt_portfolio_desc'] ?? '' ),
		);
		$new_slug = sanitize_title( $in['slug'] ?? 'daily-quest' );
		if ( $new_slug && $new_slug !== MMWL_Settings::get( 'slug' ) ) {
			$vals['slug'] = $new_slug;
		}
		$key = trim( (string) ( $in['api_key'] ?? '' ) );
		if ( '' !== $key ) {
			$vals['api_key'] = sanitize_text_field( $key );
		}
		$tkey = trim( (string) ( $in['tts_key'] ?? '' ) );
		if ( '' !== $tkey ) {
			$vals['tts_key'] = sanitize_text_field( $tkey );
		}
		if ( ! empty( $in['clear_tts'] ) ) {
			$vals['tts_key'] = '';
		}
		$pkey = trim( (string) ( $in['pexels_key'] ?? '' ) );
		if ( '' !== $pkey ) {
			$vals['pexels_key'] = sanitize_text_field( $pkey );
		}
		if ( ! empty( $in['clear_pexels'] ) ) {
			$vals['pexels_key'] = '';
		}
		if ( ! empty( $in['clear_key'] ) ) {
			$vals['api_key'] = '';
		}
		MMWL_Settings::update( $vals );
		if ( isset( $vals['slug'] ) ) {
			MMWL_App::add_rewrite();
			flush_rewrite_rules();
		}
		wp_safe_redirect( admin_url( 'admin.php?page=mmwl&saved=1' ) );
		exit;
	}

	/** The last update a grown-up announced: id (time), the notes, and when. */
	public static function announce_get() {
		$a = get_option( 'mmwl_announce', array() );
		return is_array( $a ) ? $a : array();
	}
	public static function announce_id() {
		$a = self::announce_get();
		return isset( $a['id'] ) ? (int) $a['id'] : 0;
	}
	public static function announce_public() {
		$a = self::announce_get();
		return array( 'id' => isset( $a['id'] ) ? (int) $a['id'] : 0, 'notes' => isset( $a['notes'] ) ? (string) $a['notes'] : '', 'day' => isset( $a['id'] ) ? wp_date( 'F j, Y', (int) $a['id'] ) : '' );
	}
	public static function announce() {
		if ( ! current_user_can( self::cap() ) ) {
			wp_die( 'Not allowed' );
		}
		check_admin_referer( 'mmwl_announce' );
		$notes = isset( $_POST['notes'] ) ? sanitize_textarea_field( wp_unslash( $_POST['notes'] ) ) : '';
		update_option( 'mmwl_announce', array( 'id' => time(), 'notes' => mb_substr( $notes, 0, 2000 ), 'version' => MMWL_VERSION ), false );
		wp_safe_redirect( admin_url( 'admin.php?page=mmwl&announced=1' ) );
		exit;
	}

	public static function test() {
		if ( ! current_user_can( self::cap() ) ) {
			wp_die( 'Not allowed' );
		}
		check_admin_referer( 'mmwl_test' );
		$out = array();
		foreach ( array( 'main', 'quick' ) as $tier ) {
			$r            = MMWL_Claude::call( 'Reply with only this JSON: {"ok":true}', $tier, 50, 'You are a connection test. Reply only with the JSON requested.' );
			$out[ $tier ] = is_wp_error( $r ) ? $r->get_error_message() : ( false !== strpos( $r['text'], 'ok' ) ? 'Connected' : 'Unexpected reply: ' . substr( $r['text'], 0, 80 ) );
		}
		$out['voice'] = MMWL_Voice::on() ? MMWL_Voice::test() : '';
		set_transient( 'mmwl_test_result', $out, 300 );
		wp_safe_redirect( admin_url( 'admin.php?page=mmwl&tested=1' ) );
		exit;
	}

	private static function cost( $row, $s ) {
		return ( $row['main_in'] * $s['price_main_in'] + $row['main_out'] * $s['price_main_out'] + $row['quick_in'] * $s['price_quick_in'] + $row['quick_out'] * $s['price_quick_out'] ) / 1000000;
	}

	public static function page() {
		if ( ! current_user_can( self::cap() ) ) {
			return;
		}
		$s       = MMWL_Settings::all();
		$has_key = '' !== trim( (string) $s['api_key'] );
		$usage   = MMWL_Store::usage_report( 30 );
		global $wpdb;
		$families = (int) $wpdb->get_var( 'SELECT COUNT(DISTINCT parent_id) FROM ' . MMWL_Store::t_children() );
		$kids     = (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . MMWL_Store::t_children() );
		$f        = function ( $name, $label, $help = '', $type = 'text' ) use ( $s ) {
			echo '<tr><th scope="row"><label for="mmwl-' . esc_attr( $name ) . '">' . esc_html( $label ) . '</label></th><td><input class="regular-text" type="' . esc_attr( $type ) . '" step="any" id="mmwl-' . esc_attr( $name ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $s[ $name ] ) . '">' . ( $help ? '<p class="description">' . esc_html( $help ) . '</p>' : '' ) . '</td></tr>';
		};
		?>
		<div class="wrap">
			<h1>Daily Quest</h1>
			<p>The app lives at <a href="<?php echo esc_url( MMWL_App::url() ); ?>" target="_blank" rel="noopener"><?php echo esc_html( MMWL_App::url() ); ?></a>. <?php echo esc_html( $families ); ?> families, <?php echo esc_html( $kids ); ?> children.</p>
			<?php if ( isset( $_GET['saved'] ) ) : // phpcs:ignore ?>
				<div class="notice notice-success"><p>Settings saved.</p></div>
			<?php endif; ?>
			<?php
			$t = isset( $_GET['tested'] ) ? get_transient( 'mmwl_test_result' ) : false; // phpcs:ignore
			if ( $t ) :
				?>
				<div class="notice notice-info"><p><b>Connection test.</b> Main model: <?php echo esc_html( $t['main'] ); ?>. Quick model: <?php echo esc_html( $t['quick'] ); ?>.<?php if ( ! empty( $t['voice'] ) ) : ?> Google reading voice: <?php echo esc_html( $t['voice'] ); ?>.<?php endif; ?></p></div>
			<?php endif; ?>

			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="mmwl_save">
				<?php wp_nonce_field( 'mmwl_save' ); ?>
				<h2>Claude connection</h2>
				<table class="form-table" role="presentation">
					<tr><th scope="row"><label for="mmwl-api_key">Anthropic API key</label></th><td>
						<input class="regular-text" type="password" id="mmwl-api_key" name="api_key" value="" autocomplete="off" placeholder="<?php echo $has_key ? 'Saved. Paste a new key only to replace it.' : 'Paste your key (starts with sk-ant-)'; ?>">
						<?php if ( $has_key ) : ?><label style="margin-left:10px"><input type="checkbox" name="clear_key" value="1"> Remove saved key</label><?php endif; ?>
						<p class="description">Stored on the server only. It is never sent to anyone's browser.</p></td></tr>
					<?php
					?>
					<?php
					$f( 'model_main', 'Main model', 'Builds quests and gives writing feedback.' );
					$f( 'model_quick', 'Quick model', 'Checks short fix-the-sentence answers.' );
					$f( 'price_main_in', 'Main model price per million input tokens ($)', 'Only used for the cost estimate below.', 'number' );
					$f( 'price_main_out', 'Main model price per million output tokens ($)', '', 'number' );
					$f( 'price_quick_in', 'Quick model price per million input tokens ($)', '', 'number' );
					$f( 'price_quick_out', 'Quick model price per million output tokens ($)', '', 'number' );
					?>
				</table>
				<h2>Reading voice (Read it to me)</h2>
				<p>With a Google Cloud Text-to-Speech key, Read it to me uses a natural Google voice. Without one, it uses the voice built into each family's device. Google's first 1 million characters each month are free; this month so far: <b><?php echo esc_html( number_format( MMWL_Voice::month_chars() ) ); ?></b> characters. Each lesson or word is made once and saved, so repeats cost nothing.</p>
				<?php $has_tts = '' !== trim( (string) $s['tts_key'] ); ?>
				<table class="form-table" role="presentation">
					<tr><th scope="row"><label for="mmwl-tts_key">Google Text-to-Speech API key</label></th><td>
						<input class="regular-text" type="password" id="mmwl-tts_key" name="tts_key" value="" autocomplete="off" placeholder="<?php echo $has_tts ? 'Saved. Paste a new key only to replace it.' : 'Paste your key (starts with AIza)'; ?>">
						<?php if ( $has_tts ) : ?><label style="margin-left:10px"><input type="checkbox" name="clear_tts" value="1"> Remove saved key</label><?php endif; ?>
						<p class="description">Stored on the server only. It is never sent to anyone's browser.</p></td></tr>
					<tr><th scope="row"><label for="mmwl-tts_voice">Voice</label></th><td><select id="mmwl-tts_voice" name="tts_voice"><?php foreach ( MMWL_Voice::VOICES as $vk => $vl ) { echo '<option value="' . esc_attr( $vk ) . '"' . selected( $s['tts_voice'], $vk, false ) . '>' . esc_html( $vl ) . '</option>'; } ?></select></td></tr>
					<?php $f( 'tts_daily_chars', 'Reading characters per family per day', 'A lesson is about 600 characters. Shop managers are not limited.', 'number' ); ?>
				</table>
				<h2>Who gets in</h2>
				<table class="form-table" role="presentation">
					<?php
					$f( 'product_ids', 'Daily Quest product IDs', 'Comma separated WooCommerce product IDs. An active subscription to (or a purchase of) any of them unlocks the app.' );
					?>
					<tr><th scope="row"><label for="mmwl-pilot_emails">Pilot family emails</label></th><td><textarea class="large-text" rows="3" id="mmwl-pilot_emails" name="pilot_emails"><?php echo esc_textarea( $s['pilot_emails'] ); ?></textarea><p class="description">These accounts get in free. One email per line. The family must log in with this same email on the site.</p></td></tr>
					<?php
					$f( 'sales_url', 'Sales page link', 'Shown to logged in people who do not have access yet.', 'url' );
					$f( 'portfolio_product_ids', 'Homeschool portfolio add-on product IDs', 'Comma separated WooCommerce product IDs. Buying (or subscribing to) any of them unlocks the portfolio. Pilot families and shop managers always have it.' );
					$f( 'portfolio_sales_url', 'Portfolio add-on sales link', 'Where the Get the portfolio button in the grown-up dashboard goes.', 'url' );
					$f( 'slug', 'App address', 'The app lives at yoursite.com/this-address/' );
					?>
				</table>
				<h2>Limits and privacy</h2>
				<table class="form-table" role="presentation">
					<?php
					$f( 'daily_calls', 'Claude requests per family per day', 'A quest uses about 4 to 6 requests, plus 1 for each written answer. Shop managers are not limited.', 'number' );
					$f( 'max_children', 'Children per family', '', 'number' );
					$f( 'retention_days', 'Delete a child after this many days unused', 'At least 30.', 'number' );
					?>
				</table>
				<h2>Step Up receipts</h2>
				<p>Families who pay with a Step Up For Students scholarship get a <b>Step Up receipt</b> button on each paid Daily Quest order in My Account. They type the student's name on the receipt page; the name is never saved on the site.</p>
				<table class="form-table" role="presentation">
					<tr><th scope="row">Show Step Up receipts</th><td><label><input type="checkbox" name="receipt_on" value="1" <?php checked( '1', (string) $s['receipt_on'] ); ?>> Show the Step Up receipt button in My Account</label></td></tr>
					<?php $f( 'receipt_business', 'Business name on receipts', 'Use the name exactly as it appears on your Step Up vendor approval.' ); ?>
					<tr><th scope="row"><label for="mmwl-receipt_desc">Daily Quest description on receipts</label></th><td><textarea class="large-text" rows="4" id="mmwl-receipt_desc" name="receipt_desc"><?php echo esc_textarea( $s['receipt_desc'] ); ?></textarea><p class="description">Step Up reviewers read this to see that the purchase is an educational curriculum.</p></td></tr>
					<tr><th scope="row"><label for="mmwl-receipt_portfolio_desc">Portfolio add-on description on receipts</label></th><td><textarea class="large-text" rows="3" id="mmwl-receipt_portfolio_desc" name="receipt_portfolio_desc"><?php echo esc_textarea( $s['receipt_portfolio_desc'] ); ?></textarea></td></tr>
				</table>
				<?php submit_button( 'Save settings' ); ?>
			</form>

			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin:-10px 0 20px">
				<input type="hidden" name="action" value="mmwl_test">
				<?php wp_nonce_field( 'mmwl_test' ); ?>
				<?php submit_button( 'Test the connections', 'secondary', 'submit', false ); ?>
			</form>

			<h2>Announce an update</h2>
			<?php if ( isset( $_GET['announced'] ) ) : // phpcs:ignore ?>
				<div class="notice notice-success"><p>Families will see the update banner the next time their child finishes a task or opens Daily Quest.</p></div>
			<?php endif; ?>
			<?php $ann = self::announce_get(); ?>
			<p>Uploading a new version never interrupts anyone: a child in the middle of a quest keeps going, and everything saves as usual. When you're ready, click the button below. Each family then sees a small "Daily Quest got an update! Tap to get it" banner at a safe moment (between tasks or on the home screen, never while typing), and your notes show once on the Grown-up dashboard. Kids only see the banner.</p>
			<p>Version on the site now: <b><?php echo esc_html( MMWL_VERSION ); ?></b>.<?php if ( ! empty( $ann['id'] ) ) : ?> Last announced <?php echo esc_html( wp_date( 'F j, Y g:i a', (int) $ann['id'] ) ); ?><?php echo ! empty( $ann['version'] ) ? ' (version ' . esc_html( $ann['version'] ) . ')' : ''; ?>.<?php endif; ?></p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="mmwl_announce">
				<?php wp_nonce_field( 'mmwl_announce' ); ?>
				<p><label for="mmwl-notes"><b>What's new (for grown-ups, one item per line)</b></label><br>
				<textarea class="large-text" rows="6" id="mmwl-notes" name="notes" placeholder="New: a weekly writing project, one step a day&#10;New: stars can fade if they aren't spent (off unless you turn it on)"><?php echo esc_textarea( $ann['notes'] ?? '' ); ?></textarea></p>
				<?php submit_button( 'Tell families to refresh', 'primary', 'submit', false ); ?>
			</form>

			<h2>Usage, last 30 days</h2>
			<?php if ( ! $usage ) : ?>
				<p>No requests yet.</p>
			<?php else : ?>
				<table class="widefat striped" style="max-width:820px"><thead><tr><th>Family account</th><th>Children</th><th>Requests</th><th>Estimated cost</th></tr></thead><tbody>
				<?php
				$total = 0;
				foreach ( $usage as $row ) :
					$u     = get_userdata( (int) $row['parent_id'] );
					$c     = self::cost( $row, $s );
					$total += $c;
					?>
					<tr><td><?php echo esc_html( $u ? $u->user_email : '#' . $row['parent_id'] ); ?></td><td><?php echo esc_html( MMWL_Store::count_children( (int) $row['parent_id'] ) ); ?></td><td><?php echo esc_html( $row['calls'] ); ?></td><td>$<?php echo esc_html( number_format( $c, 2 ) ); ?></td></tr>
				<?php endforeach; ?>
				<tr><td colspan="3"><b>Total</b></td><td><b>$<?php echo esc_html( number_format( $total, 2 ) ); ?></b></td></tr>
				</tbody></table>
			<?php endif; ?>
		</div>
		<?php
	}
}
