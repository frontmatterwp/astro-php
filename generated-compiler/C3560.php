<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3560 {
public static function f3560($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l7 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l7;
$t0 = $l7 + 28; $t1 = $l6; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$l6 = 0;
$t2 = $l7 + 40; $t3 = 0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l7 + 32; $t5 = 4; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
$t6 = $l1 + 544; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l7 + 44; $t8 = unpack('V', $__astroCompiler_M, $t6)[1]; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
do {
do {
do {
$t9 = $l1 + 296; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$l8 = ord($__astroCompiler_M[$t9]);
$t10 = (($l2 & 255) === $l8);
if ($t10) { break 1; }
$t11 = ($l8 < 2);
if ($t11) { break 1; }
$t12 = $l1 + 312; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = unpack('V', $__astroCompiler_M, $t12)[1];
if ($t13) { break 1; }
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t14 = C3561::f3561(($l7 + 28) & 0xFFFFFFFF, $l1);
C3555::f3555(($l7 + 32) & 0xFFFFFFFF, 0, $t14);
do {
do {
$l8 = $l2 & 255;
$t15 = $l1 + 296; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
$l9 = ((unpack('P', $__astroCompiler_M, $t15)[1]) & 0xFFFFFFFF);
$l6 = $l9 & 255;
$t16 = ($l8 === $l6);
if ($t16) { break 1; }
$t17 = ($l6 < 2);
if ($t17) { break 1; }
$t18 = $l1 + 312; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = ((unpack('V', $__astroCompiler_M, $t18)[1]) === 0);
if ($t19) { break 2; }
} while (false);
$t20 = $l7 + 40; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
$t21 = $l0 + 8; $t22 = unpack('P', $__astroCompiler_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
__st64($__astroCompiler_M, $t21, $t22);
$t23 = $l7 + 32; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
$t24 = $l0; $t25 = unpack('P', $__astroCompiler_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
break 4;
} while (false);
do {
$t26 = (($l3 & 255) === $l6);
if ($t26) { break 1; }
C3562::f3562(($l7 + 16) & 0xFFFFFFFF, $l2);
C3562::f3562(($l7 + 8) & 0xFFFFFFFF, $l3);
C3562::f3562($l7, $l9);
$t27 = $l7 + 16; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = $l7 + 20; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$t29 = $l7 + 8; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = $l7 + 12; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = $l7; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = $l7 + 4; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = $l1 + 288; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
$l10 = unpack('P', $__astroCompiler_M, $t33)[1];
$t34 = C3563::f3563(unpack('V', $__astroCompiler_M, $t27)[1], unpack('V', $__astroCompiler_M, $t28)[1], unpack('V', $__astroCompiler_M, $t29)[1], unpack('V', $__astroCompiler_M, $t30)[1], unpack('V', $__astroCompiler_M, $t31)[1], unpack('V', $__astroCompiler_M, $t32)[1], ($l10 & 0xFFFFFFFF), ((__shru64($l10, 32)) & 0xFFFFFFFF), $l4, $l5);
C3536::f3536($l1, $t34);
$t35 = $l7 + 40; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
$t36 = $l0 + 8; $t37 = unpack('P', $__astroCompiler_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
__st64($__astroCompiler_M, $t36, $t37);
$t38 = $l7 + 32; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
$t39 = $l0; $t40 = unpack('P', $__astroCompiler_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
__st64($__astroCompiler_M, $t39, $t40);
break 4;
} while (false);
C3564::f3564($l1, $l3);
$t41 = $l1 + 296; if ($t41 < 0 || $t41 + 1 > $__astroCompiler_N) __oob($t41);
$t42 = ($l8 !== (ord($__astroCompiler_M[$t41])));
if ($t42) { continue 1; }
break;
}
$t43 = $l7 + 32; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
$t44 = $l0; $t45 = unpack('P', $__astroCompiler_M, $t43)[1]; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
__st64($__astroCompiler_M, $t44, $t45);
$t46 = $l7 + 40; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
$t47 = $l0 + 8; $t48 = unpack('P', $__astroCompiler_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
__st64($__astroCompiler_M, $t47, $t48);
$t49 = $l0 + 16; $t50 = 1; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l1 + 548; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l6 = ((unpack('V', $__astroCompiler_M, $t51)[1]) + 4294967295) & 0xFFFFFFFF;
$l1 = 20;
break 3;
} while (false);
$t52 = $l7 + 40; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
$t53 = $l0 + 8; $t54 = unpack('P', $__astroCompiler_M, $t52)[1]; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
__st64($__astroCompiler_M, $t53, $t54);
$t55 = $l7 + 32; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
$t56 = $l0; $t57 = unpack('P', $__astroCompiler_M, $t55)[1]; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
__st64($__astroCompiler_M, $t56, $t57);
$l1 = 16;
break 2;
} while (false);
$l6 = 0;
$l1 = 16;
} while (false);
$t58 = (($l0 + $l1) & 0xFFFFFFFF); $t59 = $l6; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$__astroCompiler_G0 = ($l7 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
