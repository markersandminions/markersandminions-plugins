<?php
/**
 * Homeschool email sign up on /homeschool (section #mmhs-join), added Dec 21 2026.
 *
 * The form used to post straight to the Kit form "Homeschool Site" (9937417) from the visitor's
 * browser, and nobody ever landed in Kit from it. Now the site sends the sign up to Kit itself:
 *   1. adds (or finds) the subscriber with their first name,
 *   2. tags them Parent (27199960),
 *   3. adds them to the sequence "HOMESCHOOL - Welcome (homeschool page sign ups)" (3024573).
 *
 * Together with a Daily Quest purchase (mm-teacher-grade), this is the only thing that adds Parent.
 * Uses the Kit connection from the Wishlist snippet (mm_wl_kit). Fixed ids, so nothing new is created in Kit.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const MMHS_KIT_PARENT_TAG = 27199960; // Parent
const MMHS_KIT_SEQ        = 3024573;  // HOMESCHOOL - Welcome (homeschool page sign ups)

/** Does the sign up. Returns true, or a short reason it could not. */
function mmhs_join( $email, $first ) {
	if ( ! function_exists( 'mm_wl_kit' ) || ! function_exists( 'mm_wl_kit_auth' ) || ! mm_wl_kit_auth() ) {
		return 'kit';
	}
	$sub = mm_wl_kit( 'POST', 'subscribers', array( 'email_address' => $email, 'first_name' => $first ) );
	$tag = mm_wl_kit( 'POST', 'tags/' . MMHS_KIT_PARENT_TAG . '/subscribers', array( 'email_address' => $email ) );
	$seq = mm_wl_kit( 'POST', 'sequences/' . MMHS_KIT_SEQ . '/subscribers', array( 'email_address' => $email ) );
	$ok  = null !== $sub && null !== $tag && null !== $seq;
	$log = (array) get_option( 'mmhs_join_log', array() );
	array_unshift( $log, gmdate( 'Y-m-d H:i' ) . ' ' . $email . ( $ok ? ' signed up' : ' sign up failed (subscriber ' . ( null !== $sub ? 'ok' : 'no' ) . ', tag ' . ( null !== $tag ? 'ok' : 'no' ) . ', sequence ' . ( null !== $seq ? 'ok' : 'no' ) . ')' ) );
	update_option( 'mmhs_join_log', array_slice( $log, 0, 200 ), false );
	return $ok ? true : 'kit';
}

function mmhs_join_handle() {
	// phpcs:disable WordPress.Security.NonceVerification -- public sign up form on a cached page; honeypot and rate limit instead.
	$ajax  = ! empty( $_POST['mmhs_ajax'] );
	$email = isset( $_POST['email_address'] ) ? sanitize_email( wp_unslash( $_POST['email_address'] ) ) : '';
	$first = isset( $_POST['first_name'] ) ? sanitize_text_field( wp_unslash( $_POST['first_name'] ) ) : '';
	$trap  = isset( $_POST['mmhs_site'] ) ? trim( (string) wp_unslash( $_POST['mmhs_site'] ) ) : '';
	// phpcs:enable
	$result = true;
	if ( '' !== $trap ) {
		$result = true; // A bot filled the hidden field: pretend it worked, send nothing.
	} elseif ( ! is_email( $email ) ) {
		$result = 'email';
	} else {
		$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		$key = 'mmhs_rl_' . md5( $ip );
		$n   = (int) get_transient( $key );
		if ( $n >= 5 ) {
			$result = 'busy';
		} else {
			set_transient( $key, $n + 1, HOUR_IN_SECONDS );
			$result = mmhs_join( $email, $first );
		}
	}
	if ( $ajax ) {
		wp_send_json( array( 'ok' => true === $result, 'why' => true === $result ? '' : $result ) );
	}
	wp_safe_redirect( home_url( '/homeschool/?joined=' . ( true === $result ? '1' : '0' ) . '#mmhs-join' ) );
	exit;
}
add_action( 'wp_ajax_nopriv_mmhs_join', 'mmhs_join_handle' );
add_action( 'wp_ajax_mmhs_join', 'mmhs_join_handle' );

/** The sign up form (used in the middle of /homeschool and in its footer). Same handler for both. */
function mmhs_form_html() {
	$in = isset( $_GET['joined'] ) && '1' === $_GET['joined']; // phpcs:ignore
	return '<div class="mmhs-form-wrap"><form class="mmhs-form" action="' . esc_url( admin_url( 'admin-ajax.php' ) ) . '" method="post"' . ( $in ? ' hidden' : '' ) . '>'
		. '<input type="hidden" name="action" value="mmhs_join">'
		. '<input name="first_name" type="text" placeholder="First name" aria-label="First name" required>'
		. '<input name="email_address" type="email" placeholder="Email" aria-label="Email" required>'
		. '<input type="text" name="mmhs_site" value="" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px;width:1px;height:1px;opacity:0">'
		. '<button type="submit">Keep me posted</button></form>'
		. '<p class="mmhs-ok"' . ( $in ? '' : ' hidden' ) . '>You&#8217;re in! Watch your inbox for homeschool ideas from me.</p>'
		. '<p class="mmhs-err" hidden>Something went wrong there. Please check your email address and try again.</p></div>';
}

