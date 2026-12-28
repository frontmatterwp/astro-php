<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4252 {
public static function f4252($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = C4239::f4239($l9, 2);
$t1 = C4253::f4253($l1, $t0, $l4, 1);
$l4 = $t1;
$t2 = $l1 + 544; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l1 + 548; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = unpack('V', $__astroCompiler_M, $t2)[1];
$t5 = unpack('V', $__astroCompiler_M, $t3)[1];
$t6 = C4239::f4239($l9, 10);
$t7 = C4239::f4239($l9, 12);
$t8 = C4254::f4254($l9);
$t9 = C3671::f3671($t4, $l2, $t5, $l3, $l10, $l5, $l6, $l4, 1, $l7, $t6, $t7, $l8, $t8);
$l9 = $t9;
C4255::f4255($l1, $l9);
$t10 = $l0 + 4; $t11 = $l9; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0; $t13 = 1; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
