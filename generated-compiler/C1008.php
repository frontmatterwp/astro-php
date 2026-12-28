<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1008 {
public static function f1008($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l1 = 1280528;
do {
$t0 = 16 + 1280528; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1) { break 1; }
$t2 = C1163::f1163(1280528, $l0);
$l1 = $t2;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
