<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5905 {
public static function f5905($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
C5426::f5426($l0, 56, $l1);
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 255);
if ($t1) { break 1; }
C5452::f5452($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
C5535::f5535($l0, ($l1 + 16) & 0xFFFFFFFF);
C5445::f5445($l0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
