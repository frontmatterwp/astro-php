<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3133 {
public static function f3133($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = C1307::f1307($l0, $l1, $l2);
$l1 = $t0;
$t1 = $l1;
if ($t1) { break 1; }
C11812::f11812(1108712, 15, 1108728);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = $l1; $t3 = $l3; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
