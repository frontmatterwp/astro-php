<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10641 {
public static function f10641($l0, $l1) {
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
$l23 = 0.0;
$l24 = 0.0;
$l2 = ($__astroCompiler_G0 - 224) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = ((($l2 + 32) & 0xFFFFFFFF) + 5) & 0xFFFFFFFF;
$l4 = ((($l2 + 180) & 0xFFFFFFFF) + 5) & 0xFFFFFFFF;
$l5 = 0;
$l6 = 255;
$l7 = 2;
$l8 = 4294967295;
$l9 = 4294967295;
$l10 = 4294967295;
$l11 = 4294967295;
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t0 = $l1 + 5; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l12 = ord($__astroCompiler_M[$t0]);
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l13 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l13 + 28; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l14 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l13 + 24; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l15 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l13 + 20; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l16 = unpack('V', $__astroCompiler_M, $t4)[1];
C9176::f9176(($l2 + 180) & 0xFFFFFFFF, $l1, 1204329, 6);
do {
$t5 = $l2 + 180; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ((unpack('V', $__astroCompiler_M, $t5)[1]) === 4294967295);
if ($t6) { break 1; }
$t7 = $l1 + 5; $t8 = $l12; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255);
$t9 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l13 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l13 + 28; $t11 = $l14; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l13 + 24; $t13 = $l15; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l13 + 20; $t15 = $l16; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
$t16 = $l2 + 204; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
$t17 = $l2 + 56; $t18 = unpack('P', $__astroCompiler_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
__st64($__astroCompiler_M, $t17, $t18);
$t19 = $l2 + 196; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$t20 = $l2 + 48; $t21 = unpack('P', $__astroCompiler_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
$t22 = $l2 + 188; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
$t23 = $l2 + 40; $t24 = unpack('P', $__astroCompiler_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
__st64($__astroCompiler_M, $t23, $t24);
$t25 = $l2 + 180; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
$l20 = unpack('P', $__astroCompiler_M, $t25)[1];
$t26 = $l2 + 32; $t27 = $l20; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
__st64($__astroCompiler_M, $t26, $t27);
C7422::f7422(($l2 + 32) & 0xFFFFFFFF);
do {
do {
do {
$t28 = ((($l20 & 0xFFFFFFFF)) === 4294967295);
if ($t28) { break 1; }
do {
$t29 = ($l9 !== 4294967295);
if ($t29) { break 1; }
$t30 = $l1 + 5; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$l12 = ord($__astroCompiler_M[$t30]);
$t31 = $l1; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l13 = unpack('V', $__astroCompiler_M, $t31)[1];
$t32 = $l13 + 28; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l14 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = $l13 + 24; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l15 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l13 + 20; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l13 = unpack('V', $__astroCompiler_M, $t34)[1];
C10638::f10638(($l2 + 180) & 0xFFFFFFFF, $l1);
do {
$t35 = $l2 + 180; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$t36 = ((unpack('V', $__astroCompiler_M, $t35)[1]) === 4294967294);
if ($t36) { break 1; }
$t37 = $l1 + 5; $t38 = $l12; if ($t37 < 0 || $t37 + 1 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255);
$t39 = $l1; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l12 = unpack('V', $__astroCompiler_M, $t39)[1];
$t40 = $l12 + 28; $t41 = $l14; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l12 + 24; $t43 = $l15; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l12 + 20; $t45 = $l13; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
} while (false);
__copy($__astroCompiler_M, ($l2 + 32) & 0xFFFFFFFF, ($l2 + 180) & 0xFFFFFFFF, 36);
do {
$t46 = $l2 + 32; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$t47 = ((unpack('V', $__astroCompiler_M, $t46)[1]) !== 4294967294);
if ($t47) { break 1; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$t48 = $l2 + 40; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l23 = unpack('g', $__astroCompiler_M, $t48)[1];
$t49 = $l2 + 36; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l9 = unpack('V', $__astroCompiler_M, $t49)[1];
C7435::f7435(($l2 + 32) & 0xFFFFFFFF);
$l11 = $l9;
continue 6;
} while (false);
C7435::f7435(($l2 + 32) & 0xFFFFFFFF);
} while (false);
do {
$t50 = ($l8 !== 4294967295);
if ($t50) { break 1; }
C9052::f9052(($l2 + 180) & 0xFFFFFFFF, $l1);
do {
$t51 = $l2 + 180; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$t52 = ((unpack('V', $__astroCompiler_M, $t51)[1]) !== 4294967294);
if ($t52) { break 1; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$t53 = $l2 + 188; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l24 = unpack('g', $__astroCompiler_M, $t53)[1];
$t54 = $l2 + 184; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l8 = unpack('V', $__astroCompiler_M, $t54)[1];
C7435::f7435(($l2 + 180) & 0xFFFFFFFF);
$l10 = $l8;
continue 6;
} while (false);
C7435::f7435(($l2 + 180) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
$t55 = (($l6 & 255) !== 255);
if ($t55) { break 1; }
$t56 = $l1 + 5; if ($t56 < 0 || $t56 + 1 > $__astroCompiler_N) __oob($t56);
$l16 = ord($__astroCompiler_M[$t56]);
$t57 = $l1; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$l13 = unpack('V', $__astroCompiler_M, $t57)[1];
$t58 = $l13 + 28; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$l17 = unpack('V', $__astroCompiler_M, $t58)[1];
$t59 = $l13 + 24; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$l18 = unpack('V', $__astroCompiler_M, $t59)[1];
$t60 = $l13 + 20; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$l19 = unpack('V', $__astroCompiler_M, $t60)[1];
C10639::f10639(($l2 + 180) & 0xFFFFFFFF, $l1);
$t61 = $l2 + 184; if ($t61 < 0 || $t61 + 1 > $__astroCompiler_N) __oob($t61);
$l12 = ord($__astroCompiler_M[$t61]);
do {
do {
do {
$t62 = $l2 + 180; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$l13 = unpack('V', $__astroCompiler_M, $t62)[1];
$t63 = ($l13 === 4294967294);
if ($t63) { break 1; }
$t64 = $l4 + 15; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
$t65 = $l2 + 135; $t66 = unpack('P', $__astroCompiler_M, $t64)[1]; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
__st64($__astroCompiler_M, $t65, $t66);
$t67 = $l4 + 8; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
$t68 = $l2 + 128; $t69 = unpack('P', $__astroCompiler_M, $t67)[1]; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
__st64($__astroCompiler_M, $t68, $t69);
$t70 = $l4; if ($t70 < 0 || $t70 + 8 > $__astroCompiler_N) __oob($t70);
$t71 = $l2 + 120; $t72 = unpack('P', $__astroCompiler_M, $t70)[1]; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
__st64($__astroCompiler_M, $t71, $t72);
$t73 = $l2 + 208; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$l14 = unpack('V', $__astroCompiler_M, $t73)[1];
$t74 = $l2 + 212; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$l15 = unpack('V', $__astroCompiler_M, $t74)[1];
break 2;
} while (false);
$l13 = 4294967294;
$t75 = (($l12 & 255) < 2);
if ($t75) { break 2; }
C7511::f7511(($l2 + 16) & 0xFFFFFFFF, $l1);
$l13 = 33;
$t76 = $l2 + 20; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$l15 = unpack('V', $__astroCompiler_M, $t76)[1];
$t77 = $l2 + 16; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$l14 = unpack('V', $__astroCompiler_M, $t77)[1];
} while (false);
$t78 = $l1 + 5; $t79 = $l16; if ($t78 < 0 || $t78 + 1 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255);
$t80 = $l1; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$l16 = unpack('V', $__astroCompiler_M, $t80)[1];
$t81 = $l16 + 28; $t82 = $l17; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255); $__astroCompiler_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroCompiler_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroCompiler_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l16 + 24; $t84 = $l18; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l16 + 20; $t86 = $l19; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255); $__astroCompiler_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroCompiler_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroCompiler_M[$t85 + 3] = chr(($t86 >> 24) & 255);
} while (false);
$t87 = $l2 + 120; if ($t87 < 0 || $t87 + 8 > $__astroCompiler_N) __oob($t87);
$t88 = $l3; $t89 = unpack('P', $__astroCompiler_M, $t87)[1]; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
__st64($__astroCompiler_M, $t88, $t89);
$t90 = $l2 + 128; if ($t90 < 0 || $t90 + 8 > $__astroCompiler_N) __oob($t90);
$t91 = $l3 + 8; $t92 = unpack('P', $__astroCompiler_M, $t90)[1]; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
__st64($__astroCompiler_M, $t91, $t92);
$t93 = $l2 + 135; if ($t93 < 0 || $t93 + 8 > $__astroCompiler_N) __oob($t93);
$t94 = $l3 + 15; $t95 = unpack('P', $__astroCompiler_M, $t93)[1]; if ($t94 < 0 || $t94 + 8 > $__astroCompiler_N) __oob($t94);
__st64($__astroCompiler_M, $t94, $t95);
$t96 = $l2 + 36; $t97 = $l12; if ($t96 < 0 || $t96 + 1 > $__astroCompiler_N) __oob($t96);
$__astroCompiler_M[$t96] = chr($t97 & 255);
$t98 = $l2 + 64; $t99 = $l15; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$__astroCompiler_M[$t98] = chr($t99 & 255); $__astroCompiler_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroCompiler_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroCompiler_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$t100 = $l2 + 60; $t101 = $l14; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$__astroCompiler_M[$t100] = chr($t101 & 255); $__astroCompiler_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroCompiler_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroCompiler_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l2 + 32; $t103 = $l13; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255); $__astroCompiler_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroCompiler_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroCompiler_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = ($l13 === 4294967294);
if ($t104) { break 2; }
C7435::f7435(($l2 + 32) & 0xFFFFFFFF);
} while (false);
$t105 = $l7 & 255;
if ($t105) { break 2; }
$l12 = 0;
break 3;
} while (false);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
C7435::f7435(($l2 + 32) & 0xFFFFFFFF);
$l6 = $l12;
continue 6;
} while (false);
C9054::f9054(($l2 + 180) & 0xFFFFFFFF, $l1);
$t106 = $l2 + 180; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$t107 = ((unpack('V', $__astroCompiler_M, $t106)[1]) === 4294967294);
if ($t107) { break 3; }
C7435::f7435(($l2 + 180) & 0xFFFFFFFF);
$l12 = 2;
} while (false);
C10635::f10635(($l2 + 180) & 0xFFFFFFFF, $l1);
$t108 = $l2 + 184; if ($t108 < 0 || $t108 + 8 > $__astroCompiler_N) __oob($t108);
$l20 = unpack('P', $__astroCompiler_M, $t108)[1];
do {
$t109 = $l2 + 180; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$l13 = unpack('V', $__astroCompiler_M, $t109)[1];
$t110 = ($l13 === 4294967294);
if ($t110) { break 1; }
$t111 = $l2 + 208; if ($t111 < 0 || $t111 + 8 > $__astroCompiler_N) __oob($t111);
$t112 = $l0 + 32; $t113 = unpack('P', $__astroCompiler_M, $t111)[1]; if ($t112 < 0 || $t112 + 8 > $__astroCompiler_N) __oob($t112);
__st64($__astroCompiler_M, $t112, $t113);
$t114 = $l2 + 200; if ($t114 < 0 || $t114 + 8 > $__astroCompiler_N) __oob($t114);
$t115 = $l0 + 24; $t116 = unpack('P', $__astroCompiler_M, $t114)[1]; if ($t115 < 0 || $t115 + 8 > $__astroCompiler_N) __oob($t115);
__st64($__astroCompiler_M, $t115, $t116);
$t117 = $l2 + 192; if ($t117 < 0 || $t117 + 8 > $__astroCompiler_N) __oob($t117);
$t118 = $l0 + 16; $t119 = unpack('P', $__astroCompiler_M, $t117)[1]; if ($t118 < 0 || $t118 + 8 > $__astroCompiler_N) __oob($t118);
__st64($__astroCompiler_M, $t118, $t119);
$t120 = $l0 + 8; $t121 = $l20; if ($t120 < 0 || $t120 + 8 > $__astroCompiler_N) __oob($t120);
__st64($__astroCompiler_M, $t120, $t121);
$t122 = $l0 + 4; $t123 = $l13; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$__astroCompiler_M[$t122] = chr($t123 & 255); $__astroCompiler_M[$t122 + 1] = chr(($t123 >> 8) & 255); $__astroCompiler_M[$t122 + 2] = chr(($t123 >> 16) & 255); $__astroCompiler_M[$t122 + 3] = chr(($t123 >> 24) & 255);
$t124 = $l0; $t125 = 4294967295; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$__astroCompiler_M[$t124] = chr($t125 & 255); $__astroCompiler_M[$t124 + 1] = chr(($t125 >> 8) & 255); $__astroCompiler_M[$t124 + 2] = chr(($t125 >> 16) & 255); $__astroCompiler_M[$t124 + 3] = chr(($t125 >> 24) & 255);
break 8;
} while (false);
$t126 = $l2 + 24; $t127 = $l20; if ($t126 < 0 || $t126 + 8 > $__astroCompiler_N) __oob($t126);
__st64($__astroCompiler_M, $t126, $t127);
$l13 = ($l20 & 0xFFFFFFFF);
do {
$t128 = (__s32($l5) > __s32(4));
if ($t128) { break 1; }
$t129 = ($l13 === 4294967295);
if ($t129) { break 4; }
$t130 = $l2 + 72; $t131 = $l20; if ($t130 < 0 || $t130 + 8 > $__astroCompiler_N) __oob($t130);
__st64($__astroCompiler_M, $t130, $t131);
$t132 = $l1 + 5; if ($t132 < 0 || $t132 + 1 > $__astroCompiler_N) __oob($t132);
$l5 = ord($__astroCompiler_M[$t132]);
$t133 = $l1; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$l13 = unpack('V', $__astroCompiler_M, $t133)[1];
$t134 = $l13 + 28; if ($t134 < 0 || $t134 + 4 > $__astroCompiler_N) __oob($t134);
$l14 = unpack('V', $__astroCompiler_M, $t134)[1];
$t135 = $l13 + 24; if ($t135 < 0 || $t135 + 4 > $__astroCompiler_N) __oob($t135);
$l15 = unpack('V', $__astroCompiler_M, $t135)[1];
$t136 = $l13 + 20; if ($t136 < 0 || $t136 + 4 > $__astroCompiler_N) __oob($t136);
$l16 = unpack('V', $__astroCompiler_M, $t136)[1];
C9203::f9203(($l2 + 148) & 0xFFFFFFFF, $l1, 47);
do {
$t137 = $l2 + 148; if ($t137 < 0 || $t137 + 4 > $__astroCompiler_N) __oob($t137);
$t138 = ((unpack('V', $__astroCompiler_M, $t137)[1]) === 4294967295);
if ($t138) { break 1; }
$t139 = $l1 + 5; $t140 = $l5; if ($t139 < 0 || $t139 + 1 > $__astroCompiler_N) __oob($t139);
$__astroCompiler_M[$t139] = chr($t140 & 255);
$t141 = $l1; if ($t141 < 0 || $t141 + 4 > $__astroCompiler_N) __oob($t141);
$l13 = unpack('V', $__astroCompiler_M, $t141)[1];
$t142 = $l13 + 28; $t143 = $l14; if ($t142 < 0 || $t142 + 4 > $__astroCompiler_N) __oob($t142);
$__astroCompiler_M[$t142] = chr($t143 & 255); $__astroCompiler_M[$t142 + 1] = chr(($t143 >> 8) & 255); $__astroCompiler_M[$t142 + 2] = chr(($t143 >> 16) & 255); $__astroCompiler_M[$t142 + 3] = chr(($t143 >> 24) & 255);
$t144 = $l13 + 24; $t145 = $l15; if ($t144 < 0 || $t144 + 4 > $__astroCompiler_N) __oob($t144);
$__astroCompiler_M[$t144] = chr($t145 & 255); $__astroCompiler_M[$t144 + 1] = chr(($t145 >> 8) & 255); $__astroCompiler_M[$t144 + 2] = chr(($t145 >> 16) & 255); $__astroCompiler_M[$t144 + 3] = chr(($t145 >> 24) & 255);
$t146 = $l13 + 20; $t147 = $l16; if ($t146 < 0 || $t146 + 4 > $__astroCompiler_N) __oob($t146);
$__astroCompiler_M[$t146] = chr($t147 & 255); $__astroCompiler_M[$t146 + 1] = chr(($t147 >> 8) & 255); $__astroCompiler_M[$t146 + 2] = chr(($t147 >> 16) & 255); $__astroCompiler_M[$t146 + 3] = chr(($t147 >> 24) & 255);
} while (false);
$t148 = $l2 + 148; if ($t148 < 0 || $t148 + 4 > $__astroCompiler_N) __oob($t148);
$l13 = unpack('V', $__astroCompiler_M, $t148)[1];
C7422::f7422(($l2 + 148) & 0xFFFFFFFF);
do {
$t149 = ($l13 === 4294967295);
if ($t149) { break 1; }
$t150 = $l2 + 80; $t151 = 4294967295; if ($t150 < 0 || $t150 + 4 > $__astroCompiler_N) __oob($t150);
$__astroCompiler_M[$t150] = chr($t151 & 255); $__astroCompiler_M[$t150 + 1] = chr(($t151 >> 8) & 255); $__astroCompiler_M[$t150 + 2] = chr(($t151 >> 16) & 255); $__astroCompiler_M[$t150 + 3] = chr(($t151 >> 24) & 255);
break 7;
} while (false);
C10640::f10640(($l2 + 180) & 0xFFFFFFFF, $l1);
$t152 = $l2 + 184; if ($t152 < 0 || $t152 + 8 > $__astroCompiler_N) __oob($t152);
$l21 = unpack('P', $__astroCompiler_M, $t152)[1];
do {
$t153 = $l2 + 180; if ($t153 < 0 || $t153 + 4 > $__astroCompiler_N) __oob($t153);
$l13 = unpack('V', $__astroCompiler_M, $t153)[1];
$t154 = ($l13 === 4294967294);
if ($t154) { break 1; }
$t155 = $l2 + 208; if ($t155 < 0 || $t155 + 8 > $__astroCompiler_N) __oob($t155);
$t156 = $l0 + 32; $t157 = unpack('P', $__astroCompiler_M, $t155)[1]; if ($t156 < 0 || $t156 + 8 > $__astroCompiler_N) __oob($t156);
__st64($__astroCompiler_M, $t156, $t157);
$t158 = $l2 + 200; if ($t158 < 0 || $t158 + 8 > $__astroCompiler_N) __oob($t158);
$t159 = $l0 + 24; $t160 = unpack('P', $__astroCompiler_M, $t158)[1]; if ($t159 < 0 || $t159 + 8 > $__astroCompiler_N) __oob($t159);
__st64($__astroCompiler_M, $t159, $t160);
$t161 = $l2 + 192; if ($t161 < 0 || $t161 + 8 > $__astroCompiler_N) __oob($t161);
$t162 = $l0 + 16; $t163 = unpack('P', $__astroCompiler_M, $t161)[1]; if ($t162 < 0 || $t162 + 8 > $__astroCompiler_N) __oob($t162);
__st64($__astroCompiler_M, $t162, $t163);
$t164 = $l0 + 8; $t165 = $l21; if ($t164 < 0 || $t164 + 8 > $__astroCompiler_N) __oob($t164);
__st64($__astroCompiler_M, $t164, $t165);
$t166 = $l0 + 4; $t167 = $l13; if ($t166 < 0 || $t166 + 4 > $__astroCompiler_N) __oob($t166);
$__astroCompiler_M[$t166] = chr($t167 & 255); $__astroCompiler_M[$t166 + 1] = chr(($t167 >> 8) & 255); $__astroCompiler_M[$t166 + 2] = chr(($t167 >> 16) & 255); $__astroCompiler_M[$t166 + 3] = chr(($t167 >> 24) & 255);
$t168 = $l0; $t169 = 4294967295; if ($t168 < 0 || $t168 + 4 > $__astroCompiler_N) __oob($t168);
$__astroCompiler_M[$t168] = chr($t169 & 255); $__astroCompiler_M[$t168 + 1] = chr(($t169 >> 8) & 255); $__astroCompiler_M[$t168 + 2] = chr(($t169 >> 16) & 255); $__astroCompiler_M[$t168 + 3] = chr(($t169 >> 24) & 255);
break 8;
} while (false);
$t170 = $l2 + 80; $t171 = $l21; if ($t170 < 0 || $t170 + 8 > $__astroCompiler_N) __oob($t170);
__st64($__astroCompiler_M, $t170, $t171);
break 6;
} while (false);
C7511::f7511($l2, $l1);
$t172 = $l2; if ($t172 < 0 || $t172 + 8 > $__astroCompiler_N) __oob($t172);
$t173 = $l0 + 32; $t174 = unpack('P', $__astroCompiler_M, $t172)[1]; if ($t173 < 0 || $t173 + 8 > $__astroCompiler_N) __oob($t173);
__st64($__astroCompiler_M, $t173, $t174);
$t175 = $l0; $t176 = 115964116991; if ($t175 < 0 || $t175 + 8 > $__astroCompiler_N) __oob($t175);
__st64($__astroCompiler_M, $t175, $t176);
$t177 = ($l13 === 4294967295);
if ($t177) { break 7; }
C9296::f9296(($l2 + 24) & 0xFFFFFFFF);
break 7;
} while (false);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 3;
} while (false);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$t178 = $l2 + 184; if ($t178 < 0 || $t178 + 1 > $__astroCompiler_N) __oob($t178);
$l22 = ord($__astroCompiler_M[$t178]);
C7435::f7435(($l2 + 180) & 0xFFFFFFFF);
$l7 = 0;
continue 2;
} while (false);
break;
}
C7511::f7511(($l2 + 8) & 0xFFFFFFFF, $l1);
$t179 = $l2 + 8; if ($t179 < 0 || $t179 + 8 > $__astroCompiler_N) __oob($t179);
$t180 = $l0 + 32; $t181 = unpack('P', $__astroCompiler_M, $t179)[1]; if ($t180 < 0 || $t180 + 8 > $__astroCompiler_N) __oob($t180);
__st64($__astroCompiler_M, $t180, $t181);
$t182 = $l0; $t183 = 115964116991; if ($t182 < 0 || $t182 + 8 > $__astroCompiler_N) __oob($t182);
__st64($__astroCompiler_M, $t182, $t183);
break 3;
} while (false);
C10457::f10457(($l2 + 32) & 0xFFFFFFFF);
$l5 = ($l2 + 184) & 0xFFFFFFFF;
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C9028::f9028($l1);
C9931::f9931(($l2 + 180) & 0xFFFFFFFF, $l1, 16, 0, $l2);
$t184 = $l2 + 180; if ($t184 < 0 || $t184 + 4 > $__astroCompiler_N) __oob($t184);
$l13 = unpack('V', $__astroCompiler_M, $t184)[1];
$t185 = ($l13 !== 4294967294);
if ($t185) { break 3; }
$t186 = $l2 + 184; if ($t186 < 0 || $t186 + 8 > $__astroCompiler_N) __oob($t186);
$t187 = $l2 + 216; $t188 = unpack('P', $__astroCompiler_M, $t186)[1]; if ($t187 < 0 || $t187 + 8 > $__astroCompiler_N) __oob($t187);
__st64($__astroCompiler_M, $t187, $t188);
C10767::f10767(($l2 + 32) & 0xFFFFFFFF, ($l2 + 216) & 0xFFFFFFFF);
C11460::f11460(($l2 + 180) & 0xFFFFFFFF, $l1);
$t189 = $l2 + 180; if ($t189 < 0 || $t189 + 4 > $__astroCompiler_N) __oob($t189);
$t190 = ((unpack('V', $__astroCompiler_M, $t189)[1]) !== 4294967295);
if ($t190) { break 2; }
do {
$t191 = $l2 + 184; if ($t191 < 0 || $t191 + 4 > $__astroCompiler_N) __oob($t191);
$t192 = (unpack('V', $__astroCompiler_M, $t191)[1]); if ($t192 < 0 || $t192 + 4 > $__astroCompiler_N) __oob($t192);
$t193 = ((unpack('V', $__astroCompiler_M, $t192)[1]) !== 16);
if ($t193) { break 1; }
C7422::f7422(($l2 + 180) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
C11753::f11753(1204335, 40, 1204376);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t194 = $l2 + 40; if ($t194 < 0 || $t194 + 4 > $__astroCompiler_N) __oob($t194);
$t195 = $l2 + 128; $t196 = unpack('V', $__astroCompiler_M, $t194)[1]; if ($t195 < 0 || $t195 + 4 > $__astroCompiler_N) __oob($t195);
$__astroCompiler_M[$t195] = chr($t196 & 255); $__astroCompiler_M[$t195 + 1] = chr(($t196 >> 8) & 255); $__astroCompiler_M[$t195 + 2] = chr(($t196 >> 16) & 255); $__astroCompiler_M[$t195 + 3] = chr(($t196 >> 24) & 255);
$t197 = $l2 + 32; if ($t197 < 0 || $t197 + 8 > $__astroCompiler_N) __oob($t197);
$t198 = $l2 + 120; $t199 = unpack('P', $__astroCompiler_M, $t197)[1]; if ($t198 < 0 || $t198 + 8 > $__astroCompiler_N) __oob($t198);
__st64($__astroCompiler_M, $t198, $t199);
C7422::f7422(($l2 + 180) & 0xFFFFFFFF);
$t200 = $l2 + 128; if ($t200 < 0 || $t200 + 4 > $__astroCompiler_N) __oob($t200);
$l1 = unpack('V', $__astroCompiler_M, $t200)[1];
$t201 = $l2 + 96; $t202 = $l1; if ($t201 < 0 || $t201 + 4 > $__astroCompiler_N) __oob($t201);
$__astroCompiler_M[$t201] = chr($t202 & 255); $__astroCompiler_M[$t201 + 1] = chr(($t202 >> 8) & 255); $__astroCompiler_M[$t201 + 2] = chr(($t202 >> 16) & 255); $__astroCompiler_M[$t201 + 3] = chr(($t202 >> 24) & 255);
$t203 = $l2 + 120; if ($t203 < 0 || $t203 + 8 > $__astroCompiler_N) __oob($t203);
$t204 = $l2 + 104; $t205 = unpack('P', $__astroCompiler_M, $t203)[1]; if ($t204 < 0 || $t204 + 8 > $__astroCompiler_N) __oob($t204);
__st64($__astroCompiler_M, $t204, $t205);
$t206 = $l2 + 112; $t207 = $l1; if ($t206 < 0 || $t206 + 4 > $__astroCompiler_N) __oob($t206);
$__astroCompiler_M[$t206] = chr($t207 & 255); $__astroCompiler_M[$t206 + 1] = chr(($t207 >> 8) & 255); $__astroCompiler_M[$t206 + 2] = chr(($t207 >> 16) & 255); $__astroCompiler_M[$t206 + 3] = chr(($t207 >> 24) & 255);
$l1 = (($l10 === 4294967295)) ? 1 : $l10;
$l13 = (($l11 === 4294967295)) ? 4 : $l11;
$l21 = 0;
do {
$t208 = $l7 & 255;
if ($t208) { break 1; }
$l22 = $l22 << (8 & 63);
$l21 = ($l22 & -65536) | (($l22 & 65280) | $l12);
} while (false);
$t209 = $l0 + 16; $t210 = $l20; if ($t209 < 0 || $t209 + 8 > $__astroCompiler_N) __oob($t209);
__st64($__astroCompiler_M, $t209, $t210);
$t211 = $l0 + 12; $t212 = $l23; if ($t211 < 0 || $t211 + 4 > $__astroCompiler_N) __oob($t211);
__stb($__astroCompiler_M, $t211, pack('g', $t212));
$t213 = $l0 + 8; $t214 = $l13; if ($t213 < 0 || $t213 + 4 > $__astroCompiler_N) __oob($t213);
$__astroCompiler_M[$t213] = chr($t214 & 255); $__astroCompiler_M[$t213 + 1] = chr(($t214 >> 8) & 255); $__astroCompiler_M[$t213 + 2] = chr(($t214 >> 16) & 255); $__astroCompiler_M[$t213 + 3] = chr(($t214 >> 24) & 255);
$t215 = $l0 + 4; $t216 = $l24; if ($t215 < 0 || $t215 + 4 > $__astroCompiler_N) __oob($t215);
__stb($__astroCompiler_M, $t215, pack('g', $t216));
$t217 = $l0; $t218 = $l1; if ($t217 < 0 || $t217 + 4 > $__astroCompiler_N) __oob($t217);
$__astroCompiler_M[$t217] = chr($t218 & 255); $__astroCompiler_M[$t217 + 1] = chr(($t218 >> 8) & 255); $__astroCompiler_M[$t217 + 2] = chr(($t218 >> 16) & 255); $__astroCompiler_M[$t217 + 3] = chr(($t218 >> 24) & 255);
$t219 = $l2 + 104; if ($t219 < 0 || $t219 + 8 > $__astroCompiler_N) __oob($t219);
$t220 = $l0 + 32; $t221 = unpack('P', $__astroCompiler_M, $t219)[1]; if ($t220 < 0 || $t220 + 8 > $__astroCompiler_N) __oob($t220);
__st64($__astroCompiler_M, $t220, $t221);
$t222 = $l2 + 112; if ($t222 < 0 || $t222 + 4 > $__astroCompiler_N) __oob($t222);
$t223 = $l0 + 40; $t224 = unpack('V', $__astroCompiler_M, $t222)[1]; if ($t223 < 0 || $t223 + 4 > $__astroCompiler_N) __oob($t223);
$__astroCompiler_M[$t223] = chr($t224 & 255); $__astroCompiler_M[$t223 + 1] = chr(($t224 >> 8) & 255); $__astroCompiler_M[$t223 + 2] = chr(($t224 >> 16) & 255); $__astroCompiler_M[$t223 + 3] = chr(($t224 >> 24) & 255);
$t225 = $l0 + 44; $t226 = $l21; if ($t225 < 0 || $t225 + 8 > $__astroCompiler_N) __oob($t225);
__st64($__astroCompiler_M, $t225, $t226);
$t227 = $l2 + 80; if ($t227 < 0 || $t227 + 8 > $__astroCompiler_N) __oob($t227);
$l20 = unpack('P', $__astroCompiler_M, $t227)[1];
$t228 = $l0 + 24; $t229 = (((($l20 & 0xFFFFFFFF)) === 4294967295)) ? 51 : $l20; if ($t228 < 0 || $t228 + 8 > $__astroCompiler_N) __oob($t228);
__st64($__astroCompiler_M, $t228, $t229);
$t230 = $l0 + 52; $t231 = ((($l6 & 255) === 255)) ? 0 : $l6; if ($t230 < 0 || $t230 + 1 > $__astroCompiler_N) __oob($t230);
$__astroCompiler_M[$t230] = chr($t231 & 255);
break 3;
} while (false);
$t232 = $l2 + 196; if ($t232 < 0 || $t232 + 8 > $__astroCompiler_N) __oob($t232);
$t233 = $l0 + 20; $t234 = unpack('P', $__astroCompiler_M, $t232)[1]; if ($t233 < 0 || $t233 + 8 > $__astroCompiler_N) __oob($t233);
__st64($__astroCompiler_M, $t233, $t234);
$t235 = $l2 + 204; if ($t235 < 0 || $t235 + 8 > $__astroCompiler_N) __oob($t235);
$t236 = $l0 + 28; $t237 = unpack('P', $__astroCompiler_M, $t235)[1]; if ($t236 < 0 || $t236 + 8 > $__astroCompiler_N) __oob($t236);
__st64($__astroCompiler_M, $t236, $t237);
$t238 = $l2 + 212; if ($t238 < 0 || $t238 + 4 > $__astroCompiler_N) __oob($t238);
$t239 = $l0 + 36; $t240 = unpack('V', $__astroCompiler_M, $t238)[1]; if ($t239 < 0 || $t239 + 4 > $__astroCompiler_N) __oob($t239);
$__astroCompiler_M[$t239] = chr($t240 & 255); $__astroCompiler_M[$t239 + 1] = chr(($t240 >> 8) & 255); $__astroCompiler_M[$t239 + 2] = chr(($t240 >> 16) & 255); $__astroCompiler_M[$t239 + 3] = chr(($t240 >> 24) & 255);
$t241 = $l5 + 8; if ($t241 < 0 || $t241 + 4 > $__astroCompiler_N) __oob($t241);
$t242 = $l2 + 128; $t243 = unpack('V', $__astroCompiler_M, $t241)[1]; if ($t242 < 0 || $t242 + 4 > $__astroCompiler_N) __oob($t242);
$__astroCompiler_M[$t242] = chr($t243 & 255); $__astroCompiler_M[$t242 + 1] = chr(($t243 >> 8) & 255); $__astroCompiler_M[$t242 + 2] = chr(($t243 >> 16) & 255); $__astroCompiler_M[$t242 + 3] = chr(($t243 >> 24) & 255);
$t244 = $l5; if ($t244 < 0 || $t244 + 8 > $__astroCompiler_N) __oob($t244);
$t245 = $l2 + 120; $t246 = unpack('P', $__astroCompiler_M, $t244)[1]; if ($t245 < 0 || $t245 + 8 > $__astroCompiler_N) __oob($t245);
__st64($__astroCompiler_M, $t245, $t246);
C9275::f9275(($l2 + 32) & 0xFFFFFFFF);
$t247 = $l2 + 128; if ($t247 < 0 || $t247 + 4 > $__astroCompiler_N) __oob($t247);
$l1 = unpack('V', $__astroCompiler_M, $t247)[1];
$t248 = $l2 + 96; $t249 = $l1; if ($t248 < 0 || $t248 + 4 > $__astroCompiler_N) __oob($t248);
$__astroCompiler_M[$t248] = chr($t249 & 255); $__astroCompiler_M[$t248 + 1] = chr(($t249 >> 8) & 255); $__astroCompiler_M[$t248 + 2] = chr(($t249 >> 16) & 255); $__astroCompiler_M[$t248 + 3] = chr(($t249 >> 24) & 255);
$t250 = $l2 + 120; if ($t250 < 0 || $t250 + 8 > $__astroCompiler_N) __oob($t250);
$l20 = unpack('P', $__astroCompiler_M, $t250)[1];
$t251 = $l2 + 88; $t252 = $l20; if ($t251 < 0 || $t251 + 8 > $__astroCompiler_N) __oob($t251);
__st64($__astroCompiler_M, $t251, $t252);
$t253 = $l0 + 16; $t254 = $l1; if ($t253 < 0 || $t253 + 4 > $__astroCompiler_N) __oob($t253);
$__astroCompiler_M[$t253] = chr($t254 & 255); $__astroCompiler_M[$t253 + 1] = chr(($t254 >> 8) & 255); $__astroCompiler_M[$t253 + 2] = chr(($t254 >> 16) & 255); $__astroCompiler_M[$t253 + 3] = chr(($t254 >> 24) & 255);
$t255 = $l0 + 8; $t256 = $l20; if ($t255 < 0 || $t255 + 8 > $__astroCompiler_N) __oob($t255);
__st64($__astroCompiler_M, $t255, $t256);
$t257 = $l0 + 4; $t258 = $l13; if ($t257 < 0 || $t257 + 4 > $__astroCompiler_N) __oob($t257);
$__astroCompiler_M[$t257] = chr($t258 & 255); $__astroCompiler_M[$t257 + 1] = chr(($t258 >> 8) & 255); $__astroCompiler_M[$t257 + 2] = chr(($t258 >> 16) & 255); $__astroCompiler_M[$t257 + 3] = chr(($t258 >> 24) & 255);
$t259 = $l0; $t260 = 4294967295; if ($t259 < 0 || $t259 + 4 > $__astroCompiler_N) __oob($t259);
$__astroCompiler_M[$t259] = chr($t260 & 255); $__astroCompiler_M[$t259 + 1] = chr(($t260 >> 8) & 255); $__astroCompiler_M[$t259 + 2] = chr(($t260 >> 16) & 255); $__astroCompiler_M[$t259 + 3] = chr(($t260 >> 24) & 255);
C9295::f9295(($l2 + 80) & 0xFFFFFFFF);
} while (false);
C9296::f9296(($l2 + 72) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l2 + 224) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
