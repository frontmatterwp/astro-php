<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10862 {
public static function f10862($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = C7470::f7470($l1);
$t1 = C7470::f7470($l2);
$t2 = $l0 + 4; $t3 = __f32($t0 + $t1); if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
__stb($__astroCompiler_M, $t2, pack('g', $t3));
$t4 = $l0; $t5 = 0; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
