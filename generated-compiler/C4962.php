<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4962 {
public static function f4962($l0, $l1, $l2) {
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
C4748::f4748($l1);
C4747::f4747($l3, 40);
do {
$t3 = $l0 + 8; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) === 255);
if ($t4) { break 1; }
C5053::f5053(($l0 + 8) & 0xFFFFFFFF, $l1, 1);
} while (false);
C4799::f4799($l1);
do {
$t5 = $l0 + 16; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = ((ord($__astroCompiler_M[$t5])) === 255);
if ($t6) { break 1; }
C4748::f4748($l1);
C4845::f4845($l1, ($l0 + 16) & 0xFFFFFFFF);
} while (false);
C4799::f4799($l1);
do {
$t7 = $l0 + 24; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = ((ord($__astroCompiler_M[$t7])) === 255);
if ($t8) { break 1; }
C4748::f4748($l1);
C4845::f4845($l1, ($l0 + 24) & 0xFFFFFFFF);
} while (false);
C4747::f4747($l3, 41);
C4865::f4865($l1, ($l0 + 32) & 0xFFFFFFFF, 0, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
