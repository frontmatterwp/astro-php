<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1572 {
public static function f1572($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
C1554::f1554($l2, 266, $l1);
do {
$t0 = $l1 + 40; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 0);
if ($t1) { break 1; }
$t2 = $l2 + 340; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = (unpack('V', $__astroCompiler_M, $t2)[1]); $t4 = 267; if ($t3 < 0 || $t3 + 2 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255);
$t5 = $l1 + 40; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C1653::f1653($l0, unpack('V', $__astroCompiler_M, $t5)[1], $l2);
} while (false);
do {
$t6 = $l1 + 44; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = ((ord($__astroCompiler_M[$t6])) === 2);
if ($t7) { break 1; }
$t8 = $l2 + 340; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = (unpack('V', $__astroCompiler_M, $t8)[1]); $t10 = 268; if ($t9 < 0 || $t9 + 2 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255);
C1727::f1727($l0, ($l1 + 44) & 0xFFFFFFFF, $l2);
} while (false);
do {
$t11 = $l1 + 52; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = ((unpack('V', $__astroCompiler_M, $t11)[1]) === 0);
if ($t12) { break 1; }
$t13 = $l2 + 340; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = (unpack('V', $__astroCompiler_M, $t13)[1]); $t15 = 269; if ($t14 < 0 || $t14 + 2 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255);
$t16 = $l1 + 52; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
C1559::f1559($l0, unpack('V', $__astroCompiler_M, $t16)[1], $l2);
} while (false);
$t17 = $l2 + 340; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = $l2 + 340; $t19 = ((unpack('V', $__astroCompiler_M, $t17)[1]) + 4294967288) & 0xFFFFFFFF; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
