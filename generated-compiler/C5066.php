<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5066 {
public static function f5066($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
C5009::f5009(($l0 + 8) & 0xFFFFFFFF, $l1, $l2);
do {
$t0 = $l0 + 33; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 0);
if ($t1) { break 1; }
C4747::f4747(($l1 + 160) & 0xFFFFFFFF, 33);
} while (false);
do {
$t2 = $l0 + 16; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) === 0);
if ($t3) { break 1; }
C4756::f4756($l1);
C4748::f4748($l1);
$t4 = $l0 + 16; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C4757::f4757(((unpack('V', $__astroCompiler_M, $t4)[1]) + 8) & 0xFFFFFFFF, $l1, $l2);
} while (false);
do {
$t5 = $l0 + 20; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = ((ord($__astroCompiler_M[$t5])) === 255);
if ($t6) { break 1; }
C4748::f4748($l1);
C4867::f4867($l1);
C4748::f4748($l1);
C4759::f4759(($l0 + 20) & 0xFFFFFFFF, $l1, 1, $l2);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
