<?php
/**
 * Plugin Name: The Thinking Space Membership
 * Description: The Thinking Space members area at /thinking-space/. Hidden from everyone but admins and test members until "Go live" is ticked under Thinking Space > Settings. Videos come from Bunny Stream and are matched to lessons under Thinking Space > Videos.
 * Version: 0.28.4
 * Author: Markers and Minions
 */
if(!defined('ABSPATH'))exit;
define('MMTSM_DIR',plugin_dir_path(__FILE__));
define('MMTSM_VER','0.28.4');
if(file_exists(MMTSM_DIR.'feedback/feedback.php'))require_once MMTSM_DIR.'feedback/feedback.php'; // Member feedback, added Dec 10 2026

/* ---------- basics ---------- */
/* The built-in list of videos (workshops, course, Video Library, planning clips). Kept as a .php file so it cannot be downloaded. */
function mmtsm_catalog_default(){static $c=null;if($c===null){$s=(string)file_get_contents(MMTSM_DIR.'catalog.php');$q=strpos($s,'?>');if(strpos($s,'<?php')===0&&$q!==false)$s=substr($s,$q+2);$c=json_decode($s,true);}return $c;}
/* 0.18.0: the same list with your changes from Thinking Space > Content on top. Hidden items carry hide=1 and are left out wherever members see them. */
function mmtsm_catalog(){
  static $c=null;if($c!==null)return $c;
  $c=mmtsm_catalog_default();$e=get_option('mmtsm_catalog_edit',array());if(!is_array($e))$e=array();
  foreach($c['groups'] as $i=>$g){if(isset($e[$g['id']])&&is_array($e[$g['id']])&&in_array($g['id'],array('ex','qa','pl','aq'),true))$c['groups'][$i]['items']=$e[$g['id']];}
  if(isset($e['course'])&&is_array($e['course']))$c['course']=$e['course'];
  return $c;
}
function mmtsm_live(){return (bool)get_option('mmtsm_live');}
function mmtsm_testers(){return array_filter(array_map('strtolower',array_map('trim',preg_split('/[\s,;]+/',(string)get_option('mmtsm_testers','')))));}
function mmtsm_circle_emails(){
  $c=get_transient('mmtsm_circle');
  if(is_array($c))return $c;
  $tok=get_option('mmpp_circle_token');
  if(!$tok)return array();
  $emails=array();
  for($p=1;$p<=60;$p++){
    $r=wp_remote_get('https://app.circle.so/api/admin/v2/community_members?per_page=100&page='.$p,array('timeout'=>20,'headers'=>array('Authorization'=>'Bearer '.$tok,'Accept'=>'application/json')));
    if(is_wp_error($r)||wp_remote_retrieve_response_code($r)!==200)return array();
    $j=json_decode(wp_remote_retrieve_body($r),true);
    $rec=isset($j['records'])?$j['records']:array();
    foreach($rec as $m){if(!empty($m['email']))$emails[strtolower($m['email'])]=1;}
    if(count($rec)<100)break;
  }
  set_transient('mmtsm_circle',$emails,6*HOUR_IN_SECONDS);
  return $emails;
}
function mmtsm_ok(){
  if(!is_user_logged_in())return false;
  if(current_user_can('manage_options'))return true;
  $u=wp_get_current_user();$e=strtolower($u->user_email);
  if(in_array($e,mmtsm_testers(),true))return true;
  if(function_exists('mmtsm_join_plan')&&mmtsm_join_plan($u->ID))return true;
  return mmtsm_live()&&isset(mmtsm_circle_emails()[$e]);
}
function mmtsm_pname($uid){
  $u=get_userdata($uid);if(!$u)return 'A member';
  $f=trim($u->first_name);$l=trim($u->last_name);
  if($f&&$l)return $f.' '.strtoupper(mb_substr($l,0,1)).'.';
  if($f)return $f;
  return $u->display_name?:'A member';
}

/* ---------- database ---------- */
function mmtsm_install(){
  global $wpdb;$t=$wpdb->prefix.'mmtsm_items';$cc=$wpdb->get_charset_collate();
  require_once ABSPATH.'wp-admin/includes/upgrade.php';
  dbDelta("CREATE TABLE $t (
    id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
    kind varchar(16) NOT NULL,
    ref varchar(80) NOT NULL DEFAULT '',
    uid bigint(20) unsigned NOT NULL DEFAULT 0,
    target bigint(20) unsigned NOT NULL DEFAULT 0,
    body longtext NOT NULL,
    flag tinyint(1) NOT NULL DEFAULT 0,
    created datetime NOT NULL,
    PRIMARY KEY  (id),
    KEY kind_ref (kind,ref),
    KEY target (target)
  ) $cc;");
  update_option('mmtsm_dbv',MMTSM_VER);
}
register_activation_hook(__FILE__,'mmtsm_install');
add_action('admin_init',function(){if(get_option('mmtsm_dbv')!==MMTSM_VER)mmtsm_install();});

/* ---------- Bunny ---------- */
function mmtsm_lib(){return trim(get_option('mmtsm_bunny_lib','710141'));}
function mmtsm_bunny_list($force=false){
  $key=get_option('mmtsm_bunny_key');
  if(!$key)return new WP_Error('nokey','Save your Bunny API key under Thinking Space > Settings first.');
  $c=get_transient('mmtsm_bunny');
  if(!$force&&is_array($c))return $c;
  $all=array();$tf=array();
  for($p=1;$p<=30;$p++){
    $r=wp_remote_get('https://video.bunnycdn.com/library/'.rawurlencode(mmtsm_lib()).'/videos?page='.$p.'&itemsPerPage=100&orderBy=title',array('timeout'=>30,'headers'=>array('AccessKey'=>$key,'accept'=>'application/json')));
    if(is_wp_error($r))return $r;
    $code=wp_remote_retrieve_response_code($r);
    if($code!==200)return new WP_Error('bunny','Bunny answered with error '.$code.'. Check the library ID and API key.');
    $j=json_decode(wp_remote_retrieve_body($r),true);
    $items=isset($j['items'])?$j['items']:array();
    foreach($items as $v){if(!empty($v['guid']))$tf[$v['guid']]=(string)($v['thumbnailFileName']??'');}
    foreach($items as $v)$all[]=array('guid'=>$v['guid'],'title'=>$v['title'],'len'=>(int)$v['length'],'col'=>isset($v['collectionId'])?$v['collectionId']:'','cap'=>(isset($v['captions'])&&is_array($v['captions']))?count($v['captions']):0);
    if(count($items)<100)break;
  }
  set_transient('mmtsm_bunny',$all,10*MINUTE_IN_SECONDS);
  if($tf)update_option('mmtsm_tfmap',$tf,false); /* 0.18.1: each video's thumbnail file name, for the cards */
  return $all;
}
function mmtsm_embed_url($guid){
  $host=trim(get_option('mmtsm_host','player.mediadelivery.net'))?:'player.mediadelivery.net';
  $url='https://'.$host.'/embed/'.rawurlencode(mmtsm_lib()).'/'.rawurlencode($guid);
  $tk=trim((string)get_option('mmtsm_tokkey',''));
  if($tk){$exp=time()+48*HOUR_IN_SECONDS;$url.='?token='.hash('sha256',$tk.$guid.$exp).'&expires='.$exp;}
  return $url;
}
/* 0.18.1: thumbnail links for the workshop and Video Library cards. Your Bunny library only serves images through
   signed links, so each one is signed with the CDN token key (Settings > Videos), or with the embed key if that box is empty. */
