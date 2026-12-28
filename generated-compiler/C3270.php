<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3270 {
public static function f3270($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l2 + 308; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
C2859::f2859(($l1 + 16) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t0)[1], $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
