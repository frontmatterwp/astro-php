<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4782 {
public static function f4782($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C4754::f4754($l1);
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l3; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l3 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t1)[1], unpack('V', $__astroCompiler_M, $t2)[1]);
$l4 = ($l1 + 160) & 0xFFFFFFFF;
C5201::f5201($l4, 1139849, 6);
do {
$t3 = $l3 + 28; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l5 = ord($__astroCompiler_M[$t3]);
$t4 = ($l5 === 2);
if ($t4) { break 1; }
C4747::f4747($l4, 46);
$l5 = $l5 & 1;
C5201::f5201($l4, ($l5) ? 1140809 : 1140803, ($l5) ? 5 : 6);
} while (false);
C4747::f4747($l4, 40);
do {
$t5 = $l0 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l5 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l5; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = ((ord($__astroCompiler_M[$t6])) !== 1);
if ($t7) { break 1; }
$t8 = $l1 + 217; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = (ord($__astroCompiler_M[$t8])) & 1;
if ($t9) { break 1; }
$t10 = $l1 + 392; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l1 + 392; $t12 = ((unpack('V', $__astroCompiler_M, $t10)[1]) + 1) & 0xFFFFFFFF; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
} while (false);
$l6 = ($l3 + 8) & 0xFFFFFFFF;
C6306::f6306(($l2 + 8) & 0xFFFFFFFF, $l6);
do {
do {
$t13 = $l2 + 8; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = C4783::f4783($l1, unpack('V', $__astroCompiler_M, $t13)[1]);
$t15 = $t14;
if ($t15) { break 1; }
$t16 = $l5; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = ((ord($__astroCompiler_M[$t16])) !== 1);
if ($t17) { break 2; }
C4749::f4749($l1);
} while (false);
C4745::f4745($l1);
} while (false);
C4759::f4759($l6, $l1, 1, 0);
do {
$t18 = $l3 + 16; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$t19 = ((ord($__astroCompiler_M[$t18])) === 255);
if ($t19) { break 1; }
$l6 = ($l3 + 16) & 0xFFFFFFFF;
C4751::f4751($l1);
do {
do {
$t20 = $l5; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$t21 = ord($__astroCompiler_M[$t20]);
if ($t21) { break 1; }
C4748::f4748($l1);
break 2;
} while (false);
C4749::f4749($l1);
C4745::f4745($l1);
} while (false);
C4759::f4759($l6, $l1, 1, 0);
} while (false);
do {
$t22 = $l5; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$t23 = ((ord($__astroCompiler_M[$t22])) === 0);
if ($t23) { break 1; }
do {
do {
$t24 = $l0 + 8; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = (unpack('V', $__astroCompiler_M, $t24)[1]); if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$t26 = ((ord($__astroCompiler_M[$t25])) === 0);
if ($t26) { break 1; }
$t27 = $l3 + 4; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = C4783::f4783($l1, ((unpack('V', $__astroCompiler_M, $t27)[1]) + 4294967295) & 0xFFFFFFFF);
$t29 = $t28;
if ($t29) { break 2; }
} while (false);
C4749::f4749($l1);
} while (false);
$t30 = $l1 + 217; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$t31 = ord($__astroCompiler_M[$t30]);
if ($t31) { break 1; }
$t32 = $l1 + 392; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = $l1 + 392; $t34 = ((unpack('V', $__astroCompiler_M, $t32)[1]) + 4294967295) & 0xFFFFFFFF; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
} while (false);
C4747::f4747($l4, 41);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
