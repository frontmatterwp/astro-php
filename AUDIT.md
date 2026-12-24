# AstroPHP production-readiness audit (24 Dec 2026)

**Status: hardened private candidate; not cleared for public release.** The earlier optimized baseline is preserved at [16b2551](https://github.com/0penWP/astro-php/commit/16b2551ed0fc78917fb2d3bf0802fa90a567d184). The current parser is still automatically generated from the official, unmodified Astro Rust parser. No public publication, Composer distribution package, rendering, or WordPress integration has been created.

## Actual findings and fixes

1. Deeply nested input (2,000 nested elements) caused a PHP out-of-memory fatal under 64 MiB in the baseline. A low-memory host could also fail during eager compilation of generated chunks. Added cooperative function-entry and loop-backedge execution/time checks, a function-call-depth guard, conservative host headroom preflight and growth/output checks. The same deep input and 400 KB repetitive document now reject recoverably, and a second parse succeeds in the same process. A 40 MiB host rejects before loading. The host memory or execution limit is never raised.
2. The baseline's generated global state collided with other wasm2php runtimes: an unrelated `$__hbM` sentinel was overwritten. The build now namespaces generated functions and gives all transpiler state a unique AstroPHP prefix. All parse state is reset/cleared; re-entry is rejected.
3. The existing `f64/f32.min/max` helpers incorrectly returned signed zero for equal nonzero values. Fixed zero-special-case semantics. CopySign now preserves the sign bit, including signed NaN, and the earlier spelling fix remains.
4. Indirect calls did not verify table bounds or expected function signature; an invalid index could cause an unchecked PHP call/error. Generated lookup now checks both before invocation, with targeted valid/type mismatch/null/out-of-bounds cases. All WASM bounds checks remain on; negative host addresses additionally checked.
5. The upstream generator emits a HarfBuzz-specific license banner for arbitrary inputs. Replaced this misleading banner in the deterministic splitter. No handwritten Astro parser code added.

Fixed budgets are enforced cooperatively; PHP does not provide a universal catchable fatal-memory/CPU exception. The wrapper rejects low headroom and checks periodically, but cannot promise all arbitrary host applications, concurrent allocations, native PHP engine behavior or adversarial workloads are safe. The 64 MiB target is verified for the specified fixtures and stress cases, not every possible input.

## Correctness and security evidence

- **529/529 exact AST and diagnostic matches each on PHP 8.2.30, 8.3.30, 8.4.16 and 8.5.2, 2,116/2,116**, under a hard 64 MiB PHP memory limit with OPcache off. Fresh relocated build reproduced WASM and every generated PHP file byte-for-byte.
- 10,000 deterministic mutations from official fixtures: PHP vs actual compiled WASM **10,000/10,000 exact**, no crashes/rejections. PHP vs native official Rust/reference binding: 9,998 exact, **2 diagnostic-order-only differences**, no substantive AST or diagnostic-content mismatches. The original WASM itself returns those two orders; the pinned native Rust executable confirms the released native order. Do not silently normalize the public parser's output. Both inputs are checked in as explicit regressions and the test compares exact WASM parity plus native diagnostic multisets. The original 529 retain full exact order.
- 1,501 PHP-Fuzzer executions (seeded from 529 fixtures, mutated corpus 677 files, 115,987 coverage features). No detected crash. Coverage report on that hardened build: 31,528/138,569 instrumented basic blocks (22.75%), generated 22.73%, handwritten source 60.27%. This is **basic-block coverage, not line coverage** and not exhaustive. Targeted indirect-call checks added after that run.
- Official WebAssembly specification revision `7296ef2a49f97948933a429d754ef3beb4a132ac`: 1,124 f32 and 1,124 f64 assertions for min/max/copysign; 374 i32 and 384 i64 numerical assertions (including divide-by-zero/overflow cases), **3,006/3,006**. Additional 5 targeted checked indirect-call assertions passed. This is a relevant numeric subset, not the entire WebAssembly specification suite.
- 1,250 repeated parses in one PHP 8.4 process: output hashes matched, allocated pages stayed at 52,428,800 bytes; live memory variation ~2.3 KB from measurement checkpoints. No observed accumulating parser leak. Resource-limit, invalid UTF-8, output limits, recursion, budget, OOB, isolation and recovery tests passed; file/network-like source treated solely as syntax in sentinel test. Module imports = 0; no eval/JS/native runtime required.
- Semgrep 1.149.0, PHP rule pack: 117 files, 23 rules, zero findings/errors. PHPStan 2.4.1 level 5 on handwritten API: zero errors. Complete generated-code PHPStan analysis was unsuccessful (one worker reached its 1 GiB analysis memory budget); don't interpret wrapper analysis as whole-program proof.
- PHPUnit 12.5.50: 5 tests, 17 assertions passing. Infection 0.35.16 installed and invoked, but could not produce mutation coverage on static PHP without Xdebug/PCOV/phpdbg; CI uses Xdebug. No mutation score invented.
- Composer Audit: zero dependency advisories/abandoned packages in pinned development lock; production runtime has no Composer dependencies. cargo-audit 0.23.0: 86 Rust dependencies, zero known advisories/warnings against DB commit `b935532369496f94343cd356147c9516516e0f42` (1,691 advisories). Optional cargo-fuzz/libFuzzer not run; direct WASM and coverage-guided PHP fuzzing were used.
- Fuzzing millions locally was impractical: instrumentation ~27 runs/sec, and current block coverage is modest. Scheduled CI target is 200,000 fixture-seeded mutations per week per reference (native and WASM), plus 50,000 coverage-guided runs; manual dispatch supports 1,000,000 mutations across four seeds. These are configured workloads, **not completed results**.

## Resource/performance measurements

The original 53 MiB/2.4 ms optimized baseline was before cooperative security checks. Current guarded benchmark, standalone CLI, 529 inputs, hard 64 MiB allocation limit:

| PHP | peak allocated MiB | warm median ms | p95 ms | p99 ms |
|---|---:|---:|---:|---:|
| 8.2.30 | 57.0 | 3.49 | 12.26 | 33.59 |
| 8.3.30 | 57.0 | 3.28 | 8.03 | 25.40 |
| 8.4.16 | 57.0 | 2.77 | 8.99 | 25.34 |
| 8.5.2 | 57.0 | 3.03 | 8.76 | 23.38 |

Process RSS (not PHP allocation) ~77–83 MiB. First cold parse ~189–445 ms; optional warm OPcache file cache on PHP 8.5 first parse ~26 ms, median ~2.38 ms, peak allocated 53 MiB. File-cache-only mode does not report shared OPcache memory usage; no FPM OPcache claim. Instrumenting the parser for safety has a measured cost and is retained.

Installed real WordPress 7.2 using pinned SQLite integration (`13cf432a976f8ef3e28e5058a3b8363a037b1fe4`), no external HTTP or mail. 12 isolated CLI requests per case with four concurrent workers, 128 MiB limit, five warm parses per request. Disabled OPcache for this test.

| WordPress case | cold median/p95 ms | warm median/p95/p99 ms | peak PHP allocation | RSS |
|---|---|---|---:|---:|
| 33 B heading | 317 / 434 | 5.39 / 5.97 / 6.16 | 92.5 MiB | 119.1 MiB |
| 4.4 KB node-heavy component | 445 / 475 | 174.92 / 206.25 / 270.84 | 92.5 MiB | 121.0 MiB |

These are local measurements with a fresh CLI WordPress bootstrap per request, not actual HTTP/FPM requests. Real FPM binary was installed and configuration tested, but creating its local Unix listening socket was denied by this cloud environment, including the approved escalation attempt. The FPM benchmark is configured for GitHub Actions, not yet observed. It matters that PHP allocation differs from RSS; do not use 57 MiB as the whole process cost.

Defaults/configurable ceilings: valid UTF-8, max input 512 KiB, WASM heap max 4 MiB (can select a lower per-parse cap), max output 2 MiB default, function call depth 256 default, six million cooperative steps default, wall budget 2 seconds default, with conservative host-headroom checks. Larger/more complex sources can be rejected before the byte ceiling. No host settings are raised.

## Remaining gates

- Observe green hosted CI, run hosted mutation testing and real concurrent PHP-FPM/WordPress benchmarks (local sandbox lacked the required socket/coverage extension).
- Extend fuzz coverage and run additional adversarial testing. 22.75% basic-block coverage is not sufficient to claim exhaustive security. Verify further memory instructions, runtime helper edge cases, platform differences and package-level embedding.
- Review the native-vs-WASM diagnostic-order limitation; parser output remains faithful to actual WASM, no change to upstream parser.
- Licensing inventory from locked Cargo metadata found 85 third-party packages with declared licenses (MIT/Apache-2.0 alternatives, Unicode-3.0, Boost, LLVM exception, etc.) plus our undeclared wrapper. Existing main upstream notices retained and incorrect banner corrected; complete per-dependency notice/attribution inventory and choose project license before publication. No assertion of legal clearance.
- No Composer distribution package or publication until the release gate is deliberately passed and owner approves. A namespaced internal parsing API exists for testing, not a release.

Rebuild: `bash build.sh`; test: `bash verify.sh`; all build tools/versions pinned. Detailed observed results are in `audit/evidence/`; workflow definitions configure private automation only. Runtime remains standard 64-bit PHP, no additional extensions, Composer, external processes, JavaScript or WASM runtime.
