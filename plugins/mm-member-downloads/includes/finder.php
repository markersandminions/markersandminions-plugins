<?php
/**
 * "What are you teaching?" on the shop page.
 * A teacher picks a grade and a unit (and her edition if she likes) and gets that unit's resources,
 * grouped the way she teaches, each with Add to cart, and the subscription as the way to get it all.
 * Open to everyone. Links like /shop/?grade=3&unit=4 open it already filled in (for ads and Instagram).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mmmd_finder_grades() {
	return array( '1', '2', '3', '4', '5' );
}

function mmmd_finder_subjects() {
	return array(
		'prep'    => 'Plan the unit',
		'reading' => 'Whole group reading',
		'small'   => 'Small groups',
		'word'    => 'Word work and spelling',
		'writing' => 'Writing',
		'project' => 'Projects',
		'other'   => 'More for this unit',
	);
}

function mmmd_finder_item( $id ) {
	$p = wc_get_product( $id );
	if ( ! $p || ! $p->is_visible() || '' === (string) $p->get_price() ) {
		return null;
	}
	$img = wp_get_attachment_image_url( $p->get_image_id(), 'woocommerce_thumbnail' );
	return array(
		'id'    => $id,
		't'     => wp_strip_all_tags( $p->get_name() ),
		'u'     => get_permalink( $id ),
		'p'     => html_entity_decode( wp_strip_all_tags( wc_price( wc_get_price_to_display( $p ) ) ), ENT_QUOTES, 'UTF-8' ),
		'r'     => $p->is_on_sale() && $p->get_regular_price() ? html_entity_decode( wp_strip_all_tags( wc_price( wc_get_price_to_display( $p, array( 'price' => $p->get_regular_price() ) ) ) ), ENT_QUOTES, 'UTF-8' ) : '',
		'i'     => $img ? $img : wc_placeholder_img_src( 'woocommerce_thumbnail' ),
		'c'     => $p->is_type( 'simple' ) && $p->is_purchasable() && $p->is_in_stock(),
	);
}

/** Everything the finder needs for one grade, kept for a day and rebuilt when a product changes. */
function mmmd_finder_data( $grade ) {
	$key  = 'mmmd_finder4_' . $grade;
	$data = get_transient( $key );
	if ( is_array( $data ) ) {
		return $data;
	}
	$all = get_transient( 'mmmd_plan_res5_' . $grade );
	if ( ! is_array( $all ) ) {
		mmmd_planner_resources( 0, $grade );
		$all = get_transient( 'mmmd_plan_res5_' . $grade );
	}
	$all   = is_array( $all ) ? $all : array();
	$units = array();
	$today = function_exists( 'mmmd_today' ) ? mmmd_today() : gmdate( 'Y-m-d' );
	$subs  = mmmd_finder_subjects();
	$year  = array();
	foreach ( $all as $r ) {
		if ( ( '' !== $r['drop'] && $r['drop'] > $today ) || in_array( $r['s'], array( 'math', 'season' ), true ) ) {
			continue; // Resources that aren't out yet, and math and seasonal ideas, stay out.
		}
		if ( '' === $r['unit'] && empty( $r['split'] ) ) {
			continue; // Not tied to units at all.
		}
		$item = mmmd_finder_item( $r['id'] );
		if ( ! $item ) {
			continue;
		}
		if ( '' === $r['unit'] ) {
			// A full year resource that has every unit inside it.
			$item['t']  = '' !== (string) $r['t'] ? $r['t'] : $item['t'];
			$item['s']  = isset( $subs[ $r['s'] ] ) ? $r['s'] : 'other';
			$item['e']  = isset( $r['e'] ) ? array_values( (array) $r['e'] ) : array();
			$item['eu'] = isset( $r['eu'] ) && is_array( $r['eu'] ) ? (object) $r['eu'] : new stdClass();
			$year[]     = $item;
			continue;
		}
		$item['t'] = '' !== (string) $r['t'] ? $r['t'] : $item['t']; // Short name, without the grade and unit.
		$item['s'] = isset( $subs[ $r['s'] ] ) ? $r['s'] : 'other';
		$item['e'] = isset( $r['e'] ) ? array_values( (array) $r['e'] ) : array();
		$units[ (int) $r['unit'] ][] = $item;
	}
	foreach ( $units as &$list ) {
		usort( $list, function ( $a, $b ) {
			return strnatcasecmp( $a['t'], $b['t'] );
		} );
	}
	unset( $list );
	usort( $year, function ( $a, $b ) {
		return strnatcasecmp( $a['t'], $b['t'] );
	} );
	$data = array( 'units' => $units, 'year' => $year );
	set_transient( $key, $data, DAY_IN_SECONDS );
	return $data;
}

