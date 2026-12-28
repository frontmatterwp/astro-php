<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3915 {
public static function f3915($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_G0;
$l6 = 0;
$l6 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
C7094::f7094(($l6 + 4) & 0xFFFFFFFF, $l3, $l1, $l2);
C3500::f3500($l0, $l1, $l2, ($l6 + 4) & 0xFFFFFFFF, $l4, $l5);
$__astroCompiler_G0 = ($l6 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
