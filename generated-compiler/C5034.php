<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5034 {
public static function f5034($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l3 + 7; $t1 = $l2; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255);
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l4 = ord($__astroCompiler_M[$t2]);
$t3 = $l3 + 8; $t4 = $l0; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l3 + 12; $t6 = ($l3 + 7) & 0xFFFFFFFF; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
do {
do {
$l4 = ($l4 + 4294967281) & 0xFFFFFFFF;
$t7 = ($l4 > 18);
if ($t7) { break 1; }
$t8 = ((1 << ($l4 & 31)) & 0xFFFFFFFF) & 278631;
if ($t8) { break 2; }
} while (false);
C4803::f4803(($l3 + 8) & 0xFFFFFFFF, $l1);
break 2;
} while (false);
$l4 = ($l1 + 160) & 0xFFFFFFFF;
C4747::f4747($l4, 40);
C4803::f4803(($l3 + 8) & 0xFFFFFFFF, $l1);
C4747::f4747($l4, 41);
} while (false);
$l4 = ($l1 + 160) & 0xFFFFFFFF;
C4747::f4747($l4, 91);
C4757::f4757(($l0 + 16) & 0xFFFFFFFF, $l1, $l2);
C4747::f4747($l4, 93);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
