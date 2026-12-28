<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1543 {
public static function f1543($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l2 = ($l0 + 4) & 0xFFFFFFFF;
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 1; } elseif ($t1 === 2) { break 2; } else { break 1; }
} while (false);
C2480::f2480($l2, $l1);
return;
} while (false);
C2480::f2480($l2, $l1);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
