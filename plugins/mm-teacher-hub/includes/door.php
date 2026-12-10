<?php
/**
 * The open door: a band that invites visitors into the hub, a menu link, and where they show up.
 * Everything here stays hidden from customers until "Go live" is ticked (admins always see it).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mmth_hub_url() {
	$id = (int) get_option( 'mmth_page_id' );
	return $id && get_post( $id ) ? get_permalink( $id ) : home_url( '/teacher-hub/' );
}

function mmth_door_visible() {
	return (bool) mmth_opt( 'live' ) || current_user_can( 'manage_woocommerce' );
}

function mmth_render_door() {
	$url = mmth_hub_url();
	ob_start();
	?>
	<section class="mmth-door" aria-label="Step inside the MM Teacher Hub">
		<div class="mmth-door-in">
			<div class="mmth-door-art" aria-hidden="true">
				<div class="mmth-frame">
					<div class="mmth-room-in">
						<svg viewBox="0 0 160 200" width="100%" height="100%" preserveAspectRatio="xMidYMid slice">
							<rect width="160" height="200" fill="#FFF6DA"/>
							<rect y="120" width="160" height="80" fill="#F7F3EC"/>
							<path d="M0 120H160" stroke="#E8D3B4" stroke-width="2"/>
							<g transform="translate(18 62)"><rect width="52" height="58" rx="4" fill="#fff" stroke="#397E83" stroke-width="3"/><rect width="52" height="14" rx="3" fill="#ED758A"/><g fill="#D6F0EC"><rect x="6" y="22" width="10" height="8"/><rect x="21" y="22" width="10" height="8"/><rect x="36" y="22" width="10" height="8"/><rect x="6" y="36" width="10" height="8"/><rect x="21" y="36" width="10" height="8" fill="#FBEA81"/><rect x="36" y="36" width="10" height="8"/></g></g>
							<g transform="translate(88 78)"><rect width="56" height="42" rx="3" fill="#D9C2A0"/><rect x="8" y="-14" width="14" height="18" rx="1" fill="#fff" stroke="#9BC9C3" transform="rotate(-8 15 -5)"/><rect x="26" y="-16" width="14" height="18" rx="1" fill="#FDF0F2" stroke="#DE8199"/></g>
						</svg>
					</div>
					<div class="mmth-door-leaf"><i></i></div>
				</div>
			</div>
			<div class="mmth-door-copy">
				<span class="mmth-door-eye">MM Teacher Hub</span>
				<h2>Come on in. <span class="hi">The door is open.</span></h2>
				<p>Free freebies, planning tools and your whole week, all in one little school. Stop by the free rooms any time, no subscription needed.</p>
				<a class="mmth-door-btn" href="<?php echo esc_url( $url ); ?>">Step inside</a>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

/** The door's own styles and the little script that swings it open, printed inline so caching cannot serve old copies. */
function mmth_door_assets() {
	static $done = false;
	if ( $done ) {
		return '';
	}
	$done = true;
	$css = '.mmth-door{--ink:#22302F;--teal:#397E83;--pink:#ED758A;font-family:Poppins,sans-serif;margin:0;padding:48px 16px;background:#F2FAFA}'
		. '.mmth-door *{box-sizing:border-box}'
		. '.mmth-door-in{max-width:980px;margin:0 auto;display:grid;grid-template-columns:200px 1fr;gap:40px;align-items:center;background:#fff;border:1px solid #E6EDED;border-radius:20px;padding:32px 40px;box-shadow:0 18px 40px rgba(20,82,82,.08)}'
		. '.mmth-door-art{perspective:700px}'
		. '.mmth-frame{position:relative;width:160px;height:210px;margin:0 auto;border:8px solid #397E83;border-bottom:0;border-radius:14px 14px 0 0;background:#145252}'
		. '.mmth-room-in{position:absolute;inset:0;overflow:hidden;border-radius:6px 6px 0 0}'
		. '.mmth-door-leaf{position:absolute;inset:0;background:#ED758A;border-radius:6px 6px 0 0;transform-origin:left center;transition:transform 1.1s cubic-bezier(.2,.7,.2,1);box-shadow:inset -6px 0 0 rgba(0,0,0,.08)}'
		. '.mmth-door-leaf:before{content:"";position:absolute;inset:18px 18px 40px;border:3px solid rgba(255,255,255,.45);border-radius:6px}'
		. '.mmth-door-leaf i{position:absolute;right:14px;top:54%;width:14px;height:14px;border-radius:50%;background:#FBEA81}'
		. '.mmth-door.is-open .mmth-door-leaf{transform:rotateY(-72deg)}'
		. '.mmth-door-eye{font:700 12px/1 Poppins,sans-serif;letter-spacing:.14em;text-transform:uppercase;color:#D65F85}'
		. '.mmth-door h2{font:800 34px/1.15 Outfit,Poppins,sans-serif;color:var(--ink);margin:10px 0 10px}'
		. '.mmth-door h2 .hi{background:linear-gradient(transparent 62%,#FBEA81 62%)}'
		. '.mmth-door p{font-size:16px;line-height:1.6;color:#5F6E6E;margin:0 0 18px}'
		. '.mmth-door-btn{display:inline-block;background:var(--pink);color:#fff !important;font-weight:600;font-size:16px;padding:14px 28px;border-radius:999px;text-decoration:none !important;transition:transform .15s,box-shadow .15s}'
		. '.mmth-door-btn:hover{transform:translateY(-1px);box-shadow:0 10px 22px rgba(237,117,138,.3)}'
		. '@media(max-width:700px){.mmth-door-in{grid-template-columns:1fr;gap:20px;padding:26px 22px;text-align:center}.mmth-door h2{font-size:28px}}'
		. '@media(prefers-reduced-motion:reduce){.mmth-door-leaf{transition:none}}';
	$js  = 'function mmthDoor(){var els=document.querySelectorAll(".mmth-door");if(!els.length)return;function open(e){e.classList.add("is-open")}'
		. 'if(!("IntersectionObserver" in window)){els.forEach(open);return}'
		. 'var io=new IntersectionObserver(function(es){es.forEach(function(x){if(x.isIntersecting){setTimeout(function(){open(x.target)},250);io.unobserve(x.target)}})},{threshold:.5});els.forEach(function(e){io.observe(e)})}if(document.readyState==="loading"){document.addEventListener("DOMContentLoaded",mmthDoor)}else{mmthDoor()}';
	return '<style id="mmth-door-css">' . $css . '</style><script>' . $js . '</script>';
}

