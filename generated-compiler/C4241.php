<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4241 {
public static function f4241($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l8 = 0;
$l9 = 0;
$l8 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l8;
$t0 = $l8 + 24; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l8 + 8; $t3 = 1; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l8 + 16; $t5 = 0; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l6; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l8 + 12; $t8 = (unpack('V', $__astroCompiler_M, $t6)[1]) ? $l6 : 0; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
do {
do {
$t9 = C3923::f3923(($l8 + 12) & 0xFFFFFFFF, $l8, ($l8 + 16) & 0xFFFFFFFF);
$l9 = $t9;
$t10 = $l9;
if ($t10) { break 1; }
$t11 = $l8 + 16; $t12 = 0; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l8 + 24; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = ((unpack('V', $__astroCompiler_M, $t13)[1]) === 0);
if ($t14) { break 2; }
$t15 = C3924::f3924(($l8 + 24) & 0xFFFFFFFF);
$l9 = $t15;
$t16 = ($l9 === 0);
if ($t16) { break 2; }
} while (false);
$t17 = $l9; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = $l9 + 4; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = C4261::f4261(unpack('V', $__astroCompiler_M, $t17)[1], unpack('V', $__astroCompiler_M, $t18)[1]);
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t19);
} while (false);
$t20 = C4239::f4239($l6, 2);
$t21 = C4253::f4253($l1, $t20, 0, 0);
$l9 = $t21;
$t22 = $l1 + 544; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = $l1 + 548; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = unpack('V', $__astroCompiler_M, $t22)[1];
$t25 = unpack('V', $__astroCompiler_M, $t23)[1];
$t26 = C4239::f4239($l6, 10);
$t27 = C4239::f4239($l6, 12);
$t28 = C4254::f4254($l6);
$t29 = C3671::f3671($t24, $l2, $t25, $l3, $l7, $l4, $l5, $l9, 0, 0, $t26, $t27, 0, $t28);
$l6 = $t29;
C4262::f4262($l1, $l6);
$t30 = $l0 + 4; $t31 = $l6; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l0; $t33 = 1; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255);
$__astroCompiler_G0 = ($l8 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
