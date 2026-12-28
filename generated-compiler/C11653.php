<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11653 {
public static function f11653($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$t0 = 0 + 1280480; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
do {
$t1 = $l0;
if ($t1) { break 1; }
$t2 = C11706::f11706($l2);
$l0 = $t2;
$t3 = $l0;
if ($t3) { break 2; }
$t4 = 0 + 1280612; $t5 = 48; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$s0 = 0;
return $s0;
} while (false);
do {
$t6 = C11711::f11711($l2);
$t7 = ($l1 >= (($t6 + 1) & 0xFFFFFFFF));
if ($t7) { break 1; }
$t8 = 0 + 1280612; $t9 = 68; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$s0 = 0;
return $s0;
} while (false);
$t10 = C11705::f11705($l0, $l2);
$l0 = $t10;
} while (false);
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
