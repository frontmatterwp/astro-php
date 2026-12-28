<?php
declare(strict_types=1);
namespace AstroPHP;

/** Compiler limits are separate from the stable parser API. */
final readonly class CompileLimits
{
    public function __construct(
        public int $inputBytes=262144,
        public int $heapBytes=16777216,
        public int $outputBytes=4194304,
        public int $callDepth=256,
        public int $steps=20000000,
        public int $milliseconds=5000,
    ) {
        if ($inputBytes<0 || $inputBytes>262144 ||
            $heapBytes<2097152 || $heapBytes>16777216 ||
            $outputBytes<1 || $outputBytes>4194304 ||
            $callDepth<1 || $callDepth>512 ||
            $steps<1 || $steps>50000000 ||
            $milliseconds<1 || $milliseconds>10000) throw new \InvalidArgumentException('Invalid AstroPHP compiler limits');
    }
}
