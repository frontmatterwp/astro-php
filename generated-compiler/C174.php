<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C174 {
public static function f174($l0, $l1) {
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
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l2 = ($__astroCompiler_G0 - 128) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = ((($l2 + 40) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C321::f321(($l2 + 88) & 0xFFFFFFFF, $l1);
do {
do {
do {
do {
do {
$t0 = $l2 + 88; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
$t2 = $l2 + 104; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l0 + 16; $t4 = unpack('V', $__astroCompiler_M, $t2)[1]; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l2 + 96; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$t6 = $l0 + 8; $t7 = unpack('P', $__astroCompiler_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$t8 = $l2 + 88; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$t9 = $l0; $t10 = unpack('P', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
break 2;
} while (false);
C259::f259(($l2 + 88) & 0xFFFFFFFF);
do {
$t11 = $l1 + 32; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l4 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = ($l4 === 0);
if ($t12) { break 1; }
$t13 = $l1 + 36; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = ($l4 === (unpack('V', $__astroCompiler_M, $t13)[1]));
if ($t14) { break 1; }
$t15 = $l1 + 32; $t16 = ($l4 + 20) & 0xFFFFFFFF; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l1 + 40; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l5 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = $l4 + 4; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l6 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = $l4 + 8; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l7 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = $l2 + 124; $t21 = 0; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l2 + 116; $t23 = 17179869184; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
__st64($__astroCompiler_M, $t22, $t23);
$t24 = $l2 + 108; $t25 = 0; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255);
$t26 = $l2 + 104; $t27 = $l7; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l2 + 100; $t29 = $l6; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l2 + 96; $t31 = 0; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l2 + 92; $t33 = ($l6 + (__mul32($l7, 28))) & 0xFFFFFFFF; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l2 + 88; $t35 = $l6; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C959::f959(($l2 + 40) & 0xFFFFFFFF, ($l2 + 88) & 0xFFFFFFFF);
$t36 = $l2 + 44; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = ((unpack('V', $__astroCompiler_M, $t36)[1]) === 4294967295);
if ($t37) { break 2; }
do {
$t38 = $l2 + 40; if ($t38 < 0 || $t38 + 1 > $__astroCompiler_N) __oob($t38);
$t39 = (((((ord($__astroCompiler_M[$t38])) + 4294967292) & 0xFFFFFFFF) & 255) < 3);
if ($t39) { break 1; }
C927::f927(($l2 + 116) & 0xFFFFFFFF, ($l2 + 40) & 0xFFFFFFFF);
continue 2;
} while (false);
do {
$t40 = $l2 + 124; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l6 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = ($l6 === 0);
if ($t41) { break 1; }
$t42 = $l2 + 120; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l6 = ((unpack('V', $__astroCompiler_M, $t42)[1]) + (($l6 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t43 = ((($l6 + 4294967280) & 0xFFFFFFFF) === 0);
if ($t43) { break 1; }
C731::f731(($l6 + 4294967284) & 0xFFFFFFFF, $l3);
continue 2;
} while (false);
C927::f927(($l2 + 116) & 0xFFFFFFFF, ($l2 + 40) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t44 = $l2 + 116; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
$t45 = $l2 + 16; $t46 = unpack('P', $__astroCompiler_M, $t44)[1]; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
__st64($__astroCompiler_M, $t45, $t46);
$t47 = $l2 + 124; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l8 = unpack('V', $__astroCompiler_M, $t47)[1];
$t48 = $l2 + 24; $t49 = $l8; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l2 + 20; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l9 = unpack('V', $__astroCompiler_M, $t50)[1];
$l10 = ($l8 << (4 & 31)) & 0xFFFFFFFF;
$l11 = ($l9 + $l10) & 0xFFFFFFFF;
$l7 = $l9;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l12 = (int)(($l7 === $l11));
$t51 = $l12;
if ($t51) { break 2; }
$l13 = ($l7 + 16) & 0xFFFFFFFF;
$t52 = $l7 + 12; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l6 = __mul32((unpack('V', $__astroCompiler_M, $t52)[1]), 28);
$t53 = $l7 + 8; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l7 = unpack('V', $__astroCompiler_M, $t53)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t54 = $l6;
if ($t54) { break 1; }
$l7 = $l13;
continue 3;
} while (false);
$l6 = ($l6 + 4294967268) & 0xFFFFFFFF;
$t55 = $l7; if ($t55 < 0 || $t55 + 1 > $__astroCompiler_N) __oob($t55);
$l14 = ord($__astroCompiler_M[$t55]);
$l7 = ($l7 + 28) & 0xFFFFFFFF;
$t56 = ($l14 !== 57);
if ($t56) { continue 1; }
break;
}
break;
}
} while (false);
$l6 = $l9;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t57 = ($l10 === 0);
if ($t57) { break 2; }
$t58 = $l6 + 8; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$l7 = unpack('V', $__astroCompiler_M, $t58)[1];
$t59 = $l2 + 88; $t60 = $l7; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l6 + 12; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$t62 = $l2 + 92; $t63 = ($l7 + (__mul32((unpack('V', $__astroCompiler_M, $t61)[1]), 28))) & 0xFFFFFFFF; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$l10 = ($l10 + 4294967280) & 0xFFFFFFFF;
$l6 = ($l6 + 16) & 0xFFFFFFFF;
$t64 = C669::f669(($l2 + 88) & 0xFFFFFFFF);
$t65 = ($t64 === 0);
if ($t65) { continue 1; }
break;
}
$t66 = $l12;
if ($t66) { break 4; }
} while (false);
$l15 = 0;
$t67 = $l2 + 36; $t68 = 0; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255); $__astroCompiler_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroCompiler_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroCompiler_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l2 + 28; $t70 = 17179869184; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
__st64($__astroCompiler_M, $t69, $t70);
$l16 = 0;
do {
$t71 = ($l8 === 0);
if ($t71) { break 1; }
$l16 = 0;
$t72 = $l9 + 12; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$t73 = ((unpack('V', $__astroCompiler_M, $t72)[1]) !== 1);
if ($t73) { break 1; }
$t74 = C953::f953(($l9 + 4) & 0xFFFFFFFF, 0, 1083232);
$t75 = $t74; if ($t75 < 0 || $t75 + 1 > $__astroCompiler_N) __oob($t75);
$l16 = (int)(((ord($__astroCompiler_M[$t75])) === 57));
} while (false);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l7 = $l15;
do {
do {
$l6 = $l9;
$t76 = ($l6 === $l11);
if ($t76) { break 1; }
$l15 = ($l7 + 1) & 0xFFFFFFFF;
$l9 = ($l6 + 16) & 0xFFFFFFFF;
$t77 = ($l7 === 0);
if ($t77) { break 2; }
do {
$t78 = $l6; if ($t78 < 0 || $t78 + 1 > $__astroCompiler_N) __oob($t78);
$l7 = ord($__astroCompiler_M[$t78]);
$t79 = ($l7 === 255);
if ($t79) { break 1; }
$t80 = $l2 + 88; $t81 = 30; if ($t80 < 0 || $t80 + 1 > $__astroCompiler_N) __oob($t80);
$__astroCompiler_M[$t80] = chr($t81 & 255);
$t82 = $l2 + 89; $t83 = $l7; if ($t82 < 0 || $t82 + 1 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255);
C817::f817(($l2 + 28) & 0xFFFFFFFF, ($l2 + 88) & 0xFFFFFFFF);
} while (false);
$t84 = ($l16 === 0);
if ($t84) { break 2; }
$t85 = $l6; if ($t85 < 0 || $t85 + 1 > $__astroCompiler_N) __oob($t85);
$t86 = ((ord($__astroCompiler_M[$t85])) !== 1);
if ($t86) { break 2; }
$t87 = $l6 + 8; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$l7 = unpack('V', $__astroCompiler_M, $t87)[1];
$t88 = $l6 + 12; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
C179::f179(($l2 + 28) & 0xFFFFFFFF, $l7, ($l7 + (__mul32((unpack('V', $__astroCompiler_M, $t88)[1]), 28))) & 0xFFFFFFFF);
continue 3;
} while (false);
do {
$t89 = $l2 + 36; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$t90 = ((unpack('V', $__astroCompiler_M, $t89)[1]) === 0);
if ($t90) { break 1; }
$t91 = C683::f683(20);
$l6 = $t91;
$t92 = $l2 + 36; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$t93 = $l2 + 48; $t94 = unpack('V', $__astroCompiler_M, $t92)[1]; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255); $__astroCompiler_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroCompiler_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroCompiler_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l2 + 28; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
$t96 = $l2 + 40; $t97 = unpack('P', $__astroCompiler_M, $t95)[1]; if ($t96 < 0 || $t96 + 8 > $__astroCompiler_N) __oob($t96);
__st64($__astroCompiler_M, $t96, $t97);
C682::f682(($l2 + 88) & 0xFFFFFFFF, ($l2 + 40) & 0xFFFFFFFF);
$t98 = $l2 + 104; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$t99 = $l6 + 16; $t100 = unpack('V', $__astroCompiler_M, $t98)[1]; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$__astroCompiler_M[$t99] = chr($t100 & 255); $__astroCompiler_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroCompiler_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroCompiler_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$t101 = $l2 + 96; if ($t101 < 0 || $t101 + 8 > $__astroCompiler_N) __oob($t101);
$t102 = $l6 + 8; $t103 = unpack('P', $__astroCompiler_M, $t101)[1]; if ($t102 < 0 || $t102 + 8 > $__astroCompiler_N) __oob($t102);
__st64($__astroCompiler_M, $t102, $t103);
$t104 = $l2 + 88; if ($t104 < 0 || $t104 + 8 > $__astroCompiler_N) __oob($t104);
$t105 = $l6; $t106 = unpack('P', $__astroCompiler_M, $t104)[1]; if ($t105 < 0 || $t105 + 8 > $__astroCompiler_N) __oob($t105);
__st64($__astroCompiler_M, $t105, $t106);
break 7;
} while (false);
C260::f260(($l2 + 28) & 0xFFFFFFFF);
$l6 = 4;
$l7 = 0;
break 7;
} while (false);
do {
do {
$t107 = $l6 + 12; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$l12 = unpack('V', $__astroCompiler_M, $t107)[1];
$t108 = ($l12 === 0);
if ($t108) { break 1; }
$t109 = $l6 + 8; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$l10 = unpack('V', $__astroCompiler_M, $t109)[1];
$l7 = __mul32($l12, 28);
$l6 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t110 = ($l7 !== $l6);
if ($t110) { break 1; }
$l14 = $l10;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l6 = $l14;
$t111 = ($l7 === 0);
if ($t111) { break 2; }
$l7 = ($l7 + 4294967268) & 0xFFFFFFFF;
$l14 = ($l6 + 28) & 0xFFFFFFFF;
$t112 = $l6; if ($t112 < 0 || $t112 + 1 > $__astroCompiler_N) __oob($t112);
$t113 = ((ord($__astroCompiler_M[$t112])) !== 48);
if ($t113) { continue 1; }
$t114 = $l6 + 4; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
$t115 = ((unpack('V', $__astroCompiler_M, $t114)[1]) !== 2147483703);
if ($t115) { continue 1; }
break;
}
$l17 = 0;
$t116 = $l2 + 68; $t117 = 0; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$__astroCompiler_M[$t116] = chr($t117 & 255); $__astroCompiler_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroCompiler_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroCompiler_M[$t116 + 3] = chr(($t117 >> 24) & 255);
$t118 = $l2 + 60; $t119 = 17179869184; if ($t118 < 0 || $t118 + 8 > $__astroCompiler_N) __oob($t118);
__st64($__astroCompiler_M, $t118, $t119);
$l7 = 0;
$l13 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l14 = __mul32($l7, 28);
$l6 = (0 - $l7) & 0xFFFFFFFF;
$l18 = $l17 ^ 1;
$l8 = (0 - ((($l7 > $l12)) ? $l7 : $l12)) & 0xFFFFFFFF;
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t120 = ($l8 !== $l6);
if ($t120) { break 1; }
$t121 = $l2 + 64; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$l6 = unpack('V', $__astroCompiler_M, $t121)[1];
$t122 = $l2 + 68; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$l7 = unpack('V', $__astroCompiler_M, $t122)[1];
$t123 = C813::f813($l6, $l7);
$t124 = $t123;
if ($t124) { break 4; }
do {
$t125 = $l13 & 1;
if ($t125) { break 1; }
$t126 = $l2 + 68; if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
$t127 = $l2 + 96; $t128 = unpack('V', $__astroCompiler_M, $t126)[1]; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$__astroCompiler_M[$t127] = chr($t128 & 255); $__astroCompiler_M[$t127 + 1] = chr(($t128 >> 8) & 255); $__astroCompiler_M[$t127 + 2] = chr(($t128 >> 16) & 255); $__astroCompiler_M[$t127 + 3] = chr(($t128 >> 24) & 255);
$t129 = $l2 + 60; if ($t129 < 0 || $t129 + 8 > $__astroCompiler_N) __oob($t129);
$t130 = $l2 + 88; $t131 = unpack('P', $__astroCompiler_M, $t129)[1]; if ($t130 < 0 || $t130 + 8 > $__astroCompiler_N) __oob($t130);
__st64($__astroCompiler_M, $t130, $t131);
break 13;
} while (false);
C814::f814(($l2 + 88) & 0xFFFFFFFF, $l5, $l6, $l7);
C260::f260(($l2 + 60) & 0xFFFFFFFF);
break 12;
} while (false);
do {
$l4 = ($l10 + $l14) & 0xFFFFFFFF;
$t132 = $l4; if ($t132 < 0 || $t132 + 1 > $__astroCompiler_N) __oob($t132);
$l7 = ord($__astroCompiler_M[$t132]);
$t133 = ($l7 !== 48);
if ($t133) { break 1; }
$t134 = (($l4 + 4) & 0xFFFFFFFF); if ($t134 < 0 || $t134 + 4 > $__astroCompiler_N) __oob($t134);
$t135 = ((unpack('V', $__astroCompiler_M, $t134)[1]) === 2147483703);
if ($t135) { break 3; }
} while (false);
do {
do {
$l7 = (($l7 > 29)) ? (($l7 + 4294967266) & 0xFFFFFFFF) : 26;
$t136 = ($l7 > 26);
if ($t136) { break 1; }
$t137 = ((1 << (($l7 & 255) & 31)) & 0xFFFFFFFF) & 117436416;
if ($t137) { break 2; }
} while (false);
C720::f720(($l2 + 88) & 0xFFFFFFFF, $l4);
$l14 = ($l14 + 28) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l13 = $l18 | $l13;
C817::f817(($l2 + 60) & 0xFFFFFFFF, ($l2 + 88) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
C720::f720(($l2 + 88) & 0xFFFFFFFF, $l4);
C817::f817(($l2 + 60) & 0xFFFFFFFF, ($l2 + 88) & 0xFFFFFFFF);
$l7 = 1;
break 4;
} while (false);
C240::f240(($l2 + 8) & 0xFFFFFFFF, (1 - $l6) & 0xFFFFFFFF, $l10, $l12, 1084464);
$l18 = 0;
$l19 = (0 - $l6) & 0xFFFFFFFF;
$t138 = $l2 + 12; if ($t138 < 0 || $t138 + 4 > $__astroCompiler_N) __oob($t138);
$l8 = unpack('V', $__astroCompiler_M, $t138)[1];
$l7 = __mul32($l8, 28);
$l20 = $l8 & 1073741823;
$t139 = $l2 + 8; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
$l8 = unpack('V', $__astroCompiler_M, $t139)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t140 = $l7;
if ($t140) { break 1; }
$l18 = $l20;
break 4;
} while (false);
$t141 = $l8; if ($t141 < 0 || $t141 + 1 > $__astroCompiler_N) __oob($t141);
$l17 = ord($__astroCompiler_M[$t141]);
$l17 = ((($l17 > 29)) ? (($l17 + 4294967266) & 0xFFFFFFFF) : 26) & 255;
$t142 = ($l17 > 26);
if ($t142) { break 3; }
$t143 = ((((1 << ($l17 & 31)) & 0xFFFFFFFF) & 117436416) === 0);
if ($t143) { break 3; }
$l7 = ($l7 + 4294967268) & 0xFFFFFFFF;
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$l8 = ($l8 + 28) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t144 = $l2 + 68; if ($t144 < 0 || $t144 + 4 > $__astroCompiler_N) __oob($t144);
$t145 = $l2 + 96; $t146 = unpack('V', $__astroCompiler_M, $t144)[1]; if ($t145 < 0 || $t145 + 4 > $__astroCompiler_N) __oob($t145);
$__astroCompiler_M[$t145] = chr($t146 & 255); $__astroCompiler_M[$t145 + 1] = chr(($t146 >> 8) & 255); $__astroCompiler_M[$t145 + 2] = chr(($t146 >> 16) & 255); $__astroCompiler_M[$t145 + 3] = chr(($t146 >> 24) & 255);
$t147 = $l2 + 60; if ($t147 < 0 || $t147 + 8 > $__astroCompiler_N) __oob($t147);
$t148 = $l2 + 88; $t149 = unpack('P', $__astroCompiler_M, $t147)[1]; if ($t148 < 0 || $t148 + 8 > $__astroCompiler_N) __oob($t148);
__st64($__astroCompiler_M, $t148, $t149);
break 8;
} while (false);
do {
do {
$l8 = ($l18 - $l6) & 0xFFFFFFFF;
$l7 = ($l8 + 1) & 0xFFFFFFFF;
$t150 = ($l7 <= $l19);
if ($t150) { break 1; }
$t151 = ($l7 <= $l12);
if ($t151) { break 2; }
} while (false);
C11770::f11770((1 - $l6) & 0xFFFFFFFF, ($l8 + 1) & 0xFFFFFFFF, $l12, 1084480);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t152 = (($l4 + 8) & 0xFFFFFFFF); if ($t152 < 0 || $t152 + 4 > $__astroCompiler_N) __oob($t152);
C948::f948(($l2 + 116) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t152)[1]);
$l17 = ($l4 + 28) & 0xFFFFFFFF;
do {
do {
do {
$t153 = $l2 + 124; if ($t153 < 0 || $t153 + 4 > $__astroCompiler_N) __oob($t153);
$l19 = unpack('V', $__astroCompiler_M, $t153)[1];
$t154 = ($l19 === 0);
if ($t154) { break 1; }
$t155 = $l2 + 120; if ($t155 < 0 || $t155 + 4 > $__astroCompiler_N) __oob($t155);
$l20 = unpack('V', $__astroCompiler_M, $t155)[1];
$t156 = $l20; if ($t156 < 0 || $t156 + 1 > $__astroCompiler_N) __oob($t156);
$t157 = ((ord($__astroCompiler_M[$t156])) !== 35);
if ($t157) { break 1; }
do {
$t158 = $l18;
if ($t158) { break 1; }
$t159 = ($l19 === 1);
if ($t159) { break 2; }
} while (false);
C240::f240($l2, 1, $l20, $l19, 1084448);
$t160 = $l2 + 4; if ($t160 < 0 || $t160 + 4 > $__astroCompiler_N) __oob($t160);
$l7 = __mul32((unpack('V', $__astroCompiler_M, $t160)[1]), 28);
$t161 = $l2; if ($t161 < 0 || $t161 + 4 > $__astroCompiler_N) __oob($t161);
$l4 = unpack('V', $__astroCompiler_M, $t161)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t162 = ($l7 === 0);
if ($t162) { break 3; }
$t163 = $l4; if ($t163 < 0 || $t163 + 1 > $__astroCompiler_N) __oob($t163);
$l8 = ord($__astroCompiler_M[$t163]);
$l8 = ((($l8 > 29)) ? (($l8 + 4294967266) & 0xFFFFFFFF) : 26) & 255;
$t164 = ($l8 > 26);
if ($t164) { break 2; }
$t165 = ((((1 << ($l8 & 31)) & 0xFFFFFFFF) & 117436416) === 0);
if ($t165) { break 2; }
$l7 = ($l7 + 4294967268) & 0xFFFFFFFF;
$l4 = ($l4 + 28) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t166 = $l2 + 124; if ($t166 < 0 || $t166 + 4 > $__astroCompiler_N) __oob($t166);
$t167 = $l2 + 96; $t168 = unpack('V', $__astroCompiler_M, $t166)[1]; if ($t167 < 0 || $t167 + 4 > $__astroCompiler_N) __oob($t167);
$__astroCompiler_M[$t167] = chr($t168 & 255); $__astroCompiler_M[$t167 + 1] = chr(($t168 >> 8) & 255); $__astroCompiler_M[$t167 + 2] = chr(($t168 >> 16) & 255); $__astroCompiler_M[$t167 + 3] = chr(($t168 >> 24) & 255);
$t169 = $l2 + 116; if ($t169 < 0 || $t169 + 8 > $__astroCompiler_N) __oob($t169);
$t170 = $l2 + 88; $t171 = unpack('P', $__astroCompiler_M, $t169)[1]; if ($t170 < 0 || $t170 + 8 > $__astroCompiler_N) __oob($t170);
__st64($__astroCompiler_M, $t170, $t171);
C179::f179(($l2 + 88) & 0xFFFFFFFF, $l17, ((((($l10 + (__mul32($l18, 28))) & 0xFFFFFFFF) + $l14) & 0xFFFFFFFF) + 28) & 0xFFFFFFFF);
$t172 = $l2 + 96; if ($t172 < 0 || $t172 + 4 > $__astroCompiler_N) __oob($t172);
$t173 = $l2 + 80; $t174 = unpack('V', $__astroCompiler_M, $t172)[1]; if ($t173 < 0 || $t173 + 4 > $__astroCompiler_N) __oob($t173);
$__astroCompiler_M[$t173] = chr($t174 & 255); $__astroCompiler_M[$t173 + 1] = chr(($t174 >> 8) & 255); $__astroCompiler_M[$t173 + 2] = chr(($t174 >> 16) & 255); $__astroCompiler_M[$t173 + 3] = chr(($t174 >> 24) & 255);
$t175 = $l2 + 88; if ($t175 < 0 || $t175 + 8 > $__astroCompiler_N) __oob($t175);
$t176 = $l2 + 72; $t177 = unpack('P', $__astroCompiler_M, $t175)[1]; if ($t176 < 0 || $t176 + 8 > $__astroCompiler_N) __oob($t176);
__st64($__astroCompiler_M, $t176, $t177);
break 2;
} while (false);
$t178 = C683::f683(28);
$l7 = $t178;
$t179 = $l7 + 8; $t180 = 1084496; if ($t179 < 0 || $t179 + 4 > $__astroCompiler_N) __oob($t179);
$__astroCompiler_M[$t179] = chr($t180 & 255); $__astroCompiler_M[$t179 + 1] = chr(($t180 >> 8) & 255); $__astroCompiler_M[$t179 + 2] = chr(($t180 >> 16) & 255); $__astroCompiler_M[$t179 + 3] = chr(($t180 >> 24) & 255);
$t181 = $l7 + 4; $t182 = 2147483705; if ($t181 < 0 || $t181 + 4 > $__astroCompiler_N) __oob($t181);
$__astroCompiler_M[$t181] = chr($t182 & 255); $__astroCompiler_M[$t181 + 1] = chr(($t182 >> 8) & 255); $__astroCompiler_M[$t181 + 2] = chr(($t182 >> 16) & 255); $__astroCompiler_M[$t181 + 3] = chr(($t182 >> 24) & 255);
$t183 = $l7; $t184 = 48; if ($t183 < 0 || $t183 + 1 > $__astroCompiler_N) __oob($t183);
$__astroCompiler_M[$t183] = chr($t184 & 255);
$t185 = $l7 + 12; $t186 = 30; if ($t185 < 0 || $t185 + 4 > $__astroCompiler_N) __oob($t185);
$__astroCompiler_M[$t185] = chr($t186 & 255); $__astroCompiler_M[$t185 + 1] = chr(($t186 >> 8) & 255); $__astroCompiler_M[$t185 + 2] = chr(($t186 >> 16) & 255); $__astroCompiler_M[$t185 + 3] = chr(($t186 >> 24) & 255);
$t187 = $l2 + 48; $t188 = 1; if ($t187 < 0 || $t187 + 4 > $__astroCompiler_N) __oob($t187);
$__astroCompiler_M[$t187] = chr($t188 & 255); $__astroCompiler_M[$t187 + 1] = chr(($t188 >> 8) & 255); $__astroCompiler_M[$t187 + 2] = chr(($t188 >> 16) & 255); $__astroCompiler_M[$t187 + 3] = chr(($t188 >> 24) & 255);
$t189 = $l2 + 44; $t190 = $l7; if ($t189 < 0 || $t189 + 4 > $__astroCompiler_N) __oob($t189);
$__astroCompiler_M[$t189] = chr($t190 & 255); $__astroCompiler_M[$t189 + 1] = chr(($t190 >> 8) & 255); $__astroCompiler_M[$t189 + 2] = chr(($t190 >> 16) & 255); $__astroCompiler_M[$t189 + 3] = chr(($t190 >> 24) & 255);
$t191 = $l2 + 40; $t192 = 1; if ($t191 < 0 || $t191 + 4 > $__astroCompiler_N) __oob($t191);
$__astroCompiler_M[$t191] = chr($t192 & 255); $__astroCompiler_M[$t191 + 1] = chr(($t192 >> 8) & 255); $__astroCompiler_M[$t191 + 2] = chr(($t192 >> 16) & 255); $__astroCompiler_M[$t191 + 3] = chr(($t192 >> 24) & 255);
$t193 = $l2 + 116; if ($t193 < 0 || $t193 + 4 > $__astroCompiler_N) __oob($t193);
$l7 = unpack('V', $__astroCompiler_M, $t193)[1];
$t194 = $l2 + 104; $t195 = 1; if ($t194 < 0 || $t194 + 4 > $__astroCompiler_N) __oob($t194);
$__astroCompiler_M[$t194] = chr($t195 & 255); $__astroCompiler_M[$t194 + 1] = chr(($t195 >> 8) & 255); $__astroCompiler_M[$t194 + 2] = chr(($t195 >> 16) & 255); $__astroCompiler_M[$t194 + 3] = chr(($t195 >> 24) & 255);
$t196 = $l2 + 100; $t197 = ($l20 + (__mul32($l19, 28))) & 0xFFFFFFFF; if ($t196 < 0 || $t196 + 4 > $__astroCompiler_N) __oob($t196);
$__astroCompiler_M[$t196] = chr($t197 & 255); $__astroCompiler_M[$t196 + 1] = chr(($t197 >> 8) & 255); $__astroCompiler_M[$t196 + 2] = chr(($t197 >> 16) & 255); $__astroCompiler_M[$t196 + 3] = chr(($t197 >> 24) & 255);
$t198 = $l2 + 96; $t199 = $l7; if ($t198 < 0 || $t198 + 4 > $__astroCompiler_N) __oob($t198);
$__astroCompiler_M[$t198] = chr($t199 & 255); $__astroCompiler_M[$t198 + 1] = chr(($t199 >> 8) & 255); $__astroCompiler_M[$t198 + 2] = chr(($t199 >> 16) & 255); $__astroCompiler_M[$t198 + 3] = chr(($t199 >> 24) & 255);
$t200 = $l2 + 92; $t201 = $l20; if ($t200 < 0 || $t200 + 4 > $__astroCompiler_N) __oob($t200);
$__astroCompiler_M[$t200] = chr($t201 & 255); $__astroCompiler_M[$t200 + 1] = chr(($t201 >> 8) & 255); $__astroCompiler_M[$t200 + 2] = chr(($t201 >> 16) & 255); $__astroCompiler_M[$t200 + 3] = chr(($t201 >> 24) & 255);
$t202 = $l2 + 88; $t203 = $l20; if ($t202 < 0 || $t202 + 4 > $__astroCompiler_N) __oob($t202);
$__astroCompiler_M[$t202] = chr($t203 & 255); $__astroCompiler_M[$t202 + 1] = chr(($t203 >> 8) & 255); $__astroCompiler_M[$t202 + 2] = chr(($t203 >> 16) & 255); $__astroCompiler_M[$t202 + 3] = chr(($t203 >> 24) & 255);
C181::f181(($l2 + 40) & 0xFFFFFFFF, ($l2 + 88) & 0xFFFFFFFF);
C179::f179(($l2 + 40) & 0xFFFFFFFF, $l17, ((((($l10 + (__mul32($l18, 28))) & 0xFFFFFFFF) + $l14) & 0xFFFFFFFF) + 28) & 0xFFFFFFFF);
$t204 = $l2 + 48; if ($t204 < 0 || $t204 + 4 > $__astroCompiler_N) __oob($t204);
$t205 = $l2 + 80; $t206 = unpack('V', $__astroCompiler_M, $t204)[1]; if ($t205 < 0 || $t205 + 4 > $__astroCompiler_N) __oob($t205);
$__astroCompiler_M[$t205] = chr($t206 & 255); $__astroCompiler_M[$t205 + 1] = chr(($t206 >> 8) & 255); $__astroCompiler_M[$t205 + 2] = chr(($t206 >> 16) & 255); $__astroCompiler_M[$t205 + 3] = chr(($t206 >> 24) & 255);
$t207 = $l2 + 40; if ($t207 < 0 || $t207 + 8 > $__astroCompiler_N) __oob($t207);
$t208 = $l2 + 72; $t209 = unpack('P', $__astroCompiler_M, $t207)[1]; if ($t208 < 0 || $t208 + 8 > $__astroCompiler_N) __oob($t208);
__st64($__astroCompiler_M, $t208, $t209);
} while (false);
$l17 = 1;
$l7 = ($l18 + 1) & 0xFFFFFFFF;
C731::f731(($l2 + 60) & 0xFFFFFFFF, ($l2 + 72) & 0xFFFFFFFF);
} while (false);
$l7 = ($l7 - $l6) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t210 = ($l12 !== 1);
if ($t210) { break 1; }
$t211 = $l10; if ($t211 < 0 || $t211 + 1 > $__astroCompiler_N) __oob($t211);
$t212 = ((ord($__astroCompiler_M[$t211])) !== 43);
if ($t212) { break 1; }
C766::f766(($l2 + 88) & 0xFFFFFFFF, $l10, 1);
break 5;
} while (false);
do {
$t213 = C813::f813($l10, $l12);
$t214 = $t213;
if ($t214) { break 1; }
C814::f814(($l2 + 88) & 0xFFFFFFFF, $l5, $l10, $l12);
break 5;
} while (false);
C766::f766(($l2 + 88) & 0xFFFFFFFF, $l10, $l12);
break 4;
} while (false);
$l14 = ($l10 + $l6) & 0xFFFFFFFF;
$l6 = ($l6 + 28) & 0xFFFFFFFF;
$t215 = $l14; if ($t215 < 0 || $t215 + 1 > $__astroCompiler_N) __oob($t215);
$t216 = ((ord($__astroCompiler_M[$t215])) !== 57);
if ($t216) { continue 1; }
break;
}
C766::f766(($l2 + 88) & 0xFFFFFFFF, $l10, $l12);
break 2;
} while (false);
$t217 = $l2 + 96; $t218 = 0; if ($t217 < 0 || $t217 + 4 > $__astroCompiler_N) __oob($t217);
$__astroCompiler_M[$t217] = chr($t218 & 255); $__astroCompiler_M[$t217 + 1] = chr(($t218 >> 8) & 255); $__astroCompiler_M[$t217 + 2] = chr(($t218 >> 16) & 255); $__astroCompiler_M[$t217 + 3] = chr(($t218 >> 24) & 255);
$t219 = $l2 + 88; $t220 = 17179869184; if ($t219 < 0 || $t219 + 8 > $__astroCompiler_N) __oob($t219);
__st64($__astroCompiler_M, $t219, $t220);
} while (false);
C731::f731(($l2 + 28) & 0xFFFFFFFF, ($l2 + 88) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C321::f321($l0, ($l1 + 16) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l2 + 128) & 0xFFFFFFFF;
return;
} while (false);
$t221 = C683::f683(20);
$l6 = $t221;
C955::f955(($l2 + 88) & 0xFFFFFFFF, $l4);
$t222 = $l2 + 104; if ($t222 < 0 || $t222 + 4 > $__astroCompiler_N) __oob($t222);
$t223 = $l6 + 16; $t224 = unpack('V', $__astroCompiler_M, $t222)[1]; if ($t223 < 0 || $t223 + 4 > $__astroCompiler_N) __oob($t223);
$__astroCompiler_M[$t223] = chr($t224 & 255); $__astroCompiler_M[$t223 + 1] = chr(($t224 >> 8) & 255); $__astroCompiler_M[$t223 + 2] = chr(($t224 >> 16) & 255); $__astroCompiler_M[$t223 + 3] = chr(($t224 >> 24) & 255);
$t225 = $l2 + 96; if ($t225 < 0 || $t225 + 8 > $__astroCompiler_N) __oob($t225);
$t226 = $l6 + 8; $t227 = unpack('P', $__astroCompiler_M, $t225)[1]; if ($t226 < 0 || $t226 + 8 > $__astroCompiler_N) __oob($t226);
__st64($__astroCompiler_M, $t226, $t227);
$t228 = $l2 + 88; if ($t228 < 0 || $t228 + 8 > $__astroCompiler_N) __oob($t228);
$t229 = $l6; $t230 = unpack('P', $__astroCompiler_M, $t228)[1]; if ($t229 < 0 || $t229 + 8 > $__astroCompiler_N) __oob($t229);
__st64($__astroCompiler_M, $t229, $t230);
} while (false);
$l7 = 1;
} while (false);
C993::f993(($l2 + 16) & 0xFFFFFFFF);
C292::f292(($l2 + 16) & 0xFFFFFFFF);
C265::f265($l1);
$t231 = $l1 + 12; $t232 = ($l6 + (__mul32($l7, 20))) & 0xFFFFFFFF; if ($t231 < 0 || $t231 + 4 > $__astroCompiler_N) __oob($t231);
$__astroCompiler_M[$t231] = chr($t232 & 255); $__astroCompiler_M[$t231 + 1] = chr(($t232 >> 8) & 255); $__astroCompiler_M[$t231 + 2] = chr(($t232 >> 16) & 255); $__astroCompiler_M[$t231 + 3] = chr(($t232 >> 24) & 255);
$t233 = $l1 + 8; $t234 = $l7; if ($t233 < 0 || $t233 + 4 > $__astroCompiler_N) __oob($t233);
$__astroCompiler_M[$t233] = chr($t234 & 255); $__astroCompiler_M[$t233 + 1] = chr(($t234 >> 8) & 255); $__astroCompiler_M[$t233 + 2] = chr(($t234 >> 16) & 255); $__astroCompiler_M[$t233 + 3] = chr(($t234 >> 24) & 255);
$t235 = $l1 + 4; $t236 = $l6; if ($t235 < 0 || $t235 + 4 > $__astroCompiler_N) __oob($t235);
$__astroCompiler_M[$t235] = chr($t236 & 255); $__astroCompiler_M[$t235 + 1] = chr(($t236 >> 8) & 255); $__astroCompiler_M[$t235 + 2] = chr(($t236 >> 16) & 255); $__astroCompiler_M[$t235 + 3] = chr(($t236 >> 24) & 255);
$t237 = $l1; $t238 = $l6; if ($t237 < 0 || $t237 + 4 > $__astroCompiler_N) __oob($t237);
$__astroCompiler_M[$t237] = chr($t238 & 255); $__astroCompiler_M[$t237 + 1] = chr(($t238 >> 8) & 255); $__astroCompiler_M[$t237 + 2] = chr(($t238 >> 16) & 255); $__astroCompiler_M[$t237 + 3] = chr(($t238 >> 24) & 255);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
