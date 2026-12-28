<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1196 {
public static function f1196($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = (__indirect(unpack('V', $__astroCompiler_M, $t0)[1], 'I32->I32'))(0);
$l1 = $t1;
$t2 = $l1;
if ($t2) { break 1; }
C11581::f11581(1094584);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$t4 = $l0 + 8; $t5 = unpack('P', $__astroCompiler_M, $t3)[1]; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
$t6 = $l1; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
$l2 = unpack('P', $__astroCompiler_M, $t6)[1];
$t7 = $l0; $t8 = $l2; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
__st64($__astroCompiler_M, $t7, $t8);
$t9 = $l1; $t10 = __add64($l2, 1); if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
