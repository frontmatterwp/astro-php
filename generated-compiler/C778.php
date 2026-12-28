<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C778 {
public static function f778($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
C772::f772($l0, ($l1 + 8) & 0xFFFFFFFF);
$l2 = ($l0 + 144) & 0xFFFFFFFF;
$t0 = $l1 + 28; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
C11382::f11382($l2, ($l3) ? 1083846 : 1083709, ($l3) ? 3 : 1);
C772::f772($l0, ($l1 + 16) & 0xFFFFFFFF);
C11382::f11382($l2, 1083710, 1);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
