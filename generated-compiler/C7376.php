<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7376 {
public static function f7376($l0, $l1, $l2) {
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
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
do {
do {
$t0 = ($l2 == (0.0));
if ($t0) { break 1; }
$t1 = ($l2 < (0.0));
if ($t1) { break 2; }
$l4 = $l1;
break 3;
} while (false);
$l5 = (int)((__s32((unpack('V', pack('g', $l2))[1])) < __s32(0)));
$l1 = ($l5) ? 1215999 : 1215996;
$l5 = ($l5) ? 4 : 3;
break 3;
} while (false);
$t2 = $l1; $t3 = 45; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
$l4 = ($l1 + 1) & 0xFFFFFFFF;
$l2 = -$l2;
} while (false);
C11510::f11510(($l3 + 8) & 0xFFFFFFFF, $l2);
$t4 = $l3 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l5 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l3 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C11509::f11509(($l3 + 16) & 0xFFFFFFFF, $l5, unpack('V', $__astroCompiler_M, $t5)[1]);
$t6 = $l3 + 28; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l6 = unpack('V', $__astroCompiler_M, $t6)[1];
$l19 = (((float)__s32(((4294967267 - $l6) & 0xFFFFFFFF))) * (0.30102999566398114)) + (35.0);
$l7 = (int)(($l19 != $l19));
do {
do {
$l20 = __fmin((__fmax($l19, (-2147483648.0))), (2147483647.0));
$t7 = (((int)(((abs($l20)) < (2147483648.0)))) === 0);
if ($t7) { break 1; }
$l8 = __trunc_s32($l20);
break 2;
} while (false);
$l8 = 2147483648;
} while (false);
$l9 = 0;
$l7 = ($l7) ? 0 : $l8;
$l10 = (__s32((($l7 + ((int)(($l19 > ((float)__s32($l7)))))) & 0xFFFFFFFF)) >> (3 & 31)) & 0xFFFFFFFF;
$l7 = ($l10 + 1) & 0xFFFFFFFF;
$t8 = (($l7 << (1 & 31)) & 0xFFFFFFFF) + 1233924; if ($t8 < 0 || $t8 + 2 > $__astroCompiler_N) __oob($t8);
$l8 = (0 - (($l6 + ((ord($__astroCompiler_M[$t8]) | (ord($__astroCompiler_M[$t8 + 1]) << 8)))) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l11 = (1 << ($l8 & 31)) & 0xFFFFFFFF;
$l12 = ($l11 + 4294967295) & 0xFFFFFFFF;
$t9 = (($l7 << (2 & 31)) & 0xFFFFFFFF) + 1233948; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l21 = unpack('V', $__astroCompiler_M, $t9)[1];
$l13 = ((__shru64((__add64((__mul64($l21, ((($l5 << ((__clz32($l5)) & 31)) & 0xFFFFFFFF)))), 2147483648)), 32)) & 0xFFFFFFFF);
$t10 = $l3 + 16; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l14 = (((__shru64((__add64((__mul64($l21, (unpack('V', $__astroCompiler_M, $t10)[1]))), 2147483648)), 32)) & 0xFFFFFFFF)) ^ 4294967295;
$l7 = 1;
do {
$t11 = $l3 + 24; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l6 = ((((__shru64((__add64((__mul64($l21, (unpack('V', $__astroCompiler_M, $t11)[1]))), 2147483648)), 32)) & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF;
$l5 = $l6 >> ($l8 & 31);
$t12 = ($l5 < 10);
if ($t12) { break 1; }
$l7 = 2;
$t13 = ($l5 < 100);
if ($t13) { break 1; }
do {
$t14 = ($l5 >= 1000);
if ($t14) { break 1; }
$l7 = 3;
break 2;
} while (false);
do {
$t15 = ($l5 >= 10000);
if ($t15) { break 1; }
$l7 = 4;
break 2;
} while (false);
do {
$t16 = ($l5 >= 100000);
if ($t16) { break 1; }
$l7 = 5;
break 2;
} while (false);
do {
$t17 = ($l5 >= 1000000);
if ($t17) { break 1; }
$l7 = 6;
break 2;
} while (false);
do {
$t18 = ($l5 >= 10000000);
if ($t18) { break 1; }
$l7 = 7;
break 2;
} while (false);
$l7 = (($l5 < 100000000)) ? 8 : 9;
} while (false);
$l15 = $l12 & $l6;
$l16 = ($l6 - $l13) & 0xFFFFFFFF;
$l17 = ($l6 + $l14) & 0xFFFFFFFF;
$l18 = $l8 & 31;
$l13 = ($l7 << (2 & 31)) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l8 = 0;
$l6 = 0;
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
$t19 = $l7;
if ($t19 === 0) { break 1; } elseif ($t19 === 1) { break 10; } elseif ($t19 === 2) { break 9; } elseif ($t19 === 3) { break 8; } elseif ($t19 === 4) { break 7; } elseif ($t19 === 5) { break 6; } elseif ($t19 === 6) { break 5; } elseif ($t19 === 7) { break 4; } elseif ($t19 === 8) { break 3; } elseif ($t19 === 9) { break 2; } else { break 11; }
} while (false);
$l6 = (1233996 - $l13) & 0xFFFFFFFF;
$l5 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$l13 = __mul32($l15, 10);
$l14 = $l13 >> ($l18 & 31);
$t20 = $l14 & 255;
if ($t20) { break 1; }
$l8 = 0;
$t21 = ($l9 === 0);
if ($t21) { break 2; }
} while (false);
$t22 = (($l4 + $l9) & 0xFFFFFFFF); $t23 = ($l14 + 48) & 0xFFFFFFFF; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255);
$l8 = ($l9 + 1) & 0xFFFFFFFF;
} while (false);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 4) & 0xFFFFFFFF;
$l9 = $l8;
$l15 = $l13 & $l12;
$l17 = __mul32($l17, 10);
$t24 = ($l15 >= $l17);
if ($t24) { continue 1; }
break;
}
$l9 = 0;
do {
$t25 = (__s32((($l5 - $l7) & 0xFFFFFFFF)) > __s32(8));
if ($t25) { break 1; }
$t26 = $l6; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l9 = __mul32((unpack('V', $__astroCompiler_M, $t26)[1]), $l16);
} while (false);
$l7 = ($l7 - $l5) & 0xFFFFFFFF;
C7462::f7462($l4, $l8, $l17, $l15, $l11, $l9);
break 14;
} while (false);
$l14 = __divu($l5, 100000000);
$l6 = ($l5 - (__mul32($l14, 100000000))) & 0xFFFFFFFF;
$l5 = $l14;
break 8;
} while (false);
$l14 = __divu($l5, 10000000);
$l6 = ($l5 - (__mul32($l14, 10000000))) & 0xFFFFFFFF;
$l5 = $l14;
break 7;
} while (false);
$l14 = __divu($l5, 1000000);
$l6 = ($l5 - (__mul32($l14, 1000000))) & 0xFFFFFFFF;
$l5 = $l14;
break 6;
} while (false);
$l14 = __divu($l5, 100000);
$l6 = ($l5 - (__mul32($l14, 100000))) & 0xFFFFFFFF;
$l5 = $l14;
break 5;
} while (false);
$l14 = __divu($l5, 10000);
$l6 = ($l5 - (__mul32($l14, 10000))) & 0xFFFFFFFF;
$l5 = $l14;
break 4;
} while (false);
$l14 = __divu($l5, 1000);
$l6 = ($l5 - (__mul32($l14, 1000))) & 0xFFFFFFFF;
$l5 = $l14;
break 3;
} while (false);
$l14 = __divu($l5, 100);
$l6 = ($l5 - (__mul32($l14, 100))) & 0xFFFFFFFF;
$l5 = $l14;
break 2;
} while (false);
$l14 = __divu($l5, 10);
$l6 = ($l5 - (__mul32($l14, 10))) & 0xFFFFFFFF;
$l5 = $l14;
} while (false);
$l14 = $l5;
$t27 = $l5 | $l9;
if ($t27) { break 2; }
break 3;
} while (false);
$l14 = 0;
$l6 = $l5;
$l8 = 0;
$t28 = ($l9 === 0);
if ($t28) { break 2; }
} while (false);
$t29 = (($l4 + $l9) & 0xFFFFFFFF); $t30 = ($l14 + 48) & 0xFFFFFFFF; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255);
$l8 = ($l9 + 1) & 0xFFFFFFFF;
} while (false);
$l13 = ($l13 + 4294967292) & 0xFFFFFFFF;
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
$l9 = $l8;
$l5 = $l6;
$l6 = ((($l6 << ($l18 & 31)) & 0xFFFFFFFF) + $l15) & 0xFFFFFFFF;
$t31 = ($l6 > $l17);
if ($t31) { continue 1; }
break;
}
$t32 = (($l13 + 1233996) & 0xFFFFFFFF); if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
C7462::f7462($l4, $l8, $l17, $l6, ((unpack('V', $__astroCompiler_M, $t32)[1]) << ($l18 & 31)) & 0xFFFFFFFF, $l16);
} while (false);
$l13 = (((((($l10 ^ 4294967295) << (3 & 31)) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF) + 36) & 0xFFFFFFFF;
$l9 = ($l13 + $l8) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
$t33 = (__s32($l13) < __s32(0));
if ($t33) { break 1; }
$t34 = (__s32($l9) > __s32(21));
if ($t34) { break 1; }
$l6 = ($l4 + $l8) & 0xFFFFFFFF;
$l5 = ((((__s32($l8) > __s32($l9))) ? $l8 : $l9) - $l8) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t35 = ($l5 === 0);
if ($t35) { break 3; }
$t36 = $l6; $t37 = 48; if ($t36 < 0 || $t36 + 1 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255);
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
do {
$l6 = ($l9 + 4294967295) & 0xFFFFFFFF;
$t38 = ($l6 < 21);
if ($t38) { break 1; }
$t39 = ((($l9 + 5) & 0xFFFFFFFF) < 6);
if ($t39) { break 2; }
$t40 = (__s32($l9) < __s32(4294966972));
if ($t40) { break 3; }
$t41 = ($l8 !== 1);
if ($t41) { break 4; }
$t42 = $l4 + 1; $t43 = 101; if ($t42 < 0 || $t42 + 1 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255);
$t44 = C7463::f7463($l6, ($l4 + 2) & 0xFFFFFFFF);
$l5 = $t44;
break 10;
} while (false);
$l5 = ($l4 + $l9) & 0xFFFFFFFF;
do {
$l6 = (0 - $l13) & 0xFFFFFFFF;
$t45 = ($l6 === 0);
if ($t45) { break 1; }
__copy($__astroCompiler_M, ($l5 + 1) & 0xFFFFFFFF, $l5, $l6);
} while (false);
$t46 = $l5; $t47 = 46; if ($t46 < 0 || $t46 + 1 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255);
$t48 = (__s32((($l13 + 324) & 0xFFFFFFFF)) < __s32(0));
if ($t48) { break 4; }
$l5 = ((($l4 + $l8) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
break 9;
} while (false);
$l7 = (2 - $l9) & 0xFFFFFFFF;
do {
$t49 = ($l8 === 0);
if ($t49) { break 1; }
__copy($__astroCompiler_M, ($l4 + $l7) & 0xFFFFFFFF, $l4, $l8);
} while (false);
$t50 = $l4; $t51 = 48; if ($t50 < 0 || $t50 + 1 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255);
$l5 = ($l4 + 1) & 0xFFFFFFFF;
$l9 = 46;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t52 = $l5; $t53 = $l9; if ($t52 < 0 || $t52 + 1 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l9 = 48;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$t54 = $l6;
if ($t54) { continue 1; }
break;
}
$t55 = (__s32((($l13 + 4294967295) & 0xFFFFFFFF)) > __s32(4294966970));
if ($t55) { break 5; }
$l5 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t56 = ((($l5 + 326) & 0xFFFFFFFF) < 4);
if ($t56) { break 7; }
$l6 = ($l4 + $l5) & 0xFFFFFFFF;
$l9 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l5 = $l9;
$t57 = (($l6 + 325) & 0xFFFFFFFF); if ($t57 < 0 || $t57 + 1 > $__astroCompiler_N) __oob($t57);
$t58 = ((ord($__astroCompiler_M[$t57])) === 48);
if ($t58) { continue 1; }
break;
}
$l5 = ((($l4 + $l9) & 0xFFFFFFFF) + 327) & 0xFFFFFFFF;
break 8;
} while (false);
$t59 = $l4 + 2; $t60 = 48; if ($t59 < 0 || $t59 + 1 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255);
$t61 = $l4; $t62 = 11824; if ($t61 < 0 || $t61 + 2 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255);
$l5 = ($l4 + 3) & 0xFFFFFFFF;
break 7;
} while (false);
do {
$l5 = ($l8 + 4294967295) & 0xFFFFFFFF;
$t63 = ($l5 === 0);
if ($t63) { break 1; }
__copy($__astroCompiler_M, ($l4 + 2) & 0xFFFFFFFF, ($l4 + 1) & 0xFFFFFFFF, $l5);
} while (false);
$t64 = $l4 + 1; $t65 = 46; if ($t64 < 0 || $t64 + 1 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255);
$l5 = ($l4 + $l8) & 0xFFFFFFFF;
$t66 = (($l5 + 1) & 0xFFFFFFFF); $t67 = 101; if ($t66 < 0 || $t66 + 1 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255);
$t68 = C7463::f7463($l6, ($l5 + 2) & 0xFFFFFFFF);
$l5 = $t68;
break 6;
} while (false);
$l5 = ((($l8 + $l7) & 0xFFFFFFFF) - (($l10 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l9 = ($l9 + 2) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t69 = (__s32($l9) >= __s32((($l5 + 353) & 0xFFFFFFFF)));
if ($t69) { break 5; }
$l6 = ($l4 + $l5) & 0xFFFFFFFF;
$l7 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l5 = $l7;
$t70 = (($l6 + 352) & 0xFFFFFFFF); if ($t70 < 0 || $t70 + 1 > $__astroCompiler_N) __oob($t70);
$t71 = ((ord($__astroCompiler_M[$t70])) === 48);
if ($t71) { continue 1; }
break;
}
$l5 = ((($l4 + $l7) & 0xFFFFFFFF) + 354) & 0xFFFFFFFF;
break 5;
} while (false);
$l5 = ($l4 + $l9) & 0xFFFFFFFF;
$t72 = $l5; $t73 = 12334; if ($t72 < 0 || $t72 + 2 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255); $__astroCompiler_M[$t72 + 1] = chr(($t73 >> 8) & 255);
$l5 = ($l5 + 2) & 0xFFFFFFFF;
break 4;
} while (false);
$l5 = ((($l4 + $l8) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF;
break 3;
} while (false);
$l5 = ($l4 + 3) & 0xFFFFFFFF;
break 2;
} while (false);
$l5 = ($l4 + $l9) & 0xFFFFFFFF;
} while (false);
$l5 = ($l5 - $l1) & 0xFFFFFFFF;
} while (false);
$t74 = $l0 + 4; $t75 = $l5; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255); $__astroCompiler_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroCompiler_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroCompiler_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l0; $t77 = $l1; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255); $__astroCompiler_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroCompiler_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroCompiler_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
