<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4508 {
public static function f4508($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
do {
$t0 = ($l0 < 128);
if ($t0) { break 1; }
$t1 = C4474::f4474($l0);
$l0 = $t1;
break 2;
} while (false);
$t2 = $l0 + 1173440; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l0 = ord($__astroCompiler_M[$t2]);
} while (false);
return $l0 & 1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
