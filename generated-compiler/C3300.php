<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3300 {
public static function f3300($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l1 + 72; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1) { break 1; }
$t2 = $l1 + 60; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = (((ord($__astroCompiler_M[$t2])) & 255) === 2);
if ($t3) { break 1; }
C2751::f2751($l0, ($l1 + 32) & 0xFFFFFFFF, $l2);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
