<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4728 {
public static function f4728($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l8 = 0;
$l8 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l8;
C7095::f7095(($l8 + 8) & 0xFFFFFFFF, $l3, $l4, $l1, $l2);
$t0 = $l8 + 72; $t1 = $l7; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
C4682::f4682($l0, $l1, $l2, ($l8 + 8) & 0xFFFFFFFF, $l5, $l6);
$__astroCompiler_G0 = ($l8 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
