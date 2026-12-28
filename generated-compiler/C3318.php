<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3318 {
public static function f3318($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 320) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 21);
if ($t1) { break 1; }
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = (unpack('V', $__astroCompiler_M, $t2)[1]) + 28; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) !== 2);
if ($t4) { break 1; }
$t5 = $l2 + 352; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l4 = unpack('V', $__astroCompiler_M, $t5)[1];
C2616::f2616(($l3 + 120) & 0xFFFFFFFF, $l1, $l4);
do {
do {
do {
do {
$t6 = $l3 + 120; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = ((ord($__astroCompiler_M[$t6])) !== 21);
if ($t7) { break 1; }
$t8 = $l3 + 124; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l5 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l5 + 24; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$t10 = $l3 + 152; $t11 = unpack('P', $__astroCompiler_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
$t12 = $l5 + 16; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$t13 = $l3 + 144; $t14 = unpack('P', $__astroCompiler_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
$t15 = $l5 + 8; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
$l9 = unpack('P', $__astroCompiler_M, $t15)[1];
$t16 = $l3 + 136; $t17 = $l9; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
__st64($__astroCompiler_M, $t16, $t17);
$t18 = $l5; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
$t19 = $l3 + 128; $t20 = unpack('P', $__astroCompiler_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
__st64($__astroCompiler_M, $t19, $t20);
do {
$l6 = ($l9 & 0xFFFFFFFF);
$l5 = $l6 & 255;
$t21 = ($l5 === 7);
if ($t21) { break 1; }
$t22 = ($l5 !== 27);
if ($t22) { break 3; }
$t23 = $l3 + 140; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l5 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = $l5; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l6 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = $l5 + 4; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l7 = unpack('V', $__astroCompiler_M, $t25)[1];
C2471::f2471(($l3 + 112) & 0xFFFFFFFF, $l4, $l6, $l7);
$t26 = $l3 + 116; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l8 = unpack('V', $__astroCompiler_M, $t26)[1];
C2471::f2471(($l3 + 104) & 0xFFFFFFFF, $l4, $l6, $l7);
$t27 = $l3 + 108; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = $l3 + 144; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$t29 = $l3 + 148; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = $l3 + 128; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = $l3 + 132; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
C2932::f2932(($l3 + 96) & 0xFFFFFFFF, 27, $l5, 27, $l8, 27, unpack('V', $__astroCompiler_M, $t27)[1], ord($__astroCompiler_M[$t28]), unpack('V', $__astroCompiler_M, $t29)[1], unpack('V', $__astroCompiler_M, $t30)[1], unpack('V', $__astroCompiler_M, $t31)[1], $l2);
$t32 = $l3 + 100; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l5 = unpack('V', $__astroCompiler_M, $t32)[1];
break 4;
} while (false);
$l7 = ($l2 + 224) & 0xFFFFFFFF;
$t33 = $l3 + 140; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l5 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = C1091::f1091($l5);
$t35 = C1092::f1092($l7, $t34);
$t36 = $t35 + 8; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l4 = unpack('V', $__astroCompiler_M, $t36)[1];
$t37 = ($l4 === 0);
if ($t37) { break 2; }
C5705::f5705(($l3 + 176) & 0xFFFFFFFF, $l7, $l4);
$t38 = C2467::f2467(($l3 + 176) & 0xFFFFFFFF);
$t39 = $t38;
if ($t39) { break 2; }
$t40 = $l3 + 188; $t41 = $l4; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l5 + 16; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = $l3 + 184; $t44 = unpack('V', $__astroCompiler_M, $t42)[1]; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l5 + 8; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
$t46 = $l3 + 176; $t47 = unpack('P', $__astroCompiler_M, $t45)[1]; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
__st64($__astroCompiler_M, $t46, $t47);
$t48 = $l5; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l4 = unpack('V', $__astroCompiler_M, $t48)[1];
$t49 = $l5 + 4; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l6 = unpack('V', $__astroCompiler_M, $t49)[1];
C1076::f1076(($l3 + 88) & 0xFFFFFFFF, ($l3 + 176) & 0xFFFFFFFF, $l4, $l6, $l2);
$t50 = $l3 + 92; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l7 = unpack('V', $__astroCompiler_M, $t50)[1];
C1076::f1076(($l3 + 80) & 0xFFFFFFFF, ($l3 + 176) & 0xFFFFFFFF, $l4, $l6, $l2);
$t51 = $l3 + 84; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$t52 = $l3 + 144; if ($t52 < 0 || $t52 + 1 > $__astroCompiler_N) __oob($t52);
$t53 = $l3 + 148; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$t54 = $l3 + 128; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$t55 = $l3 + 132; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
C2932::f2932(($l3 + 72) & 0xFFFFFFFF, 7, $l5, 7, $l7, 7, unpack('V', $__astroCompiler_M, $t51)[1], ord($__astroCompiler_M[$t52]), unpack('V', $__astroCompiler_M, $t53)[1], unpack('V', $__astroCompiler_M, $t54)[1], unpack('V', $__astroCompiler_M, $t55)[1], $l2);
$t56 = $l3 + 76; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$l5 = unpack('V', $__astroCompiler_M, $t56)[1];
break 3;
} while (false);
C11753::f11753(1094512, 40, 1111464);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = ($l3 + 136) & 0xFFFFFFFF;
C2724::f2724(($l3 + 64) & 0xFFFFFFFF, $l2, 0);
do {
do {
$t57 = $l3 + 64; if ($t57 < 0 || $t57 + 2 > $__astroCompiler_N) __oob($t57);
$l7 = (ord($__astroCompiler_M[$t57]) | (ord($__astroCompiler_M[$t57 + 1]) << 8));
$t58 = ($l7 === 119);
if ($t58) { break 1; }
$t59 = $l2 + 312; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$l4 = unpack('V', $__astroCompiler_M, $t59)[1];
break 2;
} while (false);
$t60 = C3442::f3442(($l2 + 224) & 0xFFFFFFFF, 12);
$l4 = $t60;
} while (false);
C1016::f1016(($l3 + 160) & 0xFFFFFFFF, $l2, $l5, $l4, 1);
$t61 = $l2 + 352; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$l5 = unpack('V', $__astroCompiler_M, $t61)[1];
C1069::f1069(($l3 + 56) & 0xFFFFFFFF, ($l3 + 160) & 0xFFFFFFFF, $l2);
$t62 = $l3 + 60; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$t63 = $l3 + 140; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
C1394::f1394(($l3 + 48) & 0xFFFFFFFF, $l5, 0, 0, 0, unpack('V', $__astroCompiler_M, $t62)[1], $l6, unpack('V', $__astroCompiler_M, $t63)[1]);
$t64 = $l3 + 52; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$l5 = unpack('V', $__astroCompiler_M, $t64)[1];
C1075::f1075(($l3 + 40) & 0xFFFFFFFF, ($l3 + 160) & 0xFFFFFFFF, $l2);
$t65 = $l3 + 44; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$l6 = unpack('V', $__astroCompiler_M, $t65)[1];
C1075::f1075(($l3 + 32) & 0xFFFFFFFF, ($l3 + 160) & 0xFFFFFFFF, $l2);
$t66 = $l3 + 36; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$t67 = $l3 + 144; if ($t67 < 0 || $t67 + 1 > $__astroCompiler_N) __oob($t67);
$t68 = $l3 + 148; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$t69 = $l3 + 128; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$t70 = $l3 + 132; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
C2932::f2932(($l3 + 24) & 0xFFFFFFFF, 12, $l5, 7, $l6, 7, unpack('V', $__astroCompiler_M, $t66)[1], ord($__astroCompiler_M[$t67]), unpack('V', $__astroCompiler_M, $t68)[1], unpack('V', $__astroCompiler_M, $t69)[1], unpack('V', $__astroCompiler_M, $t70)[1], $l2);
$t71 = $l3 + 28; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$l5 = unpack('V', $__astroCompiler_M, $t71)[1];
do {
$t72 = ($l7 === 119);
if ($t72) { break 1; }
$t73 = $l2 + 352; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
C1316::f1316(($l2 + 104) & 0xFFFFFFFF, ($l3 + 160) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t73)[1]);
break 2;
} while (false);
C1074::f1074(($l3 + 16) & 0xFFFFFFFF, ($l3 + 160) & 0xFFFFFFFF, $l2);
$t74 = $l3 + 20; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$l6 = unpack('V', $__astroCompiler_M, $t74)[1];
$t75 = $l3 + 216; $t76 = 280379760050175; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
__st64($__astroCompiler_M, $t75, $t76);
$t77 = $l3 + 208; $t78 = 0; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
__st64($__astroCompiler_M, $t77, $t78);
$t79 = $l3 + 204; $t80 = $l6; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255); $__astroCompiler_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroCompiler_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroCompiler_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l3 + 200; $t82 = 0; if ($t81 < 0 || $t81 + 1 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255);
$t83 = $l3 + 192; $t84 = 0; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l3 + 184; $t86 = 4; if ($t85 < 0 || $t85 + 8 > $__astroCompiler_N) __oob($t85);
__st64($__astroCompiler_M, $t85, $t86);
$t87 = $l3 + 176; $t88 = 0; if ($t87 < 0 || $t87 + 8 > $__astroCompiler_N) __oob($t87);
__st64($__astroCompiler_M, $t87, $t88);
$t89 = $l2 + 352; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$l6 = unpack('V', $__astroCompiler_M, $t89)[1];
$t90 = $l3 + 196; $t91 = $l6; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$__astroCompiler_M[$t90] = chr($t91 & 255); $__astroCompiler_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroCompiler_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroCompiler_M[$t90 + 3] = chr(($t91 >> 24) & 255);
C1152::f1152(($l3 + 232) & 0xFFFFFFFF, $l6, ($l3 + 176) & 0xFFFFFFFF);
$t92 = $l3 + 256; $t93 = 2; if ($t92 < 0 || $t92 + 1 > $__astroCompiler_N) __oob($t92);
$__astroCompiler_M[$t92] = chr($t93 & 255);
$t94 = $l3 + 248; $t95 = -4294967296; if ($t94 < 0 || $t94 + 8 > $__astroCompiler_N) __oob($t94);
__st64($__astroCompiler_M, $t94, $t95);
$t96 = $l3 + 224; $t97 = 0; if ($t96 < 0 || $t96 + 8 > $__astroCompiler_N) __oob($t96);
__st64($__astroCompiler_M, $t96, $t97);
$t98 = $l2 + 352; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$l6 = unpack('V', $__astroCompiler_M, $t98)[1];
C1395::f1395(($l3 + 8) & 0xFFFFFFFF, $l6, 0, 0, 18, $l5);
$t99 = $l3 + 12; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
C1155::f1155(($l3 + 284) & 0xFFFFFFFF, $l6, 6, unpack('V', $__astroCompiler_M, $t99)[1]);
$t100 = $l3 + 300; $t101 = 4294967295; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$__astroCompiler_M[$t100] = chr($t101 & 255); $__astroCompiler_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroCompiler_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroCompiler_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l3 + 280; $t103 = $l6; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255); $__astroCompiler_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroCompiler_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroCompiler_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l3 + 276; $t105 = 0; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255); $__astroCompiler_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroCompiler_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroCompiler_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l3 + 268; $t107 = 4; if ($t106 < 0 || $t106 + 8 > $__astroCompiler_N) __oob($t106);
__st64($__astroCompiler_M, $t106, $t107);
$t108 = $l3 + 260; $t109 = 0; if ($t108 < 0 || $t108 + 8 > $__astroCompiler_N) __oob($t108);
__st64($__astroCompiler_M, $t108, $t109);
$t110 = $l2 + 352; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$t111 = C1120::f1120(unpack('V', $__astroCompiler_M, $t110)[1], ($l3 + 224) & 0xFFFFFFFF, ($l3 + 260) & 0xFFFFFFFF, $l4);
$l5 = $t111;
$t112 = $l2 + 352; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$l2 = unpack('V', $__astroCompiler_M, $t112)[1];
$t113 = $l3 + 316; $t114 = $l2; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$__astroCompiler_M[$t113] = chr($t114 & 255); $__astroCompiler_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroCompiler_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroCompiler_M[$t113 + 3] = chr(($t114 >> 24) & 255);
$t115 = $l3 + 312; $t116 = 0; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$__astroCompiler_M[$t115] = chr($t116 & 255); $__astroCompiler_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroCompiler_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroCompiler_M[$t115 + 3] = chr(($t116 >> 24) & 255);
$t117 = $l3 + 304; $t118 = 4; if ($t117 < 0 || $t117 + 8 > $__astroCompiler_N) __oob($t117);
__st64($__astroCompiler_M, $t117, $t118);
C1096::f1096($l3, $l2, 0, 0, 11, $l5, ($l3 + 304) & 0xFFFFFFFF);
$t119 = $l3 + 4; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$l5 = unpack('V', $__astroCompiler_M, $t119)[1];
$l2 = 15;
break 2;
} while (false);
$l2 = 18;
} while (false);
$t120 = $l1 + 4; $t121 = $l5; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$__astroCompiler_M[$t120] = chr($t121 & 255); $__astroCompiler_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroCompiler_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroCompiler_M[$t120 + 3] = chr(($t121 >> 24) & 255);
$t122 = $l1; $t123 = $l2; if ($t122 < 0 || $t122 + 1 > $__astroCompiler_N) __oob($t122);
$__astroCompiler_M[$t122] = chr($t123 & 255);
} while (false);
$__astroCompiler_G0 = ($l3 + 320) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
