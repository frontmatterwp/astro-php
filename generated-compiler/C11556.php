<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11556 {
public static function f11556($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
do {
$t0 = ($l1 > 8);
if ($t0) { break 1; }
$t1 = ($l1 <= $l0);
if ($t1) { break 2; }
} while (false);
$l3 = 0;
$t2 = $l2 + 12; $t3 = 0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = C11724::f11724(($l2 + 12) & 0xFFFFFFFF, (($l1 > 4)) ? $l1 : 4, $l0);
$t5 = $t4;
if ($t5) { break 2; }
$t6 = $l2 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l1 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = ($l1 === 0);
if ($t7) { break 2; }
do {
$t8 = ($l0 === 0);
if ($t8) { break 1; }
__fill($__astroCompiler_M, $l1, 0, $l0);
} while (false);
$l3 = $l1;
break 2;
} while (false);
$t9 = C11721::f11721($l0, 1);
$l3 = $t9;
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
