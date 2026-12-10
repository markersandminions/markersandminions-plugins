<?php
/**
 * Freebie tripwires. Each 5 Days of Freebies email links to a freebie page on the site ([mm_freebie line="crc"]).
 * The page has the download button plus a personal offer: 50% off any one resource from that same product line,
 * good for 48 hours from the first time they open the page. Each person gets their own one time code.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mmmd_tw_lines() {
	return array(
		'ww'     => array( 'name' => 'Word Work Pamphlets', 'deal' => 'any one full year Word Work Pamphlets pack (Units 1 to 10, any grade)', 'ids' => array( 1083, 1508, 1320, 1322, 1510 ), 'cat' => 74, 'file' => 'https://drive.google.com/drive/folders/1bQOMcz4U5O87YLdYS-yH7LQRCg83Ycf3?usp=drive_link', 'shop' => '/shop/?_benchmark_advance=benchmark-word-work-pamphlets' ),
		'crc'    => array( 'name' => 'Close Reading Companions', 'deal' => 'any one Close Reading Companion (a single unit, or the whole year bundle)', 'cat' => 103, 'file' => 'https://drive.google.com/drive/folders/1waMP3IRianUCmx3MKvRx4lJdbJrz-o93?usp=sharing', 'shop' => '/shop/?_benchmark_advance=benchmark-close-reading-companions' ),
		'pfm'    => array( 'name' => 'Planned For Me', 'deal' => 'any one full year Planned For Me pack (Units 1 to 10, any grade)', 'ids' => array( 12032, 10293, 9233, 8715, 10575, 10239, 37308 ), 'cat' => 192, 'file' => 'https://drive.google.com/drive/folders/1JXB17Cl4oLYUxTiX5iuxCayU7akUwP1C?usp=sharing', 'shop' => '/shop/?_benchmark_advance=benchmark-planned-for-me' ),
		'slides' => array( 'name' => 'Teaching Slides', 'deal' => 'any one Teaching Slides set (a single unit, or the whole year bundle)', 'cat' => 2845, 'file' => 'https://docs.google.com/document/d/1qZcJqJ4OGjDhHp9NZeG5pPKUbuDL40LSU7Y2mnSkuUk/edit?usp=sharing', 'shop' => '/shop/?_benchmark_advance=benchmark-teaching-slides' ),
		'wb'     => array( 'name' => 'Writing Booklets', 'deal' => 'any one full year Writing Booklets pack (Units 1 to 10, any grade)', 'ids' => array( 11081, 1308, 1312, 1315, 1325, 1327, 2122, 1819, 40590, 40592, 40594, 40596 ), 'cat' => 73, 'file' => 'https://drive.google.com/drive/folders/19fLbaj6VozQTLonGocdI0N5iyHwL5hEm?usp=drive_link', 'shop' => '/shop/?_benchmark_advance=benchmark-writing-booklets' ),
	);
}

add_action( 'template_redirect', function () {
	// Remember a code from the "shop with your discount" button and apply it as soon as they add something.
	if ( ! empty( $_GET['mm_tw'] ) && function_exists( 'WC' ) && WC()->session ) { // phpcs:ignore
		if ( ! WC()->session->has_session() ) {
			WC()->session->set_customer_session_cookie( true );
		}
		WC()->session->set( 'mm_tw_code', sanitize_text_field( wp_unslash( $_GET['mm_tw'] ) ) ); // phpcs:ignore
	}
}, 5 );

function mmmd_tw_apply_saved() {
	if ( ! function_exists( 'WC' ) || ! WC()->session || ! WC()->cart || WC()->cart->is_empty() ) {
		return;
	}
	$code = (string) WC()->session->get( 'mm_tw_code' );
	if ( $code && ! WC()->cart->has_discount( $code ) ) {
		$c = new WC_Coupon( $code );
		if ( $c->get_id() && $c->get_date_expires() && $c->get_date_expires()->getTimestamp() > time() ) {
			WC()->cart->apply_coupon( $code );
		}
		WC()->session->set( 'mm_tw_code', null );
	}
}
add_action( 'woocommerce_add_to_cart', function () {
	add_action( 'shutdown', 'mmmd_tw_apply_saved', 1 );
	mmmd_tw_apply_saved();
}, 30 );
add_action( 'woocommerce_before_cart', 'mmmd_tw_apply_saved' );
add_action( 'woocommerce_before_checkout_form', 'mmmd_tw_apply_saved', 1 );
add_action( 'woocommerce_store_api_cart_update_customer_from_request', 'mmmd_tw_apply_saved' );

/** This visitor's coupon for a line, made on their first visit. Returns WC_Coupon or null. */
function mmmd_tw_coupon( $line, $who ) {
	$L   = mmmd_tw_lines()[ $line ];
	$opt = 'mm_tw_' . md5( $who . '|' . $line );
	$cid = (int) get_option( $opt );
	if ( $cid && 'shop_coupon' === get_post_type( $cid ) ) {
		return new WC_Coupon( $cid );
	}
	$code = 'HALF' . strtoupper( substr( $line, 0, 3 ) ) . strtoupper( wp_generate_password( 5, false ) );
	$c    = new WC_Coupon();
	$c->set_code( $code );
	$c->set_discount_type( 'percent' );
	$c->set_amount( 50 );
	if ( ! empty( $L['ids'] ) ) {
		$c->set_product_ids( array_map( 'intval', $L['ids'] ) );
	} else {
		$c->set_product_categories( array( (int) $L['cat'] ) );
	}
	$c->set_limit_usage_to_x_items( 1 );
	$c->set_usage_limit( 1 );
	$c->set_individual_use( true );
	$c->set_date_expires( time() + 48 * HOUR_IN_SECONDS );
	$c->set_description( 'Freebie tripwire (' . $L['name'] . '), 48 hours, one item' );
	$c->update_meta_data( '_mm_tw_line', $line );
	$c->save();
	update_option( $opt, $c->get_id(), false );
	return $c;
}

