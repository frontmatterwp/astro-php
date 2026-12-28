<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7580 {
public static function f7580($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l1 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
C9721::f9721($l1, $l0);
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l0 = unpack('V', $__astroCompiler_M, $t0)[1];
C7422::f7422($l1);
$__astroCompiler_G0 = ($l1 + 32) & 0xFFFFFFFF;
return (int)(($l0 === 4294967295));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
