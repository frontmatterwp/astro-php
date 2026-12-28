<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5020 {
public static function f5020($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l3 = ($l1 + 160) & 0xFFFFFFFF;
C5201::f5201($l3, 1141691, 7);
C4887::f4887($l1, ($l0 + 8) & 0xFFFFFFFF, 0);
do {
$t0 = $l0 + 40; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 0);
if ($t1) { break 1; }
C5201::f5201($l3, 1141698, 2);
$t2 = $l0 + 40; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C4914::f4914(unpack('V', $__astroCompiler_M, $t2)[1], $l1, $l0, $l2);
} while (false);
C4747::f4747($l3, 41);
do {
$t3 = $l0 + 44; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) === 2);
if ($t4) { break 1; }
C4747::f4747($l3, 46);
C5022::f5022(($l0 + 44) & 0xFFFFFFFF, $l1, $l2);
} while (false);
do {
$t5 = $l0 + 52; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l0 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = ($l0 === 0);
if ($t6) { break 1; }
C4771::f4771($l0, $l1, $l2);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
