<?php
if(!defined('ABSPATH'))exit;
/* =====================================================================
   0.18.0 Content: everything that used to be typed into the plugin's code
   (course, Video Library lessons, planning clips, the 19 built-in strategies,
   badges, the start quiz, the first two weeks checklist and the wording)
   now has its defaults in content-data.php and catalog.php, and every change
   made under Thinking Space > Content is saved in the database:
     mmtsm_catalog_edit  course, ex (exemplar lessons), qa (quick coaching), pl (planning clips)
     mmtsm_content       strats, badges, quiz, checklist, library, words
   Nothing saved here ever needs a plugin update. "Put back the original" removes the saved copy.
   ===================================================================== */

function mmtsm_read_guarded($file){
  $s=(string)@file_get_contents($file);
  if(strpos($s,'<?php')===0){$q=strpos($s,'?>');if($q!==false)$s=substr($s,$q+2);}
  $j=json_decode($s,true);return is_array($j)?$j:array();
}
function mmtsm_cdef(){static $d=null;if($d===null)$d=mmtsm_read_guarded(MMTSM_DIR.'content-data.php');return $d;}
function mmtsm_cedit(){$e=get_option('mmtsm_content',array());return is_array($e)?$e:array();}
function mmtsm_catedit(){$e=get_option('mmtsm_catalog_edit',array());return is_array($e)?$e:array();}

/* The words a member sees, with your saved changes on top of the defaults: key => text */
function mmtsm_words(){
  $out=array();$e=mmtsm_cedit();$w=(isset($e['words'])&&is_array($e['words']))?$e['words']:array();
  foreach((array)(mmtsm_cdef()['words']??array()) as $r){$k=$r[0];$out[$k]=(isset($w[$k])&&$w[$k]!=='')?$w[$k]:$r[2];}
  return $out;
}
/* Everything the member page needs, defaults merged with your saved changes. */
function mmtsm_content_for_app(){
  $d=mmtsm_cdef();$e=mmtsm_cedit();
  $strats=array();$so=(isset($e['strats'])&&is_array($e['strats']))?$e['strats']:array();
  foreach((array)($d['strats']??array()) as $s){
    $o=(isset($so[$s['id']])&&is_array($so[$s['id']]))?$so[$s['id']]:array();
    foreach(array('n','line','best','group','mins','mats','prep','run','say','look','slip','hands','cat','hide') as $f){if(array_key_exists($f,$o))$s[$f]=$o[$f];}
    $s['hide']=!empty($s['hide']);$strats[]=$s;
  }
  $badges=array();$bo=(isset($e['badges'])&&is_array($e['badges']))?$e['badges']:array();
  foreach((array)($d['badges']??array()) as $b){if(isset($bo[$b['id']])&&is_array($bo[$b['id']])){foreach(array('n','how') as $f){if(!empty($bo[$b['id']][$f]))$b[$f]=$bo[$b['id']][$f];}}$badges[]=$b;}
  $quiz=(isset($e['quiz'])&&is_array($e['quiz']))?$e['quiz']:($d['quiz']??array());
  $check=(isset($e['checklist'])&&is_array($e['checklist']))?$e['checklist']:($d['checklist']??array());
  $lib=(isset($e['library'])&&is_array($e['library']))?$e['library']:($d['library']??array());
  return array('strats'=>$strats,'badges'=>$badges,'quiz'=>$quiz,'checklist'=>$check,'library'=>$lib,'words'=>mmtsm_words());
}
/* The order things were in before 0.18.0, used once to move each member's saved progress onto the new permanent keys. */
function mmtsm_legacy_keys(){
  $c=mmtsm_catalog_default();$o=array('course'=>array(),'ex'=>array(),'qa'=>array());
  foreach(($c['course']['mods']??array()) as $m){foreach($m['l'] as $l)$o['course'][]=$l['k'];}
  foreach(($c['groups']??array()) as $g){if(isset($o[$g['id']])&&$g['id']!=='course'){foreach($g['items'] as $it)$o[$g['id']][]=$it['k'];}}
  return $o;
}

