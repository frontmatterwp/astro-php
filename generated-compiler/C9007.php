<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9007 {
public static function f9007($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l5 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
C9004::f9004(($l5 + 16) & 0xFFFFFFFF, $l2, $l3);
$t0 = $l5 + 48; $t1 = (int)(($l1 < (0.0))); if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255);
$t2 = $l5 + 44; $t3 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
__stb($__astroCompiler_M, $t2, pack('g', $t3));
$t4 = $l5 + 16; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
$t5 = $l5 + 36; $t6 = unpack('P', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
__st64($__astroCompiler_M, $t5, $t6);
$t7 = $l5 + 28; $t8 = (int)(((__f32($l1 - (__ftrunc($l1)))) == (0.0))); if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$l3 = (int)(($l1 >= (-2147483648.0)));
do {
do {
$l7 = abs($l1);
$t9 = (((int)(($l7 < (2147483648.0)))) === 0);
if ($t9) { break 1; }
$l2 = __trunc_s32($l1);
break 2;
} while (false);
$l2 = 2147483648;
} while (false);
$t10 = $l5 + 32; $t11 = (($l1 != $l1)) ? 0 : ((($l1 > (2147483520.0))) ? 2147483647 : (($l3) ? $l2 : 2147483648)); if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
do {
do {
do {
$t12 = ($l1 == (0.0));
if ($t12) { break 1; }
$t13 = ($l7 < (1.0));
if ($t13) { break 2; }
} while (false);
do {
$t14 = C9005::f9005(($l5 + 28) & 0xFFFFFFFF, $l4);
$t15 = ($t14 === 0);
if ($t15) { break 1; }
$t16 = $l0 + 20; $t17 = 2147483648; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l0; $t19 = 4294967295; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
break 3;
} while (false);
$t20 = $l0; $t21 = 4294967294; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
break 2;
} while (false);
$t22 = $l5 + 60; $t23 = 0; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l5 + 52; $t25 = 4294967296; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
do {
do {
do {
do {
$t26 = C10060::f10060(($l5 + 28) & 0xFFFFFFFF, ($l5 + 52) & 0xFFFFFFFF);
$t27 = $t26;
if ($t27) { break 1; }
$t28 = $l5 + 60; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l3 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = $l5 + 56; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l2 = unpack('V', $__astroCompiler_M, $t29)[1];
do {
$t30 = ($l1 < (0.0));
if ($t30) { break 1; }
C7393::f7393(($l5 + 8) & 0xFFFFFFFF, $l2, $l3, 48);
$t31 = $l5 + 8; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = $l5 + 12; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
C8874::f8874($l0, $l4, unpack('V', $__astroCompiler_M, $t31)[1], unpack('V', $__astroCompiler_M, $t32)[1]);
break 5;
} while (false);
C11396::f11396($l5, $l2, $l3, 1204935, 2);
$t33 = $l5; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l3 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = ($l3 === 0);
if ($t34) { break 3; }
$t35 = $l5 + 4; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l2 = unpack('V', $__astroCompiler_M, $t35)[1];
C7486::f7486(($l5 + 64) & 0xFFFFFFFF, $l4, 45);
do {
$t36 = $l5 + 64; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l6 = unpack('V', $__astroCompiler_M, $t36)[1];
$t37 = ($l6 === 4294967294);
if ($t37) { break 1; }
$t38 = $l5 + 92; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = $l0 + 28; $t40 = unpack('V', $__astroCompiler_M, $t38)[1]; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l5 + 84; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
$t42 = $l0 + 20; $t43 = unpack('P', $__astroCompiler_M, $t41)[1]; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
__st64($__astroCompiler_M, $t42, $t43);
$t44 = $l5 + 76; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
$t45 = $l0 + 12; $t46 = unpack('P', $__astroCompiler_M, $t44)[1]; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
__st64($__astroCompiler_M, $t45, $t46);
$t47 = $l5 + 68; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
$t48 = $l0 + 4; $t49 = unpack('P', $__astroCompiler_M, $t47)[1]; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
__st64($__astroCompiler_M, $t48, $t49);
$t50 = $l0; $t51 = $l6; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
break 3;
} while (false);
C8874::f8874($l0, $l4, $l3, $l2);
break 4;
} while (false);
$t52 = $l0 + 20; $t53 = 2147483648; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l0; $t55 = 4294967295; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
} while (false);
C7461::f7461(($l5 + 52) & 0xFFFFFFFF);
break 3;
} while (false);
$t56 = $l5 + 56; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$t57 = $l5 + 60; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
C8874::f8874($l0, $l4, unpack('V', $__astroCompiler_M, $t56)[1], unpack('V', $__astroCompiler_M, $t57)[1]);
} while (false);
C7461::f7461(($l5 + 52) & 0xFFFFFFFF);
} while (false);
C9006::f9006(($l5 + 28) & 0xFFFFFFFF);
$__astroCompiler_G0 = ($l5 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
