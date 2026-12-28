<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10033 {
public static function f10033($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C10034::f10034($l2, $l0);
C10026::f10026(($l2 + 16) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 20; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('g', $__astroCompiler_M, $t0)[1];
$t1 = $l2 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('g', $__astroCompiler_M, $t1)[1];
$t2 = $l2 + 16; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('g', $__astroCompiler_M, $t2)[1];
$t3 = $l2; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('g', $__astroCompiler_M, $t3)[1];
$t4 = $l2 + 24; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l7 = unpack('g', $__astroCompiler_M, $t4)[1];
$t5 = $l2 + 8; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l8 = unpack('g', $__astroCompiler_M, $t5)[1];
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
$l5 = __f32($l6 - $l5);
$l3 = __f32($l4 - $l3);
$t6 = __f32((__f32($l5 * $l5)) + (__f32($l3 * $l3)));
$l3 = __f32($l8 - $l7);
return __f32(sqrt((__f32($t6 + (__f32($l3 * $l3))))));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
