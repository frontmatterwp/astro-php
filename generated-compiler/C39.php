<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C39 {
public static function f39($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_G0;
$l3 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C25::f25(($l3 + 8) & 0xFFFFFFFF, $l0, ($l0 + 4) & 0xFFFFFFFF, $l1, $l2);
$t0 = C8::f8(($l3 + 8) & 0xFFFFFFFF);
$l0 = $t0;
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
