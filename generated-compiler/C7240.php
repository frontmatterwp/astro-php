<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7240 {
public static function f7240($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l5 = 0;
do {
do {
do {
$l5 = ($l3 << (1 & 31)) & 0xFFFFFFFF;
$t0 = ($l5 <= $l4);
if ($t0) { break 1; }
$l5 = $l4;
$t1 = ($l3 >= $l4);
if ($t1) { break 2; }
} while (false);
$t2 = C71::f71($l1, $l3, $l2, $l5);
$l4 = $t2;
$t3 = $l4;
if ($t3) { break 2; }
C11732::f11732($l2, $l5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11769::f11769(1195940, 79, 1195980);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t4 = $l0; $t5 = $l4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0 + 8; $t7 = ($l4 + $l3) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0 + 4; $t9 = ($l4 + $l5) & 0xFFFFFFFF; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
