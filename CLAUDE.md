# Projektanweisungen

Dieses Dokument gilt für alle Arbeiten von Claude Code an diesem Projekt (Website).

Die Website wird als individuelles WordPress-Block-Theme (`theme/kavotec`) mit eigenem Funktions-Plugin (`plugin/kavotec-core`) entwickelt. Anforderungen stehen in `MASTER-PROMPT.md`, Phasen und Architektur in `PROJECT-PLAN.md`.

## Lokale Vorschau zu Sitzungsbeginn (immer)

Zu Beginn **jeder** Session ist automatisch die lokale WordPress-Vorschau zu öffnen, ohne dass danach gefragt werden muss. Ziel: Ich öffne die Website jederzeit in der Vorschau und klicke über die Navigationsleiste selbst zwischen den Seiten.

- **Umgebung:** WordPress läuft in der App „Local“ unter `http://kavotec.local`. Theme und Plugin sind per Symlink aus diesem Repo eingebunden.
- Läuft die Site in Local nicht, mich bitten, sie in Local zu starten (Local lässt sich nicht zuverlässig per Kommandozeile starten), danach die Vorschau über die Preview-Funktion öffnen.
- **URLs:** Permalinks `/%postname%/`, also sprechende URLs mit abschließendem Schrägstrich wie auf der bisherigen Seite (z. B. `/kontakt/`). Links immer ohne `.html` und ohne `?p=`-Parameter.
- Navigation prüfen: Links und Routing funktionieren, keine kaputten Pfade, keine 404.
- Solange die Local-Site noch nicht eingerichtet ist (vor Phase 2), entfällt die Vorschau. Das kurz melden.
- Schlägt etwas fehl (Site nicht erreichbar, Datenbankfehler, Symlink kaputt), das Problem kurz melden.

## Grundprinzip

Eine Änderung gilt erst als abgeschlossen, wenn sie die Prüfung unten ohne offene kritische Punkte durchlaufen hat. Probleme zuerst selbst beheben (sofern eindeutig) oder nachfragen.

Ablauf bei jeder Aufgabe:

1. Änderung umsetzen (Entwurf).
2. Selbstprüfung anhand der Checkliste durchführen und Ergebnis kurz zusammenfassen (was geprüft, was ggf. angepasst wurde).
3. Nur wenn alle relevanten Punkte erfüllt sind: Änderung als final markieren.
4. Bei Unklarheiten, fehlenden Informationen oder mehreren sinnvollen Optionen **aktiv nachfragen**, nicht raten und keine stillschweigenden Annahmen treffen.

## Vorgaben prüfen vor jeder Änderung (immer)

Vor jeder Änderung prüfen, ob es im Projekt bereits Vorgaben dazu gibt, zum Beispiel in dieser Datei, in `MASTER-PROMPT.md`, `PROJECT-PLAN.md`, `docs/`, in Kommentaren im Code (etwa `config.php`) oder in getroffenen Entscheidungen.

- Gibt es Vorgaben, die Änderung daran ausrichten und die Vorgaben einhalten.
- Mich in der Antwort ausdrücklich darauf hinweisen, dass es Vorgaben gibt: welche, wo sie stehen und wie sie berücksichtigt wurden.
- Widerspricht mein Wunsch einer Vorgabe, nicht stillschweigend eine Seite wählen, sondern auf den Widerspruch hinweisen und nachfragen.

## Sitemap-Pflege (immer)

WordPress erzeugt die Sitemap automatisch (`/wp-sitemap.xml`). Betrifft eine Änderung die Seitenstruktur (neue Seite, gelöschte Seite, geänderte URL, neuer Inhaltstyp oder neue Taxonomie), wird die Sitemap im selben Arbeitsschritt geprüft, nicht erst auf Nachfrage:

- Neue indexierbare URLs erscheinen in der Sitemap, Seiten mit Noindex und unerwünschte Bereiche (z. B. Autorenarchive) nicht.
- Entfernte Seiten sind nicht mehr enthalten.
- Bei geänderten URLs: 301-Weiterleitung von der alten auf die neue URL einrichten und testen (siehe SEO).
- Am Ende kurz bestätigen, dass die Sitemap geprüft wurde, oder dass keine Änderung nötig war.

## Checkliste vor jeder Änderung

### Umfang der Prüfung

Die Prüfung richtet sich nach der Art der Änderung:

- **Rein textliche Änderungen** (Tippfehler, Wortlaut, Formulierungen ohne neue Aussagen): nur **Marketing** und **SEO** prüfen. Die übrigen Bereiche nur, wenn der Text rechtlich relevante Aussagen enthält (Preise, Widerruf, Datenschutz, Kontaktdaten).
- **Alle anderen Änderungen** (Code, Formulare, Skripte, Einbindungen, Struktur, neue Seiten): alle vier Bereiche prüfen.

