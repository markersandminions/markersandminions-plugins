<?php
/**
 * Free trial of the subscription.
 * The /try/ page ([mmmd_trial]) sends teachers to checkout with mm_trial=1. That visit gets a 3 day free trial on the
 * monthly plans only (card required, then it rolls into monthly). One trial per person: anyone who has ever had a
 * subscription pays as normal. During the trial, Teacher Tools are fully open and downloads are capped.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MMMD_TRIAL_DAYS', 3 );
define( 'MMMD_TRIAL_FILES', 5 );
// Trial downloads open a little each day so a teacher has to come back: 1 on day 1, 2 more on day 2, the last 2 on day 3.
function mmmd_trial_day_caps() {
	return array( 1, 3, 5 );
}

function mmmd_trial_session() {
	return function_exists( 'WC' ) && WC()->session && WC()->session->get( 'mmmd_trial' );
}

function mmmd_trial_eligible() {
	$uid = get_current_user_id();
	if ( ! $uid || user_can( $uid, 'manage_woocommerce' ) ) {
		return true; // New teachers make their account at checkout. The owner can always test it.
	}
	return ! ( function_exists( 'wcs_user_has_subscription' ) && wcs_user_has_subscription( $uid ) );
}

function mmmd_trial_applies( $product ) {
	if ( ! $product || ! mmmd_trial_session() || ! mmmd_trial_eligible() ) {
		return false;
	}
	$cfg = mmmd_membership_config( $product->get_id() );
	return $cfg && 'monthly' === $cfg['plan'] && get_post_meta( $product->get_id(), '_mmmd_member_tier', true );
}

// Landing on checkout from the trial page turns the trial on for this visit.
add_action( 'wp_loaded', function () {
	if ( empty( $_GET['mm_trial'] ) || ! function_exists( 'WC' ) || ! WC()->session ) { // phpcs:ignore
		return;
	}
	if ( ! WC()->session->has_session() ) {
		WC()->session->set_customer_session_cookie( true );
	}
	WC()->session->set( 'mmmd_trial', 1 );
	// Only one plan in the cart for a trial.
	if ( ! empty( $_GET['add-to-cart'] ) && WC()->cart ) { // phpcs:ignore
		WC()->cart->empty_cart();
	}
}, 5 );

add_filter( 'woocommerce_subscriptions_product_trial_length', function ( $len, $product ) {
	return mmmd_trial_applies( $product ) ? MMMD_TRIAL_DAYS : $len;
}, 20, 2 );

add_filter( 'woocommerce_subscriptions_product_trial_period', function ( $period, $product ) {
	return mmmd_trial_applies( $product ) ? 'day' : $period;
}, 20, 2 );

// Mark trial orders so they are easy to find and report on.
add_action( 'woocommerce_checkout_create_order', function ( $order ) {
	if ( ! mmmd_trial_session() ) {
		return;
	}
	foreach ( WC()->cart->get_cart() as $ci ) {
		if ( ! empty( $ci['data'] ) && mmmd_trial_applies( $ci['data'] ) ) {
			$order->update_meta_data( '_mmmd_trial', 1 );
			$order->add_order_note( 'Started with the ' . MMMD_TRIAL_DAYS . ' day free trial.' );
			return;
		}
	}
} );

add_action( 'woocommerce_thankyou', function () {
	if ( mmmd_trial_session() ) {
		WC()->session->set( 'mmmd_trial', null );
	}
}, 99 );

// Trial note at checkout.
add_action( 'woocommerce_review_order_before_payment', function () {
	if ( ! mmmd_trial_session() || ! WC()->cart ) {
		return;
	}
	foreach ( WC()->cart->get_cart() as $ci ) {
		if ( ! empty( $ci['data'] ) && mmmd_trial_applies( $ci['data'] ) ) {
			echo '<div style="background:#eef8f7;border:1px solid #d6ecea;border-radius:12px;padding:12px 14px;margin:0 0 14px;color:#1d4f4f;font-size:14px;line-height:1.45"><strong>Your ' . esc_html( MMMD_TRIAL_DAYS ) . ' day free trial.</strong> ' . ( mmmd_trial_card_src() ? 'You\'ll add a card below, but you won\'t be charged today. Your monthly plan starts after your ' . esc_html( MMMD_TRIAL_DAYS ) . ' days, unless you cancel before then from your account page.' : 'You won\'t be charged today. Your monthly plan starts when the trial ends, unless you cancel before then from your account page.' ) . '</div>';
			return;
		}
	}
	if ( ! mmmd_trial_eligible() ) {
		echo '<div style="background:#fff7e6;border:1px solid #f1e0b5;border-radius:12px;padding:12px 14px;margin:0 0 14px;color:#6b5200;font-size:14px">Free trials are for first time subscribers, so this one starts as a regular monthly plan.</div>';
	}
} );

/**
 * Trial downloads for a user. Null when they are not on a trial (or have any paid plan running).
 */
