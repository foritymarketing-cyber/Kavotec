# Entwicklungsplan: Website KAVOTEC GmbH

Stand: 23.11.2026 · Grundlage: `MASTER-PROMPT.md`, `CLAUDE.md`, vorhandenes Bildmaterial

Dieser Plan beschreibt, wie die Website als individuelles WordPress-Theme mit eigenem Funktions-Plugin, eigenen Gutenberg-Blöcken und einem geschützten Higgsfield-Scroll-Video entsteht. Er enthält noch keinen Code. Offene Fragen stehen gesammelt in Abschnitt 9; Punkte, die davon abhängen, sind im Plan markiert.

---

## 1. Zusammenfassung der Anforderungen

### Unternehmen
- KAVOTEC GmbH, Industriestraße 2, 55120 Mainz, Geschäftsführer David Kaczmarek
- Telefon +49 6131 1438776
- E-Mail: `info@kavotec.de` (öffentlich und Formular-Empfänger, entschieden am 23.11.2026)
- Öffnungszeiten: werden nicht auf der Website angezeigt (entschieden am 23.11.2026)
- Google-Unternehmensprofil: https://share.google/MNuaF5SWjH6MF32F0 (mindestens im Footer verlinken)

### Zielgruppen und Ziel
- Menschen nach einem Unfall, Menschen, die ihr Auto lackieren lassen möchten
- Hauptziel: Kontaktaufnahme (Telefon, E-Mail, Formular)
- Ton: freundlich, professionell

### Seiten
Aus Seitenstruktur und SEO-Plan zusammengeführt:

| Seite | URL | Hauptkeyword | Status |
|---|---|---|---|
| Start | `/` | Fahrzeuglackiererei Mainz | neu |
| Leistungen (Übersicht) | `/leistungen/` | keins, Verteilerseite | neu (entschieden am 23.11.2026) |
| Fahrzeuglackierung | `/lackierung/` | Fahrzeuglackierung Mainz | alte URL bleibt |
| Karosseriearbeiten | `/karosseriearbeiten-mainz/` | Karosseriewerkstatt Mainz | neu |
| Unfallinstandsetzung | `/unfallinstandsetzung-mainz/` | Unfallinstandsetzung Mainz | neu |
| Fahrzeugrestaurierung | `/restaurierung/` | Fahrzeugrestaurierung Mainz | alte URL bleibt |
| Fahrzeuginstandsetzung | `/fahrzeuginstandsetzung/` | Fahrzeuginstandsetzung Mainz | alte URL bleibt |
| Autoglas | `/autoglas-mainz/` | Autoglas Mainz | neu |
| Sportwagenlackierung | `/sportwagenlackierung-mainz/` | Sportwagenlackierung Mainz | neu |
| Über uns | `/ueber-uns/` | keins | neu |
| Projekte (Blog) | `/projekte/` mit Bereichen | keins | neu |
| Kontakt | `/kontakt/` | keins | alte URL bleibt |
| Impressum | `/impressum/` | keins | alte URL bleibt |
| Datenschutz | `/datenschutz/` | keins | neu |

Alle fünf alten URLs bleiben exakt erhalten (inklusive abschließendem Schrägstrich, den WordPress-Permalinks `/%postname%/` liefern). Damit sind für die bekannten URLs keine 301-Weiterleitungen nötig. Weitere alte URLs, die heute bei Google indexiert sind, werden in Phase 1 erhoben.

### Startseite
1. Higgsfield-Scroll-Video direkt oben (geschützt, siehe Abschnitt 4)
2. Redaktionell bearbeitbare Sektionen (Leistungen, Vorteile, Projekte-Auszug usw.)
3. Google-Bewertungen: genau 3 Bewertungen (Texte folgen), Gesamtzahl der Bewertungen, Datum je Bewertung bzw. Stand der Angaben, Link zu den Live-Bewertungen, **keine Sterne direkt neben Google-Name oder Google-Logo**
4. Karriere-Sektion ganz unten (vor dem Footer)

### Projekte
- Blog-artig, getrennte Bereiche: Normale Autos, Sportwagen, Oldtimer
- Der Kunde legt selbst Einträge an und dokumentiert ein Projekt mit Bildern vom Anfang über Zwischenstände bis zum Ergebnis

