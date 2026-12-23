<?php
/**
 * The Thinking Space: member feedback (added Dec 10, 2026).
 *
 * Welcome card (once), a swipe pop-up of up to three yes-or-no cards (once a day), a
 * "More like this" heart under videos, a monthly vote, quiet finish rates,
 * the Member pulse admin page and a Monday summary email.
 *
 * Loaded by one line in mm-ts-membership.php. Everything lives in this
 * folder, so removing that line turns all of it off.
 */
if(!defined('ABSPATH'))exit;
define('MMTSFB_VER','1.1.0');

/* ---------- settings and stored data ---------- */

function mmtsfb_settings(){
  $d=array('on'=>0,'email'=>'toluca@markersandminions.com','weekly'=>1);
  $s=get_option('mmtsfb_settings',array());
  return array_merge($d,is_array($s)?$s:array());
}

function mmtsfb_default_statements(){
  return array(
    'I like long form workshops and find them valuable.',
    'I prefer short videos over the longer workshops.',
    'I usually have less than 30 minutes a week for PD.',
    'I mostly watch PD after my kids are in bed or on weekends.',
    'A midyear reset plan would help me in January.',
    'Small groups are where I want the most help right now.',
    "I'd rather have a printable plan than a video.",
    'Planning takes me longer than I want it to.',
    "I've tried something from The Thinking Space with my class this month.",
  );
}

/* id => statement text, in the order members see them */
function mmtsfb_statements(){
  $s=get_option('mmtsfb_statements',null);
  if(!is_array($s)){
    $s=array();$i=1;
    foreach(mmtsfb_default_statements() as $t){$s['s'.$i]=$t;$i++;}
    update_option('mmtsfb_statements',$s,false);
    update_option('mmtsfb_next',$i,false);
  }
  return $s;
}

function mmtsfb_vote(){$v=get_option('mmtsfb_vote',array());return is_array($v)?$v:array();}

function mmtsfb_welcome_choices(){
  return array(
    'grade'=>array('K','1','2','3','4','5','6','More than one'),
    'hard'=>array('Fitting it all in','Small groups','Writing','Kids who are behind','Planning takes forever','Something else'),
    'like'=>array('Short videos (5 to 10 minutes)','Full workshops I can plan alongside','Printables I can use tomorrow','A mix'),
  );
}

function mmtsfb_today(){return wp_date('Y-m-d');}

function mmtsfb_meta($uid,$key,$def=array()){
  $v=get_user_meta($uid,$key,true);
  return ($v===''||$v===false||$v===null)?$def:$v;
}

/* Admins and test members never count in the numbers. */
function mmtsfb_excluded_ids(){
  static $ids=null;if($ids!==null)return $ids;
  $ids=array_map('intval',get_users(array('role__in'=>array('administrator'),'fields'=>'ID')));
  if(function_exists('mmtsm_testers')){
    foreach((array)mmtsm_testers() as $em){
      $u=get_user_by('email',$em);
      if($u)$ids[]=(int)$u->ID;
    }
  }
  return array_values(array_unique($ids));
}

function mmtsfb_is_tester(){
  if(!function_exists('mmtsm_testers'))return false;
  $u=wp_get_current_user();
  return $u&&$u->ID&&in_array(strtolower($u->user_email),array_map('strtolower',(array)mmtsm_testers()),true);
}

/* Who sees the cards and the heart: everyone once it is switched on,
   before that only admins and test members. */
function mmtsfb_can_see(){
  if(!is_user_logged_in())return false;
  if(current_user_can('manage_options'))return true;
  $st=mmtsfb_settings();
  if(!empty($st['on']))return true;
  return mmtsfb_is_tester();
}

function mmtsfb_valid_key($k){return is_string($k)&&preg_match('/^[a-z]{1,4}(:[0-9]{1,4}){1,2}$/',$k);}

/* Video titles from the Thinking Space catalog. */
/* Title, length and section for every video key a member can watch, hidden ones included,
   so Member pulse never shows a bare key. Workshop titles use the Workshops page wording. */
