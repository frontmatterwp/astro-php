<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10020 {
public static function f10020($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l8 = 0;
$l8 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l8;
C8874::f8874(($l8 + 16) & 0xFFFFFFFF, $l7, $l1, $l2);
do {
do {
$t0 = $l8 + 16; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l2 === 4294967294);
if ($t1) { break 1; }
$t2 = $l8 + 44; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l0 + 28; $t4 = unpack('V', $__astroCompiler_M, $t2)[1]; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l8 + 36; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$t6 = $l0 + 20; $t7 = unpack('P', $__astroCompiler_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$t8 = $l8 + 28; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$t9 = $l0 + 12; $t10 = unpack('P', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
$t11 = $l8 + 20; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$t12 = $l0 + 4; $t13 = unpack('P', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l0; $t15 = $l2; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
break 2;
} while (false);
C7486::f7486(($l8 + 16) & 0xFFFFFFFF, $l7, 40);
do {
$t16 = $l8 + 16; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l2 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = ($l2 === 4294967294);
if ($t17) { break 1; }
$t18 = $l8 + 44; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = $l0 + 28; $t20 = unpack('V', $__astroCompiler_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l8 + 36; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
$t22 = $l0 + 20; $t23 = unpack('P', $__astroCompiler_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
__st64($__astroCompiler_M, $t22, $t23);
$t24 = $l8 + 28; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
$t25 = $l0 + 12; $t26 = unpack('P', $__astroCompiler_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
__st64($__astroCompiler_M, $t25, $t26);
$t27 = $l8 + 20; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
$t28 = $l0 + 4; $t29 = unpack('P', $__astroCompiler_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
$t30 = $l0; $t31 = $l2; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
break 2;
} while (false);
do {
do {
$t32 = ($l3 != $l3);
if ($t32) { break 1; }
$t33 = $l8 + 12; $t34 = $l3; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
__stb($__astroCompiler_M, $t33, pack('g', $t34));
C9151::f9151(($l8 + 16) & 0xFFFFFFFF, ($l8 + 12) & 0xFFFFFFFF, $l7);
$t35 = $l8 + 16; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l2 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = ($l2 === 4294967294);
if ($t36) { break 2; }
$t37 = $l8 + 44; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = $l0 + 28; $t39 = unpack('V', $__astroCompiler_M, $t37)[1]; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l8 + 36; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
$t41 = $l0 + 20; $t42 = unpack('P', $__astroCompiler_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
__st64($__astroCompiler_M, $t41, $t42);
$t43 = $l8 + 28; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
$t44 = $l0 + 12; $t45 = unpack('P', $__astroCompiler_M, $t43)[1]; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
__st64($__astroCompiler_M, $t44, $t45);
$t46 = $l8 + 20; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
$t47 = $l0 + 4; $t48 = unpack('P', $__astroCompiler_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
__st64($__astroCompiler_M, $t47, $t48);
$t49 = $l0; $t50 = $l2; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
break 3;
} while (false);
C8874::f8874(($l8 + 16) & 0xFFFFFFFF, $l7, 1204436, 4);
$t51 = $l8 + 16; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l2 = unpack('V', $__astroCompiler_M, $t51)[1];
$t52 = ($l2 === 4294967294);
if ($t52) { break 1; }
$t53 = $l8 + 44; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$t54 = $l0 + 28; $t55 = unpack('V', $__astroCompiler_M, $t53)[1]; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l8 + 36; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
$t57 = $l0 + 20; $t58 = unpack('P', $__astroCompiler_M, $t56)[1]; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
__st64($__astroCompiler_M, $t57, $t58);
$t59 = $l8 + 28; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
$t60 = $l0 + 12; $t61 = unpack('P', $__astroCompiler_M, $t59)[1]; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
__st64($__astroCompiler_M, $t60, $t61);
$t62 = $l8 + 20; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
$t63 = $l0 + 4; $t64 = unpack('P', $__astroCompiler_M, $t62)[1]; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
__st64($__astroCompiler_M, $t63, $t64);
$t65 = $l0; $t66 = $l2; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255); $__astroCompiler_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroCompiler_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroCompiler_M[$t65 + 3] = chr(($t66 >> 24) & 255);
break 2;
} while (false);
C7486::f7486(($l8 + 16) & 0xFFFFFFFF, $l7, 32);
do {
$t67 = $l8 + 16; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$l2 = unpack('V', $__astroCompiler_M, $t67)[1];
$t68 = ($l2 === 4294967294);
if ($t68) { break 1; }
$t69 = $l8 + 44; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$t70 = $l0 + 28; $t71 = unpack('V', $__astroCompiler_M, $t69)[1]; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l8 + 36; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
$t73 = $l0 + 20; $t74 = unpack('P', $__astroCompiler_M, $t72)[1]; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
__st64($__astroCompiler_M, $t73, $t74);
$t75 = $l8 + 28; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
$t76 = $l0 + 12; $t77 = unpack('P', $__astroCompiler_M, $t75)[1]; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
__st64($__astroCompiler_M, $t76, $t77);
$t78 = $l8 + 20; if ($t78 < 0 || $t78 + 8 > $__astroCompiler_N) __oob($t78);
$t79 = $l0 + 4; $t80 = unpack('P', $__astroCompiler_M, $t78)[1]; if ($t79 < 0 || $t79 + 8 > $__astroCompiler_N) __oob($t79);
__st64($__astroCompiler_M, $t79, $t80);
$t81 = $l0; $t82 = $l2; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255); $__astroCompiler_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroCompiler_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroCompiler_M[$t81 + 3] = chr(($t82 >> 24) & 255);
break 2;
} while (false);
C10019::f10019(($l8 + 16) & 0xFFFFFFFF, $l4, $l7);
do {
$t83 = $l8 + 16; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$l2 = unpack('V', $__astroCompiler_M, $t83)[1];
$t84 = ($l2 === 4294967294);
if ($t84) { break 1; }
$t85 = $l8 + 44; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$t86 = $l0 + 28; $t87 = unpack('V', $__astroCompiler_M, $t85)[1]; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$__astroCompiler_M[$t86] = chr($t87 & 255); $__astroCompiler_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroCompiler_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroCompiler_M[$t86 + 3] = chr(($t87 >> 24) & 255);
$t88 = $l8 + 36; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
$t89 = $l0 + 20; $t90 = unpack('P', $__astroCompiler_M, $t88)[1]; if ($t89 < 0 || $t89 + 8 > $__astroCompiler_N) __oob($t89);
__st64($__astroCompiler_M, $t89, $t90);
$t91 = $l8 + 28; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
$t92 = $l0 + 12; $t93 = unpack('P', $__astroCompiler_M, $t91)[1]; if ($t92 < 0 || $t92 + 8 > $__astroCompiler_N) __oob($t92);
__st64($__astroCompiler_M, $t92, $t93);
$t94 = $l8 + 20; if ($t94 < 0 || $t94 + 8 > $__astroCompiler_N) __oob($t94);
$t95 = $l0 + 4; $t96 = unpack('P', $__astroCompiler_M, $t94)[1]; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
__st64($__astroCompiler_M, $t95, $t96);
$t97 = $l0; $t98 = $l2; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$__astroCompiler_M[$t97] = chr($t98 & 255); $__astroCompiler_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroCompiler_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroCompiler_M[$t97 + 3] = chr(($t98 >> 24) & 255);
break 2;
} while (false);
C7486::f7486(($l8 + 16) & 0xFFFFFFFF, $l7, 32);
do {
$t99 = $l8 + 16; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$l2 = unpack('V', $__astroCompiler_M, $t99)[1];
$t100 = ($l2 === 4294967294);
if ($t100) { break 1; }
$t101 = $l8 + 44; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$t102 = $l0 + 28; $t103 = unpack('V', $__astroCompiler_M, $t101)[1]; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255); $__astroCompiler_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroCompiler_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroCompiler_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l8 + 36; if ($t104 < 0 || $t104 + 8 > $__astroCompiler_N) __oob($t104);
$t105 = $l0 + 20; $t106 = unpack('P', $__astroCompiler_M, $t104)[1]; if ($t105 < 0 || $t105 + 8 > $__astroCompiler_N) __oob($t105);
__st64($__astroCompiler_M, $t105, $t106);
$t107 = $l8 + 28; if ($t107 < 0 || $t107 + 8 > $__astroCompiler_N) __oob($t107);
$t108 = $l0 + 12; $t109 = unpack('P', $__astroCompiler_M, $t107)[1]; if ($t108 < 0 || $t108 + 8 > $__astroCompiler_N) __oob($t108);
__st64($__astroCompiler_M, $t108, $t109);
$t110 = $l8 + 20; if ($t110 < 0 || $t110 + 8 > $__astroCompiler_N) __oob($t110);
$t111 = $l0 + 4; $t112 = unpack('P', $__astroCompiler_M, $t110)[1]; if ($t111 < 0 || $t111 + 8 > $__astroCompiler_N) __oob($t111);
__st64($__astroCompiler_M, $t111, $t112);
$t113 = $l0; $t114 = $l2; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$__astroCompiler_M[$t113] = chr($t114 & 255); $__astroCompiler_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroCompiler_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroCompiler_M[$t113 + 3] = chr(($t114 >> 24) & 255);
break 2;
} while (false);
C10019::f10019(($l8 + 16) & 0xFFFFFFFF, $l5, $l7);
do {
$t115 = $l8 + 16; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$l2 = unpack('V', $__astroCompiler_M, $t115)[1];
$t116 = ($l2 === 4294967294);
if ($t116) { break 1; }
$t117 = $l8 + 44; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$t118 = $l0 + 28; $t119 = unpack('V', $__astroCompiler_M, $t117)[1]; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$__astroCompiler_M[$t118] = chr($t119 & 255); $__astroCompiler_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroCompiler_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroCompiler_M[$t118 + 3] = chr(($t119 >> 24) & 255);
$t120 = $l8 + 36; if ($t120 < 0 || $t120 + 8 > $__astroCompiler_N) __oob($t120);
$t121 = $l0 + 20; $t122 = unpack('P', $__astroCompiler_M, $t120)[1]; if ($t121 < 0 || $t121 + 8 > $__astroCompiler_N) __oob($t121);
__st64($__astroCompiler_M, $t121, $t122);
$t123 = $l8 + 28; if ($t123 < 0 || $t123 + 8 > $__astroCompiler_N) __oob($t123);
$t124 = $l0 + 12; $t125 = unpack('P', $__astroCompiler_M, $t123)[1]; if ($t124 < 0 || $t124 + 8 > $__astroCompiler_N) __oob($t124);
__st64($__astroCompiler_M, $t124, $t125);
$t126 = $l8 + 20; if ($t126 < 0 || $t126 + 8 > $__astroCompiler_N) __oob($t126);
$t127 = $l0 + 4; $t128 = unpack('P', $__astroCompiler_M, $t126)[1]; if ($t127 < 0 || $t127 + 8 > $__astroCompiler_N) __oob($t127);
__st64($__astroCompiler_M, $t127, $t128);
$t129 = $l0; $t130 = $l2; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
$__astroCompiler_M[$t129] = chr($t130 & 255); $__astroCompiler_M[$t129 + 1] = chr(($t130 >> 8) & 255); $__astroCompiler_M[$t129 + 2] = chr(($t130 >> 16) & 255); $__astroCompiler_M[$t129 + 3] = chr(($t130 >> 24) & 255);
break 2;
} while (false);
do {
do {
$t131 = ($l6 != $l6);
if ($t131) { break 1; }
$t132 = (((int)(((abs((__f32($l6 + (-1.0))))) > (1.1920928955078125E-7)))) === 0);
if ($t132) { break 2; }
} while (false);
C7476::f7476(($l8 + 16) & 0xFFFFFFFF, $l7, 47, 1);
do {
$t133 = $l8 + 16; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$l2 = unpack('V', $__astroCompiler_M, $t133)[1];
$t134 = ($l2 === 4294967294);
if ($t134) { break 1; }
$t135 = $l8 + 44; if ($t135 < 0 || $t135 + 4 > $__astroCompiler_N) __oob($t135);
$t136 = $l0 + 28; $t137 = unpack('V', $__astroCompiler_M, $t135)[1]; if ($t136 < 0 || $t136 + 4 > $__astroCompiler_N) __oob($t136);
$__astroCompiler_M[$t136] = chr($t137 & 255); $__astroCompiler_M[$t136 + 1] = chr(($t137 >> 8) & 255); $__astroCompiler_M[$t136 + 2] = chr(($t137 >> 16) & 255); $__astroCompiler_M[$t136 + 3] = chr(($t137 >> 24) & 255);
$t138 = $l8 + 36; if ($t138 < 0 || $t138 + 8 > $__astroCompiler_N) __oob($t138);
$t139 = $l0 + 20; $t140 = unpack('P', $__astroCompiler_M, $t138)[1]; if ($t139 < 0 || $t139 + 8 > $__astroCompiler_N) __oob($t139);
__st64($__astroCompiler_M, $t139, $t140);
$t141 = $l8 + 28; if ($t141 < 0 || $t141 + 8 > $__astroCompiler_N) __oob($t141);
$t142 = $l0 + 12; $t143 = unpack('P', $__astroCompiler_M, $t141)[1]; if ($t142 < 0 || $t142 + 8 > $__astroCompiler_N) __oob($t142);
__st64($__astroCompiler_M, $t142, $t143);
$t144 = $l8 + 20; if ($t144 < 0 || $t144 + 8 > $__astroCompiler_N) __oob($t144);
$t145 = $l0 + 4; $t146 = unpack('P', $__astroCompiler_M, $t144)[1]; if ($t145 < 0 || $t145 + 8 > $__astroCompiler_N) __oob($t145);
__st64($__astroCompiler_M, $t145, $t146);
$t147 = $l0; $t148 = $l2; if ($t147 < 0 || $t147 + 4 > $__astroCompiler_N) __oob($t147);
$__astroCompiler_M[$t147] = chr($t148 & 255); $__astroCompiler_M[$t147 + 1] = chr(($t148 >> 8) & 255); $__astroCompiler_M[$t147 + 2] = chr(($t148 >> 16) & 255); $__astroCompiler_M[$t147 + 3] = chr(($t148 >> 24) & 255);
break 3;
} while (false);
C10019::f10019(($l8 + 16) & 0xFFFFFFFF, $l6, $l7);
$t149 = $l8 + 16; if ($t149 < 0 || $t149 + 4 > $__astroCompiler_N) __oob($t149);
$l2 = unpack('V', $__astroCompiler_M, $t149)[1];
$t150 = ($l2 === 4294967294);
if ($t150) { break 1; }
$t151 = $l8 + 44; if ($t151 < 0 || $t151 + 4 > $__astroCompiler_N) __oob($t151);
$t152 = $l0 + 28; $t153 = unpack('V', $__astroCompiler_M, $t151)[1]; if ($t152 < 0 || $t152 + 4 > $__astroCompiler_N) __oob($t152);
$__astroCompiler_M[$t152] = chr($t153 & 255); $__astroCompiler_M[$t152 + 1] = chr(($t153 >> 8) & 255); $__astroCompiler_M[$t152 + 2] = chr(($t153 >> 16) & 255); $__astroCompiler_M[$t152 + 3] = chr(($t153 >> 24) & 255);
$t154 = $l8 + 36; if ($t154 < 0 || $t154 + 8 > $__astroCompiler_N) __oob($t154);
$t155 = $l0 + 20; $t156 = unpack('P', $__astroCompiler_M, $t154)[1]; if ($t155 < 0 || $t155 + 8 > $__astroCompiler_N) __oob($t155);
__st64($__astroCompiler_M, $t155, $t156);
$t157 = $l8 + 28; if ($t157 < 0 || $t157 + 8 > $__astroCompiler_N) __oob($t157);
$t158 = $l0 + 12; $t159 = unpack('P', $__astroCompiler_M, $t157)[1]; if ($t158 < 0 || $t158 + 8 > $__astroCompiler_N) __oob($t158);
__st64($__astroCompiler_M, $t158, $t159);
$t160 = $l8 + 20; if ($t160 < 0 || $t160 + 8 > $__astroCompiler_N) __oob($t160);
$t161 = $l0 + 4; $t162 = unpack('P', $__astroCompiler_M, $t160)[1]; if ($t161 < 0 || $t161 + 8 > $__astroCompiler_N) __oob($t161);
__st64($__astroCompiler_M, $t161, $t162);
$t163 = $l0; $t164 = $l2; if ($t163 < 0 || $t163 + 4 > $__astroCompiler_N) __oob($t163);
$__astroCompiler_M[$t163] = chr($t164 & 255); $__astroCompiler_M[$t163 + 1] = chr(($t164 >> 8) & 255); $__astroCompiler_M[$t163 + 2] = chr(($t164 >> 16) & 255); $__astroCompiler_M[$t163 + 3] = chr(($t164 >> 24) & 255);
break 2;
} while (false);
C7486::f7486($l0, $l7, 41);
} while (false);
$__astroCompiler_G0 = ($l8 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
