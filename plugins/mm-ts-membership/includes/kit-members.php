<?php
defined('ABSPATH')||exit;
/* =====================================================================
   0.25.0: Kit member tags

   The Kit tag "The Thinking Space: Member" stays on exactly the people who have an active
   Thinking Space membership on this site. That tag is what keeps members out of the
   doors-open emails. When a membership ends, Member comes off and
   "The Thinking Space: Canceled Member" goes on. Someone who rejoins gets Member back
   and loses Canceled Member.

   Active means a subscription to a join product (Thinking Space > Go live) that is
   Active or Pending cancel, or On hold inside the 7-day grace period for a failed card.
   Admin "view as" previews never count.

   When it runs:
   - right after a Thinking Space subscription changes status (in the background, so checkout is not slowed)
   - twice a day, which catches grace periods that run out (nothing else happens on the site when they do)
   - from the "Sync Kit tags now" button on Thinking Space > Go live

   People with no Thinking Space subscription on this site are never touched: Toluca's own accounts,
   and Circle members whose billing has not moved over yet. Nothing here depends on the old Circle tags.
   Kit subscribers who unsubscribed, bounced or complained are left exactly as they are.
   ===================================================================== */

function mmtsm_kit_member_tag(){return (int)get_option('mmtsm_kit_sitetag',21790368);}  /* The Thinking Space: Member */
function mmtsm_kit_cancel_tag(){return (int)get_option('mmtsm_kit_canceltag',21790383);} /* The Thinking Space: Canceled Member */
function mmtsm_kit_members_on(){return mmtsm_kit_member_tag()&&mmtsm_kit_cancel_tag()&&get_option('mmtsm_kit_key');}

/* A real Thinking Space subscription: one of the join products, and not an admin preview made by the View as plugin */
function mmtsm_kit_sub_counts($s){
  return $s&&mmtsm_join_has_product($s)&&!$s->get_meta('_mm_viewas_preview');
}

/* 'member', 'canceled', or '' for someone who never had a Thinking Space subscription that started */
function mmtsm_kit_member_state($uid){
  if(!$uid||!function_exists('wcs_get_users_subscriptions'))return '';
  $had=false;
  foreach(wcs_get_users_subscriptions((int)$uid) as $s){
    if(!mmtsm_kit_sub_counts($s))continue;
    if($s->has_status(array('active','pending-cancel'))||mmtsm_sub_in_grace($s))return 'member';
    if($s->has_status(array('on-hold','cancelled','expired')))$had=true; /* pending checkouts and drafts never started */
  }
  return $had?'canceled':'';
}

/* The account email plus any different billing email on their Thinking Space subscriptions */
function mmtsm_kit_member_emails($uid){
  $out=array();$u=get_userdata((int)$uid);
  if($u&&is_email($u->user_email))$out[strtolower($u->user_email)]=1;
  if(function_exists('wcs_get_users_subscriptions')){
    foreach(wcs_get_users_subscriptions((int)$uid) as $s){
      if(!mmtsm_kit_sub_counts($s))continue;
      $e=strtolower((string)$s->get_billing_email());if(is_email($e))$out[$e]=1;
    }
  }
  return array_keys($out);
}

/* ---------- Kit calls ---------- */
function mmtsm_kit_status($err){$d=is_wp_error($err)?$err->get_error_data():null;return is_array($d)?(int)($d['status']??0):0;}
function mmtsm_kit_find($email){
  $r=mmtsm_kit('GET','subscribers?status=all&email_address='.rawurlencode($email));
  if(is_wp_error($r))return $r;
  return $r['subscribers'][0]??null;
}
/* Tags an email. Creates the subscriber first when $create is true and Kit has never seen them.
   Returns 'tagged', 'missing' (not in Kit and not created), 'left' (unsubscribed, bounced or complained, so not touched) or a WP_Error. */