function mmtsfb_titles(){
  static $t=null;if($t!==null)return $t;
  $t=array();
  $add=function($k,$title,$m,$g)use(&$t){if($k!==''&&!isset($t[$k]))$t[$k]=array('t'=>$title!==''?$title:$k,'m'=>(int)$m,'g'=>$g);};
  if(function_exists('mmtsm_catalog')){
    $c=mmtsm_catalog();$ov=function_exists('mmtsm_ov')?mmtsm_ov():array();
    foreach((array)($c['groups']??array()) as $g){
      foreach((array)($g['items']??array()) as $it){
        if(!isset($it['k']))continue;$o=$ov[$it['k']]??array();
        $add($it['k'],!empty($o['t'])?$o['t']:($it['t']??''),!empty($o['m'])?$o['m']:($it['m']??0),$g['t']??'');
      }
    }
    $cn=$c['course']['t']??'Course';
    foreach((array)($c['course']['mods']??array()) as $m){foreach((array)($m['l']??array()) as $it){if(isset($it['k']))$add($it['k'],$it['t']??'',$it['m']??0,$cn);}}
  }
  if(function_exists('mmtsm_xws')){
    foreach(mmtsm_xws() as $i=>$x){$k='xw:'.$i;$o=($ov??array())[$k]??array();
      $title=!empty($o['t'])?$o['t']:($x['t']??'');if(!empty($x['gone']))$title.=' (removed from Workshops)';
      $add($k,$title,!empty($o['m'])?$o['m']:($x['m']??0),'Workshops');}
  }
  if(function_exists('mmtsm_colls')){
    foreach(mmtsm_colls() as $cl){foreach((array)($cl['items']??array()) as $it){$add('cl:'.$cl['id'].':'.$it['id'],$it['t']??'',0,'Collection: '.($cl['name']??''));}}
  }
  $extra=get_option('mmtsfb_titles',array());
  if(is_array($extra))foreach($extra as $k=>$v)$add($k,(string)$v,0,'');
  return $t;
}
function mmtsfb_title_for($k){
  $T=mmtsfb_titles();if(isset($T[$k]))return $T[$k];
  return array('t'=>(strpos($k,'xw:')===0?'Removed workshop':'Removed video').' ('.$k.')','m'=>0,'g'=>'');
}

/* How far each member got in each video, 0 to 100. Read from the progress the app saves on the
   server while a member watches (every 15 seconds and at the end), so it is current without the
   member coming back. Older numbers the feedback card sent are kept, and a number only ever goes up. */
function mmtsfb_member_prog(){
  $out=array();
  foreach(mmtsfb_all_meta('mmtsm_prog') as $uid=>$p){
    if(!is_array($p))continue;
    foreach($p as $k=>$o){
      if(!is_array($o))continue;$d=(float)($o['d']??0);$mx=(float)($o['max']??0);
      if($mx>=1000000)$pct=100;elseif($d>0)$pct=(int)round(min(1,$mx/$d)*100);else continue;
      $out[$uid][$k]=$pct;
    }
  }
  foreach(mmtsfb_all_meta('mmtsfb_prog') as $uid=>$p){
    if(!is_array($p))continue;
    foreach($p as $k=>$pct){$pct=(int)$pct;if(!isset($out[$uid][$k])||$pct>$out[$uid][$k])$out[$uid][$k]=$pct;}
  }
  return $out;
}

function mmtsfb_all_meta($key){
  global $wpdb;
  $rows=$wpdb->get_results($wpdb->prepare("SELECT user_id, meta_value FROM {$wpdb->usermeta} WHERE meta_key=%s",$key));
  $ex=mmtsfb_excluded_ids();$out=array();
  foreach((array)$rows as $r){
    $uid=(int)$r->user_id;
    if(in_array($uid,$ex,true))continue;
    $out[$uid]=maybe_unserialize($r->meta_value);
  }
  return $out;
}

/* ---------- what a member gets on Home ---------- */

/* The next few statements for the swipe pop-up: new ones first, then ones the member skipped. */
function mmtsfb_deck($uid,$n=3){
  $sw=mmtsfb_meta($uid,'mmtsfb_swipes');if(!is_array($sw))$sw=array();
  $new=array();$again=array();
  foreach(mmtsfb_statements() as $id=>$txt){
    if(!isset($sw[$id]))$new[]=array('id'=>$id,'t'=>$txt);
    elseif(is_array($sw[$id])&&$sw[$id]['a']==='x')$again[]=array('id'=>$id,'t'=>$txt);
  }
  return array_slice($new?$new:$again,0,$n);
}

/* What Home gets: "deck" is the swipe pop-up (up to three cards, once a day), "show" is the one card that sits on the page. */
function mmtsfb_state($uid){
  $out=array('can'=>mmtsfb_can_see(),'show'=>'none','hearts'=>array(),'deck'=>array());
  if(!$out['can'])return $out;
  $out['hearts']=array_keys((array)mmtsfb_meta($uid,'mmtsfb_hearts'));
  if(mmtsfb_meta($uid,'mmtsfb_day','')!==mmtsfb_today())$out['deck']=mmtsfb_deck($uid);
  $v=mmtsfb_vote();
  if(!empty($v['id'])&&!empty($v['open'])&&mmtsfb_meta($uid,'mmtsfb_vlater','')!==mmtsfb_today()){
    $mine=mmtsfb_meta($uid,'mmtsfb_vote_'.$v['id'],null);
    if(empty($mine)){
      $out['show']='vote';$out['vote']=array('id'=>$v['id'],'q'=>$v['q'],'opts'=>$v['opts']);
      return $out;
    }
  }
  if(!empty($v['id'])&&empty($v['open'])&&isset($v['winner'])&&$v['winner']>=0&&isset($v['opts'][$v['winner']])){
    if(mmtsfb_meta($uid,'mmtsfb_winner_seen','')!==$v['id']){
      $mine=mmtsfb_meta($uid,'mmtsfb_vote_'.$v['id'],null);
      $out['show']='winner';
      $out['winner']=array('id'=>$v['id'],'t'=>$v['opts'][$v['winner']],'mine'=>(is_array($mine)&&isset($mine['p'])&&(int)$mine['p']===(int)$v['winner']));
      return $out;
    }
  }
  $w=mmtsfb_meta($uid,'mmtsfb_welcome',null);
  if(empty($w)){
    /* "Not now" puts the welcome card away for two weeks. */
    $wl=(int)mmtsfb_meta($uid,'mmtsfb_wlater',0);
    if(!$wl||time()-$wl>14*DAY_IN_SECONDS){$out['show']='welcome';$out['welcome']=mmtsfb_welcome_choices();}
  }
  return $out;
}

