<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7141 {
public static function f7141($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l2 = (($l1 > 16)) ? $l1 : 16;
do {
do {
$t0 = ($l1 > 16777214);
if ($t0) { break 1; }
$t1 = C7146::f7146($l2);
$l1 = $t1;
break 2;
} while (false);
$t2 = C7147::f7147($l2);
$l1 = $t2;
} while (false);
$t3 = $l0 + 4; $t4 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0; $t6 = ((($l2 < 16777215)) ? $l2 : 16777215) | 3623878656; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
