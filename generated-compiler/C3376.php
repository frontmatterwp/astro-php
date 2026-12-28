<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3376 {
public static function f3376($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = ($l1 !== $l3);
if ($t0) { break 1; }
do {
$t1 = ($l1 === 0);
if ($t1) { break 1; }
__copy($__astroCompiler_M, $l0, $l2, $l1);
} while (false);
return;
} while (false);
C11835::f11835($l1, $l3, $l4);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
