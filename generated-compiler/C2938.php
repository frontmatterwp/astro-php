<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2938 {
public static function f2938($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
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
$l23 = 0;
$l24 = 0;
$l5 = ($__astroCompiler_G0 - 176) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$t0 = $l5 + 88; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
C5931::f5931(($l5 + 64) & 0xFFFFFFFF, $l2);
$l6 = ($l1 + 16) & 0xFFFFFFFF;
$t2 = $l5 + 64; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l7 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l5 + 68; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l8 = ($l7 + (((unpack('V', $__astroCompiler_M, $t3)[1]) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l9 = ((($l5 + 104) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l10 = ((($l5 + 88) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l11 = 0;
$l12 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
$t4 = ($l7 === $l8);
if ($t4) { break 1; }
$l13 = ($l7 + 4) & 0xFFFFFFFF;
$t5 = $l13; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l14 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l5 + 144; $t7 = $l14; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l7; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = ((ord($__astroCompiler_M[$t8])) !== 32);
if ($t9) { break 2; }
do {
$t10 = $l14 + 28; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$l14 = ord($__astroCompiler_M[$t10]);
$t11 = ($l14 > 2);
if ($t11) { break 1; }
$t12 = C1174::f1174($l1, ($l5 + 144) & 0xFFFFFFFF);
$t13 = ($t12 === 0);
if ($t13) { break 3; }
$t14 = $l13; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = (unpack('V', $__astroCompiler_M, $t14)[1]) + 28; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$l14 = ord($__astroCompiler_M[$t15]);
} while (false);
$l15 = 1;
do {
$t16 = (($l14 & 255) === 4);
if ($t16) { break 1; }
$l14 = 0;
do {
$t17 = $l1 + 12; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = ((unpack('V', $__astroCompiler_M, $t17)[1]) === 0);
if ($t18) { break 1; }
$t19 = C736::f736($l6, ($l5 + 144) & 0xFFFFFFFF);
$t20 = C1175::f1175($l1, $t19, ($l5 + 144) & 0xFFFFFFFF);
$l15 = $t20;
$t21 = ($l15 === 0);
if ($t21) { break 1; }
$t22 = (($l15 + 4294967292) & 0xFFFFFFFF); if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$l14 = ord($__astroCompiler_M[$t22]);
} while (false);
$l15 = $l14 & 1;
} while (false);
C1176::f1176(($l5 + 56) & 0xFFFFFFFF, $l1, ($l5 + 144) & 0xFFFFFFFF);
do {
$t23 = $l5 + 60; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$t24 = ((ord($__astroCompiler_M[$t23])) !== 2);
if ($t24) { break 1; }
$t25 = $l13; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = (unpack('V', $__astroCompiler_M, $t25)[1]) + 28; $t27 = 2; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255);
} while (false);
$t28 = ($l11 === 0);
if ($t28) { break 3; }
$t29 = $l10; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
$t30 = $l9; $t31 = unpack('P', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
__st64($__astroCompiler_M, $t30, $t31);
$t32 = $l10 + 8; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = $l9 + 8; $t34 = unpack('V', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l5 + 104; $t36 = $l11; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
break 4;
} while (false);
do {
do {
$t37 = $l11;
if ($t37) { break 1; }
$l12 = 2;
break 2;
} while (false);
$t38 = $l10 + 8; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l7 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = $l0 + 32; $t40 = $l7; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l10; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
$l22 = unpack('P', $__astroCompiler_M, $t41)[1];
$t42 = $l0 + 24; $t43 = $l22; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
__st64($__astroCompiler_M, $t42, $t43);
$t44 = $l2; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
$l23 = unpack('P', $__astroCompiler_M, $t44)[1];
$t45 = $l2; $t46 = 4; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
__st64($__astroCompiler_M, $t45, $t46);
$t47 = $l2 + 8; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
$l24 = unpack('P', $__astroCompiler_M, $t47)[1];
$t48 = $l2 + 8; $t49 = 0; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l4 + 352; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$t51 = $l2 + 12; $t52 = unpack('V', $__astroCompiler_M, $t50)[1]; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroCompiler_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroCompiler_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l5 + 72; $t54 = $l11; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255); $__astroCompiler_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroCompiler_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroCompiler_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l5 + 76; $t56 = $l22; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
__st64($__astroCompiler_M, $t55, $t56);
$t57 = $l5 + 84; $t58 = $l7; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l5 + 160; $t60 = $l23; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
__st64($__astroCompiler_M, $t59, $t60);
$t61 = $l5 + 168; $t62 = $l24; if ($t61 < 0 || $t61 + 8 > $__astroCompiler_N) __oob($t61);
__st64($__astroCompiler_M, $t61, $t62);
C2843::f2843(($l5 + 24) & 0xFFFFFFFF, 27, $l4);
$t63 = $l4 + 352; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$l7 = unpack('V', $__astroCompiler_M, $t63)[1];
$t64 = $l5 + 28; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$l14 = unpack('V', $__astroCompiler_M, $t64)[1];
$t65 = $l5 + 24; if ($t65 < 0 || $t65 + 1 > $__astroCompiler_N) __oob($t65);
$l13 = ord($__astroCompiler_M[$t65]);
C1074::f1074(($l5 + 16) & 0xFFFFFFFF, ($l5 + 72) & 0xFFFFFFFF, $l4);
$t66 = $l5 + 20; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$l15 = unpack('V', $__astroCompiler_M, $t66)[1];
$t67 = $l4 + 352; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$l4 = unpack('V', $__astroCompiler_M, $t67)[1];
$t68 = $l5 + 156; $t69 = $l4; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l5 + 152; $t71 = 0; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l5 + 144; $t73 = 4; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
__st64($__astroCompiler_M, $t72, $t73);
C1096::f1096(($l5 + 8) & 0xFFFFFFFF, $l4, 0, 0, $l13, $l14, ($l5 + 144) & 0xFFFFFFFF);
$t74 = $l5 + 104; $t75 = 0; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
__st64($__astroCompiler_M, $t74, $t75);
$t76 = $l5 + 112; $t77 = 0; if ($t76 < 0 || $t76 + 1 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255);
$t78 = $l5 + 136; $t79 = 0; if ($t78 < 0 || $t78 + 2 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255); $__astroCompiler_M[$t78 + 1] = chr(($t79 >> 8) & 255);
$t80 = $l5 + 132; $t81 = 4294967295; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$__astroCompiler_M[$t80] = chr($t81 & 255); $__astroCompiler_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroCompiler_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroCompiler_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l5 + 124; $t83 = 15; if ($t82 < 0 || $t82 + 1 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255);
$t84 = $l5 + 120; $t85 = 0; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255); $__astroCompiler_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroCompiler_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroCompiler_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$t86 = $l5 + 116; $t87 = $l15; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$__astroCompiler_M[$t86] = chr($t87 & 255); $__astroCompiler_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroCompiler_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroCompiler_M[$t86 + 3] = chr(($t87 >> 24) & 255);
$t88 = $l5 + 12; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$t89 = $l5 + 128; $t90 = unpack('V', $__astroCompiler_M, $t88)[1]; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255); $__astroCompiler_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroCompiler_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroCompiler_M[$t89 + 3] = chr(($t90 >> 24) & 255);
C1153::f1153(($l5 + 144) & 0xFFFFFFFF, $l7, ($l5 + 104) & 0xFFFFFFFF);
$t91 = C2509::f2509($l7, 0, 0, 0, ($l5 + 144) & 0xFFFFFFFF);
C2730::f2730(($l5 + 160) & 0xFFFFFFFF, 0, 32, $t91);
$t92 = $l0 + 20; $t93 = $l11; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$__astroCompiler_M[$t92] = chr($t93 & 255); $__astroCompiler_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroCompiler_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroCompiler_M[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l5 + 168; if ($t94 < 0 || $t94 + 8 > $__astroCompiler_N) __oob($t94);
$t95 = $l0 + 8; $t96 = unpack('P', $__astroCompiler_M, $t94)[1]; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
__st64($__astroCompiler_M, $t95, $t96);
$t97 = $l5 + 160; if ($t97 < 0 || $t97 + 8 > $__astroCompiler_N) __oob($t97);
$t98 = $l0; $t99 = unpack('P', $__astroCompiler_M, $t97)[1]; if ($t98 < 0 || $t98 + 8 > $__astroCompiler_N) __oob($t98);
__st64($__astroCompiler_M, $t98, $t99);
} while (false);
$t100 = $l0 + 16; $t101 = $l12; if ($t100 < 0 || $t100 + 1 > $__astroCompiler_N) __oob($t100);
$__astroCompiler_M[$t100] = chr($t101 & 255);
$__astroCompiler_G0 = ($l5 + 176) & 0xFFFFFFFF;
return;
} while (false);
$l7 = ($l7 + 8) & 0xFFFFFFFF;
continue 3;
} while (false);
C1018::f1018(($l5 + 104) & 0xFFFFFFFF, $l4, 1096524, 8, $l3, 1);
} while (false);
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$l12 = ($l12 & 1) ? 1 : $l15;
$t102 = $l5 + 112; if ($t102 < 0 || $t102 + 8 > $__astroCompiler_N) __oob($t102);
$t103 = $l5 + 96; $t104 = unpack('P', $__astroCompiler_M, $t102)[1]; if ($t103 < 0 || $t103 + 8 > $__astroCompiler_N) __oob($t103);
__st64($__astroCompiler_M, $t103, $t104);
$t105 = $l5 + 104; if ($t105 < 0 || $t105 + 8 > $__astroCompiler_N) __oob($t105);
$l22 = unpack('P', $__astroCompiler_M, $t105)[1];
$t106 = $l5 + 88; $t107 = $l22; if ($t106 < 0 || $t106 + 8 > $__astroCompiler_N) __oob($t106);
__st64($__astroCompiler_M, $t106, $t107);
$l16 = ($l15) ? 1099789 : 1099788;
$t108 = $l13; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$l14 = unpack('V', $__astroCompiler_M, $t108)[1];
$t109 = $l14 + 12; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$l13 = __mul32((unpack('V', $__astroCompiler_M, $t109)[1]), 36);
$t110 = $l14 + 8; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$l14 = ((unpack('V', $__astroCompiler_M, $t110)[1]) + 20) & 0xFFFFFFFF;
$l11 = ($l22 & 0xFFFFFFFF);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t111 = ($l13 === 0);
if ($t111) { continue 2; }
$t112 = $l14; if ($t112 < 0 || $t112 + 1 > $__astroCompiler_N) __oob($t112);
$l15 = ord($__astroCompiler_M[$t112]);
$t113 = $l14; $t114 = 255; if ($t113 < 0 || $t113 + 1 > $__astroCompiler_N) __oob($t113);
$__astroCompiler_M[$t113] = chr($t114 & 255);
do {
$t115 = ($l15 === 255);
if ($t115) { break 1; }
do {
$t116 = $l11;
if ($t116) { break 1; }
C11809::f11809(1099772);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l17 = ($l14 + 4) & 0xFFFFFFFF;
$t117 = $l17; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$l18 = unpack('V', $__astroCompiler_M, $t117)[1];
$t118 = $l4 + 352; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$l19 = unpack('V', $__astroCompiler_M, $t118)[1];
C1075::f1075(($l5 + 48) & 0xFFFFFFFF, ($l5 + 88) & 0xFFFFFFFF, $l4);
$t119 = $l5 + 52; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$l20 = unpack('V', $__astroCompiler_M, $t119)[1];
$t120 = C1098::f1098($l16, 1);
$l21 = $t120;
$t121 = $l5 + 124; $t122 = 4294967295; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$__astroCompiler_M[$t121] = chr($t122 & 255); $__astroCompiler_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroCompiler_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroCompiler_M[$t121 + 3] = chr(($t122 >> 24) & 255);
$t123 = $l5 + 120; $t124 = $l21; if ($t123 < 0 || $t123 + 4 > $__astroCompiler_N) __oob($t123);
$__astroCompiler_M[$t123] = chr($t124 & 255); $__astroCompiler_M[$t123 + 1] = chr(($t124 >> 8) & 255); $__astroCompiler_M[$t123 + 2] = chr(($t124 >> 16) & 255); $__astroCompiler_M[$t123 + 3] = chr(($t124 >> 24) & 255);
$t125 = $l5 + 116; $t126 = 1; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$__astroCompiler_M[$t125] = chr($t126 & 255); $__astroCompiler_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroCompiler_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroCompiler_M[$t125 + 3] = chr(($t126 >> 24) & 255);
$t127 = $l5 + 112; $t128 = $l16; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$__astroCompiler_M[$t127] = chr($t128 & 255); $__astroCompiler_M[$t127 + 1] = chr(($t128 >> 8) & 255); $__astroCompiler_M[$t127 + 2] = chr(($t128 >> 16) & 255); $__astroCompiler_M[$t127 + 3] = chr(($t128 >> 24) & 255);
$t129 = $l5 + 104; $t130 = 0; if ($t129 < 0 || $t129 + 8 > $__astroCompiler_N) __oob($t129);
__st64($__astroCompiler_M, $t129, $t130);
C2472::f2472(($l5 + 40) & 0xFFFFFFFF, $l19, 0, 0, 7, $l20, ($l5 + 104) & 0xFFFFFFFF, 0);
$t131 = $l5 + 44; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$l20 = unpack('V', $__astroCompiler_M, $t131)[1];
$t132 = $l4 + 352; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
C1154::f1154(($l5 + 104) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t132)[1], $l15, $l18);
C1096::f1096(($l5 + 32) & 0xFFFFFFFF, $l19, 0, 0, 49, $l20, ($l5 + 104) & 0xFFFFFFFF);
$t133 = $l5 + 36; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$t134 = $l17; $t135 = unpack('V', $__astroCompiler_M, $t133)[1]; if ($t134 < 0 || $t134 + 4 > $__astroCompiler_N) __oob($t134);
$__astroCompiler_M[$t134] = chr($t135 & 255); $__astroCompiler_M[$t134 + 1] = chr(($t135 >> 8) & 255); $__astroCompiler_M[$t134 + 2] = chr(($t135 >> 16) & 255); $__astroCompiler_M[$t134 + 3] = chr(($t135 >> 24) & 255);
$t136 = $l14; $t137 = 15; if ($t136 < 0 || $t136 + 1 > $__astroCompiler_N) __oob($t136);
$__astroCompiler_M[$t136] = chr($t137 & 255);
} while (false);
$l13 = ($l13 + 4294967260) & 0xFFFFFFFF;
$l14 = ($l14 + 36) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
