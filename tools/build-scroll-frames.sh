#!/usr/bin/env bash
# Erzeugt aus dem Higgsfield-MP4 die Bildsequenzen für das Scroll-Video (Desktop und Mobil) und die Posterbilder.
# Aufruf: tools/build-scroll-frames.sh [pfad/zum/video.mp4] [zielordner-name]
# Der Zielordner liegt unter plugin/kavotec-core/scroll-video/ und muss in config.php unter "ordner" stehen.
# Danach in plugin/kavotec-core/scroll-video/config.php "frames" und ggf. die Zeitpunkte der Phasen prüfen.
set -euo pipefail
cd "$(dirname "$0")/.."

SRC="${1:-inhalte/Videos/ddeb9894-9287-4ca4-a5e1-636949f2f8eb.mp4}"
OUT="plugin/kavotec-core/scroll-video/${2:-frames}"
FPS="${FPS:-12}"

command -v ffmpeg >/dev/null || { echo "ffmpeg fehlt (brew install ffmpeg)"; exit 1; }
[ -f "$SRC" ] || { echo "Video nicht gefunden: $SRC"; exit 1; }

mkdir -p "$OUT/desktop" "$OUT/mobil"
ffmpeg -v error -i "$SRC" -vf "fps=$FPS,scale=1280:-2:flags=lanczos,unsharp=5:5:0.6" -c:v libwebp -quality 78 -compression_level 6 "$OUT/desktop/%04d.webp"
ffmpeg -v error -i "$SRC" -vf "fps=$FPS,scale=720:-2:flags=lanczos,unsharp=3:3:0.5"  -c:v libwebp -quality 72 -compression_level 6 "$OUT/mobil/%04d.webp"

# Poster: erstes Bild (Start der Animation) und letztes Bild (fertiges Auto, für reduzierte Bewegung und ohne JavaScript).
ffmpeg -v error -y -i "$SRC" -frames:v 1 -vf "scale=1280:-2" -c:v libwebp -quality 72 "$OUT/poster-start.webp"
ffmpeg -v error -y -sseof -0.1 -i "$SRC" -frames:v 1 -vf "scale=1280:-2" -c:v libwebp -quality 72 "$OUT/poster-ende.webp"

N=$(ls "$OUT/desktop" | wc -l | tr -d ' ')
echo "Frames pro Set: $N (bei $FPS fps)"
du -sh "$OUT/desktop" "$OUT/mobil"
