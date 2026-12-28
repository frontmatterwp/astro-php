<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4752 {
public static function f4752($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t1])) !== 1);
if ($t2) { break 1; }
C4911::f4911($l3, $l1, $l0);
return;
} while (false);
C4915::f4915($l3, $l1, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
