<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4190 {
public static function f4190($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l0 = ord($__astroCompiler_M[$t0]);
$t1 = ($l0 !== 10);
if ($t1) { break 1; }
$s0 = 2;
return $s0;
} while (false);
do {
do {
$t2 = ($l0 === 35);
if ($t2) { break 1; }
$t3 = ($l0 === 82);
if ($t3) { break 2; }
C11753::f11753(1113514, 40, 1115392);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$s0 = 0;
return $s0;
} while (false);
return 1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
