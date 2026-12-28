<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11792 {
public static function f11792($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = ($l2 === 4294967295);
if ($t0) { break 1; }
$t1 = $l1 + 16; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = (__indirect(unpack('V', $__astroCompiler_M, $t1)[1], 'I32,I32->I32'))($l0, $l2);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$s0 = 1;
return $s0;
} while (false);
do {
$t4 = $l3;
if ($t4) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t5 = $l1 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = (__indirect(unpack('V', $__astroCompiler_M, $t5)[1], 'I32,I32,I32->I32'))($l0, $l3, $l4);
return $t6;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