function mmtsfb_pct_yes($sid){
  $yes=0;$all=0;
  foreach(mmtsfb_all_meta('mmtsfb_swipes') as $uid=>$sw){
    if(!is_array($sw)||!isset($sw[$sid])||!is_array($sw[$sid]))continue;
    $a=$sw[$sid]['a'];
    if($a==='y'){$yes++;$all++;}elseif($a==='n'){$all++;}
  }
  return array($yes,$all);
}

/* ---------- REST: mmtsfb/v1 (uses the same wp_rest nonce the app already has) ---------- */

add_action('rest_api_init',function(){
  $ns='mmtsfb/v1';
  $see=function(){return mmtsfb_can_see();};
  $in=function(){return is_user_logged_in();};
  register_rest_route($ns,'/me',array('methods'=>'GET','callback'=>'mmtsfb_r_me','permission_callback'=>$in));
  register_rest_route($ns,'/welcome',array('methods'=>'POST','callback'=>'mmtsfb_r_welcome','permission_callback'=>$see));
  register_rest_route($ns,'/swipe',array('methods'=>'POST','callback'=>'mmtsfb_r_swipe','permission_callback'=>$see));
  register_rest_route($ns,'/vote',array('methods'=>'POST','callback'=>'mmtsfb_r_vote','permission_callback'=>$see));
  register_rest_route($ns,'/winner',array('methods'=>'POST','callback'=>'mmtsfb_r_winner','permission_callback'=>$see));
  register_rest_route($ns,'/later',array('methods'=>'POST','callback'=>'mmtsfb_r_later','permission_callback'=>$see));
  register_rest_route($ns,'/heart',array('methods'=>'POST','callback'=>'mmtsfb_r_heart','permission_callback'=>$see));
});

function mmtsfb_r_me(){
  $uid=get_current_user_id();
  update_user_meta($uid,'mmtsfb_seen',time());
  return rest_ensure_response(mmtsfb_state($uid));
}

function mmtsfb_pick_one($val,$allowed){
  $val=is_string($val)?trim($val):'';
  return in_array($val,$allowed,true)?$val:'';
}

function mmtsfb_r_welcome(WP_REST_Request $r){
  $uid=get_current_user_id();$c=mmtsfb_welcome_choices();
  $w=array(
    'grade'=>mmtsfb_pick_one($r->get_param('grade'),$c['grade']),
    'hard'=>mmtsfb_pick_one($r->get_param('hard'),$c['hard']),
    'like'=>mmtsfb_pick_one($r->get_param('like'),$c['like']),
    'wish'=>mb_substr(sanitize_textarea_field((string)$r->get_param('wish')),0,1000),
    't'=>time(),
  );
  if($w['grade']===''&&$w['hard']===''&&$w['like']==='')return new WP_Error('mmtsfb_empty','Pick at least one answer.',array('status'=>400));
  update_user_meta($uid,'mmtsfb_welcome',$w);
  return rest_ensure_response(array('ok'=>true,'saved'=>mmtsfb_meta($uid,'mmtsfb_welcome')));
}

function mmtsfb_r_swipe(WP_REST_Request $r){
  $uid=get_current_user_id();
  $sid=(string)$r->get_param('sid');$a=(string)$r->get_param('a');
  $all=mmtsfb_statements();
  if(!isset($all[$sid])||!in_array($a,array('y','n','x'),true))return new WP_Error('mmtsfb_bad','That card could not be saved.',array('status'=>400));
  $sw=mmtsfb_meta($uid,'mmtsfb_swipes');if(!is_array($sw))$sw=array();
  $sw[$sid]=array('a'=>$a,'t'=>time());
  update_user_meta($uid,'mmtsfb_swipes',$sw);
  update_user_meta($uid,'mmtsfb_day',mmtsfb_today());
  $saved=mmtsfb_meta($uid,'mmtsfb_swipes');
  list($yes,$n)=mmtsfb_pct_yes($sid);
  return rest_ensure_response(array('ok'=>isset($saved[$sid]),'a'=>$a,'yes'=>$yes,'n'=>$n,'pct'=>$n?round($yes*100/$n):null));
}

