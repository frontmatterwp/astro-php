#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "${BASH_SOURCE[0]}")/.."
mkdir -p tooling/spec-results audit
if [[ ! -d tooling/wasm-spec/.git ]];then
 git init -q tooling/wasm-spec
 git -C tooling/wasm-spec fetch -q --depth 1 https://github.com/WebAssembly/spec 7296ef2a49f97948933a429d754ef3beb4a132ac
 git -C tooling/wasm-spec checkout -q --detach FETCH_HEAD
fi
[[ "$(git -C tooling/wasm-spec rev-parse HEAD)" == 7296ef2a49f97948933a429d754ef3beb4a132ac ]]
npm install --prefix tooling/wabt --no-save --ignore-scripts --no-audit --no-fund wabt@1.0.39
for type in float int;do
 python3 "tests/spec-$type.py" tooling/wasm-spec tooling/spec-results
 for width in 32 64;do
   letter=f; [[ "$type" != int ]] || letter=i
   name="$letter$width"
   tooling/wabt/node_modules/wabt/bin/wat2wasm "tooling/spec-results/$name.wat" -o "tooling/spec-results/$name.wasm"
   php -n -d memory_limit=1G .build/shaper/tools/wasm2php.php "tooling/spec-results/$name.wasm" "tooling/spec-results/$name.php" "Spec${type^}" --checked
   php -n "tests/spec-$type.php" "tooling/spec-results/$name.php" "tooling/spec-results/$name.json" "$width" > "audit/spec-$name.json"
 done
done
python3 - <<'PY'
import json,pathlib
for p in sorted(pathlib.Path('audit').glob('spec-*.json')):
 r=json.load(p.open());print(p,r['pass'],r['total']);assert r['pass']==r['total'] and not r['failures']
PY
tooling/wabt/node_modules/wabt/bin/wat2wasm tests/indirect.wat -o tooling/spec-results/indirect.wasm
php -n -d memory_limit=1G .build/shaper/tools/wasm2php.php tooling/spec-results/indirect.wasm tooling/spec-results/indirect.php SpecIndirect --checked
php -n tests/indirect-test.php tooling/spec-results/indirect.php
