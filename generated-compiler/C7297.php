<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7297 {
public static function f7297($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 1);
if ($t1) { break 1; }
$t2 = $l0 + 984; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$s0 = ord($__astroCompiler_M[$t2]);
return $s0;
} while (false);
C11527::f11527(1197064, 14, 1197080);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
