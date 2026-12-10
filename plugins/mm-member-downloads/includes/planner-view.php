<?php
/**
 * Weekly Planner page markup. Included by the [mmmd_planner] shortcode with $cfg set.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div id="mmp" class="mmp">
<style>
.mmp{--teal:#397E83;--aqua:#77CDD0;--pink:#F297AE;--rose:#ED758A;--ink:#1f3b3d;--soft:#EEF8F8;--line:#DDEBEB;color:var(--ink);font-size:16px}
.mmp *{box-sizing:border-box}
.mmp select,.mmp input,.mmp textarea{border:2px solid var(--line);border-radius:10px;padding:7px 9px;font:inherit;background:#fff;color:var(--ink)}
.mmp-top{display:flex;flex-wrap:wrap;gap:10px;align-items:flex-end;margin:0}
.mmp-top label{display:flex;flex-direction:column;font-weight:700;font-size:.82rem;color:#397E83;gap:4px}
.mmp-top select,.mmp-top input{height:46px!important;min-height:46px!important;max-height:46px!important;box-sizing:border-box!important;padding-top:0!important;padding-bottom:0!important;line-height:normal!important;margin:0!important;vertical-align:bottom}
.mmp .mmp-btn{border:0!important;border-radius:999px!important;padding:9px 16px!important;font-weight:700!important;cursor:pointer;background:var(--teal)!important;color:#fff!important;font-size:.9rem!important;line-height:1.2!important;text-transform:none!important;box-shadow:none!important}
.mmp .mmp-btn.ghost{background:#fff!important;color:var(--teal)!important;border:2px solid var(--aqua)!important}
.mmp .mmp-btn.pink{background:var(--pink)!important;color:#fff!important}
.mmp .mmp-btn:hover{filter:brightness(.95)}
.mmp-btn.small{padding:5px 10px;font-size:.82rem}
.mmp-btn:disabled{opacity:.6;cursor:wait}
.mmp-bar{display:flex;flex-wrap:wrap;gap:8px;margin:0}
.mmp-panel{background:#fff;border:2px solid var(--line);border-radius:18px;padding:14px 16px 12px;margin:0 0 20px;box-shadow:0 2px 10px rgba(57,126,131,.06)}
.mmp-step{display:flex;align-items:center;gap:9px;font-weight:800;color:var(--teal);font-size:1.05rem;margin:0 0 12px}
.mmp-step i{font-style:normal;display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:50%;background:var(--aqua);color:#fff;font-size:.9rem}
.mmp-step small{font-weight:600;color:#6b8584;font-size:.82rem}
.mmp-group{display:flex;flex-wrap:wrap;gap:8px;align-items:center;padding:10px 0 0;margin:10px 0 0;border-top:2px dashed var(--line)}
.mmp-group > b{font-size:.78rem;text-transform:uppercase;letter-spacing:.05em;color:#6b8584;min-width:96px}
.mmp .mmp-group.share .mmp-btn{padding:6px 12px!important;font-size:.82rem!important}
.mmp-weekpanel{border-top:3px solid var(--line);padding-top:18px;margin-top:6px}

.mmp-status{font-size:.82rem;color:#5b6b6b;align-self:center}
.mmp-tray{display:flex;flex-wrap:wrap;gap:8px;align-items:center;background:var(--soft);border-radius:14px;padding:10px 12px;margin:0}
.mmp-tray b{font-size:.85rem;color:#397E83;margin-right:4px}
.mmp .mmp-tile{border:0!important;border-radius:999px!important;padding:7px 14px!important;font-weight:700!important;font-size:.85rem!important;cursor:grab;color:var(--ink)!important;user-select:none;box-shadow:0 1px 0 rgba(0,0,0,.06)!important;text-transform:none!important}
.mmp-tile.custom{background:#fff;color:var(--ink);border:2px dashed #9bb;cursor:text;min-width:150px}
.mmp-daypick{display:none;flex-wrap:wrap;gap:6px;width:100%;margin-top:4px}
.mmp-daypick.on{display:flex}
.mmp-head h2{margin:0;font-size:1.45rem}
.mmp-head p{margin:2px 0 8px;color:#5b6b6b}
.mmp-prep{background:var(--soft);border-radius:12px;padding:9px 13px;margin:0 0 12px;font-size:.93rem}
.mmp-prep b{color:#397E83}
.mmp-ideas{border:2px solid #F9CFDA;background:#FFF6F8;border-radius:14px;padding:10px 12px;margin:0 0 14px}
.mmp-ideas h3{margin:0 0 8px;font-size:1rem;color:var(--rose)}
.mmp-ideas .row{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:8px}
.mmp-idea{background:#fff;border:2px solid #FBE2E9;border-radius:12px;padding:9px 10px;font-size:.88rem;display:flex;flex-direction:column;gap:6px}
.mmp-idea a{font-weight:700;color:var(--ink)}
.mmp-idea span{color:#6b5a60}
.mmp-week{display:grid;grid-template-columns:repeat(var(--cols,5),minmax(190px,1fr));gap:10px;overflow-x:auto;padding-bottom:6px;margin:0 0 14px}
.mmp-day{background:#fbfdfd;border:2px solid var(--line);border-radius:14px;padding:8px;min-height:260px;display:flex;flex-direction:column;gap:8px}
.mmp-day.over{border-color:var(--teal);background:#EEF8F8}
.mmp-dayname{font-weight:800;color:#397E83;text-align:center;padding:2px 0 4px;border-bottom:2px solid var(--line)}
.mmp-drop{border:2px dashed #cfe0de;border-radius:10px;padding:8px;text-align:center;font-size:.8rem;color:#7a9a97;margin-top:auto}
.mmp-block{background:#fff;border:2px solid var(--line);border-top:8px solid var(--c,#77CDD0);border-radius:14px;padding:7px;display:flex;flex-direction:column;gap:6px;min-height:var(--h,0px)}
.mmp-block.over{outline:3px dashed var(--teal);outline-offset:1px}
.mmp-bhead{display:flex;gap:4px;align-items:center}
.mmp-grip{cursor:grab;color:#9aa;font-size:1rem;padding:0 2px;user-select:none}
.mmp-bname{flex:1;min-width:0;font-weight:800!important;border:0!important;padding:2px 4px!important;font-size:.92rem!important;color:var(--teal)!important;background:transparent!important}
.mmp-noteadd{border:0;background:none;color:#7a9a97;font-size:.75rem;cursor:pointer;text-align:left;padding:0}
.mmp-len{font-size:.7rem;color:#7a9a97;text-align:right;margin-top:auto}
.mmp-bmeta{display:flex;gap:4px}
.mmp-bmeta input{width:50%;padding:3px 6px!important;font-size:.78rem!important;border-width:1px!important}
.mmp-x{border:0;background:none;color:#9aa;cursor:pointer;font-size:1rem;line-height:1;padding:0 2px}
.mmp-chip{display:flex;gap:4px;align-items:flex-start;background:var(--soft);border-radius:8px;padding:5px 6px;font-size:.82rem;line-height:1.25;cursor:grab}
.mmp-chip.own{background:#fff4f7}
.mmp-chip a{color:var(--ink);text-decoration:none;font-weight:600;flex:1}
.mmp-chip a:hover{text-decoration:underline}
.mmp-chip span{flex:1}
.mmp-add{border:1px dashed #bcd6d3;background:none;border-radius:8px;padding:3px;color:var(--teal);font-weight:700;cursor:pointer;font-size:.78rem}
.mmp-note{width:100%;min-height:34px;font-size:.8rem!important;resize:vertical;padding:4px 6px!important;border-width:1px!important}
.mmp-pick{position:fixed;inset:0;background:rgba(20,40,40,.35);display:none;align-items:center;justify-content:center;z-index:99999;padding:16px}
.mmp-pick.on{display:flex}
.mmp-pick .box{background:#fff;border-radius:16px;max-width:560px;width:100%;max-height:85vh;overflow:auto;padding:18px}
.mmp-pick h3{margin:0 0 8px}
.mmp-pick ul{list-style:none;margin:6px 0;padding:0}
.mmp-pick li button{display:block;width:100%;text-align:left;border:0;border-bottom:1px solid var(--line);background:none;padding:8px 6px;cursor:pointer;font:inherit}
.mmp-pick li button:hover{background:var(--soft)}
.mmp-pick .sub{font-weight:700;color:#397E83;margin:10px 0 0;font-size:.8rem;text-transform:uppercase;letter-spacing:.04em}
.mmp-ai{border:2px solid #F9CFDA;background:#FFF6F8;border-radius:14px;padding:12px 14px;margin:0 0 14px;display:none}
.mmp-ai.on{display:block}
.mmp-ai textarea{width:100%;min-height:56px;margin:4px 0 8px}
.mmp-ai .row{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px}
.mmp-ai label{font-weight:700;font-size:.85rem;color:var(--rose)}
.mmp-sum{background:var(--soft);border-radius:12px;padding:9px 13px;margin:0 0 12px;display:none}
.mmp-foot{font-size:.85rem;color:#5b6b6b}
@media (max-width:700px){.mmp-week{grid-template-columns:1fr}}
@media print{
 @page{size:landscape;margin:.35in}
 body *{visibility:hidden}
 #mmp,#mmp *{visibility:visible}
 #mmp{position:absolute;left:0;top:0;width:100%}
 .mmp-panel,.mmp-step,.mmp-weekpanel,.mmp-top,.mmp-bar,.mmp-tray,.mmp-ideas,.mmp-ai,.mmp-sum,.mmp-add,.mmp-x,.mmp-grip,.mmp-drop,.mmp-foot,.mmp-pick{display:none!important}
 .mmp-week{overflow:visible;grid-template-columns:repeat(var(--cols,5),1fr)!important;gap:6px}
 .mmp-day{min-height:0;break-inside:avoid;padding:5px}
 .mmp-block{break-inside:avoid;-webkit-print-color-adjust:exact;print-color-adjust:exact;min-height:calc(var(--h,0px) * .45)}
 .mmp-noteadd,.mmp-len{display:none!important}
 .mmp-note{border:0!important;padding:0!important;resize:none;min-height:0}
 .mmp-note:placeholder-shown{display:none}
 .mmp-bmeta input{border:0!important;padding:0!important}
 .mmp-bmeta input:placeholder-shown{visibility:hidden!important}
}
/* ===== BEGIN planner v2 css (Nov 6 2026). Only applies when the planner has the v2 class. ===== */
.mmp.v2{display:flex;flex-direction:column}
.mmp.v2>*{order:20}
.mmp.v2 #mmp-topbar{order:0}
.mmp.v2 #mmp-first{order:1}
.mmp.v2 #mmp-sum{order:2}
.mmp.v2 .mmp-head{order:3}
.mmp.v2 #mmp-prep{order:4}
.mmp.v2 #mmp-days{order:5}
.mmp.v2 #mmp-ideas{order:6}
.mmp.v2 #mmp-tools{order:7}
.mmp.v2 #mmp-setup{order:8}
.mmp.v2 #mmp-ai{order:9}
.mmp.v2 #mmp-p2{order:10}
.mmp.v2 .mmp-foot{order:11}
.mmp.v2 #mmp-ts{order:12}
.mmp.v2 .mmp-weekpanel,.mmp.v2 #mmp-p1{display:none}
.mmp.v2 .mmp-block{background:color-mix(in srgb,var(--c,#77CDD0) 14%,#fff)}
.mmp.v2 .mmp-tb-row{display:flex;flex-wrap:wrap;gap:8px;align-items:center}
.mmp.v2 .mmp-tb-sum{flex:1;min-width:200px;font-weight:800;color:var(--teal);font-size:1.05rem;text-align:center}
.mmp.v2 .mmp-tb-pick{display:none;margin-top:12px;border-top:2px dashed var(--line);padding-top:12px}
.mmp.v2 .mmp-tb-pick.on{display:block}
.mmp.v2 #mmp-topbar{margin-bottom:14px}
.mmp.v2 .mmp-first{border:2px solid #F9CFDA;background:#FFF6F8;border-radius:14px;padding:12px 16px;margin:0 0 14px}
.mmp.v2 .mmp-first ul{list-style:none;margin:6px 0 4px;padding:0}
.mmp.v2 .mmp-first li{padding:2px 0;color:#6b5a60}
.mmp.v2 .mmp-first li.done{color:var(--teal);font-weight:700}
.mmp.v2 .mmp-daymeta{display:flex;flex-direction:column;gap:4px;align-items:center;font-size:.75rem;color:#6b8584;margin:-2px 0 2px}
.mmp.v2 .mmp-daymeta .badge{border-radius:999px;padding:2px 8px;font-weight:700}
.mmp.v2 .mmp-daymeta .badge.hol{background:#FFF3D3;color:#8a6a00}
.mmp.v2 .mmp-daymeta .badge.off{background:#E2E2E2;color:#555}
.mmp.v2 .mmp-daymeta .badge.half{background:#EAF5F3;color:#145252}
.mmp.v2 .mmp-mini{border:0!important;background:none!important;color:var(--teal)!important;font-size:.74rem!important;text-decoration:underline;cursor:pointer;padding:0 4px!important;box-shadow:none!important}
.mmp.v2 .mmp-day.off{background:#f3f3f3}
.mmp.v2 .mmp-day.off .mmp-block,.mmp.v2 .mmp-day.off .mmp-drop{display:none}
@media print{.mmp.v2 #mmp-topbar,.mmp.v2 #mmp-first,.mmp.v2 #mmp-tools,.mmp.v2 .mmp-daymeta .tgl{display:none!important}}
/* ===== END planner v2 css ===== */
</style>

<div class="mmp-panel">
<div class="mmp-step"><i>1</i>Choose your week</div>
<div class="mmp-top">
	<label>Grade<select id="mmp-grade"></select></label>
	<label>Unit<select id="mmp-unit"></select></label>
	<label>Week<select id="mmp-week"><option value="1">Week 1</option><option value="2">Week 2</option><option value="3">Week 3</option></select></label>
	<label>Week of<input type="date" id="mmp-date"></label>
	<label>Edition<select id="mmp-ed"><option value="">Choose</option></select></label>
</div>
<div class="mmp-group">
	<b>Plan it</b>
	<button class="mmp-btn ghost" type="button" id="mmp-setbtn" style="display:none">✨ Set up my schedule</button>
	<button class="mmp-btn ghost" type="button" id="mmp-fill">Fill from my library</button>
	<button class="mmp-btn pink" type="button" id="mmp-aibtn" style="display:none">✨ Plan my week</button>
</div>
<div class="mmp-group share mmp-bar">
	<b>Save or share</b>
	<button class="mmp-btn" type="button" id="mmp-print">Print or save as PDF</button>
	<button class="mmp-btn ghost" type="button" id="mmp-csv">Google Sheets or Excel</button>
	<button class="mmp-btn ghost" type="button" id="mmp-copy">Copy for Google Docs</button>
	<button class="mmp-btn ghost" type="button" id="mmp-backup">Save a backup file</button>
	<button class="mmp-btn ghost" type="button" id="mmp-open">Open a backup file</button>
	<input type="file" id="mmp-file" accept=".json,application/json" style="display:none">
	<button class="mmp-btn ghost" type="button" id="mmp-clear">Start this week over</button>
	<span class="mmp-status" id="mmp-status"></span>
</div>
</div>

<div class="mmp-ai" id="mmp-setup">
	<b style="color:var(--rose)">Tell me about your day</b>
	<p style="margin:4px 0 10px;font-size:.92rem">Type your schedule the way you'd tell a friend. I'll set up your whole week, and it stays saved for every week after. Mention any day that's different.</p>
	<textarea id="mmp-daytext" style="min-height:90px" placeholder="Morning meeting 8 to 8:15, reading 8:15 to 9:45, small groups 30 minutes, specials at 11, lunch 11:45, writing after lunch for 45 minutes, math 1 to 2. Early release on Wednesday, so no math that day."></textarea>
	<button class="mmp-btn pink" type="button" id="mmp-setgo">Build my week</button>
	<span style="font-size:.85rem;color:var(--rose);margin-left:8px">This doesn't use any of your AI plans.</span>
</div>
<div class="mmp-panel">
<div class="mmp-step"><i>2</i>Build your day <small>Drag a subject into any day, or type your own</small></div>
<div class="mmp-tray" id="mmp-tray"></div>
</div>

<div class="mmp-ai" id="mmp-ai">
	<b style="color:var(--rose)">Plan my week</b>
	<p style="margin:4px 0 10px;font-size:.92rem">Set up your days with the subjects you teach, then tell me about your week. I'll fill it from your resources and you can change anything after.</p>
	<div class="row">
		<div><label for="mmp-groups">Your small groups</label><textarea id="mmp-groups" placeholder="Group 1 (5 kids): fluency&#10;Group 2 (4 kids): long vowels"></textarea></div>
		<div><label for="mmp-behind">What you're behind on</label><textarea id="mmp-behind" placeholder="We didn't finish last week's writing draft"></textarea></div>
	</div>
	<label for="mmp-extra">Anything else this week</label>
	<textarea id="mmp-extra" placeholder="Assembly Wednesday, so a short reading block that day"></textarea>
	<button class="mmp-btn pink" type="button" id="mmp-aigo">Draft my week</button>
	<span id="mmp-aileft" style="font-size:.85rem;color:var(--rose);margin-left:8px"></span>
</div>
<div class="mmp-sum" id="mmp-sum"></div>

<div class="mmp-weekpanel"><div class="mmp-step"><i>3</i>Your week</div></div>
<div class="mmp-head"><h2 id="mmp-title"></h2><p id="mmp-sub"></p></div>
<div class="mmp-prep" id="mmp-prep"></div>
<div class="mmp-ideas" id="mmp-ideas"></div>
<div class="mmp-week" id="mmp-days"></div>

<p class="mmp-foot">Drag subjects and resources around, or tap + Add. Tap a resource name to open its files. Your plan is saved in this browser on this device only, so download a copy (Google Sheets, PDF or a backup file) to keep it anywhere.</p>
<p class="mmp-foot" id="mmp-ts" style="display:none"></p>

<div class="mmp-pick" id="mmp-pick"><div class="box"><h3 id="mmp-pick-h">Add</h3>
	<input type="text" id="mmp-pick-own" placeholder="Or type your own activity and press Enter" style="width:100%">
	<div id="mmp-pick-list"></div>
	<button class="mmp-btn ghost" type="button" id="mmp-pick-close">Done</button></div></div>

<script>
(function(){
var C=<?php echo wp_json_encode( $cfg ); ?>;
var $=function(id){return document.getElementById(id);};
function el(t,c,txt){var e=document.createElement(t);if(c)e.className=c;if(txt!=null)e.textContent=txt;return e;}
var SUBJ={reading:{n:'Reading',c:'#77CDD0'},small:{n:'Small Groups',c:'#F297AE'},word:{n:'Word Work',c:'#FBEA81'},writing:{n:'Writing',c:'#F1A19F'},math:{n:'Math',c:'#A4D9CA'},science:{n:'Science',c:'#43B6BA'},social:{n:'Social Studies',c:'#ED758A'},readaloud:{n:'Read Aloud',c:'#B8E6E7'},morning:{n:'Morning Meeting',c:'#FDF3B8'},intervention:{n:'Intervention',c:'#F9C9D5'},specials:{n:'Specials',c:'#E2E2E2'},lunch:{n:'Lunch',c:'#E2E2E2'},recess:{n:'Recess',c:'#E2E2E2'},custom:{n:'My block',c:'#D5D5D5'}};
// Which resource subjects fit each block subject.
var FIT={reading:['reading'],readaloud:['reading'],small:['small'],intervention:['small','word'],word:['word'],writing:['writing'],math:['math'],science:['project'],social:['project']};
var DAYS=['Monday','Tuesday','Wednesday','Thursday','Friday'];
var DEFAULT=['reading','small','word','writing','math'];
var SEASON={1:'winter|snow|new year|100th|martin luther',2:'valentine|heart|groundhog|black history|president|100th',3:'st\\.? patrick|leprechaun|spring|pi day|women',4:'easter|egg|spring|earth day|poetry|poem',5:'mother|end of year|summer|memorial|reflection|portfolio',6:'end of year|summer|father|reflection|portfolio',7:'summer',8:'back to school|all about me|open house|first week|llama',9:'back to school|all about me|apple|grandparent|open house',10:'halloween|pumpkin|fall|autumn|bat|spider|fire safety',11:'thanksgiving|turkey|veteran|grateful|gratitude|fall',12:'holiday|christmas|winter|gingerbread|hanukkah|reindeer|gift'};
var S=null, byId={};
function mondayOf(d){d=new Date(d);var k=(d.getDay()+6)%7;d.setDate(d.getDate()-k);return d.toISOString().slice(0,10);}
function key(g,u,w){return 'mmmd_plan2:'+g+'-'+u+'-'+w;}
function lsGet(k){try{return JSON.parse(localStorage.getItem(k)||'null');}catch(e){return null;}}
function lsSet(k,v){try{localStorage.setItem(k,JSON.stringify(v));return true;}catch(e){return false;}}
function status(t){$('mmp-status').textContent=t;}
function newBlock(s,name){return {s:s,name:name||SUBJ[s].n,time:'',min:'',chips:[],note:''};}
function template(){var t=lsGet('mmmd_plan2_tpl');if(t&&t.length){return t.map(function(d){return {name:d.name,blocks:d.blocks.map(function(b){var n=newBlock(SUBJ[b.s]?b.s:'custom',b.name);n.time=b.time||'';n.min=b.min||'';return n;})};});}
 return DAYS.map(function(d){return {name:d,blocks:DEFAULT.map(function(s){return newBlock(s);})};});}
function edOk(x){var ed=$('mmp-ed').value;return !ed||!x.e||!x.e.length||x.e.indexOf(ed)>-1;}
function idx(){byId={};var r=C.res[S.grade];if(!r)return;(r.units[S.unit]||[]).forEach(function(x){if(edOk(x))byId[x.id]=x;});Object.keys(r.units).forEach(function(u){r.units[u].forEach(function(x){if(!(x.id in byId)&&edOk(x)&&!(r.units[S.unit]||[]).some(function(y){return y.id===x.id;}))byId[x.id]=x;});});r.any.forEach(function(x){if(edOk(x))byId[x.id]=x;});}
function unitRes(){var r=C.res[S.grade];return r?(r.units[S.unit]||[]).filter(edOk):[];}
function allRes(){var r=C.res[S.grade];return r?unitRes().concat(r.any.filter(edOk)):[];}
var saveT=null;
function save(){clearTimeout(saveT);saveT=setTimeout(function(){S.saved=new Date().toISOString();var ok=lsSet(key(S.grade,S.unit,S.week),S);
 lsSet('mmmd_plan2_tpl',S.days.map(function(d){return {name:d.name,blocks:d.blocks.map(function(b){return {s:b.s,name:b.name,time:b.time,min:b.min};})};}));
 status(ok?'Saved on this device':'Your browser is not letting this page save. Download a copy to keep your plan.');},400);}
// Typing a time or minutes once fills the same subject on the other days that are still blank.
function copyAll(src,f){if(!src[f])return;var n=0;S.days.forEach(function(d){d.blocks.forEach(function(b){if(b!==src&&b.s===src.s&&b.name===src.name&&!b[f]){b[f]=src[f];n++;}});});if(n){render();save();status('Copied to the other days. Change any day you like.');}}
function dayNum(name){var i=DAYS.indexOf(name);return i<0?null:i+1;}
function fill(){
 S.days.forEach(function(d){var dn=dayNum(d.name);d.blocks.forEach(function(b){var fit=FIT[b.s];if(!fit)return;
  var keep=b.chips.filter(function(c){return !c.id;});var add=[];
  unitRes().forEach(function(x){if(fit.indexOf(x.s)<0||!dn||(x.d||[]).indexOf(dn)<0)return;if(add.length<4)add.push({id:x.id});});
  b.chips=add.concat(keep);});});
 render();save();}
// ---- ideas ----
function hash(s){var h=0;for(var i=0;i<s.length;i++){h=(h*31+s.charCodeAt(i))|0;}return Math.abs(h);}
var ideaPage=0;
function targetFor(x){var want={reading:['reading','readaloud'],small:['small','intervention'],word:['word'],writing:['writing'],math:['math'],project:['science','social']}[x.s];
 if(!want){var t=x.t.toLowerCase();want=/math/.test(t)?['math']:/writ|journal/.test(t)?['writing']:/crossword|word|spell/.test(t)?['word']:/read|passage|book/.test(t)?['reading','readaloud']:['science','social','reading'];}
 var best=null;S.days.forEach(function(d,di){d.blocks.forEach(function(b,bi){if(want.indexOf(b.s)<0)return;var score=b.chips.length*10+(hash(x.id+'|'+di)%9);if(!best||score<best.score)best={di:di,bi:bi,score:score};});});
 return best;}
function ideas(){
 var box=$('mmp-ideas');box.innerHTML='';var used={};S.days.forEach(function(d){d.blocks.forEach(function(b){b.chips.forEach(function(c){if(c.id)used[c.id]=1;});});});
 var month=+(S.weekOf||'').slice(5,7)||(new Date().getMonth()+1);var re=SEASON[month]?new RegExp(SEASON[month],'i'):null;
 var hasSubj={};S.days.forEach(function(d){d.blocks.forEach(function(b){hasSubj[b.s]=1;});});
 var cand=allRes().filter(function(x){return x.s!=='prep'&&!used[x.id];}).map(function(x){var sc=0;
  var inSeason=re&&re.test(x.t);if(inSeason)sc+=20;else if(Object.keys(SEASON).some(function(m){return +m!==month&&new RegExp(SEASON[m],'i').test(x.t);}))sc-=30;if(x.s==='season')sc+=4;if((x.d||[]).length===0)sc+=3;if(x.s==='math'&&hasSubj.math)sc+=2;if(x.s==='project'&&(hasSubj.science||hasSubj.social))sc+=3;
  sc+=(hash(x.id+'|'+S.weekOf+'|'+ideaPage)%100)/25;return {x:x,sc:sc};}).sort(function(a,b){return b.sc-a.sc;});
 var pick=[],per={};cand.forEach(function(c){if(pick.length>=4||c.sc<-5)return;var s=c.x.s;if((per[s]||0)>=2)return;per[s]=(per[s]||0)+1;pick.push(c.x);});
 if(!pick.length){box.style.display='none';return;}box.style.display='';
 var h=el('h3',null,'Ideas for this week');box.appendChild(h);var row=el('div','row');
 pick.forEach(function(x){var card=el('div','mmp-idea');var a=el('a',null,x.t);a.href=x.u;a.target='_blank';a.rel='noopener';card.appendChild(a);
  var tg=targetFor(x);var btn=el('button','mmp-btn small',tg?'Add to '+S.days[tg.di].name+' '+S.days[tg.di].blocks[tg.bi].name:'Add to my week');btn.type='button';
  card.appendChild(el('span',null,tg?'Try it on '+S.days[tg.di].name+'?':'Pick a day for it.'));
  btn.onclick=function(){if(tg){S.days[tg.di].blocks[tg.bi].chips.push({id:x.id});render();save();}else{openDays(function(di){var d=S.days[di];var b=newBlock('custom',x.t.slice(0,30));b.chips.push({id:x.id});d.blocks.push(b);render();save();});}};
  card.appendChild(btn);row.appendChild(card);});
 box.appendChild(row);var more=el('button','mmp-btn ghost small','Show me more ideas');more.type='button';more.style.marginTop='8px';more.onclick=function(){ideaPage++;ideas();};box.appendChild(more);}
// ---- drag and drop ----
var drag=null;
function onDrag(node,payload){node.draggable=true;node.addEventListener('dragstart',function(e){drag=payload;e.dataTransfer.effectAllowed='move';try{e.dataTransfer.setData('text/plain','mmp');}catch(x){}e.stopPropagation();});node.addEventListener('dragend',function(){drag=null;});}
function dropZone(node,cb){node.addEventListener('dragover',function(e){if(!drag)return;e.preventDefault();e.stopPropagation();node.classList.add('over');});
 node.addEventListener('dragleave',function(){node.classList.remove('over');});
 node.addEventListener('drop',function(e){if(!drag)return;e.preventDefault();e.stopPropagation();node.classList.remove('over');var d=drag;drag=null;cb(d);render();save();});}
function takeBlock(d){var b=S.days[d.di].blocks.splice(d.bi,1)[0];return b;}
// ---- render ----
function render(){
 idx();
 var gl=S.grade==='K'?'Kindergarten':'Grade '+S.grade;$('mmp-title').textContent=gl+' · Unit '+S.unit+' · Week '+S.week;
 var ed=$('mmp-ed').value;var wk=S.weekOf?new Date(S.weekOf+'T12:00:00').toLocaleDateString(undefined,{month:'long',day:'numeric'}):'';
 $('mmp-sub').textContent=(C.name?C.name+"'s week":'My week')+(wk?' of '+wk:'')+(ed&&C.eds[ed]?' · '+C.eds[ed]:'');
 var prep=unitRes().filter(function(x){return x.s==='prep';});var p=$('mmp-prep');p.innerHTML='';
 if(prep.length){p.appendChild(el('b',null,'Plan and prep for this unit: '));prep.forEach(function(x,i){var a=el('a',null,x.t);a.href=x.u;a.target='_blank';p.appendChild(a);if(i<prep.length-1)p.appendChild(document.createTextNode(' · '));});p.style.display='';}else{p.style.display='none';}
 var w=$('mmp-days');w.innerHTML='';w.style.setProperty('--cols',S.days.length);
 S.days.forEach(function(d,di){
  var col=el('div','mmp-day');col.appendChild(el('div','mmp-dayname',d.name));
  d.blocks.forEach(function(b,bi){
   var sj=SUBJ[b.s]||SUBJ.custom;var card=el('div','mmp-block');card.style.setProperty('--c',sj.c);var mins=+b.min||0;card.style.setProperty('--h',(mins?Math.min(mins,180)*3:0)+'px');
   var hd=el('div','mmp-bhead');var grip=el('span','mmp-grip','⠿');grip.title='Drag to move';hd.appendChild(grip);
   var nm=el('input','mmp-bname');nm.value=b.name;nm.oninput=function(){b.name=nm.value;save();};hd.appendChild(nm);
   var x=el('button','mmp-x','×');x.type='button';x.title='Remove';x.onclick=function(){if(b.chips.length&&!window.confirm('Remove '+b.name+' from '+d.name+'?'))return;d.blocks.splice(bi,1);render();save();};hd.appendChild(x);
   card.appendChild(hd);
   var meta=el('div','mmp-bmeta');var tm=el('input');tm.placeholder='Time';tm.value=b.time||'';tm.oninput=function(){b.time=tm.value;save();};
   var mn=el('input');mn.placeholder='Minutes';mn.inputMode='numeric';mn.value=b.min||'';mn.oninput=function(){b.min=mn.value.replace(/[^0-9]/g,'');var m=+b.min||0;card.style.setProperty('--h',(m?Math.min(m,180)*3:0)+'px');save();};tm.onchange=function(){copyAll(b,'time');};mn.onchange=function(){copyAll(b,'min');};meta.appendChild(tm);meta.appendChild(mn);card.appendChild(meta);
   b.chips.forEach(function(c,ci){if(c.id&&!byId[c.id])return;var x2=c.id?byId[c.id]:null;var ch=el('div','mmp-chip'+(x2?'':' own'));
    if(x2){var a=el('a',null,x2.t);a.href=x2.u;a.target='_blank';a.rel='noopener';a.draggable=false;ch.appendChild(a);}else{ch.appendChild(el('span',null,c.x||''));}
    var rx=el('button','mmp-x','×');rx.type='button';rx.onclick=function(){b.chips.splice(ci,1);render();save();};ch.appendChild(rx);
    onDrag(ch,{t:'chip',di:di,bi:bi,ci:ci});card.appendChild(ch);});
   var add=el('button','mmp-add','+ Add');add.type='button';add.onclick=function(){openPick(b,d);};card.appendChild(add);
   var n=el('textarea','mmp-note');n.placeholder='Notes';n.value=b.note||'';n.oninput=function(){b.note=n.value;save();};
   if(b.note){card.appendChild(n);}else{var na=el('button','mmp-noteadd','+ Note');na.type='button';na.onclick=function(){na.replaceWith(n);n.focus();};card.appendChild(na);}
   onDrag(grip,{t:'block',di:di,bi:bi});onDrag(card,{t:'block',di:di,bi:bi});
   // Keep typing and selecting inside inputs from starting a drag.
   [nm,tm,mn,n].forEach(function(i){i.addEventListener('mousedown',function(){card.draggable=false;});i.addEventListener('blur',function(){card.draggable=true;});});
   dropZone(card,function(dd){
    if(dd.t==='tile'){d.blocks.splice(bi,0,newBlock(dd.s,dd.name));}
    else if(dd.t==='block'){if(dd.di===di&&dd.bi===bi)return;var mv=takeBlock(dd);var at=bi;if(dd.di===di&&dd.bi<bi)at--;d.blocks.splice(at,0,mv);}
    else if(dd.t==='chip'){var it=S.days[dd.di].blocks[dd.bi].chips.splice(dd.ci,1)[0];if(it)b.chips.push(it);}});
   col.appendChild(card);});
  col.appendChild(el('div','mmp-drop','Drop a subject here'));
  dropZone(col,function(dd){if(dd.t==='tile'){d.blocks.push(newBlock(dd.s,dd.name));}else if(dd.t==='block'){var mv=takeBlock(dd);d.blocks.push(mv);}});
  w.appendChild(col);});
 ideas();}
// ---- tray ----
var dayPick=el('div','mmp-daypick');
function openDays(cb){dayPick.innerHTML='';dayPick.appendChild(el('b',null,'Add to which day?'));S.days.forEach(function(d,di){var bt=el('button','mmp-btn ghost small',d.name);bt.type='button';bt.onclick=function(){dayPick.classList.remove('on');cb(di);};dayPick.appendChild(bt);});
 var all=el('button','mmp-btn ghost small','Every day');all.type='button';all.onclick=function(){dayPick.classList.remove('on');S.days.forEach(function(d,di){cb(di);});};dayPick.appendChild(all);
 var no=el('button','mmp-btn ghost small','Cancel');no.type='button';no.onclick=function(){dayPick.classList.remove('on');};dayPick.appendChild(no);dayPick.classList.add('on');dayPick.scrollIntoView({block:'nearest'});}
function buildTray(){var t=$('mmp-tray');Object.keys(SUBJ).forEach(function(s){if(s==='custom')return;var b=el('button','mmp-tile',SUBJ[s].n);b.type='button';b.style.background=SUBJ[s].c;
  onDrag(b,{t:'tile',s:s});b.onclick=function(){openDays(function(di){S.days[di].blocks.push(newBlock(s));render();save();});};t.appendChild(b);});
 var c=el('input','mmp-tile custom');c.placeholder='Type your own, then drag or press Enter';
 c.onkeydown=function(e){if(e.key==='Enter'&&c.value.trim()){var nm=c.value.trim();openDays(function(di){S.days[di].blocks.push(newBlock('custom',nm));render();save();});}};
 c.draggable=true;c.addEventListener('dragstart',function(e){if(!c.value.trim()){e.preventDefault();c.focus();return;}drag={t:'tile',s:'custom',name:c.value.trim()};try{e.dataTransfer.setData('text/plain','mmp');}catch(x){}});
 t.appendChild(c);t.appendChild(dayPick);}
// ---- add picker ----
function openPick(b,d){var box=$('mmp-pick-list');box.innerHTML='';$('mmp-pick-h').textContent='Add to '+b.name+' ('+d.name+')';
 var fit=FIT[b.s]||[];var list=allRes().filter(function(x){return x.s!=='prep';});
 var best=list.filter(function(x){return fit.indexOf(x.s)>-1;});var rest=list.filter(function(x){return fit.indexOf(x.s)<0;});
 function grp(t,arr){if(!arr.length)return;box.appendChild(el('p','sub',t));var ul=el('ul');arr.forEach(function(x){var li=el('li');var bt=el('button',null,x.t);bt.type='button';bt.onclick=function(){b.chips.push({id:x.id});render();save();bt.textContent='✓ '+x.t;};li.appendChild(bt);ul.appendChild(li);});box.appendChild(ul);}
 grp('Best fit for '+b.name,best);grp('Everything else for Unit '+S.unit+' and anytime',rest);
 var own=$('mmp-pick-own');own.value='';own.onkeydown=function(e){if(e.key==='Enter'&&own.value.trim()){b.chips.push({x:own.value.trim()});own.value='';render();save();}};
 $('mmp-pick').classList.add('on');}
$('mmp-pick-close').onclick=function(){$('mmp-pick').classList.remove('on');};
$('mmp-pick').onclick=function(e){if(e.target===this)this.classList.remove('on');};
// ---- exports ----
function fname(ext){return ('Grade '+S.grade+' Unit '+S.unit+' Week '+S.week+' plan.'+ext);}
function rows(){var out=[];S.days.forEach(function(d){d.blocks.forEach(function(b){var items=b.chips.filter(function(c){return !c.id||byId[c.id];});
  if(!items.length)out.push([d.name,b.time||'',b.name,b.min||'','','',b.note||'']);
  items.forEach(function(c,i){var x=c.id?byId[c.id]:null;out.push([d.name,b.time||'',b.name,b.min||'',x?x.t:c.x,x?x.u:'',i===0?(b.note||''):'']);});});});return out;}
function download(name,type,text){var blob=new Blob([text],{type:type});var a=document.createElement('a');a.href=URL.createObjectURL(blob);a.download=name;document.body.appendChild(a);a.click();setTimeout(function(){URL.revokeObjectURL(a.href);a.remove();},1000);}
$('mmp-csv').onclick=function(){var head=['Day','Time','Subject','Minutes','Resource or activity','Link','Notes'];
 var csv=[head].concat(rows()).map(function(r){return r.map(function(v){v=String(v==null?'':v);return /[",\n]/.test(v)?'"'+v.replace(/"/g,'""')+'"':v;}).join(',');}).join('\r\n');
 download(fname('csv'),'text/csv;charset=utf-8','﻿'+csv);status('Downloaded. In Google Sheets: File, Import, Upload.');};
$('mmp-copy').onclick=function(){var esc=function(s){return String(s||'').replace(/[&<>]/g,function(c){return {'&':'&amp;','<':'&lt;','>':'&gt;'}[c];});};
 var html='<h3>'+esc($('mmp-title').textContent)+'</h3><table border="1" cellpadding="6" style="border-collapse:collapse"><tr><th>Day</th><th>Time</th><th>Subject</th><th>Minutes</th><th>Resource or activity</th><th>Notes</th></tr>';
 rows().forEach(function(r){html+='<tr><td>'+esc(r[0])+'</td><td>'+esc(r[1])+'</td><td>'+esc(r[2])+'</td><td>'+esc(r[3])+'</td><td>'+(r[5]?'<a href="'+esc(r[5])+'">'+esc(r[4])+'</a>':esc(r[4]))+'</td><td>'+esc(r[6])+'</td></tr>';});html+='</table>';
 var text=rows().map(function(r){return r.filter(function(v,i){return i!==5;}).join('\t');}).join('\n');
 if(navigator.clipboard&&window.ClipboardItem){navigator.clipboard.write([new ClipboardItem({'text/html':new Blob([html],{type:'text/html'}),'text/plain':new Blob([text],{type:'text/plain'})})]).then(function(){status('Copied. Paste it into a Google Doc.');},function(){fallback();});}else{fallback();}
 function fallback(){var d=document.createElement('div');d.innerHTML=html;d.style.position='fixed';d.style.left='-9999px';document.body.appendChild(d);var r=document.createRange();r.selectNodeContents(d);var s=window.getSelection();s.removeAllRanges();s.addRange(r);try{document.execCommand('copy');status('Copied. Paste it into a Google Doc.');}catch(e){status('Copy did not work in this browser. Try the Google Sheets download.');}s.removeAllRanges();d.remove();}};
$('mmp-backup').onclick=function(){download(fname('json'),'application/json',JSON.stringify({mmmdPlanner:2,plan:S},null,1));status('Backup saved. Open it here anytime.');};
$('mmp-open').onclick=function(){$('mmp-file').click();};
$('mmp-file').onchange=function(){var f=this.files[0];if(!f)return;var r=new FileReader();r.onload=function(){try{var o=JSON.parse(r.result);if(!o||!o.plan||!o.plan.days)throw 1;S=o.plan;
  if(C.grades.indexOf(S.grade)<0)S.grade=C.grades[0];$('mmp-grade').value=S.grade;$('mmp-unit').value=S.unit;$('mmp-week').value=S.week;$('mmp-date').value=S.weekOf||'';render();save();status('Backup opened.');}catch(e){status('That file is not a planner backup.');}};r.readAsText(f);this.value='';};
$('mmp-print').onclick=function(){window.print();};
$('mmp-clear').onclick=function(){if(!window.confirm('Start this week over? Your subjects stay, and everything in them is cleared.'))return;S.days.forEach(function(d){d.blocks.forEach(function(b){b.chips=[];b.note='';});});render();save();};
$('mmp-fill').onclick=function(){var has=S.days.some(function(d){return d.blocks.some(function(b){return b.chips.some(function(c){return c.id;});});});
 if(has&&!window.confirm('Fill this week from your library? Resources in your subjects are replaced. Your own activities and notes stay.'))return;fill();};
// ---- load ----
function load(){var p=lsGet(key(S.grade,S.unit,S.week));var keep={grade:S.grade,unit:S.unit,week:S.week};
 if(p&&p.days){S=p;S.grade=keep.grade;S.unit=keep.unit;S.week=keep.week;if(!S.weekOf)S.weekOf=mondayOf(new Date());status('Opened your saved plan');render();}
 else{S.days=template();S.weekOf=mondayOf(new Date());status('');fill();}
 $('mmp-date').value=S.weekOf;$('mmp-sum').style.display='none';}
C.grades.forEach(function(g){var o=el('option',null,g==='K'?'Kindergarten':'Grade '+g);o.value=g;$('mmp-grade').appendChild(o);});
for(var u=1;u<=10;u++){var o=el('option',null,'Unit '+u);o.value=u;$('mmp-unit').appendChild(o);}
Object.keys(C.eds).forEach(function(k){var o=el('option',null,C.eds[k]);o.value=k;$('mmp-ed').appendChild(o);});
S={grade:C.grades[0],unit:1,week:1,days:[]};
var last=lsGet('mmmd_plan2_last');if(last){if(C.grades.indexOf(last.g)>-1)S.grade=last.g;S.unit=+last.u||1;S.week=+last.w||1;}
try{var se=localStorage.getItem('mmmd_ed');if(se&&C.eds[se])$('mmp-ed').value=se;}catch(e){}
if(!C.complete){$('mmp-ed').value='';var edl=$('mmp-ed').closest('label');if(edl)edl.style.display='none';}
$('mmp-grade').value=S.grade;$('mmp-unit').value=S.unit;$('mmp-week').value=S.week;
['mmp-grade','mmp-unit','mmp-week'].forEach(function(id){$(id).onchange=function(){S={grade:$('mmp-grade').value,unit:+$('mmp-unit').value,week:+$('mmp-week').value,days:[]};lsSet('mmmd_plan2_last',{g:S.grade,u:S.unit,w:S.week});load();};});
$('mmp-date').onchange=function(){S.weekOf=this.value?mondayOf(this.value+'T12:00:00'):mondayOf(new Date());this.value=S.weekOf;ideaPage=0;render();save();};
$('mmp-ed').onchange=function(){try{localStorage.setItem('mmmd_ed',this.value);}catch(e){}ideaPage=0;render();status(this.value?'Showing only resources made for the '+C.eds[this.value]:'Showing resources for every edition');};
// ---- AI ----
if(C.ai){$('mmp-aibtn').style.display='';$('mmp-setbtn').style.display='';if(!lsGet('mmmd_plan2_tpl'))$('mmp-setup').classList.add('on');}
$('mmp-setbtn').onclick=function(){$('mmp-setup').classList.toggle('on');};
$('mmp-setgo').onclick=function(){var b=this,txt=$('mmp-daytext').value.trim();if(txt.length<5){status('Tell me a little about your day first.');return;}
 b.disabled=true;b.textContent='Building your week…';var f=new FormData();[['action','mmmd_plan_setup'],['nonce',C.nonce],['text',txt]].forEach(function(p){f.append(p[0],p[1]);});
 fetch(C.ajax,{method:'POST',body:f,credentials:'same-origin'}).then(function(r){return r.json();}).catch(function(){return {success:false,data:'Could not reach the site. Check your connection.'};}).then(function(r){
  b.disabled=false;b.textContent='Build my week';
  if(!r||!r.success){status((r&&r.data)||'Something went wrong. Try again.');return;}
  var had=false;var old={};S.days.forEach(function(d){old[d.name]={};d.blocks.forEach(function(x){if(x.chips.length||x.note){had=true;(old[d.name][x.s]=old[d.name][x.s]||[]).push(x);}});});
  S.days=r.data.days.map(function(d){return {name:d.name,blocks:d.blocks.map(function(x){var n=newBlock(SUBJ[x.s]?x.s:'custom',x.name||null);n.time=x.time||'';n.min=x.min&&x.min!=='0'?x.min:'';var o=old[d.name]&&old[d.name][n.s]&&old[d.name][n.s].shift();if(o){n.chips=o.chips;n.note=o.note;}return n;})};});
  $('mmp-setup').classList.remove('on');if(had){render();save();}else{fill();}setTimeout(function(){status('Your week is set up. Change anything you like, and it will be remembered for next week.');},600);});};
function aiLeft(){if(C.aiLeft!==null&&C.aiLeft!==undefined)$('mmp-aileft').textContent=C.aiLeft+' AI plans left this month';}
aiLeft();
$('mmp-aibtn').onclick=function(){$('mmp-ai').classList.toggle('on');};
$('mmp-aigo').onclick=function(){var b=this;b.disabled=true;b.textContent='Drafting your week…';
 var sched=S.days.map(function(d){return {name:d.name,blocks:d.blocks.map(function(x){return {name:x.name,s:x.s,min:x.min,time:x.time};})};});
 var f=new FormData();[['action','mmmd_plan_ai'],['nonce',C.nonce],['grade',S.grade],['unit',S.unit],['week',S.week],['schedule',JSON.stringify(sched)],['groups',$('mmp-groups').value],['behind',$('mmp-behind').value],['extra',$('mmp-extra').value],['edition',$('mmp-ed').value]].forEach(function(p){f.append(p[0],p[1]);});
 fetch(C.ajax,{method:'POST',body:f,credentials:'same-origin'}).then(function(r){return r.json();}).catch(function(){return {success:false,data:'Could not reach the site. Check your connection.'};}).then(function(r){
  b.disabled=false;b.textContent='Draft my week';var s=$('mmp-sum');
  if(!r||!r.success){s.textContent=(r&&r.data)||'Something went wrong. Try again.';s.style.display='block';return;}
  Object.keys(r.data.cells||{}).forEach(function(k){var p=k.split('|');var blk=S.days[+p[0]]&&S.days[+p[0]].blocks[+p[1]];if(blk)blk.chips=r.data.cells[k];});
  Object.keys(r.data.notes||{}).forEach(function(k){var p=k.split('|');var blk=S.days[+p[0]]&&S.days[+p[0]].blocks[+p[1]];if(blk)blk.note=blk.note?blk.note+'\n'+r.data.notes[k]:r.data.notes[k];});
  if(r.data.left!==null&&r.data.left!==undefined){C.aiLeft=r.data.left;aiLeft();}
  s.textContent=r.data.summary||'Here is your draft. Move anything around.';s.style.display='block';$('mmp-ai').classList.remove('on');render();save();
  if(C.ts){var t=$('mmp-ts');t.innerHTML='';t.appendChild(document.createTextNode('Want help planning the whole unit this way, with other teachers? '));var a=el('a',null,'Join The Thinking Space');a.href=C.ts;t.appendChild(a);t.style.display='';}});};
/* ===== BEGIN planner v2 (Nov 6 2026). Only runs when V2 is true. To undo: delete everything from BEGIN to END. ===== */
var V2=!/[?&]mmv2=0/.test(location.search);
if(V2){(function(){try{
 var root=$('mmp');root.classList.add('v2');
 var panels=[].filter.call(root.children,function(c){return c.classList.contains('mmp-panel');});
 var p1=panels[0],p2=panels[1];p1.id='mmp-p1';p2.id='mmp-p2';
 var pickers=p1.querySelector('.mmp-top');var groups=[].slice.call(p1.querySelectorAll('.mmp-group'));
 var existing=!!(lsGet('mmmd_plan2_tpl')||lsGet('mmmd_plan2_last'));
 if(lsGet('mmmd_plan_first_seen')===null&&existing)lsSet('mmmd_plan_first_hide',1);
 lsSet('mmmd_plan_first_seen',1);
 function addDays(iso,n){var d=new Date(iso+'T12:00:00');d.setDate(d.getDate()+n);return d.toISOString().slice(0,10);}
 // ---- top bar: week arrows and collapsed pickers ----
 var bar=el('div','mmp-panel');bar.id='mmp-topbar';
 var row=el('div','mmp-tb-row');
 var prev=el('button','mmp-btn ghost small','‹ Last week');prev.type='button';
 var sumEl=el('div','mmp-tb-sum');
 var next=el('button','mmp-btn ghost small','Next week ›');next.type='button';
 var chg=el('button','mmp-btn ghost small','Change grade, unit or edition');chg.type='button';
 row.appendChild(prev);row.appendChild(sumEl);row.appendChild(next);row.appendChild(chg);bar.appendChild(row);
 var pk=el('div','mmp-tb-pick');pk.appendChild(pickers);bar.appendChild(pk);
 root.insertBefore(bar,root.firstChild);
 chg.onclick=function(){pk.classList.toggle('on');lsSet('mmmd_plan_first_picked',1);};
 function stepWeek(dir){var u=+S.unit,w=+S.week,base=S.weekOf||mondayOf(new Date());var nw=w+dir,nu=u;
  if(nw>3){nw=1;nu=u+1;}if(nw<1){nw=3;nu=u-1;}
  if(nu<1||nu>10){status('That is the edge of the units.');return;}
  $('mmp-unit').value=nu;$('mmp-week').value=nw;$('mmp-week').onchange();
  S.weekOf=addDays(base,7*dir);$('mmp-date').value=S.weekOf;ideaPage=0;render();save();}
 prev.onclick=function(){stepWeek(-1);};next.onclick=function(){stepWeek(1);};
 // ---- tools (plan it, save or share) move below the week ----
 var tools=el('div','mmp-panel');tools.id='mmp-tools';groups.forEach(function(g){tools.appendChild(g);});
 root.insertBefore(tools,p2);
 // ---- first week checklist ----
 var fb=el('div','mmp-first');fb.id='mmp-first';root.insertBefore(fb,bar.nextSibling);
 $('mmp-days').addEventListener('click',function(e){var a=e.target.closest?e.target.closest('a'):null;if(a)lsSet('mmmd_plan_first_opened',1);});
 function check(){if(lsGet('mmmd_plan_first_hide')){fb.style.display='none';return;}
  var filled=S.days.some(function(d){return d.blocks.some(function(b){return b.chips.some(function(c){return c.id;});});});
  var noted=S.days.some(function(d){return d.blocks.some(function(b){return b.note;});});
  var steps=[['Check your grade and unit are right',!!(lsGet('mmmd_plan2_last')||lsGet('mmmd_plan_first_picked'))],['Fill your week from your library',filled],['Add a note to one block',noted],['Open a resource to see its files',!!lsGet('mmmd_plan_first_opened')]];
  var left=steps.filter(function(s){return !s[1];}).length;
  fb.style.display='';fb.innerHTML='';fb.appendChild(el('b',null,left?'Your first week':'Your first week is set up'));
  var ul=el('ul');steps.forEach(function(s){ul.appendChild(el('li',s[1]?'done':'',(s[1]?'✓ ':'○ ')+s[0]));});fb.appendChild(ul);
  var hb=el('button','mmp-mini',left?'Hide this':'Done');hb.type='button';hb.onclick=function(){lsSet('mmmd_plan_first_hide',1);fb.style.display='none';};fb.appendChild(hb);}
 function summary(){var t=$('mmp-title').textContent;var wk=S.weekOf?new Date(S.weekOf+'T12:00:00').toLocaleDateString(undefined,{month:'long',day:'numeric'}):'';var ed=$('mmp-ed').value;
  sumEl.textContent=t+(wk?' · Week of '+wk:'')+(ed&&C.eds[ed]?' · '+C.eds[ed]:'');}
 // ---- holidays, days off and half days ----
 function nth(y,m,dow,n){var d=new Date(y,m,1),c=0;for(var i=0;i<40;i++){if(d.getDay()===dow){c++;if(c===n)return d.getDate();}d.setDate(d.getDate()+1);}return 0;}
 function lastMon(y,m){var d=new Date(y,m+1,0);while(d.getDay()!==1)d.setDate(d.getDate()-1);return d.getDate();}
 function holName(iso){var y=+iso.slice(0,4),m=+iso.slice(5,7)-1,d=+iso.slice(8,10),dt=new Date(y,m,d),dow=dt.getDay();
  var fixed={'0-1':"New Year's Day",'5-19':'Juneteenth','6-4':'Independence Day','10-11':'Veterans Day','11-25':'Christmas Day'};
  var k=m+'-'+d;if(fixed[k]&&dow>0&&dow<6)return fixed[k];
  var f=new Date(y,m,d+1),b=new Date(y,m,d-1);
  if(dow===5){var fk=f.getMonth()+'-'+f.getDate();if(fixed[fk]&&f.getDay()===6)return fixed[fk]+' (observed)';}
  if(dow===1){var bk=b.getMonth()+'-'+b.getDate();if(fixed[bk]&&b.getDay()===0)return fixed[bk]+' (observed)';}
  if(m===0&&dow===1&&d===nth(y,0,1,3))return 'Martin Luther King Jr. Day';
  if(m===1&&dow===1&&d===nth(y,1,1,3))return "Presidents' Day";
  if(m===4&&dow===1&&d===lastMon(y,4))return 'Memorial Day';
  if(m===8&&dow===1&&d===nth(y,8,1,1))return 'Labor Day';
  if(m===9&&dow===1&&d===nth(y,9,1,2))return "Indigenous Peoples' Day";
  if(m===10&&dow===4&&d===nth(y,10,4,4))return 'Thanksgiving';
  if(m===10&&dow===5&&d===nth(y,10,4,4)+1)return 'Day after Thanksgiving';
  return '';}
 function decorate(){var cols=$('mmp-days').children;if(!S.off)S.off={};if(!S.half)S.half={};
  S.days.forEach(function(d,i){var col=cols[i];if(!col)return;var old=col.querySelector('.mmp-daymeta');if(old)old.remove();
   var di=DAYS.indexOf(d.name);var iso=S.weekOf?addDays(S.weekOf,di<0?i:di):'';var meta=el('div','mmp-daymeta');
   if(iso)meta.appendChild(el('span','dt',new Date(iso+'T12:00:00').toLocaleDateString(undefined,{month:'short',day:'numeric'})));
   var hol=iso?holName(iso):'';var off=!!S.off[d.name],half=!!S.half[d.name];
   col.classList.toggle('off',off);col.classList.toggle('half',half);
   if(off)meta.appendChild(el('span','badge off',hol?hol+': day off':'Day off'));else if(hol)meta.appendChild(el('span','badge hol',hol));
   if(half&&!off)meta.appendChild(el('span','badge half','Half day'));
   var acts=el('div','tgl');
   function mk(t,fn){var b=el('button','mmp-mini',t);b.type='button';b.onclick=fn;acts.appendChild(b);}
   if(off){mk('Undo day off',function(){delete S.off[d.name];render();save();});}
   else{mk('Mark day off',function(){S.off[d.name]=true;render();save();status('Marked off. Use Fill from my library to spread this week across your open days.');});
    mk(half?'Not a half day':'Half day',function(){if(half)delete S.half[d.name];else S.half[d.name]=true;render();save();});}
   meta.appendChild(acts);var nm=col.querySelector('.mmp-dayname');if(nm)nm.after(meta);});}
 var _render=render;render=function(){_render();try{decorate();summary();check();}catch(e){if(window.console)console.error('planner v2',e);}};
 // Fill from my library skips days that are off and spreads their lessons across the open days.
 var _dayNum=dayNum;dayNum=function(n){if(S&&S.off&&S.off[n])return null;return _dayNum(n);};
 function remap(list){var out=[];list.forEach(function(n){var nm=DAYS[n-1];if(!(S.off&&S.off[nm])){if(out.indexOf(n)<0)out.push(n);return;}
  var alt=null,k;for(k=n+1;k<=5;k++){if(!S.off[DAYS[k-1]]&&list.indexOf(k)<0&&out.indexOf(k)<0){alt=k;break;}}
  if(!alt){for(k=n-1;k>=1;k--){if(!S.off[DAYS[k-1]]&&list.indexOf(k)<0&&out.indexOf(k)<0){alt=k;break;}}}
  if(alt)out.push(alt);});return out;}
 var _fill=fill;fill=function(){var r=C.res[S.grade];var open=DAYS.filter(function(n){return !(S.off&&S.off[n]);});
  if(r){(r.units[S.unit]||[]).forEach(function(x){if(!x._d0)x._d0=(x.d||[]).slice();x.d=(open.length&&open.length<DAYS.length)?remap(x._d0):x._d0.slice();});}
  _fill();};
}catch(e){if(window.console)console.error('planner v2 setup',e);}})();}
/* ===== END planner v2 ===== */
/* BEGIN files v1 (Open this week's files). Remove everything between BEGIN and END to take it out. Add ?mmfiles=0 to hide it. */
if(V2&&!/[?&]mmfiles=0/.test(location.search)){(function(){try{
var tools=$('mmp-tools');if(!tools)return;
var grp=el('div','mmp-group');grp.appendChild(el('b',null,'Get the files'));
var open=el('button','mmp-btn','Open this week’s files');open.type='button';open.id='mmp-filesbtn';grp.appendChild(open);
tools.appendChild(grp);
var box=el('div','mmp-panel');box.id='mmp-files';box.style.display='none';
tools.parentNode.insertBefore(box,tools.nextSibling);
var data=null,sel={};
function ajax(fields){var f=new FormData();Object.keys(fields).forEach(function(k){var v=fields[k];if(Array.isArray(v)){v.forEach(function(x){f.append(k+'[]',x);});}else f.append(k,v);});
 return fetch(C.ajax,{method:'POST',body:f,credentials:'same-origin'}).then(function(r){return r.json();}).catch(function(){return {success:false,data:'Could not reach the site. Check your connection.'};});}
function weekIds(){var days=[],seen={};S.days.forEach(function(d){var ids=[];d.blocks.forEach(function(b){b.chips.forEach(function(c){if(c.id&&byId[c.id]&&!seen[d.name+c.id]){seen[d.name+c.id]=1;ids.push(c.id);}});});if(ids.length)days.push({name:d.name,ids:ids});});return days;}
function load(){
 var days=weekIds();box.innerHTML='';box.style.display='block';
 if(!days.length){box.appendChild(el('p','sub','Nothing is in your week yet. Add resources to your days first, then come back here for the files.'));return;}
 var all={};days.forEach(function(d){d.ids.forEach(function(i){all[i]=1;});});
 box.appendChild(el('p','sub','Finding your files…'));
 ajax({action:'mmmd_wk_files',nonce:C.nonce,mode:'status',ed:($('mmp-ed')||{}).value||'',unit:S.unit,ids:Object.keys(all)}).then(function(r){
  if(!r||!r.success){box.innerHTML='';box.appendChild(el('p','sub',(r&&r.data)||'Something went wrong. Please try again.'));return;}
  data=r.data;sel={};render2(days);});}
function byPid(){var m={};data.items.forEach(function(x){m[x.id]=x;});return m;}
function render2(days){
 box.innerHTML='';var m=byPid();
 var t=el('p','sub','Nothing counts until you press the download button at the bottom. Tick only what you need for now.');box.appendChild(t);
 var seenK={},list=[],any=false,needEd=false;
 days.forEach(function(d){var rows=[];
  d.ids.forEach(function(id){var p=m[id];if(!p)return;
   if(p.state==='edition'){needEd=true;return;}
   p.files.forEach(function(f){if(seenK[f.k]){seenK[f.k].days.push(d.name);return;}var r={p:p,f:f,days:[]};seenK[f.k]=r;rows.push(r);});});
  list.push({name:d.name,rows:rows});});
 list.forEach(function(g){
  if(!g.rows.length)return;any=true;
  box.appendChild(el('p','sub',g.name));
  var ul=el('ul');ul.style.listStyle='none';ul.style.padding='0';ul.style.margin='0 0 10px';
  g.rows.forEach(function(x){var f=x.f;var li=el('li');li.style.cssText='display:flex;gap:8px;align-items:flex-start;padding:4px 0';
   var lab=el('label');lab.style.cssText='display:flex;gap:8px;align-items:flex-start;flex:1;cursor:pointer';
   var cb=document.createElement('input');cb.type='checkbox';cb.checked=!!sel[f.k];
   if(f.st!=='ok'){cb.disabled=true;}
   cb.onchange=function(){if(cb.checked)sel[f.k]=f;else delete sel[f.k];bar();};
   var st=(byId[x.p.id]&&byId[x.p.id].t)||x.p.title;var lb=String(f.label||'').replace(/^[\s(),]+|[\s(),]+$/g,'');
   var sp=el('span');var bt=el('b',null,st);sp.appendChild(bt);
   if(lb&&lb!==st){var sm=el('small',null,lb);sm.style.cssText='display:block;color:#555';sp.appendChild(sm);}
   if(x.days.length){var al=el('small','','Also used '+x.days.join(', '));al.style.cssText='display:block;color:#888';sp.appendChild(al);}
   lab.appendChild(cb);lab.appendChild(sp);li.appendChild(lab);
   var note=null;
   if(f.st==='annual')note='Included with the annual plan';
   else if(f.st==='locked')note='Opens '+(f.next||'later');
   else if(f.today)note='Free to reopen today';
   else if(f.month)note='Opened before, no monthly download used';
   if(note){var n=el('em',null,note);n.style.cssText='font-size:.85em;color:#145252;white-space:nowrap';li.appendChild(n);}
   ul.appendChild(li);});
  box.appendChild(ul);});
 if(needEd)box.appendChild(el('p','sub','Some resources come in more than one edition. Choose your edition at the top (Change grade, unit or edition), then press Open this week’s files again.'));
 if(!any&&!needEd)box.appendChild(el('p','sub','None of the resources in this week have subscriber files to open here.'));
 var b=el('div');b.id='mmp-filesbar';b.style.cssText='position:sticky;bottom:0;background:#fff;border-top:1px solid #E6EDED;padding:10px 0;margin-top:8px';
 box.appendChild(b);bar();}
function cost(){var d=0,mo=0,n=0;Object.keys(sel).forEach(function(k){var f=sel[k];n++;if(!f.today)d++;if(!f.month&&data.monthLeft!==null)mo++;});return {n:n,d:d,mo:mo};}
function bar(){var b=$('mmp-filesbar');if(!b)return;b.innerHTML='';var c=cost();
 var msg,ok=true;
 if(!c.n){msg='Tick the files you want to open.';ok=false;}
 else{
  var parts=[];
  if(data.dailyLeft!==null){parts.push('uses '+c.d+' of the '+data.dailyLeft+' downloads you have left today');if(c.d>data.dailyLeft){ok=false;msg='That is '+(c.d-data.dailyLeft)+' more than you have left today. Untick '+(c.d-data.dailyLeft)+' to continue.';}}
  if(ok&&data.monthLeft!==null){parts.push(c.mo+' of the '+data.monthLeft+' left this month');if(c.mo>data.monthLeft){ok=false;msg='That is '+(c.mo-data.monthLeft)+' more than you have left this month. Untick '+(c.mo-data.monthLeft)+' to continue.';}}
  if(ok)msg=c.n+' file'+(c.n>1?'s':'')+' ticked'+(parts.length?': '+parts.join(', ')+'.':'.');}
 var p=el('p',null,msg);p.style.margin='0 0 8px';b.appendChild(p);
 var go=el('button','mmp-btn'+(ok?'':' ghost'),c.n?'Download '+c.n+' file'+(c.n>1?'s':''):'Download');go.type='button';go.disabled=!ok;
 if(!ok)go.style.opacity='.5';
 go.onclick=function(){run(go);};b.appendChild(go);}
function run(go){
 var keys=Object.keys(sel);if(!keys.length)return;go.disabled=true;go.textContent='Getting your links…';
 ajax({action:'mmmd_wk_files',nonce:C.nonce,mode:'links',keys:keys}).then(function(r){
  if(!r||!r.success||!r.data.links.length){go.textContent='Download';go.disabled=false;window.alert((r&&r.data&&typeof r.data==='string')?r.data:'Those files could not be opened right now. Please try again.');return;}
  var links=r.data.links,i=0;go.textContent='Downloading 1 of '+links.length+'…';
  (function next(){if(i>=links.length){go.textContent='Done. Check your downloads folder.';setTimeout(load,2500);return;}
   var fr=document.createElement('iframe');fr.style.display='none';fr.src=links[i].url;document.body.appendChild(fr);
   setTimeout(function(){fr.parentNode&&fr.parentNode.removeChild(fr);},60000);
   i++;go.textContent='Downloading '+Math.min(i+1,links.length)+' of '+links.length+'…';setTimeout(next,1400);})();
  var note=el('p','sub','If your browser asks to allow multiple downloads, choose Allow.');$('mmp-filesbar').appendChild(note);});}
open.onclick=load;
}catch(e){console.error('planner files setup',e)}})();}
/* END files v1 */
buildTray();load();
})();
</script>
</div>
