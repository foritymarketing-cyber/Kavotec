# Inhaltskonzept KAVOTEC (Phase 1)

Stand: 23.11.2026 · Status: **Entwurf zur Abnahme**

Grundlage: Auswertung der jetzigen kavotec.de (abgerufen am 23.11.2026), `MASTER-PROMPT.md`, `PROJECT-PLAN.md`.
Alle Titel, Descriptions und Überschriften unten sind Vorschläge. Fachliche Aussagen kommen nur auf die Website, wenn sie von der alten Seite stammen oder in Teil 5 bestätigt werden.

---

## Teil 1: Bestandsaufnahme der jetzigen Website

### 1.1 Technik
- WordPress 7.1.5 mit Divi (Elegant Themes), Yoast SEO, Supreme Modules
- Inhalte zuletzt im August 2021 geändert, Copyright-Zeile „2021“
- 8 Seiten, keine Beiträge, keine Divi-Projekte. Die Menüpunkte „Projekt #1 bis #3“ unter Referenzen führen ins Leere (`#`).

### 1.2 Seiten

| URL | Seitentitel (alt) | H1 (alt) | Zukunft |
|---|---|---|---|
| `/` | Kavotec GmbH - Ihre professionelle Lackiererei und KFZ-Werkstatt | keine H1 | bleibt |
| `/lackierung/` | Lackierung \| Kavotec GmbH \| Lackiererei & KFZ-Werkstatt aus Mainz | „Kavotec GmbH aus Mainz“ | bleibt, neu getextet |
| `/restaurierung/` | Restaurierung \| … | „Kavotec GmbH aus Mainz“ | bleibt, neu getextet |
| `/fahrzeuginstandsetzung/` | Fahrzeuginstandsetzung \| … | „Kavotec GmbH aus Mainz“ | bleibt, neu getextet |
| `/referenzen/` | Referenzen \| … | „Kavotec GmbH aus Mainz“ | **entfällt → 301 auf `/projekte/`** |
| `/kontakt/` | Kontakt \| … | „Kavotec GmbH aus Mainz“ | bleibt |
| `/impressum/` | Impressum \| … | „Kavotec GmbH aus Mainz“ | bleibt, Inhalt korrigieren |
| `/datenschutz/` | Datenschutz \| … | „Kavotec GmbH aus Mainz“ | bleibt, neu |

SEO-Schwächen heute: Jede Unterseite hat dieselbe H1, die eigentlichen Themen stehen in H2/H4, die Startseite hat gar keine H1, Bilder haben keine oder falsche Alt-Texte (z. B. „Trax Beton schneiden“, offenbar aus einer anderen Website übernommen).

### 1.3 Unternehmensdaten (Abgleich)

| Angabe | alte Website | Master-Prompt | Ergebnis |
|---|---|---|---|
| Firma | KAVOTEC GmbH | Kavotec GmbH | Schreibweise festlegen, siehe Frage A1 |
| Adresse | Industriestraße 2, 55120 Mainz | gleich | ✓ |
| Telefon | 0 61 31 / 14 38 776 | +49 6131 1438776 | ✓ gleiche Nummer |
| Fax | 0 61 31 / 14 38 779 | nicht genannt | siehe Frage A2 |
| E-Mail | info@kavotec.de | info@kavotec.de (entschieden) | ✓ |
| Geschäftsführer | David Kaczmarek | gleich | ✓ |
| USt-IdNr. | DE287407925 | nicht genannt | übernehmen, bitte bestätigen |
| Registergericht, HRB | **fehlt** | fehlt | Pflichtangabe für eine GmbH, siehe Frage A3 |

