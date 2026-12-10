<?php
defined('ABSPATH')||exit;
/* =====================================================================
   Go live on the site: join and pay on markersandminions.com
   - access for WooCommerce subscribers (Active or Pending cancel)
   - doors switch with optional open and close dates
   - one time "Set up join products" button
   - sales page with waitlist for logged out visitors
   ===================================================================== */

/* ---------- products and access ---------- */
function mmtsm_join_ids(){
  $v=get_option('mmtsm_join_products','47104,47105,47106,47107');
  return array_values(array_unique(array_filter(array_map('intval',preg_split('/[\s,;]+/',(string)$v)))));
}
/* 0.18.0: the sales page buttons use the first monthly and the first yearly product in your join product list (Settings > Go live), not fixed product numbers. */
function mmtsm_join_pick(){
  static $r=null;if($r!==null)return $r;$r=array('month'=>47104,'year'=>47105);$got=array();
  foreach(mmtsm_join_ids() as $id){$per=(string)get_post_meta($id,'_subscription_period',true);if(($per==='month'||$per==='year')&&!isset($got[$per])&&get_post_status($id)){$got[$per]=$id;}}
  foreach($got as $k=>$v)$r[$k]=$v;return $r;
}
function mmtsm_join_has_product($order_or_sub){
  $ids=mmtsm_join_ids();
  foreach($order_or_sub->get_items() as $it){if(in_array((int)$it->get_product_id(),$ids,true))return true;}
  return false;
}
/* '' (none), 'monthly' or 'annual'. Active and Pending cancel count. On hold, cancelled and expired do not. */
/* 0.17.0: a member whose card failed keeps access for a few days while the payment is retried. */
function mmtsm_grace_days(){return max(0,(int)apply_filters('mmtsm_grace_days',7));}
function mmtsm_sub_hold_since($s){
  $t=0;try{$t=(int)$s->get_time('last_order_date_created');}catch(Throwable $e){$t=0;}
  if(!$t){try{$t=(int)$s->get_time('date_modified');}catch(Throwable $e){$t=0;}}
  return $t;
}
function mmtsm_sub_in_grace($s){
  if(!$s->has_status('on-hold'))return false;
  $t=mmtsm_sub_hold_since($s);$d=mmtsm_grace_days();
  return $t>0&&$d>0&&(time()-$t)<$d*DAY_IN_SECONDS;
}
/* Info about a member's Thinking Space subscription on this site: any => has one that is active, pending cancel or on hold;
   grace => access is only thanks to the grace period; until => when grace ends; pay => where to fix the payment; view => her subscription page. */
function mmtsm_join_info($uid){
  static $c=array();
  $uid=(int)$uid;$o=array('any'=>false,'hold'=>false,'grace'=>false,'until'=>0,'pay'=>'','view'=>'');
  if(!$uid||!function_exists('wcs_get_users_subscriptions'))return $o;
  if(isset($c[$uid]))return $c[$uid];
  $good=false;
  foreach(wcs_get_users_subscriptions($uid) as $s){
    if(!mmtsm_join_has_product($s))continue;
    if($s->has_status(array('active','pending-cancel'))){$good=true;$o['any']=true;try{$o['view']=$s->get_view_order_url();}catch(Throwable $e){}continue;}
    if($s->has_status('on-hold')){
      $o['any']=true;$o['hold']=true;
      if(!$o['view']){try{$o['view']=$s->get_view_order_url();}catch(Throwable $e){}}
      try{$ord=$s->get_last_order('all','renewal');if($ord&&is_object($ord)&&$ord->needs_payment())$o['pay']=$ord->get_checkout_payment_url();}catch(Throwable $e){}
      if(mmtsm_sub_in_grace($s)){$o['grace']=true;$o['until']=max($o['until'],mmtsm_sub_hold_since($s)+mmtsm_grace_days()*DAY_IN_SECONDS);}
    }
  }
  if($good){$o['grace']=false;$o['until']=0;$o['hold']=false;$o['pay']='';}
  if(!$o['pay'])$o['pay']=$o['view'];
  return $c[$uid]=$o;
}
function mmtsm_join_plan($uid){
  static $c=array();
  $uid=(int)$uid;if(!$uid)return '';
  if(isset($c[$uid]))return $c[$uid];
  $r='';
  if(function_exists('wcs_get_users_subscriptions')){
    foreach(wcs_get_users_subscriptions($uid) as $s){
      if(!$s->has_status(array('active','pending-cancel'))&&!mmtsm_sub_in_grace($s))continue;
      if(!mmtsm_join_has_product($s))continue;
      if($s->get_billing_period()==='year'){$c[$uid]='annual';return 'annual';}
      $r='monthly';
    }
  }
  return $c[$uid]=$r;
}
function mmtsm_join_plan_email($email){
  $u=get_user_by('email',strtolower((string)$email));
  return $u?mmtsm_join_plan($u->ID):'';
}
function mmtsm_join_member_ids(){
  $c=get_transient('mmtsm_join_members');
  if(is_array($c))return $c;
  $out=array();
  if(function_exists('wcs_get_subscriptions')){
    foreach(wcs_get_subscriptions(array('subscriptions_per_page'=>-1,'subscription_status'=>array('active','pending-cancel'))) as $s){
      if(mmtsm_join_has_product($s))$out[(int)$s->get_user_id()]=1;
    }
  }
  $out=array_keys($out);
  set_transient('mmtsm_join_members',$out,10*MINUTE_IN_SECONDS);
  return $out;
}

/* ---------- doors ---------- */
function mmtsm_doors_set($on,$why=''){
  $was=(bool)get_option('mmtsm_doors');
  update_option('mmtsm_doors',$on?1:0);
  if($was!==(bool)$on){
    $to=get_option('mmtsm_doors_to','');if(!is_email($to))$to=get_option('admin_email');
    $sub=$on?'The Thinking Space doors are open':'The Thinking Space doors are closed';
    $msg=($on?'The doors just opened.':'The doors just closed.').($why?' ('.$why.')':'')."\n\nWhile they are open, the Join buttons on the sales page go to checkout. While they are closed, the page collects the waitlist.\n\n".mmtsm_member_url_safe();
    wp_mail($to,$sub,$msg);
    if(function_exists('mmtsm_sales_purge'))mmtsm_sales_purge();
  }
}
function mmtsm_member_url_safe(){$p=get_page_by_path('thinking-space');return $p?get_permalink($p):home_url('/thinking-space/');}
function mmtsm_doors_tick($force=false){
  static $ran=false;
  if(!$force){if($ran)return;$ran=true;if(get_transient('mmtsm_doors_tick'))return;set_transient('mmtsm_doors_tick',1,300);}
  $now=time();$o=(int)get_option('mmtsm_doors_open_at');$c=(int)get_option('mmtsm_doors_close_at');$on=(bool)get_option('mmtsm_doors');
  if($o&&$now>=$o&&(!$c||$now<$c)&&!$on&&(int)get_option('mmtsm_doors_opened_for')!==$o){
    update_option('mmtsm_doors_opened_for',$o);mmtsm_doors_set(true,'open date reached');
  }
  if($c&&$now>=$c&&get_option('mmtsm_doors')&&(int)get_option('mmtsm_doors_closed_for')!==$c){
    update_option('mmtsm_doors_closed_for',$c);mmtsm_doors_set(false,'close date reached');
  }
}
function mmtsm_doors_open(){mmtsm_doors_tick();return (bool)get_option('mmtsm_doors');}
add_action('wp_loaded','mmtsm_doors_tick');
add_action('mmtsm_doors_cron',function(){mmtsm_doors_tick(true);});
add_action('init',function(){if(!wp_next_scheduled('mmtsm_doors_cron'))wp_schedule_event(time()+120,'hourly','mmtsm_doors_cron');});

/* who may buy: doors open, admins (testing), and people with a resource subscription (priority seat) */
function mmtsm_join_can_buy(){
  if(current_user_can('manage_options'))return true;
  if(mmtsm_doors_open())return true;
  /* 0.17.0: someone who already has a Thinking Space subscription (active, pending cancel or on hold after a failed card)
     can always pay for it or renew it. Closed doors only stop new people, and people whose membership fully ended. */
  if(is_user_logged_in()){$mm_i=mmtsm_join_info(get_current_user_id());if($mm_i['any'])return true;}
  if(is_user_logged_in()&&function_exists('mmmd_user_memberships')){
    $m=mmmd_user_memberships(get_current_user_id());
    if(!empty($m))return true;
  }
  return false;
}
add_filter('woocommerce_is_purchasable',function($p,$prod){
  $ids=mmtsm_join_ids();$id=(int)$prod->get_id();$par=(int)$prod->get_parent_id();
  if(in_array($id,$ids,true)||($par&&in_array($par,$ids,true))){
    if(!mmtsm_join_can_buy())return false;
    /* 0.18.2: join products can stay drafts (hidden from the shop). WooCommerce refuses drafts, so this plugin decides instead. */
    if($prod->get_status()==='trash'||$prod->get_price()==='')return false;
    return true;
  }
  return $p;
},20,2);
add_filter('woocommerce_add_to_cart_validation',function($ok,$pid){
  if(in_array((int)$pid,mmtsm_join_ids(),true)&&!mmtsm_join_can_buy()){
    wc_add_notice('The Thinking Space is closed right now. Join the waitlist on the Thinking Space page and we will email you when the doors open.','error');
    return false;
  }
  return $ok;
},20,2);