function mmtsm_thumb_url($guid){
  $host=preg_replace('/[^a-z0-9.\-]/','',strtolower((string)get_option('mmtsm_thumb_host','')));if($host==='')return '';
  $map=get_option('mmtsm_tfmap',array());$f=(is_array($map)&&!empty($map[$guid]))?$map[$guid]:'thumbnail.jpg';
  $path='/'.rawurlencode($guid).'/'.rawurlencode($f);
  $key=trim((string)get_option('mmtsm_cdnkey',''));if($key==='')$key=trim((string)get_option('mmtsm_tokkey',''));
  if($key==='')return 'https://'.$host.$path;
  $exp=time()+2*DAY_IN_SECONDS;$exp=$exp-($exp%3600)+3600; /* rounded to the hour so the browser can keep the image */
  $tok=rtrim(strtr(base64_encode(hash('sha256',$key.$path.$exp,true)),'+/','-_'),'=');
  return 'https://'.$host.$path.'?token='.$tok.'&expires='.$exp;
}
function mmtsm_norm($s){
  $s=strtolower(preg_replace('/\.(mp4|mov|m4v)$/i','',$s));
  $s=preg_replace('/[^a-z0-9]+/',' ',$s);
  $stop=array('the','a','an','of','to','and','for','in','on','my','your','lesson','module','part');
  $t=array_filter(explode(' ',$s),function($w)use($stop){return $w!==''&&!in_array($w,$stop,true);});
  return array_values(array_unique($t));
}
function mmtsm_score($hint,$mins,$v){
  $a=mmtsm_norm($hint);$b=mmtsm_norm($v['title']);
  if(!$a||!$b)return 0;
  $i=count(array_intersect($a,$b));$u=count(array_unique(array_merge($a,$b)));
  $s=$i/$u;
  if($mins>0){$d=abs($v['len']/60-$mins);if($d<=1.2)$s+=0.25;elseif($d>6)$s-=0.3;}
  return $s;
}
function mmtsm_slots(){
  $c=mmtsm_catalog();$out=array();
  foreach($c['groups'] as $g){foreach($g['items'] as $it){if(!empty($it['hide']))continue;$out[]=array('key'=>$it['k'],'group'=>$g['t'],'t'=>$it['t'],'m'=>$it['m'],'hint'=>$it['hint']??$it['t']);}}
  foreach($c['course']['mods'] as $mi=>$m){foreach($m['l'] as $l){if(!empty($l['hide']))continue;$out[]=array('key'=>$l['k'],'group'=>'Course module '.$mi.': '.$m['t'],'t'=>$l['t'],'m'=>$l['m'],'hint'=>$l['t']);}}
  foreach(mmtsm_colls() as $cl){foreach(($cl['items']??array()) as $it){if(!empty($it['hide']))continue;$out[]=array('key'=>'cl:'.$cl['id'].':'.$it['id'],'group'=>'Collection: '.$cl['name'],'t'=>$it['t'],'m'=>20,'hint'=>$it['t']);}}
  foreach(mmtsm_xws() as $i=>$x)$out[]=array('key'=>'xw:'.$i,'group'=>'Workshops','t'=>$x['t'],'m'=>(int)$x['m'],'hint'=>$x['t']);
  return $out;
}
function mmtsm_colls(){
  $c=get_option('mmtsm_colls',null);
  if(!is_array($c)){
    $its=array();$tr=array(array('Read the Text Twice','Think-Aloud Modeling'),array('Sort and Build Words','Partner Repeated Reading'),array('Retrieval Brain Dump','Mini Whiteboard Check'),array('Comparison Grid','Partner Turns'),array('Part Experts','Sentence Strip Rebuild'),array('The Bridge','Annotate the Assessment'));
    foreach($tr as $i=>$t)$its[]=array('id'=>$i+1,'t'=>'Episode '.($i+1),'sub'=>'','pts'=>'','note'=>'','url'=>'','link'=>'Listen','tr'=>implode(', ',$t),'hide'=>0);
    $c=array(array('id'=>'study','name'=>'Book study','eyebrow'=>'Sold a Story book study','intro'=>'Listen to each episode, read the key points and try a strategy from it with your own class.','note'=>'Sold a Story is a podcast from APM Reports. This study is independent and is not affiliated with or endorsed by APM Reports.','items'=>$its));
  }
  foreach($c as $i=>$cl){if(!array_key_exists('front',$cl)&&($cl['id']??'')==='teaching-strategies')$c[$i]['front']=1;}
  foreach($c as $i=>$cl){if(!array_key_exists('inlib',$cl))$c[$i]['inlib']=(($cl['id']??'')==='writing')?1:0;}
  return $c;
}
/* Exemplar lesson types: Toluca edits the list and who is in each type under Thinking Space > Exemplar lessons. */
/* 0.22.0: one shared list of video types. It filters Teaching in Action and Teaching Strategies. Toluca edits it under Content > Video types. */
function mmtsm_extypes_default(){return array('Reading Comprehension','Writing','Spelling and Grammar','Vocabulary','Phonics','Collaborative Learning','Management');}
function mmtsm_extypes_migrate(){
  if(get_option('mmtsm_types_v22'))return;
  $t=get_option('mmtsm_extypes',null);
  $fix=array('reading comprehension'=>'Reading Comprehension','spelling and grammar'=>'Spelling and Grammar');
  if(is_array($t)){
    $o=array();foreach($t as $x){$x=(string)$x;$l=strtolower($x);$x=$fix[$l]??$x;if($x!==''&&!in_array($x,$o,true))$o[]=$x;}
    foreach(array('Phonics','Collaborative Learning','Management') as $n){$has=false;foreach($o as $x)if(strtolower($x)===strtolower($n))$has=true;if(!$has)$o[]=$n;}
    update_option('mmtsm_extypes',$o);
  }
  $m=get_option('mmtsm_extype',null);
  if(is_array($m)){foreach($m as $k=>$v){$l=strtolower((string)$v);if(isset($fix[$l]))$m[$k]=$fix[$l];}if(!array_key_exists('qa:1',$m))$m['qa:1']='Phonics';update_option('mmtsm_extype',$m);}
  update_option('mmtsm_types_v22',1);
}
add_action('init','mmtsm_extypes_migrate',5);
function mmtsm_extypes(){$t=get_option('mmtsm_extypes',null);if(!is_array($t))$t=mmtsm_extypes_default();return array_values(array_filter(array_map('strval',$t),'strlen'));}
function mmtsm_ts_coll_id(){foreach(mmtsm_colls() as $cl){if(($cl['id']??'')==='teaching-strategies')return 'teaching-strategies';}foreach(mmtsm_colls() as $cl){if(!empty($cl['front'])&&empty($cl['inlib']))return $cl['id'];}return '';}
function mmtsm_ex_lessons(){
  $out=array();
  foreach(mmtsm_catalog()['groups'] as $g){if($g['id']!=='ex'&&$g['id']!=='qa')continue;foreach($g['items'] as $it){if(!empty($it['hide']))continue;$out[$it['k']]=array('t'=>$it['t'],'from'=>$g['id']==='ex'?'Teaching in Action':'Quick coaching Q+A','qa'=>$g['id']==='qa'?1:0);}}
  $ts=mmtsm_ts_coll_id();
  foreach(mmtsm_colls() as $cl){$isTs=($cl['id']??'')===$ts&&$ts!=='';if(empty($cl['inlib'])&&!$isTs)continue;foreach(($cl['items']??array()) as $it){if(!empty($it['hide']))continue;$out[$cl['id'].':'.$it['id']]=array('t'=>$it['t'],'from'=>'Teaching Strategies ('.$cl['name'].')','coll'=>$isTs?'':$cl['name']);}}
  return $out;
}
function mmtsm_extype_map(){
  $m=get_option('mmtsm_extype',null);$set=is_array($m);if(!$set)$m=array();
  $types=mmtsm_extypes();$lc=array();foreach($types as $t)$lc[strtolower($t)]=$t;
  $def=array('ex:3'=>'Vocabulary','ex:5'=>'Writing','ex:9'=>'Writing','ex:10'=>'Spelling and Grammar','qa:1'=>'Phonics');
  $out=array();
  foreach(mmtsm_ex_lessons() as $k=>$l){
    if(array_key_exists($k,$m))$v=(string)$m[$k];
    elseif(!empty($l['coll']))$v=$lc[strtolower($l['coll'])]??'';
    elseif(!empty($l['qa']))$v=$def[$k]??'';
    elseif(!$set&&strpos($k,'ex:')===0)$v=$def[$k]??'Reading Comprehension';
    elseif(isset($def[$k])&&!$set)$v=$def[$k];
    else $v='';
    if(!in_array($v,$types,true))$v=$lc[strtolower($v)]??'';
    $out[$k]=$v;
  }
  return $out;
}
function mmtsm_ov(){$o=get_option('mmtsm_wsov',array());return is_array($o)?$o:array();}
/* Each workshop can have its own Thinking Workbook (Workshops page). An empty one falls back to the workbook in Settings. */
function mmtsm_workbook_for($wkey){$ov=mmtsm_ov();$u=$ov[$wkey]['wb']??'';return $u!==''?$u:get_option('mmtsm_workbook','');}
function mmtsm_dl_link($k,$i=0){return esc_url_raw(rest_url('mmtsm/v1/dl')).'?k='.rawurlencode($k).'&i='.(int)$i.'&_wpnonce='.wp_create_nonce('wp_rest');}
/* Workshop settings for the members page. File addresses stay on the server; members get download links instead. */
function mmtsm_ov_for_members(){$out=array();foreach(mmtsm_ov() as $k=>$o){unset($o['wb']);$out[$k]=$o;}return $out;}
function mmtsm_ws_workbook_links(){$out=array();foreach(mmtsm_ov() as $k=>$o){if(!empty($o['wb']))$out[$k]=mmtsm_dl_link('wb:'.$k);}return $out;}
function mmtsm_xws(){$x=get_option('mmtsm_xws',array());return is_array($x)?$x:array();}
function mmtsm_suggest($videos,$map){
  $slots=mmtsm_slots();$used=array_flip(array_values($map));$sug=array();
  $pairs=array();
  foreach($slots as $s){
    if(isset($map[$s['key']]))continue;
    foreach($videos as $v){
      if(isset($used[$v['guid']]))continue;
      $sc=mmtsm_score($s['hint'],$s['m'],$v);
      if($sc>=0.5)$pairs[]=array($sc,$s['key'],$v['guid']);
    }
  }
  usort($pairs,function($x,$y){return $y[0]<=>$x[0];});
  foreach($pairs as $p){if(isset($sug[$p[1]])||isset($used[$p[2]]))continue;$sug[$p[1]]=$p[2];$used[$p[2]]=1;}
  return $sug;
}

