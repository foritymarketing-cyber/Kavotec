/**
 * Navigation: Schriftstärke wächst beim Überfahren Buchstabe für Buchstabe,
 * von der Wortmitte nach außen (Inter ist eine variable Schrift).
 * Ohne JavaScript bleibt die Navigation normal lesbar.
 */
( function () {
	'use strict';

	var STAFFEL_MS = 30; // Verzögerung pro Buchstabe

	function zerlege( label ) {
		if ( label.dataset.kvVfh ) {
			return;
		}
		var text = label.textContent.trim();
		if ( ! text ) {
			return;
		}
		label.dataset.kvVfh = '1';
		label.classList.add( 'kv-vfh' );
		label.textContent = '';

		// Für Screenreader bleibt das Wort als Ganzes lesbar.
		var vorlesen = document.createElement( 'span' );
		vorlesen.className = 'screen-reader-text';
		vorlesen.textContent = text;

		// Unsichtbare fette Kopie hält die Breite fest, damit nichts springt.
		var mass = document.createElement( 'span' );
		mass.className = 'kv-vfh__mass';
		mass.setAttribute( 'aria-hidden', 'true' );
		mass.textContent = text;

		var zeichen = document.createElement( 'span' );
		zeichen.className = 'kv-vfh__zeichen';
		zeichen.setAttribute( 'aria-hidden', 'true' );

		var mitte = ( text.length - 1 ) / 2;
		Array.prototype.forEach.call( text, function ( z, i ) {
			var s = document.createElement( 'span' );
			s.className = 'kv-vfh__z';
			s.textContent = z === ' ' ? ' ' : z;
			s.style.setProperty( '--kv-vfh-d', Math.round( Math.abs( i - mitte ) * STAFFEL_MS ) + 'ms' );
			zeichen.appendChild( s );
		} );

		label.appendChild( vorlesen );
		label.appendChild( mass );
		label.appendChild( zeichen );
	}

	function start() {
		document.querySelectorAll( '.kv-nav .wp-block-navigation-item__label' ).forEach( zerlege );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', start );
	} else {
		start();
	}
}() );
