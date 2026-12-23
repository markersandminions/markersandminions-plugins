( function start() {
	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', start );
		return;
	}
	var cfg = window.mmpollPopup;
	var wrap = document.getElementById( 'mmpp' );
	if ( ! cfg || ! wrap ) {
		return;
	}
	// WordPress hands these over as text ("0", "15"), so turn them into real numbers first.
	var preview = parseInt( cfg.preview, 10 ) === 1;
	var delay = parseInt( cfg.delay, 10 ) || 0;
	var KEY_X = 'mmpoll_x_' + cfg.poll; // closed without answering
	var KEY_ANY = 'mmpoll_any'; // when any poll pop-up last opened, so visitors get at most one every few days
	var SPACING_DAYS = 3;
	var REST_DAYS = 14;

	function store( k, v ) {
		try {
			if ( v === undefined ) {
				return window.localStorage.getItem( k );
			}
			window.localStorage.setItem( k, v );
		} catch ( e ) {}
		return null;
	}
	function answered() {
		return document.cookie.indexOf( 'mmpoll_done_' + cfg.poll + '=1' ) !== -1 || store( 'mmpoll_done_' + cfg.poll ) === '1';
	}
	function restingAfterClose() {
		var t = parseInt( store( KEY_X ) || '0', 10 );
		return t && ( Date.now() - t ) < REST_DAYS * 864e5;
	}
	function sawAnotherPollLately() {
		var t = parseInt( store( KEY_ANY ) || '0', 10 );
		return t && ( Date.now() - t ) < SPACING_DAYS * 864e5;
	}
	if ( ! preview && ( answered() || restingAfterClose() || sawAnotherPollLately() ) ) {
		return;
	}

	// Kit's own pop-up ("07. 2023 Popup Form on Website") lives in .formkit-overlay.
	// One pop-up per page view: if Kit's has opened, the poll waits for another visit.
	var kitSeen = false;
	function kitOpen() {
		return Array.prototype.some.call( document.querySelectorAll( '.formkit-overlay' ), function ( el ) {
			var st = window.getComputedStyle( el );
			return st.display !== 'none' && st.visibility !== 'hidden' && parseFloat( st.opacity || '1' ) > 0;
		} );
	}
	var kitWatch = setInterval( function () {
		if ( kitOpen() ) {
			kitSeen = true;
		}
	}, 500 );

	var form = wrap.querySelector( '.mmpp-form' );
	var btn = wrap.querySelector( '.mmpp-btn' );
	var err = wrap.querySelector( '.mmpp-err' );
	var token = null;
	var shown = false;
	var pressed = false;

	function getToken() {
		return fetch( cfg.ajax + '?action=mmpoll_token&poll=' + encodeURIComponent( cfg.poll ), { credentials: 'same-origin', cache: 'no-store' } )
			.then( function ( r ) { return r.json(); } )
			.then( function ( j ) { token = j && j.success ? j.data : null; return token; } );
	}

	function show() {
		if ( shown ) {
			return;
		}
		shown = true;
		window.removeEventListener( 'scroll', onScroll );
		clearInterval( kitWatch );
		if ( ! preview && ( kitSeen || kitOpen() ) ) {
			return; // Kit's pop-up already showed on this page view
		}
		getToken().then( function ( t ) {
			if ( ! t ) {
				return; // poll closed since the page was cached
			}
			wrap.hidden = false;
			if ( ! preview ) {
				store( KEY_ANY, String( Date.now() ) );
			}
			document.documentElement.classList.add( 'mmpp-open' );
			setTimeout( function () { wrap.classList.add( 'is-in' ); }, 20 );
		} ).catch( function () {} );
	}

	function close() {
		if ( ! wrap.classList.contains( 'is-done' ) ) {
			store( KEY_X, String( Date.now() ) );
		}
		wrap.classList.remove( 'is-in' );
		document.documentElement.classList.remove( 'mmpp-open' );
		setTimeout( function () { wrap.hidden = true; }, 200 );
	}

	function onScroll() {
		var h = document.documentElement.scrollHeight - window.innerHeight;
		if ( h > 0 && window.scrollY / h >= 0.4 ) {
			show();
		}
	}

	// "When they go to leave": never while they are reading, and never before the delay is up.
	// Computer: the mouse goes up out of the page, toward the tabs, the back button or the address bar.
	// Phone: there is no mouse to watch, so it waits until they switch away and come back.
	// Someone who presses a join or cart link is buying, not leaving, so they are never asked.
	function watchForLeaving() {
		var opened = Date.now();
		var buying = false;
		function ready() {
			return ! buying && Date.now() - opened >= delay * 1000;
		}
		document.addEventListener( 'click', function ( e ) {
			var a = e.target && e.target.closest ? e.target.closest( 'a[href]' ) : null;
			if ( a && /add-to-cart|\/cart|\/checkout/.test( a.getAttribute( 'href' ) ) ) {
				buying = true;
			}
		}, true );
		if ( window.matchMedia && window.matchMedia( '(hover: hover) and (pointer: fine)' ).matches ) {
			document.addEventListener( 'mouseout', function ( e ) {
				if ( ! e.relatedTarget && e.clientY <= 0 && ready() ) {
					show();
				}
			} );
			return;
		}
		var left = false;
		document.addEventListener( 'visibilitychange', function () {
			if ( document.visibilityState === 'hidden' ) {
				left = ready();
			} else if ( left ) {
				left = false;
				show();
			}
		} );
	}

	wrap.querySelectorAll( '[data-mmpp-close]' ).forEach( function ( el ) {
		el.addEventListener( 'click', close );
	} );
	document.addEventListener( 'keydown', function ( e ) {
		if ( e.key === 'Escape' && ! wrap.hidden ) {
			close();
		}
	} );
	form.addEventListener( 'change', function () {
		wrap.querySelectorAll( '.mmpp-opt' ).forEach( function ( o ) {
			o.classList.toggle( 'is-on', o.querySelector( 'input' ).checked );
		} );
	} );
	// Only a real press of the button counts.
	btn.addEventListener( 'click', function () { pressed = true; } );

	form.addEventListener( 'submit', function ( e ) {
		e.preventDefault();
		err.hidden = true;
		var pick = form.querySelector( 'input[name="answer"]:checked' );
		if ( ! pick ) {
			err.textContent = 'Please pick an answer first.';
			err.hidden = false;
			return;
		}
		if ( ! token ) {
			err.textContent = 'Please try again in a moment.';
			err.hidden = false;
			getToken();
			return;
		}
		var fd = new FormData( form );
		fd.append( 'action', 'mmpoll_vote' );
		fd.append( 'poll', cfg.poll );
		fd.append( 'vid', token.vid );
		fd.append( 'ts', token.ts );
		fd.append( 't', token.t );
		fd.append( 'pressed', pressed ? '1' : '' );
		fd.append( 'page', window.location.pathname );
		btn.disabled = true;
		btn.textContent = 'Sending...';
		fetch( cfg.ajax, { method: 'POST', body: fd, credentials: 'same-origin' } )
			.then( function ( r ) { return r.json(); } )
			.then( function ( j ) {
				if ( j && j.success ) {
					store( 'mmpoll_done_' + cfg.poll, '1' );
					wrap.classList.add( 'is-done' );
					form.hidden = true;
					wrap.querySelector( '.mmpp-thanks' ).hidden = false;
					return;
				}
				err.textContent = ( j && j.data && j.data.msg ) || 'Please try again.';
				err.hidden = false;
				return getToken();
			} )
			.catch( function () {
				err.textContent = 'Please try again.';
				err.hidden = false;
			} )
			.then( function () {
				btn.disabled = false;
				btn.textContent = 'Send my answer';
			} );
	} );

	if ( preview ) {
		show();
		return;
	}
	if ( cfg.when === 'leave' ) {
		watchForLeaving();
		return;
	}
	setTimeout( show, delay * 1000 );
	window.addEventListener( 'scroll', onScroll, { passive: true } );
} )();
