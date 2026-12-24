# License and attribution review (private release candidate)

This is a technical inventory and proposed licensing arrangement for owner review, not a legal opinion or authority to publish.

## Findings

- The pinned Astro compiler-rs and OXC sources declare MIT; original upstream notices are retained in `LICENSE-astro-compiler` and `LICENSE-oxc`.
- The upstream wasm2php transpiler declares MIT; `LICENSE-wasm2php` preserves its notice. The local patch marks the instruction-semantic, bounds and memory-limit modifications, and the generated banner identifies the real Astro/OXC source.
- cargo-about 0.9.3 completed with `--locked --fail` for wasm32-unknown-unknown. The locked graph has 86 packages, including the local crate; all 85 third-party crates have declared licenses. Selected SPDX identifiers: MIT, Apache-2.0, Unicode-3.0 and BSL-1.0. Some source crates offer alternate permissive licenses; the report chooses an allowed option. No unapproved license was reported by that tool.
- `THIRD_PARTY_NOTICES.txt` preserves 31 selected text groups and the actual source LICENSE, COPYING, NOTICE and COPYRIGHT texts for all 85 dependencies (42 original groups, exact duplicate texts deduplicated with their names retained). The missing oxc_index license file in its crates.io archive was retrieved from its exact source commit `398e7357fdf40cc9e363b9269ba7e3c0abe6ca77`; the pinned OXC workspace root notice covers its Git crates.
- The Rust standard library carries separate copyright and dependency notices. `licenses/rust-std-COPYRIGHT-library.html` is copied unmodified from Rust 1.100.1, with accompanying relevant license texts. That upstream inventory includes platform-specific components, not all of which are linked into wasm32-unknown-unknown; it does not establish that every inventoried component is distributed here.
- WABT, Binaryen, cargo-about, Composer, static-analysis/fuzzing tools and WordPress test fixtures are build or test tools. They are not dependencies of the intended runtime distribution.

The proposed first-party license for the private glue is MIT (see `LICENSE`). The third-party terms, copyrights and notices remain applicable to their respective components. Owner approval of the license/name and public distribution is still required before releasing. Keep the notice bundle with any distribution; Apache-licensed components retain the supplied license and attribution/NOTICE material, Unicode data retains its license text, and modified source is identified by the pinned build/patches.

## Repeat review after dependency updates

```sh
bash tests/verify-licenses.sh
```

The pinned cargo-about binary is checksum-verified; the script uses Cargo.lock, a fixed target, an explicit accepted-license allowlist and the actual source texts. It fails on unresolved licensors/missing source license files, and the oxc_index fallback requires its exact upstream source revision. The Rust standard-library notice is sourced from the pinned Rust toolchain. Full technical evidence: `audit/evidence/license-review.json`. No automatic publication is configured.
