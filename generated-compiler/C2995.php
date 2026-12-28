<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2995 {
public static function f2995($l0, $l1, $l2, $l3) {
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
$l4 = ($__astroCompiler_G0 - 192) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = $l2 + 52; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l2 + 52; $t2 = 0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroCompiler_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroCompiler_M[$t1 + 3] = chr(($t2 >> 24) & 255);
do {
do {
do {
do {
do {
do {
$t3 = ($l5 === 0);
if ($t3) { break 1; }
$t4 = $l2 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l6 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l2; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l7 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l2 + 44; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l3 + 352; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = C2620::f2620(unpack('V', $__astroCompiler_M, $t6)[1], unpack('V', $__astroCompiler_M, $t7)[1]);
$l8 = $t8;
$t9 = $l2 + 16; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$l17 = unpack('P', $__astroCompiler_M, $t9)[1];
$t10 = $l2 + 16; $t11 = 0; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l2 + 32; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = $l4 + 144; $t14 = unpack('V', $__astroCompiler_M, $t12)[1]; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l2 + 24; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
$t16 = $l4 + 136; $t17 = unpack('P', $__astroCompiler_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
__st64($__astroCompiler_M, $t16, $t17);
$t18 = $l4 + 128; $t19 = $l17; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
__st64($__astroCompiler_M, $t18, $t19);
$t20 = $l2 + 8; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
$t21 = $l4 + 120; $t22 = unpack('P', $__astroCompiler_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
__st64($__astroCompiler_M, $t21, $t22);
do {
do {
do {
do {
$l9 = ($l17 & 0xFFFFFFFF);
$t23 = $l9;
if ($t23) { break 1; }
$t24 = C2994::f2994($l8);
$t25 = ($t24 === 0);
if ($t25) { break 2; }
} while (false);
$l10 = ($l3 + 224) & 0xFFFFFFFF;
$t26 = $l3 + 308; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = C3434::f3434($l10, unpack('V', $__astroCompiler_M, $t26)[1], 4);
$l11 = $t27;
$t28 = $l2 + 60; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l12 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = $l2 + 60; $t30 = $l11; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = ($l12 === 0);
if ($t31) { break 5; }
C5782::f5782($l10, $l12, $l11);
$l13 = ($l9) ? (($l4 + 120) & 0xFFFFFFFF) : 0;
do {
$t32 = ($l9 === 0);
if ($t32) { break 1; }
$t33 = $l4 + 92; $t34 = $l11; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l4 + 88; $t36 = $l3; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
C1824::f1824(($l4 + 88) & 0xFFFFFFFF, ($l4 + 120) & 0xFFFFFFFF);
$t37 = C2561::f2561(($l4 + 120) & 0xFFFFFFFF);
$t38 = C2562::f2562($l10, $t37);
$t39 = $t38; $t40 = 32; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
} while (false);
C2991::f2991(($l4 + 56) & 0xFFFFFFFF, $l13, $l11, 1, $l3);
$t41 = C3434::f3434($l10, $l11, 4);
$l13 = $t41;
$t42 = C2992::f2992($l8, $l13, $l3);
$l14 = $t42;
$t43 = $l3 + 352; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$t44 = unpack('V', $__astroCompiler_M, $t43)[1];
$t45 = C2993::f2993(($l4 + 56) & 0xFFFFFFFF, $l3);
C1155::f1155(($l4 + 72) & 0xFFFFFFFF, $t44, 12, $t45);
$t46 = $l3 + 352; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l15 = unpack('V', $__astroCompiler_M, $t46)[1];
$t47 = $l4 + 100; $t48 = $l15; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l4 + 96; $t50 = 0; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l4 + 88; $t52 = 4; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
__st64($__astroCompiler_M, $t51, $t52);
$t53 = C2778::f2778($l15, 0, 0, ($l4 + 88) & 0xFFFFFFFF, ($l4 + 72) & 0xFFFFFFFF);
$l15 = $t53;
$t54 = ($l9 === 0);
if ($t54) { break 2; }
$t55 = $l4 + 120; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
$l17 = unpack('P', $__astroCompiler_M, $t55)[1];
$t56 = $l4 + 96; $t57 = $l9; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l4 + 88; $t59 = $l17; if ($t58 < 0 || $t58 + 8 > $__astroCompiler_N) __oob($t58);
__st64($__astroCompiler_M, $t58, $t59);
$t60 = $l4 + 132; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
$t61 = $l4 + 100; $t62 = unpack('P', $__astroCompiler_M, $t60)[1]; if ($t61 < 0 || $t61 + 8 > $__astroCompiler_N) __oob($t61);
__st64($__astroCompiler_M, $t61, $t62);
$t63 = $l4 + 140; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
$t64 = $l4 + 108; $t65 = unpack('P', $__astroCompiler_M, $t63)[1]; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
__st64($__astroCompiler_M, $t64, $t65);
break 3;
} while (false);
$t66 = $l2 + 60; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$l11 = unpack('V', $__astroCompiler_M, $t66)[1];
$t67 = $l2 + 60; $t68 = 0; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255); $__astroCompiler_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroCompiler_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroCompiler_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = ($l11 === 0);
if ($t69) { break 5; }
C2996::f2996(($l4 + 48) & 0xFFFFFFFF, $l1, $l8, $l5, $l11, $l3);
$t70 = $l4 + 52; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$l2 = unpack('V', $__astroCompiler_M, $t70)[1];
break 8;
} while (false);
C2997::f2997(($l4 + 176) & 0xFFFFFFFF, $l3);
do {
$t71 = $l4 + 176; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$l16 = unpack('V', $__astroCompiler_M, $t71)[1];
$t72 = $l16;
if ($t72) { break 1; }
$t73 = $l4 + 96; $t74 = 0; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255); $__astroCompiler_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroCompiler_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroCompiler_M[$t73 + 3] = chr(($t74 >> 24) & 255);
break 2;
} while (false);
$t75 = $l4 + 180; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
$t76 = $l4 + 168; $t77 = unpack('P', $__astroCompiler_M, $t75)[1]; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
__st64($__astroCompiler_M, $t76, $t77);
$t78 = $l4 + 164; $t79 = $l16; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255); $__astroCompiler_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroCompiler_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroCompiler_M[$t78 + 3] = chr(($t79 >> 24) & 255);
C3432::f3432(($l4 + 176) & 0xFFFFFFFF, $l10, ($l4 + 164) & 0xFFFFFFFF, $l11, 32);
$t80 = $l4 + 88; $t81 = 0; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
__st64($__astroCompiler_M, $t80, $t81);
$t82 = $l4 + 108; $t83 = 4294967295; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255); $__astroCompiler_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroCompiler_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroCompiler_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l4 + 176; if ($t84 < 0 || $t84 + 8 > $__astroCompiler_N) __oob($t84);
$t85 = $l4 + 96; $t86 = unpack('P', $__astroCompiler_M, $t84)[1]; if ($t85 < 0 || $t85 + 8 > $__astroCompiler_N) __oob($t85);
__st64($__astroCompiler_M, $t85, $t86);
$t87 = $l4 + 184; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$t88 = $l4 + 104; $t89 = unpack('V', $__astroCompiler_M, $t87)[1]; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$__astroCompiler_M[$t88] = chr($t89 & 255); $__astroCompiler_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroCompiler_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroCompiler_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l4 + 188; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$t91 = $l4 + 112; $t92 = unpack('V', $__astroCompiler_M, $t90)[1]; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255); $__astroCompiler_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroCompiler_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroCompiler_M[$t91 + 3] = chr(($t92 >> 24) & 255);
} while (false);
$t93 = C2989::f2989(($l4 + 88) & 0xFFFFFFFF, $l14, $l15, $l13, $l3);
$l10 = $t93;
C2998::f2998(($l4 + 40) & 0xFFFFFFFF, $l1, ($l4 + 56) & 0xFFFFFFFF, $l8, $l5, $l12, $l3);
$t94 = $l4 + 44; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$l12 = unpack('V', $__astroCompiler_M, $t94)[1];
$t95 = $l4 + 40; if ($t95 < 0 || $t95 + 1 > $__astroCompiler_N) __oob($t95);
$l8 = ord($__astroCompiler_M[$t95]);
do {
do {
$t96 = $l9;
if ($t96) { break 1; }
$t97 = $l3 + 352; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
C2773::f2773(($l4 + 16) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t97)[1], 0, 0, 19, $l10);
$t98 = $l3 + 352; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$l11 = unpack('V', $__astroCompiler_M, $t98)[1];
$t99 = $l4 + 20; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$t100 = $l4 + 100; $t101 = unpack('V', $__astroCompiler_M, $t99)[1]; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$__astroCompiler_M[$t100] = chr($t101 & 255); $__astroCompiler_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroCompiler_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroCompiler_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l4 + 96; $t103 = 12; if ($t102 < 0 || $t102 + 1 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255);
$t104 = $l4 + 92; $t105 = $l12; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255); $__astroCompiler_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroCompiler_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroCompiler_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l4 + 88; $t107 = $l8; if ($t106 < 0 || $t106 + 1 > $__astroCompiler_N) __oob($t106);
$__astroCompiler_M[$t106] = chr($t107 & 255);
C1141::f1141(($l4 + 148) & 0xFFFFFFFF, $l11, ($l4 + 88) & 0xFFFFFFFF);
break 2;
} while (false);
$t108 = $l10 + 16; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$t109 = ((unpack('V', $__astroCompiler_M, $t108)[1]) === 0);
if ($t109) { break 5; }
$l11 = ($l10 + 16) & 0xFFFFFFFF;
$t110 = $l11 + 8; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$t111 = $l4 + 96; $t112 = unpack('V', $__astroCompiler_M, $t110)[1]; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$__astroCompiler_M[$t111] = chr($t112 & 255); $__astroCompiler_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroCompiler_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroCompiler_M[$t111 + 3] = chr(($t112 >> 24) & 255);
$t113 = $l11; if ($t113 < 0 || $t113 + 8 > $__astroCompiler_N) __oob($t113);
$t114 = $l4 + 88; $t115 = unpack('P', $__astroCompiler_M, $t113)[1]; if ($t114 < 0 || $t114 + 8 > $__astroCompiler_N) __oob($t114);
__st64($__astroCompiler_M, $t114, $t115);
$t116 = C2561::f2561(($l10 + 8) & 0xFFFFFFFF);
C2719::f2719(($l4 + 32) & 0xFFFFFFFF, $l3, 0, 0, ($l4 + 88) & 0xFFFFFFFF, $t116, 1);
$t117 = $l3 + 352; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$t118 = $l4 + 36; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
C2773::f2773(($l4 + 24) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t117)[1], 0, 0, 7, unpack('V', $__astroCompiler_M, $t118)[1]);
$t119 = $l4 + 28; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$l1 = unpack('V', $__astroCompiler_M, $t119)[1];
do {
do {
$t120 = $l3 + 352; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$l5 = unpack('V', $__astroCompiler_M, $t120)[1];
$t121 = $l5 + 8; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$l9 = unpack('V', $__astroCompiler_M, $t121)[1];
$t122 = $l9 + 16; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$l11 = unpack('V', $__astroCompiler_M, $t122)[1];
$t123 = ($l11 < 24);
if ($t123) { break 1; }
$l11 = (($l11 + 4294967272) & 0xFFFFFFFF) & 4294967292;
$t124 = $l9; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$t125 = ($l11 < (unpack('V', $__astroCompiler_M, $t124)[1]));
if ($t125) { break 1; }
$t126 = $l9 + 16; $t127 = $l11; if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
$__astroCompiler_M[$t126] = chr($t127 & 255); $__astroCompiler_M[$t126 + 1] = chr(($t127 >> 8) & 255); $__astroCompiler_M[$t126 + 2] = chr(($t127 >> 16) & 255); $__astroCompiler_M[$t126 + 3] = chr(($t127 >> 24) & 255);
break 2;
} while (false);
$t128 = C7214::f7214($l5, 4, 24);
$l11 = $t128;
$t129 = ($l11 === 0);
if ($t129) { break 7; }
} while (false);
$t130 = $l11 + 20; $t131 = $l1; if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
$__astroCompiler_M[$t130] = chr($t131 & 255); $__astroCompiler_M[$t130 + 1] = chr(($t131 >> 8) & 255); $__astroCompiler_M[$t130 + 2] = chr(($t131 >> 16) & 255); $__astroCompiler_M[$t130 + 3] = chr(($t131 >> 24) & 255);
$t132 = $l11 + 16; $t133 = 12; if ($t132 < 0 || $t132 + 1 > $__astroCompiler_N) __oob($t132);
$__astroCompiler_M[$t132] = chr($t133 & 255);
$t134 = $l11 + 12; $t135 = $l10; if ($t134 < 0 || $t134 + 4 > $__astroCompiler_N) __oob($t134);
$__astroCompiler_M[$t134] = chr($t135 & 255); $__astroCompiler_M[$t134 + 1] = chr(($t135 >> 8) & 255); $__astroCompiler_M[$t134 + 2] = chr(($t135 >> 16) & 255); $__astroCompiler_M[$t134 + 3] = chr(($t135 >> 24) & 255);
$t136 = $l11 + 8; $t137 = 33; if ($t136 < 0 || $t136 + 1 > $__astroCompiler_N) __oob($t136);
$__astroCompiler_M[$t136] = chr($t137 & 255);
$t138 = $l11 + 4; $t139 = $l12; if ($t138 < 0 || $t138 + 4 > $__astroCompiler_N) __oob($t138);
$__astroCompiler_M[$t138] = chr($t139 & 255); $__astroCompiler_M[$t138 + 1] = chr(($t139 >> 8) & 255); $__astroCompiler_M[$t138 + 2] = chr(($t139 >> 16) & 255); $__astroCompiler_M[$t138 + 3] = chr(($t139 >> 24) & 255);
$t140 = $l11; $t141 = $l8; if ($t140 < 0 || $t140 + 1 > $__astroCompiler_N) __oob($t140);
$__astroCompiler_M[$t140] = chr($t141 & 255);
$t142 = $l4 + 160; $t143 = $l5; if ($t142 < 0 || $t142 + 4 > $__astroCompiler_N) __oob($t142);
$__astroCompiler_M[$t142] = chr($t143 & 255); $__astroCompiler_M[$t142 + 1] = chr(($t143 >> 8) & 255); $__astroCompiler_M[$t142 + 2] = chr(($t143 >> 16) & 255); $__astroCompiler_M[$t142 + 3] = chr(($t143 >> 24) & 255);
$t144 = $l4 + 152; $t145 = 12884901891; if ($t144 < 0 || $t144 + 8 > $__astroCompiler_N) __oob($t144);
__st64($__astroCompiler_M, $t144, $t145);
$t146 = $l4 + 148; $t147 = $l11; if ($t146 < 0 || $t146 + 4 > $__astroCompiler_N) __oob($t146);
$__astroCompiler_M[$t146] = chr($t147 & 255); $__astroCompiler_M[$t146 + 1] = chr(($t147 >> 8) & 255); $__astroCompiler_M[$t146 + 2] = chr(($t147 >> 16) & 255); $__astroCompiler_M[$t146 + 3] = chr(($t147 >> 24) & 255);
} while (false);
$t148 = $l2 + 65; $t149 = 0; if ($t148 < 0 || $t148 + 2 > $__astroCompiler_N) __oob($t148);
$__astroCompiler_M[$t148] = chr($t149 & 255); $__astroCompiler_M[$t148 + 1] = chr(($t149 >> 8) & 255);
$t150 = $l3 + 352; if ($t150 < 0 || $t150 + 4 > $__astroCompiler_N) __oob($t150);
$l11 = unpack('V', $__astroCompiler_M, $t150)[1];
$t151 = $l4 + 100; $t152 = $l11; if ($t151 < 0 || $t151 + 4 > $__astroCompiler_N) __oob($t151);
$__astroCompiler_M[$t151] = chr($t152 & 255); $__astroCompiler_M[$t151 + 1] = chr(($t152 >> 8) & 255); $__astroCompiler_M[$t151 + 2] = chr(($t152 >> 16) & 255); $__astroCompiler_M[$t151 + 3] = chr(($t152 >> 24) & 255);
$t153 = $l4 + 96; $t154 = 0; if ($t153 < 0 || $t153 + 4 > $__astroCompiler_N) __oob($t153);
$__astroCompiler_M[$t153] = chr($t154 & 255); $__astroCompiler_M[$t153 + 1] = chr(($t154 >> 8) & 255); $__astroCompiler_M[$t153 + 2] = chr(($t154 >> 16) & 255); $__astroCompiler_M[$t153 + 3] = chr(($t154 >> 24) & 255);
$t155 = $l4 + 88; $t156 = 4; if ($t155 < 0 || $t155 + 8 > $__astroCompiler_N) __oob($t155);
__st64($__astroCompiler_M, $t155, $t156);
$t157 = C2778::f2778($l11, 0, 0, ($l4 + 88) & 0xFFFFFFFF, ($l4 + 148) & 0xFFFFFFFF);
$t158 = $l2 + 52; $t159 = $t157; if ($t158 < 0 || $t158 + 4 > $__astroCompiler_N) __oob($t158);
$__astroCompiler_M[$t158] = chr($t159 & 255); $__astroCompiler_M[$t158 + 1] = chr(($t159 >> 8) & 255); $__astroCompiler_M[$t158 + 2] = chr(($t159 >> 16) & 255); $__astroCompiler_M[$t158 + 3] = chr(($t159 >> 24) & 255);
$t160 = $l3 + 352; if ($t160 < 0 || $t160 + 4 > $__astroCompiler_N) __oob($t160);
$t161 = C2623::f2623($l2, unpack('V', $__astroCompiler_M, $t160)[1]);
$l2 = $t161;
$t162 = $l3 + 352; if ($t162 < 0 || $t162 + 4 > $__astroCompiler_N) __oob($t162);
$l3 = unpack('V', $__astroCompiler_M, $t162)[1];
$t163 = $l4 + 100; $t164 = $l3; if ($t163 < 0 || $t163 + 4 > $__astroCompiler_N) __oob($t163);
$__astroCompiler_M[$t163] = chr($t164 & 255); $__astroCompiler_M[$t163 + 1] = chr(($t164 >> 8) & 255); $__astroCompiler_M[$t163 + 2] = chr(($t164 >> 16) & 255); $__astroCompiler_M[$t163 + 3] = chr(($t164 >> 24) & 255);
$t165 = $l4 + 96; $t166 = 0; if ($t165 < 0 || $t165 + 4 > $__astroCompiler_N) __oob($t165);
$__astroCompiler_M[$t165] = chr($t166 & 255); $__astroCompiler_M[$t165 + 1] = chr(($t166 >> 8) & 255); $__astroCompiler_M[$t165 + 2] = chr(($t166 >> 16) & 255); $__astroCompiler_M[$t165 + 3] = chr(($t166 >> 24) & 255);
$t167 = $l4 + 88; $t168 = 4; if ($t167 < 0 || $t167 + 8 > $__astroCompiler_N) __oob($t167);
__st64($__astroCompiler_M, $t167, $t168);
C1104::f1104(($l4 + 8) & 0xFFFFFFFF, $l3, $l7, $l6, 19, $l2, ($l4 + 88) & 0xFFFFFFFF, 1);
$t169 = $l4 + 12; if ($t169 < 0 || $t169 + 4 > $__astroCompiler_N) __oob($t169);
$l2 = unpack('V', $__astroCompiler_M, $t169)[1];
break 6;
} while (false);
C11809::f11809(1100808);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1100840);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1100824);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1100856);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t170 = $l0; $t171 = 15; if ($t170 < 0 || $t170 + 1 > $__astroCompiler_N) __oob($t170);
$__astroCompiler_M[$t170] = chr($t171 & 255);
$t172 = $l0 + 4; $t173 = $l2; if ($t172 < 0 || $t172 + 4 > $__astroCompiler_N) __oob($t172);
$__astroCompiler_M[$t172] = chr($t173 & 255); $__astroCompiler_M[$t172 + 1] = chr(($t173 >> 8) & 255); $__astroCompiler_M[$t172 + 2] = chr(($t173 >> 16) & 255); $__astroCompiler_M[$t172 + 3] = chr(($t173 >> 24) & 255);
$__astroCompiler_G0 = ($l4 + 192) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
