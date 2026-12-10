<?php
/* 0.19.0: the sales page can be an Elementor page you edit yourself.
   Thinking Space > Go live > Sales page picks the page. Blank keeps the built-in sales page.
   The shortcodes below give the parts that need logic (doors, prices, waitlist, sign in) as plain text or plain markup,
   so all of the look stays in Elementor. */
if(!defined('ABSPATH'))exit;

function mmtsm_sales_page_id(){return (int)get_option('mmtsm_sales_page_id',0);}

/* The Elementor page's content, or '' when no page is chosen, Elementor is off, or the page has no Elementor content. */
function mmtsm_sales_elementor(){
  $id=mmtsm_sales_page_id();if(!$id)return '';
  $p=get_post($id);if(!$p||$p->post_type!=='page'||$p->post_status==='trash')return '';
  if(!class_exists('\Elementor\Plugin'))return '';
  static $busy=false;if($busy)return '';$busy=true; /* never draws itself inside itself */
  $h='';
  try{$h=(string)\Elementor\Plugin::instance()->frontend->get_builder_content_for_display($id,true);}catch(Throwable $e){$h='';}
  $busy=false;
  return trim($h)===''?'':$h;
}

/* What a visitor who cannot open the members area sees: the chosen Elementor page, or the built-in sales page. */
function mmtsm_sales_output($signin=true){
  $h=mmtsm_sales_elementor();
  return $h!==''?$h:mmtsm_sales_page($signin);
}

/* ---------- shortcodes ---------- */
function mmtsm_sc_plan($a){
  $a=shortcode_atts(array('plan'=>'monthly'),$a);
  $pl=strtolower(trim((string)$a['plan']));
  return in_array($pl,array('annual','year','yearly'),true)?'year':'month';
}
function mmtsm_sc_product($per){
  $JP=mmtsm_join_pick();$id=(int)($JP[$per]??0);
  $p=($id&&function_exists('wc_get_product'))?wc_get_product($id):null;
  $price=($p&&$p->get_price()!=='')?(float)$p->get_price():($per==='year'?170:17);
  return array($id,$price);
}
function mmtsm_sc_money($n){return '$'.rtrim(rtrim(number_format((float)$n,2),'0'),'.');}

/* [mmtsm_join_url plan="monthly|annual"] : a link only. Checkout for anyone who may buy (doors open, admins,
   resource subscribers with a priority seat, current members), otherwise #join-waitlist. Same rule checkout uses. */
add_shortcode('mmtsm_join_url',function($a){
  $per=mmtsm_sc_plan($a);
  if(!mmtsm_join_can_buy())return '#join-waitlist';
  list($id)=mmtsm_sc_product($per);if(!$id)return '#join-waitlist';
  $co=function_exists('wc_get_checkout_url')?wc_get_checkout_url():home_url('/checkout/');
  return esc_url(add_query_arg('add-to-cart',$id,$co));
});

/* [mmtsm_join_label plan="monthly|annual"] : the button wording only, matching where the link goes. */
add_shortcode('mmtsm_join_label',function($a){
  $per=mmtsm_sc_plan($a);
  if(!mmtsm_join_can_buy())return 'Join the waitlist';
  list(,$price)=mmtsm_sc_product($per);
  return esc_html($per==='year'?'Join for the year, '.mmtsm_sc_money($price):'Join monthly, '.mmtsm_sc_money($price).' a month');
});

/* [mmtsm_doors_open]...[/mmtsm_doors_open] and [mmtsm_doors_closed]...[/mmtsm_doors_closed] */
add_shortcode('mmtsm_doors_open',function($a,$c=''){return mmtsm_sc_doors_open()?do_shortcode((string)$c):'';});
add_shortcode('mmtsm_doors_closed',function($a,$c=''){return mmtsm_sc_doors_open()?'':do_shortcode((string)$c);});

