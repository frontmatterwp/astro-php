<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5308 {
public static function f5308($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l2 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l2 + 24; $t1 = 8589934592; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
__st64($__astroCompiler_M, $t0, $t1);
__copy($__astroCompiler_M, ($l2 + 32) & 0xFFFFFFFF, $l1, 48);
C5309::f5309(($l2 + 12) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF);
C3694::f3694(($l0 + 12) & 0xFFFFFFFF);
$t2 = $l2 + 20; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l0 + 20; $t4 = unpack('V', $__astroCompiler_M, $t2)[1]; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l2 + 12; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$t6 = $l0 + 12; $t7 = unpack('P', $__astroCompiler_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$__astroCompiler_G0 = ($l2 + 80) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
