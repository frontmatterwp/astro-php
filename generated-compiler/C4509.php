<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4509 {
public static function f4509($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = ($l0 > 127);
if ($t0) { break 1; }
$t1 = $l0 + 1173440; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$s0 = ((ord($__astroCompiler_M[$t1])) & 2) >> (1 & 31);
return $s0;
} while (false);
C11779::f11779($l0, 128, 1118116);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
