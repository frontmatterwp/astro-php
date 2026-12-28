<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4961 {
public static function f4961($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
C4833::f4833($l1, unpack('V', $__astroCompiler_M, $t0)[1]);
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t1)[1], unpack('V', $__astroCompiler_M, $t2)[1]);
C4745::f4745($l1);
C4754::f4754($l1);
$l3 = ($l1 + 160) & 0xFFFFFFFF;
C5201::f5201($l3, 1141883, 3);
do {
$t3 = $l0 + 40; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) === 0);
if ($t4) { break 1; }
C5201::f5201($l3, 1141904, 6);
} while (false);
C4748::f4748($l1);
C4747::f4747($l3, 40);
C5054::f5054(($l0 + 8) & 0xFFFFFFFF, $l1, $l2);
C4748::f4748($l1);
C4754::f4754($l1);
C5201::f5201($l3, 1141910, 2);
C4748::f4748($l1);
C4759::f4759(($l0 + 16) & 0xFFFFFFFF, $l1, 1, 0);
C4747::f4747($l3, 41);
C4865::f4865($l1, ($l0 + 24) & 0xFFFFFFFF, 0, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