### Design
- Dunkelgrau/Anthrazit, bold, viele Bilder
- Akzentfarbe `#F2B705`, optional leicht abgewandelte Martini-Racing-Farben (Pantone 297C, 295C, 185C)
- Schrift: Eurostile
- Zusätzlich die Designregeln aus `CLAUDE.md` (keine Drei-Karten-Schleifen, keine Glow-Verläufe, max. zwei Schriftfamilien usw.)

### Technik
- Vollständig individuelles, auf WordPress.org installierbares Theme, PHP, HTML, CSS, JS, eigene Gutenberg-Blöcke und Block Patterns
- Alle Texte, Bilder, Buttons, Sektionen und SEO-Inhalte im Backend pflegbar; neue Unterseiten anlegen, Sektionen hinzufügen und per Drag-and-drop umsortieren
- Designsystem und Technik gegen versehentliche Änderungen geschützt
- Higgsfield-Video fest im Code, für den Kunden in keiner Hinsicht änderbar (Datei, Poster, Animation, Geschwindigkeit, Höhe, Scroll-Dauer, zugehörige Texte)
- Lokal entwickeln, danach auf regulären WordPress-Hoster übertragbar

---

## 2. Grundsatzentscheidungen zur Architektur

### 2.1 Theme und Plugin getrennt
Die Funktionen werden auf zwei Pakete verteilt. Das ist die Trennung, die der Master-Prompt verlangt, und WordPress.org erwartet sie auch so (Themes dürfen keine Inhaltstypen registrieren).

| Paket | Aufgabe |
|---|---|
| **Theme `kavotec`** (Block-Theme) | Darstellung: `theme.json` (Farben, Schrift, Abstände), Templates, Template Parts (Header, Footer), Block Patterns, Styles der Blöcke, Schriftdateien |
| **Plugin `kavotec-core`** | Funktion: eigene Gutenberg-Blöcke, Inhaltstyp „Projekt“ mit Kategorien, Scroll-Video-Komponente, Kontaktformular, SEO-Felder und strukturierte Daten, Unternehmensdaten, Rechte und Sperren |

Vorteil: Inhalte und Funktionen bleiben erhalten, wenn das Theme aktualisiert wird, und die Animationen laufen unabhängig von redaktionellen Inhalten.

### 2.2 Block-Theme statt klassischem Theme
Ein Block-Theme mit `theme.json` ist der aktuelle WordPress-Standard und bietet die feinsten Sperrmöglichkeiten:
- Farbpalette, Schriftgrößen und Abstände nur aus dem Designsystem, eigene Farben und freie Werte abgeschaltet
- Block-Sperren (`lock`), `templateLock` und `contentOnly`-Muster, damit Sektionen nur inhaltlich bearbeitet werden
- Header, Footer und Seitenvorlagen liegen als Dateien im Theme

### 2.3 Schutzkonzept in Schichten
1. **Rollen:** Der Kunde arbeitet mit einer eigenen Rolle „Redaktion KAVOTEC“ (auf Basis „Redakteur“). Sie hat keinen Zugriff auf Website-Editor, Theme, Plugins und Einstellungen. Admin-Zugang nur für den Entwickler. Siehe F14.
2. **Dateibearbeitung aus:** `DISALLOW_FILE_EDIT` in `wp-config.php`.
3. **Templates nur aus Dateien:** Im Website-Editor gespeicherte Änderungen würden die Theme-Dateien überlagern. Das Plugin blendet den Website-Editor für alle außer dem Entwickler aus.
4. **Designsystem gesperrt:** `theme.json` schaltet eigene Farben, Verläufe, freie Schriftgrößen, eigene Abstände und Duotone ab. Nicht benötigte Kern-Blöcke werden ausgeblendet (Allowlist).
5. **Sektionen:** Eigene Blöcke legen Aufbau und Gestaltung fest; der Kunde ändert nur Texte, Bilder und Links. Sektionen lassen sich hinzufügen, entfernen und verschieben.
6. **Scroll-Video:** gar nicht im Editor vorhanden (siehe Abschnitt 4).

### 2.4 Lokale Umgebung und Deployment
- **Lokal:** „Local“ ist auf dem MacBook bereits installiert. Dort läuft eine WordPress-Instanz `kavotec.local`. Theme und Plugin werden aus diesem Git-Repo per Symlink eingebunden, so bleibt der Code an einer Stelle.
- **Repo-Inhalt:** nur eigener Code und Werkzeuge, kein WordPress-Kern, keine Uploads, keine Datenbank.
- **Übertragung:** Theme und Plugin als ZIP installierbar. Inhalte (Seiten, Projekte, Medien) werden einmalig mit einem Migrations-Plugin oder per WXR-Export übertragen. Siehe F12 zum Hoster.
- **Build:** Blöcke werden mit `@wordpress/scripts` gebaut. Ein Skript erzeugt aus dem Repo die beiden fertigen ZIP-Dateien.

