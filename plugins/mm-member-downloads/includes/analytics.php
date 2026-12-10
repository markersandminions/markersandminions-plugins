<?php
/**
 * Google Analytics 4 on every front end page, plus a purchase event on the order received page.
 * The shop owner (anyone who can manage WooCommerce) is not tracked, so your own visits don't skew the numbers.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MMMD_GA_ID', 'G-JP2FJ82PK0' );

function mmmd_ga_skip() {
	return is_admin() || current_user_can( 'manage_woocommerce' ) || isset( $_GET['elementor-preview'] ); // phpcs:ignore
}

add_action( 'wp_head', function () {
	if ( mmmd_ga_skip() ) {
		return;
	}
	?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr( MMMD_GA_ID ); ?>"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','<?php echo esc_js( MMMD_GA_ID ); ?>');</script>
	<?php
}, 1 );

add_action( 'woocommerce_thankyou', function ( $order_id ) {
	if ( mmmd_ga_skip() || ! $order_id ) {
		return;
	}
	$order = wc_get_order( $order_id );
	if ( ! $order || $order->get_meta( '_mmmd_ga_sent' ) ) {
		return;
	}
	$items = array();
	foreach ( $order->get_items() as $item ) {
		$items[] = array(
			'item_id'   => (string) $item->get_product_id(),
			'item_name' => $item->get_name(),
			'quantity'  => (int) $item->get_quantity(),
			'price'     => (float) $order->get_item_total( $item, false ),
		);
	}
	$data = array(
		'transaction_id' => (string) $order->get_order_number(),
		'value'          => (float) $order->get_total(),
		'currency'       => $order->get_currency(),
		'items'          => $items,
	);
	$order->update_meta_data( '_mmmd_ga_sent', 1 );
	$order->save();
	echo '<script>if(window.gtag){gtag("event","purchase",' . wp_json_encode( $data ) . ');}</script>';
}, 20 );

/*
 * Where buyers came from. Express checkouts (Google Pay, Apple Pay) often leave WooCommerce's own
 * "Order attribution" box saying Unknown, so we keep our own note: the first and the latest place
 * each visitor arrived from (referring site, UTM tags, landing page), saved on the order as a note.
 */
add_action( 'wp_head', function () {
	if ( is_admin() ) {
		return;
	}
	?>
<script>(function(){try{var u=new URL(location.href),p=u.searchParams,r=document.referrer,h=location.hostname;var ext=r&&new URL(r).hostname!==h;var tag=p.get('utm_source')||p.get('fbclid')||p.get('gclid');if(!ext&&!tag)return;var v=[p.get('utm_source')||(p.get('fbclid')?'facebook':p.get('gclid')?'google ads':''),p.get('utm_medium')||'',p.get('utm_campaign')||'',p.get('utm_content')||'',ext?new URL(r).hostname:'',u.pathname,new Date().toISOString().slice(0,10)].join('|');var s=';path=/;max-age=7776000;SameSite=Lax';if(document.cookie.indexOf('mm_first=')<0)document.cookie='mm_first='+encodeURIComponent(v)+s;document.cookie='mm_last='+encodeURIComponent(v)+s;}catch(e){}})();</script>
	<?php
}, 2 );

function mmmd_src_text( $raw ) {
	$p = explode( '|', (string) $raw );
	if ( count( $p ) < 7 ) {
		return '';
	}
	$bits = array();
	if ( '' !== $p[0] ) {
		$bits[] = $p[0] . ( '' !== $p[1] ? ' / ' . $p[1] : '' );
	}
	if ( '' !== $p[2] ) {
		$bits[] = 'campaign ' . $p[2];
	}
	if ( '' !== $p[3] ) {
		$bits[] = $p[3];
	}
	if ( '' !== $p[4] ) {
		$bits[] = 'from ' . $p[4];
	}
	$bits[] = 'landed on ' . $p[5];
	$bits[] = $p[6];
	return sanitize_text_field( implode( ', ', $bits ) );
}

function mmmd_src_save( $order ) {
	$order = is_numeric( $order ) ? wc_get_order( $order ) : $order;
	if ( ! $order || $order->get_meta( '_mmmd_src_first' ) ) {
		return;
	}
	$first = isset( $_COOKIE['mm_first'] ) ? mmmd_src_text( wp_unslash( $_COOKIE['mm_first'] ) ) : ''; // phpcs:ignore
	$last  = isset( $_COOKIE['mm_last'] ) ? mmmd_src_text( wp_unslash( $_COOKIE['mm_last'] ) ) : ''; // phpcs:ignore
	$first = $first ? $first : 'No outside link or tag (typed the address, a bookmark, or an app that hides where it came from)';
	$order->update_meta_data( '_mmmd_src_first', $first );
	$order->update_meta_data( '_mmmd_src_last', $last ? $last : $first );
	$order->save();
	$note = 'Where they came from. First visit: ' . $first . ( $last && $last !== $first ? '. Latest visit: ' . $last : '' ) . '.';
	$order->add_order_note( $note );
}
add_action( 'woocommerce_checkout_order_processed', 'mmmd_src_save', 20 );
add_action( 'woocommerce_store_api_checkout_order_processed', 'mmmd_src_save', 20 );

/**
 * Meta (Facebook) Lead event when someone signs up for the Five Days of Freebies (Kit form 1941644).
 * The email still goes straight to Kit; this only tells Meta that a signup happened, so freebie ads can optimize for signups.
 */
add_action( 'wp_footer', function () {
    if ( mmmd_ga_skip() ) {
        return;
    }
    ?>
<script>
(function(){
  document.addEventListener('submit', function(e){
    var f = e.target;
    if (!f || !f.matches || !f.matches('form[data-sv-form="1941644"]')) return;
    var em = f.querySelector('input[type="email"], input[name="email_address"]');
    if (!em || !em.value || em.value.indexOf('@') < 1) return;
    if (f.getAttribute('data-mm-lead')) return;
    f.setAttribute('data-mm-lead', '1');
    if (window.fbq) { fbq('track', 'Lead', { content_name: 'Five Days of Freebies' }); }
  }, true);
})();
</script>
    <?php
}, 99 );
