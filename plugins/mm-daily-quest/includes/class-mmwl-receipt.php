<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Step Up receipts. Families who use a Step Up For Students scholarship pay
 * by card, then ask Step Up to pay them back in EMA. Step Up wants a receipt
 * that shows the business name, the full payment date, what was bought, that
 * it was paid in full, and the scholarship student's first and last name.
 *
 * The parent types the student's name on the receipt page in their own
 * browser. It is never sent to the site or saved anywhere; the PDF is made in
 * the browser with the jsPDF copy this plugin already ships.
 */
class MMWL_Receipt {

	const QV = 'mmwl_receipt';

	public static function init() {
		add_filter( 'woocommerce_my_account_my_orders_actions', array( __CLASS__, 'order_action' ), 20, 2 );
		add_action( 'woocommerce_order_details_after_order_table', array( __CLASS__, 'order_view_box' ), 20 );
		add_action( 'template_redirect', array( __CLASS__, 'maybe_render' ), 2 );
	}

	public static function enabled() {
		return '1' === (string) MMWL_Settings::get( 'receipt_on' );
	}

	private static function dq_ids() {
		return MMWL_Settings::id_list( 'product_ids' );
	}

	private static function portfolio_ids() {
		return MMWL_Settings::id_list( 'portfolio_product_ids' );
	}

	/** Which of our products a line item is: 'dq', 'portfolio' or ''. */
	private static function item_kind( $item ) {
		if ( ! is_object( $item ) || ! method_exists( $item, 'get_product_id' ) ) {
			return '';
		}
		$ids = array( (int) $item->get_product_id(), (int) $item->get_variation_id() );
		if ( array_intersect( $ids, self::dq_ids() ) ) {
			return 'dq';
		}
		if ( array_intersect( $ids, self::portfolio_ids() ) ) {
			return 'portfolio';
		}
		return '';
	}

	/** A paid order (first order or renewal) with a Daily Quest item and money actually paid. */
	public static function eligible( $order ) {
		if ( ! self::enabled() || ! $order instanceof WC_Order ) {
			return false;
		}
		if ( function_exists( 'wcs_is_subscription' ) && wcs_is_subscription( $order ) ) {
			return false;
		}
		if ( ! in_array( $order->get_status(), array( 'processing', 'completed' ), true ) ) {
			return false;
		}
		if ( ! $order->get_date_paid() ) {
			return false;
		}
		if ( (float) $order->get_total() - (float) $order->get_total_refunded() <= 0 ) {
			return false;
		}
		foreach ( $order->get_items() as $item ) {
			if ( self::item_kind( $item ) ) {
				return true;
			}
		}
		return false;
	}

	private static function owns( $order, $user_id ) {
		return $user_id && ( (int) $order->get_customer_id() === (int) $user_id || user_can( $user_id, 'manage_woocommerce' ) );
	}

	public static function url( $order ) {
		$id   = $order->get_id();
		$base = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/' );
		return add_query_arg(
			array(
				self::QV  => $id,
				'_mmwlr' => wp_create_nonce( 'mmwl_receipt_' . $id ),
			),
			$base
		);
	}

	/** "Step Up receipt" button on My Account > Orders. */
	public static function order_action( $actions, $order ) {
		if ( self::eligible( $order ) && self::owns( $order, get_current_user_id() ) ) {
			$actions['mmwl_stepup'] = array(
				'url'  => self::url( $order ),
				'name' => 'Step Up receipt',
			);
		}
		return $actions;
	}

	/** A short note and button under the order on My Account > View order. */
	public static function order_view_box( $order ) {
		if ( ! function_exists( 'is_account_page' ) || ! is_account_page() ) {
			return;
		}
		if ( ! self::eligible( $order ) || ! self::owns( $order, get_current_user_id() ) ) {
			return;
		}
		echo '<div class="mmwl-stepup-box" style="margin:18px 0 26px;padding:16px 18px;border:1px solid #d9e6e7;border-radius:14px;background:#f4f9f9">'
			. '<p style="margin:0 0 10px">Using a Step Up For Students scholarship? Download a paid-in-full receipt for this order to upload with your reimbursement request in EMA.</p>'
			. '<a class="button" style="border-radius:999px" href="' . esc_url( self::url( $order ) ) . '">Get my Step Up receipt</a></div>';
	}

