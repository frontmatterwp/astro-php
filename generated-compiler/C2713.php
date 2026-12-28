<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2713 {
public static function f2713($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l4 = 0;
$l5 = 0;
$l4 = __mul64($l2, 3);
$l5 = (((__shru64($l4, 32)) & 0xFFFFFFFF)) ? 2147483647 : ((($l4 & 0xFFFFFFFF)) >> (1 & 31));
$l3 = ($l2 + $l3) & 0xFFFFFFFF;
$l3 = (($l3 < $l2)) ? 4294967295 : $l3;
$l3 = (($l5 > $l3)) ? $l5 : $l3;
$l5 = (($l3 > 16)) ? $l3 : 16;
do {
do {
$t0 = ($l3 > 16777214);
if ($t0) { break 1; }
$t1 = C7146::f7146($l5);
$l3 = $t1;
break 2;
} while (false);
$t2 = C7147::f7147($l5);
$l3 = $t2;
} while (false);
do {
$t3 = ($l3 === 0);
if ($t3) { break 1; }
do {
$t4 = ($l2 === 0);
if ($t4) { break 1; }
__copy($__astroCompiler_M, $l3, $l1, $l2);
} while (false);
$t5 = $l0 + 4; $t6 = $l2; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0 + 8; $t8 = ((($l5 < 16777215)) ? $l5 : 16777215) | 3623878656; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
} while (false);
$t9 = $l0; $t10 = $l3; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
