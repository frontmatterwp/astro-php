<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C113 {
public static function f113($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
do {
do {
$t0 = $l1 + 32; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l4;
if ($t1) { break 1; }
$l5 = 1;
break 2;
} while (false);
$l5 = 1;
$t2 = C9150::f9150(($l2 + 44) & 0xFFFFFFFF, 141, 1);
$l6 = $t2;
$t3 = $l6;
if ($t3) { break 2; }
} while (false);
$l7 = 0;
$l8 = 0;
break 2;
} while (false);
$l5 = $l6 ^ 1;
$l9 = __mul32($l4, 160);
$t4 = $l1 + 28; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l10 = unpack('V', $__astroCompiler_M, $t4)[1];
$l6 = $l10;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l11 = $l9;
$t5 = ($l11 === 0);
if ($t5) { break 2; }
$l9 = ($l11 + 4294967136) & 0xFFFFFFFF;
$t6 = $l6; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l8 = unpack('V', $__astroCompiler_M, $t6)[1];
$l6 = ($l6 + 160) & 0xFFFFFFFF;
$t7 = ($l8 !== 2147483673);
if ($t7) { continue 1; }
break;
}
} while (false);
$l7 = (int)(($l11 !== 0));
$l6 = __mul32($l4, 160);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l8 = (int)(($l6 !== 0));
$t8 = ($l6 === 0);
if ($t8) { break 2; }
$l6 = ($l6 + 4294967136) & 0xFFFFFFFF;
$t9 = $l10; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l9 = unpack('V', $__astroCompiler_M, $t9)[1];
$l10 = ($l10 + 160) & 0xFFFFFFFF;
$t10 = ($l9 === 2147483673);
if ($t10) { continue 1; }
break;
}
} while (false);
do {
do {
$t11 = $l1 + 8; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l1 + 20; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l12 = (unpack('V', $__astroCompiler_M, $t11)[1]) | (unpack('V', $__astroCompiler_M, $t12)[1]);
$l13 = ($l7 | ($l5 | ((int)(($l12 !== 0))))) | ((int)(($l4 === 0)));
$t13 = ($l13 === 0);
if ($t13) { break 1; }
$l10 = ($l1 + 36) & 0xFFFFFFFF;
C77::f77($l3, $l10, $l2);
do {
$t14 = $l3; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l6 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = ($l6 === 4294967294);
if ($t15) { break 1; }
$t16 = $l3 + 28; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = $l0 + 28; $t18 = unpack('V', $__astroCompiler_M, $t16)[1]; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l3 + 20; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$t20 = $l0 + 20; $t21 = unpack('P', $__astroCompiler_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
$t22 = $l3 + 12; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
$t23 = $l0 + 12; $t24 = unpack('P', $__astroCompiler_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
__st64($__astroCompiler_M, $t23, $t24);
$t25 = $l3 + 4; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
$t26 = $l0 + 4; $t27 = unpack('P', $__astroCompiler_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
__st64($__astroCompiler_M, $t26, $t27);
break 3;
} while (false);
C7427::f7427($l3, $l2);
do {
$t28 = $l3; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l6 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = ($l6 === 4294967294);
if ($t29) { break 1; }
$t30 = $l3 + 28; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = $l0 + 28; $t32 = unpack('V', $__astroCompiler_M, $t30)[1]; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l3 + 20; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
$t34 = $l0 + 20; $t35 = unpack('P', $__astroCompiler_M, $t33)[1]; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
__st64($__astroCompiler_M, $t34, $t35);
$t36 = $l3 + 12; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
$t37 = $l0 + 12; $t38 = unpack('P', $__astroCompiler_M, $t36)[1]; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
__st64($__astroCompiler_M, $t37, $t38);
$t39 = $l3 + 4; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
$t40 = $l0 + 4; $t41 = unpack('P', $__astroCompiler_M, $t39)[1]; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
__st64($__astroCompiler_M, $t40, $t41);
break 3;
} while (false);
C7486::f7486($l3, $l2, 123);
do {
$t42 = $l3; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l6 = unpack('V', $__astroCompiler_M, $t42)[1];
$t43 = ($l6 === 4294967294);
if ($t43) { break 1; }
$t44 = $l3 + 28; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$t45 = $l0 + 28; $t46 = unpack('V', $__astroCompiler_M, $t44)[1]; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroCompiler_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroCompiler_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l3 + 20; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
$t48 = $l0 + 20; $t49 = unpack('P', $__astroCompiler_M, $t47)[1]; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
__st64($__astroCompiler_M, $t48, $t49);
$t50 = $l3 + 12; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
$t51 = $l0 + 12; $t52 = unpack('P', $__astroCompiler_M, $t50)[1]; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
__st64($__astroCompiler_M, $t51, $t52);
$t53 = $l3 + 4; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
$t54 = $l0 + 4; $t55 = unpack('P', $__astroCompiler_M, $t53)[1]; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
__st64($__astroCompiler_M, $t54, $t55);
break 3;
} while (false);
$t56 = $l2 + 231; if ($t56 < 0 || $t56 + 1 > $__astroCompiler_N) __oob($t56);
$t57 = $l2 + 231; $t58 = ((ord($__astroCompiler_M[$t56])) + 2) & 0xFFFFFFFF; if ($t57 < 0 || $t57 + 1 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255);
do {
$t59 = ($l12 === 0);
if ($t59) { break 1; }
C8876::f8876($l3, $l2);
$t60 = $l3; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$l6 = unpack('V', $__astroCompiler_M, $t60)[1];
$t61 = ($l6 === 4294967294);
if ($t61) { break 1; }
$t62 = $l3 + 28; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$t63 = $l0 + 28; $t64 = unpack('V', $__astroCompiler_M, $t62)[1]; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255); $__astroCompiler_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroCompiler_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroCompiler_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l3 + 20; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
$t66 = $l0 + 20; $t67 = unpack('P', $__astroCompiler_M, $t65)[1]; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
__st64($__astroCompiler_M, $t66, $t67);
$t68 = $l3 + 12; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
$t69 = $l0 + 12; $t70 = unpack('P', $__astroCompiler_M, $t68)[1]; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
__st64($__astroCompiler_M, $t69, $t70);
$t71 = $l3 + 4; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
$t72 = $l0 + 4; $t73 = unpack('P', $__astroCompiler_M, $t71)[1]; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
__st64($__astroCompiler_M, $t72, $t73);
break 3;
} while (false);
$t74 = $l1 + 60; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
C101::f101($l3, $l1, $l2, $l7 | ($l5 & ((int)(($l4 !== 0)))), $l10, unpack('V', $__astroCompiler_M, $t74)[1]);
$t75 = $l3; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$l6 = unpack('V', $__astroCompiler_M, $t75)[1];
$t76 = ($l6 === 4294967294);
if ($t76) { break 1; }
$t77 = $l3 + 28; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$t78 = $l0 + 28; $t79 = unpack('V', $__astroCompiler_M, $t77)[1]; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255); $__astroCompiler_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroCompiler_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroCompiler_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l3 + 20; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
$t81 = $l0 + 20; $t82 = unpack('P', $__astroCompiler_M, $t80)[1]; if ($t81 < 0 || $t81 + 8 > $__astroCompiler_N) __oob($t81);
__st64($__astroCompiler_M, $t81, $t82);
$t83 = $l3 + 12; if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
$t84 = $l0 + 12; $t85 = unpack('P', $__astroCompiler_M, $t83)[1]; if ($t84 < 0 || $t84 + 8 > $__astroCompiler_N) __oob($t84);
__st64($__astroCompiler_M, $t84, $t85);
$t86 = $l3 + 4; if ($t86 < 0 || $t86 + 8 > $__astroCompiler_N) __oob($t86);
$t87 = $l0 + 4; $t88 = unpack('P', $__astroCompiler_M, $t86)[1]; if ($t87 < 0 || $t87 + 8 > $__astroCompiler_N) __oob($t87);
__st64($__astroCompiler_M, $t87, $t88);
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
$t89 = $l5;
if ($t89) { break 1; }
$t90 = $l1 + 28; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$l6 = unpack('V', $__astroCompiler_M, $t90)[1];
$l9 = ($l6 + (__mul32($l4, 160))) & 0xFFFFFFFF;
$l5 = 0;
break 2;
} while (false);
$t91 = ($l4 === 0);
if ($t91) { break 4; }
$t92 = $l2 + 228; if ($t92 < 0 || $t92 + 1 > $__astroCompiler_N) __oob($t92);
$t93 = (((ord($__astroCompiler_M[$t92])) & 1) === 0);
if ($t93) { break 2; }
break 4;
} while (false);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t94 = ($l6 === $l9);
if ($t94) { break 1; }
$t95 = $l6; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$l10 = unpack('V', $__astroCompiler_M, $t95)[1];
$l11 = ($l6 + 160) & 0xFFFFFFFF;
$l6 = $l11;
$t96 = ($l10 !== 2147483673);
if ($t96) { continue 3; }
$t97 = $l2 + 228; if ($t97 < 0 || $t97 + 1 > $__astroCompiler_N) __oob($t97);
$t98 = ($l5 & (ord($__astroCompiler_M[$t97]))) & 1;
if ($t98) { break 2; }
C8876::f8876($l3, $l2);
$t99 = $l3; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$l6 = unpack('V', $__astroCompiler_M, $t99)[1];
$t100 = ($l6 === 4294967294);
if ($t100) { break 2; }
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
break 8;
} while (false);
$t113 = ($l13 === 0);
if ($t113) { break 4; }
$t114 = $l2 + 231; if ($t114 < 0 || $t114 + 1 > $__astroCompiler_N) __oob($t114);
$t115 = $l2 + 231; $t116 = ((ord($__astroCompiler_M[$t114])) + 4294967294) & 0xFFFFFFFF; if ($t115 < 0 || $t115 + 1 > $__astroCompiler_N) __oob($t115);
$__astroCompiler_M[$t115] = chr($t116 & 255);
C8876::f8876($l3, $l2);
do {
$t117 = $l3; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$l6 = unpack('V', $__astroCompiler_M, $t117)[1];
$t118 = ($l6 === 4294967294);
if ($t118) { break 1; }
$t119 = $l3 + 28; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$t120 = $l0 + 28; $t121 = unpack('V', $__astroCompiler_M, $t119)[1]; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$__astroCompiler_M[$t120] = chr($t121 & 255); $__astroCompiler_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroCompiler_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroCompiler_M[$t120 + 3] = chr(($t121 >> 24) & 255);
$t122 = $l3 + 20; if ($t122 < 0 || $t122 + 8 > $__astroCompiler_N) __oob($t122);
$t123 = $l0 + 20; $t124 = unpack('P', $__astroCompiler_M, $t122)[1]; if ($t123 < 0 || $t123 + 8 > $__astroCompiler_N) __oob($t123);
__st64($__astroCompiler_M, $t123, $t124);
$t125 = $l3 + 12; if ($t125 < 0 || $t125 + 8 > $__astroCompiler_N) __oob($t125);
$t126 = $l0 + 12; $t127 = unpack('P', $__astroCompiler_M, $t125)[1]; if ($t126 < 0 || $t126 + 8 > $__astroCompiler_N) __oob($t126);
__st64($__astroCompiler_M, $t126, $t127);
$t128 = $l3 + 4; if ($t128 < 0 || $t128 + 8 > $__astroCompiler_N) __oob($t128);
$t129 = $l0 + 4; $t130 = unpack('P', $__astroCompiler_M, $t128)[1]; if ($t129 < 0 || $t129 + 8 > $__astroCompiler_N) __oob($t129);
__st64($__astroCompiler_M, $t129, $t130);
break 8;
} while (false);
C7486::f7486($l3, $l2, 125);
$t131 = $l3; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$l6 = unpack('V', $__astroCompiler_M, $t131)[1];
$t132 = ($l6 === 4294967294);
if ($t132) { break 4; }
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
break 7;
} while (false);
C75::f75($l3, ($l11 + 4294967136) & 0xFFFFFFFF, $l2);
do {
$t145 = $l3; if ($t145 < 0 || $t145 + 4 > $__astroCompiler_N) __oob($t145);
$l6 = unpack('V', $__astroCompiler_M, $t145)[1];
$t146 = ($l6 !== 4294967294);
if ($t146) { break 1; }
$l5 = 1;
$l6 = $l11;
continue 2;
} while (false);
break;
}
$t147 = $l3 + 28; if ($t147 < 0 || $t147 + 4 > $__astroCompiler_N) __oob($t147);
$t148 = $l0 + 28; $t149 = unpack('V', $__astroCompiler_M, $t147)[1]; if ($t148 < 0 || $t148 + 4 > $__astroCompiler_N) __oob($t148);
$__astroCompiler_M[$t148] = chr($t149 & 255); $__astroCompiler_M[$t148 + 1] = chr(($t149 >> 8) & 255); $__astroCompiler_M[$t148 + 2] = chr(($t149 >> 16) & 255); $__astroCompiler_M[$t148 + 3] = chr(($t149 >> 24) & 255);
$t150 = $l3 + 20; if ($t150 < 0 || $t150 + 8 > $__astroCompiler_N) __oob($t150);
$t151 = $l0 + 20; $t152 = unpack('P', $__astroCompiler_M, $t150)[1]; if ($t151 < 0 || $t151 + 8 > $__astroCompiler_N) __oob($t151);
__st64($__astroCompiler_M, $t151, $t152);
$t153 = $l3 + 12; if ($t153 < 0 || $t153 + 8 > $__astroCompiler_N) __oob($t153);
$t154 = $l0 + 12; $t155 = unpack('P', $__astroCompiler_M, $t153)[1]; if ($t154 < 0 || $t154 + 8 > $__astroCompiler_N) __oob($t154);
__st64($__astroCompiler_M, $t154, $t155);
$t156 = $l3 + 4; if ($t156 < 0 || $t156 + 8 > $__astroCompiler_N) __oob($t156);
$t157 = $l0 + 4; $t158 = unpack('P', $__astroCompiler_M, $t156)[1]; if ($t157 < 0 || $t157 + 8 > $__astroCompiler_N) __oob($t157);
__st64($__astroCompiler_M, $t157, $t158);
break 5;
} while (false);
do {
$t159 = ($l7 ^ 4294967295) & ((int)(($l12 === 0)));
if ($t159) { break 1; }
C7486::f7486($l3, $l2, 10);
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
break 5;
} while (false);
C8876::f8876($l3, $l2);
$t174 = $l3; if ($t174 < 0 || $t174 + 4 > $__astroCompiler_N) __oob($t174);
$l6 = unpack('V', $__astroCompiler_M, $t174)[1];
$t175 = ($l6 === 4294967294);
if ($t175) { break 2; }
$t176 = $l3 + 28; if ($t176 < 0 || $t176 + 4 > $__astroCompiler_N) __oob($t176);
$t177 = $l0 + 28; $t178 = unpack('V', $__astroCompiler_M, $t176)[1]; if ($t177 < 0 || $t177 + 4 > $__astroCompiler_N) __oob($t177);
$__astroCompiler_M[$t177] = chr($t178 & 255); $__astroCompiler_M[$t177 + 1] = chr(($t178 >> 8) & 255); $__astroCompiler_M[$t177 + 2] = chr(($t178 >> 16) & 255); $__astroCompiler_M[$t177 + 3] = chr(($t178 >> 24) & 255);
$t179 = $l3 + 20; if ($t179 < 0 || $t179 + 8 > $__astroCompiler_N) __oob($t179);
$t180 = $l0 + 20; $t181 = unpack('P', $__astroCompiler_M, $t179)[1]; if ($t180 < 0 || $t180 + 8 > $__astroCompiler_N) __oob($t180);
__st64($__astroCompiler_M, $t180, $t181);
$t182 = $l3 + 12; if ($t182 < 0 || $t182 + 8 > $__astroCompiler_N) __oob($t182);
$t183 = $l0 + 12; $t184 = unpack('P', $__astroCompiler_M, $t182)[1]; if ($t183 < 0 || $t183 + 8 > $__astroCompiler_N) __oob($t183);
__st64($__astroCompiler_M, $t183, $t184);
$t185 = $l3 + 4; if ($t185 < 0 || $t185 + 8 > $__astroCompiler_N) __oob($t185);
$t186 = $l0 + 4; $t187 = unpack('P', $__astroCompiler_M, $t185)[1]; if ($t186 < 0 || $t186 + 8 > $__astroCompiler_N) __oob($t186);
__st64($__astroCompiler_M, $t186, $t187);
break 4;
} while (false);
$l6 = 4294967294;
$t188 = ($l8 === 0);
if ($t188) { break 3; }
do {
$t189 = ($l4 === 0);
if ($t189) { break 1; }
$t190 = $l2 + 228; if ($t190 < 0 || $t190 + 1 > $__astroCompiler_N) __oob($t190);
$t191 = (ord($__astroCompiler_M[$t190])) & 1;
if ($t191) { break 1; }
$t192 = (($l7 | ((int)(($l12 !== 0)))) === 0);
if ($t192) { break 1; }
C7486::f7486($l3, $l2, 10);
do {
$t193 = $l3; if ($t193 < 0 || $t193 + 4 > $__astroCompiler_N) __oob($t193);
$l6 = unpack('V', $__astroCompiler_M, $t193)[1];
$t194 = ($l6 === 4294967294);
if ($t194) { break 1; }
$t195 = $l3 + 28; if ($t195 < 0 || $t195 + 4 > $__astroCompiler_N) __oob($t195);
$t196 = $l0 + 28; $t197 = unpack('V', $__astroCompiler_M, $t195)[1]; if ($t196 < 0 || $t196 + 4 > $__astroCompiler_N) __oob($t196);
$__astroCompiler_M[$t196] = chr($t197 & 255); $__astroCompiler_M[$t196 + 1] = chr(($t197 >> 8) & 255); $__astroCompiler_M[$t196 + 2] = chr(($t197 >> 16) & 255); $__astroCompiler_M[$t196 + 3] = chr(($t197 >> 24) & 255);
$t198 = $l3 + 20; if ($t198 < 0 || $t198 + 8 > $__astroCompiler_N) __oob($t198);
$t199 = $l0 + 20; $t200 = unpack('P', $__astroCompiler_M, $t198)[1]; if ($t199 < 0 || $t199 + 8 > $__astroCompiler_N) __oob($t199);
__st64($__astroCompiler_M, $t199, $t200);
$t201 = $l3 + 12; if ($t201 < 0 || $t201 + 8 > $__astroCompiler_N) __oob($t201);
$t202 = $l0 + 12; $t203 = unpack('P', $__astroCompiler_M, $t201)[1]; if ($t202 < 0 || $t202 + 8 > $__astroCompiler_N) __oob($t202);
__st64($__astroCompiler_M, $t202, $t203);
$t204 = $l3 + 4; if ($t204 < 0 || $t204 + 8 > $__astroCompiler_N) __oob($t204);
$t205 = $l0 + 4; $t206 = unpack('P', $__astroCompiler_M, $t204)[1]; if ($t205 < 0 || $t205 + 8 > $__astroCompiler_N) __oob($t205);
__st64($__astroCompiler_M, $t205, $t206);
break 5;
} while (false);
C8876::f8876($l3, $l2);
$t207 = $l3; if ($t207 < 0 || $t207 + 4 > $__astroCompiler_N) __oob($t207);
$l6 = unpack('V', $__astroCompiler_M, $t207)[1];
$t208 = ($l6 === 4294967294);
if ($t208) { break 1; }
$t209 = $l3 + 28; if ($t209 < 0 || $t209 + 4 > $__astroCompiler_N) __oob($t209);
$t210 = $l0 + 28; $t211 = unpack('V', $__astroCompiler_M, $t209)[1]; if ($t210 < 0 || $t210 + 4 > $__astroCompiler_N) __oob($t210);
$__astroCompiler_M[$t210] = chr($t211 & 255); $__astroCompiler_M[$t210 + 1] = chr(($t211 >> 8) & 255); $__astroCompiler_M[$t210 + 2] = chr(($t211 >> 16) & 255); $__astroCompiler_M[$t210 + 3] = chr(($t211 >> 24) & 255);
$t212 = $l3 + 20; if ($t212 < 0 || $t212 + 8 > $__astroCompiler_N) __oob($t212);
$t213 = $l0 + 20; $t214 = unpack('P', $__astroCompiler_M, $t212)[1]; if ($t213 < 0 || $t213 + 8 > $__astroCompiler_N) __oob($t213);
__st64($__astroCompiler_M, $t213, $t214);
$t215 = $l3 + 12; if ($t215 < 0 || $t215 + 8 > $__astroCompiler_N) __oob($t215);
$t216 = $l0 + 12; $t217 = unpack('P', $__astroCompiler_M, $t215)[1]; if ($t216 < 0 || $t216 + 8 > $__astroCompiler_N) __oob($t216);
__st64($__astroCompiler_M, $t216, $t217);
$t218 = $l3 + 4; if ($t218 < 0 || $t218 + 8 > $__astroCompiler_N) __oob($t218);
$t219 = $l0 + 4; $t220 = unpack('P', $__astroCompiler_M, $t218)[1]; if ($t219 < 0 || $t219 + 8 > $__astroCompiler_N) __oob($t219);
__st64($__astroCompiler_M, $t219, $t220);
break 4;
} while (false);
C74::f74($l3, $l2, ($l1 + 36) & 0xFFFFFFFF, $l1, $l6);
$t221 = $l3; if ($t221 < 0 || $t221 + 4 > $__astroCompiler_N) __oob($t221);
$l6 = unpack('V', $__astroCompiler_M, $t221)[1];
$t222 = ($l6 === 4294967294);
if ($t222) { break 2; }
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
break 3;
} while (false);
C80::f80($l3, ($l1 + 24) & 0xFFFFFFFF, $l2);
$l6 = 4294967294;
do {
$t235 = $l3; if ($t235 < 0 || $t235 + 4 > $__astroCompiler_N) __oob($t235);
$l10 = unpack('V', $__astroCompiler_M, $t235)[1];
$t236 = ($l10 === 4294967294);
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
$l6 = $l10;
break 3;
} while (false);
$t249 = ($l13 === 0);
if ($t249) { break 2; }
$t250 = $l2 + 231; if ($t250 < 0 || $t250 + 1 > $__astroCompiler_N) __oob($t250);
$t251 = $l2 + 231; $t252 = ((ord($__astroCompiler_M[$t250])) + 4294967294) & 0xFFFFFFFF; if ($t251 < 0 || $t251 + 1 > $__astroCompiler_N) __oob($t251);
$__astroCompiler_M[$t251] = chr($t252 & 255);
C8876::f8876($l3, $l2);
do {
$t253 = $l3; if ($t253 < 0 || $t253 + 4 > $__astroCompiler_N) __oob($t253);
$l6 = unpack('V', $__astroCompiler_M, $t253)[1];
$t254 = ($l6 === 4294967294);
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
break 3;
} while (false);
C7486::f7486($l3, $l2, 125);
$t267 = $l3; if ($t267 < 0 || $t267 + 4 > $__astroCompiler_N) __oob($t267);
$l6 = unpack('V', $__astroCompiler_M, $t267)[1];
$t268 = ($l6 === 4294967294);
if ($t268) { break 1; }
$t269 = $l3 + 28; if ($t269 < 0 || $t269 + 4 > $__astroCompiler_N) __oob($t269);
$t270 = $l0 + 28; $t271 = unpack('V', $__astroCompiler_M, $t269)[1]; if ($t270 < 0 || $t270 + 4 > $__astroCompiler_N) __oob($t270);
$__astroCompiler_M[$t270] = chr($t271 & 255); $__astroCompiler_M[$t270 + 1] = chr(($t271 >> 8) & 255); $__astroCompiler_M[$t270 + 2] = chr(($t271 >> 16) & 255); $__astroCompiler_M[$t270 + 3] = chr(($t271 >> 24) & 255);
$t272 = $l3 + 20; if ($t272 < 0 || $t272 + 8 > $__astroCompiler_N) __oob($t272);
$t273 = $l0 + 20; $t274 = unpack('P', $__astroCompiler_M, $t272)[1]; if ($t273 < 0 || $t273 + 8 > $__astroCompiler_N) __oob($t273);
__st64($__astroCompiler_M, $t273, $t274);
$t275 = $l3 + 12; if ($t275 < 0 || $t275 + 8 > $__astroCompiler_N) __oob($t275);
$t276 = $l0 + 12; $t277 = unpack('P', $__astroCompiler_M, $t275)[1]; if ($t276 < 0 || $t276 + 8 > $__astroCompiler_N) __oob($t276);
__st64($__astroCompiler_M, $t276, $t277);
$t278 = $l3 + 4; if ($t278 < 0 || $t278 + 8 > $__astroCompiler_N) __oob($t278);
$t279 = $l0 + 4; $t280 = unpack('P', $__astroCompiler_M, $t278)[1]; if ($t279 < 0 || $t279 + 8 > $__astroCompiler_N) __oob($t279);
__st64($__astroCompiler_M, $t279, $t280);
break 2;
} while (false);
$l6 = 4294967294;
} while (false);
$t281 = $l0; $t282 = $l6; if ($t281 < 0 || $t281 + 4 > $__astroCompiler_N) __oob($t281);
$__astroCompiler_M[$t281] = chr($t282 & 255); $__astroCompiler_M[$t281 + 1] = chr(($t282 >> 8) & 255); $__astroCompiler_M[$t281 + 2] = chr(($t282 >> 16) & 255); $__astroCompiler_M[$t281 + 3] = chr(($t282 >> 24) & 255);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
