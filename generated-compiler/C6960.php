<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6960 {
public static function f6960($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l2 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 24; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
do {
do {
$t1 = C6945::f6945($l1, 40, 63);
$t2 = ($t1 === 0);
if ($t2) { break 1; }
C6937::f6937(($l2 + 24) & 0xFFFFFFFF, $l1);
do {
do {
$t3 = $l2 + 24; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = ((unpack('V', $__astroCompiler_M, $t3)[1]) !== 1);
if ($t4) { break 1; }
$t5 = $l2 + 28; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ((unpack('V', $__astroCompiler_M, $t5)[1]) !== 58);
if ($t6) { break 1; }
$l4 = 0;
break 2;
} while (false);
$t7 = $l1 + 24; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l5 = unpack('V', $__astroCompiler_M, $t7)[1];
$l4 = 0;
$l6 = 0;
do {
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C6937::f6937(($l2 + 16) & 0xFFFFFFFF, $l1);
do {
$t8 = $l2 + 16; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = ((unpack('V', $__astroCompiler_M, $t8)[1]) !== 1);
if ($t9) { break 1; }
$t10 = $l2 + 20; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l7 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = ((((int)(($l7 === 58))) | ((int)(($l7 === 45)))) === 0);
if ($t11) { break 1; }
$t12 = C6920::f6920($l1, 45);
$t13 = ($t12 === 0);
if ($t13) { break 3; }
$l7 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C6937::f6937(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
$t14 = $l2 + 8; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = ((unpack('V', $__astroCompiler_M, $t14)[1]) !== 1);
if ($t15) { break 1; }
$t16 = $l2 + 12; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = ((unpack('V', $__astroCompiler_M, $t16)[1]) !== 58);
if ($t17) { break 1; }
$t18 = $l6 & 1;
if ($t18) { break 6; }
break 7;
} while (false);
do {
do {
do {
$t19 = C6920::f6920($l1, 105);
$t20 = $t19;
if ($t20) { break 1; }
$t21 = C6920::f6920($l1, 109);
$t22 = $t21;
if ($t22) { break 2; }
do {
$t23 = C6920::f6920($l1, 115);
$t24 = $t23;
if ($t24) { break 1; }
$t25 = $l1 + 56; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l4 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l1 + 24; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = C6973::f6973(($l4 + $l5) & 0xFFFFFFFF, ($l4 + (unpack('V', $__astroCompiler_M, $t26)[1])) & 0xFFFFFFFF);
$l1 = $t27;
break 11;
} while (false);
$l8 = 4;
$l9 = ($l7 & 4) >> (2 & 31);
break 3;
} while (false);
$l8 = 1;
$l9 = $l7;
break 2;
} while (false);
$l8 = 2;
$l9 = ($l7 & 2) >> (1 & 31);
} while (false);
$l7 = $l8 | $l7;
$l6 = $l9 | $l6;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$t28 = C6920::f6920($l1, 105);
$t29 = $t28;
if ($t29) { break 1; }
$t30 = C6920::f6920($l1, 109);
$t31 = $t30;
if ($t31) { break 2; }
do {
$t32 = C6920::f6920($l1, 115);
$t33 = $t32;
if ($t33) { break 1; }
$t34 = $l1 + 56; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l4 = unpack('V', $__astroCompiler_M, $t34)[1];
$t35 = $l1 + 24; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$t36 = C6973::f6973(($l4 + $l5) & 0xFFFFFFFF, ($l4 + (unpack('V', $__astroCompiler_M, $t35)[1])) & 0xFFFFFFFF);
$l1 = $t36;
break 9;
} while (false);
$l7 = 4;
$l9 = ($l4 & 4) >> (2 & 31);
break 3;
} while (false);
$l7 = 1;
$l9 = $l4;
break 2;
} while (false);
$l7 = 2;
$l9 = ($l4 & 2) >> (1 & 31);
} while (false);
$l4 = $l7 | $l4;
$l6 = $l9 | $l6;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = 0;
$t37 = (($l6 & 1) === 0);
if ($t37) { break 2; }
} while (false);
$t38 = $l1 + 56; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l4 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = $l1 + 24; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l1 = unpack('V', $__astroCompiler_M, $t39)[1];
$t40 = $l2 + 76; $t41 = 10; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l2 + 72; $t43 = 1161884; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
C6940::f6940(($l2 + 32) & 0xFFFFFFFF, 1073748, ($l2 + 72) & 0xFFFFFFFF);
$t44 = C6881::f6881(($l2 + 32) & 0xFFFFFFFF);
$t45 = C6877::f6877($t44, ($l4 + $l5) & 0xFFFFFFFF, ($l4 + $l1) & 0xFFFFFFFF);
$t46 = C6882::f6882($t45, 1162168, 34);
$l1 = $t46;
break 2;
} while (false);
do {
$t47 = ((($l4 | $l7) & 255) === 0);
if ($t47) { break 1; }
$l6 = 4294967293;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t48 = ($l6 === 0);
if ($t48) { break 4; }
$l9 = ($l6 + 1161523) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$t49 = $l9; if ($t49 < 0 || $t49 + 1 > $__astroCompiler_N) __oob($t49);
$l9 = ord($__astroCompiler_M[$t49]);
$t50 = (($l9 & $l4) !== $l9);
if ($t50) { continue 1; }
$t51 = (($l9 & $l7) !== $l9);
if ($t51) { continue 1; }
break;
}
$t52 = $l1 + 56; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l4 = unpack('V', $__astroCompiler_M, $t52)[1];
$t53 = $l1 + 24; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l1 = unpack('V', $__astroCompiler_M, $t53)[1];
$t54 = $l2 + 76; $t55 = 10; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l2 + 72; $t57 = 1161884; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
C6940::f6940(($l2 + 32) & 0xFFFFFFFF, 1051268, ($l2 + 72) & 0xFFFFFFFF);
$t58 = C6881::f6881(($l2 + 32) & 0xFFFFFFFF);
$t59 = C6877::f6877($t58, ($l4 + $l5) & 0xFFFFFFFF, ($l4 + $l1) & 0xFFFFFFFF);
$t60 = C6882::f6882($t59, 1162051, 46);
$l1 = $t60;
break 2;
} while (false);
$t61 = $l1 + 56; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$l4 = unpack('V', $__astroCompiler_M, $t61)[1];
$t62 = $l1 + 24; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$l1 = unpack('V', $__astroCompiler_M, $t62)[1];
$t63 = $l2 + 76; $t64 = 10; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255); $__astroCompiler_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroCompiler_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroCompiler_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l2 + 72; $t66 = 1161884; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255); $__astroCompiler_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroCompiler_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroCompiler_M[$t65 + 3] = chr(($t66 >> 24) & 255);
C6940::f6940(($l2 + 32) & 0xFFFFFFFF, 1051228, ($l2 + 72) & 0xFFFFFFFF);
$t67 = C6881::f6881(($l2 + 32) & 0xFFFFFFFF);
$t68 = C6877::f6877($t67, ($l4 + $l5) & 0xFFFFFFFF, ($l4 + $l1) & 0xFFFFFFFF);
$t69 = C6882::f6882($t68, 1161894, 55);
$l1 = $t69;
} while (false);
$t70 = $l0 + 8; $t71 = 4294967295; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l0; $t73 = $l1; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255); $__astroCompiler_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroCompiler_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroCompiler_M[$t72 + 3] = chr(($t73 >> 24) & 255);
break 5;
} while (false);
$t74 = $l1 + 56; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$t75 = ($l4 & 255) << (32 & 63);
$l4 = unpack('V', $__astroCompiler_M, $t74)[1];
$t76 = $l1 + 24; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$l11 = ($t75 | ((($l4 + (unpack('V', $__astroCompiler_M, $t76)[1])) & 0xFFFFFFFF))) | (($l7 & 255) << (40 & 63));
$l6 = ($l4 + $l5) & 0xFFFFFFFF;
$l4 = 1;
} while (false);
$t77 = C6920::f6920($l1, 58);
$t78 = ($t77 === 0);
if ($t78) { break 1; }
C6948::f6948(($l2 + 32) & 0xFFFFFFFF, $l1);
$t79 = $l2 + 32; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$l7 = unpack('V', $__astroCompiler_M, $t79)[1];
$t80 = $l2 + 40; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$l9 = unpack('V', $__astroCompiler_M, $t80)[1];
$t81 = $l9;
if ($t81) { break 2; }
$t82 = $l0 + 8; $t83 = 4294967295; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255); $__astroCompiler_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroCompiler_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroCompiler_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l0; $t85 = $l7; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255); $__astroCompiler_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroCompiler_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroCompiler_M[$t84 + 3] = chr(($t85 >> 24) & 255);
break 3;
} while (false);
$t86 = $l0 + 8; $t87 = 2; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$__astroCompiler_M[$t86] = chr($t87 & 255); $__astroCompiler_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroCompiler_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroCompiler_M[$t86 + 3] = chr(($t87 >> 24) & 255);
break 2;
} while (false);
$t88 = $l2 + 44; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
$t89 = $l2 + 56; $t90 = unpack('P', $__astroCompiler_M, $t88)[1]; if ($t89 < 0 || $t89 + 8 > $__astroCompiler_N) __oob($t89);
__st64($__astroCompiler_M, $t89, $t90);
$t91 = $l2 + 52; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$t92 = $l2 + 64; $t93 = unpack('V', $__astroCompiler_M, $t91)[1]; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$__astroCompiler_M[$t92] = chr($t93 & 255); $__astroCompiler_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroCompiler_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroCompiler_M[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l2 + 36; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$l10 = unpack('V', $__astroCompiler_M, $t94)[1];
$t95 = C6920::f6920($l1, 41);
$l8 = $t95;
$t96 = $l1 + 56; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$l5 = unpack('V', $__astroCompiler_M, $t96)[1];
$t97 = $l1 + 24; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$l1 = ($l5 + (unpack('V', $__astroCompiler_M, $t97)[1])) & 0xFFFFFFFF;
$l3 = ($l5 + $l3) & 0xFFFFFFFF;
do {
$t98 = $l8;
if ($t98) { break 1; }
$t99 = C6949::f6949($l3, $l1, 1161571, 12);
$l1 = $t99;
$t100 = $l0 + 8; $t101 = 4294967295; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$__astroCompiler_M[$t100] = chr($t101 & 255); $__astroCompiler_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroCompiler_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroCompiler_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l0; $t103 = $l1; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255); $__astroCompiler_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroCompiler_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroCompiler_M[$t102 + 3] = chr(($t103 >> 24) & 255);
break 2;
} while (false);
$t104 = $l2 + 64; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$t105 = $l0 + 44; $t106 = unpack('V', $__astroCompiler_M, $t104)[1]; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$__astroCompiler_M[$t105] = chr($t106 & 255); $__astroCompiler_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroCompiler_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroCompiler_M[$t105 + 3] = chr(($t106 >> 24) & 255);
$t107 = $l2 + 56; if ($t107 < 0 || $t107 + 8 > $__astroCompiler_N) __oob($t107);
$t108 = $l0 + 36; $t109 = unpack('P', $__astroCompiler_M, $t107)[1]; if ($t108 < 0 || $t108 + 8 > $__astroCompiler_N) __oob($t108);
__st64($__astroCompiler_M, $t108, $t109);
$t110 = $l0 + 32; $t111 = $l9; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$__astroCompiler_M[$t110] = chr($t111 & 255); $__astroCompiler_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroCompiler_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroCompiler_M[$t110 + 3] = chr(($t111 >> 24) & 255);
$t112 = $l0 + 28; $t113 = $l10; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$__astroCompiler_M[$t112] = chr($t113 & 255); $__astroCompiler_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroCompiler_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroCompiler_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l0 + 24; $t115 = $l7; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
$__astroCompiler_M[$t114] = chr($t115 & 255); $__astroCompiler_M[$t114 + 1] = chr(($t115 >> 8) & 255); $__astroCompiler_M[$t114 + 2] = chr(($t115 >> 16) & 255); $__astroCompiler_M[$t114 + 3] = chr(($t115 >> 24) & 255);
$t116 = $l0 + 16; $t117 = $l11; if ($t116 < 0 || $t116 + 8 > $__astroCompiler_N) __oob($t116);
__st64($__astroCompiler_M, $t116, $t117);
$t118 = $l0 + 12; $t119 = $l6; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$__astroCompiler_M[$t118] = chr($t119 & 255); $__astroCompiler_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroCompiler_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroCompiler_M[$t118 + 3] = chr(($t119 >> 24) & 255);
$t120 = $l0 + 8; $t121 = $l4; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$__astroCompiler_M[$t120] = chr($t121 & 255); $__astroCompiler_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroCompiler_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroCompiler_M[$t120 + 3] = chr(($t121 >> 24) & 255);
$t122 = $l0 + 4; $t123 = $l1; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$__astroCompiler_M[$t122] = chr($t123 & 255); $__astroCompiler_M[$t122 + 1] = chr(($t123 >> 8) & 255); $__astroCompiler_M[$t122 + 2] = chr(($t123 >> 16) & 255); $__astroCompiler_M[$t122 + 3] = chr(($t123 >> 24) & 255);
$t124 = $l0; $t125 = $l3; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$__astroCompiler_M[$t124] = chr($t125 & 255); $__astroCompiler_M[$t124 + 1] = chr(($t125 >> 8) & 255); $__astroCompiler_M[$t124 + 2] = chr(($t125 >> 16) & 255); $__astroCompiler_M[$t124 + 3] = chr(($t125 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
