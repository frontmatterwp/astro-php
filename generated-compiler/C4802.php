<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4802 {
public static function f4802($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
C4759::f4759(((unpack('V', $__astroCompiler_M, $t0)[1]) + 8) & 0xFFFFFFFF, $l1, 0, 0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