/* ---------- strategies stored by the owner ---------- */
function mmtsm_strats(){$s=get_option('mmtsm_strats',array());return is_array($s)?$s:array();}

/* ---------- admin ---------- */
/* ---------- REST ---------- */
add_action('rest_api_init',function(){
  $perm=function(){return mmtsm_ok();};
  register_rest_route('mmtsm/v1','/state',array('methods'=>'POST','permission_callback'=>$perm,'callback'=>function($r){
    $s=$r->get_param('state');if(!is_array($s))return array('ok'=>false);
    $j=wp_json_encode($s);if(strlen($j)>200000)return array('ok'=>false);
    update_user_meta(get_current_user_id(),'mmtsm_state',$j);update_user_meta(get_current_user_id(),'mmtsm_seen',time());return array('ok'=>true);
  }));
  register_rest_route('mmtsm/v1','/progress',array('methods'=>'POST','permission_callback'=>$perm,'callback'=>function($r){
    $k=sanitize_text_field((string)$r->get_param('key'));if($k==='')return array('ok'=>false);
    $uid=get_current_user_id();$p=get_user_meta($uid,'mmtsm_prog',true);if(!is_array($p))$p=array();
    $s=(float)$r->get_param('s');$d=(float)$r->get_param('d');
    $old=isset($p[$k])?$p[$k]:array('max'=>0,'d'=>0);
    $p[$k]=array('s'=>round($s),'d'=>round($d),'max'=>max($old['max'],round($s)),'t'=>time());
    update_user_meta($uid,'mmtsm_prog',$p);return array('ok'=>true);
  }));
  register_rest_route('mmtsm/v1','/comment',array('methods'=>'POST','permission_callback'=>$perm,'callback'=>function($r){
    global $wpdb;$t=$wpdb->prefix.'mmtsm_items';
    $ref=sanitize_text_field((string)$r->get_param('ref'));$x=trim(wp_strip_all_tags((string)$r->get_param('x')));if($x!==''&&!mmtsm_throttle_front('cm',30,3600))return array('ok'=>false);
    if($ref===''||$x==='')return array('ok'=>false);
    $x=mb_substr($x,0,1500);$uid=get_current_user_id();
    $wpdb->insert($t,array('kind'=>'comment','ref'=>$ref,'uid'=>$uid,'target'=>0,'body'=>$x,'flag'=>0,'created'=>current_time('mysql',true)));
    $id=$wpdb->insert_id;
    if(get_option('mmtsm_notify_comments','1')!=='0'&&!current_user_can('manage_options')){
      $to=get_option('mmtsm_ask_to',get_option('admin_email'));
      if(is_email($to)&&mmtsm_throttle_front('cmail',20,3600))wp_mail($to,'New comment in The Thinking Space','From '.mmtsm_pname($uid)." wrote:\n\n".mb_substr(mmtsm_post_text($x),0,600)."\n\nReply or manage comments: ".admin_url('admin.php?page=mmtsm_comments'));
    }
    if(preg_match_all('/@([A-Z][a-z]+(?: [A-Z]\.)?)/',$x,$m)){
      $ids=array_merge($wpdb->get_col("SELECT DISTINCT uid FROM $t WHERE kind='comment' AND flag=0"),wp_list_pluck(mmtsm_state_users(),'ID'));
      foreach($m[1] as $nm){foreach($ids as $u){if((int)$u!==$uid&&mmtsm_pname((int)$u)===$nm){
        $wpdb->insert($t,array('kind'=>'notice','ref'=>$ref,'uid'=>$uid,'target'=>(int)$u,'body'=>'tagged you: '.mb_substr(mmtsm_post_text($x,' · '),0,160),'flag'=>0,'created'=>current_time('mysql',true)));
      }}}
    }
    return array('ok'=>true,'id'=>$id,'a'=>mmtsm_pname($uid));
  }));
  register_rest_route('mmtsm/v1','/read',array('methods'=>'POST','permission_callback'=>$perm,'callback'=>function(){
    global $wpdb;$t=$wpdb->prefix.'mmtsm_items';$wpdb->update($t,array('flag'=>1),array('kind'=>'notice','target'=>get_current_user_id()));return array('ok'=>true);
  }));
  register_rest_route('mmtsm/v1','/ask',array('methods'=>'POST','permission_callback'=>$perm,'callback'=>function($r){
    $u=wp_get_current_user();$to=get_option('mmtsm_ask_to',get_option('admin_email'));
    $m=sanitize_textarea_field((string)$r->get_param('m'));$ty=sanitize_text_field((string)$r->get_param('t'));
    if($m==='')return array('ok'=>false);
    if(!mmtsm_throttle_front('ask',5,3600))return array('ok'=>false);
    global $wpdb;$wpdb->insert($wpdb->prefix.'mmtsm_items',array('kind'=>'ask','ref'=>mb_substr($ty,0,78),'uid'=>$u->ID,'target'=>0,'body'=>mb_substr($m,0,3000),'flag'=>0,'created'=>current_time('mysql',true)));
    $ok=wp_mail($to,'Ask Toluca: '.$ty,"From: ".$u->display_name.' <'.$u->user_email.">\n\n".$m,array('Reply-To: '.$u->user_email));
    return array('ok'=>(bool)$ok);
  }));
});


