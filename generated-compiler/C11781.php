<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11781 {
public static function f11781($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$l6 = 1;
do {
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1) { break 1; }
$t2 = $l0 + 5; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l7 = ord($__astroCompiler_M[$t2]);
do {
$t3 = $l0; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l8 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l8 + 10; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = (ord($__astroCompiler_M[$t4])) & 128;
if ($t5) { break 1; }
$l6 = 1;
$t6 = $l8; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l7 = $l7 & 1;
$t7 = $l8 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = (unpack('V', $__astroCompiler_M, $t7)[1]) + 12; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = (__indirect(unpack('V', $__astroCompiler_M, $t8)[1], 'I32,I32,I32->I32'))(unpack('V', $__astroCompiler_M, $t6)[1], ($l7) ? 1257871 : 1257868, ($l7) ? 2 : 3);
$t10 = $t9;
if ($t10) { break 2; }
$t11 = $l8; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l8 + 4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = (unpack('V', $__astroCompiler_M, $t12)[1]) + 12; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = (__indirect(unpack('V', $__astroCompiler_M, $t13)[1], 'I32,I32,I32->I32'))(unpack('V', $__astroCompiler_M, $t11)[1], $l1, $l2);
$t15 = $t14;
if ($t15) { break 2; }
$t16 = $l8; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = $l8 + 4; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = (unpack('V', $__astroCompiler_M, $t17)[1]) + 12; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = (__indirect(unpack('V', $__astroCompiler_M, $t18)[1], 'I32,I32,I32->I32'))(unpack('V', $__astroCompiler_M, $t16)[1], 1257873, 2);
$t20 = $t19;
if ($t20) { break 2; }
$t21 = $l4 + 12; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = (__indirect(unpack('V', $__astroCompiler_M, $t21)[1], 'I32,I32->I32'))($l3, $l8);
$l6 = $t22;
break 2;
} while (false);
$l6 = 1;
do {
$t23 = $l7 & 1;
if ($t23) { break 1; }
$t24 = $l8; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = $l8 + 4; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = (unpack('V', $__astroCompiler_M, $t25)[1]) + 12; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = (__indirect(unpack('V', $__astroCompiler_M, $t26)[1], 'I32,I32,I32->I32'))(unpack('V', $__astroCompiler_M, $t24)[1], 1257875, 3);
$t28 = $t27;
if ($t28) { break 2; }
} while (false);
$l6 = 1;
$t29 = $l5 + 15; $t30 = 1; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255);
$t31 = $l5 + 20; $t32 = 1258008; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l8; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
$t34 = $l5; $t35 = unpack('P', $__astroCompiler_M, $t33)[1]; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
__st64($__astroCompiler_M, $t34, $t35);
$t36 = $l8 + 8; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
$t37 = $l5 + 24; $t38 = unpack('P', $__astroCompiler_M, $t36)[1]; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
__st64($__astroCompiler_M, $t37, $t38);
$t39 = $l5 + 8; $t40 = ($l5 + 15) & 0xFFFFFFFF; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l5 + 16; $t42 = $l5; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = C11780::f11780($l5, $l1, $l2);
$t44 = $t43;
if ($t44) { break 1; }
$t45 = C11780::f11780($l5, 1257873, 2);
$t46 = $t45;
if ($t46) { break 1; }
$t47 = $l4 + 12; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$t48 = (__indirect(unpack('V', $__astroCompiler_M, $t47)[1], 'I32,I32->I32'))($l3, ($l5 + 16) & 0xFFFFFFFF);
$t49 = $t48;
if ($t49) { break 1; }
$t50 = $l5 + 16; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$t51 = $l5 + 20; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$t52 = (unpack('V', $__astroCompiler_M, $t51)[1]) + 12; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$t53 = (__indirect(unpack('V', $__astroCompiler_M, $t52)[1], 'I32,I32,I32->I32'))(unpack('V', $__astroCompiler_M, $t50)[1], 1257878, 2);
$l6 = $t53;
} while (false);
$t54 = $l0 + 5; $t55 = 1; if ($t54 < 0 || $t54 + 1 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255);
$t56 = $l0 + 4; $t57 = $l6; if ($t56 < 0 || $t56 + 1 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255);
$__astroCompiler_G0 = ($l5 + 32) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
