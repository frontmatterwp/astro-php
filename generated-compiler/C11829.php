<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11829 {
public static function f11829($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 784) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
__fill($__astroCompiler_M, ($l3 + 4) & 0xFFFFFFFF, 0, 777);
$l4 = 0;
do {
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$l5 = ((($l3 + 4) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l6 = ($l3 + 4) & 0xFFFFFFFF;
$l7 = 0;
$l4 = $l2;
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
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$l8 = ($l1 + $l7) & 0xFFFFFFFF;
$t1 = $l8; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l9 = ord($__astroCompiler_M[$t1]);
$t2 = ($l9 === 48);
if ($t2) { break 1; }
$l10 = ($l9 + 4294967248) & 0xFFFFFFFF;
$t3 = (($l10 & 255) > 9);
if ($t3) { break 4; }
$l11 = ($l1 + $l7) & 0xFFFFFFFF;
$l8 = (($l7 ^ 4294967295) + $l2) & 0xFFFFFFFF;
$l9 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$l7 = $l9;
$t4 = ($l7 > 767);
if ($t4) { break 1; }
$t5 = (($l5 + $l7) & 0xFFFFFFFF); $t6 = $l10; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255);
} while (false);
do {
$t7 = ($l8 === $l7);
if ($t7) { break 1; }
$l9 = ($l7 + 1) & 0xFFFFFFFF;
$t8 = (((($l11 + $l7) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$l12 = ord($__astroCompiler_M[$t8]);
$l10 = ($l12 + 4294967248) & 0xFFFFFFFF;
$t9 = (($l10 & 255) > 9);
if ($t9) { break 5; }
continue 2;
} while (false);
break;
}
$l9 = ($l7 + 1) & 0xFFFFFFFF;
$t10 = $l6; $t11 = $l9; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$l8 = ($l9 + $l11) & 0xFFFFFFFF;
$l11 = 0;
$l10 = 0;
break 9;
} while (false);
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t12 = ($l2 !== $l7);
if ($t12) { continue 1; }
break;
}
$l4 = 0;
break 14;
} while (false);
$t13 = $l3 + 4; $t14 = $l9; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$l8 = ($l11 + $l9) & 0xFFFFFFFF;
$l10 = ($l4 - $l9) & 0xFFFFFFFF;
$t15 = (($l12 & 255) === 46);
if ($t15) { break 2; }
$l9 = ($l7 + 1) & 0xFFFFFFFF;
$l11 = 0;
break 6;
} while (false);
$l10 = ($l2 - $l7) & 0xFFFFFFFF;
$l4 = 0;
$t16 = $l3 + 4; $t17 = 0; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
do {
$t18 = ($l9 === 46);
if ($t18) { break 1; }
$l11 = 0;
break 7;
} while (false);
$l11 = ((($l1 + $l7) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$l12 = (($l7 ^ 4294967295) + $l2) & 0xFFFFFFFF;
break 2;
} while (false);
$l12 = (($l9 ^ 4294967295) + $l4) & 0xFFFFFFFF;
$l11 = ((($l11 + $l9) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$t19 = ($l9 === 0);
if ($t19) { break 1; }
$l10 = $l12;
$l4 = $l11;
break 2;
} while (false);
do {
$t20 = $l12;
if ($t20) { break 1; }
$l9 = 0;
$l10 = 0;
$l8 = $l11;
break 3;
} while (false);
$l8 = ($l8 + $l10) & 0xFFFFFFFF;
$l7 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l4 = ($l11 + $l7) & 0xFFFFFFFF;
$t21 = $l4; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$t22 = ((ord($__astroCompiler_M[$t21])) !== 48);
if ($t22) { break 2; }
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t23 = ($l12 !== $l7);
if ($t23) { continue 1; }
break;
}
$l9 = 0;
$l10 = 0;
break 3;
} while (false);
$l10 = ($l12 - $l7) & 0xFFFFFFFF;
$l9 = 0;
} while (false);
do {
do {
do {
$t24 = ($l10 < 8);
if ($t24) { break 1; }
$l7 = ($l9 + 8) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t25 = ($l7 >= 768);
if ($t25) { break 4; }
$t26 = $l4; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
$l13 = unpack('P', $__astroCompiler_M, $t26)[1];
$t27 = __add64($l13, 5063812098665367110);
$l13 = __add64($l13, -3472328296227680304);
$t28 = ((($t27 | $l13) & -9187201950435737472) !== 0);
if ($t28) { break 4; }
do {
$t29 = ((($l7 + 4294967288) & 0xFFFFFFFF) > 768);
if ($t29) { break 1; }
$t30 = (((($l3 + 4) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF); $t31 = $l13; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
__st64($__astroCompiler_M, $t30, $t31);
$t32 = $l3 + 4; $t33 = $l7; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$l10 = ($l10 + 4294967288) & 0xFFFFFFFF;
$t34 = ($l10 <= 7);
if ($t34) { break 3; }
continue 2;
} while (false);
break;
}
C11770::f11770(($l7 + 4294967288) & 0xFFFFFFFF, 768, 768, 1265376);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = ($l7 + 4294967288) & 0xFFFFFFFF;
} while (false);
$t35 = $l10;
if ($t35) { break 2; }
$l10 = 0;
$l8 = $l4;
break 3;
} while (false);
$l9 = ($l7 + 4294967288) & 0xFFFFFFFF;
} while (false);
do {
do {
$t36 = $l4; if ($t36 < 0 || $t36 + 1 > $__astroCompiler_N) __oob($t36);
$l11 = ((ord($__astroCompiler_M[$t36])) + 4294967248) & 0xFFFFFFFF;
$t37 = (($l11 & 255) <= 9);
if ($t37) { break 1; }
$l8 = $l4;
break 2;
} while (false);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l8 = $l4;
do {
$l7 = $l9;
$t38 = ($l7 > 767);
if ($t38) { break 1; }
$t39 = (($l5 + $l7) & 0xFFFFFFFF); $t40 = $l11; if ($t39 < 0 || $t39 + 1 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255);
} while (false);
do {
$t41 = ($l10 === 1);
if ($t41) { break 1; }
$l10 = ($l10 + 4294967295) & 0xFFFFFFFF;
$l9 = ($l7 + 1) & 0xFFFFFFFF;
$l4 = ($l8 + 1) & 0xFFFFFFFF;
$t42 = $l8; if ($t42 < 0 || $t42 + 1 > $__astroCompiler_N) __oob($t42);
$l11 = ((ord($__astroCompiler_M[$t42])) + 4294967248) & 0xFFFFFFFF;
$t43 = (($l11 & 255) > 9);
if ($t43) { break 3; }
continue 2;
} while (false);
break;
}
$l10 = 0;
} while (false);
$l9 = ($l7 + 1) & 0xFFFFFFFF;
} while (false);
$t44 = $l3 + 4; $t45 = $l9; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
} while (false);
$l11 = ($l10 - $l12) & 0xFFFFFFFF;
$t46 = $l3 + 8; $t47 = $l11; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
} while (false);
do {
$t48 = $l9;
if ($t48) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l7 = ($l2 - $l10) & 0xFFFFFFFF;
$t49 = ($l2 < $l10);
if ($t49) { break 2; }
$l4 = 0;
do {
$t50 = ($l2 === $l10);
if ($t50) { break 1; }
$l2 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l4 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t51 = (($l2 + $l7) & 0xFFFFFFFF); if ($t51 < 0 || $t51 + 1 > $__astroCompiler_N) __oob($t51);
$t52 = ((ord($__astroCompiler_M[$t51])) + 4294967250) & 0xFFFFFFFF;
if ($t52 === 0) { break 2; } elseif ($t52 === 1) { break 4; } elseif ($t52 === 2) { break 1; } else { break 4; }
} while (false);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
} while (false);
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
$t53 = $l7;
if ($t53) { continue 1; }
break;
}
} while (false);
$l11 = ($l11 + $l9) & 0xFFFFFFFF;
$t54 = $l3 + 8; $t55 = $l11; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$l4 = ($l9 - $l4) & 0xFFFFFFFF;
$t56 = $l3 + 4; $t57 = $l4; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = ($l4 < 769);
if ($t58) { break 1; }
$l4 = 768;
$t59 = $l3 + 4; $t60 = 768; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l3 + 780; $t62 = 1; if ($t61 < 0 || $t61 + 1 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255);
} while (false);
$t63 = ($l10 === 0);
if ($t63) { break 5; }
$t64 = $l8; if ($t64 < 0 || $t64 + 1 > $__astroCompiler_N) __oob($t64);
$t65 = (((ord($__astroCompiler_M[$t64])) | 32) !== 101);
if ($t65) { break 5; }
do {
$l1 = ($l10 + 4294967295) & 0xFFFFFFFF;
$t66 = $l1;
if ($t66) { break 1; }
$l7 = 0;
break 5;
} while (false);
do {
do {
$l2 = ($l8 + 1) & 0xFFFFFFFF;
$t67 = $l2; if ($t67 < 0 || $t67 + 1 > $__astroCompiler_N) __oob($t67);
$l12 = ord($__astroCompiler_M[$t67]);
$t68 = ($l12 + 4294967253) & 0xFFFFFFFF;
if ($t68 === 0) { break 1; } elseif ($t68 === 1) { break 2; } elseif ($t68 === 2) { break 1; } else { break 2; }
} while (false);
$l1 = ($l10 + 4294967294) & 0xFFFFFFFF;
$t69 = ($l1 === 0);
if ($t69) { break 3; }
$l2 = ($l8 + 2) & 0xFFFFFFFF;
} while (false);
$l8 = 0;
$l7 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t70 = $l2; if ($t70 < 0 || $t70 + 1 > $__astroCompiler_N) __oob($t70);
$l9 = (((ord($__astroCompiler_M[$t70])) + 4294967248) & 0xFFFFFFFF) & 255;
$t71 = ($l9 > 9);
if ($t71) { break 4; }
$l9 = ((__mul32($l7, 10)) + $l9) & 0xFFFFFFFF;
$l10 = (int)((__s32($l7) < __s32(65536)));
$l7 = ($l10) ? $l9 : $l7;
$l8 = ($l10) ? $l9 : $l8;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t72 = $l1;
if ($t72) { continue 1; }
break 4;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11770::f11770(0, $l7, $l2, 1265392);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = 0;
} while (false);
$l7 = (($l12 === 45)) ? ((0 - $l8) & 0xFFFFFFFF) : $l8;
} while (false);
$t73 = $l3 + 8; $t74 = ($l11 + $l7) & 0xFFFFFFFF; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255); $__astroCompiler_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroCompiler_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroCompiler_M[$t73 + 3] = chr(($t74 >> 24) & 255);
} while (false);
$t75 = ($l4 > 18);
if ($t75) { break 2; }
} while (false);
$l7 = (19 - $l4) & 0xFFFFFFFF;
$t76 = ($l7 === 0);
if ($t76) { break 1; }
__fill($__astroCompiler_M, ((((($l3 + 4) & 0xFFFFFFFF) + $l4) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, 0, $l7);
} while (false);
__copy($__astroCompiler_M, $l0, ($l3 + 4) & 0xFFFFFFFF, 780);
$__astroCompiler_G0 = ($l3 + 784) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
