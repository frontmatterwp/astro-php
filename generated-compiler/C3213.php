<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3213 {
public static function f3213($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
do {
do {
$t0 = $l0 + 36; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1) { break 1; }
$t2 = $l0 + 38; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = (((ord($__astroCompiler_M[$t2])) & 1) === 0);
if ($t3) { break 2; }
} while (false);
do {
$t4 = $l2 + 340; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = (unpack('V', $__astroCompiler_M, $t4)[1]); if ($t5 < 0 || $t5 + 2 > $__astroCompiler_N) __oob($t5);
$l3 = (ord($__astroCompiler_M[$t5]) | (ord($__astroCompiler_M[$t5 + 1]) << 8));
$t6 = ($l3 > 19);
if ($t6) { break 1; }
$t7 = ((1 << ($l3 & 31)) & 0xFFFFFFFF) & 565248;
if ($t7) { break 2; }
} while (false);
$t8 = C3073::f3073($l0, ($l1 + 8) & 0xFFFFFFFF, $l2);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
