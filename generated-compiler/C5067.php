<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5067 {
public static function f5067($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t0)[1], unpack('V', $__astroCompiler_M, $t1)[1]);
C5931::f5931(($l3 + 8) & 0xFFFFFFFF, ($l0 + 8) & 0xFFFFFFFF);
$t2 = $l3 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l3 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C4768::f4768($l1, unpack('V', $__astroCompiler_M, $t2)[1], unpack('V', $__astroCompiler_M, $t3)[1], $l2);
do {
$t4 = $l0 + 45; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l4 = ord($__astroCompiler_M[$t4]);
$t5 = ($l4 === 255);
if ($t5) { break 1; }
C4754::f4754($l1);
C4885::f4885($l3, $l4);
$t6 = $l3; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l3 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t6)[1], unpack('V', $__astroCompiler_M, $t7)[1]);
C4748::f4748($l1);
} while (false);
do {
$t8 = $l0 + 47; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = ((ord($__astroCompiler_M[$t8])) === 0);
if ($t9) { break 1; }
C4754::f4754($l1);
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, 1141621, 8);
C4748::f4748($l1);
} while (false);
do {
$t10 = $l0 + 46; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = ((ord($__astroCompiler_M[$t10])) === 0);
if ($t11) { break 1; }
C4754::f4754($l1);
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, 1140868, 8);
C4748::f4748($l1);
} while (false);
C5009::f5009(($l0 + 24) & 0xFFFFFFFF, $l1, $l2);
do {
$t12 = $l0 + 44; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = ((ord($__astroCompiler_M[$t12])) === 0);
if ($t13) { break 1; }
C4747::f4747(($l1 + 160) & 0xFFFFFFFF, 63);
} while (false);
do {
$t14 = $l0 + 32; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = ((unpack('V', $__astroCompiler_M, $t14)[1]) === 0);
if ($t15) { break 1; }
C4756::f4756($l1);
C4748::f4748($l1);
$t16 = $l0 + 32; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
C4757::f4757(((unpack('V', $__astroCompiler_M, $t16)[1]) + 8) & 0xFFFFFFFF, $l1, $l2);
} while (false);
do {
$t17 = $l0 + 36; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = ((unpack('V', $__astroCompiler_M, $t17)[1]) === 0);
if ($t18) { break 1; }
C4748::f4748($l1);
C4867::f4867($l1);
C4748::f4748($l1);
$t19 = $l0 + 36; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
C4759::f4759(unpack('V', $__astroCompiler_M, $t19)[1], $l1, 1, $l2);
} while (false);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
