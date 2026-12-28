<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10133 {
public static function f10133($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l4 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
C10490::f10490(($l4 + 8) & 0xFFFFFFFF, $l1, $l2, $l3);
__copy($__astroCompiler_M, $l0, ($l4 + 16) & 0xFFFFFFFF, 64);
$__astroCompiler_G0 = ($l4 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
