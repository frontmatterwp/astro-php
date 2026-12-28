<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2731 {
public static function f2731($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = C2393::f2393($l0, unpack('V', $__astroCompiler_M, $t0)[1], 1);
$t2 = (($t1 & 255) === 2);
if ($t2) { break 1; }
C7226::f7226(1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
