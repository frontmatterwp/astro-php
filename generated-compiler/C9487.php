<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9487 {
public static function f9487($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 0);
if ($t1) { break 1; }
C7468::f7468(($l0 + 4) & 0xFFFFFFFF);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
