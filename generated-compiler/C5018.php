<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5018 {
public static function f5018($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, 1141684, 7);
C5019::f5019(($l0 + 8) & 0xFFFFFFFF, $l1, $l2);
do {
$t0 = $l0 + 16; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l0 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l0 === 0);
if ($t1) { break 1; }
C4771::f4771($l0, $l1, $l2);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
