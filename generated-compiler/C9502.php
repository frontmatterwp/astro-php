<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9502 {
public static function f9502($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
C9503::f9503(($l0 + 124) & 0xFFFFFFFF);
C9283::f9283(($l0 + 136) & 0xFFFFFFFF);
do {
$t0 = $l0 + 184; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
$l0 = ($l0 + 184) & 0xFFFFFFFF;
C9504::f9504($l0);
C9505::f9505($l0);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
