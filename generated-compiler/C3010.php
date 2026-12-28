<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3010 {
public static function f3010($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = C3007::f3007($l0);
$t1 = C3434::f3434(($l2 + 224) & 0xFFFFFFFF, $t0, 16);
$l4 = $t1;
$t2 = $l2 + 352; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C1139::f1139(($l3 + 16) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t2)[1], $l1);
$t3 = $l2 + 352; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C2758::f2758(($l3 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t3)[1], ($l3 + 16) & 0xFFFFFFFF, $l4);
$t4 = $l3 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l1 = unpack('V', $__astroCompiler_M, $t4)[1];
do {
$t5 = $l0 + 84; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l2 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l2 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l0 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l2 + 16; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = ($l0 !== (unpack('V', $__astroCompiler_M, $t7)[1]));
if ($t8) { break 1; }
C2731::f2731(($l2 + 8) & 0xFFFFFFFF);
$t9 = $l2 + 12; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l0 = unpack('V', $__astroCompiler_M, $t9)[1];
} while (false);
$t10 = $l2 + 12; $t11 = ($l0 + 1) & 0xFFFFFFFF; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l2 + 8; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l2 = ((unpack('V', $__astroCompiler_M, $t12)[1]) + (($l0 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t13 = $l2 + 4; $t14 = $l1; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l2; $t16 = 0; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
