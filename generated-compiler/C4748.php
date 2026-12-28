<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4748 {
public static function f4748($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0 + 217; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1) { break 1; }
C4747::f4747(($l0 + 160) & 0xFFFFFFFF, 32);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