	private static function money( $amount, $order ) {
		$s = wc_price( $amount, array( 'currency' => $order->get_currency() ) );
		return trim( html_entity_decode( wp_strip_all_tags( $s ), ENT_QUOTES, 'UTF-8' ) );
	}

	private static function date_str( $dt ) {
		return $dt ? $dt->date_i18n( 'm/d/Y' ) : '';
	}

	/** The service dates a subscription payment covers, e.g. 12/11/2026 to 01/10/2027. */
	private static function period_for( $order ) {
		if ( ! function_exists( 'wcs_get_subscriptions_for_order' ) ) {
			return '';
		}
		$subs = wcs_get_subscriptions_for_order( $order, array( 'order_type' => 'any' ) );
		if ( ! $subs ) {
			return '';
		}
		$sub      = reset( $subs );
		$interval = max( 1, (int) $sub->get_billing_interval() );
		$period   = (string) $sub->get_billing_period();
		if ( ! in_array( $period, array( 'day', 'week', 'month', 'year' ), true ) ) {
			return '';
		}
		$paid = $order->get_date_paid();
		if ( ! $paid ) {
			return '';
		}
		$start = clone $paid;
		$end   = clone $paid;
		$end->modify( '+' . $interval . ' ' . $period );
		$end->modify( '-1 day' );
		return self::date_str( $start ) . ' to ' . self::date_str( $end );
	}

	private static function business() {
		$lines = array();
		$a1    = (string) get_option( 'woocommerce_store_address', '' );
		$a2    = (string) get_option( 'woocommerce_store_address_2', '' );
		$city  = (string) get_option( 'woocommerce_store_city', '' );
		$zip   = (string) get_option( 'woocommerce_store_postcode', '' );
		$cc    = (string) get_option( 'woocommerce_default_country', '' );
		$state = '';
		if ( false !== strpos( $cc, ':' ) ) {
			list( , $state ) = explode( ':', $cc, 2 );
		}
		if ( $a1 ) {
			$lines[] = trim( $a1 . ( $a2 ? ', ' . $a2 : '' ) );
		}
		$cl = trim( $city . ( $state ? ', ' . $state : '' ) . ( $zip ? ' ' . $zip : '' ), ' ,' );
		if ( $cl ) {
			$lines[] = $cl;
		}
		$email = (string) get_option( 'woocommerce_email_from_address', '' );
		$name  = trim( (string) MMWL_Settings::get( 'receipt_business' ) );
		return array(
			'name'  => $name ? $name : 'Markers and Minions',
			'lines' => $lines,
			'site'  => preg_replace( '#^https?://#', '', untrailingslashit( home_url() ) ),
			'email' => is_email( $email ) ? $email : '',
		);
	}

