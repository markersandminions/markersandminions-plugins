<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Getting families into Daily Quest after they pay:
 * - Daily Quest orders go straight to Completed (nothing ships, so they used to sit on Processing).
 * - The order received page opens with a big "Open Daily Quest" button and a bookmark tip.
 * - The order email carries the same link and bookmark tip.
 * - My Account shows a Daily Quest card on the dashboard and on Downloads, plus a Daily Quest menu link.
 */
class MMWL_Welcome {

	public static function init() {
		add_filter( 'woocommerce_payment_complete_order_status', array( __CLASS__, 'complete_status' ), 25, 3 );
		add_filter( 'woocommerce_thankyou_order_received_text', array( __CLASS__, 'received_text' ), 20, 2 );
		add_action( 'woocommerce_before_thankyou', array( __CLASS__, 'thankyou' ), 5 );
		add_action( 'woocommerce_email_order_details', array( __CLASS__, 'email_block' ), 5, 4 );
		add_action( 'woocommerce_account_dashboard', array( __CLASS__, 'dashboard_card' ), 2 );
		add_action( 'woocommerce_account_downloads_endpoint', array( __CLASS__, 'downloads_card' ), 5 );
		add_filter( 'woocommerce_account_menu_items', array( __CLASS__, 'menu_item' ), 30 );
		add_filter( 'woocommerce_get_endpoint_url', array( __CLASS__, 'menu_url' ), 10, 2 );
	}

	/* ---------------------------------------------------------------- helpers */

	private static function ids() {
		return array_merge( MMWL_Settings::id_list( 'product_ids' ), MMWL_Settings::id_list( 'portfolio_product_ids' ) );
	}

	private static function item_is_ours( $item ) {
		if ( ! is_object( $item ) || ! method_exists( $item, 'get_product_id' ) ) {
			return false;
		}
		return (bool) array_intersect( array( (int) $item->get_product_id(), (int) $item->get_variation_id() ), self::ids() );
	}

	/** True when the order has at least one Daily Quest or portfolio item. */
	public static function order_has_dq( $order ) {
		if ( ! $order instanceof WC_Order ) {
			return false;
		}
		foreach ( $order->get_items() as $item ) {
			if ( self::item_is_ours( $item ) ) {
				return true;
			}
		}
		return false;
	}

	/** True when every item in the order is Daily Quest or the portfolio. */
	private static function order_only_dq( $order ) {
		if ( ! $order instanceof WC_Order || ! $order->get_items() ) {
			return false;
		}
		foreach ( $order->get_items() as $item ) {
			if ( ! self::item_is_ours( $item ) ) {
				return false;
			}
		}
		return true;
	}

	private static function short_url() {
		return untrailingslashit( preg_replace( '#^https?://(www\.)?#', '', MMWL_App::url() ) );
	}

	private static function bookmark_tip() {
		return 'Bookmark ' . self::short_url() . ' so your kids can get back to it every day. On a computer press Ctrl+D (Command+D on a Mac). On a phone or tablet, open it and tap Share, then Add to Home Screen.';
	}

