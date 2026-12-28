<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7321 {
public static function f7321($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l2 = ($__astroCompiler_G0 - 1008) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l2; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
C7335::f7335($l2, $l1);
__copy($__astroCompiler_M, $l0, $l2, 1008);
$__astroCompiler_G0 = ($l2 + 1008) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
