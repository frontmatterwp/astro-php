<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C615 {
public static function f615($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C8874::f8874($l3, $l2, 1082178, 6);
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
C7427::f7427($l3, $l2);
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
do {
$t32 = $l1; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l4 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = ($l4 !== 1);
if ($t33) { break 1; }
C7486::f7486($l3, $l2, 40);
do {
$t34 = $l3; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l5 = unpack('V', $__astroCompiler_M, $t34)[1];
$t35 = ($l5 === 4294967294);
if ($t35) { break 1; }
$t36 = $l3 + 28; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = $l0 + 28; $t38 = unpack('V', $__astroCompiler_M, $t36)[1]; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l3 + 20; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
$t40 = $l0 + 20; $t41 = unpack('P', $__astroCompiler_M, $t39)[1]; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
__st64($__astroCompiler_M, $t40, $t41);
$t42 = $l3 + 12; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
$t43 = $l0 + 12; $t44 = unpack('P', $__astroCompiler_M, $t42)[1]; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
__st64($__astroCompiler_M, $t43, $t44);
$t45 = $l3 + 4; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
$t46 = $l0 + 4; $t47 = unpack('P', $__astroCompiler_M, $t45)[1]; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
__st64($__astroCompiler_M, $t46, $t47);
$t48 = $l0; $t49 = $l5; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
break 3;
} while (false);
C77::f77($l3, ($l1 + 4) & 0xFFFFFFFF, $l2);
do {
$t50 = $l3; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l5 = unpack('V', $__astroCompiler_M, $t50)[1];
$t51 = ($l5 === 4294967294);
if ($t51) { break 1; }
$t52 = $l3 + 28; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$t53 = $l0 + 28; $t54 = unpack('V', $__astroCompiler_M, $t52)[1]; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255); $__astroCompiler_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroCompiler_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroCompiler_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l3 + 20; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
$t56 = $l0 + 20; $t57 = unpack('P', $__astroCompiler_M, $t55)[1]; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
__st64($__astroCompiler_M, $t56, $t57);
$t58 = $l3 + 12; if ($t58 < 0 || $t58 + 8 > $__astroCompiler_N) __oob($t58);
$t59 = $l0 + 12; $t60 = unpack('P', $__astroCompiler_M, $t58)[1]; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
__st64($__astroCompiler_M, $t59, $t60);
$t61 = $l3 + 4; if ($t61 < 0 || $t61 + 8 > $__astroCompiler_N) __oob($t61);
$t62 = $l0 + 4; $t63 = unpack('P', $__astroCompiler_M, $t61)[1]; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
__st64($__astroCompiler_M, $t62, $t63);
$t64 = $l0; $t65 = $l5; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroCompiler_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroCompiler_M[$t64 + 3] = chr(($t65 >> 24) & 255);
break 3;
} while (false);
C7486::f7486($l3, $l2, 41);
do {
$t66 = $l3; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$l5 = unpack('V', $__astroCompiler_M, $t66)[1];
$t67 = ($l5 === 4294967294);
if ($t67) { break 1; }
$t68 = $l3 + 28; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$t69 = $l0 + 28; $t70 = unpack('V', $__astroCompiler_M, $t68)[1]; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255); $__astroCompiler_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroCompiler_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroCompiler_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l3 + 20; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
$t72 = $l0 + 20; $t73 = unpack('P', $__astroCompiler_M, $t71)[1]; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
__st64($__astroCompiler_M, $t72, $t73);
$t74 = $l3 + 12; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
$t75 = $l0 + 12; $t76 = unpack('P', $__astroCompiler_M, $t74)[1]; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
__st64($__astroCompiler_M, $t75, $t76);
$t77 = $l3 + 4; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
$t78 = $l0 + 4; $t79 = unpack('P', $__astroCompiler_M, $t77)[1]; if ($t78 < 0 || $t78 + 8 > $__astroCompiler_N) __oob($t78);
__st64($__astroCompiler_M, $t78, $t79);
$t80 = $l0; $t81 = $l5; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$__astroCompiler_M[$t80] = chr($t81 & 255); $__astroCompiler_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroCompiler_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroCompiler_M[$t80 + 3] = chr(($t81 >> 24) & 255);
break 3;
} while (false);
C7427::f7427($l3, $l2);
$t82 = $l3; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$l5 = unpack('V', $__astroCompiler_M, $t82)[1];
$t83 = ($l5 === 4294967294);
if ($t83) { break 1; }
$t84 = $l3 + 28; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$t85 = $l0 + 28; $t86 = unpack('V', $__astroCompiler_M, $t84)[1]; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255); $__astroCompiler_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroCompiler_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroCompiler_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l3 + 20; if ($t87 < 0 || $t87 + 8 > $__astroCompiler_N) __oob($t87);
$t88 = $l0 + 20; $t89 = unpack('P', $__astroCompiler_M, $t87)[1]; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
__st64($__astroCompiler_M, $t88, $t89);
$t90 = $l3 + 12; if ($t90 < 0 || $t90 + 8 > $__astroCompiler_N) __oob($t90);
$t91 = $l0 + 12; $t92 = unpack('P', $__astroCompiler_M, $t90)[1]; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
__st64($__astroCompiler_M, $t91, $t92);
$t93 = $l3 + 4; if ($t93 < 0 || $t93 + 8 > $__astroCompiler_N) __oob($t93);
$t94 = $l0 + 4; $t95 = unpack('P', $__astroCompiler_M, $t93)[1]; if ($t94 < 0 || $t94 + 8 > $__astroCompiler_N) __oob($t94);
__st64($__astroCompiler_M, $t94, $t95);
$t96 = $l0; $t97 = $l5; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$__astroCompiler_M[$t96] = chr($t97 & 255); $__astroCompiler_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroCompiler_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroCompiler_M[$t96 + 3] = chr(($t97 >> 24) & 255);
break 2;
} while (false);
do {
$t98 = $l1 + 28; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$t99 = ((unpack('V', $__astroCompiler_M, $t98)[1]) === 0);
if ($t99) { break 1; }
do {
$t100 = $l2 + 228; if ($t100 < 0 || $t100 + 1 > $__astroCompiler_N) __oob($t100);
$t101 = ((ord($__astroCompiler_M[$t100])) === 0);
if ($t101) { break 1; }
C7486::f7486($l3, $l2, 32);
$t102 = $l3; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$l5 = unpack('V', $__astroCompiler_M, $t102)[1];
$t103 = ($l5 === 4294967294);
if ($t103) { break 1; }
$t104 = $l3 + 28; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$t105 = $l0 + 28; $t106 = unpack('V', $__astroCompiler_M, $t104)[1]; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$__astroCompiler_M[$t105] = chr($t106 & 255); $__astroCompiler_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroCompiler_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroCompiler_M[$t105 + 3] = chr(($t106 >> 24) & 255);
$t107 = $l3 + 20; if ($t107 < 0 || $t107 + 8 > $__astroCompiler_N) __oob($t107);
$t108 = $l0 + 20; $t109 = unpack('P', $__astroCompiler_M, $t107)[1]; if ($t108 < 0 || $t108 + 8 > $__astroCompiler_N) __oob($t108);
__st64($__astroCompiler_M, $t108, $t109);
$t110 = $l3 + 12; if ($t110 < 0 || $t110 + 8 > $__astroCompiler_N) __oob($t110);
$t111 = $l0 + 12; $t112 = unpack('P', $__astroCompiler_M, $t110)[1]; if ($t111 < 0 || $t111 + 8 > $__astroCompiler_N) __oob($t111);
__st64($__astroCompiler_M, $t111, $t112);
$t113 = $l3 + 4; if ($t113 < 0 || $t113 + 8 > $__astroCompiler_N) __oob($t113);
$t114 = $l0 + 4; $t115 = unpack('P', $__astroCompiler_M, $t113)[1]; if ($t114 < 0 || $t114 + 8 > $__astroCompiler_N) __oob($t114);
__st64($__astroCompiler_M, $t114, $t115);
$t116 = $l0; $t117 = $l5; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$__astroCompiler_M[$t116] = chr($t117 & 255); $__astroCompiler_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroCompiler_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroCompiler_M[$t116 + 3] = chr(($t117 >> 24) & 255);
break 3;
} while (false);
C8874::f8874($l3, $l2, 1082184, 4);
do {
$t118 = $l3; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$l5 = unpack('V', $__astroCompiler_M, $t118)[1];
$t119 = ($l5 === 4294967294);
if ($t119) { break 1; }
$t120 = $l3 + 28; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$t121 = $l0 + 28; $t122 = unpack('V', $__astroCompiler_M, $t120)[1]; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$__astroCompiler_M[$t121] = chr($t122 & 255); $__astroCompiler_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroCompiler_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroCompiler_M[$t121 + 3] = chr(($t122 >> 24) & 255);
$t123 = $l3 + 20; if ($t123 < 0 || $t123 + 8 > $__astroCompiler_N) __oob($t123);
$t124 = $l0 + 20; $t125 = unpack('P', $__astroCompiler_M, $t123)[1]; if ($t124 < 0 || $t124 + 8 > $__astroCompiler_N) __oob($t124);
__st64($__astroCompiler_M, $t124, $t125);
$t126 = $l3 + 12; if ($t126 < 0 || $t126 + 8 > $__astroCompiler_N) __oob($t126);
$t127 = $l0 + 12; $t128 = unpack('P', $__astroCompiler_M, $t126)[1]; if ($t127 < 0 || $t127 + 8 > $__astroCompiler_N) __oob($t127);
__st64($__astroCompiler_M, $t127, $t128);
$t129 = $l3 + 4; if ($t129 < 0 || $t129 + 8 > $__astroCompiler_N) __oob($t129);
$t130 = $l0 + 4; $t131 = unpack('P', $__astroCompiler_M, $t129)[1]; if ($t130 < 0 || $t130 + 8 > $__astroCompiler_N) __oob($t130);
__st64($__astroCompiler_M, $t130, $t131);
$t132 = $l0; $t133 = $l5; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$__astroCompiler_M[$t132] = chr($t133 & 255); $__astroCompiler_M[$t132 + 1] = chr(($t133 >> 8) & 255); $__astroCompiler_M[$t132 + 2] = chr(($t133 >> 16) & 255); $__astroCompiler_M[$t132 + 3] = chr(($t133 >> 24) & 255);
break 3;
} while (false);
$l5 = ($l1 + 32) & 0xFFFFFFFF;
do {
do {
$t134 = ($l4 === 0);
if ($t134) { break 1; }
C76::f76($l3, $l2, ($l1 + 4) & 0xFFFFFFFF, $l5);
$t135 = $l3; if ($t135 < 0 || $t135 + 4 > $__astroCompiler_N) __oob($t135);
$l4 = unpack('V', $__astroCompiler_M, $t135)[1];
$t136 = ($l4 === 4294967294);
if ($t136) { break 2; }
$t137 = $l3 + 28; if ($t137 < 0 || $t137 + 4 > $__astroCompiler_N) __oob($t137);
$t138 = $l0 + 28; $t139 = unpack('V', $__astroCompiler_M, $t137)[1]; if ($t138 < 0 || $t138 + 4 > $__astroCompiler_N) __oob($t138);
$__astroCompiler_M[$t138] = chr($t139 & 255); $__astroCompiler_M[$t138 + 1] = chr(($t139 >> 8) & 255); $__astroCompiler_M[$t138 + 2] = chr(($t139 >> 16) & 255); $__astroCompiler_M[$t138 + 3] = chr(($t139 >> 24) & 255);
$t140 = $l3 + 20; if ($t140 < 0 || $t140 + 8 > $__astroCompiler_N) __oob($t140);
$t141 = $l0 + 20; $t142 = unpack('P', $__astroCompiler_M, $t140)[1]; if ($t141 < 0 || $t141 + 8 > $__astroCompiler_N) __oob($t141);
__st64($__astroCompiler_M, $t141, $t142);
$t143 = $l3 + 12; if ($t143 < 0 || $t143 + 8 > $__astroCompiler_N) __oob($t143);
$t144 = $l0 + 12; $t145 = unpack('P', $__astroCompiler_M, $t143)[1]; if ($t144 < 0 || $t144 + 8 > $__astroCompiler_N) __oob($t144);
__st64($__astroCompiler_M, $t144, $t145);
$t146 = $l3 + 4; if ($t146 < 0 || $t146 + 8 > $__astroCompiler_N) __oob($t146);
$t147 = $l0 + 4; $t148 = unpack('P', $__astroCompiler_M, $t146)[1]; if ($t147 < 0 || $t147 + 8 > $__astroCompiler_N) __oob($t147);
__st64($__astroCompiler_M, $t147, $t148);
$t149 = $l0; $t150 = $l4; if ($t149 < 0 || $t149 + 4 > $__astroCompiler_N) __oob($t149);
$__astroCompiler_M[$t149] = chr($t150 & 255); $__astroCompiler_M[$t149 + 1] = chr(($t150 >> 8) & 255); $__astroCompiler_M[$t149 + 2] = chr(($t150 >> 16) & 255); $__astroCompiler_M[$t149 + 3] = chr(($t150 >> 24) & 255);
break 4;
} while (false);
C77::f77($l3, $l5, $l2);
$t151 = $l3; if ($t151 < 0 || $t151 + 4 > $__astroCompiler_N) __oob($t151);
$l4 = unpack('V', $__astroCompiler_M, $t151)[1];
$t152 = ($l4 === 4294967294);
if ($t152) { break 1; }
$t153 = $l3 + 28; if ($t153 < 0 || $t153 + 4 > $__astroCompiler_N) __oob($t153);
$t154 = $l0 + 28; $t155 = unpack('V', $__astroCompiler_M, $t153)[1]; if ($t154 < 0 || $t154 + 4 > $__astroCompiler_N) __oob($t154);
$__astroCompiler_M[$t154] = chr($t155 & 255); $__astroCompiler_M[$t154 + 1] = chr(($t155 >> 8) & 255); $__astroCompiler_M[$t154 + 2] = chr(($t155 >> 16) & 255); $__astroCompiler_M[$t154 + 3] = chr(($t155 >> 24) & 255);
$t156 = $l3 + 20; if ($t156 < 0 || $t156 + 8 > $__astroCompiler_N) __oob($t156);
$t157 = $l0 + 20; $t158 = unpack('P', $__astroCompiler_M, $t156)[1]; if ($t157 < 0 || $t157 + 8 > $__astroCompiler_N) __oob($t157);
__st64($__astroCompiler_M, $t157, $t158);
$t159 = $l3 + 12; if ($t159 < 0 || $t159 + 8 > $__astroCompiler_N) __oob($t159);
$t160 = $l0 + 12; $t161 = unpack('P', $__astroCompiler_M, $t159)[1]; if ($t160 < 0 || $t160 + 8 > $__astroCompiler_N) __oob($t160);
__st64($__astroCompiler_M, $t160, $t161);
$t162 = $l3 + 4; if ($t162 < 0 || $t162 + 8 > $__astroCompiler_N) __oob($t162);
$t163 = $l0 + 4; $t164 = unpack('P', $__astroCompiler_M, $t162)[1]; if ($t163 < 0 || $t163 + 8 > $__astroCompiler_N) __oob($t163);
__st64($__astroCompiler_M, $t163, $t164);
$t165 = $l0; $t166 = $l4; if ($t165 < 0 || $t165 + 4 > $__astroCompiler_N) __oob($t165);
$__astroCompiler_M[$t165] = chr($t166 & 255); $__astroCompiler_M[$t165 + 1] = chr(($t166 >> 8) & 255); $__astroCompiler_M[$t165 + 2] = chr(($t166 >> 16) & 255); $__astroCompiler_M[$t165 + 3] = chr(($t166 >> 24) & 255);
break 3;
} while (false);
C7486::f7486($l3, $l2, 41);
do {
$t167 = $l3; if ($t167 < 0 || $t167 + 4 > $__astroCompiler_N) __oob($t167);
$l4 = unpack('V', $__astroCompiler_M, $t167)[1];
$t168 = ($l4 === 4294967294);
if ($t168) { break 1; }
$t169 = $l3 + 28; if ($t169 < 0 || $t169 + 4 > $__astroCompiler_N) __oob($t169);
$t170 = $l0 + 28; $t171 = unpack('V', $__astroCompiler_M, $t169)[1]; if ($t170 < 0 || $t170 + 4 > $__astroCompiler_N) __oob($t170);
$__astroCompiler_M[$t170] = chr($t171 & 255); $__astroCompiler_M[$t170 + 1] = chr(($t171 >> 8) & 255); $__astroCompiler_M[$t170 + 2] = chr(($t171 >> 16) & 255); $__astroCompiler_M[$t170 + 3] = chr(($t171 >> 24) & 255);
$t172 = $l3 + 20; if ($t172 < 0 || $t172 + 8 > $__astroCompiler_N) __oob($t172);
$t173 = $l0 + 20; $t174 = unpack('P', $__astroCompiler_M, $t172)[1]; if ($t173 < 0 || $t173 + 8 > $__astroCompiler_N) __oob($t173);
__st64($__astroCompiler_M, $t173, $t174);
$t175 = $l3 + 12; if ($t175 < 0 || $t175 + 8 > $__astroCompiler_N) __oob($t175);
$t176 = $l0 + 12; $t177 = unpack('P', $__astroCompiler_M, $t175)[1]; if ($t176 < 0 || $t176 + 8 > $__astroCompiler_N) __oob($t176);
__st64($__astroCompiler_M, $t176, $t177);
$t178 = $l3 + 4; if ($t178 < 0 || $t178 + 8 > $__astroCompiler_N) __oob($t178);
$t179 = $l0 + 4; $t180 = unpack('P', $__astroCompiler_M, $t178)[1]; if ($t179 < 0 || $t179 + 8 > $__astroCompiler_N) __oob($t179);
__st64($__astroCompiler_M, $t179, $t180);
$t181 = $l0; $t182 = $l4; if ($t181 < 0 || $t181 + 4 > $__astroCompiler_N) __oob($t181);
$__astroCompiler_M[$t181] = chr($t182 & 255); $__astroCompiler_M[$t181 + 1] = chr(($t182 >> 8) & 255); $__astroCompiler_M[$t181 + 2] = chr(($t182 >> 16) & 255); $__astroCompiler_M[$t181 + 3] = chr(($t182 >> 24) & 255);
break 3;
} while (false);
C7427::f7427($l3, $l2);
$t183 = $l3; if ($t183 < 0 || $t183 + 4 > $__astroCompiler_N) __oob($t183);
$l4 = unpack('V', $__astroCompiler_M, $t183)[1];
$t184 = ($l4 === 4294967294);
if ($t184) { break 1; }
$t185 = $l3 + 28; if ($t185 < 0 || $t185 + 4 > $__astroCompiler_N) __oob($t185);
$t186 = $l0 + 28; $t187 = unpack('V', $__astroCompiler_M, $t185)[1]; if ($t186 < 0 || $t186 + 4 > $__astroCompiler_N) __oob($t186);
$__astroCompiler_M[$t186] = chr($t187 & 255); $__astroCompiler_M[$t186 + 1] = chr(($t187 >> 8) & 255); $__astroCompiler_M[$t186 + 2] = chr(($t187 >> 16) & 255); $__astroCompiler_M[$t186 + 3] = chr(($t187 >> 24) & 255);
$t188 = $l3 + 20; if ($t188 < 0 || $t188 + 8 > $__astroCompiler_N) __oob($t188);
$t189 = $l0 + 20; $t190 = unpack('P', $__astroCompiler_M, $t188)[1]; if ($t189 < 0 || $t189 + 8 > $__astroCompiler_N) __oob($t189);
__st64($__astroCompiler_M, $t189, $t190);
$t191 = $l3 + 12; if ($t191 < 0 || $t191 + 8 > $__astroCompiler_N) __oob($t191);
$t192 = $l0 + 12; $t193 = unpack('P', $__astroCompiler_M, $t191)[1]; if ($t192 < 0 || $t192 + 8 > $__astroCompiler_N) __oob($t192);
__st64($__astroCompiler_M, $t192, $t193);
$t194 = $l3 + 4; if ($t194 < 0 || $t194 + 8 > $__astroCompiler_N) __oob($t194);
$t195 = $l0 + 4; $t196 = unpack('P', $__astroCompiler_M, $t194)[1]; if ($t195 < 0 || $t195 + 8 > $__astroCompiler_N) __oob($t195);
__st64($__astroCompiler_M, $t195, $t196);
$t197 = $l0; $t198 = $l4; if ($t197 < 0 || $t197 + 4 > $__astroCompiler_N) __oob($t197);
$__astroCompiler_M[$t197] = chr($t198 & 255); $__astroCompiler_M[$t197 + 1] = chr(($t198 >> 8) & 255); $__astroCompiler_M[$t197 + 2] = chr(($t198 >> 16) & 255); $__astroCompiler_M[$t197 + 3] = chr(($t198 >> 24) & 255);
break 2;
} while (false);
C7486::f7486($l3, $l2, 123);
do {
$t199 = $l3; if ($t199 < 0 || $t199 + 4 > $__astroCompiler_N) __oob($t199);
$l4 = unpack('V', $__astroCompiler_M, $t199)[1];
$t200 = ($l4 === 4294967294);
if ($t200) { break 1; }
$t201 = $l3 + 28; if ($t201 < 0 || $t201 + 4 > $__astroCompiler_N) __oob($t201);
$t202 = $l0 + 28; $t203 = unpack('V', $__astroCompiler_M, $t201)[1]; if ($t202 < 0 || $t202 + 4 > $__astroCompiler_N) __oob($t202);
$__astroCompiler_M[$t202] = chr($t203 & 255); $__astroCompiler_M[$t202 + 1] = chr(($t203 >> 8) & 255); $__astroCompiler_M[$t202 + 2] = chr(($t203 >> 16) & 255); $__astroCompiler_M[$t202 + 3] = chr(($t203 >> 24) & 255);
$t204 = $l3 + 20; if ($t204 < 0 || $t204 + 8 > $__astroCompiler_N) __oob($t204);
$t205 = $l0 + 20; $t206 = unpack('P', $__astroCompiler_M, $t204)[1]; if ($t205 < 0 || $t205 + 8 > $__astroCompiler_N) __oob($t205);
__st64($__astroCompiler_M, $t205, $t206);
$t207 = $l3 + 12; if ($t207 < 0 || $t207 + 8 > $__astroCompiler_N) __oob($t207);
$t208 = $l0 + 12; $t209 = unpack('P', $__astroCompiler_M, $t207)[1]; if ($t208 < 0 || $t208 + 8 > $__astroCompiler_N) __oob($t208);
__st64($__astroCompiler_M, $t208, $t209);
$t210 = $l3 + 4; if ($t210 < 0 || $t210 + 8 > $__astroCompiler_N) __oob($t210);
$t211 = $l0 + 4; $t212 = unpack('P', $__astroCompiler_M, $t210)[1]; if ($t211 < 0 || $t211 + 8 > $__astroCompiler_N) __oob($t211);
__st64($__astroCompiler_M, $t211, $t212);
$t213 = $l0; $t214 = $l4; if ($t213 < 0 || $t213 + 4 > $__astroCompiler_N) __oob($t213);
$__astroCompiler_M[$t213] = chr($t214 & 255); $__astroCompiler_M[$t213 + 1] = chr(($t214 >> 8) & 255); $__astroCompiler_M[$t213 + 2] = chr(($t214 >> 16) & 255); $__astroCompiler_M[$t213 + 3] = chr(($t214 >> 24) & 255);
break 2;
} while (false);
$t215 = $l2 + 231; if ($t215 < 0 || $t215 + 1 > $__astroCompiler_N) __oob($t215);
$t216 = $l2 + 231; $t217 = ((ord($__astroCompiler_M[$t215])) + 2) & 0xFFFFFFFF; if ($t216 < 0 || $t216 + 1 > $__astroCompiler_N) __oob($t216);
$__astroCompiler_M[$t216] = chr($t217 & 255);
C8876::f8876($l3, $l2);
do {
$t218 = $l3; if ($t218 < 0 || $t218 + 4 > $__astroCompiler_N) __oob($t218);
$l4 = unpack('V', $__astroCompiler_M, $t218)[1];
$t219 = ($l4 === 4294967294);
if ($t219) { break 1; }
$t220 = $l3 + 28; if ($t220 < 0 || $t220 + 4 > $__astroCompiler_N) __oob($t220);
$t221 = $l0 + 28; $t222 = unpack('V', $__astroCompiler_M, $t220)[1]; if ($t221 < 0 || $t221 + 4 > $__astroCompiler_N) __oob($t221);
$__astroCompiler_M[$t221] = chr($t222 & 255); $__astroCompiler_M[$t221 + 1] = chr(($t222 >> 8) & 255); $__astroCompiler_M[$t221 + 2] = chr(($t222 >> 16) & 255); $__astroCompiler_M[$t221 + 3] = chr(($t222 >> 24) & 255);
$t223 = $l3 + 20; if ($t223 < 0 || $t223 + 8 > $__astroCompiler_N) __oob($t223);
$t224 = $l0 + 20; $t225 = unpack('P', $__astroCompiler_M, $t223)[1]; if ($t224 < 0 || $t224 + 8 > $__astroCompiler_N) __oob($t224);
__st64($__astroCompiler_M, $t224, $t225);
$t226 = $l3 + 12; if ($t226 < 0 || $t226 + 8 > $__astroCompiler_N) __oob($t226);
$t227 = $l0 + 12; $t228 = unpack('P', $__astroCompiler_M, $t226)[1]; if ($t227 < 0 || $t227 + 8 > $__astroCompiler_N) __oob($t227);
__st64($__astroCompiler_M, $t227, $t228);
$t229 = $l3 + 4; if ($t229 < 0 || $t229 + 8 > $__astroCompiler_N) __oob($t229);
$t230 = $l0 + 4; $t231 = unpack('P', $__astroCompiler_M, $t229)[1]; if ($t230 < 0 || $t230 + 8 > $__astroCompiler_N) __oob($t230);
__st64($__astroCompiler_M, $t230, $t231);
$t232 = $l0; $t233 = $l4; if ($t232 < 0 || $t232 + 4 > $__astroCompiler_N) __oob($t232);
$__astroCompiler_M[$t232] = chr($t233 & 255); $__astroCompiler_M[$t232 + 1] = chr(($t233 >> 8) & 255); $__astroCompiler_M[$t232 + 2] = chr(($t233 >> 16) & 255); $__astroCompiler_M[$t232 + 3] = chr(($t233 >> 24) & 255);
break 2;
} while (false);
C79::f79($l3, $l2, $l1);
do {
$t234 = $l3; if ($t234 < 0 || $t234 + 4 > $__astroCompiler_N) __oob($t234);
$l1 = unpack('V', $__astroCompiler_M, $t234)[1];
$t235 = ($l1 === 4294967294);
if ($t235) { break 1; }
$t236 = $l3 + 28; if ($t236 < 0 || $t236 + 4 > $__astroCompiler_N) __oob($t236);
$t237 = $l0 + 28; $t238 = unpack('V', $__astroCompiler_M, $t236)[1]; if ($t237 < 0 || $t237 + 4 > $__astroCompiler_N) __oob($t237);
$__astroCompiler_M[$t237] = chr($t238 & 255); $__astroCompiler_M[$t237 + 1] = chr(($t238 >> 8) & 255); $__astroCompiler_M[$t237 + 2] = chr(($t238 >> 16) & 255); $__astroCompiler_M[$t237 + 3] = chr(($t238 >> 24) & 255);
$t239 = $l3 + 20; if ($t239 < 0 || $t239 + 8 > $__astroCompiler_N) __oob($t239);
$t240 = $l0 + 20; $t241 = unpack('P', $__astroCompiler_M, $t239)[1]; if ($t240 < 0 || $t240 + 8 > $__astroCompiler_N) __oob($t240);
__st64($__astroCompiler_M, $t240, $t241);
$t242 = $l3 + 12; if ($t242 < 0 || $t242 + 8 > $__astroCompiler_N) __oob($t242);
$t243 = $l0 + 12; $t244 = unpack('P', $__astroCompiler_M, $t242)[1]; if ($t243 < 0 || $t243 + 8 > $__astroCompiler_N) __oob($t243);
__st64($__astroCompiler_M, $t243, $t244);
$t245 = $l3 + 4; if ($t245 < 0 || $t245 + 8 > $__astroCompiler_N) __oob($t245);
$t246 = $l0 + 4; $t247 = unpack('P', $__astroCompiler_M, $t245)[1]; if ($t246 < 0 || $t246 + 8 > $__astroCompiler_N) __oob($t246);
__st64($__astroCompiler_M, $t246, $t247);
$t248 = $l0; $t249 = $l1; if ($t248 < 0 || $t248 + 4 > $__astroCompiler_N) __oob($t248);
$__astroCompiler_M[$t248] = chr($t249 & 255); $__astroCompiler_M[$t248 + 1] = chr(($t249 >> 8) & 255); $__astroCompiler_M[$t248 + 2] = chr(($t249 >> 16) & 255); $__astroCompiler_M[$t248 + 3] = chr(($t249 >> 24) & 255);
break 2;
} while (false);
$t250 = $l2 + 231; if ($t250 < 0 || $t250 + 1 > $__astroCompiler_N) __oob($t250);
$t251 = $l2 + 231; $t252 = ((ord($__astroCompiler_M[$t250])) + 4294967294) & 0xFFFFFFFF; if ($t251 < 0 || $t251 + 1 > $__astroCompiler_N) __oob($t251);
$__astroCompiler_M[$t251] = chr($t252 & 255);
C8876::f8876($l3, $l2);
do {
$t253 = $l3; if ($t253 < 0 || $t253 + 4 > $__astroCompiler_N) __oob($t253);
$l1 = unpack('V', $__astroCompiler_M, $t253)[1];
$t254 = ($l1 === 4294967294);
if ($t254) { break 1; }
$t255 = $l3 + 28; if ($t255 < 0 || $t255 + 4 > $__astroCompiler_N) __oob($t255);
$t256 = $l0 + 28; $t257 = unpack('V', $__astroCompiler_M, $t255)[1]; if ($t256 < 0 || $t256 + 4 > $__astroCompiler_N) __oob($t256);
$__astroCompiler_M[$t256] = chr($t257 & 255); $__astroCompiler_M[$t256 + 1] = chr(($t257 >> 8) & 255); $__astroCompiler_M[$t256 + 2] = chr(($t257 >> 16) & 255); $__astroCompiler_M[$t256 + 3] = chr(($t257 >> 24) & 255);
$t258 = $l3 + 20; if ($t258 < 0 || $t258 + 8 > $__astroCompiler_N) __oob($t258);
$t259 = $l0 + 20; $t260 = unpack('P', $__astroCompiler_M, $t258)[1]; if ($t259 < 0 || $t259 + 8 > $__astroCompiler_N) __oob($t259);
__st64($__astroCompiler_M, $t259, $t260);
$t261 = $l3 + 12; if ($t261 < 0 || $t261 + 8 > $__astroCompiler_N) __oob($t261);
$t262 = $l0 + 12; $t263 = unpack('P', $__astroCompiler_M, $t261)[1]; if ($t262 < 0 || $t262 + 8 > $__astroCompiler_N) __oob($t262);
__st64($__astroCompiler_M, $t262, $t263);
$t264 = $l3 + 4; if ($t264 < 0 || $t264 + 8 > $__astroCompiler_N) __oob($t264);
$t265 = $l0 + 4; $t266 = unpack('P', $__astroCompiler_M, $t264)[1]; if ($t265 < 0 || $t265 + 8 > $__astroCompiler_N) __oob($t265);
__st64($__astroCompiler_M, $t265, $t266);
$t267 = $l0; $t268 = $l1; if ($t267 < 0 || $t267 + 4 > $__astroCompiler_N) __oob($t267);
$__astroCompiler_M[$t267] = chr($t268 & 255); $__astroCompiler_M[$t267 + 1] = chr(($t268 >> 8) & 255); $__astroCompiler_M[$t267 + 2] = chr(($t268 >> 16) & 255); $__astroCompiler_M[$t267 + 3] = chr(($t268 >> 24) & 255);
break 2;
} while (false);
C7486::f7486($l0, $l2, 125);
} while (false);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
