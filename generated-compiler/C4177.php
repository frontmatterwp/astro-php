<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4177 {
public static function f4177($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l4 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('V', $__astroCompiler_M, $t0)[1];
C4183::f4183(($l4 + 16) & 0xFFFFFFFF, $l1);
$t1 = $l4 + 20; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l6 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l4 + 16; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l7 = ord($__astroCompiler_M[$t2]);
do {
do {
$t3 = $l1 + 552; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) === 1);
if ($t4) { break 1; }
$l8 = 0;
$l9 = 0;
break 2;
} while (false);
$t5 = $l1 + 288; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$l14 = unpack('P', $__astroCompiler_M, $t5)[1];
$l9 = ((__shru64($l14, 32)) & 0xFFFFFFFF);
$t6 = $l1 + 296; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
$l15 = unpack('P', $__astroCompiler_M, $t6)[1];
$l10 = ($l15 & 0xFFFFFFFF);
$l11 = ($l14 & 0xFFFFFFFF);
$l8 = 0;
do {
do {
$t7 = $l7 & 255;
if ($t7) { break 1; }
$t8 = (($l15 & 256) !== 0);
if ($t8) { break 1; }
$l16 = __shru64($l14, 32);
do {
$l10 = ($l15 & 0xFFFFFFFF);
$t9 = (($l10 & 255) === 96);
if ($t9) { break 1; }
$l9 = ($l16 & 0xFFFFFFFF);
break 3;
} while (false);
$l12 = ($l16 & 0xFFFFFFFF);
C3604::f3604($l1);
$t10 = $l1 + 288; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$l15 = unpack('P', $__astroCompiler_M, $t10)[1];
$l9 = ((__shru64($l15, 32)) & 0xFFFFFFFF);
$l13 = ($l14 & 0xFFFFFFFF);
$t11 = $l1 + 296; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l10 = unpack('V', $__astroCompiler_M, $t11)[1];
$l11 = ($l15 & 0xFFFFFFFF);
$l8 = 1;
break 2;
} while (false);
} while (false);
do {
$t12 = (($l10 & 255) !== 126);
if ($t12) { break 1; }
$t13 = C4184::f4184($l11, $l9);
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t13);
C3604::f3604($l1);
} while (false);
$t14 = C4185::f4185($l1);
$l9 = $t14;
} while (false);
do {
do {
$t15 = C3601::f3601($l1, 103);
$t16 = $t15;
if ($t16) { break 1; }
$l10 = 255;
break 2;
} while (false);
C3583::f3583(($l4 + 8) & 0xFFFFFFFF, $l1);
$t17 = $l4 + 12; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l11 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = $l4 + 8; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$l10 = ord($__astroCompiler_M[$t18]);
} while (false);
$t19 = $l4 + 61; $t20 = $l8; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255);
$t21 = $l4 + 60; $t22 = $l3; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255);
$t23 = $l4 + 56; $t24 = 4294967295; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l4 + 52; $t26 = $l11; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l4 + 48; $t28 = $l10; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255);
$t29 = $l4 + 44; $t30 = $l9; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l4 + 40; $t32 = $l6; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l4 + 36; $t34 = $l7; if ($t33 < 0 || $t33 + 1 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255);
$t35 = $l4 + 28; $t36 = $l5; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l1 + 548; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = $l4 + 32; $t39 = unpack('V', $__astroCompiler_M, $t37)[1]; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
do {
$t40 = $l1 + 553; if ($t40 < 0 || $t40 + 1 > $__astroCompiler_N) __oob($t40);
$t41 = (((ord($__astroCompiler_M[$t40])) & 64) === 0);
if ($t41) { break 1; }
$t42 = (($l10 & 255) === 255);
if ($t42) { break 1; }
$t43 = C6175::f6175($l3);
$l10 = $t43;
do {
$t44 = $l9;
if ($t44) { break 1; }
$t45 = $l10;
if ($t45) { break 2; }
} while (false);
C6306::f6306($l4, ($l4 + 48) & 0xFFFFFFFF);
$t46 = $l4; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$t47 = $l4 + 4; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$t48 = C4186::f4186(unpack('V', $__astroCompiler_M, $t46)[1], unpack('V', $__astroCompiler_M, $t47)[1]);
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t48);
} while (false);
do {
$t49 = ($l2 === 0);
if ($t49) { break 1; }
C4179::f4179($l1, ($l4 + 28) & 0xFFFFFFFF);
} while (false);
do {
$t50 = ($l8 === 0);
if ($t50) { break 1; }
do {
do {
$t51 = $l4 + 48; if ($t51 < 0 || $t51 + 1 > $__astroCompiler_N) __oob($t51);
$t52 = ((ord($__astroCompiler_M[$t51])) !== 255);
if ($t52) { break 1; }
$t53 = $l4 + 44; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$t54 = unpack('V', $__astroCompiler_M, $t53)[1];
if ($t54) { break 3; }
$t55 = C4187::f4187($l13, $l12);
$l8 = $t55;
break 2;
} while (false);
$t56 = C4188::f4188($l13, $l12);
$l8 = $t56;
} while (false);
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $l8);
} while (false);
__copy($__astroCompiler_M, $l0, ($l4 + 28) & 0xFFFFFFFF, 36);
$__astroCompiler_G0 = ($l4 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
