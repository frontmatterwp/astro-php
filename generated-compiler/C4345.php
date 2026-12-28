<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4345 {
public static function f4345($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l8 = 0;
$l9 = 0;
$l8 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l8;
$t0 = $l1 + 553; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l9 = ord($__astroCompiler_M[$t0]);
$t1 = $l1 + 553; $t2 = $l9 & 254; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
$t3 = C4189::f4189($l1, $l3, $l6, 0, 0);
$l6 = $t3;
$t4 = $l1 + 553; $t5 = $l9; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
C4341::f4341(($l8 + 8) & 0xFFFFFFFF, $l1, $l2, $l4, $l5, $l6, $l7);
$t6 = $l8 + 8; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l1 = ord($__astroCompiler_M[$t6]);
$t7 = $l8 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l0 + 4; $t9 = unpack('V', $__astroCompiler_M, $t7)[1]; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0; $t11 = $l1; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255);
$__astroCompiler_G0 = ($l8 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
