<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11715 {
public static function f11715($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
do {
$t0 = $l0;
if ($t0) { break 1; }
$s0 = __mul32((intdiv(strlen($__astroCompiler_M) - 8, 65536)), 65536);
return $s0;
} while (false);
do {
$l1 = __divu($l0, 65536);
$t1 = ($l0 - (__mul32($l1, 65536))) & 0xFFFFFFFF;
if ($t1) { break 1; }
$t2 = (__s32($l0) <= __s32(4294967295));
if ($t2) { break 1; }
do {
$t3 = __grow($__astroCompiler_M, $l1);
$l0 = $t3;
$t4 = ($l0 !== 4294967295);
if ($t4) { break 1; }
$t5 = 0 + 1280612; $t6 = 48; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$s0 = 4294967295;
return $s0;
} while (false);
$s0 = __mul32($l0, 65536);
return $s0;
} while (false);
C11652::f11652();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