/** Homeschool footer card, shown in place of the teacher "Ideas for every Benchmark unit" form. */
function mmhs_footer_card() {
	return '<div class="mmf-news mmhs-foot"><div class="mmf-card"><div><h3>Come homeschool along with us</h3><p>Let&#8217;s keep in touch! I&#8217;ll share the fun units we&#8217;re doing and the lessons I&#8217;m trying out with my girls.</p></div>' . mmhs_form_html() . '</div></div>';
}

/** Styles and script for both forms. After a sign up, every copy of the form turns into the thank you line. */
add_action( 'wp_footer', function () {
	if ( ! function_exists( 'mmmd_pages_which' ) || 'homeschool' !== mmmd_pages_which() ) {
		return;
	}
	?>
<style>
.mmhs-form{display:grid;gap:10px;margin:0}
.mmhs-form[hidden]{display:none}
.mmhs-form input:not([type=hidden]):not([name=mmhs_site]){width:100%;height:50px;padding:0 18px!important;border:0!important;border-radius:999px!important;font:400 16px Outfit,sans-serif;background:#fff!important;color:#1f2a2a;margin:0}
.mmhs-form button{justify-self:start;padding:13px 28px!important;border:0!important;border-radius:999px!important;background:#fff3ec!important;color:#8f3a15!important;font:700 16px/1.4 Outfit,sans-serif!important;letter-spacing:0!important;text-transform:none!important;box-shadow:none!important;cursor:pointer}
.mmhs-form button:hover,.mmhs-form button:focus-visible{background:#ffe3d4!important}
.mmhs-form button:focus-visible{outline:3px solid #fff!important;outline-offset:2px}
.mmhs-form-wrap .mmhs-ok,.mmhs-form-wrap .mmhs-err{font:700 17px/1.45 Outfit,sans-serif!important;color:#fff!important;margin:8px 0 0!important}
.mmhs-foot .mmf-card{background:#c9572a}
.mmhs-foot .mmf-card::after{background:rgba(255,227,212,.22)}
.mmhs-foot .mmhs-form-wrap{position:relative;z-index:1}
.mmhs-foot .mmhs-form{grid-template-columns:1fr 1.25fr auto}
@media(max-width:820px){.mmhs-foot .mmf-card{grid-template-columns:minmax(0,1fr)}.mmhs-foot .mmhs-form{grid-template-columns:minmax(0,1fr)}}
</style>
<script>(function(){var F=[].slice.call(document.querySelectorAll('.mmhs-form'));if(!F.length||!window.fetch||!window.FormData){return;}function done(){F.forEach(function(f){f.hidden=true;f.parentNode.querySelector('.mmhs-err').hidden=true;f.parentNode.querySelector('.mmhs-ok').hidden=false;});}F.forEach(function(f){var er=f.parentNode.querySelector('.mmhs-err');f.addEventListener('submit',function(e){e.preventDefault();var b=f.querySelector('button');b.disabled=true;er.hidden=true;var d=new FormData(f);d.append('mmhs_ajax','1');fetch(f.getAttribute('action'),{method:'POST',body:d,credentials:'same-origin'}).then(function(r){return r.json();}).then(function(j){if(j&&j.ok){done();}else{er.hidden=false;b.disabled=false;}}).catch(function(){er.hidden=false;b.disabled=false;});});});})();</script>
	<?php
}, 30 );

/** Link to one of Toluca's homeschool photos (December 2026 uploads). */
function mmhs_photo_url( $file ) {
	return content_url( '/uploads/2026/12/' . $file );
}

/** Photo for a homeschool post card: a chosen one, else the first photo in the post, else its cover. */
function mmhs_post_photo( $id ) {
	$pick = array(
		'teach-plot-character-homeschool' => 'character-trait-sort',
		'fractured-fairy-tales-homeschool' => 'compare-characters-cinderella',
		'shared-writing-at-home-homeschool' => 'build-a-sentence-reasons',
	);
	$post = get_post( $id );
	$want = isset( $pick[ $post->post_name ] ) ? $pick[ $post->post_name ] : '';
	if ( preg_match_all( '/<img[^>]+src="([^"]+)"/i', $post->post_content, $m ) ) {
		foreach ( $m[1] as $src ) {
			if ( $want && false !== strpos( $src, $want ) ) {
				return $src;
			}
		}
		return $m[1][0];
	}
	return (string) get_the_post_thumbnail_url( $id, 'medium_large' );
}
