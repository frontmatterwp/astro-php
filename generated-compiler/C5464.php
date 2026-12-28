<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5464 {
public static function f5464($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 16);
if ($t1) { break 1; }
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C5465::f5465($l0, unpack('V', $__astroCompiler_M, $t2)[1]);
return;
} while (false);
$t3 = C5582::f5582($l1);
C5496::f5496($l0, $t3);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
