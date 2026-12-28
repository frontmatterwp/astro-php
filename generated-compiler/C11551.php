<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11551 {
public static function f11551($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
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
$t2 = $l2 + 12; $t3 = 0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = C11724::f11724(($l2 + 12) & 0xFFFFFFFF, (($l1 > 4)) ? $l1 : 4, $l0);
$l1 = $t4;
$t5 = $l2 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l1 = ($l1) ? 0 : (unpack('V', $__astroCompiler_M, $t5)[1]);
break 2;
} while (false);
$t6 = C11716::f11716($l0);
$l1 = $t6;
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
