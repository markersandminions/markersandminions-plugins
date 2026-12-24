/* MM Teacher Hub: the something-to-do in each room, and the teacher who walks you there (v0.2.0). */
window.mmthPlay = (function () {
  var calm = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
  var live = []; // timers to stop when a room closes

  function esc(s) {
    return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }
  function on(el, sel, fn) {
    el.addEventListener('click', function (e) {
      var b = e.target.closest ? e.target.closest(sel) : null;
      if (b && el.contains(b)) fn(b, e);
    });
  }
  function every(ms, fn) { var t = setInterval(fn, ms); live.push(function () { clearInterval(t); }); return t; }
  function later(ms, fn) { var t = setTimeout(fn, calm ? 0 : ms); live.push(function () { clearTimeout(t); }); return t; }
  function stop() { live.forEach(function (f) { f(); }); live = []; }
  function shuffle(a) { for (var i = a.length - 1; i > 0; i--) { var j = Math.floor(Math.random() * (i + 1)), t = a[i]; a[i] = a[j]; a[j] = t; } return a; }
  function head(t, s) { return '<div class="mp-h"><b>' + t + '</b>' + (s ? '<span>' + s + '</span>' : '') + '</div>'; }

  var play = {};

  /* Library: the real list for a grade and unit, from the same finder as the shop. */
  play.library = function (el, r, ctx) {
    var st = { g: '', u: '' }, cache = {};
    var nums = function (n, k) { var h = ''; for (var i = 1; i <= n; i++) h += '<button type="button" class="mp-n" data-' + k + '="' + i + '">' + i + '</button>'; return h; };
    el.innerHTML = head('See what&rsquo;s on the shelf', 'Pick your grade and Benchmark Advance unit.') +
      '<div class="mp-row"><em>Grade</em>' + nums(5, 'g') + '</div><div class="mp-row"><em>Unit</em>' + nums(10, 'u') + '</div>' +
      '<div class="mp-shelf" aria-live="polite"><div class="mp-books"></div></div><div class="mp-after"></div>';
    var cols = ['#397E83', '#ED758A', '#E9A23B', '#145252', '#5E9A5D', '#B4566F', '#4F9DA1'];
    function draw(d) {
      var seen = {}, list = [];
      ((d.units || {})[st.u] || []).concat(d.year || []).forEach(function (i) { var t = String(i.t).replace(/&amp;/g, '&'); if (!seen[t]) { seen[t] = 1; list.push(t); } });
      el.querySelector('.mp-books').innerHTML = list.slice(0, 9).map(function (t, i) {
        return '<span class="mp-book" style="background:' + cols[i % cols.length] + ';animation-delay:' + (calm ? 0 : i * 70) + 'ms">' + esc(t) + '</span>';
      }).join('') || '<p class="mp-note">Nothing is on this shelf yet.</p>';
      el.querySelector('.mp-after').innerHTML = (list.length > 9 ? '<p class="mp-note">And ' + (list.length - 9) + ' more for this unit.</p>' : '') +
        (ctx.sub ? '' : '<a class="mp-link" href="/shop/?grade=' + st.g + '&unit=' + st.u + '">See Grade ' + st.g + ', Unit ' + st.u + ' in the shop &rarr;</a>');
    }
    function go() {
      if (!st.g || !st.u) return;
      if (cache[st.g]) { draw(cache[st.g]); return; }
      el.querySelector('.mp-books').innerHTML = '<p class="mp-note">Checking the shelf...</p>';
      var g = st.g;
      fetch(ctx.ajax + '?action=mmmd_finder&g=' + g).then(function (x) { return x.json(); }).then(function (x) {
        if (!x || !x.success) throw 0;
        cache[g] = x.data; if (st.g === g) draw(x.data);
      }).catch(function () { el.querySelector('.mp-books').innerHTML = '<p class="mp-note">The shelf didn&rsquo;t load. Try that again.</p>'; });
    }
    on(el, '.mp-n', function (b) {
      var k = b.hasAttribute('data-g') ? 'g' : 'u'; st[k] = b.getAttribute('data-' + k);
      el.querySelectorAll('[data-' + k + ']').forEach(function (x) { x.classList.toggle('on', x === b); x.setAttribute('aria-pressed', x === b); });
      go();
    });
    var pre = parseInt(ctx.grade, 10); if (pre >= 1 && pre <= 5) el.querySelector('[data-g="' + pre + '"]').click();
  };

  /* Copy Room: one center, three levels, out of the copier. */
  play.copy = function (el) {
    var box = function (a) { return '<div class="mp-bx">' + a.map(function (x) { return '<i>' + x + '</i>'; }).join('') + '</div>'; };
    var L = [
      ['Needs support', '<p>rain</p>' + box(['r', 'ai', 'n']) + '<p>play</p>' + box(['p', 'l', 'ay']) + '<small>Sound dots and a spelling bank</small>'],
      ['On track', '<p>train</p>' + box(['', '', '', '']) + '<p>stay</p>' + box(['', '', '']) + '<p>paint</p>' + box(['', '', '', ''])],
      ['Ready for more', '<p>explain</p><u></u><p>holiday</p><u></u><p>remain</p><u></u><small>Students draw their own boxes</small>']
    ];
    var cur = 0, busy = false;
    el.innerHTML = head('Print one center at three levels', 'Pick a level, then press print.') +
      '<div class="mp-tabs">' + L.map(function (l, i) { return '<button type="button" class="mp-t" data-i="' + i + '">' + l[0] + '</button>'; }).join('') + '</div>' +
      '<div class="mp-copier"><div class="mp-lid"><i></i><button type="button" class="mp-print">Print</button></div><div class="mp-slot"><div class="mp-sheet"></div></div></div>' +
      '<p class="mp-note" aria-live="polite">Every level has the same title and look, so nobody can tell whose is whose.</p>';
    var sheet = el.querySelector('.mp-sheet');
    function set(i) {
      cur = i;
      el.querySelectorAll('.mp-t').forEach(function (b, n) { b.classList.toggle('on', n === i); b.setAttribute('aria-pressed', n === i); });
      sheet.innerHTML = '<b>Map the Sounds</b><span>Long a teams: ai, ay</span>' + L[i][1];
    }
    function print() {
      if (busy) return; busy = true;
      el.querySelector('.mp-lid').classList.add('go'); sheet.classList.remove('out'); void sheet.offsetWidth; sheet.classList.add('out');
      later(1100, function () { busy = false; el.querySelector('.mp-lid').classList.remove('go'); });
    }
    on(el, '.mp-t', function (b) { set(+b.getAttribute('data-i')); busy = false; print(); });
    on(el, '.mp-print', print);
    set(0); later(350, print);
  };

  /* Planning Table: fill the week, then swap anything. */
  play.planning = function (el) {
    var days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri'];
    var rows = [
      ['Word study', 'w', ['Word Work Pamphlets', 'Word Work Pamphlets', 'Word Work Pamphlets', 'Word Work Pamphlets', 'Spelling Test']],
      ['Close reading', 'r', ['Close Reading Companions', 'Close Reading Companions', 'Close Reading Companions', 'Close Reading Companions', 'Comprehension Quizzes']],
      ['Writing', 'c', ['Writing Companions', 'Writing Companions', 'Writing Companions', 'Writing Companions', 'Writing Companions']],
      ['Small group', 's', ['Comprehension Passages', 'Comprehension Passages', 'Comprehension Passages', 'Comprehension Passages', 'Comprehension Passages']]
    ];
    el.innerHTML = head('Fill your week', 'Press the button and watch it plan.') +
      '<div class="mp-week"><div class="mp-days">' + days.map(function (d) { return '<b>' + d + '</b>'; }).join('') + '</div>' +
      rows.map(function (r) { return '<em>' + r[0] + '</em><div class="mp-days">' + r[2].map(function () { return '<button type="button" class="mp-c" disabled></button>'; }).join('') + '</div>'; }).join('') + '</div>' +
      '<div class="mp-bar"><button type="button" class="mp-go">Plan my week</button></div><p class="mp-note" aria-live="polite"></p>';
    var cells = [].slice.call(el.querySelectorAll('.mp-c')), note = el.querySelector('.mp-note'), pick = null;
    on(el, '.mp-go', function (b) {
      b.disabled = true; pick = null;
      cells.forEach(function (c) { c.textContent = ''; c.className = 'mp-c'; c.disabled = true; });
      note.textContent = '';
      cells.forEach(function (c, i) {
        var r = rows[Math.floor(i / 5)];
        later(90 * ((i % 5) * 4 + Math.floor(i / 5)), function () { c.textContent = r[2][i % 5]; c.className = 'mp-c on ' + r[1]; c.disabled = false; });
      });
      later(90 * 20 + 200, function () { b.disabled = false; b.textContent = 'Plan it again'; note.textContent = 'Need to move something? Tap two boxes to swap them.'; });
    });
    on(el, '.mp-c', function (c) {
      if (!pick) { pick = c; c.classList.add('pick'); return; }
      pick.classList.remove('pick');
      if (pick !== c) {
        var t = pick.textContent, k = pick.className; pick.textContent = c.textContent; pick.className = c.className; c.textContent = t; c.className = k;
        note.textContent = 'Swapped. The Weekly Planner lets you move your whole week around like this.';
      }
      pick = null;
    });
  };

  /* Classroom: three widgets that really work. */
  play.classroom = function (el) {
    var names = ['Ava', 'Marcus', 'Sofia', 'Diego', 'Lily', 'Noah', 'Zoe', 'Caleb'], left = 180, run = false, n = 6, max = 20, cols = ['#ED758A', '#F6C95E', '#77CDD0', '#7FB77E', '#C9B8F0'];
    el.innerHTML = head('Try the board', 'These all work, so press anything.') +
      '<div class="mp-board"><div class="mp-w"><h4>Timer</h4><div class="mp-clock" role="timer">3:00</div><div class="mp-bar"><button type="button" class="mp-s" data-m="60">1 min</button><button type="button" class="mp-s" data-m="180">3 min</button><button type="button" class="mp-start">Start</button></div></div>' +
      '<div class="mp-w"><h4>Reward jar</h4><div class="mp-jar"><div></div></div><p><b class="mp-cnt">6</b> of 20 for extra recess</p><button type="button" class="mp-add">Add a marble</button></div>' +
      '<div class="mp-w wide"><h4>Name picker</h4><div class="mp-name" aria-live="polite">Who&rsquo;s next?</div><button type="button" class="mp-pick">Pick a name</button></div></div>';
    var jar = el.querySelector('.mp-jar div'), clock = el.querySelector('.mp-clock'), start = el.querySelector('.mp-start');
    function marble(i) { var m = document.createElement('i'); m.style.background = cols[i % cols.length]; jar.appendChild(m); }
    for (var i = 0; i < n; i++) marble(i);
    function show() { clock.textContent = Math.floor(left / 60) + ':' + ('0' + left % 60).slice(-2); }
    every(1000, function () {
      if (!run) return; left--; show();
      if (left <= 0) { run = false; clock.classList.add('done'); clock.textContent = 'Time!'; start.textContent = 'Start'; left = 180; }
    });
    on(el, '.mp-s', function (b) { left = +b.getAttribute('data-m'); clock.classList.remove('done'); show(); });
    on(el, '.mp-start', function () { run = !run; clock.classList.remove('done'); start.textContent = run ? 'Pause' : 'Start'; show(); });
    on(el, '.mp-add', function (b) {
      if (n >= max) { n = 0; jar.innerHTML = ''; b.textContent = 'Add a marble'; } else { marble(n); n++; if (n === max) b.textContent = 'Extra recess! Start over'; }
      el.querySelector('.mp-cnt').textContent = n;
    });
    var spin = false;
    on(el, '.mp-pick', function () {
      if (spin) return; spin = true;
      var out = el.querySelector('.mp-name'), k = 0, last = out.textContent, turns = calm ? 1 : 14;
      (function tick() {
        var nm; do { nm = names[Math.floor(Math.random() * names.length)]; } while (nm === out.textContent || (k === turns - 1 && nm === last));
        out.textContent = nm; k++;
        if (k < turns) later(50 + k * 9, tick); else { spin = false; out.classList.remove('pop'); void out.offsetWidth; out.classList.add('pop'); }
      })();
    });
  };

  /* Front Office: ask at the desk. */
  play.office = function (el) {
    var Q = [
      ['Where are my downloads?', 'They&rsquo;re in your account, under Downloads.', '/shop/my-account/downloads/', 'Go to my downloads'],
      ['Do I have to teach Benchmark?', 'No. The ELA Essentials plan and the math games go with any curriculum.', '/subscription/', 'See the plans'],
      ['How do I know which plan fits?', 'Pick Benchmark Complete if you teach Benchmark Advance, and ELA Essentials if you teach something else.', '/subscription/', 'Compare them'],
      ['I still need help.', 'Send me a note and I&rsquo;ll help you find it.', '/contact/', 'Email Toluca']
    ];
    el.innerHTML = head('Ask at the front desk', 'Tap a question.') + '<div class="mp-desk"><span class="mp-bell" aria-hidden="true"><i></i></span><div class="mp-say" aria-live="polite">What can I help you find?</div></div>' +
      '<div class="mp-qs">' + Q.map(function (q, i) { return '<button type="button" data-q="' + i + '">' + q[0] + '</button>'; }).join('') + '</div>';
    on(el, '[data-q]', function (b) {
      var q = Q[+b.getAttribute('data-q')], bell = el.querySelector('.mp-bell');
      el.querySelectorAll('[data-q]').forEach(function (x) { x.classList.toggle('on', x === b); });
      bell.classList.remove('ring'); void bell.offsetWidth; bell.classList.add('ring');
      el.querySelector('.mp-say').innerHTML = q[1] + ' <a href="' + q[2] + '">' + q[3] + ' &rarr;</a>';
    });
  };

  /* Freebie Table: open the box. */
  play.freebies = function (el, r) {
    el.innerHTML = head('Open this month&rsquo;s box', 'Tap it to see what&rsquo;s inside.') +
      '<button type="button" class="mp-gift" aria-label="Open the box"><span class="mp-prize">' + esc(r.pick || 'A new freebie is on its way') + '</span><span class="mp-lidtop"></span><span class="mp-boxb"></span></button><p class="mp-note" aria-live="polite"></p>';
    on(el, '.mp-gift', function (b) {
      b.classList.add('open'); el.querySelector('.mp-note').textContent = r.form ? 'It’s yours when you make your account.' : (r.pick ? 'Your download button is right here in this room.' : '');
    });
  };

  /* Five Days rooms: turn over each day. */
  function days(el, r) {
    el.innerHTML = head('Turn over the five days', 'Tap a card to see what arrives.') + '<div class="mp-five">' + r.days.map(function (d) {
      return '<button type="button" class="mp-day"><span class="f">Day<b>' + esc(d.n) + '</b></span><span class="k"><img src="' + esc(d.image) + '" alt=""><strong>' + esc(d.name) + '</strong><small>' + esc(d.what) + '</small></span></button>';
    }).join('') + '</div><button type="button" class="mp-allb">Turn them all over</button>';
    on(el, '.mp-day', function (b) { b.classList.toggle('open'); });
    on(el, '.mp-allb', function () { el.querySelectorAll('.mp-day').forEach(function (d, i) { later(i * 120, function () { d.classList.add('open'); }); }); });
    later(500, function () { var d = el.querySelector('.mp-day'); if (d) d.classList.add('open'); });
  }
  play.fivebm = days;
  play.fivemath = days;

  /* Daily Spiral Review: real Grade 3 questions. */
  play.dsr = function (el) {
    var Q = [
      ['Phonics and spelling', '', 'Which word has the long o sound spelled oa?', ['float', 'broken', 'tomorrow', 'obey'], 'Float has oa. Broken and obey use o, and tomorrow uses ow.'],
      ['Grammar', 'The rabbit ______ in its burrow.', 'Which verb finishes the sentence?', ['hides', 'hide', 'hiding', 'hided'], 'One rabbit, happening now: add s. The rabbit hides.'],
      ['Vocabulary', 'The bat flew out of the cave at night to catch bugs.', 'What does bat mean in this sentence?', ['an animal with wings', 'a stick for hitting a ball', 'to hit something', 'a short nap'], 'It flew out of a cave to catch bugs, so it is the animal.']
    ], i = 0, right = 0;
    function draw() {
      if (i >= Q.length) {
        el.innerHTML = head('You got ' + right + ' of ' + Q.length, 'That&rsquo;s how quick it is with your class, too.') + '<div class="mp-end"><p>The full review has five questions a day and keeps circling back to skills you&rsquo;ve already taught.</p><button type="button" class="mp-again">Play again</button></div>';
        return;
      }
      var q = Q[i];
      el.innerHTML = head('Play a few questions', 'Grade 3, question ' + (i + 1) + ' of ' + Q.length) + '<div class="mp-q"><em>' + q[0] + '</em>' + (q[1] ? '<p class="x">' + q[1] + '</p>' : '') + '<p>' + q[2] + '</p><div class="mp-ans">' +
        shuffle(q[3].slice()).map(function (a, n) { return '<button type="button" class="a' + n + '">' + a + '</button>'; }).join('') + '</div><div class="mp-why" aria-live="polite"></div></div>';
    }
    on(el, '.mp-ans button', function (b) {
      var q = Q[i], ok = b.textContent === q[3][0];
      if (ok) right++;
      el.querySelectorAll('.mp-ans button').forEach(function (x) { x.disabled = true; if (x.textContent === q[3][0]) x.classList.add('yes'); else if (x === b) x.classList.add('no'); else x.classList.add('dim'); });
      el.querySelector('.mp-why').innerHTML = '<b>' + (ok ? 'Yes!' : 'Not quite.') + '</b> ' + q[4] + ' <button type="button" class="mp-next">' + (i < Q.length - 1 ? 'Next question' : 'Finish') + '</button>';
    });
    on(el, '.mp-next', function () { i++; draw(); });
    on(el, '.mp-again', function () { i = 0; right = 0; draw(); });
    draw();
  };

  return {
    start: function (key, el, r, ctx) { stop(); if (play[key]) play[key](el, r, ctx); else el.remove(); },
    stop: stop,
    calm: calm
  };
})();

