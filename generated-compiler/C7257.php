<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7257 {
public static function f7257($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
C11736::f11736(($l4 + 8) & 0xFFFFFFFF, $l0, $l1);
do {
$t0 = $l4 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l0 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l4 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = C7258::f7258($l0, $l5);
$l1 = $t2;
$t3 = $l1;
if ($t3) { break 1; }
C11732::f11732($l0, $l5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t4 = $l1; $t5 = 4294967297; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
$__astroCompiler_G0 = ($l4 + 16) & 0xFFFFFFFF;
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
