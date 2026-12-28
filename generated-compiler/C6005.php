<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6005 {
public static function f6005($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($l2 - $l1) & 0xFFFFFFFF;
$l4 = $l3 >> (2 & 31);
C4552::f4552($l0, $l4);
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
$t1 = ($l2 === $l1);
if ($t1) { break 1; }
$t2 = ($l3 === 0);
if ($t2) { break 1; }
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
__copy($__astroCompiler_M, ((unpack('V', $__astroCompiler_M, $t3)[1]) + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l1, $l3);
} while (false);
$t4 = $l0 + 8; $t5 = ($l5 + $l4) & 0xFFFFFFFF; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
