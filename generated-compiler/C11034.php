<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11034 {
public static function f11034($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C11024::f11024($l2, $l1);
do {
do {
$t0 = $l2 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = __f32(__fdiv((unpack('g', $__astroCompiler_M, $t0)[1]), (100.0)));
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = __f32(__fdiv((unpack('g', $__astroCompiler_M, $t1)[1]), (100.0)));
$l5 = __f32($l3 + $l4);
$t2 = ($l5 >= (1.0));
if ($t2) { break 1; }
$t3 = $l2; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = unpack('g', $__astroCompiler_M, $t3)[1];
$t4 = $l2 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l2 + 28; $t6 = unpack('g', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
__stb($__astroCompiler_M, $t5, pack('g', $t6));
$t7 = $l2 + 20; $t8 = 4776067405946814464; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
__st64($__astroCompiler_M, $t7, $t8);
$t9 = $l2 + 16; $t10 = $l5; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
__stb($__astroCompiler_M, $t9, pack('g', $t10));
C11031::f11031($l0, ($l2 + 16) & 0xFFFFFFFF);
$l4 = __f32((__f32((1.0) - $l3)) - $l4);
$t11 = $l0; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l0; $t13 = __f32($l3 + (__f32($l4 * (unpack('g', $__astroCompiler_M, $t11)[1])))); if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
__stb($__astroCompiler_M, $t12, pack('g', $t13));
$t14 = $l0 + 4; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = $l0 + 4; $t16 = __f32($l3 + (__f32($l4 * (unpack('g', $__astroCompiler_M, $t14)[1])))); if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
__stb($__astroCompiler_M, $t15, pack('g', $t16));
$t17 = $l0 + 8; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = $l0 + 8; $t19 = __f32($l3 + (__f32($l4 * (unpack('g', $__astroCompiler_M, $t17)[1])))); if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
__stb($__astroCompiler_M, $t18, pack('g', $t19));
break 2;
} while (false);
$t20 = $l2 + 12; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = $l0 + 12; $t22 = unpack('g', $__astroCompiler_M, $t20)[1]; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
__stb($__astroCompiler_M, $t21, pack('g', $t22));
$l3 = __f32(__fdiv($l3, $l5));
$t23 = $l0 + 8; $t24 = $l3; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
__stb($__astroCompiler_M, $t23, pack('g', $t24));
$t25 = $l0 + 4; $t26 = $l3; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
__stb($__astroCompiler_M, $t25, pack('g', $t26));
$t27 = $l0; $t28 = $l3; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
__stb($__astroCompiler_M, $t27, pack('g', $t28));
} while (false);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
