<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8934 {
public static function f8934($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_G0;
$l1 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
C11031::f11031($l1, $l0);
$t0 = C8948::f8948($l1);
$l0 = $t0;
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
