<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10268 {
public static function f10268($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 255);
if ($t1) { break 1; }
C8686::f8686($l0, $l1, $l2);
return;
} while (false);
C8874::f8874($l0, $l2, 1204436, 4);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
