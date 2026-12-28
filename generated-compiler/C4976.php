<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4976 {
public static function f4976($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0 + 68; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 0);
if ($t1) { break 1; }
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, 1139802, 8);
} while (false);
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, 1141700, 6);
C4748::f4748($l1);
C5027::f5027(($l0 + 16) & 0xFFFFFFFF, $l1, $l2);
$t2 = $l1 + 400; $t3 = 0; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
