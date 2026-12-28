<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3566 {
public static function f3566($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = (unpack('V', $__astroCompiler_M, $t0)[1]); if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
C3939::f3939($l0, $l2, ord($__astroCompiler_M[$t1]));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
