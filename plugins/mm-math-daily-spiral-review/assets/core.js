/* Core: shared helpers, builder registry, day assembly. Built from src/lib.js and src/core.js. */
/* Shared helpers for every grade. Plain page globals (this file is not wrapped), loaded first.
   Builder files use them directly. Do not redefine these names in a grade file. */
'use strict';
var INK='#1f2a2b',TEAL='#77cdd0',YEL='#fbea81',PINK='#f7a9b8',PUR='#c9b8f0',GRN='#a8dda0',CORAL='#ed758a';

/* ---------- random helpers (seeded, so the same day always gives the same questions) ---------- */
function rng(seed){var a=seed>>>0;return function(){a=(a+0x6D2B79F5)|0;var t=Math.imul(a^(a>>>15),1|a);t=(t+Math.imul(t^(t>>>7),61|t))^t;return((t^(t>>>14))>>>0)/4294967296;};}
function ri(r,lo,hi){return lo+Math.floor(r()*(hi-lo+1));}
function pick(r,a){return a[Math.floor(r()*a.length)];}
function shuffle(r,a){a=a.slice();for(var i=a.length-1;i>0;i--){var j=Math.floor(r()*(i+1));var t=a[i];a[i]=a[j];a[j]=t;}return a;}

var NAMES=[['Mia','She'],['Sam','He'],['Ben','He'],['Lily','She'],['Ava','She'],['Leo','He'],['Zoe','She'],['Max','He'],['Ella','She'],['Noah','He'],['Jade','She'],['Eli','He']];
var OBJ=['stickers','pencils','crayons','apples','cookies','blocks','books','marbles','shells','buttons','stamps','cards'];
var OBJ2=['cubes','beads','buttons','balls','blocks','flowers'];
var COLORS=['red','blue','green','yellow','purple','orange'];

function freshName(c,not){for(var i=0;i<40;i++){var n=pick(c.r,NAMES);if(!c.names[n[0]]&&n[0]!==not){c.names[n[0]]=1;return n;}}return pick(c.r,NAMES);}
function freshObj(c,list){for(var i=0;i<40;i++){var o=pick(c.r,list);if(!c.objs[o]){c.objs[o]=1;return o;}}return pick(c.r,list);}
function claim(c,nums){for(var i=0;i<nums.length;i++){if(c.used[nums[i]])return false;}for(var j=0;j<nums.length;j++)c.used[nums[j]]=1;return true;}

function numChoices(r,correct,cands,lo,hi){
  var seen={},out=[];seen[correct]=1;
  shuffle(r,cands).forEach(function(x){if(out.length<3&&x>=lo&&x<=hi&&!seen[x]){seen[x]=1;out.push(x);}});
  var d=1;
  while(out.length<3&&d<15){[correct+d,correct-d].forEach(function(x){if(out.length<3&&x>=lo&&x<=hi&&!seen[x]){seen[x]=1;out.push(x);}});d++;}
  var all=shuffle(r,[correct].concat(out));
  return {choices:all.map(String),correct:all.indexOf(correct)};
}
function txtChoices(r,correct,others){
  var seen={},out=[];seen[correct]=1;
  shuffle(r,others).forEach(function(x){if(out.length<3&&!seen[x]){seen[x]=1;out.push(x);}});
  var all=shuffle(r,[correct].concat(out));
  return {choices:all,correct:all.indexOf(correct)};
}

