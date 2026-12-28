<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10271 {
public static function f10271($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C8716::f8716($l3, $l1, $l2);
do {
do {
$t0 = $l3; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l4 === 4294967294);
if ($t1) { break 1; }
$t2 = $l3 + 28; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l0 + 28; $t4 = unpack('V', $__astroCompiler_M, $t2)[1]; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l3 + 20; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$t6 = $l0 + 20; $t7 = unpack('P', $__astroCompiler_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$t8 = $l3 + 12; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$t9 = $l0 + 12; $t10 = unpack('P', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
$t11 = $l3 + 4; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$t12 = $l0 + 4; $t13 = unpack('P', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
break 2;
} while (false);
$t14 = $l3 + 20; $t15 = 0; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l3 + 12; $t17 = 210453397556; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
__st64($__astroCompiler_M, $t16, $t17);
$t18 = $l3 + 4; $t19 = 49; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
__st64($__astroCompiler_M, $t18, $t19);
$t20 = $l3; $t21 = 52; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$l5 = ($l1 + 20) & 0xFFFFFFFF;
$t22 = C10272::f10272($l5, $l3);
$l4 = $t22;
C9323::f9323($l3);
do {
do {
$t23 = $l4;
if ($t23) { break 1; }
$t24 = $l3 + 8; $t25 = 4294967295; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l3; $t27 = 4294967295; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = C10273::f10273(($l1 + 44) & 0xFFFFFFFF, $l3);
$l4 = $t28;
C9292::f9292($l3);
$t29 = ($l4 === 0);
if ($t29) { break 2; }
} while (false);
C7486::f7486($l3, $l2, 32);
do {
$t30 = $l3; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l4 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = ($l4 === 4294967294);
if ($t31) { break 1; }
$t32 = $l3 + 28; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = $l0 + 28; $t34 = unpack('V', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l3 + 20; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
$t36 = $l0 + 20; $t37 = unpack('P', $__astroCompiler_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
__st64($__astroCompiler_M, $t36, $t37);
$t38 = $l3 + 12; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
$t39 = $l0 + 12; $t40 = unpack('P', $__astroCompiler_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
__st64($__astroCompiler_M, $t39, $t40);
$t41 = $l3 + 4; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
$t42 = $l0 + 4; $t43 = unpack('P', $__astroCompiler_M, $t41)[1]; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
__st64($__astroCompiler_M, $t42, $t43);
break 3;
} while (false);
C8790::f8790($l3, $l5, $l2);
do {
$t44 = $l3; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l4 = unpack('V', $__astroCompiler_M, $t44)[1];
$t45 = ($l4 === 4294967294);
if ($t45) { break 1; }
$t46 = $l3 + 28; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$t47 = $l0 + 28; $t48 = unpack('V', $__astroCompiler_M, $t46)[1]; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l3 + 20; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
$t50 = $l0 + 20; $t51 = unpack('P', $__astroCompiler_M, $t49)[1]; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
__st64($__astroCompiler_M, $t50, $t51);
$t52 = $l3 + 12; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
$t53 = $l0 + 12; $t54 = unpack('P', $__astroCompiler_M, $t52)[1]; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
__st64($__astroCompiler_M, $t53, $t54);
$t55 = $l3 + 4; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
$t56 = $l0 + 4; $t57 = unpack('P', $__astroCompiler_M, $t55)[1]; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
__st64($__astroCompiler_M, $t56, $t57);
break 3;
} while (false);
$t58 = $l3 + 8; $t59 = 4294967295; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l3; $t61 = 4294967295; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$l5 = ($l1 + 44) & 0xFFFFFFFF;
$t62 = C10273::f10273($l5, $l3);
$l4 = $t62;
C9292::f9292($l3);
$t63 = ($l4 === 0);
if ($t63) { break 1; }
C7476::f7476($l3, $l2, 47, 1);
do {
$t64 = $l3; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$l4 = unpack('V', $__astroCompiler_M, $t64)[1];
$t65 = ($l4 === 4294967294);
if ($t65) { break 1; }
$t66 = $l3 + 28; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$t67 = $l0 + 28; $t68 = unpack('V', $__astroCompiler_M, $t66)[1]; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255); $__astroCompiler_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroCompiler_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroCompiler_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l3 + 20; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
$t70 = $l0 + 20; $t71 = unpack('P', $__astroCompiler_M, $t69)[1]; if ($t70 < 0 || $t70 + 8 > $__astroCompiler_N) __oob($t70);
__st64($__astroCompiler_M, $t70, $t71);
$t72 = $l3 + 12; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
$t73 = $l0 + 12; $t74 = unpack('P', $__astroCompiler_M, $t72)[1]; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
__st64($__astroCompiler_M, $t73, $t74);
$t75 = $l3 + 4; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
$t76 = $l0 + 4; $t77 = unpack('P', $__astroCompiler_M, $t75)[1]; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
__st64($__astroCompiler_M, $t76, $t77);
break 3;
} while (false);
C10100::f10100($l3, $l5, $l2);
$t78 = $l3; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$l4 = unpack('V', $__astroCompiler_M, $t78)[1];
$t79 = ($l4 === 4294967294);
if ($t79) { break 1; }
$t80 = $l3 + 28; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$t81 = $l0 + 28; $t82 = unpack('V', $__astroCompiler_M, $t80)[1]; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255); $__astroCompiler_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroCompiler_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroCompiler_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l3 + 20; if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
$t84 = $l0 + 20; $t85 = unpack('P', $__astroCompiler_M, $t83)[1]; if ($t84 < 0 || $t84 + 8 > $__astroCompiler_N) __oob($t84);
__st64($__astroCompiler_M, $t84, $t85);
$t86 = $l3 + 12; if ($t86 < 0 || $t86 + 8 > $__astroCompiler_N) __oob($t86);
$t87 = $l0 + 12; $t88 = unpack('P', $__astroCompiler_M, $t86)[1]; if ($t87 < 0 || $t87 + 8 > $__astroCompiler_N) __oob($t87);
__st64($__astroCompiler_M, $t87, $t88);
$t89 = $l3 + 4; if ($t89 < 0 || $t89 + 8 > $__astroCompiler_N) __oob($t89);
$t90 = $l0 + 4; $t91 = unpack('P', $__astroCompiler_M, $t89)[1]; if ($t90 < 0 || $t90 + 8 > $__astroCompiler_N) __oob($t90);
__st64($__astroCompiler_M, $t90, $t91);
break 2;
} while (false);
do {
$t92 = $l1 + 60; if ($t92 < 0 || $t92 + 1 > $__astroCompiler_N) __oob($t92);
$t93 = $l1 + 61; if ($t93 < 0 || $t93 + 1 > $__astroCompiler_N) __oob($t93);
$t94 = (((ord($__astroCompiler_M[$t92])) | (ord($__astroCompiler_M[$t93]))) === 0);
if ($t94) { break 1; }
C7486::f7486($l3, $l2, 32);
do {
$t95 = $l3; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$l4 = unpack('V', $__astroCompiler_M, $t95)[1];
$t96 = ($l4 === 4294967294);
if ($t96) { break 1; }
$t97 = $l3 + 28; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$t98 = $l0 + 28; $t99 = unpack('V', $__astroCompiler_M, $t97)[1]; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$__astroCompiler_M[$t98] = chr($t99 & 255); $__astroCompiler_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroCompiler_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroCompiler_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$t100 = $l3 + 20; if ($t100 < 0 || $t100 + 8 > $__astroCompiler_N) __oob($t100);
$t101 = $l0 + 20; $t102 = unpack('P', $__astroCompiler_M, $t100)[1]; if ($t101 < 0 || $t101 + 8 > $__astroCompiler_N) __oob($t101);
__st64($__astroCompiler_M, $t101, $t102);
$t103 = $l3 + 12; if ($t103 < 0 || $t103 + 8 > $__astroCompiler_N) __oob($t103);
$t104 = $l0 + 12; $t105 = unpack('P', $__astroCompiler_M, $t103)[1]; if ($t104 < 0 || $t104 + 8 > $__astroCompiler_N) __oob($t104);
__st64($__astroCompiler_M, $t104, $t105);
$t106 = $l3 + 4; if ($t106 < 0 || $t106 + 8 > $__astroCompiler_N) __oob($t106);
$t107 = $l0 + 4; $t108 = unpack('P', $__astroCompiler_M, $t106)[1]; if ($t107 < 0 || $t107 + 8 > $__astroCompiler_N) __oob($t107);
__st64($__astroCompiler_M, $t107, $t108);
break 3;
} while (false);
C10235::f10235($l3, ($l1 + 60) & 0xFFFFFFFF, $l2);
$t109 = $l3; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$l4 = unpack('V', $__astroCompiler_M, $t109)[1];
$t110 = ($l4 === 4294967294);
if ($t110) { break 1; }
$t111 = $l3 + 28; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$t112 = $l0 + 28; $t113 = unpack('V', $__astroCompiler_M, $t111)[1]; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$__astroCompiler_M[$t112] = chr($t113 & 255); $__astroCompiler_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroCompiler_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroCompiler_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l3 + 20; if ($t114 < 0 || $t114 + 8 > $__astroCompiler_N) __oob($t114);
$t115 = $l0 + 20; $t116 = unpack('P', $__astroCompiler_M, $t114)[1]; if ($t115 < 0 || $t115 + 8 > $__astroCompiler_N) __oob($t115);
__st64($__astroCompiler_M, $t115, $t116);
$t117 = $l3 + 12; if ($t117 < 0 || $t117 + 8 > $__astroCompiler_N) __oob($t117);
$t118 = $l0 + 12; $t119 = unpack('P', $__astroCompiler_M, $t117)[1]; if ($t118 < 0 || $t118 + 8 > $__astroCompiler_N) __oob($t118);
__st64($__astroCompiler_M, $t118, $t119);
$t120 = $l3 + 4; if ($t120 < 0 || $t120 + 8 > $__astroCompiler_N) __oob($t120);
$t121 = $l0 + 4; $t122 = unpack('P', $__astroCompiler_M, $t120)[1]; if ($t121 < 0 || $t121 + 8 > $__astroCompiler_N) __oob($t121);
__st64($__astroCompiler_M, $t121, $t122);
break 2;
} while (false);
do {
do {
$t123 = $l1 + 64; if ($t123 < 0 || $t123 + 1 > $__astroCompiler_N) __oob($t123);
$l5 = ord($__astroCompiler_M[$t123]);
$t124 = $l5;
if ($t124) { break 1; }
$t125 = $l3; $t126 = 0; if ($t125 < 0 || $t125 + 1 > $__astroCompiler_N) __oob($t125);
$__astroCompiler_M[$t125] = chr($t126 & 255);
$t127 = C10274::f10274(($l1 + 65) & 0xFFFFFFFF, $l3);
$t128 = ($t127 === 0);
if ($t128) { break 2; }
} while (false);
C7486::f7486($l3, $l2, 32);
do {
$t129 = $l3; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
$l4 = unpack('V', $__astroCompiler_M, $t129)[1];
$t130 = ($l4 === 4294967294);
if ($t130) { break 1; }
$t131 = $l3 + 28; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$t132 = $l0 + 28; $t133 = unpack('V', $__astroCompiler_M, $t131)[1]; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$__astroCompiler_M[$t132] = chr($t133 & 255); $__astroCompiler_M[$t132 + 1] = chr(($t133 >> 8) & 255); $__astroCompiler_M[$t132 + 2] = chr(($t133 >> 16) & 255); $__astroCompiler_M[$t132 + 3] = chr(($t133 >> 24) & 255);
$t134 = $l3 + 20; if ($t134 < 0 || $t134 + 8 > $__astroCompiler_N) __oob($t134);
$t135 = $l0 + 20; $t136 = unpack('P', $__astroCompiler_M, $t134)[1]; if ($t135 < 0 || $t135 + 8 > $__astroCompiler_N) __oob($t135);
__st64($__astroCompiler_M, $t135, $t136);
$t137 = $l3 + 12; if ($t137 < 0 || $t137 + 8 > $__astroCompiler_N) __oob($t137);
$t138 = $l0 + 12; $t139 = unpack('P', $__astroCompiler_M, $t137)[1]; if ($t138 < 0 || $t138 + 8 > $__astroCompiler_N) __oob($t138);
__st64($__astroCompiler_M, $t138, $t139);
$t140 = $l3 + 4; if ($t140 < 0 || $t140 + 8 > $__astroCompiler_N) __oob($t140);
$t141 = $l0 + 4; $t142 = unpack('P', $__astroCompiler_M, $t140)[1]; if ($t141 < 0 || $t141 + 8 > $__astroCompiler_N) __oob($t141);
__st64($__astroCompiler_M, $t141, $t142);
break 3;
} while (false);
C10144::f10144($l3, ($l1 + 64) & 0xFFFFFFFF, $l2);
do {
$t143 = $l3; if ($t143 < 0 || $t143 + 4 > $__astroCompiler_N) __oob($t143);
$l4 = unpack('V', $__astroCompiler_M, $t143)[1];
$t144 = ($l4 === 4294967294);
if ($t144) { break 1; }
$t145 = $l3 + 28; if ($t145 < 0 || $t145 + 4 > $__astroCompiler_N) __oob($t145);
$t146 = $l0 + 28; $t147 = unpack('V', $__astroCompiler_M, $t145)[1]; if ($t146 < 0 || $t146 + 4 > $__astroCompiler_N) __oob($t146);
$__astroCompiler_M[$t146] = chr($t147 & 255); $__astroCompiler_M[$t146 + 1] = chr(($t147 >> 8) & 255); $__astroCompiler_M[$t146 + 2] = chr(($t147 >> 16) & 255); $__astroCompiler_M[$t146 + 3] = chr(($t147 >> 24) & 255);
$t148 = $l3 + 20; if ($t148 < 0 || $t148 + 8 > $__astroCompiler_N) __oob($t148);
$t149 = $l0 + 20; $t150 = unpack('P', $__astroCompiler_M, $t148)[1]; if ($t149 < 0 || $t149 + 8 > $__astroCompiler_N) __oob($t149);
__st64($__astroCompiler_M, $t149, $t150);
$t151 = $l3 + 12; if ($t151 < 0 || $t151 + 8 > $__astroCompiler_N) __oob($t151);
$t152 = $l0 + 12; $t153 = unpack('P', $__astroCompiler_M, $t151)[1]; if ($t152 < 0 || $t152 + 8 > $__astroCompiler_N) __oob($t152);
__st64($__astroCompiler_M, $t152, $t153);
$t154 = $l3 + 4; if ($t154 < 0 || $t154 + 8 > $__astroCompiler_N) __oob($t154);
$t155 = $l0 + 4; $t156 = unpack('P', $__astroCompiler_M, $t154)[1]; if ($t155 < 0 || $t155 + 8 > $__astroCompiler_N) __oob($t155);
__st64($__astroCompiler_M, $t155, $t156);
break 3;
} while (false);
$t157 = $l3; $t158 = $l5; if ($t157 < 0 || $t157 + 1 > $__astroCompiler_N) __oob($t157);
$__astroCompiler_M[$t157] = chr($t158 & 255);
$l5 = ($l1 + 65) & 0xFFFFFFFF;
$t159 = C10274::f10274($l5, $l3);
$t160 = ($t159 === 0);
if ($t160) { break 1; }
C7486::f7486($l3, $l2, 32);
do {
$t161 = $l3; if ($t161 < 0 || $t161 + 4 > $__astroCompiler_N) __oob($t161);
$l4 = unpack('V', $__astroCompiler_M, $t161)[1];
$t162 = ($l4 === 4294967294);
if ($t162) { break 1; }
$t163 = $l3 + 28; if ($t163 < 0 || $t163 + 4 > $__astroCompiler_N) __oob($t163);
$t164 = $l0 + 28; $t165 = unpack('V', $__astroCompiler_M, $t163)[1]; if ($t164 < 0 || $t164 + 4 > $__astroCompiler_N) __oob($t164);
$__astroCompiler_M[$t164] = chr($t165 & 255); $__astroCompiler_M[$t164 + 1] = chr(($t165 >> 8) & 255); $__astroCompiler_M[$t164 + 2] = chr(($t165 >> 16) & 255); $__astroCompiler_M[$t164 + 3] = chr(($t165 >> 24) & 255);
$t166 = $l3 + 20; if ($t166 < 0 || $t166 + 8 > $__astroCompiler_N) __oob($t166);
$t167 = $l0 + 20; $t168 = unpack('P', $__astroCompiler_M, $t166)[1]; if ($t167 < 0 || $t167 + 8 > $__astroCompiler_N) __oob($t167);
__st64($__astroCompiler_M, $t167, $t168);
$t169 = $l3 + 12; if ($t169 < 0 || $t169 + 8 > $__astroCompiler_N) __oob($t169);
$t170 = $l0 + 12; $t171 = unpack('P', $__astroCompiler_M, $t169)[1]; if ($t170 < 0 || $t170 + 8 > $__astroCompiler_N) __oob($t170);
__st64($__astroCompiler_M, $t170, $t171);
$t172 = $l3 + 4; if ($t172 < 0 || $t172 + 8 > $__astroCompiler_N) __oob($t172);
$t173 = $l0 + 4; $t174 = unpack('P', $__astroCompiler_M, $t172)[1]; if ($t173 < 0 || $t173 + 8 > $__astroCompiler_N) __oob($t173);
__st64($__astroCompiler_M, $t173, $t174);
break 3;
} while (false);
C10143::f10143($l3, $l5, $l2);
$t175 = $l3; if ($t175 < 0 || $t175 + 4 > $__astroCompiler_N) __oob($t175);
$l4 = unpack('V', $__astroCompiler_M, $t175)[1];
$t176 = ($l4 === 4294967294);
if ($t176) { break 1; }
$t177 = $l3 + 28; if ($t177 < 0 || $t177 + 4 > $__astroCompiler_N) __oob($t177);
$t178 = $l0 + 28; $t179 = unpack('V', $__astroCompiler_M, $t177)[1]; if ($t178 < 0 || $t178 + 4 > $__astroCompiler_N) __oob($t178);
$__astroCompiler_M[$t178] = chr($t179 & 255); $__astroCompiler_M[$t178 + 1] = chr(($t179 >> 8) & 255); $__astroCompiler_M[$t178 + 2] = chr(($t179 >> 16) & 255); $__astroCompiler_M[$t178 + 3] = chr(($t179 >> 24) & 255);
$t180 = $l3 + 20; if ($t180 < 0 || $t180 + 8 > $__astroCompiler_N) __oob($t180);
$t181 = $l0 + 20; $t182 = unpack('P', $__astroCompiler_M, $t180)[1]; if ($t181 < 0 || $t181 + 8 > $__astroCompiler_N) __oob($t181);
__st64($__astroCompiler_M, $t181, $t182);
$t183 = $l3 + 12; if ($t183 < 0 || $t183 + 8 > $__astroCompiler_N) __oob($t183);
$t184 = $l0 + 12; $t185 = unpack('P', $__astroCompiler_M, $t183)[1]; if ($t184 < 0 || $t184 + 8 > $__astroCompiler_N) __oob($t184);
__st64($__astroCompiler_M, $t184, $t185);
$t186 = $l3 + 4; if ($t186 < 0 || $t186 + 8 > $__astroCompiler_N) __oob($t186);
$t187 = $l0 + 4; $t188 = unpack('P', $__astroCompiler_M, $t186)[1]; if ($t187 < 0 || $t187 + 8 > $__astroCompiler_N) __oob($t187);
__st64($__astroCompiler_M, $t187, $t188);
break 2;
} while (false);
do {
$t189 = $l1 + 63; if ($t189 < 0 || $t189 + 1 > $__astroCompiler_N) __oob($t189);
$t190 = ((ord($__astroCompiler_M[$t189])) === 0);
if ($t190) { break 1; }
C7486::f7486($l3, $l2, 32);
do {
$t191 = $l3; if ($t191 < 0 || $t191 + 4 > $__astroCompiler_N) __oob($t191);
$l4 = unpack('V', $__astroCompiler_M, $t191)[1];
$t192 = ($l4 === 4294967294);
if ($t192) { break 1; }
$t193 = $l3 + 28; if ($t193 < 0 || $t193 + 4 > $__astroCompiler_N) __oob($t193);
$t194 = $l0 + 28; $t195 = unpack('V', $__astroCompiler_M, $t193)[1]; if ($t194 < 0 || $t194 + 4 > $__astroCompiler_N) __oob($t194);
$__astroCompiler_M[$t194] = chr($t195 & 255); $__astroCompiler_M[$t194 + 1] = chr(($t195 >> 8) & 255); $__astroCompiler_M[$t194 + 2] = chr(($t195 >> 16) & 255); $__astroCompiler_M[$t194 + 3] = chr(($t195 >> 24) & 255);
$t196 = $l3 + 20; if ($t196 < 0 || $t196 + 8 > $__astroCompiler_N) __oob($t196);
$t197 = $l0 + 20; $t198 = unpack('P', $__astroCompiler_M, $t196)[1]; if ($t197 < 0 || $t197 + 8 > $__astroCompiler_N) __oob($t197);
__st64($__astroCompiler_M, $t197, $t198);
$t199 = $l3 + 12; if ($t199 < 0 || $t199 + 8 > $__astroCompiler_N) __oob($t199);
$t200 = $l0 + 12; $t201 = unpack('P', $__astroCompiler_M, $t199)[1]; if ($t200 < 0 || $t200 + 8 > $__astroCompiler_N) __oob($t200);
__st64($__astroCompiler_M, $t200, $t201);
$t202 = $l3 + 4; if ($t202 < 0 || $t202 + 8 > $__astroCompiler_N) __oob($t202);
$t203 = $l0 + 4; $t204 = unpack('P', $__astroCompiler_M, $t202)[1]; if ($t203 < 0 || $t203 + 8 > $__astroCompiler_N) __oob($t203);
__st64($__astroCompiler_M, $t203, $t204);
break 3;
} while (false);
C10182::f10182($l3, ($l1 + 63) & 0xFFFFFFFF, $l2);
$t205 = $l3; if ($t205 < 0 || $t205 + 4 > $__astroCompiler_N) __oob($t205);
$l4 = unpack('V', $__astroCompiler_M, $t205)[1];
$t206 = ($l4 === 4294967294);
if ($t206) { break 1; }
$t207 = $l3 + 28; if ($t207 < 0 || $t207 + 4 > $__astroCompiler_N) __oob($t207);
$t208 = $l0 + 28; $t209 = unpack('V', $__astroCompiler_M, $t207)[1]; if ($t208 < 0 || $t208 + 4 > $__astroCompiler_N) __oob($t208);
$__astroCompiler_M[$t208] = chr($t209 & 255); $__astroCompiler_M[$t208 + 1] = chr(($t209 >> 8) & 255); $__astroCompiler_M[$t208 + 2] = chr(($t209 >> 16) & 255); $__astroCompiler_M[$t208 + 3] = chr(($t209 >> 24) & 255);
$t210 = $l3 + 20; if ($t210 < 0 || $t210 + 8 > $__astroCompiler_N) __oob($t210);
$t211 = $l0 + 20; $t212 = unpack('P', $__astroCompiler_M, $t210)[1]; if ($t211 < 0 || $t211 + 8 > $__astroCompiler_N) __oob($t211);
__st64($__astroCompiler_M, $t211, $t212);
$t213 = $l3 + 12; if ($t213 < 0 || $t213 + 8 > $__astroCompiler_N) __oob($t213);
$t214 = $l0 + 12; $t215 = unpack('P', $__astroCompiler_M, $t213)[1]; if ($t214 < 0 || $t214 + 8 > $__astroCompiler_N) __oob($t214);
__st64($__astroCompiler_M, $t214, $t215);
$t216 = $l3 + 4; if ($t216 < 0 || $t216 + 8 > $__astroCompiler_N) __oob($t216);
$t217 = $l0 + 4; $t218 = unpack('P', $__astroCompiler_M, $t216)[1]; if ($t217 < 0 || $t217 + 8 > $__astroCompiler_N) __oob($t217);
__st64($__astroCompiler_M, $t217, $t218);
break 2;
} while (false);
$l4 = 4294967294;
$t219 = $l1 + 62; if ($t219 < 0 || $t219 + 1 > $__astroCompiler_N) __oob($t219);
$t220 = ((ord($__astroCompiler_M[$t219])) === 2);
if ($t220) { break 1; }
C7486::f7486($l3, $l2, 32);
do {
$t221 = $l3; if ($t221 < 0 || $t221 + 4 > $__astroCompiler_N) __oob($t221);
$l4 = unpack('V', $__astroCompiler_M, $t221)[1];
$t222 = ($l4 === 4294967294);
if ($t222) { break 1; }
$t223 = $l3 + 28; if ($t223 < 0 || $t223 + 4 > $__astroCompiler_N) __oob($t223);
$t224 = $l0 + 28; $t225 = unpack('V', $__astroCompiler_M, $t223)[1]; if ($t224 < 0 || $t224 + 4 > $__astroCompiler_N) __oob($t224);
$__astroCompiler_M[$t224] = chr($t225 & 255); $__astroCompiler_M[$t224 + 1] = chr(($t225 >> 8) & 255); $__astroCompiler_M[$t224 + 2] = chr(($t225 >> 16) & 255); $__astroCompiler_M[$t224 + 3] = chr(($t225 >> 24) & 255);
$t226 = $l3 + 20; if ($t226 < 0 || $t226 + 8 > $__astroCompiler_N) __oob($t226);
$t227 = $l0 + 20; $t228 = unpack('P', $__astroCompiler_M, $t226)[1]; if ($t227 < 0 || $t227 + 8 > $__astroCompiler_N) __oob($t227);
__st64($__astroCompiler_M, $t227, $t228);
$t229 = $l3 + 12; if ($t229 < 0 || $t229 + 8 > $__astroCompiler_N) __oob($t229);
$t230 = $l0 + 12; $t231 = unpack('P', $__astroCompiler_M, $t229)[1]; if ($t230 < 0 || $t230 + 8 > $__astroCompiler_N) __oob($t230);
__st64($__astroCompiler_M, $t230, $t231);
$t232 = $l3 + 4; if ($t232 < 0 || $t232 + 8 > $__astroCompiler_N) __oob($t232);
$t233 = $l0 + 4; $t234 = unpack('P', $__astroCompiler_M, $t232)[1]; if ($t233 < 0 || $t233 + 8 > $__astroCompiler_N) __oob($t233);
__st64($__astroCompiler_M, $t233, $t234);
break 2;
} while (false);
C10275::f10275($l3, ($l1 + 62) & 0xFFFFFFFF, $l2);
do {
$t235 = $l3; if ($t235 < 0 || $t235 + 4 > $__astroCompiler_N) __oob($t235);
$l4 = unpack('V', $__astroCompiler_M, $t235)[1];
$t236 = ($l4 === 4294967294);
if ($t236) { break 1; }
$t237 = $l3 + 28; if ($t237 < 0 || $t237 + 4 > $__astroCompiler_N) __oob($t237);
$t238 = $l0 + 28; $t239 = unpack('V', $__astroCompiler_M, $t237)[1]; if ($t238 < 0 || $t238 + 4 > $__astroCompiler_N) __oob($t238);
$__astroCompiler_M[$t238] = chr($t239 & 255); $__astroCompiler_M[$t238 + 1] = chr(($t239 >> 8) & 255); $__astroCompiler_M[$t238 + 2] = chr(($t239 >> 16) & 255); $__astroCompiler_M[$t238 + 3] = chr(($t239 >> 24) & 255);
$t240 = $l3 + 20; if ($t240 < 0 || $t240 + 8 > $__astroCompiler_N) __oob($t240);
$t241 = $l0 + 20; $t242 = unpack('P', $__astroCompiler_M, $t240)[1]; if ($t241 < 0 || $t241 + 8 > $__astroCompiler_N) __oob($t241);
__st64($__astroCompiler_M, $t241, $t242);
$t243 = $l3 + 12; if ($t243 < 0 || $t243 + 8 > $__astroCompiler_N) __oob($t243);
$t244 = $l0 + 12; $t245 = unpack('P', $__astroCompiler_M, $t243)[1]; if ($t244 < 0 || $t244 + 8 > $__astroCompiler_N) __oob($t244);
__st64($__astroCompiler_M, $t244, $t245);
$t246 = $l3 + 4; if ($t246 < 0 || $t246 + 8 > $__astroCompiler_N) __oob($t246);
$t247 = $l0 + 4; $t248 = unpack('P', $__astroCompiler_M, $t246)[1]; if ($t247 < 0 || $t247 + 8 > $__astroCompiler_N) __oob($t247);
__st64($__astroCompiler_M, $t247, $t248);
break 2;
} while (false);
$l4 = 4294967294;
} while (false);
$t249 = $l0; $t250 = $l4; if ($t249 < 0 || $t249 + 4 > $__astroCompiler_N) __oob($t249);
$__astroCompiler_M[$t249] = chr($t250 & 255); $__astroCompiler_M[$t249 + 1] = chr(($t250 >> 8) & 255); $__astroCompiler_M[$t249 + 2] = chr(($t250 >> 16) & 255); $__astroCompiler_M[$t249 + 3] = chr(($t250 >> 24) & 255);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
