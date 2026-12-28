<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2506 {
public static function f2506($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = (($l2 & 255) === 255);
if ($t0) { break 1; }
C1409::f1409($l0, $l2, $l3);
return;
} while (false);
$t1 = $l0; $t2 = 255; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
