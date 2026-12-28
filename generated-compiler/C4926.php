<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4926 {
public static function f4926($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l3 + 15; $t1 = $l2; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255);
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t2)[1], unpack('V', $__astroCompiler_M, $t3)[1]);
$l2 = ($l1 + 160) & 0xFFFFFFFF;
C5201::f5201($l2, 1141607, 6);
C4748::f4748($l1);
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l4 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l0; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l5 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = C2729::f2729(($l0 + 8) & 0xFFFFFFFF);
$l6 = $t6;
C4746::f4746($l1, $l5, $l4);
C4747::f4747($l2, 123);
do {
do {
$t7 = $l6;
if ($t7) { break 1; }
C4749::f4749($l1);
do {
$t8 = $l1 + 217; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = ord($__astroCompiler_M[$t8]);
if ($t9) { break 1; }
$t10 = $l1 + 392; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l1 + 392; $t12 = ((unpack('V', $__astroCompiler_M, $t10)[1]) + 1) & 0xFFFFFFFF; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
} while (false);
C4740::f4740($l0, ($l3 + 15) & 0xFFFFFFFF, $l1);
do {
$t13 = $l1 + 217; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$t14 = ord($__astroCompiler_M[$t13]);
if ($t14) { break 1; }
$t15 = $l1 + 392; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = $l1 + 392; $t17 = ((unpack('V', $__astroCompiler_M, $t15)[1]) + 4294967295) & 0xFFFFFFFF; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
} while (false);
C4745::f4745($l1);
break 2;
} while (false);
C4740::f4740($l0, ($l3 + 15) & 0xFFFFFFFF, $l1);
} while (false);
C4747::f4747($l2, 125);
$t18 = $l1 + 400; $t19 = 0; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
