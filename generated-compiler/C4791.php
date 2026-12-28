<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4791 {
public static function f4791($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = (unpack('V', $__astroCompiler_M, $t0)[1]); if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t1])) === 0);
if ($t2) { break 1; }
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, 1139860, 16);
} while (false);
C4754::f4754($l1);
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l3; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l3 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t4)[1], unpack('V', $__astroCompiler_M, $t5)[1]);
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, 1139876, 3);
C4748::f4748($l1);
C4759::f4759(($l3 + 8) & 0xFFFFFFFF, $l1, 20, 2);
do {
$t6 = $l3 + 16; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l4 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = ($l4 === 0);
if ($t7) { break 1; }
$t8 = $l0 + 8; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = (unpack('V', $__astroCompiler_M, $t8)[1]); if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
C4771::f4771($l4, $l1, ord($__astroCompiler_M[$t9]));
} while (false);
do {
do {
$t10 = $l1 + 217; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = ((ord($__astroCompiler_M[$t10])) === 0);
if ($t11) { break 1; }
$t12 = $l3 + 24; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = unpack('V', $__astroCompiler_M, $t12)[1];
if ($t13) { break 1; }
$t14 = $l0 + 12; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = (unpack('V', $__astroCompiler_M, $t14)[1]); if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$t16 = ((ord($__astroCompiler_M[$t15])) <= 18);
if ($t16) { break 2; }
} while (false);
$t17 = $l3 + 4; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l4 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = $l3; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l5 = unpack('V', $__astroCompiler_M, $t18)[1];
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ($l3 + 20) & 0xFFFFFFFF);
$t19 = $l2 + 8; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = $l2 + 12; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = $l0 + 8; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = (unpack('V', $__astroCompiler_M, $t21)[1]); if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
C4792::f4792($l1, $l5, $l4, unpack('V', $__astroCompiler_M, $t19)[1], unpack('V', $__astroCompiler_M, $t20)[1], ord($__astroCompiler_M[$t22]));
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
