<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10845 {
public static function f10845($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$l4 = 4294967295;
do {
do {
do {
do {
do {
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 128; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l6 = unpack('V', $__astroCompiler_M, $t1)[1];
$l7 = (int)(($l6 > 16));
$l8 = ($l7) ? $l5 : $l6;
$t2 = ($l2 < $l8);
if ($t2) { break 1; }
$l9 = ($l7) ? $l6 : 16;
$t3 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l10 = unpack('V', $__astroCompiler_M, $t3)[1];
do {
$t4 = ($l2 < 17);
if ($t4) { break 1; }
$t5 = ($l6 === $l2);
if ($t5) { break 2; }
C7373::f7373(($l3 + 4) & 0xFFFFFFFF, $l2);
$t6 = $l3 + 8; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l4 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l3 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l7 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l3 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = unpack('V', $__astroCompiler_M, $t8)[1];
if ($t9) { break 6; }
$t10 = ($l6 < 17);
if ($t10) { break 4; }
C7373::f7373(($l3 + 4) & 0xFFFFFFFF, $l9);
$t11 = $l3 + 8; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l6 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l3 + 12; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l5 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l3 + 4; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = ((unpack('V', $__astroCompiler_M, $t13)[1]) === 0);
if ($t14) { break 3; }
$l7 = $l5;
$l4 = $l6;
break 6;
} while (false);
$t15 = ($l6 <= 16);
if ($t15) { break 1; }
do {
$l6 = ($l5 << (3 & 31)) & 0xFFFFFFFF;
$t16 = ($l6 === 0);
if ($t16) { break 1; }
__copy($__astroCompiler_M, $l1, $l10, $l6);
} while (false);
$t17 = $l1 + 128; $t18 = $l5; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
C7372::f7372($l10, $l9);
} while (false);
break 4;
} while (false);
$t19 = C71::f71($l10, $l5, $l6, $l7);
$l5 = $t19;
$t20 = ($l5 === 0);
if ($t20) { break 3; }
break 2;
} while (false);
$t21 = C1534::f1534($l4, $l7);
$l5 = $t21;
$t22 = ($l5 === 0);
if ($t22) { break 2; }
$l6 = ($l6 << (3 & 31)) & 0xFFFFFFFF;
$t23 = ($l6 === 0);
if ($t23) { break 1; }
__copy($__astroCompiler_M, $l5, $l1, $l6);
} while (false);
$t24 = $l1 + 128; $t25 = $l2; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l1 + 4; $t27 = $l8; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l1; $t29 = $l5; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$l4 = 4294967295;
} while (false);
$t30 = $l0 + 4; $t31 = $l7; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l0; $t33 = $l4; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
