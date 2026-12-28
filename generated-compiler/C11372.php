<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11372 {
public static function f11372($l0, $l1, $l2, $l3, $l4) {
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
$l15 = 0;
$l5 = ($__astroCompiler_G0 - 1024) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$t0 = $l5 + 1008; $t1 = $l4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = C11371::f11371($l0, $l2);
$l6 = $t2;
$t3 = $l5 + 1012; $t4 = $l6; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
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
$t5 = ($l4 !== $l6);
if ($t5) { break 1; }
do {
do {
do {
do {
do {
do {
do {
$t6 = C11384::f11384($l0);
$t7 = ($t6 + 4294967295) & 0xFFFFFFFF;
if ($t7 === 0) { break 2; } elseif ($t7 === 1) { break 3; } elseif ($t7 === 2) { break 4; } elseif ($t7 === 3) { break 5; } elseif ($t7 === 4) { break 6; } elseif ($t7 === 5) { break 7; } else { break 1; }
} while (false);
C11753::f11753(1221320, 14, 1221424);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t8 = C11386::f11386($l0);
$l6 = $t8;
C11385::f11385(($l5 + 160) & 0xFFFFFFFF, $l0);
$t9 = $l5 + 161; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$l7 = ord($__astroCompiler_M[$t9]);
$t10 = $l5 + 160; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$l8 = ord($__astroCompiler_M[$t10]);
do {
$t11 = $l6;
if ($t11) { break 1; }
do {
do {
$t12 = (($l8 & 1) === 0);
if ($t12) { break 1; }
C11387::f11387(($l5 + 1012) & 0xFFFFFFFF, $l0);
$t13 = $l5 + 1016; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l9 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l9;
if ($t14) { break 2; }
$t15 = C11388::f11388($l0);
C11326::f11326($t15, $l7, $l1, $l2, $l3, $l4);
break 34;
} while (false);
C11387::f11387(($l5 + 1012) & 0xFFFFFFFF, $l0);
do {
$t16 = $l5 + 1016; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l9 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = ($l9 === 0);
if ($t17) { break 1; }
$t18 = $l5 + 1020; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l10 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = $l5 + 1012; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l6 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = C11388::f11388($l0);
$l11 = $t20;
$t21 = C11351::f11351(1);
$l0 = $t21;
$l12 = __divu($l6, $l0);
$t22 = C11351::f11351(1);
$l8 = $t22;
$t23 = ($l0 > $l6);
if ($t23) { break 10; }
$l13 = __mul32($l8, $l12);
$l8 = ($l13 + $l10) & 0xFFFFFFFF;
$l14 = __divu($l2, $l12);
$l6 = 0;
$l0 = $l3;
$l15 = $l1;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t24 = ($l6 >= $l14);
if ($t24) { break 2; }
C11327::f11327(($l5 + 128) & 0xFFFFFFFF, $l13, $l0, $l8, 1221184);
$t25 = $l5 + 128; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = $l5 + 132; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
C11328::f11328($l11, $l15, $l12, unpack('V', $__astroCompiler_M, $t25)[1], unpack('V', $__astroCompiler_M, $t26)[1]);
C799::f799(($l5 + 120) & 0xFFFFFFFF, $l13, $l0, $l8, 1221200);
$t27 = $l5 + 120; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = $l5 + 124; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
C3376::f3376(unpack('V', $__astroCompiler_M, $t27)[1], unpack('V', $__astroCompiler_M, $t28)[1], $l9, $l10, 1221216);
$l0 = ($l0 + $l8) & 0xFFFFFFFF;
$l15 = ($l15 + $l12) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = __mul32($l14, $l12);
$t29 = ($l2 <= $l0);
if ($t29) { break 34; }
C799::f799(($l5 + 152) & 0xFFFFFFFF, $l0, $l1, $l2, 1221120);
$t30 = $l5 + 156; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l6 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = $l5 + 152; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l15 = unpack('V', $__astroCompiler_M, $t31)[1];
$l8 = __mul32($l14, $l8);
$l0 = ($l8 + (((($l2 - $l0) & 0xFFFFFFFF) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
C2411::f2411(($l5 + 144) & 0xFFFFFFFF, $l8, $l0, $l3, $l4, 1221136);
$t32 = $l5 + 144; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = $l5 + 148; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
C11328::f11328($l11, $l15, $l6, unpack('V', $__astroCompiler_M, $t32)[1], unpack('V', $__astroCompiler_M, $t33)[1]);
C799::f799(($l5 + 136) & 0xFFFFFFFF, $l0, $l3, $l4, 1221152);
$t34 = $l5 + 136; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = $l5 + 140; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
C3376::f3376(unpack('V', $__astroCompiler_M, $t34)[1], unpack('V', $__astroCompiler_M, $t35)[1], $l9, $l10, 1221168);
break 34;
} while (false);
$t36 = C11388::f11388($l0);
C11328::f11328($t36, $l1, $l2, $l3, $l4);
break 33;
} while (false);
$t37 = $l5 + 1020; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l10 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = $l5 + 1012; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l6 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = C11388::f11388($l0);
$l11 = $t39;
$t40 = C11351::f11351(1);
$l0 = $t40;
$l12 = __divu($l6, $l0);
$t41 = C11351::f11351(1);
$l8 = $t41;
$t42 = ($l0 > $l6);
if ($t42) { break 9; }
$l13 = __mul32($l8, $l12);
$l8 = ($l13 + $l10) & 0xFFFFFFFF;
$l14 = __divu($l2, $l12);
$l6 = 0;
$l0 = $l3;
$l15 = $l1;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t43 = ($l6 >= $l14);
if ($t43) { break 2; }
C11327::f11327(($l5 + 88) & 0xFFFFFFFF, $l13, $l0, $l8, 1221184);
$t44 = $l5 + 88; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$t45 = $l5 + 92; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
C11328::f11328($l11, $l15, $l12, unpack('V', $__astroCompiler_M, $t44)[1], unpack('V', $__astroCompiler_M, $t45)[1]);
C799::f799(($l5 + 80) & 0xFFFFFFFF, $l13, $l0, $l8, 1221200);
$t46 = $l5 + 80; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$t47 = $l5 + 84; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
C3376::f3376(unpack('V', $__astroCompiler_M, $t46)[1], unpack('V', $__astroCompiler_M, $t47)[1], $l9, $l10, 1221216);
$l0 = ($l0 + $l8) & 0xFFFFFFFF;
$l15 = ($l15 + $l12) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = __mul32($l14, $l12);
$t48 = ($l2 <= $l0);
if ($t48) { break 32; }
$t49 = C11351::f11351(1);
$l6 = $t49;
C799::f799(($l5 + 112) & 0xFFFFFFFF, $l0, $l1, $l2, 1221120);
$t50 = $l5 + 116; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l15 = unpack('V', $__astroCompiler_M, $t50)[1];
$t51 = $l5 + 112; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l1 = unpack('V', $__astroCompiler_M, $t51)[1];
$l8 = __mul32($l14, $l8);
$l0 = ($l8 + (__mul32($l6, (($l2 - $l0) & 0xFFFFFFFF)))) & 0xFFFFFFFF;
C2411::f2411(($l5 + 104) & 0xFFFFFFFF, $l8, $l0, $l3, $l4, 1221136);
$t52 = $l5 + 104; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$t53 = $l5 + 108; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
C11326::f11326($l11, $l7, $l1, $l15, unpack('V', $__astroCompiler_M, $t52)[1], unpack('V', $__astroCompiler_M, $t53)[1]);
C799::f799(($l5 + 96) & 0xFFFFFFFF, $l0, $l3, $l4, 1221152);
$t54 = $l5 + 96; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$t55 = $l5 + 100; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
C3376::f3376(unpack('V', $__astroCompiler_M, $t54)[1], unpack('V', $__astroCompiler_M, $t55)[1], $l9, $l10, 1221168);
break 32;
} while (false);
do {
$t56 = $l8 & 1;
if ($t56) { break 1; }
C11387::f11387(($l5 + 1012) & 0xFFFFFFFF, $l0);
do {
$t57 = $l5 + 1016; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$l9 = unpack('V', $__astroCompiler_M, $t57)[1];
$t58 = ($l9 === 0);
if ($t58) { break 1; }
$t59 = $l5 + 1020; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$l10 = unpack('V', $__astroCompiler_M, $t59)[1];
$t60 = $l5 + 1012; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$l6 = unpack('V', $__astroCompiler_M, $t60)[1];
$t61 = C11388::f11388($l0);
$l11 = $t61;
$t62 = C11351::f11351(1);
$l0 = $t62;
$l12 = __divu($l6, $l0);
$t63 = C11351::f11351(1);
$l8 = $t63;
$t64 = ($l0 > $l6);
if ($t64) { break 11; }
$l13 = __mul32($l8, $l12);
$l8 = ($l13 + $l10) & 0xFFFFFFFF;
$l14 = __divu($l2, $l12);
$l6 = 0;
$l0 = $l3;
$l15 = $l1;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t65 = ($l6 >= $l14);
if ($t65) { break 2; }
C11327::f11327(($l5 + 48) & 0xFFFFFFFF, $l13, $l0, $l8, 1221184);
$t66 = $l5 + 48; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$t67 = $l5 + 52; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
C11330::f11330($l11, $l15, $l12, unpack('V', $__astroCompiler_M, $t66)[1], unpack('V', $__astroCompiler_M, $t67)[1]);
C799::f799(($l5 + 40) & 0xFFFFFFFF, $l13, $l0, $l8, 1221200);
$t68 = $l5 + 40; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$t69 = $l5 + 44; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
C3376::f3376(unpack('V', $__astroCompiler_M, $t68)[1], unpack('V', $__astroCompiler_M, $t69)[1], $l9, $l10, 1221216);
$l0 = ($l0 + $l8) & 0xFFFFFFFF;
$l15 = ($l15 + $l12) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = __mul32($l14, $l12);
$t70 = ($l2 <= $l0);
if ($t70) { break 33; }
C799::f799(($l5 + 72) & 0xFFFFFFFF, $l0, $l1, $l2, 1221120);
$t71 = $l5 + 76; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$l6 = unpack('V', $__astroCompiler_M, $t71)[1];
$t72 = $l5 + 72; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$l15 = unpack('V', $__astroCompiler_M, $t72)[1];
$l8 = __mul32($l14, $l8);
$l0 = ($l8 + (((($l2 - $l0) & 0xFFFFFFFF) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
C2411::f2411(($l5 + 64) & 0xFFFFFFFF, $l8, $l0, $l3, $l4, 1221136);
$t73 = $l5 + 64; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$t74 = $l5 + 68; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
C11330::f11330($l11, $l15, $l6, unpack('V', $__astroCompiler_M, $t73)[1], unpack('V', $__astroCompiler_M, $t74)[1]);
C799::f799(($l5 + 56) & 0xFFFFFFFF, $l0, $l3, $l4, 1221152);
$t75 = $l5 + 56; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$t76 = $l5 + 60; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
C3376::f3376(unpack('V', $__astroCompiler_M, $t75)[1], unpack('V', $__astroCompiler_M, $t76)[1], $l9, $l10, 1221168);
break 33;
} while (false);
$t77 = C11388::f11388($l0);
C11330::f11330($t77, $l1, $l2, $l3, $l4);
break 32;
} while (false);
C11387::f11387(($l5 + 1012) & 0xFFFFFFFF, $l0);
do {
$t78 = $l5 + 1016; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$l9 = unpack('V', $__astroCompiler_M, $t78)[1];
$t79 = ($l9 === 0);
if ($t79) { break 1; }
$t80 = $l5 + 1020; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$l10 = unpack('V', $__astroCompiler_M, $t80)[1];
$t81 = $l5 + 1012; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$l6 = unpack('V', $__astroCompiler_M, $t81)[1];
$t82 = C11388::f11388($l0);
$l11 = $t82;
$t83 = C11351::f11351(1);
$l0 = $t83;
$l12 = __divu($l6, $l0);
$t84 = C11351::f11351(1);
$l8 = $t84;
$t85 = ($l0 > $l6);
if ($t85) { break 11; }
$l13 = __mul32($l8, $l12);
$l8 = ($l13 + $l10) & 0xFFFFFFFF;
$l14 = __divu($l2, $l12);
$l6 = 0;
$l0 = $l3;
$l15 = $l1;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t86 = ($l6 >= $l14);
if ($t86) { break 2; }
C11327::f11327(($l5 + 8) & 0xFFFFFFFF, $l13, $l0, $l8, 1221184);
$t87 = $l5 + 8; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$t88 = $l5 + 12; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
C11330::f11330($l11, $l15, $l12, unpack('V', $__astroCompiler_M, $t87)[1], unpack('V', $__astroCompiler_M, $t88)[1]);
C799::f799($l5, $l13, $l0, $l8, 1221200);
$t89 = $l5; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$t90 = $l5 + 4; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
C3376::f3376(unpack('V', $__astroCompiler_M, $t89)[1], unpack('V', $__astroCompiler_M, $t90)[1], $l9, $l10, 1221216);
$l0 = ($l0 + $l8) & 0xFFFFFFFF;
$l15 = ($l15 + $l12) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = __mul32($l14, $l12);
$t91 = ($l2 <= $l0);
if ($t91) { break 32; }
$t92 = C11351::f11351(1);
$l6 = $t92;
C799::f799(($l5 + 32) & 0xFFFFFFFF, $l0, $l1, $l2, 1221120);
$t93 = $l5 + 36; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$l15 = unpack('V', $__astroCompiler_M, $t93)[1];
$t94 = $l5 + 32; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$l1 = unpack('V', $__astroCompiler_M, $t94)[1];
$l8 = __mul32($l14, $l8);
$l0 = ($l8 + (__mul32($l6, (($l2 - $l0) & 0xFFFFFFFF)))) & 0xFFFFFFFF;
C2411::f2411(($l5 + 24) & 0xFFFFFFFF, $l8, $l0, $l3, $l4, 1221136);
$t95 = $l5 + 24; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$t96 = $l5 + 28; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
C11329::f11329($l11, $l7, $l1, $l15, unpack('V', $__astroCompiler_M, $t95)[1], unpack('V', $__astroCompiler_M, $t96)[1]);
C799::f799(($l5 + 16) & 0xFFFFFFFF, $l0, $l3, $l4, 1221152);
$t97 = $l5 + 16; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$t98 = $l5 + 20; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
C3376::f3376(unpack('V', $__astroCompiler_M, $t97)[1], unpack('V', $__astroCompiler_M, $t98)[1], $l9, $l10, 1221168);
break 32;
} while (false);
$t99 = C11388::f11388($l0);
C11329::f11329($t99, $l7, $l1, $l2, $l3, $l4);
break 31;
} while (false);
$t100 = C11386::f11386($l0);
$l6 = $t100;
C11385::f11385(($l5 + 328) & 0xFFFFFFFF, $l0);
$t101 = $l5 + 329; if ($t101 < 0 || $t101 + 1 > $__astroCompiler_N) __oob($t101);
$l7 = ord($__astroCompiler_M[$t101]);
$t102 = $l5 + 328; if ($t102 < 0 || $t102 + 1 > $__astroCompiler_N) __oob($t102);
$l8 = ord($__astroCompiler_M[$t102]);
do {
$t103 = $l6;
if ($t103) { break 1; }
do {
do {
$t104 = (($l8 & 1) === 0);
if ($t104) { break 1; }
C11387::f11387(($l5 + 1012) & 0xFFFFFFFF, $l0);
$t105 = $l5 + 1016; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$l9 = unpack('V', $__astroCompiler_M, $t105)[1];
$t106 = $l9;
if ($t106) { break 2; }
$t107 = C11388::f11388($l0);
C11331::f11331($t107, $l7, $l1, $l2, $l3, $l4);
break 33;
} while (false);
C11387::f11387(($l5 + 1012) & 0xFFFFFFFF, $l0);
do {
$t108 = $l5 + 1016; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$l9 = unpack('V', $__astroCompiler_M, $t108)[1];
$t109 = ($l9 === 0);
if ($t109) { break 1; }
$t110 = $l5 + 1020; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$l10 = unpack('V', $__astroCompiler_M, $t110)[1];
$t111 = $l5 + 1012; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$l6 = unpack('V', $__astroCompiler_M, $t111)[1];
$t112 = C11388::f11388($l0);
$l11 = $t112;
$t113 = C11351::f11351(2);
$l0 = $t113;
$l12 = __divu($l6, $l0);
$t114 = C11351::f11351(2);
$l8 = $t114;
$t115 = ($l0 > $l6);
if ($t115) { break 13; }
$l13 = __mul32($l8, $l12);
$l8 = ($l13 + $l10) & 0xFFFFFFFF;
$l14 = __divu($l2, $l12);
$l6 = 0;
$l0 = $l3;
$l15 = $l1;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t116 = ($l6 >= $l14);
if ($t116) { break 2; }
C11327::f11327(($l5 + 296) & 0xFFFFFFFF, $l13, $l0, $l8, 1221184);
$t117 = $l5 + 296; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$t118 = $l5 + 300; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
C11332::f11332($l11, $l15, $l12, unpack('V', $__astroCompiler_M, $t117)[1], unpack('V', $__astroCompiler_M, $t118)[1]);
C799::f799(($l5 + 288) & 0xFFFFFFFF, $l13, $l0, $l8, 1221200);
$t119 = $l5 + 288; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$t120 = $l5 + 292; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
C3376::f3376(unpack('V', $__astroCompiler_M, $t119)[1], unpack('V', $__astroCompiler_M, $t120)[1], $l9, $l10, 1221216);
$l0 = ($l0 + $l8) & 0xFFFFFFFF;
$l15 = ($l15 + $l12) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = __mul32($l14, $l12);
$t121 = ($l2 <= $l0);
if ($t121) { break 33; }
C799::f799(($l5 + 320) & 0xFFFFFFFF, $l0, $l1, $l2, 1221120);
$t122 = $l5 + 324; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$l6 = unpack('V', $__astroCompiler_M, $t122)[1];
$t123 = $l5 + 320; if ($t123 < 0 || $t123 + 4 > $__astroCompiler_N) __oob($t123);
$l15 = unpack('V', $__astroCompiler_M, $t123)[1];
$l8 = __mul32($l14, $l8);
$l0 = ($l8 + ((((($l2 - $l0) & 0xFFFFFFFF) << (2 & 31)) & 0xFFFFFFFF) & 2147483644)) & 0xFFFFFFFF;
C2411::f2411(($l5 + 312) & 0xFFFFFFFF, $l8, $l0, $l3, $l4, 1221136);
$t124 = $l5 + 312; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$t125 = $l5 + 316; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
C11332::f11332($l11, $l15, $l6, unpack('V', $__astroCompiler_M, $t124)[1], unpack('V', $__astroCompiler_M, $t125)[1]);
C799::f799(($l5 + 304) & 0xFFFFFFFF, $l0, $l3, $l4, 1221152);
$t126 = $l5 + 304; if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
$t127 = $l5 + 308; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
C3376::f3376(unpack('V', $__astroCompiler_M, $t126)[1], unpack('V', $__astroCompiler_M, $t127)[1], $l9, $l10, 1221168);
break 33;
} while (false);
$t128 = C11388::f11388($l0);
C11332::f11332($t128, $l1, $l2, $l3, $l4);
break 32;
} while (false);
$t129 = $l5 + 1020; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
$l10 = unpack('V', $__astroCompiler_M, $t129)[1];
$t130 = $l5 + 1012; if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
$l6 = unpack('V', $__astroCompiler_M, $t130)[1];
$t131 = C11388::f11388($l0);
$l11 = $t131;
$t132 = C11351::f11351(2);
$l0 = $t132;
$l12 = __divu($l6, $l0);
$t133 = C11351::f11351(2);
$l8 = $t133;
$t134 = ($l0 > $l6);
if ($t134) { break 12; }
$l13 = __mul32($l8, $l12);
$l8 = ($l13 + $l10) & 0xFFFFFFFF;
$l14 = __divu($l2, $l12);
$l6 = 0;
$l0 = $l3;
$l15 = $l1;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t135 = ($l6 >= $l14);
if ($t135) { break 2; }
C11327::f11327(($l5 + 256) & 0xFFFFFFFF, $l13, $l0, $l8, 1221184);
$t136 = $l5 + 256; if ($t136 < 0 || $t136 + 4 > $__astroCompiler_N) __oob($t136);
$t137 = $l5 + 260; if ($t137 < 0 || $t137 + 4 > $__astroCompiler_N) __oob($t137);
C11332::f11332($l11, $l15, $l12, unpack('V', $__astroCompiler_M, $t136)[1], unpack('V', $__astroCompiler_M, $t137)[1]);
C799::f799(($l5 + 248) & 0xFFFFFFFF, $l13, $l0, $l8, 1221200);
$t138 = $l5 + 248; if ($t138 < 0 || $t138 + 4 > $__astroCompiler_N) __oob($t138);
$t139 = $l5 + 252; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
C3376::f3376(unpack('V', $__astroCompiler_M, $t138)[1], unpack('V', $__astroCompiler_M, $t139)[1], $l9, $l10, 1221216);
$l0 = ($l0 + $l8) & 0xFFFFFFFF;
$l15 = ($l15 + $l12) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = __mul32($l14, $l12);
$t140 = ($l2 <= $l0);
if ($t140) { break 31; }
$t141 = C11351::f11351(2);
$l6 = $t141;
C799::f799(($l5 + 280) & 0xFFFFFFFF, $l0, $l1, $l2, 1221120);
$t142 = $l5 + 284; if ($t142 < 0 || $t142 + 4 > $__astroCompiler_N) __oob($t142);
$l15 = unpack('V', $__astroCompiler_M, $t142)[1];
$t143 = $l5 + 280; if ($t143 < 0 || $t143 + 4 > $__astroCompiler_N) __oob($t143);
$l1 = unpack('V', $__astroCompiler_M, $t143)[1];
$l8 = __mul32($l14, $l8);
$l0 = ($l8 + (__mul32($l6, (($l2 - $l0) & 0xFFFFFFFF)))) & 0xFFFFFFFF;
C2411::f2411(($l5 + 272) & 0xFFFFFFFF, $l8, $l0, $l3, $l4, 1221136);
$t144 = $l5 + 272; if ($t144 < 0 || $t144 + 4 > $__astroCompiler_N) __oob($t144);
$t145 = $l5 + 276; if ($t145 < 0 || $t145 + 4 > $__astroCompiler_N) __oob($t145);
C11331::f11331($l11, $l7, $l1, $l15, unpack('V', $__astroCompiler_M, $t144)[1], unpack('V', $__astroCompiler_M, $t145)[1]);
C799::f799(($l5 + 264) & 0xFFFFFFFF, $l0, $l3, $l4, 1221152);
$t146 = $l5 + 264; if ($t146 < 0 || $t146 + 4 > $__astroCompiler_N) __oob($t146);
$t147 = $l5 + 268; if ($t147 < 0 || $t147 + 4 > $__astroCompiler_N) __oob($t147);
C3376::f3376(unpack('V', $__astroCompiler_M, $t146)[1], unpack('V', $__astroCompiler_M, $t147)[1], $l9, $l10, 1221168);
break 31;
} while (false);
do {
$t148 = $l8 & 1;
if ($t148) { break 1; }
C11387::f11387(($l5 + 1012) & 0xFFFFFFFF, $l0);
do {
$t149 = $l5 + 1016; if ($t149 < 0 || $t149 + 4 > $__astroCompiler_N) __oob($t149);
$l9 = unpack('V', $__astroCompiler_M, $t149)[1];
$t150 = ($l9 === 0);
if ($t150) { break 1; }
$t151 = $l5 + 1020; if ($t151 < 0 || $t151 + 4 > $__astroCompiler_N) __oob($t151);
$l10 = unpack('V', $__astroCompiler_M, $t151)[1];
$t152 = $l5 + 1012; if ($t152 < 0 || $t152 + 4 > $__astroCompiler_N) __oob($t152);
$l6 = unpack('V', $__astroCompiler_M, $t152)[1];
$t153 = C11388::f11388($l0);
$l11 = $t153;
$t154 = C11351::f11351(2);
$l0 = $t154;
$l12 = __divu($l6, $l0);
$t155 = C11351::f11351(2);
$l8 = $t155;
$t156 = ($l0 > $l6);
if ($t156) { break 14; }
$l13 = __mul32($l8, $l12);
$l8 = ($l13 + $l10) & 0xFFFFFFFF;
$l14 = __divu($l2, $l12);
$l6 = 0;
$l0 = $l3;
$l15 = $l1;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t157 = ($l6 >= $l14);
if ($t157) { break 2; }
C11327::f11327(($l5 + 216) & 0xFFFFFFFF, $l13, $l0, $l8, 1221184);
$t158 = $l5 + 216; if ($t158 < 0 || $t158 + 4 > $__astroCompiler_N) __oob($t158);
$t159 = $l5 + 220; if ($t159 < 0 || $t159 + 4 > $__astroCompiler_N) __oob($t159);
C11334::f11334($l11, $l15, $l12, unpack('V', $__astroCompiler_M, $t158)[1], unpack('V', $__astroCompiler_M, $t159)[1]);
C799::f799(($l5 + 208) & 0xFFFFFFFF, $l13, $l0, $l8, 1221200);
$t160 = $l5 + 208; if ($t160 < 0 || $t160 + 4 > $__astroCompiler_N) __oob($t160);
$t161 = $l5 + 212; if ($t161 < 0 || $t161 + 4 > $__astroCompiler_N) __oob($t161);
C3376::f3376(unpack('V', $__astroCompiler_M, $t160)[1], unpack('V', $__astroCompiler_M, $t161)[1], $l9, $l10, 1221216);
$l0 = ($l0 + $l8) & 0xFFFFFFFF;
$l15 = ($l15 + $l12) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = __mul32($l14, $l12);
$t162 = ($l2 <= $l0);
if ($t162) { break 32; }
C799::f799(($l5 + 240) & 0xFFFFFFFF, $l0, $l1, $l2, 1221120);
$t163 = $l5 + 244; if ($t163 < 0 || $t163 + 4 > $__astroCompiler_N) __oob($t163);
$l6 = unpack('V', $__astroCompiler_M, $t163)[1];
$t164 = $l5 + 240; if ($t164 < 0 || $t164 + 4 > $__astroCompiler_N) __oob($t164);
$l15 = unpack('V', $__astroCompiler_M, $t164)[1];
$l8 = __mul32($l14, $l8);
$l0 = ($l8 + ((((($l2 - $l0) & 0xFFFFFFFF) << (2 & 31)) & 0xFFFFFFFF) & 2147483644)) & 0xFFFFFFFF;
C2411::f2411(($l5 + 232) & 0xFFFFFFFF, $l8, $l0, $l3, $l4, 1221136);
$t165 = $l5 + 232; if ($t165 < 0 || $t165 + 4 > $__astroCompiler_N) __oob($t165);
$t166 = $l5 + 236; if ($t166 < 0 || $t166 + 4 > $__astroCompiler_N) __oob($t166);
C11334::f11334($l11, $l15, $l6, unpack('V', $__astroCompiler_M, $t165)[1], unpack('V', $__astroCompiler_M, $t166)[1]);
C799::f799(($l5 + 224) & 0xFFFFFFFF, $l0, $l3, $l4, 1221152);
$t167 = $l5 + 224; if ($t167 < 0 || $t167 + 4 > $__astroCompiler_N) __oob($t167);
$t168 = $l5 + 228; if ($t168 < 0 || $t168 + 4 > $__astroCompiler_N) __oob($t168);
C3376::f3376(unpack('V', $__astroCompiler_M, $t167)[1], unpack('V', $__astroCompiler_M, $t168)[1], $l9, $l10, 1221168);
break 32;
} while (false);
$t169 = C11388::f11388($l0);
C11334::f11334($t169, $l1, $l2, $l3, $l4);
break 31;
} while (false);
C11387::f11387(($l5 + 1012) & 0xFFFFFFFF, $l0);
do {
$t170 = $l5 + 1016; if ($t170 < 0 || $t170 + 4 > $__astroCompiler_N) __oob($t170);
$l9 = unpack('V', $__astroCompiler_M, $t170)[1];
$t171 = ($l9 === 0);
if ($t171) { break 1; }
$t172 = $l5 + 1020; if ($t172 < 0 || $t172 + 4 > $__astroCompiler_N) __oob($t172);
$l10 = unpack('V', $__astroCompiler_M, $t172)[1];
$t173 = $l5 + 1012; if ($t173 < 0 || $t173 + 4 > $__astroCompiler_N) __oob($t173);
$l6 = unpack('V', $__astroCompiler_M, $t173)[1];
$t174 = C11388::f11388($l0);
$l11 = $t174;
$t175 = C11351::f11351(2);
$l0 = $t175;
$l12 = __divu($l6, $l0);
$t176 = C11351::f11351(2);
$l8 = $t176;
$t177 = ($l0 > $l6);
if ($t177) { break 14; }
$l13 = __mul32($l8, $l12);
$l8 = ($l13 + $l10) & 0xFFFFFFFF;
$l14 = __divu($l2, $l12);
$l6 = 0;
$l0 = $l3;
$l15 = $l1;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t178 = ($l6 >= $l14);
if ($t178) { break 2; }
C11327::f11327(($l5 + 176) & 0xFFFFFFFF, $l13, $l0, $l8, 1221184);
$t179 = $l5 + 176; if ($t179 < 0 || $t179 + 4 > $__astroCompiler_N) __oob($t179);
$t180 = $l5 + 180; if ($t180 < 0 || $t180 + 4 > $__astroCompiler_N) __oob($t180);
C11334::f11334($l11, $l15, $l12, unpack('V', $__astroCompiler_M, $t179)[1], unpack('V', $__astroCompiler_M, $t180)[1]);
C799::f799(($l5 + 168) & 0xFFFFFFFF, $l13, $l0, $l8, 1221200);
$t181 = $l5 + 168; if ($t181 < 0 || $t181 + 4 > $__astroCompiler_N) __oob($t181);
$t182 = $l5 + 172; if ($t182 < 0 || $t182 + 4 > $__astroCompiler_N) __oob($t182);
C3376::f3376(unpack('V', $__astroCompiler_M, $t181)[1], unpack('V', $__astroCompiler_M, $t182)[1], $l9, $l10, 1221216);
$l0 = ($l0 + $l8) & 0xFFFFFFFF;
$l15 = ($l15 + $l12) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = __mul32($l14, $l12);
$t183 = ($l2 <= $l0);
if ($t183) { break 31; }
$t184 = C11351::f11351(2);
$l6 = $t184;
C799::f799(($l5 + 200) & 0xFFFFFFFF, $l0, $l1, $l2, 1221120);
$t185 = $l5 + 204; if ($t185 < 0 || $t185 + 4 > $__astroCompiler_N) __oob($t185);
$l15 = unpack('V', $__astroCompiler_M, $t185)[1];
$t186 = $l5 + 200; if ($t186 < 0 || $t186 + 4 > $__astroCompiler_N) __oob($t186);
$l1 = unpack('V', $__astroCompiler_M, $t186)[1];
$l8 = __mul32($l14, $l8);
$l0 = ($l8 + (__mul32($l6, (($l2 - $l0) & 0xFFFFFFFF)))) & 0xFFFFFFFF;
C2411::f2411(($l5 + 192) & 0xFFFFFFFF, $l8, $l0, $l3, $l4, 1221136);
$t187 = $l5 + 192; if ($t187 < 0 || $t187 + 4 > $__astroCompiler_N) __oob($t187);
$t188 = $l5 + 196; if ($t188 < 0 || $t188 + 4 > $__astroCompiler_N) __oob($t188);
C11333::f11333($l11, $l7, $l1, $l15, unpack('V', $__astroCompiler_M, $t187)[1], unpack('V', $__astroCompiler_M, $t188)[1]);
C799::f799(($l5 + 184) & 0xFFFFFFFF, $l0, $l3, $l4, 1221152);
$t189 = $l5 + 184; if ($t189 < 0 || $t189 + 4 > $__astroCompiler_N) __oob($t189);
$t190 = $l5 + 188; if ($t190 < 0 || $t190 + 4 > $__astroCompiler_N) __oob($t190);
C3376::f3376(unpack('V', $__astroCompiler_M, $t189)[1], unpack('V', $__astroCompiler_M, $t190)[1], $l9, $l10, 1221168);
break 31;
} while (false);
$t191 = C11388::f11388($l0);
C11333::f11333($t191, $l7, $l1, $l2, $l3, $l4);
break 30;
} while (false);
$t192 = C11386::f11386($l0);
$l6 = $t192;
C11385::f11385(($l5 + 496) & 0xFFFFFFFF, $l0);
$t193 = $l5 + 497; if ($t193 < 0 || $t193 + 1 > $__astroCompiler_N) __oob($t193);
$l7 = ord($__astroCompiler_M[$t193]);
$t194 = $l5 + 496; if ($t194 < 0 || $t194 + 1 > $__astroCompiler_N) __oob($t194);
$l8 = ord($__astroCompiler_M[$t194]);
do {
$t195 = $l6;
if ($t195) { break 1; }
do {
do {
$t196 = (($l8 & 1) === 0);
if ($t196) { break 1; }
C11387::f11387(($l5 + 1012) & 0xFFFFFFFF, $l0);
$t197 = $l5 + 1016; if ($t197 < 0 || $t197 + 4 > $__astroCompiler_N) __oob($t197);
$l9 = unpack('V', $__astroCompiler_M, $t197)[1];
$t198 = $l9;
if ($t198) { break 2; }
$t199 = C11388::f11388($l0);
C11335::f11335($t199, $l7, $l1, $l2, $l3, $l4);
break 32;
} while (false);
C11387::f11387(($l5 + 1012) & 0xFFFFFFFF, $l0);
do {
$t200 = $l5 + 1016; if ($t200 < 0 || $t200 + 4 > $__astroCompiler_N) __oob($t200);
$l9 = unpack('V', $__astroCompiler_M, $t200)[1];
$t201 = ($l9 === 0);
if ($t201) { break 1; }
$t202 = $l5 + 1020; if ($t202 < 0 || $t202 + 4 > $__astroCompiler_N) __oob($t202);
$l10 = unpack('V', $__astroCompiler_M, $t202)[1];
$t203 = $l5 + 1012; if ($t203 < 0 || $t203 + 4 > $__astroCompiler_N) __oob($t203);
$l6 = unpack('V', $__astroCompiler_M, $t203)[1];
$t204 = C11388::f11388($l0);
$l11 = $t204;
$t205 = C11351::f11351(3);
$l8 = $t205;
$l0 = __divu($l6, $l8);
$t206 = C11351::f11351(3);
$l15 = $t206;
$t207 = ($l8 > $l6);
if ($t207) { break 16; }
$l13 = __mul32($l15, $l0);
$l8 = ($l13 + $l10) & 0xFFFFFFFF;
$l12 = __mul32($l0, 3);
$l14 = __divu($l2, $l12);
$l6 = 0;
$l0 = $l3;
$l15 = $l1;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t208 = ($l6 >= $l14);
if ($t208) { break 2; }
C11327::f11327(($l5 + 464) & 0xFFFFFFFF, $l13, $l0, $l8, 1221184);
$t209 = $l5 + 464; if ($t209 < 0 || $t209 + 4 > $__astroCompiler_N) __oob($t209);
$t210 = $l5 + 468; if ($t210 < 0 || $t210 + 4 > $__astroCompiler_N) __oob($t210);
C11336::f11336($l11, $l15, $l12, unpack('V', $__astroCompiler_M, $t209)[1], unpack('V', $__astroCompiler_M, $t210)[1]);
C799::f799(($l5 + 456) & 0xFFFFFFFF, $l13, $l0, $l8, 1221200);
$t211 = $l5 + 456; if ($t211 < 0 || $t211 + 4 > $__astroCompiler_N) __oob($t211);
$t212 = $l5 + 460; if ($t212 < 0 || $t212 + 4 > $__astroCompiler_N) __oob($t212);
C3376::f3376(unpack('V', $__astroCompiler_M, $t211)[1], unpack('V', $__astroCompiler_M, $t212)[1], $l9, $l10, 1221216);
$l0 = ($l0 + $l8) & 0xFFFFFFFF;
$l15 = ($l15 + $l12) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = __mul32($l14, $l12);
$t213 = ($l2 <= $l0);
if ($t213) { break 32; }
C799::f799(($l5 + 488) & 0xFFFFFFFF, $l0, $l1, $l2, 1221120);
$t214 = $l5 + 492; if ($t214 < 0 || $t214 + 4 > $__astroCompiler_N) __oob($t214);
$l6 = unpack('V', $__astroCompiler_M, $t214)[1];
$t215 = $l5 + 488; if ($t215 < 0 || $t215 + 4 > $__astroCompiler_N) __oob($t215);
$l15 = unpack('V', $__astroCompiler_M, $t215)[1];
$l8 = __mul32($l14, $l8);
$l0 = ($l8 + (__divu(((((($l2 - $l0) & 0xFFFFFFFF) << (3 & 31)) & 0xFFFFFFFF) | 2), 3))) & 0xFFFFFFFF;
C2411::f2411(($l5 + 480) & 0xFFFFFFFF, $l8, $l0, $l3, $l4, 1221136);
$t216 = $l5 + 480; if ($t216 < 0 || $t216 + 4 > $__astroCompiler_N) __oob($t216);
$t217 = $l5 + 484; if ($t217 < 0 || $t217 + 4 > $__astroCompiler_N) __oob($t217);
C11336::f11336($l11, $l15, $l6, unpack('V', $__astroCompiler_M, $t216)[1], unpack('V', $__astroCompiler_M, $t217)[1]);
C799::f799(($l5 + 472) & 0xFFFFFFFF, $l0, $l3, $l4, 1221152);
$t218 = $l5 + 472; if ($t218 < 0 || $t218 + 4 > $__astroCompiler_N) __oob($t218);
$t219 = $l5 + 476; if ($t219 < 0 || $t219 + 4 > $__astroCompiler_N) __oob($t219);
C3376::f3376(unpack('V', $__astroCompiler_M, $t218)[1], unpack('V', $__astroCompiler_M, $t219)[1], $l9, $l10, 1221168);
break 32;
} while (false);
$t220 = C11388::f11388($l0);
C11336::f11336($t220, $l1, $l2, $l3, $l4);
break 31;
} while (false);
$t221 = $l5 + 1020; if ($t221 < 0 || $t221 + 4 > $__astroCompiler_N) __oob($t221);
$l10 = unpack('V', $__astroCompiler_M, $t221)[1];
$t222 = $l5 + 1012; if ($t222 < 0 || $t222 + 4 > $__astroCompiler_N) __oob($t222);
$l6 = unpack('V', $__astroCompiler_M, $t222)[1];
$t223 = C11388::f11388($l0);
$l11 = $t223;
$t224 = C11351::f11351(3);
$l8 = $t224;
$l0 = __divu($l6, $l8);
$t225 = C11351::f11351(3);
$l15 = $t225;
$t226 = ($l8 > $l6);
if ($t226) { break 15; }
$l13 = __mul32($l15, $l0);
$l8 = ($l13 + $l10) & 0xFFFFFFFF;
$l12 = __mul32($l0, 3);
$l14 = __divu($l2, $l12);
$l6 = 0;
$l0 = $l3;
$l15 = $l1;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t227 = ($l6 >= $l14);
if ($t227) { break 2; }
C11327::f11327(($l5 + 424) & 0xFFFFFFFF, $l13, $l0, $l8, 1221184);
$t228 = $l5 + 424; if ($t228 < 0 || $t228 + 4 > $__astroCompiler_N) __oob($t228);
$t229 = $l5 + 428; if ($t229 < 0 || $t229 + 4 > $__astroCompiler_N) __oob($t229);
C11336::f11336($l11, $l15, $l12, unpack('V', $__astroCompiler_M, $t228)[1], unpack('V', $__astroCompiler_M, $t229)[1]);
C799::f799(($l5 + 416) & 0xFFFFFFFF, $l13, $l0, $l8, 1221200);
$t230 = $l5 + 416; if ($t230 < 0 || $t230 + 4 > $__astroCompiler_N) __oob($t230);
$t231 = $l5 + 420; if ($t231 < 0 || $t231 + 4 > $__astroCompiler_N) __oob($t231);
C3376::f3376(unpack('V', $__astroCompiler_M, $t230)[1], unpack('V', $__astroCompiler_M, $t231)[1], $l9, $l10, 1221216);
$l0 = ($l0 + $l8) & 0xFFFFFFFF;
$l15 = ($l15 + $l12) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = __mul32($l14, $l12);
$t232 = ($l2 <= $l0);
if ($t232) { break 30; }
$t233 = C11368::f11368(($l2 - $l0) & 0xFFFFFFFF);
$l6 = $t233;
C799::f799(($l5 + 448) & 0xFFFFFFFF, $l0, $l1, $l2, 1221120);
$t234 = $l5 + 452; if ($t234 < 0 || $t234 + 4 > $__astroCompiler_N) __oob($t234);
$l0 = unpack('V', $__astroCompiler_M, $t234)[1];
$t235 = $l5 + 448; if ($t235 < 0 || $t235 + 4 > $__astroCompiler_N) __oob($t235);
$l2 = unpack('V', $__astroCompiler_M, $t235)[1];
$l8 = __mul32($l14, $l8);
$l6 = ($l6 + $l8) & 0xFFFFFFFF;
C2411::f2411(($l5 + 440) & 0xFFFFFFFF, $l8, $l6, $l3, $l4, 1221136);
$t236 = $l5 + 440; if ($t236 < 0 || $t236 + 4 > $__astroCompiler_N) __oob($t236);
$t237 = $l5 + 444; if ($t237 < 0 || $t237 + 4 > $__astroCompiler_N) __oob($t237);
C11335::f11335($l11, $l7, $l2, $l0, unpack('V', $__astroCompiler_M, $t236)[1], unpack('V', $__astroCompiler_M, $t237)[1]);
C799::f799(($l5 + 432) & 0xFFFFFFFF, $l6, $l3, $l4, 1221152);
$t238 = $l5 + 432; if ($t238 < 0 || $t238 + 4 > $__astroCompiler_N) __oob($t238);
$t239 = $l5 + 436; if ($t239 < 0 || $t239 + 4 > $__astroCompiler_N) __oob($t239);
C3376::f3376(unpack('V', $__astroCompiler_M, $t238)[1], unpack('V', $__astroCompiler_M, $t239)[1], $l9, $l10, 1221168);
break 30;
} while (false);
do {
$t240 = $l8 & 1;
if ($t240) { break 1; }
C11387::f11387(($l5 + 1012) & 0xFFFFFFFF, $l0);
do {
$t241 = $l5 + 1016; if ($t241 < 0 || $t241 + 4 > $__astroCompiler_N) __oob($t241);
$l9 = unpack('V', $__astroCompiler_M, $t241)[1];
$t242 = ($l9 === 0);
if ($t242) { break 1; }
$t243 = $l5 + 1020; if ($t243 < 0 || $t243 + 4 > $__astroCompiler_N) __oob($t243);
$l10 = unpack('V', $__astroCompiler_M, $t243)[1];
$t244 = $l5 + 1012; if ($t244 < 0 || $t244 + 4 > $__astroCompiler_N) __oob($t244);
$l6 = unpack('V', $__astroCompiler_M, $t244)[1];
$t245 = C11388::f11388($l0);
$l11 = $t245;
$t246 = C11351::f11351(3);
$l8 = $t246;
$l0 = __divu($l6, $l8);
$t247 = C11351::f11351(3);
$l15 = $t247;
$t248 = ($l8 > $l6);
if ($t248) { break 17; }
$l13 = __mul32($l15, $l0);
$l8 = ($l13 + $l10) & 0xFFFFFFFF;
$l12 = __mul32($l0, 3);
$l14 = __divu($l2, $l12);
$l6 = 0;
$l0 = $l3;
$l15 = $l1;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t249 = ($l6 >= $l14);
if ($t249) { break 2; }
C11327::f11327(($l5 + 384) & 0xFFFFFFFF, $l13, $l0, $l8, 1221184);
$t250 = $l5 + 384; if ($t250 < 0 || $t250 + 4 > $__astroCompiler_N) __oob($t250);
$t251 = $l5 + 388; if ($t251 < 0 || $t251 + 4 > $__astroCompiler_N) __oob($t251);
C11338::f11338($l11, $l15, $l12, unpack('V', $__astroCompiler_M, $t250)[1], unpack('V', $__astroCompiler_M, $t251)[1]);
C799::f799(($l5 + 376) & 0xFFFFFFFF, $l13, $l0, $l8, 1221200);
$t252 = $l5 + 376; if ($t252 < 0 || $t252 + 4 > $__astroCompiler_N) __oob($t252);
$t253 = $l5 + 380; if ($t253 < 0 || $t253 + 4 > $__astroCompiler_N) __oob($t253);
C3376::f3376(unpack('V', $__astroCompiler_M, $t252)[1], unpack('V', $__astroCompiler_M, $t253)[1], $l9, $l10, 1221216);
$l0 = ($l0 + $l8) & 0xFFFFFFFF;
$l15 = ($l15 + $l12) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = __mul32($l14, $l12);
$t254 = ($l2 <= $l0);
if ($t254) { break 31; }
C799::f799(($l5 + 408) & 0xFFFFFFFF, $l0, $l1, $l2, 1221120);
$t255 = $l5 + 412; if ($t255 < 0 || $t255 + 4 > $__astroCompiler_N) __oob($t255);
$l6 = unpack('V', $__astroCompiler_M, $t255)[1];
$t256 = $l5 + 408; if ($t256 < 0 || $t256 + 4 > $__astroCompiler_N) __oob($t256);
$l15 = unpack('V', $__astroCompiler_M, $t256)[1];
$l8 = __mul32($l14, $l8);
$l0 = ($l8 + (__divu(((((($l2 - $l0) & 0xFFFFFFFF) << (3 & 31)) & 0xFFFFFFFF) | 2), 3))) & 0xFFFFFFFF;
C2411::f2411(($l5 + 400) & 0xFFFFFFFF, $l8, $l0, $l3, $l4, 1221136);
$t257 = $l5 + 400; if ($t257 < 0 || $t257 + 4 > $__astroCompiler_N) __oob($t257);
$t258 = $l5 + 404; if ($t258 < 0 || $t258 + 4 > $__astroCompiler_N) __oob($t258);
C11338::f11338($l11, $l15, $l6, unpack('V', $__astroCompiler_M, $t257)[1], unpack('V', $__astroCompiler_M, $t258)[1]);
C799::f799(($l5 + 392) & 0xFFFFFFFF, $l0, $l3, $l4, 1221152);
$t259 = $l5 + 392; if ($t259 < 0 || $t259 + 4 > $__astroCompiler_N) __oob($t259);
$t260 = $l5 + 396; if ($t260 < 0 || $t260 + 4 > $__astroCompiler_N) __oob($t260);
C3376::f3376(unpack('V', $__astroCompiler_M, $t259)[1], unpack('V', $__astroCompiler_M, $t260)[1], $l9, $l10, 1221168);
break 31;
} while (false);
$t261 = C11388::f11388($l0);
C11338::f11338($t261, $l1, $l2, $l3, $l4);
break 30;
} while (false);
C11387::f11387(($l5 + 1012) & 0xFFFFFFFF, $l0);
do {
$t262 = $l5 + 1016; if ($t262 < 0 || $t262 + 4 > $__astroCompiler_N) __oob($t262);
$l9 = unpack('V', $__astroCompiler_M, $t262)[1];
$t263 = ($l9 === 0);
if ($t263) { break 1; }
$t264 = $l5 + 1020; if ($t264 < 0 || $t264 + 4 > $__astroCompiler_N) __oob($t264);
$l10 = unpack('V', $__astroCompiler_M, $t264)[1];
$t265 = $l5 + 1012; if ($t265 < 0 || $t265 + 4 > $__astroCompiler_N) __oob($t265);
$l6 = unpack('V', $__astroCompiler_M, $t265)[1];
$t266 = C11388::f11388($l0);
$l11 = $t266;
$t267 = C11351::f11351(3);
$l8 = $t267;
$l0 = __divu($l6, $l8);
$t268 = C11351::f11351(3);
$l15 = $t268;
$t269 = ($l8 > $l6);
if ($t269) { break 17; }
$l13 = __mul32($l15, $l0);
$l8 = ($l13 + $l10) & 0xFFFFFFFF;
$l12 = __mul32($l0, 3);
$l14 = __divu($l2, $l12);
$l6 = 0;
$l0 = $l3;
$l15 = $l1;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t270 = ($l6 >= $l14);
if ($t270) { break 2; }
C11327::f11327(($l5 + 344) & 0xFFFFFFFF, $l13, $l0, $l8, 1221184);
$t271 = $l5 + 344; if ($t271 < 0 || $t271 + 4 > $__astroCompiler_N) __oob($t271);
$t272 = $l5 + 348; if ($t272 < 0 || $t272 + 4 > $__astroCompiler_N) __oob($t272);
C11338::f11338($l11, $l15, $l12, unpack('V', $__astroCompiler_M, $t271)[1], unpack('V', $__astroCompiler_M, $t272)[1]);
C799::f799(($l5 + 336) & 0xFFFFFFFF, $l13, $l0, $l8, 1221200);
$t273 = $l5 + 336; if ($t273 < 0 || $t273 + 4 > $__astroCompiler_N) __oob($t273);
$t274 = $l5 + 340; if ($t274 < 0 || $t274 + 4 > $__astroCompiler_N) __oob($t274);
C3376::f3376(unpack('V', $__astroCompiler_M, $t273)[1], unpack('V', $__astroCompiler_M, $t274)[1], $l9, $l10, 1221216);
$l0 = ($l0 + $l8) & 0xFFFFFFFF;
$l15 = ($l15 + $l12) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = __mul32($l14, $l12);
$t275 = ($l2 <= $l0);
if ($t275) { break 30; }
$t276 = C11368::f11368(($l2 - $l0) & 0xFFFFFFFF);
$l6 = $t276;
C799::f799(($l5 + 368) & 0xFFFFFFFF, $l0, $l1, $l2, 1221120);
$t277 = $l5 + 372; if ($t277 < 0 || $t277 + 4 > $__astroCompiler_N) __oob($t277);
$l0 = unpack('V', $__astroCompiler_M, $t277)[1];
$t278 = $l5 + 368; if ($t278 < 0 || $t278 + 4 > $__astroCompiler_N) __oob($t278);
$l2 = unpack('V', $__astroCompiler_M, $t278)[1];
$l8 = __mul32($l14, $l8);
$l6 = ($l6 + $l8) & 0xFFFFFFFF;
C2411::f2411(($l5 + 360) & 0xFFFFFFFF, $l8, $l6, $l3, $l4, 1221136);
$t279 = $l5 + 360; if ($t279 < 0 || $t279 + 4 > $__astroCompiler_N) __oob($t279);
$t280 = $l5 + 364; if ($t280 < 0 || $t280 + 4 > $__astroCompiler_N) __oob($t280);
C11337::f11337($l11, $l7, $l2, $l0, unpack('V', $__astroCompiler_M, $t279)[1], unpack('V', $__astroCompiler_M, $t280)[1]);
C799::f799(($l5 + 352) & 0xFFFFFFFF, $l6, $l3, $l4, 1221152);
$t281 = $l5 + 352; if ($t281 < 0 || $t281 + 4 > $__astroCompiler_N) __oob($t281);
$t282 = $l5 + 356; if ($t282 < 0 || $t282 + 4 > $__astroCompiler_N) __oob($t282);
C3376::f3376(unpack('V', $__astroCompiler_M, $t281)[1], unpack('V', $__astroCompiler_M, $t282)[1], $l9, $l10, 1221168);
break 30;
} while (false);
$t283 = C11388::f11388($l0);
C11337::f11337($t283, $l7, $l1, $l2, $l3, $l4);
break 29;
} while (false);
$t284 = C11386::f11386($l0);
$l6 = $t284;
C11385::f11385(($l5 + 664) & 0xFFFFFFFF, $l0);
$t285 = $l5 + 665; if ($t285 < 0 || $t285 + 1 > $__astroCompiler_N) __oob($t285);
$l7 = ord($__astroCompiler_M[$t285]);
$t286 = $l5 + 664; if ($t286 < 0 || $t286 + 1 > $__astroCompiler_N) __oob($t286);
$l8 = ord($__astroCompiler_M[$t286]);
do {
$t287 = $l6;
if ($t287) { break 1; }
do {
do {
$t288 = (($l8 & 1) === 0);
if ($t288) { break 1; }
C11387::f11387(($l5 + 1012) & 0xFFFFFFFF, $l0);
$t289 = $l5 + 1016; if ($t289 < 0 || $t289 + 4 > $__astroCompiler_N) __oob($t289);
$l9 = unpack('V', $__astroCompiler_M, $t289)[1];
$t290 = $l9;
if ($t290) { break 2; }
$t291 = C11388::f11388($l0);
C11339::f11339($t291, $l7, $l1, $l2, $l3, $l4);
break 31;
} while (false);
C11387::f11387(($l5 + 1012) & 0xFFFFFFFF, $l0);
do {
$t292 = $l5 + 1016; if ($t292 < 0 || $t292 + 4 > $__astroCompiler_N) __oob($t292);
$l9 = unpack('V', $__astroCompiler_M, $t292)[1];
$t293 = ($l9 === 0);
if ($t293) { break 1; }
$t294 = $l5 + 1020; if ($t294 < 0 || $t294 + 4 > $__astroCompiler_N) __oob($t294);
$l10 = unpack('V', $__astroCompiler_M, $t294)[1];
$t295 = $l5 + 1012; if ($t295 < 0 || $t295 + 4 > $__astroCompiler_N) __oob($t295);
$l6 = unpack('V', $__astroCompiler_M, $t295)[1];
$t296 = C11388::f11388($l0);
$l11 = $t296;
$t297 = C11351::f11351(4);
$l0 = $t297;
$l12 = __divu($l6, $l0);
$t298 = C11351::f11351(4);
$l8 = $t298;
$t299 = ($l0 > $l6);
if ($t299) { break 19; }
$l13 = __mul32($l8, $l12);
$l8 = ($l13 + $l10) & 0xFFFFFFFF;
$l14 = __divu($l2, $l12);
$l6 = 0;
$l0 = $l3;
$l15 = $l1;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t300 = ($l6 >= $l14);
if ($t300) { break 2; }
C11327::f11327(($l5 + 632) & 0xFFFFFFFF, $l13, $l0, $l8, 1221184);
$t301 = $l5 + 632; if ($t301 < 0 || $t301 + 4 > $__astroCompiler_N) __oob($t301);
$t302 = $l5 + 636; if ($t302 < 0 || $t302 + 4 > $__astroCompiler_N) __oob($t302);
C11340::f11340($l11, $l15, $l12, unpack('V', $__astroCompiler_M, $t301)[1], unpack('V', $__astroCompiler_M, $t302)[1]);
C799::f799(($l5 + 624) & 0xFFFFFFFF, $l13, $l0, $l8, 1221200);
$t303 = $l5 + 624; if ($t303 < 0 || $t303 + 4 > $__astroCompiler_N) __oob($t303);
$t304 = $l5 + 628; if ($t304 < 0 || $t304 + 4 > $__astroCompiler_N) __oob($t304);
C3376::f3376(unpack('V', $__astroCompiler_M, $t303)[1], unpack('V', $__astroCompiler_M, $t304)[1], $l9, $l10, 1221216);
$l0 = ($l0 + $l8) & 0xFFFFFFFF;
$l15 = ($l15 + $l12) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = __mul32($l14, $l12);
$t305 = ($l2 <= $l0);
if ($t305) { break 31; }
C799::f799(($l5 + 656) & 0xFFFFFFFF, $l0, $l1, $l2, 1221120);
$t306 = $l5 + 660; if ($t306 < 0 || $t306 + 4 > $__astroCompiler_N) __oob($t306);
$l6 = unpack('V', $__astroCompiler_M, $t306)[1];
$t307 = $l5 + 656; if ($t307 < 0 || $t307 + 4 > $__astroCompiler_N) __oob($t307);
$l15 = unpack('V', $__astroCompiler_M, $t307)[1];
$l8 = __mul32($l14, $l8);
$l0 = ($l8 + ((((($l2 - $l0) & 0xFFFFFFFF) << (1 & 31)) & 0xFFFFFFFF) & 1073741822)) & 0xFFFFFFFF;
C2411::f2411(($l5 + 648) & 0xFFFFFFFF, $l8, $l0, $l3, $l4, 1221136);
$t308 = $l5 + 648; if ($t308 < 0 || $t308 + 4 > $__astroCompiler_N) __oob($t308);
$t309 = $l5 + 652; if ($t309 < 0 || $t309 + 4 > $__astroCompiler_N) __oob($t309);
C11340::f11340($l11, $l15, $l6, unpack('V', $__astroCompiler_M, $t308)[1], unpack('V', $__astroCompiler_M, $t309)[1]);
C799::f799(($l5 + 640) & 0xFFFFFFFF, $l0, $l3, $l4, 1221152);
$t310 = $l5 + 640; if ($t310 < 0 || $t310 + 4 > $__astroCompiler_N) __oob($t310);
$t311 = $l5 + 644; if ($t311 < 0 || $t311 + 4 > $__astroCompiler_N) __oob($t311);
C3376::f3376(unpack('V', $__astroCompiler_M, $t310)[1], unpack('V', $__astroCompiler_M, $t311)[1], $l9, $l10, 1221168);
break 31;
} while (false);
$t312 = C11388::f11388($l0);
C11340::f11340($t312, $l1, $l2, $l3, $l4);
break 30;
} while (false);
$t313 = $l5 + 1020; if ($t313 < 0 || $t313 + 4 > $__astroCompiler_N) __oob($t313);
$l10 = unpack('V', $__astroCompiler_M, $t313)[1];
$t314 = $l5 + 1012; if ($t314 < 0 || $t314 + 4 > $__astroCompiler_N) __oob($t314);
$l6 = unpack('V', $__astroCompiler_M, $t314)[1];
$t315 = C11388::f11388($l0);
$l11 = $t315;
$t316 = C11351::f11351(4);
$l0 = $t316;
$l12 = __divu($l6, $l0);
$t317 = C11351::f11351(4);
$l8 = $t317;
$t318 = ($l0 > $l6);
if ($t318) { break 18; }
$l13 = __mul32($l8, $l12);
$l8 = ($l13 + $l10) & 0xFFFFFFFF;
$l14 = __divu($l2, $l12);
$l6 = 0;
$l0 = $l3;
$l15 = $l1;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t319 = ($l6 >= $l14);
if ($t319) { break 2; }
C11327::f11327(($l5 + 592) & 0xFFFFFFFF, $l13, $l0, $l8, 1221184);
$t320 = $l5 + 592; if ($t320 < 0 || $t320 + 4 > $__astroCompiler_N) __oob($t320);
$t321 = $l5 + 596; if ($t321 < 0 || $t321 + 4 > $__astroCompiler_N) __oob($t321);
C11340::f11340($l11, $l15, $l12, unpack('V', $__astroCompiler_M, $t320)[1], unpack('V', $__astroCompiler_M, $t321)[1]);
C799::f799(($l5 + 584) & 0xFFFFFFFF, $l13, $l0, $l8, 1221200);
$t322 = $l5 + 584; if ($t322 < 0 || $t322 + 4 > $__astroCompiler_N) __oob($t322);
$t323 = $l5 + 588; if ($t323 < 0 || $t323 + 4 > $__astroCompiler_N) __oob($t323);
C3376::f3376(unpack('V', $__astroCompiler_M, $t322)[1], unpack('V', $__astroCompiler_M, $t323)[1], $l9, $l10, 1221216);
$l0 = ($l0 + $l8) & 0xFFFFFFFF;
$l15 = ($l15 + $l12) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = __mul32($l14, $l12);
$t324 = ($l2 <= $l0);
if ($t324) { break 29; }
$t325 = C11351::f11351(4);
$l6 = $t325;
C799::f799(($l5 + 616) & 0xFFFFFFFF, $l0, $l1, $l2, 1221120);
$t326 = $l5 + 620; if ($t326 < 0 || $t326 + 4 > $__astroCompiler_N) __oob($t326);
$l15 = unpack('V', $__astroCompiler_M, $t326)[1];
$t327 = $l5 + 616; if ($t327 < 0 || $t327 + 4 > $__astroCompiler_N) __oob($t327);
$l1 = unpack('V', $__astroCompiler_M, $t327)[1];
$l8 = __mul32($l14, $l8);
$l0 = ($l8 + (__mul32($l6, (($l2 - $l0) & 0xFFFFFFFF)))) & 0xFFFFFFFF;
C2411::f2411(($l5 + 608) & 0xFFFFFFFF, $l8, $l0, $l3, $l4, 1221136);
$t328 = $l5 + 608; if ($t328 < 0 || $t328 + 4 > $__astroCompiler_N) __oob($t328);
$t329 = $l5 + 612; if ($t329 < 0 || $t329 + 4 > $__astroCompiler_N) __oob($t329);
C11339::f11339($l11, $l7, $l1, $l15, unpack('V', $__astroCompiler_M, $t328)[1], unpack('V', $__astroCompiler_M, $t329)[1]);
C799::f799(($l5 + 600) & 0xFFFFFFFF, $l0, $l3, $l4, 1221152);
$t330 = $l5 + 600; if ($t330 < 0 || $t330 + 4 > $__astroCompiler_N) __oob($t330);
$t331 = $l5 + 604; if ($t331 < 0 || $t331 + 4 > $__astroCompiler_N) __oob($t331);
C3376::f3376(unpack('V', $__astroCompiler_M, $t330)[1], unpack('V', $__astroCompiler_M, $t331)[1], $l9, $l10, 1221168);
break 29;
} while (false);
do {
$t332 = $l8 & 1;
if ($t332) { break 1; }
C11387::f11387(($l5 + 1012) & 0xFFFFFFFF, $l0);
do {
$t333 = $l5 + 1016; if ($t333 < 0 || $t333 + 4 > $__astroCompiler_N) __oob($t333);
$l9 = unpack('V', $__astroCompiler_M, $t333)[1];
$t334 = ($l9 === 0);
if ($t334) { break 1; }
$t335 = $l5 + 1020; if ($t335 < 0 || $t335 + 4 > $__astroCompiler_N) __oob($t335);
$l10 = unpack('V', $__astroCompiler_M, $t335)[1];
$t336 = $l5 + 1012; if ($t336 < 0 || $t336 + 4 > $__astroCompiler_N) __oob($t336);
$l6 = unpack('V', $__astroCompiler_M, $t336)[1];
$t337 = C11388::f11388($l0);
$l11 = $t337;
$t338 = C11351::f11351(4);
$l0 = $t338;
$l12 = __divu($l6, $l0);
$t339 = C11351::f11351(4);
$l8 = $t339;
$t340 = ($l0 > $l6);
if ($t340) { break 20; }
$l13 = __mul32($l8, $l12);
$l8 = ($l13 + $l10) & 0xFFFFFFFF;
$l14 = __divu($l2, $l12);
$l6 = 0;
$l0 = $l3;
$l15 = $l1;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t341 = ($l6 >= $l14);
if ($t341) { break 2; }
C11327::f11327(($l5 + 552) & 0xFFFFFFFF, $l13, $l0, $l8, 1221184);
$t342 = $l5 + 552; if ($t342 < 0 || $t342 + 4 > $__astroCompiler_N) __oob($t342);
$t343 = $l5 + 556; if ($t343 < 0 || $t343 + 4 > $__astroCompiler_N) __oob($t343);
C11342::f11342($l11, $l15, $l12, unpack('V', $__astroCompiler_M, $t342)[1], unpack('V', $__astroCompiler_M, $t343)[1]);
C799::f799(($l5 + 544) & 0xFFFFFFFF, $l13, $l0, $l8, 1221200);
$t344 = $l5 + 544; if ($t344 < 0 || $t344 + 4 > $__astroCompiler_N) __oob($t344);
$t345 = $l5 + 548; if ($t345 < 0 || $t345 + 4 > $__astroCompiler_N) __oob($t345);
C3376::f3376(unpack('V', $__astroCompiler_M, $t344)[1], unpack('V', $__astroCompiler_M, $t345)[1], $l9, $l10, 1221216);
$l0 = ($l0 + $l8) & 0xFFFFFFFF;
$l15 = ($l15 + $l12) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = __mul32($l14, $l12);
$t346 = ($l2 <= $l0);
if ($t346) { break 30; }
C799::f799(($l5 + 576) & 0xFFFFFFFF, $l0, $l1, $l2, 1221120);
$t347 = $l5 + 580; if ($t347 < 0 || $t347 + 4 > $__astroCompiler_N) __oob($t347);
$l6 = unpack('V', $__astroCompiler_M, $t347)[1];
$t348 = $l5 + 576; if ($t348 < 0 || $t348 + 4 > $__astroCompiler_N) __oob($t348);
$l15 = unpack('V', $__astroCompiler_M, $t348)[1];
$l8 = __mul32($l14, $l8);
$l0 = ($l8 + ((((($l2 - $l0) & 0xFFFFFFFF) << (1 & 31)) & 0xFFFFFFFF) & 1073741822)) & 0xFFFFFFFF;
C2411::f2411(($l5 + 568) & 0xFFFFFFFF, $l8, $l0, $l3, $l4, 1221136);
$t349 = $l5 + 568; if ($t349 < 0 || $t349 + 4 > $__astroCompiler_N) __oob($t349);
$t350 = $l5 + 572; if ($t350 < 0 || $t350 + 4 > $__astroCompiler_N) __oob($t350);
C11342::f11342($l11, $l15, $l6, unpack('V', $__astroCompiler_M, $t349)[1], unpack('V', $__astroCompiler_M, $t350)[1]);
C799::f799(($l5 + 560) & 0xFFFFFFFF, $l0, $l3, $l4, 1221152);
$t351 = $l5 + 560; if ($t351 < 0 || $t351 + 4 > $__astroCompiler_N) __oob($t351);
$t352 = $l5 + 564; if ($t352 < 0 || $t352 + 4 > $__astroCompiler_N) __oob($t352);
C3376::f3376(unpack('V', $__astroCompiler_M, $t351)[1], unpack('V', $__astroCompiler_M, $t352)[1], $l9, $l10, 1221168);
break 30;
} while (false);
$t353 = C11388::f11388($l0);
C11342::f11342($t353, $l1, $l2, $l3, $l4);
break 29;
} while (false);
C11387::f11387(($l5 + 1012) & 0xFFFFFFFF, $l0);
do {
$t354 = $l5 + 1016; if ($t354 < 0 || $t354 + 4 > $__astroCompiler_N) __oob($t354);
$l9 = unpack('V', $__astroCompiler_M, $t354)[1];
$t355 = ($l9 === 0);
if ($t355) { break 1; }
$t356 = $l5 + 1020; if ($t356 < 0 || $t356 + 4 > $__astroCompiler_N) __oob($t356);
$l10 = unpack('V', $__astroCompiler_M, $t356)[1];
$t357 = $l5 + 1012; if ($t357 < 0 || $t357 + 4 > $__astroCompiler_N) __oob($t357);
$l6 = unpack('V', $__astroCompiler_M, $t357)[1];
$t358 = C11388::f11388($l0);
$l11 = $t358;
$t359 = C11351::f11351(4);
$l0 = $t359;
$l12 = __divu($l6, $l0);
$t360 = C11351::f11351(4);
$l8 = $t360;
$t361 = ($l0 > $l6);
if ($t361) { break 20; }
$l13 = __mul32($l8, $l12);
$l8 = ($l13 + $l10) & 0xFFFFFFFF;
$l14 = __divu($l2, $l12);
$l6 = 0;
$l0 = $l3;
$l15 = $l1;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t362 = ($l6 >= $l14);
if ($t362) { break 2; }
C11327::f11327(($l5 + 512) & 0xFFFFFFFF, $l13, $l0, $l8, 1221184);
$t363 = $l5 + 512; if ($t363 < 0 || $t363 + 4 > $__astroCompiler_N) __oob($t363);
$t364 = $l5 + 516; if ($t364 < 0 || $t364 + 4 > $__astroCompiler_N) __oob($t364);
C11342::f11342($l11, $l15, $l12, unpack('V', $__astroCompiler_M, $t363)[1], unpack('V', $__astroCompiler_M, $t364)[1]);
C799::f799(($l5 + 504) & 0xFFFFFFFF, $l13, $l0, $l8, 1221200);
$t365 = $l5 + 504; if ($t365 < 0 || $t365 + 4 > $__astroCompiler_N) __oob($t365);
$t366 = $l5 + 508; if ($t366 < 0 || $t366 + 4 > $__astroCompiler_N) __oob($t366);
C3376::f3376(unpack('V', $__astroCompiler_M, $t365)[1], unpack('V', $__astroCompiler_M, $t366)[1], $l9, $l10, 1221216);
$l0 = ($l0 + $l8) & 0xFFFFFFFF;
$l15 = ($l15 + $l12) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = __mul32($l14, $l12);
$t367 = ($l2 <= $l0);
if ($t367) { break 29; }
$t368 = C11351::f11351(4);
$l6 = $t368;
C799::f799(($l5 + 536) & 0xFFFFFFFF, $l0, $l1, $l2, 1221120);
$t369 = $l5 + 540; if ($t369 < 0 || $t369 + 4 > $__astroCompiler_N) __oob($t369);
$l15 = unpack('V', $__astroCompiler_M, $t369)[1];
$t370 = $l5 + 536; if ($t370 < 0 || $t370 + 4 > $__astroCompiler_N) __oob($t370);
$l1 = unpack('V', $__astroCompiler_M, $t370)[1];
$l8 = __mul32($l14, $l8);
$l0 = ($l8 + (__mul32($l6, (($l2 - $l0) & 0xFFFFFFFF)))) & 0xFFFFFFFF;
C2411::f2411(($l5 + 528) & 0xFFFFFFFF, $l8, $l0, $l3, $l4, 1221136);
$t371 = $l5 + 528; if ($t371 < 0 || $t371 + 4 > $__astroCompiler_N) __oob($t371);
$t372 = $l5 + 532; if ($t372 < 0 || $t372 + 4 > $__astroCompiler_N) __oob($t372);
C11341::f11341($l11, $l7, $l1, $l15, unpack('V', $__astroCompiler_M, $t371)[1], unpack('V', $__astroCompiler_M, $t372)[1]);
C799::f799(($l5 + 520) & 0xFFFFFFFF, $l0, $l3, $l4, 1221152);
$t373 = $l5 + 520; if ($t373 < 0 || $t373 + 4 > $__astroCompiler_N) __oob($t373);
$t374 = $l5 + 524; if ($t374 < 0 || $t374 + 4 > $__astroCompiler_N) __oob($t374);
C3376::f3376(unpack('V', $__astroCompiler_M, $t373)[1], unpack('V', $__astroCompiler_M, $t374)[1], $l9, $l10, 1221168);
break 29;
} while (false);
$t375 = C11388::f11388($l0);
C11341::f11341($t375, $l7, $l1, $l2, $l3, $l4);
break 28;
} while (false);
$t376 = C11386::f11386($l0);
$l6 = $t376;
C11385::f11385(($l5 + 832) & 0xFFFFFFFF, $l0);
$t377 = $l5 + 833; if ($t377 < 0 || $t377 + 1 > $__astroCompiler_N) __oob($t377);
$l7 = ord($__astroCompiler_M[$t377]);
$t378 = $l5 + 832; if ($t378 < 0 || $t378 + 1 > $__astroCompiler_N) __oob($t378);
$l8 = ord($__astroCompiler_M[$t378]);
do {
$t379 = $l6;
if ($t379) { break 1; }
do {
do {
$t380 = (($l8 & 1) === 0);
if ($t380) { break 1; }
C11387::f11387(($l5 + 1012) & 0xFFFFFFFF, $l0);
$t381 = $l5 + 1016; if ($t381 < 0 || $t381 + 4 > $__astroCompiler_N) __oob($t381);
$l9 = unpack('V', $__astroCompiler_M, $t381)[1];
$t382 = $l9;
if ($t382) { break 2; }
$t383 = C11388::f11388($l0);
C11343::f11343($t383, $l7, $l1, $l2, $l3, $l4);
break 30;
} while (false);
C11387::f11387(($l5 + 1012) & 0xFFFFFFFF, $l0);
do {
$t384 = $l5 + 1016; if ($t384 < 0 || $t384 + 4 > $__astroCompiler_N) __oob($t384);
$l9 = unpack('V', $__astroCompiler_M, $t384)[1];
$t385 = ($l9 === 0);
if ($t385) { break 1; }
$t386 = $l5 + 1020; if ($t386 < 0 || $t386 + 4 > $__astroCompiler_N) __oob($t386);
$l10 = unpack('V', $__astroCompiler_M, $t386)[1];
$t387 = $l5 + 1012; if ($t387 < 0 || $t387 + 4 > $__astroCompiler_N) __oob($t387);
$l6 = unpack('V', $__astroCompiler_M, $t387)[1];
$t388 = C11388::f11388($l0);
$l11 = $t388;
$t389 = C11351::f11351(5);
$l8 = $t389;
$l0 = __divu($l6, $l8);
$t390 = C11351::f11351(5);
$l15 = $t390;
$t391 = ($l8 > $l6);
if ($t391) { break 22; }
$l13 = __mul32($l15, $l0);
$l8 = ($l13 + $l10) & 0xFFFFFFFF;
$l12 = __mul32($l0, 5);
$l14 = __divu($l2, $l12);
$l6 = 0;
$l0 = $l3;
$l15 = $l1;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t392 = ($l6 >= $l14);
if ($t392) { break 2; }
C11327::f11327(($l5 + 800) & 0xFFFFFFFF, $l13, $l0, $l8, 1221184);
$t393 = $l5 + 800; if ($t393 < 0 || $t393 + 4 > $__astroCompiler_N) __oob($t393);
$t394 = $l5 + 804; if ($t394 < 0 || $t394 + 4 > $__astroCompiler_N) __oob($t394);
C11344::f11344($l11, $l15, $l12, unpack('V', $__astroCompiler_M, $t393)[1], unpack('V', $__astroCompiler_M, $t394)[1]);
C799::f799(($l5 + 792) & 0xFFFFFFFF, $l13, $l0, $l8, 1221200);
$t395 = $l5 + 792; if ($t395 < 0 || $t395 + 4 > $__astroCompiler_N) __oob($t395);
$t396 = $l5 + 796; if ($t396 < 0 || $t396 + 4 > $__astroCompiler_N) __oob($t396);
C3376::f3376(unpack('V', $__astroCompiler_M, $t395)[1], unpack('V', $__astroCompiler_M, $t396)[1], $l9, $l10, 1221216);
$l0 = ($l0 + $l8) & 0xFFFFFFFF;
$l15 = ($l15 + $l12) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = __mul32($l14, $l12);
$t397 = ($l2 <= $l0);
if ($t397) { break 30; }
C799::f799(($l5 + 824) & 0xFFFFFFFF, $l0, $l1, $l2, 1221120);
$t398 = $l5 + 828; if ($t398 < 0 || $t398 + 4 > $__astroCompiler_N) __oob($t398);
$l6 = unpack('V', $__astroCompiler_M, $t398)[1];
$t399 = $l5 + 824; if ($t399 < 0 || $t399 + 4 > $__astroCompiler_N) __oob($t399);
$l15 = unpack('V', $__astroCompiler_M, $t399)[1];
$l8 = __mul32($l14, $l8);
$l0 = ($l8 + (__divu(((((($l2 - $l0) & 0xFFFFFFFF) << (3 & 31)) & 0xFFFFFFFF) | 4), 5))) & 0xFFFFFFFF;
C2411::f2411(($l5 + 816) & 0xFFFFFFFF, $l8, $l0, $l3, $l4, 1221136);
$t400 = $l5 + 816; if ($t400 < 0 || $t400 + 4 > $__astroCompiler_N) __oob($t400);
$t401 = $l5 + 820; if ($t401 < 0 || $t401 + 4 > $__astroCompiler_N) __oob($t401);
C11344::f11344($l11, $l15, $l6, unpack('V', $__astroCompiler_M, $t400)[1], unpack('V', $__astroCompiler_M, $t401)[1]);
C799::f799(($l5 + 808) & 0xFFFFFFFF, $l0, $l3, $l4, 1221152);
$t402 = $l5 + 808; if ($t402 < 0 || $t402 + 4 > $__astroCompiler_N) __oob($t402);
$t403 = $l5 + 812; if ($t403 < 0 || $t403 + 4 > $__astroCompiler_N) __oob($t403);
C3376::f3376(unpack('V', $__astroCompiler_M, $t402)[1], unpack('V', $__astroCompiler_M, $t403)[1], $l9, $l10, 1221168);
break 30;
} while (false);
$t404 = C11388::f11388($l0);
C11344::f11344($t404, $l1, $l2, $l3, $l4);
break 29;
} while (false);
$t405 = $l5 + 1020; if ($t405 < 0 || $t405 + 4 > $__astroCompiler_N) __oob($t405);
$l10 = unpack('V', $__astroCompiler_M, $t405)[1];
$t406 = $l5 + 1012; if ($t406 < 0 || $t406 + 4 > $__astroCompiler_N) __oob($t406);
$l6 = unpack('V', $__astroCompiler_M, $t406)[1];
$t407 = C11388::f11388($l0);
$l11 = $t407;
$t408 = C11351::f11351(5);
$l8 = $t408;
$l0 = __divu($l6, $l8);
$t409 = C11351::f11351(5);
$l15 = $t409;
$t410 = ($l8 > $l6);
if ($t410) { break 21; }
$l13 = __mul32($l15, $l0);
$l8 = ($l13 + $l10) & 0xFFFFFFFF;
$l12 = __mul32($l0, 5);
$l14 = __divu($l2, $l12);
$l6 = 0;
$l0 = $l3;
$l15 = $l1;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t411 = ($l6 >= $l14);
if ($t411) { break 2; }
C11327::f11327(($l5 + 760) & 0xFFFFFFFF, $l13, $l0, $l8, 1221184);
$t412 = $l5 + 760; if ($t412 < 0 || $t412 + 4 > $__astroCompiler_N) __oob($t412);
$t413 = $l5 + 764; if ($t413 < 0 || $t413 + 4 > $__astroCompiler_N) __oob($t413);
C11344::f11344($l11, $l15, $l12, unpack('V', $__astroCompiler_M, $t412)[1], unpack('V', $__astroCompiler_M, $t413)[1]);
C799::f799(($l5 + 752) & 0xFFFFFFFF, $l13, $l0, $l8, 1221200);
$t414 = $l5 + 752; if ($t414 < 0 || $t414 + 4 > $__astroCompiler_N) __oob($t414);
$t415 = $l5 + 756; if ($t415 < 0 || $t415 + 4 > $__astroCompiler_N) __oob($t415);
C3376::f3376(unpack('V', $__astroCompiler_M, $t414)[1], unpack('V', $__astroCompiler_M, $t415)[1], $l9, $l10, 1221216);
$l0 = ($l0 + $l8) & 0xFFFFFFFF;
$l15 = ($l15 + $l12) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = __mul32($l14, $l12);
$t416 = ($l2 <= $l0);
if ($t416) { break 28; }
$t417 = C11369::f11369(($l2 - $l0) & 0xFFFFFFFF);
$l6 = $t417;
C799::f799(($l5 + 784) & 0xFFFFFFFF, $l0, $l1, $l2, 1221120);
$t418 = $l5 + 788; if ($t418 < 0 || $t418 + 4 > $__astroCompiler_N) __oob($t418);
$l0 = unpack('V', $__astroCompiler_M, $t418)[1];
$t419 = $l5 + 784; if ($t419 < 0 || $t419 + 4 > $__astroCompiler_N) __oob($t419);
$l2 = unpack('V', $__astroCompiler_M, $t419)[1];
$l8 = __mul32($l14, $l8);
$l6 = ($l6 + $l8) & 0xFFFFFFFF;
C2411::f2411(($l5 + 776) & 0xFFFFFFFF, $l8, $l6, $l3, $l4, 1221136);
$t420 = $l5 + 776; if ($t420 < 0 || $t420 + 4 > $__astroCompiler_N) __oob($t420);
$t421 = $l5 + 780; if ($t421 < 0 || $t421 + 4 > $__astroCompiler_N) __oob($t421);
C11343::f11343($l11, $l7, $l2, $l0, unpack('V', $__astroCompiler_M, $t420)[1], unpack('V', $__astroCompiler_M, $t421)[1]);
C799::f799(($l5 + 768) & 0xFFFFFFFF, $l6, $l3, $l4, 1221152);
$t422 = $l5 + 768; if ($t422 < 0 || $t422 + 4 > $__astroCompiler_N) __oob($t422);
$t423 = $l5 + 772; if ($t423 < 0 || $t423 + 4 > $__astroCompiler_N) __oob($t423);
C3376::f3376(unpack('V', $__astroCompiler_M, $t422)[1], unpack('V', $__astroCompiler_M, $t423)[1], $l9, $l10, 1221168);
break 28;
} while (false);
do {
$t424 = $l8 & 1;
if ($t424) { break 1; }
C11387::f11387(($l5 + 1012) & 0xFFFFFFFF, $l0);
do {
$t425 = $l5 + 1016; if ($t425 < 0 || $t425 + 4 > $__astroCompiler_N) __oob($t425);
$l9 = unpack('V', $__astroCompiler_M, $t425)[1];
$t426 = ($l9 === 0);
if ($t426) { break 1; }
$t427 = $l5 + 1020; if ($t427 < 0 || $t427 + 4 > $__astroCompiler_N) __oob($t427);
$l10 = unpack('V', $__astroCompiler_M, $t427)[1];
$t428 = $l5 + 1012; if ($t428 < 0 || $t428 + 4 > $__astroCompiler_N) __oob($t428);
$l6 = unpack('V', $__astroCompiler_M, $t428)[1];
$t429 = C11388::f11388($l0);
$l11 = $t429;
$t430 = C11351::f11351(5);
$l8 = $t430;
$l0 = __divu($l6, $l8);
$t431 = C11351::f11351(5);
$l15 = $t431;
$t432 = ($l8 > $l6);
if ($t432) { break 23; }
$l13 = __mul32($l15, $l0);
$l8 = ($l13 + $l10) & 0xFFFFFFFF;
$l12 = __mul32($l0, 5);
$l14 = __divu($l2, $l12);
$l6 = 0;
$l0 = $l3;
$l15 = $l1;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t433 = ($l6 >= $l14);
if ($t433) { break 2; }
C11327::f11327(($l5 + 720) & 0xFFFFFFFF, $l13, $l0, $l8, 1221184);
$t434 = $l5 + 720; if ($t434 < 0 || $t434 + 4 > $__astroCompiler_N) __oob($t434);
$t435 = $l5 + 724; if ($t435 < 0 || $t435 + 4 > $__astroCompiler_N) __oob($t435);
C11346::f11346($l11, $l15, $l12, unpack('V', $__astroCompiler_M, $t434)[1], unpack('V', $__astroCompiler_M, $t435)[1]);
C799::f799(($l5 + 712) & 0xFFFFFFFF, $l13, $l0, $l8, 1221200);
$t436 = $l5 + 712; if ($t436 < 0 || $t436 + 4 > $__astroCompiler_N) __oob($t436);
$t437 = $l5 + 716; if ($t437 < 0 || $t437 + 4 > $__astroCompiler_N) __oob($t437);
C3376::f3376(unpack('V', $__astroCompiler_M, $t436)[1], unpack('V', $__astroCompiler_M, $t437)[1], $l9, $l10, 1221216);
$l0 = ($l0 + $l8) & 0xFFFFFFFF;
$l15 = ($l15 + $l12) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = __mul32($l14, $l12);
$t438 = ($l2 <= $l0);
if ($t438) { break 29; }
C799::f799(($l5 + 744) & 0xFFFFFFFF, $l0, $l1, $l2, 1221120);
$t439 = $l5 + 748; if ($t439 < 0 || $t439 + 4 > $__astroCompiler_N) __oob($t439);
$l6 = unpack('V', $__astroCompiler_M, $t439)[1];
$t440 = $l5 + 744; if ($t440 < 0 || $t440 + 4 > $__astroCompiler_N) __oob($t440);
$l15 = unpack('V', $__astroCompiler_M, $t440)[1];
$l8 = __mul32($l14, $l8);
$l0 = ($l8 + (__divu(((((($l2 - $l0) & 0xFFFFFFFF) << (3 & 31)) & 0xFFFFFFFF) | 4), 5))) & 0xFFFFFFFF;
C2411::f2411(($l5 + 736) & 0xFFFFFFFF, $l8, $l0, $l3, $l4, 1221136);
$t441 = $l5 + 736; if ($t441 < 0 || $t441 + 4 > $__astroCompiler_N) __oob($t441);
$t442 = $l5 + 740; if ($t442 < 0 || $t442 + 4 > $__astroCompiler_N) __oob($t442);
C11346::f11346($l11, $l15, $l6, unpack('V', $__astroCompiler_M, $t441)[1], unpack('V', $__astroCompiler_M, $t442)[1]);
C799::f799(($l5 + 728) & 0xFFFFFFFF, $l0, $l3, $l4, 1221152);
$t443 = $l5 + 728; if ($t443 < 0 || $t443 + 4 > $__astroCompiler_N) __oob($t443);
$t444 = $l5 + 732; if ($t444 < 0 || $t444 + 4 > $__astroCompiler_N) __oob($t444);
C3376::f3376(unpack('V', $__astroCompiler_M, $t443)[1], unpack('V', $__astroCompiler_M, $t444)[1], $l9, $l10, 1221168);
break 29;
} while (false);
$t445 = C11388::f11388($l0);
C11346::f11346($t445, $l1, $l2, $l3, $l4);
break 28;
} while (false);
C11387::f11387(($l5 + 1012) & 0xFFFFFFFF, $l0);
do {
$t446 = $l5 + 1016; if ($t446 < 0 || $t446 + 4 > $__astroCompiler_N) __oob($t446);
$l9 = unpack('V', $__astroCompiler_M, $t446)[1];
$t447 = ($l9 === 0);
if ($t447) { break 1; }
$t448 = $l5 + 1020; if ($t448 < 0 || $t448 + 4 > $__astroCompiler_N) __oob($t448);
$l10 = unpack('V', $__astroCompiler_M, $t448)[1];
$t449 = $l5 + 1012; if ($t449 < 0 || $t449 + 4 > $__astroCompiler_N) __oob($t449);
$l6 = unpack('V', $__astroCompiler_M, $t449)[1];
$t450 = C11388::f11388($l0);
$l11 = $t450;
$t451 = C11351::f11351(5);
$l8 = $t451;
$l0 = __divu($l6, $l8);
$t452 = C11351::f11351(5);
$l15 = $t452;
$t453 = ($l8 > $l6);
if ($t453) { break 23; }
$l13 = __mul32($l15, $l0);
$l8 = ($l13 + $l10) & 0xFFFFFFFF;
$l12 = __mul32($l0, 5);
$l14 = __divu($l2, $l12);
$l6 = 0;
$l0 = $l3;
$l15 = $l1;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t454 = ($l6 >= $l14);
if ($t454) { break 2; }
C11327::f11327(($l5 + 680) & 0xFFFFFFFF, $l13, $l0, $l8, 1221184);
$t455 = $l5 + 680; if ($t455 < 0 || $t455 + 4 > $__astroCompiler_N) __oob($t455);
$t456 = $l5 + 684; if ($t456 < 0 || $t456 + 4 > $__astroCompiler_N) __oob($t456);
C11346::f11346($l11, $l15, $l12, unpack('V', $__astroCompiler_M, $t455)[1], unpack('V', $__astroCompiler_M, $t456)[1]);
C799::f799(($l5 + 672) & 0xFFFFFFFF, $l13, $l0, $l8, 1221200);
$t457 = $l5 + 672; if ($t457 < 0 || $t457 + 4 > $__astroCompiler_N) __oob($t457);
$t458 = $l5 + 676; if ($t458 < 0 || $t458 + 4 > $__astroCompiler_N) __oob($t458);
C3376::f3376(unpack('V', $__astroCompiler_M, $t457)[1], unpack('V', $__astroCompiler_M, $t458)[1], $l9, $l10, 1221216);
$l0 = ($l0 + $l8) & 0xFFFFFFFF;
$l15 = ($l15 + $l12) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = __mul32($l14, $l12);
$t459 = ($l2 <= $l0);
if ($t459) { break 28; }
$t460 = C11369::f11369(($l2 - $l0) & 0xFFFFFFFF);
$l6 = $t460;
C799::f799(($l5 + 704) & 0xFFFFFFFF, $l0, $l1, $l2, 1221120);
$t461 = $l5 + 708; if ($t461 < 0 || $t461 + 4 > $__astroCompiler_N) __oob($t461);
$l0 = unpack('V', $__astroCompiler_M, $t461)[1];
$t462 = $l5 + 704; if ($t462 < 0 || $t462 + 4 > $__astroCompiler_N) __oob($t462);
$l2 = unpack('V', $__astroCompiler_M, $t462)[1];
$l8 = __mul32($l14, $l8);
$l6 = ($l6 + $l8) & 0xFFFFFFFF;
C2411::f2411(($l5 + 696) & 0xFFFFFFFF, $l8, $l6, $l3, $l4, 1221136);
$t463 = $l5 + 696; if ($t463 < 0 || $t463 + 4 > $__astroCompiler_N) __oob($t463);
$t464 = $l5 + 700; if ($t464 < 0 || $t464 + 4 > $__astroCompiler_N) __oob($t464);
C11345::f11345($l11, $l7, $l2, $l0, unpack('V', $__astroCompiler_M, $t463)[1], unpack('V', $__astroCompiler_M, $t464)[1]);
C799::f799(($l5 + 688) & 0xFFFFFFFF, $l6, $l3, $l4, 1221152);
$t465 = $l5 + 688; if ($t465 < 0 || $t465 + 4 > $__astroCompiler_N) __oob($t465);
$t466 = $l5 + 692; if ($t466 < 0 || $t466 + 4 > $__astroCompiler_N) __oob($t466);
C3376::f3376(unpack('V', $__astroCompiler_M, $t465)[1], unpack('V', $__astroCompiler_M, $t466)[1], $l9, $l10, 1221168);
break 28;
} while (false);
$t467 = C11388::f11388($l0);
C11345::f11345($t467, $l7, $l1, $l2, $l3, $l4);
break 27;
} while (false);
$t468 = C11386::f11386($l0);
$l6 = $t468;
C11385::f11385(($l5 + 1000) & 0xFFFFFFFF, $l0);
$t469 = $l5 + 1001; if ($t469 < 0 || $t469 + 1 > $__astroCompiler_N) __oob($t469);
$l7 = ord($__astroCompiler_M[$t469]);
$t470 = $l5 + 1000; if ($t470 < 0 || $t470 + 1 > $__astroCompiler_N) __oob($t470);
$l8 = ord($__astroCompiler_M[$t470]);
do {
$t471 = $l6;
if ($t471) { break 1; }
do {
do {
$t472 = (($l8 & 1) === 0);
if ($t472) { break 1; }
C11387::f11387(($l5 + 1012) & 0xFFFFFFFF, $l0);
$t473 = $l5 + 1016; if ($t473 < 0 || $t473 + 4 > $__astroCompiler_N) __oob($t473);
$l9 = unpack('V', $__astroCompiler_M, $t473)[1];
$t474 = $l9;
if ($t474) { break 2; }
$t475 = C11388::f11388($l0);
C11347::f11347($t475, $l7, $l1, $l2, $l3, $l4);
break 29;
} while (false);
C11387::f11387(($l5 + 1012) & 0xFFFFFFFF, $l0);
do {
$t476 = $l5 + 1016; if ($t476 < 0 || $t476 + 4 > $__astroCompiler_N) __oob($t476);
$l9 = unpack('V', $__astroCompiler_M, $t476)[1];
$t477 = ($l9 === 0);
if ($t477) { break 1; }
$t478 = $l5 + 1020; if ($t478 < 0 || $t478 + 4 > $__astroCompiler_N) __oob($t478);
$l10 = unpack('V', $__astroCompiler_M, $t478)[1];
$t479 = $l5 + 1012; if ($t479 < 0 || $t479 + 4 > $__astroCompiler_N) __oob($t479);
$l6 = unpack('V', $__astroCompiler_M, $t479)[1];
$t480 = C11388::f11388($l0);
$l11 = $t480;
$t481 = C11351::f11351(6);
$l8 = $t481;
$l0 = __divu($l6, $l8);
$t482 = C11351::f11351(6);
$l15 = $t482;
$t483 = ($l8 > $l6);
if ($t483) { break 25; }
$l13 = __mul32($l15, $l0);
$l8 = ($l13 + $l10) & 0xFFFFFFFF;
$l12 = __mul32($l0, 3);
$l14 = __divu($l2, $l12);
$l6 = 0;
$l0 = $l3;
$l15 = $l1;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t484 = ($l6 >= $l14);
if ($t484) { break 2; }
C11327::f11327(($l5 + 968) & 0xFFFFFFFF, $l13, $l0, $l8, 1221184);
$t485 = $l5 + 968; if ($t485 < 0 || $t485 + 4 > $__astroCompiler_N) __oob($t485);
$t486 = $l5 + 972; if ($t486 < 0 || $t486 + 4 > $__astroCompiler_N) __oob($t486);
C11348::f11348($l11, $l15, $l12, unpack('V', $__astroCompiler_M, $t485)[1], unpack('V', $__astroCompiler_M, $t486)[1]);
C799::f799(($l5 + 960) & 0xFFFFFFFF, $l13, $l0, $l8, 1221200);
$t487 = $l5 + 960; if ($t487 < 0 || $t487 + 4 > $__astroCompiler_N) __oob($t487);
$t488 = $l5 + 964; if ($t488 < 0 || $t488 + 4 > $__astroCompiler_N) __oob($t488);
C3376::f3376(unpack('V', $__astroCompiler_M, $t487)[1], unpack('V', $__astroCompiler_M, $t488)[1], $l9, $l10, 1221216);
$l0 = ($l0 + $l8) & 0xFFFFFFFF;
$l15 = ($l15 + $l12) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = __mul32($l14, $l12);
$t489 = ($l2 <= $l0);
if ($t489) { break 29; }
C799::f799(($l5 + 992) & 0xFFFFFFFF, $l0, $l1, $l2, 1221120);
$t490 = $l5 + 996; if ($t490 < 0 || $t490 + 4 > $__astroCompiler_N) __oob($t490);
$l6 = unpack('V', $__astroCompiler_M, $t490)[1];
$t491 = $l5 + 992; if ($t491 < 0 || $t491 + 4 > $__astroCompiler_N) __oob($t491);
$l15 = unpack('V', $__astroCompiler_M, $t491)[1];
$l8 = __mul32($l14, $l8);
$l0 = ($l8 + (__divu(((((($l2 - $l0) & 0xFFFFFFFF) << (3 & 31)) & 0xFFFFFFFF) | 4), 6))) & 0xFFFFFFFF;
C2411::f2411(($l5 + 984) & 0xFFFFFFFF, $l8, $l0, $l3, $l4, 1221136);
$t492 = $l5 + 984; if ($t492 < 0 || $t492 + 4 > $__astroCompiler_N) __oob($t492);
$t493 = $l5 + 988; if ($t493 < 0 || $t493 + 4 > $__astroCompiler_N) __oob($t493);
C11348::f11348($l11, $l15, $l6, unpack('V', $__astroCompiler_M, $t492)[1], unpack('V', $__astroCompiler_M, $t493)[1]);
C799::f799(($l5 + 976) & 0xFFFFFFFF, $l0, $l3, $l4, 1221152);
$t494 = $l5 + 976; if ($t494 < 0 || $t494 + 4 > $__astroCompiler_N) __oob($t494);
$t495 = $l5 + 980; if ($t495 < 0 || $t495 + 4 > $__astroCompiler_N) __oob($t495);
C3376::f3376(unpack('V', $__astroCompiler_M, $t494)[1], unpack('V', $__astroCompiler_M, $t495)[1], $l9, $l10, 1221168);
break 29;
} while (false);
$t496 = C11388::f11388($l0);
C11348::f11348($t496, $l1, $l2, $l3, $l4);
break 28;
} while (false);
$t497 = $l5 + 1020; if ($t497 < 0 || $t497 + 4 > $__astroCompiler_N) __oob($t497);
$l10 = unpack('V', $__astroCompiler_M, $t497)[1];
$t498 = $l5 + 1012; if ($t498 < 0 || $t498 + 4 > $__astroCompiler_N) __oob($t498);
$l6 = unpack('V', $__astroCompiler_M, $t498)[1];
$t499 = C11388::f11388($l0);
$l11 = $t499;
$t500 = C11351::f11351(6);
$l8 = $t500;
$l0 = __divu($l6, $l8);
$t501 = C11351::f11351(6);
$l15 = $t501;
$t502 = ($l8 > $l6);
if ($t502) { break 24; }
$l13 = __mul32($l15, $l0);
$l8 = ($l13 + $l10) & 0xFFFFFFFF;
$l12 = __mul32($l0, 3);
$l14 = __divu($l2, $l12);
$l6 = 0;
$l0 = $l3;
$l15 = $l1;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t503 = ($l6 >= $l14);
if ($t503) { break 2; }
C11327::f11327(($l5 + 928) & 0xFFFFFFFF, $l13, $l0, $l8, 1221184);
$t504 = $l5 + 928; if ($t504 < 0 || $t504 + 4 > $__astroCompiler_N) __oob($t504);
$t505 = $l5 + 932; if ($t505 < 0 || $t505 + 4 > $__astroCompiler_N) __oob($t505);
C11348::f11348($l11, $l15, $l12, unpack('V', $__astroCompiler_M, $t504)[1], unpack('V', $__astroCompiler_M, $t505)[1]);
C799::f799(($l5 + 920) & 0xFFFFFFFF, $l13, $l0, $l8, 1221200);
$t506 = $l5 + 920; if ($t506 < 0 || $t506 + 4 > $__astroCompiler_N) __oob($t506);
$t507 = $l5 + 924; if ($t507 < 0 || $t507 + 4 > $__astroCompiler_N) __oob($t507);
C3376::f3376(unpack('V', $__astroCompiler_M, $t506)[1], unpack('V', $__astroCompiler_M, $t507)[1], $l9, $l10, 1221216);
$l0 = ($l0 + $l8) & 0xFFFFFFFF;
$l15 = ($l15 + $l12) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = __mul32($l14, $l12);
$t508 = ($l2 <= $l0);
if ($t508) { break 27; }
$t509 = C11370::f11370(($l2 - $l0) & 0xFFFFFFFF);
$l6 = $t509;
C799::f799(($l5 + 952) & 0xFFFFFFFF, $l0, $l1, $l2, 1221120);
$t510 = $l5 + 956; if ($t510 < 0 || $t510 + 4 > $__astroCompiler_N) __oob($t510);
$l0 = unpack('V', $__astroCompiler_M, $t510)[1];
$t511 = $l5 + 952; if ($t511 < 0 || $t511 + 4 > $__astroCompiler_N) __oob($t511);
$l2 = unpack('V', $__astroCompiler_M, $t511)[1];
$l8 = __mul32($l14, $l8);
$l6 = ($l6 + $l8) & 0xFFFFFFFF;
C2411::f2411(($l5 + 944) & 0xFFFFFFFF, $l8, $l6, $l3, $l4, 1221136);
$t512 = $l5 + 944; if ($t512 < 0 || $t512 + 4 > $__astroCompiler_N) __oob($t512);
$t513 = $l5 + 948; if ($t513 < 0 || $t513 + 4 > $__astroCompiler_N) __oob($t513);
C11347::f11347($l11, $l7, $l2, $l0, unpack('V', $__astroCompiler_M, $t512)[1], unpack('V', $__astroCompiler_M, $t513)[1]);
C799::f799(($l5 + 936) & 0xFFFFFFFF, $l6, $l3, $l4, 1221152);
$t514 = $l5 + 936; if ($t514 < 0 || $t514 + 4 > $__astroCompiler_N) __oob($t514);
$t515 = $l5 + 940; if ($t515 < 0 || $t515 + 4 > $__astroCompiler_N) __oob($t515);
C3376::f3376(unpack('V', $__astroCompiler_M, $t514)[1], unpack('V', $__astroCompiler_M, $t515)[1], $l9, $l10, 1221168);
break 27;
} while (false);
do {
$t516 = $l8 & 1;
if ($t516) { break 1; }
C11387::f11387(($l5 + 1012) & 0xFFFFFFFF, $l0);
do {
$t517 = $l5 + 1016; if ($t517 < 0 || $t517 + 4 > $__astroCompiler_N) __oob($t517);
$l9 = unpack('V', $__astroCompiler_M, $t517)[1];
$t518 = ($l9 === 0);
if ($t518) { break 1; }
$t519 = $l5 + 1020; if ($t519 < 0 || $t519 + 4 > $__astroCompiler_N) __oob($t519);
$l10 = unpack('V', $__astroCompiler_M, $t519)[1];
$t520 = $l5 + 1012; if ($t520 < 0 || $t520 + 4 > $__astroCompiler_N) __oob($t520);
$l6 = unpack('V', $__astroCompiler_M, $t520)[1];
$t521 = C11388::f11388($l0);
$l11 = $t521;
$t522 = C11351::f11351(6);
$l8 = $t522;
$l0 = __divu($l6, $l8);
$t523 = C11351::f11351(6);
$l15 = $t523;
$t524 = ($l8 > $l6);
if ($t524) { break 26; }
$l13 = __mul32($l15, $l0);
$l8 = ($l13 + $l10) & 0xFFFFFFFF;
$l12 = __mul32($l0, 3);
$l14 = __divu($l2, $l12);
$l6 = 0;
$l0 = $l3;
$l15 = $l1;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t525 = ($l6 >= $l14);
if ($t525) { break 2; }
C11327::f11327(($l5 + 888) & 0xFFFFFFFF, $l13, $l0, $l8, 1221184);
$t526 = $l5 + 888; if ($t526 < 0 || $t526 + 4 > $__astroCompiler_N) __oob($t526);
$t527 = $l5 + 892; if ($t527 < 0 || $t527 + 4 > $__astroCompiler_N) __oob($t527);
C11350::f11350($l11, $l15, $l12, unpack('V', $__astroCompiler_M, $t526)[1], unpack('V', $__astroCompiler_M, $t527)[1]);
C799::f799(($l5 + 880) & 0xFFFFFFFF, $l13, $l0, $l8, 1221200);
$t528 = $l5 + 880; if ($t528 < 0 || $t528 + 4 > $__astroCompiler_N) __oob($t528);
$t529 = $l5 + 884; if ($t529 < 0 || $t529 + 4 > $__astroCompiler_N) __oob($t529);
C3376::f3376(unpack('V', $__astroCompiler_M, $t528)[1], unpack('V', $__astroCompiler_M, $t529)[1], $l9, $l10, 1221216);
$l0 = ($l0 + $l8) & 0xFFFFFFFF;
$l15 = ($l15 + $l12) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = __mul32($l14, $l12);
$t530 = ($l2 <= $l0);
if ($t530) { break 28; }
C799::f799(($l5 + 912) & 0xFFFFFFFF, $l0, $l1, $l2, 1221120);
$t531 = $l5 + 916; if ($t531 < 0 || $t531 + 4 > $__astroCompiler_N) __oob($t531);
$l6 = unpack('V', $__astroCompiler_M, $t531)[1];
$t532 = $l5 + 912; if ($t532 < 0 || $t532 + 4 > $__astroCompiler_N) __oob($t532);
$l15 = unpack('V', $__astroCompiler_M, $t532)[1];
$l8 = __mul32($l14, $l8);
$l0 = ($l8 + (__divu(((((($l2 - $l0) & 0xFFFFFFFF) << (3 & 31)) & 0xFFFFFFFF) | 4), 6))) & 0xFFFFFFFF;
C2411::f2411(($l5 + 904) & 0xFFFFFFFF, $l8, $l0, $l3, $l4, 1221136);
$t533 = $l5 + 904; if ($t533 < 0 || $t533 + 4 > $__astroCompiler_N) __oob($t533);
$t534 = $l5 + 908; if ($t534 < 0 || $t534 + 4 > $__astroCompiler_N) __oob($t534);
C11350::f11350($l11, $l15, $l6, unpack('V', $__astroCompiler_M, $t533)[1], unpack('V', $__astroCompiler_M, $t534)[1]);
C799::f799(($l5 + 896) & 0xFFFFFFFF, $l0, $l3, $l4, 1221152);
$t535 = $l5 + 896; if ($t535 < 0 || $t535 + 4 > $__astroCompiler_N) __oob($t535);
$t536 = $l5 + 900; if ($t536 < 0 || $t536 + 4 > $__astroCompiler_N) __oob($t536);
C3376::f3376(unpack('V', $__astroCompiler_M, $t535)[1], unpack('V', $__astroCompiler_M, $t536)[1], $l9, $l10, 1221168);
break 28;
} while (false);
$t537 = C11388::f11388($l0);
C11350::f11350($t537, $l1, $l2, $l3, $l4);
break 27;
} while (false);
C11387::f11387(($l5 + 1012) & 0xFFFFFFFF, $l0);
do {
$t538 = $l5 + 1016; if ($t538 < 0 || $t538 + 4 > $__astroCompiler_N) __oob($t538);
$l9 = unpack('V', $__astroCompiler_M, $t538)[1];
$t539 = ($l9 === 0);
if ($t539) { break 1; }
$t540 = $l5 + 1020; if ($t540 < 0 || $t540 + 4 > $__astroCompiler_N) __oob($t540);
$l10 = unpack('V', $__astroCompiler_M, $t540)[1];
$t541 = $l5 + 1012; if ($t541 < 0 || $t541 + 4 > $__astroCompiler_N) __oob($t541);
$l6 = unpack('V', $__astroCompiler_M, $t541)[1];
$t542 = C11388::f11388($l0);
$l11 = $t542;
$t543 = C11351::f11351(6);
$l8 = $t543;
$l0 = __divu($l6, $l8);
$t544 = C11351::f11351(6);
$l15 = $t544;
$t545 = ($l8 > $l6);
if ($t545) { break 26; }
$l13 = __mul32($l15, $l0);
$l8 = ($l13 + $l10) & 0xFFFFFFFF;
$l12 = __mul32($l0, 3);
$l14 = __divu($l2, $l12);
$l6 = 0;
$l0 = $l3;
$l15 = $l1;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t546 = ($l6 >= $l14);
if ($t546) { break 2; }
C11327::f11327(($l5 + 848) & 0xFFFFFFFF, $l13, $l0, $l8, 1221184);
$t547 = $l5 + 848; if ($t547 < 0 || $t547 + 4 > $__astroCompiler_N) __oob($t547);
$t548 = $l5 + 852; if ($t548 < 0 || $t548 + 4 > $__astroCompiler_N) __oob($t548);
C11350::f11350($l11, $l15, $l12, unpack('V', $__astroCompiler_M, $t547)[1], unpack('V', $__astroCompiler_M, $t548)[1]);
C799::f799(($l5 + 840) & 0xFFFFFFFF, $l13, $l0, $l8, 1221200);
$t549 = $l5 + 840; if ($t549 < 0 || $t549 + 4 > $__astroCompiler_N) __oob($t549);
$t550 = $l5 + 844; if ($t550 < 0 || $t550 + 4 > $__astroCompiler_N) __oob($t550);
C3376::f3376(unpack('V', $__astroCompiler_M, $t549)[1], unpack('V', $__astroCompiler_M, $t550)[1], $l9, $l10, 1221216);
$l0 = ($l0 + $l8) & 0xFFFFFFFF;
$l15 = ($l15 + $l12) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = __mul32($l14, $l12);
$t551 = ($l2 <= $l0);
if ($t551) { break 27; }
$t552 = C11370::f11370(($l2 - $l0) & 0xFFFFFFFF);
$l6 = $t552;
C799::f799(($l5 + 872) & 0xFFFFFFFF, $l0, $l1, $l2, 1221120);
$t553 = $l5 + 876; if ($t553 < 0 || $t553 + 4 > $__astroCompiler_N) __oob($t553);
$l0 = unpack('V', $__astroCompiler_M, $t553)[1];
$t554 = $l5 + 872; if ($t554 < 0 || $t554 + 4 > $__astroCompiler_N) __oob($t554);
$l2 = unpack('V', $__astroCompiler_M, $t554)[1];
$l8 = __mul32($l14, $l8);
$l6 = ($l6 + $l8) & 0xFFFFFFFF;
C2411::f2411(($l5 + 864) & 0xFFFFFFFF, $l8, $l6, $l3, $l4, 1221136);
$t555 = $l5 + 864; if ($t555 < 0 || $t555 + 4 > $__astroCompiler_N) __oob($t555);
$t556 = $l5 + 868; if ($t556 < 0 || $t556 + 4 > $__astroCompiler_N) __oob($t556);
C11349::f11349($l11, $l7, $l2, $l0, unpack('V', $__astroCompiler_M, $t555)[1], unpack('V', $__astroCompiler_M, $t556)[1]);
C799::f799(($l5 + 856) & 0xFFFFFFFF, $l6, $l3, $l4, 1221152);
$t557 = $l5 + 856; if ($t557 < 0 || $t557 + 4 > $__astroCompiler_N) __oob($t557);
$t558 = $l5 + 860; if ($t558 < 0 || $t558 + 4 > $__astroCompiler_N) __oob($t558);
C3376::f3376(unpack('V', $__astroCompiler_M, $t557)[1], unpack('V', $__astroCompiler_M, $t558)[1], $l9, $l10, 1221168);
break 27;
} while (false);
$t559 = C11388::f11388($l0);
C11349::f11349($t559, $l7, $l1, $l2, $l3, $l4);
break 26;
} while (false);
C11751::f11751(0, ($l5 + 1008) & 0xFFFFFFFF, ($l5 + 1012) & 0xFFFFFFFF, 0, $l5, 1221408);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11819::f11819(1221104);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11819::f11819(1221104);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11819::f11819(1221104);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11819::f11819(1221104);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11819::f11819(1221104);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11819::f11819(1221104);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11819::f11819(1221104);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11819::f11819(1221104);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11819::f11819(1221104);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11819::f11819(1221104);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11819::f11819(1221104);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11819::f11819(1221104);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11819::f11819(1221104);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11819::f11819(1221104);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11819::f11819(1221104);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11819::f11819(1221104);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11819::f11819(1221104);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11819::f11819(1221104);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11819::f11819(1221104);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11819::f11819(1221104);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11819::f11819(1221104);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11819::f11819(1221104);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11819::f11819(1221104);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11819::f11819(1221104);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l5 + 1024) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
