<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4447 {
public static function f4447($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
do {
$t0 = C3601::f3601($l0, 62);
$l3 = $t0;
$t1 = $l3;
if ($t1) { break 1; }
C3552::f3552($l0, 61);
$t2 = $l0 + 296; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) !== 160);
if ($t3) { break 1; }
$t4 = C4463::f4463($l0, $l1, $l2);
$s0 = $t4;
return $s0;
} while (false);
$t5 = C4464::f4464($l0, $l1, $l3, $l2);
return $t5;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
