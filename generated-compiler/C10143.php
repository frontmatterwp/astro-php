<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10143 {
public static function f10143($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 255);
if ($t1) { break 1; }
C8874::f8874($l0, $l2, 1206216, 7);
return;
} while (false);
C10144::f10144($l0, $l1, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
