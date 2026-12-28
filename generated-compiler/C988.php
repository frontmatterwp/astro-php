<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C988 {
public static function f988($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = (unpack('V', $__astroCompiler_M, $t0)[1]); if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l2 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l2 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C885::f885($l0, unpack('V', $__astroCompiler_M, $t1)[1], unpack('V', $__astroCompiler_M, $t2)[1], unpack('V', $__astroCompiler_M, $t3)[1]);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
