/**
 * Kavotec Scroll-Video: Bildsequenz auf Canvas, gesteuert durch die Scrollposition.
 * Ohne JavaScript oder bei reduzierter Bewegung bleibt das statische Posterbild mit allen Links stehen.
 */
( function () {
	'use strict';

	var el = document.querySelector( '[data-kv-sv]' );
	if ( ! el || ! window.requestAnimationFrame ) {
		return;
	}
	if ( window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
		return;
	}
	var spar = navigator.connection && ( navigator.connection.saveData || /(^|-)2g$/.test( navigator.connection.effectiveType || '' ) );
	if ( spar ) {
		return;
	}

	var cfg;
	try {
		cfg = JSON.parse( el.getAttribute( 'data-kv-sv' ) );
	} catch ( e ) {
		return;
	}

	var buehne = el.querySelector( '.kv-sv__buehne' );
	var canvas = el.querySelector( '.kv-sv__canvas' );
	var ctx = canvas.getContext( '2d' );
	var poster = el.querySelector( '.kv-sv__poster img' );
	var intro = el.querySelector( '.kv-sv__intro' );
	var phasen = Array.prototype.slice.call( el.querySelectorAll( '.kv-sv__phase' ) );
	var balken = el.querySelector( '.kv-sv__fortschritt i' );

	var set = window.innerWidth < 768 ? cfg.sets.mobil : cfg.sets.desktop;
	var n = cfg.frames;
	var bilder = new Array( n );
	var geladen = new Array( n );
	var ziel = 0;
	var aktuell = 0;
	var gezeichnet = -1;
	var sichtbar = true;
	var laeuft = false;
	var dpr = 1;
	var stand = ( cfg.stand && cfg.stand.bilder ) || [];
	var standUrl = set === cfg.sets.desktop ? cfg.stand.desktop : cfg.stand.mobil;
	var standImg = [];
	var standOk = [];
	var p = 0;
	var zuletzt = '';

	el.classList.add( 'kv-sv--aktiv' );
	el.style.setProperty( '--kv-sv-hoehe', cfg.hoehe + 'svh' );
	el.style.setProperty( '--kv-sv-max', cfg.maxBreite + 'px' );
	if ( poster && poster.dataset.start ) {
		poster.src = poster.dataset.start;
	}

	function pfad( i ) {
		return set.url + String( i + 1 ).padStart( 4, '0' ) + '.webp?v=' + encodeURIComponent( cfg.version );
	}

	// Ladereihenfolge: erstes Bild, dann grobes Raster, dann der Rest. So ist früh überall etwas da.
	var reihe = [ 0 ];
	[ 16, 8, 4, 2, 1 ].forEach( function ( schritt ) {
		for ( var i = 0; i < n; i += schritt ) {
			if ( reihe.indexOf( i ) === -1 ) {
				reihe.push( i );
			}
		}
	} );
	var zeiger = 0;
	function ladeNaechstes() {
		if ( zeiger >= reihe.length ) {
			return;
		}
		var i = reihe[ zeiger++ ];
		var img = new Image();
		img.decoding = 'async';
		img.onload = function () {
			geladen[ i ] = true;
			if ( i === 0 ) {
				el.classList.add( 'kv-sv--bereit' );
				ladeStandbilder();
			}
			gezeichnet = -1;
			anstossen();
			ladeNaechstes();
		};
		img.onerror = ladeNaechstes;
		img.src = pfad( i );
		bilder[ i ] = img;
	}

	function ladeStandbilder() {
		stand.forEach( function ( s, k ) {
			var img = new Image();
			img.decoding = 'async';
			img.onload = function () {
				standOk[ k ] = true;
				zuletzt = '';
				anstossen();
			};
			img.src = standUrl + s.bild + '.webp?v=' + encodeURIComponent( cfg.version );
			standImg[ k ] = img;
		} );
	}

	// Deckkraft eines Standbilds. Mit Videozeit: nur ganz nah am Haltepunkt, wo das Video fast steht.
	// Ohne Videozeit (Schlussbild): Überblendung über den Scroll-Fortschritt.
	function deckkraft( s, k ) {
		var a;
		if ( s.t !== null ) {
			a = 1 - Math.abs( aktuell / cfg.fps - s.t ) / cfg.stand.blende;
			// Das vorletzte Standbild bleibt unter dem Schlussbild stehen.
			if ( k === stand.length - 2 && stand[ k + 1 ].t === null && p >= stand[ k + 1 ].von - stand[ k + 1 ].ein ) {
				a = 1;
			}
		} else if ( p >= s.von ) {
			a = 1;
		} else {
			a = s.ein > 0 ? 1 - ( s.von - p ) / s.ein : 0;
		}
		a = Math.max( 0, Math.min( 1, a ) );
		return a * a * ( 3 - 2 * a );
	}

	function naechstesGeladenes( i ) {
		for ( var d = 0; d < n; d++ ) {
			if ( i - d >= 0 && geladen[ i - d ] ) {
				return i - d;
			}
			if ( i + d < n && geladen[ i + d ] ) {
				return i + d;
			}
		}
		return -1;
	}

	function groesse() {
		dpr = Math.min( window.devicePixelRatio || 1, 2 );
		var r = buehne.getBoundingClientRect();
		canvas.width = Math.round( r.width * dpr );
		canvas.height = Math.round( r.height * dpr );
		gezeichnet = -1;
	}

	function zeichne( i ) {
		var img = bilder[ i ];
		// Zwischen zwei Videobildern weich überblenden, damit die Bewegung flüssig bleibt.
		var j = Math.min( n - 1, i + 1 );
		var anteil = geladen[ j ] && j !== i ? Math.max( 0, Math.min( 1, aktuell - i ) ) : 0;
		var cw = canvas.width;
		var ch = canvas.height;
		var iw = img.naturalWidth;
		var ih = img.naturalHeight;
		// Desktop: ganz sichtbar und höchstens maxBreite breit, damit die Auflösung nicht auffällt.
		// Hochformat: Bild etwas breiter als der Schirm, das Auto bleibt mittig und groß genug.
		var s = set === cfg.sets.desktop
			? Math.min( cw / iw, ch / ih, ( cfg.maxBreite * dpr ) / iw )
			: ( cw / ch >= 1 ? Math.max( cw / iw, ch / ih ) : ( cw * 1.3 ) / iw );
		var w = iw * s;
		var h = ih * s;
		ctx.fillStyle = '#000';
		ctx.fillRect( 0, 0, cw, ch );
		var x = ( cw - w ) / 2;
		var y = ( ch - h ) / 2;
		ctx.imageSmoothingQuality = 'high';
		ctx.drawImage( img, x, y, w, h );
		if ( anteil > 0.02 ) {
			ctx.globalAlpha = anteil;
			ctx.drawImage( bilder[ j ], x, y, w, h );
			ctx.globalAlpha = 1;
		}
		stand.forEach( function ( st, k ) {
			var a = deckkraft( st, k );
			if ( a <= 0 || ! standOk[ k ] ) {
				return;
			}
			var si = standImg[ k ];
			var sw = w * st.skala;
			var sh = sw * si.naturalHeight / si.naturalWidth;
			ctx.globalAlpha = a;
			ctx.drawImage( si, x + ( w - sw ) / 2 + st.dx * w, y + ( h - sh ) / 2 + st.dy * h, sw, sh );
			ctx.globalAlpha = 1;
		} );
	}

	function zeitBei( p ) {
		var s = cfg.stops;
		for ( var k = 1; k < s.length; k++ ) {
			if ( p <= s[ k ][ 0 ] ) {
				var a = s[ k - 1 ];
				var b = s[ k ];
				var f = b[ 0 ] === a[ 0 ] ? 0 : ( p - a[ 0 ] ) / ( b[ 0 ] - a[ 0 ] );
				// Weich anfahren und abbremsen, damit das Video an den Haltepunkten fast stillsteht.
				f = f * f * f * ( f * ( f * 6 - 15 ) + 10 );
				return a[ 1 ] + ( b[ 1 ] - a[ 1 ] ) * f;
			}
		}
		return s[ s.length - 1 ][ 1 ];
	}

	function fortschritt() {
		var r = el.getBoundingClientRect();
		var strecke = r.height - window.innerHeight;
		if ( strecke <= 0 ) {
			return 0;
		}
		return Math.min( 1, Math.max( 0, -r.top / strecke ) );
	}

	function aktualisiere() {
		p = fortschritt();
		ziel = Math.min( n - 1, Math.max( 0, zeitBei( p ) * cfg.fps ) );
		intro.classList.toggle( 'is-weg', p > cfg.introBis );
		phasen.forEach( function ( li, i ) {
			var z = cfg.phasen[ i ];
			li.classList.toggle( 'is-aktiv', p >= z[ 0 ] && p <= z[ 1 ] );
		} );
		if ( balken ) {
			balken.style.transform = 'scaleX(' + p.toFixed( 4 ) + ')';
		}
	}

	function schritt() {
		laeuft = false;
		aktualisiere();
		var diff = ziel - aktuell;
		aktuell = Math.abs( diff ) < 0.05 ? ziel : aktuell + diff * 0.22;
		var i = naechstesGeladenes( Math.floor( aktuell ) );
		var schluessel = i + ':' + stand.map( function ( st ) {
			return deckkraft( st, stand.indexOf( st ) ).toFixed( 2 );
		} ).join( ',' ) + ':' + aktuell.toFixed( 2 );
		if ( i !== -1 && ( i !== gezeichnet || schluessel !== zuletzt ) ) {
			zeichne( i );
			gezeichnet = i;
			zuletzt = schluessel;
		}
		if ( sichtbar && aktuell !== ziel ) {
			anstossen();
		}
	}

	function anstossen() {
		if ( ! laeuft ) {
			laeuft = true;
			window.requestAnimationFrame( schritt );
		}
	}

	if ( 'IntersectionObserver' in window ) {
		new IntersectionObserver( function ( eintraege ) {
			sichtbar = eintraege[ 0 ].isIntersecting;
			if ( sichtbar ) {
				anstossen();
			}
		} ).observe( el );
	}

	// Tastaturnutzer: Fokus auf einen Link springt zu seiner Phase.
	phasen.forEach( function ( li, i ) {
		li.addEventListener( 'focusin', function () {
			if ( li.classList.contains( 'is-aktiv' ) ) {
				return;
			}
			var z = cfg.phasen[ i ];
			var r = el.getBoundingClientRect();
			var strecke = r.height - window.innerHeight;
			window.scrollTo( 0, window.scrollY + r.top + strecke * ( ( z[ 0 ] + z[ 1 ] ) / 2 ) );
		} );
	} );

	// Einrasten: Nach dem Scrollen sanft zum nächsten Haltepunkt, damit immer ein scharfes Standbild stehen bleibt.
	var rastTimer = null;
	var rastLaeuft = false;
	function einrasten() {
		var r = el.getBoundingClientRect();
		var strecke = r.height - window.innerHeight;
		if ( ! cfg.rast || ! cfg.rast.length || strecke <= 0 || r.top > 0 || r.bottom < window.innerHeight ) {
			return;
		}
		var q = fortschritt();
		var ziel = cfg.rast.reduce( function ( a, b ) {
			return Math.abs( b - q ) < Math.abs( a - q ) ? b : a;
		} );
		var dy = ( ziel - q ) * strecke;
		if ( Math.abs( dy ) < 4 ) {
			return;
		}
		rastLaeuft = true;
		window.scrollBy( { top: dy, behavior: 'smooth' } );
		window.setTimeout( function () {
			rastLaeuft = false;
		}, 900 );
	}
	function nachScroll() {
		if ( rastLaeuft ) {
			return;
		}
		window.clearTimeout( rastTimer );
		rastTimer = window.setTimeout( einrasten, 220 );
	}
	window.addEventListener( 'scroll', nachScroll, { passive: true } );
	window.addEventListener( 'scroll', anstossen, { passive: true } );
	window.addEventListener( 'resize', function () {
		groesse();
		anstossen();
	} );

	groesse();
	aktualisiere();
	aktuell = ziel;
	ladeNaechstes();
	ladeNaechstes();
	ladeNaechstes();
	ladeNaechstes();
}() );
