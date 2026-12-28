<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11566 {
public static function f11566($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l1;
if ($t0) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
return (int)(((ord($__astroCompiler_M[$t1])) === 47));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