function mmtsm_kit_tag_email($tag,$email,$first,$create){
  $s=mmtsm_kit_find($email);
  if(is_wp_error($s))return $s;
  if(!$s){
    if(!$create)return 'missing';
    $r=mmtsm_kit('POST','subscribers',array('email_address'=>$email,'first_name'=>$first));
    if(is_wp_error($r))return $r;
    $s=$r['subscriber']??null;
    if(empty($s['id']))return new WP_Error('kit','Kit made the subscriber but did not say its ID.');
  }
  if(($s['state']??'active')!=='active')return 'left';
  $r=mmtsm_kit('POST','tags/'.(int)$tag.'/subscribers/'.(int)$s['id'],new stdClass());
  return is_wp_error($r)?$r:'tagged';
}
/* Removes a tag by email. Kit answers 404 when the person is not in Kit or does not have the tag, which is fine here. */
function mmtsm_kit_untag_email($tag,$email){
  $r=mmtsm_kit('DELETE','tags/'.(int)$tag.'/subscribers?email_address='.rawurlencode($email));
  if(is_wp_error($r)&&mmtsm_kit_status($r)!==404)return $r;
  return 'removed';
}

/* ---------- one member ---------- */
/* Puts one person's Kit tags in step with their membership. Skips the Kit calls when nothing changed since the last
   time, unless $force. Returns 'member', 'canceled', 'same', 'none', 'off' or 'error'. */
function mmtsm_kit_member_sync($uid,$force=false){
  $uid=(int)$uid;
  if(!mmtsm_kit_members_on())return 'off';
  $state=mmtsm_kit_member_state($uid);
  if($state==='')return 'none';
  if(!$force&&get_user_meta($uid,'mmtsm_kit_state',true)===$state)return 'same';
  $m=mmtsm_kit_member_tag();$c=mmtsm_kit_cancel_tag();
  $first=function_exists('mmtsm_first_name')?mmtsm_first_name($uid):'';if($first==='there')$first=''; /* mmtsm_first_name falls back to "there" for greetings */
  $err='';
  foreach(mmtsm_kit_member_emails($uid) as $e){
    if($state==='member'){
      $r=mmtsm_kit_tag_email($m,$e,$first,true);
      if(!is_wp_error($r))$r=mmtsm_kit_untag_email($c,$e);
    }else{
      $r=mmtsm_kit_untag_email($m,$e);
      if(!is_wp_error($r))$r=mmtsm_kit_tag_email($c,$e,$first,false);
    }
    if(is_wp_error($r))$err=$e.': '.$r->get_error_message();
  }
  if($err!==''){
    delete_user_meta($uid,'mmtsm_kit_state'); /* so the next run tries again */
    update_user_meta($uid,'mmtsm_kit_error',$err);
    return 'error';
  }
  update_user_meta($uid,'mmtsm_kit_state',$state);
  delete_user_meta($uid,'mmtsm_kit_error');
  return $state;
}

/* ---------- when it runs ---------- */
add_action('mmtsm_kit_member_sync',function($uid,$force=false){mmtsm_kit_member_sync((int)$uid,(bool)$force);},10,2);

/* Queues one person in the background (WooCommerce's Action Scheduler), or does it right away if that is missing. */
function mmtsm_kit_member_queue($uid,$force=false,$delay=0){
  $uid=(int)$uid;if(!$uid)return;
  if(function_exists('as_schedule_single_action')){
    as_schedule_single_action(time()+(int)$delay,'mmtsm_kit_member_sync',array('uid'=>$uid,'force'=>(bool)$force),'mmtsm');
  }else{
    mmtsm_kit_member_sync($uid,$force);
  }
}

add_action('woocommerce_subscription_status_updated',function($sub){
  if(!mmtsm_kit_sub_counts($sub))return;
  mmtsm_kit_member_queue((int)$sub->get_user_id(),true);
},20);

/* Everyone who ever had a Thinking Space subscription that started */
function mmtsm_kit_member_uids(){
  $out=array();
  if(!function_exists('wcs_get_subscriptions'))return $out;
  foreach(wcs_get_subscriptions(array('subscriptions_per_page'=>-1,'subscription_status'=>array('active','pending-cancel','on-hold','cancelled','expired'))) as $s){
    if(mmtsm_kit_sub_counts($s)&&$s->get_user_id())$out[(int)$s->get_user_id()]=1;
  }
  return array_keys($out);
}

