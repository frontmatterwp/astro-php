<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11031 {
public static function f11031($l0, $l1) {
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
$t0 = $l2 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = __f32(__fdiv((unpack('g', $__astroCompiler_M, $t0)[1]), (100.0)));
$t1 = $l2; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('g', $__astroCompiler_M, $t1)[1];
do {
do {
$t2 = $l2 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = __f32(__fdiv((unpack('g', $__astroCompiler_M, $t2)[1]), (100.0)));
$t3 = ($l5 <= (0.5));
if ($t3) { break 1; }
$l3 = __f32((__f32($l3 + $l5)) - (__f32($l3 * $l5)));
break 2;
} while (false);
$l3 = __f32($l5 * (__f32($l3 + (1.0))));
} while (false);
$l5 = __f32((__f32($l5 + $l5)) - $l3);
$l4 = __f32((__f32(__fdiv((__f32($l4 - (__f32((floor((__f32(__fdiv($l4, (360.0)))))) * (360.0))))), (360.0)))) * (3.0));
$t4 = C10913::f10913($l5, $l3, __f32($l4 + (1.0)));
$l6 = $t4;
$t5 = C10913::f10913($l5, $l3, $l4);
$l7 = $t5;
$t6 = C10913::f10913($l5, $l3, __f32($l4 + (-1.0)));
$t7 = $l0 + 8; $t8 = $t6; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
__stb($__astroCompiler_M, $t7, pack('g', $t8));
$t9 = $l0 + 4; $t10 = $l7; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
__stb($__astroCompiler_M, $t9, pack('g', $t10));
$t11 = $l0; $t12 = $l6; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
__stb($__astroCompiler_M, $t11, pack('g', $t12));
$t13 = $l2 + 12; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = $l0 + 12; $t15 = unpack('g', $__astroCompiler_M, $t13)[1]; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
__stb($__astroCompiler_M, $t14, pack('g', $t15));
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
