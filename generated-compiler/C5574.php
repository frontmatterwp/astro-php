<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5574 {
public static function f5574($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 16);
if ($t1) { break 1; }
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = unpack('V', $__astroCompiler_M, $t2)[1];
C5426::f5426($l0, 30, $l1);
C5572::f5572($l0, ($l1 + 8) & 0xFFFFFFFF);
C5452::f5452($l0, ($l1 + 16) & 0xFFFFFFFF);
C5445::f5445($l0);
return;
} while (false);
$t3 = C5601::f5601($l1);
C5572::f5572($l0, $t3);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
