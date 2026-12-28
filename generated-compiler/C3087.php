<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3087 {
public static function f3087($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = ($l4 < $l3);
if ($t0) { break 1; }
$t1 = ($l4 > $l2);
if ($t1) { break 1; }
do {
$t2 = ($l3 === $l2);
if ($t2) { break 1; }
do {
$t3 = ($l3 === 0);
if ($t3) { break 1; }
$t4 = (($l1 + $l3) & 0xFFFFFFFF); if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = (__s32((__s8_32(ord($__astroCompiler_M[$t4])))) <= __s32(4294967231));
if ($t5) { break 3; }
} while (false);
$t6 = ($l4 === $l2);
if ($t6) { break 1; }
$t7 = (($l1 + $l4) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = (__s32((__s8_32(ord($__astroCompiler_M[$t7])))) <= __s32(4294967231));
if ($t8) { break 2; }
} while (false);
$t9 = $l0 + 4; $t10 = ($l4 - $l3) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0; $t12 = ($l1 + $l3) & 0xFFFFFFFF; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
return;
} while (false);
C11805::f11805($l1, $l2, $l3, $l4, $l5);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
