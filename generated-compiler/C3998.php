<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3998 {
public static function f3998($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$t0 = $l0 + 60; $t1 = 0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255);
$t2 = $l0 + 8; $t3 = 0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0; $t5 = 68719476736; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
$t6 = 0 + 1113872; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
$l1 = unpack('P', $__astroCompiler_M, $t6)[1];
$t7 = $l0 + 20; $t8 = $l1; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
__st64($__astroCompiler_M, $t7, $t8);
$t9 = 0 + 1113864; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$l2 = unpack('P', $__astroCompiler_M, $t9)[1];
$t10 = $l0 + 12; $t11 = $l2; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
$t12 = $l0 + 28; $t13 = $l2; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l0 + 36; $t15 = $l1; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
$t16 = $l0 + 44; $t17 = $l2; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
__st64($__astroCompiler_M, $t16, $t17);
$t18 = $l0 + 52; $t19 = $l1; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
__st64($__astroCompiler_M, $t18, $t19);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
