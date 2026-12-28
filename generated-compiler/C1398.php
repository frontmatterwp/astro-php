<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1398 {
public static function f1398($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = ((__divs32((((unpack('V', $__astroCompiler_M, $t1)[1]) - (unpack('V', $__astroCompiler_M, $t2)[1])) & 0xFFFFFFFF), 36)) + 1) & 0xFFFFFFFF;
C2406::f2406($l0, ($l1) ? $l1 : 4294967295);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
