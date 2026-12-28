<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5772 {
public static function f5772($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = C5773::f5773(($l0 + 56) & 0xFFFFFFFF, $l1);
$t1 = $t0; if ($t1 < 0 || $t1 + 2 > $__astroCompiler_N) __oob($t1);
return (ord($__astroCompiler_M[$t1]) | (ord($__astroCompiler_M[$t1 + 1]) << 8));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