function mmtsfb_r_vote(WP_REST_Request $r){
  $uid=get_current_user_id();$v=mmtsfb_vote();
  if(empty($v['id'])||empty($v['open'])||(string)$r->get_param('id')!==$v['id'])return new WP_Error('mmtsfb_closed','This vote has closed.',array('status'=>400));
  $p=(int)$r->get_param('p');
  $o=mb_substr(sanitize_text_field((string)$r->get_param('o')),0,300);
  if($p===-1){if($o==='')return new WP_Error('mmtsfb_empty','Tell me what you would like.',array('status'=>400));}
  elseif(!isset($v['opts'][$p]))return new WP_Error('mmtsfb_bad','Pick one of the choices.',array('status'=>400));
  update_user_meta($uid,'mmtsfb_vote_'.$v['id'],array('p'=>$p,'o'=>$p===-1?$o:'','t'=>time()));
  return rest_ensure_response(array('ok'=>!empty(mmtsfb_meta($uid,'mmtsfb_vote_'.$v['id'],null))));
}

function mmtsfb_r_winner(WP_REST_Request $r){
  $uid=get_current_user_id();
  update_user_meta($uid,'mmtsfb_winner_seen',sanitize_key((string)$r->get_param('id')));
  return rest_ensure_response(array('ok'=>true));
}

/* Something was put away: the welcome card for two weeks, the vote or the swipe pop-up until tomorrow. */
function mmtsfb_r_later(WP_REST_Request $r){
  $uid=get_current_user_id();$k=(string)$r->get_param('k');
  if($k==='welcome')update_user_meta($uid,'mmtsfb_wlater',time());
  elseif($k==='vote')update_user_meta($uid,'mmtsfb_vlater',mmtsfb_today());
  else update_user_meta($uid,'mmtsfb_day',mmtsfb_today()); /* the swipe pop-up was closed: nothing more today */
  return rest_ensure_response(array('ok'=>true));
}

function mmtsfb_r_heart(WP_REST_Request $r){
  $uid=get_current_user_id();$k=(string)$r->get_param('k');
  if(!mmtsfb_valid_key($k))return new WP_Error('mmtsfb_bad','Unknown video.',array('status'=>400));
  $h=mmtsfb_meta($uid,'mmtsfb_hearts');if(!is_array($h))$h=array();
  $on=(bool)$r->get_param('on');
  if($on)$h[$k]=time();else unset($h[$k]);
  update_user_meta($uid,'mmtsfb_hearts',$h);
  $title=sanitize_text_field((string)$r->get_param('title'));
  $titles=mmtsfb_titles();
  if($on&&$title!==''&&!isset($titles[$k])){
    $ex=get_option('mmtsfb_titles',array());if(!is_array($ex))$ex=array();
    if(count($ex)<500){$ex[$k]=mb_substr($title,0,150);update_option('mmtsfb_titles',$ex,false);}
  }
  $saved=mmtsfb_meta($uid,'mmtsfb_hearts');
  return rest_ensure_response(array('ok'=>true,'k'=>$k,'on'=>isset($saved[$k])));
}

/* ---------- load the card script on The Thinking Space for signed-in members ---------- */

add_action('wp_enqueue_scripts',function(){
  if(!is_user_logged_in())return;
  $uri=isset($_SERVER['REQUEST_URI'])?(string)$_SERVER['REQUEST_URI']:'';
  if(!preg_match('#^/thinking-space/?(\?|$)#',$uri))return;
  $u=plugin_dir_url(__FILE__);
  /* SiteGround drops the version from the address, so the version is part of the name. That way browsers never keep an old copy. */
  $h='mmtsfb-'.str_replace('.','-',MMTSFB_VER);
  wp_enqueue_style($h,$u.'feedback.css',array(),MMTSFB_VER);
  wp_enqueue_script($h,$u.'feedback.js',array(),MMTSFB_VER,true);
},50);

/* ---------- numbers for Member pulse and the Monday email ---------- */

function mmtsfb_swipe_stats($since=0){
  $stm=mmtsfb_statements();$sw=mmtsfb_all_meta('mmtsfb_swipes');$wel=mmtsfb_all_meta('mmtsfb_welcome');
  $out=array();
  foreach($stm as $id=>$txt)$out[$id]=array('t'=>$txt,'y'=>0,'n'=>0,'x'=>0,'g'=>array());
  foreach($sw as $uid=>$list){
    if(!is_array($list))continue;
    $grade=(is_array($wel[$uid]??null)&&!empty($wel[$uid]['grade']))?$wel[$uid]['grade']:'No grade given';
    foreach($list as $id=>$row){
      if(!isset($out[$id])||!is_array($row))continue;
      if($since&&(int)$row['t']<$since)continue;
      $a=$row['a'];if(!in_array($a,array('y','n','x'),true))continue;
      $out[$id][$a]++;
      if($a!=='x'){
        if(!isset($out[$id]['g'][$grade]))$out[$id]['g'][$grade]=array('y'=>0,'all'=>0);
        $out[$id]['g'][$grade]['all']++;
        if($a==='y')$out[$id]['g'][$grade]['y']++;
      }
    }
  }
  return $out;
}

