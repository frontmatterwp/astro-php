<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6156 {
public static function f6156($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l2 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$t0 = $l3 + 8; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3; $t3 = 0; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
__st64($__astroCompiler_M, $t2, $t3);
do {
$t4 = (($l1 & 64) === 0);
if ($t4) { break 1; }
$l2 = 1;
$t5 = $l3 + 8; $t6 = 1; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l3; $t8 = 100; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255);
} while (false);
do {
$t9 = (($l1 & 1) === 0);
if ($t9) { break 1; }
$t10 = ($l3 | $l2); $t11 = 103; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t12 = $l3 + 8; $t13 = $l2; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
} while (false);
do {
$t14 = (($l1 & 2) === 0);
if ($t14) { break 1; }
$t15 = ($l3 | $l2); $t16 = 105; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255);
$t17 = $l3 + 8; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l2 = ((unpack('V', $__astroCompiler_M, $t17)[1]) + 1) & 0xFFFFFFFF;
$t18 = $l3 + 8; $t19 = $l2; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
} while (false);
do {
$t20 = (($l1 & 4) === 0);
if ($t20) { break 1; }
$t21 = (($l3 + $l2) & 0xFFFFFFFF); $t22 = 109; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255);
$t23 = $l3 + 8; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l2 = ((unpack('V', $__astroCompiler_M, $t23)[1]) + 1) & 0xFFFFFFFF;
$t24 = $l3 + 8; $t25 = $l2; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
} while (false);
do {
$t26 = (($l1 & 8) === 0);
if ($t26) { break 1; }
$t27 = (($l3 + $l2) & 0xFFFFFFFF); $t28 = 115; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255);
$t29 = $l3 + 8; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l2 = ((unpack('V', $__astroCompiler_M, $t29)[1]) + 1) & 0xFFFFFFFF;
$t30 = $l3 + 8; $t31 = $l2; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
} while (false);
do {
$t32 = (($l1 & 16) === 0);
if ($t32) { break 1; }
$t33 = (($l3 + $l2) & 0xFFFFFFFF); $t34 = 117; if ($t33 < 0 || $t33 + 1 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255);
$t35 = $l3 + 8; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l2 = ((unpack('V', $__astroCompiler_M, $t35)[1]) + 1) & 0xFFFFFFFF;
$t36 = $l3 + 8; $t37 = $l2; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
} while (false);
do {
$t38 = (__s32((__s8_32($l1 & 255))) > __s32(4294967295));
if ($t38) { break 1; }
$t39 = (($l3 + $l2) & 0xFFFFFFFF); $t40 = 118; if ($t39 < 0 || $t39 + 1 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255);
$t41 = $l3 + 8; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l2 = ((unpack('V', $__astroCompiler_M, $t41)[1]) + 1) & 0xFFFFFFFF;
$t42 = $l3 + 8; $t43 = $l2; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
} while (false);
do {
$t44 = (($l1 & 32) === 0);
if ($t44) { break 1; }
$t45 = (($l3 + $l2) & 0xFFFFFFFF); $t46 = 121; if ($t45 < 0 || $t45 + 1 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255);
$t47 = $l3 + 8; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$t48 = $l3 + 8; $t49 = ((unpack('V', $__astroCompiler_M, $t47)[1]) + 1) & 0xFFFFFFFF; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
} while (false);
$t50 = $l3 + 8; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$t51 = $l0 + 8; $t52 = unpack('V', $__astroCompiler_M, $t50)[1]; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroCompiler_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroCompiler_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l3; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
$t54 = $l0; $t55 = unpack('P', $__astroCompiler_M, $t53)[1]; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
__st64($__astroCompiler_M, $t54, $t55);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
