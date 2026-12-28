<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4972 {
public static function f4972($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
do {
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 0);
if ($t1) { break 1; }
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, 1139802, 8);
} while (false);
$l3 = ($l1 + 160) & 0xFFFFFFFF;
C5201::f5201($l3, 1141706, 4);
C4754::f4754($l1);
C4770::f4770(($l0 + 8) & 0xFFFFFFFF, $l1, $l1);
do {
$t2 = $l0 + 36; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ($l4 === 0);
if ($t3) { break 1; }
C4755::f4755($l4, $l1, $l2);
} while (false);
C4748::f4748($l1);
C4747::f4747($l3, 61);
C4748::f4748($l1);
C4757::f4757(($l0 + 40) & 0xFFFFFFFF, $l1, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
