<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11466 {
public static function f11466($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = 4294967295;
do {
do {
do {
do {
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 16; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('V', $__astroCompiler_M, $t1)[1];
$l6 = (int)(($l5 > 16));
$l7 = ($l6) ? $l4 : $l5;
$t2 = ($l2 < $l7);
if ($t2) { break 1; }
$l8 = ($l6) ? $l5 : 16;
$t3 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('V', $__astroCompiler_M, $t3)[1];
do {
$t4 = ($l2 < 17);
if ($t4) { break 1; }
$t5 = ($l5 === $l2);
if ($t5) { break 2; }
$t6 = (__s32($l2) >= __s32(0));
if ($t6) { break 3; }
break 4;
} while (false);
$t7 = ($l5 <= 16);
if ($t7) { break 1; }
do {
$t8 = ($l4 === 0);
if ($t8) { break 1; }
__copy($__astroCompiler_M, $l1, $l6, $l4);
} while (false);
$t9 = $l1 + 16; $t10 = $l4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
C11419::f11419($l6, $l8);
} while (false);
break 3;
} while (false);
do {
do {
do {
do {
do {
$t11 = ($l5 < 17);
if ($t11) { break 1; }
$t12 = (__s32($l8) >= __s32(0));
if ($t12) { break 2; }
$l2 = $l8;
break 6;
} while (false);
C73::f73();
$t13 = C69::f69($l2, 1);
$l6 = $t13;
$t14 = $l6;
if ($t14) { break 2; }
break 4;
} while (false);
$t15 = C71::f71($l6, $l8, 1, $l2);
$l6 = $t15;
$t16 = ($l6 === 0);
if ($t16) { break 3; }
break 2;
} while (false);
$t17 = ($l5 === 0);
if ($t17) { break 1; }
__copy($__astroCompiler_M, $l6, $l1, $l5);
} while (false);
$t18 = $l1 + 16; $t19 = $l2; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l1 + 4; $t21 = $l7; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l1; $t23 = $l6; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
break 3;
} while (false);
$l3 = 1;
break 2;
} while (false);
$l3 = 0;
} while (false);
$t24 = $l0 + 4; $t25 = $l2; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l0; $t27 = $l3; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