/* ---------- shared helpers ---------- */
/* 0.17.0: workshop videos a member really played to the end, from the video progress saved on the server (not from what her browser reports). */
function mmtsm_verified_ws($uid){
  $p=get_user_meta((int)$uid,'mmtsm_prog',true);if(!is_array($p))return 0;$n=0;
  foreach($p as $k=>$v){
    if(!preg_match('/^(ws|xw|sw):/',(string)$k)||!is_array($v))continue;
    $max=(float)($v['max']??0);$d=(float)($v['d']??0);
    if($max>=1e6||($d>60&&$max>=0.9*$d))$n++;
  }
  return $n;
}
/* 0.17.0: WordPress privacy tools (Tools > Export Personal Data and Erase Personal Data) now cover The Thinking Space. */
add_filter('wp_privacy_personal_data_exporters',function($e){$e['mmtsm']=array('exporter_friendly_name'=>'The Thinking Space','callback'=>'mmtsm_privacy_export');return $e;});
add_filter('wp_privacy_personal_data_erasers',function($e){$e['mmtsm']=array('eraser_friendly_name'=>'The Thinking Space','callback'=>'mmtsm_privacy_erase');return $e;});
function mmtsm_privacy_export($email,$page=1){
  global $wpdb;$t=$wpdb->prefix.'mmtsm_items';$items=array();$u=get_user_by('email',$email);
  if($u){
    $lab=array('comment'=>'Comment','ask'=>'Question to Toluca','resp'=>'Planning Reflection');
    foreach($wpdb->get_results($wpdb->prepare("SELECT id,kind,ref,body,created FROM $t WHERE uid=%d AND kind IN ('comment','ask','resp') ORDER BY id ASC LIMIT 3000",$u->ID)) as $r){
      $items[]=array('group_id'=>'mmtsm','group_label'=>'The Thinking Space','item_id'=>'mmtsm-'.$r->id,'data'=>array(array('name'=>'Type','value'=>$lab[$r->kind]??$r->kind),array('name'=>'Date','value'=>$r->created),array('name'=>'Where','value'=>$r->ref),array('name'=>'Text','value'=>$r->body)));
    }
    $st=get_user_meta($u->ID,'mmtsm_state',true);
    if($st)$items[]=array('group_id'=>'mmtsm','group_label'=>'The Thinking Space','item_id'=>'mmtsm-state-'.$u->ID,'data'=>array(array('name'=>'Saved plans, notes and progress','value'=>$st)));
  }
  return array('data'=>$items,'done'=>true);
}
function mmtsm_privacy_erase($email,$page=1){
  global $wpdb;$t=$wpdb->prefix.'mmtsm_items';$u=get_user_by('email',$email);$n=0;
  if($u){
    $n+=(int)$wpdb->query($wpdb->prepare("DELETE FROM $t WHERE uid=%d AND kind IN ('comment','ask','resp')",$u->ID));
    $n+=(int)$wpdb->query($wpdb->prepare("DELETE FROM $t WHERE kind='notice' AND (target=%d OR uid=%d)",$u->ID,$u->ID));
    foreach(array('mmtsm_state','mmtsm_prog','mmtsm_seen','mmtsm_joined','mmtsm_jsent','mmtsm_jstop') as $k){if(delete_user_meta($u->ID,$k))$n++;}
  }
  return array('items_removed'=>$n>0,'items_retained'=>false,'messages'=>$u?array('Posts this person made inside a team space are shared with her teammates and were kept.'):array(),'done'=>true);
}
function mmtsm_throttle_front($k,$max,$secs){$t='mmtsm_f_'.$k.'_'.get_current_user_id();$n=(int)get_transient($t);if($n>=$max)return false;set_transient($t,$n+1,$secs);return true;}
function mmtsm_state_users(){static $c=null;if($c!==null)return $c;$c=get_users(array('meta_key'=>'mmtsm_state','fields'=>array('ID','user_email')));return $c;}
function mmtsm_user_state($uid){$s=get_user_meta($uid,'mmtsm_state',true);$j=$s?json_decode($s,true):array();return is_array($j)?$j:array();}
function mmtsm_uid_by_pname($n){foreach(mmtsm_state_users() as $u){if(mmtsm_pname((int)$u->ID)===$n)return (int)$u->ID;}return 0;}
function mmtsm_active_email($e){$e=strtolower($e);return isset(mmtsm_circle_emails()[$e])||in_array($e,mmtsm_testers(),true)||(function_exists('mmtsm_join_plan_email')&&mmtsm_join_plan_email($e)!=='');}
function mmtsm_stat_of($uid){
  $st=mmtsm_user_state($uid);$stat=isset($st['stat'])?$st['stat']:array();$seen=(int)get_user_meta($uid,'mmtsm_seen',true);
  return array('w'=>(int)($stat['w']??0),'h'=>(float)($stat['h']??0),'t'=>(int)($stat['t']??0),'sh'=>!isset($st['shareP'])||(bool)$st['shareP'],'la'=>$seen?human_time_diff($seen).' ago':'');
}
function mmtsm_directory(){
  $out=array();
  foreach(mmtsm_state_users() as $u){
    $st=mmtsm_user_state((int)$u->ID);if(empty($st['vis']))continue;
    if(!(mmtsm_active_email($u->user_email)||user_can((int)$u->ID,'manage_options')))continue;
    $out[]=array_merge(array('id'=>(int)$u->ID,'n'=>mmtsm_pname((int)$u->ID),'s'=>'','g'=>''),mmtsm_stat_of((int)$u->ID));
  }
  return $out;
}
function mmtsm_hand(){$h=get_option('mmtsm_hand',array());return is_array($h)?$h:array();}
function mmtsm_paths_text(){
  $t=get_option('mmtsm_paths_text','');
  if($t!=='')return $t;
  $c=mmtsm_catalog();$l="PATH: Planning strategies | Short clips from Toluca on planning a unit, in order.\n";
  foreach($c['groups'] as $g){if(strpos($g['items'][0]['k'],'pl:')===0){foreach($g['items'] as $it)$l.='WATCH: '.$it['k'].' | '.$it['t']." | 5\n";}}
  return $l;
}
/* 0.21.0: paths are short sets of videos Toluca picks from anywhere in The Thinking Space, each ending in a Try it.
   On the first load after the update, the one long 16 clip "Planning Strategies" path is split into five short planning
   paths and a Structured Writing path is added. A path she built herself is never replaced. */
