<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5016 {
public static function f5016($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l3 === 0);
if ($t1) { break 1; }
C4755::f4755($l3, $l1, $l2);
} while (false);
$l3 = ($l1 + 160) & 0xFFFFFFFF;
C4747::f4747($l3, 40);
do {
$t2 = $l0 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ($l4 === 0);
if ($t3) { break 1; }
C4817::f4817($l4, $l1, $l2);
do {
$t4 = $l0 + 16; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = C6164::f6164(unpack('V', $__astroCompiler_M, $t4)[1]);
$t6 = ($t5 === 0);
if ($t6) { break 1; }
$t7 = $l0 + 16; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = (unpack('V', $__astroCompiler_M, $t7)[1]) + 24; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = ((unpack('V', $__astroCompiler_M, $t8)[1]) === 0);
if ($t9) { break 2; }
} while (false);
C4747::f4747($l3, 44);
C4748::f4748($l1);
} while (false);
$t10 = $l0 + 16; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
C4738::f4738(unpack('V', $__astroCompiler_M, $t10)[1], $l1, $l2);
C4747::f4747($l3, 41);
C4748::f4748($l1);
C5201::f5201($l3, 1139792, 2);
C4748::f4748($l1);
$t11 = $l0 + 20; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
C4757::f4757(((unpack('V', $__astroCompiler_M, $t11)[1]) + 8) & 0xFFFFFFFF, $l1, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
