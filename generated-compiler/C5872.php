<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5872 {
public static function f5872($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
$t0 = $l0 + 32; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1) { break 1; }
do {
$t2 = C5794::f5794($l1);
$l3 = $t2;
$t3 = (($l3 & 6) === 0);
if ($t3) { break 1; }
$t4 = $l1 + 116; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = C7115::f7115(unpack('V', $__astroCompiler_M, $t4)[1]);
$l4 = $t5;
$t6 = (($l3 & 2) === 0);
if ($t6) { break 2; }
$t7 = ($l4 === 0);
if ($t7) { break 2; }
} while (false);
$t8 = $l2 + 8; $t9 = $l1; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l2 + 12; $t11 = $l0; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
C5616::f5616(($l0 + 8) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
