<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4809 {
public static function f4809($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = C4810::f4810(unpack('V', $__astroCompiler_M, $t0)[1]);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = (unpack('V', $__astroCompiler_M, $t2)[1]); if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
C4780::f4780($t1, $l1, ord($__astroCompiler_M[$t3]));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
