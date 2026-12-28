<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5051 {
public static function f5051($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l4 = 0;
C4754::f4754($l1);
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t0)[1], unpack('V', $__astroCompiler_M, $t1)[1]);
$l1 = ($l1 + 160) & 0xFFFFFFFF;
do {
do {
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l0 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l0 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = C5969::f5969($l4, $l0, 45);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$t6 = (($l2 & 255) > 17);
if ($t6) { break 2; }
} while (false);
C5201::f5201($l1, $l4, $l0);
C4747::f4747($l1, 110);
return;
} while (false);
C4747::f4747($l1, 40);
C5201::f5201($l1, $l4, $l0);
C5201::f5201($l1, 1142072, 2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
