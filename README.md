# AstroPHP

A standalone, PHP-only parser for Astro syntax generated automatically from the official Astro Rust parser. No Node.js, WASM runtime, subprocess, FFI, Composer dependency or optional PHP extension is required to parse.

## Requirements

64-bit PHP 8.2–8.5. OPcache is optional. Composer is only needed to install/autoload the package. The parser is intended for authoring/build/save flows, not per-page request rendering; cache ASTs if repeatedly used. This package parses syntax and emits diagnostics. It does not evaluate frontmatter/expressions, execute scripts, compile TypeScript or render Astro components.

## Installation

Install the release candidate with Composer:

```sh
composer require frontmatter/astrophp:0.1.0-rc2
```

The package contains generated PHP and its license notices. Installing it requires no Rust, Node.js or build tooling. The version is deliberately pinned here while the library is a release candidate.

## API

Once installed, use:

```php
require 'vendor/autoload.php';

$parser = new \AstroPHP\Parser();
$json = $parser->parse('<h1>Hello {name}</h1>');
$result = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
// $result['ast'], $result['diagnostics']
```

The generated parser is loaded lazily on first use. The API returns official AST and diagnostic JSON from the compiled Astro parser; malformed syntax may return diagnostics. Native and WASM diagnostic ordering can differ for some malformed inputs. No attempt is made to evaluate source or silently reorder diagnostics.

```php
$limits = new \AstroPHP\ParseLimits(
    inputBytes: 262144,
    heapBytes: 4194304,
    outputBytes: 1048576,
    callDepth: 128,
    steps: 3000000,
    milliseconds: 1000,
);
try {
    $json = $parser->parse($source, $limits);
} catch (\AstroPHP\ResourceLimitException $e) {
    // Request exceeded a parser budget or available host headroom.
} catch (\InvalidArgumentException $e) {
    // Invalid UTF-8 or invalid limit configuration.
}
```

Limits: input at most 512 KiB, WASM heap at most 4 MiB, default output 2 MiB, call depth 256, six million cooperative steps, default wall budget 2 seconds. Limits can be configured within their hard ceilings; complex input can be rejected even below the byte limit. Reentrant parsing is not supported. The parser never raises host memory or execution limits. PHP resource limits are not universally catchable, so no guarantee is made for every adversarial input or host configuration.

## Validation and licensing

See `AUDIT.md`, `LICENSING.md`, `LICENSE`, `THIRD_PARTY_NOTICES.txt` and `licenses/`. The source repository keeps the pinned upstream sources, deterministic build, patches, fixtures and release gates. The original Astro parser is not manually ported.

- [Source repository](https://github.com/frontmatterwp/astro-php)
- [License inventory](LICENSING.md)

## WordPress/FPM note

AstroPHP is intentionally not a WordPress plugin. In the verified 0.1.0-rc2 four-worker FPM workload, all 40 WordPress requests succeeded at 128 MiB with a 58.5 MiB peak PHP allocation. This is a measured workload, not a universal host-memory guarantee. Cache parsed results and catch resource-limit exceptions. See [PERFORMANCE.md](PERFORMANCE.md) for the benchmark, comparison with rc1 and remaining limitations.

## Official component compilation (compiler-runtime preview)

`AstroPHP\Compiler::transform($source, $filename)` wraps the exact pinned upstream
`astro_codegen::transform()` entrypoint and returns its JavaScript, CSS, scripts,
component metadata and diagnostics. It emits modules for `@astrojs/runtime/compiler-runtime`
and leaves the existing parser unchanged. This branch is a development preview.

Regenerate with `bash build-compiler.sh`; PHP-only output remains checked and lazy-loaded.
LightningCSS is included under MPL-2.0; corresponding pinned source and all compiler
dependency notices are listed in `THIRD_PARTY_COMPILER_NOTICES.txt`.
