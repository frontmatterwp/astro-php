<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3426 {
public static function f3426($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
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
$l6 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
$t0 = $l6 + 16; $t1 = $l3; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 12; $t3 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$l7 = ($l1 + 16) & 0xFFFFFFFF;
$t4 = C3417::f3417($l7, ($l6 + 12) & 0xFFFFFFFF);
$l14 = $t4;
$t5 = $l6 + 20; $t6 = ($l6 + 12) & 0xFFFFFFFF; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
C3403::f3403($l1, 1, $l7);
$t7 = $l6 + 28; $t8 = $l1; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l6 + 24; $t10 = ($l6 + 20) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$l8 = 0;
$t11 = $l6 + 36; $t12 = 0; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l1 + 4; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l9 = unpack('V', $__astroCompiler_M, $t13)[1];
$l10 = $l9 & (($l14 & 0xFFFFFFFF));
$t14 = $l6 + 32; $t15 = $l10; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$l15 = __shru64($l14, 25);
$l16 = __mul64($l15, 72340172838076673);
$t16 = $l1; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l7 = unpack('V', $__astroCompiler_M, $t16)[1];
$l11 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t17 = (($l7 + $l10) & 0xFFFFFFFF); if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
$l17 = unpack('P', $__astroCompiler_M, $t17)[1];
$t18 = $l6 + 40; $t19 = $l17; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
__st64($__astroCompiler_M, $t18, $t19);
$l14 = $l17 ^ $l16;
$l14 = (($l14 ^ -1) & (__add64($l14, -72340172838076673))) & -9187201950435737472;
do {
do {
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t20 = ($l14 === 0);
if ($t20) { break 2; }
$l12 = ((((((__ctz64($l14)) & 0xFFFFFFFF)) >> (3 & 31)) + $l10) & 0xFFFFFFFF) & $l9;
$t21 = C3419::f3419(($l6 + 24) & 0xFFFFFFFF, $l12);
$t22 = $t21;
if ($t22) { break 3; }
$l14 = (__add64($l14, -1)) & $l14;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t23 = ($l8 !== 1);
if ($t23) { break 2; }
break 3;
} while (false);
$l1 = ($l7 - (($l12 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l7 = ($l1 + 4294967288) & 0xFFFFFFFF;
$t24 = $l7; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
$l14 = unpack('P', $__astroCompiler_M, $t24)[1];
$t25 = (($l1 + 4294967292) & 0xFFFFFFFF); $t26 = $l5; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l7; $t28 = $l4; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l0 + 4; $t30 = $l14; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
__st64($__astroCompiler_M, $t29, $t30);
$l1 = 1;
break 6;
} while (false);
C943::f943($l6, $l1, ($l6 + 40) & 0xFFFFFFFF, ($l6 + 32) & 0xFFFFFFFF);
$t31 = $l6 + 4; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l13 = unpack('V', $__astroCompiler_M, $t31)[1];
$t32 = $l6; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = ((unpack('V', $__astroCompiler_M, $t32)[1]) === 1);
if ($t33) { break 1; }
$l8 = 0;
break 2;
} while (false);
$t34 = ((($l17 & ($l17 << (1 & 63))) & -9187201950435737472) !== 0);
if ($t34) { break 2; }
$l8 = 1;
} while (false);
$l11 = ($l11 + 8) & 0xFFFFFFFF;
$t35 = $l6 + 36; $t36 = $l11; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$l10 = (($l10 + $l11) & 0xFFFFFFFF) & $l9;
$t37 = $l6 + 32; $t38 = $l10; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
continue 2;
} while (false);
break;
}
$t39 = C942::f942($l1, $l13);
$l10 = $t39;
$l12 = ($l7 + $l10) & 0xFFFFFFFF;
$t40 = $l12; if ($t40 < 0 || $t40 + 1 > $__astroCompiler_N) __oob($t40);
$l8 = ord($__astroCompiler_M[$t40]);
$l11 = ($l15 & 0xFFFFFFFF);
$t41 = $l12; $t42 = $l11; if ($t41 < 0 || $t41 + 1 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255);
$t43 = (((($l7 + ((($l10 + 4294967288) & 0xFFFFFFFF) & $l9)) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t44 = $l11; if ($t43 < 0 || $t43 + 1 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255);
$t45 = $l1 + 12; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$t46 = $l1 + 12; $t47 = ((unpack('V', $__astroCompiler_M, $t45)[1]) + 1) & 0xFFFFFFFF; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l1 + 8; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$t49 = $l1 + 8; $t50 = ((unpack('V', $__astroCompiler_M, $t48)[1]) - ($l8 & 1)) & 0xFFFFFFFF; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$l1 = ($l7 - (($l10 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t51 = (($l1 + 4294967292) & 0xFFFFFFFF); $t52 = $l5; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroCompiler_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroCompiler_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = (($l1 + 4294967288) & 0xFFFFFFFF); $t54 = $l4; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255); $__astroCompiler_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroCompiler_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroCompiler_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = (($l1 + 4294967284) & 0xFFFFFFFF); $t56 = $l3; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = (($l1 + 4294967280) & 0xFFFFFFFF); $t58 = $l2; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$l1 = 0;
} while (false);
$t59 = $l0; $t60 = $l1; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$__astroCompiler_G0 = ($l6 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