function mmmd_trial_left( $user_id ) {
	static $memo = array();
	if ( isset( $memo[ $user_id ] ) ) {
		return $memo[ $user_id ];
	}
	$memo[ $user_id ] = null;
	if ( ! $user_id || user_can( $user_id, 'manage_woocommerce' ) ) {
		return null;
	}
	$ms = mmmd_user_memberships( $user_id );
	if ( ! $ms ) {
		return null;
	}
	$since = null;
	foreach ( $ms as $m ) {
		if ( empty( $m['trial'] ) ) {
			return null;
		}
		$since = ( null === $since || $m['start_dt'] < $since ) ? $m['start_dt'] : $since;
	}
	global $wpdb;
	$table = mmmd_table();
	$files = $wpdb->get_col( $wpdb->prepare( "SELECT DISTINCT CONCAT(product_id, ':', download_id) FROM $table WHERE user_id = %d AND created_at >= %s", $user_id, $since ) ); // phpcs:ignore
	$files = $files ? $files : array();
	$start = strtotime( get_gmt_from_date( $since ) . ' UTC' );
	$caps  = mmmd_trial_day_caps();
	$day   = max( 1, min( count( $caps ), (int) floor( ( time() - $start ) / DAY_IN_SECONDS ) + 1 ) );
	$today = min( MMMD_TRIAL_FILES, $caps[ $day - 1 ] );
	$memo[ $user_id ] = array(
		'cap'   => MMMD_TRIAL_FILES,
		'today' => $today,
		'left'  => $today - count( $files ),
		'used'  => count( $files ),
		'next'  => $today < MMMD_TRIAL_FILES ? $start + $day * DAY_IN_SECONDS : 0,
		'files' => $files,
	);
	return $memo[ $user_id ];
}

/* ---------------- The /try/ page ---------------- */

function mmmd_trial_is_page() {
	if ( ! is_singular() ) {
		return false;
	}
	$p = get_post();
	return $p && has_shortcode( $p->post_content, 'mmmd_trial' );
}

add_filter( 'body_class', function ( $c ) {
	if ( mmmd_trial_is_page() ) {
		$c[] = 'mm-home';
		$c[] = 'mm-try';
	}
	return $c;
} );

/** Monthly product ids by tier and grade, read from the subscription products. */
function mmmd_trial_products() {
	$out = array();
	$ids = get_posts(
		array(
			'post_type'   => 'product',
			'post_status' => 'publish',
			'numberposts' => 50,
			'fields'      => 'ids',
			'meta_query'  => array( // phpcs:ignore
				array( 'key' => '_mmmd_role', 'value' => 'membership' ),
				array( 'key' => '_mmmd_member_plan', 'value' => 'monthly' ),
			),
		)
	);
	foreach ( $ids as $id ) {
		$tier  = get_post_meta( $id, '_mmmd_member_tier', true );
		$grade = (string) get_post_meta( $id, '_mmmd_member_grade', true );
		$p     = wc_get_product( $id );
		if ( $p && in_array( $tier, array( 'essentials', 'complete' ), true ) && '' !== $grade ) {
			$out[ $tier ][ $grade ] = array( 'id' => $id, 'price' => (float) $p->get_price() );
		}
	}
	return $out;
}