/** Shortcode [mm_hub_door] drops the band anywhere (for example in the middle of the home page). */
add_shortcode( 'mm_hub_door', function () {
	if ( ! mmth_door_visible() ) {
		return '';
	}
	wp_enqueue_style( 'mmth-fonts', 'https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700;800;900&family=Poppins:wght@400;500;600&display=swap', array(), null );
	return mmth_door_assets() . mmth_render_door();
} );

/** Automatic band just above the footer on the home page and the pages where it fits. */
add_action( 'get_footer', function () {
	if ( is_admin() || ! mmth_door_visible() ) {
		return;
	}
	$hub = (int) get_option( 'mmth_page_id' );
	if ( $hub && is_page( $hub ) ) {
		return;
	}
	$skip_account = function_exists( 'is_account_page' ) && ( is_account_page() || ( function_exists( 'is_cart' ) && is_cart() ) || ( function_exists( 'is_checkout' ) && is_checkout() ) );
	if ( $skip_account ) {
		return;
	}
	$show = is_front_page() || is_home() || is_singular( 'post' ) || is_category() || ( function_exists( 'is_shop' ) && is_shop() );
	if ( ! $show && is_page() ) {
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		$show = in_array( $slug, apply_filters( 'mmth_door_pages', array( 'subscription', 'about', 'start-here', 'try' ) ), true );
	}
	if ( ! $show || is_user_logged_in() && mmth_is_subscriber() && ! current_user_can( 'manage_woocommerce' ) ) {
		return;
	}
	wp_enqueue_style( 'mmth-fonts', 'https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700;800;900&family=Poppins:wght@400;500;600&display=swap', array(), null );
	echo mmth_door_assets() . mmth_render_door(); // phpcs:ignore WordPress.Security.EscapeOutput -- built and escaped above.
	if ( is_front_page() ) {
		// On the home page the door belongs higher up, right before the products. If the page changes and the heading is gone, it just stays above the footer.
		echo '<script>(function(){function mv(){var d=document.querySelector(".mmth-door");if(!d)return;var h=[].slice.call(document.querySelectorAll("h1,h2,h3")).filter(function(x){return /start with what teachers use most/i.test(x.textContent)})[0];if(!h)return;var t=h.closest("section.sec");if(t&&t.parentNode)t.parentNode.insertBefore(d,t)}if(document.readyState==="loading"){document.addEventListener("DOMContentLoaded",mv)}else{mv()}})();</script>';
	}
} );

/**
 * "Teacher Hub" in the site's header menu (and the same links in the mobile menu and footer).
 * The header is a hand built one (#mmh, #mmf), not a WordPress menu, so the link is added next to
 * "The Thinking Space" by a few lines of script. If the header ever changes, the script simply does nothing.
 */
add_action( 'wp_footer', function () {
	if ( is_admin() || ! mmth_door_visible() ) {
		return;
	}
	$url = esc_url( mmth_hub_url() );
	?>
	<script id="mmth-menu-js">
	(function(){var u=<?php echo wp_json_encode( $url ); ?>;
	document.querySelectorAll('#mmh a[href*="the-thinking-space"],#mmf a[href*="the-thinking-space"]').forEach(function(a){
	  var li=a.closest('li');if(!li||li.previousElementSibling&&li.previousElementSibling.classList.contains('mmth-menu-item'))return;
	  var n=li.cloneNode(true);n.classList.add('mmth-menu-item');var l=n.querySelector('a');l.href=u;l.removeAttribute('target');l.removeAttribute('rel');l.textContent='Teacher Hub';
	  li.parentNode.insertBefore(n,li);});})();
	</script>
	<?php
} );
