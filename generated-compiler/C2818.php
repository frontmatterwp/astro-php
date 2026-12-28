<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2818 {
public static function f2818($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l6 = 0;
$l7 = 0;
$l6 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
$t0 = $l5 + 352; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l7 = unpack('V', $__astroCompiler_M, $t0)[1];
C1075::f1075(($l6 + 24) & 0xFFFFFFFF, $l2, $l5);
$t1 = $l6 + 56; $t2 = 7; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
$t3 = $l6 + 52; $t4 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l6 + 48; $t6 = $l0; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255);
$t7 = $l6 + 28; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l6 + 60; $t9 = unpack('V', $__astroCompiler_M, $t7)[1]; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
C1141::f1141(($l6 + 32) & 0xFFFFFFFF, $l7, ($l6 + 48) & 0xFFFFFFFF);
C1414::f1414(($l6 + 16) & 0xFFFFFFFF, 18, 0, 0, ($l6 + 32) & 0xFFFFFFFF, $l5);
$t10 = $l6 + 20; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l1 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l5 + 352; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l0 = unpack('V', $__astroCompiler_M, $t11)[1];
C1075::f1075(($l6 + 8) & 0xFFFFFFFF, $l2, $l5);
$t12 = $l6 + 12; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
C1391::f1391($l6, $l0, $l3, $l4, 15, $l1, 7, unpack('V', $__astroCompiler_M, $t12)[1]);
$t13 = $l6 + 4; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l5 = unpack('V', $__astroCompiler_M, $t13)[1];
$__astroCompiler_G0 = ($l6 + 64) & 0xFFFFFFFF;
return $l5;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
