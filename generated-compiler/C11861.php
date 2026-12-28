<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11861 {
public static function f11861($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1) { break 1; }
$t2 = C11799::f11799($l1, 1280114, 5);
$s0 = $t2;
return $s0;
} while (false);
$t3 = C11799::f11799($l1, 1280119, 4);
return $t3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
