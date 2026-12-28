<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2534 {
public static function f2534($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = ((unpack('V', $__astroCompiler_M, $t0)[1]) + 8) & 0xFFFFFFFF;
do {
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t1])) !== 1);
if ($t2) { break 1; }
C2535::f2535($l2, $l1);
return;
} while (false);
C1541::f1541($l2, $l1);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
