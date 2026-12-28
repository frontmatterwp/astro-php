<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2927 {
public static function f2927($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = $l4 + 28; $t1 = $l2; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 24; $t3 = $l1; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
$t4 = C3443::f3443(($l3 + 224) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF, 12);
$l5 = $t4;
C6306::f6306(($l4 + 16) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$t5 = $l4 + 20; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l6 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l4 + 16; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l7 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l3 + 352; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l8 = unpack('V', $__astroCompiler_M, $t7)[1];
C2773::f2773(($l4 + 8) & 0xFFFFFFFF, $l8, 0, 0, $l1, $l2);
$t8 = $l4 + 12; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
C1155::f1155(($l4 + 32) & 0xFFFFFFFF, $l8, 12, unpack('V', $__astroCompiler_M, $t8)[1]);
C2648::f2648($l4, ($l4 + 32) & 0xFFFFFFFF, $l5, $l7, $l6, $l3);
$t9 = $l4; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$l3 = ord($__astroCompiler_M[$t9]);
$t10 = $l4 + 4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l0 + 4; $t12 = unpack('V', $__astroCompiler_M, $t10)[1]; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0; $t14 = $l3; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255);
$__astroCompiler_G0 = ($l4 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
