<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5913 {
public static function f5913($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
C5426::f5426($l0, 92, $l1);
$t0 = $l0 + 320; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 320; $t2 = (ord($__astroCompiler_M[$t0])) | 8; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
C5593::f5593($l0, ($l1 + 8) & 0xFFFFFFFF);
C5593::f5593($l0, ($l1 + 44) & 0xFFFFFFFF);
$t3 = $l0 + 320; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = $l0 + 320; $t5 = (ord($__astroCompiler_M[$t3])) & 247; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
C5445::f5445($l0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
