<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2530 {
public static function f2530($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0 + 32; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 0);
if ($t1) { break 1; }
C2480::f2480(($l0 + 24) & 0xFFFFFFFF, $l1);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
