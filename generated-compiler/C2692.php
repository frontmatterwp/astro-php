<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2692 {
public static function f2692($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l2 = ($__astroCompiler_G0 - 128) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
__copy($__astroCompiler_M, ($l2 + 12) & 0xFFFFFFFF, ($l1 + 224) & 0xFFFFFFFF, 116);
C3451::f3451(($l0 + 224) & 0xFFFFFFFF, ($l2 + 12) & 0xFFFFFFFF);
__copy($__astroCompiler_M, $l0, $l1, 224);
C2764::f2764(($l1 + 340) & 0xFFFFFFFF);
$__astroCompiler_G0 = ($l2 + 128) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
