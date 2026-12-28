<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C261 {
public static function f261($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
C9504::f9504($l0);
C9505::f9505($l0);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
