<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5866 {
public static function f5866($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
$l2 = 0;
do {
$t0 = C5794::f5794($l0);
$t1 = $t0 & 1;
if ($t1) { break 1; }
$t2 = $l0 + 104; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C5719::f5719(($l1 + 8) & 0xFFFFFFFF, ($l0 + 204) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t2)[1]);
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l2 = (int)(((ord($__astroCompiler_M[$t3])) === 45));
} while (false);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
