<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2621 {
public static function f2621($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l3 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C6855::f6855(($l3 + 12) & 0xFFFFFFFF, $l2);
__copy($__astroCompiler_M, $l0, $l1, 68);
__copy($__astroCompiler_M, $l1, ($l3 + 12) & 0xFFFFFFFF, 68);
$__astroCompiler_G0 = ($l3 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