/* The personal offer comes from this endpoint so the freebie page itself can stay cached. */
add_action( 'rest_api_init', function () {
	register_rest_route( 'mm/v1', '/tw', array(
		'methods'             => 'GET',
		'permission_callback' => '__return_true',
		'callback'            => function ( $req ) {
			$lines = mmmd_tw_lines();
			$line  = (string) $req->get_param( 'line' );
			if ( empty( $lines[ $line ] ) ) {
				return new WP_Error( 'bad', 'bad line', array( 'status' => 400 ) );
			}
			$s   = preg_replace( '/[^0-9]/', '', (string) $req->get_param( 'k' ) );
			$uid = get_current_user_id();
			// Security (Nov 2026): a code only goes to a real Kit email link (?k=subscriber id) or a logged in account.
			// The old browser cookie fallback let anyone mint unlimited 50% codes just by clearing cookies.
			if ( strlen( $s ) < 5 && ! $uid ) {
				$res = rest_ensure_response( array( 'live' => false ) );
				$res->header( 'Cache-Control', 'no-store' );
				return $res;
			}
			$who = $uid ? 'u' . $uid : 'k' . $s;
			if ( ! (int) get_option( 'mm_tw_' . md5( $who . '|' . $line ) ) ) {
				// Brand new code: limit how many one visitor address and the whole site can make per day.
				$ip   = md5( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'x' ); // phpcs:ignore
				$ipk  = 'mm_tw_ip_' . $ip;
				$dayk = 'mm_tw_day_' . gmdate( 'Ymd' );
				if ( (int) get_transient( $ipk ) >= 3 || (int) get_transient( $dayk ) >= 300 ) {
					$res = rest_ensure_response( array( 'live' => false ) );
					$res->header( 'Cache-Control', 'no-store' );
					return $res;
				}
				set_transient( $ipk, (int) get_transient( $ipk ) + 1, DAY_IN_SECONDS );
				set_transient( $dayk, (int) get_transient( $dayk ) + 1, DAY_IN_SECONDS );
			}
			$c = mmmd_tw_coupon( $line, $who );
			$exp = $c->get_date_expires() ? $c->get_date_expires()->getTimestamp() : 0;
			$res = rest_ensure_response( array(
				'live' => $exp > time() && $c->get_usage_count() < 1,
				'code' => $c->get_code(),
				'end'  => $exp,
				'shop' => add_query_arg( 'mm_tw', $c->get_code(), ( function_exists( 'mmmd_tw_shop_url' ) ? mmmd_tw_shop_url( $line, (string) $req->get_param( 'grade' ) ) : home_url( $lines[ $line ]['shop'] ) ) ),
			) );
			$res->header( 'Cache-Control', 'no-store' );
			return $res;
		},
	) );
} );

