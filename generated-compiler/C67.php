<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C67 {
public static function f67($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l1 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
C3377::f3377(($l1 + 20) & 0xFFFFFFFF, 0, (($l0 > 1)) ? $l0 : 1);
C3388::f3388(($l1 + 8) & 0xFFFFFFFF, ($l1 + 20) & 0xFFFFFFFF);
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l0 = unpack('V', $__astroCompiler_M, $t0)[1];
$__astroCompiler_G0 = ($l1 + 32) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
