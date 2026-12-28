<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11167 {
public static function f11167($l0, $l1, $l2) {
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
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l3 = ($__astroCompiler_G0 - 128) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l2 + 5; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l4 = ord($__astroCompiler_M[$t0]);
$t1 = $l2; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l5 + 28; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l6 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l5 + 24; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l7 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l5 + 20; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l5 = unpack('V', $__astroCompiler_M, $t4)[1];
C10545::f10545(($l3 + 52) & 0xFFFFFFFF, $l1, $l2, 1);
do {
$t5 = $l3 + 52; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ((unpack('V', $__astroCompiler_M, $t5)[1]) === 4294967294);
if ($t6) { break 1; }
$t7 = $l2 + 5; $t8 = $l4; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255);
$t9 = $l2; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l4 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l4 + 28; $t11 = $l6; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l4 + 24; $t13 = $l7; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l4 + 20; $t15 = $l5; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
do {
do {
do {
do {
$t16 = $l3 + 52; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = ((unpack('V', $__astroCompiler_M, $t16)[1]) === 4294967294);
if ($t17) { break 1; }
C7435::f7435(($l3 + 52) & 0xFFFFFFFF);
$t18 = $l2 + 5; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$l7 = ord($__astroCompiler_M[$t18]);
$t19 = $l2; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l5 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = $l5 + 28; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l8 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l5 + 24; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l9 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = $l5 + 20; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l10 = unpack('V', $__astroCompiler_M, $t22)[1];
C7685::f7685(($l3 + 88) & 0xFFFFFFFF, $l2, $l1);
$l5 = 4294967294;
$t23 = $l3 + 88; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l11 = (int)(((unpack('V', $__astroCompiler_M, $t23)[1]) === 4294967294));
$t24 = $l3 + 92; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l12 = unpack('V', $__astroCompiler_M, $t24)[1];
$l1 = $l11 & ((int)(($l12 === 0)));
$t25 = $l1;
if ($t25) { break 2; }
C7511::f7511(($l3 + 8) & 0xFFFFFFFF, $l2);
$t26 = $l3 + 12; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l4 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = $l3 + 8; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l6 = unpack('V', $__astroCompiler_M, $t27)[1];
do {
do {
$t28 = $l11;
if ($t28) { break 1; }
C7754::f7754(($l3 + 88) & 0xFFFFFFFF);
break 2;
} while (false);
$t29 = ($l12 === 0);
if ($t29) { break 1; }
C7703::f7703(($l3 + 92) & 0xFFFFFFFF);
} while (false);
$t30 = $l2 + 5; $t31 = $l7; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255);
$t32 = $l2; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l5 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = $l5 + 28; $t34 = $l8; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l5 + 24; $t36 = $l9; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l5 + 20; $t38 = $l10; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$l5 = 33;
break 3;
} while (false);
$t39 = $l3 + 56; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$t40 = $l0 + 4; $t41 = unpack('g', $__astroCompiler_M, $t39)[1]; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
__stb($__astroCompiler_M, $t40, pack('g', $t41));
$t42 = $l0; $t43 = 4294967294; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
C7435::f7435(($l3 + 52) & 0xFFFFFFFF);
break 3;
} while (false);
$t44 = $l3 + 96; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l4 = unpack('V', $__astroCompiler_M, $t44)[1];
$t45 = $l3 + 124; $t46 = $l4; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroCompiler_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroCompiler_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l4; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l13 = unpack('g', $__astroCompiler_M, $t47)[1];
C7563::f7563(($l3 + 124) & 0xFFFFFFFF);
} while (false);
$t48 = $l3 + 48; $t49 = $l4; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l3 + 44; $t51 = $l6; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l3 + 20; $t53 = $l13; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
__stb($__astroCompiler_M, $t52, pack('g', $t53));
$t54 = $l3 + 16; $t55 = $l5; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
do {
$t56 = ($l1 === 0);
if ($t56) { break 1; }
$t57 = $l0; $t58 = 4294967294; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l0 + 4; $t60 = $l13; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
__stb($__astroCompiler_M, $t59, pack('g', $t60));
C7435::f7435(($l3 + 16) & 0xFFFFFFFF);
break 2;
} while (false);
C7435::f7435(($l3 + 16) & 0xFFFFFFFF);
C9032::f9032($l0, $l2);
} while (false);
$__astroCompiler_G0 = ($l3 + 128) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
