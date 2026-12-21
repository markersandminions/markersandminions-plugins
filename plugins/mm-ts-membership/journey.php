<?php
if(!defined('ABSPATH'))exit;
/* ===== Welcome journey: timed in-app messages and emails, plus Kit tagging ===== */
function mmtsm_kit($method,$path,$body=null){
  $k=get_option('mmtsm_kit_key');if(!$k)return new WP_Error('nokey','Add your Kit API key in Settings first.');
  $args=array('method'=>$method,'timeout'=>20,'headers'=>array('X-Kit-Api-Key'=>$k,'Content-Type'=>'application/json','Accept'=>'application/json'));
  if($body!==null)$args['body']=wp_json_encode($body);
  /* 0.25.0: when Kit says too many requests, wait and try again (twice at most). The HTTP status rides along on errors so callers can tell "not found" apart. */
  for($try=0;;$try++){
    $r=wp_remote_request('https://api.kit.com/v4/'.$path,$args);
    if(is_wp_error($r))return $r;
    $c=wp_remote_retrieve_response_code($r);
    if($c!==429||$try>=2)break;
    sleep(min(20,max(2,(int)wp_remote_retrieve_header($r,'retry-after')?:5)));
  }
  $j=json_decode(wp_remote_retrieve_body($r),true);
  if($c<200||$c>=300)return new WP_Error('kit','Kit said '.$c.': '.wp_strip_all_tags(substr(wp_remote_retrieve_body($r),0,300)),array('status'=>$c));
  return is_array($j)?$j:array();
}
function mmtsm_journey_default(){
  $d=array(
    array(1,'Welcome, {name}! Start here','I’m so glad you’re here, {name}. Take a look around Learn, Plan and Account first, then say hello in Ask Toluca so I know you made it in. That’s all you need to do today.'),
    array(3,'Your Thinking Workbook is ready','Grab The Thinking Workbook when you have a minute. It’s the same one for every workshop, so you only download it once, and you’ll use it to plan with your own grade in mind.'),
    array(5,'Pick your first workshop','Not sure where to start? Choose the workshop that matches what you’re planning this week and watch it whenever it fits your day. Everything is on demand, so there’s no schedule to keep up with.'),
    array(8,'Try one strategy with your own questions','Open Strategies, pick one and type in your own questions or text. It walks you through getting ready and running it, step by step.'),
    array(12,'Plan with a teaching buddy','If you teach with a team, you can set up a private space and plan together. Only the members you add can see it.'),
    array(14,'How’s it going so far?','You’re two weeks in, {name}! Just reply and tell me what’s been most useful and what’s still confusing. I read every reply.'),
  );
  $o=array();foreach($d as $i=>$r)$o[]=array('id'=>$i+1,'day'=>$r[0],'t'=>$r[1],'m'=>$r[2],'bell'=>1,'email'=>0);
  return $o;
}
function mmtsm_journey(){$j=get_option('mmtsm_journey',null);return is_array($j)?$j:mmtsm_journey_default();}
function mmtsm_first_name($uid){$u=get_userdata($uid);if(!$u)return 'there';$f=trim($u->first_name);if($f==='')$f=trim(strtok($u->display_name,' '));return $f!==''?$f:'there';}
function mmtsm_ny_now(){return new DateTime('now',new DateTimeZone('America/New_York'));}
function mmtsm_email_window(){
  $n=mmtsm_ny_now();$h=(int)get_option('mmtsm_j_hour',19);$dow=(int)$n->format('w');
  if(get_option('mmtsm_j_skip','1')==='1'&&($dow===5||$dow===6))return false;
  return (int)$n->format('G')>=$h;
}
function mmtsm_journey_user($uid,$allowEmail){
  $joined=(int)get_user_meta($uid,'mmtsm_joined',true);if(!$joined)return;
  /* 0.17.0: nothing more is sent once someone is no longer a member */
  $mm_u=get_userdata($uid);if(!$mm_u)return;
  if(!(mmtsm_active_email($mm_u->user_email)||mmtsm_join_plan($uid)!==''||user_can($uid,'manage_options')))return;
  $sent=get_user_meta($uid,'mmtsm_jsent',true);if(!is_array($sent))$sent=array();
  $day=(int)floor((time()-$joined)/86400)+1;$u=get_userdata($uid);if(!$u)return;$nm=mmtsm_first_name($uid);$ch=false;
  foreach(mmtsm_journey() as $st){
    $id=(int)$st['id'];if($day<(int)$st['day'])continue;
    $key=$id;$did=isset($sent[$key])?$sent[$key]:array();if(!is_array($did))$did=array();
    $t=str_replace('{name}',$nm,$st['t']);$m=str_replace('{name}',$nm,$st['m']);
    if(!empty($st['bell'])&&empty($did['b'])){mmtsm_notice($uid,'lobby',0,$t.': '.$m);$did['b']=1;$ch=true;}
    if(!empty($st['email'])&&empty($did['e'])&&$allowEmail&&!get_user_meta($uid,'mmtsm_jstop',true)){
      $to=get_option('mmtsm_ask_to',get_option('admin_email'));
      $body=$m."\n\nToluca\n\nYou are getting this because you joined The Thinking Space: ".home_url('/thinking-space/')."\nTo stop these welcome emails, open this link: ".mmtsm_jstop_url($uid);
      wp_mail($u->user_email,$t,$body,is_email($to)?array('Reply-To: '.$to):array());$did['e']=1;$ch=true;
    }
    if($did)$sent[$key]=$did;
  }
  if($ch)update_user_meta($uid,'mmtsm_jsent',$sent);
}
function mmtsm_journey_touch($uid){
  if(!get_user_meta($uid,'mmtsm_joined',true)){
    update_user_meta($uid,'mmtsm_joined',time());
    $tag=(int)get_option('mmtsm_kit_jointag',0);$u=get_userdata($uid);
    if($tag&&get_option('mmtsm_kit_key')&&$u&&!get_user_meta($uid,'mmtsm_kit_tagged',true)){
      $r=mmtsm_kit('POST','subscribers',array('email_address'=>$u->user_email,'first_name'=>mmtsm_first_name($uid)));
      if(!is_wp_error($r)){$r2=mmtsm_kit('POST','tags/'.$tag.'/subscribers',array('email_address'=>$u->user_email));if(!is_wp_error($r2))update_user_meta($uid,'mmtsm_kit_tagged',1);}
    }
  }
  mmtsm_journey_user($uid,false);
}
add_action('init',function(){if(!wp_next_scheduled('mmtsm_journey_cron'))wp_schedule_event(time()+300,'hourly','mmtsm_journey_cron');});
add_action('mmtsm_journey_cron',function(){
  $allow=mmtsm_email_window();
  foreach(get_users(array('meta_key'=>'mmtsm_joined','fields'=>'ID','number'=>2000)) as $uid)mmtsm_journey_user((int)$uid,$allow);
});

/* 0.17.0: one click stop link for the welcome emails */
function mmtsm_jstop_key($uid){return substr(wp_hash('mmtsm_jstop|'.(int)$uid),0,20);}
function mmtsm_jstop_url($uid){return add_query_arg(array('mmtsm_jstop'=>(int)$uid,'k'=>mmtsm_jstop_key($uid)),home_url('/'));}
add_action('init',function(){
  if(!isset($_GET['mmtsm_jstop'],$_GET['k']))return;
  $uid=absint($_GET['mmtsm_jstop']);$k=sanitize_text_field(wp_unslash($_GET['k']));
  if($uid&&hash_equals(mmtsm_jstop_key($uid),$k)){update_user_meta($uid,'mmtsm_jstop',1);wp_die('You will not get any more welcome emails from The Thinking Space. Your membership has not changed.','Welcome emails stopped',array('response'=>200));}
});
