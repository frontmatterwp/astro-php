<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C737 {
public static function f737($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l2 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
__copy($__astroCompiler_M, ($l2 + 8) & 0xFFFFFFFF, $l1, 40);
C738::f738($l0, ($l2 + 8) & 0xFFFFFFFF);
$__astroCompiler_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
