<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2089 {
public static function f2089($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
do {
$t0 = $l0 + 21; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 0);
if ($t1) { break 1; }
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ($l1 === 0);
if ($t3) { break 2; }
$t4 = $l0 + 16; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = C2647::f2647(((unpack('V', $__astroCompiler_M, $t4)[1]) + 224) & 0xFFFFFFFF, $l1);
$l0 = $t5;
$t6 = $l0; if ($t6 < 0 || $t6 + 2 > $__astroCompiler_N) __oob($t6);
$t7 = $l0; $t8 = ((ord($__astroCompiler_M[$t6]) | (ord($__astroCompiler_M[$t6 + 1]) << 8))) & 65534; if ($t7 < 0 || $t7 + 2 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255);
} while (false);
return;
} while (false);
C11809::f11809(1110676);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
