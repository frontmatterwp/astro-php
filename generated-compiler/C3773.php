<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3773 {
public static function f3773($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l2 + 8; $t3 = ($l3 + 1) & 0xFFFFFFFF; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l2 + 8; $t5 = ($l3 + 2) & 0xFFFFFFFF; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l3 + 1; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l4 = ord($__astroCompiler_M[$t6]);
$t7 = $l2 + 8; $t8 = ($l3 + 3) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
do {
$t9 = $l0 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = (unpack('V', $__astroCompiler_M, $t9)[1]) + 11; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = ((ord($__astroCompiler_M[$t10])) !== 1);
if ($t11) { break 1; }
$t12 = $l3 + 2; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = (((((ord($__astroCompiler_M[$t12])) << (8 & 31)) & 0xFFFFFFFF) | $l4) !== 48575);
if ($t13) { break 1; }
$t14 = $l0 + 8; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l4 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l4; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
C3774::f3774(($l1 + 8) & 0xFFFFFFFF, $l2, unpack('V', $__astroCompiler_M, $t15)[1]);
$t16 = $l1 + 8; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l5 = unpack('V', $__astroCompiler_M, $t16)[1];
do {
$t17 = $l0 + 12; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l3 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = $l3 + 8; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = $l3 + 4; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l6 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = $l1 + 12; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l0 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = ((((unpack('V', $__astroCompiler_M, $t18)[1]) - $l6) & 0xFFFFFFFF) >= $l0);
if ($t21) { break 1; }
C7213::f7213($l3, $l0);
$t22 = $l3 + 4; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l6 = unpack('V', $__astroCompiler_M, $t22)[1];
} while (false);
do {
$t23 = ($l0 === 0);
if ($t23) { break 1; }
__copy($__astroCompiler_M, $l6, $l5, $l0);
} while (false);
$t24 = $l3 + 4; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l0 = ((unpack('V', $__astroCompiler_M, $t24)[1]) + $l0) & 0xFFFFFFFF;
$t25 = $l3 + 4; $t26 = $l0; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
do {
$t27 = $l3 + 8; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = ((((unpack('V', $__astroCompiler_M, $t27)[1]) - $l0) & 0xFFFFFFFF) > 3);
if ($t28) { break 1; }
C7213::f7213($l3, 4);
$t29 = $l3 + 4; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l0 = unpack('V', $__astroCompiler_M, $t29)[1];
} while (false);
$t30 = $l0; $t31 = 1684432486; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l3 + 4; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = $l3 + 4; $t34 = ((unpack('V', $__astroCompiler_M, $t32)[1]) + 4) & 0xFFFFFFFF; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l2 + 8; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$t36 = $l4; $t37 = unpack('V', $__astroCompiler_M, $t35)[1]; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
