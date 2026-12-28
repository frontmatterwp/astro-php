<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10731 {
public static function f10731($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 176) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 5; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l4 + 28; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l4 + 24; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l4 + 20; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l7 = unpack('V', $__astroCompiler_M, $t4)[1];
C9176::f9176(($l2 + 48) & 0xFFFFFFFF, $l1, 1204329, 6);
do {
$t5 = $l2 + 48; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ((unpack('V', $__astroCompiler_M, $t5)[1]) === 4294967295);
if ($t6) { break 1; }
$t7 = $l1 + 5; $t8 = $l3; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255);
$t9 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l4 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l4 + 28; $t11 = $l5; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l4 + 24; $t13 = $l6; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l4 + 20; $t15 = $l7; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
$t16 = $l2 + 48; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l4 = unpack('V', $__astroCompiler_M, $t16)[1];
C7422::f7422(($l2 + 48) & 0xFFFFFFFF);
do {
do {
do {
$t17 = ($l4 !== 4294967295);
if ($t17) { break 1; }
$l3 = 0;
break 2;
} while (false);
$t18 = $l1 + 5; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$l3 = ord($__astroCompiler_M[$t18]);
$t19 = $l1; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l4 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = $l4 + 28; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l5 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l4 + 24; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l6 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = $l4 + 20; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l7 = unpack('V', $__astroCompiler_M, $t22)[1];
C9176::f9176(($l2 + 80) & 0xFFFFFFFF, $l1, 1208656, 4);
do {
$t23 = $l2 + 80; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = ((unpack('V', $__astroCompiler_M, $t23)[1]) === 4294967295);
if ($t24) { break 1; }
$t25 = $l1 + 5; $t26 = $l3; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255);
$t27 = $l1; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l4 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = $l4 + 28; $t29 = $l5; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l4 + 24; $t31 = $l6; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l4 + 20; $t33 = $l7; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
} while (false);
$t34 = $l2 + 80; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l8 = (int)(((unpack('V', $__astroCompiler_M, $t34)[1]) === 4294967295));
$l3 = ($l8) ? 4 : 0;
C7422::f7422(($l2 + 80) & 0xFFFFFFFF);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t35 = $l1 + 5; if ($t35 < 0 || $t35 + 1 > $__astroCompiler_N) __oob($t35);
$l5 = ord($__astroCompiler_M[$t35]);
$t36 = $l1; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l4 = unpack('V', $__astroCompiler_M, $t36)[1];
$t37 = $l4 + 28; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l6 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = $l4 + 24; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l7 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = $l4 + 20; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l9 = unpack('V', $__astroCompiler_M, $t39)[1];
C9176::f9176(($l2 + 112) & 0xFFFFFFFF, $l1, 1209330, 5);
do {
$t40 = $l2 + 112; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = ((unpack('V', $__astroCompiler_M, $t40)[1]) === 4294967295);
if ($t41) { break 1; }
$t42 = $l1 + 5; $t43 = $l5; if ($t42 < 0 || $t42 + 1 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255);
$t44 = $l1; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l4 = unpack('V', $__astroCompiler_M, $t44)[1];
$t45 = $l4 + 28; $t46 = $l6; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroCompiler_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroCompiler_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l4 + 24; $t48 = $l7; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l4 + 20; $t50 = $l9; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
} while (false);
$t51 = $l2 + 136; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
$t52 = $l2 + 40; $t53 = unpack('P', $__astroCompiler_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
__st64($__astroCompiler_M, $t52, $t53);
$t54 = $l2 + 128; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
$t55 = $l2 + 32; $t56 = unpack('P', $__astroCompiler_M, $t54)[1]; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
__st64($__astroCompiler_M, $t55, $t56);
$t57 = $l2 + 120; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
$t58 = $l2 + 24; $t59 = unpack('P', $__astroCompiler_M, $t57)[1]; if ($t58 < 0 || $t58 + 8 > $__astroCompiler_N) __oob($t58);
__st64($__astroCompiler_M, $t58, $t59);
$t60 = $l2 + 112; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
$l10 = unpack('P', $__astroCompiler_M, $t60)[1];
$t61 = $l2 + 16; $t62 = $l10; if ($t61 < 0 || $t61 + 8 > $__astroCompiler_N) __oob($t61);
__st64($__astroCompiler_M, $t61, $t62);
C7422::f7422(($l2 + 16) & 0xFFFFFFFF);
$l4 = 1;
do {
$t63 = ((($l10 & 0xFFFFFFFF)) === 4294967295);
if ($t63) { break 1; }
$t64 = $l1 + 5; if ($t64 < 0 || $t64 + 1 > $__astroCompiler_N) __oob($t64);
$l5 = ord($__astroCompiler_M[$t64]);
$t65 = $l1; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$l4 = unpack('V', $__astroCompiler_M, $t65)[1];
$t66 = $l4 + 28; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$l6 = unpack('V', $__astroCompiler_M, $t66)[1];
$t67 = $l4 + 24; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$l7 = unpack('V', $__astroCompiler_M, $t67)[1];
$t68 = $l4 + 20; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$l9 = unpack('V', $__astroCompiler_M, $t68)[1];
C9176::f9176(($l2 + 112) & 0xFFFFFFFF, $l1, 1209335, 4);
do {
$t69 = $l2 + 112; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$t70 = ((unpack('V', $__astroCompiler_M, $t69)[1]) === 4294967295);
if ($t70) { break 1; }
$t71 = $l1 + 5; $t72 = $l5; if ($t71 < 0 || $t71 + 1 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255);
$t73 = $l1; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$l4 = unpack('V', $__astroCompiler_M, $t73)[1];
$t74 = $l4 + 28; $t75 = $l6; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255); $__astroCompiler_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroCompiler_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroCompiler_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l4 + 24; $t77 = $l7; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255); $__astroCompiler_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroCompiler_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroCompiler_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l4 + 20; $t79 = $l9; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255); $__astroCompiler_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroCompiler_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroCompiler_M[$t78 + 3] = chr(($t79 >> 24) & 255);
} while (false);
$t80 = $l2 + 136; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
$t81 = $l2 + 40; $t82 = unpack('P', $__astroCompiler_M, $t80)[1]; if ($t81 < 0 || $t81 + 8 > $__astroCompiler_N) __oob($t81);
__st64($__astroCompiler_M, $t81, $t82);
$t83 = $l2 + 128; if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
$t84 = $l2 + 32; $t85 = unpack('P', $__astroCompiler_M, $t83)[1]; if ($t84 < 0 || $t84 + 8 > $__astroCompiler_N) __oob($t84);
__st64($__astroCompiler_M, $t84, $t85);
$t86 = $l2 + 120; if ($t86 < 0 || $t86 + 8 > $__astroCompiler_N) __oob($t86);
$t87 = $l2 + 24; $t88 = unpack('P', $__astroCompiler_M, $t86)[1]; if ($t87 < 0 || $t87 + 8 > $__astroCompiler_N) __oob($t87);
__st64($__astroCompiler_M, $t87, $t88);
$t89 = $l2 + 112; if ($t89 < 0 || $t89 + 8 > $__astroCompiler_N) __oob($t89);
$l10 = unpack('P', $__astroCompiler_M, $t89)[1];
$t90 = $l2 + 16; $t91 = $l10; if ($t90 < 0 || $t90 + 8 > $__astroCompiler_N) __oob($t90);
__st64($__astroCompiler_M, $t90, $t91);
C7422::f7422(($l2 + 16) & 0xFFFFFFFF);
$l4 = 2;
$t92 = ((($l10 & 0xFFFFFFFF)) === 4294967295);
if ($t92) { break 1; }
do {
$t93 = $l3 & 4;
if ($t93) { break 1; }
$t94 = $l1 + 5; if ($t94 < 0 || $t94 + 1 > $__astroCompiler_N) __oob($t94);
$l5 = ord($__astroCompiler_M[$t94]);
$t95 = $l1; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$l4 = unpack('V', $__astroCompiler_M, $t95)[1];
$t96 = $l4 + 28; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$l6 = unpack('V', $__astroCompiler_M, $t96)[1];
$t97 = $l4 + 24; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$l7 = unpack('V', $__astroCompiler_M, $t97)[1];
$t98 = $l4 + 20; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$l9 = unpack('V', $__astroCompiler_M, $t98)[1];
C9176::f9176(($l2 + 144) & 0xFFFFFFFF, $l1, 1208656, 4);
do {
$t99 = $l2 + 144; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$t100 = ((unpack('V', $__astroCompiler_M, $t99)[1]) === 4294967295);
if ($t100) { break 1; }
$t101 = $l1 + 5; $t102 = $l5; if ($t101 < 0 || $t101 + 1 > $__astroCompiler_N) __oob($t101);
$__astroCompiler_M[$t101] = chr($t102 & 255);
$t103 = $l1; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$l4 = unpack('V', $__astroCompiler_M, $t103)[1];
$t104 = $l4 + 28; $t105 = $l6; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255); $__astroCompiler_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroCompiler_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroCompiler_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l4 + 24; $t107 = $l7; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$__astroCompiler_M[$t106] = chr($t107 & 255); $__astroCompiler_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroCompiler_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroCompiler_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = $l4 + 20; $t109 = $l9; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$__astroCompiler_M[$t108] = chr($t109 & 255); $__astroCompiler_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroCompiler_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroCompiler_M[$t108 + 3] = chr(($t109 >> 24) & 255);
} while (false);
$t110 = $l2 + 144; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$l4 = unpack('V', $__astroCompiler_M, $t110)[1];
C7422::f7422(($l2 + 144) & 0xFFFFFFFF);
$t111 = ($l4 !== 4294967295);
if ($t111) { break 1; }
$l3 = $l3 | 4;
break 4;
} while (false);
$t112 = $l8 & 1;
if ($t112) { break 3; }
C7511::f7511(($l2 + 8) & 0xFFFFFFFF, $l1);
$t113 = $l2 + 8; if ($t113 < 0 || $t113 + 8 > $__astroCompiler_N) __oob($t113);
$t114 = $l0 + 28; $t115 = unpack('P', $__astroCompiler_M, $t113)[1]; if ($t114 < 0 || $t114 + 8 > $__astroCompiler_N) __oob($t114);
__st64($__astroCompiler_M, $t114, $t115);
$t116 = $l0; $t117 = 33; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$__astroCompiler_M[$t116] = chr($t117 & 255); $__astroCompiler_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroCompiler_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroCompiler_M[$t116 + 3] = chr(($t117 >> 24) & 255);
break 4;
} while (false);
$l3 = $l3 | $l4;
$l8 = 1;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t118 = $l0; $t119 = 4294967294; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$__astroCompiler_M[$t118] = chr($t119 & 255); $__astroCompiler_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroCompiler_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroCompiler_M[$t118 + 3] = chr(($t119 >> 24) & 255);
$t120 = $l0 + 4; $t121 = $l3; if ($t120 < 0 || $t120 + 1 > $__astroCompiler_N) __oob($t120);
$__astroCompiler_M[$t120] = chr($t121 & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 176) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
