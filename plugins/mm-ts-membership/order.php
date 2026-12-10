<?php
if(!defined('ABSPATH'))exit;
function mmtsm_order(){$o=get_option('mmtsm_order',array());return is_array($o)?$o:array();}
function mmtsm_order_keys($all,$saved){
  $out=array();
  foreach((array)$saved as $k){if(isset($all[$k])&&!in_array($k,$out,true))$out[]=$k;}
  foreach(array_keys($all) as $k){if(!in_array($k,$out,true))$out[]=$k;}
  return $out;
}
function mmtsm_order_lists(){
  $c=mmtsm_catalog();$ov=mmtsm_ov();$map=get_option('mmtsm_vmap',array());
  $name=function($k,$t)use($ov){return !empty($ov[$k]['t'])?$ov[$k]['t']:$t;};
  $ws=array();$sw=array();
  foreach($c['groups'] as $g){foreach($g['items'] as $it){if(strpos($it['k'],'ws:')===0)$ws[$it['k']]=$name($it['k'],$it['t']);elseif(strpos($it['k'],'sw:')===0)$sw[$it['k']]=$name($it['k'],$it['t']);}}
  foreach(mmtsm_xws() as $i=>$x){if(empty($x['gone']))$ws['xw:'.$i]=$name('xw:'.$i,$x['t']);}
  $ws=$ws+$sw;
  $ex=array();$qa=array();
  foreach($c['groups'] as $g){foreach($g['items'] as $it){if(!empty($it['hide']))continue;if(strpos($it['k'],'ex:')===0)$ex[$it['k']]=$it['t'];elseif(strpos($it['k'],'qa:')===0)$qa[$it['k']]=$it['t'];}}
  return array(
    array('id'=>'ws','title'=>'Workshops','note'=>'The order members see on the Workshops tab under Learn.','items'=>$ws),
    array('id'=>'ex','title'=>'Video Library: exemplar lessons','note'=>'The order of the lessons on the Video Library tab.','items'=>$ex),
    array('id'=>'qa','title'=>'Video Library: quick coaching Q+A','note'=>'The order of the short answers on the Video Library tab.','items'=>$qa),
  );
}
function mmtsm_page_order(){
  $saved=mmtsm_order();
  if(isset($_POST['mmtsm_osave2'])&&check_admin_referer('mmtsm_ord')){
    $new=array();
    foreach(mmtsm_order_lists() as $L){
      $raw=isset($_POST['ord'][$L['id']])?(string)wp_unslash($_POST['ord'][$L['id']]):'';
      $keys=array_filter(array_map('sanitize_text_field',explode(',',$raw)),function($k)use($L){return isset($L['items'][$k]);});
      $new[$L['id']]=array_values(array_unique($keys));
    }
    update_option('mmtsm_order',$new,false);$saved=$new;
    echo '<div class="updated"><p>Saved. Members see the new order right away.</p></div>';
  }
  echo '<div class="wrap"><h1>Order</h1><p>Drag a row up or down by its handle to change the order members see, then press Save. Collections have their own Move up and Move down buttons on the Collections tab.</p><form method="post">';wp_nonce_field('mmtsm_ord');
  foreach(mmtsm_order_lists() as $L){
    $keys=mmtsm_order_keys($L['items'],$saved[$L['id']]??array());
    echo '<div class="mc"><h3 style="margin-top:0">'.esc_html($L['title']).'</h3><p class="description" style="margin-top:0">'.esc_html($L['note']).'</p><ul class="mord" data-id="'.esc_attr($L['id']).'">';
    foreach($keys as $k)echo '<li draggable="true" data-k="'.esc_attr($k).'"><span class="mh" aria-hidden="true">&#8942;&#8942;</span><span>'.esc_html($L['items'][$k]).'</span></li>';
    echo '</ul><input type="hidden" name="ord['.esc_attr($L['id']).']" class="mordv" value=""></div>';
  }
  echo '<p><button class="button button-primary button-hero" name="mmtsm_osave2" value="1">Save order</button></p></form>';
  echo <<<'JS'
<style>.mord{list-style:none;margin:0;padding:0}.mord li{display:flex;align-items:center;gap:12px;background:#fff;border:1px solid #d8e2e2;border-radius:10px;padding:10px 14px;margin:0 0 6px;cursor:grab;user-select:none}.mord li.drag{opacity:.4}.mord li.over{border-color:#2f9e9e;box-shadow:0 0 0 2px #cfe9e9}.mh{color:#7a8b8b;font-size:18px;letter-spacing:-3px;line-height:1}</style>
<script>
document.querySelectorAll(".mord").forEach(function(ul){
  var cur=null,vals=ul.parentNode.querySelector(".mordv");
  function ser(){vals.value=[].map.call(ul.children,function(li){return li.dataset.k}).join(",")}
  ul.addEventListener("dragstart",function(e){cur=e.target.closest("li");if(!cur)return;cur.classList.add("drag");e.dataTransfer.effectAllowed="move";try{e.dataTransfer.setData("text/plain",cur.dataset.k)}catch(x){}});
  ul.addEventListener("dragend",function(){if(cur)cur.classList.remove("drag");[].forEach.call(ul.children,function(l){l.classList.remove("over")});cur=null;ser()});
  ul.addEventListener("dragover",function(e){if(!cur)return;e.preventDefault();var t=e.target.closest("li");[].forEach.call(ul.children,function(l){l.classList.remove("over")});if(!t||t===cur)return;t.classList.add("over");var r=t.getBoundingClientRect();if(e.clientY<r.top+r.height/2)ul.insertBefore(cur,t);else ul.insertBefore(cur,t.nextSibling)});
  ul.addEventListener("drop",function(e){e.preventDefault();ser()});
  ser();
});
</script>
JS;
  echo '</div>';
}
