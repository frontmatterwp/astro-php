<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C593 {
public static function f593($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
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
do {
$t0 = ($l3 < $l1);
if ($t0) { break 1; }
$t1 = ($l4 >= $l1);
if ($t1) { break 1; }
$l7 = ($l2 + (__mul32($l1, 12))) & 0xFFFFFFFF;
$l8 = ($l0 + (__mul32($l4, 12))) & 0xFFFFFFFF;
$l9 = 0;
$l10 = $l0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l3 = ($l4 + 4294967293) & 0xFFFFFFFF;
$l11 = ($l0 + (__mul32(((($l3 > $l4)) ? 0 : $l3), 12))) & 0xFFFFFFFF;
$l12 = ($l7 + 4294967284) & 0xFFFFFFFF;
$l13 = 0;
$l14 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l3 = ($l10 + $l14) & 0xFFFFFFFF;
$t2 = ($l3 >= $l11);
if ($t2) { break 2; }
$l15 = ($l7 + $l13) & 0xFFFFFFFF;
$t3 = $l8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l16 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l3; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l17 = (int)(($l16 >= (unpack('V', $__astroCompiler_M, $t4)[1])));
$l18 = ((($l17) ? $l2 : (($l15 + 4294967284) & 0xFFFFFFFF)) + (__mul32($l9, 12))) & 0xFFFFFFFF;
$t5 = $l3 + 8; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l18 + 8; $t7 = unpack('V', $__astroCompiler_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l3; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$t9 = $l18; $t10 = unpack('P', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
$l18 = ($l3 + 12) & 0xFFFFFFFF;
$t11 = $l18; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l19 = (int)(($l16 >= (unpack('V', $__astroCompiler_M, $t11)[1])));
$l9 = ($l9 + $l17) & 0xFFFFFFFF;
$l17 = ((($l19) ? $l2 : (($l15 + 4294967272) & 0xFFFFFFFF)) + (__mul32($l9, 12))) & 0xFFFFFFFF;
$t12 = (($l3 + 20) & 0xFFFFFFFF); if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = $l17 + 8; $t14 = unpack('V', $__astroCompiler_M, $t12)[1]; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l18; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
$t16 = $l17; $t17 = unpack('P', $__astroCompiler_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
__st64($__astroCompiler_M, $t16, $t17);
$l17 = ($l3 + 24) & 0xFFFFFFFF;
$t18 = $l17; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l18 = (int)(($l16 >= (unpack('V', $__astroCompiler_M, $t18)[1])));
$l9 = ($l9 + $l19) & 0xFFFFFFFF;
$l19 = ((($l18) ? $l2 : (($l15 + 4294967260) & 0xFFFFFFFF)) + (__mul32($l9, 12))) & 0xFFFFFFFF;
$t19 = (($l3 + 32) & 0xFFFFFFFF); if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = $l19 + 8; $t21 = unpack('V', $__astroCompiler_M, $t19)[1]; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l17; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
$t23 = $l19; $t24 = unpack('P', $__astroCompiler_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
__st64($__astroCompiler_M, $t23, $t24);
$t25 = ($l15 + 4294967248) & 0xFFFFFFFF;
$l15 = ($l3 + 36) & 0xFFFFFFFF;
$t26 = $l15; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l16 = (int)(($l16 >= (unpack('V', $__astroCompiler_M, $t26)[1])));
$l9 = ($l9 + $l18) & 0xFFFFFFFF;
$l17 = ((($l16) ? $l2 : $t25) + (__mul32($l9, 12))) & 0xFFFFFFFF;
$t27 = (($l3 + 44) & 0xFFFFFFFF); if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = $l17 + 8; $t29 = unpack('V', $__astroCompiler_M, $t27)[1]; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l15; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
$t31 = $l17; $t32 = unpack('P', $__astroCompiler_M, $t30)[1]; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
__st64($__astroCompiler_M, $t31, $t32);
$l9 = ($l9 + $l16) & 0xFFFFFFFF;
$l12 = ($l12 + 4294967248) & 0xFFFFFFFF;
$l13 = ($l13 + 4294967248) & 0xFFFFFFFF;
$l14 = ($l14 + 48) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l14 = ($l0 + (__mul32($l4, 12))) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t33 = ($l3 < $l14);
if ($t33) { break 1; }
do {
$t34 = ($l4 === $l1);
if ($t34) { break 1; }
$l15 = ((($l5) ? $l2 : $l12) + (__mul32($l9, 12))) & 0xFFFFFFFF;
$t35 = $l3 + 8; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$t36 = $l15 + 8; $t37 = unpack('V', $__astroCompiler_M, $t35)[1]; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l3; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
$t39 = $l15; $t40 = unpack('P', $__astroCompiler_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
__st64($__astroCompiler_M, $t39, $t40);
$l10 = ($l3 + 12) & 0xFFFFFFFF;
$l9 = ($l9 + $l5) & 0xFFFFFFFF;
$l7 = $l12;
$l4 = $l1;
continue 5;
} while (false);
do {
$l3 = __mul32($l9, 12);
$t41 = ($l3 === 0);
if ($t41) { break 1; }
__copy($__astroCompiler_M, $l0, $l2, $l3);
} while (false);
$l3 = ($l0 + $l3) & 0xFFFFFFFF;
$l12 = ((((__mul32($l1, 12)) + $l2) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t42 = ($l9 === $l1);
if ($t42) { break 4; }
$t43 = $l12 + 8; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$t44 = $l3 + 8; $t45 = unpack('V', $__astroCompiler_M, $t43)[1]; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l12; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
$t47 = $l3; $t48 = unpack('P', $__astroCompiler_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
__st64($__astroCompiler_M, $t47, $t48);
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l3 = ($l3 + 12) & 0xFFFFFFFF;
$l12 = ($l12 + 4294967284) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t49 = $l8; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$t50 = $l3; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l15 = (int)(((unpack('V', $__astroCompiler_M, $t49)[1]) >= (unpack('V', $__astroCompiler_M, $t50)[1])));
$l16 = ((($l15) ? $l2 : $l12) + (__mul32($l9, 12))) & 0xFFFFFFFF;
$t51 = $l3 + 8; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$t52 = $l16 + 8; $t53 = unpack('V', $__astroCompiler_M, $t51)[1]; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l3; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
$t55 = $l16; $t56 = unpack('P', $__astroCompiler_M, $t54)[1]; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
__st64($__astroCompiler_M, $t55, $t56);
$l12 = ($l12 + 4294967284) & 0xFFFFFFFF;
$l3 = ($l3 + 12) & 0xFFFFFFFF;
$l9 = ($l9 + $l15) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
break;
}
$s0 = $l9;
return $s0;
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
