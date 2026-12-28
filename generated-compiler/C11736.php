<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11736 {
public static function f11736($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$l2 = (((($l1 + 7) & 0xFFFFFFFF) & ((0 - $l1) & 0xFFFFFFFF)) + $l2) & 0xFFFFFFFF;
$l1 = (($l1 > 4)) ? $l1 : 4;
$t0 = ($l2 <= ((2147483648 - $l1) & 0xFFFFFFFF));
if ($t0) { break 1; }
C11769::f11769(1253496, 35, 1253548);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1 = $l0; $t2 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroCompiler_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroCompiler_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0 + 4; $t4 = (((($l1 + $l2) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF) & ((0 - $l1) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
