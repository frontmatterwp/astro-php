<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7263 {
public static function f7263($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l1 = ($l0 + 8) & 0xFFFFFFFF;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1) { break 1; }
C7264::f7264($l1);
return;
} while (false);
C7265::f7265($l1);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
