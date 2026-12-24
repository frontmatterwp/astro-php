#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "${BASH_SOURCE[0]}")/.."
php_bin="${PHP_BIN:-php}"
version=$("$php_bin" -n -r 'echo PHP_VERSION;')
"$php_bin" -n -d memory_limit=64M bounds.php
"$php_bin" -n -d memory_limit=64M pressure.php
"$php_bin" -n -d memory_limit=64M tests/resource-security.php
"$php_bin" -n -d memory_limit=64M tests/lazy-security.php
"$php_bin" -n -d memory_limit=64M benchmark.php < fixtures.jsonl > "php-$version.jsonl" 2> "matrix-$version.json"
node compare.cjs "$version"
python3 - "$version" <<'PY'
import json,sys
m=json.load(open(f'matrix-{sys.argv[1]}.json'))
assert m['cases']==529 and m['peak_allocated']<=64*1024**2
assert m['first_parse_ms']<3000 and m['median_warm_ms']<25, m
print(m)
PY
