<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11645 {
public static function f11645() {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = 0 + 1280476; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) !== 4294967295);
if ($t1) { break 1; }
C11646::f11646();
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
