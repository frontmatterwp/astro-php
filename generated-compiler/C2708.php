<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2708 {
public static function f2708($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l6 = 0;
$l5 = ($__astroCompiler_G0 - 304) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
C2709::f2709($l5, $l2, $l3, $l4);
C2710::f2710(($l5 + 228) & 0xFFFFFFFF, ($l4 + 12) & 0xFFFFFFFF);
$t0 = $l4 + 185; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
$t1 = $l4 + 184; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l2 = ord($__astroCompiler_M[$t1]);
do {
do {
$t2 = $l4 + 120; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) === 4294967295);
if ($t3) { break 1; }
C2711::f2711(($l5 + 260) & 0xFFFFFFFF, ($l4 + 120) & 0xFFFFFFFF);
break 2;
} while (false);
$t4 = $l5 + 260; $t5 = 4294967295; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
} while (false);
$t6 = $l4 + 164; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l6 = ord($__astroCompiler_M[$t6]);
C2712::f2712(($l0 + 304) & 0xFFFFFFFF, ($l4 + 44) & 0xFFFFFFFF);
$t7 = $l4 + 210; if ($t7 < 0 || $t7 + 2 > $__astroCompiler_N) __oob($t7);
$t8 = $l0 + 410; $t9 = (ord($__astroCompiler_M[$t7]) | (ord($__astroCompiler_M[$t7 + 1]) << 8)); if ($t8 < 0 || $t8 + 2 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255);
$t10 = $l4 + 202; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$t11 = $l0 + 402; $t12 = unpack('P', $__astroCompiler_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
$t13 = $l4 + 194; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$t14 = $l0 + 394; $t15 = unpack('P', $__astroCompiler_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
$t16 = $l4 + 186; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
$t17 = $l0 + 386; $t18 = unpack('P', $__astroCompiler_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
__st64($__astroCompiler_M, $t17, $t18);
__copy($__astroCompiler_M, $l0, $l5, 224);
$t19 = $l0 + 380; $t20 = $l1; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0 + 385; $t22 = $l3; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255);
$t23 = $l0 + 384; $t24 = $l2; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255);
$t25 = $l5 + 228; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
$t26 = $l0 + 224; $t27 = unpack('P', $__astroCompiler_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
__st64($__astroCompiler_M, $t26, $t27);
$t28 = $l5 + 236; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
$t29 = $l0 + 232; $t30 = unpack('P', $__astroCompiler_M, $t28)[1]; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
__st64($__astroCompiler_M, $t29, $t30);
$t31 = $l5 + 244; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
$t32 = $l0 + 240; $t33 = unpack('P', $__astroCompiler_M, $t31)[1]; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
__st64($__astroCompiler_M, $t32, $t33);
$t34 = $l5 + 252; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
$t35 = $l0 + 248; $t36 = unpack('P', $__astroCompiler_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
__st64($__astroCompiler_M, $t35, $t36);
__copy($__astroCompiler_M, ($l0 + 256) & 0xFFFFFFFF, ($l5 + 260) & 0xFFFFFFFF, 44);
$t37 = $l0 + 300; $t38 = $l6; if ($t37 < 0 || $t37 + 1 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255);
$__astroCompiler_G0 = ($l5 + 304) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
