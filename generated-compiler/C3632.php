<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3632 {
public static function f3632($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
C3604::f3604($l0);
$l1 = 1;
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 133);
if ($t1) { break 1; }
$t2 = C4418::f4418($l0, 0);
$t3 = $t2;
if ($t3) { break 1; }
$t4 = C4381::f4381($l0, 0);
$l1 = $t4;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
