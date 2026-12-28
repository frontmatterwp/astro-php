<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5529 {
public static function f5529($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
C5426::f5426($l0, 20, $l1);
$t0 = $l0 + 321; $t1 = 3; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255);
C5573::f5573($l0, ($l1 + 8) & 0xFFFFFFFF);
C5445::f5445($l0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
