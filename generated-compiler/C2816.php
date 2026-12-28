<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2816 {
public static function f2816($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l6 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
$t0 = $l5 + 352; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = C1098::f1098(1098253, 4);
$l7 = $t1;
$t2 = $l0 + 40; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l8 = ord($__astroCompiler_M[$t2]);
$t3 = $l0 + 40; $t4 = 0; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255);
$t5 = $l6 + 28; $t6 = 4294967295; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l6 + 24; $t8 = $l7; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l6 + 20; $t10 = 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l6 + 16; $t12 = 1098253; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l6 + 8; $t14 = 0; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
C2472::f2472($l6, $l5, 0, 0, $l1, $l2, ($l6 + 8) & 0xFFFFFFFF, $l8);
$t15 = $l6 + 4; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = $l0 + 12; $t17 = unpack('V', $__astroCompiler_M, $t15)[1]; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l0 + 8; $t19 = 49; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255);
C2730::f2730(($l0 + 20) & 0xFFFFFFFF, 0, $l3, $l4);
$__astroCompiler_G0 = ($l6 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
