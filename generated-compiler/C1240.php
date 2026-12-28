<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1240 {
public static function f1240($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l5 = 0;
$t0 = C1217::f1217($l0, $l1);
$l5 = $t0;
do {
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = unpack('V', $__astroCompiler_M, $t1)[1];
if ($t2) { break 1; }
$t3 = $l0; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = (((unpack('V', $__astroCompiler_M, $t3)[1]) + $l5) & 0xFFFFFFFF); if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = (((ord($__astroCompiler_M[$t4])) & 1) === 0);
if ($t5) { break 1; }
C1241::f1241($l0, 1, $l3, $l4);
$t6 = C1217::f1217($l0, $l1);
$l5 = $t6;
} while (false);
$t7 = C1237::f1237($l0, $l1, $l5, $l2);
return $t7;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
