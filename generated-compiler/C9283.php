<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9283 {
public static function f9283($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
C9284::f9284($l0);
C21::f21(($l0 + 12) & 0xFFFFFFFF);
$l0 = ($l0 + 24) & 0xFFFFFFFF;
C9285::f9285($l0);
C9286::f9286($l0);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
