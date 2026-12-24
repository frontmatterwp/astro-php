#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "${BASH_SOURCE[0]}")/.."
VERSION="${1:-0.1.0-rc2}"
[[ "$VERSION" =~ ^[0-9]+\.[0-9]+\.[0-9]+-rc[0-9]+$ ]] || { echo 'Expected a private release candidate version' >&2; exit 1; }
export COMPOSER_ROOT_VERSION="$VERSION"
archive="astro-php-$VERSION"
mkdir -p dist
sha256sum --check --quiet generated.sha256
composer validate --no-check-publish --strict
composer archive --format=zip --dir=dist --file="$archive"
python3 - "dist/$archive.zip" <<'PY'
import hashlib,sys,zipfile
from pathlib import Path
with zipfile.ZipFile(sys.argv[1]) as z:
 assert z.testzip() is None
 names=set(z.namelist())
 assert len(names)==len(z.namelist())
 assert all(n in names for n in ['composer.json','src/Parser.php','generated/generated.php','LICENSE','THIRD_PARTY_NOTICES.txt','licenses/rust-std-COPYRIGHT-library.html','PERFORMANCE.md'])
 assert not any(n.startswith(('tests/','audit/','audit-tools/','tooling/','wrapper/','patches/','scripts/','experiments/','vendor/','.github/','dist/')) or n.endswith('.wasm') for n in names)
 expected={}
 for line in Path('generated.sha256').read_text().splitlines():
  digest,path=line.split(None,1)
  if path.startswith('generated/'):expected[path]=digest
 assert {n for n in names if n.startswith('generated/') and n.endswith('.php')}==set(expected)
 for path,digest in expected.items():
  assert hashlib.sha256(z.read(path)).hexdigest()==digest,path
 print('Contents verified:',len(names),'entries;',len(expected),'generated PHP files match the pinned manifest')
PY
(cd dist && sha256sum "$archive.zip") | tee "dist/$archive.sha256"
