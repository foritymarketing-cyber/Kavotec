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
	var mitte = 0; // 0 = Auto oben (Seitenstart), 1 = Auto mittig (nur Hochformat).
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
		// Hochformat: Bild genau so breit wie der Schirm, damit das Auto nicht über den Rand ragt.
		var hochformat = cw / ch < 1;
		var s = set === cfg.sets.desktop
			? Math.min( cw / iw, ch / ih, ( cfg.maxBreite * dpr ) / iw )
			: ( hochformat ? cw / iw : Math.max( cw / iw, ch / ih ) );
		var w = iw * s;
		var h = ih * s;
		ctx.fillStyle = '#000';
		ctx.fillRect( 0, 0, cw, ch );
		var x = ( cw - w ) / 2;
		var y = ( ch - h ) / 2;
		if ( hochformat ) {
			// Beim Seitenstart steht das Auto im oberen Drittel über dem Einleitungstext
			// und gleitet mit Beginn des Scrollens in die Bildschirmmitte.
			y = ch * ( 0.33 + 0.17 * mitte ) - h / 2;
		}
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
		// Feste Ausblendung an den Bildrändern: Spiegelung und Bildkante verschwinden
		// in jedem Bild an derselben Stelle, so wirkt kein Rand, als würde er wandern.
		var unten = ctx.createLinearGradient( 0, y + h * 0.80, 0, y + h * 0.90 );
		unten.addColorStop( 0, 'rgba(0,0,0,0)' );
		unten.addColorStop( 1, '#000' );
		ctx.fillStyle = unten;
		ctx.fillRect( 0, y + h * 0.80, cw, ch - ( y + h * 0.80 ) );
		var rand = w * 0.04;
		var links = ctx.createLinearGradient( x, 0, x + rand, 0 );
		links.addColorStop( 0, '#000' );
		links.addColorStop( 1, 'rgba(0,0,0,0)' );
		ctx.fillStyle = links;
		ctx.fillRect( 0, 0, x + rand, ch );
		var rechts = ctx.createLinearGradient( x + w - rand, 0, x + w, 0 );
		rechts.addColorStop( 0, 'rgba(0,0,0,0)' );
		rechts.addColorStop( 1, '#000' );
		ctx.fillStyle = rechts;
		ctx.fillRect( x + w - rand, 0, cw - ( x + w - rand ), ch );
	}

	// Scroll-Fortschritt -> Videozeit. Zwischen zwei Haltepunkten weich anfahren und abbremsen,
	// dazwischen gleichmäßig. Stops mit drittem Wert 1 sind Zwischenpunkte ohne Halt: Sie
	// verteilen den Scrollweg innerhalb eines Abschnitts um (z. B. Drehung langsamer).
	function zeitBei( p ) {
		var s = cfg.stops;
		for ( var k = 1; k < s.length; k++ ) {
			if ( p <= s[ k ][ 0 ] ) {
				var ia = k - 1;
				var ib = k;
				while ( ia > 0 && s[ ia ][ 2 ] ) {
					ia--;
				}
				while ( ib < s.length - 1 && s[ ib ][ 2 ] ) {
					ib++;
				}
				var A = s[ ia ];
				var B = s[ ib ];
				if ( A[ 1 ] === B[ 1 ] || B[ 0 ] === A[ 0 ] ) {
					return A[ 1 ];
				}
				var f = ( p - A[ 0 ] ) / ( B[ 0 ] - A[ 0 ] );
				var e = 0.2;
				f = f < e ? ( f * f ) / ( 2 * e * ( 1 - e ) )
					: f > 1 - e ? 1 - ( ( 1 - f ) * ( 1 - f ) ) / ( 2 * e * ( 1 - e ) )
					: ( f - e / 2 ) / ( 1 - e );
				var pp = A[ 0 ] + ( B[ 0 ] - A[ 0 ] ) * f;
				for ( var j = ia + 1; j <= ib; j++ ) {
					if ( pp <= s[ j ][ 0 ] || j === ib ) {
						var u = s[ j ][ 0 ] === s[ j - 1 ][ 0 ] ? 0 : ( pp - s[ j - 1 ][ 0 ] ) / ( s[ j ][ 0 ] - s[ j - 1 ][ 0 ] );
						return s[ j - 1 ][ 1 ] + ( s[ j ][ 1 ] - s[ j - 1 ][ 1 ] ) * Math.max( 0, Math.min( 1, u ) );
					}
				}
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
		var k = Math.min( 1, Math.max( 0, p / cfg.introBis ) );
		mitte = k * k * ( 3 - 2 * k );
		ziel = Math.min( n - 1, Math.max( 0, zeitBei( p ) * cfg.fps ) );
		// Hochformat: Text blendet aus, sobald das Auto Richtung Mitte zu gleiten beginnt.
		var hoch = window.innerWidth < window.innerHeight;
		intro.classList.toggle( 'is-weg', hoch ? mitte > 0.001 : p > cfg.introBis );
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
		} ).join( ',' ) + ':' + aktuell.toFixed( 2 ) + ':' + mitte.toFixed( 3 );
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

	// Einrasten: Wer von einem Standbild aus losscrollt und aufhört, wird in derselben
	// Richtung automatisch bis zum nächsten Standbild weitergeführt.
	var rastTimer = null;
	var fahrt = null;
	var rastLaeuft = false;
	var rastEndeTimer = null;
	var letzterRast = 0; // Index des zuletzt erreichten Haltepunkts
	function rastIndexBei( q ) {
		var best = 0;
		cfg.rast.forEach( function ( v, i ) {
			if ( Math.abs( v - q ) < Math.abs( cfg.rast[ best ] - q ) ) {
				best = i;
			}
		} );
		return best;
	}
	function einrasten() {
		var r = el.getBoundingClientRect();
		var strecke = r.height - window.innerHeight;
		if ( ! cfg.rast || ! cfg.rast.length || strecke <= 0 ) {
			return;
		}
		if ( r.top > 0 || r.bottom < window.innerHeight ) {
			letzterRast = r.top > 0 ? 0 : cfg.rast.length - 1;
			return;
		}
		var q = fortschritt();
		var basis = cfg.rast[ letzterRast ];
		var ziel;
		var naechster = rastIndexBei( q );
		if ( Math.abs( q - cfg.rast[ naechster ] ) * strecke < 80 ) {
			ziel = naechster; // fast an einem Standbild: dort einrasten
		} else if ( q > basis ) {
			ziel = letzterRast;
			while ( ziel < cfg.rast.length - 1 && cfg.rast[ ziel ] <= q + 0.002 ) {
				ziel++;
			}
		} else {
			ziel = letzterRast;
			while ( ziel > 0 && cfg.rast[ ziel ] >= q - 0.002 ) {
				ziel--;
			}
		}
		letzterRast = ziel;
		var dy = ( cfg.rast[ ziel ] - q ) * strecke;
		if ( Math.abs( dy ) < 4 ) {
			return;
		}
		rastLaeuft = true;
		window.scrollBy( { top: dy, behavior: 'smooth' } );
		window.clearTimeout( rastEndeTimer );
		rastEndeTimer = window.setTimeout( function () {
			rastLaeuft = false;
		}, Math.min( 2500, 700 + Math.abs( dy ) * 0.6 ) );
	}
	function nachScroll() {
		if ( rastLaeuft || fahrt ) {
			return;
		}
		window.clearTimeout( rastTimer );
		rastTimer = window.setTimeout( einrasten, 220 );
	}
	if ( 'onscrollend' in window ) {
		window.addEventListener( 'scrollend', function () {
			if ( rastLaeuft && ! fahrt ) {
				window.clearTimeout( rastEndeTimer );
				rastLaeuft = false;
			}
		} );
	}
	letzterRast = rastIndexBei( fortschritt() );

	// Eine Scrollgeste = ein Standbild weiter. Mausrad, Trackpad, Touch und Tasten werden im
	// Video abgefangen; die Seite fährt selbst zum nächsten Haltepunkt, egal wie kräftig die
	// Geste war. Am ersten und letzten Haltepunkt scrollt die Seite normal weiter.
	var gestenEnde = 0;
	function imVideo() {
		var r = el.getBoundingClientRect();
		return r.top <= 1 && r.bottom >= window.innerHeight - 1;
	}
	function fahreZu( idx ) {
		var r = el.getBoundingClientRect();
		var strecke = r.height - window.innerHeight;
		var start = window.scrollY;
		var ziel = start + r.top + cfg.rast[ idx ] * strecke;
		// Dauer nach Scrollweg: Abschnitte mit mehr Weg (z. B. die langsamere Drehung) dauern länger.
		var s0 = cfg.stops;
		var proSek = ( s0[ 2 ][ 0 ] - s0[ 1 ][ 0 ] ) / ( s0[ 2 ][ 1 ] - s0[ 1 ][ 1 ] );
		var dauer = Math.min( 3800, 380 + Math.abs( cfg.rast[ idx ] - fortschritt() ) / proSek * 140 );
		var t0 = null;
		letzterRast = idx;
		rastLaeuft = true;
		window.clearTimeout( rastTimer );
		if ( fahrt ) {
			window.cancelAnimationFrame( fahrt );
		}
		function tick( ts ) {
			if ( t0 === null ) {
				t0 = ts;
			}
			var u = Math.min( 1, ( ts - t0 ) / dauer );
			var k = u < 0.5 ? 2 * u * u : 1 - Math.pow( -2 * u + 2, 2 ) / 2;
			window.scrollTo( 0, start + ( ziel - start ) * k );
			if ( u < 1 ) {
				fahrt = window.requestAnimationFrame( tick );
			} else {
				fahrt = null;
				window.setTimeout( function () {
					rastLaeuft = false;
					if ( vorgemerkt ) {
						var d = vorgemerkt;
						vorgemerkt = 0;
						geste( d );
					}
				}, 60 );
			}
		}
		fahrt = window.requestAnimationFrame( tick );
	}
	// Liefert true, wenn die Geste abgefangen wurde.
	function geste( richtung ) {
		if ( ! cfg.rast || cfg.rast.length < 2 || ! imVideo() ) {
			return false;
		}
		var q = fortschritt();
		var idx = fahrt ? letzterRast : rastIndexBei( q );
		var ziel;
		if ( fahrt ) {
			return true; // läuft schon: weitere Impulse derselben Geste schlucken
		}
		if ( richtung > 0 ) {
			ziel = cfg.rast[ idx ] > q + 0.002 ? idx : idx + 1;
			if ( ziel > cfg.rast.length - 1 ) {
				return false; // Ende: normal weiterscrollen
			}
		} else {
			ziel = cfg.rast[ idx ] < q - 0.002 ? idx : idx - 1;
			if ( ziel < 0 ) {
				return false;
			}
		}
		fahreZu( ziel );
		return true;
	}
	// Neue Geste erkennen: Pause seit dem letzten Impuls, Richtungswechsel oder wieder
	// stärker werdende Impulse (ein neuer Wisch statt des abklingenden Trackpad-Nachlaufs).
	var vorgemerkt = 0;
	var letzteStaerke = 0;
	var letzteRichtung = 0;
	var gestenStart = 0;
	var tiefst = 0;
	window.addEventListener( 'wheel', function ( ev ) {
		if ( ! imVideo() || Math.abs( ev.deltaY ) < Math.abs( ev.deltaX ) ) {
			return;
		}
		var jetzt = Date.now();
		var staerke = Math.abs( ev.deltaY );
		var richtung = ev.deltaY > 0 ? 1 : -1;
		var neu = jetzt - gestenEnde > 180 || richtung !== letzteRichtung || ( ! fahrt && jetzt - gestenStart > 350 && staerke > tiefst * 3 && staerke > 20 );
		if ( neu ) {
			gestenStart = jetzt;
		}
		gestenEnde = jetzt;
		letzteStaerke = staerke;
		letzteRichtung = richtung;
		tiefst = neu ? staerke : Math.min( tiefst, staerke );
		if ( fahrt ) {
			ev.preventDefault(); // während der Fahrt alles schlucken, am Standbild wird angehalten
			return;
		}
		if ( neu && geste( richtung ) ) {
			ev.preventDefault();
			return;
		}
		var q = fortschritt();
		if ( ! neu && q > 0.001 && q < 0.999 ) {
			ev.preventDefault(); // Nachlauf der letzten Geste schlucken
		}
	}, { passive: false } );
	var touchY = null;
	var touchGefangen = false;
	window.addEventListener( 'touchstart', function ( ev ) {
		touchY = ev.touches.length === 1 ? ev.touches[ 0 ].clientY : null;
		touchGefangen = false;
	}, { passive: true } );
	window.addEventListener( 'touchmove', function ( ev ) {
		if ( touchY === null ) {
			return;
		}
		var dy = touchY - ev.touches[ 0 ].clientY;
		if ( touchGefangen || fahrt ) {
			ev.preventDefault();
			return;
		}
		if ( Math.abs( dy ) > 12 && geste( dy > 0 ? 1 : -1 ) ) {
			touchGefangen = true;
			ev.preventDefault();
		}
	}, { passive: false } );
	window.addEventListener( 'keydown', function ( ev ) {
		if ( ev.defaultPrevented || ev.altKey || ev.ctrlKey || ev.metaKey ) {
			return;
		}
		var tag = ( document.activeElement && document.activeElement.tagName ) || '';
		if ( /INPUT|TEXTAREA|SELECT/.test( tag ) ) {
			return;
		}
		var vor = [ 'ArrowDown', 'PageDown', ' ' ].indexOf( ev.key ) !== -1 && ! ( ev.key === ' ' && ev.shiftKey );
		var zurueck = [ 'ArrowUp', 'PageUp' ].indexOf( ev.key ) !== -1 || ( ev.key === ' ' && ev.shiftKey );
		if ( ( vor || zurueck ) && geste( vor ? 1 : -1 ) ) {
			ev.preventDefault();
		}
	} );
	window.addEventListener( 'scroll', nachScroll, { passive: true } );
	window.addEventListener( 'scroll', anstossen, { passive: true } );
	window.addEventListener( 'resize', function () {
		groesse();
		anstossen();
	} );

	// Beim Laden immer oben im Hero starten: Der Browser soll die alte Scrollposition
	// nicht wiederherstellen, sonst rastet die Seite mitten im Video ein.
	// Überspringen-Button: springt ans Ende des Videos, zum Inhalt darunter.
	var skip = el.querySelector( '.kv-sv__skip' );
	if ( skip ) {
		skip.hidden = false;
		// Richtung merken: Wer nach unten scrollt, springt ans Videoende, wer von unten
		// wieder hochscrollt, ganz nach oben zum Anfang.
		var hoch = false;
		var skipLaeuft = false;
		var altY = window.scrollY;
		// Erst einblenden, sobald gescrollt wird (beim Öffnen der Seite noch unsichtbar).
		var gescrollt = false;
		skip.classList.add( 'is-weg' );
		skip.addEventListener( 'click', function () {
			var r = el.getBoundingClientRect();
			var kopf = parseFloat( getComputedStyle( document.documentElement ).getPropertyValue( '--kv-header-h' ) ) || 0;
			var nachOben = hoch;
			skipLaeuft = true;
			rastLaeuft = true;
			window.clearTimeout( rastTimer );
			if ( fahrt ) {
				window.cancelAnimationFrame( fahrt );
				fahrt = null;
			}
			window.scrollTo( { top: nachOben ? 0 : window.scrollY + r.bottom - kopf, behavior: 'smooth' } );
			window.setTimeout( function () {
				rastLaeuft = false;
				skipLaeuft = false;
				letzterRast = rastIndexBei( fortschritt() );
			}, 1500 );
			var ziel = nachOben ? null : el.nextElementSibling && el.nextElementSibling.querySelector( 'h1, h2, a, button, [tabindex]' );
			if ( ziel ) {
				window.setTimeout( function () {
					ziel.focus( { preventScroll: true } );
				}, 900 );
			}
		} );
		function skipStand() {
			var y = window.scrollY;
			if ( Math.abs( y - altY ) > 2 && ! skipLaeuft ) {
				hoch = y < altY;
				gescrollt = true;
			}
			altY = y;
			var q = fortschritt();
			skip.classList.toggle( 'is-weg', ! gescrollt || ( hoch ? q < 0.03 : q > 0.97 ) );
			skip.setAttribute( 'aria-label', hoch ? 'Video überspringen, zum Seitenanfang' : 'Video überspringen, zum Inhalt darunter' );
		}
		window.addEventListener( 'scroll', skipStand, { passive: true } );
	}

	if ( 'scrollRestoration' in window.history ) {
		window.history.scrollRestoration = 'manual';
	}
	// Ausnahme: Wer im Video auf einen Link klickt und danach mit dem Zurück-Button zur
	// Startseite kommt, landet wieder an dieser Stelle. Logo, Menü, Neuladen und Aufrufe
	// von außen beginnen oben.
	var merkKey = 'kvSvPos';
	var navTyp = '';
	try {
		var nav = window.performance.getEntriesByType( 'navigation' )[ 0 ];
		navTyp = nav ? nav.type : '';
	} catch ( e ) {}
	var gemerkt = null;
	try {
		gemerkt = JSON.parse( window.sessionStorage.getItem( merkKey ) || 'null' );
	} catch ( e ) {}
	if ( ! navTyp && window.performance && window.performance.navigation ) {
		navTyp = window.performance.navigation.type === 2 ? 'back_forward' : ''; // ältere Safari
	}
	function stelleHer( y ) {
		window.scrollTo( 0, y );
		letzterRast = rastIndexBei( fortschritt() );
		anstossen();
	}
	if ( gemerkt && navTyp === 'back_forward' && Date.now() - gemerkt.zeit < 3600000 ) {
		var zielY = gemerkt.y;
		stelleHer( zielY );
		// Safari setzt die Position nach dem Laden teils noch einmal zurück: kurz nachziehen.
		window.requestAnimationFrame( function () {
			if ( Math.abs( window.scrollY - zielY ) > 2 ) {
				stelleHer( zielY );
			}
		} );
		window.addEventListener( 'load', function () {
			if ( Math.abs( window.scrollY - zielY ) > 2 ) {
				stelleHer( zielY );
			}
		} );
	} else if ( ! window.location.hash ) {
		window.scrollTo( 0, 0 );
	}
	try {
		window.sessionStorage.removeItem( merkKey );
	} catch ( e ) {}
	el.addEventListener( 'click', function ( ev ) {
		if ( ev.target.closest && ev.target.closest( 'a[href]' ) ) {
			try {
				window.sessionStorage.setItem( merkKey, JSON.stringify( { y: window.scrollY, zeit: Date.now() } ) );
			} catch ( e ) {}
		}
	} );
	// Aus dem Zurück-Cache des Browsers: Position bleibt erhalten, nur neu zeichnen.
	// Safari holt die Seite beim Zurück oft unverändert aus dem Cache (bfcache), setzt
	// dabei mit scrollRestoration 'manual' aber die Position nach oben: hier wiederherstellen.
	window.addEventListener( 'pageshow', function ( ev ) {
		if ( ! ev.persisted ) {
			return;
		}
		var g = null;
		try {
			g = JSON.parse( window.sessionStorage.getItem( merkKey ) || 'null' );
			window.sessionStorage.removeItem( merkKey );
		} catch ( e ) {}
		groesse();
		if ( g && Date.now() - g.zeit < 3600000 ) {
			stelleHer( g.y );
		} else {
			anstossen();
		}
	} );

	groesse();
	aktualisiere();
	aktuell = ziel;
	ladeNaechstes();
	ladeNaechstes();
	ladeNaechstes();
	ladeNaechstes();
}() );
