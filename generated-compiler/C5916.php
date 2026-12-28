<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5916 {
public static function f5916($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
C5426::f5426($l0, 147, $l1);
$t0 = $l0 + 321; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l2 = ord($__astroCompiler_M[$t0]);
$t1 = $l0 + 321; $t2 = ($l2) ? ($l2 | 16) : 17; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
C5907::f5907($l0, ($l1 + 8) & 0xFFFFFFFF);
C5438::f5438($l0, ($l1 + 16) & 0xFFFFFFFF);
C5445::f5445($l0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
