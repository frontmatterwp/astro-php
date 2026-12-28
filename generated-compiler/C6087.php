<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6087 {
public static function f6087($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('P', $__astroCompiler_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
$t2 = $l0; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
$l3 = unpack('P', $__astroCompiler_M, $t2)[1];
$l4 = __divu64($l3, $l2);
$s0 = __add64($l4, (((int)(((__sub64($l3, (__mul64($l4, $l2)))) !== 0)))));
return $s0;
} while (false);
C11819::f11819(1160468);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
