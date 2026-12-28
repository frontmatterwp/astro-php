<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11080 {
public static function f11080($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0.0;
$l4 = 0.0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C11024::f11024(($l2 + 4) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l2 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C10898::f10898(($l2 + 20) & 0xFFFFFFFF, 1219812, unpack('g', $__astroCompiler_M, $t0)[1], unpack('g', $__astroCompiler_M, $t1)[1], unpack('g', $__astroCompiler_M, $t2)[1]);
$t3 = $l2 + 20; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = C10915::f10915(unpack('g', $__astroCompiler_M, $t3)[1]);
$l3 = $t4;
$t5 = $l2 + 24; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = C10915::f10915(unpack('g', $__astroCompiler_M, $t5)[1]);
$l4 = $t6;
$t7 = $l2 + 28; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = C10915::f10915(unpack('g', $__astroCompiler_M, $t7)[1]);
$t9 = $l0 + 8; $t10 = $t8; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
__stb($__astroCompiler_M, $t9, pack('g', $t10));
$t11 = $l0 + 4; $t12 = $l4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
__stb($__astroCompiler_M, $t11, pack('g', $t12));
$t13 = $l0; $t14 = $l3; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
__stb($__astroCompiler_M, $t13, pack('g', $t14));
$t15 = $l2 + 16; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = $l0 + 12; $t17 = unpack('g', $__astroCompiler_M, $t15)[1]; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
__stb($__astroCompiler_M, $t16, pack('g', $t17));
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
