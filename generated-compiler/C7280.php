<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7280 {
public static function f7280($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l3 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C7281::f7281($l0, $l1, $l2, 1);
__copy($__astroCompiler_M, ($l3 + 12) & 0xFFFFFFFF, $l0, 36);
$t0 = C7282::f7282(($l3 + 12) & 0xFFFFFFFF, 1);
$l0 = $t0;
$__astroCompiler_G0 = ($l3 + 48) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
