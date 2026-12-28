<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11164 {
public static function f11164($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0.0;
$t0 = $l0; $t1 = 1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l2 = unpack('g', $__astroCompiler_M, $t2)[1];
$t3 = $l0 + 4; $t4 = (($l2 == (0.0))) ? (__copysign((0.0), $l2)) : ((($l2 != $l2)) ? (NAN) : (__copysign((1.0), $l2))); if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
__stb($__astroCompiler_M, $t3, pack('g', $t4));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
