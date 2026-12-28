<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4980 {
public static function f4980($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
C4833::f4833($l1, unpack('V', $__astroCompiler_M, $t0)[1]);
$l3 = ($l0 + 8) & 0xFFFFFFFF;
do {
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t1])) !== 64);
if ($t2) { break 1; }
$t3 = $l0 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = (unpack('V', $__astroCompiler_M, $t3)[1]) + 68; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ((ord($__astroCompiler_M[$t4])) !== 1);
if ($t5) { break 1; }
$t6 = $l1 + 206; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = (((ord($__astroCompiler_M[$t6])) & 1) === 0);
if ($t7) { break 1; }
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, 1141556, 27);
} while (false);
$t8 = $l0; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l0 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t8)[1], unpack('V', $__astroCompiler_M, $t9)[1]);
C4745::f4745($l1);
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, 1142025, 15);
C5060::f5060($l3, $l1, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
