<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4968 {
public static function f4968($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
C4833::f4833($l1, unpack('V', $__astroCompiler_M, $t0)[1]);
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t1)[1], unpack('V', $__astroCompiler_M, $t2)[1]);
C4745::f4745($l1);
C4754::f4754($l1);
$l3 = ($l1 + 160) & 0xFFFFFFFF;
C5201::f5201($l3, 1142170, 3);
C4748::f4748($l1);
$t3 = $l0 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C4866::f4866($l1, unpack('V', $__astroCompiler_M, $t3)[1], $l2);
do {
$t4 = $l0 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l4 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = ($l4 === 0);
if ($t5) { break 1; }
C5065::f5065($l4, $l1, $l2);
} while (false);
do {
$t6 = $l0 + 16; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = ((unpack('V', $__astroCompiler_M, $t6)[1]) === 0);
if ($t7) { break 1; }
C4748::f4748($l1);
C5201::f5201($l3, 1142173, 7);
C4748::f4748($l1);
$t8 = $l0 + 16; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
C4866::f4866($l1, unpack('V', $__astroCompiler_M, $t8)[1], $l2);
} while (false);
C4749::f4749($l1);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
