<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11555 {
public static function f11555($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
$t0 = $l0; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('P', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 12; $t2 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroCompiler_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroCompiler_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l1 + 4; $t4 = $l2; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
__st64($__astroCompiler_M, $t3, $t4);
C11534::f11534(($l1 + 4) & 0xFFFFFFFF);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
