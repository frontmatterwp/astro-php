<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10903 {
public static function f10903($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l4 = 0.0;
$t0 = C11668::f11668($l3, $l2);
$l4 = $t0;
$t1 = $l0; $t2 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
__stb($__astroCompiler_M, $t1, pack('g', $t2));
$t3 = $l0 + 4; $t4 = __f32(sqrt((__f32((__f32($l2 * $l2)) + (__f32($l3 * $l3)))))); if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
__stb($__astroCompiler_M, $t3, pack('g', $t4));
$l2 = __f32(__fdiv((__f32($l4 * (180.0))), (3.1415927410125732)));
$t5 = C11685::f11685((($l2 < (0.0))) ? (__f32($l2 + (360.0))) : $l2, 360.0);
$t6 = $l0 + 8; $t7 = $t5; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
__stb($__astroCompiler_M, $t6, pack('g', $t7));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
