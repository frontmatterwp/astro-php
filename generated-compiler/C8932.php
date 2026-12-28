<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8932 {
public static function f8932($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0.0;
do {
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = (((int)(((abs((unpack('g', $__astroCompiler_M, $t0)[1]))) < (1.1920928955078125E-7)))) === 0);
if ($t1) { break 1; }
$t2 = $l0; $t3 = 2143289344; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
} while (false);
do {
do {
$t4 = $l0 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l1 = unpack('g', $__astroCompiler_M, $t4)[1];
$t5 = ((abs($l1)) < (1.1920928955078125E-7));
if ($t5) { break 1; }
$t6 = (((int)(((abs((__f32($l1 + (-100.0))))) < (1.1920928955078125E-7)))) === 0);
if ($t6) { break 2; }
} while (false);
$t7 = $l0; $t8 = 9205357640488583168; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
__st64($__astroCompiler_M, $t7, $t8);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
