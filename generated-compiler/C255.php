<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C255 {
public static function f255($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l2 = ($__astroCompiler_G0 - 816) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C4846::f4846(($l2 + 8) & 0xFFFFFFFF);
C5009::f5009($l1, ($l2 + 8) & 0xFFFFFFFF, 4);
__copy($__astroCompiler_M, ($l2 + 412) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF, 404);
C4843::f4843($l0, ($l2 + 412) & 0xFFFFFFFF);
$__astroCompiler_G0 = ($l2 + 816) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
