<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9168 {
public static function f9168($l0, $l1, $l2, $l3) {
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
$l4 = ($__astroCompiler_G0 - 368) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = $l1 + 5; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l5 = ord($__astroCompiler_M[$t0]);
$t1 = $l1 + 5; $t2 = 255; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
$t3 = C9754::f9754($l5);
$l5 = $t3;
$t4 = $l4 + 17; $t5 = 255; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
$t6 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l1 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l4 + 12; $t8 = $l1; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$l5 = $l5 & 255;
$t9 = $l4 + 16; $t10 = 2113664 >> ((($l5 << (3 & 31)) & 0xFFFFFFFF) & 31); if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
do {
do {
do {
$t11 = C7580::f7580(($l4 + 12) & 0xFFFFFFFF);
$t12 = $t11;
if ($t12) { break 1; }
$t13 = $l4 + 12; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l6 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l6 + 28; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l7 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l6 + 24; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l8 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l6 + 20; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l6 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l4 + 17; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$l9 = ord($__astroCompiler_M[$t17]);
$t18 = $l2; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
C9182::f9182(($l4 + 264) & 0xFFFFFFFF, ($l4 + 12) & 0xFFFFFFFF, (ord($__astroCompiler_M[$t18])) | 1, $l3);
do {
$t19 = $l4 + 264; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = ((unpack('V', $__astroCompiler_M, $t19)[1]) !== 4294967294);
if ($t20) { break 1; }
$t21 = $l4 + 12; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l2 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = $l2 + 28; $t23 = $l7; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l2 + 24; $t25 = $l8; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l2 + 20; $t27 = $l6; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l4 + 17; $t29 = $l9; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255);
} while (false);
__copy($__astroCompiler_M, ($l4 + 160) & 0xFFFFFFFF, ($l4 + 264) & 0xFFFFFFFF, 104);
do {
do {
$t30 = $l4 + 160; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = ((unpack('V', $__astroCompiler_M, $t30)[1]) === 4294967294);
if ($t31) { break 1; }
__copy($__astroCompiler_M, ($l4 + 56) & 0xFFFFFFFF, ($l4 + 160) & 0xFFFFFFFF, 104);
break 2;
} while (false);
C9467::f9467(($l4 + 160) & 0xFFFFFFFF);
C9791::f9791(($l4 + 56) & 0xFFFFFFFF, ($l4 + 12) & 0xFFFFFFFF, $l3);
} while (false);
$t32 = $l4 + 56; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l3 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = ($l3 === 4294967294);
if ($t33) { break 2; }
__copy($__astroCompiler_M, ($l4 + 20) & 0xFFFFFFFF, ((($l4 + 56) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, 36);
__copy($__astroCompiler_M, ((($l4 + 264) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF, ((($l4 + 56) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF, 64);
__copy($__astroCompiler_M, ((($l4 + 264) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, ($l4 + 20) & 0xFFFFFFFF, 36);
$t34 = $l4 + 264; $t35 = $l3; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
C9721::f9721(($l4 + 160) & 0xFFFFFFFF, ($l4 + 12) & 0xFFFFFFFF);
do {
$t36 = $l4 + 160; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l3 = unpack('V', $__astroCompiler_M, $t36)[1];
$t37 = ($l3 === 4294967295);
if ($t37) { break 1; }
$t38 = $l4 + 180; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = $l0 + 28; $t40 = unpack('V', $__astroCompiler_M, $t38)[1]; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l4 + 172; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
$t42 = $l0 + 20; $t43 = unpack('P', $__astroCompiler_M, $t41)[1]; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
__st64($__astroCompiler_M, $t42, $t43);
$t44 = $l4 + 164; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
$t45 = $l0 + 12; $t46 = unpack('P', $__astroCompiler_M, $t44)[1]; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
__st64($__astroCompiler_M, $t45, $t46);
$t47 = $l4 + 184; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
$t48 = $l0 + 32; $t49 = unpack('P', $__astroCompiler_M, $t47)[1]; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
__st64($__astroCompiler_M, $t48, $t49);
$t50 = $l0 + 8; $t51 = $l3; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l0; $t53 = -2; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
__st64($__astroCompiler_M, $t52, $t53);
C9184::f9184(($l4 + 264) & 0xFFFFFFFF);
break 4;
} while (false);
__copy($__astroCompiler_M, $l0, ($l4 + 264) & 0xFFFFFFFF, 104);
break 3;
} while (false);
$t54 = $l4 + 60; $t55 = 28; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l4 + 12; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$l3 = unpack('V', $__astroCompiler_M, $t56)[1];
$t57 = $l3 + 28; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$t58 = $l4 + 88; $t59 = unpack('V', $__astroCompiler_M, $t57)[1]; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l3 + 20; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$t61 = $l3 + 24; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$t62 = $l4 + 92; $t63 = ((((unpack('V', $__astroCompiler_M, $t60)[1]) - (unpack('V', $__astroCompiler_M, $t61)[1])) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
} while (false);
__copy($__astroCompiler_M, ($l4 + 20) & 0xFFFFFFFF, ((($l4 + 56) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, 36);
__copy($__astroCompiler_M, ($l0 + 4) & 0xFFFFFFFF, ($l4 + 20) & 0xFFFFFFFF, 36);
$t64 = $l0; $t65 = 4294967294; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroCompiler_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroCompiler_M[$t64 + 3] = chr(($t65 >> 24) & 255);
} while (false);
do {
$t66 = $l4 + 17; if ($t66 < 0 || $t66 + 1 > $__astroCompiler_N) __oob($t66);
$l0 = ord($__astroCompiler_M[$t66]);
$t67 = ($l0 === 255);
if ($t67) { break 1; }
$t68 = $l4 + 12; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
C11463::f11463($l0, unpack('V', $__astroCompiler_M, $t68)[1]);
} while (false);
C11463::f11463($l5, $l1);
$__astroCompiler_G0 = ($l4 + 368) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