### 1.4 Belegte Aussagen der alten Website (wiederverwendbar)
Diese Aussagen stammen vom Kunden selbst und dürfen, neu formuliert, wieder verwendet werden:
- Sitz in Mainz, Karosserie- und Fahrzeuglackierbetrieb, langjährige Erfahrung in Fahrzeugrestaurierung und Autolackierung
- Lackierung: Kleinteile bis komplette Karosserien, Einzellackierungen, Grundierung und Lackierung als Schutz, **ausschließlich hochwertige Wasserbasislacke**
- Restaurierung: seit vielen Jahren auf Pflege und Restaurierung von Oldtimern spezialisiert, originalgetreue Restaurierungen, **Eisstrahlen, Sandstrahlen, Hohlraumkonservierung, Versiegelung**, große Farbauswahl, Arbeiten an Technik, Karosserie und Innenausstattung, möglichst viel Originalsubstanz erhalten
- Fahrzeuginstandsetzung: Instandsetzung **nach Herstellervorgaben**, **Aufbauten, Anhänger, Fahrzeugeinrichtungen**, **Richtbankarbeiten** bei verzogenen Rahmenprofilen nach Unfällen, **Neuaufbau von Karosserien**
- Team aus Fachpersonal, Weiterbildung
- Ansprechpartner: David Kaczmarek

Folgende Aussagen der alten Seite sind werblich und nicht belegt. Sie werden nur übernommen, wenn du sie bestätigst: „faire Preise“, „modernste Technik“, „ausschließlich Fachpersonal“, „100 % Zufriedenheit“.

### 1.5 Bewertungen auf der alten Website
Dort stehen 7 Kundenstimmen ohne Datum (z. B. „Seit über 15 Jahren bin ich ein außerordentlich zufriedener Kunde“). Für die neue Seite gilt: Du schickst 3 Bewertungen mit Datum aus dem Google-Profil. Die alten Texte nehme ich nur, wenn sie dort mit Datum auffindbar sind.

### 1.6 Bilder der alten Website
- **Logo:** Wortmarke „KAVOTEC“ in Grau plus gelbe Bildmarke aus drei Balken, nur als kleines PNG (512 × 62 px). Für die neue Seite wird eine Vektordatei (SVG, AI oder PDF) gebraucht. Das Gelb der Bildmarke passt gut zu `#F2B705`.
- **Fotos:** nur 800 × 500 px, für eine bildstarke Seite zu klein. Laut altem Impressum stammen Bilder aus AdobeStock, freepik, Pixabay und Depositphotos. Ohne Lizenznachweis übernehme ich sie nicht. Möglicherweise echt ist das Gebäudefoto auf der Kontaktseite (`1-2.jpg`), bitte bestätigen.
- **Freigestellte Fahrzeuge** (Porsche 911, Mercedes AMG GT) und Sterne-Grafik: nicht übernehmen.
- Fazit: Es gibt praktisch keine nutzbaren echten Fotos. Siehe Frage A10.

### 1.7 Probleme der jetzigen Seite, die schon vor dem Relaunch wichtig sind
1. **Die Seite ist für einen Teil der Besucher nicht erreichbar.** `kavotec.de` hat einen IPv6-Eintrag (AAAA), der auf einen anderen Server zeigt. Dort erscheint „Hier entsteht eine neue Webseite“ mit einem ungültigen Zertifikat, Browser zeigen eine Sicherheitswarnung. Wer über IPv6 surft (häufig im Mobilfunk und bei vielen DSL-Anschlüssen), sieht die echte Seite also nicht. Über IPv4 läuft sie normal. Lösung: AAAA-Eintrag beim Domain-Anbieter löschen oder auf den richtigen Server setzen. Das betrifft auch den späteren Livegang.
2. **Google Analytics (GA4) und Google Fonts** werden ohne erkennbare Einwilligung geladen. Das ist nach DSGVO und TDDDG problematisch. Die neue Seite verzichtet darauf bzw. fragt vorher.
3. **Impressum veraltet:** Registergericht und HRB fehlen, Verweise auf das TMG (seit Mai 2024 durch das DDG ersetzt), Link zur EU-Streitschlichtungsplattform (seit Juli 2025 abgeschaltet).

