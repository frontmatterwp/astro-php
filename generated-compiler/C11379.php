<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11379 {
public static function f11379($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$l0 = ($l0 + 4294967295) & 0xFFFFFFFF;
$t0 = ($l0 < 6);
if ($t0) { break 1; }
C11753::f11753(1221248, 40, 1221288);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1 = $l0 + 1221696; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
return ord($__astroCompiler_M[$t1]);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
