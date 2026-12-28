<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5490 {
public static function f5490($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
C5426::f5426($l0, 54, $l1);
C5452::f5452($l0, ($l1 + 8) & 0xFFFFFFFF);
C5427::f5427($l0, 4096, ($l1 + 28) & 0xFFFFFFFF);
$l2 = ($l1 + 16) & 0xFFFFFFFF;
C5472::f5472($l0, $l2);
C5428::f5428($l0);
do {
$t0 = $l0 + 322; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 1);
if ($t1) { break 1; }
C5861::f5861($l2, 0, $l0);
C5848::f5848($l1, $l0);
} while (false);
C5445::f5445($l0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
