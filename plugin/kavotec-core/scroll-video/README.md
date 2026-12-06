# Scroll-Video (geschützt)

Scroll-gesteuerte Bildsequenz oben auf der Startseite. Nicht im WordPress-Backend sichtbar oder änderbar.

- `config.php`: Texte, Links, Zeitachse (Scroll-Fortschritt → Videozeit), Scrollstrecke, Anzahl Frames
- `scroll-video.php`: gesperrter Server-Block `kavotec/scroll-video` (nur im Template `front-page.html`)
- `assets/`: JavaScript (Canvas, rAF) und CSS
- `frames/`: WebP-Bildsequenzen `desktop/` (1280 px) und `mobil/` (720 px), je 12 Bilder pro Sekunde, plus Poster

Neues Video: `tools/build-scroll-frames.sh pfad/zum/video.mp4`, danach in `config.php` `frames`, `version` und die Zeitpunkte in `stops` anpassen.
Hinweis: Das Skript leert `frames/` vorher; den Ordner bei Bedarf zuerst von Hand entfernen.
