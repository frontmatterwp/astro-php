<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5049 {
public static function f5049($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t0)[1], unpack('V', $__astroCompiler_M, $t1)[1]);
C4754::f4754($l1);
$t2 = $l0 + 12; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l0 = ord($__astroCompiler_M[$t2]);
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, ($l0) ? 1140531 : 1140526, ($l0) ? 4 : 5);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
