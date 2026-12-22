/* Screens, state kept in the browser, print sheet and backup. Loaded last; starts the app. */
function tcls(t,sm){var L=String(t).replace(/<[^>]*>/g,'').length;return L>11?' wr':(L>7?' xs':(sm||L>4?' sm':''));}
(function(){
'use strict';
var M=window.MDSR,GR=M.GR;
var STD=window.MDSR_STD||{};
var UNITS=window.MDSR_UNITS||[];
var DAYS=(window.MDSR_DAYS||[]).length||150;
var KEY='mm-math-spiral-review-g'+GR+'-v1';
M.init();

/* ---------- state kept only in this browser ---------- */
var S={std:'cc',res:{},fin:{},last:0};
function load(){try{var j=JSON.parse(localStorage.getItem(KEY)||'null');if(j&&typeof j==='object'){S.std=j.std||'cc';S.res=j.res||{};S.fin=j.fin||{};S.last=j.last||0;}}catch(e){}}
function save(){try{localStorage.setItem(KEY,JSON.stringify(S));}catch(e){}}
load();

/* ---------- days, weeks and units (15 days per unit, 5 per week) ---------- */
function unitOf(d){return Math.ceil(d/15);}
function weekOfYear(d){return Math.ceil(d/5);}
function weekOfUnit(d){return Math.ceil(((d-1)%15+1)/5);}
function marked(d){var n=0;for(var i=1;i<=5;i++){if(S.res['d'+d+'q'+i])n++;}return n;}
function isDone(d){return !!S.fin[d]||marked(d)===5;}
var RDY={};
var FREE=(typeof window.MDSR_FREE_DAYS==='number')?window.MDSR_FREE_DAYS:99999;
/* free trial by month: a visitor picks the month of the school year, and that month's unit opens its first week (days 1 to 5 of the unit) */
var BYMONTH=!!window.MDSR_FREE_BY_MONTH;
var MONTHS=['August','September','October','November','December','January','February','March','April','May'];
function monthUnit(){var m=new Date().getMonth();var i=[5,6,7,8,9,-1,-1,0,1,2,3,4][m];return i<0?1:i+1;}
function freeDay(d){return BYMONTH?((d-1)%15)<5:d<=FREE;}
function locked(d){return !M.testMode&&!freeDay(d);}
function ready(d){if(M.testMode)return true;if(locked(d))return false;if(RDY[d]===undefined)RDY[d]=M.dayReady(d);return RDY[d];}
function nextDay(){for(var d=1;d<=DAYS;d++){if(!isDone(d)&&ready(d))return d;}return 0;}
function doneCount(){var n=0;for(var d=1;d<=DAYS;d++){if(isDone(d))n++;}return n;}
function readyCount(){var n=0;for(var d=1;d<=DAYS;d++){if(ready(d))n++;}return n;}
function codesOf(d){var o=[];for(var i=0;i<5;i++){var c=M.entry(d,i).code;if(o.indexOf(c)<0)o.push(c);}return o;}
function unitInfo(u){return UNITS[u-1]||{u:u,name:'Unit '+u,codes:''};}

var V={screen:'home',day:1,q:0,rev:false,unit:1};
(function(){var d=nextDay()||S.last||1;V.unit=unitOf(d);if(BYMONTH&&!M.testMode&&!S.last)V.unit=monthUnit();})();

/* ---------- screens ---------- */
var SETN={cc:'Common Core',best:'Florida B.E.S.T.',teks:'Texas TEKS'};
function esc(s){return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;');}
function stdInfo(code){
  var info=STD[code]||{skill:code,cc:''};
  if(S.std==='cc')return {badge:code,text:info.cc,kind:'Common Core'};
  var o=info[S.std]||{match:'No match',text:''};
  if(!o.text||o.match==='No match'){return {badge:code,text:info.skill+' (no '+SETN[S.std]+' standard matches this skill directly, so the skill name is shown)',kind:SETN[S.std]};}
  var codes=[];o.text.split('\n').forEach(function(l){var m=l.match(/^([^:]+):/);if(m)codes.push(m[1]);});
  return {badge:codes.join(' · ')||code,text:o.text.replace(/\n/g,'  •  '),kind:SETN[S.std]+(o.match==='Closest'?' (closest match)':'')};
}
function barRight(){
  var t=doneCount()+' of '+DAYS+' days done';
  if(M.testMode)t+=' &nbsp;&middot;&nbsp; <b style="color:#fbea81">TEST MODE</b>, '+(window.MDSR_MISSING||[]).length+' builders missing';
  else if(BYMONTH||FREE<DAYS){t=(BYMONTH?'Free week for any month':'Free Week 1')+(window.MDSR_BUY_URL?' &nbsp;&middot;&nbsp; <a href="'+window.MDSR_BUY_URL+'" style="color:#fbea81;font-weight:700">Unlock the full year</a>':'')+(window.MDSR_LOGIN_URL?' &nbsp;&middot;&nbsp; <a href="'+window.MDSR_LOGIN_URL+'" style="color:#fff">Bought it? Log in</a>':'');}
  else{var rc=readyCount();if(rc<DAYS)t+=' &nbsp;&middot;&nbsp; Preview, '+rc+' days ready';}
  return t;
}
function dayTile(d){
  var cols=['c0','c1','c2','c3','c0'],rd=ready(d),n=marked(d),done=isDone(d);
  var st='';
  if(!rd)st=locked(d)?'<span class="st soon">Full year</span>':'<span class="st soon">Coming soon</span>';
  else if(done)st='<span class="st dn2">Done</span>';
  else if(n)st='<span class="st">'+n+' of 5 marked</span>';
  var miss=M.testMode?M.dayMissing(d).length:0;
  if(miss)st+='<span class="st nb">'+miss+' not built</span>';
  var cs=codesOf(d);
  return '<button class="dt '+cols[(d-1)%5]+(rd?'':' lock')+(done?' fin':'')+'" data-act="'+(!rd&&locked(d)&&window.MDSR_BUY_URL?'buy':'day')+'" data-d="'+d+'"'+(rd||(locked(d)&&window.MDSR_BUY_URL)?'':' disabled')+(!rd&&locked(d)?' title="Part of the full year. Click to unlock."':'')+'><span class="num">'+d+'</span><span class="cd">'+esc(cs.join('  '))+'</span>'+st+'</button>';
}
function home(){
  var u=V.unit,ui=unitInfo(u),ub='',w,k,d;
  for(var x=1;x<=10;x++){
    var dn=0,rc=0,info=unitInfo(x);
    for(d=(x-1)*15+1;d<=x*15;d++){if(isDone(d))dn++;if(ready(d))rc++;}
    if(BYMONTH&&!M.testMode){ub+='<button class="ub mo'+(x===u?' on':'')+'" data-act="unit" data-u="'+x+'"><span class="un">'+x+'</span><span class="nm"><b>'+MONTHS[x-1]+'</b><small>'+esc(info.name)+'</small></span><span class="pg">'+(dn?dn+'/5':'Free week')+'</span></button>';continue;}
    ub+='<button class="ub'+(x===u?' on':'')+(rc?'':' off')+'" data-act="unit" data-u="'+x+'"><span class="un">'+x+'</span><span class="nm">'+esc(info.name)+'</span><span class="pg">'+(rc?dn+'/15':(locked((x-1)*15+1)?'Full year':'Soon'))+'</span></button>';
  }
  var wk='';
  if(BYMONTH&&!M.testMode){
    var f1=(u-1)*15+1,tiles='',sk='';
    for(k=0;k<5;k++)tiles+=dayTile(f1+k);
    for(var y=1;y<=u;y++){String(unitInfo(y).codes||'').split(/\s*,\s*/).filter(Boolean).forEach(function(c){
      sk+='<li'+(y===u?' class="now"':'')+'><span>'+esc(c)+'</span>'+esc((STD[c]&&STD[c].skill)||c)+'</li>';});}
    wk='<div class="wk"><div class="wh"><b>Your free week</b><span>Days '+f1+' to '+(f1+4)+', Unit '+u+' Week 1</span><span class="sp"></span><button class="btn sm" data-act="print" data-w="'+weekOfYear(f1)+'">Print week</button></div><div class="days">'+tiles+'</div></div>'+
       '<div class="skl"><div class="skh">Skills in the review by '+MONTHS[u-1]+' <i>highlighted = new this month</i></div><ol>'+sk+'</ol><div class="skf">'+(GR>1?'Every day also reviews Grade '+(GR-1)+' skills.':'Every day also reviews Kindergarten skills.')+'</div></div>';
    return homeWrap(u,ui,ub,wk);
  }
  for(w=1;w<=3;w++){
    var first=(u-1)*15+(w-1)*5+1,woy=weekOfYear(first),days='',wr=true;
    for(k=0;k<5;k++){days+=dayTile(first+k);if(!ready(first+k))wr=false;}
    wk+='<div class="wk"><div class="wh"><b>Week '+w+'</b><span>Days '+first+' to '+(first+4)+'</span><span class="sp"></span><button class="btn sm" data-act="print" data-w="'+woy+'"'+(wr?'':' disabled')+'>Print week</button></div><div class="days">'+days+'</div></div>';
  }
  return homeWrap(u,ui,ub,wk);
}
function homeWrap(u,ui,ub,wk){
  var nd=nextDay(),seg='',mo=BYMONTH&&!M.testMode;
  Object.keys(SETN).forEach(function(k2){seg+='<button class="'+(S.std===k2?'on':'')+'" data-act="std" data-k="'+k2+'">'+SETN[k2]+'</button>';});
  return '<div class="bar"><span>Math Daily Spiral Review &nbsp;|&nbsp; Grade '+GR+'</span><span class="r">'+barRight()+'</span></div>'+
  '<div class="pk"><div class="units">'+ub+'</div>'+
  '<div class="weeks"><div class="uh"><h2>'+(mo?MONTHS[u-1]+': Unit '+u+', '+esc(ui.name):'Unit '+u+': '+esc(ui.name))+'</h2><span>'+(mo?'Pick the month you are in to try that week free':esc(ui.codes))+'</span></div>'+wk+'</div></div>'+
  '<div class="foot"><div class="frow">'+
  (mo?'<button class="btn pri big" data-act="day" data-d="'+((u-1)*15+1)+'">Start free week</button>':'<button class="btn pri big" data-act="cont"'+(nd?'':' disabled')+'>'+(nd?'Continue: Day '+nd:(FREE<DAYS?'Free week done':'All ready days done'))+'</button>')+
  '<span class="note">Standards</span><div class="seg">'+seg+'</div><span class="sp"></span>'+
  '<button class="btn" data-act="backup">Save backup file</button><button class="btn" data-act="open">Open backup file</button></div>'+
  '<div class="note fn">Your choices and results stay in this browser only. Use the backup file to move them to another computer.</div></div>';
}
function roleLabel(q){
  var r=q.role;
  if(r==='k')return 'Kindergarten review';
  if(r==='g1')return 'Grade 1 review';
  if(r==='p')return GR===1?'Kindergarten review':'Grade '+(GR-1)+' review';
  if(r==='r')return 'Review';
  return 'New this week';
}
function slide(){
  var qs=M.dayQs(V.day),q=qs[V.q],info=stdInfo(q.code),i;
  var ch='';
  for(i=0;i<4;i++){ch+='<div class="choice c'+i+(V.rev&&i===q.correct?' ok':'')+'" data-act="pick" data-i="'+i+'"><span class="n">'+(i+1)+'</span><span class="t'+tcls(q.choices[i],q.small)+'">'+q.choices[i]+'</span></div>';}
  var long=info.text.length;var fs=long>420?14:(long>300?15:(long>200?18:(long>120?20:22)));
  var lab=roleLabel(q);
  var res=S.res[q.id]||'';
  var marks='';
  if(V.rev){marks=[['most','Most got it'],['half','About half'],['few','Few got it']].map(function(m){return '<button class="btn'+(res===m[0]?' sel':'')+'" data-act="mark" data-m="'+m[0]+'">'+m[1]+'</button>';}).join('');}
  var sl=q.stem.replace(/<[^>]*>/g,'').length,stemSize=sl>130?30:(sl>85?34:(sl>50?38:42));
  var visual=q.visual?q.visual:'';
  var left=visual
    ?'<div class="stem" style="font-size:'+stemSize+'px"><div>'+q.stem+'</div></div><div class="panel"><span class="lab">'+lab+'</span>'+visual+'</div>'
    :'<div class="panel" style="background:#fff"><span class="lab" style="background:#fff">'+lab+'</span><div style="font-size:'+(stemSize+8)+'px;line-height:1.2;font-weight:500;padding:12px 18px">'+q.stem+'</div></div>';
  return '<div class="bar"><span>Math Daily Spiral Review &nbsp;|&nbsp; Grade '+GR+'</span><span class="r">Unit '+unitOf(V.day)+' &nbsp;&middot;&nbsp; Week '+weekOfUnit(V.day)+' &nbsp;&middot;&nbsp; Day '+V.day+' &nbsp;&middot;&nbsp; Question '+(V.q+1)+' of 5</span></div>'+
  '<div class="main"><div class="left">'+left+'</div>'+
  '<div class="grid'+(V.rev?' rev':'')+'">'+ch+'</div></div>'+
  (V.rev
    ?'<div class="std why"><span class="code">Answer '+(q.correct+1)+'</span><div class="txt" style="font-size:26px"><span class="k">Why</span>'+q.why+'</div></div>'
    :'<div class="std"><span class="code">'+esc(info.badge)+'</span><div class="txt" style="font-size:'+fs+'px"><span class="k">'+esc(info.kind)+'</span>'+esc(info.text)+'</div></div>')+
  '<div class="ctl"><button class="btn" data-act="home">All days</button><button class="btn" data-act="back"'+((V.q===0)?' disabled':'')+'>Back</button>'+
  '<span class="sp"></span>'+
  marks+
  '<button class="btn pri" data-act="next">'+(V.rev?(V.q===4?'Finish day':'Next question'):'Show answer')+'</button></div>';
}
function render(){
  var st=document.getElementById('mdsr-stage');
  var html;
  try{html=(V.screen==='home')?home():slide();}
  catch(e){window.MDSR_ERR=String(e&&e.message||e);V.screen='home';html=home();}
  st.innerHTML=html;
  fit();
}
function fit(){
  var st=document.getElementById('mdsr-stage'),w=window.innerWidth,h=window.innerHeight,s=Math.min(w/1280,h/720);
  st.style.transform='scale('+s+')';
  st.style.left=Math.max(0,(w-1280*s)/2)+'px';st.style.top=Math.max(0,(h-720*s)/2)+'px';
}
window.addEventListener('resize',fit);

/* some standard wordings (3.NF.3 in Common Core) are longer than the stock font sizes allow, so after each draw the strip text is shrunk a little and, if still too tall, the strip grows */
function fitSkills(){
  var b=document.querySelector('#mdsr-stage .skl ol');if(!b)return;
  var box=b.parentNode,fs=16;
  while(box.scrollHeight>box.clientHeight+1&&fs>11){fs-=0.5;b.style.fontSize=fs+'px';}
}
function fitStd(){
  fitSkills();
  var t=document.querySelector('#mdsr-stage .std .txt');if(!t)return;
  var box=t.parentNode,fs=parseFloat(t.style.fontSize)||14,room=90;
  box.style.height='';
  while(t.offsetHeight>room&&fs>12.5){fs-=0.5;t.style.fontSize=fs+'px';}
  if(t.offsetHeight>room){box.style.height=Math.min(200,t.offsetHeight+16)+'px';}
}
(function(){var st=document.getElementById('mdsr-stage');if(st&&window.MutationObserver){new MutationObserver(fitStd).observe(st,{childList:true});}})();

function openDay(d){V.screen='slide';V.day=d;V.unit=unitOf(d);V.q=0;V.rev=false;S.last=d;save();render();}
function advance(){
  if(!V.rev){V.rev=true;}
  else if(V.q<4){V.q++;V.rev=false;}
  else{S.fin[V.day]=1;save();V.screen='home';V.unit=unitOf(V.day);V.rev=false;}
  render();
}
function printSheet(w){
  var rows='',first=(w-1)*5+1,u=unitOf(first),ui=unitInfo(u);
  for(var d=first;d<first+5;d++){for(var i=0;i<5;i++){
    var code=M.entry(d,i).code,info=STD[code]||{skill:code};
    var r=S.res['d'+d+'q'+(i+1)],txt=r==='most'?'Most got it':(r==='half'?'About half':(r==='few'?'Few got it':''));
    rows+='<tr><td>Day '+d+'</td><td>'+(i+1)+'</td><td>'+esc(stdInfo(code).badge)+'</td><td>'+esc(info.skill||'')+'</td><td>'+txt+'</td></tr>';}}
  document.getElementById('mdsr-print').innerHTML='<h1>Math Daily Spiral Review, Grade '+GR+', Unit '+u+', Week '+weekOfUnit(first)+'</h1><div class="ln">'+esc(ui.name)+' &nbsp;&nbsp; Days '+first+' to '+(first+4)+'</div><div class="ln">Class: ______________________ &nbsp;&nbsp; Week of: ______________________</div><table><thead><tr><th>Day</th><th>Question</th><th>Standard</th><th>Skill</th><th>Class result</th></tr></thead><tbody>'+rows+'</tbody></table>';
  window.print();
}
function backup(){
  try{var blob=new Blob([JSON.stringify({app:'mm-math-spiral-review',grade:GR,v:1,data:S})],{type:'application/json'});
    var a=document.createElement('a');a.href=URL.createObjectURL(blob);a.download='math-spiral-review-grade-'+GR+'-backup.json';document.body.appendChild(a);a.click();setTimeout(function(){URL.revokeObjectURL(a.href);a.remove();},500);}catch(e){}
}
function openBackup(){
  var f=document.createElement('input');f.type='file';f.accept='.json,application/json';
  f.onchange=function(){var file=f.files&&f.files[0];if(!file)return;var rd=new FileReader();
    rd.onload=function(){try{var j=JSON.parse(rd.result);if(j&&j.app==='mm-math-spiral-review'&&j.data){S.std=j.data.std||'cc';S.res=j.data.res||{};S.fin=j.data.fin||{};S.last=j.data.last||0;save();render();}}catch(e){}};rd.readAsText(file);};
  f.click();
}
document.addEventListener('click',function(e){
  var el=e.target.closest?e.target.closest('[data-act]'):null;if(!el)return;
  var a=el.getAttribute('data-act');
  if(a==='day'){openDay(+el.getAttribute('data-d'));}
  else if(a==='buy'){window.location.href=window.MDSR_BUY_URL;}
  else if(a==='cont'){var nd=nextDay();if(nd)openDay(nd);}
  else if(a==='unit'){V.unit=+el.getAttribute('data-u');render();}
  else if(a==='std'){S.std=el.getAttribute('data-k');save();render();}
  else if(a==='home'){V.screen='home';V.unit=unitOf(V.day);V.rev=false;render();}
  else if(a==='back'){if(V.q>0){V.q--;V.rev=false;render();}}
  else if(a==='next'){advance();}
  else if(a==='pick'){if(!V.rev){V.rev=true;render();}}
  else if(a==='mark'){var q=M.dayQs(V.day)[V.q];S.res[q.id]=el.getAttribute('data-m');save();render();}
  else if(a==='print'){printSheet(+el.getAttribute('data-w'));}
  else if(a==='backup'){backup();}
  else if(a==='open'){openBackup();}
});
document.addEventListener('keydown',function(e){
  if(V.screen!=='slide')return;
  if(e.key==='ArrowRight'){e.preventDefault();advance();}
  else if((e.key===' '||e.key==='Enter')&&!(e.target&&e.target.tagName==='BUTTON')){e.preventDefault();advance();}
  else if(e.key==='ArrowLeft'){if(V.q>0){V.q--;V.rev=false;render();}}
});
window.MDSR_UI={S:S,V:V,render:render,openDay:openDay,nextDay:nextDay,printSheet:printSheet};
render();
})();
