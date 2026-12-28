<?php
declare(strict_types=1);
namespace AstroPHP\Internal;

use AstroPHP\CompileLimits;
use AstroPHP\ResourceLimitException;

/** Synchronous cooperative budget; no host configuration changes. */
final class CompilerBudget
{
    private static ?CompileLimits $limits = null;
    private static int $remaining = 0;
    private static int $depth = 0;
    private static int $deadline = 0;
    private static int $memoryLimit = -1;

    public static function begin(CompileLimits $limits, bool $cold): void
    {
        if (self::$limits !== null) throw new ResourceLimitException('Reentrant compilation is unsupported');
        self::$memoryLimit = ini_parse_quantity((string)ini_get('memory_limit'));
        self::headroom($cold ? 16 * 1048576 : 8 * 1048576);
        $timeBudget = $limits->milliseconds * 1000000;
        $hostSeconds = (int)ini_get('max_execution_time');
        if ($hostSeconds > 0 && isset($_SERVER['REQUEST_TIME_FLOAT'])) {
            // Conservative wall-clock estimate of time remaining before the host may terminate.
            $remaining = (int)(($hostSeconds - (microtime(true) - (float)$_SERVER['REQUEST_TIME_FLOAT'])) * 1000000000) - 100000000;
            if ($remaining <= 0) throw new ResourceLimitException('Insufficient host execution headroom');
            $timeBudget = min($timeBudget, $remaining);
        }
        self::$limits = $limits;
        self::$remaining = $limits->steps;
        self::$depth = 0;
        self::$deadline = hrtime(true) + $timeBudget;
    }

    public static function end(): void { self::$limits = null; self::$remaining = self::$depth = 0; }

    public static function enter(): void
    {
        self::tick();
        if (++self::$depth > self::limits()->callDepth) {
            --self::$depth;
            throw new ResourceLimitException('AstroPHP compiler recursion limit reached');
        }
    }

    public static function leave(): void { --self::$depth; }

    public static function tick(): void
    {
        if (--self::$remaining < 0) throw new ResourceLimitException('AstroPHP execution budget exhausted');
        if ((self::$remaining & 255) === 0) self::checkpoint();
    }

    public static function checkpoint(): void
    {
        if (hrtime(true) > self::$deadline) throw new ResourceLimitException('AstroPHP time limit reached');
        self::headroom(8 * 1048576);
    }

    public static function beforeCodeLoad(int $bytes): void
    {
        self::limits();
        if ($bytes < 0 || $bytes > 4194304)
            throw new ResourceLimitException('Generated compiler file exceeds code-load budget');
        self::checkpoint();
        // Reserve extra compiler working space, before compiling each file.
        self::headroom(8 * 1048576 + max(2097152, $bytes * 32));
    }

    public static function checkGrowth(int $bytes): void
    {
        if ($bytes < 0 || $bytes > self::limits()->heapBytes) {
            throw new ResourceLimitException('AstroPHP linear memory limit reached');
        }
        self::headroom(2 * $bytes + 1048576);
    }

    public static function checkOutput(int $bytes): void
    {
        if ($bytes < 0 || $bytes > self::limits()->outputBytes)
            throw new ResourceLimitException('AstroPHP output limit reached');
        self::headroom($bytes + 1048576);
    }

    private static function limits(): CompileLimits
    {
        if (self::$limits === null) throw new \LogicException('Inactive compiler budget');
        return self::$limits;
    }

    private static function headroom(int $required): void
    {
        if (self::$memoryLimit > 0 && memory_get_usage(true) > self::$memoryLimit - $required) {
            // Allocated pages can remain cached after a large rejected parse.
            gc_mem_caches();
            if (memory_get_usage(true) > self::$memoryLimit - $required)
                throw new ResourceLimitException('Insufficient host PHP memory headroom');
        }
    }
}
