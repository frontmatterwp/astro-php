<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3735 {
public static function f3735($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l1 + 16; if ($t0 < 0 || $t0 + 2 > $__astroCompiler_N) __oob($t0);
$t1 = (((($l2 ^ 4294967295) & ((ord($__astroCompiler_M[$t0]) | (ord($__astroCompiler_M[$t0 + 1]) << 8)))) & 61439) === 0);
if ($t1) { break 1; }
C3736::f3736($l0, $l1, $l2, $l3);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
