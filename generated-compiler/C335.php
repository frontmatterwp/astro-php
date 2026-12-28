<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C335 {
public static function f335($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = (((ord($__astroCompiler_M[$t0])) & 126) === 64);
if ($t1) { break 1; }
$t2 = C545::f545($l1);
C331::f331($l0, $t2);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
