<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5043 {
public static function f5043($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0 + 32; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 0);
if ($t1) { break 1; }
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, 1141863, 8);
} while (false);
do {
do {
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) === 0);
if ($t3) { break 1; }
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, 1141659, 4);
break 2;
} while (false);
$t4 = $l0 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C4808::f4808(unpack('V', $__astroCompiler_M, $t4)[1], $l1, $l0);
} while (false);
do {
$t5 = $l0 + 24; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ((unpack('V', $__astroCompiler_M, $t5)[1]) === 0);
if ($t6) { break 1; }
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, 1141871, 4);
$t7 = $l0 + 24; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
C4757::f4757(((unpack('V', $__astroCompiler_M, $t7)[1]) + 8) & 0xFFFFFFFF, $l1, $l2);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
