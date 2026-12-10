<?php
/**
 * "View video" button next to "View preview" on product pages.
 * Each product can have a video (Media ID or URL) in the "Product video" box.
 * The video only downloads when someone taps the button.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mmmd_video_url( $product_id ) {
	$v = trim( (string) get_post_meta( $product_id, 'mm_video', true ) );
	if ( '' === $v ) {
		return '';
	}
	if ( ctype_digit( $v ) ) {
		return (string) wp_get_attachment_url( (int) $v );
	}
	return esc_url_raw( $v );
}

add_action( 'template_redirect', function () {
	if ( is_admin() || ! function_exists( 'is_product' ) || ! is_product() || isset( $_GET['elementor-preview'] ) ) { // phpcs:ignore
		return;
	}
	$url = mmmd_video_url( get_queried_object_id() );
	if ( ! $url ) {
		return;
	}
	$GLOBALS['mmmd_video_on'] = true;
	ob_start( function ( $html ) use ( $url ) {
		$btn = '<button type="button" class="mm-pv-cta mm-vid-btn" data-src="' . esc_url( $url ) . '">'
			. '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M10 8l6 4-6 4z" fill="currentColor"/></svg> View video</button>';
		return preg_replace( '#<div class="mm-pp-row">(<a\b[^>]*class="mm-pv-cta"[^>]*>.*?</a>)#s', '<div class="mm-pp-row mm-has-vid">$1' . str_replace( '$', '\\$', $btn ), $html, 1 );
	} );
}, 2 );

add_action( 'wp_footer', function () {
	if ( empty( $GLOBALS['mmmd_video_on'] ) ) {
		return;
	}
	?>
<div class="mm-vid-modal" hidden><div class="mm-vid-box" role="dialog" aria-modal="true" aria-label="Product video"><button type="button" class="mm-vid-x" aria-label="Close">&times;</button><div class="mm-vid-frame"></div></div></div>
<style>
.mm-pp-row.mm-has-vid{gap:10px}
.mm-pp-row.mm-has-vid .mm-pv-cta{flex:1 1 0;min-width:0!important;padding:9px 12px!important;white-space:nowrap}
.mm-pp-row.mm-has-vid .mm-share{flex:0 0 auto}
@media (max-width:480px){.mm-pp-row.mm-has-vid .mm-share span{display:none}}
.mm-vid-btn{cursor:pointer;font-family:inherit}
.mm-vid-modal{position:fixed;inset:0;z-index:100000;background:rgba(20,28,28,.78);display:flex;align-items:center;justify-content:center;padding:16px}
.mm-vid-modal[hidden]{display:none}
.mm-vid-box{position:relative;width:min(92vw,78vh,640px)}
.mm-vid-frame{aspect-ratio:1/1;background:#000;border-radius:16px;overflow:hidden}
.mm-vid-frame video{width:100%;height:100%;display:block}
.mm-vid-x{position:absolute!important;top:-44px;right:0;width:38px;height:38px;border-radius:50%!important;border:0!important;background:#fff!important;color:#2f3a3b!important;font-size:24px!important;line-height:38px!important;padding:0!important;cursor:pointer}
</style>
<script>(function(){var M=document.querySelector('.mm-vid-modal');if(!M)return;var F=M.querySelector('.mm-vid-frame');
function close(){var v=F.querySelector('video');if(v){v.pause();}F.innerHTML='';M.hidden=true;document.documentElement.style.overflow='';}
document.addEventListener('click',function(e){var b=e.target.closest&&e.target.closest('.mm-vid-btn');if(b){e.preventDefault();var v=document.createElement('video');v.src=b.getAttribute('data-src');v.controls=true;v.playsInline=true;v.setAttribute('playsinline','');v.autoplay=true;F.innerHTML='';F.appendChild(v);M.hidden=false;document.documentElement.style.overflow='hidden';var p=v.play();if(p&&p.catch)p.catch(function(){});return;}
if(e.target===M||(e.target.closest&&e.target.closest('.mm-vid-x')))close();});
document.addEventListener('keydown',function(e){if(e.key==='Escape'&&!M.hidden)close();});})();</script>
	<?php
} );

/* Product video box on the product edit screen. */
add_action( 'add_meta_boxes', function () {
	add_meta_box( 'mm_video_box', 'Product video', function ( $post ) {
		wp_nonce_field( 'mm_video_save', 'mm_video_nonce' );
		$v = (string) get_post_meta( $post->ID, 'mm_video', true );
		echo '<p><label for="mm_video">Media ID or video link</label><input type="text" id="mm_video" name="mm_video" value="' . esc_attr( $v ) . '" style="width:100%"></p>';
		echo '<p class="description">Shows a View video button next to View preview. Leave blank for none.</p>';
	}, 'product', 'side', 'low' );
} );

add_action( 'save_post_product', function ( $post_id ) {
	if ( ! isset( $_POST['mm_video_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mm_video_nonce'] ) ), 'mm_video_save' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$v = isset( $_POST['mm_video'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['mm_video'] ) ) ) : '';
	if ( '' === $v ) {
		delete_post_meta( $post_id, 'mm_video' );
	} else {
		update_post_meta( $post_id, 'mm_video', $v );
	}
} );