---

## Teil 2: Weiterleitungen

| Alte URL | Neue URL | Art |
|---|---|---|
| `/referenzen/` | `/projekte/` | 301 |
| `/sitemap_index.xml`, `/page-sitemap.xml` (Yoast) | `/wp-sitemap.xml` | 301, nur falls kein Yoast eingesetzt wird |
| `https://www.kavotec.de/*` | `https://kavotec.de/*` | 301 (besteht schon, beibehalten) |
| `http://…` | `https://…` | 301 |

Alle übrigen alten URLs bleiben unverändert: `/`, `/lackierung/`, `/restaurierung/`, `/fahrzeuginstandsetzung/`, `/kontakt/`, `/impressum/`, `/datenschutz/`.
Vor dem Livegang zusätzlich in der Google Search Console prüfen, ob dort weitere alte URLs auftauchen (Zugang siehe Frage A11).

---

## Teil 3: Seitenbaum und Navigation

```
/                                   Start
├── /leistungen/                    Leistungen (Übersicht)
│   ├── /unfallinstandsetzung-mainz/
│   ├── /lackierung/
│   ├── /karosseriearbeiten-mainz/
│   ├── /autoglas-mainz/
│   ├── /sportwagenlackierung-mainz/
│   ├── /restaurierung/
│   └── /fahrzeuginstandsetzung/
├── /projekte/                      Projekte (Blog)
│   ├── /projekte/alltagsfahrzeuge/ (Name offen, siehe Plan F5)
│   ├── /projekte/sportwagen/
│   ├── /projekte/oldtimer/
│   └── /projekt/<name>/            einzelnes Projekt
├── /ueber-uns/
├── /kontakt/
├── /impressum/
└── /datenschutz/
```
Die Leistungsseiten liegen in der Navigation unter „Leistungen“, ihre URLs bleiben aber auf oberster Ebene (alte URLs und SEO-Vorgaben). Breadcrumbs zeigen trotzdem „Start › Leistungen › Fahrzeuglackierung“.

**Hauptnavigation:** Leistungen (aufklappbar) · Projekte · Über uns · Kontakt · Button „0 6131 1438776 anrufen“
Reihenfolge der Leistungen nach Zielgruppe: zuerst Unfall und Lackierung, dann Karosserie, Autoglas, Sportwagen, Restaurierung, Fahrzeuginstandsetzung.

**Mobil:** Menü-Button, dazu dauerhaft sichtbare Schaltflächen „Anrufen“ und „Anfrage“.

**Footer:** Firmenname, Adresse, Telefon, E-Mail · Leistungslinks · Link „Unser Google-Unternehmensprofil“ · Impressum · Datenschutz.

### Abgrenzung der Leistungen (gegen Keyword-Kannibalisierung)

| Seite | Worum es geht | Worum es nicht geht |
|---|---|---|
| Unfallinstandsetzung | der ganze Weg nach einem Unfall: Schadenaufnahme, Gutachten, Versicherung, Reparatur, Lack, Rückgabe | keine Detailerklärung von Lacktechnik |
| Fahrzeuglackierung | Lackieren von Alltagsfahrzeugen: Teil-, Komplett-, Einzellackierung, Wasserbasislack, Farbtonfindung | keine Unfallabwicklung, keine Sportwagen-Spezialthemen |
| Karosseriearbeiten | Karosserie unabhängig vom Unfall: Dellen, Rost, Schweißen, Richtbank, Neuaufbau | kein Versicherungsablauf |
| Autoglas | Steinschlag, Scheibentausch, ggf. Kalibrierung von Assistenzsystemen | |
| Sportwagenlackierung | hochwertige Lackierung von Sport- und Premiumfahrzeugen, besondere Sorgfalt, Sonderfarbtöne | keine Oldtimer |
| Fahrzeugrestaurierung | Oldtimer: Strahlen, Konservierung, Originalsubstanz, Technik bis Innenraum | keine modernen Fahrzeuge |
| Fahrzeuginstandsetzung | Fahrzeugbau: Aufbauten, Anhänger, Fahrzeugeinrichtungen, Instandsetzung nach Herstellervorgaben | keine Unfall- oder Lackthemen |

