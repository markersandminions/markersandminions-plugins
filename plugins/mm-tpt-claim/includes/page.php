<?php
/**
 * The claim page: [mm_tpt_claim]
 * Works logged out: first name, last name and email make (or find) the teacher's free account.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mmtc_grades() {
	return array( 'k' => 'Kindergarten', '1' => '1st grade', '2' => '2nd grade', '3' => '3rd grade', '4' => '4th grade', '5' => '5th grade', '6' => '6th grade', 'other' => 'Other / not in a classroom' );
}

function mmtc_post( $k ) {
	return isset( $_POST[ $k ] ) ? sanitize_text_field( wp_unslash( $_POST[ $k ] ) ) : ''; // phpcs:ignore
}

/* Form posts */
add_action( 'template_redirect', function () {
	if ( 'POST' !== ( isset( $_SERVER['REQUEST_METHOD'] ) ? $_SERVER['REQUEST_METHOD'] : '' ) || empty( $_POST['mmtc_go'] ) ) { // phpcs:ignore
		return;
	}
	if ( ! isset( $_POST['_mmtc'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['_mmtc'] ) ), 'mmtc_claim' ) ) {
		return;
	}
	$go  = mmtc_post( 'mmtc_go' );
	$uid = get_current_user_id();

	/* Pick a different gift unit (once) or a grade for the gift */
	if ( 'gift' === $go && $uid ) {
		$g = (int) mmtc_post( 'gift_grade' );
		$u = (int) mmtc_post( 'gift_unit' );
		$d = mmtc_gift( $uid );
		if ( $g >= 1 && $g <= 5 && $u >= 1 && $u <= 10 && ( ! $d || ! get_user_meta( $uid, '_mmtc_dsr_switched', true ) ) && ( $d || get_user_meta( $uid, '_mmtc_dsr_due', true ) ) ) {
			if ( $d ) {
				update_user_meta( $uid, '_mmtc_dsr_switched', 1 );
			}
			update_user_meta( $uid, '_mmtc_dsr', array( 'grade' => $g, 'unit' => $u, 'at' => time() ) );
			delete_user_meta( $uid, '_mmtc_dsr_due' );
		}
		wp_safe_redirect( mmtc_page_url() );
		exit;
	}

	$first = mmtc_post( 'mmtc_first' );
	$last  = mmtc_post( 'mmtc_last' );
	$email = sanitize_email( mmtc_post( 'mmtc_email' ) );
	$ba    = mmtc_post( 'mmtc_ba' );
	$grade = mmtc_post( 'mmtc_grade' );
	$free  = ! empty( $_POST['mmtc_freebies'] ); // phpcs:ignore
	$raw   = sanitize_textarea_field( wp_unslash( isset( $_POST['mmtc_orders'] ) ? $_POST['mmtc_orders'] : '' ) ); // phpcs:ignore
	preg_match_all( '/\d{6,12}/', $raw, $m );
	$oids = array_slice( array_unique( array_map( 'intval', $m[0] ) ), 0, 25 );
	$res  = array( 'rows' => array(), 'new' => array(), 'form' => compact( 'first', 'last', 'email', 'ba', 'grade', 'free', 'raw' ) );
	$key  = 'mmtc_res_' . ( $uid ? $uid : md5( isset( $_COOKIE['mmtc_k'] ) ? sanitize_key( $_COOKIE['mmtc_k'] ) : '' ) ); // phpcs:ignore

	if ( $uid ) {
		$email = wp_get_current_user()->user_email;
	}
	if ( '' === trim( $first ) || '' === mmtc_norm( $last ) || ! is_email( $email ) || ! in_array( $ba, array( 'yes', 'no' ), true ) || ! isset( mmtc_grades()[ $grade ] ) || ! $oids ) {
		$res['error'] = 'Please fill in every box (and at least one TPT order number).';
	} elseif ( '' !== mmtc_post( 'website' ) ) {
		$res['error'] = 'Something went wrong. Please try again.'; // Bots fill the hidden box.
	} else {
		// Slow down guessing: 30 order numbers per hour per teacher and per internet connection.
		$ip   = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : ''; // phpcs:ignore
		$ki   = 'mmtc_rl_i' . md5( $ip );
		$ke   = 'mmtc_rl_e' . md5( strtolower( $email ) );
		$used = max( (int) get_transient( $ki ), (int) get_transient( $ke ) );
		if ( $used + count( $oids ) > 30 ) {
			$res['error'] = 'That\'s a lot of tries in a short time, so this is paused for an hour. If something isn\'t matching, reply to any of my emails and I\'ll sort it out for you.';
		} else {
			set_transient( $ki, (int) get_transient( $ki ) + count( $oids ), HOUR_IN_SECONDS );
			set_transient( $ke, (int) get_transient( $ke ) + count( $oids ), HOUR_IN_SECONDS );
			$res['other_account'] = false;
			$real                 = array_filter( $oids, function ( $o ) {
				return '' === mmtc_number_kind( $o ) || mmtc_sales_for_order( $o );
			} );
			if ( ! $real ) {
				// Only TPT product numbers: nothing is saved, no account is made, and the answers stay in the form to fix.
				$res['error'] = mmtc_t( count( $oids ) > 1 ? 'pn_title_many' : 'pn_title' ) . ' (' . implode( ', ', $oids ) . '). ' . mmtc_t( 'pn_text' );
			} elseif ( ! $uid ) {
				$existing = get_user_by( 'email', $email );
				if ( $existing ) {
					$uid                  = $existing->ID; // Added to her existing account; she logs in to see them.
					$res['other_account'] = true;
				} else {
					$uid = wc_create_new_customer( $email, '', '', array( 'first_name' => $first, 'last_name' => $last ) );
					if ( is_wp_error( $uid ) ) {
						$res['error'] = $uid->get_error_message();
						$uid          = 0;
					} else {
						wc_set_customer_auth_cookie( $uid );
					}
				}
			}
			if ( $uid && $real ) {
				foreach ( array( 'first_name' => $first, 'last_name' => $last, 'billing_first_name' => $first, 'billing_last_name' => $last ) as $mk => $mv ) {
					if ( ! get_user_meta( $uid, $mk, true ) ) {
						update_user_meta( $uid, $mk, $mv );
					}
				}
				update_user_meta( $uid, 'mmtc_ba', 'yes' === $ba ? '1' : '0' );
				update_user_meta( $uid, 'mmtc_grade_raw', $grade );
				update_user_meta( $uid, 'mmtc_grade', ctype_digit( $grade ) ? (int) $grade : 0 );
				foreach ( $oids as $oid ) {
					list( $code, $pids ) = mmtc_check_order( $uid, $oid, $last );
					$res['rows'][]       = array( $oid, $code );
					$res['new']          = array_merge( $res['new'], $pids );
				}
				mmtc_kit_queue( $uid, $free );
				if ( $res['other_account'] ) {
					$key = 'mmtc_res_' . md5( isset( $_COOKIE['mmtc_k'] ) ? sanitize_key( $_COOKIE['mmtc_k'] ) : '' ); // phpcs:ignore
				} else {
					$key = 'mmtc_res_' . $uid;
				}
				$res['gift_uid'] = $uid;
				unset( $res['form'] );
			}
		}
	}
	set_transient( $key, $res, 10 * MINUTE_IN_SECONDS );
	wp_safe_redirect( add_query_arg( 'done', wp_generate_password( 8, false ), mmtc_page_url() ) ); // A fresh address each time, so a cached copy of the page is never shown.
	exit;
} );

