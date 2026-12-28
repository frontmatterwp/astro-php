<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10883 {
public static function f10883($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l2 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C9107::f9107(($l2 + 12) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 16; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l8 = unpack('g', $__astroCompiler_M, $t0)[1];
do {
do {
$t1 = $l2 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l3 === 4294967294);
if ($t2) { break 1; }
$t3 = $l2 + 44; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l0 + 32; $t5 = unpack('V', $__astroCompiler_M, $t3)[1]; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l2 + 36; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
$t7 = $l0 + 24; $t8 = unpack('P', $__astroCompiler_M, $t6)[1]; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
__st64($__astroCompiler_M, $t7, $t8);
$t9 = $l2 + 28; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$t10 = $l0 + 16; $t11 = unpack('P', $__astroCompiler_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
$t12 = $l2 + 20; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$t13 = $l0 + 8; $t14 = unpack('P', $__astroCompiler_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
$t15 = $l0 + 4; $t16 = $l8; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
__stb($__astroCompiler_M, $t15, pack('g', $t16));
$t17 = $l0; $t18 = $l3; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
break 2;
} while (false);
$t19 = $l1 + 5; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$l4 = ord($__astroCompiler_M[$t19]);
$t20 = $l1; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l3 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l3 + 28; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l5 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = $l3 + 24; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l6 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = $l3 + 20; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l7 = unpack('V', $__astroCompiler_M, $t23)[1];
C9203::f9203(($l2 + 48) & 0xFFFFFFFF, $l1, 47);
do {
$t24 = $l2 + 48; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = ((unpack('V', $__astroCompiler_M, $t24)[1]) === 4294967295);
if ($t25) { break 1; }
$t26 = $l1 + 5; $t27 = $l4; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255);
$t28 = $l1; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l3 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = $l3 + 28; $t30 = $l5; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l3 + 24; $t32 = $l6; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l3 + 20; $t34 = $l7; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
} while (false);
$t35 = $l2 + 48; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l3 = unpack('V', $__astroCompiler_M, $t35)[1];
C7422::f7422(($l2 + 48) & 0xFFFFFFFF);
$l9 = 1.0;
do {
$t36 = ($l3 !== 4294967295);
if ($t36) { break 1; }
C9107::f9107(($l2 + 12) & 0xFFFFFFFF, $l1);
$t37 = $l2 + 16; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l9 = unpack('g', $__astroCompiler_M, $t37)[1];
$t38 = $l2 + 12; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l1 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = ($l1 === 4294967294);
if ($t39) { break 1; }
$t40 = $l2 + 44; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = $l0 + 32; $t42 = unpack('V', $__astroCompiler_M, $t40)[1]; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l2 + 36; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
$t44 = $l0 + 24; $t45 = unpack('P', $__astroCompiler_M, $t43)[1]; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
__st64($__astroCompiler_M, $t44, $t45);
$t46 = $l2 + 28; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
$t47 = $l0 + 16; $t48 = unpack('P', $__astroCompiler_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
__st64($__astroCompiler_M, $t47, $t48);
$t49 = $l2 + 20; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
$t50 = $l0 + 8; $t51 = unpack('P', $__astroCompiler_M, $t49)[1]; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
__st64($__astroCompiler_M, $t50, $t51);
$t52 = $l0 + 4; $t53 = $l9; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
__stb($__astroCompiler_M, $t52, pack('g', $t53));
$t54 = $l0; $t55 = $l1; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
break 2;
} while (false);
$t56 = $l0 + 8; $t57 = $l9; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
__stb($__astroCompiler_M, $t56, pack('g', $t57));
$t58 = $l0 + 4; $t59 = $l8; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
__stb($__astroCompiler_M, $t58, pack('g', $t59));
$t60 = $l0; $t61 = 4294967294; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
