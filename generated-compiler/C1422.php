<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1422 {
public static function f1422($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l1 = ((__divs32((((unpack('V', $__astroCompiler_M, $t0)[1]) - (unpack('V', $__astroCompiler_M, $t1)[1])) & 0xFFFFFFFF), 20)) + 1) & 0xFFFFFFFF;
C2407::f2407($l0, ($l1) ? $l1 : 4294967295);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
