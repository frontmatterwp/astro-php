#!/usr/bin/env bash
set -euo pipefail
ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd -P)"
BUILD="${BUILD_DIR:-$ROOT/.build}"
mkdir -p "$BUILD"
BUILD="$(cd "$BUILD" && pwd -P)"
mkdir -p "${CARGO_HOME:-$HOME/.cargo}"
export CARGO_HOME="$(cd "${CARGO_HOME:-$HOME/.cargo}" && pwd -P)"
ASTRO_SHA=ae89f86d9f97190b2796761ecf2b75aca599cea9
OXC_SHA=fda989c19c36a48628b480759c49b62e2a59892c
SHAPER_SHA=a47a3abdba42273c1bb577a1f03c98d2460c1e10
RUST=1.100.1
PHP_BIN="${PHP_BIN:-php}"
"$PHP_BIN" -r 'exit(PHP_VERSION_ID >= 80300 && PHP_INT_SIZE === 8 && extension_loaded("mbstring") ? 0 : 1);' || { echo "Build requires 64-bit PHP >= 8.3 with mbstring (build-time only)" >&2; exit 1; }
checkout() {
    local url="$1" sha="$2" dir="$3"
    if [[ ! -d "$dir/.git" ]]; then
        git init -q "$dir"
        git -C "$dir" fetch -q --depth 1 "$url" "$sha"
        git -C "$dir" checkout -q --detach FETCH_HEAD
    fi
    [[ "$(git -C "$dir" rev-parse HEAD)" == "$sha" ]] || { echo "Wrong commit in $dir" >&2; exit 1; }
}
checkout https://github.com/withastro/compiler-rs "$ASTRO_SHA" "$BUILD/astro"
checkout https://github.com/naokin0415/opentype-shaper "$SHAPER_SHA" "$BUILD/shaper"
# Ensure unchanged copies of upstream parser/diagnostic glue.
cmp "$BUILD/astro/crates/astro_napi/src/ast_comments.rs" "$ROOT/wrapper/src/ast_comments.rs"
cmp "$BUILD/astro/crates/astro_codegen/src/diagnostic.rs" "$ROOT/wrapper/src/diagnostic.rs"
grep -q "$OXC_SHA" "$ROOT/wrapper/Cargo.lock"
# Only these files in the isolated pinned build checkout are regenerated.
for f in tools/wasm2php.php tools/wasm2php-runtime.php.inc; do
    git -C "$BUILD/shaper" show "$SHAPER_SHA:$f" > "$BUILD/shaper/$f"
done
git -C "$BUILD/shaper" apply --check "$ROOT/patches/wasm2php.patch"
git -C "$BUILD/shaper" apply "$ROOT/patches/wasm2php.patch"
rm -f "$BUILD/shaper/tools/wasm2php-lazy.py"
for patch in wasm2php-lazy.patch; do
    git -C "$BUILD/shaper" apply --check "$ROOT/patches/$patch"
    git -C "$BUILD/shaper" apply "$ROOT/patches/$patch"
done
rustup toolchain install "$RUST" --profile minimal
rustup target add wasm32-unknown-unknown --toolchain "$RUST"
export CARGO_NET_GIT_FETCH_WITH_CLI=true
export CARGO_TARGET_DIR="$BUILD/target"
# Speed/size balanced Rust compilation, with the WASM memory limited to 64 pages (4 MiB).
export CARGO_PROFILE_RELEASE_OPT_LEVEL=1 CARGO_PROFILE_RELEASE_LTO=fat
export CARGO_ENCODED_RUSTFLAGS="$(printf '%s\037%s\037%s\037%s\037%s\037%s\037%s\037%s' '-C' 'target-cpu=mvp' '-C' 'target-feature=+bulk-memory,+sign-ext' '-C' 'link-arg=--max-memory=4194304' "--remap-path-prefix=$ROOT=/astro-php" "--remap-path-prefix=${CARGO_HOME:-$HOME/.cargo}=/cargo")"
cargo +"$RUST" build --locked --manifest-path "$ROOT/wrapper/Cargo.toml" --lib --release --target wasm32-unknown-unknown
RAW="$CARGO_TARGET_DIR/wasm32-unknown-unknown/release/astro_parser_poc.wasm"

# Pinned Binaryen. Only build-time Node is required; no NPM package is shipped.
TARBALL="$BUILD/binaryen-134.0.0.tgz"
if [[ ! -f "$TARBALL" ]]; then npm pack --ignore-scripts --pack-destination "$BUILD" binaryen@134.0.0; fi
node - "$TARBALL" <<'JS'
const fs=require('node:fs'), crypto=require('node:crypto');
const actual='sha512-'+crypto.createHash('sha512').update(fs.readFileSync(process.argv[2])).digest('base64');
if(actual!=='sha512-iKmXcktGAG8SaA5fO89u/d+c4CI5cFttwa1jy092kLMaRsleMssPWa5cTDlc39iNVd5gzA+nv+ssqzR1eVUeJQ==')throw new Error('Binaryen integrity mismatch');
JS
mkdir -p "$BUILD/binaryen"
tar -xzf "$TARBALL" -C "$BUILD/binaryen" --strip-components=1
"$BUILD/binaryen/bin/wasm-opt" "$RAW" --dce --duplicate-function-elimination --remove-unused-module-elements --vacuum --strip-debug --strip-producers -o "$BUILD/astro_parser_poc.wasm"

# wasm2php: checked byte-string memory; leave optional inlining off.
unset W2P_INLINE W2P_INLINE_CALLS W2P_INLINE_MAX W2P_INLINE_DEPTH
"$PHP_BIN" -d memory_limit=1G "$BUILD/shaper/tools/wasm2php.php" "$BUILD/astro_parser_poc.wasm" "$BUILD/generated.php" "AstroPHP\\Internal\\Generated" --checked
grep -F 'if ($old + $n > 64)' "$BUILD/generated.php" >/dev/null
# Deterministic build-only lazy class emission; WASM bodies and guards remain intact.
mkdir -p "$ROOT/generated"
find "$ROOT/generated" -maxdepth 1 -type f \( -name 'chunk_*.php' -o -name 'C[0-9]*.php' \) -delete
python3 "$ROOT/split.py" "$BUILD/generated.php" "$ROOT/generated" "$BUILD/shaper/tools/wasm2php-lazy.py"
cp "$BUILD/astro_parser_poc.wasm" "$ROOT/astro_parser_poc.wasm"
"$PHP_BIN" -n -d memory_limit=64M "$ROOT/bounds.php"
