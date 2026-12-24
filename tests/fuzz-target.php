<?php
declare(strict_types=1);
require_once __DIR__.'/../src/Parser.php';
// Resolve the coverage runtime before the instrumented parser autoloader is
// registered; otherwise coverage of the autoloader itself causes recursion.
if (!class_exists(\PhpFuzzer\FuzzingContext::class))
    throw new \RuntimeException('PHP-Fuzzer coverage runtime unavailable');
// Load the entry ahead of timed invocations; function classes remain lazy.
require_once __DIR__.'/../generated/generated.php';
$parser=new \AstroPHP\Parser();
/** @var \PhpFuzzer\Config $config */
$config->setMaxLen(4096);
$config->setTarget(static function(string $input) use ($parser): void {
    try {
        $json=$parser->parse($input, new \AstroPHP\ParseLimits(milliseconds:5000));
        json_decode($json, false, 512, JSON_THROW_ON_ERROR);
    } catch (\AstroPHP\ResourceLimitException|\InvalidArgumentException $e) {
        // Expected rejection.
    } catch (\RuntimeException $e) {
        if (!str_contains($e->getMessage(),'wasm trap')) throw new \Error('Unexpected runtime error',0,$e);
    }
});