function mmtsm_paths_seed(){
  $t=array();foreach(mmtsm_slots() as $s)$t[$s['key']]=$s['t'];
  $mk=function($keys,$m)use($t){$o=array();foreach($keys as $k){if(isset($t[$k]))$o[]=array('c'=>1,'key'=>$k,'t'=>$t[$k],'m'=>$m,'tip'=>'');}return $o;};
  $pl=function($a)use($mk){return $mk(array_map(function($n){return 'pl:'.$n;},$a),5);};
  $out=array(
    array('n'=>'Get to know the unit before you plan it','eb'=>'Understand','where'=>'workshops','nopd'=>1,'plan'=>'','d'=>'Short clips on reading the unit and its texts before you make a single planning decision.','tr'=>'Annotate one text from your next unit the way the clips show.','s'=>$pl(array(0,1,2,3))),
    array('n'=>'What is each text for, and where will kids get stuck?','eb'=>'Diagnose','where'=>'workshops','nopd'=>1,'plan'=>'','d'=>'Give every text in the unit a job, find where it can do double duty, and spot the places your kids may get stuck.','tr'=>'Give each text in your next unit a job and mark one spot where your kids may get stuck.','s'=>$pl(array(4,5,6,7))),
    array('n'=>'Decide where your time really goes','eb'=>'Curate','where'=>'workshops','nopd'=>1,'plan'=>'pacing','d'=>'Make the calls about what stays, what shrinks and what goes, without losing the parts you already love.','tr'=>'Run one week of your next unit through the Pacing Planner and decide what to trim first.','s'=>$pl(array(8,9,13))),
    array('n'=>'One chart that carries the whole unit','eb'=>'Design','where'=>'workshops','nopd'=>1,'plan'=>'','d'=>'Plan one chart that grows all unit long and that your kids help build.','tr'=>'Sketch the one chart your next unit will build from Day 1 to the end.','s'=>$pl(array(10,11,12))),
    array('n'=>'Look back so the next unit is easier','eb'=>'Refine','where'=>'workshops','nopd'=>1,'plan'=>'','d'=>'What to watch for while you teach, and how each unit makes the next one easier.','tr'=>'Write down one thing from this unit that you want to keep for the next one.','s'=>$pl(array(14,15))),
    array('n'=>'Structured Writing, Start to Finish','eb'=>'Writing','where'=>'strategies','nopd'=>1,'plan'=>'','d'=>'Three lessons in the order you would teach them, from brainstorming key words to building a sentence together to writing the intro and closing.','tr'=>'Take the next writing prompt in your curriculum, brainstorm the key words with your class, and build one sentence together on chart paper before kids write on their own.','s'=>$mk(array('cl:writing:2','cl:writing:1','cl:writing:3'),10))
  );
  return array_values(array_filter($out,function($p){return !empty($p['s']);}));
}
function mmtsm_path_norm($p){
  $p=is_array($p)?$p:array();
  $o=array('n'=>(string)($p['n']??''),'d'=>(string)($p['d']??''),'eb'=>(string)($p['eb']??''),'where'=>(($p['where']??'')==='strategies')?'strategies':'workshops','tr'=>(string)($p['tr']??''),'plan'=>(string)($p['plan']??''),'nopd'=>1,'s'=>array()); /* paths are short, so they never give PD hours or a certificate */
  foreach((array)($p['s']??array()) as $s){if(empty($s['c'])||empty($s['key']))continue;$o['s'][]=array('c'=>1,'key'=>(string)$s['key'],'t'=>(string)($s['t']??''),'m'=>max(1,(int)($s['m']??5)),'tip'=>'');}
  /* 0.21.0 audit: a path keeps the id it was given, so renaming it later keeps members' progress and comments */
  $id=sanitize_title((string)($p['id']??''));if($id==='')$id=sanitize_title($o['n']);
  $o['id']=substr($id,0,60);
  if(strtolower($o['eb'])==='reflect')$o['eb']='Refine'; /* the fifth framework step is Refine */
  return $o;
}
function mmtsm_paths(){
  $pj=get_option('mmtsm_paths_json',null);
  if(get_option('mmtsm_paths_v2')!=='1'){
    $old=is_array($pj)?$pj:array();
    $long=count($old)===1&&count((array)($old[0]['s']??array()))>=10&&count(array_filter((array)$old[0]['s'],function($s){return strpos((string)($s['key']??''),'pl:')!==0;}))===0;
    if(!$old||$long){$pj=mmtsm_paths_seed();update_option('mmtsm_paths_json',$pj,false);}
    update_option('mmtsm_paths_v2','1',false);
  }
  if(is_array($pj))return array_values(array_filter(array_map('mmtsm_path_norm',$pj),function($p){return $p['n']!==''&&$p['s'];}));
  return mmtsm_paths_legacy();
}
function mmtsm_paths_legacy(){
  $pj=null;
  $out=array();$cur=null;
  foreach(preg_split('/\r?\n/',mmtsm_paths_text()) as $ln){
    $ln=trim($ln);if($ln==='')continue;
    if(stripos($ln,'PATH:')===0){if($cur)$out[]=$cur;$p=array_map('trim',explode('|',substr($ln,5)));$cur=array('n'=>$p[0],'d'=>$p[1]??'','s'=>array());}
    elseif($cur&&stripos($ln,'WATCH:')===0){$p=array_map('trim',explode('|',substr($ln,6)));$cur['s'][]=array('c'=>1,'key'=>$p[0],'t'=>$p[1]??'Watch','m'=>max(1,(int)($p[2]??5)),'tip'=>'');}
    elseif($cur&&stripos($ln,'MAKE:')===0){$p=array_map('trim',explode('|',substr($ln,5)));$cur['s'][]=array('c'=>0,'t'=>$p[0],'m'=>max(1,(int)($p[1]??10)),'tip'=>$p[2]??'');}
  }
  if($cur)$out[]=$cur;
  return array_values(array_filter($out,function($p){return $p['n']!==''&&$p['s'];}));
}
/* "I tried it" posts: the members page saves them as labeled lines ("I tried it: <strategy>", "How it went: ...", "What I tried: ...", "Next time: ...").
   Older posts are one line ("I tried it: <words> Next time: <words>"). These split a post into its strategy and its labeled parts, keeping the member's words as written. */
function mmtsm_try_parts($body){
  $s=(string)$body;if(strpos($s,'I tried it:')!==0)return null;$s=ltrim(substr($s,11));
  $labels=array('How it went','What I tried','Next time');$parts=array();
  if(strpos($s,"\n")!==false){$lines=explode("\n",$s);$tag=trim(array_shift($lines));
    foreach($lines as $l){if(trim($l)==='')continue;$lab='';foreach($labels as $lb){if(strpos($l,$lb.':')===0){$lab=$lb;$l=substr($l,strlen($lb)+1);break;}}$parts[]=array($lab,trim($l));}
  }else{$k=strpos($s,' Next time: ');$tag=trim($k===false?$s:substr($s,0,$k));if($k!==false)$parts[]=array('Next time',trim(substr($s,$k+12)));}
  return array('tag'=>$tag,'parts'=>$parts);
}
function mmtsm_post_html($body){
  $p=mmtsm_try_parts($body);if(!$p)return '<p class="mpost">'.esc_html($body).'</p>';
  $h='<span class="mtag">'.esc_html($p['tag']).'</span>';
  foreach($p['parts'] as $x)$h.='<p class="mpost">'.($x[0]!==''?'<b>'.esc_html($x[0]).':</b> ':'').esc_html($x[1]).'</p>';
  return $h;
}
function mmtsm_post_text($body,$sep="\n"){
  $p=mmtsm_try_parts($body);if(!$p)return (string)$body;
  $out=array('Strategy: '.$p['tag']);foreach($p['parts'] as $x)$out[]=($x[0]!==''?$x[0].': ':'').$x[1];
  return implode($sep,$out);
}
function mmtsm_notice($uid,$ref,$from,$body){global $wpdb;$wpdb->insert($wpdb->prefix.'mmtsm_items',array('kind'=>'notice','ref'=>$ref,'uid'=>$from,'target'=>$uid,'body'=>mb_substr($body,0,400),'flag'=>0,'created'=>current_time('mysql',true)));}
/* 0.15.0: team posts are saved as members send them, so every piece of text is made safe first and number fields are forced to be numbers. */
function mmtsm_clean_deep($v,$d=0){
  if($d>10)return '';
  if(is_array($v)){$o=array();foreach($v as $k=>$x){
    $kk=is_int($k)?$k:preg_replace('/[^A-Za-z0-9_]/','',(string)$k);
    if($kk==='min'&&!is_array($x)){$o[$kk]=is_numeric($x)?$x+0:0;continue;}
    $o[$kk]=mmtsm_clean_deep($x,$d+1);
  }return $o;}
  if(is_string($v))return str_replace('<',"\u{2039}",wp_check_invalid_utf8($v));
  if(is_int($v)||is_float($v)||is_bool($v)||$v===null)return $v;
  return '';
}
/* 0.16.0: teams are matched by account, not by name.
   Every team stores the account number of each member ('uids', in the same order as 'members').
   Who can open or change a team is decided by account number only, so two members with the same
   name never share a team, and changing your name never gets you into someone else's. */
