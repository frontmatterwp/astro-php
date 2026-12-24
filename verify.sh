#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "${BASH_SOURCE[0]}")"
PHP_BIN="${PHP_BIN:-php}"
BUILD="${BUILD_DIR:-$PWD/.build}"
export CARGO_TARGET_DIR="$BUILD/target"
cargo +1.100.1 build --locked --manifest-path wrapper/Cargo.toml --bin astro_parser_poc --release
python3 - <<'PY' | "$CARGO_TARGET_DIR/release/astro_parser_poc" > native.raw.jsonl
import json
for line in open('fixtures.jsonl'):
 print(json.dumps(json.loads(line)['source'],ensure_ascii=False))
PY
python3 - <<'PY'
import json
with open('native.jsonl','w') as o:
 for f,r in zip(open('fixtures.jsonl'),open('native.raw.jsonl'),strict=True):
  o.write(json.dumps({'name':json.loads(f)['name'],'result':json.loads(r)},ensure_ascii=False)+'\n')
PY
version=$("$PHP_BIN" -n -r 'echo PHP_VERSION;')
"$PHP_BIN" -n -d memory_limit=64M bounds.php
"$PHP_BIN" -n -d memory_limit=64M pressure.php
"$PHP_BIN" -n -d memory_limit=64M batch.php < fixtures.jsonl > "php-$version.jsonl"
"$PHP_BIN" -n -d memory_limit=64M repeat.php > "repeat-$version.json"
node compare.cjs "$version"
