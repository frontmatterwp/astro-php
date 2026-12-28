<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8935 {
public static function f8935($l0, $l1, $l2, $l3, $l4, $l5) {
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
C8935::f8935(($l6 + 80) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5);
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
C8935::f8935(($l6 + 80) & 0xFFFFFFFF, $l7, $l2, $l8, $l4, $l5);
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
C8936::f8936($l6, $l1);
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
C8936::f8936($l6, $l3);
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
do {
do {
$t94 = ((($l11 ^ -2308310960627408496) | ($l10 ^ -2906830103946051308)) !== 0);
if ($t94) { break 1; }
$t95 = ((($l13 ^ -2308310960627408496) | ($l12 ^ -2906830103946051308)) === 0);
if ($t95) { break 3; }
do {
$t96 = $l6 + 84; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$l14 = unpack('g', $__astroCompiler_M, $t96)[1];
$t97 = (((int)(($l14 >= (0.0)))) === 0);
if ($t97) { break 1; }
$t98 = (((int)(($l14 <= (100.0)))) === 0);
if ($t98) { break 1; }
$t99 = $l6 + 88; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$l14 = unpack('g', $__astroCompiler_M, $t99)[1];
$t100 = (((int)(($l14 >= (0.0)))) === 0);
if ($t100) { break 1; }
$t101 = ($l14 <= (100.0));
if ($t101) { break 3; }
} while (false);
C8895::f8895($l6, ($l6 + 80) & 0xFFFFFFFF);
$t102 = $l6 + 8; if ($t102 < 0 || $t102 + 8 > $__astroCompiler_N) __oob($t102);
$t103 = $l6 + 88; $t104 = unpack('P', $__astroCompiler_M, $t102)[1]; if ($t103 < 0 || $t103 + 8 > $__astroCompiler_N) __oob($t103);
__st64($__astroCompiler_M, $t103, $t104);
$t105 = $l6; if ($t105 < 0 || $t105 + 8 > $__astroCompiler_N) __oob($t105);
$t106 = $l6 + 80; $t107 = unpack('P', $__astroCompiler_M, $t105)[1]; if ($t106 < 0 || $t106 + 8 > $__astroCompiler_N) __oob($t106);
__st64($__astroCompiler_M, $t106, $t107);
break 2;
} while (false);
do {
do {
$t108 = $l6 + 100; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$l14 = unpack('g', $__astroCompiler_M, $t108)[1];
$t109 = (((int)(($l14 >= (0.0)))) === 0);
if ($t109) { break 1; }
$t110 = (((int)(($l14 <= (100.0)))) === 0);
if ($t110) { break 1; }
$t111 = $l6 + 104; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$l14 = unpack('g', $__astroCompiler_M, $t111)[1];
$t112 = (((int)(($l14 >= (0.0)))) === 0);
if ($t112) { break 1; }
$t113 = ($l14 <= (100.0));
if ($t113) { break 2; }
} while (false);
C8895::f8895($l6, ($l6 + 96) & 0xFFFFFFFF);
$t114 = $l6 + 8; if ($t114 < 0 || $t114 + 8 > $__astroCompiler_N) __oob($t114);
$t115 = $l6 + 104; $t116 = unpack('P', $__astroCompiler_M, $t114)[1]; if ($t115 < 0 || $t115 + 8 > $__astroCompiler_N) __oob($t115);
__st64($__astroCompiler_M, $t115, $t116);
$t117 = $l6; if ($t117 < 0 || $t117 + 8 > $__astroCompiler_N) __oob($t117);
$t118 = $l6 + 96; $t119 = unpack('P', $__astroCompiler_M, $t117)[1]; if ($t118 < 0 || $t118 + 8 > $__astroCompiler_N) __oob($t118);
__st64($__astroCompiler_M, $t118, $t119);
} while (false);
do {
$t120 = ((($l13 ^ -2308310960627408496) | ($l12 ^ -2906830103946051308)) !== 0);
if ($t120) { break 1; }
$t121 = $l6 + 100; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$t122 = $l6 + 104; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$t123 = ((abs((__f32((__f32((unpack('g', $__astroCompiler_M, $t121)[1]) + (unpack('g', $__astroCompiler_M, $t122)[1]))) + (-100.0))))) < (1.1920928955078125E-7));
if ($t123) { break 4; }
$t124 = $l6 + 96; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$l15 = unpack('g', $__astroCompiler_M, $t124)[1];
$t125 = ($l15 != $l15);
if ($t125) { break 4; }
break 5;
} while (false);
do {
do {
$t126 = $l6 + 84; if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
$l14 = unpack('g', $__astroCompiler_M, $t126)[1];
$t127 = (((int)(($l14 >= (0.0)))) === 0);
if ($t127) { break 1; }
$t128 = (((int)(($l14 <= (100.0)))) === 0);
if ($t128) { break 1; }
$t129 = $l6 + 88; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
$l14 = unpack('g', $__astroCompiler_M, $t129)[1];
$t130 = (((int)(($l14 >= (0.0)))) === 0);
if ($t130) { break 1; }
$t131 = ($l14 <= (100.0));
if ($t131) { break 2; }
} while (false);
C8895::f8895($l6, ($l6 + 80) & 0xFFFFFFFF);
$t132 = $l6 + 8; if ($t132 < 0 || $t132 + 8 > $__astroCompiler_N) __oob($t132);
$t133 = $l6 + 88; $t134 = unpack('P', $__astroCompiler_M, $t132)[1]; if ($t133 < 0 || $t133 + 8 > $__astroCompiler_N) __oob($t133);
__st64($__astroCompiler_M, $t133, $t134);
$t135 = $l6; if ($t135 < 0 || $t135 + 8 > $__astroCompiler_N) __oob($t135);
$t136 = $l6 + 80; $t137 = unpack('P', $__astroCompiler_M, $t135)[1]; if ($t136 < 0 || $t136 + 8 > $__astroCompiler_N) __oob($t136);
__st64($__astroCompiler_M, $t136, $t137);
} while (false);
$t138 = $l6 + 100; if ($t138 < 0 || $t138 + 4 > $__astroCompiler_N) __oob($t138);
$t139 = $l6 + 104; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
$t140 = (((int)(((abs((__f32((__f32((unpack('g', $__astroCompiler_M, $t138)[1]) + (unpack('g', $__astroCompiler_M, $t139)[1]))) + (-100.0))))) < (1.1920928955078125E-7)))) === 0);
if ($t140) { break 1; }
$t141 = $l6 + 96; $t142 = 2143289344; if ($t141 < 0 || $t141 + 4 > $__astroCompiler_N) __oob($t141);
$__astroCompiler_M[$t141] = chr($t142 & 255); $__astroCompiler_M[$t141 + 1] = chr(($t142 >> 8) & 255); $__astroCompiler_M[$t141 + 2] = chr(($t142 >> 16) & 255); $__astroCompiler_M[$t141 + 3] = chr(($t142 >> 24) & 255);
} while (false);
$t143 = $l6 + 84; if ($t143 < 0 || $t143 + 4 > $__astroCompiler_N) __oob($t143);
$t144 = $l6 + 88; if ($t144 < 0 || $t144 + 4 > $__astroCompiler_N) __oob($t144);
$t145 = (((int)(((abs((__f32((__f32((unpack('g', $__astroCompiler_M, $t143)[1]) + (unpack('g', $__astroCompiler_M, $t144)[1]))) + (-100.0))))) < (1.1920928955078125E-7)))) === 0);
if ($t145) { break 1; }
$t146 = $l6 + 80; $t147 = 2143289344; if ($t146 < 0 || $t146 + 4 > $__astroCompiler_N) __oob($t146);
$__astroCompiler_M[$t146] = chr($t147 & 255); $__astroCompiler_M[$t146 + 1] = chr(($t147 >> 8) & 255); $__astroCompiler_M[$t146 + 2] = chr(($t147 >> 16) & 255); $__astroCompiler_M[$t146 + 3] = chr(($t147 >> 24) & 255);
} while (false);
$t148 = $l6 + 96; if ($t148 < 0 || $t148 + 4 > $__astroCompiler_N) __oob($t148);
$l15 = unpack('g', $__astroCompiler_M, $t148)[1];
$t149 = ($l15 == $l15);
if ($t149) { break 2; }
} while (false);
$t150 = $l6 + 80; if ($t150 < 0 || $t150 + 4 > $__astroCompiler_N) __oob($t150);
$l15 = unpack('g', $__astroCompiler_M, $t150)[1];
$t151 = $l6 + 96; $t152 = $l15; if ($t151 < 0 || $t151 + 4 > $__astroCompiler_N) __oob($t151);
__stb($__astroCompiler_M, $t151, pack('g', $t152));
} while (false);
do {
$t153 = $l6 + 100; if ($t153 < 0 || $t153 + 4 > $__astroCompiler_N) __oob($t153);
$l14 = unpack('g', $__astroCompiler_M, $t153)[1];
$t154 = ($l14 == $l14);
if ($t154) { break 1; }
$t155 = $l6 + 84; if ($t155 < 0 || $t155 + 4 > $__astroCompiler_N) __oob($t155);
$l14 = unpack('g', $__astroCompiler_M, $t155)[1];
$t156 = $l6 + 100; $t157 = $l14; if ($t156 < 0 || $t156 + 4 > $__astroCompiler_N) __oob($t156);
__stb($__astroCompiler_M, $t156, pack('g', $t157));
} while (false);
do {
$t158 = $l6 + 104; if ($t158 < 0 || $t158 + 4 > $__astroCompiler_N) __oob($t158);
$l16 = unpack('g', $__astroCompiler_M, $t158)[1];
$t159 = ($l16 == $l16);
if ($t159) { break 1; }
$t160 = $l6 + 88; if ($t160 < 0 || $t160 + 4 > $__astroCompiler_N) __oob($t160);
$l16 = unpack('g', $__astroCompiler_M, $t160)[1];
$t161 = $l6 + 104; $t162 = $l16; if ($t161 < 0 || $t161 + 4 > $__astroCompiler_N) __oob($t161);
__stb($__astroCompiler_M, $t161, pack('g', $t162));
} while (false);
do {
$t163 = $l6 + 108; if ($t163 < 0 || $t163 + 4 > $__astroCompiler_N) __oob($t163);
$l17 = unpack('g', $__astroCompiler_M, $t163)[1];
$t164 = ($l17 == $l17);
if ($t164) { break 1; }
$t165 = $l6 + 92; if ($t165 < 0 || $t165 + 4 > $__astroCompiler_N) __oob($t165);
$l17 = unpack('g', $__astroCompiler_M, $t165)[1];
$t166 = $l6 + 108; $t167 = $l17; if ($t166 < 0 || $t166 + 4 > $__astroCompiler_N) __oob($t166);
__stb($__astroCompiler_M, $t166, pack('g', $t167));
} while (false);
do {
$t168 = $l6 + 80; if ($t168 < 0 || $t168 + 4 > $__astroCompiler_N) __oob($t168);
$l18 = unpack('g', $__astroCompiler_M, $t168)[1];
$t169 = ($l18 == $l18);
if ($t169) { break 1; }
$t170 = $l6 + 80; $t171 = $l15; if ($t170 < 0 || $t170 + 4 > $__astroCompiler_N) __oob($t170);
__stb($__astroCompiler_M, $t170, pack('g', $t171));
} while (false);
do {
$t172 = $l6 + 84; if ($t172 < 0 || $t172 + 4 > $__astroCompiler_N) __oob($t172);
$l15 = unpack('g', $__astroCompiler_M, $t172)[1];
$t173 = ($l15 == $l15);
if ($t173) { break 1; }
$t174 = $l6 + 84; $t175 = $l14; if ($t174 < 0 || $t174 + 4 > $__astroCompiler_N) __oob($t174);
__stb($__astroCompiler_M, $t174, pack('g', $t175));
} while (false);
do {
$t176 = $l6 + 88; if ($t176 < 0 || $t176 + 4 > $__astroCompiler_N) __oob($t176);
$l14 = unpack('g', $__astroCompiler_M, $t176)[1];
$t177 = ($l14 == $l14);
if ($t177) { break 1; }
$t178 = $l6 + 88; $t179 = $l16; if ($t178 < 0 || $t178 + 4 > $__astroCompiler_N) __oob($t178);
__stb($__astroCompiler_M, $t178, pack('g', $t179));
} while (false);
do {
$t180 = $l6 + 92; if ($t180 < 0 || $t180 + 4 > $__astroCompiler_N) __oob($t180);
$l14 = unpack('g', $__astroCompiler_M, $t180)[1];
$t181 = ($l14 == $l14);
if ($t181) { break 1; }
$t182 = $l6 + 92; $t183 = $l17; if ($t182 < 0 || $t182 + 4 > $__astroCompiler_N) __oob($t182);
__stb($__astroCompiler_M, $t182, pack('g', $t183));
} while (false);
C8933::f8933(($l6 + 96) & 0xFFFFFFFF, ($l6 + 80) & 0xFFFFFFFF, $l5);
do {
$t184 = $l6 + 108; if ($t184 < 0 || $t184 + 4 > $__astroCompiler_N) __oob($t184);
$l14 = unpack('g', $__astroCompiler_M, $t184)[1];
$t185 = ($l14 != $l14);
if ($t185) { break 1; }
$t186 = $l6 + 100; if ($t186 < 0 || $t186 + 4 > $__astroCompiler_N) __oob($t186);
$t187 = $l6 + 100; $t188 = __f32($l14 * (unpack('g', $__astroCompiler_M, $t186)[1])); if ($t187 < 0 || $t187 + 4 > $__astroCompiler_N) __oob($t187);
__stb($__astroCompiler_M, $t187, pack('g', $t188));
$t189 = $l6 + 104; if ($t189 < 0 || $t189 + 4 > $__astroCompiler_N) __oob($t189);
$t190 = $l6 + 104; $t191 = __f32($l14 * (unpack('g', $__astroCompiler_M, $t189)[1])); if ($t190 < 0 || $t190 + 4 > $__astroCompiler_N) __oob($t190);
__stb($__astroCompiler_M, $t190, pack('g', $t191));
} while (false);
do {
$t192 = $l6 + 92; if ($t192 < 0 || $t192 + 4 > $__astroCompiler_N) __oob($t192);
$l16 = unpack('g', $__astroCompiler_M, $t192)[1];
$t193 = ($l16 != $l16);
if ($t193) { break 1; }
$t194 = $l6 + 84; if ($t194 < 0 || $t194 + 4 > $__astroCompiler_N) __oob($t194);
$t195 = $l6 + 84; $t196 = __f32($l16 * (unpack('g', $__astroCompiler_M, $t194)[1])); if ($t195 < 0 || $t195 + 4 > $__astroCompiler_N) __oob($t195);
__stb($__astroCompiler_M, $t195, pack('g', $t196));
$t197 = $l6 + 88; if ($t197 < 0 || $t197 + 4 > $__astroCompiler_N) __oob($t197);
$t198 = $l6 + 88; $t199 = __f32($l16 * (unpack('g', $__astroCompiler_M, $t197)[1])); if ($t198 < 0 || $t198 + 4 > $__astroCompiler_N) __oob($t198);
__stb($__astroCompiler_M, $t198, pack('g', $t199));
} while (false);
$l18 = 1.0;
do {
$l17 = __f32($l2 + $l4);
$t200 = ($l17 == (1.0));
if ($t200) { break 1; }
$l4 = __f32(__fdiv($l4, $l17));
$l2 = __f32(__fdiv($l2, $l17));
$l18 = 1.0;
$t201 = ($l17 > (1.0));
if ($t201) { break 1; }
$l18 = $l17;
} while (false);
$t202 = $l6 + 104; if ($t202 < 0 || $t202 + 4 > $__astroCompiler_N) __oob($t202);
$t203 = $l6 + 88; if ($t203 < 0 || $t203 + 4 > $__astroCompiler_N) __oob($t203);
$l17 = __f32((__f32($l2 * (unpack('g', $__astroCompiler_M, $t202)[1]))) + (__f32($l4 * (unpack('g', $__astroCompiler_M, $t203)[1]))));
$t204 = $l6 + 100; if ($t204 < 0 || $t204 + 4 > $__astroCompiler_N) __oob($t204);
$t205 = $l6 + 84; if ($t205 < 0 || $t205 + 4 > $__astroCompiler_N) __oob($t205);
$l15 = __f32((__f32($l2 * (unpack('g', $__astroCompiler_M, $t204)[1]))) + (__f32($l4 * (unpack('g', $__astroCompiler_M, $t205)[1]))));
$t206 = $l6 + 96; if ($t206 < 0 || $t206 + 4 > $__astroCompiler_N) __oob($t206);
$t207 = $l6 + 80; if ($t207 < 0 || $t207 + 4 > $__astroCompiler_N) __oob($t207);
$t208 = C11685::f11685(__f32((__f32($l2 * (unpack('g', $__astroCompiler_M, $t206)[1]))) + (__f32($l4 * (unpack('g', $__astroCompiler_M, $t207)[1])))), 360.0);
$l19 = $t208;
do {
do {
$l4 = __f32((__f32($l16 * $l4)) + (__f32($l14 * $l2)));
$t209 = ($l4 == $l4);
if ($t209) { break 1; }
$l2 = $l4;
break 2;
} while (false);
$l2 = __f32($l18 * $l4);
$l17 = __f32(__fdiv($l17, $l4));
$l15 = __f32(__fdiv($l15, $l4));
} while (false);
$t210 = $l6 + 12; $t211 = $l2; if ($t210 < 0 || $t210 + 4 > $__astroCompiler_N) __oob($t210);
__stb($__astroCompiler_M, $t210, pack('g', $t211));
$t212 = $l6 + 8; $t213 = $l17; if ($t212 < 0 || $t212 + 4 > $__astroCompiler_N) __oob($t212);
__stb($__astroCompiler_M, $t212, pack('g', $t213));
$t214 = $l6 + 4; $t215 = $l15; if ($t214 < 0 || $t214 + 4 > $__astroCompiler_N) __oob($t214);
__stb($__astroCompiler_M, $t214, pack('g', $t215));
$t216 = $l6; $t217 = $l19; if ($t216 < 0 || $t216 + 4 > $__astroCompiler_N) __oob($t216);
__stb($__astroCompiler_M, $t216, pack('g', $t217));
$t218 = C8937::f8937($l6);
$t219 = $l0 + 1; $t220 = $t218; if ($t219 < 0 || $t219 + 4 > $__astroCompiler_N) __oob($t219);
$__astroCompiler_M[$t219] = chr($t220 & 255); $__astroCompiler_M[$t219 + 1] = chr(($t220 >> 8) & 255); $__astroCompiler_M[$t219 + 2] = chr(($t220 >> 16) & 255); $__astroCompiler_M[$t219 + 3] = chr(($t220 >> 24) & 255);
$t221 = $l0; $t222 = 1; if ($t221 < 0 || $t221 + 1 > $__astroCompiler_N) __oob($t221);
$__astroCompiler_M[$t221] = chr($t222 & 255);
} while (false);
$__astroCompiler_G0 = ($l6 + 112) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
