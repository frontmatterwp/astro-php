<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10443 {
public static function f10443($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 2);
if ($t1) { break 1; }
__copy($__astroCompiler_M, $l0, $l1, 36);
return;
} while (false);
C10444::f10444($l0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
