<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3659 {
public static function f3659($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_G0;
$l5 = 0;
$l5 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
C3658::f3658(($l5 + 4) & 0xFFFFFFFF, $l3, $l4);
C7096::f7096($l0, ($l5 + 4) & 0xFFFFFFFF, $l1, $l2);
$__astroCompiler_G0 = ($l5 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
