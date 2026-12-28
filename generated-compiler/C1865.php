<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1865 {
public static function f1865($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
C1824::f1824($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t0 = $l1 + 36; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 255);
if ($t1) { break 1; }
C1831::f1831($l0, ($l1 + 36) & 0xFFFFFFFF);
} while (false);
do {
$t2 = $l1 + 44; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) === 255);
if ($t3) { break 1; }
C1831::f1831($l0, ($l1 + 44) & 0xFFFFFFFF);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
