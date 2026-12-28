<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3818 {
public static function f3818($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$t0 = C3776::f3776($l0);
$l1 = 96;
do {
$t1 = $l0 + 56; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l0 + 52; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ($l2 === (unpack('V', $__astroCompiler_M, $t2)[1]));
if ($t3) { break 1; }
$t4 = $l2; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ((ord($__astroCompiler_M[$t4])) !== 61);
if ($t5) { break 1; }
$t6 = C3776::f3776($l0);
$l1 = 115;
$t7 = $l0 + 56; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l2 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l0 + 52; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = ($l2 === (unpack('V', $__astroCompiler_M, $t8)[1]));
if ($t9) { break 1; }
$t10 = $l2; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = ((ord($__astroCompiler_M[$t10])) !== 61);
if ($t11) { break 1; }
$t12 = C3776::f3776($l0);
$l1 = 116;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
