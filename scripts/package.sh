#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "${BASH_SOURCE[0]}")/.."
mkdir -p dist
sha256sum --check --quiet generated.sha256
composer validate --no-check-publish --strict
composer archive --format=zip --dir=dist --file=astro-php-0.1.0-rc1
python3 - <<'PY'
import zipfile
with zipfile.ZipFile('dist/astro-php-0.1.0-rc1.zip') as z:
 assert z.testzip() is None
 names=z.namelist()
 assert all(n in names for n in ['composer.json','src/Parser.php','generated/generated.php','LICENSE','THIRD_PARTY_NOTICES.txt','licenses/rust-std-COPYRIGHT-library.html'])
 assert not any(n.startswith(('tests/','audit/','tooling/','wrapper/','vendor/','.github/','dist/')) or n.endswith('.wasm') for n in names)
 print('Contents verified:',len(names),'files')
PY
sha256sum dist/astro-php-0.1.0-rc1.zip