/* The teacher who walks to the room. */
window.mmthWalk = (function () {
  var D = { library: [262, 280, 262], copy: [562, 280, 262], planning: [827, 280, 262], office: [252, 280, 300], freebies: [552, 280, 300], classroom: [822, 280, 300], fivebm: [237, 530, 548], dsr: [502, 530, 548], fivemath: [757, 530, 548] };
  var at = [92, 280], raf = 0, tok = 0;
  function place(g, x, y, flip) { g.setAttribute('transform', 'translate(' + x + ' ' + y + ')' + (flip ? ' scale(-1 1)' : '')); }
  return function (root, key, fast, done) {
    var g = root.querySelector('.mmth-walker'), d = D[key];
    root.querySelectorAll('.mmth-dr').forEach(function (x) { x.classList.toggle('open', x.getAttribute('data-door') === key); });
    if (!g || !d || window.mmthPlay.calm || !g.getBoundingClientRect().width) { if (g && d) { at = [d[0], d[1]]; place(g, d[0], d[1]); } done(); return; }
    cancelAnimationFrame(raf); var me = ++tok;
    if (at[1] !== d[1]) { at = [92, d[1]]; }
    var from = at.slice(), dist = Math.abs(d[0] - from[0]), ms = Math.min(fast ? 650 : 1500, Math.max(250, dist * (fast ? 1.1 : 2.6))), t0 = 0, flip = d[0] < from[0];
    g.classList.add('go');
    function step(t) {
      if (me !== tok) return;
      if (!t0) t0 = t;
      var p = Math.min(1, (t - t0) / ms), e = p < .5 ? 2 * p * p : 1 - Math.pow(-2 * p + 2, 2) / 2;
      at = [from[0] + (d[0] - from[0]) * e, d[1]]; place(g, at[0], at[1], flip);
      if (p < 1) { raf = requestAnimationFrame(step); } else { g.classList.remove('go'); place(g, d[0], (d[1] + d[2]) / 2, flip); setTimeout(function () { if (me === tok) done(); }, 220); }
    }
    raf = requestAnimationFrame(step);
  };
})();
