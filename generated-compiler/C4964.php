<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4964 {
public static function f4964($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
C4833::f4833($l1, unpack('V', $__astroCompiler_M, $t0)[1]);
do {
$t1 = $l1 + 217; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ord($__astroCompiler_M[$t1]);
if ($t2) { break 1; }
do {
$t3 = $l1 + 392; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = unpack('V', $__astroCompiler_M, $t3)[1];
if ($t4) { break 1; }
$t5 = $l1 + 398; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = (((ord($__astroCompiler_M[$t5])) & 1) === 0);
if ($t6) { break 2; }
} while (false);
$t7 = $l0; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l0 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t7)[1], unpack('V', $__astroCompiler_M, $t8)[1]);
C4745::f4745($l1);
} while (false);
C4754::f4754($l1);
C4808::f4808(($l0 + 8) & 0xFFFFFFFF, $l1, $l1);
C4756::f4756($l1);
C4865::f4865($l1, ($l0 + 32) & 0xFFFFFFFF, 0, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
