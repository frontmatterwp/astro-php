<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8771 {
public static function f8771($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l3; $t1 = 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
do {
do {
$l4 = ($l1 + 8) & 0xFFFFFFFF;
$t2 = C10365::f10365($l4, $l3);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
C8768::f8768($l3, $l4, $l2);
do {
$t4 = $l3; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l4 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = ($l4 === 4294967294);
if ($t5) { break 1; }
$t6 = $l3 + 28; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l0 + 28; $t8 = unpack('V', $__astroCompiler_M, $t6)[1]; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l3 + 20; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$t10 = $l0 + 20; $t11 = unpack('P', $__astroCompiler_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
$t12 = $l3 + 12; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$t13 = $l0 + 12; $t14 = unpack('P', $__astroCompiler_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
$t15 = $l3 + 4; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
$t16 = $l0 + 4; $t17 = unpack('P', $__astroCompiler_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
__st64($__astroCompiler_M, $t16, $t17);
break 3;
} while (false);
C7486::f7486($l3, $l2, 32);
$t18 = $l3; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l4 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = ($l4 === 4294967294);
if ($t19) { break 1; }
$t20 = $l3 + 28; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = $l0 + 28; $t22 = unpack('V', $__astroCompiler_M, $t20)[1]; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l3 + 20; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
$t24 = $l0 + 20; $t25 = unpack('P', $__astroCompiler_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
$t26 = $l3 + 12; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
$t27 = $l0 + 12; $t28 = unpack('P', $__astroCompiler_M, $t26)[1]; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
__st64($__astroCompiler_M, $t27, $t28);
$t29 = $l3 + 4; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
$t30 = $l0 + 4; $t31 = unpack('P', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
__st64($__astroCompiler_M, $t30, $t31);
break 2;
} while (false);
do {
$t32 = $l1 + 52; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$t33 = ((ord($__astroCompiler_M[$t32])) === 0);
if ($t33) { break 1; }
C8769::f8769($l3, ($l1 + 52) & 0xFFFFFFFF, $l2);
do {
$t34 = $l3; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l4 = unpack('V', $__astroCompiler_M, $t34)[1];
$t35 = ($l4 === 4294967294);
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
break 3;
} while (false);
C7486::f7486($l3, $l2, 32);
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
break 2;
} while (false);
$t62 = $l3; $t63 = 1; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
do {
$t64 = C10366::f10366($l1, $l3);
$t65 = ($t64 === 0);
if ($t65) { break 1; }
C8764::f8764($l3, $l1, $l2);
do {
$t66 = $l3; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$l4 = unpack('V', $__astroCompiler_M, $t66)[1];
$t67 = ($l4 === 4294967294);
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
break 3;
} while (false);
C7486::f7486($l3, $l2, 32);
$t80 = $l3; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$l4 = unpack('V', $__astroCompiler_M, $t80)[1];
$t81 = ($l4 === 4294967294);
if ($t81) { break 1; }
$t82 = $l3 + 28; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$t83 = $l0 + 28; $t84 = unpack('V', $__astroCompiler_M, $t82)[1]; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l3 + 20; if ($t85 < 0 || $t85 + 8 > $__astroCompiler_N) __oob($t85);
$t86 = $l0 + 20; $t87 = unpack('P', $__astroCompiler_M, $t85)[1]; if ($t86 < 0 || $t86 + 8 > $__astroCompiler_N) __oob($t86);
__st64($__astroCompiler_M, $t86, $t87);
$t88 = $l3 + 12; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
$t89 = $l0 + 12; $t90 = unpack('P', $__astroCompiler_M, $t88)[1]; if ($t89 < 0 || $t89 + 8 > $__astroCompiler_N) __oob($t89);
__st64($__astroCompiler_M, $t89, $t90);
$t91 = $l3 + 4; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
$t92 = $l0 + 4; $t93 = unpack('P', $__astroCompiler_M, $t91)[1]; if ($t92 < 0 || $t92 + 8 > $__astroCompiler_N) __oob($t92);
__st64($__astroCompiler_M, $t92, $t93);
break 2;
} while (false);
$t94 = $l3; $t95 = 0; if ($t94 < 0 || $t94 + 2 > $__astroCompiler_N) __oob($t94);
$__astroCompiler_M[$t94] = chr($t95 & 255); $__astroCompiler_M[$t94 + 1] = chr(($t95 >> 8) & 255);
do {
$l4 = ($l1 + 44) & 0xFFFFFFFF;
$t96 = C10367::f10367($l4, $l3);
$t97 = ($t96 === 0);
if ($t97) { break 1; }
C8766::f8766($l3, $l4, $l2);
do {
$t98 = $l3; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$l4 = unpack('V', $__astroCompiler_M, $t98)[1];
$t99 = ($l4 === 4294967294);
if ($t99) { break 1; }
$t100 = $l3 + 28; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$t101 = $l0 + 28; $t102 = unpack('V', $__astroCompiler_M, $t100)[1]; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$__astroCompiler_M[$t101] = chr($t102 & 255); $__astroCompiler_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroCompiler_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroCompiler_M[$t101 + 3] = chr(($t102 >> 24) & 255);
$t103 = $l3 + 20; if ($t103 < 0 || $t103 + 8 > $__astroCompiler_N) __oob($t103);
$t104 = $l0 + 20; $t105 = unpack('P', $__astroCompiler_M, $t103)[1]; if ($t104 < 0 || $t104 + 8 > $__astroCompiler_N) __oob($t104);
__st64($__astroCompiler_M, $t104, $t105);
$t106 = $l3 + 12; if ($t106 < 0 || $t106 + 8 > $__astroCompiler_N) __oob($t106);
$t107 = $l0 + 12; $t108 = unpack('P', $__astroCompiler_M, $t106)[1]; if ($t107 < 0 || $t107 + 8 > $__astroCompiler_N) __oob($t107);
__st64($__astroCompiler_M, $t107, $t108);
$t109 = $l3 + 4; if ($t109 < 0 || $t109 + 8 > $__astroCompiler_N) __oob($t109);
$t110 = $l0 + 4; $t111 = unpack('P', $__astroCompiler_M, $t109)[1]; if ($t110 < 0 || $t110 + 8 > $__astroCompiler_N) __oob($t110);
__st64($__astroCompiler_M, $t110, $t111);
break 3;
} while (false);
C7486::f7486($l3, $l2, 32);
$t112 = $l3; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$l4 = unpack('V', $__astroCompiler_M, $t112)[1];
$t113 = ($l4 === 4294967294);
if ($t113) { break 1; }
$t114 = $l3 + 28; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
$t115 = $l0 + 28; $t116 = unpack('V', $__astroCompiler_M, $t114)[1]; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$__astroCompiler_M[$t115] = chr($t116 & 255); $__astroCompiler_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroCompiler_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroCompiler_M[$t115 + 3] = chr(($t116 >> 24) & 255);
$t117 = $l3 + 20; if ($t117 < 0 || $t117 + 8 > $__astroCompiler_N) __oob($t117);
$t118 = $l0 + 20; $t119 = unpack('P', $__astroCompiler_M, $t117)[1]; if ($t118 < 0 || $t118 + 8 > $__astroCompiler_N) __oob($t118);
__st64($__astroCompiler_M, $t118, $t119);
$t120 = $l3 + 12; if ($t120 < 0 || $t120 + 8 > $__astroCompiler_N) __oob($t120);
$t121 = $l0 + 12; $t122 = unpack('P', $__astroCompiler_M, $t120)[1]; if ($t121 < 0 || $t121 + 8 > $__astroCompiler_N) __oob($t121);
__st64($__astroCompiler_M, $t121, $t122);
$t123 = $l3 + 4; if ($t123 < 0 || $t123 + 8 > $__astroCompiler_N) __oob($t123);
$t124 = $l0 + 4; $t125 = unpack('P', $__astroCompiler_M, $t123)[1]; if ($t124 < 0 || $t124 + 8 > $__astroCompiler_N) __oob($t124);
__st64($__astroCompiler_M, $t124, $t125);
break 2;
} while (false);
C8765::f8765($l3, ($l1 + 16) & 0xFFFFFFFF, $l2);
do {
$t126 = $l3; if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
$l4 = unpack('V', $__astroCompiler_M, $t126)[1];
$t127 = ($l4 === 4294967294);
if ($t127) { break 1; }
$t128 = $l3 + 28; if ($t128 < 0 || $t128 + 4 > $__astroCompiler_N) __oob($t128);
$t129 = $l0 + 28; $t130 = unpack('V', $__astroCompiler_M, $t128)[1]; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
$__astroCompiler_M[$t129] = chr($t130 & 255); $__astroCompiler_M[$t129 + 1] = chr(($t130 >> 8) & 255); $__astroCompiler_M[$t129 + 2] = chr(($t130 >> 16) & 255); $__astroCompiler_M[$t129 + 3] = chr(($t130 >> 24) & 255);
$t131 = $l3 + 20; if ($t131 < 0 || $t131 + 8 > $__astroCompiler_N) __oob($t131);
$t132 = $l0 + 20; $t133 = unpack('P', $__astroCompiler_M, $t131)[1]; if ($t132 < 0 || $t132 + 8 > $__astroCompiler_N) __oob($t132);
__st64($__astroCompiler_M, $t132, $t133);
$t134 = $l3 + 12; if ($t134 < 0 || $t134 + 8 > $__astroCompiler_N) __oob($t134);
$t135 = $l0 + 12; $t136 = unpack('P', $__astroCompiler_M, $t134)[1]; if ($t135 < 0 || $t135 + 8 > $__astroCompiler_N) __oob($t135);
__st64($__astroCompiler_M, $t135, $t136);
$t137 = $l3 + 4; if ($t137 < 0 || $t137 + 8 > $__astroCompiler_N) __oob($t137);
$t138 = $l0 + 4; $t139 = unpack('P', $__astroCompiler_M, $t137)[1]; if ($t138 < 0 || $t138 + 8 > $__astroCompiler_N) __oob($t138);
__st64($__astroCompiler_M, $t138, $t139);
break 2;
} while (false);
$t140 = $l3; $t141 = 51; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$__astroCompiler_M[$t140] = chr($t141 & 255); $__astroCompiler_M[$t140 + 1] = chr(($t141 >> 8) & 255); $__astroCompiler_M[$t140 + 2] = chr(($t141 >> 16) & 255); $__astroCompiler_M[$t140 + 3] = chr(($t141 >> 24) & 255);
$l5 = ($l1 + 24) & 0xFFFFFFFF;
$t142 = C10368::f10368($l5, $l3);
$l4 = $t142;
C9296::f9296($l3);
do {
$t143 = ($l4 === 0);
if ($t143) { break 1; }
C7476::f7476($l3, $l2, 47, 1);
do {
$t144 = $l3; if ($t144 < 0 || $t144 + 4 > $__astroCompiler_N) __oob($t144);
$l4 = unpack('V', $__astroCompiler_M, $t144)[1];
$t145 = ($l4 === 4294967294);
if ($t145) { break 1; }
$t146 = $l3 + 28; if ($t146 < 0 || $t146 + 4 > $__astroCompiler_N) __oob($t146);
$t147 = $l0 + 28; $t148 = unpack('V', $__astroCompiler_M, $t146)[1]; if ($t147 < 0 || $t147 + 4 > $__astroCompiler_N) __oob($t147);
$__astroCompiler_M[$t147] = chr($t148 & 255); $__astroCompiler_M[$t147 + 1] = chr(($t148 >> 8) & 255); $__astroCompiler_M[$t147 + 2] = chr(($t148 >> 16) & 255); $__astroCompiler_M[$t147 + 3] = chr(($t148 >> 24) & 255);
$t149 = $l3 + 20; if ($t149 < 0 || $t149 + 8 > $__astroCompiler_N) __oob($t149);
$t150 = $l0 + 20; $t151 = unpack('P', $__astroCompiler_M, $t149)[1]; if ($t150 < 0 || $t150 + 8 > $__astroCompiler_N) __oob($t150);
__st64($__astroCompiler_M, $t150, $t151);
$t152 = $l3 + 12; if ($t152 < 0 || $t152 + 8 > $__astroCompiler_N) __oob($t152);
$t153 = $l0 + 12; $t154 = unpack('P', $__astroCompiler_M, $t152)[1]; if ($t153 < 0 || $t153 + 8 > $__astroCompiler_N) __oob($t153);
__st64($__astroCompiler_M, $t153, $t154);
$t155 = $l3 + 4; if ($t155 < 0 || $t155 + 8 > $__astroCompiler_N) __oob($t155);
$t156 = $l0 + 4; $t157 = unpack('P', $__astroCompiler_M, $t155)[1]; if ($t156 < 0 || $t156 + 8 > $__astroCompiler_N) __oob($t156);
__st64($__astroCompiler_M, $t156, $t157);
break 3;
} while (false);
C8770::f8770($l3, $l5, $l2);
$t158 = $l3; if ($t158 < 0 || $t158 + 4 > $__astroCompiler_N) __oob($t158);
$l4 = unpack('V', $__astroCompiler_M, $t158)[1];
$t159 = ($l4 === 4294967294);
if ($t159) { break 1; }
$t160 = $l3 + 28; if ($t160 < 0 || $t160 + 4 > $__astroCompiler_N) __oob($t160);
$t161 = $l0 + 28; $t162 = unpack('V', $__astroCompiler_M, $t160)[1]; if ($t161 < 0 || $t161 + 4 > $__astroCompiler_N) __oob($t161);
$__astroCompiler_M[$t161] = chr($t162 & 255); $__astroCompiler_M[$t161 + 1] = chr(($t162 >> 8) & 255); $__astroCompiler_M[$t161 + 2] = chr(($t162 >> 16) & 255); $__astroCompiler_M[$t161 + 3] = chr(($t162 >> 24) & 255);
$t163 = $l3 + 20; if ($t163 < 0 || $t163 + 8 > $__astroCompiler_N) __oob($t163);
$t164 = $l0 + 20; $t165 = unpack('P', $__astroCompiler_M, $t163)[1]; if ($t164 < 0 || $t164 + 8 > $__astroCompiler_N) __oob($t164);
__st64($__astroCompiler_M, $t164, $t165);
$t166 = $l3 + 12; if ($t166 < 0 || $t166 + 8 > $__astroCompiler_N) __oob($t166);
$t167 = $l0 + 12; $t168 = unpack('P', $__astroCompiler_M, $t166)[1]; if ($t167 < 0 || $t167 + 8 > $__astroCompiler_N) __oob($t167);
__st64($__astroCompiler_M, $t167, $t168);
$t169 = $l3 + 4; if ($t169 < 0 || $t169 + 8 > $__astroCompiler_N) __oob($t169);
$t170 = $l0 + 4; $t171 = unpack('P', $__astroCompiler_M, $t169)[1]; if ($t170 < 0 || $t170 + 8 > $__astroCompiler_N) __oob($t170);
__st64($__astroCompiler_M, $t170, $t171);
break 2;
} while (false);
C7486::f7486($l3, $l2, 32);
do {
$t172 = $l3; if ($t172 < 0 || $t172 + 4 > $__astroCompiler_N) __oob($t172);
$l4 = unpack('V', $__astroCompiler_M, $t172)[1];
$t173 = ($l4 === 4294967294);
if ($t173) { break 1; }
$t174 = $l3 + 28; if ($t174 < 0 || $t174 + 4 > $__astroCompiler_N) __oob($t174);
$t175 = $l0 + 28; $t176 = unpack('V', $__astroCompiler_M, $t174)[1]; if ($t175 < 0 || $t175 + 4 > $__astroCompiler_N) __oob($t175);
$__astroCompiler_M[$t175] = chr($t176 & 255); $__astroCompiler_M[$t175 + 1] = chr(($t176 >> 8) & 255); $__astroCompiler_M[$t175 + 2] = chr(($t176 >> 16) & 255); $__astroCompiler_M[$t175 + 3] = chr(($t176 >> 24) & 255);
$t177 = $l3 + 20; if ($t177 < 0 || $t177 + 8 > $__astroCompiler_N) __oob($t177);
$t178 = $l0 + 20; $t179 = unpack('P', $__astroCompiler_M, $t177)[1]; if ($t178 < 0 || $t178 + 8 > $__astroCompiler_N) __oob($t178);
__st64($__astroCompiler_M, $t178, $t179);
$t180 = $l3 + 12; if ($t180 < 0 || $t180 + 8 > $__astroCompiler_N) __oob($t180);
$t181 = $l0 + 12; $t182 = unpack('P', $__astroCompiler_M, $t180)[1]; if ($t181 < 0 || $t181 + 8 > $__astroCompiler_N) __oob($t181);
__st64($__astroCompiler_M, $t181, $t182);
$t183 = $l3 + 4; if ($t183 < 0 || $t183 + 8 > $__astroCompiler_N) __oob($t183);
$t184 = $l0 + 4; $t185 = unpack('P', $__astroCompiler_M, $t183)[1]; if ($t184 < 0 || $t184 + 8 > $__astroCompiler_N) __oob($t184);
__st64($__astroCompiler_M, $t184, $t185);
break 2;
} while (false);
$t186 = $l1 + 40; if ($t186 < 0 || $t186 + 4 > $__astroCompiler_N) __oob($t186);
$l4 = unpack('V', $__astroCompiler_M, $t186)[1];
$l5 = ($l4 << (3 & 31)) & 0xFFFFFFFF;
$l6 = ($l4 + 4294967295) & 0xFFFFFFFF;
$t187 = $l1 + 36; if ($t187 < 0 || $t187 + 4 > $__astroCompiler_N) __oob($t187);
$l1 = unpack('V', $__astroCompiler_M, $t187)[1];
$l7 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t188 = $l5;
if ($t188) { break 1; }
$l4 = 4294967294;
break 3;
} while (false);
C10155::f10155($l3, $l1, $l2);
do {
$t189 = $l3; if ($t189 < 0 || $t189 + 4 > $__astroCompiler_N) __oob($t189);
$l4 = unpack('V', $__astroCompiler_M, $t189)[1];
$t190 = ($l4 === 4294967294);
if ($t190) { break 1; }
$t191 = $l3 + 28; if ($t191 < 0 || $t191 + 4 > $__astroCompiler_N) __oob($t191);
$t192 = $l0 + 28; $t193 = unpack('V', $__astroCompiler_M, $t191)[1]; if ($t192 < 0 || $t192 + 4 > $__astroCompiler_N) __oob($t192);
$__astroCompiler_M[$t192] = chr($t193 & 255); $__astroCompiler_M[$t192 + 1] = chr(($t193 >> 8) & 255); $__astroCompiler_M[$t192 + 2] = chr(($t193 >> 16) & 255); $__astroCompiler_M[$t192 + 3] = chr(($t193 >> 24) & 255);
$t194 = $l3 + 20; if ($t194 < 0 || $t194 + 8 > $__astroCompiler_N) __oob($t194);
$t195 = $l0 + 20; $t196 = unpack('P', $__astroCompiler_M, $t194)[1]; if ($t195 < 0 || $t195 + 8 > $__astroCompiler_N) __oob($t195);
__st64($__astroCompiler_M, $t195, $t196);
$t197 = $l3 + 12; if ($t197 < 0 || $t197 + 8 > $__astroCompiler_N) __oob($t197);
$t198 = $l0 + 12; $t199 = unpack('P', $__astroCompiler_M, $t197)[1]; if ($t198 < 0 || $t198 + 8 > $__astroCompiler_N) __oob($t198);
__st64($__astroCompiler_M, $t198, $t199);
$t200 = $l3 + 4; if ($t200 < 0 || $t200 + 8 > $__astroCompiler_N) __oob($t200);
$t201 = $l0 + 4; $t202 = unpack('P', $__astroCompiler_M, $t200)[1]; if ($t201 < 0 || $t201 + 8 > $__astroCompiler_N) __oob($t201);
__st64($__astroCompiler_M, $t201, $t202);
break 3;
} while (false);
do {
$t203 = ($l7 >= $l6);
if ($t203) { break 1; }
C7476::f7476($l3, $l2, 44, 0);
$t204 = $l3; if ($t204 < 0 || $t204 + 4 > $__astroCompiler_N) __oob($t204);
$l4 = unpack('V', $__astroCompiler_M, $t204)[1];
$t205 = ($l4 === 4294967294);
if ($t205) { break 1; }
$t206 = $l3 + 28; if ($t206 < 0 || $t206 + 4 > $__astroCompiler_N) __oob($t206);
$t207 = $l0 + 28; $t208 = unpack('V', $__astroCompiler_M, $t206)[1]; if ($t207 < 0 || $t207 + 4 > $__astroCompiler_N) __oob($t207);
$__astroCompiler_M[$t207] = chr($t208 & 255); $__astroCompiler_M[$t207 + 1] = chr(($t208 >> 8) & 255); $__astroCompiler_M[$t207 + 2] = chr(($t208 >> 16) & 255); $__astroCompiler_M[$t207 + 3] = chr(($t208 >> 24) & 255);
$t209 = $l3 + 20; if ($t209 < 0 || $t209 + 8 > $__astroCompiler_N) __oob($t209);
$t210 = $l0 + 20; $t211 = unpack('P', $__astroCompiler_M, $t209)[1]; if ($t210 < 0 || $t210 + 8 > $__astroCompiler_N) __oob($t210);
__st64($__astroCompiler_M, $t210, $t211);
$t212 = $l3 + 12; if ($t212 < 0 || $t212 + 8 > $__astroCompiler_N) __oob($t212);
$t213 = $l0 + 12; $t214 = unpack('P', $__astroCompiler_M, $t212)[1]; if ($t213 < 0 || $t213 + 8 > $__astroCompiler_N) __oob($t213);
__st64($__astroCompiler_M, $t213, $t214);
$t215 = $l3 + 4; if ($t215 < 0 || $t215 + 8 > $__astroCompiler_N) __oob($t215);
$t216 = $l0 + 4; $t217 = unpack('P', $__astroCompiler_M, $t215)[1]; if ($t216 < 0 || $t216 + 8 > $__astroCompiler_N) __oob($t216);
__st64($__astroCompiler_M, $t216, $t217);
break 3;
} while (false);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t218 = $l0; $t219 = $l4; if ($t218 < 0 || $t218 + 4 > $__astroCompiler_N) __oob($t218);
$__astroCompiler_M[$t218] = chr($t219 & 255); $__astroCompiler_M[$t218 + 1] = chr(($t219 >> 8) & 255); $__astroCompiler_M[$t218 + 2] = chr(($t219 >> 16) & 255); $__astroCompiler_M[$t218 + 3] = chr(($t219 >> 24) & 255);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
