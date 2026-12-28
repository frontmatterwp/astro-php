<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5710 {
public static function f5710($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$t0 = $l0 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) + 4294967295) & 0xFFFFFFFF;
$t1 = $l0 + 12; $t2 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroCompiler_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroCompiler_M[$t1 + 3] = chr(($t2 >> 24) & 255);
do {
$t3 = $l1;
if ($t3) { break 1; }
C11753::f11753(1148968, 46, 1149016);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
