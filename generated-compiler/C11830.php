<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11830 {
public static function f11830($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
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
$l3 = 0;
$l8 = $l2;
$l9 = $l1;
do {
do {
do {
do {
do {
do {
do {
$t0 = ($l2 < 8);
if ($t0) { break 1; }
$l3 = 0;
$l9 = $l1;
$l8 = $l2;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t1 = $l9; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('P', $__astroCompiler_M, $t1)[1];
$t2 = __add64($l4, 5063812098665367110);
$l4 = __add64($l4, -3472328296227680304);
$t3 = (((int)(((($t2 | $l4) & -9187201950435737472) === 0))) === 0);
if ($t3) { break 3; }
$l4 = __add64((__mul64($l4, 10)), (__shru64($l4, 8)));
$l3 = __add64((__shru64((__add64((__mul64(((__shru64($l4, 16)) & 1095216660735), 42949672960001)), (__mul64(($l4 & 1095216660735), 4294967296000100)))), 32)), (__mul64($l3, 100000000)));
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l8 = ($l8 + 4294967288) & 0xFFFFFFFF;
$t4 = ($l8 > 7);
if ($t4) { continue 1; }
break;
}
} while (false);
$t5 = ($l8 === 0);
if ($t5) { break 2; }
} while (false);
$l10 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l11 = ($l9 + $l10) & 0xFFFFFFFF;
$t6 = $l11; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l12 = ord($__astroCompiler_M[$t6]);
$l13 = ($l12 + 4294967248) & 0xFFFFFFFF;
$t7 = (($l13 & 255) > 9);
if ($t7) { break 3; }
$l3 = __add64((__mul64($l3, 10)), ($l13 & 255));
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$t8 = ($l8 !== $l10);
if ($t8) { continue 1; }
break;
}
} while (false);
$t9 = ($l2 === 0);
if ($t9) { break 2; }
$l4 = 0;
$l12 = 1;
$l14 = 0;
$l10 = $l2;
$l5 = 0;
break 3;
} while (false);
$l14 = ($l8 - $l10) & 0xFFFFFFFF;
do {
do {
$t10 = (($l12 & 255) === 46);
if ($t10) { break 1; }
$l5 = 0;
$l12 = 0;
$l9 = $l14;
break 2;
} while (false);
$l11 = ((($l9 + $l10) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$l9 = (($l10 ^ 4294967295) + $l8) & 0xFFFFFFFF;
do {
do {
do {
do {
$t11 = (__s32($l14) < __s32(9));
if ($t11) { break 1; }
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t12 = $l11; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$l4 = unpack('P', $__astroCompiler_M, $t12)[1];
$t13 = __add64($l4, 5063812098665367110);
$l4 = __add64($l4, -3472328296227680304);
$t14 = (((int)(((($t13 | $l4) & -9187201950435737472) === 0))) === 0);
if ($t14) { break 3; }
$l4 = __add64((__mul64($l4, 10)), (__shru64($l4, 8)));
$l3 = __add64((__shru64((__add64((__mul64(((__shru64($l4, 16)) & 1095216660735), 42949672960001)), (__mul64(($l4 & 1095216660735), 4294967296000100)))), 32)), (__mul64($l3, 100000000)));
$l11 = ($l11 + 8) & 0xFFFFFFFF;
$l9 = ($l9 + 4294967288) & 0xFFFFFFFF;
$t15 = ($l9 > 7);
if ($t15) { continue 1; }
break;
}
} while (false);
$t16 = ($l9 === 0);
if ($t16) { break 2; }
} while (false);
$l13 = $l11;
$l11 = ($l13 + $l9) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t17 = $l13; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$l12 = ((ord($__astroCompiler_M[$t17])) + 4294967248) & 0xFFFFFFFF;
$t18 = (($l12 & 255) <= 9);
if ($t18) { break 1; }
$l11 = $l13;
break 4;
} while (false);
$l3 = __add64((__mul64($l3, 10)), ($l12 & 255));
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l9 = ($l9 + 4294967295) & 0xFFFFFFFF;
$t19 = $l9;
if ($t19) { continue 1; }
break;
}
} while (false);
$l9 = 0;
} while (false);
$l12 = (($l10 ^ 4294967295) + (($l8 - $l9) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l5 = __s32((((((($l9 - $l8) & 0xFFFFFFFF) + $l10) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF));
} while (false);
$l13 = 2;
$l10 = ((($l12 + (($l2 - $l8) & 0xFFFFFFFF)) & 0xFFFFFFFF) + $l10) & 0xFFFFFFFF;
$t20 = ($l10 === 0);
if ($t20) { break 3; }
$l4 = 0;
do {
$t21 = $l9;
if ($t21) { break 1; }
$l12 = 1;
break 3;
} while (false);
do {
$t22 = $l11; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$t23 = (((ord($__astroCompiler_M[$t22])) | 32) === 101);
if ($t23) { break 1; }
$l12 = 0;
break 3;
} while (false);
$l12 = ($l9 + 4294967295) & 0xFFFFFFFF;
$t24 = ($l12 === 0);
if ($t24) { break 3; }
$l8 = ($l11 + 1) & 0xFFFFFFFF;
$t25 = $l11 + 1; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$l15 = ord($__astroCompiler_M[$t25]);
$l16 = $l15;
do {
do {
$t26 = ($l15 + 4294967253) & 0xFFFFFFFF;
if ($t26 === 0) { break 1; } elseif ($t26 === 1) { break 2; } elseif ($t26 === 2) { break 1; } else { break 2; }
} while (false);
$l12 = ($l9 + 4294967294) & 0xFFFFFFFF;
$t27 = ($l12 === 0);
if ($t27) { break 4; }
$l8 = ($l11 + 2) & 0xFFFFFFFF;
$t28 = $l11 + 2; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$l16 = ord($__astroCompiler_M[$t28]);
} while (false);
$t29 = (((($l16 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t29) { break 3; }
$l6 = 0;
$l4 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t30 = $l8; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$l9 = ((ord($__astroCompiler_M[$t30])) + 4294967248) & 0xFFFFFFFF;
$t31 = (($l9 & 255) > 9);
if ($t31) { break 2; }
$l7 = __add64((__mul64($l4, 10)), ($l9 & 255));
$l9 = (int)(($l4 < 65536));
$l4 = ($l9) ? $l7 : $l4;
$l6 = ($l9) ? $l7 : $l6;
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$l12 = ($l12 + 4294967295) & 0xFFFFFFFF;
$t32 = $l12;
if ($t32) { continue 1; }
break;
}
$l12 = 0;
} while (false);
$l4 = (($l15 === 45)) ? (__sub64(0, $l6)) : $l6;
$l5 = __add64($l4, $l5);
$l12 = (int)(($l12 === 0));
break 2;
} while (false);
$t33 = $l0 + 17; $t34 = 2; if ($t33 < 0 || $t33 + 1 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255);
return;
} while (false);
do {
do {
$t35 = (__s32($l10) >= __s32(20));
if ($t35) { break 1; }
$l13 = 0;
break 2;
} while (false);
do {
do {
do {
$t36 = ($l2 === 0);
if ($t36) { break 1; }
$l8 = ($l10 + 4294967277) & 0xFFFFFFFF;
$l13 = $l2;
$l9 = $l1;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t37 = $l9; if ($t37 < 0 || $t37 + 1 > $__astroCompiler_N) __oob($t37);
$l10 = ord($__astroCompiler_M[$t37]);
$t38 = ($l10 + 4294967250) & 0xFFFFFFFF;
if ($t38 === 0) { break 1; } elseif ($t38 === 1) { break 3; } elseif ($t38 === 2) { break 1; } else { break 3; }
} while (false);
$l11 = ($l10 + 4294967249) & 0xFFFFFFFF;
$l8 = ($l8 - ((($l11 > $l10)) ? 0 : $l11)) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l13 = ($l13 + 4294967295) & 0xFFFFFFFF;
$t39 = $l13;
if ($t39) { continue 1; }
break;
}
} while (false);
do {
$t40 = (__s32($l8) >= __s32(1));
if ($t40) { break 1; }
$l13 = 0;
break 5;
} while (false);
$l9 = (0 - $l2) & 0xFFFFFFFF;
$l3 = 0;
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l10 = $l9;
$t41 = $l1; if ($t41 < 0 || $t41 + 1 > $__astroCompiler_N) __oob($t41);
$l8 = ((ord($__astroCompiler_M[$t41])) + 4294967248) & 0xFFFFFFFF;
$t42 = (($l8 & 255) > 9);
if ($t42) { break 2; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l9 = ($l10 + 1) & 0xFFFFFFFF;
do {
$l3 = __add64((__mul64($l3, 10)), ($l8 & 255));
$t43 = __ltu64(999999999999999999, $l3);
if ($t43) { break 1; }
$t44 = $l9;
if ($t44) { continue 2; }
} while (false);
break;
}
$t45 = __ltu64(999999999999999999, $l3);
if ($t45) { break 4; }
$t46 = ($l10 === 4294967295);
if ($t46) { break 3; }
$l9 = (0 - $l9) & 0xFFFFFFFF;
break 2;
} while (false);
$l9 = (0 - $l10) & 0xFFFFFFFF;
} while (false);
do {
$l11 = ($l9 + 4294967295) & 0xFFFFFFFF;
$t47 = $l11;
if ($t47) { break 1; }
$l9 = (0 - $l11) & 0xFFFFFFFF;
break 4;
} while (false);
$l10 = ($l1 + 1) & 0xFFFFFFFF;
$l9 = $l11;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t48 = $l10; if ($t48 < 0 || $t48 + 1 > $__astroCompiler_N) __oob($t48);
$l8 = ((ord($__astroCompiler_M[$t48])) + 4294967248) & 0xFFFFFFFF;
$t49 = (($l8 & 255) <= 9);
if ($t49) { break 1; }
$l9 = ($l9 - $l11) & 0xFFFFFFFF;
break 5;
} while (false);
$l13 = ($l9 + 4294967295) & 0xFFFFFFFF;
do {
$l3 = __add64((__mul64($l3, 10)), ($l8 & 255));
$t50 = __ltu64(999999999999999999, $l3);
if ($t50) { break 1; }
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l8 = (int)(($l9 !== 1));
$l9 = $l13;
$t51 = $l8;
if ($t51) { continue 2; }
} while (false);
break;
}
$l9 = ($l13 - $l11) & 0xFFFFFFFF;
break 3;
} while (false);
C11770::f11770(1, 0, 0, 1266864);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = (0 - (($l14 + $l9) & 0xFFFFFFFF)) & 0xFFFFFFFF;
} while (false);
$l5 = __add64($l4, (__s32($l9)));
$l13 = 1;
} while (false);
do {
$t52 = $l12;
if ($t52) { break 1; }
$t53 = $l0 + 17; $t54 = 2; if ($t53 < 0 || $t53 + 1 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255);
return;
} while (false);
$t55 = $l0 + 16; $t56 = 0; if ($t55 < 0 || $t55 + 1 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255);
$t57 = $l0 + 8; $t58 = $l3; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
__st64($__astroCompiler_M, $t57, $t58);
$t59 = $l0; $t60 = $l5; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
__st64($__astroCompiler_M, $t59, $t60);
} while (false);
$t61 = $l0 + 17; $t62 = $l13; if ($t61 < 0 || $t61 + 1 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