### 2.5 Geplante Repo-Struktur
```
/
├── CLAUDE.md, PROJECT-PLAN.md, MASTER-PROMPT.md, README.md
├── docs/                         interne Unterlagen, Bildlizenzen
├── theme/kavotec/
│   ├── style.css, theme.json, functions.php
│   ├── templates/                front-page, page, single-projekt, archive-projekt, 404 …
│   ├── parts/                    header, footer
│   ├── patterns/                 vorgefertigte Sektionen
│   └── assets/                   fonts/, css/, img/
├── plugin/kavotec-core/
│   ├── kavotec-core.php
│   ├── includes/                 Rollen, Sperren, SEO, Schema, Formular, Inhaltstyp
│   ├── blocks/                   ein Ordner je Block (block.json, edit, render.php, style)
│   └── scroll-video/             Komponente, Konfiguration, Frames bzw. MP4
├── tools/                        Build, ZIP, Video-zu-Frames-Skript
└── package.json
```
Die bisherigen statischen Platzhalter (`index.html`, `serve.json`) entfallen. Die Bilder wandern in die Mediathek bzw. in das Theme.

### 2.6 Folgen für `CLAUDE.md`
Einige Regeln in `CLAUDE.md` sind für eine statische Seite geschrieben und wurden am 23.11.2026 für WordPress angepasst (Freigabe F15):
- Preview-Server: statt `npx serve` die Local-Instanz (`http://kavotec.local`)
- Clean URLs: übernimmt WordPress über Permalinks, mit abschließendem Schrägstrich wie auf der alten Seite
- Sitemap-Pflege: WordPress erzeugt `wp-sitemap.xml` automatisch; die Regel wird zu „Sitemap nach Strukturänderungen prüfen“

---

## 3. Inhaltsmodell

### 3.1 Seiten
Alle Seiten sind normale WordPress-Seiten, die aus eigenen Sektions-Blöcken zusammengesetzt werden. Für jede Leistungsseite gibt es ein Block Pattern mit dem vorgeschriebenen Aufbau: Hero, Leistungsbeschreibung, Vertrauensaufbau, FAQ, abschließender Kontaktbereich. Der Kunde füllt Inhalte aus und kann weitere Sektionen ergänzen.

### 3.2 Projekte
- Eigener Inhaltstyp `projekt`, Archiv unter `/projekte/`
- Eigene Taxonomie „Fahrzeugbereich“ mit den Begriffen Normale Autos, Sportwagen, Oldtimer, Archive unter `/projekte/<bereich>/` (Slugs siehe F5)
- Aufbau eines Projekts: Titelbild, Kurzbeschreibung, Fahrzeug, ausgeführte Leistungen (Verknüpfung zu Leistungsseiten für interne Links), danach beliebig viele Blöcke **„Projektphase“** (Bezeichnung wie Ausgangszustand, Zwischenstand, Ergebnis, Datum, Text, Galerie). Optional ein Vorher-nachher-Vergleich.
- Übersicht im Blog-Stil mit Filter nach Bereich, Paginierung, Projekt-Auszug auf Startseite und Leistungsseiten

### 3.3 Globale Daten
Eine Einstellungsseite im Plugin hält Unternehmensdaten (Name, Adresse, Telefon, E-Mail, Google-Profil-Link, Social Links). Header, Footer, Kontaktbereiche und strukturierte Daten lesen daraus, damit NAP-Daten überall identisch sind. Die Redaktionsrolle des Kunden darf diese Daten ändern (F14).

### 3.4 Eigene Blöcke (Entwurf)
| Block | Zweck |
|---|---|
| Hero (Unterseite) | H1, Einleitung, CTA, Bild |
| Text und Bild | ungleich gewichtete Spalten, Bild links oder rechts |
| Leistungsliste | Verlinkte Leistungen, Darstellung bewusst nicht als Drei-Karten-Raster |
| Vorteile / Qualitätsmerkmale | Liste mit kurzen Aussagen |
| Bildergalerie / Bildband | großformatige Bilder, Lazy Loading |
| Projekte-Auszug | neueste Projekte, optional nach Bereich gefiltert |
| Projektphase | nur im Inhaltstyp Projekt |
| Vorher-nachher | Schieberegler mit zwei Bildern |
| FAQ | Fragen und Antworten, erzeugt FAQPage-Schema nur wenn sichtbar |
| Google-Bewertungen | 3 Bewertungen, Anzahl, Datum, Link, Regeln aus Abschnitt 5.3 fest im Code |
| Karriere | kleine Sektion mit Text und Verweis auf info@kavotec.de (F7) |
| Kontaktbereich (CTA) | Abschluss jeder Leistungsseite, Daten aus 3.3 |
| Kontaktformular | siehe 5.4 |

