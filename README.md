# Kavotec Website

Statische Website (HTML, CSS, JS) ohne Build-Schritt.

## Lokale Vorschau

```bash
npx serve -l 3000
```

`serve.json` aktiviert Clean URLs: `/kontakt` liefert `kontakt.html` aus, Links werden ohne `.html` geschrieben.

## Struktur

- `index.html` und weitere Seiten im Wurzelverzeichnis
- `assets/img/` Bilder (Herkunft und Lizenz siehe `docs/BILDLIZENZEN.md`)
- `assets/css/`, `assets/js/` Styles und Skripte
- `docs/` interne Unterlagen, **nicht** mit auf den Webserver laden
- `CLAUDE.md` verbindliche Projektanweisungen