/* [mmtsm_waitlist_form] : shows only while the doors are closed. */
add_shortcode('mmtsm_waitlist_form',function($a=array()){
  $a=shortcode_atts(array('button'=>'Add me to the list'),$a);$btn=trim((string)$a['button']);if($btn==='')$btn='Add me to the list';
  if(mmtsm_sc_doors_open())return '';
  static $n=0;$n++;$id='join-waitlist'.($n>1?'-'.$n:'');
  $admin=current_user_can('manage_options');$tag=(int)get_option('mmtsm_kit_waitlist',0);
  $ajax=esc_url(admin_url('admin-ajax.php'));
  $o='<div class="mmtsm-wl" id="'.$id.'"><form novalidate>'
    .'<label>First name<input type="text" name="first" autocomplete="given-name"></label>'
    .'<label>Email<input type="email" name="email" required autocomplete="email"></label>'
    .'<input type="text" name="website" tabindex="-1" autocomplete="off" class="mmtsm-wl-hp" aria-hidden="true">'
    .'<button type="submit">'.esc_html($btn).'</button>'
    .'<p class="mmtsm-wl-msg" role="status" aria-live="polite"></p></form>';
  if($admin&&!$tag)$o.='<p class="mmtsm-wl-adm">Only you can see this: the waitlist form saves nothing until you add a Waitlist tag ID under Thinking Space &gt; Go live.</p>';
  $o.='</div>';
  if($n===1)$o.='<style>.mmtsm-wl,.mmtsm-wl *{box-sizing:border-box}.mmtsm-wl{max-width:100%}.mmtsm-wl form{display:grid;gap:12px;margin:0}.mmtsm-wl label{display:grid;gap:4px;margin:0}.mmtsm-wl input[type=text],.mmtsm-wl input[type=email]{width:100%;max-width:100%;min-height:46px}.mmtsm-wl button{min-height:46px;max-width:100%;cursor:pointer}.mmtsm-wl .mmtsm-wl-hp{position:absolute!important;left:-9999px!important;width:1px;height:1px;overflow:hidden}.mmtsm-wl-msg{margin:0;min-height:1.4em}.mmtsm-wl-adm{background:#FFF4CC;border-radius:10px;padding:10px 14px;margin:12px 0 0;font-size:14px}</style>';
  $o.='<script>window.mmtsmWlJoined=window.mmtsmWlJoined||'.mmtsm_wl_joined_js().';(function(){var w=document.getElementById('.wp_json_encode($id).');if(!w)return;var f=w.querySelector("form"),m=w.querySelector(".mmtsm-wl-msg");f.addEventListener("submit",function(e){e.preventDefault();m.textContent="One moment...";var d=new FormData(f);d.append("action","mmtsm_waitlist");fetch('.wp_json_encode($ajax).',{method:"POST",body:d,credentials:"same-origin"}).then(function(r){return r.json()}).then(function(j){m.textContent=j.m||(j.ok?"You are on the list.":"Please try again.");if(j.ok){f.querySelectorAll("input,button").forEach(function(x){x.disabled=true});if(j.number)window.mmtsmWlJoined(j.number)}}).catch(function(){m.textContent="Something went wrong. Please try again."})})})();</script>';
  return $o;
});

/* [mmtsm_signin] : the "Already a member? Sign in" box. Nothing for someone already signed in. */
add_shortcode('mmtsm_signin',function(){
  if(is_user_logged_in())return '';
  static $css=false;
  $o='<div class="mmtsm-si" id="signin"><h2>Already a member? Sign in.</h2><p>Use the same login you use for your downloads on this site.</p>'.mmtsm_signin_form().'</div>';
  if(!$css){$css=true;$o.='<style>.mmtsm-si,.mmtsm-si *{box-sizing:border-box}.mmtsm-si{max-width:100%}.mmtsm-si input[type=text],.mmtsm-si input[type=password],.mmtsm-si input[type=email]{width:100%;max-width:100%;min-height:46px}.mmtsm-si input[type=submit],.mmtsm-si button{max-width:100%;min-height:46px;cursor:pointer}</style>';}
  return $o;
});

