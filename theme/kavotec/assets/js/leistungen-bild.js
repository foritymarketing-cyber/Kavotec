/**
 * Startseite, Sektion „Was wir für Ihr Fahrzeug tun“: Hintergrundbild mit Parallax.
 * Das Bild gleitet beim Scrollen langsamer als die Seite und blendet beim Verlassen ab,
 * Überschrift und Leistungen gleiten beim Hereinscrollen von unten ein.
 * Ohne JavaScript oder bei reduzierter Bewegung bleibt die Sektion wie gehabt (ohne Animation).
 */
( function () {
	'use strict';

	var daten = window.kavotecLeistungenBild || {};
	var liste = document.querySelector( '.kv-section__kopf + .kv-leistungen' );
	if ( ! liste || ! daten.desktop ) {
		return;
	}
	var sektion = liste.parentElement;
	var ruhig = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	// Bildebene einsetzen (dekorativ, daher leeres alt).
	var ebene = document.createElement( 'div' );
	ebene.className = 'kv-lb__ebene';
	ebene.setAttribute( 'aria-hidden', 'true' );
	var bild = document.createElement( 'img' );
	bild.alt = '';
	bild.decoding = 'async';
	bild.loading = 'lazy';
	bild.src = daten.desktop;
	bild.srcset = daten.mobil + ' 1080w, ' + daten.desktop + ' 1742w';
	bild.sizes = '100vw';
	ebene.appendChild( bild );
	sektion.insertBefore( ebene, sektion.firstChild );
	sektion.classList.add( 'kv-lb' );

	if ( ruhig ) {
		return;
	}
	sektion.classList.add( 'kv-lb--animiert' );

	// Titel und Beschreibung in eine Maske packen: der Text steigt beim Einblenden hinter einer Kante hoch.
	Array.prototype.forEach.call( liste.querySelectorAll( 'a > strong, a > span' ), function ( el ) {
		var innen = document.createElement( 'span' );
		innen.className = 'kv-lb__maske';
		while ( el.firstChild ) {
			innen.appendChild( el.firstChild );
		}
		el.appendChild( innen );
	} );

	// Inhalte einblenden, sobald sie ins Bild kommen.
	var teile = [ sektion.querySelector( '.kv-section__kopf' ) ].concat( Array.prototype.slice.call( liste.children ) );
	teile.forEach( function ( el, i ) {
		if ( el ) {
			el.classList.add( 'kv-lb__teil' );
			el.style.transitionDelay = Math.min( i, 7 ) * 70 + 'ms';
		}
	} );
	if ( 'IntersectionObserver' in window ) {
		var beob = new IntersectionObserver( function ( eintraege ) {
			var k = 0;
			eintraege.forEach( function ( e ) {
				if ( e.isIntersecting ) {
					// Was gleichzeitig hereinkommt, baut sich nacheinander auf.
					e.target.style.setProperty( '--kv-d', ( k++ * 130 ) + 'ms' );
					e.target.classList.add( 'ist-sichtbar' );
					beob.unobserve( e.target );
				}
			} );
		}, { rootMargin: '0px 0px -12% 0px' } );
		teile.forEach( function ( el ) { if ( el ) { beob.observe( el ); } } );
	} else {
		teile.forEach( function ( el ) { if ( el ) { el.classList.add( 'ist-sichtbar' ); } } );
	}

	// Wo der Browser scrollgesteuerte CSS-Animationen kann (Chrome, Safari 26+), läuft der Parallax
	// komplett in CSS auf der Grafikkarte (style.css, animation-timeline). Das ist auf Handys flüssig,
	// weil dort Scroll-Ereignisse beim Wischen nur verzögert ankommen. Sonst rechnet dieses Skript.
	if ( window.CSS && CSS.supports && CSS.supports( 'animation-timeline: view()' ) ) {
		sektion.classList.add( 'kv-lb--css' );
		return;
	}

	// Parallax: Fortschritt 0 (Sektion kommt unten herein) bis 1 (Sektion verlässt oben den Bildschirm).
	var geplant = false;
	function aktualisiere() {
		geplant = false;
		var r = sektion.getBoundingClientRect();
		var vh = window.innerHeight;
		var p = ( vh - r.top ) / ( vh + r.height );
		if ( p < -0.05 || p > 1.05 ) {
			return;
		}
		p = Math.max( 0, Math.min( 1, p ) );
		var y = ( p - 0.5 ) * 24; // -12 % bis +12 % der Ebenenhöhe
		var raus = Math.max( 0, ( p - 0.6 ) / 0.4 ); // ab 60 % abblenden
		bild.style.transform = 'translate3d(0,' + y.toFixed( 2 ) + '%,0) scale(' + ( 1.08 - p * 0.08 ).toFixed( 3 ) + ')';
		bild.style.opacity = ( 1 - raus * 0.7 ).toFixed( 3 );
	}
	function planen() {
		if ( ! geplant ) {
			geplant = true;
			window.requestAnimationFrame( aktualisiere );
		}
	}
	window.addEventListener( 'scroll', planen, { passive: true } );
	window.addEventListener( 'resize', planen );
	aktualisiere();
}() );
