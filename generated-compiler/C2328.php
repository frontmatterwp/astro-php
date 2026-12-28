<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2328 {
public static function f2328($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l2 = ord($__astroCompiler_M[$t0]);
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l1 = unpack('V', $__astroCompiler_M, $t1)[1];
C2179::f2179($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t2 = ($l2 !== 48);
if ($t2) { break 1; }
C2179::f2179($l0, ($l1 + 16) & 0xFFFFFFFF);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
