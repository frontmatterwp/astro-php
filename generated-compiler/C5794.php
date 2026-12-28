<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5794 {
public static function f5794($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0 + 108; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = C5772::f5772(($l0 + 120) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t0)[1]);
return $t1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
