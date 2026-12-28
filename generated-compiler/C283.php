<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C283 {
public static function f283($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l0 = unpack('V', $__astroCompiler_M, $t0)[1];
C260::f260($l0);
C70::f70($l0, 20, 4);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
