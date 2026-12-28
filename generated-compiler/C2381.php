<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2381 {
public static function f2381($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 1);
if ($t1) { break 1; }
C2325::f2325($l0, ($l1 + 4) & 0xFFFFFFFF);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
