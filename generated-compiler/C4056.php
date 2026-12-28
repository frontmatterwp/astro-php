<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4056 {
public static function f4056($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 88);
if ($t1) { break 1; }
$s0 = 0;
return $s0;
} while (false);
do {
$t2 = $l0 + 553; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = (((ord($__astroCompiler_M[$t2])) & 2) === 0);
if ($t3) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$t4 = C3615::f3615($l0);
return $t4;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
