<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2025 {
public static function f2025($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
C1820::f1820($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t0 = $l1 + 16; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
C1816::f1816($l0, ($l2 + 8) & 0xFFFFFFFF);
} while (false);
$t2 = $l1 + 24; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C1856::f1856($l0, unpack('V', $__astroCompiler_M, $t2)[1]);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
