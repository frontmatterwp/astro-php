<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1410 {
public static function f1410($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
C2407::f2407($l0, ((__divu((((unpack('V', $__astroCompiler_M, $t0)[1]) - (unpack('V', $__astroCompiler_M, $t1)[1])) & 0xFFFFFFFF), 20)) + 1) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
