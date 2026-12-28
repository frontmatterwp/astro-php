<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4493 {
public static function f4493($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$t1 = $l1 + 8; $t2 = __rotl64((unpack('P', $__astroCompiler_M, $t0)[1]), 32); if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
__st64($__astroCompiler_M, $t1, $t2);
do {
$t3 = C3971::f3971(($l1 + 8) & 0xFFFFFFFF);
$l0 = $t3;
$t4 = ($l0 !== 4294967295);
if ($t4) { break 1; }
C11809::f11809(1116596);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
