<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9236 {
public static function f9236($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l7 = ($__astroCompiler_G0 - 112) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l7;
$t0 = $l7 + 20; $t1 = $l5; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l7 + 16; $t3 = $l4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
do {
do {
do {
$t4 = (($l6 & 18) === 0);
if ($t4) { break 1; }
$t5 = $l7 + 80; $t6 = 6; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
C9025::f9025(($l7 + 44) & 0xFFFFFFFF, ($l7 + 80) & 0xFFFFFFFF);
$t7 = $l7 + 76; $t8 = $l3; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l7 + 72; $t10 = $l2; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
__copy($__astroCompiler_M, $l0, ($l7 + 44) & 0xFFFFFFFF, 36);
break 2;
} while (false);
do {
$t11 = $l6 & 12;
if ($t11) { break 1; }
$l8 = $l4;
$l9 = $l5;
do {
$t12 = ($l5 !== 4294967295);
if ($t12) { break 1; }
$t13 = $l4 + 8; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l9 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l4 + 4; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l8 = unpack('V', $__astroCompiler_M, $t14)[1];
} while (false);
C7513::f7513(($l7 + 8) & 0xFFFFFFFF, ($l7 + 44) & 0xFFFFFFFF, 13, $l8, $l9);
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t15 = $l7 + 8; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l8 = unpack('V', $__astroCompiler_M, $t15)[1];
$l9 = ($l8) ? $l8 : 1198568;
$t16 = $l7 + 12; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l8 = ($l8) ? (unpack('V', $__astroCompiler_M, $t16)[1]) : 1;
$t17 = C716::f716($l9, $l8, 1204751, 11);
$t18 = $t17;
if ($t18) { break 1; }
$t19 = C716::f716($l9, $l8, 1204762, 10);
$t20 = $t19;
if ($t20) { break 2; }
$t21 = C716::f716($l9, $l8, 1204772, 10);
$t22 = $t21;
if ($t22) { break 3; }
$t23 = C716::f716($l9, $l8, 1204782, 4);
$t24 = $t23;
if ($t24) { break 4; }
$t25 = C716::f716($l9, $l8, 1204786, 5);
$t26 = $t25;
if ($t26) { break 5; }
$t27 = C716::f716($l9, $l8, 1204791, 5);
$t28 = $t27;
if ($t28) { break 6; }
$t29 = C716::f716($l9, $l8, 1204796, 4);
$t30 = $t29;
if ($t30) { break 7; }
$t31 = C716::f716($l9, $l8, 1204800, 13);
$t32 = $t31;
if ($t32) { break 8; }
$t33 = C716::f716($l9, $l8, 1204813, 12);
$t34 = $t33;
if ($t34) { break 9; }
$t35 = C716::f716($l9, $l8, 1204825, 12);
$t36 = ($t35 === 0);
if ($t36) { break 11; }
$t37 = $l0 + 16; $t38 = 5; if ($t37 < 0 || $t37 + 2 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255);
$t39 = $l0 + 8; $t40 = 4294967296; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
__st64($__astroCompiler_M, $t39, $t40);
$t41 = $l0 + 4; $t42 = 46; if ($t41 < 0 || $t41 + 1 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255);
break 10;
} while (false);
$t43 = $l0 + 16; $t44 = 0; if ($t43 < 0 || $t43 + 2 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255);
$t45 = $l0 + 8; $t46 = 4294967296; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
__st64($__astroCompiler_M, $t45, $t46);
$t47 = $l0 + 4; $t48 = 46; if ($t47 < 0 || $t47 + 1 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255);
break 9;
} while (false);
$t49 = $l0 + 16; $t50 = 1; if ($t49 < 0 || $t49 + 2 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255);
$t51 = $l0 + 8; $t52 = 4294967296; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
__st64($__astroCompiler_M, $t51, $t52);
$t53 = $l0 + 4; $t54 = 46; if ($t53 < 0 || $t53 + 1 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255);
break 8;
} while (false);
$t55 = $l0 + 16; $t56 = 2; if ($t55 < 0 || $t55 + 2 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255);
$t57 = $l0 + 8; $t58 = 4294967296; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
__st64($__astroCompiler_M, $t57, $t58);
$t59 = $l0 + 4; $t60 = 46; if ($t59 < 0 || $t59 + 1 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255);
break 7;
} while (false);
$t61 = $l0 + 4; $t62 = 43; if ($t61 < 0 || $t61 + 1 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255);
break 6;
} while (false);
$t63 = $l0 + 4; $t64 = 44; if ($t63 < 0 || $t63 + 1 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255);
break 5;
} while (false);
$t65 = $l0 + 4; $t66 = 45; if ($t65 < 0 || $t65 + 1 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255);
break 4;
} while (false);
$t67 = $l0 + 8; $t68 = 4294967295; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255); $__astroCompiler_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroCompiler_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroCompiler_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l0 + 4; $t70 = 51; if ($t69 < 0 || $t69 + 1 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255);
break 3;
} while (false);
$t71 = $l0 + 16; $t72 = 3; if ($t71 < 0 || $t71 + 2 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255);
$t73 = $l0 + 8; $t74 = 4294967296; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
__st64($__astroCompiler_M, $t73, $t74);
$t75 = $l0 + 4; $t76 = 46; if ($t75 < 0 || $t75 + 1 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255);
break 2;
} while (false);
$t77 = $l0 + 16; $t78 = 4; if ($t77 < 0 || $t77 + 2 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255); $__astroCompiler_M[$t77 + 1] = chr(($t78 >> 8) & 255);
$t79 = $l0 + 8; $t80 = 4294967296; if ($t79 < 0 || $t79 + 8 > $__astroCompiler_N) __oob($t79);
__st64($__astroCompiler_M, $t79, $t80);
$t81 = $l0 + 4; $t82 = 46; if ($t81 < 0 || $t81 + 1 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255);
} while (false);
$t83 = $l0; $t84 = 4294967294; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
break 2;
} while (false);
do {
do {
do {
$t85 = (($l6 & 512) === 0);
if ($t85) { break 1; }
$l8 = $l4;
$l9 = $l5;
do {
$t86 = ($l5 !== 4294967295);
if ($t86) { break 1; }
$t87 = $l4 + 8; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$l9 = unpack('V', $__astroCompiler_M, $t87)[1];
$t88 = $l4 + 4; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$l8 = unpack('V', $__astroCompiler_M, $t88)[1];
} while (false);
C7513::f7513($l7, ($l7 + 44) & 0xFFFFFFFF, 10, $l8, $l9);
$t89 = $l7; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$l8 = unpack('V', $__astroCompiler_M, $t89)[1];
$t90 = $l7 + 4; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$t91 = C716::f716(($l8) ? $l8 : 1198568, ($l8) ? (unpack('V', $__astroCompiler_M, $t90)[1]) : 1, 1204772, 10);
$t92 = $t91;
if ($t92) { break 2; }
} while (false);
C9243::f9243(($l7 + 44) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5);
$t93 = $l7 + 48; if ($t93 < 0 || $t93 + 8 > $__astroCompiler_N) __oob($t93);
$t94 = $l7 + 80; $t95 = unpack('P', $__astroCompiler_M, $t93)[1]; if ($t94 < 0 || $t94 + 8 > $__astroCompiler_N) __oob($t94);
__st64($__astroCompiler_M, $t94, $t95);
$t96 = $l7 + 56; if ($t96 < 0 || $t96 + 8 > $__astroCompiler_N) __oob($t96);
$t97 = $l7 + 88; $t98 = unpack('P', $__astroCompiler_M, $t96)[1]; if ($t97 < 0 || $t97 + 8 > $__astroCompiler_N) __oob($t97);
__st64($__astroCompiler_M, $t97, $t98);
$t99 = $l7 + 64; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$t100 = $l7 + 96; $t101 = unpack('V', $__astroCompiler_M, $t99)[1]; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$__astroCompiler_M[$t100] = chr($t101 & 255); $__astroCompiler_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroCompiler_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroCompiler_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l7 + 44; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$l5 = unpack('V', $__astroCompiler_M, $t102)[1];
$t103 = ($l5 === 4294967294);
if ($t103) { break 2; }
$t104 = $l7 + 76; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$t105 = $l0 + 32; $t106 = unpack('V', $__astroCompiler_M, $t104)[1]; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$__astroCompiler_M[$t105] = chr($t106 & 255); $__astroCompiler_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroCompiler_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroCompiler_M[$t105 + 3] = chr(($t106 >> 24) & 255);
$t107 = $l7 + 68; if ($t107 < 0 || $t107 + 8 > $__astroCompiler_N) __oob($t107);
$t108 = $l0 + 24; $t109 = unpack('P', $__astroCompiler_M, $t107)[1]; if ($t108 < 0 || $t108 + 8 > $__astroCompiler_N) __oob($t108);
__st64($__astroCompiler_M, $t108, $t109);
$t110 = $l7 + 96; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$t111 = $l0 + 20; $t112 = unpack('V', $__astroCompiler_M, $t110)[1]; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$__astroCompiler_M[$t111] = chr($t112 & 255); $__astroCompiler_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroCompiler_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroCompiler_M[$t111 + 3] = chr(($t112 >> 24) & 255);
$t113 = $l7 + 88; if ($t113 < 0 || $t113 + 8 > $__astroCompiler_N) __oob($t113);
$t114 = $l0 + 12; $t115 = unpack('P', $__astroCompiler_M, $t113)[1]; if ($t114 < 0 || $t114 + 8 > $__astroCompiler_N) __oob($t114);
__st64($__astroCompiler_M, $t114, $t115);
$t116 = $l7 + 80; if ($t116 < 0 || $t116 + 8 > $__astroCompiler_N) __oob($t116);
$t117 = $l0 + 4; $t118 = unpack('P', $__astroCompiler_M, $t116)[1]; if ($t117 < 0 || $t117 + 8 > $__astroCompiler_N) __oob($t117);
__st64($__astroCompiler_M, $t117, $t118);
$t119 = $l0; $t120 = $l5; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$__astroCompiler_M[$t119] = chr($t120 & 255); $__astroCompiler_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroCompiler_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroCompiler_M[$t119 + 3] = chr(($t120 >> 24) & 255);
break 4;
} while (false);
$t121 = $l0 + 16; $t122 = 2; if ($t121 < 0 || $t121 + 2 > $__astroCompiler_N) __oob($t121);
$__astroCompiler_M[$t121] = chr($t122 & 255); $__astroCompiler_M[$t121 + 1] = chr(($t122 >> 8) & 255);
$t123 = $l0 + 8; $t124 = 4294967296; if ($t123 < 0 || $t123 + 8 > $__astroCompiler_N) __oob($t123);
__st64($__astroCompiler_M, $t123, $t124);
$t125 = $l0 + 4; $t126 = 46; if ($t125 < 0 || $t125 + 1 > $__astroCompiler_N) __oob($t125);
$__astroCompiler_M[$t125] = chr($t126 & 255);
$t127 = $l0; $t128 = 4294967294; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$__astroCompiler_M[$t127] = chr($t128 & 255); $__astroCompiler_M[$t127 + 1] = chr(($t128 >> 8) & 255); $__astroCompiler_M[$t127 + 2] = chr(($t128 >> 16) & 255); $__astroCompiler_M[$t127 + 3] = chr(($t128 >> 24) & 255);
break 2;
} while (false);
$t129 = $l7 + 80; if ($t129 < 0 || $t129 + 8 > $__astroCompiler_N) __oob($t129);
$t130 = $l7 + 24; $t131 = unpack('P', $__astroCompiler_M, $t129)[1]; if ($t130 < 0 || $t130 + 8 > $__astroCompiler_N) __oob($t130);
__st64($__astroCompiler_M, $t130, $t131);
$t132 = $l7 + 88; if ($t132 < 0 || $t132 + 8 > $__astroCompiler_N) __oob($t132);
$t133 = $l7 + 32; $t134 = unpack('P', $__astroCompiler_M, $t132)[1]; if ($t133 < 0 || $t133 + 8 > $__astroCompiler_N) __oob($t133);
__st64($__astroCompiler_M, $t133, $t134);
$t135 = $l7 + 96; if ($t135 < 0 || $t135 + 4 > $__astroCompiler_N) __oob($t135);
$t136 = $l7 + 40; $t137 = unpack('V', $__astroCompiler_M, $t135)[1]; if ($t136 < 0 || $t136 + 4 > $__astroCompiler_N) __oob($t136);
$__astroCompiler_M[$t136] = chr($t137 & 255); $__astroCompiler_M[$t136 + 1] = chr(($t137 >> 8) & 255); $__astroCompiler_M[$t136 + 2] = chr(($t137 >> 16) & 255); $__astroCompiler_M[$t136 + 3] = chr(($t137 >> 24) & 255);
do {
do {
do {
do {
do {
do {
$t138 = $l6 & 256;
if ($t138) { break 1; }
$t139 = $l7 + 24; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
$l5 = unpack('V', $__astroCompiler_M, $t139)[1];
$t140 = $l6 & 8;
if ($t140) { break 2; }
$t141 = ($l5 !== 2147483704);
if ($t141) { break 6; }
$t142 = $l7 + 80; $t143 = 3; if ($t142 < 0 || $t142 + 4 > $__astroCompiler_N) __oob($t142);
$__astroCompiler_M[$t142] = chr($t143 & 255); $__astroCompiler_M[$t142 + 1] = chr(($t143 >> 8) & 255); $__astroCompiler_M[$t142 + 2] = chr(($t143 >> 16) & 255); $__astroCompiler_M[$t142 + 3] = chr(($t143 >> 24) & 255);
C9025::f9025(($l7 + 44) & 0xFFFFFFFF, ($l7 + 80) & 0xFFFFFFFF);
$t144 = $l7 + 76; $t145 = $l3; if ($t144 < 0 || $t144 + 4 > $__astroCompiler_N) __oob($t144);
$__astroCompiler_M[$t144] = chr($t145 & 255); $__astroCompiler_M[$t144 + 1] = chr(($t145 >> 8) & 255); $__astroCompiler_M[$t144 + 2] = chr(($t145 >> 16) & 255); $__astroCompiler_M[$t144 + 3] = chr(($t145 >> 24) & 255);
$t146 = $l7 + 72; $t147 = $l2; if ($t146 < 0 || $t146 + 4 > $__astroCompiler_N) __oob($t146);
$__astroCompiler_M[$t146] = chr($t147 & 255); $__astroCompiler_M[$t146 + 1] = chr(($t147 >> 8) & 255); $__astroCompiler_M[$t146 + 2] = chr(($t147 >> 16) & 255); $__astroCompiler_M[$t146 + 3] = chr(($t147 >> 24) & 255);
__copy($__astroCompiler_M, $l0, ($l7 + 44) & 0xFFFFFFFF, 36);
break 5;
} while (false);
$t148 = $l7 + 24; if ($t148 < 0 || $t148 + 4 > $__astroCompiler_N) __oob($t148);
$l6 = unpack('V', $__astroCompiler_M, $t148)[1];
$l5 = ((__s32($l6) < __s32(0))) ? ($l6 ^ 2147483648) : 58;
$l6 = ($l5 + 4294967263) & 0xFFFFFFFF;
$t149 = ($l6 <= 23);
if ($t149) { break 2; }
break 3;
} while (false);
$t150 = ((($l5 + 2147483646) & 0xFFFFFFFF) < 5);
if ($t150) { break 4; }
$t151 = $l7 + 80; $t152 = 5; if ($t151 < 0 || $t151 + 4 > $__astroCompiler_N) __oob($t151);
$__astroCompiler_M[$t151] = chr($t152 & 255); $__astroCompiler_M[$t151 + 1] = chr(($t152 >> 8) & 255); $__astroCompiler_M[$t151 + 2] = chr(($t152 >> 16) & 255); $__astroCompiler_M[$t151 + 3] = chr(($t152 >> 24) & 255);
C9025::f9025(($l7 + 44) & 0xFFFFFFFF, ($l7 + 80) & 0xFFFFFFFF);
$t153 = $l7 + 76; $t154 = $l3; if ($t153 < 0 || $t153 + 4 > $__astroCompiler_N) __oob($t153);
$__astroCompiler_M[$t153] = chr($t154 & 255); $__astroCompiler_M[$t153 + 1] = chr(($t154 >> 8) & 255); $__astroCompiler_M[$t153 + 2] = chr(($t154 >> 16) & 255); $__astroCompiler_M[$t153 + 3] = chr(($t154 >> 24) & 255);
$t155 = $l7 + 72; $t156 = $l2; if ($t155 < 0 || $t155 + 4 > $__astroCompiler_N) __oob($t155);
$__astroCompiler_M[$t155] = chr($t156 & 255); $__astroCompiler_M[$t155 + 1] = chr(($t156 >> 8) & 255); $__astroCompiler_M[$t155 + 2] = chr(($t156 >> 16) & 255); $__astroCompiler_M[$t155 + 3] = chr(($t156 >> 24) & 255);
__copy($__astroCompiler_M, $l0, ($l7 + 44) & 0xFFFFFFFF, 36);
break 3;
} while (false);
$t157 = ((1 << ($l6 & 31)) & 0xFFFFFFFF) & 8388611;
if ($t157) { break 3; }
} while (false);
$t158 = ((($l5 + 4294967294) & 0xFFFFFFFF) < 2);
if ($t158) { break 2; }
$t159 = $l7 + 80; $t160 = 4; if ($t159 < 0 || $t159 + 4 > $__astroCompiler_N) __oob($t159);
$__astroCompiler_M[$t159] = chr($t160 & 255); $__astroCompiler_M[$t159 + 1] = chr(($t160 >> 8) & 255); $__astroCompiler_M[$t159 + 2] = chr(($t160 >> 16) & 255); $__astroCompiler_M[$t159 + 3] = chr(($t160 >> 24) & 255);
C9025::f9025(($l7 + 44) & 0xFFFFFFFF, ($l7 + 80) & 0xFFFFFFFF);
$t161 = $l7 + 76; $t162 = $l3; if ($t161 < 0 || $t161 + 4 > $__astroCompiler_N) __oob($t161);
$__astroCompiler_M[$t161] = chr($t162 & 255); $__astroCompiler_M[$t161 + 1] = chr(($t162 >> 8) & 255); $__astroCompiler_M[$t161 + 2] = chr(($t162 >> 16) & 255); $__astroCompiler_M[$t161 + 3] = chr(($t162 >> 24) & 255);
$t163 = $l7 + 72; $t164 = $l2; if ($t163 < 0 || $t163 + 4 > $__astroCompiler_N) __oob($t163);
$__astroCompiler_M[$t163] = chr($t164 & 255); $__astroCompiler_M[$t163 + 1] = chr(($t164 >> 8) & 255); $__astroCompiler_M[$t163 + 2] = chr(($t164 >> 16) & 255); $__astroCompiler_M[$t163 + 3] = chr(($t164 >> 24) & 255);
__copy($__astroCompiler_M, $l0, ($l7 + 44) & 0xFFFFFFFF, 36);
} while (false);
C9244::f9244(($l7 + 24) & 0xFFFFFFFF);
break 3;
} while (false);
$t165 = $l0 + 4; $t166 = 48; if ($t165 < 0 || $t165 + 1 > $__astroCompiler_N) __oob($t165);
$__astroCompiler_M[$t165] = chr($t166 & 255);
$t167 = $l0; $t168 = 4294967294; if ($t167 < 0 || $t167 + 4 > $__astroCompiler_N) __oob($t167);
$__astroCompiler_M[$t167] = chr($t168 & 255); $__astroCompiler_M[$t167 + 1] = chr(($t168 >> 8) & 255); $__astroCompiler_M[$t167 + 2] = chr(($t168 >> 16) & 255); $__astroCompiler_M[$t167 + 3] = chr(($t168 >> 24) & 255);
$t169 = $l7 + 24; if ($t169 < 0 || $t169 + 8 > $__astroCompiler_N) __oob($t169);
$t170 = $l7 + 47; $t171 = unpack('P', $__astroCompiler_M, $t169)[1]; if ($t170 < 0 || $t170 + 8 > $__astroCompiler_N) __oob($t170);
__st64($__astroCompiler_M, $t170, $t171);
$t172 = $l7 + 44; if ($t172 < 0 || $t172 + 8 > $__astroCompiler_N) __oob($t172);
$t173 = $l0 + 5; $t174 = unpack('P', $__astroCompiler_M, $t172)[1]; if ($t173 < 0 || $t173 + 8 > $__astroCompiler_N) __oob($t173);
__st64($__astroCompiler_M, $t173, $t174);
$t175 = $l7 + 32; if ($t175 < 0 || $t175 + 8 > $__astroCompiler_N) __oob($t175);
$t176 = $l7 + 55; $t177 = unpack('P', $__astroCompiler_M, $t175)[1]; if ($t176 < 0 || $t176 + 8 > $__astroCompiler_N) __oob($t176);
__st64($__astroCompiler_M, $t176, $t177);
$t178 = $l7 + 52; if ($t178 < 0 || $t178 + 8 > $__astroCompiler_N) __oob($t178);
$t179 = $l0 + 13; $t180 = unpack('P', $__astroCompiler_M, $t178)[1]; if ($t179 < 0 || $t179 + 8 > $__astroCompiler_N) __oob($t179);
__st64($__astroCompiler_M, $t179, $t180);
$t181 = $l7 + 40; if ($t181 < 0 || $t181 + 4 > $__astroCompiler_N) __oob($t181);
$t182 = $l7 + 63; $t183 = unpack('V', $__astroCompiler_M, $t181)[1]; if ($t182 < 0 || $t182 + 4 > $__astroCompiler_N) __oob($t182);
$__astroCompiler_M[$t182] = chr($t183 & 255); $__astroCompiler_M[$t182 + 1] = chr(($t183 >> 8) & 255); $__astroCompiler_M[$t182 + 2] = chr(($t183 >> 16) & 255); $__astroCompiler_M[$t182 + 3] = chr(($t183 >> 24) & 255);
$t184 = $l7 + 59; if ($t184 < 0 || $t184 + 8 > $__astroCompiler_N) __oob($t184);
$t185 = $l0 + 20; $t186 = unpack('P', $__astroCompiler_M, $t184)[1]; if ($t185 < 0 || $t185 + 8 > $__astroCompiler_N) __oob($t185);
__st64($__astroCompiler_M, $t185, $t186);
break 2;
} while (false);
C305::f305(($l7 + 16) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l7 + 112) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
