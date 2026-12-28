<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2799 {
public static function f2799($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l2 + 352; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
C1154::f1154(($l3 + 16) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t0)[1], $l0, $l1);
C1414::f1414(($l3 + 8) & 0xFFFFFFFF, 23, 0, 0, ($l3 + 16) & 0xFFFFFFFF, $l2);
$t1 = $l3 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = unpack('V', $__astroCompiler_M, $t1)[1];
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
