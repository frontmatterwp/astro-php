<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2883 {
public static function f2883($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
C3359::f3359($l0, $l1);
$t0 = $l1 + 12; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 44; $t2 = ord($__astroCompiler_M[$t0]); if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
$t3 = 0 + 1095248; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$l2 = unpack('P', $__astroCompiler_M, $t3)[1];
$t4 = $l0 + 12; $t5 = $l2; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
$t6 = 0 + 1095256; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
$l3 = unpack('P', $__astroCompiler_M, $t6)[1];
$t7 = $l0 + 20; $t8 = $l3; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
__st64($__astroCompiler_M, $t7, $t8);
$t9 = $l0 + 28; $t10 = $l2; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
$t11 = $l0 + 36; $t12 = $l3; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