/* Twice a day: anyone whose state changed (mostly grace periods running out) and anyone whose last try failed */
add_action('init',function(){if(!wp_next_scheduled('mmtsm_kit_members_cron'))wp_schedule_event(time()+600,'twicedaily','mmtsm_kit_members_cron');});
add_action('mmtsm_kit_members_cron',function(){
  if(!mmtsm_kit_members_on())return;
  foreach(mmtsm_kit_member_uids() as $uid)mmtsm_kit_member_sync($uid,false);
  update_option('mmtsm_kit_members_ran',time(),false);
});

/* The button: every member, checked against Kit again, three seconds apart to stay under Kit's limit of 120 calls a minute */
function mmtsm_kit_members_sync_all(){
  $uids=mmtsm_kit_member_uids();$i=0;
  foreach($uids as $uid){mmtsm_kit_member_queue($uid,true,3*$i++);}
  update_option('mmtsm_kit_members_queued',array('at'=>time(),'n'=>count($uids)),false);
  return count($uids);
}

/* ---------- Thinking Space > Go live ---------- */
function mmtsm_kit_members_box(){
  if(!current_user_can('manage_options'))return;
  if((isset($_POST['mmtsm_jsave'])||isset($_POST['mmtsm_kitsync']))&&check_admin_referer('mmtsm_j')){
    update_option('mmtsm_kit_sitetag',(int)($_POST['mtag']??0));
    update_option('mmtsm_kit_canceltag',(int)($_POST['ctag']??0));
  }
  $msg='';
  if(isset($_POST['mmtsm_kitsync'])&&check_admin_referer('mmtsm_j')){
    if(!mmtsm_kit_members_on())$msg='<div class="notice notice-warning inline"><p>Add both tag IDs and your Kit API key first.</p></div>';
    else{$n=mmtsm_kit_members_sync_all();$msg='<div class="updated inline"><p>Checking '.$n.' people against Kit in the background. It takes about '.max(1,(int)ceil($n*3/60)).' minutes. Refresh this page to see the counts.</p></div>';}
  }
  $mem=0;$can=0;$errs=array();$wait=0;
  foreach(mmtsm_kit_member_uids() as $uid){
    $st=get_user_meta($uid,'mmtsm_kit_state',true);
    if($st==='member')$mem++;elseif($st==='canceled')$can++;else $wait++;
    $e=get_user_meta($uid,'mmtsm_kit_error',true);if($e)$errs[]=$e;
  }
  $ran=(int)get_option('mmtsm_kit_members_ran');
  echo '<div class="mc"><h3>Kit member tags</h3>'.$msg;
  echo '<p>Members get the Member tag, which keeps them out of doors-open emails. When a membership is canceled or ends, or a failed card is still unpaid after the 7-day grace period, the Member tag comes off and the Canceled Member tag goes on. Rejoining swaps them back. It updates right after a subscription changes and checks everyone twice a day. People with no Thinking Space subscription on this site, like your own accounts, are left alone.</p>';
  echo '<p><label>Member tag ID ("The Thinking Space: Member")<br><input type="number" name="mtag" value="'.(mmtsm_kit_member_tag()?:'').'"></label> &nbsp; <label>Canceled Member tag ID ("The Thinking Space: Canceled Member")<br><input type="number" name="ctag" value="'.(mmtsm_kit_cancel_tag()?:'').'"></label></p>';
  echo '<p><b>'.$mem.'</b> tagged as members, <b>'.$can.'</b> tagged as canceled'.($wait?', <b>'.$wait.'</b> not checked yet':'').'.'.($ran?' Last twice-a-day check: '.esc_html(wp_date('M j, g:i A',$ran,new DateTimeZone('America/New_York'))).' Eastern.':'').'</p>';
  if($errs){echo '<p style="color:#b32d2e"><b>Kit did not take these, so they will be tried again at the next check:</b></p><ul style="list-style:disc;padding-left:22px">';foreach(array_slice($errs,0,20) as $e)echo '<li>'.esc_html($e).'</li>';echo '</ul>';}
  echo '<p><button class="button" name="mmtsm_kitsync" value="1">Sync Kit tags now</button></p></div>';
}
