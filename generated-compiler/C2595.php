<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2595 {
public static function f2595($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
C2493::f2493($l1, 1096133, 5);
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 255);
if ($t1) { break 1; }
C2540::f2540(($l0 + 8) & 0xFFFFFFFF, $l1);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
