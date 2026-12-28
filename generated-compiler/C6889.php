<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6889 {
public static function f6889($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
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
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = ((unpack('V', $__astroCompiler_M, $t0)[1]) + 1) & 0xFFFFFFFF;
$l5 = (($l4 >> (3 & 31)) + ((int)((($l4 & 7) !== 0)))) & 0xFFFFFFFF;
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l6 = unpack('V', $__astroCompiler_M, $t1)[1];
$l7 = $l6;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t2 = $l5;
if ($t2) { break 1; }
do {
do {
$t3 = ($l4 < 8);
if ($t3) { break 1; }
$t4 = $l6; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
$t5 = (($l6 + $l4) & 0xFFFFFFFF); $t6 = unpack('P', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
__st64($__astroCompiler_M, $t5, $t6);
break 2;
} while (false);
$t7 = ($l4 === 0);
if ($t7) { break 1; }
__copy($__astroCompiler_M, ($l6 + 8) & 0xFFFFFFFF, $l6, $l4);
} while (false);
$l8 = $l3 & 1;
$l9 = $l3 & 12;
$l10 = $l3 >> (2 & 31);
$l11 = $l3 & 3;
$t8 = $l2 + 20; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l12 = unpack('V', $__astroCompiler_M, $t8)[1];
$l5 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$l7 = $l5;
$t9 = ($l7 === $l4);
if ($t9) { break 1; }
$l5 = ($l7 + 1) & 0xFFFFFFFF;
$t10 = $l0; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l6 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = (($l6 + $l7) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = ((ord($__astroCompiler_M[$t11])) !== 128);
if ($t12) { continue 3; }
$l13 = ($l6 + (__mul32($l3, ($l7 ^ 4294967295)))) & 0xFFFFFFFF;
$l14 = ($l13 + $l9) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t13 = (__indirect($l12, 'I32,I32,I32->I64'))($l1, $l0, $l7);
$l19 = $t13;
$t14 = C6887::f6887($l0, $l19);
$l2 = $t14;
$t15 = $l0 + 4; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l6 = unpack('V', $__astroCompiler_M, $t15)[1];
$l15 = ($l19 & 0xFFFFFFFF);
$l16 = $l6 & $l15;
$t16 = ((((($l7 - $l16) & 0xFFFFFFFF) ^ (($l2 - $l16) & 0xFFFFFFFF)) & $l6) < 8);
if ($t16) { break 3; }
$t17 = $l0; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l16 = unpack('V', $__astroCompiler_M, $t17)[1];
$l17 = ($l16 + $l2) & 0xFFFFFFFF;
$t18 = $l17; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$l18 = ord($__astroCompiler_M[$t18]);
$l15 = $l15 >> (25 & 31);
$t19 = $l17; $t20 = $l15; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255);
$t21 = $l0; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = (((((unpack('V', $__astroCompiler_M, $t21)[1]) + ((($l2 + 4294967288) & 0xFFFFFFFF) & $l6)) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t23 = $l15; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255);
$l6 = ($l16 + (__mul32($l3, ($l2 ^ 4294967295)))) & 0xFFFFFFFF;
do {
$t24 = ($l18 !== 255);
if ($t24) { break 1; }
$t25 = $l0 + 4; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l2 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l0; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = (((unpack('V', $__astroCompiler_M, $t26)[1]) + $l7) & 0xFFFFFFFF); $t28 = 255; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255);
$t29 = $l0; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = (((((unpack('V', $__astroCompiler_M, $t29)[1]) + ($l2 & (($l7 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t31 = 255; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255);
$t32 = ($l3 === 0);
if ($t32) { continue 5; }
__copy($__astroCompiler_M, $l6, $l13, $l3);
continue 5;
} while (false);
C3381::f3381($l13, $l6, $l10);
$t33 = ($l11 === 0);
if ($t33) { continue 1; }
$l2 = ($l6 + $l9) & 0xFFFFFFFF;
$l6 = 0;
do {
$t34 = ($l11 === 1);
if ($t34) { break 1; }
$t35 = $l14; if ($t35 < 0 || $t35 + 2 > $__astroCompiler_N) __oob($t35);
$l6 = (ord($__astroCompiler_M[$t35]) | (ord($__astroCompiler_M[$t35 + 1]) << 8));
$t36 = $l2; if ($t36 < 0 || $t36 + 2 > $__astroCompiler_N) __oob($t36);
$t37 = $l14; $t38 = (ord($__astroCompiler_M[$t36]) | (ord($__astroCompiler_M[$t36 + 1]) << 8)); if ($t37 < 0 || $t37 + 2 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255);
$t39 = $l2; $t40 = $l6; if ($t39 < 0 || $t39 + 2 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255);
$l6 = 2;
$t41 = ($l8 === 0);
if ($t41) { continue 2; }
} while (false);
$l15 = ($l14 + $l6) & 0xFFFFFFFF;
$t42 = $l15; if ($t42 < 0 || $t42 + 1 > $__astroCompiler_N) __oob($t42);
$l16 = ord($__astroCompiler_M[$t42]);
$l6 = ($l2 + $l6) & 0xFFFFFFFF;
$t43 = $l6; if ($t43 < 0 || $t43 + 1 > $__astroCompiler_N) __oob($t43);
$t44 = $l15; $t45 = ord($__astroCompiler_M[$t43]); if ($t44 < 0 || $t44 + 1 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255);
$t46 = $l6; $t47 = $l16; if ($t46 < 0 || $t46 + 1 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t48 = $l0 + 4; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l7 = unpack('V', $__astroCompiler_M, $t48)[1];
$t49 = $l0 + 12; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$t50 = $l0 + 8; $t51 = (((($l7 < 8)) ? $l7 : (__mul32(((($l7 + 1) & 0xFFFFFFFF) >> (3 & 31)), 7))) - (unpack('V', $__astroCompiler_M, $t49)[1])) & 0xFFFFFFFF; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
return;
} while (false);
$t52 = $l0; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l2 = $l15 >> (25 & 31);
$t53 = (((unpack('V', $__astroCompiler_M, $t52)[1]) + $l7) & 0xFFFFFFFF); $t54 = $l2; if ($t53 < 0 || $t53 + 1 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255);
$t55 = $l0; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$t56 = (((((unpack('V', $__astroCompiler_M, $t55)[1]) + ($l6 & (($l7 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t57 = $l2; if ($t56 < 0 || $t56 + 1 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t58 = $l7; if ($t58 < 0 || $t58 + 8 > $__astroCompiler_N) __oob($t58);
$l19 = unpack('P', $__astroCompiler_M, $t58)[1];
$t59 = $l7; $t60 = __add64(((__shru64(($l19 ^ -1), 7)) & 72340172838076673), ($l19 | 9187201950435737471)); if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
__st64($__astroCompiler_M, $t59, $t60);
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
