<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1436 {
public static function f1436($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l5 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l1 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
do {
$t2 = (($l2 & 255) !== 4);
if ($t2) { break 1; }
$l2 = 64;
$t3 = $l1 + 352; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l3; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l3 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l3 + 8; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = $l3 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = C2782::f2782(unpack('V', $__astroCompiler_M, $t3)[1], unpack('V', $__astroCompiler_M, $t4)[1], unpack('V', $__astroCompiler_M, $t5)[1], ord($__astroCompiler_M[$t6]), unpack('V', $__astroCompiler_M, $t7)[1]);
$l3 = $t8;
break 2;
} while (false);
$t9 = $l5; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
C3089::f3089(($l4 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t9)[1], $l2, $l3, $l1);
$t10 = $l4 + 12; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l3 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l4 + 8; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$l2 = ord($__astroCompiler_M[$t11]);
} while (false);
$t12 = $l0 + 4; $t13 = $l3; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0; $t15 = $l2; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255);
$__astroCompiler_G0 = ($l4 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
