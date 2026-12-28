<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5210 {
public static function f5210() {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l0 = 0;
$l1 = 0;
$l0 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l0;
C3382::f3382(($l0 + 8) & 0xFFFFFFFF, 8, 456, 0);
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$__astroCompiler_G0 = ($l0 + 16) & 0xFFFFFFFF;
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
