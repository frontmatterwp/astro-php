<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11550 {
public static function f11550($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = C11631::f11631($l0, $l1);
$t1 = $l2 + 4; $t2 = $t0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroCompiler_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroCompiler_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l2 + 16; $t4 = (13 << (32 & 63)) | ((($l2 + 4) & 0xFFFFFFFF)); if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
__st64($__astroCompiler_M, $t3, $t4);
C11548::f11548(($l2 + 8) & 0xFFFFFFFF, ($l2 + 31) & 0xFFFFFFFF, 1078726, ($l2 + 16) & 0xFFFFFFFF);
C9493::f9493(($l2 + 8) & 0xFFFFFFFF);
C11543::f11543();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
