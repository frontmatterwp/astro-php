<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3686 {
public static function f3686($l0, $l1, $l2, $l3) {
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
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l4 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
do {
do {
do {
do {
do {
do {
$t0 = ($l3 === 0);
if ($t0) { break 1; }
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l5 = ord($__astroCompiler_M[$t1]);
$t2 = $l2; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l6 = ord($__astroCompiler_M[$t2]);
$t3 = $l4 + 16; $t4 = 1; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$l7 = ($l2 + $l3) & 0xFFFFFFFF;
$t5 = $l4 + 12; $t6 = $l7; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 8; $t8 = $l2; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$l1 = 1;
$l8 = 1;
$l9 = $l6;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t9 = $l1;
if ($t9) { break 1; }
C5932::f5932($l4, ($l4 + 8) & 0xFFFFFFFF);
$t10 = $l4 + 1; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$l10 = ord($__astroCompiler_M[$t10]);
$t11 = $l4; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$l11 = ord($__astroCompiler_M[$t11]);
break 2;
} while (false);
$t12 = $l4 + 16; $t13 = 0; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l4 + 8; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l11 = unpack('V', $__astroCompiler_M, $t14)[1];
$l12 = ($l11 + $l1) & 0xFFFFFFFF;
$t15 = $l4 + 12; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l10 = unpack('V', $__astroCompiler_M, $t15)[1];
$l13 = ($l10 - $l11) & 0xFFFFFFFF;
$l11 = (int)(($l1 < $l13));
$t16 = $l4 + 8; $t17 = ($l11) ? (($l12 + 1) & 0xFFFFFFFF) : $l10; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = ($l1 >= $l13);
if ($t18) { break 1; }
$t19 = $l12; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$l10 = ord($__astroCompiler_M[$t19]);
} while (false);
do {
$t20 = (($l11 & 1) === 0);
if ($t20) { break 1; }
$l9 = ((($l9 << (1 & 31)) & 0xFFFFFFFF) + ($l10 & 255)) & 0xFFFFFFFF;
$l8 = ($l8 << (1 & 31)) & 0xFFFFFFFF;
$t21 = $l4 + 16; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l1 = unpack('V', $__astroCompiler_M, $t21)[1];
continue 2;
} while (false);
break;
}
$l14 = 1;
$t22 = ($l3 === 1);
if ($t22) { break 2; }
$l15 = 0;
$t23 = $l4 + 78; $t24 = 0; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255);
$t25 = $l2 + 1; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$l1 = ord($__astroCompiler_M[$t25]);
$t26 = $l4 + 64; $t27 = 1; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255);
do {
do {
$t28 = C5958::f5958(($l4 + 79) & 0xFFFFFFFF, $l1);
$t29 = C5958::f5958(($l4 + 79) & 0xFFFFFFFF, $l6);
$t30 = (($t28 & 255) < ($t29 & 255));
if ($t30) { break 1; }
$l11 = $l6;
$l6 = $l1;
$l16 = 0;
break 2;
} while (false);
$l14 = 0;
$t31 = $l4 + 64; $t32 = 0; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255);
$l16 = 1;
$t33 = $l4 + 78; $t34 = 1; if ($t33 < 0 || $t33 + 1 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255);
$l11 = $l1;
} while (false);
$l17 = 2;
$l10 = 255;
$l1 = $l2;
$l12 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l18 = $l11;
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t35 = (($l12 & 1) === 0);
if ($t35) { break 1; }
$t36 = ($l10 === 0);
if ($t36) { break 4; }
$t37 = ($l1 === $l7);
if ($t37) { break 4; }
$l10 = ($l10 + 4294967295) & 0xFFFFFFFF;
$l13 = $l15;
break 2;
} while (false);
$t38 = ($l10 <= $l17);
if ($t38) { break 3; }
$t39 = ($l17 >= (($l7 - $l1) & 0xFFFFFFFF));
if ($t39) { break 3; }
$l13 = ($l17 + $l15) & 0xFFFFFFFF;
$l1 = ($l1 + $l17) & 0xFFFFFFFF;
$l10 = ($l10 + ($l17 ^ 4294967295)) & 0xFFFFFFFF;
} while (false);
$t40 = $l1; if ($t40 < 0 || $t40 + 1 > $__astroCompiler_N) __oob($t40);
$l11 = ord($__astroCompiler_M[$t40]);
$l15 = ($l13 + 1) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t41 = C5958::f5958(($l4 + 79) & 0xFFFFFFFF, $l11);
$t42 = C5958::f5958(($l4 + 79) & 0xFFFFFFFF, $l18);
$t43 = (($t41 & 255) < ($t42 & 255));
if ($t43) { break 3; }
$l17 = 0;
$l12 = 1;
$t44 = (($l11 & 255) === ($l18 & 255));
if ($t44) { continue 1; }
$t45 = C5958::f5958(($l4 + 79) & 0xFFFFFFFF, $l11);
$t46 = C5958::f5958(($l4 + 79) & 0xFFFFFFFF, $l6);
$t47 = (($t45 & 255) >= ($t46 & 255));
if ($t47) { continue 1; }
$t48 = ($l13 >= 256);
if ($t48) { break 10; }
$t49 = $l4 + 64; $t50 = $l13; if ($t49 < 0 || $t49 + 1 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255);
$l17 = 0;
$l12 = 1;
$l6 = $l11;
$l14 = $l13;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t51 = (($l16 & 255) !== ($l14 & 255));
if ($t51) { break 2; }
C3689::f3689(1, ($l4 + 78) & 0xFFFFFFFF, ($l4 + 64) & 0xFFFFFFFF, 0, $l4, 1113808);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t52 = $l4 + 64; $t53 = $l16; if ($t52 < 0 || $t52 + 1 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255);
$t54 = ($l13 >= 256);
if ($t54) { break 6; }
$t55 = $l4 + 78; $t56 = $l13; if ($t55 < 0 || $t55 + 1 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255);
$l17 = 0;
$l12 = 1;
$l6 = $l18;
$l14 = $l16;
$l16 = $l13;
continue 2;
} while (false);
break;
}
do {
$t57 = (($l5 & 1) === 0);
if ($t57) { break 1; }
$l1 = $l16 & 255;
$t58 = ($l3 <= $l1);
if ($t58) { break 7; }
do {
do {
do {
$t59 = (($l2 + $l1) & 0xFFFFFFFF); if ($t59 < 0 || $t59 + 1 > $__astroCompiler_N) __oob($t59);
$l11 = ord($__astroCompiler_M[$t59]);
$t60 = C5958::f5958(($l4 + 79) & 0xFFFFFFFF, $l11);
$t61 = (($t60 & 255) > 250);
if ($t61) { break 1; }
$l10 = $l14 & 255;
$t62 = ($l3 > $l10);
if ($t62) { break 2; }
C11779::f11779($l10, $l3, 1116996);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t63 = $l4 + 64; $t64 = 0; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255); $__astroCompiler_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroCompiler_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroCompiler_M[$t63 + 3] = chr(($t64 >> 24) & 255);
break 2;
} while (false);
$t65 = $l4 + 73; $t66 = $l16; if ($t65 < 0 || $t65 + 1 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255);
$t67 = $l4 + 72; $t68 = $l11; if ($t67 < 0 || $t67 + 1 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255);
$t69 = $l4 + 64; $t70 = 100; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255); $__astroCompiler_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroCompiler_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroCompiler_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = (($l2 + $l10) & 0xFFFFFFFF); if ($t71 < 0 || $t71 + 1 > $__astroCompiler_N) __oob($t71);
$t72 = $l4 + 68; $t73 = ((((ord($__astroCompiler_M[$t71])) << (24 & 31)) & 0xFFFFFFFF) | ((($l11 << (16 & 31)) & 0xFFFFFFFF) | (($l10 << (8 & 31)) & 0xFFFFFFFF))) | $l1; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255); $__astroCompiler_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroCompiler_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroCompiler_M[$t72 + 3] = chr(($t73 >> 24) & 255);
} while (false);
C3690::f3690(($l4 + 8) & 0xFFFFFFFF, $l2, $l3, $l9, $l8, ($l4 + 64) & 0xFFFFFFFF);
break 4;
} while (false);
$t74 = $l4 + 64; $t75 = 0; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255); $__astroCompiler_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroCompiler_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroCompiler_M[$t74 + 3] = chr(($t75 >> 24) & 255);
C3690::f3690(($l4 + 8) & 0xFFFFFFFF, $l2, $l3, $l9, $l8, ($l4 + 64) & 0xFFFFFFFF);
break 3;
} while (false);
$t76 = $l4 + 48; $t77 = 4294967296; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
__st64($__astroCompiler_M, $t76, $t77);
$t78 = $l4 + 56; $t79 = 101; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255); $__astroCompiler_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroCompiler_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroCompiler_M[$t78 + 3] = chr(($t79 >> 24) & 255);
break 2;
} while (false);
$t80 = $l4 + 52; $t81 = $l8; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$__astroCompiler_M[$t80] = chr($t81 & 255); $__astroCompiler_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroCompiler_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroCompiler_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l4 + 48; $t83 = $l9; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255); $__astroCompiler_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroCompiler_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroCompiler_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l4 + 8; $t85 = $l6; if ($t84 < 0 || $t84 + 1 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255);
$t86 = $l4 + 56; $t87 = 102; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$__astroCompiler_M[$t86] = chr($t87 & 255); $__astroCompiler_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroCompiler_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroCompiler_M[$t86 + 3] = chr(($t87 >> 24) & 255);
} while (false);
$t88 = $l0 + 64; $t89 = $l3; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$__astroCompiler_M[$t88] = chr($t89 & 255); $__astroCompiler_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroCompiler_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroCompiler_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l0 + 60; $t91 = $l2; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$__astroCompiler_M[$t90] = chr($t91 & 255); $__astroCompiler_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroCompiler_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroCompiler_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l0 + 56; $t93 = 0; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$__astroCompiler_M[$t92] = chr($t93 & 255); $__astroCompiler_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroCompiler_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroCompiler_M[$t92 + 3] = chr(($t93 >> 24) & 255);
__copy($__astroCompiler_M, $l0, ($l4 + 8) & 0xFFFFFFFF, 56);
$__astroCompiler_G0 = ($l4 + 80) & 0xFFFFFFFF;
return;
} while (false);
$t94 = $l4 + 8; $t95 = 2; if ($t94 < 0 || $t94 + 1 > $__astroCompiler_N) __oob($t94);
$__astroCompiler_M[$t94] = chr($t95 & 255);
C11813::f11813(1114800, 43, ($l4 + 8) & 0xFFFFFFFF, 1114908, 1113840);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t96 = $l4 + 8; $t97 = 2; if ($t96 < 0 || $t96 + 1 > $__astroCompiler_N) __oob($t96);
$__astroCompiler_M[$t96] = chr($t97 & 255);
C11813::f11813(1114800, 43, ($l4 + 8) & 0xFFFFFFFF, 1114908, 1113824);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l1, $l3, 1113572);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
