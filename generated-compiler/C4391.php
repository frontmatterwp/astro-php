<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4391 {
public static function f4391($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l1 = ord($__astroCompiler_M[$t0]);
do {
do {
$t1 = $l0 + 553; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = (((ord($__astroCompiler_M[$t1])) & 1) === 0);
if ($t2) { break 1; }
$l0 = 0;
$t3 = (($l1 & 255) === 25);
if ($t3) { break 2; }
} while (false);
$t4 = C4149::f4149($l1);
$l0 = $t4;
} while (false);
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
