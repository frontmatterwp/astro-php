<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1635 {
public static function f1635($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
do {
$t0 = $l0 + 17; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 2);
if ($t1) { break 1; }
do {
$t2 = $l1; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l3 = ord($__astroCompiler_M[$t2]);
$t3 = ($l3 === 23);
if ($t3) { break 1; }
$t4 = ($l3 !== 12);
if ($t4) { break 2; }
C2908::f2908($l0, $l1, $l2);
return;
} while (false);
C3003::f3003($l0, $l0, $l1, $l2);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
