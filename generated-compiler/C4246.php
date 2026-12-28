<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4246 {
public static function f4246($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l7 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l7;
C4248::f4248(($l7 + 4) & 0xFFFFFFFF, $l1, $l5);
$t0 = $l7 + 12; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l8 = ord($__astroCompiler_M[$t0]);
$t1 = $l7 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l9 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l7 + 4; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l10 = ord($__astroCompiler_M[$t2]);
$t3 = C4239::f4239($l5, 2);
$t4 = C4253::f4253($l1, $t3, 0, 1);
$l11 = $t4;
$t5 = $l1 + 544; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l1 + 548; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = unpack('V', $__astroCompiler_M, $t5)[1];
$t8 = unpack('V', $__astroCompiler_M, $t6)[1];
$t9 = C4239::f4239($l5, 10);
$t10 = C4239::f4239($l5, 12);
$t11 = C4254::f4254($l5);
$t12 = C3671::f3671($t7, $l2, $t8, $l3, $l6, $l10, $l9, $l11, $l4, $l8, $t9, $t10, 0, $t11);
$l4 = $t12;
C4256::f4256($l1, $l4);
C3735::f3735($l1, $l5, 61182, 0);
$t13 = $l0 + 4; $t14 = $l4; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0; $t16 = 1; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255);
$__astroCompiler_G0 = ($l7 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
