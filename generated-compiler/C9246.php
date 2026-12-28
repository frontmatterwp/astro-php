<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9246 {
public static function f9246($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
C7513::f7513(($l4 + 8) & 0xFFFFFFFF, ($l4 + 21) & 0xFFFFFFFF, 11, $l2, $l3);
$l2 = 1;
$l5 = 2;
do {
$t0 = $l4 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$l6 = ($l3) ? $l3 : 1198568;
$t1 = $l4 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = ($l3) ? (unpack('V', $__astroCompiler_M, $t1)[1]) : 1;
$t2 = C716::f716($l6, $l3, 1217646, 11);
$t3 = $t2;
if ($t3) { break 1; }
$l5 = 4;
$t4 = C716::f716($l6, $l3, 1217657, 8);
$l2 = $t4;
} while (false);
$t5 = $l0 + 1; $t6 = $l5; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255);
$t7 = $l0; $t8 = $l2; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255);
$__astroCompiler_G0 = ($l4 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
