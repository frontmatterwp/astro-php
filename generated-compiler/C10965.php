<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10965 {
public static function f10965($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l1 = ($__astroCompiler_G0 - 112) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
$t0 = $l1 + 4; $t1 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
__copy($__astroCompiler_M, ($l1 + 60) & 0xFFFFFFFF, $l0, 52);
C10927::f10927(($l1 + 8) & 0xFFFFFFFF, ($l1 + 60) & 0xFFFFFFFF);
$t2 = C7522::f7522(52);
$l0 = $t2;
__copy($__astroCompiler_M, $l0, ($l1 + 8) & 0xFFFFFFFF, 52);
C9506::f9506(($l1 + 4) & 0xFFFFFFFF);
$__astroCompiler_G0 = ($l1 + 112) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
