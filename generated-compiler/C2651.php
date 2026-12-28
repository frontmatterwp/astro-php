<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2651 {
public static function f2651($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
$t0 = C2639::f2639(($l1 + 24) & 0xFFFFFFFF);
$l1 = $t0;
$t1 = ($l1 === 0);
if ($t1) { break 1; }
$t2 = C2640::f2640($l1, $l2);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$t4 = $l2 + 352; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C2616::f2616(($l3 + 8) & 0xFFFFFFFF, $l1, unpack('V', $__astroCompiler_M, $t4)[1]);
$t5 = $l3 + 8; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = $l3 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
C2642::f2642($l0, ord($__astroCompiler_M[$t5]), unpack('V', $__astroCompiler_M, $t6)[1]);
} while (false);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