Hinweis: „Fahrzeuginstandsetzung“ wird im Alltag oft wie „Unfallinstandsetzung“ verstanden, auf der alten Seite meint es aber den Fahrzeugbau. Der neue Text macht das in Überschrift und Einleitung eindeutig.

---

## Teil 4: Gliederung je Seite

Abkürzungen: **T** = SEO-Titel (Ziel unter 60 Zeichen), **D** = Meta-Description (Ziel unter 155 Zeichen). Wo eine Aussage noch bestätigt werden muss, steht ein Verweis auf Teil 5.

### 4.1 Startseite `/`
- **T:** Fahrzeuglackiererei Mainz · Lack & Karosserie | KAVOTEC
- **D:** Ihre Fahrzeuglackiererei in Mainz: Lackierung, Unfallinstandsetzung, Karosseriearbeiten und Oldtimer-Restaurierung. Jetzt anrufen oder Anfrage senden.
- **H1:** „Fahrzeuglackiererei in Mainz“ (Vorschlag). Die H1 steht fest im Code der Video-Sektion, da Texte zum Video nicht bearbeitbar sein sollen. Siehe Frage A12.

Sektionen:
1. **Higgsfield-Scroll-Video** mit H1 und kurzer Einleitung (fest im Code)
2. **Zwei Einstiege für die Zielgruppen**, ungleich gewichtet: „Unfall gehabt?“ → Unfallinstandsetzung · „Auto neu lackieren?“ → Fahrzeuglackierung
3. **Leistungen**: alle 7 Leistungen als große Bildliste mit kurzer Zeile und Link, Link zur Übersicht
4. **Warum KAVOTEC**: 3 bis 5 belegte Merkmale (z. B. Wasserbasislacke, Instandsetzung nach Herstellervorgaben, Erfahrung mit Oldtimern)
5. **Aktuelle Projekte**: die 3 neuesten Projekte, Link zu `/projekte/`
6. **Über uns kurz**: Bild von Werkstatt oder Team, 2 bis 3 Sätze, Link zu „Über uns“
7. **Google-Bewertungen**: 3 Bewertungen mit Datum, Gesamtzahl, Link zum Profil
8. **Kontakt-CTA**: Telefon, E-Mail, Button zum Formular
9. **Karriere** (unten): kurzer Text, offene Stellen oder Initiativbewerbung, CTA

### 4.2 Leistungen `/leistungen/`
- **T:** Leistungen der Kfz-Werkstatt in Mainz | KAVOTEC
- **D:** Lackierung, Unfallinstandsetzung, Karosseriearbeiten, Autoglas, Sportwagenlackierung, Restaurierung und Fahrzeugbau in Mainz. Alle Leistungen im Überblick.
- **H1:** Unsere Leistungen
- Sektionen: kurze Einleitung · je Leistung ein Abschnitt mit Bild, 2 bis 3 Sätzen und Link · Kontakt-CTA
- Kein eigenes Hauptkeyword, damit sie den Leistungsseiten keine Konkurrenz macht

### 4.3 Vorlage für alle Leistungsseiten
1. Hero: H1 mit Hauptkeyword, Einleitung (2 bis 3 Sätze), CTA „Jetzt Kontakt aufnehmen“ und Telefonnummer, großes Bild
2. Leistungsbeschreibung: Was genau wir machen (H2), einzelne Arbeiten als H3, Ablauf in Schritten
3. Vertrauen: Bildband mit echten Bildern, passende Projekte (automatisch nach Leistung gefiltert), belegte Qualitätsmerkmale
4. FAQ: 4 bis 6 Fragen, Antworten nur mit bestätigten Angaben
5. Verwandte Leistungen: 2 bis 3 Links mit sprechendem Linktext
6. Abschluss-CTA: Telefon, E-Mail, Formular

