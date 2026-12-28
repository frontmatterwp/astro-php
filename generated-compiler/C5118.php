<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5118 {
public static function f5118($l0, $l1, $l2, $l3, $l4) {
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
$l5 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$t0 = $l5 + 16; $t1 = $l3; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l5 + 12; $t3 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$l3 = ($l1 + 16) & 0xFFFFFFFF;
$t4 = C5106::f5106($l3, ($l5 + 12) & 0xFFFFFFFF);
$l11 = $t4;
$t5 = $l5 + 20; $t6 = ($l5 + 12) & 0xFFFFFFFF; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
C5085::f5085($l1, 1, $l3);
$t7 = $l5 + 28; $t8 = $l1; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l5 + 24; $t10 = ($l5 + 20) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$l6 = 0;
$t11 = $l5 + 36; $t12 = 0; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l1 + 4; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l7 = unpack('V', $__astroCompiler_M, $t13)[1];
$l2 = $l7 & (($l11 & 0xFFFFFFFF));
$t14 = $l5 + 32; $t15 = $l2; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$l12 = __shru64($l11, 25);
$l13 = __mul64($l12, 72340172838076673);
$t16 = $l1; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l3 = unpack('V', $__astroCompiler_M, $t16)[1];
$l8 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t17 = (($l3 + $l2) & 0xFFFFFFFF); if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
$l14 = unpack('P', $__astroCompiler_M, $t17)[1];
$t18 = $l5 + 40; $t19 = $l14; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
__st64($__astroCompiler_M, $t18, $t19);
$l11 = $l14 ^ $l13;
$l11 = (($l11 ^ -1) & (__add64($l11, -72340172838076673))) & -9187201950435737472;
do {
do {
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t20 = ($l11 === 0);
if ($t20) { break 2; }
$l9 = ((((((__ctz64($l11)) & 0xFFFFFFFF)) >> (3 & 31)) + $l2) & 0xFFFFFFFF) & $l7;
$t21 = C5108::f5108(($l5 + 24) & 0xFFFFFFFF, $l9);
$t22 = $t21;
if ($t22) { break 3; }
$l11 = (__add64($l11, -1)) & $l11;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t23 = ($l6 !== 1);
if ($t23) { break 2; }
break 3;
} while (false);
$l1 = ((($l3 + (__mul32(((0 - $l9) & 0xFFFFFFFF), 12))) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$t24 = $l1; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l3 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = $l1; $t26 = $l4; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
C4721::f4721(($l5 + 12) & 0xFFFFFFFF);
$l1 = 1;
break 6;
} while (false);
C943::f943($l5, $l1, ($l5 + 40) & 0xFFFFFFFF, ($l5 + 32) & 0xFFFFFFFF);
$t27 = $l5 + 4; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l10 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = $l5; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$t29 = ((unpack('V', $__astroCompiler_M, $t28)[1]) === 1);
if ($t29) { break 1; }
$l6 = 0;
break 2;
} while (false);
$t30 = ((($l14 & ($l14 << (1 & 63))) & -9187201950435737472) !== 0);
if ($t30) { break 2; }
$l6 = 1;
} while (false);
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$t31 = $l5 + 36; $t32 = $l8; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$l2 = (($l2 + $l8) & 0xFFFFFFFF) & $l7;
$t33 = $l5 + 32; $t34 = $l2; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
continue 2;
} while (false);
break;
}
$t35 = C942::f942($l1, $l10);
$l2 = $t35;
$l9 = ($l3 + $l2) & 0xFFFFFFFF;
$t36 = $l9; if ($t36 < 0 || $t36 + 1 > $__astroCompiler_N) __oob($t36);
$l6 = ord($__astroCompiler_M[$t36]);
$t37 = $l5 + 12; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
$l11 = unpack('P', $__astroCompiler_M, $t37)[1];
$l8 = ($l12 & 0xFFFFFFFF);
$t38 = $l9; $t39 = $l8; if ($t38 < 0 || $t38 + 1 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255);
$t40 = (((($l3 + ((($l2 + 4294967288) & 0xFFFFFFFF) & $l7)) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t41 = $l8; if ($t40 < 0 || $t40 + 1 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255);
$t42 = $l1 + 8; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = $l1 + 8; $t44 = ((unpack('V', $__astroCompiler_M, $t42)[1]) - ($l6 & 1)) & 0xFFFFFFFF; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l1 + 12; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$t46 = $l1 + 12; $t47 = ((unpack('V', $__astroCompiler_M, $t45)[1]) + 1) & 0xFFFFFFFF; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$l1 = 0;
$l3 = ($l3 + (__mul32(((0 - $l2) & 0xFFFFFFFF), 12))) & 0xFFFFFFFF;
$t48 = (($l3 + 4294967292) & 0xFFFFFFFF); $t49 = $l4; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = (($l3 + 4294967284) & 0xFFFFFFFF); $t51 = $l11; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
__st64($__astroCompiler_M, $t50, $t51);
} while (false);
$t52 = $l0 + 4; $t53 = $l3; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l0; $t55 = $l1; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$__astroCompiler_G0 = ($l5 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
