<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11398 {
public static function f11398($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C11399::f11399(($l3 + 8) & 0xFFFFFFFF, $l0, $l1, $l2);
$t0 = $l3 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l3 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l1 = unpack('V', $__astroCompiler_M, $t1)[1];
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
return ($l2) ? $l1 : 0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
