<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5480 {
public static function f5480($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
C5426::f5426($l0, 49, $l1);
C5427::f5427($l0, 0, ($l1 + 36) & 0xFFFFFFFF);
$l2 = ($l1 + 8) & 0xFFFFFFFF;
C5583::f5583($l0, $l2);
C5452::f5452($l0, ($l1 + 16) & 0xFFFFFFFF);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
C5472::f5472($l0, $l1);
C5428::f5428($l0);
do {
$t0 = $l0 + 322; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 1);
if ($t1) { break 1; }
C5861::f5861($l1, 0, $l0);
C5856::f5856($l2, 1, $l0);
C5882::f5882($l2, 1, $l0);
} while (false);
C5445::f5445($l0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