Gestaltung, Abstände und Animationen dieser Blöcke stehen im Code, nicht in Block-Optionen.

---

## 4. Higgsfield-Scroll-Video

### 4.1 Einbindung und Schutz
- Die Komponente ist **kein Block** und erscheint nicht im Editor. Das Template `front-page.html` ruft sie über einen gesperrten, attributlosen Server-Block oder eine Template-Funktion auf, die nur das Plugin rendert.
- Videodatei bzw. Frames, Poster, Überschrift und Beschreibung liegen im Plugin-Ordner `scroll-video/` und in einer PHP-Konfiguration. Austausch nur durch den Entwickler im Code.
- Scroll-Dauer, Videohöhe, Abspielverhalten und Übergänge stehen in einer Konfigurationsdatei im Code, nicht in der Datenbank. Es gibt keine Einstellungsseite dafür.
- Die redaktionellen Sektionen der Startseite folgen unterhalb im Seiteninhalt; sie können das Video weder verschieben noch entfernen.

### 4.2 Animationslogik
- Eigenes, schlankes JavaScript-Modul ohne große Bibliothek: Ein hoher Scroll-Container (z. B. 300 bis 500 % Viewport-Höhe, konfigurierbar im Code) mit fixiertem (`sticky`) Bildbereich. Der Scroll-Fortschritt 0 bis 1 wird auf Frame bzw. Zeitpunkt abgebildet.
- Rückwärtsscrollen spielt rückwärts, da der Frame direkt aus der Scrollposition berechnet wird.
- Aktualisierung per `requestAnimationFrame`, sanfte Interpolation gegen Ruckeln
- Die Logik kennt nur „Anzahl Frames“ bzw. „Dauer“ und eine Quelle. So ist sie unabhängig von der konkreten Videodatei.
- `prefers-reduced-motion`: statisches Posterbild mit Text, keine Scroll-Kopplung
- Ohne JavaScript: Posterbild mit Überschrift, Inhalt bleibt lesbar

### 4.3 MP4 oder Bildsequenz
| | MP4 mit `currentTime` | Bildsequenz auf Canvas |
|---|---|---|
| Flüssigkeit beim Scrubben | nur gut, wenn jedes Frame ein Keyframe ist; Safari/iOS ruckelt sonst deutlich | sehr flüssig, auch rückwärts, auf allen Browsern |
| Dateigröße | klein (normal kodiert), groß (All-Intra) | mittel bis groß, je nach Frame-Anzahl |
| Ladeverhalten | eine Datei | viele kleine Dateien, schrittweise vorladbar |
| Mobile | unzuverlässig | gut, mit kleinerem Frame-Set für schmale Bildschirme |

**Empfehlung:** Bildsequenz (WebP, optional AVIF) auf `<canvas>`. Ein Skript in `tools/` erzeugt aus dem Higgsfield-MP4 mit `ffmpeg` zwei Frame-Sets (Desktop, Mobil), etwa 24 bis 30 Bilder pro Sekunde Video. Die ersten Frames und das Poster laden sofort, der Rest im Hintergrund. Ein Testlauf mit dem echten Video entscheidet endgültig (Phase 4). `ffmpeg` ist dafür lokal noch zu installieren.

### 4.4 Performance
- Poster als LCP-Bild mit `fetchpriority="high"`, Frames erst nach dem ersten Rendern
- Frame-Set passend zu Bildschirmbreite und Pixeldichte
- Zielgrößen: Desktop-Set unter etwa 8 MB, Mobil-Set unter etwa 4 MB (abhängig von Videolänge, siehe F9)
- Lange Cache-Zeiten für die Frames, Versionsnummer im Pfad

---

## 5. Gestaltung, Inhalte und Recht

