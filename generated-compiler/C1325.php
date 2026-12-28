<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1325 {
public static function f1325($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_G0;
$l3 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C1322::f1322($l3, $l0, $l1);
$t0 = C1323::f1323($l3);
C1326::f1326($t0, $l2);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
