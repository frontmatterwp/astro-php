# Performance candidate (private)

The verified 0.1.0-rc1 baseline is preserved at `e887a46c1fe5b14abf4ff3c30339f9f66c046d9c` on main. This is a separate experiment branch, not a release. The official Astro/OXC Rust source, pinned versions, WASM memory ceiling, PHP limits, per-call/backedge checks, and checked WASM operations are unchanged.

## Measured retained configuration

PHP 8.4.16, no OPcache, 64 MiB, five paired processes per case, each with 12 warm parses; median of process medians. The small source is 21 bytes; large source is a node-heavy 4,374-byte component. Identical output SHA-256 for each variant. Raw data: `audit/evidence/performance/local-paired.txt`.

| Case | rc1 | performance candidate |
|---|---:|---:|
| Small cold | 272.28 ms | 59.82 ms |
| Small warm | 4.63 ms | 1.96 ms |
| Large cold | 503.18 ms | 150.49 ms |
| Large warm | 130.83 ms | 97.32 ms |
| Small peak PHP allocation | 52 MiB | 12 MiB |
| Large peak PHP allocation | 52 MiB | 16 MiB |

These are same-host paired measurements; host contention and input complexity affect latency. Peak PHP allocation is distinct from process RSS. Long-running workers accumulate code that has actually been used until request/process end, not just the peak for one component. The complete sequential fixture corpus peaked at approximately 54.3 MiB on the selected Rust configuration.

## Profile and experiments

Xdebug callgrind on rc1, plus deterministic entry counters: 3,029 functions compiled eagerly; the large input invoked 367 distinct functions (138,401 calls in the static PHP counter run). Function execution costs, bounds-checked unpack, 64-bit byte stores, memory.copy, and cooperative budget checks dominate warm execution. Compiling eagerly was the largest avoidable cold/memory cost.

Retained:
- Rust `opt-level=1` and fat LTO, codegen-units=1. Existing Binaryen DCE/vacuum passes remain pinned.
- Generic lazy emitter patch, separate from existing wasm2php correctness patch. Each WASM function is emitted as a static method in its own file. PHP's native class autoload compiles code only upon use; direct calls and checked indirect callable strings resolve to the same method. No eval, no new runtime dependency. Astro-specific guards and namespace remain in the integration layer.
- Initial code-loading preflight is smaller because the entire module is no longer compiled eagerly. A conservative per-file memory reservation and time/headroom checkpoint run before and after loading each file, including init. Failed init/class loads are retryable, and the original execution, recursion, heap, input and output limits remain in force.

Rejected:
- Rust opt-level 2, fat and thin LTO: faster node-heavy parse (46–59 ms screening), but three fixtures safely rejected at the 64 MiB cumulative workload; extra Binaryen locals passes rejected five. Rust z/fat and s/fat preserved parity but offered less warm-speed benefit. Rust opt-level 1 with thin LTO also passed; fat selected on screening speed.
- Binaryen -Oz/-Os/-O2/-O3 and additional local coalescing: no better combined cold, warm and corpus memory results. Kept original established passes.
- wasm2php's existing selective inlining (12/24/40 instruction caps): no reliable gain; left off. Existing word-array representation: slower for this workload and higher memory-management complexity; kept checked byte-string representation.
- 4/8/16-function groups and static call-graph grouping: higher per-component memory than one-file/one-function. The candidate trades more distributed files (1,943 functions) for substantially lower cold allocations.
- Unrolled 64-bit stores, small-copy fast path, and fused budget enter/check: no reliable improvement in repeated paired ablation (88.51 ms with both compared with 85.53 ms without runtime change, 88.03 ms without budget change); reverted. No weakened budget checks or speculative optimizations retained.

## Validation

The existing fixture, numeric, security, licensing, determinism and extended differential gates are retained. Added explicit lazy loading checks: guarded init and class loading failure/retry, no eager class load, repeated parse consistency, 832 overlap-copy checks, 24 64-bit store checks, and out-of-bounds traps. Cold standalone example loads 174/1,943 generated classes. Local development validation of the selected configuration: 529/529 across PHP 8.2–8.5, 1,250 repeated parses with stable allocation, and 10,000 exact WASM differential cases; native Rust matched 9,998 exactly with the same two already documented diagnostic-order-only differences. The final candidate is checked in hosted CI, including real concurrent WordPress/FPM at both 128 and 256 MiB. Optional OPcache and JIT measurements are isolated from the extension-free runtime tests. Do not change host PHP settings from the library.

Remaining limitations: large source files can still consume substantial cooperative work, cold paths may load new code, and PHP allocator failures cannot be universally caught. Use the parser in editing/build/save flows with AST caching, rather than routinely parsing during frontend rendering. No claim of formal resource safety or exhaustive coverage.