/* ---------- after someone joins ---------- */
add_filter('woocommerce_thankyou_order_received_text',function($text,$order){
  if($order&&mmtsm_join_has_product($order)){
    $u=esc_url(mmtsm_member_url_safe());
    return '<strong>You are in.</strong> Go to <a href="'.$u.'">markersandminions.com/thinking-space/</a> and sign in with the email you used at checkout.';
  }
  return $text;
},20,2);
add_action('woocommerce_email_before_order_table',function($order,$sent_to_admin){
  if($sent_to_admin||!$order||!mmtsm_join_has_product($order))return;
  echo '<p><strong>You are in.</strong> Go to <a href="'.esc_url(mmtsm_member_url_safe()).'">markersandminions.com/thinking-space/</a> and sign in with the email you used at checkout.</p>';
},10,2);
add_action('woocommerce_subscription_status_active',function($sub){
  delete_transient('mmtsm_join_members');
  $tag=(int)get_option('mmtsm_kit_sitetag',0);
  if(!$tag||!mmtsm_join_has_product($sub)||$sub->get_meta('_mmtsm_tagged'))return;
  $e=$sub->get_billing_email();if(!is_email($e))return;
  $r=mmtsm_kit('POST','subscribers',array('email_address'=>$e,'first_name'=>$sub->get_billing_first_name()));
  if(is_wp_error($r))return;
  $r2=mmtsm_kit('POST','tags/'.$tag.'/subscribers',array('email_address'=>$e));
  if(!is_wp_error($r2)){$sub->update_meta_data('_mmtsm_tagged',1);$sub->save();}
});
add_action('woocommerce_subscription_status_updated',function(){delete_transient('mmtsm_join_members');});

/* ---------- waitlist (Kit) ---------- */
function mmtsm_waitlist_ajax(){
  $ip=md5($_SERVER['REMOTE_ADDR']??'x');$k='mmtsm_wl_'.$ip;$n=(int)get_transient($k);
  if($n>=40) /* 0.17.0: was 6, which a single school building could use up in an hour */wp_send_json(array('ok'=>false,'m'=>'Too many tries. Please try again in an hour.'));
  set_transient($k,$n+1,HOUR_IN_SECONDS);
  if(!empty($_POST['website']))wp_send_json(array('ok'=>true));
  $email=sanitize_email(wp_unslash($_POST['email']??''));$first=sanitize_text_field(wp_unslash($_POST['first']??''));
  if(!is_email($email))wp_send_json(array('ok'=>false,'m'=>'Please check your email address.'));
  $tag=(int)get_option('mmtsm_kit_waitlist',0);
  if(!$tag)wp_send_json(array('ok'=>false,'notag'=>true,'m'=>'The waitlist is not open yet. Please check back soon.'));
  $r=mmtsm_kit('POST','subscribers',array('email_address'=>$email,'first_name'=>$first));
  if(!is_wp_error($r))$r=mmtsm_kit('POST','tags/'.$tag.'/subscribers',array('email_address'=>$email));
  if(is_wp_error($r))wp_send_json(array('ok'=>false,'m'=>'Something went wrong on our side. Please try again in a few minutes.'));
  $num=function_exists('mmtsm_wl_take')?mmtsm_wl_take($email,$first):0; /* 0.20.0: their place in line, kept on this site only */
  wp_send_json(array('ok'=>true,'success'=>true,'number'=>$num?:null,'m'=>'You are on the list. I will email you when doors open.'));
}
add_action('wp_ajax_nopriv_mmtsm_waitlist','mmtsm_waitlist_ajax');
add_action('wp_ajax_mmtsm_waitlist','mmtsm_waitlist_ajax');

/* The sign-in snippet (WPCode) swaps the shortcode output for its own sign-in form when logged out.
   This runs after it (priority 30) so the sales page shows, with that same sign-in form kept below it. */
function mmtsm_signin_form(){
  return function_exists('mmtsl_signin_html')?mmtsl_signin_html():wp_login_form(array('echo'=>false,'redirect'=>mmtsm_member_url_safe(),'remember'=>true));
}
add_filter('do_shortcode_tag',function($out,$tag){
  if($tag==='thinking_space_membership'&&isset($_GET['mmtsm_edit'])&&is_user_logged_in()&&current_user_can('manage_options'))return mmtsm_sales_page(false,true);
  return $out;
},40,2);
add_filter('do_shortcode_tag',function($out,$tag){
  if($tag==='thinking_space_membership'&&!is_user_logged_in())return mmtsm_sales_output(true);
  return $out;
},30,2);

