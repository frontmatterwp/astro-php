<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4233 {
public static function f4233($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
$t0 = $l1 + 42; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1) { break 1; }
C5968::f5968(($l2 + 8) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
$t2 = $l2 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ($l3 === 0);
if ($t3) { break 1; }
$t4 = $l2 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l2 + 28; $t6 = unpack('V', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l2 + 24; $t8 = $l3; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l2 + 20; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l3 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l2 + 16; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l4 = unpack('V', $__astroCompiler_M, $t10)[1];
do {
do {
$t11 = $l1 + 43; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = ord($__astroCompiler_M[$t11]);
if ($t12) { break 1; }
$t13 = C3936::f3936(($l2 + 24) & 0xFFFFFFFF, 1114404);
$t14 = ($t13 === 0);
if ($t14) { break 3; }
do {
$t15 = $l1 + 41; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$t16 = ((ord($__astroCompiler_M[$t15])) < 2);
if ($t16) { break 1; }
$t17 = C4234::f4234($l4, $l3);
C3573::f3573(($l0 + 320) & 0xFFFFFFFF, $t17);
} while (false);
do {
$t18 = $l1 + 32; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l5 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = $l5 + 66; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$t20 = ((ord($__astroCompiler_M[$t19])) !== 1);
if ($t20) { break 1; }
$t21 = C4235::f4235($l4, $l3);
C3573::f3573(($l0 + 320) & 0xFFFFFFFF, $t21);
$t22 = $l1 + 32; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l5 = unpack('V', $__astroCompiler_M, $t22)[1];
} while (false);
$t23 = $l5 + 65; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$t24 = ((ord($__astroCompiler_M[$t23])) !== 1);
if ($t24) { break 3; }
$t25 = C4236::f4236($l4, $l3);
$l3 = $t25;
break 2;
} while (false);
$t26 = C3936::f3936(($l2 + 24) & 0xFFFFFFFF, 1115492);
$t27 = ($t26 === 0);
if ($t27) { break 2; }
$t28 = $l0 + 553; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$t29 = (ord($__astroCompiler_M[$t28])) & 64;
if ($t29) { break 2; }
$t30 = C4237::f4237($l4, $l3);
$l3 = $t30;
} while (false);
C3573::f3573(($l0 + 320) & 0xFFFFFFFF, $l3);
} while (false);
do {
$t31 = $l0 + 553; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$t32 = (((ord($__astroCompiler_M[$t31])) & 64) === 0);
if ($t32) { break 1; }
$t33 = $l1 + 32; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$t34 = (unpack('V', $__astroCompiler_M, $t33)[1]) + 52; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l1 = unpack('V', $__astroCompiler_M, $t34)[1];
$t35 = ($l1 === 0);
if ($t35) { break 1; }
$t36 = $l1; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
C7109::f7109($l2, unpack('V', $__astroCompiler_M, $t36)[1]);
$t37 = $l2; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = $l2 + 4; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = C4238::f4238(unpack('V', $__astroCompiler_M, $t37)[1], unpack('V', $__astroCompiler_M, $t38)[1]);
C3573::f3573(($l0 + 320) & 0xFFFFFFFF, $t39);
} while (false);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
