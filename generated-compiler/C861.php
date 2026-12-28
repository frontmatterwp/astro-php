<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C861 {
public static function f861($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$t0 = $l0 + 388; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l2 = ord($__astroCompiler_M[$t0]);
$l0 = ($l0 + 144) & 0xFFFFFFFF;
C11382::f11382($l0, ($l1) ? 1083690 : 1, ($l1) ? 6 : 0);
C11382::f11382($l0, ($l2) ? 1084638 : 1084632, ($l2) ? 14 : 6);
C11382::f11382($l0, 1083767, 8);
C11382::f11382($l0, 1083775, 1);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
