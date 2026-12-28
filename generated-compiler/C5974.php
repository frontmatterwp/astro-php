<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5974 {
public static function f5974($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
C5984::f5984($l0);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
