<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3695 {
public static function f3695($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l2 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l2 + 24; $t1 = 8589934592; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
__st64($__astroCompiler_M, $t0, $t1);
$t2 = $l1; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
$t3 = $l2 + 32; $t4 = unpack('P', $__astroCompiler_M, $t2)[1]; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
__st64($__astroCompiler_M, $t3, $t4);
$t5 = $l1 + 8; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$t6 = $l2 + 40; $t7 = unpack('P', $__astroCompiler_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
C3696::f3696(($l2 + 12) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF);
C3694::f3694(($l0 + 12) & 0xFFFFFFFF);
$t8 = $l2 + 20; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l0 + 20; $t10 = unpack('V', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l2 + 12; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$t12 = $l0 + 12; $t13 = unpack('P', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$__astroCompiler_G0 = ($l2 + 48) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
