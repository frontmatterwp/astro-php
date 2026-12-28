<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3584 {
public static function f3584($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l6 = ($__astroCompiler_G0 - 128) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
$l7 = 0;
$t0 = $l6 + 40; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 32; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
__st64($__astroCompiler_M, $t2, $t3);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l6 + 44; $t6 = unpack('V', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
do {
do {
$t7 = $l1 + 296; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$l8 = ord($__astroCompiler_M[$t7]);
$t8 = (($l2 & 255) === $l8);
if ($t8) { break 1; }
$t9 = ($l8 < 2);
if ($t9) { break 1; }
$t10 = $l1 + 312; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = ((unpack('V', $__astroCompiler_M, $t10)[1]) === 0);
if ($t11) { break 2; }
} while (false);
$t12 = $l6 + 40; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$t13 = $l0 + 8; $t14 = unpack('P', $__astroCompiler_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
$t15 = $l6 + 32; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
$t16 = $l0; $t17 = unpack('P', $__astroCompiler_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
__st64($__astroCompiler_M, $t16, $t17);
$l1 = 16;
break 2;
} while (false);
C3585::f3585(($l6 + 48) & 0xFFFFFFFF, $l1);
C3586::f3586(($l6 + 32) & 0xFFFFFFFF, ($l6 + 48) & 0xFFFFFFFF);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$l8 = $l2 & 255;
$t18 = $l1 + 296; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
$l9 = ((unpack('P', $__astroCompiler_M, $t18)[1]) & 0xFFFFFFFF);
$l7 = $l9 & 255;
$t19 = ($l8 === $l7);
if ($t19) { break 1; }
$t20 = ($l7 < 2);
if ($t20) { break 1; }
$t21 = $l1 + 312; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = ((unpack('V', $__astroCompiler_M, $t21)[1]) === 0);
if ($t22) { break 2; }
} while (false);
$t23 = $l6 + 40; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
$t24 = $l0 + 8; $t25 = unpack('P', $__astroCompiler_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
$t26 = $l6 + 32; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
$t27 = $l0; $t28 = unpack('P', $__astroCompiler_M, $t26)[1]; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
__st64($__astroCompiler_M, $t27, $t28);
break 3;
} while (false);
do {
$t29 = (($l3 & 255) === $l7);
if ($t29) { break 1; }
C3562::f3562(($l6 + 24) & 0xFFFFFFFF, $l2);
C3562::f3562(($l6 + 16) & 0xFFFFFFFF, $l3);
C3562::f3562(($l6 + 8) & 0xFFFFFFFF, $l9);
$t30 = $l6 + 24; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = $l6 + 28; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = $l6 + 16; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = $l6 + 20; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$t34 = $l6 + 8; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = $l6 + 12; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$t36 = $l1 + 288; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
$l10 = unpack('P', $__astroCompiler_M, $t36)[1];
$t37 = C3563::f3563(unpack('V', $__astroCompiler_M, $t30)[1], unpack('V', $__astroCompiler_M, $t31)[1], unpack('V', $__astroCompiler_M, $t32)[1], unpack('V', $__astroCompiler_M, $t33)[1], unpack('V', $__astroCompiler_M, $t34)[1], unpack('V', $__astroCompiler_M, $t35)[1], ($l10 & 0xFFFFFFFF), ((__shru64($l10, 32)) & 0xFFFFFFFF), $l4, $l5);
C3536::f3536($l1, $t37);
$t38 = $l6 + 40; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
$t39 = $l0 + 8; $t40 = unpack('P', $__astroCompiler_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
__st64($__astroCompiler_M, $t39, $t40);
$t41 = $l6 + 32; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
$t42 = $l0; $t43 = unpack('P', $__astroCompiler_M, $t41)[1]; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
__st64($__astroCompiler_M, $t42, $t43);
break 3;
} while (false);
C3564::f3564($l1, $l3);
do {
$t44 = $l1 + 296; if ($t44 < 0 || $t44 + 1 > $__astroCompiler_N) __oob($t44);
$t45 = ($l8 === (ord($__astroCompiler_M[$t44])));
if ($t45) { break 1; }
C3585::f3585(($l6 + 48) & 0xFFFFFFFF, $l1);
C3586::f3586(($l6 + 32) & 0xFFFFFFFF, ($l6 + 48) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
$t46 = $l6 + 32; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
$t47 = $l0; $t48 = unpack('P', $__astroCompiler_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
__st64($__astroCompiler_M, $t47, $t48);
$t49 = $l6 + 40; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
$t50 = $l0 + 8; $t51 = unpack('P', $__astroCompiler_M, $t49)[1]; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
__st64($__astroCompiler_M, $t50, $t51);
$t52 = $l0 + 16; $t53 = 1; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l1 + 548; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l7 = ((unpack('V', $__astroCompiler_M, $t54)[1]) + 4294967295) & 0xFFFFFFFF;
$l1 = 20;
break 2;
} while (false);
$l7 = 0;
$l1 = 16;
} while (false);
$t55 = (($l0 + $l1) & 0xFFFFFFFF); $t56 = $l7; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$__astroCompiler_G0 = ($l6 + 128) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
