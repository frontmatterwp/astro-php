<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5281 {
public static function f5281($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = C5282::f5282(((unpack('V', $__astroCompiler_M, $t0)[1]) + 28) & 0xFFFFFFFF, (unpack('V', $__astroCompiler_M, $t1)[1]) ^ 4294967295, 1148600);
$t3 = $l2; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C5283::f5283($t2, unpack('V', $__astroCompiler_M, $t3)[1]);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
