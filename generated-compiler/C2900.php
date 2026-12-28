<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2900 {
public static function f2900($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l6 = 0;
$l5 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$t0 = $l5 + 28; $t1 = $l2; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l5 + 24; $t3 = $l1; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
C1314::f1314($l0, ($l5 + 24) & 0xFFFFFFFF, $l4);
$t4 = $l4 + 352; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l6 = unpack('V', $__astroCompiler_M, $t4)[1];
C1069::f1069(($l5 + 16) & 0xFFFFFFFF, $l0, $l4);
$t5 = $l5 + 20; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C1394::f1394(($l5 + 8) & 0xFFFFFFFF, $l6, 0, 0, 0, unpack('V', $__astroCompiler_M, $t5)[1], $l1, $l2);
$t6 = $l5 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
C2565::f2565($l3, 12, unpack('V', $__astroCompiler_M, $t6)[1]);
$__astroCompiler_G0 = ($l5 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
