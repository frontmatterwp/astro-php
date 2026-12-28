<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2802 {
public static function f2802($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l7 = 0;
$l8 = 0;
$l7 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l7;
C2806::f2806(($l7 + 8) & 0xFFFFFFFF, $l1, 1098253, 4, $l4, $l5, $l6);
$t0 = $l7 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l7 + 8; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l8 = ord($__astroCompiler_M[$t1]);
$t2 = $l6 + 352; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l6 = unpack('V', $__astroCompiler_M, $t2)[1];
C1154::f1154(($l7 + 16) & 0xFFFFFFFF, $l6, $l2, $l3);
C1096::f1096($l7, $l6, $l4, $l5, $l8, $l1, ($l7 + 16) & 0xFFFFFFFF);
$t3 = $l7; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l6 = ord($__astroCompiler_M[$t3]);
$t4 = $l7 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l0 + 4; $t6 = unpack('V', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0; $t8 = $l6; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255);
$__astroCompiler_G0 = ($l7 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
