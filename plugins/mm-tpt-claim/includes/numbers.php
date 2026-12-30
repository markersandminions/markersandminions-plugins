<?php
/**
 * Spots TPT product numbers typed where the TPT order number goes.
 *
 * A TPT receipt shows both: "Order Number" near the top and an "Item ID" for each resource.
 * These rules only use facts anyone can see (how high order numbers run and the public TPT
 * product numbers), so the note on the page never says whether an order number exists.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* Every order in this shop is higher than this (the shop's first TPT sale was in August 2014). */
define( 'MMTC_ORDER_FLOOR', 8700000 );
/* TPT product numbers stay under this. A few orders from 2014 to mid 2016 do too, so numbers in between only get a "double check". */
define( 'MMTC_PRODUCT_CEIL', 30000000 );

/** This shop's TPT product numbers that are high enough to look like an early order number. */
function mmtc_known_products() {
	$list = get_transient( 'mmtc_known' );
	if ( is_array( $list ) ) {
		return $list;
	}
	global $wpdb;
	$titles = get_option( 'mmtc_titles', array() );
	$ids    = array_merge( array_keys( is_array( $titles ) ? $titles : array() ), array_keys( mmtc_map() ) );
	$list   = array();
	foreach ( array_unique( array_map( 'intval', $ids ) ) as $id ) {
		if ( $id >= MMTC_ORDER_FLOOR && $id < MMTC_PRODUCT_CEIL ) {
			$list[] = $id;
		}
	}
	if ( $list ) {
		// A number that is also a real order is never treated as a product number.
		$in    = implode( ',', $list ); // Integers only.
		$real  = array_map( 'intval', (array) $wpdb->get_col( 'SELECT DISTINCT order_id FROM ' . mmtc_sales_table() . " WHERE order_id IN ($in)" ) ); // phpcs:ignore
		$list  = array_values( array_diff( $list, $real ) );
	}
	sort( $list );
	set_transient( 'mmtc_known', $list, 6 * HOUR_IN_SECONDS );
	return $list;
}

/** 'product' = a TPT product number, 'maybe' = probably one (or an order from 2014 to 2016), '' = fine. */
function mmtc_number_kind( $n ) {
	$n = (int) $n;
	if ( $n < MMTC_ORDER_FLOOR || in_array( $n, mmtc_known_products(), true ) ) {
		return 'product';
	}
	return $n < MMTC_PRODUCT_CEIL ? 'maybe' : '';
}

/** One "before | after" wording line as two parts. */
function mmtc_pair( $key ) {
	$p = array_map( 'trim', explode( '|', mmtc_t( $key ), 2 ) );
	return array( $p[0], isset( $p[1] ) ? $p[1] : '' );
}

