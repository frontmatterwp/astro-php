<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3227 {
public static function f3227($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l1 + 84; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) + 8) & 0xFFFFFFFF;
C1040::f1040($l1);
do {
$t1 = $l0 + 60; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ord($__astroCompiler_M[$t1]);
if ($t2) { break 1; }
$t3 = $l0 + 62; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) !== 1);
if ($t4) { break 1; }
C1039::f1039($l1);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