### 1. Cybersecurity
- Keine sensiblen Daten (API-Keys, Passwörter, Tokens, personenbezogene Daten) im Code, in Kommentaren oder Logs.
- Nutzereingaben validiert und escaped (XSS, SQL-Injection, CSRF), falls relevant.
- Keine unsicheren oder veralteten Abhängigkeiten, keine unnötig freizügigen Berechtigungen.
- Externe Ressourcen (Scripts, iFrames, Links) vertrauenswürdig und abgesichert (z. B. `rel="noopener noreferrer"`, CSP).

### 2. Rechtliches
- DSGVO-konform (Formulare, Tracking, Cookies, Newsletter-Anmeldung).
- Impressum, Datenschutzerklärung oder AGB betroffen und ggf. anzupassen.
- Keine urheberrechtlich geschützten Inhalte (Bilder, Texte, Schriften) ohne Lizenz.
- Pflichtangaben (Preise, Widerrufsrecht, Kontaktdaten) korrekt und vollständig, falls betroffen.

### 3. Marketing
- Konsistent mit Tonalität, Markenbotschaft und Zielgruppenansprache.
- Call-to-Actions klar, sinnvoll platziert und nicht widersprüchlich.
- Tracking und Analytics (falls vorhanden) nicht versehentlich beschädigt.
- Professionell und vertrauenswürdig: keine Tippfehler, keine irreführenden Aussagen.

### 4. SEO
- Meta-Title, Meta-Description und Überschriftenstruktur (H1–H3) sinnvoll und nicht beschädigt.
- Sitemap (`/wp-sitemap.xml`) aktuell, falls sich URLs oder Struktur geändert haben.
- Interne Links korrekt (keine toten Links, keine falschen Weiterleitungen).
- Bilder mit Alt-Texten, Ladezeiten nicht negativ beeinflusst.
- Bei URL-Änderungen 301-Redirects gesetzt, damit keine Rankings verloren gehen.

## Design

Gestaltung leitet sich aus Branche, Marke und Inhalt des Kunden ab, nicht aus einer wiederverwendeten Landingpage-Vorlage.

**Layout**
- Nicht automatisch drei Spalten.
- Nicht jede Sektion als eigener Container mit Hintergrundfarbe.
- Keine endlose Abfolge aus Überschrift, Untertitel und drei Karten.
- Bild und Text, linke und rechte Seite dürfen ungleich viel Platz einnehmen.

**Farbe**
- Keine Farbverläufe mit Glow-Effekt.

**Typografie**
- Nicht automatisch Inter, Roboto oder Arial. Die Schrift muss zu Branche und Marke passen.
- Maximal zwei Schriftfamilien, außer es gibt einen nachvollziehbaren Grund.
- Keine Farbverläufe in Schriftzügen.
- Zeilenlänge begrenzen, klare Hierarchie zwischen H1, H2, H3, Fließtext und Beschriftungen.

**Karten**
- Keine farbigen Icon-Kreise über jeder Überschrift.
- Keine farbigen linken Akzentstreifen an jeder zweiten Karte.

## Schreibstil

In allen Texten, die für die Website geschrieben werden, werden Gedankenstriche (– und —) nur verwendet, wo sie wirklich nötig sind. Im Zweifel stattdessen Punkt, Komma oder Doppelpunkt nutzen.

## Nachfragen statt raten

Aktiv nachfragen, wenn eine dieser Aussagen zutrifft:
- Es gibt mehrere sinnvolle Umsetzungen mit unterschiedlichen Auswirkungen.
- Rechtliche oder sicherheitsrelevante Sachverhalte sind nicht eindeutig einschätzbar.
- Ziel oder gewünschte Wirkung der Änderung sind unklar.
- Die Änderung könnte bestehende Inhalte, Rankings oder Funktionen beeinträchtigen.

## Kurzform-Zusammenfassung nach jeder Änderung

Am Ende jeder Änderung kurz angeben:
- Was wurde geändert
- Ergebnis der Prüfung (unauffällig / angepasst / Rückfrage nötig), bei reinen Textänderungen mit Hinweis, dass nur Marketing und SEO geprüft wurden
- Offene Punkte, falls vorhanden

## Kosten und Credits

- Nie etwas benutzen, das Geld kostet oder Credits verbraucht, ohne vorher zu fragen.
- Das gilt für Higgsfield (Bild-, Video- und Audio-Generierung), alle anderen kostenpflichtigen Tools, APIs und Dienste und auch für kleine Beträge.
- Vor jeder solchen Aktion: Kostenvoranschlag nennen, Zustimmung abwarten, erst dann ausführen.
- Kostenlose Arbeit (Code, Zeichnen, Rendern, ffmpeg) ist davon nicht betroffen.
