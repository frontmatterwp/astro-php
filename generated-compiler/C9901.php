<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9901 {
public static function f9901($l0, $l1, $l2, $l3, $l4) {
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
$l5 = ($__astroCompiler_G0 - 592) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$t0 = $l5 + 60; $t1 = $l3; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l5 + 56; $t3 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$l6 = $l2;
$l7 = $l3;
do {
$t4 = ($l3 !== 4294967295);
if ($t4) { break 1; }
$t5 = $l2 + 8; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l7 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l2 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l6 = unpack('V', $__astroCompiler_M, $t6)[1];
} while (false);
C7513::f7513(($l5 + 48) & 0xFFFFFFFF, ($l5 + 205) & 0xFFFFFFFF, 19, $l6, $l7);
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t7 = $l5 + 48; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l6 = unpack('V', $__astroCompiler_M, $t7)[1];
$l7 = ($l6) ? $l6 : 1198568;
$t8 = $l5 + 52; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l6 = ($l6) ? (unpack('V', $__astroCompiler_M, $t8)[1]) : 1;
$t9 = C716::f716($l7, $l6, 1216954, 5);
$t10 = $t9;
if ($t10) { break 1; }
do {
$t11 = C716::f716($l7, $l6, 1211746, 8);
$t12 = $t11;
if ($t12) { break 1; }
$t13 = C716::f716($l7, $l6, 1216959, 9);
$t14 = $t13;
if ($t14) { break 3; }
do {
$t15 = C716::f716($l7, $l6, 1216968, 19);
$t16 = $t15;
if ($t16) { break 1; }
do {
$t17 = C716::f716($l7, $l6, 1216987, 19);
$t18 = $t17;
if ($t18) { break 1; }
do {
$t19 = C716::f716($l7, $l6, 1217006, 13);
$t20 = $t19;
if ($t20) { break 1; }
do {
do {
$t21 = C716::f716($l7, $l6, 1217019, 8);
$t22 = $t21;
if ($t22) { break 1; }
$t23 = C716::f716($l7, $l6, 1217027, 12);
$t24 = ($t23 === 0);
if ($t24) { break 2; }
} while (false);
do {
$t25 = ($l3 !== 4294967295);
if ($t25) { break 1; }
$t26 = $l2 + 8; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l3 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = $l2 + 4; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l2 = unpack('V', $__astroCompiler_M, $t27)[1];
} while (false);
$l6 = 368;
$t28 = C10875::f10875($l2, $l3, 1217189, 3);
$l3 = $t28;
$t29 = $l5 + 64; $t30 = 368; if ($t29 < 0 || $t29 + 2 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255);
$t31 = $l5 + 66; $t32 = ($l3) ? 8 : 1; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255);
break 13;
} while (false);
$t33 = C716::f716($l7, $l6, 1217039, 9);
$t34 = $t33;
if ($t34) { break 10; }
$t35 = C716::f716($l7, $l6, 1217048, 17);
$t36 = $t35;
if ($t36) { break 10; }
$t37 = C716::f716($l7, $l6, 1217065, 14);
$t38 = $t37;
if ($t38) { break 10; }
$t39 = C716::f716($l7, $l6, 1217079, 12);
$t40 = $t39;
if ($t40) { break 10; }
$t41 = C716::f716($l7, $l6, 1217091, 13);
$t42 = $t41;
if ($t42) { break 10; }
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
do {
do {
do {
do {
do {
do {
do {
do {
$t43 = C716::f716($l7, $l6, 1217104, 4);
$t44 = $t43;
if ($t44) { break 1; }
$t45 = C716::f716($l7, $l6, 1217108, 13);
$t46 = $t45;
if ($t46) { break 18; }
$t47 = C716::f716($l7, $l6, 1211741, 5);
$t48 = $t47;
if ($t48) { break 2; }
$t49 = C716::f716($l7, $l6, 1203850, 9);
$t50 = $t49;
if ($t50) { break 3; }
$t51 = C716::f716($l7, $l6, 1217121, 14);
$t52 = $t51;
if ($t52) { break 4; }
$t53 = C716::f716($l7, $l6, 1204791, 5);
$t54 = $t53;
if ($t54) { break 5; }
$t55 = C716::f716($l7, $l6, 1217135, 15);
$t56 = $t55;
if ($t56) { break 6; }
$t57 = C716::f716($l7, $l6, 1217150, 4);
$t58 = $t57;
if ($t58) { break 7; }
$t59 = C716::f716($l7, $l6, 1217154, 5);
$t60 = $t59;
if ($t60) { break 10; }
$t61 = C716::f716($l7, $l6, 1217159, 8);
$t62 = $t61;
if ($t62) { break 9; }
$t63 = C716::f716($l7, $l6, 1217167, 12);
$t64 = ($t63 === 0);
if ($t64) { break 26; }
C11099::f11099(($l5 + 392) & 0xFFFFFFFF, $l4);
$t65 = $l5 + 400; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$l3 = unpack('V', $__astroCompiler_M, $t65)[1];
$t66 = $l5 + 396; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$l2 = unpack('V', $__astroCompiler_M, $t66)[1];
$t67 = $l5 + 392; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$l6 = unpack('V', $__astroCompiler_M, $t67)[1];
$t68 = ($l6 === 4294967294);
if ($t68) { break 8; }
$t69 = $l5 + 420; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
$t70 = $l0 + 32; $t71 = unpack('P', $__astroCompiler_M, $t69)[1]; if ($t70 < 0 || $t70 + 8 > $__astroCompiler_N) __oob($t70);
__st64($__astroCompiler_M, $t70, $t71);
$t72 = $l5 + 412; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
$t73 = $l0 + 24; $t74 = unpack('P', $__astroCompiler_M, $t72)[1]; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
__st64($__astroCompiler_M, $t73, $t74);
$t75 = $l5 + 404; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
$t76 = $l0 + 16; $t77 = unpack('P', $__astroCompiler_M, $t75)[1]; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
__st64($__astroCompiler_M, $t76, $t77);
$t78 = $l0 + 12; $t79 = $l3; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255); $__astroCompiler_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroCompiler_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroCompiler_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l0 + 8; $t81 = $l2; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$__astroCompiler_M[$t80] = chr($t81 & 255); $__astroCompiler_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroCompiler_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroCompiler_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l0 + 4; $t83 = $l6; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255); $__astroCompiler_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroCompiler_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroCompiler_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l0; $t85 = 65534; if ($t84 < 0 || $t84 + 2 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255); $__astroCompiler_M[$t84 + 1] = chr(($t85 >> 8) & 255);
break 31;
} while (false);
$t86 = $l4 + 5; if ($t86 < 0 || $t86 + 1 > $__astroCompiler_N) __oob($t86);
$l8 = ord($__astroCompiler_M[$t86]);
$t87 = $l4; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$l3 = unpack('V', $__astroCompiler_M, $t87)[1];
$t88 = $l3 + 28; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$l9 = unpack('V', $__astroCompiler_M, $t88)[1];
$t89 = $l3 + 24; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$l10 = unpack('V', $__astroCompiler_M, $t89)[1];
$t90 = $l3 + 20; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$l11 = unpack('V', $__astroCompiler_M, $t90)[1];
C9793::f9793(($l5 + 24) & 0xFFFFFFFF, 1, 4, 20);
$t91 = $l5 + 248; $t92 = 0; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255); $__astroCompiler_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroCompiler_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroCompiler_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l5 + 24; if ($t93 < 0 || $t93 + 8 > $__astroCompiler_N) __oob($t93);
$t94 = $l5 + 240; $t95 = unpack('P', $__astroCompiler_M, $t93)[1]; if ($t94 < 0 || $t94 + 8 > $__astroCompiler_N) __oob($t94);
__st64($__astroCompiler_M, $t94, $t95);
$l3 = ((($l5 + 392) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C9028::f9028($l4);
C10000::f10000(($l5 + 392) & 0xFFFFFFFF, $l4, 16, 0, $l5);
$t96 = $l5 + 392; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$l7 = unpack('V', $__astroCompiler_M, $t96)[1];
$t97 = ($l7 !== 4294967294);
if ($t97) { break 3; }
do {
$t98 = $l5 + 248; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$l2 = unpack('V', $__astroCompiler_M, $t98)[1];
$t99 = $l5 + 240; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$t100 = ($l2 !== (unpack('V', $__astroCompiler_M, $t99)[1]));
if ($t100) { break 1; }
C9851::f9851(($l5 + 240) & 0xFFFFFFFF);
} while (false);
$t101 = $l5 + 244; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$l6 = ((unpack('V', $__astroCompiler_M, $t101)[1]) + (__mul32($l2, 20))) & 0xFFFFFFFF;
$t102 = $l3; if ($t102 < 0 || $t102 + 8 > $__astroCompiler_N) __oob($t102);
$t103 = $l6; $t104 = unpack('P', $__astroCompiler_M, $t102)[1]; if ($t103 < 0 || $t103 + 8 > $__astroCompiler_N) __oob($t103);
__st64($__astroCompiler_M, $t103, $t104);
$t105 = $l3 + 8; if ($t105 < 0 || $t105 + 8 > $__astroCompiler_N) __oob($t105);
$t106 = $l6 + 8; $t107 = unpack('P', $__astroCompiler_M, $t105)[1]; if ($t106 < 0 || $t106 + 8 > $__astroCompiler_N) __oob($t106);
__st64($__astroCompiler_M, $t106, $t107);
$t108 = $l3 + 16; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$t109 = $l6 + 16; $t110 = unpack('V', $__astroCompiler_M, $t108)[1]; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$__astroCompiler_M[$t109] = chr($t110 & 255); $__astroCompiler_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroCompiler_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroCompiler_M[$t109 + 3] = chr(($t110 >> 24) & 255);
$t111 = $l5 + 248; $t112 = ($l2 + 1) & 0xFFFFFFFF; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$__astroCompiler_M[$t111] = chr($t112 & 255); $__astroCompiler_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroCompiler_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroCompiler_M[$t111 + 3] = chr(($t112 >> 24) & 255);
C11460::f11460(($l5 + 64) & 0xFFFFFFFF, $l4);
$t113 = $l5 + 64; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$t114 = ((unpack('V', $__astroCompiler_M, $t113)[1]) !== 4294967295);
if ($t114) { break 2; }
do {
$t115 = $l5 + 68; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$t116 = (unpack('V', $__astroCompiler_M, $t115)[1]); if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$t117 = ((unpack('V', $__astroCompiler_M, $t116)[1]) !== 16);
if ($t117) { break 1; }
C7422::f7422(($l5 + 64) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
C11753::f11753(1204335, 40, 1204376);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t118 = $l5 + 248; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$t119 = $l5 + 336; $t120 = unpack('V', $__astroCompiler_M, $t118)[1]; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$__astroCompiler_M[$t119] = chr($t120 & 255); $__astroCompiler_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroCompiler_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroCompiler_M[$t119 + 3] = chr(($t120 >> 24) & 255);
$t121 = $l5 + 240; if ($t121 < 0 || $t121 + 8 > $__astroCompiler_N) __oob($t121);
$t122 = $l5 + 328; $t123 = unpack('P', $__astroCompiler_M, $t121)[1]; if ($t122 < 0 || $t122 + 8 > $__astroCompiler_N) __oob($t122);
__st64($__astroCompiler_M, $t122, $t123);
C7422::f7422(($l5 + 64) & 0xFFFFFFFF);
break 2;
} while (false);
$t124 = $l5 + 408; if ($t124 < 0 || $t124 + 8 > $__astroCompiler_N) __oob($t124);
$t125 = $l5 + 64; $t126 = unpack('P', $__astroCompiler_M, $t124)[1]; if ($t125 < 0 || $t125 + 8 > $__astroCompiler_N) __oob($t125);
__st64($__astroCompiler_M, $t125, $t126);
$t127 = $l5 + 416; if ($t127 < 0 || $t127 + 8 > $__astroCompiler_N) __oob($t127);
$t128 = $l5 + 72; $t129 = unpack('P', $__astroCompiler_M, $t127)[1]; if ($t128 < 0 || $t128 + 8 > $__astroCompiler_N) __oob($t128);
__st64($__astroCompiler_M, $t128, $t129);
$t130 = $l5 + 424; if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
$t131 = $l5 + 80; $t132 = unpack('V', $__astroCompiler_M, $t130)[1]; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$__astroCompiler_M[$t131] = chr($t132 & 255); $__astroCompiler_M[$t131 + 1] = chr(($t132 >> 8) & 255); $__astroCompiler_M[$t131 + 2] = chr(($t132 >> 16) & 255); $__astroCompiler_M[$t131 + 3] = chr(($t132 >> 24) & 255);
$t133 = $l3 + 8; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$t134 = $l5 + 336; $t135 = unpack('V', $__astroCompiler_M, $t133)[1]; if ($t134 < 0 || $t134 + 4 > $__astroCompiler_N) __oob($t134);
$__astroCompiler_M[$t134] = chr($t135 & 255); $__astroCompiler_M[$t134 + 1] = chr(($t135 >> 8) & 255); $__astroCompiler_M[$t134 + 2] = chr(($t135 >> 16) & 255); $__astroCompiler_M[$t134 + 3] = chr(($t135 >> 24) & 255);
$t136 = $l3; if ($t136 < 0 || $t136 + 8 > $__astroCompiler_N) __oob($t136);
$t137 = $l5 + 328; $t138 = unpack('P', $__astroCompiler_M, $t136)[1]; if ($t137 < 0 || $t137 + 8 > $__astroCompiler_N) __oob($t137);
__st64($__astroCompiler_M, $t137, $t138);
C9499::f9499(($l5 + 240) & 0xFFFFFFFF);
$t139 = $l4 + 5; $t140 = $l8; if ($t139 < 0 || $t139 + 1 > $__astroCompiler_N) __oob($t139);
$__astroCompiler_M[$t139] = chr($t140 & 255);
$t141 = $l4; if ($t141 < 0 || $t141 + 4 > $__astroCompiler_N) __oob($t141);
$l3 = unpack('V', $__astroCompiler_M, $t141)[1];
$t142 = $l3 + 28; $t143 = $l9; if ($t142 < 0 || $t142 + 4 > $__astroCompiler_N) __oob($t142);
$__astroCompiler_M[$t142] = chr($t143 & 255); $__astroCompiler_M[$t142 + 1] = chr(($t143 >> 8) & 255); $__astroCompiler_M[$t142 + 2] = chr(($t143 >> 16) & 255); $__astroCompiler_M[$t142 + 3] = chr(($t143 >> 24) & 255);
$t144 = $l3 + 24; $t145 = $l10; if ($t144 < 0 || $t144 + 4 > $__astroCompiler_N) __oob($t144);
$__astroCompiler_M[$t144] = chr($t145 & 255); $__astroCompiler_M[$t144 + 1] = chr(($t145 >> 8) & 255); $__astroCompiler_M[$t144 + 2] = chr(($t145 >> 16) & 255); $__astroCompiler_M[$t144 + 3] = chr(($t145 >> 24) & 255);
$t146 = $l3 + 20; $t147 = $l11; if ($t146 < 0 || $t146 + 4 > $__astroCompiler_N) __oob($t146);
$__astroCompiler_M[$t146] = chr($t147 & 255); $__astroCompiler_M[$t146 + 1] = chr(($t147 >> 8) & 255); $__astroCompiler_M[$t146 + 2] = chr(($t147 >> 16) & 255); $__astroCompiler_M[$t146 + 3] = chr(($t147 >> 24) & 255);
} while (false);
$t148 = $l5 + 328; if ($t148 < 0 || $t148 + 8 > $__astroCompiler_N) __oob($t148);
$t149 = $l5 + 396; $t150 = unpack('P', $__astroCompiler_M, $t148)[1]; if ($t149 < 0 || $t149 + 8 > $__astroCompiler_N) __oob($t149);
__st64($__astroCompiler_M, $t149, $t150);
$t151 = $l5 + 336; if ($t151 < 0 || $t151 + 4 > $__astroCompiler_N) __oob($t151);
$t152 = $l5 + 404; $t153 = unpack('V', $__astroCompiler_M, $t151)[1]; if ($t152 < 0 || $t152 + 4 > $__astroCompiler_N) __oob($t152);
$__astroCompiler_M[$t152] = chr($t153 & 255); $__astroCompiler_M[$t152 + 1] = chr(($t153 >> 8) & 255); $__astroCompiler_M[$t152 + 2] = chr(($t153 >> 16) & 255); $__astroCompiler_M[$t152 + 3] = chr(($t153 >> 24) & 255);
$t154 = $l5 + 64; if ($t154 < 0 || $t154 + 8 > $__astroCompiler_N) __oob($t154);
$t155 = $l5 + 408; $t156 = unpack('P', $__astroCompiler_M, $t154)[1]; if ($t155 < 0 || $t155 + 8 > $__astroCompiler_N) __oob($t155);
__st64($__astroCompiler_M, $t155, $t156);
$t157 = $l5 + 72; if ($t157 < 0 || $t157 + 8 > $__astroCompiler_N) __oob($t157);
$t158 = $l5 + 416; $t159 = unpack('P', $__astroCompiler_M, $t157)[1]; if ($t158 < 0 || $t158 + 8 > $__astroCompiler_N) __oob($t158);
__st64($__astroCompiler_M, $t158, $t159);
$t160 = $l5 + 80; if ($t160 < 0 || $t160 + 4 > $__astroCompiler_N) __oob($t160);
$t161 = $l5 + 424; $t162 = unpack('V', $__astroCompiler_M, $t160)[1]; if ($t161 < 0 || $t161 + 4 > $__astroCompiler_N) __oob($t161);
$__astroCompiler_M[$t161] = chr($t162 & 255); $__astroCompiler_M[$t161 + 1] = chr(($t162 >> 8) & 255); $__astroCompiler_M[$t161 + 2] = chr(($t162 >> 16) & 255); $__astroCompiler_M[$t161 + 3] = chr(($t162 >> 24) & 255);
$t163 = $l5 + 392; $t164 = $l7; if ($t163 < 0 || $t163 + 4 > $__astroCompiler_N) __oob($t163);
$__astroCompiler_M[$t163] = chr($t164 & 255); $__astroCompiler_M[$t163 + 1] = chr(($t164 >> 8) & 255); $__astroCompiler_M[$t163 + 2] = chr(($t164 >> 16) & 255); $__astroCompiler_M[$t163 + 3] = chr(($t164 >> 24) & 255);
do {
do {
$t165 = ($l7 !== 4294967294);
if ($t165) { break 1; }
$t166 = $l5 + 404; if ($t166 < 0 || $t166 + 4 > $__astroCompiler_N) __oob($t166);
$l3 = unpack('V', $__astroCompiler_M, $t166)[1];
$t167 = $l5 + 400; if ($t167 < 0 || $t167 + 4 > $__astroCompiler_N) __oob($t167);
$l2 = unpack('V', $__astroCompiler_M, $t167)[1];
$t168 = $l5 + 396; if ($t168 < 0 || $t168 + 4 > $__astroCompiler_N) __oob($t168);
$l6 = unpack('V', $__astroCompiler_M, $t168)[1];
break 2;
} while (false);
C7408::f7408(($l5 + 392) & 0xFFFFFFFF);
$l2 = 4;
$l3 = 0;
$l6 = 0;
} while (false);
$t169 = $l5 + 76; $t170 = $l3; if ($t169 < 0 || $t169 + 4 > $__astroCompiler_N) __oob($t169);
$__astroCompiler_M[$t169] = chr($t170 & 255); $__astroCompiler_M[$t169 + 1] = chr(($t170 >> 8) & 255); $__astroCompiler_M[$t169 + 2] = chr(($t170 >> 16) & 255); $__astroCompiler_M[$t169 + 3] = chr(($t170 >> 24) & 255);
$t171 = $l5 + 72; $t172 = $l2; if ($t171 < 0 || $t171 + 4 > $__astroCompiler_N) __oob($t171);
$__astroCompiler_M[$t171] = chr($t172 & 255); $__astroCompiler_M[$t171 + 1] = chr(($t172 >> 8) & 255); $__astroCompiler_M[$t171 + 2] = chr(($t172 >> 16) & 255); $__astroCompiler_M[$t171 + 3] = chr(($t172 >> 24) & 255);
$t173 = $l5 + 68; $t174 = $l6; if ($t173 < 0 || $t173 + 4 > $__astroCompiler_N) __oob($t173);
$__astroCompiler_M[$t173] = chr($t174 & 255); $__astroCompiler_M[$t173 + 1] = chr(($t174 >> 8) & 255); $__astroCompiler_M[$t173 + 2] = chr(($t174 >> 16) & 255); $__astroCompiler_M[$t173 + 3] = chr(($t174 >> 24) & 255);
$l6 = 370;
break 28;
} while (false);
C10968::f10968(($l5 + 392) & 0xFFFFFFFF, $l4);
$t175 = $l5 + 392; if ($t175 < 0 || $t175 + 4 > $__astroCompiler_N) __oob($t175);
$t176 = ((unpack('V', $__astroCompiler_M, $t175)[1]) + 2) & 0xFFFFFFFF;
if ($t176 === 0) { break 13; } elseif ($t176 === 1) { break 14; } else { break 23; }
} while (false);
C9077::f9077(($l5 + 392) & 0xFFFFFFFF, $l4);
do {
do {
$t177 = $l5 + 392; if ($t177 < 0 || $t177 + 4 > $__astroCompiler_N) __oob($t177);
$t178 = ((unpack('V', $__astroCompiler_M, $t177)[1]) !== 4294967294);
if ($t178) { break 1; }
$t179 = $l5 + 400; if ($t179 < 0 || $t179 + 4 > $__astroCompiler_N) __oob($t179);
$l7 = unpack('V', $__astroCompiler_M, $t179)[1];
$t180 = $l5 + 396; if ($t180 < 0 || $t180 + 4 > $__astroCompiler_N) __oob($t180);
$l3 = unpack('V', $__astroCompiler_M, $t180)[1];
break 2;
} while (false);
C9466::f9466(($l5 + 392) & 0xFFFFFFFF);
$l3 = 0;
} while (false);
$t181 = $l5 + 228; $t182 = $l7; if ($t181 < 0 || $t181 + 4 > $__astroCompiler_N) __oob($t181);
$__astroCompiler_M[$t181] = chr($t182 & 255); $__astroCompiler_M[$t181 + 1] = chr(($t182 >> 8) & 255); $__astroCompiler_M[$t181 + 2] = chr(($t182 >> 16) & 255); $__astroCompiler_M[$t181 + 3] = chr(($t182 >> 24) & 255);
$t183 = $l5 + 224; $t184 = $l3; if ($t183 < 0 || $t183 + 4 > $__astroCompiler_N) __oob($t183);
$__astroCompiler_M[$t183] = chr($t184 & 255); $__astroCompiler_M[$t183 + 1] = chr(($t184 >> 8) & 255); $__astroCompiler_M[$t183 + 2] = chr(($t184 >> 16) & 255); $__astroCompiler_M[$t183 + 3] = chr(($t184 >> 24) & 255);
$t185 = $l4 + 5; if ($t185 < 0 || $t185 + 1 > $__astroCompiler_N) __oob($t185);
$l8 = ord($__astroCompiler_M[$t185]);
$t186 = $l4; if ($t186 < 0 || $t186 + 4 > $__astroCompiler_N) __oob($t186);
$l2 = unpack('V', $__astroCompiler_M, $t186)[1];
$t187 = $l2 + 28; if ($t187 < 0 || $t187 + 4 > $__astroCompiler_N) __oob($t187);
$l9 = unpack('V', $__astroCompiler_M, $t187)[1];
$t188 = $l2 + 24; if ($t188 < 0 || $t188 + 4 > $__astroCompiler_N) __oob($t188);
$l10 = unpack('V', $__astroCompiler_M, $t188)[1];
$t189 = $l2 + 20; if ($t189 < 0 || $t189 + 4 > $__astroCompiler_N) __oob($t189);
$l2 = unpack('V', $__astroCompiler_M, $t189)[1];
$t190 = $l1 + 24; if ($t190 < 0 || $t190 + 4 > $__astroCompiler_N) __oob($t190);
C11148::f11148(($l5 + 392) & 0xFFFFFFFF, $l4, unpack('V', $__astroCompiler_M, $t190)[1]);
$t191 = $l5 + 392; if ($t191 < 0 || $t191 + 2 > $__astroCompiler_N) __oob($t191);
$l6 = (ord($__astroCompiler_M[$t191]) | (ord($__astroCompiler_M[$t191 + 1]) << 8));
$t192 = ($l6 !== 65535);
if ($t192) { break 10; }
$t193 = $l4 + 5; $t194 = $l8; if ($t193 < 0 || $t193 + 1 > $__astroCompiler_N) __oob($t193);
$__astroCompiler_M[$t193] = chr($t194 & 255);
$t195 = $l4; if ($t195 < 0 || $t195 + 4 > $__astroCompiler_N) __oob($t195);
$l8 = unpack('V', $__astroCompiler_M, $t195)[1];
$t196 = $l8 + 28; $t197 = $l9; if ($t196 < 0 || $t196 + 4 > $__astroCompiler_N) __oob($t196);
$__astroCompiler_M[$t196] = chr($t197 & 255); $__astroCompiler_M[$t196 + 1] = chr(($t197 >> 8) & 255); $__astroCompiler_M[$t196 + 2] = chr(($t197 >> 16) & 255); $__astroCompiler_M[$t196 + 3] = chr(($t197 >> 24) & 255);
$t198 = $l8 + 24; $t199 = $l10; if ($t198 < 0 || $t198 + 4 > $__astroCompiler_N) __oob($t198);
$__astroCompiler_M[$t198] = chr($t199 & 255); $__astroCompiler_M[$t198 + 1] = chr(($t199 >> 8) & 255); $__astroCompiler_M[$t198 + 2] = chr(($t199 >> 16) & 255); $__astroCompiler_M[$t198 + 3] = chr(($t199 >> 24) & 255);
$t200 = $l8 + 20; $t201 = $l2; if ($t200 < 0 || $t200 + 4 > $__astroCompiler_N) __oob($t200);
$__astroCompiler_M[$t200] = chr($t201 & 255); $__astroCompiler_M[$t200 + 1] = chr(($t201 >> 8) & 255); $__astroCompiler_M[$t200 + 2] = chr(($t201 >> 16) & 255); $__astroCompiler_M[$t200 + 3] = chr(($t201 >> 24) & 255);
__copy($__astroCompiler_M, ($l5 + 328) & 0xFFFFFFFF, (($l5 + 392) & 0xFFFFFFFF) | 2, 38);
$l2 = ((($l5 + 328) & 0xFFFFFFFF) + 2) & 0xFFFFFFFF;
__copy($__astroCompiler_M, ($l5 + 392) & 0xFFFFFFFF, $l2, 36);
do {
$t202 = ($l3 === 0);
if ($t202) { break 1; }
$t203 = C7580::f7580($l4);
$t204 = $t203;
if ($t204) { break 12; }
} while (false);
__copy($__astroCompiler_M, ($l0 + 4) & 0xFFFFFFFF, $l2, 36);
$t205 = $l0; $t206 = 65534; if ($t205 < 0 || $t205 + 2 > $__astroCompiler_N) __oob($t205);
$__astroCompiler_M[$t205] = chr($t206 & 255); $__astroCompiler_M[$t205 + 1] = chr(($t206 >> 8) & 255);
C8980::f8980(($l5 + 224) & 0xFFFFFFFF);
break 28;
} while (false);
$l6 = 380;
break 25;
} while (false);
$t207 = $l5 + 332; $t208 = 1; if ($t207 < 0 || $t207 + 1 > $__astroCompiler_N) __oob($t207);
$__astroCompiler_M[$t207] = chr($t208 & 255);
$t209 = $l1 + 24; if ($t209 < 0 || $t209 + 4 > $__astroCompiler_N) __oob($t209);
$t210 = $l5 + 328; $t211 = unpack('V', $__astroCompiler_M, $t209)[1]; if ($t210 < 0 || $t210 + 4 > $__astroCompiler_N) __oob($t210);
$__astroCompiler_M[$t210] = chr($t211 & 255); $__astroCompiler_M[$t210 + 1] = chr(($t211 >> 8) & 255); $__astroCompiler_M[$t210 + 2] = chr(($t211 >> 16) & 255); $__astroCompiler_M[$t210 + 3] = chr(($t211 >> 24) & 255);
$t212 = $l4 + 5; if ($t212 < 0 || $t212 + 1 > $__astroCompiler_N) __oob($t212);
$l2 = ord($__astroCompiler_M[$t212]);
$t213 = $l4; if ($t213 < 0 || $t213 + 4 > $__astroCompiler_N) __oob($t213);
$l3 = unpack('V', $__astroCompiler_M, $t213)[1];
$t214 = $l3 + 28; if ($t214 < 0 || $t214 + 4 > $__astroCompiler_N) __oob($t214);
$l6 = unpack('V', $__astroCompiler_M, $t214)[1];
$t215 = $l3 + 24; if ($t215 < 0 || $t215 + 4 > $__astroCompiler_N) __oob($t215);
$l7 = unpack('V', $__astroCompiler_M, $t215)[1];
$t216 = $l3 + 20; if ($t216 < 0 || $t216 + 4 > $__astroCompiler_N) __oob($t216);
$l8 = unpack('V', $__astroCompiler_M, $t216)[1];
C7546::f7546(($l5 + 528) & 0xFFFFFFFF, $l4);
do {
$t217 = $l5 + 528; if ($t217 < 0 || $t217 + 4 > $__astroCompiler_N) __oob($t217);
$t218 = ((unpack('V', $__astroCompiler_M, $t217)[1]) === 4294967295);
if ($t218) { break 1; }
$t219 = $l4 + 5; $t220 = $l2; if ($t219 < 0 || $t219 + 1 > $__astroCompiler_N) __oob($t219);
$__astroCompiler_M[$t219] = chr($t220 & 255);
$t221 = $l4; if ($t221 < 0 || $t221 + 4 > $__astroCompiler_N) __oob($t221);
$l3 = unpack('V', $__astroCompiler_M, $t221)[1];
$t222 = $l3 + 28; $t223 = $l6; if ($t222 < 0 || $t222 + 4 > $__astroCompiler_N) __oob($t222);
$__astroCompiler_M[$t222] = chr($t223 & 255); $__astroCompiler_M[$t222 + 1] = chr(($t223 >> 8) & 255); $__astroCompiler_M[$t222 + 2] = chr(($t223 >> 16) & 255); $__astroCompiler_M[$t222 + 3] = chr(($t223 >> 24) & 255);
$t224 = $l3 + 24; $t225 = $l7; if ($t224 < 0 || $t224 + 4 > $__astroCompiler_N) __oob($t224);
$__astroCompiler_M[$t224] = chr($t225 & 255); $__astroCompiler_M[$t224 + 1] = chr(($t225 >> 8) & 255); $__astroCompiler_M[$t224 + 2] = chr(($t225 >> 16) & 255); $__astroCompiler_M[$t224 + 3] = chr(($t225 >> 24) & 255);
$t226 = $l3 + 20; $t227 = $l8; if ($t226 < 0 || $t226 + 4 > $__astroCompiler_N) __oob($t226);
$__astroCompiler_M[$t226] = chr($t227 & 255); $__astroCompiler_M[$t226 + 1] = chr(($t227 >> 8) & 255); $__astroCompiler_M[$t226 + 2] = chr(($t227 >> 16) & 255); $__astroCompiler_M[$t226 + 3] = chr(($t227 >> 24) & 255);
} while (false);
$t228 = $l5 + 528; if ($t228 < 0 || $t228 + 4 > $__astroCompiler_N) __oob($t228);
$l3 = unpack('V', $__astroCompiler_M, $t228)[1];
C7422::f7422(($l5 + 528) & 0xFFFFFFFF);
$t229 = ($l3 === 4294967295);
if ($t229) { break 7; }
$t230 = $l5 + 240; $t231 = 0; if ($t230 < 0 || $t230 + 4 > $__astroCompiler_N) __oob($t230);
$__astroCompiler_M[$t230] = chr($t231 & 255); $__astroCompiler_M[$t230 + 1] = chr(($t231 >> 8) & 255); $__astroCompiler_M[$t230 + 2] = chr(($t231 >> 16) & 255); $__astroCompiler_M[$t230 + 3] = chr(($t231 >> 24) & 255);
break 22;
} while (false);
$l6 = 382;
break 23;
} while (false);
$t232 = $l1 + 36; if ($t232 < 0 || $t232 + 1 > $__astroCompiler_N) __oob($t232);
$t233 = ord($__astroCompiler_M[$t232]);
if ($t233) { break 4; }
break 19;
} while (false);
$t234 = $l0 + 8; $t235 = $l3; if ($t234 < 0 || $t234 + 4 > $__astroCompiler_N) __oob($t234);
$__astroCompiler_M[$t234] = chr($t235 & 255); $__astroCompiler_M[$t234 + 1] = chr(($t235 >> 8) & 255); $__astroCompiler_M[$t234 + 2] = chr(($t235 >> 16) & 255); $__astroCompiler_M[$t234 + 3] = chr(($t235 >> 24) & 255);
$t236 = $l0 + 4; $t237 = $l2; if ($t236 < 0 || $t236 + 4 > $__astroCompiler_N) __oob($t236);
$__astroCompiler_M[$t236] = chr($t237 & 255); $__astroCompiler_M[$t236 + 1] = chr(($t237 >> 8) & 255); $__astroCompiler_M[$t236 + 2] = chr(($t237 >> 16) & 255); $__astroCompiler_M[$t236 + 3] = chr(($t237 >> 24) & 255);
$t238 = $l0; $t239 = 378; if ($t238 < 0 || $t238 + 2 > $__astroCompiler_N) __oob($t238);
$__astroCompiler_M[$t238] = chr($t239 & 255); $__astroCompiler_M[$t238 + 1] = chr(($t239 >> 8) & 255);
break 23;
} while (false);
C11099::f11099(($l5 + 392) & 0xFFFFFFFF, $l4);
$t240 = $l5 + 400; if ($t240 < 0 || $t240 + 4 > $__astroCompiler_N) __oob($t240);
$l3 = unpack('V', $__astroCompiler_M, $t240)[1];
$t241 = $l5 + 396; if ($t241 < 0 || $t241 + 4 > $__astroCompiler_N) __oob($t241);
$l2 = unpack('V', $__astroCompiler_M, $t241)[1];
do {
$t242 = $l5 + 392; if ($t242 < 0 || $t242 + 4 > $__astroCompiler_N) __oob($t242);
$l6 = unpack('V', $__astroCompiler_M, $t242)[1];
$t243 = ($l6 === 4294967294);
if ($t243) { break 1; }
$t244 = $l5 + 420; if ($t244 < 0 || $t244 + 8 > $__astroCompiler_N) __oob($t244);
$t245 = $l0 + 32; $t246 = unpack('P', $__astroCompiler_M, $t244)[1]; if ($t245 < 0 || $t245 + 8 > $__astroCompiler_N) __oob($t245);
__st64($__astroCompiler_M, $t245, $t246);
$t247 = $l5 + 412; if ($t247 < 0 || $t247 + 8 > $__astroCompiler_N) __oob($t247);
$t248 = $l0 + 24; $t249 = unpack('P', $__astroCompiler_M, $t247)[1]; if ($t248 < 0 || $t248 + 8 > $__astroCompiler_N) __oob($t248);
__st64($__astroCompiler_M, $t248, $t249);
$t250 = $l5 + 404; if ($t250 < 0 || $t250 + 8 > $__astroCompiler_N) __oob($t250);
$t251 = $l0 + 16; $t252 = unpack('P', $__astroCompiler_M, $t250)[1]; if ($t251 < 0 || $t251 + 8 > $__astroCompiler_N) __oob($t251);
__st64($__astroCompiler_M, $t251, $t252);
$t253 = $l0 + 12; $t254 = $l3; if ($t253 < 0 || $t253 + 4 > $__astroCompiler_N) __oob($t253);
$__astroCompiler_M[$t253] = chr($t254 & 255); $__astroCompiler_M[$t253 + 1] = chr(($t254 >> 8) & 255); $__astroCompiler_M[$t253 + 2] = chr(($t254 >> 16) & 255); $__astroCompiler_M[$t253 + 3] = chr(($t254 >> 24) & 255);
$t255 = $l0 + 8; $t256 = $l2; if ($t255 < 0 || $t255 + 4 > $__astroCompiler_N) __oob($t255);
$__astroCompiler_M[$t255] = chr($t256 & 255); $__astroCompiler_M[$t255 + 1] = chr(($t256 >> 8) & 255); $__astroCompiler_M[$t255 + 2] = chr(($t256 >> 16) & 255); $__astroCompiler_M[$t255 + 3] = chr(($t256 >> 24) & 255);
$t257 = $l0 + 4; $t258 = $l6; if ($t257 < 0 || $t257 + 4 > $__astroCompiler_N) __oob($t257);
$__astroCompiler_M[$t257] = chr($t258 & 255); $__astroCompiler_M[$t257 + 1] = chr(($t258 >> 8) & 255); $__astroCompiler_M[$t257 + 2] = chr(($t258 >> 16) & 255); $__astroCompiler_M[$t257 + 3] = chr(($t258 >> 24) & 255);
$t259 = $l0; $t260 = 65534; if ($t259 < 0 || $t259 + 2 > $__astroCompiler_N) __oob($t259);
$__astroCompiler_M[$t259] = chr($t260 & 255); $__astroCompiler_M[$t259 + 1] = chr(($t260 >> 8) & 255);
break 23;
} while (false);
$t261 = $l0 + 8; $t262 = $l3; if ($t261 < 0 || $t261 + 4 > $__astroCompiler_N) __oob($t261);
$__astroCompiler_M[$t261] = chr($t262 & 255); $__astroCompiler_M[$t261 + 1] = chr(($t262 >> 8) & 255); $__astroCompiler_M[$t261 + 2] = chr(($t262 >> 16) & 255); $__astroCompiler_M[$t261 + 3] = chr(($t262 >> 24) & 255);
$t263 = $l0 + 4; $t264 = $l2; if ($t263 < 0 || $t263 + 4 > $__astroCompiler_N) __oob($t263);
$__astroCompiler_M[$t263] = chr($t264 & 255); $__astroCompiler_M[$t263 + 1] = chr(($t264 >> 8) & 255); $__astroCompiler_M[$t263 + 2] = chr(($t264 >> 16) & 255); $__astroCompiler_M[$t263 + 3] = chr(($t264 >> 24) & 255);
$t265 = $l0; $t266 = 377; if ($t265 < 0 || $t265 + 2 > $__astroCompiler_N) __oob($t265);
$__astroCompiler_M[$t265] = chr($t266 & 255); $__astroCompiler_M[$t265 + 1] = chr(($t266 >> 8) & 255);
break 22;
} while (false);
$t267 = $l1 + 24; if ($t267 < 0 || $t267 + 4 > $__astroCompiler_N) __oob($t267);
$t268 = (unpack('V', $__astroCompiler_M, $t267)[1]) + 45; if ($t268 < 0 || $t268 + 1 > $__astroCompiler_N) __oob($t268);
$t269 = ((ord($__astroCompiler_M[$t268])) === 2);
if ($t269) { break 16; }
C7511::f7511(($l5 + 40) & 0xFFFFFFFF, $l4);
$t270 = $l5 + 40; if ($t270 < 0 || $t270 + 8 > $__astroCompiler_N) __oob($t270);
$t271 = $l0 + 32; $t272 = unpack('P', $__astroCompiler_M, $t270)[1]; if ($t271 < 0 || $t271 + 8 > $__astroCompiler_N) __oob($t271);
__st64($__astroCompiler_M, $t271, $t272);
$t273 = $l0 + 4; $t274 = 31; if ($t273 < 0 || $t273 + 4 > $__astroCompiler_N) __oob($t273);
$__astroCompiler_M[$t273] = chr($t274 & 255); $__astroCompiler_M[$t273 + 1] = chr(($t274 >> 8) & 255); $__astroCompiler_M[$t273 + 2] = chr(($t274 >> 16) & 255); $__astroCompiler_M[$t273 + 3] = chr(($t274 >> 24) & 255);
$t275 = $l0; $t276 = 65534; if ($t275 < 0 || $t275 + 2 > $__astroCompiler_N) __oob($t275);
$__astroCompiler_M[$t275] = chr($t276 & 255); $__astroCompiler_M[$t275 + 1] = chr(($t276 >> 8) & 255);
break 21;
} while (false);
$t277 = $l1 + 24; if ($t277 < 0 || $t277 + 4 > $__astroCompiler_N) __oob($t277);
$l3 = unpack('V', $__astroCompiler_M, $t277)[1];
C7511::f7511(($l5 + 32) & 0xFFFFFFFF, $l4);
$t278 = $l5 + 392; $t279 = 30; if ($t278 < 0 || $t278 + 4 > $__astroCompiler_N) __oob($t278);
$__astroCompiler_M[$t278] = chr($t279 & 255); $__astroCompiler_M[$t278 + 1] = chr(($t279 >> 8) & 255); $__astroCompiler_M[$t278 + 2] = chr(($t279 >> 16) & 255); $__astroCompiler_M[$t278 + 3] = chr(($t279 >> 24) & 255);
$t280 = $l5 + 32; if ($t280 < 0 || $t280 + 8 > $__astroCompiler_N) __oob($t280);
$t281 = $l5 + 420; $t282 = unpack('P', $__astroCompiler_M, $t280)[1]; if ($t281 < 0 || $t281 + 8 > $__astroCompiler_N) __oob($t281);
__st64($__astroCompiler_M, $t281, $t282);
C8970::f8970($l3, ($l5 + 392) & 0xFFFFFFFF);
$t283 = $l5 + 328; $t284 = $l3; if ($t283 < 0 || $t283 + 4 > $__astroCompiler_N) __oob($t283);
$__astroCompiler_M[$t283] = chr($t284 & 255); $__astroCompiler_M[$t283 + 1] = chr(($t284 >> 8) & 255); $__astroCompiler_M[$t283 + 2] = chr(($t284 >> 16) & 255); $__astroCompiler_M[$t283 + 3] = chr(($t284 >> 24) & 255);
$t285 = $l5 + 332; $t286 = 1; if ($t285 < 0 || $t285 + 1 > $__astroCompiler_N) __oob($t285);
$__astroCompiler_M[$t285] = chr($t286 & 255);
C7425::f7425(($l5 + 392) & 0xFFFFFFFF, ($l5 + 328) & 0xFFFFFFFF, $l4, 0, 2);
$t287 = $l5 + 396; if ($t287 < 0 || $t287 + 8 > $__astroCompiler_N) __oob($t287);
$t288 = $l5 + 240; $t289 = unpack('P', $__astroCompiler_M, $t287)[1]; if ($t288 < 0 || $t288 + 8 > $__astroCompiler_N) __oob($t288);
__st64($__astroCompiler_M, $t288, $t289);
$t290 = $l5 + 404; if ($t290 < 0 || $t290 + 8 > $__astroCompiler_N) __oob($t290);
$t291 = $l5 + 248; $t292 = unpack('P', $__astroCompiler_M, $t290)[1]; if ($t291 < 0 || $t291 + 8 > $__astroCompiler_N) __oob($t291);
__st64($__astroCompiler_M, $t291, $t292);
$t293 = $l5 + 412; if ($t293 < 0 || $t293 + 8 > $__astroCompiler_N) __oob($t293);
$t294 = $l5 + 256; $t295 = unpack('P', $__astroCompiler_M, $t293)[1]; if ($t294 < 0 || $t294 + 8 > $__astroCompiler_N) __oob($t294);
__st64($__astroCompiler_M, $t294, $t295);
do {
$t296 = $l5 + 392; if ($t296 < 0 || $t296 + 4 > $__astroCompiler_N) __oob($t296);
$l3 = unpack('V', $__astroCompiler_M, $t296)[1];
$t297 = ($l3 === 4294967294);
if ($t297) { break 1; }
$t298 = $l5 + 420; if ($t298 < 0 || $t298 + 8 > $__astroCompiler_N) __oob($t298);
$l12 = unpack('P', $__astroCompiler_M, $t298)[1];
$t299 = $l5 + 256; if ($t299 < 0 || $t299 + 8 > $__astroCompiler_N) __oob($t299);
$t300 = $l0 + 24; $t301 = unpack('P', $__astroCompiler_M, $t299)[1]; if ($t300 < 0 || $t300 + 8 > $__astroCompiler_N) __oob($t300);
__st64($__astroCompiler_M, $t300, $t301);
$t302 = $l5 + 248; if ($t302 < 0 || $t302 + 8 > $__astroCompiler_N) __oob($t302);
$t303 = $l0 + 16; $t304 = unpack('P', $__astroCompiler_M, $t302)[1]; if ($t303 < 0 || $t303 + 8 > $__astroCompiler_N) __oob($t303);
__st64($__astroCompiler_M, $t303, $t304);
$t305 = $l5 + 240; if ($t305 < 0 || $t305 + 8 > $__astroCompiler_N) __oob($t305);
$t306 = $l0 + 8; $t307 = unpack('P', $__astroCompiler_M, $t305)[1]; if ($t306 < 0 || $t306 + 8 > $__astroCompiler_N) __oob($t306);
__st64($__astroCompiler_M, $t306, $t307);
$t308 = $l0 + 32; $t309 = $l12; if ($t308 < 0 || $t308 + 8 > $__astroCompiler_N) __oob($t308);
__st64($__astroCompiler_M, $t308, $t309);
$t310 = $l0 + 4; $t311 = $l3; if ($t310 < 0 || $t310 + 4 > $__astroCompiler_N) __oob($t310);
$__astroCompiler_M[$t310] = chr($t311 & 255); $__astroCompiler_M[$t310 + 1] = chr(($t311 >> 8) & 255); $__astroCompiler_M[$t310 + 2] = chr(($t311 >> 16) & 255); $__astroCompiler_M[$t310 + 3] = chr(($t311 >> 24) & 255);
$t312 = $l0; $t313 = 65534; if ($t312 < 0 || $t312 + 2 > $__astroCompiler_N) __oob($t312);
$__astroCompiler_M[$t312] = chr($t313 & 255); $__astroCompiler_M[$t312 + 1] = chr(($t313 >> 8) & 255);
break 21;
} while (false);
$t314 = $l5 + 240; if ($t314 < 0 || $t314 + 8 > $__astroCompiler_N) __oob($t314);
$t315 = $l5 + 68; $t316 = unpack('P', $__astroCompiler_M, $t314)[1]; if ($t315 < 0 || $t315 + 8 > $__astroCompiler_N) __oob($t315);
__st64($__astroCompiler_M, $t315, $t316);
$t317 = $l5 + 248; if ($t317 < 0 || $t317 + 8 > $__astroCompiler_N) __oob($t317);
$t318 = $l5 + 76; $t319 = unpack('P', $__astroCompiler_M, $t317)[1]; if ($t318 < 0 || $t318 + 8 > $__astroCompiler_N) __oob($t318);
__st64($__astroCompiler_M, $t318, $t319);
$t320 = $l5 + 256; if ($t320 < 0 || $t320 + 8 > $__astroCompiler_N) __oob($t320);
$t321 = $l5 + 84; $t322 = unpack('P', $__astroCompiler_M, $t320)[1]; if ($t321 < 0 || $t321 + 8 > $__astroCompiler_N) __oob($t321);
__st64($__astroCompiler_M, $t321, $t322);
$l6 = 375;
break 18;
} while (false);
C9866::f9866(($l5 + 392) & 0xFFFFFFFF, $l4, ($l5 + 328) & 0xFFFFFFFF);
$t323 = $l5 + 396; if ($t323 < 0 || $t323 + 8 > $__astroCompiler_N) __oob($t323);
$t324 = $l5 + 64; $t325 = unpack('P', $__astroCompiler_M, $t323)[1]; if ($t324 < 0 || $t324 + 8 > $__astroCompiler_N) __oob($t324);
__st64($__astroCompiler_M, $t324, $t325);
$t326 = $l5 + 404; if ($t326 < 0 || $t326 + 8 > $__astroCompiler_N) __oob($t326);
$t327 = $l5 + 72; $t328 = unpack('P', $__astroCompiler_M, $t326)[1]; if ($t327 < 0 || $t327 + 8 > $__astroCompiler_N) __oob($t327);
__st64($__astroCompiler_M, $t327, $t328);
$t329 = $l5 + 412; if ($t329 < 0 || $t329 + 8 > $__astroCompiler_N) __oob($t329);
$t330 = $l5 + 80; $t331 = unpack('P', $__astroCompiler_M, $t329)[1]; if ($t330 < 0 || $t330 + 8 > $__astroCompiler_N) __oob($t330);
__st64($__astroCompiler_M, $t330, $t331);
do {
$t332 = $l5 + 392; if ($t332 < 0 || $t332 + 4 > $__astroCompiler_N) __oob($t332);
$l3 = unpack('V', $__astroCompiler_M, $t332)[1];
$t333 = ($l3 === 4294967294);
if ($t333) { break 1; }
$t334 = $l5 + 420; if ($t334 < 0 || $t334 + 8 > $__astroCompiler_N) __oob($t334);
$l12 = unpack('P', $__astroCompiler_M, $t334)[1];
$t335 = $l5 + 80; if ($t335 < 0 || $t335 + 8 > $__astroCompiler_N) __oob($t335);
$t336 = $l0 + 24; $t337 = unpack('P', $__astroCompiler_M, $t335)[1]; if ($t336 < 0 || $t336 + 8 > $__astroCompiler_N) __oob($t336);
__st64($__astroCompiler_M, $t336, $t337);
$t338 = $l5 + 72; if ($t338 < 0 || $t338 + 8 > $__astroCompiler_N) __oob($t338);
$t339 = $l0 + 16; $t340 = unpack('P', $__astroCompiler_M, $t338)[1]; if ($t339 < 0 || $t339 + 8 > $__astroCompiler_N) __oob($t339);
__st64($__astroCompiler_M, $t339, $t340);
$t341 = $l5 + 64; if ($t341 < 0 || $t341 + 8 > $__astroCompiler_N) __oob($t341);
$t342 = $l0 + 8; $t343 = unpack('P', $__astroCompiler_M, $t341)[1]; if ($t342 < 0 || $t342 + 8 > $__astroCompiler_N) __oob($t342);
__st64($__astroCompiler_M, $t342, $t343);
$t344 = $l0 + 32; $t345 = $l12; if ($t344 < 0 || $t344 + 8 > $__astroCompiler_N) __oob($t344);
__st64($__astroCompiler_M, $t344, $t345);
$t346 = $l0 + 4; $t347 = $l3; if ($t346 < 0 || $t346 + 4 > $__astroCompiler_N) __oob($t346);
$__astroCompiler_M[$t346] = chr($t347 & 255); $__astroCompiler_M[$t346 + 1] = chr(($t347 >> 8) & 255); $__astroCompiler_M[$t346 + 2] = chr(($t347 >> 16) & 255); $__astroCompiler_M[$t346 + 3] = chr(($t347 >> 24) & 255);
$t348 = $l0; $t349 = 65534; if ($t348 < 0 || $t348 + 2 > $__astroCompiler_N) __oob($t348);
$__astroCompiler_M[$t348] = chr($t349 & 255); $__astroCompiler_M[$t348 + 1] = chr(($t349 >> 8) & 255);
break 20;
} while (false);
$t350 = $l5 + 64; if ($t350 < 0 || $t350 + 8 > $__astroCompiler_N) __oob($t350);
$t351 = $l5 + 244; $t352 = unpack('P', $__astroCompiler_M, $t350)[1]; if ($t351 < 0 || $t351 + 8 > $__astroCompiler_N) __oob($t351);
__st64($__astroCompiler_M, $t351, $t352);
$t353 = $l5 + 72; if ($t353 < 0 || $t353 + 8 > $__astroCompiler_N) __oob($t353);
$t354 = $l5 + 252; $t355 = unpack('P', $__astroCompiler_M, $t353)[1]; if ($t354 < 0 || $t354 + 8 > $__astroCompiler_N) __oob($t354);
__st64($__astroCompiler_M, $t354, $t355);
$t356 = $l5 + 80; if ($t356 < 0 || $t356 + 8 > $__astroCompiler_N) __oob($t356);
$t357 = $l5 + 260; $t358 = unpack('P', $__astroCompiler_M, $t356)[1]; if ($t357 < 0 || $t357 + 8 > $__astroCompiler_N) __oob($t357);
__st64($__astroCompiler_M, $t357, $t358);
$t359 = $l5 + 240; $t360 = 1; if ($t359 < 0 || $t359 + 4 > $__astroCompiler_N) __oob($t359);
$__astroCompiler_M[$t359] = chr($t360 & 255); $__astroCompiler_M[$t359 + 1] = chr(($t360 >> 8) & 255); $__astroCompiler_M[$t359 + 2] = chr(($t360 >> 16) & 255); $__astroCompiler_M[$t359 + 3] = chr(($t360 >> 24) & 255);
break 15;
} while (false);
__copy($__astroCompiler_M, ($l5 + 328) & 0xFFFFFFFF, (($l5 + 392) & 0xFFFFFFFF) | 2, 38);
__copy($__astroCompiler_M, ($l5 + 240) & 0xFFFFFFFF, ((($l5 + 392) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF, 88);
__copy($__astroCompiler_M, (($l5 + 64) & 0xFFFFFFFF) | 2, ($l5 + 328) & 0xFFFFFFFF, 38);
__copy($__astroCompiler_M, ((($l5 + 64) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF, ($l5 + 240) & 0xFFFFFFFF, 88);
$t361 = $l5 + 196; $t362 = $l7; if ($t361 < 0 || $t361 + 4 > $__astroCompiler_N) __oob($t361);
$__astroCompiler_M[$t361] = chr($t362 & 255); $__astroCompiler_M[$t361 + 1] = chr(($t362 >> 8) & 255); $__astroCompiler_M[$t361 + 2] = chr(($t362 >> 16) & 255); $__astroCompiler_M[$t361 + 3] = chr(($t362 >> 24) & 255);
$t363 = $l5 + 192; $t364 = $l3; if ($t363 < 0 || $t363 + 4 > $__astroCompiler_N) __oob($t363);
$__astroCompiler_M[$t363] = chr($t364 & 255); $__astroCompiler_M[$t363 + 1] = chr(($t364 >> 8) & 255); $__astroCompiler_M[$t363 + 2] = chr(($t364 >> 16) & 255); $__astroCompiler_M[$t363 + 3] = chr(($t364 >> 24) & 255);
break 16;
} while (false);
$t365 = $l5 + 196; $t366 = $l7; if ($t365 < 0 || $t365 + 4 > $__astroCompiler_N) __oob($t365);
$__astroCompiler_M[$t365] = chr($t366 & 255); $__astroCompiler_M[$t365 + 1] = chr(($t366 >> 8) & 255); $__astroCompiler_M[$t365 + 2] = chr(($t366 >> 16) & 255); $__astroCompiler_M[$t365 + 3] = chr(($t366 >> 24) & 255);
$t367 = $l5 + 192; $t368 = $l3; if ($t367 < 0 || $t367 + 4 > $__astroCompiler_N) __oob($t367);
$__astroCompiler_M[$t367] = chr($t368 & 255); $__astroCompiler_M[$t367 + 1] = chr(($t368 >> 8) & 255); $__astroCompiler_M[$t367 + 2] = chr(($t368 >> 16) & 255); $__astroCompiler_M[$t367 + 3] = chr(($t368 >> 24) & 255);
$t369 = $l5 + 64; $t370 = 65535; if ($t369 < 0 || $t369 + 2 > $__astroCompiler_N) __oob($t369);
$__astroCompiler_M[$t369] = chr($t370 & 255); $__astroCompiler_M[$t369 + 1] = chr(($t370 >> 8) & 255);
C7408::f7408(($l5 + 392) & 0xFFFFFFFF);
break 16;
} while (false);
$t371 = $l5 + 404; if ($t371 < 0 || $t371 + 4 > $__astroCompiler_N) __oob($t371);
$l3 = unpack('V', $__astroCompiler_M, $t371)[1];
$t372 = $l5 + 400; if ($t372 < 0 || $t372 + 4 > $__astroCompiler_N) __oob($t372);
$l2 = unpack('V', $__astroCompiler_M, $t372)[1];
$t373 = $l5 + 396; if ($t373 < 0 || $t373 + 4 > $__astroCompiler_N) __oob($t373);
$l6 = unpack('V', $__astroCompiler_M, $t373)[1];
break 2;
} while (false);
$t374 = $l5 + 396; if ($t374 < 0 || $t374 + 4 > $__astroCompiler_N) __oob($t374);
$t375 = ((unpack('V', $__astroCompiler_M, $t374)[1]) !== 33);
if ($t375) { break 9; }
C7408::f7408(($l5 + 392) & 0xFFFFFFFF);
$l2 = 4;
$l6 = 0;
$l3 = 0;
} while (false);
$t376 = $l5 + 76; $t377 = $l3; if ($t376 < 0 || $t376 + 4 > $__astroCompiler_N) __oob($t376);
$__astroCompiler_M[$t376] = chr($t377 & 255); $__astroCompiler_M[$t376 + 1] = chr(($t377 >> 8) & 255); $__astroCompiler_M[$t376 + 2] = chr(($t377 >> 16) & 255); $__astroCompiler_M[$t376 + 3] = chr(($t377 >> 24) & 255);
$t378 = $l5 + 72; $t379 = $l2; if ($t378 < 0 || $t378 + 4 > $__astroCompiler_N) __oob($t378);
$__astroCompiler_M[$t378] = chr($t379 & 255); $__astroCompiler_M[$t378 + 1] = chr(($t379 >> 8) & 255); $__astroCompiler_M[$t378 + 2] = chr(($t379 >> 16) & 255); $__astroCompiler_M[$t378 + 3] = chr(($t379 >> 24) & 255);
$t380 = $l5 + 68; $t381 = $l6; if ($t380 < 0 || $t380 + 4 > $__astroCompiler_N) __oob($t380);
$__astroCompiler_M[$t380] = chr($t381 & 255); $__astroCompiler_M[$t380 + 1] = chr(($t381 >> 8) & 255); $__astroCompiler_M[$t380 + 2] = chr(($t381 >> 16) & 255); $__astroCompiler_M[$t380 + 3] = chr(($t381 >> 24) & 255);
$l6 = 376;
break 12;
} while (false);
C9039::f9039(($l5 + 392) & 0xFFFFFFFF, $l4, 1217179, 10);
do {
$t382 = $l5 + 392; if ($t382 < 0 || $t382 + 4 > $__astroCompiler_N) __oob($t382);
$l3 = unpack('V', $__astroCompiler_M, $t382)[1];
$t383 = ($l3 === 4294967295);
if ($t383) { break 1; }
$t384 = $l5 + 412; if ($t384 < 0 || $t384 + 4 > $__astroCompiler_N) __oob($t384);
$t385 = $l0 + 28; $t386 = unpack('V', $__astroCompiler_M, $t384)[1]; if ($t385 < 0 || $t385 + 4 > $__astroCompiler_N) __oob($t385);
$__astroCompiler_M[$t385] = chr($t386 & 255); $__astroCompiler_M[$t385 + 1] = chr(($t386 >> 8) & 255); $__astroCompiler_M[$t385 + 2] = chr(($t386 >> 16) & 255); $__astroCompiler_M[$t385 + 3] = chr(($t386 >> 24) & 255);
$t387 = $l5 + 404; if ($t387 < 0 || $t387 + 8 > $__astroCompiler_N) __oob($t387);
$t388 = $l0 + 20; $t389 = unpack('P', $__astroCompiler_M, $t387)[1]; if ($t388 < 0 || $t388 + 8 > $__astroCompiler_N) __oob($t388);
__st64($__astroCompiler_M, $t388, $t389);
$t390 = $l5 + 396; if ($t390 < 0 || $t390 + 8 > $__astroCompiler_N) __oob($t390);
$t391 = $l0 + 12; $t392 = unpack('P', $__astroCompiler_M, $t390)[1]; if ($t391 < 0 || $t391 + 8 > $__astroCompiler_N) __oob($t391);
__st64($__astroCompiler_M, $t391, $t392);
$t393 = $l5 + 416; if ($t393 < 0 || $t393 + 8 > $__astroCompiler_N) __oob($t393);
$t394 = $l0 + 32; $t395 = unpack('P', $__astroCompiler_M, $t393)[1]; if ($t394 < 0 || $t394 + 8 > $__astroCompiler_N) __oob($t394);
__st64($__astroCompiler_M, $t394, $t395);
$t396 = $l0 + 8; $t397 = $l3; if ($t396 < 0 || $t396 + 4 > $__astroCompiler_N) __oob($t396);
$__astroCompiler_M[$t396] = chr($t397 & 255); $__astroCompiler_M[$t396 + 1] = chr(($t397 >> 8) & 255); $__astroCompiler_M[$t396 + 2] = chr(($t397 >> 16) & 255); $__astroCompiler_M[$t396 + 3] = chr(($t397 >> 24) & 255);
$t398 = $l0 + 4; $t399 = 4294967295; if ($t398 < 0 || $t398 + 4 > $__astroCompiler_N) __oob($t398);
$__astroCompiler_M[$t398] = chr($t399 & 255); $__astroCompiler_M[$t398 + 1] = chr(($t399 >> 8) & 255); $__astroCompiler_M[$t398 + 2] = chr(($t399 >> 16) & 255); $__astroCompiler_M[$t398 + 3] = chr(($t399 >> 24) & 255);
$t400 = $l0; $t401 = 65534; if ($t400 < 0 || $t400 + 2 > $__astroCompiler_N) __oob($t400);
$__astroCompiler_M[$t400] = chr($t401 & 255); $__astroCompiler_M[$t400 + 1] = chr(($t401 >> 8) & 255);
break 14;
} while (false);
C9867::f9867(($l5 + 392) & 0xFFFFFFFF, $l4);
do {
$t402 = $l5 + 392; if ($t402 < 0 || $t402 + 4 > $__astroCompiler_N) __oob($t402);
$l3 = unpack('V', $__astroCompiler_M, $t402)[1];
$t403 = ($l3 === 4294967294);
if ($t403) { break 1; }
$t404 = $l5 + 420; if ($t404 < 0 || $t404 + 8 > $__astroCompiler_N) __oob($t404);
$t405 = $l0 + 32; $t406 = unpack('P', $__astroCompiler_M, $t404)[1]; if ($t405 < 0 || $t405 + 8 > $__astroCompiler_N) __oob($t405);
__st64($__astroCompiler_M, $t405, $t406);
$t407 = $l5 + 412; if ($t407 < 0 || $t407 + 8 > $__astroCompiler_N) __oob($t407);
$t408 = $l0 + 24; $t409 = unpack('P', $__astroCompiler_M, $t407)[1]; if ($t408 < 0 || $t408 + 8 > $__astroCompiler_N) __oob($t408);
__st64($__astroCompiler_M, $t408, $t409);
$t410 = $l5 + 404; if ($t410 < 0 || $t410 + 8 > $__astroCompiler_N) __oob($t410);
$t411 = $l0 + 16; $t412 = unpack('P', $__astroCompiler_M, $t410)[1]; if ($t411 < 0 || $t411 + 8 > $__astroCompiler_N) __oob($t411);
__st64($__astroCompiler_M, $t411, $t412);
$t413 = $l5 + 396; if ($t413 < 0 || $t413 + 8 > $__astroCompiler_N) __oob($t413);
$t414 = $l0 + 8; $t415 = unpack('P', $__astroCompiler_M, $t413)[1]; if ($t414 < 0 || $t414 + 8 > $__astroCompiler_N) __oob($t414);
__st64($__astroCompiler_M, $t414, $t415);
$t416 = $l0; $t417 = 65534; if ($t416 < 0 || $t416 + 2 > $__astroCompiler_N) __oob($t416);
$__astroCompiler_M[$t416] = chr($t417 & 255); $__astroCompiler_M[$t416 + 1] = chr(($t417 >> 8) & 255);
$t418 = $l0 + 4; $t419 = $l3; if ($t418 < 0 || $t418 + 4 > $__astroCompiler_N) __oob($t418);
$__astroCompiler_M[$t418] = chr($t419 & 255); $__astroCompiler_M[$t418 + 1] = chr(($t419 >> 8) & 255); $__astroCompiler_M[$t418 + 2] = chr(($t419 >> 16) & 255); $__astroCompiler_M[$t418 + 3] = chr(($t419 >> 24) & 255);
break 14;
} while (false);
$l6 = 371;
break 11;
} while (false);
C9092::f9092(($l5 + 392) & 0xFFFFFFFF, $l4);
$t420 = $l5 + 400; if ($t420 < 0 || $t420 + 4 > $__astroCompiler_N) __oob($t420);
$l3 = unpack('V', $__astroCompiler_M, $t420)[1];
$t421 = $l5 + 396; if ($t421 < 0 || $t421 + 4 > $__astroCompiler_N) __oob($t421);
$l2 = unpack('V', $__astroCompiler_M, $t421)[1];
do {
$t422 = $l5 + 392; if ($t422 < 0 || $t422 + 4 > $__astroCompiler_N) __oob($t422);
$l6 = unpack('V', $__astroCompiler_M, $t422)[1];
$t423 = ($l6 === 4294967294);
if ($t423) { break 1; }
$t424 = $l5 + 420; if ($t424 < 0 || $t424 + 8 > $__astroCompiler_N) __oob($t424);
$t425 = $l0 + 32; $t426 = unpack('P', $__astroCompiler_M, $t424)[1]; if ($t425 < 0 || $t425 + 8 > $__astroCompiler_N) __oob($t425);
__st64($__astroCompiler_M, $t425, $t426);
$t427 = $l5 + 412; if ($t427 < 0 || $t427 + 8 > $__astroCompiler_N) __oob($t427);
$t428 = $l0 + 24; $t429 = unpack('P', $__astroCompiler_M, $t427)[1]; if ($t428 < 0 || $t428 + 8 > $__astroCompiler_N) __oob($t428);
__st64($__astroCompiler_M, $t428, $t429);
$t430 = $l5 + 404; if ($t430 < 0 || $t430 + 8 > $__astroCompiler_N) __oob($t430);
$t431 = $l0 + 16; $t432 = unpack('P', $__astroCompiler_M, $t430)[1]; if ($t431 < 0 || $t431 + 8 > $__astroCompiler_N) __oob($t431);
__st64($__astroCompiler_M, $t431, $t432);
$t433 = $l0 + 12; $t434 = $l3; if ($t433 < 0 || $t433 + 4 > $__astroCompiler_N) __oob($t433);
$__astroCompiler_M[$t433] = chr($t434 & 255); $__astroCompiler_M[$t433 + 1] = chr(($t434 >> 8) & 255); $__astroCompiler_M[$t433 + 2] = chr(($t434 >> 16) & 255); $__astroCompiler_M[$t433 + 3] = chr(($t434 >> 24) & 255);
$t435 = $l0 + 8; $t436 = $l2; if ($t435 < 0 || $t435 + 4 > $__astroCompiler_N) __oob($t435);
$__astroCompiler_M[$t435] = chr($t436 & 255); $__astroCompiler_M[$t435 + 1] = chr(($t436 >> 8) & 255); $__astroCompiler_M[$t435 + 2] = chr(($t436 >> 16) & 255); $__astroCompiler_M[$t435 + 3] = chr(($t436 >> 24) & 255);
$t437 = $l0 + 4; $t438 = $l6; if ($t437 < 0 || $t437 + 4 > $__astroCompiler_N) __oob($t437);
$__astroCompiler_M[$t437] = chr($t438 & 255); $__astroCompiler_M[$t437 + 1] = chr(($t438 >> 8) & 255); $__astroCompiler_M[$t437 + 2] = chr(($t438 >> 16) & 255); $__astroCompiler_M[$t437 + 3] = chr(($t438 >> 24) & 255);
$t439 = $l0; $t440 = 65534; if ($t439 < 0 || $t439 + 2 > $__astroCompiler_N) __oob($t439);
$__astroCompiler_M[$t439] = chr($t440 & 255); $__astroCompiler_M[$t439 + 1] = chr(($t440 >> 8) & 255);
break 13;
} while (false);
$t441 = $l5 + 72; $t442 = $l3; if ($t441 < 0 || $t441 + 4 > $__astroCompiler_N) __oob($t441);
$__astroCompiler_M[$t441] = chr($t442 & 255); $__astroCompiler_M[$t441 + 1] = chr(($t442 >> 8) & 255); $__astroCompiler_M[$t441 + 2] = chr(($t442 >> 16) & 255); $__astroCompiler_M[$t441 + 3] = chr(($t442 >> 24) & 255);
$t443 = $l5 + 68; $t444 = $l2; if ($t443 < 0 || $t443 + 4 > $__astroCompiler_N) __oob($t443);
$__astroCompiler_M[$t443] = chr($t444 & 255); $__astroCompiler_M[$t443 + 1] = chr(($t444 >> 8) & 255); $__astroCompiler_M[$t443 + 2] = chr(($t444 >> 16) & 255); $__astroCompiler_M[$t443 + 3] = chr(($t444 >> 24) & 255);
$l6 = 364;
break 10;
} while (false);
C11099::f11099(($l5 + 392) & 0xFFFFFFFF, $l4);
$t445 = $l5 + 400; if ($t445 < 0 || $t445 + 4 > $__astroCompiler_N) __oob($t445);
$l3 = unpack('V', $__astroCompiler_M, $t445)[1];
$t446 = $l5 + 396; if ($t446 < 0 || $t446 + 4 > $__astroCompiler_N) __oob($t446);
$l2 = unpack('V', $__astroCompiler_M, $t446)[1];
do {
$t447 = $l5 + 392; if ($t447 < 0 || $t447 + 4 > $__astroCompiler_N) __oob($t447);
$l6 = unpack('V', $__astroCompiler_M, $t447)[1];
$t448 = ($l6 === 4294967294);
if ($t448) { break 1; }
$t449 = $l5 + 420; if ($t449 < 0 || $t449 + 8 > $__astroCompiler_N) __oob($t449);
$t450 = $l0 + 32; $t451 = unpack('P', $__astroCompiler_M, $t449)[1]; if ($t450 < 0 || $t450 + 8 > $__astroCompiler_N) __oob($t450);
__st64($__astroCompiler_M, $t450, $t451);
$t452 = $l5 + 412; if ($t452 < 0 || $t452 + 8 > $__astroCompiler_N) __oob($t452);
$t453 = $l0 + 24; $t454 = unpack('P', $__astroCompiler_M, $t452)[1]; if ($t453 < 0 || $t453 + 8 > $__astroCompiler_N) __oob($t453);
__st64($__astroCompiler_M, $t453, $t454);
$t455 = $l5 + 404; if ($t455 < 0 || $t455 + 8 > $__astroCompiler_N) __oob($t455);
$t456 = $l0 + 16; $t457 = unpack('P', $__astroCompiler_M, $t455)[1]; if ($t456 < 0 || $t456 + 8 > $__astroCompiler_N) __oob($t456);
__st64($__astroCompiler_M, $t456, $t457);
$t458 = $l0 + 12; $t459 = $l3; if ($t458 < 0 || $t458 + 4 > $__astroCompiler_N) __oob($t458);
$__astroCompiler_M[$t458] = chr($t459 & 255); $__astroCompiler_M[$t458 + 1] = chr(($t459 >> 8) & 255); $__astroCompiler_M[$t458 + 2] = chr(($t459 >> 16) & 255); $__astroCompiler_M[$t458 + 3] = chr(($t459 >> 24) & 255);
$t460 = $l0 + 8; $t461 = $l2; if ($t460 < 0 || $t460 + 4 > $__astroCompiler_N) __oob($t460);
$__astroCompiler_M[$t460] = chr($t461 & 255); $__astroCompiler_M[$t460 + 1] = chr(($t461 >> 8) & 255); $__astroCompiler_M[$t460 + 2] = chr(($t461 >> 16) & 255); $__astroCompiler_M[$t460 + 3] = chr(($t461 >> 24) & 255);
$t462 = $l0 + 4; $t463 = $l6; if ($t462 < 0 || $t462 + 4 > $__astroCompiler_N) __oob($t462);
$__astroCompiler_M[$t462] = chr($t463 & 255); $__astroCompiler_M[$t462 + 1] = chr(($t463 >> 8) & 255); $__astroCompiler_M[$t462 + 2] = chr(($t463 >> 16) & 255); $__astroCompiler_M[$t462 + 3] = chr(($t463 >> 24) & 255);
$t464 = $l0; $t465 = 65534; if ($t464 < 0 || $t464 + 2 > $__astroCompiler_N) __oob($t464);
$__astroCompiler_M[$t464] = chr($t465 & 255); $__astroCompiler_M[$t464 + 1] = chr(($t465 >> 8) & 255);
break 12;
} while (false);
$t466 = $l5 + 72; $t467 = $l3; if ($t466 < 0 || $t466 + 4 > $__astroCompiler_N) __oob($t466);
$__astroCompiler_M[$t466] = chr($t467 & 255); $__astroCompiler_M[$t466 + 1] = chr(($t467 >> 8) & 255); $__astroCompiler_M[$t466 + 2] = chr(($t467 >> 16) & 255); $__astroCompiler_M[$t466 + 3] = chr(($t467 >> 24) & 255);
$t468 = $l5 + 68; $t469 = $l2; if ($t468 < 0 || $t468 + 4 > $__astroCompiler_N) __oob($t468);
$__astroCompiler_M[$t468] = chr($t469 & 255); $__astroCompiler_M[$t468 + 1] = chr(($t469 >> 8) & 255); $__astroCompiler_M[$t468 + 2] = chr(($t469 >> 16) & 255); $__astroCompiler_M[$t468 + 3] = chr(($t469 >> 24) & 255);
$l6 = 363;
break 9;
} while (false);
C10967::f10967(($l5 + 392) & 0xFFFFFFFF, $l4);
do {
$t470 = $l5 + 392; if ($t470 < 0 || $t470 + 4 > $__astroCompiler_N) __oob($t470);
$t471 = ((unpack('V', $__astroCompiler_M, $t470)[1]) === 4294967294);
if ($t471) { break 1; }
__copy($__astroCompiler_M, ($l0 + 4) & 0xFFFFFFFF, ($l5 + 392) & 0xFFFFFFFF, 36);
$t472 = $l0; $t473 = 65534; if ($t472 < 0 || $t472 + 2 > $__astroCompiler_N) __oob($t472);
$__astroCompiler_M[$t472] = chr($t473 & 255); $__astroCompiler_M[$t472 + 1] = chr(($t473 >> 8) & 255);
break 11;
} while (false);
$t474 = $l5 + 404; if ($t474 < 0 || $t474 + 4 > $__astroCompiler_N) __oob($t474);
$t475 = $l5 + 76; $t476 = unpack('V', $__astroCompiler_M, $t474)[1]; if ($t475 < 0 || $t475 + 4 > $__astroCompiler_N) __oob($t475);
$__astroCompiler_M[$t475] = chr($t476 & 255); $__astroCompiler_M[$t475 + 1] = chr(($t476 >> 8) & 255); $__astroCompiler_M[$t475 + 2] = chr(($t476 >> 16) & 255); $__astroCompiler_M[$t475 + 3] = chr(($t476 >> 24) & 255);
$t477 = $l5 + 396; if ($t477 < 0 || $t477 + 8 > $__astroCompiler_N) __oob($t477);
$t478 = $l5 + 68; $t479 = unpack('P', $__astroCompiler_M, $t477)[1]; if ($t478 < 0 || $t478 + 8 > $__astroCompiler_N) __oob($t478);
__st64($__astroCompiler_M, $t478, $t479);
$l6 = 362;
break 8;
} while (false);
C9076::f9076(($l5 + 392) & 0xFFFFFFFF, $l4);
$t480 = $l5 + 396; if ($t480 < 0 || $t480 + 8 > $__astroCompiler_N) __oob($t480);
$t481 = $l5 + 240; $t482 = unpack('P', $__astroCompiler_M, $t480)[1]; if ($t481 < 0 || $t481 + 8 > $__astroCompiler_N) __oob($t481);
__st64($__astroCompiler_M, $t481, $t482);
$t483 = $l5 + 404; if ($t483 < 0 || $t483 + 8 > $__astroCompiler_N) __oob($t483);
$t484 = $l5 + 248; $t485 = unpack('P', $__astroCompiler_M, $t483)[1]; if ($t484 < 0 || $t484 + 8 > $__astroCompiler_N) __oob($t484);
__st64($__astroCompiler_M, $t484, $t485);
$t486 = $l5 + 412; if ($t486 < 0 || $t486 + 4 > $__astroCompiler_N) __oob($t486);
$t487 = $l5 + 256; $t488 = unpack('V', $__astroCompiler_M, $t486)[1]; if ($t487 < 0 || $t487 + 4 > $__astroCompiler_N) __oob($t487);
$__astroCompiler_M[$t487] = chr($t488 & 255); $__astroCompiler_M[$t487 + 1] = chr(($t488 >> 8) & 255); $__astroCompiler_M[$t487 + 2] = chr(($t488 >> 16) & 255); $__astroCompiler_M[$t487 + 3] = chr(($t488 >> 24) & 255);
do {
$t489 = $l5 + 392; if ($t489 < 0 || $t489 + 4 > $__astroCompiler_N) __oob($t489);
$l3 = unpack('V', $__astroCompiler_M, $t489)[1];
$t490 = ($l3 === 4294967294);
if ($t490) { break 1; }
$t491 = $l5 + 424; if ($t491 < 0 || $t491 + 4 > $__astroCompiler_N) __oob($t491);
$t492 = $l0 + 36; $t493 = unpack('V', $__astroCompiler_M, $t491)[1]; if ($t492 < 0 || $t492 + 4 > $__astroCompiler_N) __oob($t492);
$__astroCompiler_M[$t492] = chr($t493 & 255); $__astroCompiler_M[$t492 + 1] = chr(($t493 >> 8) & 255); $__astroCompiler_M[$t492 + 2] = chr(($t493 >> 16) & 255); $__astroCompiler_M[$t492 + 3] = chr(($t493 >> 24) & 255);
$t494 = $l5 + 416; if ($t494 < 0 || $t494 + 8 > $__astroCompiler_N) __oob($t494);
$t495 = $l0 + 28; $t496 = unpack('P', $__astroCompiler_M, $t494)[1]; if ($t495 < 0 || $t495 + 8 > $__astroCompiler_N) __oob($t495);
__st64($__astroCompiler_M, $t495, $t496);
$t497 = $l5 + 256; if ($t497 < 0 || $t497 + 4 > $__astroCompiler_N) __oob($t497);
$t498 = $l0 + 24; $t499 = unpack('V', $__astroCompiler_M, $t497)[1]; if ($t498 < 0 || $t498 + 4 > $__astroCompiler_N) __oob($t498);
$__astroCompiler_M[$t498] = chr($t499 & 255); $__astroCompiler_M[$t498 + 1] = chr(($t499 >> 8) & 255); $__astroCompiler_M[$t498 + 2] = chr(($t499 >> 16) & 255); $__astroCompiler_M[$t498 + 3] = chr(($t499 >> 24) & 255);
$t500 = $l5 + 248; if ($t500 < 0 || $t500 + 8 > $__astroCompiler_N) __oob($t500);
$t501 = $l0 + 16; $t502 = unpack('P', $__astroCompiler_M, $t500)[1]; if ($t501 < 0 || $t501 + 8 > $__astroCompiler_N) __oob($t501);
__st64($__astroCompiler_M, $t501, $t502);
$t503 = $l5 + 240; if ($t503 < 0 || $t503 + 8 > $__astroCompiler_N) __oob($t503);
$t504 = $l0 + 8; $t505 = unpack('P', $__astroCompiler_M, $t503)[1]; if ($t504 < 0 || $t504 + 8 > $__astroCompiler_N) __oob($t504);
__st64($__astroCompiler_M, $t504, $t505);
$t506 = $l0 + 4; $t507 = $l3; if ($t506 < 0 || $t506 + 4 > $__astroCompiler_N) __oob($t506);
$__astroCompiler_M[$t506] = chr($t507 & 255); $__astroCompiler_M[$t506 + 1] = chr(($t507 >> 8) & 255); $__astroCompiler_M[$t506 + 2] = chr(($t507 >> 16) & 255); $__astroCompiler_M[$t506 + 3] = chr(($t507 >> 24) & 255);
$t508 = $l0; $t509 = 65534; if ($t508 < 0 || $t508 + 2 > $__astroCompiler_N) __oob($t508);
$__astroCompiler_M[$t508] = chr($t509 & 255); $__astroCompiler_M[$t508 + 1] = chr(($t509 >> 8) & 255);
break 10;
} while (false);
$t510 = $l5 + 240; if ($t510 < 0 || $t510 + 8 > $__astroCompiler_N) __oob($t510);
$t511 = $l5 + 68; $t512 = unpack('P', $__astroCompiler_M, $t510)[1]; if ($t511 < 0 || $t511 + 8 > $__astroCompiler_N) __oob($t511);
__st64($__astroCompiler_M, $t511, $t512);
$t513 = $l5 + 248; if ($t513 < 0 || $t513 + 8 > $__astroCompiler_N) __oob($t513);
$t514 = $l5 + 76; $t515 = unpack('P', $__astroCompiler_M, $t513)[1]; if ($t514 < 0 || $t514 + 8 > $__astroCompiler_N) __oob($t514);
__st64($__astroCompiler_M, $t514, $t515);
$t516 = $l5 + 256; if ($t516 < 0 || $t516 + 4 > $__astroCompiler_N) __oob($t516);
$t517 = $l5 + 84; $t518 = unpack('V', $__astroCompiler_M, $t516)[1]; if ($t517 < 0 || $t517 + 4 > $__astroCompiler_N) __oob($t517);
$__astroCompiler_M[$t517] = chr($t518 & 255); $__astroCompiler_M[$t517 + 1] = chr(($t518 >> 8) & 255); $__astroCompiler_M[$t517 + 2] = chr(($t518 >> 16) & 255); $__astroCompiler_M[$t517 + 3] = chr(($t518 >> 24) & 255);
$l6 = 367;
break 7;
} while (false);
$t519 = $l1 + 24; if ($t519 < 0 || $t519 + 4 > $__astroCompiler_N) __oob($t519);
C10427::f10427(($l5 + 392) & 0xFFFFFFFF, $l4, unpack('V', $__astroCompiler_M, $t519)[1]);
$t520 = $l5 + 396; if ($t520 < 0 || $t520 + 8 > $__astroCompiler_N) __oob($t520);
$t521 = $l5 + 240; $t522 = unpack('P', $__astroCompiler_M, $t520)[1]; if ($t521 < 0 || $t521 + 8 > $__astroCompiler_N) __oob($t521);
__st64($__astroCompiler_M, $t521, $t522);
$t523 = $l5 + 404; if ($t523 < 0 || $t523 + 4 > $__astroCompiler_N) __oob($t523);
$t524 = $l5 + 248; $t525 = unpack('V', $__astroCompiler_M, $t523)[1]; if ($t524 < 0 || $t524 + 4 > $__astroCompiler_N) __oob($t524);
$__astroCompiler_M[$t524] = chr($t525 & 255); $__astroCompiler_M[$t524 + 1] = chr(($t525 >> 8) & 255); $__astroCompiler_M[$t524 + 2] = chr(($t525 >> 16) & 255); $__astroCompiler_M[$t524 + 3] = chr(($t525 >> 24) & 255);
do {
$t526 = $l5 + 392; if ($t526 < 0 || $t526 + 4 > $__astroCompiler_N) __oob($t526);
$l3 = unpack('V', $__astroCompiler_M, $t526)[1];
$t527 = ($l3 === 4294967294);
if ($t527) { break 1; }
$t528 = $l5 + 424; if ($t528 < 0 || $t528 + 4 > $__astroCompiler_N) __oob($t528);
$t529 = $l0 + 36; $t530 = unpack('V', $__astroCompiler_M, $t528)[1]; if ($t529 < 0 || $t529 + 4 > $__astroCompiler_N) __oob($t529);
$__astroCompiler_M[$t529] = chr($t530 & 255); $__astroCompiler_M[$t529 + 1] = chr(($t530 >> 8) & 255); $__astroCompiler_M[$t529 + 2] = chr(($t530 >> 16) & 255); $__astroCompiler_M[$t529 + 3] = chr(($t530 >> 24) & 255);
$t531 = $l5 + 416; if ($t531 < 0 || $t531 + 8 > $__astroCompiler_N) __oob($t531);
$t532 = $l0 + 28; $t533 = unpack('P', $__astroCompiler_M, $t531)[1]; if ($t532 < 0 || $t532 + 8 > $__astroCompiler_N) __oob($t532);
__st64($__astroCompiler_M, $t532, $t533);
$t534 = $l5 + 408; if ($t534 < 0 || $t534 + 8 > $__astroCompiler_N) __oob($t534);
$t535 = $l0 + 20; $t536 = unpack('P', $__astroCompiler_M, $t534)[1]; if ($t535 < 0 || $t535 + 8 > $__astroCompiler_N) __oob($t535);
__st64($__astroCompiler_M, $t535, $t536);
$t537 = $l5 + 248; if ($t537 < 0 || $t537 + 4 > $__astroCompiler_N) __oob($t537);
$t538 = $l0 + 16; $t539 = unpack('V', $__astroCompiler_M, $t537)[1]; if ($t538 < 0 || $t538 + 4 > $__astroCompiler_N) __oob($t538);
$__astroCompiler_M[$t538] = chr($t539 & 255); $__astroCompiler_M[$t538 + 1] = chr(($t539 >> 8) & 255); $__astroCompiler_M[$t538 + 2] = chr(($t539 >> 16) & 255); $__astroCompiler_M[$t538 + 3] = chr(($t539 >> 24) & 255);
$t540 = $l5 + 240; if ($t540 < 0 || $t540 + 8 > $__astroCompiler_N) __oob($t540);
$t541 = $l0 + 8; $t542 = unpack('P', $__astroCompiler_M, $t540)[1]; if ($t541 < 0 || $t541 + 8 > $__astroCompiler_N) __oob($t541);
__st64($__astroCompiler_M, $t541, $t542);
$t543 = $l0 + 4; $t544 = $l3; if ($t543 < 0 || $t543 + 4 > $__astroCompiler_N) __oob($t543);
$__astroCompiler_M[$t543] = chr($t544 & 255); $__astroCompiler_M[$t543 + 1] = chr(($t544 >> 8) & 255); $__astroCompiler_M[$t543 + 2] = chr(($t544 >> 16) & 255); $__astroCompiler_M[$t543 + 3] = chr(($t544 >> 24) & 255);
$t545 = $l0; $t546 = 65534; if ($t545 < 0 || $t545 + 2 > $__astroCompiler_N) __oob($t545);
$__astroCompiler_M[$t545] = chr($t546 & 255); $__astroCompiler_M[$t545 + 1] = chr(($t546 >> 8) & 255);
break 9;
} while (false);
$t547 = $l5 + 240; if ($t547 < 0 || $t547 + 8 > $__astroCompiler_N) __oob($t547);
$t548 = $l5 + 68; $t549 = unpack('P', $__astroCompiler_M, $t547)[1]; if ($t548 < 0 || $t548 + 8 > $__astroCompiler_N) __oob($t548);
__st64($__astroCompiler_M, $t548, $t549);
$t550 = $l5 + 248; if ($t550 < 0 || $t550 + 4 > $__astroCompiler_N) __oob($t550);
$t551 = $l5 + 76; $t552 = unpack('V', $__astroCompiler_M, $t550)[1]; if ($t551 < 0 || $t551 + 4 > $__astroCompiler_N) __oob($t551);
$__astroCompiler_M[$t551] = chr($t552 & 255); $__astroCompiler_M[$t551 + 1] = chr(($t552 >> 8) & 255); $__astroCompiler_M[$t551 + 2] = chr(($t552 >> 16) & 255); $__astroCompiler_M[$t551 + 3] = chr(($t552 >> 24) & 255);
$l6 = 365;
break 6;
} while (false);
$l6 = 361;
break 5;
} while (false);
__copy($__astroCompiler_M, ($l0 + 4) & 0xFFFFFFFF, ($l5 + 392) & 0xFFFFFFFF, 36);
$t553 = $l0; $t554 = 65534; if ($t553 < 0 || $t553 + 2 > $__astroCompiler_N) __oob($t553);
$__astroCompiler_M[$t553] = chr($t554 & 255); $__astroCompiler_M[$t553 + 1] = chr(($t554 >> 8) & 255);
break 6;
} while (false);
$t555 = $l1 + 24; if ($t555 < 0 || $t555 + 4 > $__astroCompiler_N) __oob($t555);
C9197::f9197(($l5 + 392) & 0xFFFFFFFF, ($l5 + 56) & 0xFFFFFFFF, $l4, unpack('V', $__astroCompiler_M, $t555)[1], $l5);
do {
$t556 = $l5 + 392; if ($t556 < 0 || $t556 + 2 > $__astroCompiler_N) __oob($t556);
$l6 = (ord($__astroCompiler_M[$t556]) | (ord($__astroCompiler_M[$t556 + 1]) << 8));
$t557 = ($l6 !== 65534);
if ($t557) { break 1; }
$l3 = ($l5 + 242) & 0xFFFFFFFF;
__copy($__astroCompiler_M, $l3, ((($l5 + 392) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, 36);
__copy($__astroCompiler_M, ($l0 + 4) & 0xFFFFFFFF, $l3, 36);
$t558 = $l0; $t559 = 65534; if ($t558 < 0 || $t558 + 2 > $__astroCompiler_N) __oob($t558);
$__astroCompiler_M[$t558] = chr($t559 & 255); $__astroCompiler_M[$t558 + 1] = chr(($t559 >> 8) & 255);
break 6;
} while (false);
__copy($__astroCompiler_M, ($l5 + 240) & 0xFFFFFFFF, (($l5 + 392) & 0xFFFFFFFF) | 2, 38);
__copy($__astroCompiler_M, ((($l5 + 64) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF, ((($l5 + 392) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF, 96);
__copy($__astroCompiler_M, (($l5 + 64) & 0xFFFFFFFF) | 2, ($l5 + 240) & 0xFFFFFFFF, 38);
break 3;
} while (false);
$t560 = $l4 + 5; if ($t560 < 0 || $t560 + 1 > $__astroCompiler_N) __oob($t560);
$l2 = ord($__astroCompiler_M[$t560]);
$t561 = $l4; if ($t561 < 0 || $t561 + 4 > $__astroCompiler_N) __oob($t561);
$l3 = unpack('V', $__astroCompiler_M, $t561)[1];
$t562 = $l3 + 28; if ($t562 < 0 || $t562 + 4 > $__astroCompiler_N) __oob($t562);
$l6 = unpack('V', $__astroCompiler_M, $t562)[1];
$t563 = $l3 + 24; if ($t563 < 0 || $t563 + 4 > $__astroCompiler_N) __oob($t563);
$l7 = unpack('V', $__astroCompiler_M, $t563)[1];
$t564 = $l3 + 20; if ($t564 < 0 || $t564 + 4 > $__astroCompiler_N) __oob($t564);
$l8 = unpack('V', $__astroCompiler_M, $t564)[1];
C9176::f9176(($l5 + 560) & 0xFFFFFFFF, $l4, 1211754, 2);
do {
$t565 = $l5 + 560; if ($t565 < 0 || $t565 + 4 > $__astroCompiler_N) __oob($t565);
$t566 = ((unpack('V', $__astroCompiler_M, $t565)[1]) === 4294967295);
if ($t566) { break 1; }
$t567 = $l4 + 5; $t568 = $l2; if ($t567 < 0 || $t567 + 1 > $__astroCompiler_N) __oob($t567);
$__astroCompiler_M[$t567] = chr($t568 & 255);
$t569 = $l4; if ($t569 < 0 || $t569 + 4 > $__astroCompiler_N) __oob($t569);
$l3 = unpack('V', $__astroCompiler_M, $t569)[1];
$t570 = $l3 + 28; $t571 = $l6; if ($t570 < 0 || $t570 + 4 > $__astroCompiler_N) __oob($t570);
$__astroCompiler_M[$t570] = chr($t571 & 255); $__astroCompiler_M[$t570 + 1] = chr(($t571 >> 8) & 255); $__astroCompiler_M[$t570 + 2] = chr(($t571 >> 16) & 255); $__astroCompiler_M[$t570 + 3] = chr(($t571 >> 24) & 255);
$t572 = $l3 + 24; $t573 = $l7; if ($t572 < 0 || $t572 + 4 > $__astroCompiler_N) __oob($t572);
$__astroCompiler_M[$t572] = chr($t573 & 255); $__astroCompiler_M[$t572 + 1] = chr(($t573 >> 8) & 255); $__astroCompiler_M[$t572 + 2] = chr(($t573 >> 16) & 255); $__astroCompiler_M[$t572 + 3] = chr(($t573 >> 24) & 255);
$t574 = $l3 + 20; $t575 = $l8; if ($t574 < 0 || $t574 + 4 > $__astroCompiler_N) __oob($t574);
$__astroCompiler_M[$t574] = chr($t575 & 255); $__astroCompiler_M[$t574 + 1] = chr(($t575 >> 8) & 255); $__astroCompiler_M[$t574 + 2] = chr(($t575 >> 16) & 255); $__astroCompiler_M[$t574 + 3] = chr(($t575 >> 24) & 255);
} while (false);
$t576 = $l5 + 560; if ($t576 < 0 || $t576 + 4 > $__astroCompiler_N) __oob($t576);
$l3 = unpack('V', $__astroCompiler_M, $t576)[1];
C7422::f7422(($l5 + 560) & 0xFFFFFFFF);
$l2 = 0;
do {
do {
$t577 = ($l3 !== 4294967295);
if ($t577) { break 1; }
C7546::f7546(($l5 + 392) & 0xFFFFFFFF, $l4);
do {
$t578 = $l5 + 392; if ($t578 < 0 || $t578 + 4 > $__astroCompiler_N) __oob($t578);
$l3 = unpack('V', $__astroCompiler_M, $t578)[1];
$t579 = ($l3 === 4294967295);
if ($t579) { break 1; }
$t580 = $l5 + 412; if ($t580 < 0 || $t580 + 4 > $__astroCompiler_N) __oob($t580);
$t581 = $l0 + 28; $t582 = unpack('V', $__astroCompiler_M, $t580)[1]; if ($t581 < 0 || $t581 + 4 > $__astroCompiler_N) __oob($t581);
$__astroCompiler_M[$t581] = chr($t582 & 255); $__astroCompiler_M[$t581 + 1] = chr(($t582 >> 8) & 255); $__astroCompiler_M[$t581 + 2] = chr(($t582 >> 16) & 255); $__astroCompiler_M[$t581 + 3] = chr(($t582 >> 24) & 255);
$t583 = $l5 + 404; if ($t583 < 0 || $t583 + 8 > $__astroCompiler_N) __oob($t583);
$t584 = $l0 + 20; $t585 = unpack('P', $__astroCompiler_M, $t583)[1]; if ($t584 < 0 || $t584 + 8 > $__astroCompiler_N) __oob($t584);
__st64($__astroCompiler_M, $t584, $t585);
$t586 = $l5 + 396; if ($t586 < 0 || $t586 + 8 > $__astroCompiler_N) __oob($t586);
$t587 = $l0 + 12; $t588 = unpack('P', $__astroCompiler_M, $t586)[1]; if ($t587 < 0 || $t587 + 8 > $__astroCompiler_N) __oob($t587);
__st64($__astroCompiler_M, $t587, $t588);
$t589 = $l5 + 416; if ($t589 < 0 || $t589 + 8 > $__astroCompiler_N) __oob($t589);
$t590 = $l0 + 32; $t591 = unpack('P', $__astroCompiler_M, $t589)[1]; if ($t590 < 0 || $t590 + 8 > $__astroCompiler_N) __oob($t590);
__st64($__astroCompiler_M, $t590, $t591);
$t592 = $l0 + 8; $t593 = $l3; if ($t592 < 0 || $t592 + 4 > $__astroCompiler_N) __oob($t592);
$__astroCompiler_M[$t592] = chr($t593 & 255); $__astroCompiler_M[$t592 + 1] = chr(($t593 >> 8) & 255); $__astroCompiler_M[$t592 + 2] = chr(($t593 >> 16) & 255); $__astroCompiler_M[$t592 + 3] = chr(($t593 >> 24) & 255);
$t594 = $l0 + 4; $t595 = 4294967295; if ($t594 < 0 || $t594 + 4 > $__astroCompiler_N) __oob($t594);
$__astroCompiler_M[$t594] = chr($t595 & 255); $__astroCompiler_M[$t594 + 1] = chr(($t595 >> 8) & 255); $__astroCompiler_M[$t594 + 2] = chr(($t595 >> 16) & 255); $__astroCompiler_M[$t594 + 3] = chr(($t595 >> 24) & 255);
$t596 = $l0; $t597 = 65534; if ($t596 < 0 || $t596 + 2 > $__astroCompiler_N) __oob($t596);
$__astroCompiler_M[$t596] = chr($t597 & 255); $__astroCompiler_M[$t596 + 1] = chr(($t597 >> 8) & 255);
break 3;
} while (false);
C9866::f9866(($l5 + 392) & 0xFFFFFFFF, $l4, ($l5 + 328) & 0xFFFFFFFF);
$t598 = $l5 + 396; if ($t598 < 0 || $t598 + 8 > $__astroCompiler_N) __oob($t598);
$t599 = $l5 + 64; $t600 = unpack('P', $__astroCompiler_M, $t598)[1]; if ($t599 < 0 || $t599 + 8 > $__astroCompiler_N) __oob($t599);
__st64($__astroCompiler_M, $t599, $t600);
$t601 = $l5 + 404; if ($t601 < 0 || $t601 + 8 > $__astroCompiler_N) __oob($t601);
$t602 = $l5 + 72; $t603 = unpack('P', $__astroCompiler_M, $t601)[1]; if ($t602 < 0 || $t602 + 8 > $__astroCompiler_N) __oob($t602);
__st64($__astroCompiler_M, $t602, $t603);
$t604 = $l5 + 412; if ($t604 < 0 || $t604 + 8 > $__astroCompiler_N) __oob($t604);
$t605 = $l5 + 80; $t606 = unpack('P', $__astroCompiler_M, $t604)[1]; if ($t605 < 0 || $t605 + 8 > $__astroCompiler_N) __oob($t605);
__st64($__astroCompiler_M, $t605, $t606);
do {
$t607 = $l5 + 392; if ($t607 < 0 || $t607 + 4 > $__astroCompiler_N) __oob($t607);
$l3 = unpack('V', $__astroCompiler_M, $t607)[1];
$t608 = ($l3 === 4294967294);
if ($t608) { break 1; }
$t609 = $l5 + 420; if ($t609 < 0 || $t609 + 8 > $__astroCompiler_N) __oob($t609);
$l12 = unpack('P', $__astroCompiler_M, $t609)[1];
$t610 = $l5 + 80; if ($t610 < 0 || $t610 + 8 > $__astroCompiler_N) __oob($t610);
$t611 = $l0 + 24; $t612 = unpack('P', $__astroCompiler_M, $t610)[1]; if ($t611 < 0 || $t611 + 8 > $__astroCompiler_N) __oob($t611);
__st64($__astroCompiler_M, $t611, $t612);
$t613 = $l5 + 72; if ($t613 < 0 || $t613 + 8 > $__astroCompiler_N) __oob($t613);
$t614 = $l0 + 16; $t615 = unpack('P', $__astroCompiler_M, $t613)[1]; if ($t614 < 0 || $t614 + 8 > $__astroCompiler_N) __oob($t614);
__st64($__astroCompiler_M, $t614, $t615);
$t616 = $l5 + 64; if ($t616 < 0 || $t616 + 8 > $__astroCompiler_N) __oob($t616);
$t617 = $l0 + 8; $t618 = unpack('P', $__astroCompiler_M, $t616)[1]; if ($t617 < 0 || $t617 + 8 > $__astroCompiler_N) __oob($t617);
__st64($__astroCompiler_M, $t617, $t618);
$t619 = $l0 + 32; $t620 = $l12; if ($t619 < 0 || $t619 + 8 > $__astroCompiler_N) __oob($t619);
__st64($__astroCompiler_M, $t619, $t620);
$t621 = $l0 + 4; $t622 = $l3; if ($t621 < 0 || $t621 + 4 > $__astroCompiler_N) __oob($t621);
$__astroCompiler_M[$t621] = chr($t622 & 255); $__astroCompiler_M[$t621 + 1] = chr(($t622 >> 8) & 255); $__astroCompiler_M[$t621 + 2] = chr(($t622 >> 16) & 255); $__astroCompiler_M[$t621 + 3] = chr(($t622 >> 24) & 255);
$t623 = $l0; $t624 = 65534; if ($t623 < 0 || $t623 + 2 > $__astroCompiler_N) __oob($t623);
$__astroCompiler_M[$t623] = chr($t624 & 255); $__astroCompiler_M[$t623 + 1] = chr(($t624 >> 8) & 255);
break 3;
} while (false);
$t625 = $l5 + 64; if ($t625 < 0 || $t625 + 8 > $__astroCompiler_N) __oob($t625);
$t626 = $l5 + 368; $t627 = unpack('P', $__astroCompiler_M, $t625)[1]; if ($t626 < 0 || $t626 + 8 > $__astroCompiler_N) __oob($t626);
__st64($__astroCompiler_M, $t626, $t627);
$t628 = $l5 + 72; if ($t628 < 0 || $t628 + 8 > $__astroCompiler_N) __oob($t628);
$t629 = $l5 + 376; $t630 = unpack('P', $__astroCompiler_M, $t628)[1]; if ($t629 < 0 || $t629 + 8 > $__astroCompiler_N) __oob($t629);
__st64($__astroCompiler_M, $t629, $t630);
$t631 = $l5 + 80; if ($t631 < 0 || $t631 + 8 > $__astroCompiler_N) __oob($t631);
$t632 = $l5 + 384; $t633 = unpack('P', $__astroCompiler_M, $t631)[1]; if ($t632 < 0 || $t632 + 8 > $__astroCompiler_N) __oob($t632);
__st64($__astroCompiler_M, $t632, $t633);
$l2 = 1;
} while (false);
$t634 = $l5 + 264; if ($t634 < 0 || $t634 + 4 > $__astroCompiler_N) __oob($t634);
$t635 = $l5 + 92; $t636 = unpack('V', $__astroCompiler_M, $t634)[1]; if ($t635 < 0 || $t635 + 4 > $__astroCompiler_N) __oob($t635);
$__astroCompiler_M[$t635] = chr($t636 & 255); $__astroCompiler_M[$t635 + 1] = chr(($t636 >> 8) & 255); $__astroCompiler_M[$t635 + 2] = chr(($t636 >> 16) & 255); $__astroCompiler_M[$t635 + 3] = chr(($t636 >> 24) & 255);
$t637 = $l5 + 256; if ($t637 < 0 || $t637 + 8 > $__astroCompiler_N) __oob($t637);
$t638 = $l5 + 84; $t639 = unpack('P', $__astroCompiler_M, $t637)[1]; if ($t638 < 0 || $t638 + 8 > $__astroCompiler_N) __oob($t638);
__st64($__astroCompiler_M, $t638, $t639);
$t640 = $l5 + 248; if ($t640 < 0 || $t640 + 8 > $__astroCompiler_N) __oob($t640);
$t641 = $l5 + 76; $t642 = unpack('P', $__astroCompiler_M, $t640)[1]; if ($t641 < 0 || $t641 + 8 > $__astroCompiler_N) __oob($t641);
__st64($__astroCompiler_M, $t641, $t642);
$t643 = $l5 + 240; if ($t643 < 0 || $t643 + 8 > $__astroCompiler_N) __oob($t643);
$t644 = $l5 + 68; $t645 = unpack('P', $__astroCompiler_M, $t643)[1]; if ($t644 < 0 || $t644 + 8 > $__astroCompiler_N) __oob($t644);
__st64($__astroCompiler_M, $t644, $t645);
$t646 = $l5 + 96; $t647 = $l2; if ($t646 < 0 || $t646 + 4 > $__astroCompiler_N) __oob($t646);
$__astroCompiler_M[$t646] = chr($t647 & 255); $__astroCompiler_M[$t646 + 1] = chr(($t647 >> 8) & 255); $__astroCompiler_M[$t646 + 2] = chr(($t647 >> 16) & 255); $__astroCompiler_M[$t646 + 3] = chr(($t647 >> 24) & 255);
$t648 = $l5 + 368; if ($t648 < 0 || $t648 + 8 > $__astroCompiler_N) __oob($t648);
$t649 = $l5 + 100; $t650 = unpack('P', $__astroCompiler_M, $t648)[1]; if ($t649 < 0 || $t649 + 8 > $__astroCompiler_N) __oob($t649);
__st64($__astroCompiler_M, $t649, $t650);
$t651 = $l5 + 376; if ($t651 < 0 || $t651 + 8 > $__astroCompiler_N) __oob($t651);
$t652 = $l5 + 108; $t653 = unpack('P', $__astroCompiler_M, $t651)[1]; if ($t652 < 0 || $t652 + 8 > $__astroCompiler_N) __oob($t652);
__st64($__astroCompiler_M, $t652, $t653);
$t654 = $l5 + 384; if ($t654 < 0 || $t654 + 8 > $__astroCompiler_N) __oob($t654);
$t655 = $l5 + 116; $t656 = unpack('P', $__astroCompiler_M, $t654)[1]; if ($t655 < 0 || $t655 + 8 > $__astroCompiler_N) __oob($t655);
__st64($__astroCompiler_M, $t655, $t656);
$l6 = 381;
break 3;
} while (false);
C9274::f9274(($l5 + 240) & 0xFFFFFFFF);
break 4;
} while (false);
$l6 = $l2;
$l7 = $l3;
do {
$t657 = ($l3 !== 4294967295);
if ($t657) { break 1; }
$t658 = $l2 + 8; if ($t658 < 0 || $t658 + 4 > $__astroCompiler_N) __oob($t658);
$l7 = unpack('V', $__astroCompiler_M, $t658)[1];
$t659 = $l2 + 4; if ($t659 < 0 || $t659 + 4 > $__astroCompiler_N) __oob($t659);
$l6 = unpack('V', $__astroCompiler_M, $t659)[1];
} while (false);
do {
do {
$t660 = C10875::f10875($l6, $l7, 1206403, 8);
$t661 = ($t660 === 0);
if ($t661) { break 1; }
$l2 = 2;
break 2;
} while (false);
$l6 = $l2;
$l7 = $l3;
do {
$t662 = ($l3 !== 4294967295);
if ($t662) { break 1; }
$t663 = $l2 + 8; if ($t663 < 0 || $t663 + 4 > $__astroCompiler_N) __oob($t663);
$l7 = unpack('V', $__astroCompiler_M, $t663)[1];
$t664 = $l2 + 4; if ($t664 < 0 || $t664 + 4 > $__astroCompiler_N) __oob($t664);
$l6 = unpack('V', $__astroCompiler_M, $t664)[1];
} while (false);
do {
$t665 = C10875::f10875($l6, $l7, 1206411, 5);
$t666 = ($t665 === 0);
if ($t666) { break 1; }
$l2 = 4;
break 2;
} while (false);
$l6 = $l2;
$l7 = $l3;
do {
$t667 = ($l3 !== 4294967295);
if ($t667) { break 1; }
$t668 = $l2 + 8; if ($t668 < 0 || $t668 + 4 > $__astroCompiler_N) __oob($t668);
$l7 = unpack('V', $__astroCompiler_M, $t668)[1];
$t669 = $l2 + 4; if ($t669 < 0 || $t669 + 4 > $__astroCompiler_N) __oob($t669);
$l6 = unpack('V', $__astroCompiler_M, $t669)[1];
} while (false);
do {
$t670 = C10875::f10875($l6, $l7, 1206420, 3);
$t671 = ($t670 === 0);
if ($t671) { break 1; }
$l2 = 16;
break 2;
} while (false);
do {
$t672 = ($l3 !== 4294967295);
if ($t672) { break 1; }
$t673 = $l2 + 8; if ($t673 < 0 || $t673 + 4 > $__astroCompiler_N) __oob($t673);
$l3 = unpack('V', $__astroCompiler_M, $t673)[1];
$t674 = $l2 + 4; if ($t674 < 0 || $t674 + 4 > $__astroCompiler_N) __oob($t674);
$l2 = unpack('V', $__astroCompiler_M, $t674)[1];
} while (false);
$t675 = C10875::f10875($l2, $l3, 1206416, 4);
$l2 = ($t675) ? 8 : 1;
} while (false);
$t676 = $l4 + 5; if ($t676 < 0 || $t676 + 1 > $__astroCompiler_N) __oob($t676);
$l6 = ord($__astroCompiler_M[$t676]);
$t677 = $l4; if ($t677 < 0 || $t677 + 4 > $__astroCompiler_N) __oob($t677);
$l3 = unpack('V', $__astroCompiler_M, $t677)[1];
$t678 = $l3 + 28; if ($t678 < 0 || $t678 + 4 > $__astroCompiler_N) __oob($t678);
$l7 = unpack('V', $__astroCompiler_M, $t678)[1];
$t679 = $l3 + 24; if ($t679 < 0 || $t679 + 4 > $__astroCompiler_N) __oob($t679);
$l8 = unpack('V', $__astroCompiler_M, $t679)[1];
$t680 = $l3 + 20; if ($t680 < 0 || $t680 + 4 > $__astroCompiler_N) __oob($t680);
$l3 = unpack('V', $__astroCompiler_M, $t680)[1];
C10940::f10940(($l5 + 392) & 0xFFFFFFFF, $l4);
do {
$t681 = $l5 + 392; if ($t681 < 0 || $t681 + 4 > $__astroCompiler_N) __oob($t681);
$l9 = unpack('V', $__astroCompiler_M, $t681)[1];
$t682 = ($l9 === 4294967294);
if ($t682) { break 1; }
$t683 = $l4 + 5; $t684 = $l6; if ($t683 < 0 || $t683 + 1 > $__astroCompiler_N) __oob($t683);
$__astroCompiler_M[$t683] = chr($t684 & 255);
$t685 = $l4; if ($t685 < 0 || $t685 + 4 > $__astroCompiler_N) __oob($t685);
$l2 = unpack('V', $__astroCompiler_M, $t685)[1];
$t686 = $l2 + 28; $t687 = $l7; if ($t686 < 0 || $t686 + 4 > $__astroCompiler_N) __oob($t686);
$__astroCompiler_M[$t686] = chr($t687 & 255); $__astroCompiler_M[$t686 + 1] = chr(($t687 >> 8) & 255); $__astroCompiler_M[$t686 + 2] = chr(($t687 >> 16) & 255); $__astroCompiler_M[$t686 + 3] = chr(($t687 >> 24) & 255);
$t688 = $l2 + 24; $t689 = $l8; if ($t688 < 0 || $t688 + 4 > $__astroCompiler_N) __oob($t688);
$__astroCompiler_M[$t688] = chr($t689 & 255); $__astroCompiler_M[$t688 + 1] = chr(($t689 >> 8) & 255); $__astroCompiler_M[$t688 + 2] = chr(($t689 >> 16) & 255); $__astroCompiler_M[$t688 + 3] = chr(($t689 >> 24) & 255);
$t690 = $l2 + 20; $t691 = $l3; if ($t690 < 0 || $t690 + 4 > $__astroCompiler_N) __oob($t690);
$__astroCompiler_M[$t690] = chr($t691 & 255); $__astroCompiler_M[$t690 + 1] = chr(($t691 >> 8) & 255); $__astroCompiler_M[$t690 + 2] = chr(($t691 >> 16) & 255); $__astroCompiler_M[$t690 + 3] = chr(($t691 >> 24) & 255);
$t692 = $l5 + 396; if ($t692 < 0 || $t692 + 8 > $__astroCompiler_N) __oob($t692);
$l12 = unpack('P', $__astroCompiler_M, $t692)[1];
$t693 = $l5 + 328; $t694 = $l12; if ($t693 < 0 || $t693 + 8 > $__astroCompiler_N) __oob($t693);
__st64($__astroCompiler_M, $t693, $t694);
$t695 = $l5 + 404; if ($t695 < 0 || $t695 + 4 > $__astroCompiler_N) __oob($t695);
$l3 = unpack('V', $__astroCompiler_M, $t695)[1];
$t696 = $l5 + 336; $t697 = $l3; if ($t696 < 0 || $t696 + 4 > $__astroCompiler_N) __oob($t696);
$__astroCompiler_M[$t696] = chr($t697 & 255); $__astroCompiler_M[$t696 + 1] = chr(($t697 >> 8) & 255); $__astroCompiler_M[$t696 + 2] = chr(($t697 >> 16) & 255); $__astroCompiler_M[$t696 + 3] = chr(($t697 >> 24) & 255);
$t698 = $l5 + 408; if ($t698 < 0 || $t698 + 8 > $__astroCompiler_N) __oob($t698);
$t699 = $l5 + 240; $t700 = unpack('P', $__astroCompiler_M, $t698)[1]; if ($t699 < 0 || $t699 + 8 > $__astroCompiler_N) __oob($t699);
__st64($__astroCompiler_M, $t699, $t700);
$t701 = $l5 + 416; if ($t701 < 0 || $t701 + 8 > $__astroCompiler_N) __oob($t701);
$t702 = $l5 + 248; $t703 = unpack('P', $__astroCompiler_M, $t701)[1]; if ($t702 < 0 || $t702 + 8 > $__astroCompiler_N) __oob($t702);
__st64($__astroCompiler_M, $t702, $t703);
$t704 = $l5 + 424; if ($t704 < 0 || $t704 + 4 > $__astroCompiler_N) __oob($t704);
$t705 = $l5 + 256; $t706 = unpack('V', $__astroCompiler_M, $t704)[1]; if ($t705 < 0 || $t705 + 4 > $__astroCompiler_N) __oob($t705);
$__astroCompiler_M[$t705] = chr($t706 & 255); $__astroCompiler_M[$t705 + 1] = chr(($t706 >> 8) & 255); $__astroCompiler_M[$t705 + 2] = chr(($t706 >> 16) & 255); $__astroCompiler_M[$t705 + 3] = chr(($t706 >> 24) & 255);
$t707 = $l5 + 224; $t708 = $l12; if ($t707 < 0 || $t707 + 8 > $__astroCompiler_N) __oob($t707);
__st64($__astroCompiler_M, $t707, $t708);
$t709 = $l5 + 232; $t710 = $l3; if ($t709 < 0 || $t709 + 4 > $__astroCompiler_N) __oob($t709);
$__astroCompiler_M[$t709] = chr($t710 & 255); $__astroCompiler_M[$t709 + 1] = chr(($t710 >> 8) & 255); $__astroCompiler_M[$t709 + 2] = chr(($t710 >> 16) & 255); $__astroCompiler_M[$t709 + 3] = chr(($t710 >> 24) & 255);
$t711 = $l5 + 240; if ($t711 < 0 || $t711 + 8 > $__astroCompiler_N) __oob($t711);
$t712 = $l0 + 20; $t713 = unpack('P', $__astroCompiler_M, $t711)[1]; if ($t712 < 0 || $t712 + 8 > $__astroCompiler_N) __oob($t712);
__st64($__astroCompiler_M, $t712, $t713);
$t714 = $l5 + 248; if ($t714 < 0 || $t714 + 8 > $__astroCompiler_N) __oob($t714);
$t715 = $l0 + 28; $t716 = unpack('P', $__astroCompiler_M, $t714)[1]; if ($t715 < 0 || $t715 + 8 > $__astroCompiler_N) __oob($t715);
__st64($__astroCompiler_M, $t715, $t716);
$t717 = $l5 + 256; if ($t717 < 0 || $t717 + 4 > $__astroCompiler_N) __oob($t717);
$t718 = $l0 + 36; $t719 = unpack('V', $__astroCompiler_M, $t717)[1]; if ($t718 < 0 || $t718 + 4 > $__astroCompiler_N) __oob($t718);
$__astroCompiler_M[$t718] = chr($t719 & 255); $__astroCompiler_M[$t718 + 1] = chr(($t719 >> 8) & 255); $__astroCompiler_M[$t718 + 2] = chr(($t719 >> 16) & 255); $__astroCompiler_M[$t718 + 3] = chr(($t719 >> 24) & 255);
$t720 = $l0 + 4; $t721 = $l9; if ($t720 < 0 || $t720 + 4 > $__astroCompiler_N) __oob($t720);
$__astroCompiler_M[$t720] = chr($t721 & 255); $__astroCompiler_M[$t720 + 1] = chr(($t721 >> 8) & 255); $__astroCompiler_M[$t720 + 2] = chr(($t721 >> 16) & 255); $__astroCompiler_M[$t720 + 3] = chr(($t721 >> 24) & 255);
$t722 = $l0; $t723 = 65534; if ($t722 < 0 || $t722 + 2 > $__astroCompiler_N) __oob($t722);
$__astroCompiler_M[$t722] = chr($t723 & 255); $__astroCompiler_M[$t722 + 1] = chr(($t723 >> 8) & 255);
$t724 = $l5 + 232; if ($t724 < 0 || $t724 + 4 > $__astroCompiler_N) __oob($t724);
$t725 = $l0 + 16; $t726 = unpack('V', $__astroCompiler_M, $t724)[1]; if ($t725 < 0 || $t725 + 4 > $__astroCompiler_N) __oob($t725);
$__astroCompiler_M[$t725] = chr($t726 & 255); $__astroCompiler_M[$t725 + 1] = chr(($t726 >> 8) & 255); $__astroCompiler_M[$t725 + 2] = chr(($t726 >> 16) & 255); $__astroCompiler_M[$t725 + 3] = chr(($t726 >> 24) & 255);
$t727 = $l5 + 224; if ($t727 < 0 || $t727 + 8 > $__astroCompiler_N) __oob($t727);
$t728 = $l0 + 8; $t729 = unpack('P', $__astroCompiler_M, $t727)[1]; if ($t728 < 0 || $t728 + 8 > $__astroCompiler_N) __oob($t728);
__st64($__astroCompiler_M, $t728, $t729);
break 4;
} while (false);
$t730 = $l5 + 396; if ($t730 < 0 || $t730 + 8 > $__astroCompiler_N) __oob($t730);
$t731 = $l5 + 68; $t732 = unpack('P', $__astroCompiler_M, $t730)[1]; if ($t731 < 0 || $t731 + 8 > $__astroCompiler_N) __oob($t731);
__st64($__astroCompiler_M, $t731, $t732);
$t733 = $l5 + 404; if ($t733 < 0 || $t733 + 4 > $__astroCompiler_N) __oob($t733);
$t734 = $l5 + 76; $t735 = unpack('V', $__astroCompiler_M, $t733)[1]; if ($t734 < 0 || $t734 + 4 > $__astroCompiler_N) __oob($t734);
$__astroCompiler_M[$t734] = chr($t735 & 255); $__astroCompiler_M[$t734 + 1] = chr(($t735 >> 8) & 255); $__astroCompiler_M[$t734 + 2] = chr(($t735 >> 16) & 255); $__astroCompiler_M[$t734 + 3] = chr(($t735 >> 24) & 255);
$t736 = $l5 + 80; $t737 = $l2; if ($t736 < 0 || $t736 + 1 > $__astroCompiler_N) __oob($t736);
$__astroCompiler_M[$t736] = chr($t737 & 255);
$l6 = 369;
} while (false);
$t738 = $l5 + 64; $t739 = $l6; if ($t738 < 0 || $t738 + 2 > $__astroCompiler_N) __oob($t738);
$__astroCompiler_M[$t738] = chr($t739 & 255); $__astroCompiler_M[$t738 + 1] = chr(($t739 >> 8) & 255);
} while (false);
do {
$t740 = $l1 + 36; if ($t740 < 0 || $t740 + 1 > $__astroCompiler_N) __oob($t740);
$t741 = ((ord($__astroCompiler_M[$t740])) === 0);
if ($t741) { break 1; }
$t742 = ((((1 << (((((__s32((__s16_32($l6 & 65535))) > __s32(360))) ? (($l6 + 4294966935) & 0xFFFFFFFF) : 18) & 65535) & 31)) & 0xFFFFFFFF) & 2309039) === 0);
if ($t742) { break 1; }
C7514::f7514(($l5 + 16) & 0xFFFFFFFF, ($l5 + 56) & 0xFFFFFFFF);
$t743 = $l5 + 16; if ($t743 < 0 || $t743 + 8 > $__astroCompiler_N) __oob($t743);
$l12 = unpack('P', $__astroCompiler_M, $t743)[1];
C7511::f7511(($l5 + 8) & 0xFFFFFFFF, $l4);
$t744 = $l5 + 8; if ($t744 < 0 || $t744 + 8 > $__astroCompiler_N) __oob($t744);
$t745 = $l0 + 32; $t746 = unpack('P', $__astroCompiler_M, $t744)[1]; if ($t745 < 0 || $t745 + 8 > $__astroCompiler_N) __oob($t745);
__st64($__astroCompiler_M, $t745, $t746);
$t747 = $l0 + 12; $t748 = $l12; if ($t747 < 0 || $t747 + 8 > $__astroCompiler_N) __oob($t747);
__st64($__astroCompiler_M, $t747, $t748);
$t749 = $l0 + 4; $t750 = 150323855359; if ($t749 < 0 || $t749 + 8 > $__astroCompiler_N) __oob($t749);
__st64($__astroCompiler_M, $t749, $t750);
$t751 = $l0; $t752 = 65534; if ($t751 < 0 || $t751 + 2 > $__astroCompiler_N) __oob($t751);
$__astroCompiler_M[$t751] = chr($t752 & 255); $__astroCompiler_M[$t751 + 1] = chr(($t752 >> 8) & 255);
C9496::f9496(($l5 + 64) & 0xFFFFFFFF);
break 2;
} while (false);
__copy($__astroCompiler_M, $l0, ($l5 + 64) & 0xFFFFFFFF, 136);
} while (false);
C305::f305(($l5 + 56) & 0xFFFFFFFF);
$__astroCompiler_G0 = ($l5 + 592) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
