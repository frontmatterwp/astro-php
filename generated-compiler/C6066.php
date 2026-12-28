<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6066 {
public static function f6066($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_G0;
$l3 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C6020::f6020(($l3 + 4) & 0xFFFFFFFF, $l1, $l2);
C6032::f6032(($l3 + 4) & 0xFFFFFFFF);
C6067::f6067($l0, ($l3 + 4) & 0xFFFFFFFF);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
