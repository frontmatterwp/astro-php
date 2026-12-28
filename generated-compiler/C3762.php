<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3762 {
public static function f3762($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
do {
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) !== 1);
if ($t1) { break 1; }
$t2 = $l0 + 64; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ($l1 === 0);
if ($t3) { break 1; }
$t4 = $l0 + 60; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C157::f157(unpack('V', $__astroCompiler_M, $t4)[1], 1, $l1);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
