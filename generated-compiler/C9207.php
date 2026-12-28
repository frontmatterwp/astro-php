<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9207 {
public static function f9207($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l1 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
C10473::f10473(($l0 + 900) & 0xFFFFFFFF, 0, 1, 1);
$t0 = $l1 + 4; $t1 = 57; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255);
C10474::f10474($l0, 0, ($l1 + 4) & 0xFFFFFFFF);
$__astroCompiler_G0 = ($l1 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