/* ---------- Go live screen: the Sales page setting ---------- */
function mmtsm_sales_page_box(){
  if(isset($_POST['mmtsm_spage'])&&check_admin_referer('mmtsm_sp')){
    $id=(int)($_POST['sales_page']??0);
    if($id&&get_post_type($id)!=='page')$id=0;
    update_option('mmtsm_sales_page_id',$id);mmtsm_sales_purge();
    echo '<div class="updated"><p>'.($id?'Saved. Logged out visitors at /thinking-space/ now see "'.esc_html(get_the_title($id)).'".':'Saved. Logged out visitors see the built-in sales page.').'</p></div>';
  }
  $cur=mmtsm_sales_page_id();
  $pages=get_posts(array('post_type'=>'page','post_status'=>array('publish','draft','pending','private'),'numberposts'=>-1,'orderby'=>'title','order'=>'ASC','suppress_filters'=>true));
  $el=class_exists('\Elementor\Plugin');
  echo '<form method="post" class="mc"><h3>Sales page</h3><p>The page logged out visitors see at <a href="'.esc_url(mmtsm_member_url_safe()).'" target="_blank">/thinking-space/</a>. Pick an Elementor page (drafts are listed too, and the page can stay a draft). Leave it blank for the built-in sales page. Members who are signed in always get the members area.</p>';
  if(!$el)echo '<p><b>Elementor is off,</b> so the built-in sales page shows no matter what is picked here.</p>';
  wp_nonce_field('mmtsm_sp');
  echo '<p><select name="sales_page" style="max-width:100%"><option value="0">Built-in sales page (blank)</option>';
  foreach($pages as $p){
    $st=$p->post_status==='publish'?'':' ('.$p->post_status.')';
    echo '<option value="'.(int)$p->ID.'"'.selected($cur,$p->ID,false).'>'.esc_html(($p->post_title!==''?$p->post_title:'(no title)').$st.' #'.$p->ID).'</option>';
  }
  echo '</select> <button class="button button-primary" name="mmtsm_spage" value="1">Save</button></p>';
  if($cur&&$el&&get_post($cur)&&!get_post_meta($cur,'_elementor_edit_mode',true))echo '<p style="color:#b32d2e">This page was not built with Elementor, so the built-in sales page shows instead.</p>';
  echo '<details><summary>Shortcodes for the Elementor page</summary><ul style="list-style:disc;padding-left:22px">'
    .'<li><code>[mmtsm_join_url plan="monthly"]</code> and <code>[mmtsm_join_url plan="annual"]</code>: the button link. Checkout for anyone who can buy right now, otherwise #join-waitlist.</li>'
    .'<li><code>[mmtsm_join_label plan="monthly"]</code> and <code>[mmtsm_join_label plan="annual"]</code>: the button wording, with the price from the product.</li>'
    .'<li><code>[mmtsm_waitlist_form]</code>: the waitlist form, only while doors are closed. Add <code>button="Get my number"</code> to change the button wording.</li>'
    .'<li><code>[mmtsm_waitlist_count]</code>: the real number on the waitlist. <code>min="25"</code> hides it until 25 people have joined, and <code>text="{count} teachers are already in line"</code> sets the wording.</li>'
    .'<li>Anything with <code>data-mmtsm-wl-number</code> gets the visitor\'s number after they join, and the page gets the class <code>mmtsm-wl-joined</code>.</li>'
    .'<li><code>[mmtsm_signin]</code>: the "Already a member? Sign in" box.</li>'
    .'<li><code>[mmtsm_doors_open]</code>...<code>[/mmtsm_doors_open]</code> and <code>[mmtsm_doors_closed]</code>...<code>[/mmtsm_doors_closed]</code>: show what is inside only while doors are open, or only while closed.</li>'
    .'</ul></details></form>';
}

/* Admin preview: /thinking-space/?mmtsm_sales_preview=PAGEID shows that Elementor page the way the sales page would,
   without choosing it in the setting. Only admins, and you see the buttons as an admin (checkout links). */
add_filter('do_shortcode_tag',function($out,$tag){
  if($tag!=='thinking_space_membership'||empty($_GET['mmtsm_sales_preview'])||!current_user_can('manage_options'))return $out;
  $id=(int)$_GET['mmtsm_sales_preview'];if(!$id||get_post_type($id)!=='page'||!class_exists('\Elementor\Plugin'))return $out;
  $h='';try{$h=(string)\Elementor\Plugin::instance()->frontend->get_builder_content_for_display($id,true);}catch(Throwable $e){}
  if(trim($h)==='')return '<p style="padding:20px;background:#FFF4CC">That page has no Elementor content to show.</p>';
  return '<p style="margin:0;padding:10px 16px;background:#FFF4CC;text-align:center;font-size:14px">Admin preview of "'.esc_html(get_the_title($id)).'". Visitors do not see this until it is chosen under Thinking Space &gt; Go live &gt; Sales page.</p>'.$h;
},45,2);