function mmtsm_team_decode($body){
  $o=json_decode((string)$body,true);if(!is_array($o))return null;
  $o['name']=isset($o['name'])?(string)$o['name']:'';
  $o['members']=array_values(array_map('strval',(isset($o['members'])&&is_array($o['members']))?$o['members']:array()));
  $o['posts']=(isset($o['posts'])&&is_array($o['posts']))?array_values($o['posts']):array();
  return $o;
}
/* Reads one saved team. A team saved before 0.16.0 has no account numbers yet, so they are worked out once from the names and saved. */
function mmtsm_team_load($row){
  global $wpdb;
  $o=mmtsm_team_decode($row->body);if(!$o)return null;
  $n=count($o['members']);
  if(!isset($o['uids'])||!is_array($o['uids'])||count($o['uids'])!==$n){
    $u=array();foreach($o['members'] as $m)$u[]=(int)mmtsm_uid_by_pname($m);
    $o['uids']=$u;
    $wpdb->update($wpdb->prefix.'mmtsm_items',array('body'=>wp_json_encode(array('name'=>$o['name'],'members'=>$o['members'],'uids'=>$o['uids'],'posts'=>$o['posts']))),array('id'=>(int)$row->id));
  }
  $o['uids']=array_values(array_map('intval',$o['uids']));
  return $o;
}
/* Members who turned on team search and still have access: account number => name. */
function mmtsm_dir_ids(){
  $out=array();
  foreach(mmtsm_state_users() as $u){
    $st=mmtsm_user_state((int)$u->ID);if(empty($st['vis']))continue;
    if(!(mmtsm_active_email($u->user_email)||user_can((int)$u->ID,'manage_options')))continue;
    $out[(int)$u->ID]=mmtsm_pname((int)$u->ID);
  }
  return $out;
}
function mmtsm_post_sig($po){if(!is_array($po))return '';unset($po['c']);return md5((string)wp_json_encode($po));}
function mmtsm_cm_sig($c){return is_array($c)?(string)($c['a']??'').'|'.(string)($c['x']??''):'';}
function mmtsm_team_save($r){
  global $wpdb;$t=$wpdb->prefix.'mmtsm_items';$uid=(int)get_current_user_id();$me=mmtsm_pname($uid);
  $id=(int)$r->get_param('id');$tm=$r->get_param('team');
  if(!$uid||!is_array($tm)||empty($tm['name'])||empty($tm['members'])||!is_array($tm['members']))return array('ok'=>false);
  $name=sanitize_text_field((string)$tm['name']);if($name==='')return array('ok'=>false);
  $names=array_values(array_map('sanitize_text_field',array_map('strval',$tm['members'])));
  $inU=(isset($tm['uids'])&&is_array($tm['uids']))?array_values(array_map('intval',$tm['uids'])):null;
  $old=null;$oldU=array();$oldM=array();
  if($id){
    $row=$wpdb->get_row($wpdb->prepare("SELECT * FROM $t WHERE id=%d AND kind='team' AND flag=0",$id));if(!$row)return array('ok'=>false);
    $old=mmtsm_team_load($row);if(!$old||!in_array($uid,$old['uids'],true))return array('ok'=>false);
    $oldU=$old['uids'];$oldM=$old['members'];
  }
  /* who is in the team, by account */
  $uids=array();$members=array();
  if($inU===null){
    /* a tab opened before this update does not send account numbers: fine as long as it is not changing who is in the team */
    if(!$id||$names!==$oldM)return array('ok'=>false);
    $uids=$oldU;$members=$oldM;
  }else{
    if(count($inU)!==count($names))return array('ok'=>false);
    $dir=mmtsm_dir_ids();
    foreach($inU as $i=>$u){
      if($u>0){
        if(in_array($u,$uids,true))continue;
        if($u!==$uid&&!in_array($u,$oldU,true)&&!isset($dir[$u]))return array('ok'=>false); /* not in team search, so she cannot be added */
        $uids[]=$u;$members[]=mmtsm_pname($u);
      }else{
        /* a member from before 0.16.0 whose account could not be matched: kept only if she was already in the team */
        $k=array_search($names[$i],$oldM,true);
        if($k===false||(int)($oldU[$k]??0)!==0)return array('ok'=>false);
        $uids[]=0;$members[]=$names[$i];
      }
    }
    /* nobody can be dropped from a team by another member's save */
    foreach($oldU as $k=>$u){if($u>0&&!in_array($u,$uids,true)){$uids[]=$u;$members[]=mmtsm_pname($u);}}
  }
  if(!in_array($uid,$uids,true))return array('ok'=>false);
  /* posts: cleaned, new ones signed with the real author, and nothing another member posted is lost */
  $posts=mmtsm_clean_deep((isset($tm['posts'])&&is_array($tm['posts']))?array_values($tm['posts']):array());
  $oldPosts=$old?mmtsm_clean_deep($old['posts']):array();
  $oldBySig=array();foreach($oldPosts as $po){$oldBySig[mmtsm_post_sig($po)]=$po;}
  $newCm=array();$seenSig=array();$out=array();
  foreach($posts as $po){
    if(!is_array($po))continue;
    if(!isset($po['c'])||!is_array($po['c']))$po['c']=array();
    $sig=mmtsm_post_sig($po);
    if(!isset($oldBySig[$sig])){$po['by']=$me;$sig=mmtsm_post_sig($po);}
    if(isset($seenSig[$sig]))continue;
    $oc=isset($oldBySig[$sig])?(array)($oldBySig[$sig]['c']??array()):array();
    $ocs=array();foreach($oc as $c)$ocs[mmtsm_cm_sig($c)]=1;
    $cs=array();$have=array();
    foreach($po['c'] as $c){
      if(!is_array($c))continue;
      if(!isset($ocs[mmtsm_cm_sig($c)])){$c['a']=$me;$newCm[]=(string)($c['x']??'');}
      $cs[]=$c;$have[mmtsm_cm_sig($c)]=1;
    }
    foreach($oc as $c){if(!isset($have[mmtsm_cm_sig($c)])){$cs[]=$c;$have[mmtsm_cm_sig($c)]=1;}}
    $po['c']=$cs;$seenSig[$sig]=1;$out[]=$po;
  }
  foreach($oldPosts as $po){$sig=mmtsm_post_sig($po);if(!isset($seenSig[$sig])){$seenSig[$sig]=1;$out[]=$po;}}
  $body=array('name'=>$name,'members'=>$members,'uids'=>$uids,'posts'=>$out);
  $j=wp_json_encode($body);if(!$j||strlen($j)>400000)return array('ok'=>false);
  if($id){$wpdb->update($t,array('body'=>$j),array('id'=>$id));}
  else{$wpdb->insert($t,array('kind'=>'team','ref'=>'','uid'=>$uid,'target'=>0,'body'=>$j,'flag'=>0,'created'=>current_time('mysql',true)));$id=(int)$wpdb->insert_id;}
  foreach($uids as $u){if($u>0&&$u!==$uid&&!in_array($u,$oldU,true))mmtsm_notice($u,'teams',$uid,'added you to the team '.$name);}
  foreach($newCm as $x){
    if(preg_match_all('/@([A-Z][a-z]+(?: [A-Z]\.)?)/',$x,$mm)){foreach(array_unique($mm[1]) as $nm){foreach($members as $k=>$mn){$u=(int)$uids[$k];if($mn===$nm&&$u>0&&$u!==$uid)mmtsm_notice($u,'teams',$uid,'tagged you in a team post: '.$x);}}}
  }
  return array('ok'=>true,'id'=>$id);
}
function mmtsm_team_comments($o){$out=array();foreach(($o['posts']??array()) as $po){foreach(($po['c']??array()) as $c){$out[]=($c['a']??'').'|'.($c['x']??'');}}return $out;}
add_action('rest_api_init',function(){
  $perm=function(){return mmtsm_ok();};
  register_rest_route('mmtsm/v1','/team',array('methods'=>'POST','permission_callback'=>$perm,'callback'=>'mmtsm_team_save'));
  register_rest_route('mmtsm/v1','/reflect',array('methods'=>'POST','permission_callback'=>$perm,'callback'=>function($r){
    global $wpdb;$t=$wpdb->prefix.'mmtsm_items';
    $d=array('u'=>(int)$r->get_param('u'),'c'=>(int)$r->get_param('c'),'s'=>sanitize_text_field((string)$r->get_param('s')),'x'=>mb_substr(sanitize_textarea_field((string)$r->get_param('x')),0,1000),'y'=>mb_substr(sanitize_textarea_field((string)$r->get_param('y')),0,1000));
    $wpdb->insert($t,array('kind'=>'resp','ref'=>(string)(int)$r->get_param('w'),'uid'=>get_current_user_id(),'target'=>0,'body'=>wp_json_encode($d),'flag'=>0,'created'=>current_time('mysql',true)));
    return array('ok'=>true);
  }));
  register_rest_route('mmtsm/v1','/dl',array('methods'=>'GET','permission_callback'=>$perm,'callback'=>function($r){
    $k=sanitize_text_field((string)$r->get_param('k'));$i=(int)$r->get_param('i');
    if($k==='workbook')$u=get_option('mmtsm_workbook','');elseif(strpos($k,'wb:')===0)$u=mmtsm_workbook_for(substr($k,3));else{$H=mmtsm_hand();$u=$H[$k][$i]['u']??'';}
    if(!$u)return new WP_Error('nofile','No file',array('status'=>404));
    $up=wp_upload_dir();
    if(strpos($u,$up['baseurl'])===0){
      $path=$up['basedir'].substr($u,strlen($up['baseurl']));$path=realpath($path);
      if($path&&strpos($path,realpath($up['basedir']))===0&&is_file($path)){
        nocache_headers();header('Content-Type: application/octet-stream');header('Content-Disposition: attachment; filename="'.basename($path).'"');header('Content-Length: '.filesize($path));readfile($path);exit;
      }
    }
    wp_redirect($u);exit;
  }));
});


