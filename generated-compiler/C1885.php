<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1885 {
public static function f1885($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1;
if ($t1) { break 1; }
C11809::f11809(1106588);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l0; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C5782::f5782(((unpack('V', $__astroCompiler_M, $t2)[1]) + 224) & 0xFFFFFFFF, $l1, unpack('V', $__astroCompiler_M, $t3)[1]);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
