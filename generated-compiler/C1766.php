<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1766 {
public static function f1766($l0, $l1, $l2) {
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
$t2 = ord($__astroCompiler_M[$t1]);
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } else { break 1; }
} while (false);
C1742::f1742($l0, $l3, $l2);
return;
} while (false);
C1792::f1792($l0, $l3, $l2);
return;
} while (false);
C1802::f1802($l0, $l3, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
