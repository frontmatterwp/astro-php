<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4717 {
public static function f4717($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
C5936::f5936(($l0 + 12) & 0xFFFFFFFF);
C292::f292($l0);
C4718::f4718(($l0 + 40) & 0xFFFFFFFF);
C5934::f5934(($l0 + 56) & 0xFFFFFFFF);
C5929::f5929(($l0 + 80) & 0xFFFFFFFF);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
