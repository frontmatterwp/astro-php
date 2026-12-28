<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5477 {
public static function f5477($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
C5426::f5426($l0, 46, $l1);
$l2 = ($l1 + 8) & 0xFFFFFFFF;
C5472::f5472($l0, $l2);
C5452::f5452($l0, ($l1 + 16) & 0xFFFFFFFF);
do {
$t0 = $l0 + 322; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 1);
if ($t1) { break 1; }
C5861::f5861($l2, 0, $l0);
} while (false);
C5445::f5445($l0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
