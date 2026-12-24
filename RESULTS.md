# AstroPHP optimization experiment

**Target met:** all 529 fixtures match both native Rust AST and diagnostic output under an enforced **64 MiB PHP memory limit**, without OPcache or other optional runtime dependencies, on 64-bit Linux PHP 8.2.30, 8.3.30, 8.4.16 and 8.5.2 (2,116/2,116 total).

## Selected build
- Rust 1.100.1, `opt-level=z`, thin LTO, one codegen unit, MVP CPU with bulk-memory/sign-extension.
- Binaryen 134.0.0 pinned by npm tarball SHA-512; dead code elimination, duplicate-function elimination, unused-module elimination, vacuum and debug/producer stripping. Avoid aggressive optimization levels because the smaller WASM did not make PHP faster.
- wasm2php checked byte-string memory, inlining disabled, 0 imports. Correct the previous opcode capitalization typo and additionally honor the WASM-declared maximum in the existing memory.grow runtime. No change to Astro's parser.
- Deterministic build-only split of top-level generated functions into ~64 KiB files (88 chunks plus runtime/entry and init). Function bodies unchanged. Thin wrapper loads the generated PHP on first actual parse, not when the wrapper is included. No function-level lazy-loading machinery needed.
- Generated PHP 5,677,229 bytes across the 90 files, versus 7,771,726 bytes monolithic; WASM approximately 608 KiB vs 1.16 MiB. Final fresh isolated build produced **byte-identical WASM and all generated PHP files**.

## Measurements
Three sequential screening runs using the same fixture corpus (PHP 8.4.16, OPcache off), measuring load time and median parse time. All compared variants passed parity unless explicitly noted; timing varies by machine and load.

| Configuration | Load median | Parse median | Allocated peak |
|---|---:|---:|---:|
| Previous monolithic (Rust s/fat) | 759 ms | 2.70 ms | 154.2 MiB |
| Previous split (Rust s/fat) | 375 ms | 2.65 ms | 65.0 MiB |
| z/fat, DCE, split | 258 ms | 2.63 ms | 51.0 MiB |
| z/fat, DCE, split + wasm2php inlining | 239 ms | 2.59 ms | 54.3 MiB |
| z/fat, DCE, split + word memory | 224 ms | 4.21 ms | 62.0 MiB |
| **z/thin, DCE, split** | **183 ms** | **2.41 ms** | **51.0 MiB** |

Final bounded build measured 51–53.1 MiB allocated peak across the four PHP versions at a hard 64 MiB limit; 49.5–49.6 MiB live peak, 2.45–3.03 ms median warm parse, first parse 200–413 ms in the final matrix. Performance timing is a local screening comparison, not a production latency guarantee. 128 KiB/256 KiB/512 KiB chunk sizes also passed, but consumed more peak allocated memory than 64 KiB in screening. The largest single function is retained whole (about 71 KB). The previous s/fat split still failed the 64 MiB limit; the selected configuration did not.

OPcache optional: PHP 8.5.2 final build with a persistent CLI file cache passed all 529 fixtures, both cold and warm. Warm-cache first parse about 101 ms and peak allocation 45 MiB, compared with 322 ms and 52.2 MiB without cache in the final matrix; warming an empty cache was slower (~912 ms). Not a test of FPM/shared OPcache or WordPress; no OPcache requirement.

## Resource limits
- Valid UTF-8 input, maximum 512 KiB source. WASM linear memory is capped at **4 MiB** (64 pages). The patch makes the PHP runtime actually honor the linker-declared memory maximum; existing memory bounds checks remain enabled. Input and output pointers are checked; the thin wrapper resets all WASM state before each call and releases linear memory and table after success or trap.
- The original 8 MiB cap could still exhaust PHP's 64 MiB limit because of PHP string-copy overhead during growth. At the selected 4 MiB cap a deliberate 400,000-byte input containing 50,000 repeated elements triggered a controlled WASM trap, then another parse succeeded in the very same PHP process. This stress test used ~55.6 MiB allocated peak. Large/complex input may therefore be rejected **before** the 512 KiB source ceiling. This is an intentional resource budget, not an assertion that every possible input fits.
- 1,250 repeated parses in a single PHP 8.4 process after warm-up, including malformed, Unicode and 100 KB inputs; output hashes matched every time. PHP allocated memory stayed exactly 48,234,496 bytes (~46 MiB); small live-memory variation came from measurement checkpoints. No observed accumulating leak/corruption.
- No proof of universal correctness or safety for adversarial sources; no 32-bit, web SAPI or WordPress testing. The transpiler uses synchronous global WASM state, so the wrapper should not be used reentrantly; no integrated package or publishing work. Before wider publication audit dependency notices and upstream hardcoded HarfBuzz comment.

## Reproduce
Build requires Git, Rustup, PHP 8.3+, Node/npm, Python 3 and a shell; these are **build/test only**. Runtime uses standard 64-bit PHP 8.2+ and the generated PHP files. No Node, WASM runtime, FFI, native libraries or Composer needed to parse.

```sh
bash build.sh
bash verify.sh
printf '<h1>Hello {name}!</h1>' | php -n -d memory_limit=64M parse.php
```

The build pins Astro compiler-rs ae89f86d9f97190b2796761ecf2b75aca599cea9, OXC fda989c19c36a48628b480759c49b62e2a59892c, wasm2php a47a3abdba42273c1bb577a1f03c98d2460c1e10, Rust 1.100.1, Binaryen 134.0.0 plus Cargo.lock. The verify script rebuilds the native reference and compares full ASTs/diagnostics against the included official release reference and all fixtures, runs bounds/pressure tests and the repeat test.
