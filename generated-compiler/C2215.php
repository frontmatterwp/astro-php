<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2215 {
public static function f2215($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 64);
if ($t1) { break 1; }
$t2 = C1909::f1909($l1);
C2091::f2091($l0, $t2);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