### 5.1 Designsystem (`theme.json`)
- Flächen: Anthrazit-Stufen (z. B. sehr dunkel für Hintergrund, etwas heller für abgesetzte Bereiche), Weiß bzw. helles Grau für Text
- Akzent: `#F2B705` für CTAs, Hervorhebungen, Linien. Text auf Gelb immer dunkel (Kontrast)
- Martini-Farben: Die Kombination aus Hell-, Dunkelblau und Rot als Streifen ist die geschützte Kennzeichnung von Martini Racing. Empfehlung: höchstens einzelne, deutlich abgewandelte Farbtöne als Nebenakzent, keine Streifen-Kombination. Siehe F10.
- Typografie: Eurostile für Überschriften, Navigation und Beschriftungen; für Fließtext eine gut lesbare zweite Schrift (Eurostile ist für lange Texte wenig geeignet). Beide Schriften lokal eingebunden, nicht von Google oder Adobe nachgeladen (DSGVO).
- Feste Größen- und Abstandsskala, begrenzte Zeilenlänge, klare H1 bis H3

**Eurostile ist kommerziell lizenziert** (Linotype/Monotype bzw. Adobe Fonts). Für die Website wird eine Webfont-Lizenz benötigt. Adobe Fonts würde Schriften von Adobe-Servern laden, was datenschutzrechtlich ungünstig ist. Siehe F11.

### 5.2 Bilder
- Vorrang haben echte Werkstatt- und Projektbilder von KAVOTEC (F8).
- Vorhandene Stockbilder: nur passende, lizenzierte verwenden, nie als eigene Arbeiten oder Referenzen darstellen.
- Aussortiert: `baggeb-car-8514314` und `baggeb-car-8514324` (wirken KI-generiert, widerspricht dem SEO-Plan), Nahaufnahme Porsche-Wappen (Markenrecht).
- Unsplash-Bilder: Fotografen und Lizenzart (Unsplash oder Unsplash+) noch zu klären (`docs/BILDLIZENZEN.md`).
- Alle Bilder in der Mediathek mit Alt-Texten, WordPress erzeugt responsive Größen; WebP/AVIF-Ausgabe, Lazy Loading unterhalb des sichtbaren Bereichs.

### 5.3 Google-Bewertungen
- Die 3 Bewertungen werden manuell im Block gepflegt (Name bzw. Kürzel, Text, Datum), keine Live-Einbindung über die Google-API. Damit werden beim Seitenaufruf keine Daten an Google übertragen.
- Gesamtzahl der Bewertungen (aktuell 62) und „Stand“-Datum als Felder; der Block zeigt das Datum immer mit an. Keine Sterne (F6).
- Link „Alle Bewertungen auf Google ansehen“ zum Unternehmensprofil, `rel="noopener noreferrer"`
- Fest im Code: keine Sterne neben dem Google-Namen oder Google-Logo. Ob eine Sternebewertung an anderer Stelle (z. B. je Bewertung) gezeigt werden darf, siehe F6.
- Kein `AggregateRating`-Schema für eigene Bewertungen (Google wertet selbst gesetzte Bewertungsauszeichnungen für LocalBusiness nicht und kann sie als Spam einstufen).

### 5.4 Kontaktformular
Empfehlung: eigenes, schlankes Formular im Plugin statt eines großen Formular-Plugins.
- Felder (Entwurf): Name, E-Mail, Telefon, Anliegen (Auswahl der Leistungen), Nachricht, optional Bild-Upload für Schadenfotos (F13), Datenschutzhinweis
- Sicherheit: Nonce, serverseitige Validierung und Escaping, Honeypot und Zeitprüfung gegen Spam, Rate-Limit, kein Captcha von Drittanbietern
- Versand per `wp_mail`; für zuverlässige Zustellung SMTP über den Hoster (F12). Anfragen werden standardmäßig nicht in der Datenbank gespeichert (Datensparsamkeit).
- Zieladresse: `info@kavotec.de`

### 5.5 Rechtliches
- Impressum: Pflichtangaben einer GmbH fehlen noch (Registergericht, HRB-Nummer, USt-IdNr., ggf. Kammer/Handwerksrolle). Siehe F4.
- Datenschutzerklärung: wird nicht erfunden. Sie muss Hosting, Kontaktformular, Server-Logs, eingebundene Schriften (lokal), Link zu Google und ggf. Analyse-Tools abdecken. Text vom Kunden, Anwalt oder einem Generator (F4).
- Keine Cookies und kein Tracking ohne Einwilligung. Keine Google-Maps-Einbettung ohne Zwei-Klick-Lösung (F16).
- Keine erfundenen Bewertungen, Öffnungszeiten, Zahlen oder Referenzen. Fehlende Angaben werden erfragt.

