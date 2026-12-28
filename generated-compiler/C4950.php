<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4950 {
public static function f4950($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t0)[1], unpack('V', $__astroCompiler_M, $t1)[1]);
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, 1141532, 3);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
