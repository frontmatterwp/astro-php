<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6939 {
public static function f6939($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l4 = 0;
$t0 = $l1 + 16; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l1 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
$t2 = ($l3 < $l2);
if ($t2) { break 1; }
$t3 = ($l3 > $l4);
if ($t3) { break 1; }
do {
$t4 = ($l2 === $l4);
if ($t4) { break 1; }
do {
$t5 = ($l2 === 0);
if ($t5) { break 1; }
$t6 = (($l1 + $l2) & 0xFFFFFFFF); if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = (__s32((__s8_32(ord($__astroCompiler_M[$t6])))) <= __s32(4294967231));
if ($t7) { break 3; }
} while (false);
$t8 = ($l3 === $l4);
if ($t8) { break 1; }
$t9 = (($l1 + $l3) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = (__s32((__s8_32(ord($__astroCompiler_M[$t9])))) <= __s32(4294967231));
if ($t10) { break 2; }
} while (false);
$t11 = $l0 + 4; $t12 = ($l3 - $l2) & 0xFFFFFFFF; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0; $t14 = ($l1 + $l2) & 0xFFFFFFFF; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
return;
} while (false);
C11805::f11805($l1, $l4, $l2, $l3, 1161772);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
