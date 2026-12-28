<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5428 {
public static function f5428($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
C5795::f5795($l0);
do {
$l1 = ($l0 + 120) & 0xFFFFFFFF;
$t0 = $l0 + 108; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = C5780::f5780($l1, unpack('V', $__astroCompiler_M, $t0)[1]);
$l2 = $t1;
$t2 = ($l2 === 0);
if ($t2) { break 1; }
do {
$t3 = $l0 + 108; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = C5772::f5772($l1, unpack('V', $__astroCompiler_M, $t3)[1]);
$t5 = (($t4 & 1024) === 0);
if ($t5) { break 1; }
$t6 = C5779::f5779($l1, $l2);
$l1 = $t6;
$t7 = $l1; if ($t7 < 0 || $t7 + 2 > $__astroCompiler_N) __oob($t7);
$t8 = $l1; $t9 = ((ord($__astroCompiler_M[$t7]) | (ord($__astroCompiler_M[$t7 + 1]) << 8))) | 1024; if ($t8 < 0 || $t8 + 2 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255);
} while (false);
$t10 = $l0 + 108; $t11 = $l2; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
} while (false);
C5710::f5710(($l0 + 48) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
