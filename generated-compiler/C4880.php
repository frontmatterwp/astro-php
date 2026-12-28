<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4880 {
public static function f4880($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0 + 217; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1) { break 1; }
C5201::f5201(($l0 + 160) & 0xFFFFFFFF, 1140676, 2);
return;
} while (false);
$t2 = $l0 + 400; $t3 = 1; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
