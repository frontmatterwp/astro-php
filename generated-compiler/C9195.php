<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9195 {
public static function f9195($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__astroCompiler_G0 - 240) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C7511::f7511($l3, $l2);
$t0 = $l1 + 24; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = (unpack('V', $__astroCompiler_M, $t0)[1]) + 48; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l3 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l3; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('V', $__astroCompiler_M, $t3)[1];
C9193::f9193(($l3 + 80) & 0xFFFFFFFF, $l1, $l2, 0);
$t4 = $l3 + 80; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l2 = unpack('V', $__astroCompiler_M, $t4)[1];
__copy($__astroCompiler_M, ($l3 + 44) & 0xFFFFFFFF, ($l3 + 84) & 0xFFFFFFFF, 36);
do {
do {
$t5 = ($l2 !== 1);
if ($t5) { break 1; }
__copy($__astroCompiler_M, $l0, ($l3 + 44) & 0xFFFFFFFF, 36);
break 2;
} while (false);
$t6 = $l3 + 60; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
$t7 = $l3 + 24; $t8 = unpack('P', $__astroCompiler_M, $t6)[1]; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
__st64($__astroCompiler_M, $t7, $t8);
$t9 = $l3 + 52; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$l7 = unpack('P', $__astroCompiler_M, $t9)[1];
$t10 = $l3 + 16; $t11 = $l7; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
$t12 = $l3 + 44; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$t13 = $l3 + 8; $t14 = unpack('P', $__astroCompiler_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
$t15 = $l3 + 76; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = $l3 + 40; $t17 = unpack('V', $__astroCompiler_M, $t15)[1]; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l3 + 68; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
$t19 = $l3 + 32; $t20 = unpack('P', $__astroCompiler_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
__st64($__astroCompiler_M, $t19, $t20);
do {
do {
$t21 = $l3 + 28; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = (($l7 & 0xFFFFFFFF)) | (unpack('V', $__astroCompiler_M, $t21)[1]);
if ($t22) { break 1; }
$t23 = $l3 + 40; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = $l0 + 12; $t25 = unpack('V', $__astroCompiler_M, $t23)[1]; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l3 + 32; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
$t27 = $l0 + 4; $t28 = unpack('P', $__astroCompiler_M, $t26)[1]; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
__st64($__astroCompiler_M, $t27, $t28);
C9194::f9194(($l3 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$t29 = $l3 + 24; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
$t30 = $l3 + 100; $t31 = unpack('P', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
__st64($__astroCompiler_M, $t30, $t31);
$t32 = $l3 + 16; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
$t33 = $l3 + 92; $t34 = unpack('P', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
__st64($__astroCompiler_M, $t33, $t34);
$t35 = $l3 + 8; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
$t36 = $l3 + 84; $t37 = unpack('P', $__astroCompiler_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
__st64($__astroCompiler_M, $t36, $t37);
$t38 = $l3 + 116; $t39 = $l5; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l3 + 112; $t41 = $l6; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l3 + 108; $t43 = $l4; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l3 + 80; $t45 = 2147483661; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
C10752::f10752(($l3 + 32) & 0xFFFFFFFF, 0, ($l3 + 80) & 0xFFFFFFFF, 1214580);
$t46 = $l3 + 40; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$t47 = $l0 + 12; $t48 = unpack('V', $__astroCompiler_M, $t46)[1]; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l3 + 32; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
$t50 = $l0 + 4; $t51 = unpack('P', $__astroCompiler_M, $t49)[1]; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
__st64($__astroCompiler_M, $t50, $t51);
} while (false);
$t52 = $l0; $t53 = 4294967294; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l3 + 240) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