### 4.4 Unfallinstandsetzung `/unfallinstandsetzung-mainz/`
- **T:** Unfallinstandsetzung Mainz · Unfallreparatur | KAVOTEC
- **D:** Unfallschaden in Mainz? KAVOTEC repariert Ihr Fahrzeug fachgerecht nach Herstellervorgaben, von der Karosserie bis zur Lackierung. Jetzt Termin anfragen.
- **H1:** Unfallinstandsetzung in Mainz
- H2-Themen: Was nach einem Unfall zu tun ist · Ablauf der Reparatur · Abwicklung mit der Versicherung (B1) · Richtbank und Karosserie · Lackierung nach der Reparatur
- FAQ-Themen: Kosten und Kostenvoranschlag (B2) · Abrechnung mit Haftpflicht- bzw. Kaskoversicherung (B1) · Zusammenarbeit mit Gutachtern (B3) · Ersatzfahrzeug (B4) · Dauer (B5) · Kann jeder Schaden vollständig repariert werden?
- Links: Karosseriearbeiten, Fahrzeuglackierung, Autoglas

### 4.5 Fahrzeuglackierung `/lackierung/`
- **T:** Fahrzeuglackierung Mainz · Autolackiererei | KAVOTEC
- **D:** Auto lackieren lassen in Mainz: Teil- und Komplettlackierung mit hochwertigen Wasserbasislacken. Beratung zu Farbe und Ablauf bei KAVOTEC.
- **H1:** Fahrzeuglackierung in Mainz
- H2-Themen: Teil-, Komplett- und Einzellackierung · Vorbereitung und Grundierung · Wasserbasislacke · Farbtonfindung (C1) · Ablauf
- FAQ-Themen: Wie läuft eine Fahrzeuglackierung ab? · Dauer (C2) · Kosten (B2) · Welche Farben und Effekte sind möglich? (C3) · Kleine Kratzer ausbessern (Spot-Repair, C4) · Garantie (A8)
- Links: Sportwagenlackierung, Unfallinstandsetzung, Karosseriearbeiten

### 4.6 Karosseriearbeiten `/karosseriearbeiten-mainz/`
- **T:** Karosseriewerkstatt Mainz · Karosseriearbeiten | KAVOTEC
- **D:** Karosseriewerkstatt in Mainz: Dellen, Rost, Richtbankarbeiten und Neuaufbau von Karosserien. Fachgerechte Karosseriereparatur bei KAVOTEC.
- **H1:** Karosseriewerkstatt in Mainz
- H2-Themen: Dellen und Beulen (D1) · Rost und Schweißarbeiten (D2) · Richtbankarbeiten · Neuaufbau von Karosserien · Materialien (Stahl, Aluminium, D3)
- FAQ-Themen: Dellen ohne Lackieren entfernen? (D1) · Rost dauerhaft beseitigen (D2) · Aluminiumkarosserien (D3) · Kosten (B2)
- Links: Unfallinstandsetzung, Fahrzeuglackierung, Restaurierung

### 4.7 Autoglas `/autoglas-mainz/`
- **T:** Autoglas Mainz · Steinschlag & Scheibentausch | KAVOTEC
- **D:** Steinschlag oder gerissene Scheibe? Autoglas-Reparatur und Scheibentausch in Mainz bei KAVOTEC. Jetzt Termin vereinbaren.
- **H1:** Autoglas in Mainz
- H2-Themen: Steinschlagreparatur · Scheibentausch · Kalibrierung von Assistenzsystemen (E2) · Abrechnung mit der Teilkasko (E3)
- FAQ-Themen: Wann reparieren, wann tauschen? · Übernimmt die Teilkasko die Kosten? (E3) · Dauer (E4) · Kalibrierung (E2)
- Links: Unfallinstandsetzung, Fahrzeuglackierung
- **Hinweis:** Autoglas kommt auf der alten Website nicht vor. Bitte bestätigen, dass ihr das anbietet und in welchem Umfang (E1).

