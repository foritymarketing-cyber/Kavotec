/**
 * Startseite, Sektion „Ihr Fachbetrieb in Mainz“: Vollbild-Hintergrundbild mit Parallax.
 * Wie auf der Vorlage gleitet das Bild beim Scrollen gleichmäßig langsamer als die Seite
 * (Verschiebung proportional zur Lage der Sektion), Texte gleiten beim Hereinscrollen ein.
 * Ohne JavaScript bleibt die Sektion mit Bild daneben, bei reduzierter Bewegung ohne Animation.
 */
( function () {
	'use strict';

	var daten = window.kavotecFachbetriebBild || {};
	var titel = document.getElementById( 'kv-ueber-titel' );
	var sektion = titel && titel.closest( 'section' );
	if ( ! sektion || ! daten.desktop ) {
		return;
	}
	var ruhig = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	var ebene = document.createElement( 'div' );
	ebene.className = 'kv-lb__ebene kv-fb__ebene';
	ebene.setAttribute( 'aria-hidden', 'true' );
	var bild = document.createElement( 'img' );
	bild.alt = '';
	bild.decoding = 'async';
	bild.loading = 'lazy';
	bild.src = daten.desktop;
	bild.srcset = daten.mobil + ' 1080w, ' + daten.desktop + ' 1920w';
	bild.sizes = '100vw';
	ebene.appendChild( bild );
	sektion.insertBefore( ebene, sektion.firstChild );
	sektion.classList.add( 'kv-lb', 'kv-fb' );

	if ( ruhig ) {
		return;
	}
	sektion.classList.add( 'kv-lb--animiert' );

	var text = sektion.querySelector( '.kv-split__text' );
	var teile = text ? Array.prototype.slice.call( text.children ) : [];
	teile.forEach( function ( el, i ) {
		el.classList.add( 'kv-lb__teil' );
		el.style.transitionDelay = Math.min( i, 7 ) * 90 + 'ms';
	} );
	if ( 'IntersectionObserver' in window ) {
		var beob = new IntersectionObserver( function ( eintraege ) {
			eintraege.forEach( function ( e ) {
				if ( e.isIntersecting ) {
					e.target.classList.add( 'ist-sichtbar' );
					beob.unobserve( e.target );
				}
			} );
		}, { rootMargin: '0px 0px -12% 0px' } );
		teile.forEach( function ( el ) { beob.observe( el ); } );
	} else {
		teile.forEach( function ( el ) { el.classList.add( 'ist-sichtbar' ); } );
	}

	// Wo der Browser scrollgesteuerte CSS-Animationen kann (Chrome, Safari 26+), läuft der Parallax
	// komplett in CSS auf der Grafikkarte (style.css, animation-timeline). Das ist auf Handys flüssig,
	// weil dort Scroll-Ereignisse beim Wischen nur verzögert ankommen. Sonst rechnet dieses Skript.
	if ( window.CSS && CSS.supports && CSS.supports( 'animation-timeline: view()' ) ) {
		sektion.classList.add( 'kv-lb--css' );
		return;
	}

	// Parallax wie Vorlage: Bild verschiebt sich um 22 % der Scrollstrecke gegen die Sektion.
	var geplant = false;
	function aktualisiere() {
		geplant = false;
		var r = sektion.getBoundingClientRect();
		var vh = window.innerHeight;
		if ( r.bottom < -50 || r.top > vh + 50 ) {
			return;
		}
		var grenze = ebene.offsetHeight * 0.24;
		var y = Math.max( -grenze, Math.min( grenze, -r.top * 0.22 ) );
		bild.style.transform = 'translate3d(0,' + y.toFixed( 1 ) + 'px,0)';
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
