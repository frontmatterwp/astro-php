<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C284 {
public static function f284($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 0);
if ($t1) { break 1; }
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) === 0);
if ($t3) { break 1; }
C279::f279(($l0 + 4) & 0xFFFFFFFF);
} while (false);
$l0 = ($l0 + 12) & 0xFFFFFFFF;
C9543::f9543($l0);
C9284::f9284($l0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
