<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2690 {
public static function f2690($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
do {
$t0 = $l0 + 152; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 144; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ($l2 !== (unpack('V', $__astroCompiler_M, $t1)[1]));
if ($t2) { break 1; }
C4558::f4558(($l0 + 144) & 0xFFFFFFFF);
} while (false);
$t3 = $l0 + 148; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = (((unpack('V', $__astroCompiler_M, $t3)[1]) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t5 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0 + 152; $t7 = ($l2 + 1) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
