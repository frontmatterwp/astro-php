<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7299 {
public static function f7299($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroCompiler_G0 - 992) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l1 + 976; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l4 = ((ord($__astroCompiler_M[$t0])) + 1) & 0xFFFFFFFF;
C7307::f7307(($l3 + 8) & 0xFFFFFFFF, $l1, ($l4 - ($l4 >> (1 & 31))) & 0xFFFFFFFF);
C7287::f7287(($l3 + 8) & 0xFFFFFFFF, $l2);
__copy($__astroCompiler_M, $l0, ($l3 + 8) & 0xFFFFFFFF, 984);
$__astroCompiler_G0 = ($l3 + 992) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
