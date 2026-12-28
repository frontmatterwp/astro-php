<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5827 {
public static function f5827($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l3 + 12; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 4; $t3 = 17179869184; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
__st64($__astroCompiler_M, $t2, $t3);
$t4 = C5828::f5828($l0, $l1, $l2, ($l3 + 4) & 0xFFFFFFFF);
$l2 = $t4;
C869::f869(($l3 + 4) & 0xFFFFFFFF);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
return $l2 & 255;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
