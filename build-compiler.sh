#!/usr/bin/env bash
set -euo pipefail
ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd -P)"
BUILD="${BUILD_DIR:-$ROOT/.build-compiler}"
mkdir -p "$BUILD"
BUILD="$(cd "$BUILD" && pwd -P)"
mkdir -p "${CARGO_HOME:-$HOME/.cargo}"
export CARGO_HOME="$(cd "${CARGO_HOME:-$HOME/.cargo}" && pwd -P)"
PHP_BIN="${PHP_BIN:-php}"
RUST=1.100.1
SHAPER_SHA=a47a3abdba42273c1bb577a1f03c98d2460c1e10
"$PHP_BIN" -r 'exit(PHP_VERSION_ID >= 80300 && PHP_INT_SIZE === 8 && extension_loaded("mbstring") ? 0 : 1);'
if [[ ! -d "$BUILD/shaper/.git" ]]; then
    git init -q "$BUILD/shaper"
    git -C "$BUILD/shaper" fetch -q --depth 1 https://github.com/naokin0415/opentype-shaper "$SHAPER_SHA"
    git -C "$BUILD/shaper" checkout -q --detach FETCH_HEAD
fi
[[ "$(git -C "$BUILD/shaper" rev-parse HEAD)" = "$SHAPER_SHA" ]]
for f in tools/wasm2php.php tools/wasm2php-runtime.php.inc; do git -C "$BUILD/shaper" show "$SHAPER_SHA:$f" > "$BUILD/shaper/$f"; done
rm -f "$BUILD/shaper/tools/wasm2php-lazy.py"
for patch in wasm2php.patch wasm2php-lazy.patch; do git -C "$BUILD/shaper" apply --check "$ROOT/patches/$patch"; git -C "$BUILD/shaper" apply "$ROOT/patches/$patch"; done
rustup toolchain install "$RUST" --profile minimal
rustup target add wasm32-wasip1 --toolchain "$RUST"
export CARGO_NET_GIT_FETCH_WITH_CLI=true CARGO_TARGET_DIR="$BUILD/target-compiler"
export CARGO_ENCODED_RUSTFLAGS="$(printf '%s\037%s\037%s\037%s\037%s\037%s\037%s\037%s' '-C' 'target-cpu=mvp' '-C' 'target-feature=+bulk-memory,+sign-ext' '-C' 'link-arg=--max-memory=16777216' "--remap-path-prefix=$ROOT=/astro-php" "--remap-path-prefix=$CARGO_HOME=/cargo")"
cargo +"$RUST" build --locked --manifest-path "$ROOT/compiler-wrapper/Cargo.toml" --lib --release --target wasm32-wasip1
RAW="$CARGO_TARGET_DIR/wasm32-wasip1/release/astro_compiler_php.wasm"
TARBALL="$BUILD/binaryen-134.0.0.tgz"
if [[ ! -f "$TARBALL" ]]; then curl -fsSL --retry 3 https://registry.npmjs.org/binaryen/-/binaryen-134.0.0.tgz -o "$TARBALL.tmp"; mv "$TARBALL.tmp" "$TARBALL"; fi
node - "$TARBALL" <<'JS'
const fs=require('node:fs'), crypto=require('node:crypto');
const actual='sha512-'+crypto.createHash('sha512').update(fs.readFileSync(process.argv[2])).digest('base64');
if(actual!=='sha512-iKmXcktGAG8SaA5fO89u/d+c4CI5cFttwa1jy092kLMaRsleMssPWa5cTDlc39iNVd5gzA+nv+ssqzR1eVUeJQ==')throw new Error('Binaryen integrity mismatch');
JS
mkdir -p "$BUILD/binaryen";tar -xzf "$TARBALL" -C "$BUILD/binaryen" --strip-components=1
"$BUILD/binaryen/bin/wasm-opt" "$RAW" --dce --duplicate-function-elimination --remove-unused-module-elements --vacuum --strip-debug --strip-producers -o "$BUILD/astro_compiler_php.wasm"
node - "$BUILD/astro_compiler_php.wasm" <<'JS'
const fs=require('node:fs');
const actual=WebAssembly.Module.imports(new WebAssembly.Module(fs.readFileSync(process.argv[2]))).map(x=>x.module+':'+x.name).sort();
const expected=['random_get','environ_get','environ_sizes_get','clock_time_get','fd_write','proc_exit'].map(x=>'wasi_snapshot_preview1:'+x).sort();
if(JSON.stringify(actual)!==JSON.stringify(expected))throw new Error('Unexpected WASI host imports');
JS
unset W2P_INLINE W2P_INLINE_CALLS W2P_INLINE_MAX W2P_INLINE_DEPTH
"$PHP_BIN" -d memory_limit=2G "$BUILD/shaper/tools/wasm2php.php" "$BUILD/astro_compiler_php.wasm" "$BUILD/compiler-generated.php" 'AstroPHP\Internal\CompilerGenerated' --checked
mkdir -p "$ROOT/generated-compiler"
find "$ROOT/generated-compiler" -maxdepth 1 -type f -name '*.php' -delete
python3 "$ROOT/split-compiler.py" "$BUILD/compiler-generated.php" "$ROOT/generated-compiler" "$BUILD/shaper/tools/wasm2php-lazy.py"
