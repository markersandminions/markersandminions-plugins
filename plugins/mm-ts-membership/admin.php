<?php
if(!defined('ABSPATH'))exit;
/* ===== Thinking Space admin: dashboard, members, content screens ===== */
require_once MMTSM_DIR.'captions.php';
require_once MMTSM_DIR.'order.php';
function mmtsm_tabs(){$o=array();foreach(mmtsm_groups() as $g)foreach($g[1] as $slug=>$label)$o[$slug]=$label;return $o;}
/* 0.18.0: the admin pages in five groups. The first page of each group is the one in the WordPress sidebar. */
function mmtsm_groups(){return array(
  'home'=>array('Dashboard',array('mmtsm_home'=>'Dashboard')),
  'content'=>array('Content',array('mmtsm_content'=>'Course and wording','mmtsm_ws'=>'Workshops','mmtsm_colls'=>'Collections','mmtsm_strats'=>'Your strategies','mmtsm_hand'=>'Handouts','mmtsm_paths'=>'Paths','mmtsm_order'=>'Order','mmtsm_videos'=>'Videos','mmtsm_captions'=>'Captions','mmtsm_ex'=>'Video types')),
  'members'=>array('Members',array('mmtsm_members'=>'Members','mmtsm_profiles'=>'Member Profiles')),
  'messages'=>array('Messages',array('mmtsm_comments'=>'Comments','mmtsm_lounge'=>'Lounge','mmtsm_inbox'=>'Inbox','mmtsm_announce'=>'Announcements','mmtsm_journey'=>'Welcome journey')),
  'settings'=>array('Settings',array('mmtsm_join'=>'Go live','mmtsm_sales'=>'Sales page','mmtsm'=>'Settings')),
);}
function mmtsm_group_of($slug){foreach(mmtsm_groups() as $k=>$g){if(isset($g[1][$slug]))return $k;}return 'home';}
function mmtsm_is_ours(){return isset($_GET['page'])&&($_GET['page']==='mmtsm'||strpos($_GET['page'],'mmtsm_')===0);}
function mmtsm_member_url(){$p=get_page_by_path('thinking-space');return $p?get_permalink($p):home_url('/thinking-space/');}
function mmtsm_aurl($p,$x=array()){return esc_url(add_query_arg(array_merge(array('page'=>$p),$x),admin_url('admin.php')));}
function mmtsm_throttle($k,$max,$secs){$t='mmtsm_t_'.$k.'_'.get_current_user_id();$n=(int)get_transient($t);if($n>=$max)return false;set_transient($t,$n+1,$secs);return true;}
function mmtsm_ago($ts){return $ts?human_time_diff($ts).' ago':'never';}
function mmtsm_ref_label($ref){
  static $m=null;if($m===null){$m=array();foreach(mmtsm_slots() as $s)$m[$s['key']]=$s['t'];}
  $p=substr($ref,0,2);$r=substr($ref,2);
  if($p==='w:')return 'Workshop: '.($m[$r]??$r);
  if($p==='l:'){$r2=strpos($r,'k:')===0?substr($r,2):$r;return 'Video Library: '.($m[$r2]??$r2);}
  if($p==='c:'){if(ctype_digit($r)){$lg=mmtsm_legacy_keys()['course'];$r=$lg[(int)$r]??$r;}return 'Course lesson: '.($m[$r]??$r);}
  if($p==='e:')return 'Book study '.$r;
  if($p==='p:'){foreach(mmtsm_paths() as $pa){if(sanitize_title($pa['n'])===$r)return 'Path: '.$pa['n'];}return 'Path: '.$r;}
  if($p==='x:'){$q=explode(':',$r);foreach(mmtsm_colls() as $cl){if($cl['id']===$q[0]){foreach($cl['items'] as $it){if((string)$it['id']===($q[1]??''))return $cl['name'].': '.$it['t'];}return $cl['name'];}}return $ref;}
  return $ref;
}
add_filter('admin_body_class',function($c){return mmtsm_is_ours()?$c.' mma-on':$c;});
add_action('in_admin_header',function(){
  if(!mmtsm_is_ours())return;
  $cur=$_GET['page'];$live=mmtsm_live();
  echo '<style>
.mma-on #wpcontent{background:#F4F9F8}.mma-on #wpbody-content{padding-bottom:40px}
.mma-top{margin:0 -20px 18px;padding:18px 28px 0;background:linear-gradient(180deg,#C9E5DE,#EAF5F2);border-bottom:1px solid #DCEBE7}
.mma-top h2{margin:0 0 12px;font-size:22px;color:#1F2A2A;display:flex;align-items:center;gap:12px;flex-wrap:wrap}
.mma-pill{font-size:12px;font-weight:600;border-radius:999px;padding:4px 12px;background:#fff;color:#397E83}
.mma-pill.live{background:#397E83;color:#fff}.mma-pill.off{background:#F8EDB6;color:#6b5a00}
.mma-nav{display:flex;gap:4px;flex-wrap:wrap}.mma-nav a{padding:10px 16px;border-radius:14px 14px 0 0;text-decoration:none;color:#397E83;font-weight:600;font-size:14px}
.mma-nav a:hover{background:rgba(255,255,255,.6)}.mma-nav a.on{background:#F4F9F8;color:#1F2A2A}
.mma-sub{display:flex;gap:6px;flex-wrap:wrap;margin:0 -28px;padding:10px 28px;background:#F4F9F8}.mma-sub a{padding:6px 14px;border-radius:999px;text-decoration:none;color:#397E83;font-weight:600;font-size:13px;background:#fff;box-shadow:0 1px 4px rgba(31,42,42,.06)}.mma-sub a.on{background:#397E83;color:#fff}
.mma-on .wrap{max-width:1120px;margin:0 auto}.mma-on .wrap>h1{font-size:28px;font-weight:700;color:#1F2A2A;margin:6px 0 10px}
.mma-on .button-primary{background:#DE8199!important;border-color:#DE8199!important;border-radius:999px;padding:3px 22px;box-shadow:none;font-weight:600;color:#fff}
.mma-on .button{border-radius:999px;border-color:#BFDCD6;color:#397E83;background:#fff}
.mma-on input[type=text],.mma-on input[type=number],.mma-on input[type=email],.mma-on input[type=password],.mma-on select,.mma-on textarea{border:2px solid #E2E2E2;border-radius:12px;padding:6px 12px;box-shadow:none}
.mma-on input:focus,.mma-on select:focus,.mma-on textarea:focus{border-color:#5FA6A9;box-shadow:none}
.mma-on .widefat{border:0;border-radius:16px;overflow:hidden;box-shadow:0 2px 12px rgba(31,42,42,.06)}
.mma-on .widefat th{background:#EAF5F2;color:#1F2A2A;border:0}.mma-on .widefat td{border:0}
.mc{background:#fff;border-radius:18px;padding:20px 22px;box-shadow:0 2px 12px rgba(31,42,42,.06);margin:0 0 16px}
.mc h3{margin:0 0 10px;font-size:17px;color:#1F2A2A}.mc p{color:#4b5a5a}
.mg{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;margin-bottom:16px}
.mt{background:#fff;border-radius:18px;padding:18px 20px;box-shadow:0 2px 12px rgba(31,42,42,.06)}.mt b{display:block;font-size:34px;color:#397E83;line-height:1.1}.mt span{color:#5a6a6a;font-size:13px}
.mck{list-style:none;margin:0;padding:0}.mck li{display:flex;gap:12px;align-items:center;padding:10px 0;border-bottom:1px solid #EEF3F2}.mck li:last-child{border:0}
.mdot{width:24px;height:24px;border-radius:50%;flex:0 0 24px;display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:700}
.mdot.ok{background:#397E83;color:#fff}.mdot.no{background:#F8EDB6;color:#6b5a00}.mck a{margin-left:auto}
.mchip{display:inline-block;padding:2px 10px;border-radius:999px;font-size:12px;font-weight:600;background:#EAF5F2;color:#397E83}.mchip.warn{background:#F8EDB6;color:#6b5a00}.mchip.bad{background:#F9DDE3;color:#a02a4a}
.mrow{display:flex;gap:10px;flex-wrap:wrap;align-items:center}
.mact a,.mact button{margin-right:8px}
.mdet{background:#fff;border-radius:16px;margin:0 0 12px;box-shadow:0 2px 12px rgba(31,42,42,.06)}.mdet>summary{cursor:pointer;padding:14px 20px;font-weight:700;font-size:16px;list-style:none;display:flex;gap:12px;align-items:center}
.mdet>summary::-webkit-details-marker{display:none}.mdet table{margin:0}
.mempty{padding:30px;text-align:center;color:#5a6a6a}
.mc .mpost{font-size:15px;color:#1F2A2A;margin:0 0 4px;white-space:pre-line}
.mtag{display:inline-block;margin:2px 0 6px;padding:2px 12px;border-radius:999px;background:#C9E5DE;color:#1F2A2A;font-size:13px;font-weight:700}
.mfeed li{padding:8px 0;border-bottom:1px solid #EEF3F2;list-style:none}
</style>';
  echo '<div class="mma-top"><h2>Thinking Space <span class="mma-pill '.($live?'live':'off').'">'.($live?'Live for members':'Private: only you and test members').'</span></h2><div class="mma-nav">';
  $G=mmtsm_groups();$cg=mmtsm_group_of($cur);
  foreach($G as $k=>$g){$first=array_keys($g[1])[0];echo '<a class="'.($k===$cg?'on':'').'" href="'.mmtsm_aurl($first).'">'.esc_html($g[0]).'</a>';}
  echo '</div>';
  if(count($G[$cg][1])>1){echo '<div class="mma-sub">';foreach($G[$cg][1] as $slug=>$label)echo '<a class="'.($cur===$slug?'on':'').'" href="'.mmtsm_aurl($slug).'">'.esc_html($label).'</a>';echo '</div>';}
  echo '</div>';
});
add_action('admin_menu',function(){
  add_menu_page('Thinking Space','Thinking Space','manage_options','mmtsm_home','', 'dashicons-welcome-learn-more',58);
  $fn=array('mmtsm_home'=>'home','mmtsm_join'=>'join','mmtsm_sales'=>'sales','mmtsm_members'=>'members','mmtsm_videos'=>'videos','mmtsm_captions'=>'captions','mmtsm_ex'=>'ex','mmtsm_ws'=>'ws','mmtsm_order'=>'order','mmtsm_colls'=>'colls','mmtsm_strats'=>'strats','mmtsm_hand'=>'hand','mmtsm_paths'=>'paths','mmtsm_comments'=>'comments','mmtsm_lounge'=>'lounge','mmtsm_inbox'=>'inbox','mmtsm_journey'=>'journey','mmtsm_announce'=>'announce','mmtsm'=>'settings','mmtsm_content'=>'content');
  foreach(mmtsm_groups() as $g){$first=true;foreach($g[1] as $slug=>$label){if(!isset($fn[$slug])){$first=false;continue;}add_submenu_page('mmtsm_home',$label,$first?$g[0]:$label,'manage_options',$slug,'mmtsm_page_'.$fn[$slug]);$first=false;}}
});
/* 0.18.0: only the five group pages show in the WordPress sidebar; every page stays reachable from the tabs at the top */
add_action('admin_head',function(){
  $keep=array();foreach(mmtsm_groups() as $g)$keep[]=array_keys($g[1])[0];
  $hide=array_diff(array_keys(mmtsm_tabs()),$keep);
  $sel=array();foreach($hide as $s)$sel[]='#toplevel_page_mmtsm_home .wp-submenu li:has(> a[href$="page='.$s.'"])';
  echo '<style>'.implode(',',$sel).'{display:none}</style>';
});
add_action('admin_init',function(){
  if(!isset($_GET['mmtsm_csv'])||!current_user_can('manage_options')||!check_admin_referer('mmtsm_csv'))return;
  header('Content-Type: text/csv');header('Content-Disposition: attachment; filename="thinking-space-members.csv"');
  $o=fopen('php://output','w');fputcsv($o,array('Name','Email','Plan','Last active','Workshops completed','PD hours','Reflections','Team search','Workshop videos finished (checked against video progress)'));
  foreach(mmtsm_member_rows() as $r)fputcsv($o,array($r['name'],$r['email'],$r['plan'],$r['seen']?date('Y-m-d',$r['seen']):'',$r['w'],$r['h'],$r['rf'],$r['vis']?'on':'off',$r['vw']));
  exit;
});
function mmtsm_plan_of($email){$jp=function_exists('mmtsm_join_plan_email')?mmtsm_join_plan_email($email):'';if($jp==='annual')return 'Annual';if($jp==='monthly')return 'Monthly';return in_array(strtolower($email),array_filter(array_map('strtolower',array_map('trim',preg_split('/[\s,;]+/',(string)get_option('mmtsm_monthly',''))))),true)?'Monthly':'Annual';}
function mmtsm_member_rows(){
  global $wpdb;$t=$wpdb->prefix.'mmtsm_items';
  $rf=array();foreach($wpdb->get_results("SELECT uid,COUNT(*) c FROM $t WHERE kind='resp' AND flag=0 GROUP BY uid") as $r)$rf[(int)$r->uid]=(int)$r->c;
  $rows=array();$seenEmails=array();
  foreach(mmtsm_state_users() as $u){
    $uid=(int)$u->ID;$st=mmtsm_user_state($uid);$sx=mmtsm_stat_of($uid);$ud=get_userdata($uid);
    $seenEmails[strtolower($u->user_email)]=1;
    $rows[]=array('name'=>trim($ud->first_name.' '.$ud->last_name)?:$ud->display_name,'id'=>$uid,'email'=>$u->user_email,'plan'=>mmtsm_plan_of($u->user_email),'src'=>(isset(mmtsm_circle_emails()[strtolower($u->user_email)])?'Circle':(mmtsm_join_plan_email($u->user_email)?'Site':'')),'seen'=>(int)get_user_meta($uid,'mmtsm_seen',true),'w'=>$sx['w'],'h'=>$sx['h'],'rf'=>$rf[$uid]??0,'vw'=>mmtsm_verified_ws($uid),'vis'=>!empty($st['vis']),'in'=>mmtsm_active_email($u->user_email)||user_can($uid,'manage_options'));
  }
  usort($rows,function($a,$b){return $b['seen']<=>$a['seen'];});
  return $rows;
}
function mmtsm_slot_stats(){
  $map=get_option('mmtsm_vmap',array());if(!is_array($map))$map=array();
  $slots=mmtsm_slots();$miss=array();$have=0;
  foreach($slots as $s){if(isset($map[$s['key']]))$have++;else $miss[]=$s;}
  return array('total'=>count($slots),'have'=>$have,'miss'=>$miss);
}
/* ---------- Dashboard ---------- */
function mmtsm_page_home(){
  global $wpdb;$t=$wpdb->prefix.'mmtsm_items';
  if(isset($_POST['mmtsm_golive'])&&check_admin_referer('mmtsm_g')){update_option('mmtsm_live',$_POST['mmtsm_golive']==='1'?1:0);echo '<div class="updated"><p>'.($_POST['mmtsm_golive']==='1'?'You are live. Circle members can now open The Thinking Space.':'Back to private. Only you and test members can open it.').'</p></div>';}
  if(isset($_POST['mmtsm_refresh'])&&check_admin_referer('mmtsm_g')){delete_transient('mmtsm_circle');delete_transient('mmtsm_bunny');echo '<div class="updated"><p>Refreshed. The member list and Bunny library will reload on the next visit.</p></div>';}
  $live=mmtsm_live();$ss=mmtsm_slot_stats();$users=mmtsm_state_users();$wk=time()-7*DAY_IN_SECONDS;$act=0;
  foreach($users as $u){if((int)get_user_meta($u->ID,'mmtsm_seen',true)>$wk)$act++;}
  $since=gmdate('Y-m-d H:i:s',time()-7*DAY_IN_SECONDS);
  $cm=(int)$wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM $t WHERE kind='comment' AND flag=0 AND created>%s",$since));
  $rfn=(int)$wpdb->get_var("SELECT COUNT(*) FROM $t WHERE kind='resp' AND flag=0");
  $ask=(int)$wpdb->get_var("SELECT COUNT(*) FROM $t WHERE kind='ask' AND flag=0");
  $lgw=MMTSM_Lounge::counts_since(time()-7*DAY_IN_SECONDS);
  $chk=array(
   array('Bunny API key saved',(bool)get_option('mmtsm_bunny_key'),'mmtsm','Add it in Settings'),
   array('Bunny embed token key saved',(bool)get_option('mmtsm_tokkey'),'mmtsm','Add it in Settings'),
   array('Every lesson has a video ('.$ss['have'].' of '.$ss['total'].')',!$ss['miss'],'mmtsm_videos','See what is missing'),
   array('Thinking Workbook added',(bool)get_option('mmtsm_workbook'),'mmtsm','Add it in Settings'),
   array('Thinking partners page address added',(bool)get_option('mmtsm_url_partners'),'mmtsm','Add it in Settings'),
   array('At least one test member',(bool)mmtsm_testers(),'mmtsm','Add one in Settings'),
   array('Questions go to a real inbox',is_email(get_option('mmtsm_ask_to',get_option('admin_email'))),'mmtsm','Check in Settings'),
  );
  echo '<div class="wrap"><h1>Welcome back</h1>';
  echo '<div class="mc"><div class="mrow" style="justify-content:space-between"><div><h3 style="margin:0">'.($live?'You are live':'You are in private mode').'</h3><p style="margin:4px 0 0">'.($live?'Circle members can open The Thinking Space right now.':'Only you and your test members can open it. Switch to live when you are ready.').'</p></div><form method="post" class="mact">';wp_nonce_field('mmtsm_g');
  echo '<a class="button" href="'.esc_url(mmtsm_member_url()).'" target="_blank">View as a member</a><button class="button '.($live?'':'button-primary').'" name="mmtsm_golive" value="'.($live?'0':'1').'">'.($live?'Go back to private':'Go live').'</button></form></div></div>';
  mmtsm_join_dash_box();
  echo '<div class="mg"><div class="mt"><b>'.count($users).'</b><span>members who have opened it</span></div><div class="mt"><b>'.$act.'</b><span>active in the last 7 days</span></div><div class="mt"><b>'.$cm.'</b><span>comments this week</span></div><div class="mt"><b>'.(int)$lgw['posts'].'</b><span>Lounge posts this week</span></div><div class="mt"><b>'.(int)$lgw['replies'].'</b><span>Lounge replies this week</span></div><div class="mt"><b>'.$rfn.'</b><span>Planning Reflections</span></div><div class="mt"><b>'.$ask.'</b><span>questions waiting for you</span></div></div>';
  echo '<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(340px,1fr));gap:16px">';
  $left=0;foreach($chk as $c)if(!$c[1])$left++;
  echo '<div class="mc"><h3>Setup checklist '.($left?'<span class="mchip warn">'.$left.' to do</span>':'<span class="mchip">All done</span>').'</h3><ul class="mck">';
  foreach($chk as $c){echo '<li><span class="mdot '.($c[1]?'ok':'no').'">'.($c[1]?'&#10003;':'!').'</span><span>'.esc_html($c[0]).'</span>'.($c[1]?'':'<a href="'.mmtsm_aurl($c[2]).'">'.esc_html($c[3]).'</a>').'</li>';}
  echo '</ul></div>';
  echo '<div class="mc"><h3>Needs your attention</h3><ul class="mck">';
  $any=false;
  if($ask){$any=true;echo '<li><span class="mdot no">'.$ask.'</span><span>question'.($ask>1?'s':'').' from members</span><a href="'.mmtsm_aurl('mmtsm_inbox').'">Open inbox</a></li>';}
  if($ss['miss']){$any=true;$g=array();foreach($ss['miss'] as $s)$g[$s['group']]=($g[$s['group']]??0)+1;$k=0;foreach($g as $name=>$n){if($k++>=4)break;echo '<li><span class="mdot no">'.$n.'</span><span>'.esc_html($name).' without a video</span><a href="'.mmtsm_aurl('mmtsm_videos').'">Add</a></li>';}}
  if(!$any&&!$ss['miss'])echo '<li><span class="mdot ok">&#10003;</span><span>Nothing needs you right now.</span></li>';
  echo '</ul></div></div>';
  echo '<div class="mc"><h3>Quick actions</h3><div class="mact"><a class="button button-primary" href="'.mmtsm_aurl('mmtsm_ws').'">Add a workshop</a><a class="button" href="'.mmtsm_aurl('mmtsm_strats').'">Add a strategy</a><a class="button" href="'.mmtsm_aurl('mmtsm_announce').'">Send an announcement</a><a class="button" href="'.mmtsm_aurl('mmtsm_members').'">See members</a><form method="post" style="display:inline">';wp_nonce_field('mmtsm_g');echo '<button class="button" name="mmtsm_refresh" value="1">Refresh members and videos</button></form></div></div>';
  echo '<div class="mc"><h3>Recent activity</h3><ul class="mfeed" style="margin:0">';
  $rows=$wpdb->get_results("SELECT kind,ref,uid,body,created FROM $t WHERE kind IN ('comment','resp','ask') AND flag IN (0) ORDER BY id DESC LIMIT 8");
  $feed=array();
  foreach($rows as $r){
    $who=esc_html(mmtsm_pname((int)$r->uid));$ts=strtotime($r->created.' UTC');
    if($r->kind==='comment')$tx=$who.' commented on <b>'.esc_html(mmtsm_ref_label($r->ref)).'</b>: '.esc_html(mb_substr(mmtsm_post_text($r->body,' · '),0,90));
    elseif($r->kind==='resp'){$b=json_decode($r->body,true);$tx=$who.' sent a Planning Reflection (usefulness '.(int)($b['u']??0).' of 5)';}
    else $tx=$who.' asked: '.esc_html(mb_substr($r->body,0,90));
    $feed[]=array($ts,$tx);
  }
  /* 0.23.0: Lounge posts and replies join the feed */
  foreach(MMTSM_Lounge::recent_activity(8) as $la){$feed[]=array((int)$la['time'],'<a href="'.esc_url($la['url']).'" target="_blank">'.esc_html($la['text']).'</a>');}
  usort($feed,function($a,$b){return $b[0]-$a[0];});
  foreach(array_slice($feed,0,8) as $f){echo '<li>'.$f[1].' <span style="color:#7a8a8a">'.mmtsm_ago($f[0]).'</span></li>';}
  if(!$feed)echo '<li class="mempty">Nothing yet. Activity appears here once members start using it.</li>';
  echo '</ul></div></div>';
}
/* ---------- Members ---------- */
function mmtsm_page_members(){
  if(isset($_POST['mmtsm_refresh'])&&check_admin_referer('mmtsm_m')){delete_transient('mmtsm_circle');echo '<div class="updated"><p>Member list refreshed from Circle.</p></div>';}
  if(isset($_POST['mmtsm_reset'])&&check_admin_referer('mmtsm_m')){
    global $wpdb;$ru=(int)$_POST['mmtsm_reset'];$u=get_userdata($ru);$t=$wpdb->prefix.'mmtsm_items';
    if($u&&in_array(strtolower($u->user_email),mmtsm_testers(),true)){
      foreach(array('mmtsm_state','mmtsm_prog','mmtsm_seen')as $k)delete_user_meta($ru,$k);
      $wpdb->query($wpdb->prepare("DELETE FROM $t WHERE uid=%d AND kind IN ('comment','resp','ask','team')",$ru));
      $wpdb->query($wpdb->prepare("DELETE FROM $t WHERE kind='notice' AND (target=%d OR uid=%d)",$ru,$ru));
      echo '<div class="updated"><p>Cleared everything '.esc_html($u->user_email).' did, so you can test again from scratch.</p></div>';
    }
  }
  $rows=mmtsm_member_rows();$circle=mmtsm_circle_emails();$have=array();foreach($rows as $r)$have[strtolower($r['email'])]=1;
  $never=array_diff(array_keys($circle),array_keys($have));
  echo '<div class="wrap"><h1>Members</h1><div class="mc"><div class="mrow" style="justify-content:space-between"><p style="margin:0">'.count($rows).' have opened it. '.count($never).' Circle members have not opened it yet. '.count(mmtsm_join_member_ids()).' joined on the site. Access follows your Circle list (refreshes every 6 hours) and site subscriptions.</p><form method="post" class="mact">';wp_nonce_field('mmtsm_m');
  echo '<input type="search" id="mq" placeholder="Search members" style="min-width:220px"> <button class="button" name="mmtsm_refresh" value="1">Refresh from Circle now</button><a class="button button-primary" href="'.esc_url(wp_nonce_url(admin_url('admin.php?page=mmtsm_members&mmtsm_csv=1'),'mmtsm_csv')).'">Download PD hours (CSV)</a></form></div></div>';
  echo '<table class="widefat" id="mt"><thead><tr><th>Member</th><th>Plan</th><th>Joined from</th><th>Last active</th><th>Workshops done</th><th>PD hours</th><th>Reflections</th><th>Team search</th><th></th></tr></thead><tbody>';
  foreach($rows as $r){echo '<tr><td><b>'.esc_html($r['name']).'</b><br><span style="color:#7a8a8a">'.esc_html($r['email']).'</span>'.($r['in']?'':' <span class="mchip bad">not in Circle list</span>').'</td><td><span class="mchip'.($r['plan']==='Monthly'?' warn':'').'">'.$r['plan'].'</span></td><td>'.esc_html($r['src']).'</td><td>'.esc_html(mmtsm_ago($r['seen'])).'</td><td>'.(int)$r['w'].' <span style="color:#7a8a8a" title="Workshop videos this member really played to the end, from video progress">('.(int)$r['vw'].' checked)</span></td><td>'.esc_html($r['h']).'</td><td>'.(int)$r['rf'].'</td><td>'.($r['vis']?'On':'Off').'</td><td>'.(in_array(strtolower($r['email']),mmtsm_testers(),true)?'<form method="post">'.wp_nonce_field('mmtsm_m','_wpnonce',true,false).'<button class="button" name="mmtsm_reset" value="'.(int)$r['id'].'" onclick="return confirm(\'Clear everything this test member did?\')">Reset test data</button></form>':'').'</td></tr>';}
  if(!$rows)echo '<tr><td colspan="9" class="mempty">No one has opened it yet.</td></tr>';
  echo '</tbody></table>';
  if($never){echo '<details class="mdet" style="margin-top:16px"><summary>Circle members who have not opened it yet ('.count($never).')</summary><div style="padding:0 20px 16px;columns:3;color:#4b5a5a">';foreach(array_slice($never,0,300) as $e)echo esc_html($e).'<br>';echo '</div></details>';}
  echo '<script>document.getElementById("mq").addEventListener("input",function(){var q=this.value.toLowerCase();document.querySelectorAll("#mt tbody tr").forEach(function(r){r.style.display=r.textContent.toLowerCase().indexOf(q)>-1?"":"none"})})</script></div>';
}
/* ---------- Videos ---------- */
function mmtsm_page_videos(){
  $map=get_option('mmtsm_vmap',array());if(!is_array($map))$map=array();
  if(isset($_POST['mmtsm_vsave'])&&check_admin_referer('mmtsm_v')){
    $new=array();foreach(($_POST['v']??array()) as $k=>$g){$g=sanitize_text_field(wp_unslash($g));if($g!=='')$new[sanitize_text_field($k)]=$g;}
    update_option('mmtsm_vmap',$new);$map=$new;echo '<div class="updated"><p>Saved. Members see the videos right away.</p></div>';
  }
  $videos=mmtsm_bunny_list(isset($_GET['refresh']));
  echo '<div class="wrap"><h1>Videos</h1>';
  if(is_wp_error($videos)){echo '<div class="mc"><h3>Bunny is not connected yet</h3><p>'.esc_html($videos->get_error_message()).'</p><a class="button button-primary" href="'.mmtsm_aurl('mmtsm').'">Go to Settings</a></div></div>';return;}
  $sug=mmtsm_suggest($videos,$map);$placed=array_flip(array_values($map));foreach($sug as $g)$placed[$g]=1;
  $vj=array();foreach($videos as $v)$vj[]=array($v['guid'],$v['title'].' ('.floor($v['len']/60).':'.sprintf('%02d',$v['len']%60).')');
  $byg=array();foreach($vj as $x)$byg[$x[0]]=$x[1];
  $ss=mmtsm_slot_stats();
  echo '<div class="mc"><div class="mrow" style="justify-content:space-between"><p style="margin:0"><b>'.$ss['have'].' of '.$ss['total'].'</b> lessons have a video. '.count($videos).' videos are in Bunny. Pick a video for each lesson, then save. <em>Suggested</em> means I matched it by title and length, so check it.</p><div class="mact"><label><input type="checkbox" id="onlymiss"> Only show lessons without a video</label> <a class="button" href="'.mmtsm_aurl('mmtsm_videos',array('refresh'=>1)).'">Refresh from Bunny</a></div></div></div>';
  echo '<form method="post">';wp_nonce_field('mmtsm_v');
  $groups=array();foreach(mmtsm_slots() as $s)$groups[$s['group']][]=$s;
  foreach($groups as $gname=>$list){
    $h=0;foreach($list as $s){if(isset($map[$s['key']])||isset($sug[$s['key']]))$h++;}
    echo '<details class="mdet"'.($h<count($list)?' open':'').'><summary>'.esc_html($gname).' <span class="mchip'.($h<count($list)?' warn':'').'">'.$h.' of '.count($list).'</span></summary><table class="widefat"><tbody>';
    foreach($list as $s){
      $sel=$map[$s['key']]??($sug[$s['key']]??'');$isSug=!isset($map[$s['key']])&&isset($sug[$s['key']]);
      echo '<tr class="'.($sel===''?'miss':'').'"><td style="width:40%"><b>'.esc_html($s['t']).'</b>'.($s['m']?'<br><span style="color:#7a8a8a">'.(int)$s['m'].' min</span>':'').'</td><td><select class="mvs" name="v['.esc_attr($s['key']).']" style="width:100%"><option value="">Not added yet</option>'.($sel!==''?'<option value="'.esc_attr($sel).'" selected>'.esc_html($byg[$sel]??$sel).'</option>':'').'</select>'.($isSug?' <span class="mchip warn">suggested</span>':'').($sel===''?' <span class="mchip bad">missing</span>':'').'</td></tr>';
    }
    echo '</tbody></table></details>';
  }
  echo '<p><button class="button button-primary button-hero" name="mmtsm_vsave" value="1">Save video choices</button></p></form>';
  $left=array_filter($videos,function($v)use($placed){return !isset($placed[$v['guid']]);});
  echo '<details class="mdet"><summary>In Bunny but not used yet <span class="mchip">'.count($left).'</span></summary><table class="widefat"><tbody>';
  foreach($left as $v)echo '<tr><td>'.esc_html($v['title']).'</td><td>'.floor($v['len']/60).':'.sprintf('%02d',$v['len']%60).'</td></tr>';
  echo '</tbody></table></details>';
  echo '<script>var VID='.wp_json_encode($vj).';document.querySelectorAll(".mvs").forEach(function(s){var f=false;function fill(){if(f)return;f=true;var cur=s.value;s.innerHTML="<option value=\"\">Not added yet</option>";VID.forEach(function(v){var o=document.createElement("option");o.value=v[0];o.textContent=v[1];if(v[0]===cur)o.selected=true;s.appendChild(o)})}s.addEventListener("focus",fill);s.addEventListener("mousedown",fill)});
document.getElementById("onlymiss").addEventListener("change",function(){var on=this.checked;document.querySelectorAll(".mdet table tr").forEach(function(r){if(r.querySelector(".mvs"))r.style.display=(on&&!r.classList.contains("miss"))?"none":""})})</script></div>';
}
/* ---------- Workshops ---------- */
function mmtsm_ws_items(){
  $c=mmtsm_catalog();$out=array();$ov=mmtsm_ov();
  foreach($c['groups'] as $g){foreach($g['items'] as $it){if(strpos($it['k'],'ws:')===0||strpos($it['k'],'sw:')===0)$out[$it['k']]=array('t'=>$it['t'],'m'=>$it['m'],'base'=>1);}}
  foreach(mmtsm_xws() as $i=>$x){if(empty($x['gone']))$out['xw:'.$i]=array('t'=>$x['t'],'m'=>$x['m'],'base'=>0,'d'=>$x['d']??'');}
  return $out;
}
function mmtsm_page_ws(){
  $X=mmtsm_xws();$ov=mmtsm_ov();
  if(isset($_POST['mmtsm_xadd'])&&check_admin_referer('mmtsm_x')){
    $t=sanitize_text_field(wp_unslash($_POST['t']??''));
    if($t!==''){$X[]=array('t'=>$t,'m'=>max(1,(int)($_POST['m']??30)),'d'=>sanitize_textarea_field(wp_unslash($_POST['d']??'')));update_option('mmtsm_xws',$X);echo '<div class="updated"><p>Added. Now choose its video under Videos and its handouts under Handouts.</p></div>';}
  }
  if(isset($_POST['mmtsm_xdel'])&&check_admin_referer('mmtsm_x')){$i=(int)$_POST['mmtsm_xdel'];if(isset($X[$i])){$X[$i]['gone']=1;update_option('mmtsm_xws',$X);}echo '<div class="updated"><p>Removed from members.</p></div>';}
  if(isset($_POST['mmtsm_osave'])&&check_admin_referer('mmtsm_x')){
    $new=array();foreach(($_POST['o']??array()) as $k=>$f){$k=sanitize_text_field($k);$new[$k]=array('t'=>sanitize_text_field(wp_unslash($f['t']??'')),'m'=>max(0,(int)($f['m']??0)),'h'=>(float)($f['h']??0),'d'=>sanitize_textarea_field(wp_unslash($f['d']??'')),'g'=>sanitize_textarea_field(wp_unslash($f['g']??'')),'ord'=>(int)($f['ord']??0),'hide'=>!empty($f['hide']),'wb'=>esc_url_raw(trim(wp_unslash($f['wb']??''))));}
    update_option('mmtsm_wsov',$new);$ov=$new;
    foreach($X as $i=>$x){if(isset($new['xw:'.$i])&&$new['xw:'.$i]['t']!==''){$X[$i]['t']=$new['xw:'.$i]['t'];if($new['xw:'.$i]['m'])$X[$i]['m']=$new['xw:'.$i]['m'];$X[$i]['d']=$new['xw:'.$i]['d'];}}
    update_option('mmtsm_xws',$X);echo '<div class="updated"><p>Saved. Members see the changes right away.</p></div>';
  }
  $map=get_option('mmtsm_vmap',array());
  echo '<div class="wrap"><h1>Workshops</h1><p>Rename a workshop, change its length or description, set the learning goals members see, or hide one. Leave a box empty to keep the original. A short workshop only shows for members once it has a video.</p><form method="post">';wp_nonce_field('mmtsm_x');
  foreach(mmtsm_ws_items() as $k=>$it){
    $o=$ov[$k]??array();$has=isset($map[$k]);
    echo '<div class="mc"><div class="mrow" style="justify-content:space-between"><h3 style="margin:0">'.esc_html($it['t']).'</h3><span class="mchip'.($has?'':' bad').'">'.($has?'Video added':'No video yet').'</span></div><div style="display:grid;grid-template-columns:2fr 1fr 1fr;gap:12px;margin-top:12px">';
    echo '<label>Title<br><input type="text" style="width:100%" name="o['.esc_attr($k).'][t]" value="'.esc_attr($o['t']??'').'" placeholder="'.esc_attr($it['t']).'"></label>';
    echo '<label>Minutes<br><input type="number" style="width:100%" name="o['.esc_attr($k).'][m]" value="'.esc_attr(!empty($o['m'])?$o['m']:'').'" placeholder="'.(int)$it['m'].'"></label>';
    echo '<label>PD hours<br><input type="number" step="0.25" style="width:100%" name="o['.esc_attr($k).'][h]" value="'.esc_attr(!empty($o['h'])?$o['h']:'').'" placeholder="automatic"></label>';
    echo '<label>Order<br><input type="number" style="width:100%" name="o['.esc_attr($k).'][ord]" value="'.esc_attr(!empty($o['ord'])?$o['ord']:'').'" ></label></div>';
    echo '<p style="margin:12px 0 4px"><label>Short description<br><textarea style="width:100%" rows="2" name="o['.esc_attr($k).'][d]">'.esc_textarea($o['d']??($it['d']??'')).'</textarea></label></p>';
    echo '<p style="margin:4px 0"><label>Learning goals (one per line, shown as "By the end you will be able to")<br><textarea style="width:100%" rows="3" name="o['.esc_attr($k).'][g]">'.esc_textarea($o['g']??'').'</textarea></label></p>';
    echo '<p style="margin:4px 0"><label>Thinking Workbook file address for this workshop (leave empty to use the one in Settings)<br><input type="text" style="width:100%" name="o['.esc_attr($k).'][wb]" value="'.esc_attr($o['wb']??'').'" placeholder="'.esc_attr(get_option('mmtsm_workbook','')).'"></label></p>';
    echo '<p style="margin:4px 0"><label><input type="checkbox" name="o['.esc_attr($k).'][hide]" value="1" '.checked(!empty($o['hide']),true,false).'> Hide from members</label></p></div>';
  }
  echo '<p><button class="button button-primary button-hero" name="mmtsm_osave" value="1">Save workshops</button></p></form>';
  echo '<div class="mc"><h3>Add a new workshop</h3><form method="post">';wp_nonce_field('mmtsm_x');
  echo '<p><label>Title<br><input type="text" name="t" size="70" placeholder="Breaking Down Unit 5"></label></p><p><label>Length in minutes<br><input type="number" name="m" value="40"></label></p><p><label>Short description<br><textarea name="d" rows="2" cols="70"></textarea></label></p><p><button class="button button-primary" name="mmtsm_xadd" value="1">Add workshop</button></p></form>';
  $any=false;foreach($X as $i=>$x){if(!empty($x['gone']))continue;$any=true;}
  if($any){echo '<h3>Remove an added workshop</h3>';foreach($X as $i=>$x){if(!empty($x['gone']))continue;echo '<form method="post" style="margin:6px 0">';wp_nonce_field('mmtsm_x');echo esc_html($x['t']).' <button class="button" name="mmtsm_xdel" value="'.$i.'" onclick="return confirm(\'Hide this workshop from members?\')">Remove</button></form>';}}
  echo '</div></div>';
}
/* ---------- Collections ---------- */
function mmtsm_page_colls(){
  if(isset($_POST['mmtsm_csave'])&&check_admin_referer('mmtsm_cl')){
    $j=json_decode(wp_unslash($_POST['cj']??'[]'),true);$out=array();$used=array();
    if(is_array($j)){foreach($j as $c){
      $name=sanitize_text_field($c['name']??'');if($name==='')continue;
      $id=sanitize_title($c['id']??'')?:sanitize_title($name);$b=$id;$n=2;while(isset($used[$id]))$id=$b.'-'.$n++;$used[$id]=1;
      $items=array();$mx=0;foreach(($c['items']??array()) as $it){$mx=max($mx,(int)($it['id']??0));}
      foreach(($c['items']??array()) as $it){$t=sanitize_text_field($it['t']??'');if($t==='')continue;$iid=(int)($it['id']??0);if(!$iid)$iid=++$mx;
        $items[]=array('id'=>$iid,'t'=>$t,'sub'=>sanitize_text_field($it['sub']??''),'pts'=>sanitize_textarea_field($it['pts']??''),'note'=>sanitize_textarea_field($it['note']??''),'url'=>esc_url_raw($it['url']??''),'link'=>sanitize_text_field($it['link']??''),'tr'=>sanitize_text_field($it['tr']??''),'hide'=>empty($it['hide'])?0:1);}
      $out[]=array('id'=>$id,'name'=>$name,'front'=>empty($c['front'])?0:1,'inlib'=>empty($c['inlib'])?0:1,'eyebrow'=>sanitize_text_field($c['eyebrow']??''),'intro'=>sanitize_textarea_field($c['intro']??''),'note'=>sanitize_textarea_field($c['note']??''),'items'=>$items);
    }}
    update_option('mmtsm_colls',$out);echo '<div class="updated"><p>Saved. New collections show as a tab under Learn. Pick videos for items under Videos.</p></div>';
  }
  echo '<div class="wrap"><h1>Collections</h1><p>A collection is a category under Learn, like Book study or Parent night. Add as many as you want. Each item can have a video (choose it under Videos after you save), a link, key points, your note, and strategies to try. Members can comment on every item.</p><form method="post"><div id="cc"></div><p class="mact"><button type="button" class="button" id="addc">Add a collection</button></p><input type="hidden" name="cj" id="cj">';wp_nonce_field('mmtsm_cl');
  echo '<p><button class="button button-primary button-hero" name="mmtsm_csave" value="1">Save collections</button></p></form><script>var C='.wp_json_encode(mmtsm_colls()).';</script>';
  echo <<<'JS'
<script>
function E(s){return String(s==null?"":s).replace(/&/g,"&amp;").replace(/"/g,"&quot;").replace(/</g,"&lt;")}
function fld(l,i,j,f,v,t,ph){var a='data-i="'+i+'"'+(j!=null?' data-j="'+j+'"':'')+' data-f="'+f+'"';return '<label style="display:block;margin:6px 0">'+l+'<br>'+(t==="ta"?'<textarea '+a+' rows="3" style="width:100%" placeholder="'+E(ph||"")+'">'+E(v)+'</textarea>':'<input type="text" '+a+' style="width:100%" value="'+E(v)+'" placeholder="'+E(ph||"")+'">')+'</label>'}
function draw(){var h="";C.forEach(function(c,i){h+='<div class="mc"><div class="mrow" style="justify-content:space-between"><h3 style="margin:0">'+E(c.name||"New collection")+'</h3><span><button type="button" class="button" data-cup="'+i+'">Move up</button> <button type="button" class="button" data-cdown="'+i+'">Move down</button> <button type="button" class="button" data-delc="'+i+'">Remove collection</button></span></div>'
+'<p style="margin:8px 0"><label><input type="checkbox" data-i="'+i+'" data-f="front" '+(c.front?"checked":"")+'> Show this tab near the front (right after Workshops). Unchecked tabs sit at the end, in the order shown here.</label></p>'
+'<p style="margin:8px 0"><label><input type="checkbox" data-i="'+i+'" data-f="inlib" '+(c.inlib?"checked":"")+'> Show these items as videos inside Teaching Strategies (like Writing), instead of as their own tab. Pick each item\'s type under Content &gt; Video types.</label></p>'
+'<div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">'+fld("Collection name (the tab members see)",i,null,"name",c.name,"","Book study")+fld("Small label above each item",i,null,"eyebrow",c.eyebrow,"","Sold a Story book study")+'</div>'+fld("Short intro",i,null,"intro",c.intro,"ta")+fld("Footnote (optional)",i,null,"note",c.note,"ta")+'<h4 style="margin:14px 0 6px">Items</h4>';
c.items.forEach(function(it,j){h+='<details class="mdet" '+(it.t?"":"open")+'><summary>'+E(it.t||"New item")+(it.hide?' <span class="mchip warn">hidden</span>':"")+'</summary><div style="padding:0 20px 16px">'+fld("Title",i,j,"t",it.t)+fld("One line under the title",i,j,"sub",it.sub)+fld("Key points (one per line)",i,j,"pts",it.pts,"ta")+fld("Your connection / note",i,j,"note",it.note,"ta")+'<div style="display:grid;grid-template-columns:2fr 1fr;gap:12px">'+fld("Link (podcast, article, file)",i,j,"url",it.url)+fld("Link button says",i,j,"link",it.link,"","Listen")+'</div>'+fld("Strategies to try (names, separated by commas)",i,j,"tr",it.tr,"","Comparison Grid, Partner Turns")+'<p class="mact"><label><input type="checkbox" data-i="'+i+'" data-j="'+j+'" data-f="hide" '+(it.hide?"checked":"")+'> Hide from members</label> <button type="button" class="button" data-up="'+i+':'+j+'">Move up</button><button type="button" class="button" data-down="'+i+':'+j+'">Move down</button><button type="button" class="button" data-deli="'+i+':'+j+'">Remove item</button></p></div></details>'});
h+='<p><button type="button" class="button button-primary" data-addi="'+i+'">Add an item</button></p></div>'});document.getElementById("cc").innerHTML=h||'<p class="mempty">No collections yet.</p>';ser()}
function ser(){document.getElementById("cj").value=JSON.stringify(C)}
var cc=document.getElementById("cc");
cc.addEventListener("input",function(e){var d=e.target.dataset;if(d.f==null)return;var v=e.target.type==="checkbox"?(e.target.checked?1:0):e.target.value;if(d.j!=null)C[+d.i].items[+d.j][d.f]=v;else C[+d.i][d.f]=v;ser()});
cc.addEventListener("click",function(e){var d=e.target.dataset,a;if(d.cup!=null){var u=+d.cup;if(u>0){var t1=C[u];C[u]=C[u-1];C[u-1]=t1;draw()}}else if(d.cdown!=null){var w=+d.cdown;if(w<C.length-1){var t2=C[w];C[w]=C[w+1];C[w+1]=t2;draw()}}else if(d.delc!=null){if(confirm("Remove this collection and all its items?")){C.splice(+d.delc,1);draw()}}else if(d.addi!=null){C[+d.addi].items.push({id:0,t:"",sub:"",pts:"",note:"",url:"",link:"Open",tr:"",hide:0});draw()}else if(d.deli){a=d.deli.split(":");C[+a[0]].items.splice(+a[1],1);draw()}else if(d.up){a=d.up.split(":").map(Number);if(a[1]>0){var L=C[a[0]].items,x=L[a[1]];L[a[1]]=L[a[1]-1];L[a[1]-1]=x;draw()}}else if(d.down){a=d.down.split(":").map(Number);var L2=C[a[0]].items;if(a[1]<L2.length-1){var y=L2[a[1]];L2[a[1]]=L2[a[1]+1];L2[a[1]+1]=y;draw()}}});
document.getElementById("addc").onclick=function(){C.push({id:"",front:0,inlib:0,name:"",eyebrow:"",intro:"",note:"",items:[]});draw()};draw();
</script></div>
JS;
}
/* ---------- Strategies ---------- */
function mmtsm_strat_form($s,$i){
  $v=function($k,$d=''){global $s_;return isset($s_[$k])?$s_[$k]:$d;};$s_=$s?:array();
  $run=$s_['run']??array();
  echo '<form method="post">';wp_nonce_field('mmtsm_s');
  echo '<input type="hidden" name="idx" value="'.($i===null?'':(int)$i).'">';
  $in=function($l,$n,$val,$ph='',$w=60){return '<p><label>'.$l.'<br><input type="text" name="'.$n.'" size="'.$w.'" value="'.esc_attr($val).'" placeholder="'.esc_attr($ph).'"></label></p>';};
  $ta=function($l,$n,$val){return '<p><label>'.$l.'<br><textarea name="'.$n.'" rows="3" cols="70">'.esc_textarea($val).'</textarea></label></p>';};
  echo $in('Strategy name','name',$s_['n']??'','Three Reads').$in('One-line summary','line',$s_['line']??'','Read for the story, then the words, then the question',80);
  echo '<p><label>Type<br><select name="cat">';foreach(array('Engagement','Language-building','Differentiation','Processing','Checking understanding','Comprehension','Planning') as $c)echo '<option'.selected(($s_['cat']??'Engagement')===$c,true,false).'>'.$c.'</option>';echo '</select></label></p>';
  echo $in('Best for','best',$s_['best']??'','Any lesson').$in('Who does it','group',$s_['group']??'','Whole class').$in('Materials (separated by commas)','mats',implode(', ',$s_['mats']??array())).$in('Total minutes','time',$s_['mins']??'','',8);
  echo '<h3>Steps</h3>';
  for($k=0;$k<8;$k++){$r=$run[$k]??array('','','');echo '<div style="background:#F4F9F8;border-radius:12px;padding:10px 14px;margin:0 0 8px"><b>Step '.($k+1).'</b>'.$in('Title','s'.($k+1).'t',$r[0]).$ta('What you do','s'.($k+1).'x',$r[1]).$in('Minutes','s'.($k+1).'m',$r[2],'',8).'</div>';}
  echo $ta('What we say','say',$s_['say']??'').$ta('Look for','look',$s_['look']??'').$ta('If it goes sideways','slip',$s_['slip']??'').$ta('Make it more hands-on','hands',$s_['hands']??'');
  /* Printable strategy card: a PDF members open from the strategy page. Same picker as Handouts. */
  wp_enqueue_media();
  echo '<h3>Printable card (PDF)</h3><p>Optional. Members see a "Print the strategy card" button on this strategy and a "Printable card" tag on its tile.</p><p><label>File address<br><input type="url" name="card" id="mmtsm_card" size="80" value="'.esc_attr($s_['card']??'').'" placeholder="https://markersandminions.com/wp-content/uploads/..."></label></p><p class="mact"><button type="button" class="button" id="mmtsm_cardpick">Upload or choose a file</button></p>';
  echo '<script>document.getElementById("mmtsm_cardpick").onclick=function(){var f=wp.media({title:"Choose the printable card",multiple:false,library:{type:"application/pdf"}});f.on("select",function(){document.getElementById("mmtsm_card").value=f.state().get("selection").first().toJSON().url});f.open()};</script>';
  echo '<p><button class="button button-primary" name="mmtsm_ssave" value="1">'.($i===null?'Publish strategy':'Save changes').'</button> '.($i!==null?'<a class="button" href="'.mmtsm_aurl('mmtsm_strats').'">Cancel</a>':'').'</p></form>';
}
function mmtsm_page_strats(){
  $S=mmtsm_strats();
  if(isset($_POST['mmtsm_sdel'])&&check_admin_referer('mmtsm_s')){$i=(int)$_POST['mmtsm_sdel'];if(isset($S[$i])){array_splice($S,$i,1);update_option('mmtsm_strats',$S);}echo '<div class="updated"><p>Removed.</p></div>';}
  if(isset($_POST['mmtsm_ssave'])&&check_admin_referer('mmtsm_s')){
    $g=function($k){return sanitize_text_field(wp_unslash($_POST[$k]??''));};$ga=function($k){return sanitize_textarea_field(wp_unslash($_POST[$k]??''));};
    $run=array();for($i=1;$i<=8;$i++){if($g('s'.$i.'t')!=='')$run[]=array($g('s'.$i.'t'),$ga('s'.$i.'x'),max(1,(int)$g('s'.$i.'m')));}
    if($g('name')!==''&&$run){
      $row=array('src'=>'ours','n'=>$g('name'),'line'=>$g('line'),'best'=>$g('best')?:'Any lesson','group'=>$g('group')?:'Whole class','mins'=>max(1,(int)$g('time')),'mats'=>array_values(array_filter(array_map('trim',explode(',',$g('mats'))))),'prep'=>array('Read the steps once','Gather your materials'),'run'=>$run,'say'=>$ga('say'),'look'=>$ga('look'),'slip'=>$ga('slip'),'hands'=>$ga('hands'),'cat'=>$g('cat')?:'Engagement','card'=>esc_url_raw(trim(wp_unslash($_POST['card']??''))));
      if($row['card']==='')unset($row['card']);
      $ix=$g('idx');if($ix!==''&&isset($S[(int)$ix])){$old=$S[(int)$ix];unset($old['card']);$S[(int)$ix]=array_merge($old,$row);}else $S[]=$row; /* keeps anything else saved on the strategy */
      update_option('mmtsm_strats',$S);echo '<div class="updated"><p>Saved. It is in Strategies for members now.</p></div>';
    }else echo '<div class="notice notice-warning"><p>Add a name and at least one step.</p></div>';
  }
  $edit=isset($_GET['edit'])?(int)$_GET['edit']:null;
  echo '<div class="wrap"><h1>Strategies</h1>';
  echo '<div class="mc"><h3>Your strategies ('.count($S).')</h3>';
  if(!$S)echo '<p class="mempty">None yet. Add your first one below, like Three Reads.</p>';
  else{echo '<table class="widefat"><tbody>';foreach($S as $i=>$s){echo '<tr><td><b>'.esc_html($s['n']).'</b><br><span style="color:#7a8a8a">'.esc_html($s['line']).'</span></td><td><span class="mchip">'.esc_html($s['cat']).'</span></td><td>'.(int)$s['mins'].' min</td><td class="mact"><a class="button" href="'.mmtsm_aurl('mmtsm_strats',array('edit'=>$i)).'">Edit</a><form method="post" style="display:inline">';wp_nonce_field('mmtsm_s');echo '<button class="button" name="mmtsm_sdel" value="'.$i.'" onclick="return confirm(\'Remove this strategy?\')">Remove</button></form></td></tr>';}echo '</tbody></table>';}
  echo '</div><div class="mc"><h3>'.($edit!==null&&isset($S[$edit])?'Edit "'.esc_html($S[$edit]['n']).'"':'Add a strategy').'</h3>';
  mmtsm_strat_form($edit!==null&&isset($S[$edit])?$S[$edit]:null,$edit!==null&&isset($S[$edit])?$edit:null);
  echo '</div></div>';
}
/* ---------- Handouts ---------- */
function mmtsm_page_hand(){
  $H=mmtsm_hand();
  if(isset($_POST['mmtsm_hsave'])&&check_admin_referer('mmtsm_h')){
    $H=array();foreach(($_POST['h']??array()) as $k=>$rows){$out=array();foreach((array)$rows as $r){$n=sanitize_text_field(wp_unslash($r['n']??''));$u=esc_url_raw(wp_unslash($r['u']??''));if($n!==''&&$u!=='')$out[]=array('n'=>$n,'u'=>$u);}if($out)$H[sanitize_text_field($k)]=$out;}
    update_option('mmtsm_hand',$H);echo '<div class="updated"><p>Saved. Members see the handouts right away.</p></div>';
  }
  wp_enqueue_media();
  $ov=mmtsm_ov();
  echo '<div class="wrap"><h1>Handouts</h1><p>Add the files members download with each workshop. Press "Upload or choose a file", or paste a Google Drive link that is shared with anyone who has the link. The name is what members see.</p><form method="post" id="hf">';wp_nonce_field('mmtsm_h');
  $data=array();
  foreach(mmtsm_slots() as $s){
    if(!in_array(substr($s['key'],0,3),array('ws:','sw:','xw:'),true))continue;
    $title=!empty($ov[$s['key']]['t'])?$ov[$s['key']]['t']:$s['t'];
    echo '<div class="mc" data-k="'.esc_attr($s['key']).'"><h3>'.esc_html($title).'</h3><div class="rows"></div><p class="mact" style="margin:10px 0 0"><button type="button" class="button add">Add a handout</button><button type="button" class="button pick">Upload or choose a file</button></p></div>';
    $data[$s['key']]=$H[$s['key']]??array();
  }
  echo '<p><button class="button button-primary button-hero" name="mmtsm_hsave" value="1">Save handouts</button></p></form>
<script>var HD='.wp_json_encode($data).';
function row(box,k,n,u){var i=box.children.length;var d=document.createElement("div");d.className="mrow";d.style.margin="6px 0";d.innerHTML=\'<input type="text" placeholder="Name members see" style="flex:1;min-width:200px"><input type="text" placeholder="File address (link)" style="flex:2;min-width:260px"><button type="button" class="button">Remove</button>\';var a=d.querySelectorAll("input");a[0].name="h["+k+"]["+Date.now()+i+"][n]";a[1].name=a[0].name.replace("[n]","[u]");a[0].value=n||"";a[1].value=u||"";d.querySelector("button").onclick=function(){d.remove()};box.appendChild(d)}
document.querySelectorAll(".mc[data-k]").forEach(function(c){var k=c.dataset.k,box=c.querySelector(".rows");(HD[k]||[]).forEach(function(r){row(box,k,r.n,r.u)});c.querySelector(".add").onclick=function(){row(box,k)};c.querySelector(".pick").onclick=function(){var f=wp.media({title:"Choose a handout",multiple:false});f.on("select",function(){var a=f.state().get("selection").first().toJSON();row(box,k,a.title||a.filename,a.url)});f.open()}})</script></div>';
}
/* ---------- Paths (0.21.0) ----------
   Toluca builds each path by ticking the videos she wants from anywhere in The Thinking Space and unticking the rest.
   A video left out of a path stays where it already lives. Each path ends in a Try it. */
function mmtsm_page_paths(){
  if(isset($_POST['mmtsm_psave'])&&check_admin_referer('mmtsm_p')){
    $j=json_decode(wp_unslash($_POST['pj']??'[]'),true);$out=array();
    $known=array();foreach(mmtsm_slots() as $s)$known[$s['key']]=$s['t'];$used=array();
    if(is_array($j)){foreach($j as $p){
      $n=sanitize_text_field($p['n']??'');$st=array();
      foreach(($p['s']??array()) as $s){$k=sanitize_text_field($s['key']??'');if($k===''||!isset($known[$k]))continue;$st[]=array('c'=>1,'key'=>$k,'t'=>$known[$k],'m'=>max(1,min(600,(int)($s['m']??5))),'tip'=>'');}
      $pid=sanitize_title((string)($p['id']??''));if($pid==='')$pid=sanitize_title($n);$pid=substr($pid,0,60);$base=$pid;$q=2;while($pid!==''&&in_array($pid,$used,true)){$pid=substr($base,0,56).'-'.$q;$q++;}$used[]=$pid;
      if($n!==''&&$st)$out[]=array('id'=>$pid,'n'=>$n,'eb'=>sanitize_text_field($p['eb']??''),'d'=>sanitize_text_field($p['d']??''),'where'=>(($p['where']??'')==='strategies')?'strategies':'workshops','tr'=>sanitize_textarea_field($p['tr']??''),'plan'=>sanitize_text_field($p['plan']??''),'nopd'=>1,'s'=>$st);
    }}
    update_option('mmtsm_paths_json',$out,false);update_option('mmtsm_paths_v2','1',false);
    echo '<div class="updated"><p>Saved. Members see the paths right away.</p></div>';
  }
  $xt=function_exists('mmtsm_extype_map')?(array)mmtsm_extype_map():array();
  $vids=array();foreach(mmtsm_slots() as $s){$g=$s['group'];if(strpos($g,'Collection: ')===0)$g=substr($g,12);if(strpos($g,'Course module')===0)$g='Course';if(strpos($s['key'],'pl:')===0)$g='Planning Strategies clips';if(!empty($xt[$s['key']]))$g=(string)$xt[$s['key']];$vids[]=array($s['key'],$s['t'],$g,(int)$s['m']);}
  $plans=array();if(function_exists('mmtsm_content_for_app')){$ca=mmtsm_content_for_app();foreach((array)($ca['strats']??array()) as $x){if(!empty($x['n'])&&empty($x['hide']))$plans[]=$x['n'];}}
  foreach(mmtsm_strats() as $x){if(!empty($x['n']))$plans[]=$x['n'];}
  $plans=array_values(array_unique($plans));sort($plans);
  echo '<div class="wrap mmp"><h1>Paths</h1><p>A path is a few short videos in an order you choose, ending in a Try it. Tick the videos you want and untick the ones you don\'t. Leaving a video out of a path never removes it from where it already lives. Planning paths show at the bottom of Workshops, and teaching paths show at the top of Teaching Strategies.</p>';
  echo '<style>.mmp .mc{background:#fff;border:1px solid #DCEBE7;border-radius:14px;padding:18px 20px;margin:0 0 18px;max-width:1100px}.mmp .mrow{display:flex;gap:10px;align-items:center;flex-wrap:wrap}.mmp label.l{display:block;font-weight:600;margin:12px 0 4px}.mmp input[type=text],.mmp textarea,.mmp select{width:100%;max-width:100%}.mmp .two{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:12px}.mmp .pk{display:grid;grid-template-columns:minmax(0,3fr) minmax(0,2fr);gap:18px;margin-top:14px}@media(max-width:900px){.mmp .pk{grid-template-columns:1fr}}.mmp .lst{border:1px solid #DCEBE7;border-radius:10px;max-height:360px;overflow:auto;padding:4px}.mmp .lst label{display:flex;gap:10px;align-items:center;padding:8px 10px;border-radius:8px;cursor:pointer}.mmp .lst label:hover{background:#F4F9F8}.mmp .lst label.on{background:#EAF5F2}.mmp .lst small{color:#5B6868;display:block}.mmp .chips{display:flex;gap:6px;flex-wrap:wrap;margin:6px 0 8px}.mmp .chips button{border:1px solid #C9D6D6;background:#fff;border-radius:999px;padding:5px 12px;cursor:pointer}.mmp .chips button.on{background:#397E83;border-color:#397E83;color:#fff}.mmp .sel{background:#EAF5F2;border:2px solid #397E83;border-radius:12px;padding:12px}.mmp .sel .it{display:flex;gap:8px;align-items:center;background:#fff;border-radius:8px;padding:8px;margin:0 0 6px}.mmp .sel .it b{flex:1}.mmp .n{width:24px;height:24px;border-radius:12px;background:#397E83;color:#fff;display:inline-flex;align-items:center;justify-content:center;font-size:12px}.mmp .hd{display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap}.mmp .hd h2{margin:0;font-size:18px}</style>';
  echo '<form method="post"><div id="pp"></div><p><button type="button" class="button" id="addp">Add a path</button></p><input type="hidden" name="pj" id="pj">';wp_nonce_field('mmtsm_p');
  echo '<p><button class="button button-primary button-hero" name="mmtsm_psave" value="1">Save paths</button></p></form>';
  echo '<script>var V='.wp_json_encode($vids).',PL='.wp_json_encode($plans).',P='.wp_json_encode(mmtsm_paths()).',F={},Q={},OPEN={};
function esc(s){return String(s==null?"":s).replace(/&/g,"&amp;").replace(/"/g,"&quot;").replace(/</g,"&lt;")}
function vt(k){for(var i=0;i<V.length;i++)if(V[i][0]===k)return V[i];return null}
var GR=[];V.forEach(function(v){if(GR.indexOf(v[2])<0)GR.push(v[2])});
function draw(){var h="";P.forEach(function(p,i){var f=F[i]||"All",q=(Q[i]||"").toLowerCase(),on={};p.s.forEach(function(s){on[s.key]=1});
h+=\'<div class="mc"><div class="hd"><h2>\'+esc(p.n||"New path")+\'</h2><span><button type="button" class="button" data-pup="\'+i+\'">Move up</button> <button type="button" class="button" data-pdown="\'+i+\'">Move down</button> <button type="button" class="button" data-del="\'+i+\'">Remove path</button> <button type="button" class="button" data-tog="\'+i+\'">\'+(OPEN[i]?"Close":"Edit")+\'</button></span></div>\';
if(!OPEN[i]){h+=\'<p style="margin:8px 0 0;color:#5B6868">\'+(p.where==="strategies"?"Teaching Strategies":"Workshops")+" &middot; "+p.s.length+" video"+(p.s.length===1?"":"s")+": "+p.s.map(function(s){var x=vt(s.key);return esc(x?x[1]:s.t)}).join(", ")+\'</p></div>\';return}
h+=\'<div class="two"><div><label class="l">Path title</label><input type="text" data-i="\'+i+\'" data-f="n" value="\'+esc(p.n)+\'"></div><div><label class="l">Small label above the title</label><input type="text" data-i="\'+i+\'" data-f="eb" placeholder="For example, Understand or Writing" value="\'+esc(p.eb)+\'"></div></div>\';
h+=\'<label class="l">Short description</label><input type="text" data-i="\'+i+\'" data-f="d" value="\'+esc(p.d)+\'">\';
h+=\'<label class="l">Try it at the end</label><textarea rows="2" data-i="\'+i+\'" data-f="tr" placeholder="What members do with their own unit after watching">\'+esc(p.tr)+\'</textarea>\';
h+=\'<div class="two"><div><label class="l">Shows in</label><select data-i="\'+i+\'" data-f="where"><option value="workshops"\'+(p.where!=="strategies"?" selected":"")+\'>Workshops (planning paths)</option><option value="strategies"\'+(p.where==="strategies"?" selected":"")+\'>Teaching Strategies</option></select></div><div><label class="l">Plan button in the Try it (optional)</label><select data-i="\'+i+\'" data-f="plan"><option value="">No button</option><option value="pacing"\'+(p.plan==="pacing"?" selected":"")+\'>Pacing Planner</option>\'+PL.map(function(n){return \'<option\'+(p.plan===n?" selected":"")+\'>\'+esc(n)+\'</option>\'}).join("")+\'</select></div></div>\';
h+=\'<div class="pk"><div><label class="l">Pick the videos</label><div class="chips">\'+["All"].concat(GR).map(function(g){return \'<button type="button" data-fi="\'+i+\'" data-g="\'+esc(g)+\'" class="\'+(f===g?"on":"")+\'">\'+esc(g)+\'</button>\'}).join("")+\'</div><input type="text" data-q="\'+i+\'" placeholder="Search videos" value="\'+esc(Q[i]||"")+\'" style="margin-bottom:8px"><div class="lst">\';
V.forEach(function(v){if(f!=="All"&&v[2]!==f)return;if(q&&v[1].toLowerCase().indexOf(q)<0)return;h+=\'<label class="\'+(on[v[0]]?"on":"")+\'"><input type="checkbox" data-pick="\'+i+\'" data-k="\'+esc(v[0])+\'" \'+(on[v[0]]?"checked":"")+\'><span><b>\'+esc(v[1])+\'</b><small>\'+esc(v[2])+\'</small></span></label>\'});
h+=\'</div></div><div class="sel"><div class="hd"><b>In this path</b><span>\'+p.s.length+\' video\'+(p.s.length===1?"":"s")+\'</span></div><div style="margin-top:8px">\';
if(!p.s.length)h+=\'<p>Nothing picked yet. Tick a video on the left to add it.</p>\';
p.s.forEach(function(s,j){var x=vt(s.key);h+=\'<div class="it"><span class="n">\'+(j+1)+\'</span><b>\'+esc(x?x[1]:s.t+" (no longer in the site)")+\'</b><input type="number" min="1" data-i="\'+i+\'" data-j="\'+j+\'" data-f="m" value="\'+(s.m||5)+\'" style="width:64px" aria-label="Minutes"> min <button type="button" class="button" data-sup="\'+i+\':\'+j+\'" aria-label="Move up">&uarr;</button><button type="button" class="button" data-sdown="\'+i+\':\'+j+\'" aria-label="Move down">&darr;</button><button type="button" class="button" data-dels="\'+i+\':\'+j+\'" aria-label="Take out">&times;</button></div>\'});
h+=\'</div></div></div></div>\'});document.getElementById("pp").innerHTML=h||\'<p>No paths yet.</p>\';ser()}
function ser(){document.getElementById("pj").value=JSON.stringify(P)}
var pp=document.getElementById("pp");
pp.addEventListener("input",function(e){var d=e.target.dataset;if(d.q!=null){Q[+d.q]=e.target.value;var pos=e.target.selectionStart;draw();var el=pp.querySelector(\'[data-q="\'+d.q+\'"]\');if(el){el.focus();el.setSelectionRange(pos,pos)}return}if(d.f==null)return;var p=P[+d.i];if(d.f==="nopd"){p.nopd=e.target.checked?1:0;ser();return}if(d.j!=null){p.s[+d.j].m=+e.target.value||5}else p[d.f]=e.target.value;ser()});
pp.addEventListener("change",function(e){var d=e.target.dataset;if(d.pick!=null){var p=P[+d.pick],k=d.k,ix=-1;p.s.forEach(function(s,j){if(s.key===k)ix=j});if(e.target.checked&&ix<0){var x=vt(k);p.s.push({c:1,key:k,t:x?x[1]:"",m:(x&&x[3]&&x[3]<=60)?x[3]:5,tip:""})}else if(!e.target.checked&&ix>-1)p.s.splice(ix,1);draw()}else if(d.f==="where"||d.f==="plan"){ser()}});
pp.addEventListener("click",function(e){var b=e.target.closest("button");if(!b)return;var d=b.dataset;
if(d.fi!=null){F[+d.fi]=d.g;draw()}else if(d.tog!=null){OPEN[+d.tog]=!OPEN[+d.tog];draw()}
else if(d.pup!=null){var u=+d.pup;if(u>0){var t=P[u];P[u]=P[u-1];P[u-1]=t;var o=OPEN[u];OPEN[u]=OPEN[u-1];OPEN[u-1]=o;draw()}}
else if(d.pdown!=null){var w=+d.pdown;if(w<P.length-1){var t3=P[w];P[w]=P[w+1];P[w+1]=t3;var o3=OPEN[w];OPEN[w]=OPEN[w+1];OPEN[w+1]=o3;draw()}}
else if(d.del!=null){if(confirm("Remove this path? Its videos stay where they live.")){P.splice(+d.del,1);OPEN={};draw()}}
else if(d.sup||d.sdown){var a=(d.sup||d.sdown).split(":"),s=P[+a[0]].s,j=+a[1],k2=d.sup?j-1:j+1;if(k2>=0&&k2<s.length){var t4=s[j];s[j]=s[k2];s[k2]=t4;draw()}}
else if(d.dels){var a2=d.dels.split(":");P[+a2[0]].s.splice(+a2[1],1);draw()}});
pp.closest("form").addEventListener("submit",function(e){var bad=P.filter(function(p){return !String(p.n||"").trim()||!p.s.length});if(bad.length){e.preventDefault();alert("Every path needs a title and at least one video before it can be saved. A path without them would be left out.");}});
document.getElementById("addp").onclick=function(){P.push({n:"",eb:"",d:"",tr:"",where:"strategies",plan:"",nopd:1,s:[]});OPEN[P.length-1]=true;draw()};draw()</script></div>';
}
/* ---------- Comments ---------- */
function mmtsm_page_comments(){
  global $wpdb;$t=$wpdb->prefix.'mmtsm_items';
  if(isset($_POST['mmtsm_cdel'])&&check_admin_referer('mmtsm_c')){$wpdb->update($t,array('flag'=>1),array('id'=>(int)$_POST['mmtsm_cdel']));echo '<div class="updated"><p>Deleted. You can restore it from the Deleted tab.</p></div>';}
  if(isset($_POST['mmtsm_cres'])&&check_admin_referer('mmtsm_c')){$wpdb->update($t,array('flag'=>0),array('id'=>(int)$_POST['mmtsm_cres']));echo '<div class="updated"><p>Restored.</p></div>';}
  if(isset($_POST['mmtsm_crep'])&&check_admin_referer('mmtsm_c')){
    $row=$wpdb->get_row($wpdb->prepare("SELECT * FROM $t WHERE id=%d",(int)$_POST['mmtsm_crep']));$x=trim(wp_strip_all_tags(wp_unslash($_POST['reply']??'')));
    if($row&&$x!==''){$wpdb->insert($t,array('kind'=>'comment','ref'=>$row->ref,'uid'=>get_current_user_id(),'target'=>0,'body'=>mb_substr($x,0,1500),'flag'=>0,'created'=>current_time('mysql',true)));mmtsm_notice((int)$row->uid,$row->ref,get_current_user_id(),'replied to your comment: '.mb_substr($x,0,160));echo '<div class="updated"><p>Reply posted.</p></div>';}
  }
  $del=isset($_GET['deleted']);
  $rows=$wpdb->get_results("SELECT * FROM $t WHERE kind='comment' AND flag=".($del?1:0)." ORDER BY id DESC LIMIT 200");
  echo '<div class="wrap"><h1>Comments</h1><div class="mact" style="margin-bottom:12px"><a class="button '.($del?'':'button-primary').'" href="'.mmtsm_aurl('mmtsm_comments').'">Live</a><a class="button '.($del?'button-primary':'').'" href="'.mmtsm_aurl('mmtsm_comments',array('deleted'=>1)).'">Deleted</a></div>';
  if(!$rows)echo '<div class="mc mempty">'.($del?'Nothing deleted.':'No comments yet. They show up here as members comment on workshops and lessons.').'</div>';
  foreach($rows as $r){
    echo '<div class="mc"><div class="mrow" style="justify-content:space-between"><div><b>'.esc_html(mmtsm_pname((int)$r->uid)).'</b> <span style="color:#7a8a8a">on '.esc_html(mmtsm_ref_label($r->ref)).', '.esc_html(mmtsm_ago(strtotime($r->created.' UTC'))).'</span></div></div>'.mmtsm_post_html($r->body).'<form method="post" class="mrow">';wp_nonce_field('mmtsm_c');
    if($del)echo '<button class="button" name="mmtsm_cres" value="'.(int)$r->id.'">Restore</button>';
    else echo '<input type="text" name="reply" placeholder="Reply as Toluca" style="flex:1;min-width:240px"><button class="button button-primary" name="mmtsm_crep" value="'.(int)$r->id.'">Reply</button><button class="button" name="mmtsm_cdel" value="'.(int)$r->id.'" onclick="return confirm(\'Delete this comment?\')">Delete</button>';
    echo '</form></div>';
  }
  echo '</div>';
}
/* ---------- Inbox (Ask Toluca) ---------- */
function mmtsm_page_inbox(){
  global $wpdb;$t=$wpdb->prefix.'mmtsm_items';
  if(isset($_POST['mmtsm_done'])&&check_admin_referer('mmtsm_i')){$wpdb->update($t,array('flag'=>1),array('id'=>(int)$_POST['mmtsm_done']));}
  if(isset($_POST['mmtsm_reopen'])&&check_admin_referer('mmtsm_i')){$wpdb->update($t,array('flag'=>0),array('id'=>(int)$_POST['mmtsm_reopen']));}
  $all=isset($_GET['all']);
  $rows=$wpdb->get_results("SELECT * FROM $t WHERE kind='ask' ".($all?'':'AND flag=0 ')."ORDER BY id DESC LIMIT 200");
  echo '<div class="wrap"><h1>Inbox</h1><p>Every Ask Toluca message lands here and also in your email. Reply from your email and mark it answered.</p><div class="mact" style="margin-bottom:12px"><a class="button '.($all?'':'button-primary').'" href="'.mmtsm_aurl('mmtsm_inbox').'">Waiting</a><a class="button '.($all?'button-primary':'').'" href="'.mmtsm_aurl('mmtsm_inbox',array('all'=>1)).'">All</a></div>';
  if(!$rows)echo '<div class="mc mempty">'.($all?'No questions yet.':'You are all caught up.').'</div>';
  foreach($rows as $r){$u=get_userdata((int)$r->uid);$em=$u?$u->user_email:'';
    echo '<div class="mc"><div class="mrow" style="justify-content:space-between"><div><b>'.esc_html($u?$u->display_name:'A member').'</b> <span style="color:#7a8a8a">'.esc_html($em).', '.esc_html(mmtsm_ago(strtotime($r->created.' UTC'))).'</span></div><span class="mchip'.($r->flag?'':' warn').'">'.esc_html($r->ref).($r->flag?' - answered':'').'</span></div><p style="font-size:15px;color:#1F2A2A;white-space:pre-wrap">'.esc_html($r->body).'</p><form method="post" class="mact">';wp_nonce_field('mmtsm_i');
    echo '<a class="button button-primary" href="mailto:'.esc_attr($em).'?subject='.rawurlencode('Re: your question in The Thinking Space').'">Reply by email</a>'.($r->flag?'<button class="button" name="mmtsm_reopen" value="'.(int)$r->id.'">Reopen</button>':'<button class="button" name="mmtsm_done" value="'.(int)$r->id.'">Mark answered</button>').'</form></div>';
  }
  echo '</div>';
}
/* ---------- Welcome journey ---------- */
function mmtsm_page_journey(){
  if(isset($_POST['mmtsm_jsave'])&&check_admin_referer('mmtsm_j')){
    $j=json_decode(wp_unslash($_POST['jj']??'[]'),true);$out=array();$mx=0;
    if(is_array($j)){foreach($j as $s)$mx=max($mx,(int)($s['id']??0));
      foreach($j as $s){$t=sanitize_text_field($s['t']??'');$m=sanitize_textarea_field($s['m']??'');if($t===''&&$m==='')continue;$id=(int)($s['id']??0);if(!$id)$id=++$mx;
        $out[]=array('id'=>$id,'day'=>max(1,(int)($s['day']??1)),'t'=>$t,'m'=>$m,'bell'=>empty($s['bell'])?0:1,'email'=>empty($s['email'])?0:1);}}
    update_option('mmtsm_journey',$out);
    update_option('mmtsm_j_hour',max(0,min(23,(int)($_POST['jhour']??19))));
    update_option('mmtsm_j_skip',empty($_POST['jskip'])?'0':'1');
    update_option('mmtsm_kit_jointag',(int)($_POST['jtag']??0));
    echo '<div class="updated"><p>Saved. Members get these on their own schedule from now on.</p></div>';
  }
  if(isset($_POST['mmtsm_mktag'])&&check_admin_referer('mmtsm_j')){
    $r=mmtsm_kit('POST','tags',array('name'=>'Thinking Space member'));
    if(is_wp_error($r))echo '<div class="notice notice-error"><p>'.esc_html($r->get_error_message()).'</p></div>';
    else{$id=(int)($r['tag']['id']??$r['id']??0);if($id){update_option('mmtsm_kit_jointag',$id);echo '<div class="updated"><p>Created the Kit tag "Thinking Space member." New members get it the first time they open The Thinking Space, so a Kit automation can start from it.</p></div>';}else echo '<div class="notice notice-warning"><p>Kit answered, but I could not read the tag ID. Create the tag in Kit and paste its ID below.</p></div>';}
  }
  echo '<div class="wrap"><h1>Welcome journey</h1><p>Messages that go out automatically on a schedule, counted from the day a member first opens The Thinking Space (that is Day 1). Each message can show under the bell inside The Thinking Space, be emailed from you, or both. Use {name} for their first name. Emails go out at the hour below, Eastern time.</p><form method="post"><div id="jj_box"></div><p class="mact"><button type="button" class="button" id="addj">Add a message</button></p><input type="hidden" name="jj" id="jj">';wp_nonce_field('mmtsm_j');
  echo '<div class="mc"><h3>Email timing</h3><p><label>Send emails at or after this hour (0 to 23, Eastern time)<br><input type="number" name="jhour" min="0" max="23" value="'.(int)get_option('mmtsm_j_hour',19).'"></label></p><p><label><input type="checkbox" name="jskip" value="1" '.checked(get_option('mmtsm_j_skip','1')==='1',true,false).'> Skip Fridays and Saturdays</label></p></div>';
  echo '<div class="mc"><h3>Kit tag for new members</h3><p>If you would rather send the emails from a Kit automation, tag each new member in Kit the first time they open The Thinking Space, and start your sequence from that tag.</p><p><label>Kit tag ID<br><input type="number" name="jtag" value="'.esc_attr(get_option('mmtsm_kit_jointag','')).'"></label> '.(get_option('mmtsm_kit_key')?'<button class="button" name="mmtsm_mktag" value="1">Create the tag in Kit for me</button>':'<span class="description">Add your Kit key in Settings to use this.</span>').'</p></div>';
  echo '<p><button class="button button-primary button-hero" name="mmtsm_jsave" value="1">Save welcome journey</button></p></form><script>var J='.wp_json_encode(mmtsm_journey()).';</script>';
  echo <<<'JS'
<script>
function E(s){return String(s==null?"":s).replace(/&/g,"&amp;").replace(/"/g,"&quot;").replace(/</g,"&lt;")}
function draw(){J.sort(function(a,b){return (+a.day)-(+b.day)});var h="";J.forEach(function(s,i){h+='<div class="mc"><div style="display:grid;grid-template-columns:110px 1fr;gap:12px"><label>Day<br><input type="number" min="1" style="width:100%" data-i="'+i+'" data-f="day" value="'+E(s.day)+'"></label><label>Title (also the email subject)<br><input type="text" style="width:100%" data-i="'+i+'" data-f="t" value="'+E(s.t)+'"></label></div><label style="display:block;margin:8px 0">Message<br><textarea rows="4" style="width:100%" data-i="'+i+'" data-f="m">'+E(s.m)+'</textarea></label><p class="mact"><label><input type="checkbox" data-i="'+i+'" data-f="bell" '+(s.bell?"checked":"")+'> Show under the bell</label> <label><input type="checkbox" data-i="'+i+'" data-f="email" '+(s.email?"checked":"")+'> Email it</label> <button type="button" class="button" data-del="'+i+'">Remove</button></p></div>'});document.getElementById("jj_box").innerHTML=h||'<p class="mempty">No messages yet.</p>';ser()}
function ser(){document.getElementById("jj").value=JSON.stringify(J)}
var bx=document.getElementById("jj_box");
bx.addEventListener("input",function(e){var d=e.target.dataset;if(d.f==null)return;J[+d.i][d.f]=e.target.type==="checkbox"?(e.target.checked?1:0):e.target.value;ser()});
bx.addEventListener("change",function(e){if(e.target.dataset.f==="day")draw()});
bx.addEventListener("click",function(e){var d=e.target.dataset;if(d.del!=null){if(confirm("Remove this message?")){J.splice(+d.del,1);draw()}}});
document.getElementById("addj").onclick=function(){var mx=0;J.forEach(function(s){mx=Math.max(mx,+s.day)});J.push({id:0,day:mx+2,t:"",m:"",bell:1,email:0});draw()};draw();
</script></div>
JS;
}
/* ---------- Announcements ---------- */
function mmtsm_page_announce(){
  global $wpdb;$t=$wpdb->prefix.'mmtsm_items';
  if(isset($_POST['mmtsm_send'])&&check_admin_referer('mmtsm_a')){
    $title=sanitize_text_field(wp_unslash($_POST['title']??''));$msg=sanitize_textarea_field(wp_unslash($_POST['msg']??''));
    if($title!==''){
      $emails=mmtsm_circle_emails();$n=0;$now=current_time('mysql',true);$site=array_flip(array_map('intval',mmtsm_join_member_ids())); /* 0.15.0: members who joined on the site get announcements too */
      foreach(get_users(array('fields'=>array('ID','user_email'))) as $u){
        if(isset($site[(int)$u->ID])||isset($emails[strtolower($u->user_email)])||in_array(strtolower($u->user_email),mmtsm_testers(),true)){mmtsm_notice((int)$u->ID,'lobby',get_current_user_id(),$title.($msg?': '.$msg:''));$n++;}
      }
      $wpdb->insert($t,array('kind'=>'announce','ref'=>'','uid'=>get_current_user_id(),'target'=>0,'body'=>wp_json_encode(array('t'=>$title,'m'=>$msg,'n'=>$n)),'flag'=>0,'created'=>$now));
      echo '<div class="updated"><p>Sent to '.(int)$n.' members. They see it under the bell the next time they open The Thinking Space.</p></div>';
      if(!empty($_POST['kit'])){
        $body=array('subject'=>$title,'content'=>'<p>'.nl2br(esc_html($msg?:$title)).'</p>','public'=>false);
        $tag=(int)get_option('mmtsm_kit_tag',0);if($tag)$body['subscriber_filter']=array(array('all'=>array(array('type'=>'tag','ids'=>array($tag)))));
        $kr=mmtsm_kit('POST','broadcasts',$body);
        echo is_wp_error($kr)?'<div class="notice notice-error"><p>The bell notice went out, but the Kit draft did not: '.esc_html($kr->get_error_message()).'</p></div>':'<div class="updated"><p>A draft email is waiting in Kit under Broadcasts. Open it, check it, and press send there.</p></div>';
      }
    }
  }
  echo '<div class="wrap"><h1>Announcements</h1><div class="mc"><h3>Send an announcement</h3><p>It shows under the bell for every member. Tick the Kit box to also get a ready-to-send draft email in Kit. Nothing is emailed until you press send in Kit.</p><form method="post">';wp_nonce_field('mmtsm_a');
  echo '<p><label>Title<br><input type="text" name="title" style="width:100%;max-width:640px" required></label></p><p><label>Message (optional)<br><textarea name="msg" rows="3" style="width:100%;max-width:640px"></textarea></label></p><p><label><input type="checkbox" name="kit" value="1" '.(get_option('mmtsm_kit_key')?'checked':'disabled').'> Also make a draft email in Kit '.(get_option('mmtsm_kit_key')?'':'(add your Kit key in Settings first)').'</label></p><button class="button button-primary" name="mmtsm_send" value="1">Send to members</button></form></div>';
  echo '<div class="mc"><h3>Sent so far</h3>';
  $rows=$wpdb->get_results("SELECT body,created FROM $t WHERE kind='announce' ORDER BY id DESC LIMIT 30");
  if(!$rows)echo '<p class="mempty">Nothing sent yet.</p>';
  foreach($rows as $r){$b=json_decode($r->body,true);echo '<p style="border-bottom:1px solid #EEF3F2;padding-bottom:8px"><b>'.esc_html($b['t']??'').'</b> <span style="color:#7a8a8a">'.esc_html(mmtsm_ago(strtotime($r->created.' UTC'))).', '.(int)($b['n']??0).' members</span>'.(!empty($b['m'])?'<br>'.esc_html($b['m']):'').'</p>';}
  echo '</div></div>';
}
/* ---------- Settings ---------- */
function mmtsm_page_settings(){
  if(isset($_POST['mmtsm_test'])&&check_admin_referer('mmtsm')){
    delete_transient('mmtsm_bunny');$r=mmtsm_bunny_list(true);
    echo is_wp_error($r)?'<div class="notice notice-error"><p>Bunny said no: '.esc_html($r->get_error_message()).'</p></div>':'<div class="updated"><p>Bunny is connected. '.count($r).' videos found.</p></div>';
  }
  if(isset($_POST['mmtsm_kittest'])&&check_admin_referer('mmtsm')){$kv=trim(sanitize_text_field(wp_unslash($_POST['kitkey']??'')));if($kv!=='')update_option('mmtsm_kit_key',$kv);update_option('mmtsm_kit_tag',(int)($_POST['kittag']??0));$kr=mmtsm_kit('GET','account');echo is_wp_error($kr)?'<div class="notice notice-error"><p>'.esc_html($kr->get_error_message()).'</p></div>':'<div class="updated"><p>Kit is connected.</p></div>';}
  if(isset($_POST['mmtsm_save'])&&check_admin_referer('mmtsm')){
    update_option('mmtsm_testers',sanitize_textarea_field(wp_unslash($_POST['testers']??'')));
    update_option('mmtsm_monthly',sanitize_textarea_field(wp_unslash($_POST['monthly']??'')));
    update_option('mmtsm_url_partners',esc_url_raw(wp_unslash($_POST['upart']??'')));
    update_option('mmtsm_workbook',esc_url_raw(wp_unslash($_POST['wb']??'')));
    update_option('mmtsm_bunny_lib',sanitize_text_field(wp_unslash($_POST['lib']??'710141')));
    update_option('mmtsm_host',sanitize_text_field(wp_unslash($_POST['host']??'player.mediadelivery.net')));
    update_option('mmtsm_thumb_host',preg_replace('/[^a-z0-9.\-]/','',strtolower(preg_replace('#^https?://#i','',trim((string)wp_unslash($_POST['thumbhost']??''))))));
    update_option('mmtsm_notify_comments',empty($_POST['notifycm'])?'0':'1');
    update_option('mmtsm_ask_to',sanitize_email(wp_unslash($_POST['askto']??'')));
    update_option('mmtsm_kit_tag',(int)($_POST['kittag']??0));
    foreach(array('key'=>'mmtsm_bunny_key','tok'=>'mmtsm_tokkey','kitkey'=>'mmtsm_kit_key','cdnkey'=>'mmtsm_cdnkey') as $f=>$o){$v=trim(sanitize_text_field(wp_unslash($_POST[$f]??'')));if($v!=='')update_option($o,$v);}
    delete_transient('mmtsm_bunny');if(get_option('mmtsm_bunny_key'))mmtsm_bunny_list(true);echo '<div class="updated"><p>Saved.</p></div>';
  }
  $hk=get_option('mmtsm_bunny_key')?'Saved. Type a new one only to replace it.':'Not saved yet.';$ht=get_option('mmtsm_tokkey')?'Saved. Type a new one only to replace it.':'Not saved yet.';
  $ta=function($n,$v,$r=3){return '<textarea name="'.$n.'" rows="'.$r.'" style="width:100%;max-width:560px">'.esc_textarea($v).'</textarea>';};
  echo '<div class="wrap"><h1>Settings</h1><p>Going live is on the Dashboard.</p><form method="post">';wp_nonce_field('mmtsm');
  echo '<div class="mc"><h3>Who can get in</h3><p><label><b>Test members</b> (email addresses, one per line). They can open it while it is private.<br>'.$ta('testers',get_option('mmtsm_testers',''),3).'</label></p><p><label><b>Monthly members</b> (email addresses, one per line). They see a locked page for the Fitting It All In course. Everyone else gets everything.<br>'.$ta('monthly',get_option('mmtsm_monthly',''),3).'</label></p></div>';
  echo '<div class="mc"><h3>Videos (Bunny)</h3><p><label>Library ID<br><input type="text" name="lib" value="'.esc_attr(mmtsm_lib()).'"></label></p><p><label>Stream API key<br><input type="password" name="key" autocomplete="new-password" size="50"><br><span class="description">'.esc_html($hk).'</span></label></p><p><label>Embed token authentication key<br><input type="password" name="tok" autocomplete="new-password" size="50"><br><span class="description">'.esc_html($ht).' In Bunny: your Stream library, Security, Embed view token authentication.</span></label></p><p><label>Embed host<br><input type="text" name="host" value="'.esc_attr(get_option('mmtsm_host','player.mediadelivery.net')).'"></label></p><p><label>CDN hostname for video thumbnails (optional)<br><input type="text" name="thumbhost" size="40" value="'.esc_attr(get_option('mmtsm_thumb_host','')).'" placeholder="vz-12345678-abc.b-cdn.net"><br><span class="description">In Bunny: your Stream library, API, CDN Hostname. With this filled in, workshop and video cards show the real video thumbnail. If a thumbnail cannot load, the card keeps its color.</span></label></p><p><label>CDN token authentication key (for thumbnails)<br><input type="password" name="cdnkey" autocomplete="new-password" size="50"><br><span class="description">'.(get_option('mmtsm_cdnkey')?'Saved. Type a new one only to replace it.':'Not saved yet. While this is empty, the embed token key above is tried instead.').' In Bunny: your Stream library, Security, CDN token authentication key.</span></label></p>'.mmtsm_thumb_check().'<p><button class="button" name="mmtsm_test" value="1">Test the Bunny connection</button></p></div>';
  echo '<div class="mc"><h3>Email (Kit)</h3><p><label>Kit API key<br><input type="password" name="kitkey" autocomplete="new-password" size="50"><br><span class="description">'.(get_option('mmtsm_kit_key')?'Saved. Type a new one only to replace it.':'Not saved yet.').' In Kit: Settings, Developer, API keys.</span></label></p><p><label>Send announcement drafts only to subscribers with this tag ID (optional)<br><input type="number" name="kittag" value="'.esc_attr(get_option('mmtsm_kit_tag','')).'"></label></p><p><button class="button" name="mmtsm_kittest" value="1">Test the Kit connection</button></p></div>';
  echo '<div class="mc"><h3>Files and links</h3><p><label>Thinking Workbook file address<br><input type="text" name="wb" size="80" value="'.esc_attr(get_option('mmtsm_workbook','')).'"></label></p><p><label>Thinking partners page address<br><input type="text" name="upart" size="80" value="'.esc_attr(get_option('mmtsm_url_partners','')).'"></label></p></div>';
  echo '<div class="mc"><h3>Emails to you</h3><p><label><input type="checkbox" name="notifycm" value="1" '.checked(get_option('mmtsm_notify_comments','1')!=='0',true,false).'> Email me when a member comments (up to 20 an hour)</label></p><p><label>Send member questions and comment emails to<br><input type="email" name="askto" size="40" value="'.esc_attr(get_option('mmtsm_ask_to',get_option('admin_email'))).'"></label></p></div>';
  echo '<p><button class="button button-primary button-hero" name="mmtsm_save" value="1">Save settings</button></p></form></div>';
}

/* ---------- Video types: one shared list for Teaching in Action and Teaching Strategies ---------- */
function mmtsm_page_ex(){
  if(!current_user_can('manage_options'))return;
  if(isset($_POST['mmtsm_exsave'])&&check_admin_referer('mmtsm_ex')){
    $types=array();foreach(preg_split('/\r?\n/',(string)wp_unslash($_POST['types']??'')) as $t){$t=sanitize_text_field($t);if($t!==''&&!in_array($t,$types,true))$types[]=$t;}
    update_option('mmtsm_extypes',$types);
    $m=array();foreach((array)($_POST['ty']??array()) as $k=>$v){$k=sanitize_text_field(wp_unslash($k));$v=sanitize_text_field(wp_unslash($v));$m[$k]=in_array($v,$types,true)?$v:'';}
    update_option('mmtsm_extype',$m);
    echo '<div class="updated"><p>Saved. Members see the new filter right away.</p></div>';
  }
  $types=mmtsm_extypes();$map=mmtsm_extype_map();$L=mmtsm_ex_lessons();
  echo '<div class="wrap"><h1>Video types</h1><p>One list of types filters both Teaching in Action and Teaching Strategies. Change the list here, then pick a type for each video. A type only shows as a filter button when at least one video in that section has it. A quick coaching Q+A with a type shows in Teaching Strategies; one with No type shows with the Workshops.</p><form method="post">';wp_nonce_field('mmtsm_ex');
  echo '<div class="mc"><h3>Types</h3><p>One per line, in the order the filter buttons should show. To rename a type, change it here and then re-pick it for its lessons below before saving.</p><textarea name="types" rows="'.max(4,count($types)+1).'" style="width:100%;max-width:520px">'.esc_textarea(implode("\n",$types)).'</textarea></div>';
  echo '<div class="mc"><h3>Videos</h3><table class="widefat striped" style="max-width:900px"><thead><tr><th>Video</th><th>Where members see it</th><th>Type</th></tr></thead><tbody>';
  foreach($L as $k=>$l){
    echo '<tr><td>'.esc_html($l['t']).'</td><td>'.esc_html($l['from']).'</td><td><select name="ty['.esc_attr($k).']"><option value="">No type</option>';
    foreach($types as $t)echo '<option value="'.esc_attr($t).'"'.selected($map[$k]??'',$t,false).'>'.esc_html($t).'</option>';
    echo '</select></td></tr>';
  }
  if(!$L)echo '<tr><td colspan="3">No videos yet.</td></tr>';
  echo '</tbody></table></div><p><button class="button button-primary button-hero" name="mmtsm_exsave" value="1">Save</button></p></form></div>';
}

/* 0.18.1: shows one real thumbnail from your library right on the Settings page, so you can see whether thumbnails work */
function mmtsm_thumb_check(){
  if(!get_option('mmtsm_thumb_host'))return '';
  $map=get_option('mmtsm_vmap',array());if(!is_array($map)||!$map)return '';
  $g=reset($map);$u=mmtsm_thumb_url($g);if(!$u)return '';
  return '<div style="display:flex;gap:14px;align-items:center;margin:6px 0 14px"><img src="'.esc_url($u).'" alt="" style="width:160px;height:90px;object-fit:cover;border-radius:10px;background:#EAF5F2" onload="this.nextElementSibling.textContent=\'Thumbnails are working.\';this.nextElementSibling.style.color=\'#397E83\'" onerror="this.style.display=\'none\';this.nextElementSibling.textContent=\'This thumbnail did not load. Check the CDN hostname, then paste the CDN token authentication key.\';this.nextElementSibling.style.color=\'#a02a4a\'"><b>Checking a thumbnail...</b></div>';
}

/* ---------- Lounge (0.23.0) ---------- */
function mmtsm_page_lounge(){MMTSM_Lounge::admin_page();}
