<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5026 {
public static function f5026($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l3 = ($l0 + 4) & 0xFFFFFFFF;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 1);
if ($t1) { break 1; }
C4887::f4887($l1, $l3, 0);
return;
} while (false);
C4770::f4770($l3, $l1, $l0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
