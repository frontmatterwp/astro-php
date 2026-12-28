<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1934 {
public static function f1934($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = (((((ord($__astroCompiler_M[$t0])) + 4294967261) & 0xFFFFFFFF) & 255) < 2);
if ($t1) { break 1; }
C2013::f2013($l0, $l1);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
