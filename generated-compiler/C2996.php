<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2996 {
public static function f2996($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l6 = 0;
$l6 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
$t0 = $l6 + 28; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = C2989::f2989(($l6 + 20) & 0xFFFFFFFF, $l2, $l3, $l4, $l5);
$l4 = $t2;
$t3 = $l4 + 65; $t4 = 1; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255);
$t5 = $l5 + 352; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C1154::f1154(($l6 + 20) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t5)[1], 19, $l4);
$t6 = $l1; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
C1414::f1414(($l6 + 8) & 0xFFFFFFFF, ord($__astroCompiler_M[$t6]), 0, 0, ($l6 + 20) & 0xFFFFFFFF, $l5);
$t7 = $l6 + 8; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$l5 = ord($__astroCompiler_M[$t7]);
$t8 = $l6 + 12; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l0 + 4; $t10 = unpack('V', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0; $t12 = $l5; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255);
$__astroCompiler_G0 = ($l6 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
