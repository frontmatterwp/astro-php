<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11043 {
public static function f11043($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0 + 12; $t1 = __f32(__fdiv((__f32((float)($l1 >> (24 & 31)))), (255.0))); if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
__stb($__astroCompiler_M, $t0, pack('g', $t1));
$t2 = $l0; $t3 = __f32(__fdiv((__f32((float)($l1 & 255))), (255.0))); if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
__stb($__astroCompiler_M, $t2, pack('g', $t3));
$t4 = $l0 + 8; $t5 = __f32(__fdiv((__f32((float)(($l1 >> (16 & 31)) & 255))), (255.0))); if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
__stb($__astroCompiler_M, $t4, pack('g', $t5));
$t6 = $l0 + 4; $t7 = __f32(__fdiv((__f32((float)(($l1 >> (8 & 31)) & 255))), (255.0))); if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
__stb($__astroCompiler_M, $t6, pack('g', $t7));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
