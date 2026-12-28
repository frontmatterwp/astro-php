<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3115 {
public static function f3115($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 16; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l0 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
C2732::f2732($l2, ($l3 + $l4) & 0xFFFFFFFF, $l1);
$l1 = ($l4 + $l1) & 0xFFFFFFFF;
do {
$l3 = ($l3 << (3 & 31)) & 0xFFFFFFFF;
$t3 = ($l3 === 0);
if ($t3) { break 1; }
$t4 = $l2; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l2 = unpack('V', $__astroCompiler_M, $t4)[1];
__copy($__astroCompiler_M, ($l2 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, ($l2 + (($l4 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l3);
} while (false);
$t5 = $l0 + 12; $t6 = $l1; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