/* ---------- page ---------- */
add_shortcode('thinking_space_membership',function(){
  if(!is_user_logged_in())return mmtsm_sales_output(true);
  if(!mmtsm_ok()){
    /* 0.17.0: a member whose payment failed and whose grace period ran out sees how to fix it, not the sales page */
    $mm_i=mmtsm_join_info(get_current_user_id());
    if($mm_i['hold']&&$mm_i['pay'])return '<div style="max-width:620px;margin:40px auto;padding:28px;border-radius:24px;background:#fff;box-shadow:0 6px 28px rgba(31,42,42,.07);text-align:center;font-size:18px;line-height:1.6"><h2 style="margin:0 0 10px">Your membership is paused</h2><p>Your last payment for The Thinking Space did not go through, so your access is on hold. Everything you saved is still here, and it all comes back as soon as the payment goes through.</p><p><a href="'.esc_url($mm_i['pay']).'" style="display:inline-block;background:#EC9DB1;color:#fff;font-weight:700;text-decoration:none;border-radius:999px;padding:12px 28px">Update my card</a></p><p style="font-size:15px;color:#5b6b6b">Signed in as '.esc_html(wp_get_current_user()->user_email).'</p></div>';
    return '<p style="text-align:center;padding:24px 16px 0">You are signed in as '.esc_html(wp_get_current_user()->user_email).', and this account does not have The Thinking Space yet. You can join below.</p>'.mmtsm_sales_output(false);
  }
  global $wpdb;$t=$wpdb->prefix.'mmtsm_items';$uid=get_current_user_id();
  mmtsm_journey_touch($uid);
  $u=wp_get_current_user();$nm=mmtsm_pname($uid);$full=trim($u->first_name.' '.$u->last_name);if(!$full)$full=$u->display_name;
  $map=get_option('mmtsm_vmap',array());if(!is_array($map))$map=array();
  $vid=array();$thumbs=array();foreach($map as $k=>$g){$vid[$k]=mmtsm_embed_url($g);$tu=mmtsm_thumb_url($g);if($tu)$thumbs[$k]=$tu;}
  /* 0.15.0: monthly members do not receive the annual-only course video links at all */
  $mm_jp=mmtsm_join_plan($uid);$mm_mon=array_filter(array_map('strtolower',array_map('trim',preg_split('/[\s,;]+/',(string)get_option('mmtsm_monthly','')))));
  $mm_annual=current_user_can('manage_options')||$mm_jp==='annual'||($mm_jp!=='monthly'&&!in_array(strtolower($u->user_email),$mm_mon,true));
  if(!$mm_annual){foreach(array_keys($vid) as $k){if(strpos((string)$k,'c:')===0)unset($vid[$k]);}}
  $com=array();$people=array();
  foreach(array_reverse((array)$wpdb->get_results("SELECT id,ref,uid,body FROM $t WHERE kind='comment' AND flag=0 ORDER BY id DESC LIMIT 1500")) as $c){
    $n=mmtsm_pname((int)$c->uid);$com[$c->ref][]=array('id'=>(int)$c->id,'a'=>$n,'x'=>$c->body);$people[$n]=1;
  }
  $notes=array();foreach($wpdb->get_results($wpdb->prepare("SELECT id,ref,uid,body,flag,created FROM $t WHERE kind='notice' AND target=%d ORDER BY id DESC LIMIT 40",$uid)) as $n){
    $notes[]=array('by'=>($n->ref==='lobby'?'Toluca':mmtsm_pname((int)$n->uid)),'x'=>$n->body,'w'=>$n->ref,'r'=>(bool)$n->flag,'when'=>human_time_diff(strtotime($n->created.' UTC'),time()).' ago');
  }
  $st=get_user_meta($uid,'mmtsm_state',true);$st=$st?json_decode($st,true):new stdClass();
  $prog=get_user_meta($uid,'mmtsm_prog',true);if(!is_array($prog))$prog=new stdClass();
  $data=array('name'=>$full,'pname'=>$nm,'uid'=>(int)$uid,'admin'=>current_user_can('manage_options'),'rest'=>esc_url_raw(rest_url('mmtsm/v1/')),'nonce'=>wp_create_nonce('wp_rest'),
    'catalog'=>mmtsm_catalog(),'videos'=>$vid,'comments'=>$com,'people'=>array_keys($people),'notices'=>$notes,'state'=>$st,'prog'=>$prog,'strats'=>mmtsm_strats(),'prow'=>mmtsm_prow(),
    'adminUrl'=>current_user_can('manage_options')?admin_url('admin.php?page=mmtsm_home'):'',
    'logout'=>str_replace('&amp;','&',wp_logout_url(mmtsm_member_url_safe())),'ajax'=>esc_url_raw(admin_url('admin-ajax.php')),'thumb'=>(string)get_option('mmtsm_thumb_host',''));
  $mm_ji=mmtsm_join_info($uid);$data['joined']=(int)get_user_meta($uid,'mmtsm_joined',true);$data['grace']=$mm_ji['grace']?array('until'=>wp_date('F j',$mm_ji['until']),'pay'=>esc_url_raw($mm_ji['pay'])):null;
  $myTeams=array();
  foreach($wpdb->get_results("SELECT id,body FROM $t WHERE kind='team' AND flag=0") as $tr){$o=mmtsm_team_load($tr);if($o&&in_array((int)$uid,$o['uids'],true)){foreach($o['uids'] as $ti=>$tu){if($tu>0)$o['members'][$ti]=mmtsm_pname($tu);}$o['id']=(int)$tr->id;$myTeams[]=$o;}}
  $stats=array();foreach($myTeams as $o){foreach($o['members'] as $ti=>$m){$mu=(int)($o['uids'][$ti]??0);if(!isset($stats[$m])&&$mu>0)$stats[$m]=mmtsm_stat_of($mu);}}
  $tried=array();foreach(mmtsm_state_users() as $su){$ss=mmtsm_user_state((int)$su->ID);foreach(($ss['tried']??array()) as $tt){if(count($tried)<400)$tried[]=array('s'=>(string)($tt['s']??''),'o'=>(string)($tt['o']??''),'x'=>(string)($tt['x']??''),'me'=>((int)$su->ID===$uid));}}
  $owner=null;
  if(current_user_can('manage_options')){
    $resp=array();foreach($wpdb->get_results("SELECT ref,uid,body FROM $t WHERE kind='resp' AND flag=0 ORDER BY id DESC LIMIT 500") as $rr){$b=json_decode($rr->body,true);if(is_array($b)){$b['w']=(int)$rr->ref;$b['me']=((int)$rr->uid===$uid);$resp[]=$b;}}
    $owner=array('resp'=>$resp);
  }
  $hand=array();foreach(mmtsm_hand() as $hk=>$rows){foreach($rows as $hi=>$row){$hand[$hk][]=array('n'=>$row['n'],'ty'=>strtoupper(pathinfo(parse_url($row['u'],PHP_URL_PATH)?:'',PATHINFO_EXTENSION))?:'File','u'=>esc_url_raw(rest_url('mmtsm/v1/dl')).'?k='.rawurlencode($hk).'&i='.$hi.'&_wpnonce='.wp_create_nonce('wp_rest'));}}
  $wb=get_option('mmtsm_workbook','')?esc_url_raw(rest_url('mmtsm/v1/dl')).'?k=workbook&i=0&_wpnonce='.wp_create_nonce('wp_rest'):'';
  $jp=mmtsm_join_plan($u->ID);$data['plan']=$jp==='annual'?'annual':(($jp==='monthly'||in_array(strtolower($u->user_email),array_filter(array_map('strtolower',array_map('trim',preg_split('/[\s,;]+/',(string)get_option('mmtsm_monthly',''))))),true))?'monthly':'annual');$data['links']=array('partners'=>get_option('mmtsm_url_partners',''),'billing'=>esc_url_raw((string)$mm_ji['view']),'pacing'=>function_exists('mmpp_url')?esc_url_raw(mmpp_url()):'');$data['xws']=mmtsm_xws();$data['colls']=mmtsm_colls();$data['extypes']=mmtsm_extypes();$data['extype']=mmtsm_extype_map();$data['journey']=current_user_can('manage_options')?mmtsm_journey():array();$data['wsov']=mmtsm_ov_for_members();$data['wbs']=mmtsm_ws_workbook_links();$data['order']=function_exists('mmtsm_order')?mmtsm_order():array();$jp=mmtsm_join_plan($u->ID);$data['plan']=$jp==='annual'?'annual':(($jp==='monthly'||in_array(strtolower($u->user_email),array_filter(array_map('strtolower',array_map('trim',preg_split('/[\s,;]+/',(string)get_option('mmtsm_monthly',''))))),true))?'monthly':'annual');$data['links']=array('partners'=>get_option('mmtsm_url_partners',''),'billing'=>esc_url_raw((string)$mm_ji['view']),'pacing'=>function_exists('mmpp_url')?esc_url_raw(mmpp_url()):'');$data['teams']=$myTeams;$data['directory']=mmtsm_directory();$data['stats']=$stats;$data['triedAll']=$tried;$data['owner']=$owner;$data['credit']=class_exists('MM_TS_Credits')&&method_exists('MM_TS_Credits','for_user')?MM_TS_Credits::for_user($u->ID):null;$data['hand']=$hand;$data['workbook']=$wb;$data['paths']=mmtsm_paths();$data['thumbs']=$thumbs;$data['content']=mmtsm_content_for_app();$data['legacy']=mmtsm_legacy_keys();
  $pid=get_the_ID();
  $mm_base=plugins_url('',__FILE__);$mm_v=MMTSM_VER.'.'.(int)@filemtime(MMTSM_DIR.'app.js');
  /* 0.17.0: the app's code loads as normal files the browser can keep, instead of being pasted into every page.
     The store's promo bar, newsletter band and footer links are hidden inside the members area. */
  $o='<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Caveat:wght@700&display=swap">'.'<link rel="stylesheet" href="'.esc_url($mm_base.'/app.css?ver='.$mm_v).'"><style>html:has(.tsm) .mmh-bar,html:has(.tsm) #mmf .mmf-news,html:has(.tsm) #mmf .mmf-in{display:none!important}html:has(.tsm){overflow-x:clip}.tsm{width:100vw;margin-left:calc(50% - 50vw);position:relative}.page-id-'.$pid.' .entry-title,.page-id-'.$pid.' .page-header,.page-id-'.$pid.' h1.elementor-heading-title{display:none}</style>';
  $o.='<script>window.MMTSM='.wp_json_encode($data).';</script>';
  $o.='<script src="https://assets.mediadelivery.net/playerjs/player-0.1.0.min.js"></script>';
  $o.='<div class="tsm"><div class="wrap" id="app"></div><div id="toast" role="status" aria-live="polite"></div></div>';
  $o.='<div id="lg-src" hidden>'.MMTSM_Lounge::render().'</div>';
  $o.='<script src="'.esc_url($mm_base.'/app.js?ver='.$mm_v).'"></script>';
  return $o;
});
require_once MMTSM_DIR.'content.php';
require_once MMTSM_DIR.'journey.php';
require_once MMTSM_DIR.'join.php';
require_once MMTSM_DIR.'includes/strategy-cards.php'; /* 0.27.0: printable strategy cards and the Home Printables row */
require_once MMTSM_DIR.'includes/kit-members.php'; /* 0.25.0: Kit Member and Canceled Member tags follow site memberships */
require_once MMTSM_DIR.'waitlist.php';
require_once MMTSM_DIR.'sales-elementor.php';
/* 0.23.0: the Lounge, a members-only board (posts, replies, photos) */
require_once MMTSM_DIR.'includes/lounge.php';
MMTSM_Lounge::$can_access=function($uid){return (int)$uid===get_current_user_id()&&mmtsm_ok();};
MMTSM_Lounge::$base_url=function(){return mmtsm_member_url_safe();};
MMTSM_Lounge::init();
require_once MMTSM_DIR.'order.php'; /* 0.15.0: was only loaded in the dashboard, so the saved order never reached members */
if(is_admin()){require_once MMTSM_DIR.'admin.php';require_once MMTSM_DIR.'content-admin.php';require_once MMTSM_DIR.'includes/member-profiles.php';}
add_action('wp_head',function(){
  if(is_page('thinking-space')&&is_user_logged_in())echo '<meta name="robots" content="noindex,nofollow">';
});
