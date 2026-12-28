<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1599 {
public static function f1599($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0 + 848; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 1);
if ($t1) { break 1; }
C3209::f3209(($l0 + 720) & 0xFFFFFFFF, $l1, $l0);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