function mmtsfb_vote_stats(){
  $v=mmtsfb_vote();if(empty($v['id']))return null;
  $tally=array_fill(0,count($v['opts']),0);$other=array();$total=0;
  foreach(mmtsfb_all_meta('mmtsfb_vote_'.$v['id']) as $uid=>$row){
    if(!is_array($row))continue;$total++;
    $p=(int)$row['p'];
    if($p===-1){$u=get_userdata($uid);$other[]=array('who'=>$u?$u->display_name:'A member','o'=>$row['o']);}
    elseif(isset($tally[$p]))$tally[$p]++;
  }
  return array('v'=>$v,'tally'=>$tally,'other'=>$other,'total'=>$total);
}

function mmtsfb_video_stats(){
  $rows=array();
  foreach(mmtsfb_member_prog() as $uid=>$p){
    foreach($p as $k=>$pct){
      if(!isset($rows[$k]))$rows[$k]=array('started'=>0,'sum'=>0,'hearts'=>0);
      $rows[$k]['started']++;$rows[$k]['sum']+=(int)$pct;
    }
  }
  foreach(mmtsfb_all_meta('mmtsfb_hearts') as $uid=>$h){
    if(!is_array($h))continue;
    foreach($h as $k=>$t){if(!isset($rows[$k]))$rows[$k]=array('started'=>0,'sum'=>0,'hearts'=>0);$rows[$k]['hearts']++;}
  }
  $out=array();
  foreach($rows as $k=>$r){
    $ti=mmtsfb_title_for($k);
    $out[]=array('k'=>$k,'t'=>$ti['t'],'g'=>$ti['g'],'m'=>$ti['m'],
      'started'=>$r['started'],'avg'=>$r['started']?round($r['sum']/$r['started']):null,'hearts'=>$r['hearts']);
  }
  usort($out,function($a,$b){return ($b['hearts']<=>$a['hearts'])?:($b['started']<=>$a['started']);});
  return $out;
}

/* Last time each member opened The Thinking Space. Uses the plugin's own
   record when it has one, plus the time this feedback code last saw them. */
function mmtsfb_last_active(){
  global $wpdb;$map=array();
  $keys=$wpdb->get_col("SELECT DISTINCT meta_key FROM {$wpdb->usermeta} WHERE meta_key LIKE 'mmtsm%' AND (meta_key LIKE '%last%' OR meta_key LIKE '%seen%' OR meta_key LIKE '%active%')");
  $keys=array_merge((array)$keys,array('mmtsfb_seen'));
  foreach($keys as $key){
    foreach(mmtsfb_all_meta($key) as $uid=>$val){
      if(is_array($val))continue;
      $ts=is_numeric($val)?(int)$val:strtotime((string)$val);
      if($ts>1500000000000)$ts=(int)($ts/1000); /* milliseconds */
      if($ts<1500000000||$ts>time()+86400)continue;
      if(!isset($map[$uid])||$ts>$map[$uid])$map[$uid]=$ts;
    }
  }
  return $map;
}

/* ---------- Member pulse admin page ---------- */

add_action('admin_menu',function(){
  global $admin_page_hooks;
  if(isset($admin_page_hooks['mmtsm_home']))add_submenu_page('mmtsm_home','Member pulse','Member pulse','manage_options','mmtsfb_pulse','mmtsfb_admin_page');
  else add_menu_page('Member pulse','Member pulse','manage_options','mmtsfb_pulse','mmtsfb_admin_page','dashicons-heart',59);
},99);

add_action('admin_init',function(){
  if(!isset($_POST['mmtsfb_do'])||!current_user_can('manage_options'))return;
  check_admin_referer('mmtsfb_admin');
  $do=sanitize_key($_POST['mmtsfb_do']);$msg='saved';
  $st=mmtsfb_settings();
  if($do==='on'){$st['on']=1;update_option('mmtsfb_settings',$st,false);$msg='on';}
  elseif($do==='off'){$st['on']=0;update_option('mmtsfb_settings',$st,false);$msg='off';}
  elseif($do==='settings'){
    $st['email']=sanitize_email(wp_unslash($_POST['email']??''));
    $st['weekly']=empty($_POST['weekly'])?0:1;
    update_option('mmtsfb_settings',$st,false);
    $lines=preg_split('/\r\n|\r|\n/',(string)wp_unslash($_POST['statements']??''));
    $old=mmtsfb_statements();$byText=array_flip($old);$next=(int)get_option('mmtsfb_next',count($old)+1);$new=array();
    foreach($lines as $ln){
      $ln=trim(sanitize_text_field($ln));if($ln==='')continue;
      if(isset($byText[$ln]))$new[$byText[$ln]]=$ln;
      else{$new['s'.$next]=$ln;$next++;}
    }
    update_option('mmtsfb_statements',$new,false);update_option('mmtsfb_next',$next,false);
  }
  elseif($do==='newvote'){
    $q=sanitize_text_field(wp_unslash($_POST['q']??''));if($q==='')$q='What should I make next?';
    $opts=array();
    foreach((array)($_POST['opt']??array()) as $o){$o=trim(sanitize_text_field(wp_unslash($o)));if($o!=='')$opts[]=$o;}
    if(count($opts)>=2){update_option('mmtsfb_vote',array('id'=>'v'.time(),'q'=>$q,'opts'=>array_slice($opts,0,4),'open'=>1,'winner'=>-1,'started'=>time()),false);$msg='vote';}
    else $msg='needtwo';
  }
  elseif($do==='closevote'){$v=mmtsfb_vote();if($v){$v['open']=0;update_option('mmtsfb_vote',$v,false);}}
  elseif($do==='reopenvote'){$v=mmtsfb_vote();if($v){$v['open']=1;$v['winner']=-1;update_option('mmtsfb_vote',$v,false);}}
  elseif($do==='winner'){$v=mmtsfb_vote();$w=(int)($_POST['w']??-1);if($v&&isset($v['opts'][$w])){$v['winner']=$w;$v['open']=0;update_option('mmtsfb_vote',$v,false);}}
  elseif($do==='clearvote'){delete_option('mmtsfb_vote');}
  elseif($do==='resetme'){
    $uid=get_current_user_id();
    foreach(array('mmtsfb_welcome','mmtsfb_swipes','mmtsfb_day','mmtsfb_hearts','mmtsfb_winner_seen','mmtsfb_wlater','mmtsfb_vlater','mmtsfb_prog') as $k)delete_user_meta($uid,$k);
    $v=mmtsfb_vote();if(!empty($v['id']))delete_user_meta($uid,'mmtsfb_vote_'.$v['id']);
    $msg='reset';
  }
  elseif($do==='nextcard'){delete_user_meta(get_current_user_id(),'mmtsfb_day');$msg='next';}
  wp_safe_redirect(add_query_arg(array('page'=>'mmtsfb_pulse','mmtsfb_msg'=>$msg),admin_url('admin.php')));exit;
});

