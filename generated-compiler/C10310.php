<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10310 {
public static function f10310($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_G0;
$l3 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C10337::f10337(($l3 + 8) & 0xFFFFFFFF, $l1);
C8790::f8790($l0, ($l3 + 8) & 0xFFFFFFFF, $l2);
C9323::f9323(($l3 + 8) & 0xFFFFFFFF);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
