#!/usr/bin/env bash
# WP-CLI gegen die Local-Site "kavotec" ausführen (ohne Local-Site-Shell).
# Aufruf: bash tools/wp-local.sh <wp-cli-befehl> ...   (Site muss in Local laufen)
set -euo pipefail
R="$HOME/Library/Application Support/Local"
SITE_ID=$(python3 -I -c "import json,sys;d=json.load(open(sys.argv[1]));print(next(k for k,v in d.items() if v.get('domain')=='kavotec.local'))" "$R/sites.json")
PHPDIR=$(ls -d "$R"/lightning-services/php-*/bin/darwin*/bin | tail -1)
SOCK="$R/run/$SITE_ID/mysql/mysqld.sock"
export PHPRC="$R/run/$SITE_ID/conf/php"
exec "$PHPDIR/php" -d mysqli.default_socket="$SOCK" -d pdo_mysql.default_socket="$SOCK" \
  /Applications/Local.app/Contents/Resources/extraResources/bin/wp-cli/wp-cli.phar \
  --path="$HOME/Local Sites/kavotec/app/public" "$@"
