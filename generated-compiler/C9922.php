<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9922 {
public static function f9922($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l6 = 0;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l6 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
C10892::f10892($l0, $l2, $l3, $l4, ($l6 + 12) & 0xFFFFFFFF, $l6, unpack('V', $__astroCompiler_M, $t1)[1]);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
