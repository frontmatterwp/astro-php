<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7718 {
public static function f7718($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l3 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l1 + 5; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l4 = ord($__astroCompiler_M[$t0]);
$t1 = $l1 + 5; $t2 = 255; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
$t3 = C9754::f9754($l4);
$l4 = $t3;
$t4 = $l3 + 13; $t5 = 255; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
$t6 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l5 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l3 + 8; $t8 = $l5; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$l4 = $l4 & 255;
$t9 = $l3 + 12; $t10 = 2113664 >> ((($l4 << (3 & 31)) & 0xFFFFFFFF) & 31); if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
$t11 = $l2; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
C7788::f7788(($l3 + 28) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t11)[1]);
$t12 = $l3 + 40; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l2 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l3 + 36; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l7 = unpack('g', $__astroCompiler_M, $t13)[1];
$t14 = $l3 + 32; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l1 = unpack('V', $__astroCompiler_M, $t14)[1];
do {
do {
do {
do {
$t15 = $l3 + 28; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l6 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = ($l6 !== 4294967294);
if ($t16) { break 1; }
$t17 = $l3 + 36; $t18 = $l2; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l3 + 32; $t20 = $l7; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
__stb($__astroCompiler_M, $t19, pack('g', $t20));
$t21 = $l3 + 28; $t22 = $l1; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$l2 = 1;
$t23 = ($l1 !== 1);
if ($t23) { break 2; }
$l1 = (unpack('V', pack('g', $l7))[1]) & 2147483647;
C7703::f7703(($l3 + 28) & 0xFFFFFFFF);
break 3;
} while (false);
$t24 = $l3 + 60; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = $l0 + 32; $t26 = unpack('V', $__astroCompiler_M, $t24)[1]; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l3 + 52; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
$t28 = $l0 + 24; $t29 = unpack('P', $__astroCompiler_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
$t30 = $l3 + 44; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
$t31 = $l0 + 16; $t32 = unpack('P', $__astroCompiler_M, $t30)[1]; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
__st64($__astroCompiler_M, $t31, $t32);
$t33 = $l0 + 12; $t34 = $l2; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l0 + 8; $t36 = $l7; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
__stb($__astroCompiler_M, $t35, pack('g', $t36));
$t37 = $l0 + 4; $t38 = $l1; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l0; $t40 = $l6; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
break 3;
} while (false);
$t41 = C7522::f7522(36);
$l1 = $t41;
$t42 = $l1; $t43 = 12; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l3 + 28; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
$t45 = $l1 + 4; $t46 = unpack('P', $__astroCompiler_M, $t44)[1]; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
__st64($__astroCompiler_M, $t45, $t46);
$t47 = $l3 + 36; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$t48 = $l1 + 12; $t49 = unpack('V', $__astroCompiler_M, $t47)[1]; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$l2 = 4;
} while (false);
$t50 = $l3 + 20; $t51 = $l1; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l3 + 16; $t53 = $l2; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
C9721::f9721(($l3 + 28) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
do {
$t54 = $l3 + 28; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l1 = unpack('V', $__astroCompiler_M, $t54)[1];
$t55 = ($l1 === 4294967295);
if ($t55) { break 1; }
$t56 = $l3 + 48; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$t57 = $l0 + 24; $t58 = unpack('V', $__astroCompiler_M, $t56)[1]; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l3 + 40; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
$t60 = $l0 + 16; $t61 = unpack('P', $__astroCompiler_M, $t59)[1]; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
__st64($__astroCompiler_M, $t60, $t61);
$t62 = $l3 + 32; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
$t63 = $l0 + 8; $t64 = unpack('P', $__astroCompiler_M, $t62)[1]; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
__st64($__astroCompiler_M, $t63, $t64);
$t65 = $l3 + 52; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
$t66 = $l0 + 28; $t67 = unpack('P', $__astroCompiler_M, $t65)[1]; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
__st64($__astroCompiler_M, $t66, $t67);
$t68 = $l0 + 4; $t69 = $l1; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l0; $t71 = 4294967295; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
C7703::f7703(($l3 + 16) & 0xFFFFFFFF);
break 2;
} while (false);
$t72 = $l3 + 24; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$t73 = $l0 + 12; $t74 = unpack('V', $__astroCompiler_M, $t72)[1]; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255); $__astroCompiler_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroCompiler_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroCompiler_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l3 + 16; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
$t76 = $l0 + 4; $t77 = unpack('P', $__astroCompiler_M, $t75)[1]; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
__st64($__astroCompiler_M, $t76, $t77);
$t78 = $l0; $t79 = 4294967294; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255); $__astroCompiler_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroCompiler_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroCompiler_M[$t78 + 3] = chr(($t79 >> 24) & 255);
} while (false);
do {
$t80 = $l3 + 13; if ($t80 < 0 || $t80 + 1 > $__astroCompiler_N) __oob($t80);
$l0 = ord($__astroCompiler_M[$t80]);
$t81 = ($l0 === 255);
if ($t81) { break 1; }
$t82 = $l3 + 8; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
C11463::f11463($l0, unpack('V', $__astroCompiler_M, $t82)[1]);
} while (false);
C11463::f11463($l4, $l5);
$__astroCompiler_G0 = ($l3 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
