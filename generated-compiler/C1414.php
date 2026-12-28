<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1414 {
public static function f1414($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l6 = 0;
$l6 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
C2843::f2843(($l6 + 8) & 0xFFFFFFFF, $l1, $l5);
$t0 = $l5 + 352; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l6 + 8; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = $l6 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C1104::f1104($l6, unpack('V', $__astroCompiler_M, $t0)[1], $l2, $l3, ord($__astroCompiler_M[$t1]), unpack('V', $__astroCompiler_M, $t2)[1], $l4, (int)((($l1 & 255) === 17)));
$t3 = $l6; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l5 = ord($__astroCompiler_M[$t3]);
$t4 = $l6 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l0 + 4; $t6 = unpack('V', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0; $t8 = $l5; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255);
$__astroCompiler_G0 = ($l6 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