/* ---------- drawing helpers (all pictures are drawn from the numbers, so they are always exact) ---------- */
function circles(n,x,y,perRow,rad,fill,extra){
  var s='',step=rad*2+6;
  for(var i=0;i<n;i++){var cx=x+rad+(i%perRow)*step,cy=y+rad+Math.floor(i/perRow)*step;
    s+='<circle cx="'+cx+'" cy="'+cy+'" r="'+rad+'" fill="'+fill+'" stroke="'+INK+'" stroke-width="3"/>';}
  return {svg:s,w:Math.min(n,perRow)*step,h:Math.ceil(n/perRow)*step};
}
function svgWrap(w,h,inner,maxw){return '<svg viewBox="-5 -5 '+(w+10)+' '+(h+10)+'" width="'+((maxw||w)+10)+'" role="img" aria-hidden="true">'+inner+'</svg>';}
function twoGroups(a,b){
  var A=circles(a,0,0,5,16,TEAL),B=circles(b,A.w+36,0,5,16,YEL);
  var w=A.w+36+B.w,h=Math.max(A.h,B.h);
  return svgWrap(w,h,A.svg+B.svg,Math.min(520,w*1.4));
}
function twoRows(a,b,n1,n2){
  var A=circles(a,0,34,10,13,TEAL),B=circles(b,0,34+A.h+46,10,13,YEL);
  var w=Math.max(A.w,B.w,200),h=34+A.h+46+B.h+4;
  var t='<text x="0" y="24" font-family="Outfit" font-size="22" font-weight="600" fill="'+INK+'">'+n1+'</text><text x="0" y="'+(34+A.h+36)+'" font-family="Outfit" font-size="22" font-weight="600" fill="'+INK+'">'+n2+'</text>';
  return svgWrap(w,h,t+A.svg+B.svg,Math.min(460,w*1.5));
}
function tenFrame(n,x,y,fill){
  var s='',c=44;
  for(var i=0;i<10;i++){var cx=x+(i%5)*c,cy=y+Math.floor(i/5)*c;
    s+='<rect x="'+cx+'" y="'+cy+'" width="'+c+'" height="'+c+'" fill="#fff" stroke="'+INK+'" stroke-width="3"/>';
    if(i<n)s+='<circle cx="'+(cx+c/2)+'" cy="'+(cy+c/2)+'" r="16" fill="'+fill+'" stroke="'+INK+'" stroke-width="3"/>';}
  return s;
}
function barModel(t,p,col1){
  var W=440,wp=Math.round(W*p/t);
  return svgWrap(W+4,150,
   '<text x="'+(W/2)+'" y="30" text-anchor="middle" font-family="Outfit" font-size="30" font-weight="600" fill="'+INK+'">'+t+'</text>'+
   '<rect x="2" y="42" width="'+W+'" height="40" fill="#fff" stroke="'+INK+'" stroke-width="3"/>'+
   '<rect x="2" y="96" width="'+wp+'" height="52" fill="'+col1+'" stroke="'+INK+'" stroke-width="3"/>'+
   '<rect x="'+(2+wp)+'" y="96" width="'+(W-wp)+'" height="52" fill="#fff" stroke="'+INK+'" stroke-width="3" stroke-dasharray="8 6"/>'+
   '<text x="'+(2+wp/2)+'" y="131" text-anchor="middle" font-family="Outfit" font-size="28" font-weight="600" fill="'+INK+'">'+p+'</text>'+
   '<text x="'+(2+wp+(W-wp)/2)+'" y="133" text-anchor="middle" font-family="Outfit" font-size="34" font-weight="600" fill="'+INK+'">?</text>',460);
}
function shapePath(kind,cx,cy,size,rot){
  var pts=[],i,n;
  if(kind==='circle')return '<circle cx="'+cx+'" cy="'+cy+'" r="'+size+'"/>';
  if(kind==='triangle'){n=3;}
  else if(kind==='square'){n=4;}
  else if(kind==='hexagon'){n=6;}
  if(kind==='rectangle'){
    var hw=size*1.35,hh=size*.7,base=[[-hw,-hh],[hw,-hh],[hw,hh],[-hw,hh]],a=rot*Math.PI/180;
    base.forEach(function(p){pts.push((cx+p[0]*Math.cos(a)-p[1]*Math.sin(a)).toFixed(1)+','+(cy+p[0]*Math.sin(a)+p[1]*Math.cos(a)).toFixed(1));});
    return '<polygon points="'+pts.join(' ')+'"/>';
  }
  var start=(kind==='square'?45:-90)+rot;
  for(i=0;i<n;i++){var ang=(start+i*360/n)*Math.PI/180,rad=(kind==='square'?size*1.2:size);
    pts.push((cx+rad*Math.cos(ang)).toFixed(1)+','+(cy+rad*Math.sin(ang)).toFixed(1));}
  return '<polygon points="'+pts.join(' ')+'"/>';
}
function eqHtml(e){
  function part(v){return v===null?'<span class="box"></span>':String(v);}
  return part(e.a)+' '+e.op+' '+part(e.b)+' = '+part(e.res);
}
function eqHolds(e,g){
  var a=e.a===null?g:e.a,b=e.b===null?g:e.b,res=e.res===null?g:e.res;
  return (e.op==='+'?a+b:a-b)===res;
}
function eqKey(e){return [e.a,e.op,e.b,e.res].join('|');}

