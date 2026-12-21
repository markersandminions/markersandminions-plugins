( function () {
	var form = document.querySelector( '.mmpoll-form' );
	if ( ! form ) {
		return;
	}
	var opts = form.querySelectorAll( '.mmpoll-opt' );
	function paint() {
		opts.forEach( function ( o ) {
			o.classList.toggle( 'is-on', o.querySelector( 'input' ).checked );
		} );
	}
	form.addEventListener( 'change', paint );
	paint();
	// Only a real press of the button marks the form as sent by a person.
	var btn = form.querySelector( '.mmpoll-btn' );
	btn.addEventListener( 'click', function () {
		form.querySelector( '.mmpoll-pressed' ).value = '1';
	} );
	form.addEventListener( 'submit', function () {
		form.querySelector( '.mmpoll-pressed' ).value = '1';
		btn.disabled = true;
		btn.textContent = 'Sending...';
	} );
} )();
