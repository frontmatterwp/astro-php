<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7499 {
public static function f7499($l0, $l1, $l2, $l3) {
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
$l10 = 0.0;
$l11 = 0;
$l4 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = $l1 + 5; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l5 = ord($__astroCompiler_M[$t0]);
$t1 = $l1 + 5; $t2 = 255; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
$t3 = C9754::f9754($l5);
$l5 = $t3;
$t4 = $l4 + 13; $t5 = 255; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
$t6 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l6 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l4 + 8; $t8 = $l6; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$l7 = $l5 & 255;
$t9 = $l4 + 12; $t10 = 2113664 >> ((($l7 << (3 & 31)) & 0xFFFFFFFF) & 31); if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
C8328::f8328(($l4 + 44) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF, $l2);
$t11 = $l4 + 56; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l5 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l4 + 52; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l2 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l4 + 48; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l1 = unpack('V', $__astroCompiler_M, $t13)[1];
do {
do {
do {
$t14 = $l4 + 44; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l8 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = ($l8 === 4294967294);
if ($t15) { break 1; }
$t16 = $l4 + 68; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = $l4 + 24; $t18 = unpack('V', $__astroCompiler_M, $t16)[1]; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l4 + 60; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$t20 = $l4 + 16; $t21 = unpack('P', $__astroCompiler_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
$t22 = $l4 + 72; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l3 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = $l4 + 76; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l9 = unpack('V', $__astroCompiler_M, $t23)[1];
break 2;
} while (false);
$t24 = $l4 + 40; $t25 = $l5; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l4 + 36; $t27 = $l2; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l4 + 32; $t29 = $l1; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
do {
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
$t33 = $l4 + 44; $t34 = $l2; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = C9755::f9755($l2);
$l10 = $t35;
C8035::f8035(($l4 + 44) & 0xFFFFFFFF);
$t36 = C11675::f11675($l10);
$l1 = unpack('V', pack('g', $t36))[1];
break 4;
} while (false);
$t37 = $l3; if ($t37 < 0 || $t37 + 1 > $__astroCompiler_N) __oob($t37);
$l5 = ord($__astroCompiler_M[$t37]);
$t38 = C11675::f11675(unpack('g', pack('V', $l2))[1]);
$l10 = $t38;
$l1 = unpack('V', pack('g', $l10))[1];
$t39 = ($l10 != $l10);
if ($t39) { break 2; }
$t40 = (($l5 & 1) === 0);
if ($t40) { break 2; }
$l11 = $l1;
$t41 = C7522::f7522(8);
$l1 = $t41;
$t42 = $l1; $t43 = ($l11 << (32 & 63)) | 1; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
__st64($__astroCompiler_M, $t42, $t43);
C8007::f8007(($l4 + 32) & 0xFFFFFFFF);
$l2 = 0;
break 4;
} while (false);
$t44 = $l4 + 8; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l2 = unpack('V', $__astroCompiler_M, $t44)[1];
$t45 = $l2 + 20; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$t46 = $l2 + 24; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l9 = ((((unpack('V', $__astroCompiler_M, $t45)[1]) - (unpack('V', $__astroCompiler_M, $t46)[1])) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$t47 = $l2 + 28; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l3 = unpack('V', $__astroCompiler_M, $t47)[1];
$t48 = ($l1 === 0);
if ($t48) { break 4; }
C8007::f8007(($l4 + 32) & 0xFFFFFFFF);
break 5;
} while (false);
C8007::f8007(($l4 + 32) & 0xFFFFFFFF);
} while (false);
$l2 = 1;
} while (false);
$t49 = $l4 + 20; $t50 = $l1; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l4 + 16; $t52 = $l2; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroCompiler_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroCompiler_M[$t51 + 3] = chr(($t52 >> 24) & 255);
C9721::f9721(($l4 + 44) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF);
do {
$t53 = $l4 + 44; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l1 = unpack('V', $__astroCompiler_M, $t53)[1];
$t54 = ($l1 === 4294967295);
if ($t54) { break 1; }
$t55 = $l4 + 64; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$t56 = $l0 + 24; $t57 = unpack('V', $__astroCompiler_M, $t55)[1]; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l4 + 56; if ($t58 < 0 || $t58 + 8 > $__astroCompiler_N) __oob($t58);
$t59 = $l0 + 16; $t60 = unpack('P', $__astroCompiler_M, $t58)[1]; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
__st64($__astroCompiler_M, $t59, $t60);
$t61 = $l4 + 48; if ($t61 < 0 || $t61 + 8 > $__astroCompiler_N) __oob($t61);
$t62 = $l0 + 8; $t63 = unpack('P', $__astroCompiler_M, $t61)[1]; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
__st64($__astroCompiler_M, $t62, $t63);
$t64 = $l4 + 68; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
$t65 = $l0 + 28; $t66 = unpack('P', $__astroCompiler_M, $t64)[1]; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
__st64($__astroCompiler_M, $t65, $t66);
$t67 = $l0 + 4; $t68 = $l1; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255); $__astroCompiler_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroCompiler_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroCompiler_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l0; $t70 = 4294967295; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255); $__astroCompiler_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroCompiler_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroCompiler_M[$t69 + 3] = chr(($t70 >> 24) & 255);
C7535::f7535(($l4 + 16) & 0xFFFFFFFF);
break 5;
} while (false);
$t71 = $l4 + 24; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$t72 = $l0 + 12; $t73 = unpack('V', $__astroCompiler_M, $t71)[1]; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255); $__astroCompiler_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroCompiler_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroCompiler_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l4 + 16; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
$t75 = $l0 + 4; $t76 = unpack('P', $__astroCompiler_M, $t74)[1]; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
__st64($__astroCompiler_M, $t75, $t76);
$t77 = $l0; $t78 = 4294967294; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255); $__astroCompiler_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroCompiler_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroCompiler_M[$t77 + 3] = chr(($t78 >> 24) & 255);
break 4;
} while (false);
C8035::f8035(($l4 + 36) & 0xFFFFFFFF);
} while (false);
$l8 = 33;
} while (false);
$t79 = $l0 + 12; $t80 = $l5; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255); $__astroCompiler_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroCompiler_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroCompiler_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l0 + 8; $t82 = $l2; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255); $__astroCompiler_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroCompiler_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroCompiler_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l0 + 4; $t84 = $l1; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l0; $t86 = $l8; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255); $__astroCompiler_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroCompiler_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroCompiler_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l4 + 16; if ($t87 < 0 || $t87 + 8 > $__astroCompiler_N) __oob($t87);
$t88 = $l0 + 16; $t89 = unpack('P', $__astroCompiler_M, $t87)[1]; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
__st64($__astroCompiler_M, $t88, $t89);
$t90 = $l4 + 24; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$t91 = $l0 + 24; $t92 = unpack('V', $__astroCompiler_M, $t90)[1]; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255); $__astroCompiler_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroCompiler_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroCompiler_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l0 + 32; $t94 = $l9; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255); $__astroCompiler_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroCompiler_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroCompiler_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l0 + 28; $t96 = $l3; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$__astroCompiler_M[$t95] = chr($t96 & 255); $__astroCompiler_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroCompiler_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroCompiler_M[$t95 + 3] = chr(($t96 >> 24) & 255);
} while (false);
do {
$t97 = $l4 + 13; if ($t97 < 0 || $t97 + 1 > $__astroCompiler_N) __oob($t97);
$l0 = ord($__astroCompiler_M[$t97]);
$t98 = ($l0 === 255);
if ($t98) { break 1; }
$t99 = $l4 + 8; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
C11463::f11463($l0, unpack('V', $__astroCompiler_M, $t99)[1]);
} while (false);
C11463::f11463($l7, $l6);
$__astroCompiler_G0 = ($l4 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
