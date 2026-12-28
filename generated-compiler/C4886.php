<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4886 {
public static function f4886($l0, $l1) {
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
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l1 = (__s32((($l3 - (unpack('V', $__astroCompiler_M, $t1)[1])) & 0xFFFFFFFF)) >> (4 & 31)) & 0xFFFFFFFF;
$l4 = ($l3 + $l1) & 0xFFFFFFFF;
$t2 = $l4; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('P', $__astroCompiler_M, $t2)[1];
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = ($l3 + ((($l1 + 4294967288) & 0xFFFFFFFF) & (unpack('V', $__astroCompiler_M, $t3)[1]))) & 0xFFFFFFFF;
$t4 = $l3; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
$t5 = (((__ctz64((($l5 & ($l5 << (1 & 63))) & -9187201950435737472))) & 0xFFFFFFFF)) >> (3 & 31);
$l5 = unpack('P', $__astroCompiler_M, $t4)[1];
$t6 = ((($t5 + ((((__clz64((($l5 & ($l5 << (1 & 63))) & -9187201950435737472))) & 0xFFFFFFFF)) >> (3 & 31))) & 0xFFFFFFFF) > 7);
if ($t6) { break 1; }
$t7 = $l0 + 8; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l0 + 8; $t9 = ((unpack('V', $__astroCompiler_M, $t7)[1]) + 1) & 0xFFFFFFFF; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$l2 = 255;
} while (false);
$t10 = $l4; $t11 = $l2; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255);
$t12 = (($l3 + 8) & 0xFFFFFFFF); $t13 = $l2; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255);
$t14 = $l0 + 12; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = $l0 + 12; $t16 = ((unpack('V', $__astroCompiler_M, $t14)[1]) + 4294967295) & 0xFFFFFFFF; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