	private static function css() {
		static $done = false;
		if ( $done ) {
			return '';
		}
		$done = true;
		return '<style>
		.mmwl-hi{box-sizing:border-box;width:100%;flex:0 0 100%;position:relative;overflow:hidden;border-radius:22px;padding:40px 26px;margin:0 0 28px;text-align:center;color:#fff;background:linear-gradient(135deg,#1d6f6f 0%,#2a9d8f 55%,#e9799a 100%)}
		.mmwl-hi h2{font-family:Outfit,sans-serif;font-size:clamp(1.9rem,5vw,2.8rem);margin:0 0 10px;color:#fff;line-height:1.1}
		.mmwl-hi p{font-size:1.15rem;margin:0 auto 22px;max-width:640px;color:#f2fbfa}
		.mmwl-go{display:inline-block;background:#fff;color:#1d6f6f!important;font-family:Outfit,sans-serif;font-weight:800;font-size:1.2rem;padding:16px 34px;border-radius:12px;text-decoration:none!important;box-shadow:0 6px 18px rgba(0,0,0,.15)}
		.mmwl-mark{box-sizing:border-box;max-width:680px;margin:22px auto 0;background:rgba(255,255,255,.95);color:#1f2a2a;border-radius:16px;padding:16px 18px;text-align:left;font-size:1rem;line-height:1.5;display:flex;gap:14px;align-items:flex-start}
		.mmwl-mark svg{flex:0 0 28px;width:28px;height:28px;color:#e48aa3;margin-top:2px}
		.mmwl-mark b{color:#1d6f6f}
		.mmwl-card{box-sizing:border-box;width:100%;flex:0 0 100%;display:flex;flex-wrap:wrap;align-items:center;gap:18px 22px;background:#fff;border:2px solid #2f8f94;border-radius:16px;padding:24px;margin:24px 0}
		.mmwl-card .ic{flex:0 0 64px;width:64px;height:64px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:#eaf7f7;color:#2f8f94}
		.mmwl-card .ic svg{width:32px;height:32px}
		.mmwl-card .tx{flex:1 1 260px}
		.mmwl-card b{display:block;font-family:Outfit,sans-serif;font-size:21px;font-weight:700;color:#3f4a4b;margin:0 0 4px}
		.mmwl-card .d{display:block;font-family:Outfit,sans-serif;font-size:15px;color:#6b7b7b;line-height:1.45}
		.mmwl-card .btn{display:inline-block;background:#2f8f94;color:#fff!important;font-family:Outfit,sans-serif;font-weight:700;font-size:17px;padding:14px 26px;border-radius:12px;text-decoration:none!important;white-space:nowrap}
		.mmwl-card .tip{flex:0 0 100%;font-size:14px;color:#5b6b6b;background:#fdf6f8;border-radius:10px;padding:10px 14px}
		</style>';
	}

	private static function icon_book() {
		return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/></svg>';
	}

	private static function icon_quest() {
		return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>';
	}

	/** The Daily Quest card used on the dashboard and the Downloads page. */
	private static function card_html() {
		$url = esc_url( MMWL_App::url() );
		return self::css() . '<div class="mmwl-card"><span class="ic">' . self::icon_quest() . '</span><span class="tx"><b>Daily Quest</b><span class="d">Your kids\' daily reading and writing quests, plus your parent dashboard and progress reports.</span></span><a class="btn" href="' . $url . '">Open Daily Quest</a><span class="tip">' . esc_html( self::bookmark_tip() ) . '</span></div>';
	}

	/* ---------------------------------------------------------------- order status */

	/** Nothing ships, so a paid Daily Quest order is finished the moment it is paid. */
	public static function complete_status( $status, $order_id, $order = null ) {
		$order = $order ? $order : wc_get_order( $order_id );
		return self::order_only_dq( $order ) ? 'completed' : $status;
	}

	/* ---------------------------------------------------------------- order received page */

	public static function received_text( $text, $order ) {
		return self::order_has_dq( $order ) ? '' : $text;
	}

	public static function thankyou( $order_id ) {
		$order = wc_get_order( $order_id );
		if ( ! self::order_has_dq( $order ) ) {
			return;
		}
		$url = esc_url( MMWL_App::url() );
		echo self::css(); // phpcs:ignore
		?>
		<div class="mmwl-hi">
			<h2>Welcome to Daily Quest!</h2>
			<p>You're all set. Open Daily Quest, add your kids, and they can start today's quest right away.</p>
			<a class="mmwl-go" href="<?php echo $url; // phpcs:ignore ?>">Open Daily Quest</a>
			<div class="mmwl-mark"><?php echo self::icon_book(); // phpcs:ignore ?><span><b>Bookmark this page:</b> <?php echo esc_html( self::short_url() ); ?> is where your kids play each day. On a computer press Ctrl+D (Command+D on a Mac). On a phone or tablet, open it and tap Share, then Add to Home Screen. We've emailed you the link too.</span></div>
		</div>
		<?php
	}

	/* ---------------------------------------------------------------- email */

	public static function email_block( $order, $sent_to_admin, $plain_text, $email = null ) {
		if ( $sent_to_admin || ! self::order_has_dq( $order ) ) {
			return;
		}
		if ( function_exists( 'wcs_order_contains_renewal' ) && wcs_order_contains_renewal( $order ) ) {
			return;
		}
		$id = is_object( $email ) && isset( $email->id ) ? $email->id : '';
		if ( $id && ! in_array( $id, array( 'customer_processing_order', 'customer_completed_order', 'customer_on_hold_order', 'customer_invoice' ), true ) ) {
			return;
		}
		$url = MMWL_App::url();
		if ( $plain_text ) {
			echo "\nOPEN DAILY QUEST\n" . esc_url_raw( $url ) . "\n\n" . esc_html( self::bookmark_tip() ) . "\n\n"; // phpcs:ignore
			return;
		}
		?>
		<div style="margin:0 0 28px;padding:22px;border-radius:12px;background:#eaf7f7;text-align:center;font-family:Helvetica,Arial,sans-serif">
			<p style="margin:0 0 14px;font-size:18px;font-weight:bold;color:#1d6f6f">Your Daily Quest account is ready</p>
			<p style="margin:0 0 18px"><a href="<?php echo esc_url( $url ); ?>" style="display:inline-block;background:#2f8f94;color:#ffffff;font-weight:bold;font-size:17px;padding:14px 28px;border-radius:10px;text-decoration:none">Open Daily Quest</a></p>
			<p style="margin:0;font-size:15px;line-height:1.5;color:#3f4a4b"><?php echo esc_html( self::bookmark_tip() ); ?></p>
		</div>
		<?php
	}

	/* ---------------------------------------------------------------- my account */

	public static function dashboard_card() {
		$uid = get_current_user_id();
		if ( ! $uid || ! MMWL_Access::has_access( $uid ) ) {
			return;
		}
		echo '<div class="mmwl-dash">' . self::card_html() . '</div>'; // phpcs:ignore
		// Sit right under the four account tiles, above everything else.
		echo '<script>(function(){var c=document.querySelector(".mmwl-dash"),cards=document.querySelector(".mm-acct-cards");if(c&&cards&&cards.parentElement){cards.parentElement.insertBefore(c,cards.nextSibling);}})();</script>';
	}

	public static function downloads_card() {
		$uid = get_current_user_id();
		if ( $uid && MMWL_Access::has_access( $uid ) ) {
			echo self::card_html(); // phpcs:ignore
		}
	}

	public static function menu_item( $items ) {
		if ( ! is_user_logged_in() || ! MMWL_Access::has_access() ) {
			return $items;
		}
		$new = array();
		foreach ( $items as $k => $v ) {
			$new[ $k ] = $v;
			if ( 'dashboard' === $k ) {
				$new['mmwl-daily-quest'] = 'Daily Quest';
			}
		}
		if ( ! isset( $new['mmwl-daily-quest'] ) ) {
			$new = array( 'mmwl-daily-quest' => 'Daily Quest' ) + $new;
		}
		return $new;
	}

	public static function menu_url( $url, $endpoint ) {
		return 'mmwl-daily-quest' === $endpoint ? MMWL_App::url() : $url;
	}
}
