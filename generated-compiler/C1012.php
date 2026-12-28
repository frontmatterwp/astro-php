<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1012 {
public static function f1012($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C91::f91(($l3 + 8) & 0xFFFFFFFF, $l2, $l0, $l1);
$t0 = $l3 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
return (int)(($l1 === 1));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
