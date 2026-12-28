<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3615 {
public static function f3615($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
C3612::f3612($l1, $l0);
$t0 = C3616::f3616($l0, 0);
$l2 = $t0;
C3614::f3614($l0, $l1);
$__astroCompiler_G0 = ($l1 + 80) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
