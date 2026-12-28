<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7 {
public static function f7() {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G1;
do {
$t0 = (($__astroCompiler_G1 + 1280496) & 0xFFFFFFFF); if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 0);
if ($t1) { break 1; }
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = (($__astroCompiler_G1 + 1280496) & 0xFFFFFFFF); $t3 = 1; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
C6::f6();
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
