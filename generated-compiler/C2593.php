<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2593 {
public static function f2593($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1) { break 1; }
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C2540::f2540(((unpack('V', $__astroCompiler_M, $t2)[1]) + 8) & 0xFFFFFFFF, $l1);
return;
} while (false);
$t3 = C1966::f1966($l0);
C2528::f2528($t3, $l1);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
