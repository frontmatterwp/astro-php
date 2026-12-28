<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7654 {
public static function f7654($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l4 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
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
$l6 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l4 + 12; $t8 = $l6; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$l7 = $l5 & 255;
$t9 = $l4 + 16; $t10 = 2113664 >> ((($l7 << (3 & 31)) & 0xFFFFFFFF) & 31); if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
C8342::f8342(($l4 + 60) & 0xFFFFFFFF, ($l4 + 12) & 0xFFFFFFFF, $l2);
$t11 = $l4 + 72; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l2 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l4 + 68; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l9 = unpack('g', $__astroCompiler_M, $t12)[1];
$t13 = $l4 + 64; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l1 = unpack('V', $__astroCompiler_M, $t13)[1];
do {
do {
do {
$t14 = $l4 + 60; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l5 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = ($l5 === 4294967294);
if ($t15) { break 1; }
$t16 = $l4 + 84; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = $l4 + 40; $t18 = unpack('V', $__astroCompiler_M, $t16)[1]; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l4 + 76; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$t20 = $l4 + 32; $t21 = unpack('P', $__astroCompiler_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
$t22 = $l4 + 88; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l3 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = $l4 + 92; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l8 = unpack('V', $__astroCompiler_M, $t23)[1];
break 2;
} while (false);
$t24 = $l4 + 56; $t25 = $l2; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l4 + 48; $t27 = $l1; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l4 + 52; $t29 = $l9; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
__stb($__astroCompiler_M, $t28, pack('g', $t29));
do {
do {
do {
do {
do {
do {
do {
$t30 = $l1;
if ($t30 === 0) { break 1; } elseif ($t30 === 1) { break 2; } else { break 3; }
} while (false);
$t31 = $l3; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$t32 = ord($__astroCompiler_M[$t31]);
if ($t32) { break 2; }
$l1 = unpack('V', pack('g', $l9))[1];
$t33 = $l4 + 60; $t34 = $l1; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = C9755::f9755($l1);
$l9 = $t35;
C8035::f8035(($l4 + 60) & 0xFFFFFFFF);
$t36 = C11675::f11675($l9);
$l9 = $t36;
break 4;
} while (false);
$t37 = $l3; if ($t37 < 0 || $t37 + 1 > $__astroCompiler_N) __oob($t37);
$l1 = ord($__astroCompiler_M[$t37]);
$t38 = C11675::f11675($l9);
$l9 = $t38;
$t39 = ($l9 != $l9);
if ($t39) { break 2; }
$t40 = (($l1 & 1) === 0);
if ($t40) { break 2; }
$t41 = $l4 + 12; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l1 = unpack('V', $__astroCompiler_M, $t41)[1];
$t42 = $l1 + 20; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = $l1 + 24; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l8 = ((((unpack('V', $__astroCompiler_M, $t42)[1]) - (unpack('V', $__astroCompiler_M, $t43)[1])) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$t44 = $l1 + 28; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l3 = unpack('V', $__astroCompiler_M, $t44)[1];
C8007::f8007(($l4 + 48) & 0xFFFFFFFF);
break 5;
} while (false);
$t45 = $l4 + 12; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l2 = unpack('V', $__astroCompiler_M, $t45)[1];
$t46 = $l2 + 20; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$t47 = $l2 + 24; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l8 = ((((unpack('V', $__astroCompiler_M, $t46)[1]) - (unpack('V', $__astroCompiler_M, $t47)[1])) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$t48 = $l2 + 28; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l3 = unpack('V', $__astroCompiler_M, $t48)[1];
$t49 = ($l1 === 0);
if ($t49) { break 3; }
C8007::f8007(($l4 + 48) & 0xFFFFFFFF);
break 4;
} while (false);
C8007::f8007(($l4 + 48) & 0xFFFFFFFF);
} while (false);
$t50 = $l4 + 24; $t51 = $l9; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
__stb($__astroCompiler_M, $t50, pack('g', $t51));
$t52 = $l4 + 20; $t53 = 1; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
C9721::f9721(($l4 + 60) & 0xFFFFFFFF, ($l4 + 12) & 0xFFFFFFFF);
do {
$t54 = $l4 + 60; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l1 = unpack('V', $__astroCompiler_M, $t54)[1];
$t55 = ($l1 === 4294967295);
if ($t55) { break 1; }
$t56 = $l4 + 80; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$t57 = $l0 + 24; $t58 = unpack('V', $__astroCompiler_M, $t56)[1]; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l4 + 72; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
$t60 = $l0 + 16; $t61 = unpack('P', $__astroCompiler_M, $t59)[1]; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
__st64($__astroCompiler_M, $t60, $t61);
$t62 = $l4 + 64; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
$t63 = $l0 + 8; $t64 = unpack('P', $__astroCompiler_M, $t62)[1]; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
__st64($__astroCompiler_M, $t63, $t64);
$t65 = $l4 + 84; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
$t66 = $l0 + 28; $t67 = unpack('P', $__astroCompiler_M, $t65)[1]; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
__st64($__astroCompiler_M, $t66, $t67);
$t68 = $l0 + 4; $t69 = $l1; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l0; $t71 = 4294967295; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
C7703::f7703(($l4 + 20) & 0xFFFFFFFF);
break 5;
} while (false);
$t72 = $l4 + 28; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$t73 = $l0 + 12; $t74 = unpack('V', $__astroCompiler_M, $t72)[1]; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255); $__astroCompiler_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroCompiler_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroCompiler_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l4 + 20; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
$t76 = $l0 + 4; $t77 = unpack('P', $__astroCompiler_M, $t75)[1]; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
__st64($__astroCompiler_M, $t76, $t77);
$t78 = $l0; $t79 = 4294967294; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255); $__astroCompiler_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroCompiler_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroCompiler_M[$t78 + 3] = chr(($t79 >> 24) & 255);
break 4;
} while (false);
C8035::f8035(($l4 + 52) & 0xFFFFFFFF);
} while (false);
$l5 = 33;
} while (false);
$t80 = $l0 + 12; $t81 = $l2; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$__astroCompiler_M[$t80] = chr($t81 & 255); $__astroCompiler_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroCompiler_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroCompiler_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l0 + 8; $t83 = $l9; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
__stb($__astroCompiler_M, $t82, pack('g', $t83));
$t84 = $l0 + 4; $t85 = $l1; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255); $__astroCompiler_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroCompiler_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroCompiler_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$t86 = $l0; $t87 = $l5; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$__astroCompiler_M[$t86] = chr($t87 & 255); $__astroCompiler_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroCompiler_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroCompiler_M[$t86 + 3] = chr(($t87 >> 24) & 255);
$t88 = $l4 + 32; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
$t89 = $l0 + 16; $t90 = unpack('P', $__astroCompiler_M, $t88)[1]; if ($t89 < 0 || $t89 + 8 > $__astroCompiler_N) __oob($t89);
__st64($__astroCompiler_M, $t89, $t90);
$t91 = $l4 + 40; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$t92 = $l0 + 24; $t93 = unpack('V', $__astroCompiler_M, $t91)[1]; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$__astroCompiler_M[$t92] = chr($t93 & 255); $__astroCompiler_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroCompiler_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroCompiler_M[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l0 + 32; $t95 = $l8; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$__astroCompiler_M[$t94] = chr($t95 & 255); $__astroCompiler_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroCompiler_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroCompiler_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l0 + 28; $t97 = $l3; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$__astroCompiler_M[$t96] = chr($t97 & 255); $__astroCompiler_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroCompiler_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroCompiler_M[$t96 + 3] = chr(($t97 >> 24) & 255);
} while (false);
do {
$t98 = $l4 + 17; if ($t98 < 0 || $t98 + 1 > $__astroCompiler_N) __oob($t98);
$l0 = ord($__astroCompiler_M[$t98]);
$t99 = ($l0 === 255);
if ($t99) { break 1; }
$t100 = $l4 + 12; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
C11463::f11463($l0, unpack('V', $__astroCompiler_M, $t100)[1]);
} while (false);
C11463::f11463($l7, $l6);
$__astroCompiler_G0 = ($l4 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
