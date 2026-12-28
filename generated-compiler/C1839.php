<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1839 {
public static function f1839($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = (((ord($__astroCompiler_M[$t0])) & 126) === 64);
if ($t1) { break 1; }
$t2 = C2023::f2023($l1);
C1836::f1836($l0, $t2);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
