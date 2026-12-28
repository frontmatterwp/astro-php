<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C954 {
public static function f954($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l4 = ($__astroCompiler_G0 - 176) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
C56::f56(($l4 + 16) & 0xFFFFFFFF, $l2, 4, 20);
$t0 = $l4 + 36; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 16; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
$t3 = $l4 + 28; $t4 = unpack('P', $__astroCompiler_M, $t2)[1]; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
__st64($__astroCompiler_M, $t3, $t4);
$l5 = ($l1 + (__mul32($l2, 20))) & 0xFFFFFFFF;
$l6 = ((($l4 + 76) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t5 = ($l1 === $l5);
if ($t5) { break 1; }
$l7 = ($l1 + 20) & 0xFFFFFFFF;
do {
$t6 = C668::f668($l1);
$t7 = $t6;
if ($t7) { break 1; }
C955::f955(($l4 + 144) & 0xFFFFFFFF, $l1);
C926::f926(($l4 + 28) & 0xFFFFFFFF, ($l4 + 144) & 0xFFFFFFFF);
$l1 = $l7;
continue 4;
} while (false);
C948::f948(($l4 + 96) & 0xFFFFFFFF, $l1);
$t8 = $l4 + 104; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l2 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l4 + 100; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l1 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l4 + 96; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l4 + 152; $t12 = unpack('V', $__astroCompiler_M, $t10)[1]; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l4 + 148; $t14 = $l1; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4 + 144; $t16 = $l1; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l4 + 156; $t18 = ($l1 + (__mul32($l2, 28))) & 0xFFFFFFFF; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
C319::f319(($l4 + 108) & 0xFFFFFFFF, ($l4 + 144) & 0xFFFFFFFF);
$t19 = C683::f683(12);
$l1 = $t19;
$t20 = $l1 + 8; $t21 = 0; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l1; $t23 = 17179869184; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
__st64($__astroCompiler_M, $t22, $t23);
$t24 = $l4 + 128; $t25 = 1; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l4 + 124; $t27 = $l1; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l4 + 120; $t29 = 1; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l4 + 108; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l8 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = $l4 + 112; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l1 = unpack('V', $__astroCompiler_M, $t31)[1];
$t32 = $l4 + 116; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l2 = ($l1 + (__mul32((unpack('V', $__astroCompiler_M, $t32)[1]), 12))) & 0xFFFFFFFF;
$t33 = $l4 + 88; $t34 = $l2; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l4 + 84; $t36 = $l8; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l4 + 80; $t38 = $l1; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l4 + 76; $t40 = $l1; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t41 = ($l1 === $l2);
if ($t41) { break 3; }
$t42 = $l4 + 80; $t43 = ($l1 + 12) & 0xFFFFFFFF; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l1; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l2 = unpack('V', $__astroCompiler_M, $t44)[1];
$t45 = ($l2 === 4294967295);
if ($t45) { break 3; }
$t46 = $l1 + 4; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
$l12 = unpack('P', $__astroCompiler_M, $t46)[1];
$t47 = $l4 + 136; $t48 = $l12; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
__st64($__astroCompiler_M, $t47, $t48);
$t49 = $l4 + 132; $t50 = $l2; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l4 + 128; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
C56::f56(($l4 + 8) & 0xFFFFFFFF, __mul32((unpack('V', $__astroCompiler_M, $t51)[1]), (((__shru64($l12, 32)) & 0xFFFFFFFF))), 4, 12);
$t52 = $l4 + 48; $t53 = 0; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l4 + 8; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
$t55 = $l4 + 40; $t56 = unpack('P', $__astroCompiler_M, $t54)[1]; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
__st64($__astroCompiler_M, $t55, $t56);
$t57 = $l4 + 124; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$l9 = unpack('V', $__astroCompiler_M, $t57)[1];
$t58 = $l4 + 128; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$l10 = ($l9 + (__mul32((unpack('V', $__astroCompiler_M, $t58)[1]), 12))) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t59 = ($l9 === $l10);
if ($t59) { break 1; }
$t60 = $l4 + 140; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$l1 = __mul32((unpack('V', $__astroCompiler_M, $t60)[1]), 28);
$t61 = $l4 + 136; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$l2 = unpack('V', $__astroCompiler_M, $t61)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t62 = ($l1 === 0);
if ($t62) { break 3; }
C10989::f10989(($l4 + 56) & 0xFFFFFFFF, $l9);
C720::f720(($l4 + 144) & 0xFFFFFFFF, $l2);
C817::f817(($l4 + 56) & 0xFFFFFFFF, ($l4 + 144) & 0xFFFFFFFF);
$t63 = $l4 + 64; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$t64 = $l4 + 152; $t65 = unpack('V', $__astroCompiler_M, $t63)[1]; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroCompiler_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroCompiler_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l4 + 56; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
$t67 = $l4 + 144; $t68 = unpack('P', $__astroCompiler_M, $t66)[1]; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
__st64($__astroCompiler_M, $t67, $t68);
do {
$t69 = $l4 + 48; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$l8 = unpack('V', $__astroCompiler_M, $t69)[1];
$t70 = $l4 + 40; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$t71 = ($l8 !== (unpack('V', $__astroCompiler_M, $t70)[1]));
if ($t71) { break 1; }
C901::f901(($l4 + 40) & 0xFFFFFFFF);
} while (false);
$l2 = ($l2 + 28) & 0xFFFFFFFF;
$t72 = $l4 + 44; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$l11 = ((unpack('V', $__astroCompiler_M, $t72)[1]) + (__mul32($l8, 12))) & 0xFFFFFFFF;
$t73 = $l4 + 152; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$t74 = $l11 + 8; $t75 = unpack('V', $__astroCompiler_M, $t73)[1]; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255); $__astroCompiler_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroCompiler_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroCompiler_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l4 + 144; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
$t77 = $l11; $t78 = unpack('P', $__astroCompiler_M, $t76)[1]; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
__st64($__astroCompiler_M, $t77, $t78);
$t79 = $l4 + 48; $t80 = ($l8 + 1) & 0xFFFFFFFF; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255); $__astroCompiler_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroCompiler_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroCompiler_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$l1 = ($l1 + 4294967268) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t81 = $l4 + 48; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$t82 = $l4 + 152; $t83 = unpack('V', $__astroCompiler_M, $t81)[1]; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255); $__astroCompiler_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroCompiler_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroCompiler_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l4 + 40; if ($t84 < 0 || $t84 + 8 > $__astroCompiler_N) __oob($t84);
$t85 = $l4 + 144; $t86 = unpack('P', $__astroCompiler_M, $t84)[1]; if ($t85 < 0 || $t85 + 8 > $__astroCompiler_N) __oob($t85);
__st64($__astroCompiler_M, $t85, $t86);
C956::f956(($l4 + 120) & 0xFFFFFFFF);
C154::f154(($l4 + 120) & 0xFFFFFFFF);
$t87 = $l4 + 152; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$t88 = $l4 + 128; $t89 = unpack('V', $__astroCompiler_M, $t87)[1]; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$__astroCompiler_M[$t88] = chr($t89 & 255); $__astroCompiler_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroCompiler_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroCompiler_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l4 + 144; if ($t90 < 0 || $t90 + 8 > $__astroCompiler_N) __oob($t90);
$t91 = $l4 + 120; $t92 = unpack('P', $__astroCompiler_M, $t90)[1]; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
__st64($__astroCompiler_M, $t91, $t92);
C260::f260(($l4 + 132) & 0xFFFFFFFF);
$t93 = $l4 + 80; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$l1 = unpack('V', $__astroCompiler_M, $t93)[1];
$t94 = $l4 + 88; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$l2 = unpack('V', $__astroCompiler_M, $t94)[1];
continue 3;
} while (false);
$l9 = ($l9 + 12) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t95 = $l4 + 36; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$t96 = $l0 + 8; $t97 = unpack('V', $__astroCompiler_M, $t95)[1]; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$__astroCompiler_M[$t96] = chr($t97 & 255); $__astroCompiler_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroCompiler_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroCompiler_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l4 + 28; if ($t98 < 0 || $t98 + 8 > $__astroCompiler_N) __oob($t98);
$t99 = $l0; $t100 = unpack('P', $__astroCompiler_M, $t98)[1]; if ($t99 < 0 || $t99 + 8 > $__astroCompiler_N) __oob($t99);
__st64($__astroCompiler_M, $t99, $t100);
$__astroCompiler_G0 = ($l4 + 176) & 0xFFFFFFFF;
return;
} while (false);
C957::f957(($l4 + 76) & 0xFFFFFFFF);
$t101 = $l4 + 120; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$t102 = $l4 + 152; $t103 = unpack('V', $__astroCompiler_M, $t101)[1]; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255); $__astroCompiler_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroCompiler_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroCompiler_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l4 + 124; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$l1 = unpack('V', $__astroCompiler_M, $t104)[1];
$t105 = $l4 + 148; $t106 = $l1; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$__astroCompiler_M[$t105] = chr($t106 & 255); $__astroCompiler_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroCompiler_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroCompiler_M[$t105 + 3] = chr(($t106 >> 24) & 255);
$t107 = $l4 + 144; $t108 = $l1; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$__astroCompiler_M[$t107] = chr($t108 & 255); $__astroCompiler_M[$t107 + 1] = chr(($t108 >> 8) & 255); $__astroCompiler_M[$t107 + 2] = chr(($t108 >> 16) & 255); $__astroCompiler_M[$t107 + 3] = chr(($t108 >> 24) & 255);
$t109 = $l4 + 128; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$t110 = $l4 + 156; $t111 = ($l1 + (__mul32((unpack('V', $__astroCompiler_M, $t109)[1]), 12))) & 0xFFFFFFFF; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$__astroCompiler_M[$t110] = chr($t111 & 255); $__astroCompiler_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroCompiler_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroCompiler_M[$t110 + 3] = chr(($t111 >> 24) & 255);
C958::f958(($l4 + 76) & 0xFFFFFFFF, ($l4 + 144) & 0xFFFFFFFF);
$t112 = $l4 + 76; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$l8 = unpack('V', $__astroCompiler_M, $t112)[1];
$t113 = $l4 + 80; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$l1 = unpack('V', $__astroCompiler_M, $t113)[1];
$t114 = $l4 + 84; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
$l2 = ($l1 + (__mul32((unpack('V', $__astroCompiler_M, $t114)[1]), 20))) & 0xFFFFFFFF;
$t115 = $l4 + 52; $t116 = $l2; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$__astroCompiler_M[$t115] = chr($t116 & 255); $__astroCompiler_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroCompiler_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroCompiler_M[$t115 + 3] = chr(($t116 >> 24) & 255);
$t117 = $l4 + 48; $t118 = $l8; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$__astroCompiler_M[$t117] = chr($t118 & 255); $__astroCompiler_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroCompiler_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroCompiler_M[$t117 + 3] = chr(($t118 >> 24) & 255);
$t119 = $l4 + 44; $t120 = $l1; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$__astroCompiler_M[$t119] = chr($t120 & 255); $__astroCompiler_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroCompiler_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroCompiler_M[$t119 + 3] = chr(($t120 >> 24) & 255);
$t121 = $l4 + 40; $t122 = $l1; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$__astroCompiler_M[$t121] = chr($t122 & 255); $__astroCompiler_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroCompiler_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroCompiler_M[$t121 + 3] = chr(($t122 >> 24) & 255);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t123 = ($l1 === $l2);
if ($t123) { break 2; }
$t124 = $l4 + 44; $t125 = ($l1 + 20) & 0xFFFFFFFF; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$__astroCompiler_M[$t124] = chr($t125 & 255); $__astroCompiler_M[$t124 + 1] = chr(($t125 >> 8) & 255); $__astroCompiler_M[$t124 + 2] = chr(($t125 >> 16) & 255); $__astroCompiler_M[$t124 + 3] = chr(($t125 >> 24) & 255);
$t126 = $l1 + 4; if ($t126 < 0 || $t126 + 8 > $__astroCompiler_N) __oob($t126);
$t127 = $l4 + 56; $t128 = unpack('P', $__astroCompiler_M, $t126)[1]; if ($t127 < 0 || $t127 + 8 > $__astroCompiler_N) __oob($t127);
__st64($__astroCompiler_M, $t127, $t128);
$t129 = $l1 + 12; if ($t129 < 0 || $t129 + 8 > $__astroCompiler_N) __oob($t129);
$t130 = $l4 + 64; $t131 = unpack('P', $__astroCompiler_M, $t129)[1]; if ($t130 < 0 || $t130 + 8 > $__astroCompiler_N) __oob($t130);
__st64($__astroCompiler_M, $t130, $t131);
$t132 = $l1; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$l1 = unpack('V', $__astroCompiler_M, $t132)[1];
$t133 = ($l1 === 4294967295);
if ($t133) { break 2; }
$t134 = $l4 + 56; if ($t134 < 0 || $t134 + 8 > $__astroCompiler_N) __oob($t134);
$t135 = $l6; $t136 = unpack('P', $__astroCompiler_M, $t134)[1]; if ($t135 < 0 || $t135 + 8 > $__astroCompiler_N) __oob($t135);
__st64($__astroCompiler_M, $t135, $t136);
$t137 = $l4 + 64; if ($t137 < 0 || $t137 + 8 > $__astroCompiler_N) __oob($t137);
$t138 = $l6 + 8; $t139 = unpack('P', $__astroCompiler_M, $t137)[1]; if ($t138 < 0 || $t138 + 8 > $__astroCompiler_N) __oob($t138);
__st64($__astroCompiler_M, $t138, $t139);
$t140 = $l4 + 76; $t141 = $l1; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$__astroCompiler_M[$t140] = chr($t141 & 255); $__astroCompiler_M[$t140 + 1] = chr(($t141 >> 8) & 255); $__astroCompiler_M[$t140 + 2] = chr(($t141 >> 16) & 255); $__astroCompiler_M[$t140 + 3] = chr(($t141 >> 24) & 255);
(__indirect($l3, 'I32->'))(($l4 + 76) & 0xFFFFFFFF);
$t142 = $l4 + 92; if ($t142 < 0 || $t142 + 4 > $__astroCompiler_N) __oob($t142);
$t143 = $l4 + 160; $t144 = unpack('V', $__astroCompiler_M, $t142)[1]; if ($t143 < 0 || $t143 + 4 > $__astroCompiler_N) __oob($t143);
$__astroCompiler_M[$t143] = chr($t144 & 255); $__astroCompiler_M[$t143 + 1] = chr(($t144 >> 8) & 255); $__astroCompiler_M[$t143 + 2] = chr(($t144 >> 16) & 255); $__astroCompiler_M[$t143 + 3] = chr(($t144 >> 24) & 255);
$t145 = $l4 + 84; if ($t145 < 0 || $t145 + 8 > $__astroCompiler_N) __oob($t145);
$t146 = $l4 + 152; $t147 = unpack('P', $__astroCompiler_M, $t145)[1]; if ($t146 < 0 || $t146 + 8 > $__astroCompiler_N) __oob($t146);
__st64($__astroCompiler_M, $t146, $t147);
$t148 = $l4 + 76; if ($t148 < 0 || $t148 + 8 > $__astroCompiler_N) __oob($t148);
$t149 = $l4 + 144; $t150 = unpack('P', $__astroCompiler_M, $t148)[1]; if ($t149 < 0 || $t149 + 8 > $__astroCompiler_N) __oob($t149);
__st64($__astroCompiler_M, $t149, $t150);
C926::f926(($l4 + 28) & 0xFFFFFFFF, ($l4 + 144) & 0xFFFFFFFF);
$t151 = $l4 + 44; if ($t151 < 0 || $t151 + 4 > $__astroCompiler_N) __oob($t151);
$l1 = unpack('V', $__astroCompiler_M, $t151)[1];
$t152 = $l4 + 52; if ($t152 < 0 || $t152 + 4 > $__astroCompiler_N) __oob($t152);
$l2 = unpack('V', $__astroCompiler_M, $t152)[1];
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C10074::f10074(($l4 + 40) & 0xFFFFFFFF);
$l1 = $l7;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
