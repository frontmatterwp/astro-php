<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9166 {
public static function f9166($l0, $l1, $l2, $l3) {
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
$l4 = ($__astroCompiler_G0 - 432) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = $l1 + 5; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l5 = ord($__astroCompiler_M[$t0]);
$t1 = $l1 + 5; $t2 = 255; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
$t3 = C9754::f9754($l5);
$l5 = $t3;
$t4 = $l4 + 5; $t5 = 255; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
$t6 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l1 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l4; $t8 = $l1; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$l5 = $l5 & 255;
$t9 = $l4 + 4; $t10 = 2113664 >> ((($l5 << (3 & 31)) & 0xFFFFFFFF) & 31); if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
do {
do {
do {
$t11 = C7580::f7580($l4);
$t12 = $t11;
if ($t12) { break 1; }
$t13 = $l4; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l6 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l6 + 28; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l7 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l6 + 24; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l8 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l6 + 20; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l6 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l4 + 5; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$l9 = ord($__astroCompiler_M[$t17]);
$t18 = $l2; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
C9177::f9177(($l4 + 304) & 0xFFFFFFFF, $l4, (ord($__astroCompiler_M[$t18])) | 1, $l3);
do {
$t19 = $l4 + 304; if ($t19 < 0 || $t19 + 2 > $__astroCompiler_N) __oob($t19);
$t20 = (((ord($__astroCompiler_M[$t19]) | (ord($__astroCompiler_M[$t19 + 1]) << 8))) !== 65535);
if ($t20) { break 1; }
$t21 = $l4; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l2 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = $l2 + 28; $t23 = $l7; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l2 + 24; $t25 = $l8; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l2 + 20; $t27 = $l6; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l4 + 5; $t29 = $l9; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255);
} while (false);
__copy($__astroCompiler_M, ($l4 + 176) & 0xFFFFFFFF, ($l4 + 304) & 0xFFFFFFFF, 128);
do {
do {
$t30 = $l4 + 176; if ($t30 < 0 || $t30 + 2 > $__astroCompiler_N) __oob($t30);
$t31 = (((ord($__astroCompiler_M[$t30]) | (ord($__astroCompiler_M[$t30 + 1]) << 8))) === 65535);
if ($t31) { break 1; }
__copy($__astroCompiler_M, ($l4 + 48) & 0xFFFFFFFF, ($l4 + 176) & 0xFFFFFFFF, 128);
break 2;
} while (false);
C9465::f9465(($l4 + 176) & 0xFFFFFFFF);
C9790::f9790(($l4 + 48) & 0xFFFFFFFF, $l4, $l3);
} while (false);
$t32 = $l4 + 48; if ($t32 < 0 || $t32 + 2 > $__astroCompiler_N) __oob($t32);
$l3 = (ord($__astroCompiler_M[$t32]) | (ord($__astroCompiler_M[$t32 + 1]) << 8));
$t33 = ($l3 === 65535);
if ($t33) { break 2; }
__copy($__astroCompiler_M, ($l4 + 10) & 0xFFFFFFFF, (($l4 + 48) & 0xFFFFFFFF) | 2, 38);
__copy($__astroCompiler_M, ((($l4 + 304) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF, ((($l4 + 48) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF, 88);
__copy($__astroCompiler_M, (($l4 + 304) & 0xFFFFFFFF) | 2, ($l4 + 10) & 0xFFFFFFFF, 38);
$t34 = $l4 + 304; $t35 = $l3; if ($t34 < 0 || $t34 + 2 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255);
C9721::f9721(($l4 + 176) & 0xFFFFFFFF, $l4);
do {
$t36 = $l4 + 176; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l3 = unpack('V', $__astroCompiler_M, $t36)[1];
$t37 = ($l3 === 4294967295);
if ($t37) { break 1; }
$t38 = $l4 + 196; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = $l0 + 28; $t40 = unpack('V', $__astroCompiler_M, $t38)[1]; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l4 + 188; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
$t42 = $l0 + 20; $t43 = unpack('P', $__astroCompiler_M, $t41)[1]; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
__st64($__astroCompiler_M, $t42, $t43);
$t44 = $l4 + 180; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
$t45 = $l0 + 12; $t46 = unpack('P', $__astroCompiler_M, $t44)[1]; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
__st64($__astroCompiler_M, $t45, $t46);
$t47 = $l4 + 200; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
$t48 = $l0 + 32; $t49 = unpack('P', $__astroCompiler_M, $t47)[1]; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
__st64($__astroCompiler_M, $t48, $t49);
$t50 = $l0 + 8; $t51 = $l3; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l0 + 4; $t53 = 4294967295; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l0; $t55 = 65535; if ($t54 < 0 || $t54 + 2 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255);
C9179::f9179(($l4 + 304) & 0xFFFFFFFF);
break 4;
} while (false);
__copy($__astroCompiler_M, $l0, ($l4 + 304) & 0xFFFFFFFF, 128);
break 3;
} while (false);
$t56 = $l4 + 52; $t57 = 28; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l4; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$l3 = unpack('V', $__astroCompiler_M, $t58)[1];
$t59 = $l3 + 28; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$t60 = $l4 + 80; $t61 = unpack('V', $__astroCompiler_M, $t59)[1]; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l3 + 20; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$t63 = $l3 + 24; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$t64 = $l4 + 84; $t65 = ((((unpack('V', $__astroCompiler_M, $t62)[1]) - (unpack('V', $__astroCompiler_M, $t63)[1])) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroCompiler_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroCompiler_M[$t64 + 3] = chr(($t65 >> 24) & 255);
} while (false);
$l3 = ($l4 + 12) & 0xFFFFFFFF;
__copy($__astroCompiler_M, $l3, ((($l4 + 48) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, 36);
__copy($__astroCompiler_M, ($l0 + 4) & 0xFFFFFFFF, $l3, 36);
$t66 = $l0; $t67 = 65535; if ($t66 < 0 || $t66 + 2 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255);
} while (false);
do {
$t68 = $l4 + 5; if ($t68 < 0 || $t68 + 1 > $__astroCompiler_N) __oob($t68);
$l0 = ord($__astroCompiler_M[$t68]);
$t69 = ($l0 === 255);
if ($t69) { break 1; }
$t70 = $l4; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
C11463::f11463($l0, unpack('V', $__astroCompiler_M, $t70)[1]);
} while (false);
C11463::f11463($l5, $l1);
$__astroCompiler_G0 = ($l4 + 432) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
