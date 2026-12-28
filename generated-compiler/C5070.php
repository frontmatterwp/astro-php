<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5070 {
public static function f5070($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 1);
if ($t1) { break 1; }
C4887::f4887($l1, ($l0 + 12) & 0xFFFFFFFF, 0);
break 2;
} while (false);
$t2 = $l0 + 20; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l0 + 24; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t2)[1], unpack('V', $__astroCompiler_M, $t3)[1]);
} while (false);
C4756::f4756($l1);
C4748::f4748($l1);
C4887::f4887($l1, ($l0 + 44) & 0xFFFFFFFF, 0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
