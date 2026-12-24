<?php
declare(strict_types=1);
require_once __DIR__.'/src/Parser.php';

/** Compatibility entry point for the existing development test harness. */
function parse_astro(string $source): string {
    return (new \AstroPHP\Parser())->parse($source);
}
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    // CLI harness caps reading as well; the library API accepts strings.
    $source = stream_get_contents(STDIN, 524289);
    if ($source === false) throw new RuntimeException('Unable to read input');
    echo parse_astro($source);
}
