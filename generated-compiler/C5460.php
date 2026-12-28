<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5460 {
public static function f5460($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
C5426::f5426($l0, 108, $l1);
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 64);
if ($t1) { break 1; }
C5426::f5426($l0, 109, ($l1 + 12) & 0xFFFFFFFF);
C5445::f5445($l0);
break 2;
} while (false);
$t2 = C5598::f5598(($l1 + 8) & 0xFFFFFFFF);
C5452::f5452($l0, $t2);
} while (false);
do {
$t3 = $l0 + 322; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) !== 1);
if ($t4) { break 1; }
C5599::f5599($l1, $l0);
} while (false);
C5445::f5445($l0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
