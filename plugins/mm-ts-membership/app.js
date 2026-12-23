
(function(){

var MM=window.MMTSM||{};
/* 0.18.0: wording, course, lessons, strategies, badges, quiz and checklist come from Thinking Space > Content */
function WD(k,d){var w=(MM.content&&MM.content.words)||{};return (w[k]!==undefined&&w[k]!==null&&w[k]!=='')?w[k]:d}
function WDE(k,d){var w=(MM.content&&MM.content.words)||{};return (w[k]!==undefined&&w[k]!==null&&w[k]!==''&&w[k]!==d)?esc(w[k]):d}
function slotKey(){
 if(S.view==='paths'&&S.pv!=null&&S.pc===null){var pq=PATHS[S.pv],x=pq&&pq.s[S.pstep||0];return x?x.key||'':''}
 if(S.view==='workshops'&&S.workshop!==null)return (S.shops[S.workshop]||{}).key||'';
 if(/^coll\d+$/.test(S.view)&&S.ep!==null){var cc=COLLS[+S.view.slice(4)];var ci_=cc&&cc.items[S.ep];return ci_?'cl:'+cc.id+':'+ci_.id:''}
 if(S.view==='library'&&S.li!==null){var it_=libList()[S.li];return (it_&&it_[3])||S.lib+':'+S.li}
 if(S.view==='courses'&&S.lesson!==null){return (LES[S.lesson]||{}).k||''}
 return '';
}
function realUrl(){var k=slotKey();return k&&MM.videos&&MM.videos[k]?MM.videos[k]:''}
/* 0.17.0: real video thumbnail on a card, when a Bunny CDN hostname is saved in Settings. If it cannot load, the card keeps its color. */
function thumbImg(key){var u=key&&MM.thumbs&&MM.thumbs[key];if(!u)return '';return '<img class="wimg" src="'+esc(u)+'" alt="" loading="lazy" onerror="this.remove()">'}
var T0=Date.now();function iframeHtml(u){if(Date.now()-T0>40*36e5){location.reload();return ''}return '<div class="player vid" id="player"><div class="pstage"><iframe id="vf" src="'+u+'" loading="lazy" allow="accelerometer; gyroscope; autoplay; encrypted-media; picture-in-picture; fullscreen" allowfullscreen title="Video"></iframe></div></div>'}
function mmWarn(m){try{toast(m)}catch(e){}}
function mmSend(p,d){var b=JSON.stringify(d);return fetch(MM.rest+p,{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json','X-WP-Nonce':MM.nonce},body:b,keepalive:b.length<60000})}
function mmCheck(p,r){
 var quiet=(p==='progress'||p==='read');
 if(r.status===401){if(!quiet)mmWarn('You have been signed out, so that did not save. Refresh the page and sign in again.');return}
 if(!r.ok){if(!quiet)mmWarn('That did not save. Refresh the page and try again.');return}
 if(p==='comment'||p==='reflect'||p==='team'||p==='state'){try{r.clone().json().then(function(j){if(j&&j.ok===false)mmWarn(p==='comment'?'That comment did not save. You may have reached the hourly limit, so please try again later.':'That did not save. Please try again.')}).catch(function(){})}catch(e){}}
}
/* Sends a save to the site. If the login token has timed out (a tab left open for a day), it gets a fresh one and tries once more. The member is told whenever a save does not go through. */
function mmPost(p,d){
 var fail={ok:false,status:0,json:function(){return Promise.resolve({ok:false})},clone:function(){return fail}};
 try{return mmSend(p,d).then(function(r){
  if(r.status===403&&MM.ajax){
   return fetch(MM.ajax+'?action=rest-nonce',{credentials:'same-origin'}).then(function(x){return x.ok?x.text():''}).then(function(n){
    n=String(n||'').trim();
    if(!/^[a-f0-9]{6,20}$/i.test(n)){mmCheck(p,r);return r}
    MM.nonce=n;
    return mmSend(p,d).then(function(r2){mmCheck(p,r2);return r2});
   }).catch(function(){mmCheck(p,r);return r});
  }
  mmCheck(p,r);return r;
 }).catch(function(){if(p!=='progress'&&p!=='read')mmWarn('That did not save. Check your connection and try again.');return fail})}catch(e){return Promise.resolve(fail)}
}
var _pl=null,_lastSave=0;
function initVideo(){
 var f=document.getElementById('vf');if(!f||!window.playerjs)return;
 var key=slotKey();
 try{
  var pl=new playerjs.Player(f);_pl=pl;
  pl.on('ended',function(){pEnd();mmPost('progress',{key:key,s:1e6,d:1})});
  pl.on('timeupdate',function(t){try{var d=typeof t==='string'?JSON.parse(t):t;var n=Date.now();if(n-_lastSave>15000&&d.seconds>0){_lastSave=n;mmPost('progress',{key:key,s:d.seconds,d:d.duration})}}catch(e){}});
 }catch(e){}
}
var $=function(s){return document.querySelector(s)};
var esc=function(s){return String(s).replace(/[&<>"']/g,function(c){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]})};
var initials=function(n){return n.trim().split(/\s+/).filter(Boolean).slice(0,2).map(function(w){return w[0].toUpperCase()}).join('')||'?'};
var first=function(n){return n.trim().split(/\s+/)[0]||'friend'};
var AVC=['--site-primary','--site-accent','--site-peach','--site-yellow','--site-secondary','--site-deeppink'];
var avColor=function(n){var h=0;for(var i=0;i<n.length;i++)h=(h*31+n.charCodeAt(i))%AVC.length;return 'var('+AVC[h]+')'};
var av=function(n,sm){return '<span class="av'+(sm?' sm':'')+'" style="background:'+avColor(n)+'" aria-hidden="true">'+esc(initials(n))+'</span>'};
var tick='<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7"/></svg>';
var ICON={
 home:'<path d="M4 11l8-6 8 6v8a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1z"/>',
 list:'<path d="M5 7l2 2 3-3M5 15l2 2 3-3M13 8h6M13 16h6"/>',
 play:'<circle cx="12" cy="12" r="9"/><path d="M10 9l5 3-5 3z"/>',
 plan:'<path d="M4 20l4-1L19 8l-3-3L5 16z"/><path d="M14 7l3 3"/>',
 team:'<circle cx="9" cy="9" r="3"/><path d="M3 19c0-3 3-5 6-5s6 2 6 5"/><circle cx="17" cy="8" r="2.5"/><path d="M16 14c3 0 5 1.5 5 4"/>',
 lock:'<rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/>',
 badge:'<circle cx="12" cy="9" r="5"/><path d="M9 13.5L7.5 21 12 18.5 16.5 21 15 13.5"/>',
 fs:'<path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/>',
 pause:'<path d="M8 5v14M16 5v14"/>',
 dl:'<path d="M12 4v11M7 11l5 5 5-5M5 20h14"/>',
 print:'<path d="M7 9V4h10v5"/><path d="M7 17H5a1 1 0 0 1-1-1v-4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v4a1 1 0 0 1-1 1h-2"/><path d="M7 14h10v6H7z"/>',
 book:'<path d="M5 4h11a3 3 0 0 1 3 3v13H8a3 3 0 0 1-3-3z"/><path d="M9 9h6"/>',
 x:'<path d="M6 6l12 12M18 6L6 18"/>',
 search:'<circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/>',
 chart:'<path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/>',
 bell:'<path d="M18 8a6 6 0 10-12 0c0 7-3 9-3 9h18s-3-2-3-9M13.7 21a2 2 0 01-3.4 0"/>',
 chat:'<path d="M4 5h16v11H9l-5 4z"/><path d="M8 9.5h8M8 12.5h5"/>'
};
var ic=function(k,s){s=s||22;return '<svg width="'+s+'" height="'+s+'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'+ICON[k]+'</svg>'};

document.addEventListener('change',function(e){var k=e.target&&e.target.getAttribute&&e.target.getAttribute('data-fsel');if(!k)return;S[k]=e.target.value;render();var n=document.querySelector('[data-fsel="'+k+'"]');if(n)n.focus()});

/* ---------- strategies ---------- */
var SRC={ours:{l:"Toluca's",k:'k0'},glad:{l:'GLAD',k:'k5'},kagan:{l:'Kagan',k:'k1'},trend:{l:'Research-based',k:'k2'},hands:{l:'Hands-on',k:'k4'}};
function T(src,n,line,best,group,mins,mats,prep,run,say,look,slip,hands,why){return {src:src,n:n,line:line,best:best,group:group,mins:mins,mats:mats,prep:prep,run:run,say:say,look:look,slip:slip,hands:hands,why:why||''}}
var ST=((MM.content||{}).strats||[]).map(function(x){var t=T(x.src||'ours',x.n,x.line,x.best,x.group,x.mins,x.mats||[],x.prep||[],x.run||[],x.say||'',x.look||'',x.slip||'',x.hands||'',x.why||'');t.id=x.id||x.n;t.cat=x.cat||'';t.hide=!!x.hide;return t});
var CATS=['Engagement','Language-building','Differentiation','Processing','Checking understanding','Comprehension','Planning'];
var CATI={'Engagement':['team','k4'],'Language-building':['chat','k1'],'Differentiation':['badge','k5'],'Processing':['list','k0'],'Checking understanding':['play','k2'],'Comprehension':['book','k3'],'Planning':['plan','k0']};
var CATOF={};ST.forEach(function(x){if(x.cat)CATOF[x.id]=x.cat});
var INP={
'Read the Text Twice':[['text','Title of the text','text','For example, the week\u2019s anchor text'],['stumble','Words or lines students may stumble on','area','One per line'],['mark','What students will mark on the second read','text','A clue, a confusing word or a question']],
'Annotate the Assessment':[['q1','Test question 1','area','Paste the question exactly as it appears on the test'],['task1','What question 1 is really asking','text','In your own words'],['q2','Test question 2','area','Paste the second question'],['key','Key words to underline','text','For example, best, mostly, because']],
'The Bridge':[['lessons','This week\u2019s lessons','area','One lesson per line'],['skills','Skills the end of week assessment asks','area','One skill per line']],
'Comparison Grid':[['concept','The concept','text','For example, how a plant grows'],['steps','Four or five steps','area','One step per line'],['pics','Picture or label for the first step','text','']],
'Part Experts':[['parts','The four parts of the text','area','One part per line'],['q','The question that needs every part to answer','text','']],
'Sentence Strip Rebuild':[['para','Model paragraph','area','One sentence per line, in the correct order'],['clue','Clue words students should find','text','For example, first, next, because']],
'Huddle and Call a Number':[['qs','Your questions','area','One question per line']],
'Partner Turns':[['prompt','Your prompt','text','A question with more than one good answer'],['stem','Sentence stem','text','Optional']],
'Quiz and Swap':[['cards','Card questions and answers','area','One per line, like: question = answer']],
'Solve and Coach':[['probs','Problems','area','One per line'],['coach','A coaching question to model','text','For example, What do you notice first?']],
'Answer Reveal':[['cards','Question cards','area','One question per line']],
'Retrieval Brain Dump':[['topic','Topic from last week','text',''],['key','The key idea students should remember','text','']],
'Mini Whiteboard Check':[['qs','Three questions, easy to hard','area','One per line'],['reteach','What you will reteach if half the class misses it','text','']],
'Think-Aloud Modeling':[['move','The thinking move you will show','text','For example, asking a question'],['stops','Three places to stop and what you will say','area','One per line']],
'Partner Repeated Reading':[['passage','Passage title','text',''],['focus','What a smooth read sounds like','text','For example, reading in phrases']],
'Cut-Up Story Sequencing':[['story','The story, one sentence per line, in order','area','']],
'Character, Plot and Theme Cards':[['chars','Character cards','area','One per line'],['probs','Problem cards','area','One per line'],['themes','Theme cards','area','One per line']],
'Sort and Build Words':[['pattern','The sound or spelling pattern','text',''],['words','Eight to ten words','area','One per line']],
'Gallery Walk':[['stations','Station questions','area','One question per line']]
};
var USE={
'Read the Text Twice':[['text'],[],['mark','stumble'],['mark']],
'Annotate the Assessment':[['q1'],['task1','key'],['q2'],['q1','q2']],
'The Bridge':[['lessons'],['skills'],['lessons','skills'],[]],
'Comparison Grid':[['concept','steps'],['pics'],['steps'],['steps']],
'Part Experts':[['parts'],['parts'],['parts'],['q']],
'Sentence Strip Rebuild':[[],['para'],['clue'],['para']],
'Huddle and Call a Number':[['qs'],[],[],[]],
'Partner Turns':[['prompt'],['stem'],['stem'],[]],
'Quiz and Swap':[[],['cards'],['cards'],[]],
'Solve and Coach':[[],['probs','coach'],['probs'],[]],
'Answer Reveal':[['cards'],[],['cards'],[]],
'Retrieval Brain Dump':[['topic'],[],[],['key']],
'Mini Whiteboard Check':[['qs'],[],[],['reteach']],
'Think-Aloud Modeling':[['move'],['stops'],['stops'],[]],
'Partner Repeated Reading':[['passage'],['focus'],['focus'],[]],
'Cut-Up Story Sequencing':[[],['story'],[],['story']],
'Character, Plot and Theme Cards':[['chars','probs'],['themes'],[],[]],
'Sort and Build Words':[['words'],[],['pattern','words'],[]],
'Gallery Walk':[['stations'],['stations'],[],[]]
};
function you(t){return String(t).replace(/\bWe\b/g,'You').replace(/\bwe\b/g,'you').replace(/\bour\b/g,'your').replace(/\bOur\b/g,'Your')}
var COURSE=(function(){var c=(MM.catalog&&MM.catalog.course)||{t:'',mods:[]};return {t:c.t||'',d:c.d||'',mods:(c.mods||[]).map(function(m){return {t:m.t,l:(m.l||[]).filter(function(l){return !l.hide}).map(function(l){return [l.t,+l.m||0,[],l.k]})}}).filter(function(m){return m.l.length})}})();
var LES=[];COURSE.mods.forEach(function(m,mi){m.l.forEach(function(l){var gm=/^(Kindergarten|First|Second|Third|Fourth|Fifth|Sixth) Grade? ?Unit|^Kindergarten Unit/.exec(l[0]),gk={Kindergarten:'K',First:'1',Second:'2',Third:'3',Fourth:'4',Fifth:'5',Sixth:'6'};LES.push({id:LES.length,k:l[3]||('c:'+mi+':'+LES.length),mi:mi,t:l[0],m:l[1],hand:l[2]||[],g:gm?gk[gm[1]||"Kindergarten"]:null})})});
function req(l){return !l.g||l.g===S.cg}
var GRADES=['K','1','2','3','4','5'];
var gl=function(g){return g==='K'?'Kindergarten':'Grade '+g};
var RK=['k0','k2','k3','k1','k4'];

function makePlan(si,o){
  var s=ST[si],tot=s.run.reduce(function(a,r){return a+r[2]},0),ins=INP[s.id||s.n]||[],use=USE[s.id||s.n]||[];
  var iv=function(id){return ((S.inp[si+':'+id])||'').trim()};
  var lab=function(id){return ins.filter(function(d){return d[0]===id})[0][1]};
  var mins=s.run.map(function(r){return Math.max(1,Math.round(r[2]/tot*o.time))});
  var big=0;s.run.forEach(function(r,i){if(r[2]>s.run[big][2])big=i});
  mins[big]+=o.time-mins.reduce(function(a,b){return a+b},0);
  return {title:'Your '+o.time+' minute plan: '+s.n+', '+gl(o.g)+', Day '+o.day,strat:s.n,src:s.src,time:o.time,topic:o.topic||'',
    inputs:ins.map(function(d){return {l:d[1],v:iv(d[0])}}),
    prep:s.prep.map(you),run:s.run.map(function(r,i){return {t:r[0],text:you(r[1]),min:mins[i],use:(use[i]||[]).map(function(id){return {l:lab(id),v:iv(id)}})}}),
    say:s.say,look:you(s.look),slip:you(s.slip),hands:you(s.hands)};
}
function planText(p){
  return p.title+(p.topic?'\nText or topic: '+p.topic:'')
   +(p.inputs.length?'\n\nYour content:\n'+p.inputs.map(function(x){return '- '+x.l+': '+(x.v||'(not added)')}).join('\n'):'')
   +'\n\nGet ready:\n'+p.prep.map(function(x){return '- '+x}).join('\n')
   +'\n\nSteps:\n'+p.run.map(function(r,i){return (i+1)+'. '+r.t+', '+esc(r.min)+' min. '+r.text}).join('\n')
   +(p.say?'\n\nSay: '+p.say:'')+'\n\nLook for: '+p.look+'\nIf it goes sideways: '+p.slip;
}

/* ---------- members, teams, workshops ---------- */
var MEMBERS=[
 {n:'Jade T.',g:'Grade 3',s:'Maple Street School'},{n:'Priya S.',g:'Grade 3',s:'Maple Street School'},
 {n:'Dana R.',g:'Grade 2',s:'Lakeview Elementary'},{n:'Marcus L.',g:'Grade 4',s:'Lakeview Elementary'},
 {n:'Elena V.',g:'Kindergarten',s:'Sunrise Academy'},{n:'Hannah K.',g:'Grade 5',s:'Maple Street School'},
 {n:'Tom B.',g:'Grade 1',s:'Sunrise Academy'},{n:'Sofia M.',g:'Grade 3',s:'Lakeview Elementary'}
];
var COLORS=[
 ['--e-global-color-accent','Pink (buttons)','#EC9DB1'],['--e-global-color-3696ad2','Deep teal','#397E83'],
 ['--e-global-color-primary','Light teal','#A3D3D1'],['--e-global-color-secondary','Mint','#C9E5DE'],
 ['--e-global-color-62e6875','Yellow','#F8EDB6'],['--e-global-color-e824f75','Peach','#F0BBB8'],['--e-global-color-text','Text','#1F2A2A']
];
var CUES=[
 [0,6,'Um, so, welcome back everybody, and today we’re, you know, planning Unit 3 together.','Welcome back, everybody. Today we are planning Unit 3 together.'],
 [6,13,'So the first thing we’re gonna do is, uh, read the text, like, twice.','The first thing we are going to do is read the text twice.'],
 [13,21,'And I mean, you know, the first read is just for the story, right?','The first read is just for the story.'],
 [21,30,'Um, the second time, we’re gonna, you know, grab a pencil and, uh, mark where kids might stumble.','The second time, we grab a pencil and mark where students might stumble.'],
 [30,38,'Okay so, like, pause here, and, um, try this with your own lesson.','Pause here and try this with your own lesson.'],
 [38,46,'Alright, so, uh, now let’s, you know, look at what the end of week assessment asks.','Now let us look at what the end of week assessment asks.']
];
var DUR=46;

var TSEED=[
 {s:'Read the Text Twice',o:'worked',x:'Students found the clues faster the second time.'},
 {s:'Annotate the Assessment',o:'worked',x:''},
 {s:'Comparison Grid',o:'partly',x:'It took longer than planned with my class, so I used four boxes.'},
 {s:'The Bridge',o:'partly',x:'It was hard to find the test skills.'},
 {s:'Part Experts',o:'worked',x:''},
 {s:'Huddle and Call a Number',o:'worked',x:'My quiet students loved having time to talk first.'},
 {s:'Mini Whiteboard Check',o:'didnt',x:'I ran out of time this week.'},
 {s:'Retrieval Brain Dump',o:'worked',x:''}
];
var GOALS=[
 ['Read the unit text twice and mark where students may stumble','Line up the week’s lessons with what the test asks','Decide which lessons stay, shrink or go'],
 ['Annotate a test question so the task is clear','Spot the key words students should underline','Use the marks to plan your reteaching'],
 ['Build a Bridge page for your week','Find skills the test asks that no lesson covers','Add practice before Day 5'],
 ['Build a comparison grid from start to finish','Choose the four or five steps worth a box','Hand the grid over to students'],
 ['Choose strategies that fit your minutes','Plan two groups on one planning page','Adjust when your time shrinks']
];
var PATHS=[
 {n:'Build your first Comparison Grid',d:'Watch a short clip, then make a real Comparison Grid for your next unit. About 45 minutes in all.',s:[
  {c:1,t:'Why a Comparison Grid works',m:6,w:3},
  {c:0,t:'Pick the two ideas to compare from your next unit',m:8,tip:'Choose two words or topics students often mix up.'},
  {c:1,t:'Filling in the grid with students',m:8,w:3},
  {c:0,t:'Make your Comparison Grid',m:15,tip:'Use the grid page in your Thinking Workbook, or draw your own.'},
  {c:0,t:'Try it with students and tell us how it went',m:8,tip:'Use I tried it so Toluca can see what worked.'}]},
 {n:'Line up your week',d:'Read the assessment first, then sketch the week so nothing on Day 5 is a surprise.',s:[
  {c:1,t:'Read the assessment first',m:7,w:1},
  {c:0,t:'Annotate two assessment questions',m:10,tip:'Mark what each question is really asking.'},
  {c:1,t:'Building the bridge to Day 5',m:9,w:2},
  {c:0,t:'Sketch your week on one page',m:15,tip:'Put one lesson, one strategy and one check on each day.'}]},
 {n:'Start a unit with a Unit Intro Anchor Chart',d:'See how to build background knowledge before students read, then make the chart.',s:[
  {c:1,t:'What goes on a Unit Intro Anchor Chart',m:7,w:0},
  {c:0,t:'List what students already know about the topic',m:6,tip:'Three or four ideas is plenty.'},
  {c:0,t:'Make your Unit Intro Anchor Chart',m:15,tip:'Draft it on paper or use the Anchor Chart Builder.'}]}
];
function stT(x){var t=x.t||'';if(x.c&&x.key&&x.key.indexOf('cl:')===0){var id=x.key.split(':')[1],cl=(MM.colls||[]).filter(function(c){return c.id===id})[0];if(cl&&t.indexOf(cl.name+': ')===0)t=t.slice(cl.name.length+2)}return t}
function pHours(p){return 0;var m=p.s.reduce(function(a,x){return a+x.m},0);return Math.max(.25,Math.round(m/15)/4)}
function pDone(pi){return pStepsDone(PATHS[pi])}
var MP={'Jade T.':{w:3,h:1.75,t:3,la:'Yesterday'},'Priya S.':{w:5,h:2.75,t:4,la:'Today'},'Dana R.':{w:1,h:0.75,t:1,la:'4 days ago'},'Marcus L.':{w:2,h:1.25,t:2,la:'2 days ago'},'Elena V.':{w:1,h:0.5,t:0,la:'6 days ago'},'Hannah K.':{w:4,h:2.25,t:3,la:'Today'},'Tom B.':{w:0,h:0,t:0,la:'9 days ago'},'Sofia M.':{w:2,h:1,t:1,la:'3 days ago'}};
var NOSHARE=['Elena V.'];
var SEED=[
 {w:0,u:5,c:4,s:'Read the Text Twice',x:'',y:'A sample for a longer text.'},
 {w:0,u:5,c:5,s:'The Bridge',x:'',y:''},
 {w:0,u:4,c:3,s:'Comparison Grid',x:'How do I fit this in when I only have 30 minutes for the whole block?',y:'A shorter version for small group time.'},
 {w:0,u:4,c:4,s:'Read the Text Twice',x:'',y:''},
 {w:1,u:5,c:5,s:'Annotate the Assessment',x:'',y:'More examples with math word problems.'},
 {w:1,u:4,c:4,s:'Annotate the Assessment',x:'What do I do with students who mark every word?',y:''},
 {w:1,u:5,c:4,s:'Huddle and Call a Number',x:'',y:''},
 {w:2,u:3,c:2,s:'The Bridge',x:'I got lost when we moved from the lessons to the test questions.',y:'A slower walk through with one real week.'},
 {w:2,u:3,c:3,s:'The Bridge',x:'Where do I find the end of week assessment skills?',y:'A blank Bridge page I can copy.'},
 {w:2,u:4,c:3,s:'Retrieval Brain Dump',x:'',y:''},
 {w:3,u:5,c:4,s:'Comparison Grid',x:'',y:'Grids for science words.'},
 {w:3,u:4,c:4,s:'Cut-Up Story Sequencing',x:'',y:''},
 {w:4,u:4,c:3,s:'Part Experts',x:'How do I group students when levels are very different?',y:'Small group ideas for Grade 1.'},
 {w:4,u:5,c:4,s:'Mini Whiteboard Check',x:'',y:''}
];
var S={
 user:(window.MMTSM&&(MMTSM.pname||MMTSM.name))||'Member',full:(window.MMTSM&&MMTSM.name)||'',view:'lobby',mg:'strategies',mgw:[{t:'Planning Unit 4 Without the Panic',st:'Draft',d:'Nov 2'}],mgv:[{n:'Unit 4 Look Across.mp4',len:'6:12',to:null},{n:'Three Reads clip 1.mp4',len:'4:40',to:null},{n:'Three Reads clip 2.mp4',len:'5:05',to:null}],mgn:[],cc:false,nt:[],cg:'3',doc:null,dn:'',dc:'',cm:null,ps:{},wf:'all',quiz:{step:-1,a:[],hide:false},
 checks:[false,false,false,false,false,false],
 watched:[false,false,false,false,false,false],reflected:[false,false,false,false,false,false],bootOn:false,workshop:null,showOrig:false,cert:null,rf:null,rfd:{},owner:false,adm:!!(window.MMTSM&&MMTSM.admin),plan:'annual',showB:true,shareP:true,pc:null,rtm:0,tf:{},tried:TSEED.slice(),lesson:null,ep:null,ecm:{},q:'',pace:{mins:60,days:5,combo:false,rows:[{n:'Read the text twice',a:60,b:50,p:'must'},{n:'Annotate the assessment',a:40,b:40,p:'should'},{n:'Small groups',a:90,b:90,p:'must'},{n:'Comparison grid',a:50,b:40,p:'should'},{n:'Writing response',a:60,b:50,p:'should'},{n:'Vocabulary routine',a:40,b:30,p:'could'},{n:'Extension activity',a:45,b:45,p:'could'}]},lib:'ex',li:null,ldone:{},lcm:{},cdone:{},ccm:{1:[{a:'Dana R.',x:'Counting my real minutes showed me I was planning for 20 more than I have.'}]},inp:{},wz:0,run:0,tp:{who:0,msgs:[[],[]],draft:''},resp:SEED.slice(),
 sel:null,filter:'all',pl:{g:'3',time:20,day:2,topic:'',who:'solo',team:0},prep:{},notes:{},saved:[],
 creating:false,adding:false,draft:{name:'',sel:{}},draftErr:'',team:0,teams:[],
 items:(function(){var C=(MM.content||{}).checklist||[];return [
  {d:'Day 1',k:'k5',t:'Look around Learn, Plan and Account',go:null},
  {d:'Day 1',k:'k5',t:'Say hello in Ask Toluca',go:'ask'},
  {d:'Day 3',k:'k2',t:'Download The Thinking Workbook',go:'dl'},
  {d:'Day 5',k:'k3',t:'Watch your first workshop',go:'workshops'},
  {d:'Day 10',k:'k1',t:'Try one strategy with your own unit',go:'strategies'},
  {d:'Day 14',k:'k4',t:'Fill in your Planning Reflection',go:null}
 ].map(function(x,i){if(C[i]){x.d=C[i].d||x.d;x.t=C[i].t||x.t}return x})})(),
 shops:[
  {t:'Breaking Down Unit 3 Planning',m:38,h:0.75,k:'k5',d:'Plan a full unit step by step, pausing to try each step with your own lesson.',hand:[['Exploration Chart Planner','PDF'],['Question Stems','PDF']],c:[{a:'Priya S.',x:'Pausing at the Curate step helped me see which lessons I could shrink.'}]},
  {t:'Annotating the End of Week Assessment',m:24,h:0.5,k:'k2',d:'See how students mark what each test question asks, with two questions worked from start to finish.',hand:[['Assessment Annotation Guide','PDF']],c:[]},
  {t:'Building the Bridge to Day 5',m:31,h:0.5,k:'k3',d:'Line up the week’s lessons with what the test asks so nothing on Day 5 is a surprise.',hand:[['Bridge Planning Page','PDF'],['Question Stems','PDF']],c:[]},
  {t:'Comparison Grids for Content Words',m:27,h:0.5,k:'k1',d:'Build one comparison grid from start to finish and learn when to hand it over to students.',hand:[['Comparison Grid, blank and example','PDF']],c:[]},
  {t:'Small Group Time That Fits',m:33,h:0.5,k:'k4',d:'Run strategies in the time you actually have, with a planning page for your groups.',hand:[['Small Group Planner','PDF']],c:[]},
  {t:'Ready Set Teach Bootcamp',m:360,h:6,k:'k3',d:'The two day bootcamp.',hand:[],c:[],hid:true}
 ]
};

var PERSIST=['creed','hv','tsf','watched','reflected','checks','cdone','ldone','ps','saved','notes','pace','quiz','vis','shareP','showB','cg','cc','wf'],_sv='',_st=0;
function snap(){var o={};PERSIST.forEach(function(k){o[k]=S[k]});o.tried=(S.tried||[]).filter(function(x){return x.me});var e=earned();o.stat={w:e.n,h:e.h,t:(S.saved||[]).length+o.tried.length};return o}
var _tj={};
function syncTeams(){(S.teams||[]).forEach(function(t,i){var c={name:t.name,members:t.members,posts:t.posts};if(t.uids)c.uids=t.uids;var j=JSON.stringify(c);if(t._b||_tj[t.id||'n'+i]===j)return;if(!t.id){t._b=1;mmPost('team',{id:0,team:c}).then(function(r){return r.json()}).then(function(d){t._b=0;if(d.id){t.id=d.id;_tj[t.id]=j}}).catch(function(){t._b=0});return}_tj[t.id]=j;mmPost('team',{id:t.id,team:c})})}
function scheduleSave(){clearTimeout(_st);_st=setTimeout(function(){syncTeams();var j=JSON.stringify(snap());if(j===_sv)return;_sv=j;mmPost('state',{state:JSON.parse(j)})},1500)}
/* ---------- player ---------- */
var P={t:0,playing:false,cc:true,timer:null};
function fmt(s){s=Math.floor(s);return Math.floor(s/60)+':'+('0'+(s%60)).slice(-2)}
function cueAt(t){for(var i=0;i<CUES.length;i++)if(t>=CUES[i][0]&&t<CUES[i][1])return i;return -1}
function pUpdate(){
  var ptime=$('#ptime');if(!ptime)return;
  ptime.textContent=fmt(P.t)+' / '+fmt(DUR);$('#pseek').value=P.t;
  var i=cueAt(P.t),cap=$('#cap');
  cap.innerHTML=(P.cc&&i>-1)?'<span>'+esc(CUES[i][3])+'</span>':'';
  document.querySelectorAll('.cue').forEach(function(c,j){if(j===i)c.setAttribute('aria-current','true');else c.removeAttribute('aria-current')});
  $('#pplay').hidden=P.playing;
  $('#pbtn').innerHTML=P.playing?ic('pause',22):ic('play',22);
  $('#pbtn').setAttribute('aria-label',P.playing?'Pause':'Play');
}
function pEndW(){if(S.view==='workshops'&&S.workshop!==null&&!S.watched[S.workshop]){S.watched[S.workshop]=true;S.checks[3]=true;var t=P.t;render();P.t=t;pUpdate();toast('You finished the video. Your Planning Reflection is ready.')}}
function pEnd(){if(S.view==='paths'&&S.pv!=null&&S.pc===null){var pe=PATHS[S.pv],xe=pe&&pe.s[S.pstep||0];if(xe&&!vDone(xe.key)){S.ps['v:'+xe.key]=true;var nx_=-1;for(var q=0;q<pe.s.length;q++)if(!vDone(pe.s[q].key)){nx_=q;break}render();toast(nx_<0?'All watched. Your Try it is next.':'Watched. The next video is ready.')}return}
 if(/^coll\d+$/.test(S.view)&&S.ep!==null){var ck=slotKey();if(ck&&!vDone(ck)){S.ps['v:'+ck]=true;var t0=P.t;render();P.t=t0;toast('Watched. Next, plan it with your own unit.')}return}pEndW();pEndL();if(S.view==='courses'&&S.lesson!==null&&!S.cdone[LES[S.lesson].k]){S.cdone[LES[S.lesson].k]=true;var t=P.t;render();P.t=t;pUpdate();toast('Lesson complete')}}
function pEndL(){var k=LKEY(S.lib,S.li);if(S.view==='library'&&S.li!==null&&!S.ldone[k]){S.ldone[k]=true;S.watched[5]=bootN()===LIB.boot.items.length;var t=P.t;render();P.t=t;pUpdate();toast('Marked as watched')}}
function pStop(){clearInterval(P.timer);P.playing=false}
function pToggle(){
  if(P.playing){pStop();pUpdate();return}
  if(P.t>=DUR)P.t=0;
  P.playing=true;clearInterval(P.timer);
  P.timer=setInterval(function(){P.t+=0.1;if(P.t>=DUR){P.t=DUR;pStop();pUpdate();pEnd();return}pUpdate()},100);pUpdate();
}
function pFs(){
  var el=$('#player');if(!el)return;
  try{
    if(document.fullscreenElement){document.exitFullscreen();return}
    if(el.classList.contains('expanded')){el.classList.remove('expanded');return}
    if(el.requestFullscreen){var r=el.requestFullscreen();if(r&&r.catch)r.catch(function(){el.classList.add('expanded')})}else el.classList.add('expanded');
  }catch(e){el.classList.add('expanded')}
}

/* ---------- ui ---------- */
function toast(m){var t=$('#toast');t.innerHTML='<span>'+esc(m)+'</span>';clearTimeout(toast.t);toast.t=setTimeout(function(){t.innerHTML=''},2800)}
function go(v){if(!S.user&&v!=='signin')v='signin';S.view=v;S.fromLib=0;S.fromTS=0;S.from=null;if(v==='library')S.lib='ex';S.rf=null;S.lesson=null;S.li=null;S.ep=null;S.pc=null;S.clip=null;S.pv=null;S.pstep=0;S.workshop=null;S.sel=null;S.cert=null;S.creating=false;S.adding=false;if(v!=='signin'){try{history.replaceState(null,'','#'+v)}catch(e){location.hash=v}}render();window.scrollTo(0,0)}
var NAV=[['lobby','Home','k0','home'],['lounge','Lounge','k3','chat'],['framework','The Thinking Framework','k0','home'],['manage','Manage content','k2','list'],['ask','Ask Toluca','k0','list'],['first-two-weeks','First two weeks','k2','list'],['workshops','Workshops','k1','play'],['courses','Course','k0','book'],['paths','Learning Paths','k1','list'],['report','Team report','k4','chart'],['tried','I tried it','k3','list'],['library','Video Library','k2','play'],['strategies','Strategies','k3','plan'],['teams','Teams','k4','team'],['pd','PD certificate','k5','badge'],['study','Book study','k4','book'],['pacing','Pacing planner','k3','list'],['partners','Thinking partners','k5','chat'],['account','My account','k5','lock'],['welcome','Welcome messages','k2','chat'],['dashboard','Member feedback','k1','chart'],['insights','Workshop insights','k5','chart']];
/* A page names itself with hero(). The shell then draws one heading with a one-line description at the top of the page.
   Home sets HEAD.x to its own welcome section, which takes the heading's place on the white part of the page. */
var HEAD=null;
function hero(view,title,sub){HEAD={t:WDE('hero.'+view+'.t',title),d:sub?WDE('hero.'+view+'.d',sub):''};return ''}
/* One filter dropdown that sits on the same line as the section tabs. o is a list of [value, label]. */
function setFilter(k,o,cur,label){HEAD=HEAD||{};HEAD.f='<label class="fsel"><span>'+esc(label)+'</span><select data-fsel="'+k+'" aria-label="'+esc(label)+'">'+o.map(function(x){return '<option value="'+esc(x[0])+'"'+(x[0]===(cur||'')?' selected':'')+'>'+esc(x[1])+'</option>'}).join('')+'</select></label>';return ''}
function ownerBtn(){return S.adm?'<button class="own" data-a="owner">'+(S.owner?'Member view':'Owner view')+'</button>':''}
var GROUPS=[
 {n:'Home',k:'k0',ic:'home',v:['lobby','framework']},
 {n:'Learn',k:'k1',ic:'play',v:['workshops','courses','library'],seg:1,d:'Workshops, the course and short videos to watch when you have a few minutes.'},
 {n:'Plan',k:'k3',ic:'plan',v:['strategies','pacing','partners','tried'],seg:1,d:'Turn what you learn into lessons you can teach this week.'},
 {n:'Teams',k:'k4',ic:'team',v:['teams','report'],seg:1,d:'Plan together with the teachers you work with.'},
 {n:'Lounge',k:'k3',ic:'chat',v:['lounge']},
 {n:'Account',k:'k5',ic:'badge',v:['account','pd','ask'],seg:1,d:'Your membership, your PD hours and your questions for Toluca.'},
 {n:'Owner',k:'k2',ic:'chart',v:['manage','dashboard','welcome'],owner:true,seg:1,d:'Your tools for running The Thinking Space.'}
];
function grpOf(v){v=VALIAS[v]||v;for(var i=0;i<GROUPS.length;i++)if(GROUPS[i].v.indexOf(v)>-1)return GROUPS[i];return GROUPS[0]}
var SEGL={account:'My account',pd:'PD hours and badges',ask:'Ask Toluca',report:'Team report',teams:'My teams',courses:'Course',paths:'Learning Paths'};var VALIAS={paths:'workshops'};
function navLabel(v){var w_=(MM.content&&MM.content.words)||{};if(w_['seg.'+v])return esc(w_['seg.'+v]);if(SEGL[v])return SEGL[v];for(var i=0;i<NAV.length;i++)if(NAV[i][0]===v)return NAV[i][1];return v}
function segNow(){if(S.view==='library'&&S.lib==='aq')return 'ask';if(S.view==='library'&&S.lib==='qa'&&S.from)return S.from;if(S.view==='paths'&&S.pv!=null&&PATHS[S.pv]&&PATHS[S.pv].where==='strategies'&&tsColl()>-1)return 'coll'+tsColl();return VALIAS[S.view]||S.view}
function shell(body){
  var g=grpOf(segNow()),nn=S.nt.filter(function(n){return !n.r}).length;
  var nav=GROUPS.filter(function(x){return !x.owner||S.owner}).map(function(x){return '<button class="'+x.k+'" data-a="go" data-v="'+x.v[0]+'"'+(g===x?' aria-current="page"':'')+'>'+ic(x.ic)+esc(WD('nav.'+x.n,x.n))+'</button>'}).join('');
  var t=g.seg?esc(WD('nav.'+g.n,g.n)):HEAD?HEAD.t:'',d=HEAD&&HEAD.d?HEAD.d:g.seg?esc(WD('nav.'+g.n+'.d',g.d||'')):'';
  /* Pages with sections: the tabs are the page title, so there is one line instead of a title, a description, tabs and filters. */
  var head=HEAD&&HEAD.v?'':HEAD&&HEAD.x?'<div class="head hx">'+HEAD.x+'</div>':g.seg?'<div class="head hseg"><h1 class="vh">'+t+': '+navLabel(segNow())+'</h1><div class="tabs" role="group" aria-label="'+g.n+' sections">'+g.v.map(function(v){return '<button aria-pressed="'+(segNow()===v)+'" data-a="go" data-v="'+v+'">'+navLabel(v)+'</button>'}).join('')+'</div>'+(HEAD&&HEAD.f||'')+'</div>':t?'<div class="head"><h1>'+t+'</h1>'+(d?'<p>'+d+'</p>':'')+'</div>':'';
  var graceBar=MM.grace?'<section class="panel hi k0 grace"><div><h3>Your last payment did not go through</h3><p class="muted">Please update your card by '+esc(MM.grace.until)+' to keep your access.</p></div>'+(MM.grace.pay?'<a class="btn" href="'+esc(MM.grace.pay)+'">Update my card</a>':'')+'</section>':'';
  return '<div class="menu '+g.k+'"><div class="top"><nav class="nav" aria-label="Thinking Space">'+nav+'</nav><div class="tools">'+ownerBtn()+'<button class="bell" data-a="srch" aria-label="Search">'+ic('search',20)+'</button><button class="bell" data-a="go" data-v="notices" aria-label="Notifications'+(nn?', '+nn+' new':'')+'">'+ic('bell',20)+(nn?'<b>'+nn+'</b>':'')+'</button><button class="me" data-a="go" data-v="account" aria-label="My Account">'+av(S.user)+'</button></div></div></div>'
   +graceBar+((S.so||S.q)?'<div class="search"><input type="text" id="gs" value="'+esc(S.q)+'" placeholder="Search The Thinking Space" aria-label="Search"></div><div id="gs-res">'+srchHtml(S.q)+'</div>':'')
   +head+'<main class="stack v-'+esc(String(S.view).replace(/\d+$/,''))+(head?'':' nohead')+'" data-k="'+esc(S.view+':'+(S.workshop!=null?S.workshop:'')+(S.li!=null?S.li:'')+(S.ep!=null?S.ep:''))+'">'+body+'</main>'
   +qzModal()+'<footer class="legal">'+esc(WD('footer','The Thinking Space is not affiliated with any curriculum publisher. All plans, steps and wording here are written by Toluca Rivers in her own words. Certificates show workshop time and are not accredited credit, so check with your district before counting hours.'))+'</footer>';
}
function vSignin(){
 return '<div class="signin panel k0"><h1>You are signed out of <span class="mark">The Thinking Space</span>.</h1><p class="muted">Sign in again to pick up where you left off.</p><div><a class="btn" href="'+esc(window.location.pathname)+'">Sign in</a></div></div>';
}

function nextItem(){for(var i=0;i<S.items.length;i++)if(!S.checks[i])return i;return -1}
function itemBtn(it,cls){
  if(!it.go)return '';
  if(it.go==='dl')return '<button class="btn '+(cls||'')+'" data-a="dl-workbook">Download</button>';
  if(it.go==='strategies'){var r=resumeT();if(r)return '<button class="btn '+(cls||'')+'" data-a="'+r.a+'"'+(r.k?' data-k="'+r.k+'"':'')+' data-i="'+esc(String(r.i))+'">Pick up where you left off</button>';var tc=tsColl();if(tc>-1)return '<button class="btn '+(cls||'')+'" data-a="go" data-v="coll'+tc+'">Open</button>'}
  return '<button class="btn '+(cls||'')+'" data-a="go" data-v="'+it.go+'">Open</button>';
}
function earned(){var n=0,h=0;S.shops.forEach(function(w,i){if((w.nov||w.hid&&!S.bootOn))return;if(S.watched[i]&&S.reflected[i]){n++;h+=w.h}});return {n:n,h:h}}
var QZ=(((MM.content||{}).quiz||{}).q||[]);var QZR=(((MM.content||{}).quiz||{}).r||[]);var QZFW=(((MM.content||{}).quiz||{}).fw||'');
function qzPath(a){var want=[['understand'],['curate'],['diagnose'],['strategies']][a[0]]||['understand'];var hit=-1;PATHS.forEach(function(p,i){if(hit>-1)return;if(want[0]==='strategies'?p.where==='strategies':String(p.eb||'').toLowerCase()===want[0])hit=i});if(hit<0&&want[0]!=='strategies')PATHS.forEach(function(p,i){if(hit<0&&p.where!=='strategies')hit=i});return hit}
function qzResult(){var a=S.quiz.a,nw=a[1]===0,r,pq=qzPath(a);
 if(a[0]===0)r={t:(QZR[0]||{}).t||'Plan a unit with confidence',why:(QZR[0]||{}).why||'Starts with breaking a unit down, so the rest of your week has a plan to follow.',b:(QZR[0]||{}).b||'Open the workshop',go:['open-workshop',0]};
 else if(a[0]===1){/* 0.21.4: fitting lessons into the ELA block. Annual members get the Fitting It All In course, monthly members (no course) get the Curate path that ends in the Pacing Planner */
  if(S.plan!=='monthly')r={t:(QZR[1]||{}).t||'Make your lessons fit your ELA block',why:(QZR[1]||{}).why||'Fitting It All In walks you through fitting your curriculum into the minutes you really have, one lesson at a time.',b:(QZR[1]||{}).b||'Open the course',go:['go','courses']};
  else r={t:'Make your lessons fit your ELA block',why:'A short path on deciding what stays, what shrinks and what goes, ending in the Pacing Planner with your own minutes.',b:'Open the path',go:pq>-1?['path-open',pq]:['go','pacing']}}
 else if(a[0]===2)r={t:(QZR[2]||{}).t||'Annotating the End of Week Assessment',why:(QZR[2]||{}).why||'Shows how students mark what each question asks, with two questions worked from start to finish.',b:(QZR[2]||{}).b||'Open the workshop',go:['open-workshop',1]};
 else r={t:(QZR[3]||{}).t||'Browse the strategies',why:(QZR[3]||{}).why||'Pick one, add your own text and follow it step by step.',b:(QZR[3]||{}).b||'Browse strategies',go:['go','strategies']};
 r.pq=(pq>-1&&!(r.go[0]==='path-open'&&+r.go[1]===pq))?pq:-1;
 r.fw=nw?(QZFW||'The framework is new to you, so take a look at the roadmap on Home before you start.'):'';
 return r}
function qzPathHtml(r){if(r.pq<0||!PATHS[r.pq])return '';var p=PATHS[r.pq];return '<div class="qzp '+fwK(p.eb)+'"><div><div class="eyebrow">Bite-sized PD</div><b>'+esc(p.n)+'</b><span class="muted">'+p.s.length+' short video'+(p.s.length===1?'':'s')+', then one thing to try with your own '+(p.where==='strategies'?'class':'unit')+'.</span></div><button class="btn ghost sm" data-a="path-open" data-i="'+r.pq+'">Open the path</button></div>'}
function gquiz(){
 var Q=S.quiz;if(Q.hide)return '';
 if(Q.step>=QZ.length&&!Q.open){var r=qzResult();
  return '<section class="qz res"><div><div class="eyebrow">Your first step</div><h3>'+esc(r.t)+'</h3><p class="muted">'+esc(r.why)+'</p></div><div class="row"><button class="btn" data-a="'+r.go[0]+'" data-'+(r.go[0]==='go'?'v':'i')+'="'+r.go[1]+'">'+esc(r.b)+'</button><button class="qz-x" data-a="qz-hide">Hide this</button></div>'+qzPathHtml(r)+'</section>'}
 if(Q.step>=0&&Q.step<QZ.length&&!Q.open)Q.step=-1;
 if(Q.step>=QZ.length)return '';
 return '<section class="qz"><span class="cico">'+ic('chat')+'</span><div class="qz-t"><h3>Not sure where to start?</h3><p class="muted">Answer two quick questions and we will point you to a good first step.</p></div><div class="row"><button class="btn sm" data-a="qz-start">Take the quiz</button><button class="qz-x" data-a="qz-skip">No thanks</button></div></section>';
}
function qzModal(){
 var Q=S.quiz;if(!Q.open)return '';
 var body;
 if(Q.step<QZ.length){var q=QZ[Q.step];
  body='<div class="qm-top"><span class="qm-dots">'+QZ.map(function(x,i){return '<i class="'+(i<=Q.step?'on':'')+'"></i>'}).join('')+'</span><button class="qm-x" data-a="qz-close" aria-label="Close">'+ic('x',20)+'</button></div><h2 id="qm-h">'+esc(q.q)+'</h2><div class="qm-o">'+q.o.map(function(o,j){return '<button data-a="qz-a" data-v="'+j+'">'+esc(o)+'</button>'}).join('')+'</div>'+(Q.step?'<button class="qz-x" data-a="qz-back">Back</button>':'');
 }else{var r=qzResult();
  body='<div class="qm-top"><span class="eyebrow">Your first step</span><button class="qm-x" data-a="qz-close" aria-label="Close">'+ic('x',20)+'</button></div><h2 id="qm-h">'+esc(r.t)+'</h2><p style="font-size:18px">'+esc(r.why)+'</p>'+(r.fw?'<p class="muted">'+esc(r.fw)+'</p>':'')+'<div class="row" style="margin-top:8px"><button class="btn" data-a="qz-go">'+esc(r.b)+'</button><button class="qz-x" data-a="qz-retake">Retake</button></div>'+qzPathHtml(r);}
 return '<div class="qm" role="dialog" aria-modal="true" aria-labelledby="qm-h"><div class="qm-card">'+body+'</div></div>';
}
function gstart(){
 var done=S.checks.filter(Boolean).length;
 if(done>=S.items.length)return '';
 var ni=nextItem();
 return '<section class="gs" aria-labelledby="gs-h"><div class="gs-h"><div><div class="eyebrow">Getting started</div><h2 id="gs-h">Your first two weeks</h2></div>'
  +'<div class="gs-p"><div class="gs-bar" role="progressbar" aria-valuenow="'+done+'" aria-valuemin="0" aria-valuemax="'+S.items.length+'"><i style="width:'+Math.round(done/S.items.length*100)+'%"></i></div><span>'+done+' of '+S.items.length+'</span></div></div>'
  +'<div class="gs-l">'+S.items.map(function(it,i){
    return '<div class="gs-r '+it.k+(i===ni?' next':'')+(S.checks[i]?' done':'')+'"><button class="gc" role="checkbox" aria-checked="'+!!S.checks[i]+'" aria-label="Mark done: '+esc(it.t)+'" data-a="toggle" data-i="'+i+'">'+(S.checks[i]?tick:'')+'</button>'
     +'<div class="gs-t"><span>'+esc(it.d)+'</span>'+esc(it.t)+'</div>'+(S.checks[i]?'':itemBtn(it,'ghost sm'))+'</div>'}).join('')+'</div></section>';
}
function vFramework(){
 var fw=[['Understand','Read the text twice and know where students will stumble.'],['Diagnose','Study what the assessment asks.'],['Curate','Choose which lessons stay, shrink or go.'],['Design','Place strategies on your week.'],['Refine','Look back and adjust for next week.']];
 return '<section class="road" aria-labelledby="rd-h"><div class="rhead"><div class="eyebrow">How it all fits together</div><h2 id="rd-h">The Thinking Framework</h2><p class="muted">Five steps you can walk through for any unit, in this order, every time.</p></div>'
  +'<div class="rtrack">'+'<svg class="rsvg" viewBox="0 0 1000 120" preserveAspectRatio="none" aria-hidden="true"><path class="rbase" d="M0 60 C40 60 60 30 100 30 S200 90 300 90 S400 30 500 30 S600 90 700 90 S800 30 900 30 S960 60 1000 60"/><path class="rdraw" pathLength="1" d="M0 60 C40 60 60 30 100 30 S200 90 300 90 S400 30 500 30 S600 90 700 90 S800 30 900 30 S960 60 1000 60"/></svg>'+'<ol class="rsteps">'+fw.map(function(s,i){return '<li class="'+RK[i]+'" style="--i:'+i+'"><span class="rdot">'+(i+1)+'</span><div class="rtxt"><h3>'+s[0]+'</h3><p>'+s[1]+'</p></div></li>'}).join('')+'</ol></div></section>';
}
function vFirst(){
 var done=S.checks.filter(Boolean).length;
 return hero('first-two-weeks','Your first two weeks','Six steps to get comfortable here. Tick each one as you finish it.')
  +'<div class="row k2"><div class="bar" role="progressbar" aria-valuenow="'+done+'" aria-valuemin="0" aria-valuemax="6"><i style="width:'+Math.round(done/6*100)+'%"></i></div><span class="muted">'+done+' of 6 done</span></div>'
  +'<div class="list">'+S.items.map(function(it,i){
    return '<div class="row '+it.k+'" style="flex-wrap:nowrap"><button class="check" role="checkbox" aria-checked="'+S.checks[i]+'" data-a="toggle" data-i="'+i+'"><span class="dot">'+(S.checks[i]?tick:'')+'</span><span><span class="day">'+esc(it.d.toUpperCase())+'</span><br><span style="font-weight:500;font-size:18px">'+esc(it.t)+'</span></span></button>'
     +itemBtn(it,'ghost sm')+'</div>'}).join('')+'</div>';
}

function mnHtml(x){return esc(x).replace(/@([A-Z][a-z]+(?: [A-Z]\.)?)/g,'<span class="mn">@$1</span>')}
/* "I tried it" posts. New ones are saved as labeled lines: "I tried it: <strategy>", then "How it went: ...", "What I tried: ..." and "Next time: ...".
   Older ones are one line ("I tried it: <words> Next time: <words>"). Both show the strategy as a tag and each part on its own line with its label in bold. */
var TRY_LABELS=['How it went','What I tried','Next time'];
function tryLine(l){for(var i=0;i<TRY_LABELS.length;i++){var p=TRY_LABELS[i]+':';if(l.indexOf(p)===0)return [TRY_LABELS[i],l.slice(p.length).trim()]}return ['',l.trim()]}
function tryLines(x){var s=String(x||'');if(s.indexOf('\n')>-1)return s.split('\n').filter(function(l){return l.trim()}).map(tryLine);
 var k=s.indexOf('Next time: '),out=[];if(k<0)return s.trim()?[['',s.trim()]]:[];if(s.slice(0,k).trim())out.push(['What I tried',s.slice(0,k).trim()]);out.push(['Next time',s.slice(k+11).trim()]);return out}
function tryParse(x){var s=String(x||''),m=/^I tried it:\s*/.exec(s);if(!m)return null;s=s.slice(m[0].length);
 if(s.indexOf('\n')>-1){var ls=s.split('\n');return {tag:ls.shift().trim(),parts:tryLines(ls.join('\n'))}}
 var k=s.indexOf(' Next time: ');return {tag:(k<0?s:s.slice(0,k)).trim(),parts:k<0?[]:[['Next time',s.slice(k+12).trim()]]}}
function tryHtml(tag,parts,fmt){return (tag?'<span class="ttag">'+esc(tag)+'</span>':'')+(parts.length?'<div class="tpost">'+parts.map(function(p){return '<p>'+(p[0]?'<b>'+esc(p[0])+':</b> ':'')+fmt(p[1])+'</p>'}).join('')+'</div>':'')}
function postHtml(x){var t=tryParse(x);return t?tryHtml(t.tag,t.parts,mnHtml):mnHtml(x)}
function triedOutcome(o){return o==='worked'?'It worked well':o==='partly'?'It went partly well':'I did not get to it'}
function mnNames(){return (MM.people||[]).filter(function(n){return n!==MM.pname})}
function commentsHtml(list){
 if(!list.length)return '<p class="muted">No comments yet. Ask a question or share what you tried.</p>';
 return '<div class="list">'+list.map(function(c){return '<div class="cm">'+av(c.a,true)+'<div class="b"><b>'+esc(c.a)+bdg(c.a)+'</b>'+postHtml(c.x)+'</div></div>'}).join('')+'</div>';
}
function commentForm(kind,i,ph,j){
 return '<form class="list" data-form="comment" data-kind="'+kind+'" data-i="'+i+'"'+(j!==undefined?' data-j="'+j+'"':'')+'><label class="f"><span class="muted" style="position:absolute;left:-9999px">Your comment</span><textarea class="mt" placeholder="'+esc(ph)+'" required></textarea></label><div class="mn-hint">Type @ to tag someone. They will see it in their notifications.</div><div><button class="btn" type="submit">Post comment</button></div></form>';
}

/* 0.28.2: one layout for every page that opens a video. Vertical videos get a tall player, so there are no black bars beside them.
   o: back [action, label, extra attrs], meta, title, sub, btn, player, under, side (color cards beside the video), talk (comments), below, more */
var TALL={};
function tallCls(){var k=slotKey();return k&&TALL[k]?' tall':''}
function markTall(){var k=slotKey(),u=k&&MM.thumbs&&MM.thumbs[k];if(!u||TALL[k]!==undefined)return;var im=new Image();im.onload=function(){TALL[k]=im.naturalHeight>im.naturalWidth;if(TALL[k]&&slotKey()===k)document.querySelectorAll('#app .vmain,#app .pgrid').forEach(function(e){e.classList.add('tall')})};im.src=u}
function vidPage(o){
 HEAD={v:1};
 return '<div><button class="back" data-a="'+o.back[0]+'"'+(o.back[2]||'')+'>'+o.back[1]+'</button></div>'
  +'<div class="vhd"><div><h1>'+esc(o.title)+'</h1>'+(o.meta?'<p class="vmeta">'+o.meta+'</p>':'')+(o.sub?'<p class="vsub">'+esc(o.sub)+'</p>':'')+'</div>'+(o.btn||'')+'</div>'+(o.above||'')
  +'<div class="vmain'+(o.side?'':' noside')+tallCls()+'"><div class="vplay">'+o.player+(o.under||'')+'</div>'+(o.side?'<div class="vside">'+o.side+'</div>':'')+'<section class="vtalk"><h2>Talk about it</h2>'+o.talk+'</section></div>'
  +(o.below||'')+(o.more||'');
}
function moreRow(name,cards){return cards.length?'<section class="hsec"><div class="hhd"><h2>'+esc(name)+'</h2></div><div class="vgrid g4">'+cards.slice(0,4).join('')+'</div></section>':''}
/* The next few in a list, starting after the one that is open and going around to the start */
function after(n,i){var o=[];for(var j=1;j<n;j++)o.push((i+j)%n);return o}
function tsMore(cur){var L=tsItems(),at=-1;L.forEach(function(x,i){if(x.thumb===cur)at=i});return (at<0?L.map(function(x,i){return i}):after(L.length,at)).map(function(j){var x=L[j];return vcard({a:x.a,attrs:x.attrs,thumb:x.thumb,dur:x.dur,meta:x.meta,t:x.t,cls:RK[j%5]})})}
function keyCard(pts){return pts.length?'<section class="kcard"><h2>Key points</h2><ul>'+pts.map(function(p){return '<li>'+tick+'<span>'+esc(p)+'</span></li>'}).join('')+'</ul></section>':''}
function planCard(strs){return strs.length?'<section class="pcard2"><h2>Plan it with your class</h2><p>Open one and add your own content.</p>'+strs.map(function(n){return '<button class="plink" data-a="srch" data-k="s" data-i="'+stIdx(n)+'"><span>'+esc(n)+'</span><i aria-hidden="true">\u2192</i></button>'}).join('')+'</section>':''}

function vWorkshops(){
 if(S.rf!==null)return vReflect();
 if(S.workshop!==null){
  var w=S.shops[S.workshop],i=S.workshop,w_=S.watched[i],r_=S.reflected[i];
  var cues=CUES.map(function(c,j){return '<button class="cue" data-a="p-seek" data-t="'+c[0]+'"><time>'+fmt(c[0])+'</time><span class="t">'+(S.showOrig?c[2].replace(/\b(um|uh|you know|like|gonna)\b,?/gi,function(m){return '<s>'+m+'</s>'}):esc(c[3]))+'</span></button>'}).join('');
  var player=realUrl()?iframeHtml(realUrl()):'<div class="player" id="player"><div class="pstage"><div class="ph">Sample clip, '+DUR+' seconds. The real video plays here.</div><button class="pplay" id="pplay" data-a="p-toggle" aria-label="Play">'+ic('play',40)+'</button><div class="cap" id="cap"></div></div>'
   +'<div class="pctl"><button class="pbtn" id="pbtn" data-a="p-toggle" aria-label="Play">'+ic('play',22)+'</button><span class="ptime" id="ptime">0:00 / '+fmt(DUR)+'</span><input class="pseek" id="pseek" type="range" min="0" max="'+DUR+'" step="0.1" value="0" aria-label="Seek"><button class="pbtn" data-a="p-cc" aria-pressed="'+P.cc+'" aria-label="Captions">CC</button><button class="pbtn" data-a="p-fs" aria-label="Full screen">'+ic('fs',22)+'</button></div></div>';
  var hand=w.hand.map(function(h){return '<div class="hand"><span class="n">'+esc(h[0])+'</span>'+(h[1]&&h[1]!=='File'?'<span class="badge">'+esc(h[1])+'</span>':'')+'<button class="btn ghost sm" data-a="dl-hand" data-u="'+esc(h[2]||'')+'">Download</button></div>'}).join('');
  var row='style="flex-direction:row;flex-wrap:wrap;align-items:center;justify-content:space-between"';
  var banner=r_?'<section class="panel k5" '+row+'><div><h3>Planning Reflection complete</h3><p class="muted">Your '+w.h+' PD hours are ready.</p></div><button class="btn" data-a="view-cert" data-i="'+i+'">View my certificate</button></section>'
   :w_?'<section class="panel hi k5" '+row+'><div><h3>Next: complete your Planning Reflection</h3><p class="muted">It takes about three minutes and finishes your PD hours.</p></div><button class="btn" data-a="reflect" data-i="'+i+'">Complete Planning Reflection</button></section>'
   :'<section class="panel k5" '+row+'><div><h3>Planning Reflection</h3><p class="muted">Unlocks when you finish watching the video.</p></div><button class="btn" disabled>'+ic('lock',18)+' Locked</button></section>';
  var goalsCard=GOALS[i]?'<section class="card k2"><div class="eyebrow">By the end you will be able to</div><div class="list">'+GOALS[i].map(function(g){return '<div class="pic">'+tick+'<span>'+esc(g)+'</span></div>'}).join('')+'</div></section>':'';
  var pd='<div class="card k5"><span class="cico">'+ic('badge')+'</span><h3>PD certificate</h3><p>'+w.h+' PD hours. Finish the video and complete the Planning Reflection to earn it.</p>'
   +'<div class="list"><div class="pic">'+(w_?tick:'<span class="muted">○</span>')+'<span>Watched the workshop</span></div><div class="pic">'+(r_?tick:'<span class="muted">○</span>')+'<span>Planning Reflection done</span></div></div>'
   +(w_&&r_?'<div><button class="btn" data-a="view-cert" data-i="'+i+'">View my certificate</button></div>':(!r_?(w_?'<div><button class="btn ghost" data-a="reflect" data-i="'+i+'">Fill in the Planning Reflection</button></div>':'<p class="muted" style="font-size:15px">Finish the video to unlock the reflection.</p>'):''))+'</div>';
  var pv=isPlanVid(w),sib=after(S.shops.length,i).filter(function(j){var x=S.shops[j];return !x.hid&&!x.nov&&isPlanVid(x)===pv});
  return vidPage({back:['back-workshops','Back to Workshops'],title:w.t,meta:(pv?'Planning video':'Unit planning workshop')+' \u00b7 '+w.m+' min \u00b7 '+w.h+' PD hours',
   btn:'<button class="btn ghost" data-a="watch" data-i="'+i+'">'+(w_?tick+' Watched':'Mark as watched')+'</button>',
   player:player,side:GOALS[i]&&!realUrl()?goalsCard:'',talk:commentsHtml(w.c)+commentForm('workshop',i,'Ask a question or share what you tried'),
   below:(realUrl()?'':'<section class="panel k1"><div class="row" style="justify-content:space-between"><h2>Transcript</h2><button class="chip" aria-pressed="'+S.showOrig+'" data-a="orig">Show filler words</button></div><div class="list" style="gap:2px">'+cues+'</div></section>')+wsTry(w,i),
   more:moreRow(pv?'More planning videos':'More unit planning workshops',sib.map(function(j){var x=S.shops[j];return vcard({a:'open-workshop',attrs:' data-i="'+j+'"',thumb:x.key,dur:x.m,t:x.t,cls:x.k})}))});
 }
 var F=[['all','All'],['todo','Not started'],['watched','Watched']];
 var vis=S.shops.map(function(w,i){return i}).sort(function(a,b){var OW=(MM.order&&MM.order.ws)||[],pp=function(i){var p=OW.indexOf(S.shops[i].key);return p<0?1e6:p};var f=function(i){return /^(ws|xw):/.test(S.shops[i].key||'')?0:1};return pp(a)-pp(b)||f(a)-f(b)||a-b}).filter(function(i){var w=S.shops[i];if(w.hid||w.nov)return false;return S.wf==='all'||(S.wf==='todo'&&!S.watched[i])||(S.wf==='watched'&&S.watched[i])});
 var qcards=LIB.qa.items.map(function(it,qi){return {it:it,qi:qi}}).filter(function(x){if(x.it[5])return false;var d=!!S.ldone[LKEY('qa',x.qi)];return S.wf==='all'||(S.wf==='todo'&&!d)||(S.wf==='watched'&&d)});
 var card=function(i){var w=S.shops[i],st=S.watched[i]&&S.reflected[i]?'Done':S.watched[i]?'Watched':'Not started';
   return vcard({a:'open-workshop',attrs:' data-i="'+i+'"',thumb:w.key,dur:w.m,meta:w.h+' PD hours'+(w.hand.length?' · '+w.hand.length+' handout'+(w.hand.length===1?'':'s'):''),t:w.t,cls:w.k,st:(st==='Not started'?'':tick+' ')+st})};
 var full=vis.filter(function(i){return !isPlanVid(S.shops[i])}),pv=vis.filter(function(i){return isPlanVid(S.shops[i])});
 var sec=function(t,d,h){return h?'<section class="wsec"><div class="wsh"><h2>'+t+'</h2><p>'+d+'</p></div><div class="vgrid">'+h+'</div></section>':''};
 return setFilter('wf',F,S.wf,'Show')
  +sec('Unit planning workshops','Plan a whole unit with me, one step at a time.',full.map(card).join(''))
  +sec('Planning videos','Shorter videos on one part of planning.',pv.map(card).join('')
   +qcards.map(function(x){var d=!!S.ldone[LKEY('qa',x.qi)];return vcard({a:'qa-open',attrs:' data-i="'+x.qi+'"',thumb:x.it[3],dur:x.it[1],meta:'Quick coaching',t:x.it[0],cls:'k3',st:d?tick+' Watched':'Not watched'})}).join(''))
  +((vis.length||qcards.length)?'':'<p class="muted">Nothing here yet.</p>')+pathRow('wp','Short on time?','Start with a path','workshops');
}

function vStrategies(){
 if(S.sel!==null)return vStrategy();
 var f=S.filter,list=ST.map(function(s,i){return {s:s,i:i}}).filter(function(x){return !x.s.hide&&(f==='all'||CATOF[x.s.id||x.s.n]===f)});
 return hero('strategies','Strategies','Pick a strategy, add your own questions or text, and get a plan you can follow step by step.')
  +setFilter('filter',[['all','All strategies']].concat(CATS.map(function(c){return [c,c]})),f,'Show')
  +'<div class="sgrid">'+list.map(function(x){var s=x.s,c=CATOF[s.id||s.n],ci=CATI[c]||['plan','k0'];return '<button class="sc '+ci[1]+'" data-a="open-strat" data-i="'+x.i+'"><span class="sch"><span class="sci">'+ic(ci[0],22)+'</span><span class="scty">'+esc(c)+'</span>'+(s.card?'<span class="scpc">Printable card</span>':'')+'</span><span class="sct">'+esc(s.n)+'</span><span class="scd">'+esc(s.line)+'</span><span class="scm"><span>'+s.mins+' min \u00b7 '+esc(s.group)+'</span><span class="go">Plan this \u2192</span></span></button>'}).join('')+'</div>';
}
function usebox(l,v){return '<div class="card plain" style="padding:12px 16px"><div class="eyebrow">'+esc(l)+'</div>'+(v?'<p style="white-space:pre-line;font-size:18px">'+esc(v)+'</p>':'<p class="muted">Not added yet. Add it on the first page.</p>')+'</div>'}
var RT={left:null,on:false,timer:null};
function rtStop(){clearInterval(RT.timer);RT.on=false}
function rtReset(){rtStop();RT.left=null}
function mmss(n){return Math.floor(n/60)+':'+('0'+(n%60)).slice(-2)}
function rtToggle(secs){
  if(RT.on){rtStop();return}
  if(RT.left===null||RT.left<=0)RT.left=secs;
  RT.on=true;clearInterval(RT.timer);
  RT.timer=setInterval(function(){RT.left--;var el=$('#rt');if(el)el.textContent=mmss(Math.max(0,RT.left));if(RT.left<=0){rtStop();render();toast('Time is up for this step')}},1000);
}
function vDoc(){
 var si=S.doc,s=ST[si],o=S.pl,p=makePlan(si,o),src=SRC[s.src];
 var dt=new Date().toLocaleDateString('en-US',{year:'numeric',month:'long',day:'numeric'});
 var meta=[['Teacher',S.user],['Date',dt],['Grade',gl(o.g)],['Day',String(o.day)],['Time',o.time+' minutes'],['Group',s.group]];
 return '<div class="doc-bar noprint"><button class="back" data-a="doc-back">Back to my plan</button><div class="row"><label class="doc-f">School or class (optional)<input type="text" id="doc-c" value="'+esc(S.dc)+'" placeholder="Room 12, Ms. Rivera"></label><button class="btn" data-a="doc-print">Print or save as PDF</button></div></div>'
  +'<p class="muted noprint" style="font-size:14px;margin:0">In the print window, choose Save as PDF to send it to an administrator or keep a copy. Your plan updates whenever you change your content.</p>'
  +'<article class="doc"><header><div class="doc-brand">THE THINKING SPACE</div><h1>'+esc(s.n)+' lesson plan</h1><div class="doc-sub">'+esc(s.line)+'</div></header>'
  +'<div class="doc-meta">'+meta.map(function(m){return '<div><span>'+m[0]+'</span><b>'+esc(m[1])+'</b></div>'}).join('')+'<div class="doc-class"'+(S.dc?'':' hidden')+'><span>Class</span><b>'+esc(S.dc)+'</b></div>'+'</div>'
  +(p.topic?'<section><h2>Text or topic</h2><p>'+esc(p.topic)+'</p></section>':'')
  +(s.why?'<section><h2>Why this strategy</h2><p>'+esc(s.why)+'</p></section>':'')
  +(p.inputs.length?'<section><h2>My content</h2><table class="doc-t"><tbody>'+p.inputs.map(function(x){return '<tr><th>'+esc(x.l)+'</th><td>'+(x.v?esc(x.v):'<span class="doc-blank">Not added</span>')+'</td></tr>'}).join('')+'</tbody></table></section>':'')
  +'<section><h2>Materials and getting ready</h2><ul class="doc-ck">'+p.prep.map(function(x){return '<li>'+esc(x)+'</li>'}).join('')+'</ul></section>'
  +'<section><h2>Lesson steps</h2><table class="doc-t stp"><thead><tr><th>#</th><th>Step</th><th>Min</th><th>What we do</th></tr></thead><tbody>'+p.run.map(function(r,i){return '<tr><td>'+(i+1)+'</td><td><b>'+esc(r.t)+'</b></td><td>'+esc(r.min)+'</td><td>'+esc(r.text)+(r.use.length?'<div class="doc-use">'+r.use.map(function(u){return '<div><i>'+esc(u.l)+':</i> '+(u.v?esc(u.v):'<span class="doc-blank">Not added</span>')+'</div>'}).join('')+'</div>':'')+'</td></tr>'}).join('')+'</tbody></table></section>'
  +(p.say?'<section><h2>Teacher language</h2><p class="doc-q">'+esc(p.say)+'</p></section>':'')
  +'<section class="doc-two"><div><h2>Look for</h2><p>'+esc(p.look)+'</p></div><div><h2>If it goes sideways</h2><p>'+esc(p.slip)+'</p></div></section>'
  +'<section><h2>Notes after teaching</h2><div class="doc-lines"><i></i><i></i><i></i></div></section>'
  +'<footer>Created in The Thinking Space by '+esc(S.user)+', '+dt+'. Strategy steps written by Toluca Rivers.'+'</footer></article>';
}
function vStrategy(){
 var si=S.sel,s=ST[si],o=S.pl,team=S.teams[o.team],p=makePlan(si,o),src=SRC[s.src],ins=INP[s.id||s.n]||[],wz=S.wz;
 var tabs=['Add your content','Get ready','Walk through it','Save'];
 var bar='<div class="chips" role="group" aria-label="Plan steps">'+tabs.map(function(t,i){return '<button class="chip '+src.k+'" aria-pressed="'+(wz===i)+'" data-a="wz" data-i="'+i+'">'+(i+1)+'. '+t+'</button>'}).join('')+'</div>';
 var setup='<div class="panel '+src.k+'"><div><span class="label">Grade</span><div class="chips">'+GRADES.map(function(g){return '<button class="chip" aria-pressed="'+(o.g===g)+'" data-a="pl-g" data-i="'+g+'">'+g+'</button>'}).join('')+'</div></div>'
  +'<div><span class="label">Day</span><div class="chips">'+[1,2,3,4,5].map(function(d){return '<button class="chip" aria-pressed="'+(o.day===d)+'" data-a="pl-day" data-i="'+d+'">Day '+d+'</button>'}).join('')+'</div></div>'
  +'<div><span class="label">Time</span><div class="chips">'+[10,15,20,30,45].map(function(t){return '<button class="chip" aria-pressed="'+(o.time===t)+'" data-a="pl-time" data-i="'+t+'">'+t+' min</button>'}).join('')+'</div></div>'
  +'<label class="f">What are students reading or learning?<input type="text" id="pl-topic" value="'+esc(o.topic)+'" placeholder="For example, this week\u2019s text"></label>'
  +'<div><span class="label">Who is planning</span><div class="chips"><button class="chip" aria-pressed="'+(o.who==='solo')+'" data-a="pl-who" data-i="solo">Just me</button><button class="chip" aria-pressed="'+(o.who==='team')+'" data-a="pl-who" data-i="team">My team</button></div></div>'
  +(o.who==='team'?(S.teams.length?'<label class="f">Team<select id="team-select">'+S.teams.map(function(t,i){return '<option value="'+i+'"'+(i===o.team?' selected':'')+'>'+esc(t.name)+'</option>'}).join('')+'</select></label>':'<p class="muted" style="font-size:15px">You have no team space yet.</p><div><button class="btn ghost sm" data-a="go" data-v="teams">Create a team</button></div>'):'')
  +'<div class="card plain"><div class="eyebrow">Best for</div><p>'+esc(s.best)+'</p><div class="eyebrow" style="margin-top:6px">You will need</div><p>'+s.mats.map(esc).join(', ')+'</p></div></div>';
 var summary='<p class="muted">'+gl(o.g)+' \u00b7 Day '+o.day+' \u00b7 '+o.time+' minutes'+(o.topic?' \u00b7 '+esc(o.topic):'')+'</p>';
 var body;
 if(wz===0){
  body='<div class="two">'+setup+'<section class="panel hi '+src.k+'"><h2>Add your content</h2><p class="muted" style="font-size:15px">Type or paste what you will really use. Every step of your plan will show it.</p>'
   +ins.map(function(d){var v=S.inp[si+':'+d[0]]||'';return '<label class="f">'+esc(d[1])+(d[2]==='area'?'<textarea data-inp="'+d[0]+'" placeholder="'+esc(d[3]||'')+'">'+esc(v)+'</textarea>':'<input type="text" data-inp="'+d[0]+'" value="'+esc(v)+'" placeholder="'+esc(d[3]||'')+'">')+'</label>'}).join('')
   +'<div><button class="btn" data-a="wz" data-i="1">Next: get ready</button></div></section></div>';
 }else if(wz===1){
  body='<section class="panel hi '+src.k+'">'+summary+'<h2>Get ready</h2><div class="list">'+p.prep.map(function(x,i){var key=si+':'+i;return '<label class="pic"><input type="checkbox" data-prep="'+key+'"'+(S.prep[key]?' checked':'')+'><span>'+esc(x)+'</span></label>'}).join('')+'</div>'
   +'<div class="card plain"><div class="eyebrow">You will need</div><p>'+s.mats.map(esc).join(', ')+'</p></div>'
   +(ins.length?'<h3>Your content</h3><div class="list">'+p.inputs.map(function(x){return usebox(x.l,x.v)}).join('')+'</div>':'')
   +'<div class="card k2"><div class="eyebrow">Want help getting ready?</div><div class="row"><button class="btn ghost sm" data-a="to-partner" data-who="0" data-q="'+esc('Help me fit '+s.n+' into this week for '+gl(o.g)+'.')+'">Ask your Unit Planner</button><button class="btn ghost sm" data-a="to-partner" data-who="1" data-q="'+esc('Make an anchor chart for '+s.n+(o.topic?' with '+o.topic:'')+'.')+'">Make an anchor chart</button></div></div>'
   +'<div class="row"><button class="btn ghost" data-a="wz" data-i="0">Back</button><button class="btn" data-a="wz" data-i="2">Next: walk through it</button></div></section>';
 }else if(wz===2){
  body='<section class="panel hi '+src.k+'">'+summary
   +'<h2>Walk through it</h2><p class="muted" style="font-size:15px">Read the steps the way you will teach them, so nothing surprises you on the day. Times are a guide for fitting it into your '+o.time+' minutes.</p>'
   +'<div class="seg" role="img" aria-label="Minutes per step">'+p.run.map(function(x,i){return '<i class="'+RK[i]+'" style="width:'+(x.min/p.time*100)+'%"></i>'}).join('')+'</div>'
   +(p.say?'<div class="card k3"><div class="eyebrow">Say</div><p style="font-size:19px;font-weight:500">'+esc(p.say)+'</p></div>':'')
   +p.run.map(function(r,i){return '<div class="step '+RK[i]+'" style="align-items:flex-start"><span class="num">'+(i+1)+'</span><div class="stack" style="gap:8px"><div class="eyebrow">About '+esc(r.min)+' min</div><h3>'+esc(r.t)+'</h3><p style="font-size:18px">'+esc(r.text)+'</p>'+r.use.map(function(x){return usebox(x.l,x.v)}).join('')+'</div></div>'}).join('')
   +'<div class="grid"><div class="card k2"><div class="eyebrow">Look for</div><p>'+esc(p.look)+'</p></div><div class="card k1"><div class="eyebrow">If it goes sideways</div><p>'+esc(p.slip)+'</p></div></div>'
   +'<div class="row"><button class="btn ghost" data-a="wz" data-i="1">Back</button><button class="btn" data-a="wz" data-i="3">Next: save</button></div></section>';
 }else{
  body='<section class="panel hi '+src.k+'"><div><span class="tag">'+src.l+'</span><h2 style="margin-top:8px">'+esc(p.title)+'</h2>'+(p.topic?'<p class="muted" style="margin-top:4px">'+esc(p.topic)+'</p>':'')+(s.why?'<p class="muted" style="margin-top:6px;font-size:15px">'+esc(s.why)+'</p>':'')+'</div>'
   +(ins.length?'<h3>Your content</h3><div class="list">'+p.inputs.map(function(x){return usebox(x.l,x.v)}).join('')+'</div>':'')
   +'<h3>Your steps</h3><div class="steps">'+p.run.map(function(r,i){return '<div class="step '+RK[i]+'"><span class="num">'+(i+1)+'</span><div><b>'+esc(r.t)+'</b> <span class="muted">'+esc(r.min)+' min</span><div>'+esc(r.text)+'</div></div></div>'}).join('')+'</div>'
   +'<div class="grid"><div class="card k2"><div class="eyebrow">Look for</div><p>'+esc(p.look)+'</p></div><div class="card k1"><div class="eyebrow">If it goes sideways</div><p>'+esc(p.slip)+'</p></div><div class="card k4"><div class="eyebrow">Make it more hands-on</div><p>'+esc(p.hands)+'</p></div></div>'
   +'<div class="row"><button class="btn" data-a="doc">Print or save as PDF</button><button class="btn ghost" data-a="copy">Copy my plan</button><button class="btn ghost" data-a="save">Save plan</button>'+(o.who==='team'&&team?'<button class="btn ghost" data-a="post">Post to '+esc(team.name)+'</button>':'')+'</div></section>'
   +'<section class="panel k0"><h3>After you try it</h3><p class="muted" style="font-size:15px">What happened, and what would you change next time?</p><form class="list" data-form="notes"><textarea id="notes-ta" placeholder="Your notes">'+esc(S.notes[si]||'')+'</textarea><div><button class="btn ghost" type="submit">Save my notes</button></div></form></section>'
   +(S.saved.length?'<section class="stack" style="gap:10px"><h3>Saved plans</h3><div class="list">'+S.saved.map(function(x){return '<div class="card plain" style="padding:14px 18px">'+esc(x.title)+'</div>'}).join('')+'</div></section>':'');
 }
 return '<div><button class="btn ghost sm" data-a="back-strats">All strategies</button></div>'
  +'<div><h1>'+esc(s.n)+'</h1><p class="lede" style="margin-top:6px">'+esc(s.line)+'</p>'+(s.card?'<a class="btn scard" href="'+esc(s.card)+'" target="_blank" rel="noopener">'+ic('print',18)+'Print the strategy card</a>':'')+'</div>'+bar+body;
}

var PART=[
 {n:'Unit Planner',line:'Plan a unit week by week from your real lessons.',hi:'Hi, I am your Unit Planner partner. Tell me the grade and unit you are planning and I will draft a first pass right away.',chips:['Plan Unit 3 for Grade 3','Show where skills repeat across the weeks','Help me fit a strategy into my week']},
 {n:'Anchor Chart Builder',line:'Turn a strategy or skill into a chart students can use.',hi:'Hi, I am your Anchor Chart Builder. Tell me the strategy or skill and I will outline a chart you can draw or print.',chips:['Make a chart for Read the Text Twice','Make a chart for main idea','Make a chart for Comparison Grid']}
];
function partnerReply(who,txt,u){
 var q=txt.replace(/\s+/g,' ').slice(0,140);
 if(who===0){
  if(u===1)return 'Here is a first pass for "'+q+'" so you have something to react to.\n\nDay 1: Read the text once for the story.\nDay 2: Read again and mark the skill the week is built on.\nDay 3: Practice the skill with a partner.\nDay 4: Apply it to a new text.\nDay 5: Assessment, with a quick review before it.\n\nThis is only a shape. Paste your real lessons for the week, one per line, and I will swap in your lesson names and show where skills repeat.';
  return 'Thanks, that helps. Using what you just told me ("'+q+'"), I would keep what you already teach, move practice earlier in the week and add one short check on Day 3 so nothing on Day 5 is a surprise. I can turn this into a one page plan whenever you are ready.';
 }
 if(u===1)return 'Here is a chart outline for "'+q+'".\n\nTitle: '+q+'\nWhat it is: one plain sentence\nSteps: 1, 2 and 3, with a small picture for each\nExample: one short example from this week\nSentence stem: "I know because..."\n\nTell me the grade and a sample sentence or text and I will write the real wording.';
 return 'Thanks. With "'+q+'" as the example, I would put the three steps on the left, the example on the right and the sentence stem along the bottom, so students can use it during partner talk.';
}
function vPartners(){var u=(MM.links||{}).partners;return hero('partners','Thinking partners','Talk through a planning question with an AI partner built for teachers.')+'<section class="panel k5">'+(u?'<p>Thinking partners opens on its own page. You stay signed in.</p><div><a class="btn" href="'+esc(u)+'" target="_blank" rel="noopener">Open Thinking partners</a></div>':'<p>Thinking partners will be here soon.</p>')+'</section>'}
function pickerHtml(exclude){
 var rows=MEMBERS.map(function(m,i){
  if(exclude.indexOf(m.n)>-1||m.n===MM.pname)return '';
  return '<label class="mem" data-find="'+esc((m.n+' '+m.s+' '+m.g).toLowerCase())+'"><input type="checkbox" data-pick="'+i+'"'+(S.draft.sel[i]?' checked':'')+'>'+av(m.n,true)+'<span class="who"><b>'+esc(m.n)+bdg(m.n)+'</b><span class="muted" style="font-size:14px">'+esc([m.g,m.s].filter(Boolean).join(', ')||'Member')+'</span></span><span class="badge">Active member</span></label>'}).join('');
 return '<div class="row" style="gap:8px">'+ic('lock',18)+'<b>Members who chose to appear in team search</b></div><p class="muted" style="font-size:14px">Members are listed only if they turn this on in Account. </p>'
  +'<input type="text" id="mem-search" placeholder="Search by name or school" aria-label="Search members">'
  +'<div class="list" id="mem-list">'+rows+'</div><p id="mem-none" class="muted" hidden>No match. Only active members of The Thinking Space appear here.</p>';
}
function vTeams(){
 var side='<div class="tbar">'+S.teams.map(function(t,i){return '<button class="tabbtn" data-a="open-team" data-i="'+i+'"'+(!S.creating&&!S.adding&&S.team===i?' aria-current="true"':'')+'>'+ic('team',20)+esc(t.name)+'</button>'}).join('')+'<button class="btn ghost sm" data-a="new-team">Create a team</button></div>';
 var main;
 if(S.creating||!S.teams.length){
  main='<section class="panel k4"><h2>Create a team</h2><p>Choose from confirmed members. If someone’s membership ends, they leave the team space too. Good for a grade level team or teacher friends you met here.</p>'
   +'<form id="f-team" class="list"><label class="f">Team name<input type="text" id="tm-name" value="'+esc(S.draft.name)+'" placeholder="Room 12 Third Grade"></label>'
   +pickerHtml([])
   +(S.draftErr?'<p class="err">'+esc(S.draftErr)+'</p>':'')+'<div class="row"><button class="btn" type="submit">Create team</button>'+(S.teams.length?'<button class="btn ghost" type="button" data-a="cancel-new">Cancel</button>':'')+'</div></form></section>';
 }else if(S.adding){
  var t0=S.teams[S.team];
  main='<section class="panel k4"><h2>Add members to '+esc(t0.name)+'</h2><form id="f-add" class="list">'+pickerHtml(t0.members)
   +(S.draftErr?'<p class="err">'+esc(S.draftErr)+'</p>':'')+'<div class="row"><button class="btn" type="submit">Add to team</button><button class="btn ghost" type="button" data-a="cancel-new">Cancel</button></div></form></section>';
 }else{
  var t=S.teams[S.team];
  main='<section class="stack k4"><div class="hero"><span class="ico">'+ic('lock',28)+'</span><div style="flex:1;min-width:200px"><h1>'+esc(t.name)+'</h1><p class="lede">A private space. Only the teachers added to it can see these plans.</p></div></div>'
   +'<div class="row">'+t.members.map(function(m){return av(m)}).join('')+'<span class="muted">'+t.members.length+' confirmed members</span><button class="btn ghost sm" data-a="add-members">Add members</button></div>'
   +(t.posts.length?'':'<p class="muted">No plans here yet. Plan a strategy, choose My team and post it here.</p>')
   +t.posts.map(function(po,j){return '<article class="post"><div class="row">'+av(po.by)+'<div><b>'+esc(po.by)+bdg(po.by)+'</b><div class="muted" style="font-size:14px">Plan posted from Strategies</div></div></div><h2>'+esc(po.plan.title)+'</h2>'
     +'<div>'+po.plan.run.map(function(r,i){return '<div class="mini '+RK[i]+'"><i></i><div><b>'+esc(r.t)+', '+esc(r.min)+' min.</b> '+esc(r.text)+'</div></div>'}).join('')+'</div>'
     +'<p><b>Look for:</b> '+esc(po.plan.look)+'</p>'
     +'<div class="eyebrow">'+po.c.length+' comment'+(po.c.length===1?'':'s')+'</div>'+commentsHtml(po.c)+commentForm('team',S.team,'Add to our plan or leave a comment',j)+'</article>'}).join('')+'</section>';
 }
 return hero('teams','Teams','Plan together in a private space. Only members you add can see it.')+side+main;
}

function vReflect(){
 var i=S.rf,w=S.shops[i],d=S.rfd;
 function scale(key,lab){return '<div><span class="label">'+lab+'</span><div class="chips">'+[1,2,3,4,5].map(function(n){return '<button type="button" class="chip" aria-pressed="'+(d[key]===n)+'" data-a="rf-set" data-key="'+key+'" data-i="'+n+'">'+n+'</button>'}).join('')+'</div></div>'}
 return '<div><button class="btn ghost sm" data-a="back-workshops">Back to the workshop</button></div>'
  +'<section class="hero k5"><span class="ico">'+ic('badge',28)+'</span><div><h1>Planning Reflection</h1><p class="lede">'+esc(w.t)+'. It takes about three minutes, and it finishes your '+w.h+' PD hours.</p></div></section>'
  +'<form id="f-reflect" class="panel k5">'
  +scale('u','How useful was this workshop? (1 is not very, 5 is very)')
  +scale('c','How ready do you feel to use it in your classroom? (1 is not ready, 5 is ready)')
  +'<label class="f">Which strategy will you try first?<select id="rf-s"><option value="">Choose one</option>'+ST.filter(function(s){return !s.hide}).map(function(s){return '<option'+(d.s===s.n?' selected':'')+'>'+esc(s.n)+'</option>'}).join('')+'</select></label>'
  +'<label class="f">What is still unclear? (optional)<textarea id="rf-x">'+esc(d.x||'')+'</textarea></label>'
  +'<label class="f">What would you like a workshop on next? (optional)<textarea id="rf-y">'+esc(d.y||'')+'</textarea></label>'
  +(d.err?'<p class="err">'+esc(d.err)+'</p>':'')
  +'<div class="row"><button class="btn" type="submit">Send my reflection</button></div></form>';
}
function avg(a){return a.length?a.reduce(function(x,y){return x+y},0)/a.length:0}
function bars(rows,max,cls){return '<div class="list">'+rows.map(function(r){return '<div><div class="row" style="justify-content:space-between;gap:8px"><span style="font-size:15px;font-weight:500">'+esc(r[0])+'</span><b>'+r[2]+'</b></div><div class="bar" style="width:100%;margin-top:4px"><i class="'+(r[3]||cls)+'" style="width:'+Math.round(r[1]/max*100)+'%"></i></div></div>'}).join('')+'</div>'}
var WV=[
 {n:124,st:92,fin:74,avg:81,rf:61,r:[100,97,94,92,88,86,83,80,78,74]},
 {n:124,st:71,fin:52,avg:63,rf:40,r:[100,93,84,76,70,66,60,57,54,52]},
 {n:124,st:58,fin:37,avg:51,rf:29,r:[100,90,76,64,55,48,44,41,39,37]},
 {n:124,st:44,fin:33,avg:49,rf:24,r:[100,92,82,70,60,52,46,40,36,33]},
 {n:124,st:30,fin:19,avg:38,rf:12,r:[100,88,70,55,44,36,30,26,22,19]}
];
function vInsights(){
 var rows=WV.map(function(v,i){var w=S.shops[i];var big=0,bi=0;for(var j=1;j<10;j++){var d=v.r[j-1]-v.r[j];if(d>big){big=d;bi=j}}
  var at=Math.round(bi/10*w.m);return {i:i,w:w,v:v,at:at,pct:bi*10,drop:big}});
 var avgFin=Math.round(rows.reduce(function(a,x){return a+x.v.fin},0)/rows.length);
 var low=rows.slice().sort(function(a,b){return a.v.fin-b.v.fin})[0];
 var worst=rows.slice().sort(function(a,b){return b.drop-a.drop})[0];
 var stat=function(l,v,k,s){return '<div class="card '+k+'"><div class="eyebrow">'+l+'</div><h1>'+v+'</h1>'+(s?'<p class="muted" style="font-size:14px">'+s+'</p>':'')+'</div>'};
 return '<div class="ws-head"><h1>Workshop insights</h1><p class="muted">Who started, how far they got and where they stopped. Only you see this page.</p></div>'
  +'<p class="muted" style="font-size:15px">Sample numbers so you can see how it looks. In the real build the video player saves how far each member watched every few seconds, and this page adds it up.</p>'
  +'<div class="grid">'+stat('Members',WV[0].n,'k0','active this month (sample)')+stat('Average finished',''+avgFin+'%','k5','watched to the end, across workshops')+stat('Reflections done',Math.round(rows.reduce(function(a,x){return a+x.v.rf},0)/rows.length)+'%','k2','of members who started')+'</div>'
  +'<section class="panel k3"><h2>What stands out</h2><div class="list">'
  +'<div class="step k1"><span class="num">1</span><div><b>'+esc(low.w.t)+' has the lowest finish rate</b><div>Only '+low.v.fin+'% of members watched to the end. A short version or a clearer title might help.</div></div></div>'
  +'<div class="step k2"><span class="num">2</span><div><b>Biggest drop: '+esc(worst.w.t)+'</b><div>'+worst.drop+' points of members stop around minute '+worst.at+' ('+worst.pct+'% in). That is the part to look at first.</div></div></div></div></section>'
  +'<div class="stack" style="gap:16px">'+rows.map(function(x){var v=x.v;
    return '<section class="panel '+x.w.k+'"><div class="row" style="justify-content:space-between;align-items:flex-start"><div><h3>'+esc(x.w.t)+'</h3><div class="muted" style="font-size:14px">'+x.w.m+' min · '+x.w.h+' PD hours</div></div></div>'
    +'<div class="ins"><div><b>'+v.st+'%</b><span>started</span></div><div><b>'+v.fin+'%</b><span>finished</span></div><div><b>'+v.avg+'%</b><span>average watched</span></div><div><b>'+Math.round(v.avg/100*x.w.m)+' min</b><span>average time</span></div><div><b>'+v.rf+'%</b><span>reflection done</span></div></div>'
    +'<div><div class="muted" style="font-size:13px;margin-bottom:4px">Share of members still watching, by tenth of the video</div><div class="ret">'+v.r.map(function(p,j){return '<span title="'+p+'% still watching" style="height:'+Math.max(6,p)+'%"><i>'+p+'</i></span>'}).join('')+'</div><div class="ret-ax"><span>Start</span><span>End</span></div></div></section>'}).join('')+'</div>';
}
function vDash(){
 var R=S.resp,n=R.length;
 var byW=S.shops.map(function(w,i){var r=R.filter(function(x){return x.w===i});return {t:w.t,k:w.k,n:r.length,u:avg(r.map(function(x){return x.u})),c:avg(r.map(function(x){return x.c}))}}).filter(function(x){return x.n>0});
 var dist=[1,2,3,4,5].map(function(v){return R.filter(function(x){return x.c===v}).length});
 var maxd=Math.max.apply(null,dist.concat([1]));
 var cnt={};R.forEach(function(x){cnt[x.s]=(cnt[x.s]||0)+1});
 var top=Object.keys(cnt).map(function(k){return [k,cnt[k]]}).sort(function(a,b){return b[1]-a[1]}).slice(0,6);
 var unclear=R.filter(function(x){return x.x});var asks=R.filter(function(x){return x.y});
 var lowU=byW.slice().sort(function(a,b){return a.u-b.u})[0],lowC=byW.slice().sort(function(a,b){return a.c-b.c})[0];
 var sug=[];
 if(lowU)sug.push(['Revisit '+lowU.t,'It has the lowest usefulness rating ('+lowU.u.toFixed(1)+' of 5). Read the comments below and consider re-recording the part members found confusing.','k1']);
 if(lowC&&lowC!==lowU)sug.push(['Add a follow-up for '+lowC.t,'Members feel least ready to use it (' +lowC.c.toFixed(1)+' of 5). A ten minute demo video or one more handout would help.','k2']);
 if(top[0])sug.push(['Make a short tip for '+top[0][0],top[0][1]+' members chose it as the strategy to try first, so more support for it will be used.','k3']);
 if(unclear.length)sug.push(['Answer the open questions',unclear.length+' members said something is still unclear. Answering the top two this week keeps them from drifting away.','k4']);
 if(asks.length)sug.push(['Plan your next workshop from these requests',asks.length+' members told you what they want next. They are listed below.','k0']);
 var tn=S.tried.length,tdn=S.tried.filter(function(t){return t.o==='didnt'}).length;
 if(tn&&tdn/tn>=.1)sug.push(['Offer a ten minute starter version',Math.round(tdn/tn*100)+'% of members who followed up did not get to the strategy. A shorter way to start it may help them try it.','k2']);
 var stat=function(l,v,k){return '<div class="card '+k+'"><div class="eyebrow">'+l+'</div><h1>'+v+'</h1></div>'};
 return hero('dashboard','Member feedback','Everything members tell you in their Planning Reflections, in one place.')
  +'<p class="muted" style="font-size:15px">Every Planning Reflection members send shows up here.</p>'
  +'<div class="grid">'+stat('Reflections',n,'k1')+stat('Average usefulness',avg(R.map(function(x){return x.u})).toFixed(1)+' / 5','k5')+stat('Average readiness',avg(R.map(function(x){return x.c})).toFixed(1)+' / 5','k2')+'</div>'
  +'<section class="panel k3"><h2>Suggested next steps</h2><p class="muted" style="font-size:15px">Worked out from the ratings and comments below.</p><div class="list">'+sug.map(function(s,i){return '<div class="step '+s[2]+'"><span class="num">'+(i+1)+'</span><div><b>'+esc(s[0])+'</b><div>'+esc(s[1])+'</div></div></div>'}).join('')+'</div></section>'
  +'<div class="grid"><section class="panel k5"><h3>Usefulness by workshop</h3>'+bars(byW.map(function(w){return [w.t+' ('+w.n+')',w.u,w.u.toFixed(1)]}),5,'')+'</section>'
  +'<section class="panel k2"><h3>How ready members feel</h3><div class="row" style="align-items:flex-end;gap:10px;height:150px;flex-wrap:nowrap">'+dist.map(function(v,i){return '<div style="flex:1;display:flex;flex-direction:column;align-items:center;justify-content:flex-end;height:100%;gap:4px"><b>'+v+'</b><div class="k2" style="width:100%;height:'+Math.max(4,Math.round(v/maxd*100))+'px;background:var(--k);border-radius:8px"></div><span class="muted" style="font-size:14px">'+(i+1)+'</span></div>'}).join('')+'</div><p class="muted" style="font-size:14px">1 is not ready, 5 is ready</p></section>'
  +'<section class="panel k4"><h3>Strategies members will try first</h3>'+bars(top.map(function(t){return [t[0],t[1],t[1]]}),top.length?top[0][1]:1,'')+'</section></div>'
  +triedHtml()
  +'<div class="grid"><section class="panel k1"><h3>What is still unclear</h3><div class="list">'+(unclear.length?unclear.map(function(x){return '<div class="card plain" style="padding:12px 16px"><div class="muted" style="font-size:13px">'+esc(S.shops[x.w].t)+(x.me?' · you':'')+'</div>'+esc(x.x)+'</div>'}).join(''):'<p class="muted">Nothing yet.</p>')+'</div></section>'
  +'<section class="panel k0"><h3>What members want next</h3><div class="list">'+(asks.length?asks.map(function(x){return '<div class="card plain" style="padding:12px 16px"><div class="muted" style="font-size:13px">After '+esc(S.shops[x.w].t)+(x.me?' · you':'')+'</div>'+esc(x.y)+'</div>'}).join(''):'<p class="muted">Nothing yet.</p>')+'</div></section></div>';
}
function playerHtml(){var ru=realUrl();if(ru)return iframeHtml(ru);return '<div class="player" id="player"><div class="pstage"><div class="ph">Sample clip, '+DUR+' seconds. The real video plays here.</div><button class="pplay" id="pplay" data-a="p-toggle" aria-label="Play">'+ic('play',40)+'</button><div class="cap" id="cap"></div></div>'
   +'<div class="pctl"><button class="pbtn" id="pbtn" data-a="p-toggle" aria-label="Play">'+ic('play',22)+'</button><span class="ptime" id="ptime">0:00 / '+fmt(DUR)+'</span><input class="pseek" id="pseek" type="range" min="0" max="'+DUR+'" step="0.1" value="0" aria-label="Seek"><button class="pbtn" data-a="p-cc" aria-pressed="'+P.cc+'" aria-label="Captions">CC</button><button class="pbtn" data-a="p-fs" aria-label="Full screen">'+ic('fs',22)+'</button></div></div>'}
function transcriptHtml(){if(realUrl())return '';
 var cues=CUES.map(function(c){return '<button class="cue" data-a="p-seek" data-t="'+c[0]+'"><time>'+fmt(c[0])+'</time><span class="t">'+(S.showOrig?c[2].replace(/\b(um|uh|you know|like|gonna)\b,?/gi,function(m){return '<s>'+m+'</s>'}):esc(c[3]))+'</span></button>'}).join('');
 return '<section class="panel k0"><div class="row" style="justify-content:space-between"><h2>Transcript</h2><button class="chip" aria-pressed="'+S.showOrig+'" data-a="orig">Show filler words</button></div><p class="muted" style="font-size:15px">Captions are written automatically from the audio and cleaned up, so filler words like um, uh and you know are removed. The timing stays the same.</p><div class="list" style="gap:2px">'+cues+'</div></section>';
}
function mnPop(t){
 var old=document.querySelector('.mn-pop');if(old)old.remove();
 var m=/@([A-Za-z]*)$/.exec(t.value.slice(0,t.selectionStart));if(!m)return;
 var q=m[1].toLowerCase(),c=mnNames().filter(function(n){return n.toLowerCase().indexOf(q)===0}).slice(0,5);if(!c.length)return;
 var d=document.createElement('div');d.className='mn-pop';d.setAttribute('role','listbox');
 d.innerHTML=c.map(function(n){return '<button type="button" data-a="mn-pick" data-v="'+esc(n)+'">'+av(n,true)+'<span>'+esc(n)+'</span></button>'}).join('');
 t.closest('form').insertBefore(d,t.closest('form').querySelector('.mn-hint'));MN.ta=t;
}
var MN={ta:null};
function vAsk(){
 var L=aqList();
 var row=L.length?'<section class="prow"><div class="rowh"><div><div class="k">Video answers</div><h2>Answered questions</h2></div>'+(L.length>2?arrows('aqs'):'')+'</div><div class="scroller" id="aqs">'+L.map(function(x,n){var it=x.it,u=MM.thumbs&&MM.thumbs[it[3]];
   return '<button class="vc faq '+RK[n%5]+'" data-a="aq-open" data-i="'+x.i+'" data-q="'+esc(it[0].toLowerCase())+'"><span class="th">'+(u?thumbImg(it[3]):'<span class="q">'+esc(it[0])+'</span>')+(it[1]?'<span class="dur">'+it[1]+' min</span>':'')+(x.v?'':'<span class="tag">No video yet. Only you see this.</span>')+'</span><span class="vb"><span class="m">Answered by Toluca</span><span class="vt">'+esc(u?it[0]:'Watch the answer, then try it with your own class')+'</span></span></button>'}).join('')+'</div><p class="muted" id="aq-none" hidden>No answered question matches that yet. Send it below and I\u2019ll answer it.</p></section>':'';
 return '<div class="ws-head"><h1>Ask Toluca</h1><p class="muted">'+(L.length?'Search the answered questions first. If yours isn\u2019t there, send it below and I\u2019ll answer it.':'Send me your question below and I\u2019ll answer it.')+'</p></div>'
  +(L.length?'<div class="search2">'+ic('search',20)+'<input type="search" id="aq-s" placeholder="Search answered questions, like phonics or early finishers" aria-label="Search answered questions"></div>':'')
  +row
  +'<section class="askbox"><div><h2>Ask your own question</h2><p class="muted">I read every one, and yours might turn into the next video here. Questions about billing, coupons or something not working come here too. I reply by email, usually within a couple of school days.</p></div>'
  +'<form class="list" data-form="ask"><label class="f">What is this about?<select id="ak-t"><option>A question for Toluca</option><option>Coupon or discount</option><option>Billing or my account</option><option>Something is not working</option></select></label>'
  +'<label class="f">Your message<textarea id="ak-m" required placeholder="What are you stuck on this week?"></textarea></label>'
  +'<div><button class="btn" type="submit">Send to Toluca</button></div></form></section>';
}

function vManage(){var base=(MM.adminUrl||'').replace(/page=.*$/,'page=');return '<div class="ws-head"><h1>Manage content</h1><p class="muted">These open in your WordPress dashboard. Changes show up for members right away, and nothing needs a plugin update.</p></div><div class="grid">'+[['Dashboard','Your overview and setup checklist.','mmtsm_home'],['Members','Who is active, PD hours, download CSV.','mmtsm_members'],['Videos','Match your Bunny videos to lessons.','mmtsm_videos'],['Workshops','Rename, edit goals, add or hide.','mmtsm_ws'],['Strategies','Add or edit a strategy.','mmtsm_strats'],['Handouts','Upload files for each workshop.','mmtsm_hand'],['Learning Paths','Build paths with a picker.','mmtsm_paths'],['Comments','Reply to or delete comments.','mmtsm_comments'],['Inbox','Questions from members.','mmtsm_inbox'],['Announcements','Send a notice to every member.','mmtsm_announce'],['Settings','Keys, test members, links.','mmtsm']].map(function(x){return '<a class="card k2" href="'+esc(base+x[2])+'" style="text-decoration:none;color:inherit"><h3>'+x[0]+'</h3><p class="muted">'+x[1]+'</p></a>'}).join('')+'</div>'}
function vNotices(){
 var un=S.nt.filter(function(n){return !n.r}).length;
 return '<div class="ws-head"><h1>Notifications</h1><p class="muted">When someone tags you with @ or replies to you, it shows up here.</p></div>'
  +'<div class="nt-top"><span class="muted">'+(un?un+' new':'You are all caught up')+'</span>'+(un?'<button class="qz-x" data-a="nt-read">Mark all as read</button>':'')+'</div>'
  +'<div class="nt-l">'+S.nt.map(function(n,i){return '<button class="nt'+(n.r?'':' new')+'" data-a="nt-open" data-i="'+i+'">'+av(n.by,true)+'<span class="nt-t"><b>'+esc(n.by)+'</b> '+esc(n.x)+'<em>'+esc(n.when)+'</em></span>'+(n.r?'':'<i class="nt-dot" aria-label="New"></i>')+'</button>'}).join('')+'</div>';
}
function cHours(){var m=LES.filter(req).reduce(function(a,l){return a+l.m},0);return Math.round(m/15)/4}
function courseDone(){return LES.filter(req).every(function(l){return S.cdone[l.k]})}
function vCCert(){
 return '<div><button class="back" data-a="cc-back">Back to the course</button></div>'
  +'<div class="cert k5"><div class="logo" style="align-items:center"><b>MARKERS</b><small>AND MINIONS</small></div><div class="eyebrow">The Thinking Space</div><h2>Certificate of Completion</h2><p>This certifies that</p><h1 style="font-size:36px">'+esc(S.full||S.user)+'</h1><p>has completed the course</p><h3>'+esc(COURSE.t)+'</h3><p class="muted" style="font-size:14px">Grade '+S.cg+' planning, with all required lessons.</p><p><b>'+cHours()+' PD hours</b></p><p class="muted">Toluca Rivers, The Thinking Space · '+new Date().toLocaleDateString('en-US',{year:'numeric',month:'long',day:'numeric'})+'</p><p class="muted" style="font-size:13px">Workshop time only, not accredited credit.</p></div>'
  +'<div class="row"><button class="btn" data-a="dl-cert">Download PDF</button></div>';
}
function vCourses(){
 var head='<div class="ws-head"><h1>'+esc(COURSE.t)+'</h1><p class="muted">'+esc(COURSE.d)+'</p></div>';
 if(S.plan!=='annual'){
  return head
   +'<section class="panel hi k0"><span class="cico">'+ic('lock')+'</span><h2>This course comes with annual membership</h2><p>You are on a monthly membership, so the lessons are locked. Annual members get the whole course along with everything else in The Thinking Space.</p><div><button class="btn" data-a="toast-up">See annual membership</button></div></section>'
   +'<section class="panel k0"><h3>What is inside</h3><div class="list">'+COURSE.mods.map(function(m,i){return '<div class="card plain" style="padding:12px 16px"><b>Module '+(i+1)+'. '+esc(m.t)+'</b><div class="muted" style="font-size:15px">'+m.l.length+' lessons</div></div>'}).join('')+'</div></section>';
 }
 if(S.cc)return vCCert();
 if(S.lesson!==null)return vLesson();
 var RQ=LES.filter(req),done=RQ.filter(function(l){return S.cdone[l.k]}).length,tot=RQ.length,nx=RQ.filter(function(l){return !S.cdone[l.k]})[0];
 var mins=RQ.reduce(function(a,l){return a+l.m},0);
 var cm=(S.cm===null||S.cm===undefined)?(nx?nx.mi:0):S.cm,M=COURSE.mods[cm],ls=LES.filter(function(l){return l.mi===cm});
 var mm=ls.filter(req).reduce(function(a,l){return a+l.m},0),hasG=ls.some(function(l){return l.g});
 return head
  +'<section class="cprog"><div class="cp-l"><b>'+done+' of '+tot+' lessons done</b><span class="muted">About '+Math.round(mins/60*10)/10+' hours in all</span></div>'
  +'<div class="gs-bar" role="progressbar" aria-valuenow="'+done+'" aria-valuemin="0" aria-valuemax="'+tot+'"><i style="width:'+Math.round(done/tot*100)+'%"></i></div>'
  +(nx?'<button class="btn sm" data-a="c-open" data-i="'+nx.id+'">'+(done?'Continue: ':'Start: ')+esc(nx.t)+'</button>':'<span class="muted">Course finished. The lessons stay here whenever you want to look back.</span>')+'</section>'
  +(courseDone()?'<section class="panel hi k5" style="flex-direction:row;flex-wrap:wrap;align-items:center;justify-content:space-between"><div><h3>You finished the course</h3><p class="muted">Your certificate is ready: '+cHours()+' PD hours.</p></div><button class="btn" data-a="cc-open">View course certificate</button></section>':'')
  +'<div class="cnav"><nav class="cmods" aria-label="Course modules">'+COURSE.mods.map(function(m,mi){var l2=LES.filter(function(l){return l.mi===mi&&req(l)}),dn=l2.filter(function(l){return S.cdone[l.k]}).length;
    return '<button class="cmb '+RK[mi%5]+'" data-a="c-mod" data-i="'+mi+'"'+(mi===cm?' aria-current="true"':'')+'><span class="cmn">'+(dn===l2.length&&l2.length?tick:(mi===0?ic('play',16):mi))+'</span><span class="cmt"><b>'+esc(m.t)+'</b><span>'+dn+' of '+l2.length+' done</span><i><u style="width:'+Math.round(dn/Math.max(1,l2.length)*100)+'%"></u></i></span></button>'}).join('')+'</nav>'
  +'<section class="cmain '+RK[cm%5]+'"><div class="cm-h"><div class="eyebrow">'+(cm===0?'Start here':'Module '+cm+' of '+(COURSE.mods.length-1))+'</div><h2>'+esc(M.t)+'</h2><p class="muted">'+ls.filter(req).length+' lessons for you · '+mm+' min</p></div>'+(hasG?'<div class="gpick"><span>Which grade do you teach?</span><div class="chips" role="group" aria-label="Your grade">'+['K','1','2','3','4','5','6'].map(function(g){return '<button class="chip k0" data-a="c-grade" data-v="'+g+'" aria-pressed="'+(S.cg===g)+'">'+(g==="K"?"K":g)+'</button>'}).join('')+'</div><p class="muted" style="font-size:14px">Watch the planning video for your grade. The other grades are optional and do not count toward finishing the course.</p></div>':'')
  +'<div class="crows">'+ls.map(function(l,k){var d=S.cdone[l.k],isn=nx&&nx.id===l.id;
    return '<button class="crow'+(d?' done':'')+(isn?' next':'')+(req(l)?'':' opt')+'" data-a="c-open" data-i="'+l.id+'"><span class="cdot">'+(d?tick:(k+1))+'</span><span class="ct">'+esc(l.t)+(isn?'<em>Up next</em>':'')+(req(l)?'':'<em class="o">Optional</em>')+'</span><span class="cmeta">'+(l.hand.length?ic('dl',16)+' ':'')+l.m+' min</span></button>'}).join('')+'</div>'
  +'<div class="cm-f">'+(cm>0?'<button class="qz-x" data-a="c-mod" data-i="'+(cm-1)+'">← '+(cm===1?'Orientation':'Module '+(cm-1))+'</button>':'<span></span>')+(cm<COURSE.mods.length-1?'<button class="qz-x" data-a="c-mod" data-i="'+(cm+1)+'">Module '+(cm+1)+' →</button>':'')+'</div></section></div>'
  +'<p class="muted" style="font-size:14px">Fitting It All In is for teachers using a core ELA curriculum. The Thinking Space is not affiliated with any curriculum publisher.</p>';
}
function vLesson(){
 var l=LES[S.lesson],d=!!S.cdone[l.k],nx=LES.filter(function(x){return x.id>l.id&&req(x)})[0],m=COURSE.mods[l.mi];
 var hand=l.hand.length?l.hand.map(function(h){return '<div class="hand"><span class="n">'+esc(h[0])+'</span>'+(h[1]&&h[1]!=='File'?'<span class="badge">'+esc(h[1])+'</span>':'')+'<button class="btn ghost sm" data-a="dl-hand" data-u="'+esc(h[2]||'')+'">Download</button></div>'}).join(''):'<p class="muted">No handouts for this lesson.</p>';
 var banner=d?'<section class="panel k0" style="flex-direction:row;flex-wrap:wrap;align-items:center;justify-content:space-between"><div><h3>Lesson complete</h3><p class="muted">'+(nx?'Next up: '+esc(nx.t):'That was the last lesson.')+'</p></div>'+(nx?'<button class="btn" data-a="c-open" data-i="'+nx.id+'">Next lesson</button>':'<button class="btn" data-a="c-back">Back to the course</button>')+'</section>':'';
 return vidPage({back:['c-back','Back to the course'],title:l.t,meta:'Module '+(l.mi+1)+' \u00b7 '+esc(m.t)+' \u00b7 '+l.m+' min',
  btn:'<button class="btn'+(d?' ghost':'')+'" data-a="c-done">'+(d?tick+' Complete':'Mark as complete')+'</button>',
  player:playerHtml(),under:'<div class="lnav">'+(l.id>0?'<button class="btn ghost sm" data-a="c-open" data-i="'+(l.id-1)+'">\u2190 Previous</button>':'<span></span>')+(nx?'<button class="btn ghost sm" data-a="c-open" data-i="'+nx.id+'">Next lesson \u2192</button>':'')+'</div>',
  side:l.hand.length?'<section class="kcard"><h2>Handouts for this lesson</h2><div class="list">'+hand+'</div></section>':'',
  talk:commentsHtml(S.ccm[l.k]||[])+commentForm('lesson',l.k,'Ask a question or share what you tried'),below:banner+transcriptHtml()});
}
var LIB={
 ex:{t:'Exemplar lessons',d:'',items:[['Reading the text twice, Grade 3',26,'Grade 3'],['Annotating the end of week assessment, Grade 5',22,'Grade 5'],['Building a comparison grid, Grade 2',24,'Grade 2'],['Cut-up story sequencing, Grade 1',18,'Grade 1']]},
 boot:{t:'Ready Set Teach Bootcamp',d:'The two day bootcamp, eight sessions you can watch in order or one at a time.',items:[['Day 1, Session 1',45,'Bootcamp'],['Day 1, Session 2',45,'Bootcamp'],['Day 1, Session 3',45,'Bootcamp'],['Day 1, Session 4',45,'Bootcamp'],['Day 2, Session 1',45,'Bootcamp'],['Day 2, Session 2',45,'Bootcamp'],['Day 2, Session 3',45,'Bootcamp'],['Day 2, Session 4',45,'Bootcamp']]},
 aq:{t:'Answered questions',d:'',items:[]},
 qa:{t:'Quick coaching Q+A',d:'',items:[['Consolidating lessons when time runs short',9,'Member question'],['More phonics practice without more prep',8,'Member question'],['What to do when most of the class is behind',7,'Member question'],['Making small groups fit a short block',9,'Member question']]}
};
(function(){var L=(MM.content||{}).library||{};['ex','qa'].forEach(function(k){if(L[k]){if(L[k].t)LIB[k].t=L[k].t;LIB[k].d=L[k].d||''}})})();
function libList(){return LIB[S.lib].items}
/* 0.18.0: watched marks use each lesson's permanent key, so hiding or adding lessons never moves them */
function LKEY(lib,i){var it=LIB[lib]&&LIB[lib].items[i];return it&&it[3]?'k:'+it[3]:lib+':'+i}
var EXT=[];
function exChips(){if(S.lib!=='ex')return '';var have={};LIB.ex.items.forEach(function(it){if(it[5])have[it[5]]=(have[it[5]]||0)+1});var ts=EXT.filter(function(t){return have[t]});if(!ts.length)return '';if(S.exf&&!have[S.exf])S.exf='';
 return '<div class="fseg exf" role="group" aria-label="Filter exemplar lessons by type"><button data-a="exf" data-i="" aria-pressed="'+(!S.exf)+'">All</button>'+ts.map(function(t){return '<button data-a="exf" data-i="'+esc(t)+'" aria-pressed="'+(S.exf===t)+'">'+esc(t)+' <span class="muted">'+have[t]+'</span></button>'}).join('')+'</div>'}
function libOrder(){var L=libList(),O=(MM.order&&MM.order[S.lib])||[],ix=L.map(function(x,i){return i});if(!O.length)return ix;var pp=function(i){var p=O.indexOf(L[i][3]);return p<0?1e6:p};return ix.sort(function(a,b){return pp(a)-pp(b)||a-b})}
function bootN(){var n=0;for(var i=0;i<LIB.boot.items.length;i++)if(S.ldone['boot:'+i])n++;return n}
function bootBanner(){var n=bootN(),t=LIB.boot.items.length,all=n===t;
 return '<section class="panel k5" style="flex-direction:row;flex-wrap:wrap;align-items:center;justify-content:space-between"><div><h3>Bootcamp PD certificate</h3><p class="muted">'+n+' of '+t+' sessions watched. Watch all '+t+' and complete the reflection to earn '+S.shops[5].h+' PD hours.</p></div>'+(all?'<button class="btn" data-a="go" data-v="pd">Go to my PD hours</button>':'')+'</section>'}
function vLibVideo(){
 var it=libList()[S.li],key=LKEY(S.lib,S.li),d=!!S.ldone[key];
 var bk=S.lib==='aq'?['ask-back','Back to Ask Toluca']:S.lib==='qa'?['qa-back','Back to '+navLabel(S.from||'workshops')]:['l-back','Back to '+esc(WD('page.library.t','Teaching in Action'))];
 var L=libList(),more=S.lib==='ex'?after(L.length,S.li).map(function(j){var x=L[j];return vcard({a:'l-open',attrs:' data-i="'+j+'"',thumb:x[3]||S.lib+':'+j,dur:x[1],meta:x[2],t:x[0],cls:RK[j%5]})}):[];
 return vidPage({back:bk,title:it[0],meta:(it[1]?it[1]+' min \u00b7 ':'')+esc(it[2]),
  btn:'<button class="btn ghost" data-a="l-done">'+(d?tick+' Watched':'Mark as watched')+'</button>',
  player:playerHtml(),under:S.lib==='boot'?'':'<p class="vnote">This video is for learning from. It does not earn PD hours or a certificate.</p>',
  talk:commentsHtml(S.lcm[key]||[])+commentForm('lib',key,'Ask a question or share what you tried'),
  below:transcriptHtml()+(S.lib==='boot'?bootBanner():''),more:moreRow('More lessons to watch',more)});
}
function vLibrary(){
 if(S.li!==null)return vLibVideo();
 if(S.lib!=='ex'&&S.lib!=='boot')S.lib='ex';if(S.lib==='boot'&&!S.bootOn)S.lib='ex';
 var tabs=S.bootOn?'<div class="fseg" role="group" aria-label="'+esc(WD('page.library.t','Teaching in Action'))+' sections">'+['ex','boot'].map(function(k){return '<button data-a="l-tab" data-i="'+k+'" aria-pressed="'+(S.lib===k)+'">'+esc(LIB[k].t)+'</button>'}).join('')+'</div>':'';
 var L=libList(),have={};if(S.lib==='ex')L.forEach(function(it){if(it[5])have[it[5]]=(have[it[5]]||0)+1});if(S.exf&&!have[S.exf])S.exf='';
 var ord=libOrder().filter(function(i){return S.lib!=='ex'||!S.exf||L[i][5]===S.exf});
 return tabs+(S.lib==='boot'&&LIB.boot.d?'<p class="muted pintro">'+esc(LIB.boot.d)+'</p>':'')+(S.lib==='ex'?chipsHtml(have,L.length,'exf',S.exf,'Filter lessons by type'):'')
  +'<div class="vgrid g4">'+ord.map(function(i,n){var it=L[i],d=S.ldone[LKEY(S.lib,i)];
    return vcard({a:'l-open',attrs:' data-i="'+i+'"',thumb:it[3]||S.lib+':'+i,dur:it[1],meta:it[2],t:it[0],cls:RK[n%5],st:d?tick+' Watched':''})}).join('')+'</div>'+(ord.length?'':'<p class="muted">Nothing here yet.</p>');
}

var EP=[
 {t:'Episode 1',tr:['Read the Text Twice','Think-Aloud Modeling']},{t:'Episode 2',tr:['Sort and Build Words','Partner Repeated Reading']},
 {t:'Episode 3',tr:['Retrieval Brain Dump','Mini Whiteboard Check']},{t:'Episode 4',tr:['Comparison Grid','Partner Turns']},
 {t:'Episode 5',tr:['Part Experts','Sentence Strip Rebuild']},{t:'Episode 6',tr:['The Bridge','Annotate the Assessment']}
];
function stIdx(n){for(var i=0;i<ST.length;i++)if(ST[i].n===n||ST[i].id===n)return i;return 0}
var WELC=[
 [1,'Welcome, {name}! Start here','I’m so glad you’re here, {name}. Take a look around Learn, Plan and Account first, then say hello in Ask Toluca so I know you made it in. That’s all you need to do today.'],
 [3,'Your Thinking Workbook is ready','Grab The Thinking Workbook when you have a minute. It’s the same one for every workshop, so you only download it once, and you’ll use it to plan with your own grade in mind.'],
 [5,'Pick your first workshop','Not sure where to start? Choose the workshop that matches what you’re planning this week and watch it whenever it fits your day. Everything is on demand, so there’s no schedule to keep up with.'],
 [8,'Try one strategy with your own questions','Open Strategies, pick one and type in your own questions or text. It walks you through getting ready and running it, step by step.'],
 [12,'Plan with a teaching buddy','If you teach with a team, you can set up a private space and plan together. Only the members you add can see it.'],
 [14,'How’s it going so far?','You’re two weeks in, {name}! Just reply and tell me what’s been most useful and what’s still confusing. I read every reply.']
];
function paceSum(){
 var p=S.pace,avail=p.mins*p.days,need=0;
 p.rows.forEach(function(r){need+=(+r.a||0)+(p.combo?(+r.b||0):0)});
 var over=need-avail,pct=Math.min(100,Math.round(need/Math.max(1,avail)*100)),cut=[],got=0;
 if(over>0){var order=p.rows.map(function(r,i){return {r:r,i:i,m:(+r.a||0)+(p.combo?(+r.b||0):0)}}).filter(function(x){return x.r.p!=='must'}).sort(function(a,b){var w={could:0,should:1};return w[a.r.p]-w[b.r.p]||b.m-a.m});
  for(var k=0;k<order.length&&got<over;k++){cut.push(order[k]);got+=order[k].m}}
 return '<div class="grid"><div class="card k3"><div class="eyebrow">Minutes you have</div><h1>'+avail+'</h1></div><div class="card k2"><div class="eyebrow">Minutes you planned</div><h1>'+need+'</h1></div><div class="card '+(over>0?'k1':'k5')+'"><div class="eyebrow">'+(over>0?'Over by':'Spare')+'</div><h1>'+Math.abs(over)+'</h1></div></div>'
  +'<div class="bar" style="width:100%" role="img" aria-label="'+pct+' percent of your time planned"><i class="'+(over>0?'k1':'k5')+'" style="width:'+pct+'%"></i></div>'
  +(over>0?'<div class="card k4"><div class="eyebrow">Where to trim first</div><p>'+(cut.length?'Start with '+cut.map(function(x){return '<b>'+esc(x.r.n||'an unnamed skill')+'</b> ('+x.m+' min)'}).join(', then ')+(got>=over?'. That brings you back within your time.':'. Even with those, you will need to look at your must-do items.'):'Everything left is marked must do, so look at your minutes per day.')+'</p></div>':'<div class="card k5"><p>Your week fits. Use the spare minutes for review or an extra small group.</p></div>');
}
function vPacing(){
 var p=S.pace;
 var rows=p.rows.map(function(r,i){return '<div class="card plain" style="padding:12px 14px"><div class="row" style="flex-wrap:wrap;gap:8px"><label class="f" style="flex:2;min-width:160px">Skill or lesson<input type="text" data-pace="'+i+':n" value="'+esc(r.n)+'"></label>'
   +'<label class="f" style="flex:1;min-width:90px">'+(p.combo?'Grade A min':'Minutes')+'<input type="text" inputmode="numeric" data-pace="'+i+':a" value="'+r.a+'"></label>'
   +(p.combo?'<label class="f" style="flex:1;min-width:90px">Grade B min<input type="text" inputmode="numeric" data-pace="'+i+':b" value="'+r.b+'"></label>':'')
   +'<label class="f" style="flex:1;min-width:120px">Priority<select data-pace="'+i+':p"><option value="must"'+(r.p==='must'?' selected':'')+'>Must do</option><option value="should"'+(r.p==='should'?' selected':'')+'>Should do</option><option value="could"'+(r.p==='could'?' selected':'')+'>Could do</option></select></label>'
   +'<button class="btn ghost sm" data-a="pace-del" data-i="'+i+'" aria-label="Remove '+esc(r.n)+'">Remove</button></div></div>'}).join('');
 return hero('pacing','Pacing planner','Fit a week of lessons into the minutes you really have.')
  +'<section class="panel hi k3"><div class="row"><label class="f" style="min-width:140px">Minutes per day<input type="text" inputmode="numeric" data-pace="mins" value="'+p.mins+'"></label><label class="f" style="min-width:140px">Days this week<input type="text" inputmode="numeric" data-pace="days" value="'+p.days+'"></label>'
  +'<label class="pic" style="align-self:flex-end;min-height:46px"><input type="checkbox" id="pace-combo"'+(p.combo?' checked':'')+'><span>Combo class (two grades)</span></label></div><div id="pace-sum" class="stack" style="gap:14px">'+paceSum()+'</div></section>'
  +'<section class="panel k2"><h2>Your skills this week</h2><p class="muted" style="font-size:15px">The rows below start as an example. Add, reword or remove anything, so it matches the curriculum you really teach.</p>'+((MM.links||{}).pacing?'<p class="muted" style="font-size:15px">Planning a whole unit instead of one week? <a href="'+esc(MM.links.pacing)+'" target="_blank" rel="noopener">Open the full Pacing Planner</a>, which can load every lesson in a unit for you.</p>':'')+'<div class="list">'+rows+'</div><div><button class="btn" data-a="pace-add">Add a skill</button></div></section>';
}
function vStudy(){
 if(S.ep!==null){var e=EP[S.ep];
  return '<div class="vp"><div><button class="back" data-a="e-back">All episodes</button></div><div><div class="eyebrow">Sold a Story book study</div><h1>'+esc(e.t)+'</h1></div>'
   +'<div class="grid"><section class="panel k4"><h3>Key points</h3><p class="muted">Your key points for this episode go here, in a short list members can read before they listen.</p></section><section class="panel k0"><h3>Your connection</h3><p class="muted">Your own note on how this connects to planning with a curriculum goes here.</p></section></div>'
   +'<section class="panel hi k3"><h2>Strategies to try</h2><p class="muted" style="font-size:15px">Open one to plan it with your own content.</p><div class="row">'+e.tr.map(function(n){return '<button class="btn" data-a="srch" data-k="s" data-i="'+stIdx(n)+'">'+esc(n)+'</button>'}).join('')+'</div></section>'
   +'<section class="panel k1"><h2>Talk about it</h2>'+commentsHtml(S.ecm[S.ep]||[])+commentForm('ep',S.ep,'What stood out, and what will you try?')+'</section>'
   +'<p class="muted" style="font-size:14px">The titles and notes here are placeholders. Sold a Story is a podcast from APM Reports, and this study is independent of it.</p></div>';
 }
 return '<div class="ws-head"><h1>Book study</h1><p class="muted">Listen to each episode, read the key points and try a strategy from it with your own class.</p></div>'
  +'<div class="wcs">'+EP.map(function(e,i){
    return '<button class="wc '+RK[i%5]+'" data-a="e-open" data-i="'+i+'"><span class="wthumb"><span class="wplay">'+ic('book',26)+'</span></span><span class="wbody"><span class="wmeta">Sold a Story</span><span class="wt">'+esc(e.t)+'</span><span class="wd">Try: '+e.tr.map(esc).join(' and ')+'</span><span class="wfoot"><span class="wst">'+e.tr.length+' strateg'+(e.tr.length===1?'y':'ies')+' to try</span></span></span></button>'}).join('')+'</div>'
  +'<p class="muted" style="font-size:14px">Sold a Story is a podcast from APM Reports. This study is independent and is not affiliated with or endorsed by APM Reports.</p>';
}
var COLLS=[];
function vColl(){
 var c=COLLS[+S.view.slice(4)];if(!c)return vLobby();
 if(S.ep!==null&&c.items[S.ep]){var e=c.items[S.ep],ru=realUrl(),key=c.id+':'+e.id;
  var strs=(e.tr||[]).filter(function(n){return ST.some(function(s){return s.n===n})});
  var tryOn=!!c.front&&!c.inlib;
  var ts_=(S.fromTS||c.inlib)&&tsColl()>-1,sibs=after(c.items.length,+S.ep).map(function(j){var x=c.items[j];return vcard({a:'e-open',attrs:' data-i="'+j+'"',thumb:'cl:'+c.id+':'+x.id,t:x.t,cls:RK[j%5]})});
  return vidPage({back:ts_?['ts-back','Back to '+esc(COLLS[tsColl()].name)]:['e-back','Back to '+esc(c.name)],title:e.t,meta:esc(c.eyebrow||c.name),sub:e.sub,
   player:ru?iframeHtml(ru):'',
   side:keyCard(e.pts)+(!tryOn&&e.note?'<section class="kcard"><h2>Your connection</h2><p>'+esc(e.note)+'</p></section>':'')+(e.url?'<section class="pcard2 mint"><h2>Take it with you</h2><a class="plink" href="'+esc(e.url)+'" target="_blank" rel="noopener"><span>'+esc(e.link||'Open')+'</span><i aria-hidden="true">\u2192</i></a></section>':'')+(tryOn?'':planCard(strs)),
   talk:commentsHtml(S.ecm[key]||[])+commentForm('coll',key,'What stood out, and what will you try?'),
   below:(tryOn?tryBox({id:'x:'+key,name:e.t,wn:vDone('cl:'+key)?1:0,wt:1,vk:'cl:'+key,text:e.note,plans:strs,title:'Try it with your own unit'}):'')+(c.note?'<p class="vnote">'+esc(c.note)+'</p>':''),
   more:moreRow('More to watch',ts_||+S.view.slice(4)===tsColl()?tsMore('cl:'+key):sibs)});
 }
 if(+S.view.slice(4)===tsColl())return vTS(c);
 return (c.intro?'<p class="muted pintro">'+esc(c.intro)+'</p>':'')
  +(c.items.length?'<div class="wcs">'+c.items.map(function(e,i){var hv=MM.videos&&MM.videos['cl:'+c.id+':'+e.id];
    var ky=c.id+':'+e.id,w1=vDone('cl:'+ky),p1=!!S.ps['pl:x:'+ky],t1=pTried('x:'+ky),pr=(c.front&&!c.inlib)?'<span class="tprog">'+segs((w1?1:0)+(p1||t1?1:0)+(t1?1:0),3,t1?'Tried '+tick:w1?(p1?'Tell us how it went':'Planning it'):'Try it in 3 steps',t1)+'</span>':'';
    return '<button class="wc '+RK[i%5]+'" data-a="e-open" data-i="'+i+'"><span class="wthumb">'+thumbImg('cl:'+c.id+':'+e.id)+'<span class="wplay">'+ic(hv?'play':'book',26)+'</span></span><span class="wbody"><span class="wmeta">'+esc(c.eyebrow||c.name)+'</span><span class="wt">'+esc(e.t)+'</span>'+(e.sub?'<span class="wd">'+esc(e.sub)+'</span>':'')+pr+'</span></button>'}).join('')+'</div>':'<section class="panel"><p class="muted">Nothing here yet. Check back soon.</p></section>')
  +(c.note?'<p class="muted" style="font-size:14px">'+esc(c.note)+'</p>':'');
}
var BADGES=((MM.content||{}).badges||[]).map(function(b,i){return {id:b.id,n:b.n,how:b.how,k:{path:'k5',course:'k0',deep:'k1',plan:'k1',team:'k4','try':'k3',start:'k2'}[b.id]||'k1'}});
var SB={'Jade T.':['start','plan','try'],'Priya S.':['start','plan','deep','team'],'Dana R.':['start'],'Marcus L.':['start','plan'],'Elena V.':[],'Hannah K.':['start','plan','deep','course'],'Tom B.':['start'],'Sofia M.':['start','plan','try']};
function myBadges(){
 var e=earned(),a=[];
 if(S.checks.every(Boolean))a.push('start');
 if(e.n>=1)a.push('plan');if(e.n>=3)a.push('deep');
 if(LES.filter(req).every(function(l){return S.cdone[l.k]}))a.push('course');
 if(S.saved.length)a.push('try');
 if(PATHS.some(function(p){return pathDone(p)}))a.push('path');
 if(S.teams.some(function(t){return t.posts.some(function(p){return p.by===S.user})}))a.push('team');
 return a;
}
function bdg(name){
 var ids=name===S.user?(S.showB?myBadges():[]):(SB[name]||[]);
 for(var i=0;i<BADGES.length;i++)if(ids.indexOf(BADGES[i].id)>-1)return '<span class="bd '+BADGES[i].k+'" title="'+esc(BADGES[i].how)+'">'+esc(BADGES[i].n)+'</span>';
 return '';
}
/* This month's store credit, with the member's own code. Without a code it explains when one arrives. */
function creditCard(){
 var c=MM.credit,shop='<a class="btn ghost" href="https://markersandminions.com/shop/" target="_blank" rel="noopener">Shop resources</a>';
 if(!c)return '<section class="card cred"><h2>'+esc(WD('account.credit.t','Store credit'))+'</h2><p>'+esc(WD('account.credit.d','Your code arrives by email on your join day each month, works on one order and stays good until your next one arrives. If it has not come, ask Toluca and we will send it.'))+'</p><div>'+shop+'</div></section>';
 var p=c.expires.split('-'),d=new Date(+p[0],p[1]-1,+p[2]).toLocaleDateString('en-US',{month:'long',day:'numeric'});
 if(c.used)return '<section class="card cred"><h2>Your $'+esc(c.amount)+' store credit</h2><p>'+(c.applied?'This month\u2019s credit is set to come off your next subscription renewal.':'You\u2019ve used this month\u2019s credit.')+' Your next code will be here on '+d+'.</p><div>'+shop+'</div></section>';
 return '<section class="card cred"><h2>Your $'+esc(c.amount)+' store credit</h2><p>Enter this code at checkout before '+d+'. It works on one shop order, but not on your Thinking Space membership.</p><div class="row"><code class="ccode">'+esc(c.code)+'</code><button class="btn" data-a="copy-credit">Copy code</button>'+shop+'</div></section>';
}
function vAccount(){
 var an=S.plan==='annual';
 return hero('account','My account','Your membership, your monthly credit and your billing.')
  +'<div class="grid"><section class="card k5"><div class="eyebrow">Membership</div><h2>'+(an?'Annual member':'Monthly member')+'</h2><p>'+(an?'Your annual plan runs through the end of your year.':'Your monthly plan renews each month and you can cancel any time.')+((MM.links||{}).billing?' You can update your card, switch plans or cancel any time.':' Questions about billing? Ask Toluca.')+'</p><div class="row">'+((MM.links||{}).billing?'<a class="btn" href="'+esc(MM.links.billing)+'">Manage my membership</a>':'')+'<button class="btn ghost" data-a="go" data-v="ask">Ask about billing</button></div></section>'
  +creditCard()+'</div>'
  +'<section class="panel k2"><h3>Team search</h3><p class="muted" style="font-size:15px">Teachers can add you to a team only if you appear here. Your name is shown to other members when this is on.</p><div class="chips"><button class="chip" aria-pressed="'+!!S.vis+'" data-a="vis">'+(S.vis?'Visible in team search':'Hidden from team search')+'</button></div></section>'
  +'<section class="panel k2"><h3>Your badges</h3><p class="muted" style="font-size:15px">Badges show next to your name in comments and team spaces. Only your highest badge shows.</p><div class="chips"><button class="chip" aria-pressed="'+S.showB+'" data-a="showb">Show my badge next to my name</button><button class="chip" aria-pressed="'+S.shareP+'" data-a="sharep">Share my progress with my team leader</button></div><div class="grid">'+BADGES.map(function(b){var on=myBadges().indexOf(b.id)>-1;return '<div class="card '+b.k+'" style="opacity:'+(on?1:.55)+'"><span class="cico">'+ic(on?'badge':'lock')+'</span><b>'+esc(b.n)+'</b><span style="font-size:15px">'+(on?'Earned':esc(b.how))+'</span></div>'}).join('')+'</div></section>'
  +'<div><button class="btn ghost" data-a="signout">Sign out</button></div>';
}
function vWelcome(){
 return hero('welcome','Welcome messages','What a new member receives in their first two weeks, shown with a sample first name.')
  +'<p class="muted" style="font-size:15px">These are the messages in your Welcome journey. Each one goes out on its day after a member joins, under the bell and or by email. Edit, add or remove them in your WordPress dashboard under Thinking Space, Welcome journey.</p>'
  +'<div class="list">'+WELC.map(function(w,i){var nm=first(S.user);return '<section class="panel '+RK[i%5]+'"><div class="row"><span class="day">DAY '+w[0]+'</span><span class="muted" style="font-size:14px">'+(w[3]||'')+'</span></div><h3>'+esc(w[1].replace(/\{name\}/g,nm))+'</h3><p>'+esc(w[2].replace(/\{name\}/g,nm))+'</p></section>'}).join('')+'</div>';
}
function srcIndex(){
 var a=[];
 ST.forEach(function(s,i){if(s.hide)return;a.push({t:s.n,sub:'Strategy',k:'s',i:i,x:s.n+' '+s.line+' '+s.best})});
 S.shops.forEach(function(w,i){if(w.hid||w.nov)return;a.push({t:w.t,sub:'Workshop',k:'w',i:i,x:w.t+' '+w.d});w.hand.forEach(function(h){a.push({t:h[0],sub:'Handout in '+w.t,k:'w',i:i,x:h[0]+' '+w.t})})});
 LES.forEach(function(l){a.push({t:l.t,sub:'Course lesson',k:'c',i:l.id,x:l.t+' '+COURSE.mods[l.mi].t})});
 Object.keys(LIB).forEach(function(k){if(k==='boot'&&!S.bootOn)return;LIB[k].items.forEach(function(it,i){if(k==='aq'&&!(S.adm||(MM.videos&&MM.videos[it[3]])))return;a.push({t:it[0],sub:LIB[k].t,k:'l',i:k+':'+i,x:it[0]})})});
 COLLS.forEach(function(c,ci){c.items.forEach(function(e,i){a.push({t:e.t,sub:c.name,k:'x',i:ci+':'+i,x:e.t+' '+(e.sub||'')+' '+e.pts.join(' ')+' '+(e.note||'')})})});
 PATHS.forEach(function(p,pi){a.push({t:p.n,sub:'Path',k:'p',i:pi,x:p.n+' '+(p.d||'')+' '+(p.eb||'')+' '+p.s.map(function(x){return x.t}).join(' ')})});
 return a;
}
function srchHtml(q){
 q=(q||'').trim().toLowerCase();if(q.length<2)return '';
 var r=srcIndex().filter(function(x){return x.x.toLowerCase().indexOf(q)>-1}).slice(0,8);
 return '<div class="panel k3" style="margin-bottom:10px;padding:12px">'+(r.length?r.map(function(x){return '<button class="lrow" data-a="srch" data-k="'+x.k+'" data-i="'+esc(x.i)+'"><span style="flex:1;min-width:0"><b>'+esc(x.t)+'</b><br><span class="muted" style="font-size:14px">'+esc(x.sub)+'</span></span></button>'}).join(''):'<p class="muted">Nothing found for that. Try a shorter word.</p>')+'</div>';
}
function pathDone(p){return p.s.length>0&&p.s.every(function(x){return vDone(x.key)})}
function vPaths(){
 if(S.pc!==null){var p=PATHS[S.pc],hh=pHours(p);
  return '<div><button class="btn ghost sm" data-a="pc-back">Back to the path</button></div>'
   +'<div class="cert k5"><div class="logo" style="align-items:center"><b>MARKERS</b><small>AND MINIONS</small></div><div class="eyebrow">The Thinking Space</div><h2>Path Certificate</h2><p>This certifies that</p><h1 style="font-size:36px">'+esc(S.full||S.user)+'</h1><p>has completed the path</p><h3>'+esc(p.n)+'</h3><p class="muted" style="font-size:14px">'+p.s.map(function(x){return esc(stT(x))}).join('; ')+'</p><p><b>'+hh+' PD hours</b></p><p class="muted">Toluca Rivers, The Thinking Space · '+new Date().toLocaleDateString('en-US',{year:'numeric',month:'long',day:'numeric'})+'</p><p class="muted" style="font-size:13px">Workshop time only, not accredited credit.</p></div>'
   +'<div class="row"><button class="btn" data-a="dl-cert">Download PDF</button></div>';
 }
 if(S.pv!=null)return vPathPage();
 S.view='workshops';return vWorkshops();
}
/* ===== 0.21.0: short paths and Try it steps =====
   A path is a few videos Toluca picks from anywhere in The Thinking Space, ending in a Try it.
   Progress is kept by video, so a video watched in a path also counts where it lives, and the other way round. */
function vDone(k){return !!(k&&(S.ps['v:'+k]||S.ldone['k:'+k]))}
function pStepsDone(p){return p.s.filter(function(x){return vDone(x.key)}).length}
function pTried(id){return !!S.ps['t:'+id]}
function pMins(p){return p.s.reduce(function(a,x){return a+(+x.m||0)},0)}
function pMeta(p){var t=p.s.length;return (p.eb?p.eb+' · ':'')+t+' video'+(t===1?'':'s')+(p.nopd?'':' · '+pMins(p)+' min · '+pHours(p)+' PD hours')}
/* 0.21.4: each Thinking Framework step keeps the color it has on the Home roadmap (Understand teal, Diagnose yellow, Curate aqua, Design pink, Reflect peach) */
function fwK(name){var L=['understand','diagnose','curate','design','refine'],n=String(name||'').toLowerCase().split('·')[0].trim();if(n==='reflect')n='refine';var i=L.indexOf(n);if(i<0){for(var q=0;q<5;q++){if(String(WD('fw.'+q,'')).toLowerCase()===n){i=q;break}}}return i<0?'k5':RK[i]}
function tsColl(){for(var i=0;i<COLLS.length;i++)if(COLLS[i].id==='teaching-strategies')return i;for(var j=0;j<COLLS.length;j++)if(COLLS[j].front&&!COLLS[j].inlib)return j;return -1}
function segs(n,t,lab,on){var h='<span class="tsegs" aria-hidden="true">';for(var i=0;i<t;i++)h+='<i class="'+(i<n?'on':'')+'"></i>';return h+'</span><span class="tlab'+(on?' on':'')+'">'+lab+'</span>'}
function pathCards(where){
 var L=PATHS.map(function(p,i){return {p:p,i:i}}).filter(function(x){return (x.p.where||'workshops')===where});
 if(!L.length)return '';
 return '<div class="tcards">'+L.map(function(x){var p=x.p,n=pStepsDone(p),t=p.s.length,tr=pTried('p:'+p.id);
  var lab=tr?'Tried '+tick:n===t?'Try it is next':n?n+' of '+t+' watched':t+' video'+(t===1?'':'s')+', then Try it';
  return '<button class="tcard '+fwK(p.eb)+(where==='strategies'?' wide':'')+'" data-a="path-open" data-i="'+x.i+'"><span class="eyebrow">'+esc(where==='strategies'?'Short path · '+t+' videos':pMeta(p))+'</span><span class="tct">'+esc(p.n)+'</span>'
   +(where==='strategies'&&p.d?'<span class="tcd">'+esc(p.d)+'</span>':'<span class="tcl">'+p.s.map(function(y){return esc(stT(y))}).join(' · ')+'</span>')
   +(p.tr?'<span class="tctry"><b>Try it:</b> '+esc(p.tr)+'</span>':'')
   +'<span class="tprog">'+segs(tr?t+1:n,t+1,lab,tr)+'</span></button>'}).join('')+'</div>';
}
function pathsList(top){
 var c=pathCards('workshops');var s=tsColl()<0?pathCards('strategies'):'';
 if(!c&&!s)return '';
 return '<section class="pths'+(top?' top':'')+'"><div class="ws-head">'+(top?'<div class="eyebrow">Short on time? Start with a path</div>':'')+'<h2>'+esc(WD('page.paths.t','Planning Strategies'))+'</h2><p class="muted">'+esc(WD('page.paths.d','Short clips from Toluca, grouped by the question you are stuck on. Each path ends with one thing to try with your own unit.'))+'</p></div>'+c+s+'</section>';
}
function tryBox(o){
 var w=o.wn>=o.wt,pl=!!S.ps['pl:'+o.id],tr=pTried(o.id),btns='';
 (o.plans||[]).forEach(function(n){if(n==='pacing')btns+='<button class="btn" data-a="try-plan" data-id="'+esc(o.id)+'" data-go="pacing">Open the Pacing Planner</button>';else if(ST.some(function(s){return s.n===n}))btns+='<button class="btn" data-a="try-plan" data-id="'+esc(o.id)+'" data-s="'+stIdx(n)+'">Make my '+esc(n)+' plan</button>'});
 var c1='<div class="tstep'+(w?' done':'')+'"><div class="tsh"><span class="tn">'+(w?tick:'1')+'</span><b>'+(o.wt>1?'Watch the videos':'Watch the video')+'</b></div><p>'+(o.wt>1?o.wn+' of '+o.wt+' watched. Each one checks off when it ends.':(w?'Done.':'It checks off on its own when the video ends.'))+'</p>'+(!w&&o.vk?'<div><button class="btn ghost sm" data-a="mark-v" data-k="'+esc(o.vk)+'">Mark as watched</button></div>':'')+'</div>';
 var c2='<div class="tstep'+(pl||tr?' done':'')+(w&&!pl&&!tr?' cur':'')+'"><div class="tsh"><span class="tn">'+(pl||tr?tick:'2')+'</span><b>'+(btns?'Plan it with your own unit':(o.doLab||'Do it with your own unit'))+'</b></div><p>'+((o.plans||[]).indexOf('pacing')>-1?'Opens the Pacing Planner in a new tab, where you add your own minutes and lessons.':btns?'Opens in Plan, where you add your own content and get a printable plan you can save.':'Use the unit or prompt you are teaching right now. There is nothing to download.')+'</p>'+(btns?'<div class="row">'+btns+'</div>':'')+'</div>';
 var c3='<div class="tstep'+(tr?' done':'')+'"><div class="tsh"><span class="tn">'+(tr?tick:'3')+'</span><b>Tell us how it went</b></div><p>'+(tr?'Thank you for sharing. This one is marked as tried.':'After you teach it, two quick questions mark it as tried.')+'</p></div>';
 var d=S.tyd[o.id]||{},oc=[['worked','It worked well'],['partly','It went partly well'],['didnt','I did not get to it']];
 var form=tr?'':'<form id="f-try" class="panel plain tform" data-id="'+esc(o.id)+'" data-n="'+esc(o.name)+'"><h3>Tell us how it went</h3>'
  +'<div><span class="label">How did it go?</span><div class="chips">'+oc.map(function(x){return '<button type="button" class="chip" aria-pressed="'+(d.o===x[0])+'" data-a="ty-o" data-id="'+esc(o.id)+'" data-v="'+x[0]+'">'+x[1]+'</button>'}).join('')+'</div></div>'
  +'<label class="f">'+esc(o.q1||'What did you try with your class?')+'<input type="text" name="q1" value="'+esc(d.q1||'')+'"></label>'
  +'<label class="f">What would you change next time? (optional)<textarea name="q2" rows="2">'+esc(d.q2||'')+'</textarea></label>'
  +'<label class="ckl"><input type="checkbox" name="sh"'+(d.sh===false?'':' checked')+'> Also share this in Talk about it</label>'
  +(d.err?'<p class="err">'+esc(d.err)+'</p>':'')+'<div><button class="btn" type="submit">Mark as tried</button></div></form>';
 return '<section class="tbox" aria-labelledby="tb-h"><div><h2 id="tb-h">'+esc(o.title||'Try it with your own unit')+'</h2>'+(o.text?'<p class="lede" style="white-space:pre-line">'+esc(o.text)+'</p>':'')+'</div><div class="tsteps">'+c1+c2+c3+'</div>'+form+'</section>';
}
function tryStrip(o){var w=o.wn>=o.wt,pl=!!S.ps['pl:'+o.id],tr=pTried(o.id);
 var it=function(n,l,dn,cur){return '<span class="tsi'+(dn?' done':'')+(cur?' cur':'')+'"><span class="tn">'+(dn?tick:n)+'</span>'+l+'</span>'};
 return '<div class="tstrip"><span class="eyebrow">Try it in 3 steps</span>'+it(1,'Watch',w,!w)+'<i></i>'+it(2,'Plan it with your unit',pl||tr,w&&!pl&&!tr)+'<i></i>'+it(3,'Tell us how it went',tr,(pl||!o.hasPlan)&&w&&!tr)+'</div>'}
function vPathPage(){
 var p=PATHS[S.pv];if(!p){S.pv=null;S.view='workshops';return vWorkshops()}
 var si=S.pstep||0;if(si>=p.s.length)si=0;var x=p.s[si],n=pStepsDone(p),t=p.s.length,id='p:'+p.id,tc=tsColl();
 var back=(p.where==='strategies'&&tc>-1)?['coll'+tc,'Back to '+COLLS[tc].name]:['workshops','Back to Workshops'];
 HEAD={v:1};var ru=realUrl(),wd=vDone(x.key);
 var list='<nav class="pnav" aria-label="Videos in this path"><b>In this path · '+n+' of '+t+' watched</b>'+p.s.map(function(y,j){var d=vDone(y.key);return '<button class="pni'+(j===si?' on':'')+(d?' done':'')+'" data-a="path-step" data-i="'+j+'"'+(j===si?' aria-current="true"':'')+'><span class="tn">'+(d?tick:(j+1))+'</span><span>'+esc(stT(y))+'</span></button>'}).join('')+'<p class="muted" style="font-size:14px;margin:6px 4px 0">Each video also stays where it lives, so you can find it on its own too.</p></nav>';
 var cur='<div class="stack" style="gap:14px;flex:999 1 520px;min-width:0">'+(ru?iframeHtml(ru):'<section class="panel k3"><p>This video is not added yet.</p></section>')
  +'<div class="row" style="justify-content:space-between;align-items:center"><div><div class="eyebrow">Video '+(si+1)+' of '+t+(p.nopd?'':' · '+x.m+' min')+'</div><h2 style="margin:4px 0 0">'+esc(stT(x))+'</h2></div><button class="btn'+(wd?' ghost':'')+'" data-a="path-watched">'+(wd?tick+' Watched':'Mark as watched')+'</button></div></div>';
 return '<div><button class="back" data-a="go" data-v="'+back[0]+'">'+esc(back[1])+'</button></div>'
  +'<div class="ws-head '+fwK(p.eb)+'"><div class="eyebrow fwpill">'+esc(pMeta(p))+'</div><h1>'+esc(p.n)+'</h1>'+(p.d?'<p class="muted">'+esc(p.d)+'</p>':'')+'</div>'
  +'<div class="pgrid'+tallCls()+'">'+cur+list+'</div>'
  +tryBox({id:id,name:p.n,wn:n,wt:t,text:p.tr,plans:p.plan?[p.plan]:[],doLab:p.where==='strategies'?'Do it with your class':'',title:p.where==='strategies'?'Try it with your own class':'Try it with your own unit'})
  +(n===t&&!p.nopd?'<section class="panel k5" style="flex-direction:row;flex-wrap:wrap;align-items:center;justify-content:space-between"><div><h3>Path finished</h3><p class="muted">Your '+pHours(p)+' PD hours are ready.</p></div><button class="btn" data-a="pc-open" data-i="'+S.pv+'">View path certificate</button></section>':'')
  +'<section class="panel k1"><h2>Talk about it</h2>'+commentsHtml(S.pcm[p.id]||[])+commentForm('path',p.id,'What did you try, and how did it go?')+'</section>';
}
function resumeT(){
 var c=tsColl();if(c>-1){var C=COLLS[c];for(var i=0;i<C.items.length;i++){var e=C.items[i],k=C.id+':'+e.id;if(vDone('cl:'+k)&&!pTried('x:'+k))return {lab:e.t+' · step '+(S.ps['pl:x:'+k]?3:2)+' of 3',a:'srch',k:'x',i:c+':'+i}}}
 for(var j=0;j<PATHS.length;j++){var p=PATHS[j],n=pStepsDone(p);if(n&&!pTried('p:'+p.id))return {lab:p.n+' · '+n+' of '+p.s.length+' watched',a:'path-open',i:j}}
 return null;
}
/* 0.28.4: a workshop is either a full unit planning workshop (workbook and the five framework steps under the video)
   or a planning video (one part of planning, so neither shows). The short "sw" ones are planning videos unless the
   Kind menu under Workshops in the dashboard says otherwise. */
function isPlanVid(w){return w.kind?w.kind==='plan':!/^(ws|xw):/.test(w.key||'')}
function wsTry(w,i){
 if(isPlanVid(w))return planVidBox(w,i);
 var fw=['Understand','Diagnose','Curate','Design','Refine'],dn=fw.filter(function(f,j){return S.ps['w:'+w.key+':'+j]}).length,wb=!!S.ps['wb:'+w.key],w_=S.watched[i],r_=S.reflected[i],n=0;
 var num=function(d){n++;return '<span class="tn">'+(d?tick:n)+'</span>'};
 var r1='<div class="wrow'+(wb?' done':'')+'">'+num(wb)+'<div class="wrb"><b>Download The Thinking Workbook</b><span class="muted">One page per step, so you always know which page goes with the part of the video you are on.</span></div><button class="btn ghost sm" data-a="dl-workbook" data-k="'+esc(w.key)+'">'+ic('dl',16)+' '+(wb?'Download again':'Download')+'</button></div>';
 var r2=w.hand.length?'<div class="wrow">'+num(false)+'<div class="wrb"><b>Additional handouts</b><span class="muted">Extra printables for the strategies in this workshop.</span></div><div class="hrow">'+w.hand.map(function(h){return '<button class="btn ghost sm" data-a="dl-hand" data-u="'+esc(h[2]||'')+'">'+ic('dl',16)+' '+esc(h[0])+'</button>'}).join('')+'</div></div>':'';
 var r3='<div class="wrow cur'+(dn===5?' done':'')+'">'+num(dn===5)+'<div class="wrb"><b>Plan along with each step</b><span class="muted">Tick each step when you finish that page of your workbook.</span></div><span class="tlab on">'+dn+' of 5</span>'
  +'<div class="w5">'+fw.map(function(f,j){var on=!!S.ps['w:'+w.key+':'+j];return '<button class="check w5c '+RK[j]+'" role="checkbox" aria-checked="'+on+'" data-a="w5" data-k="'+esc(w.key)+'" data-i="'+j+'"><span class="dot">'+(on?tick:'')+'</span>'+esc(WD('fw.'+j,f))+'</button>'}).join('')+'</div></div>';
 var r4='<div class="wrow'+(r_?' done':'')+'">'+num(r_)+'<div class="wrb"><b>Fill in your Planning Reflection</b><span class="muted">'+(r_?'Done. Your '+w.h+' PD hours are ready.':w_?'It takes about three minutes and finishes your '+w.h+' PD hours.':'Opens when you finish watching the video, and it finishes your '+w.h+' PD hours.')+'</span></div>'
  +(r_?'<button class="btn" data-a="view-cert" data-i="'+i+'">View my certificate</button>':w_?'<button class="btn" data-a="reflect" data-i="'+i+'">Open the reflection</button>':'<button class="btn" disabled>'+ic('lock',18)+' Locked</button>')+'</div>';
 return '<section class="tbox"><div><h2>Plan your unit alongside this one</h2><p class="lede">Pause the video at each step and fill in that page of The Thinking Workbook with your own unit, then finish with the Planning Reflection to get your certificate.</p></div><div class="stack" style="gap:12px">'+r1+r2+r3+r4+'</div></section>';
}
/* Under a planning video: its handouts, if it has any, and the reflection for the PD hours */
function planVidBox(w,i){
 var w_=S.watched[i],r_=S.reflected[i];
 var h=w.hand.length?'<div class="wrow"><div class="wrb"><b>Handouts for this video</b></div><div class="hrow">'+w.hand.map(function(h){return '<button class="btn ghost sm" data-a="dl-hand" data-u="'+esc(h[2]||'')+'">'+ic('dl',16)+' '+esc(h[0])+'</button>'}).join('')+'</div></div>':'';
 var r='<div class="wrow'+(r_?' done':'')+'"><div class="wrb"><b>Want the PD hours?</b><span class="muted">'+(r_?'Done. Your '+w.h+' PD hours are ready.':w_?'Fill in a short Planning Reflection. It takes about three minutes.':'A short Planning Reflection opens when you finish watching.')+'</span></div>'
  +(r_?'<button class="btn" data-a="view-cert" data-i="'+i+'">View my certificate</button>':w_?'<button class="btn" data-a="reflect" data-i="'+i+'">Open the reflection</button>':'<button class="btn" disabled>'+ic('lock',18)+' Locked</button>')+'</div>';
 return '<section class="tbox pvbox"><div class="stack" style="gap:12px">'+h+r+'</div></section>';
}
function vTried(){
 var d=S.tf,mine=S.tried.filter(function(t){return t.me});
 var oc=[['worked','It worked well'],['partly','It went partly well'],['didnt','I did not get to it']];
 return hero('tried','I tried it','Tell us how a strategy went with your students. It takes a minute and helps you see what works.')
  +'<form id="f-tried" class="panel hi k3"><label class="f">Which strategy did you try?<select id="tf-s"><option value="">Choose one</option>'+ST.filter(function(x){return !x.hide}).map(function(x){return '<option'+(d.s===x.n?' selected':'')+'>'+esc(x.n)+'</option>'}).join('')+'</select></label>'
  +'<div><span class="label">How did it go?</span><div class="chips">'+oc.map(function(o){return '<button type="button" class="chip" aria-pressed="'+(d.o===o[0])+'" data-a="tf-o" data-i="'+o[0]+'">'+o[1]+'</button>'}).join('')+'</div></div>'
  +'<label class="f">What happened? What would you change? (optional)<textarea id="tf-x">'+esc(d.x||'')+'</textarea></label>'
  +(d.err?'<p class="err">'+esc(d.err)+'</p>':'')+'<div><button class="btn" type="submit">Send</button></div></form>'
  +(mine.length?'<section class="panel k0"><h3>Your follow-ups</h3><div class="list">'+mine.map(function(t){return '<div class="card plain" style="padding:12px 16px">'+tryHtml(t.s,[['How it went',triedOutcome(t.o)]].concat(tryLines(t.x)),esc)+'</div>'}).join('')+'</div></section>':'');
}
function triedHtml(){
 var T=S.tried,n=T.length,pc=function(o){return n?Math.round(T.filter(function(t){return t.o===o}).length/n*100):0};
 var cnt={};T.forEach(function(t){if(t.o==='worked')cnt[t.s]=(cnt[t.s]||0)+1});
 var top=Object.keys(cnt).map(function(k){return [k,cnt[k],cnt[k]]}).sort(function(a,b){return b[1]-a[1]}).slice(0,4);
 var q=T.filter(function(t){return t.x}).slice(-4);
 return '<section class="panel k3"><h2>After members try a strategy</h2><div class="grid"><div class="card k5"><div class="eyebrow">Worked well</div><h1>'+pc('worked')+'%</h1></div><div class="card k2"><div class="eyebrow">Went partly well</div><h1>'+pc('partly')+'%</h1></div><div class="card k1"><div class="eyebrow">Did not get to it</div><h1>'+pc('didnt')+'%</h1></div></div>'
  +'<div class="grid"><div><h3>Strategies that worked most</h3>'+bars(top,top.length?top[0][1]:1,'')+'</div><div><h3>What members said</h3><div class="list">'+q.map(function(t){return '<div class="card plain" style="padding:12px 16px">'+tryHtml(t.s+(t.me?' · you':''),tryLines(t.x),esc)+'</div>'}).join('')+'</div></div></div></section>';
}
function reportRows(){
 var t=S.teams[S.rtm],e=earned();
 return t.members.map(function(m){
  if(m===S.user)return {n:m,sh:S.shareP,w:e.n,h:e.h,t:S.saved.length+S.tried.filter(function(x){return x.me}).length,la:'Today'};
  var d=MP[m]||{w:0,h:0,t:0,la:'Today'};return {n:m,sh:NOSHARE.indexOf(m)<0,w:d.w,h:d.h,t:d.t,la:d.la};
 });
}
function reportText(){
 var t=S.teams[S.rtm],r=reportRows();
 return t.name+' team report\n\n'+r.map(function(x){return x.n+': '+(x.sh?x.w+' workshops, '+x.h+' PD hours, '+x.t+' strategies tried, last active '+x.la:'progress not shared')}).join('\n');
}
function vReport(){
 if(!S.teams.length)return hero('report','Team report','See how your team is using The Thinking Space.')+'<section class="panel k4"><p>Create a team first, then its report appears here.</p><div><button class="btn" data-a="go" data-v="teams">Go to teams</button></div></section>';
 var t=S.teams[S.rtm],r=reportRows(),sh=r.filter(function(x){return x.sh}),hrs=sh.reduce(function(a,x){return a+x.h},0),wk=sh.length?sh.reduce(function(a,x){return a+x.w},0)/sh.length:0;
 return hero('report','Team report','See how your team is using The Thinking Space, for your principal, your district or your own planning.')
  +'<div class="row"><label class="f" style="min-width:220px">Team<select id="rt-team">'+S.teams.map(function(x,i){return '<option value="'+i+'"'+(i===S.rtm?' selected':'')+'>'+esc(x.name)+'</option>'}).join('')+'</select></label></div>'
  +'<div class="grid"><div class="card k4"><div class="eyebrow">Members sharing progress</div><h1>'+sh.length+' of '+r.length+'</h1></div><div class="card k5"><div class="eyebrow">Total PD hours</div><h1>'+hrs+'</h1></div><div class="card k2"><div class="eyebrow">Workshops per member</div><h1>'+wk.toFixed(1)+'</h1></div></div>'
  +'<section class="panel k4"><h2>'+esc(t.name)+'</h2><div class="list">'+r.map(function(x){return '<div class="card plain" style="padding:12px 16px"><div class="row" style="justify-content:space-between"><div class="row">'+av(x.n,true)+'<b>'+esc(x.n)+bdg(x.n)+'</b></div>'+(x.sh?'<span class="muted" style="font-size:15px">'+x.w+' workshops · '+x.h+' hours · '+x.t+' strategies tried · '+esc(x.la)+'</span>':'<span class="badge">Progress not shared</span>')+'</div></div>'}).join('')+'</div>'
  +'<div class="row"><button class="btn" data-a="copy-report">Copy report</button><button class="btn ghost" data-a="dl-report">Download PDF</button></div></section>'
  +'<p class="muted" style="font-size:14px">Members choose whether to share. The report shows workshops, PD hours and strategies tried, never their comments or notes.</p>';
}
function vPd(){
 var e=earned();
 if(S.cert!==null){var w=S.shops[S.cert];
  return '<div><button class="btn ghost sm" data-a="back-pd">Back to my PD hours</button></div>'
   +'<div class="cert k5"><div class="logo" style="align-items:center"><b>MARKERS</b><small>AND MINIONS</small></div><div class="eyebrow">The Thinking Space</div><h2>Certificate of Completion</h2><p>This certifies that</p><h1 style="font-size:36px">'+esc(S.full||S.user)+'</h1><p>has completed the professional development workshop</p><h3>'+esc(w.t)+'</h3><p><b>'+w.h+' PD hours</b></p>'+(GOALS[S.cert]?'<p class="muted" style="font-size:14px">Learning goals: '+GOALS[S.cert].map(esc).join('; ')+'.</p>':'')+'<p class="muted">Toluca Rivers, The Thinking Space · '+new Date().toLocaleDateString('en-US',{year:'numeric',month:'long',day:'numeric'})+'</p><p class="muted" style="font-size:13px">Workshop time only, not accredited credit.</p></div>'
   +'<div class="row"><button class="btn" data-a="dl-cert">Download PDF</button></div>';
 }
 return hero('pd','PD certificate','Earn PD hours from the workshops you finish, with a certificate for each one.')
  +'<div class="grid"><div class="card k5"><div class="eyebrow">Hours earned</div><h1>'+(e.h+(courseDone()?cHours():0))+'</h1><p class="muted">from '+e.n+' workshop'+(e.n===1?'':'s')+(courseDone()?' and the course':'')+'</p></div><div class="card k3"><div class="eyebrow">How it works</div><p>Watch a workshop, fill in its Planning Reflection, and your certificate is ready to download.</p></div></div>'
  +'<div class="list">'+S.shops.map(function(w,i){if((w.nov||w.hid&&!S.bootOn))return '';var done=S.watched[i]&&S.reflected[i];
    return '<div class="panel '+w.k+'" style="flex-direction:row;flex-wrap:wrap;align-items:center;justify-content:space-between;padding:18px 22px"><div style="flex:1;min-width:220px"><b style="font-size:18px">'+esc(w.t)+'</b><div class="muted" style="font-size:15px">'+w.h+' PD hours · '+(w.hid?(S.watched[i]?'All 8 sessions watched':'Watch all 8 sessions in the Library'):(S.watched[i]?'Watched':'Not watched yet'))+' · '+(S.reflected[i]?'Reflection done':'Reflection not done')+'</div></div>'
     +(done?'<button class="btn" data-a="view-cert" data-i="'+i+'">View certificate</button>':'<button class="btn ghost" data-a="'+(S.watched[i]?'reflect':(w.hid?'go':'open-workshop'))+'" data-v="library" data-i="'+i+'">'+(S.watched[i]?'Do the reflection':(w.hid?'Go to the Library':'Go to workshop'))+'</button>')+'</div>'}).join('')+'</div>'
  +'<div class="panel k0" style="flex-direction:row;flex-wrap:wrap;align-items:center;justify-content:space-between;padding:18px 22px"><div style="flex:1;min-width:220px"><b style="font-size:18px">'+esc(COURSE.t)+'</b><div class="muted" style="font-size:15px">'+cHours()+' PD hours · '+LES.filter(req).filter(function(l){return S.cdone[l.k]}).length+' of '+LES.filter(req).length+' required lessons done</div></div>'+(courseDone()?'<button class="btn" data-a="cc-open" data-v="courses">View certificate</button>':'<button class="btn ghost" data-a="go" data-v="courses">Go to the course</button>')+'</div>';
}

/* ===== 0.22.0 redesign: Home welcome, creed, path rows, Teaching Strategies, Teaching in Action and Ask Toluca ===== */
var PLAY='<svg width="22" height="22" viewBox="0 0 24 24" aria-hidden="true"><path d="M8.5 5.5v13l10.5-6.5z" fill="currentColor"/></svg>';
function vcard(o){
 return '<button class="vc '+(o.cls||'')+'" data-a="'+o.a+'"'+(o.attrs||'')+'><span class="th">'+thumbImg(o.thumb)+'<span class="play">'+PLAY+'</span>'+(o.dur?'<span class="dur">'+o.dur+' min</span>':'')+(o.tag?'<span class="tag">'+esc(o.tag)+'</span>':'')+'</span><span class="vb">'+(o.meta?'<span class="m">'+esc(o.meta)+'</span>':'')+'<span class="vt">'+esc(o.t)+'</span>'+(o.st?'<span class="st">'+o.st+'</span>':'')+'</span></button>';
}
function arrows(id){return '<div class="arr"><button data-a="scr" data-i="'+id+'" data-v="-1" aria-label="Scroll back">&#8592;</button><button data-a="scr" data-i="'+id+'" data-v="1" aria-label="Scroll forward">&#8594;</button></div>'}
function pcard(x){var p=x.p,t=p.s.length,tr=pTried('p:'+p.id),n=pStepsDone(p),d='';
 for(var s=0;s<t;s++){var on=vDone(p.s[s].key);d+=(s?'<b></b>':'')+'<i class="'+(on?'on':'')+'" style="--d:'+s+'">'+(on?tick:(s+1))+'</i>'}
 d+='<b></b><i class="tr'+(tr?' on':'')+'" style="--d:'+t+'">Try it</i>';
 var lab=tr?'You tried it':n===t?'Try it is next':n?n+' of '+t+' watched':t+' short video'+(t===1?'':'s');
 var eb=String(p.eb||'').split('·')[0].trim();
 return '<button class="pc '+fwK(p.eb)+'" data-a="path-open" data-i="'+x.i+'">'+(eb?'<span class="pill">'+esc(eb)+'</span>':'')+'<span class="pct">'+esc(p.n)+'</span><span class="dots" aria-hidden="true">'+d+'</span>'+(p.tr?'<span class="try"><b>Try it:</b> '+esc(p.tr)+'</span>':'')+'<span class="plab">'+lab+'</span></button>'}
function pathRow(id,k,h,where){var L=PATHS.map(function(p,i){return {p:p,i:i}}).filter(function(x){return (x.p.where||'workshops')===where&&x.p.s.length});if(!L.length)return '';
 return '<section class="prow"><div class="rowh"><div><div class="k">'+esc(k)+'</div><h2>'+esc(h)+'</h2></div>'+(L.length>2?arrows(id):'')+'</div><div class="scroller" id="'+id+'">'+L.map(pcard).join('')+'</div></section>'}
function keyOpen(k){
 var m;
 for(var w=0;w<S.shops.length;w++)if(S.shops[w].key===k&&!S.shops[w].nov)return {kk:'w',ii:w,t:S.shops[w].t,m:S.shops[w].m};
 if((m=/^cl:([^:]+):(.+)$/.exec(k))){for(var c=0;c<COLLS.length;c++)if(COLLS[c].id===m[1])for(var e=0;e<COLLS[c].items.length;e++)if(String(COLLS[c].items[e].id)===m[2])return {kk:'x',ii:c+':'+e,t:COLLS[c].items[e].t};return null}
 if((m=/^(ex|qa|aq):/.exec(k))){var L=LIB[m[1]].items;for(var l=0;l<L.length;l++)if(L[l][3]===k)return {kk:'l',ii:m[1]+':'+l,t:L[l][0],m:L[l][1]};return null}
 if(/^c:/.test(k)&&S.plan==='annual'){for(var q=0;q<LES.length;q++)if(LES[q].k===k)return {kk:'c',ii:LES[q].id,t:LES[q].t,m:LES[q].m};return null}
 if(/^pl:/.test(k)){for(var p=0;p<PATHS.length;p++)if(PATHS[p].s.some(function(x){return x.key===k}))return {kk:'p',ii:p,t:PATHS[p].n};return null}
 return null;
}
function contItem(){var pg=MM.prog||{},L=[];
 Object.keys(pg).forEach(function(k){var r=pg[k];if(r&&r.t&&r.d&&r.s<r.d*.92)L.push({k:k,r:r})});
 L.sort(function(a,b){return b.r.t-a.r.t});
 for(var i=0;i<L.length;i++){var o=keyOpen(L[i].k);if(o){var r=L[i].r,s=Math.max(r.s||0,0);o.key=L[i].k;o.started=1;o.pc=Math.min(100,Math.round(s/r.d*100));o.lab=Math.max(1,Math.round(s/60))+' of '+Math.max(1,Math.round(r.d/60))+' minutes watched';return o}}
 for(var w=0;w<S.shops.length;w++){var x=S.shops[w];if(!x.nov&&!x.hid&&!S.watched[w]&&MM.videos&&MM.videos[x.key])return {kk:'w',ii:w,t:x.t,m:x.m,key:x.key}}
 return null;
}
var CREED=['You\u2019re the expert in your classroom. Your curriculum is a resource, and it\u2019s there to serve your teaching, not the other way around.','You don\u2019t have to teach every lesson to teach a unit well. Deciding what to keep, what to shrink and what to let go is real planning work, and it isn\u2019t cutting corners.','Planning starts with your students and what they need to walk away with, not with whatever page the pacing guide says you should be on.','PD should give you something you can use with your class this week, in the time you actually have.','And planning is a lot easier when someone is thinking it through right alongside you.'];
function creed(){
 var t=WD('creed.t','Take back your teaching'),L=CREED.map(function(x,i){return WD('creed.'+(i+1),x)}).filter(Boolean);
 var min=S.creed!=='open';
 if(min)return '<section class="creed min"><h2>'+esc(t)+'.</h2><p>'+esc(L[0]||'')+'</p><button class="clink" data-a="creed" data-v="open">Read all of it</button></section>';
 return '<section class="creed" aria-labelledby="cr-h"><button class="clink" data-a="creed" data-v="min">Show less</button><div><h2 id="cr-h">'+esc(t)+'</h2><p class="sub">'+esc(WD('creed.s','The Thinking Space is built on a few things I\u2019ve been telling teachers for years.'))+'</p></div><ol>'+L.map(function(x,i){return '<li data-n="'+(i+1)+'" style="--d:'+i+'"'+(i===L.length-1&&L.length%2?' class="wide"':'')+'>'+esc(x)+'</li>'}).join('')+'</ol></section>';
}
function newCard(){var R=[],tc=tsColl();
 if(tc>-1&&COLLS[tc].items.length){var c=COLLS[tc],e=c.items.length-1;R.push(['x',tc+':'+e,c.items[e].t,navLabel('coll'+tc)])}
 var A=LIB.aq.items;for(var a=A.length-1;a>=0;a--)if(MM.videos&&MM.videos[A[a][3]]){R.push(['l','aq:'+a,A[a][0],'Ask Toluca']);break}
 for(var w=S.shops.length-1;w>=0;w--){var x=S.shops[w];if(!x.nov&&!x.hid&&x!==S.shops[5]){R.push(['w',w,x.t,'Workshops']);break}}
 if(!R.length)return '';
 return '<section class="card nw"><h3>Recently added</h3>'+R.map(function(r){return '<button class="chk" data-a="srch" data-k="'+r[0]+'" data-i="'+esc(String(r[1]))+'"><i>'+ic('play',14)+'</i><span>'+esc(r[2])+'</span><em>'+esc(r[3])+'</em></button>'}).join('')+'</section>';
}
/* 0.28.0 Home: "What do you need today?", three photo doors, one slim bar, printables, lesson videos, the five steps and the creed.
   Photos of Toluca's own videos are picked by their Bunny video id, so each one opens the video it shows. A video that is hidden or removed is skipped. */
var HPIC={up:'/wp-content/uploads/2026/12/',hero:['toluca-shared-writing-brainstorm.jpg','build-a-sentence-reasons.jpg'],
 door:['fbda2ec5-08c6-446e-8dd7-d5082615b293','09936f4c-906d-4e78-934c-4bbe56c5f227','2f9508f8-81cd-4412-8f92-9f297242f732'],unit:'94ce1e49-8d82-4310-8627-b78f438723bb',
 teach:['c5757e14-f55c-4a32-835d-7ddf85e556d1','0ed0ec12-13e0-4762-aab4-790eb97e15e0','5057e751-b6a6-4092-a1c2-9e348bf49608','161637fa-434b-439f-81fe-2aa7904f1fb9']};
function guidKey(g){var T=MM.thumbs||{};for(var k in T)if(String(T[k]).indexOf(g)>-1&&keyOpen(k))return k;return ''}
function guidPic(g){var T=MM.thumbs||{};for(var k in T)if(String(T[k]).indexOf(g)>-1)return '<img src="'+esc(T[k])+'" alt="" onerror="this.remove()">';return ''}
function helloName(){var n=first(S.user);return n.length>2&&n===n.toUpperCase()?n.charAt(0)+n.slice(1).toLowerCase():n}
function door(cls,v,g,t,d){return '<button class="door '+cls+'" data-a="go" data-v="'+v+'"><span class="dph">'+guidPic(g)+'</span><span class="dtx"><b>'+esc(t)+'</b><span>'+esc(d)+'</span></span><span class="dar" aria-hidden="true">\u2192</span></button>'}
function teachRow(){
 var L=HPIC.teach.map(guidKey).filter(Boolean);
 for(var i=0;i<LIB.ex.items.length&&L.length<4;i++){var k=LIB.ex.items[i][3];if(k&&L.indexOf(k)<0&&MM.thumbs&&MM.thumbs[k])L.push(k)}
 if(!L.length)return '';
 return '<section class="hsec"><div class="hhd"><h2>'+esc(WD('home.teach.t','Watch it being taught'))+'</h2><button class="linkbtn go" data-a="go" data-v="library">See every lesson \u2192</button></div><div class="tgrid">'+L.slice(0,4).map(function(k){var o=keyOpen(k);
  return '<button class="tv" data-a="srch" data-k="'+o.kk+'" data-i="'+esc(String(o.ii))+'">'+thumbImg(k)+'<span class="tvp">'+PLAY+'</span><span class="tvt">'+(o.m?'<span>'+o.m+' min</span>':'')+'<b>'+esc(o.t)+'</b></span></button>'}).join('')+'</div></section>';
}
function stepsBand(){
 var FW=['Understand','Diagnose','Curate','Design','Refine'],B=FW.map(function(n,i){var nm=WD('fw.'+i,n),pi=-1;for(var j=0;j<PATHS.length;j++)if(PATHS[j].s.length&&fwK(PATHS[j].eb)===RK[i]){pi=j;break}
  return '<button data-a="'+(pi>-1?'path-open" data-i="'+pi:'go" data-v="workshops')+'"><i>'+(i+1)+'</i>'+esc(nm)+'</button>'}).join('');
 return '<section class="fband"><div class="fph">'+guidPic(HPIC.unit)+'</div><div class="ftx"><h2>'+esc(WD('home.steps.t','Planning a unit? Take it one step at a time.'))+'</h2><p>'+esc(WD('home.steps.d','Each step has a few short videos and one thing to try.'))+'</p><div class="fst">'+B+'</div></div></section>';
}
function homeBar(){
 var c=contItem(),done=S.checks.filter(Boolean).length,left=done<S.items.length;if(!c&&!left)return '';
 return '<section class="hbar">'+(c?'<span class="hbt">'+thumbImg(c.key)+'</span><div class="hbx"><span>'+(c.started?'Pick up where you left off':'Up next')+'</span><b>'+esc(c.t)+'</b></div><button class="btn" data-a="srch" data-k="'+c.kk+'" data-i="'+esc(String(c.ii))+'">'+(c.started?'Keep watching':'Start watching')+'</button>':'')
  +(left?'<button class="linkbtn go hbw" data-a="gs-open" aria-expanded="'+!!S.gso+'">Your first two weeks: '+done+' of '+S.items.length+' done '+(S.gso?'\u2191':'\u2193')+'</button>':'')+'</section>'+(left&&S.gso?gstart():'');
}
function vLobby(){
 if(S.view==='first-two-weeks')S.gso=true;
 var tc=tsColl(),od='Pick up where you left off, or start something small. Everything here is self-paced, so it fits around your week.',ld=WD('home.lede',od);
 if(ld===od)ld='Everything here is self-paced, so take ten minutes or take the whole afternoon.';
 HEAD={x:'<section class="hhero"><div class="hl"><h1>Hi '+esc(helloName())+', what do you need today?</h1><p class="lede">'+esc(ld)+'</p>'+(S.quiz.step<QZ.length?'<button class="linkbtn" data-a="qz-start">Not sure? Take the 30-second quiz</button>':'')+'</div><div class="hph" aria-hidden="true">'+HPIC.hero.map(function(f){return '<img src="'+HPIC.up+f+'" alt="" onerror="this.remove()">'}).join('')+'</div></section>'
  +'<div class="doors">'+door('d1','strategies',HPIC.door[0],'Something for tomorrow','Print a strategy tonight and teach it in the morning.')+door('d2','workshops',HPIC.door[1],'Help planning a unit','Watch a unit get planned while you plan yours.')+door('d3',tc>-1?'coll'+tc:'library',HPIC.door[2],'A quick idea','Short videos you can finish on your lunch break.')+'</div>'};
 return homeBar()+'<div id="fb-slot"></div>'+printRow()+teachRow()+stepsBand()+creed();
}
/* Home: Printables you can use tomorrow. One tile per strategy with a printable card and Show on Home ticked, newest first. */
function printRow(){
 var P=MM.prow||{};if(P.on!==undefined&&!+P.on)return '';
 var L=ST.filter(function(s){return s.card&&s.home}).sort(function(a,b){return b.card_at-a.card_at});
 if(!L.length)return '';
 var tc=tsColl(),C=tc>-1?COLLS[tc]:null,n=Math.max(1,parseInt(P.n,10)||4);
 var clipAt=function(s){if(!C)return -1;for(var i=0;i<C.items.length;i++){var it=C.items[i];if(s.clip!==''?String(it.id)===String(s.clip):String(it.t).toLowerCase()===String(s.n).toLowerCase())return i}return -1};
 var ph=P.h||'';if(!ph||ph==='Printables'||ph==='Printables you can use tomorrow')ph='Print it tonight, teach it tomorrow';
 return '<section class="prnt hsec"><div class="hhd"><h2>'+esc(ph)+'</h2><button class="linkbtn go" data-a="go" data-v="strategies">See all strategies \u2192</button></div>'
  +'<div class="prgrid">'+L.slice(0,n).map(function(s){var ci=clipAt(s),u=esc(s.card);
   return '<div class="prt"><a class="prth" href="'+u+'" target="_blank" rel="noopener" aria-label="Print the '+esc(s.n)+' card">'+(s.cpic?'<img src="'+esc(s.cpic)+'" alt="" loading="lazy">':'<span class="prtph">'+ic('print',30)+'</span>')+'</a>'
    +'<span class="prty">'+esc(CATOF[s.n]||'')+'</span><b class="prtn">'+esc(s.n)+'</b>'
    +'<span class="prtf"><a class="plk" href="'+u+'" target="_blank" rel="noopener">Print it</a>'+(ci>-1?'<button class="linkbtn go" data-a="srch" data-k="x" data-i="'+tc+':'+ci+'">Watch the clip \u2192</button>':'')+'</span></div>'}).join('')+'</div></section>';
}
function tsItems(){var out=[],tc=tsColl(),EXM=MM.extype||{};
 COLLS.forEach(function(c,ci){if(ci!==tc&&!c.inlib)return;c.items.forEach(function(e,ei){var key=c.id+':'+e.id,ty=EXM[key]||'';if(!ty&&c.inlib&&EXT.indexOf(c.name)>-1)ty=c.name;
  out.push({a:ci===tc?'e-open':'ts-open',attrs:(ci===tc?'':' data-c="'+ci+'"')+' data-i="'+ei+'"',thumb:'cl:'+key,ty:ty,t:e.t,done:vDone('cl:'+key),meta:ty||c.name})})});
 LIB.qa.items.forEach(function(it,qi){if(!it[5])return;out.push({a:'qa-open',attrs:' data-i="'+qi+'"',thumb:it[3],ty:it[5],t:it[0],dur:it[1],done:!!S.ldone[LKEY('qa',qi)],meta:it[5]})});
 return out}
function chipsHtml(have,total,act,cur,label){var ts=EXT.filter(function(t){return have[t]});if(ts.length<2&&!cur)return '';
 return setFilter(act,[['','All ('+total+')']].concat(ts.map(function(t){return [t,t+' ('+have[t]+')']})),cur,'Show')}
function spath(x,n0){var p=x.p,t=p.s.length,n=pStepsDone(p),tr=pTried('p:'+p.id),eb=String(p.eb||'').split('·')[0].trim();
 return '<section class="spc '+fwK(p.eb)+'"><div class="spl"><span class="pill">'+(eb?esc(eb)+' · ':'')+t+' video'+(t===1?'':'s')+'</span><h3>'+esc(p.n)+'</h3>'+(p.d?'<p class="muted">'+esc(p.d)+'</p>':'')+(p.tr?'<p class="try"><b>Try it:</b> '+esc(p.tr)+'</p>':'')+'<div><button class="btn" data-a="path-open" data-i="'+x.i+'">'+(tr?'Open the path':n?'Keep going':'Start the path')+'</button></div></div>'
  +'<div class="sps">'+p.s.map(function(s,si){var on=vDone(s.key);return (si?'<b class="dl" style="--d:'+si+'"></b>':'')+'<span class="stop'+(on?' on':'')+'" style="--d:'+si+'"><span class="th">'+thumbImg(s.key)+(on?'<span class="ok">'+tick+'</span>':'')+'</span><span class="vb"><span class="m">Stop '+(si+1)+'</span><span class="vt">'+esc(stT(s))+'</span></span></span>'}).join('')+'<b class="dl" style="--d:'+t+'"></b><span class="tryc'+(tr?' on':'')+'" style="--d:'+t+'">'+(tr?tick:'')+'Try it</span></div></section>'}
function vTS(c){
 var L=tsItems(),have={};L.forEach(function(x){if(x.ty)have[x.ty]=(have[x.ty]||0)+1});if(S.tsf&&!have[S.tsf])S.tsf='';
 var vis=L.filter(function(x){return !S.tsf||x.ty===S.tsf});
 var P=PATHS.map(function(p,i){return {p:p,i:i}}).filter(function(x){return x.p.where==='strategies'&&x.p.s.length});
 return chipsHtml(have,L.length,'tsf',S.tsf,'Filter teaching strategies by type')
  +(vis.length?'<div class="vgrid">'+vis.map(function(x,n){return vcard({a:x.a,attrs:x.attrs,thumb:x.thumb,dur:x.dur,meta:x.meta,t:x.t,cls:RK[n%5],st:x.done?tick+' Watched':'Try it with your class this week'})}).join('')+'</div>':'<p class="muted">Nothing here yet.</p>')
  +(P.length?'<div class="rowh"><div><div class="k">Watch them in order</div><h2>Strategy paths</h2></div></div><div class="stack">'+P.map(spath).join('')+'</div>':'');
}
function aqList(){return LIB.aq.items.map(function(it,i){return {it:it,i:i,v:!!(MM.videos&&MM.videos[it[3]])}}).filter(function(x){return x.v||S.adm})}

function render(){var pk=S._lk;render0();var mn=document.querySelector('#app main');if(mn){var mk=mn.getAttribute('data-k');if(mk===pk)mn.classList.add('still');S._lk=mk}initVideo();markTall();scheduleSave()}
/* 0.23.0: the Lounge is drawn by the server (#lg-src) and moved into the page when its tab is open */
function vLounge(){return hero('lounge','Lounge','Share what worked, ask for ideas and see what other teachers are trying.')+'<div id="lg-slot"></div>'}
function lgMount(){var sl=$('#lg-slot');if(!sl)return;if(!window.__lg)window.__lg=document.querySelector('#lg-src .lg');if(!window.__lg)return;sl.appendChild(window.__lg);if(!window.__lgr){window.__lgr=1;var m=location.search.match(/[?&]lgr=(\d+)/);if(m){setTimeout(function(){var r=document.getElementById('reply-'+m[1]);if(r&&r.scrollIntoView)r.scrollIntoView({block:'center'})},60)}}}
function render0(){
 var app=$('#app');
 if(!(S.user&&((S.view==='workshops'&&S.workshop!==null)||(S.view==='courses'&&S.lesson!==null)||(S.view==='library'&&S.li!==null))))pStop();
 if(!(S.view==='strategies'&&S.sel!==null&&S.wz===2))rtStop();
 if(!S.user||S.view==='signin'){app.innerHTML=vSignin();return}
 if(S.doc!==null){app.innerHTML=vDoc();return}
 var b={'lobby':vLobby,'framework':vFramework,'first-two-weeks':vLobby,'workshops':vWorkshops,'strategies':vStrategies,'teams':vTeams,'pd':vPd,'dashboard':vDash,'notices':vNotices,'manage':vManage,'ask':vAsk,'insights':vInsights,'partners':vPartners,'courses':vCourses,'library':vLibrary,'study':vStudy,'pacing':vPacing,'account':vAccount,'welcome':vWelcome,'paths':vPaths,'report':vReport,'tried':vTried,'lounge':vLounge}[S.view]||(/^coll\d+$/.test(S.view)?vColl:vLobby);
 HEAD=null;app.innerHTML=shell(b());
 if(S.view==='lounge')lgMount();
 var rd=document.querySelector('.road');
 if(rd){if(!('IntersectionObserver' in window)){rd.classList.add('go')}else{new IntersectionObserver(function(es,o){es.forEach(function(x){if(x.isIntersecting){x.target.classList.add('go');o.disconnect()}})},{threshold:.3}).observe(rd)}}
 if($('#player'))pUpdate();
}

document.addEventListener('click',function(e){
 var el=e.target.closest('[data-a]');if(!el)return;
 var a=el.dataset.a,i=el.dataset.i,v=el.dataset.v;
 if(a==='go')go(v);
 else if(a==='toggle'){S.checks[+i]=!S.checks[+i];render()}
 else if(a==='dl-workbook'){var wk=el.dataset.k||'',wu=(wk&&MM.wbs&&MM.wbs[wk])||MM.workbook;S.checks[2]=true;if(wk)S.ps['wb:'+wk]=true;render();if(wu){window.open(wu,'_blank')}else toast('The workbook is not uploaded yet.')}
 else if(a==='dl-hand'){if(el.dataset.u)window.open(el.dataset.u,'_blank');else toast('That file is not uploaded yet.')}
 else if(a==='dl-cert'){window.print()}
 else if(a==='open-workshop'){S.view='workshops';S.workshop=+i;S.rf=null;S.cert=null;P.t=0;render();window.scrollTo(0,0)}
 else if(a==='back-workshops'){S.workshop=null;S.rf=null;render()}
 else if(a==='watch'){S.watched[+i]=!S.watched[+i];if(S.watched[+i])S.checks[3]=true;render();if(S.watched[+i])toast('Marked as watched. That is your Day 5 step done.')}
 else if(a==='reflect'){S.view='workshops';S.workshop=+i;S.rf=+i;S.rfd={};render();window.scrollTo(0,0)}
 else if(a==='rf-set'){S.rfd[el.dataset.key]=+i;S.rfd.err='';render()}
 else if(a==='owner'){S.owner=!S.owner;S.view=S.owner?'manage':'lobby';S.workshop=null;S.rf=null;S.cert=null;S.sel=null;render();window.scrollTo(0,0)}
 else if(a==='view-cert'){S.view='pd';S.cert=+i;S.workshop=null;render();window.scrollTo(0,0)}
 else if(a==='back-pd'){S.cert=null;render()}
 else if(a==='orig'){S.showOrig=!S.showOrig;var t=P.t;render();P.t=t;pUpdate()}
 else if(a==='p-toggle')pToggle();
 else if(a==='p-cc'){P.cc=!P.cc;el.setAttribute('aria-pressed',P.cc);pUpdate()}
 else if(a==='p-fs')pFs();
 else if(a==='p-seek'){P.t=+el.dataset.t;pUpdate();if(!P.playing)pToggle()}
 else if(a==='filter'){S.filter=i;render()}
 else if(a==='open-strat'){S.sel=+i;S.wz=0;S.run=0;rtReset();S.pl.time=ST[+i].mins;render();window.scrollTo(0,0)}
 else if(a==='back-strats'){S.sel=null;rtReset();render()}
 else if(a==='c-mod'){S.cm=+i;render()}
 else if(a==='c-grade'){S.cg=v;render()}
 else if(a==='cc-open'){S.cc=true;S.view='courses';render();window.scrollTo(0,0)}
 else if(a==='cc-back'){S.cc=false;render()}
 else if(a==='mn-pick'){var ta=MN.ta;if(ta){var pos=ta.selectionStart,b4=ta.value.slice(0,pos).replace(/@([A-Za-z]*)$/,'@'+v+' ');ta.value=b4+ta.value.slice(pos);ta.focus();ta.setSelectionRange(b4.length,b4.length)}var pp=document.querySelector('.mn-pop');if(pp)pp.remove()}
 else if(a==='srch'&&!el.dataset.k){S.so=!S.so;render();var gi=$('#gs');if(gi)gi.focus()}
 else if(a==='mg-tab'){S.mg=v;render()}
 else if(a==='mg-vid'){var vs=$('#vsel'+i);S.mgv[+i].to=vs?vs.value.replace(/^A |^The /,''):'';render();toast('Added. Members can see it now.')}
 else if(a==='mg-delc'){S.shops[+i].c.splice(+el.dataset.j,1);render();toast('Comment deleted')}
 else if(a==='nt-read'){mmPost('read',{});S.nt.forEach(function(n){n.r=true});render()}
 else if(a==='nt-open'){mmPost('read',{});var n0=S.nt[+i];n0.r=true;go(n0.w)}
 else if(a==='c-open'){S.view='courses';S.cm=LES[+i].mi;S.lesson=+i;P.t=0;render();window.scrollTo(0,0)}
 else if(a==='boot'){S.bootOn=!S.bootOn;if(!S.bootOn){if(S.lib==='boot'){S.lib='ex';S.li=null}}render()}
 else if(a==='sharep'){S.shareP=!S.shareP;render()}
 else if(a==='clip-open'){S.view='paths';S.clip={pi:+i,si:+el.dataset.s};render();window.scrollTo(0,0)}
 else if(a==='clip-back'){S.clip=null;render()}
 else if(a==='clip-done'){S.ps[S.clip.pi+':'+S.clip.si]=true;S.clip=null;render();toast('Step done')}
 else if(a==='pc-open'){S.view='paths';S.pc=+i;S.pv=+i;render();window.scrollTo(0,0)}
 else if(a==='path-open'){var pi_=+i,pp_=PATHS[pi_];if(!pp_)return;var nx2=0;for(var q2=0;q2<pp_.s.length;q2++)if(!vDone(pp_.s[q2].key)){nx2=q2;break}S.view='paths';S.pv=pi_;S.pc=null;S.pstep=nx2;S.workshop=null;S.ep=null;P.t=0;render();window.scrollTo(0,0)}
 else if(a==='path-step'){S.pstep=+i;P.t=0;render();var pl_=$('#player');if(pl_&&pl_.scrollIntoView)pl_.scrollIntoView({block:'start'})}
 else if(a==='path-watched'){var pw=PATHS[S.pv],xw=pw&&pw.s[S.pstep||0];if(!xw)return;var kw='v:'+xw.key,was=vDone(xw.key);if(was){delete S.ps[kw];if(S.ldone['k:'+xw.key])S.ldone['k:'+xw.key]=false}else S.ps[kw]=true;render();if(!was)toast(pStepsDone(pw)===pw.s.length?'All watched. Your Try it is next.':'Marked as watched')}
 else if(a==='try-plan'){S.ps['pl:'+el.dataset.id]=true;scheduleSave();if(el.dataset.go==='pacing'){var pu=(MM.links||{}).pacing;if(pu){window.open(pu,'_blank','noopener');render()}else go('pacing')}else{S.view='strategies';S.sel=+el.dataset.s;S.wz=0;S.run=0;rtReset();S.pl.time=ST[+el.dataset.s].mins;S.ep=null;S.pv=null;render();window.scrollTo(0,0)}}
 else if(a==='ty-o'){var td=S.tyd[el.dataset.id]=S.tyd[el.dataset.id]||{};var fm=el.closest('form');if(fm){td.q1=fm.elements.q1.value;td.q2=fm.elements.q2.value;td.sh=fm.elements.sh.checked}td.o=v;td.err='';var t1_=P.t;render();P.t=t1_}
 else if(a==='mark-v'){S.ps['v:'+el.dataset.k]=true;var t3_=P.t;render();P.t=t3_;toast('Marked as watched')}
 else if(a==='w5'){var wk=el.dataset.k+':'+i;S.ps['w:'+wk]=!S.ps['w:'+wk];render()}
 else if(a==='po-toggle'){var pn=PATHS[+el.dataset.i].n;S.po[pn]=!S.po[pn];try{localStorage.setItem('mmtsm_po',JSON.stringify(S.po))}catch(e){}render()}
 else if(a==='ps-toggle'){var kk2=i+':'+el.dataset.s;S.ps[kk2]=!S.ps[kk2];render()}
 else if(a==='wfilter'){S.wf=v;render()}
 else if(a==='qz-start'){S.quiz={step:0,a:[],hide:false,open:true};render()}
 else if(a==='qz-close'){S.quiz.open=false;if(S.quiz.step<QZ.length)S.quiz.step=-1;render()}
 else if(a==='qz-go'){var rr=qzResult();S.quiz.open=false;if(rr.go[0]==='path-open'&&PATHS[rr.go[1]]){S.view='paths';S.pv=+rr.go[1];S.pc=null;S.pstep=0;P.t=0;render();window.scrollTo(0,0)}else if(rr.go[0]==='go')go(rr.go[1]);else{S.view='workshops';S.workshop=+rr.go[1];S.rf=null;S.cert=null;P.t=0;render();window.scrollTo(0,0)}}
 else if(a==='qz-a'){S.quiz.a[S.quiz.step]=+v;S.quiz.step++;render()}
 else if(a==='qz-back'){S.quiz.step=Math.max(0,S.quiz.step-1);render()}
 else if(a==='qz-skip'||a==='qz-hide'){S.quiz.hide=true;S.quiz.open=false;render()}
 else if(a==='qz-retake'){S.quiz={step:0,a:[],hide:false,open:true};render()}
 else if(a==='pc-back'){S.pc=null;render();window.scrollTo(0,0)}
 else if(a==='dl-report'){var bl=new Blob([reportText()],{type:'text/plain'}),ur=URL.createObjectURL(bl),an2=document.createElement('a');an2.href=ur;an2.download='team-report.txt';document.body.appendChild(an2);an2.click();an2.remove()}
 else if(a==='copy-report'){try{navigator.clipboard.writeText(reportText()).then(function(){toast('Report copied')},function(){toast('Copy was blocked here. Select the text and copy it.')})}catch(err){toast('Copy was blocked here. Select the text and copy it.')}}
 else if(a==='tf-o'){S.tf.o=i;S.tf.err='';render()}
 else if(a==='vis'){S.vis=!S.vis;render()}
 else if(a==='showb'){S.showB=!S.showB;render()}
 else if(a==='e-open'){S.ep=+i;render();window.scrollTo(0,0)}
 else if(a==='e-back'){S.ep=null;render()}
 else if(a==='pace-add'){S.pace.rows.push({n:'',a:30,b:30,p:'should'});render()}
 else if(a==='pace-del'){S.pace.rows.splice(+i,1);render()}
 else if(a==='signout'){if(MM.logout)window.location.href=MM.logout}
 else if(a==='srch'){var kk=el.dataset.k,vv=el.dataset.i;S.q='';S.sel=null;S.workshop=null;S.lesson=null;S.li=null;S.rf=null;S.cert=null;S.ep=null;rtReset();P.t=0;
  if(kk==='s'){S.view='strategies';S.sel=+vv;S.wz=0;S.run=0;S.pl.time=ST[+vv].mins}
  else if(kk==='w'){S.view='workshops';S.workshop=+vv}
  else if(kk==='c'){S.view='courses';S.lesson=+vv}
  else if(kk==='l'){var pp=vv.split(':');S.view='library';S.lib=pp[0];S.li=+pp[1];if(pp[0]==='qa'){var qit=LIB.qa.items[+pp[1]];S.from=qit&&qit[5]&&tsColl()>-1?'coll'+tsColl():'workshops'}}
  else if(kk==='x'){var xp=String(vv).split(':');S.view='coll'+xp[0];S.ep=+xp[1];S.fromTS=COLLS[+xp[0]]&&COLLS[+xp[0]].inlib?1:0}
  else if(kk==='p'){S.view='paths';S.pv=+vv;S.pc=null;S.pstep=0}
  render();window.scrollTo(0,0)}
 else if(a==='scr'){var sc=document.getElementById(i);if(sc)sc.scrollBy({left:(+v)*Math.max(280,sc.clientWidth*.8),behavior:'smooth'})}
 else if(a==='creed'){S.creed=v;render()}
 else if(a==='copy-credit'){try{navigator.clipboard.writeText(MM.credit.code).then(function(){toast('Copied. Paste it at checkout.')},function(){toast('Press and hold the code to copy it.')})}catch(x){toast('Press and hold the code to copy it.')}}
 else if(a==='gs-open'){S.gso=!S.gso;if(!S.gso&&S.view==='first-two-weeks')S.view='lobby';render()}
 else if(a==='tsf'){S.tsf=i||'';render()}
 else if(a==='ts-open'){S.view='coll'+el.dataset.c;S.ep=+i;S.fromTS=1;P.t=0;render();window.scrollTo(0,0)}
 else if(a==='ts-back'){S.view='coll'+tsColl();S.ep=null;S.fromTS=0;render();window.scrollTo(0,0)}
 else if(a==='qa-open'){S.from=/^coll\d+$/.test(S.view)?S.view:'workshops';S.view='library';S.lib='qa';S.li=+i;S.ep=null;P.t=0;render();window.scrollTo(0,0)}
 else if(a==='qa-back'){S.view=S.from||'workshops';S.lib='ex';S.li=null;S.from=null;render();window.scrollTo(0,0)}
 else if(a==='aq-open'){S.view='library';S.lib='aq';S.li=+i;S.ep=null;P.t=0;render();window.scrollTo(0,0)}
 else if(a==='ask-back'){S.view='ask';S.lib='ex';S.li=null;render();window.scrollTo(0,0)}
 else if(a==='l-tab'){S.lib=i;S.li=null;render()}
 else if(a==='l-open'){var lit=libList()[+i];if(lit&&lit[4]){S.view='coll'+lit[4].c;S.ep=lit[4].e;S.fromLib=1;P.t=0;render();window.scrollTo(0,0)}else{S.li=+i;P.t=0;render();window.scrollTo(0,0)}}
 else if(a==='exf'){S.exf=i||'';render()}
 else if(a==='lib-back'){S.view='library';S.lib='ex';S.li=null;S.ep=null;S.fromLib=0;render();window.scrollTo(0,0)}
 else if(a==='l-back'){S.li=null;render();window.scrollTo(0,0)}
 else if(a==='l-done'){var lk=LKEY(S.lib,S.li);S.ldone[lk]=!S.ldone[lk];S.watched[5]=bootN()===LIB.boot.items.length;render()}
 else if(a==='c-back'){S.lesson=null;render();window.scrollTo(0,0)}
 else if(a==='c-done'){S.cdone[LES[S.lesson].k]=!S.cdone[LES[S.lesson].k];render();if(S.cdone[LES[S.lesson].k])toast('Lesson complete')}
 else if(a==='plan'){S.plan=S.plan==='annual'?'monthly':'annual';S.lesson=null;render()}
 else if(a==='toast-up'){window.open('https://markersandminions.com/','_blank')}
 else if(a==='wz'){S.wz=+i;S.run=0;rtReset();render();window.scrollTo(0,0)}
 else if(a==='run-next'){var n=makePlan(S.sel,S.pl).run.length;rtReset();if(S.run<n-1)S.run++;else S.wz=3;render();window.scrollTo(0,0)}
 else if(a==='run-prev'){rtReset();if(S.run>0)S.run--;else S.wz=1;render();window.scrollTo(0,0)}
 else if(a==='rt-toggle'){rtToggle(+el.dataset.s);render()}
 else if(a==='rt-reset'){rtReset();render()}
 else if(a==='to-partner'){S.tp.who=+el.dataset.who;S.tp.draft=el.dataset.q;go('partners')}
 else if(a==='tp-who'){S.tp.who=+i;render()}
 else if(a==='tp-chip'){S.tp.draft=el.dataset.q;render()}
 else if(a==='tp-copy'){var tx=el.dataset.x;try{navigator.clipboard.writeText(tx).then(function(){toast('Copied')},function(){toast('Copy was blocked here. Select the text and copy it.')})}catch(err){toast('Copy was blocked here. Select the text and copy it.')}}
 else if(a==='pl-g'){S.pl.g=i;render()}
 else if(a==='pl-day'){S.pl.day=+i;render()}
 else if(a==='pl-time'){S.pl.time=+i;render()}
 else if(a==='pl-who'){S.pl.who=i;render()}
 else if(a==='doc'){S.doc=S.sel;render();window.scrollTo(0,0)}
 else if(a==='doc-back'){S.doc=null;render();window.scrollTo(0,0)}
 else if(a==='doc-print'){try{window.print()}catch(err){toast('Printing is blocked in this preview. It works on your site.')}}
 else if(a==='copy'){var p=makePlan(S.sel,S.pl);var ok=function(){toast('Plan copied')},no=function(){toast('Copy was blocked here. Select the plan and copy it.')};try{navigator.clipboard.writeText(planText(p)).then(ok,no)}catch(err){no()}}
 else if(a==='save'){S.saved.unshift(makePlan(S.sel,S.pl));render();toast('Plan saved')}
 else if(a==='post'){var tm=S.teams[S.pl.team];tm.posts.unshift({by:S.user,plan:makePlan(S.sel,S.pl),c:[]});S.team=S.pl.team;go('teams');toast('Posted to '+tm.name)}
 else if(a==='open-team'){S.team=+i;S.creating=false;S.adding=false;render()}
 else if(a==='new-team'){S.creating=true;S.adding=false;S.draft={name:'',sel:{}};S.draftErr='';render()}
 else if(a==='add-members'){S.adding=true;S.creating=false;S.draft={name:'',sel:{}};S.draftErr='';render()}
 else if(a==='cancel-new'){S.creating=false;S.adding=false;render()}
 else if(a==='reset-colors'){COLORS.forEach(function(c){document.documentElement.style.removeProperty(c[0])});render();toast('Back to your site colors')}
});
document.addEventListener('change',function(e){
 var t=e.target;
 if(t.id==='team-select'){S.pl.team=+t.value;render()}
 else if(t.id==='pl-topic'){S.pl.topic=t.value;render()}
 else if(t.id==='rf-s'){S.rfd.s=t.value}
 else if(t.id==='tf-s'){S.tf.s=t.value}
 else if(t.id==='rt-team'){S.rtm=+t.value;render()}
 else if(t.id==='pace-combo'){S.pace.combo=t.checked;render()}
 else if(t.dataset&&t.dataset.pick!==undefined){S.draft.sel[t.dataset.pick]=t.checked}
 else if(t.dataset&&t.dataset.prep!==undefined){S.prep[t.dataset.prep]=t.checked}
});
document.addEventListener('input',function(e){
 var t=e.target;
 if(t.dataset&&t.dataset.var){document.documentElement.style.setProperty(t.dataset.var,t.value)}
 else if(t.id==='pseek'){P.t=+t.value;pUpdate()}
 else if(t.id==='doc-c'){S.dc=t.value;var dcl=document.querySelector('.doc-class');if(dcl){dcl.hidden=!t.value;dcl.querySelector('b').textContent=t.value}}
 else if(t.classList&&t.classList.contains('mt')){mnPop(t)}
 else if(t.id==='tm-name')S.draft.name=t.value;
 else if(t.id==='rf-x')S.rfd.x=t.value;
 else if(t.id==='tp-in')S.tp.draft=t.value;
 else if(t.id==='tf-x')S.tf.x=t.value;
 else if(t.id==='aq-s'){var aqq=t.value.trim().toLowerCase(),aqn=0;document.querySelectorAll('#aqs .faq').forEach(function(b){var hit=!aqq||b.dataset.q.indexOf(aqq)>-1||aqq.split(/\s+/).every(function(w){return b.dataset.q.indexOf(w)>-1});b.hidden=!hit;if(hit)aqn++});var an=$('#aq-none');if(an)an.hidden=aqn>0}
 else if(t.id==='gs'){S.q=t.value;$('#gs-res').innerHTML=srchHtml(S.q)}
 else if(t.dataset&&t.dataset.pace){var pk=t.dataset.pace.split(':');if(pk.length===1){S.pace[pk[0]]=+t.value||0}else{var rw=S.pace.rows[+pk[0]];rw[pk[1]]=(pk[1]==='n'||pk[1]==='p')?t.value:(+t.value||0)}var ps=$('#pace-sum');if(ps)ps.innerHTML=paceSum()}
 else if(t.dataset&&t.dataset.inp)S.inp[S.sel+':'+t.dataset.inp]=t.value;
 else if(t.id==='notes-ta')S.notes[S.sel]=t.value;
 else if(t.id==='rf-y')S.rfd.y=t.value;
 else if(t.id==='mem-search'){
  var q=t.value.trim().toLowerCase(),shown=0;
  document.querySelectorAll('#mem-list .mem').forEach(function(r){var m=!q||r.dataset.find.indexOf(q)>-1;r.hidden=!m;if(m)shown++});
  $('#mem-none').hidden=shown>0;
 }
});
function picked(){return MEMBERS.filter(function(_,i){return S.draft.sel[i]}).map(function(m){return m.n})}
function pickedIds(){return MEMBERS.filter(function(_,i){return S.draft.sel[i]}).map(function(m){return m.id||0})}
document.addEventListener('submit',function(e){
 var f=e.target;if(!f||!f.closest||!f.closest('.tsm')||f.closest('.lg'))return;e.preventDefault();
 if(f.id==='f-team'){
  var name=S.draft.name.trim(),pk=picked();
  if(!name){S.draftErr='Give the team a name.';render();return}
  if(!pk.length){S.draftErr='Choose at least one member to plan with.';render();return}
  S.teams.push({name:name,members:[S.user].concat(pk),uids:[MM.uid||0].concat(pickedIds()),posts:[]});S.team=S.teams.length-1;S.creating=false;S.draft={name:'',sel:{}};S.draftErr='';render();toast('Team created')
 }
 else if(f.id==='f-add'){
  var pk2=picked();
  if(!pk2.length){S.draftErr='Choose at least one member to add.';render();return}
  var tA=S.teams[S.team];if(tA.uids)tA.uids=tA.uids.concat(pickedIds());tA.members=tA.members.concat(pk2);S.adding=false;S.draft={name:'',sel:{}};S.draftErr='';render();toast(pk2.length+' member'+(pk2.length===1?'':'s')+' added')
 }
 else if(f.id==='f-try'){var tid=f.dataset.id,tn=f.dataset.n,dd=S.tyd[tid]=S.tyd[tid]||{};dd.q1=(f.elements.q1.value||'').trim();dd.q2=(f.elements.q2.value||'').trim();dd.sh=f.elements.sh.checked;
  if(!dd.o){dd.err='Please choose how it went.';render();return}
  if(dd.o!=='didnt'&&!dd.q1){dd.err='Please add a few words about what you tried.';render();return}
  var tx=[dd.q1?'What I tried: '+dd.q1:'',dd.q2?'Next time: '+dd.q2:''].filter(Boolean).join('\n');
  if(dd.o!=='didnt'){S.ps['t:'+tid]=true;S.checks[4]=true}S.tried.push({s:tn,o:dd.o,x:tx,me:true});
  if(dd.sh&&dd.q1){var ct=['I tried it: '+tn,'How it went: '+triedOutcome(dd.o),dd.q1.toLowerCase()!==tn.toLowerCase()?'What I tried: '+dd.q1:'',dd.q2?'Next time: '+dd.q2:''].filter(Boolean).join('\n'),cn=(MM.pname||S.user);if(tid.indexOf('p:')===0){var pid=tid.slice(2);(S.pcm[pid]=S.pcm[pid]||[]).push({a:cn,x:ct})}else{var xk=tid.slice(2);(S.ecm[xk]=S.ecm[xk]||[]).push({a:cn,x:ct})}mmPost('comment',{ref:tid,x:ct})}
  delete S.tyd[tid];var t2_=P.t;render();P.t=t2_;toast(dd.o==='didnt'?'Saved. You can come back to it any time.':'Marked as tried. Thank you for sharing.')}
 else if(f.id==='f-tried'){var d2=S.tf;if(!d2.s||!d2.o){d2.err='Please choose a strategy and how it went.';render();return}S.tried.push({s:d2.s,o:d2.o,x:(d2.x||'').trim(),me:true});S.tf={};render();toast('Thank you. Your follow-up is saved.')}
 else if(f.id==='f-tp'){
  var tx2=($('#tp-in').value||'').trim();if(!tx2)return;
  var ms=S.tp.msgs[S.tp.who];ms.push(['me',tx2]);var un=ms.filter(function(m){return m[0]==='me'}).length;ms.push(['bot',partnerReply(S.tp.who,tx2,un)]);S.tp.draft='';render()
 }
 else if(f.id==='f-reflect'){
  var d=S.rfd;if(!d.u||!d.c||!d.s){d.err='Please answer both ratings and choose a strategy.';render();return}
  S.resp.push({w:S.rf,u:d.u,c:d.c,s:d.s,x:(d.x||'').trim(),y:(d.y||'').trim(),me:true});mmPost('reflect',{w:S.rf,u:d.u,c:d.c,s:d.s,x:(d.x||'').trim(),y:(d.y||'').trim()});
  var wi5=S.rf;S.reflected[S.rf]=true;S.rf=null;S.rfd={};if(wi5===5){S.workshop=null;S.view='pd'}render();toast('Reflection sent. Your PD hours for this workshop are ready.')
 }
 else if(f.dataset.form==='mg-strat'){var E=f.elements,rn=[];[1,2,3,4].forEach(function(k){if(E['s'+k+'t'].value.trim())rn.push([E['s'+k+'t'].value.trim(),E['s'+k+'x'].value.trim(),+E['s'+k+'m'].value||3])});ST.push(T(E.src.value,E.name.value.trim(),E.line.value.trim(),E.best.value.trim()||'Any lesson','Whole class',+E.time.value||20,E.mats.value.split(',').map(function(x){return x.trim()}).filter(Boolean),['Read the steps once','Gather your materials'],rn,E.say.value.trim(),E.look.value.trim(),E.slip.value.trim(),E.hands.value.trim()));render();toast('Published. It is in Strategies now.')}
 else if(f.dataset.form==='mg-work'){var E=f.elements;S.mgw.push({t:E.t.value.trim(),st:(e.submitter&&e.submitter.dataset.draft)?'Draft':'Published',d:'Today'});render();toast('Saved')}
 else if(f.dataset.form==='mg-ann'){var E=f.elements;S.mgn.unshift({t:E.t.value.trim(),to:E.to.value,kit:E.kit.checked});S.nt.unshift({by:'Toluca',x:E.t.value.trim()+': '+E.m.value.trim(),w:'lobby',r:false,when:'Just now'});render();toast('Sent to '+E.to.value.toLowerCase()+'.')}
 else if(f.dataset.form==='ask'){var am=$('#ak-m');if(!am.value.trim())return;var at=$('#ak-t').value,av_=am.value;am.value='';var pr=mmPost('ask',{t:at,m:av_});toast('Sending...');if(pr&&pr.then)pr.then(function(r){return r.json()}).then(function(j){toast(j.ok?'Sent. Toluca will reply by email.':'That did not send. Please try again.')}).catch(function(){toast('That did not send. Please try again.')})}
 else if(f.dataset.form==='notes'){S.notes[S.sel]=$('#notes-ta').value;toast('Notes saved')}
 else if(f.dataset.form==='comment'){
  var ta=f.querySelector('textarea'),x=ta.value.trim();if(!x)return;
  var k=f.dataset.kind,i=+f.dataset.i;
  if(k==='workshop')S.shops[i].c.push({a:(MM.pname||S.user),x:x});
  else if(k==='coll'){var kq=f.dataset.i;(S.ecm[kq]=S.ecm[kq]||[]).push({a:(MM.pname||S.user),x:x})}
  else if(k==='ep'){(S.ecm[i]=S.ecm[i]||[]).push({a:(MM.pname||S.user),x:x})}
  else if(k==='lib'){(S.lcm[f.dataset.i]=S.lcm[f.dataset.i]||[]).push({a:(MM.pname||S.user),x:x})}
  else if(k==='lesson'){var lk_=f.dataset.i;(S.ccm[lk_]=S.ccm[lk_]||[]).push({a:(MM.pname||S.user),x:x})}
  else if(k==='path'){var pk_=f.dataset.i;(S.pcm[pk_]=S.pcm[pk_]||[]).push({a:(MM.pname||S.user),x:x})}
  else S.teams[i].posts[+f.dataset.j].c.push({a:(MM.pname||S.user),x:x});
  var rf=k==='workshop'?'w:'+S.shops[i].key:k==='coll'?'x:'+f.dataset.i:k==='ep'?'e:'+i:k==='lib'?'l:'+f.dataset.i:k==='lesson'?'c:'+f.dataset.i:k==='path'?'p:'+f.dataset.i:'';if(rf)mmPost('comment',{ref:rf,x:x});
  var mm=(x.match(/@([A-Z][a-z]+(?: [A-Z]\.)?)/g)||[]).map(function(s){return s.slice(1)}).filter(function(n){return mnNames().indexOf(n)>-1});
  var t=P.t;render();P.t=t;if($('#ptime'))pUpdate();toast(mm.length?mm.join(' and ')+' will see this in their notifications.':'Comment posted')
 }
});
document.addEventListener('keydown',function(e){if(e.key==='Escape'){var el=$('#player');if(el&&el.classList.contains('expanded'))el.classList.remove('expanded')}});
var SEC={'lounge':1,'ask':1,'partners':1,'lobby':1,'first-two-weeks':1,'workshops':1,'strategies':1,'teams':1,'pd':1};
window.addEventListener('hashchange',function(){var h=location.hash.slice(1);if(S.user&&SEC[h]&&h!==S.view){S.view=h;S.workshop=null;S.sel=null;S.cert=null;S.creating=false;S.adding=false;render()}});
/* ---------- boot with real data ---------- */
(function(){
 var C=MM.catalog||{groups:[],course:{mods:[]}};
 function grp(id){for(var i=0;i<C.groups.length;i++)if(C.groups[i].id===id||C.groups[i].k===id)return C.groups[i];return null}
 var gs={};C.groups.forEach(function(g){gs[g.items[0].k.split(':')[0]]=g});
 var nh=function(a){return (a||[]).filter(function(x){return !x.hide})};
 var ws=(gs.ws||{items:[]}).items,sw=(gs.sw||{items:[]}).items,ex=nh((gs.ex||{items:[]}).items),qa=nh((gs.qa||{items:[]}).items),aq=nh((gs.aq||{items:[]}).items);
 var KS=['k5','k2','k3','k1','k4'];
 function mk(it,i,d){var m=it.m||20;return {t:it.t,key:it.k,m:m,h:Math.max(.25,Math.round(m/15)/4),k:KS[i%5],d:d,hand:[],c:[]}}
 var boot=S.shops[5];
 var vd=MM.videos||{};
 var hd=MM.hand||{};
 var list=ws.map(function(it,i){return mk(it,i,'A full planning workshop. Pause to try each step with your own lesson.')});
 var sws=sw.map(function(it,i){var w=mk(it,3+i,'A short lesson from the workshop series.');if(!vd[it.k])w.nov=true;return w});
 list=list.concat([sws[0]||{t:'',key:'none:0',m:10,h:.25,k:'k3',d:'',hand:[],c:[],nov:true},sws[1]||{t:'',key:'none:1',m:10,h:.25,k:'k3',d:'',hand:[],c:[],nov:true},boot,sws[2]||{t:'',key:'none:2',m:10,h:.25,k:'k3',d:'',hand:[],c:[],nov:true}]);
 (MM.xws||[]).forEach(function(x,i){if(x.gone)return;var w=mk({t:x.t,k:'xw:'+i,m:x.m},i,x.d||'A full planning workshop. Pause to try each step with your own lesson.');if(x.kind)w.kind=x.kind;if(!vd['xw:'+i])w.nov=true;list.push(w)});
 list.forEach(function(w){w.hand=(hd[w.key]||[]).map(function(h){return [h.n,h.ty,h.u]})});
 var OV=MM.wsov||{};
 list.forEach(function(w){var o=OV[w.key];if(!o)return;if(o.t)w.t=o.t;if(o.m){w.m=+o.m;w.h=Math.max(.25,Math.round(w.m/15)/4)}if(o.h)w.h=+o.h;if(o.d)w.d=o.d;if(o.kind)w.kind=o.kind;if(o.hide)w.nov=true});
 S.shops=list;
 Object.keys(GOALS).forEach(function(k){delete GOALS[k]});
 list.forEach(function(w,i){var o=OV[w.key];if(o&&o.g){var g=o.g.split(/\r?\n/).map(function(x){return x.trim()}).filter(Boolean);if(g.length)GOALS[i]=g}});
 function tagOf(t){var m=/Grade (\d)|Kindergarten/.exec(t);return m?(m[1]?'Grade '+m[1]:'Kindergarten'):'Exemplar'}
 LIB.ex.items=ex.map(function(it){return [it.t,it.m||20,tagOf(it.t),it.k]});
 EXT=(MM.extypes||[]).slice();var EXM=MM.extype||{};LIB.ex.items.forEach(function(it){it[5]=EXM[it[3]]||'';if(it[5])it[2]=it[5]});
 LIB.qa.items=qa.map(function(it){return [it.t,it.m||6,EXM[it.k]||'Quick coaching',it.k,null,EXM[it.k]||'']});
 LIB.aq.items=aq.map(function(it){return [it.t,it.m||0,'Answered by Toluca',it.k]});
 S.tried=[];S.ecm={};S.lcm={};S.ccm={};S.pcm={};S.tyd={};S.pv=null;S.pstep=0;
 COLLS=(MM.colls||[]).map(function(c){return {inlib:!!c.inlib,front:!!c.front,id:c.id,name:c.name,eyebrow:c.eyebrow||'',intro:c.intro||'',note:c.note||'',items:(c.items||[]).filter(function(i){return !i.hide}).map(function(i){return {id:i.id,t:i.t,sub:i.sub||'',pts:String(i.pts||'').split(/\r?\n/).map(function(x){return x.trim()}).filter(Boolean),note:i.note||'',url:i.url||'',link:i.link||'',tr:String(i.tr||'').split(',').map(function(x){return x.trim()}).filter(Boolean)}})}});
 S.po={};try{S.po=JSON.parse(localStorage.getItem('mmtsm_po')||'{}')||{}}catch(e){S.po={}}
 var fr=[],ba=[];COLLS.forEach(function(c,i){SEGL['coll'+i]=c.name;if(c.inlib){VALIAS['coll'+i]=tsColl()>-1?'coll'+tsColl():'library';return}(c.front?fr:ba).push('coll'+i)});
 var wi=GROUPS[1].v.indexOf('workshops');GROUPS[1].v.splice.apply(GROUPS[1].v,[wi+1,0].concat(fr));ba.forEach(function(v){GROUPS[1].v.push(v)});
 // saved state
 S.cdone={};
 if((MM.journey||[]).length){WELC.length=0;MM.journey.forEach(function(j){WELC.push([+j.day,j.t,j.m,[j.bell?'Under the bell':'',j.email?'Email':''].filter(Boolean).join(' and ')||'Not sent'])})}
 var st=MM.state||{};PERSIST.forEach(function(k){if(st[k]!==undefined)S[k]=st[k]});
 if(st.tried)S.tried=st.tried;
 S.hv=(S.hv||0)+1;
 /* 0.18.0: progress saved before this update used positions in the list. Move it onto each lesson's permanent key, once. */
 var LG=MM.legacy||{};
 Object.keys(S.cdone||{}).forEach(function(k){if(/^\d+$/.test(k)){var nk=(LG.course||[])[+k];if(nk&&S.cdone[k])S.cdone[nk]=true;delete S.cdone[k]}});
 var legEx=(LG.ex||[]).slice();COLLS.forEach(function(c){if(c.inlib)c.items.forEach(function(e){legEx.push(c.id+':'+e.id)})});
 var legL={ex:legEx,qa:(LG.qa||[]).slice()};
 Object.keys(S.ldone||{}).forEach(function(k){var m=/^(ex|qa):(\d+)$/.exec(k);if(!m)return;var nk=legL[m[1]][+m[2]];if(nk&&S.ldone[k])S.ldone['k:'+nk]=true;delete S.ldone[k]});

 /* 0.21.0: path progress moves from position in the old 16 clip list onto each video, once */
 S.ps=S.ps||{};Object.keys(S.ps).forEach(function(k){var m=/^0:(\d+)$/.exec(k);if(m){if(S.ps[k])S.ps['v:pl:'+m[1]]=true;delete S.ps[k]}else if(/^\d+:\d+$/.test(k))delete S.ps[k]});
 while(S.watched.length<S.shops.length)S.watched.push(false);while(S.reflected.length<S.shops.length)S.reflected.push(false);
 // progress -> done
 var pg=MM.prog||{};
 // comments
 var cm=MM.comments||{};
 Object.keys(cm).forEach(function(r){var l=cm[r],p=r.slice(0,2),rest=r.slice(2);
  if(p==='w:'){S.shops.forEach(function(w){if(w.key===rest)w.c=l})}
  else if(p==='x:')S.ecm[rest]=l;else if(p==='p:')S.pcm[rest]=l;else if(p==='e:')S.ecm[rest]=l;else if(p==='l:'){var lm=/^(ex|qa):(\d+)$/.exec(rest);if(lm&&legL[lm[1]][+lm[2]])rest='k:'+legL[lm[1]][+lm[2]];S.lcm[rest]=(S.lcm[rest]||[]).concat(l)}else if(p==='c:'){if(/^\d+$/.test(rest)&&(LG.course||[])[+rest])rest=LG.course[+rest];S.ccm[rest]=(S.ccm[rest]||[]).concat(l)}});
 // notices
 S.nt=(MM.notices||[]).map(function(n){return {by:n.by||'Toluca',x:n.x,w:n.w==='lobby'?'lobby':n.w,r:n.r,when:n.when}});
 // owner strategies
 (MM.strats||[]).forEach(function(s){var t=T('ours',s.n,s.line,s.best,s.group,s.mins,s.mats,s.prep,s.run,s.say,s.look,s.slip,s.hands);if(s.card){t.card=s.card;t.cpic=s.cpic||'';t.clip=s.clip||'';t.home=s.home===undefined?1:+s.home;t.card_at=+s.card_at||0}ST.push(t);CATOF[s.n]=s.cat}); /* card fields: see includes/strategy-cards.php */

 // paths
 if(Array.isArray(MM.paths)){PATHS.length=0;MM.paths.forEach(function(p){if(p&&p.s&&p.s.length){p.nopd=1;p.id=p.id||String(p.n||'').toLowerCase().replace(/[^a-z0-9]+/g,'-').replace(/^-|-$/g,'');PATHS.push(p)}})}
 // directory, stats, teams
 MEMBERS.length=0;(MM.directory||[]).forEach(function(m){MEMBERS.push(m)});
 Object.keys(MP).forEach(function(k){delete MP[k]});NOSHARE.length=0;
 var stt=MM.stats||{};Object.keys(stt).forEach(function(n){MP[n]={w:stt[n].w,h:stt[n].h,t:stt[n].t,la:stt[n].la||''};if(!stt[n].sh)NOSHARE.push(n)});
 S.teams=(MM.teams||[]).map(function(t){return t});
 S.teams.forEach(function(t,i){var c0={name:t.name,members:t.members,posts:t.posts};if(t.uids)c0.uids=t.uids;_tj[t.id]=JSON.stringify(c0)});
 Object.keys(SB).forEach(function(k){delete SB[k]});
 // tried from everyone
 S.tried=(MM.triedAll||[]).map(function(x){return x});
 // owner responses
 S.resp=(MM.owner&&MM.owner.resp)||[];
 S.plan=MM.plan||'annual';
 // starting view from address
 var h=location.hash.slice(1);if(h&&h!=='teams'&&h!=='report'&&NAV.some(function(n){return n[0]===h}))S.view=h;
})();
render();
})();
