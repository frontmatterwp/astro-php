<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8881 {
public static function f8881($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 1);
if ($t1) { break 1; }
C8874::f8874($l0, $l2, 1199309, 6);
return;
} while (false);
C8874::f8874($l0, $l2, 1199306, 3);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
