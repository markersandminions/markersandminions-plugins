<?php
if(!defined('ABSPATH'))exit;
/* ===== Thinking Space > Content: edit the course, Video Library, planning clips, built-in strategies, badges, quiz, checklist and wording ===== */

function mmtsm_content_secs(){return array(
  'course'=>array('Course','Fitting It All In: the title, description, modules and lessons.'),
  'library'=>array('Videos by section','Teaching in Action lessons, quick coaching answers and the Ask Toluca answered questions.'),
  'clips'=>array('Planning clips','The short planning clips. Content &gt; Paths decides which ones go in each path.'),
  'strats'=>array('Built-in strategies','The 19 strategies that came with The Thinking Space. Strategies you add yourself are under Your strategies.'),
  'badges'=>array('Badges','The name and the how-to-earn line of each badge.'),
  'quiz'=>array('Start quiz','The two "Not sure where to start?" questions on Home and the four first steps they lead to.'),
  'checklist'=>array('First two weeks','The six steps on the Home checklist.'),
  'words'=>array('Wording','Headings, menu names, the footer and other wording members see.'),
);}

function mmtsm_page_content(){
  if(!current_user_can('manage_options'))return;
  $secs=mmtsm_content_secs();$sec=isset($_GET['sec'])&&isset($secs[$_GET['sec']])?sanitize_key($_GET['sec']):'course';
  $map=array('course'=>'course','strats'=>'strats','badges'=>'badges','quiz'=>'quiz','checklist'=>'checklist','words'=>'words');
  $msg='';$err='';
  if(isset($_POST['mmtsm_csave'])&&check_admin_referer('mmtsm_content')){
    $P=wp_unslash($_POST);
    if($sec==='library'){
      $e1=mmtsm_c_save('ex',array_values((array)($P['ex']??array())));$e2=mmtsm_c_save('qa',array_values((array)($P['qa']??array())));$e4=mmtsm_c_save('aq',array_values((array)($P['aq']??array())));$e3=mmtsm_c_save('library',(array)($P['lib']??array()));
      $err=trim($e1.' '.$e2.' '.$e3.' '.$e4);
    }elseif($sec==='clips'){$err=mmtsm_c_save('pl',array_values((array)($P['pl']??array())));}
    elseif($sec==='course'){$c=(array)($P['c']??array());$c['mods']=array_values(array_map(function($m){$m=(array)$m;$m['l']=array_values((array)($m['l']??array()));return $m;},(array)($c['mods']??array())));$err=mmtsm_c_save('course',$c);}
    elseif($sec==='strats'){
      $in=array();foreach((array)($P['s']??array()) as $r){$r=(array)$r;$id=(string)($r['id']??'');if($id==='')continue;
        foreach(array('mats','prep') as $f)$r[$f]=preg_split('/\r?\n/',(string)($r[$f]??''));
        $r['run']=array_values(array_map(function($x){$x=(array)$x;return array($x[0]??'',$x[1]??'',$x[2]??'');},(array)($r['run']??array())));
        $in[$id]=$r;}
      $err=mmtsm_c_save('strats',$in);
    }elseif($sec==='words'){$d=mmtsm_cdef();$in=array();foreach((array)($d['words']??array()) as $i=>$w){$in[$w[0]]=$P['w'][$i]??'';}$err=mmtsm_c_save('words',$in);}
    elseif($sec==='badges'){$d=mmtsm_cdef();$in=array();foreach((array)($d['badges']??array()) as $i=>$b){$in[$b['id']]=(array)($P['b'][$i]??array());}$err=mmtsm_c_save('badges',$in);}
    elseif($sec==='quiz'){$err=mmtsm_c_save('quiz',array('q'=>(array)($P['q']??array()),'r'=>(array)($P['r']??array()),'fw'=>$P['fw']??''));}
    elseif($sec==='checklist'){$err=mmtsm_c_save('checklist',array_values((array)($P['cl']??array())));}
    if(!$err)$msg='Saved. Members see this the next time they open The Thinking Space.';
  }
  if(isset($_POST['mmtsm_creset'])&&check_admin_referer('mmtsm_content')){
    $list=$sec==='library'?array('ex','qa','aq','library'):($sec==='clips'?array('pl'):array($map[$sec]??$sec));
    foreach($list as $x)mmtsm_c_reset($x);
    $msg='Put back the original.';
  }
  echo '<div class="wrap mmc"><h1>Content</h1><p>Everything here used to need a plugin update to change. Now you change it here and press Save. Nothing is ever deleted: anything you hide stays saved, so members keep their progress and comments if you show it again.</p>';
  echo '<style>.mmc .msub{display:flex;gap:6px;flex-wrap:wrap;margin:14px 0 18px}.mmc .msub a{padding:8px 14px;border-radius:999px;background:#fff;text-decoration:none;color:#397E83;font-weight:600;box-shadow:0 1px 6px rgba(31,42,42,.06)}.mmc .msub a.on{background:#397E83;color:#fff}
.mmc .crow2{display:grid;grid-template-columns:28px minmax(0,1fr) 90px 120px 70px;gap:8px;align-items:center;padding:6px 0;border-bottom:1px solid #EEF3F2}.mmc .crow2.off input[type=text]{opacity:.5}
.mmc .crow2 input[type=text],.mmc .crow2 input[type=number]{width:100%}.mmc .ck{font-size:13px;color:#4b5a5a;white-space:nowrap}.mmc .mv{display:flex;gap:2px}.mmc .mv button{padding:0 6px;min-height:26px;line-height:24px}
.mmc .lbl{display:block;font-weight:600;margin:10px 0 4px}.mmc textarea,.mmc .wide{width:100%;max-width:760px}.mmc .hint{color:#6b7b7b;font-size:13px}.mmc .sticky{position:sticky;bottom:0;background:#F4F9F8;padding:12px 0;z-index:5}
.mmc .step{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,2fr) 80px;gap:8px;margin:4px 0}</style>';
  echo '<div class="msub">';foreach($secs as $k=>$v)echo '<a class="'.($k===$sec?'on':'').'" href="'.mmtsm_aurl('mmtsm_content',array('sec'=>$k)).'">'.esc_html($v[0]).'</a>';echo '</div>';
  if($msg)echo '<div class="updated"><p>'.esc_html($msg).'</p></div>';
  if($err)echo '<div class="notice notice-error"><p>'.esc_html($err).'</p></div>';
  echo '<p class="hint">'.esc_html($secs[$sec][1]).'</p>';
  echo '<form method="post" id="mmcf">';wp_nonce_field('mmtsm_content');
  $fn='mmtsm_cform_'.$sec;$fn();
  echo '<div class="sticky"><button class="button button-primary button-hero" name="mmtsm_csave" value="1">Save</button> <button class="button" name="mmtsm_creset" value="1" formnovalidate onclick="return confirm(\'Put this section back to how it came with the plugin? Your changes here will be removed.\')">Put back the original</button></div></form>';
  mmtsm_cform_js();
  echo '</div>';
}
/* one lesson or video row: key, title, minutes, hidden, move buttons */
function mmtsm_crow($name,$it){
  $off=!empty($it['hide']);
  return '<div class="crow2'.($off?' off':'').'"><span class="mv"><button type="button" class="button" data-mv="up" title="Move up">&uarr;</button></span><input type="text" name="'.$name.'[t]" value="'.esc_attr($it['t']).'" placeholder="Title"><input type="hidden" name="'.$name.'[k]" value="'.esc_attr($it['k']).'">'
    .'<label class="ck"><input type="number" min="0" max="600" name="'.$name.'[m]" value="'.(int)$it['m'].'" style="width:64px"> min</label>'
    .'<label class="ck"><input type="checkbox" name="'.$name.'[hide]" value="1" '.checked($off,true,false).'> Hidden</label>'
    .(isset($it['hint'])?'<input type="hidden" name="'.$name.'[hint]" value="'.esc_attr($it['hint']).'">':'<span></span>').'</div>';
}
function mmtsm_cform_course(){
  $c=mmtsm_catalog()['course'];
  echo '<div class="mc"><label class="lbl">Course title</label><input type="text" class="wide" name="c[t]" value="'.esc_attr($c['t']).'"><label class="lbl">Description</label><textarea name="c[d]" rows="2">'.esc_textarea($c['d']??'').'</textarea><p class="hint">Only annual members can open the course. A lesson\'s video is matched under Content &gt; Videos.</p></div>';
  echo '<div id="mods">';
  foreach($c['mods'] as $mi=>$m){
    echo '<div class="mc" data-mod="'.$mi.'"><label class="lbl">Module '.($mi+1).' title</label><input type="text" class="wide" name="c[mods]['.$mi.'][t]" value="'.esc_attr($m['t']).'"><div class="rows" data-base="c[mods]['.$mi.'][l]">';
    foreach($m['l'] as $li=>$l)echo mmtsm_crow('c[mods]['.$mi.'][l]['.$li.']',$l);
    echo '</div><p><button type="button" class="button" data-add="c">Add a lesson to this module</button></p></div>';
  }
  echo '</div><p><button type="button" class="button" id="addmod">Add a module</button></p>';
}
function mmtsm_cform_items($g,$title,$prefix){
  $items=array();foreach(mmtsm_catalog()['groups'] as $gg){if($gg['id']===$g)$items=$gg['items'];}
  echo '<div class="mc"><h3>'.esc_html($title).'</h3><div class="rows" data-base="'.$g.'">';
  foreach($items as $i=>$it){$it['hint']=$it['hint']??$it['t'];echo mmtsm_crow($g.'['.$i.']',$it);}
  echo '</div><p><button type="button" class="button" data-add="'.$prefix.'">Add one</button> <span class="hint">After you add one, match its video under Content &gt; Videos.</span></p></div>';
}
function mmtsm_cform_library(){
  $L=mmtsm_content_for_app()['library'];
  foreach(array('ex'=>'Teaching in Action') as $k=>$lab){
    echo '<div class="mc"><label class="lbl">'.esc_html($lab).': button name</label><input type="text" name="lib['.$k.'][t]" value="'.esc_attr($L[$k]['t']??'').'"><label class="lbl">Line under the buttons</label><textarea name="lib['.$k.'][d]" rows="2">'.esc_textarea($L[$k]['d']??'').'</textarea></div>';
  }
  mmtsm_cform_items('ex','Teaching in Action lessons','ex');mmtsm_cform_items('qa','Quick coaching Q+A (a Q+A with a type shows in Teaching Strategies, one without a type shows with the Workshops)','qa');mmtsm_cform_items('aq','Ask Toluca: answered questions (members only see one once its video is matched)','aq');
  echo '<p class="hint">Types (Reading Comprehension, Writing and so on) are set under Content &gt; Video types. The order is set under Content &gt; Order.</p>';
}
function mmtsm_cform_clips(){mmtsm_cform_items('pl','Planning clips','pl');echo '<p class="hint">To change which clips a path shows, or their order, go to Content &gt; Paths.</p>';}
function mmtsm_cform_strats(){
  $d=mmtsm_cdef();$cats=(array)($d['cats']??array());
  foreach(mmtsm_content_for_app()['strats'] as $i=>$s){
    $p='s['.$i.']';
    echo '<details class="mdet"><summary>'.esc_html($s['n']).($s['hide']?' <span class="mchip warn">Hidden</span>':'').($s['n']!==$s['id']?' <span class="mchip">was '.esc_html($s['id']).'</span>':'').'</summary><div style="padding:0 20px 16px"><input type="hidden" name="'.$p.'[id]" value="'.esc_attr($s['id']).'">';
    echo '<p><label><input type="checkbox" name="'.$p.'[hide]" value="1" '.checked($s['hide'],true,false).'> Hide this strategy from members</label></p>';
    echo '<label class="lbl">Name</label><input type="text" class="wide" name="'.$p.'[n]" value="'.esc_attr($s['n']).'">';
    echo '<label class="lbl">One-line summary</label><input type="text" class="wide" name="'.$p.'[line]" value="'.esc_attr($s['line']).'">';
    echo '<label class="lbl">Type</label><select name="'.$p.'[cat]">';foreach($cats as $c)echo '<option'.selected($s['cat'],$c,false).'>'.esc_html($c).'</option>';echo '</select>';
    echo '<label class="lbl">Best for</label><input type="text" class="wide" name="'.$p.'[best]" value="'.esc_attr($s['best']).'">';
    echo '<label class="lbl">Who does it</label><input type="text" class="wide" name="'.$p.'[group]" value="'.esc_attr($s['group']).'">';
    echo '<label class="lbl">Total minutes</label><input type="number" min="1" max="180" name="'.$p.'[mins]" value="'.(int)$s['mins'].'" style="width:90px">';
    echo '<label class="lbl">Materials (one per line)</label><textarea name="'.$p.'[mats]" rows="3">'.esc_textarea(implode("\n",(array)$s['mats'])).'</textarea>';
    echo '<label class="lbl">Get ready (one per line)</label><textarea name="'.$p.'[prep]" rows="3">'.esc_textarea(implode("\n",(array)$s['prep'])).'</textarea>';
    echo '<label class="lbl">Steps</label><p class="hint">Step title, what happens, and minutes. The minutes are shared out to fit the time a member picks. Leave a title empty to remove that step.</p>';
    $run=(array)$s['run'];for($j=0;$j<max(8,count($run));$j++){$r=$run[$j]??array('','','');echo '<div class="step"><input type="text" name="'.$p.'[run]['.$j.'][0]" value="'.esc_attr($r[0]).'" placeholder="Step title"><input type="text" name="'.$p.'[run]['.$j.'][1]" value="'.esc_attr($r[1]).'" placeholder="What happens"><input type="number" min="1" max="120" name="'.$p.'[run]['.$j.'][2]" value="'.esc_attr($r[2]).'" placeholder="min"></div>';}
    foreach(array('say'=>'What we say','look'=>'Look for','slip'=>'If it goes sideways','hands'=>'Make it more hands-on') as $f=>$lab)echo '<label class="lbl">'.$lab.'</label><textarea name="'.$p.'['.$f.']" rows="2">'.esc_textarea($s[$f]).'</textarea>';
    echo '</div></details>';
  }
  echo '<p class="hint">Renaming a strategy keeps it linked everywhere it is used, including collections and members\' saved plans.</p>';
}
function mmtsm_cform_badges(){
  echo '<div class="mc"><p class="hint">What earns each badge stays the same. You can change what it is called and how it is described.</p>';
  foreach(mmtsm_content_for_app()['badges'] as $i=>$b)echo '<div class="step" style="grid-template-columns:minmax(0,1fr) minmax(0,2fr)"><input type="text" name="b['.$i.'][n]" value="'.esc_attr($b['n']).'"><input type="text" name="b['.$i.'][how]" value="'.esc_attr($b['how']).'"></div>';
  echo '</div>';
}
function mmtsm_cform_quiz(){
  $q=mmtsm_content_for_app()['quiz'];
  foreach($q['q'] as $i=>$x){echo '<div class="mc"><label class="lbl">Question '.($i+1).'</label><input type="text" class="wide" name="q['.$i.'][q]" value="'.esc_attr($x['q']).'"><label class="lbl">Answers</label>';foreach($x['o'] as $j=>$o)echo '<p><input type="text" class="wide" name="q['.$i.'][o]['.$j.']" value="'.esc_attr($o).'"></p>';echo '</div>';}
  $leads=array('Answer 1 to question 1 (opens the first workshop)','Answer 2 to question 1 (opens the planning clips)','Answer 3 to question 1 (opens the second workshop)','Answer 4 to question 1 (opens Strategies)');
  foreach($q['r'] as $i=>$r){echo '<div class="mc"><h3>First step for '.esc_html($leads[$i]??('answer '.($i+1))).'</h3><label class="lbl">Heading</label><input type="text" class="wide" name="r['.$i.'][t]" value="'.esc_attr($r['t']).'"><label class="lbl">Why</label><textarea name="r['.$i.'][why]" rows="2">'.esc_textarea($r['why']).'</textarea><label class="lbl">Button</label><input type="text" name="r['.$i.'][b]" value="'.esc_attr($r['b']).'"></div>';}
  echo '<div class="mc"><label class="lbl">Extra line when someone says the framework is brand new to them</label><textarea name="fw" rows="2">'.esc_textarea($q['fw']).'</textarea></div>';
}
function mmtsm_cform_checklist(){
  echo '<div class="mc"><p class="hint">What each step opens stays the same. You can change the day label and the wording.</p>';
  foreach(mmtsm_content_for_app()['checklist'] as $i=>$c)echo '<div class="step" style="grid-template-columns:110px minmax(0,1fr)"><input type="text" name="cl['.$i.'][d]" value="'.esc_attr($c['d']).'"><input type="text" name="cl['.$i.'][t]" value="'.esc_attr($c['t']).'"></div>';
  echo '</div>';
}
function mmtsm_cform_words(){
  $d=mmtsm_cdef();$cur=mmtsm_words();
  echo '<div class="mc"><p class="hint">Leave a box as it is to keep the original. Clear a box and save to go back to the original wording for that line.</p>';
  foreach((array)($d['words']??array()) as $i=>$w){$v=$cur[$w[0]];echo '<label class="lbl">'.esc_html($w[1]).'</label>'.($w[3]?'<textarea name="w['.$i.']" rows="2">'.esc_textarea($v).'</textarea>':'<input type="text" class="wide" name="w['.$i.']" value="'.esc_attr($v).'">');}
  echo '</div>';
}
function mmtsm_cform_js(){
  echo '<script>(function(){var f=document.getElementById("mmcf");if(!f)return;var dirty=false;f.addEventListener("input",function(){dirty=true});f.addEventListener("submit",function(){dirty=false});window.addEventListener("beforeunload",function(e){if(dirty){e.preventDefault();e.returnValue=""}});
function nk(p){return p+":n"+Date.now().toString(36)+Math.floor(Math.random()*36).toString(36)}
function row(base,i,key,hint){var n=base+"["+i+"]";var d=document.createElement("div");d.className="crow2";d.innerHTML="<span class=\\"mv\\"><button type=\\"button\\" class=\\"button\\" data-mv=\\"up\\" title=\\"Move up\\">&uarr;</button></span><input type=\\"text\\" placeholder=\\"Title\\"><input type=\\"hidden\\"><label class=\\"ck\\"><input type=\\"number\\" min=\\"0\\" max=\\"600\\" value=\\"0\\" style=\\"width:64px\\"> min</label><label class=\\"ck\\"><input type=\\"checkbox\\" value=\\"1\\"> Hidden</label><span></span>";var ins=d.querySelectorAll("input");ins[0].name=n+"[t]";ins[1].name=n+"[k]";ins[1].value=key;ins[2].name=n+"[m]";ins[3].name=n+"[hide]";return d}
function nextIdx(rows){var m=-1;rows.querySelectorAll("input[name$=\\"[k]\\"]").forEach(function(x){var r=/\\[(\\d+)\\]\\[k\\]$/.exec(x.name);if(r)m=Math.max(m,+r[1])});return m+1}
f.addEventListener("click",function(e){var b=e.target.closest("button");if(!b)return;
 if(b.dataset.mv==="up"){var r=b.closest(".crow2"),p=r.previousElementSibling;if(p)r.parentNode.insertBefore(r,p);dirty=true;return}
 if(b.dataset.add){var box=b.closest(".mc").querySelector(".rows");var rr=row(box.dataset.base,nextIdx(box),nk(b.dataset.add));box.appendChild(rr);rr.querySelector("input[type=text]").focus();dirty=true;return}
});
var am=document.getElementById("addmod");if(am)am.addEventListener("click",function(){var mods=document.getElementById("mods"),mi=mods.querySelectorAll("[data-mod]").length;while(document.querySelector("[name=\\"c[mods]["+mi+"][t]\\"]"))mi++;var d=document.createElement("div");d.className="mc";d.dataset.mod=mi;d.innerHTML="<label class=\\"lbl\\">New module title</label><input type=\\"text\\" class=\\"wide\\"><div class=\\"rows\\"></div><p><button type=\\"button\\" class=\\"button\\" data-add=\\"c\\">Add a lesson to this module</button></p>";d.querySelector("input").name="c[mods]["+mi+"][t]";var rows=d.querySelector(".rows");rows.dataset.base="c[mods]["+mi+"][l]";rows.appendChild(row(rows.dataset.base,0,nk("c")));mods.appendChild(d);d.querySelector("input").focus();dirty=true});
f.addEventListener("change",function(e){if(e.target.type==="checkbox"&&e.target.name.slice(-6)==="[hide]"){var r=e.target.closest(".crow2");if(r)r.classList.toggle("off",e.target.checked)}});
})();</script>';
}
