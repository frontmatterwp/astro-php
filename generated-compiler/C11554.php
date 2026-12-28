<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11554 {
public static function f11554($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
do {
do {
do {
$t0 = ($l2 > 8);
if ($t0) { break 1; }
$t1 = ($l2 <= $l3);
if ($t1) { break 2; }
} while (false);
$l5 = 0;
$t2 = $l4 + 12; $t3 = 0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = C11724::f11724(($l4 + 12) & 0xFFFFFFFF, (($l2 > 4)) ? $l2 : 4, $l3);
$t5 = $t4;
if ($t5) { break 2; }
$t6 = $l4 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l2 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = ($l2 === 0);
if ($t7) { break 2; }
do {
$l3 = (($l1 < $l3)) ? $l1 : $l3;
$t8 = ($l3 === 0);
if ($t8) { break 1; }
__copy($__astroCompiler_M, $l2, $l0, $l3);
} while (false);
C11719::f11719($l0);
$l5 = $l2;
break 2;
} while (false);
$t9 = C11722::f11722($l0, $l3);
$l5 = $t9;
} while (false);
$__astroCompiler_G0 = ($l4 + 16) & 0xFFFFFFFF;
return $l5;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
