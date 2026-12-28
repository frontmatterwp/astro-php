<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3101 {
public static function f3101($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = 128;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$l4 = ($l3 + $l1) & 0xFFFFFFFF;
$t1 = $l4; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('P', $__astroCompiler_M, $t1)[1];
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = ($l3 + ((unpack('V', $__astroCompiler_M, $t2)[1]) & (($l1 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t3 = $l1; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$t4 = (((__ctz64((($l5 & ($l5 << (1 & 63))) & -9187201950435737472))) & 0xFFFFFFFF)) >> (3 & 31);
$l5 = unpack('P', $__astroCompiler_M, $t3)[1];
$t5 = ((($t4 + ((((__clz64((($l5 & ($l5 << (1 & 63))) & -9187201950435737472))) & 0xFFFFFFFF)) >> (3 & 31))) & 0xFFFFFFFF) > 7);
if ($t5) { break 1; }
$t6 = $l0 + 8; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l0 + 8; $t8 = ((unpack('V', $__astroCompiler_M, $t6)[1]) + 1) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$l2 = 255;
} while (false);
$t9 = $l4; $t10 = $l2; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
$t11 = (($l1 + 8) & 0xFFFFFFFF); $t12 = $l2; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255);
$t13 = $l0 + 12; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = $l0 + 12; $t15 = ((unpack('V', $__astroCompiler_M, $t13)[1]) + 4294967295) & 0xFFFFFFFF; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
