<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1180 {
public static function f1180($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
C1313::f1313($l1, 0, $l3);
C1308::f1308($l0, $l1, 0, $l3);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
