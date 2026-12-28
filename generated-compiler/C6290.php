<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6290 {
public static function f6290($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l2 = ord($__astroCompiler_M[$t0]);
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l3 = ord($__astroCompiler_M[$t1]);
$l4 = (int)((($l2 & $l3) === 255));
do {
$t2 = ($l2 === 255);
if ($t2) { break 1; }
$t3 = (($l3 & 255) === 255);
if ($t3) { break 1; }
$t4 = C6291::f6291($l0, $l1);
$l4 = $t4;
} while (false);
return $l4;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
