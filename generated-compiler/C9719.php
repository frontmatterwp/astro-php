<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9719 {
public static function f9719($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
C9733::f9733(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t0)[1]);
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l3 = ord($__astroCompiler_M[$t1]);
$t2 = $l2 + 9; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l4 = ord($__astroCompiler_M[$t2]);
$t3 = $l0 + 1; $t4 = $l4; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255);
$t5 = (($l3) ? $l4 : 0) + 1214912; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = $l0; $t8 = $l3 & ((int)((((ord($__astroCompiler_M[$t5])) & (ord($__astroCompiler_M[$t6]))) === 0))); if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