/* explanations are projected: a hyphen between numbers becomes a true minus sign and a letter x between numbers becomes a times sign */
function mathTypo(t){return typeof t!=='string'?t:t.replace(/([0-9)\]]) - (?=[0-9(\[])/g,'$1 \u2212 ').replace(/([0-9)\]]) x (?=[0-9(\[])/g,'$1 \u00d7 ');}
function qOut(code,role,stem,visual,ch,why,facts,small){
  why=mathTypo(why);
  return {code:code,role:role,stem:stem,visual:visual||'',choices:ch.choices,correct:ch.correct,why:why,facts:facts,small:!!small};
}

/* ---------- base ten blocks (drawn from the numbers) ---------- */
function blocks0(h,t,o){
  /* to scale: a one is a 12 x 12 cube, a ten is 10 cubes in a column (12 x 120), a hundred is 10 x 10 (120 x 120).
     Ones sit apart in columns of 5 so they never read as a short rod. */
  var x=0,s='',i,j,U=12,L=120;
  for(i=0;i<h;i++){
    s+='<rect x="'+x+'" y="0" width="'+L+'" height="'+L+'" fill="'+TEAL+'" stroke="'+INK+'" stroke-width="3"/>';
    for(j=1;j<10;j++){s+='<line x1="'+(x+j*U)+'" y1="0" x2="'+(x+j*U)+'" y2="'+L+'" stroke="'+INK+'" stroke-width="1"/><line x1="'+x+'" y1="'+(j*U)+'" x2="'+(x+L)+'" y2="'+(j*U)+'" stroke="'+INK+'" stroke-width="1"/>';}
    x+=L+14;
  }
  if(h)x+=14;
  for(i=0;i<t;i++){
    if(i&&i%5===0)x+=12;
    s+='<rect x="'+x+'" y="0" width="'+U+'" height="'+L+'" fill="'+YEL+'" stroke="'+INK+'" stroke-width="3"/>';
    for(j=1;j<10;j++)s+='<line x1="'+x+'" y1="'+(j*U)+'" x2="'+(x+U)+'" y2="'+(j*U)+'" stroke="'+INK+'" stroke-width="1"/>';
    x+=U+8;
  }
  if(t)x+=18;
  for(i=0;i<o;i++){
    var col=Math.floor(i/5),k=i%5;
    s+='<rect x="'+(x+col*(U+10))+'" y="'+(L-U-k*(U+10))+'" width="'+U+'" height="'+U+'" fill="'+PINK+'" stroke="'+INK+'" stroke-width="2.5"/>';
  }
  x+=Math.ceil(o/5)*(U+10);
  return {svg:s,w:Math.max(x,20),h:L};
}
function blocks(h,t,o,box){
  if(!h)return blocks0(h,t,o);
  /* to scale: a one is a 12 x 12 cube, a ten is 10 cubes in a column (12 x 120), a hundred is 10 x 10 (120 x 120).
     Ones sit apart in columns of 5 so they never read as a short rod. The layout with the biggest scale in a 640 x 290
     panel is used, so a picture with hundreds fills the panel instead of shrinking: hundreds in one or two rows,
     the tens and ones beside them or below them. */
  var U=12,L=120,i,j;
  function flat(x,y){var q='<rect x="'+x+'" y="'+y+'" width="'+L+'" height="'+L+'" fill="'+TEAL+'" stroke="'+INK+'" stroke-width="3"/>';
    for(var k=1;k<10;k++)q+='<line x1="'+(x+k*U)+'" y1="'+y+'" x2="'+(x+k*U)+'" y2="'+(y+L)+'" stroke="'+INK+'" stroke-width="1"/><line x1="'+x+'" y1="'+(y+k*U)+'" x2="'+(x+L)+'" y2="'+(y+k*U)+'" stroke="'+INK+'" stroke-width="1"/>';return q;}
  function group(x,y){var q='',xx=x;
    for(i=0;i<t;i++){if(i&&i%5===0)xx+=12;
      q+='<rect x="'+xx+'" y="'+y+'" width="'+U+'" height="'+L+'" fill="'+YEL+'" stroke="'+INK+'" stroke-width="3"/>';
      for(j=1;j<10;j++)q+='<line x1="'+xx+'" y1="'+(y+j*U)+'" x2="'+(xx+U)+'" y2="'+(y+j*U)+'" stroke="'+INK+'" stroke-width="1"/>';
      xx+=U+8;}
    if(t)xx+=18;
    for(i=0;i<o;i++){var col=Math.floor(i/5),k=i%5;
      q+='<rect x="'+(xx+col*(U+10))+'" y="'+(y+L-U-k*(U+10))+'" width="'+U+'" height="'+U+'" fill="'+PINK+'" stroke="'+INK+'" stroke-width="2.5"/>';}
    xx+=Math.ceil(o/5)*(U+10);
    return {svg:q,w:Math.max(xx-x-(o?10:(t?8:0)),0)};}
  var BW=box&&box.W||630,BH=box&&box.H||312,G=group(0,0),hasG=(t+o)>0,best=null;
  function cand(w,hh,draw){var sc=Math.min(BW/w,BH/hh);if(!best||sc>best.sc+1e-9)best={sc:sc,w:w,h:hh,draw:draw};}
  var c1=h,Wh1=c1*(L+14)-14,c2=Math.ceil(h/2),Wh2=c2*(L+14)-14;
  /* A: one row of hundreds, tens and ones beside them */
  cand(Wh1+(hasG?14+G.w:0),L,function(){var q='',k;for(k=0;k<h;k++)q+=flat(k*(L+14),0);var g=group(Wh1+14,0);return q+(hasG?g.svg:'');});
  /* B: one row of hundreds, tens and ones below */
  if(hasG)cand(Math.max(Wh1,G.w),2*L+16,function(){var q='',k;for(k=0;k<h;k++)q+=flat(k*(L+14),0);return q+group(0,L+16).svg;});
  /* C: hundreds in two rows, tens and ones beside them */
  if(h>=2)cand(Wh2+(hasG?14+G.w:0),2*L+14,function(){var q='',k;for(k=0;k<h;k++)q+=flat((k%c2)*(L+14),Math.floor(k/c2)*(L+14));return q+(hasG?group(Wh2+14,2*L+14-L).svg:'');});
  return {svg:best.draw(),w:best.w,h:best.h};
}
/* width for svgWrap so a blocks picture fills a 640 x 290 area */
function bfit(b,W,H){W=W||630;H=H||312;return Math.round(Math.min(W,(b.w+10)*H/(b.h+10)));}
function rodsOnly(n){
  var s='',i,j,U=12,L=120,per=20,gap=8;
  for(i=0;i<n;i++){
    var row=Math.floor(i/per),col=i%per,x=col*(U+gap)+Math.floor(col/5)*12,y=row*(L+16);
    s+='<rect x="'+x+'" y="'+y+'" width="'+U+'" height="'+L+'" fill="'+YEL+'" stroke="'+INK+'" stroke-width="3"/>';
    for(j=1;j<10;j++)s+='<line x1="'+x+'" y1="'+(y+j*U)+'" x2="'+(x+U)+'" y2="'+(y+j*U)+'" stroke="'+INK+'" stroke-width="1"/>';
  }
  var cols=Math.min(n,per);
  return {svg:s,w:cols*(U+gap)-gap+Math.floor((cols-1)/5)*12,h:Math.ceil(n/per)*(L+16)-16};
}
function pH(n){return n+(n===1?' hundred':' hundreds');}
function pT(n){return n+(n===1?' ten':' tens');}
function pO(n){return n+(n===1?' one':' ones');}
function hto(h,t,o){return pH(h)+', '+pT(t)+', '+pO(o);}
function uniq(a){var o=[],seen={};a.forEach(function(x){if(!seen[x]){seen[x]=1;o.push(x);}});return o;}
function asRole(fn,code,role){return function(c){var q=fn(c);if(q){q.code=code;q.role=role;}return q;};}

