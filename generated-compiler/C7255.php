<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7255 {
public static function f7255($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
do {
$t0 = C7258::f7258(8, 1024);
$l1 = $t0;
$t1 = $l1;
if ($t1) { break 1; }
C11732::f11732(8, 1024);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = $l1; $t3 = 4294967297; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
__st64($__astroCompiler_M, $t2, $t3);
__copy($__astroCompiler_M, ($l1 + 8) & 0xFFFFFFFF, $l0, 1016);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
