<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5863 {
public static function f5863($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
do {
$t0 = $l0 + 28; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = C6196::f6196(ord($__astroCompiler_M[$t0]));
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$t3 = $l1 + 116; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = C7116::f7116(unpack('V', $__astroCompiler_M, $t3)[1]);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$t6 = C5794::f5794($l1);
$t7 = (($t6 & 2) === 0);
if ($t7) { break 1; }
$t8 = $l0 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l2 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l0; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l0 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = C5313::f5313(1152305, 65);
$t11 = C6882::f6882($t10, 1152370, 41);
$t12 = C6877::f6877($t11, $l0, $l2);
C5648::f5648($l1, $t12);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