/* ---------- sales page text ---------- */
function mmtsm_sales_defaults(){
  return array(
  'hero'=>array('l'=>'Top of the page','e'=>'A self-paced planning membership for ELA teachers','t'=>'Teaching gets easier when your decisions become clearer.','b'=>"Practical teaching strategies, exemplar lessons, planning workshops and AI thinking partners, all built around one framework, so you can plan with confidence and teach with intention. Everything is self-paced, so nothing is live and nothing is scheduled.\n\nWorks with any ELA curriculum and any grade level."),
  'intro'=>array('l'=>'Why it exists','e'=>'','t'=>'Every teacher makes hundreds of instructional decisions each week.','b'=>"The Thinking Space gives you a framework and a thinking partner for those decisions, so you are not just handed one more thing to collect."),
  'yes'=>array('l'=>'Who it is for','e'=>'','t'=>'You will love The Thinking Space if','b'=>"- You want to feel confident making instructional decisions, not just handed another resource.\n- You are tired of collecting more things and want a clearer way to think through the ones you already have.\n- You want a framework and a thinking partner, not a script to follow.\n- You are ready to slow down and ask better questions about your own teaching.\n- You want support that grows your judgment over time, not a quick fix for one lesson."),
  'no'=>array('l'=>'Who it is not for','e'=>'','t'=>'This might not be the right fit yet if','b'=>"- You are hoping for a resource built for one specific need and expecting it to solve the problem for you.\n- You want someone to make every decision for you rather than think alongside you.\n- You are hoping for one-time answers rather than an ongoing practice.\n- You only want to see grade-specific content."),
  'survey'=>array('l'=>'Teacher question','e'=>'I asked teachers one question','t'=>'What is making planning harder right now?','b'=>"Over 300 teachers answered, and their responses were surprisingly consistent across grade levels.\n\n- I do not have enough time to teach everything.\n- I am not sure what to prioritize.\n- Small groups feel hard to manage and differentiate for.\n- I want to adapt my curriculum without leaving out the important stuff.\n- I spend too much time piecing resources together.\n\n59% of teachers said time is their biggest planning obstacle."),
  'framework'=>array('l'=>'The Thinking Framework','e'=>'The Thinking Framework','t'=>'Five steps you can repeat for any unit','b'=>"- Understand | Read the text, notice what is there and get the big picture of the unit.\n- Diagnose | See what the lessons and the Day 5 assessment really ask, and where the gaps are.\n- Curate | Decide what to keep, shorten, combine or skip, based on the time you have.\n- Design | Choose strategies that fit your students and build the week around them.\n- Refine | Look back at what worked and adjust before the next unit."),
  'inside'=>array('l'=>'What is inside','e'=>'What is inside','t'=>'Everything lives in one place, with one login','b'=>"- Planning workshops | Watch full units get planned, step by step, with captions you can read along with. Each workshop comes with a Thinking Workbook so you can plan your own unit as you go, and a short Planning Reflection when you finish.\n- Strategies you can use Monday | Pick a strategy by what you need it to do, like engagement, language-building or checking understanding. Add your own content, get a ready-to-run plan, and save it for later.\n- Two thinking partners | A Unit Planner and an Anchor Chart Builder you can talk to when you are stuck. You decide what to keep. They can make mistakes, so you check anything important against your own materials.\n- Pacing Planner | Paste in the skills from any curriculum and fit them into the days and minutes you really have, including combo classes.\n- Exemplar lessons and quick coaching | Short videos that show a strategy in action, plus quick answers to the questions members ask most.\n- Plan together and track your hours | Share plans with teammates in a private space. Each completed workshop earns a certificate of workshop time, and a team report shows progress when you choose to share it.\n- Fitting It All In (annual members) | A full course on making a packed ELA schedule work, included with an annual membership."),
  'how'=>array('l'=>'How it works','e'=>'','t'=>'Easy to start, easy to keep going','b'=>"- Join and sign in | One login, the same one you use on this site.\n- Follow your first two weeks | A short checklist gets you to a first win quickly, so you are not wandering around wondering where to begin.\n- Plan on your own schedule | Everything is self-paced. Pick up where you left off whenever you have twenty minutes."),
  'voices'=>array('l'=>'Teacher messages','e'=>'','t'=>'For years, teachers have shared messages like these','b'=>"Long before The Thinking Space existed, teachers were sharing how this approach helped them feel more confident, more supported and better prepared for the classroom.\n\n- \"I wanted you to know that I will be ending my 34 year teaching career in less than 4 weeks! But before that happens, I wanted to let you know what an influence you had on my classroom practice! I was awarded our District Teacher of the Year and I believe it was due - in great part - to you and your amazing strategies for delivering what can be a rather complicated curriculum.\" | Barb\n- \"I want to thank you from the bottom of my heart. Because of your timeless hours, I have been able to use [my curriculum] confidently. It has saved me from staying hours at school and instead I can go home and be mommy!\" | Aimee\n- \"I felt completely overwhelmed and thought I was a bad teacher. Now I understand my program so much better. You have made my days enjoyable again.\" | Sydney\n- \"It helps me so much to hear and see the process of planning lessons.\" | Rachael H.\n- \"I love the workshop library. The 'Breaking Down Unit 1 Planning' was sooo helpful for me.\" | Hannah H.\n- \"I love the exemplar lessons/videos and am looking forward to more. I also appreciate the lesson companions that we can download.\" | Shana V.\n- \"I really like the idea of using an anchor chart to build background knowledge before students begin reading the texts.\" | Kate T.\n- \"I did it today. The students were engaged and it really helped make the concept of plot and character traits concrete.\" | Shana V."),
  'about'=>array('l'=>'Why I created it','e'=>'','t'=>'Why I created The Thinking Space','b'=>"For years, teachers have invited me into their planning process. They asked questions, shared challenges, celebrated wins, and trusted me to help them think through instructional decisions.\n\nOver time, I realized the most valuable thing I was giving teachers was not another resource. It was confidence in their own professional judgment. The Thinking Space is a home for that work: a place to slow down, ask better questions, and make instructional decisions with confidence."),
  'price'=>array('l'=>'Join section','e'=>'','t'=>'Join The Thinking Space','b'=>"Every active member gets a $10 monthly store credit toward any Markers and Minions resource."),
  'pm'=>array('l'=>'Monthly card (what it includes)','e'=>'Monthly','t'=>'','b'=>"- Workshops, strategies and thinking partners\n- Pacing Planner and teams\n- PD hour certificates\n- $10 monthly shop credit"),
  'pa'=>array('l'=>'Annual card (what it includes)','e'=>'Annual, includes the course','t'=>'','b'=>"- Everything in monthly\n- Fitting It All In course\n- $10 monthly shop credit"),
  'fine'=>array('l'=>'Fine print under the buttons','e'=>'','t'=>'','b'=>"Monthly memberships can be canceled at any time, so you are never locked into a long-term commitment. Annual memberships renew automatically each year. You can cancel at any time, and you keep full access through the end of your paid period. Unused months are not refunded."),
  'school'=>array('l'=>'Schools box','e'=>'','t'=>'Planning for a whole team or school?','b'=>"Give your teachers on-demand professional learning they can fit around their day. Members earn certificates of workshop time, and a team report shows what each person has completed once they choose to share it. Certificates are not accredited credit, so check with your district before counting hours."),
  'faq'=>array('l'=>'Questions','e'=>'','t'=>'Questions you might have','b'=>"- Is this only for teachers who use one particular curriculum? | No. The thinking process, the planning framework and the strategies apply to any ELA curriculum. You will walk away knowing how to adapt what you learn to your own students.\n- Does this only apply to certain grade levels? | No. The examples come from specific units, but the way of thinking transfers across grade levels, and the Pacing Planner and strategy plans let you work with your own grade.\n- I do not have a lot of extra time. Is this a big commitment? | How much time you spend inside The Thinking Space is up to you. Everything is self-paced and the videos are quick to watch, so you can learn what you need and apply it in your own classroom.\n- Can I cancel anytime? | Yes. Monthly memberships can be canceled at any time. If The Thinking Space is not the right fit, you will not be locked into a long-term commitment.\n- How do the AI thinking partners work? | Think of them as instructional thinking partners, not chatbots. Each one is built around the Thinking Framework, so it does not just hand you an answer. It helps you think one through based on your specific learners. They can make mistakes, so check anything important against your own materials. More partners will be added over time.\n- How does the monthly store credit work? | Every active member gets a $10 credit each month to use toward Markers and Minions resources on this website. Your code arrives by email on your join day and can be used while your membership is active.\n- I just purchased your Fitting It All In course. Can I pay the difference and join as an annual member? | Yes. If you enrolled in the course in the past year, email toluca@markersandminions.com with the email you used to register, and a coupon will be created so you only pay the difference.\n- Do I get a PD certificate? | Each full workshop gives you a certificate once you have watched it and completed the Planning Reflection. It shows your workshop time and what you worked on. It is not accredited credit, so check with your district before counting hours.\n- How often is new content added? | You will find a mix of evergreen resources and new content added throughout the year, including planning workshops, teaching strategy videos, exemplar lessons, downloadable resources, Q&A videos and new thinking partners as they are developed."),
  'close'=>array('l'=>'Closing call to action','e'=>'','t'=>'Start with your next unit.','b'=>"One login, your own pace, and a clear way to decide what matters.\n\nHave more questions? Email me directly at toluca@markersandminions.com and I am happy to answer personally."),
  'legal'=>array('l'=>'Small print at the bottom','e'=>'','t'=>'','b'=>"The Thinking Space is not affiliated with any curriculum publisher. All plans, steps and wording are written by Toluca Rivers in her own words. Certificates show workshop time and are not accredited credit."),
  );
}
function mmtsm_sales(){
  $d=mmtsm_sales_defaults();$s=get_option('mmtsm_sales',array());if(!is_array($s))$s=array();
  foreach($d as $k=>$v){if(isset($s[$k])&&is_array($s[$k])){foreach(array('e','t','b') as $f){if(isset($s[$k][$f]))$d[$k][$f]=$s[$k][$f];}}}
  return $d;
}
function mmtsm_sales_body($b,$pairs=false,$num=false){
  $o='';$list=array();
  $flush=function()use(&$o,&$list,$pairs,$num){
    if(!$list)return;
    $tag=$num?'ol':'ul';$o.='<'.$tag.' class="tss-l'.($pairs?' pr':'').($num?' nm':'').'">';
    foreach($list as $li){
      if($pairs&&strpos($li,' | ')!==false){list($h,$x)=array_map('trim',explode(' | ',$li,2));$o.='<li><b>'.esc_html($h).'</b><span>'.esc_html($x).'</span></li>';}
      else $o.='<li>'.esc_html($li).'</li>';
    }
    $o.='</'.$tag.'>';$list=array();
  };
  foreach(preg_split('/\r?\n/',trim((string)$b)) as $ln){
    $ln=trim($ln);
    if($ln===''){$flush();continue;}
    if(substr($ln,0,2)==='- ')$list[]=substr($ln,2);
    else{$flush();$o.='<p>'.esc_html($ln).'</p>';}
  }
  $flush();return $o;
}
function mmtsm_sales_movable(){return array('intro','yes','survey','framework','inside','how','voices','about','price','school','faq','close');}
function mmtsm_sales_layout(){
  $L=get_option('mmtsm_sales_layout',array());if(!is_array($L))$L=array();
  $mv=mmtsm_sales_movable();$cu=(isset($L['custom'])&&is_array($L['custom']))?$L['custom']:array();
  $ord=array();foreach((array)($L['order']??array()) as $k){$k=(string)$k;if((in_array($k,$mv,true)||isset($cu[$k]))&&!in_array($k,$ord,true))$ord[]=$k;}
  foreach($mv as $k){if(!in_array($k,$ord,true)){$p=array_search('close',$ord,true);if($k!=='close'&&$p!==false)array_splice($ord,$p,0,array($k));else $ord[]=$k;}}
  foreach($cu as $k=>$v){if(!in_array($k,$ord,true))$ord[]=$k;}
  $hide=array_values(array_filter(array_map('strval',(array)($L['hide']??array())),function($k)use($ord){return in_array($k,$ord,true);}));
  return array('order'=>$ord,'hide'=>$hide,'custom'=>$cu);
}
function mmtsm_sales_page($signin=true,$edit=false){
  $S=mmtsm_sales();$L=mmtsm_sales_layout();$open=mmtsm_doors_open();$can=mmtsm_join_can_buy();
  $admin=current_user_can('manage_options');$tag=(int)get_option('mmtsm_kit_waitlist',0);
  $co=function_exists('wc_get_checkout_url')?wc_get_checkout_url():home_url('/checkout/');
  $JP=mmtsm_join_pick();$PM=(int)$JP['month'];$PA=(int)$JP['year'];
  $pm=function_exists('wc_get_product')?wc_get_product($PM):null;$pa=function_exists('wc_get_product')?wc_get_product($PA):null;
  $mp=($pm&&$pm->get_price()!=='')?(float)$pm->get_price():17;$ap=($pa&&$pa->get_price()!=='')?(float)$pa->get_price():170;
  $fm=function($n){return '$'.rtrim(rtrim(number_format($n,2),'0'),'.');};
  $url=function($id)use($co){return esc_url(add_query_arg('add-to-cart',$id,$co));};
  foreach($L['custom'] as $ck=>$cv){$S[$ck]=array('l'=>$cv['t']?:'Your section','e'=>(string)($cv['e']??''),'t'=>(string)($cv['t']??''),'b'=>(string)($cv['b']??''));}
  /* one editable text piece */
  $ed=function($k,$f,$tag,$cls,$text,$ph)use($edit){
    if(!$edit){if($text==='')return '';return '<'.$tag.($cls?' class="'.$cls.'"':'').'>'.esc_html($text).'</'.$tag.'>';}
    return '<'.$tag.' class="'.trim($cls.' tse-f').'" data-k="'.esc_attr($k).'" data-f="'.$f.'" data-ph="'.esc_attr($ph).'" contenteditable="true">'.esc_html($text).'</'.$tag.'>';
  };
  $H=function($k)use($S,$ed){$x=$S[$k];return $ed($k,'e','p','tss-e',$x['e'],'Small label (optional)').$ed($k,'t','h2','',$x['t'],'Heading');};
  $B=function($k,$pairs=false,$num=false)use($S,$edit){
    $h=mmtsm_sales_body($S[$k]['b'],$pairs,$num);
    if(!$edit)return $h;
    return '<div class="tse-b tse-f" data-k="'.esc_attr($k).'" data-f="b" data-ph="Text. Start a line with - to make a bullet." contenteditable="true">'.$h.'</div>';
  };
  $join=function()use($open,$can,$url,$fm,$mp,$ap,$PM,$PA){
    $h='<div class="tss-cta">';
    if($can)$h.='<a class="tss-btn" href="'.$url($PM).'">Join monthly, '.$fm($mp).' a month</a><a class="tss-btn alt" href="'.$url($PA).'">Join for the year, '.$fm($ap).'</a>';
    if(!$open)$h.='<button type="button" class="tss-btn'.($can?' alt':'').'" data-wl="open">Join the waitlist</button>';
    return $h.'</div>';
  };
  $R=array();
  $R['intro']=function()use($H,$B){return '<section><div class="tss-card tss-center">'.$H('intro').$B('intro').'</div></section>';};
  $R['yes']=function()use($H,$B){return '<section class="tss-two"><div class="tss-card">'.$H('yes').$B('yes').'</div><div class="tss-card soft">'.$H('no').$B('no').'</div></section>';};
  $R['survey']=function()use($H,$B){return '<section class="tss-card">'.$H('survey').$B('survey').'</section>';};
  $R['framework']=function()use($H,$B){return '<section class="tss-card">'.$H('framework').$B('framework',true,true).'</section>';};
  $R['inside']=function()use($H,$B){return '<section class="tss-card">'.$H('inside').$B('inside',true).'</section>';};
  $R['how']=function()use($H,$B){return '<section class="tss-card">'.$H('how').$B('how',true,true).'</section>';};
  $R['voices']=function()use($H,$B){return '<section class="tss-card">'.$H('voices').$B('voices',true).'</section>';};
  $R['about']=function()use($H,$B){return '<section class="tss-card">'.$H('about').$B('about').'</section>';};
  $R['price']=function()use($H,$B,$S,$ed,$can,$open,$url,$fm,$mp,$ap,$PM,$PA){
    $o='<section class="tss-card tss-center" id="join">'.$H('price').$B('price');
    $o.='<div class="tss-plans"><div class="tss-plan">'.$ed('pm','e','p','tss-e',$S['pm']['e'],'Plan name').'<p class="tss-price">'.$fm($mp).' <small>a month</small></p>'.$B('pm').($can?'<a class="tss-btn" href="'.$url($PM).'">Join monthly, '.$fm($mp).' a month</a>':'').'</div>';
    $o.='<div class="tss-plan">'.$ed('pa','e','p','tss-e',$S['pa']['e'],'Plan name').'<p class="tss-price">'.$fm($ap).' <small>a year</small></p>'.$B('pa').($can?'<a class="tss-btn alt" href="'.$url($PA).'">Join for the year, '.$fm($ap).'</a>':'').'</div></div>';
    if(!$open){$o.='<div class="tss-cta"><button type="button" class="tss-btn'.($can?' alt':'').'" data-wl="open">Join the waitlist</button></div>';}
    return $o.$B('fine').'</section>';
  };
  $R['school']=function()use($H,$B){return '<section class="tss-card soft">'.$H('school').$B('school').'<p><a class="tss-link" href="'.esc_url(home_url('/school-orders/')).'">Ask about school seats</a></p></section>';};
  $R['faq']=function()use($H,$B,$S,$edit){
    $o='<section class="tss-card">'.$H('faq');
    if($edit)return $o.'<p class="tse-hint">In the editor the questions are shown open. Put the question first, then " | ", then the answer.</p>'.$B('faq',true).'</section>';
    foreach(preg_split('/\r?\n/',trim($S['faq']['b'])) as $ln){$ln=trim($ln);if(substr($ln,0,2)!=='- ')continue;$p=explode(' | ',substr($ln,2),2);if(count($p)<2)continue;$o.='<details class="tss-q"><summary>'.esc_html(trim($p[0])).'</summary><p>'.esc_html(trim($p[1])).'</p></details>';}
    return $o.'</section>';
  };
  $R['close']=function()use($H,$B,$join){return '<section class="tss-card tss-center">'.$H('close').$B('close').$join().'</section>';};
  $o='<style>'.mmtsm_sales_css().($edit?mmtsm_sales_edit_css():'').'</style><div class="tss'.($edit?' tse':'').'"><div class="tss-in">';
  /* hero */
  $hb=preg_split('/\n\s*\n/',trim($S['hero']['b']),2);
  $o.='<section class="tss-hero">'.$ed('hero','e','p','tss-e',$S['hero']['e'],'Small label (optional)').$ed('hero','t','h1','',$S['hero']['t'],'Main heading').$ed('hero','b1','p','tss-sub',$hb[0],'Text under the heading').$join().$ed('hero','b2','p','tss-note',$hb[1]??'','Small note under the buttons (optional)');
  if(!$open&&!$edit)$o.=mmtsm_waitlist_form($admin,$tag);
  $o.='</section>';
  foreach($L['order'] as $k){
    $hid=in_array($k,$L['hide'],true);
    if($hid&&!$edit)continue;
    if(isset($R[$k]))$html=$R[$k]();
    elseif(isset($L['custom'][$k]))$html='<section class="tss-card">'.$H($k).$B($k,true).'</section>';
    else continue;
    if($edit){
      $cust=isset($L['custom'][$k]);
      $nm=$cust?'Your section':($S[$k]['l']??$k);
      $html='<div class="tse-sec'.($hid?' off':'').'" data-sec="'.esc_attr($k).'"'.($cust?' data-custom="1"':'').'><div class="tse-tools"><span class="tse-name">'.esc_html($nm).'</span><button type="button" data-t="up">Move up</button><button type="button" data-t="down">Move down</button><button type="button" data-t="hide">'.($hid?'Show':'Hide').'</button>'.($cust?'<button type="button" data-t="del">Delete</button>':'').'</div>'.$html.'</div>';
    }
    $o.=$html;
  }
  if($signin&&!$edit){
    $o.='<section class="tss-card tss-signin" id="signin"><h2>Already a member? Sign in.</h2><p>Use the same login you use for your downloads on this site.</p>';
    $o.=function_exists('mmtsm_signin_form')?mmtsm_signin_form():wp_login_form(array('echo'=>false,'redirect'=>mmtsm_member_url_safe(),'remember'=>true));
    $o.='</section>';
  }
  if($edit)$o.='<section class="tss-card tse-fixed"><p>The sign-in boxes for members show here on the real page.</p></section>';
  $o.=$ed('legal','b','p','tss-legal',$S['legal']['b'],'Small print (optional)');
  $o.='</div></div>';
  $o.=$edit?mmtsm_sales_edit_js():mmtsm_sales_js();
  return $o;
}
/* Clear the SiteGround page cache so logged out visitors see the change right away. */
function mmtsm_sales_purge(){if(function_exists('sg_cachepress_purge_cache')){try{sg_cachepress_purge_cache();}catch(Throwable $e){}}else{do_action('sg_cachepress_purge_cache');}}
function mmtsm_sales_edit_url(){return add_query_arg('mmtsm_edit','1',mmtsm_member_url_safe());}
function mmtsm_sales_edit_css(){
  return '.tse .tss-in{padding-top:70px}.tse-bar{position:fixed;left:0;right:0;top:0;z-index:99999;background:#1F2A2A;color:#fff;display:flex;flex-wrap:wrap;gap:10px;align-items:center;justify-content:space-between;padding:10px 18px;font:15px/1.3 system-ui,sans-serif}.admin-bar .tse-bar{top:32px}@media(max-width:782px){.admin-bar .tse-bar{top:46px}}.tse-bar b{font-weight:700}.tse-bar .tse-st{opacity:.85;margin-right:6px}.tse-bar button,.tse-bar a{all:unset;cursor:pointer;background:#fff;color:#1F2A2A;border-radius:999px;padding:8px 16px;font:600 14px system-ui,sans-serif;display:inline-block}.tse-bar .tse-save{background:#EC9DB1;color:#fff}.tse-bar .tse-save[disabled]{opacity:.5;cursor:default}'
  .'.tse-f{outline:2px dashed transparent;outline-offset:4px;border-radius:6px;cursor:text;transition:outline-color .15s}.tse-f:hover{outline-color:#9fcfd2}.tse-f:focus{outline:2px solid #397E83;background:rgba(201,229,222,.25)}.tse-f:empty:before{content:attr(data-ph);color:#9aa;font-style:italic}.tse-b{min-height:1.6em}'
  .'.tse-sec{position:relative;border:2px dashed transparent;border-radius:24px;margin:0 -12px;padding:34px 12px 0;transition:border-color .15s}.tse-sec:hover{border-color:#C9E5DE}.tse-sec.off>*:not(.tse-tools){opacity:.4}.tse-tools{position:absolute;top:2px;left:14px;right:14px;display:flex;gap:6px;flex-wrap:wrap;align-items:center;font:13px system-ui,sans-serif}.tse-tools .tse-name{font-weight:700;color:#397E83;margin-right:6px}.tse-sec.off .tse-name:after{content:" (hidden from visitors)";color:#b00;font-weight:600}.tse-tools button{all:unset;cursor:pointer;border:1px solid #C9E5DE;background:#fff;color:#1F2A2A;border-radius:999px;padding:3px 10px;font:600 12px system-ui,sans-serif}.tse-tools button:hover{background:#C9E5DE}'
  .'.tse-hint,.tse-fixed p{font-size:14px;color:#5b6b6b;font-style:italic}.tse .tss-btn,.tse .tss-link{pointer-events:none}.tse-add{display:flex;justify-content:center;margin:10px 0 24px}.tse-add button{all:unset;cursor:pointer;border:2px dashed #397E83;color:#397E83;border-radius:999px;padding:10px 22px;font:700 15px system-ui,sans-serif}';
}
function mmtsm_sales_edit_js(){
  $ajax=esc_url(admin_url('admin-ajax.php'));$nonce=wp_create_nonce('mmtsm_sales_live');$back=esc_url(admin_url('admin.php?page=mmtsm_sales'));$view=esc_url(mmtsm_member_url_safe());
  $js=<<<'JS'
(function(){
var root=document.querySelector('.tse');if(!root)return;
try{document.execCommand('defaultParagraphSeparator',false,'p')}catch(e){}
var bar=document.createElement('div');bar.className='tse-bar';
bar.innerHTML='<span><b>Editing your sales page.</b> Click any text to change it. Use the buttons on each section to move or hide it.</span><span><span class="tse-st" role="status" aria-live="polite">No changes yet</span><button type="button" class="tse-save" disabled>Save changes</button> <a href="__VIEW__" target="_blank" rel="noopener">See it as a visitor</a> <a href="__BACK__" class="tse-leave">Leave the editor</a></span>';
document.body.appendChild(bar);
var st=bar.querySelector('.tse-st'),sv=bar.querySelector('.tse-save'),dirty=false;
function mark(){dirty=true;sv.disabled=false;st.textContent='Unsaved changes'}
root.addEventListener('input',mark);
root.addEventListener('click',function(e){var a=e.target.closest('a,.tss-btn');if(a&&!e.target.closest('.tse-tools')){e.preventDefault()}});
root.addEventListener('paste',function(e){if(!e.target.closest('.tse-f'))return;e.preventDefault();var t=(e.clipboardData||window.clipboardData).getData('text/plain');document.execCommand('insertText',false,t)});
root.addEventListener('keydown',function(e){var f=e.target.closest('.tse-f');if(f&&e.key==='Enter'&&!f.classList.contains('tse-b')){e.preventDefault()}});
var list=root.querySelector('.tss-in');
var add=document.createElement('div');add.className='tse-add';add.innerHTML='<button type="button">Add a new section</button>';
var lastSec=root.querySelectorAll('.tse-sec');lastSec=lastSec[lastSec.length-1];
if(lastSec)lastSec.parentNode.insertBefore(add,lastSec.nextSibling);
add.querySelector('button').addEventListener('click',function(){var k='c'+Date.now().toString(36);var d=document.createElement('div');d.className='tse-sec';d.dataset.sec=k;d.dataset.custom='1';
 d.innerHTML='<div class="tse-tools"><span class="tse-name">Your section</span><button type="button" data-t="up">Move up</button><button type="button" data-t="down">Move down</button><button type="button" data-t="hide">Hide</button><button type="button" data-t="del">Delete</button></div><section class="tss-card"><p class="tss-e tse-f" data-k="'+k+'" data-f="e" data-ph="Small label (optional)" contenteditable="true"></p><h2 class="tse-f" data-k="'+k+'" data-f="t" data-ph="Heading" contenteditable="true"></h2><div class="tse-b tse-f" data-k="'+k+'" data-f="b" data-ph="Text. Start a line with - to make a bullet." contenteditable="true"></div></section>';
 var cl=root.querySelector('[data-sec="close"]');(cl||add).parentNode.insertBefore(d,cl||add);mark();d.querySelector('h2').focus();d.scrollIntoView({behavior:'smooth',block:'center'})});
root.addEventListener('click',function(e){var b=e.target.closest('.tse-tools button');if(!b)return;var s=b.closest('.tse-sec'),t=b.dataset.t;
 if(t==='up'){var p=s.previousElementSibling;while(p&&!p.classList.contains('tse-sec'))p=null;if(p)s.parentNode.insertBefore(s,p)}
 else if(t==='down'){var n=s.nextElementSibling;if(n&&n.classList.contains('tse-sec'))s.parentNode.insertBefore(n,s)}
 else if(t==='hide'){s.classList.toggle('off');b.textContent=s.classList.contains('off')?'Show':'Hide'}
 else if(t==='del'){if(!confirm('Delete this section?'))return;s.remove()}
 mark();s&&s.isConnected&&s.scrollIntoView({behavior:'smooth',block:'nearest'})});
function clean(t){return String(t||'').replace(/ /g,' ').replace(/[ \t]+/g,' ').trim()}
function ser(el){var out=[];Array.prototype.forEach.call(el.childNodes,function(n){
 if(n.nodeType===3){var t=clean(n.textContent);if(t)out.push(t);return}if(n.nodeType!==1)return;
 if(n.tagName==='UL'||n.tagName==='OL'){var it=[];Array.prototype.forEach.call(n.children,function(li){var b=li.querySelector('b,strong'),s=li.querySelector('span');var bt=b?clean(b.textContent):'',x;
   if(b){var rest=clean(s?s.textContent:li.textContent.replace(b.textContent,''));x=bt&&rest?bt+' | '+rest:(bt||rest)}else x=clean(li.textContent.replace(/\n+/g,' '));if(x)it.push('- '+x)});if(it.length)out.push(it.join('\n'))}
 else{clean(n.innerText).split(/\n+/).forEach(function(t){t=clean(t);if(t)out.push(t)})}});
 return out.join('\n\n')}
function collect(){var data={s:{},order:[],hide:[],custom:{}};
 root.querySelectorAll('.tse-f').forEach(function(f){var k=f.dataset.k,fl=f.dataset.f;data.s[k]=data.s[k]||{};data.s[k][fl]=fl==='b'&&f.classList.contains('tse-b')?ser(f):clean(f.textContent.replace(/\n+/g,' '))});
 if(data.s.hero){data.s.hero.b=[data.s.hero.b1||'',data.s.hero.b2||''].filter(Boolean).join('\n\n');delete data.s.hero.b1;delete data.s.hero.b2}
 root.querySelectorAll('.tse-sec').forEach(function(s){var k=s.dataset.sec;data.order.push(k);if(s.classList.contains('off'))data.hide.push(k);if(s.dataset.custom){data.custom[k]=data.s[k]||{e:'',t:'',b:''};delete data.s[k]}});
 return data}
sv.addEventListener('click',function(){sv.disabled=true;st.textContent='Saving...';var fd=new FormData();fd.append('action','mmtsm_sales_live');fd.append('_n','__NONCE__');fd.append('d',JSON.stringify(collect()));
 fetch('__AJAX__',{method:'POST',body:fd,credentials:'same-origin'}).then(function(r){return r.json()}).then(function(j){if(j&&j.ok){dirty=false;st.textContent='Saved. Visitors see this now.'}else{sv.disabled=false;st.textContent=(j&&j.m)||'Could not save. Please try again.'}}).catch(function(){sv.disabled=false;st.textContent='Could not save. Please try again.'})});
window.addEventListener('beforeunload',function(e){if(dirty){e.preventDefault();e.returnValue=''}});
})();
JS;
  return '<script>'.str_replace(array('__AJAX__','__NONCE__','__BACK__','__VIEW__'),array($ajax,$nonce,$back,$view),$js).'</script>';
}
add_action('wp_ajax_mmtsm_sales_live','mmtsm_sales_live_save');
function mmtsm_sales_live_save(){
  if(!current_user_can('manage_options')||!wp_verify_nonce($_POST['_n']??'','mmtsm_sales_live'))wp_send_json(array('ok'=>false,'m'=>'Your login timed out. Reload the page and try again.'));
  $d=json_decode(wp_unslash($_POST['d']??''),true);if(!is_array($d))wp_send_json(array('ok'=>false,'m'=>'Nothing to save.'));
  $def=mmtsm_sales_defaults();$cur=get_option('mmtsm_sales',array());if(!is_array($cur))$cur=array();
  foreach($def as $k=>$v){
    $in=(isset($d['s'][$k])&&is_array($d['s'][$k]))?$d['s'][$k]:null;if(!$in)continue;
    $row=isset($cur[$k])&&is_array($cur[$k])?$cur[$k]:array('e'=>$v['e'],'t'=>$v['t'],'b'=>$v['b']);
    if(isset($in['e']))$row['e']=sanitize_text_field($in['e']);
    if(isset($in['t']))$row['t']=sanitize_text_field($in['t']);
    if(isset($in['b']))$row['b']=sanitize_textarea_field($in['b']);
    $cur[$k]=$row;
  }
  update_option('mmtsm_sales',$cur);
  $cu=array();foreach((array)($d['custom']??array()) as $k=>$v){$k=preg_replace('/[^a-z0-9]/','',strtolower((string)$k));if($k===''||$k[0]!=='c'||!is_array($v))continue;$cu[$k]=array('e'=>sanitize_text_field($v['e']??''),'t'=>sanitize_text_field($v['t']??''),'b'=>sanitize_textarea_field($v['b']??''));}
  $ok=array_merge(mmtsm_sales_movable(),array_keys($cu));
  $ord=array_values(array_filter(array_map('strval',(array)($d['order']??array())),function($k)use($ok){return in_array($k,$ok,true);}));
  $hide=array_values(array_filter(array_map('strval',(array)($d['hide']??array())),function($k)use($ok){return in_array($k,$ok,true);}));
  update_option('mmtsm_sales_layout',array('order'=>$ord,'hide'=>$hide,'custom'=>$cu));
  mmtsm_sales_purge();
  wp_send_json(array('ok'=>true));
}
add_action('admin_bar_menu',function($bar){
  if(is_admin()||!current_user_can('manage_options'))return;
  $p=get_page_by_path('thinking-space');if(!$p||!is_page($p->ID))return;
  $bar->add_node(array('id'=>'mmtsm-edit-sales','title'=>isset($_GET['mmtsm_edit'])?'Leave sales page editor':'Edit sales page','href'=>isset($_GET['mmtsm_edit'])?mmtsm_member_url_safe():mmtsm_sales_edit_url()));
},90);
function mmtsm_waitlist_form($admin,$tag){
  $o='<div class="tss-wl" id="tss-wl" hidden><form class="tss-form" novalidate><p class="tss-wlh">Join the waitlist</p><label>First name<input type="text" name="first" autocomplete="given-name"></label><label>Email<input type="email" name="email" required autocomplete="email"></label><input type="text" name="website" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px" aria-hidden="true"><button class="tss-btn" type="submit">Add me to the list</button><p class="tss-msg" role="status" aria-live="polite"></p></form>';
  if($admin&&!$tag)$o.='<p class="tss-adm">Only you can see this: the waitlist form saves nothing until you add a Waitlist tag ID under Thinking Space &gt; Go live. Until then visitors see "The waitlist is not open yet."</p>';
  return $o.'</div>';
}
function mmtsm_sales_js(){
  $ajax=esc_url(admin_url('admin-ajax.php'));
  return '<script>'.(function_exists('mmtsm_wl_joined_js')?'window.mmtsmWlJoined=window.mmtsmWlJoined||'.mmtsm_wl_joined_js().';':'').'(function(){var w=document.getElementById("tss-wl");if(!w)return;document.querySelectorAll("[data-wl]").forEach(function(b){b.addEventListener("click",function(){w.hidden=false;w.scrollIntoView({behavior:"smooth",block:"center"});var i=w.querySelector("input[name=first]");if(i)i.focus()})});var f=w.querySelector("form"),m=w.querySelector(".tss-msg");f.addEventListener("submit",function(e){e.preventDefault();m.textContent="One moment...";var d=new FormData(f);d.append("action","mmtsm_waitlist");fetch("'.$ajax.'",{method:"POST",body:d,credentials:"same-origin"}).then(function(r){return r.json()}).then(function(j){m.textContent=j.m||(j.ok?"You are on the list.":"Please try again.");if(j.ok){f.querySelectorAll("input,button").forEach(function(x){x.disabled=true});if(j.number&&window.mmtsmWlJoined)mmtsmWlJoined(j.number)}}).catch(function(){m.textContent="Something went wrong. Please try again."})})})();</script>';
}
function mmtsm_sales_css(){
  return '.tss{--ink:#1F2A2A;--teal:#397E83;--mid:#5FA6A9;--soft:#C9E5DE;--pink:#EC9DB1;--deep:#DE8199;--line:#E2E2E2;font-family:var(--e-global-typography-text-font-family,"Outfit"),system-ui,sans-serif;color:var(--ink);line-height:1.6;background:linear-gradient(#EAF5F3,#fff 600px);padding:0 16px 40px}
.tss *{box-sizing:border-box}body:has(.tss) .entry-title,body:has(.tss) .page-header{display:none}.tss-in{max-width:1040px;margin:0 auto;display:flex;flex-direction:column;gap:28px;padding-top:24px}
.tss h1{font-size:clamp(34px,5vw,56px);line-height:1.1;margin:8px 0 14px}.tss h2{font-size:clamp(26px,3.4vw,36px);line-height:1.2;margin:0 0 12px}
.tss p{margin:0 0 12px;font-size:18px}.tss-e{text-transform:uppercase;letter-spacing:.08em;font-size:13px!important;font-weight:700;color:var(--teal);margin:0 0 6px!important}
.tss-hero{text-align:center;padding:36px 8px 8px}.tss-sub{max-width:760px;margin:0 auto 18px!important;font-size:20px!important}.tss-note{font-size:15px!important;color:#4b5a5a}
.tss-card{background:#fff;border-radius:24px;padding:30px;box-shadow:0 6px 28px rgba(31,42,42,.07)}.tss-card.soft{background:#F6FAF9}.tss-center{text-align:center}
.tss-two{display:grid;grid-template-columns:1fr 1fr;gap:24px}@media(max-width:760px){.tss-two{grid-template-columns:1fr}.tss-card{padding:22px}}
.tss-l{margin:0;padding-left:22px}.tss-l li{margin:8px 0;font-size:18px}.tss-center .tss-l{text-align:left;display:inline-block}
.tss-l.pr{list-style:none;padding:0;display:grid;gap:14px}.tss-l.pr li{display:flex;flex-direction:column;gap:2px;background:#F6FAF9;border-radius:16px;padding:14px 18px;margin:0}.tss-l.pr li b{font-size:19px}.tss-l.pr li span{font-size:17px}
.tss-l.nm{counter-reset:n;list-style:none;padding:0}.tss-l.nm li{counter-increment:n;position:relative;padding-left:52px}.tss-l.nm li:before{content:counter(n);position:absolute;left:0;top:10px;width:36px;height:36px;border-radius:50%;background:var(--teal);color:#fff;font-weight:700;display:flex;align-items:center;justify-content:center}
.tss-cta{display:flex;gap:12px;justify-content:center;flex-wrap:wrap;margin:16px 0}.tss-btn{display:inline-flex;align-items:center;justify-content:center;min-height:48px;padding:0 28px;border-radius:999px;border:2px solid var(--pink);background:var(--pink);color:#fff!important;font-weight:700;font-size:17px;text-decoration:none;cursor:pointer;font-family:inherit}.tss-btn.alt{background:#fff;border-color:var(--teal);color:var(--teal)!important}.tss-btn:hover{filter:brightness(1.05)}.tss .tss-btn,.tss button.tss-btn{background:var(--pink)!important;border:2px solid var(--pink)!important;color:#fff!important;font-size:17px!important;font-weight:700!important;min-height:48px!important;padding:0 28px!important;border-radius:999px!important;text-transform:none!important;box-shadow:none!important;line-height:1.2!important}.tss .tss-btn.alt,.tss button.tss-btn.alt{background:#fff!important;border-color:var(--teal)!important;color:var(--teal)!important}
.tss-plans{display:grid;grid-template-columns:1fr 1fr;gap:20px;margin:18px 0;text-align:left}@media(max-width:760px){.tss-plans{grid-template-columns:1fr}}.tss-plan{border:2px solid var(--soft);border-radius:20px;padding:22px;display:flex;flex-direction:column;gap:6px}.tss-price{font-size:34px!important;font-weight:700}.tss-price small{font-size:16px;font-weight:400}.tss-plan .tss-btn{margin-top:auto}
.tss-q{border-top:1px solid var(--line);padding:12px 0}.tss-q summary{cursor:pointer;font-weight:700;font-size:18px}.tss-q p{margin:10px 0 0}
.tss-wl{max-width:460px;margin:18px auto 0;text-align:left}.tss-form{display:grid;gap:12px;background:#fff;border-radius:20px;padding:22px;box-shadow:0 6px 28px rgba(31,42,42,.1)}.tss-wlh{font-weight:700;font-size:20px!important;margin:0!important}.tss-form label{display:grid;gap:4px;font-size:15px;font-weight:600}.tss-form input[type=text],.tss-form input[type=email]{min-height:46px;border:1px solid #cfd8d8;border-radius:12px;padding:0 14px;font-size:17px;font-family:inherit}.tss-msg{font-size:16px!important;min-height:22px;margin:0!important}.tss-adm{background:#FFF4CC;border-radius:12px;padding:10px 14px;font-size:14px!important;margin-top:12px!important}
.tss-signin{max-width:520px;margin:0 auto;width:100%}.tss-signin input[type=text],.tss-signin input[type=password],.tss-signin input[type=email]{width:100%;min-height:46px;border:1px solid #cfd8d8;border-radius:12px;padding:0 14px;font-size:17px;font-family:inherit}.tss-signin p{font-size:16px}.tss-signin input[type=submit]{min-height:46px;padding:0 26px;border-radius:999px;border:0;background:var(--pink);color:#fff;font-weight:700;font-size:17px;cursor:pointer}
.tss-link{color:var(--teal);font-weight:700}.tss-legal{font-size:14px!important;color:#5a6a6a;text-align:center}';
}

/* ---------- admin: Go live page ---------- */
function mmtsm_join_ts($s){
  $s=trim((string)$s);if($s==='')return 0;
  try{$d=new DateTime($s,new DateTimeZone('America/New_York'));return $d->getTimestamp();}catch(Exception $e){return 0;}
}
function mmtsm_join_fmt($ts){return $ts?wp_date('Y-m-d\TH:i',$ts,new DateTimeZone('America/New_York')):'';}
function mmtsm_join_setup(){
  $out=array();
  if(!class_exists('WC_Product')||!function_exists('wcs_get_subscription'))return array('WooCommerce Subscriptions is not active, so nothing was changed.');
  $spec=array(47104=>array(17,'month'),47105=>array(170,'year'),47106=>array(12,'month'),47107=>array(120,'year'));
  foreach(mmtsm_join_ids() as $id){
    if(!isset($spec[$id])){$out[]='Product '.$id.' is not one of the four known join products, so I left it alone.';continue;}
    $p=get_post($id);
    if(!$p||$p->post_type!=='product'){$out[]='Product '.$id.' was not found.';continue;}
    list($price,$per)=$spec[$id];
    wp_set_object_terms($id,'subscription','product_type');
    $meta=array('_regular_price'=>$price,'_price'=>$price,'_subscription_price'=>$price,'_subscription_period'=>$per,'_subscription_period_interval'=>1,'_subscription_length'=>0,'_subscription_trial_length'=>0,'_subscription_trial_period'=>$per,'_subscription_sign_up_fee'=>0,'_virtual'=>'yes');
    foreach($meta as $k=>$v)update_post_meta($id,$k,$v);
    if(function_exists('wc_delete_product_transients'))wc_delete_product_transients($id);
    clean_post_cache($id);
    $pr=wc_get_product($id);
    $vis=$pr?$pr->get_catalog_visibility():'';
    $out[]='Product '.$id.' ('.get_the_title($id).'): type is now '.($pr?$pr->get_type():'unknown').', $'.$price.' every 1 '.$per.', status '.get_post_status($id).', catalog visibility '.($vis?:'unknown').'.';
  }
  return $out;
}
function mmtsm_join_filter_sources($tag){
  global $wp_filter;$out=array();
  if(empty($wp_filter[$tag]))return $out;
  foreach($wp_filter[$tag]->callbacks as $pri=>$cbs){
    foreach($cbs as $cb){
      $f=$cb['function'];
      try{
        if($f instanceof Closure||(is_string($f)&&strpos($f,'::')===false))$r=new ReflectionFunction($f);
        elseif(is_array($f))$r=new ReflectionMethod(is_object($f[0])?get_class($f[0]):$f[0],$f[1]);
        else continue;
        $out[]='priority '.$pri.': '.str_replace(array(WP_PLUGIN_DIR.'/',ABSPATH),'',(string)$r->getFileName()).' line '.$r->getStartLine();
      }catch(Throwable $e){continue;}
    }
  }
  return $out;
}
function mmtsm_join_dash_box(){
  if(isset($_POST['mmtsm_doors'])&&check_admin_referer('mmtsm_doorsw')){mmtsm_doors_set($_POST['mmtsm_doors']==='1','switched by hand');echo '<div class="updated"><p>'.(get_option('mmtsm_doors')?'Doors are open. The Join buttons now go to checkout.':'Doors are closed. The page collects the waitlist.').'</p></div>';}
  $on=(bool)get_option('mmtsm_doors');$o=(int)get_option('mmtsm_doors_open_at');$c=(int)get_option('mmtsm_doors_close_at');
  $when=($o||$c)?' Opens '.($o?wp_date('M j, g:i A',$o,new DateTimeZone('America/New_York')):'by hand').', closes '.($c?wp_date('M j, g:i A',$c,new DateTimeZone('America/New_York')):'by hand').' Eastern.':' No dates set.';
  $site=count(mmtsm_join_member_ids());
  echo '<div class="mc"><div class="mrow" style="justify-content:space-between"><div><h3 style="margin:0">Doors are '.($on?'open':'closed').'</h3><p style="margin:4px 0 0">'.($on?'New teachers can join on the site.':'The sales page collects the waitlist and nobody new can buy.').$when.' '.$site.' joined on the site.</p></div><form method="post" class="mact">';
  wp_nonce_field('mmtsm_doorsw');
  echo '<a class="button" href="'.mmtsm_aurl('mmtsm_join').'">Go live settings</a><button class="button '.($on?'':'button-primary').'" name="mmtsm_doors" value="'.($on?'0':'1').'">'.($on?'Close the doors':'Open the doors').'</button></form></div></div>';
}
function mmtsm_page_join(){
  if(!current_user_can('manage_options'))return;
  if(isset($_POST['mmtsm_jsave'])&&check_admin_referer('mmtsm_j')){
    update_option('mmtsm_join_products',implode(',',array_filter(array_map('intval',preg_split('/[\s,;]+/',(string)wp_unslash($_POST['pids']??''))))));
    update_option('mmtsm_kit_waitlist',(int)($_POST['wtag']??0));
    update_option('mmtsm_kit_sitetag',(int)($_POST['mtag']??0));
    $to=sanitize_email(wp_unslash($_POST['dto']??''));update_option('mmtsm_doors_to',is_email($to)?$to:'');
    $o=mmtsm_join_ts(wp_unslash($_POST['open_at']??''));$c=mmtsm_join_ts(wp_unslash($_POST['close_at']??''));
    if($o!==(int)get_option('mmtsm_doors_open_at'))delete_option('mmtsm_doors_opened_for');
    if($c!==(int)get_option('mmtsm_doors_close_at'))delete_option('mmtsm_doors_closed_for');
    update_option('mmtsm_doors_open_at',$o);update_option('mmtsm_doors_close_at',$c);
    delete_transient('mmtsm_join_members');
    echo '<div class="updated"><p>Saved.</p></div>';
  }
  $res=null;
  if(isset($_POST['mmtsm_jsetup'])&&check_admin_referer('mmtsm_j')){$res=mmtsm_join_setup();}
  $o=(int)get_option('mmtsm_doors_open_at');$c=(int)get_option('mmtsm_doors_close_at');
  $ov=$o?mmtsm_join_fmt($o):'2027-01-12T00:00';$cv=$c?mmtsm_join_fmt($c):'2027-01-17T23:59';
  $tag=(int)get_option('mmtsm_kit_waitlist',0);
  echo '<div class="wrap"><h1>Go live on the site</h1>';
  mmtsm_join_dash_box();
  if(function_exists('mmtsm_sales_page_box'))mmtsm_sales_page_box();
  if(function_exists('mmtsm_wl_admin_box'))mmtsm_wl_admin_box();
  if(!$tag)echo '<div class="notice notice-warning inline"><p><b>The waitlist form saves nothing yet.</b> Add a Waitlist tag ID below once you have created the tag in Kit. Until then visitors see "The waitlist is not open yet."</p></div>';
  echo '<form method="post">';wp_nonce_field('mmtsm_j');
  echo '<div class="mc"><h3>Doors dates (Eastern time)</h3><p>The switch turns itself on and off at these times, and you get an email each time. The boxes are filled with Jan 12 and Jan 17, 2027 as a suggestion, and nothing is saved until you press Save. Clear a box to turn that date off.</p><p><label>Doors open<br><input type="datetime-local" name="open_at" value="'.esc_attr($ov).'"></label> &nbsp; <label>Doors close<br><input type="datetime-local" name="close_at" value="'.esc_attr($cv).'"></label></p><p><label>Email me when doors open or close<br><input type="email" name="dto" size="40" value="'.esc_attr(get_option('mmtsm_doors_to','')).'" placeholder="'.esc_attr(get_option('admin_email')).'"></label></p></div>';
  echo '<div class="mc"><h3>Join products</h3><p>Product IDs people can join with, separated by commas. Anyone with an Active or Pending cancel subscription to one of these gets in. The Join buttons on the sales page use the first monthly and the first yearly product in this list. Monthly ones see the Fitting It All In course locked.</p><p><input type="text" name="pids" size="50" value="'.esc_attr(implode(', ',mmtsm_join_ids())).'"></p></div>';
  echo '<div class="mc"><h3>Kit tags</h3><p><label>Waitlist tag ID<br><input type="number" name="wtag" value="'.($tag?:'').'"></label></p><p><label>Member tag ID for people who join on the site (optional, blank is off)<br><input type="number" name="mtag" value="'.((int)get_option('mmtsm_kit_sitetag',0)?:'').'"></label></p></div>';
  echo '<p><button class="button button-primary button-hero" name="mmtsm_jsave" value="1">Save</button></p>';
  echo '<div class="mc"><h3>Set up join products</h3><p>One time. Turns the four products into subscription products ($17 a month, $170 a year, $12 a month and $120 a year, every 1 month or 1 year, no trial, no sign up fee, virtual). It keeps them as drafts and does not change which are hidden. It never adds the resource membership setting, so these never unlock resource downloads or the resource free trial.</p><p><button class="button" name="mmtsm_jsetup" value="1" onclick="return confirm(\'Make the join products subscription products now?\')">Set up join products</button></p>';
  if($res){echo '<ul style="list-style:disc;padding-left:22px">';foreach($res as $l)echo '<li>'.esc_html($l).'</li>';echo '</ul>';}
  echo '</div></form>';
  $src=mmtsm_join_filter_sources('product_type_selector');
  echo '<div class="mc"><h3>Why the product type list hides subscriptions</h3><p>These pieces of code change the Product type list on the product screen. Whichever one is not WooCommerce or WooCommerce Subscriptions is the likely reason. I have not changed it.</p>';
  echo $src?'<ul style="list-style:disc;padding-left:22px"><li>'.implode('</li><li>',array_map('esc_html',$src)).'</li></ul>':'<p>Nothing is changing that list on this screen. It may be filtered only on the product edit screen.</p>';
  echo '</div></div>';
}
function mmtsm_page_sales(){
  if(!current_user_can('manage_options'))return;
  $d=mmtsm_sales_defaults();
  if(isset($_POST['mmtsm_ssave2'])&&check_admin_referer('mmtsm_sl')){
    $new=array();foreach($d as $k=>$v){$new[$k]=array('e'=>sanitize_text_field(wp_unslash($_POST['s'][$k]['e']??$v['e'])),'t'=>sanitize_text_field(wp_unslash($_POST['s'][$k]['t']??$v['t'])),'b'=>sanitize_textarea_field(wp_unslash($_POST['s'][$k]['b']??$v['b'])));}
    update_option('mmtsm_sales',$new);mmtsm_sales_purge();echo '<div class="updated"><p>Saved. The sales page shows this right away.</p></div>';
  }
  if(isset($_POST['mmtsm_sreset'])&&check_admin_referer('mmtsm_sl')){delete_option('mmtsm_sales');delete_option('mmtsm_sales_layout');mmtsm_sales_purge();echo '<div class="updated"><p>Put back the original page.</p></div>';}
  $S=mmtsm_sales();
  echo '<div class="wrap"><h1>Sales page</h1><p><b>Not used while a Sales page is chosen in Settings.</b> '.(mmtsm_sales_page_id()?'A Sales page is chosen right now (Thinking Space &gt; Go live &gt; Sales page), so this wording is saved but not shown.':'No Sales page is chosen right now, so this wording is what visitors see.').'</p><p>This is what logged out visitors see at <a href="'.esc_url(mmtsm_member_url_safe()).'" target="_blank">/thinking-space/</a>. Lines that start with "- " become bullets. In lists with two parts, put the bold part first, then " | ", then the text. Prices and Join buttons come from the products.</p><p><a class="button button-primary button-hero" href="'.esc_url(mmtsm_sales_edit_url()).'">Edit on the page</a> <span class="description" style="margin-left:8px">Opens your real sales page so you can click any text and type, move or hide sections, and add new ones.</span></p><h2 style="margin-top:28px">Or edit the wording here</h2><form method="post">';wp_nonce_field('mmtsm_sl');
  foreach($S as $k=>$x){
    echo '<details class="mdet"><summary>'.esc_html($x['l']).'</summary><div style="padding:0 20px 16px"><p><label>Small label above the heading<br><input type="text" style="width:100%" name="s['.esc_attr($k).'][e]" value="'.esc_attr($x['e']).'"></label></p><p><label>Heading<br><input type="text" style="width:100%" name="s['.esc_attr($k).'][t]" value="'.esc_attr($x['t']).'"></label></p><p><label>Text<br><textarea style="width:100%" rows="'.min(14,max(3,substr_count($x['b'],"\n")+2)).'" name="s['.esc_attr($k).'][b]">'.esc_textarea($x['b']).'</textarea></label></p></div></details>';
  }
  echo '<p><button class="button button-primary button-hero" name="mmtsm_ssave2" value="1">Save sales page</button> <button class="button" name="mmtsm_sreset" value="1" onclick="return confirm(\'Put every section back to the original wording and order? Sections you added will be removed.\')">Put back the original page</button></p></form></div>';
}
