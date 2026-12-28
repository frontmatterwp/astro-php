<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C379 {
public static function f379($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = $l1 + 66; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = $l0; $t3 = (ord($__astroCompiler_M[$t0])) | (ord($__astroCompiler_M[$t1])); if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
C422::f422($l0, $l1, $l0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
