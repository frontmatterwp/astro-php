<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3465 {
public static function f3465($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 36; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t1])) === 255);
if ($t2) { break 1; }
C3407::f3407($l0, ($l1 + 36) & 0xFFFFFFFF);
} while (false);
do {
$t3 = $l1 + 44; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) === 255);
if ($t4) { break 1; }
C3407::f3407($l0, ($l1 + 44) & 0xFFFFFFFF);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
