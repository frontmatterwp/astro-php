<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11755 {
public static function f11755($l0, $l1, $l2, $l3, $l4) {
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
$l5 = ($__astroCompiler_G0 - 832) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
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
$l34 = unpack('P', $__astroCompiler_M, $t0)[1];
$t1 = ($l34 === 0);
if ($t1) { break 1; }
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
$l35 = unpack('P', $__astroCompiler_M, $t2)[1];
$t3 = ($l35 === 0);
if ($t3) { break 2; }
$t4 = $l1 + 16; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
$l36 = unpack('P', $__astroCompiler_M, $t4)[1];
$t5 = ($l36 === 0);
if ($t5) { break 3; }
$t6 = __ltu64(($l34 ^ -1), $l36);
if ($t6) { break 4; }
$t7 = __ltu64($l34, $l35);
if ($t7) { break 5; }
$t8 = $l1 + 24; if ($t8 < 0 || $t8 + 2 > $__astroCompiler_N) __oob($t8);
$l1 = __s16_32(ord($__astroCompiler_M[$t8]) | (ord($__astroCompiler_M[$t8 + 1]) << 8));
$t9 = $l5 + 8; $t10 = $l34; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
$t11 = $l5 + 168; $t12 = (__ltu64($l34, 4294967296)) ? 1 : 2; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
__fill($__astroCompiler_M, ($l5 + 16) & 0xFFFFFFFF, 0, 152);
__fill($__astroCompiler_M, ($l5 + 180) & 0xFFFFFFFF, 0, 156);
$t13 = $l5 + 176; $t14 = 1; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l5 + 336; $t16 = 1; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$l6 = ((__shru64((__add64((__mul64((__sub64((__s32($l1)), (__clz64((__add64($l34, -1)))))), 1292913986)), 82746495104)), 32)) & 0xFFFFFFFF);
$l7 = __s16_32($l6 & 65535);
do {
do {
$t17 = (__s32($l1) < __s32(0));
if ($t17) { break 1; }
$t18 = C11784::f11784(($l5 + 8) & 0xFFFFFFFF, $l1);
break 2;
} while (false);
$t19 = C11784::f11784(($l5 + 176) & 0xFFFFFFFF, __s16_32(((0 - $l1) & 0xFFFFFFFF) & 65535));
} while (false);
do {
do {
$t20 = (__s32($l7) > __s32(4294967295));
if ($t20) { break 1; }
$t21 = C11834::f11834(($l5 + 8) & 0xFFFFFFFF, ((0 - $l7) & 0xFFFFFFFF) & 65535);
break 2;
} while (false);
$t22 = C11834::f11834(($l5 + 176) & 0xFFFFFFFF, $l6 & 32767);
} while (false);
__copy($__astroCompiler_M, ($l5 + 668) & 0xFFFFFFFF, ($l5 + 176) & 0xFFFFFFFF, 164);
$l8 = $l3;
do {
$t23 = ($l3 < 10);
if ($t23) { break 1; }
$l9 = ((($l5 + 668) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
$l8 = $l3;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
$t24 = $l5 + 828; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l1 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = ($l1 > 40);
if ($t25) { break 1; }
$t26 = ($l1 === 0);
if ($t26) { break 4; }
$l1 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$l10 = ($l1 + 4294967292) & 0xFFFFFFFF;
$t27 = $l10;
if ($t27) { break 2; }
$l1 = ((($l5 + 668) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF;
$l34 = 0;
break 3;
} while (false);
C11770::f11770(0, $l1, 40, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = ($l9 + $l1) & 0xFFFFFFFF;
$l6 = ((($l10 >> (2 & 31)) + 1) & 0xFFFFFFFF) & 2147483646;
$l34 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l11 = ($l1 + 4) & 0xFFFFFFFF;
$t28 = $l11; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l34 = ($l34 << (32 & 63)) | (unpack('V', $__astroCompiler_M, $t28)[1]);
$l35 = __divu64($l34, 1000000000);
$t29 = $l11; $t30 = $l35; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l1; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l34 = ((__sub64($l34, (__mul64($l35, 1000000000)))) << (32 & 63)) | (unpack('V', $__astroCompiler_M, $t31)[1]);
$l35 = __divu64($l34, 1000000000);
$t32 = $l1; $t33 = $l35; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$l34 = __sub64($l34, (__mul64($l35, 1000000000)));
$l1 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967294) & 0xFFFFFFFF;
$t34 = $l6;
if ($t34) { continue 1; }
break;
}
$t35 = $l10 & 4;
if ($t35) { break 2; }
$l1 = ($l1 + 8) & 0xFFFFFFFF;
} while (false);
$l1 = ($l1 + 4294967292) & 0xFFFFFFFF;
$t36 = $l1; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = $l1; $t38 = __divu64((($l34 << (32 & 63)) | (unpack('V', $__astroCompiler_M, $t36)[1])), 1000000000); if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
} while (false);
$l8 = ($l8 + 4294967287) & 0xFFFFFFFF;
$t39 = ($l8 > 9);
if ($t39) { continue 1; }
break;
}
} while (false);
$t40 = (($l8 << (2 & 31)) & 0xFFFFFFFF) + 1279548; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l6 = ((unpack('V', $__astroCompiler_M, $t40)[1]) << (1 & 31)) & 0xFFFFFFFF;
$t41 = ($l6 === 0);
if ($t41) { break 6; }
do {
do {
do {
do {
do {
$t42 = $l5 + 828; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l1 = unpack('V', $__astroCompiler_M, $t42)[1];
$t43 = ($l1 > 40);
if ($t43) { break 1; }
do {
$t44 = $l1;
if ($t44) { break 1; }
$l1 = 0;
break 6;
} while (false);
$l34 = $l6;
$l1 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$l8 = ($l1 + 4294967292) & 0xFFFFFFFF;
$t45 = $l8;
if ($t45) { break 2; }
$l1 = ((($l5 + 668) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF;
$l35 = 0;
break 3;
} while (false);
C11770::f11770(0, $l1, 40, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = ((($l8 >> (2 & 31)) + 1) & 0xFFFFFFFF) & 2147483646;
$l1 = ((($l1 + (($l5 + 668) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
$l35 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l11 = ($l1 + 4) & 0xFFFFFFFF;
$t46 = $l11; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l35 = ($l35 << (32 & 63)) | (unpack('V', $__astroCompiler_M, $t46)[1]);
$l36 = __divu64($l35, $l34);
$t47 = $l11; $t48 = $l36; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l1; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l35 = ((__sub64($l35, (__mul64($l36, $l34)))) << (32 & 63)) | (unpack('V', $__astroCompiler_M, $t49)[1]);
$l36 = __divu64($l35, $l34);
$t50 = $l1; $t51 = $l36; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$l35 = __sub64($l35, (__mul64($l36, $l34)));
$l1 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967294) & 0xFFFFFFFF;
$t52 = $l6;
if ($t52) { continue 1; }
break;
}
$t53 = $l8 & 4;
if ($t53) { break 2; }
$l1 = ($l1 + 8) & 0xFFFFFFFF;
} while (false);
$l1 = ($l1 + 4294967292) & 0xFFFFFFFF;
$t54 = $l1; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$t55 = $l1; $t56 = __divu64((($l35 << (32 & 63)) | (unpack('V', $__astroCompiler_M, $t54)[1])), $l34); if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
} while (false);
$t57 = $l5 + 828; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$l1 = unpack('V', $__astroCompiler_M, $t57)[1];
} while (false);
$t58 = $l5 + 168; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$l12 = unpack('V', $__astroCompiler_M, $t58)[1];
$l13 = (($l1 > $l12)) ? $l1 : $l12;
$t59 = ($l13 > 40);
if ($t59) { break 7; }
do {
do {
$t60 = $l13;
if ($t60) { break 1; }
$l13 = 0;
break 2;
} while (false);
$l8 = 0;
$l10 = 0;
do {
do {
$t61 = ($l13 === 1);
if ($t61) { break 1; }
$l14 = $l13 & 1;
$l15 = $l13 & 62;
$l10 = 0;
$l1 = ($l5 + 668) & 0xFFFFFFFF;
$l6 = ($l5 + 8) & 0xFFFFFFFF;
$l8 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t62 = $l6; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$l9 = unpack('V', $__astroCompiler_M, $t62)[1];
$t63 = $l1; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$l11 = ($l9 + (unpack('V', $__astroCompiler_M, $t63)[1])) & 0xFFFFFFFF;
$l16 = ($l11 + ($l8 & 1)) & 0xFFFFFFFF;
$t64 = $l1; $t65 = $l16; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroCompiler_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroCompiler_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$l8 = ($l1 + 4) & 0xFFFFFFFF;
$t66 = (($l6 + 4) & 0xFFFFFFFF); if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$l17 = unpack('V', $__astroCompiler_M, $t66)[1];
$t67 = $l8; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$t68 = $l8;
$l8 = ($l17 + (unpack('V', $__astroCompiler_M, $t67)[1])) & 0xFFFFFFFF;
$l11 = ($l8 + (((int)(($l11 < $l9))) | ((int)(($l16 < $l11))))) & 0xFFFFFFFF;
$t69 = $t68; $t70 = $l11; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255); $__astroCompiler_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroCompiler_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroCompiler_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$l8 = ((int)(($l8 < $l17))) | ((int)(($l11 < $l8)));
$l6 = ($l6 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l10 = ($l10 + 2) & 0xFFFFFFFF;
$t71 = ($l15 !== $l10);
if ($t71) { continue 1; }
break;
}
$t72 = ($l14 === 0);
if ($t72) { break 2; }
} while (false);
$l1 = ($l10 << (2 & 31)) & 0xFFFFFFFF;
$l6 = ((($l5 + 668) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF;
$t73 = (((($l5 + 8) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF); if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$l11 = unpack('V', $__astroCompiler_M, $t73)[1];
$t74 = $l6; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$l1 = ($l11 + (unpack('V', $__astroCompiler_M, $t74)[1])) & 0xFFFFFFFF;
$t75 = $l6;
$l6 = ($l1 + $l8) & 0xFFFFFFFF;
$t76 = $t75; $t77 = $l6; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255); $__astroCompiler_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroCompiler_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroCompiler_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$l8 = ((int)(($l1 < $l11))) | ((int)(($l6 < $l1)));
} while (false);
$t78 = ($l8 === 0);
if ($t78) { break 1; }
$t79 = ($l13 === 40);
if ($t79) { break 9; }
$t80 = (((($l5 + 668) & 0xFFFFFFFF) + (($l13 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t81 = 1; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$__astroCompiler_M[$t80] = chr($t81 & 255); $__astroCompiler_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroCompiler_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroCompiler_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$l13 = ($l13 + 1) & 0xFFFFFFFF;
} while (false);
$t82 = $l5 + 828; $t83 = $l13; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255); $__astroCompiler_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroCompiler_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroCompiler_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l5 + 336; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$l18 = unpack('V', $__astroCompiler_M, $t84)[1];
$l1 = (($l13 > $l18)) ? $l13 : $l18;
$t85 = ($l1 >= 41);
if ($t85) { break 9; }
do {
do {
$t86 = ($l1 === 0);
if ($t86) { break 1; }
$l1 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$l6 = ((($l5 + 176) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l11 = ((($l5 + 668) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t87 = (($l11 + $l1) & 0xFFFFFFFF); if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$l8 = unpack('V', $__astroCompiler_M, $t87)[1];
$t88 = (($l6 + $l1) & 0xFFFFFFFF); if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$l10 = unpack('V', $__astroCompiler_M, $t88)[1];
$t89 = ($l8 !== $l10);
if ($t89) { break 2; }
$l1 = ($l1 + 4294967292) & 0xFFFFFFFF;
$t90 = ($l1 === 0);
if ($t90) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t91 = ($l8 >= $l10);
if ($t91) { break 1; }
do {
$t92 = $l12;
if ($t92) { break 1; }
$l12 = 0;
$t93 = $l5 + 168; $t94 = 0; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255); $__astroCompiler_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroCompiler_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroCompiler_M[$t93 + 3] = chr(($t94 >> 24) & 255);
break 3;
} while (false);
$l10 = ($l12 << (2 & 31)) & 0xFFFFFFFF;
$l1 = ($l10 + 4294967292) & 0xFFFFFFFF;
$l6 = (($l1 >> (2 & 31)) + 1) & 0xFFFFFFFF;
$l8 = $l6 & 3;
do {
do {
do {
$t95 = ($l1 >= 12);
if ($t95) { break 1; }
$l34 = 0;
$l1 = ($l5 + 8) & 0xFFFFFFFF;
break 2;
} while (false);
$l6 = $l6 & 2147483644;
$l34 = 0;
$l1 = ($l5 + 8) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t96 = $l1; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$l34 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t96)[1]), 10)), $l34);
$t97 = $l1; $t98 = $l34; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$__astroCompiler_M[$t97] = chr($t98 & 255); $__astroCompiler_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroCompiler_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroCompiler_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$l11 = ($l1 + 4) & 0xFFFFFFFF;
$t99 = $l11; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$l34 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t99)[1]), 10)), (__shru64($l34, 32)));
$t100 = $l11; $t101 = $l34; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$__astroCompiler_M[$t100] = chr($t101 & 255); $__astroCompiler_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroCompiler_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroCompiler_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$l11 = ($l1 + 8) & 0xFFFFFFFF;
$t102 = $l11; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$l34 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t102)[1]), 10)), (__shru64($l34, 32)));
$t103 = $l11; $t104 = $l34; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$__astroCompiler_M[$t103] = chr($t104 & 255); $__astroCompiler_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroCompiler_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroCompiler_M[$t103 + 3] = chr(($t104 >> 24) & 255);
$l11 = ($l1 + 12) & 0xFFFFFFFF;
$t105 = $l11; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$l34 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t105)[1]), 10)), (__shru64($l34, 32)));
$t106 = $l11; $t107 = $l34; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$__astroCompiler_M[$t106] = chr($t107 & 255); $__astroCompiler_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroCompiler_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroCompiler_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$l34 = __shru64($l34, 32);
$l1 = ($l1 + 16) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967292) & 0xFFFFFFFF;
$t108 = $l6;
if ($t108) { continue 1; }
break;
}
$t109 = ($l8 === 0);
if ($t109) { break 2; }
} while (false);
$l6 = ($l8 << (2 & 31)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t110 = $l1; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$l34 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t110)[1]), 10)), $l34);
$t111 = $l1; $t112 = $l34; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$__astroCompiler_M[$t111] = chr($t112 & 255); $__astroCompiler_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroCompiler_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroCompiler_M[$t111 + 3] = chr(($t112 >> 24) & 255);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$l34 = __shru64($l34, 32);
$l6 = ($l6 + 4294967292) & 0xFFFFFFFF;
$t113 = $l6;
if ($t113) { continue 1; }
break;
}
} while (false);
do {
$t114 = ($l34 === 0);
if ($t114) { break 1; }
$t115 = ($l12 === 40);
if ($t115) { break 13; }
$t116 = (((($l5 + 8) & 0xFFFFFFFF) + $l10) & 0xFFFFFFFF); $t117 = ($l34 & 0xFFFFFFFF); if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$__astroCompiler_M[$t116] = chr($t117 & 255); $__astroCompiler_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroCompiler_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroCompiler_M[$t116 + 3] = chr(($t117 >> 24) & 255);
$l12 = ($l12 + 1) & 0xFFFFFFFF;
} while (false);
$t118 = $l5 + 168; $t119 = $l12; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$__astroCompiler_M[$t118] = chr($t119 & 255); $__astroCompiler_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroCompiler_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroCompiler_M[$t118 + 3] = chr(($t119 >> 24) & 255);
break 2;
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
} while (false);
$l19 = 0;
$l9 = 1;
do {
do {
$l1 = __s16_32($l7 & 65535);
$l6 = __s16_32($l4 & 65535);
$l20 = (int)((__s32($l1) < __s32($l6)));
$t120 = $l20;
if ($t120) { break 1; }
$l15 = (((($l1 - $l6) & 0xFFFFFFFF) < $l3)) ? (__s16_32((($l7 - $l4) & 0xFFFFFFFF) & 65535)) : $l3;
$t121 = $l15;
if ($t121) { break 2; }
} while (false);
$l15 = 0;
break 23;
} while (false);
__copy($__astroCompiler_M, ($l5 + 340) & 0xFFFFFFFF, ($l5 + 176) & 0xFFFFFFFF, 164);
$t122 = C11784::f11784(($l5 + 340) & 0xFFFFFFFF, 1);
$l21 = $t122;
__copy($__astroCompiler_M, ($l5 + 504) & 0xFFFFFFFF, ($l5 + 176) & 0xFFFFFFFF, 164);
$t123 = C11784::f11784(($l5 + 504) & 0xFFFFFFFF, 2);
$l22 = $t123;
__copy($__astroCompiler_M, ($l5 + 668) & 0xFFFFFFFF, ($l5 + 176) & 0xFFFFFFFF, 164);
$l23 = ((($l5 + 176) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l24 = ((($l5 + 340) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l13 = ((($l5 + 8) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l14 = ((($l5 + 504) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l4 = ((($l5 + 668) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$t124 = C11784::f11784(($l5 + 668) & 0xFFFFFFFF, 3);
$l25 = $t124;
$t125 = $l21 + 160; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$l26 = unpack('V', $__astroCompiler_M, $t125)[1];
$t126 = $l22 + 160; if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
$l27 = unpack('V', $__astroCompiler_M, $t126)[1];
$t127 = $l25 + 160; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$l28 = unpack('V', $__astroCompiler_M, $t127)[1];
$l29 = 0;
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l30 = $l29;
$t128 = ($l12 >= 41);
if ($t128) { break 14; }
$t129 = ($l12 === 0);
if ($t129) { break 3; }
$l29 = ($l30 + 1) & 0xFFFFFFFF;
$l6 = ($l12 << (2 & 31)) & 0xFFFFFFFF;
$l1 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t130 = (((($l5 + 8) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF); if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
$t131 = unpack('V', $__astroCompiler_M, $t130)[1];
if ($t131) { break 2; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$t132 = ($l6 === $l1);
if ($t132) { break 5; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l31 = (($l12 > $l28)) ? $l12 : $l28;
$t133 = ($l31 >= 41);
if ($t133) { break 15; }
$l1 = ($l31 << (2 & 31)) & 0xFFFFFFFF;
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t134 = (((((($l5 + 8) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF); if ($t134 < 0 || $t134 + 4 > $__astroCompiler_N) __oob($t134);
$l6 = unpack('V', $__astroCompiler_M, $t134)[1];
$t135 = (($l4 + $l1) & 0xFFFFFFFF); if ($t135 < 0 || $t135 + 4 > $__astroCompiler_N) __oob($t135);
$l11 = unpack('V', $__astroCompiler_M, $t135)[1];
$t136 = ($l6 !== $l11);
if ($t136) { break 2; }
$l1 = ($l1 + 4294967292) & 0xFFFFFFFF;
$t137 = ($l1 === 0);
if ($t137) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l32 = 0;
$t138 = ($l6 < $l11);
if ($t138) { break 2; }
} while (false);
$l8 = 1;
$l10 = 0;
do {
do {
$t139 = ($l31 === 1);
if ($t139) { break 1; }
$l32 = $l31 & 1;
$l12 = $l31 & 62;
$l10 = 0;
$l8 = 1;
$l1 = ($l5 + 8) & 0xFFFFFFFF;
$l6 = ($l5 + 668) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t140 = $l1; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$l9 = unpack('V', $__astroCompiler_M, $t140)[1];
$t141 = $l6; if ($t141 < 0 || $t141 + 4 > $__astroCompiler_N) __oob($t141);
$l11 = ($l9 + ((unpack('V', $__astroCompiler_M, $t141)[1]) ^ 4294967295)) & 0xFFFFFFFF;
$l16 = ($l11 + ($l8 & 1)) & 0xFFFFFFFF;
$t142 = $l1; $t143 = $l16; if ($t142 < 0 || $t142 + 4 > $__astroCompiler_N) __oob($t142);
$__astroCompiler_M[$t142] = chr($t143 & 255); $__astroCompiler_M[$t142 + 1] = chr(($t143 >> 8) & 255); $__astroCompiler_M[$t142 + 2] = chr(($t143 >> 16) & 255); $__astroCompiler_M[$t142 + 3] = chr(($t143 >> 24) & 255);
$l8 = ($l1 + 4) & 0xFFFFFFFF;
$t144 = $l8; if ($t144 < 0 || $t144 + 4 > $__astroCompiler_N) __oob($t144);
$l17 = unpack('V', $__astroCompiler_M, $t144)[1];
$t145 = (($l6 + 4) & 0xFFFFFFFF); if ($t145 < 0 || $t145 + 4 > $__astroCompiler_N) __oob($t145);
$t146 = $l8;
$l8 = ($l17 + ((unpack('V', $__astroCompiler_M, $t145)[1]) ^ 4294967295)) & 0xFFFFFFFF;
$l11 = ($l8 + (((int)(($l11 < $l9))) | ((int)(($l16 < $l11))))) & 0xFFFFFFFF;
$t147 = $t146; $t148 = $l11; if ($t147 < 0 || $t147 + 4 > $__astroCompiler_N) __oob($t147);
$__astroCompiler_M[$t147] = chr($t148 & 255); $__astroCompiler_M[$t147 + 1] = chr(($t148 >> 8) & 255); $__astroCompiler_M[$t147 + 2] = chr(($t148 >> 16) & 255); $__astroCompiler_M[$t147 + 3] = chr(($t148 >> 24) & 255);
$l8 = ((int)(($l8 < $l17))) | ((int)(($l11 < $l8)));
$l6 = ($l6 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l10 = ($l10 + 2) & 0xFFFFFFFF;
$t149 = ($l12 !== $l10);
if ($t149) { continue 1; }
break;
}
$t150 = ($l32 === 0);
if ($t150) { break 2; }
} while (false);
$l1 = ($l10 << (2 & 31)) & 0xFFFFFFFF;
$l6 = ((($l5 + 8) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF;
$t151 = $l6; if ($t151 < 0 || $t151 + 4 > $__astroCompiler_N) __oob($t151);
$t152 = $l6;
$l6 = unpack('V', $__astroCompiler_M, $t151)[1];
$t153 = (($l25 + $l1) & 0xFFFFFFFF); if ($t153 < 0 || $t153 + 4 > $__astroCompiler_N) __oob($t153);
$l1 = ($l6 + ((unpack('V', $__astroCompiler_M, $t153)[1]) ^ 4294967295)) & 0xFFFFFFFF;
$l11 = ($l1 + $l8) & 0xFFFFFFFF;
$t154 = $t152; $t155 = $l11; if ($t154 < 0 || $t154 + 4 > $__astroCompiler_N) __oob($t154);
$__astroCompiler_M[$t154] = chr($t155 & 255); $__astroCompiler_M[$t154 + 1] = chr(($t155 >> 8) & 255); $__astroCompiler_M[$t154 + 2] = chr(($t155 >> 16) & 255); $__astroCompiler_M[$t154 + 3] = chr(($t155 >> 24) & 255);
$l8 = ((int)(($l1 < $l6))) | ((int)(($l11 < $l1)));
} while (false);
$t156 = ($l8 === 0);
if ($t156) { break 17; }
$t157 = $l5 + 168; $t158 = $l31; if ($t157 < 0 || $t157 + 4 > $__astroCompiler_N) __oob($t157);
$__astroCompiler_M[$t157] = chr($t158 & 255); $__astroCompiler_M[$t157 + 1] = chr(($t158 >> 8) & 255); $__astroCompiler_M[$t157 + 2] = chr(($t158 >> 16) & 255); $__astroCompiler_M[$t157 + 3] = chr(($t158 >> 24) & 255);
$l32 = 8;
$l12 = $l31;
} while (false);
$l33 = (($l12 > $l27)) ? $l12 : $l27;
$t159 = ($l33 >= 41);
if ($t159) { break 17; }
$l1 = ($l33 << (2 & 31)) & 0xFFFFFFFF;
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t160 = (((((($l5 + 8) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF); if ($t160 < 0 || $t160 + 4 > $__astroCompiler_N) __oob($t160);
$l6 = unpack('V', $__astroCompiler_M, $t160)[1];
$t161 = (($l14 + $l1) & 0xFFFFFFFF); if ($t161 < 0 || $t161 + 4 > $__astroCompiler_N) __oob($t161);
$l11 = unpack('V', $__astroCompiler_M, $t161)[1];
$t162 = ($l6 !== $l11);
if ($t162) { break 2; }
$l1 = ($l1 + 4294967292) & 0xFFFFFFFF;
$t163 = ($l1 === 0);
if ($t163) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t164 = ($l6 >= $l11);
if ($t164) { break 1; }
$l33 = $l12;
break 2;
} while (false);
$l8 = 1;
$l10 = 0;
do {
do {
$t165 = ($l33 === 1);
if ($t165) { break 1; }
$l31 = $l33 & 1;
$l12 = $l33 & 62;
$l10 = 0;
$l8 = 1;
$l1 = ($l5 + 8) & 0xFFFFFFFF;
$l6 = ($l5 + 504) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t166 = $l1; if ($t166 < 0 || $t166 + 4 > $__astroCompiler_N) __oob($t166);
$l9 = unpack('V', $__astroCompiler_M, $t166)[1];
$t167 = $l6; if ($t167 < 0 || $t167 + 4 > $__astroCompiler_N) __oob($t167);
$l11 = ($l9 + ((unpack('V', $__astroCompiler_M, $t167)[1]) ^ 4294967295)) & 0xFFFFFFFF;
$l16 = ($l11 + ($l8 & 1)) & 0xFFFFFFFF;
$t168 = $l1; $t169 = $l16; if ($t168 < 0 || $t168 + 4 > $__astroCompiler_N) __oob($t168);
$__astroCompiler_M[$t168] = chr($t169 & 255); $__astroCompiler_M[$t168 + 1] = chr(($t169 >> 8) & 255); $__astroCompiler_M[$t168 + 2] = chr(($t169 >> 16) & 255); $__astroCompiler_M[$t168 + 3] = chr(($t169 >> 24) & 255);
$l8 = ($l1 + 4) & 0xFFFFFFFF;
$t170 = $l8; if ($t170 < 0 || $t170 + 4 > $__astroCompiler_N) __oob($t170);
$l17 = unpack('V', $__astroCompiler_M, $t170)[1];
$t171 = (($l6 + 4) & 0xFFFFFFFF); if ($t171 < 0 || $t171 + 4 > $__astroCompiler_N) __oob($t171);
$t172 = $l8;
$l8 = ($l17 + ((unpack('V', $__astroCompiler_M, $t171)[1]) ^ 4294967295)) & 0xFFFFFFFF;
$l11 = ($l8 + (((int)(($l11 < $l9))) | ((int)(($l16 < $l11))))) & 0xFFFFFFFF;
$t173 = $t172; $t174 = $l11; if ($t173 < 0 || $t173 + 4 > $__astroCompiler_N) __oob($t173);
$__astroCompiler_M[$t173] = chr($t174 & 255); $__astroCompiler_M[$t173 + 1] = chr(($t174 >> 8) & 255); $__astroCompiler_M[$t173 + 2] = chr(($t174 >> 16) & 255); $__astroCompiler_M[$t173 + 3] = chr(($t174 >> 24) & 255);
$l8 = ((int)(($l8 < $l17))) | ((int)(($l11 < $l8)));
$l6 = ($l6 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l10 = ($l10 + 2) & 0xFFFFFFFF;
$t175 = ($l12 !== $l10);
if ($t175) { continue 1; }
break;
}
$t176 = ($l31 === 0);
if ($t176) { break 2; }
} while (false);
$l1 = ($l10 << (2 & 31)) & 0xFFFFFFFF;
$l6 = ((($l5 + 8) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF;
$t177 = $l6; if ($t177 < 0 || $t177 + 4 > $__astroCompiler_N) __oob($t177);
$t178 = $l6;
$l6 = unpack('V', $__astroCompiler_M, $t177)[1];
$t179 = (($l22 + $l1) & 0xFFFFFFFF); if ($t179 < 0 || $t179 + 4 > $__astroCompiler_N) __oob($t179);
$l1 = ($l6 + ((unpack('V', $__astroCompiler_M, $t179)[1]) ^ 4294967295)) & 0xFFFFFFFF;
$l11 = ($l1 + $l8) & 0xFFFFFFFF;
$t180 = $t178; $t181 = $l11; if ($t180 < 0 || $t180 + 4 > $__astroCompiler_N) __oob($t180);
$__astroCompiler_M[$t180] = chr($t181 & 255); $__astroCompiler_M[$t180 + 1] = chr(($t181 >> 8) & 255); $__astroCompiler_M[$t180 + 2] = chr(($t181 >> 16) & 255); $__astroCompiler_M[$t180 + 3] = chr(($t181 >> 24) & 255);
$l8 = ((int)(($l1 < $l6))) | ((int)(($l11 < $l1)));
} while (false);
$t182 = ($l8 === 0);
if ($t182) { break 19; }
$t183 = $l5 + 168; $t184 = $l33; if ($t183 < 0 || $t183 + 4 > $__astroCompiler_N) __oob($t183);
$__astroCompiler_M[$t183] = chr($t184 & 255); $__astroCompiler_M[$t183 + 1] = chr(($t184 >> 8) & 255); $__astroCompiler_M[$t183 + 2] = chr(($t184 >> 16) & 255); $__astroCompiler_M[$t183 + 3] = chr(($t184 >> 24) & 255);
$l32 = $l32 | 4;
} while (false);
$l31 = (($l33 > $l26)) ? $l33 : $l26;
$t185 = ($l31 >= 41);
if ($t185) { break 19; }
do {
do {
$t186 = ($l31 === 0);
if ($t186) { break 1; }
$l1 = ($l31 << (2 & 31)) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t187 = (($l13 + $l1) & 0xFFFFFFFF); if ($t187 < 0 || $t187 + 4 > $__astroCompiler_N) __oob($t187);
$l6 = unpack('V', $__astroCompiler_M, $t187)[1];
$t188 = (($l24 + $l1) & 0xFFFFFFFF); if ($t188 < 0 || $t188 + 4 > $__astroCompiler_N) __oob($t188);
$l11 = unpack('V', $__astroCompiler_M, $t188)[1];
$t189 = ($l6 !== $l11);
if ($t189) { break 2; }
$l1 = ($l1 + 4294967292) & 0xFFFFFFFF;
$t190 = ($l1 === 0);
if ($t190) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t191 = ($l6 >= $l11);
if ($t191) { break 1; }
$l31 = $l33;
break 2;
} while (false);
do {
$t192 = ($l31 === 0);
if ($t192) { break 1; }
$l8 = 1;
$l10 = 0;
do {
do {
$t193 = ($l31 === 1);
if ($t193) { break 1; }
$l33 = $l31 & 1;
$l12 = $l31 & 62;
$l10 = 0;
$l8 = 1;
$l1 = ($l5 + 8) & 0xFFFFFFFF;
$l6 = ($l5 + 340) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t194 = $l1; if ($t194 < 0 || $t194 + 4 > $__astroCompiler_N) __oob($t194);
$l9 = unpack('V', $__astroCompiler_M, $t194)[1];
$t195 = $l6; if ($t195 < 0 || $t195 + 4 > $__astroCompiler_N) __oob($t195);
$l11 = ($l9 + ((unpack('V', $__astroCompiler_M, $t195)[1]) ^ 4294967295)) & 0xFFFFFFFF;
$l16 = ($l11 + ($l8 & 1)) & 0xFFFFFFFF;
$t196 = $l1; $t197 = $l16; if ($t196 < 0 || $t196 + 4 > $__astroCompiler_N) __oob($t196);
$__astroCompiler_M[$t196] = chr($t197 & 255); $__astroCompiler_M[$t196 + 1] = chr(($t197 >> 8) & 255); $__astroCompiler_M[$t196 + 2] = chr(($t197 >> 16) & 255); $__astroCompiler_M[$t196 + 3] = chr(($t197 >> 24) & 255);
$l8 = ($l1 + 4) & 0xFFFFFFFF;
$t198 = $l8; if ($t198 < 0 || $t198 + 4 > $__astroCompiler_N) __oob($t198);
$l17 = unpack('V', $__astroCompiler_M, $t198)[1];
$t199 = (($l6 + 4) & 0xFFFFFFFF); if ($t199 < 0 || $t199 + 4 > $__astroCompiler_N) __oob($t199);
$t200 = $l8;
$l8 = ($l17 + ((unpack('V', $__astroCompiler_M, $t199)[1]) ^ 4294967295)) & 0xFFFFFFFF;
$l11 = ($l8 + (((int)(($l11 < $l9))) | ((int)(($l16 < $l11))))) & 0xFFFFFFFF;
$t201 = $t200; $t202 = $l11; if ($t201 < 0 || $t201 + 4 > $__astroCompiler_N) __oob($t201);
$__astroCompiler_M[$t201] = chr($t202 & 255); $__astroCompiler_M[$t201 + 1] = chr(($t202 >> 8) & 255); $__astroCompiler_M[$t201 + 2] = chr(($t202 >> 16) & 255); $__astroCompiler_M[$t201 + 3] = chr(($t202 >> 24) & 255);
$l8 = ((int)(($l8 < $l17))) | ((int)(($l11 < $l8)));
$l6 = ($l6 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l10 = ($l10 + 2) & 0xFFFFFFFF;
$t203 = ($l12 !== $l10);
if ($t203) { continue 1; }
break;
}
$t204 = ($l33 === 0);
if ($t204) { break 2; }
} while (false);
$l1 = ($l10 << (2 & 31)) & 0xFFFFFFFF;
$l6 = ((($l5 + 8) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF;
$t205 = $l6; if ($t205 < 0 || $t205 + 4 > $__astroCompiler_N) __oob($t205);
$t206 = $l6;
$l6 = unpack('V', $__astroCompiler_M, $t205)[1];
$t207 = (($l21 + $l1) & 0xFFFFFFFF); if ($t207 < 0 || $t207 + 4 > $__astroCompiler_N) __oob($t207);
$l1 = ($l6 + ((unpack('V', $__astroCompiler_M, $t207)[1]) ^ 4294967295)) & 0xFFFFFFFF;
$l11 = ($l1 + $l8) & 0xFFFFFFFF;
$t208 = $t206; $t209 = $l11; if ($t208 < 0 || $t208 + 4 > $__astroCompiler_N) __oob($t208);
$__astroCompiler_M[$t208] = chr($t209 & 255); $__astroCompiler_M[$t208 + 1] = chr(($t209 >> 8) & 255); $__astroCompiler_M[$t208 + 2] = chr(($t209 >> 16) & 255); $__astroCompiler_M[$t208 + 3] = chr(($t209 >> 24) & 255);
$l8 = ((int)(($l1 < $l6))) | ((int)(($l11 < $l1)));
} while (false);
$t210 = ($l8 === 0);
if ($t210) { break 22; }
} while (false);
$t211 = $l5 + 168; $t212 = $l31; if ($t211 < 0 || $t211 + 4 > $__astroCompiler_N) __oob($t211);
$__astroCompiler_M[$t211] = chr($t212 & 255); $__astroCompiler_M[$t211 + 1] = chr(($t212 >> 8) & 255); $__astroCompiler_M[$t211 + 2] = chr(($t212 >> 16) & 255); $__astroCompiler_M[$t211 + 3] = chr(($t212 >> 24) & 255);
$l32 = ($l32 + 2) & 0xFFFFFFFF;
} while (false);
$l12 = (($l31 > $l18)) ? $l31 : $l18;
$t213 = ($l12 >= 41);
if ($t213) { break 21; }
do {
do {
$t214 = ($l12 === 0);
if ($t214) { break 1; }
$l1 = ($l12 << (2 & 31)) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t215 = (($l13 + $l1) & 0xFFFFFFFF); if ($t215 < 0 || $t215 + 4 > $__astroCompiler_N) __oob($t215);
$l6 = unpack('V', $__astroCompiler_M, $t215)[1];
$t216 = (($l23 + $l1) & 0xFFFFFFFF); if ($t216 < 0 || $t216 + 4 > $__astroCompiler_N) __oob($t216);
$l11 = unpack('V', $__astroCompiler_M, $t216)[1];
$t217 = ($l6 !== $l11);
if ($t217) { break 2; }
$l1 = ($l1 + 4294967292) & 0xFFFFFFFF;
$t218 = ($l1 === 0);
if ($t218) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t219 = ($l6 >= $l11);
if ($t219) { break 1; }
$l12 = $l31;
break 2;
} while (false);
do {
$t220 = ($l12 === 0);
if ($t220) { break 1; }
$l8 = 1;
$l10 = 0;
do {
do {
$t221 = ($l12 === 1);
if ($t221) { break 1; }
$l33 = $l12 & 1;
$l31 = $l12 & 62;
$l10 = 0;
$l8 = 1;
$l1 = ($l5 + 8) & 0xFFFFFFFF;
$l6 = ($l5 + 176) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t222 = $l1; if ($t222 < 0 || $t222 + 4 > $__astroCompiler_N) __oob($t222);
$l9 = unpack('V', $__astroCompiler_M, $t222)[1];
$t223 = $l6; if ($t223 < 0 || $t223 + 4 > $__astroCompiler_N) __oob($t223);
$l11 = ($l9 + ((unpack('V', $__astroCompiler_M, $t223)[1]) ^ 4294967295)) & 0xFFFFFFFF;
$l16 = ($l11 + ($l8 & 1)) & 0xFFFFFFFF;
$t224 = $l1; $t225 = $l16; if ($t224 < 0 || $t224 + 4 > $__astroCompiler_N) __oob($t224);
$__astroCompiler_M[$t224] = chr($t225 & 255); $__astroCompiler_M[$t224 + 1] = chr(($t225 >> 8) & 255); $__astroCompiler_M[$t224 + 2] = chr(($t225 >> 16) & 255); $__astroCompiler_M[$t224 + 3] = chr(($t225 >> 24) & 255);
$l8 = ($l1 + 4) & 0xFFFFFFFF;
$t226 = $l8; if ($t226 < 0 || $t226 + 4 > $__astroCompiler_N) __oob($t226);
$l17 = unpack('V', $__astroCompiler_M, $t226)[1];
$t227 = (($l6 + 4) & 0xFFFFFFFF); if ($t227 < 0 || $t227 + 4 > $__astroCompiler_N) __oob($t227);
$t228 = $l8;
$l8 = ($l17 + ((unpack('V', $__astroCompiler_M, $t227)[1]) ^ 4294967295)) & 0xFFFFFFFF;
$l11 = ($l8 + (((int)(($l11 < $l9))) | ((int)(($l16 < $l11))))) & 0xFFFFFFFF;
$t229 = $t228; $t230 = $l11; if ($t229 < 0 || $t229 + 4 > $__astroCompiler_N) __oob($t229);
$__astroCompiler_M[$t229] = chr($t230 & 255); $__astroCompiler_M[$t229 + 1] = chr(($t230 >> 8) & 255); $__astroCompiler_M[$t229 + 2] = chr(($t230 >> 16) & 255); $__astroCompiler_M[$t229 + 3] = chr(($t230 >> 24) & 255);
$l8 = ((int)(($l8 < $l17))) | ((int)(($l11 < $l8)));
$l6 = ($l6 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l10 = ($l10 + 2) & 0xFFFFFFFF;
$t231 = ($l31 !== $l10);
if ($t231) { continue 1; }
break;
}
$t232 = ($l33 === 0);
if ($t232) { break 2; }
} while (false);
$l1 = ($l10 << (2 & 31)) & 0xFFFFFFFF;
$l6 = ((($l5 + 8) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF;
$t233 = $l6; if ($t233 < 0 || $t233 + 4 > $__astroCompiler_N) __oob($t233);
$t234 = $l6;
$l6 = unpack('V', $__astroCompiler_M, $t233)[1];
$t235 = (((($l5 + 176) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF); if ($t235 < 0 || $t235 + 4 > $__astroCompiler_N) __oob($t235);
$l1 = ($l6 + ((unpack('V', $__astroCompiler_M, $t235)[1]) ^ 4294967295)) & 0xFFFFFFFF;
$l11 = ($l1 + $l8) & 0xFFFFFFFF;
$t236 = $t234; $t237 = $l11; if ($t236 < 0 || $t236 + 4 > $__astroCompiler_N) __oob($t236);
$__astroCompiler_M[$t236] = chr($t237 & 255); $__astroCompiler_M[$t236 + 1] = chr(($t237 >> 8) & 255); $__astroCompiler_M[$t236 + 2] = chr(($t237 >> 16) & 255); $__astroCompiler_M[$t236 + 3] = chr(($t237 >> 24) & 255);
$l8 = ((int)(($l1 < $l6))) | ((int)(($l11 < $l1)));
} while (false);
$t238 = ($l8 === 0);
if ($t238) { break 24; }
} while (false);
$t239 = $l5 + 168; $t240 = $l12; if ($t239 < 0 || $t239 + 4 > $__astroCompiler_N) __oob($t239);
$__astroCompiler_M[$t239] = chr($t240 & 255); $__astroCompiler_M[$t239 + 1] = chr(($t240 >> 8) & 255); $__astroCompiler_M[$t239 + 2] = chr(($t240 >> 16) & 255); $__astroCompiler_M[$t239 + 3] = chr(($t240 >> 24) & 255);
$l32 = ($l32 + 1) & 0xFFFFFFFF;
} while (false);
$t241 = ($l30 === $l3);
if ($t241) { break 2; }
$t242 = (($l2 + $l30) & 0xFFFFFFFF); $t243 = ($l32 + 48) & 0xFFFFFFFF; if ($t242 < 0 || $t242 + 1 > $__astroCompiler_N) __oob($t242);
$__astroCompiler_M[$t242] = chr($t243 & 255);
do {
do {
$t244 = $l12;
if ($t244) { break 1; }
$l12 = 0;
break 2;
} while (false);
$l10 = ($l12 << (2 & 31)) & 0xFFFFFFFF;
$l1 = ($l10 + 4294967292) & 0xFFFFFFFF;
$l6 = (($l1 >> (2 & 31)) + 1) & 0xFFFFFFFF;
$l8 = $l6 & 3;
do {
do {
do {
$t245 = ($l1 >= 12);
if ($t245) { break 1; }
$l34 = 0;
$l1 = ($l5 + 8) & 0xFFFFFFFF;
break 2;
} while (false);
$l6 = $l6 & 2147483644;
$l34 = 0;
$l1 = ($l5 + 8) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t246 = $l1; if ($t246 < 0 || $t246 + 4 > $__astroCompiler_N) __oob($t246);
$l34 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t246)[1]), 10)), $l34);
$t247 = $l1; $t248 = $l34; if ($t247 < 0 || $t247 + 4 > $__astroCompiler_N) __oob($t247);
$__astroCompiler_M[$t247] = chr($t248 & 255); $__astroCompiler_M[$t247 + 1] = chr(($t248 >> 8) & 255); $__astroCompiler_M[$t247 + 2] = chr(($t248 >> 16) & 255); $__astroCompiler_M[$t247 + 3] = chr(($t248 >> 24) & 255);
$l11 = ($l1 + 4) & 0xFFFFFFFF;
$t249 = $l11; if ($t249 < 0 || $t249 + 4 > $__astroCompiler_N) __oob($t249);
$l34 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t249)[1]), 10)), (__shru64($l34, 32)));
$t250 = $l11; $t251 = $l34; if ($t250 < 0 || $t250 + 4 > $__astroCompiler_N) __oob($t250);
$__astroCompiler_M[$t250] = chr($t251 & 255); $__astroCompiler_M[$t250 + 1] = chr(($t251 >> 8) & 255); $__astroCompiler_M[$t250 + 2] = chr(($t251 >> 16) & 255); $__astroCompiler_M[$t250 + 3] = chr(($t251 >> 24) & 255);
$l11 = ($l1 + 8) & 0xFFFFFFFF;
$t252 = $l11; if ($t252 < 0 || $t252 + 4 > $__astroCompiler_N) __oob($t252);
$l34 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t252)[1]), 10)), (__shru64($l34, 32)));
$t253 = $l11; $t254 = $l34; if ($t253 < 0 || $t253 + 4 > $__astroCompiler_N) __oob($t253);
$__astroCompiler_M[$t253] = chr($t254 & 255); $__astroCompiler_M[$t253 + 1] = chr(($t254 >> 8) & 255); $__astroCompiler_M[$t253 + 2] = chr(($t254 >> 16) & 255); $__astroCompiler_M[$t253 + 3] = chr(($t254 >> 24) & 255);
$l11 = ($l1 + 12) & 0xFFFFFFFF;
$t255 = $l11; if ($t255 < 0 || $t255 + 4 > $__astroCompiler_N) __oob($t255);
$l34 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t255)[1]), 10)), (__shru64($l34, 32)));
$t256 = $l11; $t257 = $l34; if ($t256 < 0 || $t256 + 4 > $__astroCompiler_N) __oob($t256);
$__astroCompiler_M[$t256] = chr($t257 & 255); $__astroCompiler_M[$t256 + 1] = chr(($t257 >> 8) & 255); $__astroCompiler_M[$t256 + 2] = chr(($t257 >> 16) & 255); $__astroCompiler_M[$t256 + 3] = chr(($t257 >> 24) & 255);
$l34 = __shru64($l34, 32);
$l1 = ($l1 + 16) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967292) & 0xFFFFFFFF;
$t258 = $l6;
if ($t258) { continue 1; }
break;
}
$t259 = ($l8 === 0);
if ($t259) { break 2; }
} while (false);
$l6 = ($l8 << (2 & 31)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t260 = $l1; if ($t260 < 0 || $t260 + 4 > $__astroCompiler_N) __oob($t260);
$l34 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t260)[1]), 10)), $l34);
$t261 = $l1; $t262 = $l34; if ($t261 < 0 || $t261 + 4 > $__astroCompiler_N) __oob($t261);
$__astroCompiler_M[$t261] = chr($t262 & 255); $__astroCompiler_M[$t261 + 1] = chr(($t262 >> 8) & 255); $__astroCompiler_M[$t261 + 2] = chr(($t262 >> 16) & 255); $__astroCompiler_M[$t261 + 3] = chr(($t262 >> 24) & 255);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$l34 = __shru64($l34, 32);
$l6 = ($l6 + 4294967292) & 0xFFFFFFFF;
$t263 = $l6;
if ($t263) { continue 1; }
break;
}
} while (false);
$t264 = ($l34 === 0);
if ($t264) { break 1; }
$t265 = ($l12 === 40);
if ($t265) { break 24; }
$t266 = (((($l5 + 8) & 0xFFFFFFFF) + $l10) & 0xFFFFFFFF); $t267 = ($l34 & 0xFFFFFFFF); if ($t266 < 0 || $t266 + 4 > $__astroCompiler_N) __oob($t266);
$__astroCompiler_M[$t266] = chr($t267 & 255); $__astroCompiler_M[$t266 + 1] = chr(($t267 >> 8) & 255); $__astroCompiler_M[$t266 + 2] = chr(($t267 >> 16) & 255); $__astroCompiler_M[$t266 + 3] = chr(($t267 >> 24) & 255);
$l12 = ($l12 + 1) & 0xFFFFFFFF;
} while (false);
$t268 = $l5 + 168; $t269 = $l12; if ($t268 < 0 || $t268 + 4 > $__astroCompiler_N) __oob($t268);
$__astroCompiler_M[$t268] = chr($t269 & 255); $__astroCompiler_M[$t268 + 1] = chr(($t269 >> 8) & 255); $__astroCompiler_M[$t268 + 2] = chr(($t269 >> 16) & 255); $__astroCompiler_M[$t268 + 3] = chr(($t269 >> 24) & 255);
$t270 = ($l29 !== $l15);
if ($t270) { continue 1; }
break;
}
$l9 = 0;
break 24;
} while (false);
C11779::f11779($l3, $l3, 1279340);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t271 = ($l15 > $l3);
if ($t271) { break 21; }
do {
$t272 = ($l15 === $l30);
if ($t272) { break 1; }
$l1 = ($l15 - $l30) & 0xFFFFFFFF;
$t273 = ($l1 === 0);
if ($t273) { break 1; }
__fill($__astroCompiler_M, ($l2 + $l30) & 0xFFFFFFFF, 48, $l1);
} while (false);
$t274 = $l0 + 8; $t275 = $l7; if ($t274 < 0 || $t274 + 2 > $__astroCompiler_N) __oob($t274);
$__astroCompiler_M[$t274] = chr($t275 & 255); $__astroCompiler_M[$t274 + 1] = chr(($t275 >> 8) & 255);
$t276 = $l0 + 4; $t277 = $l15; if ($t276 < 0 || $t276 + 4 > $__astroCompiler_N) __oob($t276);
$__astroCompiler_M[$t276] = chr($t277 & 255); $__astroCompiler_M[$t276 + 1] = chr(($t277 >> 8) & 255); $__astroCompiler_M[$t276 + 2] = chr(($t277 >> 16) & 255); $__astroCompiler_M[$t276 + 3] = chr(($t277 >> 24) & 255);
break 23;
} while (false);
C11753::f11753(1278688, 28, 1279244);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1278880, 29, 1279260);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1278928, 28, 1279276);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1279172, 54, 1279388);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1279100, 55, 1279372);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1257904, 27, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11770::f11770(0, $l13, 40, 1257960);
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
C11770::f11770(0, $l12, 40, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11770::f11770(0, $l31, 40, 1257960);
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
C11770::f11770(0, $l31, 40, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1257931, 26, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11770::f11770(0, $l12, 40, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1257931, 26, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(40, 40, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11770::f11770($l30, $l15, $l3, 1279356);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
$t278 = ($l18 === 0);
if ($t278) { break 1; }
$l10 = ($l18 << (2 & 31)) & 0xFFFFFFFF;
$l1 = ($l10 + 4294967292) & 0xFFFFFFFF;
$l6 = (($l1 >> (2 & 31)) + 1) & 0xFFFFFFFF;
$l8 = $l6 & 3;
do {
do {
do {
$t279 = ($l1 >= 12);
if ($t279) { break 1; }
$l34 = 0;
$l1 = ($l5 + 176) & 0xFFFFFFFF;
break 2;
} while (false);
$l6 = $l6 & 2147483644;
$l34 = 0;
$l1 = ($l5 + 176) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t280 = $l1; if ($t280 < 0 || $t280 + 4 > $__astroCompiler_N) __oob($t280);
$l34 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t280)[1]), 5)), $l34);
$t281 = $l1; $t282 = $l34; if ($t281 < 0 || $t281 + 4 > $__astroCompiler_N) __oob($t281);
$__astroCompiler_M[$t281] = chr($t282 & 255); $__astroCompiler_M[$t281 + 1] = chr(($t282 >> 8) & 255); $__astroCompiler_M[$t281 + 2] = chr(($t282 >> 16) & 255); $__astroCompiler_M[$t281 + 3] = chr(($t282 >> 24) & 255);
$l11 = ($l1 + 4) & 0xFFFFFFFF;
$t283 = $l11; if ($t283 < 0 || $t283 + 4 > $__astroCompiler_N) __oob($t283);
$l34 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t283)[1]), 5)), (__shru64($l34, 32)));
$t284 = $l11; $t285 = $l34; if ($t284 < 0 || $t284 + 4 > $__astroCompiler_N) __oob($t284);
$__astroCompiler_M[$t284] = chr($t285 & 255); $__astroCompiler_M[$t284 + 1] = chr(($t285 >> 8) & 255); $__astroCompiler_M[$t284 + 2] = chr(($t285 >> 16) & 255); $__astroCompiler_M[$t284 + 3] = chr(($t285 >> 24) & 255);
$l11 = ($l1 + 8) & 0xFFFFFFFF;
$t286 = $l11; if ($t286 < 0 || $t286 + 4 > $__astroCompiler_N) __oob($t286);
$l34 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t286)[1]), 5)), (__shru64($l34, 32)));
$t287 = $l11; $t288 = $l34; if ($t287 < 0 || $t287 + 4 > $__astroCompiler_N) __oob($t287);
$__astroCompiler_M[$t287] = chr($t288 & 255); $__astroCompiler_M[$t287 + 1] = chr(($t288 >> 8) & 255); $__astroCompiler_M[$t287 + 2] = chr(($t288 >> 16) & 255); $__astroCompiler_M[$t287 + 3] = chr(($t288 >> 24) & 255);
$l11 = ($l1 + 12) & 0xFFFFFFFF;
$t289 = $l11; if ($t289 < 0 || $t289 + 4 > $__astroCompiler_N) __oob($t289);
$l34 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t289)[1]), 5)), (__shru64($l34, 32)));
$t290 = $l11; $t291 = $l34; if ($t290 < 0 || $t290 + 4 > $__astroCompiler_N) __oob($t290);
$__astroCompiler_M[$t290] = chr($t291 & 255); $__astroCompiler_M[$t290 + 1] = chr(($t291 >> 8) & 255); $__astroCompiler_M[$t290 + 2] = chr(($t291 >> 16) & 255); $__astroCompiler_M[$t290 + 3] = chr(($t291 >> 24) & 255);
$l34 = __shru64($l34, 32);
$l1 = ($l1 + 16) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967292) & 0xFFFFFFFF;
$t292 = $l6;
if ($t292) { continue 1; }
break;
}
$t293 = ($l8 === 0);
if ($t293) { break 2; }
} while (false);
$l6 = ($l8 << (2 & 31)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t294 = $l1; if ($t294 < 0 || $t294 + 4 > $__astroCompiler_N) __oob($t294);
$l34 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t294)[1]), 5)), $l34);
$t295 = $l1; $t296 = $l34; if ($t295 < 0 || $t295 + 4 > $__astroCompiler_N) __oob($t295);
$__astroCompiler_M[$t295] = chr($t296 & 255); $__astroCompiler_M[$t295 + 1] = chr(($t296 >> 8) & 255); $__astroCompiler_M[$t295 + 2] = chr(($t296 >> 16) & 255); $__astroCompiler_M[$t295 + 3] = chr(($t296 >> 24) & 255);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$l34 = __shru64($l34, 32);
$l6 = ($l6 + 4294967292) & 0xFFFFFFFF;
$t297 = $l6;
if ($t297) { continue 1; }
break;
}
} while (false);
do {
$t298 = (((int)(($l34 === 0))) === 0);
if ($t298) { break 1; }
$l19 = $l18;
break 2;
} while (false);
$t299 = ($l18 === 40);
if ($t299) { break 2; }
$t300 = (((($l5 + 176) & 0xFFFFFFFF) + $l10) & 0xFFFFFFFF); $t301 = ($l34 & 0xFFFFFFFF); if ($t300 < 0 || $t300 + 4 > $__astroCompiler_N) __oob($t300);
$__astroCompiler_M[$t300] = chr($t301 & 255); $__astroCompiler_M[$t300 + 1] = chr(($t301 >> 8) & 255); $__astroCompiler_M[$t300 + 2] = chr(($t301 >> 16) & 255); $__astroCompiler_M[$t300 + 3] = chr(($t301 >> 24) & 255);
$l19 = ($l18 + 1) & 0xFFFFFFFF;
} while (false);
$t302 = $l5 + 336; $t303 = $l19; if ($t302 < 0 || $t302 + 4 > $__astroCompiler_N) __oob($t302);
$__astroCompiler_M[$t302] = chr($t303 & 255); $__astroCompiler_M[$t302 + 1] = chr(($t303 >> 8) & 255); $__astroCompiler_M[$t302 + 2] = chr(($t303 >> 16) & 255); $__astroCompiler_M[$t302 + 3] = chr(($t303 >> 24) & 255);
$l1 = (($l12 > $l19)) ? $l12 : $l19;
$t304 = ($l1 >= 41);
if ($t304) { break 2; }
do {
do {
$t305 = ($l1 === 0);
if ($t305) { break 1; }
$l1 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$l8 = ((($l5 + 176) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l10 = ((($l5 + 8) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t306 = (($l10 + $l1) & 0xFFFFFFFF); if ($t306 < 0 || $t306 + 4 > $__astroCompiler_N) __oob($t306);
$l6 = unpack('V', $__astroCompiler_M, $t306)[1];
$t307 = (($l8 + $l1) & 0xFFFFFFFF); if ($t307 < 0 || $t307 + 4 > $__astroCompiler_N) __oob($t307);
$l11 = unpack('V', $__astroCompiler_M, $t307)[1];
$t308 = ($l6 !== $l11);
if ($t308) { break 2; }
$l1 = ($l1 + 4294967292) & 0xFFFFFFFF;
$t309 = ($l1 === 0);
if ($t309) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t310 = ((((int)(($l6 > $l11))) - ((int)(($l6 < $l11)))) & 0xFFFFFFFF) & 255;
if ($t310 === 0) { break 1; } elseif ($t310 === 1) { break 2; } else { break 7; }
} while (false);
$l1 = 0;
$t311 = $l9;
if ($t311) { break 7; }
$l1 = ($l15 + 4294967295) & 0xFFFFFFFF;
$t312 = ($l1 >= $l3);
if ($t312) { break 4; }
$t313 = (($l2 + $l1) & 0xFFFFFFFF); if ($t313 < 0 || $t313 + 1 > $__astroCompiler_N) __oob($t313);
$t314 = (((ord($__astroCompiler_M[$t313])) & 1) === 0);
if ($t314) { break 6; }
} while (false);
$t315 = ($l15 > $l3);
if ($t315) { break 4; }
$l6 = ($l2 + $l15) & 0xFFFFFFFF;
do {
$t316 = ($l15 === 0);
if ($t316) { break 1; }
$l1 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l11 = ($l6 + $l1) & 0xFFFFFFFF;
$t317 = (($l11 + 4294967295) & 0xFFFFFFFF); if ($t317 < 0 || $t317 + 1 > $__astroCompiler_N) __oob($t317);
$t318 = ((ord($__astroCompiler_M[$t317])) !== 57);
if ($t318) { break 2; }
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t319 = ((($l15 + $l1) & 0xFFFFFFFF) === 0);
if ($t319) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = ($l11 + 4294967295) & 0xFFFFFFFF;
$t320 = $l6; if ($t320 < 0 || $t320 + 1 > $__astroCompiler_N) __oob($t320);
$t321 = $l6; $t322 = ((ord($__astroCompiler_M[$t320])) + 1) & 0xFFFFFFFF; if ($t321 < 0 || $t321 + 1 > $__astroCompiler_N) __oob($t321);
$__astroCompiler_M[$t321] = chr($t322 & 255);
$l1 = (0 - $l1) & 0xFFFFFFFF;
$t323 = ($l1 === 0);
if ($t323) { break 6; }
__fill($__astroCompiler_M, $l11, 48, $l1);
break 6;
} while (false);
$l1 = 49;
do {
$t324 = $l9;
if ($t324) { break 1; }
$t325 = $l2; $t326 = 49; if ($t325 < 0 || $t325 + 1 > $__astroCompiler_N) __oob($t325);
$__astroCompiler_M[$t325] = chr($t326 & 255);
$l1 = 48;
$l11 = ($l15 + 4294967295) & 0xFFFFFFFF;
$t327 = ($l11 === 0);
if ($t327) { break 1; }
__fill($__astroCompiler_M, ($l2 + 1) & 0xFFFFFFFF, 48, $l11);
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t328 = $l20;
if ($t328) { break 5; }
$t329 = ($l15 >= $l3);
if ($t329) { break 5; }
$t330 = $l6; $t331 = $l1; if ($t330 < 0 || $t330 + 1 > $__astroCompiler_N) __oob($t330);
$__astroCompiler_M[$t330] = chr($t331 & 255);
$l15 = ($l15 + 1) & 0xFFFFFFFF;
break 5;
} while (false);
C11779::f11779(40, 40, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11770::f11770(0, $l1, 40, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l1, $l3, 1279292);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11770::f11770(0, $l15, $l3, 1279308);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t332 = ($l15 > $l3);
if ($t332) { break 2; }
$l1 = $l15;
} while (false);
$t333 = $l0 + 8; $t334 = $l7; if ($t333 < 0 || $t333 + 2 > $__astroCompiler_N) __oob($t333);
$__astroCompiler_M[$t333] = chr($t334 & 255); $__astroCompiler_M[$t333 + 1] = chr(($t334 >> 8) & 255);
$t335 = $l0 + 4; $t336 = $l1; if ($t335 < 0 || $t335 + 4 > $__astroCompiler_N) __oob($t335);
$__astroCompiler_M[$t335] = chr($t336 & 255); $__astroCompiler_M[$t335 + 1] = chr(($t336 >> 8) & 255); $__astroCompiler_M[$t335 + 2] = chr(($t336 >> 16) & 255); $__astroCompiler_M[$t335 + 3] = chr(($t336 >> 24) & 255);
break 2;
} while (false);
C11770::f11770(0, $l15, $l3, 1279324);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t337 = $l0; $t338 = $l2; if ($t337 < 0 || $t337 + 4 > $__astroCompiler_N) __oob($t337);
$__astroCompiler_M[$t337] = chr($t338 & 255); $__astroCompiler_M[$t337 + 1] = chr(($t338 >> 8) & 255); $__astroCompiler_M[$t337 + 2] = chr(($t338 >> 16) & 255); $__astroCompiler_M[$t337 + 3] = chr(($t338 >> 24) & 255);
$__astroCompiler_G0 = ($l5 + 832) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
