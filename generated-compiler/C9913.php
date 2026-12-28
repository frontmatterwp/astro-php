<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9913 {
public static function f9913($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 416) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l1 + 5; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l4 = ord($__astroCompiler_M[$t0]);
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l5 + 28; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l6 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l5 + 24; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l7 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l5 + 20; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l8 = unpack('V', $__astroCompiler_M, $t4)[1];
C11143::f11143(($l3 + 148) & 0xFFFFFFFF, $l1);
do {
do {
$t5 = $l3 + 148; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ((unpack('V', $__astroCompiler_M, $t5)[1]) !== 4294967294);
if ($t6) { break 1; }
$t7 = $l3 + 152; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$l5 = ord($__astroCompiler_M[$t7]);
break 2;
} while (false);
$t8 = $l1 + 5; $t9 = $l4; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255);
$t10 = $l1; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l5 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l5 + 28; $t12 = $l6; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l5 + 24; $t14 = $l7; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l5 + 20; $t16 = $l8; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
C7408::f7408(($l3 + 148) & 0xFFFFFFFF);
$l5 = 2;
} while (false);
$l9 = ($l3 + 61) & 0xFFFFFFFF;
$l10 = ($l3 + 57) & 0xFFFFFFFF;
$l11 = ($l3 + 53) & 0xFFFFFFFF;
C11115::f11115(($l3 + 48) & 0xFFFFFFFF, $l1);
$t17 = $l3 + 60; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$l12 = ord($__astroCompiler_M[$t17]);
$t18 = $l3 + 56; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$l13 = ord($__astroCompiler_M[$t18]);
$t19 = $l3 + 52; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$l14 = ord($__astroCompiler_M[$t19]);
do {
do {
$t20 = $l3 + 48; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l15 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = ($l15 !== 4294967294);
if ($t21) { break 1; }
$t22 = $l11 + 2; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$t23 = $l3 + 378; $t24 = ord($__astroCompiler_M[$t22]); if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255);
$t25 = $l11; if ($t25 < 0 || $t25 + 2 > $__astroCompiler_N) __oob($t25);
$t26 = $l3 + 376; $t27 = (ord($__astroCompiler_M[$t25]) | (ord($__astroCompiler_M[$t25 + 1]) << 8)); if ($t26 < 0 || $t26 + 2 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255);
$t28 = $l10; if ($t28 < 0 || $t28 + 2 > $__astroCompiler_N) __oob($t28);
$t29 = $l3 + 372; $t30 = (ord($__astroCompiler_M[$t28]) | (ord($__astroCompiler_M[$t28 + 1]) << 8)); if ($t29 < 0 || $t29 + 2 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255);
$t31 = $l10 + 2; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$t32 = $l3 + 374; $t33 = ord($__astroCompiler_M[$t31]); if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255);
$t34 = $l9; if ($t34 < 0 || $t34 + 2 > $__astroCompiler_N) __oob($t34);
$t35 = $l3 + 368; $t36 = (ord($__astroCompiler_M[$t34]) | (ord($__astroCompiler_M[$t34 + 1]) << 8)); if ($t35 < 0 || $t35 + 2 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255);
$t37 = $l9 + 2; if ($t37 < 0 || $t37 + 1 > $__astroCompiler_N) __oob($t37);
$t38 = $l3 + 370; $t39 = ord($__astroCompiler_M[$t37]); if ($t38 < 0 || $t38 + 1 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255);
$l9 = $l12;
$l12 = $l13;
$l13 = $l14;
break 2;
} while (false);
$t40 = $l3 + 65; if ($t40 < 0 || $t40 + 2 > $__astroCompiler_N) __oob($t40);
$t41 = $l3 + 368; $t42 = (ord($__astroCompiler_M[$t40]) | (ord($__astroCompiler_M[$t40 + 1]) << 8)); if ($t41 < 0 || $t41 + 2 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255);
$t43 = $l3 + 67; if ($t43 < 0 || $t43 + 1 > $__astroCompiler_N) __oob($t43);
$t44 = $l3 + 370; $t45 = ord($__astroCompiler_M[$t43]); if ($t44 < 0 || $t44 + 1 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255);
$t46 = $l3 + 68; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
$t47 = $l3 + 352; $t48 = unpack('P', $__astroCompiler_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
__st64($__astroCompiler_M, $t47, $t48);
$t49 = $l3 + 76; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
$t50 = $l3 + 360; $t51 = unpack('P', $__astroCompiler_M, $t49)[1]; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
__st64($__astroCompiler_M, $t50, $t51);
$t52 = $l11; if ($t52 < 0 || $t52 + 2 > $__astroCompiler_N) __oob($t52);
$t53 = $l3 + 380; $t54 = (ord($__astroCompiler_M[$t52]) | (ord($__astroCompiler_M[$t52 + 1]) << 8)); if ($t53 < 0 || $t53 + 2 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255); $__astroCompiler_M[$t53 + 1] = chr(($t54 >> 8) & 255);
$t55 = $l11 + 2; if ($t55 < 0 || $t55 + 1 > $__astroCompiler_N) __oob($t55);
$t56 = $l3 + 382; $t57 = ord($__astroCompiler_M[$t55]); if ($t56 < 0 || $t56 + 1 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255);
$t58 = $l10; if ($t58 < 0 || $t58 + 2 > $__astroCompiler_N) __oob($t58);
$t59 = $l3 + 376; $t60 = (ord($__astroCompiler_M[$t58]) | (ord($__astroCompiler_M[$t58 + 1]) << 8)); if ($t59 < 0 || $t59 + 2 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255);
$t61 = $l10 + 2; if ($t61 < 0 || $t61 + 1 > $__astroCompiler_N) __oob($t61);
$t62 = $l3 + 378; $t63 = ord($__astroCompiler_M[$t61]); if ($t62 < 0 || $t62 + 1 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255);
$t64 = $l9 + 2; if ($t64 < 0 || $t64 + 1 > $__astroCompiler_N) __oob($t64);
$t65 = $l3 + 374; $t66 = ord($__astroCompiler_M[$t64]); if ($t65 < 0 || $t65 + 1 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255);
$t67 = $l9; if ($t67 < 0 || $t67 + 2 > $__astroCompiler_N) __oob($t67);
$t68 = $l3 + 372; $t69 = (ord($__astroCompiler_M[$t67]) | (ord($__astroCompiler_M[$t67 + 1]) << 8)); if ($t68 < 0 || $t68 + 2 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255);
$t70 = $l3 + 64; if ($t70 < 0 || $t70 + 1 > $__astroCompiler_N) __oob($t70);
$l9 = ord($__astroCompiler_M[$t70]);
$t71 = $l1 + 5; $t72 = $l4; if ($t71 < 0 || $t71 + 1 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255);
$t73 = $l1; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$l5 = unpack('V', $__astroCompiler_M, $t73)[1];
$t74 = $l5 + 28; $t75 = $l6; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255); $__astroCompiler_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroCompiler_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroCompiler_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l5 + 24; $t77 = $l7; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255); $__astroCompiler_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroCompiler_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroCompiler_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l5 + 20; $t79 = $l8; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255); $__astroCompiler_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroCompiler_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroCompiler_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$l5 = $l14;
} while (false);
$t80 = $l3 + 16; $t81 = $l5; if ($t80 < 0 || $t80 + 1 > $__astroCompiler_N) __oob($t80);
$__astroCompiler_M[$t80] = chr($t81 & 255);
$t82 = $l3 + 380; if ($t82 < 0 || $t82 + 2 > $__astroCompiler_N) __oob($t82);
$t83 = $l3 + 17; $t84 = (ord($__astroCompiler_M[$t82]) | (ord($__astroCompiler_M[$t82 + 1]) << 8)); if ($t83 < 0 || $t83 + 2 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255);
$t85 = $l3 + 382; if ($t85 < 0 || $t85 + 1 > $__astroCompiler_N) __oob($t85);
$t86 = $l3 + 19; $t87 = ord($__astroCompiler_M[$t85]); if ($t86 < 0 || $t86 + 1 > $__astroCompiler_N) __oob($t86);
$__astroCompiler_M[$t86] = chr($t87 & 255);
$t88 = $l3 + 20; $t89 = $l13; if ($t88 < 0 || $t88 + 1 > $__astroCompiler_N) __oob($t88);
$__astroCompiler_M[$t88] = chr($t89 & 255);
$t90 = $l3 + 376; if ($t90 < 0 || $t90 + 2 > $__astroCompiler_N) __oob($t90);
$t91 = $l3 + 21; $t92 = (ord($__astroCompiler_M[$t90]) | (ord($__astroCompiler_M[$t90 + 1]) << 8)); if ($t91 < 0 || $t91 + 2 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255); $__astroCompiler_M[$t91 + 1] = chr(($t92 >> 8) & 255);
$t93 = $l3 + 378; if ($t93 < 0 || $t93 + 1 > $__astroCompiler_N) __oob($t93);
$t94 = $l3 + 23; $t95 = ord($__astroCompiler_M[$t93]); if ($t94 < 0 || $t94 + 1 > $__astroCompiler_N) __oob($t94);
$__astroCompiler_M[$t94] = chr($t95 & 255);
$t96 = $l3 + 24; $t97 = $l12; if ($t96 < 0 || $t96 + 1 > $__astroCompiler_N) __oob($t96);
$__astroCompiler_M[$t96] = chr($t97 & 255);
$t98 = $l3 + 372; if ($t98 < 0 || $t98 + 2 > $__astroCompiler_N) __oob($t98);
$t99 = $l3 + 25; $t100 = (ord($__astroCompiler_M[$t98]) | (ord($__astroCompiler_M[$t98 + 1]) << 8)); if ($t99 < 0 || $t99 + 2 > $__astroCompiler_N) __oob($t99);
$__astroCompiler_M[$t99] = chr($t100 & 255); $__astroCompiler_M[$t99 + 1] = chr(($t100 >> 8) & 255);
$t101 = $l3 + 374; if ($t101 < 0 || $t101 + 1 > $__astroCompiler_N) __oob($t101);
$t102 = $l3 + 27; $t103 = ord($__astroCompiler_M[$t101]); if ($t102 < 0 || $t102 + 1 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255);
$t104 = $l3 + 28; $t105 = $l9; if ($t104 < 0 || $t104 + 1 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255);
$t106 = $l3 + 370; if ($t106 < 0 || $t106 + 1 > $__astroCompiler_N) __oob($t106);
$t107 = $l3 + 31; $t108 = ord($__astroCompiler_M[$t106]); if ($t107 < 0 || $t107 + 1 > $__astroCompiler_N) __oob($t107);
$__astroCompiler_M[$t107] = chr($t108 & 255);
$t109 = $l3 + 368; if ($t109 < 0 || $t109 + 2 > $__astroCompiler_N) __oob($t109);
$t110 = $l3 + 29; $t111 = (ord($__astroCompiler_M[$t109]) | (ord($__astroCompiler_M[$t109 + 1]) << 8)); if ($t110 < 0 || $t110 + 2 > $__astroCompiler_N) __oob($t110);
$__astroCompiler_M[$t110] = chr($t111 & 255); $__astroCompiler_M[$t110 + 1] = chr(($t111 >> 8) & 255);
$t112 = $l3 + 12; $t113 = $l15; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$__astroCompiler_M[$t112] = chr($t113 & 255); $__astroCompiler_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroCompiler_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroCompiler_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l3 + 360; if ($t114 < 0 || $t114 + 8 > $__astroCompiler_N) __oob($t114);
$t115 = $l3 + 40; $t116 = unpack('P', $__astroCompiler_M, $t114)[1]; if ($t115 < 0 || $t115 + 8 > $__astroCompiler_N) __oob($t115);
__st64($__astroCompiler_M, $t115, $t116);
$t117 = $l3 + 352; if ($t117 < 0 || $t117 + 8 > $__astroCompiler_N) __oob($t117);
$t118 = $l3 + 32; $t119 = unpack('P', $__astroCompiler_M, $t117)[1]; if ($t118 < 0 || $t118 + 8 > $__astroCompiler_N) __oob($t118);
__st64($__astroCompiler_M, $t118, $t119);
do {
do {
do {
do {
do {
$t120 = ($l15 === 4294967294);
if ($t120) { break 1; }
C7408::f7408(($l3 + 12) & 0xFFFFFFFF);
$l5 = 2;
break 2;
} while (false);
$t121 = $l3 + 20; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$l9 = unpack('V', $__astroCompiler_M, $t121)[1];
$t122 = $l3 + 24; if ($t122 < 0 || $t122 + 8 > $__astroCompiler_N) __oob($t122);
$l16 = unpack('P', $__astroCompiler_M, $t122)[1];
$t123 = $l3 + 16; $t124 = $l16; if ($t123 < 0 || $t123 + 8 > $__astroCompiler_N) __oob($t123);
__st64($__astroCompiler_M, $t123, $t124);
$t125 = $l3 + 12; $t126 = $l9; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$__astroCompiler_M[$t125] = chr($t126 & 255); $__astroCompiler_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroCompiler_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroCompiler_M[$t125 + 3] = chr(($t126 >> 24) & 255);
$t127 = ($l9 === 4294967295);
if ($t127) { break 1; }
$t128 = $l1 + 5; if ($t128 < 0 || $t128 + 1 > $__astroCompiler_N) __oob($t128);
$l11 = ord($__astroCompiler_M[$t128]);
$t129 = $l1; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
$l10 = unpack('V', $__astroCompiler_M, $t129)[1];
$t130 = $l10 + 28; if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
$l12 = unpack('V', $__astroCompiler_M, $t130)[1];
$t131 = $l10 + 24; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$l13 = unpack('V', $__astroCompiler_M, $t131)[1];
$t132 = $l10 + 20; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$l15 = unpack('V', $__astroCompiler_M, $t132)[1];
C9176::f9176(($l3 + 384) & 0xFFFFFFFF, $l1, 1204670, 3);
do {
$t133 = $l3 + 384; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$t134 = ((unpack('V', $__astroCompiler_M, $t133)[1]) === 4294967295);
if ($t134) { break 1; }
$t135 = $l1 + 5; $t136 = $l11; if ($t135 < 0 || $t135 + 1 > $__astroCompiler_N) __oob($t135);
$__astroCompiler_M[$t135] = chr($t136 & 255);
$t137 = $l1; if ($t137 < 0 || $t137 + 4 > $__astroCompiler_N) __oob($t137);
$l10 = unpack('V', $__astroCompiler_M, $t137)[1];
$t138 = $l10 + 28; $t139 = $l12; if ($t138 < 0 || $t138 + 4 > $__astroCompiler_N) __oob($t138);
$__astroCompiler_M[$t138] = chr($t139 & 255); $__astroCompiler_M[$t138 + 1] = chr(($t139 >> 8) & 255); $__astroCompiler_M[$t138 + 2] = chr(($t139 >> 16) & 255); $__astroCompiler_M[$t138 + 3] = chr(($t139 >> 24) & 255);
$t140 = $l10 + 24; $t141 = $l13; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$__astroCompiler_M[$t140] = chr($t141 & 255); $__astroCompiler_M[$t140 + 1] = chr(($t141 >> 8) & 255); $__astroCompiler_M[$t140 + 2] = chr(($t141 >> 16) & 255); $__astroCompiler_M[$t140 + 3] = chr(($t141 >> 24) & 255);
$t142 = $l10 + 20; $t143 = $l15; if ($t142 < 0 || $t142 + 4 > $__astroCompiler_N) __oob($t142);
$__astroCompiler_M[$t142] = chr($t143 & 255); $__astroCompiler_M[$t142 + 1] = chr(($t143 >> 8) & 255); $__astroCompiler_M[$t142 + 2] = chr(($t143 >> 16) & 255); $__astroCompiler_M[$t142 + 3] = chr(($t143 >> 24) & 255);
} while (false);
$t144 = $l3 + 384; if ($t144 < 0 || $t144 + 4 > $__astroCompiler_N) __oob($t144);
$l11 = unpack('V', $__astroCompiler_M, $t144)[1];
C7422::f7422(($l3 + 384) & 0xFFFFFFFF);
$l10 = 4294967294;
do {
do {
$t145 = ($l11 !== 4294967295);
if ($t145) { break 1; }
C10734::f10734(($l3 + 148) & 0xFFFFFFFF, $l1, 0, $l2);
$l1 = ((($l3 + 148) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$t146 = $l3 + 148; if ($t146 < 0 || $t146 + 4 > $__astroCompiler_N) __oob($t146);
$l10 = unpack('V', $__astroCompiler_M, $t146)[1];
$t147 = ($l10 === 4294967294);
if ($t147) { break 2; }
__copy($__astroCompiler_M, ($l3 + 48) & 0xFFFFFFFF, $l1, 100);
__copy($__astroCompiler_M, ($l3 + 252) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF, 100);
} while (false);
$t148 = $l3 + 148; $t149 = 0; if ($t148 < 0 || $t148 + 4 > $__astroCompiler_N) __oob($t148);
$__astroCompiler_M[$t148] = chr($t149 & 255); $__astroCompiler_M[$t148 + 1] = chr(($t149 >> 8) & 255); $__astroCompiler_M[$t148 + 2] = chr(($t149 >> 16) & 255); $__astroCompiler_M[$t148 + 3] = chr(($t149 >> 24) & 255);
C9383::f9383(($l3 + 148) & 0xFFFFFFFF);
break 3;
} while (false);
__copy($__astroCompiler_M, ($l3 + 48) & 0xFFFFFFFF, $l1, 36);
__copy($__astroCompiler_M, ($l0 + 4) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF, 36);
$t150 = $l0; $t151 = 4294967295; if ($t150 < 0 || $t150 + 4 > $__astroCompiler_N) __oob($t150);
$__astroCompiler_M[$t150] = chr($t151 & 255); $__astroCompiler_M[$t150 + 1] = chr(($t151 >> 8) & 255); $__astroCompiler_M[$t150 + 2] = chr(($t151 >> 16) & 255); $__astroCompiler_M[$t150 + 3] = chr(($t151 >> 24) & 255);
C9383::f9383(($l3 + 12) & 0xFFFFFFFF);
break 4;
} while (false);
C10734::f10734(($l3 + 148) & 0xFFFFFFFF, $l1, 1, $l2);
$l1 = ((($l3 + 148) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$t152 = $l3 + 148; if ($t152 < 0 || $t152 + 4 > $__astroCompiler_N) __oob($t152);
$l10 = unpack('V', $__astroCompiler_M, $t152)[1];
$t153 = ($l10 === 4294967294);
if ($t153) { break 2; }
__copy($__astroCompiler_M, ($l3 + 48) & 0xFFFFFFFF, $l1, 100);
__copy($__astroCompiler_M, ($l3 + 252) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF, 100);
$l9 = 0;
} while (false);
$t154 = $l0 + 12; $t155 = $l10; if ($t154 < 0 || $t154 + 4 > $__astroCompiler_N) __oob($t154);
$__astroCompiler_M[$t154] = chr($t155 & 255); $__astroCompiler_M[$t154 + 1] = chr(($t155 >> 8) & 255); $__astroCompiler_M[$t154 + 2] = chr(($t155 >> 16) & 255); $__astroCompiler_M[$t154 + 3] = chr(($t155 >> 24) & 255);
$t156 = $l0 + 4; $t157 = $l16; if ($t156 < 0 || $t156 + 8 > $__astroCompiler_N) __oob($t156);
__st64($__astroCompiler_M, $t156, $t157);
$t158 = $l0; $t159 = $l9; if ($t158 < 0 || $t158 + 4 > $__astroCompiler_N) __oob($t158);
$__astroCompiler_M[$t158] = chr($t159 & 255); $__astroCompiler_M[$t158 + 1] = chr(($t159 >> 8) & 255); $__astroCompiler_M[$t158 + 2] = chr(($t159 >> 16) & 255); $__astroCompiler_M[$t158 + 3] = chr(($t159 >> 24) & 255);
__copy($__astroCompiler_M, ($l0 + 16) & 0xFFFFFFFF, ($l3 + 252) & 0xFFFFFFFF, 100);
$t160 = $l0 + 116; $t161 = $l5; if ($t160 < 0 || $t160 + 1 > $__astroCompiler_N) __oob($t160);
$__astroCompiler_M[$t160] = chr($t161 & 255);
break 2;
} while (false);
__copy($__astroCompiler_M, ($l3 + 48) & 0xFFFFFFFF, $l1, 36);
__copy($__astroCompiler_M, ($l0 + 4) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF, 36);
$t162 = $l0; $t163 = 4294967295; if ($t162 < 0 || $t162 + 4 > $__astroCompiler_N) __oob($t162);
$__astroCompiler_M[$t162] = chr($t163 & 255); $__astroCompiler_M[$t162 + 1] = chr(($t163 >> 8) & 255); $__astroCompiler_M[$t162 + 2] = chr(($t163 >> 16) & 255); $__astroCompiler_M[$t162 + 3] = chr(($t163 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l3 + 416) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
