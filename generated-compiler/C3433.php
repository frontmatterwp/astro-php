<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3433 {
public static function f3433($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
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
$l5 = ($__astroCompiler_G0 - 144) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$l6 = ($l1 + 96) & 0xFFFFFFFF;
do {
$t0 = $l1 + 96; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = unpack('V', $__astroCompiler_M, $t0)[1];
if ($t1) { break 1; }
$t2 = $l5 + 128; $t3 = $l4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = 0 + 1112928; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
$t5 = $l5 + 120; $t6 = unpack('P', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
__st64($__astroCompiler_M, $t5, $t6);
$t7 = 0 + 1112920; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$t8 = $l5 + 112; $t9 = unpack('P', $__astroCompiler_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
__st64($__astroCompiler_M, $t8, $t9);
C5754::f5754(($l5 + 48) & 0xFFFFFFFF, $l1);
$t10 = $l5 + 52; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l7 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l5 + 48; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l4 = unpack('V', $__astroCompiler_M, $t11)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t12 = ($l4 === $l7);
if ($t12) { break 2; }
$t13 = $l4; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = (($l4 + 4) & 0xFFFFFFFF); if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
C3425::f3425(($l5 + 112) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t13)[1], unpack('V', $__astroCompiler_M, $t14)[1]);
$l4 = ($l4 + 12) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t15 = C5768::f5768(($l1 + 80) & 0xFFFFFFFF);
$l4 = $t15;
$t16 = $l4 + 60; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l7 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l7; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
$l13 = unpack('P', $__astroCompiler_M, $t17)[1];
$t18 = $l4 + 64; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l8 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = $l4 + 72; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l4 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = $l5 + 80; $t21 = $l4; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l5 + 72; $t23 = $l7; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l5 + 68; $t25 = ((($l7 + $l8) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l5 + 64; $t27 = ($l7 + 8) & 0xFFFFFFFF; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l5 + 56; $t29 = ($l13 ^ -1) & -9187201950435737472; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t30 = ($l4 === 0);
if ($t30) { break 2; }
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C1214::f1214(($l5 + 40) & 0xFFFFFFFF, ($l5 + 56) & 0xFFFFFFFF);
$t31 = $l5 + 40; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = (unpack('V', $__astroCompiler_M, $t31)[1]) & 1;
if ($t32) { break 2; }
$t33 = $l5 + 72; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$t34 = $l5 + 72; $t35 = ((unpack('V', $__astroCompiler_M, $t33)[1]) + 4294967072) & 0xFFFFFFFF; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l5 + 64; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l4 = unpack('V', $__astroCompiler_M, $t36)[1];
$t37 = $l5 + 64; $t38 = ($l4 + 8) & 0xFFFFFFFF; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l4; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
$t40 = $l5 + 56; $t41 = ((unpack('P', $__astroCompiler_M, $t39)[1]) ^ -1) & -9187201950435737472; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
__st64($__astroCompiler_M, $t40, $t41);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t42 = $l5 + 44; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l7 = unpack('V', $__astroCompiler_M, $t42)[1];
$t43 = $l5 + 80; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l4 = ((unpack('V', $__astroCompiler_M, $t43)[1]) + 4294967295) & 0xFFFFFFFF;
$t44 = $l5 + 80; $t45 = $l4; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l5 + 72; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l7 = ((unpack('V', $__astroCompiler_M, $t46)[1]) + (__mul32(((0 - $l7) & 0xFFFFFFFF), 28))) & 0xFFFFFFFF;
$t47 = (($l7 + 4294967268) & 0xFFFFFFFF); if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$t48 = (($l7 + 4294967272) & 0xFFFFFFFF); if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
C3425::f3425(($l5 + 112) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t47)[1], unpack('V', $__astroCompiler_M, $t48)[1]);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t49 = $l5 + 128; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l4 = unpack('V', $__astroCompiler_M, $t49)[1];
$t50 = $l5 + 72; $t51 = $l4; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l5 + 120; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
$l13 = unpack('P', $__astroCompiler_M, $t52)[1];
$t53 = $l5 + 64; $t54 = $l13; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
__st64($__astroCompiler_M, $t53, $t54);
$t55 = $l5 + 112; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
$l14 = unpack('P', $__astroCompiler_M, $t55)[1];
$t56 = $l5 + 56; $t57 = $l14; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
__st64($__astroCompiler_M, $t56, $t57);
$t58 = $l6 + 16; $t59 = $l4; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l6 + 8; $t61 = $l13; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
__st64($__astroCompiler_M, $t60, $t61);
$t62 = $l6; $t63 = $l14; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
__st64($__astroCompiler_M, $t62, $t63);
} while (false);
$l8 = ($l5 + 104) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t64 = ($l3 === 0);
if ($t64) { break 2; }
$t65 = ($l2 === 0);
if ($t65) { break 2; }
$t66 = $l2; if ($t66 < 0 || $t66 + 1 > $__astroCompiler_N) __oob($t66);
$t67 = ((ord($__astroCompiler_M[$t66])) !== 95);
if ($t67) { break 2; }
C799::f799(($l5 + 32) & 0xFFFFFFFF, 1, $l2, $l3, 1113288);
$t68 = $l5 + 36; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$l3 = unpack('V', $__astroCompiler_M, $t68)[1];
$t69 = $l5 + 32; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$l2 = unpack('V', $__astroCompiler_M, $t69)[1];
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = ($l2 + 4294967295) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t70 = ($l3 === 0);
if ($t70) { break 1; }
$l4 = ($l7 + $l3) & 0xFFFFFFFF;
$t71 = ($l4 === 0);
if ($t71) { break 1; }
$t72 = $l4; if ($t72 < 0 || $t72 + 1 > $__astroCompiler_N) __oob($t72);
$t73 = (((((ord($__astroCompiler_M[$t72])) + 4294967248) & 0xFFFFFFFF) & 255) < 10);
if ($t73) { break 2; }
} while (false);
$t74 = C3393::f3393($l6, $l2, $l3);
$l4 = $t74;
$t75 = ($l4 === 0);
if ($t75) { break 3; }
$t76 = $l4; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$l7 = unpack('V', $__astroCompiler_M, $t76)[1];
$t77 = ($l7 !== 4294967295);
if ($t77) { break 4; }
$t78 = $l4 + 4; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$t79 = $l4 + 4; $t80 = ((unpack('V', $__astroCompiler_M, $t78)[1]) + 1) & 0xFFFFFFFF; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255); $__astroCompiler_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroCompiler_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroCompiler_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$l7 = 2;
break 5;
} while (false);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t81 = $l5 + 108; $t82 = $l3; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255); $__astroCompiler_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroCompiler_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroCompiler_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l5 + 104; $t84 = $l2; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l5 + 100; $t86 = 1; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255); $__astroCompiler_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroCompiler_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroCompiler_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l5 + 96; $t88 = 1113284; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$__astroCompiler_M[$t87] = chr($t88 & 255); $__astroCompiler_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroCompiler_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroCompiler_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = $l1 + 112; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$l1 = unpack('V', $__astroCompiler_M, $t89)[1];
$l4 = 0;
$l3 = ($l5 + 96) & 0xFFFFFFFF;
$l2 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t90 = $l3 + 4; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$l3 = unpack('V', $__astroCompiler_M, $t90)[1];
$l4 = ($l3 + $l4) & 0xFFFFFFFF;
$t91 = ($l4 < $l3);
if ($t91) { break 5; }
$l7 = $l2 & 1;
$l2 = 1;
$l3 = $l8;
$t92 = ($l7 === 0);
if ($t92) { continue 1; }
break;
}
$t93 = (__s32($l4) <= __s32(4294967295));
if ($t93) { break 5; }
C3391::f3391(($l5 + 8) & 0xFFFFFFFF, $l1, ($l5 + 96) & 0xFFFFFFFF, $l4);
$t94 = $l5 + 8; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$l4 = unpack('V', $__astroCompiler_M, $t94)[1];
$t95 = $l5 + 12; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$l3 = unpack('V', $__astroCompiler_M, $t95)[1];
$t96 = C3405::f3405($l4, $l3);
$l2 = $t96;
C3426::f3426(($l5 + 56) & 0xFFFFFFFF, $l6, ($l4 + 1) & 0xFFFFFFFF, ($l3 + 4294967295) & 0xFFFFFFFF, 1, 1);
$t97 = $l0 + 8; $t98 = $l2; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$__astroCompiler_M[$t97] = chr($t98 & 255); $__astroCompiler_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroCompiler_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroCompiler_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$t99 = $l0 + 4; $t100 = $l3; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$__astroCompiler_M[$t99] = chr($t100 & 255); $__astroCompiler_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroCompiler_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroCompiler_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$t101 = $l0; $t102 = $l4; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$__astroCompiler_M[$t101] = chr($t102 & 255); $__astroCompiler_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroCompiler_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroCompiler_M[$t101 + 3] = chr(($t102 >> 24) & 255);
break 3;
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
} while (false);
$t103 = $l4; $t104 = $l7; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$__astroCompiler_M[$t103] = chr($t104 & 255); $__astroCompiler_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroCompiler_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroCompiler_M[$t103 + 3] = chr(($t104 >> 24) & 255);
C1165::f1165(($l5 + 24) & 0xFFFFFFFF, ($l5 + 56) & 0xFFFFFFFF, $l7);
$l8 = 1;
$t105 = $l5 + 28; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$l7 = unpack('V', $__astroCompiler_M, $t105)[1];
$t106 = $l5 + 24; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$l9 = unpack('V', $__astroCompiler_M, $t106)[1];
do {
$t107 = $l4 + 4; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$l6 = unpack('V', $__astroCompiler_M, $t107)[1];
$t108 = ($l6 !== 1);
if ($t108) { break 1; }
$t109 = $l5 + 132; $t110 = $l7; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$__astroCompiler_M[$t109] = chr($t110 & 255); $__astroCompiler_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroCompiler_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroCompiler_M[$t109 + 3] = chr(($t110 >> 24) & 255);
$t111 = $l5 + 128; $t112 = $l9; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$__astroCompiler_M[$t111] = chr($t112 & 255); $__astroCompiler_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroCompiler_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroCompiler_M[$t111 + 3] = chr(($t112 >> 24) & 255);
$t113 = $l5 + 124; $t114 = $l3; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$__astroCompiler_M[$t113] = chr($t114 & 255); $__astroCompiler_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroCompiler_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroCompiler_M[$t113 + 3] = chr(($t114 >> 24) & 255);
$t115 = $l5 + 120; $t116 = $l2; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$__astroCompiler_M[$t115] = chr($t116 & 255); $__astroCompiler_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroCompiler_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroCompiler_M[$t115 + 3] = chr(($t116 >> 24) & 255);
$t117 = $l5 + 116; $t118 = 1; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$__astroCompiler_M[$t117] = chr($t118 & 255); $__astroCompiler_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroCompiler_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroCompiler_M[$t117 + 3] = chr(($t118 >> 24) & 255);
$t119 = $l5 + 112; $t120 = 1113284; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$__astroCompiler_M[$t119] = chr($t120 & 255); $__astroCompiler_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroCompiler_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroCompiler_M[$t119 + 3] = chr(($t120 >> 24) & 255);
$t121 = $l1 + 112; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$l7 = unpack('V', $__astroCompiler_M, $t121)[1];
$l3 = 0;
$l4 = 4;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t122 = (((($l5 + 112) & 0xFFFFFFFF) + $l4) & 0xFFFFFFFF); if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$l2 = unpack('V', $__astroCompiler_M, $t122)[1];
$l3 = ($l2 + $l3) & 0xFFFFFFFF;
$t123 = ($l3 < $l2);
if ($t123) { break 6; }
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$t124 = ($l4 !== 28);
if ($t124) { continue 1; }
break;
}
$t125 = (__s32($l3) <= __s32(4294967295));
if ($t125) { break 6; }
C3392::f3392(($l5 + 16) & 0xFFFFFFFF, $l7, ($l5 + 112) & 0xFFFFFFFF, $l3);
$t126 = $l5 + 16; if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
$l4 = unpack('V', $__astroCompiler_M, $t126)[1];
$t127 = $l5 + 20; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$l3 = unpack('V', $__astroCompiler_M, $t127)[1];
$t128 = C3405::f3405($l4, $l3);
$t129 = $l0 + 8; $t130 = $t128; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
$__astroCompiler_M[$t129] = chr($t130 & 255); $__astroCompiler_M[$t129 + 1] = chr(($t130 >> 8) & 255); $__astroCompiler_M[$t129 + 2] = chr(($t130 >> 16) & 255); $__astroCompiler_M[$t129 + 3] = chr(($t130 >> 24) & 255);
$t131 = $l0 + 4; $t132 = $l3; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$__astroCompiler_M[$t131] = chr($t132 & 255); $__astroCompiler_M[$t131 + 1] = chr(($t132 >> 8) & 255); $__astroCompiler_M[$t131 + 2] = chr(($t132 >> 16) & 255); $__astroCompiler_M[$t131 + 3] = chr(($t132 >> 24) & 255);
$t133 = $l0; $t134 = $l4; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$__astroCompiler_M[$t133] = chr($t134 & 255); $__astroCompiler_M[$t133 + 1] = chr(($t134 >> 8) & 255); $__astroCompiler_M[$t133 + 2] = chr(($t134 >> 16) & 255); $__astroCompiler_M[$t133 + 3] = chr(($t134 >> 24) & 255);
break 2;
} while (false);
$t135 = $l1 + 112; if ($t135 < 0 || $t135 + 4 > $__astroCompiler_N) __oob($t135);
$l10 = unpack('V', $__astroCompiler_M, $t135)[1];
$l1 = 1;
do {
$l11 = ($l7 + $l6) & 0xFFFFFFFF;
$l12 = ($l11 + $l3) & 0xFFFFFFFF;
$t136 = ($l12 === 0);
if ($t136) { break 1; }
$t137 = (__s32($l12) <= __s32(4294967295));
if ($t137) { break 7; }
do {
do {
$t138 = $l10 + 8; if ($t138 < 0 || $t138 + 4 > $__astroCompiler_N) __oob($t138);
$l1 = unpack('V', $__astroCompiler_M, $t138)[1];
$t139 = $l1 + 16; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
$l8 = unpack('V', $__astroCompiler_M, $t139)[1];
$t140 = ($l12 > $l8);
if ($t140) { break 1; }
$l8 = ((($l8 - $l11) & 0xFFFFFFFF) - $l3) & 0xFFFFFFFF;
$t141 = $l1; if ($t141 < 0 || $t141 + 4 > $__astroCompiler_N) __oob($t141);
$t142 = ($l8 < (unpack('V', $__astroCompiler_M, $t141)[1]));
if ($t142) { break 1; }
$t143 = $l1 + 16; $t144 = $l8; if ($t143 < 0 || $t143 + 4 > $__astroCompiler_N) __oob($t143);
$__astroCompiler_M[$t143] = chr($t144 & 255); $__astroCompiler_M[$t143 + 1] = chr(($t144 >> 8) & 255); $__astroCompiler_M[$t143 + 2] = chr(($t144 >> 16) & 255); $__astroCompiler_M[$t143 + 3] = chr(($t144 >> 24) & 255);
break 2;
} while (false);
$t145 = C7214::f7214($l10, 1, $l12);
$l8 = $t145;
$t146 = ($l8 === 0);
if ($t146) { break 9; }
} while (false);
$l1 = ((($l8 + $l11) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF;
$t147 = $l4 + 4; if ($t147 < 0 || $t147 + 4 > $__astroCompiler_N) __oob($t147);
$l6 = unpack('V', $__astroCompiler_M, $t147)[1];
} while (false);
$t148 = $l5 + 124; $t149 = $l10; if ($t148 < 0 || $t148 + 4 > $__astroCompiler_N) __oob($t148);
$__astroCompiler_M[$t148] = chr($t149 & 255); $__astroCompiler_M[$t148 + 1] = chr(($t149 >> 8) & 255); $__astroCompiler_M[$t148 + 2] = chr(($t149 >> 16) & 255); $__astroCompiler_M[$t148 + 3] = chr(($t149 >> 24) & 255);
$t150 = $l5 + 116; $t151 = $l8; if ($t150 < 0 || $t150 + 4 > $__astroCompiler_N) __oob($t150);
$__astroCompiler_M[$t150] = chr($t151 & 255); $__astroCompiler_M[$t150 + 1] = chr(($t151 >> 8) & 255); $__astroCompiler_M[$t150 + 2] = chr(($t151 >> 16) & 255); $__astroCompiler_M[$t150 + 3] = chr(($t151 >> 24) & 255);
$t152 = $l5 + 112; $t153 = $l8; if ($t152 < 0 || $t152 + 4 > $__astroCompiler_N) __oob($t152);
$__astroCompiler_M[$t152] = chr($t153 & 255); $__astroCompiler_M[$t152 + 1] = chr(($t153 >> 8) & 255); $__astroCompiler_M[$t152 + 2] = chr(($t153 >> 16) & 255); $__astroCompiler_M[$t152 + 3] = chr(($t153 >> 24) & 255);
$t154 = $l5 + 120; $t155 = $l1; if ($t154 < 0 || $t154 + 4 > $__astroCompiler_N) __oob($t154);
$__astroCompiler_M[$t154] = chr($t155 & 255); $__astroCompiler_M[$t154 + 1] = chr(($t155 >> 8) & 255); $__astroCompiler_M[$t154 + 2] = chr(($t155 >> 16) & 255); $__astroCompiler_M[$t154 + 3] = chr(($t155 >> 24) & 255);
do {
$t156 = ((($l1 - $l8) & 0xFFFFFFFF) >= $l6);
if ($t156) { break 1; }
C7213::f7213(($l5 + 112) & 0xFFFFFFFF, $l6);
$t157 = $l5 + 116; if ($t157 < 0 || $t157 + 4 > $__astroCompiler_N) __oob($t157);
$l8 = unpack('V', $__astroCompiler_M, $t157)[1];
} while (false);
do {
$t158 = ($l6 === 0);
if ($t158) { break 1; }
__fill($__astroCompiler_M, $l8, 95, $l6);
} while (false);
$t159 = $l5 + 116; if ($t159 < 0 || $t159 + 4 > $__astroCompiler_N) __oob($t159);
$l4 = ((unpack('V', $__astroCompiler_M, $t159)[1]) + $l6) & 0xFFFFFFFF;
$t160 = $l5 + 116; $t161 = $l4; if ($t160 < 0 || $t160 + 4 > $__astroCompiler_N) __oob($t160);
$__astroCompiler_M[$t160] = chr($t161 & 255); $__astroCompiler_M[$t160 + 1] = chr(($t161 >> 8) & 255); $__astroCompiler_M[$t160 + 2] = chr(($t161 >> 16) & 255); $__astroCompiler_M[$t160 + 3] = chr(($t161 >> 24) & 255);
do {
$t162 = $l5 + 120; if ($t162 < 0 || $t162 + 4 > $__astroCompiler_N) __oob($t162);
$t163 = ((((unpack('V', $__astroCompiler_M, $t162)[1]) - $l4) & 0xFFFFFFFF) >= $l3);
if ($t163) { break 1; }
C7213::f7213(($l5 + 112) & 0xFFFFFFFF, $l3);
$t164 = $l5 + 116; if ($t164 < 0 || $t164 + 4 > $__astroCompiler_N) __oob($t164);
$l4 = unpack('V', $__astroCompiler_M, $t164)[1];
} while (false);
do {
$t165 = ($l3 === 0);
if ($t165) { break 1; }
__copy($__astroCompiler_M, $l4, $l2, $l3);
} while (false);
$t166 = $l5 + 116; if ($t166 < 0 || $t166 + 4 > $__astroCompiler_N) __oob($t166);
$l4 = unpack('V', $__astroCompiler_M, $t166)[1];
$l2 = ($l4 + $l3) & 0xFFFFFFFF;
$t167 = $l5 + 116; $t168 = $l2; if ($t167 < 0 || $t167 + 4 > $__astroCompiler_N) __oob($t167);
$__astroCompiler_M[$t167] = chr($t168 & 255); $__astroCompiler_M[$t167 + 1] = chr(($t168 >> 8) & 255); $__astroCompiler_M[$t167 + 2] = chr(($t168 >> 16) & 255); $__astroCompiler_M[$t167 + 3] = chr(($t168 >> 24) & 255);
do {
$t169 = $l5 + 120; if ($t169 < 0 || $t169 + 4 > $__astroCompiler_N) __oob($t169);
$t170 = ((((((unpack('V', $__astroCompiler_M, $t169)[1]) - $l4) & 0xFFFFFFFF) - $l3) & 0xFFFFFFFF) >= $l7);
if ($t170) { break 1; }
C7213::f7213(($l5 + 112) & 0xFFFFFFFF, $l7);
$t171 = $l5 + 116; if ($t171 < 0 || $t171 + 4 > $__astroCompiler_N) __oob($t171);
$l2 = unpack('V', $__astroCompiler_M, $t171)[1];
} while (false);
do {
$t172 = ($l7 === 0);
if ($t172) { break 1; }
__copy($__astroCompiler_M, $l2, $l9, $l7);
} while (false);
$t173 = $l5 + 116; if ($t173 < 0 || $t173 + 4 > $__astroCompiler_N) __oob($t173);
$l3 = ((unpack('V', $__astroCompiler_M, $t173)[1]) + $l7) & 0xFFFFFFFF;
$t174 = $l5 + 116; $t175 = $l3; if ($t174 < 0 || $t174 + 4 > $__astroCompiler_N) __oob($t174);
$__astroCompiler_M[$t174] = chr($t175 & 255); $__astroCompiler_M[$t174 + 1] = chr(($t175 >> 8) & 255); $__astroCompiler_M[$t174 + 2] = chr(($t175 >> 16) & 255); $__astroCompiler_M[$t174 + 3] = chr(($t175 >> 24) & 255);
$t176 = $l5 + 112; if ($t176 < 0 || $t176 + 4 > $__astroCompiler_N) __oob($t176);
$l4 = unpack('V', $__astroCompiler_M, $t176)[1];
$l3 = ($l3 - $l4) & 0xFFFFFFFF;
$t177 = C3405::f3405($l4, $l3);
$t178 = $l0 + 8; $t179 = $t177; if ($t178 < 0 || $t178 + 4 > $__astroCompiler_N) __oob($t178);
$__astroCompiler_M[$t178] = chr($t179 & 255); $__astroCompiler_M[$t178 + 1] = chr(($t179 >> 8) & 255); $__astroCompiler_M[$t178 + 2] = chr(($t179 >> 16) & 255); $__astroCompiler_M[$t178 + 3] = chr(($t179 >> 24) & 255);
$t180 = $l0 + 4; $t181 = $l3; if ($t180 < 0 || $t180 + 4 > $__astroCompiler_N) __oob($t180);
$__astroCompiler_M[$t180] = chr($t181 & 255); $__astroCompiler_M[$t180 + 1] = chr(($t181 >> 8) & 255); $__astroCompiler_M[$t180 + 2] = chr(($t181 >> 16) & 255); $__astroCompiler_M[$t180 + 3] = chr(($t181 >> 24) & 255);
$t182 = $l0; $t183 = $l4; if ($t182 < 0 || $t182 + 4 > $__astroCompiler_N) __oob($t182);
$__astroCompiler_M[$t182] = chr($t183 & 255); $__astroCompiler_M[$t182 + 1] = chr(($t183 >> 8) & 255); $__astroCompiler_M[$t182 + 2] = chr(($t183 >> 16) & 255); $__astroCompiler_M[$t182 + 3] = chr(($t183 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l5 + 144) & 0xFFFFFFFF;
return;
} while (false);
C11809::f11809(1112952);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11769::f11769(1112836, 119, 1112896);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1112952);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11769::f11769(1112836, 119, 1112896);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11813::f11813(1113220, 30, ($l5 + 143) & 0xFFFFFFFF, 1113204, 1113252);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