---

## 6. SEO-Umsetzung

- **Meta-Daten:** Eigene Felder je Seite und Projekt im Plugin (SEO-Titel, Meta-Description, optional Noindex), mit Vorschau im Editor. Fallbacks verhindern leere oder doppelte Titel. Alternativ ein etabliertes SEO-Plugin (F17).
- **Überschriften:** genau eine H1 je Seite, durch die Blöcke erzwungen (nur der Hero-Block setzt H1)
- **Canonical:** auf jeder Seite, inklusive paginierter Projektarchive
- **Strukturierte Daten** (JSON-LD aus den globalen Daten): `AutoBodyShop` (spezifischer Typ von LocalBusiness), `Organization`, `Service` je Leistungsseite, `BreadcrumbList`, `FAQPage` nur bei sichtbaren FAQs. Keine Öffnungszeiten (Entscheidung: werden nicht angezeigt).
- **Sitemap und robots.txt:** WordPress-Kernsitemap, Taxonomie- und Benutzer-Sitemaps nach Bedarf ausschließen; robots.txt prüfen. In der lokalen Umgebung und auf einer Staging-Instanz Indexierung aus, beim Livegang an.
- **Weiterleitungen:** Bestehende URLs bleiben. Weitere alte URLs aus der Search Console bzw. einem Crawl der jetzigen Seite werden in Phase 1 gesammelt und per 301 umgeleitet (eigene kleine Weiterleitungstabelle im Plugin oder Server-Regeln).
- **Interne Verlinkung:** Startseite auf alle Leistungen, Leistungen untereinander thematisch, Projekte auf ihre Leistungen, sprechende Linktexte
- **Keyword-Kannibalisierung:** pro Seite ein Hauptkeyword laut Tabelle 1, eigenständige Texte. Abgrenzung Fahrzeuglackierung, Sportwagenlackierung und Startseite (Fahrzeuglackiererei) wird beim Texten besonders beachtet.
- **Performance:** Core Web Vitals als Abnahmekriterium (Ziel: Lighthouse mobil Performance ≥ 90, LCP < 2,5 s, CLS < 0,1), nur benötigte CSS/JS je Block laden, Schriften als WOFF2 mit `font-display: swap` und Preload

---

## 7. Phasen

Jede Phase endet mit der Selbstprüfung aus `CLAUDE.md` (Sicherheit, Recht, Marketing, SEO) und einem Commit. Phasen mit Abnahme durch dich sind markiert.

### Phase 0: Klärung und Vorbereitung
- Offene Fragen aus Abschnitt 9 beantworten (mindestens die mit „vor Phase 1“)
- ~~`CLAUDE.md` an WordPress anpassen (F15)~~ erledigt am 23.11.2026
- Materialien sammeln: echte Fotos, Logo, Higgsfield-Video, 3 Bewertungen, Impressumsdaten, Schriftlizenz
- **Ergebnis:** vollständige Liste der Eingaben, angepasste `CLAUDE.md`

### Phase 1: Bestandsaufnahme und Inhaltskonzept
- Jetzige kavotec.de auswerten: alle URLs, vorhandene Texte, Bilder, Daten (NAP abgleichen)
- Weiterleitungsliste für URLs, die wegfallen
- Seitenbaum und Navigation festlegen, Inhaltsgliederung je Seite (Hero, Abschnitte, FAQ-Themen) mit Keyword-Zuordnung
- Liste der Fragen, die für Leistungstexte und FAQs fachlich beantwortet werden müssen
- **Ergebnis:** Inhaltskonzept · **Abnahme durch dich**

### Phase 2: Lokale Umgebung und Gerüst
- WordPress-Site in Local anlegen, Permalinks `/%postname%/`, deutsche Sprache, Indexierung aus
- Repo umstrukturieren (Abschnitt 2.5), Symlinks von Theme und Plugin, `@wordpress/scripts`-Build, ZIP-Skript
- Leeres Block-Theme und leeres Plugin aktivierbar, Theme-Check-Plugin ohne Fehler
- `.gitignore`, README mit Einrichtungsanleitung
- **Ergebnis:** lauffähige, leere Installation

