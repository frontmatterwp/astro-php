<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6645 {
public static function f6645($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
C6647::f6647($l0, $l1, $l2);
$t0 = $l1 + 12; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 12; $t2 = ord($__astroCompiler_M[$t0]); if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
