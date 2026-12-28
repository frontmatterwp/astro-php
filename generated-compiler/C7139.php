<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7139 {
public static function f7139($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_G0;
$l3 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
$t0 = $l0;
if ($t0) { break 1; }
C11813::f11813(1194848, 14, ($l3 + 15) & 0xFFFFFFFF, 1194756, $l2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