	private static function data( $order ) {
		$items = array();
		foreach ( $order->get_items() as $item ) {
			$kind = self::item_kind( $item );
			$desc = '';
			if ( 'dq' === $kind ) {
				$desc = (string) MMWL_Settings::get( 'receipt_desc' );
			} elseif ( 'portfolio' === $kind ) {
				$desc = (string) MMWL_Settings::get( 'receipt_portfolio_desc' );
			}
			$items[] = array(
				'name'   => wp_strip_all_tags( $item->get_name() ),
				'desc'   => wp_strip_all_tags( $desc ),
				'period' => 'dq' === $kind ? self::period_for( $order ) : '',
				'qty'    => (string) $item->get_quantity(),
				'amount' => self::money( (float) $item->get_total() + (float) $item->get_total_tax(), $order ),
			);
		}
		$totals = array();
		if ( (float) $order->get_discount_total() > 0 ) {
			$totals[] = array( 'Discount', '-' . self::money( (float) $order->get_discount_total() + (float) $order->get_discount_tax(), $order ) );
		}
		if ( (float) $order->get_total_tax() > 0 ) {
			$totals[] = array( 'Tax (included above)', self::money( (float) $order->get_total_tax(), $order ) );
		}
		$refunded = (float) $order->get_total_refunded();
		if ( $refunded > 0 ) {
			$totals[] = array( 'Order total', self::money( (float) $order->get_total(), $order ) );
			$totals[] = array( 'Refunded', '-' . self::money( $refunded, $order ) );
		}
		$totals[] = array( 'Amount paid', self::money( (float) $order->get_total() - $refunded, $order ) );
		$totals[] = array( 'Balance due', self::money( 0, $order ) );

		$parent = trim( $order->get_billing_first_name() . ' ' . $order->get_billing_last_name() );
		return array(
			'business' => self::business(),
			'number'   => (string) $order->get_order_number(),
			'date'     => self::date_str( $order->get_date_paid() ),
			'method'   => wp_strip_all_tags( (string) $order->get_payment_method_title() ),
			'parent'   => $parent,
			'email'    => (string) $order->get_billing_email(),
			'items'    => $items,
			'totals'   => $totals,
		);
	}

