<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5065 {
public static function f5065($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
C4748::f4748($l1);
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
C4833::f4833($l1, unpack('V', $__astroCompiler_M, $t0)[1]);
$l3 = ($l1 + 160) & 0xFFFFFFFF;
C5201::f5201($l3, 1142180, 5);
do {
$t1 = $l0 + 16; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t1])) === 255);
if ($t2) { break 1; }
C4748::f4748($l1);
C4747::f4747($l3, 40);
C5009::f5009(($l0 + 16) & 0xFFFFFFFF, $l1, $l2);
do {
$t3 = $l0 + 24; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = ((unpack('V', $__astroCompiler_M, $t3)[1]) === 0);
if ($t4) { break 1; }
C4756::f4756($l1);
C4748::f4748($l1);
$t5 = $l0 + 24; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C4757::f4757(((unpack('V', $__astroCompiler_M, $t5)[1]) + 8) & 0xFFFFFFFF, $l1, $l2);
} while (false);
C4747::f4747($l3, 41);
} while (false);
C4748::f4748($l1);
$t6 = $l0 + 32; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = (unpack('V', $__astroCompiler_M, $t6)[1]); if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
C4833::f4833($l1, unpack('V', $__astroCompiler_M, $t7)[1]);
do {
$t8 = $l1 + 217; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = ord($__astroCompiler_M[$t8]);
if ($t9) { break 1; }
$t10 = $l1 + 398; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = (((ord($__astroCompiler_M[$t10])) & 1) === 0);
if ($t11) { break 1; }
C4769::f4769($l1);
$t12 = $l1 + 398; $t13 = 0; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255);
} while (false);
$t14 = $l0 + 32; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
C4866::f4866($l1, unpack('V', $__astroCompiler_M, $t14)[1], $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
