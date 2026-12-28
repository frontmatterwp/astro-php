<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3208 {
public static function f3208($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
do {
$l4 = ($l2 + 224) & 0xFFFFFFFF;
$t0 = $l2 + 308; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = C2721::f2721($l4, $l5);
$t2 = (($t1 & 4) === 0);
if ($t2) { break 1; }
do {
do {
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l6 = ord($__astroCompiler_M[$t3]);
$t4 = ($l6 !== 7);
if ($t4) { break 1; }
$l7 = 12;
$l8 = 8;
break 2;
} while (false);
$t5 = ($l6 !== 49);
if ($t5) { break 2; }
$l7 = 28;
$l8 = 24;
} while (false);
$t6 = $l1 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l9 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = (($l9 + $l7) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l7 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l3 + 56; $t9 = $l7; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = (($l9 + $l8) & 0xFFFFFFFF); if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l8 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l3 + 52; $t12 = $l8; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = C3358::f3358($l8, $l7, 1110025, 3);
$t14 = ($t13 === 0);
if ($t14) { break 1; }
do {
$t15 = ($l7 < 4);
if ($t15) { break 1; }
$t16 = $l8 + 3; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = (((((ord($__astroCompiler_M[$t16])) + 4294967231) & 0xFFFFFFFF) & 255) > 25);
if ($t17) { break 2; }
} while (false);
do {
$t18 = C716::f716($l8, $l7, 1109793, 8);
$t19 = $t18;
if ($t19) { break 1; }
$t20 = C716::f716($l8, $l7, 1109801, 10);
$t21 = $t20;
if ($t21) { break 1; }
$t22 = C716::f716($l8, $l7, 1109811, 9);
$t23 = $t22;
if ($t23) { break 1; }
$t24 = C716::f716($l8, $l7, 1109820, 15);
$t25 = $t24;
if ($t25) { break 1; }
$t26 = C716::f716($l8, $l7, 1109835, 7);
$t27 = $t26;
if ($t27) { break 1; }
$t28 = C716::f716($l8, $l7, 1109842, 11);
$t29 = $t28;
if ($t29) { break 1; }
$t30 = C716::f716($l8, $l7, 1109853, 6);
$t31 = $t30;
if ($t31) { break 1; }
$t32 = C716::f716($l8, $l7, 1109859, 10);
$t33 = $t32;
if ($t33) { break 1; }
$t34 = C716::f716($l8, $l7, 1109869, 19);
$t35 = $t34;
if ($t35) { break 1; }
$t36 = C716::f716($l8, $l7, 1109888, 13);
$t37 = $t36;
if ($t37) { break 1; }
$t38 = C716::f716($l8, $l7, 1109901, 5);
$t39 = $t38;
if ($t39) { break 1; }
$t40 = C716::f716($l8, $l7, 1109906, 16);
$t41 = $t40;
if ($t41) { break 1; }
$t42 = C716::f716($l8, $l7, 1109922, 13);
$t43 = $t42;
if ($t43) { break 1; }
$t44 = C716::f716($l8, $l7, 1109935, 18);
$t45 = $t44;
if ($t45) { break 1; }
$t46 = C716::f716($l8, $l7, 1109953, 20);
$t47 = $t46;
if ($t47) { break 1; }
$t48 = C716::f716($l8, $l7, 1109973, 13);
$t49 = $t48;
if ($t49) { break 1; }
$t50 = C716::f716($l8, $l7, 1109986, 12);
$t51 = $t50;
if ($t51) { break 1; }
$t52 = C716::f716($l8, $l7, 1109998, 14);
$t53 = $t52;
if ($t53) { break 1; }
$t54 = C716::f716($l8, $l7, 1110012, 13);
$t55 = $t54;
if ($t55) { break 1; }
$l10 = 0;
do {
$t56 = ($l6 === 7);
if ($t56) { break 1; }
$t57 = ($l6 !== 49);
if ($t57) { break 4; }
$t58 = $l9 + 8; if ($t58 < 0 || $t58 + 1 > $__astroCompiler_N) __oob($t58);
$t59 = ((ord($__astroCompiler_M[$t58])) !== 7);
if ($t59) { break 2; }
$t60 = $l9 + 12; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$l9 = unpack('V', $__astroCompiler_M, $t60)[1];
$l10 = 1;
} while (false);
$t61 = $l9 + 12; if ($t61 < 0 || $t61 + 8 > $__astroCompiler_N) __oob($t61);
$l13 = unpack('P', $__astroCompiler_M, $t61)[1];
$t62 = $l9 + 8; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$l9 = unpack('V', $__astroCompiler_M, $t62)[1];
C2745::f2745(($l3 + 72) & 0xFFFFFFFF, ($l0 + 140) & 0xFFFFFFFF, $l5);
do {
do {
$t63 = $l3 + 84; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$l6 = unpack('V', $__astroCompiler_M, $t63)[1];
$t64 = ($l6 === 0);
if ($t64) { break 1; }
$t65 = $l3 + 72; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
$l14 = unpack('P', $__astroCompiler_M, $t65)[1];
$t66 = $l3 + 80; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$l11 = unpack('V', $__astroCompiler_M, $t66)[1];
$t67 = $l3 + 84; $t68 = 0; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255); $__astroCompiler_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroCompiler_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroCompiler_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l3 + 76; $t70 = 17179869184; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
__st64($__astroCompiler_M, $t69, $t70);
$t71 = $l3 + 72; $t72 = $l11; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = C2973::f2973($l6, $l14, ($l3 + 72) & 0xFFFFFFFF);
$l6 = $t73;
break 2;
} while (false);
$t74 = $l3 + 72; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$l6 = unpack('V', $__astroCompiler_M, $t74)[1];
} while (false);
$t75 = C3035::f3035($l4, $l5);
$l12 = $t75;
$t76 = ($l12 === 0);
if ($t76) { break 4; }
$l11 = ($l6 + 4294967284) & 0xFFFFFFFF;
$t77 = $l3 + 76; $t78 = $l13; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
__st64($__astroCompiler_M, $t77, $t78);
$t79 = $l3 + 72; $t80 = $l9; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255); $__astroCompiler_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroCompiler_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroCompiler_M[$t79 + 3] = chr(($t80 >> 24) & 255);
do {
do {
$t81 = C5774::f5774($l4, $l12, ($l3 + 72) & 0xFFFFFFFF);
$l4 = $t81;
$t82 = $l4;
if ($t82) { break 1; }
$l10 = 255;
break 2;
} while (false);
$t83 = $l3 + 76; $t84 = $l13; if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
__st64($__astroCompiler_M, $t83, $t84);
$t85 = $l3 + 72; $t86 = $l9; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255); $__astroCompiler_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroCompiler_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroCompiler_M[$t85 + 3] = chr(($t86 >> 24) & 255);
C2719::f2719(($l3 + 40) & 0xFFFFFFFF, $l2, 0, 0, ($l3 + 72) & 0xFFFFFFFF, $l4, 1);
$t87 = $l3 + 44; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$l9 = unpack('V', $__astroCompiler_M, $t87)[1];
do {
$t88 = $l10;
if ($t88) { break 1; }
$l10 = 7;
break 2;
} while (false);
$t89 = $l2 + 352; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$l4 = unpack('V', $__astroCompiler_M, $t89)[1];
$t90 = C1098::f1098($l8, $l7);
$l10 = $t90;
$t91 = $l3 + 92; $t92 = 4294967295; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255); $__astroCompiler_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroCompiler_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroCompiler_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l3 + 88; $t94 = $l10; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255); $__astroCompiler_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroCompiler_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroCompiler_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l3 + 84; $t96 = $l7; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$__astroCompiler_M[$t95] = chr($t96 & 255); $__astroCompiler_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroCompiler_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroCompiler_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$t97 = $l3 + 80; $t98 = $l8; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$__astroCompiler_M[$t97] = chr($t98 & 255); $__astroCompiler_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroCompiler_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroCompiler_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$t99 = $l3 + 72; $t100 = 0; if ($t99 < 0 || $t99 + 8 > $__astroCompiler_N) __oob($t99);
__st64($__astroCompiler_M, $t99, $t100);
C2472::f2472(($l3 + 32) & 0xFFFFFFFF, $l4, 0, 0, 7, $l9, ($l3 + 72) & 0xFFFFFFFF, 0);
$t101 = $l3 + 36; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$l9 = unpack('V', $__astroCompiler_M, $t101)[1];
$l10 = 49;
} while (false);
do {
$l12 = ($l6 + 4294967292) & 0xFFFFFFFF;
$t102 = $l12; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$l4 = unpack('V', $__astroCompiler_M, $t102)[1];
$t103 = $l11; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$t104 = ($l4 !== (unpack('V', $__astroCompiler_M, $t103)[1]));
if ($t104) { break 1; }
C3113::f3113($l11);
} while (false);
$t105 = (($l6 + 4294967288) & 0xFFFFFFFF); if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$l6 = ((unpack('V', $__astroCompiler_M, $t105)[1]) + (($l4 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t106 = $l6 + 4; $t107 = $l9; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$__astroCompiler_M[$t106] = chr($t107 & 255); $__astroCompiler_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroCompiler_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroCompiler_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = $l6; $t109 = $l10; if ($t108 < 0 || $t108 + 1 > $__astroCompiler_N) __oob($t108);
$__astroCompiler_M[$t108] = chr($t109 & 255);
$t110 = $l12; $t111 = ($l4 + 1) & 0xFFFFFFFF; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$__astroCompiler_M[$t110] = chr($t111 & 255); $__astroCompiler_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroCompiler_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroCompiler_M[$t110 + 3] = chr(($t111 >> 24) & 255);
} while (false);
do {
do {
$t112 = $l2 + 340; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$l4 = unpack('V', $__astroCompiler_M, $t112)[1];
$t113 = $l4; if ($t113 < 0 || $t113 + 2 > $__astroCompiler_N) __oob($t113);
$t114 = (((ord($__astroCompiler_M[$t113]) | (ord($__astroCompiler_M[$t113 + 1]) << 8))) === 61);
if ($t114) { break 1; }
$l11 = 1;
$l4 = 0;
break 2;
} while (false);
$t115 = $l4 + 4; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
C6306::f6306(($l3 + 24) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t115)[1]) + 8) & 0xFFFFFFFF);
$t116 = $l3 + 24; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$t117 = $l3 + 28; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$t118 = $l2 + 96; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$t119 = $l2 + 100; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
C7106::f7106(($l3 + 16) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t116)[1], unpack('V', $__astroCompiler_M, $t117)[1], unpack('V', $__astroCompiler_M, $t118)[1], unpack('V', $__astroCompiler_M, $t119)[1]);
$t120 = $l3 + 20; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$l4 = unpack('V', $__astroCompiler_M, $t120)[1];
$t121 = $l3 + 16; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$l11 = unpack('V', $__astroCompiler_M, $t121)[1];
} while (false);
$l12 = ($l1 + 20) & 0xFFFFFFFF;
$t122 = $l1 + 24; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$l9 = unpack('V', $__astroCompiler_M, $t122)[1];
do {
do {
do {
do {
$t123 = C2630::f2630(($l3 + 52) & 0xFFFFFFFF, 1110608);
$t124 = ($t123 === 0);
if ($t124) { break 1; }
$t125 = $l9;
if ($t125) { break 2; }
} while (false);
$l6 = 2;
$l1 = 0;
$l10 = 1;
$t126 = C2630::f2630(($l3 + 52) & 0xFFFFFFFF, 1110632);
$t127 = ($t126 === 0);
if ($t127) { break 3; }
$t128 = ($l9 <= 1);
if ($t128) { break 3; }
$t129 = C2494::f2494($l12, 1, 1110640);
$l1 = $t129;
break 2;
} while (false);
$t130 = C2494::f2494($l12, 0, 1110616);
$l1 = $t130;
} while (false);
C6306::f6306(($l3 + 8) & 0xFFFFFFFF, $l1);
$t131 = $l3 + 8; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$t132 = $l3 + 12; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$t133 = $l2 + 96; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$t134 = $l2 + 100; if ($t134 < 0 || $t134 + 4 > $__astroCompiler_N) __oob($t134);
C7106::f7106($l3, unpack('V', $__astroCompiler_M, $t131)[1], unpack('V', $__astroCompiler_M, $t132)[1], unpack('V', $__astroCompiler_M, $t133)[1], unpack('V', $__astroCompiler_M, $t134)[1]);
$t135 = $l3 + 4; if ($t135 < 0 || $t135 + 4 > $__astroCompiler_N) __oob($t135);
$l1 = unpack('V', $__astroCompiler_M, $t135)[1];
$l6 = ($l1 + 4) & 0xFFFFFFFF;
$t136 = $l3; if ($t136 < 0 || $t136 + 4 > $__astroCompiler_N) __oob($t136);
$l10 = unpack('V', $__astroCompiler_M, $t136)[1];
} while (false);
C2746::f2746(($l3 + 72) & 0xFFFFFFFF, ($l0 + 124) & 0xFFFFFFFF, $l5);
$l5 = ((($l4 + $l7) & 0xFFFFFFFF) + $l6) & 0xFFFFFFFF;
$t137 = $l3 + 72; if ($t137 < 0 || $t137 + 4 > $__astroCompiler_N) __oob($t137);
$l2 = unpack('V', $__astroCompiler_M, $t137)[1];
do {
do {
$t138 = $l3 + 84; if ($t138 < 0 || $t138 + 4 > $__astroCompiler_N) __oob($t138);
$l0 = unpack('V', $__astroCompiler_M, $t138)[1];
$t139 = ($l0 === 0);
if ($t139) { break 1; }
$t140 = $l3 + 76; if ($t140 < 0 || $t140 + 8 > $__astroCompiler_N) __oob($t140);
$l13 = unpack('P', $__astroCompiler_M, $t140)[1];
$t141 = $l3 + 84; $t142 = $l0; if ($t141 < 0 || $t141 + 4 > $__astroCompiler_N) __oob($t141);
$__astroCompiler_M[$t141] = chr($t142 & 255); $__astroCompiler_M[$t141 + 1] = chr(($t142 >> 8) & 255); $__astroCompiler_M[$t141 + 2] = chr(($t142 >> 16) & 255); $__astroCompiler_M[$t141 + 3] = chr(($t142 >> 24) & 255);
$t143 = $l3 + 76; $t144 = $l13; if ($t143 < 0 || $t143 + 8 > $__astroCompiler_N) __oob($t143);
__st64($__astroCompiler_M, $t143, $t144);
$t145 = $l3 + 72; $t146 = $l2; if ($t145 < 0 || $t145 + 4 > $__astroCompiler_N) __oob($t145);
$__astroCompiler_M[$t145] = chr($t146 & 255); $__astroCompiler_M[$t145 + 1] = chr(($t146 >> 8) & 255); $__astroCompiler_M[$t145 + 2] = chr(($t146 >> 16) & 255); $__astroCompiler_M[$t145 + 3] = chr(($t146 >> 24) & 255);
C2743::f2743(($l3 + 60) & 0xFFFFFFFF, $l5);
$t147 = C3114::f3114(($l3 + 72) & 0xFFFFFFFF, ($l3 + 60) & 0xFFFFFFFF);
$l2 = $t147;
break 2;
} while (false);
$l2 = ($l2 + 4294967284) & 0xFFFFFFFF;
C3342::f3342($l2, ($l5 + 2) & 0xFFFFFFFF);
C117::f117($l2, 1110656, 2);
} while (false);
C117::f117($l2, $l8, $l7);
C2546::f2546($l2, 123);
C117::f117($l2, $l11, $l4);
do {
$t148 = ($l1 === 0);
if ($t148) { break 1; }
C2546::f2546($l2, 40);
C117::f117($l2, $l10, $l1);
C2546::f2546($l2, 41);
} while (false);
C2546::f2546($l2, 125);
} while (false);
$__astroCompiler_G0 = ($l3 + 96) & 0xFFFFFFFF;
return;
} while (false);
C11753::f11753(1094512, 40, 1110592);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1110576);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
