#!/usr/bin/env bash
# Erzeugt installierbare ZIP-Dateien für Theme und Plugin in dist/.
set -euo pipefail
cd "$(dirname "$0")/.."
rm -rf dist && mkdir -p dist
if [ -d plugin/kavotec-core/src ] && find plugin/kavotec-core/src -name block.json | grep -q .; then
  npm run build
fi
(cd theme && zip -rq ../dist/kavotec-theme.zip kavotec -x '*/.gitkeep' '*.DS_Store')
(cd plugin && zip -rq ../dist/kavotec-core.zip kavotec-core -x 'kavotec-core/src/*' '*/.gitkeep' '*.DS_Store')
ls -lh dist
