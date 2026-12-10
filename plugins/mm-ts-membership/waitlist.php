<?php
/* 0.20.0: the waitlist "take a number" record.
   Each person who joins the waitlist gets their place in line (1, 2, 3...), saved on this site only, never in Kit.
   The count is always the real number of people in this record. There is no starting number or extra on purpose. */
if(!defined('ABSPATH'))exit;

function mmtsm_wl_table(){global $wpdb;return $wpdb->prefix.'mmtsm_waitlist';}
function mmtsm_wl_install(){
  global $wpdb;$t=mmtsm_wl_table();$cc=$wpdb->get_charset_collate();
  require_once ABSPATH.'wp-admin/includes/upgrade.php';
  dbDelta("CREATE TABLE $t (
    id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
    num int(10) unsigned NOT NULL,
    email varchar(190) NOT NULL,
    first varchar(100) NOT NULL DEFAULT '',
    created datetime NOT NULL,
    PRIMARY KEY  (id),
    UNIQUE KEY email (email),
    UNIQUE KEY num (num)
  ) $cc;");
  update_option('mmtsm_wl_dbv','1');
}
function mmtsm_wl_ready(){if(get_option('mmtsm_wl_dbv')!=='1')mmtsm_wl_install();}
add_action('admin_init','mmtsm_wl_ready');

function mmtsm_wl_count(){mmtsm_wl_ready();global $wpdb;return (int)$wpdb->get_var('SELECT COUNT(*) FROM '.mmtsm_wl_table());}
function mmtsm_wl_find($email){mmtsm_wl_ready();global $wpdb;return $wpdb->get_row($wpdb->prepare('SELECT * FROM '.mmtsm_wl_table().' WHERE email=%s',strtolower($email)));}

/* Their place in line. The same email always gets back the number it already has. */
function mmtsm_wl_take($email,$first){
  mmtsm_wl_ready();global $wpdb;$t=mmtsm_wl_table();$email=strtolower($email);
  $row=mmtsm_wl_find($email);if($row)return (int)$row->num;
  for($i=0;$i<5;$i++){
    $next=(int)$wpdb->get_var("SELECT COALESCE(MAX(num),0)+1 FROM $t");
    $ok=$wpdb->query($wpdb->prepare("INSERT IGNORE INTO $t (num,email,first,created) VALUES (%d,%s,%s,%s)",$next,$email,mb_substr($first,0,100),current_time('mysql',true)));
    if($ok)return $next;
    $row=mmtsm_wl_find($email);if($row)return (int)$row->num; /* joined at the same moment from two tabs */
  }
  return 0;
}

/* Doors as the sales page shortcodes see them. Admins can preview the other state with ?mmtsm_doors_preview=open or closed. */
function mmtsm_sc_doors_open(){
  if(!empty($_GET['mmtsm_doors_preview'])&&current_user_can('manage_options'))return $_GET['mmtsm_doors_preview']==='open';
  return mmtsm_doors_open();
}

/* GET /wp-json/mmtsm/v1/waitlist-count?min=25 : only the number, never names or emails. null while doors are open or below min. */
add_action('rest_api_init',function(){
  register_rest_route('mmtsm/v1','/waitlist-count',array('methods'=>'GET','permission_callback'=>'__return_true','callback'=>function($r){
    nocache_headers();
    $min=max(0,(int)$r->get_param('min'));
    if(mmtsm_doors_open())return array('count'=>null);
    $n=mmtsm_wl_count();
    return array('count'=>$n<$min?null:$n);
  }));
});

/* [mmtsm_waitlist_count min="25" text="{count} teachers are already in line"]
   A small placeholder the page fills from the endpoint, so the page cache never shows an old number. */
add_shortcode('mmtsm_waitlist_count',function($a){
  $a=shortcode_atts(array('min'=>0,'text'=>'{count}'),$a);
  if(mmtsm_sc_doors_open())return '';
  $min=max(0,(int)$a['min']);
  static $js=false;
  $o='<span class="mmtsm-wl-count" data-min="'.$min.'" data-text="'.esc_attr((string)$a['text']).'" hidden></span>';
  if(!$js){$js=true;$o.='<script>'.mmtsm_wl_count_js().'</script>';}
  return $o;
});
function mmtsm_wl_count_js(){
  $u=esc_url_raw(rest_url('mmtsm/v1/waitlist-count'));
  return '(function(){if(window.mmtsmWlCount)return;window.mmtsmWlCount=function(){document.querySelectorAll(".mmtsm-wl-count").forEach(function(s){fetch('.wp_json_encode($u).'+"?min="+encodeURIComponent(s.getAttribute("data-min")||0)+"&_="+Date.now(),{credentials:"omit",cache:"no-store"}).then(function(r){return r.json()}).then(function(j){if(j&&typeof j.count==="number"){s.textContent=(s.getAttribute("data-text")||"{count}").split("{count}").join(String(j.count));s.hidden=false}else{s.textContent="";s.hidden=true}}).catch(function(){})})};if(document.readyState==="loading")document.addEventListener("DOMContentLoaded",window.mmtsmWlCount);else window.mmtsmWlCount();})();';
}