### 4.8 Sportwagenlackierung `/sportwagenlackierung-mainz/`
- **T:** Sportwagenlackierung Mainz · Premium-Lackierung | KAVOTEC
- **D:** Sportwagen lackieren lassen in Mainz: sorgfältige Lackierung für Sport- und Premiumfahrzeuge, auch Sonderfarbtöne. Beratung bei KAVOTEC.
- **H1:** Sportwagenlackierung in Mainz
- H2-Themen: Besondere Anforderungen bei Sportwagen · Originalfarbtöne und Sonderlacke (F2) · Vorbereitung und Finish · Lackschutz (F3)
- FAQ-Themen: Welche Fahrzeuge? (F1) · Originalfarbton treffen (F2) · Lackschutz, Folie oder Versiegelung (F3) · Dauer und Kosten
- Links: Fahrzeuglackierung, Karosseriearbeiten, Projekte › Sportwagen

### 4.9 Fahrzeugrestaurierung `/restaurierung/`
- **T:** Fahrzeugrestaurierung Mainz · Oldtimerrestaurierung | KAVOTEC
- **D:** Oldtimer restaurieren lassen in Mainz: Strahlen, Konservierung, Karosserie, Lack und Innenraum, mit möglichst viel Originalsubstanz. KAVOTEC berät Sie.
- **H1:** Fahrzeugrestaurierung in Mainz
- H2-Themen: Unser Anspruch: Originalsubstanz erhalten · Eis- und Sandstrahlen · Karosserie und Lack · Technik und Innenausstattung (G3) · Hohlraumkonservierung und Versiegelung · Ablauf einer Restaurierung
- FAQ-Themen: Welche Fahrzeuge restauriert ihr? (G1) · Teil- oder Vollrestaurierung (G2) · Dauer · H-Kennzeichen (G4) · Dokumentation (G5)
- Links: Karosseriearbeiten, Fahrzeuglackierung, Projekte › Oldtimer

### 4.10 Fahrzeuginstandsetzung `/fahrzeuginstandsetzung/`
- **T:** Fahrzeuginstandsetzung Mainz · Aufbauten & Anhänger | KAVOTEC
- **D:** Fahrzeuginstandsetzung in Mainz nach Herstellervorgaben: Aufbauten, Anhänger und Fahrzeugeinrichtungen. Individuelle Lösungen von KAVOTEC.
- **H1:** Fahrzeuginstandsetzung in Mainz
- H2-Themen: Aufbauten (H1) · Anhänger (H2) · Fahrzeugeinrichtungen (H3) · Instandsetzung nach Herstellervorgaben
- FAQ-Themen: Für welche Fahrzeuge? (H4) · Einzelanfertigungen · Abnahme und Zulassung (H5)
- Links: Karosseriearbeiten, Fahrzeuglackierung

### 4.11 Projekte `/projekte/`
- **T:** Projekte aus unserer Werkstatt in Mainz | KAVOTEC
- **D:** Echte Projekte aus unserer Werkstatt in Mainz: vom Ausgangszustand bis zum Ergebnis. Alltagsfahrzeuge, Sportwagen und Oldtimer.
- **H1:** Unsere Projekte
- Aufbau: Einleitung · Filter Alle / Alltagsfahrzeuge / Sportwagen / Oldtimer · Projektkacheln mit Titelbild, Fahrzeug, Leistungen · Paginierung
- Bereichsseiten haben eigene Titel und Einleitungen (z. B. „Oldtimer-Projekte“)
- Einzelnes Projekt: Titel, Fahrzeug, Leistungen (verlinkt), Projektphasen (Ausgangszustand, Zwischenstände, Ergebnis) mit Datum, Text und Galerie, Vorher-nachher, CTA
- Startinhalt: nur echte Projekte mit Fotos von euch (A10). Ohne Material bleibt der Bereich bis zum Livegang mit einem Hinweis leer oder wird erst später verlinkt.