add_shortcode( 'mm_tpt_claim', function () {
	$uid = get_current_user_id();
	$ck  = isset( $_COOKIE['mmtc_k'] ) ? sanitize_key( $_COOKIE['mmtc_k'] ) : ''; // phpcs:ignore
	$res = null;
	if ( ! empty( $_GET['done'] ) ) { // phpcs:ignore
		foreach ( array_filter( array( $uid ? 'mmtc_res_' . $uid : '', 'mmtc_res_' . md5( $ck ) ) ) as $k ) {
			$r = get_transient( $k );
			if ( $r ) {
				$res = $r;
				delete_transient( $k );
				break;
			}
		}
	}
	$f   = ( $res && ! empty( $res['form'] ) ) ? $res['form'] : array();
	$u   = $uid ? wp_get_current_user() : null;
	$val = function ( $k, $fallback = '' ) use ( $f ) {
		return esc_attr( isset( $f[ $k ] ) ? $f[ $k ] : $fallback );
	};
	$in  = 'width:100%;box-sizing:border-box;padding:13px 16px;font-size:17px;font-family:inherit;background:#fff;color:#1f2a2a';
	ob_start();
	?>
	<style>
	.mmtc-wrap{max-width:1160px;margin:0 auto;padding:28px 20px 72px;font-family:Outfit,system-ui,sans-serif;color:#1f2a2a}
	.mmtc-hero{position:relative;overflow:hidden;border-radius:28px;background:linear-gradient(135deg,#E4F5F5 0%,#F6FBFA 55%,#FDEBEF 100%);padding:56px 48px 64px;margin-bottom:28px}
	.mmtc-eyebrow{font-size:13.5px;font-weight:600;letter-spacing:.08em;text-transform:uppercase;color:#397E83;margin:0 0 14px}
	.mmtc-hero h1{font-size:clamp(36px,5vw,58px);line-height:1.08;font-weight:700;letter-spacing:-.01em;margin:0 0 18px;color:#1f2a2a;max-width:760px}
	.mmtc-hl{color:#397E83;background:linear-gradient(transparent 64%,rgba(251,234,129,.9) 64%,rgba(251,234,129,.9) 92%,transparent 92%)}
	.mmtc-hero p{font-size:19px;line-height:1.6;color:#3d4d4c;max-width:620px;margin:0}
	.mmtc-rainbow{position:absolute;left:0;right:0;bottom:0;height:10px;display:flex}.mmtc-rainbow span{flex:1}
	.mmtc-steps{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px;margin-bottom:36px}
	.mmtc-step{background:#fff;border:1px solid #e3ecec;border-radius:22px;padding:24px}
	.mmtc-num{width:42px;height:42px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:19px;margin-bottom:14px}
	.mmtc-step h3{margin:0 0 6px;font-size:20px;font-weight:700;color:#1f2a2a}.mmtc-step p{margin:0;font-size:16px;line-height:1.55;color:#5a6968}
	.mmtc{display:flex;flex-wrap:wrap;gap:32px;align-items:flex-start}.mmtc .main{flex:999 1 520px;min-width:0}.mmtc .side{flex:1 1 320px;min-width:0;display:flex;flex-direction:column;gap:20px}
	.mmtc p{font-size:16px;line-height:1.55}.mmtc .card{background:#fff;border:1px solid #e3ecec;border-radius:22px;padding:28px;box-shadow:0 10px 30px rgba(31,42,42,.05)}
	.mmtc h2.f{margin:0 0 4px;font-size:26px;font-weight:700;color:#1f2a2a}
	.mmtc label.l{display:block;font-weight:600;font-size:16px;margin:16px 0 6px}.mmtc .note{font-size:14px;color:#5a6968;margin:6px 0 0}
	.mmtc input:not([type=radio]):not([type=checkbox]),.mmtc select,.mmtc textarea{border-radius:14px!important;border:1px solid #d3e3e2!important}
	.mmtc input:focus,.mmtc select:focus,.mmtc textarea:focus{outline:2px solid #9ED9C8;border-color:#397E83!important}
	.mmtc .btn{display:inline-block;background:#ED758A;color:#fff!important;border:0;border-radius:999px;padding:15px 32px;font-size:18px;font-weight:600;cursor:pointer;text-decoration:none;margin-top:20px;font-family:inherit}.mmtc .btn:hover{background:#e25f77}
	.mmtc .btn.dark{background:#397E83}.mmtc .ok{color:#2a6b4f;font-weight:600}.mmtc .no{color:#b0413e;font-weight:600}.mmtc .wait{color:#8a5a00;font-weight:600}
	.mmtc .gift{background:linear-gradient(135deg,#FFF8E1,#FDEBEF);border-color:#f3dfb0}
	.mmtc .pill{display:inline-flex;align-items:center;gap:10px;padding:12px 18px;border:1px solid #d3e3e2;border-radius:999px;font-size:17px;cursor:pointer;margin:0 10px 8px 0;background:#fff}
	.mmtc .pill:has(input:checked){border-color:#397E83;background:#E4F5F5;font-weight:600}
	.mmtc .optin{display:flex;gap:12px;align-items:flex-start;margin-top:18px;padding:16px 18px;background:#F2F9F8;border-radius:16px;font-size:16px;line-height:1.5;cursor:pointer}
	.mmtc .tag{display:inline-block;font-size:12.5px;font-weight:600;letter-spacing:.08em;text-transform:uppercase;color:#b2566a;margin:0 0 6px}
	@media(max-width:760px){.mmtc-hero{padding:36px 24px 46px}.mmtc-steps{grid-template-columns:1fr}}
	</style>
	<script>if(document.cookie.indexOf('mmtc_k=')<0){document.cookie='mmtc_k='+Math.random().toString(36).slice(2)+';path=/;max-age=3600;samesite=lax'}</script>
	<div class="mmtc-wrap">
	<section class="mmtc-hero">
		<p class="mmtc-eyebrow"><?php echo esc_html( mmtc_t( 'eyebrow' ) ); ?></p>
		<h1><?php echo esc_html( mmtc_t( 'h1' ) ); ?> <span class="mmtc-hl"><?php echo esc_html( mmtc_t( 'h1_hl' ) ); ?></span></h1>
		<p><?php echo esc_html( mmtc_t( 'intro' ) ); ?></p>
		<div class="mmtc-rainbow" aria-hidden="true"><span style="background:#ED758A"></span><span style="background:#F6A77B"></span><span style="background:#F7D774"></span><span style="background:#9ED9C8"></span><span style="background:#6FB9C2"></span><span style="background:#397E83"></span><span style="background:#8FB2E0"></span></div>
	</section>
	<div class="mmtc-steps">
		<div class="mmtc-step"><div class="mmtc-num" style="background:#FDEBEF;color:#c4475d">1</div><h3><?php echo esc_html( mmtc_t( 's1_title' ) ); ?></h3><p><?php echo esc_html( mmtc_t( 's1_text' ) ); ?></p></div>
		<div class="mmtc-step"><div class="mmtc-num" style="background:#E4F5F5;color:#397E83">2</div><h3><?php echo esc_html( mmtc_t( 's2_title' ) ); ?></h3><p><?php echo esc_html( mmtc_t( 's2_text' ) ); ?></p></div>
		<div class="mmtc-step"><div class="mmtc-num" style="background:#FFF4CC;color:#8a6a00">3</div><h3><?php echo esc_html( mmtc_t( 's3_title' ) ); ?></h3><p><?php echo esc_html( mmtc_t( 's3_text' ) ); ?></p></div>
	</div>
	<div class="mmtc"><div class="main">
	<?php
	if ( $res ) {
		echo '<div class="card" style="margin-bottom:22px">';
		if ( ! empty( $res['error'] ) ) {
			echo '<p class="no" style="margin:0">' . esc_html( $res['error'] ) . '</p>';
		}
		$msgs = array(
			'granted'       => array( 'ok', 'Added to your account.' ),
			'nothing_new'   => array( 'ok', 'Matched! You already had everything from this order.' ),
			'already_yours' => array( 'ok', 'Already in your account.' ),
			'pending'       => array( 'wait', 'I don\'t have this order in my records yet. I\'ve saved it, and you\'ll get an email as soon as it\'s added (double check the number too, just in case).' ),
			'unmapped'      => array( 'wait', 'Found it! This one needs me to set it up on the website first. You\'ll get an email as soon as it\'s in your account.' ),
			'product'       => array( 'no', mmtc_t( 'pn_after' ) ),
			'name'          => array( 'no', 'That last name doesn\'t match the name on this order. Use the last name on the TPT account you bought with.' ),
			'taken'         => array( 'no', 'This order is already connected to a different account. If that wasn\'t you, reply to any of my emails and I\'ll help.' ),
		);
		foreach ( $res['rows'] as $r ) {
			$m = isset( $msgs[ $r[1] ] ) ? $msgs[ $r[1] ] : array( 'no', 'Something went wrong with this one.' );
			echo '<p style="margin:0 0 8px"><strong>' . ( 'product' === $r[1] ? 'Number ' : 'Order ' ) . esc_html( $r[0] ) . ':</strong> <span class="' . esc_attr( $m[0] ) . '">' . esc_html( $m[1] ) . '</span></p>';
		}
		if ( $res['new'] ) {
			echo '<p style="margin:16px 0 8px;font-weight:700;font-size:18px">Now in your account:</p><ul style="margin:0;padding-left:20px">';
			foreach ( array_unique( $res['new'] ) as $pid ) {
				$p = wc_get_product( $pid );
				if ( $p ) {
					echo '<li style="margin:4px 0">' . esc_html( $p->get_name() ) . '</li>';
				}
			}
			echo '</ul>';
		}
		if ( ! empty( $res['other_account'] ) ) {
			echo '<p style="margin:16px 0 0">You already have an account with that email, so everything went there. <a href="' . esc_url( wc_get_page_permalink( 'myaccount' ) ) . '">Log in</a> to download (or <a href="' . esc_url( wp_lostpassword_url() ) . '">set a new password</a> if you forgot it).</p>';
		} elseif ( $res['new'] || $uid ) {
			echo '<a class="btn dark" href="' . esc_url( wc_get_account_endpoint_url( 'downloads' ) ) . '">Go to My Downloads</a>';
		}
		echo '</div>';
	}
	$gift = $uid ? mmtc_gift( $uid ) : null;
	if ( $uid && ( $gift || get_user_meta( $uid, '_mmtc_dsr_due', true ) ) ) {
		$can_switch = ! $gift || ! get_user_meta( $uid, '_mmtc_dsr_switched', true );
		echo '<div class="card gift" style="margin-bottom:22px"><p class="tag">' . esc_html( mmtc_t( 'gift_tag' ) ) . '</p>';
		if ( $gift ) {
			echo '<h2 style="margin:0 0 8px;font-size:24px;font-weight:700">Daily Spiral Review, Grade ' . (int) $gift['grade'] . ', Unit ' . (int) $gift['unit'] . ' is in your account</h2>';
			echo '<p style="margin:0 0 12px;color:#4a3a1c">' . esc_html( mmtc_t( 'gift_after' ) ) . '</p>';
			echo '<a class="btn" style="margin-top:0" href="' . esc_url( home_url( '/daily-spiral-review/?grade=' . (int) $gift['grade'] ) ) . '">Play Day 1</a>';
		} else {
			echo '<h2 style="margin:0 0 8px;font-size:24px;font-weight:700">Pick your free Daily Spiral Review unit</h2><p style="margin:0 0 4px;color:#4a3a1c">Choose a grade and unit and it goes straight into your account, yours to keep.</p>';
		}
		if ( $can_switch ) {
			echo '<form method="post" action="' . esc_url( mmtc_page_url() ) . '" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;margin-top:14px">';
			wp_nonce_field( 'mmtc_claim', '_mmtc' );
			echo '<input type="hidden" name="mmtc_go" value="gift"><select name="gift_grade" style="padding:10px;border-radius:10px;border:1px solid #e0c78f">';
			for ( $g = 1; $g <= 5; $g++ ) {
				echo '<option value="' . (int) $g . '"' . selected( $gift ? (int) $gift['grade'] : 3, $g, false ) . '>Grade ' . (int) $g . '</option>';
			}
			echo '</select><select name="gift_unit" style="padding:10px;border-radius:10px;border:1px solid #e0c78f">';
			for ( $n = 1; $n <= 10; $n++ ) {
				echo '<option value="' . (int) $n . '"' . selected( $gift ? (int) $gift['unit'] : mmtc_current_unit(), $n, false ) . '>Unit ' . (int) $n . '</option>';
			}
			echo '</select><button type="submit" style="background:none;border:0;color:#9e3347;font-weight:700;font-size:15px;cursor:pointer;text-decoration:underline">' . ( $gift ? 'Switch to this unit (you can switch once)' : 'Add it to my account' ) . '</button></form>';
		}
		echo '</div>';
	}
	?>
	<form class="card" method="post" action="<?php echo esc_url( mmtc_page_url() ); ?>">
		<h2 class="f"><?php echo esc_html( mmtc_t( 'form_title' ) ); ?></h2>
		<p class="note" style="margin:0 0 6px"><?php echo esc_html( mmtc_t( 'form_sub' ) ); ?></p>
		<?php wp_nonce_field( 'mmtc_claim', '_mmtc' ); ?>
		<input type="hidden" name="mmtc_go" value="claim">
		<input name="website" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px;width:1px;height:1px">
		<div style="display:flex;gap:16px;flex-wrap:wrap">
			<div style="flex:1 1 200px;min-width:0"><label class="l" for="mmtc_first" style="margin-top:0">First name</label><input id="mmtc_first" name="mmtc_first" required autocomplete="given-name" value="<?php echo $val( 'first', $u ? $u->first_name : '' ); // phpcs:ignore ?>" style="<?php echo esc_attr( $in ); ?>"></div>
			<div style="flex:1 1 200px;min-width:0"><label class="l" for="mmtc_last" style="margin-top:0">Last name</label><input id="mmtc_last" name="mmtc_last" required autocomplete="family-name" value="<?php echo $val( 'last', $u ? $u->last_name : '' ); // phpcs:ignore ?>" style="<?php echo esc_attr( $in ); ?>"></div>
		</div>
		<p class="note">Use the last name on your TPT account so I can match your orders.</p>
		<label class="l" for="mmtc_email">Email address</label>
		<?php if ( $u ) : ?>
			<input id="mmtc_email" value="<?php echo esc_attr( $u->user_email ); ?>" disabled style="<?php echo esc_attr( $in ); ?>;background:#f3f6f6">
			<p class="note">You're logged in, so everything goes into this account.</p>
		<?php else : ?>
			<input id="mmtc_email" name="mmtc_email" type="email" required autocomplete="email" value="<?php echo $val( 'email' ); // phpcs:ignore ?>" style="<?php echo esc_attr( $in ); ?>">
			<p class="note">This becomes your free Markers and Minions account, where your resources will live. Already have one? Use that email.</p>
		<?php endif; ?>
		<fieldset style="border:0;margin:16px 0 0;padding:0"><legend style="font-weight:600;font-size:16px;margin-bottom:8px;padding:0">Do you teach Benchmark Advance?</legend>
			<?php $bav = isset( $f['ba'] ) ? $f['ba'] : ( $u && '' !== get_user_meta( $u->ID, 'mmtc_ba', true ) ? ( get_user_meta( $u->ID, 'mmtc_ba', true ) ? 'yes' : 'no' ) : '' ); ?>
			<label class="pill"><input type="radio" name="mmtc_ba" value="yes" required <?php checked( $bav, 'yes' ); ?> style="width:20px;height:20px;accent-color:#22302f">Yes, I do</label>
			<label class="pill"><input type="radio" name="mmtc_ba" value="no" <?php checked( $bav, 'no' ); ?> style="width:20px;height:20px;accent-color:#22302f">No, I don't</label>
		</fieldset>
		<label class="l" for="mmtc_grade">What grade do you teach?</label>
		<?php $gv = isset( $f['grade'] ) ? $f['grade'] : ( $u ? (string) get_user_meta( $u->ID, 'mmtc_grade_raw', true ) : '' ); ?>
		<select id="mmtc_grade" name="mmtc_grade" required style="<?php echo esc_attr( $in ); ?>"><option value="">Choose one</option>
			<?php foreach ( mmtc_grades() as $gk => $gl ) : ?><option value="<?php echo esc_attr( $gk ); ?>" <?php selected( $gv, (string) $gk ); ?>><?php echo esc_html( $gl ); ?></option><?php endforeach; ?>
		</select>
		<label class="l" for="mmtc_orders">Your TPT order number(s)</label>
		<textarea id="mmtc_orders" name="mmtc_orders" required style="<?php echo esc_attr( $in ); ?>;min-height:96px" placeholder="One per line, or separated by commas"><?php echo esc_textarea( isset( $f['raw'] ) ? $f['raw'] : '' ); ?></textarea>
		<?php mmtc_number_note(); ?>
		<label class="optin"><input type="checkbox" name="mmtc_freebies" value="1" <?php checked( ! $f || ! empty( $f['free'] ) ); ?> style="width:22px;height:22px;margin-top:1px;flex:none;accent-color:#ED758A"><span><?php echo esc_html( mmtc_t( 'freebies' ) ); ?></span></label>
		<button class="btn" type="submit"><?php echo esc_html( mmtc_t( 'button' ) ); ?></button>
	</form>
	</div>
	<div class="side">
		<?php if ( ! $gift ) : ?>
		<div class="card gift"><p class="tag"><?php echo esc_html( mmtc_t( 'gift_tag' ) ); ?></p><h2 style="margin:0 0 8px;font-size:22px;font-weight:700"><?php echo esc_html( mmtc_t( 'gift_title' ) ); ?></h2><p style="margin:0;color:#4a3a1c"><?php echo esc_html( mmtc_t( 'gift_text' ) ); ?></p></div>
		<?php endif; ?>
		<div class="card"><p class="tag" style="color:#397E83">Need help?</p><h2 style="margin:0 0 12px;font-size:20px;font-weight:700"><?php echo esc_html( mmtc_t( 'help_title' ) ); ?></h2><ol style="margin:0;padding-left:20px;line-height:1.6"><?php foreach ( array_filter( array_map( 'trim', explode( "\n", mmtc_t( 'help_steps' ) ) ) ) as $hs ) { echo '<li>' . esc_html( $hs ) . '</li>'; } ?></ol><p class="note" style="margin-top:14px"><?php echo esc_html( mmtc_t( 'help_note' ) ); ?></p></div>
	</div>
	</div></div>
	<?php
	return ob_get_clean();
} );

/* Keep the page out of caches so every teacher sees her own results. */
add_action( 'template_redirect', function () {
	if ( is_page( MMTC_SLUG ) ) {
		nocache_headers();
		if ( ! defined( 'DONOTCACHEPAGE' ) ) {
			define( 'DONOTCACHEPAGE', true );
		}
	}
}, 1 );
