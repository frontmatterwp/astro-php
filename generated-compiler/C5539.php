<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5539 {
public static function f5539($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
C5426::f5426($l0, 151, $l1);
C5926::f5926($l1, $l0);
C5564::f5564($l0, ($l1 + 8) & 0xFFFFFFFF);
C5427::f5427($l0, 0, ($l1 + 52) & 0xFFFFFFFF);
do {
$t0 = $l1 + 36; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
C5429::f5429($l0, $l2);
} while (false);
C5425::f5425($l0, ($l1 + 40) & 0xFFFFFFFF);
C5428::f5428($l0);
do {
$t2 = $l0 + 322; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) !== 1);
if ($t3) { break 1; }
C5889::f5889($l1, $l0);
} while (false);
C5445::f5445($l0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
