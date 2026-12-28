<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4955 {
public static function f4955($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
C4833::f4833($l1, unpack('V', $__astroCompiler_M, $t0)[1]);
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t1)[1], unpack('V', $__astroCompiler_M, $t2)[1]);
C4745::f4745($l1);
C4754::f4754($l1);
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, 1142116, 8);
do {
$t3 = $l0 + 16; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = ((unpack('V', $__astroCompiler_M, $t3)[1]) === 0);
if ($t4) { break 1; }
C4748::f4748($l1);
C4808::f4808(($l0 + 8) & 0xFFFFFFFF, $l1, $l1);
} while (false);
C4880::f4880($l1);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
