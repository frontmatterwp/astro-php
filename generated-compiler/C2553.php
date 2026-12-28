<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2553 {
public static function f2553($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
C2554::f2554(((unpack('V', $__astroCompiler_M, $t0)[1]) + 8) & 0xFFFFFFFF, $l1);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
