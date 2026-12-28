<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11673 {
public static function f11673($l0, $l1, $l2, $l3, $l4) {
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
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0.0;
$l5 = ($__astroCompiler_G0 - 560) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$l6 = 0;
$l7 = __divs32((($l2 + 4294967293) & 0xFFFFFFFF), 24);
$l8 = ((__s32($l7) > __s32(0))) ? $l7 : 0;
$l9 = ((__mul32($l8, 4294967272)) + $l2) & 0xFFFFFFFF;
do {
$t0 = (((($l4 << (2 & 31)) & 0xFFFFFFFF) + 1239440) & 0xFFFFFFFF); if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l10 = unpack('V', $__astroCompiler_M, $t0)[1];
$l11 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l2 = ($l10 + $l11) & 0xFFFFFFFF;
$t1 = (__s32($l2) < __s32(0));
if ($t1) { break 1; }
$l12 = ($l8 - $l11) & 0xFFFFFFFF;
do {
$t2 = ($l2 === 0);
if ($t2) { break 1; }
$l2 = ($l10 + $l3) & 0xFFFFFFFF;
$l13 = $l2 & 1;
$l7 = ((((($l8 << (2 & 31)) & 0xFFFFFFFF) - (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 1239464) & 0xFFFFFFFF;
$l14 = $l2 & 4294967294;
$l2 = ($l5 + 320) & 0xFFFFFFFF;
$l6 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l31 = 0.0;
$l32 = 0.0;
do {
$l15 = ($l12 + $l6) & 0xFFFFFFFF;
$t3 = (__s32($l15) < __s32(0));
if ($t3) { break 1; }
$t4 = (($l7 + 4294967292) & 0xFFFFFFFF); if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l32 = (float)__s32((unpack('V', $__astroCompiler_M, $t4)[1]));
} while (false);
$t5 = $l2; $t6 = $l32; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
__stb($__astroCompiler_M, $t5, pack('e', $t6));
do {
$t7 = (__s32($l15) < __s32(4294967295));
if ($t7) { break 1; }
$t8 = $l7; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l31 = (float)__s32((unpack('V', $__astroCompiler_M, $t8)[1]));
} while (false);
$t9 = (($l2 + 8) & 0xFFFFFFFF); $t10 = $l31; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__stb($__astroCompiler_M, $t9, pack('e', $t10));
$l2 = ($l2 + 16) & 0xFFFFFFFF;
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$l6 = ($l6 + 2) & 0xFFFFFFFF;
$t11 = ($l14 !== $l6);
if ($t11) { continue 1; }
break;
}
$t12 = ($l13 === 0);
if ($t12) { break 2; }
$l12 = ($l12 + $l6) & 0xFFFFFFFF;
} while (false);
do {
do {
$t13 = (__s32($l12) >= __s32(0));
if ($t13) { break 1; }
$l32 = 0.0;
break 2;
} while (false);
$t14 = (($l12 << (2 & 31)) & 0xFFFFFFFF) + 1239456; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l32 = (float)__s32((unpack('V', $__astroCompiler_M, $t14)[1]));
} while (false);
$t15 = (((($l5 + 320) & 0xFFFFFFFF) + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t16 = $l32; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__stb($__astroCompiler_M, $t15, pack('e', $t16));
} while (false);
$l16 = ($l9 + 4294967272) & 0xFFFFFFFF;
$l2 = 0;
$l13 = ((__s32($l10) > __s32(0))) ? $l10 : 0;
$l15 = $l3 & 2147483646;
$l17 = $l3 & 1;
$l14 = ((((($l3 << (3 & 31)) & 0xFFFFFFFF) + (($l5 + 320) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l12 = $l2;
do {
do {
$t17 = (__s32($l3) >= __s32(1));
if ($t17) { break 1; }
$l32 = 0.0;
break 2;
} while (false);
$l7 = 0;
$l32 = 0.0;
do {
$t18 = ($l11 === 0);
if ($t18) { break 1; }
$l2 = $l14;
$l6 = $l0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t19 = (($l6 + 8) & 0xFFFFFFFF); if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$t20 = $l2; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
$t21 = $l6; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
$t22 = (($l2 + 8) & 0xFFFFFFFF); if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
$l32 = ((unpack('e', $__astroCompiler_M, $t19)[1]) * (unpack('e', $__astroCompiler_M, $t20)[1])) + (((unpack('e', $__astroCompiler_M, $t21)[1]) * (unpack('e', $__astroCompiler_M, $t22)[1])) + $l32);
$l2 = ($l2 + 4294967280) & 0xFFFFFFFF;
$l6 = ($l6 + 16) & 0xFFFFFFFF;
$l7 = ($l7 + 2) & 0xFFFFFFFF;
$t23 = ($l15 !== $l7);
if ($t23) { continue 1; }
break;
}
$t24 = ($l17 === 0);
if ($t24) { break 2; }
} while (false);
$t25 = (($l0 + (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
$t26 = (((($l5 + 320) & 0xFFFFFFFF) + (((((($l12 + $l11) & 0xFFFFFFFF) - $l7) & 0xFFFFFFFF) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
$l32 = ((unpack('e', $__astroCompiler_M, $t25)[1]) * (unpack('e', $__astroCompiler_M, $t26)[1])) + $l32;
} while (false);
$t27 = (($l5 + (($l12 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t28 = $l32; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
__stb($__astroCompiler_M, $t27, pack('e', $t28));
$l14 = ($l14 + 8) & 0xFFFFFFFF;
$l2 = ($l12 + 1) & 0xFFFFFFFF;
$t29 = ($l12 !== $l13);
if ($t29) { continue 1; }
break;
}
$l15 = $l3 & 2147483646;
$l18 = $l3 & 1;
$l19 = (47 - $l9) & 0xFFFFFFFF;
$l20 = (48 - $l9) & 0xFFFFFFFF;
$l21 = ((($l5 + 480) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l22 = ($l21 + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l8 = ((($l8 << (2 & 31)) & 0xFFFFFFFF) + 1239456) & 0xFFFFFFFF;
$l23 = ((($l5 + 320) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
$l24 = ((($l5 + 480) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF;
$l25 = ($l5 + 4294967280) & 0xFFFFFFFF;
$l26 = ($l16 + 4294967295) & 0xFFFFFFFF;
$l12 = $l10;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l2 = ($l12 << (3 & 31)) & 0xFFFFFFFF;
$t30 = (($l5 + $l2) & 0xFFFFFFFF); if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
$l32 = unpack('e', $__astroCompiler_M, $t30)[1];
do {
$t31 = (__s32($l12) < __s32(1));
if ($t31) { break 1; }
$l7 = 0;
do {
do {
$t32 = ($l12 !== 1);
if ($t32) { break 1; }
$l2 = $l12;
break 2;
} while (false);
$l13 = $l12 & 1;
$l14 = $l12 & 2147483646;
$l2 = ($l25 + $l2) & 0xFFFFFFFF;
$l7 = 0;
$l6 = ($l5 + 480) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l31 = (float)__s32((__sat_s32(($l32 * (5.960464477539063E-8)))));
$t33 = $l6; $t34 = __sat_s32((($l31 * (-16777216.0)) + $l32)); if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = (($l2 + 8) & 0xFFFFFFFF); if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
$l32 = (unpack('e', $__astroCompiler_M, $t35)[1]) + $l31;
$l31 = (float)__s32((__sat_s32(($l32 * (5.960464477539063E-8)))));
$t36 = (($l6 + 4) & 0xFFFFFFFF); $t37 = __sat_s32((($l31 * (-16777216.0)) + $l32)); if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l2; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
$l32 = (unpack('e', $__astroCompiler_M, $t38)[1]) + $l31;
$l6 = ($l6 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 4294967280) & 0xFFFFFFFF;
$l7 = ($l7 + 2) & 0xFFFFFFFF;
$t39 = ($l14 !== $l7);
if ($t39) { continue 1; }
break;
}
$t40 = ($l13 === 0);
if ($t40) { break 2; }
$l2 = ($l12 - $l7) & 0xFFFFFFFF;
} while (false);
$l31 = (float)__s32((__sat_s32(($l32 * (5.960464477539063E-8)))));
$t41 = (((($l5 + 480) & 0xFFFFFFFF) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t42 = __sat_s32((($l31 * (-16777216.0)) + $l32)); if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = (((($l5 + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF); if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
$l32 = (unpack('e', $__astroCompiler_M, $t43)[1]) + $l31;
} while (false);
$t44 = C11698::f11698($l32, $l16);
$l32 = $t44;
$l32 = ((floor(($l32 * (0.125)))) * (-8.0)) + $l32;
$l27 = __sat_s32($l32);
$l32 = $l32 - ((float)__s32($l27));
do {
do {
do {
do {
do {
$l28 = (int)((__s32($l16) < __s32(1)));
$t45 = $l28;
if ($t45) { break 1; }
$l2 = ((((($l5 + 480) & 0xFFFFFFFF) + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$t46 = $l2; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$t47 = $l2;
$l2 = unpack('V', $__astroCompiler_M, $t46)[1];
$t48 = $l2;
$l2 = (__s32($l2) >> ($l20 & 31)) & 0xFFFFFFFF;
$l6 = ($t48 - (($l2 << ($l20 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t49 = $t47; $t50 = $l6; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$l29 = (__s32($l6) >> ($l19 & 31)) & 0xFFFFFFFF;
$l27 = ($l2 + $l27) & 0xFFFFFFFF;
break 2;
} while (false);
$t51 = $l16;
if ($t51) { break 2; }
$t52 = (((((($l5 + 480) & 0xFFFFFFFF) + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF); if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l29 = (__s32((unpack('V', $__astroCompiler_M, $t52)[1])) >> (23 & 31)) & 0xFFFFFFFF;
} while (false);
$t53 = (__s32($l29) < __s32(1));
if ($t53) { break 3; }
break 2;
} while (false);
$l29 = 2;
$t54 = ($l32 >= (0.5));
if ($t54) { break 1; }
$l29 = 0;
break 2;
} while (false);
$l6 = 1;
do {
$t55 = (__s32($l12) < __s32(1));
if ($t55) { break 1; }
$l7 = 0;
$l14 = 0;
do {
$t56 = ($l12 === 1);
if ($t56) { break 1; }
$l30 = $l12 & 1;
$l17 = $l12 & 2147483646;
$l7 = 0;
$l2 = ($l5 + 480) & 0xFFFFFFFF;
$l14 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t57 = $l2; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$l6 = unpack('V', $__astroCompiler_M, $t57)[1];
do {
do {
do {
do {
$t58 = ($l14 === 0);
if ($t58) { break 1; }
$l14 = 16777215;
break 2;
} while (false);
$t59 = ($l6 === 0);
if ($t59) { break 2; }
$l14 = 16777216;
} while (false);
$t60 = $l2; $t61 = ($l14 - $l6) & 0xFFFFFFFF; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$l14 = 0;
break 2;
} while (false);
$l14 = 1;
} while (false);
$l13 = ($l2 + 4) & 0xFFFFFFFF;
$t62 = $l13; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$l6 = unpack('V', $__astroCompiler_M, $t62)[1];
do {
do {
do {
do {
$t63 = $l14;
if ($t63) { break 1; }
$l14 = 16777215;
break 2;
} while (false);
$t64 = ($l6 === 0);
if ($t64) { break 2; }
$l14 = 16777216;
} while (false);
$t65 = $l13; $t66 = ($l14 - $l6) & 0xFFFFFFFF; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255); $__astroCompiler_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroCompiler_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroCompiler_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$l14 = 1;
$l6 = 0;
break 2;
} while (false);
$l14 = 0;
$l6 = 1;
} while (false);
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$l7 = ($l7 + 2) & 0xFFFFFFFF;
$t67 = ($l17 !== $l7);
if ($t67) { continue 1; }
break;
}
$t68 = ($l30 === 0);
if ($t68) { break 2; }
} while (false);
$l7 = ((($l5 + 480) & 0xFFFFFFFF) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t69 = $l7; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$l2 = unpack('V', $__astroCompiler_M, $t69)[1];
do {
do {
$t70 = ($l14 === 0);
if ($t70) { break 1; }
$l6 = 16777215;
break 2;
} while (false);
$l6 = 1;
$t71 = ($l2 === 0);
if ($t71) { break 2; }
$l6 = 16777216;
} while (false);
$t72 = $l7; $t73 = ($l6 - $l2) & 0xFFFFFFFF; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255); $__astroCompiler_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroCompiler_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroCompiler_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$l6 = 0;
} while (false);
do {
$t74 = $l28;
if ($t74) { break 1; }
$l2 = 8388607;
do {
do {
$t75 = $l26;
if ($t75 === 0) { break 2; } elseif ($t75 === 1) { break 1; } else { break 3; }
} while (false);
$l2 = 4194303;
} while (false);
$l7 = ((((($l5 + 480) & 0xFFFFFFFF) + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$t76 = $l7; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$t77 = $l7; $t78 = (unpack('V', $__astroCompiler_M, $t76)[1]) & $l2; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255); $__astroCompiler_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroCompiler_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroCompiler_M[$t77 + 3] = chr(($t78 >> 24) & 255);
} while (false);
$l27 = ($l27 + 1) & 0xFFFFFFFF;
$t79 = ($l29 !== 2);
if ($t79) { break 1; }
$l32 = (1.0) - $l32;
$l29 = 2;
$t80 = $l6;
if ($t80) { break 1; }
$t81 = C11698::f11698(1.0, $l16);
$l32 = $l32 - $t81;
} while (false);
do {
$t82 = ($l32 != (0.0));
if ($t82) { break 1; }
do {
$t83 = (__s32($l12) <= __s32($l10));
if ($t83) { break 1; }
$l2 = ($l12 - $l10) & 0xFFFFFFFF;
$l7 = $l2 & 3;
$l6 = 0;
$l14 = $l12;
do {
do {
$t84 = ((($l10 - $l12) & 0xFFFFFFFF) > 4294967292);
if ($t84) { break 1; }
$l13 = $l2 & 4294967292;
$l2 = ($l24 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l6 = 0;
$l14 = $l12;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t85 = $l2; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$t86 = (($l2 + 4) & 0xFFFFFFFF); if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$t87 = (($l2 + 8) & 0xFFFFFFFF); if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$t88 = (($l2 + 12) & 0xFFFFFFFF); if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$l6 = (unpack('V', $__astroCompiler_M, $t85)[1]) | ((unpack('V', $__astroCompiler_M, $t86)[1]) | ((unpack('V', $__astroCompiler_M, $t87)[1]) | ((unpack('V', $__astroCompiler_M, $t88)[1]) | $l6)));
$l2 = ($l2 + 4294967280) & 0xFFFFFFFF;
$l14 = ($l14 + 4294967292) & 0xFFFFFFFF;
$l13 = ($l13 + 4294967292) & 0xFFFFFFFF;
$t89 = $l13;
if ($t89) { continue 1; }
break;
}
$t90 = ($l7 === 0);
if ($t90) { break 2; }
} while (false);
$l2 = ($l21 + (($l14 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t91 = $l2; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$l6 = (unpack('V', $__astroCompiler_M, $t91)[1]) | $l6;
$l2 = ($l2 + 4294967292) & 0xFFFFFFFF;
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
$t92 = $l7;
if ($t92) { continue 1; }
break;
}
} while (false);
$t93 = ($l6 === 0);
if ($t93) { break 1; }
$l2 = ((((($l5 + 480) & 0xFFFFFFFF) + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l12 = ($l12 + 4294967295) & 0xFFFFFFFF;
$l16 = ($l16 + 4294967272) & 0xFFFFFFFF;
$t94 = $l2; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$l6 = unpack('V', $__astroCompiler_M, $t94)[1];
$l2 = ($l2 + 4294967292) & 0xFFFFFFFF;
$t95 = ($l6 === 0);
if ($t95) { continue 1; }
break 5;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = $l22;
$l14 = $l12;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$t96 = $l2; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$l6 = unpack('V', $__astroCompiler_M, $t96)[1];
$l2 = ($l2 + 4294967292) & 0xFFFFFFFF;
$t97 = ($l6 === 0);
if ($t97) { continue 1; }
break;
}
$l13 = ($l23 + (((($l3 + $l12) & 0xFFFFFFFF) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l17 = ($l12 + $l3) & 0xFFFFFFFF;
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$t98 = (($l8 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$t99 = (((($l5 + 320) & 0xFFFFFFFF) + (($l17 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t100 = (float)__s32((unpack('V', $__astroCompiler_M, $t98)[1])); if ($t99 < 0 || $t99 + 8 > $__astroCompiler_N) __oob($t99);
__stb($__astroCompiler_M, $t99, pack('e', $t100));
do {
do {
$t101 = (__s32($l3) >= __s32(1));
if ($t101) { break 1; }
$l32 = 0.0;
break 2;
} while (false);
$l7 = 0;
$l32 = 0.0;
do {
$t102 = ($l11 === 0);
if ($t102) { break 1; }
$l2 = $l13;
$l6 = $l0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t103 = (($l6 + 8) & 0xFFFFFFFF); if ($t103 < 0 || $t103 + 8 > $__astroCompiler_N) __oob($t103);
$t104 = $l2; if ($t104 < 0 || $t104 + 8 > $__astroCompiler_N) __oob($t104);
$t105 = $l6; if ($t105 < 0 || $t105 + 8 > $__astroCompiler_N) __oob($t105);
$t106 = (($l2 + 8) & 0xFFFFFFFF); if ($t106 < 0 || $t106 + 8 > $__astroCompiler_N) __oob($t106);
$l32 = ((unpack('e', $__astroCompiler_M, $t103)[1]) * (unpack('e', $__astroCompiler_M, $t104)[1])) + (((unpack('e', $__astroCompiler_M, $t105)[1]) * (unpack('e', $__astroCompiler_M, $t106)[1])) + $l32);
$l2 = ($l2 + 4294967280) & 0xFFFFFFFF;
$l6 = ($l6 + 16) & 0xFFFFFFFF;
$l7 = ($l7 + 2) & 0xFFFFFFFF;
$t107 = ($l15 !== $l7);
if ($t107) { continue 1; }
break;
}
$t108 = ($l18 === 0);
if ($t108) { break 2; }
} while (false);
$t109 = (($l0 + (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t109 < 0 || $t109 + 8 > $__astroCompiler_N) __oob($t109);
$t110 = (((($l5 + 320) & 0xFFFFFFFF) + (((($l17 - $l7) & 0xFFFFFFFF) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t110 < 0 || $t110 + 8 > $__astroCompiler_N) __oob($t110);
$l32 = ((unpack('e', $__astroCompiler_M, $t109)[1]) * (unpack('e', $__astroCompiler_M, $t110)[1])) + $l32;
} while (false);
$t111 = (($l5 + (($l12 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t112 = $l32; if ($t111 < 0 || $t111 + 8 > $__astroCompiler_N) __oob($t111);
__stb($__astroCompiler_M, $t111, pack('e', $t112));
$l13 = ($l13 + 8) & 0xFFFFFFFF;
$t113 = (__s32($l12) < __s32($l14));
if ($t113) { continue 1; }
break;
}
$l12 = $l14;
continue 2;
} while (false);
break;
}
do {
do {
$t114 = C11698::f11698($l32, (24 - $l9) & 0xFFFFFFFF);
$l32 = $t114;
$t115 = (((int)(($l32 >= (16777216.0)))) === 0);
if ($t115) { break 1; }
$l2 = __sat_s32(($l32 * (5.960464477539063E-8)));
$t116 = (((($l5 + 480) & 0xFFFFFFFF) + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t117 = __sat_s32(((((float)__s32($l2)) * (-16777216.0)) + $l32)); if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$__astroCompiler_M[$t116] = chr($t117 & 255); $__astroCompiler_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroCompiler_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroCompiler_M[$t116 + 3] = chr(($t117 >> 24) & 255);
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$l16 = $l9;
break 2;
} while (false);
$l2 = __sat_s32($l32);
} while (false);
$t118 = (((($l5 + 480) & 0xFFFFFFFF) + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t119 = $l2; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$__astroCompiler_M[$t118] = chr($t119 & 255); $__astroCompiler_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroCompiler_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroCompiler_M[$t118 + 3] = chr(($t119 >> 24) & 255);
} while (false);
do {
$t120 = (__s32($l12) < __s32(0));
if ($t120) { break 1; }
$t121 = C11698::f11698(1.0, $l16);
$l32 = $t121;
do {
do {
$t122 = (($l12 & 1) === 0);
if ($t122) { break 1; }
$l6 = $l12;
break 2;
} while (false);
$t123 = (((($l5 + 480) & 0xFFFFFFFF) + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t123 < 0 || $t123 + 4 > $__astroCompiler_N) __oob($t123);
$t124 = (($l5 + (($l12 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t125 = $l32 * ((float)__s32((unpack('V', $__astroCompiler_M, $t123)[1]))); if ($t124 < 0 || $t124 + 8 > $__astroCompiler_N) __oob($t124);
__stb($__astroCompiler_M, $t124, pack('e', $t125));
$l6 = ($l12 + 4294967295) & 0xFFFFFFFF;
$l32 = $l32 * (5.960464477539063E-8);
} while (false);
do {
$t126 = ($l12 === 0);
if ($t126) { break 1; }
$l7 = ($l6 + 1) & 0xFFFFFFFF;
$l2 = ((((($l6 << (2 & 31)) & 0xFFFFFFFF) + (($l5 + 480) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l6 = ((((($l6 << (3 & 31)) & 0xFFFFFFFF) + $l5) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l31 = $l32 * (5.960464477539063E-8);
$t127 = $l2; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$t128 = $l6; $t129 = $l31 * ((float)__s32((unpack('V', $__astroCompiler_M, $t127)[1]))); if ($t128 < 0 || $t128 + 8 > $__astroCompiler_N) __oob($t128);
__stb($__astroCompiler_M, $t128, pack('e', $t129));
$t130 = (($l2 + 4) & 0xFFFFFFFF); if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
$t131 = (($l6 + 8) & 0xFFFFFFFF); $t132 = $l32 * ((float)__s32((unpack('V', $__astroCompiler_M, $t130)[1]))); if ($t131 < 0 || $t131 + 8 > $__astroCompiler_N) __oob($t131);
__stb($__astroCompiler_M, $t131, pack('e', $t132));
$l2 = ($l2 + 4294967288) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967280) & 0xFFFFFFFF;
$l32 = $l31 * (5.960464477539063E-8);
$l7 = ($l7 + 4294967294) & 0xFFFFFFFF;
$t133 = $l7;
if ($t133) { continue 1; }
break;
}
} while (false);
$l15 = ($l5 + (($l12 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l2 = $l12;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$l3 = $l2;
$l17 = ($l12 - $l3) & 0xFFFFFFFF;
$l2 = ((__s32($l10) < __s32($l17))) ? $l10 : $l17;
$t134 = (__s32($l2) >= __s32(0));
if ($t134) { break 1; }
$l32 = 0.0;
break 2;
} while (false);
$l6 = ($l2 + 1) & 0xFFFFFFFF;
$l7 = $l6 & 3;
do {
do {
$t135 = ($l2 >= 3);
if ($t135) { break 1; }
$l2 = 0;
$l32 = 0.0;
break 2;
} while (false);
$l14 = 0;
$l13 = (0 - ($l6 & 4294967292)) & 0xFFFFFFFF;
$l32 = 0.0;
$l2 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t136 = (($l2 + 1242248) & 0xFFFFFFFF); if ($t136 < 0 || $t136 + 8 > $__astroCompiler_N) __oob($t136);
$l6 = ($l15 + $l2) & 0xFFFFFFFF;
$t137 = (($l6 + 24) & 0xFFFFFFFF); if ($t137 < 0 || $t137 + 8 > $__astroCompiler_N) __oob($t137);
$t138 = (($l2 + 1242240) & 0xFFFFFFFF); if ($t138 < 0 || $t138 + 8 > $__astroCompiler_N) __oob($t138);
$t139 = (($l6 + 16) & 0xFFFFFFFF); if ($t139 < 0 || $t139 + 8 > $__astroCompiler_N) __oob($t139);
$t140 = (($l2 + 1242232) & 0xFFFFFFFF); if ($t140 < 0 || $t140 + 8 > $__astroCompiler_N) __oob($t140);
$t141 = (($l6 + 8) & 0xFFFFFFFF); if ($t141 < 0 || $t141 + 8 > $__astroCompiler_N) __oob($t141);
$t142 = (($l2 + 1242224) & 0xFFFFFFFF); if ($t142 < 0 || $t142 + 8 > $__astroCompiler_N) __oob($t142);
$t143 = $l6; if ($t143 < 0 || $t143 + 8 > $__astroCompiler_N) __oob($t143);
$l32 = ((unpack('e', $__astroCompiler_M, $t136)[1]) * (unpack('e', $__astroCompiler_M, $t137)[1])) + (((unpack('e', $__astroCompiler_M, $t138)[1]) * (unpack('e', $__astroCompiler_M, $t139)[1])) + (((unpack('e', $__astroCompiler_M, $t140)[1]) * (unpack('e', $__astroCompiler_M, $t141)[1])) + (((unpack('e', $__astroCompiler_M, $t142)[1]) * (unpack('e', $__astroCompiler_M, $t143)[1])) + $l32)));
$l2 = ($l2 + 32) & 0xFFFFFFFF;
$l14 = ($l14 + 4294967292) & 0xFFFFFFFF;
$t144 = ($l13 !== $l14);
if ($t144) { continue 1; }
break;
}
$t145 = ($l7 === 0);
if ($t145) { break 2; }
$l2 = (0 - $l14) & 0xFFFFFFFF;
} while (false);
$l2 = ($l2 << (3 & 31)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t146 = (($l2 + 1242224) & 0xFFFFFFFF); if ($t146 < 0 || $t146 + 8 > $__astroCompiler_N) __oob($t146);
$t147 = (($l15 + $l2) & 0xFFFFFFFF); if ($t147 < 0 || $t147 + 8 > $__astroCompiler_N) __oob($t147);
$l32 = ((unpack('e', $__astroCompiler_M, $t146)[1]) * (unpack('e', $__astroCompiler_M, $t147)[1])) + $l32;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
$t148 = $l7;
if ($t148) { continue 1; }
break;
}
} while (false);
$t149 = (((($l5 + 160) & 0xFFFFFFFF) + (($l17 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t150 = $l32; if ($t149 < 0 || $t149 + 8 > $__astroCompiler_N) __oob($t149);
__stb($__astroCompiler_M, $t149, pack('e', $t150));
$l15 = ($l15 + 4294967288) & 0xFFFFFFFF;
$l2 = ($l3 + 4294967295) & 0xFFFFFFFF;
$t151 = (__s32($l3) > __s32(0));
if ($t151) { continue 1; }
break;
}
} while (false);
do {
do {
do {
do {
do {
$t152 = $l4;
if ($t152 === 0) { break 2; } elseif ($t152 === 1) { break 3; } elseif ($t152 === 2) { break 3; } elseif ($t152 === 3) { break 1; } else { break 5; }
} while (false);
$l33 = 0.0;
do {
$t153 = (__s32($l12) < __s32(1));
if ($t153) { break 1; }
$l2 = $l12;
do {
$t154 = (($l12 & 1) === 0);
if ($t154) { break 1; }
$l2 = ((($l5 + 160) & 0xFFFFFFFF) + (($l12 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l6 = ($l2 + 4294967288) & 0xFFFFFFFF;
$t155 = $l6; if ($t155 < 0 || $t155 + 8 > $__astroCompiler_N) __oob($t155);
$l32 = unpack('e', $__astroCompiler_M, $t155)[1];
$t156 = $l2; if ($t156 < 0 || $t156 + 8 > $__astroCompiler_N) __oob($t156);
$l31 = unpack('e', $__astroCompiler_M, $t156)[1];
$l34 = $l32 + $l31;
$t157 = $l6; $t158 = $l34; if ($t157 < 0 || $t157 + 8 > $__astroCompiler_N) __oob($t157);
__stb($__astroCompiler_M, $t157, pack('e', $t158));
$t159 = $l2; $t160 = $l31 + ($l32 - $l34); if ($t159 < 0 || $t159 + 8 > $__astroCompiler_N) __oob($t159);
__stb($__astroCompiler_M, $t159, pack('e', $t160));
$l2 = ($l12 + 4294967295) & 0xFFFFFFFF;
} while (false);
$t161 = ($l12 === 1);
if ($t161) { break 1; }
$l6 = ($l2 + 2) & 0xFFFFFFFF;
$l2 = ((((($l2 << (3 & 31)) & 0xFFFFFFFF) + (($l5 + 160) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t162 = $l2; if ($t162 < 0 || $t162 + 8 > $__astroCompiler_N) __oob($t162);
$l31 = unpack('e', $__astroCompiler_M, $t162)[1];
$l7 = ($l2 + 8) & 0xFFFFFFFF;
$t163 = $l7; if ($t163 < 0 || $t163 + 8 > $__astroCompiler_N) __oob($t163);
$l34 = unpack('e', $__astroCompiler_M, $t163)[1];
$l15 = ($l2 + 16) & 0xFFFFFFFF;
$t164 = $l15; if ($t164 < 0 || $t164 + 8 > $__astroCompiler_N) __oob($t164);
$l35 = unpack('e', $__astroCompiler_M, $t164)[1];
$l32 = $l34 + $l35;
$l36 = $l31 + $l32;
$t165 = $l2; $t166 = $l36; if ($t165 < 0 || $t165 + 8 > $__astroCompiler_N) __oob($t165);
__stb($__astroCompiler_M, $t165, pack('e', $t166));
$t167 = $l15; $t168 = $l35 + ($l34 - $l32); if ($t167 < 0 || $t167 + 8 > $__astroCompiler_N) __oob($t167);
__stb($__astroCompiler_M, $t167, pack('e', $t168));
$t169 = $l7; $t170 = $l32 + ($l31 - $l36); if ($t169 < 0 || $t169 + 8 > $__astroCompiler_N) __oob($t169);
__stb($__astroCompiler_M, $t169, pack('e', $t170));
$l2 = ($l2 + 4294967280) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967294) & 0xFFFFFFFF;
$t171 = (__s32($l6) > __s32(2));
if ($t171) { continue 1; }
break;
}
$t172 = ($l12 === 1);
if ($t172) { break 1; }
$l6 = ($l12 + 1) & 0xFFFFFFFF;
$l2 = ((((($l12 << (3 & 31)) & 0xFFFFFFFF) + (($l5 + 160) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t173 = $l2; if ($t173 < 0 || $t173 + 8 > $__astroCompiler_N) __oob($t173);
$l32 = unpack('e', $__astroCompiler_M, $t173)[1];
$l7 = ($l2 + 8) & 0xFFFFFFFF;
$t174 = $l7; if ($t174 < 0 || $t174 + 8 > $__astroCompiler_N) __oob($t174);
$l31 = unpack('e', $__astroCompiler_M, $t174)[1];
$l34 = $l32 + $l31;
$t175 = $l2; $t176 = $l34; if ($t175 < 0 || $t175 + 8 > $__astroCompiler_N) __oob($t175);
__stb($__astroCompiler_M, $t175, pack('e', $t176));
$t177 = $l7; $t178 = $l31 + ($l32 - $l34); if ($t177 < 0 || $t177 + 8 > $__astroCompiler_N) __oob($t177);
__stb($__astroCompiler_M, $t177, pack('e', $t178));
$l2 = ($l2 + 4294967288) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$t179 = ($l6 > 2);
if ($t179) { continue 1; }
break;
}
$l6 = ($l12 + 1) & 0xFFFFFFFF;
$l2 = ((($l5 + 160) & 0xFFFFFFFF) + (($l12 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l33 = 0.0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t180 = $l2; if ($t180 < 0 || $t180 + 8 > $__astroCompiler_N) __oob($t180);
$l33 = $l33 + (unpack('e', $__astroCompiler_M, $t180)[1]);
$l2 = ($l2 + 4294967288) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$t181 = ($l6 > 2);
if ($t181) { continue 1; }
break;
}
} while (false);
$t182 = $l5 + 160; if ($t182 < 0 || $t182 + 8 > $__astroCompiler_N) __oob($t182);
$l32 = unpack('e', $__astroCompiler_M, $t182)[1];
$t183 = $l29;
if ($t183) { break 3; }
$t184 = $l1; $t185 = $l32; if ($t184 < 0 || $t184 + 8 > $__astroCompiler_N) __oob($t184);
__stb($__astroCompiler_M, $t184, pack('e', $t185));
$t186 = $l1 + 16; $t187 = $l33; if ($t186 < 0 || $t186 + 8 > $__astroCompiler_N) __oob($t186);
__stb($__astroCompiler_M, $t186, pack('e', $t187));
$t188 = $l5 + 168; if ($t188 < 0 || $t188 + 8 > $__astroCompiler_N) __oob($t188);
$t189 = $l1 + 8; $t190 = unpack('e', $__astroCompiler_M, $t188)[1]; if ($t189 < 0 || $t189 + 8 > $__astroCompiler_N) __oob($t189);
__stb($__astroCompiler_M, $t189, pack('e', $t190));
break 4;
} while (false);
do {
do {
$t191 = (__s32($l12) >= __s32(0));
if ($t191) { break 1; }
$l32 = 0.0;
break 2;
} while (false);
do {
do {
$l7 = (($l12 + 1) & 0xFFFFFFFF) & 3;
$t192 = $l7;
if ($t192) { break 1; }
$l32 = 0.0;
$l6 = $l12;
break 2;
} while (false);
$l2 = ((($l5 + 160) & 0xFFFFFFFF) + (($l12 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l32 = 0.0;
$l6 = $l12;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$t193 = $l2; if ($t193 < 0 || $t193 + 8 > $__astroCompiler_N) __oob($t193);
$l32 = $l32 + (unpack('e', $__astroCompiler_M, $t193)[1]);
$l2 = ($l2 + 4294967288) & 0xFFFFFFFF;
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
$t194 = $l7;
if ($t194) { continue 1; }
break;
}
} while (false);
$t195 = ($l12 < 3);
if ($t195) { break 1; }
$l7 = ($l6 + 1) & 0xFFFFFFFF;
$l2 = ((((($l6 << (3 & 31)) & 0xFFFFFFFF) + (($l5 + 160) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967272) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t196 = (($l2 + 24) & 0xFFFFFFFF); if ($t196 < 0 || $t196 + 8 > $__astroCompiler_N) __oob($t196);
$t197 = (($l2 + 16) & 0xFFFFFFFF); if ($t197 < 0 || $t197 + 8 > $__astroCompiler_N) __oob($t197);
$t198 = (($l2 + 8) & 0xFFFFFFFF); if ($t198 < 0 || $t198 + 8 > $__astroCompiler_N) __oob($t198);
$t199 = $l2; if ($t199 < 0 || $t199 + 8 > $__astroCompiler_N) __oob($t199);
$l32 = ((($l32 + (unpack('e', $__astroCompiler_M, $t196)[1])) + (unpack('e', $__astroCompiler_M, $t197)[1])) + (unpack('e', $__astroCompiler_M, $t198)[1])) + (unpack('e', $__astroCompiler_M, $t199)[1]);
$l2 = ($l2 + 4294967264) & 0xFFFFFFFF;
$l7 = ($l7 + 4294967292) & 0xFFFFFFFF;
$t200 = $l7;
if ($t200) { continue 1; }
break;
}
} while (false);
$t201 = $l1; $t202 = ($l29) ? (-$l32) : $l32; if ($t201 < 0 || $t201 + 8 > $__astroCompiler_N) __oob($t201);
__stb($__astroCompiler_M, $t201, pack('e', $t202));
break 3;
} while (false);
do {
do {
$t203 = (__s32($l12) >= __s32(0));
if ($t203) { break 1; }
$l32 = 0.0;
break 2;
} while (false);
do {
do {
$l7 = (($l12 + 1) & 0xFFFFFFFF) & 3;
$t204 = $l7;
if ($t204) { break 1; }
$l32 = 0.0;
$l6 = $l12;
break 2;
} while (false);
$l2 = ((($l5 + 160) & 0xFFFFFFFF) + (($l12 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l32 = 0.0;
$l6 = $l12;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$t205 = $l2; if ($t205 < 0 || $t205 + 8 > $__astroCompiler_N) __oob($t205);
$l32 = $l32 + (unpack('e', $__astroCompiler_M, $t205)[1]);
$l2 = ($l2 + 4294967288) & 0xFFFFFFFF;
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
$t206 = $l7;
if ($t206) { continue 1; }
break;
}
} while (false);
$t207 = ($l12 < 3);
if ($t207) { break 1; }
$l7 = ($l6 + 1) & 0xFFFFFFFF;
$l2 = ((((($l6 << (3 & 31)) & 0xFFFFFFFF) + (($l5 + 160) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967272) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t208 = (($l2 + 24) & 0xFFFFFFFF); if ($t208 < 0 || $t208 + 8 > $__astroCompiler_N) __oob($t208);
$t209 = (($l2 + 16) & 0xFFFFFFFF); if ($t209 < 0 || $t209 + 8 > $__astroCompiler_N) __oob($t209);
$t210 = (($l2 + 8) & 0xFFFFFFFF); if ($t210 < 0 || $t210 + 8 > $__astroCompiler_N) __oob($t210);
$t211 = $l2; if ($t211 < 0 || $t211 + 8 > $__astroCompiler_N) __oob($t211);
$l32 = ((($l32 + (unpack('e', $__astroCompiler_M, $t208)[1])) + (unpack('e', $__astroCompiler_M, $t209)[1])) + (unpack('e', $__astroCompiler_M, $t210)[1])) + (unpack('e', $__astroCompiler_M, $t211)[1]);
$l2 = ($l2 + 4294967264) & 0xFFFFFFFF;
$l7 = ($l7 + 4294967292) & 0xFFFFFFFF;
$t212 = $l7;
if ($t212) { continue 1; }
break;
}
} while (false);
$t213 = $l1; $t214 = ($l29) ? (-$l32) : $l32; if ($t213 < 0 || $t213 + 8 > $__astroCompiler_N) __oob($t213);
__stb($__astroCompiler_M, $t213, pack('e', $t214));
$t215 = $l5 + 160; if ($t215 < 0 || $t215 + 8 > $__astroCompiler_N) __oob($t215);
$l32 = (unpack('e', $__astroCompiler_M, $t215)[1]) - $l32;
$l2 = 1;
do {
$t216 = (__s32($l12) < __s32(1));
if ($t216) { break 1; }
$l6 = $l12 & 3;
do {
$t217 = ((($l12 + 4294967295) & 0xFFFFFFFF) < 3);
if ($t217) { break 1; }
$l15 = $l12 & 2147483644;
$l2 = ((($l5 + 160) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l7 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t218 = (($l2 + 4294967272) & 0xFFFFFFFF); if ($t218 < 0 || $t218 + 8 > $__astroCompiler_N) __oob($t218);
$t219 = (($l2 + 4294967280) & 0xFFFFFFFF); if ($t219 < 0 || $t219 + 8 > $__astroCompiler_N) __oob($t219);
$t220 = (($l2 + 4294967288) & 0xFFFFFFFF); if ($t220 < 0 || $t220 + 8 > $__astroCompiler_N) __oob($t220);
$t221 = $l2; if ($t221 < 0 || $t221 + 8 > $__astroCompiler_N) __oob($t221);
$l32 = ((($l32 + (unpack('e', $__astroCompiler_M, $t218)[1])) + (unpack('e', $__astroCompiler_M, $t219)[1])) + (unpack('e', $__astroCompiler_M, $t220)[1])) + (unpack('e', $__astroCompiler_M, $t221)[1]);
$l2 = ($l2 + 32) & 0xFFFFFFFF;
$l7 = ($l7 + 4) & 0xFFFFFFFF;
$t222 = ($l15 !== $l7);
if ($t222) { continue 1; }
break;
}
$t223 = ($l6 === 0);
if ($t223) { break 2; }
$l2 = ($l7 + 1) & 0xFFFFFFFF;
} while (false);
$l2 = ((($l5 + 160) & 0xFFFFFFFF) + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t224 = $l2; if ($t224 < 0 || $t224 + 8 > $__astroCompiler_N) __oob($t224);
$l32 = $l32 + (unpack('e', $__astroCompiler_M, $t224)[1]);
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$t225 = $l6;
if ($t225) { continue 1; }
break;
}
} while (false);
$t226 = $l1 + 8; $t227 = ($l29) ? (-$l32) : $l32; if ($t226 < 0 || $t226 + 8 > $__astroCompiler_N) __oob($t226);
__stb($__astroCompiler_M, $t226, pack('e', $t227));
break 2;
} while (false);
$t228 = $l1; $t229 = -$l32; if ($t228 < 0 || $t228 + 8 > $__astroCompiler_N) __oob($t228);
__stb($__astroCompiler_M, $t228, pack('e', $t229));
$t230 = $l1 + 16; $t231 = -$l33; if ($t230 < 0 || $t230 + 8 > $__astroCompiler_N) __oob($t230);
__stb($__astroCompiler_M, $t230, pack('e', $t231));
$t232 = $l5 + 168; if ($t232 < 0 || $t232 + 8 > $__astroCompiler_N) __oob($t232);
$t233 = $l1 + 8; $t234 = -(unpack('e', $__astroCompiler_M, $t232)[1]); if ($t233 < 0 || $t233 + 8 > $__astroCompiler_N) __oob($t233);
__stb($__astroCompiler_M, $t233, pack('e', $t234));
} while (false);
$__astroCompiler_G0 = ($l5 + 560) & 0xFFFFFFFF;
return $l27 & 7;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
