<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1720 {
public static function f1720($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
C1554::f1554($l2, 222, $l1);
C1556::f1556(($l0 + 852) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, $l2);
do {
$t0 = $l1 + 36; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 255);
if ($t1) { break 1; }
$t2 = $l2 + 340; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = (unpack('V', $__astroCompiler_M, $t2)[1]); $t4 = 223; if ($t3 < 0 || $t3 + 2 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255);
C1567::f1567($l0, ($l1 + 36) & 0xFFFFFFFF, $l2);
} while (false);
do {
$t5 = $l1 + 44; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = ((ord($__astroCompiler_M[$t5])) === 255);
if ($t6) { break 1; }
$t7 = $l2 + 340; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = (unpack('V', $__astroCompiler_M, $t7)[1]); $t9 = 224; if ($t8 < 0 || $t8 + 2 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255);
C1567::f1567($l0, ($l1 + 44) & 0xFFFFFFFF, $l2);
} while (false);
$t10 = $l2 + 340; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l2 + 340; $t12 = ((unpack('V', $__astroCompiler_M, $t10)[1]) + 4294967288) & 0xFFFFFFFF; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
