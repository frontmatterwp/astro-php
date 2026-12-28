<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2527 {
public static function f2527($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
do {
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t1])) + 4294967248) & 0xFFFFFFFF;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 2; } else { break 1; }
} while (false);
C2606::f2606($l2, $l1);
return;
} while (false);
C1547::f1547($l2, $l1);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
