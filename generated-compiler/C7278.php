<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7278 {
public static function f7278($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l3 = ($__astroCompiler_G0 - 1008) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C7321::f7321($l3, $l2);
C7322::f7322($l3, 0, $l1, $l2);
__copy($__astroCompiler_M, $l0, $l3, 1008);
$__astroCompiler_G0 = ($l3 + 1008) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
