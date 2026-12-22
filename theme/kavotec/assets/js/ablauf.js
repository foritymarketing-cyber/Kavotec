/**
 * „So läuft's“: Die gelbe Linie wächst beim Scrollen mit,
 * erreichte Schritte werden hervorgehoben. Ohne JavaScript bleibt alles lesbar.
 */
( function () {
	'use strict';

	var listen = document.querySelectorAll( '[data-kv-ablauf]' );
	if ( ! listen.length ) {
		return;
	}
	var ruhig = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	listen.forEach( function ( liste ) {
		var fuellung = document.createElement( 'span' );
		fuellung.className = 'kv-ablauf__fuellung';
		fuellung.setAttribute( 'aria-hidden', 'true' );
		liste.insertBefore( fuellung, liste.firstChild );
		liste.classList.add( 'kv-ablauf--aktiv' );
	} );

	var geplant = false;

	function aktualisiere() {
		geplant = false;
		var marke = window.innerHeight * 0.6; // Linie folgt etwas unterhalb der Bildschirmmitte.
		listen.forEach( function ( liste ) {
			var r = liste.getBoundingClientRect();
			var punkte = liste.querySelectorAll( '.kv-ablauf__punkt' );
			if ( ! punkte.length ) {
				return;
			}
			var erster = punkte[ 0 ].getBoundingClientRect();
			var letzter = punkte[ punkte.length - 1 ].getBoundingClientRect();
			var start = erster.top + erster.height / 2;
			var ende = letzter.top + letzter.height / 2;
			var p = ruhig ? 1 : Math.min( 1, Math.max( 0, ( marke - start ) / ( ende - start ) ) );

			liste.style.setProperty( '--kv-ablauf-start', ( start - r.top ) + 'px' );
			liste.style.setProperty( '--kv-ablauf-gesamt', ( ende - start ) + 'px' );
			liste.style.setProperty( '--kv-ablauf-laenge', ( ( ende - start ) * p ) + 'px' );

			punkte.forEach( function ( punkt ) {
				var pr = punkt.getBoundingClientRect();
				var mitte = pr.top + pr.height / 2;
				punkt.parentNode.classList.toggle( 'ist-erreicht', ruhig || mitte <= marke + 1 );
			} );
		} );
	}

	function plane() {
		if ( ! geplant ) {
			geplant = true;
			window.requestAnimationFrame( aktualisiere );
		}
	}

	window.addEventListener( 'scroll', plane, { passive: true } );
	window.addEventListener( 'resize', plane );
	aktualisiere();
}() );
