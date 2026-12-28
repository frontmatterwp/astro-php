<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10150 {
public static function f10150($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 1);
if ($t1) { break 1; }
C8874::f8874($l0, $l2, 1209160, 13);
return;
} while (false);
C8874::f8874($l0, $l2, 1206596, 8);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
