<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3451 {
public static function f3451($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
__copy($__astroCompiler_M, $l0, $l1, 84);
do {
$t0 = $l1 + 96; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 0);
if ($t1) { break 1; }
C3452::f3452(($l1 + 96) & 0xFFFFFFFF);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
