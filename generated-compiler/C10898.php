<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10898 {
public static function f10898($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l1 + 24; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l1 + 28; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l1 + 32; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l0 + 8; $t4 = __f32((__f32((__f32($l2 * (unpack('g', $__astroCompiler_M, $t0)[1]))) + (__f32($l3 * (unpack('g', $__astroCompiler_M, $t1)[1]))))) + (__f32($l4 * (unpack('g', $__astroCompiler_M, $t2)[1])))); if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
__stb($__astroCompiler_M, $t3, pack('g', $t4));
$t5 = $l1 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l1 + 16; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l1 + 20; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l0 + 4; $t9 = __f32((__f32((__f32($l2 * (unpack('g', $__astroCompiler_M, $t5)[1]))) + (__f32($l3 * (unpack('g', $__astroCompiler_M, $t6)[1]))))) + (__f32($l4 * (unpack('g', $__astroCompiler_M, $t7)[1])))); if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
__stb($__astroCompiler_M, $t8, pack('g', $t9));
$t10 = $l1; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l1 + 4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l1 + 8; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = $l0; $t14 = __f32((__f32((__f32($l2 * (unpack('g', $__astroCompiler_M, $t10)[1]))) + (__f32($l3 * (unpack('g', $__astroCompiler_M, $t11)[1]))))) + (__f32($l4 * (unpack('g', $__astroCompiler_M, $t12)[1])))); if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
__stb($__astroCompiler_M, $t13, pack('g', $t14));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