add_shortcode( 'mmmd_trial', function () {
	$prods = mmmd_trial_products();
	$co    = wc_get_checkout_url();
	$map   = array();
	foreach ( $prods as $tier => $gs ) {
		foreach ( $gs as $g => $v ) {
			$map[ $tier ][ $g ] = add_query_arg( array( 'add-to-cart' => $v['id'], 'mm_trial' => 1 ), $co );
		}
	}
	$pe  = isset( $prods['essentials'] ) ? min( wp_list_pluck( $prods['essentials'], 'price' ) ) : 19;
	$pc  = isset( $prods['complete'] ) ? min( wp_list_pluck( $prods['complete'], 'price' ) ) : 29;
	$ic  = mmmd_promo_icons();
	$tl  = '';
	foreach ( $ic as $n => $svg ) {
		$tl .= '<span>' . $svg . esc_html( $n ) . '</span>';
	}
	$up = content_url( '/uploads/2026/10/' );
	ob_start();
	?>
<div class="mmhm mmtr">
<style>
.mmtr{font-family:Outfit,system-ui,sans-serif;color:#243535;background:radial-gradient(circle at 12% 0%,#e3f4f2 0,transparent 45%),radial-gradient(circle at 95% 30%,#fde6ee 0,transparent 40%),#fbfcfc;padding:48px 16px 70px}
.mmtr *{box-sizing:border-box}
.mmtr-in{max-width:880px;margin:0 auto}
.mmtr-top{text-align:center;margin-bottom:28px}
.mmtr-pill{display:inline-block;background:#fff;border:1px solid #d6ecea;color:#1d6f6f;font-weight:700;font-size:13px;padding:6px 14px;border-radius:999px}
.mmtr h1{font-family:Outfit,system-ui,sans-serif!important;font-size:clamp(32px,5vw,50px)!important;line-height:1.05!important;margin:14px 0 12px!important;color:#183f3f!important;letter-spacing:-.02em;font-weight:700!important}
.mmtr h1 em{font-style:normal;color:#e9799a}
.mmtr-sub{font-size:18px;line-height:1.5;color:#4a5c5c;max-width:620px;margin:0 auto!important}
.mmtr-tools{display:flex;flex-wrap:wrap;justify-content:center;gap:8px;margin:18px 0 0}
.mmtr-tools span{display:inline-flex;align-items:center;gap:7px;background:#fff;border:1px solid #e3eeee;border-radius:999px;padding:7px 13px 7px 10px;font-size:14px;font-weight:600}
.mmtr-tools svg{width:16px;height:16px;color:#e9799a}
.mmtr-card{background:#fff;border-radius:24px;box-shadow:0 14px 40px rgba(20,60,70,.10);padding:28px;margin-top:30px}
.mmtr-step{font-weight:700;font-size:15px;color:#1d6f6f;margin:0 0 10px!important;display:flex;align-items:center;gap:8px}
.mmtr-step b{display:inline-flex;width:24px;height:24px;border-radius:50%;background:#1d6f6f;color:#fff;align-items:center;justify-content:center;font-size:13px}
.mmtr-grades{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:24px}
.mmtr-grades button{all:unset;cursor:pointer;font-family:inherit;font-weight:700;font-size:16px;padding:12px 20px;border-radius:14px;border:2px solid #e1ebeb;color:#355;background:#fff;transition:.15s}
.mmtr-grades button:hover{border-color:#9fd1cc}
.mmtr-grades button.on{background:#1d6f6f;border-color:#1d6f6f;color:#fff}
.mmtr-paths{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:24px}
.mmtr-paths button{all:unset;cursor:pointer;font-family:inherit;display:block;border:2px solid #e1ebeb;border-radius:18px;padding:16px 18px;background:#fff;transition:.15s}
.mmtr-paths button:hover{border-color:#9fd1cc}
.mmtr-paths button.on{border-color:#e9799a;background:#fff6f8;box-shadow:0 0 0 3px rgba(233,121,154,.15)}
.mmtr-paths strong{display:block;font-size:17px;color:#183f3f}
.mmtr-paths span{display:block;font-size:14px;color:#5b6b6b;margin-top:3px;line-height:1.4}
.mmtr-paths i{display:block;font-style:normal;font-weight:700;color:#d65f84;font-size:14px;margin-top:8px}
.mmtr-go{display:block;width:100%;text-align:center;background:#e9799a;color:#fff!important;font-weight:700;font-size:18px;padding:16px;border-radius:999px;text-decoration:none!important;box-shadow:0 8px 20px rgba(233,121,154,.35);transition:.15s}
.mmtr-go:hover{background:#d65f84;transform:translateY(-1px)}
.mmtr-go.off{background:#c9d3d3;box-shadow:none;pointer-events:none}
.mmtr-fine{text-align:center;font-size:14px;color:#5b6b6b;margin:12px 0 0!important;line-height:1.5}
.mmtr-how{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-top:28px}
.mmtr-how div{background:#fff;border-radius:18px;padding:18px;border:1px solid #edf3f3}
.mmtr-how h3{font-family:Outfit,system-ui,sans-serif!important;font-size:16px!important;margin:0 0 4px!important;color:#183f3f!important}
.mmtr-how p{margin:0!important;font-size:14px;color:#5b6b6b;line-height:1.45}
.mmtr-tm{text-align:center;font-size:12px;color:#8a9696;margin:26px auto 0!important;max-width:620px}
@media (max-width:640px){.mmtr{padding:30px 16px 50px}.mmtr-paths,.mmtr-how{grid-template-columns:1fr}.mmtr-card{padding:20px}.mmtr-grades button{padding:11px 16px}}
</style>
<div class="mmtr-in">
	<div class="mmtr-top">
		<span class="mmtr-pill">Free for <?php echo esc_html( MMMD_TRIAL_DAYS ); ?> days</span>
		<h1>Try the subscription <em>free</em></h1>
		<p class="mmtr-sub">Pick your grade, open up the Teacher Tools and grab a few resources for this week. If it's not for you, cancel before the trial ends and you won't pay a thing.</p>
		<div class="mmtr-tools"><?php echo $tl; // phpcs:ignore ?></div>
	</div>
	<div class="mmtr-card">
		<p class="mmtr-step"><b>1</b> What grade do you teach?</p>
		<div class="mmtr-grades" data-k="g">
			<?php foreach ( array( '1', '2', '3', '4', '5' ) as $g ) : ?>
				<button type="button" data-v="<?php echo esc_attr( $g ); ?>">Grade <?php echo esc_html( $g ); ?></button>
			<?php endforeach; ?>
		</div>
		<p class="mmtr-step"><b>2</b> Pick your path</p>
		<div class="mmtr-paths" data-k="t">
			<button type="button" data-v="complete"><strong>Benchmark Complete</strong><span>If you teach Benchmark Advance.</span><i>$<?php echo esc_html( number_format( $pc ) ); ?> a month after your trial</i></button>
			<button type="button" data-v="essentials"><strong>ELA Essentials</strong><span>For any curriculum.</span><i>$<?php echo esc_html( number_format( $pe ) ); ?> a month after your trial</i></button>
		</div>
		<a class="mmtr-go off" href="#">Start my free trial</a>
		<p class="mmtr-fine">You'll add a card at checkout, but you won't be charged today. Cancel anytime from your account page. Free trials are for first time subscribers.</p>
	</div>
	<div class="mmtr-how">
		<div><h3>Teacher Tools, fully open</h3><p>Plan your week in the Weekly Planner, build differentiated centers and run your Classroom Display.</p></div>
		<div><h3><?php echo esc_html( MMMD_TRIAL_FILES ); ?> resources to try</h3><p>Grab 1 resource on day 1, 2 more on day 2 and 2 more on day 3. Everything for your grade opens when the trial ends.</p></div>
		<div><h3>Then it's monthly</h3><p>After <?php echo esc_html( MMMD_TRIAL_DAYS ); ?> days your monthly plan starts. Cancel anytime, and you keep access through the month you paid for.</p></div>
	</div>
	<p class="mmtr-tm">Markers and Minions is an independent teacher business and is not affiliated with, sponsored by or endorsed by Benchmark Education Company. Benchmark Advance is a trademark of its owner.</p>
</div>
<script>
(function(){
	var map=<?php echo wp_json_encode( $map ); ?>, pick={g:'',t:''}, go=document.querySelector('.mmtr-go');
	document.querySelectorAll('.mmtr [data-k]').forEach(function(box){
		box.addEventListener('click',function(e){
			var b=e.target.closest('button'); if(!b) return;
			box.querySelectorAll('button').forEach(function(x){x.classList.toggle('on',x===b);});
			pick[box.getAttribute('data-k')]=b.getAttribute('data-v');
			var u=pick.g&&pick.t&&map[pick.t]&&map[pick.t][pick.g];
			go.classList.toggle('off',!u); go.href=u||'#';
			if(u && window.gtag){gtag('event','trial_pick',{grade:pick.g,path:pick.t});}
		});
	});
})();
</script>
</div>
	<?php
	return ob_get_clean();
} );

/* ---------------- Sales page: a quiet trial line under the pricing, plus an FAQ answer ---------------- */

function mmmd_trial_salespage( $html ) {
	if ( ! is_string( $html ) || false === strpos( $html, 'id="mmm-join-ela"' ) || false !== strpos( $html, 'mmtr-line' ) ) {
		return $html;
	}
	$url = esc_url(
		add_query_arg(
			array(
				'utm_source'   => 'website',
				'utm_medium'   => 'sales_page',
				'utm_campaign' => 'free_trial',
			),
			home_url( '/try/' )
		)
	);
	// Edition wording: don't promise every resource is aligned to every edition.
	$html = strtr(
		$html,
		array(
			'<span class="mmm-stat">Every edition included</span>' => '<span class="mmm-stat">Pick your edition once</span>',
			'Files for every edition: 2017 California + 2018 National, 2021, 2022, 2026 and Florida' => 'Files for the editions each resource supports (2017 California + 2018 National, 2021, 2022, 2026 and Florida)',
			'Student pages that go with every close reading lesson, for every edition.' => 'Student pages that go with every close reading lesson.',
			'All of them. Most resources come with files for each edition' => 'Most resources come with files for each edition',
		)
	);
	$at  = strpos( $html, 'id="mmm-join-ela"' );
	$end = strpos( $html, '</section>', $at );
	if ( false !== $end ) {
		$line = '<div class="mmtr-line" style="text-align:center;margin:-6px auto 34px;font-size:17px">Not sure yet? <a href="' . $url . '" style="font-weight:700;color:#d65f84;text-decoration:none">Try it free for ' . MMMD_TRIAL_DAYS . ' days &rarr;</a><span style="display:block;font-size:13px;color:#6b7878;margin-top:2px">Monthly plans, for first time subscribers.</span></div>';
		$html = substr_replace( $html, '</section>' . $line, $end, strlen( '</section>' ) );
	}
	$faq = '<div class="mmm-faq">';
	$fp  = strpos( $html, $faq );
	if ( false !== $fp ) {
		$item = ' <details><summary>Can I try it first?</summary><p>Yes! You can try a monthly plan free for ' . MMMD_TRIAL_DAYS . ' days. Teacher Tools are fully open, and you can download ' . MMMD_TRIAL_FILES . ' resources (1 on day 1, 2 more on day 2 and 2 more on day 3). You\'ll add a card at checkout, but you won\'t be charged if you cancel before the trial ends. <a href="' . $url . '">Start a free trial</a>.</p></details>';
		$html = substr_replace( $html, $faq . $item, $fp, strlen( $faq ) );
	}
	return $html;
}
add_filter( 'elementor/widget/render_content', 'mmmd_trial_salespage', 20 );
add_filter( 'the_content', 'mmmd_trial_salespage', 99 );

/* ---------------- One free trial per teacher, even with a second email ----------------
 * A trial checkout is stopped when: this browser already started a trial, the email is a throwaway service, an earlier
 * subscription (trial or paid) has the same first and last name or the same email name, or a trial came from the
 * same internet connection in the last 7 days.
 */
/* Email name before the @, lowercased, without dots or +tags, so jane.doe+1@gmail and janedoe@icloud match. */
function mmmd_trial_email_key( $email ) {
	$local = strtolower( (string) strtok( (string) $email, '@' ) );
	$local = preg_replace( '/\+.*$/', '', $local );
	return str_replace( array( '.', '_', '-' ), '', $local );
}

function mmmd_trial_dupe( $first, $last, $email, $ip ) {
	if ( ! function_exists( 'wc_get_orders' ) || current_user_can( 'manage_woocommerce' ) ) {
		return false; // The owner can always test.
	}
	// 1. This browser already started a trial (cookie set on the trial thank you page).
	if ( ! empty( $_COOKIE['mm_tr'] ) ) { // phpcs:ignore
		return 'browser';
	}
	// 2. Throwaway email services.
	$domain = strtolower( (string) substr( strrchr( (string) $email, '@' ), 1 ) );
	$throwaway = array( 'mailinator.com', 'guerrillamail.com', 'sharklasers.com', '10minutemail.com', 'temp-mail.org', 'tempmail.com', 'yopmail.com', 'trashmail.com', 'getnada.com', 'dispostable.com', 'maildrop.cc', 'mohmal.com', 'emailondeck.com', 'tempail.com', 'fakeinbox.com', 'throwawaymail.com', 'mintemail.com', 'moakt.com', 'spamgourmet.com' );
	if ( in_array( $domain, $throwaway, true ) ) {
		return 'throwaway email';
	}
	$first = strtolower( trim( (string) $first ) );
	$last  = strtolower( trim( (string) $last ) );
	$key   = mmmd_trial_email_key( $email );
	$subs  = wc_get_orders( array( 'type' => 'shop_subscription', 'status' => 'any', 'limit' => 300, 'orderby' => 'date', 'order' => 'DESC' ) );
	foreach ( $subs as $s ) {
		if ( strtolower( $s->get_billing_email() ) === strtolower( (string) $email ) ) {
			continue; // Same account, handled by the normal one trial rule.
		}
		// 3. Same first and last name as any earlier subscription (trial or paid).
		if ( $first && $last && strtolower( trim( $s->get_billing_first_name() ) ) === $first && strtolower( trim( $s->get_billing_last_name() ) ) === $last ) {
			return $s;
		}
		// 4. Same email name on a different email service (yurj577@gmail and yurj577@icloud).
		if ( strlen( $key ) >= 6 && mmmd_trial_email_key( $s->get_billing_email() ) === $key ) {
			return $s;
		}
		// 5. A trial from the same internet connection in the last 7 days.
		$created = $s->get_date_created();
		if ( $ip && $s->get_customer_ip_address() === $ip && $s->get_meta( '_mmmd_trial' ) && $created && $created->getTimestamp() > time() - 7 * DAY_IN_SECONDS ) {
			return $s;
		}
	}
	return false;
}

/* Remember this browser started a trial, so a second account from it can't start another. */
add_action( 'template_redirect', function () {
	if ( ! function_exists( 'is_order_received_page' ) || ! is_order_received_page() ) {
		return;
	}
	$order_id = absint( get_query_var( 'order-received' ) );
	$o        = $order_id ? wc_get_order( $order_id ) : null;
	if ( ! $o ) {
		return;
	}
	$trial = $o->get_meta( '_mmmd_trial' );
	if ( ! $trial && function_exists( 'wcs_get_subscriptions_for_order' ) ) {
		foreach ( wcs_get_subscriptions_for_order( $o ) as $sub ) {
			$trial = $trial || $sub->get_meta( '_mmmd_trial' );
		}
	}
	if ( $trial && ! headers_sent() ) {
		setcookie( 'mm_tr', '1', time() + 2 * YEAR_IN_SECONDS, COOKIEPATH ? COOKIEPATH : '/', COOKIE_DOMAIN, is_ssl(), true );
	}
}, 1 );

/* Email Toluca whenever a second trial is blocked, so she knows if it keeps happening. */
function mmmd_trial_dupe_alert( $email, $hit ) {
	$why = is_object( $hit ) ? 'it matches subscription #' . $hit->get_id() . ' (' . $hit->get_billing_first_name() . ' ' . $hit->get_billing_last_name() . ', ' . $hit->get_billing_email() . ')' : 'reason: ' . $hit;
	wp_mail( get_option( 'admin_email' ), 'Blocked a second free trial', "Someone tried to start another free trial with $email, and it was blocked because $why.\n\nThey were told trials are one per teacher and can still subscribe normally." );
}

function mmmd_trial_dupe_msg() {
	return 'It looks like you\'ve already started a free trial with us. Free trials are one per teacher, so this one can\'t start as a trial. You can still subscribe from the subscription page, or reply to your welcome email if you think this is a mistake.';
}

function mmmd_trial_cart_has_trial() {
	if ( ! mmmd_trial_session() || ! WC()->cart ) {
		return false;
	}
	foreach ( WC()->cart->get_cart() as $ci ) {
		if ( ! empty( $ci['data'] ) && mmmd_trial_applies( $ci['data'] ) ) {
			return true;
		}
	}
	return false;
}

// Classic checkout.
add_action( 'woocommerce_after_checkout_validation', function ( $data, $errors ) {
	if ( ! mmmd_trial_cart_has_trial() ) {
		return;
	}
	$hit = mmmd_trial_dupe( $data['billing_first_name'] ?? '', $data['billing_last_name'] ?? '', $data['billing_email'] ?? '', WC_Geolocation::get_ip_address() );
	if ( $hit ) {
		WC()->session->set( 'mmmd_trial', null );
		$errors->add( 'mmmd_trial_dupe', mmmd_trial_dupe_msg() );
		mmmd_trial_dupe_alert( $data['billing_email'] ?? '', $hit );
		if ( function_exists( 'mmmd_eng_log' ) ) {
			mmmd_eng_log( 'Blocked a second free trial for ' . ( $data['billing_email'] ?? '' ) . ' (' . ( is_object( $hit ) ? 'matches subscription #' . $hit->get_id() : $hit ) . ')' );
		}
	}
}, 20, 2 );

// Block checkout.
add_action( 'woocommerce_store_api_checkout_update_order_from_request', function ( $order, $request ) {
	if ( ! mmmd_trial_cart_has_trial() ) {
		return;
	}
	$hit = mmmd_trial_dupe( $order->get_billing_first_name(), $order->get_billing_last_name(), $order->get_billing_email(), WC_Geolocation::get_ip_address() );
	if ( $hit ) {
		WC()->session->set( 'mmmd_trial', null );
		mmmd_trial_dupe_alert( $order->get_billing_email(), $hit );
		if ( function_exists( 'mmmd_eng_log' ) ) {
			mmmd_eng_log( 'Blocked a second free trial for ' . $order->get_billing_email() . ' (' . ( is_object( $hit ) ? 'matches subscription #' . $hit->get_id() : $hit ) . ')' );
		}
		throw new \Automattic\WooCommerce\StoreApi\Exceptions\RouteException( 'mmmd_trial_dupe', mmmd_trial_dupe_msg(), 400 );
	}
}, 20, 2 );

/* ---------------- Card required for trials that came from the TPT download PDF ----------------
 * Those teachers have bought from Toluca before, so their trial asks for a card and rolls into the monthly plan
 * after 3 days unless they cancel. Every other trial stays no card.
 */
function mmmd_trial_card_src() {
	// Oct 2026: every trial asks for a card EXCEPT trials that come from Teacher Owned
	// (link with utm_source=teacherowned, a click from teacherowned.com, or a first/last touch cookie from it).
	$to = function ( $v ) {
		$v = strtolower( (string) $v );
		return false !== strpos( $v, 'teacherowned' ) || false !== strpos( $v, 'teacher_owned' ) || false !== strpos( $v, 'teacher-owned' );
	};
	if ( $to( $_GET['utm_source'] ?? '' ) || $to( $_GET['utm_campaign'] ?? '' ) || $to( $_SERVER['HTTP_REFERER'] ?? '' ) ) { // phpcs:ignore
		return false;
	}
	foreach ( array( 'mm_first', 'mm_last' ) as $c ) {
		if ( ! empty( $_COOKIE[ $c ] ) && $to( rawurldecode( wp_unslash( $_COOKIE[ $c ] ) ) ) ) { // phpcs:ignore
			return false;
		}
	}
	return true;
}

add_filter( 'woocommerce_cart_needs_payment', function ( $needs ) {
	if ( ! $needs && function_exists( 'WC' ) && WC()->cart && mmmd_trial_card_src() && mmmd_trial_cart_has_trial() ) {
		return true;
	}
	return $needs;
}, 100 );

// Mark card trials so the trial emails can use card wording.
add_action( 'woocommerce_checkout_subscription_created', function ( $sub ) {
	if ( mmmd_trial_card_src() && mmmd_trial_session() && $sub->get_time( 'trial_end' ) > time() && ! $sub->get_requires_manual_renewal() ) {
		$sub->update_meta_data( '_mmmd_trial_card', 1 );
		$sub->add_order_note( 'Card trial (came from the TPT download PDF). Rolls into the monthly plan after the trial.' );
		$sub->save();
	}
}, 5 );

// The /try/ page: put the card wording back for TPT PDF visitors (the page is cached, so this runs in the browser).
add_action( 'wp_footer', function () {
	if ( ! mmmd_trial_is_page() ) {
		return;
	}
	?>
<script>(function(){try{var q=location.search.toLowerCase(),c=decodeURIComponent(document.cookie).toLowerCase();if(q.indexOf('teacherowned')>-1||c.indexOf('teacherowned')>-1||(document.referrer||'').toLowerCase().indexOf('teacherowned')>-1)return;
var m=[["No card needed, so there's nothing to cancel.","If it's not for you, cancel before the trial ends and you won't pay a thing."],["No card needed. If you love it, you can keep it anytime with one click from your trial emails.","You'll add a card at checkout, but you won't be charged today. Cancel anytime from your account page."],["Keep it if you love it","Then it's monthly"],["When your 3 days are up, your trial just ends. Keep going anytime from the link in your trial emails, and cancel anytime.","After 3 days your monthly plan starts. Cancel anytime, and you keep access through the month you paid for."],["Everything for your grade opens when you keep it.","Everything for your grade opens when it ends."],["a month if you keep it","a month after your trial"]];
var w=document.createTreeWalker(document.body,NodeFilter.SHOW_TEXT),n;while(n=w.nextNode()){var t=n.nodeValue.replace(/[\u2018\u2019]/g,"'"),o=t;m.forEach(function(p){t=t.split(p[0]).join(p[1]);});if(t!==o)n.nodeValue=t;}}catch(e){}})();</script>
	<?php
}, 50 );

/* ---------------- Shared login alert ----------------
 * If one account downloads from more than 4 different places (internet connections) in 30 days, email Toluca.
 * Nothing is blocked. Phones on cell data change addresses a lot, so nearby addresses count as one place.
 */
function mmmd_ip_place( $ip ) {
	if ( false !== strpos( $ip, ':' ) ) {
		return implode( ':', array_slice( explode( ':', $ip ), 0, 4 ) );
	}
	return implode( '.', array_slice( explode( '.', $ip ), 0, 3 ) );
}

function mmmd_ip_check( $user_id ) {
	if ( ! $user_id || user_can( $user_id, 'manage_woocommerce' ) ) {
		return;
	}
	if ( (int) get_user_meta( $user_id, 'mmmd_ip_flag', true ) > time() - 30 * DAY_IN_SECONDS ) {
		return;
	}
	global $wpdb;
	$table  = mmmd_table();
	$start  = gmdate( 'Y-m-d H:i:s', strtotime( current_time( 'mysql' ) . ' -30 days' ) );
	$ips    = $wpdb->get_col( $wpdb->prepare( "SELECT DISTINCT ip FROM $table WHERE user_id = %d AND created_at >= %s AND ip <> ''", $user_id, $start ) ); // phpcs:ignore
	$places = array_unique( array_map( 'mmmd_ip_place', (array) $ips ) );
	if ( count( $places ) <= 4 ) {
		return;
	}
	update_user_meta( $user_id, 'mmmd_ip_flag', time() );
	$u    = get_userdata( $user_id );
	$who  = $u ? trim( $u->first_name . ' ' . $u->last_name ) . ' (' . $u->user_email . ')' : 'User #' . $user_id;
	wp_mail( get_option( 'admin_email' ), 'Possible shared login: ' . $who, $who . ' has downloaded subscriber files from ' . count( $places ) . " different places (internet connections) in the last 30 days. That can mean a login is being shared with other teachers.\n\nNothing was blocked. You can see their downloads here: " . admin_url( 'admin.php?page=mmmd' ) . "\n\nYou won't get another alert about this account for 30 days." );
	if ( function_exists( 'mmmd_eng_log' ) ) {
		mmmd_eng_log( 'Possible shared login: ' . $who . ' downloaded from ' . count( $places ) . ' places in 30 days' );
	}
}

/* ---------------- Same card on a second trial ----------------
 * For trials that take a card, remember the card (type, last 4, expiry) and email Toluca if another account
 * already started a trial or subscription with the same card.
 */
add_action( 'woocommerce_checkout_subscription_created', function ( $sub ) {
	if ( ! $sub->get_requires_manual_renewal() && $sub->get_time( 'trial_end' ) > time() ) {
		wp_schedule_single_event( time() + 120, 'mmmd_card_fp_check', array( $sub->get_id() ) );
	}
}, 30 );

function mmmd_card_token( $sub ) {
	foreach ( (array) $sub->get_payment_tokens() as $tid ) {
		$t = WC_Payment_Tokens::get( $tid );
		if ( $t && is_callable( array( $t, 'get_last4' ) ) ) {
			return $t;
		}
	}
	if ( $sub->get_customer_id() ) {
		$t = WC_Payment_Tokens::get_customer_default_token( $sub->get_customer_id() );
		if ( $t && is_callable( array( $t, 'get_last4' ) ) ) {
			return $t;
		}
	}
	return null;
}

add_action( 'mmmd_card_fp_check', function ( $sid ) {
	$sub = function_exists( 'wcs_get_subscription' ) ? wcs_get_subscription( $sid ) : null;
	$tok = $sub ? mmmd_card_token( $sub ) : null;
	if ( ! $tok ) {
		return;
	}
	$fp = md5( strtolower( (string) $tok->get_card_type() ) . '|' . $tok->get_last4() . '|' . $tok->get_expiry_month() . '|' . $tok->get_expiry_year() );
	$sub->update_meta_data( '_mmmd_card_fp', $fp );
	$sub->save();
	$others = wc_get_orders( array( 'type' => 'shop_subscription', 'status' => 'any', 'limit' => 50, 'meta_query' => array( array( 'key' => '_mmmd_card_fp', 'value' => $fp ) ) ) );
	foreach ( $others as $o ) {
		if ( (int) $o->get_id() === (int) $sub->get_id() || strtolower( $o->get_billing_email() ) === strtolower( $sub->get_billing_email() ) ) {
			continue;
		}
		$msg = $sub->get_billing_first_name() . ' ' . $sub->get_billing_last_name() . ' (' . $sub->get_billing_email() . ') just started a free trial (subscription #' . $sub->get_id() . ') with the same card as ' . $o->get_billing_first_name() . ' ' . $o->get_billing_last_name() . ' (' . $o->get_billing_email() . ', subscription #' . $o->get_id() . ').';
		wp_mail( get_option( 'admin_email' ), 'Same card used for another free trial', $msg . "\n\nTheir trial rolls into the paid monthly plan on its own when the 3 days are up. If you'd rather end it now, cancel it here: " . admin_url( 'post.php?post=' . $sub->get_id() . '&action=edit' ) );
		$sub->add_order_note( 'Same card as subscription #' . $o->get_id() . ' (' . $o->get_billing_email() . '). Toluca was emailed.' );
		if ( function_exists( 'mmmd_eng_log' ) ) {
			mmmd_eng_log( 'Same card trial: #' . $sub->get_id() . ' matches #' . $o->get_id() );
		}
		break;
	}
} );
