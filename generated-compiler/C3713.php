<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3713 {
public static function f3713($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = (((unpack('V', $__astroCompiler_M, $t0)[1]) + $l1) & 0xFFFFFFFF); if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l3 = ord($__astroCompiler_M[$t1]);
C1218::f1218($l0, $l1, $l2);
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
