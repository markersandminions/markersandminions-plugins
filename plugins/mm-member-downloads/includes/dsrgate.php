<?php
/**
 * Daily Spiral Review free preview: ask for a first name and email before playing.
 * Logged in teachers (we already have their email) and anyone who already signed up skip it.
 * Sign ups go to Kit and into the DSR Free Week Preview sequence.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MMMD_DSR_SEQ', 2926176 ); // Kit sequence: DSR - Free Week Preview (website sign ups)

add_action( 'plugins_loaded', function () {
	$path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/' ); // phpcs:ignore
	if ( 'daily-spiral-review' !== $path ) {
		return;
	}
	ob_start( function ( $html ) {
		if ( false === strpos( $html, '"demo":true' ) || false === strpos( $html, '</body>' ) || ( function_exists( 'is_user_logged_in' ) && is_user_logged_in() ) ) {
			return $html;
		}
		try {
			$gate = mmmd_dsr_gate_html();
		} catch ( \Throwable $e ) {
			return $html;
		}
		return str_replace( '</body>', $gate . '</body>', $html );
	} );
}, 0 );

function mmmd_dsr_gate_html() {
	$api  = wp_json_encode( home_url( '/wp-json/mm/v1/dsr-lead' ) );
	$html = "<div id=\"mmgate\" style=\"position:fixed;inset:0;z-index:99999;background:rgba(34,48,47,.72);display:flex;align-items:center;justify-content:center;padding:16px;font-family:Outfit,system-ui,sans-serif\">\n\t<form id=\"mmgateF\" style=\"background:#fff;border-radius:20px;max-width:440px;width:100%;padding:28px 24px;box-shadow:0 20px 50px rgba(0,0,0,.25);text-align:center\">\n\t\t<div style=\"font-size:34px;line-height:1\">🌀</div>\n\t\t<h2 style=\"margin:10px 0 6px;font-size:24px;color:#22302f\">Play a free week of Daily Spiral Review</h2>\n\t\t<p style=\"margin:0 0 16px;color:#5f6e6e;font-size:15px\">Five quick review questions a day, projected for your whole class. Pop in your email and you can start playing Unit 1 Week 1 with your class right now.</p>\n\t\t<input name=\"first\" required placeholder=\"First name\" style=\"width:100%;padding:12px 14px;border:1px solid #d6e2e2;border-radius:10px;font-size:16px;margin:0 0 10px;box-sizing:border-box\">\n\t\t<input name=\"email\" type=\"email\" required placeholder=\"School or personal email\" style=\"width:100%;padding:12px 14px;border:1px solid #d6e2e2;border-radius:10px;font-size:16px;margin:0 0 10px;box-sizing:border-box\">\n\t\t<select name=\"grade\" required style=\"width:100%;padding:12px 14px;border:1px solid #d6e2e2;border-radius:10px;font-size:16px;margin:0 0 14px;box-sizing:border-box;background:#fff\"><option value=\"\">What grade do you teach?</option><option>1</option><option>2</option><option>3</option><option>4</option><option>5</option><option value=\"other\">Other</option></select>\n\t\t<input name=\"website\" tabindex=\"-1\" autocomplete=\"off\" aria-hidden=\"true\" style=\"position:absolute;left:-9999px;width:1px;height:1px\">\n\t\t<button type=\"submit\" style=\"width:100%;background:#ED758A;color:#fff;border:0;border-radius:999px;padding:14px;font-size:17px;font-weight:700;cursor:pointer\">Start playing</button>\n\t\t<p id=\"mmgateMsg\" style=\"margin:10px 0 0;color:#c0392b;font-size:14px\"></p>\n\t\t<p style=\"margin:12px 0 0;color:#8a9696;font-size:12px\">I'll send you a few emails about Daily Spiral Review. Unsubscribe anytime.</p>\n\t</form>\n</div>\n<script>(function(){if(document.cookie.indexOf('mm_dsr_ok=1')>-1){document.getElementById('mmgate').remove();return}var f=document.getElementById('mmgateF');f.addEventListener('submit',function(e){e.preventDefault();var b=f.querySelector('button');b.disabled=true;b.textContent='One sec...';var q=new URLSearchParams(location.search);fetch(__API__,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({website:f.website.value,first:f.first.value,email:f.email.value,grade:f.grade.value,src:q.get('utm_source')||''})}).then(function(r){return r.json()}).then(function(d){if(d&&d.ok){document.cookie='mm_dsr_ok=1;path=/;max-age=31536000;samesite=lax';var g=f.grade.value;if(/^[1-5]\$/.test(g)&&!q.get('grade')&&g!=='3'){location.href=location.pathname+'?grade='+g;return}document.getElementById('mmgate').remove()}else{throw 0}}).catch(function(){b.disabled=false;b.textContent='Start playing';document.getElementById('mmgateMsg').textContent='Hmm, that did not go through. Check your email and try again.'})})})();</script>\n";
	return str_replace( '__API__', $api, $html );
}

add_action( 'rest_api_init', function () {
	register_rest_route( 'mm/v1', '/dsr-lead', array(
		'methods'             => 'POST',
		'permission_callback' => '__return_true',
		'callback'            => function ( $req ) {
			$email = sanitize_email( (string) $req->get_param( 'email' ) );
			$first = sanitize_text_field( (string) $req->get_param( 'first' ) );
			$grade = sanitize_text_field( (string) $req->get_param( 'grade' ) );
			$src   = sanitize_key( (string) $req->get_param( 'src' ) );
			// Security (Nov 2026): only accept sign ups sent from this site's own page, and quietly drop bots that fill the hidden field.
				$from = (string) ( $req->get_header( 'origin' ) ? $req->get_header( 'origin' ) : $req->get_header( 'referer' ) );
				if ( ! $from || wp_parse_url( $from, PHP_URL_HOST ) !== wp_parse_url( home_url(), PHP_URL_HOST ) ) {
					return new WP_Error( 'bad', 'bad origin', array( 'status' => 403 ) );
				}
				if ( '' !== trim( (string) $req->get_param( 'website' ) ) ) {
					return rest_ensure_response( array( 'ok' => true ) );
				}
				$dk = 'mm_dsr_day_' . gmdate( 'Ymd' );
				if ( (int) get_transient( $dk ) >= 400 ) {
					return new WP_Error( 'slow', 'too many', array( 'status' => 429 ) );
				}
				set_transient( $dk, (int) get_transient( $dk ) + 1, DAY_IN_SECONDS );
				if ( ! is_email( $email ) ) {
				return new WP_Error( 'bad', 'bad email', array( 'status' => 400 ) );
			}
			$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : ''; // phpcs:ignore
			$rk  = 'mm_dsr_rl_' . md5( $ip );
			$hit = (int) get_transient( $rk );
			if ( $hit > 8 ) {
				return new WP_Error( 'slow', 'too many', array( 'status' => 429 ) );
			}
			set_transient( $rk, $hit + 1, HOUR_IN_SECONDS );
			if ( function_exists( 'mm_wl_kit' ) ) {
				mm_wl_kit( 'POST', 'subscribers', array( 'email_address' => $email, 'first_name' => $first ) );
				mm_wl_kit( 'POST', 'sequences/' . MMMD_DSR_SEQ . '/subscribers', array( 'email_address' => $email ) );
			}
			$log = get_option( 'mm_dsr_leads', array() );
			$log = is_array( $log ) ? $log : array();
			array_unshift( $log, array( gmdate( 'Y-m-d H:i' ), $first, $email, $grade, $src ) );
			update_option( 'mm_dsr_leads', array_slice( $log, 0, 500 ), false );
			$res = rest_ensure_response( array( 'ok' => true ) );
			$res->header( 'Cache-Control', 'no-store' );
			return $res;
		},
	) );
} );
