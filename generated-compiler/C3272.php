<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3272 {
public static function f3272($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0 + 17; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 2);
if ($t1) { break 1; }
$t2 = C3117::f3117($l1);
$l0 = $t2;
do {
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) !== 16);
if ($t4) { break 1; }
$t5 = $l1 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C3051::f3051(unpack('V', $__astroCompiler_M, $t5)[1], ($l1 + 24) & 0xFFFFFFFF, $l0, $l2);
return;
} while (false);
C3049::f3049($l0, ($l1 + 8) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF, $l2);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
