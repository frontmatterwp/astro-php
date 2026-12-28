<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5174 {
public static function f5174($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = ($l1 !== $l3);
if ($t0) { break 1; }
do {
$l1 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$t1 = ($l1 === 0);
if ($t1) { break 1; }
__copy($__astroCompiler_M, $l2, $l0, $l1);
} while (false);
return;
} while (false);
C11753::f11753(1143608, 40, 1143648);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
