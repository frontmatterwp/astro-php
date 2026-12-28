<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3216 {
public static function f3216($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
do {
$t0 = $l0 + 16; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1;
if ($t1) { break 1; }
C11819::f11819(1110712);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = $l0 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
return __divu((unpack('V', $__astroCompiler_M, $t2)[1]), $l1);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
