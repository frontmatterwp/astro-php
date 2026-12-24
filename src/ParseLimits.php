<?php
declare(strict_types=1);
namespace AstroPHP;

final class ResourceLimitException extends \RuntimeException {}

/** Each limit may be lowered, but the build's hard ceilings cannot be raised at runtime. */
final readonly class ParseLimits
{
    public function __construct(
        public int $inputBytes = 524288,
        public int $heapBytes = 4194304,
        public int $outputBytes = 2097152,
        public int $callDepth = 256,
        public int $steps = 6000000,
        public int $milliseconds = 2000,
    ) {
        if ($inputBytes < 0 || $inputBytes > 524288 ||
            $heapBytes < 1179648 || $heapBytes > 4194304 ||
            $outputBytes < 1 || $outputBytes > 4194304 ||
            $callDepth < 1 || $callDepth > 512 ||
            $steps < 1 || $steps > 20000000 ||
            $milliseconds < 1 || $milliseconds > 5000) {
            throw new \InvalidArgumentException('Invalid AstroPHP resource limits');
        }
    }
}
