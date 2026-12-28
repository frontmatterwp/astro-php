<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9812 {
public static function f9812($l0, $l1, $l2, $l3) {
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
$l17 = 0;
$l4 = ($__astroCompiler_G0 - 128) & 0xFFFFFFFF;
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
$t11 = $l3; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l8 = unpack('V', $__astroCompiler_M, $t11)[1];
C9813::f9813(($l4 + 16) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF, $l2);
$t12 = $l4 + 36; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l1 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l4 + 32; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l3 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l4 + 24; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
$l15 = unpack('P', $__astroCompiler_M, $t14)[1];
$t15 = $l4 + 20; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l5 = unpack('V', $__astroCompiler_M, $t15)[1];
do {
do {
do {
do {
$t16 = $l4 + 16; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l9 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = ($l9 === 4294967294);
if ($t17) { break 1; }
$t18 = $l4 + 44; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
$l16 = unpack('P', $__astroCompiler_M, $t18)[1];
$t19 = $l4 + 40; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l2 = unpack('V', $__astroCompiler_M, $t19)[1];
break 2;
} while (false);
$t20 = $l4 + 80; $t21 = $l1; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l4 + 76; $t23 = $l3; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l4 + 68; $t25 = $l15; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
$t26 = $l4 + 64; $t27 = $l5; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l4 + 8; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l9 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = $l9 + 20; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l10 = unpack('V', $__astroCompiler_M, $t29)[1];
$t30 = $l9 + 24; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l11 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = $l9 + 28; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l9 = unpack('V', $__astroCompiler_M, $t31)[1];
$t32 = $l4 + 13; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$l12 = ord($__astroCompiler_M[$t32]);
C7555::f7555(($l4 + 96) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF);
$l13 = 4294967295;
do {
$t33 = $l4 + 96; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$t34 = ((unpack('V', $__astroCompiler_M, $t33)[1]) === 4294967295);
if ($t34) { break 1; }
$t35 = $l4 + 8; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l14 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = $l14 + 28; $t37 = $l9; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l14 + 24; $t39 = $l11; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l14 + 20; $t41 = $l10; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l4 + 13; $t43 = $l12; if ($t42 < 0 || $t42 + 1 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255);
} while (false);
$t44 = $l4 + 96; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l9 = unpack('V', $__astroCompiler_M, $t44)[1];
C7422::f7422(($l4 + 96) & 0xFFFFFFFF);
$t45 = ($l9 !== 4294967295);
if ($t45) { break 2; }
C9198::f9198(($l4 + 16) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF, $l2, ($l8 + 1) & 0xFFFFFFFF);
$t46 = $l4 + 24; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
$l17 = unpack('P', $__astroCompiler_M, $t46)[1];
$t47 = $l4 + 20; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l13 = unpack('V', $__astroCompiler_M, $t47)[1];
$t48 = $l4 + 16; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l9 = unpack('V', $__astroCompiler_M, $t48)[1];
$t49 = ($l9 === 4294967294);
if ($t49) { break 2; }
$t50 = $l4 + 44; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
$l16 = unpack('P', $__astroCompiler_M, $t50)[1];
$t51 = $l4 + 40; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l2 = unpack('V', $__astroCompiler_M, $t51)[1];
$t52 = $l4 + 36; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l1 = unpack('V', $__astroCompiler_M, $t52)[1];
$t53 = $l4 + 32; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l3 = unpack('V', $__astroCompiler_M, $t53)[1];
C9471::f9471(($l4 + 64) & 0xFFFFFFFF);
$l5 = $l13;
$l15 = $l17;
} while (false);
$t54 = $l4 + 16; $t55 = $l5; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l4 + 20; $t57 = $l15; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
__st64($__astroCompiler_M, $t56, $t57);
$t58 = $l4 + 16; if ($t58 < 0 || $t58 + 8 > $__astroCompiler_N) __oob($t58);
$l17 = unpack('P', $__astroCompiler_M, $t58)[1];
$t59 = $l0 + 32; $t60 = $l16; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
__st64($__astroCompiler_M, $t59, $t60);
$t61 = $l0 + 28; $t62 = $l2; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l0 + 24; $t64 = $l1; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255); $__astroCompiler_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroCompiler_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroCompiler_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l0 + 20; $t66 = $l3; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255); $__astroCompiler_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroCompiler_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroCompiler_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l0 + 16; $t68 = __shru64($l15, 32); if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255); $__astroCompiler_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroCompiler_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroCompiler_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l0 + 8; $t70 = $l17; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
__st64($__astroCompiler_M, $t69, $t70);
$t71 = $l0 + 4; $t72 = $l9; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l0; $t74 = 4294967294; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255); $__astroCompiler_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroCompiler_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroCompiler_M[$t73 + 3] = chr(($t74 >> 24) & 255);
break 2;
} while (false);
$t75 = $l4 + 40; $t76 = $l13; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255); $__astroCompiler_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroCompiler_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroCompiler_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l4 + 36; $t78 = $l1; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255); $__astroCompiler_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroCompiler_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroCompiler_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = $l4 + 32; $t80 = $l3; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255); $__astroCompiler_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroCompiler_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroCompiler_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l4 + 24; $t82 = $l15; if ($t81 < 0 || $t81 + 8 > $__astroCompiler_N) __oob($t81);
__st64($__astroCompiler_M, $t81, $t82);
$t83 = $l4 + 20; $t84 = $l5; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l4 + 16; $t86 = 10; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255); $__astroCompiler_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroCompiler_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroCompiler_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l4 + 44; $t88 = $l17; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$__astroCompiler_M[$t87] = chr($t88 & 255); $__astroCompiler_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroCompiler_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroCompiler_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = $l4 + 48; $t90 = __shru64($l17, 32); if ($t89 < 0 || $t89 + 8 > $__astroCompiler_N) __oob($t89);
__st64($__astroCompiler_M, $t89, $t90);
C9721::f9721(($l4 + 64) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF);
do {
$t91 = $l4 + 64; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$l1 = unpack('V', $__astroCompiler_M, $t91)[1];
$t92 = ($l1 === 4294967295);
if ($t92) { break 1; }
$t93 = $l4 + 84; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$t94 = $l0 + 28; $t95 = unpack('V', $__astroCompiler_M, $t93)[1]; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$__astroCompiler_M[$t94] = chr($t95 & 255); $__astroCompiler_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroCompiler_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroCompiler_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l4 + 76; if ($t96 < 0 || $t96 + 8 > $__astroCompiler_N) __oob($t96);
$t97 = $l0 + 20; $t98 = unpack('P', $__astroCompiler_M, $t96)[1]; if ($t97 < 0 || $t97 + 8 > $__astroCompiler_N) __oob($t97);
__st64($__astroCompiler_M, $t97, $t98);
$t99 = $l4 + 68; if ($t99 < 0 || $t99 + 8 > $__astroCompiler_N) __oob($t99);
$t100 = $l0 + 12; $t101 = unpack('P', $__astroCompiler_M, $t99)[1]; if ($t100 < 0 || $t100 + 8 > $__astroCompiler_N) __oob($t100);
__st64($__astroCompiler_M, $t100, $t101);
$t102 = $l4 + 88; if ($t102 < 0 || $t102 + 8 > $__astroCompiler_N) __oob($t102);
$t103 = $l0 + 32; $t104 = unpack('P', $__astroCompiler_M, $t102)[1]; if ($t103 < 0 || $t103 + 8 > $__astroCompiler_N) __oob($t103);
__st64($__astroCompiler_M, $t103, $t104);
$t105 = $l0 + 8; $t106 = $l1; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$__astroCompiler_M[$t105] = chr($t106 & 255); $__astroCompiler_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroCompiler_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroCompiler_M[$t105 + 3] = chr(($t106 >> 24) & 255);
$t107 = $l0; $t108 = -2; if ($t107 < 0 || $t107 + 8 > $__astroCompiler_N) __oob($t107);
__st64($__astroCompiler_M, $t107, $t108);
C9625::f9625(($l4 + 16) & 0xFFFFFFFF);
break 2;
} while (false);
__copy($__astroCompiler_M, $l0, ($l4 + 16) & 0xFFFFFFFF, 44);
} while (false);
do {
$t109 = $l4 + 13; if ($t109 < 0 || $t109 + 1 > $__astroCompiler_N) __oob($t109);
$l0 = ord($__astroCompiler_M[$t109]);
$t110 = ($l0 === 255);
if ($t110) { break 1; }
$t111 = $l4 + 8; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
C11463::f11463($l0, unpack('V', $__astroCompiler_M, $t111)[1]);
} while (false);
C11463::f11463($l7, $l6);
$__astroCompiler_G0 = ($l4 + 128) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
