<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9677 {
public static function f9677($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l2 + 15; $t1 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255);
$t2 = $l2 + 14; $t3 = 92; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
$t4 = C7378::f7378($l1, ($l2 + 14) & 0xFFFFFFFF, 2);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return 0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