function mmtsfb_form_open($do){
  echo '<form method="post" style="display:inline">';wp_nonce_field('mmtsfb_admin');
  echo '<input type="hidden" name="mmtsfb_do" value="'.esc_attr($do).'">';
}

function mmtsfb_admin_page(){
  if(!current_user_can('manage_options'))return;
  $st=mmtsfb_settings();
  $msgs=array('saved'=>'Saved.','on'=>'Members can now see the cards and the heart.','off'=>'Only you and test members see them now.','vote'=>'The vote is open. Members see it on Home.','needtwo'=>'A vote needs at least two choices.','reset'=>'Your own answers are cleared, so you can try it again as a member would.','next'=>'Your next card will show on Home now.');
  $m=isset($_GET['mmtsfb_msg'])?sanitize_key($_GET['mmtsfb_msg']):'';
  ?>
  <div class="wrap mmtsfb-admin">
  <style>
  .mmtsfb-admin{max-width:1100px}
  .mmtsfb-admin h1{font-size:26px;margin-bottom:4px}
  .mmtsfb-admin .sub{color:#555;margin:0 0 18px}
  .mmtsfb-admin .box{background:#fff;border:1px solid #e6dfd6;border-radius:14px;padding:18px 20px;margin:0 0 18px}
  .mmtsfb-admin .box h2{margin:0 0 10px;font-size:18px}
  .mmtsfb-admin table{border-collapse:collapse;width:100%}
  .mmtsfb-admin th,.mmtsfb-admin td{text-align:left;padding:8px 10px;border-bottom:1px solid #f0ebe4;vertical-align:top}
  .mmtsfb-admin th{font-weight:600;color:#397E83}
  .mmtsfb-admin .bar{display:inline-block;height:8px;border-radius:4px;background:#397E83;vertical-align:middle;margin-right:6px}
  .mmtsfb-admin .muted{color:#777;font-size:12px}
  .mmtsfb-admin .pill{display:inline-block;padding:3px 10px;border-radius:999px;font-size:12px;font-weight:600}
  .mmtsfb-admin .pill.on{background:#e3f1f1;color:#2b6266}.mmtsfb-admin .pill.off{background:#fde8ee;color:#a33b5a}
  .mmtsfb-admin .grid3{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
  .mmtsfb-admin textarea{width:100%;min-height:200px}
  @media(max-width:900px){.mmtsfb-admin .grid3{grid-template-columns:1fr}}
  </style>
  <h1>Member pulse</h1>
  <p class="sub">What members tell you with a tap. Admin and test accounts are left out of every number.</p>
  <?php if($m&&isset($msgs[$m]))echo '<div class="notice notice-success"><p>'.esc_html($msgs[$m]).'</p></div>'; ?>

  <div class="box">
    <?php if(!empty($st['on'])): ?>
      <span class="pill on">Showing to all members</span>
      <p>The welcome card, swipe card, vote and heart show for every member. <?php mmtsfb_form_open('off'); ?><button class="button">Show only to me and test members</button></form></p>
    <?php else: ?>
      <span class="pill off">Only you and test members see it</span>
      <p>Members don't see the cards or the heart yet. <?php mmtsfb_form_open('on'); ?><button class="button button-primary">Show it to all members</button></form></p>
    <?php endif; ?>
  </div>

  <?php
  $ss=mmtsfb_swipe_stats();
  echo '<div class="box"><h2>Swipe answers</h2><table><tr><th>Statement</th><th>Said yes</th><th>Answered</th><th>By grade (yes / answered)</th></tr>';
  foreach($ss as $id=>$r){
    $n=$r['y']+$r['n'];$pct=$n?round($r['y']*100/$n):null;
    $g=array();ksort($r['g']);
    foreach($r['g'] as $gr=>$gv)$g[]=esc_html(($gr==='More than one'||$gr==='No grade given'?$gr:'Grade '.$gr).': '.$gv['y'].'/'.$gv['all']);
    echo '<tr><td>'.esc_html($r['t']).'</td><td>'.($pct===null?'<span class="muted">No answers yet</span>':'<span class="bar" style="width:'.(int)($pct*0.8).'px"></span>'.$pct.'%').'</td><td>'.$n.($r['x']?' <span class="muted">('.$r['x'].' skipped)</span>':'').'</td><td class="muted">'.implode('<br>',$g).'</td></tr>';
  }
  echo '</table></div>';

  $wel=mmtsfb_all_meta('mmtsfb_welcome');$c=mmtsfb_welcome_choices();
  $count=array('grade'=>array(),'hard'=>array(),'like'=>array());$wishes=array();
  foreach($wel as $uid=>$w){
    if(!is_array($w))continue;
    foreach($count as $f=>$x){if(!empty($w[$f]))$count[$f][$w[$f]]=($count[$f][$w[$f]]??0)+1;}
    if(!empty($w['wish'])){$u=get_userdata($uid);$wishes[]=array('who'=>$u?$u->display_name:'A member','t'=>$w['wish']);}
  }
  $labels=array('grade'=>'Grade this year','hard'=>'Taking the most out of them','like'=>'How they like PD');
  echo '<div class="box"><h2>Welcome answers <span class="muted">('.count($wel).' members)</span></h2><div class="grid3">';
  foreach($labels as $f=>$lab){
    echo '<div><strong>'.esc_html($lab).'</strong><table>';
    foreach($c[$f] as $opt){$k=$count[$f][$opt]??0;echo '<tr><td>'.esc_html($f==='grade'&&$opt!=='More than one'?'Grade '.$opt:$opt).'</td><td>'.$k.'</td></tr>';}
    echo '</table></div>';
  }
  echo '</div>';
  echo '<h3 style="margin-top:16px">"Anything you wish I\'d make?"</h3>';
  if(!$wishes)echo '<p class="muted">No wishes yet.</p>';
  else{echo '<table>';foreach($wishes as $w)echo '<tr><td style="width:180px">'.esc_html($w['who']).'</td><td>'.esc_html($w['t']).'</td></tr>';echo '</table>';}
  echo '</div>';

  $vs=mmtsfb_vote_stats();
  echo '<div class="box"><h2>The vote</h2>';
  if(!$vs){
    echo '<p>No vote yet. Set one up below and it shows on Home until each member votes.</p>';
  }else{
    $v=$vs['v'];
    echo '<p><strong>'.esc_html($v['q']).'</strong> '.(!empty($v['open'])?'<span class="pill on">Open</span>':'<span class="pill off">Closed</span>').' <span class="muted">'.$vs['total'].' votes</span></p><table>';
    foreach($v['opts'] as $i=>$o){
      echo '<tr><td>'.esc_html($o).(isset($v['winner'])&&(int)$v['winner']===$i?' <span class="pill on">Winner</span>':'').'</td><td>'.$vs['tally'][$i].'</td><td>';
      mmtsfb_form_open('winner');echo '<input type="hidden" name="w" value="'.(int)$i.'"><button class="button button-small">Make this the winner</button></form></td></tr>';
    }
    echo '<tr><td>Something else</td><td>'.count($vs['other']).'</td><td></td></tr></table>';
    if($vs['other']){echo '<h3>"Something else" answers</h3><table>';foreach($vs['other'] as $o)echo '<tr><td style="width:180px">'.esc_html($o['who']).'</td><td>'.esc_html($o['o']).'</td></tr>';echo '</table>';}
    echo '<p>';
    if(!empty($v['open'])){mmtsfb_form_open('closevote');echo '<button class="button">Close the vote</button></form> ';}
    else{mmtsfb_form_open('reopenvote');echo '<button class="button">Reopen the vote</button></form> ';}
    mmtsfb_form_open('clearvote');echo '<button class="button" onclick="return confirm(\'Remove this vote and its results?\')">Remove this vote</button></form></p>';
    echo '<p class="muted">When you pick a winner, the vote closes and members see "The vote is in" on Home once.</p>';
  }
  echo '<h3>Set up a new vote</h3>';
  mmtsfb_form_open('newvote');
  echo '<p><label>Question<br><input type="text" name="q" class="regular-text" value="What should I make next?"></label></p>';
  for($i=1;$i<=3;$i++)echo '<p><label>Choice '.$i.'<br><input type="text" name="opt[]" class="regular-text"></label></p>';
  echo '<p class="muted">Members also get "Something else" with a short box. Starting a new vote replaces the current one.</p><button class="button button-primary">Open this vote</button></form></div>';

  $vid=mmtsfb_video_stats();
  echo '<div class="box"><h2>Videos</h2><p class="muted">How far members get on average, and how many tapped "More like this". Finish rates update while members watch.</p><table><tr><th>Video</th><th>Length</th><th>Members who started</th><th>Average finish</th><th>Hearts</th></tr>';
  if(!$vid)echo '<tr><td colspan="5" class="muted">Nothing yet.</td></tr>';
  foreach($vid as $r){
    echo '<tr><td>'.esc_html($r['t']).'<br><span class="muted">'.esc_html($r['g']).'</span></td><td>'.($r['m']?(int)$r['m'].' min':'').'</td><td>'.$r['started'].'</td><td>'.($r['avg']===null?'':'<span class="bar" style="width:'.(int)($r['avg']*0.8).'px"></span>'.$r['avg'].'%').'</td><td>'.($r['hearts']?'&#9829; '.$r['hearts']:'').'</td></tr>';
  }
  echo '</table></div>';

  $last=mmtsfb_last_active();$quiet=array();$cut=time()-14*86400;
  foreach($last as $uid=>$ts)if($ts<$cut){$u=get_userdata($uid);if($u)$quiet[]=array('n'=>$u->display_name,'e'=>$u->user_email,'t'=>$ts);}
  usort($quiet,function($a,$b){return $a['t']<=>$b['t'];});
  echo '<div class="box"><h2>Quiet members <span class="muted">(not in for 14 days or more)</span></h2>';
  if(!$quiet)echo '<p class="muted">Everyone who has opened The Thinking Space has been in within the last 14 days.</p>';
  else{echo '<table><tr><th>Member</th><th>Email</th><th>Last in</th></tr>';foreach($quiet as $q)echo '<tr><td>'.esc_html($q['n']).'</td><td>'.esc_html($q['e']).'</td><td>'.esc_html(wp_date('M j',$q['t'])).'</td></tr>';echo '</table>';}
  echo '</div>';

  echo '<div class="box"><h2>Settings</h2>';
  mmtsfb_form_open('settings');
  echo '<p><label><strong>Swipe statements</strong>, one per line, in the order members see them. Members never see one twice, and the card stops once they have answered them all.<br><textarea name="statements">'.esc_textarea(implode("\n",mmtsfb_statements())).'</textarea></label></p>';
  echo '<p><label><input type="checkbox" name="weekly" value="1" '.checked(!empty($st['weekly']),true,false).'> Send me the Monday email</label> to <input type="email" name="email" class="regular-text" value="'.esc_attr($st['email']).'"></p>';
  echo '<button class="button button-primary">Save settings</button></form></div>';

  echo '<div class="box"><h2>Try it yourself</h2><p>Clear my answers starts you over from the welcome card. Show me the next card now skips the once-a-day wait for you only.</p>';
  mmtsfb_form_open('resetme');echo '<button class="button">Clear my answers</button></form> ';
  mmtsfb_form_open('nextcard');echo '<button class="button">Show me the next card now</button></form></div>';
  echo '</div>';
}

/* ---------- Monday email ---------- */

add_action('init',function(){
  if(!wp_next_scheduled('mmtsfb_weekly')){
    $tz=wp_timezone();
    $d=new DateTime('next monday 07:00',$tz);
    wp_schedule_event($d->getTimestamp(),'weekly','mmtsfb_weekly');
  }
});

add_action('mmtsfb_weekly','mmtsfb_send_weekly');
function mmtsfb_send_weekly(){
  $st=mmtsfb_settings();
  if(empty($st['weekly'])||!is_email($st['email']))return;
  $lines=array();
  $ss=mmtsfb_swipe_stats(time()-7*86400);$sw=array();
  foreach($ss as $r){$n=$r['y']+$r['n'];if($n)$sw[]=round($r['y']*100/$n).'% said yes to "'.$r['t'].'" ('.$n.' answered)';}
  $lines[]='Swipe card last week: '.($sw?implode('; ',$sw):'no answers this week').'.';
  $vs=mmtsfb_vote_stats();
  if($vs&&!empty($vs['v']['open'])){$t=array();foreach($vs['v']['opts'] as $i=>$o)$t[]=$o.' '.$vs['tally'][$i];$t[]='Something else '.count($vs['other']);$lines[]='The vote so far: '.implode(', ',$t).'.';}
  else $lines[]='No vote is open right now.';
  $vid=array_values(array_filter(mmtsfb_video_stats(),function($r){return $r['started']>=2;}));
  if($vid){
    usort($vid,function($a,$b){return $b['avg']<=>$a['avg'];});
    $hi=$vid[0];$lo=$vid[count($vid)-1];
    $lines[]='Finished most: '.$hi['t'].' ('.$hi['avg'].'%). Finished least: '.$lo['t'].' ('.$lo['avg'].'%).';
  }else $lines[]='Not enough video views yet to compare finish rates.';
  $body="Here's what your Thinking Space members told you this week.\n\n".implode("\n\n",$lines)."\n\nEverything is on Member pulse: ".admin_url('admin.php?page=mmtsfb_pulse');
  wp_mail($st['email'],'Thinking Space: this week\'s member pulse',$body);
}
