<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4653 {
public static function f4653($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0.0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C11848::f11848(($l2 + 8) & 0xFFFFFFFF, $l0, $l1);
do {
$t0 = $l2 + 8; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 1);
if ($t1) { break 1; }
$t2 = $l2 + 9; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = $l2 + 31; $t4 = ord($__astroCompiler_M[$t2]); if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255);
C11813::f11813(1114800, 43, ($l2 + 31) & 0xFFFFFFFF, 1114892, 1131328);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t5 = $l2 + 16; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$l3 = unpack('e', $__astroCompiler_M, $t5)[1];
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
