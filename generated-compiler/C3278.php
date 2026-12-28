<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3278 {
public static function f3278($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
$t0 = $l1 + 41; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l4 = ord($__astroCompiler_M[$t0]);
$t1 = C6174::f6174($l4);
$t2 = $t1;
if ($t2) { break 1; }
do {
do {
do {
do {
do {
$t3 = $l1 + 32; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = C6199::f6199($l5);
$t5 = $t4;
if ($t5) { break 1; }
do {
$t6 = C2729::f2729(($l1 + 8) & 0xFFFFFFFF);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$t8 = $l5 + 44; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
C5931::f5931(($l3 + 48) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t8)[1]) + 8) & 0xFFFFFFFF);
$t9 = $l3 + 52; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l1 = __mul32((unpack('V', $__astroCompiler_M, $t9)[1]), 48);
$t10 = $l3 + 48; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l6 = unpack('V', $__astroCompiler_M, $t10)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t11 = ($l1 === 0);
if ($t11) { break 3; }
$l1 = ($l1 + 4294967248) & 0xFFFFFFFF;
$l7 = ($l6 + 8) & 0xFFFFFFFF;
$l6 = ($l6 + 48) & 0xFFFFFFFF;
$t12 = C2729::f2729($l7);
$t13 = $t12;
if ($t13) { continue 1; }
break;
}
} while (false);
$t14 = C6175::f6175($l4);
$t15 = $t14;
if ($t15) { break 2; }
$t16 = C5960::f5960($l4);
$t17 = ($t16 === 0);
if ($t17) { break 3; }
$t18 = $l5 + 44; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
C5931::f5931(($l3 + 40) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t18)[1]) + 8) & 0xFFFFFFFF);
$t19 = $l3 + 44; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = ((unpack('V', $__astroCompiler_M, $t19)[1]) === 0);
if ($t20) { break 3; }
$t21 = $l3 + 40; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l1 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = ($l1 === 0);
if ($t22) { break 3; }
C1425::f1425(($l3 + 32) & 0xFFFFFFFF, $l0, $l1, $l2);
$l8 = 0;
$l1 = 255;
$t23 = $l3 + 36; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l7 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = $l3 + 32; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$l4 = ord($__astroCompiler_M[$t24]);
break 4;
} while (false);
$l1 = 0;
break 4;
} while (false);
C2969::f2969(($l3 + 8) & 0xFFFFFFFF, $l0, $l5, $l2);
$l8 = 0;
$l1 = 255;
$t25 = $l3 + 12; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l7 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l3 + 8; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$l4 = ord($__astroCompiler_M[$t26]);
break 2;
} while (false);
C2962::f2962(($l3 + 24) & 0xFFFFFFFF, $l2);
$t27 = $l3 + 28; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l7 = unpack('V', $__astroCompiler_M, $t27)[1];
C2969::f2969(($l3 + 16) & 0xFFFFFFFF, $l0, $l5, $l2);
$l4 = 7;
$t28 = $l3 + 20; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l8 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = $l3 + 16; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$l1 = ord($__astroCompiler_M[$t29]);
} while (false);
$l6 = 255;
$t30 = $l5 + 44; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = C2970::f2970($l0, unpack('V', $__astroCompiler_M, $t30)[1], $l2);
$l5 = $t31;
$t32 = C2961::f2961(1096816, 11, $l4, $l7, $l2);
$l7 = $t32;
$t33 = C2961::f2961(1096827, 17, 10, $l5, $l2);
$l4 = $t33;
do {
do {
$t34 = (($l1 & 255) !== 255);
if ($t34) { break 1; }
break 2;
} while (false);
$l6 = 15;
$t35 = C2961::f2961(1096256, 17, $l1, $l8, $l2);
$l1 = $t35;
} while (false);
$t36 = $l3 + 76; $t37 = $l1; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l3 + 72; $t39 = $l6; if ($t38 < 0 || $t38 + 1 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255);
$t40 = $l3 + 68; $t41 = $l4; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l3 + 64; $t43 = 15; if ($t42 < 0 || $t42 + 1 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255);
$t44 = $l3 + 60; $t45 = $l7; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l3 + 56; $t47 = 15; if ($t46 < 0 || $t46 + 1 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255);
$l6 = ($l0 + 12) & 0xFFFFFFFF;
do {
do {
$t48 = $l0 + 12; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l1 = unpack('V', $__astroCompiler_M, $t48)[1];
$t49 = $l0 + 20; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$t50 = ($l1 === (unpack('V', $__astroCompiler_M, $t49)[1]));
if ($t50) { break 1; }
$t51 = $l3 + 72; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
$t52 = $l1 + 16; $t53 = unpack('P', $__astroCompiler_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
__st64($__astroCompiler_M, $t52, $t53);
$t54 = $l3 + 64; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
$t55 = $l1 + 8; $t56 = unpack('P', $__astroCompiler_M, $t54)[1]; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
__st64($__astroCompiler_M, $t55, $t56);
$t57 = $l3 + 56; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
$t58 = $l1; $t59 = unpack('P', $__astroCompiler_M, $t57)[1]; if ($t58 < 0 || $t58 + 8 > $__astroCompiler_N) __oob($t58);
__st64($__astroCompiler_M, $t58, $t59);
$t60 = $l6; $t61 = ($l1 + 24) & 0xFFFFFFFF; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
break 2;
} while (false);
C3024::f3024($l6, ($l3 + 56) & 0xFFFFFFFF);
} while (false);
$l1 = 1;
} while (false);
C2951::f2951($l0, $l1);
} while (false);
$__astroCompiler_G0 = ($l3 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