/* ---------- shared Grade 3 helpers (used by Grade 2 and Grade 3 builders) ---------- */
function g3_fit(t,px){return '<span style="font-size:'+px+'px">'+t+'</span>';}
function g3_pad(m){return (m<10?'0':'')+m;}

/* four number choices: wrong ones come from the real mistakes in prim first, then sec; the numbers around the answer are only a last resort */
function g3_numCh(r,correct,prim,sec,lo,hi,fmt){
  var seen={},out=[],d=1;seen[correct]=1;
  function add(x){if(out.length<3&&x>=lo&&x<=hi&&!seen[x]){seen[x]=1;out.push(x);}}
  shuffle(r,prim).forEach(function(x){add(x);});
  shuffle(r,sec).forEach(function(x){add(x);});
  while(out.length<3&&d<30){add(correct+d);add(correct-d);d++;}
  var all=shuffle(r,[correct].concat(out));
  return {choices:all.map(fmt||String),correct:all.indexOf(correct)};
}

/* ---------- shared fraction and Grade 4 helpers (used by Grade 3 review and Grade 4 builders) ---------- */
var g4_UNITS=[['box','boxes','crayons'],['vase','vases','roses'],['plate','plates','cookies'],['row','rows','chairs'],['shelf','shelves','books'],['bag','bags','apples'],['basket','baskets','eggs'],['pack','packs','markers']];
function g4_fmt(n){return n>=1000?String(n).replace(/\B(?=(\d{3})+(?!\d))/g,','):String(n);}
function g4_frac(n,d){return '<span style="display:inline-flex;flex-direction:column;align-items:center;vertical-align:middle;line-height:1.08;margin:0 .1em"><span style="border-bottom:.07em solid currentColor;padding:0 .22em">'+n+'</span><span>'+d+'</span></span>';}

