<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11409 {
public static function f11409($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C7513::f7513(($l2 + 8) & 0xFFFFFFFF, ($l2 + 20) & 0xFFFFFFFF, 12, $l0, $l1);
$l0 = 1;
do {
$t0 = $l2 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$l3 = ($l1) ? $l1 : 1221764;
$t1 = $l2 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l1 = ($l1) ? (unpack('V', $__astroCompiler_M, $t1)[1]) : 1;
$t2 = C716::f716($l3, $l1, 1221767, 6);
$t3 = $t2;
if ($t3) { break 1; }
$t4 = C716::f716($l3, $l1, 1221773, 5);
$t5 = $t4;
if ($t5) { break 1; }
$t6 = C716::f716($l3, $l1, 1221778, 10);
$t7 = $t6;
if ($t7) { break 1; }
$t8 = C716::f716($l3, $l1, 1221788, 12);
$l0 = $t8;
} while (false);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
