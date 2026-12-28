<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1785 {
public static function f1785($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1) { break 1; }
C1556::f1556(($l0 + 852) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF, $l2);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
