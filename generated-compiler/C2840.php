<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2840 {
public static function f2840($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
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
$l3 = ($__astroCompiler_G0 - 352) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 12);
if ($t1) { break 1; }
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l4 + 8; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) !== 50);
if ($t4) { break 2; }
$t5 = $l4 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C2834::f2834(($l3 + 336) & 0xFFFFFFFF, ($l0 + 36) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t5)[1]) + 16) & 0xFFFFFFFF);
$t6 = $l3 + 340; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l5 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l3 + 336; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l6 = unpack('V', $__astroCompiler_M, $t7)[1];
do {
do {
do {
do {
$t8 = $l0 + 69; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = ord($__astroCompiler_M[$t8]);
if ($t9) { break 1; }
$t10 = $l3 + 349; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$l0 = ord($__astroCompiler_M[$t10]);
$t11 = $l3 + 344; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l7 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l3 + 348; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$l8 = ord($__astroCompiler_M[$t12]);
$t13 = $l8 & 1;
if ($t13) { break 2; }
$t14 = $l0 & 1;
if ($t14) { break 3; }
$t15 = $l3 + 288; $t16 = 0; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
break 13;
} while (false);
$t17 = $l4 + 12; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = $l2 + 352; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
C2616::f2616($l3, ((unpack('V', $__astroCompiler_M, $t17)[1]) + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t18)[1]);
$t19 = $l3 + 4; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l1 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = $l3; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$l0 = ord($__astroCompiler_M[$t20]);
do {
$t21 = $l6;
if ($t21) { break 1; }
$l6 = $l5;
$t22 = ($l5 === 0);
if ($t22) { break 7; }
} while (false);
$t23 = $l4 + 12; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l5 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = $l5; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = $l5 + 4; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = C2818::f2818($l0, $l1, $l6, unpack('V', $__astroCompiler_M, $t24)[1], unpack('V', $__astroCompiler_M, $t25)[1], $l2);
$t27 = $l4 + 12; $t28 = $t26; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l4 + 8; $t30 = 48; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255);
break 13;
} while (false);
$t31 = (($l0 & 1) === 0);
if ($t31) { break 2; }
} while (false);
$t32 = $l4 + 28; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$t33 = C6174::f6174(ord($__astroCompiler_M[$t32]));
$l4 = $t33;
$t34 = ($l5 === 0);
if ($t34) { break 9; }
$t35 = ($l4 === 0);
if ($t35) { break 9; }
break 11;
} while (false);
$t36 = $l3 + 351; if ($t36 < 0 || $t36 + 1 > $__astroCompiler_N) __oob($t36);
$l8 = ord($__astroCompiler_M[$t36]);
$t37 = C2821::f2821($l7, $l2);
$l0 = $t37;
$t38 = $l0 + 8; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l5 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = $l0; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
$l18 = unpack('P', $__astroCompiler_M, $t39)[1];
$t40 = $l0 + 12; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = $l3 + 316; $t42 = unpack('V', $__astroCompiler_M, $t40)[1]; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l3 + 304; $t44 = $l18; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
__st64($__astroCompiler_M, $t43, $t44);
$t45 = $l3 + 312; $t46 = $l5; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroCompiler_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroCompiler_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = ($l6 === 0);
if ($t47) { break 4; }
$t48 = $l6; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l0 = unpack('V', $__astroCompiler_M, $t48)[1];
$t49 = ($l0 === 0);
if ($t49) { break 4; }
$t50 = $l7; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l5 = unpack('V', $__astroCompiler_M, $t50)[1];
$t51 = $l7 + 12; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l7 = unpack('V', $__astroCompiler_M, $t51)[1];
$t52 = $l6 + 4; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
$l18 = unpack('P', $__astroCompiler_M, $t52)[1];
$t53 = $l6 + 12; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$t54 = $l3 + 332; $t55 = unpack('V', $__astroCompiler_M, $t53)[1]; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l3 + 324; $t57 = $l18; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
__st64($__astroCompiler_M, $t56, $t57);
$t58 = $l3 + 320; $t59 = $l0; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l4 + 8; if ($t60 < 0 || $t60 + 1 > $__astroCompiler_N) __oob($t60);
$t61 = ((ord($__astroCompiler_M[$t60])) !== 50);
if ($t61) { break 5; }
$t62 = $l4 + 28; if ($t62 < 0 || $t62 + 1 > $__astroCompiler_N) __oob($t62);
$l6 = ord($__astroCompiler_M[$t62]);
$t63 = $l4 + 12; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
C2808::f2808(($l3 + 280) & 0xFFFFFFFF, $l8 & 1, ($l5) ? $l7 : 0, ((unpack('V', $__astroCompiler_M, $t63)[1]) + 8) & 0xFFFFFFFF, $l2);
do {
$t64 = $l3 + 280; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$l7 = unpack('V', $__astroCompiler_M, $t64)[1];
$t65 = ($l7 === 0);
if ($t65) { break 1; }
$t66 = $l3 + 284; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$l8 = unpack('V', $__astroCompiler_M, $t66)[1];
$t67 = $l4 + 12; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$l5 = unpack('V', $__astroCompiler_M, $t67)[1];
$t68 = $l5 + 4; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$l0 = unpack('V', $__astroCompiler_M, $t68)[1];
$t69 = $l5; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$l5 = unpack('V', $__astroCompiler_M, $t69)[1];
C1075::f1075(($l3 + 272) & 0xFFFFFFFF, ($l3 + 320) & 0xFFFFFFFF, $l2);
$t70 = $l3 + 276; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
C2836::f2836(($l3 + 264) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t70)[1], $l5, $l0, $l2);
$t71 = $l3 + 264; if ($t71 < 0 || $t71 + 1 > $__astroCompiler_N) __oob($t71);
$l9 = ord($__astroCompiler_M[$t71]);
$t72 = $l3 + 268; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$t73 = $l4 + 12; $t74 = unpack('V', $__astroCompiler_M, $t72)[1]; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255); $__astroCompiler_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroCompiler_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroCompiler_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l4 + 8; $t76 = $l9; if ($t75 < 0 || $t75 + 1 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255);
C5757::f5757(($l2 + 224) & 0xFFFFFFFF, $l7, $l8);
$l7 = $l6 & 255;
$t77 = ($l7 === 0);
if ($t77) { break 11; }
C1075::f1075(($l3 + 256) & 0xFFFFFFFF, ($l3 + 320) & 0xFFFFFFFF, $l2);
$t78 = $l3 + 260; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
C2813::f2813(($l3 + 248) & 0xFFFFFFFF, 7, unpack('V', $__astroCompiler_M, $t78)[1], $l5, $l0, $l2);
$t79 = $l3 + 252; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$l0 = unpack('V', $__astroCompiler_M, $t79)[1];
$t80 = $l3 + 248; if ($t80 < 0 || $t80 + 1 > $__astroCompiler_N) __oob($t80);
$l5 = ord($__astroCompiler_M[$t80]);
do {
$t81 = ($l7 > 12);
if ($t81) { break 1; }
$t82 = $l2 + 352; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
C2616::f2616(($l3 + 240) & 0xFFFFFFFF, ($l4 + 16) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t82)[1]);
$t83 = $l3 + 244; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$l1 = unpack('V', $__astroCompiler_M, $t83)[1];
$t84 = $l3 + 240; if ($t84 < 0 || $t84 + 1 > $__astroCompiler_N) __oob($t84);
$l7 = ord($__astroCompiler_M[$t84]);
$t85 = $l4 + 28; $t86 = 0; if ($t85 < 0 || $t85 + 1 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255);
$t87 = $l2 + 352; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
C2774::f2774(($l3 + 232) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t87)[1], 0, 0, $l5, $l0, ($l6 + 7) & 0xFFFFFFFF, $l7, $l1);
$t88 = $l3 + 236; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$t89 = $l4 + 20; $t90 = unpack('V', $__astroCompiler_M, $t88)[1]; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255); $__astroCompiler_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroCompiler_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroCompiler_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l4 + 16; $t92 = 14; if ($t91 < 0 || $t91 + 1 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255);
break 12;
} while (false);
$t93 = $l4 + 28; $t94 = 0; if ($t93 < 0 || $t93 + 1 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255);
$t95 = $l4 + 4; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$l7 = unpack('V', $__astroCompiler_M, $t95)[1];
$t96 = $l4; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$l8 = unpack('V', $__astroCompiler_M, $t96)[1];
$t97 = $l4; $t98 = 0; if ($t97 < 0 || $t97 + 8 > $__astroCompiler_N) __oob($t97);
__st64($__astroCompiler_M, $t97, $t98);
$t99 = $l2 + 352; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
C2616::f2616(($l3 + 224) & 0xFFFFFFFF, $l1, unpack('V', $__astroCompiler_M, $t99)[1]);
$t100 = $l2 + 352; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$t101 = $l3 + 224; if ($t101 < 0 || $t101 + 1 > $__astroCompiler_N) __oob($t101);
$t102 = $l3 + 228; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
C2777::f2777(($l3 + 216) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t100)[1], $l8, $l7, $l5, $l0, ($l6 + 4294967283) & 0xFFFFFFFF, ord($__astroCompiler_M[$t101]), unpack('V', $__astroCompiler_M, $t102)[1]);
$t103 = $l3 + 220; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$t104 = $l1 + 4; $t105 = unpack('V', $__astroCompiler_M, $t103)[1]; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255); $__astroCompiler_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroCompiler_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroCompiler_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l1; $t107 = 21; if ($t106 < 0 || $t106 + 1 > $__astroCompiler_N) __oob($t106);
$__astroCompiler_M[$t106] = chr($t107 & 255);
break 11;
} while (false);
C1075::f1075(($l3 + 208) & 0xFFFFFFFF, ($l3 + 320) & 0xFFFFFFFF, $l2);
$t108 = $l3 + 212; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
C2836::f2836(($l3 + 200) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t108)[1], 0, 0, $l2);
$t109 = $l4 + 12; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$l0 = unpack('V', $__astroCompiler_M, $t109)[1];
$t110 = $l3 + 200; if ($t110 < 0 || $t110 + 1 > $__astroCompiler_N) __oob($t110);
$l5 = ord($__astroCompiler_M[$t110]);
$t111 = $l3 + 204; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$t112 = $l4 + 12; $t113 = unpack('V', $__astroCompiler_M, $t111)[1]; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$__astroCompiler_M[$t112] = chr($t113 & 255); $__astroCompiler_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroCompiler_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroCompiler_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l4 + 8; if ($t114 < 0 || $t114 + 1 > $__astroCompiler_N) __oob($t114);
$l7 = ord($__astroCompiler_M[$t114]);
$t115 = $l4 + 8; $t116 = $l5; if ($t115 < 0 || $t115 + 1 > $__astroCompiler_N) __oob($t115);
$__astroCompiler_M[$t115] = chr($t116 & 255);
$t117 = ($l7 !== 50);
if ($t117) { break 6; }
$t118 = $l0 + 8; if ($t118 < 0 || $t118 + 1 > $__astroCompiler_N) __oob($t118);
$t119 = $l0 + 12; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
C6183::f6183(($l3 + 192) & 0xFFFFFFFF, ord($__astroCompiler_M[$t118]), unpack('V', $__astroCompiler_M, $t119)[1]);
$t120 = $l3 + 196; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$l0 = unpack('V', $__astroCompiler_M, $t120)[1];
$t121 = $l3 + 192; if ($t121 < 0 || $t121 + 1 > $__astroCompiler_N) __oob($t121);
$l5 = ord($__astroCompiler_M[$t121]);
C1075::f1075(($l3 + 184) & 0xFFFFFFFF, ($l3 + 304) & 0xFFFFFFFF, $l2);
$t122 = $l3 + 188; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$l9 = unpack('V', $__astroCompiler_M, $t122)[1];
$l7 = ($l4 + 16) & 0xFFFFFFFF;
$t123 = $l2 + 352; if ($t123 < 0 || $t123 + 4 > $__astroCompiler_N) __oob($t123);
C2616::f2616(($l3 + 176) & 0xFFFFFFFF, $l7, unpack('V', $__astroCompiler_M, $t123)[1]);
$l8 = $l6 & 255;
$t124 = ($l8 === 0);
if ($t124) { break 7; }
C1075::f1075(($l3 + 168) & 0xFFFFFFFF, ($l3 + 304) & 0xFFFFFFFF, $l2);
$t125 = $l3 + 172; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$l9 = unpack('V', $__astroCompiler_M, $t125)[1];
$t126 = $l2 + 352; if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
C2616::f2616(($l3 + 160) & 0xFFFFFFFF, $l7, unpack('V', $__astroCompiler_M, $t126)[1]);
$t127 = $l3 + 164; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$l7 = unpack('V', $__astroCompiler_M, $t127)[1];
$t128 = $l3 + 160; if ($t128 < 0 || $t128 + 1 > $__astroCompiler_N) __oob($t128);
$l10 = ord($__astroCompiler_M[$t128]);
C2819::f2819(($l3 + 336) & 0xFFFFFFFF, $l5, $l0, 0, $l2);
$t129 = $l3 + 348; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
$l0 = unpack('V', $__astroCompiler_M, $t129)[1];
$t130 = $l3 + 344; if ($t130 < 0 || $t130 + 1 > $__astroCompiler_N) __oob($t130);
$l5 = ord($__astroCompiler_M[$t130]);
$t131 = $l3 + 340; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$l11 = unpack('V', $__astroCompiler_M, $t131)[1];
$t132 = $l3 + 336; if ($t132 < 0 || $t132 + 1 > $__astroCompiler_N) __oob($t132);
$l12 = ord($__astroCompiler_M[$t132]);
C1075::f1075(($l3 + 152) & 0xFFFFFFFF, ($l3 + 320) & 0xFFFFFFFF, $l2);
$t133 = $l3 + 156; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$l13 = unpack('V', $__astroCompiler_M, $t133)[1];
C1075::f1075(($l3 + 144) & 0xFFFFFFFF, ($l3 + 304) & 0xFFFFFFFF, $l2);
$t134 = $l3 + 148; if ($t134 < 0 || $t134 + 4 > $__astroCompiler_N) __oob($t134);
$l14 = unpack('V', $__astroCompiler_M, $t134)[1];
do {
$t135 = ($l8 > 12);
if ($t135) { break 1; }
C2822::f2822(($l3 + 136) & 0xFFFFFFFF, $l9, $l5, $l0, $l13, 0, 0, $l2);
$t136 = $l2 + 352; if ($t136 < 0 || $t136 + 4 > $__astroCompiler_N) __oob($t136);
$t137 = $l3 + 136; if ($t137 < 0 || $t137 + 1 > $__astroCompiler_N) __oob($t137);
$t138 = $l3 + 140; if ($t138 < 0 || $t138 + 4 > $__astroCompiler_N) __oob($t138);
C2774::f2774(($l3 + 128) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t136)[1], 0, 0, ord($__astroCompiler_M[$t137]), unpack('V', $__astroCompiler_M, $t138)[1], ($l6 + 7) & 0xFFFFFFFF, $l10, $l7);
$t139 = $l3 + 132; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
C2810::f2810(($l3 + 120) & 0xFFFFFFFF, 7, $l14, $l12, $l11, 14, unpack('V', $__astroCompiler_M, $t139)[1], 0, 0, $l2);
$t140 = $l3 + 124; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$t141 = $l4 + 20; $t142 = unpack('V', $__astroCompiler_M, $t140)[1]; if ($t141 < 0 || $t141 + 4 > $__astroCompiler_N) __oob($t141);
$__astroCompiler_M[$t141] = chr($t142 & 255); $__astroCompiler_M[$t141 + 1] = chr(($t142 >> 8) & 255); $__astroCompiler_M[$t141 + 2] = chr(($t142 >> 16) & 255); $__astroCompiler_M[$t141 + 3] = chr(($t142 >> 24) & 255);
$t143 = $l4 + 16; $t144 = 15; if ($t143 < 0 || $t143 + 1 > $__astroCompiler_N) __oob($t143);
$__astroCompiler_M[$t143] = chr($t144 & 255);
break 11;
} while (false);
C2822::f2822(($l3 + 112) & 0xFFFFFFFF, $l9, $l12, $l11, $l13, 0, 0, $l2);
$t145 = $l4; if ($t145 < 0 || $t145 + 4 > $__astroCompiler_N) __oob($t145);
$l8 = unpack('V', $__astroCompiler_M, $t145)[1];
$t146 = $l3 + 116; if ($t146 < 0 || $t146 + 4 > $__astroCompiler_N) __oob($t146);
$l9 = unpack('V', $__astroCompiler_M, $t146)[1];
$t147 = $l3 + 112; if ($t147 < 0 || $t147 + 1 > $__astroCompiler_N) __oob($t147);
$l11 = ord($__astroCompiler_M[$t147]);
$t148 = $l4; $t149 = 0; if ($t148 < 0 || $t148 + 4 > $__astroCompiler_N) __oob($t148);
$__astroCompiler_M[$t148] = chr($t149 & 255); $__astroCompiler_M[$t148 + 1] = chr(($t149 >> 8) & 255); $__astroCompiler_M[$t148 + 2] = chr(($t149 >> 16) & 255); $__astroCompiler_M[$t148 + 3] = chr(($t149 >> 24) & 255);
$t150 = $l4 + 4; if ($t150 < 0 || $t150 + 4 > $__astroCompiler_N) __oob($t150);
$l12 = unpack('V', $__astroCompiler_M, $t150)[1];
$t151 = $l4 + 4; $t152 = 0; if ($t151 < 0 || $t151 + 4 > $__astroCompiler_N) __oob($t151);
$__astroCompiler_M[$t151] = chr($t152 & 255); $__astroCompiler_M[$t151 + 1] = chr(($t152 >> 8) & 255); $__astroCompiler_M[$t151 + 2] = chr(($t152 >> 16) & 255); $__astroCompiler_M[$t151 + 3] = chr(($t152 >> 24) & 255);
$t153 = $l4 + 28; $t154 = 0; if ($t153 < 0 || $t153 + 1 > $__astroCompiler_N) __oob($t153);
$__astroCompiler_M[$t153] = chr($t154 & 255);
C2810::f2810(($l3 + 104) & 0xFFFFFFFF, 7, $l14, $l5, $l0, $l10, $l7, 0, 0, $l2);
$t155 = $l3 + 108; if ($t155 < 0 || $t155 + 4 > $__astroCompiler_N) __oob($t155);
$t156 = $l4 + 20; $t157 = unpack('V', $__astroCompiler_M, $t155)[1]; if ($t156 < 0 || $t156 + 4 > $__astroCompiler_N) __oob($t156);
$__astroCompiler_M[$t156] = chr($t157 & 255); $__astroCompiler_M[$t156 + 1] = chr(($t157 >> 8) & 255); $__astroCompiler_M[$t156 + 2] = chr(($t157 >> 16) & 255); $__astroCompiler_M[$t156 + 3] = chr(($t157 >> 24) & 255);
$t158 = $l4 + 16; $t159 = 15; if ($t158 < 0 || $t158 + 1 > $__astroCompiler_N) __oob($t158);
$__astroCompiler_M[$t158] = chr($t159 & 255);
$t160 = $l2 + 352; if ($t160 < 0 || $t160 + 4 > $__astroCompiler_N) __oob($t160);
C2616::f2616(($l3 + 96) & 0xFFFFFFFF, $l1, unpack('V', $__astroCompiler_M, $t160)[1]);
$t161 = $l2 + 352; if ($t161 < 0 || $t161 + 4 > $__astroCompiler_N) __oob($t161);
$t162 = $l3 + 96; if ($t162 < 0 || $t162 + 1 > $__astroCompiler_N) __oob($t162);
$t163 = $l3 + 100; if ($t163 < 0 || $t163 + 4 > $__astroCompiler_N) __oob($t163);
C2777::f2777(($l3 + 88) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t161)[1], $l8, $l12, $l11, $l9, ($l6 + 4294967283) & 0xFFFFFFFF, ord($__astroCompiler_M[$t162]), unpack('V', $__astroCompiler_M, $t163)[1]);
$t164 = $l3 + 92; if ($t164 < 0 || $t164 + 4 > $__astroCompiler_N) __oob($t164);
$t165 = $l1 + 4; $t166 = unpack('V', $__astroCompiler_M, $t164)[1]; if ($t165 < 0 || $t165 + 4 > $__astroCompiler_N) __oob($t165);
$__astroCompiler_M[$t165] = chr($t166 & 255); $__astroCompiler_M[$t165 + 1] = chr(($t166 >> 8) & 255); $__astroCompiler_M[$t165 + 2] = chr(($t166 >> 16) & 255); $__astroCompiler_M[$t165 + 3] = chr(($t166 >> 24) & 255);
$t167 = $l1; $t168 = 21; if ($t167 < 0 || $t167 + 1 > $__astroCompiler_N) __oob($t167);
$__astroCompiler_M[$t167] = chr($t168 & 255);
break 10;
} while (false);
C11753::f11753(1094512, 40, 1098556);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1094512, 40, 1098540);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1096276);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1098524);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1094512, 40, 1098608);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1094512, 40, 1098592);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t169 = $l3 + 176; if ($t169 < 0 || $t169 + 1 > $__astroCompiler_N) __oob($t169);
$t170 = $l3 + 180; if ($t170 < 0 || $t170 + 4 > $__astroCompiler_N) __oob($t170);
C2810::f2810(($l3 + 80) & 0xFFFFFFFF, 7, $l9, $l5, $l0, ord($__astroCompiler_M[$t169]), unpack('V', $__astroCompiler_M, $t170)[1], 0, 0, $l2);
$t171 = $l3 + 84; if ($t171 < 0 || $t171 + 4 > $__astroCompiler_N) __oob($t171);
$t172 = $l4 + 20; $t173 = unpack('V', $__astroCompiler_M, $t171)[1]; if ($t172 < 0 || $t172 + 4 > $__astroCompiler_N) __oob($t172);
$__astroCompiler_M[$t172] = chr($t173 & 255); $__astroCompiler_M[$t172 + 1] = chr(($t173 >> 8) & 255); $__astroCompiler_M[$t172 + 2] = chr(($t173 >> 16) & 255); $__astroCompiler_M[$t172 + 3] = chr(($t173 >> 24) & 255);
$t174 = $l4 + 16; $t175 = 15; if ($t174 < 0 || $t174 + 1 > $__astroCompiler_N) __oob($t174);
$__astroCompiler_M[$t174] = chr($t175 & 255);
break 3;
} while (false);
do {
do {
$t176 = $l8 & 1;
if ($t176) { break 1; }
$t177 = C2820::f2820($l7);
$l4 = $t177;
break 2;
} while (false);
$t178 = C2821::f2821($l7, $l2);
$l4 = $t178;
} while (false);
$t179 = $l4 + 8; if ($t179 < 0 || $t179 + 8 > $__astroCompiler_N) __oob($t179);
$l18 = unpack('P', $__astroCompiler_M, $t179)[1];
$t180 = $l4; if ($t180 < 0 || $t180 + 8 > $__astroCompiler_N) __oob($t180);
$t181 = $l3 + 288; $t182 = unpack('P', $__astroCompiler_M, $t180)[1]; if ($t181 < 0 || $t181 + 8 > $__astroCompiler_N) __oob($t181);
__st64($__astroCompiler_M, $t181, $t182);
$t183 = $l3 + 296; $t184 = $l18; if ($t183 < 0 || $t183 + 8 > $__astroCompiler_N) __oob($t183);
__st64($__astroCompiler_M, $t183, $t184);
} while (false);
do {
do {
$t185 = ($l6 === 0);
if ($t185) { break 1; }
$t186 = $l6; if ($t186 < 0 || $t186 + 8 > $__astroCompiler_N) __oob($t186);
$t187 = $l3 + 304; $t188 = unpack('P', $__astroCompiler_M, $t186)[1]; if ($t187 < 0 || $t187 + 8 > $__astroCompiler_N) __oob($t187);
__st64($__astroCompiler_M, $t187, $t188);
$t189 = $l6 + 8; if ($t189 < 0 || $t189 + 8 > $__astroCompiler_N) __oob($t189);
$t190 = $l3 + 312; $t191 = unpack('P', $__astroCompiler_M, $t189)[1]; if ($t190 < 0 || $t190 + 8 > $__astroCompiler_N) __oob($t190);
__st64($__astroCompiler_M, $t190, $t191);
break 2;
} while (false);
$t192 = $l3 + 304; $t193 = 0; if ($t192 < 0 || $t192 + 4 > $__astroCompiler_N) __oob($t192);
$__astroCompiler_M[$t192] = chr($t193 & 255); $__astroCompiler_M[$t192 + 1] = chr(($t193 >> 8) & 255); $__astroCompiler_M[$t192 + 2] = chr(($t193 >> 16) & 255); $__astroCompiler_M[$t192 + 3] = chr(($t193 >> 24) & 255);
} while (false);
do {
do {
$t194 = ($l5 === 0);
if ($t194) { break 1; }
$t195 = $l5; if ($t195 < 0 || $t195 + 8 > $__astroCompiler_N) __oob($t195);
$l18 = unpack('P', $__astroCompiler_M, $t195)[1];
$t196 = $l3 + 320; $t197 = $l18; if ($t196 < 0 || $t196 + 8 > $__astroCompiler_N) __oob($t196);
__st64($__astroCompiler_M, $t196, $t197);
$t198 = $l5 + 8; if ($t198 < 0 || $t198 + 8 > $__astroCompiler_N) __oob($t198);
$t199 = $l3 + 328; $t200 = unpack('P', $__astroCompiler_M, $t198)[1]; if ($t199 < 0 || $t199 + 8 > $__astroCompiler_N) __oob($t199);
__st64($__astroCompiler_M, $t199, $t200);
$l8 = (($l18 & 0xFFFFFFFF)) ? (($l3 + 320) & 0xFFFFFFFF) : 0;
break 2;
} while (false);
$l8 = 0;
$t201 = $l3 + 320; $t202 = 0; if ($t201 < 0 || $t201 + 4 > $__astroCompiler_N) __oob($t201);
$__astroCompiler_M[$t201] = chr($t202 & 255); $__astroCompiler_M[$t201 + 1] = chr(($t202 >> 8) & 255); $__astroCompiler_M[$t201 + 2] = chr(($t202 >> 16) & 255); $__astroCompiler_M[$t201 + 3] = chr(($t202 >> 24) & 255);
} while (false);
$t203 = $l3 + 304; if ($t203 < 0 || $t203 + 4 > $__astroCompiler_N) __oob($t203);
$l14 = unpack('V', $__astroCompiler_M, $t203)[1];
$t204 = $l3 + 288; if ($t204 < 0 || $t204 + 4 > $__astroCompiler_N) __oob($t204);
$l6 = unpack('V', $__astroCompiler_M, $t204)[1];
$t205 = $l2 + 352; if ($t205 < 0 || $t205 + 4 > $__astroCompiler_N) __oob($t205);
C2616::f2616(($l3 + 72) & 0xFFFFFFFF, $l1, unpack('V', $__astroCompiler_M, $t205)[1]);
$t206 = $l3 + 72; if ($t206 < 0 || $t206 + 1 > $__astroCompiler_N) __oob($t206);
$t207 = ((ord($__astroCompiler_M[$t206])) !== 12);
if ($t207) { break 2; }
$t208 = $l3 + 76; if ($t208 < 0 || $t208 + 4 > $__astroCompiler_N) __oob($t208);
$l4 = unpack('V', $__astroCompiler_M, $t208)[1];
$t209 = $l4 + 8; if ($t209 < 0 || $t209 + 1 > $__astroCompiler_N) __oob($t209);
$t210 = ((ord($__astroCompiler_M[$t209])) !== 50);
if ($t210) { break 3; }
$l0 = ($l6) ? (($l3 + 288) & 0xFFFFFFFF) : 0;
$t211 = $l4 + 20; if ($t211 < 0 || $t211 + 4 > $__astroCompiler_N) __oob($t211);
$l10 = unpack('V', $__astroCompiler_M, $t211)[1];
$t212 = $l4 + 16; if ($t212 < 0 || $t212 + 1 > $__astroCompiler_N) __oob($t212);
$l11 = ord($__astroCompiler_M[$t212]);
$t213 = $l4 + 4; if ($t213 < 0 || $t213 + 4 > $__astroCompiler_N) __oob($t213);
$l12 = unpack('V', $__astroCompiler_M, $t213)[1];
$t214 = $l4; if ($t214 < 0 || $t214 + 4 > $__astroCompiler_N) __oob($t214);
$l13 = unpack('V', $__astroCompiler_M, $t214)[1];
$t215 = $l4 + 12; if ($t215 < 0 || $t215 + 4 > $__astroCompiler_N) __oob($t215);
$l6 = unpack('V', $__astroCompiler_M, $t215)[1];
$t216 = $l6 + 28; if ($t216 < 0 || $t216 + 4 > $__astroCompiler_N) __oob($t216);
$l5 = unpack('V', $__astroCompiler_M, $t216)[1];
$t217 = $l6 + 24; if ($t217 < 0 || $t217 + 4 > $__astroCompiler_N) __oob($t217);
$l7 = unpack('V', $__astroCompiler_M, $t217)[1];
$t218 = $l6 + 12; if ($t218 < 0 || $t218 + 4 > $__astroCompiler_N) __oob($t218);
$l9 = unpack('V', $__astroCompiler_M, $t218)[1];
$t219 = $l6 + 8; if ($t219 < 0 || $t219 + 1 > $__astroCompiler_N) __oob($t219);
$l6 = ord($__astroCompiler_M[$t219]);
do {
do {
$t220 = $l4 + 28; if ($t220 < 0 || $t220 + 1 > $__astroCompiler_N) __oob($t220);
$l4 = ord($__astroCompiler_M[$t220]);
$l15 = $l4 & 255;
$t221 = ($l15 === 0);
if ($t221) { break 1; }
$l14 = ($l14) ? (($l3 + 304) & 0xFFFFFFFF) : 0;
C6183::f6183(($l3 + 64) & 0xFFFFFFFF, $l6, $l9);
$t222 = $l3 + 64; if ($t222 < 0 || $t222 + 1 > $__astroCompiler_N) __oob($t222);
$t223 = $l3 + 68; if ($t223 < 0 || $t223 + 4 > $__astroCompiler_N) __oob($t223);
C2819::f2819(($l3 + 336) & 0xFFFFFFFF, ord($__astroCompiler_M[$t222]), unpack('V', $__astroCompiler_M, $t223)[1], 0, $l2);
$t224 = $l3 + 348; if ($t224 < 0 || $t224 + 4 > $__astroCompiler_N) __oob($t224);
$l6 = unpack('V', $__astroCompiler_M, $t224)[1];
$t225 = $l3 + 344; if ($t225 < 0 || $t225 + 1 > $__astroCompiler_N) __oob($t225);
$l9 = ord($__astroCompiler_M[$t225]);
$t226 = $l3 + 340; if ($t226 < 0 || $t226 + 4 > $__astroCompiler_N) __oob($t226);
$l16 = unpack('V', $__astroCompiler_M, $t226)[1];
$t227 = $l3 + 336; if ($t227 < 0 || $t227 + 1 > $__astroCompiler_N) __oob($t227);
$l17 = ord($__astroCompiler_M[$t227]);
do {
$t228 = ($l15 > 12);
if ($t228) { break 1; }
C2800::f2800(($l3 + 56) & 0xFFFFFFFF, $l7, $l5, $l0, $l14, $l9, $l6, $l2);
$t229 = $l2 + 352; if ($t229 < 0 || $t229 + 4 > $__astroCompiler_N) __oob($t229);
$t230 = $l3 + 56; if ($t230 < 0 || $t230 + 1 > $__astroCompiler_N) __oob($t230);
$t231 = $l3 + 60; if ($t231 < 0 || $t231 + 4 > $__astroCompiler_N) __oob($t231);
C2774::f2774(($l3 + 48) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t229)[1], 0, 0, ord($__astroCompiler_M[$t230]), unpack('V', $__astroCompiler_M, $t231)[1], ($l4 + 7) & 0xFFFFFFFF, $l11, $l10);
$t232 = $l3 + 52; if ($t232 < 0 || $t232 + 4 > $__astroCompiler_N) __oob($t232);
C2805::f2805(($l3 + 40) & 0xFFFFFFFF, $l7, $l5, $l0, $l8, $l17, $l16, 14, unpack('V', $__astroCompiler_M, $t232)[1], $l13, $l12, $l2);
$t233 = $l3 + 44; if ($t233 < 0 || $t233 + 4 > $__astroCompiler_N) __oob($t233);
$l4 = unpack('V', $__astroCompiler_M, $t233)[1];
$t234 = $l3 + 40; if ($t234 < 0 || $t234 + 1 > $__astroCompiler_N) __oob($t234);
$l2 = ord($__astroCompiler_M[$t234]);
break 3;
} while (false);
do {
$l4 = ($l4 + 4294967283) & 0xFFFFFFFF;
$t235 = (($l4 & 255) > 2);
if ($t235) { break 1; }
C2800::f2800(($l3 + 32) & 0xFFFFFFFF, $l7, $l5, $l0, $l14, $l17, $l16, $l2);
$t236 = $l3 + 36; if ($t236 < 0 || $t236 + 4 > $__astroCompiler_N) __oob($t236);
$l14 = unpack('V', $__astroCompiler_M, $t236)[1];
$t237 = $l3 + 32; if ($t237 < 0 || $t237 + 1 > $__astroCompiler_N) __oob($t237);
$l15 = ord($__astroCompiler_M[$t237]);
C2805::f2805(($l3 + 24) & 0xFFFFFFFF, $l7, $l5, $l0, $l8, $l9, $l6, $l11, $l10, 0, 0, $l2);
$t238 = $l2 + 352; if ($t238 < 0 || $t238 + 4 > $__astroCompiler_N) __oob($t238);
$t239 = $l3 + 24; if ($t239 < 0 || $t239 + 1 > $__astroCompiler_N) __oob($t239);
$t240 = $l3 + 28; if ($t240 < 0 || $t240 + 4 > $__astroCompiler_N) __oob($t240);
C2777::f2777(($l3 + 16) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t238)[1], $l13, $l12, $l15, $l14, $l4, ord($__astroCompiler_M[$t239]), unpack('V', $__astroCompiler_M, $t240)[1]);
$l2 = 21;
$t241 = $l3 + 20; if ($t241 < 0 || $t241 + 4 > $__astroCompiler_N) __oob($t241);
$l4 = unpack('V', $__astroCompiler_M, $t241)[1];
break 3;
} while (false);
C11753::f11753(1094512, 40, 1098624);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C2805::f2805(($l3 + 8) & 0xFFFFFFFF, $l7, $l5, $l0, $l8, $l6, $l9, $l11, $l10, $l13, $l12, $l2);
$t242 = $l3 + 12; if ($t242 < 0 || $t242 + 4 > $__astroCompiler_N) __oob($t242);
$l4 = unpack('V', $__astroCompiler_M, $t242)[1];
$t243 = $l3 + 8; if ($t243 < 0 || $t243 + 1 > $__astroCompiler_N) __oob($t243);
$l2 = ord($__astroCompiler_M[$t243]);
} while (false);
$t244 = $l1; $t245 = $l2; if ($t244 < 0 || $t244 + 1 > $__astroCompiler_N) __oob($t244);
$__astroCompiler_M[$t244] = chr($t245 & 255);
$t246 = $l1 + 4; $t247 = $l4; if ($t246 < 0 || $t246 + 4 > $__astroCompiler_N) __oob($t246);
$__astroCompiler_M[$t246] = chr($t247 & 255); $__astroCompiler_M[$t246 + 1] = chr(($t247 >> 8) & 255); $__astroCompiler_M[$t246 + 2] = chr(($t247 >> 16) & 255); $__astroCompiler_M[$t246 + 3] = chr(($t247 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l3 + 352) & 0xFFFFFFFF;
return;
} while (false);
C11753::f11753(1094512, 40, 1098656);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1094512, 40, 1098640);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
