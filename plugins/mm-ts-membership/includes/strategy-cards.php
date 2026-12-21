<?php
defined('ABSPATH')||exit;
/* =====================================================================
   0.27.0: Printable strategy cards

   Each strategy on Content > Your strategies can have:
     card    the printable card PDF
     cpic    a picture of the card for the Home row. When it is left empty, the browser draws page 1
             of the PDF and saves it to the Media Library as the strategy is saved, so no thumbnails are made by hand.
             (This site does not make PDF previews itself, so it is done in the browser.)
     clip    the matching Teaching Strategies item, by its id. Empty means the item with the same name.
     home    1 to show it in the Home "Printables you can use tomorrow" row, 0 to leave it out
     card_at when the card was added or changed, so the newest cards come first
   Members get all of this with the strategies. Adding a card never needs a plugin update.
   ===================================================================== */

/* Home row settings: on or off, heading, line under it, how many tiles */
function mmtsm_prow(){
  $d=array('on'=>1,'h'=>'Printables you can use tomorrow','d'=>'One page per strategy, with the steps, what to say and what to look for.','n'=>4);
  $o=get_option('mmtsm_prow',array());
  return is_array($o)?array_merge($d,$o):$d;
}

/* The Teaching Strategies collection: its items as id => title, for the Matching clip list */
function mmtsm_card_clips(){
  $out=array();
  if(!function_exists('mmtsm_colls'))return $out;
  $C=mmtsm_colls();$ts=null;
  foreach($C as $c){if(($c['id']??'')==='teaching-strategies'){$ts=$c;break;}}
  if(!$ts)foreach($C as $c){if(!empty($c['front'])&&empty($c['inlib'])){$ts=$c;break;}}
  if($ts)foreach(($ts['items']??array()) as $it){if(!empty($it['t']))$out[(string)$it['id']]=$it['t'].(!empty($it['hide'])?' (hidden from members)':'');}
  return $out;
}

