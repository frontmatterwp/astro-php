<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2941 {
public static function f2941($l0, $l1, $l2) {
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
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l3 = ($__astroCompiler_G0 - 144) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l3 + 72; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
do {
do {
do {
$t2 = $l1; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) !== 13);
if ($t3) { break 1; }
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l4 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l4 + 36; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l5 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = ($l5 === 0);
if ($t6) { break 2; }
$t7 = $l2 + 308; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l6 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l4 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l7 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l8 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l4 + 16; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l9 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l4 + 20; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l10 = ($l9 + (__mul32((unpack('V', $__astroCompiler_M, $t11)[1]), 36))) & 0xFFFFFFFF;
$l11 = ((($l3 + 88) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l12 = ((($l3 + 72) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l13 = 0;
$l14 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t12 = ($l9 === $l10);
if ($t12) { break 4; }
C5931::f5931(($l3 + 64) & 0xFFFFFFFF, ($l9 + 16) & 0xFFFFFFFF);
$l9 = ($l9 + 36) & 0xFFFFFFFF;
$t13 = $l3 + 64; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l15 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l3 + 68; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l16 = ($l15 + (((unpack('V', $__astroCompiler_M, $t14)[1]) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l4 = $l15;
$t15 = ($l4 === $l16);
if ($t15) { continue 2; }
$l15 = ($l4 + 8) & 0xFFFFFFFF;
$t16 = $l4; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = ((ord($__astroCompiler_M[$t16])) !== 32);
if ($t17) { continue 1; }
$l17 = ($l4 + 4) & 0xFFFFFFFF;
$t18 = $l17; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l18 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = $l18 + 28; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$l19 = ord($__astroCompiler_M[$t19]);
$t20 = ($l19 < 3);
if ($t20) { continue 1; }
$t21 = $l18 + 28; $t22 = 2; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255);
$l14 = $l14 | ((int)(($l19 === 4)));
do {
do {
$t23 = ($l13 === 0);
if ($t23) { break 1; }
$t24 = $l12; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
$t25 = $l11; $t26 = unpack('P', $__astroCompiler_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
__st64($__astroCompiler_M, $t25, $t26);
$t27 = $l12 + 8; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = $l11 + 8; $t29 = unpack('V', $__astroCompiler_M, $t27)[1]; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l3 + 88; $t31 = $l13; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
break 2;
} while (false);
C1018::f1018(($l3 + 88) & 0xFFFFFFFF, $l2, 1096524, 8, $l6, 1);
} while (false);
$l15 = ($l4 + 8) & 0xFFFFFFFF;
$t32 = $l3 + 96; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
$t33 = $l3 + 80; $t34 = unpack('P', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
__st64($__astroCompiler_M, $t33, $t34);
$t35 = $l3 + 88; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
$l25 = unpack('P', $__astroCompiler_M, $t35)[1];
$t36 = $l3 + 72; $t37 = $l25; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
__st64($__astroCompiler_M, $t36, $t37);
$l20 = ($l14 & 1) ? 1099789 : 1099788;
$t38 = $l17; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l4 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = $l4 + 12; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l17 = __mul32((unpack('V', $__astroCompiler_M, $t39)[1]), 36);
$t40 = $l4 + 8; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l4 = ((unpack('V', $__astroCompiler_M, $t40)[1]) + 20) & 0xFFFFFFFF;
$l13 = ($l25 & 0xFFFFFFFF);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t41 = ($l17 === 0);
if ($t41) { continue 2; }
$t42 = $l4; if ($t42 < 0 || $t42 + 1 > $__astroCompiler_N) __oob($t42);
$l18 = ord($__astroCompiler_M[$t42]);
$t43 = $l4; $t44 = 255; if ($t43 < 0 || $t43 + 1 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255);
do {
$t45 = ($l18 === 255);
if ($t45) { break 1; }
do {
$t46 = ($l13 === 0);
if ($t46) { break 1; }
$l21 = ($l4 + 4) & 0xFFFFFFFF;
$t47 = $l21; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l22 = unpack('V', $__astroCompiler_M, $t47)[1];
$t48 = $l2 + 352; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l19 = unpack('V', $__astroCompiler_M, $t48)[1];
C1075::f1075(($l3 + 56) & 0xFFFFFFFF, ($l3 + 72) & 0xFFFFFFFF, $l2);
$t49 = $l3 + 60; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l23 = unpack('V', $__astroCompiler_M, $t49)[1];
$t50 = C1098::f1098($l20, 1);
$l24 = $t50;
$t51 = $l3 + 108; $t52 = 4294967295; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroCompiler_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroCompiler_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l3 + 104; $t54 = $l24; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255); $__astroCompiler_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroCompiler_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroCompiler_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l3 + 100; $t56 = 1; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l3 + 96; $t58 = $l20; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l3 + 88; $t60 = 0; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
__st64($__astroCompiler_M, $t59, $t60);
C2472::f2472(($l3 + 48) & 0xFFFFFFFF, $l19, 0, 0, 7, $l23, ($l3 + 88) & 0xFFFFFFFF, 0);
$t61 = $l3 + 52; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$l23 = unpack('V', $__astroCompiler_M, $t61)[1];
$t62 = $l2 + 352; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
C1154::f1154(($l3 + 88) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t62)[1], $l18, $l22);
C1096::f1096(($l3 + 40) & 0xFFFFFFFF, $l19, 0, 0, 49, $l23, ($l3 + 88) & 0xFFFFFFFF);
$t63 = $l3 + 44; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$t64 = $l21; $t65 = unpack('V', $__astroCompiler_M, $t63)[1]; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroCompiler_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroCompiler_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l4; $t67 = 15; if ($t66 < 0 || $t66 + 1 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255);
break 2;
} while (false);
C11812::f11812(1099808, 32, 1099840);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l17 = ($l17 + 4294967260) & 0xFFFFFFFF;
$l4 = ($l4 + 36) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}
throw new \RuntimeException('wasm trap: unreachable');
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1094512, 40, 1099856);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1106732);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t68 = ($l13 === 0);
if ($t68) { break 1; }
$l4 = ($l2 + 224) & 0xFFFFFFFF;
$t69 = C3442::f3442($l4, 0);
$l15 = $t69;
C5782::f5782($l4, $l5, $l15);
C2843::f2843(($l3 + 32) & 0xFFFFFFFF, 27, $l2);
$t70 = $l3 + 36; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$l17 = unpack('V', $__astroCompiler_M, $t70)[1];
$t71 = $l3 + 32; if ($t71 < 0 || $t71 + 1 > $__astroCompiler_N) __oob($t71);
$l18 = ord($__astroCompiler_M[$t71]);
$t72 = $l2 + 352; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$l4 = unpack('V', $__astroCompiler_M, $t72)[1];
C1074::f1074(($l3 + 24) & 0xFFFFFFFF, ($l3 + 72) & 0xFFFFFFFF, $l2);
$t73 = $l3 + 28; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$l16 = unpack('V', $__astroCompiler_M, $t73)[1];
$t74 = $l2 + 352; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$l19 = unpack('V', $__astroCompiler_M, $t74)[1];
$t75 = $l3 + 140; $t76 = $l19; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255); $__astroCompiler_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroCompiler_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroCompiler_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l3 + 136; $t78 = 0; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255); $__astroCompiler_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroCompiler_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroCompiler_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = $l3 + 128; $t80 = 4; if ($t79 < 0 || $t79 + 8 > $__astroCompiler_N) __oob($t79);
__st64($__astroCompiler_M, $t79, $t80);
C1096::f1096(($l3 + 16) & 0xFFFFFFFF, $l19, 0, 0, $l18, $l17, ($l3 + 128) & 0xFFFFFFFF);
$t81 = $l3 + 88; $t82 = 0; if ($t81 < 0 || $t81 + 8 > $__astroCompiler_N) __oob($t81);
__st64($__astroCompiler_M, $t81, $t82);
$t83 = $l3 + 96; $t84 = 0; if ($t83 < 0 || $t83 + 1 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255);
$t85 = $l3 + 120; $t86 = 0; if ($t85 < 0 || $t85 + 2 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255); $__astroCompiler_M[$t85 + 1] = chr(($t86 >> 8) & 255);
$t87 = $l3 + 116; $t88 = 4294967295; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$__astroCompiler_M[$t87] = chr($t88 & 255); $__astroCompiler_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroCompiler_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroCompiler_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = $l3 + 108; $t90 = 15; if ($t89 < 0 || $t89 + 1 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255);
$t91 = $l3 + 104; $t92 = 0; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255); $__astroCompiler_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroCompiler_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroCompiler_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l3 + 100; $t94 = $l16; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255); $__astroCompiler_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroCompiler_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroCompiler_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l3 + 20; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$t96 = $l3 + 112; $t97 = unpack('V', $__astroCompiler_M, $t95)[1]; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$__astroCompiler_M[$t96] = chr($t97 & 255); $__astroCompiler_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroCompiler_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroCompiler_M[$t96 + 3] = chr(($t97 >> 24) & 255);
C1153::f1153(($l3 + 128) & 0xFFFFFFFF, $l4, ($l3 + 88) & 0xFFFFFFFF);
$t98 = C2509::f2509($l4, 0, 0, 0, ($l3 + 128) & 0xFFFFFFFF);
$l17 = $t98;
$t99 = $l2 + 352; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
C2624::f2624(($l3 + 8) & 0xFFFFFFFF, $l1, unpack('V', $__astroCompiler_M, $t99)[1]);
$t100 = $l3 + 132; $t101 = $l17; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$__astroCompiler_M[$t100] = chr($t101 & 255); $__astroCompiler_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroCompiler_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroCompiler_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l3 + 128; $t103 = 32; if ($t102 < 0 || $t102 + 1 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255);
$t104 = $l3 + 12; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$t105 = $l3 + 140; $t106 = unpack('V', $__astroCompiler_M, $t104)[1]; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$__astroCompiler_M[$t105] = chr($t106 & 255); $__astroCompiler_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroCompiler_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroCompiler_M[$t105 + 3] = chr(($t106 >> 24) & 255);
$t107 = $l3 + 8; if ($t107 < 0 || $t107 + 1 > $__astroCompiler_N) __oob($t107);
$t108 = $l3 + 136; $t109 = ord($__astroCompiler_M[$t107]); if ($t108 < 0 || $t108 + 1 > $__astroCompiler_N) __oob($t108);
$__astroCompiler_M[$t108] = chr($t109 & 255);
C1141::f1141(($l3 + 96) & 0xFFFFFFFF, $l4, ($l3 + 128) & 0xFFFFFFFF);
$t110 = $l3 + 116; $t111 = $l15; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$__astroCompiler_M[$t110] = chr($t111 & 255); $__astroCompiler_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroCompiler_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroCompiler_M[$t110 + 3] = chr(($t111 >> 24) & 255);
$t112 = $l3 + 112; $t113 = 4294967295; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$__astroCompiler_M[$t112] = chr($t113 & 255); $__astroCompiler_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroCompiler_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroCompiler_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l3 + 88; $t115 = 0; if ($t114 < 0 || $t114 + 8 > $__astroCompiler_N) __oob($t114);
__st64($__astroCompiler_M, $t114, $t115);
$t116 = C2935::f2935(($l3 + 72) & 0xFFFFFFFF, $l6, $l2);
$l4 = $t116;
$t117 = C2936::f2936(($l3 + 72) & 0xFFFFFFFF, $l6, $l14 & 1, $l2);
$l15 = $t117;
$t118 = $l2 + 352; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
C1093::f1093($l3, unpack('V', $__astroCompiler_M, $t118)[1], $l8, $l7, ($l3 + 88) & 0xFFFFFFFF, $l4, $l15);
$t119 = $l3 + 4; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$t120 = $l1 + 4; $t121 = unpack('V', $__astroCompiler_M, $t119)[1]; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$__astroCompiler_M[$t120] = chr($t121 & 255); $__astroCompiler_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroCompiler_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroCompiler_M[$t120 + 3] = chr(($t121 >> 24) & 255);
$t122 = $l1; $t123 = 15; if ($t122 < 0 || $t122 + 1 > $__astroCompiler_N) __oob($t122);
$__astroCompiler_M[$t122] = chr($t123 & 255);
} while (false);
$__astroCompiler_G0 = ($l3 + 144) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
