<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1667 {
public static function f1667($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
do {
do {
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t1])) + 4294967248) & 0xFFFFFFFF;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } else { break 1; }
} while (false);
C1756::f1756($l0, $l3, $l2);
return;
} while (false);
C1757::f1757($l0, $l3, $l2);
return;
} while (false);
C1758::f1758($l0, $l3, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