/* ---------- Your strategies: the card part of the strategy form ---------- */
function mmtsm_card_fields($s){
  wp_enqueue_media();
  $card=$s['card']??'';$pic=$s['cpic']??'';$clip=(string)($s['clip']??'');$home=!isset($s['home'])||!empty($s['home']);
  $clips=mmtsm_card_clips();
  if($clip===''&&!empty($s['n'])){foreach($clips as $id=>$t){if(strcasecmp($t,$s['n'])===0){$clip=(string)$id;break;}}}
  echo '<h3>Printable card (PDF)</h3><p>Optional. Members see a "Print the strategy card" button on this strategy, a "Printable card" tag on its tile, and the card in the Printables row on Home.</p>';
  echo '<p><label>File address<br><input type="url" name="card" id="mmtsm_card" size="80" value="'.esc_attr($card).'" placeholder="https://markersandminions.com/wp-content/uploads/..."></label></p><p class="mact"><button type="button" class="button" id="mmtsm_cardpick">Upload or choose a file</button></p>';
  echo '<p><label>Card picture (optional)<br><input type="url" name="cpic" id="mmtsm_cpic" size="80" value="'.esc_attr($pic).'" placeholder="Leave empty and the first page of the PDF is used"></label></p><p class="mact"><button type="button" class="button" id="mmtsm_cpicpick">Upload or choose a picture</button></p>';
  echo '<p id="mmtsm_cpicprev">'.($pic?'<img src="'.esc_url($pic).'" alt="" style="height:140px;border:1px solid #E1E7E6;border-radius:6px">':'').'</p>';
  echo '<p><label>Matching clip<br><select name="clip"><option value="">None</option>';
  foreach($clips as $id=>$t)echo '<option value="'.esc_attr($id).'"'.selected($clip,(string)$id,false).'>'.esc_html($t).'</option>';
  echo '</select></label><br><span class="description">The Teaching Strategies video that "Watch the clip" opens on Home.</span></p>';
  echo '<p><label><input type="checkbox" name="home" value="1" '.checked($home,true,false).'> Show on Home</label></p>';
  $cfg=array('rest'=>esc_url_raw(rest_url('wp/v2/media')),'nonce'=>wp_create_nonce('wp_rest'));
  echo '<script>var MMCARD='.wp_json_encode($cfg).';</script>';
  echo <<<'JS'
<script>
(function(){
var card=document.getElementById("mmtsm_card"),pic=document.getElementById("mmtsm_cpic"),prev=document.getElementById("mmtsm_cpicprev");
function show(u){prev.innerHTML=u?'<img src="'+u.replace(/"/g,"")+'" alt="" style="height:140px;border:1px solid #E1E7E6;border-radius:6px">':""}
function pick(t,type,box){var f=wp.media({title:t,multiple:false,library:{type:type}});f.on("select",function(){box.value=f.state().get("selection").first().toJSON().url;if(box===pic)show(box.value)});f.open()}
document.getElementById("mmtsm_cardpick").onclick=function(){pick("Choose the printable card","application/pdf",card)};
document.getElementById("mmtsm_cpicpick").onclick=function(){pick("Choose a picture of the card","image",pic)};
pic.addEventListener("change",function(){show(pic.value)});
/* No picture yet: draw page 1 of the PDF here in the browser and save it to the Media Library before the strategy saves */
function load(src){return new Promise(function(ok,no){var s=document.createElement("script");s.src=src;s.onload=ok;s.onerror=no;document.head.appendChild(s)})}
var form=card.form,busy=false;
form.addEventListener("submit",function(e){
  if(form.dataset.ready||busy)return;
  var u=card.value.trim();if(!u||pic.value.trim()||!/\.pdf(\?|#|$)/i.test(u))return;
  e.preventDefault();busy=true;var btn=e.submitter;if(btn){btn.disabled=true;btn.textContent="Making the card picture..."}
  var V="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/";
  (window.pdfjsLib?Promise.resolve():load(V+"pdf.min.js")).then(function(){return fetch(V+"pdf.worker.min.js")}).then(function(r){return r.text()}).then(function(w){
    pdfjsLib.GlobalWorkerOptions.workerSrc=URL.createObjectURL(new Blob([w],{type:"text/javascript"}));
    return pdfjsLib.getDocument(u).promise}).then(function(doc){return doc.getPage(1)}).then(function(p){
    var v=p.getViewport({scale:1});v=p.getViewport({scale:900/v.width});
    var c=document.createElement("canvas");c.width=v.width;c.height=v.height;
    return p.render({canvasContext:c.getContext("2d"),viewport:v}).promise.then(function(){return new Promise(function(ok){c.toBlob(ok,"image/jpeg",0.85)})})}).then(function(b){
    var name=(u.split("/").pop()||"card").replace(/\.pdf.*$/i,"")+"-picture.jpg";
    return fetch(MMCARD.rest,{method:"POST",credentials:"same-origin",headers:{"X-WP-Nonce":MMCARD.nonce,"Content-Type":"image/jpeg","Content-Disposition":'attachment; filename="'+name+'"'},body:b})}).then(function(r){return r.ok?r.json():null}).then(function(j){
    if(j&&j.source_url){pic.value=j.source_url;show(j.source_url)}
  }).catch(function(){/* the card still saves; Home shows a plain picture until one is added */}).then(function(){
    form.dataset.ready=1;if(btn){btn.disabled=false}form.requestSubmit(btn||undefined)});
});
})();
</script>
JS;
}

/* Saves a strategy: the form's fields over what was saved before, with the card fields from the form */
function mmtsm_card_merge($old,$row){
  $card=esc_url_raw(trim(wp_unslash($_POST['card']??'')));
  $pic=esc_url_raw(trim(wp_unslash($_POST['cpic']??'')));
  $same=$card!==''&&($old['card']??'')===$card&&!empty($old['card_at']);
  $at=$same?(int)$old['card_at']:time();
  unset($old['card'],$old['cpic'],$old['card_at']);
  $row['clip']=sanitize_text_field(wp_unslash($_POST['clip']??''));
  $row['home']=isset($_POST['home'])?1:0;
  if($card!==''){$row['card']=$card;$row['card_at']=$at;if($pic!=='')$row['cpic']=$pic;}
  return array_merge($old,$row); /* keeps anything else saved on the strategy */
}

/* ---------- Your strategies: Printables row settings ---------- */
function mmtsm_prow_box(){
  if(isset($_POST['mmtsm_prowsave'])&&check_admin_referer('mmtsm_prow')){
    update_option('mmtsm_prow',array('on'=>isset($_POST['pon'])?1:0,'h'=>sanitize_text_field(wp_unslash($_POST['ph']??'')),'d'=>sanitize_text_field(wp_unslash($_POST['pd']??'')),'n'=>max(1,min(12,(int)($_POST['pn']??4)))));
    echo '<div class="updated"><p>Printables row saved.</p></div>';
  }
  $P=mmtsm_prow();$n=0;foreach(mmtsm_strats() as $s){if(!empty($s['card'])&&(!isset($s['home'])||!empty($s['home'])))$n++;}
  echo '<div class="mc"><h3>Printables row on Home</h3><p>Shows the strategies that have a printable card and "Show on Home" ticked, newest card first, under "Your first two weeks". '.$n.' '.($n===1?'card is':'cards are').' ready for it now. When no strategy has a card, the row hides itself.</p><form method="post">';wp_nonce_field('mmtsm_prow');
  echo '<p><label><input type="checkbox" name="pon" value="1" '.checked(!empty($P['on']),true,false).'> Show the row</label></p>';
  echo '<p><label>Heading<br><input type="text" name="ph" size="50" value="'.esc_attr($P['h']).'"></label></p><p><label>Line under it<br><input type="text" name="pd" size="80" value="'.esc_attr($P['d']).'"></label></p><p><label>How many cards to show<br><input type="number" name="pn" min="1" max="12" value="'.(int)$P['n'].'"></label></p>';
  echo '<p><button class="button" name="mmtsm_prowsave" value="1">Save the row</button></p></form></div>';
}
