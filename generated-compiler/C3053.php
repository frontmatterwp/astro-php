<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3053 {
public static function f3053($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = ($l0 & 255) + 1111776; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
return ord($__astroCompiler_M[$t0]);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
