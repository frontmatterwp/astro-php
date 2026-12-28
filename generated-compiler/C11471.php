<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11471 {
public static function f11471($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
C11460::f11460(($l4 + 16) & 0xFFFFFFFF, $l1);
$t0 = $l4 + 20; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
do {
$t1 = $l4 + 16; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l6 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l6 === 4294967295);
if ($t2) { break 1; }
$t3 = $l4 + 40; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$t4 = $l0 + 24; $t5 = unpack('P', $__astroCompiler_M, $t3)[1]; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
$t6 = $l4 + 32; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
$t7 = $l0 + 16; $t8 = unpack('P', $__astroCompiler_M, $t6)[1]; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
__st64($__astroCompiler_M, $t7, $t8);
$t9 = $l4 + 24; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$t10 = $l0 + 8; $t11 = unpack('P', $__astroCompiler_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
$t12 = $l0 + 4; $t13 = $l5; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0; $t15 = $l6; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
break 2;
} while (false);
C11436::f11436(($l4 + 16) & 0xFFFFFFFF, $l5);
do {
do {
$t16 = $l4 + 16; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = ((unpack('V', $__astroCompiler_M, $t16)[1]) !== 9);
if ($t17) { break 1; }
$t18 = $l4 + 32; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$t19 = (ord($__astroCompiler_M[$t18])) & 1;
if ($t19) { break 1; }
$t20 = $l4 + 20; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = unpack('V', $__astroCompiler_M, $t20)[1];
if ($t21) { break 2; }
} while (false);
$t22 = $l4 + 32; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
$t23 = $l0 + 16; $t24 = unpack('P', $__astroCompiler_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
__st64($__astroCompiler_M, $t23, $t24);
$t25 = $l4 + 24; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
$t26 = $l0 + 8; $t27 = unpack('P', $__astroCompiler_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
__st64($__astroCompiler_M, $t26, $t27);
$t28 = $l4 + 16; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
$t29 = $l0; $t30 = unpack('P', $__astroCompiler_M, $t28)[1]; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
__st64($__astroCompiler_M, $t29, $t30);
C7511::f7511(($l4 + 8) & 0xFFFFFFFF, $l1);
$t31 = $l4 + 8; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
$t32 = $l0 + 24; $t33 = unpack('P', $__astroCompiler_M, $t31)[1]; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
__st64($__astroCompiler_M, $t32, $t33);
break 2;
} while (false);
$t34 = $l0 + 4; $t35 = $l2; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l0; $t37 = 4294967295; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l4 + 24; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = $l0 + 8; $t40 = __mul32((unpack('V', $__astroCompiler_M, $t38)[1]), $l3); if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
C11425::f11425(($l4 + 16) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l4 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
