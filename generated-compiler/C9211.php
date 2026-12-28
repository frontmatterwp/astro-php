<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9211 {
public static function f9211($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l5 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$t0 = $l3; if ($t0 < 0 || $t0 + 2 > $__astroCompiler_N) __oob($t0);
$l6 = (ord($__astroCompiler_M[$t0]) | (ord($__astroCompiler_M[$t0 + 1]) << 8));
$t1 = $l5 + 14; $t2 = $l6 | 65; if ($t1 < 0 || $t1 + 2 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255);
C7419::f7419(($l5 + 28) & 0xFFFFFFFF, $l1, $l2, ($l5 + 14) & 0xFFFFFFFF, 1, 0);
$l2 = ($l5 + 32) & 0xFFFFFFFF;
do {
do {
$t3 = $l5 + 28; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l1 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l1 === 4294967294);
if ($t4) { break 1; }
$t5 = $l5 + 56; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$t6 = $l0 + 28; $t7 = unpack('P', $__astroCompiler_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$t8 = $l0; $t9 = $l1; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l2; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$t11 = $l0 + 4; $t12 = unpack('P', $__astroCompiler_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
$t13 = $l2 + 8; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$t14 = $l0 + 12; $t15 = unpack('P', $__astroCompiler_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
$t16 = $l2 + 16; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
$t17 = $l0 + 20; $t18 = unpack('P', $__astroCompiler_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
__st64($__astroCompiler_M, $t17, $t18);
break 2;
} while (false);
do {
$t19 = $l5 + 14; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$t20 = (((ord($__astroCompiler_M[$t19])) & 128) === 0);
if ($t20) { break 1; }
$t21 = $l3; $t22 = $l6 | 128; if ($t21 < 0 || $t21 + 2 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255);
} while (false);
C9201::f9201(($l5 + 16) & 0xFFFFFFFF, $l2);
C9202::f9202($l5, ($l5 + 16) & 0xFFFFFFFF);
$t23 = $l5; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
$l7 = unpack('P', $__astroCompiler_M, $t23)[1];
$t24 = $l0 + 16; $t25 = $l4; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255);
$t26 = $l0 + 8; $t27 = $l7; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
__st64($__astroCompiler_M, $t26, $t27);
$t28 = $l0 + 4; $t29 = 54; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255);
$t30 = $l0; $t31 = 4294967294; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l5 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
