<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7322 {
public static function f7322($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l4 = 0;
$l5 = 0;
C7269::f7269($l0, $l3);
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$l5 = (int)(($l4 > 1004));
$l4 = ($l5) ? (unpack('V', $__astroCompiler_M, $t0)[1]) : $l4;
$t2 = ($l4 < $l1);
if ($t2) { break 1; }
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = ((($l5) ? (unpack('V', $__astroCompiler_M, $t3)[1]) : (($l0 + 4) & 0xFFFFFFFF)) + $l1) & 0xFFFFFFFF;
do {
$l1 = ($l4 - $l1) & 0xFFFFFFFF;
$t4 = ($l1 === 0);
if ($t4) { break 1; }
__copy($__astroCompiler_M, ($l5 + $l3) & 0xFFFFFFFF, $l5, $l1);
} while (false);
do {
$t5 = ($l3 === 0);
if ($t5) { break 1; }
__copy($__astroCompiler_M, $l5, $l2, $l3);
} while (false);
$t6 = $l0; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = (($l0 + ((((unpack('V', $__astroCompiler_M, $t6)[1]) > 1004)) ? 8 : 0)) & 0xFFFFFFFF); $t8 = ($l4 + $l3) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
return;
} while (false);
C11753::f11753(1197956, 30, 1197988);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
