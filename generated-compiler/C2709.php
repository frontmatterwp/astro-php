<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2709 {
public static function f2709($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
C11574::f11574($l4, $l1, $l2);
do {
do {
$t0 = $l4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l5 === 0);
if ($t1) { break 1; }
$t2 = $l4 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C11729::f11729(($l4 + 20) & 0xFFFFFFFF, $l5, unpack('V', $__astroCompiler_M, $t2)[1]);
C2685::f2685(($l4 + 8) & 0xFFFFFFFF, ($l4 + 20) & 0xFFFFFFFF);
C1510::f1510(($l4 + 20) & 0xFFFFFFFF);
break 2;
} while (false);
C1015::f1015(($l4 + 8) & 0xFFFFFFFF, 1096735, 7);
} while (false);
C11567::f11567(($l0 + 168) & 0xFFFFFFFF, $l1, $l2);
$t3 = $l3 + 212; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$t4 = $l0 + 196; $t5 = unpack('P', $__astroCompiler_M, $t3)[1]; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
$t6 = $l3 + 220; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
$t7 = $l0 + 204; $t8 = unpack('P', $__astroCompiler_M, $t6)[1]; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
__st64($__astroCompiler_M, $t7, $t8);
$t9 = $l3 + 227; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$t10 = $l0 + 211; $t11 = unpack('P', $__astroCompiler_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
$t12 = $l3 + 210; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$l2 = ord($__astroCompiler_M[$t12]);
C2883::f2883(($l0 + 48) & 0xFFFFFFFF, ($l3 + 168) & 0xFFFFFFFF);
C2763::f2763($l0);
C2682::f2682(($l0 + 104) & 0xFFFFFFFF);
$t13 = $l0 + 152; $t14 = 0; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0 + 144; $t16 = 17179869184; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
$t17 = $l0 + 220; $t18 = $l2; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255);
$t19 = $l0 + 96; $t20 = 1; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
__st64($__astroCompiler_M, $t19, $t20);
$t21 = $l0 + 188; $t22 = -72056494526300160; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
__st64($__astroCompiler_M, $t21, $t22);
$t23 = $l0 + 180; $t24 = 17179869184; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
__st64($__astroCompiler_M, $t23, $t24);
$t25 = $l4 + 8; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
$t26 = $l0 + 156; $t27 = unpack('P', $__astroCompiler_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
__st64($__astroCompiler_M, $t26, $t27);
$t28 = $l4 + 16; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$t29 = $l0 + 164; $t30 = unpack('V', $__astroCompiler_M, $t28)[1]; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = 0 + 1095248; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
$t32 = $l0 + 128; $t33 = unpack('P', $__astroCompiler_M, $t31)[1]; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
__st64($__astroCompiler_M, $t32, $t33);
$t34 = 0 + 1095256; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
$t35 = $l0 + 136; $t36 = unpack('P', $__astroCompiler_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
__st64($__astroCompiler_M, $t35, $t36);
$t37 = $l3 + 208; if ($t37 < 0 || $t37 + 1 > $__astroCompiler_N) __oob($t37);
$t38 = $l0 + 219; $t39 = (int)(((ord($__astroCompiler_M[$t37])) !== 2)); if ($t38 < 0 || $t38 + 1 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255);
$__astroCompiler_G0 = ($l4 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