### 4.12 Über uns `/ueber-uns/`
- **T:** Über uns · Lackierbetrieb in Mainz | KAVOTEC
- **D:** Lernen Sie KAVOTEC kennen: Karosserie- und Fahrzeuglackierbetrieb in Mainz unter der Leitung von David Kaczmarek.
- **H1:** Über KAVOTEC
- Sektionen: Geschichte und Gründung (A4) · Geschäftsführer David Kaczmarek mit Foto · Team (A5) · Werkstatt und Ausstattung (A6) · Werte und Arbeitsweise · Mitgliedschaften und Qualifikationen (A7) · Karriere-Hinweis · CTA

### 4.13 Kontakt `/kontakt/`
- **T:** Kontakt · KAVOTEC Fahrzeuglackiererei Mainz
- **D:** So erreichen Sie KAVOTEC in Mainz: Telefon +49 6131 1438776, E-Mail info@kavotec.de, Industriestraße 2. Oder schreiben Sie uns direkt über das Formular.
- **H1:** Kontakt
- Sektionen: Telefon, E-Mail, Adresse, Ansprechpartner · Kontaktformular · Anfahrt (Link zu Google Maps oder Zwei-Klick-Karte, Plan F16) · Gebäudefoto (falls echt)

### 4.14 Impressum und Datenschutz
- Beide bleiben indexierbar, aber ohne SEO-Aufwand. Titel: „Impressum | KAVOTEC“, „Datenschutz | KAVOTEC“.
- Impressum: Angaben nach § 5 DDG, Registergericht und HRB (A3), USt-IdNr., Hinweis zur Verbraucherstreitbeilegung nach § 36 VSBG, kein Link mehr zur abgeschalteten EU-Plattform
- Datenschutz: neuer Text passend zur neuen Seite (Plan F4)

---

## Teil 5: Fragenkatalog

Ohne diese Angaben schreibe ich die betroffenen Absätze und FAQs nicht. Kurze Stichworte reichen.

### A: Unternehmen allgemein
- **A1** Schreibweise im Text: „KAVOTEC“ (wie im Logo) oder „Kavotec“?
- **A2** Fax 0 61 31 / 14 38 779 weiterhin angeben?
- **A3** Registergericht und HRB-Nummer? USt-IdNr. DE287407925 noch aktuell?
- **A4** Gründungsjahr bzw. seit wann gibt es den Betrieb? Gibt es eine kurze Geschichte?
- **A5** Wie viele Mitarbeitende? Dürfen Namen und Fotos des Teams gezeigt werden?
- **A6** Ausstattung, die erwähnt werden darf (z. B. Lackierkabine, Richtbank-System, Messsysteme)?
- **A7** Meisterbetrieb? Innung, Handwerkskammer, Zertifizierungen, Partner von Versicherungen oder Herstellern?
- **A8** Gibt es eine Garantie auf Lackier- oder Reparaturarbeiten? Wie lange?
- **A9** Einzugsgebiet: nur Mainz oder auch Wiesbaden und Rhein-Main? (nur für Fließtext, keine eigenen Ortsseiten)
- **A10** Gibt es echte Fotos (Werkstatt, Team, Fahrzeuge, Vorher-nachher)? Falls nicht: Fotoshooting vor Phase 7?
- **A11** Gibt es Zugang zur Google Search Console oder zum alten WordPress-Backend?
- **A12** H1 auf der Startseite im Video: „Fahrzeuglackiererei in Mainz“ einverstanden?
- **A13** Gibt es Social-Media-Profile, die verlinkt werden sollen? (Auf der alten Seite sind Facebook- und Instagram-Symbole, aber ohne Link.)

