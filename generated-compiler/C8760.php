<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8760 {
public static function f8760($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$l4 = 0;
$t0 = $l3 + 16; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$l5 = ($l1 + 64) & 0xFFFFFFFF;
$t2 = C10358::f10358($l5, $l3);
$l6 = $t2;
C9298::f9298($l3);
do {
$t3 = ($l6 === 0);
if ($t3) { break 1; }
$l4 = 0;
$t4 = $l3 + 16; $t5 = 0; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = C10358::f10358(($l1 + 84) & 0xFFFFFFFF, $l3);
$l6 = $t6;
C9298::f9298($l3);
$t7 = ($l6 === 0);
if ($t7) { break 1; }
$t8 = $l1 + 104; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$l4 = (int)(((ord($__astroCompiler_M[$t8])) === 0));
} while (false);
do {
do {
do {
do {
$l6 = ($l1 + 48) & 0xFFFFFFFF;
$t9 = C10359::f10359($l6);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
$t11 = C9121::f9121($l1, 1204412);
$t12 = $t11;
if ($t12) { break 2; }
} while (false);
$t13 = C10359::f10359($l6);
$t14 = ($t13 === 0);
if ($t14) { break 2; }
$t15 = C9121::f9121(($l1 + 24) & 0xFFFFFFFF, 1204412);
$t16 = ($t15 === 0);
if ($t16) { break 2; }
$t17 = $l1 + 104; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$l7 = ord($__astroCompiler_M[$t17]);
$t18 = (($l7 & 1) === 0);
if ($t18) { break 2; }
C8755::f8755($l3, $l1, $l2);
do {
$t19 = $l3; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l6 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = ($l6 === 4294967294);
if ($t20) { break 1; }
$t21 = $l3 + 28; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = $l0 + 28; $t23 = unpack('V', $__astroCompiler_M, $t21)[1]; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l3 + 20; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
$t25 = $l0 + 20; $t26 = unpack('P', $__astroCompiler_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
__st64($__astroCompiler_M, $t25, $t26);
$t27 = $l3 + 12; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
$t28 = $l0 + 12; $t29 = unpack('P', $__astroCompiler_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
$t30 = $l3 + 4; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
$t31 = $l0 + 4; $t32 = unpack('P', $__astroCompiler_M, $t30)[1]; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
__st64($__astroCompiler_M, $t31, $t32);
$t33 = $l0; $t34 = $l6; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
break 4;
} while (false);
C7476::f7476($l3, $l2, 47, 1);
do {
$t35 = $l3; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l6 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = ($l6 === 4294967294);
if ($t36) { break 1; }
$t37 = $l3 + 28; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = $l0 + 28; $t39 = unpack('V', $__astroCompiler_M, $t37)[1]; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l3 + 20; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
$t41 = $l0 + 20; $t42 = unpack('P', $__astroCompiler_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
__st64($__astroCompiler_M, $t41, $t42);
$t43 = $l3 + 12; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
$t44 = $l0 + 12; $t45 = unpack('P', $__astroCompiler_M, $t43)[1]; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
__st64($__astroCompiler_M, $t44, $t45);
$t46 = $l3 + 4; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
$t47 = $l0 + 4; $t48 = unpack('P', $__astroCompiler_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
__st64($__astroCompiler_M, $t47, $t48);
$t49 = $l0; $t50 = $l6; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
break 4;
} while (false);
C8874::f8874($l3, $l2, 1210012, 9);
do {
$t51 = $l3; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l6 = unpack('V', $__astroCompiler_M, $t51)[1];
$t52 = ($l6 === 4294967294);
if ($t52) { break 1; }
$t53 = $l3 + 28; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$t54 = $l0 + 28; $t55 = unpack('V', $__astroCompiler_M, $t53)[1]; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l3 + 20; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
$t57 = $l0 + 20; $t58 = unpack('P', $__astroCompiler_M, $t56)[1]; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
__st64($__astroCompiler_M, $t57, $t58);
$t59 = $l3 + 12; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
$t60 = $l0 + 12; $t61 = unpack('P', $__astroCompiler_M, $t59)[1]; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
__st64($__astroCompiler_M, $t60, $t61);
$t62 = $l3 + 4; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
$t63 = $l0 + 4; $t64 = unpack('P', $__astroCompiler_M, $t62)[1]; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
__st64($__astroCompiler_M, $t63, $t64);
$t65 = $l0; $t66 = $l6; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255); $__astroCompiler_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroCompiler_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroCompiler_M[$t65 + 3] = chr(($t66 >> 24) & 255);
break 4;
} while (false);
do {
$t67 = (($l7 & 2) === 0);
if ($t67) { break 1; }
C8874::f8874($l3, $l2, 1210021, 6);
$t68 = $l3; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$l6 = unpack('V', $__astroCompiler_M, $t68)[1];
$t69 = ($l6 === 4294967294);
if ($t69) { break 1; }
$t70 = $l3 + 28; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$t71 = $l0 + 28; $t72 = unpack('V', $__astroCompiler_M, $t70)[1]; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l3 + 20; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
$t74 = $l0 + 20; $t75 = unpack('P', $__astroCompiler_M, $t73)[1]; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
__st64($__astroCompiler_M, $t74, $t75);
$t76 = $l3 + 12; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
$t77 = $l0 + 12; $t78 = unpack('P', $__astroCompiler_M, $t76)[1]; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
__st64($__astroCompiler_M, $t77, $t78);
$t79 = $l3 + 4; if ($t79 < 0 || $t79 + 8 > $__astroCompiler_N) __oob($t79);
$t80 = $l0 + 4; $t81 = unpack('P', $__astroCompiler_M, $t79)[1]; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
__st64($__astroCompiler_M, $t80, $t81);
$t82 = $l0; $t83 = $l6; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255); $__astroCompiler_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroCompiler_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroCompiler_M[$t82 + 3] = chr(($t83 >> 24) & 255);
break 4;
} while (false);
$t84 = $l3 + 16; $t85 = 0; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255); $__astroCompiler_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroCompiler_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroCompiler_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$l6 = ($l1 + 84) & 0xFFFFFFFF;
$t86 = C10360::f10360($l6, $l3);
$l1 = $t86;
C9298::f9298($l3);
do {
$t87 = ($l1 === 0);
if ($t87) { break 1; }
C7486::f7486($l3, $l2, 32);
do {
$t88 = $l3; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$l1 = unpack('V', $__astroCompiler_M, $t88)[1];
$t89 = ($l1 === 4294967294);
if ($t89) { break 1; }
$t90 = $l3 + 28; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$t91 = $l0 + 28; $t92 = unpack('V', $__astroCompiler_M, $t90)[1]; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255); $__astroCompiler_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroCompiler_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroCompiler_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l3 + 20; if ($t93 < 0 || $t93 + 8 > $__astroCompiler_N) __oob($t93);
$t94 = $l0 + 20; $t95 = unpack('P', $__astroCompiler_M, $t93)[1]; if ($t94 < 0 || $t94 + 8 > $__astroCompiler_N) __oob($t94);
__st64($__astroCompiler_M, $t94, $t95);
$t96 = $l3 + 12; if ($t96 < 0 || $t96 + 8 > $__astroCompiler_N) __oob($t96);
$t97 = $l0 + 12; $t98 = unpack('P', $__astroCompiler_M, $t96)[1]; if ($t97 < 0 || $t97 + 8 > $__astroCompiler_N) __oob($t97);
__st64($__astroCompiler_M, $t97, $t98);
$t99 = $l3 + 4; if ($t99 < 0 || $t99 + 8 > $__astroCompiler_N) __oob($t99);
$t100 = $l0 + 4; $t101 = unpack('P', $__astroCompiler_M, $t99)[1]; if ($t100 < 0 || $t100 + 8 > $__astroCompiler_N) __oob($t100);
__st64($__astroCompiler_M, $t100, $t101);
$t102 = $l0; $t103 = $l1; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255); $__astroCompiler_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroCompiler_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroCompiler_M[$t102 + 3] = chr(($t103 >> 24) & 255);
break 5;
} while (false);
C8756::f8756($l3, $l6, $l2);
$t104 = $l3; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$l1 = unpack('V', $__astroCompiler_M, $t104)[1];
$t105 = ($l1 === 4294967294);
if ($t105) { break 1; }
$t106 = $l3 + 28; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$t107 = $l0 + 28; $t108 = unpack('V', $__astroCompiler_M, $t106)[1]; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$__astroCompiler_M[$t107] = chr($t108 & 255); $__astroCompiler_M[$t107 + 1] = chr(($t108 >> 8) & 255); $__astroCompiler_M[$t107 + 2] = chr(($t108 >> 16) & 255); $__astroCompiler_M[$t107 + 3] = chr(($t108 >> 24) & 255);
$t109 = $l3 + 20; if ($t109 < 0 || $t109 + 8 > $__astroCompiler_N) __oob($t109);
$t110 = $l0 + 20; $t111 = unpack('P', $__astroCompiler_M, $t109)[1]; if ($t110 < 0 || $t110 + 8 > $__astroCompiler_N) __oob($t110);
__st64($__astroCompiler_M, $t110, $t111);
$t112 = $l3 + 12; if ($t112 < 0 || $t112 + 8 > $__astroCompiler_N) __oob($t112);
$t113 = $l0 + 12; $t114 = unpack('P', $__astroCompiler_M, $t112)[1]; if ($t113 < 0 || $t113 + 8 > $__astroCompiler_N) __oob($t113);
__st64($__astroCompiler_M, $t113, $t114);
$t115 = $l3 + 4; if ($t115 < 0 || $t115 + 8 > $__astroCompiler_N) __oob($t115);
$t116 = $l0 + 4; $t117 = unpack('P', $__astroCompiler_M, $t115)[1]; if ($t116 < 0 || $t116 + 8 > $__astroCompiler_N) __oob($t116);
__st64($__astroCompiler_M, $t116, $t117);
$t118 = $l0; $t119 = $l1; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$__astroCompiler_M[$t118] = chr($t119 & 255); $__astroCompiler_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroCompiler_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroCompiler_M[$t118 + 3] = chr(($t119 >> 24) & 255);
break 4;
} while (false);
$t120 = $l0; $t121 = 4294967294; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$__astroCompiler_M[$t120] = chr($t121 & 255); $__astroCompiler_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroCompiler_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroCompiler_M[$t120 + 3] = chr(($t121 >> 24) & 255);
break 3;
} while (false);
C8874::f8874($l3, $l2, 1210012, 9);
do {
$t122 = $l3; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$l6 = unpack('V', $__astroCompiler_M, $t122)[1];
$t123 = ($l6 === 4294967294);
if ($t123) { break 1; }
$t124 = $l3 + 28; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$t125 = $l0 + 28; $t126 = unpack('V', $__astroCompiler_M, $t124)[1]; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$__astroCompiler_M[$t125] = chr($t126 & 255); $__astroCompiler_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroCompiler_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroCompiler_M[$t125 + 3] = chr(($t126 >> 24) & 255);
$t127 = $l3 + 20; if ($t127 < 0 || $t127 + 8 > $__astroCompiler_N) __oob($t127);
$t128 = $l0 + 20; $t129 = unpack('P', $__astroCompiler_M, $t127)[1]; if ($t128 < 0 || $t128 + 8 > $__astroCompiler_N) __oob($t128);
__st64($__astroCompiler_M, $t128, $t129);
$t130 = $l3 + 12; if ($t130 < 0 || $t130 + 8 > $__astroCompiler_N) __oob($t130);
$t131 = $l0 + 12; $t132 = unpack('P', $__astroCompiler_M, $t130)[1]; if ($t131 < 0 || $t131 + 8 > $__astroCompiler_N) __oob($t131);
__st64($__astroCompiler_M, $t131, $t132);
$t133 = $l3 + 4; if ($t133 < 0 || $t133 + 8 > $__astroCompiler_N) __oob($t133);
$t134 = $l0 + 4; $t135 = unpack('P', $__astroCompiler_M, $t133)[1]; if ($t134 < 0 || $t134 + 8 > $__astroCompiler_N) __oob($t134);
__st64($__astroCompiler_M, $t134, $t135);
$t136 = $l0; $t137 = $l6; if ($t136 < 0 || $t136 + 4 > $__astroCompiler_N) __oob($t136);
$__astroCompiler_M[$t136] = chr($t137 & 255); $__astroCompiler_M[$t136 + 1] = chr(($t137 >> 8) & 255); $__astroCompiler_M[$t136 + 2] = chr(($t137 >> 16) & 255); $__astroCompiler_M[$t136 + 3] = chr(($t137 >> 24) & 255);
break 3;
} while (false);
do {
$t138 = $l1 + 104; if ($t138 < 0 || $t138 + 1 > $__astroCompiler_N) __oob($t138);
$t139 = (((ord($__astroCompiler_M[$t138])) & 2) === 0);
if ($t139) { break 1; }
C8874::f8874($l3, $l2, 1210021, 6);
$t140 = $l3; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$l6 = unpack('V', $__astroCompiler_M, $t140)[1];
$t141 = ($l6 === 4294967294);
if ($t141) { break 1; }
$t142 = $l3 + 28; if ($t142 < 0 || $t142 + 4 > $__astroCompiler_N) __oob($t142);
$t143 = $l0 + 28; $t144 = unpack('V', $__astroCompiler_M, $t142)[1]; if ($t143 < 0 || $t143 + 4 > $__astroCompiler_N) __oob($t143);
$__astroCompiler_M[$t143] = chr($t144 & 255); $__astroCompiler_M[$t143 + 1] = chr(($t144 >> 8) & 255); $__astroCompiler_M[$t143 + 2] = chr(($t144 >> 16) & 255); $__astroCompiler_M[$t143 + 3] = chr(($t144 >> 24) & 255);
$t145 = $l3 + 20; if ($t145 < 0 || $t145 + 8 > $__astroCompiler_N) __oob($t145);
$t146 = $l0 + 20; $t147 = unpack('P', $__astroCompiler_M, $t145)[1]; if ($t146 < 0 || $t146 + 8 > $__astroCompiler_N) __oob($t146);
__st64($__astroCompiler_M, $t146, $t147);
$t148 = $l3 + 12; if ($t148 < 0 || $t148 + 8 > $__astroCompiler_N) __oob($t148);
$t149 = $l0 + 12; $t150 = unpack('P', $__astroCompiler_M, $t148)[1]; if ($t149 < 0 || $t149 + 8 > $__astroCompiler_N) __oob($t149);
__st64($__astroCompiler_M, $t149, $t150);
$t151 = $l3 + 4; if ($t151 < 0 || $t151 + 8 > $__astroCompiler_N) __oob($t151);
$t152 = $l0 + 4; $t153 = unpack('P', $__astroCompiler_M, $t151)[1]; if ($t152 < 0 || $t152 + 8 > $__astroCompiler_N) __oob($t152);
__st64($__astroCompiler_M, $t152, $t153);
$t154 = $l0; $t155 = $l6; if ($t154 < 0 || $t154 + 4 > $__astroCompiler_N) __oob($t154);
$__astroCompiler_M[$t154] = chr($t155 & 255); $__astroCompiler_M[$t154 + 1] = chr(($t155 >> 8) & 255); $__astroCompiler_M[$t154 + 2] = chr(($t155 >> 16) & 255); $__astroCompiler_M[$t154 + 3] = chr(($t155 >> 24) & 255);
break 3;
} while (false);
$t156 = $l3 + 16; $t157 = 0; if ($t156 < 0 || $t156 + 4 > $__astroCompiler_N) __oob($t156);
$__astroCompiler_M[$t156] = chr($t157 & 255); $__astroCompiler_M[$t156 + 1] = chr(($t157 >> 8) & 255); $__astroCompiler_M[$t156 + 2] = chr(($t157 >> 16) & 255); $__astroCompiler_M[$t156 + 3] = chr(($t157 >> 24) & 255);
$t158 = C10360::f10360($l5, $l3);
$l6 = $t158;
C9298::f9298($l3);
do {
$t159 = ($l6 === 0);
if ($t159) { break 1; }
C7486::f7486($l3, $l2, 32);
do {
$t160 = $l3; if ($t160 < 0 || $t160 + 4 > $__astroCompiler_N) __oob($t160);
$l6 = unpack('V', $__astroCompiler_M, $t160)[1];
$t161 = ($l6 === 4294967294);
if ($t161) { break 1; }
$t162 = $l3 + 28; if ($t162 < 0 || $t162 + 4 > $__astroCompiler_N) __oob($t162);
$t163 = $l0 + 28; $t164 = unpack('V', $__astroCompiler_M, $t162)[1]; if ($t163 < 0 || $t163 + 4 > $__astroCompiler_N) __oob($t163);
$__astroCompiler_M[$t163] = chr($t164 & 255); $__astroCompiler_M[$t163 + 1] = chr(($t164 >> 8) & 255); $__astroCompiler_M[$t163 + 2] = chr(($t164 >> 16) & 255); $__astroCompiler_M[$t163 + 3] = chr(($t164 >> 24) & 255);
$t165 = $l3 + 20; if ($t165 < 0 || $t165 + 8 > $__astroCompiler_N) __oob($t165);
$t166 = $l0 + 20; $t167 = unpack('P', $__astroCompiler_M, $t165)[1]; if ($t166 < 0 || $t166 + 8 > $__astroCompiler_N) __oob($t166);
__st64($__astroCompiler_M, $t166, $t167);
$t168 = $l3 + 12; if ($t168 < 0 || $t168 + 8 > $__astroCompiler_N) __oob($t168);
$t169 = $l0 + 12; $t170 = unpack('P', $__astroCompiler_M, $t168)[1]; if ($t169 < 0 || $t169 + 8 > $__astroCompiler_N) __oob($t169);
__st64($__astroCompiler_M, $t169, $t170);
$t171 = $l3 + 4; if ($t171 < 0 || $t171 + 8 > $__astroCompiler_N) __oob($t171);
$t172 = $l0 + 4; $t173 = unpack('P', $__astroCompiler_M, $t171)[1]; if ($t172 < 0 || $t172 + 8 > $__astroCompiler_N) __oob($t172);
__st64($__astroCompiler_M, $t172, $t173);
$t174 = $l0; $t175 = $l6; if ($t174 < 0 || $t174 + 4 > $__astroCompiler_N) __oob($t174);
$__astroCompiler_M[$t174] = chr($t175 & 255); $__astroCompiler_M[$t174 + 1] = chr(($t175 >> 8) & 255); $__astroCompiler_M[$t174 + 2] = chr(($t175 >> 16) & 255); $__astroCompiler_M[$t174 + 3] = chr(($t175 >> 24) & 255);
break 4;
} while (false);
C8756::f8756($l3, $l5, $l2);
$t176 = $l3; if ($t176 < 0 || $t176 + 4 > $__astroCompiler_N) __oob($t176);
$l6 = unpack('V', $__astroCompiler_M, $t176)[1];
$t177 = ($l6 === 4294967294);
if ($t177) { break 1; }
$t178 = $l3 + 28; if ($t178 < 0 || $t178 + 4 > $__astroCompiler_N) __oob($t178);
$t179 = $l0 + 28; $t180 = unpack('V', $__astroCompiler_M, $t178)[1]; if ($t179 < 0 || $t179 + 4 > $__astroCompiler_N) __oob($t179);
$__astroCompiler_M[$t179] = chr($t180 & 255); $__astroCompiler_M[$t179 + 1] = chr(($t180 >> 8) & 255); $__astroCompiler_M[$t179 + 2] = chr(($t180 >> 16) & 255); $__astroCompiler_M[$t179 + 3] = chr(($t180 >> 24) & 255);
$t181 = $l3 + 20; if ($t181 < 0 || $t181 + 8 > $__astroCompiler_N) __oob($t181);
$t182 = $l0 + 20; $t183 = unpack('P', $__astroCompiler_M, $t181)[1]; if ($t182 < 0 || $t182 + 8 > $__astroCompiler_N) __oob($t182);
__st64($__astroCompiler_M, $t182, $t183);
$t184 = $l3 + 12; if ($t184 < 0 || $t184 + 8 > $__astroCompiler_N) __oob($t184);
$t185 = $l0 + 12; $t186 = unpack('P', $__astroCompiler_M, $t184)[1]; if ($t185 < 0 || $t185 + 8 > $__astroCompiler_N) __oob($t185);
__st64($__astroCompiler_M, $t185, $t186);
$t187 = $l3 + 4; if ($t187 < 0 || $t187 + 8 > $__astroCompiler_N) __oob($t187);
$t188 = $l0 + 4; $t189 = unpack('P', $__astroCompiler_M, $t187)[1]; if ($t188 < 0 || $t188 + 8 > $__astroCompiler_N) __oob($t188);
__st64($__astroCompiler_M, $t188, $t189);
$t190 = $l0; $t191 = $l6; if ($t190 < 0 || $t190 + 4 > $__astroCompiler_N) __oob($t190);
$__astroCompiler_M[$t190] = chr($t191 & 255); $__astroCompiler_M[$t190 + 1] = chr(($t191 >> 8) & 255); $__astroCompiler_M[$t190 + 2] = chr(($t191 >> 16) & 255); $__astroCompiler_M[$t190 + 3] = chr(($t191 >> 24) & 255);
break 3;
} while (false);
C7476::f7476($l3, $l2, 47, 1);
do {
$t192 = $l3; if ($t192 < 0 || $t192 + 4 > $__astroCompiler_N) __oob($t192);
$l6 = unpack('V', $__astroCompiler_M, $t192)[1];
$t193 = ($l6 === 4294967294);
if ($t193) { break 1; }
$t194 = $l3 + 28; if ($t194 < 0 || $t194 + 4 > $__astroCompiler_N) __oob($t194);
$t195 = $l0 + 28; $t196 = unpack('V', $__astroCompiler_M, $t194)[1]; if ($t195 < 0 || $t195 + 4 > $__astroCompiler_N) __oob($t195);
$__astroCompiler_M[$t195] = chr($t196 & 255); $__astroCompiler_M[$t195 + 1] = chr(($t196 >> 8) & 255); $__astroCompiler_M[$t195 + 2] = chr(($t196 >> 16) & 255); $__astroCompiler_M[$t195 + 3] = chr(($t196 >> 24) & 255);
$t197 = $l3 + 20; if ($t197 < 0 || $t197 + 8 > $__astroCompiler_N) __oob($t197);
$t198 = $l0 + 20; $t199 = unpack('P', $__astroCompiler_M, $t197)[1]; if ($t198 < 0 || $t198 + 8 > $__astroCompiler_N) __oob($t198);
__st64($__astroCompiler_M, $t198, $t199);
$t200 = $l3 + 12; if ($t200 < 0 || $t200 + 8 > $__astroCompiler_N) __oob($t200);
$t201 = $l0 + 12; $t202 = unpack('P', $__astroCompiler_M, $t200)[1]; if ($t201 < 0 || $t201 + 8 > $__astroCompiler_N) __oob($t201);
__st64($__astroCompiler_M, $t201, $t202);
$t203 = $l3 + 4; if ($t203 < 0 || $t203 + 8 > $__astroCompiler_N) __oob($t203);
$t204 = $l0 + 4; $t205 = unpack('P', $__astroCompiler_M, $t203)[1]; if ($t204 < 0 || $t204 + 8 > $__astroCompiler_N) __oob($t204);
__st64($__astroCompiler_M, $t204, $t205);
$t206 = $l0; $t207 = $l6; if ($t206 < 0 || $t206 + 4 > $__astroCompiler_N) __oob($t206);
$__astroCompiler_M[$t206] = chr($t207 & 255); $__astroCompiler_M[$t206 + 1] = chr(($t207 >> 8) & 255); $__astroCompiler_M[$t206 + 2] = chr(($t207 >> 16) & 255); $__astroCompiler_M[$t206 + 3] = chr(($t207 >> 24) & 255);
break 3;
} while (false);
C8755::f8755($l3, ($l1 + 24) & 0xFFFFFFFF, $l2);
do {
$t208 = $l3; if ($t208 < 0 || $t208 + 4 > $__astroCompiler_N) __oob($t208);
$l1 = unpack('V', $__astroCompiler_M, $t208)[1];
$t209 = ($l1 === 4294967294);
if ($t209) { break 1; }
$t210 = $l3 + 28; if ($t210 < 0 || $t210 + 4 > $__astroCompiler_N) __oob($t210);
$t211 = $l0 + 28; $t212 = unpack('V', $__astroCompiler_M, $t210)[1]; if ($t211 < 0 || $t211 + 4 > $__astroCompiler_N) __oob($t211);
$__astroCompiler_M[$t211] = chr($t212 & 255); $__astroCompiler_M[$t211 + 1] = chr(($t212 >> 8) & 255); $__astroCompiler_M[$t211 + 2] = chr(($t212 >> 16) & 255); $__astroCompiler_M[$t211 + 3] = chr(($t212 >> 24) & 255);
$t213 = $l3 + 20; if ($t213 < 0 || $t213 + 8 > $__astroCompiler_N) __oob($t213);
$t214 = $l0 + 20; $t215 = unpack('P', $__astroCompiler_M, $t213)[1]; if ($t214 < 0 || $t214 + 8 > $__astroCompiler_N) __oob($t214);
__st64($__astroCompiler_M, $t214, $t215);
$t216 = $l3 + 12; if ($t216 < 0 || $t216 + 8 > $__astroCompiler_N) __oob($t216);
$t217 = $l0 + 12; $t218 = unpack('P', $__astroCompiler_M, $t216)[1]; if ($t217 < 0 || $t217 + 8 > $__astroCompiler_N) __oob($t217);
__st64($__astroCompiler_M, $t217, $t218);
$t219 = $l3 + 4; if ($t219 < 0 || $t219 + 8 > $__astroCompiler_N) __oob($t219);
$t220 = $l0 + 4; $t221 = unpack('P', $__astroCompiler_M, $t219)[1]; if ($t220 < 0 || $t220 + 8 > $__astroCompiler_N) __oob($t220);
__st64($__astroCompiler_M, $t220, $t221);
$t222 = $l0; $t223 = $l1; if ($t222 < 0 || $t222 + 4 > $__astroCompiler_N) __oob($t222);
$__astroCompiler_M[$t222] = chr($t223 & 255); $__astroCompiler_M[$t222 + 1] = chr(($t223 >> 8) & 255); $__astroCompiler_M[$t222 + 2] = chr(($t223 >> 16) & 255); $__astroCompiler_M[$t222 + 3] = chr(($t223 >> 24) & 255);
break 3;
} while (false);
$t224 = $l0; $t225 = 4294967294; if ($t224 < 0 || $t224 + 4 > $__astroCompiler_N) __oob($t224);
$__astroCompiler_M[$t224] = chr($t225 & 255); $__astroCompiler_M[$t224 + 1] = chr(($t225 >> 8) & 255); $__astroCompiler_M[$t224 + 2] = chr(($t225 >> 16) & 255); $__astroCompiler_M[$t224 + 3] = chr(($t225 >> 24) & 255);
break 2;
} while (false);
do {
do {
do {
do {
$t226 = C10359::f10359($l6);
$t227 = $t226;
if ($t227) { break 1; }
do {
$t228 = C10361::f10361($l1);
$t229 = ($t228 === 0);
if ($t229) { break 1; }
$t230 = C10361::f10361(($l1 + 24) & 0xFFFFFFFF);
$t231 = $t230;
if ($t231) { break 2; }
} while (false);
$t232 = C10362::f10362($l6, 1209996);
$t233 = $l4 & $t232;
if ($t233) { break 1; }
do {
$t234 = $l1 + 104; if ($t234 < 0 || $t234 + 1 > $__astroCompiler_N) __oob($t234);
$l6 = ord($__astroCompiler_M[$t234]);
$t235 = $l6 & 1;
if ($t235) { break 1; }
do {
do {
$t236 = C10361::f10361($l1);
$t237 = $t236;
if ($t237) { break 1; }
$t238 = $l3 + 16; $t239 = 0; if ($t238 < 0 || $t238 + 4 > $__astroCompiler_N) __oob($t238);
$__astroCompiler_M[$t238] = chr($t239 & 255); $__astroCompiler_M[$t238 + 1] = chr(($t239 >> 8) & 255); $__astroCompiler_M[$t238 + 2] = chr(($t239 >> 16) & 255); $__astroCompiler_M[$t238 + 3] = chr(($t239 >> 24) & 255);
$t240 = C10360::f10360(($l1 + 84) & 0xFFFFFFFF, $l3);
$l4 = $t240;
C9298::f9298($l3);
$t241 = ($l4 === 0);
if ($t241) { break 2; }
} while (false);
C11769::f11769(1210027, 201, 1210128);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C8874::f8874($l3, $l2, 1210012, 9);
do {
$t242 = $l3; if ($t242 < 0 || $t242 + 4 > $__astroCompiler_N) __oob($t242);
$l4 = unpack('V', $__astroCompiler_M, $t242)[1];
$t243 = ($l4 === 4294967294);
if ($t243) { break 1; }
$t244 = $l3 + 28; if ($t244 < 0 || $t244 + 4 > $__astroCompiler_N) __oob($t244);
$t245 = $l0 + 28; $t246 = unpack('V', $__astroCompiler_M, $t244)[1]; if ($t245 < 0 || $t245 + 4 > $__astroCompiler_N) __oob($t245);
$__astroCompiler_M[$t245] = chr($t246 & 255); $__astroCompiler_M[$t245 + 1] = chr(($t246 >> 8) & 255); $__astroCompiler_M[$t245 + 2] = chr(($t246 >> 16) & 255); $__astroCompiler_M[$t245 + 3] = chr(($t246 >> 24) & 255);
$t247 = $l3 + 20; if ($t247 < 0 || $t247 + 8 > $__astroCompiler_N) __oob($t247);
$t248 = $l0 + 20; $t249 = unpack('P', $__astroCompiler_M, $t247)[1]; if ($t248 < 0 || $t248 + 8 > $__astroCompiler_N) __oob($t248);
__st64($__astroCompiler_M, $t248, $t249);
$t250 = $l3 + 12; if ($t250 < 0 || $t250 + 8 > $__astroCompiler_N) __oob($t250);
$t251 = $l0 + 12; $t252 = unpack('P', $__astroCompiler_M, $t250)[1]; if ($t251 < 0 || $t251 + 8 > $__astroCompiler_N) __oob($t251);
__st64($__astroCompiler_M, $t251, $t252);
$t253 = $l3 + 4; if ($t253 < 0 || $t253 + 8 > $__astroCompiler_N) __oob($t253);
$t254 = $l0 + 4; $t255 = unpack('P', $__astroCompiler_M, $t253)[1]; if ($t254 < 0 || $t254 + 8 > $__astroCompiler_N) __oob($t254);
__st64($__astroCompiler_M, $t254, $t255);
$t256 = $l0; $t257 = $l4; if ($t256 < 0 || $t256 + 4 > $__astroCompiler_N) __oob($t256);
$__astroCompiler_M[$t256] = chr($t257 & 255); $__astroCompiler_M[$t256 + 1] = chr(($t257 >> 8) & 255); $__astroCompiler_M[$t256 + 2] = chr(($t257 >> 16) & 255); $__astroCompiler_M[$t256 + 3] = chr(($t257 >> 24) & 255);
break 7;
} while (false);
do {
$t258 = (($l6 & 2) === 0);
if ($t258) { break 1; }
C8874::f8874($l3, $l2, 1210021, 6);
$t259 = $l3; if ($t259 < 0 || $t259 + 4 > $__astroCompiler_N) __oob($t259);
$l6 = unpack('V', $__astroCompiler_M, $t259)[1];
$t260 = ($l6 === 4294967294);
if ($t260) { break 1; }
$t261 = $l3 + 28; if ($t261 < 0 || $t261 + 4 > $__astroCompiler_N) __oob($t261);
$t262 = $l0 + 28; $t263 = unpack('V', $__astroCompiler_M, $t261)[1]; if ($t262 < 0 || $t262 + 4 > $__astroCompiler_N) __oob($t262);
$__astroCompiler_M[$t262] = chr($t263 & 255); $__astroCompiler_M[$t262 + 1] = chr(($t263 >> 8) & 255); $__astroCompiler_M[$t262 + 2] = chr(($t263 >> 16) & 255); $__astroCompiler_M[$t262 + 3] = chr(($t263 >> 24) & 255);
$t264 = $l3 + 20; if ($t264 < 0 || $t264 + 8 > $__astroCompiler_N) __oob($t264);
$t265 = $l0 + 20; $t266 = unpack('P', $__astroCompiler_M, $t264)[1]; if ($t265 < 0 || $t265 + 8 > $__astroCompiler_N) __oob($t265);
__st64($__astroCompiler_M, $t265, $t266);
$t267 = $l3 + 12; if ($t267 < 0 || $t267 + 8 > $__astroCompiler_N) __oob($t267);
$t268 = $l0 + 12; $t269 = unpack('P', $__astroCompiler_M, $t267)[1]; if ($t268 < 0 || $t268 + 8 > $__astroCompiler_N) __oob($t268);
__st64($__astroCompiler_M, $t268, $t269);
$t270 = $l3 + 4; if ($t270 < 0 || $t270 + 8 > $__astroCompiler_N) __oob($t270);
$t271 = $l0 + 4; $t272 = unpack('P', $__astroCompiler_M, $t270)[1]; if ($t271 < 0 || $t271 + 8 > $__astroCompiler_N) __oob($t271);
__st64($__astroCompiler_M, $t271, $t272);
$t273 = $l0; $t274 = $l6; if ($t273 < 0 || $t273 + 4 > $__astroCompiler_N) __oob($t273);
$__astroCompiler_M[$t273] = chr($t274 & 255); $__astroCompiler_M[$t273 + 1] = chr(($t274 >> 8) & 255); $__astroCompiler_M[$t273 + 2] = chr(($t274 >> 16) & 255); $__astroCompiler_M[$t273 + 3] = chr(($t274 >> 24) & 255);
break 7;
} while (false);
$t275 = $l3 + 16; $t276 = 0; if ($t275 < 0 || $t275 + 4 > $__astroCompiler_N) __oob($t275);
$__astroCompiler_M[$t275] = chr($t276 & 255); $__astroCompiler_M[$t275 + 1] = chr(($t276 >> 8) & 255); $__astroCompiler_M[$t275 + 2] = chr(($t276 >> 16) & 255); $__astroCompiler_M[$t275 + 3] = chr(($t276 >> 24) & 255);
$t277 = C10360::f10360($l5, $l3);
$l6 = $t277;
C9298::f9298($l3);
do {
$t278 = ($l6 === 0);
if ($t278) { break 1; }
C7486::f7486($l3, $l2, 32);
do {
$t279 = $l3; if ($t279 < 0 || $t279 + 4 > $__astroCompiler_N) __oob($t279);
$l6 = unpack('V', $__astroCompiler_M, $t279)[1];
$t280 = ($l6 === 4294967294);
if ($t280) { break 1; }
$t281 = $l3 + 28; if ($t281 < 0 || $t281 + 4 > $__astroCompiler_N) __oob($t281);
$t282 = $l0 + 28; $t283 = unpack('V', $__astroCompiler_M, $t281)[1]; if ($t282 < 0 || $t282 + 4 > $__astroCompiler_N) __oob($t282);
$__astroCompiler_M[$t282] = chr($t283 & 255); $__astroCompiler_M[$t282 + 1] = chr(($t283 >> 8) & 255); $__astroCompiler_M[$t282 + 2] = chr(($t283 >> 16) & 255); $__astroCompiler_M[$t282 + 3] = chr(($t283 >> 24) & 255);
$t284 = $l3 + 20; if ($t284 < 0 || $t284 + 8 > $__astroCompiler_N) __oob($t284);
$t285 = $l0 + 20; $t286 = unpack('P', $__astroCompiler_M, $t284)[1]; if ($t285 < 0 || $t285 + 8 > $__astroCompiler_N) __oob($t285);
__st64($__astroCompiler_M, $t285, $t286);
$t287 = $l3 + 12; if ($t287 < 0 || $t287 + 8 > $__astroCompiler_N) __oob($t287);
$t288 = $l0 + 12; $t289 = unpack('P', $__astroCompiler_M, $t287)[1]; if ($t288 < 0 || $t288 + 8 > $__astroCompiler_N) __oob($t288);
__st64($__astroCompiler_M, $t288, $t289);
$t290 = $l3 + 4; if ($t290 < 0 || $t290 + 8 > $__astroCompiler_N) __oob($t290);
$t291 = $l0 + 4; $t292 = unpack('P', $__astroCompiler_M, $t290)[1]; if ($t291 < 0 || $t291 + 8 > $__astroCompiler_N) __oob($t291);
__st64($__astroCompiler_M, $t291, $t292);
$t293 = $l0; $t294 = $l6; if ($t293 < 0 || $t293 + 4 > $__astroCompiler_N) __oob($t293);
$__astroCompiler_M[$t293] = chr($t294 & 255); $__astroCompiler_M[$t293 + 1] = chr(($t294 >> 8) & 255); $__astroCompiler_M[$t293 + 2] = chr(($t294 >> 16) & 255); $__astroCompiler_M[$t293 + 3] = chr(($t294 >> 24) & 255);
break 8;
} while (false);
C8756::f8756($l3, $l5, $l2);
$t295 = $l3; if ($t295 < 0 || $t295 + 4 > $__astroCompiler_N) __oob($t295);
$l6 = unpack('V', $__astroCompiler_M, $t295)[1];
$t296 = ($l6 === 4294967294);
if ($t296) { break 1; }
$t297 = $l3 + 28; if ($t297 < 0 || $t297 + 4 > $__astroCompiler_N) __oob($t297);
$t298 = $l0 + 28; $t299 = unpack('V', $__astroCompiler_M, $t297)[1]; if ($t298 < 0 || $t298 + 4 > $__astroCompiler_N) __oob($t298);
$__astroCompiler_M[$t298] = chr($t299 & 255); $__astroCompiler_M[$t298 + 1] = chr(($t299 >> 8) & 255); $__astroCompiler_M[$t298 + 2] = chr(($t299 >> 16) & 255); $__astroCompiler_M[$t298 + 3] = chr(($t299 >> 24) & 255);
$t300 = $l3 + 20; if ($t300 < 0 || $t300 + 8 > $__astroCompiler_N) __oob($t300);
$t301 = $l0 + 20; $t302 = unpack('P', $__astroCompiler_M, $t300)[1]; if ($t301 < 0 || $t301 + 8 > $__astroCompiler_N) __oob($t301);
__st64($__astroCompiler_M, $t301, $t302);
$t303 = $l3 + 12; if ($t303 < 0 || $t303 + 8 > $__astroCompiler_N) __oob($t303);
$t304 = $l0 + 12; $t305 = unpack('P', $__astroCompiler_M, $t303)[1]; if ($t304 < 0 || $t304 + 8 > $__astroCompiler_N) __oob($t304);
__st64($__astroCompiler_M, $t304, $t305);
$t306 = $l3 + 4; if ($t306 < 0 || $t306 + 8 > $__astroCompiler_N) __oob($t306);
$t307 = $l0 + 4; $t308 = unpack('P', $__astroCompiler_M, $t306)[1]; if ($t307 < 0 || $t307 + 8 > $__astroCompiler_N) __oob($t307);
__st64($__astroCompiler_M, $t307, $t308);
$t309 = $l0; $t310 = $l6; if ($t309 < 0 || $t309 + 4 > $__astroCompiler_N) __oob($t309);
$__astroCompiler_M[$t309] = chr($t310 & 255); $__astroCompiler_M[$t309 + 1] = chr(($t310 >> 8) & 255); $__astroCompiler_M[$t309 + 2] = chr(($t310 >> 16) & 255); $__astroCompiler_M[$t309 + 3] = chr(($t310 >> 24) & 255);
break 7;
} while (false);
C7476::f7476($l3, $l2, 47, 1);
do {
$t311 = $l3; if ($t311 < 0 || $t311 + 4 > $__astroCompiler_N) __oob($t311);
$l6 = unpack('V', $__astroCompiler_M, $t311)[1];
$t312 = ($l6 === 4294967294);
if ($t312) { break 1; }
$t313 = $l3 + 28; if ($t313 < 0 || $t313 + 4 > $__astroCompiler_N) __oob($t313);
$t314 = $l0 + 28; $t315 = unpack('V', $__astroCompiler_M, $t313)[1]; if ($t314 < 0 || $t314 + 4 > $__astroCompiler_N) __oob($t314);
$__astroCompiler_M[$t314] = chr($t315 & 255); $__astroCompiler_M[$t314 + 1] = chr(($t315 >> 8) & 255); $__astroCompiler_M[$t314 + 2] = chr(($t315 >> 16) & 255); $__astroCompiler_M[$t314 + 3] = chr(($t315 >> 24) & 255);
$t316 = $l3 + 20; if ($t316 < 0 || $t316 + 8 > $__astroCompiler_N) __oob($t316);
$t317 = $l0 + 20; $t318 = unpack('P', $__astroCompiler_M, $t316)[1]; if ($t317 < 0 || $t317 + 8 > $__astroCompiler_N) __oob($t317);
__st64($__astroCompiler_M, $t317, $t318);
$t319 = $l3 + 12; if ($t319 < 0 || $t319 + 8 > $__astroCompiler_N) __oob($t319);
$t320 = $l0 + 12; $t321 = unpack('P', $__astroCompiler_M, $t319)[1]; if ($t320 < 0 || $t320 + 8 > $__astroCompiler_N) __oob($t320);
__st64($__astroCompiler_M, $t320, $t321);
$t322 = $l3 + 4; if ($t322 < 0 || $t322 + 8 > $__astroCompiler_N) __oob($t322);
$t323 = $l0 + 4; $t324 = unpack('P', $__astroCompiler_M, $t322)[1]; if ($t323 < 0 || $t323 + 8 > $__astroCompiler_N) __oob($t323);
__st64($__astroCompiler_M, $t323, $t324);
$t325 = $l0; $t326 = $l6; if ($t325 < 0 || $t325 + 4 > $__astroCompiler_N) __oob($t325);
$__astroCompiler_M[$t325] = chr($t326 & 255); $__astroCompiler_M[$t325 + 1] = chr(($t326 >> 8) & 255); $__astroCompiler_M[$t325 + 2] = chr(($t326 >> 16) & 255); $__astroCompiler_M[$t325 + 3] = chr(($t326 >> 24) & 255);
break 7;
} while (false);
C8755::f8755($l3, ($l1 + 24) & 0xFFFFFFFF, $l2);
$t327 = $l3; if ($t327 < 0 || $t327 + 4 > $__astroCompiler_N) __oob($t327);
$l1 = unpack('V', $__astroCompiler_M, $t327)[1];
$t328 = ($l1 === 4294967294);
if ($t328) { break 5; }
$t329 = $l3 + 28; if ($t329 < 0 || $t329 + 4 > $__astroCompiler_N) __oob($t329);
$t330 = $l0 + 28; $t331 = unpack('V', $__astroCompiler_M, $t329)[1]; if ($t330 < 0 || $t330 + 4 > $__astroCompiler_N) __oob($t330);
$__astroCompiler_M[$t330] = chr($t331 & 255); $__astroCompiler_M[$t330 + 1] = chr(($t331 >> 8) & 255); $__astroCompiler_M[$t330 + 2] = chr(($t331 >> 16) & 255); $__astroCompiler_M[$t330 + 3] = chr(($t331 >> 24) & 255);
$t332 = $l3 + 20; if ($t332 < 0 || $t332 + 8 > $__astroCompiler_N) __oob($t332);
$t333 = $l0 + 20; $t334 = unpack('P', $__astroCompiler_M, $t332)[1]; if ($t333 < 0 || $t333 + 8 > $__astroCompiler_N) __oob($t333);
__st64($__astroCompiler_M, $t333, $t334);
$t335 = $l3 + 12; if ($t335 < 0 || $t335 + 8 > $__astroCompiler_N) __oob($t335);
$t336 = $l0 + 12; $t337 = unpack('P', $__astroCompiler_M, $t335)[1]; if ($t336 < 0 || $t336 + 8 > $__astroCompiler_N) __oob($t336);
__st64($__astroCompiler_M, $t336, $t337);
$t338 = $l3 + 4; if ($t338 < 0 || $t338 + 8 > $__astroCompiler_N) __oob($t338);
$t339 = $l0 + 4; $t340 = unpack('P', $__astroCompiler_M, $t338)[1]; if ($t339 < 0 || $t339 + 8 > $__astroCompiler_N) __oob($t339);
__st64($__astroCompiler_M, $t339, $t340);
$t341 = $l0; $t342 = $l1; if ($t341 < 0 || $t341 + 4 > $__astroCompiler_N) __oob($t341);
$__astroCompiler_M[$t341] = chr($t342 & 255); $__astroCompiler_M[$t341 + 1] = chr(($t342 >> 8) & 255); $__astroCompiler_M[$t341 + 2] = chr(($t342 >> 16) & 255); $__astroCompiler_M[$t341 + 3] = chr(($t342 >> 24) & 255);
break 6;
} while (false);
$t343 = C10361::f10361(($l1 + 24) & 0xFFFFFFFF);
$t344 = ($t343 === 0);
if ($t344) { break 2; }
break 3;
} while (false);
do {
$t345 = ($l4 === 0);
if ($t345) { break 1; }
C10363::f10363($l3, $l1);
C10363::f10363(($l3 + 24) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
C10364::f10364(($l3 + 48) & 0xFFFFFFFF, $l6);
C9113::f9113(($l3 + 64) & 0xFFFFFFFF, $l3, $l2, 6);
do {
$t346 = $l3 + 64; if ($t346 < 0 || $t346 + 4 > $__astroCompiler_N) __oob($t346);
$l1 = unpack('V', $__astroCompiler_M, $t346)[1];
$t347 = ($l1 === 4294967294);
if ($t347) { break 1; }
$t348 = $l3 + 92; if ($t348 < 0 || $t348 + 4 > $__astroCompiler_N) __oob($t348);
$t349 = $l0 + 28; $t350 = unpack('V', $__astroCompiler_M, $t348)[1]; if ($t349 < 0 || $t349 + 4 > $__astroCompiler_N) __oob($t349);
$__astroCompiler_M[$t349] = chr($t350 & 255); $__astroCompiler_M[$t349 + 1] = chr(($t350 >> 8) & 255); $__astroCompiler_M[$t349 + 2] = chr(($t350 >> 16) & 255); $__astroCompiler_M[$t349 + 3] = chr(($t350 >> 24) & 255);
$t351 = $l3 + 84; if ($t351 < 0 || $t351 + 8 > $__astroCompiler_N) __oob($t351);
$t352 = $l0 + 20; $t353 = unpack('P', $__astroCompiler_M, $t351)[1]; if ($t352 < 0 || $t352 + 8 > $__astroCompiler_N) __oob($t352);
__st64($__astroCompiler_M, $t352, $t353);
$t354 = $l3 + 76; if ($t354 < 0 || $t354 + 8 > $__astroCompiler_N) __oob($t354);
$t355 = $l0 + 12; $t356 = unpack('P', $__astroCompiler_M, $t354)[1]; if ($t355 < 0 || $t355 + 8 > $__astroCompiler_N) __oob($t355);
__st64($__astroCompiler_M, $t355, $t356);
$t357 = $l3 + 68; if ($t357 < 0 || $t357 + 8 > $__astroCompiler_N) __oob($t357);
$t358 = $l0 + 4; $t359 = unpack('P', $__astroCompiler_M, $t357)[1]; if ($t358 < 0 || $t358 + 8 > $__astroCompiler_N) __oob($t358);
__st64($__astroCompiler_M, $t358, $t359);
$t360 = $l0; $t361 = $l1; if ($t360 < 0 || $t360 + 4 > $__astroCompiler_N) __oob($t360);
$__astroCompiler_M[$t360] = chr($t361 & 255); $__astroCompiler_M[$t360 + 1] = chr(($t361 >> 8) & 255); $__astroCompiler_M[$t360 + 2] = chr(($t361 >> 16) & 255); $__astroCompiler_M[$t360 + 3] = chr(($t361 >> 24) & 255);
C9417::f9417($l3);
break 6;
} while (false);
C9417::f9417($l3);
break 4;
} while (false);
C11769::f11769(1210027, 201, 1210160);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t362 = $l3 + 16; $t363 = 0; if ($t362 < 0 || $t362 + 4 > $__astroCompiler_N) __oob($t362);
$__astroCompiler_M[$t362] = chr($t363 & 255); $__astroCompiler_M[$t362 + 1] = chr(($t363 >> 8) & 255); $__astroCompiler_M[$t362 + 2] = chr(($t363 >> 16) & 255); $__astroCompiler_M[$t362 + 3] = chr(($t363 >> 24) & 255);
$t364 = C10360::f10360($l5, $l3);
$l4 = $t364;
C9298::f9298($l3);
$t365 = $l4;
if ($t365) { break 1; }
C8755::f8755($l3, $l1, $l2);
do {
$t366 = $l3; if ($t366 < 0 || $t366 + 4 > $__astroCompiler_N) __oob($t366);
$l4 = unpack('V', $__astroCompiler_M, $t366)[1];
$t367 = ($l4 === 4294967294);
if ($t367) { break 1; }
$t368 = $l3 + 28; if ($t368 < 0 || $t368 + 4 > $__astroCompiler_N) __oob($t368);
$t369 = $l0 + 28; $t370 = unpack('V', $__astroCompiler_M, $t368)[1]; if ($t369 < 0 || $t369 + 4 > $__astroCompiler_N) __oob($t369);
$__astroCompiler_M[$t369] = chr($t370 & 255); $__astroCompiler_M[$t369 + 1] = chr(($t370 >> 8) & 255); $__astroCompiler_M[$t369 + 2] = chr(($t370 >> 16) & 255); $__astroCompiler_M[$t369 + 3] = chr(($t370 >> 24) & 255);
$t371 = $l3 + 20; if ($t371 < 0 || $t371 + 8 > $__astroCompiler_N) __oob($t371);
$t372 = $l0 + 20; $t373 = unpack('P', $__astroCompiler_M, $t371)[1]; if ($t372 < 0 || $t372 + 8 > $__astroCompiler_N) __oob($t372);
__st64($__astroCompiler_M, $t372, $t373);
$t374 = $l3 + 12; if ($t374 < 0 || $t374 + 8 > $__astroCompiler_N) __oob($t374);
$t375 = $l0 + 12; $t376 = unpack('P', $__astroCompiler_M, $t374)[1]; if ($t375 < 0 || $t375 + 8 > $__astroCompiler_N) __oob($t375);
__st64($__astroCompiler_M, $t375, $t376);
$t377 = $l3 + 4; if ($t377 < 0 || $t377 + 8 > $__astroCompiler_N) __oob($t377);
$t378 = $l0 + 4; $t379 = unpack('P', $__astroCompiler_M, $t377)[1]; if ($t378 < 0 || $t378 + 8 > $__astroCompiler_N) __oob($t378);
__st64($__astroCompiler_M, $t378, $t379);
$t380 = $l0; $t381 = $l4; if ($t380 < 0 || $t380 + 4 > $__astroCompiler_N) __oob($t380);
$__astroCompiler_M[$t380] = chr($t381 & 255); $__astroCompiler_M[$t380 + 1] = chr(($t381 >> 8) & 255); $__astroCompiler_M[$t380 + 2] = chr(($t381 >> 16) & 255); $__astroCompiler_M[$t380 + 3] = chr(($t381 >> 24) & 255);
break 4;
} while (false);
C7476::f7476($l3, $l2, 47, 1);
do {
$t382 = $l3; if ($t382 < 0 || $t382 + 4 > $__astroCompiler_N) __oob($t382);
$l4 = unpack('V', $__astroCompiler_M, $t382)[1];
$t383 = ($l4 === 4294967294);
if ($t383) { break 1; }
$t384 = $l3 + 28; if ($t384 < 0 || $t384 + 4 > $__astroCompiler_N) __oob($t384);
$t385 = $l0 + 28; $t386 = unpack('V', $__astroCompiler_M, $t384)[1]; if ($t385 < 0 || $t385 + 4 > $__astroCompiler_N) __oob($t385);
$__astroCompiler_M[$t385] = chr($t386 & 255); $__astroCompiler_M[$t385 + 1] = chr(($t386 >> 8) & 255); $__astroCompiler_M[$t385 + 2] = chr(($t386 >> 16) & 255); $__astroCompiler_M[$t385 + 3] = chr(($t386 >> 24) & 255);
$t387 = $l3 + 20; if ($t387 < 0 || $t387 + 8 > $__astroCompiler_N) __oob($t387);
$t388 = $l0 + 20; $t389 = unpack('P', $__astroCompiler_M, $t387)[1]; if ($t388 < 0 || $t388 + 8 > $__astroCompiler_N) __oob($t388);
__st64($__astroCompiler_M, $t388, $t389);
$t390 = $l3 + 12; if ($t390 < 0 || $t390 + 8 > $__astroCompiler_N) __oob($t390);
$t391 = $l0 + 12; $t392 = unpack('P', $__astroCompiler_M, $t390)[1]; if ($t391 < 0 || $t391 + 8 > $__astroCompiler_N) __oob($t391);
__st64($__astroCompiler_M, $t391, $t392);
$t393 = $l3 + 4; if ($t393 < 0 || $t393 + 8 > $__astroCompiler_N) __oob($t393);
$t394 = $l0 + 4; $t395 = unpack('P', $__astroCompiler_M, $t393)[1]; if ($t394 < 0 || $t394 + 8 > $__astroCompiler_N) __oob($t394);
__st64($__astroCompiler_M, $t394, $t395);
$t396 = $l0; $t397 = $l4; if ($t396 < 0 || $t396 + 4 > $__astroCompiler_N) __oob($t396);
$__astroCompiler_M[$t396] = chr($t397 & 255); $__astroCompiler_M[$t396 + 1] = chr(($t397 >> 8) & 255); $__astroCompiler_M[$t396 + 2] = chr(($t397 >> 16) & 255); $__astroCompiler_M[$t396 + 3] = chr(($t397 >> 24) & 255);
break 4;
} while (false);
C8874::f8874($l3, $l2, 1210012, 9);
do {
$t398 = $l3; if ($t398 < 0 || $t398 + 4 > $__astroCompiler_N) __oob($t398);
$l4 = unpack('V', $__astroCompiler_M, $t398)[1];
$t399 = ($l4 === 4294967294);
if ($t399) { break 1; }
$t400 = $l3 + 28; if ($t400 < 0 || $t400 + 4 > $__astroCompiler_N) __oob($t400);
$t401 = $l0 + 28; $t402 = unpack('V', $__astroCompiler_M, $t400)[1]; if ($t401 < 0 || $t401 + 4 > $__astroCompiler_N) __oob($t401);
$__astroCompiler_M[$t401] = chr($t402 & 255); $__astroCompiler_M[$t401 + 1] = chr(($t402 >> 8) & 255); $__astroCompiler_M[$t401 + 2] = chr(($t402 >> 16) & 255); $__astroCompiler_M[$t401 + 3] = chr(($t402 >> 24) & 255);
$t403 = $l3 + 20; if ($t403 < 0 || $t403 + 8 > $__astroCompiler_N) __oob($t403);
$t404 = $l0 + 20; $t405 = unpack('P', $__astroCompiler_M, $t403)[1]; if ($t404 < 0 || $t404 + 8 > $__astroCompiler_N) __oob($t404);
__st64($__astroCompiler_M, $t404, $t405);
$t406 = $l3 + 12; if ($t406 < 0 || $t406 + 8 > $__astroCompiler_N) __oob($t406);
$t407 = $l0 + 12; $t408 = unpack('P', $__astroCompiler_M, $t406)[1]; if ($t407 < 0 || $t407 + 8 > $__astroCompiler_N) __oob($t407);
__st64($__astroCompiler_M, $t407, $t408);
$t409 = $l3 + 4; if ($t409 < 0 || $t409 + 8 > $__astroCompiler_N) __oob($t409);
$t410 = $l0 + 4; $t411 = unpack('P', $__astroCompiler_M, $t409)[1]; if ($t410 < 0 || $t410 + 8 > $__astroCompiler_N) __oob($t410);
__st64($__astroCompiler_M, $t410, $t411);
$t412 = $l0; $t413 = $l4; if ($t412 < 0 || $t412 + 4 > $__astroCompiler_N) __oob($t412);
$__astroCompiler_M[$t412] = chr($t413 & 255); $__astroCompiler_M[$t412 + 1] = chr(($t413 >> 8) & 255); $__astroCompiler_M[$t412 + 2] = chr(($t413 >> 16) & 255); $__astroCompiler_M[$t412 + 3] = chr(($t413 >> 24) & 255);
break 4;
} while (false);
do {
$t414 = (($l6 & 2) === 0);
if ($t414) { break 1; }
C8874::f8874($l3, $l2, 1210021, 6);
$t415 = $l3; if ($t415 < 0 || $t415 + 4 > $__astroCompiler_N) __oob($t415);
$l6 = unpack('V', $__astroCompiler_M, $t415)[1];
$t416 = ($l6 === 4294967294);
if ($t416) { break 1; }
$t417 = $l3 + 28; if ($t417 < 0 || $t417 + 4 > $__astroCompiler_N) __oob($t417);
$t418 = $l0 + 28; $t419 = unpack('V', $__astroCompiler_M, $t417)[1]; if ($t418 < 0 || $t418 + 4 > $__astroCompiler_N) __oob($t418);
$__astroCompiler_M[$t418] = chr($t419 & 255); $__astroCompiler_M[$t418 + 1] = chr(($t419 >> 8) & 255); $__astroCompiler_M[$t418 + 2] = chr(($t419 >> 16) & 255); $__astroCompiler_M[$t418 + 3] = chr(($t419 >> 24) & 255);
$t420 = $l3 + 20; if ($t420 < 0 || $t420 + 8 > $__astroCompiler_N) __oob($t420);
$t421 = $l0 + 20; $t422 = unpack('P', $__astroCompiler_M, $t420)[1]; if ($t421 < 0 || $t421 + 8 > $__astroCompiler_N) __oob($t421);
__st64($__astroCompiler_M, $t421, $t422);
$t423 = $l3 + 12; if ($t423 < 0 || $t423 + 8 > $__astroCompiler_N) __oob($t423);
$t424 = $l0 + 12; $t425 = unpack('P', $__astroCompiler_M, $t423)[1]; if ($t424 < 0 || $t424 + 8 > $__astroCompiler_N) __oob($t424);
__st64($__astroCompiler_M, $t424, $t425);
$t426 = $l3 + 4; if ($t426 < 0 || $t426 + 8 > $__astroCompiler_N) __oob($t426);
$t427 = $l0 + 4; $t428 = unpack('P', $__astroCompiler_M, $t426)[1]; if ($t427 < 0 || $t427 + 8 > $__astroCompiler_N) __oob($t427);
__st64($__astroCompiler_M, $t427, $t428);
$t429 = $l0; $t430 = $l6; if ($t429 < 0 || $t429 + 4 > $__astroCompiler_N) __oob($t429);
$__astroCompiler_M[$t429] = chr($t430 & 255); $__astroCompiler_M[$t429 + 1] = chr(($t430 >> 8) & 255); $__astroCompiler_M[$t429 + 2] = chr(($t430 >> 16) & 255); $__astroCompiler_M[$t429 + 3] = chr(($t430 >> 24) & 255);
break 4;
} while (false);
$t431 = $l3 + 16; $t432 = 0; if ($t431 < 0 || $t431 + 4 > $__astroCompiler_N) __oob($t431);
$__astroCompiler_M[$t431] = chr($t432 & 255); $__astroCompiler_M[$t431 + 1] = chr(($t432 >> 8) & 255); $__astroCompiler_M[$t431 + 2] = chr(($t432 >> 16) & 255); $__astroCompiler_M[$t431 + 3] = chr(($t432 >> 24) & 255);
$l6 = ($l1 + 84) & 0xFFFFFFFF;
$t433 = C10360::f10360($l6, $l3);
$l1 = $t433;
C9298::f9298($l3);
$t434 = ($l1 === 0);
if ($t434) { break 2; }
C7486::f7486($l3, $l2, 32);
do {
$t435 = $l3; if ($t435 < 0 || $t435 + 4 > $__astroCompiler_N) __oob($t435);
$l1 = unpack('V', $__astroCompiler_M, $t435)[1];
$t436 = ($l1 === 4294967294);
if ($t436) { break 1; }
$t437 = $l3 + 28; if ($t437 < 0 || $t437 + 4 > $__astroCompiler_N) __oob($t437);
$t438 = $l0 + 28; $t439 = unpack('V', $__astroCompiler_M, $t437)[1]; if ($t438 < 0 || $t438 + 4 > $__astroCompiler_N) __oob($t438);
$__astroCompiler_M[$t438] = chr($t439 & 255); $__astroCompiler_M[$t438 + 1] = chr(($t439 >> 8) & 255); $__astroCompiler_M[$t438 + 2] = chr(($t439 >> 16) & 255); $__astroCompiler_M[$t438 + 3] = chr(($t439 >> 24) & 255);
$t440 = $l3 + 20; if ($t440 < 0 || $t440 + 8 > $__astroCompiler_N) __oob($t440);
$t441 = $l0 + 20; $t442 = unpack('P', $__astroCompiler_M, $t440)[1]; if ($t441 < 0 || $t441 + 8 > $__astroCompiler_N) __oob($t441);
__st64($__astroCompiler_M, $t441, $t442);
$t443 = $l3 + 12; if ($t443 < 0 || $t443 + 8 > $__astroCompiler_N) __oob($t443);
$t444 = $l0 + 12; $t445 = unpack('P', $__astroCompiler_M, $t443)[1]; if ($t444 < 0 || $t444 + 8 > $__astroCompiler_N) __oob($t444);
__st64($__astroCompiler_M, $t444, $t445);
$t446 = $l3 + 4; if ($t446 < 0 || $t446 + 8 > $__astroCompiler_N) __oob($t446);
$t447 = $l0 + 4; $t448 = unpack('P', $__astroCompiler_M, $t446)[1]; if ($t447 < 0 || $t447 + 8 > $__astroCompiler_N) __oob($t447);
__st64($__astroCompiler_M, $t447, $t448);
$t449 = $l0; $t450 = $l1; if ($t449 < 0 || $t449 + 4 > $__astroCompiler_N) __oob($t449);
$__astroCompiler_M[$t449] = chr($t450 & 255); $__astroCompiler_M[$t449 + 1] = chr(($t450 >> 8) & 255); $__astroCompiler_M[$t449 + 2] = chr(($t450 >> 16) & 255); $__astroCompiler_M[$t449 + 3] = chr(($t450 >> 24) & 255);
break 4;
} while (false);
C8756::f8756($l3, $l6, $l2);
$t451 = $l3; if ($t451 < 0 || $t451 + 4 > $__astroCompiler_N) __oob($t451);
$l1 = unpack('V', $__astroCompiler_M, $t451)[1];
$t452 = ($l1 === 4294967294);
if ($t452) { break 2; }
$t453 = $l3 + 28; if ($t453 < 0 || $t453 + 4 > $__astroCompiler_N) __oob($t453);
$t454 = $l0 + 28; $t455 = unpack('V', $__astroCompiler_M, $t453)[1]; if ($t454 < 0 || $t454 + 4 > $__astroCompiler_N) __oob($t454);
$__astroCompiler_M[$t454] = chr($t455 & 255); $__astroCompiler_M[$t454 + 1] = chr(($t455 >> 8) & 255); $__astroCompiler_M[$t454 + 2] = chr(($t455 >> 16) & 255); $__astroCompiler_M[$t454 + 3] = chr(($t455 >> 24) & 255);
$t456 = $l3 + 20; if ($t456 < 0 || $t456 + 8 > $__astroCompiler_N) __oob($t456);
$t457 = $l0 + 20; $t458 = unpack('P', $__astroCompiler_M, $t456)[1]; if ($t457 < 0 || $t457 + 8 > $__astroCompiler_N) __oob($t457);
__st64($__astroCompiler_M, $t457, $t458);
$t459 = $l3 + 12; if ($t459 < 0 || $t459 + 8 > $__astroCompiler_N) __oob($t459);
$t460 = $l0 + 12; $t461 = unpack('P', $__astroCompiler_M, $t459)[1]; if ($t460 < 0 || $t460 + 8 > $__astroCompiler_N) __oob($t460);
__st64($__astroCompiler_M, $t460, $t461);
$t462 = $l3 + 4; if ($t462 < 0 || $t462 + 8 > $__astroCompiler_N) __oob($t462);
$t463 = $l0 + 4; $t464 = unpack('P', $__astroCompiler_M, $t462)[1]; if ($t463 < 0 || $t463 + 8 > $__astroCompiler_N) __oob($t463);
__st64($__astroCompiler_M, $t463, $t464);
$t465 = $l0; $t466 = $l1; if ($t465 < 0 || $t465 + 4 > $__astroCompiler_N) __oob($t465);
$__astroCompiler_M[$t465] = chr($t466 & 255); $__astroCompiler_M[$t465 + 1] = chr(($t466 >> 8) & 255); $__astroCompiler_M[$t465 + 2] = chr(($t466 >> 16) & 255); $__astroCompiler_M[$t465 + 3] = chr(($t466 >> 24) & 255);
break 3;
} while (false);
C11769::f11769(1210027, 201, 1210144);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t467 = $l0; $t468 = 4294967294; if ($t467 < 0 || $t467 + 4 > $__astroCompiler_N) __oob($t467);
$__astroCompiler_M[$t467] = chr($t468 & 255); $__astroCompiler_M[$t467 + 1] = chr(($t468 >> 8) & 255); $__astroCompiler_M[$t467 + 2] = chr(($t468 >> 16) & 255); $__astroCompiler_M[$t467 + 3] = chr(($t468 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l3 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
