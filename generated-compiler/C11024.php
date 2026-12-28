<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11024 {
public static function f11024($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0.0;
$t0 = $l1 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('g', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 12; $t2 = (($l2 == $l2)) ? $l2 : (0.0); if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
__stb($__astroCompiler_M, $t1, pack('g', $t2));
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l2 = unpack('g', $__astroCompiler_M, $t3)[1];
$t4 = $l0 + 8; $t5 = (($l2 == $l2)) ? $l2 : (0.0); if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
__stb($__astroCompiler_M, $t4, pack('g', $t5));
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l2 = unpack('g', $__astroCompiler_M, $t6)[1];
$t7 = $l0 + 4; $t8 = (($l2 == $l2)) ? $l2 : (0.0); if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
__stb($__astroCompiler_M, $t7, pack('g', $t8));
$t9 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l2 = unpack('g', $__astroCompiler_M, $t9)[1];
$t10 = $l0; $t11 = (($l2 == $l2)) ? $l2 : (0.0); if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
__stb($__astroCompiler_M, $t10, pack('g', $t11));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
