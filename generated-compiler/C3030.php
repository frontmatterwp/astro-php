<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3030 {
public static function f3030($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$l5 = ($l0 + 4) & 0xFFFFFFFF;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l6 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = unpack('V', $__astroCompiler_M, $t1)[1];
if ($t2) { break 1; }
$t3 = $l6 + 316; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C1018::f1018(($l4 + 40) & 0xFFFFFFFF, $l6, 1096128, 5, unpack('V', $__astroCompiler_M, $t3)[1], 2);
$t4 = $l4 + 48; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
$t5 = $l5 + 8; $t6 = unpack('P', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
__st64($__astroCompiler_M, $t5, $t6);
$t7 = $l4 + 40; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$t8 = $l5; $t9 = unpack('P', $__astroCompiler_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
__st64($__astroCompiler_M, $t8, $t9);
} while (false);
$t10 = $l6 + 352; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
C2616::f2616(($l4 + 32) & 0xFFFFFFFF, $l1, unpack('V', $__astroCompiler_M, $t10)[1]);
$t11 = $l6 + 352; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l0 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l4 + 36; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l7 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l4 + 32; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$l8 = ord($__astroCompiler_M[$t13]);
C1075::f1075(($l4 + 24) & 0xFFFFFFFF, $l5, $l6);
$t14 = $l4 + 28; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l5 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = C1098::f1098(1098253, 4);
$l9 = $t15;
$t16 = $l4 + 60; $t17 = 4294967295; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l4 + 56; $t19 = $l9; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l4 + 52; $t21 = 4; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l4 + 48; $t23 = 1098253; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l4 + 40; $t25 = 0; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
C2472::f2472(($l4 + 16) & 0xFFFFFFFF, $l0, 0, 0, 7, $l5, ($l4 + 40) & 0xFFFFFFFF, 0);
$t26 = $l4 + 20; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l5 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = $l6 + 352; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
C1154::f1154(($l4 + 40) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t27)[1], $l8, $l7);
C1096::f1096(($l4 + 8) & 0xFFFFFFFF, $l0, $l2, $l3, 49, $l5, ($l4 + 40) & 0xFFFFFFFF);
$t28 = $l4 + 12; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$t29 = $l1 + 4; $t30 = unpack('V', $__astroCompiler_M, $t28)[1]; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l1; $t32 = 15; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255);
$__astroCompiler_G0 = ($l4 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
