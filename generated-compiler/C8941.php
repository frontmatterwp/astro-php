<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8941 {
public static function f8941($l0, $l1, $l2, $l3, $l4, $l5) {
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
$t14 = $l6 + 32; $t15 = $l1; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l6 + 8; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l7 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l6 + 36; $t18 = $l7; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l6 + 16; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l3 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = $l6 + 40; $t21 = $l3; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l6 + 20; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l8 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = $l6 + 44; $t24 = $l8; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
C8941::f8941(($l6 + 96) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5);
do {
do {
$t25 = $l6 + 96; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$l3 = ord($__astroCompiler_M[$t25]);
$t26 = ($l3 !== 255);
if ($t26) { break 1; }
$t27 = $l0; $t28 = 255; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255);
break 2;
} while (false);
$t29 = $l6 + 104; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = $l6 + 55; $t31 = unpack('V', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l6 + 97; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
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
$t44 = $l6 + 80; $t45 = $l1; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
C8941::f8941(($l6 + 96) & 0xFFFFFFFF, $l7, $l2, $l8, $l4, $l5);
$l3 = 255;
do {
do {
$t46 = $l6 + 96; if ($t46 < 0 || $t46 + 1 > $__astroCompiler_N) __oob($t46);
$l7 = ord($__astroCompiler_M[$t46]);
$t47 = ($l7 !== 255);
if ($t47) { break 1; }
C8923::f8923(($l6 + 80) & 0xFFFFFFFF);
break 2;
} while (false);
$t48 = $l6 + 104; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$t49 = $l6 + 71; $t50 = unpack('V', $__astroCompiler_M, $t48)[1]; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l6 + 97; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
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
C8923::f8923(($l6 + 44) & 0xFFFFFFFF);
C8923::f8923(($l6 + 40) & 0xFFFFFFFF);
C8923::f8923(($l6 + 36) & 0xFFFFFFFF);
C8923::f8923(($l6 + 32) & 0xFFFFFFFF);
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
C8942::f8942($l6, $l1);
do {
$t74 = $l6; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$t75 = ((unpack('V', $__astroCompiler_M, $t74)[1]) === 0);
if ($t75) { break 1; }
$t76 = $l0; $t77 = 255; if ($t76 < 0 || $t76 + 1 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255);
break 2;
} while (false);
$t78 = $l6 + 12; if ($t78 < 0 || $t78 + 8 > $__astroCompiler_N) __oob($t78);
$t79 = $l6 + 88; $t80 = unpack('P', $__astroCompiler_M, $t78)[1]; if ($t79 < 0 || $t79 + 8 > $__astroCompiler_N) __oob($t79);
__st64($__astroCompiler_M, $t79, $t80);
$t81 = $l6 + 4; if ($t81 < 0 || $t81 + 8 > $__astroCompiler_N) __oob($t81);
$t82 = $l6 + 80; $t83 = unpack('P', $__astroCompiler_M, $t81)[1]; if ($t82 < 0 || $t82 + 8 > $__astroCompiler_N) __oob($t82);
__st64($__astroCompiler_M, $t82, $t83);
C8942::f8942($l6, $l3);
do {
$t84 = $l6; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$t85 = ((unpack('V', $__astroCompiler_M, $t84)[1]) !== 1);
if ($t85) { break 1; }
$t86 = $l0; $t87 = 255; if ($t86 < 0 || $t86 + 1 > $__astroCompiler_N) __oob($t86);
$__astroCompiler_M[$t86] = chr($t87 & 255);
break 2;
} while (false);
$t88 = $l6 + 12; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
$t89 = $l6 + 104; $t90 = unpack('P', $__astroCompiler_M, $t88)[1]; if ($t89 < 0 || $t89 + 8 > $__astroCompiler_N) __oob($t89);
__st64($__astroCompiler_M, $t89, $t90);
$t91 = $l6 + 4; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
$t92 = $l6 + 96; $t93 = unpack('P', $__astroCompiler_M, $t91)[1]; if ($t92 < 0 || $t92 + 8 > $__astroCompiler_N) __oob($t92);
__st64($__astroCompiler_M, $t92, $t93);
do {
do {
do {
do {
do {
$t94 = ((($l11 ^ -3991889215292456867) | ($l10 ^ -2566715191595540989)) !== 0);
if ($t94) { break 1; }
$t95 = ((($l13 ^ -3991889215292456867) | ($l12 ^ -2566715191595540989)) === 0);
if ($t95) { break 4; }
break 2;
} while (false);
$t96 = $l6 + 84; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$l14 = abs((unpack('g', $__astroCompiler_M, $t96)[1]));
do {
$t97 = ((($l13 ^ -3991889215292456867) | ($l12 ^ -2566715191595540989)) === 0);
if ($t97) { break 1; }
do {
$t98 = (((int)(($l14 < (1.1920928955078125E-7)))) === 0);
if ($t98) { break 1; }
$t99 = $l6 + 88; $t100 = 2143289344; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$__astroCompiler_M[$t99] = chr($t100 & 255); $__astroCompiler_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroCompiler_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroCompiler_M[$t99 + 3] = chr(($t100 >> 24) & 255);
} while (false);
$t101 = $l6 + 80; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$t102 = (((int)(((abs((unpack('g', $__astroCompiler_M, $t101)[1]))) < (1.1920928955078125E-7)))) === 0);
if ($t102) { break 2; }
$t103 = $l6 + 84; $t104 = 9205357640488583168; if ($t103 < 0 || $t103 + 8 > $__astroCompiler_N) __oob($t103);
__st64($__astroCompiler_M, $t103, $t104);
break 2;
} while (false);
do {
$t105 = (((int)(($l14 < (1.1920928955078125E-7)))) === 0);
if ($t105) { break 1; }
$t106 = $l6 + 88; $t107 = 2143289344; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$__astroCompiler_M[$t106] = chr($t107 & 255); $__astroCompiler_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroCompiler_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroCompiler_M[$t106 + 3] = chr(($t107 >> 24) & 255);
} while (false);
$t108 = $l6 + 80; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$l14 = unpack('g', $__astroCompiler_M, $t108)[1];
$t109 = (((int)(((abs($l14)) < (1.1920928955078125E-7)))) === 0);
if ($t109) { break 4; }
$l1 = ((($l6 + 80) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$t110 = $l6 + 84; $t111 = 2143289344; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$__astroCompiler_M[$t110] = chr($t111 & 255); $__astroCompiler_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroCompiler_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroCompiler_M[$t110 + 3] = chr(($t111 >> 24) & 255);
break 2;
} while (false);
do {
$t112 = $l6 + 100; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$t113 = (((int)(((abs((unpack('g', $__astroCompiler_M, $t112)[1]))) < (1.1920928955078125E-7)))) === 0);
if ($t113) { break 1; }
$t114 = $l6 + 104; $t115 = 2143289344; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
$__astroCompiler_M[$t114] = chr($t115 & 255); $__astroCompiler_M[$t114 + 1] = chr(($t115 >> 8) & 255); $__astroCompiler_M[$t114 + 2] = chr(($t115 >> 16) & 255); $__astroCompiler_M[$t114 + 3] = chr(($t115 >> 24) & 255);
} while (false);
$t116 = $l6 + 96; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$t117 = (((int)(((abs((unpack('g', $__astroCompiler_M, $t116)[1]))) < (1.1920928955078125E-7)))) === 0);
if ($t117) { break 2; }
$l1 = ((($l6 + 96) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$t118 = $l6 + 100; $t119 = 2143289344; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$__astroCompiler_M[$t118] = chr($t119 & 255); $__astroCompiler_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroCompiler_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroCompiler_M[$t118 + 3] = chr(($t119 >> 24) & 255);
} while (false);
$t120 = $l1; $t121 = 2143289344; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$__astroCompiler_M[$t120] = chr($t121 & 255); $__astroCompiler_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroCompiler_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroCompiler_M[$t120 + 3] = chr(($t121 >> 24) & 255);
} while (false);
$t122 = $l6 + 80; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$l14 = unpack('g', $__astroCompiler_M, $t122)[1];
} while (false);
do {
$t123 = ($l14 == $l14);
if ($t123) { break 1; }
$t124 = $l6 + 96; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$l14 = unpack('g', $__astroCompiler_M, $t124)[1];
$t125 = $l6 + 80; $t126 = $l14; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
__stb($__astroCompiler_M, $t125, pack('g', $t126));
} while (false);
do {
$t127 = $l6 + 84; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$l15 = unpack('g', $__astroCompiler_M, $t127)[1];
$t128 = ($l15 == $l15);
if ($t128) { break 1; }
$t129 = $l6 + 100; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
$l15 = unpack('g', $__astroCompiler_M, $t129)[1];
$t130 = $l6 + 84; $t131 = $l15; if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
__stb($__astroCompiler_M, $t130, pack('g', $t131));
} while (false);
do {
$t132 = $l6 + 88; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$l16 = unpack('g', $__astroCompiler_M, $t132)[1];
$t133 = ($l16 == $l16);
if ($t133) { break 1; }
$t134 = $l6 + 104; if ($t134 < 0 || $t134 + 4 > $__astroCompiler_N) __oob($t134);
$l16 = unpack('g', $__astroCompiler_M, $t134)[1];
$t135 = $l6 + 88; $t136 = $l16; if ($t135 < 0 || $t135 + 4 > $__astroCompiler_N) __oob($t135);
__stb($__astroCompiler_M, $t135, pack('g', $t136));
} while (false);
do {
$t137 = $l6 + 92; if ($t137 < 0 || $t137 + 4 > $__astroCompiler_N) __oob($t137);
$l17 = unpack('g', $__astroCompiler_M, $t137)[1];
$t138 = ($l17 == $l17);
if ($t138) { break 1; }
$t139 = $l6 + 108; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
$l17 = unpack('g', $__astroCompiler_M, $t139)[1];
$t140 = $l6 + 92; $t141 = $l17; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
__stb($__astroCompiler_M, $t140, pack('g', $t141));
} while (false);
do {
$t142 = $l6 + 96; if ($t142 < 0 || $t142 + 4 > $__astroCompiler_N) __oob($t142);
$l18 = unpack('g', $__astroCompiler_M, $t142)[1];
$t143 = ($l18 == $l18);
if ($t143) { break 1; }
$t144 = $l6 + 96; $t145 = $l14; if ($t144 < 0 || $t144 + 4 > $__astroCompiler_N) __oob($t144);
__stb($__astroCompiler_M, $t144, pack('g', $t145));
} while (false);
do {
$t146 = $l6 + 100; if ($t146 < 0 || $t146 + 4 > $__astroCompiler_N) __oob($t146);
$l14 = unpack('g', $__astroCompiler_M, $t146)[1];
$t147 = ($l14 == $l14);
if ($t147) { break 1; }
$t148 = $l6 + 100; $t149 = $l15; if ($t148 < 0 || $t148 + 4 > $__astroCompiler_N) __oob($t148);
__stb($__astroCompiler_M, $t148, pack('g', $t149));
} while (false);
do {
$t150 = $l6 + 104; if ($t150 < 0 || $t150 + 4 > $__astroCompiler_N) __oob($t150);
$l14 = unpack('g', $__astroCompiler_M, $t150)[1];
$t151 = ($l14 == $l14);
if ($t151) { break 1; }
$t152 = $l6 + 104; $t153 = $l16; if ($t152 < 0 || $t152 + 4 > $__astroCompiler_N) __oob($t152);
__stb($__astroCompiler_M, $t152, pack('g', $t153));
} while (false);
do {
$t154 = $l6 + 108; if ($t154 < 0 || $t154 + 4 > $__astroCompiler_N) __oob($t154);
$l14 = unpack('g', $__astroCompiler_M, $t154)[1];
$t155 = ($l14 == $l14);
if ($t155) { break 1; }
$t156 = $l6 + 108; $t157 = $l17; if ($t156 < 0 || $t156 + 4 > $__astroCompiler_N) __oob($t156);
__stb($__astroCompiler_M, $t156, pack('g', $t157));
} while (false);
C8943::f8943(($l6 + 80) & 0xFFFFFFFF, ($l6 + 96) & 0xFFFFFFFF, $l5);
do {
$t158 = $l6 + 92; if ($t158 < 0 || $t158 + 4 > $__astroCompiler_N) __oob($t158);
$l14 = unpack('g', $__astroCompiler_M, $t158)[1];
$t159 = ($l14 != $l14);
if ($t159) { break 1; }
$t160 = $l6 + 80; if ($t160 < 0 || $t160 + 4 > $__astroCompiler_N) __oob($t160);
$t161 = $l6 + 80; $t162 = __f32($l14 * (unpack('g', $__astroCompiler_M, $t160)[1])); if ($t161 < 0 || $t161 + 4 > $__astroCompiler_N) __oob($t161);
__stb($__astroCompiler_M, $t161, pack('g', $t162));
$t163 = $l6 + 84; if ($t163 < 0 || $t163 + 4 > $__astroCompiler_N) __oob($t163);
$t164 = $l6 + 84; $t165 = __f32($l14 * (unpack('g', $__astroCompiler_M, $t163)[1])); if ($t164 < 0 || $t164 + 4 > $__astroCompiler_N) __oob($t164);
__stb($__astroCompiler_M, $t164, pack('g', $t165));
} while (false);
do {
$t166 = $l6 + 108; if ($t166 < 0 || $t166 + 4 > $__astroCompiler_N) __oob($t166);
$l15 = unpack('g', $__astroCompiler_M, $t166)[1];
$t167 = ($l15 != $l15);
if ($t167) { break 1; }
$t168 = $l6 + 96; if ($t168 < 0 || $t168 + 4 > $__astroCompiler_N) __oob($t168);
$t169 = $l6 + 96; $t170 = __f32($l15 * (unpack('g', $__astroCompiler_M, $t168)[1])); if ($t169 < 0 || $t169 + 4 > $__astroCompiler_N) __oob($t169);
__stb($__astroCompiler_M, $t169, pack('g', $t170));
$t171 = $l6 + 100; if ($t171 < 0 || $t171 + 4 > $__astroCompiler_N) __oob($t171);
$t172 = $l6 + 100; $t173 = __f32($l15 * (unpack('g', $__astroCompiler_M, $t171)[1])); if ($t172 < 0 || $t172 + 4 > $__astroCompiler_N) __oob($t172);
__stb($__astroCompiler_M, $t172, pack('g', $t173));
} while (false);
$l18 = 1.0;
do {
$l16 = __f32($l2 + $l4);
$t174 = ($l16 == (1.0));
if ($t174) { break 1; }
$l4 = __f32(__fdiv($l4, $l16));
$l2 = __f32(__fdiv($l2, $l16));
$l18 = 1.0;
$t175 = ($l16 > (1.0));
if ($t175) { break 1; }
$l18 = $l16;
} while (false);
$t176 = $l6 + 84; if ($t176 < 0 || $t176 + 4 > $__astroCompiler_N) __oob($t176);
$t177 = $l6 + 100; if ($t177 < 0 || $t177 + 4 > $__astroCompiler_N) __oob($t177);
$l16 = __f32((__f32($l2 * (unpack('g', $__astroCompiler_M, $t176)[1]))) + (__f32($l4 * (unpack('g', $__astroCompiler_M, $t177)[1]))));
$t178 = $l6 + 80; if ($t178 < 0 || $t178 + 4 > $__astroCompiler_N) __oob($t178);
$t179 = $l6 + 96; if ($t179 < 0 || $t179 + 4 > $__astroCompiler_N) __oob($t179);
$l17 = __f32((__f32($l2 * (unpack('g', $__astroCompiler_M, $t178)[1]))) + (__f32($l4 * (unpack('g', $__astroCompiler_M, $t179)[1]))));
$t180 = $l6 + 88; if ($t180 < 0 || $t180 + 4 > $__astroCompiler_N) __oob($t180);
$t181 = $l6 + 104; if ($t181 < 0 || $t181 + 4 > $__astroCompiler_N) __oob($t181);
$t182 = C11685::f11685(__f32((__f32($l2 * (unpack('g', $__astroCompiler_M, $t180)[1]))) + (__f32($l4 * (unpack('g', $__astroCompiler_M, $t181)[1])))), 360.0);
$l19 = $t182;
do {
do {
$l4 = __f32((__f32($l15 * $l4)) + (__f32($l14 * $l2)));
$t183 = ($l4 == $l4);
if ($t183) { break 1; }
$l2 = $l4;
break 2;
} while (false);
$l2 = __f32($l18 * $l4);
$l16 = __f32(__fdiv($l16, $l4));
$l17 = __f32(__fdiv($l17, $l4));
} while (false);
$t184 = $l6 + 12; $t185 = $l2; if ($t184 < 0 || $t184 + 4 > $__astroCompiler_N) __oob($t184);
__stb($__astroCompiler_M, $t184, pack('g', $t185));
$t186 = $l6 + 8; $t187 = $l19; if ($t186 < 0 || $t186 + 4 > $__astroCompiler_N) __oob($t186);
__stb($__astroCompiler_M, $t186, pack('g', $t187));
$t188 = $l6 + 4; $t189 = $l16; if ($t188 < 0 || $t188 + 4 > $__astroCompiler_N) __oob($t188);
__stb($__astroCompiler_M, $t188, pack('g', $t189));
$t190 = $l6; $t191 = $l17; if ($t190 < 0 || $t190 + 4 > $__astroCompiler_N) __oob($t190);
__stb($__astroCompiler_M, $t190, pack('g', $t191));
C8944::f8944($l0, $l6);
} while (false);
$__astroCompiler_G0 = ($l6 + 112) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
