<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1740 {
public static function f1740($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0 + 476; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
C3273::f3273($l0, $l1, $l2);
} while (false);
C3274::f3274(($l0 + 968) & 0xFFFFFFFF, $l1, $l2);
C3275::f3275(($l0 + 456) & 0xFFFFFFFF, $l1, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
