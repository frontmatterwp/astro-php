<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3322 {
public static function f3322($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 256) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C2796::f2796($l0);
$l4 = ($l1 + 68) & 0xFFFFFFFF;
C5931::f5931(($l3 + 32) & 0xFFFFFFFF, $l4);
$t0 = $l3 + 36; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = ((unpack('V', $__astroCompiler_M, $t0)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t1 = $l3 + 32; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l6 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = ($l5 === 0);
if ($t2) { break 2; }
do {
do {
$t3 = $l6; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) !== 32);
if ($t4) { break 1; }
$t5 = (($l6 + 4) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = (unpack('V', $__astroCompiler_M, $t5)[1]) + 28; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = ((ord($__astroCompiler_M[$t6])) > 2);
if ($t7) { break 2; }
} while (false);
$l6 = ($l6 + 8) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t8 = $l1 + 76; $t9 = 0; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l2 + 352; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l5 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l1 + 80; $t12 = $l5; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l1 + 68; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l7 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l1 + 72; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l6 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l1 + 68; $t16 = 4; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
$l8 = ($l7 + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t17 = $l3 + 44; $t18 = $l8; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l3 + 40; $t20 = $l7; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$l9 = ($l2 + 224) & 0xFFFFFFFF;
$l10 = ((($l3 + 160) & 0xFFFFFFFF) + 9) & 0xFFFFFFFF;
$l11 = ((($l3 + 128) & 0xFFFFFFFF) + 3) & 0xFFFFFFFF;
$l12 = ($l3 + 172) & 0xFFFFFFFF;
$l13 = ($l3 + 216) & 0xFFFFFFFF;
$l14 = 4;
$l15 = 0;
$l16 = 0;
$l17 = 4;
$l18 = 0;
$l19 = 0;
$l20 = $l5;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
do {
do {
$t21 = ($l7 === $l8);
if ($t21) { break 1; }
$t22 = $l7 + 4; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l1 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = $l7; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$l6 = ord($__astroCompiler_M[$t23]);
$t24 = $l3 + 60; $t25 = $l5; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l3 + 56; $t27 = $l15; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l3 + 52; $t29 = $l16; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l3 + 48; $t31 = $l14; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l3 + 76; $t33 = $l20; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l3 + 72; $t35 = $l19; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l3 + 68; $t37 = $l18; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l3 + 64; $t39 = $l17; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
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
do {
do {
do {
do {
do {
do {
$t40 = ($l6 + 4294967232) & 0xFFFFFFFF;
if ($t40 === 0) { break 2; } elseif ($t40 === 1) { break 2; } elseif ($t40 === 2) { break 4; } elseif ($t40 === 3) { break 5; } else { break 1; }
} while (false);
do {
do {
$t41 = ($l6 + 4294967264) & 0xFFFFFFFF;
if ($t41 === 0) { break 2; } elseif ($t41 === 1) { break 3; } elseif ($t41 === 2) { break 4; } else { break 1; }
} while (false);
C2734::f2734(($l3 + 64) & 0xFFFFFFFF, $l6, $l1);
break 21;
} while (false);
$l6 = 0;
$t42 = $l1 + 28; if ($t42 < 0 || $t42 + 1 > $__astroCompiler_N) __oob($t42);
$t43 = ((ord($__astroCompiler_M[$t42])) + 4294967293) & 0xFFFFFFFF;
if ($t43 === 0) { break 6; } elseif ($t43 === 1) { break 5; } else { break 7; }
} while (false);
C2734::f2734(($l3 + 48) & 0xFFFFFFFF, $l6, $l1);
break 19;
} while (false);
$t44 = C2937::f2937($l1, $l2);
C2734::f2734(($l3 + 64) & 0xFFFFFFFF, 32, $t44);
break 18;
} while (false);
$t45 = $l1 + 8; if ($t45 < 0 || $t45 + 1 > $__astroCompiler_N) __oob($t45);
$t46 = ((ord($__astroCompiler_M[$t45])) + 4294967232) & 0xFFFFFFFF;
if ($t46 === 0) { break 5; } elseif ($t46 === 1) { break 6; } else { break 15; }
} while (false);
$t47 = $l1 + 8; if ($t47 < 0 || $t47 + 1 > $__astroCompiler_N) __oob($t47);
$l6 = ((ord($__astroCompiler_M[$t47])) + 4294967265) & 0xFFFFFFFF;
$t48 = ($l6 > 9);
if ($t48) { break 6; }
$t49 = ((1 << ($l6 & 31)) & 0xFFFFFFFF) & 756;
if ($t49) { break 7; }
$t50 = $l6;
if ($t50) { break 6; }
C2734::f2734(($l3 + 48) & 0xFFFFFFFF, 67, $l1);
break 17;
} while (false);
$l6 = 1;
} while (false);
$t51 = C2975::f2975($l0, $l1, $l6);
} while (false);
$t52 = $l1 + 28; $t53 = 0; if ($t52 < 0 || $t52 + 1 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255);
$t54 = $l1 + 12; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l5 = __mul32((unpack('V', $__astroCompiler_M, $t54)[1]), 36);
$t55 = $l1 + 8; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l6 = unpack('V', $__astroCompiler_M, $t55)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t56 = ($l5 === 0);
if ($t56) { break 2; }
$t57 = $l6 + 32; $t58 = 0; if ($t57 < 0 || $t57 + 1 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255);
$t59 = $l3 + 160; $t60 = $l2; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
C2419::f2419(($l6 + 8) & 0xFFFFFFFF, ($l3 + 160) & 0xFFFFFFFF);
$l5 = ($l5 + 4294967260) & 0xFFFFFFFF;
$l6 = ($l6 + 36) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C2734::f2734(($l3 + 64) & 0xFFFFFFFF, 32, $l1);
break 13;
} while (false);
C2734::f2734(($l3 + 48) & 0xFFFFFFFF, 66, $l1);
break 13;
} while (false);
$t61 = $l1 + 12; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$l6 = unpack('V', $__astroCompiler_M, $t61)[1];
$t62 = $l6 + 32; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$l5 = unpack('V', $__astroCompiler_M, $t62)[1];
$t63 = ($l5 === 0);
if ($t63) { break 9; }
$t64 = $l6 + 32; $t65 = 0; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroCompiler_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroCompiler_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l6 + 36; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
$t67 = $l12; $t68 = unpack('P', $__astroCompiler_M, $t66)[1]; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
__st64($__astroCompiler_M, $t67, $t68);
$t69 = $l6 + 24; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
$l21 = unpack('P', $__astroCompiler_M, $t69)[1];
$t70 = $l6 + 44; if ($t70 < 0 || $t70 + 8 > $__astroCompiler_N) __oob($t70);
$t71 = $l12 + 8; $t72 = unpack('P', $__astroCompiler_M, $t70)[1]; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
__st64($__astroCompiler_M, $t71, $t72);
$t73 = $l3 + 168; $t74 = $l5; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255); $__astroCompiler_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroCompiler_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroCompiler_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l3 + 160; $t76 = $l21; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
__st64($__astroCompiler_M, $t75, $t76);
$t77 = C2561::f2561(($l3 + 160) & 0xFFFFFFFF);
$t78 = C2562::f2562($l9, $t77);
$t79 = $t78; $t80 = 1; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255); $__astroCompiler_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroCompiler_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroCompiler_M[$t79 + 3] = chr(($t80 >> 24) & 255);
C3422::f3422(($l3 + 80) & 0xFFFFFFFF, ($l3 + 160) & 0xFFFFFFFF);
$t81 = $l3 + 164; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$l5 = unpack('V', $__astroCompiler_M, $t81)[1];
$t82 = $l3 + 160; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$l14 = unpack('V', $__astroCompiler_M, $t82)[1];
break 10;
} while (false);
$t83 = $l2 + 352; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
C2617::f2617(($l3 + 24) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t83)[1]);
$t84 = $l3 + 28; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$l14 = unpack('V', $__astroCompiler_M, $t84)[1];
$t85 = $l3 + 24; if ($t85 < 0 || $t85 + 1 > $__astroCompiler_N) __oob($t85);
$t86 = ((ord($__astroCompiler_M[$t85])) + 4294967264) & 0xFFFFFFFF;
if ($t86 === 0) { break 4; } elseif ($t86 === 1) { break 2; } elseif ($t86 === 2) { break 3; } else { break 2; }
} while (false);
C2734::f2734(($l3 + 48) & 0xFFFFFFFF, 67, $l1);
break 10;
} while (false);
C11753::f11753(1094512, 40, 1096800);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t87 = $l14 + 32; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$t88 = ((unpack('V', $__astroCompiler_M, $t87)[1]) === 0);
if ($t88) { break 4; }
$l6 = ($l14 + 32) & 0xFFFFFFFF;
$t89 = $l6 + 8; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$t90 = $l13 + 8; $t91 = unpack('V', $__astroCompiler_M, $t89)[1]; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$__astroCompiler_M[$t90] = chr($t91 & 255); $__astroCompiler_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroCompiler_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroCompiler_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l6; if ($t92 < 0 || $t92 + 8 > $__astroCompiler_N) __oob($t92);
$t93 = $l13; $t94 = unpack('P', $__astroCompiler_M, $t92)[1]; if ($t93 < 0 || $t93 + 8 > $__astroCompiler_N) __oob($t93);
__st64($__astroCompiler_M, $t93, $t94);
C3422::f3422(($l3 + 128) & 0xFFFFFFFF, ($l14 + 24) & 0xFFFFFFFF);
C1071::f1071(($l3 + 100) & 0xFFFFFFFF, ($l3 + 128) & 0xFFFFFFFF, $l2);
$t95 = C2937::f2937($l14, $l2);
C2734::f2734(($l3 + 64) & 0xFFFFFFFF, 32, $t95);
$t96 = $l3 + 124; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$t97 = $l11 + 24; $t98 = unpack('V', $__astroCompiler_M, $t96)[1]; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$__astroCompiler_M[$t97] = chr($t98 & 255); $__astroCompiler_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroCompiler_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroCompiler_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$t99 = $l3 + 116; if ($t99 < 0 || $t99 + 8 > $__astroCompiler_N) __oob($t99);
$t100 = $l11 + 16; $t101 = unpack('P', $__astroCompiler_M, $t99)[1]; if ($t100 < 0 || $t100 + 8 > $__astroCompiler_N) __oob($t100);
__st64($__astroCompiler_M, $t100, $t101);
$t102 = $l3 + 108; if ($t102 < 0 || $t102 + 8 > $__astroCompiler_N) __oob($t102);
$t103 = $l11 + 8; $t104 = unpack('P', $__astroCompiler_M, $t102)[1]; if ($t103 < 0 || $t103 + 8 > $__astroCompiler_N) __oob($t103);
__st64($__astroCompiler_M, $t103, $t104);
$t105 = $l3 + 100; if ($t105 < 0 || $t105 + 8 > $__astroCompiler_N) __oob($t105);
$t106 = $l11; $t107 = unpack('P', $__astroCompiler_M, $t105)[1]; if ($t106 < 0 || $t106 + 8 > $__astroCompiler_N) __oob($t106);
__st64($__astroCompiler_M, $t106, $t107);
$t108 = $l3 + 128; if ($t108 < 0 || $t108 + 8 > $__astroCompiler_N) __oob($t108);
$t109 = $l10; $t110 = unpack('P', $__astroCompiler_M, $t108)[1]; if ($t109 < 0 || $t109 + 8 > $__astroCompiler_N) __oob($t109);
__st64($__astroCompiler_M, $t109, $t110);
$t111 = $l3 + 136; if ($t111 < 0 || $t111 + 8 > $__astroCompiler_N) __oob($t111);
$t112 = $l10 + 8; $t113 = unpack('P', $__astroCompiler_M, $t111)[1]; if ($t112 < 0 || $t112 + 8 > $__astroCompiler_N) __oob($t112);
__st64($__astroCompiler_M, $t112, $t113);
$t114 = $l3 + 144; if ($t114 < 0 || $t114 + 8 > $__astroCompiler_N) __oob($t114);
$t115 = $l10 + 16; $t116 = unpack('P', $__astroCompiler_M, $t114)[1]; if ($t115 < 0 || $t115 + 8 > $__astroCompiler_N) __oob($t115);
__st64($__astroCompiler_M, $t115, $t116);
$t117 = $l3 + 151; if ($t117 < 0 || $t117 + 8 > $__astroCompiler_N) __oob($t117);
$t118 = $l10 + 23; $t119 = unpack('P', $__astroCompiler_M, $t117)[1]; if ($t118 < 0 || $t118 + 8 > $__astroCompiler_N) __oob($t118);
__st64($__astroCompiler_M, $t118, $t119);
$t120 = $l3 + 168; $t121 = 1; if ($t120 < 0 || $t120 + 1 > $__astroCompiler_N) __oob($t120);
$__astroCompiler_M[$t120] = chr($t121 & 255);
$t122 = $l3 + 160; $t123 = 0; if ($t122 < 0 || $t122 + 8 > $__astroCompiler_N) __oob($t122);
__st64($__astroCompiler_M, $t122, $t123);
$t124 = $l2 + 352; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$l6 = unpack('V', $__astroCompiler_M, $t124)[1];
$t125 = $l3 + 244; $t126 = 0; if ($t125 < 0 || $t125 + 1 > $__astroCompiler_N) __oob($t125);
$__astroCompiler_M[$t125] = chr($t126 & 255);
$t127 = $l3 + 240; $t128 = 4294967295; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$__astroCompiler_M[$t127] = chr($t128 & 255); $__astroCompiler_M[$t127 + 1] = chr(($t128 >> 8) & 255); $__astroCompiler_M[$t127 + 2] = chr(($t128 >> 16) & 255); $__astroCompiler_M[$t127 + 3] = chr(($t128 >> 24) & 255);
$t129 = $l3 + 228; $t130 = 4294967295; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
$__astroCompiler_M[$t129] = chr($t130 & 255); $__astroCompiler_M[$t129 + 1] = chr(($t130 >> 8) & 255); $__astroCompiler_M[$t129 + 2] = chr(($t130 >> 16) & 255); $__astroCompiler_M[$t129 + 3] = chr(($t130 >> 24) & 255);
$t131 = $l3 + 208; $t132 = 0; if ($t131 < 0 || $t131 + 8 > $__astroCompiler_N) __oob($t131);
__st64($__astroCompiler_M, $t131, $t132);
$t133 = $l3 + 204; $t134 = 0; if ($t133 < 0 || $t133 + 1 > $__astroCompiler_N) __oob($t133);
$__astroCompiler_M[$t133] = chr($t134 & 255);
C1151::f1151(($l3 + 80) & 0xFFFFFFFF, $l6, ($l3 + 160) & 0xFFFFFFFF);
break 2;
} while (false);
$t135 = $l14 + 28; $t136 = 0; if ($t135 < 0 || $t135 + 1 > $__astroCompiler_N) __oob($t135);
$__astroCompiler_M[$t135] = chr($t136 & 255);
$t137 = $l2 + 352; if ($t137 < 0 || $t137 + 4 > $__astroCompiler_N) __oob($t137);
$t138 = $l3 + 172; $t139 = unpack('V', $__astroCompiler_M, $t137)[1]; if ($t138 < 0 || $t138 + 4 > $__astroCompiler_N) __oob($t138);
$__astroCompiler_M[$t138] = chr($t139 & 255); $__astroCompiler_M[$t138 + 1] = chr(($t139 >> 8) & 255); $__astroCompiler_M[$t138 + 2] = chr(($t139 >> 16) & 255); $__astroCompiler_M[$t138 + 3] = chr(($t139 >> 24) & 255);
$t140 = $l3 + 168; $t141 = 0; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$__astroCompiler_M[$t140] = chr($t141 & 255); $__astroCompiler_M[$t140 + 1] = chr(($t141 >> 8) & 255); $__astroCompiler_M[$t140 + 2] = chr(($t141 >> 16) & 255); $__astroCompiler_M[$t140 + 3] = chr(($t141 >> 24) & 255);
$t142 = $l3 + 160; $t143 = 4; if ($t142 < 0 || $t142 + 8 > $__astroCompiler_N) __oob($t142);
__st64($__astroCompiler_M, $t142, $t143);
$t144 = $l14 + 12; if ($t144 < 0 || $t144 + 4 > $__astroCompiler_N) __oob($t144);
$l6 = __mul32((unpack('V', $__astroCompiler_M, $t144)[1]), 36);
$t145 = $l14 + 8; if ($t145 < 0 || $t145 + 4 > $__astroCompiler_N) __oob($t145);
$l5 = unpack('V', $__astroCompiler_M, $t145)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t146 = ($l6 === 0);
if ($t146) { break 2; }
$t147 = $l5 + 32; $t148 = 0; if ($t147 < 0 || $t147 + 1 > $__astroCompiler_N) __oob($t147);
$__astroCompiler_M[$t147] = chr($t148 & 255);
$l6 = ($l6 + 4294967260) & 0xFFFFFFFF;
$l5 = ($l5 + 36) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t149 = $l3 + 128; $t150 = $l2; if ($t149 < 0 || $t149 + 4 > $__astroCompiler_N) __oob($t149);
$__astroCompiler_M[$t149] = chr($t150 & 255); $__astroCompiler_M[$t149 + 1] = chr(($t150 >> 8) & 255); $__astroCompiler_M[$t149 + 2] = chr(($t150 >> 16) & 255); $__astroCompiler_M[$t149 + 3] = chr(($t150 >> 24) & 255);
$t151 = $l3 + 132; $t152 = ($l3 + 160) & 0xFFFFFFFF; if ($t151 < 0 || $t151 + 4 > $__astroCompiler_N) __oob($t151);
$__astroCompiler_M[$t151] = chr($t152 & 255); $__astroCompiler_M[$t151 + 1] = chr(($t152 >> 8) & 255); $__astroCompiler_M[$t151 + 2] = chr(($t152 >> 16) & 255); $__astroCompiler_M[$t151 + 3] = chr(($t152 >> 24) & 255);
C2511::f2511($l14, ($l3 + 128) & 0xFFFFFFFF);
C2734::f2734(($l3 + 64) & 0xFFFFFFFF, 32, $l14);
$t153 = $l3 + 168; if ($t153 < 0 || $t153 + 8 > $__astroCompiler_N) __oob($t153);
$t154 = $l3 + 88; $t155 = unpack('P', $__astroCompiler_M, $t153)[1]; if ($t154 < 0 || $t154 + 8 > $__astroCompiler_N) __oob($t154);
__st64($__astroCompiler_M, $t154, $t155);
$t156 = $l3 + 160; if ($t156 < 0 || $t156 + 8 > $__astroCompiler_N) __oob($t156);
$t157 = $l3 + 80; $t158 = unpack('P', $__astroCompiler_M, $t156)[1]; if ($t157 < 0 || $t157 + 8 > $__astroCompiler_N) __oob($t157);
__st64($__astroCompiler_M, $t157, $t158);
} while (false);
$t159 = $l2 + 352; if ($t159 < 0 || $t159 + 4 > $__astroCompiler_N) __oob($t159);
$l6 = unpack('V', $__astroCompiler_M, $t159)[1];
$t160 = $l3 + 188; $t161 = 2; if ($t160 < 0 || $t160 + 1 > $__astroCompiler_N) __oob($t160);
$__astroCompiler_M[$t160] = chr($t161 & 255);
$t162 = $l1 + 72; if ($t162 < 0 || $t162 + 1 > $__astroCompiler_N) __oob($t162);
$t163 = C1110::f1110($l6, 0, 0, ($l3 + 80) & 0xFFFFFFFF, ($l3 + 160) & 0xFFFFFFFF, ord($__astroCompiler_M[$t162]));
C2734::f2734(($l3 + 48) & 0xFFFFFFFF, 67, $t163);
break 5;
} while (false);
$t164 = $l3 + 40; $t165 = $l8; if ($t164 < 0 || $t164 + 4 > $__astroCompiler_N) __oob($t164);
$__astroCompiler_M[$t164] = chr($t165 & 255); $__astroCompiler_M[$t164 + 1] = chr(($t165 >> 8) & 255); $__astroCompiler_M[$t164 + 2] = chr(($t165 >> 16) & 255); $__astroCompiler_M[$t164 + 3] = chr(($t165 >> 24) & 255);
C1330::f1330(($l3 + 40) & 0xFFFFFFFF);
$t166 = $l3 + 112; $t167 = $l5; if ($t166 < 0 || $t166 + 4 > $__astroCompiler_N) __oob($t166);
$__astroCompiler_M[$t166] = chr($t167 & 255); $__astroCompiler_M[$t166 + 1] = chr(($t167 >> 8) & 255); $__astroCompiler_M[$t166 + 2] = chr(($t167 >> 16) & 255); $__astroCompiler_M[$t166 + 3] = chr(($t167 >> 24) & 255);
$t168 = $l3 + 108; $t169 = $l15; if ($t168 < 0 || $t168 + 4 > $__astroCompiler_N) __oob($t168);
$__astroCompiler_M[$t168] = chr($t169 & 255); $__astroCompiler_M[$t168 + 1] = chr(($t169 >> 8) & 255); $__astroCompiler_M[$t168 + 2] = chr(($t169 >> 16) & 255); $__astroCompiler_M[$t168 + 3] = chr(($t169 >> 24) & 255);
$t170 = $l3 + 104; $t171 = $l16; if ($t170 < 0 || $t170 + 4 > $__astroCompiler_N) __oob($t170);
$__astroCompiler_M[$t170] = chr($t171 & 255); $__astroCompiler_M[$t170 + 1] = chr(($t171 >> 8) & 255); $__astroCompiler_M[$t170 + 2] = chr(($t171 >> 16) & 255); $__astroCompiler_M[$t170 + 3] = chr(($t171 >> 24) & 255);
$t172 = $l3 + 100; $t173 = $l14; if ($t172 < 0 || $t172 + 4 > $__astroCompiler_N) __oob($t172);
$__astroCompiler_M[$t172] = chr($t173 & 255); $__astroCompiler_M[$t172 + 1] = chr(($t173 >> 8) & 255); $__astroCompiler_M[$t172 + 2] = chr(($t173 >> 16) & 255); $__astroCompiler_M[$t172 + 3] = chr(($t173 >> 24) & 255);
$t174 = $l3 + 140; $t175 = $l20; if ($t174 < 0 || $t174 + 4 > $__astroCompiler_N) __oob($t174);
$__astroCompiler_M[$t174] = chr($t175 & 255); $__astroCompiler_M[$t174 + 1] = chr(($t175 >> 8) & 255); $__astroCompiler_M[$t174 + 2] = chr(($t175 >> 16) & 255); $__astroCompiler_M[$t174 + 3] = chr(($t175 >> 24) & 255);
$t176 = $l3 + 136; $t177 = $l19; if ($t176 < 0 || $t176 + 4 > $__astroCompiler_N) __oob($t176);
$__astroCompiler_M[$t176] = chr($t177 & 255); $__astroCompiler_M[$t176 + 1] = chr(($t177 >> 8) & 255); $__astroCompiler_M[$t176 + 2] = chr(($t177 >> 16) & 255); $__astroCompiler_M[$t176 + 3] = chr(($t177 >> 24) & 255);
$t178 = $l3 + 132; $t179 = $l18; if ($t178 < 0 || $t178 + 4 > $__astroCompiler_N) __oob($t178);
$__astroCompiler_M[$t178] = chr($t179 & 255); $__astroCompiler_M[$t178 + 1] = chr(($t179 >> 8) & 255); $__astroCompiler_M[$t178 + 2] = chr(($t179 >> 16) & 255); $__astroCompiler_M[$t178 + 3] = chr(($t179 >> 24) & 255);
$t180 = $l3 + 128; $t181 = $l17; if ($t180 < 0 || $t180 + 4 > $__astroCompiler_N) __oob($t180);
$__astroCompiler_M[$t180] = chr($t181 & 255); $__astroCompiler_M[$t180 + 1] = chr(($t181 >> 8) & 255); $__astroCompiler_M[$t180 + 2] = chr(($t181 >> 16) & 255); $__astroCompiler_M[$t180 + 3] = chr(($t181 >> 24) & 255);
$t182 = C3444::f3444($l9, ($l3 + 128) & 0xFFFFFFFF, 0);
$l6 = $t182;
$t183 = $l2 + 352; if ($t183 < 0 || $t183 + 4 > $__astroCompiler_N) __oob($t183);
$l5 = unpack('V', $__astroCompiler_M, $t183)[1];
$t184 = $l3 + 136; if ($t184 < 0 || $t184 + 8 > $__astroCompiler_N) __oob($t184);
$t185 = $l3 + 168; $t186 = unpack('P', $__astroCompiler_M, $t184)[1]; if ($t185 < 0 || $t185 + 8 > $__astroCompiler_N) __oob($t185);
__st64($__astroCompiler_M, $t185, $t186);
$t187 = $l3 + 128; if ($t187 < 0 || $t187 + 8 > $__astroCompiler_N) __oob($t187);
$t188 = $l3 + 160; $t189 = unpack('P', $__astroCompiler_M, $t187)[1]; if ($t188 < 0 || $t188 + 8 > $__astroCompiler_N) __oob($t188);
__st64($__astroCompiler_M, $t188, $t189);
C2788::f2788(($l3 + 8) & 0xFFFFFFFF, $l5, 0, 0, ($l3 + 160) & 0xFFFFFFFF, $l6);
$t190 = $l3 + 12; if ($t190 < 0 || $t190 + 4 > $__astroCompiler_N) __oob($t190);
C2734::f2734(($l3 + 100) & 0xFFFFFFFF, 0, unpack('V', $__astroCompiler_M, $t190)[1]);
C3381::f3381($l4, ($l3 + 100) & 0xFFFFFFFF, 4);
break 7;
} while (false);
C11809::f11809(1096784);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t191 = $l2 + 352; if ($t191 < 0 || $t191 + 4 > $__astroCompiler_N) __oob($t191);
C2507::f2507(($l3 + 160) & 0xFFFFFFFF, 1096776, 8, unpack('V', $__astroCompiler_M, $t191)[1]);
C3448::f3448(($l3 + 80) & 0xFFFFFFFF, $l9, ($l3 + 160) & 0xFFFFFFFF, 1);
$l5 = 0;
$l14 = 0;
} while (false);
$t192 = $l2 + 352; if ($t192 < 0 || $t192 + 4 > $__astroCompiler_N) __oob($t192);
$t193 = C2776::f2776(unpack('V', $__astroCompiler_M, $t192)[1]);
$l6 = $t193;
$t194 = $l1 + 12; if ($t194 < 0 || $t194 + 4 > $__astroCompiler_N) __oob($t194);
$l15 = unpack('V', $__astroCompiler_M, $t194)[1];
$t195 = $l1 + 12; $t196 = $l6; if ($t195 < 0 || $t195 + 4 > $__astroCompiler_N) __oob($t195);
$__astroCompiler_M[$t195] = chr($t196 & 255); $__astroCompiler_M[$t195 + 1] = chr(($t196 >> 8) & 255); $__astroCompiler_M[$t195 + 2] = chr(($t196 >> 16) & 255); $__astroCompiler_M[$t195 + 3] = chr(($t196 >> 24) & 255);
$t197 = $l1 + 8; if ($t197 < 0 || $t197 + 1 > $__astroCompiler_N) __oob($t197);
$l6 = ord($__astroCompiler_M[$t197]);
$t198 = $l1 + 8; $t199 = 1; if ($t198 < 0 || $t198 + 1 > $__astroCompiler_N) __oob($t198);
$__astroCompiler_M[$t198] = chr($t199 & 255);
do {
do {
do {
do {
$t200 = $l6;
if ($t200 === 0) { break 4; } elseif ($t200 === 1) { break 4; } elseif ($t200 === 2) { break 4; } elseif ($t200 === 3) { break 4; } elseif ($t200 === 4) { break 4; } elseif ($t200 === 5) { break 4; } elseif ($t200 === 6) { break 4; } elseif ($t200 === 7) { break 4; } elseif ($t200 === 8) { break 4; } elseif ($t200 === 9) { break 4; } elseif ($t200 === 10) { break 4; } elseif ($t200 === 11) { break 4; } elseif ($t200 === 12) { break 4; } elseif ($t200 === 13) { break 4; } elseif ($t200 === 14) { break 4; } elseif ($t200 === 15) { break 4; } elseif ($t200 === 16) { break 4; } elseif ($t200 === 17) { break 4; } elseif ($t200 === 18) { break 4; } elseif ($t200 === 19) { break 4; } elseif ($t200 === 20) { break 4; } elseif ($t200 === 21) { break 4; } elseif ($t200 === 22) { break 4; } elseif ($t200 === 23) { break 4; } elseif ($t200 === 24) { break 4; } elseif ($t200 === 25) { break 4; } elseif ($t200 === 26) { break 4; } elseif ($t200 === 27) { break 4; } elseif ($t200 === 28) { break 4; } elseif ($t200 === 29) { break 4; } elseif ($t200 === 30) { break 4; } elseif ($t200 === 31) { break 4; } elseif ($t200 === 32) { break 4; } elseif ($t200 === 33) { break 4; } elseif ($t200 === 34) { break 4; } elseif ($t200 === 35) { break 4; } elseif ($t200 === 36) { break 4; } elseif ($t200 === 37) { break 4; } elseif ($t200 === 38) { break 4; } elseif ($t200 === 39) { break 4; } elseif ($t200 === 40) { break 1; } elseif ($t200 === 41) { break 1; } elseif ($t200 === 42) { break 1; } elseif ($t200 === 43) { break 1; } elseif ($t200 === 44) { break 1; } elseif ($t200 === 45) { break 1; } elseif ($t200 === 46) { break 1; } elseif ($t200 === 47) { break 1; } elseif ($t200 === 48) { break 4; } elseif ($t200 === 49) { break 4; } elseif ($t200 === 50) { break 4; } elseif ($t200 === 51) { break 1; } elseif ($t200 === 52) { break 1; } elseif ($t200 === 53) { break 1; } elseif ($t200 === 54) { break 1; } elseif ($t200 === 55) { break 1; } elseif ($t200 === 56) { break 1; } elseif ($t200 === 57) { break 1; } elseif ($t200 === 58) { break 1; } elseif ($t200 === 59) { break 1; } elseif ($t200 === 60) { break 1; } elseif ($t200 === 61) { break 1; } elseif ($t200 === 62) { break 1; } elseif ($t200 === 63) { break 1; } elseif ($t200 === 64) { break 2; } elseif ($t200 === 65) { break 3; } else { break 1; }
} while (false);
C11813::f11813(1097148, 43, ($l3 + 255) & 0xFFFFFFFF, 1097208, 1106604);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = 19;
break 2;
} while (false);
$t201 = $l15 + 96; $t202 = 1; if ($t201 < 0 || $t201 + 1 > $__astroCompiler_N) __oob($t201);
$__astroCompiler_M[$t201] = chr($t202 & 255);
$l6 = 17;
} while (false);
$t203 = $l2 + 352; if ($t203 < 0 || $t203 + 4 > $__astroCompiler_N) __oob($t203);
$l1 = unpack('V', $__astroCompiler_M, $t203)[1];
C1074::f1074(($l3 + 16) & 0xFFFFFFFF, ($l3 + 80) & 0xFFFFFFFF, $l2);
$t204 = $l3 + 192; $t205 = 0; if ($t204 < 0 || $t204 + 2 > $__astroCompiler_N) __oob($t204);
$__astroCompiler_M[$t204] = chr($t205 & 255); $__astroCompiler_M[$t204 + 1] = chr(($t205 >> 8) & 255);
$t206 = $l3 + 188; $t207 = 4294967295; if ($t206 < 0 || $t206 + 4 > $__astroCompiler_N) __oob($t206);
$__astroCompiler_M[$t206] = chr($t207 & 255); $__astroCompiler_M[$t206 + 1] = chr(($t207 >> 8) & 255); $__astroCompiler_M[$t206 + 2] = chr(($t207 >> 16) & 255); $__astroCompiler_M[$t206 + 3] = chr(($t207 >> 24) & 255);
$t208 = $l3 + 184; $t209 = $l15; if ($t208 < 0 || $t208 + 4 > $__astroCompiler_N) __oob($t208);
$__astroCompiler_M[$t208] = chr($t209 & 255); $__astroCompiler_M[$t208 + 1] = chr(($t209 >> 8) & 255); $__astroCompiler_M[$t208 + 2] = chr(($t209 >> 16) & 255); $__astroCompiler_M[$t208 + 3] = chr(($t209 >> 24) & 255);
$t210 = $l3 + 180; $t211 = $l6; if ($t210 < 0 || $t210 + 1 > $__astroCompiler_N) __oob($t210);
$__astroCompiler_M[$t210] = chr($t211 & 255);
$t212 = $l3 + 176; $t213 = 0; if ($t212 < 0 || $t212 + 4 > $__astroCompiler_N) __oob($t212);
$__astroCompiler_M[$t212] = chr($t213 & 255); $__astroCompiler_M[$t212 + 1] = chr(($t213 >> 8) & 255); $__astroCompiler_M[$t212 + 2] = chr(($t213 >> 16) & 255); $__astroCompiler_M[$t212 + 3] = chr(($t213 >> 24) & 255);
$t214 = $l3 + 168; $t215 = 0; if ($t214 < 0 || $t214 + 1 > $__astroCompiler_N) __oob($t214);
$__astroCompiler_M[$t214] = chr($t215 & 255);
$t216 = $l3 + 164; $t217 = $l5; if ($t216 < 0 || $t216 + 4 > $__astroCompiler_N) __oob($t216);
$__astroCompiler_M[$t216] = chr($t217 & 255); $__astroCompiler_M[$t216 + 1] = chr(($t217 >> 8) & 255); $__astroCompiler_M[$t216 + 2] = chr(($t217 >> 16) & 255); $__astroCompiler_M[$t216 + 3] = chr(($t217 >> 24) & 255);
$t218 = $l3 + 160; $t219 = $l14; if ($t218 < 0 || $t218 + 4 > $__astroCompiler_N) __oob($t218);
$__astroCompiler_M[$t218] = chr($t219 & 255); $__astroCompiler_M[$t218 + 1] = chr(($t219 >> 8) & 255); $__astroCompiler_M[$t218 + 2] = chr(($t219 >> 16) & 255); $__astroCompiler_M[$t218 + 3] = chr(($t219 >> 24) & 255);
$t220 = $l3 + 20; if ($t220 < 0 || $t220 + 4 > $__astroCompiler_N) __oob($t220);
$t221 = $l3 + 172; $t222 = unpack('V', $__astroCompiler_M, $t220)[1]; if ($t221 < 0 || $t221 + 4 > $__astroCompiler_N) __oob($t221);
$__astroCompiler_M[$t221] = chr($t222 & 255); $__astroCompiler_M[$t221 + 1] = chr(($t222 >> 8) & 255); $__astroCompiler_M[$t221 + 2] = chr(($t222 >> 16) & 255); $__astroCompiler_M[$t221 + 3] = chr(($t222 >> 24) & 255);
C1153::f1153(($l3 + 128) & 0xFFFFFFFF, $l1, ($l3 + 160) & 0xFFFFFFFF);
$t223 = C2780::f2780($l1, $l14, $l5, 0, ($l3 + 128) & 0xFFFFFFFF);
C2734::f2734(($l3 + 64) & 0xFFFFFFFF, 32, $t223);
$t224 = $l2 + 352; if ($t224 < 0 || $t224 + 4 > $__astroCompiler_N) __oob($t224);
$l6 = unpack('V', $__astroCompiler_M, $t224)[1];
C1071::f1071(($l3 + 100) & 0xFFFFFFFF, ($l3 + 80) & 0xFFFFFFFF, $l2);
$t225 = $l3 + 124; if ($t225 < 0 || $t225 + 4 > $__astroCompiler_N) __oob($t225);
$t226 = $l11 + 24; $t227 = unpack('V', $__astroCompiler_M, $t225)[1]; if ($t226 < 0 || $t226 + 4 > $__astroCompiler_N) __oob($t226);
$__astroCompiler_M[$t226] = chr($t227 & 255); $__astroCompiler_M[$t226 + 1] = chr(($t227 >> 8) & 255); $__astroCompiler_M[$t226 + 2] = chr(($t227 >> 16) & 255); $__astroCompiler_M[$t226 + 3] = chr(($t227 >> 24) & 255);
$t228 = $l3 + 116; if ($t228 < 0 || $t228 + 8 > $__astroCompiler_N) __oob($t228);
$t229 = $l11 + 16; $t230 = unpack('P', $__astroCompiler_M, $t228)[1]; if ($t229 < 0 || $t229 + 8 > $__astroCompiler_N) __oob($t229);
__st64($__astroCompiler_M, $t229, $t230);
$t231 = $l3 + 108; if ($t231 < 0 || $t231 + 8 > $__astroCompiler_N) __oob($t231);
$t232 = $l11 + 8; $t233 = unpack('P', $__astroCompiler_M, $t231)[1]; if ($t232 < 0 || $t232 + 8 > $__astroCompiler_N) __oob($t232);
__st64($__astroCompiler_M, $t232, $t233);
$t234 = $l3 + 100; if ($t234 < 0 || $t234 + 8 > $__astroCompiler_N) __oob($t234);
$t235 = $l11; $t236 = unpack('P', $__astroCompiler_M, $t234)[1]; if ($t235 < 0 || $t235 + 8 > $__astroCompiler_N) __oob($t235);
__st64($__astroCompiler_M, $t235, $t236);
$t237 = C1098::f1098(1096229, 7);
$l5 = $t237;
$t238 = $l3 + 128; if ($t238 < 0 || $t238 + 8 > $__astroCompiler_N) __oob($t238);
$t239 = $l10; $t240 = unpack('P', $__astroCompiler_M, $t238)[1]; if ($t239 < 0 || $t239 + 8 > $__astroCompiler_N) __oob($t239);
__st64($__astroCompiler_M, $t239, $t240);
$t241 = $l3 + 136; if ($t241 < 0 || $t241 + 8 > $__astroCompiler_N) __oob($t241);
$t242 = $l10 + 8; $t243 = unpack('P', $__astroCompiler_M, $t241)[1]; if ($t242 < 0 || $t242 + 8 > $__astroCompiler_N) __oob($t242);
__st64($__astroCompiler_M, $t242, $t243);
$t244 = $l3 + 144; if ($t244 < 0 || $t244 + 8 > $__astroCompiler_N) __oob($t244);
$t245 = $l10 + 16; $t246 = unpack('P', $__astroCompiler_M, $t244)[1]; if ($t245 < 0 || $t245 + 8 > $__astroCompiler_N) __oob($t245);
__st64($__astroCompiler_M, $t245, $t246);
$t247 = $l3 + 151; if ($t247 < 0 || $t247 + 8 > $__astroCompiler_N) __oob($t247);
$t248 = $l10 + 23; $t249 = unpack('P', $__astroCompiler_M, $t247)[1]; if ($t248 < 0 || $t248 + 8 > $__astroCompiler_N) __oob($t248);
__st64($__astroCompiler_M, $t248, $t249);
$t250 = $l3 + 168; $t251 = 1; if ($t250 < 0 || $t250 + 1 > $__astroCompiler_N) __oob($t250);
$__astroCompiler_M[$t250] = chr($t251 & 255);
$t252 = $l3 + 160; $t253 = 0; if ($t252 < 0 || $t252 + 8 > $__astroCompiler_N) __oob($t252);
__st64($__astroCompiler_M, $t252, $t253);
$t254 = $l3 + 244; $t255 = 0; if ($t254 < 0 || $t254 + 1 > $__astroCompiler_N) __oob($t254);
$__astroCompiler_M[$t254] = chr($t255 & 255);
$t256 = $l3 + 240; $t257 = 4294967295; if ($t256 < 0 || $t256 + 4 > $__astroCompiler_N) __oob($t256);
$__astroCompiler_M[$t256] = chr($t257 & 255); $__astroCompiler_M[$t256 + 1] = chr(($t257 >> 8) & 255); $__astroCompiler_M[$t256 + 2] = chr(($t257 >> 16) & 255); $__astroCompiler_M[$t256 + 3] = chr(($t257 >> 24) & 255);
$t258 = $l3 + 228; $t259 = 4294967295; if ($t258 < 0 || $t258 + 4 > $__astroCompiler_N) __oob($t258);
$__astroCompiler_M[$t258] = chr($t259 & 255); $__astroCompiler_M[$t258 + 1] = chr(($t259 >> 8) & 255); $__astroCompiler_M[$t258 + 2] = chr(($t259 >> 16) & 255); $__astroCompiler_M[$t258 + 3] = chr(($t259 >> 24) & 255);
$t260 = $l3 + 224; $t261 = $l5; if ($t260 < 0 || $t260 + 4 > $__astroCompiler_N) __oob($t260);
$__astroCompiler_M[$t260] = chr($t261 & 255); $__astroCompiler_M[$t260 + 1] = chr(($t261 >> 8) & 255); $__astroCompiler_M[$t260 + 2] = chr(($t261 >> 16) & 255); $__astroCompiler_M[$t260 + 3] = chr(($t261 >> 24) & 255);
$t262 = $l3 + 220; $t263 = 7; if ($t262 < 0 || $t262 + 4 > $__astroCompiler_N) __oob($t262);
$__astroCompiler_M[$t262] = chr($t263 & 255); $__astroCompiler_M[$t262 + 1] = chr(($t263 >> 8) & 255); $__astroCompiler_M[$t262 + 2] = chr(($t263 >> 16) & 255); $__astroCompiler_M[$t262 + 3] = chr(($t263 >> 24) & 255);
$t264 = $l3 + 216; $t265 = 1096229; if ($t264 < 0 || $t264 + 4 > $__astroCompiler_N) __oob($t264);
$__astroCompiler_M[$t264] = chr($t265 & 255); $__astroCompiler_M[$t264 + 1] = chr(($t265 >> 8) & 255); $__astroCompiler_M[$t264 + 2] = chr(($t265 >> 16) & 255); $__astroCompiler_M[$t264 + 3] = chr(($t265 >> 24) & 255);
$t266 = $l3 + 208; $t267 = 0; if ($t266 < 0 || $t266 + 8 > $__astroCompiler_N) __oob($t266);
__st64($__astroCompiler_M, $t266, $t267);
$t268 = $l3 + 204; $t269 = 0; if ($t268 < 0 || $t268 + 1 > $__astroCompiler_N) __oob($t268);
$__astroCompiler_M[$t268] = chr($t269 & 255);
C1151::f1151(($l3 + 128) & 0xFFFFFFFF, $l6, ($l3 + 160) & 0xFFFFFFFF);
$t270 = $l3 + 188; $t271 = 2; if ($t270 < 0 || $t270 + 1 > $__astroCompiler_N) __oob($t270);
$__astroCompiler_M[$t270] = chr($t271 & 255);
$t272 = C1110::f1110($l6, 0, 0, ($l3 + 128) & 0xFFFFFFFF, ($l3 + 160) & 0xFFFFFFFF, 0);
C2734::f2734(($l3 + 48) & 0xFFFFFFFF, 67, $t272);
} while (false);
$t273 = $l3 + 76; if ($t273 < 0 || $t273 + 4 > $__astroCompiler_N) __oob($t273);
$l20 = unpack('V', $__astroCompiler_M, $t273)[1];
$t274 = $l3 + 72; if ($t274 < 0 || $t274 + 4 > $__astroCompiler_N) __oob($t274);
$l19 = unpack('V', $__astroCompiler_M, $t274)[1];
$t275 = $l3 + 68; if ($t275 < 0 || $t275 + 4 > $__astroCompiler_N) __oob($t275);
$l18 = unpack('V', $__astroCompiler_M, $t275)[1];
$t276 = $l3 + 64; if ($t276 < 0 || $t276 + 4 > $__astroCompiler_N) __oob($t276);
$l17 = unpack('V', $__astroCompiler_M, $t276)[1];
} while (false);
$t277 = $l3 + 60; if ($t277 < 0 || $t277 + 4 > $__astroCompiler_N) __oob($t277);
$l5 = unpack('V', $__astroCompiler_M, $t277)[1];
$t278 = $l3 + 56; if ($t278 < 0 || $t278 + 4 > $__astroCompiler_N) __oob($t278);
$l15 = unpack('V', $__astroCompiler_M, $t278)[1];
$t279 = $l3 + 52; if ($t279 < 0 || $t279 + 4 > $__astroCompiler_N) __oob($t279);
$l16 = unpack('V', $__astroCompiler_M, $t279)[1];
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$t280 = $l3 + 48; if ($t280 < 0 || $t280 + 4 > $__astroCompiler_N) __oob($t280);
$l14 = unpack('V', $__astroCompiler_M, $t280)[1];
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l3 + 256) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
