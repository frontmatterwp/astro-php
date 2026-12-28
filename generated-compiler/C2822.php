<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2822 {
public static function f2822($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l8 = 0;
$l8 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l8;
C2810::f2810(($l8 + 8) & 0xFFFFFFFF, 7, $l1, $l2, $l3, 7, $l4, 0, 0, $l7);
$t0 = $l8 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
C2813::f2813($l8, 15, unpack('V', $__astroCompiler_M, $t0)[1], $l5, $l6, $l7);
$t1 = $l8; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l7 = ord($__astroCompiler_M[$t1]);
$t2 = $l8 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l0 + 4; $t4 = unpack('V', $__astroCompiler_M, $t2)[1]; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0; $t6 = $l7; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255);
$__astroCompiler_G0 = ($l8 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
