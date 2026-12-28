<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3258 {
public static function f3258($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
$t0 = $l0 + 112; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 0);
if ($t1) { break 1; }
C3153::f3153(($l3 + 4) & 0xFFFFFFFF, $l0);
C2944::f2944(($l3 + 36) & 0xFFFFFFFF, ($l0 + 88) & 0xFFFFFFFF);
$t2 = C2645::f2645($l1);
$l4 = $t2;
$t3 = $l3 + 20; $t4 = 0; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
C2898::f2898($l0, $l4, ($l1 + 8) & 0xFFFFFFFF, ($l3 + 4) & 0xFFFFFFFF, ($l3 + 20) & 0xFFFFFFFF, ($l3 + 36) & 0xFFFFFFFF, $l2);
} while (false);
$__astroCompiler_G0 = ($l3 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
