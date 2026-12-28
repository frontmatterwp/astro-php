<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3129 {
public static function f3129($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l5 = 0;
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l5 < $l1);
if ($t1) { break 1; }
do {
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ($l5 !== (unpack('V', $__astroCompiler_M, $t2)[1]));
if ($t3) { break 1; }
C3113::f3113($l0);
} while (false);
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l4 = ((unpack('V', $__astroCompiler_M, $t4)[1]) + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
$t5 = ($l5 <= $l1);
if ($t5) { break 1; }
$l1 = ((($l5 - $l1) & 0xFFFFFFFF) << (3 & 31)) & 0xFFFFFFFF;
$t6 = ($l1 === 0);
if ($t6) { break 1; }
__copy($__astroCompiler_M, ($l4 + 8) & 0xFFFFFFFF, $l4, $l1);
} while (false);
$t7 = $l4 + 4; $t8 = $l3; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l4; $t10 = $l2; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
$t11 = $l0 + 8; $t12 = ($l5 + 1) & 0xFFFFFFFF; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
return;
} while (false);
C11738::f11738($l1, $l5, $l4);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
