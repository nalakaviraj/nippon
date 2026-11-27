#!/usr/bin/env bash
set -euo pipefail
cd -- "$(dirname -- "$0")"
docker start sparecom-db >/dev/null
for attempt in {1..60}; do
  if docker exec sparecom-db sh -c 'MYSQL_PWD="$MYSQL_PASSWORD" mysqladmin ping -u sparecom --silent' >/dev/null 2>&1; then break; fi
  sleep 1
done
extensions=()
for module in gd bcmath; do
  module_path="$PWD/.local/php/usr/lib/php/20230831/$module.so"
  if [[ -f "$module_path" ]]; then extensions+=(-d "extension=$module_path"); fi
done
exec php "${extensions[@]}" -S 127.0.0.1:8091 -t Files "$PWD/local-router.php"
