<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2797 {
public static function f2797($l0, $l1, $l2, $l3, $l4) {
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
$t0 = $l4 + 352; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
C2616::f2616($l5, $l2, unpack('V', $__astroCompiler_M, $t0)[1]);
$t1 = $l5 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l6 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l5 + 12; $t3 = $l6; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l5; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l7 = ord($__astroCompiler_M[$t4]);
$t5 = $l5 + 8; $t6 = $l7; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255);
do {
$t7 = C2640::f2640(($l5 + 8) & 0xFFFFFFFF, $l4);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
C2641::f2641(($l5 + 16) & 0xFFFFFFFF, $l7, $l6, $l4);
$t9 = $l5 + 28; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l6 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l5 + 24; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$l7 = ord($__astroCompiler_M[$t10]);
$t11 = $l5 + 20; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l4 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l5 + 16; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$l8 = ord($__astroCompiler_M[$t12]);
do {
$t13 = $l3;
if ($t13) { break 1; }
$t14 = $l2 + 4; $t15 = $l4; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l2; $t17 = $l8; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255);
break 2;
} while (false);
C2642::f2642($l1, $l8, $l4);
} while (false);
$t18 = $l0 + 4; $t19 = $l6; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l0; $t21 = $l7; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255);
$__astroCompiler_G0 = ($l5 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
