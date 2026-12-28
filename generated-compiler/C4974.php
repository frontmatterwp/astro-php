<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4974 {
public static function f4974($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0 + 73; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 0);
if ($t1) { break 1; }
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, 1139802, 8);
} while (false);
do {
$t2 = $l0 + 72; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) === 0);
if ($t3) { break 1; }
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, 1141646, 6);
} while (false);
C4754::f4754($l1);
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, 1141719, 5);
C4770::f4770(($l0 + 8) & 0xFFFFFFFF, $l1, $l1);
C4754::f4754($l1);
C5029::f5029(($l0 + 36) & 0xFFFFFFFF, $l1, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