### Phase 3: Designsystem und Layout
- Schriften einbinden (nach Lizenzklärung), `theme.json` mit Farben, Schriftskala, Abständen, Sperren
- Header mit Navigation (inkl. Leistungen-Untermenü, Telefon-CTA), mobiles Menü, Footer mit NAP, Google-Profil-Link, Rechtslinks
- Templates: Seite, Startseite, Projekt-Einzelansicht, Projekt-Archiv, 404, Suche
- Gestaltungsentwurf von Startseite und einer Leistungsseite mit Platzhaltertexten
- **Ergebnis:** Klickbarer Design-Prototyp · **Abnahme durch dich**

### Phase 4: Scroll-Video-Komponente
- Video-zu-Frames-Skript, Testlauf MP4 gegen Bildsequenz mit dem echten Video, Messung auf iPhone, Android, Desktop
- Komponente im Plugin, Einbindung in `front-page.html`, Konfiguration im Code, Fallbacks (reduzierte Bewegung, ohne JS)
- Schutz prüfen: weder im Editor noch in Einstellungen sichtbar oder änderbar
- **Ergebnis:** fertige, geschützte Video-Sektion

### Phase 5: Plugin-Grundfunktionen
- Globale Unternehmensdaten, Rolle „Redaktion KAVOTEC“, Sperren (Website-Editor, Block-Allowlist, Dateibearbeitung)
- Inhaltstyp Projekt mit Taxonomie und Archiv-URLs
- SEO-Felder, Canonical, JSON-LD, Sitemap-Anpassungen, Weiterleitungen
- **Ergebnis:** Backend-Struktur steht

### Phase 6: Gutenberg-Blöcke und Patterns
- Alle Blöcke aus 3.4 mit Editor-Ansicht, die dem Frontend entspricht
- Patterns: Leistungsseite, Über uns, Kontakt, Startseiten-Sektionen
- Google-Bewertungen mit fest verdrahteten Darstellungsregeln, Karriere-Sektion
- Kontaktformular mit Sicherheitsmaßnahmen und Testversand
- **Ergebnis:** vollständiger Baukasten

### Phase 7: Inhalte
- Seiten mit Patterns anlegen, Texte nach Inhaltskonzept (nur belegte Aussagen, Rückfragen statt Erfindungen, wenige Gedankenstriche)
- Meta-Titel und Descriptions je Seite, Alt-Texte, interne Verlinkung
- Beispielprojekte nur mit echtem Material des Kunden
- Impressum und Datenschutz mit den gelieferten Texten
- **Ergebnis:** inhaltlich fertige Website · **Abnahme durch dich**

### Phase 8: Qualitätssicherung
- Responsive Tests (iPhone, Android, Tablet, Desktop; Safari, Chrome, Firefox)
- Barrierefreiheit (Kontraste, Tastatur, Screenreader-Labels, Fokuszustände)
- Lighthouse und Core Web Vitals, Bildgrößen, Ladeverhalten des Videos
- SEO-Prüfung: Titel, Descriptions, H1, Canonicals, Schema (Rich-Results-Test), Sitemap, robots.txt, keine toten Links, alte URLs erreichbar
- Sicherheit: Formular, Escaping, Rechte der Kundenrolle (Versuch, Video, Design oder Templates zu ändern, muss scheitern), Theme-Check
- **Ergebnis:** Prüfprotokoll

### Phase 9: Übergabe und Livegang
- Kurzanleitung für den Kunden (Seiten bearbeiten, Sektionen hinzufügen, Projekt anlegen, Bewertungen aktualisieren)
- Theme- und Plugin-ZIP, Inhaltsmigration auf den Hoster, SMTP, SSL, Permalinks, Indexierung einschalten
- Nach dem Livegang: Sitemap in der Search Console einreichen, Weiterleitungen und alte URLs testen, Formular-Livetest
- **Ergebnis:** Website live · **Abnahme durch dich**

---

## 8. Risiken

| Risiko | Gegenmaßnahme |
|---|---|
| Kein echtes Bildmaterial, Seite wirkt austauschbar | früh echte Fotos anfragen, Fotoshooting erwägen |
| Eurostile-Lizenz fehlt oder ist teuer | Lizenz vor Phase 3 klären, sonst lizenzfreie Alternative mit ähnlichem Charakter |
| Scroll-Video zu schwer für Mobilgeräte | eigenes Mobil-Frame-Set, Fallback auf Poster |
| Admin ändert Templates im Website-Editor | Website-Editor gesperrt, Kunde ohne Admin-Rolle |
| Fehlende Fachinformationen für Leistungstexte und FAQs | Fragenkatalog in Phase 1, keine erfundenen Antworten |
| Unvollständige Rechtstexte verzögern Livegang | Impressumsdaten und Datenschutz früh anfordern |

