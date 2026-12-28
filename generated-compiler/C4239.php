<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4239 {
public static function f4239($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = C3887::f3887($l1);
$l1 = $t0 & 65535;
$t1 = $l0 + 16; if ($t1 < 0 || $t1 + 2 > $__astroCompiler_N) __oob($t1);
return (int)((($l1 & ((ord($__astroCompiler_M[$t1]) | (ord($__astroCompiler_M[$t1 + 1]) << 8)))) === $l1));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
