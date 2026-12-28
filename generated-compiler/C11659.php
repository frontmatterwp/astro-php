<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11659 {
public static function f11659($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l2 = 28;
do {
$t0 = ($l0 > 2);
if ($t0) { break 1; }
do {
$t1 = 0 + 1281696; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ((unpack('V', $__astroCompiler_M, $t1)[1]) === 1281696);
if ($t2) { break 1; }
$t3 = C11655::f11655(1281696);
} while (false);
do {
$t4 = ($l1 === 0);
if ($t4) { break 1; }
$t5 = 36 + 1281696; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = $l1; $t7 = ord($__astroCompiler_M[$t5]); if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
$t8 = 36 + 1281696; $t9 = $l0; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255);
$l2 = 0;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
