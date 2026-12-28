<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2878 {
public static function f2878($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
C2879::f2879($l0, $l2, $l3, unpack('V', $__astroCompiler_M, $t0)[1], unpack('V', $__astroCompiler_M, $t1)[1], $l4);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
