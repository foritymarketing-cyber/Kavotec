#!/usr/bin/env bash
# Bindet Theme und Plugin per Symlink in die Local-Site ein.
set -euo pipefail
REPO="$(cd "$(dirname "$0")/.." && pwd)"
WPC="${LOCAL_WP_CONTENT:-$HOME/Local Sites/kavotec/app/public/wp-content}"
[ -d "$WPC" ] || { echo "wp-content nicht gefunden: $WPC"; exit 1; }
ln -sfn "$REPO/theme/kavotec" "$WPC/themes/kavotec"
ln -sfn "$REPO/plugin/kavotec-core" "$WPC/plugins/kavotec-core"
ls -l "$WPC/themes/kavotec" "$WPC/plugins/kavotec-core"
