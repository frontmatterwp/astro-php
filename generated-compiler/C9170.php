<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9170 {
public static function f9170($l0, $l1, $l2, $l3) {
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
$l4 = ($__astroCompiler_G0 - 496) & 0xFFFFFFFF;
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
$l1 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l4 + 8; $t8 = $l1; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$l5 = $l5 & 255;
$t9 = $l4 + 12; $t10 = 2113664 >> ((($l5 << (3 & 31)) & 0xFFFFFFFF) & 31); if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
do {
do {
do {
do {
do {
$t11 = C7580::f7580(($l4 + 8) & 0xFFFFFFFF);
$t12 = $t11;
if ($t12) { break 1; }
$t13 = $l4 + 8; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l6 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l6 + 28; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l7 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l6 + 24; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l8 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l6 + 20; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l6 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l4 + 13; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$l9 = ord($__astroCompiler_M[$t17]);
$t18 = $l2; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
C9186::f9186(($l4 + 264) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF, (ord($__astroCompiler_M[$t18])) | 1, $l3);
do {
$t19 = $l4 + 264; if ($t19 < 0 || $t19 + 2 > $__astroCompiler_N) __oob($t19);
$t20 = (((ord($__astroCompiler_M[$t19]) | (ord($__astroCompiler_M[$t19 + 1]) << 8))) !== 65535);
if ($t20) { break 1; }
$t21 = $l4 + 8; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l2 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = $l2 + 28; $t23 = $l7; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l2 + 24; $t25 = $l8; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l2 + 20; $t27 = $l6; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l4 + 13; $t29 = $l9; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255);
} while (false);
do {
$t30 = $l4 + 264; if ($t30 < 0 || $t30 + 2 > $__astroCompiler_N) __oob($t30);
$l10 = (ord($__astroCompiler_M[$t30]) | (ord($__astroCompiler_M[$t30 + 1]) << 8));
$t31 = ($l10 === 65535);
if ($t31) { break 1; }
$t32 = $l4 + 304; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l3 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = $l4 + 300; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l2 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l4 + 296; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l6 = unpack('V', $__astroCompiler_M, $t34)[1];
$t35 = $l4 + 292; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l7 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = $l4 + 288; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l11 = unpack('V', $__astroCompiler_M, $t36)[1];
$t37 = $l4 + 280; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
$l14 = unpack('P', $__astroCompiler_M, $t37)[1];
$t38 = $l4 + 276; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l8 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = $l4 + 272; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l9 = unpack('V', $__astroCompiler_M, $t39)[1];
$t40 = $l4 + 268; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l12 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = $l4 + 266; if ($t41 < 0 || $t41 + 2 > $__astroCompiler_N) __oob($t41);
$l13 = (ord($__astroCompiler_M[$t41]) | (ord($__astroCompiler_M[$t41 + 1]) << 8));
__copy($__astroCompiler_M, ($l4 + 168) & 0xFFFFFFFF, ($l4 + 308) & 0xFFFFFFFF, 64);
$t42 = $l4 + 388; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = $l4 + 160; $t44 = unpack('V', $__astroCompiler_M, $t42)[1]; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l4 + 380; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
$t46 = $l4 + 152; $t47 = unpack('P', $__astroCompiler_M, $t45)[1]; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
__st64($__astroCompiler_M, $t46, $t47);
$t48 = $l4 + 372; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
$t49 = $l4 + 144; $t50 = unpack('P', $__astroCompiler_M, $t48)[1]; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
__st64($__astroCompiler_M, $t49, $t50);
break 5;
} while (false);
C7408::f7408(($l4 + 268) & 0xFFFFFFFF);
C9792::f9792(($l4 + 392) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF, $l3);
$t51 = $l4 + 428; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l3 = unpack('V', $__astroCompiler_M, $t51)[1];
$t52 = $l4 + 424; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l2 = unpack('V', $__astroCompiler_M, $t52)[1];
$t53 = $l4 + 420; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l6 = unpack('V', $__astroCompiler_M, $t53)[1];
$t54 = $l4 + 416; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l7 = unpack('V', $__astroCompiler_M, $t54)[1];
$t55 = $l4 + 400; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l8 = unpack('V', $__astroCompiler_M, $t55)[1];
$t56 = $l4 + 396; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$l9 = unpack('V', $__astroCompiler_M, $t56)[1];
$t57 = $l4 + 392; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$l12 = unpack('V', $__astroCompiler_M, $t57)[1];
$t58 = ($l12 !== 4294967294);
if ($t58) { break 3; }
$t59 = $l4 + 408; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
$l14 = unpack('P', $__astroCompiler_M, $t59)[1];
$t60 = $l4 + 404; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$l10 = unpack('V', $__astroCompiler_M, $t60)[1];
break 2;
} while (false);
$t61 = $l4 + 8; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$l2 = unpack('V', $__astroCompiler_M, $t61)[1];
$t62 = $l2 + 20; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$t63 = $l2 + 24; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$l3 = ((((unpack('V', $__astroCompiler_M, $t62)[1]) - (unpack('V', $__astroCompiler_M, $t63)[1])) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$t64 = $l2 + 28; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$l2 = unpack('V', $__astroCompiler_M, $t64)[1];
$l9 = 28;
} while (false);
$t65 = $l0 + 36; $t66 = $l3; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255); $__astroCompiler_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroCompiler_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroCompiler_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l0 + 32; $t68 = $l2; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255); $__astroCompiler_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroCompiler_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroCompiler_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l0 + 28; $t70 = $l6; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255); $__astroCompiler_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroCompiler_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroCompiler_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l0 + 24; $t72 = $l7; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l0 + 16; $t74 = $l14; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
__st64($__astroCompiler_M, $t73, $t74);
$t75 = $l0 + 12; $t76 = $l10; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255); $__astroCompiler_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroCompiler_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroCompiler_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l0 + 8; $t78 = $l8; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255); $__astroCompiler_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroCompiler_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroCompiler_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = $l0 + 4; $t80 = $l9; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255); $__astroCompiler_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroCompiler_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroCompiler_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l0; $t82 = 65535; if ($t81 < 0 || $t81 + 2 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255); $__astroCompiler_M[$t81 + 1] = chr(($t82 >> 8) & 255);
break 3;
} while (false);
__copy($__astroCompiler_M, ($l4 + 168) & 0xFFFFFFFF, ($l4 + 432) & 0xFFFFFFFF, 64);
$l10 = 355;
$t83 = $l4 + 412; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$l11 = unpack('V', $__astroCompiler_M, $t83)[1];
$t84 = $l4 + 404; if ($t84 < 0 || $t84 + 8 > $__astroCompiler_N) __oob($t84);
$l14 = unpack('P', $__astroCompiler_M, $t84)[1];
} while (false);
$t85 = $l4 + 56; $t86 = $l3; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255); $__astroCompiler_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroCompiler_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroCompiler_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l4 + 52; $t88 = $l2; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$__astroCompiler_M[$t87] = chr($t88 & 255); $__astroCompiler_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroCompiler_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroCompiler_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = $l4 + 48; $t90 = $l6; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255); $__astroCompiler_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroCompiler_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroCompiler_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l4 + 44; $t92 = $l7; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255); $__astroCompiler_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroCompiler_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroCompiler_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l4 + 40; $t94 = $l11; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255); $__astroCompiler_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroCompiler_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroCompiler_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l4 + 32; $t96 = $l14; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
__st64($__astroCompiler_M, $t95, $t96);
$t97 = $l4 + 28; $t98 = $l8; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$__astroCompiler_M[$t97] = chr($t98 & 255); $__astroCompiler_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroCompiler_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroCompiler_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$t99 = $l4 + 24; $t100 = $l9; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$__astroCompiler_M[$t99] = chr($t100 & 255); $__astroCompiler_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroCompiler_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroCompiler_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$t101 = $l4 + 20; $t102 = $l12; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$__astroCompiler_M[$t101] = chr($t102 & 255); $__astroCompiler_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroCompiler_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroCompiler_M[$t101 + 3] = chr(($t102 >> 24) & 255);
$t103 = $l4 + 18; $t104 = $l13; if ($t103 < 0 || $t103 + 2 > $__astroCompiler_N) __oob($t103);
$__astroCompiler_M[$t103] = chr($t104 & 255); $__astroCompiler_M[$t103 + 1] = chr(($t104 >> 8) & 255);
$t105 = $l4 + 16; $t106 = $l10; if ($t105 < 0 || $t105 + 2 > $__astroCompiler_N) __oob($t105);
$__astroCompiler_M[$t105] = chr($t106 & 255); $__astroCompiler_M[$t105 + 1] = chr(($t106 >> 8) & 255);
__copy($__astroCompiler_M, ($l4 + 60) & 0xFFFFFFFF, ($l4 + 168) & 0xFFFFFFFF, 64);
$t107 = $l4 + 160; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$t108 = $l4 + 140; $t109 = unpack('V', $__astroCompiler_M, $t107)[1]; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$__astroCompiler_M[$t108] = chr($t109 & 255); $__astroCompiler_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroCompiler_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroCompiler_M[$t108 + 3] = chr(($t109 >> 24) & 255);
$t110 = $l4 + 152; if ($t110 < 0 || $t110 + 8 > $__astroCompiler_N) __oob($t110);
$t111 = $l4 + 132; $t112 = unpack('P', $__astroCompiler_M, $t110)[1]; if ($t111 < 0 || $t111 + 8 > $__astroCompiler_N) __oob($t111);
__st64($__astroCompiler_M, $t111, $t112);
$t113 = $l4 + 144; if ($t113 < 0 || $t113 + 8 > $__astroCompiler_N) __oob($t113);
$t114 = $l4 + 124; $t115 = unpack('P', $__astroCompiler_M, $t113)[1]; if ($t114 < 0 || $t114 + 8 > $__astroCompiler_N) __oob($t114);
__st64($__astroCompiler_M, $t114, $t115);
C9721::f9721(($l4 + 232) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF);
do {
$t116 = $l4 + 232; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$l3 = unpack('V', $__astroCompiler_M, $t116)[1];
$t117 = ($l3 === 4294967295);
if ($t117) { break 1; }
$t118 = $l4 + 252; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$t119 = $l0 + 28; $t120 = unpack('V', $__astroCompiler_M, $t118)[1]; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$__astroCompiler_M[$t119] = chr($t120 & 255); $__astroCompiler_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroCompiler_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroCompiler_M[$t119 + 3] = chr(($t120 >> 24) & 255);
$t121 = $l4 + 244; if ($t121 < 0 || $t121 + 8 > $__astroCompiler_N) __oob($t121);
$t122 = $l0 + 20; $t123 = unpack('P', $__astroCompiler_M, $t121)[1]; if ($t122 < 0 || $t122 + 8 > $__astroCompiler_N) __oob($t122);
__st64($__astroCompiler_M, $t122, $t123);
$t124 = $l4 + 236; if ($t124 < 0 || $t124 + 8 > $__astroCompiler_N) __oob($t124);
$t125 = $l0 + 12; $t126 = unpack('P', $__astroCompiler_M, $t124)[1]; if ($t125 < 0 || $t125 + 8 > $__astroCompiler_N) __oob($t125);
__st64($__astroCompiler_M, $t125, $t126);
$t127 = $l4 + 256; if ($t127 < 0 || $t127 + 8 > $__astroCompiler_N) __oob($t127);
$t128 = $l0 + 32; $t129 = unpack('P', $__astroCompiler_M, $t127)[1]; if ($t128 < 0 || $t128 + 8 > $__astroCompiler_N) __oob($t128);
__st64($__astroCompiler_M, $t128, $t129);
$t130 = $l0 + 8; $t131 = $l3; if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
$__astroCompiler_M[$t130] = chr($t131 & 255); $__astroCompiler_M[$t130 + 1] = chr(($t131 >> 8) & 255); $__astroCompiler_M[$t130 + 2] = chr(($t131 >> 16) & 255); $__astroCompiler_M[$t130 + 3] = chr(($t131 >> 24) & 255);
$t132 = $l0 + 4; $t133 = 4294967295; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$__astroCompiler_M[$t132] = chr($t133 & 255); $__astroCompiler_M[$t132 + 1] = chr(($t133 >> 8) & 255); $__astroCompiler_M[$t132 + 2] = chr(($t133 >> 16) & 255); $__astroCompiler_M[$t132 + 3] = chr(($t133 >> 24) & 255);
$t134 = $l0; $t135 = 65535; if ($t134 < 0 || $t134 + 2 > $__astroCompiler_N) __oob($t134);
$__astroCompiler_M[$t134] = chr($t135 & 255); $__astroCompiler_M[$t134 + 1] = chr(($t135 >> 8) & 255);
C9190::f9190(($l4 + 16) & 0xFFFFFFFF);
break 2;
} while (false);
__copy($__astroCompiler_M, $l0, ($l4 + 16) & 0xFFFFFFFF, 128);
} while (false);
do {
$t136 = $l4 + 13; if ($t136 < 0 || $t136 + 1 > $__astroCompiler_N) __oob($t136);
$l0 = ord($__astroCompiler_M[$t136]);
$t137 = ($l0 === 255);
if ($t137) { break 1; }
$t138 = $l4 + 8; if ($t138 < 0 || $t138 + 4 > $__astroCompiler_N) __oob($t138);
C11463::f11463($l0, unpack('V', $__astroCompiler_M, $t138)[1]);
} while (false);
C11463::f11463($l5, $l1);
$__astroCompiler_G0 = ($l4 + 496) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
