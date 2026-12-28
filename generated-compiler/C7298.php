<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7298 {
public static function f7298($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 1);
if ($t1) { break 1; }
$s0 = ($l0 + 8) & 0xFFFFFFFF;
return $s0;
} while (false);
C11527::f11527(1197064, 14, 1197096);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
