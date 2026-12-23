/* Handy: Überschriften ohne Trennung im Wort. Passt das längste Wort nicht
   in die Zeile, wird die Schrift dieser Überschrift so weit verkleinert,
   bis es passt (2026-12-23). */
(function () {
	var mq = window.matchMedia('(max-width: 600px)');
	var sel = 'h1, h2, h3, .kv-sv__titel';
	function laengstesWort(h) {
		var max = 0, w = document.createTreeWalker(h, NodeFilter.SHOW_TEXT), n, r = document.createRange();
		while ((n = w.nextNode())) {
			var re = /\S+/g, m;
			while ((m = re.exec(n.textContent))) {
				r.setStart(n, m.index); r.setEnd(n, m.index + m[0].length);
				var b = r.getBoundingClientRect().width;
				if (b > max) max = b;
			}
		}
		return max;
	}
	function passe() {
		document.querySelectorAll(sel).forEach(function (h) {
			h.style.removeProperty('font-size');
			if (!mq.matches || !h.offsetParent) return;
			var breite = h.clientWidth, wort = laengstesWort(h);
			if (breite > 0 && wort > breite) {
				var fs = parseFloat(getComputedStyle(h).fontSize);
				h.style.setProperty('font-size', Math.floor(fs * (breite - 2) / wort * 10) / 10 + 'px', 'important');
			}
		});
	}
	var t;
	function spaeter() { clearTimeout(t); t = setTimeout(passe, 120); }
	if (document.fonts && document.fonts.ready) document.fonts.ready.then(passe);
	window.addEventListener('load', passe);
	window.addEventListener('resize', spaeter);
	passe();
})();
