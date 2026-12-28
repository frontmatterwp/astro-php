<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10233 {
public static function f10233($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = C7570::f7570($l2, unpack('g', $__astroCompiler_M, $t0)[1], unpack('g', $__astroCompiler_M, $t1)[1]);
return $t2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
