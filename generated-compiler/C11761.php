<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11761 {
public static function f11761($l0, $l1, $l2, $l3) {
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
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l4 = ($__astroCompiler_G0 - 1328) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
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
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l36 = unpack('P', $__astroCompiler_M, $t0)[1];
$t1 = ($l36 === 0);
if ($t1) { break 1; }
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
$l37 = unpack('P', $__astroCompiler_M, $t2)[1];
$t3 = ($l37 === 0);
if ($t3) { break 2; }
$t4 = $l1 + 16; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
$l38 = unpack('P', $__astroCompiler_M, $t4)[1];
$t5 = ($l38 === 0);
if ($t5) { break 3; }
$l39 = __add64($l38, $l36);
$t6 = __ltu64($l39, $l38);
if ($t6) { break 4; }
$t7 = __ltu64($l36, $l37);
if ($t7) { break 5; }
$t8 = ($l3 <= 16);
if ($t8) { break 6; }
$t9 = $l1 + 26; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$l5 = __s8_32(ord($__astroCompiler_M[$t9]));
$t10 = $l1 + 24; if ($t10 < 0 || $t10 + 2 > $__astroCompiler_N) __oob($t10);
$l1 = __s16_32(ord($__astroCompiler_M[$t10]) | (ord($__astroCompiler_M[$t10 + 1]) << 8));
$t11 = $l4 + 8; $t12 = $l36; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
$t13 = $l4 + 168; $t14 = (__ltu64($l36, 4294967296)) ? 1 : 2; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
__fill($__astroCompiler_M, ((($l4 + 8) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, 0, 152);
$t15 = $l4 + 176; $t16 = $l37; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
$t17 = $l4 + 336; $t18 = (__ltu64($l37, 4294967296)) ? 1 : 2; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
__fill($__astroCompiler_M, ((($l4 + 176) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, 0, 152);
$t19 = $l4 + 344; $t20 = $l38; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
__st64($__astroCompiler_M, $t19, $t20);
$t21 = $l4 + 504; $t22 = (__ltu64($l38, 4294967296)) ? 1 : 2; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
__fill($__astroCompiler_M, ((($l4 + 344) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, 0, 152);
__fill($__astroCompiler_M, ($l4 + 512) & 0xFFFFFFFF, 0, 156);
$t23 = $l4 + 508; $t24 = 1; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l4 + 668; $t26 = 1; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$l6 = ((__shru64((__add64((__mul64((__sub64((__s32($l1)), (__clz64((__add64($l39, -1)))))), 1292913986)), 82746495104)), 32)) & 0xFFFFFFFF);
$l7 = __s16_32($l6 & 65535);
do {
do {
$t27 = (__s32($l1) < __s32(0));
if ($t27) { break 1; }
$t28 = C11784::f11784(($l4 + 8) & 0xFFFFFFFF, $l1);
$t29 = C11784::f11784(($l4 + 176) & 0xFFFFFFFF, $l1);
$t30 = C11784::f11784(($l4 + 344) & 0xFFFFFFFF, $l1);
break 2;
} while (false);
$t31 = C11784::f11784(($l4 + 508) & 0xFFFFFFFF, __s16_32(((0 - $l1) & 0xFFFFFFFF) & 65535));
} while (false);
do {
do {
$t32 = (__s32($l7) > __s32(4294967295));
if ($t32) { break 1; }
$l1 = ((0 - $l7) & 0xFFFFFFFF) & 65535;
$t33 = C11834::f11834(($l4 + 8) & 0xFFFFFFFF, $l1);
$t34 = C11834::f11834(($l4 + 176) & 0xFFFFFFFF, $l1);
$t35 = C11834::f11834(($l4 + 344) & 0xFFFFFFFF, $l1);
break 2;
} while (false);
$t36 = C11834::f11834(($l4 + 508) & 0xFFFFFFFF, $l6 & 32767);
} while (false);
__copy($__astroCompiler_M, ($l4 + 1164) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF, 164);
$t37 = $l4 + 1324; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l1 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = $l4 + 504; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l8 = unpack('V', $__astroCompiler_M, $t38)[1];
$l9 = (($l1 > $l8)) ? $l1 : $l8;
$t39 = ($l9 > 40);
if ($t39) { break 7; }
do {
do {
$t40 = $l9;
if ($t40) { break 1; }
$l9 = 0;
break 2;
} while (false);
$l10 = 0;
$l11 = 0;
do {
do {
$t41 = ($l9 === 1);
if ($t41) { break 1; }
$l12 = $l9 & 1;
$l13 = $l9 & 62;
$l11 = 0;
$l1 = ($l4 + 1164) & 0xFFFFFFFF;
$l6 = ($l4 + 344) & 0xFFFFFFFF;
$l10 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t42 = $l6; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l14 = unpack('V', $__astroCompiler_M, $t42)[1];
$t43 = $l1; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l15 = ($l14 + (unpack('V', $__astroCompiler_M, $t43)[1])) & 0xFFFFFFFF;
$l16 = ($l15 + ($l10 & 1)) & 0xFFFFFFFF;
$t44 = $l1; $t45 = $l16; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$l10 = ($l1 + 4) & 0xFFFFFFFF;
$t46 = (($l6 + 4) & 0xFFFFFFFF); if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l17 = unpack('V', $__astroCompiler_M, $t46)[1];
$t47 = $l10; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$t48 = $l10;
$l10 = ($l17 + (unpack('V', $__astroCompiler_M, $t47)[1])) & 0xFFFFFFFF;
$l15 = ($l10 + (((int)(($l15 < $l14))) | ((int)(($l16 < $l15))))) & 0xFFFFFFFF;
$t49 = $t48; $t50 = $l15; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$l10 = ((int)(($l10 < $l17))) | ((int)(($l15 < $l10)));
$l6 = ($l6 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l11 = ($l11 + 2) & 0xFFFFFFFF;
$t51 = ($l13 !== $l11);
if ($t51) { continue 1; }
break;
}
$t52 = ($l12 === 0);
if ($t52) { break 2; }
} while (false);
$l1 = ($l11 << (2 & 31)) & 0xFFFFFFFF;
$l6 = ((($l4 + 1164) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF;
$t53 = (((($l4 + 344) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF); if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l15 = unpack('V', $__astroCompiler_M, $t53)[1];
$t54 = $l6; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l1 = ($l15 + (unpack('V', $__astroCompiler_M, $t54)[1])) & 0xFFFFFFFF;
$t55 = $l6;
$l6 = ($l1 + $l10) & 0xFFFFFFFF;
$t56 = $t55; $t57 = $l6; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$l10 = ((int)(($l1 < $l15))) | ((int)(($l6 < $l1)));
} while (false);
$t58 = ($l10 === 0);
if ($t58) { break 1; }
$t59 = ($l9 === 40);
if ($t59) { break 9; }
$t60 = (((($l4 + 1164) & 0xFFFFFFFF) + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t61 = 1; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
} while (false);
$t62 = $l4 + 1324; $t63 = $l9; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l4 + 668; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$l18 = unpack('V', $__astroCompiler_M, $t64)[1];
$l1 = (($l18 > $l9)) ? $l18 : $l9;
$t65 = ($l1 >= 41);
if ($t65) { break 9; }
$l14 = 0;
do {
$t66 = ($l1 === 0);
if ($t66) { break 1; }
$l1 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$l10 = ((($l4 + 1164) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l11 = ((($l4 + 508) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t67 = (($l11 + $l1) & 0xFFFFFFFF); if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$l6 = unpack('V', $__astroCompiler_M, $t67)[1];
$t68 = (($l10 + $l1) & 0xFFFFFFFF); if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$l15 = unpack('V', $__astroCompiler_M, $t68)[1];
$t69 = ($l6 !== $l15);
if ($t69) { break 2; }
$l1 = ($l1 + 4294967292) & 0xFFFFFFFF;
$t70 = ($l1 === 0);
if ($t70) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l14 = (((int)(($l6 > $l15))) - ((int)(($l6 < $l15)))) & 0xFFFFFFFF;
} while (false);
do {
do {
$t71 = (__s32($l14) < __s32($l5));
if ($t71) { break 1; }
do {
do {
do {
do {
do {
$t72 = $l4 + 168; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$l11 = unpack('V', $__astroCompiler_M, $t72)[1];
$t73 = ($l11 > 40);
if ($t73) { break 1; }
do {
$t74 = $l11;
if ($t74) { break 1; }
$l11 = 0;
break 6;
} while (false);
$l14 = ($l11 << (2 & 31)) & 0xFFFFFFFF;
$l1 = ($l14 + 4294967292) & 0xFFFFFFFF;
$l6 = (($l1 >> (2 & 31)) + 1) & 0xFFFFFFFF;
$l10 = $l6 & 3;
$t75 = ($l1 >= 12);
if ($t75) { break 2; }
$l36 = 0;
$l1 = ($l4 + 8) & 0xFFFFFFFF;
break 3;
} while (false);
C11770::f11770(0, $l11, 40, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = $l6 & 2147483644;
$l36 = 0;
$l1 = ($l4 + 8) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t76 = $l1; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$l36 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t76)[1]), 10)), $l36);
$t77 = $l1; $t78 = $l36; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255); $__astroCompiler_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroCompiler_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroCompiler_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$l15 = ($l1 + 4) & 0xFFFFFFFF;
$t79 = $l15; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$l36 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t79)[1]), 10)), (__shru64($l36, 32)));
$t80 = $l15; $t81 = $l36; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$__astroCompiler_M[$t80] = chr($t81 & 255); $__astroCompiler_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroCompiler_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroCompiler_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$l15 = ($l1 + 8) & 0xFFFFFFFF;
$t82 = $l15; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$l36 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t82)[1]), 10)), (__shru64($l36, 32)));
$t83 = $l15; $t84 = $l36; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$l15 = ($l1 + 12) & 0xFFFFFFFF;
$t85 = $l15; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$l36 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t85)[1]), 10)), (__shru64($l36, 32)));
$t86 = $l15; $t87 = $l36; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$__astroCompiler_M[$t86] = chr($t87 & 255); $__astroCompiler_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroCompiler_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroCompiler_M[$t86 + 3] = chr(($t87 >> 24) & 255);
$l36 = __shru64($l36, 32);
$l1 = ($l1 + 16) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967292) & 0xFFFFFFFF;
$t88 = $l6;
if ($t88) { continue 1; }
break;
}
$t89 = ($l10 === 0);
if ($t89) { break 2; }
} while (false);
$l6 = ($l10 << (2 & 31)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t90 = $l1; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$l36 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t90)[1]), 10)), $l36);
$t91 = $l1; $t92 = $l36; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255); $__astroCompiler_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroCompiler_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroCompiler_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$l36 = __shru64($l36, 32);
$l6 = ($l6 + 4294967292) & 0xFFFFFFFF;
$t93 = $l6;
if ($t93) { continue 1; }
break;
}
} while (false);
$t94 = ($l36 === 0);
if ($t94) { break 1; }
$t95 = ($l11 === 40);
if ($t95) { break 13; }
$t96 = (((($l4 + 8) & 0xFFFFFFFF) + $l14) & 0xFFFFFFFF); $t97 = ($l36 & 0xFFFFFFFF); if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$__astroCompiler_M[$t96] = chr($t97 & 255); $__astroCompiler_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroCompiler_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroCompiler_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$l11 = ($l11 + 1) & 0xFFFFFFFF;
} while (false);
$t98 = $l4 + 168; $t99 = $l11; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$__astroCompiler_M[$t98] = chr($t99 & 255); $__astroCompiler_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroCompiler_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroCompiler_M[$t98 + 3] = chr(($t99 >> 24) & 255);
do {
do {
do {
do {
do {
$t100 = $l4 + 336; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$l10 = unpack('V', $__astroCompiler_M, $t100)[1];
$t101 = ($l10 > 40);
if ($t101) { break 1; }
$l19 = 0;
$l1 = 0;
$t102 = ($l10 === 0);
if ($t102) { break 5; }
$l16 = ($l10 << (2 & 31)) & 0xFFFFFFFF;
$l1 = ($l16 + 4294967292) & 0xFFFFFFFF;
$l6 = (($l1 >> (2 & 31)) + 1) & 0xFFFFFFFF;
$l14 = $l6 & 3;
$t103 = ($l1 >= 12);
if ($t103) { break 2; }
$l36 = 0;
$l1 = ($l4 + 176) & 0xFFFFFFFF;
break 3;
} while (false);
C11770::f11770(0, $l10, 40, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = $l6 & 2147483644;
$l36 = 0;
$l1 = ($l4 + 176) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t104 = $l1; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$l36 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t104)[1]), 10)), $l36);
$t105 = $l1; $t106 = $l36; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$__astroCompiler_M[$t105] = chr($t106 & 255); $__astroCompiler_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroCompiler_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroCompiler_M[$t105 + 3] = chr(($t106 >> 24) & 255);
$l15 = ($l1 + 4) & 0xFFFFFFFF;
$t107 = $l15; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$l36 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t107)[1]), 10)), (__shru64($l36, 32)));
$t108 = $l15; $t109 = $l36; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$__astroCompiler_M[$t108] = chr($t109 & 255); $__astroCompiler_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroCompiler_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroCompiler_M[$t108 + 3] = chr(($t109 >> 24) & 255);
$l15 = ($l1 + 8) & 0xFFFFFFFF;
$t110 = $l15; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$l36 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t110)[1]), 10)), (__shru64($l36, 32)));
$t111 = $l15; $t112 = $l36; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$__astroCompiler_M[$t111] = chr($t112 & 255); $__astroCompiler_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroCompiler_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroCompiler_M[$t111 + 3] = chr(($t112 >> 24) & 255);
$l15 = ($l1 + 12) & 0xFFFFFFFF;
$t113 = $l15; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$l36 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t113)[1]), 10)), (__shru64($l36, 32)));
$t114 = $l15; $t115 = $l36; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
$__astroCompiler_M[$t114] = chr($t115 & 255); $__astroCompiler_M[$t114 + 1] = chr(($t115 >> 8) & 255); $__astroCompiler_M[$t114 + 2] = chr(($t115 >> 16) & 255); $__astroCompiler_M[$t114 + 3] = chr(($t115 >> 24) & 255);
$l36 = __shru64($l36, 32);
$l1 = ($l1 + 16) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967292) & 0xFFFFFFFF;
$t116 = $l6;
if ($t116) { continue 1; }
break;
}
$t117 = ($l14 === 0);
if ($t117) { break 2; }
} while (false);
$l6 = ($l14 << (2 & 31)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t118 = $l1; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$l36 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t118)[1]), 10)), $l36);
$t119 = $l1; $t120 = $l36; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$__astroCompiler_M[$t119] = chr($t120 & 255); $__astroCompiler_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroCompiler_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroCompiler_M[$t119 + 3] = chr(($t120 >> 24) & 255);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$l36 = __shru64($l36, 32);
$l6 = ($l6 + 4294967292) & 0xFFFFFFFF;
$t121 = $l6;
if ($t121) { continue 1; }
break;
}
} while (false);
do {
$t122 = (((int)(($l36 === 0))) === 0);
if ($t122) { break 1; }
$l1 = $l10;
break 2;
} while (false);
$t123 = ($l10 === 40);
if ($t123) { break 14; }
$t124 = (((($l4 + 176) & 0xFFFFFFFF) + $l16) & 0xFFFFFFFF); $t125 = ($l36 & 0xFFFFFFFF); if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$__astroCompiler_M[$t124] = chr($t125 & 255); $__astroCompiler_M[$t124 + 1] = chr(($t125 >> 8) & 255); $__astroCompiler_M[$t124 + 2] = chr(($t125 >> 16) & 255); $__astroCompiler_M[$t124 + 3] = chr(($t125 >> 24) & 255);
$l1 = ($l10 + 1) & 0xFFFFFFFF;
} while (false);
$t126 = $l4 + 336; $t127 = $l1; if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
$__astroCompiler_M[$t126] = chr($t127 & 255); $__astroCompiler_M[$t126 + 1] = chr(($t127 >> 8) & 255); $__astroCompiler_M[$t126 + 2] = chr(($t127 >> 16) & 255); $__astroCompiler_M[$t126 + 3] = chr(($t127 >> 24) & 255);
do {
$t128 = ($l8 === 0);
if ($t128) { break 1; }
$l14 = ($l8 << (2 & 31)) & 0xFFFFFFFF;
$l1 = ($l14 + 4294967292) & 0xFFFFFFFF;
$l6 = (($l1 >> (2 & 31)) + 1) & 0xFFFFFFFF;
$l10 = $l6 & 3;
do {
do {
do {
$t129 = ($l1 >= 12);
if ($t129) { break 1; }
$l36 = 0;
$l1 = ($l4 + 344) & 0xFFFFFFFF;
break 2;
} while (false);
$l6 = $l6 & 2147483644;
$l36 = 0;
$l1 = ($l4 + 344) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t130 = $l1; if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
$l36 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t130)[1]), 10)), $l36);
$t131 = $l1; $t132 = $l36; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$__astroCompiler_M[$t131] = chr($t132 & 255); $__astroCompiler_M[$t131 + 1] = chr(($t132 >> 8) & 255); $__astroCompiler_M[$t131 + 2] = chr(($t132 >> 16) & 255); $__astroCompiler_M[$t131 + 3] = chr(($t132 >> 24) & 255);
$l15 = ($l1 + 4) & 0xFFFFFFFF;
$t133 = $l15; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$l36 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t133)[1]), 10)), (__shru64($l36, 32)));
$t134 = $l15; $t135 = $l36; if ($t134 < 0 || $t134 + 4 > $__astroCompiler_N) __oob($t134);
$__astroCompiler_M[$t134] = chr($t135 & 255); $__astroCompiler_M[$t134 + 1] = chr(($t135 >> 8) & 255); $__astroCompiler_M[$t134 + 2] = chr(($t135 >> 16) & 255); $__astroCompiler_M[$t134 + 3] = chr(($t135 >> 24) & 255);
$l15 = ($l1 + 8) & 0xFFFFFFFF;
$t136 = $l15; if ($t136 < 0 || $t136 + 4 > $__astroCompiler_N) __oob($t136);
$l36 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t136)[1]), 10)), (__shru64($l36, 32)));
$t137 = $l15; $t138 = $l36; if ($t137 < 0 || $t137 + 4 > $__astroCompiler_N) __oob($t137);
$__astroCompiler_M[$t137] = chr($t138 & 255); $__astroCompiler_M[$t137 + 1] = chr(($t138 >> 8) & 255); $__astroCompiler_M[$t137 + 2] = chr(($t138 >> 16) & 255); $__astroCompiler_M[$t137 + 3] = chr(($t138 >> 24) & 255);
$l15 = ($l1 + 12) & 0xFFFFFFFF;
$t139 = $l15; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
$l36 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t139)[1]), 10)), (__shru64($l36, 32)));
$t140 = $l15; $t141 = $l36; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$__astroCompiler_M[$t140] = chr($t141 & 255); $__astroCompiler_M[$t140 + 1] = chr(($t141 >> 8) & 255); $__astroCompiler_M[$t140 + 2] = chr(($t141 >> 16) & 255); $__astroCompiler_M[$t140 + 3] = chr(($t141 >> 24) & 255);
$l36 = __shru64($l36, 32);
$l1 = ($l1 + 16) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967292) & 0xFFFFFFFF;
$t142 = $l6;
if ($t142) { continue 1; }
break;
}
$t143 = ($l10 === 0);
if ($t143) { break 2; }
} while (false);
$l6 = ($l10 << (2 & 31)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t144 = $l1; if ($t144 < 0 || $t144 + 4 > $__astroCompiler_N) __oob($t144);
$l36 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t144)[1]), 10)), $l36);
$t145 = $l1; $t146 = $l36; if ($t145 < 0 || $t145 + 4 > $__astroCompiler_N) __oob($t145);
$__astroCompiler_M[$t145] = chr($t146 & 255); $__astroCompiler_M[$t145 + 1] = chr(($t146 >> 8) & 255); $__astroCompiler_M[$t145 + 2] = chr(($t146 >> 16) & 255); $__astroCompiler_M[$t145 + 3] = chr(($t146 >> 24) & 255);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$l36 = __shru64($l36, 32);
$l6 = ($l6 + 4294967292) & 0xFFFFFFFF;
$t147 = $l6;
if ($t147) { continue 1; }
break;
}
} while (false);
do {
$t148 = (((int)(($l36 === 0))) === 0);
if ($t148) { break 1; }
$l19 = $l8;
$t149 = $l4 + 504; $t150 = $l19; if ($t149 < 0 || $t149 + 4 > $__astroCompiler_N) __oob($t149);
$__astroCompiler_M[$t149] = chr($t150 & 255); $__astroCompiler_M[$t149 + 1] = chr(($t150 >> 8) & 255); $__astroCompiler_M[$t149 + 2] = chr(($t150 >> 16) & 255); $__astroCompiler_M[$t149 + 3] = chr(($t150 >> 24) & 255);
break 4;
} while (false);
$t151 = ($l8 === 40);
if ($t151) { break 15; }
$t152 = (((($l4 + 344) & 0xFFFFFFFF) + $l14) & 0xFFFFFFFF); $t153 = ($l36 & 0xFFFFFFFF); if ($t152 < 0 || $t152 + 4 > $__astroCompiler_N) __oob($t152);
$__astroCompiler_M[$t152] = chr($t153 & 255); $__astroCompiler_M[$t152 + 1] = chr(($t153 >> 8) & 255); $__astroCompiler_M[$t152 + 2] = chr(($t153 >> 16) & 255); $__astroCompiler_M[$t152 + 3] = chr(($t153 >> 24) & 255);
$l19 = ($l8 + 1) & 0xFFFFFFFF;
} while (false);
$t154 = $l4 + 504; $t155 = $l19; if ($t154 < 0 || $t154 + 4 > $__astroCompiler_N) __oob($t154);
$__astroCompiler_M[$t154] = chr($t155 & 255); $__astroCompiler_M[$t154 + 1] = chr(($t155 >> 8) & 255); $__astroCompiler_M[$t154 + 2] = chr(($t155 >> 16) & 255); $__astroCompiler_M[$t154 + 3] = chr(($t155 >> 24) & 255);
break 2;
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t156 = $l4 + 168; if ($t156 < 0 || $t156 + 4 > $__astroCompiler_N) __oob($t156);
$l11 = unpack('V', $__astroCompiler_M, $t156)[1];
$l19 = $l8;
} while (false);
__copy($__astroCompiler_M, ($l4 + 672) & 0xFFFFFFFF, ($l4 + 508) & 0xFFFFFFFF, 164);
$t157 = C11784::f11784(($l4 + 672) & 0xFFFFFFFF, 1);
$l20 = $t157;
__copy($__astroCompiler_M, ($l4 + 836) & 0xFFFFFFFF, ($l4 + 508) & 0xFFFFFFFF, 164);
$t158 = C11784::f11784(($l4 + 836) & 0xFFFFFFFF, 2);
$l21 = $t158;
__copy($__astroCompiler_M, ($l4 + 1000) & 0xFFFFFFFF, ($l4 + 508) & 0xFFFFFFFF, 164);
do {
do {
do {
do {
$t159 = C11784::f11784(($l4 + 1000) & 0xFFFFFFFF, 3);
$l22 = $t159;
$t160 = $l22 + 160; if ($t160 < 0 || $t160 + 4 > $__astroCompiler_N) __oob($t160);
$l23 = unpack('V', $__astroCompiler_M, $t160)[1];
$l24 = (($l11 > $l23)) ? $l11 : $l23;
$t161 = ($l24 > 40);
if ($t161) { break 1; }
$l25 = ((($l4 + 1164) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l26 = ((($l4 + 176) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l16 = ((($l4 + 508) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l27 = ((($l4 + 672) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l28 = ((($l4 + 836) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l12 = ((($l4 + 1000) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l6 = ((($l4 + 8) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$t162 = $l20 + 160; if ($t162 < 0 || $t162 + 4 > $__astroCompiler_N) __oob($t162);
$l29 = unpack('V', $__astroCompiler_M, $t162)[1];
$t163 = $l21 + 160; if ($t163 < 0 || $t163 + 4 > $__astroCompiler_N) __oob($t163);
$l30 = unpack('V', $__astroCompiler_M, $t163)[1];
$l17 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l31 = $l17;
do {
do {
$t164 = ($l24 === 0);
if ($t164) { break 1; }
$l1 = ($l24 << (2 & 31)) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t165 = (($l6 + $l1) & 0xFFFFFFFF); if ($t165 < 0 || $t165 + 4 > $__astroCompiler_N) __oob($t165);
$l15 = unpack('V', $__astroCompiler_M, $t165)[1];
$t166 = (($l12 + $l1) & 0xFFFFFFFF); if ($t166 < 0 || $t166 + 4 > $__astroCompiler_N) __oob($t166);
$l10 = unpack('V', $__astroCompiler_M, $t166)[1];
$t167 = ($l15 !== $l10);
if ($t167) { break 2; }
$l1 = ($l1 + 4294967292) & 0xFFFFFFFF;
$t168 = ($l1 === 0);
if ($t168) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l32 = 0;
$t169 = ($l15 < $l10);
if ($t169) { break 2; }
} while (false);
do {
$t170 = ($l24 === 0);
if ($t170) { break 1; }
$l11 = 1;
$l14 = 0;
do {
do {
$t171 = ($l24 === 1);
if ($t171) { break 1; }
$l33 = $l24 & 1;
$l8 = $l24 & 62;
$l14 = 0;
$l11 = 1;
$l1 = ($l4 + 8) & 0xFFFFFFFF;
$l15 = ($l4 + 1000) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t172 = $l1; if ($t172 < 0 || $t172 + 4 > $__astroCompiler_N) __oob($t172);
$l17 = unpack('V', $__astroCompiler_M, $t172)[1];
$t173 = $l15; if ($t173 < 0 || $t173 + 4 > $__astroCompiler_N) __oob($t173);
$l10 = ($l17 + ((unpack('V', $__astroCompiler_M, $t173)[1]) ^ 4294967295)) & 0xFFFFFFFF;
$l13 = ($l10 + ($l11 & 1)) & 0xFFFFFFFF;
$t174 = $l1; $t175 = $l13; if ($t174 < 0 || $t174 + 4 > $__astroCompiler_N) __oob($t174);
$__astroCompiler_M[$t174] = chr($t175 & 255); $__astroCompiler_M[$t174 + 1] = chr(($t175 >> 8) & 255); $__astroCompiler_M[$t174 + 2] = chr(($t175 >> 16) & 255); $__astroCompiler_M[$t174 + 3] = chr(($t175 >> 24) & 255);
$l11 = ($l1 + 4) & 0xFFFFFFFF;
$t176 = $l11; if ($t176 < 0 || $t176 + 4 > $__astroCompiler_N) __oob($t176);
$l9 = unpack('V', $__astroCompiler_M, $t176)[1];
$t177 = (($l15 + 4) & 0xFFFFFFFF); if ($t177 < 0 || $t177 + 4 > $__astroCompiler_N) __oob($t177);
$t178 = $l11;
$l11 = ($l9 + ((unpack('V', $__astroCompiler_M, $t177)[1]) ^ 4294967295)) & 0xFFFFFFFF;
$l10 = ($l11 + (((int)(($l10 < $l17))) | ((int)(($l13 < $l10))))) & 0xFFFFFFFF;
$t179 = $t178; $t180 = $l10; if ($t179 < 0 || $t179 + 4 > $__astroCompiler_N) __oob($t179);
$__astroCompiler_M[$t179] = chr($t180 & 255); $__astroCompiler_M[$t179 + 1] = chr(($t180 >> 8) & 255); $__astroCompiler_M[$t179 + 2] = chr(($t180 >> 16) & 255); $__astroCompiler_M[$t179 + 3] = chr(($t180 >> 24) & 255);
$l11 = ((int)(($l11 < $l9))) | ((int)(($l10 < $l11)));
$l15 = ($l15 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l14 = ($l14 + 2) & 0xFFFFFFFF;
$t181 = ($l8 !== $l14);
if ($t181) { continue 1; }
break;
}
$t182 = ($l33 === 0);
if ($t182) { break 2; }
} while (false);
$l1 = ($l14 << (2 & 31)) & 0xFFFFFFFF;
$l15 = ((($l4 + 8) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF;
$t183 = $l15; if ($t183 < 0 || $t183 + 4 > $__astroCompiler_N) __oob($t183);
$t184 = $l15;
$l15 = unpack('V', $__astroCompiler_M, $t183)[1];
$t185 = (($l22 + $l1) & 0xFFFFFFFF); if ($t185 < 0 || $t185 + 4 > $__astroCompiler_N) __oob($t185);
$l1 = ($l15 + ((unpack('V', $__astroCompiler_M, $t185)[1]) ^ 4294967295)) & 0xFFFFFFFF;
$l10 = ($l1 + $l11) & 0xFFFFFFFF;
$t186 = $t184; $t187 = $l10; if ($t186 < 0 || $t186 + 4 > $__astroCompiler_N) __oob($t186);
$__astroCompiler_M[$t186] = chr($t187 & 255); $__astroCompiler_M[$t186 + 1] = chr(($t187 >> 8) & 255); $__astroCompiler_M[$t186 + 2] = chr(($t187 >> 16) & 255); $__astroCompiler_M[$t186 + 3] = chr(($t187 >> 24) & 255);
$l11 = ((int)(($l1 < $l15))) | ((int)(($l10 < $l1)));
} while (false);
$t188 = ($l11 === 0);
if ($t188) { break 20; }
} while (false);
$t189 = $l4 + 168; $t190 = $l24; if ($t189 < 0 || $t189 + 4 > $__astroCompiler_N) __oob($t189);
$__astroCompiler_M[$t189] = chr($t190 & 255); $__astroCompiler_M[$t189 + 1] = chr(($t190 >> 8) & 255); $__astroCompiler_M[$t189 + 2] = chr(($t190 >> 16) & 255); $__astroCompiler_M[$t189 + 3] = chr(($t190 >> 24) & 255);
$l32 = 8;
$l11 = $l24;
} while (false);
$l24 = (($l11 > $l30)) ? $l11 : $l30;
$t191 = ($l24 >= 41);
if ($t191) { break 19; }
do {
do {
$t192 = ($l24 === 0);
if ($t192) { break 1; }
$l1 = ($l24 << (2 & 31)) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t193 = (($l6 + $l1) & 0xFFFFFFFF); if ($t193 < 0 || $t193 + 4 > $__astroCompiler_N) __oob($t193);
$l15 = unpack('V', $__astroCompiler_M, $t193)[1];
$t194 = (($l28 + $l1) & 0xFFFFFFFF); if ($t194 < 0 || $t194 + 4 > $__astroCompiler_N) __oob($t194);
$l10 = unpack('V', $__astroCompiler_M, $t194)[1];
$t195 = ($l15 !== $l10);
if ($t195) { break 2; }
$l1 = ($l1 + 4294967292) & 0xFFFFFFFF;
$t196 = ($l1 === 0);
if ($t196) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t197 = ($l15 >= $l10);
if ($t197) { break 1; }
$l24 = $l11;
break 2;
} while (false);
do {
$t198 = ($l24 === 0);
if ($t198) { break 1; }
$l11 = 1;
$l14 = 0;
do {
do {
$t199 = ($l24 === 1);
if ($t199) { break 1; }
$l33 = $l24 & 1;
$l8 = $l24 & 62;
$l14 = 0;
$l11 = 1;
$l1 = ($l4 + 8) & 0xFFFFFFFF;
$l15 = ($l4 + 836) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t200 = $l1; if ($t200 < 0 || $t200 + 4 > $__astroCompiler_N) __oob($t200);
$l17 = unpack('V', $__astroCompiler_M, $t200)[1];
$t201 = $l15; if ($t201 < 0 || $t201 + 4 > $__astroCompiler_N) __oob($t201);
$l10 = ($l17 + ((unpack('V', $__astroCompiler_M, $t201)[1]) ^ 4294967295)) & 0xFFFFFFFF;
$l13 = ($l10 + ($l11 & 1)) & 0xFFFFFFFF;
$t202 = $l1; $t203 = $l13; if ($t202 < 0 || $t202 + 4 > $__astroCompiler_N) __oob($t202);
$__astroCompiler_M[$t202] = chr($t203 & 255); $__astroCompiler_M[$t202 + 1] = chr(($t203 >> 8) & 255); $__astroCompiler_M[$t202 + 2] = chr(($t203 >> 16) & 255); $__astroCompiler_M[$t202 + 3] = chr(($t203 >> 24) & 255);
$l11 = ($l1 + 4) & 0xFFFFFFFF;
$t204 = $l11; if ($t204 < 0 || $t204 + 4 > $__astroCompiler_N) __oob($t204);
$l9 = unpack('V', $__astroCompiler_M, $t204)[1];
$t205 = (($l15 + 4) & 0xFFFFFFFF); if ($t205 < 0 || $t205 + 4 > $__astroCompiler_N) __oob($t205);
$t206 = $l11;
$l11 = ($l9 + ((unpack('V', $__astroCompiler_M, $t205)[1]) ^ 4294967295)) & 0xFFFFFFFF;
$l10 = ($l11 + (((int)(($l10 < $l17))) | ((int)(($l13 < $l10))))) & 0xFFFFFFFF;
$t207 = $t206; $t208 = $l10; if ($t207 < 0 || $t207 + 4 > $__astroCompiler_N) __oob($t207);
$__astroCompiler_M[$t207] = chr($t208 & 255); $__astroCompiler_M[$t207 + 1] = chr(($t208 >> 8) & 255); $__astroCompiler_M[$t207 + 2] = chr(($t208 >> 16) & 255); $__astroCompiler_M[$t207 + 3] = chr(($t208 >> 24) & 255);
$l11 = ((int)(($l11 < $l9))) | ((int)(($l10 < $l11)));
$l15 = ($l15 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l14 = ($l14 + 2) & 0xFFFFFFFF;
$t209 = ($l8 !== $l14);
if ($t209) { continue 1; }
break;
}
$t210 = ($l33 === 0);
if ($t210) { break 2; }
} while (false);
$l1 = ($l14 << (2 & 31)) & 0xFFFFFFFF;
$l15 = ((($l4 + 8) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF;
$t211 = $l15; if ($t211 < 0 || $t211 + 4 > $__astroCompiler_N) __oob($t211);
$t212 = $l15;
$l15 = unpack('V', $__astroCompiler_M, $t211)[1];
$t213 = (($l21 + $l1) & 0xFFFFFFFF); if ($t213 < 0 || $t213 + 4 > $__astroCompiler_N) __oob($t213);
$l1 = ($l15 + ((unpack('V', $__astroCompiler_M, $t213)[1]) ^ 4294967295)) & 0xFFFFFFFF;
$l10 = ($l1 + $l11) & 0xFFFFFFFF;
$t214 = $t212; $t215 = $l10; if ($t214 < 0 || $t214 + 4 > $__astroCompiler_N) __oob($t214);
$__astroCompiler_M[$t214] = chr($t215 & 255); $__astroCompiler_M[$t214 + 1] = chr(($t215 >> 8) & 255); $__astroCompiler_M[$t214 + 2] = chr(($t215 >> 16) & 255); $__astroCompiler_M[$t214 + 3] = chr(($t215 >> 24) & 255);
$l11 = ((int)(($l1 < $l15))) | ((int)(($l10 < $l1)));
} while (false);
$t216 = ($l11 === 0);
if ($t216) { break 22; }
} while (false);
$t217 = $l4 + 168; $t218 = $l24; if ($t217 < 0 || $t217 + 4 > $__astroCompiler_N) __oob($t217);
$__astroCompiler_M[$t217] = chr($t218 & 255); $__astroCompiler_M[$t217 + 1] = chr(($t218 >> 8) & 255); $__astroCompiler_M[$t217 + 2] = chr(($t218 >> 16) & 255); $__astroCompiler_M[$t217 + 3] = chr(($t218 >> 24) & 255);
$l32 = $l32 | 4;
} while (false);
$l33 = (($l24 > $l29)) ? $l24 : $l29;
$t219 = ($l33 >= 41);
if ($t219) { break 21; }
do {
do {
$t220 = ($l33 === 0);
if ($t220) { break 1; }
$l1 = ($l33 << (2 & 31)) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t221 = (($l6 + $l1) & 0xFFFFFFFF); if ($t221 < 0 || $t221 + 4 > $__astroCompiler_N) __oob($t221);
$l15 = unpack('V', $__astroCompiler_M, $t221)[1];
$t222 = (($l27 + $l1) & 0xFFFFFFFF); if ($t222 < 0 || $t222 + 4 > $__astroCompiler_N) __oob($t222);
$l10 = unpack('V', $__astroCompiler_M, $t222)[1];
$t223 = ($l15 !== $l10);
if ($t223) { break 2; }
$l1 = ($l1 + 4294967292) & 0xFFFFFFFF;
$t224 = ($l1 === 0);
if ($t224) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t225 = ($l15 >= $l10);
if ($t225) { break 1; }
$l33 = $l24;
break 2;
} while (false);
do {
$t226 = ($l33 === 0);
if ($t226) { break 1; }
$l11 = 1;
$l14 = 0;
do {
do {
$t227 = ($l33 === 1);
if ($t227) { break 1; }
$l24 = $l33 & 1;
$l8 = $l33 & 62;
$l14 = 0;
$l11 = 1;
$l1 = ($l4 + 8) & 0xFFFFFFFF;
$l15 = ($l4 + 672) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t228 = $l1; if ($t228 < 0 || $t228 + 4 > $__astroCompiler_N) __oob($t228);
$l17 = unpack('V', $__astroCompiler_M, $t228)[1];
$t229 = $l15; if ($t229 < 0 || $t229 + 4 > $__astroCompiler_N) __oob($t229);
$l10 = ($l17 + ((unpack('V', $__astroCompiler_M, $t229)[1]) ^ 4294967295)) & 0xFFFFFFFF;
$l13 = ($l10 + ($l11 & 1)) & 0xFFFFFFFF;
$t230 = $l1; $t231 = $l13; if ($t230 < 0 || $t230 + 4 > $__astroCompiler_N) __oob($t230);
$__astroCompiler_M[$t230] = chr($t231 & 255); $__astroCompiler_M[$t230 + 1] = chr(($t231 >> 8) & 255); $__astroCompiler_M[$t230 + 2] = chr(($t231 >> 16) & 255); $__astroCompiler_M[$t230 + 3] = chr(($t231 >> 24) & 255);
$l11 = ($l1 + 4) & 0xFFFFFFFF;
$t232 = $l11; if ($t232 < 0 || $t232 + 4 > $__astroCompiler_N) __oob($t232);
$l9 = unpack('V', $__astroCompiler_M, $t232)[1];
$t233 = (($l15 + 4) & 0xFFFFFFFF); if ($t233 < 0 || $t233 + 4 > $__astroCompiler_N) __oob($t233);
$t234 = $l11;
$l11 = ($l9 + ((unpack('V', $__astroCompiler_M, $t233)[1]) ^ 4294967295)) & 0xFFFFFFFF;
$l10 = ($l11 + (((int)(($l10 < $l17))) | ((int)(($l13 < $l10))))) & 0xFFFFFFFF;
$t235 = $t234; $t236 = $l10; if ($t235 < 0 || $t235 + 4 > $__astroCompiler_N) __oob($t235);
$__astroCompiler_M[$t235] = chr($t236 & 255); $__astroCompiler_M[$t235 + 1] = chr(($t236 >> 8) & 255); $__astroCompiler_M[$t235 + 2] = chr(($t236 >> 16) & 255); $__astroCompiler_M[$t235 + 3] = chr(($t236 >> 24) & 255);
$l11 = ((int)(($l11 < $l9))) | ((int)(($l10 < $l11)));
$l15 = ($l15 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l14 = ($l14 + 2) & 0xFFFFFFFF;
$t237 = ($l8 !== $l14);
if ($t237) { continue 1; }
break;
}
$t238 = ($l24 === 0);
if ($t238) { break 2; }
} while (false);
$l1 = ($l14 << (2 & 31)) & 0xFFFFFFFF;
$l15 = ((($l4 + 8) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF;
$t239 = $l15; if ($t239 < 0 || $t239 + 4 > $__astroCompiler_N) __oob($t239);
$t240 = $l15;
$l15 = unpack('V', $__astroCompiler_M, $t239)[1];
$t241 = (($l20 + $l1) & 0xFFFFFFFF); if ($t241 < 0 || $t241 + 4 > $__astroCompiler_N) __oob($t241);
$l1 = ($l15 + ((unpack('V', $__astroCompiler_M, $t241)[1]) ^ 4294967295)) & 0xFFFFFFFF;
$l10 = ($l1 + $l11) & 0xFFFFFFFF;
$t242 = $t240; $t243 = $l10; if ($t242 < 0 || $t242 + 4 > $__astroCompiler_N) __oob($t242);
$__astroCompiler_M[$t242] = chr($t243 & 255); $__astroCompiler_M[$t242 + 1] = chr(($t243 >> 8) & 255); $__astroCompiler_M[$t242 + 2] = chr(($t243 >> 16) & 255); $__astroCompiler_M[$t242 + 3] = chr(($t243 >> 24) & 255);
$l11 = ((int)(($l1 < $l15))) | ((int)(($l10 < $l1)));
} while (false);
$t244 = ($l11 === 0);
if ($t244) { break 24; }
} while (false);
$t245 = $l4 + 168; $t246 = $l33; if ($t245 < 0 || $t245 + 4 > $__astroCompiler_N) __oob($t245);
$__astroCompiler_M[$t245] = chr($t246 & 255); $__astroCompiler_M[$t245 + 1] = chr(($t246 >> 8) & 255); $__astroCompiler_M[$t245 + 2] = chr(($t246 >> 16) & 255); $__astroCompiler_M[$t245 + 3] = chr(($t246 >> 24) & 255);
$l32 = ($l32 + 2) & 0xFFFFFFFF;
} while (false);
$l24 = (($l33 > $l18)) ? $l33 : $l18;
$t247 = ($l24 >= 41);
if ($t247) { break 23; }
do {
do {
$t248 = ($l24 === 0);
if ($t248) { break 1; }
$l1 = ($l24 << (2 & 31)) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t249 = (($l6 + $l1) & 0xFFFFFFFF); if ($t249 < 0 || $t249 + 4 > $__astroCompiler_N) __oob($t249);
$l15 = unpack('V', $__astroCompiler_M, $t249)[1];
$t250 = (($l16 + $l1) & 0xFFFFFFFF); if ($t250 < 0 || $t250 + 4 > $__astroCompiler_N) __oob($t250);
$l10 = unpack('V', $__astroCompiler_M, $t250)[1];
$t251 = ($l15 !== $l10);
if ($t251) { break 2; }
$l1 = ($l1 + 4294967292) & 0xFFFFFFFF;
$t252 = ($l1 === 0);
if ($t252) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t253 = ($l15 >= $l10);
if ($t253) { break 1; }
$l24 = $l33;
break 2;
} while (false);
do {
$t254 = ($l24 === 0);
if ($t254) { break 1; }
$l11 = 1;
$l14 = 0;
do {
do {
$t255 = ($l24 === 1);
if ($t255) { break 1; }
$l33 = $l24 & 1;
$l8 = $l24 & 62;
$l14 = 0;
$l11 = 1;
$l1 = ($l4 + 8) & 0xFFFFFFFF;
$l15 = ($l4 + 508) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t256 = $l1; if ($t256 < 0 || $t256 + 4 > $__astroCompiler_N) __oob($t256);
$l17 = unpack('V', $__astroCompiler_M, $t256)[1];
$t257 = $l15; if ($t257 < 0 || $t257 + 4 > $__astroCompiler_N) __oob($t257);
$l10 = ($l17 + ((unpack('V', $__astroCompiler_M, $t257)[1]) ^ 4294967295)) & 0xFFFFFFFF;
$l13 = ($l10 + ($l11 & 1)) & 0xFFFFFFFF;
$t258 = $l1; $t259 = $l13; if ($t258 < 0 || $t258 + 4 > $__astroCompiler_N) __oob($t258);
$__astroCompiler_M[$t258] = chr($t259 & 255); $__astroCompiler_M[$t258 + 1] = chr(($t259 >> 8) & 255); $__astroCompiler_M[$t258 + 2] = chr(($t259 >> 16) & 255); $__astroCompiler_M[$t258 + 3] = chr(($t259 >> 24) & 255);
$l11 = ($l1 + 4) & 0xFFFFFFFF;
$t260 = $l11; if ($t260 < 0 || $t260 + 4 > $__astroCompiler_N) __oob($t260);
$l9 = unpack('V', $__astroCompiler_M, $t260)[1];
$t261 = (($l15 + 4) & 0xFFFFFFFF); if ($t261 < 0 || $t261 + 4 > $__astroCompiler_N) __oob($t261);
$t262 = $l11;
$l11 = ($l9 + ((unpack('V', $__astroCompiler_M, $t261)[1]) ^ 4294967295)) & 0xFFFFFFFF;
$l10 = ($l11 + (((int)(($l10 < $l17))) | ((int)(($l13 < $l10))))) & 0xFFFFFFFF;
$t263 = $t262; $t264 = $l10; if ($t263 < 0 || $t263 + 4 > $__astroCompiler_N) __oob($t263);
$__astroCompiler_M[$t263] = chr($t264 & 255); $__astroCompiler_M[$t263 + 1] = chr(($t264 >> 8) & 255); $__astroCompiler_M[$t263 + 2] = chr(($t264 >> 16) & 255); $__astroCompiler_M[$t263 + 3] = chr(($t264 >> 24) & 255);
$l11 = ((int)(($l11 < $l9))) | ((int)(($l10 < $l11)));
$l15 = ($l15 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l14 = ($l14 + 2) & 0xFFFFFFFF;
$t265 = ($l8 !== $l14);
if ($t265) { continue 1; }
break;
}
$t266 = ($l33 === 0);
if ($t266) { break 2; }
} while (false);
$l1 = ($l14 << (2 & 31)) & 0xFFFFFFFF;
$l15 = ((($l4 + 8) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF;
$t267 = $l15; if ($t267 < 0 || $t267 + 4 > $__astroCompiler_N) __oob($t267);
$t268 = $l15;
$l15 = unpack('V', $__astroCompiler_M, $t267)[1];
$t269 = (((($l4 + 508) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF); if ($t269 < 0 || $t269 + 4 > $__astroCompiler_N) __oob($t269);
$l1 = ($l15 + ((unpack('V', $__astroCompiler_M, $t269)[1]) ^ 4294967295)) & 0xFFFFFFFF;
$l10 = ($l1 + $l11) & 0xFFFFFFFF;
$t270 = $t268; $t271 = $l10; if ($t270 < 0 || $t270 + 4 > $__astroCompiler_N) __oob($t270);
$__astroCompiler_M[$t270] = chr($t271 & 255); $__astroCompiler_M[$t270 + 1] = chr(($t271 >> 8) & 255); $__astroCompiler_M[$t270 + 2] = chr(($t271 >> 16) & 255); $__astroCompiler_M[$t270 + 3] = chr(($t271 >> 24) & 255);
$l11 = ((int)(($l1 < $l15))) | ((int)(($l10 < $l1)));
} while (false);
$t272 = ($l11 === 0);
if ($t272) { break 26; }
} while (false);
$t273 = $l4 + 168; $t274 = $l24; if ($t273 < 0 || $t273 + 4 > $__astroCompiler_N) __oob($t273);
$__astroCompiler_M[$t273] = chr($t274 & 255); $__astroCompiler_M[$t273 + 1] = chr(($t274 >> 8) & 255); $__astroCompiler_M[$t273 + 2] = chr(($t274 >> 16) & 255); $__astroCompiler_M[$t273 + 3] = chr(($t274 >> 24) & 255);
$l32 = ($l32 + 1) & 0xFFFFFFFF;
} while (false);
$t275 = ($l31 === $l3);
if ($t275) { break 29; }
$t276 = (($l2 + $l31) & 0xFFFFFFFF); $t277 = ($l32 + 48) & 0xFFFFFFFF; if ($t276 < 0 || $t276 + 1 > $__astroCompiler_N) __oob($t276);
$__astroCompiler_M[$t276] = chr($t277 & 255);
$t278 = $l4 + 336; if ($t278 < 0 || $t278 + 4 > $__astroCompiler_N) __oob($t278);
$l32 = unpack('V', $__astroCompiler_M, $t278)[1];
$l1 = (($l24 > $l32)) ? $l24 : $l32;
$t279 = ($l1 >= 41);
if ($t279) { break 25; }
$l34 = 0;
do {
$t280 = ($l1 === 0);
if ($t280) { break 1; }
$l1 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t281 = (($l6 + $l1) & 0xFFFFFFFF); if ($t281 < 0 || $t281 + 4 > $__astroCompiler_N) __oob($t281);
$l15 = unpack('V', $__astroCompiler_M, $t281)[1];
$t282 = (($l26 + $l1) & 0xFFFFFFFF); if ($t282 < 0 || $t282 + 4 > $__astroCompiler_N) __oob($t282);
$l10 = unpack('V', $__astroCompiler_M, $t282)[1];
$t283 = ($l15 !== $l10);
if ($t283) { break 2; }
$l1 = ($l1 + 4294967292) & 0xFFFFFFFF;
$t284 = ($l1 === 0);
if ($t284) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l34 = (((int)(($l15 > $l10))) - ((int)(($l15 < $l10)))) & 0xFFFFFFFF;
} while (false);
__copy($__astroCompiler_M, ($l4 + 1164) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF, 164);
$t285 = $l4 + 1324; if ($t285 < 0 || $t285 + 4 > $__astroCompiler_N) __oob($t285);
$l1 = unpack('V', $__astroCompiler_M, $t285)[1];
$l33 = (($l1 > $l19)) ? $l1 : $l19;
$t286 = ($l33 > 40);
if ($t286) { break 26; }
do {
do {
$t287 = $l33;
if ($t287) { break 1; }
$l33 = 0;
break 2;
} while (false);
$l11 = 0;
$l14 = 0;
do {
do {
$t288 = ($l33 === 1);
if ($t288) { break 1; }
$l35 = $l33 & 1;
$l8 = $l33 & 62;
$l14 = 0;
$l1 = ($l4 + 1164) & 0xFFFFFFFF;
$l15 = ($l4 + 344) & 0xFFFFFFFF;
$l11 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t289 = $l15; if ($t289 < 0 || $t289 + 4 > $__astroCompiler_N) __oob($t289);
$l17 = unpack('V', $__astroCompiler_M, $t289)[1];
$t290 = $l1; if ($t290 < 0 || $t290 + 4 > $__astroCompiler_N) __oob($t290);
$l10 = ($l17 + (unpack('V', $__astroCompiler_M, $t290)[1])) & 0xFFFFFFFF;
$l13 = ($l10 + ($l11 & 1)) & 0xFFFFFFFF;
$t291 = $l1; $t292 = $l13; if ($t291 < 0 || $t291 + 4 > $__astroCompiler_N) __oob($t291);
$__astroCompiler_M[$t291] = chr($t292 & 255); $__astroCompiler_M[$t291 + 1] = chr(($t292 >> 8) & 255); $__astroCompiler_M[$t291 + 2] = chr(($t292 >> 16) & 255); $__astroCompiler_M[$t291 + 3] = chr(($t292 >> 24) & 255);
$l11 = ($l1 + 4) & 0xFFFFFFFF;
$t293 = (($l15 + 4) & 0xFFFFFFFF); if ($t293 < 0 || $t293 + 4 > $__astroCompiler_N) __oob($t293);
$l9 = unpack('V', $__astroCompiler_M, $t293)[1];
$t294 = $l11; if ($t294 < 0 || $t294 + 4 > $__astroCompiler_N) __oob($t294);
$t295 = $l11;
$l11 = ($l9 + (unpack('V', $__astroCompiler_M, $t294)[1])) & 0xFFFFFFFF;
$l10 = ($l11 + (((int)(($l10 < $l17))) | ((int)(($l13 < $l10))))) & 0xFFFFFFFF;
$t296 = $t295; $t297 = $l10; if ($t296 < 0 || $t296 + 4 > $__astroCompiler_N) __oob($t296);
$__astroCompiler_M[$t296] = chr($t297 & 255); $__astroCompiler_M[$t296 + 1] = chr(($t297 >> 8) & 255); $__astroCompiler_M[$t296 + 2] = chr(($t297 >> 16) & 255); $__astroCompiler_M[$t296 + 3] = chr(($t297 >> 24) & 255);
$l11 = ((int)(($l11 < $l9))) | ((int)(($l10 < $l11)));
$l15 = ($l15 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l14 = ($l14 + 2) & 0xFFFFFFFF;
$t298 = ($l8 !== $l14);
if ($t298) { continue 1; }
break;
}
$t299 = ($l35 === 0);
if ($t299) { break 2; }
} while (false);
$l1 = ($l14 << (2 & 31)) & 0xFFFFFFFF;
$l15 = ((($l4 + 1164) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF;
$t300 = (((($l4 + 344) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF); if ($t300 < 0 || $t300 + 4 > $__astroCompiler_N) __oob($t300);
$l10 = unpack('V', $__astroCompiler_M, $t300)[1];
$t301 = $l15; if ($t301 < 0 || $t301 + 4 > $__astroCompiler_N) __oob($t301);
$l1 = ($l10 + (unpack('V', $__astroCompiler_M, $t301)[1])) & 0xFFFFFFFF;
$t302 = $l15;
$l15 = ($l1 + $l11) & 0xFFFFFFFF;
$t303 = $t302; $t304 = $l15; if ($t303 < 0 || $t303 + 4 > $__astroCompiler_N) __oob($t303);
$__astroCompiler_M[$t303] = chr($t304 & 255); $__astroCompiler_M[$t303 + 1] = chr(($t304 >> 8) & 255); $__astroCompiler_M[$t303 + 2] = chr(($t304 >> 16) & 255); $__astroCompiler_M[$t303 + 3] = chr(($t304 >> 24) & 255);
$l11 = ((int)(($l1 < $l10))) | ((int)(($l15 < $l1)));
} while (false);
$t305 = ($l11 === 0);
if ($t305) { break 1; }
$t306 = ($l33 === 40);
if ($t306) { break 28; }
$t307 = (((($l4 + 1164) & 0xFFFFFFFF) + (($l33 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t308 = 1; if ($t307 < 0 || $t307 + 4 > $__astroCompiler_N) __oob($t307);
$__astroCompiler_M[$t307] = chr($t308 & 255); $__astroCompiler_M[$t307 + 1] = chr(($t308 >> 8) & 255); $__astroCompiler_M[$t307 + 2] = chr(($t308 >> 16) & 255); $__astroCompiler_M[$t307 + 3] = chr(($t308 >> 24) & 255);
$l33 = ($l33 + 1) & 0xFFFFFFFF;
} while (false);
$t309 = $l4 + 1324; $t310 = $l33; if ($t309 < 0 || $t309 + 4 > $__astroCompiler_N) __oob($t309);
$__astroCompiler_M[$t309] = chr($t310 & 255); $__astroCompiler_M[$t309 + 1] = chr(($t310 >> 8) & 255); $__astroCompiler_M[$t309 + 2] = chr(($t310 >> 16) & 255); $__astroCompiler_M[$t309 + 3] = chr(($t310 >> 24) & 255);
$l1 = (($l18 > $l33)) ? $l18 : $l33;
$t311 = ($l1 >= 41);
if ($t311) { break 28; }
$l11 = 0;
do {
$t312 = ($l1 === 0);
if ($t312) { break 1; }
$l1 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t313 = (($l16 + $l1) & 0xFFFFFFFF); if ($t313 < 0 || $t313 + 4 > $__astroCompiler_N) __oob($t313);
$l15 = unpack('V', $__astroCompiler_M, $t313)[1];
$t314 = (($l25 + $l1) & 0xFFFFFFFF); if ($t314 < 0 || $t314 + 4 > $__astroCompiler_N) __oob($t314);
$l10 = unpack('V', $__astroCompiler_M, $t314)[1];
$t315 = ($l15 !== $l10);
if ($t315) { break 2; }
$l1 = ($l1 + 4294967292) & 0xFFFFFFFF;
$t316 = ($l1 === 0);
if ($t316) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l11 = (((int)(($l15 > $l10))) - ((int)(($l15 < $l10)))) & 0xFFFFFFFF;
} while (false);
$l17 = ($l31 + 1) & 0xFFFFFFFF;
$t317 = (__s32($l34) < __s32($l5));
if ($t317) { break 3; }
$t318 = (__s32($l11) < __s32($l5));
if ($t318) { break 4; }
$l14 = 0;
$l11 = 0;
do {
$t319 = ($l24 === 0);
if ($t319) { break 1; }
$l13 = ($l24 << (2 & 31)) & 0xFFFFFFFF;
$l1 = ($l13 + 4294967292) & 0xFFFFFFFF;
$l15 = (($l1 >> (2 & 31)) + 1) & 0xFFFFFFFF;
$l11 = $l15 & 3;
do {
do {
do {
$t320 = ($l1 >= 12);
if ($t320) { break 1; }
$l36 = 0;
$l1 = ($l4 + 8) & 0xFFFFFFFF;
break 2;
} while (false);
$l15 = $l15 & 2147483644;
$l36 = 0;
$l1 = ($l4 + 8) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t321 = $l1; if ($t321 < 0 || $t321 + 4 > $__astroCompiler_N) __oob($t321);
$l36 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t321)[1]), 10)), $l36);
$t322 = $l1; $t323 = $l36; if ($t322 < 0 || $t322 + 4 > $__astroCompiler_N) __oob($t322);
$__astroCompiler_M[$t322] = chr($t323 & 255); $__astroCompiler_M[$t322 + 1] = chr(($t323 >> 8) & 255); $__astroCompiler_M[$t322 + 2] = chr(($t323 >> 16) & 255); $__astroCompiler_M[$t322 + 3] = chr(($t323 >> 24) & 255);
$l10 = ($l1 + 4) & 0xFFFFFFFF;
$t324 = $l10; if ($t324 < 0 || $t324 + 4 > $__astroCompiler_N) __oob($t324);
$l36 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t324)[1]), 10)), (__shru64($l36, 32)));
$t325 = $l10; $t326 = $l36; if ($t325 < 0 || $t325 + 4 > $__astroCompiler_N) __oob($t325);
$__astroCompiler_M[$t325] = chr($t326 & 255); $__astroCompiler_M[$t325 + 1] = chr(($t326 >> 8) & 255); $__astroCompiler_M[$t325 + 2] = chr(($t326 >> 16) & 255); $__astroCompiler_M[$t325 + 3] = chr(($t326 >> 24) & 255);
$l10 = ($l1 + 8) & 0xFFFFFFFF;
$t327 = $l10; if ($t327 < 0 || $t327 + 4 > $__astroCompiler_N) __oob($t327);
$l36 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t327)[1]), 10)), (__shru64($l36, 32)));
$t328 = $l10; $t329 = $l36; if ($t328 < 0 || $t328 + 4 > $__astroCompiler_N) __oob($t328);
$__astroCompiler_M[$t328] = chr($t329 & 255); $__astroCompiler_M[$t328 + 1] = chr(($t329 >> 8) & 255); $__astroCompiler_M[$t328 + 2] = chr(($t329 >> 16) & 255); $__astroCompiler_M[$t328 + 3] = chr(($t329 >> 24) & 255);
$l10 = ($l1 + 12) & 0xFFFFFFFF;
$t330 = $l10; if ($t330 < 0 || $t330 + 4 > $__astroCompiler_N) __oob($t330);
$l36 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t330)[1]), 10)), (__shru64($l36, 32)));
$t331 = $l10; $t332 = $l36; if ($t331 < 0 || $t331 + 4 > $__astroCompiler_N) __oob($t331);
$__astroCompiler_M[$t331] = chr($t332 & 255); $__astroCompiler_M[$t331 + 1] = chr(($t332 >> 8) & 255); $__astroCompiler_M[$t331 + 2] = chr(($t332 >> 16) & 255); $__astroCompiler_M[$t331 + 3] = chr(($t332 >> 24) & 255);
$l36 = __shru64($l36, 32);
$l1 = ($l1 + 16) & 0xFFFFFFFF;
$l15 = ($l15 + 4294967292) & 0xFFFFFFFF;
$t333 = $l15;
if ($t333) { continue 1; }
break;
}
$t334 = ($l11 === 0);
if ($t334) { break 2; }
} while (false);
$l15 = ($l11 << (2 & 31)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t335 = $l1; if ($t335 < 0 || $t335 + 4 > $__astroCompiler_N) __oob($t335);
$l36 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t335)[1]), 10)), $l36);
$t336 = $l1; $t337 = $l36; if ($t336 < 0 || $t336 + 4 > $__astroCompiler_N) __oob($t336);
$__astroCompiler_M[$t336] = chr($t337 & 255); $__astroCompiler_M[$t336 + 1] = chr(($t337 >> 8) & 255); $__astroCompiler_M[$t336 + 2] = chr(($t337 >> 16) & 255); $__astroCompiler_M[$t336 + 3] = chr(($t337 >> 24) & 255);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$l36 = __shru64($l36, 32);
$l15 = ($l15 + 4294967292) & 0xFFFFFFFF;
$t338 = $l15;
if ($t338) { continue 1; }
break;
}
} while (false);
do {
$t339 = (((int)(($l36 === 0))) === 0);
if ($t339) { break 1; }
$l11 = $l24;
break 2;
} while (false);
$t340 = ($l24 === 40);
if ($t340) { break 31; }
$t341 = (((($l4 + 8) & 0xFFFFFFFF) + $l13) & 0xFFFFFFFF); $t342 = ($l36 & 0xFFFFFFFF); if ($t341 < 0 || $t341 + 4 > $__astroCompiler_N) __oob($t341);
$__astroCompiler_M[$t341] = chr($t342 & 255); $__astroCompiler_M[$t341 + 1] = chr(($t342 >> 8) & 255); $__astroCompiler_M[$t341 + 2] = chr(($t342 >> 16) & 255); $__astroCompiler_M[$t341 + 3] = chr(($t342 >> 24) & 255);
$l11 = ($l24 + 1) & 0xFFFFFFFF;
} while (false);
$t343 = $l4 + 168; $t344 = $l11; if ($t343 < 0 || $t343 + 4 > $__astroCompiler_N) __oob($t343);
$__astroCompiler_M[$t343] = chr($t344 & 255); $__astroCompiler_M[$t343 + 1] = chr(($t344 >> 8) & 255); $__astroCompiler_M[$t343 + 2] = chr(($t344 >> 16) & 255); $__astroCompiler_M[$t343 + 3] = chr(($t344 >> 24) & 255);
do {
$t345 = ($l32 === 0);
if ($t345) { break 1; }
$l13 = ($l32 << (2 & 31)) & 0xFFFFFFFF;
$l1 = ($l13 + 4294967292) & 0xFFFFFFFF;
$l15 = (($l1 >> (2 & 31)) + 1) & 0xFFFFFFFF;
$l14 = $l15 & 3;
do {
do {
do {
$t346 = ($l1 >= 12);
if ($t346) { break 1; }
$l36 = 0;
$l1 = ($l4 + 176) & 0xFFFFFFFF;
break 2;
} while (false);
$l15 = $l15 & 2147483644;
$l36 = 0;
$l1 = ($l4 + 176) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t347 = $l1; if ($t347 < 0 || $t347 + 4 > $__astroCompiler_N) __oob($t347);
$l36 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t347)[1]), 10)), $l36);
$t348 = $l1; $t349 = $l36; if ($t348 < 0 || $t348 + 4 > $__astroCompiler_N) __oob($t348);
$__astroCompiler_M[$t348] = chr($t349 & 255); $__astroCompiler_M[$t348 + 1] = chr(($t349 >> 8) & 255); $__astroCompiler_M[$t348 + 2] = chr(($t349 >> 16) & 255); $__astroCompiler_M[$t348 + 3] = chr(($t349 >> 24) & 255);
$l10 = ($l1 + 4) & 0xFFFFFFFF;
$t350 = $l10; if ($t350 < 0 || $t350 + 4 > $__astroCompiler_N) __oob($t350);
$l36 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t350)[1]), 10)), (__shru64($l36, 32)));
$t351 = $l10; $t352 = $l36; if ($t351 < 0 || $t351 + 4 > $__astroCompiler_N) __oob($t351);
$__astroCompiler_M[$t351] = chr($t352 & 255); $__astroCompiler_M[$t351 + 1] = chr(($t352 >> 8) & 255); $__astroCompiler_M[$t351 + 2] = chr(($t352 >> 16) & 255); $__astroCompiler_M[$t351 + 3] = chr(($t352 >> 24) & 255);
$l10 = ($l1 + 8) & 0xFFFFFFFF;
$t353 = $l10; if ($t353 < 0 || $t353 + 4 > $__astroCompiler_N) __oob($t353);
$l36 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t353)[1]), 10)), (__shru64($l36, 32)));
$t354 = $l10; $t355 = $l36; if ($t354 < 0 || $t354 + 4 > $__astroCompiler_N) __oob($t354);
$__astroCompiler_M[$t354] = chr($t355 & 255); $__astroCompiler_M[$t354 + 1] = chr(($t355 >> 8) & 255); $__astroCompiler_M[$t354 + 2] = chr(($t355 >> 16) & 255); $__astroCompiler_M[$t354 + 3] = chr(($t355 >> 24) & 255);
$l10 = ($l1 + 12) & 0xFFFFFFFF;
$t356 = $l10; if ($t356 < 0 || $t356 + 4 > $__astroCompiler_N) __oob($t356);
$l36 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t356)[1]), 10)), (__shru64($l36, 32)));
$t357 = $l10; $t358 = $l36; if ($t357 < 0 || $t357 + 4 > $__astroCompiler_N) __oob($t357);
$__astroCompiler_M[$t357] = chr($t358 & 255); $__astroCompiler_M[$t357 + 1] = chr(($t358 >> 8) & 255); $__astroCompiler_M[$t357 + 2] = chr(($t358 >> 16) & 255); $__astroCompiler_M[$t357 + 3] = chr(($t358 >> 24) & 255);
$l36 = __shru64($l36, 32);
$l1 = ($l1 + 16) & 0xFFFFFFFF;
$l15 = ($l15 + 4294967292) & 0xFFFFFFFF;
$t359 = $l15;
if ($t359) { continue 1; }
break;
}
$t360 = ($l14 === 0);
if ($t360) { break 2; }
} while (false);
$l15 = ($l14 << (2 & 31)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t361 = $l1; if ($t361 < 0 || $t361 + 4 > $__astroCompiler_N) __oob($t361);
$l36 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t361)[1]), 10)), $l36);
$t362 = $l1; $t363 = $l36; if ($t362 < 0 || $t362 + 4 > $__astroCompiler_N) __oob($t362);
$__astroCompiler_M[$t362] = chr($t363 & 255); $__astroCompiler_M[$t362 + 1] = chr(($t363 >> 8) & 255); $__astroCompiler_M[$t362 + 2] = chr(($t363 >> 16) & 255); $__astroCompiler_M[$t362 + 3] = chr(($t363 >> 24) & 255);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$l36 = __shru64($l36, 32);
$l15 = ($l15 + 4294967292) & 0xFFFFFFFF;
$t364 = $l15;
if ($t364) { continue 1; }
break;
}
} while (false);
do {
$t365 = (((int)(($l36 === 0))) === 0);
if ($t365) { break 1; }
$l14 = $l32;
break 2;
} while (false);
$t366 = ($l32 === 40);
if ($t366) { break 32; }
$t367 = (((($l4 + 176) & 0xFFFFFFFF) + $l13) & 0xFFFFFFFF); $t368 = ($l36 & 0xFFFFFFFF); if ($t367 < 0 || $t367 + 4 > $__astroCompiler_N) __oob($t367);
$__astroCompiler_M[$t367] = chr($t368 & 255); $__astroCompiler_M[$t367 + 1] = chr(($t368 >> 8) & 255); $__astroCompiler_M[$t367 + 2] = chr(($t368 >> 16) & 255); $__astroCompiler_M[$t367 + 3] = chr(($t368 >> 24) & 255);
$l14 = ($l32 + 1) & 0xFFFFFFFF;
} while (false);
$t369 = $l4 + 336; $t370 = $l14; if ($t369 < 0 || $t369 + 4 > $__astroCompiler_N) __oob($t369);
$__astroCompiler_M[$t369] = chr($t370 & 255); $__astroCompiler_M[$t369 + 1] = chr(($t370 >> 8) & 255); $__astroCompiler_M[$t369 + 2] = chr(($t370 >> 16) & 255); $__astroCompiler_M[$t369 + 3] = chr(($t370 >> 24) & 255);
do {
do {
$t371 = $l19;
if ($t371) { break 1; }
$l19 = 0;
break 2;
} while (false);
$l13 = ($l19 << (2 & 31)) & 0xFFFFFFFF;
$l1 = ($l13 + 4294967292) & 0xFFFFFFFF;
$l15 = (($l1 >> (2 & 31)) + 1) & 0xFFFFFFFF;
$l14 = $l15 & 3;
do {
do {
do {
$t372 = ($l1 >= 12);
if ($t372) { break 1; }
$l36 = 0;
$l1 = ($l4 + 344) & 0xFFFFFFFF;
break 2;
} while (false);
$l15 = $l15 & 2147483644;
$l36 = 0;
$l1 = ($l4 + 344) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t373 = $l1; if ($t373 < 0 || $t373 + 4 > $__astroCompiler_N) __oob($t373);
$l36 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t373)[1]), 10)), $l36);
$t374 = $l1; $t375 = $l36; if ($t374 < 0 || $t374 + 4 > $__astroCompiler_N) __oob($t374);
$__astroCompiler_M[$t374] = chr($t375 & 255); $__astroCompiler_M[$t374 + 1] = chr(($t375 >> 8) & 255); $__astroCompiler_M[$t374 + 2] = chr(($t375 >> 16) & 255); $__astroCompiler_M[$t374 + 3] = chr(($t375 >> 24) & 255);
$l10 = ($l1 + 4) & 0xFFFFFFFF;
$t376 = $l10; if ($t376 < 0 || $t376 + 4 > $__astroCompiler_N) __oob($t376);
$l36 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t376)[1]), 10)), (__shru64($l36, 32)));
$t377 = $l10; $t378 = $l36; if ($t377 < 0 || $t377 + 4 > $__astroCompiler_N) __oob($t377);
$__astroCompiler_M[$t377] = chr($t378 & 255); $__astroCompiler_M[$t377 + 1] = chr(($t378 >> 8) & 255); $__astroCompiler_M[$t377 + 2] = chr(($t378 >> 16) & 255); $__astroCompiler_M[$t377 + 3] = chr(($t378 >> 24) & 255);
$l10 = ($l1 + 8) & 0xFFFFFFFF;
$t379 = $l10; if ($t379 < 0 || $t379 + 4 > $__astroCompiler_N) __oob($t379);
$l36 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t379)[1]), 10)), (__shru64($l36, 32)));
$t380 = $l10; $t381 = $l36; if ($t380 < 0 || $t380 + 4 > $__astroCompiler_N) __oob($t380);
$__astroCompiler_M[$t380] = chr($t381 & 255); $__astroCompiler_M[$t380 + 1] = chr(($t381 >> 8) & 255); $__astroCompiler_M[$t380 + 2] = chr(($t381 >> 16) & 255); $__astroCompiler_M[$t380 + 3] = chr(($t381 >> 24) & 255);
$l10 = ($l1 + 12) & 0xFFFFFFFF;
$t382 = $l10; if ($t382 < 0 || $t382 + 4 > $__astroCompiler_N) __oob($t382);
$l36 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t382)[1]), 10)), (__shru64($l36, 32)));
$t383 = $l10; $t384 = $l36; if ($t383 < 0 || $t383 + 4 > $__astroCompiler_N) __oob($t383);
$__astroCompiler_M[$t383] = chr($t384 & 255); $__astroCompiler_M[$t383 + 1] = chr(($t384 >> 8) & 255); $__astroCompiler_M[$t383 + 2] = chr(($t384 >> 16) & 255); $__astroCompiler_M[$t383 + 3] = chr(($t384 >> 24) & 255);
$l36 = __shru64($l36, 32);
$l1 = ($l1 + 16) & 0xFFFFFFFF;
$l15 = ($l15 + 4294967292) & 0xFFFFFFFF;
$t385 = $l15;
if ($t385) { continue 1; }
break;
}
$t386 = ($l14 === 0);
if ($t386) { break 2; }
} while (false);
$l15 = ($l14 << (2 & 31)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t387 = $l1; if ($t387 < 0 || $t387 + 4 > $__astroCompiler_N) __oob($t387);
$l36 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t387)[1]), 10)), $l36);
$t388 = $l1; $t389 = $l36; if ($t388 < 0 || $t388 + 4 > $__astroCompiler_N) __oob($t388);
$__astroCompiler_M[$t388] = chr($t389 & 255); $__astroCompiler_M[$t388 + 1] = chr(($t389 >> 8) & 255); $__astroCompiler_M[$t388 + 2] = chr(($t389 >> 16) & 255); $__astroCompiler_M[$t388 + 3] = chr(($t389 >> 24) & 255);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$l36 = __shru64($l36, 32);
$l15 = ($l15 + 4294967292) & 0xFFFFFFFF;
$t390 = $l15;
if ($t390) { continue 1; }
break;
}
} while (false);
$t391 = ($l36 === 0);
if ($t391) { break 1; }
$t392 = ($l19 === 40);
if ($t392) { break 33; }
$t393 = (((($l4 + 344) & 0xFFFFFFFF) + $l13) & 0xFFFFFFFF); $t394 = ($l36 & 0xFFFFFFFF); if ($t393 < 0 || $t393 + 4 > $__astroCompiler_N) __oob($t393);
$__astroCompiler_M[$t393] = chr($t394 & 255); $__astroCompiler_M[$t393 + 1] = chr(($t394 >> 8) & 255); $__astroCompiler_M[$t393 + 2] = chr(($t394 >> 16) & 255); $__astroCompiler_M[$t393 + 3] = chr(($t394 >> 24) & 255);
$l19 = ($l19 + 1) & 0xFFFFFFFF;
} while (false);
$t395 = $l4 + 504; $t396 = $l19; if ($t395 < 0 || $t395 + 4 > $__astroCompiler_N) __oob($t395);
$__astroCompiler_M[$t395] = chr($t396 & 255); $__astroCompiler_M[$t395 + 1] = chr(($t396 >> 8) & 255); $__astroCompiler_M[$t395 + 2] = chr(($t396 >> 16) & 255); $__astroCompiler_M[$t395 + 3] = chr(($t396 >> 24) & 255);
$l24 = (($l11 > $l23)) ? $l11 : $l23;
$t397 = ($l24 < 41);
if ($t397) { continue 1; }
break;
}
} while (false);
C11770::f11770(0, $l24, 40, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t398 = (__s32($l11) >= __s32($l5));
if ($t398) { break 2; }
$t399 = C11784::f11784(($l4 + 8) & 0xFFFFFFFF, 1);
$t400 = $l4 + 168; if ($t400 < 0 || $t400 + 4 > $__astroCompiler_N) __oob($t400);
$l1 = unpack('V', $__astroCompiler_M, $t400)[1];
$l1 = (($l1 > $l18)) ? $l1 : $l18;
$t401 = ($l1 >= 41);
if ($t401) { break 30; }
$t402 = ($l1 === 0);
if ($t402) { break 1; }
$l1 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$l6 = ((($l4 + 508) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l15 = ((($l4 + 8) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t403 = (($l15 + $l1) & 0xFFFFFFFF); if ($t403 < 0 || $t403 + 4 > $__astroCompiler_N) __oob($t403);
$l10 = unpack('V', $__astroCompiler_M, $t403)[1];
$t404 = (($l6 + $l1) & 0xFFFFFFFF); if ($t404 < 0 || $t404 + 4 > $__astroCompiler_N) __oob($t404);
$l11 = unpack('V', $__astroCompiler_M, $t404)[1];
$t405 = ($l10 !== $l11);
if ($t405) { break 2; }
$l1 = ($l1 + 4294967292) & 0xFFFFFFFF;
$t406 = ($l1 === 0);
if ($t406) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t407 = ($l10 < $l11);
if ($t407) { break 2; }
} while (false);
$l10 = ($l2 + $l17) & 0xFFFFFFFF;
$l6 = 0;
$l1 = $l31;
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l15 = ($l2 + $l1) & 0xFFFFFFFF;
$t408 = $l15; if ($t408 < 0 || $t408 + 1 > $__astroCompiler_N) __oob($t408);
$t409 = ((ord($__astroCompiler_M[$t408])) !== 57);
if ($t409) { break 2; }
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t410 = ($l1 === 4294967295);
if ($t410) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t411 = $l15; if ($t411 < 0 || $t411 + 1 > $__astroCompiler_N) __oob($t411);
$t412 = $l15; $t413 = ((ord($__astroCompiler_M[$t411])) + 1) & 0xFFFFFFFF; if ($t412 < 0 || $t412 + 1 > $__astroCompiler_N) __oob($t412);
$__astroCompiler_M[$t412] = chr($t413 & 255);
$t414 = ($l6 === 0);
if ($t414) { break 2; }
__fill($__astroCompiler_M, ($l15 + 1) & 0xFFFFFFFF, 48, $l6);
break 2;
} while (false);
$t415 = $l2; $t416 = 49; if ($t415 < 0 || $t415 + 1 > $__astroCompiler_N) __oob($t415);
$__astroCompiler_M[$t415] = chr($t416 & 255);
do {
$t417 = ($l31 === 0);
if ($t417) { break 1; }
__fill($__astroCompiler_M, ($l2 + 1) & 0xFFFFFFFF, 48, $l31);
} while (false);
$t418 = ($l17 >= $l3);
if ($t418) { break 30; }
$t419 = $l10; $t420 = 48; if ($t419 < 0 || $t419 + 1 > $__astroCompiler_N) __oob($t419);
$__astroCompiler_M[$t419] = chr($t420 & 255);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l17 = ($l31 + 2) & 0xFFFFFFFF;
} while (false);
$t421 = ($l17 <= $l3);
if ($t421) { break 30; }
C11770::f11770(0, $l17, $l3, 1279500);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1278688, 28, 1279404);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1278880, 29, 1279420);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1278928, 28, 1279436);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1279172, 54, 1279532);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1279100, 55, 1279516);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1257730, 45, 1279452);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11770::f11770(0, $l9, 40, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(40, 40, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11770::f11770(0, $l1, 40, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(40, 40, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(40, 40, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(40, 40, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1257931, 26, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11770::f11770(0, $l24, 40, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1257931, 26, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11770::f11770(0, $l33, 40, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1257931, 26, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11770::f11770(0, $l24, 40, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1257931, 26, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11770::f11770(0, $l1, 40, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11770::f11770(0, $l33, 40, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(40, 40, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11770::f11770(0, $l1, 40, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l3, $l3, 1279468);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(40, 40, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(40, 40, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(40, 40, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11770::f11770(0, $l1, 40, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l17, $l3, 1279484);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t422 = $l0 + 8; $t423 = $l7; if ($t422 < 0 || $t422 + 2 > $__astroCompiler_N) __oob($t422);
$__astroCompiler_M[$t422] = chr($t423 & 255); $__astroCompiler_M[$t422 + 1] = chr(($t423 >> 8) & 255);
$t424 = $l0 + 4; $t425 = $l17; if ($t424 < 0 || $t424 + 4 > $__astroCompiler_N) __oob($t424);
$__astroCompiler_M[$t424] = chr($t425 & 255); $__astroCompiler_M[$t424 + 1] = chr(($t425 >> 8) & 255); $__astroCompiler_M[$t424 + 2] = chr(($t425 >> 16) & 255); $__astroCompiler_M[$t424 + 3] = chr(($t425 >> 24) & 255);
$t426 = $l0; $t427 = $l2; if ($t426 < 0 || $t426 + 4 > $__astroCompiler_N) __oob($t426);
$__astroCompiler_M[$t426] = chr($t427 & 255); $__astroCompiler_M[$t426 + 1] = chr(($t427 >> 8) & 255); $__astroCompiler_M[$t426 + 2] = chr(($t427 >> 16) & 255); $__astroCompiler_M[$t426 + 3] = chr(($t427 >> 24) & 255);
$__astroCompiler_G0 = ($l4 + 1328) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
