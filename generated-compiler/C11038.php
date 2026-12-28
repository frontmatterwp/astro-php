<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11038 {
public static function f11038($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C11024::f11024($l2, $l1);
$t0 = $l2 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = __f32(__fdiv((unpack('g', $__astroCompiler_M, $t0)[1]), (-200.0)));
do {
$t1 = $l2 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('g', $__astroCompiler_M, $t2)[1];
$l5 = __f32(__fdiv((__f32($l4 + (16.0))), (116.0)));
$l6 = __f32((__f32(__fdiv((unpack('g', $__astroCompiler_M, $t1)[1]), (500.0)))) + $l5);
$l7 = __f32($l6 * (__f32($l6 * $l6)));
$t3 = ($l7 > (0.008856452070176601));
if ($t3) { break 1; }
$l7 = __f32(__fdiv((__f32((__f32($l6 * (116.0))) + (-16.0))), (903.2963256835938)));
} while (false);
$l6 = __f32($l5 + $l3);
do {
do {
$t4 = ($l4 > (8.000000953674316));
if ($t4) { break 1; }
$l4 = __f32(__fdiv($l4, (903.2963256835938)));
break 2;
} while (false);
$l4 = __f32($l5 * (__f32($l5 * $l5)));
} while (false);
do {
$l5 = __f32($l6 * (__f32($l6 * $l6)));
$t5 = ($l5 > (0.008856452070176601));
if ($t5) { break 1; }
$l5 = __f32(__fdiv((__f32((__f32($l6 * (116.0))) + (-16.0))), (903.2963256835938)));
} while (false);
$t6 = $l2 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l0 + 12; $t8 = unpack('g', $__astroCompiler_M, $t6)[1]; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
__stb($__astroCompiler_M, $t7, pack('g', $t8));
$t9 = $l0 + 4; $t10 = $l4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
__stb($__astroCompiler_M, $t9, pack('g', $t10));
$t11 = $l0 + 8; $t12 = __f32($l5 * (0.8251045346260071)); if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
__stb($__astroCompiler_M, $t11, pack('g', $t12));
$t13 = $l0; $t14 = __f32($l7 * (0.9642956256866455)); if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
__stb($__astroCompiler_M, $t13, pack('g', $t14));
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