The branch is private; no publication, upstream PR, new release tag or package registry entry.

## Hosted validation of the retained runtime (aa79fbaa)

[Parser validation](https://github.com/0penWP/astro-php/actions/runs/51566307856): seven of seven jobs successful, including deterministic regeneration and the pinned license inventory, 3,006 numeric and five indirect-call assertions, all four PHP versions at 64 MiB, Composer smoke, security/static checks, and the 128/256 MiB WordPress/FPM workload. Mutation coverage remains a partial signal (153 killed, 88 escaped, 63% covered-code MSI). No PHP version or host runtime dependency was added.

[Paired performance/differential run](https://github.com/0penWP/astro-php/actions/runs/51566307876), PHP 8.4 on one runner, OPcache disabled:

| Case | rc1 | Candidate |
|---|---:|---:|
| Small cold | 251.32 ms | 55.78 ms |
| Small warm | 5.06 ms | 1.32 ms |
| Large cold | 410.57 ms | 167.70 ms |
| Large warm | 161.28 ms | 111.40 ms |
| Small peak allocation | 52 MiB | 12 MiB |
| Large peak allocation | 52 MiB | 16 MiB |

Exact compiled WASM differential matches 10,000/10,000; native Rust 9,998 exact plus the same two order-only differences. Raw run data in `audit/evidence/performance/`.

Real WordPress/FPM, four workers, OPcache off, 20 requests per case and five warm parses each: at both 128 and 256 MiB, all 40 WordPress requests and all 40 standalone requests succeeded. Within the 128 MiB WordPress runs the maximum allocation was 58.5 MiB, versus 92.5 MiB in the earlier rc1 run; rc1 previously rejected 19/40 requests at 128 MiB. Concurrent FPM timings from different runner invocations are not directly comparable. A same-runner FPM comparison is configured.

Optional OPcache: candidate large warm 100.83 ms (8 MiB PHP allocation plus ~14.5 MiB occupied OPcache memory), versus 111.40 ms without it. Tracing JIT warm 89.78 ms but cold 313.71 ms and greater shared/process memory; not a default recommendation. With file cache, large cold 116.19 ms and small cold 14.11 ms (medians of three runs including first population). All results retained identical output hashes.

The first coverage-guided hosted job's success label was misleading: an instrumented autoloader recursively tried to resolve PHP-Fuzzer's own coverage context before initialization, and the pipeline failed to propagate its exit code. Fixed dev-only harness by resolving the context first and enforcing pipefail, non-empty logs and no crash reports. Actual local 100-mutation smoke passed with coverage features increasing. The corrected local and hosted 1,501-mutation runs both succeeded without reported crashes; do not interpret the first green label as evidence.


## Final same-runner WordPress comparison

Runtime and tests verified at commit `5df428ba80f106c94dc414b8a30589883277be70`: [all seven parser-validation jobs](https://github.com/0penWP/astro-php/actions/runs/51567119815) and [all three performance and fuzz jobs](https://github.com/0penWP/astro-php/actions/runs/51567119905) passed. The corrected hosted coverage-guided run completed its 1,501 mutations without detected crashes, reaching 155,740 coverage features. The 10,000 WASM/native differential workloads also passed (same two native order-only differences). Code-generation checks reproduced the pinned WASM and PHP byte-for-byte. The original 0.1.0-rc1 commit remains unchanged on main.

Same runner and four concurrent FPM workers, WordPress 7.2, OPcache off, 20 requests per case and five warm parses per successful request. Compare latency at 256 MiB because every request in both variants succeeds there:

| WordPress case | rc1 | Candidate |
|---|---:|---:|
| Small cold | 560.69 ms | 127.33 ms |
| Small warm | 11.64 ms | 4.68 ms |
| Large cold | 904.80 ms | 389.08 ms |
| Large warm | 359.64 ms | 234.29 ms |
| 128 MiB: successful requests | 20/40 | 40/40 |
| 128 MiB: peak PHP allocation | 92.5 MiB | 58.5 MiB |

At 128 MiB candidate large median warm time was 233.04 ms and cold 418.79 ms. Baseline only succeeded on 8/20 large requests in that pool; its latency distribution is selection-biased. All raw paired FPM measurements are in `audit/evidence/performance/paired-*.json`.

Upstream lazy emission proof passed on a separate three-function WASM module with the unmodified pinned upstream generator; a valid indirect call returns 42 while the unused class remains unloaded. The generic patch is separately reviewable in `patches/wasm2php-lazy.patch`. Attempted to submit it as an upstream issue without a fork or downstream identification; GitHub's connection returned HTTP 403 (Resource not accessible by integration), and the alternate browser requires GitHub sign-in. No upstream submission or public AstroPHP release occurred.

The performance candidate is ready for private review. The documentation/evidence addendum does not modify the tested runtime.
