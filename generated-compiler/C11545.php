<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11545 {
public static function f11545() {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l0 = 0;
$l1 = 0;
$l0 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l0;
$t0 = 0 + 1280609; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l1 = ord($__astroCompiler_M[$t0]);
$t1 = 0 + 1280609; $t2 = 1; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
$t3 = $l0 + 15; $t4 = $l1; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255);
do {
$t5 = ($l1 !== 1);
if ($t5) { break 1; }
C11521::f11521(0, ($l0 + 15) & 0xFFFFFFFF, 1078976, 1235002, 65, 1235036);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l0 + 16) & 0xFFFFFFFF;
return 1280609;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
