<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5847 {
public static function f5847($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
$t1 = $l1 + 8; $t2 = 2; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
do {
do {
$t3 = ($l3 === 2);
if ($t3) { break 1; }
$t4 = $l1 + 9; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l1 = ord($__astroCompiler_M[$t4]);
break 2;
} while (false);
C5932::f5932(($l2 + 8) & 0xFFFFFFFF, $l1);
$t5 = $l2 + 9; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l1 = ord($__astroCompiler_M[$t5]);
$t6 = $l2 + 8; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l3 = ord($__astroCompiler_M[$t6]);
} while (false);
$t7 = $l0 + 1; $t8 = $l1; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255);
$t9 = $l0; $t10 = $l3 & 1; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
