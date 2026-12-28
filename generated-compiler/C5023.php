<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5023 {
public static function f5023($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
C5022::f5022(($l0 + 8) & 0xFFFFFFFF, $l1, $l2);
$l1 = ($l1 + 160) & 0xFFFFFFFF;
C4747::f4747($l1, 46);
$t0 = $l0 + 24; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 28; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
C5201::f5201($l1, unpack('V', $__astroCompiler_M, $t0)[1], unpack('V', $__astroCompiler_M, $t1)[1]);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
