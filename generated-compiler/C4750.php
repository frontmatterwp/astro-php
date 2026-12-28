<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4750 {
public static function f4750($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = ($l1 === $l2);
if ($t0) { break 1; }
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ((unpack('V', $__astroCompiler_M, $t1)[1]) === 2);
if ($t2) { break 1; }
do {
$t3 = $l0 + 356; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = ((unpack('V', $__astroCompiler_M, $t3)[1]) === 0);
if ($t4) { break 1; }
$t5 = $l0 + 360; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ($l2 >= (unpack('V', $__astroCompiler_M, $t5)[1]));
if ($t6) { break 2; }
} while (false);
$t7 = $l0 + 164; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l0 + 168; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
C4822::f4822($l0, unpack('V', $__astroCompiler_M, $t7)[1], unpack('V', $__astroCompiler_M, $t8)[1], $l2, 0, $l0);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
