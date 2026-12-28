<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2812 {
public static function f2812($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l7 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l7;
C2806::f2806(($l7 + 32) & 0xFFFFFFFF, $l1, 1098456, 4, $l4, $l5, $l6);
$t0 = $l7 + 36; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l8 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l7 + 32; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l9 = ord($__astroCompiler_M[$t1]);
$t2 = $l6 + 352; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = unpack('V', $__astroCompiler_M, $t2)[1];
C1154::f1154(($l7 + 48) & 0xFFFFFFFF, $l1, $l2, $l3);
C1096::f1096(($l7 + 24) & 0xFFFFFFFF, $l1, $l4, $l5, $l9, $l8, ($l7 + 48) & 0xFFFFFFFF);
$t3 = $l7 + 28; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l7 + 44; $t5 = unpack('V', $__astroCompiler_M, $t3)[1]; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l7 + 40; $t7 = 15; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255);
C1143::f1143(($l7 + 48) & 0xFFFFFFFF, $l1, ($l7 + 40) & 0xFFFFFFFF);
C1414::f1414(($l7 + 16) & 0xFFFFFFFF, 16, $l4, $l5, ($l7 + 48) & 0xFFFFFFFF, $l6);
$t8 = $l7 + 20; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
C2813::f2813(($l7 + 8) & 0xFFFFFFFF, 15, unpack('V', $__astroCompiler_M, $t8)[1], $l4, $l5, $l6);
$t9 = $l7 + 8; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$l6 = ord($__astroCompiler_M[$t9]);
$t10 = $l7 + 12; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l0 + 4; $t12 = unpack('V', $__astroCompiler_M, $t10)[1]; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0; $t14 = $l6; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255);
$__astroCompiler_G0 = ($l7 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