/* ---------- saving: every field is cleaned to plain text ---------- */
function mmtsm_c_txt($v,$max=300){return mb_substr(sanitize_text_field((string)$v),0,$max);}
function mmtsm_c_area($v,$max=3000){return mb_substr(sanitize_textarea_field((string)$v),0,$max);}
function mmtsm_c_lines($v,$max=30){$o=array();foreach((array)$v as $x){$x=mmtsm_c_txt($x,400);if($x!=='')$o[]=$x;if(count($o)>=$max)break;}return $o;}
function mmtsm_c_key($k,$prefix){$k=(string)$k;return preg_match('/^'.preg_quote($prefix,'/').':[a-z0-9:]{1,24}$/',$k)?$k:'';}
function mmtsm_c_clean_items($items,$prefix){
  $out=array();$seen=array();
  foreach((array)$items as $it){
    if(!is_array($it))continue;$k=mmtsm_c_key($it['k']??'',$prefix);if($k===''||isset($seen[$k]))continue;$seen[$k]=1;
    $t=mmtsm_c_txt($it['t']??'',200);if($t==='')continue;
    $out[]=array('k'=>$k,'t'=>$t,'m'=>max(0,min(600,(int)($it['m']??0))),'hint'=>mmtsm_c_txt(($it['hint']??'')?:$t,200),'hide'=>empty($it['hide'])?0:1);
  }
  return $out;
}
function mmtsm_c_clean_course($c){
  if(!is_array($c))return null;
  $o=array('t'=>mmtsm_c_txt($c['t']??'',200),'d'=>mmtsm_c_area($c['d']??'',600),'mods'=>array());$seen=array();
  foreach((array)($c['mods']??array()) as $m){
    if(!is_array($m))continue;$mm=array('t'=>mmtsm_c_txt($m['t']??'',200),'l'=>array());
    foreach((array)($m['l']??array()) as $l){
      if(!is_array($l))continue;$k=mmtsm_c_key($l['k']??'','c');if($k===''||isset($seen[$k]))continue;$seen[$k]=1;
      $t=mmtsm_c_txt($l['t']??'',200);if($t==='')continue;
      $mm['l'][]=array('k'=>$k,'t'=>$t,'m'=>max(0,min(600,(int)($l['m']??0))),'hide'=>empty($l['hide'])?0:1);
    }
    if($mm['t']!==''||$mm['l'])$o['mods'][]=$mm;
  }
  return ($o['t']!==''&&$o['mods'])?$o:null;
}
function mmtsm_c_clean_strats($in){
  $d=mmtsm_cdef();$cats=(array)($d['cats']??array());$ids=array();foreach((array)($d['strats']??array()) as $s)$ids[$s['id']]=$s;
  $out=array();
  foreach((array)$in as $id=>$s){
    if(!isset($ids[$id])||!is_array($s))continue;
    $run=array();foreach((array)($s['run']??array()) as $r){if(!is_array($r))continue;$t=mmtsm_c_txt($r[0]??'',150);if($t==='')continue;$run[]=array($t,mmtsm_c_area($r[1]??'',800),max(1,min(120,(int)($r[2]??1))));if(count($run)>=10)break;}
    $n=mmtsm_c_txt($s['n']??'',120);
    $row=array('n'=>$n!==''?$n:$ids[$id]['n'],'line'=>mmtsm_c_txt($s['line']??'',300),'best'=>mmtsm_c_txt($s['best']??'',200),'group'=>mmtsm_c_txt($s['group']??'',120),
      'mins'=>max(1,min(180,(int)($s['mins']??$ids[$id]['mins']))),'mats'=>mmtsm_c_lines($s['mats']??array()),'prep'=>mmtsm_c_lines($s['prep']??array()),
      'run'=>$run?:$ids[$id]['run'],'say'=>mmtsm_c_area($s['say']??''),'look'=>mmtsm_c_area($s['look']??''),'slip'=>mmtsm_c_area($s['slip']??''),'hands'=>mmtsm_c_area($s['hands']??''),
      'cat'=>in_array(($s['cat']??''),$cats,true)?$s['cat']:$ids[$id]['cat'],'hide'=>empty($s['hide'])?0:1);
    /* keep only what differs from the default, so later default fixes still reach unchanged strategies */
    $diff=array();foreach($row as $f=>$v){$dv=$f==='hide'?0:($ids[$id][$f]??null);if($v!==$dv&&!($f==='mins'&&(int)$v===(int)$dv))$diff[$f]=$v;}
    if($diff)$out[$id]=$diff;
  }
  return $out;
}
function mmtsm_c_save($sec,$val){
  $d=mmtsm_cdef();$e=mmtsm_cedit();$ce=mmtsm_catedit();
  switch($sec){
    case 'course':$c=mmtsm_c_clean_course($val);if(!$c)return 'The course needs a title and at least one module with a lesson.';$ce['course']=$c;update_option('mmtsm_catalog_edit',$ce,false);return '';
    case 'ex':case 'qa':case 'pl':case 'aq':$ce[$sec]=mmtsm_c_clean_items($val,$sec);update_option('mmtsm_catalog_edit',$ce,false);return '';
    case 'strats':$e['strats']=mmtsm_c_clean_strats($val);break;
    case 'badges':$o=array();foreach((array)($d['badges']??array()) as $b){$x=(array)($val[$b['id']]??array());$n=mmtsm_c_txt($x['n']??'',60);$h=mmtsm_c_txt($x['how']??'',160);$r=array();if($n!==''&&$n!==$b['n'])$r['n']=$n;if($h!==''&&$h!==$b['how'])$r['how']=$h;if($r)$o[$b['id']]=$r;}$e['badges']=$o;break;
    case 'quiz':
      $dq=$d['quiz'];$q=array();foreach($dq['q'] as $i=>$dqq){$x=(array)(($val['q'][$i])??array());$opts=array();foreach($dqq['o'] as $j=>$do){$t=mmtsm_c_txt($x['o'][$j]??'',150);$opts[]=$t!==''?$t:$do;}$t=mmtsm_c_txt($x['q']??'',200);$q[]=array('q'=>$t!==''?$t:$dqq['q'],'o'=>$opts);}
      $r=array();foreach($dq['r'] as $i=>$dr){$x=(array)(($val['r'][$i])??array());$r[]=array('t'=>mmtsm_c_txt($x['t']??'',150)?:$dr['t'],'why'=>mmtsm_c_area($x['why']??'',400)?:$dr['why'],'b'=>mmtsm_c_txt($x['b']??'',60)?:$dr['b']);}
      $e['quiz']=array('q'=>$q,'r'=>$r,'fw'=>mmtsm_c_area($val['fw']??'',400)?:$dq['fw']);break;
    case 'checklist':$o=array();foreach($d['checklist'] as $i=>$dc){$x=(array)($val[$i]??array());$o[]=array('d'=>mmtsm_c_txt($x['d']??'',30)?:$dc['d'],'t'=>mmtsm_c_txt($x['t']??'',150)?:$dc['t']);}$e['checklist']=$o;break;
    case 'library':$o=array();foreach(array('ex','qa') as $k){$x=(array)($val[$k]??array());$o[$k]=array('t'=>mmtsm_c_txt($x['t']??'',80)?:$d['library'][$k]['t'],'d'=>mmtsm_c_area($x['d']??'',400)?:$d['library'][$k]['d']);}$e['library']=$o;break;
    case 'words':$o=array();foreach((array)($d['words']??array()) as $w){$v=$w[3]?mmtsm_c_area($val[$w[0]]??'',1500):mmtsm_c_txt($val[$w[0]]??'',300);if($v!==''&&$v!==$w[2])$o[$w[0]]=$v;}$e['words']=$o;break;
    default:return 'Unknown section.';
  }
  update_option('mmtsm_content',$e,false);return '';
}
function mmtsm_c_reset($sec){
  if(in_array($sec,array('course','ex','qa','pl','aq'),true)){$ce=mmtsm_catedit();unset($ce[$sec]);update_option('mmtsm_catalog_edit',$ce,false);return;}
  $e=mmtsm_cedit();unset($e[$sec]);update_option('mmtsm_content',$e,false);
}
