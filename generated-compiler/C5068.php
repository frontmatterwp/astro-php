<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5068 {
public static function f5068($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t0)[1], unpack('V', $__astroCompiler_M, $t1)[1]);
C5014::f5014(($l0 + 24) & 0xFFFFFFFF, $l1, $l2);
do {
$t2 = $l0 + 44; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) === 0);
if ($t3) { break 1; }
C4756::f4756($l1);
C4748::f4748($l1);
$t4 = $l0 + 44; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C4757::f4757(((unpack('V', $__astroCompiler_M, $t4)[1]) + 8) & 0xFFFFFFFF, $l1, $l2);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
