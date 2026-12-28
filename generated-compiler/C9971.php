<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9971 {
public static function f9971($l0, $l1) {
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
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l2 = ($__astroCompiler_G0 - 208) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l2 + 8; $t1 = 4294967295; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2 + 32; $t3 = 4294967294; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l2 + 56; $t5 = 4294967294; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$l3 = ((($l2 + 172) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l4 = ($l2 + 180) & 0xFFFFFFFF;
$l5 = ((($l2 + 112) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l6 = ((($l2 + 76) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l7 = 255;
$l8 = 255;
$l9 = 255;
$l10 = 254;
$l11 = 255;
$l12 = 255;
$l13 = 255;
$l14 = 254;
$l15 = 255;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t6 = $l2 + 8; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = ((unpack('V', $__astroCompiler_M, $t6)[1]) !== 4294967295);
if ($t7) { break 1; }
C9093::f9093(($l2 + 172) & 0xFFFFFFFF, $l1);
do {
$t8 = $l2 + 172; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = ((unpack('V', $__astroCompiler_M, $t8)[1]) !== 4294967294);
if ($t9) { break 1; }
$t10 = $l3 + 16; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l2 + 128; $t12 = unpack('V', $__astroCompiler_M, $t10)[1]; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l3 + 8; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$t14 = $l2 + 120; $t15 = unpack('P', $__astroCompiler_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
$t16 = $l3; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
$t17 = $l2 + 112; $t18 = unpack('P', $__astroCompiler_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
__st64($__astroCompiler_M, $t17, $t18);
C9273::f9273(($l2 + 8) & 0xFFFFFFFF);
$t19 = $l2 + 128; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = $l2 + 24; $t21 = unpack('V', $__astroCompiler_M, $t19)[1]; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l2 + 120; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
$t23 = $l2 + 16; $t24 = unpack('P', $__astroCompiler_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
__st64($__astroCompiler_M, $t23, $t24);
$t25 = $l2 + 112; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
$t26 = $l2 + 8; $t27 = unpack('P', $__astroCompiler_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
__st64($__astroCompiler_M, $t26, $t27);
$t28 = $l2 + 172; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$t29 = ((unpack('V', $__astroCompiler_M, $t28)[1]) === 4294967294);
if ($t29) { continue 3; }
C9474::f9474(($l2 + 172) & 0xFFFFFFFF);
continue 3;
} while (false);
C9474::f9474(($l2 + 172) & 0xFFFFFFFF);
} while (false);
do {
$t30 = $l2 + 32; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l16 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = ($l16 !== 4294967294);
if ($t31) { break 1; }
$t32 = $l1 + 5; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$l17 = ord($__astroCompiler_M[$t32]);
$t33 = $l1; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l18 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l18 + 28; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l19 = unpack('V', $__astroCompiler_M, $t34)[1];
$t35 = $l18 + 24; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l20 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = $l18 + 20; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l18 = unpack('V', $__astroCompiler_M, $t36)[1];
C10015::f10015(($l2 + 172) & 0xFFFFFFFF, $l1);
do {
$t37 = $l2 + 172; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = ((unpack('V', $__astroCompiler_M, $t37)[1]) === 4294967294);
if ($t38) { break 1; }
$t39 = $l1 + 5; $t40 = $l17; if ($t39 < 0 || $t39 + 1 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255);
$t41 = $l1; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l17 = unpack('V', $__astroCompiler_M, $t41)[1];
$t42 = $l17 + 28; $t43 = $l19; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l17 + 24; $t45 = $l20; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l17 + 20; $t47 = $l18; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
} while (false);
__copy($__astroCompiler_M, ($l2 + 76) & 0xFFFFFFFF, ($l2 + 172) & 0xFFFFFFFF, 36);
do {
$t48 = $l2 + 76; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$t49 = ((unpack('V', $__astroCompiler_M, $t48)[1]) !== 4294967294);
if ($t49) { break 1; }
C9322::f9322(($l2 + 32) & 0xFFFFFFFF);
$t50 = $l6 + 16; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
$t51 = $l2 + 48; $t52 = unpack('P', $__astroCompiler_M, $t50)[1]; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
__st64($__astroCompiler_M, $t51, $t52);
$t53 = $l6 + 8; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
$t54 = $l2 + 40; $t55 = unpack('P', $__astroCompiler_M, $t53)[1]; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
__st64($__astroCompiler_M, $t54, $t55);
$t56 = $l6; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
$t57 = $l2 + 32; $t58 = unpack('P', $__astroCompiler_M, $t56)[1]; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
__st64($__astroCompiler_M, $t57, $t58);
$t59 = $l1 + 5; if ($t59 < 0 || $t59 + 1 > $__astroCompiler_N) __oob($t59);
$l17 = ord($__astroCompiler_M[$t59]);
$t60 = $l1; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$l18 = unpack('V', $__astroCompiler_M, $t60)[1];
$t61 = $l18 + 28; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$l19 = unpack('V', $__astroCompiler_M, $t61)[1];
$t62 = $l18 + 24; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$l20 = unpack('V', $__astroCompiler_M, $t62)[1];
$t63 = $l18 + 20; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$l16 = unpack('V', $__astroCompiler_M, $t63)[1];
C9203::f9203(($l2 + 112) & 0xFFFFFFFF, $l1, 47);
do {
do {
do {
$t64 = $l2 + 112; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$l18 = unpack('V', $__astroCompiler_M, $t64)[1];
$t65 = ($l18 === 4294967295);
if ($t65) { break 1; }
$t66 = $l5 + 16; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$t67 = $l4 + 16; $t68 = unpack('V', $__astroCompiler_M, $t66)[1]; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255); $__astroCompiler_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroCompiler_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroCompiler_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l5 + 8; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
$t70 = $l4 + 8; $t71 = unpack('P', $__astroCompiler_M, $t69)[1]; if ($t70 < 0 || $t70 + 8 > $__astroCompiler_N) __oob($t70);
__st64($__astroCompiler_M, $t70, $t71);
$t72 = $l5; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
$t73 = $l4; $t74 = unpack('P', $__astroCompiler_M, $t72)[1]; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
__st64($__astroCompiler_M, $t73, $t74);
$t75 = $l2 + 136; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
$t76 = $l2 + 200; $t77 = unpack('P', $__astroCompiler_M, $t75)[1]; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
__st64($__astroCompiler_M, $t76, $t77);
$t78 = $l2 + 176; $t79 = $l18; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255); $__astroCompiler_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroCompiler_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroCompiler_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l2 + 172; $t81 = 4294967295; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$__astroCompiler_M[$t80] = chr($t81 & 255); $__astroCompiler_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroCompiler_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroCompiler_M[$t80 + 3] = chr(($t81 >> 24) & 255);
break 2;
} while (false);
C9949::f9949(($l2 + 172) & 0xFFFFFFFF, $l1);
$t82 = $l2 + 172; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$t83 = ((unpack('V', $__astroCompiler_M, $t82)[1]) === 4294967294);
if ($t83) { break 2; }
} while (false);
$t84 = $l1 + 5; $t85 = $l17; if ($t84 < 0 || $t84 + 1 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255);
$t86 = $l1; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$l18 = unpack('V', $__astroCompiler_M, $t86)[1];
$t87 = $l18 + 28; $t88 = $l19; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$__astroCompiler_M[$t87] = chr($t88 & 255); $__astroCompiler_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroCompiler_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroCompiler_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = $l18 + 24; $t90 = $l20; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255); $__astroCompiler_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroCompiler_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroCompiler_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l18 + 20; $t92 = $l16; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255); $__astroCompiler_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroCompiler_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroCompiler_M[$t91 + 3] = chr(($t92 >> 24) & 255);
} while (false);
__copy($__astroCompiler_M, ($l2 + 112) & 0xFFFFFFFF, ($l2 + 172) & 0xFFFFFFFF, 36);
C10452::f10452(($l2 + 172) & 0xFFFFFFFF, ($l2 + 112) & 0xFFFFFFFF);
C9291::f9291(($l2 + 56) & 0xFFFFFFFF);
$t93 = $l2 + 180; if ($t93 < 0 || $t93 + 8 > $__astroCompiler_N) __oob($t93);
$t94 = $l2 + 64; $t95 = unpack('P', $__astroCompiler_M, $t93)[1]; if ($t94 < 0 || $t94 + 8 > $__astroCompiler_N) __oob($t94);
__st64($__astroCompiler_M, $t94, $t95);
$t96 = $l2 + 172; if ($t96 < 0 || $t96 + 8 > $__astroCompiler_N) __oob($t96);
$t97 = $l2 + 56; $t98 = unpack('P', $__astroCompiler_M, $t96)[1]; if ($t97 < 0 || $t97 + 8 > $__astroCompiler_N) __oob($t97);
__st64($__astroCompiler_M, $t97, $t98);
continue 3;
} while (false);
C9379::f9379(($l2 + 76) & 0xFFFFFFFF);
} while (false);
do {
$t99 = (($l11 & 255) !== 255);
if ($t99) { break 1; }
C9050::f9050(($l2 + 172) & 0xFFFFFFFF, $l1);
do {
$t100 = $l2 + 172; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$t101 = ((unpack('V', $__astroCompiler_M, $t100)[1]) !== 4294967294);
if ($t101) { break 1; }
$t102 = $l2 + 177; if ($t102 < 0 || $t102 + 1 > $__astroCompiler_N) __oob($t102);
$l21 = ord($__astroCompiler_M[$t102]);
$t103 = $l2 + 176; if ($t103 < 0 || $t103 + 1 > $__astroCompiler_N) __oob($t103);
$l11 = ord($__astroCompiler_M[$t103]);
C7435::f7435(($l2 + 172) & 0xFFFFFFFF);
$l15 = $l11;
continue 3;
} while (false);
C7435::f7435(($l2 + 172) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t104 = (($l9 & 255) !== 255);
if ($t104) { break 1; }
C9071::f9071(($l2 + 172) & 0xFFFFFFFF, $l1);
$t105 = $l2 + 172; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$t106 = ((unpack('V', $__astroCompiler_M, $t105)[1]) === 4294967294);
if ($t106) { break 2; }
C7435::f7435(($l2 + 172) & 0xFFFFFFFF);
} while (false);
do {
$t107 = (($l10 & 255) !== 254);
if ($t107) { break 1; }
$t108 = $l1 + 5; if ($t108 < 0 || $t108 + 1 > $__astroCompiler_N) __oob($t108);
$l17 = ord($__astroCompiler_M[$t108]);
$t109 = $l1; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$l18 = unpack('V', $__astroCompiler_M, $t109)[1];
$t110 = $l18 + 28; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$l19 = unpack('V', $__astroCompiler_M, $t110)[1];
$t111 = $l18 + 24; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$l20 = unpack('V', $__astroCompiler_M, $t111)[1];
$t112 = $l18 + 20; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$l18 = unpack('V', $__astroCompiler_M, $t112)[1];
C9973::f9973(($l2 + 172) & 0xFFFFFFFF, $l1);
do {
$t113 = $l2 + 172; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$t114 = ((unpack('V', $__astroCompiler_M, $t113)[1]) === 4294967294);
if ($t114) { break 1; }
$t115 = $l1 + 5; $t116 = $l17; if ($t115 < 0 || $t115 + 1 > $__astroCompiler_N) __oob($t115);
$__astroCompiler_M[$t115] = chr($t116 & 255);
$t117 = $l1; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$l17 = unpack('V', $__astroCompiler_M, $t117)[1];
$t118 = $l17 + 28; $t119 = $l19; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$__astroCompiler_M[$t118] = chr($t119 & 255); $__astroCompiler_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroCompiler_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroCompiler_M[$t118 + 3] = chr(($t119 >> 24) & 255);
$t120 = $l17 + 24; $t121 = $l20; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$__astroCompiler_M[$t120] = chr($t121 & 255); $__astroCompiler_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroCompiler_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroCompiler_M[$t120 + 3] = chr(($t121 >> 24) & 255);
$t122 = $l17 + 20; $t123 = $l18; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$__astroCompiler_M[$t122] = chr($t123 & 255); $__astroCompiler_M[$t122 + 1] = chr(($t123 >> 8) & 255); $__astroCompiler_M[$t122 + 2] = chr(($t123 >> 16) & 255); $__astroCompiler_M[$t122 + 3] = chr(($t123 >> 24) & 255);
} while (false);
__copy($__astroCompiler_M, ($l2 + 112) & 0xFFFFFFFF, ($l2 + 172) & 0xFFFFFFFF, 36);
do {
$t124 = $l2 + 112; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$t125 = ((unpack('V', $__astroCompiler_M, $t124)[1]) !== 4294967294);
if ($t125) { break 1; }
$t126 = $l2 + 116; if ($t126 < 0 || $t126 + 1 > $__astroCompiler_N) __oob($t126);
$l10 = ord($__astroCompiler_M[$t126]);
C7435::f7435(($l2 + 112) & 0xFFFFFFFF);
$l14 = $l10;
continue 5;
} while (false);
C7435::f7435(($l2 + 112) & 0xFFFFFFFF);
} while (false);
do {
$t127 = (($l8 & 255) !== 255);
if ($t127) { break 1; }
$t128 = $l1 + 5; if ($t128 < 0 || $t128 + 1 > $__astroCompiler_N) __oob($t128);
$l17 = ord($__astroCompiler_M[$t128]);
$t129 = $l1; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
$l18 = unpack('V', $__astroCompiler_M, $t129)[1];
$t130 = $l18 + 28; if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
$l19 = unpack('V', $__astroCompiler_M, $t130)[1];
$t131 = $l18 + 24; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$l20 = unpack('V', $__astroCompiler_M, $t131)[1];
$t132 = $l18 + 20; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$l18 = unpack('V', $__astroCompiler_M, $t132)[1];
C9965::f9965(($l2 + 172) & 0xFFFFFFFF, $l1);
do {
$t133 = $l2 + 172; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$t134 = ((unpack('V', $__astroCompiler_M, $t133)[1]) === 4294967294);
if ($t134) { break 1; }
$t135 = $l1 + 5; $t136 = $l17; if ($t135 < 0 || $t135 + 1 > $__astroCompiler_N) __oob($t135);
$__astroCompiler_M[$t135] = chr($t136 & 255);
$t137 = $l1; if ($t137 < 0 || $t137 + 4 > $__astroCompiler_N) __oob($t137);
$l17 = unpack('V', $__astroCompiler_M, $t137)[1];
$t138 = $l17 + 28; $t139 = $l19; if ($t138 < 0 || $t138 + 4 > $__astroCompiler_N) __oob($t138);
$__astroCompiler_M[$t138] = chr($t139 & 255); $__astroCompiler_M[$t138 + 1] = chr(($t139 >> 8) & 255); $__astroCompiler_M[$t138 + 2] = chr(($t139 >> 16) & 255); $__astroCompiler_M[$t138 + 3] = chr(($t139 >> 24) & 255);
$t140 = $l17 + 24; $t141 = $l20; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$__astroCompiler_M[$t140] = chr($t141 & 255); $__astroCompiler_M[$t140 + 1] = chr(($t141 >> 8) & 255); $__astroCompiler_M[$t140 + 2] = chr(($t141 >> 16) & 255); $__astroCompiler_M[$t140 + 3] = chr(($t141 >> 24) & 255);
$t142 = $l17 + 20; $t143 = $l18; if ($t142 < 0 || $t142 + 4 > $__astroCompiler_N) __oob($t142);
$__astroCompiler_M[$t142] = chr($t143 & 255); $__astroCompiler_M[$t142 + 1] = chr(($t143 >> 8) & 255); $__astroCompiler_M[$t142 + 2] = chr(($t143 >> 16) & 255); $__astroCompiler_M[$t142 + 3] = chr(($t143 >> 24) & 255);
} while (false);
__copy($__astroCompiler_M, ($l2 + 112) & 0xFFFFFFFF, ($l2 + 172) & 0xFFFFFFFF, 36);
$t144 = $l2 + 112; if ($t144 < 0 || $t144 + 4 > $__astroCompiler_N) __oob($t144);
$t145 = ((unpack('V', $__astroCompiler_M, $t144)[1]) === 4294967294);
if ($t145) { break 3; }
C7435::f7435(($l2 + 112) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
$t146 = (($l7 & 255) !== 255);
if ($t146) { break 1; }
$t147 = $l1 + 5; if ($t147 < 0 || $t147 + 1 > $__astroCompiler_N) __oob($t147);
$l17 = ord($__astroCompiler_M[$t147]);
$t148 = $l1; if ($t148 < 0 || $t148 + 4 > $__astroCompiler_N) __oob($t148);
$l18 = unpack('V', $__astroCompiler_M, $t148)[1];
$t149 = $l18 + 28; if ($t149 < 0 || $t149 + 4 > $__astroCompiler_N) __oob($t149);
$l19 = unpack('V', $__astroCompiler_M, $t149)[1];
$t150 = $l18 + 24; if ($t150 < 0 || $t150 + 4 > $__astroCompiler_N) __oob($t150);
$l20 = unpack('V', $__astroCompiler_M, $t150)[1];
$t151 = $l18 + 20; if ($t151 < 0 || $t151 + 4 > $__astroCompiler_N) __oob($t151);
$l18 = unpack('V', $__astroCompiler_M, $t151)[1];
C9975::f9975(($l2 + 172) & 0xFFFFFFFF, $l1);
do {
$t152 = $l2 + 172; if ($t152 < 0 || $t152 + 4 > $__astroCompiler_N) __oob($t152);
$t153 = ((unpack('V', $__astroCompiler_M, $t152)[1]) === 4294967294);
if ($t153) { break 1; }
$t154 = $l1 + 5; $t155 = $l17; if ($t154 < 0 || $t154 + 1 > $__astroCompiler_N) __oob($t154);
$__astroCompiler_M[$t154] = chr($t155 & 255);
$t156 = $l1; if ($t156 < 0 || $t156 + 4 > $__astroCompiler_N) __oob($t156);
$l17 = unpack('V', $__astroCompiler_M, $t156)[1];
$t157 = $l17 + 28; $t158 = $l19; if ($t157 < 0 || $t157 + 4 > $__astroCompiler_N) __oob($t157);
$__astroCompiler_M[$t157] = chr($t158 & 255); $__astroCompiler_M[$t157 + 1] = chr(($t158 >> 8) & 255); $__astroCompiler_M[$t157 + 2] = chr(($t158 >> 16) & 255); $__astroCompiler_M[$t157 + 3] = chr(($t158 >> 24) & 255);
$t159 = $l17 + 24; $t160 = $l20; if ($t159 < 0 || $t159 + 4 > $__astroCompiler_N) __oob($t159);
$__astroCompiler_M[$t159] = chr($t160 & 255); $__astroCompiler_M[$t159 + 1] = chr(($t160 >> 8) & 255); $__astroCompiler_M[$t159 + 2] = chr(($t160 >> 16) & 255); $__astroCompiler_M[$t159 + 3] = chr(($t160 >> 24) & 255);
$t161 = $l17 + 20; $t162 = $l18; if ($t161 < 0 || $t161 + 4 > $__astroCompiler_N) __oob($t161);
$__astroCompiler_M[$t161] = chr($t162 & 255); $__astroCompiler_M[$t161 + 1] = chr(($t162 >> 8) & 255); $__astroCompiler_M[$t161 + 2] = chr(($t162 >> 16) & 255); $__astroCompiler_M[$t161 + 3] = chr(($t162 >> 24) & 255);
} while (false);
__copy($__astroCompiler_M, ($l2 + 112) & 0xFFFFFFFF, ($l2 + 172) & 0xFFFFFFFF, 36);
$t163 = $l2 + 112; if ($t163 < 0 || $t163 + 4 > $__astroCompiler_N) __oob($t163);
$t164 = ((unpack('V', $__astroCompiler_M, $t163)[1]) === 4294967294);
if ($t164) { break 2; }
C7435::f7435(($l2 + 112) & 0xFFFFFFFF);
} while (false);
$t165 = $l2 + 8; if ($t165 < 0 || $t165 + 4 > $__astroCompiler_N) __oob($t165);
$l18 = unpack('V', $__astroCompiler_M, $t165)[1];
$t166 = ($l18 !== 4294967295);
if ($t166) { break 2; }
$l18 = 0;
break 3;
} while (false);
$t167 = $l2 + 116; if ($t167 < 0 || $t167 + 1 > $__astroCompiler_N) __oob($t167);
$l7 = ord($__astroCompiler_M[$t167]);
C7435::f7435(($l2 + 112) & 0xFFFFFFFF);
continue 5;
} while (false);
$t168 = $l2 + 20; if ($t168 < 0 || $t168 + 8 > $__astroCompiler_N) __oob($t168);
$t169 = $l2 + 160; $t170 = unpack('P', $__astroCompiler_M, $t168)[1]; if ($t169 < 0 || $t169 + 8 > $__astroCompiler_N) __oob($t169);
__st64($__astroCompiler_M, $t169, $t170);
$t171 = $l2 + 12; if ($t171 < 0 || $t171 + 8 > $__astroCompiler_N) __oob($t171);
$t172 = $l2 + 152; $t173 = unpack('P', $__astroCompiler_M, $t171)[1]; if ($t172 < 0 || $t172 + 8 > $__astroCompiler_N) __oob($t172);
__st64($__astroCompiler_M, $t172, $t173);
} while (false);
do {
do {
$t174 = ($l16 === 4294967294);
if ($t174) { break 1; }
$t175 = $l2 + 52; if ($t175 < 0 || $t175 + 4 > $__astroCompiler_N) __oob($t175);
$l6 = unpack('V', $__astroCompiler_M, $t175)[1];
$t176 = $l2 + 48; if ($t176 < 0 || $t176 + 4 > $__astroCompiler_N) __oob($t176);
$l4 = unpack('V', $__astroCompiler_M, $t176)[1];
$t177 = $l2 + 44; if ($t177 < 0 || $t177 + 4 > $__astroCompiler_N) __oob($t177);
$l5 = unpack('V', $__astroCompiler_M, $t177)[1];
$t178 = $l2 + 36; if ($t178 < 0 || $t178 + 8 > $__astroCompiler_N) __oob($t178);
$l22 = unpack('P', $__astroCompiler_M, $t178)[1];
break 2;
} while (false);
$l22 = 49;
$l5 = 52;
$l4 = 49;
$l6 = 0;
$l16 = 52;
} while (false);
do {
do {
$t179 = $l2 + 56; if ($t179 < 0 || $t179 + 4 > $__astroCompiler_N) __oob($t179);
$l1 = unpack('V', $__astroCompiler_M, $t179)[1];
$t180 = ($l1 === 4294967294);
if ($t180) { break 1; }
$t181 = $l2 + 68; if ($t181 < 0 || $t181 + 4 > $__astroCompiler_N) __oob($t181);
$l17 = unpack('V', $__astroCompiler_M, $t181)[1];
$t182 = $l2 + 64; if ($t182 < 0 || $t182 + 4 > $__astroCompiler_N) __oob($t182);
$l19 = unpack('V', $__astroCompiler_M, $t182)[1];
$t183 = $l2 + 60; if ($t183 < 0 || $t183 + 4 > $__astroCompiler_N) __oob($t183);
$l20 = unpack('V', $__astroCompiler_M, $t183)[1];
break 2;
} while (false);
$l1 = 4294967295;
$l19 = 4294967295;
} while (false);
$t184 = $l0; $t185 = $l18; if ($t184 < 0 || $t184 + 4 > $__astroCompiler_N) __oob($t184);
$__astroCompiler_M[$t184] = chr($t185 & 255); $__astroCompiler_M[$t184 + 1] = chr(($t185 >> 8) & 255); $__astroCompiler_M[$t184 + 2] = chr(($t185 >> 16) & 255); $__astroCompiler_M[$t184 + 3] = chr(($t185 >> 24) & 255);
$t186 = $l2 + 152; if ($t186 < 0 || $t186 + 8 > $__astroCompiler_N) __oob($t186);
$t187 = $l0 + 4; $t188 = unpack('P', $__astroCompiler_M, $t186)[1]; if ($t187 < 0 || $t187 + 8 > $__astroCompiler_N) __oob($t187);
__st64($__astroCompiler_M, $t187, $t188);
$t189 = $l2 + 160; if ($t189 < 0 || $t189 + 8 > $__astroCompiler_N) __oob($t189);
$t190 = $l0 + 12; $t191 = unpack('P', $__astroCompiler_M, $t189)[1]; if ($t190 < 0 || $t190 + 8 > $__astroCompiler_N) __oob($t190);
__st64($__astroCompiler_M, $t190, $t191);
$t192 = $l0 + 56; $t193 = $l17; if ($t192 < 0 || $t192 + 4 > $__astroCompiler_N) __oob($t192);
$__astroCompiler_M[$t192] = chr($t193 & 255); $__astroCompiler_M[$t192 + 1] = chr(($t193 >> 8) & 255); $__astroCompiler_M[$t192 + 2] = chr(($t193 >> 16) & 255); $__astroCompiler_M[$t192 + 3] = chr(($t193 >> 24) & 255);
$t194 = $l0 + 52; $t195 = $l19; if ($t194 < 0 || $t194 + 4 > $__astroCompiler_N) __oob($t194);
$__astroCompiler_M[$t194] = chr($t195 & 255); $__astroCompiler_M[$t194 + 1] = chr(($t195 >> 8) & 255); $__astroCompiler_M[$t194 + 2] = chr(($t195 >> 16) & 255); $__astroCompiler_M[$t194 + 3] = chr(($t195 >> 24) & 255);
$t196 = $l0 + 48; $t197 = $l20; if ($t196 < 0 || $t196 + 4 > $__astroCompiler_N) __oob($t196);
$__astroCompiler_M[$t196] = chr($t197 & 255); $__astroCompiler_M[$t196 + 1] = chr(($t197 >> 8) & 255); $__astroCompiler_M[$t196 + 2] = chr(($t197 >> 16) & 255); $__astroCompiler_M[$t196 + 3] = chr(($t197 >> 24) & 255);
$t198 = $l0 + 44; $t199 = $l1; if ($t198 < 0 || $t198 + 4 > $__astroCompiler_N) __oob($t198);
$__astroCompiler_M[$t198] = chr($t199 & 255); $__astroCompiler_M[$t198 + 1] = chr(($t199 >> 8) & 255); $__astroCompiler_M[$t198 + 2] = chr(($t199 >> 16) & 255); $__astroCompiler_M[$t198 + 3] = chr(($t199 >> 24) & 255);
$t200 = $l0 + 40; $t201 = $l6; if ($t200 < 0 || $t200 + 4 > $__astroCompiler_N) __oob($t200);
$__astroCompiler_M[$t200] = chr($t201 & 255); $__astroCompiler_M[$t200 + 1] = chr(($t201 >> 8) & 255); $__astroCompiler_M[$t200 + 2] = chr(($t201 >> 16) & 255); $__astroCompiler_M[$t200 + 3] = chr(($t201 >> 24) & 255);
$t202 = $l0 + 36; $t203 = $l4; if ($t202 < 0 || $t202 + 4 > $__astroCompiler_N) __oob($t202);
$__astroCompiler_M[$t202] = chr($t203 & 255); $__astroCompiler_M[$t202 + 1] = chr(($t203 >> 8) & 255); $__astroCompiler_M[$t202 + 2] = chr(($t203 >> 16) & 255); $__astroCompiler_M[$t202 + 3] = chr(($t203 >> 24) & 255);
$t204 = $l0 + 32; $t205 = $l5; if ($t204 < 0 || $t204 + 4 > $__astroCompiler_N) __oob($t204);
$__astroCompiler_M[$t204] = chr($t205 & 255); $__astroCompiler_M[$t204 + 1] = chr(($t205 >> 8) & 255); $__astroCompiler_M[$t204 + 2] = chr(($t205 >> 16) & 255); $__astroCompiler_M[$t204 + 3] = chr(($t205 >> 24) & 255);
$t206 = $l0 + 24; $t207 = $l22; if ($t206 < 0 || $t206 + 8 > $__astroCompiler_N) __oob($t206);
__st64($__astroCompiler_M, $t206, $t207);
$t208 = $l0 + 20; $t209 = $l16; if ($t208 < 0 || $t208 + 4 > $__astroCompiler_N) __oob($t208);
$__astroCompiler_M[$t208] = chr($t209 & 255); $__astroCompiler_M[$t208 + 1] = chr(($t209 >> 8) & 255); $__astroCompiler_M[$t208 + 2] = chr(($t209 >> 16) & 255); $__astroCompiler_M[$t208 + 3] = chr(($t209 >> 24) & 255);
$l1 = (int)((($l13 & 255) === 255));
$t210 = $l0 + 64; $t211 = ($l1) ? 0 : $l13; if ($t210 < 0 || $t210 + 1 > $__astroCompiler_N) __oob($t210);
$__astroCompiler_M[$t210] = chr($t211 & 255);
$t212 = $l0 + 63; $t213 = ((($l12 & 255) === 255)) ? 0 : $l12; if ($t212 < 0 || $t212 + 1 > $__astroCompiler_N) __oob($t212);
$__astroCompiler_M[$t212] = chr($t213 & 255);
$t214 = $l0 + 62; $t215 = ((($l7 & 255) === 255)) ? 2 : $l7; if ($t214 < 0 || $t214 + 1 > $__astroCompiler_N) __oob($t214);
$__astroCompiler_M[$t214] = chr($t215 & 255);
$l18 = (int)((($l15 & 255) === 255));
$t216 = $l0 + 61; $t217 = ($l18) ? 0 : $l21; if ($t216 < 0 || $t216 + 1 > $__astroCompiler_N) __oob($t216);
$__astroCompiler_M[$t216] = chr($t217 & 255);
$t218 = $l0 + 60; $t219 = ($l18) ? 0 : $l15; if ($t218 < 0 || $t218 + 1 > $__astroCompiler_N) __oob($t218);
$__astroCompiler_M[$t218] = chr($t219 & 255);
$l1 = ((($l10 & 255) !== 254)) ? $l14 : (($l1) ? $l14 : $l13);
$t220 = $l0 + 65; $t221 = ((($l1 & 255) === 254)) ? 0 : $l1; if ($t220 < 0 || $t220 + 1 > $__astroCompiler_N) __oob($t220);
$__astroCompiler_M[$t220] = chr($t221 & 255);
$__astroCompiler_G0 = ($l2 + 208) & 0xFFFFFFFF;
return;
} while (false);
$t222 = $l2 + 176; if ($t222 < 0 || $t222 + 1 > $__astroCompiler_N) __oob($t222);
$l9 = ord($__astroCompiler_M[$t222]);
C7435::f7435(($l2 + 172) & 0xFFFFFFFF);
$l13 = $l9;
continue 2;
} while (false);
$t223 = $l2 + 116; if ($t223 < 0 || $t223 + 1 > $__astroCompiler_N) __oob($t223);
$l8 = ord($__astroCompiler_M[$t223]);
C7435::f7435(($l2 + 112) & 0xFFFFFFFF);
$l12 = $l8;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
