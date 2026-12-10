/* The Thinking Space: member feedback cards (added Dec 10, 2026). */
(function(){
  'use strict';
  var M=window.MMTSM;
  if(!M||!document.getElementById('app'))return;
  var API=String(M.rest||'/wp-json/mmtsm/v1/').replace(/mmtsm\/v1\/?$/,'mmtsfb/v1/');
  var UID=String(M.uid||'0');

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
  function store(k,v){try{if(v===undefined)return localStorage.getItem(k);localStorage.setItem(k,v);}catch(e){return null;}}

  var S=null;          /* what the server says to show */
  var view=null;       /* the card as it stands in this page view */
  var W={grade:'',hard:'',like:'',wish:''};
  var hearts={};

  /* ---------- quiet finish rates from the progress the app already keeps ---------- */
  function progPayload(){
    var p={},n=0,P=M.prog||{};
    Object.keys(P).forEach(function(k){
      var o=P[k];if(!o||typeof o!=='object')return;
      var d=+o.d||0,mx=+o.max||0,pct=null;
      if(mx>=1000000)pct=100;
      else if(d>0)pct=Math.round(Math.min(1,mx/d)*100);
      if(pct!==null&&n<400){p[k]=pct;n++;}
    });
    return n?p:null;
  }
  function syncProg(force){
    var key='mmtsfb_prog_'+UID,last=+store(key)||0,now=Date.now();
    if(!force&&now-last<6*3600*1000)return;
    var p=progPayload();if(!p)return;
    store(key,String(now));
    call('prog',{p:p},true).catch(function(){store(key,'0');});
  }
  document.addEventListener('visibilitychange',function(){
    if(document.visibilityState!=='hidden')return;
    var key='mmtsfb_progh_'+UID,last=+store(key)||0;
    if(Date.now()-last<30*60*1000)return;
    store(key,String(Date.now()));syncProg(true);
  });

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
    if(view.kind==='swipe'){
      return '<section class="fb-card fb-swipe-wrap" aria-label="Quick question">'+
        '<div class="fb-swipe" tabindex="0">'+
          '<button type="button" class="fb-x fb-skip" aria-label="Skip this one">&times;</button>'+
          '<span class="fb-stamp fb-stamp-y">YES</span><span class="fb-stamp fb-stamp-n">NO</span>'+
          '<p class="fb-kicker">Quick question</p>'+
          '<p class="fb-statement">'+esc(view.t)+'</p>'+
          '<div class="fb-row fb-yn"><button type="button" class="fb-no">&larr; No</button><button type="button" class="fb-yes">Yes &rarr;</button></div>'+
          '<p class="fb-hint">Swipe right for yes, left for no</p>'+
        '</div>'+(view.err?'<p class="fb-err">'+esc(view.err)+'</p>':'')+
      '</section>';
    }
    if(view.kind==='swipe-done'){
      var said=view.a==='y'?'yes':'no',line;
      if(view.n>=5){
        var same=view.a==='y'?view.pct:100-view.pct;
        line='You said '+said+'. So did '+same+'% of Thinking Space members.';
      }else line='You said '+said+'. You\'re one of the first to answer this one.';
      return '<section class="fb-card fb-done"><button type="button" class="fb-x fb-close" aria-label="Close">&times;</button>'+
        '<p class="fb-big">'+esc(line)+'</p><p class="fb-sub">Thank you. Every answer helps me decide what to make next.</p></section>';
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

  /* The card pops up over the page (Home only) instead of pushing content down. */
  var lockPrev=null,doneTimer=null;
  function lock(){if(lockPrev===null){lockPrev=document.documentElement.style.overflow||'';document.documentElement.style.overflow='hidden';}}
  function unlock(){if(lockPrev!==null){document.documentElement.style.overflow=lockPrev;lockPrev=null;}}
  function closeBtn(wrap){return wrap&&(wrap.querySelector('.fb-close,.fb-winclose,.fb-later'));}
  function drawCard(force){
    var app=document.getElementById('app');
    var main=document.querySelector('#app main.v-lobby');
    var wrap=document.querySelector('#app .fb-overlay');
    if(!main||!view){if(wrap)wrap.remove();unlock();return;}
    if(wrap&&!force&&app.contains(wrap)&&wrap.querySelector('.fb-card'))return;
    if(wrap)wrap.remove();
    var node=el(cardHtml());if(!node){unlock();return;}
    wrap=el('<div class="fb-overlay" role="dialog" aria-modal="true"></div>');
    wrap.appendChild(node);
    app.appendChild(wrap);
    lock();
    wrap.addEventListener('click',function(e){
      if(e.target!==wrap)return;
      var b=closeBtn(wrap);if(b&&!wrap.querySelector('.fb-skip'))b.click();
    });
    bindCard(node);
    clearTimeout(doneTimer);
    if(/-done$/.test(view.kind)){
      var v0=view;
      doneTimer=setTimeout(function(){if(view===v0){view=null;drawCard(true);}},3500);
    }
  }
  document.addEventListener('keydown',function(e){
    if(e.key!=='Escape')return;
    var wrap=document.querySelector('#app .fb-overlay');if(!wrap)return;
    var b=wrap.querySelector('.fb-close,.fb-winclose,.fb-later,.fb-skip');if(b)b.click();
  });

  function bindCard(node){
    node.querySelectorAll('.fb-close').forEach(function(b){b.onclick=function(){view=null;drawCard(true);};});
    node.querySelectorAll('.fb-later').forEach(function(b){b.onclick=function(){
      call('later',{}).catch(function(){});
      view=null;drawCard(true);
    };});
    var wc=node.querySelector('.fb-winclose');
    if(wc)wc.onclick=function(){call('winner',{id:S.winner.id}).catch(function(){});view=null;drawCard(true);};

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

    if(view.kind==='swipe'){
      var card=node.querySelector('.fb-swipe');
      var answer=function(a){
        if(view.busy)return;view.busy=true;
        var dir=a==='y'?1:a==='n'?-1:0;
        if(dir){card.style.transition='transform .35s ease, opacity .35s ease';card.style.transform='translateX('+(dir*420)+'px) rotate('+(dir*18)+'deg)';card.style.opacity='0';}
        var sid=view.id;
        call('swipe',{sid:sid,a:a}).then(function(j){
          if(!j||!j.ok)throw j;
          if(a==='x'){view=null;}
          else view={kind:'swipe-done',a:a,pct:j.pct,n:j.n};
          setTimeout(function(){drawCard(true);},dir?300:0);
        }).catch(function(e){
          view={kind:'swipe',id:sid,t:S.swipe.t,err:(e&&e.message)||'That didn\'t save. Please try again.'};drawCard(true);
        });
      };
      node.querySelector('.fb-yes').onclick=function(){answer('y');};
      node.querySelector('.fb-no').onclick=function(){answer('n');};
      node.querySelector('.fb-skip').onclick=function(){answer('x');};
      card.addEventListener('keydown',function(e){if(e.key==='ArrowRight')answer('y');else if(e.key==='ArrowLeft')answer('n');});
      var sx=null,dx=0,pid=null;
      card.addEventListener('pointerdown',function(e){
        if(e.target.closest('button'))return;
        sx=e.clientX;dx=0;pid=e.pointerId;card.setPointerCapture&&card.setPointerCapture(pid);card.style.transition='none';
      });
      card.addEventListener('pointermove',function(e){
        if(sx===null)return;dx=e.clientX-sx;
        card.style.transform='translateX('+dx+'px) rotate('+(dx/20)+'deg)';
        card.classList.toggle('lean-y',dx>40);card.classList.toggle('lean-n',dx<-40);
      });
      var end=function(){
        if(sx===null)return;sx=null;
        card.classList.remove('lean-y','lean-n');
        if(dx>90)answer('y');else if(dx<-90)answer('n');
        else{card.style.transition='transform .2s ease';card.style.transform='';}
      };
      card.addEventListener('pointerup',end);card.addEventListener('pointercancel',end);
    }

    if(view.kind==='vote'){
      node.querySelector('.fb-opts').addEventListener('click',function(e){
        var b=e.target.closest('.fb-opt-btn');if(!b)return;
        var oi=node.querySelector('.fb-other');if(oi)view.o=oi.value;
        view.p=parseInt(b.getAttribute('data-p'),10);view.err='';drawCard(true);
        var o2=document.querySelector('#app .fb-overlay .fb-other');if(o2)o2.focus();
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
    else if(S.show==='swipe'&&S.swipe)view={kind:'swipe',id:S.swipe.id,t:S.swipe.t};
    else if(S.show==='vote'&&S.vote)view={kind:'vote',p:null,o:''};
    else if(S.show==='winner'&&S.winner)view={kind:'winner'};
    mo.observe(document.getElementById('app'),{childList:true,subtree:true,attributes:true,attributeFilter:['src']});
    tick();
  }).catch(function(){});
  syncProg(false);
})();