	public static function maybe_render() {
		if ( empty( $_GET[ self::QV ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			return;
		}
		nocache_headers();
		header( 'X-Robots-Tag: noindex, nofollow', true );
		$id = absint( $_GET[ self::QV ] ); // phpcs:ignore WordPress.Security.NonceVerification
		if ( ! is_user_logged_in() ) {
			$back = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : wp_login_url();
			wp_safe_redirect( $back );
			exit;
		}
		$order = function_exists( 'wc_get_order' ) ? wc_get_order( $id ) : false;
		$nonce = isset( $_GET['_mmwlr'] ) ? sanitize_text_field( wp_unslash( $_GET['_mmwlr'] ) ) : '';
		if ( ! $order || ! wp_verify_nonce( $nonce, 'mmwl_receipt_' . $id ) || ! self::owns( $order, get_current_user_id() ) || ! self::eligible( $order ) ) {
			wp_die( 'This receipt is not available. Please open it again from My Account > Orders.', 'Receipt', array( 'response' => 403 ) );
		}
		self::render( self::data( $order ) );
		exit;
	}

	private static function render( $d ) {
		$account = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/' );
		$orders  = function_exists( 'wc_get_account_endpoint_url' ) ? wc_get_account_endpoint_url( 'orders' ) : $account;
		$json    = wp_json_encode( $d, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT );
		$b       = $d['business'];
		?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Step Up receipt for order <?php echo esc_html( $d['number'] ); ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
<style>
:root{--ink:#1f2a2a;--teal:#397e83;--rose:#ed758a;--hl:#fbea81;--line:#d9e6e7}
*{box-sizing:border-box}
body{margin:0;background:#fbf7f2;color:var(--ink);font-family:Outfit,system-ui,-apple-system,Segoe UI,sans-serif;font-size:16px;line-height:1.5}
.wrap{max-width:760px;margin:0 auto;padding:28px 18px 60px}
.back{color:var(--teal);text-decoration:none;font-weight:600}
.panel{background:#fff;border-radius:18px;padding:22px;margin:16px 0 22px;box-shadow:0 2px 10px rgba(31,42,42,.06)}
h1{font-size:26px;margin:0 0 6px}
.panel p{margin:0 0 12px}
label{display:block;font-weight:600;margin:6px 0}
input[type=text]{width:100%;font:inherit;padding:12px 14px;border:1.5px solid var(--line);border-radius:12px}
input[type=text]:focus{outline:none;border-color:var(--teal)}
.small{font-size:14px;color:#55615f}
.btns{display:flex;flex-wrap:wrap;gap:10px;margin-top:14px}
.btn{appearance:none;border:0;border-radius:999px;padding:12px 22px;font:600 16px Outfit,system-ui,sans-serif;cursor:pointer;background:var(--teal);color:#fff}
.btn.alt{background:#fff;color:var(--teal);border:1.5px solid var(--teal)}
.btn[disabled]{opacity:.5;cursor:not-allowed}
.msg{color:#b3364d;font-weight:600;margin-top:10px;display:none}
.rc{background:#fff;border:1px solid var(--line);border-radius:6px;padding:34px 34px 28px;font-family:Helvetica,Arial,sans-serif;font-size:13px;color:#222}
.rc .top{display:flex;justify-content:space-between;gap:20px;align-items:flex-start}
.rc .biz b{font-size:17px;color:var(--teal)}
.rc .title{text-align:right}
.rc .title b{display:block;font-size:22px;letter-spacing:.04em}
.rc .stamp{display:inline-block;margin-top:6px;border:2px solid #2e7d4f;color:#2e7d4f;font-weight:700;padding:2px 10px;border-radius:4px;letter-spacing:.06em}
.rc .meta{display:grid;grid-template-columns:1fr 1fr;gap:4px 24px;margin:22px 0 18px}
.rc .meta div span{color:#666}
.rc .stu{background:#fffbe0;padding:1px 4px}
.rc table{width:100%;border-collapse:collapse;margin-top:6px}
.rc th{text-align:left;font-size:12px;color:#555;border-bottom:1.5px solid #222;padding:6px 4px}
.rc td{vertical-align:top;border-bottom:1px solid #e3e3e3;padding:8px 4px}
.rc td.num,.rc th.num{text-align:right;white-space:nowrap}
.rc .desc{color:#555;font-size:12px;margin-top:3px}
.rc .tot{margin-left:auto;margin-top:10px;width:280px}
.rc .tot div{display:flex;justify-content:space-between;padding:3px 0}
.rc .tot .strong{font-weight:700;border-top:1.5px solid #222;margin-top:4px;padding-top:6px}
.rc .foot{margin-top:22px;color:#666;font-size:11.5px}
@media (max-width:560px){.rc{padding:20px 14px}.rc .top{flex-direction:column}.rc .title{text-align:left}.rc .meta{grid-template-columns:1fr}.rc .tot{width:100%}}
@media print{body{background:#fff}.no-print{display:none!important}.wrap{padding:0;max-width:none}.rc{border:0;padding:0}}
</style>
</head>
<body>
<div class="wrap">
	<div class="no-print">
		<a class="back" href="<?php echo esc_url( $orders ); ?>">&larr; Back to my orders</a>
		<div class="panel">
			<h1>Your Step Up receipt</h1>
			<p>Step Up For Students asks for a paid-in-full receipt with your student's name on it when you request a reimbursement in EMA. Type the student's first and last name exactly as it appears on their Step Up account, then download the PDF and upload it with your request.</p>
			<label for="stu">Student's first and last name</label>
			<input type="text" id="stu" autocomplete="off" autocapitalize="words" spellcheck="false" maxlength="80" placeholder="First and last name">
			<p class="small" style="margin-top:8px">We never save this name. It stays on this page and in your copy of the receipt, and it is gone when you close the page. If more than one child has a scholarship, make one receipt for each child.</p>
			<div class="btns">
				<button class="btn" id="dl" type="button">Download PDF</button>
				<button class="btn alt" id="pr" type="button">Print</button>
			</div>
			<div class="msg" id="msg">Please type the student's first and last name first.</div>
		</div>
	</div>

	<div class="rc" id="rc">
		<div class="top">
			<div class="biz">
				<b><?php echo esc_html( $b['name'] ); ?></b><br>
				<?php foreach ( $b['lines'] as $l ) : ?><?php echo esc_html( $l ); ?><br><?php endforeach; ?>
				<?php echo esc_html( $b['site'] ); ?><?php if ( $b['email'] ) : ?><br><?php echo esc_html( $b['email'] ); ?><?php endif; ?>
			</div>
			<div class="title"><b>RECEIPT</b><span class="stamp">PAID IN FULL</span></div>
		</div>
		<div class="meta">
			<div><span>Receipt number:</span> <?php echo esc_html( $d['number'] ); ?></div>
			<div><span>Date paid:</span> <?php echo esc_html( $d['date'] ); ?></div>
			<div><span>Scholarship student:</span> <span class="stu" id="stu-out">(type the name above)</span></div>
			<div><span>Payment method:</span> <?php echo esc_html( $d['method'] ); ?></div>
			<div><span>Paid by (parent or guardian):</span> <?php echo esc_html( $d['parent'] ); ?></div>
			<div><span>Email:</span> <?php echo esc_html( $d['email'] ); ?></div>
		</div>
		<table>
			<thead><tr><th>Item</th><th class="num">Qty</th><th class="num">Amount</th></tr></thead>
			<tbody>
			<?php foreach ( $d['items'] as $it ) : ?>
				<tr><td><b><?php echo esc_html( $it['name'] ); ?></b>
					<?php if ( $it['desc'] ) : ?><div class="desc"><?php echo esc_html( $it['desc'] ); ?></div><?php endif; ?>
					<?php if ( $it['period'] ) : ?><div class="desc">Service period: <?php echo esc_html( $it['period'] ); ?></div><?php endif; ?>
				</td><td class="num"><?php echo esc_html( $it['qty'] ); ?></td><td class="num"><?php echo esc_html( $it['amount'] ); ?></td></tr>
			<?php endforeach; ?>
			</tbody>
		</table>
		<div class="tot">
			<?php
			$n = count( $d['totals'] );
			foreach ( $d['totals'] as $i => $t ) :
				$strong = $i >= $n - 2 ? ' class="strong"' : '';
				if ( $i === $n - 1 ) {
					$strong = '';
				}
				?>
				<div<?php echo $strong; // phpcs:ignore ?>><span><?php echo esc_html( $t[0] ); ?></span><span><?php echo esc_html( $t[1] ); ?></span></div>
			<?php endforeach; ?>
		</div>
		<div class="foot">This order was paid in full on <?php echo esc_html( $d['date'] ); ?>. Thank you for learning with <?php echo esc_html( $b['name'] ); ?>.</div>
	</div>
</div>
<script src="<?php echo esc_url( MMWL_URL . 'assets/vendor/jspdf.umd.min.js?ver=' . MMWL_VERSION ); ?>"></script>
<script>
(function(){
var D=<?php echo $json; // phpcs:ignore -- encoded with JSON_HEX flags above ?>;
var inp=document.getElementById('stu'),out=document.getElementById('stu-out'),msg=document.getElementById('msg');
function nm(){return (inp.value||'').replace(/\s+/g,' ').trim();}
inp.addEventListener('input',function(){var v=nm();out.textContent=v?v:'(type the name above)';msg.style.display='none';});
function need(){if(nm().split(' ').length<2){msg.style.display='block';inp.focus();return true;}return false;}
document.getElementById('pr').addEventListener('click',function(){if(need())return;window.print();});
document.getElementById('dl').addEventListener('click',function(){
	if(need())return;
	if(!window.jspdf||!window.jspdf.jsPDF){window.print();return;}
	var doc=new window.jspdf.jsPDF({unit:'pt',format:'letter'});
	var W=doc.internal.pageSize.getWidth(),H=doc.internal.pageSize.getHeight(),L=54,R=W-54,y=60;
	function t(s,x,yy,o){doc.text(String(s),x,yy,o||{});}
	function page(h){if(y+h>H-60){doc.addPage();y=60;}}
	var B=D.business;
	doc.setFont('helvetica','bold');doc.setFontSize(16);doc.setTextColor(57,126,131);t(B.name,L,y);
	doc.setFontSize(22);doc.setTextColor(31,42,42);t('RECEIPT',R,y,{align:'right'});
	doc.setFont('helvetica','normal');doc.setFontSize(10);doc.setTextColor(60,60,60);
	var by=y+16;(B.lines||[]).concat([B.site]).concat(B.email?[B.email]:[]).forEach(function(l){t(l,L,by);by+=13;});
	doc.setDrawColor(46,125,79);doc.setLineWidth(1.5);doc.roundedRect(R-104,y+10,104,22,3,3);
	doc.setFont('helvetica','bold');doc.setFontSize(11);doc.setTextColor(46,125,79);t('PAID IN FULL',R-52,y+25,{align:'center'});
	y=Math.max(by,y+44)+18;
	var meta=[['Receipt number',D.number],['Date paid',D.date],['Scholarship student',nm()],['Payment method',D.method],['Paid by (parent or guardian)',D.parent],['Email',D.email]];
	doc.setFontSize(10);
	meta.forEach(function(m,i){var x=i%2?L+(R-L)/2:L;if(i%2===0&&i>0)y+=16;doc.setFont('helvetica','normal');doc.setTextColor(110,110,110);t(m[0]+':',x,y);var w=doc.getTextWidth(m[0]+': ');doc.setFont('helvetica','bold');doc.setTextColor(30,30,30);t(m[1]||'',x+w,y);});
	y+=28;
	doc.setDrawColor(30,30,30);doc.setLineWidth(1);
	doc.setFont('helvetica','bold');doc.setFontSize(9.5);doc.setTextColor(80,80,80);
	t('Item',L,y);t('Qty',R-90,y,{align:'right'});t('Amount',R,y,{align:'right'});y+=6;doc.line(L,y,R,y);y+=16;
	D.items.forEach(function(it){
		var nameL=doc.setFont('helvetica','bold').setFontSize(10.5).splitTextToSize(it.name,R-L-130);
		doc.setFont('helvetica','normal').setFontSize(9);
		var descL=it.desc?doc.splitTextToSize(it.desc,R-L-130):[];
		var perL=it.period?['Service period: '+it.period]:[];
		page(nameL.length*13+descL.length*11+perL.length*11+14);
		doc.setFont('helvetica','bold');doc.setFontSize(10.5);doc.setTextColor(30,30,30);
		doc.text(nameL,L,y);t(it.qty,R-90,y,{align:'right'});t(it.amount,R,y,{align:'right'});
		var yy=y+nameL.length*13;doc.setFont('helvetica','normal');doc.setFontSize(9);doc.setTextColor(90,90,90);
		descL.concat(perL).forEach(function(l){doc.text(l,L,yy);yy+=11;});
		y=yy+4;doc.setDrawColor(220,220,220);doc.setLineWidth(.5);doc.line(L,y,R,y);y+=16;
	});
	page(20*D.totals.length+50);
	doc.setFontSize(10.5);
	D.totals.forEach(function(tt,i){var last=i===D.totals.length-1,paid=i===D.totals.length-2;
		if(paid){doc.setDrawColor(30,30,30);doc.setLineWidth(1);doc.line(R-220,y-11,R,y-11);}
		doc.setFont('helvetica',paid?'bold':'normal');doc.setTextColor(30,30,30);t(tt[0],R-220,y);t(tt[1],R,y,{align:'right'});y+=17;});
	y+=16;doc.setFont('helvetica','normal');doc.setFontSize(9);doc.setTextColor(110,110,110);
	t('This order was paid in full on '+D.date+'. Thank you for learning with '+B.name+'.',L,y);
	doc.save('Step-Up-receipt-order-'+D.number+'.pdf');
});
})();
</script>
</body>
</html>
		<?php
	}
}
