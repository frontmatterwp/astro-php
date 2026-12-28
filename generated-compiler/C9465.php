<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9465 {
public static function f9465($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 2 > $__astroCompiler_N) __oob($t0);
$t1 = (((ord($__astroCompiler_M[$t0]) | (ord($__astroCompiler_M[$t0 + 1]) << 8))) === 65535);
if ($t1) { break 1; }
C9179::f9179($l0);
return;
} while (false);
C7408::f7408(($l0 + 4) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