/* fraction pictures: every part is drawn from the numbers, shaded parts are marked data-s="1" */
function g4_pie(cx,cy,rad,d,k){
  var s='',i;
  for(i=0;i<d;i++){
    var a1=(-90+i*360/d)*Math.PI/180,a2=(-90+(i+1)*360/d)*Math.PI/180;
    var x1=cx+rad*Math.cos(a1),y1=cy+rad*Math.sin(a1),x2=cx+rad*Math.cos(a2),y2=cy+rad*Math.sin(a2);
    s+='<path class="part" data-s="'+(i<k?1:0)+'" d="M'+cx+' '+cy+' L'+x1.toFixed(1)+' '+y1.toFixed(1)+' A'+rad+' '+rad+' 0 0 1 '+x2.toFixed(1)+' '+y2.toFixed(1)+' Z" fill="'+(i<k?TEAL:'#fff')+'" stroke="'+INK+'" stroke-width="3" stroke-linejoin="round"/>';
  }
  return s;
}
function g4_fracModel(kind,k,d){
  var s='',i;
  if(kind==='bar'){
    var W=480,H=100,w=W/d;
    for(i=0;i<d;i++)s+='<rect class="part" data-s="'+(i<k?1:0)+'" x="'+(2+i*w).toFixed(1)+'" y="2" width="'+w.toFixed(1)+'" height="'+H+'" fill="'+(i<k?TEAL:'#fff')+'" stroke="'+INK+'" stroke-width="3"/>';
    return svgWrap(W+4,H+4,s,Math.min(560,(W+4)*1.2));
  }
  if(kind==='grid'){
    var cols=d/2,cw=Math.min(120,Math.floor(480/cols)),ch2=90;
    for(i=0;i<d;i++){var rw=Math.floor(i/cols),cl=i%cols;
      s+='<rect class="part" data-s="'+(i<k?1:0)+'" x="'+(2+cl*cw)+'" y="'+(2+rw*ch2)+'" width="'+cw+'" height="'+ch2+'" fill="'+(i<k?TEAL:'#fff')+'" stroke="'+INK+'" stroke-width="3"/>';}
    return svgWrap(cols*cw+4,2*ch2+4,s,Math.min(540,(cols*cw+4)*1.2));
  }
  return svgWrap(214,214,g4_pie(107,107,100,d,k),300);
}

