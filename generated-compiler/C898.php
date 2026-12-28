<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C898 {
public static function f898($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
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
$l13 = 0;
$l2 = ($__astroCompiler_G0 - 1040) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l1 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l1 + 16; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l1 = unpack('V', $__astroCompiler_M, $t4)[1];
C3995::f3995(($l2 + 16) & 0xFFFFFFFF, $l4, $l5, $l6, $l1);
$l7 = ($l2 + 240) & 0xFFFFFFFF;
C3998::f3998($l7);
$t5 = C4545::f4545($l1, $l3);
$l8 = $t5;
$l9 = ($l2 + 376) & 0xFFFFFFFF;
C3965::f3965($l9, $l4, $l1);
$t6 = $l2 + 312; $t7 = 0; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$t8 = $l2 + 304; $t9 = 0; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
__st64($__astroCompiler_M, $t8, $t9);
$t10 = $l2 + 556; $t11 = $l1; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l2 + 372; $t13 = $l3; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l2 + 352; $t15 = 4; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
$t16 = $l2 + 344; $t17 = 0; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
__st64($__astroCompiler_M, $t16, $t17);
$t18 = $l2 + 336; $t19 = 17179869184; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
__st64($__astroCompiler_M, $t18, $t19);
$t20 = $l2 + 324; $t21 = $l6; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l2 + 320; $t23 = $l5; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$l3 = 0;
$t24 = $l2 + 328; $t25 = 0; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l2 + 569; $t27 = $l8; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255);
$t28 = $l2 + 564; $t29 = 0; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l2 + 568; $t31 = (int)((($l1 & 255) !== 0)); if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255);
$t32 = $l2 + 560; $t33 = $l4; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l2 + 368; $t35 = 0; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l2 + 360; $t37 = 17179869184; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
__st64($__astroCompiler_M, $t36, $t37);
C4541::f4541(($l2 + 580) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF);
$t38 = $l2 + 328; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l4 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = $l2 + 328; $t40 = 0; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$l1 = ($l2 + 336) & 0xFFFFFFFF;
do {
$t41 = ($l4 === 0);
if ($t41) { break 1; }
$t42 = $l2 + 332; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l3 = unpack('V', $__astroCompiler_M, $t42)[1];
$t43 = $l2 + 860; $t44 = $l3; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l2 + 856; $t46 = $l4; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroCompiler_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroCompiler_M[$t45 + 3] = chr(($t46 >> 24) & 255);
C3997::f3997($l1, $l3);
do {
do {
$t47 = $l2 + 176; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$t48 = ((unpack('V', $__astroCompiler_M, $t47)[1]) === 0);
if ($t48) { break 1; }
$t49 = $l2 + 312; if ($t49 < 0 || $t49 + 1 > $__astroCompiler_N) __oob($t49);
$t50 = ord($__astroCompiler_M[$t49]);
if ($t50) { break 1; }
$t51 = $l2 + 560; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
C6265::f6265(($l2 + 580) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t51)[1]);
$t52 = $l2 + 556; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$t53 = $l2 + 672; $t54 = unpack('V', $__astroCompiler_M, $t52)[1]; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255); $__astroCompiler_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroCompiler_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroCompiler_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l2 + 320; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
$t56 = $l2 + 588; $t57 = unpack('P', $__astroCompiler_M, $t55)[1]; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
__st64($__astroCompiler_M, $t56, $t57);
C306::f306(($l2 + 856) & 0xFFFFFFFF);
break 2;
} while (false);
C3954::f3954(($l2 + 16) & 0xFFFFFFFF, $l4);
$t58 = $l2 + 560; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
C6265::f6265(($l2 + 580) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t58)[1]);
$t59 = $l2 + 556; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$t60 = $l2 + 672; $t61 = unpack('V', $__astroCompiler_M, $t59)[1]; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l2 + 320; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
$t63 = $l2 + 588; $t64 = unpack('P', $__astroCompiler_M, $t62)[1]; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
__st64($__astroCompiler_M, $t63, $t64);
} while (false);
$l3 = 1;
} while (false);
C4546::f4546(($l2 + 16) & 0xFFFFFFFF);
do {
$t65 = C4543::f4543(($l2 + 16) & 0xFFFFFFFF);
$l4 = $t65;
$t66 = ($l4 === 0);
if ($t66) { break 1; }
C933::f933(($l2 + 168) & 0xFFFFFFFF);
C933::f933($l1);
C3954::f3954(($l2 + 16) & 0xFFFFFFFF, $l4);
$l3 = 1;
} while (false);
$l8 = 0;
$t67 = $l2 + 684; $t68 = 0; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255); $__astroCompiler_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroCompiler_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroCompiler_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l2 + 676; $t70 = 17179869184; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
__st64($__astroCompiler_M, $t69, $t70);
do {
do {
$t71 = $l2 + 176; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$t72 = unpack('V', $__astroCompiler_M, $t71)[1];
if ($t72) { break 1; }
$t73 = $l2 + 344; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$t74 = ((unpack('V', $__astroCompiler_M, $t73)[1]) === 0);
if ($t74) { break 2; }
} while (false);
$t75 = C4539::f4539(($l2 + 16) & 0xFFFFFFFF);
$l5 = $t75;
$t76 = ($l5 === 0);
if ($t76) { break 1; }
do {
$t77 = $l2 + 684; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$l4 = unpack('V', $__astroCompiler_M, $t77)[1];
$t78 = $l2 + 676; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$t79 = ($l4 !== (unpack('V', $__astroCompiler_M, $t78)[1]));
if ($t79) { break 1; }
C4558::f4558(($l2 + 676) & 0xFFFFFFFF);
} while (false);
$t80 = $l2 + 680; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$t81 = (((unpack('V', $__astroCompiler_M, $t80)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t82 = $l5; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255); $__astroCompiler_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroCompiler_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroCompiler_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$l8 = 1;
$t83 = $l2 + 684; $t84 = ($l4 + 1) & 0xFFFFFFFF; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
} while (false);
$l10 = ($l2 + 168) & 0xFFFFFFFF;
__copy($__astroCompiler_M, ($l2 + 856) & 0xFFFFFFFF, $l9, 180);
C3966::f3966(($l2 + 704) & 0xFFFFFFFF, ($l2 + 856) & 0xFFFFFFFF);
$t85 = $l2 + 840; if ($t85 < 0 || $t85 + 1 > $__astroCompiler_N) __oob($t85);
$l9 = ord($__astroCompiler_M[$t85]);
$t86 = $l2 + 852; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$t87 = $l2 + 696; $t88 = unpack('V', $__astroCompiler_M, $t86)[1]; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$__astroCompiler_M[$t87] = chr($t88 & 255); $__astroCompiler_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroCompiler_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroCompiler_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = $l2 + 844; if ($t89 < 0 || $t89 + 8 > $__astroCompiler_N) __oob($t89);
$t90 = $l2 + 688; $t91 = unpack('P', $__astroCompiler_M, $t89)[1]; if ($t90 < 0 || $t90 + 8 > $__astroCompiler_N) __oob($t90);
__st64($__astroCompiler_M, $t90, $t91);
$l6 = 1;
do {
$t92 = $l2 + 684; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$t93 = ((unpack('V', $__astroCompiler_M, $t92)[1]) === 1);
if ($t93) { break 1; }
$t94 = $l2 + 344; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$t95 = $l2 + 176; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$t96 = $l2 + 696; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
C4552::f4552(($l2 + 676) & 0xFFFFFFFF, ((((unpack('V', $__astroCompiler_M, $t94)[1]) + (unpack('V', $__astroCompiler_M, $t95)[1])) & 0xFFFFFFFF) + (unpack('V', $__astroCompiler_M, $t96)[1])) & 0xFFFFFFFF);
C934::f934(($l2 + 676) & 0xFFFFFFFF, $l10);
C934::f934(($l2 + 676) & 0xFFFFFFFF, $l1);
C934::f934(($l2 + 676) & 0xFFFFFFFF, ($l2 + 688) & 0xFFFFFFFF);
} while (false);
$t97 = $l2 + 204; if ($t97 < 0 || $t97 + 8 > $__astroCompiler_N) __oob($t97);
$l13 = unpack('P', $__astroCompiler_M, $t97)[1];
$t98 = $l2 + 204; $t99 = 17179869184; if ($t98 < 0 || $t98 + 8 > $__astroCompiler_N) __oob($t98);
__st64($__astroCompiler_M, $t98, $t99);
$t100 = $l2 + 212; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$l4 = unpack('V', $__astroCompiler_M, $t100)[1];
$t101 = $l2 + 212; $t102 = 0; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$__astroCompiler_M[$t101] = chr($t102 & 255); $__astroCompiler_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroCompiler_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroCompiler_M[$t101 + 3] = chr(($t102 >> 24) & 255);
$t103 = $l2 + 864; $t104 = $l4; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$__astroCompiler_M[$t103] = chr($t104 & 255); $__astroCompiler_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroCompiler_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroCompiler_M[$t103 + 3] = chr(($t104 >> 24) & 255);
$t105 = $l2 + 856; $t106 = $l13; if ($t105 < 0 || $t105 + 8 > $__astroCompiler_N) __oob($t105);
__st64($__astroCompiler_M, $t105, $t106);
C4554::f4554(($l2 + 8) & 0xFFFFFFFF, ($l2 + 856) & 0xFFFFFFFF);
$t107 = $l2 + 12; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$l11 = unpack('V', $__astroCompiler_M, $t107)[1];
$t108 = $l2 + 8; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$l12 = unpack('V', $__astroCompiler_M, $t108)[1];
do {
$t109 = $l2 + 672; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$l4 = unpack('V', $__astroCompiler_M, $t109)[1];
$t110 = C7113::f7113($l4);
$t111 = ($t110 === 0);
if ($t111) { break 1; }
$l4 = $l4 & 4294902015;
$l6 = 1;
do {
$t112 = $l9 & 1;
if ($t112) { break 1; }
$t113 = $l2 + 672; $t114 = $l4; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$__astroCompiler_M[$t113] = chr($t114 & 255); $__astroCompiler_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroCompiler_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroCompiler_M[$t113 + 3] = chr(($t114 >> 24) & 255);
$t115 = $l2 + 356; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$l5 = unpack('V', $__astroCompiler_M, $t115)[1];
$t116 = $l2 + 352; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$l4 = unpack('V', $__astroCompiler_M, $t116)[1];
$t117 = $l2 + 348; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$t118 = $l2 + 864; $t119 = unpack('V', $__astroCompiler_M, $t117)[1]; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$__astroCompiler_M[$t118] = chr($t119 & 255); $__astroCompiler_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroCompiler_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroCompiler_M[$t118 + 3] = chr(($t119 >> 24) & 255);
$t120 = $l2 + 856; $t121 = $l4; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$__astroCompiler_M[$t120] = chr($t121 & 255); $__astroCompiler_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroCompiler_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroCompiler_M[$t120 + 3] = chr(($t121 >> 24) & 255);
$t122 = $l2 + 868; $t123 = ($l4 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$__astroCompiler_M[$t122] = chr($t123 & 255); $__astroCompiler_M[$t122 + 1] = chr(($t123 >> 8) & 255); $__astroCompiler_M[$t122 + 2] = chr(($t123 >> 16) & 255); $__astroCompiler_M[$t122 + 3] = chr(($t123 >> 24) & 255);
$t124 = $l2 + 860; $t125 = $l4; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$__astroCompiler_M[$t124] = chr($t125 & 255); $__astroCompiler_M[$t124 + 1] = chr(($t125 >> 8) & 255); $__astroCompiler_M[$t124 + 2] = chr(($t125 >> 16) & 255); $__astroCompiler_M[$t124 + 3] = chr(($t125 >> 24) & 255);
C3931::f3931(($l2 + 676) & 0xFFFFFFFF, ($l2 + 856) & 0xFFFFFFFF);
$l6 = 0;
break 2;
} while (false);
$t126 = $l2 + 672; $t127 = $l4 | 256; if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
$__astroCompiler_M[$t126] = chr($t127 & 255); $__astroCompiler_M[$t126 + 1] = chr(($t127 >> 8) & 255); $__astroCompiler_M[$t126 + 2] = chr(($t127 >> 16) & 255); $__astroCompiler_M[$t126 + 3] = chr(($t127 >> 24) & 255);
C934::f934(($l2 + 676) & 0xFFFFFFFF, ($l2 + 180) & 0xFFFFFFFF);
} while (false);
$l4 = ($l2 + 841) & 0xFFFFFFFF;
$l5 = ($l2 + 204) & 0xFFFFFFFF;
do {
do {
$t128 = $l3;
if ($t128) { break 1; }
C3991::f3991(($l2 + 856) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF);
break 2;
} while (false);
$t129 = $l2 + 560; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
$t130 = $l2 + 868; $t131 = unpack('V', $__astroCompiler_M, $t129)[1]; if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
$__astroCompiler_M[$t130] = chr($t131 & 255); $__astroCompiler_M[$t130 + 1] = chr(($t131 >> 8) & 255); $__astroCompiler_M[$t130 + 2] = chr(($t131 >> 16) & 255); $__astroCompiler_M[$t130 + 3] = chr(($t131 >> 24) & 255);
$t132 = $l2 + 864; $t133 = 0; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$__astroCompiler_M[$t132] = chr($t133 & 255); $__astroCompiler_M[$t132 + 1] = chr(($t133 >> 8) & 255); $__astroCompiler_M[$t132 + 2] = chr(($t133 >> 16) & 255); $__astroCompiler_M[$t132 + 3] = chr(($t133 >> 24) & 255);
$t134 = $l2 + 856; $t135 = 16; if ($t134 < 0 || $t134 + 8 > $__astroCompiler_N) __oob($t134);
__st64($__astroCompiler_M, $t134, $t135);
} while (false);
$t136 = $l2 + 684; if ($t136 < 0 || $t136 + 4 > $__astroCompiler_N) __oob($t136);
$t137 = $l0 + 8; $t138 = unpack('V', $__astroCompiler_M, $t136)[1]; if ($t137 < 0 || $t137 + 4 > $__astroCompiler_N) __oob($t137);
$__astroCompiler_M[$t137] = chr($t138 & 255); $__astroCompiler_M[$t137 + 1] = chr(($t138 >> 8) & 255); $__astroCompiler_M[$t137 + 2] = chr(($t138 >> 16) & 255); $__astroCompiler_M[$t137 + 3] = chr(($t138 >> 24) & 255);
$t139 = $l2 + 676; if ($t139 < 0 || $t139 + 8 > $__astroCompiler_N) __oob($t139);
$t140 = $l0; $t141 = unpack('P', $__astroCompiler_M, $t139)[1]; if ($t140 < 0 || $t140 + 8 > $__astroCompiler_N) __oob($t140);
__st64($__astroCompiler_M, $t140, $t141);
__copy($__astroCompiler_M, ($l0 + 152) & 0xFFFFFFFF, ($l2 + 580) & 0xFFFFFFFF, 96);
__copy($__astroCompiler_M, ($l0 + 12) & 0xFFFFFFFF, ($l2 + 704) & 0xFFFFFFFF, 136);
$t142 = $l0 + 148; $t143 = $l9; if ($t142 < 0 || $t142 + 1 > $__astroCompiler_N) __oob($t142);
$__astroCompiler_M[$t142] = chr($t143 & 255);
$t144 = $l0 + 252; $t145 = $l11; if ($t144 < 0 || $t144 + 4 > $__astroCompiler_N) __oob($t144);
$__astroCompiler_M[$t144] = chr($t145 & 255); $__astroCompiler_M[$t144 + 1] = chr(($t145 >> 8) & 255); $__astroCompiler_M[$t144 + 2] = chr(($t145 >> 16) & 255); $__astroCompiler_M[$t144 + 3] = chr(($t145 >> 24) & 255);
$t146 = $l0 + 248; $t147 = $l12; if ($t146 < 0 || $t146 + 4 > $__astroCompiler_N) __oob($t146);
$__astroCompiler_M[$t146] = chr($t147 & 255); $__astroCompiler_M[$t146 + 1] = chr(($t147 >> 8) & 255); $__astroCompiler_M[$t146 + 2] = chr(($t147 >> 16) & 255); $__astroCompiler_M[$t146 + 3] = chr(($t147 >> 24) & 255);
$t148 = $l0 + 273; $t149 = $l8; if ($t148 < 0 || $t148 + 1 > $__astroCompiler_N) __oob($t148);
$__astroCompiler_M[$t148] = chr($t149 & 255);
$t150 = $l0 + 272; $t151 = $l3; if ($t150 < 0 || $t150 + 1 > $__astroCompiler_N) __oob($t150);
$__astroCompiler_M[$t150] = chr($t151 & 255);
$t152 = $l4; if ($t152 < 0 || $t152 + 2 > $__astroCompiler_N) __oob($t152);
$t153 = $l0 + 149; $t154 = (ord($__astroCompiler_M[$t152]) | (ord($__astroCompiler_M[$t152 + 1]) << 8)); if ($t153 < 0 || $t153 + 2 > $__astroCompiler_N) __oob($t153);
$__astroCompiler_M[$t153] = chr($t154 & 255); $__astroCompiler_M[$t153 + 1] = chr(($t154 >> 8) & 255);
$t155 = $l4 + 2; if ($t155 < 0 || $t155 + 1 > $__astroCompiler_N) __oob($t155);
$t156 = $l0 + 151; $t157 = ord($__astroCompiler_M[$t155]); if ($t156 < 0 || $t156 + 1 > $__astroCompiler_N) __oob($t156);
$__astroCompiler_M[$t156] = chr($t157 & 255);
$t158 = $l2 + 856; if ($t158 < 0 || $t158 + 8 > $__astroCompiler_N) __oob($t158);
$t159 = $l0 + 256; $t160 = unpack('P', $__astroCompiler_M, $t158)[1]; if ($t159 < 0 || $t159 + 8 > $__astroCompiler_N) __oob($t159);
__st64($__astroCompiler_M, $t159, $t160);
$t161 = $l2 + 864; if ($t161 < 0 || $t161 + 8 > $__astroCompiler_N) __oob($t161);
$t162 = $l0 + 264; $t163 = unpack('P', $__astroCompiler_M, $t161)[1]; if ($t162 < 0 || $t162 + 8 > $__astroCompiler_N) __oob($t162);
__st64($__astroCompiler_M, $t162, $t163);
C289::f289(($l2 + 688) & 0xFFFFFFFF);
C289::f289($l10);
C289::f289(($l2 + 180) & 0xFFFFFFFF);
C299::f299(($l2 + 192) & 0xFFFFFFFF);
C4679::f4679($l5);
C899::f899($l5);
C3768::f3768(($l2 + 16) & 0xFFFFFFFF);
C3768::f3768(($l2 + 32) & 0xFFFFFFFF);
do {
$t164 = $l2 + 152; if ($t164 < 0 || $t164 + 4 > $__astroCompiler_N) __oob($t164);
$t165 = ((unpack('V', $__astroCompiler_M, $t164)[1]) !== 1);
if ($t165) { break 1; }
$t166 = $l2 + 160; if ($t166 < 0 || $t166 + 4 > $__astroCompiler_N) __oob($t166);
$l0 = unpack('V', $__astroCompiler_M, $t166)[1];
$t167 = ($l0 === 0);
if ($t167) { break 1; }
$t168 = $l2 + 156; if ($t168 < 0 || $t168 + 4 > $__astroCompiler_N) __oob($t168);
C157::f157(unpack('V', $__astroCompiler_M, $t168)[1], 1, $l0);
} while (false);
C289::f289($l1);
do {
$t169 = ($l6 === 0);
if ($t169) { break 1; }
C289::f289(($l2 + 348) & 0xFFFFFFFF);
} while (false);
$l0 = ($l2 + 360) & 0xFFFFFFFF;
do {
$t170 = $l2 + 328; if ($t170 < 0 || $t170 + 4 > $__astroCompiler_N) __oob($t170);
$t171 = ((unpack('V', $__astroCompiler_M, $t170)[1]) === 0);
if ($t171) { break 1; }
C306::f306(($l2 + 328) & 0xFFFFFFFF);
} while (false);
C6943::f6943(($l2 + 252) & 0xFFFFFFFF);
C3767::f3767(($l2 + 268) & 0xFFFFFFFF);
C3768::f3768(($l2 + 284) & 0xFFFFFFFF);
C3769::f3769($l7);
C3770::f3770($l7);
C301::f301($l0);
$__astroCompiler_G0 = ($l2 + 1040) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
