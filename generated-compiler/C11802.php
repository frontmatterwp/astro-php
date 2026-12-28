<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11802 {
public static function f11802($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ((unpack('V', $__astroCompiler_M, $t1)[1]) !== 1);
if ($t2) { break 1; }
$t3 = $l0 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C11770::f11770($l3, unpack('V', $__astroCompiler_M, $t3)[1], $l1, $l2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11770::f11770(0, $l3, $l1, $l2);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
