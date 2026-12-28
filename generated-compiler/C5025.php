<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5025 {
public static function f5025($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
C4808::f4808(($l0 + 8) & 0xFFFFFFFF, $l1, $l1);
do {
$t0 = $l0 + 44; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 0);
if ($t1) { break 1; }
C4747::f4747(($l1 + 160) & 0xFFFFFFFF, 63);
} while (false);
C4756::f4756($l1);
C4748::f4748($l1);
C5024::f5024(($l0 + 32) & 0xFFFFFFFF, $l1, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
