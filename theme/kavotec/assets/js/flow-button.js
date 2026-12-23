/**
 * Flow-Buttons: ergänzt Links mit der Klasse kv-flow (bzw. die Kontaktband-Wege)
 * um Pfeile und Füllkreis. Ohne JS bleibt der Link ein normaler Pillen-Button.
 */
( function () {
	var pfeil = function ( seite ) {
		return '<svg class="kv-flow__pfeil kv-flow__pfeil--' + seite + '" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>';
	};
	var links = document.querySelectorAll( '.kv-kontaktband__wege a, a.kv-flow--js, .kv-einstieg .kv-pfeil' );
	Array.prototype.forEach.call( links, function ( a ) {
		if ( a.querySelector( '.kv-flow__text' ) ) {
			return;
		}
		var text = document.createElement( 'span' );
		text.className = 'kv-flow__text';
		while ( a.firstChild ) {
			text.appendChild( a.firstChild );
		}
		a.classList.add( 'kv-flow' );
		a.insertAdjacentHTML( 'afterbegin', pfeil( 'links' ) );
		a.appendChild( text );
		a.insertAdjacentHTML( 'beforeend', '<span class="kv-flow__kreis" aria-hidden="true"></span>' + pfeil( 'rechts' ) );
	} );
}() );
