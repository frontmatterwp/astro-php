<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10957 {
public static function f10957($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l1 === 0);
if ($t1) { break 1; }
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l2 = unpack('V', $__astroCompiler_M, $t2)[1];
$l3 = ($l2 + 4) & 0xFFFFFFFF;
$l4 = ($l2 + 128) & 0xFFFFFFFF;
do {
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l2 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l2 + 128; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l0 = unpack('V', $__astroCompiler_M, $t5)[1];
$l6 = (int)(($l0 > 16));
$l7 = ($l6) ? (unpack('V', $__astroCompiler_M, $t4)[1]) : $l0;
$t6 = ($l5 === $l7);
if ($t6) { break 1; }
do {
$l0 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t7 = ($l0 === 0);
if ($t7) { break 1; }
$t8 = $l2; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l6 = ($l6) ? (unpack('V', $__astroCompiler_M, $t8)[1]) : $l2;
__copy($__astroCompiler_M, ($l6 + (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, ($l6 + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l0);
} while (false);
$t9 = $l2 + 128; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l0 = unpack('V', $__astroCompiler_M, $t9)[1];
} while (false);
$t10 = ((($l0 > 16)) ? $l3 : $l4); $t11 = ($l7 + $l1) & 0xFFFFFFFF; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
