<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5544 {
public static function f5544($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
C5885::f5885(unpack('V', $__astroCompiler_M, $t0)[1], unpack('V', $__astroCompiler_M, $t1)[1], $l1);
do {
$t2 = $l0 + 68; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ord($__astroCompiler_M[$t2]);
if ($t3) { break 1; }
$t4 = C5792::f5792($l1);
$t5 = $t4;
if ($t5) { break 1; }
$t6 = $l0 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l2 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l0 + 8; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l0 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = C5396::f5396(1152844, 4, 1152848, 112);
$t9 = C6877::f6877($t8, $l0, $l2);
C5648::f5648($l1, $t9);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
