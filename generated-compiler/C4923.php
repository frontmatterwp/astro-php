<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4923 {
public static function f4923($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l4 = 0;
$l5 = 0;
$l4 = ($l1 + 160) & 0xFFFFFFFF;
C4747::f4747($l4, 40);
C4747::f4747($l4, 60);
$l5 = ($l0 + 8) & 0xFFFFFFFF;
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 17);
if ($t1) { break 1; }
C4769::f4769($l1);
} while (false);
C4757::f4757($l5, $l1, $l3);
C4747::f4747($l4, 62);
C4759::f4759(($l0 + 16) & 0xFFFFFFFF, $l1, 22, $l3);
C4747::f4747($l4, 41);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
