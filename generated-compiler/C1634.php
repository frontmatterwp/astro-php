<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1634 {
public static function f1634($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
do {
$t0 = $l0 + 41; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 0);
if ($t1) { break 1; }
C3318::f3318($l0, $l1, $l2);
} while (false);
do {
$t2 = $l0 + 43; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) === 0);
if ($t3) { break 1; }
do {
$t4 = $l1; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l3 = ord($__astroCompiler_M[$t4]);
$t5 = ($l3 === 28);
if ($t5) { break 1; }
$t6 = ($l3 !== 16);
if ($t6) { break 2; }
C2925::f2925($l0, $l1, $l2);
return;
} while (false);
$t7 = $l1 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l3 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l3 + 20; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = ((ord($__astroCompiler_M[$t8])) !== 6);
if ($t9) { break 1; }
$t10 = $l3 + 8; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = ((ord($__astroCompiler_M[$t10])) !== 16);
if ($t11) { break 1; }
C2928::f2928($l0, $l1, $l2);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
