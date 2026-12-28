<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5030 {
public static function f5030($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
do {
$t0 = $l0 + 28; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 0);
if ($t1) { break 1; }
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, 1139810, 9);
} while (false);
$l3 = ($l1 + 160) & 0xFFFFFFFF;
C5201::f5201($l3, 1141663, 4);
do {
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ($l4 === 0);
if ($t3) { break 1; }
C4755::f4755($l4, $l1, $l2);
} while (false);
C4747::f4747($l3, 40);
$t4 = $l0 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C4738::f4738(unpack('V', $__astroCompiler_M, $t4)[1], $l1, $l2);
C4747::f4747($l3, 41);
C4748::f4748($l1);
C5201::f5201($l3, 1139792, 2);
C4748::f4748($l1);
$t5 = $l0 + 16; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C4757::f4757(((unpack('V', $__astroCompiler_M, $t5)[1]) + 8) & 0xFFFFFFFF, $l1, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
