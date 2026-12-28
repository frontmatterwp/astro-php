<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8791 {
public static function f8791($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 1);
if ($t1) { break 1; }
C8874::f8874($l0, $l2, 1208989, 12);
return;
} while (false);
C8874::f8874($l0, $l2, 1208985, 4);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
