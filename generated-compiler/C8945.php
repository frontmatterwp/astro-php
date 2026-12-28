<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8945 {
public static function f8945($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l6 = ($__astroCompiler_G0 - 112) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l7 = ord($__astroCompiler_M[$t0]);
$t1 = (((($l7 + 4294967295) & 0xFFFFFFFF) & 255) > 4);
if ($t1) { break 1; }
$t2 = $l3; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l8 = ord($__astroCompiler_M[$t2]);
$t3 = (((($l8 + 4294967295) & 0xFFFFFFFF) & 255) < 5);
if ($t3) { break 2; }
} while (false);
$t4 = $l0; $t5 = 255; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
break 2;
} while (false);
do {
do {
$t6 = (($l7 & 255) === 5);
if ($t6) { break 1; }
$t7 = (($l8 & 255) !== 5);
if ($t7) { break 2; }
} while (false);
C8922::f8922($l6, $l1);
$l9 = ($l6 + 12) & 0xFFFFFFFF;
C8922::f8922($l9, $l3);
$t8 = $l6 + 12; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$l7 = ord($__astroCompiler_M[$t8]);
do {
do {
do {
do {
$t9 = $l6; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$l8 = ord($__astroCompiler_M[$t9]);
$t10 = ($l8 !== 5);
if ($t10) { break 1; }
$t11 = (($l7 & 255) === 5);
if ($t11) { break 2; }
} while (false);
$t12 = ($l8 !== 5);
if ($t12) { break 2; }
C8923::f8923(($l6 + 4) & 0xFFFFFFFF);
C8923::f8923(($l6 + 8) & 0xFFFFFFFF);
break 3;
} while (false);
$t13 = $l6 + 4; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l1 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l6 + 28; $t15 = $l1; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l6 + 8; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l7 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l6 + 32; $t18 = $l7; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l6 + 16; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l3 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = $l6 + 36; $t21 = $l3; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l6 + 20; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l8 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = $l6 + 40; $t24 = $l8; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
C8945::f8945(($l6 + 80) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5);
do {
do {
$t25 = $l6 + 80; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$l3 = ord($__astroCompiler_M[$t25]);
$t26 = ($l3 !== 255);
if ($t26) { break 1; }
$t27 = $l0; $t28 = 255; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255);
break 2;
} while (false);
$t29 = $l6 + 88; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = $l6 + 55; $t31 = unpack('V', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l6 + 81; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
$t33 = $l6 + 48; $t34 = unpack('P', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
__st64($__astroCompiler_M, $t33, $t34);
$t35 = C7522::f7522(12);
$l1 = $t35;
$t36 = $l1; $t37 = $l3; if ($t36 < 0 || $t36 + 1 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255);
$t38 = $l6 + 48; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
$t39 = $l1 + 1; $t40 = unpack('P', $__astroCompiler_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
__st64($__astroCompiler_M, $t39, $t40);
$t41 = $l6 + 55; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$t42 = $l1 + 8; $t43 = unpack('V', $__astroCompiler_M, $t41)[1]; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l6 + 44; $t45 = $l1; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
C8945::f8945(($l6 + 80) & 0xFFFFFFFF, $l7, $l2, $l8, $l4, $l5);
$l3 = 255;
do {
do {
$t46 = $l6 + 80; if ($t46 < 0 || $t46 + 1 > $__astroCompiler_N) __oob($t46);
$l7 = ord($__astroCompiler_M[$t46]);
$t47 = ($l7 !== 255);
if ($t47) { break 1; }
C8923::f8923(($l6 + 44) & 0xFFFFFFFF);
break 2;
} while (false);
$t48 = $l6 + 88; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$t49 = $l6 + 71; $t50 = unpack('V', $__astroCompiler_M, $t48)[1]; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l6 + 81; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
$t52 = $l6 + 64; $t53 = unpack('P', $__astroCompiler_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
__st64($__astroCompiler_M, $t52, $t53);
$t54 = C7522::f7522(12);
$l3 = $t54;
$t55 = $l3; $t56 = $l7; if ($t55 < 0 || $t55 + 1 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255);
$t57 = $l6 + 64; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
$t58 = $l3 + 1; $t59 = unpack('P', $__astroCompiler_M, $t57)[1]; if ($t58 < 0 || $t58 + 8 > $__astroCompiler_N) __oob($t58);
__st64($__astroCompiler_M, $t58, $t59);
$t60 = $l6 + 71; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$t61 = $l3 + 8; $t62 = unpack('V', $__astroCompiler_M, $t60)[1]; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l0 + 8; $t64 = $l3; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255); $__astroCompiler_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroCompiler_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroCompiler_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l0 + 4; $t66 = $l1; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255); $__astroCompiler_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroCompiler_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroCompiler_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$l3 = 5;
} while (false);
$t67 = $l0; $t68 = $l3; if ($t67 < 0 || $t67 + 1 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255);
} while (false);
C8923::f8923(($l6 + 40) & 0xFFFFFFFF);
C8923::f8923(($l6 + 36) & 0xFFFFFFFF);
C8923::f8923(($l6 + 32) & 0xFFFFFFFF);
C8923::f8923(($l6 + 28) & 0xFFFFFFFF);
break 4;
} while (false);
C8883::f8883($l6);
} while (false);
do {
$t69 = (($l7 & 255) !== 5);
if ($t69) { break 1; }
C8923::f8923(($l6 + 16) & 0xFFFFFFFF);
C8923::f8923(($l6 + 20) & 0xFFFFFFFF);
break 2;
} while (false);
C8883::f8883($l9);
} while (false);
C8924::f8924($l6, $l1);
$t70 = $l6 + 8; if ($t70 < 0 || $t70 + 8 > $__astroCompiler_N) __oob($t70);
$l10 = unpack('P', $__astroCompiler_M, $t70)[1];
$t71 = $l6; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
$l11 = unpack('P', $__astroCompiler_M, $t71)[1];
C8924::f8924($l6, $l3);
$t72 = $l6 + 8; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
$l12 = unpack('P', $__astroCompiler_M, $t72)[1];
$t73 = $l6; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
$l13 = unpack('P', $__astroCompiler_M, $t73)[1];
C8946::f8946($l6, $l1);
do {
$t74 = $l6; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$t75 = ((unpack('V', $__astroCompiler_M, $t74)[1]) === 0);
if ($t75) { break 1; }
$t76 = $l0; $t77 = 255; if ($t76 < 0 || $t76 + 1 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255);
break 2;
} while (false);
$t78 = $l6 + 12; if ($t78 < 0 || $t78 + 8 > $__astroCompiler_N) __oob($t78);
$t79 = $l6 + 104; $t80 = unpack('P', $__astroCompiler_M, $t78)[1]; if ($t79 < 0 || $t79 + 8 > $__astroCompiler_N) __oob($t79);
__st64($__astroCompiler_M, $t79, $t80);
$t81 = $l6 + 4; if ($t81 < 0 || $t81 + 8 > $__astroCompiler_N) __oob($t81);
$t82 = $l6 + 96; $t83 = unpack('P', $__astroCompiler_M, $t81)[1]; if ($t82 < 0 || $t82 + 8 > $__astroCompiler_N) __oob($t82);
__st64($__astroCompiler_M, $t82, $t83);
C8946::f8946($l6, $l3);
do {
$t84 = $l6; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$t85 = ((unpack('V', $__astroCompiler_M, $t84)[1]) !== 1);
if ($t85) { break 1; }
$t86 = $l0; $t87 = 255; if ($t86 < 0 || $t86 + 1 > $__astroCompiler_N) __oob($t86);
$__astroCompiler_M[$t86] = chr($t87 & 255);
break 2;
} while (false);
$t88 = $l6 + 12; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
$t89 = $l6 + 88; $t90 = unpack('P', $__astroCompiler_M, $t88)[1]; if ($t89 < 0 || $t89 + 8 > $__astroCompiler_N) __oob($t89);
__st64($__astroCompiler_M, $t89, $t90);
$t91 = $l6 + 4; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
$t92 = $l6 + 80; $t93 = unpack('P', $__astroCompiler_M, $t91)[1]; if ($t92 < 0 || $t92 + 8 > $__astroCompiler_N) __oob($t92);
__st64($__astroCompiler_M, $t92, $t93);
do {
do {
do {
$t94 = ((($l11 ^ -2646866146617555847) | ($l10 ^ 5281549370319687905)) !== 0);
if ($t94) { break 1; }
$t95 = ((($l13 ^ -2646866146617555847) | ($l12 ^ 5281549370319687905)) === 0);
if ($t95) { break 3; }
$t96 = C8926::f8926(($l6 + 80) & 0xFFFFFFFF);
$t97 = $t96;
if ($t97) { break 3; }
break 2;
} while (false);
do {
$t98 = C8926::f8926(($l6 + 96) & 0xFFFFFFFF);
$t99 = $t98;
if ($t99) { break 1; }
C8947::f8947($l6, ($l6 + 96) & 0xFFFFFFFF);
$t100 = $l6 + 8; if ($t100 < 0 || $t100 + 8 > $__astroCompiler_N) __oob($t100);
$t101 = $l6 + 104; $t102 = unpack('P', $__astroCompiler_M, $t100)[1]; if ($t101 < 0 || $t101 + 8 > $__astroCompiler_N) __oob($t101);
__st64($__astroCompiler_M, $t101, $t102);
$t103 = $l6; if ($t103 < 0 || $t103 + 8 > $__astroCompiler_N) __oob($t103);
$t104 = $l6 + 96; $t105 = unpack('P', $__astroCompiler_M, $t103)[1]; if ($t104 < 0 || $t104 + 8 > $__astroCompiler_N) __oob($t104);
__st64($__astroCompiler_M, $t104, $t105);
} while (false);
$t106 = ((($l13 ^ -2646866146617555847) | ($l12 ^ 5281549370319687905)) === 0);
if ($t106) { break 2; }
$t107 = C8926::f8926(($l6 + 80) & 0xFFFFFFFF);
$t108 = $t107;
if ($t108) { break 2; }
} while (false);
C8947::f8947($l6, ($l6 + 80) & 0xFFFFFFFF);
$t109 = $l6 + 8; if ($t109 < 0 || $t109 + 8 > $__astroCompiler_N) __oob($t109);
$t110 = $l6 + 88; $t111 = unpack('P', $__astroCompiler_M, $t109)[1]; if ($t110 < 0 || $t110 + 8 > $__astroCompiler_N) __oob($t110);
__st64($__astroCompiler_M, $t110, $t111);
$t112 = $l6; if ($t112 < 0 || $t112 + 8 > $__astroCompiler_N) __oob($t112);
$t113 = $l6 + 80; $t114 = unpack('P', $__astroCompiler_M, $t112)[1]; if ($t113 < 0 || $t113 + 8 > $__astroCompiler_N) __oob($t113);
__st64($__astroCompiler_M, $t113, $t114);
} while (false);
$t115 = $l6 + 80; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$l14 = unpack('g', $__astroCompiler_M, $t115)[1];
$t116 = $l6 + 96; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$l15 = unpack('g', $__astroCompiler_M, $t116)[1];
$l16 = (($l15 != $l15)) ? $l14 : $l15;
$t117 = $l6 + 92; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$l17 = unpack('g', $__astroCompiler_M, $t117)[1];
$t118 = $l6 + 108; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$l15 = unpack('g', $__astroCompiler_M, $t118)[1];
$l15 = (($l15 != $l15)) ? $l17 : $l15;
$l1 = (int)(($l15 != $l15));
$l18 = ($l1) ? $l16 : (__f32($l16 * $l15));
$t119 = $l6 + 84; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$l19 = unpack('g', $__astroCompiler_M, $t119)[1];
$t120 = $l6 + 100; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$l20 = unpack('g', $__astroCompiler_M, $t120)[1];
$l21 = (($l20 != $l20)) ? $l19 : $l20;
$l22 = ($l1) ? $l21 : (__f32($l15 * $l21));
$t121 = $l6 + 88; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$l20 = unpack('g', $__astroCompiler_M, $t121)[1];
$t122 = $l6 + 104; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$l23 = unpack('g', $__astroCompiler_M, $t122)[1];
$l23 = (($l23 != $l23)) ? $l20 : $l23;
$l24 = ($l1) ? $l23 : (__f32($l15 * $l23));
$l16 = (($l14 != $l14)) ? $l16 : $l14;
$l14 = (($l17 != $l17)) ? $l15 : $l17;
$l1 = (int)(($l14 != $l14));
$l25 = ($l1) ? $l16 : (__f32($l16 * $l14));
$l17 = (($l19 != $l19)) ? $l21 : $l19;
$l19 = ($l1) ? $l17 : (__f32($l14 * $l17));
$l17 = (($l20 != $l20)) ? $l23 : $l20;
$l20 = ($l1) ? $l17 : (__f32($l14 * $l17));
$l16 = 1.0;
do {
$l17 = __f32($l2 + $l4);
$t123 = ($l17 == (1.0));
if ($t123) { break 1; }
$l4 = __f32(__fdiv($l4, $l17));
$l2 = __f32(__fdiv($l2, $l17));
$l16 = 1.0;
$t124 = ($l17 > (1.0));
if ($t124) { break 1; }
$l16 = $l17;
} while (false);
$l17 = __f32((__f32($l2 * $l24)) + (__f32($l4 * $l20)));
$l19 = __f32((__f32($l2 * $l22)) + (__f32($l4 * $l19)));
$l20 = __f32((__f32($l2 * $l18)) + (__f32($l4 * $l25)));
do {
do {
$l4 = __f32((__f32($l14 * $l4)) + (__f32($l15 * $l2)));
$t125 = ((((int)(($l4 > (0.0)))) | ((int)(($l4 < (0.0))))) === 1);
if ($t125) { break 1; }
$l2 = $l4;
break 2;
} while (false);
$l2 = __f32($l16 * $l4);
$l17 = __f32(__fdiv($l17, $l4));
$l19 = __f32(__fdiv($l19, $l4));
$l20 = __f32(__fdiv($l20, $l4));
} while (false);
$t126 = $l6 + 12; $t127 = $l2; if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
__stb($__astroCompiler_M, $t126, pack('g', $t127));
$t128 = $l6 + 8; $t129 = $l17; if ($t128 < 0 || $t128 + 4 > $__astroCompiler_N) __oob($t128);
__stb($__astroCompiler_M, $t128, pack('g', $t129));
$t130 = $l6 + 4; $t131 = $l19; if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
__stb($__astroCompiler_M, $t130, pack('g', $t131));
$t132 = $l6; $t133 = $l20; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
__stb($__astroCompiler_M, $t132, pack('g', $t133));
$t134 = C8948::f8948($l6);
$t135 = $l0 + 1; $t136 = $t134; if ($t135 < 0 || $t135 + 4 > $__astroCompiler_N) __oob($t135);
$__astroCompiler_M[$t135] = chr($t136 & 255); $__astroCompiler_M[$t135 + 1] = chr(($t136 >> 8) & 255); $__astroCompiler_M[$t135 + 2] = chr(($t136 >> 16) & 255); $__astroCompiler_M[$t135 + 3] = chr(($t136 >> 24) & 255);
$t137 = $l0; $t138 = 1; if ($t137 < 0 || $t137 + 1 > $__astroCompiler_N) __oob($t137);
$__astroCompiler_M[$t137] = chr($t138 & 255);
} while (false);
$__astroCompiler_G0 = ($l6 + 112) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
