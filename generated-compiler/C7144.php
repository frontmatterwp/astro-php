<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7144 {
public static function f7144($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$l4 = 1;
do {
do {
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ($l2 < (unpack('V', $__astroCompiler_M, $t1)[1]));
if ($t2) { break 1; }
$l5 = (($l2 > 16)) ? $l2 : 16;
do {
do {
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l6 === 3640655871);
if ($t4) { break 1; }
$t5 = ($l2 <= 16777214);
if ($t5) { break 2; }
break 5;
} while (false);
$t6 = ($l2 <= 16777214);
if ($t6) { break 2; }
$l2 = 0;
do {
$t7 = $l1; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l7 = ((unpack('V', $__astroCompiler_M, $t7)[1]) + 4294967292) & 0xFFFFFFFF;
$t8 = $l7; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l6 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = C7139::f7139(($l6 ^ 4294967295) >> (31 & 31), $l6, 1194864);
$l6 = $t9;
$t10 = ($l6 > 2147483640);
if ($t10) { break 1; }
$l2 = 4;
$t11 = $l3 + 28; $t12 = 4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l3 + 24; $t14 = ($l6 + 4) & 0xFFFFFFFF; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
} while (false);
$t15 = $l3 + 20; $t16 = $l2; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
C7140::f7140(($l3 + 8) & 0xFFFFFFFF, ($l3 + 20) & 0xFFFFFFFF, 1194892);
$t17 = $l3 + 8; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l2 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = $l3 + 12; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l8 = unpack('V', $__astroCompiler_M, $t18)[1];
$l6 = 0;
do {
$t19 = C7139::f7139(($l5 ^ 4294967295) >> (31 & 31), $l5, 1194864);
$l9 = $t19;
$t20 = ($l9 > 2147483640);
if ($t20) { break 1; }
$l6 = 4;
$t21 = $l3 + 28; $t22 = 4; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l3 + 24; $t24 = ($l9 + 4) & 0xFFFFFFFF; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
} while (false);
$t25 = $l3 + 20; $t26 = $l6; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
C7140::f7140(($l3 + 8) & 0xFFFFFFFF, ($l3 + 20) & 0xFFFFFFFF, 1194892);
$t27 = $l3 + 8; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l6 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = $l3 + 12; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l6 = (((($l6 + (unpack('V', $__astroCompiler_M, $t28)[1])) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF) & ((0 - $l6) & 0xFFFFFFFF);
$t29 = ($l6 < $l5);
if ($t29) { break 2; }
$t30 = C71::f71($l7, (((($l2 + $l8) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF) & ((0 - $l2) & 0xFFFFFFFF), $l2, $l6);
$l2 = $t30;
$t31 = ($l2 === 0);
if ($t31) { break 2; }
$t32 = $l2; $t33 = $l5; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
break 3;
} while (false);
$l4 = 0;
$l2 = $l6 & 16777215;
$t34 = ($l2 === $l5);
if ($t34) { break 3; }
$l4 = 0;
do {
$t35 = C7139::f7139(1, $l2, 1194908);
$l2 = $t35;
$t36 = (__s32($l2) < __s32(0));
if ($t36) { break 1; }
$t37 = $l3 + 28; $t38 = 0; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l3 + 24; $t40 = $l2; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$l4 = 1;
} while (false);
$t41 = $l3 + 20; $t42 = $l4; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
C7140::f7140(($l3 + 8) & 0xFFFFFFFF, ($l3 + 20) & 0xFFFFFFFF, 1194924);
$t43 = $l3 + 8; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l6 = unpack('V', $__astroCompiler_M, $t43)[1];
$t44 = $l3 + 12; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l7 = unpack('V', $__astroCompiler_M, $t44)[1];
$l2 = 0;
do {
$t45 = C7139::f7139(1, $l5, 1194908);
$l4 = $t45;
$t46 = (__s32($l4) < __s32(0));
if ($t46) { break 1; }
$t47 = $l3 + 28; $t48 = 0; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l3 + 24; $t50 = $l4; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$l2 = 1;
} while (false);
$t51 = $l3 + 20; $t52 = $l2; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroCompiler_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroCompiler_M[$t51 + 3] = chr(($t52 >> 24) & 255);
C7140::f7140(($l3 + 8) & 0xFFFFFFFF, ($l3 + 20) & 0xFFFFFFFF, 1194924);
$l4 = 1;
$t53 = $l3 + 8; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l2 = unpack('V', $__astroCompiler_M, $t53)[1];
$t54 = $l3 + 12; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l2 = (((($l2 + (unpack('V', $__astroCompiler_M, $t54)[1])) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF) & ((0 - $l2) & 0xFFFFFFFF);
$t55 = ($l2 < $l5);
if ($t55) { break 1; }
$t56 = $l1; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$t57 = C71::f71(unpack('V', $__astroCompiler_M, $t56)[1], (((($l6 + $l7) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF) & ((0 - $l6) & 0xFFFFFFFF), $l6, $l2);
$l2 = $t57;
$t58 = $l2;
if ($t58) { break 2; }
} while (false);
break 2;
} while (false);
$t59 = $l1 + 8; $t60 = ((($l5 < 16777215)) ? $l5 : 16777215) | 3623878656; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l1; $t62 = $l2; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$l4 = 0;
} while (false);
$t63 = $l0 + 4; $t64 = $l5; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255); $__astroCompiler_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroCompiler_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroCompiler_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l0; $t66 = $l4; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255); $__astroCompiler_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroCompiler_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroCompiler_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
