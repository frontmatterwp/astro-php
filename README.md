# AstroPHP

A standalone, PHP-only parser for Astro syntax generated automatically from the official Astro Rust parser. Private release candidate **0.1.0-rc2**; not published on Packagist. No Node.js, WASM runtime, subprocess, FFI, Composer dependency or optional PHP extension is required to parse.

## Requirements

64-bit PHP 8.2–8.5. OPcache is optional. Composer is only needed to install/autoload the package. The parser is intended for authoring/build/save flows, not per-page request rendering; cache ASTs if repeatedly used. This package parses syntax and emits diagnostics. It does not evaluate frontmatter/expressions, execute scripts, compile TypeScript or render Astro components.

## Private installation

In an application that has access to the private GitHub repository, add it as a Composer VCS repository:

```sh
composer config repositories.astro-php vcs https://github.com/0penWP/astro-php
composer require openwp/astro-php:dev-main
```

For the private rc2 ZIP, extract it and use a Composer path repository. Set the repository's `options.versions` to `{"openwp/astro-php":"0.1.0-rc2"}` and require `openwp/astro-php:0.1.0-rc2`. No public package registry entry or version tag has been published.

## API

Once installed from the private Composer/VCS package, use:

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

See `AUDIT.md`, `LICENSING.md`, `LICENSE`, `THIRD_PARTY_NOTICES.txt` and `licenses/`. The private source repository keeps the pinned upstream sources, deterministic build, patches, fixtures and release gates. The original Astro parser is not manually ported.

- [Private source repository](https://github.com/0penWP/astro-php)
- [License inventory](LICENSING.md)

## WordPress/FPM note

AstroPHP is intentionally not a WordPress plugin and should not parse on routine frontend page loads. In a four-worker FPM test with WordPress 7.2, a 128 MiB host allowed 21/40 requests and recoverably rejected 19/40 due to insufficient PHP allocator headroom. At 256 MiB all 40/40 WordPress requests succeeded without changing the parser's own resource policy. Cached allocator pages in persistent workers explain why a new request can have less headroom than an isolated CLI benchmark. Applications should catch resource-limit exceptions and consider performing parse work during explicit edits/builds, with measured memory budgets.

## rc2 performance

See [PERFORMANCE.md](PERFORMANCE.md) for the verified rc2 runtime. The earlier WordPress/FPM results above describe rc1, not rc2. In the final same-runner FPM comparison the candidate passed 40/40 WordPress requests at 128 MiB (rc1 20/40), with a 58.5 MiB peak rather than 92.5 MiB. See the report for latency, optional OPcache and security evidence.
