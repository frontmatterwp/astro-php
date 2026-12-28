<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8896 {
public static function f8896($l0, $l1, $l2, $l3) {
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
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l4 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = (unpack('V', $__astroCompiler_M, $t0)[1]); if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l5 = ord($__astroCompiler_M[$t1]);
C10022::f10022(($l4 + 28) & 0xFFFFFFFF, $l2, $l3);
$t2 = $l4 + 32; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l10 = unpack('g', $__astroCompiler_M, $t2)[1];
do {
do {
do {
do {
$t3 = $l4 + 28; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l1 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l1 === 4294967294);
if ($t4) { break 1; }
$t5 = $l4 + 45; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$t6 = $l4 + 16; $t7 = unpack('P', $__astroCompiler_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$t8 = $l4 + 52; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l4 + 23; $t10 = unpack('V', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l4 + 44; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$l2 = ord($__astroCompiler_M[$t11]);
$t12 = $l4 + 40; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l11 = unpack('g', $__astroCompiler_M, $t12)[1];
$t13 = $l4 + 36; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l12 = unpack('g', $__astroCompiler_M, $t13)[1];
$t14 = $l4 + 56; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l3 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l4 + 60; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l5 = unpack('V', $__astroCompiler_M, $t15)[1];
break 2;
} while (false);
$l6 = 0;
do {
$t16 = (($l5 & 1) === 0);
if ($t16) { break 1; }
$t17 = ($l10 != $l10);
if ($t17) { break 1; }
$t18 = $l3; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = unpack('V', $__astroCompiler_M, $t18)[1];
if ($t19) { break 1; }
$t20 = $l2 + 5; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$l5 = ord($__astroCompiler_M[$t20]);
$t21 = $l2; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l1 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = $l1 + 28; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l7 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = $l1 + 24; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l8 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = $l1 + 20; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l9 = unpack('V', $__astroCompiler_M, $t24)[1];
C7555::f7555(($l4 + 64) & 0xFFFFFFFF, $l2);
do {
$t25 = $l4 + 64; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l6 = (int)(((unpack('V', $__astroCompiler_M, $t25)[1]) === 4294967295));
$t26 = $l6;
if ($t26) { break 1; }
$t27 = $l2 + 5; $t28 = $l5; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255);
$t29 = $l2; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l1 = unpack('V', $__astroCompiler_M, $t29)[1];
$t30 = $l1 + 28; $t31 = $l7; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l1 + 24; $t33 = $l8; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l1 + 20; $t35 = $l9; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
} while (false);
C7422::f7422(($l4 + 64) & 0xFFFFFFFF);
} while (false);
C10023::f10023(($l4 + 28) & 0xFFFFFFFF, $l2, $l3, 100.0);
$t36 = $l4 + 32; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l13 = unpack('g', $__astroCompiler_M, $t36)[1];
do {
$t37 = $l4 + 28; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l1 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = ($l1 === 4294967294);
if ($t38) { break 1; }
$t39 = $l4 + 45; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
$t40 = $l4 + 16; $t41 = unpack('P', $__astroCompiler_M, $t39)[1]; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
__st64($__astroCompiler_M, $t40, $t41);
$t42 = $l4 + 52; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = $l4 + 23; $t44 = unpack('V', $__astroCompiler_M, $t42)[1]; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l4 + 44; if ($t45 < 0 || $t45 + 1 > $__astroCompiler_N) __oob($t45);
$l2 = ord($__astroCompiler_M[$t45]);
$t46 = $l4 + 40; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l11 = unpack('g', $__astroCompiler_M, $t46)[1];
$t47 = $l4 + 36; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l12 = unpack('g', $__astroCompiler_M, $t47)[1];
$t48 = $l4 + 56; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l3 = unpack('V', $__astroCompiler_M, $t48)[1];
$t49 = $l4 + 60; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l5 = unpack('V', $__astroCompiler_M, $t49)[1];
$l10 = $l13;
break 2;
} while (false);
do {
$t50 = ($l6 === 0);
if ($t50) { break 1; }
C7555::f7555(($l4 + 28) & 0xFFFFFFFF, $l2);
$l1 = 4294967295;
$t51 = $l4 + 28; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l7 = unpack('V', $__astroCompiler_M, $t51)[1];
$t52 = ($l7 === 4294967295);
if ($t52) { break 1; }
$t53 = $l4 + 41; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
$t54 = $l4 + 16; $t55 = unpack('P', $__astroCompiler_M, $t53)[1]; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
__st64($__astroCompiler_M, $t54, $t55);
$t56 = $l4 + 48; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$t57 = $l4 + 23; $t58 = unpack('V', $__astroCompiler_M, $t56)[1]; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l4 + 40; if ($t59 < 0 || $t59 + 1 > $__astroCompiler_N) __oob($t59);
$l2 = ord($__astroCompiler_M[$t59]);
$t60 = $l4 + 36; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$l11 = unpack('g', $__astroCompiler_M, $t60)[1];
$t61 = $l4 + 32; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$l12 = unpack('g', $__astroCompiler_M, $t61)[1];
$t62 = $l4 + 52; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$l3 = unpack('V', $__astroCompiler_M, $t62)[1];
$t63 = $l4 + 56; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$l5 = unpack('V', $__astroCompiler_M, $t63)[1];
$l10 = unpack('g', pack('V', $l7))[1];
break 2;
} while (false);
C10023::f10023(($l4 + 28) & 0xFFFFFFFF, $l2, $l3, 100.0);
$t64 = $l4 + 32; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$l14 = unpack('g', $__astroCompiler_M, $t64)[1];
do {
$t65 = $l4 + 28; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$l1 = unpack('V', $__astroCompiler_M, $t65)[1];
$t66 = ($l1 === 4294967294);
if ($t66) { break 1; }
$t67 = $l4 + 45; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
$t68 = $l4 + 16; $t69 = unpack('P', $__astroCompiler_M, $t67)[1]; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
__st64($__astroCompiler_M, $t68, $t69);
$t70 = $l4 + 52; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$t71 = $l4 + 23; $t72 = unpack('V', $__astroCompiler_M, $t70)[1]; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l4 + 44; if ($t73 < 0 || $t73 + 1 > $__astroCompiler_N) __oob($t73);
$l2 = ord($__astroCompiler_M[$t73]);
$t74 = $l4 + 40; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$l11 = unpack('g', $__astroCompiler_M, $t74)[1];
$t75 = $l4 + 36; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$l12 = unpack('g', $__astroCompiler_M, $t75)[1];
$t76 = $l4 + 56; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$l3 = unpack('V', $__astroCompiler_M, $t76)[1];
$t77 = $l4 + 60; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$l5 = unpack('V', $__astroCompiler_M, $t77)[1];
$l10 = $l14;
break 2;
} while (false);
$l11 = (($l13 < (0.0))) ? (0.0) : $l13;
$l11 = (($l11 > (100.0))) ? (100.0) : $l11;
$l12 = (($l14 < (0.0))) ? (0.0) : $l14;
$l12 = (($l12 > (100.0))) ? (100.0) : $l12;
$l1 = (int)(($l12 == $l12));
$t78 = ($l6 ^ 1) | (((int)(($l11 == $l11))) & $l1);
if ($t78) { break 2; }
C7511::f7511(($l4 + 8) & 0xFFFFFFFF, $l2);
$l1 = 33;
$t79 = $l4 + 12; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$l5 = unpack('V', $__astroCompiler_M, $t79)[1];
$t80 = $l4 + 8; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$l3 = unpack('V', $__astroCompiler_M, $t80)[1];
} while (false);
$t81 = $l4 + 23; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$t82 = $l0 + 24; $t83 = unpack('V', $__astroCompiler_M, $t81)[1]; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255); $__astroCompiler_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroCompiler_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroCompiler_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l4 + 16; if ($t84 < 0 || $t84 + 8 > $__astroCompiler_N) __oob($t84);
$t85 = $l0 + 17; $t86 = unpack('P', $__astroCompiler_M, $t84)[1]; if ($t85 < 0 || $t85 + 8 > $__astroCompiler_N) __oob($t85);
__st64($__astroCompiler_M, $t85, $t86);
$t87 = $l0 + 32; $t88 = $l5; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$__astroCompiler_M[$t87] = chr($t88 & 255); $__astroCompiler_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroCompiler_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroCompiler_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = $l0 + 28; $t90 = $l3; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255); $__astroCompiler_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroCompiler_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroCompiler_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l0 + 16; $t92 = $l2; if ($t91 < 0 || $t91 + 1 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255);
$t93 = $l0 + 12; $t94 = $l11; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
__stb($__astroCompiler_M, $t93, pack('g', $t94));
$t95 = $l0 + 8; $t96 = $l12; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
__stb($__astroCompiler_M, $t95, pack('g', $t96));
$t97 = $l0 + 4; $t98 = $l10; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
__stb($__astroCompiler_M, $t97, pack('g', $t98));
$t99 = $l0; $t100 = $l1; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$__astroCompiler_M[$t99] = chr($t100 & 255); $__astroCompiler_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroCompiler_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroCompiler_M[$t99 + 3] = chr(($t100 >> 24) & 255);
break 2;
} while (false);
do {
do {
$t101 = $l6;
if ($t101) { break 1; }
C10405::f10405(($l4 + 28) & 0xFFFFFFFF, $l2, $l3);
$t102 = $l4 + 32; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$l13 = unpack('g', $__astroCompiler_M, $t102)[1];
$t103 = $l4 + 28; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$l2 = unpack('V', $__astroCompiler_M, $t103)[1];
$t104 = ($l2 === 4294967294);
if ($t104) { break 2; }
$t105 = $l4 + 60; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$t106 = $l0 + 32; $t107 = unpack('V', $__astroCompiler_M, $t105)[1]; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$__astroCompiler_M[$t106] = chr($t107 & 255); $__astroCompiler_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroCompiler_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroCompiler_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = $l4 + 52; if ($t108 < 0 || $t108 + 8 > $__astroCompiler_N) __oob($t108);
$t109 = $l0 + 24; $t110 = unpack('P', $__astroCompiler_M, $t108)[1]; if ($t109 < 0 || $t109 + 8 > $__astroCompiler_N) __oob($t109);
__st64($__astroCompiler_M, $t109, $t110);
$t111 = $l4 + 44; if ($t111 < 0 || $t111 + 8 > $__astroCompiler_N) __oob($t111);
$t112 = $l0 + 16; $t113 = unpack('P', $__astroCompiler_M, $t111)[1]; if ($t112 < 0 || $t112 + 8 > $__astroCompiler_N) __oob($t112);
__st64($__astroCompiler_M, $t112, $t113);
$t114 = $l4 + 36; if ($t114 < 0 || $t114 + 8 > $__astroCompiler_N) __oob($t114);
$t115 = $l0 + 8; $t116 = unpack('P', $__astroCompiler_M, $t114)[1]; if ($t115 < 0 || $t115 + 8 > $__astroCompiler_N) __oob($t115);
__st64($__astroCompiler_M, $t115, $t116);
$t117 = $l0 + 4; $t118 = $l13; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
__stb($__astroCompiler_M, $t117, pack('g', $t118));
$t119 = $l0; $t120 = $l2; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$__astroCompiler_M[$t119] = chr($t120 & 255); $__astroCompiler_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroCompiler_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroCompiler_M[$t119 + 3] = chr(($t120 >> 24) & 255);
break 3;
} while (false);
C10406::f10406(($l4 + 28) & 0xFFFFFFFF, $l2, $l3);
$t121 = $l4 + 32; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$l13 = unpack('g', $__astroCompiler_M, $t121)[1];
$t122 = $l4 + 28; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$l2 = unpack('V', $__astroCompiler_M, $t122)[1];
$t123 = ($l2 === 4294967294);
if ($t123) { break 1; }
$t124 = $l4 + 60; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$t125 = $l0 + 32; $t126 = unpack('V', $__astroCompiler_M, $t124)[1]; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$__astroCompiler_M[$t125] = chr($t126 & 255); $__astroCompiler_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroCompiler_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroCompiler_M[$t125 + 3] = chr(($t126 >> 24) & 255);
$t127 = $l4 + 52; if ($t127 < 0 || $t127 + 8 > $__astroCompiler_N) __oob($t127);
$t128 = $l0 + 24; $t129 = unpack('P', $__astroCompiler_M, $t127)[1]; if ($t128 < 0 || $t128 + 8 > $__astroCompiler_N) __oob($t128);
__st64($__astroCompiler_M, $t128, $t129);
$t130 = $l4 + 44; if ($t130 < 0 || $t130 + 8 > $__astroCompiler_N) __oob($t130);
$t131 = $l0 + 16; $t132 = unpack('P', $__astroCompiler_M, $t130)[1]; if ($t131 < 0 || $t131 + 8 > $__astroCompiler_N) __oob($t131);
__st64($__astroCompiler_M, $t131, $t132);
$t133 = $l4 + 36; if ($t133 < 0 || $t133 + 8 > $__astroCompiler_N) __oob($t133);
$t134 = $l0 + 8; $t135 = unpack('P', $__astroCompiler_M, $t133)[1]; if ($t134 < 0 || $t134 + 8 > $__astroCompiler_N) __oob($t134);
__st64($__astroCompiler_M, $t134, $t135);
$t136 = $l0 + 4; $t137 = $l13; if ($t136 < 0 || $t136 + 4 > $__astroCompiler_N) __oob($t136);
__stb($__astroCompiler_M, $t136, pack('g', $t137));
$t138 = $l0; $t139 = $l2; if ($t138 < 0 || $t138 + 4 > $__astroCompiler_N) __oob($t138);
$__astroCompiler_M[$t138] = chr($t139 & 255); $__astroCompiler_M[$t138 + 1] = chr(($t139 >> 8) & 255); $__astroCompiler_M[$t138 + 2] = chr(($t139 >> 16) & 255); $__astroCompiler_M[$t138 + 3] = chr(($t139 >> 24) & 255);
break 2;
} while (false);
$t140 = $l4 + 40; $t141 = $l13; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
__stb($__astroCompiler_M, $t140, pack('g', $t141));
$t142 = $l4 + 36; $t143 = $l12; if ($t142 < 0 || $t142 + 4 > $__astroCompiler_N) __oob($t142);
__stb($__astroCompiler_M, $t142, pack('g', $t143));
$t144 = $l4 + 32; $t145 = $l11; if ($t144 < 0 || $t144 + 4 > $__astroCompiler_N) __oob($t144);
__stb($__astroCompiler_M, $t144, pack('g', $t145));
$t146 = $l4 + 28; $t147 = $l10; if ($t146 < 0 || $t146 + 4 > $__astroCompiler_N) __oob($t146);
__stb($__astroCompiler_M, $t146, pack('g', $t147));
do {
do {
do {
$t148 = ((int)(($l10 != $l10))) | ((int)(($l11 != $l11)));
if ($t148) { break 1; }
$t149 = ((int)(($l13 == $l13))) & $l1;
if ($t149) { break 2; }
} while (false);
$t150 = C7522::f7522(20);
$l2 = $t150;
$t151 = $l2; $t152 = 2; if ($t151 < 0 || $t151 + 4 > $__astroCompiler_N) __oob($t151);
$__astroCompiler_M[$t151] = chr($t152 & 255); $__astroCompiler_M[$t151 + 1] = chr(($t152 >> 8) & 255); $__astroCompiler_M[$t151 + 2] = chr(($t152 >> 16) & 255); $__astroCompiler_M[$t151 + 3] = chr(($t152 >> 24) & 255);
$t153 = $l4 + 28; if ($t153 < 0 || $t153 + 8 > $__astroCompiler_N) __oob($t153);
$t154 = $l2 + 4; $t155 = unpack('P', $__astroCompiler_M, $t153)[1]; if ($t154 < 0 || $t154 + 8 > $__astroCompiler_N) __oob($t154);
__st64($__astroCompiler_M, $t154, $t155);
$t156 = $l4 + 36; if ($t156 < 0 || $t156 + 8 > $__astroCompiler_N) __oob($t156);
$t157 = $l2 + 12; $t158 = unpack('P', $__astroCompiler_M, $t156)[1]; if ($t157 < 0 || $t157 + 8 > $__astroCompiler_N) __oob($t157);
__st64($__astroCompiler_M, $t157, $t158);
$t159 = $l4 + 67; $t160 = $l2; if ($t159 < 0 || $t159 + 4 > $__astroCompiler_N) __oob($t159);
$__astroCompiler_M[$t159] = chr($t160 & 255); $__astroCompiler_M[$t159 + 1] = chr(($t160 >> 8) & 255); $__astroCompiler_M[$t159 + 2] = chr(($t160 >> 16) & 255); $__astroCompiler_M[$t159 + 3] = chr(($t160 >> 24) & 255);
$l2 = 4;
break 2;
} while (false);
$t161 = C8937::f8937(($l4 + 28) & 0xFFFFFFFF);
$t162 = $l4 + 64; $t163 = $t161; if ($t162 < 0 || $t162 + 4 > $__astroCompiler_N) __oob($t162);
$__astroCompiler_M[$t162] = chr($t163 & 255); $__astroCompiler_M[$t162 + 1] = chr(($t163 >> 8) & 255); $__astroCompiler_M[$t162 + 2] = chr(($t163 >> 16) & 255); $__astroCompiler_M[$t162 + 3] = chr(($t163 >> 24) & 255);
$l2 = 1;
} while (false);
$t164 = $l0 + 4; $t165 = $l2; if ($t164 < 0 || $t164 + 1 > $__astroCompiler_N) __oob($t164);
$__astroCompiler_M[$t164] = chr($t165 & 255);
$t166 = $l4 + 64; if ($t166 < 0 || $t166 + 4 > $__astroCompiler_N) __oob($t166);
$t167 = $l0 + 5; $t168 = unpack('V', $__astroCompiler_M, $t166)[1]; if ($t167 < 0 || $t167 + 4 > $__astroCompiler_N) __oob($t167);
$__astroCompiler_M[$t167] = chr($t168 & 255); $__astroCompiler_M[$t167 + 1] = chr(($t168 >> 8) & 255); $__astroCompiler_M[$t167 + 2] = chr(($t168 >> 16) & 255); $__astroCompiler_M[$t167 + 3] = chr(($t168 >> 24) & 255);
$t169 = $l4 + 67; if ($t169 < 0 || $t169 + 4 > $__astroCompiler_N) __oob($t169);
$t170 = $l0 + 8; $t171 = unpack('V', $__astroCompiler_M, $t169)[1]; if ($t170 < 0 || $t170 + 4 > $__astroCompiler_N) __oob($t170);
$__astroCompiler_M[$t170] = chr($t171 & 255); $__astroCompiler_M[$t170 + 1] = chr(($t171 >> 8) & 255); $__astroCompiler_M[$t170 + 2] = chr(($t171 >> 16) & 255); $__astroCompiler_M[$t170 + 3] = chr(($t171 >> 24) & 255);
$t172 = $l0; $t173 = 4294967294; if ($t172 < 0 || $t172 + 4 > $__astroCompiler_N) __oob($t172);
$__astroCompiler_M[$t172] = chr($t173 & 255); $__astroCompiler_M[$t172 + 1] = chr(($t173 >> 8) & 255); $__astroCompiler_M[$t172 + 2] = chr(($t173 >> 16) & 255); $__astroCompiler_M[$t172 + 3] = chr(($t173 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l4 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