add_action( 'save_post_product', function () {
	foreach ( mmmd_finder_grades() as $g ) {
		delete_transient( 'mmmd_finder4_' . $g );
	}
} );

function mmmd_finder_ajax() {
	$g = isset( $_GET['g'] ) ? sanitize_text_field( wp_unslash( $_GET['g'] ) ) : ''; // phpcs:ignore
	if ( ! in_array( $g, mmmd_finder_grades(), true ) ) {
		wp_send_json_error();
	}
	header( 'Cache-Control: public, max-age=900' );
	wp_send_json_success( mmmd_finder_data( $g ) );
}
add_action( 'wp_ajax_mmmd_finder', 'mmmd_finder_ajax' );
add_action( 'wp_ajax_nopriv_mmmd_finder', 'mmmd_finder_ajax' );

/** Only on the main shop page, not on filtered views. */
function mmmd_finder_here() {
	if ( ! function_exists( 'is_shop' ) || ! is_shop() || is_search() ) {
		return false;
	}
	foreach ( array_keys( $_GET ) as $k ) { // phpcs:ignore
		if ( 0 === strpos( $k, '_' ) || in_array( $k, array( 's', 'product_cat', 'paged' ), true ) ) {
			return false;
		}
	}
	return true;
}

function mmmd_finder_html() {
	$GLOBALS['mmmd_finder_shown'] = true;
	$cfg = array(
		'ajax'  => admin_url( 'admin-ajax.php' ),
		'wc'    => class_exists( 'WC_AJAX' ) ? WC_AJAX::get_endpoint( 'add_to_cart' ) : '',
		'cart'  => wc_get_cart_url(),
		'eds'   => mmmd_edition_list(),
		'subs'  => mmmd_finder_subjects(),
		'sub'   => mmmd_promo_sub_url( 'shop_finder', 'finder' ) . '#mmm-join-bm',
		'try'   => add_query_arg( array( 'utm_source' => 'website', 'utm_medium' => 'shop_finder', 'utm_campaign' => 'free_trial' ), home_url( '/try/' ) ),
		'price' => mmmd_promo_price( 'complete' ),
	);
	ob_start();
	?>
<section class="mmf" id="mmf" aria-label="What are you teaching?">
 <div class="mmf-head">
  <span class="mmf-eye">For Benchmark Advance teachers</span>
  <h2>What are you teaching?</h2>
  <p>Pick your grade and Benchmark Advance unit. We'll pull together everything that goes with it.</p>
 </div>
 <div class="mmf-row" role="group" aria-label="Grade"><span class="mmf-lab">Grade</span><div class="mmf-chips mmf-g"><?php foreach ( mmmd_finder_grades() as $g ) : ?><button type="button" data-g="<?php echo esc_attr( $g ); ?>"><?php echo esc_html( $g ); ?></button><?php endforeach; ?></div></div>
 <div class="mmf-row" role="group" aria-label="Unit"><span class="mmf-lab">Unit</span><div class="mmf-chips mmf-u"><?php for ( $u = 1; $u <= 10; $u++ ) : ?><button type="button" data-u="<?php echo (int) $u; ?>" disabled><?php echo (int) $u; ?></button><?php endfor; ?></div></div>
 <div class="mmf-row mmf-edrow"><span class="mmf-lab">Edition</span><select class="mmf-ed" aria-label="Edition"><option value="">Show every edition</option><?php foreach ( mmmd_edition_list() as $k => $v ) : ?><option value="<?php echo esc_attr( $k ); ?>"><?php echo esc_html( $v ); ?></option><?php endforeach; ?></select></div>
 <div class="mmf-out" aria-live="polite"></div>
</section>
<script>window.mmfCfg=<?php echo wp_json_encode( $cfg ); ?>;</script>
<?php
	return ob_get_clean();
}

