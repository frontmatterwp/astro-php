<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11611 {
public static function f11611($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0; $t1 = 255; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
