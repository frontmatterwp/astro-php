<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4843 {
public static function f4843($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l1 + 168; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 8; $t2 = unpack('V', $__astroCompiler_M, $t0)[1]; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroCompiler_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroCompiler_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l1 + 160; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$t4 = $l0; $t5 = unpack('P', $__astroCompiler_M, $t3)[1]; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
C4724::f4724(($l1 + 180) & 0xFFFFFFFF);
C4717::f4717(($l1 + 220) & 0xFFFFFFFF);
C4715::f4715(($l1 + 304) & 0xFFFFFFFF);
C1530::f1530(($l1 + 316) & 0xFFFFFFFF);
C1530::f1530(($l1 + 328) & 0xFFFFFFFF);
C4844::f4844(($l1 + 340) & 0xFFFFFFFF);
C4719::f4719($l1);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
