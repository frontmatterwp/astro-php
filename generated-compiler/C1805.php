<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1805 {
public static function f1805($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
C1806::f1806($l0);
C1807::f1807(($l0 + 12) & 0xFFFFFFFF);
$t0 = $l0 + 24; $t1 = 0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
