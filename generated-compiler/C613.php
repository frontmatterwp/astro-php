<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C613 {
public static function f613($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C8874::f8874($l3, $l2, 1082221, 10);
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
$t14 = $l0; $t15 = $l4; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
break 2;
} while (false);
C9016::f9016($l3, ($l1 + 80) & 0xFFFFFFFF, $l2);
do {
$t16 = $l3; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l4 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = ($l4 === 4294967294);
if ($t17) { break 1; }
$t18 = $l3 + 28; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = $l0 + 28; $t20 = unpack('V', $__astroCompiler_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l3 + 20; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
$t22 = $l0 + 20; $t23 = unpack('P', $__astroCompiler_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
__st64($__astroCompiler_M, $t22, $t23);
$t24 = $l3 + 12; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
$t25 = $l0 + 12; $t26 = unpack('P', $__astroCompiler_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
__st64($__astroCompiler_M, $t25, $t26);
$t27 = $l3 + 4; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
$t28 = $l0 + 4; $t29 = unpack('P', $__astroCompiler_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
$t30 = $l0; $t31 = $l4; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
break 2;
} while (false);
C7427::f7427($l3, $l2);
do {
$t32 = $l3; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l4 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = ($l4 === 4294967294);
if ($t33) { break 1; }
$t34 = $l3 + 28; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = $l0 + 28; $t36 = unpack('V', $__astroCompiler_M, $t34)[1]; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l3 + 20; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
$t38 = $l0 + 20; $t39 = unpack('P', $__astroCompiler_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
__st64($__astroCompiler_M, $t38, $t39);
$t40 = $l3 + 12; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
$t41 = $l0 + 12; $t42 = unpack('P', $__astroCompiler_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
__st64($__astroCompiler_M, $t41, $t42);
$t43 = $l3 + 4; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
$t44 = $l0 + 4; $t45 = unpack('P', $__astroCompiler_M, $t43)[1]; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
__st64($__astroCompiler_M, $t44, $t45);
$t46 = $l0; $t47 = $l4; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
break 2;
} while (false);
C7486::f7486($l3, $l2, 123);
do {
$t48 = $l3; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l4 = unpack('V', $__astroCompiler_M, $t48)[1];
$t49 = ($l4 === 4294967294);
if ($t49) { break 1; }
$t50 = $l3 + 28; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$t51 = $l0 + 28; $t52 = unpack('V', $__astroCompiler_M, $t50)[1]; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroCompiler_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroCompiler_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l3 + 20; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
$t54 = $l0 + 20; $t55 = unpack('P', $__astroCompiler_M, $t53)[1]; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
__st64($__astroCompiler_M, $t54, $t55);
$t56 = $l3 + 12; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
$t57 = $l0 + 12; $t58 = unpack('P', $__astroCompiler_M, $t56)[1]; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
__st64($__astroCompiler_M, $t57, $t58);
$t59 = $l3 + 4; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
$t60 = $l0 + 4; $t61 = unpack('P', $__astroCompiler_M, $t59)[1]; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
__st64($__astroCompiler_M, $t60, $t61);
$t62 = $l0; $t63 = $l4; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
break 2;
} while (false);
$t64 = $l2 + 231; if ($t64 < 0 || $t64 + 1 > $__astroCompiler_N) __oob($t64);
$t65 = $l2 + 231; $t66 = ((ord($__astroCompiler_M[$t64])) + 2) & 0xFFFFFFFF; if ($t65 < 0 || $t65 + 1 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255);
C8876::f8876($l3, $l2);
do {
$t67 = $l3; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$l4 = unpack('V', $__astroCompiler_M, $t67)[1];
$t68 = ($l4 === 4294967294);
if ($t68) { break 1; }
$t69 = $l3 + 28; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$t70 = $l0 + 28; $t71 = unpack('V', $__astroCompiler_M, $t69)[1]; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l3 + 20; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
$t73 = $l0 + 20; $t74 = unpack('P', $__astroCompiler_M, $t72)[1]; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
__st64($__astroCompiler_M, $t73, $t74);
$t75 = $l3 + 12; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
$t76 = $l0 + 12; $t77 = unpack('P', $__astroCompiler_M, $t75)[1]; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
__st64($__astroCompiler_M, $t76, $t77);
$t78 = $l3 + 4; if ($t78 < 0 || $t78 + 8 > $__astroCompiler_N) __oob($t78);
$t79 = $l0 + 4; $t80 = unpack('P', $__astroCompiler_M, $t78)[1]; if ($t79 < 0 || $t79 + 8 > $__astroCompiler_N) __oob($t79);
__st64($__astroCompiler_M, $t79, $t80);
$t81 = $l0; $t82 = $l4; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255); $__astroCompiler_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroCompiler_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroCompiler_M[$t81 + 3] = chr(($t82 >> 24) & 255);
break 2;
} while (false);
C8874::f8874($l3, $l2, 1082231, 7);
do {
$t83 = $l3; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$l4 = unpack('V', $__astroCompiler_M, $t83)[1];
$t84 = ($l4 === 4294967294);
if ($t84) { break 1; }
$t85 = $l3 + 28; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$t86 = $l0 + 28; $t87 = unpack('V', $__astroCompiler_M, $t85)[1]; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$__astroCompiler_M[$t86] = chr($t87 & 255); $__astroCompiler_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroCompiler_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroCompiler_M[$t86 + 3] = chr(($t87 >> 24) & 255);
$t88 = $l3 + 20; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
$t89 = $l0 + 20; $t90 = unpack('P', $__astroCompiler_M, $t88)[1]; if ($t89 < 0 || $t89 + 8 > $__astroCompiler_N) __oob($t89);
__st64($__astroCompiler_M, $t89, $t90);
$t91 = $l3 + 12; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
$t92 = $l0 + 12; $t93 = unpack('P', $__astroCompiler_M, $t91)[1]; if ($t92 < 0 || $t92 + 8 > $__astroCompiler_N) __oob($t92);
__st64($__astroCompiler_M, $t92, $t93);
$t94 = $l3 + 4; if ($t94 < 0 || $t94 + 8 > $__astroCompiler_N) __oob($t94);
$t95 = $l0 + 4; $t96 = unpack('P', $__astroCompiler_M, $t94)[1]; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
__st64($__astroCompiler_M, $t95, $t96);
$t97 = $l0; $t98 = $l4; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$__astroCompiler_M[$t97] = chr($t98 & 255); $__astroCompiler_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroCompiler_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroCompiler_M[$t97 + 3] = chr(($t98 >> 24) & 255);
break 2;
} while (false);
C7427::f7427($l3, $l2);
do {
$t99 = $l3; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$l4 = unpack('V', $__astroCompiler_M, $t99)[1];
$t100 = ($l4 === 4294967294);
if ($t100) { break 1; }
$t101 = $l3 + 28; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$t102 = $l0 + 28; $t103 = unpack('V', $__astroCompiler_M, $t101)[1]; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255); $__astroCompiler_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroCompiler_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroCompiler_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l3 + 20; if ($t104 < 0 || $t104 + 8 > $__astroCompiler_N) __oob($t104);
$t105 = $l0 + 20; $t106 = unpack('P', $__astroCompiler_M, $t104)[1]; if ($t105 < 0 || $t105 + 8 > $__astroCompiler_N) __oob($t105);
__st64($__astroCompiler_M, $t105, $t106);
$t107 = $l3 + 12; if ($t107 < 0 || $t107 + 8 > $__astroCompiler_N) __oob($t107);
$t108 = $l0 + 12; $t109 = unpack('P', $__astroCompiler_M, $t107)[1]; if ($t108 < 0 || $t108 + 8 > $__astroCompiler_N) __oob($t108);
__st64($__astroCompiler_M, $t108, $t109);
$t110 = $l3 + 4; if ($t110 < 0 || $t110 + 8 > $__astroCompiler_N) __oob($t110);
$t111 = $l0 + 4; $t112 = unpack('P', $__astroCompiler_M, $t110)[1]; if ($t111 < 0 || $t111 + 8 > $__astroCompiler_N) __oob($t111);
__st64($__astroCompiler_M, $t111, $t112);
$t113 = $l0; $t114 = $l4; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$__astroCompiler_M[$t113] = chr($t114 & 255); $__astroCompiler_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroCompiler_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroCompiler_M[$t113 + 3] = chr(($t114 >> 24) & 255);
break 2;
} while (false);
C672::f672($l3, ($l1 + 68) & 0xFFFFFFFF, $l2);
do {
$t115 = $l3; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$l4 = unpack('V', $__astroCompiler_M, $t115)[1];
$t116 = ($l4 === 4294967294);
if ($t116) { break 1; }
$t117 = $l3 + 28; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$t118 = $l0 + 28; $t119 = unpack('V', $__astroCompiler_M, $t117)[1]; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$__astroCompiler_M[$t118] = chr($t119 & 255); $__astroCompiler_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroCompiler_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroCompiler_M[$t118 + 3] = chr(($t119 >> 24) & 255);
$t120 = $l3 + 20; if ($t120 < 0 || $t120 + 8 > $__astroCompiler_N) __oob($t120);
$t121 = $l0 + 20; $t122 = unpack('P', $__astroCompiler_M, $t120)[1]; if ($t121 < 0 || $t121 + 8 > $__astroCompiler_N) __oob($t121);
__st64($__astroCompiler_M, $t121, $t122);
$t123 = $l3 + 12; if ($t123 < 0 || $t123 + 8 > $__astroCompiler_N) __oob($t123);
$t124 = $l0 + 12; $t125 = unpack('P', $__astroCompiler_M, $t123)[1]; if ($t124 < 0 || $t124 + 8 > $__astroCompiler_N) __oob($t124);
__st64($__astroCompiler_M, $t124, $t125);
$t126 = $l3 + 4; if ($t126 < 0 || $t126 + 8 > $__astroCompiler_N) __oob($t126);
$t127 = $l0 + 4; $t128 = unpack('P', $__astroCompiler_M, $t126)[1]; if ($t127 < 0 || $t127 + 8 > $__astroCompiler_N) __oob($t127);
__st64($__astroCompiler_M, $t127, $t128);
$t129 = $l0; $t130 = $l4; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
$__astroCompiler_M[$t129] = chr($t130 & 255); $__astroCompiler_M[$t129 + 1] = chr(($t130 >> 8) & 255); $__astroCompiler_M[$t129 + 2] = chr(($t130 >> 16) & 255); $__astroCompiler_M[$t129 + 3] = chr(($t130 >> 24) & 255);
break 2;
} while (false);
C7486::f7486($l3, $l2, 59);
do {
$t131 = $l3; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$l4 = unpack('V', $__astroCompiler_M, $t131)[1];
$t132 = ($l4 === 4294967294);
if ($t132) { break 1; }
$t133 = $l3 + 28; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$t134 = $l0 + 28; $t135 = unpack('V', $__astroCompiler_M, $t133)[1]; if ($t134 < 0 || $t134 + 4 > $__astroCompiler_N) __oob($t134);
$__astroCompiler_M[$t134] = chr($t135 & 255); $__astroCompiler_M[$t134 + 1] = chr(($t135 >> 8) & 255); $__astroCompiler_M[$t134 + 2] = chr(($t135 >> 16) & 255); $__astroCompiler_M[$t134 + 3] = chr(($t135 >> 24) & 255);
$t136 = $l3 + 20; if ($t136 < 0 || $t136 + 8 > $__astroCompiler_N) __oob($t136);
$t137 = $l0 + 20; $t138 = unpack('P', $__astroCompiler_M, $t136)[1]; if ($t137 < 0 || $t137 + 8 > $__astroCompiler_N) __oob($t137);
__st64($__astroCompiler_M, $t137, $t138);
$t139 = $l3 + 12; if ($t139 < 0 || $t139 + 8 > $__astroCompiler_N) __oob($t139);
$t140 = $l0 + 12; $t141 = unpack('P', $__astroCompiler_M, $t139)[1]; if ($t140 < 0 || $t140 + 8 > $__astroCompiler_N) __oob($t140);
__st64($__astroCompiler_M, $t140, $t141);
$t142 = $l3 + 4; if ($t142 < 0 || $t142 + 8 > $__astroCompiler_N) __oob($t142);
$t143 = $l0 + 4; $t144 = unpack('P', $__astroCompiler_M, $t142)[1]; if ($t143 < 0 || $t143 + 8 > $__astroCompiler_N) __oob($t143);
__st64($__astroCompiler_M, $t143, $t144);
$t145 = $l0; $t146 = $l4; if ($t145 < 0 || $t145 + 4 > $__astroCompiler_N) __oob($t145);
$__astroCompiler_M[$t145] = chr($t146 & 255); $__astroCompiler_M[$t145 + 1] = chr(($t146 >> 8) & 255); $__astroCompiler_M[$t145 + 2] = chr(($t146 >> 16) & 255); $__astroCompiler_M[$t145 + 3] = chr(($t146 >> 24) & 255);
break 2;
} while (false);
C8876::f8876($l3, $l2);
do {
$t147 = $l3; if ($t147 < 0 || $t147 + 4 > $__astroCompiler_N) __oob($t147);
$l4 = unpack('V', $__astroCompiler_M, $t147)[1];
$t148 = ($l4 === 4294967294);
if ($t148) { break 1; }
$t149 = $l3 + 28; if ($t149 < 0 || $t149 + 4 > $__astroCompiler_N) __oob($t149);
$t150 = $l0 + 28; $t151 = unpack('V', $__astroCompiler_M, $t149)[1]; if ($t150 < 0 || $t150 + 4 > $__astroCompiler_N) __oob($t150);
$__astroCompiler_M[$t150] = chr($t151 & 255); $__astroCompiler_M[$t150 + 1] = chr(($t151 >> 8) & 255); $__astroCompiler_M[$t150 + 2] = chr(($t151 >> 16) & 255); $__astroCompiler_M[$t150 + 3] = chr(($t151 >> 24) & 255);
$t152 = $l3 + 20; if ($t152 < 0 || $t152 + 8 > $__astroCompiler_N) __oob($t152);
$t153 = $l0 + 20; $t154 = unpack('P', $__astroCompiler_M, $t152)[1]; if ($t153 < 0 || $t153 + 8 > $__astroCompiler_N) __oob($t153);
__st64($__astroCompiler_M, $t153, $t154);
$t155 = $l3 + 12; if ($t155 < 0 || $t155 + 8 > $__astroCompiler_N) __oob($t155);
$t156 = $l0 + 12; $t157 = unpack('P', $__astroCompiler_M, $t155)[1]; if ($t156 < 0 || $t156 + 8 > $__astroCompiler_N) __oob($t156);
__st64($__astroCompiler_M, $t156, $t157);
$t158 = $l3 + 4; if ($t158 < 0 || $t158 + 8 > $__astroCompiler_N) __oob($t158);
$t159 = $l0 + 4; $t160 = unpack('P', $__astroCompiler_M, $t158)[1]; if ($t159 < 0 || $t159 + 8 > $__astroCompiler_N) __oob($t159);
__st64($__astroCompiler_M, $t159, $t160);
$t161 = $l0; $t162 = $l4; if ($t161 < 0 || $t161 + 4 > $__astroCompiler_N) __oob($t161);
$__astroCompiler_M[$t161] = chr($t162 & 255); $__astroCompiler_M[$t161 + 1] = chr(($t162 >> 8) & 255); $__astroCompiler_M[$t161 + 2] = chr(($t162 >> 16) & 255); $__astroCompiler_M[$t161 + 3] = chr(($t162 >> 24) & 255);
break 2;
} while (false);
C8874::f8874($l3, $l2, 1082238, 9);
do {
$t163 = $l3; if ($t163 < 0 || $t163 + 4 > $__astroCompiler_N) __oob($t163);
$l4 = unpack('V', $__astroCompiler_M, $t163)[1];
$t164 = ($l4 === 4294967294);
if ($t164) { break 1; }
$t165 = $l3 + 28; if ($t165 < 0 || $t165 + 4 > $__astroCompiler_N) __oob($t165);
$t166 = $l0 + 28; $t167 = unpack('V', $__astroCompiler_M, $t165)[1]; if ($t166 < 0 || $t166 + 4 > $__astroCompiler_N) __oob($t166);
$__astroCompiler_M[$t166] = chr($t167 & 255); $__astroCompiler_M[$t166 + 1] = chr(($t167 >> 8) & 255); $__astroCompiler_M[$t166 + 2] = chr(($t167 >> 16) & 255); $__astroCompiler_M[$t166 + 3] = chr(($t167 >> 24) & 255);
$t168 = $l3 + 20; if ($t168 < 0 || $t168 + 8 > $__astroCompiler_N) __oob($t168);
$t169 = $l0 + 20; $t170 = unpack('P', $__astroCompiler_M, $t168)[1]; if ($t169 < 0 || $t169 + 8 > $__astroCompiler_N) __oob($t169);
__st64($__astroCompiler_M, $t169, $t170);
$t171 = $l3 + 12; if ($t171 < 0 || $t171 + 8 > $__astroCompiler_N) __oob($t171);
$t172 = $l0 + 12; $t173 = unpack('P', $__astroCompiler_M, $t171)[1]; if ($t172 < 0 || $t172 + 8 > $__astroCompiler_N) __oob($t172);
__st64($__astroCompiler_M, $t172, $t173);
$t174 = $l3 + 4; if ($t174 < 0 || $t174 + 8 > $__astroCompiler_N) __oob($t174);
$t175 = $l0 + 4; $t176 = unpack('P', $__astroCompiler_M, $t174)[1]; if ($t175 < 0 || $t175 + 8 > $__astroCompiler_N) __oob($t175);
__st64($__astroCompiler_M, $t175, $t176);
$t177 = $l0; $t178 = $l4; if ($t177 < 0 || $t177 + 4 > $__astroCompiler_N) __oob($t177);
$__astroCompiler_M[$t177] = chr($t178 & 255); $__astroCompiler_M[$t177 + 1] = chr(($t178 >> 8) & 255); $__astroCompiler_M[$t177 + 2] = chr(($t178 >> 16) & 255); $__astroCompiler_M[$t177 + 3] = chr(($t178 >> 24) & 255);
break 2;
} while (false);
C7427::f7427($l3, $l2);
do {
$t179 = $l3; if ($t179 < 0 || $t179 + 4 > $__astroCompiler_N) __oob($t179);
$l4 = unpack('V', $__astroCompiler_M, $t179)[1];
$t180 = ($l4 === 4294967294);
if ($t180) { break 1; }
$t181 = $l3 + 28; if ($t181 < 0 || $t181 + 4 > $__astroCompiler_N) __oob($t181);
$t182 = $l0 + 28; $t183 = unpack('V', $__astroCompiler_M, $t181)[1]; if ($t182 < 0 || $t182 + 4 > $__astroCompiler_N) __oob($t182);
$__astroCompiler_M[$t182] = chr($t183 & 255); $__astroCompiler_M[$t182 + 1] = chr(($t183 >> 8) & 255); $__astroCompiler_M[$t182 + 2] = chr(($t183 >> 16) & 255); $__astroCompiler_M[$t182 + 3] = chr(($t183 >> 24) & 255);
$t184 = $l3 + 20; if ($t184 < 0 || $t184 + 8 > $__astroCompiler_N) __oob($t184);
$t185 = $l0 + 20; $t186 = unpack('P', $__astroCompiler_M, $t184)[1]; if ($t185 < 0 || $t185 + 8 > $__astroCompiler_N) __oob($t185);
__st64($__astroCompiler_M, $t185, $t186);
$t187 = $l3 + 12; if ($t187 < 0 || $t187 + 8 > $__astroCompiler_N) __oob($t187);
$t188 = $l0 + 12; $t189 = unpack('P', $__astroCompiler_M, $t187)[1]; if ($t188 < 0 || $t188 + 8 > $__astroCompiler_N) __oob($t188);
__st64($__astroCompiler_M, $t188, $t189);
$t190 = $l3 + 4; if ($t190 < 0 || $t190 + 8 > $__astroCompiler_N) __oob($t190);
$t191 = $l0 + 4; $t192 = unpack('P', $__astroCompiler_M, $t190)[1]; if ($t191 < 0 || $t191 + 8 > $__astroCompiler_N) __oob($t191);
__st64($__astroCompiler_M, $t191, $t192);
$t193 = $l0; $t194 = $l4; if ($t193 < 0 || $t193 + 4 > $__astroCompiler_N) __oob($t193);
$__astroCompiler_M[$t193] = chr($t194 & 255); $__astroCompiler_M[$t193 + 1] = chr(($t194 >> 8) & 255); $__astroCompiler_M[$t193 + 2] = chr(($t194 >> 16) & 255); $__astroCompiler_M[$t193 + 3] = chr(($t194 >> 24) & 255);
break 2;
} while (false);
do {
do {
$t195 = $l1 + 100; if ($t195 < 0 || $t195 + 1 > $__astroCompiler_N) __oob($t195);
$t196 = ord($__astroCompiler_M[$t195]);
if ($t196) { break 1; }
C8874::f8874($l3, $l2, 1082247, 5);
$t197 = $l3; if ($t197 < 0 || $t197 + 4 > $__astroCompiler_N) __oob($t197);
$l4 = unpack('V', $__astroCompiler_M, $t197)[1];
$t198 = ($l4 === 4294967294);
if ($t198) { break 2; }
$t199 = $l3 + 28; if ($t199 < 0 || $t199 + 4 > $__astroCompiler_N) __oob($t199);
$t200 = $l0 + 28; $t201 = unpack('V', $__astroCompiler_M, $t199)[1]; if ($t200 < 0 || $t200 + 4 > $__astroCompiler_N) __oob($t200);
$__astroCompiler_M[$t200] = chr($t201 & 255); $__astroCompiler_M[$t200 + 1] = chr(($t201 >> 8) & 255); $__astroCompiler_M[$t200 + 2] = chr(($t201 >> 16) & 255); $__astroCompiler_M[$t200 + 3] = chr(($t201 >> 24) & 255);
$t202 = $l3 + 20; if ($t202 < 0 || $t202 + 8 > $__astroCompiler_N) __oob($t202);
$t203 = $l0 + 20; $t204 = unpack('P', $__astroCompiler_M, $t202)[1]; if ($t203 < 0 || $t203 + 8 > $__astroCompiler_N) __oob($t203);
__st64($__astroCompiler_M, $t203, $t204);
$t205 = $l3 + 12; if ($t205 < 0 || $t205 + 8 > $__astroCompiler_N) __oob($t205);
$t206 = $l0 + 12; $t207 = unpack('P', $__astroCompiler_M, $t205)[1]; if ($t206 < 0 || $t206 + 8 > $__astroCompiler_N) __oob($t206);
__st64($__astroCompiler_M, $t206, $t207);
$t208 = $l3 + 4; if ($t208 < 0 || $t208 + 8 > $__astroCompiler_N) __oob($t208);
$t209 = $l0 + 4; $t210 = unpack('P', $__astroCompiler_M, $t208)[1]; if ($t209 < 0 || $t209 + 8 > $__astroCompiler_N) __oob($t209);
__st64($__astroCompiler_M, $t209, $t210);
$t211 = $l0; $t212 = $l4; if ($t211 < 0 || $t211 + 4 > $__astroCompiler_N) __oob($t211);
$__astroCompiler_M[$t211] = chr($t212 & 255); $__astroCompiler_M[$t211 + 1] = chr(($t212 >> 8) & 255); $__astroCompiler_M[$t211 + 2] = chr(($t212 >> 16) & 255); $__astroCompiler_M[$t211 + 3] = chr(($t212 >> 24) & 255);
break 3;
} while (false);
C8874::f8874($l3, $l2, 1082252, 4);
$t213 = $l3; if ($t213 < 0 || $t213 + 4 > $__astroCompiler_N) __oob($t213);
$l4 = unpack('V', $__astroCompiler_M, $t213)[1];
$t214 = ($l4 === 4294967294);
if ($t214) { break 1; }
$t215 = $l3 + 28; if ($t215 < 0 || $t215 + 4 > $__astroCompiler_N) __oob($t215);
$t216 = $l0 + 28; $t217 = unpack('V', $__astroCompiler_M, $t215)[1]; if ($t216 < 0 || $t216 + 4 > $__astroCompiler_N) __oob($t216);
$__astroCompiler_M[$t216] = chr($t217 & 255); $__astroCompiler_M[$t216 + 1] = chr(($t217 >> 8) & 255); $__astroCompiler_M[$t216 + 2] = chr(($t217 >> 16) & 255); $__astroCompiler_M[$t216 + 3] = chr(($t217 >> 24) & 255);
$t218 = $l3 + 20; if ($t218 < 0 || $t218 + 8 > $__astroCompiler_N) __oob($t218);
$t219 = $l0 + 20; $t220 = unpack('P', $__astroCompiler_M, $t218)[1]; if ($t219 < 0 || $t219 + 8 > $__astroCompiler_N) __oob($t219);
__st64($__astroCompiler_M, $t219, $t220);
$t221 = $l3 + 12; if ($t221 < 0 || $t221 + 8 > $__astroCompiler_N) __oob($t221);
$t222 = $l0 + 12; $t223 = unpack('P', $__astroCompiler_M, $t221)[1]; if ($t222 < 0 || $t222 + 8 > $__astroCompiler_N) __oob($t222);
__st64($__astroCompiler_M, $t222, $t223);
$t224 = $l3 + 4; if ($t224 < 0 || $t224 + 8 > $__astroCompiler_N) __oob($t224);
$t225 = $l0 + 4; $t226 = unpack('P', $__astroCompiler_M, $t224)[1]; if ($t225 < 0 || $t225 + 8 > $__astroCompiler_N) __oob($t225);
__st64($__astroCompiler_M, $t225, $t226);
$t227 = $l0; $t228 = $l4; if ($t227 < 0 || $t227 + 4 > $__astroCompiler_N) __oob($t227);
$__astroCompiler_M[$t227] = chr($t228 & 255); $__astroCompiler_M[$t227 + 1] = chr(($t228 >> 8) & 255); $__astroCompiler_M[$t227 + 2] = chr(($t228 >> 16) & 255); $__astroCompiler_M[$t227 + 3] = chr(($t228 >> 24) & 255);
break 2;
} while (false);
do {
$t229 = $l1; if ($t229 < 0 || $t229 + 4 > $__astroCompiler_N) __oob($t229);
$t230 = ((unpack('V', $__astroCompiler_M, $t229)[1]) === 4294967295);
if ($t230) { break 1; }
C7486::f7486($l3, $l2, 59);
do {
$t231 = $l3; if ($t231 < 0 || $t231 + 4 > $__astroCompiler_N) __oob($t231);
$l4 = unpack('V', $__astroCompiler_M, $t231)[1];
$t232 = ($l4 === 4294967294);
if ($t232) { break 1; }
$t233 = $l3 + 28; if ($t233 < 0 || $t233 + 4 > $__astroCompiler_N) __oob($t233);
$t234 = $l0 + 28; $t235 = unpack('V', $__astroCompiler_M, $t233)[1]; if ($t234 < 0 || $t234 + 4 > $__astroCompiler_N) __oob($t234);
$__astroCompiler_M[$t234] = chr($t235 & 255); $__astroCompiler_M[$t234 + 1] = chr(($t235 >> 8) & 255); $__astroCompiler_M[$t234 + 2] = chr(($t235 >> 16) & 255); $__astroCompiler_M[$t234 + 3] = chr(($t235 >> 24) & 255);
$t236 = $l3 + 20; if ($t236 < 0 || $t236 + 8 > $__astroCompiler_N) __oob($t236);
$t237 = $l0 + 20; $t238 = unpack('P', $__astroCompiler_M, $t236)[1]; if ($t237 < 0 || $t237 + 8 > $__astroCompiler_N) __oob($t237);
__st64($__astroCompiler_M, $t237, $t238);
$t239 = $l3 + 12; if ($t239 < 0 || $t239 + 8 > $__astroCompiler_N) __oob($t239);
$t240 = $l0 + 12; $t241 = unpack('P', $__astroCompiler_M, $t239)[1]; if ($t240 < 0 || $t240 + 8 > $__astroCompiler_N) __oob($t240);
__st64($__astroCompiler_M, $t240, $t241);
$t242 = $l3 + 4; if ($t242 < 0 || $t242 + 8 > $__astroCompiler_N) __oob($t242);
$t243 = $l0 + 4; $t244 = unpack('P', $__astroCompiler_M, $t242)[1]; if ($t243 < 0 || $t243 + 8 > $__astroCompiler_N) __oob($t243);
__st64($__astroCompiler_M, $t243, $t244);
$t245 = $l0; $t246 = $l4; if ($t245 < 0 || $t245 + 4 > $__astroCompiler_N) __oob($t245);
$__astroCompiler_M[$t245] = chr($t246 & 255); $__astroCompiler_M[$t245 + 1] = chr(($t246 >> 8) & 255); $__astroCompiler_M[$t245 + 2] = chr(($t246 >> 16) & 255); $__astroCompiler_M[$t245 + 3] = chr(($t246 >> 24) & 255);
break 3;
} while (false);
C8876::f8876($l3, $l2);
do {
$t247 = $l3; if ($t247 < 0 || $t247 + 4 > $__astroCompiler_N) __oob($t247);
$l4 = unpack('V', $__astroCompiler_M, $t247)[1];
$t248 = ($l4 === 4294967294);
if ($t248) { break 1; }
$t249 = $l3 + 28; if ($t249 < 0 || $t249 + 4 > $__astroCompiler_N) __oob($t249);
$t250 = $l0 + 28; $t251 = unpack('V', $__astroCompiler_M, $t249)[1]; if ($t250 < 0 || $t250 + 4 > $__astroCompiler_N) __oob($t250);
$__astroCompiler_M[$t250] = chr($t251 & 255); $__astroCompiler_M[$t250 + 1] = chr(($t251 >> 8) & 255); $__astroCompiler_M[$t250 + 2] = chr(($t251 >> 16) & 255); $__astroCompiler_M[$t250 + 3] = chr(($t251 >> 24) & 255);
$t252 = $l3 + 20; if ($t252 < 0 || $t252 + 8 > $__astroCompiler_N) __oob($t252);
$t253 = $l0 + 20; $t254 = unpack('P', $__astroCompiler_M, $t252)[1]; if ($t253 < 0 || $t253 + 8 > $__astroCompiler_N) __oob($t253);
__st64($__astroCompiler_M, $t253, $t254);
$t255 = $l3 + 12; if ($t255 < 0 || $t255 + 8 > $__astroCompiler_N) __oob($t255);
$t256 = $l0 + 12; $t257 = unpack('P', $__astroCompiler_M, $t255)[1]; if ($t256 < 0 || $t256 + 8 > $__astroCompiler_N) __oob($t256);
__st64($__astroCompiler_M, $t256, $t257);
$t258 = $l3 + 4; if ($t258 < 0 || $t258 + 8 > $__astroCompiler_N) __oob($t258);
$t259 = $l0 + 4; $t260 = unpack('P', $__astroCompiler_M, $t258)[1]; if ($t259 < 0 || $t259 + 8 > $__astroCompiler_N) __oob($t259);
__st64($__astroCompiler_M, $t259, $t260);
$t261 = $l0; $t262 = $l4; if ($t261 < 0 || $t261 + 4 > $__astroCompiler_N) __oob($t261);
$__astroCompiler_M[$t261] = chr($t262 & 255); $__astroCompiler_M[$t261 + 1] = chr(($t262 >> 8) & 255); $__astroCompiler_M[$t261 + 2] = chr(($t262 >> 16) & 255); $__astroCompiler_M[$t261 + 3] = chr(($t262 >> 24) & 255);
break 3;
} while (false);
C8874::f8874($l3, $l2, 1082256, 14);
do {
$t263 = $l3; if ($t263 < 0 || $t263 + 4 > $__astroCompiler_N) __oob($t263);
$l4 = unpack('V', $__astroCompiler_M, $t263)[1];
$t264 = ($l4 === 4294967294);
if ($t264) { break 1; }
$t265 = $l3 + 28; if ($t265 < 0 || $t265 + 4 > $__astroCompiler_N) __oob($t265);
$t266 = $l0 + 28; $t267 = unpack('V', $__astroCompiler_M, $t265)[1]; if ($t266 < 0 || $t266 + 4 > $__astroCompiler_N) __oob($t266);
$__astroCompiler_M[$t266] = chr($t267 & 255); $__astroCompiler_M[$t266 + 1] = chr(($t267 >> 8) & 255); $__astroCompiler_M[$t266 + 2] = chr(($t267 >> 16) & 255); $__astroCompiler_M[$t266 + 3] = chr(($t267 >> 24) & 255);
$t268 = $l3 + 20; if ($t268 < 0 || $t268 + 8 > $__astroCompiler_N) __oob($t268);
$t269 = $l0 + 20; $t270 = unpack('P', $__astroCompiler_M, $t268)[1]; if ($t269 < 0 || $t269 + 8 > $__astroCompiler_N) __oob($t269);
__st64($__astroCompiler_M, $t269, $t270);
$t271 = $l3 + 12; if ($t271 < 0 || $t271 + 8 > $__astroCompiler_N) __oob($t271);
$t272 = $l0 + 12; $t273 = unpack('P', $__astroCompiler_M, $t271)[1]; if ($t272 < 0 || $t272 + 8 > $__astroCompiler_N) __oob($t272);
__st64($__astroCompiler_M, $t272, $t273);
$t274 = $l3 + 4; if ($t274 < 0 || $t274 + 8 > $__astroCompiler_N) __oob($t274);
$t275 = $l0 + 4; $t276 = unpack('P', $__astroCompiler_M, $t274)[1]; if ($t275 < 0 || $t275 + 8 > $__astroCompiler_N) __oob($t275);
__st64($__astroCompiler_M, $t275, $t276);
$t277 = $l0; $t278 = $l4; if ($t277 < 0 || $t277 + 4 > $__astroCompiler_N) __oob($t277);
$__astroCompiler_M[$t277] = chr($t278 & 255); $__astroCompiler_M[$t277 + 1] = chr(($t278 >> 8) & 255); $__astroCompiler_M[$t277 + 2] = chr(($t278 >> 16) & 255); $__astroCompiler_M[$t277 + 3] = chr(($t278 >> 24) & 255);
break 3;
} while (false);
C7427::f7427($l3, $l2);
do {
$t279 = $l3; if ($t279 < 0 || $t279 + 4 > $__astroCompiler_N) __oob($t279);
$l4 = unpack('V', $__astroCompiler_M, $t279)[1];
$t280 = ($l4 === 4294967294);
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
$t293 = $l0; $t294 = $l4; if ($t293 < 0 || $t293 + 4 > $__astroCompiler_N) __oob($t293);
$__astroCompiler_M[$t293] = chr($t294 & 255); $__astroCompiler_M[$t293 + 1] = chr(($t294 >> 8) & 255); $__astroCompiler_M[$t293 + 2] = chr(($t294 >> 16) & 255); $__astroCompiler_M[$t293 + 3] = chr(($t294 >> 24) & 255);
break 3;
} while (false);
C701::f701($l3, $l1, $l2);
do {
$t295 = $l3; if ($t295 < 0 || $t295 + 4 > $__astroCompiler_N) __oob($t295);
$l1 = unpack('V', $__astroCompiler_M, $t295)[1];
$t296 = ($l1 === 4294967294);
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
$t309 = $l0; $t310 = $l1; if ($t309 < 0 || $t309 + 4 > $__astroCompiler_N) __oob($t309);
$__astroCompiler_M[$t309] = chr($t310 & 255); $__astroCompiler_M[$t309 + 1] = chr(($t310 >> 8) & 255); $__astroCompiler_M[$t309 + 2] = chr(($t310 >> 16) & 255); $__astroCompiler_M[$t309 + 3] = chr(($t310 >> 24) & 255);
break 3;
} while (false);
$t311 = $l2 + 228; if ($t311 < 0 || $t311 + 1 > $__astroCompiler_N) __oob($t311);
$t312 = ord($__astroCompiler_M[$t311]);
if ($t312) { break 1; }
C7486::f7486($l3, $l2, 59);
$t313 = $l3; if ($t313 < 0 || $t313 + 4 > $__astroCompiler_N) __oob($t313);
$l1 = unpack('V', $__astroCompiler_M, $t313)[1];
$t314 = ($l1 === 4294967294);
if ($t314) { break 1; }
$t315 = $l3 + 28; if ($t315 < 0 || $t315 + 4 > $__astroCompiler_N) __oob($t315);
$t316 = $l0 + 28; $t317 = unpack('V', $__astroCompiler_M, $t315)[1]; if ($t316 < 0 || $t316 + 4 > $__astroCompiler_N) __oob($t316);
$__astroCompiler_M[$t316] = chr($t317 & 255); $__astroCompiler_M[$t316 + 1] = chr(($t317 >> 8) & 255); $__astroCompiler_M[$t316 + 2] = chr(($t317 >> 16) & 255); $__astroCompiler_M[$t316 + 3] = chr(($t317 >> 24) & 255);
$t318 = $l3 + 20; if ($t318 < 0 || $t318 + 8 > $__astroCompiler_N) __oob($t318);
$t319 = $l0 + 20; $t320 = unpack('P', $__astroCompiler_M, $t318)[1]; if ($t319 < 0 || $t319 + 8 > $__astroCompiler_N) __oob($t319);
__st64($__astroCompiler_M, $t319, $t320);
$t321 = $l3 + 12; if ($t321 < 0 || $t321 + 8 > $__astroCompiler_N) __oob($t321);
$t322 = $l0 + 12; $t323 = unpack('P', $__astroCompiler_M, $t321)[1]; if ($t322 < 0 || $t322 + 8 > $__astroCompiler_N) __oob($t322);
__st64($__astroCompiler_M, $t322, $t323);
$t324 = $l3 + 4; if ($t324 < 0 || $t324 + 8 > $__astroCompiler_N) __oob($t324);
$t325 = $l0 + 4; $t326 = unpack('P', $__astroCompiler_M, $t324)[1]; if ($t325 < 0 || $t325 + 8 > $__astroCompiler_N) __oob($t325);
__st64($__astroCompiler_M, $t325, $t326);
$t327 = $l0; $t328 = $l1; if ($t327 < 0 || $t327 + 4 > $__astroCompiler_N) __oob($t327);
$__astroCompiler_M[$t327] = chr($t328 & 255); $__astroCompiler_M[$t327 + 1] = chr(($t328 >> 8) & 255); $__astroCompiler_M[$t327 + 2] = chr(($t328 >> 16) & 255); $__astroCompiler_M[$t327 + 3] = chr(($t328 >> 24) & 255);
break 2;
} while (false);
$t329 = $l2 + 231; if ($t329 < 0 || $t329 + 1 > $__astroCompiler_N) __oob($t329);
$t330 = $l2 + 231; $t331 = ((ord($__astroCompiler_M[$t329])) + 4294967294) & 0xFFFFFFFF; if ($t330 < 0 || $t330 + 1 > $__astroCompiler_N) __oob($t330);
$__astroCompiler_M[$t330] = chr($t331 & 255);
C8876::f8876($l3, $l2);
do {
$t332 = $l3; if ($t332 < 0 || $t332 + 4 > $__astroCompiler_N) __oob($t332);
$l1 = unpack('V', $__astroCompiler_M, $t332)[1];
$t333 = ($l1 === 4294967294);
if ($t333) { break 1; }
$t334 = $l3 + 28; if ($t334 < 0 || $t334 + 4 > $__astroCompiler_N) __oob($t334);
$t335 = $l0 + 28; $t336 = unpack('V', $__astroCompiler_M, $t334)[1]; if ($t335 < 0 || $t335 + 4 > $__astroCompiler_N) __oob($t335);
$__astroCompiler_M[$t335] = chr($t336 & 255); $__astroCompiler_M[$t335 + 1] = chr(($t336 >> 8) & 255); $__astroCompiler_M[$t335 + 2] = chr(($t336 >> 16) & 255); $__astroCompiler_M[$t335 + 3] = chr(($t336 >> 24) & 255);
$t337 = $l3 + 20; if ($t337 < 0 || $t337 + 8 > $__astroCompiler_N) __oob($t337);
$t338 = $l0 + 20; $t339 = unpack('P', $__astroCompiler_M, $t337)[1]; if ($t338 < 0 || $t338 + 8 > $__astroCompiler_N) __oob($t338);
__st64($__astroCompiler_M, $t338, $t339);
$t340 = $l3 + 12; if ($t340 < 0 || $t340 + 8 > $__astroCompiler_N) __oob($t340);
$t341 = $l0 + 12; $t342 = unpack('P', $__astroCompiler_M, $t340)[1]; if ($t341 < 0 || $t341 + 8 > $__astroCompiler_N) __oob($t341);
__st64($__astroCompiler_M, $t341, $t342);
$t343 = $l3 + 4; if ($t343 < 0 || $t343 + 8 > $__astroCompiler_N) __oob($t343);
$t344 = $l0 + 4; $t345 = unpack('P', $__astroCompiler_M, $t343)[1]; if ($t344 < 0 || $t344 + 8 > $__astroCompiler_N) __oob($t344);
__st64($__astroCompiler_M, $t344, $t345);
$t346 = $l0; $t347 = $l1; if ($t346 < 0 || $t346 + 4 > $__astroCompiler_N) __oob($t346);
$__astroCompiler_M[$t346] = chr($t347 & 255); $__astroCompiler_M[$t346 + 1] = chr(($t347 >> 8) & 255); $__astroCompiler_M[$t346 + 2] = chr(($t347 >> 16) & 255); $__astroCompiler_M[$t346 + 3] = chr(($t347 >> 24) & 255);
break 2;
} while (false);
C7486::f7486($l0, $l2, 125);
} while (false);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
