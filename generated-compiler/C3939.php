<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3939 {
public static function f3939($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l3 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C4271::f4271(($l3 + 8) & 0xFFFFFFFF, $l1, 1, $l2);
do {
$t0 = $l3 + 92; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 2);
if ($t1) { break 1; }
__copy($__astroCompiler_M, $l0, ($l3 + 8) & 0xFFFFFFFF, 88);
$__astroCompiler_G0 = ($l3 + 96) & 0xFFFFFFFF;
return;
} while (false);
C11753::f11753(1113514, 40, 1115504);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
