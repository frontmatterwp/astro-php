#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "${BASH_SOURCE[0]}")/.."
mkdir -p tooling/cargo-about audit
A=tooling/cargo-about
URL=https://github.com/EmbarkStudios/cargo-about/releases/download/0.9.3/cargo-about-0.9.3-x86_64-unknown-linux-musl.tar.gz
if [[ ! -f "$A/about.tar.gz" ]]; then curl -fsSL "$URL" -o "$A/about.tar.gz"; fi
echo "3ad1e94ea1e63d69d1961f4fb15ccbbe9575d906111f96d2cb4dce6df48f71b4  $A/about.tar.gz" | sha256sum -c
tar -xzf "$A/about.tar.gz" -C "$A"
AB="$A/cargo-about-0.9.3-x86_64-unknown-linux-musl/cargo-about"
cargo +1.100.1 metadata --locked --format-version 1 --manifest-path wrapper/Cargo.toml --filter-platform wasm32-unknown-unknown > audit/cargo-metadata.json
"$AB" about generate --config wrapper/about.toml --manifest-path wrapper/Cargo.toml --target wasm32-unknown-unknown --locked --fail --format json -o audit/cargo-about.json
python3 scripts/generate-notices.py audit/cargo-about.json audit/cargo-metadata.json "$(rustc +1.100.1 --print sysroot)/share/doc/rust"
