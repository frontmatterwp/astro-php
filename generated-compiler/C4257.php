<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4257 {
public static function f4257($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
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
$l10 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l10;
$t0 = $l10 + 60; $t1 = $l4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l10 + 56; $t3 = $l3; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
$l11 = 0;
do {
$t4 = $l1 + 552; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ((ord($__astroCompiler_M[$t4])) !== 1);
if ($t5) { break 1; }
$t6 = C4185::f4185($l1);
$l11 = $t6;
} while (false);
$l12 = 255;
do {
$t7 = C3601::f3601($l1, 103);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
$t9 = $l1 + 553; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$l13 = ord($__astroCompiler_M[$t9]);
$t10 = $l1 + 553; $t11 = ($l13 & 248) | 1; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255);
C4047::f4047(($l10 + 48) & 0xFFFFFFFF, $l1);
$t12 = $l10 + 52; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l14 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l10 + 48; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$l12 = ord($__astroCompiler_M[$t13]);
$t14 = $l1 + 553; $t15 = $l13; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255);
} while (false);
$t16 = $l10 + 68; $t17 = $l14; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l10 + 64; $t19 = $l12; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255);
do {
do {
do {
$t20 = $l1 + 296; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
$l13 = ((unpack('P', $__astroCompiler_M, $t20)[1]) & 0xFFFFFFFF);
$t21 = (($l13 & 255) === 134);
if ($t21) { break 1; }
$t22 = $l1 + 288; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
$l22 = unpack('P', $__astroCompiler_M, $t22)[1];
$t23 = C4015::f4015($l1);
$t24 = $t23;
if ($t24) { break 2; }
C3562::f3562(($l10 + 40) & 0xFFFFFFFF, $l13);
$t25 = $l10 + 40; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = $l10 + 44; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = C4017::f4017(1115500, 1, unpack('V', $__astroCompiler_M, $t25)[1], unpack('V', $__astroCompiler_M, $t26)[1], ($l22 & 0xFFFFFFFF), ((__shru64($l22, 32)) & 0xFFFFFFFF));
C3543::f3543(($l10 + 32) & 0xFFFFFFFF, $l1, $t27);
$t28 = $l10 + 36; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l1 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = $l10 + 32; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$l8 = ord($__astroCompiler_M[$t29]);
break 3;
} while (false);
C3604::f3604($l1);
} while (false);
$t30 = C4239::f4239($l8, 0);
$l13 = $t30;
$t31 = C4239::f4239($l8, 10);
$l15 = $t31;
do {
$t32 = $l5;
if ($t32) { break 1; }
C5968::f5968(($l10 + 80) & 0xFFFFFFFF, ($l10 + 56) & 0xFFFFFFFF);
$t33 = $l10 + 80; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l16 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = ($l16 === 0);
if ($t34) { break 1; }
$t35 = $l10 + 84; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$t36 = $l10 + 76; $t37 = unpack('V', $__astroCompiler_M, $t35)[1]; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l10 + 72; $t39 = $l16; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l10 + 92; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l16 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = $l10 + 88; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l17 = unpack('V', $__astroCompiler_M, $t41)[1];
do {
$t42 = C3936::f3936(($l10 + 72) & 0xFFFFFFFF, 1114404);
$t43 = ($t42 === 0);
if ($t43) { break 1; }
$t44 = C4258::f4258($l17, $l16);
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t44);
} while (false);
$t45 = ($l15 === 0);
if ($t45) { break 1; }
$t46 = C3936::f3936(($l10 + 72) & 0xFFFFFFFF, 1115492);
$t47 = ($t46 === 0);
if ($t47) { break 1; }
$t48 = $l1 + 553; if ($t48 < 0 || $t48 + 1 > $__astroCompiler_N) __oob($t48);
$t49 = (ord($__astroCompiler_M[$t48])) & 64;
if ($t49) { break 1; }
$t50 = C4237::f4237($l17, $l16);
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t50);
} while (false);
do {
$t51 = (($l13 & ((int)((($l12 & 255) !== 255)))) === 0);
if ($t51) { break 1; }
C5968::f5968(($l10 + 80) & 0xFFFFFFFF, ($l10 + 56) & 0xFFFFFFFF);
do {
do {
$t52 = $l10 + 80; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l16 = unpack('V', $__astroCompiler_M, $t52)[1];
$t53 = ($l16 === 0);
if ($t53) { break 1; }
$t54 = $l10 + 92; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l17 = unpack('V', $__astroCompiler_M, $t54)[1];
$t55 = $l10 + 88; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l18 = unpack('V', $__astroCompiler_M, $t55)[1];
$t56 = $l10 + 84; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$l19 = unpack('V', $__astroCompiler_M, $t56)[1];
break 2;
} while (false);
$t57 = $l1 + 308; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$l16 = unpack('V', $__astroCompiler_M, $t57)[1];
$t58 = $l1 + 304; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$l19 = unpack('V', $__astroCompiler_M, $t58)[1];
C6306::f6306(($l10 + 24) & 0xFFFFFFFF, ($l10 + 56) & 0xFFFFFFFF);
$t59 = $l10 + 24; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$l18 = unpack('V', $__astroCompiler_M, $t59)[1];
$t60 = $l10 + 28; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$l17 = unpack('V', $__astroCompiler_M, $t60)[1];
C3087::f3087(($l10 + 16) & 0xFFFFFFFF, $l19, $l16, $l18, $l17, 1114428);
$t61 = $l10 + 20; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$l19 = unpack('V', $__astroCompiler_M, $t61)[1];
$t62 = $l10 + 16; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$l16 = unpack('V', $__astroCompiler_M, $t62)[1];
} while (false);
$t63 = C4259::f4259($l16, $l19, $l18, $l17);
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t63);
} while (false);
do {
$t64 = $l1 + 553; if ($t64 < 0 || $t64 + 1 > $__astroCompiler_N) __oob($t64);
$t65 = (((ord($__astroCompiler_M[$t64])) & 64) === 0);
if ($t65) { break 1; }
$t66 = (($l12 & 255) === 255);
if ($t66) { break 1; }
$t67 = C4239::f4239($l8, 9);
$l16 = $t67;
do {
$t68 = $l11;
if ($t68) { break 1; }
$t69 = $l16;
if ($t69) { break 2; }
} while (false);
C6306::f6306(($l10 + 8) & 0xFFFFFFFF, ($l10 + 64) & 0xFFFFFFFF);
$t70 = $l10 + 8; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$t71 = $l10 + 12; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$t72 = C4186::f4186(unpack('V', $__astroCompiler_M, $t70)[1], unpack('V', $__astroCompiler_M, $t71)[1]);
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t72);
} while (false);
$t73 = $l1 + 548; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$l16 = unpack('V', $__astroCompiler_M, $t73)[1];
$t74 = C4239::f4239($l8, 4);
$l17 = $t74;
$t75 = C4239::f4239($l8, 12);
$l18 = $t75;
$t76 = $l6; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$l6 = unpack('V', $__astroCompiler_M, $t76)[1];
$t77 = C4239::f4239($l8, 9);
$l19 = $t77;
$t78 = C4254::f4254($l8);
$l20 = $t78;
do {
do {
do {
$t79 = $l1 + 544; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$l21 = unpack('V', $__astroCompiler_M, $t79)[1];
$t80 = $l21 + 8; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$l8 = unpack('V', $__astroCompiler_M, $t80)[1];
$t81 = $l8 + 16; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$l1 = unpack('V', $__astroCompiler_M, $t81)[1];
$t82 = ($l1 < 60);
if ($t82) { break 1; }
$l1 = (($l1 + 4294967236) & 0xFFFFFFFF) & 4294967292;
$t83 = $l8; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$t84 = ($l1 < (unpack('V', $__astroCompiler_M, $t83)[1]));
if ($t84) { break 1; }
$t85 = $l8 + 16; $t86 = $l1; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255); $__astroCompiler_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroCompiler_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroCompiler_M[$t85 + 3] = chr(($t86 >> 24) & 255);
break 2;
} while (false);
$t87 = C7214::f7214($l21, 4, 60);
$l1 = $t87;
$t88 = ($l1 === 0);
if ($t88) { break 2; }
} while (false);
$t89 = $l1 + 4; $t90 = $l16; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255); $__astroCompiler_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroCompiler_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroCompiler_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l1; $t92 = $l2; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255); $__astroCompiler_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroCompiler_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroCompiler_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l1 + 56; $t94 = $l20; if ($t93 < 0 || $t93 + 1 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255);
$t95 = $l1 + 55; $t96 = $l19; if ($t95 < 0 || $t95 + 1 > $__astroCompiler_N) __oob($t95);
$__astroCompiler_M[$t95] = chr($t96 & 255);
$t97 = $l1 + 54; $t98 = $l7; if ($t97 < 0 || $t97 + 1 > $__astroCompiler_N) __oob($t97);
$__astroCompiler_M[$t97] = chr($t98 & 255);
$t99 = $l1 + 53; $t100 = $l6; if ($t99 < 0 || $t99 + 1 > $__astroCompiler_N) __oob($t99);
$__astroCompiler_M[$t99] = chr($t100 & 255);
$t101 = $l1 + 52; $t102 = $l18; if ($t101 < 0 || $t101 + 1 > $__astroCompiler_N) __oob($t101);
$__astroCompiler_M[$t101] = chr($t102 & 255);
$t103 = $l1 + 51; $t104 = $l17; if ($t103 < 0 || $t103 + 1 > $__astroCompiler_N) __oob($t103);
$__astroCompiler_M[$t103] = chr($t104 & 255);
$t105 = $l1 + 50; $t106 = $l15; if ($t105 < 0 || $t105 + 1 > $__astroCompiler_N) __oob($t105);
$__astroCompiler_M[$t105] = chr($t106 & 255);
$t107 = $l1 + 49; $t108 = $l5; if ($t107 < 0 || $t107 + 1 > $__astroCompiler_N) __oob($t107);
$__astroCompiler_M[$t107] = chr($t108 & 255);
$t109 = $l1 + 48; $t110 = $l13; if ($t109 < 0 || $t109 + 1 > $__astroCompiler_N) __oob($t109);
$__astroCompiler_M[$t109] = chr($t110 & 255);
$t111 = $l1 + 44; $t112 = 4294967295; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$__astroCompiler_M[$t111] = chr($t112 & 255); $__astroCompiler_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroCompiler_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroCompiler_M[$t111 + 3] = chr(($t112 >> 24) & 255);
$t113 = $l1 + 40; $t114 = $l14; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$__astroCompiler_M[$t113] = chr($t114 & 255); $__astroCompiler_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroCompiler_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroCompiler_M[$t113 + 3] = chr(($t114 >> 24) & 255);
$t115 = $l1 + 36; $t116 = $l12; if ($t115 < 0 || $t115 + 1 > $__astroCompiler_N) __oob($t115);
$__astroCompiler_M[$t115] = chr($t116 & 255);
$t117 = $l1 + 32; $t118 = $l11; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$__astroCompiler_M[$t117] = chr($t118 & 255); $__astroCompiler_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroCompiler_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroCompiler_M[$t117 + 3] = chr(($t118 >> 24) & 255);
$t119 = $l1 + 28; $t120 = $l4; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$__astroCompiler_M[$t119] = chr($t120 & 255); $__astroCompiler_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroCompiler_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroCompiler_M[$t119 + 3] = chr(($t120 >> 24) & 255);
$t121 = $l1 + 24; $t122 = $l3; if ($t121 < 0 || $t121 + 1 > $__astroCompiler_N) __oob($t121);
$__astroCompiler_M[$t121] = chr($t122 & 255);
$t123 = $l9; if ($t123 < 0 || $t123 + 8 > $__astroCompiler_N) __oob($t123);
$t124 = $l1 + 8; $t125 = unpack('P', $__astroCompiler_M, $t123)[1]; if ($t124 < 0 || $t124 + 8 > $__astroCompiler_N) __oob($t124);
__st64($__astroCompiler_M, $t124, $t125);
$t126 = $l9 + 8; if ($t126 < 0 || $t126 + 8 > $__astroCompiler_N) __oob($t126);
$t127 = $l1 + 16; $t128 = unpack('P', $__astroCompiler_M, $t126)[1]; if ($t127 < 0 || $t127 + 8 > $__astroCompiler_N) __oob($t127);
__st64($__astroCompiler_M, $t127, $t128);
$l8 = 2;
break 2;
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t129 = $l0; $t130 = $l8; if ($t129 < 0 || $t129 + 1 > $__astroCompiler_N) __oob($t129);
$__astroCompiler_M[$t129] = chr($t130 & 255);
$t131 = $l0 + 4; $t132 = $l1; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$__astroCompiler_M[$t131] = chr($t132 & 255); $__astroCompiler_M[$t131 + 1] = chr(($t132 >> 8) & 255); $__astroCompiler_M[$t131 + 2] = chr(($t132 >> 16) & 255); $__astroCompiler_M[$t131 + 3] = chr(($t132 >> 24) & 255);
$__astroCompiler_G0 = ($l10 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
