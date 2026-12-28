<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4983 {
public static function f4983($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
C4745::f4745($l1);
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
C4833::f4833($l1, unpack('V', $__astroCompiler_M, $t0)[1]);
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, 1141981, 20);
C4808::f4808(($l0 + 8) & 0xFFFFFFFF, $l1, $l1);
C4880::f4880($l1);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
