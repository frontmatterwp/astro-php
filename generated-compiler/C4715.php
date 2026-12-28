<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4715 {
public static function f4715($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
C4716::f4716($l0);
C292::f292($l0);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
