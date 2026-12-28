<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C943 {
public static function f943($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l4 = 0;
do {
do {
$t0 = $l2; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l4 = (unpack('P', $__astroCompiler_M, $t0)[1]) & -9187201950435737472;
$t1 = (((int)(($l4 === 0))) === 0);
if ($t1) { break 1; }
$l2 = 0;
break 2;
} while (false);
$t2 = $l3; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = (((unpack('V', $__astroCompiler_M, $t2)[1]) + ((((__ctz64($l4)) & 0xFFFFFFFF)) >> (3 & 31))) & 0xFFFFFFFF) & (unpack('V', $__astroCompiler_M, $t3)[1]);
$l2 = 1;
} while (false);
$t4 = $l0 + 4; $t5 = $l3; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0; $t7 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