/* ---------- shared place value helpers (used by Grade 4 review and Grade 5 builders) ---------- */
var g5_PN={6:'millions',5:'hundred thousands',4:'ten thousands',3:'thousands',2:'hundreds',1:'tens',0:'ones','-1':'tenths','-2':'hundredths','-3':'thousandths'};
function g5_cm(s){var p=String(s).split('.'),ip=p[0].replace(/\B(?=(\d{3})+(?!\d))/g,',');return p.length>1?ip+'.'+p[1]:ip;}
function g5_shift(s,k){
  var p=String(s).split('.'),ip=p[0],d=ip+(p[1]||''),pt=ip.length+k;
  if(pt<0){d=new Array(-pt+1).join('0')+d;pt=0;}
  if(pt>d.length){d=d+new Array(pt-d.length+1).join('0');}
  var i2=d.slice(0,pt).replace(/^0+(?=.)/,''),dc=d.slice(pt).replace(/0+$/,'');
  if(i2==='')i2='0';
  return dc?i2+'.'+dc:i2;
}
function g5_val(dig,p){return g5_shift(String(dig),p);}
function g5_ch(r,correct,others){
  var seen={},out=[];seen[correct]=1;
  shuffle(r,others).forEach(function(x){if(out.length<3&&!seen[x]){seen[x]=1;out.push(x);}});
  if(out.length<3)return null;
  var all=shuffle(r,[correct].concat(out));
  return {choices:all,correct:all.indexOf(correct)};
}

/* digits from the top place down: W whole digits, D decimal digits */
function g5_gen(r,W,D,distinct){
  for(var t=0;t<80;t++){
    var pool=shuffle(r,[0,1,2,3,4,5,6,7,8,9]),out=[],i;
    for(i=0;i<W+D;i++)out.push({d:distinct?pool[i]:ri(r,0,9),p:W-1-i});
    if(out[0].d===0)continue;
    if(D>0&&out[W+D-1].d===0)continue;
    return out;
  }
  return null;
}
function g5_str(dg){
  var w='',dc='';
  dg.forEach(function(x){if(x.p>=0)w+=x.d;else dc+=x.d;});
  return dc?w+'.'+dc:w;
}

/* equal-part bar for fractions: parts [{n:count,fill,x:crossed count}] */
function g5_bar(d,segs){
  var W=540,pw=W/d,s='',i,idx=0,fill,cr;
  var kind=[];
  segs.forEach(function(sg){for(var q=0;q<sg.n;q++)kind.push({f:sg.f,x:q>=sg.n-(sg.x||0)});});
  for(i=0;i<d;i++){
    var kd=kind[i];fill=kd?kd.f:'#fff';
    s+='<rect x="'+(2+i*pw)+'" y="26" width="'+pw+'" height="86" fill="'+fill+'"'+(kd&&kd.x?' fill-opacity=".18"':'')+' stroke="'+INK+'" stroke-width="3"/>';   /* an X part has its shading erased, so its colour is only a faint ghost */
    if(kd&&kd.x)s+='<line x1="'+(2+i*pw+10)+'" y1="38" x2="'+(2+i*pw+pw-10)+'" y2="100" stroke="'+INK+'" stroke-width="5" stroke-linecap="round"/><line x1="'+(2+i*pw+pw-10)+'" y1="38" x2="'+(2+i*pw+10)+'" y2="100" stroke="'+INK+'" stroke-width="5" stroke-linecap="round"/>';
  }
  return svgWrap(W+4,120,s,560);
}
/* one question about the value of one digit (Grade 5 with decimals, Grade 4 review without) */
function g5_valQ(c,dec,code,role,tn){
  var r=c.r;
  for(var t=0;t<300;t++){
    var W=dec?ri(r,1,3):ri(r,4,6),D=dec?ri(r,1,3):0;
    var dg=g5_gen(r,W,D,true);if(!dg)continue;
    var nz=dg.filter(function(x){return x.d!==0&&x.p<=(dec?3:4);});if(!nz.length)continue;
    var tg=pick(r,nz),n=g5_str(dg),minP=dec?-3:0;
    var cands=[];
    [tg.p+1,tg.p+2,tg.p-1,tg.p-2,tg.p+3].forEach(function(q){if(q>=minP&&q<=5&&q!==tg.p)cands.push(g5_cm(g5_val(tg.d,q)));});
    if(tg.p!==0)cands.push(String(tg.d));
    var correct=g5_cm(g5_val(tg.d,tg.p));
    var ch=g5_ch(r,correct,cands);if(!ch)continue;
    if(!claim(c,[n,tg.d]))continue;
    return qOut(code,role,'What is the value of the '+tg.d+' in '+g5_cm(n)+'?','',ch,tg.d+' in the '+g5_PN[tg.p]+' place = '+correct,{t:tn,n:n,dig:tg.d});
  }
  return null;
}


