<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4561 {
public static function f4561($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l1 = 0;
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = C4207::f4207(ord($__astroCompiler_M[$t0]));
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$t3 = C3637::f3637($l0);
$l1 = $t3;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
