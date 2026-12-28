<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1123 {
public static function f1123($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = ($l3 === 0);
if ($t0) { break 1; }
do {
do {
$t1 = ($l2 > $l3);
if ($t1) { break 1; }
$t2 = ($l2 !== $l3);
if ($t2) { break 2; }
break 3;
} while (false);
$t3 = (($l1 + $l3) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = (__s32((__s8_32(ord($__astroCompiler_M[$t3])))) > __s32(4294967231));
if ($t4) { break 2; }
} while (false);
C11805::f11805($l1, $l2, $l3, $l2, $l4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t5 = $l0 + 4; $t6 = ($l2 - $l3) & 0xFFFFFFFF; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0; $t8 = ($l1 + $l3) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