/* Core: builder registry, day assembly, placeholders, missing list and test hooks.
   Loaded after lib.js and before the grade files. The grade files only call MDSR.B / MDSR.reg;
   everything that needs the day map (MDSR_DAYS) is lazy and runs after all scripts have loaded. */
(function(){
'use strict';
var M=window.MDSR={B:{},ids:[],legacy:{}};
var GR=window.MDSR_GRADE||1;
M.GR=GR;
M.testMode=!!window.MDSR_TESTMODE||/[?&]test=1(&|$)/.test(String(window.location&&window.location.search));

/* ---------- registry ----------
   Legacy Week 1 builders keep their old names (B.T1, B.G3N1a, B['K.CC.2'] ...).
   Everything new is registered under an id made from (grade, standard, type number):
   G3_3OA5_t2 = Grade 3, standard 3.OA.5, type 2 in the Question Types sheet. Kindergarten is K_KCC2_t1. */
var ID_RE=/^(G[1-5]|K)_[A-Za-z0-9]+_t[0-9]+$/;
M.reg=function(id,fn){
  if(!ID_RE.test(id))throw new Error('bad builder id '+id+' (want G3_3OA5_t2 style)');
  if(typeof fn!=='function')throw new Error('builder '+id+' is not a function');
  if(M.B[id])throw new Error('duplicate builder id '+id);
  M.B[id]=fn;M.ids.push(id);
};

/* ---------- resolving a map entry to a builder ----------
   Prior grade review ids look like P_G2_2NBT1_t3: they use the builder of that id from the prior grade file. */
function resolveId(id){
  if(!id)return null;
  if(M.B[id])return M.B[id];
  if(id.indexOf('P_')===0&&M.B[id.slice(2)])return M.B[id.slice(2)];
  return null;
}
/* the builder name for day d slot i: Week 1 (days 1 to 5) always uses the verified hand written builders */
function builderFor(d,i){
  var W1=window.MDSR_W1;
  if(d<=5&&W1&&W1[d-1]&&M.B[W1[d-1][i]])return {fn:M.B[W1[d-1][i]],legacy:true,id:W1[d-1][i]};
  var e=entry(d,i);
  return {fn:resolveId(e.b),legacy:false,id:e.b};
}
function entry(d,i){var D=window.MDSR_DAYS;if(!D||!D[d-1]||!D[d-1][i])throw new Error('no map entry for day '+d+' slot '+(i+1));return D[d-1][i];}
M.entry=entry;
M.builderFor=builderFor;
M.dayReady=function(d){for(var i=0;i<5;i++){if(!builderFor(d,i).fn)return false;}return true;};
M.dayMissing=function(d){var o=[];for(var i=0;i<5;i++){var b=builderFor(d,i);if(!b.fn)o.push(b.id);}return o;};

/* ---------- placeholder (test mode only) ---------- */
function placeholder(d,i,e){
  var T=(window.MDSR_TYPES||{})[e.b]||[e.code,''];
  var roleTxt={new:'new this week',r:'review of an earlier standard this year',p:'prior grade review'}[e.role]||e.role;
  return {code:e.code,role:e.role,placeholder:true,
    stem:'Not built yet: '+e.b,
    visual:'<div style="text-align:center;font-size:24px;line-height:1.35;color:#c23b55;font-weight:600;padding:8px">NO BUILDER FOR THIS SLOT<br><span style="color:#1f2a2b;font-weight:500">'+e.code+' ('+roleTxt+')</span><br><span style="color:#1f2a2b;font-weight:400;font-size:20px">'+String(T[1]||'').replace(/&/g,'&amp;').replace(/</g,'&lt;')+'</span></div>',
    choices:['Placeholder A','Placeholder B','Placeholder C','Placeholder D'],correct:0,
    why:'Placeholder only, nothing is built for '+e.b,facts:{t:'PLACEHOLDER',id:e.b},small:true};
}

/* ---------- one day (stable: seeded on the day number d, 1 to 150) ----------
   The seed formula is the one the Week 1 builders were verified with and must not change.
   Days 1 to 5 draw all five slots from one random stream, exactly as before.
   Days 6 to 150 give every slot its own stream, so adding or fixing one builder never reshuffles the other four questions of that day. */
function buildDay(d){
  for(var att=0;att<400;att++){
    var base=d*100003+att*7919+GR*31;
    var c={r:rng(base),used:{},names:{},objs:{}},qs=[],ok=true;
    for(var i=0;i<5;i++){
      var b=builderFor(d,i),e=entry(d,i),q;
      if(!b.fn){
        if(!M.testMode)throw new Error('day '+d+' is not ready: no builder for '+e.b);
        q=placeholder(d,i,e);
      }else{
        if(d>5)c.r=rng(base+(i+1)*104729);
        q=b.fn(c);
        if(!q){ok=false;break;}
        if(d>5){q.code=e.code;q.role=e.role;}
      }
      q.id='d'+d+'q'+(i+1);
      qs.push(q);
    }
    if(ok&&d>5&&repeatsRecent(d,qs,att<200))ok=false;
    if(ok)return qs;
  }
  throw new Error('could not build day '+d);
}
/* no question may repeat within the 10 days before it or twice in one day: first try to avoid the same stem with the same answer, then at least an identical question */
function qKey(q,near){return near?String(q.stem)+'|'+String(q.choices[q.correct]):String(q.stem)+'|'+String(q.visual||'')+'|'+q.choices.slice().sort().join('|');}
function repeatsRecent(d,qs,near){
  var seen={},k,i,j,p;
  for(i=0;i<qs.length;i++){k=qKey(qs[i],near);if(seen[k])return true;seen[k]=1;}
  for(j=Math.max(1,d-10);j<d;j++){
    try{p=dayQs(j);}catch(e){continue;}
    for(i=0;i<p.length;i++){if(!p[i].placeholder&&seen[qKey(p[i],near)])return true;}
  }
  return false;
}
var CACHE={};
function dayQs(d){if(!CACHE[d])CACHE[d]=buildDay(d);return CACHE[d];}
M.dayQs=dayQs;M.buildDay=buildDay;

/* ---------- missing builders ---------- */
M.computeMissing=function(){
  var seen={},out=[],D=window.MDSR_DAYS||[],T=window.MDSR_TYPES||{};
  for(var d=1;d<=D.length;d++){for(var i=0;i<5;i++){
    var b=builderFor(d,i);if(b.fn)continue;var e=entry(d,i);
    if(seen[e.b]){seen[e.b].uses++;continue;}
    var t=T[e.b]||[e.code,''];
    seen[e.b]={id:e.b,std:e.code,type:t[1],role:e.role,day:d,uses:1};out.push(seen[e.b]);
  }}
  return out;
};
M.init=function(){window.MDSR_MISSING=M.computeMissing();};

/* ---------- hooks for the checker ---------- */
M.buildOne=function(id,seed){
  var fn=M.B[id];if(!fn)throw new Error('no builder '+id);
  var c={r:rng(seed*100003+GR*31),used:{},names:{},objs:{}};
  return fn(c);
};
window.MDSR_TEST={dayQs:dayQs,eqHolds:eqHolds,buildOne:M.buildOne,MDSR:M};
})();
