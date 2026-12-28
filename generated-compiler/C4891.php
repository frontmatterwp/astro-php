<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4891 {
public static function f4891($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
C4839::f4839($l1, $l0);
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ($l2 === (unpack('V', $__astroCompiler_M, $t1)[1]));
if ($t2) { break 1; }
$t3 = $l2; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = (((((ord($__astroCompiler_M[$t3])) + 4294967248) & 0xFFFFFFFF) & 255) < 10);
if ($t4) { break 2; }
} while (false);
C5201::f5201(($l0 + 160) & 0xFFFFFFFF, 1140950, 2);
return;
} while (false);
C5201::f5201(($l0 + 160) & 0xFFFFFFFF, 1140952, 4);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