add_shortcode( 'mm_freebie', function ( $atts ) {
	$a     = shortcode_atts( array( 'line' => 'crc', 'pick' => '' ), $atts );
	$lines = mmmd_tw_lines();
	if ( empty( $lines[ $a['line'] ] ) ) {
		return '';
	}
	$L    = $lines[ $a['line'] ];
	$shop = home_url( $L['shop'] );
	$api  = rest_url( 'mm/v1/tw' );
	ob_start();
	?>
	<div class="mmfb" style="max-width:720px;margin:0 auto">
		<?php if ( function_exists( 'mmmd_fb_active' ) && mmmd_fb_active( $a['line'], 'yes' === $a['pick'] ) ) : ?>
		<div style="padding:24px 0 8px"><?php echo mmmd_fb_picker_html( $a['line'] ); // phpcs:ignore ?></div>
		<?php else : ?>
		<div style="text-align:center;padding:24px 16px">
			<p style="font-size:18px;margin:0 0 14px">Here's your <?php echo esc_html( $L['name'] ); ?> freebie!</p>
			<a href="<?php echo esc_url( $L['file'] ); ?>" target="_blank" rel="noopener" style="display:inline-block;background:#397E83;color:#fff;font-weight:700;padding:14px 26px;border-radius:999px;text-decoration:none">Download my freebie</a>
		</div>
		<?php endif; ?>
		<div class="mmfb-offer" style="display:none;background:#FFF8E1;border:2px dashed #ED758A;border-radius:18px;padding:22px 20px;margin:10px 0 30px;text-align:center">
			<p style="font-size:20px;font-weight:800;margin:0 0 6px;color:#22302f">Want the rest? Take 50% off.</p>
			<p style="margin:0 0 14px;color:#3a4747">As a thank you for grabbing the freebie, you can get <?php echo esc_html( $L['deal'] ); ?> for half off. This offer is just for you and it's gone in:</p>
			<div class="mmfb-clock" style="font-size:30px;font-weight:800;letter-spacing:1px;color:#ED758A;margin:0 0 14px">48:00:00</div>
			<p style="margin:0 0 14px">Your code: <strong class="mmfb-code" style="font-size:18px;background:#fff;border:1px solid #f1dfbd;border-radius:8px;padding:4px 10px"></strong></p>
			<a class="mmfb-shop" href="<?php echo esc_url( $shop ); ?>" style="display:inline-block;background:#ED758A;color:#fff;font-weight:700;padding:14px 26px;border-radius:999px;text-decoration:none">Shop <?php echo esc_html( $L['name'] ); ?> at 50% off</a>
			<p style="font-size:13px;color:#5f6e6e;margin:12px 0 0">Your code is added at checkout automatically. Good for one item, one time.</p>
		</div>
		<div class="mmfb-plain" style="text-align:center;margin:10px 0 30px">
			<p>Want these for the whole year? <a href="<?php echo esc_url( $shop ); ?>">See all the <?php echo esc_html( $L['name'] ); ?></a>.</p>
		</div>
	</div>
	<script>(function(){var q=new URLSearchParams(location.search);fetch(<?php echo wp_json_encode( $api ); ?>+'?line=<?php echo esc_js( $a['line'] ); ?>&k='+encodeURIComponent(q.get('k')||'')+'&grade='+encodeURIComponent((function(){try{return (JSON.parse(localStorage.getItem('mmfp')||'{}').grade)||''}catch(e){return ''}})()),{credentials:'same-origin'}).then(function(r){return r.json()}).then(function(d){if(!d||!d.live)return;var b=document.querySelector('.mmfb-offer');b.querySelector('.mmfb-code').textContent=d.code;b.querySelector('.mmfb-shop').href=d.shop;b.style.display='block';document.querySelector('.mmfb-plain').style.display='none';var e=b.querySelector('.mmfb-clock'),end=d.end*1000;function t(){var s=Math.max(0,Math.floor((end-Date.now())/1000));var h=Math.floor(s/3600),m=Math.floor(s%3600/60),x=s%60;e.textContent=(h<10?'0':'')+h+':'+(m<10?'0':'')+m+':'+(x<10?'0':'')+x;if(s<=0){e.textContent='This offer has ended';clearInterval(i)}}t();var i=setInterval(t,1000)}).catch(function(){})})();</script>
	<?php
	return ob_get_clean();
} );
