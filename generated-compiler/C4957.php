<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4957 {
public static function f4957($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
C4833::f4833($l1, unpack('V', $__astroCompiler_M, $t0)[1]);
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t1)[1], unpack('V', $__astroCompiler_M, $t2)[1]);
C4745::f4745($l1);
C4754::f4754($l1);
$l3 = ($l1 + 160) & 0xFFFFFFFF;
C5201::f5201($l3, 1142097, 2);
do {
do {
do {
$t3 = $l0 + 8; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l4 = ord($__astroCompiler_M[$t3]);
$t4 = ($l4 === 0);
if ($t4) { break 1; }
$t5 = ($l4 === 5);
if ($t5) { break 2; }
$l4 = ($l0 + 8) & 0xFFFFFFFF;
C4749::f4749($l1);
do {
$t6 = $l1 + 217; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = ord($__astroCompiler_M[$t6]);
if ($t7) { break 1; }
$t8 = $l1 + 392; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l1 + 392; $t10 = ((unpack('V', $__astroCompiler_M, $t8)[1]) + 1) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
} while (false);
C4742::f4742($l4, $l1, $l2);
C4741::f4741($l1);
do {
$t11 = $l1 + 217; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = ord($__astroCompiler_M[$t11]);
if ($t12) { break 1; }
$t13 = $l1 + 392; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = $l1 + 392; $t15 = ((unpack('V', $__astroCompiler_M, $t13)[1]) + 4294967295) & 0xFFFFFFFF; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
C4745::f4745($l1);
break 3;
} while (false);
C4748::f4748($l1);
$t16 = $l0 + 12; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
C4866::f4866($l1, unpack('V', $__astroCompiler_M, $t16)[1], $l2);
C4748::f4748($l1);
break 2;
} while (false);
$t17 = $l0 + 12; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
C4958::f4958(unpack('V', $__astroCompiler_M, $t17)[1], $l1, $l1);
} while (false);
C5201::f5201($l3, 1142092, 5);
C4748::f4748($l1);
C4747::f4747($l3, 40);
C4845::f4845($l1, ($l0 + 16) & 0xFFFFFFFF);
C4747::f4747($l3, 41);
C4880::f4880($l1);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
