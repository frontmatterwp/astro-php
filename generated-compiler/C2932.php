<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2932 {
public static function f2932($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l12 = 0;
$l12 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l12;
$t0 = $l11 + 352; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l11 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = C2783::f2783($l11);
C2774::f2774(($l12 + 40) & 0xFFFFFFFF, $l11, 0, 0, $l1, $l2, 3, 1, $t1);
$t2 = $l12 + 44; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l2 = unpack('V', $__astroCompiler_M, $t2)[1];
C1159::f1159(($l12 + 32) & 0xFFFFFFFF, $l11);
$t3 = $l12 + 36; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C2774::f2774(($l12 + 24) & 0xFFFFFFFF, $l11, 0, 0, $l3, $l4, 3, 28, unpack('V', $__astroCompiler_M, $t3)[1]);
$t4 = $l12 + 28; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C2777::f2777(($l12 + 16) & 0xFFFFFFFF, $l11, 0, 0, 14, $l2, 1, 14, unpack('V', $__astroCompiler_M, $t4)[1]);
$t5 = $l12 + 20; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C2781::f2781(($l12 + 8) & 0xFFFFFFFF, $l11, $l9, $l10, 21, unpack('V', $__astroCompiler_M, $t5)[1], $l5, $l6, $l7, $l8);
$t6 = $l12 + 8; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l11 = ord($__astroCompiler_M[$t6]);
$t7 = $l12 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l0 + 4; $t9 = unpack('V', $__astroCompiler_M, $t7)[1]; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0; $t11 = $l11; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255);
$__astroCompiler_G0 = ($l12 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