// Sits right under the subscription banner at the top of the shop.
add_filter( 'do_shortcode_tag', function ( $out ) {
	if ( ! is_string( $out ) || false === strpos( $out, 'class="mmsb"' ) || false !== strpos( $out, 'id="mmf"' ) || ! mmmd_finder_here() ) {
		return $out;
	}
	$i = strpos( $out, 'class="mmsb"' );
	$i = strrpos( substr( $out, 0, $i ), '<div' );
	$depth = 0;
	$pos   = $i;
	// Find the end of the banner's outer div.
	while ( preg_match( '#<(/?)div\b#', $out, $m, PREG_OFFSET_CAPTURE, $pos ) ) {
		$depth += '' === $m[1][0] ? 1 : -1;
		$pos    = $m[0][1] + 4;
		if ( 0 === $depth ) {
			$end = strpos( $out, '>', $m[0][1] ) + 1;
			return substr( $out, 0, $end ) . mmmd_finder_html() . substr( $out, $end );
		}
	}
	return $out . mmmd_finder_html();
}, 30 );

add_action( 'wp_footer', function () {
	if ( empty( $GLOBALS['mmmd_finder_shown'] ) ) {
		return;
	}
	?>
<style>
.mmf{font-family:Outfit,system-ui,sans-serif;max-width:1180px;margin:22px auto 28px;padding:26px 26px 22px;background:#fff;border:1px solid #e3eeee;border-radius:22px;box-shadow:0 10px 30px rgba(29,111,111,.08);color:#233}
.mmf-head{text-align:center;margin:0 0 16px}
.mmf-eye{display:inline-block;font-size:12px;font-weight:800;letter-spacing:.1em;text-transform:uppercase;color:#d65f84;margin:0 0 4px}
.mmf h2{margin:0 0 4px!important;font-size:clamp(24px,3vw,32px)!important;color:#1f2a2a;line-height:1.15}
.mmf-head p{margin:0!important;color:#5b6b6b}
.mmf-row{display:flex;align-items:center;gap:12px;justify-content:center;margin:10px 0}
.mmf-lab{font-size:13px;font-weight:700;color:#5b6b6b;width:58px;text-align:right}
.mmf-chips{display:flex;flex-wrap:wrap;gap:6px}
.mmf-chips button{font:inherit!important;font-weight:700!important;font-size:15px!important;min-width:42px!important;height:42px!important;padding:0 12px!important;border-radius:12px!important;border:1.5px solid #d7e6e4!important;background:#f7fbfb!important;color:#2f6f73!important;cursor:pointer!important;transition:background .15s,border-color .15s,color .15s!important;text-transform:none!important;letter-spacing:0!important;box-shadow:none!important;line-height:1.2!important;min-height:0!important;text-decoration:none!important}
.mmf-chips button:hover:not(:disabled){border-color:#397E83!important}
.mmf-chips button.on{background:#397E83!important;border-color:#397E83!important;color:#fff!important}
.mmf-chips button:disabled{opacity:.35;cursor:default}
.mmf-ed{font:inherit;font-size:14px;padding:8px 12px;border-radius:10px;border:1.5px solid #d7e6e4;background:#fff;color:#2f4f4f;max-width:280px}
.mmf-edrow{display:none}.mmf.ready .mmf-edrow{display:flex}
.mmf-out:empty{display:none}
.mmf-out{margin:18px 0 0;border-top:1px solid #edf3f3;padding:18px 0 0}
.mmf-sum{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;margin:0 0 14px}
.mmf-sum h3{margin:0!important;font-size:20px!important;color:#1f2a2a}
.mmf-all{font:inherit!important;font-weight:700!important;font-size:14px!important;border:0!important;border-radius:999px!important;padding:10px 18px!important;background:#F297AE!important;color:#fff!important;cursor:pointer!important;text-transform:none!important;letter-spacing:0!important;box-shadow:none!important;line-height:1.2!important;min-height:0!important;text-decoration:none!important}
.mmf-all:disabled{opacity:.6;cursor:default}
.mmf-bun{display:flex;align-items:center;gap:14px;padding:12px 14px;margin:0 0 16px;border-radius:16px;background:linear-gradient(135deg,#eef8f7,#fdf1f4);border:1px solid #d6ecea}
.mmf-bun img{width:64px;height:64px;object-fit:cover;border-radius:10px;flex:none}
.mmf-bun div{flex:1;min-width:0}
.mmf-bun b{display:block;color:#1d6f6f;font-size:13px;text-transform:uppercase;letter-spacing:.06em}
.mmf-bun a.t{font-weight:700;color:#1f2a2a!important;text-decoration:none!important}
.mmf-grp{margin:0 0 16px}
.mmf-yr{padding-top:12px;border-top:1px dashed #dfe9e8}
.mmf-grp h4{margin:0 0 8px!important;font-size:14px!important;font-weight:800;color:#397E83;text-transform:uppercase;letter-spacing:.06em}
.mmf-list{display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:10px}
.mmf-it{display:flex;gap:10px;align-items:center;padding:8px;border:1px solid #edf3f3;border-radius:14px;background:#fbfdfd}
.mmf-it img{width:56px;height:56px;object-fit:cover;border-radius:9px;flex:none;background:#eef4f4}
.mmf-it .x{flex:1;min-width:0}
.mmf-it a.t{display:block;font-size:13.5px;font-weight:600;line-height:1.3;color:#1f2a2a!important;text-decoration:none!important;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.mmf-it a.t:hover{color:#397E83!important}
.mmf-pr{font-size:13px;color:#5b6b6b;margin-top:2px}
.mmf-pr s{opacity:.6;margin-right:4px}
.mmf-add{font:inherit!important;font-size:12.5px!important;font-weight:700!important;border:1.5px solid #397E83!important;color:#397E83!important;background:#fff!important;border-radius:999px!important;padding:6px 11px!important;cursor:pointer!important;flex:none!important;white-space:nowrap!important;text-transform:none!important;letter-spacing:0!important;box-shadow:none!important;line-height:1.2!important;min-height:0!important;text-decoration:none!important}
.mmf-add.done{background:#397E83!important;color:#fff!important}
.mmf-subline{margin:6px 0 0;padding:14px 16px;border-radius:14px;background:#f5faf9;text-align:center;font-size:14.5px;color:#2d3b3b}
.mmf-subline a{font-weight:700;color:#d65f84!important;text-decoration:none!important;white-space:nowrap}
.mmf-subline a:hover{text-decoration:underline!important}
.mmf-msg{text-align:center;color:#5b6b6b;padding:8px 0}
.mmf-tocart{display:none;margin:12px auto 0;text-align:center}
.mmf-tocart.on{display:block}
.mmf-tocart a{display:inline-block!important;font-weight:700!important;background:#397E83!important;color:#fff!important;border-radius:999px!important;padding:10px 20px!important;text-decoration:none!important}
@media (max-width:640px){.mmf{padding:20px 14px;border-radius:18px;margin:14px 10px 20px}.mmf-row{flex-direction:column;align-items:stretch;gap:6px}.mmf-lab{width:auto;text-align:left}.mmf-chips button{flex:1;min-width:0!important;padding:0!important}.mmf-u button{flex:0 0 calc(20% - 5px)}.mmf-list{grid-template-columns:1fr}.mmf-sum{flex-direction:column;align-items:stretch}.mmf-all{width:100%}}
</style>
<script>
(function(){
var C=window.mmfCfg,R=document.getElementById('mmf');if(!C||!R)return;
var q=function(s){return R.querySelector(s)},qa=function(s){return [].slice.call(R.querySelectorAll(s))};
var st={g:'',u:0,e:''},cache={},out=q('.mmf-out');
function esc(s){return String(s).replace(/[&<>"]/g,function(c){return{'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]})}
function save(){}
function load(g){if(cache[g])return Promise.resolve(cache[g]);return fetch(C.ajax+'?action=mmmd_finder&g='+g).then(function(r){return r.json()}).then(function(j){cache[g]=j&&j.success?j.data:{units:{},year:[]};return cache[g]})}
function setG(g){st.g=g;qa('.mmf-g button').forEach(function(b){b.classList.toggle('on',b.dataset.g===g)});out.innerHTML='<p class="mmf-msg">Loading grade '+esc(g)+'&hellip;</p>';
 return load(g).then(function(d){qa('.mmf-u button').forEach(function(b){var u=b.dataset.u;b.disabled=!(d.units[u]&&d.units[u].length)&&!(d.year&&d.year.length)});R.classList.add('ready');if(st.u&&(d.units[st.u]||(d.year&&d.year.length)))setU(st.u);else{st.u=0;qa('.mmf-u button').forEach(function(b){b.classList.remove('on')});out.innerHTML='<p class="mmf-msg">Now pick your unit.</p>'}save()})}
function setU(u){st.u=+u;qa('.mmf-u button').forEach(function(b){b.classList.toggle('on',+b.dataset.u===st.u)});render();save();track('finder_pick',{grade:st.g,unit:st.u})}
function track(n,p){try{if(window.gtag)gtag('event',n,p)}catch(e){}}
function card(it){return '<div class="mmf-it"><img src="'+esc(it.i)+'" alt="" loading="lazy"><div class="x"><a class="t" href="'+esc(it.u)+'">'+esc(it.t)+'</a><div class="mmf-pr">'+(it.r?'<s>'+esc(it.r)+'</s>':'')+esc(it.p)+'</div></div>'+(it.c?'<button type="button" class="mmf-add" data-id="'+it.id+'">Add</button>':'<a class="mmf-add" href="'+esc(it.u)+'">View</a>')+'</div>'}
function render(){var d=cache[st.g];if(!d||!st.u)return;var list=(d.units[st.u]||[]).filter(function(it){return !st.e||!it.e.length||it.e.indexOf(st.e)>-1});
 var h='<div class="mmf-sum"><h3>Grade '+esc(st.g)+', Unit '+st.u+(st.e?' &middot; '+esc(C.eds[st.e]):'')+'</h3>';
 var buy=list.filter(function(it){return it.c});if(buy.length>1)h+='<button type="button" class="mmf-all">Add all '+buy.length+' to cart</button>';h+='</div>';
 var yr=(d.year||[]).filter(function(it){var ed=(it.eu&&it.eu[st.u])||it.e;return !st.e||!ed.length||ed.indexOf(st.e)>-1});var b=null;
 if(!list.length&&!yr.length)h+='<p class="mmf-msg">Nothing for this unit in that edition yet.</p>';
 Object.keys(C.subs).forEach(function(s){var g=list.filter(function(it){return it.s===s});if(!g.length)return;h+='<div class="mmf-grp"><h4>'+esc(C.subs[s])+'</h4><div class="mmf-list">';
  g.forEach(function(it){h+=card(it)});h+='</div></div>'});
 if(yr.length){h+='<div class="mmf-grp mmf-yr"><h4>Full year resources (Unit '+st.u+' is inside)</h4><div class="mmf-list">';yr.forEach(function(it){h+=card(it)});h+='</div></div>'}
 h+='<div class="mmf-tocart"><a href="'+esc(C.cart)+'">Go to cart &rarr;</a></div>';
 h+='<p class="mmf-subline">Or get every unit, all year, plus the Teacher Tools with <a href="'+esc(C.sub)+'">Benchmark Complete for $'+Math.round(C.price)+' a month</a> &middot; <a href="'+esc(C.try)+'">try it free for 3 days</a>.</p>';
 out.innerHTML=h}
function add(id){var f=new FormData();f.append('product_id',id);f.append('quantity',1);return fetch(C.wc.replace('%%endpoint%%','add_to_cart'),{method:'POST',body:f,credentials:'same-origin'}).then(function(r){return r.json()}).then(function(j){try{if(window.jQuery)jQuery(document.body).trigger('wc_fragment_refresh')}catch(e){}return j})}
R.addEventListener('click',function(e){var b=e.target.closest('button');if(!b||!R.contains(b))return;
 if(b.dataset.g){setG(b.dataset.g);track('finder_grade',{grade:b.dataset.g})}
 else if(b.dataset.u&&!b.disabled)setU(b.dataset.u);
 else if(b.classList.contains('mmf-add')&&b.dataset.id&&!b.classList.contains('done')){b.textContent='Adding…';add(b.dataset.id).then(function(){b.textContent='Added ✓';b.classList.add('done');q('.mmf-tocart').classList.add('on')});track('finder_add',{grade:st.g,unit:st.u})}
 else if(b.classList.contains('mmf-all')){b.disabled=true;b.textContent='Adding…';var ids=qa('.mmf-grp:not(.mmf-yr) .mmf-add[data-id]:not(.done)');var chain=Promise.resolve();ids.forEach(function(x){chain=chain.then(function(){return add(x.dataset.id).then(function(){x.textContent='Added ✓';x.classList.add('done')})})});chain.then(function(){b.textContent='All added ✓';q('.mmf-tocart').classList.add('on')});track('finder_add_all',{grade:st.g,unit:st.u})}
});
q('.mmf-ed').addEventListener('change',function(){st.e=this.value;save();render()});
var p=new URLSearchParams(location.search),saved={};try{localStorage.removeItem('mmf')}catch(e){}
var g=p.get('grade')||saved.g,u=+(p.get('unit')||saved.u||0);st.e=p.get('edition')||saved.e||'';if(st.e&&!C.eds[st.e])st.e='';q('.mmf-ed').value=st.e;
if(g&&/^[1-5]$/.test(g)){st.u=u;setG(g).then(function(){if(p.get('grade'))R.scrollIntoView({behavior:'smooth',block:'start'})})}
})();
</script>
	<?php
}, 30 );
