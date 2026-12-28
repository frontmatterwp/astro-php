<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4790 {
public static function f4790($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
C4759::f4759(($l0 + 8) & 0xFFFFFFFF, $l1, 19, $l3 & 2);
do {
$t0 = $l0 + 44; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 0);
if ($t1) { break 1; }
C4747::f4747(($l1 + 160) & 0xFFFFFFFF, 63);
} while (false);
C4747::f4747(($l1 + 160) & 0xFFFFFFFF, 46);
C4777::f4777(($l0 + 16) & 0xFFFFFFFF, $l1, $l1);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
