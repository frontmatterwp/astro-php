<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C598 {
public static function f598($l0, $l1, $l2) {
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
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1 + 36; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l4 = ord($__astroCompiler_M[$t0]);
$t1 = (($l4 & 2) === 0);
if ($t1) { break 1; }
C7486::f7486($l3, $l2, 64);
do {
$t2 = $l3; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ($l5 === 4294967294);
if ($t3) { break 1; }
$t4 = $l3 + 28; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l0 + 28; $t6 = unpack('V', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l3 + 20; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$t8 = $l0 + 20; $t9 = unpack('P', $__astroCompiler_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
__st64($__astroCompiler_M, $t8, $t9);
$t10 = $l3 + 12; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$t11 = $l0 + 12; $t12 = unpack('P', $__astroCompiler_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
$t13 = $l3 + 4; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$t14 = $l0 + 4; $t15 = unpack('P', $__astroCompiler_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
break 9;
} while (false);
C10099::f10099($l3, 1080446, $l2);
do {
$t16 = $l3; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l5 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = ($l5 === 4294967294);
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
break 9;
} while (false);
C8874::f8874($l3, $l2, 1081761, 10);
do {
$t30 = $l3; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l5 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = ($l5 === 4294967294);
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
break 9;
} while (false);
C656::f656($l3, $l1, $l2);
do {
$t44 = $l3; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l5 = unpack('V', $__astroCompiler_M, $t44)[1];
$t45 = ($l5 === 4294967294);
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
break 9;
} while (false);
C7427::f7427($l3, $l2);
do {
$t58 = $l3; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$l5 = unpack('V', $__astroCompiler_M, $t58)[1];
$t59 = ($l5 === 4294967294);
if ($t59) { break 1; }
$t60 = $l3 + 28; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$t61 = $l0 + 28; $t62 = unpack('V', $__astroCompiler_M, $t60)[1]; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l3 + 20; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
$t64 = $l0 + 20; $t65 = unpack('P', $__astroCompiler_M, $t63)[1]; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
__st64($__astroCompiler_M, $t64, $t65);
$t66 = $l3 + 12; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
$t67 = $l0 + 12; $t68 = unpack('P', $__astroCompiler_M, $t66)[1]; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
__st64($__astroCompiler_M, $t67, $t68);
$t69 = $l3 + 4; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
$t70 = $l0 + 4; $t71 = unpack('P', $__astroCompiler_M, $t69)[1]; if ($t70 < 0 || $t70 + 8 > $__astroCompiler_N) __oob($t70);
__st64($__astroCompiler_M, $t70, $t71);
break 9;
} while (false);
C7486::f7486($l3, $l2, 123);
do {
$t72 = $l3; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$l5 = unpack('V', $__astroCompiler_M, $t72)[1];
$t73 = ($l5 === 4294967294);
if ($t73) { break 1; }
$t74 = $l3 + 28; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$t75 = $l0 + 28; $t76 = unpack('V', $__astroCompiler_M, $t74)[1]; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255); $__astroCompiler_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroCompiler_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroCompiler_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l3 + 20; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
$t78 = $l0 + 20; $t79 = unpack('P', $__astroCompiler_M, $t77)[1]; if ($t78 < 0 || $t78 + 8 > $__astroCompiler_N) __oob($t78);
__st64($__astroCompiler_M, $t78, $t79);
$t80 = $l3 + 12; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
$t81 = $l0 + 12; $t82 = unpack('P', $__astroCompiler_M, $t80)[1]; if ($t81 < 0 || $t81 + 8 > $__astroCompiler_N) __oob($t81);
__st64($__astroCompiler_M, $t81, $t82);
$t83 = $l3 + 4; if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
$t84 = $l0 + 4; $t85 = unpack('P', $__astroCompiler_M, $t83)[1]; if ($t84 < 0 || $t84 + 8 > $__astroCompiler_N) __oob($t84);
__st64($__astroCompiler_M, $t84, $t85);
break 9;
} while (false);
$t86 = $l2 + 231; if ($t86 < 0 || $t86 + 1 > $__astroCompiler_N) __oob($t86);
$t87 = $l2 + 231; $t88 = ((ord($__astroCompiler_M[$t86])) + 2) & 0xFFFFFFFF; if ($t87 < 0 || $t87 + 1 > $__astroCompiler_N) __oob($t87);
$__astroCompiler_M[$t87] = chr($t88 & 255);
$t89 = $l1 + 20; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$l6 = __mul32((unpack('V', $__astroCompiler_M, $t89)[1]), 36);
$t90 = $l1 + 16; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$l7 = unpack('V', $__astroCompiler_M, $t90)[1];
$l5 = 1;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t91 = ($l6 === 0);
if ($t91) { break 1; }
$t92 = $l2 + 228; if ($t92 < 0 || $t92 + 1 > $__astroCompiler_N) __oob($t92);
$t93 = ($l5 | (ord($__astroCompiler_M[$t92]))) & 1;
if ($t93) { break 2; }
C7486::f7486($l3, $l2, 10);
$t94 = $l3; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$l5 = unpack('V', $__astroCompiler_M, $t94)[1];
$t95 = ($l5 === 4294967294);
if ($t95) { break 2; }
$t96 = $l3 + 28; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$t97 = $l0 + 28; $t98 = unpack('V', $__astroCompiler_M, $t96)[1]; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$__astroCompiler_M[$t97] = chr($t98 & 255); $__astroCompiler_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroCompiler_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroCompiler_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$t99 = $l3 + 20; if ($t99 < 0 || $t99 + 8 > $__astroCompiler_N) __oob($t99);
$t100 = $l0 + 20; $t101 = unpack('P', $__astroCompiler_M, $t99)[1]; if ($t100 < 0 || $t100 + 8 > $__astroCompiler_N) __oob($t100);
__st64($__astroCompiler_M, $t100, $t101);
$t102 = $l3 + 12; if ($t102 < 0 || $t102 + 8 > $__astroCompiler_N) __oob($t102);
$t103 = $l0 + 12; $t104 = unpack('P', $__astroCompiler_M, $t102)[1]; if ($t103 < 0 || $t103 + 8 > $__astroCompiler_N) __oob($t103);
__st64($__astroCompiler_M, $t103, $t104);
$t105 = $l3 + 4; if ($t105 < 0 || $t105 + 8 > $__astroCompiler_N) __oob($t105);
$t106 = $l0 + 4; $t107 = unpack('P', $__astroCompiler_M, $t105)[1]; if ($t106 < 0 || $t106 + 8 > $__astroCompiler_N) __oob($t106);
__st64($__astroCompiler_M, $t106, $t107);
break 11;
} while (false);
$t108 = $l2 + 231; if ($t108 < 0 || $t108 + 1 > $__astroCompiler_N) __oob($t108);
$t109 = $l2 + 231; $t110 = ((ord($__astroCompiler_M[$t108])) + 4294967294) & 0xFFFFFFFF; if ($t109 < 0 || $t109 + 1 > $__astroCompiler_N) __oob($t109);
$__astroCompiler_M[$t109] = chr($t110 & 255);
C8876::f8876($l3, $l2);
do {
$t111 = $l3; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$l5 = unpack('V', $__astroCompiler_M, $t111)[1];
$t112 = ($l5 === 4294967294);
if ($t112) { break 1; }
$t113 = $l3 + 28; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$t114 = $l0 + 28; $t115 = unpack('V', $__astroCompiler_M, $t113)[1]; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
$__astroCompiler_M[$t114] = chr($t115 & 255); $__astroCompiler_M[$t114 + 1] = chr(($t115 >> 8) & 255); $__astroCompiler_M[$t114 + 2] = chr(($t115 >> 16) & 255); $__astroCompiler_M[$t114 + 3] = chr(($t115 >> 24) & 255);
$t116 = $l3 + 20; if ($t116 < 0 || $t116 + 8 > $__astroCompiler_N) __oob($t116);
$t117 = $l0 + 20; $t118 = unpack('P', $__astroCompiler_M, $t116)[1]; if ($t117 < 0 || $t117 + 8 > $__astroCompiler_N) __oob($t117);
__st64($__astroCompiler_M, $t117, $t118);
$t119 = $l3 + 12; if ($t119 < 0 || $t119 + 8 > $__astroCompiler_N) __oob($t119);
$t120 = $l0 + 12; $t121 = unpack('P', $__astroCompiler_M, $t119)[1]; if ($t120 < 0 || $t120 + 8 > $__astroCompiler_N) __oob($t120);
__st64($__astroCompiler_M, $t120, $t121);
$t122 = $l3 + 4; if ($t122 < 0 || $t122 + 8 > $__astroCompiler_N) __oob($t122);
$t123 = $l0 + 4; $t124 = unpack('P', $__astroCompiler_M, $t122)[1]; if ($t123 < 0 || $t123 + 8 > $__astroCompiler_N) __oob($t123);
__st64($__astroCompiler_M, $t123, $t124);
break 11;
} while (false);
C7486::f7486($l3, $l2, 125);
do {
$t125 = $l3; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$l5 = unpack('V', $__astroCompiler_M, $t125)[1];
$t126 = ($l5 === 4294967294);
if ($t126) { break 1; }
$t127 = $l3 + 28; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$t128 = $l0 + 28; $t129 = unpack('V', $__astroCompiler_M, $t127)[1]; if ($t128 < 0 || $t128 + 4 > $__astroCompiler_N) __oob($t128);
$__astroCompiler_M[$t128] = chr($t129 & 255); $__astroCompiler_M[$t128 + 1] = chr(($t129 >> 8) & 255); $__astroCompiler_M[$t128 + 2] = chr(($t129 >> 16) & 255); $__astroCompiler_M[$t128 + 3] = chr(($t129 >> 24) & 255);
$t130 = $l3 + 20; if ($t130 < 0 || $t130 + 8 > $__astroCompiler_N) __oob($t130);
$t131 = $l0 + 20; $t132 = unpack('P', $__astroCompiler_M, $t130)[1]; if ($t131 < 0 || $t131 + 8 > $__astroCompiler_N) __oob($t131);
__st64($__astroCompiler_M, $t131, $t132);
$t133 = $l3 + 12; if ($t133 < 0 || $t133 + 8 > $__astroCompiler_N) __oob($t133);
$t134 = $l0 + 12; $t135 = unpack('P', $__astroCompiler_M, $t133)[1]; if ($t134 < 0 || $t134 + 8 > $__astroCompiler_N) __oob($t134);
__st64($__astroCompiler_M, $t134, $t135);
$t136 = $l3 + 4; if ($t136 < 0 || $t136 + 8 > $__astroCompiler_N) __oob($t136);
$t137 = $l0 + 4; $t138 = unpack('P', $__astroCompiler_M, $t136)[1]; if ($t137 < 0 || $t137 + 8 > $__astroCompiler_N) __oob($t137);
__st64($__astroCompiler_M, $t137, $t138);
break 11;
} while (false);
$t139 = (($l4 & 4) === 0);
if ($t139) { break 5; }
do {
$t140 = $l2 + 228; if ($t140 < 0 || $t140 + 1 > $__astroCompiler_N) __oob($t140);
$t141 = ord($__astroCompiler_M[$t140]);
if ($t141) { break 1; }
C7486::f7486($l3, $l2, 10);
$t142 = $l3; if ($t142 < 0 || $t142 + 4 > $__astroCompiler_N) __oob($t142);
$l5 = unpack('V', $__astroCompiler_M, $t142)[1];
$t143 = ($l5 === 4294967294);
if ($t143) { break 1; }
$t144 = $l3 + 28; if ($t144 < 0 || $t144 + 4 > $__astroCompiler_N) __oob($t144);
$t145 = $l0 + 28; $t146 = unpack('V', $__astroCompiler_M, $t144)[1]; if ($t145 < 0 || $t145 + 4 > $__astroCompiler_N) __oob($t145);
$__astroCompiler_M[$t145] = chr($t146 & 255); $__astroCompiler_M[$t145 + 1] = chr(($t146 >> 8) & 255); $__astroCompiler_M[$t145 + 2] = chr(($t146 >> 16) & 255); $__astroCompiler_M[$t145 + 3] = chr(($t146 >> 24) & 255);
$t147 = $l3 + 20; if ($t147 < 0 || $t147 + 8 > $__astroCompiler_N) __oob($t147);
$t148 = $l0 + 20; $t149 = unpack('P', $__astroCompiler_M, $t147)[1]; if ($t148 < 0 || $t148 + 8 > $__astroCompiler_N) __oob($t148);
__st64($__astroCompiler_M, $t148, $t149);
$t150 = $l3 + 12; if ($t150 < 0 || $t150 + 8 > $__astroCompiler_N) __oob($t150);
$t151 = $l0 + 12; $t152 = unpack('P', $__astroCompiler_M, $t150)[1]; if ($t151 < 0 || $t151 + 8 > $__astroCompiler_N) __oob($t151);
__st64($__astroCompiler_M, $t151, $t152);
$t153 = $l3 + 4; if ($t153 < 0 || $t153 + 8 > $__astroCompiler_N) __oob($t153);
$t154 = $l0 + 4; $t155 = unpack('P', $__astroCompiler_M, $t153)[1]; if ($t154 < 0 || $t154 + 8 > $__astroCompiler_N) __oob($t154);
__st64($__astroCompiler_M, $t154, $t155);
break 11;
} while (false);
C8876::f8876($l3, $l2);
$t156 = $l3; if ($t156 < 0 || $t156 + 4 > $__astroCompiler_N) __oob($t156);
$l5 = unpack('V', $__astroCompiler_M, $t156)[1];
$t157 = ($l5 === 4294967294);
if ($t157) { break 4; }
$t158 = $l3 + 28; if ($t158 < 0 || $t158 + 4 > $__astroCompiler_N) __oob($t158);
$t159 = $l0 + 28; $t160 = unpack('V', $__astroCompiler_M, $t158)[1]; if ($t159 < 0 || $t159 + 4 > $__astroCompiler_N) __oob($t159);
$__astroCompiler_M[$t159] = chr($t160 & 255); $__astroCompiler_M[$t159 + 1] = chr(($t160 >> 8) & 255); $__astroCompiler_M[$t159 + 2] = chr(($t160 >> 16) & 255); $__astroCompiler_M[$t159 + 3] = chr(($t160 >> 24) & 255);
$t161 = $l3 + 20; if ($t161 < 0 || $t161 + 8 > $__astroCompiler_N) __oob($t161);
$t162 = $l0 + 20; $t163 = unpack('P', $__astroCompiler_M, $t161)[1]; if ($t162 < 0 || $t162 + 8 > $__astroCompiler_N) __oob($t162);
__st64($__astroCompiler_M, $t162, $t163);
$t164 = $l3 + 12; if ($t164 < 0 || $t164 + 8 > $__astroCompiler_N) __oob($t164);
$t165 = $l0 + 12; $t166 = unpack('P', $__astroCompiler_M, $t164)[1]; if ($t165 < 0 || $t165 + 8 > $__astroCompiler_N) __oob($t165);
__st64($__astroCompiler_M, $t165, $t166);
$t167 = $l3 + 4; if ($t167 < 0 || $t167 + 8 > $__astroCompiler_N) __oob($t167);
$t168 = $l0 + 4; $t169 = unpack('P', $__astroCompiler_M, $t167)[1]; if ($t168 < 0 || $t168 + 8 > $__astroCompiler_N) __oob($t168);
__st64($__astroCompiler_M, $t168, $t169);
break 10;
} while (false);
C8876::f8876($l3, $l2);
do {
$t170 = $l3; if ($t170 < 0 || $t170 + 4 > $__astroCompiler_N) __oob($t170);
$l5 = unpack('V', $__astroCompiler_M, $t170)[1];
$t171 = ($l5 === 4294967294);
if ($t171) { break 1; }
$t172 = $l3 + 28; if ($t172 < 0 || $t172 + 4 > $__astroCompiler_N) __oob($t172);
$t173 = $l0 + 28; $t174 = unpack('V', $__astroCompiler_M, $t172)[1]; if ($t173 < 0 || $t173 + 4 > $__astroCompiler_N) __oob($t173);
$__astroCompiler_M[$t173] = chr($t174 & 255); $__astroCompiler_M[$t173 + 1] = chr(($t174 >> 8) & 255); $__astroCompiler_M[$t173 + 2] = chr(($t174 >> 16) & 255); $__astroCompiler_M[$t173 + 3] = chr(($t174 >> 24) & 255);
$t175 = $l3 + 20; if ($t175 < 0 || $t175 + 8 > $__astroCompiler_N) __oob($t175);
$t176 = $l0 + 20; $t177 = unpack('P', $__astroCompiler_M, $t175)[1]; if ($t176 < 0 || $t176 + 8 > $__astroCompiler_N) __oob($t176);
__st64($__astroCompiler_M, $t176, $t177);
$t178 = $l3 + 12; if ($t178 < 0 || $t178 + 8 > $__astroCompiler_N) __oob($t178);
$t179 = $l0 + 12; $t180 = unpack('P', $__astroCompiler_M, $t178)[1]; if ($t179 < 0 || $t179 + 8 > $__astroCompiler_N) __oob($t179);
__st64($__astroCompiler_M, $t179, $t180);
$t181 = $l3 + 4; if ($t181 < 0 || $t181 + 8 > $__astroCompiler_N) __oob($t181);
$t182 = $l0 + 4; $t183 = unpack('P', $__astroCompiler_M, $t181)[1]; if ($t182 < 0 || $t182 + 8 > $__astroCompiler_N) __oob($t182);
__st64($__astroCompiler_M, $t182, $t183);
break 10;
} while (false);
C657::f657($l3, $l7, $l2);
do {
$t184 = $l3; if ($t184 < 0 || $t184 + 4 > $__astroCompiler_N) __oob($t184);
$l5 = unpack('V', $__astroCompiler_M, $t184)[1];
$t185 = ($l5 === 4294967294);
if ($t185) { break 1; }
$t186 = $l3 + 28; if ($t186 < 0 || $t186 + 4 > $__astroCompiler_N) __oob($t186);
$t187 = $l0 + 28; $t188 = unpack('V', $__astroCompiler_M, $t186)[1]; if ($t187 < 0 || $t187 + 4 > $__astroCompiler_N) __oob($t187);
$__astroCompiler_M[$t187] = chr($t188 & 255); $__astroCompiler_M[$t187 + 1] = chr(($t188 >> 8) & 255); $__astroCompiler_M[$t187 + 2] = chr(($t188 >> 16) & 255); $__astroCompiler_M[$t187 + 3] = chr(($t188 >> 24) & 255);
$t189 = $l3 + 20; if ($t189 < 0 || $t189 + 8 > $__astroCompiler_N) __oob($t189);
$t190 = $l0 + 20; $t191 = unpack('P', $__astroCompiler_M, $t189)[1]; if ($t190 < 0 || $t190 + 8 > $__astroCompiler_N) __oob($t190);
__st64($__astroCompiler_M, $t190, $t191);
$t192 = $l3 + 12; if ($t192 < 0 || $t192 + 8 > $__astroCompiler_N) __oob($t192);
$t193 = $l0 + 12; $t194 = unpack('P', $__astroCompiler_M, $t192)[1]; if ($t193 < 0 || $t193 + 8 > $__astroCompiler_N) __oob($t193);
__st64($__astroCompiler_M, $t193, $t194);
$t195 = $l3 + 4; if ($t195 < 0 || $t195 + 8 > $__astroCompiler_N) __oob($t195);
$t196 = $l0 + 4; $t197 = unpack('P', $__astroCompiler_M, $t195)[1]; if ($t196 < 0 || $t196 + 8 > $__astroCompiler_N) __oob($t196);
__st64($__astroCompiler_M, $t196, $t197);
break 10;
} while (false);
$l7 = ($l7 + 36) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967260) & 0xFFFFFFFF;
$l5 = 0;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t198 = $l4 & 4;
if ($t198) { break 1; }
$t199 = $l4 & 16;
if ($t199) { break 3; }
$t200 = $l4 & 1;
if ($t200) { break 5; }
break 6;
} while (false);
C7486::f7486($l3, $l2, 64);
do {
$t201 = $l3; if ($t201 < 0 || $t201 + 4 > $__astroCompiler_N) __oob($t201);
$l5 = unpack('V', $__astroCompiler_M, $t201)[1];
$t202 = ($l5 === 4294967294);
if ($t202) { break 1; }
$t203 = $l3 + 28; if ($t203 < 0 || $t203 + 4 > $__astroCompiler_N) __oob($t203);
$t204 = $l0 + 28; $t205 = unpack('V', $__astroCompiler_M, $t203)[1]; if ($t204 < 0 || $t204 + 4 > $__astroCompiler_N) __oob($t204);
$__astroCompiler_M[$t204] = chr($t205 & 255); $__astroCompiler_M[$t204 + 1] = chr(($t205 >> 8) & 255); $__astroCompiler_M[$t204 + 2] = chr(($t205 >> 16) & 255); $__astroCompiler_M[$t204 + 3] = chr(($t205 >> 24) & 255);
$t206 = $l3 + 20; if ($t206 < 0 || $t206 + 8 > $__astroCompiler_N) __oob($t206);
$t207 = $l0 + 20; $t208 = unpack('P', $__astroCompiler_M, $t206)[1]; if ($t207 < 0 || $t207 + 8 > $__astroCompiler_N) __oob($t207);
__st64($__astroCompiler_M, $t207, $t208);
$t209 = $l3 + 12; if ($t209 < 0 || $t209 + 8 > $__astroCompiler_N) __oob($t209);
$t210 = $l0 + 12; $t211 = unpack('P', $__astroCompiler_M, $t209)[1]; if ($t210 < 0 || $t210 + 8 > $__astroCompiler_N) __oob($t210);
__st64($__astroCompiler_M, $t210, $t211);
$t212 = $l3 + 4; if ($t212 < 0 || $t212 + 8 > $__astroCompiler_N) __oob($t212);
$t213 = $l0 + 4; $t214 = unpack('P', $__astroCompiler_M, $t212)[1]; if ($t213 < 0 || $t213 + 8 > $__astroCompiler_N) __oob($t213);
__st64($__astroCompiler_M, $t213, $t214);
break 7;
} while (false);
C10099::f10099($l3, 1080447, $l2);
do {
$t215 = $l3; if ($t215 < 0 || $t215 + 4 > $__astroCompiler_N) __oob($t215);
$l5 = unpack('V', $__astroCompiler_M, $t215)[1];
$t216 = ($l5 === 4294967294);
if ($t216) { break 1; }
$t217 = $l3 + 28; if ($t217 < 0 || $t217 + 4 > $__astroCompiler_N) __oob($t217);
$t218 = $l0 + 28; $t219 = unpack('V', $__astroCompiler_M, $t217)[1]; if ($t218 < 0 || $t218 + 4 > $__astroCompiler_N) __oob($t218);
$__astroCompiler_M[$t218] = chr($t219 & 255); $__astroCompiler_M[$t218 + 1] = chr(($t219 >> 8) & 255); $__astroCompiler_M[$t218 + 2] = chr(($t219 >> 16) & 255); $__astroCompiler_M[$t218 + 3] = chr(($t219 >> 24) & 255);
$t220 = $l3 + 20; if ($t220 < 0 || $t220 + 8 > $__astroCompiler_N) __oob($t220);
$t221 = $l0 + 20; $t222 = unpack('P', $__astroCompiler_M, $t220)[1]; if ($t221 < 0 || $t221 + 8 > $__astroCompiler_N) __oob($t221);
__st64($__astroCompiler_M, $t221, $t222);
$t223 = $l3 + 12; if ($t223 < 0 || $t223 + 8 > $__astroCompiler_N) __oob($t223);
$t224 = $l0 + 12; $t225 = unpack('P', $__astroCompiler_M, $t223)[1]; if ($t224 < 0 || $t224 + 8 > $__astroCompiler_N) __oob($t224);
__st64($__astroCompiler_M, $t224, $t225);
$t226 = $l3 + 4; if ($t226 < 0 || $t226 + 8 > $__astroCompiler_N) __oob($t226);
$t227 = $l0 + 4; $t228 = unpack('P', $__astroCompiler_M, $t226)[1]; if ($t227 < 0 || $t227 + 8 > $__astroCompiler_N) __oob($t227);
__st64($__astroCompiler_M, $t227, $t228);
break 7;
} while (false);
C8874::f8874($l3, $l2, 1081761, 10);
do {
$t229 = $l3; if ($t229 < 0 || $t229 + 4 > $__astroCompiler_N) __oob($t229);
$l5 = unpack('V', $__astroCompiler_M, $t229)[1];
$t230 = ($l5 === 4294967294);
if ($t230) { break 1; }
$t231 = $l3 + 28; if ($t231 < 0 || $t231 + 4 > $__astroCompiler_N) __oob($t231);
$t232 = $l0 + 28; $t233 = unpack('V', $__astroCompiler_M, $t231)[1]; if ($t232 < 0 || $t232 + 4 > $__astroCompiler_N) __oob($t232);
$__astroCompiler_M[$t232] = chr($t233 & 255); $__astroCompiler_M[$t232 + 1] = chr(($t233 >> 8) & 255); $__astroCompiler_M[$t232 + 2] = chr(($t233 >> 16) & 255); $__astroCompiler_M[$t232 + 3] = chr(($t233 >> 24) & 255);
$t234 = $l3 + 20; if ($t234 < 0 || $t234 + 8 > $__astroCompiler_N) __oob($t234);
$t235 = $l0 + 20; $t236 = unpack('P', $__astroCompiler_M, $t234)[1]; if ($t235 < 0 || $t235 + 8 > $__astroCompiler_N) __oob($t235);
__st64($__astroCompiler_M, $t235, $t236);
$t237 = $l3 + 12; if ($t237 < 0 || $t237 + 8 > $__astroCompiler_N) __oob($t237);
$t238 = $l0 + 12; $t239 = unpack('P', $__astroCompiler_M, $t237)[1]; if ($t238 < 0 || $t238 + 8 > $__astroCompiler_N) __oob($t238);
__st64($__astroCompiler_M, $t238, $t239);
$t240 = $l3 + 4; if ($t240 < 0 || $t240 + 8 > $__astroCompiler_N) __oob($t240);
$t241 = $l0 + 4; $t242 = unpack('P', $__astroCompiler_M, $t240)[1]; if ($t241 < 0 || $t241 + 8 > $__astroCompiler_N) __oob($t241);
__st64($__astroCompiler_M, $t241, $t242);
break 7;
} while (false);
C656::f656($l3, $l1, $l2);
do {
$t243 = $l3; if ($t243 < 0 || $t243 + 4 > $__astroCompiler_N) __oob($t243);
$l5 = unpack('V', $__astroCompiler_M, $t243)[1];
$t244 = ($l5 === 4294967294);
if ($t244) { break 1; }
$t245 = $l3 + 28; if ($t245 < 0 || $t245 + 4 > $__astroCompiler_N) __oob($t245);
$t246 = $l0 + 28; $t247 = unpack('V', $__astroCompiler_M, $t245)[1]; if ($t246 < 0 || $t246 + 4 > $__astroCompiler_N) __oob($t246);
$__astroCompiler_M[$t246] = chr($t247 & 255); $__astroCompiler_M[$t246 + 1] = chr(($t247 >> 8) & 255); $__astroCompiler_M[$t246 + 2] = chr(($t247 >> 16) & 255); $__astroCompiler_M[$t246 + 3] = chr(($t247 >> 24) & 255);
$t248 = $l3 + 20; if ($t248 < 0 || $t248 + 8 > $__astroCompiler_N) __oob($t248);
$t249 = $l0 + 20; $t250 = unpack('P', $__astroCompiler_M, $t248)[1]; if ($t249 < 0 || $t249 + 8 > $__astroCompiler_N) __oob($t249);
__st64($__astroCompiler_M, $t249, $t250);
$t251 = $l3 + 12; if ($t251 < 0 || $t251 + 8 > $__astroCompiler_N) __oob($t251);
$t252 = $l0 + 12; $t253 = unpack('P', $__astroCompiler_M, $t251)[1]; if ($t252 < 0 || $t252 + 8 > $__astroCompiler_N) __oob($t252);
__st64($__astroCompiler_M, $t252, $t253);
$t254 = $l3 + 4; if ($t254 < 0 || $t254 + 8 > $__astroCompiler_N) __oob($t254);
$t255 = $l0 + 4; $t256 = unpack('P', $__astroCompiler_M, $t254)[1]; if ($t255 < 0 || $t255 + 8 > $__astroCompiler_N) __oob($t255);
__st64($__astroCompiler_M, $t255, $t256);
break 7;
} while (false);
C7427::f7427($l3, $l2);
do {
$t257 = $l3; if ($t257 < 0 || $t257 + 4 > $__astroCompiler_N) __oob($t257);
$l5 = unpack('V', $__astroCompiler_M, $t257)[1];
$t258 = ($l5 === 4294967294);
if ($t258) { break 1; }
$t259 = $l3 + 28; if ($t259 < 0 || $t259 + 4 > $__astroCompiler_N) __oob($t259);
$t260 = $l0 + 28; $t261 = unpack('V', $__astroCompiler_M, $t259)[1]; if ($t260 < 0 || $t260 + 4 > $__astroCompiler_N) __oob($t260);
$__astroCompiler_M[$t260] = chr($t261 & 255); $__astroCompiler_M[$t260 + 1] = chr(($t261 >> 8) & 255); $__astroCompiler_M[$t260 + 2] = chr(($t261 >> 16) & 255); $__astroCompiler_M[$t260 + 3] = chr(($t261 >> 24) & 255);
$t262 = $l3 + 20; if ($t262 < 0 || $t262 + 8 > $__astroCompiler_N) __oob($t262);
$t263 = $l0 + 20; $t264 = unpack('P', $__astroCompiler_M, $t262)[1]; if ($t263 < 0 || $t263 + 8 > $__astroCompiler_N) __oob($t263);
__st64($__astroCompiler_M, $t263, $t264);
$t265 = $l3 + 12; if ($t265 < 0 || $t265 + 8 > $__astroCompiler_N) __oob($t265);
$t266 = $l0 + 12; $t267 = unpack('P', $__astroCompiler_M, $t265)[1]; if ($t266 < 0 || $t266 + 8 > $__astroCompiler_N) __oob($t266);
__st64($__astroCompiler_M, $t266, $t267);
$t268 = $l3 + 4; if ($t268 < 0 || $t268 + 8 > $__astroCompiler_N) __oob($t268);
$t269 = $l0 + 4; $t270 = unpack('P', $__astroCompiler_M, $t268)[1]; if ($t269 < 0 || $t269 + 8 > $__astroCompiler_N) __oob($t269);
__st64($__astroCompiler_M, $t269, $t270);
break 7;
} while (false);
C7486::f7486($l3, $l2, 123);
do {
$t271 = $l3; if ($t271 < 0 || $t271 + 4 > $__astroCompiler_N) __oob($t271);
$l5 = unpack('V', $__astroCompiler_M, $t271)[1];
$t272 = ($l5 === 4294967294);
if ($t272) { break 1; }
$t273 = $l3 + 28; if ($t273 < 0 || $t273 + 4 > $__astroCompiler_N) __oob($t273);
$t274 = $l0 + 28; $t275 = unpack('V', $__astroCompiler_M, $t273)[1]; if ($t274 < 0 || $t274 + 4 > $__astroCompiler_N) __oob($t274);
$__astroCompiler_M[$t274] = chr($t275 & 255); $__astroCompiler_M[$t274 + 1] = chr(($t275 >> 8) & 255); $__astroCompiler_M[$t274 + 2] = chr(($t275 >> 16) & 255); $__astroCompiler_M[$t274 + 3] = chr(($t275 >> 24) & 255);
$t276 = $l3 + 20; if ($t276 < 0 || $t276 + 8 > $__astroCompiler_N) __oob($t276);
$t277 = $l0 + 20; $t278 = unpack('P', $__astroCompiler_M, $t276)[1]; if ($t277 < 0 || $t277 + 8 > $__astroCompiler_N) __oob($t277);
__st64($__astroCompiler_M, $t277, $t278);
$t279 = $l3 + 12; if ($t279 < 0 || $t279 + 8 > $__astroCompiler_N) __oob($t279);
$t280 = $l0 + 12; $t281 = unpack('P', $__astroCompiler_M, $t279)[1]; if ($t280 < 0 || $t280 + 8 > $__astroCompiler_N) __oob($t280);
__st64($__astroCompiler_M, $t280, $t281);
$t282 = $l3 + 4; if ($t282 < 0 || $t282 + 8 > $__astroCompiler_N) __oob($t282);
$t283 = $l0 + 4; $t284 = unpack('P', $__astroCompiler_M, $t282)[1]; if ($t283 < 0 || $t283 + 8 > $__astroCompiler_N) __oob($t283);
__st64($__astroCompiler_M, $t283, $t284);
break 7;
} while (false);
$t285 = $l2 + 231; if ($t285 < 0 || $t285 + 1 > $__astroCompiler_N) __oob($t285);
$t286 = $l2 + 231; $t287 = ((ord($__astroCompiler_M[$t285])) + 2) & 0xFFFFFFFF; if ($t286 < 0 || $t286 + 1 > $__astroCompiler_N) __oob($t286);
$__astroCompiler_M[$t286] = chr($t287 & 255);
$t288 = $l1 + 20; if ($t288 < 0 || $t288 + 4 > $__astroCompiler_N) __oob($t288);
$l6 = __mul32((unpack('V', $__astroCompiler_M, $t288)[1]), 36);
$t289 = $l1 + 16; if ($t289 < 0 || $t289 + 4 > $__astroCompiler_N) __oob($t289);
$l7 = unpack('V', $__astroCompiler_M, $t289)[1];
$l5 = 1;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t290 = ($l6 === 0);
if ($t290) { break 1; }
$t291 = $l2 + 228; if ($t291 < 0 || $t291 + 1 > $__astroCompiler_N) __oob($t291);
$t292 = ($l5 | (ord($__astroCompiler_M[$t291]))) & 1;
if ($t292) { break 2; }
C7486::f7486($l3, $l2, 10);
$t293 = $l3; if ($t293 < 0 || $t293 + 4 > $__astroCompiler_N) __oob($t293);
$l5 = unpack('V', $__astroCompiler_M, $t293)[1];
$t294 = ($l5 === 4294967294);
if ($t294) { break 2; }
$t295 = $l3 + 28; if ($t295 < 0 || $t295 + 4 > $__astroCompiler_N) __oob($t295);
$t296 = $l0 + 28; $t297 = unpack('V', $__astroCompiler_M, $t295)[1]; if ($t296 < 0 || $t296 + 4 > $__astroCompiler_N) __oob($t296);
$__astroCompiler_M[$t296] = chr($t297 & 255); $__astroCompiler_M[$t296 + 1] = chr(($t297 >> 8) & 255); $__astroCompiler_M[$t296 + 2] = chr(($t297 >> 16) & 255); $__astroCompiler_M[$t296 + 3] = chr(($t297 >> 24) & 255);
$t298 = $l3 + 20; if ($t298 < 0 || $t298 + 8 > $__astroCompiler_N) __oob($t298);
$t299 = $l0 + 20; $t300 = unpack('P', $__astroCompiler_M, $t298)[1]; if ($t299 < 0 || $t299 + 8 > $__astroCompiler_N) __oob($t299);
__st64($__astroCompiler_M, $t299, $t300);
$t301 = $l3 + 12; if ($t301 < 0 || $t301 + 8 > $__astroCompiler_N) __oob($t301);
$t302 = $l0 + 12; $t303 = unpack('P', $__astroCompiler_M, $t301)[1]; if ($t302 < 0 || $t302 + 8 > $__astroCompiler_N) __oob($t302);
__st64($__astroCompiler_M, $t302, $t303);
$t304 = $l3 + 4; if ($t304 < 0 || $t304 + 8 > $__astroCompiler_N) __oob($t304);
$t305 = $l0 + 4; $t306 = unpack('P', $__astroCompiler_M, $t304)[1]; if ($t305 < 0 || $t305 + 8 > $__astroCompiler_N) __oob($t305);
__st64($__astroCompiler_M, $t305, $t306);
break 9;
} while (false);
$t307 = $l2 + 231; if ($t307 < 0 || $t307 + 1 > $__astroCompiler_N) __oob($t307);
$t308 = $l2 + 231; $t309 = ((ord($__astroCompiler_M[$t307])) + 4294967294) & 0xFFFFFFFF; if ($t308 < 0 || $t308 + 1 > $__astroCompiler_N) __oob($t308);
$__astroCompiler_M[$t308] = chr($t309 & 255);
C8876::f8876($l3, $l2);
do {
$t310 = $l3; if ($t310 < 0 || $t310 + 4 > $__astroCompiler_N) __oob($t310);
$l5 = unpack('V', $__astroCompiler_M, $t310)[1];
$t311 = ($l5 === 4294967294);
if ($t311) { break 1; }
$t312 = $l3 + 28; if ($t312 < 0 || $t312 + 4 > $__astroCompiler_N) __oob($t312);
$t313 = $l0 + 28; $t314 = unpack('V', $__astroCompiler_M, $t312)[1]; if ($t313 < 0 || $t313 + 4 > $__astroCompiler_N) __oob($t313);
$__astroCompiler_M[$t313] = chr($t314 & 255); $__astroCompiler_M[$t313 + 1] = chr(($t314 >> 8) & 255); $__astroCompiler_M[$t313 + 2] = chr(($t314 >> 16) & 255); $__astroCompiler_M[$t313 + 3] = chr(($t314 >> 24) & 255);
$t315 = $l3 + 20; if ($t315 < 0 || $t315 + 8 > $__astroCompiler_N) __oob($t315);
$t316 = $l0 + 20; $t317 = unpack('P', $__astroCompiler_M, $t315)[1]; if ($t316 < 0 || $t316 + 8 > $__astroCompiler_N) __oob($t316);
__st64($__astroCompiler_M, $t316, $t317);
$t318 = $l3 + 12; if ($t318 < 0 || $t318 + 8 > $__astroCompiler_N) __oob($t318);
$t319 = $l0 + 12; $t320 = unpack('P', $__astroCompiler_M, $t318)[1]; if ($t319 < 0 || $t319 + 8 > $__astroCompiler_N) __oob($t319);
__st64($__astroCompiler_M, $t319, $t320);
$t321 = $l3 + 4; if ($t321 < 0 || $t321 + 8 > $__astroCompiler_N) __oob($t321);
$t322 = $l0 + 4; $t323 = unpack('P', $__astroCompiler_M, $t321)[1]; if ($t322 < 0 || $t322 + 8 > $__astroCompiler_N) __oob($t322);
__st64($__astroCompiler_M, $t322, $t323);
break 9;
} while (false);
C7486::f7486($l3, $l2, 125);
$t324 = $l3; if ($t324 < 0 || $t324 + 4 > $__astroCompiler_N) __oob($t324);
$l5 = unpack('V', $__astroCompiler_M, $t324)[1];
$t325 = ($l5 === 4294967294);
if ($t325) { break 3; }
$t326 = $l3 + 28; if ($t326 < 0 || $t326 + 4 > $__astroCompiler_N) __oob($t326);
$t327 = $l0 + 28; $t328 = unpack('V', $__astroCompiler_M, $t326)[1]; if ($t327 < 0 || $t327 + 4 > $__astroCompiler_N) __oob($t327);
$__astroCompiler_M[$t327] = chr($t328 & 255); $__astroCompiler_M[$t327 + 1] = chr(($t328 >> 8) & 255); $__astroCompiler_M[$t327 + 2] = chr(($t328 >> 16) & 255); $__astroCompiler_M[$t327 + 3] = chr(($t328 >> 24) & 255);
$t329 = $l3 + 20; if ($t329 < 0 || $t329 + 8 > $__astroCompiler_N) __oob($t329);
$t330 = $l0 + 20; $t331 = unpack('P', $__astroCompiler_M, $t329)[1]; if ($t330 < 0 || $t330 + 8 > $__astroCompiler_N) __oob($t330);
__st64($__astroCompiler_M, $t330, $t331);
$t332 = $l3 + 12; if ($t332 < 0 || $t332 + 8 > $__astroCompiler_N) __oob($t332);
$t333 = $l0 + 12; $t334 = unpack('P', $__astroCompiler_M, $t332)[1]; if ($t333 < 0 || $t333 + 8 > $__astroCompiler_N) __oob($t333);
__st64($__astroCompiler_M, $t333, $t334);
$t335 = $l3 + 4; if ($t335 < 0 || $t335 + 8 > $__astroCompiler_N) __oob($t335);
$t336 = $l0 + 4; $t337 = unpack('P', $__astroCompiler_M, $t335)[1]; if ($t336 < 0 || $t336 + 8 > $__astroCompiler_N) __oob($t336);
__st64($__astroCompiler_M, $t336, $t337);
break 8;
} while (false);
C8876::f8876($l3, $l2);
do {
$t338 = $l3; if ($t338 < 0 || $t338 + 4 > $__astroCompiler_N) __oob($t338);
$l5 = unpack('V', $__astroCompiler_M, $t338)[1];
$t339 = ($l5 === 4294967294);
if ($t339) { break 1; }
$t340 = $l3 + 28; if ($t340 < 0 || $t340 + 4 > $__astroCompiler_N) __oob($t340);
$t341 = $l0 + 28; $t342 = unpack('V', $__astroCompiler_M, $t340)[1]; if ($t341 < 0 || $t341 + 4 > $__astroCompiler_N) __oob($t341);
$__astroCompiler_M[$t341] = chr($t342 & 255); $__astroCompiler_M[$t341 + 1] = chr(($t342 >> 8) & 255); $__astroCompiler_M[$t341 + 2] = chr(($t342 >> 16) & 255); $__astroCompiler_M[$t341 + 3] = chr(($t342 >> 24) & 255);
$t343 = $l3 + 20; if ($t343 < 0 || $t343 + 8 > $__astroCompiler_N) __oob($t343);
$t344 = $l0 + 20; $t345 = unpack('P', $__astroCompiler_M, $t343)[1]; if ($t344 < 0 || $t344 + 8 > $__astroCompiler_N) __oob($t344);
__st64($__astroCompiler_M, $t344, $t345);
$t346 = $l3 + 12; if ($t346 < 0 || $t346 + 8 > $__astroCompiler_N) __oob($t346);
$t347 = $l0 + 12; $t348 = unpack('P', $__astroCompiler_M, $t346)[1]; if ($t347 < 0 || $t347 + 8 > $__astroCompiler_N) __oob($t347);
__st64($__astroCompiler_M, $t347, $t348);
$t349 = $l3 + 4; if ($t349 < 0 || $t349 + 8 > $__astroCompiler_N) __oob($t349);
$t350 = $l0 + 4; $t351 = unpack('P', $__astroCompiler_M, $t349)[1]; if ($t350 < 0 || $t350 + 8 > $__astroCompiler_N) __oob($t350);
__st64($__astroCompiler_M, $t350, $t351);
break 8;
} while (false);
C657::f657($l3, $l7, $l2);
do {
$t352 = $l3; if ($t352 < 0 || $t352 + 4 > $__astroCompiler_N) __oob($t352);
$l5 = unpack('V', $__astroCompiler_M, $t352)[1];
$t353 = ($l5 === 4294967294);
if ($t353) { break 1; }
$t354 = $l3 + 28; if ($t354 < 0 || $t354 + 4 > $__astroCompiler_N) __oob($t354);
$t355 = $l0 + 28; $t356 = unpack('V', $__astroCompiler_M, $t354)[1]; if ($t355 < 0 || $t355 + 4 > $__astroCompiler_N) __oob($t355);
$__astroCompiler_M[$t355] = chr($t356 & 255); $__astroCompiler_M[$t355 + 1] = chr(($t356 >> 8) & 255); $__astroCompiler_M[$t355 + 2] = chr(($t356 >> 16) & 255); $__astroCompiler_M[$t355 + 3] = chr(($t356 >> 24) & 255);
$t357 = $l3 + 20; if ($t357 < 0 || $t357 + 8 > $__astroCompiler_N) __oob($t357);
$t358 = $l0 + 20; $t359 = unpack('P', $__astroCompiler_M, $t357)[1]; if ($t358 < 0 || $t358 + 8 > $__astroCompiler_N) __oob($t358);
__st64($__astroCompiler_M, $t358, $t359);
$t360 = $l3 + 12; if ($t360 < 0 || $t360 + 8 > $__astroCompiler_N) __oob($t360);
$t361 = $l0 + 12; $t362 = unpack('P', $__astroCompiler_M, $t360)[1]; if ($t361 < 0 || $t361 + 8 > $__astroCompiler_N) __oob($t361);
__st64($__astroCompiler_M, $t361, $t362);
$t363 = $l3 + 4; if ($t363 < 0 || $t363 + 8 > $__astroCompiler_N) __oob($t363);
$t364 = $l0 + 4; $t365 = unpack('P', $__astroCompiler_M, $t363)[1]; if ($t364 < 0 || $t364 + 8 > $__astroCompiler_N) __oob($t364);
__st64($__astroCompiler_M, $t364, $t365);
break 8;
} while (false);
$l7 = ($l7 + 36) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967260) & 0xFFFFFFFF;
$l5 = 0;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t366 = (($l4 & 16) === 0);
if ($t366) { break 2; }
do {
$t367 = $l2 + 228; if ($t367 < 0 || $t367 + 1 > $__astroCompiler_N) __oob($t367);
$t368 = ord($__astroCompiler_M[$t367]);
if ($t368) { break 1; }
C7486::f7486($l3, $l2, 10);
$t369 = $l3; if ($t369 < 0 || $t369 + 4 > $__astroCompiler_N) __oob($t369);
$l5 = unpack('V', $__astroCompiler_M, $t369)[1];
$t370 = ($l5 === 4294967294);
if ($t370) { break 1; }
$t371 = $l3 + 28; if ($t371 < 0 || $t371 + 4 > $__astroCompiler_N) __oob($t371);
$t372 = $l0 + 28; $t373 = unpack('V', $__astroCompiler_M, $t371)[1]; if ($t372 < 0 || $t372 + 4 > $__astroCompiler_N) __oob($t372);
$__astroCompiler_M[$t372] = chr($t373 & 255); $__astroCompiler_M[$t372 + 1] = chr(($t373 >> 8) & 255); $__astroCompiler_M[$t372 + 2] = chr(($t373 >> 16) & 255); $__astroCompiler_M[$t372 + 3] = chr(($t373 >> 24) & 255);
$t374 = $l3 + 20; if ($t374 < 0 || $t374 + 8 > $__astroCompiler_N) __oob($t374);
$t375 = $l0 + 20; $t376 = unpack('P', $__astroCompiler_M, $t374)[1]; if ($t375 < 0 || $t375 + 8 > $__astroCompiler_N) __oob($t375);
__st64($__astroCompiler_M, $t375, $t376);
$t377 = $l3 + 12; if ($t377 < 0 || $t377 + 8 > $__astroCompiler_N) __oob($t377);
$t378 = $l0 + 12; $t379 = unpack('P', $__astroCompiler_M, $t377)[1]; if ($t378 < 0 || $t378 + 8 > $__astroCompiler_N) __oob($t378);
__st64($__astroCompiler_M, $t378, $t379);
$t380 = $l3 + 4; if ($t380 < 0 || $t380 + 8 > $__astroCompiler_N) __oob($t380);
$t381 = $l0 + 4; $t382 = unpack('P', $__astroCompiler_M, $t380)[1]; if ($t381 < 0 || $t381 + 8 > $__astroCompiler_N) __oob($t381);
__st64($__astroCompiler_M, $t381, $t382);
break 6;
} while (false);
C8876::f8876($l3, $l2);
$t383 = $l3; if ($t383 < 0 || $t383 + 4 > $__astroCompiler_N) __oob($t383);
$l5 = unpack('V', $__astroCompiler_M, $t383)[1];
$t384 = ($l5 === 4294967294);
if ($t384) { break 1; }
$t385 = $l3 + 28; if ($t385 < 0 || $t385 + 4 > $__astroCompiler_N) __oob($t385);
$t386 = $l0 + 28; $t387 = unpack('V', $__astroCompiler_M, $t385)[1]; if ($t386 < 0 || $t386 + 4 > $__astroCompiler_N) __oob($t386);
$__astroCompiler_M[$t386] = chr($t387 & 255); $__astroCompiler_M[$t386 + 1] = chr(($t387 >> 8) & 255); $__astroCompiler_M[$t386 + 2] = chr(($t387 >> 16) & 255); $__astroCompiler_M[$t386 + 3] = chr(($t387 >> 24) & 255);
$t388 = $l3 + 20; if ($t388 < 0 || $t388 + 8 > $__astroCompiler_N) __oob($t388);
$t389 = $l0 + 20; $t390 = unpack('P', $__astroCompiler_M, $t388)[1]; if ($t389 < 0 || $t389 + 8 > $__astroCompiler_N) __oob($t389);
__st64($__astroCompiler_M, $t389, $t390);
$t391 = $l3 + 12; if ($t391 < 0 || $t391 + 8 > $__astroCompiler_N) __oob($t391);
$t392 = $l0 + 12; $t393 = unpack('P', $__astroCompiler_M, $t391)[1]; if ($t392 < 0 || $t392 + 8 > $__astroCompiler_N) __oob($t392);
__st64($__astroCompiler_M, $t392, $t393);
$t394 = $l3 + 4; if ($t394 < 0 || $t394 + 8 > $__astroCompiler_N) __oob($t394);
$t395 = $l0 + 4; $t396 = unpack('P', $__astroCompiler_M, $t394)[1]; if ($t395 < 0 || $t395 + 8 > $__astroCompiler_N) __oob($t395);
__st64($__astroCompiler_M, $t395, $t396);
break 5;
} while (false);
C7486::f7486($l3, $l2, 64);
do {
$t397 = $l3; if ($t397 < 0 || $t397 + 4 > $__astroCompiler_N) __oob($t397);
$l5 = unpack('V', $__astroCompiler_M, $t397)[1];
$t398 = ($l5 === 4294967294);
if ($t398) { break 1; }
$t399 = $l3 + 28; if ($t399 < 0 || $t399 + 4 > $__astroCompiler_N) __oob($t399);
$t400 = $l0 + 28; $t401 = unpack('V', $__astroCompiler_M, $t399)[1]; if ($t400 < 0 || $t400 + 4 > $__astroCompiler_N) __oob($t400);
$__astroCompiler_M[$t400] = chr($t401 & 255); $__astroCompiler_M[$t400 + 1] = chr(($t401 >> 8) & 255); $__astroCompiler_M[$t400 + 2] = chr(($t401 >> 16) & 255); $__astroCompiler_M[$t400 + 3] = chr(($t401 >> 24) & 255);
$t402 = $l3 + 20; if ($t402 < 0 || $t402 + 8 > $__astroCompiler_N) __oob($t402);
$t403 = $l0 + 20; $t404 = unpack('P', $__astroCompiler_M, $t402)[1]; if ($t403 < 0 || $t403 + 8 > $__astroCompiler_N) __oob($t403);
__st64($__astroCompiler_M, $t403, $t404);
$t405 = $l3 + 12; if ($t405 < 0 || $t405 + 8 > $__astroCompiler_N) __oob($t405);
$t406 = $l0 + 12; $t407 = unpack('P', $__astroCompiler_M, $t405)[1]; if ($t406 < 0 || $t406 + 8 > $__astroCompiler_N) __oob($t406);
__st64($__astroCompiler_M, $t406, $t407);
$t408 = $l3 + 4; if ($t408 < 0 || $t408 + 8 > $__astroCompiler_N) __oob($t408);
$t409 = $l0 + 4; $t410 = unpack('P', $__astroCompiler_M, $t408)[1]; if ($t409 < 0 || $t409 + 8 > $__astroCompiler_N) __oob($t409);
__st64($__astroCompiler_M, $t409, $t410);
break 5;
} while (false);
C10099::f10099($l3, 1081771, $l2);
do {
$t411 = $l3; if ($t411 < 0 || $t411 + 4 > $__astroCompiler_N) __oob($t411);
$l5 = unpack('V', $__astroCompiler_M, $t411)[1];
$t412 = ($l5 === 4294967294);
if ($t412) { break 1; }
$t413 = $l3 + 28; if ($t413 < 0 || $t413 + 4 > $__astroCompiler_N) __oob($t413);
$t414 = $l0 + 28; $t415 = unpack('V', $__astroCompiler_M, $t413)[1]; if ($t414 < 0 || $t414 + 4 > $__astroCompiler_N) __oob($t414);
$__astroCompiler_M[$t414] = chr($t415 & 255); $__astroCompiler_M[$t414 + 1] = chr(($t415 >> 8) & 255); $__astroCompiler_M[$t414 + 2] = chr(($t415 >> 16) & 255); $__astroCompiler_M[$t414 + 3] = chr(($t415 >> 24) & 255);
$t416 = $l3 + 20; if ($t416 < 0 || $t416 + 8 > $__astroCompiler_N) __oob($t416);
$t417 = $l0 + 20; $t418 = unpack('P', $__astroCompiler_M, $t416)[1]; if ($t417 < 0 || $t417 + 8 > $__astroCompiler_N) __oob($t417);
__st64($__astroCompiler_M, $t417, $t418);
$t419 = $l3 + 12; if ($t419 < 0 || $t419 + 8 > $__astroCompiler_N) __oob($t419);
$t420 = $l0 + 12; $t421 = unpack('P', $__astroCompiler_M, $t419)[1]; if ($t420 < 0 || $t420 + 8 > $__astroCompiler_N) __oob($t420);
__st64($__astroCompiler_M, $t420, $t421);
$t422 = $l3 + 4; if ($t422 < 0 || $t422 + 8 > $__astroCompiler_N) __oob($t422);
$t423 = $l0 + 4; $t424 = unpack('P', $__astroCompiler_M, $t422)[1]; if ($t423 < 0 || $t423 + 8 > $__astroCompiler_N) __oob($t423);
__st64($__astroCompiler_M, $t423, $t424);
break 5;
} while (false);
C8874::f8874($l3, $l2, 1081761, 10);
do {
$t425 = $l3; if ($t425 < 0 || $t425 + 4 > $__astroCompiler_N) __oob($t425);
$l5 = unpack('V', $__astroCompiler_M, $t425)[1];
$t426 = ($l5 === 4294967294);
if ($t426) { break 1; }
$t427 = $l3 + 28; if ($t427 < 0 || $t427 + 4 > $__astroCompiler_N) __oob($t427);
$t428 = $l0 + 28; $t429 = unpack('V', $__astroCompiler_M, $t427)[1]; if ($t428 < 0 || $t428 + 4 > $__astroCompiler_N) __oob($t428);
$__astroCompiler_M[$t428] = chr($t429 & 255); $__astroCompiler_M[$t428 + 1] = chr(($t429 >> 8) & 255); $__astroCompiler_M[$t428 + 2] = chr(($t429 >> 16) & 255); $__astroCompiler_M[$t428 + 3] = chr(($t429 >> 24) & 255);
$t430 = $l3 + 20; if ($t430 < 0 || $t430 + 8 > $__astroCompiler_N) __oob($t430);
$t431 = $l0 + 20; $t432 = unpack('P', $__astroCompiler_M, $t430)[1]; if ($t431 < 0 || $t431 + 8 > $__astroCompiler_N) __oob($t431);
__st64($__astroCompiler_M, $t431, $t432);
$t433 = $l3 + 12; if ($t433 < 0 || $t433 + 8 > $__astroCompiler_N) __oob($t433);
$t434 = $l0 + 12; $t435 = unpack('P', $__astroCompiler_M, $t433)[1]; if ($t434 < 0 || $t434 + 8 > $__astroCompiler_N) __oob($t434);
__st64($__astroCompiler_M, $t434, $t435);
$t436 = $l3 + 4; if ($t436 < 0 || $t436 + 8 > $__astroCompiler_N) __oob($t436);
$t437 = $l0 + 4; $t438 = unpack('P', $__astroCompiler_M, $t436)[1]; if ($t437 < 0 || $t437 + 8 > $__astroCompiler_N) __oob($t437);
__st64($__astroCompiler_M, $t437, $t438);
break 5;
} while (false);
C656::f656($l3, $l1, $l2);
do {
$t439 = $l3; if ($t439 < 0 || $t439 + 4 > $__astroCompiler_N) __oob($t439);
$l5 = unpack('V', $__astroCompiler_M, $t439)[1];
$t440 = ($l5 === 4294967294);
if ($t440) { break 1; }
$t441 = $l3 + 28; if ($t441 < 0 || $t441 + 4 > $__astroCompiler_N) __oob($t441);
$t442 = $l0 + 28; $t443 = unpack('V', $__astroCompiler_M, $t441)[1]; if ($t442 < 0 || $t442 + 4 > $__astroCompiler_N) __oob($t442);
$__astroCompiler_M[$t442] = chr($t443 & 255); $__astroCompiler_M[$t442 + 1] = chr(($t443 >> 8) & 255); $__astroCompiler_M[$t442 + 2] = chr(($t443 >> 16) & 255); $__astroCompiler_M[$t442 + 3] = chr(($t443 >> 24) & 255);
$t444 = $l3 + 20; if ($t444 < 0 || $t444 + 8 > $__astroCompiler_N) __oob($t444);
$t445 = $l0 + 20; $t446 = unpack('P', $__astroCompiler_M, $t444)[1]; if ($t445 < 0 || $t445 + 8 > $__astroCompiler_N) __oob($t445);
__st64($__astroCompiler_M, $t445, $t446);
$t447 = $l3 + 12; if ($t447 < 0 || $t447 + 8 > $__astroCompiler_N) __oob($t447);
$t448 = $l0 + 12; $t449 = unpack('P', $__astroCompiler_M, $t447)[1]; if ($t448 < 0 || $t448 + 8 > $__astroCompiler_N) __oob($t448);
__st64($__astroCompiler_M, $t448, $t449);
$t450 = $l3 + 4; if ($t450 < 0 || $t450 + 8 > $__astroCompiler_N) __oob($t450);
$t451 = $l0 + 4; $t452 = unpack('P', $__astroCompiler_M, $t450)[1]; if ($t451 < 0 || $t451 + 8 > $__astroCompiler_N) __oob($t451);
__st64($__astroCompiler_M, $t451, $t452);
break 5;
} while (false);
C7427::f7427($l3, $l2);
do {
$t453 = $l3; if ($t453 < 0 || $t453 + 4 > $__astroCompiler_N) __oob($t453);
$l5 = unpack('V', $__astroCompiler_M, $t453)[1];
$t454 = ($l5 === 4294967294);
if ($t454) { break 1; }
$t455 = $l3 + 28; if ($t455 < 0 || $t455 + 4 > $__astroCompiler_N) __oob($t455);
$t456 = $l0 + 28; $t457 = unpack('V', $__astroCompiler_M, $t455)[1]; if ($t456 < 0 || $t456 + 4 > $__astroCompiler_N) __oob($t456);
$__astroCompiler_M[$t456] = chr($t457 & 255); $__astroCompiler_M[$t456 + 1] = chr(($t457 >> 8) & 255); $__astroCompiler_M[$t456 + 2] = chr(($t457 >> 16) & 255); $__astroCompiler_M[$t456 + 3] = chr(($t457 >> 24) & 255);
$t458 = $l3 + 20; if ($t458 < 0 || $t458 + 8 > $__astroCompiler_N) __oob($t458);
$t459 = $l0 + 20; $t460 = unpack('P', $__astroCompiler_M, $t458)[1]; if ($t459 < 0 || $t459 + 8 > $__astroCompiler_N) __oob($t459);
__st64($__astroCompiler_M, $t459, $t460);
$t461 = $l3 + 12; if ($t461 < 0 || $t461 + 8 > $__astroCompiler_N) __oob($t461);
$t462 = $l0 + 12; $t463 = unpack('P', $__astroCompiler_M, $t461)[1]; if ($t462 < 0 || $t462 + 8 > $__astroCompiler_N) __oob($t462);
__st64($__astroCompiler_M, $t462, $t463);
$t464 = $l3 + 4; if ($t464 < 0 || $t464 + 8 > $__astroCompiler_N) __oob($t464);
$t465 = $l0 + 4; $t466 = unpack('P', $__astroCompiler_M, $t464)[1]; if ($t465 < 0 || $t465 + 8 > $__astroCompiler_N) __oob($t465);
__st64($__astroCompiler_M, $t465, $t466);
break 5;
} while (false);
C7486::f7486($l3, $l2, 123);
do {
$t467 = $l3; if ($t467 < 0 || $t467 + 4 > $__astroCompiler_N) __oob($t467);
$l5 = unpack('V', $__astroCompiler_M, $t467)[1];
$t468 = ($l5 === 4294967294);
if ($t468) { break 1; }
$t469 = $l3 + 28; if ($t469 < 0 || $t469 + 4 > $__astroCompiler_N) __oob($t469);
$t470 = $l0 + 28; $t471 = unpack('V', $__astroCompiler_M, $t469)[1]; if ($t470 < 0 || $t470 + 4 > $__astroCompiler_N) __oob($t470);
$__astroCompiler_M[$t470] = chr($t471 & 255); $__astroCompiler_M[$t470 + 1] = chr(($t471 >> 8) & 255); $__astroCompiler_M[$t470 + 2] = chr(($t471 >> 16) & 255); $__astroCompiler_M[$t470 + 3] = chr(($t471 >> 24) & 255);
$t472 = $l3 + 20; if ($t472 < 0 || $t472 + 8 > $__astroCompiler_N) __oob($t472);
$t473 = $l0 + 20; $t474 = unpack('P', $__astroCompiler_M, $t472)[1]; if ($t473 < 0 || $t473 + 8 > $__astroCompiler_N) __oob($t473);
__st64($__astroCompiler_M, $t473, $t474);
$t475 = $l3 + 12; if ($t475 < 0 || $t475 + 8 > $__astroCompiler_N) __oob($t475);
$t476 = $l0 + 12; $t477 = unpack('P', $__astroCompiler_M, $t475)[1]; if ($t476 < 0 || $t476 + 8 > $__astroCompiler_N) __oob($t476);
__st64($__astroCompiler_M, $t476, $t477);
$t478 = $l3 + 4; if ($t478 < 0 || $t478 + 8 > $__astroCompiler_N) __oob($t478);
$t479 = $l0 + 4; $t480 = unpack('P', $__astroCompiler_M, $t478)[1]; if ($t479 < 0 || $t479 + 8 > $__astroCompiler_N) __oob($t479);
__st64($__astroCompiler_M, $t479, $t480);
break 5;
} while (false);
$t481 = $l2 + 231; if ($t481 < 0 || $t481 + 1 > $__astroCompiler_N) __oob($t481);
$t482 = $l2 + 231; $t483 = ((ord($__astroCompiler_M[$t481])) + 2) & 0xFFFFFFFF; if ($t482 < 0 || $t482 + 1 > $__astroCompiler_N) __oob($t482);
$__astroCompiler_M[$t482] = chr($t483 & 255);
$t484 = $l1 + 20; if ($t484 < 0 || $t484 + 4 > $__astroCompiler_N) __oob($t484);
$l6 = __mul32((unpack('V', $__astroCompiler_M, $t484)[1]), 36);
$t485 = $l1 + 16; if ($t485 < 0 || $t485 + 4 > $__astroCompiler_N) __oob($t485);
$l7 = unpack('V', $__astroCompiler_M, $t485)[1];
$l5 = 1;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t486 = ($l6 === 0);
if ($t486) { break 1; }
$t487 = $l2 + 228; if ($t487 < 0 || $t487 + 1 > $__astroCompiler_N) __oob($t487);
$t488 = ($l5 | (ord($__astroCompiler_M[$t487]))) & 1;
if ($t488) { break 2; }
C7486::f7486($l3, $l2, 10);
$t489 = $l3; if ($t489 < 0 || $t489 + 4 > $__astroCompiler_N) __oob($t489);
$l5 = unpack('V', $__astroCompiler_M, $t489)[1];
$t490 = ($l5 === 4294967294);
if ($t490) { break 2; }
$t491 = $l3 + 28; if ($t491 < 0 || $t491 + 4 > $__astroCompiler_N) __oob($t491);
$t492 = $l0 + 28; $t493 = unpack('V', $__astroCompiler_M, $t491)[1]; if ($t492 < 0 || $t492 + 4 > $__astroCompiler_N) __oob($t492);
$__astroCompiler_M[$t492] = chr($t493 & 255); $__astroCompiler_M[$t492 + 1] = chr(($t493 >> 8) & 255); $__astroCompiler_M[$t492 + 2] = chr(($t493 >> 16) & 255); $__astroCompiler_M[$t492 + 3] = chr(($t493 >> 24) & 255);
$t494 = $l3 + 20; if ($t494 < 0 || $t494 + 8 > $__astroCompiler_N) __oob($t494);
$t495 = $l0 + 20; $t496 = unpack('P', $__astroCompiler_M, $t494)[1]; if ($t495 < 0 || $t495 + 8 > $__astroCompiler_N) __oob($t495);
__st64($__astroCompiler_M, $t495, $t496);
$t497 = $l3 + 12; if ($t497 < 0 || $t497 + 8 > $__astroCompiler_N) __oob($t497);
$t498 = $l0 + 12; $t499 = unpack('P', $__astroCompiler_M, $t497)[1]; if ($t498 < 0 || $t498 + 8 > $__astroCompiler_N) __oob($t498);
__st64($__astroCompiler_M, $t498, $t499);
$t500 = $l3 + 4; if ($t500 < 0 || $t500 + 8 > $__astroCompiler_N) __oob($t500);
$t501 = $l0 + 4; $t502 = unpack('P', $__astroCompiler_M, $t500)[1]; if ($t501 < 0 || $t501 + 8 > $__astroCompiler_N) __oob($t501);
__st64($__astroCompiler_M, $t501, $t502);
break 7;
} while (false);
$t503 = $l2 + 231; if ($t503 < 0 || $t503 + 1 > $__astroCompiler_N) __oob($t503);
$t504 = $l2 + 231; $t505 = ((ord($__astroCompiler_M[$t503])) + 4294967294) & 0xFFFFFFFF; if ($t504 < 0 || $t504 + 1 > $__astroCompiler_N) __oob($t504);
$__astroCompiler_M[$t504] = chr($t505 & 255);
C8876::f8876($l3, $l2);
do {
$t506 = $l3; if ($t506 < 0 || $t506 + 4 > $__astroCompiler_N) __oob($t506);
$l5 = unpack('V', $__astroCompiler_M, $t506)[1];
$t507 = ($l5 === 4294967294);
if ($t507) { break 1; }
$t508 = $l3 + 28; if ($t508 < 0 || $t508 + 4 > $__astroCompiler_N) __oob($t508);
$t509 = $l0 + 28; $t510 = unpack('V', $__astroCompiler_M, $t508)[1]; if ($t509 < 0 || $t509 + 4 > $__astroCompiler_N) __oob($t509);
$__astroCompiler_M[$t509] = chr($t510 & 255); $__astroCompiler_M[$t509 + 1] = chr(($t510 >> 8) & 255); $__astroCompiler_M[$t509 + 2] = chr(($t510 >> 16) & 255); $__astroCompiler_M[$t509 + 3] = chr(($t510 >> 24) & 255);
$t511 = $l3 + 20; if ($t511 < 0 || $t511 + 8 > $__astroCompiler_N) __oob($t511);
$t512 = $l0 + 20; $t513 = unpack('P', $__astroCompiler_M, $t511)[1]; if ($t512 < 0 || $t512 + 8 > $__astroCompiler_N) __oob($t512);
__st64($__astroCompiler_M, $t512, $t513);
$t514 = $l3 + 12; if ($t514 < 0 || $t514 + 8 > $__astroCompiler_N) __oob($t514);
$t515 = $l0 + 12; $t516 = unpack('P', $__astroCompiler_M, $t514)[1]; if ($t515 < 0 || $t515 + 8 > $__astroCompiler_N) __oob($t515);
__st64($__astroCompiler_M, $t515, $t516);
$t517 = $l3 + 4; if ($t517 < 0 || $t517 + 8 > $__astroCompiler_N) __oob($t517);
$t518 = $l0 + 4; $t519 = unpack('P', $__astroCompiler_M, $t517)[1]; if ($t518 < 0 || $t518 + 8 > $__astroCompiler_N) __oob($t518);
__st64($__astroCompiler_M, $t518, $t519);
break 7;
} while (false);
C7486::f7486($l3, $l2, 125);
$t520 = $l3; if ($t520 < 0 || $t520 + 4 > $__astroCompiler_N) __oob($t520);
$l5 = unpack('V', $__astroCompiler_M, $t520)[1];
$t521 = ($l5 === 4294967294);
if ($t521) { break 3; }
$t522 = $l3 + 28; if ($t522 < 0 || $t522 + 4 > $__astroCompiler_N) __oob($t522);
$t523 = $l0 + 28; $t524 = unpack('V', $__astroCompiler_M, $t522)[1]; if ($t523 < 0 || $t523 + 4 > $__astroCompiler_N) __oob($t523);
$__astroCompiler_M[$t523] = chr($t524 & 255); $__astroCompiler_M[$t523 + 1] = chr(($t524 >> 8) & 255); $__astroCompiler_M[$t523 + 2] = chr(($t524 >> 16) & 255); $__astroCompiler_M[$t523 + 3] = chr(($t524 >> 24) & 255);
$t525 = $l3 + 20; if ($t525 < 0 || $t525 + 8 > $__astroCompiler_N) __oob($t525);
$t526 = $l0 + 20; $t527 = unpack('P', $__astroCompiler_M, $t525)[1]; if ($t526 < 0 || $t526 + 8 > $__astroCompiler_N) __oob($t526);
__st64($__astroCompiler_M, $t526, $t527);
$t528 = $l3 + 12; if ($t528 < 0 || $t528 + 8 > $__astroCompiler_N) __oob($t528);
$t529 = $l0 + 12; $t530 = unpack('P', $__astroCompiler_M, $t528)[1]; if ($t529 < 0 || $t529 + 8 > $__astroCompiler_N) __oob($t529);
__st64($__astroCompiler_M, $t529, $t530);
$t531 = $l3 + 4; if ($t531 < 0 || $t531 + 8 > $__astroCompiler_N) __oob($t531);
$t532 = $l0 + 4; $t533 = unpack('P', $__astroCompiler_M, $t531)[1]; if ($t532 < 0 || $t532 + 8 > $__astroCompiler_N) __oob($t532);
__st64($__astroCompiler_M, $t532, $t533);
break 6;
} while (false);
C8876::f8876($l3, $l2);
do {
$t534 = $l3; if ($t534 < 0 || $t534 + 4 > $__astroCompiler_N) __oob($t534);
$l5 = unpack('V', $__astroCompiler_M, $t534)[1];
$t535 = ($l5 === 4294967294);
if ($t535) { break 1; }
$t536 = $l3 + 28; if ($t536 < 0 || $t536 + 4 > $__astroCompiler_N) __oob($t536);
$t537 = $l0 + 28; $t538 = unpack('V', $__astroCompiler_M, $t536)[1]; if ($t537 < 0 || $t537 + 4 > $__astroCompiler_N) __oob($t537);
$__astroCompiler_M[$t537] = chr($t538 & 255); $__astroCompiler_M[$t537 + 1] = chr(($t538 >> 8) & 255); $__astroCompiler_M[$t537 + 2] = chr(($t538 >> 16) & 255); $__astroCompiler_M[$t537 + 3] = chr(($t538 >> 24) & 255);
$t539 = $l3 + 20; if ($t539 < 0 || $t539 + 8 > $__astroCompiler_N) __oob($t539);
$t540 = $l0 + 20; $t541 = unpack('P', $__astroCompiler_M, $t539)[1]; if ($t540 < 0 || $t540 + 8 > $__astroCompiler_N) __oob($t540);
__st64($__astroCompiler_M, $t540, $t541);
$t542 = $l3 + 12; if ($t542 < 0 || $t542 + 8 > $__astroCompiler_N) __oob($t542);
$t543 = $l0 + 12; $t544 = unpack('P', $__astroCompiler_M, $t542)[1]; if ($t543 < 0 || $t543 + 8 > $__astroCompiler_N) __oob($t543);
__st64($__astroCompiler_M, $t543, $t544);
$t545 = $l3 + 4; if ($t545 < 0 || $t545 + 8 > $__astroCompiler_N) __oob($t545);
$t546 = $l0 + 4; $t547 = unpack('P', $__astroCompiler_M, $t545)[1]; if ($t546 < 0 || $t546 + 8 > $__astroCompiler_N) __oob($t546);
__st64($__astroCompiler_M, $t546, $t547);
break 6;
} while (false);
C657::f657($l3, $l7, $l2);
do {
$t548 = $l3; if ($t548 < 0 || $t548 + 4 > $__astroCompiler_N) __oob($t548);
$l5 = unpack('V', $__astroCompiler_M, $t548)[1];
$t549 = ($l5 === 4294967294);
if ($t549) { break 1; }
$t550 = $l3 + 28; if ($t550 < 0 || $t550 + 4 > $__astroCompiler_N) __oob($t550);
$t551 = $l0 + 28; $t552 = unpack('V', $__astroCompiler_M, $t550)[1]; if ($t551 < 0 || $t551 + 4 > $__astroCompiler_N) __oob($t551);
$__astroCompiler_M[$t551] = chr($t552 & 255); $__astroCompiler_M[$t551 + 1] = chr(($t552 >> 8) & 255); $__astroCompiler_M[$t551 + 2] = chr(($t552 >> 16) & 255); $__astroCompiler_M[$t551 + 3] = chr(($t552 >> 24) & 255);
$t553 = $l3 + 20; if ($t553 < 0 || $t553 + 8 > $__astroCompiler_N) __oob($t553);
$t554 = $l0 + 20; $t555 = unpack('P', $__astroCompiler_M, $t553)[1]; if ($t554 < 0 || $t554 + 8 > $__astroCompiler_N) __oob($t554);
__st64($__astroCompiler_M, $t554, $t555);
$t556 = $l3 + 12; if ($t556 < 0 || $t556 + 8 > $__astroCompiler_N) __oob($t556);
$t557 = $l0 + 12; $t558 = unpack('P', $__astroCompiler_M, $t556)[1]; if ($t557 < 0 || $t557 + 8 > $__astroCompiler_N) __oob($t557);
__st64($__astroCompiler_M, $t557, $t558);
$t559 = $l3 + 4; if ($t559 < 0 || $t559 + 8 > $__astroCompiler_N) __oob($t559);
$t560 = $l0 + 4; $t561 = unpack('P', $__astroCompiler_M, $t559)[1]; if ($t560 < 0 || $t560 + 8 > $__astroCompiler_N) __oob($t560);
__st64($__astroCompiler_M, $t560, $t561);
break 6;
} while (false);
$l7 = ($l7 + 36) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967260) & 0xFFFFFFFF;
$l5 = 0;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t562 = (($l4 & 1) === 0);
if ($t562) { break 2; }
do {
$t563 = $l2 + 228; if ($t563 < 0 || $t563 + 1 > $__astroCompiler_N) __oob($t563);
$t564 = ord($__astroCompiler_M[$t563]);
if ($t564) { break 1; }
C7486::f7486($l3, $l2, 10);
$t565 = $l3; if ($t565 < 0 || $t565 + 4 > $__astroCompiler_N) __oob($t565);
$l5 = unpack('V', $__astroCompiler_M, $t565)[1];
$t566 = ($l5 === 4294967294);
if ($t566) { break 1; }
$t567 = $l3 + 28; if ($t567 < 0 || $t567 + 4 > $__astroCompiler_N) __oob($t567);
$t568 = $l0 + 28; $t569 = unpack('V', $__astroCompiler_M, $t567)[1]; if ($t568 < 0 || $t568 + 4 > $__astroCompiler_N) __oob($t568);
$__astroCompiler_M[$t568] = chr($t569 & 255); $__astroCompiler_M[$t568 + 1] = chr(($t569 >> 8) & 255); $__astroCompiler_M[$t568 + 2] = chr(($t569 >> 16) & 255); $__astroCompiler_M[$t568 + 3] = chr(($t569 >> 24) & 255);
$t570 = $l3 + 20; if ($t570 < 0 || $t570 + 8 > $__astroCompiler_N) __oob($t570);
$t571 = $l0 + 20; $t572 = unpack('P', $__astroCompiler_M, $t570)[1]; if ($t571 < 0 || $t571 + 8 > $__astroCompiler_N) __oob($t571);
__st64($__astroCompiler_M, $t571, $t572);
$t573 = $l3 + 12; if ($t573 < 0 || $t573 + 8 > $__astroCompiler_N) __oob($t573);
$t574 = $l0 + 12; $t575 = unpack('P', $__astroCompiler_M, $t573)[1]; if ($t574 < 0 || $t574 + 8 > $__astroCompiler_N) __oob($t574);
__st64($__astroCompiler_M, $t574, $t575);
$t576 = $l3 + 4; if ($t576 < 0 || $t576 + 8 > $__astroCompiler_N) __oob($t576);
$t577 = $l0 + 4; $t578 = unpack('P', $__astroCompiler_M, $t576)[1]; if ($t577 < 0 || $t577 + 8 > $__astroCompiler_N) __oob($t577);
__st64($__astroCompiler_M, $t577, $t578);
break 4;
} while (false);
C8876::f8876($l3, $l2);
$t579 = $l3; if ($t579 < 0 || $t579 + 4 > $__astroCompiler_N) __oob($t579);
$l5 = unpack('V', $__astroCompiler_M, $t579)[1];
$t580 = ($l5 === 4294967294);
if ($t580) { break 1; }
$t581 = $l3 + 28; if ($t581 < 0 || $t581 + 4 > $__astroCompiler_N) __oob($t581);
$t582 = $l0 + 28; $t583 = unpack('V', $__astroCompiler_M, $t581)[1]; if ($t582 < 0 || $t582 + 4 > $__astroCompiler_N) __oob($t582);
$__astroCompiler_M[$t582] = chr($t583 & 255); $__astroCompiler_M[$t582 + 1] = chr(($t583 >> 8) & 255); $__astroCompiler_M[$t582 + 2] = chr(($t583 >> 16) & 255); $__astroCompiler_M[$t582 + 3] = chr(($t583 >> 24) & 255);
$t584 = $l3 + 20; if ($t584 < 0 || $t584 + 8 > $__astroCompiler_N) __oob($t584);
$t585 = $l0 + 20; $t586 = unpack('P', $__astroCompiler_M, $t584)[1]; if ($t585 < 0 || $t585 + 8 > $__astroCompiler_N) __oob($t585);
__st64($__astroCompiler_M, $t585, $t586);
$t587 = $l3 + 12; if ($t587 < 0 || $t587 + 8 > $__astroCompiler_N) __oob($t587);
$t588 = $l0 + 12; $t589 = unpack('P', $__astroCompiler_M, $t587)[1]; if ($t588 < 0 || $t588 + 8 > $__astroCompiler_N) __oob($t588);
__st64($__astroCompiler_M, $t588, $t589);
$t590 = $l3 + 4; if ($t590 < 0 || $t590 + 8 > $__astroCompiler_N) __oob($t590);
$t591 = $l0 + 4; $t592 = unpack('P', $__astroCompiler_M, $t590)[1]; if ($t591 < 0 || $t591 + 8 > $__astroCompiler_N) __oob($t591);
__st64($__astroCompiler_M, $t591, $t592);
break 3;
} while (false);
C7486::f7486($l3, $l2, 64);
do {
$t593 = $l3; if ($t593 < 0 || $t593 + 4 > $__astroCompiler_N) __oob($t593);
$l5 = unpack('V', $__astroCompiler_M, $t593)[1];
$t594 = ($l5 === 4294967294);
if ($t594) { break 1; }
$t595 = $l3 + 28; if ($t595 < 0 || $t595 + 4 > $__astroCompiler_N) __oob($t595);
$t596 = $l0 + 28; $t597 = unpack('V', $__astroCompiler_M, $t595)[1]; if ($t596 < 0 || $t596 + 4 > $__astroCompiler_N) __oob($t596);
$__astroCompiler_M[$t596] = chr($t597 & 255); $__astroCompiler_M[$t596 + 1] = chr(($t597 >> 8) & 255); $__astroCompiler_M[$t596 + 2] = chr(($t597 >> 16) & 255); $__astroCompiler_M[$t596 + 3] = chr(($t597 >> 24) & 255);
$t598 = $l3 + 20; if ($t598 < 0 || $t598 + 8 > $__astroCompiler_N) __oob($t598);
$t599 = $l0 + 20; $t600 = unpack('P', $__astroCompiler_M, $t598)[1]; if ($t599 < 0 || $t599 + 8 > $__astroCompiler_N) __oob($t599);
__st64($__astroCompiler_M, $t599, $t600);
$t601 = $l3 + 12; if ($t601 < 0 || $t601 + 8 > $__astroCompiler_N) __oob($t601);
$t602 = $l0 + 12; $t603 = unpack('P', $__astroCompiler_M, $t601)[1]; if ($t602 < 0 || $t602 + 8 > $__astroCompiler_N) __oob($t602);
__st64($__astroCompiler_M, $t602, $t603);
$t604 = $l3 + 4; if ($t604 < 0 || $t604 + 8 > $__astroCompiler_N) __oob($t604);
$t605 = $l0 + 4; $t606 = unpack('P', $__astroCompiler_M, $t604)[1]; if ($t605 < 0 || $t605 + 8 > $__astroCompiler_N) __oob($t605);
__st64($__astroCompiler_M, $t605, $t606);
break 3;
} while (false);
C10099::f10099($l3, 1081772, $l2);
do {
$t607 = $l3; if ($t607 < 0 || $t607 + 4 > $__astroCompiler_N) __oob($t607);
$l5 = unpack('V', $__astroCompiler_M, $t607)[1];
$t608 = ($l5 === 4294967294);
if ($t608) { break 1; }
$t609 = $l3 + 28; if ($t609 < 0 || $t609 + 4 > $__astroCompiler_N) __oob($t609);
$t610 = $l0 + 28; $t611 = unpack('V', $__astroCompiler_M, $t609)[1]; if ($t610 < 0 || $t610 + 4 > $__astroCompiler_N) __oob($t610);
$__astroCompiler_M[$t610] = chr($t611 & 255); $__astroCompiler_M[$t610 + 1] = chr(($t611 >> 8) & 255); $__astroCompiler_M[$t610 + 2] = chr(($t611 >> 16) & 255); $__astroCompiler_M[$t610 + 3] = chr(($t611 >> 24) & 255);
$t612 = $l3 + 20; if ($t612 < 0 || $t612 + 8 > $__astroCompiler_N) __oob($t612);
$t613 = $l0 + 20; $t614 = unpack('P', $__astroCompiler_M, $t612)[1]; if ($t613 < 0 || $t613 + 8 > $__astroCompiler_N) __oob($t613);
__st64($__astroCompiler_M, $t613, $t614);
$t615 = $l3 + 12; if ($t615 < 0 || $t615 + 8 > $__astroCompiler_N) __oob($t615);
$t616 = $l0 + 12; $t617 = unpack('P', $__astroCompiler_M, $t615)[1]; if ($t616 < 0 || $t616 + 8 > $__astroCompiler_N) __oob($t616);
__st64($__astroCompiler_M, $t616, $t617);
$t618 = $l3 + 4; if ($t618 < 0 || $t618 + 8 > $__astroCompiler_N) __oob($t618);
$t619 = $l0 + 4; $t620 = unpack('P', $__astroCompiler_M, $t618)[1]; if ($t619 < 0 || $t619 + 8 > $__astroCompiler_N) __oob($t619);
__st64($__astroCompiler_M, $t619, $t620);
break 3;
} while (false);
C8874::f8874($l3, $l2, 1081761, 10);
do {
$t621 = $l3; if ($t621 < 0 || $t621 + 4 > $__astroCompiler_N) __oob($t621);
$l5 = unpack('V', $__astroCompiler_M, $t621)[1];
$t622 = ($l5 === 4294967294);
if ($t622) { break 1; }
$t623 = $l3 + 28; if ($t623 < 0 || $t623 + 4 > $__astroCompiler_N) __oob($t623);
$t624 = $l0 + 28; $t625 = unpack('V', $__astroCompiler_M, $t623)[1]; if ($t624 < 0 || $t624 + 4 > $__astroCompiler_N) __oob($t624);
$__astroCompiler_M[$t624] = chr($t625 & 255); $__astroCompiler_M[$t624 + 1] = chr(($t625 >> 8) & 255); $__astroCompiler_M[$t624 + 2] = chr(($t625 >> 16) & 255); $__astroCompiler_M[$t624 + 3] = chr(($t625 >> 24) & 255);
$t626 = $l3 + 20; if ($t626 < 0 || $t626 + 8 > $__astroCompiler_N) __oob($t626);
$t627 = $l0 + 20; $t628 = unpack('P', $__astroCompiler_M, $t626)[1]; if ($t627 < 0 || $t627 + 8 > $__astroCompiler_N) __oob($t627);
__st64($__astroCompiler_M, $t627, $t628);
$t629 = $l3 + 12; if ($t629 < 0 || $t629 + 8 > $__astroCompiler_N) __oob($t629);
$t630 = $l0 + 12; $t631 = unpack('P', $__astroCompiler_M, $t629)[1]; if ($t630 < 0 || $t630 + 8 > $__astroCompiler_N) __oob($t630);
__st64($__astroCompiler_M, $t630, $t631);
$t632 = $l3 + 4; if ($t632 < 0 || $t632 + 8 > $__astroCompiler_N) __oob($t632);
$t633 = $l0 + 4; $t634 = unpack('P', $__astroCompiler_M, $t632)[1]; if ($t633 < 0 || $t633 + 8 > $__astroCompiler_N) __oob($t633);
__st64($__astroCompiler_M, $t633, $t634);
break 3;
} while (false);
C656::f656($l3, $l1, $l2);
do {
$t635 = $l3; if ($t635 < 0 || $t635 + 4 > $__astroCompiler_N) __oob($t635);
$l5 = unpack('V', $__astroCompiler_M, $t635)[1];
$t636 = ($l5 === 4294967294);
if ($t636) { break 1; }
$t637 = $l3 + 28; if ($t637 < 0 || $t637 + 4 > $__astroCompiler_N) __oob($t637);
$t638 = $l0 + 28; $t639 = unpack('V', $__astroCompiler_M, $t637)[1]; if ($t638 < 0 || $t638 + 4 > $__astroCompiler_N) __oob($t638);
$__astroCompiler_M[$t638] = chr($t639 & 255); $__astroCompiler_M[$t638 + 1] = chr(($t639 >> 8) & 255); $__astroCompiler_M[$t638 + 2] = chr(($t639 >> 16) & 255); $__astroCompiler_M[$t638 + 3] = chr(($t639 >> 24) & 255);
$t640 = $l3 + 20; if ($t640 < 0 || $t640 + 8 > $__astroCompiler_N) __oob($t640);
$t641 = $l0 + 20; $t642 = unpack('P', $__astroCompiler_M, $t640)[1]; if ($t641 < 0 || $t641 + 8 > $__astroCompiler_N) __oob($t641);
__st64($__astroCompiler_M, $t641, $t642);
$t643 = $l3 + 12; if ($t643 < 0 || $t643 + 8 > $__astroCompiler_N) __oob($t643);
$t644 = $l0 + 12; $t645 = unpack('P', $__astroCompiler_M, $t643)[1]; if ($t644 < 0 || $t644 + 8 > $__astroCompiler_N) __oob($t644);
__st64($__astroCompiler_M, $t644, $t645);
$t646 = $l3 + 4; if ($t646 < 0 || $t646 + 8 > $__astroCompiler_N) __oob($t646);
$t647 = $l0 + 4; $t648 = unpack('P', $__astroCompiler_M, $t646)[1]; if ($t647 < 0 || $t647 + 8 > $__astroCompiler_N) __oob($t647);
__st64($__astroCompiler_M, $t647, $t648);
break 3;
} while (false);
C7427::f7427($l3, $l2);
do {
$t649 = $l3; if ($t649 < 0 || $t649 + 4 > $__astroCompiler_N) __oob($t649);
$l5 = unpack('V', $__astroCompiler_M, $t649)[1];
$t650 = ($l5 === 4294967294);
if ($t650) { break 1; }
$t651 = $l3 + 28; if ($t651 < 0 || $t651 + 4 > $__astroCompiler_N) __oob($t651);
$t652 = $l0 + 28; $t653 = unpack('V', $__astroCompiler_M, $t651)[1]; if ($t652 < 0 || $t652 + 4 > $__astroCompiler_N) __oob($t652);
$__astroCompiler_M[$t652] = chr($t653 & 255); $__astroCompiler_M[$t652 + 1] = chr(($t653 >> 8) & 255); $__astroCompiler_M[$t652 + 2] = chr(($t653 >> 16) & 255); $__astroCompiler_M[$t652 + 3] = chr(($t653 >> 24) & 255);
$t654 = $l3 + 20; if ($t654 < 0 || $t654 + 8 > $__astroCompiler_N) __oob($t654);
$t655 = $l0 + 20; $t656 = unpack('P', $__astroCompiler_M, $t654)[1]; if ($t655 < 0 || $t655 + 8 > $__astroCompiler_N) __oob($t655);
__st64($__astroCompiler_M, $t655, $t656);
$t657 = $l3 + 12; if ($t657 < 0 || $t657 + 8 > $__astroCompiler_N) __oob($t657);
$t658 = $l0 + 12; $t659 = unpack('P', $__astroCompiler_M, $t657)[1]; if ($t658 < 0 || $t658 + 8 > $__astroCompiler_N) __oob($t658);
__st64($__astroCompiler_M, $t658, $t659);
$t660 = $l3 + 4; if ($t660 < 0 || $t660 + 8 > $__astroCompiler_N) __oob($t660);
$t661 = $l0 + 4; $t662 = unpack('P', $__astroCompiler_M, $t660)[1]; if ($t661 < 0 || $t661 + 8 > $__astroCompiler_N) __oob($t661);
__st64($__astroCompiler_M, $t661, $t662);
break 3;
} while (false);
C7486::f7486($l3, $l2, 123);
do {
$t663 = $l3; if ($t663 < 0 || $t663 + 4 > $__astroCompiler_N) __oob($t663);
$l5 = unpack('V', $__astroCompiler_M, $t663)[1];
$t664 = ($l5 === 4294967294);
if ($t664) { break 1; }
$t665 = $l3 + 28; if ($t665 < 0 || $t665 + 4 > $__astroCompiler_N) __oob($t665);
$t666 = $l0 + 28; $t667 = unpack('V', $__astroCompiler_M, $t665)[1]; if ($t666 < 0 || $t666 + 4 > $__astroCompiler_N) __oob($t666);
$__astroCompiler_M[$t666] = chr($t667 & 255); $__astroCompiler_M[$t666 + 1] = chr(($t667 >> 8) & 255); $__astroCompiler_M[$t666 + 2] = chr(($t667 >> 16) & 255); $__astroCompiler_M[$t666 + 3] = chr(($t667 >> 24) & 255);
$t668 = $l3 + 20; if ($t668 < 0 || $t668 + 8 > $__astroCompiler_N) __oob($t668);
$t669 = $l0 + 20; $t670 = unpack('P', $__astroCompiler_M, $t668)[1]; if ($t669 < 0 || $t669 + 8 > $__astroCompiler_N) __oob($t669);
__st64($__astroCompiler_M, $t669, $t670);
$t671 = $l3 + 12; if ($t671 < 0 || $t671 + 8 > $__astroCompiler_N) __oob($t671);
$t672 = $l0 + 12; $t673 = unpack('P', $__astroCompiler_M, $t671)[1]; if ($t672 < 0 || $t672 + 8 > $__astroCompiler_N) __oob($t672);
__st64($__astroCompiler_M, $t672, $t673);
$t674 = $l3 + 4; if ($t674 < 0 || $t674 + 8 > $__astroCompiler_N) __oob($t674);
$t675 = $l0 + 4; $t676 = unpack('P', $__astroCompiler_M, $t674)[1]; if ($t675 < 0 || $t675 + 8 > $__astroCompiler_N) __oob($t675);
__st64($__astroCompiler_M, $t675, $t676);
break 3;
} while (false);
$t677 = $l2 + 231; if ($t677 < 0 || $t677 + 1 > $__astroCompiler_N) __oob($t677);
$t678 = $l2 + 231; $t679 = ((ord($__astroCompiler_M[$t677])) + 2) & 0xFFFFFFFF; if ($t678 < 0 || $t678 + 1 > $__astroCompiler_N) __oob($t678);
$__astroCompiler_M[$t678] = chr($t679 & 255);
$t680 = $l1 + 20; if ($t680 < 0 || $t680 + 4 > $__astroCompiler_N) __oob($t680);
$l4 = __mul32((unpack('V', $__astroCompiler_M, $t680)[1]), 36);
$t681 = $l1 + 16; if ($t681 < 0 || $t681 + 4 > $__astroCompiler_N) __oob($t681);
$l1 = unpack('V', $__astroCompiler_M, $t681)[1];
$l5 = 1;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t682 = ($l4 === 0);
if ($t682) { break 1; }
$t683 = $l2 + 228; if ($t683 < 0 || $t683 + 1 > $__astroCompiler_N) __oob($t683);
$t684 = ($l5 | (ord($__astroCompiler_M[$t683]))) & 1;
if ($t684) { break 2; }
C7486::f7486($l3, $l2, 10);
$t685 = $l3; if ($t685 < 0 || $t685 + 4 > $__astroCompiler_N) __oob($t685);
$l5 = unpack('V', $__astroCompiler_M, $t685)[1];
$t686 = ($l5 === 4294967294);
if ($t686) { break 2; }
$t687 = $l3 + 28; if ($t687 < 0 || $t687 + 4 > $__astroCompiler_N) __oob($t687);
$t688 = $l0 + 28; $t689 = unpack('V', $__astroCompiler_M, $t687)[1]; if ($t688 < 0 || $t688 + 4 > $__astroCompiler_N) __oob($t688);
$__astroCompiler_M[$t688] = chr($t689 & 255); $__astroCompiler_M[$t688 + 1] = chr(($t689 >> 8) & 255); $__astroCompiler_M[$t688 + 2] = chr(($t689 >> 16) & 255); $__astroCompiler_M[$t688 + 3] = chr(($t689 >> 24) & 255);
$t690 = $l3 + 20; if ($t690 < 0 || $t690 + 8 > $__astroCompiler_N) __oob($t690);
$t691 = $l0 + 20; $t692 = unpack('P', $__astroCompiler_M, $t690)[1]; if ($t691 < 0 || $t691 + 8 > $__astroCompiler_N) __oob($t691);
__st64($__astroCompiler_M, $t691, $t692);
$t693 = $l3 + 12; if ($t693 < 0 || $t693 + 8 > $__astroCompiler_N) __oob($t693);
$t694 = $l0 + 12; $t695 = unpack('P', $__astroCompiler_M, $t693)[1]; if ($t694 < 0 || $t694 + 8 > $__astroCompiler_N) __oob($t694);
__st64($__astroCompiler_M, $t694, $t695);
$t696 = $l3 + 4; if ($t696 < 0 || $t696 + 8 > $__astroCompiler_N) __oob($t696);
$t697 = $l0 + 4; $t698 = unpack('P', $__astroCompiler_M, $t696)[1]; if ($t697 < 0 || $t697 + 8 > $__astroCompiler_N) __oob($t697);
__st64($__astroCompiler_M, $t697, $t698);
break 5;
} while (false);
$t699 = $l2 + 231; if ($t699 < 0 || $t699 + 1 > $__astroCompiler_N) __oob($t699);
$t700 = $l2 + 231; $t701 = ((ord($__astroCompiler_M[$t699])) + 4294967294) & 0xFFFFFFFF; if ($t700 < 0 || $t700 + 1 > $__astroCompiler_N) __oob($t700);
$__astroCompiler_M[$t700] = chr($t701 & 255);
C8876::f8876($l3, $l2);
do {
$t702 = $l3; if ($t702 < 0 || $t702 + 4 > $__astroCompiler_N) __oob($t702);
$l5 = unpack('V', $__astroCompiler_M, $t702)[1];
$t703 = ($l5 === 4294967294);
if ($t703) { break 1; }
$t704 = $l3 + 28; if ($t704 < 0 || $t704 + 4 > $__astroCompiler_N) __oob($t704);
$t705 = $l0 + 28; $t706 = unpack('V', $__astroCompiler_M, $t704)[1]; if ($t705 < 0 || $t705 + 4 > $__astroCompiler_N) __oob($t705);
$__astroCompiler_M[$t705] = chr($t706 & 255); $__astroCompiler_M[$t705 + 1] = chr(($t706 >> 8) & 255); $__astroCompiler_M[$t705 + 2] = chr(($t706 >> 16) & 255); $__astroCompiler_M[$t705 + 3] = chr(($t706 >> 24) & 255);
$t707 = $l3 + 20; if ($t707 < 0 || $t707 + 8 > $__astroCompiler_N) __oob($t707);
$t708 = $l0 + 20; $t709 = unpack('P', $__astroCompiler_M, $t707)[1]; if ($t708 < 0 || $t708 + 8 > $__astroCompiler_N) __oob($t708);
__st64($__astroCompiler_M, $t708, $t709);
$t710 = $l3 + 12; if ($t710 < 0 || $t710 + 8 > $__astroCompiler_N) __oob($t710);
$t711 = $l0 + 12; $t712 = unpack('P', $__astroCompiler_M, $t710)[1]; if ($t711 < 0 || $t711 + 8 > $__astroCompiler_N) __oob($t711);
__st64($__astroCompiler_M, $t711, $t712);
$t713 = $l3 + 4; if ($t713 < 0 || $t713 + 8 > $__astroCompiler_N) __oob($t713);
$t714 = $l0 + 4; $t715 = unpack('P', $__astroCompiler_M, $t713)[1]; if ($t714 < 0 || $t714 + 8 > $__astroCompiler_N) __oob($t714);
__st64($__astroCompiler_M, $t714, $t715);
break 5;
} while (false);
C7486::f7486($l3, $l2, 125);
$t716 = $l3; if ($t716 < 0 || $t716 + 4 > $__astroCompiler_N) __oob($t716);
$l5 = unpack('V', $__astroCompiler_M, $t716)[1];
$t717 = ($l5 === 4294967294);
if ($t717) { break 3; }
$t718 = $l3 + 28; if ($t718 < 0 || $t718 + 4 > $__astroCompiler_N) __oob($t718);
$t719 = $l0 + 28; $t720 = unpack('V', $__astroCompiler_M, $t718)[1]; if ($t719 < 0 || $t719 + 4 > $__astroCompiler_N) __oob($t719);
$__astroCompiler_M[$t719] = chr($t720 & 255); $__astroCompiler_M[$t719 + 1] = chr(($t720 >> 8) & 255); $__astroCompiler_M[$t719 + 2] = chr(($t720 >> 16) & 255); $__astroCompiler_M[$t719 + 3] = chr(($t720 >> 24) & 255);
$t721 = $l3 + 20; if ($t721 < 0 || $t721 + 8 > $__astroCompiler_N) __oob($t721);
$t722 = $l0 + 20; $t723 = unpack('P', $__astroCompiler_M, $t721)[1]; if ($t722 < 0 || $t722 + 8 > $__astroCompiler_N) __oob($t722);
__st64($__astroCompiler_M, $t722, $t723);
$t724 = $l3 + 12; if ($t724 < 0 || $t724 + 8 > $__astroCompiler_N) __oob($t724);
$t725 = $l0 + 12; $t726 = unpack('P', $__astroCompiler_M, $t724)[1]; if ($t725 < 0 || $t725 + 8 > $__astroCompiler_N) __oob($t725);
__st64($__astroCompiler_M, $t725, $t726);
$t727 = $l3 + 4; if ($t727 < 0 || $t727 + 8 > $__astroCompiler_N) __oob($t727);
$t728 = $l0 + 4; $t729 = unpack('P', $__astroCompiler_M, $t727)[1]; if ($t728 < 0 || $t728 + 8 > $__astroCompiler_N) __oob($t728);
__st64($__astroCompiler_M, $t728, $t729);
break 4;
} while (false);
C8876::f8876($l3, $l2);
do {
$t730 = $l3; if ($t730 < 0 || $t730 + 4 > $__astroCompiler_N) __oob($t730);
$l5 = unpack('V', $__astroCompiler_M, $t730)[1];
$t731 = ($l5 === 4294967294);
if ($t731) { break 1; }
$t732 = $l3 + 28; if ($t732 < 0 || $t732 + 4 > $__astroCompiler_N) __oob($t732);
$t733 = $l0 + 28; $t734 = unpack('V', $__astroCompiler_M, $t732)[1]; if ($t733 < 0 || $t733 + 4 > $__astroCompiler_N) __oob($t733);
$__astroCompiler_M[$t733] = chr($t734 & 255); $__astroCompiler_M[$t733 + 1] = chr(($t734 >> 8) & 255); $__astroCompiler_M[$t733 + 2] = chr(($t734 >> 16) & 255); $__astroCompiler_M[$t733 + 3] = chr(($t734 >> 24) & 255);
$t735 = $l3 + 20; if ($t735 < 0 || $t735 + 8 > $__astroCompiler_N) __oob($t735);
$t736 = $l0 + 20; $t737 = unpack('P', $__astroCompiler_M, $t735)[1]; if ($t736 < 0 || $t736 + 8 > $__astroCompiler_N) __oob($t736);
__st64($__astroCompiler_M, $t736, $t737);
$t738 = $l3 + 12; if ($t738 < 0 || $t738 + 8 > $__astroCompiler_N) __oob($t738);
$t739 = $l0 + 12; $t740 = unpack('P', $__astroCompiler_M, $t738)[1]; if ($t739 < 0 || $t739 + 8 > $__astroCompiler_N) __oob($t739);
__st64($__astroCompiler_M, $t739, $t740);
$t741 = $l3 + 4; if ($t741 < 0 || $t741 + 8 > $__astroCompiler_N) __oob($t741);
$t742 = $l0 + 4; $t743 = unpack('P', $__astroCompiler_M, $t741)[1]; if ($t742 < 0 || $t742 + 8 > $__astroCompiler_N) __oob($t742);
__st64($__astroCompiler_M, $t742, $t743);
break 4;
} while (false);
C657::f657($l3, $l1, $l2);
do {
$t744 = $l3; if ($t744 < 0 || $t744 + 4 > $__astroCompiler_N) __oob($t744);
$l5 = unpack('V', $__astroCompiler_M, $t744)[1];
$t745 = ($l5 === 4294967294);
if ($t745) { break 1; }
$t746 = $l3 + 28; if ($t746 < 0 || $t746 + 4 > $__astroCompiler_N) __oob($t746);
$t747 = $l0 + 28; $t748 = unpack('V', $__astroCompiler_M, $t746)[1]; if ($t747 < 0 || $t747 + 4 > $__astroCompiler_N) __oob($t747);
$__astroCompiler_M[$t747] = chr($t748 & 255); $__astroCompiler_M[$t747 + 1] = chr(($t748 >> 8) & 255); $__astroCompiler_M[$t747 + 2] = chr(($t748 >> 16) & 255); $__astroCompiler_M[$t747 + 3] = chr(($t748 >> 24) & 255);
$t749 = $l3 + 20; if ($t749 < 0 || $t749 + 8 > $__astroCompiler_N) __oob($t749);
$t750 = $l0 + 20; $t751 = unpack('P', $__astroCompiler_M, $t749)[1]; if ($t750 < 0 || $t750 + 8 > $__astroCompiler_N) __oob($t750);
__st64($__astroCompiler_M, $t750, $t751);
$t752 = $l3 + 12; if ($t752 < 0 || $t752 + 8 > $__astroCompiler_N) __oob($t752);
$t753 = $l0 + 12; $t754 = unpack('P', $__astroCompiler_M, $t752)[1]; if ($t753 < 0 || $t753 + 8 > $__astroCompiler_N) __oob($t753);
__st64($__astroCompiler_M, $t753, $t754);
$t755 = $l3 + 4; if ($t755 < 0 || $t755 + 8 > $__astroCompiler_N) __oob($t755);
$t756 = $l0 + 4; $t757 = unpack('P', $__astroCompiler_M, $t755)[1]; if ($t756 < 0 || $t756 + 8 > $__astroCompiler_N) __oob($t756);
__st64($__astroCompiler_M, $t756, $t757);
break 4;
} while (false);
$l1 = ($l1 + 36) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967260) & 0xFFFFFFFF;
$l5 = 0;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = 4294967294;
} while (false);
$t758 = $l0; $t759 = $l5; if ($t758 < 0 || $t758 + 4 > $__astroCompiler_N) __oob($t758);
$__astroCompiler_M[$t758] = chr($t759 & 255); $__astroCompiler_M[$t758 + 1] = chr(($t759 >> 8) & 255); $__astroCompiler_M[$t758 + 2] = chr(($t759 >> 16) & 255); $__astroCompiler_M[$t758 + 3] = chr(($t759 >> 24) & 255);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