### B: Unfallinstandsetzung
- **B1** Übernehmt ihr die Abwicklung mit der Versicherung? Mit Haftpflicht und Kasko? Direktabrechnung?
- **B2** Kostenvoranschlag: kostenlos? Dürfen Preisspannen oder Richtwerte genannt werden, oder immer „nach Besichtigung“?
- **B3** Zusammenarbeit mit Gutachtern, oder vermittelt ihr einen?
- **B4** Ersatzfahrzeug, Hol- und Bringservice, Abschleppdienst?
- **B5** Typische Dauer einer Unfallreparatur?

### C: Fahrzeuglackierung
- **C1** Welches Lacksystem bzw. welcher Hersteller (Wasserbasislack von …)? Farbtonmessung per Spektralfotometer?
- **C2** Typische Dauer für Teil- und Komplettlackierung?
- **C3** Möglich: Effektlacke, Matt, Mehrschicht, Sonderfarben, Felgen, Kleinteile?
- **C4** Spot-Repair oder Smart-Repair für kleine Schäden?

### D: Karosseriearbeiten
- **D1** Ausbeulen ohne Lackieren (Ausdrücktechnik)?
- **D2** Rostbeseitigung und Schweißarbeiten, auch an Oldtimern?
- **D3** Aluminium- und Mischbau-Karosserien?

### E: Autoglas
- **E1** Bietet ihr Autoglas selbst an oder mit einem Partner? Reparatur und Tausch?
- **E2** Kalibrierung von Kamera und Assistenzsystemen nach dem Scheibentausch?
- **E3** Abwicklung mit der Teilkasko?
- **E4** Dauer eines Scheibentauschs?

### F: Sportwagenlackierung
- **F1** Mit welchen Marken bzw. Fahrzeugen habt ihr Erfahrung? Dürfen Marken genannt werden (nur beschreibend, ohne Logos)?
- **F2** Originalfarbtöne und Sonderfarben (z. B. Paint to Sample)?
- **F3** Lackschutzfolie, Keramikversiegelung, Politur?

### G: Restaurierung
- **G1** Welche Fahrzeuge, Marken und Epochen? Auch Youngtimer?
- **G2** Teil- und Vollrestaurierungen?
- **G3** Technik, Motor und Innenausstattung selbst oder mit Partnern (z. B. Sattlerei)?
- **G4** Begleitung zum H-Kennzeichen bzw. Oldtimergutachten?
- **G5** Fotodokumentation für Kunden?

### H: Fahrzeuginstandsetzung (Fahrzeugbau)
- **H1** Welche Aufbauten (z. B. Pritschen, Koffer, Kipper)?
- **H2** Welche Anhänger (Bau, Reparatur, Umbau)?
- **H3** Welche Fahrzeugeinrichtungen (z. B. Werkstatteinrichtungen für Transporter)?
- **H4** Eher Gewerbekunden, Privatkunden oder beides?
- **H5** Kümmert ihr euch um Abnahme bzw. Eintragung (TÜV)?

### K: Karriere
- **K1** Gesucht werden aktuell (z. B. Lackierer, Karosseriebauer, Azubis)? Ausbildungsbetrieb?
- **K2** Was bietet ihr Mitarbeitenden (nur echte Punkte)?
- **K3** Bewerbung per E-Mail an info@kavotec.de oder eine andere Adresse?

---

## Teil 6: Nächste Schritte nach der Abnahme
1. Antworten aus Teil 5 einarbeiten, Konzept auf „abgenommen“ setzen
2. Phase 2: lokale WordPress-Umgebung in Local und Repo-Gerüst
3. Parallel: IPv6-Problem der jetzigen Domain beheben lassen (Teil 1.7), unabhängig vom Relaunch
