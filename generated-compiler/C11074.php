<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11074 {
public static function f11074($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0.0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C11024::f11024(($l2 + 4) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l2 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C10898::f10898(($l2 + 20) & 0xFFFFFFFF, 1219208, unpack('g', $__astroCompiler_M, $t0)[1], unpack('g', $__astroCompiler_M, $t1)[1], unpack('g', $__astroCompiler_M, $t2)[1]);
$t3 = $l2 + 20; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('g', $__astroCompiler_M, $t3)[1];
$t4 = $l2 + 24; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = __f32($l3 * (__f32($l3 * $l3)));
$l3 = unpack('g', $__astroCompiler_M, $t4)[1];
$t6 = $l2 + 28; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = __f32($l3 * (__f32($l3 * $l3)));
$l3 = unpack('g', $__astroCompiler_M, $t6)[1];
C10898::f10898(($l2 + 20) & 0xFFFFFFFF, 1219244, $t5, $t7, __f32($l3 * (__f32($l3 * $l3))));
$t8 = $l2 + 20; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$l4 = unpack('P', $__astroCompiler_M, $t8)[1];
$t9 = $l2 + 28; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l3 = unpack('g', $__astroCompiler_M, $t9)[1];
$t10 = $l2 + 16; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l0 + 12; $t12 = unpack('g', $__astroCompiler_M, $t10)[1]; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
__stb($__astroCompiler_M, $t11, pack('g', $t12));
$t13 = $l0 + 8; $t14 = $l3; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
__stb($__astroCompiler_M, $t13, pack('g', $t14));
$t15 = $l0; $t16 = $l4; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
