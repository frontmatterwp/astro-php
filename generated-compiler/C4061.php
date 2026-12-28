<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4061 {
public static function f4061($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l1 = 0;
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l2 = ord($__astroCompiler_M[$t0]);
$t1 = C4062::f4062($l2);
$t2 = $t1;
if ($t2) { break 1; }
do {
$l2 = $l2 & 255;
$t3 = ($l2 === 107);
if ($t3) { break 1; }
$l1 = 1;
$t4 = ($l2 !== 5);
if ($t4) { break 2; }
$s0 = 0;
return $s0;
} while (false);
$t5 = $l0 + 542; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l1 = (int)(((ord($__astroCompiler_M[$t5])) !== 0));
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
