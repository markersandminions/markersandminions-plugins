<?php
if(!defined('ABSPATH'))exit;
/* Captions: transcribe in the browser, save the transcript, send captions to Bunny (free). */
function mmtsm_bunny_req($method,$path,$body=null){
  $key=get_option('mmtsm_bunny_key');if(!$key)return new WP_Error('nokey','Save your Bunny API key under Settings first.');
  $a=array('method'=>$method,'timeout'=>60,'headers'=>array('AccessKey'=>$key,'accept'=>'application/json','content-type'=>'application/json'));
  if($body!==null)$a['body']=wp_json_encode($body);
  $r=wp_remote_request('https://video.bunnycdn.com/library/'.rawurlencode(mmtsm_lib()).$path,$a);
  if(is_wp_error($r))return $r;
  $c=wp_remote_retrieve_response_code($r);
  if($c<200||$c>=300)return new WP_Error('bunny','Bunny answered with error '.$c.'.');
  return true;
}
function mmtsm_tx_all(){$t=get_option('mmtsm_tx',array());return is_array($t)?$t:array();}
add_action('wp_ajax_mmtsm_tx_save',function(){
  if(!current_user_can('manage_options'))wp_send_json_error('No access',403);
  check_ajax_referer('mmtsm_tx','n');
  $g=preg_replace('/[^a-zA-Z0-9\-]/','',wp_unslash($_POST['g']??''));
  $vtt=(string)wp_unslash($_POST['vtt']??'');
  if($g===''||strpos($vtt,'WEBVTT')!==0)wp_send_json_error('That transcript did not come through. Try again.');
  if(strlen($vtt)>1500000)wp_send_json_error('That transcript is too large.');
  $txt=trim(preg_replace('/\s+/',' ',preg_replace('/^\d+:\d\d[:.\d]* --> .*$|^WEBVTT.*$/m','',$vtt)));
  $all=mmtsm_tx_all();$all[$g]=array('vtt'=>$vtt,'text'=>$txt,'at'=>time());update_option('mmtsm_tx',$all,false);
  $r=mmtsm_bunny_req('POST','/videos/'.$g.'/captions/en',array('srclang'=>'en','label'=>'English','captionsFile'=>base64_encode($vtt)));
  delete_transient('mmtsm_bunny');
  if(is_wp_error($r))wp_send_json_error('Saved here, but Bunny did not take it: '.$r->get_error_message());
  wp_send_json_success('Saved. Captions are on the video in Bunny and members will see a CC button.');
});
add_action('wp_ajax_mmtsm_tx_get',function(){
  if(!current_user_can('manage_options'))wp_send_json_error('No access',403);
  check_ajax_referer('mmtsm_tx','n');
  $g=preg_replace('/[^a-zA-Z0-9\-]/','',wp_unslash($_GET['g']??''));$a=mmtsm_tx_all();
  wp_send_json_success($a[$g]['vtt']??'');
});
add_action('wp_ajax_mmtsm_tx_del',function(){
  if(!current_user_can('manage_options'))wp_send_json_error('No access',403);
  check_ajax_referer('mmtsm_tx','n');
  $g=preg_replace('/[^a-zA-Z0-9\-]/','',wp_unslash($_POST['g']??''));$a=mmtsm_tx_all();unset($a[$g]);update_option('mmtsm_tx',$a,false);
  mmtsm_bunny_req('DELETE','/videos/'.$g.'/captions/en');delete_transient('mmtsm_bunny');
  wp_send_json_success('Removed.');
});
function mmtsm_page_captions(){
  $videos=mmtsm_bunny_list(isset($_GET['refresh']));
  echo '<div class="wrap"><h1>Captions</h1>';
  if(is_wp_error($videos)){echo '<div class="mc"><h3>Bunny is not connected yet</h3><p>'.esc_html($videos->get_error_message()).'</p><a class="button button-primary" href="'.mmtsm_aurl('mmtsm').'">Go to Settings</a></div></div>';return;}
  $tx=mmtsm_tx_all();$n=wp_create_nonce('mmtsm_tx');
  $vj=array();foreach($videos as $v)$vj[]=array('g'=>$v['guid'],'t'=>$v['title'],'l'=>(int)$v['len'],'c'=>(int)($v['cap']??0),'h'=>isset($tx[$v['guid']])?1:0);
  echo '<div class="mc"><p style="margin:0">Make captions for a video for free, with no Bunny add-on. Pick the video from Bunny, choose the same video file from your computer, and press Start. The transcribing happens inside this browser tab, so keep the tab open until it finishes. When it is done you can fix any word, then save. Captions go straight onto the video in Bunny and members see a CC button.</p></div>';
  echo '<div class="mc"><h3 style="margin-top:0">Make captions</h3><p><label>Video in Bunny<br><select id="cv" style="min-width:420px"></select></label></p><p><label>The same video file on your computer<br><input type="file" id="cf" accept="video/*,audio/*"></label></p>';
  echo '<p><label>Quality <select id="cq"><option value="Xenova/whisper-base.en">Good (recommended)</option><option value="Xenova/whisper-small.en">Best, slower</option><option value="Xenova/whisper-tiny.en">Fastest</option></select></label></p>';
  echo '<p><button class="button button-primary button-hero" id="cgo">Start</button> <span id="cs" style="margin-left:12px"></span></p><div style="background:#eef3f3;border-radius:8px;height:10px;max-width:520px;overflow:hidden"><div id="cb" style="background:#2f9e9e;height:10px;width:0"></div></div>';
  echo '<p style="margin-top:16px"><label>Or use a caption file you downloaded from YouTube (.vtt, .srt or .txt with times in it). Pick the video above first, choose the file, then press Save.<br><input type="file" id="ci" accept=".vtt,.srt,.txt,text/*"></label></p>';
  echo '<p style="margin-top:16px"><label><b>Transcript</b> (WebVTT, you can edit the words, leave the times)<br><textarea id="ct" rows="14" style="width:100%;font-family:monospace"></textarea></label></p><p><button class="button button-primary" id="csv" disabled>Save and send to Bunny</button> <button class="button" id="cld">Load the saved one</button> <button class="button" id="cdl">Remove captions</button> <span id="cm" style="margin-left:12px"></span></p></div>';
  echo '<div class="mc"><h3 style="margin-top:0">Videos</h3><table class="widefat"><thead><tr><th>Video</th><th>Length</th><th>Captions</th></tr></thead><tbody id="cl"></tbody></table></div>';
  echo '<script>var V='.wp_json_encode($vj).',N='.wp_json_encode($n).',AJ='.wp_json_encode(admin_url('admin-ajax.php')).';</script>';
  echo <<<'JS'
<script type="module">
var $=function(i){return document.getElementById(i)};
function E(s){return String(s==null?"":s).replace(/&/g,"&amp;").replace(/</g,"&lt;")}
function fmt(s){s=Math.round(s);return Math.floor(s/60)+":"+("0"+(s%60)).slice(-2)}
$("cv").innerHTML=V.map(function(v){return '<option value="'+v.g+'">'+E(v.t)+" ("+fmt(v.l)+")"+(v.c||v.h?" - has captions":"")+"</option>"}).join("");
$("cl").innerHTML=V.map(function(v){return "<tr><td>"+E(v.t)+"</td><td>"+fmt(v.l)+"</td><td>"+((v.c||v.h)?"Yes":"<span style='color:#a05'>No</span>")+"</td></tr>"}).join("");
function say(id,t){$(id).textContent=t}
function ts(t){var h=Math.floor(t/3600),m=Math.floor(t%3600/60),s=(t%60).toFixed(3);return ("0"+h).slice(-2)+":"+("0"+m).slice(-2)+":"+(s<10?"0":"")+s}
function toVtt(chunks){
  var out=["WEBVTT",""],cur=null,i=1;
  chunks.forEach(function(c){var tx=(c.text||"").trim();if(!tx)return;var a=c.timestamp[0],b=c.timestamp[1];if(b==null||b<=a)b=a+2;
    out.push(String(i++));out.push(ts(a)+" --> "+ts(b));out.push(tx);out.push("")});
  return out.join("\n");
}
async function audioOf(file){
  var buf=await file.arrayBuffer();
  var ctx=new (window.AudioContext||window.webkitAudioContext)({sampleRate:16000});
  var dec=await ctx.decodeAudioData(buf);
  var n=dec.length,ch=dec.numberOfChannels,out=new Float32Array(n);
  for(var c=0;c<ch;c++){var d=dec.getChannelData(c);for(var i=0;i<n;i++)out[i]+=d[i]/ch}
  ctx.close();return out;
}
var busy=false;
$("cgo").onclick=async function(){
  if(busy)return;var f=$("cf").files[0];if(!f){say("cs","Choose the video file from your computer first.");return}
  busy=true;$("cgo").disabled=true;$("csv").disabled=true;$("cb").style.width="0";
  try{
    say("cs","Reading the audio...");var aud=await audioOf(f);
    var dur=aud.length/16000;
    say("cs","Loading the transcriber (first time downloads about 150 MB, then it is saved in this browser)...");
    var T=await import("https://cdn.jsdelivr.net/npm/@huggingface/transformers@3.3.3");
    var dev="wasm";
    var asr=await T.pipeline("automatic-speech-recognition",$("cq").value,{device:dev,dtype:"q8",progress_callback:function(p){if(p.status==="progress"&&p.progress!=null){$("cb").style.width=Math.round(p.progress)+"%"}}});
    $("cb").style.width="0";say("cs","Transcribing... this runs here, keep this tab open.");
    var t0=Date.now(),chunks=[];
    var SEG=300,OV=8,SR=16000;
    for(var st=0;st<dur;st+=SEG){
      var en=Math.min(dur,st+SEG),s0=Math.max(0,st-OV),e0=Math.min(dur,en+OV);
      var part=aud.subarray(Math.floor(s0*SR),Math.floor(e0*SR));
      var r=await asr(part,{return_timestamps:true,chunk_length_s:30,stride_length_s:5});
      (r.chunks||[]).forEach(function(c){
        var tx=(c.text||"").trim();if(!tx)return;
        var a0=(c.timestamp[0]||0)+s0,b0=(c.timestamp[1]==null?a0+3:c.timestamp[1]+s0);
        if(b0<=a0)b0=a0+3;if(b0>dur+1)b0=dur+1;if(a0>dur)return;
        var mid=(a0+b0)/2;if(mid<st||(mid>=en&&en<dur))return;
        chunks.push({text:tx,timestamp:[a0,b0]});
      });
      var done=en,el=(Date.now()-t0)/1000,left=el/done*(dur-done);
      $("cb").style.width=Math.round(done/dur*100)+"%";
      say("cs","Transcribing... "+fmt(done)+" of "+fmt(dur)+(left>5?", about "+fmt(left)+" left":""));
      $("ct").value=toVtt(chunks);
    }
    chunks.sort(function(x,y){return x.timestamp[0]-y.timestamp[0]});
    function wc(t){return (t.match(/\S+/g)||[]).length}
    function rms(g0,g1){var x=aud.subarray(Math.floor(Math.max(0,g0)*SR),Math.floor(Math.min(dur,g1)*SR)),e=0,n=0;for(var q=0;q<x.length;q+=8){e+=x[q]*x[q];n++}return n?Math.sqrt(e/n):0}
    var WIN=10,found=0,wins=Math.ceil(dur/WIN);
    for(var wi=0;wi<wins;wi++){
      var w0=wi*WIN,w1=Math.min(dur,w0+WIN);if(w1-w0<2)continue;
      var inw=chunks.filter(function(c){var m=(c.timestamp[0]+c.timestamp[1])/2;return m>=w0&&m<w1});
      var have=0;inw.forEach(function(c){have+=wc(c.text)});
      var need=Math.floor((w1-w0)*0.9);
      if(have>=need||rms(w0,w1)<0.004)continue;
      say("cs","Listening again where words may be missing... "+(wi+1)+" of "+wins);
      $("cb").style.width=Math.round((wi+1)/wins*100)+"%";
      var seg=aud.subarray(Math.floor(Math.max(0,w0-0.4)*SR),Math.floor(Math.min(dur,w1+0.4)*SR));
      var r2=await asr(seg,{return_timestamps:false});
      var t2=(r2.text||"").replace(/\s+/g," ").trim();
      if(wc(t2)<2||/^(thank you|thanks for watching|you|bye)[.! ]*$/i.test(t2)||wc(t2)<=have)continue;
      chunks=chunks.filter(function(c){return inw.indexOf(c)<0});
      chunks.push({text:t2,timestamp:[w0,w1]});found++;
    }
    var split=[];
    chunks.sort(function(x,y){return x.timestamp[0]-y.timestamp[0]});
    chunks.forEach(function(c){
      var d=c.timestamp[1]-c.timestamp[0],ws=c.text.match(/\S+/g)||[];
      if(d<=8||ws.length<12){split.push(c);return}
      var k=Math.ceil(d/6),per=Math.ceil(ws.length/k);
      for(var j=0;j<k;j++){var part=ws.slice(j*per,(j+1)*per);if(!part.length)continue;
        split.push({text:part.join(" "),timestamp:[c.timestamp[0]+d*j/k,c.timestamp[0]+d*(j+1)/k]})}
    });
    chunks=split;
    chunks.sort(function(x,y){return x.timestamp[0]-y.timestamp[0]});
    $("ct").value=toVtt(chunks);$("csv").disabled=false;say("cs","Done"+(found?" (re-listened to "+found+" stretches with missing words)":"")+". Read it over, fix any words, then press Save.");
  }catch(e){say("cs","That did not work: "+(e&&e.message?e.message:e)+". Try the Fastest quality, or a smaller file.")}
  busy=false;$("cgo").disabled=false;
};
function post(a,d,cb){var fd=new FormData();fd.append("action",a);fd.append("n",N);for(var k in d)fd.append(k,d[k]);fetch(AJ,{method:"POST",body:fd,credentials:"same-origin"}).then(function(r){return r.json()}).then(cb).catch(function(){say("cm","Could not reach the site. Try again.")})}
$("csv").onclick=function(){say("cm","Saving...");post("mmtsm_tx_save",{g:$("cv").value,vtt:$("ct").value},function(j){say("cm",j.data)})};
$("cdl").onclick=function(){if(!confirm("Remove the captions from this video?"))return;post("mmtsm_tx_del",{g:$("cv").value},function(j){say("cm",j.data)})};
$("ci").onchange=function(){var f=this.files[0];if(!f)return;var rd=new FileReader();rd.onload=function(){
  var t=String(rd.result||"").replace(/^\uFEFF/,"").replace(/\r\n?/g,"\n").trim();
  if(t.indexOf("WEBVTT")!==0){t="WEBVTT\n\n"+t.replace(/(\d\d:\d\d:\d\d),(\d{3})/g,"$1.$2")}
  if(!/-->/.test(t)){say("cm","That file does not look like a caption file.");return}
  $("ct").value=t+"\n";$("csv").disabled=false;say("cm","Loaded "+f.name+". Check the video above is the right one, then press Save.")};rd.readAsText(f)};
$("cld").onclick=function(){fetch(AJ+"?action=mmtsm_tx_get&n="+N+"&g="+encodeURIComponent($("cv").value),{credentials:"same-origin"}).then(function(r){return r.json()}).then(function(j){$("ct").value=j.data||"";$("csv").disabled=!j.data;say("cm",j.data?"Loaded.":"Nothing saved for this video yet.")})};
</script></div>
JS;
  echo '</div>';
}
