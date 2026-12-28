<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4022 {
public static function f4022($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0 + 220; $t1 = 1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255);
C3552::f3552($l0, $l1);
$t2 = $l0 + 220; $t3 = 0; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
