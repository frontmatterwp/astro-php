<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3265 {
public static function f3265($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
do {
$t0 = $l1 + 44; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l3;
if ($t1) { break 1; }
C11809::f11809(1106684);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C2859::f2859(($l1 + 32) & 0xFFFFFFFF, $l3, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
