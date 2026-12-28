<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3289 {
public static function f3289($l0, $l1, $l2) {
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
$t1 = ((ord($__astroCompiler_M[$t0])) !== 2);
if ($t1) { break 1; }
do {
$t2 = C2891::f2891($l2);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
C3153::f3153(($l3 + 4) & 0xFFFFFFFF, $l0);
C2944::f2944(($l3 + 36) & 0xFFFFFFFF, ($l0 + 88) & 0xFFFFFFFF);
$t4 = C2972::f2972($l1);
$l4 = $t4;
$t5 = $l1 + 20; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l1 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l3 + 20; $t7 = 0; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
C2898::f2898($l0, $l4, ($l1 + 24) & 0xFFFFFFFF, ($l3 + 4) & 0xFFFFFFFF, ($l3 + 20) & 0xFFFFFFFF, ($l3 + 36) & 0xFFFFFFFF, $l2);
} while (false);
$t8 = C2885::f2885(($l0 + 100) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l3 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
