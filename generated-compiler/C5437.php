<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5437 {
public static function f5437($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
C5426::f5426($l0, 173, $l1);
C5427::f5427($l0, 0, ($l1 + 64) & 0xFFFFFFFF);
C5910::f5910($l1, $l0);
C5564::f5564($l0, ($l1 + 8) & 0xFFFFFFFF);
C5425::f5425($l0, ($l1 + 36) & 0xFFFFFFFF);
do {
$t0 = $l1 + 44; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 255);
if ($t1) { break 1; }
C5425::f5425($l0, ($l1 + 44) & 0xFFFFFFFF);
} while (false);
do {
$t2 = $l1 + 52; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) === 255);
if ($t3) { break 1; }
C5425::f5425($l0, ($l1 + 52) & 0xFFFFFFFF);
} while (false);
C5428::f5428($l0);
C5445::f5445($l0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
