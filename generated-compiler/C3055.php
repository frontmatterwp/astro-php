<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3055 {
public static function f3055($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l2; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l0 + 16; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l0 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('V', $__astroCompiler_M, $t3)[1];
$l5 = ($l3 + $l4) & 0xFFFFFFFF;
$t4 = ($l1 <= (((unpack('V', $__astroCompiler_M, $t1)[1]) - $l5) & 0xFFFFFFFF));
if ($t4) { break 1; }
C3340::f3340($l2, $l5, $l1, 4, 8);
} while (false);
$l1 = ($l4 + $l1) & 0xFFFFFFFF;
do {
$l3 = ($l3 << (3 & 31)) & 0xFFFFFFFF;
$t5 = ($l3 === 0);
if ($t5) { break 1; }
$t6 = $l2 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l2 = unpack('V', $__astroCompiler_M, $t6)[1];
__copy($__astroCompiler_M, ($l2 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, ($l2 + (($l4 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l3);
} while (false);
$t7 = $l0 + 12; $t8 = $l1; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
