<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3049 {
public static function f3049($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__astroCompiler_G0 - 112) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
do {
do {
$t0 = C2037::f2037($l1);
$l1 = $t0;
$t1 = C2905::f2905($l1);
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$t3 = C2037::f2037($l1);
$l1 = $t3;
$t4 = $l3 + 352; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C2619::f2619(($l4 + 32) & 0xFFFFFFFF, $l1, unpack('V', $__astroCompiler_M, $t4)[1]);
$t5 = $l4 + 36; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l5 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l4 + 32; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l6 = ord($__astroCompiler_M[$t6]);
C1018::f1018(($l4 + 40) & 0xFFFFFFFF, $l3, 1095500, 3, $l0, 1);
C1074::f1074(($l4 + 24) & 0xFFFFFFFF, ($l4 + 40) & 0xFFFFFFFF, $l3);
$t7 = $l4 + 28; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l7 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l3 + 352; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l8 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l4 + 80; $t10 = 0; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
$t11 = $l4 + 72; $t12 = 0; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
$t13 = $l4 + 104; $t14 = 0; if ($t13 < 0 || $t13 + 2 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255);
$t15 = $l4 + 96; $t16 = -4294967296; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
$t17 = $l4 + 92; $t18 = 255; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255);
$t19 = $l4 + 88; $t20 = 0; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l4 + 84; $t22 = $l7; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
C1153::f1153(($l4 + 56) & 0xFFFFFFFF, $l8, ($l4 + 72) & 0xFFFFFFFF);
$t23 = $l3 + 352; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = C2780::f2780(unpack('V', $__astroCompiler_M, $t23)[1], 0, 0, 0, ($l4 + 56) & 0xFFFFFFFF);
$t25 = $l1 + 4; $t26 = $t24; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l1; $t28 = 16; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255);
$t29 = C3050::f3050($l2, $l0, $l3);
$t30 = $l2; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$t31 = ord($__astroCompiler_M[$t30]);
if ($t31) { break 2; }
C1075::f1075(($l4 + 16) & 0xFFFFFFFF, ($l4 + 40) & 0xFFFFFFFF, $l3);
$t32 = $l3 + 352; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = $l4 + 20; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
C1394::f1394(($l4 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t32)[1], 0, 0, $l6, $l5, 7, unpack('V', $__astroCompiler_M, $t33)[1]);
$t34 = $l3 + 352; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = $l4 + 12; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
C1395::f1395($l4, unpack('V', $__astroCompiler_M, $t34)[1], 0, 0, 12, unpack('V', $__astroCompiler_M, $t35)[1]);
$t36 = $l2 + 4; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = $l4 + 4; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
C2730::f2730(((unpack('V', $__astroCompiler_M, $t36)[1]) + 8) & 0xFFFFFFFF, 0, 6, unpack('V', $__astroCompiler_M, $t37)[1]);
} while (false);
$__astroCompiler_G0 = ($l4 + 112) & 0xFFFFFFFF;
return;
} while (false);
C11753::f11753(1094512, 40, 1101580);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