/** The note under the order number box. Hidden until a product number is typed. */
function mmtc_number_note() {
	list( $good, $good_tag ) = mmtc_pair( 'pn_good' );
	list( $bad, $bad_tag )   = mmtc_pair( 'pn_bad' );
	$data = array(
		'floor' => MMTC_ORDER_FLOOR,
		'ceil'  => MMTC_PRODUCT_CEIL,
		'known' => mmtc_known_products(),
		'one'   => mmtc_t( 'pn_title' ),
		'many'  => mmtc_t( 'pn_title_many' ),
		'bad'   => $bad,
	);
	?>
	<style>
	.mmtc .pn{margin-top:12px;padding:18px 20px;background:#FFF8E1;border:1px solid #f0d48a;border-left:6px solid #ED758A;border-radius:16px;color:#4a3a1c}
	.mmtc .pn[hidden],.mmtc .pn-n[hidden]{display:none}
	.mmtc .pn-t{margin:0 0 6px;font-size:18px;font-weight:700;color:#1f2a2a}
	.mmtc .pn-n{display:flex;flex-wrap:wrap;gap:6px;margin:0 0 8px}
	.mmtc .pn-n span{background:#FDEBEF;color:#9e3347;font-weight:600;font-size:15px;border-radius:999px;padding:3px 12px}
	.mmtc .pn p.pn-x{margin:0;font-size:16px}
	.mmtc .pn p.pn-o{margin:10px 0 0;font-size:15px}
	.mmtc .pn-r{margin:14px 0 0;background:#fff;border:1px solid #eadfbf;border-radius:12px;padding:6px 14px}
	.mmtc .pn-r div{display:flex;flex-wrap:wrap;justify-content:space-between;gap:2px 12px;padding:8px 0;font-size:16px}
	.mmtc .pn-r div+div{border-top:1px solid #f1ead6}
	.mmtc .pn-r .g{color:#2a6b4f;font-weight:700}.mmtc .pn-r .b{color:#8a7b62}.mmtc .pn-r .b em{font-style:normal;font-weight:600;color:#b0413e}
	@media(max-width:480px){.mmtc .pn{padding:16px}.mmtc .pn-r div{flex-direction:column}}
	.mmtc textarea.pn-on{border-color:#ED758A!important}
	@media(prefers-reduced-motion:no-preference){.mmtc .pn:not([hidden]){animation:mmtcpn .25s ease-out}@keyframes mmtcpn{from{opacity:0;transform:translateY(-6px)}to{opacity:1;transform:none}}}
	</style>
	<div id="mmtc_pn_live" role="status" aria-live="polite">
	<div class="pn" id="mmtc_pn" hidden>
		<p class="pn-t" data-t></p>
		<div class="pn-n" data-n></div>
		<p class="pn-x"><?php echo esc_html( mmtc_t( 'pn_text' ) ); ?></p>
		<div class="pn-r">
			<div class="g"><span><?php echo esc_html( $good ); ?></span><span><?php echo esc_html( $good_tag ); ?></span></div>
			<div class="b"><span data-b></span><em><?php echo esc_html( $bad_tag ); ?></em></div>
		</div>
		<p class="pn-o" data-o hidden><?php echo esc_html( mmtc_t( 'pn_old' ) ); ?></p>
	</div>
	</div>
	<script>
	(function(){
		var D=<?php echo wp_json_encode( $data, JSON_HEX_TAG | JSON_HEX_AMP ); ?>;
		var box=document.getElementById('mmtc_orders'),pn=document.getElementById('mmtc_pn');
		if(!box||!pn){return}
		var q=function(k){return pn.querySelector('[data-'+k+']')},known={},timer,last='';
		D.known.forEach(function(n){known[n]=1});
		function kind(n){return n<D.floor||known[n]?'product':(n<D.ceil?'maybe':'')}
		/* Same rule the form uses to read numbers. "typing" skips the number the cursor is still on, so a half typed order number never sets the note off. */
		function read(typing){
			var v=box.value,at=box.selectionStart,re=/\d{6,12}/g,m,out=[],seen={};
			while((m=re.exec(v))){
				var n=parseInt(m[0],10);
				if(seen[n]||(typing&&at>=m.index&&at<=m.index+m[0].length)){continue}
				seen[n]=1;out.push([n,kind(n)]);
			}
			return out;
		}
		function show(typing){
			var all=read(typing),bad=all.filter(function(r){return r[1]}),key=JSON.stringify(bad);
			if(key!==last){
				last=key;
				if(bad.length){
					q('t').textContent=bad.length>1?D.many:D.one;
					q('n').textContent='';
					q('n').hidden=bad.length<2; /* One number already shows in the Item ID line. */
					bad.forEach(function(r){var s=document.createElement('span');s.textContent=r[0];q('n').appendChild(s)});
					q('b').textContent=D.bad.replace('{number}',bad[0][0]);
					q('o').hidden=!bad.some(function(r){return r[1]==='maybe'});
				}
				pn.hidden=!bad.length;
				box.classList.toggle('pn-on',!!bad.length);
			}
			return {all:all,bad:bad};
		}
		box.setAttribute('aria-describedby','mmtc_pn_live');
		box.addEventListener('input',function(e){
			clearTimeout(timer);
			var pasted=e.inputType&&e.inputType.indexOf('insertFromPaste')===0;
			show(!pasted);
			if(!pasted){timer=setTimeout(function(){show(false)},900)}
		});
		/* A short wait, so the note opening doesn't move the button out from under a click. */
		box.addEventListener('blur',function(){clearTimeout(timer);timer=setTimeout(function(){show(false)},250)});
		box.form.addEventListener('submit',function(e){
			var r=show(false);
			/* Only product numbers in the box: stop here so the teacher can fix it with everything else still filled in. */
			if(r.all.length&&r.all.every(function(x){return x[1]==='product'})){
				e.preventDefault();
				box.focus({preventScroll:true});
				box.scrollIntoView({block:'center',behavior:'smooth'});
			}
		});
		show(false);
	})();
	</script>
	<?php
}
