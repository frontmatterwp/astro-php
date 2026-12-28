<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5576 {
public static function f5576($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
C5426::f5426($l0, 31, $l1);
$t0 = $l0 + 321; $t1 = 2; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255);
C5511::f5511($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t2 = $l1 + 36; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) === 255);
if ($t3) { break 1; }
C5452::f5452($l0, ($l1 + 36) & 0xFFFFFFFF);
} while (false);
C5445::f5445($l0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