---

## 9. Offene Fragen

**Vor Phase 1**
- ~~**F1** E-Mail-Adresse~~ entschieden: `info@kavotec.de`
- ~~**F2** Öffnungszeiten~~ entschieden: keine Öffnungszeiten auf der Website
- ~~**F3** Übersichtsseite `/leistungen/`~~ entschieden: eigene Übersichtsseite, Leistungsseiten bleiben auf ihren URLs
- ~~**F15** `CLAUDE.md` für WordPress anpassen~~ freigegeben und umgesetzt

**Vor Phase 3**
- ~~**F8**~~ Fotos und Logo-Vektor werden nachgeliefert. Alte Frage: Gibt es echte Fotos von Werkstatt, Team und Projekten, ein Logo als Vektordatei und eine Bildmarke für das Favicon?
- ~~**F10**~~ entschieden: abgewandelt, nur Nebenakzent. Alte Frage: Martini-Farben verwenden (abgewandelt, nur als Nebenakzent) oder nur Anthrazit plus `#F2B705`?
- ~~**F11**~~ entschieden: ähnliche freie Schrift, lokal, nie Google Fonts. Alte Frage: Gibt es eine Webfont-Lizenz für Eurostile (welche Schnitte)? Falls nicht: Lizenz kaufen oder ähnliche lizenzfreie Schrift?

**Vor Phase 4**
- **F9** Wann kommt das Higgsfield-Video, wie lang ist es, in welcher Auflösung, und was zeigt es? Sollen Überschrift und Text darüber liegen, und wenn ja, welche?

**Vor Phase 5 und 6**
- ~~**F5**~~ entschieden: „Alltagsfahrzeuge“, `/projekte/alltagsfahrzeuge/`. Alte Frage: Bezeichnungen und URLs der Projektbereiche: z. B. `/projekte/alltagsfahrzeuge/`, `/projekte/sportwagen/`, `/projekte/oldtimer/`. Passt „Normale Autos“ als sichtbarer Name, oder lieber „Alltagsfahrzeuge“?
- ~~**F6**~~ entschieden: keine Sterne, 62 Bewertungen. Alte Frage: Sollen bei den 3 Bewertungen Sterne je Bewertung angezeigt werden (nicht neben Google-Name/Logo)?
- ~~**F7**~~ entschieden: kleine Sektion unten auf der Startseite mit Verweis auf info@kavotec.de. Alte Frage: Karriere: Gibt es konkrete Stellen? Führt der CTA auf eine eigene Karriereseite, eine E-Mail oder das Kontaktformular?
- ~~**F13**~~ entschieden: kein Upload. Alte Frage: Soll das Formular Foto-Uploads (z. B. Unfallschaden) erlauben? Das erhöht den Aufwand bei Sicherheit und Datenschutz.
- ~~**F14**~~ entschieden: Kunde darf auch Unternehmensdaten ändern. Alte Frage: Wer pflegt die Website beim Kunden, und braucht diese Person Zugriff auf die Unternehmensdaten (Adresse, Telefon) oder ändert die nur der Entwickler?
- **F17** keine Antwort, Umsetzung nach Empfehlung (eigene SEO-Felder im Plugin). SEO-Felder selbst im Plugin (schlank, genau passend) oder etabliertes Plugin wie Yoast oder Rank Math?

**Vor Phase 7 und 9**
- ~~**F4**~~ entschieden: Impressum und Datenschutz erstelle ich (Hinweis auf rechtliche Prüfung). Alte Frage: Impressumsdaten (Registergericht, HRB, USt-IdNr., ggf. Handwerkskammer) und Datenschutztext: Woher kommen sie?
- **F12** (teilweise) Neue Seite ersetzt die alte unter kavotec.de, Hoster noch offen. Bei welchem Hoster soll die Seite laufen, und wird dort die alte Seite ersetzt (gleiche Domain)?
- ~~**F16**~~ entschieden: Zwei-Klick-Karte. Alte Frage: Soll eine Karte zur Anfahrt eingebunden werden (dann mit Zwei-Klick-Lösung) oder reicht ein Link zu Google Maps?
- Fachinhalte für Leistungen und FAQs (z. B. Ablauf, Versicherungsabwicklung, Ersatzwagen, Lackarten, Garantie): Wer liefert sie? Der Fragenkatalog folgt in Phase 1.
