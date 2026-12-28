<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4240 {
public static function f4240($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l2 = 0;
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = (($l1 & 255) !== (ord($__astroCompiler_M[$t0])));
if ($t1) { break 1; }
$t2 = C3653::f3653($l0);
$l2 = $t2;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
