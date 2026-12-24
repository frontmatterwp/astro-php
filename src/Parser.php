<?php
declare(strict_types=1);
namespace AstroPHP;

require_once __DIR__.'/ParseLimits.php';
require_once __DIR__.'/Budget.php';

use AstroPHP\Internal\Budget;
use AstroPHP\Internal\Generated;

final class Parser
{
    /** Returns the official AST and diagnostics as JSON. */
    public function parse(string $source, ?ParseLimits $limits = null): string
    {
        $limits ??= new ParseLimits();
        $length = strlen($source);
        if ($length > $limits->inputBytes) throw new ResourceLimitException('AstroPHP input limit reached');
        if (preg_match('//u', $source) !== 1) throw new \InvalidArgumentException('Astro source must be valid UTF-8');

        $cold = !function_exists('AstroPHP\\Internal\\Generated\\__init');
        Budget::begin($limits, $cold);
        $completed = false;
        try {
            require_once dirname(__DIR__).'/generated/generated.php';
            Generated\__wasm_load_init();
            Budget::checkpoint();
            Generated\__init();
            $p = Generated\allocate_input($length);
            /** @var string $memory */
            $memory = &$GLOBALS['__astroPHP_M'];
            /** @var int $memorySize */
            $memorySize = &$GLOBALS['__astroPHP_N'];
            if ($p < 0 || $length > $memorySize || $p > $memorySize - $length) {
                throw new \RuntimeException('Invalid parser input allocation');
            }
            Generated\__mem_write($p, $source);
            $out = Generated\parse_input($p, $length);
            if ($out < 0 || $out >= $memorySize) throw new \RuntimeException('Invalid parser output pointer');
            $end = strpos($memory, "\0", $out);
            if ($end === false || $end >= $memorySize) throw new \RuntimeException('Invalid parser output terminator');
            Budget::checkOutput($end - $out);
            $result = Generated\__mem_read($out, $end - $out);
            $completed = true;
            return $result;
        } finally {
            $GLOBALS['__astroPHP_M']='';
            $GLOBALS['__astroPHP_N']=0;
            $GLOBALS['__astroPHP_T']=[];
            $GLOBALS['__astroPHP_TS']=[];
            $GLOBALS['__astroPHP_G0']=0;
            Budget::end();
            if (!$completed) gc_mem_caches();
        }
    }
}
