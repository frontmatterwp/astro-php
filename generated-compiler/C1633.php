<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1633 {
public static function f1633($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 0);
if ($t1) { break 1; }
$t2 = $l1; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) !== 12);
if ($t3) { break 1; }
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = (unpack('V', $__astroCompiler_M, $t4)[1]) + 28; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l0 = ((ord($__astroCompiler_M[$t5])) + 4294967283) & 0xFFFFFFFF;
$t6 = (($l0 & 255) > 2);
if ($t6) { break 1; }
C2933::f2933($l0, $l1, $l0, $l2);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
