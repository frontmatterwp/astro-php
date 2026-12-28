<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2730 {
public static function f2730($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l4 < $l1);
if ($t1) { break 1; }
$l5 = $l4;
do {
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ($l4 !== (unpack('V', $__astroCompiler_M, $t2)[1]));
if ($t3) { break 1; }
C2731::f2731($l0);
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l5 = unpack('V', $__astroCompiler_M, $t4)[1];
} while (false);
$t5 = $l0; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l6 = ((unpack('V', $__astroCompiler_M, $t5)[1]) + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
$l1 = ((($l4 - $l1) & 0xFFFFFFFF) << (3 & 31)) & 0xFFFFFFFF;
$t6 = ($l1 === 0);
if ($t6) { break 1; }
__copy($__astroCompiler_M, ($l6 + 8) & 0xFFFFFFFF, $l6, $l1);
} while (false);
$t7 = $l6 + 4; $t8 = $l3; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l6; $t10 = $l2; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
$t11 = $l0 + 4; $t12 = ($l5 + 1) & 0xFFFFFFFF; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
return;
} while (false);
C11753::f11753(1097288, 30, 1097320);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
