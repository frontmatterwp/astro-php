<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4929 {
public static function f4929($l0, $l1, $l2) {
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
$t4 = $l0 + 48; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = C6173::f6173(ord($__astroCompiler_M[$t4]));
$t6 = ($t5 === 0);
if ($t6) { break 1; }
C4754::f4754($l1);
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, 1141613, 8);
C4748::f4748($l1);
} while (false);
do {
$t7 = $l0 + 53; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$l4 = ord($__astroCompiler_M[$t7]);
$t8 = ($l4 === 255);
if ($t8) { break 1; }
C4754::f4754($l1);
C4885::f4885($l3, $l4);
$t9 = $l3; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = $l3 + 4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t9)[1], unpack('V', $__astroCompiler_M, $t10)[1]);
C4748::f4748($l1);
} while (false);
do {
$t11 = $l0 + 50; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = ((ord($__astroCompiler_M[$t11])) === 0);
if ($t12) { break 1; }
C4754::f4754($l1);
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, 1141607, 6);
C4748::f4748($l1);
} while (false);
do {
$t13 = $l0 + 51; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$t14 = ((ord($__astroCompiler_M[$t13])) === 0);
if ($t14) { break 1; }
C4754::f4754($l1);
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, 1141621, 8);
C4748::f4748($l1);
} while (false);
C4754::f4754($l1);
$l4 = ($l1 + 160) & 0xFFFFFFFF;
C5201::f5201($l4, 1141636, 8);
do {
do {
$t15 = $l0 + 49; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$t16 = ord($__astroCompiler_M[$t15]);
if ($t16) { break 1; }
C4769::f4769($l1);
break 2;
} while (false);
C4748::f4748($l1);
C4747::f4747($l4, 91);
} while (false);
C4917::f4917(($l0 + 24) & 0xFFFFFFFF, $l1, $l2);
do {
$t17 = $l0 + 49; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$t18 = ((ord($__astroCompiler_M[$t17])) === 0);
if ($t18) { break 1; }
C4747::f4747($l4, 93);
} while (false);
do {
$t19 = $l0 + 52; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$t20 = ((ord($__astroCompiler_M[$t19])) === 0);
if ($t20) { break 1; }
C4747::f4747($l4, 33);
} while (false);
do {
$t21 = $l0 + 32; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = ((unpack('V', $__astroCompiler_M, $t21)[1]) === 0);
if ($t22) { break 1; }
C4756::f4756($l1);
C4748::f4748($l1);
$t23 = $l0 + 32; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
C4757::f4757(((unpack('V', $__astroCompiler_M, $t23)[1]) + 8) & 0xFFFFFFFF, $l1, $l2);
} while (false);
do {
$t24 = $l0 + 36; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$t25 = ((ord($__astroCompiler_M[$t24])) === 255);
if ($t25) { break 1; }
C4748::f4748($l1);
C4867::f4867($l1);
C4748::f4748($l1);
C4759::f4759(($l0 + 36) & 0xFFFFFFFF, $l1, 1, 0);
} while (false);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
