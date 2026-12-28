<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3485 {
public static function f3485($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
C3409::f3409($l0, ($l1 + 8) & 0xFFFFFFFF);
$t0 = $l1 + 16; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
C3406::f3406($l0, ((unpack('V', $__astroCompiler_M, $t0)[1]) + 8) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
