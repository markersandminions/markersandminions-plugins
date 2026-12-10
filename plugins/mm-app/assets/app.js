(function () {
	var cfg = window.MMA || {};
	var standalone = false;
	try {
		standalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
	} catch (e) {}
	if (standalone) {
		document.documentElement.classList.add('mm-app');
	}
	standalone = standalone || document.documentElement.classList.contains('mm-app');

	if ('serviceWorker' in navigator && cfg.sw) {
		window.addEventListener('load', function () {
			navigator.serviceWorker.register(cfg.sw, { scope: '/' }).catch(function () {});
		});
	}

	// Add to home screen invite: phones only, signed in, not already in the app, not on cart or checkout.
	// wp_localize_script turns every value into text, so "0" must be read as a number.
	if (standalone || Number(cfg.banner) !== 1 || Number(cfg.checkout) === 1) {
		return;
	}
	var ua = navigator.userAgent || '';
	var isIOS = /iPhone|iPad|iPod/i.test(ua);
	var isPhone = isIOS || /Android/i.test(ua);
	if (!isPhone) {
		return;
	}
	var KEY = 'mma_install_dismissed';
	try {
		var t = parseInt(localStorage.getItem(KEY) || '0', 10);
		if (t && Date.now() - t < 14 * 864e5) {
			return; // asked in the last two weeks
		}
	} catch (e) {}

	var deferred = null;
	var ICON = {
		share: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v12"/><path d="m7 8 5-5 5 5"/><path d="M5 13v6a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-6"/></svg>',
		plus: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="4"/><path d="M12 8v8M8 12h8"/></svg>',
		check: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg>',
		dots: '<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="5" cy="12" r="2"/><circle cx="12" cy="12" r="2"/><circle cx="19" cy="12" r="2"/></svg>'
	};

	// Facebook, Instagram, Google app and similar open links in a mini browser that cannot add shortcuts.
	var inAppBrowser = /FBAN|FBAV|FB_IAB|Instagram|GSA\/|Line\/|Twitter|LinkedInApp|Pinterest|Snapchat|MicroMessenger|; wv\)/i.test(ua) ||
		(isIOS && !/Safari\//i.test(ua));

	function sheet(html, onClose) {
		var wrap = document.createElement('div');
		wrap.className = 'mma-sheet-wrap';
		wrap.innerHTML = '<div class="mma-sheet" role="dialog" aria-modal="true">' + html + '<button type="button" class="mma-sheet-done">Got it</button></div>';
		wrap.addEventListener('click', function (e) {
			if (e.target === wrap || e.target.className === 'mma-sheet-done') {
				wrap.remove();
				if (onClose) { onClose(); }
			}
		});
		document.body.appendChild(wrap);
		return wrap;
	}

	function step(n, icon, text) {
		return '<li><span class="mma-step-n">' + n + '</span><span class="mma-step-t">' + text + '</span><span class="mma-step-i">' + icon + '</span></li>';
	}

	function iosSteps() {
		return '<h2>Add a shortcut in 3 taps</h2>' +
			'<p class="mma-sheet-sub">One tap from your home screen to your downloads, subscription and Thinking Space.</p>' +
			'<ol class="mma-steps">' +
			step(1, ICON.share, 'Tap the <b>Share</b> button at the bottom of Safari') +
			step(2, ICON.plus, 'Scroll down and tap <b>Add to Home Screen</b>') +
			step(3, ICON.check, 'Tap <b>Add</b> in the top corner') +
			'</ol><div class="mma-arrow" aria-hidden="true">Share button is down here &#8595;</div>';
	}

	function copyLink(btn) {
		var url = location.origin + '/app/';
		var done = function () { btn.textContent = 'Link copied'; };
		try {
			navigator.clipboard.writeText(url).then(done, function () { window.prompt('Copy this link', url); });
		} catch (e) {
			window.prompt('Copy this link', url);
		}
	}

	function bar(title, sub, buttonText, onButton) {
		if (document.querySelector('.mma-install')) {
			return;
		}
		var box = document.createElement('div');
		box.className = 'mma-install';
		box.setAttribute('role', 'dialog');
		box.setAttribute('aria-label', title);
		var top = document.createElement('div');
		top.className = 'mma-install-top';
		if (cfg.icon) {
			var img = document.createElement('img');
			img.src = cfg.icon;
			img.alt = '';
			img.width = 52;
			img.height = 52;
			img.className = 'mma-install-icon';
			top.appendChild(img);
		}
		var txt = document.createElement('div');
		txt.className = 'mma-install-txt';
		txt.innerHTML = '<b>' + title + '</b>' + sub;
		top.appendChild(txt);
		box.appendChild(top);
		var go = document.createElement('button');
		go.type = 'button';
		go.className = 'mma-install-go';
		go.textContent = buttonText;
		go.addEventListener('click', function () { onButton(go, close); });
		box.appendChild(go);
		var x = document.createElement('button');
		x.type = 'button';
		x.className = 'mma-install-x';
		x.textContent = 'Not now';
		x.addEventListener('click', close);
		box.appendChild(x);
		document.body.appendChild(box);
		function close() {
			try { localStorage.setItem(KEY, String(Date.now())); } catch (e) {}
			box.remove();
		}
	}

	function showInApp() {
		var how = isIOS
			? 'Tap ' + ICON.dots + ' or ' + ICON.share + ' at the top or bottom, then choose <b>Open in Safari</b>.'
			: 'Tap ' + ICON.dots + ' at the top, then choose <b>Open in Chrome</b> or <b>Open in browser</b>.';
		bar('Open this in your browser first', 'This window can&rsquo;t save shortcuts.', 'Show me', function () {
			sheet('<h2>Open in ' + (isIOS ? 'Safari' : 'Chrome') + ' first</h2>' +
				'<p class="mma-sheet-sub">You&rsquo;re in a mini browser inside another app, so the shortcut option isn&rsquo;t there.</p>' +
				'<p class="mma-sheet-how">' + how + '</p>' +
				'<button type="button" class="mma-sheet-copy">Copy link instead</button>');
			var c = document.querySelector('.mma-sheet-copy');
			if (c) { c.addEventListener('click', function () { copyLink(c); }); }
		});
	}

	if (inAppBrowser) {
		window.setTimeout(showInApp, 2500);
	} else if (isIOS) {
		window.setTimeout(function () {
			bar('Get your Markers and Minions shortcut', 'Your downloads, subscription and Thinking Space, one tap from your home screen.', 'Show me how', function (btn, close) {
				sheet(iosSteps(), close);
			});
		}, 2500);
	} else {
		window.addEventListener('beforeinstallprompt', function (e) {
			e.preventDefault();
			deferred = e;
			bar('Get your Markers and Minions shortcut', 'Your downloads, subscription and Thinking Space, one tap from your home screen.', 'Add shortcut', function (btn, close) {
				if (!deferred) { return; }
				deferred.prompt();
				deferred.userChoice.finally(close);
			});
		});
	}
})();
