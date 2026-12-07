#!/bin/bash
# Builds the static staging copy of the Rive site from the theme, using a throwaway WordPress (Playground).
# Usage: tools/build-staging.sh <base url ending in /> [output dir]
set -e
ROOT=$(cd "$(dirname "$0")/.." && pwd)
BASE=${1:?base url}; OUT=${2:-$ROOT/staging-site}
PG=${PLAYGROUND:-"npx --yes @wp-playground/cli@3.1.68"}
LOG=$(mktemp)
setsid $PG server --port=9400 --mount=$ROOT/rive-theme:/wordpress/wp-content/themes/rive --blueprint=$ROOT/tools/blueprint.json > $LOG 2>&1 &
PID=$!
trap 'kill -- -$PID 2>/dev/null || true' EXIT
for i in $(seq 1 300); do
  [ "$(curl -s -o /dev/null -w '%{http_code}' --noproxy '*' http://127.0.0.1:9400/category-winners/nike/)" = "200" ] && break
  sleep 1
done
echo "WordPress ready after ${i}s"
rm -rf "$OUT"; mkdir -p "$OUT"
( cd "$OUT" && wget -q -m -p -k -nH --no-proxy -e robots=off \
  --reject-regex '(/feed|wp-json|xmlrpc|/comments|\?p=|oembed|wp-login|/wp-admin)' \
  http://127.0.0.1:9400/ http://127.0.0.1:9400/category-winners/ http://127.0.0.1:9400/robots.txt ) || true
python3 -I $ROOT/tools/postprocess.py "$OUT" "$BASE"
N=$(find "$OUT" -name index.html | wc -l); echo "pages: $N"
[ "$N" -ge 22 ] || { echo "too few pages"; tail -20 $LOG; exit 1; }
