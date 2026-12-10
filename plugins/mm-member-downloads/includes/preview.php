<?php
/**
 * "Look inside" preview on product pages.
 * Pages are flattened images made ahead of time (watermarked, low resolution, later pages partly blurred),
 * so the clear file never reaches the browser. Stored on the product as meta _mmmd_preview:
 * array( array( 'id' => attachment id, 'cap' => caption ), ... ) plus optional _mmmd_preview_title.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* Owner tool: fetch a Drive PDF through the site so previews can be built in the browser. */
add_action( 'admin_post_mmmd_drivepdf', function () {
	if ( ! current_user_can( 'manage_woocommerce' ) ) {
		wp_die( 'Not allowed', 403 );
	}
	$id = isset( $_GET['id'] ) ? preg_replace( '/[^A-Za-z0-9_-]/', '', wp_unslash( $_GET['id'] ) ) : ''; // phpcs:ignore
	if ( ! $id ) {
		wp_die( 'Missing id', 400 );
	}
	$r = wp_remote_get( 'https://drive.google.com/uc?export=download&confirm=t&id=' . $id, array( 'timeout' => 60, 'redirection' => 10 ) );
	if ( is_wp_error( $r ) || 200 !== (int) wp_remote_retrieve_response_code( $r ) ) {
		wp_die( 'Could not fetch file', 502 );
	}
	nocache_headers();
	header( 'Content-Type: application/pdf' );
	echo wp_remote_retrieve_body( $r ); // phpcs:ignore
	exit;
} );

/* Owner tool: list a public Drive folder (names + ids) for building previews. */
add_action( 'admin_post_mmmd_drivefolder', function () {
	if ( ! current_user_can( 'manage_woocommerce' ) ) {
		wp_die( 'Not allowed', 403 );
	}
	$id = isset( $_GET['id'] ) ? preg_replace( '/[^A-Za-z0-9_-]/', '', wp_unslash( $_GET['id'] ) ) : ''; // phpcs:ignore
	$r  = wp_remote_get( 'https://drive.google.com/embeddedfolderview?id=' . $id, array( 'timeout' => 30 ) );
	nocache_headers();
	header( 'Content-Type: text/html; charset=utf-8' );
	echo is_wp_error( $r ) ? '' : wp_remote_retrieve_body( $r ); // phpcs:ignore
	exit;
} );

add_action( 'wp_footer', function () {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}
	$product = wc_get_product( get_queried_object_id() );
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	$pages = $product->get_meta( '_mmmd_preview' );
	if ( ! is_array( $pages ) || ! $pages ) {
		return;
	}
	$title = (string) $product->get_meta( '_mmmd_preview_title' );
	$title = $title ? $title : 'Look inside';
	$note  = (string) $product->get_meta( '_mmmd_preview_note' );
	?>
<div class="mmlook-ov" id="mmlook-ov" hidden>
<section class="mmlook" id="mmlook" role="dialog" aria-modal="true" aria-label="Preview pages">
	<button type="button" class="mmlook-x" aria-label="Close preview">&times;</button>
	<h2><?php echo esc_html( $title ); ?></h2>
	<?php if ( $note ) : ?><p><?php echo esc_html( $note ); ?></p><?php endif; ?>
	<div class="mmlook-strip" oncontextmenu="return false">
		<?php
		foreach ( $pages as $i => $pg ) {
			$src = wp_get_attachment_image_url( (int) $pg['id'], 'full' );
			if ( ! $src ) {
				continue;
			}
			$cap = isset( $pg['cap'] ) && '' !== $pg['cap'] ? $pg['cap'] : 'Page ' . ( $i + 1 );
			echo '<figure' . ( ! empty( $pg['big'] ) ? ' class="big"' : '' ) . '><img src="' . esc_url( $src ) . '" alt="' . esc_attr( $cap ) . '" loading="lazy" draggable="false"><figcaption>' . esc_html( $cap ) . '</figcaption></figure>';
		}
		?>
	</div>
	<div class="mmlook-nav"><button type="button" class="mmlook-prev" aria-label="Previous pages">&larr;</button><span>Swipe, scroll or use the arrows to flip through.</span><button type="button" class="mmlook-next" aria-label="Next pages">&rarr;</button></div>
</section>
</div>
<style>
.mmlook-ov{position:fixed;inset:0;z-index:100000;background:rgba(20,40,40,.72);display:flex;align-items:center;justify-content:center;padding:16px}
.mmlook-ov[hidden]{display:none}
.mmlook{position:relative;font-family:Outfit,system-ui,sans-serif;background:#fff;border-radius:20px;padding:22px 22px 16px;width:100%;max-width:1150px;max-height:92vh;overflow:auto;box-shadow:0 20px 50px rgba(0,0,0,.3)}
.mmlook h2{margin:0 40px 4px 0!important;font-size:22px!important;color:#22302f}
.mmlook p{margin:0 0 12px;color:#5f6e6e;font-size:15px}
.mmlook-x{position:absolute;top:10px;right:12px;width:38px;height:38px;border-radius:50%;border:0;background:#eef4f4;color:#22302f;font-size:24px;line-height:1;cursor:pointer}
.mmlook-strip{display:flex;gap:16px;overflow-x:auto;scroll-snap-type:x mandatory;padding-bottom:10px;-webkit-user-select:none;user-select:none}
.mmlook figure{margin:0;flex:0 0 min(80%,400px);scroll-snap-align:start}
.mmlook figure.big{flex-basis:min(92%,640px)}
.mmlook img{width:100%;height:auto;display:block;border-radius:8px;border:1px solid #e3eceb;pointer-events:none;-webkit-touch-callout:none}
.mmlook figcaption{font-size:12px;color:#8a9696;text-align:center;margin-top:6px}
.mmlook-nav{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-top:6px;font-size:13px;color:#8a9696}
.mmlook-nav button{width:40px;height:40px;border-radius:50%;border:1px solid #d6ecea;background:#fff;color:#1d6f6f;font-size:18px;cursor:pointer}
body.mmlook-open{overflow:hidden}
</style>
<script>(function(){var ov=document.getElementById('mmlook-ov');if(!ov)return;var st=ov.querySelector('.mmlook-strip');function open(e){if(e)e.preventDefault();ov.hidden=false;document.body.classList.add('mmlook-open');st.scrollLeft=0}function close(){ov.hidden=true;document.body.classList.remove('mmlook-open')}var cta=document.querySelector('.mm-pv-cta');if(cta){cta.removeAttribute('target');cta.setAttribute('href','#preview');cta.addEventListener('click',open)}ov.addEventListener('click',function(e){if(e.target===ov)close()});ov.querySelector('.mmlook-x').addEventListener('click',close);document.addEventListener('keydown',function(e){if(e.key==='Escape')close()});ov.querySelector('.mmlook-prev').addEventListener('click',function(){st.scrollBy({left:-st.clientWidth*0.8,behavior:'smooth'})});ov.querySelector('.mmlook-next').addEventListener('click',function(){st.scrollBy({left:st.clientWidth*0.8,behavior:'smooth'})});if(location.hash==='#preview')open()})();</script>
	<?php
}, 20 );
