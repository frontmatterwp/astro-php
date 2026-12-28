<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6073 {
public static function f6073($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l3 + 8; $t2 = unpack('V', $__astroCompiler_M, $t0)[1]; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroCompiler_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroCompiler_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l1; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$l10 = unpack('P', $__astroCompiler_M, $t3)[1];
$t4 = $l3; $t5 = $l10; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
$t6 = $l2 + 8; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l3 + 24; $t8 = unpack('V', $__astroCompiler_M, $t6)[1]; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l2; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$t10 = $l3 + 16; $t11 = unpack('P', $__astroCompiler_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
do {
do {
$t12 = ((($l10 & 0xFFFFFFFF)) === 4294967295);
if ($t12) { break 1; }
$t13 = $l3 + 8; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l4 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l3 + 4; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l5 = unpack('V', $__astroCompiler_M, $t14)[1];
break 2;
} while (false);
$l4 = 1;
do {
$t15 = $l3 + 4; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = ((unpack('V', $__astroCompiler_M, $t15)[1]) === 1);
if ($t16) { break 1; }
$l5 = 4;
$l4 = 0;
break 2;
} while (false);
$l5 = ($l3 + 8) & 0xFFFFFFFF;
} while (false);
$t17 = $l1 + 12; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$l6 = ord($__astroCompiler_M[$t17]);
$t18 = $l2 + 12; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$l7 = ord($__astroCompiler_M[$t18]);
do {
do {
do {
do {
do {
do {
$t19 = $l3 + 16; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = ((unpack('V', $__astroCompiler_M, $t19)[1]) === 4294967295);
if ($t20) { break 1; }
$t21 = $l3 + 24; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l8 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = $l3 + 20; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l9 = unpack('V', $__astroCompiler_M, $t22)[1];
break 2;
} while (false);
$l8 = 1;
$t23 = $l3 + 20; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = ((unpack('V', $__astroCompiler_M, $t23)[1]) !== 1);
if ($t24) { break 2; }
$l9 = ($l3 + 24) & 0xFFFFFFFF;
} while (false);
$t25 = ($l4 === 0);
if ($t25) { break 1; }
$t26 = $l8;
if ($t26) { break 2; }
} while (false);
$t27 = 0 + 1154780; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = $l3 + 40; $t29 = unpack('V', $__astroCompiler_M, $t27)[1]; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = 0 + 1154772; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
$t31 = $l3 + 32; $t32 = unpack('P', $__astroCompiler_M, $t30)[1]; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
__st64($__astroCompiler_M, $t31, $t32);
break 2;
} while (false);
do {
$t33 = ($l8 === 1);
if ($t33) { break 1; }
do {
$t34 = ($l4 !== 1);
if ($t34) { break 1; }
$t35 = $l5; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l4 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = $l2 + 8; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = $l3 + 56; $t38 = unpack('V', $__astroCompiler_M, $t36)[1]; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l2; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
$t40 = $l3 + 48; $t41 = unpack('P', $__astroCompiler_M, $t39)[1]; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
__st64($__astroCompiler_M, $t40, $t41);
C6016::f6016(($l3 + 48) & 0xFFFFFFFF, $l4);
$t42 = $l3 + 56; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = $l3 + 40; $t44 = unpack('V', $__astroCompiler_M, $t42)[1]; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l3 + 48; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
$t46 = $l3 + 32; $t47 = unpack('P', $__astroCompiler_M, $t45)[1]; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
__st64($__astroCompiler_M, $t46, $t47);
break 4;
} while (false);
C6052::f6052(($l3 + 32) & 0xFFFFFFFF, $l5, $l4, $l9, $l8);
break 2;
} while (false);
$t48 = $l9; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l4 = unpack('V', $__astroCompiler_M, $t48)[1];
$t49 = $l1 + 8; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$t50 = $l3 + 56; $t51 = unpack('V', $__astroCompiler_M, $t49)[1]; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l1; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
$t53 = $l3 + 48; $t54 = unpack('P', $__astroCompiler_M, $t52)[1]; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
__st64($__astroCompiler_M, $t53, $t54);
C6016::f6016(($l3 + 48) & 0xFFFFFFFF, $l4);
$t55 = $l3 + 56; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$t56 = $l3 + 40; $t57 = unpack('V', $__astroCompiler_M, $t55)[1]; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l3 + 48; if ($t58 < 0 || $t58 + 8 > $__astroCompiler_N) __oob($t58);
$t59 = $l3 + 32; $t60 = unpack('P', $__astroCompiler_M, $t58)[1]; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
__st64($__astroCompiler_M, $t59, $t60);
$l1 = $l2;
break 2;
} while (false);
C5974::f5974($l2);
} while (false);
C5974::f5974($l1);
$t61 = C6082::f6082($l6, $l7);
C6059::f6059($l0, $t61 & 255, ($l3 + 32) & 0xFFFFFFFF);
$__astroCompiler_G0 = ($l3 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