/* What the page does after a successful join: fill the number, flip the ticket, tell other code, refresh the count. */
function mmtsm_wl_joined_js(){
  return 'function mmtsmWlJoined(n){if(!n)return;document.querySelectorAll("[data-mmtsm-wl-number]").forEach(function(e){e.textContent=String(n)});document.documentElement.classList.add("mmtsm-wl-joined");try{document.dispatchEvent(new CustomEvent("mmtsm:waitlist-joined",{detail:{number:n}}))}catch(e){}if(window.mmtsmWlCount)window.mmtsmWlCount()}';
}

/* ---------- Go live screen: who is on the waitlist ---------- */
function mmtsm_wl_admin_box(){
  mmtsm_wl_ready();global $wpdb;$t=mmtsm_wl_table();
  if(isset($_POST['mmtsm_wl_del'])&&check_admin_referer('mmtsm_wl')){
    $id=(int)$_POST['mmtsm_wl_del'];$wpdb->delete($t,array('id'=>$id),array('%d'));
    echo '<div class="updated"><p>Removed from the site waitlist. Kit is not changed, so remove the waitlist tag there too if you need to.</p></div>';
  }
  $rows=$wpdb->get_results("SELECT * FROM $t ORDER BY num ASC LIMIT 500");$n=mmtsm_wl_count();
  echo '<div class="mc"><h3>Waitlist: '.$n.' on the waitlist</h3><p>Everyone who joined the waitlist on the sales page, with their number in line. This is the real count the [mmtsm_waitlist_count] shortcode shows. It is separate from the "joined on the site" number on the Members page, which counts people who paid.</p>';
  if(!$rows){echo '<p>Nobody yet.</p></div>';return;}
  echo '<form method="post">';wp_nonce_field('mmtsm_wl');
  echo '<table class="widefat striped" style="max-width:760px"><thead><tr><th>Number</th><th>First name</th><th>Email</th><th>Joined</th><th></th></tr></thead><tbody>';
  foreach($rows as $r){
    echo '<tr><td>'.(int)$r->num.'</td><td>'.esc_html($r->first).'</td><td>'.esc_html($r->email).'</td><td>'.esc_html(wp_date('M j, Y g:i a',strtotime($r->created.' UTC'))).'</td><td><button class="button-link" style="color:#b32d2e" name="mmtsm_wl_del" value="'.(int)$r->id.'">Remove</button></td></tr>';
  }
  echo '</tbody></table></form>';
  if($n>500)echo '<p>Showing the first 500.</p>';
  echo '</div>';
}

/* Privacy tools (Tools > Export or Erase Personal Data) include the waitlist record. */
add_filter('wp_privacy_personal_data_exporters',function($e){$e['mmtsm_wl']=array('exporter_friendly_name'=>'The Thinking Space waitlist','callback'=>function($email){
  $r=mmtsm_wl_find($email);$d=array();
  if($r)$d[]=array('group_id'=>'mmtsm_wl','group_label'=>'The Thinking Space waitlist','item_id'=>'mmtsm-wl-'.$r->id,'data'=>array(array('name'=>'Email','value'=>$r->email),array('name'=>'First name','value'=>$r->first),array('name'=>'Number in line','value'=>(string)$r->num),array('name'=>'Joined','value'=>$r->created)));
  return array('data'=>$d,'done'=>true);
});return $e;});
add_filter('wp_privacy_personal_data_erasers',function($e){$e['mmtsm_wl']=array('eraser_friendly_name'=>'The Thinking Space waitlist','callback'=>function($email){
  global $wpdb;mmtsm_wl_ready();$n=(int)$wpdb->delete(mmtsm_wl_table(),array('email'=>strtolower($email)),array('%s'));
  return array('items_removed'=>$n>0,'items_retained'=>false,'messages'=>array(),'done'=>true);
});return $e;});
