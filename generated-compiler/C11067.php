<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11067 {
public static function f11067($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C11024::f11024(($l2 + 4) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l2 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C10898::f10898(($l2 + 20) & 0xFFFFFFFF, 1219740, unpack('g', $__astroCompiler_M, $t0)[1], unpack('g', $__astroCompiler_M, $t1)[1], unpack('g', $__astroCompiler_M, $t2)[1]);
$t3 = $l2 + 20; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('g', $__astroCompiler_M, $t3)[1];
$t4 = $l2 + 24; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l4 = unpack('g', $__astroCompiler_M, $t4)[1];
$t5 = $l2 + 28; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l5 = unpack('g', $__astroCompiler_M, $t5)[1];
$t6 = $l2 + 16; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l0 + 12; $t8 = unpack('g', $__astroCompiler_M, $t6)[1]; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
__stb($__astroCompiler_M, $t7, pack('g', $t8));
$t9 = C11696::f11696(abs($l5), 0.45470693707466125);
$l6 = $t9;
$t10 = $l0 + 8; $t11 = (($l5 < (0.0))) ? (-$l6) : $l6; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
__stb($__astroCompiler_M, $t10, pack('g', $t11));
$t12 = C11696::f11696(abs($l4), 0.45470693707466125);
$l5 = $t12;
$t13 = $l0 + 4; $t14 = (($l4 < (0.0))) ? (-$l5) : $l5; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
__stb($__astroCompiler_M, $t13, pack('g', $t14));
$t15 = C11696::f11696(abs($l3), 0.45470693707466125);
$l4 = $t15;
$t16 = $l0; $t17 = (($l3 < (0.0))) ? (-$l4) : $l4; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
__stb($__astroCompiler_M, $t16, pack('g', $t17));
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
