<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3761 {
public static function f3761($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l0 = unpack('V', $__astroCompiler_M, $t0)[1];
C3759::f3759($l0);
C3694::f3694(($l0 + 12) & 0xFFFFFFFF);
C3758::f3758(($l0 + 24) & 0xFFFFFFFF);
C3758::f3758(($l0 + 36) & 0xFFFFFFFF);
C3758::f3758(($l0 + 48) & 0xFFFFFFFF);
C3758::f3758(($l0 + 60) & 0xFFFFFFFF);
C3758::f3758(($l0 + 72) & 0xFFFFFFFF);
C70::f70($l0, 88, 4);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
