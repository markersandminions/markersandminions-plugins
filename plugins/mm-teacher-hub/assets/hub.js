(function () {
  var root = document.querySelector('.mmth');
  var dataEl = document.getElementById('mmth-data');
  var panel = document.getElementById('mmth-panel');
  var modal = document.getElementById('mmth-modal');
  if (!root || !dataEl || !panel || !modal) return;

  var rooms = JSON.parse(dataEl.textContent || '{}');
  var trial = root.getAttribute('data-trial') || '';
  var ajax = root.getAttribute('data-ajax') || '';
  var loginUrl = root.getAttribute('data-login') || '';
  var preview = root.getAttribute('data-preview') === '1';
  var lastFocus = null;
  var order = [].slice.call(root.querySelectorAll('.mmth-pass [data-p]')).map(function (i) { return i.getAttribute('data-p'); });
  var ctx = { ajax: ajax, sub: root.getAttribute('data-sub') === '1', grade: root.getAttribute('data-grade') || '' };
  var seen = [];
  try { seen = JSON.parse(localStorage.getItem('mmth_pass') || '[]') || []; } catch (e) {}
  function pass(key) {
    if (key && seen.indexOf(key) < 0) { seen.push(key); try { localStorage.setItem('mmth_pass', JSON.stringify(seen)); } catch (e) {} }
    var n = 0;
    order.forEach(function (k) {
      var on = seen.indexOf(k) > -1; if (on) n++;
      root.querySelector('.mmth-pass [data-p="' + k + '"]').classList.toggle('on', on);
      var g = root.querySelector('.mmth-room[data-room="' + k + '"]'); if (g) g.classList.toggle('seen', on);
    });
    var em = root.querySelector('.mmth-pass em'); if (em) em.textContent = n;
  }
  pass();

  function esc(s) {
    return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }

  function formHtml(key, r) {
    var grades = ['K', '1', '2', '3', '4', '5', '6'].map(function (g) { return '<option value="' + g + '">' + (g === 'K' ? 'Kindergarten' : 'Grade ' + g) + '</option>'; }).join('');
    return '<form class="mmth-form" data-room="' + esc(key) + '" novalidate>' +
      '<div class="mmth-form-h">Make your account, no card needed</div>' +
      '<label>First name<input type="text" name="first_name" autocomplete="given-name" placeholder="Your first name"></label>' +
      '<label>Email<input type="email" name="email" autocomplete="email" required placeholder="you@gmail.com"></label>' +
      '<p class="mmth-form-fine mmth-email-tip">Please use a personal email (like Gmail) if you can. School and work email systems often scan and block messages, which can keep your freebies from reaching you.</p>' +
      '<div class="mmth-two">' +
      '<label>Do you teach Benchmark?<select name="benchmark"><option value="yes">Yes</option><option value="no">No</option></select></label>' +
      '<label>Grade<select name="grade"><option value="">Pick a grade</option>' + grades + '</select></label>' +
      '</div>' +
      '<input class="mmth-hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">' +
      '<button type="submit" class="mmth-btn">' + esc(r.cta) + '</button>' +
      '<div class="mmth-form-msg" role="status" aria-live="polite"></div>' +
      '<p class="mmth-form-fine">Already have an account? <a href="' + esc(loginUrl) + '">Log in</a></p>' +
      '</form>';
  }

  function shelfHtml(sh) {
    var cards = sh.items.map(function (it) {
      var pic = it.image ? '<div class="mmth-shelf-pic"><img src="' + esc(it.image) + '" alt="" loading="lazy"></div>' : '<div class="mmth-shelf-pic"></div>';
      if (it.state !== 'ready') {
        return '<div class="mmth-shelf-card is-soon">' + pic + '<div class="mmth-shelf-body"><span class="mmth-shelf-chip">Coming soon</span><h4>' + esc(it.name) + '</h4><p>' + esc(it.what) + '</p></div></div>';
      }
      var opts = Object.keys(it.carts).map(function (g) {
        return '<option value="' + esc(g) + '"' + (g === it.grade ? ' selected' : '') + '>Grade ' + esc(g) + '</option>';
      }).join('');
      return '<div class="mmth-shelf-card" data-shelf="' + esc(it.key) + '">' + pic + '<div class="mmth-shelf-body">' +
        '<span class="mmth-shelf-chip ready">Ready now</span><h4>' + esc(it.name) + '</h4><p>' + esc(it.what) + '</p>' +
        '<select class="mmth-shelf-grade" aria-label="Grade"><option value="">Pick your grade</option>' + opts + '</select>' +
        '<a class="mmth-btn mmth-shelf-add" href="#" data-page="' + esc(it.page || '') + '" data-carts=\'' + esc(JSON.stringify(it.carts)) + '\' data-owned=\'' + esc(JSON.stringify(it.owned || [])) + '\'>Add to cart</a>' +
        '<div class="mmth-shelf-note" role="status"></div></div></div>';
    }).join('');
    return '<div class="mmth-shelf"><h3>' + esc(sh.title) + '</h3><p class="mmth-shelf-intro">' + esc(sh.intro) + '</p><div class="mmth-shelf-grid">' + cards + '</div></div>';
  }

  function syncShelfCard(card) {
    var sel = card.querySelector('.mmth-shelf-grade');
    var btn = card.querySelector('.mmth-shelf-add');
    var note = card.querySelector('.mmth-shelf-note');
    if (!sel || !btn) return;
    var carts = {}, owned = [];
    try { carts = JSON.parse(btn.getAttribute('data-carts') || '{}'); owned = JSON.parse(btn.getAttribute('data-owned') || '[]'); } catch (e) {}
    var g = sel.value;
    if (!g) { btn.setAttribute('href', '#'); btn.textContent = 'Add to cart'; btn.classList.add('is-off'); note.textContent = ''; return; }
    btn.classList.remove('is-off');
    if (owned.indexOf(g) > -1) {
      btn.setAttribute('href', btn.getAttribute('data-page') || '/daily-spiral-review/'); btn.textContent = 'Open it';
      note.textContent = 'You already have Grade ' + g + '.';
    } else {
      btn.setAttribute('href', carts[g]); btn.textContent = 'Add to cart'; note.textContent = '';
    }
  }

  function show(key) {
    var r = rooms[key];
    if (!r) return;
    var badge = r.tier === 'free'
      ? '<span class="mmth-badge b-free">' + (r.form ? 'Opens with an account' : 'Open to you') + '</span>'
      : (r.locked ? '<span class="mmth-badge b-sub">Comes with the subscription</span>' : '<span class="mmth-badge b-free">Open to you</span>');
    var demo = r.demo ? ' <a class="mmth-btn line" href="' + esc(r.demo) + '" target="_blank" rel="noopener">Watch how</a>' : '';
    var action = '';
    var formFirst = false;
    if (r.locked) {
      action = '<div class="mmth-lockbox">This room comes with the subscription. You can open all of it free for 3 days.</div>' +
        (trial ? '<a class="mmth-btn" href="' + esc(trial) + '">Try it free for 3 days</a>' : '') + demo +
        (r.form ? '<details class="mmth-just"><summary>I just want an account for now</summary>' + formHtml(key, r) + '</details>' : '');
    } else if (r.files) {
      formFirst = true;
      action = r.files.length
        ? '<div class="mmth-files">' + r.files.map(function (f) { return '<a class="mmth-btn" href="' + esc(f.url) + '">Download: ' + esc(f.title) + '</a>'; }).join('') + '</div>'
        : '<div class="mmth-done">This month\'s freebie will be waiting on this table soon.</div>';
    } else if (r.form) {
      action = formHtml(key, r);
      formFirst = true;
    } else if (r.join) {
      formFirst = true;
      action = r.joined
        ? '<div class="mmth-done">You are on the list. Check your inbox, your first freebie is on its way.</div>'
        : '<button type="button" class="mmth-btn" data-join="' + esc(key) + '">' + esc(r.cta) + '</button><div class="mmth-form-msg" role="status" aria-live="polite"></div>';
    } else {
      action = (r.link ? '<a class="mmth-btn" href="' + esc(r.link) + '">' + esc(r.cta) + '</a>' : '') + demo;
    }
    var list = r.li && r.li.length ? '<ul>' + r.li.map(function (x) { return '<li>' + esc(x) + '</li>'; }).join('') + '</ul>' : '';
    var at = order.indexOf(key), next = order[(at + 1) % order.length], prev = order[(at + order.length - 1) % order.length];
    panel.innerHTML = '<button type="button" class="mmth-x" data-close aria-label="Close">&times;</button><div class="mmth-2"><div class="mmth-playbox"></div>' +
      '<div class="mmth-info"><div class="k">' + esc(r.k) + '</div><h2>' + esc(r.t) + '</h2>' + badge +
      '<p style="margin:12px 0 0">' + esc(r.d) + '</p>' + (formFirst ? action + list : list + action) + '</div>' +
      (r.shelf ? shelfHtml(r.shelf) : '') +
      '<div class="mmth-turn"><button type="button" data-go="' + esc(prev) + '">&larr; ' + esc(rooms[prev].k) + '</button><button type="button" data-go="' + esc(next) + '">' + esc(rooms[next].k) + ' &rarr;</button></div></div>';
    window.mmthPlay.start(key, panel.querySelector('.mmth-playbox'), r, ctx);
    pass(key);
    panel.querySelectorAll('.mmth-shelf-card[data-shelf]').forEach(syncShelfCard);
    root.querySelectorAll('.mmth-room').forEach(function (g) {
      g.classList.toggle('sel', g.getAttribute('data-room') === key);
    });
    openModal();
  }

  function openModal() {
    if (modal.hidden) { lastFocus = document.activeElement; }
    modal.hidden = false;
    document.documentElement.classList.add('mmth-noscroll');
    panel.scrollTop = 0;
    panel.focus({ preventScroll: true });
  }

  function closeModal() {
    window.mmthPlay.stop();
    root.querySelectorAll('.mmth-nb.on').forEach(function (b) { b.classList.remove('on'); });
    modal.hidden = true;
    document.documentElement.classList.remove('mmth-noscroll');
    root.querySelectorAll('.mmth-room.sel').forEach(function (g) { g.classList.remove('sel'); });
    if (lastFocus && lastFocus.focus) { try { lastFocus.focus({ preventScroll: true }); } catch (e) {} }
  }

  /* Add the email to the Kit forms, the same way Kit's own embeds do. Fire and forget. */
  function kitJoin(kit) {
    if (!kit || !kit.email || !kit.forms || !kit.forms.length) return Promise.resolve();
    return Promise.all(kit.forms.map(function (id) {
      var fd = new FormData();
      fd.append('email_address', kit.email);
      if (kit.first) fd.append('first_name', kit.first);
      return fetch('https://app.kit.com/forms/' + id + '/subscriptions', { method: 'POST', body: fd, mode: 'no-cors' }).catch(function () {});
    }));
  }

  function setMsg(box, text, bad) {
    if (!box) return;
    box.textContent = text;
    box.className = 'mmth-form-msg' + (bad ? ' bad' : (text ? ' ok' : ''));
  }

  function send(fd, box, btn, key, done) {
    fd.append('action', 'mmth_signup');
    fd.append('room', key);
    if (preview) fd.append('preview', '1');
    if (btn) btn.disabled = true;
    setMsg(box, 'One moment...');
    fetch(ajax, { method: 'POST', body: fd, credentials: 'same-origin' })
      .then(function (res) { return res.json(); })
      .then(function (res) {
        if (!res || !res.success) {
          setMsg(box, (res && res.data && res.data.msg) || 'Something went wrong. Please try again.', true);
          if (btn) btn.disabled = false;
          return;
        }
        var d = res.data || {};
        var wait = Promise.race([kitJoin(d.kit), new Promise(function (r) { setTimeout(r, 2500); })]);
        wait.then(function () { done(d); });
      })
      .catch(function () {
        setMsg(box, 'Something went wrong. Please try again.', true);
        if (btn) btn.disabled = false;
      });
  }

  function finish(d, box, key) {
    if (d.status === 'exists') {
      box.innerHTML = '';
      box.className = 'mmth-form-msg ok';
      box.appendChild(document.createTextNode(d.msg + ' '));
      if (d.login) { var a = document.createElement('a'); a.className = 'mmth-btn'; a.href = d.login; a.textContent = 'Log in'; box.appendChild(document.createElement('br')); box.appendChild(a); }
      return;
    }
    setMsg(box, d.msg, false);
    if (d.status === 'created' && d.reload) {
      setTimeout(function () { window.location.href = d.reload; }, 1400);
      return;
    }
    var extra = '';
    if (d.go) extra = '<a class="mmth-btn" href="' + esc(d.go) + '">Open my free week</a>';
    else if (key === 'freebies') extra = '<div class="mmth-form-fine">This month\'s freebie will be waiting on this table soon.</div>';
    if (extra) { var w = document.createElement('div'); w.innerHTML = extra; box.appendChild(w); }
    if (d.status === 'joined' && d.reload && !preview) { /* already logged in: stay put */ }
  }

  panel.addEventListener('submit', function (e) {
    var f = e.target.closest ? e.target.closest('.mmth-form') : null;
    if (!f) return;
    e.preventDefault();
    var box = f.querySelector('.mmth-form-msg');
    var email = (f.elements.email.value || '').trim();
    if (!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(email)) { setMsg(box, 'Please enter a valid email address.', true); f.elements.email.focus(); return; }
    var fd = new FormData(f);
    fd.append('visitor', '1');
    var key = f.getAttribute('data-room');
    send(fd, box, f.querySelector('button[type=submit]'), key, function (d) { finish(d, box, key); });
  });

  panel.addEventListener('change', function (e) {
    if (e.target.classList && e.target.classList.contains('mmth-shelf-grade')) syncShelfCard(e.target.closest('.mmth-shelf-card'));
  });
  panel.addEventListener('click', function (e) {
    var a = e.target.closest ? e.target.closest('.mmth-shelf-add') : null;
    if (a && a.classList.contains('is-off')) { e.preventDefault(); var n = a.parentNode.querySelector('.mmth-shelf-note'); if (n) n.textContent = 'Pick your grade first.'; }
  });
  panel.addEventListener('click', function (e) {
    var b = e.target.closest ? e.target.closest('[data-join]') : null;
    if (!b) return;
    var key = b.getAttribute('data-join');
    var box = b.parentNode.querySelector('.mmth-form-msg');
    var fd = new FormData();
    send(fd, box, b, key, function (d) {
      setMsg(box, 'You are on the list. Check your inbox, your first freebie is on its way.', false);
      if (rooms[key]) { rooms[key].joined = true; }
      b.style.display = 'none';
    });
  });

  modal.addEventListener('click', function (e) {
    if (e.target.closest && e.target.closest('[data-close]')) closeModal();
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && !modal.hidden) closeModal();
  });

  root.querySelectorAll('.mmth-room').forEach(function (g) {
    var key = g.getAttribute('data-room');
    g.addEventListener('click', function () {
      visit(key, true);
    });
    g.addEventListener('keydown', function (e) {
      if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); visit(key, true); }
    });
  });

  root.querySelectorAll('[data-open]').forEach(function (a) {
    a.addEventListener('click', function () {
      var k = a.getAttribute('data-open');
      if (rooms[k]) show(k);
    });
  });

  // Walk down the hall first, then open the room.
  function visit(key, fast) {
    var m = root.querySelector('.mmth-hint'); if (m) m.classList.remove('mmth-hint');
    window.mmthWalk(root, key, fast, function () { show(key); });
  }
  root.querySelectorAll('[data-walk]').forEach(function (b) {
    b.addEventListener('click', function () {
      var k = b.getAttribute('data-walk');
      if (!rooms[k]) return;
      root.querySelectorAll('.mmth-nb.on').forEach(function (x) { x.classList.remove('on'); });
      b.classList.add('on');
      var g = root.querySelector('.mmth-room[data-room="' + k + '"]'), box = g ? g.getBoundingClientRect() : null, wait = 0, calm = window.mmthPlay.calm;
      if (box && window.innerWidth > 700 && (box.bottom > window.innerHeight || box.top < 90)) { g.scrollIntoView({ block: 'center', behavior: calm ? 'auto' : 'smooth' }); wait = calm ? 0 : 450; }
      setTimeout(function () { visit(k, false); }, wait);
    });
  });
  panel.addEventListener('click', function (e) {
    var b = e.target.closest ? e.target.closest('[data-go]') : null, k = b ? b.getAttribute('data-go') : '';
    if (rooms[k]) { window.mmthWalk(root, k, true, function () {}); show(k); }
  });

  // A promoted freebie can link straight to its room: /teacher-hub/?room=fivemath
  var want = '';
  try { want = new URLSearchParams(window.location.search).get('room') || ''; } catch (e) {}
  if (rooms[want]) show(want);
})();
