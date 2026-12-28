<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7301 {
public static function f7301($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($l0 + 4) & 0xFFFFFFFF;
do {
do {
$t0 = $l0 + 16; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$l5 = (int)(($l4 > 4));
$t1 = (($l0 + (($l5) ? 4 : 16)) & 0xFFFFFFFF); if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l6 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l6 === (($l5) ? $l4 : 4));
if ($t2) { break 1; }
$l3 = ($l5) ? $l3 : (($l0 + 16) & 0xFFFFFFFF);
$t3 = $l0; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l0 = ($l5) ? (unpack('V', $__astroCompiler_M, $t3)[1]) : $l0;
break 2;
} while (false);
C7331::f7331($l0);
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l6 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l0; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l0 = unpack('V', $__astroCompiler_M, $t5)[1];
} while (false);
do {
$t6 = ($l6 < $l1);
if ($t6) { break 1; }
$l0 = ($l0 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
$t7 = ($l6 <= $l1);
if ($t7) { break 1; }
$l1 = ((($l6 - $l1) & 0xFFFFFFFF) << (2 & 31)) & 0xFFFFFFFF;
$t8 = ($l1 === 0);
if ($t8) { break 1; }
__copy($__astroCompiler_M, ($l0 + 4) & 0xFFFFFFFF, $l0, $l1);
} while (false);
$t9 = $l3; $t10 = ($l6 + 1) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0; $t12 = $l2; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
return;
} while (false);
C11753::f11753(1197920, 20, 1197940);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
