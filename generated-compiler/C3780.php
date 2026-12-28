<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3780 {
public static function f3780($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
C3781::f3781(($l2 + 8) & 0xFFFFFFFF, $l1, ((unpack('V', $__astroCompiler_M, $t0)[1]) + 4294967295) & 0xFFFFFFFF, 0);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return 166;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
