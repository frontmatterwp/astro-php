<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4760 {
public static function f4760($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
C4754::f4754($l1);
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l0 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t1)[1], unpack('V', $__astroCompiler_M, $t2)[1]);
$l2 = ($l1 + 160) & 0xFFFFFFFF;
C5201::f5201($l2, 1139794, 5);
do {
$t3 = $l0 + 20; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) === 0);
if ($t4) { break 1; }
C4747::f4747($l2, 42);
} while (false);
do {
$t5 = $l0 + 8; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = ((ord($__astroCompiler_M[$t5])) === 255);
if ($t6) { break 1; }
C4748::f4748($l1);
C4759::f4759(($l0 + 8) & 0xFFFFFFFF, $l1, 3, 0);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
