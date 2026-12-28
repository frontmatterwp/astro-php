<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3929 {
public static function f3929($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
C3744::f3744($l0, $l2, ($l2 + (__mul32((unpack('V', $__astroCompiler_M, $t1)[1]), 20))) & 0xFFFFFFFF, $l1);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
