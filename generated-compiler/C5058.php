<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5058 {
public static function f5058($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l3 = ($l0 + 4) & 0xFFFFFFFF;
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } else { break 1; }
} while (false);
C4808::f4808($l3, $l1, $l0);
return;
} while (false);
C4933::f4933($l3, $l1, $l0);
return;
} while (false);
C4887::f4887($l1, $l3, 0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
