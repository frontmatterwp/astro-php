<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6102 {
public static function f6102($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$t0 = $l1 + 12; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l2 = ord($__astroCompiler_M[$t0]);
C6015::f6015($l0, $l1);
$t1 = $l0 + 12; $t2 = $l2; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
