<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5845 {
public static function f5845($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l2 = 0;
do {
$t0 = ($l0 === 0);
if ($t0) { break 1; }
$t1 = ($l1 < 2);
if ($t1) { break 1; }
$t2 = $l0; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) !== 48);
if ($t3) { break 1; }
$t4 = $l0 + 1; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l2 = (int)((((((ord($__astroCompiler_M[$t4])) + 4294967248) & 0xFFFFFFFF) & 255) < 10));
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
