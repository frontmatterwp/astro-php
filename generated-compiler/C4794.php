<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4794 {
public static function f4794($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l0 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l0; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
C4759::f4759(($l2 + 8) & 0xFFFFFFFF, $l1, 17, ord($__astroCompiler_M[$t2]));
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, 1139883, 11);
$t3 = $l0; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
C4757::f4757(($l2 + 16) & 0xFFFFFFFF, $l1, ord($__astroCompiler_M[$t3]));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
