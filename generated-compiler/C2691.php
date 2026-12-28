<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2691 {
public static function f2691($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
C3455::f3455(($l0 + 340) & 0xFFFFFFFF);
C3454::f3454(($l0 + 224) & 0xFFFFFFFF, $l2);
__copy($__astroCompiler_M, $l0, $l1, 224);
$t0 = $l0 + 352; $t1 = $l3; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
