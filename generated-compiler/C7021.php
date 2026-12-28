<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7021 {
public static function f7021($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$t0 = $l1; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('P', $__astroCompiler_M, $t0)[1];
C7022::f7022(($l0 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, $l2);
$t1 = $l0; $t2 = $l3; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
__st64($__astroCompiler_M, $t1, $t2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
