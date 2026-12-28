<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5046 {
public static function f5046($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0 + 20; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1) { break 1; }
C4747::f4747(($l1 + 160) & 0xFFFFFFFF, 63);
C4757::f4757(($l0 + 8) & 0xFFFFFFFF, $l1, $l2);
return;
} while (false);
C4757::f4757(($l0 + 8) & 0xFFFFFFFF, $l1, $l2);
C4747::f4747(($l1 + 160) & 0xFFFFFFFF, 63);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
