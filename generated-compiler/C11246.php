<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11246 {
public static function f11246($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l1 + 2; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 8; $t2 = __f32((float)(ord($__astroCompiler_M[$t0]))); if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
__stb($__astroCompiler_M, $t1, pack('g', $t2));
$t3 = $l1 + 1; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = $l0 + 4; $t5 = __f32((float)(ord($__astroCompiler_M[$t3]))); if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
__stb($__astroCompiler_M, $t4, pack('g', $t5));
$t6 = $l1; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = $l0; $t8 = __f32((float)(ord($__astroCompiler_M[$t6]))); if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
__stb($__astroCompiler_M, $t7, pack('g', $t8));
$t9 = $l1 + 3; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = $l0 + 12; $t11 = __f32(__fdiv((__f32((float)(ord($__astroCompiler_M[$t9])))), (255.0))); if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
__stb($__astroCompiler_M, $t10, pack('g', $t11));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
