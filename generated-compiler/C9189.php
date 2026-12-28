<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9189 {
public static function f9189($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 432) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l1 + 5; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l4 = ord($__astroCompiler_M[$t0]);
$t1 = $l1 + 5; $t2 = 255; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
$t3 = C9754::f9754($l4);
$l4 = $t3;
$t4 = $l3 + 9; $t5 = 255; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
$t6 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l1 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l3 + 4; $t8 = $l1; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$l5 = $l4 & 255;
$t9 = $l3 + 8; $t10 = 2113664 >> ((($l5 << (3 & 31)) & 0xFFFFFFFF) & 31); if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
$t11 = $l1 + 28; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l4 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l1 + 24; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l6 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l1 + 20; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l7 = unpack('V', $__astroCompiler_M, $t13)[1];
C9177::f9177(($l3 + 304) & 0xFFFFFFFF, ($l3 + 4) & 0xFFFFFFFF, 1, $l2);
do {
$t14 = $l3 + 304; if ($t14 < 0 || $t14 + 2 > $__astroCompiler_N) __oob($t14);
$t15 = (((ord($__astroCompiler_M[$t14]) | (ord($__astroCompiler_M[$t14 + 1]) << 8))) !== 65535);
if ($t15) { break 1; }
$t16 = $l3 + 4; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l8 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l8 + 28; $t18 = $l4; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l8 + 24; $t20 = $l6; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l8 + 20; $t22 = $l7; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l3 + 9; $t24 = 255; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255);
} while (false);
__copy($__astroCompiler_M, ($l3 + 176) & 0xFFFFFFFF, ($l3 + 304) & 0xFFFFFFFF, 128);
do {
do {
do {
do {
$t25 = $l3 + 176; if ($t25 < 0 || $t25 + 2 > $__astroCompiler_N) __oob($t25);
$l4 = (ord($__astroCompiler_M[$t25]) | (ord($__astroCompiler_M[$t25 + 1]) << 8));
$t26 = ($l4 === 65535);
if ($t26) { break 1; }
__copy($__astroCompiler_M, ($l3 + 50) & 0xFFFFFFFF, (($l3 + 176) & 0xFFFFFFFF) | 2, 38);
__copy($__astroCompiler_M, ($l3 + 88) & 0xFFFFFFFF, ($l3 + 216) & 0xFFFFFFFF, 88);
break 2;
} while (false);
C9465::f9465(($l3 + 176) & 0xFFFFFFFF);
C9790::f9790(($l3 + 304) & 0xFFFFFFFF, ($l3 + 4) & 0xFFFFFFFF, $l2);
$t27 = $l3 + 304; if ($t27 < 0 || $t27 + 2 > $__astroCompiler_N) __oob($t27);
$l4 = (ord($__astroCompiler_M[$t27]) | (ord($__astroCompiler_M[$t27 + 1]) << 8));
$t28 = ($l4 === 65535);
if ($t28) { break 2; }
__copy($__astroCompiler_M, ($l3 + 176) & 0xFFFFFFFF, (($l3 + 304) & 0xFFFFFFFF) | 2, 38);
__copy($__astroCompiler_M, ($l3 + 88) & 0xFFFFFFFF, ($l3 + 344) & 0xFFFFFFFF, 88);
__copy($__astroCompiler_M, ($l3 + 50) & 0xFFFFFFFF, ($l3 + 176) & 0xFFFFFFFF, 38);
} while (false);
__copy($__astroCompiler_M, ($l3 + 12) & 0xFFFFFFFF, ($l3 + 50) & 0xFFFFFFFF, 38);
__copy($__astroCompiler_M, (($l3 + 304) & 0xFFFFFFFF) | 2, ($l3 + 12) & 0xFFFFFFFF, 38);
$t29 = $l3 + 304; $t30 = $l4; if ($t29 < 0 || $t29 + 2 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255);
__copy($__astroCompiler_M, ($l3 + 344) & 0xFFFFFFFF, ($l3 + 88) & 0xFFFFFFFF, 88);
C9721::f9721(($l3 + 176) & 0xFFFFFFFF, ($l3 + 4) & 0xFFFFFFFF);
do {
$t31 = $l3 + 176; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l2 = unpack('V', $__astroCompiler_M, $t31)[1];
$t32 = ($l2 === 4294967295);
if ($t32) { break 1; }
$t33 = $l3 + 196; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$t34 = $l0 + 28; $t35 = unpack('V', $__astroCompiler_M, $t33)[1]; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l3 + 188; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
$t37 = $l0 + 20; $t38 = unpack('P', $__astroCompiler_M, $t36)[1]; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
__st64($__astroCompiler_M, $t37, $t38);
$t39 = $l3 + 180; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
$t40 = $l0 + 12; $t41 = unpack('P', $__astroCompiler_M, $t39)[1]; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
__st64($__astroCompiler_M, $t40, $t41);
$t42 = $l3 + 200; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
$t43 = $l0 + 32; $t44 = unpack('P', $__astroCompiler_M, $t42)[1]; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
__st64($__astroCompiler_M, $t43, $t44);
$t45 = $l0 + 8; $t46 = $l2; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroCompiler_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroCompiler_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l0 + 4; $t48 = 4294967295; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l0; $t50 = 65535; if ($t49 < 0 || $t49 + 2 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255);
C9190::f9190(($l3 + 304) & 0xFFFFFFFF);
break 3;
} while (false);
__copy($__astroCompiler_M, $l0, ($l3 + 304) & 0xFFFFFFFF, 128);
break 2;
} while (false);
$l2 = ((($l3 + 176) & 0xFFFFFFFF) + 2) & 0xFFFFFFFF;
__copy($__astroCompiler_M, $l2, ((($l3 + 304) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, 36);
$l4 = ((($l3 + 50) & 0xFFFFFFFF) + 2) & 0xFFFFFFFF;
__copy($__astroCompiler_M, $l4, $l2, 36);
$l2 = ((($l3 + 12) & 0xFFFFFFFF) + 2) & 0xFFFFFFFF;
__copy($__astroCompiler_M, $l2, $l4, 36);
__copy($__astroCompiler_M, ($l0 + 4) & 0xFFFFFFFF, $l2, 36);
$t51 = $l0; $t52 = 65535; if ($t51 < 0 || $t51 + 2 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255);
} while (false);
do {
$t53 = $l3 + 9; if ($t53 < 0 || $t53 + 1 > $__astroCompiler_N) __oob($t53);
$l0 = ord($__astroCompiler_M[$t53]);
$t54 = ($l0 === 255);
if ($t54) { break 1; }
$t55 = $l3 + 4; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
C11463::f11463($l0, unpack('V', $__astroCompiler_M, $t55)[1]);
} while (false);
C11463::f11463($l5, $l1);
$__astroCompiler_G0 = ($l3 + 432) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
