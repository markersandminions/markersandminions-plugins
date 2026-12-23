/* The Thinking Space: member feedback cards (added Dec 10, 2026). */
(function(){
  'use strict';
  var M=window.MMTSM;
  if(!M||!document.getElementById('app'))return;
  var API=String(M.rest||'/wp-json/mmtsm/v1/').replace(/mmtsm\/v1\/?$/,'mmtsfb/v1/');

  function call(path,body,keep){
    var o={method:body?'POST':'GET',credentials:'same-origin',headers:{'X-WP-Nonce':M.nonce||''}};
    if(body){o.headers['Content-Type']='application/json';o.body=JSON.stringify(body);}
    if(keep)o.keepalive=true;
    return fetch(API+path,o).then(function(r){
      return r.json().catch(function(){return {};}).then(function(j){if(!r.ok)throw j;return j;});
    });
  }
  function esc(s){return String(s==null?'':s).replace(/[&<>"']/g,function(c){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c];});}
  function el(html){var d=document.createElement('div');d.innerHTML=html.trim();return d.firstChild;}

  var S=null;          /* what the server says to show */
  var view=null;       /* the card as it stands in this page view */
  var W={grade:'',hard:'',like:'',wish:''};
  var hearts={};

  /* ---------- cards on Home ---------- */
  function chips(name,list,cur){
    return '<div class="fb-chips" data-f="'+name+'">'+list.map(function(o){
      var lab=(name==='grade'&&o!=='More than one')?(o==='K'?'K':o):o;
      return '<button type="button" class="fb-chip'+(cur===o?' on':'')+'" data-v="'+esc(o)+'" aria-pressed="'+(cur===o)+'">'+esc(lab)+'</button>';
    }).join('')+'</div>';
  }

  function cardHtml(){
    if(!view)return '';
    if(view.kind==='welcome'){
      var c=S.welcome;
      /* Closed at first: one line and a button, so it stays small on Home. */
      if(!view.open)return '<section class="fb-card fb-welcome fb-mini" aria-label="Help me make this yours"><div><h3>Help me make this yours</h3>'+
        '<p class="fb-sub">Three quick taps, and I\'ll make more of what you actually need.</p></div>'+
        '<div class="fb-row"><button type="button" class="fb-send fb-openit">Answer three questions</button><button type="button" class="fb-link fb-later">Not now</button></div></section>';
      return '<section class="fb-card fb-welcome" aria-label="Help me make this yours">'+
        '<button type="button" class="fb-x fb-later" aria-label="Not now">&times;</button>'+
        '<h3>Help me make this yours</h3>'+
        '<p class="fb-sub">I\'d rather make what you actually need than guess. Three quick taps and you\'re done.</p>'+
        '<p class="fb-q">What grade are you teaching this year?</p>'+chips('grade',c.grade,W.grade)+
        '<p class="fb-q">What\'s taking the most out of you right now?</p>'+chips('hard',c.hard,W.hard)+
        '<p class="fb-q">How do you like your PD?</p>'+chips('like',c.like,W.like)+
        '<p class="fb-q">Anything you wish I\'d make? <span class="fb-opt">(optional)</span></p>'+
        '<textarea class="fb-wish" rows="2" maxlength="1000" placeholder="A topic, a printable, a question you keep running into...">'+esc(W.wish)+'</textarea>'+
        '<div class="fb-row"><button type="button" class="fb-send"'+((W.grade||W.hard||W.like)?'':' disabled')+'>Send</button>'+
        '<button type="button" class="fb-link fb-later">Not now</button></div>'+
        (view.err?'<p class="fb-err">'+esc(view.err)+'</p>':'')+
      '</section>';
    }
    if(view.kind==='welcome-done'){
      return '<section class="fb-card fb-done"><button type="button" class="fb-x fb-close" aria-label="Close">&times;</button>'+
        '<p class="fb-big">Thank you! This is exactly what I\'ll use to plan what comes next.</p></section>';
    }
    if(view.kind==='vote'){
      var v=S.vote;
      return '<section class="fb-card fb-vote" aria-label="Vote">'+
        '<button type="button" class="fb-x fb-later" aria-label="Not now">&times;</button>'+
        '<h3>'+esc(v.q)+'</h3><p class="fb-sub">Pick one and I\'ll make the winner this month.</p>'+
        '<div class="fb-opts">'+v.opts.map(function(o,i){return '<button type="button" class="fb-opt-btn'+(view.p===i?' on':'')+'" data-p="'+i+'">'+esc(o)+'</button>';}).join('')+
        '<button type="button" class="fb-opt-btn'+(view.p===-1?' on':'')+'" data-p="-1">Something else</button></div>'+
        (view.p===-1?'<input type="text" class="fb-other" maxlength="300" placeholder="What would you like me to make?" value="'+esc(view.o||'')+'">':'')+
        '<div class="fb-row"><button type="button" class="fb-send"'+(view.p===undefined||view.p===null?' disabled':'')+'>Send my vote</button></div>'+
        (view.err?'<p class="fb-err">'+esc(view.err)+'</p>':'')+
      '</section>';
    }
    if(view.kind==='vote-done'){
      return '<section class="fb-card fb-done"><button type="button" class="fb-x fb-close" aria-label="Close">&times;</button>'+
        '<p class="fb-big">Thanks! I\'ll share the winner on Home next week.</p></section>';
    }
    if(view.kind==='winner'){
      return '<section class="fb-card fb-winner"><button type="button" class="fb-x fb-winclose" aria-label="Close">&times;</button>'+
        '<p class="fb-kicker">The vote is in</p><p class="fb-big">'+esc(S.winner.t)+' won, and I\'m making it now.</p>'+
        (S.winner.mine?'<span class="fb-tag">You picked this</span>':'')+'</section>';
    }
    return '';
  }

  /* The card sits in its own spot on Home, under the printables, so it never covers the page (0.28.0). */
  var doneTimer=null;
  function drawCard(force){
    var slot=document.querySelector('#app main.v-lobby #fb-slot');if(!slot)return;
    if(!view){if(slot.firstChild)slot.textContent='';return;}
    if(slot.firstChild&&!force)return;
    var node=el(cardHtml());slot.textContent='';if(!node)return;
    slot.appendChild(node);
    bindCard(node);
    clearTimeout(doneTimer);
    if(/-done$/.test(view.kind)){
      var v0=view;
      doneTimer=setTimeout(function(){if(view===v0){view=null;drawCard(true);}},6000);
    }
  }

  function bindCard(node){
    node.querySelectorAll('.fb-close').forEach(function(b){b.onclick=function(){view=null;drawCard(true);};});
    node.querySelectorAll('.fb-later').forEach(function(b){b.onclick=function(){
      call('later',{k:view?view.kind:''}).catch(function(){});
      view=null;drawCard(true);
    };});
    var wc=node.querySelector('.fb-winclose');
    if(wc)wc.onclick=function(){call('winner',{id:S.winner.id}).catch(function(){});view=null;drawCard(true);};

    var op=node.querySelector('.fb-openit');if(op){op.onclick=function(){view.open=1;drawCard(true);};return;}
    if(view.kind==='welcome'){
      node.querySelectorAll('.fb-chips').forEach(function(g){
        g.addEventListener('click',function(e){
          var b=e.target.closest('.fb-chip');if(!b)return;
          var f=g.getAttribute('data-f'),v=b.getAttribute('data-v');
          W[f]=(W[f]===v)?'':v;
          W.wish=node.querySelector('.fb-wish').value;
          drawCard(true);
        });
      });
      var ta=node.querySelector('.fb-wish');ta.oninput=function(){W.wish=ta.value;};
      var send=node.querySelector('.fb-send');
      send.onclick=function(){
        send.disabled=true;send.textContent='Sending...';
        W.wish=ta.value;
        call('welcome',W).then(function(j){
          if(!j||!j.ok)throw j;view={kind:'welcome-done'};drawCard(true);
        }).catch(function(e){view.err=(e&&e.message)||'That didn\'t save. Please try again.';drawCard(true);});
      };
    }

    if(view.kind==='vote'){
      node.querySelector('.fb-opts').addEventListener('click',function(e){
        var b=e.target.closest('.fb-opt-btn');if(!b)return;
        var oi=node.querySelector('.fb-other');if(oi)view.o=oi.value;
        view.p=parseInt(b.getAttribute('data-p'),10);view.err='';drawCard(true);
        var o2=document.querySelector('#app #fb-slot .fb-other');if(o2)o2.focus();
      });
      var oi=node.querySelector('.fb-other');if(oi)oi.oninput=function(){view.o=oi.value;};
      var sb=node.querySelector('.fb-send');
      sb.onclick=function(){
        if(view.p===-1&&!(view.o||'').trim()){view.err='Tell me what you would like, then send.';drawCard(true);return;}
        sb.disabled=true;sb.textContent='Sending...';
        call('vote',{id:S.vote.id,p:view.p,o:view.o||''}).then(function(j){
          if(!j||!j.ok)throw j;view={kind:'vote-done'};drawCard(true);
        }).catch(function(e){view.err=(e&&e.message)||'That didn\'t save. Please try again.';drawCard(true);});
      };
    }
  }

  /* ---------- the swipe pop-up: photo cards, right for yes, left for no ---------- */
  var PICS=['2026/10/toluca-rivers.webp','2026/12/build-a-sentence-reasons.jpg','2026/12/toluca-shared-writing-brainstorm.jpg','2026/12/base-ten-blocks-place-value.jpg'];
  function openDeck(){
    if(document.getElementById('fbdeck')||!document.querySelector('#app main.v-lobby')||document.querySelector('#app .qm'))return;
    var L=S.deck.slice(),at=0,busy=false,bad=false,last=null,waits=[],back=document.activeElement;
    var off=Math.floor(Date.now()/864e5)%PICS.length;
    var box=el('<div id="fbdeck" tabindex="-1" role="dialog" aria-modal="true" aria-label="Quick questions"><div class="fd-in"><div class="fd-top"><span class="fd-n"></span><button type="button" class="fd-x" aria-label="Close">&times;</button></div><div class="fd-stack"></div><div class="fd-btns"><button type="button" class="fd-no" aria-label="No"><svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button><button type="button" class="fd-yes" aria-label="Yes"><svg width="30" height="30" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 20.5S3.5 15.4 3.5 9.3A4.6 4.6 0 0 1 12 6.8a4.6 4.6 0 0 1 8.5 2.5c0 6.1-8.5 11.2-8.5 11.2z"/></svg></button></div><p class="fd-hint"><span class="fd-touch">Swipe right for yes, left for no</span><span class="fd-mouse">Tap the heart for yes or the X for no</span></p><button type="button" class="fd-skip">Skip this one</button></div></div>');
    var stack=box.querySelector('.fd-stack'),cards=L.map(function(q,i){
      var c=el('<div class="fd-card c'+((off+i)%3)+'"><div class="fd-pic"><img src="/wp-content/uploads/'+PICS[(off+i)%PICS.length]+'" alt="" draggable="false"></div><span class="fd-st y">YES</span><span class="fd-st n">NO</span><p>'+esc(q.t)+'</p></div>');
      stack.insertBefore(c,stack.firstChild);drag(c);return c;});
    var oldOv=document.documentElement.style.overflow;document.documentElement.style.overflow='hidden';
    document.body.appendChild(box);place();
    box.focus({preventScroll:true}); /* the pop-up itself, so neither answer looks picked already */
    function place(){
      cards.forEach(function(c,i){var d=i-at;if(d<0)return;c.style.transform='translateY('+Math.min(d,2)*22+'px) scale('+(1-Math.min(d,2)*.06)+')';c.setAttribute('aria-hidden',d?'true':'false');});
      box.querySelector('.fd-n').textContent=(at+1)+' of '+L.length;
    }
    function shut(){
      document.documentElement.style.overflow=oldOv;document.removeEventListener('keydown',keys);box.remove();
      if(back&&back.focus)try{back.focus({preventScroll:true});}catch(e){}
    }
    function save(id,a){
      var go=function(){return call('swipe',{sid:id,a:a},true).then(function(j){if(!j||!j.ok)throw j;return j;});};
      waits.push(go().catch(go).then(function(j){last=j;},function(){bad=true;}));
    }
    function answer(a){
      if(busy||at>=L.length)return;busy=true;
      var c=cards[at],s=a==='y'?1:-1;save(L[at].id,a);
      if(a!=='x')c.classList.add(a==='y'?'ly':'ln');c.style.transition='transform .38s ease-in, opacity .38s ease-in';
      c.style.transform=a==='x'?'translateY(-40%) scale(.9)':'translate('+(s*130)+'%,-6%) rotate('+(s*22)+'deg)';c.style.opacity='0';
      at++;
      setTimeout(function(){c.style.visibility='hidden';busy=false;if(at<L.length)place();else done();},260);
      if(at<L.length)place();
    }
    function done(){
      box.classList.add('is-done');
      Promise.all(waits).then(function(){
        var big='Thank you!',sub='Your answers help me decide what to make next.';
        if(bad)sub='One of those didn\'t save, so I\'ll ask it again another day.';
        else if(last&&last.a!=='x'&&last.n>=5){var p=last.a==='y'?last.pct:100-last.pct;sub=p+'% of members said the same as you on that last one.';}
        stack.innerHTML='<div class="fd-card fd-end" role="status"><p>'+big+'</p><span>'+sub+'</span></div>';
        setTimeout(function(){if(box.parentNode)shut();},bad?4500:2800);
      });
    }
    function drag(c){
      var x0=null,y0=0,dx=0,t0=0;
      c.addEventListener('pointerdown',function(e){if(busy||c!==cards[at])return;x0=e.clientX;y0=e.clientY;dx=0;t0=Date.now();try{c.setPointerCapture(e.pointerId);}catch(x){}c.style.transition='none';});
      c.addEventListener('pointermove',function(e){if(x0===null)return;dx=e.clientX-x0;c.style.transform='translate('+dx+'px,'+(e.clientY-y0)*.25+'px) rotate('+dx/16+'deg)';c.classList.toggle('ly',dx>35);c.classList.toggle('ln',dx<-35);});
      var up=function(e){if(x0===null)return;x0=null;var fast=Math.abs(dx)/Math.max(1,Date.now()-t0)>.5&&Math.abs(dx)>35;
        if(e.type!=='pointercancel'&&(Math.abs(dx)>85||fast)){answer(dx>0?'y':'n');return;}
        c.classList.remove('ly','ln');c.style.transition='transform .25s ease';c.style.transform='';};
      c.addEventListener('pointerup',up);c.addEventListener('pointercancel',up);
    }
    function close(){if(at<L.length)call('later',{k:'deck'}).catch(function(){});shut();}
    function keys(e){
      if(e.key==='Escape')close();else if(e.key==='ArrowRight')answer('y');else if(e.key==='ArrowLeft')answer('n');
      else if(e.key==='Tab'){var f=[].filter.call(box.querySelectorAll('button'),function(b){return b.offsetParent;});if(!f.length)return;var i=f.indexOf(document.activeElement);e.preventDefault();f[(i+(e.shiftKey?-1:1)+f.length)%f.length].focus();}
    }
    document.addEventListener('keydown',keys);
    box.querySelector('.fd-yes').onclick=function(){answer('y');};
    box.querySelector('.fd-no').onclick=function(){answer('n');};
    box.querySelector('.fd-skip').onclick=function(){answer('x');};
    box.querySelector('.fd-x').onclick=close;
    box.addEventListener('click',function(e){if(e.target===box)close();});
  }

  /* ---------- "More like this" heart under each video ---------- */
  var guidMap=null;
  function keyForSrc(src){
    var m=/embed\/\d+\/([0-9a-f-]{36})/i.exec(src||'');if(!m)return null;
    if(!guidMap){
      guidMap={};var V=M.videos||{};
      Object.keys(V).forEach(function(k){var g=/([0-9a-f]{8}-[0-9a-f-]{27})/i.exec(String(V[k]));if(g)guidMap[g[1].toLowerCase()]=k;});
    }
    return guidMap[m[1].toLowerCase()]||null;
  }
  function titleFor(k){
    var C=M.catalog||{},t='';
    (C.groups||[]).forEach(function(g){(g.items||[]).forEach(function(it){if(it.k===k)t=it.t;});});
    if(!t&&C.course&&C.course.mods)C.course.mods.forEach(function(md){(md.l||[]).forEach(function(it){if(it.k===k)t=it.t;});});
    return t;
  }
  function drawHearts(){
    if(!S||!S.can)return;
    document.querySelectorAll('#app iframe[src*="mediadelivery.net/embed"]').forEach(function(ifr){
      var k=keyForSrc(ifr.getAttribute('src'));
      var host=ifr.closest('#player')||ifr.closest('.player')||ifr.parentElement;
      if(!host||!host.parentNode)return;
      var row=host.nextElementSibling;
      if(!row||!row.classList.contains('fb-heart-row')){
        if(!k)return;
        row=el('<div class="fb-heart-row"><button type="button" class="fb-heart" aria-pressed="false"><span class="fb-h">&#9825;</span> More like this</button></div>');
        host.parentNode.insertBefore(row,host.nextSibling);
        row.querySelector('.fb-heart').onclick=function(){toggleHeart(row);};
      }
      if(!k){row.remove();return;}
      row.setAttribute('data-k',k);
      var on=!!hearts[k],b=row.querySelector('.fb-heart');
      if(b.getAttribute('aria-pressed')!==String(on)){
        b.setAttribute('aria-pressed',String(on));b.classList.toggle('on',on);
        b.querySelector('.fb-h').innerHTML=on?'&#9829;':'&#9825;';
      }
    });
  }
  function toggleHeart(row){
    var k=row.getAttribute('data-k');if(!k)return;
    var on=!hearts[k];
    if(on)hearts[k]=1;else delete hearts[k];
    drawHearts();
    call('heart',{k:k,on:on,title:titleFor(k)}).then(function(j){
      if(!j||!j.ok)throw j;
      if(j.on)hearts[k]=1;else delete hearts[k];drawHearts();
    }).catch(function(){
      if(on)delete hearts[k];else hearts[k]=1;drawHearts();
    });
  }

  /* ---------- keep our pieces in place as the app redraws ---------- */
  var pending=false;
  function tick(){pending=false;drawCard(false);drawHearts();}
  var mo=new MutationObserver(function(){if(!pending){pending=true;requestAnimationFrame(tick);}});

  call('me').then(function(j){
    S=j||{};
    (S.hearts||[]).forEach(function(k){hearts[k]=1;});
    if(S.show==='welcome')view={kind:'welcome'};
    else if(S.show==='vote'&&S.vote)view={kind:'vote',p:null,o:''};
    else if(S.show==='winner'&&S.winner)view={kind:'winner'};
    mo.observe(document.getElementById('app'),{childList:true,subtree:true,attributes:true,attributeFilter:['src']});
    tick();
    if(S.deck&&S.deck.length)setTimeout(openDeck,1200);
  }).catch(function(){});
})();
