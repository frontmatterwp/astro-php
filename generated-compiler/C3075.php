<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3075 {
public static function f3075($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 160) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 26);
if ($t1) { break 1; }
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$l5 = ($l4 + 8) & 0xFFFFFFFF;
do {
do {
do {
$t3 = $l0 + 36; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ord($__astroCompiler_M[$t3]);
if ($t4) { break 1; }
$t5 = $l0 + 38; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = (((ord($__astroCompiler_M[$t5])) & 1) === 0);
if ($t6) { break 2; }
} while (false);
$t7 = C3073::f3073($l0, $l5, $l2);
$t8 = ($t7 === 0);
if ($t8) { break 2; }
break 4;
} while (false);
$t9 = C3074::f3074($l0, $l5, $l2);
$t10 = $t9;
if ($t10) { break 3; }
} while (false);
$t11 = $l4 + 8; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = ((ord($__astroCompiler_M[$t11])) !== 7);
if ($t12) { break 3; }
$t13 = $l4 + 12; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l5 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l5 + 8; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = $l5 + 12; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = C2943::f2943(unpack('V', $__astroCompiler_M, $t14)[1], unpack('V', $__astroCompiler_M, $t15)[1]);
$l6 = $t16;
$t17 = (($l6 & 255) === 255);
if ($t17) { break 3; }
$t18 = C3071::f3071($l0, $l5, $l6, $l2);
$t19 = $t18;
if ($t19) { break 2; }
break 3;
} while (false);
C11753::f11753(1094512, 40, 1101792);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t20 = $l0 + 40; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$t21 = ((ord($__astroCompiler_M[$t20])) === 0);
if ($t21) { break 1; }
$t22 = $l2 + 352; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l7 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = $l3 + 152; $t24 = 0; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l3 + 144; $t26 = 4294967296; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
__st64($__astroCompiler_M, $t25, $t26);
$l8 = ($l4 + 28) & 0xFFFFFFFF;
$t27 = $l4 + 32; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l9 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = $l4 + 28; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l10 = unpack('V', $__astroCompiler_M, $t28)[1];
$l11 = 0;
$l12 = 1;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 2;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l17 = (($l11 > $l9)) ? $l11 : $l9;
$l5 = $l11;
$l18 = $l13;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
$t29 = ($l5 !== $l17);
if ($t29) { break 1; }
$t30 = $l3 + 148; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l6 = unpack('V', $__astroCompiler_M, $t30)[1];
do {
$t31 = $l3 + 152; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l5 = unpack('V', $__astroCompiler_M, $t31)[1];
$t32 = ($l5 === 0);
if ($t32) { break 1; }
$l19 = ((($l6 + $l5) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$t33 = ($l19 === 0);
if ($t33) { break 1; }
$t34 = $l19; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$t35 = ((ord($__astroCompiler_M[$t34])) !== 32);
if ($t35) { break 1; }
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t36 = $l3 + 152; $t37 = $l5; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
} while (false);
C2474::f2474(($l3 + 16) & 0xFFFFFFFF, $l6, $l5, $l7);
$t38 = ($l9 === 0);
if ($t38) { break 2; }
$l5 = ($l10 + (($l9 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t39 = ((($l5 + 4294967264) & 0xFFFFFFFF) === 0);
if ($t39) { break 2; }
$t40 = $l3 + 16; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l6 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = $l3 + 20; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$t42 = (($l5 + 4294967276) & 0xFFFFFFFF); $t43 = unpack('V', $__astroCompiler_M, $t41)[1]; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = (($l5 + 4294967272) & 0xFFFFFFFF); $t45 = $l6; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
do {
$t46 = (($l18 & 1) === 0);
if ($t46) { break 1; }
$t47 = $l4 + 48; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$t48 = ($l9 < (unpack('V', $__astroCompiler_M, $t47)[1]));
if ($t48) { break 4; }
$t49 = $l3 + 64; $t50 = $l5; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l3 + 60; $t52 = $l10; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroCompiler_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroCompiler_M[$t51 + 3] = chr(($t52 >> 24) & 255);
C1025::f1025(($l4 + 44) & 0xFFFFFFFF, ($l3 + 60) & 0xFFFFFFFF);
C1051::f1051($l8);
} while (false);
C20::f20(($l3 + 144) & 0xFFFFFFFF);
break 8;
} while (false);
$l20 = ($l5 + 1) & 0xFFFFFFFF;
$l6 = ($l10 + (($l5 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t53 = $l6 + 12; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l21 = unpack('V', $__astroCompiler_M, $t53)[1];
$t54 = $l6 + 8; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l19 = unpack('V', $__astroCompiler_M, $t54)[1];
do {
$t55 = $l5;
if ($t55) { break 1; }
$l13 = $l18;
$l22 = $l16;
break 6;
} while (false);
do {
do {
do {
do {
do {
$t56 = (($l16 & 255) === 2);
if ($t56) { break 1; }
$l5 = ($l6 + 4294967264) & 0xFFFFFFFF;
$t57 = $l5; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$t58 = $l6; $t59 = unpack('V', $__astroCompiler_M, $t57)[1]; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l5; $t61 = -1; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
__st64($__astroCompiler_M, $t60, $t61);
$t62 = (($l16 & 1) === 0);
if ($t62) { break 2; }
$l5 = 0;
$l6 = ($l21 - ((int)(($l21 !== 0)))) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t63 = ($l6 === $l5);
if ($t63) { break 9; }
$t64 = (($l19 + $l5) & 0xFFFFFFFF); if ($t64 < 0 || $t64 + 2 > $__astroCompiler_N) __oob($t64);
$t65 = (((ord($__astroCompiler_M[$t64]) | (ord($__astroCompiler_M[$t64 + 1]) << 8))) === 12074);
if ($t65) { break 4; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t66 = $l3 + 148; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$t67 = $l3 + 152; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
C2474::f2474(($l3 + 40) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t66)[1], unpack('V', $__astroCompiler_M, $t67)[1], $l7);
$t68 = $l3 + 40; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
$t69 = (((($l10 + (($l11 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967272) & 0xFFFFFFFF); $t70 = unpack('P', $__astroCompiler_M, $t68)[1]; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
__st64($__astroCompiler_M, $t69, $t70);
$l12 = 0;
$t71 = $l3 + 152; $t72 = 0; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$l22 = 2;
break 9;
} while (false);
$l5 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t73 = ($l21 === $l5);
if ($t73) { break 7; }
do {
$t74 = (($l19 + $l5) & 0xFFFFFFFF); if ($t74 < 0 || $t74 + 1 > $__astroCompiler_N) __oob($t74);
$t75 = ((ord($__astroCompiler_M[$t74])) + 4294967286) & 0xFFFFFFFF;
if ($t75 === 0) { break 4; } elseif ($t75 === 1) { break 1; } elseif ($t75 === 2) { break 1; } elseif ($t75 === 3) { break 4; } else { break 1; }
} while (false);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = ($l5 + 2) & 0xFFFFFFFF;
break 2;
} while (false);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
} while (false);
$l13 = 1;
C3076::f3076(($l3 + 144) & 0xFFFFFFFF, $l12 & 1);
C799::f799(($l3 + 48) & 0xFFFFFFFF, $l5, $l19, $l21, 1110292);
$l22 = 2;
$t76 = $l3 + 52; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$l21 = unpack('V', $__astroCompiler_M, $t76)[1];
$t77 = $l3 + 48; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$l19 = unpack('V', $__astroCompiler_M, $t77)[1];
break 5;
} while (false);
C11809::f11809(1110204);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1110220, 55, 1110276);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l18 = 1;
$l5 = $l20;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l6 = $l15;
do {
$t78 = ($l5 < $l21);
if ($t78) { break 1; }
$l11 = $l20;
$l15 = $l6;
$l16 = $l22;
continue 3;
} while (false);
do {
do {
do {
do {
do {
do {
do {
$l17 = ($l19 + $l5) & 0xFFFFFFFF;
$t79 = $l17; if ($t79 < 0 || $t79 + 1 > $__astroCompiler_N) __oob($t79);
$l11 = ord($__astroCompiler_M[$t79]);
$t80 = ($l11 === 92);
if ($t80) { break 1; }
do {
$t81 = ($l11 === 34);
if ($t81) { break 1; }
$t82 = ($l11 === 39);
if ($t82) { break 1; }
$t83 = $l6 & 255;
if ($t83) { break 6; }
$l15 = ($l11 + 4294967287) & 0xFFFFFFFF;
$t84 = ($l15 <= 23);
if ($t84) { break 5; }
break 7;
} while (false);
$l15 = $l6 & 255;
$t85 = $l15;
if ($t85) { break 2; }
$l15 = $l11;
break 7;
} while (false);
$l17 = ($l5 + 1) & 0xFFFFFFFF;
$t86 = ($l17 < $l21);
if ($t86) { break 2; }
break 4;
} while (false);
$l15 = (($l11 === $l15)) ? 0 : $l6;
break 5;
} while (false);
$l15 = $l6;
do {
do {
do {
do {
do {
$t87 = (($l19 + $l17) & 0xFFFFFFFF); if ($t87 < 0 || $t87 + 1 > $__astroCompiler_N) __oob($t87);
$l17 = ord($__astroCompiler_M[$t87]);
$t88 = ($l17 + 4294967186) & 0xFFFFFFFF;
if ($t88 === 0) { break 2; } elseif ($t88 === 1) { break 9; } elseif ($t88 === 2) { break 9; } elseif ($t88 === 3) { break 9; } elseif ($t88 === 4) { break 3; } else { break 1; }
} while (false);
do {
$t89 = ($l17 === 34);
if ($t89) { break 1; }
$t90 = ($l17 === 92);
if ($t90) { break 1; }
$t91 = ($l17 !== 39);
if ($t91) { break 7; }
} while (false);
$t92 = $l3 + 60; $t93 = 8589934592; if ($t92 < 0 || $t92 + 8 > $__astroCompiler_N) __oob($t92);
__st64($__astroCompiler_M, $t92, $t93);
$t94 = $l3 + 68; $t95 = (($l17 << (8 & 31)) & 0xFFFFFFFF) | 92; if ($t94 < 0 || $t94 + 2 > $__astroCompiler_N) __oob($t94);
$__astroCompiler_M[$t94] = chr($t95 & 255); $__astroCompiler_M[$t94 + 1] = chr(($t95 >> 8) & 255);
C3375::f3375(($l3 + 144) & 0xFFFFFFFF, ($l3 + 60) & 0xFFFFFFFF);
break 4;
} while (false);
$t96 = $l6 & 255;
if ($t96) { break 5; }
break 2;
} while (false);
$t97 = $l6 & 255;
if ($t97) { break 4; }
} while (false);
C3076::f3076(($l3 + 144) & 0xFFFFFFFF, $l12 & 1);
} while (false);
$l5 = ($l5 + 2) & 0xFFFFFFFF;
$l15 = $l6;
continue 5;
} while (false);
$t98 = ((((1 << ($l15 & 31)) & 0xFFFFFFFF) & 8388635) === 0);
if ($t98) { break 2; }
C3076::f3076(($l3 + 144) & 0xFFFFFFFF, $l12 & 1);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l15 = $l6;
continue 4;
} while (false);
$l15 = $l6;
break 2;
} while (false);
$l15 = 0;
do {
do {
do {
do {
do {
$t99 = ($l11 + 4294967256) & 0xFFFFFFFF;
if ($t99 === 0) { break 3; } elseif ($t99 === 1) { break 4; } elseif ($t99 === 2) { break 6; } elseif ($t99 === 3) { break 6; } elseif ($t99 === 4) { break 2; } elseif ($t99 === 5) { break 6; } elseif ($t99 === 6) { break 6; } elseif ($t99 === 7) { break 5; } else { break 1; }
} while (false);
do {
$t100 = ($l11 + 4294967173) & 0xFFFFFFFF;
if ($t100 === 0) { break 2; } elseif ($t100 === 1) { break 6; } elseif ($t100 === 2) { break 2; } else { break 1; }
} while (false);
$t101 = ($l11 !== 59);
if ($t101) { break 5; }
} while (false);
$t102 = $l3 + 152; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$l6 = unpack('V', $__astroCompiler_M, $t102)[1];
$t103 = ($l6 === 0);
if ($t103) { break 4; }
$t104 = $l3 + 148; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$l17 = ((((unpack('V', $__astroCompiler_M, $t104)[1]) + $l6) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$t105 = ($l17 === 0);
if ($t105) { break 4; }
$t106 = $l17; if ($t106 < 0 || $t106 + 1 > $__astroCompiler_N) __oob($t106);
$t107 = ((ord($__astroCompiler_M[$t106])) !== 32);
if ($t107) { break 4; }
$t108 = $l3 + 152; $t109 = ($l6 + 4294967295) & 0xFFFFFFFF; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$__astroCompiler_M[$t108] = chr($t109 & 255); $__astroCompiler_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroCompiler_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroCompiler_M[$t108 + 3] = chr(($t109 >> 24) & 255);
break 4;
} while (false);
$l14 = ($l14 + 1) & 0xFFFFFFFF;
break 3;
} while (false);
$l14 = ($l14 + 4294967295) & 0xFFFFFFFF;
break 2;
} while (false);
$l18 = ($l5 + 1) & 0xFFFFFFFF;
$t110 = ($l18 >= $l21);
if ($t110) { break 1; }
do {
do {
do {
do {
do {
do {
do {
$t111 = (($l19 + $l18) & 0xFFFFFFFF); if ($t111 < 0 || $t111 + 1 > $__astroCompiler_N) __oob($t111);
$l18 = ord($__astroCompiler_M[$t111]);
$t112 = ($l18 === 47);
if ($t112) { break 1; }
$t113 = ($l18 !== 42);
if ($t113) { break 8; }
$l16 = 1;
$l15 = ($l5 + 2) & 0xFFFFFFFF;
$t114 = ($l15 < $l21);
if ($t114) { break 2; }
$l15 = 0;
break 7;
} while (false);
$t115 = $l14;
if ($t115) { break 7; }
$t116 = ($l5 === 0);
if ($t116) { break 4; }
$t117 = (($l17 + 4294967295) & 0xFFFFFFFF); if ($t117 < 0 || $t117 + 1 > $__astroCompiler_N) __oob($t117);
$t118 = ((ord($__astroCompiler_M[$t117])) !== 58);
if ($t118) { break 4; }
$l14 = 0;
break 2;
} while (false);
$t119 = (($l19 + $l15) & 0xFFFFFFFF); if ($t119 < 0 || $t119 + 1 > $__astroCompiler_N) __oob($t119);
$t120 = ((ord($__astroCompiler_M[$t119])) !== 33);
if ($t120) { break 2; }
} while (false);
$l15 = 0;
break 5;
} while (false);
C799::f799(($l3 + 24) & 0xFFFFFFFF, $l15, $l19, $l21, 1110308);
$l15 = 0;
$t121 = $l3 + 28; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$l11 = unpack('V', $__astroCompiler_M, $t121)[1];
$l18 = ($l11 - ((int)(($l11 !== 0)))) & 0xFFFFFFFF;
$t122 = $l3 + 24; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$l23 = unpack('V', $__astroCompiler_M, $t122)[1];
$l11 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l17 = ($l23 + $l11) & 0xFFFFFFFF;
$t123 = ($l18 === $l11);
if ($t123) { break 4; }
do {
$t124 = $l17; if ($t124 < 0 || $t124 + 2 > $__astroCompiler_N) __oob($t124);
$t125 = (((ord($__astroCompiler_M[$t124]) | (ord($__astroCompiler_M[$t124 + 1]) << 8))) === 12074);
if ($t125) { break 1; }
$l11 = ($l11 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
C3076::f3076(($l3 + 144) & 0xFFFFFFFF, $l12 & 1);
$l11 = ($l11 + 4) & 0xFFFFFFFF;
break 2;
} while (false);
C799::f799(($l3 + 32) & 0xFFFFFFFF, ($l5 + 2) & 0xFFFFFFFF, $l19, $l21, 1110324);
$l15 = 0;
$t126 = $l3 + 36; if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
$l17 = unpack('V', $__astroCompiler_M, $t126)[1];
$t127 = $l3 + 32; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$l18 = unpack('V', $__astroCompiler_M, $t127)[1];
$l11 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t128 = ($l17 !== $l11);
if ($t128) { break 1; }
$l11 = $l20;
$l14 = 0;
$l16 = 0;
continue 7;
} while (false);
do {
do {
$t129 = (($l18 + $l11) & 0xFFFFFFFF); if ($t129 < 0 || $t129 + 1 > $__astroCompiler_N) __oob($t129);
$t130 = ((ord($__astroCompiler_M[$t129])) + 4294967286) & 0xFFFFFFFF;
if ($t130 === 0) { break 2; } elseif ($t130 === 1) { break 1; } elseif ($t130 === 2) { break 1; } elseif ($t130 === 3) { break 2; } else { break 1; }
} while (false);
$l11 = ($l11 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
C3076::f3076(($l3 + 144) & 0xFFFFFFFF, $l12 & 1);
$l11 = ($l11 + 3) & 0xFFFFFFFF;
} while (false);
$l5 = ($l11 + $l5) & 0xFFFFFFFF;
$l15 = $l6;
continue 3;
} while (false);
$l11 = $l20;
continue 3;
} while (false);
C3077::f3077(($l3 + 144) & 0xFFFFFFFF, $l11);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t131 = $l0 + 39; if ($t131 < 0 || $t131 + 1 > $__astroCompiler_N) __oob($t131);
$t132 = ((ord($__astroCompiler_M[$t131])) === 0);
if ($t132) { break 1; }
$t133 = $l1 + 4; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$t134 = $l2 + 352; if ($t134 < 0 || $t134 + 4 > $__astroCompiler_N) __oob($t134);
$l5 = unpack('V', $__astroCompiler_M, $t134)[1];
C2621::f2621(($l3 + 60) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t133)[1], $l5);
$t135 = $l3 + 76; if ($t135 < 0 || $t135 + 4 > $__astroCompiler_N) __oob($t135);
$l11 = unpack('V', $__astroCompiler_M, $t135)[1];
$t136 = $l3 + 72; if ($t136 < 0 || $t136 + 4 > $__astroCompiler_N) __oob($t136);
$l15 = unpack('V', $__astroCompiler_M, $t136)[1];
$t137 = $l3 + 68; if ($t137 < 0 || $t137 + 1 > $__astroCompiler_N) __oob($t137);
$l21 = ord($__astroCompiler_M[$t137]);
$t138 = $l3 + 64; if ($t138 < 0 || $t138 + 4 > $__astroCompiler_N) __oob($t138);
$l17 = unpack('V', $__astroCompiler_M, $t138)[1];
$t139 = $l3 + 60; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
$l12 = unpack('V', $__astroCompiler_M, $t139)[1];
$t140 = $l3 + 104; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$l6 = unpack('V', $__astroCompiler_M, $t140)[1];
$t141 = $l3 + 108; if ($t141 < 0 || $t141 + 4 > $__astroCompiler_N) __oob($t141);
$l18 = unpack('V', $__astroCompiler_M, $t141)[1];
$t142 = $l3 + 84; if ($t142 < 0 || $t142 + 4 > $__astroCompiler_N) __oob($t142);
$l23 = unpack('V', $__astroCompiler_M, $t142)[1];
$t143 = $l3 + 80; if ($t143 < 0 || $t143 + 4 > $__astroCompiler_N) __oob($t143);
$l16 = unpack('V', $__astroCompiler_M, $t143)[1];
$t144 = $l3 + 88; if ($t144 < 0 || $t144 + 4 > $__astroCompiler_N) __oob($t144);
$l19 = unpack('V', $__astroCompiler_M, $t144)[1];
$t145 = $l3 + 92; if ($t145 < 0 || $t145 + 4 > $__astroCompiler_N) __oob($t145);
$l20 = unpack('V', $__astroCompiler_M, $t145)[1];
C1182::f1182(($l3 + 144) & 0xFFFFFFFF, $l20, $l5);
$t146 = $l3 + 68; $t147 = ($l19 + (($l20 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t146 < 0 || $t146 + 4 > $__astroCompiler_N) __oob($t146);
$__astroCompiler_M[$t146] = chr($t147 & 255); $__astroCompiler_M[$t146 + 1] = chr(($t147 >> 8) & 255); $__astroCompiler_M[$t146 + 2] = chr(($t147 >> 16) & 255); $__astroCompiler_M[$t146 + 3] = chr(($t147 >> 24) & 255);
$t148 = $l3 + 64; $t149 = $l19; if ($t148 < 0 || $t148 + 4 > $__astroCompiler_N) __oob($t148);
$__astroCompiler_M[$t148] = chr($t149 & 255); $__astroCompiler_M[$t148 + 1] = chr(($t149 >> 8) & 255); $__astroCompiler_M[$t148 + 2] = chr(($t149 >> 16) & 255); $__astroCompiler_M[$t148 + 3] = chr(($t149 >> 24) & 255);
$t150 = $l3 + 60; $t151 = $l2; if ($t150 < 0 || $t150 + 4 > $__astroCompiler_N) __oob($t150);
$__astroCompiler_M[$t150] = chr($t151 & 255); $__astroCompiler_M[$t150 + 1] = chr(($t151 >> 8) & 255); $__astroCompiler_M[$t150 + 2] = chr(($t151 >> 16) & 255); $__astroCompiler_M[$t150 + 3] = chr(($t151 >> 24) & 255);
C1418::f1418(($l3 + 144) & 0xFFFFFFFF, ($l3 + 60) & 0xFFFFFFFF, $l5);
C1184::f1184(($l3 + 8) & 0xFFFFFFFF, $l5, $l16, $l23, ($l3 + 144) & 0xFFFFFFFF);
$t152 = $l3 + 12; if ($t152 < 0 || $t152 + 4 > $__astroCompiler_N) __oob($t152);
$t153 = $l3 + 76; $t154 = unpack('V', $__astroCompiler_M, $t152)[1]; if ($t153 < 0 || $t153 + 4 > $__astroCompiler_N) __oob($t153);
$__astroCompiler_M[$t153] = chr($t154 & 255); $__astroCompiler_M[$t153 + 1] = chr(($t154 >> 8) & 255); $__astroCompiler_M[$t153 + 2] = chr(($t154 >> 16) & 255); $__astroCompiler_M[$t153 + 3] = chr(($t154 >> 24) & 255);
$t155 = $l3 + 72; $t156 = 10; if ($t155 < 0 || $t155 + 1 > $__astroCompiler_N) __oob($t155);
$__astroCompiler_M[$t155] = chr($t156 & 255);
$t157 = $l3 + 68; $t158 = ($l6 + (($l18 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t157 < 0 || $t157 + 4 > $__astroCompiler_N) __oob($t157);
$__astroCompiler_M[$t157] = chr($t158 & 255); $__astroCompiler_M[$t157 + 1] = chr(($t158 >> 8) & 255); $__astroCompiler_M[$t157 + 2] = chr(($t158 >> 16) & 255); $__astroCompiler_M[$t157 + 3] = chr(($t158 >> 24) & 255);
$t159 = $l3 + 64; $t160 = $l6; if ($t159 < 0 || $t159 + 4 > $__astroCompiler_N) __oob($t159);
$__astroCompiler_M[$t159] = chr($t160 & 255); $__astroCompiler_M[$t159 + 1] = chr(($t160 >> 8) & 255); $__astroCompiler_M[$t159 + 2] = chr(($t160 >> 16) & 255); $__astroCompiler_M[$t159 + 3] = chr(($t160 >> 24) & 255);
$t161 = $l3 + 60; $t162 = 1; if ($t161 < 0 || $t161 + 4 > $__astroCompiler_N) __oob($t161);
$__astroCompiler_M[$t161] = chr($t162 & 255); $__astroCompiler_M[$t161 + 1] = chr(($t162 >> 8) & 255); $__astroCompiler_M[$t161 + 2] = chr(($t162 >> 16) & 255); $__astroCompiler_M[$t161 + 3] = chr(($t162 >> 24) & 255);
C1135::f1135(($l3 + 128) & 0xFFFFFFFF, $l5, ($l3 + 60) & 0xFFFFFFFF);
$t163 = C1095::f1095($l5, $l12, $l17, $l21, $l15, $l11, ($l3 + 128) & 0xFFFFFFFF);
$t164 = $l1 + 4; $t165 = $t163; if ($t164 < 0 || $t164 + 4 > $__astroCompiler_N) __oob($t164);
$__astroCompiler_M[$t164] = chr($t165 & 255); $__astroCompiler_M[$t164 + 1] = chr(($t165 >> 8) & 255); $__astroCompiler_M[$t164 + 2] = chr(($t165 >> 16) & 255); $__astroCompiler_M[$t164 + 3] = chr(($t165 >> 24) & 255);
$t166 = $l1; $t167 = 15; if ($t166 < 0 || $t166 + 1 > $__astroCompiler_N) __oob($t166);
$__astroCompiler_M[$t166] = chr($t167 & 255);
} while (false);
$__astroCompiler_G0 = ($l3 + 160) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
